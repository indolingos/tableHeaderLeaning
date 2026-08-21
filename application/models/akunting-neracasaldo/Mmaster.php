<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    private function base_data($dto, $i_coa)
    {
        $where = ($i_coa == '0') ? '' : "WHERE id_coa = '$i_coa' " ;
        $i_periode = ($dto == '') ? date('Ym') : date('Ym', strtotime('01-'.$dto));
        return <<<SQL
            SELECT row_number() over () AS i, id_coa,i_coa,e_coa_name,v_saldo_awal_debet,v_saldo_awal_credit,v_debet,v_credit,v_saldo_akhir_debet,v_saldo_akhir_credit 
            FROM f_perhitungan_neraca_rugi('$this->id_company','$i_periode')
            $where
        SQL;
    }


    function data($dto, $i_coa)
    {
        $sql = $this->base_data($dto, $i_coa);

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);
        $datatables->edit('v_saldo_awal_debet', function ($data) {
            return "Rp." . number_format($data['v_saldo_awal_debet'], 2);
        });
        $datatables->edit('v_saldo_awal_credit', function ($data) {
            return "Rp." . number_format($data['v_saldo_awal_credit'], 2);
        });
        $datatables->edit('v_debet', function ($data) {
            return "Rp." . number_format($data['v_debet'], 2);
        });
        $datatables->edit('v_credit', function ($data) {
            return "Rp." . number_format($data['v_credit'], 2);
        });
        $datatables->edit('v_saldo_akhir_debet', function ($data) {
            return "Rp." . number_format($data['v_saldo_akhir_debet'], 2);
        });
        $datatables->edit('v_saldo_akhir_credit', function ($data) {
            return "Rp." . number_format($data['v_saldo_akhir_credit'], 2);
        });
        $datatables->hide('id_coa');
        return $datatables->generate();
    }

    public function get_CoA()
    {
        return $this->db->query(
            "SELECT * FROM tr_coa WHERE f_status = TRUE ORDER BY i_coa"
        );
    }

    public function get_data($dto, $i_coa)
    {
        $sql = $this->base_data($dto, $i_coa);
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */