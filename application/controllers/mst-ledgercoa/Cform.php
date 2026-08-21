<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010106';
   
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

    public function data(){
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }
    
    public function typecoa(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->typecoa($cari);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->id,  
                'text' => $key->e_coa_type_name,
            );
        }          
        echo json_encode($filter);
    }

    public function status(){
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


    public function cekkode(){
        $kode = $this->input->post('kode');
        $query = $this->mmaster->cekkode($kode);
        if($query->num_rows() > 0){
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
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
            'number'         => "110-000000",             
        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $iledger   = $this->input->post('iledger', TRUE);
        $eledger   = $this->input->post('eledger', TRUE);    
        $icoatype  = $this->input->post('icoatype', TRUE);     
        
        if ($eledger != ''){
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$iledger);
            $this->mmaster->insert($iledger, $eledger, $icoatype);
            $data = array(
                'sukses'    => true,
                'kode'      => $iledger
            );
        }else{
                $data = array(
                    'sukses' => false,
                );
        }
        $this->load->view('pesan', $data);  
    }

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $iledger = $this->uri->segment('4');

        $data = array(
            'folder'         => $this->global['folder'],
            'title'          => "Edit ".$this->global['title'],
            'title_list'     => 'List '.$this->global['title'],
            'data'           => $this->mmaster->cek_data($iledger)->row(),
          
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $id       = $this->input->post('id', TRUE);
        $iledger  = $this->input->post('iledger', TRUE);
        $eledger  = $this->input->post('eledger', TRUE);   
        $icoatype = $this->input->post('icoatype', TRUE);  

        if ($iledger != ''){           
            $this->mmaster->update($id, $iledger, $eledger, $icoatype);
            $data = array(
                'sukses'    => true,
                'kode'      => $iledger
            );
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }


    public function view(){

        $iledger= $this->uri->segment('4');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->cek_data($iledger)->row()
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function delete(){
        $data = check_role($this->i_menu, 4);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $iledger = $this->input->post('iledger', true);

        $this->db->trans_begin();
        $data = $this->mmaster->cancel($iledger);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        }else {
            $this->db->trans_commit();
            $this->Logger->write('Cancel Ledger CoA ' . $iledger);
            echo json_encode($data);
        }
    }

}

/* End of file Cform.php */