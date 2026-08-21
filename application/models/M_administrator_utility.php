<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class M_administrator_utility extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insert_akses_memo($id_company, $date_from, $date_to)
    {
        $data = [
            'i_company' => $id_company,
            'd_on' => $date_from,
            'd_off' => $date_to        
        ];        
        $this->db->insert('tr_akses_memo', $data);
    }

}