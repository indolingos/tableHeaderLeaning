<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2011106";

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

        $this->load->view($this->global['folder'].'/vform', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu,$this->global['folder']);
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformupdate', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        $e_customer_sps_latitude = $this->input->post('e_customer_sps_latitude', TRUE);
        $e_customer_sps_longitude = $this->input->post('e_customer_sps_longitude', TRUE);
        $i_customer_sps_id = $this->input->post('i_customer_sps_id', TRUE);
        $e_customer_sps_name = $this->input->post('e_customer_sps_name', TRUE);
        $e_customer_sps_owner = $this->input->post('e_customer_sps_owner', TRUE);
        $e_customer_type = $this->input->post('e_customer_type', TRUE);
        $e_customer_sps_email = $this->input->post('e_customer_sps_email', TRUE);
        $e_customer_sps_whatsapp = $this->input->post('e_customer_sps_whatsapp', TRUE);
        $e_customer_sps_phone = $this->input->post('e_customer_sps_phone', TRUE);
        $e_customer_sps_address = $this->input->post('e_customer_sps_address', TRUE);

        $this->db->trans_begin();

        $this->mmaster->update($id, $e_customer_sps_latitude, $e_customer_sps_longitude, $i_customer_sps_id, $e_customer_sps_name, $e_customer_sps_owner, $e_customer_type, $e_customer_sps_email, $e_customer_sps_whatsapp, $e_customer_sps_phone, $e_customer_sps_address);

        if($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
            );
        }else{
            $this->db->trans_commit();
            $this->Logger->write('Update Data '.$this->global['title']);
            $data = array(
                'sukses' => true
            );
        }

        echo json_encode($data); 
    }

    public function view()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }
}

/* End of file Cform.php */