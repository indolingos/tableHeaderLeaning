<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    private function base_data($dto) {        
        $i_periode = ($dto == '') ? date('Ym') : date('Ym', strtotime('01-'.$dto));
        return <<<SQL
            SELECT row_number() over () AS i, a.i_coa, c.e_coa_type_name AS e_group_name, a.e_coa_name, sum(v_saldo_awal_debet + v_saldo_awal_credit + v_debet - v_credit) AS v_jumlah
            FROM f_perhitungan_neraca_rugi('$this->id_company','$i_periode') a
            INNER JOIN tr_coa b ON (b.id = a.id_coa)
            INNER JOIN tr_coa_type c ON (c.i_coa_type = b.i_coa_type)
            WHERE b.f_biaya = 't'
            GROUP BY 2,3,4
            ORDER BY 3,1
        SQL;
    }


    function data($dto)
    {
        $sql = $this->base_data($dto);       
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);
        $datatables->edit('v_jumlah', function ($data) {
            return "Rp.".number_format($data['v_jumlah'],2);
        });
        return $datatables->generate();
    }

    public function get_data($dto, $is_total = false) {
        $sql = $this->base_data($dto);
        if ($is_total) {
            $sql = "SELECT SUM(a.v_jumlah) AS total_jumlah FROM (".$sql.") AS a";
        }
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */