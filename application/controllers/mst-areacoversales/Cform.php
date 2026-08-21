<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010814';
   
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

    function data(){
		echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }
    
    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'         => $this->global['folder'],
            'title'          => "Tambah ".$this->global['title'],
            'title_list'     => 'List '.$this->global['title'],     
            'areacover'     => $this->mmaster->get_area_cover()->result(),          
            'salesman'     => $this->mmaster->get_salesman()->result(),          
        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $idareacover      = $this->input->post('idareacover', TRUE);
        $idsales      = $this->input->post('idsales', TRUE);  
        $dstart      = formatYmd($this->input->post('dstart', TRUE));  
        $dfinish      = formatYmd($this->input->post('dfinish', TRUE));

        $query = $this->db->query("SELECT max(id)+1 AS id FROM tr_salesman_area_cover", TRUE);
        if ($query->num_rows() > 0) {
            $id = $query->row()->id;
            if ($id == null) {
                $id = 1;
            } else {
                $id = $id;
            }
        } else {
            $id = 1;
        }
        
        $this->db->trans_begin();
        $this->mmaster->insert($id, $idareacover, $idsales, $dstart, $dfinish);
        if(($this->db->trans_status()=== False)){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'kode' => null
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $id);
            $data = array(
                'sukses'    => true,
                'kode'      => $id,
                'id'        => $id,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');
        $data = array(
            'folder'         => $this->global['folder'],
            'title'          => "Edit ".$this->global['title'],
            'title_list'     => 'List '.$this->global['title'],
            'areacover'     => $this->mmaster->get_area_cover()->result(),   
            'salesman'     => $this->mmaster->get_salesman()->result(),          
            'data'           => $this->mmaster->cek_data($id)->row(),      
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $id          = $this->input->post('id', TRUE);
        $idareacover      = $this->input->post('idareacover', TRUE);
        $idsales      = $this->input->post('idsales', TRUE);  
        $dstart      = formatYmd($this->input->post('dstart', TRUE));  
        $dfinish      = formatYmd($this->input->post('dfinish', TRUE));

        $this->db->trans_begin();
        $this->mmaster->update($id, $idareacover, $idsales, $dstart, $dfinish);
        if(($this->db->trans_status()=== False)){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'kode' => null
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $id);
            $data = array(
                'sukses'    => true,
                'kode'      => $id,
                'id'        => $id,
            );
        }
        $this->load->view('pesan', $data);  
    }


    public function view(){

        $id= $this->uri->segment('4');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'areacover'     => $this->mmaster->get_area_cover()->result(),      
            'salesman'     => $this->mmaster->get_salesman()->result(),
            'data'       => $this->mmaster->cek_data($id)->row(),     
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

}

/* End of file Cform.php */