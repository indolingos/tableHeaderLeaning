<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010813';
   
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

    public function cekkode()
    {
        $data = $this->mmaster->cekkode($this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function cekkodeedit()
    {
        $data = $this->mmaster->cekkodeedit($this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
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

    /*----------  CARI AREA  ----------*/

    public function area()
    {
        $filter = [];
        $data   = $this->mmaster->area(str_replace("'", "", $this->input->get('q')));
        if ($data->num_rows() > 0) {
            foreach ($data->result() as  $key) {
                $filter[] = array(
                    'id'   => $key->id,
                    'text' => $key->e_area . " (" . $key->i_area . ") "
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Area Tidak Ada',
            );
        }
        echo json_encode($filter);
    }

    public function city()
    {
        $filter = [];
        if($this->input->get('iarea') != '') {
            $data   = $this->mmaster->city(str_replace("'", "", $this->input->get('q')), str_replace("'", "", $this->input->get('iarea')));
            if ($data->num_rows() > 0) {
                foreach ($data->result() as  $key) {
                    $filter[] = array(
                        'id'   => $key->id,
                        'text' => $key->e_city_name . " (" . $key->i_city . ") "
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => 'Kota Tidak Ada',
                );
            }
        } else {
            $filter[] = array(
                'id'   => null,
                'text' => 'Pilih area terlebih dahulu',
            );
        }
        echo json_encode($filter);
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
        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $iareacover      = $this->input->post('iareacover', TRUE);
        $eareacover      = $this->input->post('eareacover', TRUE);
        $items      = $this->input->post('items', TRUE);

        $query = $this->db->query("SELECT max(id)+1 AS id FROM tr_area_cover", TRUE);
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
        $this->mmaster->insert($id, $iareacover, $eareacover);
        foreach($items as $row) {
            $iarea = $row['iarea'];
            $icity = $row['icity'];
            if(!empty($icity)) {
                foreach($icity as $key) {
                    $this->mmaster->insertdetail($id,$iarea,$key);
                }
            }
        }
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
            'data'           => $this->mmaster->cek_data($id)->row(),         
            'datadetail'     => $this->mmaster->cek_datadetail($id)->result(),         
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
        $iareacover      = $this->input->post('iareacover', TRUE);
        $eareacover      = $this->input->post('eareacover', TRUE);
        $items      = $this->input->post('items', TRUE); 

        $this->db->trans_begin();
        $this->mmaster->update($id, $iareacover, $eareacover);
        $this->mmaster->deletedetail($id);
        foreach($items as $row) {
            $iarea = $row['iarea'];
            $icity = $row['icity'];
            if(!empty($icity)) {
                foreach($icity as $key) {
                    $this->mmaster->insertdetail($id,$iarea,$key);
                }
            }
        }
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
            'data'       => $this->mmaster->cek_data($id)->row(),
            'datadetail'     => $this->mmaster->cek_datadetail($id)->result(),         
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

}

/* End of file Cform.php */