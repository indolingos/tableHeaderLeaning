<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    private function base_data($dfrom, $dto, $i_coa) {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
        return <<<SQL
            SELECT row_number() over () AS i, i_jurnal, e_transaction_type, i_transaction_id, d_transaction, e_transaction_note, i_coa_id, e_coa_name, v_total, v_debet, v_credit, v_saldo_akhir 
            FROM f_perhitungan_buku_besar('$this->id_company','$dfrom','$dto', $i_coa)
        SQL;
    }


    function data($dfrom, $dto, $i_coa)
    {
        $sql = $this->base_data($dfrom, $dto, $i_coa);       
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);
        $datatables->edit('v_total', function ($data) {
            return "Rp.".number_format($data['v_total'],2);
        });
        $datatables->edit('v_debet', function ($data) {
            return "Rp.".number_format($data['v_debet'],2);
        });
        $datatables->edit('v_credit', function ($data) {
            return "Rp.".number_format($data['v_credit'],2);
        });
        $datatables->edit('v_saldo_akhir', function ($data) {
            return "Rp.".number_format($data['v_saldo_akhir'],2);
        });
        $datatables->hide('i_jurnal');
        return $datatables->generate();
    }

    public function get_CoA()
    {
        return $this->db->query(
            "SELECT * FROM tr_coa WHERE f_status = TRUE ORDER BY i_coa"
        );
    }

    public function get_data($dfrom, $dto, $i_coa) {
        $sql = $this->base_data($dfrom, $dto, $i_coa);
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */