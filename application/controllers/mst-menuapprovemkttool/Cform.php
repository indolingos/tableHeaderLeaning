<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '201090902';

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
            'mkt_jenis'        => $this->mmaster->mkt_jenis()->result(),
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function datalevel(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->datalevel($cari);
        foreach($data->result() as $key){       
            $filter[] = array(
                'id'    => $key->n_urut,
                'name'  => "$key->e_level_name",
                'text'  => $key->e_level_name
            );
        }   
        echo json_encode($filter);
    }

    public function datamkttype(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $id_mkt_jenis = $this->input->get('id_mkt_jenis');
        $data = $this->mmaster->datamkttype($cari, $id_mkt_jenis);
        foreach($data->result() as $key){       
            $filter[] = array(
                'id'    => $key->id,
                'name'  => "$key->i_mkt_type - $key->e_mkt_name",
                'text'  => "$key->i_mkt_type - $key->e_mkt_name"
            );
        }   
        echo json_encode($filter);
    }

    public function simpan(){
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id_mkt_jenis     = $this->input->post('id_mkt_jenis', TRUE);
        $items      = $this->input->post('items', TRUE);

        $this->db->trans_begin();
        foreach($items as $key=>$row) {
            $id = $this->mmaster->runningid();
            $imkttype = $row['imkttype'];
            $nurut = "{". to_pg_array($row['nurut']) . "}";
            $fkondisi = isset($row['fkondisi']) ? 't' : 'f';
            $nkondisi = isset($row['nkondisi']) ? $row['nkondisi'] : 0;
            $ekondisi = isset($row['ekondisi']) ? $row['ekondisi'] : null;
            $this->mmaster->insert($id, $id_mkt_jenis, $imkttype, $nurut, $fkondisi, $nkondisi, $ekondisi);  
        }
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
                
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode Jenis Marketing Tools : '.$id_mkt_jenis);
            $data = array(
                'sukses' => true,
                'kode'   => $id_mkt_jenis,
                'id'   => $id_mkt_jenis,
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
            'mkt_jenis'     => $this->mmaster->mkt_jenis($id)->result(),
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

        $id_mkt_jenis     = $this->input->post('id_mkt_jenis', TRUE);
        $items      = $this->input->post('items', TRUE);

        $this->db->trans_begin();
        /* $cte_values = []; */
        $this->mmaster->delete($id_mkt_jenis);
        foreach($items as $key=>$row) {
            /* $id = $row['id']; */
            $id = $this->mmaster->runningid();
            $imkttype = $row['imkttype'];
            $nurut = "{". to_pg_array($row['nurut']) . "}";
            $fkondisi = isset($row['fkondisi']) ? 't' : 'f';
            $nkondisi = isset($row['nkondisi']) ? $row['nkondisi'] : 0;
            $ekondisi = isset($row['ekondisi']) ? $row['ekondisi'] : null;
            $this->mmaster->insert($id, $id_mkt_jenis, $imkttype, $nurut, $fkondisi, $nkondisi, $ekondisi);  
        }
        /* if($id != '') {
            array_push($cte_values, "($id)");
            $this->mmaster->update($id, $id_mkt_jenis, $imkttype, $nurut, $fkondisi, $nkondisi, $ekondisi);
        } else {
            $this->mmaster->insert($id_mkt_jenis, $imkttype, $nurut, $fkondisi, $nkondisi, $ekondisi);  
        }
        $cte_values = join(',', $cte_values);
        $this->mmaster->delete($cte_values); */
        if ($this->db->trans_status() === FALSE){
            $this->db->trans_rollback();
            $data = array(
                'sukses'    => false,
                
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode Jenis Marketing Tools : '.$id_mkt_jenis);
            $data = array(
                'sukses' => true,
                'kode'   => $id_mkt_jenis,
                'id'   => $id_mkt_jenis,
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
            'mkt_jenis'     => $this->mmaster->mkt_jenis($id)->result(),
            'data'          => $this->mmaster->get_data_by($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);
        $this->load->view($this->global['folder'].'/vformview', $data);
    }
}
/* End of file Cform.php */
