<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010803';
   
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
        $this->id_company = $this->session->id_company;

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
    
    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $i_type_makloon = $this->mmaster->next_i_type_makloon();

        $data = array(
            'folder'         => $this->global['folder'],
            'title'          => "Tambah ".$this->global['title'],
            'title_list'     => 'List '.$this->global['title'],   
            'i_type_makloon' => $i_type_makloon             
        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_data($this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function cekkodeedit() {
        $data = $this->mmaster->cek_data_edit($this->input->post('kodeold',TRUE), $this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        // $itype      = $this->input->post('itype', TRUE);
        /* regenerate ulang i_type */
        $itype = $this->mmaster->next_i_type_makloon();
        $etype = $this->input->post('etype', TRUE);  

        $i_kode_jasa = $this->input->post('i_kode_jasa');
        $e_nama_jasa = $this->input->post('e_nama_jasa');

        $this->db->trans_begin();

        $this->mmaster->insert($itype, $etype, $i_kode_jasa, $e_nama_jasa);

        $insert_id = $this->db->insert_id();
        /** generate ke tr_type_makloon di setiap perusahaan */
        $this->mmaster->insert_update_tr_type_makloon($insert_id);

        if(($this->db->trans_status()=== False)){
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$itype);
            $data = array(
                'sukses'    => true,
                'kode'      => $itype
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
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'         => $this->global['folder'],
            'title'          => "Edit ".$this->global['title'],
            'title_list'     => 'List '.$this->global['title'],
            'data'           => $this->mmaster->cek_data($id, $idcompany)->row(),          
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        
        $id         = $this->input->post('id', TRUE);
        $itype      = $this->input->post('itype', TRUE);
        $etype      = $this->input->post('etype', TRUE);
        $i_kode_jasa = $this->input->post('i_kode_jasa', TRUE);
        $e_nama_jasa = $this->input->post('e_nama_jasa', TRUE);
        
        $idcompany  = $this->session->userdata('id_company');

        $this->mmaster->update($id, $itype, $etype, $i_kode_jasa, $e_nama_jasa);
        $data = array(
            'sukses'    => true,
            'kode'      => $itype
        );
        $this->load->view('pesan', $data);  
    }


    public function view(){

        $id         =  $this->uri->segment('4');
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->cek_data($id, $idcompany)->row()
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

}
/* End of file Cform.php */