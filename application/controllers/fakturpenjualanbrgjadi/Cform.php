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
    public $i_menu = '20704';

    /* untuk validasi upload */
    public $I_TYPE_SPBJ = '24';
    public $I_TYPE_SJ = '04';
    public $I_TYPE_SJ_JASA = '36';
    public $I_TYPE_NOTA = '14';
    public $data_customer = null;
    public $data_sales = null;
    public $data_area = null;
    public $data_harga_kode = null;
    public $data_jenis_barang_keluar = null;
    public $data_product_base = null;
    public $data_color = null;
    public $data_size = null;
    public $data_bagian_realisasi = null;
    public $default_i_bagian_spbj = null;
    public $default_i_bagian_sj = null;
    public $default_i_bagian_nota = null;

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_departement = $this->session->i_departement;
        $this->id_company    = $this->session->id_company;
        $this->i_level       = $this->session->i_level;
        $this->username      = $this->session->username;

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'] . '/mmaster');

        $this->init();
    }

    private function set_global_variable($query, $data_variable)
    {
        if ($query->num_rows() >= 1 && $query->num_rows() != null) {
            $result = [];
            /** build index */
            if ($query->row()->result == null || $query->row()->result == '') {
                $this->{$data_variable} = [];
                return;
            }
            foreach (json_decode($query->row()->result) as $key => $row) {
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
        $query = $this->mmaster->get_list_customer();
        $this->set_global_variable($query, 'data_customer');

        $query = $this->mmaster->get_list_sales();
        $this->set_global_variable($query, 'data_sales');

        $query = $this->mmaster->get_list_area();
        $this->set_global_variable($query, 'data_area');

        $query = $this->mmaster->get_list_harga_kode();
        $this->set_global_variable($query, 'data_harga_kode');

        $query = $this->mmaster->get_list_jenis_barang_keluar();
        $this->set_global_variable($query, 'data_jenis_barang_keluar');

        $query = $this->mmaster->get_list_product_base();
        $this->set_global_variable($query, 'data_product_base');

        $query = $this->mmaster->get_list_color();
        $this->set_global_variable($query, 'data_color');

        $query = $this->mmaster->get_list_size();
        $this->set_global_variable($query, 'data_size');

        $query = $this->mmaster->get_list_bagian_realisasi();
        $this->set_global_variable($query, 'data_bagian_realisasi');

        $query = $this->mmaster->default_i_bagian_spbj();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_spbj = $result->i_bagian;
        }

        $query = $this->mmaster->default_i_bagian_sj();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_sj = $result->i_bagian;
        }

        $query = $this->mmaster->default_i_bagian_nota();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_nota = $result->i_bagian;
        }
    }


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

        $iop = $this->uri->segment('4');

        $i_supplier_group = $this->input->post('i_supplier_group') ?? $this->uri->segment(6);
        if ($i_supplier_group == null || $i_supplier_group == 'undefined') {
            $i_supplier_group = '';
        }

        $list_supplier_group = $this->mmaster->get_list_supplier_group();

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'list_supplier_group' => $list_supplier_group,
            'i_supplier_group' => $i_supplier_group
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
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

    public function awal()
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

        $i_supplier_group = $this->input->post('i_supplier_group', TRUE);
        if ($i_supplier_group == '') {
            $i_supplier_group = $this->uri->segment(6);
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'i_supplier_group' => $i_supplier_group
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformmain', $data);
    }

    function awalnext()
    {

        echo $this->mmaster->awalnext();
    }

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
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    function getipayment()
    {
        header("Content-Type: application/json", true);
        $isupplier = $this->input->post('isupplier');
        $this->db->select("a.i_jenis_pembelian, case a.i_jenis_pembelian when '0' then 'Cash' when '1' then 'Kredit' end as epayment
                    from duta_prod.tr_supplier a
                    where i_supplier='$isupplier'");
        $data = $this->db->get();
        echo json_encode($data->result_array());
    }

    public function proses()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $isupplier      = $this->input->post('isupplier', TRUE);
        $iop            = $this->input->post('id', TRUE);
        $ibtb           = $this->input->post('ibtb', TRUE);
        $isj            = $this->input->post('isj', TRUE);
        //var_dump($iop);
        //var_dump($ibtb);
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'datasup'    => $this->mmaster->cek_sup($isupplier)->row(),
            'data'       => $this->mmaster->get_btbitem($isupplier)->row(),
            'data1'      => $this->mmaster->get_item2($isupplier, $iop, $ibtb)->result(),
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => $this->mmaster->runningnumber(date('ym')),
        );
        $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vforminput', $data);
    }

    /*---------- Proses List Jadi Input  ----------*/
    public function proses2()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $arr_customer = array();
        $arr_sj = array();

        if ($this->input->post('jml', true) > 0) {
            for ($i = 1; $i <= $this->input->post('jml', true); $i++) {
                $check = $this->input->post('chk' . $i, true);
                $id    = $this->input->post('id' . $i, true);
                $id_customer   = $this->input->post('id_customer' . $i, true);

                if ($check == 'on') {
                    array_push($arr_customer, $id_customer);
                    array_push($arr_sj, $id);
                }
            }
        }
        $arr_customer = array_unique($arr_customer);
        $arr_sj = array_unique($arr_sj);
        $id_sj =  "'" . implode("', '", $arr_sj) . "'"; //implode(",", $arr_sj);
        // $idbtb = implode(",", ."'".$idbtb."'");
        $id_customer = implode(",", $arr_customer);

        $d_document_ref = $this->input->post('d_document_ref');

        if (count($arr_customer) == 1) {
            $head = $this->mmaster->get_customer($id_sj, $id_customer)->row();
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'head'       => $this->mmaster->get_customer($id_sj, $id_customer)->row(),
                'detail'     => $this->mmaster->get_item2($id_sj)->result(),
                'dfrom'      => $this->input->post('dfrom', true),
                'dto'        => $this->input->post('dto', true),
                'bagian'     => $this->mmaster->bagian()->result(),
                'number'     => "FP-" . date('ym') . "-123456",
                'd_document_ref' => $d_document_ref ?? date('d-m-Y'),
            );
            $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vforminput', $data);
        } else {
            $data = array(
                'sukses' => false,
                'kode' => "Customer Tidak Boleh Beda"
            );
            $this->load->view('pesan2', $data);
        }
    }

    /*---------- Proses List Jadi Input  ----------*/
    public function proses3()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_sj = 0;
        $id = _post('id');
        if ($id) {
            $id_sj = int_to_string($id);
        }
        $d_document_ref = _post('d_document_ref');

        $cek_sj = $this->mmaster->cek_data_sj($id_sj);
        if ($cek_sj->num_rows() > 1) {
            echo '<script>
            swal({
                title: "Maaf :(",
                text: "Customer & Tanggal SJ Tidak Boleh Beda!",
                showConfirmButton: true,
                type: "info",
                },function(){
                    show("' . $this->global['folder'] . '/cform/awal","#main");
                    });
            </script>';
        } else {
            $data = array(
                'folder'     => $this->global['folder'],
                'title'      => "Tambah " . $this->global['title'],
                'title_list' => 'List ' . $this->global['title'],
                'head'       => $this->mmaster->get_data_sj($id_sj)->row(),
                'detail'     => $this->mmaster->get_data_sj_item($id_sj)->result(),
                'dfrom'      => $this->input->post('dfrom', true),
                'dto'        => $this->input->post('dto', true),
                'bagian'     => $this->mmaster->bagian()->result(),
                'number'     => "FP-" . date('ym') . "-123456",
                'd_document_ref' => $d_document_ref ?? date('d-m-Y'),
            );
            $this->Logger->write('Membuka Menu Input Item ' . $this->global['title']);
            $this->load->view($this->global['folder'] . '/vform_create', $data);
        }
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

    /*----------  RUNNING NUMBER DOKUMEN  ----------*/
    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->running_number_new($this->input->post('tgl', TRUE), $this->input->post('iarea', TRUE));
        }
        echo json_encode($number);
    }

    /*----------  SIMPAN DATA  ----------*/
    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $idocument        = _post('idocument');
        $ddocument        = _post('ddocument');
        if ($ddocument != '') {
            $ddocument  = formatYmd($ddocument);
        }
        $ibagian          = _post('ibagian');
        $id_area          = _post('id_area');
        $id_salesman      = _post('id_salesman');
        $id_customer      = _post('id_customer');
        $e_customer_name  = _post('e_customer_name');
        $f_pkp            = _post('f_pkp');
        $n_top            = _post('n_customer_toplength');
        $n_top            = ($n_top == '') ? 0 : $n_top;
        $djatuhtempo      = date('Y-m-d', strtotime('+' . $n_top . ' days', strtotime($ddocument)));
        $eremark          = _post('eremark');
        $jml              = _post('jml');
        $f_jasa           = _post('f_jasa');
        $f_insentif       = _post('f_insentif');
        $f_masalah        = _post('f_masalah');

        if ($f_insentif == 'on') {
            $f_insentif = 't';
        } else {
            $f_insentif = 'f';
        }

        if ($f_masalah == 'on') {
            $f_masalah = 't';
        } else {
            $f_masalah = 'f';
        }

        /** PPH dikenakan untuk transaksi jenis jasa */
        $id_jenis_pph = _post('id_jenis_pph');
        $n_tarif_pph = _post('n_tarif_pph') ?? 0;
        $n_tarif_pph = str_replace(",", "", $n_tarif_pph);

        $v_tarif_pph = _post('v_tarif_pph') ?? 0;
        $v_tarif_pph = str_replace(",", "", $v_tarif_pph);

        if ($ddocument != '' && $ibagian != '' && $id_customer != '' && $jml > 0) {
            $id_sj = [];
            for ($i = 1; $i <= $jml; $i++) {
                $id_item  = _post('id_item_' . $i);
                if ($id_item) {
                    $id_sj[] = $id_item;
                }
            }
            $cek_ada = $this->mmaster->cek_by_sj($id_sj);
            if ($cek_ada->num_rows() > 0) {
                $data = array(
                    'sukses' => false,
                    'kode'   => $idocument,
                    'id'     => null,
                    'error'  => "SJ Sudah Pernah Dibuat Faktur Penjualan"
                );
                echo json_encode($data);
                die();
            }

            $this->db->trans_begin();
            $id = $this->mmaster->runningid();
            $idocument_new = $this->mmaster->create_header(
                $id,
                $idocument,
                $ddocument,
                $ibagian,
                $id_customer,
                $e_customer_name,
                $f_pkp,
                $n_top,
                $djatuhtempo,
                $eremark,
                $id_area,
                $id_salesman,
                $f_jasa,
                $f_insentif,
                $f_masalah,
                $id_jenis_pph,
                $n_tarif_pph,
                $v_tarif_pph
            );
            for ($i = 1; $i <= $jml; $i++) {
                $id_item  = _post('id_item_' . $i);
                if ($id_item) {
                    $this->mmaster->crete_item($id, $id_item);
                }
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                    'kode'   => $idocument_new,
                    'id'     => $id
                );
            } else {
                $this->db->trans_commit();
                // update header meterai
                // $this->mmaster->updateheader_meterai($id);

                $data = array(
                    'sukses' => true,
                    'kode'   => $idocument,
                    'id'     => $id
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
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

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $i_supplier_group = $this->uri->segment('7');

        $data = array(
            'folder'           => $this->global['folder'],
            'title'            => "Edit " . $this->global['title'],
            'title_list'       => 'List ' . $this->global['title'],
            'dfrom'            => $dfrom,
            'dto'              => $dto,
            'bagian'           => $this->mmaster->bagian()->result(),
            'head'             => $this->mmaster->get_head_edit($id)->row(),
            'detail'           => $this->mmaster->get_item_edit($id)->result(),
            'number'           => "FP-" . date('ym') . "-123456",
            'i_supplier_group' => $i_supplier_group
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_update', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id             = $this->input->post('id', TRUE);
        $idocumentold   = $this->input->post('idocumentold', TRUE);
        $ibagianold     = $this->input->post('ibagianold', TRUE);

        $idocument      = $this->input->post('idocument', TRUE);
        $ddocument      = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument  = date('Y-m-d', strtotime($ddocument));
        }
        $ibagian        = $this->input->post('ibagian', TRUE);

        $id_customer    = $this->input->post('id_customer', TRUE);
        $e_customer_name  = $this->input->post('e_customer_name', TRUE);
        $f_pkp            = $this->input->post('f_pkp', TRUE);
        $n_customer_toplength     = $this->input->post('n_customer_toplength', TRUE);
        $ipajak      = $this->input->post('ipajak', TRUE);
        $dpajak      = $this->input->post('dpajak', TRUE);
        if ($dpajak != '') {
            $dpajak  = date('Y-m-d', strtotime($dpajak));
        } else {
            $dpajak = null;
        }

        $dreceivefaktur      = $this->input->post('dreceivefaktur', TRUE);
        if ($dreceivefaktur != '') {
            $dreceivefaktur  = date('Y-m-d', strtotime($dreceivefaktur));
        } else {
            $dreceivefaktur = null;
        }

        $djatuhtempo      = $this->input->post('djatuhtempo', TRUE);
        if ($djatuhtempo != '') {
            $djatuhtempo  = date('Y-m-d', strtotime($djatuhtempo));
        }

        $eremark        = $this->input->post('eremark', TRUE);
        $vkotor         = str_replace(",", "", $this->input->post('nkotor', TRUE));
        $vdiskon        = str_replace(",", "", $this->input->post('ndiskontotal', TRUE));
        $vdpp           = str_replace(",", "", $this->input->post('vdpp', TRUE));
        $vppn           = str_replace(",", "", $this->input->post('vppn', TRUE));
        $vbersih        = str_replace(",", "", $this->input->post('nbersih', TRUE));
        $jml            = $this->input->post('jml', TRUE);

        $f_insentif       = _post('f_insentif');
        $f_masalah        = _post('f_masalah');

        if ($f_insentif == 'on') {
            $f_insentif = 't';
        } else {
            $f_insentif = 'f';
        }

        if ($f_masalah == 'on') {
            $f_masalah = 't';
        } else {
            $f_masalah = 'f';
        }

        // var_dump($id, $idocument, $ddocument, $ibagian, $id_customer, $jml);
        // die();
        if ($id != '' && $idocument != '' && $ddocument != '' && $ibagian != '' && $id_customer != '' && $jml > 0) {
            $this->db->trans_begin();
            $this->mmaster->updateheader($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih, $f_insentif, $f_masalah);
            /* $this->mmaster->delete($id);
            for ($i = 1; $i <= $jml; $i++) {
                $id_document  = $this->input->post('id_document_refferensi' . $i, TRUE);
                $id_product   = $this->input->post('id_product' . $i, TRUE);
                $e_product    = $this->input->post('e_product' . $i, TRUE);
                $nquantity    = str_replace(",", "", $this->input->post('nquantity' . $i, TRUE));
                // $vprice       = str_replace(",", "", $this->input->post('vharga' . $i, TRUE));
                $vprice       = str_replace(",", "", $this->input->post('xharga_hidden' . $i, TRUE));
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
                //if ($nquantity > 0 && ($idproduct!=null || $idproduct!='')) {
                $this->mmaster->insertdetail($id, $id_document, $id_product, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark);
                //}
            } */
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
        } else {
            $data = array(
                'sukses' => false,
                'kode'   => $idocument,
                'id'     => null
            );
        }
        echo json_encode($data);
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
            if ($this->i_level != $awal->i_level) {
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

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $i_supplier_group = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit($id)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
            'i_supplier_group' => $i_supplier_group
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_read', $data);
    }

    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');
        $dfrom      = $this->uri->segment('5');
        $dto        = $this->uri->segment('6');
        $i_supplier_group = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approve " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'id'         => $id,
            'bagian'     => $this->mmaster->bagian()->result(),
            'head'       => $this->mmaster->get_head_edit($id)->row(),
            'detail'     => $this->mmaster->get_item_edit($id)->result(),
            'number'     => "FP-" . date('ym') . "-123456",
            'i_supplier_group' => $i_supplier_group
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vform_approve', $data);
    }

    /*----------  CETAK NOTA  ----------*/
    /*
    * Jika type = 'y' maka cetak yang harga;
    * Jika type = 't' maka cetak yang non harga;
    */

    public function cetak()
    {
        $id         = $this->uri->segment(4);
        $type       = $this->uri->segment(5);
        $id_customer = $this->uri->segment(6);
        $d_document = $this->uri->segment(7);

        $constant = [
            'address' => check_constant('AlmtPerusahaan'),
            'telp' => check_constant('CallCenter') ?? check_constant('TlpPerusahaan'),
            'fax' => check_constant('FaxPerusahaan'),
            'npwp' => check_constant('NPWPPerusahaan'),
            'kota' => check_constant('KotaPerusahaan'),
            'nama_rekening' => check_constant('NmRek'),
            'bank_rekening' => check_constant('BkRek'),
            'no_rekening' => check_constant('NoRek'),
            'TtdNota' => check_constant('TtdNota'),
            'no_telp' => check_constant('no_telp'),
            'no_whatsapp' => check_constant('no_whatsapp'),
            'up_nama' => check_constant('up_nama'),
        ];

        $header = $this->mmaster->baca_header_cetak_grouped($id, $id_customer);
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Cetak " . $this->global['title'],
            'id'            => $id,
            'data'          => $header,
            'datadetail'    => $this->mmaster->baca_detail_cetak_grouped($id, $d_document),
            'constant'      => $constant,
        );

        if ($type == 'y') {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' + Harga, ID : ' . $id);
            // layout per item
            // $this->load->view($this->global['folder'] . '/vformprint', $data);

            // layout item grouped
            // $this->load->view($this->global['folder'] . '/vformprint2', $data);

            // layout item and SJ grouped
            // $this->load->view($this->global['folder'] . '/vformprint3', $data);
            $d_document = date('Y-m-d', strtotime($header->row()->d_document));
            $data['current_tax'] = $this->mmaster->get_current_tax($d_document);
            // V DPP New
            $view_file = '/vformprint6';
            if ($d_document >= '2025-09-01' /* && $d_document < '2025-02-01' */) {
                // $view_file = '/vformprint5';
                // $view_file = '/vformprint7';
                $view_file = '/vform_print';
                // $view_file = '/maintenance';
            }
            /* if ($d_document >= '2025-02-01') {
                $view_file = '/maintenance';
            } */
            $this->load->view($this->global['folder'] . $view_file, $data);
        } /* else {
            $this->Logger->write('Cetak ' . $this->global['title'] . ' Non Harga, ID : ' . $id);
            $this->load->view($this->global['folder'] . '/vformprintnonharga', $data);
        } */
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

    public function get_view()
    {
        header("Content-Type: application/json", true);
        $id = _post('id');
        $data = [];
        if ($id) {
            $data = [
                'data' => $this->mmaster->get_data_header_sj($id)->row(),
                'detail' => $this->mmaster->get_data_detail_sj($id)->result(),
            ];
        }
        echo json_encode($data);
    }

    private function data_example()
    {
        return [
            [
                "Nomor" => "",
                "No Nota" => "FP-2312-000299",
                "Tgl Nota" => "2023-12-20",
                "Tgl Terima Faktur" => "2023-12-20",
                "Tgl Jatuh Tempo" => "2023-12-20",
                "No Pajak" => "5356",
                "Tgl Pajak" => "2023-12-20",
                "No Faktur Komersil" => "FK-2001-00001",
                "No SJ" => "SJ-2501-000158",
                "Tgl Terima" => "2023-12-20",
                "Kode Customer" => "DST002",
                "PPN" => "11",
                "Keterangan" => "ASADF",
                "Kode Sales" => "00",
                "Kode Area" => "02",
                "Kode Harga" => "H00",
                "Jenis Barang Keluar" => "Bagus",
                "Nomor OP (optional)" => "OP-2301-00001",
                "Kode Product" => "DAG3011",
                "Warna" => "COKELAT",
                "Size" => "ALL SIZE",
                "Qty" => 9,
                "Harga" => 46846.8468464847,
                "Diskon 1" => 10,
                "Diskon 2" => 0,
                "Diskon 3" => 0,
            ],
            [
                "Nomor" => "",
                "No Nota" => "FP-2312-000299",
                "Tgl Nota" => "2023-12-20",
                "Tgl Terima Faktur" => "2023-12-20",
                "Tgl Jatuh Tempo" => "2023-12-20",
                "No Pajak" => "5356",
                "Tgl Pajak" => "2023-12-20",
                "No Faktur Komersil" => "FK-2001-00001",
                "No SJ" => "SJ-2501-000159",
                "Tgl Terima" => "2023-12-20",
                "Kode Customer" => "DST002",
                "PPN" => "11",
                "Keterangan" => "ASADF",
                "Kode Sales" => "00",
                "Kode Area" => "02",
                "Kode Harga" => "H00",
                "Jenis Barang Keluar" => "Bagus",
                "Nomor OP (optional)" => "OP-2301-00002",
                "Kode Product" => "DAG3012",
                "Warna" => "HITAM",
                "Size" => "ALL SIZE",
                "Qty" => 10,
                "Harga" => 55000.89523312551,
                "Diskon 1" => 15,
                "Diskon 2" => 0,
                "Diskon 3" => 0,
            ],
        ];
    }

    public function import()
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

        $i_supplier_group = $this->input->post('i_supplier_group', TRUE);
        if ($i_supplier_group == '') {
            $i_supplier_group = $this->uri->segment(6);
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'title_list' => 'Import ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
            'i_supplier_group' => $i_supplier_group
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        if ($this->session->userdata('f_jasa') == 't') {
            $this->load->view($this->global['folder'] . '/vformimportjasa', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformimport', $data);
        }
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
            ->setCellValue('A1', 'Template Upload Generate Nota Penjualan ')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
            ->setCellValue('A5', '* 1 dokumen Nota berisi 1 Nomor Faktur,  Jika terdapat 2 nomor SJ berbeda dalam 1 faktur akan membuat > 1 dokumen SJ. Selanjutnya SPB akan mengacu pada Nomor SJ tersebut')
            ->setCellValue('A6', '* Kriteria dengan nilai sama antara Nomor Faktur, Tanggal SJ, Customer')
        ;
        $spreadsheet->getActiveSheet()->mergeCells("A1:Z1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:Z2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:Z3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:Z4");
        $spreadsheet->getActiveSheet()->mergeCells("A5:Z5");
        $spreadsheet->getActiveSheet()->mergeCells("A6:Z6");
        $a = 0;
        foreach ($data_example[0] as $key => $value) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . '7', $key);
            $a++;
        }

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:U2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("V8:Z2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);

        /** kasih contoh */
        foreach ($data_example as $key => $value) {
            $key = $key + 8;
            foreach ($value as $kolom => $isi) {
                $kolom_index = array_search($kolom, array_keys($data_example[0]));
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($abjad[$kolom_index] . $key, $isi);
            }
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:Z7');

        /** sheet customer sebagai referensi */
        $query = $this->mmaster->get_list_customer();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 1);
        /** sheet customer */

        /** sheet sales sebagai referensi */
        $query = $this->mmaster->get_list_sales();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 2);
        /** sheet sales */

        /** sheet area sebagai referensi */
        $query = $this->mmaster->get_list_area();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 3);
        /** sheet area */

        /** sheet harga kode sebagai referensi */
        $query = $this->mmaster->get_list_harga_kode();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 4);
        /** sheet harga kode */

        /** sheet product sebagai referensi */
        $query = $this->mmaster->get_list_product_base();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 5);
        /** sheet product */

        /** sheet color sebagai referensi */
        $query = $this->mmaster->get_list_color();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 6);
        /** sheet color */

        /** sheet size sebagai referensi */
        $query = $this->mmaster->get_list_size();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 7);
        /** sheet size */

        /** kembali ke sheet awal */
        $spreadsheet->setActiveSheetIndex(0);
        $spreadsheet->getActiveSheet()->setSelectedCell("A1");

        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setVisible(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setVisible(false);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_upload_generate_nota_penjualan.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    private function referensi_sheet_old($spreadsheet, $abjad, $query, $sheetActive = 1)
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

    private function referensi_sheet($spreadsheet, $abjad, $query, $sheetActive = 1)
    {
        $sheet = $spreadsheet;

        $sheet
            ->createSheet()
            ->setTitle($query->title);

        $a = 0;
        $satu = 1;

        foreach (@json_decode($query->result)[0] as $key => $row) {
            $cell = $abjad[$a] . $satu;

            $sheet
                ->setActiveSheetIndex($sheetActive)
                ->setCellValueExplicit(
                    $cell,
                    (string) $key,
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

            $a++;
        }

        // Semua kolom dijadikan TEXT
        foreach (excelColumnRange('A', 'ZZ') as $columnID) {
            $sheet->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);

            $sheet->getActiveSheet()
                ->getStyle($columnID . ':' . $columnID)
                ->getNumberFormat()
                ->setFormatCode('@');
        }

        $kolom = 2;

        foreach (json_decode($query->result) as $key => $row) {

            foreach ($row as $k => $v) {

                $col_index = array_search(
                    $k,
                    array_keys((array) $row)
                );

                $cell = $abjad[$col_index] . $kolom;

                $sheet
                    ->setActiveSheetIndex($sheetActive)
                    ->setCellValueExplicit(
                        $cell,
                        (string) $v,
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
            }

            $kolom++;
        }

        $sheet
            ->getActiveSheet()
            ->getProtection()
            ->setSheet(true);

        $sheet
            ->getActiveSheet()
            ->getProtection()
            ->setPassword('THEPASSWORD');
    }

    public function upload_template()
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $config = array(
            'upload_path'   => "./import/notapenjualan/",
            'allowed_types' => "xlsx",
            'file_name'     => "UPLOAD_NOTA_PENJUALAN.xlsx",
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
        $hrow          = $sheet->getHighestDataRow('B');

        /** load data pndukukng */
        if ($this->data_customer == null || $this->data_sales == null || $this->data_area == null || $this->data_harga_kode == null || $this->data_product_base == null || $this->data_size == null || $this->data_color == null || $this->data_jenis_barang_keluar == null) {
            $this->init();
        }

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];

        $activeSheet = $spreadsheet->getActiveSheet();

        $existing_nota = $this->mmaster->get_all_nota_exists($this->id_company)->result();
        $existing_sj   = $this->mmaster->get_all_sj_exists($this->id_company)->result();

        $existing_nota = array_column($existing_nota, 'i_document_new');
        $existing_sj   = array_column($existing_sj, 'i_document_new');

        for ($n = 10; $n <= $hrow; $n++) {
            $d_spb_sj_nota = strtoupper($activeSheet->getCell('C' . $n)->getValue());
            if (is_numeric($d_spb_sj_nota)) {
                $d_spb_sj_nota = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($d_spb_sj_nota)->format('Y-m-d');
            } else {
                $d_spb_sj_nota = date('Y-m-d', strtotime($d_spb_sj_nota));
            }

            $d_receive = strtoupper($activeSheet->getCell('J' . $n)->getValue());
            if (is_numeric($d_receive)) {
                $d_receive = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($d_receive)->format('Y-m-d');
            } else {
                $d_receive = date('Y-m-d', strtotime($d_receive));
            }

            $d_jatuh_tempo = strtoupper($activeSheet->getCell('E' . $n)->getValue());
            if (is_numeric($d_jatuh_tempo)) {
                $d_jatuh_tempo = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($d_jatuh_tempo)->format('Y-m-d');
            } else {
                $d_jatuh_tempo = date('Y-m-d', strtotime($d_jatuh_tempo));
            }

            $_data = [
                'i_nota' => strtoupper($activeSheet->getCell('B' . $n)->getValue()),
                'd_spb_sj_nota' => $d_spb_sj_nota,
                'd_terima_faktur' => $d_spb_sj_nota,
                'd_jatuh_tempo' => $d_jatuh_tempo,
                'i_pajak' => strtoupper($activeSheet->getCell('F' . $n)->getValue()),
                'd_pajak' => strtoupper($activeSheet->getCell('G' . $n)->getValue()),
                'i_faktur_komersial' => strtoupper($activeSheet->getCell('H' . $n)->getValue()),
                'i_sj' => strtoupper($activeSheet->getCell('I' . $n)->getValue()),
                'd_receive' => $d_receive,
                'i_customer' => strtoupper($activeSheet->getCell('K' . $n)->getFormattedValue()),
                'n_ppn' => str_replace(',', '', $activeSheet->getCell('L' . $n)->getFormattedValue()),
                'e_remark' => strtoupper($activeSheet->getCell('M' . $n)->getValue()),
                'i_sales' => strtoupper($activeSheet->getCell('N' . $n)->getFormattedValue()),
                'i_area' => strtoupper($activeSheet->getCell('O' . $n)->getFormattedValue()),
                'i_harga' => strtoupper($activeSheet->getCell('P' . $n)->getFormattedValue()),
                'e_jenis_name' => strtoupper($activeSheet->getCell('Q' . $n)->getValue()),
                'i_op' => strtoupper($activeSheet->getCell('R' . $n)->getValue()),
                'i_product_base' => strtoupper($activeSheet->getCell('S' . $n)->getValue()),
                'e_color_name' => strtoupper($activeSheet->getCell('T' . $n)->getValue()),
                'e_size_name' => strtoupper($activeSheet->getCell('U' . $n)->getValue()),
                'n_quantity' => str_replace(',', '', $activeSheet->getCell('V' . $n)->getFormattedValue()),
                'v_price' => str_replace(',', '', $activeSheet->getCell('W' . $n)->getFormattedValue()),
                'n_diskon1' => str_replace(',', '', $activeSheet->getCell('X' . $n)->getFormattedValue()),
                'n_diskon2' => str_replace(',', '', $activeSheet->getCell('Y' . $n)->getFormattedValue()),
                'n_diskon3' => str_replace(',', '', $activeSheet->getCell('Z' . $n)->getFormattedValue())
            ];

            if (empty(@$_data['i_customer'])) {
                continue;
            }

            $is_item_valid = true;
            /** cek customer */
            if ($_data['i_customer'] == null || !array_key_exists(trim(strtoupper($_data['i_customer'])), $this->data_customer)) {
                $_data['errors'][] = 'i_customer';
                $is_item_valid = false;
            }

            /** cek sales */
            if ($_data['i_sales'] == null || !array_key_exists(trim(strtoupper($_data['i_sales'])), $this->data_sales)) {
                $_data['errors'][] = 'i_sales';
                $is_item_valid = false;
            }

            // /** cek area */
            // if ($_data['i_area'] == null || !array_key_exists($_data['i_area'], $this->data_area)) {
            //     $_data['errors'][] = 'i_area';
            //     $is_item_valid = false;
            // }

            // /** cek harga_kode */
            // if ($_data['i_harga'] == null || !array_key_exists($_data['i_harga'], $this->data_harga_kode)) {
            //     $_data['errors'][] = 'i_harga';
            //     $is_item_valid = false;
            // }

            /** cek jenis_barang_keluar */
            if ($_data['e_jenis_name'] == null || !array_key_exists(trim(strtoupper($_data['e_jenis_name'])), $this->data_jenis_barang_keluar)) {
                $_data['errors'][] = 'e_jenis_name';
                $is_item_valid = false;
            }

            /** cek product_base */
            if ($_data['i_product_base'] == null || !array_key_exists(trim(strtoupper($_data['i_product_base'])) . trim(strtoupper($_data['e_color_name'])) . trim(strtoupper($_data['e_size_name'])), $this->data_product_base)) {
                $_data['errors'][] = 'i_product_base';
                $is_item_valid = false;
            }

            /** cek color */
            /* if ($_data['e_color_name'] == null || !array_key_exists(trim(strtoupper($_data['e_color_name'])), $this->data_color)) {
                $_data['errors'][] = 'e_color_name';
                $is_item_valid = false;
            } */

            /** cek size */
            /* if ($_data['e_size_name'] == null || !array_key_exists(trim(strtoupper($_data['e_size_name'])), $this->data_size)) {
                $_data['errors'][] = 'e_size_name';
                $is_item_valid = false;
            } */

            /** cek nota is exists */
            /* if($_data['i_nota'] != null){
                $i_nota = $this->mmaster->cek_nota_exists($_data['i_nota'], $this->id_company);
                if($i_nota->num_rows() > 0){
                    $_data['errors'][] = 'i_nota';
                    $is_item_valid = false;
                }
            } */
            if (in_array($_data['i_nota'], $existing_nota)) {
                $_data['errors'][] = 'i_nota';
                $is_item_valid = false;
            }

            /** cek sj is exists */
            /* if($_data['i_sj'] != null){
                $i_sj = $this->mmaster->cek_sj_exists($_data['i_sj'], $this->id_company);
                if($i_sj->num_rows() > 0){
                    $_data['errors'][] = 'i_sj';
                    $is_item_valid = false;
                }
            } */
            if (in_array($_data['i_sj'], $existing_sj)) {
                $_data['errors'][] = 'i_sj';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_nota'] . '|' . $_data['i_sj'] . '|' . $_data['i_customer'] . '|' . $_data['i_sales'] . '|' . $_data['i_area'] . '|' . $_data['e_jenis_name'] . '|' . $_data['i_product_base'] . '|' . $_data['e_color_name'] . '|' . $_data['e_size_name'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $_data['i_bagian_spb'] = $this->default_i_bagian_spbj;
                $_data['i_bagian_sj'] = $this->default_i_bagian_sj;
                $_data['i_bagian_nota'] = $this->default_i_bagian_nota;
                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /* $count_before = count($data_valid) + count($data_invalid);

        $data_valid = $this->remove_duplicate($data_valid);
        $data_invalid = $this->remove_duplicate($data_invalid);

        $count_after = count($data_valid) + count($data_invalid); */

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
                'data_invalid' => $data_invalid,
                /* 'count_before' => $count_before,
                'count_after' => $count_after, */
            ];
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid,
                /* 'count_before' => $count_before,
                'count_after' => $count_after, */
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
                'i_bagian_spb' => strtoupper($item['i_bagian_spb']),
                'i_bagian_sj' => strtoupper($item['i_bagian_sj']),
                'i_bagian_nota' => strtoupper($item['i_bagian_nota']),
                'i_nota' => strtoupper($item['i_nota']),
                'd_spb_sj_nota' => strtoupper($item['d_spb_sj_nota']),
                'd_terima_faktur' => strtoupper($item['d_terima_faktur']),
                'd_jatuh_tempo' => strtoupper($item['d_jatuh_tempo']),
                'i_pajak' => strtoupper($item['i_pajak']),
                'd_pajak' => strtoupper($item['d_pajak']),
                'i_faktur_komersial' => strtoupper($item['i_faktur_komersial']),
                'i_sj' => strtoupper($item['i_sj']),
                'd_receive' => strtoupper($item['d_receive']),
                'i_customer' => strtoupper($item['i_customer']),
                'n_ppn' => $item['n_ppn'],
                'e_remark' => strtoupper($item['e_remark']),
                'i_sales' => strtoupper($item['i_sales']),
                'i_area' => strtoupper($item['i_area']),
                'i_harga' => strtoupper($item['i_harga']),
                'e_jenis_name' => strtoupper($item['e_jenis_name']),
                'i_op' => strtoupper($item['i_op']),
                'i_product_base' => strtoupper($item['i_product_base']),
                'e_color_name' => strtoupper($item['e_color_name']),
                'e_size_name' => strtoupper($item['e_size_name']),
                'n_quantity' => $item['n_quantity'],
                'v_price' => $item['v_price'],
                'n_diskon1' => $item['n_diskon1'],
                'n_diskon2' => $item['n_diskon2'],
                'n_diskon3' => $item['n_diskon3']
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
                $this->Logger->write('Upload Generate Nota Penjualan, Company:' . $this->id_company);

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
        /* $result = [];
        $seen = [];

        foreach ($data as $row) {

            $key = json_encode([
                $row['i_nota'],
                $row['i_sj'],
                $row['i_customer'],
                $row['i_sales'],
                $row['i_area'],
                $row['i_product_base'],
                $row['e_color_name'],
                $row['e_size_name'],
            ]);

            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $result[] = $row;
            }
        }

        return $result; */
        $grouped = [];

        foreach ($data as $row) {

            $key = json_encode([
                $row['i_nota'],
                $row['i_sj'],
                $row['i_customer'],
                $row['i_sales'],
                $row['i_area'],
                $row['e_jenis_name'],
                @$row['i_om'],
                @$row['e_jenis_produk'],
                $row['i_product_base'],
                $row['e_color_name'],
                $row['e_size_name'],
            ]);

            if (!isset($grouped[$key])) {
                // pertama kali ketemu → simpan semua data
                $grouped[$key] = $row;
                $grouped[$key]['n_quantity'] = (int) $row['n_quantity'];
            } else {
                // kalau sudah ada → tambah quantity
                $grouped[$key]['n_quantity'] += (int) $row['n_quantity'];
            }
        }

        // reset index numeric
        $result = array_values($grouped);

        return $result;
    }



    /* JASA KONT */
    private function data_example_jasa()
    {
        return [
            [
                "Nomor" => "",
                "No Nota" => "FP-2510-000009",
                "Tgl Nota" => "2025-10-09",
                "Tgl Terima Faktur" => "2025-10-09",
                "Tgl Jatuh Tempo" => "2025-10-09",
                "No Pajak" => "5356",
                "Tgl Pajak" => "2025-10-09",
                "No Faktur Komersil" => "FK-2601-000001",
                "No SJ" => "SJ-2510-000008",
                "Tgl Terima" => "2025-10-09",
                "Kode Customer" => "C0036",
                "PPN" => "11",
                "Keterangan" => "ASADF",
                "Kode Sales" => "00",
                "Kode Area" => "02",
                "Kode Harga" => "00",
                "Jenis Barang Keluar" => "Bagus",
                "Nomor OM" => "OM-2509-WIP-0173",
                "Jenis Produk" => "JADI",
                "Kode Product" => "OB59204",
                "Warna" => "CREAM",
                "Size" => "ALL SIZE",
                "Qty" => 9,
                "Harga" => 46846.846846485,
                "Diskon 1" => 10,
                "Diskon 2" => 0,
                "Diskon 3" => 0,
                "Gudang Realisasi" => 'JJ011',
            ],
            [
                "Nomor" => "",
                "No Nota" => "FP-2510-000009",
                "Tgl Nota" => "2025-10-09",
                "Tgl Terima Faktur" => "2025-10-09",
                "Tgl Jatuh Tempo" => "2025-10-09",
                "No Pajak" => "5356",
                "Tgl Pajak" => "2025-10-09",
                "No Faktur Komersil" => "FK-2601-000001",
                "No SJ" => "SJ-2510-000008",
                "Tgl Terima" => "2025-10-09",
                "Kode Customer" => "C0036",
                "PPN" => "11",
                "Keterangan" => "ASADF",
                "Kode Sales" => "00",
                "Kode Area" => "02",
                "Kode Harga" => "00",
                "Jenis Barang Keluar" => "Bagus",
                "Nomor OM" => "OM-2509-WIP-0173",
                "Jenis Produk" => "JADI",
                "Kode Product" => "OB59203",
                "Warna" => "ABU-ABU",
                "Size" => "ALL SIZE",
                "Qty" => 9,
                "Harga" => 46846.846846485,
                "Diskon 1" => 10,
                "Diskon 2" => 0,
                "Diskon 3" => 0,
                "Gudang Realisasi" => 'JJ011',
            ],
            [
                "Nomor" => "",
                "No Nota" => "FP-2510-000009",
                "Tgl Nota" => "2025-10-09",
                "Tgl Terima Faktur" => "2025-10-09",
                "Tgl Jatuh Tempo" => "2025-10-09",
                "No Pajak" => "5356",
                "Tgl Pajak" => "2025-10-09",
                "No Faktur Komersil" => "FK-2601-000001",
                "No SJ" => "SJ-2510-000009",
                "Tgl Terima" => "2025-10-09",
                "Kode Customer" => "C0036",
                "PPN" => "11",
                "Keterangan" => "ASADF",
                "Kode Sales" => "00",
                "Kode Area" => "02",
                "Kode Harga" => "00",
                "Jenis Barang Keluar" => "Bagus",
                "Nomor OM" => "OM-2509-GAP-0013",
                "Jenis Produk" => "MATERIAL",
                "Kode Product" => "PDCDB010000DB02",
                "Warna" => "-",
                "Size" => "-",
                "Qty" => 10,
                "Harga" => 55000.895233126,
                "Diskon 1" => 15,
                "Diskon 2" => 0,
                "Diskon 3" => 0,
                "Gudang Realisasi" => 'JF011',
            ],
        ];
    }

    public function export_jasa()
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

        $data_example = $this->data_example_jasa();

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Generate Nota Penjualan Jasa')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
            ->setCellValue('A5', '* 1 dokumen Nota berisi 1 Nomor Faktur,  Jika terdapat 2 nomor SJ berbeda dalam 1 faktur akan membuat > 1 dokumen SJ. Selanjutnya SPJ akan mengacu pada Nomor SJ tersebut')
            ->setCellValue('A6', '* Kriteria dengan nilai sama antara Nomor Faktur, Tanggal SJ, Customer')
        ;
        $spreadsheet->getActiveSheet()->mergeCells("A1:AA1");
        $spreadsheet->getActiveSheet()->mergeCells("A2:AA2");
        $spreadsheet->getActiveSheet()->mergeCells("A3:AA3");
        $spreadsheet->getActiveSheet()->mergeCells("A4:AA4");
        $spreadsheet->getActiveSheet()->mergeCells("A5:AA5");
        $spreadsheet->getActiveSheet()->mergeCells("A6:AA6");
        $a = 0;
        foreach ($data_example[0] as $key => $value) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$a] . '7', $key);
            $a++;
        }

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:V2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("W8:AA2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);

        /** kasih contoh */
        foreach ($data_example as $key => $value) {
            $key = $key + 8;
            foreach ($value as $kolom => $isi) {
                $kolom_index = array_search($kolom, array_keys($data_example[0]));
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($abjad[$kolom_index] . $key, $isi);
            }
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:AA7');

        /** sheet customer sebagai referensi */
        $query = $this->mmaster->get_list_customer();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 1);
        /** sheet customer */

        /** sheet sales sebagai referensi */
        $query = $this->mmaster->get_list_sales();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 2);
        /** sheet sales */

        /** sheet area sebagai referensi */
        $query = $this->mmaster->get_list_area();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 3);
        /** sheet area */

        /** sheet harga kode sebagai referensi */
        $query = $this->mmaster->get_list_harga_kode();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 4);
        /** sheet harga kode */

        // /** sheet product sebagai referensi */
        // $query = $this->mmaster->get_list_product_base();
        // $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 5);
        // /** sheet product */

        // /** sheet color sebagai referensi */
        // $query = $this->mmaster->get_list_color();
        // $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 6);
        // /** sheet color */

        // /** sheet size sebagai referensi */
        // $query = $this->mmaster->get_list_size();
        // $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 7);
        // /** sheet size */

        /** sheet bagian realisasi sebagai referensi */
        $query = $this->mmaster->get_list_bagian_realisasi();
        $this->referensi_sheet($spreadsheet, $abjad, $query->row(), 5);
        /** sheet bagian realisasi */

        /** kembali ke sheet awal */
        $spreadsheet->setActiveSheetIndex(0);
        $spreadsheet->getActiveSheet()->setSelectedCell("A1");

        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setVisible(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setVisible(false);

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_upload_generate_nota_penjualan.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }

    public function upload_template_jasa()
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $config = array(
            'upload_path'   => "./import/notapenjualan/",
            'allowed_types' => "xlsx",
            'file_name'     => "UPLOAD_NOTA_PENJUALAN.xlsx",
            'max_size'      => '10240', // 10MB
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload("userfile")) {
            echo 'error guys';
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
        $hrow          = $sheet->getHighestDataRow('B');

        /** load data pndukukng */
        if ($this->data_customer == null || $this->data_sales == null || $this->data_area == null || $this->data_harga_kode == null || $this->data_product_base == null || $this->data_size == null || $this->data_color == null || $this->data_jenis_barang_keluar == null) {
            $this->init();
        }

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];
        $activeSheet = $spreadsheet->getActiveSheet();

        $existing_nota = $this->mmaster->get_all_nota_exists($this->id_company)->result();
        $existing_sj   = $this->mmaster->get_all_sj_exists($this->id_company)->result();
        // $existing_om = $this->mmaster->get_all_om_exists($this->id_company)->result();

        $existing_nota = array_column($existing_nota, 'i_document_new');
        $existing_sj   = array_column($existing_sj, 'i_document_new');
        // $existing_om   = array_column($existing_om, 'i_document');

        for ($n = 11; $n <= $hrow; $n++) {
            $_data = [
                'i_nota' => strtoupper($activeSheet->getCell('B' . $n)->getValue()),
                'd_spj_sj_nota' => strtoupper($activeSheet->getCell('C' . $n)->getValue()),
                'd_terima_faktur' => strtoupper($activeSheet->getCell('D' . $n)->getValue()),
                'd_jatuh_tempo' => strtoupper($activeSheet->getCell('E' . $n)->getValue()),
                'i_pajak' => strtoupper($activeSheet->getCell('F' . $n)->getValue()),
                'd_pajak' => strtoupper($activeSheet->getCell('G' . $n)->getValue()),
                'i_faktur_komersial' => strtoupper($activeSheet->getCell('H' . $n)->getValue()),
                'i_sj' => strtoupper($activeSheet->getCell('I' . $n)->getValue()),
                'd_receive' => strtoupper($activeSheet->getCell('J' . $n)->getValue()),
                'i_customer' => strtoupper($activeSheet->getCell('K' . $n)->getValue()),
                'n_ppn' => str_replace(',', '', $activeSheet->getCell('L' . $n)->getFormattedValue()),
                'e_remark' => strtoupper($activeSheet->getCell('M' . $n)->getValue()),
                'i_sales' => strtoupper($activeSheet->getCell('N' . $n)->getValue()),
                'i_area' => strtoupper($activeSheet->getCell('O' . $n)->getValue()),
                'i_harga' => strtoupper($activeSheet->getCell('P' . $n)->getValue()),
                'e_jenis_name' => strtoupper($activeSheet->getCell('Q' . $n)->getValue()),
                'i_om' => strtoupper($activeSheet->getCell('R' . $n)->getValue()),
                'e_jenis_produk' => strtoupper($activeSheet->getCell('S' . $n)->getValue()),
                'i_product_base' => strtoupper($activeSheet->getCell('T' . $n)->getValue()),
                'e_color_name' => strtoupper($activeSheet->getCell('U' . $n)->getValue()),
                'e_size_name' => strtoupper($activeSheet->getCell('V' . $n)->getValue()),
                'n_quantity' => str_replace(',', '', $activeSheet->getCell('W' . $n)->getFormattedValue()),
                'v_price' => str_replace(',', '', $activeSheet->getCell('X' . $n)->getFormattedValue()),
                'n_diskon1' => str_replace(',', '', $activeSheet->getCell('Y' . $n)->getFormattedValue()),
                'n_diskon2' => str_replace(',', '', $activeSheet->getCell('Z' . $n)->getFormattedValue()),
                'n_diskon3' => str_replace(',', '', $activeSheet->getCell('AA' . $n)->getFormattedValue()),
                'i_bagian_realisasi' => str_replace(',', '', $activeSheet->getCell('AB' . $n)->getFormattedValue()),
            ];

            if (empty(@$_data['i_customer'])) {
                continue;
            }

            $is_item_valid = true;
            /** cek customer */
            if ($_data['i_customer'] == null || !array_key_exists(trim(strtoupper($_data['i_customer'])), $this->data_customer)) {
                $_data['errors'][] = 'i_customer';
                $is_item_valid = false;
            }

            /** cek sales */
            if ($_data['i_sales'] == null || !array_key_exists(trim(strtoupper($_data['i_sales'])), $this->data_sales)) {
                $_data['errors'][] = 'i_sales';
                $is_item_valid = false;
            }

            // /** cek area */
            // if ($_data['i_area'] == null || !array_key_exists($_data['i_area'], $this->data_area)) {
            //     $_data['errors'][] = 'i_area';
            //     $is_item_valid = false;
            // }

            // /** cek harga_kode */
            // if ($_data['i_harga'] == null || !array_key_exists($_data['i_harga'], $this->data_harga_kode)) {
            //     $_data['errors'][] = 'i_harga';
            //     $is_item_valid = false;
            // }

            /** cek jenis_barang_keluar */
            if ($_data['e_jenis_name'] == null || !array_key_exists(trim(strtoupper($_data['e_jenis_name'])), $this->data_jenis_barang_keluar)) {
                $_data['errors'][] = 'e_jenis_name';
                $is_item_valid = false;
            }

            /** cek product_base */
            if ($_data['i_product_base'] == null || !array_key_exists(trim(strtoupper($_data['i_product_base'])) . trim(strtoupper($_data['i_om'])) . trim(strtoupper($_data['e_jenis_produk'])) . trim(strtoupper($_data['e_color_name'])) . trim(strtoupper($_data['e_size_name'])), $this->data_product_base)) {
                $_data['errors'][] = 'i_product_base';
                $is_item_valid = false;
            }

            // /** cek color */
            // if ($_data['e_color_name'] == null || !array_key_exists($_data['e_color_name'], $this->data_color)) {
            //     $_data['errors'][] = 'e_color_name';
            //     $is_item_valid = false;
            // }

            // /** cek size */
            // if ($_data['e_size_name'] == null || !array_key_exists($_data['e_size_name'], $this->data_size)) {
            //     $_data['errors'][] = 'e_size_name';
            //     $is_item_valid = false;
            // }

            /** cek bagian_realisasi */
            if ($_data['i_bagian_realisasi'] == null || !array_key_exists($_data['i_bagian_realisasi'], $this->data_bagian_realisasi)) {
                $_data['errors'][] = 'i_bagian_realisasi';
                $is_item_valid = false;
            }

            /** cek nota is exists */
            /* if($_data['i_nota'] != null){
                $i_nota = $this->mmaster->cek_nota_exists($_data['i_nota'], $this->id_company);
                if($i_nota->num_rows() > 0){
                    $_data['errors'][] = 'i_nota';
                    $is_item_valid = false;
                }
            } */
            if (in_array($_data['i_nota'], $existing_nota)) {
                $_data['errors'][] = 'i_nota';
                $is_item_valid = false;
            }

            /** cek sj is exists */
            /* if($_data['i_sj'] != null){
                $i_sj = $this->mmaster->cek_sj_exists($_data['i_sj'], $this->id_company);
                if($i_sj->num_rows() > 0){
                    $_data['errors'][] = 'i_sj';
                    $is_item_valid = false;
                }
            } */
            if (in_array($_data['i_sj'], $existing_sj)) {
                $_data['errors'][] = 'i_sj';
                $is_item_valid = false;
            }

            /* if (in_array($_data['i_om'], $existing_om)) {
                $_data['errors'][] = 'i_om';
                $is_item_valid = false;
            } */

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_nota'] . '|' . $_data['i_sj'] . '|' . $_data['i_customer'] . '|' . $_data['i_sales'] . '|' . $_data['i_area'] . '|' . $_data['e_jenis_name'] . '|' . $_data['i_om'] . '|' . $_data['e_jenis_produk'] . '|' . $_data['i_product_base'] . '|' . $_data['e_color_name'] . '|' . $_data['e_size_name'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $_data['i_bagian_spj'] = $this->default_i_bagian_spbj;
                $_data['i_bagian_sj'] = $this->default_i_bagian_sj;
                $_data['i_bagian_nota'] = $this->default_i_bagian_nota;
                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /* $count_before = count($data_valid) + count($data_invalid);

        $data_valid = $this->remove_duplicate($data_valid);
        $data_invalid = $this->remove_duplicate($data_invalid);

        $count_after = count($data_valid) + count($data_invalid); */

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
                'data_invalid' => $data_invalid,
                /* 'count_before' => $count_before,
                'count_after' => $count_after */
            ];
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid,
                /* 'count_before' => $count_before,
                'count_after' => $count_after */
            ];
        }

        echo json_encode($response);
    }

    /*----------  SIMPAN DATA UPLOAD  ----------*/
    public function simpan_upload_jasa()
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
                'i_bagian_spj' => strtoupper($item['i_bagian_spj']),
                'i_bagian_sj' => strtoupper($item['i_bagian_sj']),
                'i_bagian_nota' => strtoupper($item['i_bagian_nota']),
                'i_nota' => strtoupper($item['i_nota']),
                'd_spj_sj_nota' => strtoupper($item['d_spj_sj_nota']),
                'd_terima_faktur' => strtoupper($item['d_terima_faktur']),
                'd_jatuh_tempo' => strtoupper($item['d_jatuh_tempo']),
                'i_pajak' => strtoupper($item['i_pajak']),
                'd_pajak' => strtoupper($item['d_pajak']),
                'i_faktur_komersial' => strtoupper($item['i_faktur_komersial']),
                'i_sj' => strtoupper($item['i_sj']),
                'd_receive' => strtoupper($item['d_receive']),
                'i_customer' => strtoupper($item['i_customer']),
                'n_ppn' => $item['n_ppn'],
                'e_remark' => strtoupper($item['e_remark']),
                'i_sales' => strtoupper($item['i_sales']),
                'i_area' => strtoupper($item['i_area']),
                'i_harga' => strtoupper($item['i_harga']),
                'e_jenis_name' => strtoupper($item['e_jenis_name']),
                'i_om' => strtoupper($item['i_om']),
                'e_jenis_produk' => strtoupper($item['e_jenis_produk']),
                'i_product_base' => strtoupper($item['i_product_base']),
                'e_color_name' => strtoupper($item['e_color_name']),
                'e_size_name' => strtoupper($item['e_size_name']),
                'n_quantity' => $item['n_quantity'],
                'v_price' => $item['v_price'],
                'n_diskon1' => $item['n_diskon1'],
                'n_diskon2' => $item['n_diskon2'],
                'n_diskon3' => $item['n_diskon3'],
                'i_bagian_realisasi' => $item['i_bagian_realisasi'],
            ];
            $data_valid[] = $_data;
        }

        if (!empty($data_valid)) {
            $this->db->trans_begin();
            $this->mmaster->simpan_upload_jasa($data_valid);
            $this->mmaster->restart_sequence_jasa();

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Generate Nota Penjualan Jasa, Company:' . $this->id_company);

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
}
/* End of file Cform.php */
