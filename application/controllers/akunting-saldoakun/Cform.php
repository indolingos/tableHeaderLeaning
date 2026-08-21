<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '20301';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'].'/mmaster');
    }
    

    public function index()
    {
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(4);
            if ($dto == '') {
                $dto = date('m-Y');
            }
        }
        
        $prev = date('m-Y', strtotime("01-".$dto . '-1 month'));
        $next = date('m-Y', strtotime("01-".$dto . '+1 month'));

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dto'       => $dto,
            'prev'       => $prev,
            'next'       => $next,
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    function data(){
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(4);
            if ($dto == '') {
                $dto = date('m-Y');
            }
        }
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dto);
    }
}
/* End of file Cform.php */