<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{
    public $global = array();
    public $i_menu = '21501';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->id_company = $this->session->userdata('id_company');
        // $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $mode = $this->input->post('mode', TRUE);
        if($mode == null) {
            $mode = 'light';
        } else {
            $mode = 'dark';
        }
        $data = array(
            'folder' => $this->global['folder'],
            'title' => "" . $this->global['title'],
            'mode'  => $mode,
            'title_list' => 'List ' . $this->global['title'],
        );
        $this->Logger->write('Membuka Menu View ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }
}   
/* End of file Cform.php */