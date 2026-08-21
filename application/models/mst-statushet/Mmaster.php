<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        
        $sql = "SELECT id, e_status_het_name,
                CASE
                    WHEN f_status_het_warn IS TRUE THEN 'Ditandai'
                    ELSE 'Tidak Ditandai'
                END AS f_status_het_warn,
                f_status_het_status
                FROM tr_status_het";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_status_het_status', function ($data) {
            $f_status   = $data['f_status_het_status'];
            
            if ($f_status == 't') {
                $warna = 'success';
                $status = 'Aktif';
            } else {
                $warna = 'danger';
                $status = 'Non Aktif';
            }

            return "<span class=\"label label-$warna\">$status</span>";
        });

        return $datatables->generate();
    }

}