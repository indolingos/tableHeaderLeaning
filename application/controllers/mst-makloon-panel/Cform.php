<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010703';

    public function __construct(){
        
        parent::__construct();
        cek_session();
        $this->load->library('fungsi');
        $this->load->library('pagination');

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

        $this->load->model($this->global['folder'].'/mmaster');
    }    

    public function index($offset=NULL){

        $d_berlaku = $this->input->post('d_berlaku');
        if ($d_berlaku == null || $d_berlaku == '') {
            if ($this->uri->segment(4) != null) {
                $d_berlaku = date('d-m-Y', strtotime($this->uri->segment(4)));
            } else {
                $d_berlaku = date('01-m-Y');
            }
        }

        $id_supplier = $this->input->post('id_supplier');
        if ($id_supplier == null || $id_supplier == '' || $id_supplier == 'ALL') {
            $id_supplier = 'ALL';
        }

        $id_company  = $this->session->userdata('id_company');

        $supplier = null;
        if ($id_supplier != null and $id_supplier != 'ALL') {
            $query = $this->mmaster->get_supplier($id_supplier);
            $supplier = $query->row();
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => date('d-m-Y', strtotime($d_berlaku)),
            'id_supplier' => $id_supplier,
            'd_berlaku' => $d_berlaku,
            'supplier' => $supplier
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    public function data(){
        $d_berlaku = $this->uri->segment(4);
        $id_supplier= $this->uri->segment(5);
		echo $this->mmaster->data($d_berlaku, $id_supplier, $this->i_menu, $this->global['folder']);
    }

    public function status(){
        $data = check_role($this->i_menu, 3);

        $id = $this->input->post('id', TRUE);

        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if(($this->db->trans_status()=== False)){
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status '.$this->global['title'].' Id : '.$id);
                echo json_encode($data);
            }
        }
    }

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $no = 0;
        $no = (int)$no + 1;
        $num = sprintf("%04d", $no);
        $str = "SC-".date("ym")."-".$num;

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'format'     => $str,
            'bagian'     => $this->mmaster->bagian()->result(),
            'periode'    => $this->mmaster->getperiode()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function supplier(){
        $filter     = [];
        $q       = strtoupper($this->input->get('q'));
        $idcompany  = $this->session->userdata('id_company');

        $data = $this->mmaster->get_list_supplier($idcompany, $q);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->id,
                'text' => "$key->i_supplier - $key->e_supplier_name",
                'ppn'  => $key->i_type_pajak
            );
        }          
        echo json_encode($filter);
    }

    public function proses(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $isupplier     = $this->input->post('isupplier',true);
        $ikodekelompok = $this->input->post('ikodekelompok',true);
        $ikodejenis    = $this->input->post('ikodejenis',true);
        $imaterial     = $this->input->post('imaterial',true);
        $idcompany     = $this->session->userdata('id_company');
        
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'isupplier'     => $isupplier,
            'ikodekelompok' => $ikodekelompok,
            'ikodejenis'    => $ikodejenis,
            'imaterial'     => $imaterial,
            'datasup'       => $this->mmaster->getnamasupplier($isupplier, $idcompany)->row(),
            'proses'        => $this->mmaster->getinput($ikodekelompok, $ikodejenis, $isupplier, $imaterial, $idcompany),
            'satuan'        => $this->mmaster->getsatuan($idcompany),
        );
        
        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vforminput', $data);  
    }    

    public function simpan(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $id_supplier = $this->input->post('id_supplier');
        $id_type_makloon = $this->input->post('id_type_makloon');
        // $e_remark = $this->input->post('e_remark');

        /**@params Array $items */
        $items = $this->input->post('item');

        /** info */
        $supplier = $this->mmaster->get_supplier($id_supplier)->row();

        $this->db->trans_begin();

        $insert_ids=[];
        foreach ($items as $item) {
            $id_panel_item = $item['id_panel_item'];
            $v_price = $item['v_price'];
            $v_price = str_replace(",", "", $v_price);
            $d_berlaku = date('Y-m-d', strtotime($item['d_berlaku']));
            $i_product_supplier = strtoupper($item['i_product_supplier']);
            $this->mmaster->insert($id_supplier, $id_panel_item, $d_berlaku, $n_qty=0, $v_price, $e_remark='', $i_status=null, $id_type_makloon, $i_product_supplier);
            $insert_ids[] = $this->db->insert_id();
        }

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }else{
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode' => "$supplier->i_supplier - $supplier->e_supplier_name",
                'id' => implode(",", $insert_ids)
            );
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode Supplier : '.$supplier->i_supplier);
        } 
        
        $this->load->view('pesan2', $data);     
    }

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);
        $idcompany = $this->session->userdata('id_company');
        
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }
    

    public function update(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $id = $this->input->post('id', TRUE);
        $d_berlaku = $this->input->post('d_berlaku', TRUE);
        $d_berlaku = date('Y-m-d', strtotime($d_berlaku));

        $v_price = $this->input->post('v_price', TRUE);
        $v_price = str_replace(",", "", $v_price);

        $i_material = $this->input->post('i_material');
        $id_company = $this->session->userdata('id_company');

        $i_product_supplier = $this->input->post('i_product_supplier');

        $this->db->trans_begin();

        $this->mmaster->update_item($id, $d_berlaku, $v_price, $i_product_supplier);

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }else{
            $this->db->trans_commit();
            $data = array(
                'sukses' => true,
                'kode' => $i_material,
            );
            $this->Logger->write('Simpan Data '.$this->global['title'].' id material makloon item : '.$id);
        } 

        $this->load->view('pesan', $data);  
    }

    public function view(){

        $id = $this->uri->segment(4);
        $idcompany = $this->session->userdata('id_company');
        
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function approval(){

        $id = $this->uri->segment(4);
        $idcompany  = $this->session->userdata('id_company');
        
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'id' => $id,
            'data' => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }

    public function changestatus() {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $id);
            echo json_encode(true);
        }
    }

    public function change_status_item_by_header() {
        $id = $this->input->post('id', true);
        $i_status = $this->input->post('i_status', true);

        $this->db->trans_begin();

        $this->mmaster->change_status_item_by_header($id, $i_status);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $i_status . ' Id : ' . $this->input->post('id', true));
            echo json_encode(true);
        }
    }

    public function get_list_panel_item()
    {
        $filter = [];

        $q = $this->input->get('q');
        $id_company  = $this->session->userdata('id_company');

        $query = $this->mmaster->get_list_panel_item($id_company, $q);

        foreach($query->result() as $row){
                $filter[] = array(
                'id'   => $row->id,  
                'text' => "$row->i_product_wip - $row->e_color_name - $row->i_size - $row->bagian ($row->e_material_name)",
                'userdata' => $row
            );
        }       
           
        echo json_encode($filter);
    }

    public function get_list_supplier(){
        $filter = [];
        $q         = strtoupper($this->input->get('q'));
        $id_company    = $this->session->userdata('id_company');

        $data = $this->mmaster->get_list_supplier($id_company, $q);
        $filter[] = array(
            'id'   => 'ALL',  
            'text' => 'All Supplier',
        );
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->id,  
                'text' => "$key->i_supplier - $key->e_supplier_name",
            );
        }          
        echo json_encode($filter);
    }

    public function get_makloon_type(){
        $filter     = [];
        $id_supplier = strtoupper($this->input->get('id_supplier'));

        if ($id_supplier != null) {

            $data = $this->mmaster->get_makloon_type($id_supplier);
            foreach($data->result() as  $key){
                    $filter[] = array(
                    'id'   => $key->id,
                    'text' => "$key->e_type_makloon_name",
                    'userdata'  => $key
                );
            }          
        }

        echo json_encode($filter);
    }

    public function changestatusarray() {
        $id = explode(',',$this->input->post('id', true));
        $istatus = $this->input->post('istatus', true);
        $estatus = $this->mmaster->estatus($istatus);
        $this->db->trans_begin();
        foreach($id as $i) {
            $this->mmaster->changestatus($i, $istatus);
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $estatus . ' Id : ' . $this->input->post('id', true));
            echo json_encode(true);
        }
    }

    public function check_multi_approval()
    {
        $data = check_role($this->i_menu, 7);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Approval Dokumen " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
        );

        $this->Logger->write('Membuka Form Approval ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist_approve', $data);
    }

    public function data_list_approval()
    {
        echo $this->mmaster->data_list_approval($this->global['folder']);
    }

}

/* End of file Cform.php */
