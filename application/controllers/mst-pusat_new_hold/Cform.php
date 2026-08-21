<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
/* use PhpOffice\PhpSpreadsheet\Style\Fill; */
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment; */
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as ReaderXlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010807';

    public $f_jasa = null;

    /* untuk validasi upload */
    public $data_periode_kunjungan = null;
    public $data_provinsi = null;
    public $data_kota = null;
    public $data_kecamatan = null;
    public $data_kelurahan = null;
    public $data_area = null;
    public $data_city = null;
    public $data_status_customer = null;
    public $data_agama = null;
    public $data_status_pernikahan = null;
    public $data_accessible_by = null;
    public $data_harga_kode = null;
    public $data_price_group_konsinyasi = null;
    public $data_supplier_group = null;
    public $data_type_industry = null;
    public $data_level_perusahaan = null;
    public $data_kepala_pusat = null;
    public $data_kode_group_bayar = null;
    public $data_brand = null;
    public $data_customer_status = null;
    public $data_customer_payment = null;

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->load->model($this->global['folder'] . '/mmaster');

        $this->f_jasa = $this->mmaster->get_f_jasa();

        $this->init();
    }

    private function set_global_variable($query, $data_variable)
    {
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            if ($query->row()->result == null || $query->row()->result == '') {
                $this->{$data_variable} = [];
                return;
            }
            foreach (json_decode($query->row()->result, true) as $key => $row) {
                foreach ($row as $k => $v) {
                    if (!array_key_exists($v, $result)) {
                        $result[$v] = (array) $v;
                    }
                }
            }

            if (!empty($result)) {
                $this->{$data_variable} = $result;
            }
        }
    }

    protected function init()
    {
        $query = $this->mmaster->get_list_periode_kunjungan();
        $this->set_global_variable($query, 'data_periode_kunjungan');

        $query = $this->mmaster->get_list_provinsi();
        $this->set_global_variable($query, 'data_provinsi');

        $query = $this->mmaster->get_list_kota();
        $this->set_global_variable($query, 'data_kota');

        $query = $this->mmaster->get_list_kecamatan();
        $this->set_global_variable($query, 'data_kecamatan');

        $query = $this->mmaster->get_list_kelurahan();
        $this->set_global_variable($query, 'data_kelurahan');

        $query = $this->mmaster->get_list_area();
        $this->set_global_variable($query, 'data_area');

        $query = $this->mmaster->get_list_city();
        $this->set_global_variable($query, 'data_city');

        $query = $this->mmaster->get_list_status_customer();
        $this->set_global_variable($query, 'data_status_customer');

        $query = $this->mmaster->get_list_agama();
        $this->set_global_variable($query, 'data_agama');

        $query = $this->mmaster->get_list_status_pernikahan();
        $this->set_global_variable($query, 'data_status_pernikahan');

        $query = $this->mmaster->get_list_accessible_by();
        $this->set_global_variable($query, 'data_accessible_by');

        $query = $this->mmaster->get_list_harga_kode();
        $this->set_global_variable($query, 'data_harga_kode');

        $query = $this->mmaster->get_list_price_group_konsinyasi();
        $this->set_global_variable($query, 'data_price_group_konsinyasi');

        $query = $this->mmaster->get_list_supplier_group();
        $this->set_global_variable($query, 'data_supplier_group');

        $query = $this->mmaster->get_list_type_industry();
        $this->set_global_variable($query, 'data_type_industry');

        $query = $this->mmaster->get_list_level_perusahaan();
        $this->set_global_variable($query, 'data_level_perusahaan');

        $query = $this->mmaster->get_list_kepala_pusat();
        $this->set_global_variable($query, 'data_kepala_pusat');

        $query = $this->mmaster->get_list_kode_group_bayar();
        $this->set_global_variable($query, 'data_kode_group_bayar');

        $query = $this->mmaster->get_list_brand();
        $this->set_global_variable($query, 'data_brand');

        $query = $this->mmaster->get_list_customer_status();
        $this->set_global_variable($query, 'data_customer_status');

        $query = $this->mmaster->get_list_customer_payment();
        $this->set_global_variable($query, 'data_customer_payment');
    }


    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function statuschange()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_status = $this->input->post('i_status', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->statuschange($id, $i_status);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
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
            'f_jasa' => $this->f_jasa,
            'list_company_erp' => $this->mmaster->list_company_erp()
        );


        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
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

    public function get_price_group()
    {
        $filter = [];
        $data = $this->mmaster->get_price_group(str_replace("'", "", $this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->e_price_name
            );
        }
        echo json_encode($filter);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_data($this->input->post('kode', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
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
        $id_price_group_konsinyasi = '{' . implode(',', array_map('intval', (array) _post('id_price_group_konsinyasi'))) . '}';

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
        $id                     = $this->mmaster->runningid();

        if ($icustomer != '') {
            $cekada = $this->mmaster->cek_data($icustomer);
            if ($cekada->num_rows() > 0) {
                $data = array(
                    'sukses' => false
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->insert($id, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar, $id_brand, $id_company_customer, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon, $id_price_group_konsinyasi);
                if (($this->db->trans_status() === False)) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $icustomer);
                    $data = array(
                        'sukses'    => true,
                        'kode'      => $icustomer,
                        'id'        => $id,
                    );
                }
            }
        } else {
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->uri->segment(4);
        /* $iarea          = $this->uri->segment(5);
        $icustomergroup = $this->uri->segment(6);
        $ilevelcompany  = $this->uri->segment(7); */

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'data'          => $this->mmaster->get_data($id)->row(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            // 'city'          => $this->mmaster->getcity($iarea)->result(),
            'i_group' => $this->mmaster->get_group(),
            // 'kepalapusat'   => $this->mmaster->getpusat($icustomergroup, $ilevelcompany)->result(),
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
            'f_jasa' => $this->f_jasa,
            'list_company_erp' => $this->mmaster->list_company_erp()
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id                     = $this->input->post('id', TRUE);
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
        $id_price_group_konsinyasi = '{' . implode(',', array_map('intval', (array) _post('id_price_group_konsinyasi'))) . '}';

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

        if ($icustomer != '') {
            $cekada = $this->mmaster->cek_data($icustomer);
            if ($cekada->num_rows() > 0) {
                $this->db->trans_begin();
                $this->mmaster->update($id, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar, $id_brand, $id_company_customer, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon, $id_price_group_konsinyasi);
                if (($this->db->trans_status() === False)) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $icustomer);
                    $data = array(
                        'sukses'    => true,
                        'kode'      => $icustomer,
                        'id'        => $id,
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
        $this->load->view('pesan2', $data);
    }

    public function view()
    {

        $id             = $this->uri->segment(4);
        /* $iarea          = $this->uri->segment(5);
        $icustomergroup = $this->uri->segment(6);
        $ilevelcompany  = $this->uri->segment(7); */

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'data'          => $this->mmaster->get_data($id)->row(),
            'typeindustry'  => $this->mmaster->get_type_industry()->result(),
            'levelcompany'  => $this->mmaster->get_level_company()->result(),
            'bank'          => $this->mmaster->bank(),
            'area'          => $this->mmaster->area(),
            'harga'         => $this->mmaster->harga(),
            'i_group' => $this->mmaster->get_group(),
            'brandbarang'  => $this->mmaster->get_brand_barang()->result(),
            'periodekunjungan'  => $this->mmaster->get_periode_kunjungan()->result(),
            'statuscustomer'  => $this->mmaster->get_status_customer()->result(),
            'agama'  => $this->mmaster->get_agama()->result(),
            'accessible_by'  => $this->mmaster->get_accessible_by()->result(),
            'all_kode_group_bayar' => $this->mmaster->get_all_kode_group_bayar($this->id_company)->result(),
            'customerstatus'  => $this->mmaster->get_customer_status()->result(),
            'payment'  => $this->mmaster->get_payment()->result(),
            'statuspernikahan'  => $this->mmaster->get_status_pernikahan()->result(),
            // 'kepalapusat'   => $this->mmaster->getpusat($icustomergroup, $ilevelcompany)->result(),
            'f_jasa' => $this->f_jasa,
            'list_company_erp' => $this->mmaster->list_company_erp()
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function cetak()
    {

        $id             = $this->uri->segment(4);

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'id'            => $id,
            'row'          => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformrpt', $data);
    }

    private function data_example()
    {
        return [
            [
                'Tanggal Survey Toko' => '2026-02-01',
                'Periode Kunjungan' => '07',
                'Kode Pelanggan*' => 'C0030',
                'Provinsi*' => 'JAWA BARAT',
                'Kota / Kabupaten*' => 'KOTA CIMAHI',
                'Kecamatan*' => 'CIMAHI SELATAN',
                'Kelurahan*' => 'UTAMA',
                'Latitude*' => '-6.901220334',
                'Longitude*' => '107.5472326',
                'Nama Customer*' => 'CV. DUTA SETIA GARMEN',
                'Area*' => 'PUSAT',
                'Kota*' => 'BANDUNG',
                'Alamat*' => 'JALAN INDUSTRI IV, 3, UTAMA, CIMAHI SELATAN, KOTA CIMAHI, JAWA BARAT, 40533',
                'Alamat Kirim*' => 'JALAN INDUSTRI IV, 3, UTAMA, CIMAHI SELATAN, KOTA CIMAHI, JAWA BARAT, 40533',
                'Alamat Penagihan*' => 'JALAN INDUSTRI IV, 3, UTAMA, CIMAHI SELATAN, KOTA CIMAHI, JAWA BARAT, 40533',
                'Penanda Toko' => 'Ada Aspalnya',
                'Nomor Telepon' => '085858595960',
                'Fax' => '123456',
                'Luas Toko (M2)' => '100',
                'Tanggal Daftar*' => '2026-02-01',
                'Tanggal Mulai Usaha' => '2030-02-01',
                'Status Toko' => '01',
                'Kode Pos' => '40533',
                'No. KTP (NIK)*' => '32940605000005',
                'Nama Di KTP*' => 'Solihin',
                'Tempat Lahir' => 'Cimahi',
                'Tanggal Lahir' => '1988-12-01',
                'Jenis Kelamin' => 'L',
                'Agama' => 'Islam',
                'Status Pernikahan' => '01',
                'Contact Person' => '085858595960',
                'Email' => 'solihin@gmail.com',
                'Umur' => '38',
                'Nama Pasangan Pemilik' => '-',
                'Tempat Lahir Pasangan' => '-',
                'Umur Pasangan' => '-',
                'Alamat di KTP*' => 'Jl jalan ke Singapore',
                'Alamat Rumah*' => 'Jl jalan ke Singapore',
                'Lokasi Bisa Dilalui oleh' => '01',
                'Biaya Parkir' => FALSE,
                'Biaya Kuli' => FALSE,
                'TOP*' => 2,
                'TOP Print*' => 2,
                'Diskon 1' => 0,
                'Diskon 2' => 0,
                'Diskon 3' => 0,
                'Kode Harga*' => '00',
                'Plafon*' => '14500000',
                'PPN' => FALSE,
                'Diskon Fleksibel' => FALSE,
                'Nama PIC' => 'Solihin',
                'Nomor Telepon PIC' => '085858595960',
                'PKP*' => TRUE,
                'Nomor NPWP' => '20839759441000',
                'IDTKU' => '3252366',
                'Nama NPWP' => 'CV. DUTA SETIA GARMEN',
                'Alamat NPWP' => 'JALAN INDUSTRI IV, 3, UTAMA, CIMAHI SELATAN, KOTA CIMAHI, JAWA BARAT, 40533',
                'Bank 1' => 'BCA',
                'Nomor Rekening 1' => '48542514646',
                'Nama Rekening 1' => 'Solihin',
                'Bank 2' => 'BRI',
                'Nomor Rekening 2' => '51200005842000465',
                'Nama Rekening 2' => 'Solihin',
                'Bank 3' => 'Mandiri',
                'Nomor Rekening 3' => '98555656323',
                'Nama Rekening 3' => 'Solihin',
                'Kompetitor 1' => 'Toko Sebelah Kiri',
                'Kompetitor 2' => 'Toko Seberang',
                'Kompetitor 3' => 'Toko Diagonal Kanan',
                'Kontra Bon' => FALSE,
                'Materai' => FALSE,
                'Ekspedisi Pelanggan' => 'JNT',
                'Pembayaran Ekspedisi' => 'JNE',
                'Konsinyasi' => FALSE,
                'Kelompok Harga Konsinyasi' => '01',
                'Kategori Partner' => 'KTG01',
                'Jenis Partner' => 'DISTRIBUTOR',
                'Level Perusahaan' => 'PERUSAHAAN',
                'Kode Kepala Partner' => '-',
                'Kepala Partner Group' => '-',
                'Kode Group Bayar*' => '02',
                'Kode Brand' => 'BRND001',
                'Status Pelanggan' => '00',
                'Payment Pelanggan' => '01'
            ],
            [
                'Tanggal Survey Toko' => '2026-02-01',
                'Periode Kunjungan' => '07',
                'Kode Pelanggan*' => 'C0008',
                'Provinsi*' => 'JAWA BARAT',
                'Kota / Kabupaten*' => 'KOTA CIMAHI',
                'Kecamatan*' => 'CIMAHI UTARA',
                'Kelurahan*' => 'CIGONDEWAH',
                'Latitude*' => '-6.901215651',
                'Longitude*' => '107.5454785',
                'Nama Customer*' => 'CV. IMMANUEL KNITING',
                'Area*' => 'PUSAT',
                'Kota*' => 'CIMAHI',
                'Alamat*' => 'JL INDUSTRI I NO 1 UTAMA CIMAHI SELATAN CIMAHI JAWA BARAT 40533',
                'Alamat Kirim*' => 'JL INDUSTRI I NO 1 UTAMA CIMAHI SELATAN CIMAHI JAWA BARAT 40533',
                'Alamat Penagihan*' => 'JL INDUSTRI I NO 1 UTAMA CIMAHI SELATAN CIMAHI JAWA BARAT 40533',
                'Penanda Toko' => 'Ada Gentengnya',
                'Nomor Telepon' => '083838393940',
                'Fax' => '654321',
                'Luas Toko (M2)' => '150',
                'Tanggal Daftar*' => '2026-02-01',
                'Tanggal Mulai Usaha' => '2030-02-01',
                'Status Toko' => '04',
                'Kode Pos' => '40599',
                'No. KTP (NIK)*' => '32840506020000',
                'Nama Di KTP*' => 'Solehot',
                'Tempat Lahir' => 'Cimahi',
                'Tanggal Lahir' => '1986-05-02',
                'Jenis Kelamin' => 'P',
                'Agama' => 'Islam',
                'Status Pernikahan' => '03',
                'Contact Person' => '083838393940',
                'Email' => 'solehot@gmail.com',
                'Umur' => '40',
                'Nama Pasangan Pemilik' => 'kintamani',
                'Tempat Lahir Pasangan' => 'Cimahi',
                'Umur Pasangan' => '70',
                'Alamat di KTP*' => 'Jl jalan ke Dubai',
                'Alamat Rumah*' => 'Jl jalan ke Dubai',
                'Lokasi Bisa Dilalui oleh' => '03',
                'Biaya Parkir' => FALSE,
                'Biaya Kuli' => FALSE,
                'TOP*' => 2,
                'TOP Print*' => 2,
                'Diskon 1' => 0,
                'Diskon 2' => 0,
                'Diskon 3' => 0,
                'Kode Harga*' => '00',
                'Plafon*' => '14500000',
                'PPN' => FALSE,
                'Diskon Fleksibel' => FALSE,
                'Nama PIC' => 'Solehot',
                'Nomor Telepon PIC' => '083838393940',
                'PKP*' => TRUE,
                'Nomor NPWP' => '15484447421000',
                'IDTKU' => '1546402',
                'Nama NPWP' => 'CV. IMMANUEL KNITING',
                'Alamat NPWP' => 'JL INDUSTRI I NO 1 UTAMA CIMAHI SELATAN CIMAHI JAWA BARAT 40533',
                'Bank 1' => 'BCA',
                'Nomor Rekening 1' => '64545124532',
                'Nama Rekening 1' => 'Solehot',
                'Bank 2' => 'BRI',
                'Nomor Rekening 2' => '96125612161020850',
                'Nama Rekening 2' => 'Solehot',
                'Bank 3' => 'Mandiri',
                'Nomor Rekening 3' => '56868623785',
                'Nama Rekening 3' => 'Solehot',
                'Kompetitor 1' => 'Toko Sebelah Kanan',
                'Kompetitor 2' => 'Toko Belakang',
                'Kompetitor 3' => 'Toko Diagonal Kiri',
                'Kontra Bon' => FALSE,
                'Materai' => FALSE,
                'Ekspedisi Pelanggan' => 'JNE',
                'Pembayaran Ekspedisi' => 'JNT',
                'Konsinyasi' => FALSE,
                'Kelompok Harga Konsinyasi' => '01',
                'Kategori Partner' => 'KTG01',
                'Jenis Partner' => 'TOKO',
                'Level Perusahaan' => 'PERORANGAN',
                'Kode Kepala Partner' => '-',
                'Kepala Partner Group' => '-',
                'Kode Group Bayar*' => '02',
                'Kode Brand' => 'BRND001',
                'Status Pelanggan' => '00',
                'Payment Pelanggan' => '01'
            ],
        ];
    }

    public function import()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'Import ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformimport', $data);
    }

    public function export()
    {
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );


        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        $abjad = [];
        foreach (excelColumnRange('A', 'ZZ') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            $abjad[] = $columnID;
        }

        $data_example = $this->data_example();

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Generate Customer ')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
            ->setCellValue('A5', '* Gunakan Kode Berdasarkan data di sheet referensi masing-masing master')
            ->setCellValue('A6', '* Kriteria kdoelang dengan nilai sama akan diabaikan')
        ;
        $spreadsheet->getActiveSheet()->mergeCells("A1:CF1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:CF2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:CF3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:CF4");
        $spreadsheet->getActiveSheet()->mergeCells("A5:CF5");
        $spreadsheet->getActiveSheet()->mergeCells("A6:CF6");

        $a = 0;
        foreach ($data_example[0] as $key => $value) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . '7', $key);
            $a++;
        }

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:CF2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("A7:CF7")->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle("A7:CF7")->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getRowDimension(7)->setRowHeight(45);
        /** kasih contoh */
        foreach ($data_example as $key => $value) {
            $key = $key + 8;
            foreach ($value as $kolom => $isi) {
                $kolom_index = array_search($kolom, array_keys($data_example[0]));
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($abjad[$kolom_index] . $key, $isi);
            }
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:CF7');

        /** sheet periode kunjungan sebagai referensi */
        $query = $this->mmaster->get_list_periode_kunjungan();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 1);
        /** sheet periode kunjungan */

        /** sheet provinsi sebagai referensi */
        $query = $this->mmaster->get_list_provinsi();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 2);
        /** sheet provinsi */

        /** sheet kota sebagai referensi */
        $query = $this->mmaster->get_list_kota();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 3);
        /** sheet kota */

        /** sheet kecamatan sebagai referensi */
        $query = $this->mmaster->get_list_kecamatan();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 4);
        /** sheet kecamatan */

        /** sheet kelurahan sebagai referensi */
        $query = $this->mmaster->get_list_kelurahan();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 5);
        /** sheet kelurahan */

        /** sheet area sebagai referensi */
        $query = $this->mmaster->get_list_area();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 6);
        /** sheet area */

        /** sheet city sebagai referensi */
        $query = $this->mmaster->get_list_city();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 7);
        /** sheet city */

        /** sheet harga kode sebagai referensi */
        $query = $this->mmaster->get_list_harga_kode();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 8);
        /** sheet harga kode */

        /** sheet status customer sebagai referensi */
        $query = $this->mmaster->get_list_status_customer();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 9);
        /** sheet status customer */

        /** sheet agama sebagai referensi */
        $query = $this->mmaster->get_list_agama();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 10);
        /** sheet agama */

        /** sheet status pernikahan sebagai referensi */
        $query = $this->mmaster->get_list_status_pernikahan();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 11);
        /** sheet status pernikahan */

        /** sheet accessible by sebagai referensi */
        $query = $this->mmaster->get_list_accessible_by();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 12);
        /** sheet accessible by */

        /** sheet price group konsinyasi sebagai referensi */
        $query = $this->mmaster->get_list_price_group_konsinyasi();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 13);
        /** sheet price group konsinyasi */

        /** sheet supplier group sebagai referensi */
        $query = $this->mmaster->get_list_supplier_group();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 14);
        /** sheet supplier group */

        /** sheet type industry sebagai referensi */
        $query = $this->mmaster->get_list_type_industry();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 15);
        /** sheet type industry */

        /** sheet level perusahaan sebagai referensi */
        $query = $this->mmaster->get_list_level_perusahaan();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 16);
        /** sheet level perusahaan */

        /** sheet kepala pusat sebagai referensi */
        $query = $this->mmaster->get_list_kepala_pusat();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 17);
        /** sheet kepala pusat */

        /** sheet kode group bayar sebagai referensi */
        $query = $this->mmaster->get_list_kode_group_bayar();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 18);
        /** sheet kode group bayar */

        /** sheet brand sebagai referensi */
        $query = $this->mmaster->get_list_brand();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 19);
        /** sheet brand */

        /** sheet customer status sebagai referensi */
        $query = $this->mmaster->get_list_customer_status();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 20);
        /** sheet customer status */

        /** sheet customer payment sebagai referensi */
        $query = $this->mmaster->get_list_customer_payment();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 21);
        /** sheet customer payment */

        /** kembali ke sheet awal */
        $spreadsheet->setActiveSheetIndex(0);
        $spreadsheet->getActiveSheet()->setSelectedCell("A1");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_upload_generate_customer.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    private function referensi_sheet($spreadsheet, $abjad, $query, $sheetActive = 1)
    {
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle($query->title);

        $a = 0;
        $satu = 1;
        foreach (@json_decode($query->result)[0] as $key => $row) {
            $sheet->setActiveSheetIndex($sheetActive)->setCellValue($abjad[$a] . $satu, $key);
            $a++;
        }

        foreach (excelColumnRange('A', 'ZZ') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $kolom = 2;
        foreach (json_decode($query->result) as $key => $row) {
            foreach ($row as $k => $v) {
                $col_index = array_search($k, array_keys((array) $row));
                $sheet
                    ->setActiveSheetIndex($sheetActive)
                    ->setCellValue($abjad[$col_index] . $kolom, $v);
            }
            $kolom++;
        }

        $sheet->getActiveSheet()->getProtection()->setSheet(true);
        $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
    }

    public function upload_template()
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $config = array(
            'upload_path'   => FCPATH . "import/customer/",
            'allowed_types' => "xlsx",
            'file_name'     => "UPLOAD_CUSTOMER.xlsx",
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("userfile")) {
            $error = $this->upload->display_errors();
            echo 'error guys' . $error;
            return;
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $inputFileName = $config['upload_path'] . $config['file_name'];
        // $spreadsheet   = IOFactory::load($inputFileName);
        $reader = new ReaderXlsx();
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('C');

        /** load data pndukukng */
        if ($this->data_periode_kunjungan == null || $this->data_provinsi == null ||  $this->data_kota == null || $this->data_kecamatan == null || $this->data_kelurahan == null || $this->data_area == null || $this->data_city == null || $this->data_status_customer == null ||  $this->data_agama == null || $this->data_status_pernikahan == null || $this->data_accessible_by == null || $this->data_harga_kode == null || $this->data_price_group_konsinyasi == null || $this->data_supplier_group == null  || $this->data_type_industry == null || $this->data_level_perusahaan == null || $this->data_kepala_pusat == null || $this->data_kode_group_bayar == null || $this->data_brand == null || $this->data_customer_status == null || $this->data_customer_payment == null) {
            $this->init();
        }

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];

        $activeSheet = $spreadsheet->getActiveSheet();

        $existing_customer = $this->mmaster->get_all_customer_exists($this->id_company)->result();

        $existing_customer = array_column($existing_customer, 'i_customer');

        for ($n = 10; $n <= $hrow; $n++) {
            $_data = [
                'd_survey' => strtoupper($activeSheet->getCell('A' . $n)->getValue()),
                'id_periode_kunjungan' => strtoupper($activeSheet->getCell('B' . $n)->getValue()),
                'i_customer' => strtoupper($activeSheet->getCell('C' . $n)->getValue()),
                'id_provinsi' => strtoupper($activeSheet->getCell('D' . $n)->getValue()),
                'id_kota' => strtoupper($activeSheet->getCell('E' . $n)->getValue()),
                'id_kecamatan' => strtoupper($activeSheet->getCell('F' . $n)->getValue()),
                'id_kelurahan' => strtoupper($activeSheet->getCell('G' . $n)->getValue()),
                'i_latitude' => strtoupper($activeSheet->getCell('H' . $n)->getValue()),
                'i_longitude' => strtoupper($activeSheet->getCell('I' . $n)->getValue()),
                'e_customer_name' => strtoupper($activeSheet->getCell('J' . $n)->getValue()),
                'id_area' => strtoupper($activeSheet->getCell('K' . $n)->getValue()),
                'id_city' => strtoupper($activeSheet->getCell('L' . $n)->getValue()),
                'e_customer_address' => strtoupper($activeSheet->getCell('M' . $n)->getValue()),
                'e_shipping_address' => strtoupper($activeSheet->getCell('N' . $n)->getValue()),
                'e_billing_address' => strtoupper($activeSheet->getCell('O' . $n)->getValue()),
                'e_penanda_toko' => strtoupper($activeSheet->getCell('P' . $n)->getValue()),
                'e_customer_phone' => strtoupper($activeSheet->getCell('Q' . $n)->getValue()),
                'e_customer_fax' => strtoupper($activeSheet->getCell('R' . $n)->getValue()),
                'n_building_m2' => str_replace(',', '', strtoupper($activeSheet->getCell('S' . $n)->getValue())),
                'd_tanggal' => strtoupper($activeSheet->getCell('T' . $n)->getValue()),
                'd_start' => strtoupper($activeSheet->getCell('U' . $n)->getValue()),
                'id_status_customer' => strtoupper($activeSheet->getCell('V' . $n)->getValue()),
                'e_customer_postalcode' => strtoupper($activeSheet->getCell('W' . $n)->getValue()),
                'i_nik' => strtoupper($activeSheet->getCell('X' . $n)->getValue()),
                'e_nik_name' => strtoupper($activeSheet->getCell('Y' . $n)->getValue()),
                'e_tempat_lahir_owner' => strtoupper($activeSheet->getCell('Z' . $n)->getValue()),
                'e_tanggal_lahir_owner' => strtoupper($activeSheet->getCell('AA' . $n)->getValue()),
                'e_jenis_kelamin_owner' => strtoupper($activeSheet->getCell('AB' . $n)->getValue()),
                'id_agama' => strtoupper($activeSheet->getCell('AC' . $n)->getValue()),
                'id_status_pernikahan' => strtoupper($activeSheet->getCell('AD' . $n)->getValue()),
                'e_customer_contact' => strtoupper($activeSheet->getCell('AE' . $n)->getValue()),
                'e_email' => strtoupper($activeSheet->getCell('AF' . $n)->getValue()),
                'n_umur' => str_replace(',', '', strtoupper($activeSheet->getCell('AG' . $n)->getValue())),
                'e_nama_pasangan_pemilik' => strtoupper($activeSheet->getCell('AH' . $n)->getValue()),
                'e_tempat_lahir_pasangan_owner' => strtoupper($activeSheet->getCell('AI' . $n)->getValue()),
                'n_umur_pasangan' => str_replace(',', '', strtoupper($activeSheet->getCell('AJ' . $n)->getValue())),
                'e_nik_alamat' => strtoupper($activeSheet->getCell('AK' . $n)->getValue()),
                'e_alamat_rumah' => strtoupper($activeSheet->getCell('AL' . $n)->getValue()),
                'id_accessible_by' => strtoupper($activeSheet->getCell('AM' . $n)->getValue()),
                'f_biaya_parkir' => strtoupper($activeSheet->getCell('AN' . $n)->getValue()),
                'f_biaya_kuli' => strtoupper($activeSheet->getCell('AO' . $n)->getValue()),
                'n_customer_toplength' => str_replace(',', '', strtoupper($activeSheet->getCell('AP' . $n)->getValue())),
                'n_top_print' => str_replace(',', '', strtoupper($activeSheet->getCell('AQ' . $n)->getValue())),
                'v_customer_discount' => str_replace(',', '', strtoupper($activeSheet->getCell('AR' . $n)->getValue())),
                'v_customer_discount2' => str_replace(',', '', strtoupper($activeSheet->getCell('AS' . $n)->getValue())),
                'v_customer_discount3' => str_replace(',', '', strtoupper($activeSheet->getCell('AT' . $n)->getValue())),
                'id_harga_kode' => strtoupper($activeSheet->getCell('AU' . $n)->getValue()),
                'v_plafon' => str_replace(',', '', strtoupper($activeSheet->getCell('AV' . $n)->getValue())),
                'f_ppn' => strtoupper($activeSheet->getCell('AW' . $n)->getValue()),
                'f_diskon_fleksibel' => strtoupper($activeSheet->getCell('AX' . $n)->getValue()),
                'e_pic_name' => strtoupper($activeSheet->getCell('AY' . $n)->getValue()),
                'e_pic_phone' => strtoupper($activeSheet->getCell('AZ' . $n)->getValue()),
                'f_pkp' => strtoupper($activeSheet->getCell('BA' . $n)->getValue()),
                'i_customer_npwp' => strtoupper($activeSheet->getCell('BB' . $n)->getValue()),
                'id_customer_idtku' => strtoupper($activeSheet->getCell('BC' . $n)->getValue()),
                'e_customer_npwp' => strtoupper($activeSheet->getCell('BD' . $n)->getValue()),
                'i_customer_npwp_address' => strtoupper($activeSheet->getCell('BE' . $n)->getValue()),
                'i_bank' => strtoupper($activeSheet->getCell('BF' . $n)->getValue()),
                'i_no_rekening' => strtoupper($activeSheet->getCell('BG' . $n)->getValue()),
                'e_nama_rekening' => strtoupper($activeSheet->getCell('BH' . $n)->getValue()),
                'i_bank2' => strtoupper($activeSheet->getCell('BI' . $n)->getValue()),
                'i_no_rekening2' => strtoupper($activeSheet->getCell('BJ' . $n)->getValue()),
                'e_nama_rekening2' => strtoupper($activeSheet->getCell('BK' . $n)->getValue()),
                'i_bank3' => strtoupper($activeSheet->getCell('BL' . $n)->getValue()),
                'i_no_rekening3' => strtoupper($activeSheet->getCell('BM' . $n)->getValue()),
                'e_nama_rekening3' => strtoupper($activeSheet->getCell('BN' . $n)->getValue()),
                'e_kompetitor1' => strtoupper($activeSheet->getCell('BO' . $n)->getValue()),
                'e_kompetitor2' => strtoupper($activeSheet->getCell('BP' . $n)->getValue()),
                'e_kompetitor3' => strtoupper($activeSheet->getCell('BQ' . $n)->getValue()),
                'f_kontra_bon' => strtoupper($activeSheet->getCell('BR' . $n)->getValue()),
                'f_meterai' => strtoupper($activeSheet->getCell('BS' . $n)->getValue()),
                'e_ekspedisi_pelanggan' => strtoupper($activeSheet->getCell('BT' . $n)->getValue()),
                'e_ekspedisi_bayar' => strtoupper($activeSheet->getCell('BU' . $n)->getValue()),
                'f_customer_konsinyasi' => strtoupper($activeSheet->getCell('BV' . $n)->getValue()),
                'id_price_group_konsinyasi' => strtoupper($activeSheet->getCell('BW' . $n)->getValue()),
                'i_supplier_group' => strtoupper($activeSheet->getCell('BX' . $n)->getValue()),
                'i_type_industry' => strtoupper($activeSheet->getCell('BY' . $n)->getValue()),
                'i_level' => strtoupper($activeSheet->getCell('BZ' . $n)->getValue()),
                'i_kepala_pusat' => strtoupper($activeSheet->getCell('CA' . $n)->getValue()),
                'i_kode_group_bayar' => strtoupper($activeSheet->getCell('CC' . $n)->getValue()),
                'id_brand' => strtoupper($activeSheet->getCell('CD' . $n)->getValue()),
                'id_customer_status' => strtoupper($activeSheet->getCell('CE' . $n)->getValue()),
                'id_customer_payment' => strtoupper($activeSheet->getCell('CF' . $n)->getValue()),
            ];

            if (empty(@$_data['i_customer'])) {
                continue;
            }

            $is_item_valid = true;
            /** cek id_periode_kunjungan */
            if ($_data['id_periode_kunjungan'] != null && !array_key_exists($_data['id_periode_kunjungan'], $this->data_periode_kunjungan)) {
                $_data['errors'][] = 'id_periode_kunjungan';
                $is_item_valid = false;
            }

            /** cek provinsi */
            if ($_data['id_provinsi'] == null || !array_key_exists($_data['id_provinsi'], $this->data_provinsi)) {
                $_data['errors'][] = 'id_provinsi';
                $is_item_valid = false;
            }

            /** cek kota */
            if ($_data['id_kota'] == null || !array_key_exists($_data['id_kota'], $this->data_kota)) {
                $_data['errors'][] = 'id_kota';
                $is_item_valid = false;
            }

            /** cek kecamatan */
            if ($_data['id_kecamatan'] == null || !array_key_exists($_data['id_kecamatan'], $this->data_kecamatan)) {
                $_data['errors'][] = 'id_kecamatan';
                $is_item_valid = false;
            }

            /** cek kelurahan */
            if ($_data['id_kelurahan'] == null || !array_key_exists($_data['id_kelurahan'], $this->data_kelurahan)) {
                $_data['errors'][] = 'id_kelurahan';
                $is_item_valid = false;
            }

            /** cek area */
            if ($_data['id_area'] == null || !array_key_exists($_data['id_area'], $this->data_area)) {
                $_data['errors'][] = 'id_area';
                $is_item_valid = false;
            }

            /** cek city */
            if ($_data['id_city'] == null || !array_key_exists($_data['id_city'], $this->data_city)) {
                $_data['errors'][] = 'id_city';
                $is_item_valid = false;
            }

            /** cek status_customer */
            if ($_data['id_status_customer'] != null && !array_key_exists($_data['id_status_customer'], $this->data_status_customer)) {
                $_data['errors'][] = 'id_status_customer';
                $is_item_valid = false;
            }

            /** cek agama */
            if ($_data['id_agama'] != null && !array_key_exists($_data['id_agama'], $this->data_agama)) {
                $_data['errors'][] = 'id_agama';
                $is_item_valid = false;
            }

            /** cek status_pernikahan */
            if ($_data['id_status_pernikahan'] != null && !array_key_exists($_data['id_status_pernikahan'], $this->data_status_pernikahan)) {
                $_data['errors'][] = 'id_status_pernikahan';
                $is_item_valid = false;
            }

            /** cek accessible_by */
            if ($_data['id_accessible_by'] != null && !array_key_exists($_data['id_accessible_by'], $this->data_accessible_by)) {
                $_data['errors'][] = 'id_accessible_by';
                $is_item_valid = false;
            }

            /** cek harga_kode */
            if ($_data['id_harga_kode'] == null || !array_key_exists($_data['id_harga_kode'], $this->data_harga_kode)) {
                $_data['errors'][] = 'id_harga_kode';
                $is_item_valid = false;
            }

            /** cek price_group_konsinyasi */
            /* if(strtoupper($_data['f_customer_konsinyasi']) == 'TRUE') {
                if ($_data['id_price_group_konsinyasi'] == null || !array_key_exists($_data['id_price_group_konsinyasi'], $this->data_price_group_konsinyasi)) {
                    $_data['errors'][] = 'id_price_group_konsinyasi';
                    $is_item_valid = false;
                }
            } */

            /** cek supplier_group */
            if ($_data['i_supplier_group'] == null || !array_key_exists($_data['i_supplier_group'], $this->data_supplier_group)) {
                $_data['errors'][] = 'i_supplier_group';
                $is_item_valid = false;
            }

            /** cek type_industry */
            if ($_data['i_type_industry'] != null && !array_key_exists($_data['i_type_industry'], $this->data_type_industry)) {
                $_data['errors'][] = 'i_type_industry';
                $is_item_valid = false;
            }

            /** cek level_perusahaan */
            if ($_data['i_level'] != null && !array_key_exists($_data['i_level'], $this->data_level_perusahaan)) {
                $_data['errors'][] = 'i_level';
                $is_item_valid = false;
            }

            /** cek kepala pusat */
            if ($_data['i_kepala_pusat'] != null && !array_key_exists($_data['i_kepala_pusat'], $this->data_kepala_pusat)) {
                $_data['errors'][] = 'i_kepala_pusat';
                $is_item_valid = false;
            }

            /** cek kode group bayar */
            if ($_data['i_kode_group_bayar'] != null && !array_key_exists($_data['i_kode_group_bayar'], $this->data_kode_group_bayar)) {
                $_data['errors'][] = 'i_kode_group_bayar';
                $is_item_valid = false;
            }

            /** cek kode brand */
            /* if ($_data['id_brand'] == null || !array_key_exists($_data['id_brand'], $this->data_brand)) {
                $_data['errors'][] = 'id_brand';
                $is_item_valid = false;
            } */

            /** cek kode customer status */
            if ($_data['id_customer_status'] != null && !array_key_exists($_data['id_customer_status'], $this->data_customer_status)) {
                $_data['errors'][] = 'id_customer_status';
                $is_item_valid = false;
            }

            /** cek kode customer payment */
            /* if ($_data['id_customer_payment'] == null || !array_key_exists($_data['id_customer_payment'], $this->data_customer_payment)) {
                $_data['errors'][] = 'id_customer_payment';
                $is_item_valid = false;
            } */

            /** cek customer is exists */
            /* if($_data['i_customer'] != null){
                $i_customer = $this->mmaster->cek_customer_exists($_data['i_customer'], $this->id_company);
                if($i_customer->num_rows() > 0){
                    $_data['errors'][] = 'i_customer';
                    $is_item_valid = false;
                }
            } */
            if (in_array($_data['i_customer'], $existing_customer)) {
                $_data['errors'][] = 'i_customer';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_customer'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /* $data_valid = $this->remove_duplicate($data_valid);
        $data_invalid = $this->remove_duplicate($data_invalid); */

        if (!empty($data_valid)) {
            /* $this->db->trans_begin();
            $this->mmaster->upload_template($data_valid);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Generate Nota Penjualan, Company:' . $this->id_company);

                $response['status'] = 'success';
                $response['message'] = "Data updated successfully!";
                $response['data'] = [
                    'data_valid' => $data_valid,
                    'data_invalid' => $data_invalid
                ];
            } */

            $response['status'] = 'success';
            $response['message'] = "Data uploaded successfully!";
            $response['data'] = [
                'data_valid' => $data_valid,
                'data_invalid' => $data_invalid
            ];
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid
            ];
        }

        echo json_encode($response);
    }

    /*----------  SIMPAN DATA UPLOAD  ----------*/
    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $data_valid = [];
        $data_invalid = [];
        $items = $this->input->post('items');
        foreach ($items as $n => $item) {
            $_data = [
                'id_company' => $this->id_company,
                'd_survey' => strtoupper($item['d_survey']),
                'id_periode_kunjungan' => strtoupper($item['id_periode_kunjungan']),
                'i_customer' => strtoupper($item['i_customer']),
                'id_provinsi' => strtoupper($item['id_provinsi']),
                'id_kota' => strtoupper($item['id_kota']),
                'id_kecamatan' => strtoupper($item['id_kecamatan']),
                'id_kelurahan' => strtoupper($item['id_kelurahan']),
                'i_latitude' => strtoupper($item['i_latitude']),
                'i_longitude' => strtoupper($item['i_longitude']),
                'e_customer_name' => strtoupper($item['e_customer_name']),
                'id_area' => strtoupper($item['id_area']),
                'id_city' => strtoupper($item['id_city']),
                'e_customer_address' => strtoupper($item['e_customer_address']),
                'e_shipping_address' => strtoupper($item['e_shipping_address']),
                'e_billing_address' => strtoupper($item['e_billing_address']),
                'e_penanda_toko' => strtoupper($item['e_penanda_toko']),
                'e_customer_phone' => strtoupper($item['e_customer_phone']),
                'e_customer_fax' => strtoupper($item['e_customer_fax']),
                'n_building_m2' => strtoupper($item['n_building_m2']),
                'd_tanggal' => strtoupper($item['d_tanggal']),
                'd_start' => strtoupper($item['d_start']),
                'id_status_customer' => strtoupper($item['id_status_customer']),
                'e_customer_postalcode' => strtoupper($item['e_customer_postalcode']),
                'i_nik' => strtoupper($item['i_nik']),
                'e_nik_name' => strtoupper($item['e_nik_name']),
                'e_tempat_lahir_owner' => strtoupper($item['e_tempat_lahir_owner']),
                'e_tanggal_lahir_owner' => strtoupper($item['e_tanggal_lahir_owner']),
                'e_jenis_kelamin_owner' => strtoupper($item['e_jenis_kelamin_owner']),
                'id_agama' => strtoupper($item['id_agama']),
                'id_status_pernikahan' => strtoupper($item['id_status_pernikahan']),
                'e_customer_contact' => strtoupper($item['e_customer_contact']),
                'e_email' => strtoupper($item['e_email']),
                'n_umur' => str_replace(',', '', strtoupper($item['n_umur'])),
                'e_nama_pasangan_pemilik' => strtoupper($item['e_nama_pasangan_pemilik']),
                'e_tempat_lahir_pasangan_owner' => strtoupper($item['e_tempat_lahir_pasangan_owner']),
                'n_umur_pasangan' => str_replace(',', '', strtoupper($item['n_umur_pasangan'])),
                'e_nik_alamat' => strtoupper($item['e_nik_alamat']),
                'e_alamat_rumah' => strtoupper($item['e_alamat_rumah']),
                'id_accessible_by' => strtoupper($item['id_accessible_by']),
                'f_biaya_parkir' => strtoupper($item['f_biaya_parkir']),
                'f_biaya_kuli' => strtoupper($item['f_biaya_kuli']),
                'n_customer_toplength' => str_replace(',', '', strtoupper($item['n_customer_toplength'])),
                'n_top_print' => str_replace(',', '', strtoupper($item['n_top_print'])),
                'v_customer_discount' => str_replace(',', '', strtoupper($item['v_customer_discount'])),
                'v_customer_discount2' => str_replace(',', '', strtoupper($item['v_customer_discount2'])),
                'v_customer_discount3' => str_replace(',', '', strtoupper($item['v_customer_discount3'])),
                'id_harga_kode' => strtoupper($item['id_harga_kode']),
                'v_plafon' => str_replace(',', '', strtoupper($item['v_plafon'])),
                'f_ppn' => strtoupper($item['f_ppn']),
                'f_diskon_fleksibel' => strtoupper($item['f_diskon_fleksibel']),
                'e_pic_name' => strtoupper($item['e_pic_name']),
                'e_pic_phone' => strtoupper($item['e_pic_phone']),
                'f_pkp' => strtoupper($item['f_pkp']),
                'i_customer_npwp' => strtoupper($item['i_customer_npwp']),
                'id_customer_idtku' => strtoupper($item['id_customer_idtku']),
                'e_customer_npwp' => strtoupper($item['e_customer_npwp']),
                'i_customer_npwp_address' => strtoupper($item['i_customer_npwp_address']),
                'i_bank' => strtoupper($item['i_bank']),
                'i_no_rekening' => strtoupper($item['i_no_rekening']),
                'e_nama_rekening' => strtoupper($item['e_nama_rekening']),
                'i_bank2' => strtoupper($item['i_bank2']),
                'i_no_rekening2' => strtoupper($item['i_no_rekening2']),
                'e_nama_rekening2' => strtoupper($item['e_nama_rekening2']),
                'i_bank3' => strtoupper($item['i_bank3']),
                'i_no_rekening3' => strtoupper($item['i_no_rekening3']),
                'e_nama_rekening3' => strtoupper($item['e_nama_rekening3']),
                'e_kompetitor1' => strtoupper($item['e_kompetitor1']),
                'e_kompetitor2' => strtoupper($item['e_kompetitor2']),
                'e_kompetitor3' => strtoupper($item['e_kompetitor3']),
                'f_kontra_bon' => strtoupper($item['f_kontra_bon']),
                'f_meterai' => strtoupper($item['f_meterai']),
                'e_ekspedisi_pelanggan' => strtoupper($item['e_ekspedisi_pelanggan']),
                'e_ekspedisi_bayar' => strtoupper($item['e_ekspedisi_bayar']),
                'f_customer_konsinyasi' => strtoupper($item['f_customer_konsinyasi']),
                'id_price_group_konsinyasi' => strtoupper($item['id_price_group_konsinyasi']),
                'i_supplier_group' => strtoupper($item['i_supplier_group']),
                'i_type_industry' => strtoupper($item['i_type_industry']),
                'i_level' => strtoupper($item['i_level']),
                'i_kepala_pusat' => strtoupper($item['i_kepala_pusat']),
                'i_kode_group_bayar' => strtoupper($item['i_kode_group_bayar']),
                'id_brand' => strtoupper($item['id_brand']),
                'id_customer_status' => strtoupper($item['id_customer_status']),
                'id_customer_payment' => strtoupper($item['id_customer_payment']),
            ];
            $data_valid[] = $_data;
        }

        if (!empty($data_valid)) {
            $this->db->trans_begin();
            $this->mmaster->simpan_upload($data_valid);
            $this->mmaster->restart_sequence();

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Generate Customer, Company:' . $this->id_company);

                $response['status'] = 'success';
                $response['message'] = "Data uploaded successfully!";
                $response['data'] = [
                    'data_valid' => $data_valid,
                    'data_invalid' => $data_invalid
                ];
            }
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid
            ];
        }

        echo json_encode($response);
    }

    private function remove_duplicate($data)
    {
        $grouped = [];

        foreach ($data as $row) {

            $key = json_encode([
                $row['i_customer'],
            ]);

            if (!isset($grouped[$key])) {
                // pertama kali ketemu → simpan semua data
                $grouped[$key] = $row;
            }
        }

        // reset index numeric
        $result = array_values($grouped);

        return $result;
    }
}
/* End of file Cform.php */