<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '20305';

    public function __construct()
    {
        parent::__construct();
        $this->load->model($this->global['folder'].'/mmaster');
    }
    

    public function index()
    {
        $this->load->view($this->global['folder'].'/vformlist');
    }
}
/* End of file Cform.php */