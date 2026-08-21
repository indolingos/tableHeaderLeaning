<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2040127';

    protected $u_i_pola_pembayaran = 'i_pola_pembayaran';
    protected $u_e_pola_pembayaran_name = 'e_pola_pembayaran_name';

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

        $i_pola_pembayaran = $this->input->post('i_pola_pembayaran', TRUE);
        $i_pola_pembayaran = trim($i_pola_pembayaran);
        $e_pola_pembayaran_name = $this->input->post('e_pola_pembayaran_name', TRUE);
        $e_pola_pembayaran_name = trim($e_pola_pembayaran_name);

        /* cek data exists */
        $is_exists = $this->is_data_exists($this->u_i_pola_pembayaran, $i_pola_pembayaran);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'message' => 'Kode Pembayaran Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }

        $is_exists = $this->is_data_exists($this->u_e_pola_pembayaran_name, $e_pola_pembayaran_name);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'message' => 'Nama Pembayaran Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }
        
        $this->db->trans_begin();
        $this->mmaster->insert($i_pola_pembayaran, $e_pola_pembayaran_name);        
        
        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$i_pola_pembayaran);
            $data = array(
                'sukses'  => true,
                'kode'    => $i_pola_pembayaran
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
        $i_pola_pembayaran = $this->input->post('i_pola_pembayaran', TRUE);
        $i_pola_pembayaran = trim($i_pola_pembayaran);
        $e_pola_pembayaran_name = $this->input->post('e_pola_pembayaran_name', TRUE);
        $e_pola_pembayaran_name = trim($e_pola_pembayaran_name);

        /* cek data exists */
        $is_exists = $this->is_data_exists($this->u_i_pola_pembayaran, $i_pola_pembayaran, $id);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'message' => 'Kode Pembayaran Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }

        $is_exists = $this->is_data_exists($this->u_e_pola_pembayaran_name, $e_pola_pembayaran_name, $id);
        if ($is_exists) {
            $data = array(
                'sukses' => false,
                'message' => 'Nama Pembayaran Sudah Ada!'
            );
            return $this->load->view('pesan', $data);
        }

        $this->db->trans_begin();
        $this->mmaster->update($id, $i_pola_pembayaran, $e_pola_pembayaran_name);
        
        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$i_pola_pembayaran);
            $data = array(
                'sukses' => true,
                'kode'   => $i_pola_pembayaran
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