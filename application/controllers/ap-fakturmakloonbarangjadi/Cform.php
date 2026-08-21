<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
/* use PhpOffice\PhpSpreadsheet\Style\Fill; */
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment; */
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2040123';

    public $DB_UNITY = 'dbunit';

    public $I_TYPE_AP = '15';
    public $I_TYPE_PENGESETAN = '08';
    public $I_TYPE_PENGADAAN = '09';
    public $I_TYPE_PACKING = '12';
    public $I_TYPE_FINISHING = '23';
    public $I_TYPE_GUDANG_JASA = '36';
    public $data_supplier = null;
    public $data_product = null;
    public $data_bagian_produksi = null;
    public $data_makloon = null;
    // public $data_satuan = null;
    public $default_i_bagian_upload = null;
    public $default_i_bagian_ap = null;

    public $COMPANY_JASA = 'jasa';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');

        $this->init();
    }

    protected function init()
    {
        $query = $this->mmaster->get_list_supplier();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                if (!isset($result[$row->i_supplier])) {
                    $result[$row->i_supplier] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_supplier = $result;
            }
        }

        $query = $this->mmaster->get_list_product();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                $uniq = trim($row->i_product_base) . trim($row->e_color_name) . trim($row->e_size_name);
                if (!isset($result[$uniq])) {
                    $result[$uniq] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_product = $result;
            }
        }

        $query = $this->mmaster->get_list_bagian_produksi();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                if (!isset($result[$row->i_bagian])) {
                    $result[$row->i_bagian] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_bagian_produksi = $result;
            }
        }

        $query = $this->mmaster->get_list_makloon();
        if ($query->num_rows() >= 1) {
            $result = [];
            /** build index */
            foreach ($query->result() as $row) {
                if (!isset($result[$row->e_type_makloon_name])) {
                    $result[$row->e_type_makloon_name] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_makloon = $result;
            }
        }

        $query = $this->mmaster->default_i_bagian_upload();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_upload = $result->i_bagian;
        }

        $query = $this->mmaster->default_i_bagian_ap();
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->default_i_bagian_ap = $result->i_bagian;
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
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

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
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dfrom, $dto);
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
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "FP-" . date('ym') . "-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function getpartner()
    {
        $filter = [];
        $data   = $this->mmaster->getpartner(strtoupper($this->input->get('q')), $this->i_menu);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id_supplier . '|' . $row->i_supplier . '|' . $row->i_type_pajak . '|' . $row->f_pkp . '|' . $row->n_supplier_toplength . '|' . $row->n_diskon,
                'text'  => $row->e_supplier_name,
            );
        }
        echo json_encode($filter);
    }

    public function getreferensi()
    {
        $filter = [];
        $partner   = explode('|', $this->input->get('ipartner'));
        $idpartner = $partner[0];
        $ipartner  = $partner[1];
        $ipajak    = $partner[2];
        $data   = $this->mmaster->getreferensi(strtoupper($this->input->get('q')), $idpartner, $this->i_menu);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_document,
            );
        }
        echo json_encode($filter);
    }

    public function getdetailref()
    {
        header("Content-Type: application/json", true);
        $id      = $this->input->post('id');
        $partner = explode('|', $this->input->post('partner'));
        $idpartner = $partner[0];
        $ipartner  = $partner[1];
        $ipajak    = $partner[2];
        $fpkp      = $partner[3];
        $ntop      = $partner[4];
        $ndiskon   = $partner[5];
        $jml    = $this->mmaster->getdetailref($id, $idpartner, $this->i_menu);
        $query  = array(
            'head'   => $this->mmaster->getheadref($id, $ipajak, $fpkp, $ntop, $ndiskon)->row(),
            'jmlitem' => $jml->num_rows(),
            'detail' => $this->mmaster->getdetailref($id, $idpartner, $this->i_menu)->result_array()
        );
        echo json_encode($query);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cekkode($this->input->post('kode', TRUE), $this->input->post('ibagian', TRUE));
        if ($data->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function number()
    {
        $number = "";

        $tgl = date('Y-m-d', strtotime($this->input->post('tgl', TRUE)));
        $i_bagian = $this->input->post('i_bagian', TRUE);
        if ($tgl != '' and $i_bagian != '') {
            $number = $this->mmaster->generate_nomor_dokumen($tgl, $i_bagian);
        }
        echo json_encode($number);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = date('Y-m-d', strtotime($this->input->post('d_document', TRUE)));
        /** regenerate nomor dokumen */
        $i_document = $this->mmaster->generate_nomor_dokumen($d_document, $i_bagian);
        $id_supplier = $this->input->post('id_supplier', TRUE);

        $i_pajak = $this->input->post('i_pajak', TRUE);
        $d_pajak = date('Y-m-d', strtotime($this->input->post('d_pajak', TRUE)));
        if ($d_pajak == '1970-01-01') {
            $d_pajak = null;
        }
        $i_faktur_supplier = $this->input->post('i_faktur_supplier', TRUE);
        $d_faktur_supplier = date('Y-m-d', strtotime($this->input->post('d_faktur_supplier', TRUE)));
        $d_terima_faktur = date('Y-m-d', strtotime($this->input->post('d_terima_faktur', TRUE)));
        $d_jatuh_tempo = date('Y-m-d', strtotime($this->input->post('d_jatuh_tempo', TRUE)));

        $e_remark = $this->input->post('e_remark', TRUE);

        $v_total_dpp = $this->input->post('v_total_dpp');
        $v_total_dpp = str_replace(',', '', $v_total_dpp);

        $v_total_ppn = $this->input->post('v_total_ppn');
        $v_total_ppn = str_replace(',', '', $v_total_ppn);

        $v_total_bruto = $this->input->post('v_total_bruto');
        $v_total_bruto = str_replace(',', '', $v_total_bruto);

        $v_total_diskon = @$this->input->post('v_total_diskon') ?? 0;
        $v_total_diskon = str_replace(',', '', $v_total_diskon);

        $v_total_netto = $this->input->post('v_total_netto');
        $v_total_netto = str_replace(',', '', $v_total_netto);

        /** default digit pembulatan = 2 */
        $_n_digit_pembulatan = 2;
        $n_digit_pembulatan = (int) $this->input->post('radio_opsi_pembulatan');
        if ($n_digit_pembulatan != 2) {
            $_n_digit_pembulatan = $n_digit_pembulatan;
        }

        $items = $this->input->post('items');

        $this->db->trans_begin();

        $this->mmaster->insert_header(
            $i_bagian,
            $i_document,
            $d_document,
            $id_supplier,
            $i_pajak,
            $d_pajak,
            $i_faktur_supplier,
            $d_faktur_supplier,
            $d_terima_faktur,
            $d_jatuh_tempo,
            $e_remark,
            $v_total_dpp,
            $v_total_ppn,
            $v_total_bruto,
            $v_total_diskon,
            $v_total_netto,
            $this->id_company,
            $_n_digit_pembulatan
        );
        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $id_document_ref = $item['id_document_ref'];
            $id_document_ref_item = $item['id_document_ref_item'];

            /** cek jika document ref item dari pengesetan */
            $temp_array = explode(',', $id_document_ref_item);
            if (!empty($temp_array) && count($temp_array) > 1) {
                $id_document_ref_item = null;
            }

            $table_name = $item['table_name'];
            $id_product_base = $item['id_product_base'];
            $id_type_makloon = $item['id_type_makloon'];
            $n_quantity = $item['n_quantity'];
            $n_quantity = (int) str_replace(',', '', $n_quantity);

            $v_price = $item['v_price'];
            $v_price = str_replace(',', '', $v_price);

            $v_price_manual = $item['v_price_manual'];
            $v_price_manual = str_replace(',', '', $v_price_manual);

            $v_dpp = $item['v_dpp'];
            $v_dpp = str_replace(',', '', $v_dpp);

            $v_ppn = $item['v_ppn'];
            $v_ppn = str_replace(',', '', $v_ppn);

            $v_total = $item['v_total'];
            $v_total = str_replace(',', '', $v_total);

            $n_diskon_1 = $item['n_diskon_1'];
            $n_diskon_1 = str_replace(',', '', $n_diskon_1);

            $v_diskon_1 = $item['v_diskon_1'];
            $v_diskon_1 = str_replace(',', '', $v_diskon_1);

            $n_tax = $item['n_tax'];

            $e_remark = $item['e_remark'];

            $id_om = null;
            if (@$item['id_om'] != null && (int) $item['id_om'] > 0) {
                $id_om = $item['id_om'];
            }

            $this->mmaster->insert_detail(
                $insert_id,
                $id_document_ref,
                $id_document_ref_item,
                $table_name,
                $id_product_base,
                $n_quantity,
                $v_price,
                $v_price_manual,
                $v_dpp,
                $v_ppn,
                $n_diskon_1,
                $v_diskon_1,
                $v_total,
                $v_pembulatan = 0,
                $e_remark,
                $n_tax,
                $id_type_makloon,
                $id_om
            );

            /** insert document ref item dari pengesetan */
            if (!empty($temp_array) && count($temp_array) > 1) {
                $insert_detail_id = $this->db->insert_id();

                foreach ($temp_array as $id_document_ref_item) {
                    $this->mmaster->insert_detail_ref($insert_id, $insert_detail_id, $id_document_ref_item, $id_om);
                }
            }
        }


        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_faktur_supplier);
            $data = array(
                'sukses' => true,
                'kode'   => $i_faktur_supplier,
                'id'     => $insert_id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function send()
    {
        header("Content-Type: application/json", true);
        $kode = $this->input->post('kode');
        $this->mmaster->send($kode);
    }

    public function getdetailsjedit()
    {
        header("Content-Type: application/json", true);
        $sj  = $this->input->post('sj', FALSE);
        $partner  = $this->input->post('partner', FALSE);
        $nota  = $this->input->post('nota', FALSE);
        $query  = array(
            'head' => $this->mmaster->gethead($sj, $partner)->row(),
            'detail' => $this->mmaster->getdetailedit($sj, $partner, $nota)->result_array()
        );
        //var_dump($query);
        echo json_encode($query);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $ipartner = $this->uri->segment(5);
        $dfrom = $this->uri->segment(6);
        $dto = $this->uri->segment(7);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'detail'     => $this->mmaster->data_detail($id)->result()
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

        $id = $this->input->post('id');
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = date('Y-m-d', strtotime($this->input->post('d_document', TRUE)));
        /** regenerate nomor dokumen */
        // $i_document = $this->mmaster->generate_nomor_dokumen($d_document, $i_bagian);
        $id_supplier = $this->input->post('id_supplier', TRUE);

        $i_pajak = $this->input->post('i_pajak', TRUE);
        $d_pajak = date('Y-m-d', strtotime($this->input->post('d_pajak', TRUE)));
        if ($d_pajak == '1970-01-01') {
            $d_pajak = null;
        }
        $i_faktur_supplier = $this->input->post('i_faktur_supplier', TRUE);
        $d_faktur_supplier = date('Y-m-d', strtotime($this->input->post('d_faktur_supplier', TRUE)));
        $d_terima_faktur = date('Y-m-d', strtotime($this->input->post('d_terima_faktur', TRUE)));
        $d_jatuh_tempo = date('Y-m-d', strtotime($this->input->post('d_jatuh_tempo', TRUE)));

        $e_remark = $this->input->post('e_remark', TRUE);

        $v_total_dpp = $this->input->post('v_total_dpp');
        $v_total_dpp = str_replace(',', '', $v_total_dpp);

        $v_total_ppn = $this->input->post('v_total_ppn');
        $v_total_ppn = str_replace(',', '', $v_total_ppn);

        $v_total_bruto = $this->input->post('v_total_bruto');
        $v_total_bruto = str_replace(',', '', $v_total_bruto);

        $v_total_diskon = @$this->input->post('v_total_diskon') ?? 0;
        $v_total_diskon = str_replace(',', '', $v_total_diskon);

        $v_total_netto = $this->input->post('v_total_netto');
        $v_total_netto = str_replace(',', '', $v_total_netto);

        /** default digit pembulatan = 2 */
        $_n_digit_pembulatan = 2;
        $n_digit_pembulatan = (int) $this->input->post('radio_opsi_pembulatan');
        if ($n_digit_pembulatan != 2) {
            $_n_digit_pembulatan = $n_digit_pembulatan;
        }

        $items = $this->input->post('items');

        $this->db->trans_begin();

        $this->mmaster->update_header(
            $id,
            $i_bagian,
            $i_document,
            $d_document,
            $id_supplier,
            $i_pajak,
            $d_pajak,
            $i_faktur_supplier,
            $d_faktur_supplier,
            $d_terima_faktur,
            $d_jatuh_tempo,
            $e_remark,
            $v_total_dpp,
            $v_total_ppn,
            $v_total_bruto,
            $v_total_diskon,
            $v_total_netto,
            $this->id_company,
            $_n_digit_pembulatan
        );

        $this->mmaster->delete_detail($id);

        foreach ($items as $item) {
            $id_document_ref = $item['id_document_ref'];
            $id_document_ref_item = $item['id_document_ref_item'];

            /** cek jika document ref item dari pengesetan */
            $temp_array = explode(',', $id_document_ref_item);
            if (!empty($temp_array) && count($temp_array) > 1) {
                $id_document_ref_item = null;
            }

            $table_name = $item['table_name'];
            $id_product_base = $item['id_product_base'];
            $id_type_makloon = $item['id_type_makloon'];
            $n_quantity = $item['n_quantity'];
            $n_quantity = (int) str_replace(',', '', $n_quantity);

            $v_price_makloon = $item['v_price_makloon'];
            $v_price_makloon = str_replace(',', '', $v_price_makloon);

            $v_price_manual = $item['v_price_manual'];
            $v_price_manual = str_replace(',', '', $v_price_manual);

            $v_dpp = $item['v_dpp'];
            $v_dpp = str_replace(',', '', $v_dpp);

            $v_ppn = $item['v_ppn'];
            $v_ppn = str_replace(',', '', $v_ppn);

            $v_total = $item['v_total'];
            $v_total = str_replace(',', '', $v_total);

            $n_diskon_1 = $item['n_diskon_1'];
            $n_diskon_1 = str_replace(',', '', $n_diskon_1);

            $v_diskon_1 = $item['v_diskon_1'];
            $v_diskon_1 = str_replace(',', '', $v_diskon_1);

            $n_tax = $item['n_tax'];

            $e_remark = $item['e_remark'];

            $id_om = null;
            if (@$item['id_om'] != null && (int) $item['id_om'] > 0) {
                $id_om = $item['id_om'];
            }

            $this->mmaster->insert_detail(
                $id,
                $id_document_ref,
                $id_document_ref_item,
                $table_name,
                $id_product_base,
                $n_quantity,
                $v_price_makloon,
                $v_price_manual,
                $v_dpp,
                $v_ppn,
                $n_diskon_1,
                $v_diskon_1,
                $v_total,
                $v_pembulatan = 0,
                $e_remark,
                $n_tax,
                $id_type_makloon,
                $id_om
            );

            /** insert document ref item dari pengesetan */
            if (!empty($temp_array) && count($temp_array) > 1) {
                $insert_detail_id = $this->db->insert_id();

                foreach ($temp_array as $id_document_ref_item) {
                    $this->mmaster->insert_detail_ref($id, $insert_detail_id, $id_document_ref_item, $id_om);
                }
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $i_faktur_supplier);
            $data = array(
                'sukses' => true,
                'kode'   => $i_faktur_supplier,
                'id'     => $id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment(4);
        $ipartner = $this->uri->segment(5);
        $dfrom = $this->uri->segment(6);
        $dto = $this->uri->segment(7);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'detail'     => $this->mmaster->data_detail($id)->result()
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
    }

    public function changestatus()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function index_ref()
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
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformref', $data);
    }

    public function list_referensi_data()
    {
        $d_from = $this->uri->segment(4);
        $d_from = date('Y-m-d', strtotime($d_from));

        $d_to = $this->uri->segment(5);
        $d_to = date('Y-m-d', strtotime($d_to));

        echo $this->mmaster->list_referensi_data($this->id_company, $d_from, $d_to);
    }

    public function proses()
    {
        $selected = [];
        $id_supplier = null;

        $items = $this->input->post('items');
        foreach ($items as $item) {
            if (@$item['chk'] != null and $item['chk'] == 'on') {
                $selected[] = [
                    'id_document_ref' => $item['id_document_ref'],
                    'table_name' => $item['table_name'],
                ];

                if ($id_supplier == null) {
                    $id_supplier = $item['id_supplier'];
                }
            }
        }

        // var_dump($this->input->post());
        $dfrom = $this->input->post('dfrom');
        $dto = $this->input->post('dto');
        $d_document_ref = $this->input->post('d_document_ref');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "FP-" . date('ym') . "-123456",
            'supplier' => $this->mmaster->get_supplier($id_supplier)->row(),
            'd_document_ref' => $d_document_ref ?? date('d-m-Y'),
            'data_ref' => $this->mmaster->get_data_ref($selected)->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function index_ref_transfer()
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
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($dfrom)),
            'dto'       => date('d-m-Y', strtotime($dto)),
        );

        $this->Logger->write('Membuka Menu Transfer ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformreftransfer', $data);
    }

    public function list_referensi_data_transfer()
    {
        $d_from = $this->uri->segment(4);
        $d_from = date('Y-m-d', strtotime($d_from));

        $d_to = $this->uri->segment(5);
        $d_to = date('Y-m-d', strtotime($d_to));

        echo $this->mmaster->list_referensi_data_transfer($this->id_company, $d_from, $d_to);
    }

    public function proses_transfer()
    {
        $selected = [];
        $id_supplier = null;

        $items = json_decode(decrypt_url($this->uri->segment(4)));
        $data_nota = json_decode(decrypt_url($this->uri->segment(5)));
        $dfrom = $this->uri->segment(6);
        $dto = $this->uri->segment(7);
        foreach ($items as $item) {
            $selected[] = [
                'id_document_ref' => $item->id_document_ref,
                'table_name' => $item->table_name,
            ];

            if ($id_supplier == null) {
                $id_supplier = $item->id_supplier;
            }
        }

        $i_nota = $data_nota->i_document;
        $d_nota = $data_nota->d_document;
        $i_pajak = $data_nota->i_pajak;
        $d_pajak = $data_nota->d_pajak;
        $d_receive = $data_nota->d_receive;

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'dfrom'         => $dfrom,
            'dto'           => $dto,
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "FP-" . date('ym') . "-123456",
            'supplier' => $this->mmaster->get_supplier($id_supplier)->row(),
            'i_nota' => $i_nota,
            'd_nota' => $d_nota ?? date('d-m-Y'),
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak ?? date('d-m-Y'),
            'd_receive' => $d_receive ?? date('d-m-Y'),
            'data_ref' => $this->mmaster->get_data_ref($selected)->result(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformaddtransfer', $data);
    }

    public function approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');
        $isupplier  = $this->uri->segment('5');
        $dfrom      = $this->uri->segment('6');
        $dto        = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'detail'     => $this->mmaster->data_detail($id)->result()
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function editpajak()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->uri->segment('4');
        $isupplier  = $this->uri->segment('5');
        $dfrom      = $this->uri->segment('6');
        $dto        = $this->uri->segment('7');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $dfrom,
            'dto'        => $dto,
            'bagian'     => $this->mmaster->bagian()->result(),
            'data'       => $this->mmaster->data_header($id)->row(),
            'detail'     => $this->mmaster->data_detail($id)->result()
        );

        $this->Logger->write('Membuka Menu Edit Pajak ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit_pajak', $data);
    }

    public function update_pajak()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $i_pajak = $this->input->post('i_pajak', TRUE);
        $d_pajak = $this->input->post('d_pajak', TRUE);
        $d_pajak = date('Y-m-d', strtotime($d_pajak));
        $i_faktur_supplier    = $this->input->post('i_faktur_supplier', TRUE);

        $this->db->trans_begin();
        $this->mmaster->update_pajak($id, $i_pajak, $d_pajak, $i_faktur_supplier);
        $this->Logger->write('Update Data Faktur Pajak ' . $this->global['title'] . ' Kode : ' . $i_document);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses'  => false,

            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
            );
        }
        $this->load->view('pesan', $data);
    }

    public function update_nilai_netto()
    {
        $query = $this->mmaster->get_all_data_header();
        foreach ($query->result() as $row) {

            $v_total_bruto = 0;
            $v_total_dpp = 0;
            $v_total_ppn = 0;

            $query_item = $this->mmaster->get_all_data_item($row->id);
            foreach ($query_item->result() as $item) {
                $v_total_bruto += $item->v_price_manual * $item->n_quantity;
                $v_total_dpp += ($item->v_price_manual * $item->n_quantity) - $item->v_diskon;
                $v_total_ppn += $item->v_ppn;
            }

            $v_total_netto = $v_total_dpp + $v_total_ppn;

            // update header
            $this->mmaster->update_header_netto($row->id, $v_total_bruto, $v_total_dpp, $v_total_ppn, $v_total_netto);
        }

        echo 'success';
    }

    public function get_list_harga_makloon_aktif()
    {
        $id_supplier = $this->input->get('id_supplier');
        $id_type_makloon = $this->input->get('id_type_makloon');
        $id_product_base = $this->input->get('id_product_base');
        $d_document = $this->input->get('d_document');
        $d_document = date('Y-m-d', strtotime($d_document));

        $filter = [];
        $data   = $this->mmaster->get_list_harga_makloon_aktif($id_supplier, $id_type_makloon, $id_product_base, $d_document);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->v_price,
                'text'  => $row->v_price,
                'userdata' => $row
            );
        }
        echo json_encode($filter);
    }

    public function import()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Import " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
        );

        $this->Logger->write('Membuka Menu Import ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformimport', $data);
    }

    public function download_template()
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
        foreach (range('B', 'T') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Generate Nota Pembelian (Makloon/Jasa) ')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format tanggal menggunakan YYYY-MM-DD contoh: 2026-01-31')
            ->setCellValue('A4', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500')
            ->setCellValue('A5', '* Untuk Upload Faktur Makloon Barang Jadi kolom warna/motif harus diisi.')
        ;
        $spreadsheet->getActiveSheet()->mergeCells("A1:T1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Nomor OM')
            ->setCellValue('C7', 'SJ Keluar')
            ->setCellValue('D7', 'Gudang SJ Keluar')
            ->setCellValue('E7', 'SJ Supplier')
            ->setCellValue('F7', 'Tgl SJ Supplier')
            ->setCellValue('G7', 'Nomor Faktur')
            ->setCellValue('H7', 'Kode Supplier')
            ->setCellValue('I7', 'PKP')
            ->setCellValue('J7', 'Nama Makloon')
            ->setCellValue('K7', 'Kode Barang')
            ->setCellValue('L7', 'Warna/Motif')
            ->setCellValue('M7', 'Size')
            ->setCellValue('N7', 'Satuan')
            ->setCellValue('O7', 'Quantity')
            ->setCellValue('P7', 'Harga Exclude')
            ->setCellValue('Q7', 'Diskon')
            ->setCellValue('R7', 'Total')
            ->setCellValue('S7', 'Dpp')
            ->setCellValue('T7', 'PPN');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:N2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("O8:T2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '1')
            ->setCellValue('B8', 'OM-2510-PGN-0035')
            ->setCellValue('C8', 'SJ-WKM-PGN-2510-000035')
            ->setCellValue('D8', '')
            ->setCellValue('E8', '2025-10-22')
            ->setCellValue('F8', 'SJ-2510-015257')
            ->setCellValue('G8', 'FP-2510-0015254')
            ->setCellValue('H8', 'MJ07')
            ->setCellValue('I8', 'TRUE')
            ->setCellValue('J8', 'JAHIT')
            ->setCellValue('K8', 'WJT391000')
            ->setCellValue('L8', 'ABU-ABU')
            ->setCellValue('M8', 'ALL SIZE')
            ->setCellValue('N8', 'PCS')
            ->setCellValue('O8', '68')
            ->setCellValue('P8', '1610')
            ->setCellValue('Q8', '0')
            ->setCellValue('R8', '121523')
            ->setCellValue('S8', '109480')
            ->setCellValue('T8', '12043');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A9', '2')
            ->setCellValue('B9', 'OM-2510-PGN-0035')
            ->setCellValue('C9', 'SJ-WKM-PGN-2510-000035')
            ->setCellValue('D9', '')
            ->setCellValue('E9', '2025-10-23')
            ->setCellValue('F9', 'SJ-2510-015316')
            ->setCellValue('G9', 'FP-2510-0015313')
            ->setCellValue('H9', 'MJ07')
            ->setCellValue('I9', 'TRUE')
            ->setCellValue('J9', 'JAHIT')
            ->setCellValue('K9', 'WJT391000')
            ->setCellValue('L9', 'ABU-ABU')
            ->setCellValue('M9', 'ALL SIZE')
            ->setCellValue('N9', 'PCS')
            ->setCellValue('O9', '166')
            ->setCellValue('P9', '1610')
            ->setCellValue('Q9', '0')
            ->setCellValue('R9', '296659')
            ->setCellValue('S9', '267260')
            ->setCellValue('T9', '29399');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:T7');

        /** sheet supplier sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Supplier");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Supplier")
            ->setCellValue("D1", "PKP");

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_supplier();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_supplier)
                    ->setCellValue("C" . $kolom, $row->e_supplier_name)
                    ->setCellValue("D" . $kolom, (@$row->f_pkp) == 't' ? 'TRUE' : 'FALSE');

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet supplier */

        /** sheet material sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Product");

        $sheet
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Barang")
            ->setCellValue("D1", "Warna/Motif")
            ->setCellValue("E1", "Size")
            ->setCellValue("F1", "Satuan");

        foreach (range('A', 'F') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_product();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_product_base)
                    ->setCellValue("C" . $kolom, $row->e_product_basename)
                    ->setCellValue("D" . $kolom, $row->e_color_name)
                    ->setCellValue("E" . $kolom, $row->e_size_name)
                    ->setCellValue("F" . $kolom, $row->e_satuan_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet supplier */

        /** sheet bagian sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Gudang");

        $sheet
            ->setActiveSheetIndex(3)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode")
            ->setCellValue("C1", "Nama Gudang")
            ->setCellValue("D1", "Tipe")
            ->setCellValue("E1", "Lokasi");

        foreach (range('A', 'E') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_bagian_produksi();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(3)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->i_bagian)
                    ->setCellValue("C" . $kolom, $row->e_bagian_name)
                    ->setCellValue("D" . $kolom, $row->e_type_name)
                    ->setCellValue("E" . $kolom, $row->e_lokasi_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet bagian */

        /** sheet makloon sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Makloon");

        $sheet
            ->setActiveSheetIndex(4)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Nama Makloon")
            ->setCellValue("C1", "Nama Jasa")
            ->setCellValue("D1", "ID Tipe Makloon");;

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_makloon();
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(4)
                    ->setCellValue("A" . $kolom, $kolom - 1)
                    ->setCellValue("B" . $kolom, $row->e_type_makloon_name)
                    ->setCellValue("C" . $kolom, $row->e_nama_jasa)
                    ->setCellValue("D" . $kolom, $row->id_type_makloon);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet makloon sebagai referensi */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_upload_nota_pembelian_makloon_barang_jadi.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        ob_start();
        $writer->save('php://output');
    }


    public function upload_template()
    {
        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $config = array(
            'upload_path'   => "./import/notapembelian/",
            'allowed_types' => "xlsx",
            'file_name'     => "UPLOAD_NOTA_PEMBELIAN.xlsx",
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
        $spreadsheet   = IOFactory::load($inputFileName);
        $sheet         = $spreadsheet->getSheet(0);
        $hrow          = $sheet->getHighestDataRow('A');

        /** load data pndukukng */
        if ($this->data_supplier == null || $this->data_product == null || $this->data_bagian_produksi == null) {
            $this->init();
        }

        $data_valid = [];
        $data_invalid = [];
        for ($n = 8; $n <= $hrow; $n++) {

            $n_quantity = $spreadsheet->getActiveSheet()->getCell('O' . $n)->getFormattedValue();
            $n_quantity = (float) str_replace(",", "", $n_quantity);
            $v_price_exclude = $spreadsheet->getActiveSheet()->getCell('P' . $n)->getFormattedValue();
            $v_price_exclude = (float) str_replace(",", "", $v_price_exclude);
            $v_discount = $spreadsheet->getActiveSheet()->getCell('Q' . $n)->getFormattedValue();
            $v_discount = (float) str_replace(",", "", $v_discount);
            $v_total = $spreadsheet->getActiveSheet()->getCell('R' . $n)->getFormattedValue();
            $v_total = (float) str_replace(",", "", $v_total);
            $v_dpp = $spreadsheet->getActiveSheet()->getCell('S' . $n)->getFormattedValue();
            $v_dpp = (float) str_replace(",", "", $v_dpp);
            $v_ppn = $spreadsheet->getActiveSheet()->getCell('T' . $n)->getFormattedValue();
            $v_ppn = (float) str_replace(",", "", $v_ppn);

            $_data = [
                'i_document_om' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue()),
                'i_document_sj_keluar' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue()),
                'i_bagian_produksi' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getValue()),
                'i_sj_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue()),
                'd_sj_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getValue()),
                'i_faktur_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getValue()),
                'i_supplier' => strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getValue()),
                'f_pkp' => strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getValue()),
                'e_type_makloon_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getValue()),
                'i_product_base' => strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getValue()),
                'e_color_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('L' . $n)->getValue()),
                'e_size_name' => strtoupper($spreadsheet->getActiveSheet()->getCell('M' . $n)->getValue()),
                'i_satuan_code' => $spreadsheet->getActiveSheet()->getCell('N' . $n)->getFormattedValue(),
                'n_quantity' => $n_quantity,
                'v_price_exclude' => $v_price_exclude,
                'v_discount' => $v_discount,
                'v_total' => $v_total,
                'v_dpp' => $v_dpp,
                'v_ppn' => $v_ppn,
            ];

            if (@$_data['i_supplier'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek supplier */
            if ($_data['i_supplier'] == null || !isset($this->data_supplier[$_data['i_supplier']])) {
                $_data['errors'] = 'i_supplier';
                $is_item_valid = false;
            }

            /** cek product_base */
            $unique = $_data['i_product_base'] . $_data['e_color_name'] . $_data['e_size_name'];
            if ($_data['i_product_base'] == null || !isset($this->data_product[$unique])) {
                $_data['errors'] = 'i_product_base';
                $is_item_valid = false;
            }

            /** cek bagian gudang */
            if ($_data['i_bagian_produksi'] == null || !isset($this->data_bagian_produksi[$_data['i_bagian_produksi']])) {
                $_data['errors'] = 'i_bagian_produksi';
                $is_item_valid = false;
            }

            if ($is_item_valid) {
                $_data['e_supplier_name'] = $this->data_supplier[$_data['i_supplier']]['e_supplier_name'];
                $_data['i_type_pajak'] = $this->data_supplier[$_data['i_supplier']]['i_type_pajak'];
                $_data['n_supplier_toplength'] = $this->data_supplier[$_data['i_supplier']]['n_supplier_toplength'];
                $_data['i_bagian_ap'] = $this->default_i_bagian_ap ?? $_data['i_bagian_produksi'];
                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /** check for duplicate items */
        $data_valid_new = [];
        if (!empty($data_valid)) {
            $query = $this->mmaster->data_duplicate_check($data_valid);
            if ($query->num_rows() >= 1) {
                foreach ($query->result() as $row) {
                    // echo'<pre>'; var_dump($row); echo'</pre>'; die();
                    /** revert object from json_string*/
                    $_data = (array) json_decode($row->string_json);
                    if ((int) $row->id > 0) {
                        $_data['errors'] = 'row';
                        $data_invalid[] = $_data;
                    } else {
                        $data_valid_new[] = $_data;
                    }
                }
            }
        }

        if (!empty($data_valid_new)) {
            $response['status'] = 'success';
            $response['message'] = "Load Data successfully!";
            $response['data'] = [
                'data_valid' => $data_valid_new,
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

    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $items = $this->input->post('items');
        // foreach ($items as $n => $item) {
        //     $_data = [
        //         'i_document_om' => $item['i_document_om'],
        //         'i_document_sj_keluar' => $item['i_document_sj_keluar'],
        //         'i_bagian_produksi' => $item['i_bagian_produksi'],
        //         'i_sj_supplier' => $item['i_sj_supplier'],
        //         'd_sj_supplier' => $item['d_sj_supplier'],
        //         'i_faktur_supplier' => $item['i_faktur_supplier'],
        //         'i_supplier' => $item['i_supplier'],
        //         'f_pkp' => $item['f_pkp'],
        //         'e_type_makloon_name' => $item['e_type_makloon_name'],
        //         'i_product_base' => $item['i_product_base'],
        //         'e_color_name' => $item['e_color_name'],
        //         'e_size_name' => $item['e_size_name'],
        //         'i_satuan_code' => $item['i_satuan_code'],
        //         'n_quantity' => $item['n_quantity'],
        //         'v_price_exclude' => $item['v_price_exclude'],
        //         'v_discount' => $item['v_discount'],
        //         'v_total' => $item['v_total'],
        //         'v_dpp' => $item['v_dpp'],
        //         'v_ppn' => $item['v_ppn'],
        //     ];
        //     /** tambahan param */
        //     $_data['i_bagian_ap'] = $this->default_i_bagian_ap;
        //     $_data['product'] = $item['i_product_base']. $item['e_color_name']. $item['e_size_name'];
        //     $data_valid[] = $_data;
        // }


        if (!empty($items)) {
            $this->db->trans_begin();
            $this->mmaster->simpan_upload($items);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Faktur Makloon Barang Jadi, Company:' . $this->id_company);

                $this->mmaster->update_upload_header();
                $response['status'] = 'success';
                $response['message'] = "Data uploaded successfully!";
            }
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */
