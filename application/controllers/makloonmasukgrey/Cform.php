<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2093304';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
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
        $this->load->model($this->global['folder'].'/mmaster');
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

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => $dfrom,
            'dto'       => $dto,
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    /*----------  DAFTAR SJ MAKLOON  ----------*/
    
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
        echo $this->mmaster->data($this->i_menu,$this->global['folder'],$dfrom,$dto);
    }

    /*----------  MASUK FORM TAMBAH DATA  ----------*/    
    
    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'dfrom'         => $this->uri->segment(4),
            'dto'           => $this->uri->segment(5),
            'bagian'        => $this->mmaster->bagian()->result(),
            'number'        => "SJ-".date('ym')."-000001",
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function cekkode(){
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    /*----------  GET NO DOK  ----------*/    

    public function number()
    {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    /*----------  CARI SUPPLIER  ----------*/

    public function partner()
    {
        $filter = [];
        $cari = str_replace("'","",$this->input->get('q'));
        $data = $this->mmaster->partner($cari, $this->id_company);
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_supplier_name
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

     public function refeksternal(){
        $filter = [];
        $cari = str_replace("'","",$this->input->get('q'));

        $query = $this->mmaster->referensieks($cari, $this->input->get('id_supplier'), $this->id_company);
        
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                $filter[] = array(
                    'id'   => $key->id,  
                    'text' => $key->i_document. ' | '. $key->d_document,
                    'userdata' => $key
                );
            }   
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function getdetailrefeks(){
        header("Content-Type: application/json", true);
        $id     = $this->input->post('id');

        $query  = array(
            'detail' => $this->mmaster->getdetailrefeks($id)->result_array()
        );
        echo json_encode($query);  
    }

    /*----------  SIMPAN DATA  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
       
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        $d_document = date('Y-m-d', strtotime($d_document));
        $i_document_supplier = $this->input->post('i_document_supplier', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
       
        $items = $this->input->post('items', TRUE);
        
        $this->db->trans_begin();
        $this->mmaster->insert_header($this->id_company, $i_document, $d_document, $i_bagian, $id_supplier,$i_document_supplier, $e_remark);
        $insert_id = $this->db->insert_id();

        foreach ($items as $item) {
            
            $id_document_ref = $item['id_document_ref'];
            $id_material_in = $item['id_material_in'];
            $n_quantity = $item['n_quantity'];
            $n_quantity = str_replace(",",".",$n_quantity);

            $n_quantity_roll = $item['n_quantity_roll'];
            $n_quantity_roll = str_replace(",",".",$n_quantity_roll);

            $e_remark = $item['e_remark'];
            
            $this->mmaster->insert_detail($insert_id, $id_document_ref, $id_material_in, $n_quantity, $e_remark, $n_quantity_roll);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $insert_id
            );
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $insert_id);
        }

        $this->load->view('pesan2', $data);
    }

     /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus()
    {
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
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode (true);
        }
    }    

    public function edit() {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $detail = $this->mmaster->data_edit_detail($this->uri->segment(4))->result();
        $id_document_refs = [];
        foreach ($detail as $row) {            
            $id_document_refs[] = [
                'id' => $row->id_document_ref,
                'i_document_ref' => $row->i_document_ref,
                'd_document_ref' => $row->d_document_ref
            ];
        }

        // Merge the array by removing duplicates based on all key values
        $id_document_refs = array_map("unserialize", array_unique(array_map("serialize", $id_document_refs)));        

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->data_edit($this->uri->segment(4))->row(),
            'detail' => $detail,
            'id_document_refs' => $id_document_refs
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update(){
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        
        $i_bagian = $this->input->post('i_bagian', TRUE);
        $i_document = $this->input->post('i_document', TRUE);
        $d_document = $this->input->post('d_document', TRUE);
        $d_document = date('Y-m-d', strtotime($d_document));
        $i_document_supplier = $this->input->post('i_document_supplier', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);
        $e_remark = $this->input->post('e_remark', TRUE);
       
        $items = $this->input->post('items', TRUE);
        
        $this->db->trans_begin();
        $this->mmaster->update_header($id, $this->id_company, $i_document, $d_document, $i_bagian, $id_supplier,$i_document_supplier, $e_remark);
        $this->mmaster->delete_detail($id);

        foreach ($items as $item) {            
            $id_document_ref = $item['id_document_ref'];
            $id_material_in = $item['id_material_in'];
            $n_quantity = $item['n_quantity'];
            $n_quantity = str_replace(",",".",$n_quantity);
            
            $e_remark = $item['e_remark'];

            $n_quantity_roll = $item['n_quantity_roll'];
            $n_quantity_roll = str_replace(",",".",$n_quantity_roll);
            
            $this->mmaster->insert_detail($id, $id_document_ref, $id_material_in, $n_quantity, $e_remark, $n_quantity_roll);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        } else {
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode'   => $i_document,
                'id'     => $id
            );
            $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
        }

        $this->load->view('pesan2', $data);
    }


    public function approval() {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $detail = $this->mmaster->data_edit_detail($this->uri->segment(4))->result();
        $id_document_refs = [];
        foreach ($detail as $row) {            
            $id_document_refs[] = [
                'id' => $row->id_document_ref,
                'i_document_ref' => $row->i_document_ref,
                'd_document_ref' => $row->d_document_ref
            ];
        }

        // Merge the array by removing duplicates based on all key values
        $id_document_refs = array_map("unserialize", array_unique(array_map("serialize", $id_document_refs)));        

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->data_edit($this->uri->segment(4))->row(),
            'detail' => $detail,
            'id_document_refs' => $id_document_refs,
            'number' => "SJ-".date('ym')."-000001",
        );

        $this->Logger->write('Membuka Menu Approve ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformapprove', $data);
    }

    public function approve(){
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id         = $this->input->post('id', TRUE);
        $ibagian    = $this->input->post('ibagian', TRUE);
        $idocument  = $this->input->post('idocument', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        if ($idocument!='' && $jml>0) {
            $this->db->trans_begin();
            $this->mmaster->changestatus($id, '6');
            for ($i =1; $i <= $jml; $i++) {
                $id_document_reff   = $this->input->post('id_document' . $i, TRUE);
                $id_product         = $this->input->post('id_product' . $i, TRUE);
                $nquantity          = str_replace(",",".",$this->input->post('nquantity' . $i, TRUE));
                $eremark            = $this->input->post('eremark' . $i, TRUE);

                $this->mmaster->updatekeluar($id_document_reff, $id_product, $nquantity);
                              
            }
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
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
        }else{
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan2', $data);
    }

    public function view() {
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $detail = $this->mmaster->data_edit_detail($this->uri->segment(4))->result();
        $id_document_refs = [];
        foreach ($detail as $row) {            
            $id_document_refs[] = [
                'id' => $row->id_document_ref,
                'i_document_ref' => $row->i_document_ref,
                'd_document_ref' => $row->d_document_ref
            ];
        }

        // Merge the array by removing duplicates based on all key values
        $id_document_refs = array_map("unserialize", array_unique(array_map("serialize", $id_document_refs)));        

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id' => $this->uri->segment(4),
            'dfrom' => $this->uri->segment(5),
            'dto' => $this->uri->segment(6),
            'bagian' => $this->mmaster->bagian()->result(),
            'data' => $this->mmaster->data_edit($this->uri->segment(4))->row(),
            'detail' => $detail,
            'id_document_refs' => $id_document_refs,
            'number' => "SJ-".date('ym')."-000001",
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformview', $data);
    }
}
/* End of file Cform.php */