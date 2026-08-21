<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2040128';

    protected $u_i_customer_status = 'i_customer_status';
    protected $u_e_customer_status_name = 'e_customer_status_name';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];


        $this->id_company = $this->session->userdata('id_company');

        $this->load->model($this->global['folder'].'/mmaster');
    }

    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu,$this->global['folder']);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id=='') {
            $id = $this->uri->segment(4);
        }
        if ($id!='') {
            $this->db->trans_begin();
            $data = $this->mmaster->toggle_status($id);
            if(($this->db->trans_status()=== False)){
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status '.$this->global['title'].' Id : '.$id);
                echo json_encode($data);
            }
        }
    }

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
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $i_customer_status = $this->input->post('i_customer_status', TRUE);
        $i_customer_status = trim($i_customer_status);
        $e_customer_status_name = $this->input->post('e_customer_status_name', TRUE);
        $e_customer_status_name = trim($e_customer_status_name);

        /* cek data exists */
        $is_exists = $this->is_data_exists($this->u_i_customer_status, $i_customer_status);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'kode' => 'Kode Status Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }

        $is_exists = $this->is_data_exists($this->u_e_customer_status_name, $e_customer_status_name);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'kode' => 'Nama Status Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }
        
        $this->db->trans_begin();
        $this->mmaster->insert($i_customer_status, $e_customer_status_name);        
        
        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$i_customer_status);
            $data = array(
                'sukses'  => true,
                'kode'    => $i_customer_status
            );
        }
                
        $this->load->view('pesan', $data);  
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id     = $this->uri->segment(4);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data' => $this->mmaster->get_header($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $i_customer_status = $this->input->post('i_customer_status', TRUE);
        $i_customer_status = trim($i_customer_status);
        $e_customer_status_name = $this->input->post('e_customer_status_name', TRUE);
        $e_customer_status_name = trim($e_customer_status_name);

        /* cek data exists */
        $is_exists = $this->is_data_exists($this->u_i_customer_status, $i_customer_status, $id);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'kode' => 'Kode Status Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }

        $is_exists = $this->is_data_exists($this->u_e_customer_status_name, $e_customer_status_name, $id);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'kode' => 'Nama Status Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }

        $this->db->trans_begin();
        $this->mmaster->update($id, $i_customer_status, $e_customer_status_name);
        
        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$i_customer_status);
            $data = array(
                'sukses' => true,
                'kode'   => $i_customer_status
            );
        }

        $this->load->view('pesan', $data);  
    }

    public function view()
    {
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data' => $this->mmaster->get_header($id)->row(),
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    private function is_data_exists($column_name, $value, $except_id=null)
    {   
        return $this->mmaster->is_data_exists($column_name, $value, $except_id);
        
    }

}

/* End of file Cform.php */