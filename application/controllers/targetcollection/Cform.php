<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20407';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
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
        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
        }

        if ($periode == null || $periode == '') {
            $periode = date('Y-m');
        }

        $data = array(
            'folder' => $this->global['folder'],
            'title' => $this->global['title'],
            'periode' => $periode,
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        $periode = $this->input->post('periode', TRUE);
        if ($periode == '') {
            $periode = $this->uri->segment(4);
        }

        echo $this->mmaster->data($this->global['folder'], $this->i_menu, $periode);
    }

    public function view()
    {        
        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id_area = $this->uri->segment(4);
        $periode = $this->uri->segment(5);
        $type = $this->uri->segment(6);        
        $type = strtolower($type);

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "Lihat " . $this->global['title'],
            'title_list' => 'List ' . $this->global['title'],
            'id_area' => $id_area,
            'periode' => $periode,
            'type' => $type
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        if ($type == 'nota') {
            $this->load->view($this->global['folder'] . '/vformview', $data);
        } else {
            $this->load->view($this->global['folder'] . '/vformview_sales', $data);
        }
    }    

    public function view_detail()
    {
        $id_area = $this->uri->segment(4);
        $periode = $this->uri->segment(5);
        $type = $this->uri->segment(6);

        if ($type == 'nota') {
            echo $this->mmaster->get_detail_collection_by_nota($id_area, $periode);
        } else {
            // sales
            echo $this->mmaster->get_detail_collection_by_sales($id_area, $periode);
        }
        return;    
    }

}
/* End of file Cform.php */