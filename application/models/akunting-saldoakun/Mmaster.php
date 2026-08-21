<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	function data($i_menu, $folder, $dto){
        $periode = $dto;
        $periodeym = date('Ym', strtotime('01-'.$periode));
		$datatables = new Datatables(new CodeigniterAdapter);
		$datatables->query(
            "SELECT row_number() OVER() as i,i_coa,e_coa_name,sum(v_awal) AS v_awal, sum(v_debet) AS v_debet, sum(v_credit) AS v_credit, 
            sum(v_awal) + sum(v_debet) - sum(v_credit) AS v_akhir 
            FROM (
                SELECT a.e_mutasi_periode AS periode, a.i_coa, 
                CASE WHEN c.id_kas_type = 2 THEN concat(e_bank_name, ' ~ ',e_nomor_rekening) ELSE e_bank_name END AS e_coa_name,
                a.n_saldo_awal AS v_awal, 0 AS v_debet, 0 AS v_credit
                FROM tm_mutasi_saldoawal_coa a
                INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                INNER JOIN tr_bank_coa c ON (c.id_coa = b.id AND c.id_company = a.id_company)
                WHERE a.id_company = $this->id_company AND e_mutasi_periode = '$periodeym'
                UNION all
                SELECT to_char(d_rv, 'yyyymm') AS periode, b.i_coa, 
                CASE WHEN c.id_kas_type = 2 THEN concat(e_bank_name, ' ~ ',e_nomor_rekening) ELSE e_bank_name END AS e_coa_name,
                0 AS v_awal, v_rv AS v_debet, 0 AS v_credit
                FROM tm_rv a
                INNER JOIN tr_coa b ON (b.id = a.i_coa)
                INNER JOIN tr_bank_coa c ON (c.id_coa = b.id AND c.id_company = a.i_company)
                WHERE a.i_company = $this->id_company AND to_char(d_rv, 'yyyymm') = '$periodeym' AND a.i_status = '6'
                UNION all
                SELECT to_char(d_pv, 'yyyymm') AS periode, b.i_coa, 
                CASE WHEN c.id_kas_type = 2 THEN concat(e_bank_name, ' ~ ',e_nomor_rekening) ELSE e_bank_name END AS e_coa_name,
                0 AS v_awal, 0 AS v_debet, v_pv AS v_credit
                FROM tm_pv a
                INNER JOIN tr_coa b ON (b.id = a.i_coa)
                INNER JOIN tr_bank_coa c ON (c.id_coa = b.id AND c.id_company = a.i_company)
                WHERE a.i_company = $this->id_company AND to_char(d_pv, 'yyyymm') = '$periodeym' AND a.i_status = '6'
            ) a
            GROUP BY 2,3",
            FALSE);
        $datatables->edit('v_awal', function ($data) {
            return "Rp.".number_format($data['v_awal'],2);
        });
        $datatables->edit('v_debet', function ($data) {
            return "Rp.".number_format($data['v_debet'],2);
        });
        $datatables->edit('v_credit', function ($data) {
            return "Rp.".number_format($data['v_credit'],2);
        });
        $datatables->edit('v_akhir', function ($data) {
            return "Rp.".number_format($data['v_akhir'],2);
        });
        return $datatables->generate();
	}
}
/* End of file Mmaster.php */