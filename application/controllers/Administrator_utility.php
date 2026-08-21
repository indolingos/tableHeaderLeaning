<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Administrator_utility extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_administrator_utility');
	}


	public function index()
	{
		// $this->load->view('administrator_utility/index');
		$this->load->view('administrator_utility_page');
	}

	

}
