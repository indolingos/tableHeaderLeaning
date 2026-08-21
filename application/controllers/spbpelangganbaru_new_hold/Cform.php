<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2110401';
    public $i_menu_konversi = '20707';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
    }

    /*----------  DEFAULT CONTROLLERS  ----------*/

    public function index()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => formatdmY($dfrom),
            'dto'       => formatdmY($dto),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto);
    }

    /*----------  REDIRECT KE FORM TAMBAH  ----------*/

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'bagian'     => $this->mmaster->bagian()->result(),
            // 'salesman'   => $this->mmaster->sales()->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'number'     => "SPB-" . date('ym') . "-123456",
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group'       => $this->mmaster->get_group(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'brandbarang'  => $this->mmaster->get_brand_barang()->result(),
            'periodekunjungan'  => $this->mmaster->get_periode_kunjungan()->result(),
            'statuscustomer'  => $this->mmaster->get_status_customer()->result(),
            'agama'  => $this->mmaster->get_agama()->result(),
            'accessible_by'  => $this->mmaster->get_accessible_by()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customerstatus'  => $this->mmaster->get_customer_status()->result(),
            'payment'  => $this->mmaster->get_payment()->result(),
            'statuspernikahan'  => $this->mmaster->get_status_pernikahan()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'salesman_session'   => $this->mmaster->sales_session($this->session->userdata('e_name'))->row(),
            'jenisbarang' => $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id IN (1,3)"),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);
        /* if($this->uri->segment(6) == 'web') { */
        $this->load->view($this->global['folder'] . '/vformadd', $data);
        /* } else {
            $this->load->view($this->global['folder'].'/vformadd_mobile', $data);
        } */
    }

    /** Get Data provinsi */
    public function get_provinsi()
    {
        $filter = [];
        $data = $this->mmaster->get_provinsi(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->i_kode_id . ' - ' . $row->e_provinsi_name,
            );
        }
        echo json_encode($filter);
    }

    public function get_kota()
    {
        $filter = [];
        if ($this->input->get('param1')) {
            $data = $this->mmaster->get_kota($this->input->get('q'), $this->input->get('param1'));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $filter[] = array(
                        'id'   => $row->id,
                        'text' => $row->i_kode_id . ' - ' . $row->e_kota_name,
                    );
                }
            } else {
                $filter[] = array(
                    'text' => 'Tidak ada data',
                );
            }
        } else {
            $filter[] = array(
                'text' => 'Pilih provinsi terlebih dahulu',
            );
        }

        echo json_encode($filter);
    }

    public function get_kecamatan()
    {
        $filter = [];
        if ($this->input->get('param1')) {
            if ($this->input->get('param2')) {
                $data = $this->mmaster->get_kecamatan($this->input->get('q'), $this->input->get('param1'), $this->input->get('param2'));
                if ($data->num_rows() > 0) {
                    foreach ($data->result() as $row) {
                        $filter[] = array(
                            'id'   => $row->id,
                            'text' => $row->i_kode_id . ' - ' . $row->e_kecamatan_name,
                        );
                    }
                } else {
                    $filter[] = array(
                        'text' => 'Tidak ada data',
                    );
                }
            } else {
                $filter[] = array(
                    'text' => 'Pilih kota terlebih dahulu',
                );
            }
        } else {
            $filter[] = array(
                'text' => 'Pilih provinsi terlebih dahulu',
            );
        }

        echo json_encode($filter);
    }

    public function get_kelurahan()
    {
        $filter = [];
        if ($this->input->get('param1')) {
            if ($this->input->get('param2')) {
                if ($this->input->get('param3')) {
                    $data = $this->mmaster->get_kelurahan($this->input->get('q'), $this->input->get('param1'), $this->input->get('param2'), $this->input->get('param3'));
                    if ($data->num_rows() > 0) {
                        foreach ($data->result() as $row) {
                            $filter[] = array(
                                'id'   => $row->id,
                                'text' => $row->i_kode_id . ' - ' . $row->e_kelurahan_name,
                            );
                        }
                    } else {
                        $filter[] = array(
                            'text' => 'Tidak ada data',
                        );
                    }
                } else {
                    $filter[] = array(
                        'text' => 'Pilih kelurahan terlebih dahulu',
                    );
                }
            } else {
                $filter[] = array(
                    'text' => 'Pilih kota terlebih dahulu',
                );
            }
        } else {
            $filter[] = array(
                'text' => 'Pilih provinsi terlebih dahulu',
            );
        }

        echo json_encode($filter);
    }

    public function get_pro_kot_kec_kel()
    {
        $res = $this->input->post('res');
        $provinsi = isset($res['state']) ? $res['state'] : '';
        $kota = '';
        if (isset($res['city_district']) && $res['city'] == 'Daerah Khusus Jakarta') {
            $kota = isset($res['city_district']) ? 'KOTA ' . $res['city_district'] : 'KABUPATEN ' . $res['county'];
        } else {
            $kota = isset($res['city']) ? 'KOTA ' . $res['city'] : 'KABUPATEN ' . $res['county'];
        }
        $kecamatan = isset($res['subdistrict']) ? $res['subdistrict'] : '';
        $kelurahan = isset($res['village']) ? $res['village'] : '';
        $data = $this->mmaster->get_pro_kot_kec_kel($provinsi, $kota, $kecamatan, $kelurahan);
        echo json_encode($data->row());
    }

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('idarea', TRUE), $this->input->post('idcustomer', TRUE));
        }
        echo json_encode($number);
    }

    /*----------  GET PPN  ----------*/

    public function get_ppn()
    {
        $ppn = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $ppn = $this->mmaster->get_ppn(formatYmd($this->input->post('tgl', TRUE)));
        }
        echo json_encode($ppn);
    }

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode()
    {
        if ($this->mmaster->cek_data($this->input->post('kode', TRUE))->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function customer()
    {
        $filter = [];
        $iarea  = $this->input->get('iarea');
        $data   = $this->mmaster->customer(str_replace("'", "", $this->input->get('q')), $iarea);
        // if($iarea!=''){
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_customer_name . " (" . $key->i_customer . ") "
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pelanggan Tidak Ada',
            );
        }
        // }else{
        //     $filter[] = array(
        //         'id'   => null,  
        //         'text' => 'Pilih Area',
        //     );
        // }
        echo json_encode($filter);
    }


    /*----------  CARI SALESMAN  ----------*/

    public function salesman()
    {
        $filter = [];
        /* $icustomer  = $this->input->get('icustomer');
        if($icustomer!=''){ */
        $data   = $this->mmaster->salesman(str_replace("'", "", $this->input->get('q'))/* ,$icustomer */);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_sales . " (" . $key->i_sales . ") "
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Salesman by customer belum ada',
            );
        }
        /* }else{
            $filter[] = array(
                'id'   => null,  
                'text' => 'Pilih customer terlebih dahulu',
            );
        } */
        echo json_encode($filter);
    }

    /*----------  GET DETAIL PELANGGAN  ----------*/

    public function getdetailcustomer()
    {
        header("Content-Type: application/json", true);
        if ($this->input->post('idcustomer', TRUE) != '') {
            echo json_encode($this->mmaster->getdetailcustomer($this->input->post('idcustomer'))->result_array());
        } else {
            echo json_encode(0);
        }
    }

    /*----------  GET KELOMPOK BARANG  ----------*/

    public function kelompok()
    {
        $filter = [];
        if ($this->input->get('ibagian') != '') {
            $data = $this->mmaster->kelompok(str_replace("'", "", $this->input->get('q')), $this->input->get('ibagian'));
            $filter[] = array(
                'id'   => 'all',
                'text' => 'Semua Kategori',
            );
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->i_kode_kelompok,
                    'text' => ucwords(strtolower($key->e_nama_kelompok)),
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Bagian Tidak Boleh Kosong!',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET JENIS BARANG  ----------*/

    public function jenis()
    {
        $filter = [];
        if ($this->input->get('ibagian') != '') {
            $data = $this->mmaster->jenis(str_replace("'", "", $this->input->get('q')), $this->input->get('ikategori'), $this->input->get('ibagian'));
            $filter[] = array(
                'id'   => 'all',
                'text' => 'Semua Jenis',
            );
            foreach ($data->result() as $key) {
                $filter[] = array(
                    'id'   => $key->i_type_code,
                    'text' => ucwords(strtolower($key->e_type_name)),
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Bagian Tidak Boleh Kosong!',
            );
        }
        echo json_encode($filter);
    }

    /*----------  GET BARANG JADI  ----------*/

    public function product()
    {
        $filter = [];
        $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $this->input->get('ikategori'), $this->input->get('ijenis'), $this->input->get('ibagian'), $this->input->get('idharga'), $this->input->get('id_jenis_barang_keluar'), $this->input->get('id_brand'));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_product_base . ' - ' . $row->e_product_basename,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Tidak Ada Data Barang',
            );
        }
        echo json_encode($filter);
    }

    public function getpusat()
    {
        $isuppliergroup = $this->input->post('isuppliergroup');
        $ilevelcompany  = $this->input->post('ilevelcompany');

        if ($ilevelcompany == 'PLV01') {
            $query = $this->mmaster->getpusat($isuppliergroup, 'PLV00');
            if ($query->num_rows() > 0) {
                $c      = "";
                $jenis  = $query->result();
                foreach ($jenis as $row) {
                    $c .= "<option value=" . $row->i_kepala_pusat . " >" . $row->e_pusat . "</option>";
                }
                // $kop  = "<option value=\"\"> -- Pilih Kepala Group -- ".$c."</option>";
                $kop = $c;
                echo json_encode(array(
                    'kop'   => $kop
                ));
            } else {
                $kop  = "<option value=\"\">Kepala Group Kosong</option>";
                echo json_encode(array(
                    'kop'    => $kop,
                    'kosong' => 'kopong'
                ));
            }
        } else {
            $kop  = "<option value=\"\"></option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getcity()
    {
        $iarea = $this->input->post('iarea');

        $query = $this->mmaster->getcity($iarea);
        if ($query->num_rows() > 0) {
            $c      = "";
            $jenis  = $query->result();
            foreach ($jenis as $row) {
                $c .= "<option value=" . $row->id . " >" . $row->e_city_name . "</option>";
            }
            $kop = $c;
            echo json_encode(array(
                'kop'   => $kop
            ));
        } else {
            $kop  = "<option value=\"\">Tidak Ada Data</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    /*----------  GET DETAIL BARANG  ----------*/

    public function getproduct()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($this->input->post('idproduct'), $this->input->post('idharga'), $this->input->post('ddocument'), $this->input->post('idcustomer'), $this->input->post('id_jenis_barang_keluar'))->result_array());
    }

    public function getproduct_mobile()
    {
        header("Content-Type: application/json", true);
        $detailproduct = $this->mmaster->getproduct($this->input->post('idproduct'), $this->input->post('idharga'), $this->input->post('ddocument'), $this->input->post('idcustomer'), $this->input->post('id_jenis_barang_keluar'))->result_array();
        $detailproductselaras = $this->mmaster->getproductselaras($this->input->post('idproduct'), $this->input->post('idharga'), $this->input->post('ddocument'), $this->input->post('idcustomer'), $this->input->post('id_jenis_barang_keluar'))->result_array();
        echo json_encode([
            'detailproduct' => $detailproduct,
            'productselaras' => $detailproductselaras
        ]);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $d_survey               = formatYmd(_post('d_survey'));
        $iperiodekunjungan      = _post('iperiodekunjungan');
        $iprovinsi              = _post('iprovinsi');
        $ikota                  = _post('ikota');
        $ikecamatan             = _post('ikecamatan');
        $ikelurahan             = _post('ikelurahan');
        $ilatitude              = _post('ilatitude');
        $ilongitude             = _post('ilongitude');
        $ecustomername          = _post('ecustomername', TRUE);
        $iarea                  = _post('iarea', TRUE);
        $ecity                  = _post('ecity', TRUE);
        $ecustomeraddress       = _post('ecustomeraddress', TRUE);
        $e_shipping_address     = _post('e_shipping_address', TRUE);
        $e_billing_address      = _post('e_billing_address', TRUE);
        $epenandatoko           = _post('epenandatoko', TRUE);
        $ecustomerphone         = _post('ecustomerphone', TRUE);
        $ecustomerfax           = _post('ecustomerfax', TRUE);
        $nbuildingm2            = _post('nbuildingm2', TRUE);
        $tanggal                = formatYmd(_post('tanggal', TRUE));
        $d_start                = formatYmd(_post('d_start', TRUE));
        $istatuscustomer        = _post('istatuscustomer', TRUE);
        $epostalcode            = _post('epostalcode', TRUE);
        $i_nik                  = _post('i_nik', TRUE);
        $e_nik_name             = _post('e_nik_name', TRUE);
        $tempat_lahir_owner     = _post('tempat_lahir_owner', TRUE);
        $tanggal_lahir_owner    = formatYmd(_post('tanggal_lahir_owner', TRUE));
        $e_jenis_kelamin_owner  = _post('e_jenis_kelamin_owner', TRUE);
        $iagama                 = _post('iagama', TRUE);
        $ecustomercontact       = _post('ecustomercontact', TRUE);
        $eemail                 = _post('eemail', TRUE);
        $numur                  = _post('numur', TRUE);
        $nama_pasangan_pemilik  = _post('nama_pasangan_pemilik', TRUE);
        $tempat_lahir_pasangan_owner  = _post('tempat_lahir_pasangan_owner', TRUE);
        $d_birth_pasangan_owner = formatYmd(_post('d_birth_pasangan_owner', TRUE));
        $n_umur_pasangan        = _post('n_umur_pasangan', TRUE);
        $e_nik_alamat           = _post('e_nik_alamat', TRUE);
        $e_alamat_rumah         = _post('e_alamat_rumah', TRUE);
        $fcustomerpkp           = _post('fcustomerpkp', TRUE);
        if (isset($fcustomerpkp)) {
            $fpkp = 't';
        } else {
            $fpkp = 'f';
        }
        $i_accessible_by        = _post('i_accessible_by', TRUE);
        $fbiayaparkir           = _post('fbiayaparkir', TRUE);
        if (isset($fbiayaparkir)) {
            $fbiayaparkir = 't';
        } else {
            $fbiayaparkir = 'f';
        }
        $fbiayakuli             = _post('fbiayakuli', TRUE);
        if (isset($fbiayakuli)) {
            $fbiayakuli = 't';
        } else {
            $fbiayakuli = 'f';
        }
        $fcustomerkonsinyasi    = _post('fcustomerkonsinyasi', TRUE);
        if (isset($fcustomerkonsinyasi)) {
            $fkonsinyasi = 't';
        } else {
            $fkonsinyasi = 'f';
        }
        $ncustomertop           = _post('ncustomertop', TRUE);
        $n_top_print            = _post('n_top_print', TRUE);
        $ncustomerdiscount      = _post('ncustomerdiscount1', TRUE);
        $ncustomerdiscount2     = _post('ncustomerdiscount2', TRUE);
        $ncustomerdiscount3     = _post('ncustomerdiscount3', TRUE);
        $iharga                 = _post('iharga', TRUE);
        $plafon             = _post('plafon', TRUE);
        $fppn = _post('fppn', TRUE);
        if (isset($fppn)) {
            $fppn = 't';
        } else {
            $fppn = 'f';
        }

        $fdiskonfleksibel = _post('fdiskonfleksibel', TRUE);
        if (isset($fdiskonfleksibel)) {
            $fdiskonfleksibel = 't';
        } else {
            $fdiskonfleksibel = 'f';
        }
        $epicname             = _post('epicname', TRUE);
        $epicphone             = _post('epicphone', TRUE);
        $icustomernpwp          = _post('icustomernpwp', TRUE);
        $id_customer_idtku      = _post('id_customer_idtku', TRUE);
        $ecustomernpwpname      = _post('ecustomernpwpname', TRUE);
        $icustomerpwpaddress    = _post('icustomerpwpaddress', TRUE);
        $ibank                  = _post('ibank', TRUE);
        $inorekening            = _post('inorekening', TRUE);
        $enamarekening          = _post('enamarekening', TRUE);
        $ibank2                  = _post('ibank2', TRUE);
        $inorekening2            = _post('inorekening2', TRUE);
        $enamarekening2          = _post('enamarekening2', TRUE);
        $ibank3                  = _post('ibank3', TRUE);
        $inorekening3            = _post('inorekening3', TRUE);
        $enamarekening3          = _post('enamarekening3', TRUE);
        $ekompetitor1          = _post('ekompetitor1', TRUE);
        $ekompetitor2          = _post('ekompetitor2', TRUE);
        $ekompetitor3          = _post('ekompetitor3', TRUE);
        $fkontrabon = _post('fkontrabon', TRUE);
        if (isset($fkontrabon)) {
            $fkontrabon = 't';
        } else {
            $fkontrabon = 'f';
        }
        $f_meterai = _post('f_meterai', TRUE);
        if (isset($f_meterai)) {
            $f_meterai = 't';
        } else {
            $f_meterai = 'f';
        }
        $eekspedisipelanggan          = _post('eekspedisipelanggan', TRUE);
        $eekspedisibayar          = _post('eekspedisibayar', TRUE);
        $igroup                 = _post('igroup', TRUE);
        $itypeindustry          = _post('itypeindustry', TRUE);
        $ilevelcompany          = _post('ilevelcompany', TRUE);
        $ikepalapusat           = _post('ikepalapusat', TRUE);
        $i_kode_group_bayar     = _post('i_kode_group_bayar');
        $id_brand = _post('id_brand[]');
        if ($id_brand != null) {
            $id_brand = '{' . to_pg_array($id_brand) . '}';
        }
        $id_company_customer = _post('id_company_customer');
        $istatus     = _post('istatus');
        $ipayment     = _post('ipayment');
        $istatuspernikahan     = _post('istatuspernikahan');

        $icustomer              = $this->mmaster->running_number_customer($iarea);
        $idcustomer                     = $this->mmaster->runningidcustomer();

        // $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $idocument      = $this->mmaster->runningnumber(date('ym', strtotime($ddocument)), date('Y', strtotime($ddocument)), $iarea, $idcustomer);
        $idsales        = $this->input->post('isales', TRUE);
        $ireferensi     = $this->input->post('ireferensi', TRUE);
        $id_jenis_barang_keluar     = $this->input->post('id_jenis_barang_keluar', TRUE);
        $nppn     = $this->input->post('nppn', TRUE);
        $etypespb       = $this->input->post('etypespb', TRUE);
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $jml            = $this->input->post('jml', TRUE);
        $d_survey               = _post('d_survey');
        $i_kode_group_bayar = _post('i_kode_group_bayar');
        $id_brand = _post('id_brand[]');
        if ($id_brand != null) {
            $id_brand = '{' . to_pg_array($id_brand) . '}';
        }

        $f_spb_stockdaerah            = $this->input->post('f_spb_stockdaerah', TRUE);

        if ($f_spb_stockdaerah == "on") {
            $f_spb_stockdaerah = 't';
        } else {
            $f_spb_stockdaerah = 'f';
        }

        if ($icustomer != '') {
            $cekada = $this->mmaster->cek_data($icustomer);
            if ($cekada->num_rows() > 0) {
                $data = array(
                    'sukses' => false
                );
            } else {
                if ($idocument != '' && $ddocument != '' && $ibagian != '' && $idcustomer != '' && $jml > 0) {
                    $cekkode = $this->mmaster->cek_kode($idocument, $ibagian);
                    if ($cekkode->num_rows() > 0) {
                        $data = array(
                            'sukses' => 'ada',
                            'kode'   => $idocument,
                            'id'     => null
                        );
                    } else {
                        $this->db->trans_begin();
                        $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $icustomer);
                        $this->mmaster->insert($idcustomer, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar, $id_brand, $id_company_customer, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon);
                        $id = $this->mmaster->runningid();
                        $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $iarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $iharga, $etypespb, $id_jenis_barang_keluar, $nppn, '', $f_spb_stockdaerah);
                        for ($i = 0; $i < $jml; $i++) {
                            $idproduct    = $this->input->post('idproduct' . $i, TRUE);
                            $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                            $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                            $ndiskon1     = str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                            $ndiskon2     = str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                            $ndiskon3     = str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                            $vdiskon1     = str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                            $vdiskon2     = str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                            $vdiskon3     = str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                            $vdiskonplus  = str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                            $vtotal       = str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                            $vtotaldiskon = str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                            $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                            if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                                $this->mmaster->insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
                            }
                        }
                        if ($this->db->trans_status() === FALSE) {
                            $this->db->trans_rollback();
                            $data = array(
                                'sukses' => false,
                                'kode'   => $idocument,
                                'id'     => $id
                            );
                        } else {
                            $this->db->trans_commit();
                            $data = array(
                                'sukses' => true,
                                'kode'   => $idocument,
                                'id'     => $id
                            );
                            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
                        }
                    }
                } else {
                    $data = array(
                        'sukses' => false,
                        'kode'   => $idocument,
                        'id'     => null
                    );
                }
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU EDIT  ----------*/

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'idcustomer' => $this->uri->segment(8),
            'datacustomer' => $this->mmaster->get_data($this->uri->segment(8))->row(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'salesman'   => $this->mmaster->sales()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7)),
            'number'     => "SPB-" . date('ym') . "-123456",
            'jenisbarang' => $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id IN (1,3)"),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group'       => $this->mmaster->get_group(),
            'city'          => $this->mmaster->getcity($this->uri->segment(9))->result(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'brandbarang'  => $this->mmaster->get_brand_barang()->result(),
            'periodekunjungan'  => $this->mmaster->get_periode_kunjungan()->result(),
            'statuscustomer'  => $this->mmaster->get_status_customer()->result(),
            'agama'  => $this->mmaster->get_agama()->result(),
            'accessible_by'  => $this->mmaster->get_accessible_by()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customerstatus'  => $this->mmaster->get_customer_status()->result(),
            'payment'  => $this->mmaster->get_payment()->result(),
            'statuspernikahan'  => $this->mmaster->get_status_pernikahan()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customergroup' => $this->mmaster->get_group(),
            'kepalapusat'   => $this->mmaster->getpusat($this->uri->segment(10), $this->uri->segment(11))->result()
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        /* if($this->uri->segment(12) == 'web') { */
        $this->load->view($this->global['folder'] . '/vformedit', $data);
        /* } else {
            $this->load->view($this->global['folder'].'/vformedit_mobile', $data);
        } */
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcustomer             = $this->input->post('idcustomer', TRUE);
        $icustomer              = $this->input->post('icustomer', TRUE);
        $d_survey               = formatYmd(_post('d_survey'));
        $iperiodekunjungan      = _post('iperiodekunjungan');
        $iprovinsi              = _post('iprovinsi');
        $ikota                  = _post('ikota');
        $ikecamatan             = _post('ikecamatan');
        $ikelurahan             = _post('ikelurahan');
        $ilatitude              = _post('ilatitude');
        $ilongitude             = _post('ilongitude');
        $ecustomername          = _post('ecustomername', TRUE);
        $iarea                  = _post('iarea', TRUE);
        $ecity                  = _post('ecity', TRUE);
        $ecustomeraddress       = _post('ecustomeraddress', TRUE);
        $e_shipping_address     = _post('e_shipping_address', TRUE);
        $e_billing_address      = _post('e_billing_address', TRUE);
        $epenandatoko           = _post('epenandatoko', TRUE);
        $ecustomerphone         = _post('ecustomerphone', TRUE);
        $ecustomerfax           = _post('ecustomerfax', TRUE);
        $nbuildingm2            = _post('nbuildingm2', TRUE);
        $tanggal                = formatYmd(_post('tanggal', TRUE));
        $d_start                = formatYmd(_post('d_start', TRUE));
        $istatuscustomer        = _post('istatuscustomer', TRUE);
        $epostalcode            = _post('epostalcode', TRUE);
        $i_nik                  = _post('i_nik', TRUE);
        $e_nik_name             = _post('e_nik_name', TRUE);
        $tempat_lahir_owner     = _post('tempat_lahir_owner', TRUE);
        $tanggal_lahir_owner    = formatYmd(_post('tanggal_lahir_owner', TRUE));
        $e_jenis_kelamin_owner  = _post('e_jenis_kelamin_owner', TRUE);
        $iagama                 = _post('iagama', TRUE);
        $ecustomercontact       = _post('ecustomercontact', TRUE);
        $eemail                 = _post('eemail', TRUE);
        $numur                  = _post('numur', TRUE);
        $nama_pasangan_pemilik  = _post('nama_pasangan_pemilik', TRUE);
        $tempat_lahir_pasangan_owner  = _post('tempat_lahir_pasangan_owner', TRUE);
        $d_birth_pasangan_owner = formatYmd(_post('d_birth_pasangan_owner', TRUE));
        $n_umur_pasangan        = _post('n_umur_pasangan', TRUE);
        $e_nik_alamat           = _post('e_nik_alamat', TRUE);
        $e_alamat_rumah         = _post('e_alamat_rumah', TRUE);
        $fcustomerpkp           = _post('fcustomerpkp', TRUE);
        if (isset($fcustomerpkp)) {
            $fpkp = 't';
        } else {
            $fpkp = 'f';
        }
        $i_accessible_by        = _post('i_accessible_by', TRUE);
        $fbiayaparkir           = _post('fbiayaparkir', TRUE);
        if (isset($fbiayaparkir)) {
            $fbiayaparkir = 't';
        } else {
            $fbiayaparkir = 'f';
        }
        $fbiayakuli             = _post('fbiayakuli', TRUE);
        if (isset($fbiayakuli)) {
            $fbiayakuli = 't';
        } else {
            $fbiayakuli = 'f';
        }
        $fcustomerkonsinyasi    = _post('fcustomerkonsinyasi', TRUE);
        if (isset($fcustomerkonsinyasi)) {
            $fkonsinyasi = 't';
        } else {
            $fkonsinyasi = 'f';
        }
        $ncustomertop           = _post('ncustomertop', TRUE);
        $n_top_print            = _post('n_top_print', TRUE);
        $ncustomerdiscount      = _post('ncustomerdiscount1', TRUE);
        $ncustomerdiscount2     = _post('ncustomerdiscount2', TRUE);
        $ncustomerdiscount3     = _post('ncustomerdiscount3', TRUE);
        $iharga                 = _post('iharga', TRUE);
        $plafon             = _post('plafon', TRUE);
        $fppn = _post('fppn', TRUE);
        if (isset($fppn)) {
            $fppn = 't';
        } else {
            $fppn = 'f';
        }

        $fdiskonfleksibel = _post('fdiskonfleksibel', TRUE);
        if (isset($fdiskonfleksibel)) {
            $fdiskonfleksibel = 't';
        } else {
            $fdiskonfleksibel = 'f';
        }
        $epicname             = _post('epicname', TRUE);
        $epicphone             = _post('epicphone', TRUE);
        $icustomernpwp          = _post('icustomernpwp', TRUE);
        $id_customer_idtku      = _post('id_customer_idtku', TRUE);
        $ecustomernpwpname      = _post('ecustomernpwpname', TRUE);
        $icustomerpwpaddress    = _post('icustomerpwpaddress', TRUE);
        $ibank                  = _post('ibank', TRUE);
        $inorekening            = _post('inorekening', TRUE);
        $enamarekening          = _post('enamarekening', TRUE);
        $ibank2                  = _post('ibank2', TRUE);
        $inorekening2            = _post('inorekening2', TRUE);
        $enamarekening2          = _post('enamarekening2', TRUE);
        $ibank3                  = _post('ibank3', TRUE);
        $inorekening3            = _post('inorekening3', TRUE);
        $enamarekening3          = _post('enamarekening3', TRUE);
        $ekompetitor1          = _post('ekompetitor1', TRUE);
        $ekompetitor2          = _post('ekompetitor2', TRUE);
        $ekompetitor3          = _post('ekompetitor3', TRUE);
        $fkontrabon = _post('fkontrabon', TRUE);
        if (isset($fkontrabon)) {
            $fkontrabon = 't';
        } else {
            $fkontrabon = 'f';
        }
        $f_meterai = _post('f_meterai', TRUE);
        if (isset($f_meterai)) {
            $f_meterai = 't';
        } else {
            $f_meterai = 'f';
        }
        $eekspedisipelanggan          = _post('eekspedisipelanggan', TRUE);
        $eekspedisibayar          = _post('eekspedisibayar', TRUE);
        $igroup                 = _post('igroup', TRUE);
        $itypeindustry          = _post('itypeindustry', TRUE);
        $ilevelcompany          = _post('ilevelcompany', TRUE);
        $ikepalapusat           = _post('ikepalapusat', TRUE);
        $i_kode_group_bayar     = _post('i_kode_group_bayar');
        $id_brand = _post('id_brand[]');
        if ($id_brand != null) {
            $id_brand = '{' . to_pg_array($id_brand) . '}';
        }
        $id_company_customer = _post('id_company_customer');
        $istatus     = _post('istatus');
        $ipayment     = _post('ipayment');
        $istatuspernikahan     = _post('istatuspernikahan');

        $id             = $this->input->post('id', TRUE);
        $idocumentold   = $this->input->post('idocumentold', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $ibagianold     = $this->input->post('ibagianold', TRUE);
        $idsales        = $this->input->post('isales', TRUE);
        $ireferensi     = $this->input->post('ireferensi', TRUE);
        $id_jenis_barang_keluar     = $this->input->post('id_jenis_barang_keluar', TRUE);
        $nppn     = $this->input->post('nppn', TRUE);
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $jml            = $this->input->post('jml', TRUE);
        $d_survey               = _post('d_survey');
        $i_kode_group_bayar = _post('i_kode_group_bayar');
        $id_brand = _post('id_brand[]');
        if ($id_brand != null) {
            $id_brand = '{' . to_pg_array($id_brand) . '}';
        }

        $f_spb_stockdaerah            = $this->input->post('f_spb_stockdaerah', TRUE);

        if ($f_spb_stockdaerah == "on") {
            $f_spb_stockdaerah = 't';
        } else {
            $f_spb_stockdaerah = 'f';
        }
        if ($icustomer != '') {
            $cekada = $this->mmaster->cek_data($icustomer);
            if ($cekada->num_rows() > 0) {
                if ($id != '' && $idocument != '' && $ddocument != '' && $ibagian != '' && $idcustomer != '' && $jml > 0) {
                    $cekkode = $this->mmaster->cek_kode_edit($idocument, $ibagian, $idocumentold, $ibagianold);
                    if ($cekkode->num_rows() > 0) {
                        $data = array(
                            'sukses' => 'ada',
                            'kode'   => $idocument,
                            'id'     => null
                        );
                    } else {
                        $this->db->trans_begin();
                        $this->mmaster->update($idcustomer, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar, $id_brand, $id_company_customer, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon);
                        $this->mmaster->updateheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $iarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $iharga, $id_jenis_barang_keluar, $nppn, $f_spb_stockdaerah);
                        $this->mmaster->delete($id);
                        for ($i = 1; $i <= $jml; $i++) {
                            $idproduct    = $this->input->post('idproduct' . $i, TRUE);
                            $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                            $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                            $ndiskon1     = str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                            $ndiskon2     = str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                            $ndiskon3     = str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                            $vdiskon1     = str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                            $vdiskon2     = str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                            $vdiskon3     = str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                            $vdiskonplus  = str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                            $vtotal       = str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                            $vtotaldiskon = str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                            $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                            if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                                $this->mmaster->insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
                            }
                        }
                        if ($this->db->trans_status() === FALSE) {
                            $this->db->trans_rollback();
                            $data = array(
                                'sukses' => false,
                                'kode'   => $idocument,
                                'id'     => $id
                            );
                        } else {
                            $this->db->trans_commit();
                            $data = array(
                                'sukses' => true,
                                'kode'   => $idocument,
                                'id'     => $id
                            );
                            $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                        }
                    }
                } else {
                    $data = array(
                        'sukses' => false,
                        'kode'   => $idocument,
                        'id'     => null
                    );
                }
            } else {
                $data = array(
                    'sukses' => false,
                    'kode'      => 'Kode Lang Sudah Ada',
                    'id'        => ''
                );
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'      => 'Kode Lang Tidak Ada',
                'id'        => ''
            );
        }
        echo json_encode($data);
    }

    /*----------  MEMBUKA MENU APPROVE  ----------*/

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'idcustomer' => $this->uri->segment(8),
            'datacustomer' => $this->mmaster->get_data($this->uri->segment(8))->row(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7)),
            'salesman'   => $this->mmaster->sales()->result(),
            'number'     => "SPB-" . date('ym') . "-123456",
            'jenisbarang' => $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id IN (1,3)"),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group'       => $this->mmaster->get_group(),
            'city'          => $this->mmaster->getcity($this->uri->segment(9))->result(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'brandbarang'  => $this->mmaster->get_brand_barang()->result(),
            'periodekunjungan'  => $this->mmaster->get_periode_kunjungan()->result(),
            'statuscustomer'  => $this->mmaster->get_status_customer()->result(),
            'agama'  => $this->mmaster->get_agama()->result(),
            'accessible_by'  => $this->mmaster->get_accessible_by()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customerstatus'  => $this->mmaster->get_customer_status()->result(),
            'payment'  => $this->mmaster->get_payment()->result(),
            'statuspernikahan'  => $this->mmaster->get_status_pernikahan()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customergroup' => $this->mmaster->get_group(),
            'kepalapusat'   => $this->mmaster->getpusat($this->uri->segment(10), $this->uri->segment(11))->result()
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function approval_customer()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'idcustomer' => $this->uri->segment(8),
            'datacustomer' => $this->mmaster->get_data($this->uri->segment(8))->row(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7)),
            'salesman'   => $this->mmaster->sales()->result(),
            'number'     => "SPB-" . date('ym') . "-123456",
            'jenisbarang' => $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id IN (1,3)"),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group'       => $this->mmaster->get_group(),
            'city'          => $this->mmaster->getcity($this->uri->segment(9))->result(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'brandbarang'  => $this->mmaster->get_brand_barang()->result(),
            'periodekunjungan'  => $this->mmaster->get_periode_kunjungan()->result(),
            'statuscustomer'  => $this->mmaster->get_status_customer()->result(),
            'agama'  => $this->mmaster->get_agama()->result(),
            'accessible_by'  => $this->mmaster->get_accessible_by()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customerstatus'  => $this->mmaster->get_customer_status()->result(),
            'payment'  => $this->mmaster->get_payment()->result(),
            'statuspernikahan'  => $this->mmaster->get_status_pernikahan()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customergroup' => $this->mmaster->get_group(),
            'kepalapusat'   => $this->mmaster->getpusat($this->uri->segment(10), $this->uri->segment(11))->result()
        );

        $this->Logger->write('Membuka Menu Approve Customer ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprovecustomer', $data);
    }

    /*----------  MEMBUKA FORM DETAIL  ----------*/

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Detail " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'bagian'     => $this->mmaster->bagian()->result(),
            'idcustomer' => $this->uri->segment(8),
            'datacustomer' => $this->mmaster->get_data($this->uri->segment(8))->row(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7)),
            'salesman'   => $this->mmaster->sales()->result(),
            'number'     => "SPB-" . date('ym') . "-123456",
            'jenisbarang' => $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id IN (1,3)"),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group'       => $this->mmaster->get_group(),
            'city'          => $this->mmaster->getcity($this->uri->segment(9))->result(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'brandbarang'  => $this->mmaster->get_brand_barang()->result(),
            'periodekunjungan'  => $this->mmaster->get_periode_kunjungan()->result(),
            'statuscustomer'  => $this->mmaster->get_status_customer()->result(),
            'agama'  => $this->mmaster->get_agama()->result(),
            'accessible_by'  => $this->mmaster->get_accessible_by()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customerstatus'  => $this->mmaster->get_customer_status()->result(),
            'payment'  => $this->mmaster->get_payment()->result(),
            'statuspernikahan'  => $this->mmaster->get_status_pernikahan()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customergroup' => $this->mmaster->get_group(),
            'kepalapusat'   => $this->mmaster->getpusat($this->uri->segment(10), $this->uri->segment(11))->result()

        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $table = $this->e_database;
        if ($istatus == '2') {
            $cek_spb = $this->mmaster->cek_spb($id)->row();
            if ($cek_spb->d_approve == '' && $cek_spb->d_approve == null) {
                echo json_encode('approve_pelanggan');
                return;
            }

            if ($cek_spb->d_check == '' && $cek_spb->d_check == null) {
                echo json_encode('check');
                return;
            }
        }
        if ($istatus == '6') {
            $awal = $this->Logger->cek_data($id, $this->i_menu, $table, $this->id_primary, $this->i_approve_urutan)->row();
            if ($this->level != $awal->i_level) {
                echo json_encode('level');
                return;
            }
        }
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function statuschange()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idcustomer = $this->input->post('idcustomer', TRUE);
        $id = $this->input->post('id', TRUE);
        $istatus = $this->input->post('istatus', TRUE);
        if ($idcustomer == '') {
            $idcustomer = $this->uri->segment(4);
        }
        if ($idcustomer != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->statuschange($idcustomer, $id, $istatus);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id Customer : ' . $idcustomer . ' & Id SPB : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function check_spb()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'dfrom'      => $this->uri->segment(5),
            'dto'        => $this->uri->segment(6),
            'idcustomer' => $this->uri->segment(8),
            'datacustomer' => $this->mmaster->get_data($this->uri->segment(8))->row(),
            'bagian'     => $this->mmaster->bagian()->result(),
            'salesman'   => $this->mmaster->sales()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7)),
            'number'     => "SPB-" . date('ym') . "-123456",
            'jenisbarang' => $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id IN (1,3)"),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group'       => $this->mmaster->get_group(),
            'city'          => $this->mmaster->getcity($this->uri->segment(9))->result(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'brandbarang'  => $this->mmaster->get_brand_barang()->result(),
            'periodekunjungan'  => $this->mmaster->get_periode_kunjungan()->result(),
            'statuscustomer'  => $this->mmaster->get_status_customer()->result(),
            'agama'  => $this->mmaster->get_agama()->result(),
            'accessible_by'  => $this->mmaster->get_accessible_by()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customerstatus'  => $this->mmaster->get_customer_status()->result(),
            'payment'  => $this->mmaster->get_payment()->result(),
            'statuspernikahan'  => $this->mmaster->get_status_pernikahan()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customergroup' => $this->mmaster->get_group(),
            'kepalapusat'   => $this->mmaster->getpusat($this->uri->segment(10), $this->uri->segment(11))->result()
        );

        $this->Logger->write('Membuka Menu Check ' . $this->global['title']);
        /* if($this->uri->segment(12) == 'web') { */
        $this->load->view($this->global['folder'] . '/vformcheck', $data);
        /* } else {
            $this->load->view($this->global['folder'].'/vformedit_mobile', $data);
        } */
    }

    public function update_check_spb()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', true);
        $e_check = $this->input->post('e_check', true);

        $this->db->trans_begin();
        $this->mmaster->update_check_spb($id, $e_check);
        if (($this->db->trans_status() === False)) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Check Data ' . $this->global['title'] . ' Kode : ' . $id);
            $data = array(
                'sukses'    => true,
                'kode'      => $id,
                'id'        => $id,
            );
        }
        echo json_encode($data);
    }

    /*----------  UPDATE PLAFON DAN TOP  ----------*/
    public function udpateplafontop()
    {
        $idcustomer = $this->input->post('idcustomer', true);
        $ncustomertop = str_replace(',', '', $this->input->post('ncustomertop', true));
        $n_top_print = str_replace(',', '', $this->input->post('n_top_print', true));
        $plafon = str_replace(',', '', $this->input->post('plafon', true));
        $this->db->trans_begin();
        $this->mmaster->udpateplafontop($idcustomer, $ncustomertop, $n_top_print, $plafon);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update TOP print, TOP, dan Plafon di ' . $this->global['folder'] . ' dengan Id : ' . $idcustomer);
            echo json_encode(true);
        }
    }

    /*----------  REDIRECT KE FORM TRANSFER  ----------*/

    public function transfer()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $customer = $this->input->post('idcustomer');
        if ($customer == '') {
            $customer  = $this->uri->segment(6);
            if ($customer == '') {
                $customer = 'SD';
            }
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => date('d-m-Y', strtotime($dfrom)),
            'dto'        => date('d-m-Y', strtotime($dto)),
            'idcustomer' => $customer,
            'customer'   => $this->mmaster->customertransfer()->result(),
        );

        $this->Logger->write('Membuka Menu List Transfer ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlistop', $data);
    }

    /*----------  DAFTAR DATA TRANSFER OP  ----------*/

    public function datatransfer()
    {
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }
        $icustomer = $this->input->post('idcustomer', TRUE);
        if ($icustomer == '') {
            $icustomer = $this->uri->segment(6);
        }

        echo $this->mmaster->datatransfer($this->global['folder'], $this->i_menu, $dfrom, $dto, $icustomer);
    }

    /*----------  PROSES SIMPAN DATA  ----------*/

    public function prosesdata()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom    = $this->input->post('dfrom', true);
        $dto      = $this->input->post('dto', true);

        $customer = [];
        $op       = [];
        if ($this->input->post('jml', true) > 0) {
            for ($i = 1; $i <= $this->input->post('jml', true); $i++) {
                $check      = $this->input->post('chk' . $i, true);
                $iop        = $this->input->post('iop' . $i, true);
                $idcustomer = $this->input->post('idcustomer' . $i, true);
                if ($check == 'on') {
                    array_push($customer, $idcustomer);
                    array_push($op, $iop);
                }
            }
        }
        $customer   = array_unique($customer);
        $op         = array_unique($op);
        $idcustomer = implode(",", $customer);
        $op         = "'" . implode("','", $op) . "'";

        if (count($customer) == 1) {
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Transfer " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'data'       => $this->mmaster->dataheader($idcustomer)->row(),
                'idcustomer' => $idcustomer,
                'datadetail' => $this->mmaster->datadetail($idcustomer, $op, $dfrom, $dto)->result(),
                'dataop'     => $op,
                'dfrom'      => $dfrom,
                'dto'        => $dto,
                'bagian'     => $this->mmaster->bagian()->result(),
            );
            $this->Logger->write('Membuka Menu Transfer Item ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vformtransfer', $data);
        } else {
            echo '<script>
            swal({
                title: "Maaf :(",
                text: "Distributor Tidak Boleh Beda!",
                showConfirmButton: true,
                type: "error",
                },function(){
                    show("' . $this->global['folder'] . '/cform/transfer/' . $dfrom . '/' . $dto . '","#main");
                    });
            </script>';
        }
    }


    /*----------  CHECK REFERENSI ----------*/
    public function checkreferensi()
    {

        $dataop        = $this->input->post('dataop', TRUE);
        $idcustomer    = $this->input->post('idcustomer', TRUE);

        $and   = "AND i_referensi IN (" . $dataop . ")";

        $cek = $this->db->query("
                SELECT string_agg(i_referensi, ',') as i_referensi from tm_spb where id_customer = $idcustomer and id_company = $this->company and i_status in ('1','2','3', '6') $and
            ", FALSE);

        if ($cek->row()->i_referensi == null) {
            $data = array(
                'sukses' => true,
                'kode'   => ''
            );
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $cek->row()->i_referensi
            );
        }
        echo json_encode($data);
    }

    /*----------  SIMPAN DATA TRANSFER ----------*/

    public function simpantransfer()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }


        $ibagian        = $this->input->post('ibagian', TRUE);
        $idcustomer     = $this->input->post('idcustomer', TRUE);
        $ecustomername  = $this->input->post('ecustomer', TRUE);
        $etypespb       = $this->input->post('etypespb', TRUE);
        $ndiskon1       = str_replace(",", "", $this->input->post('vdiscount1', TRUE));
        $ndiskon2       = str_replace(",", "", $this->input->post('vdiscount2', TRUE));
        $ndiskon3       = str_replace(",", "", $this->input->post('vdiscount3', TRUE));
        $idharga        = $this->input->post('idharga', TRUE);
        $idarea         = $this->db->query("select id_area  from tr_customer where id = $idcustomer")->row()->id_area; //$this->input->post('idarea', TRUE);

        $jml            = $this->input->post('jml', TRUE);
        $xdocument      = '';
        $idocument      = '';

        $nppn = $this->db->query("select n_tax from public.tr_tax_amount where f_active = true and current_date between d_start and d_finish", false)->row()->n_tax;
        if ($idharga != '' && $ibagian != '' && $idcustomer != '' && $jml > 0) {
            $this->db->trans_begin();
            $group_ref = '';
            for ($i = 0; $i <= $jml; $i++) {
                $ireferensi = $this->input->post('iop' . $i, TRUE);
                //$idarea     = $this->input->post('idarea'.$i, TRUE);
                $i_area_distributor  = $this->input->post('i_area_distributor' . $i, TRUE);
                $idproduct  = $this->input->post('idproduct' . $i, TRUE);
                $nquantity  = str_replace(",", "", $this->input->post('qty' . $i, TRUE));
                $vprice     = str_replace(",", "", $this->input->post('harga' . $i, TRUE));
                $eremark    = $this->input->post('eremark' . $i, TRUE);
                $ceklis     = $this->input->post('ceklis' . $i, TRUE);
                if ($ceklis == "on" && $nquantity > 0 && $idproduct != "") {

                    // $cekspb = $this->mmaster->cekspb($ireferensi,$idcustomer);
                    // if ($cekspb->num_rows()==0) {
                    //     if ($group_ref == '') {
                    //         $id = $this->mmaster->runningid();
                    //         $idocument  = $this->mmaster->runningnumber(date('ym'),date('Y'),$ibagian);
                    //         $ddocument  = date('Y-m-d');
                    //     } else if ($group_ref != $ireferensi) {
                    //         $id = $this->mmaster->runningid();
                    //     } else {
                    //         $id = $this->mmaster->notrunningid();
                    //     }
                    //     $group_ref = $this->input->post('iop'.$i, TRUE);
                    // }
                    $cekspb = $this->mmaster->cekspb($ireferensi, $idcustomer);
                    if ($cekspb->num_rows() > 0) {
                        $id = $this->mmaster->notrunningid();
                    } else {
                        $id = $this->mmaster->runningid();
                        $idocument  = $this->mmaster->runningnumber(date('ym'), date('Y'), $idarea, $idcustomer);
                        $ddocument  = date('Y-m-d');
                        $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, 1, $ireferensi, 0, 0, 0, 0, '', 0, $idharga, 'Transfer', 1, $nppn, $i_area_distributor, 'f');
                    }
                    $jumlah   = $nquantity * $vprice;
                    $vdiskon1 = $jumlah * ($ndiskon1 / 100);
                    $vdiskon2 = ($jumlah - $vdiskon1) * ($ndiskon2 / 100);
                    $vdiskon3 = ($jumlah - $vdiskon1 - $vdiskon2) * ($ndiskon3 / 100);
                    $vdiskonplus  = 0;
                    $vtotaldiskon = $vdiskon1 + $vdiskon2 + $vdiskon3 + $vdiskonplus;
                    $vtotal   = $jumlah - $vtotaldiskon;
                    $this->mmaster->insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
                    if ($cekspb->num_rows() <= 0) {
                        $xdocument .= $idocument . " - ";
                    }
                    $this->mmaster->update_spb_new_word($id);
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => substr($xdocument, 0, -3),
                    'id'     => $id
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses' => true,
                    'kode'   => substr($xdocument, 0, -3),
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data Transfer ' . $this->global['title'] . ' Id : ' . $id);
            }
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $xdocument,
                'id'     => null
            );
        }
        echo json_encode($data);
    }

    /*----------  REDIRECT KE FORM TAMBAH KONVERSI ----------*/

    public function konversi()
    {

        $data = check_role($this->i_menu_konversi, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'] . " Dari Fc",
            'title_list' => 'List ' . $this->global['title'],
            'bagian'     => $this->mmaster->bagian()->result(),
            'area'       => $this->mmaster->area()->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'number'     => "SPB-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformkonversi', $data);
    }

    /*----------  GET DETAIL CUSTOMER & REFERENSI  ----------*/

    public function getdetailref()
    {
        header("Content-Type: application/json", true);
        $query  = array(
            'head'   => $this->mmaster->getdetailcustomer($this->input->post('idcustomer'))->row(),
            'detail' => $this->mmaster->getdetailforecast($this->input->post('idcustomer'), $this->input->post('ireferensi'))->result_array(),
        );
        echo json_encode($query);
    }

    /*----------  REDIRECT KE FORM CETAK  ----------*/

    public function cetak()
    {

        $data = check_role($this->i_menu, 5);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Cetak " . $this->global['title'],
            'id'         => $this->uri->segment(4),
            'bagian'     => $this->mmaster->bagian()->result(),
            'area'       => $this->mmaster->area(),
            'datacustomer' => $this->mmaster->get_data($this->uri->segment(6))->row(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4)),
            'datadetail' => $this->mmaster->edititem_grouped($this->uri->segment(4), $this->uri->segment(5)),
            'history'    => $this->mmaster->history($this->uri->segment(5), $this->uri->segment(6))->row(),
            'dhistory'   => $this->uri->segment(5),
            'piutang'    => $this->mmaster->piutang($this->uri->segment(6)),
        );

        $this->Logger->write('Membuka Menu Cetak ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformprint', $data);
    }

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint()
    {

        $id = $this->input->post('id', true);
        $this->db->trans_begin();
        $this->mmaster->updateprint($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo 'fail';
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Print ' . $this->global['folder'] . ' Id : ' . $id);
            echo $id;
        }
    }

    /*----------  GET FORECAST  ----------*/
    public function getforecast()
    {
        $filter = [];
        $idcustomer  = $this->input->get('idcustomer');
        $data   = $this->mmaster->getforecast(str_replace("'", "", $this->input->get('q')), $idcustomer);
        if ($idcustomer != '') {
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->periode,
                        'text' => $key->bulan . " " . $key->tahun
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Data Tidak Ada',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih Pelanggan',
            );
        }
        echo json_encode($filter);
    }

    public function refresh_ulang()
    {
        $response = [
            'status' => 'error',
            'message' => 'An error occured'
        ];

        $id = decrypt_url($this->input->post('id', true));
        // $id = $this->input->post('id', true);

        $this->db->trans_begin();
        $this->mmaster->refresh_ulang($id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Refresh Ulang ' . $this->global['folder'] . ' Id : ' . $id);

            $response['status'] = 'success';
            $response['message'] = 'Refresh ulang FC berhasil';
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */