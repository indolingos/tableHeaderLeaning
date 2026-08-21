<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '2040124';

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
    }

    public function index(){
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

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    public function data(){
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

    public function tambah(){
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "FP-".date('ym')."-123456",
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function getpartner()
    {
        $filter = [];
        $data   = $this->mmaster->getpartner(strtoupper($this->input->get('q')),$this->i_menu);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id_supplier.'|'.$row->i_supplier.'|'.$row->i_type_pajak.'|'.$row->f_pkp.'|'.$row->n_supplier_toplength.'|'.$row->n_diskon,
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
        $data   = $this->mmaster->getreferensi(strtoupper($this->input->get('q')),$idpartner,$this->i_menu);
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => $row->i_document,
            );
        }
        echo json_encode($filter);
    }

    public function getdetailref(){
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
            'jmlitem'=> $jml->num_rows(),
            'detail' => $this->mmaster->getdetailref($id, $idpartner, $this->i_menu)->result_array()
        );
        echo json_encode($query);  
    }

    public function cekkode()
    {
        $data = $this->mmaster->cekkode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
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

    public function simpan() {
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

        $items = $this->input->post('items');
     
        $this->db->trans_begin();

        $this->mmaster->insert_header(
            $i_bagian, $i_document, $d_document, $id_supplier, $i_pajak, $d_pajak, $i_faktur_supplier, $d_faktur_supplier, $d_terima_faktur, $d_jatuh_tempo, $e_remark,
            $v_total_dpp, $v_total_ppn, $v_total_bruto, $v_total_diskon, $v_total_netto, $this->id_company
        );
        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            $id_document_ref = $item['id_document_ref'];
            // $id_document_ref_item = $item['id_document_ref_item'];
            $id_panel_item = $item['id_panel_item'];
            $id_type_makloon = $item['id_type_makloon'];
            $n_quantity = $item['n_quantity'];
            $n_quantity = str_replace(',', '', $n_quantity);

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
            
            $n_tax = $item['n_tax'];

            $e_remark = $item['e_remark'];
            $table_name = $item['table_name'];

            $this->mmaster->insert_detail(
                $insert_id, $id_document_ref, $id_document_ref_item=null,
                $id_panel_item, $n_quantity, $v_price, $v_price_manual,
                $v_dpp, $v_ppn, $n_diskon=0, $v_diskon=0, $v_total, $v_pembulatan=0, $e_remark, $n_tax, $id_type_makloon, $table_name
            );
        }


        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function send(){
        header("Content-Type: application/json", true);
        $kode = $this->input->post('kode');
        $this->mmaster->send($kode);
    }

    public function getdetailsjedit(){
        header("Content-Type: application/json", true);
        $sj  = $this->input->post('sj', FALSE);
        $partner  = $this->input->post('partner', FALSE);
        $nota  = $this->input->post('nota', FALSE);
        $query  = array(
            'head' => $this->mmaster->gethead($sj, $partner)->row(),
            'detail' => $this->mmaster->getdetailedit($sj, $partner,$nota)->result_array()
        );
        //var_dump($query);
        echo json_encode($query);  
    }

    public function edit() {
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
            'title'      => "View " . $this->global['title'],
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

    public function update() {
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

        $items = $this->input->post('items');
     
        $this->db->trans_begin();

        $this->mmaster->update_header(
            $id, $i_bagian, $i_document, $d_document, $id_supplier, $i_pajak, $d_pajak, $i_faktur_supplier, $d_faktur_supplier, $d_terima_faktur, $d_jatuh_tempo, $e_remark,
            $v_total_dpp, $v_total_ppn, $v_total_bruto, $v_total_diskon, $v_total_netto, $this->id_company
        );

        $this->mmaster->delete_detail($id);

        foreach ($items as $item) {
            $id_document_ref = $item['id_document_ref'];
            // $id_document_ref_item = $item['id_document_ref_item'];
            $id_panel_item = $item['id_panel_item'];
            $id_type_makloon = $item['id_type_makloon'];
            $n_quantity = $item['n_quantity'];
            $n_quantity = str_replace(',', '', $n_quantity);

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
            
            $n_tax = $item['n_tax'];

            $e_remark = $item['e_remark'];
            $table_name = $item['table_name'];

            $this->mmaster->insert_detail(
                $id, $id_document_ref, $id_document_ref_item=null,
                $id_panel_item, $n_quantity, $v_price_makloon, $v_price_manual,
                $v_dpp, $v_ppn, $n_diskon=0, $v_diskon=0, $v_total, $v_pembulatan=0, $e_remark, $n_tax, $id_type_makloon, $table_name
            );
        }
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_document);
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function view() {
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

    public function changestatus(){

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
            echo json_encode (false);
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
                    'id_type_makloon' => $item['id_type_makloon']
                ];

                if ($id_supplier == null) {
                    $id_supplier= $item['id_supplier'];
                }
            }
        }

        $d_document_ref = $this->input->post('d_document_ref');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "FP-".date('ym')."-123456",
            'supplier' => $this->mmaster->get_supplier($id_supplier)->row(),
            'data_ref' => $this->mmaster->get_data_ref($selected)->result(),
            'd_document_ref' => $d_document_ref ?? date('d-m-Y')
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);        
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

}
/* End of file Cform.php */
