<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    private function base_data($dfrom, $dto) {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
        return <<<SQL
            SELECT row_number() over () AS i, b.d_transaction, b.i_transaction_id, c.e_coa_name, c.i_coa, a.v_debet, a.v_credit 
            FROM tm_jurnal_item a
            INNER JOIN tm_jurnal b ON (b.id = a.id_jurnal)
            INNER JOIN tr_coa c ON (c.id = a.id_coa)
            WHERE b.id_company = '$this->id_company' AND b.d_transaction BETWEEN '$dfrom' AND '$dto'
            ORDER BY 1,2,a.n_sort
        SQL;
    }


    function data($dfrom, $dto)
    {
        $sql = $this->base_data($dfrom, $dto);       
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);
        $datatables->edit('v_debet', function ($data) {
            return "Rp.".number_format($data['v_debet'],2);
        });
        $datatables->edit('v_credit', function ($data) {
            return "Rp.".number_format($data['v_credit'],2);
        });
        return $datatables->generate();
    }

    public function get_data($dfrom, $dto, $is_total = false) {
        $sql = $this->base_data($dfrom, $dto, $is_total);
        if ($is_total) {
            $sql = "SELECT SUM(a.v_debet) AS total_debet, SUM(a.v_credit) AS total_credit FROM (".$sql.") AS a";
        }
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */