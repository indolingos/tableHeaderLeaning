<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '201090901';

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

    public function index(){
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    function data()
    {       
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $idcompany = $this->session->userdata('id_company');
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'menu'        => $this->mmaster->menu()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function datalevel(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->datalevel($cari);
        foreach($data->result() as $level){       
            $filter[] = array(
                'id'    => $level->i_level,
                'name'  => $level->e_level_name,
                'text'  => $level->e_level_name
            );
        }   
        echo json_encode($filter);
    }

    public function datadepartement(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->datadepartement($cari);
        foreach($data->result() as $departement){       
            $filter[] = array(
                'id'    => $departement->i_departement,
                'name'  => $departement->e_departement_name,
                'text'  => $departement->e_departement_name
            );
        }   
        echo json_encode($filter);
    }

    public function simpan(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $imenu     = $this->input->post('imenu', TRUE);
        
        $ilevel      = $this->input->post('ilevel[]', TRUE);
        $nurut      = $this->input->post('nurut[]', TRUE);
        $idepartement      = $this->input->post('idepartement[]', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        $this->db->trans_begin();
        foreach($ilevel as $key=>$row) {
            $i_departement = isset($idepartement[$key]) ? $idepartement[$key] : null;
            $this->mmaster->insert($imenu, $row, $nurut[$key], $i_departement);  
        }
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
                
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode Menu : '.$imenu);
            $data = array(
                'sukses' => true,
                'kode'   => $imenu,
                'id'   => $imenu,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $id        = $this->uri->segment(4);
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'menu'        => $this->mmaster->menu($id)->result(),
            'data'        => $this->mmaster->get_data_by($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $imenu     = $this->input->post('imenu', TRUE);
        $ilevel      = $this->input->post('ilevel[]', TRUE);
        $nurut      = $this->input->post('nurut[]', TRUE);
        $idepartement      = $this->input->post('idepartement[]', TRUE);
        $jml          = $this->input->post('jml', TRUE);

        $this->db->trans_begin();
        $this->mmaster->delete_by_menu($imenu);
        foreach($ilevel as $key=>$row) {
            $i_departement = isset($idepartement[$key]) ? $idepartement[$key] : null;
            $this->mmaster->insert($imenu, $row, $nurut[$key], $i_departement);
        }
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
                
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$imenu);
            $data = array(
                'sukses' => true,
                'kode'   => $imenu,
                'id'   => $imenu,
            );
        }
        $this->load->view('pesan2', $data);
    }

    public function view(){
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment('4');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'id'            => $id,
            'menu'        => $this->mmaster->menu($id)->result(),
            'data'          => $this->mmaster->get_data_by($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformview', $data);
    }
}
/* End of file Cform.php */
