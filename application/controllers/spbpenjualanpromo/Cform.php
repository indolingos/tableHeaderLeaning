<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21103';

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
        $this->f_plus_ppn   = $this->session->f_plus_ppn;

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

        $i_supplier_group = $this->input->post('i_supplier_group') ?? $this->uri->segment(6);
        if ($i_supplier_group == null) {
            $i_supplier_group = '';
        }

        $list_supplier_group = $this->mmaster->get_list_supplier_group();

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => $dfrom,
            'dto'       => $dto,
            'list_supplier_group' => $list_supplier_group,
            'i_supplier_group' => $i_supplier_group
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
        $i_supplier_group = $this->uri->segment(6);

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $dfrom, $dto, $i_supplier_group);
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
            'salesman'   => $this->mmaster->sales()->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'number'     => "SPB-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))), date('Y', strtotime($this->input->post('tgl', TRUE))), $this->input->post('ibagian', TRUE), $this->input->post('iarea', TRUE));
        }
        echo json_encode($number);
    }

    /*----------  CEK KODE SUDAH ADA / BELUM  ----------*/

    public function cekkode()
    {
        if ($this->mmaster->cek_kode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE))->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    /** Get Data Promo */
    public function get_promo()
    {
        $filter = [];
        $tanggal = $this->input->get('tanggal', TRUE);
        $tanggal = (strlen($tanggal) > 0) ? $tanggal : date('Y-m-d');
        if ($tanggal != '') {
            $data = $this->mmaster->get_promo(str_replace("'", "", $this->input->get('q')), $tanggal);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id_promo,
                    'text' => $row->i_promo_code . ' - ' . $row->e_promo_name,
                );
            }
        }
        echo json_encode($filter);
    }

    /** Get Detail Promo */
    public function get_promo_detail()
    {
        header("Content-Type: application/json", true);
        $ipromo = $this->input->post('i_promo', TRUE);
        $query  = array(
            'promo' => $this->mmaster->get_promo_detail($ipromo)->result_array()
        );
        echo json_encode($query);
    }

    /** Get Data Area */
    public function get_area()
    {
        $filter = [];
        $i_promo = $this->input->get('i_promo');
        $f_all_area = $this->input->get('f_all_area');
        if ($i_promo != '' && $f_all_area != '') {
            $data = $this->mmaster->get_area(str_replace("'", "", $this->input->get('q')), $i_promo, $f_all_area);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_area . ' - ' . $row->e_area,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih Promo',
            );
        }
        echo json_encode($filter);
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function get_customer()
    {
        $filter = [];
        $cari     = str_replace("'", "", $this->input->get('q'));
        $i_area = $this->input->get('i_area');
        $i_promo = $this->input->get('i_promo');
        $f_all_customer = $this->input->get('f_all_customer');
        if ($i_area != '' && $i_promo != '') {
            $data = $this->mmaster->get_customer($cari, $i_area, $i_promo, $f_all_customer);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_customer . ' - ' . $row->e_customer_name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih Promo & Area',
            );
        }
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

    /** Get Detail Customer */
    public function get_customer_detail()
    {
        header("Content-Type: application/json", true);
        $icustomer = $this->input->post('idcustomer', TRUE);
        $ipromo = $this->input->post('ipromo', TRUE);
        $query  = array(
            'header' => $this->mmaster->get_customer_detail($icustomer, $ipromo)->result_array()
        );
        echo json_encode($query);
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

    /** Get Product */
    public function get_product()
    {
        $filter = [];
        $cari = str_replace("'", "", $this->input->get('q'));
        $i_price_group = $this->input->get('i_price_group');
        $i_promo = $this->input->get('i_promo');
        $f_all_product = $this->input->get('f_all_product');
        if ($i_price_group != '' && $i_promo != '') {
            $data = $this->mmaster->get_product($cari, $i_price_group, $i_promo, $f_all_product);
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_product_base . ' - ' . $row->e_product_basename . ' - ' . $row->e_color_name,
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih Pelanggan / Promo',
            );
        }
        echo json_encode($filter);
    }

    /** Get Detail Product */
    public function get_product_price()
    {
        header("Content-Type: application/json", true);
        $i_price_group = $this->input->post('i_price_group', TRUE);
        $i_product = $this->input->post('i_product', TRUE);
        $i_promo = $this->input->post('i_promo');
        $f_all_product = $this->input->post('f_all_product');
        $query  = $this->mmaster->get_product_price($i_price_group, $i_product, $i_promo, $f_all_product)->result_array();
        echo json_encode($query);
    }

    /*----------  GET BARANG JADI  ----------*/

    public function product()
    {
        $filter = [];
        $data = $this->mmaster->product(str_replace("'", "", $this->input->get('q')), $this->input->get('ikategori'), $this->input->get('ijenis'), $this->input->get('ibagian'), $this->input->get('idharga'));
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

    /*----------  GET DETAIL BARANG  ----------*/

    public function getproduct()
    {
        header("Content-Type: application/json", true);
        echo json_encode($this->mmaster->getproduct($this->input->post('idproduct'), $this->input->post('idharga'), $this->input->post('ddocument'), $this->input->post('idcustomer'))->result_array());
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        // $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $ipromo         = $this->input->post('ipromo', TRUE);
        $idcustomer     = $this->input->post('icustomer', TRUE);
        $ecustomername  = $this->input->post('ecustomer', TRUE);
        $idarea         = $this->input->post('iarea', TRUE);
        $idocument      = $this->mmaster->runningnumber(date('ym', strtotime($ddocument)), date('Y', strtotime($ddocument)), $ibagian, $idarea);
        $idsales        = $this->input->post('isales', TRUE);
        $ireferensi     = $this->input->post('ireferensi', TRUE);
        $etypespb       = $this->input->post('etypespb', TRUE);
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $idharga        = $this->input->post('idkodeharga', TRUE);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $jml            = $this->input->post('jml', TRUE);

        $f_spb_stockdaerah            = $this->input->post('f_spb_stockdaerah', TRUE);

        if ($f_spb_stockdaerah == "on") {
            $f_spb_stockdaerah = 't';
        } else {
            $f_spb_stockdaerah = 'f';
        }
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
                $id = $this->mmaster->runningid();
                $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $etypespb, $ipromo, $f_spb_stockdaerah);
                for ($i = 0; $i < $jml; $i++) {
                    $idproduct    = $this->input->post('idproduct' . $i, TRUE);
                    $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                    $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                    $ndiskon1     = str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                    $ndiskon2     = str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                    $ndiskon3     = str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                    $ndiskon4     = str_replace(",", "", $this->input->post('ndisc4' . $i, TRUE));
                    $vdiskon1     = str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                    $vdiskon2     = str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                    $vdiskon3     = str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                    $vdiskon4     = str_replace(",", "", $this->input->post('vdisc4' . $i, TRUE));
                    $vdiskonplus  = str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                    $vtotal       = str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                    $vtotaldiskon = str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                    $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                    if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                        $this->mmaster->insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $ndiskon4, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskon4, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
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
            'bagian'     => $this->mmaster->bagian()->result(),
            'area'       => $this->mmaster->area()->result(),
            'salesman'   => $this->mmaster->sales()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7)),
            'number'     => "SPB-" . date('ym') . "-123456",
            'i_supplier_group' => $this->uri->segment(8)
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

        $id             = $this->input->post('id', TRUE);
        $idocumentold   = $this->input->post('idocumentold', TRUE);
        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);
        $ipromo         = $this->input->post('ipromo', TRUE);
        $ibagianold     = $this->input->post('ibagianold', TRUE);
        $idcustomer     = $this->input->post('icustomer', TRUE);
        $ecustomername  = $this->input->post('ecustomer', TRUE);
        $idarea         = $this->input->post('iarea', TRUE);
        $idsales        = $this->input->post('isales', TRUE);
        $ireferensi     = $this->input->post('ireferensi', TRUE);
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $idharga        = $this->input->post('idkodeharga', TRUE);
        $eremarkh       = $this->input->post('eremarkh', TRUE);
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $jml            = $this->input->post('jml', TRUE);

        $f_spb_stockdaerah            = $this->input->post('f_spb_stockdaerah', TRUE);

        if ($f_spb_stockdaerah == "on") {
            $f_spb_stockdaerah = 't';
        } else {
            $f_spb_stockdaerah = 'f';
        }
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
                $this->mmaster->updateheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $ipromo, $f_spb_stockdaerah);
                $this->mmaster->delete($id);
                for ($i = 1; $i <= $jml; $i++) {
                    $idproduct    = $this->input->post('idproduct' . $i, TRUE);
                    $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                    $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                    $ndiskon1     = str_replace(",", "", $this->input->post('ndisc1' . $i, TRUE));
                    $ndiskon2     = str_replace(",", "", $this->input->post('ndisc2' . $i, TRUE));
                    $ndiskon3     = str_replace(",", "", $this->input->post('ndisc3' . $i, TRUE));
                    $ndiskon4     = str_replace(",", "", $this->input->post('ndisc4' . $i, TRUE));
                    if ($ndiskon4 == '') {
                        $ndiskon4 = 0;
                    }
                    $vdiskon1     = str_replace(",", "", $this->input->post('vdisc1' . $i, TRUE));
                    $vdiskon2     = str_replace(",", "", $this->input->post('vdisc2' . $i, TRUE));
                    $vdiskon3     = str_replace(",", "", $this->input->post('vdisc3' . $i, TRUE));
                    $vdiskon4     = str_replace(",", "", $this->input->post('vdisc4' . $i, TRUE));
                    if ($vdiskon4 == '') {
                        $vdiskon4 = 0;
                    }
                    $vdiskonplus  = str_replace(",", "", $this->input->post('vdiscount' . $i, TRUE));
                    $vtotal       = str_replace(",", "", $this->input->post('vtotal' . $i, TRUE));
                    $vtotaldiskon = str_replace(",", "", $this->input->post('vtotaldiskon' . $i, TRUE));
                    $eremark      = str_replace("'", "", $this->input->post('eremark' . $i, TRUE));
                    if ($nquantity > 0 && ($idproduct != null || $idproduct != '')) {
                        $this->mmaster->insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $ndiskon4, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskon4, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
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
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7))->result(),
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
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
            'data'       => $this->mmaster->editheader($this->uri->segment(4))->row(),
            'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7))->result(),
            'i_supplier_group' => $this->uri->segment(8)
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
            'area'       => $this->mmaster->area()->result(),
            'data'       => $this->mmaster->editheader($this->uri->segment(4)),
            'row'        => $this->mmaster->editheader($this->uri->segment(4))->row(),
            /* 'datadetail' => $this->mmaster->edititem($this->uri->segment(4), $this->uri->segment(7)), */
            'datadetail' => $this->mmaster->edititem_grouped($this->uri->segment(4), $this->uri->segment(5)),
            'history'    => $this->mmaster->history($this->uri->segment(5), $this->uri->segment(6))->row(),
            'dhistory'   => $this->uri->segment(5),
            'piutang'    => $this->mmaster->piutang($this->uri->segment(6)),
        );

        $this->Logger->write('Membuka Menu Cetak ' . $this->global['title']);

        if ($data['data']->row()->cut_of_print >= '20260801') {
            $this->load->view($this->global['folder'] . '/vformprint3', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformprint', $data);
        }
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

    /*----------  GET PPN  ----------*/

    public function get_ppn()
    {
        $ppn = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $ppn = $this->mmaster->get_ppn(formatYmd($this->input->post('tgl', TRUE)));
        }
        echo json_encode($ppn);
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

        $istatus = $this->input->post('iistatus');
        if ($istatus == '') {
            $istatus  = $this->uri->segment(6);
        }

        $customer = $this->input->post('idcustomer');
        if ($customer == '') {
            $customer  = $this->uri->segment(7);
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
            'istatus'    => $istatus,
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

    public function prosesdata()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $dfrom    = $this->input->post('dfrom', true);
        $dto      = $this->input->post('dto', true);
        $istatus      = $this->input->post('istatus', true);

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
            $datadetail = $this->mmaster->datadetail($idcustomer, $op, $dfrom, $dto)->result();
            $datadetail_pending = null;

            $periode = $this->datadetail_extract($datadetail, $param='periode');
            /** OP dipilih saat ini
             * return array */
            $current_i_op = $this->datadetail_extract($datadetail, $param='i_op');
            /** ambil data OP lain yg sudah jadi dokumen SPB dan gabungkan */
            $current_i_op_all = $this->mmaster->get_i_op_all($periode, $idcustomer, $current_i_op);

            $params = [
                'periode' => $this->datadetail_extract($datadetail, $param='periode'),
                'id_customer' => $this->datadetail_extract($datadetail, $param='id_customer'),
                'i_op' => $current_i_op_all,
                'i_product' => $this->datadetail_extract($datadetail, $param='i_product')
            ];
            if (count($params['i_op']) >= 1) {
                $datadetail_pending = $this->mmaster->datadetail_pending($idcustomer, $op, $dfrom, $dto, $params)->result();
            }

            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Transfer " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'data'       => $this->mmaster->dataheader($idcustomer)->row(),
                'idcustomer' => $idcustomer,
                'datadetail' => $datadetail,
                'dataop'     => $op,
                'dfrom'      => $dfrom,
                'dto'        => $dto,
                'istatus'    => $istatus,
                'bagian'     => $this->mmaster->bagian()->result(),
                // 'promo'      => $this->mmaster->get_master_promo()->result(),
                'datadetail_pending' => $datadetail_pending
            );
            $this->Logger->write('Membuka Menu Transfer Item ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vformtransfer_ob', $data);
        } else {
            echo '<script>
            swal({
                title: "Maaf :(",
                text: "Distributor Tidak Boleh Beda!",
                showConfirmButton: true,
                type: "error",
                },function(){
                    show("' . $this->global['folder'] . '/cform/transfer/' . $dfrom . '/' . $dto . '/' . $istatus . '","#main");
                    });
            </script>';
        }
    }

    /** Get Detail Promo */
    public function get_promo_transfer()
    {
        header("Content-Type: application/json", true);
        $ipromo = $this->input->post('i_promo', TRUE);
        $icustomer = $this->input->post('idcustomer', TRUE);
        $query  = array(
            'promo' => $this->mmaster->get_promo_detail($ipromo)->result_array(),
            'product' => $this->mmaster->get_promo_detail_product($ipromo)->result(),
            'header' => $this->mmaster->get_customer_detail($icustomer, $ipromo)->result_array()
        );
        echo json_encode($query);
    }

    public function simpantransfer()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }


        $ibagian        = $this->input->post('ibagian', TRUE);
        $idcustomer     = $this->input->post('idcustomer', TRUE);
        $ecustomername  = $this->input->post('ecustomer', TRUE);
        $ipromo         = $this->input->post('ipromo', TRUE);
        $ndiskon1       = str_replace(",", "", $this->input->post('vdiscount1', TRUE));
        $ndiskon2       = str_replace(",", "", $this->input->post('vdiscount2', TRUE));
        $ndiskon3       = str_replace(",", "", $this->input->post('vdiscount3', TRUE));
        $idharga        = $this->input->post('idharga', TRUE);
        $idarea         = $this->db->query("select id_area  from tr_customer where id = $idcustomer")->row()->id_area; //$this->input->post('idarea', TRUE);

        $jml            = $this->input->post('jml', TRUE);
        $xdocument      = '';
        $idocument      = '';

        $f_spb_stockdaerah            = $this->input->post('f_spb_stockdaerah', TRUE);

        if ($f_spb_stockdaerah == "on") {
            $f_spb_stockdaerah = 't';
        } else {
            $f_spb_stockdaerah = 'f';
        }
        if ($idharga != '' && $ibagian != '' && $idcustomer != '' && $ipromo != '' && $jml > 0) {
            $this->db->trans_begin();
            $group_ref = '';

            /* validasi dengan qty forecast distributor */
            $values_cte = [];
            for ($i = 0; $i <= $jml; $i++) {
                $idproduct  = $this->input->post('idproduct' . $i, TRUE);
                $dreferensi = formatYmd($this->input->post('dop' . $i, TRUE));
                $nquantity  = str_replace(",", "", $this->input->post('qty' . $i, TRUE));
                $ceklis     = $this->input->post('ceklis' . $i, TRUE);
                $fisbrgjadi     = $this->input->post('fisbrgjadi' . $i, TRUE);
                if ($ceklis == "on" && $nquantity > 0 && $idproduct != "" && $fisbrgjadi == 't') {
                    $values_cte[] = "($idproduct, $nquantity, '$dreferensi')";
                }
            }
            if (!empty($values_cte)) {
                $values_cte = join(',', $values_cte);
                $cekdataquantityfc = $this->mmaster->cekdataquantityfc($values_cte, $idcustomer);
                if ($cekdataquantityfc !== true) {
                    echo json_encode([
                        'sukses' => false,
                        'kode' => 'n_fc_not_valid',
                        'message' => 'Jumlah Kuantitas Produk ' . $cekdataquantityfc . ' Melebihi Total FC'
                    ]);
                    return;
                }
            }
            /* end of validasi qty forecast distributor */

            $id = $this->mmaster->runningid();
            $idocument  = $this->mmaster->runningnumber(date('ym'), date('Y'), $ibagian, $idarea);
            $ddocument  = date('Y-m-d');
            $idsales = $this->db->query("SELECT id FROM tr_salesman WHERE f_status = TRUE AND f_default = TRUE AND id_company = '$this->id_company' ")->row()->id;
            $ireferensi = replace_kutip($this->input->post('dataop', TRUE));
            if ($ireferensi != '') {
                $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, 0, 0, 0, 0, '', 0, $idharga, 'Transfer', $ipromo, $f_spb_stockdaerah);
                for ($i = 0; $i <= $jml; $i++) {
                    $ireferensi = $this->input->post('iop' . $i, TRUE);
                    //$idarea     = $this->input->post('idarea'.$i, TRUE);
                    $i_area_distributor  = $this->input->post('i_area_distributor' . $i, TRUE);
                    $idproduct  = $this->input->post('idproduct' . $i, TRUE);
                    $nquantity  = str_replace(",", "", $this->input->post('qty' . $i, TRUE));
                    $ndiskon1   = str_replace(",", "", $this->input->post('n_diskon1_' . $i, TRUE));
                    $ndiskon2   = str_replace(",", "", $this->input->post('n_diskon2_' . $i, TRUE));
                    $ndiskon3   = str_replace(",", "", $this->input->post('n_diskon3_' . $i, TRUE));
                    $ndiskon4   = 0;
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
                        /*  $cekspb = $this->mmaster->cekspb($ireferensi, $idcustomer);
                    if ($cekspb->num_rows() > 0) {
                        $id = $this->mmaster->notrunningid();
                    } else {
                        $id = $this->mmaster->runningid();
                        $idocument  = $this->mmaster->runningnumber(date('ym'), date('Y'), $ibagian, $idcustomer);
                        $ddocument  = date('Y-m-d');
                        $idsales = $this->db->query("SELECT id FROM tr_salesman WHERE f_status = TRUE AND f_default = TRUE AND id_company = '$this->id_company' ")->row()->id;
                        $this->mmaster->insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, 0, 0, 0, 0, '', 0, $idharga, 'Transfer', $ipromo, $f_spb_stockdaerah);
                    // }*/
                        $jumlah   = 0;
                        $vdiskon1 = 0;
                        $vdiskon2 = 0;
                        $vdiskon3 = 0;
                        $vdiskon4 = 0;
                        $vdiskonplus  = 0;
                        $vtotaldiskon = 0;
                        $vtotal   = 0;
                        $this->mmaster->insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $ndiskon4, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskon4, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
                        /* if ($cekspb->num_rows() <= 0) {
                        $xdocument .= $idocument . " - ";
                    } */
                        // $this->mmaster->update_spb_new_word($id);

                    }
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

    /*----------  CHECK REFERENSI ----------*/
    public function checkreferensi()
    {

        /* $dataop        = $this->input->post('dataop', TRUE);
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
        } */

        $data = array(
            'sukses' => true,
            'kode'   => ''
        );
        echo json_encode($data);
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

    /** ekstrak periode dari hasil query datadetail */
    private function datadetail_extract($data, $param)
    {
        if (count($data) >= 1) {
            $result = [];

            switch ($param) {
                case 'periode': {
                    $periode = [];
                    foreach ($data as $row) {
                        $_periode = date('Ym', strtotime($row->d_op));
                        if (in_array($_periode, $periode)) {
                            continue;
                        } else {
                            $periode[] = $_periode;
                        }
                    }
                    $result = $periode;
                    break;
                }

                case 'id_customer': {
                    $id_customer = [];
                    foreach ($data as $row) {
                        $_id_customer = $row->id_customer;
                        if (in_array($_id_customer, $id_customer)) {
                            continue;
                        } else {
                            $id_customer[] = $_id_customer;
                        }
                    }
                    $result = $id_customer;
                    break;
                }

                case 'i_op': {
                    $i_op = [];
                    foreach ($data as $row) {
                        $_i_op = $row->i_op;
                        if (in_array($_i_op, $i_op)) {
                            continue;
                        } else {
                            $i_op[] = $_i_op;
                        }
                    }
                    $result = $i_op;
                    break;
                }

                case 'i_product': {
                    $i_product = [];
                    foreach ($data as $row) {
                        $_i_product = $row->i_product;
                        if (in_array($_i_product, $i_product)) {
                            continue;
                        } else {
                            $i_product[] = $_i_product;
                        }
                    }
                    $result = $i_product;
                    break;
                }

                default: break;
            }

            return $result;
        }

        return [];
    }

}
/* End of file Cform.php */
