<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	function data($i_menu, $folder){
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

		$datatables->query(
            "SELECT DISTINCT
                0 AS NO,
                a.id,
                a.i_tingkat_rak,
                a.e_tingkat_rak_name,
                a.i_tingkat_rak_rfid,
                b.e_rak_name,
                b.e_lorong_name,
                b.e_zona_name,
                b.e_bagian_name,
                a.id_company,
                CASE
                    WHEN a.f_print = TRUE THEN 'Sudah Dicetak'
                    ELSE 'Belum Dicetak'
                END AS status_print,
                CASE
                    WHEN a.f_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                a.f_print,
                $i_menu AS i_menu,
                '$folder' AS folder
            FROM
                tr_bagian_tingkat_rak a
            INNER JOIN vw_bagian b ON
                (b.id_rak = a.id_rak)
            WHERE
                a.id_company = '$idcompany'
            ORDER BY
                b.e_rak_name, a.e_tingkat_rak_name asc
        ", fALSE);

        $datatables->edit('status', 
            function ($data) {
                $id         = trim($data['id']);
                $folder     = $data['folder'];
                $id_menu    = $data['i_menu'];
                $status     = $data['status'];
                if ($status=='Aktif') {
                    $warna = 'success';
                }else{
                    $warna = 'danger';
                }
                $data    = '';
                if(check_role($id_menu, 3)){
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                }else{
                    $data   .= "<span class=\"label label-$warna\">$status</span>";
                }
                return $data;
            }
        );

		$datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $kode   = $data['i_tingkat_rak'];
            $folder = $data['folder'];
            $f_print = $data['f_print'];

            $data   = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$kode\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            }
            if(check_role($i_menu, 3)){
                $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$kode\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
            if (check_role($i_menu, 3) && $f_print == 'f') {
                $data .= "&nbsp;&nbsp;<a href=\"#\" onclick='status(\"$id\",\"$folder\"); return false;'><i class='ti-printer text-warning fa-lg'></i></a>";
            }
			return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id');
        $datatables->hide('id_company');
        $datatables->hide('f_print');

        return $datatables->generate();
	}

    public function statusPrint($id)
    {
        $this->db->select('f_print');
        $this->db->from('tr_bagian_tingkat_rak');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_print' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bagian_tingkat_rak', $data);
    }

    public function status($id){
        $this->db->select('f_status');
        $this->db->from('tr_bagian_tingkat_rak');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bagian_tingkat_rak', $data);
    }

    public function generate_kode($f_tingkat_rak, $ibagian, $izona, $id = null)
    {
        $where = '';
        if($id != null) {
            $where = " and a.id <> $id";
        }
        $excluded_values = <<<SQL
            select distinct a.id, a.i_tingkat_rak AS char
            FROM tr_bagian_tingkat_rak a
            inner join tr_bagian_rak b on b.id = a.id_rak
            inner join tr_bagian_lorong c on c.id = b.id_lorong
            inner join tr_bagian_zona d on d.id = c.id_zona
            inner join tr_bagian e on e.id = d.id_bagian
            WHERE a.id_company = $this->company AND c.id_zona = $izona and d.id_bagian = $ibagian and a.f_tingkat_rak = '$f_tingkat_rak' $where
            ORDER BY a.id, a.i_tingkat_rak
        SQL;

        if($f_tingkat_rak == 't') {
            $generated = <<<SQL
                SELECT i::TEXT AS char
                FROM generate_series(1, 999) AS i
            SQL;
        } else {
            $generated = <<<SQL
                SELECT 'B'||i::TEXT AS char
                FROM generate_series(1, 999) AS i
            SQL;
        }

        $sql = <<<SQL
            WITH generate_chars AS (
                $generated
            ),
            excluded_values AS (
                $excluded_values
            )
            SELECT char as i_tingkat_rak
            FROM generate_chars
            WHERE char NOT IN (SELECT char FROM excluded_values)
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return $res->row()->i_tingkat_rak;
    }

    public function cek_kode($kode){
        $this->db->select('*');
        $this->db->from('tr_bagian_tingkat_rak a');
        $this->db->join('tr_bagian_rak b', 'b.id = a.id_rak');
        $this->db->where('i_tingkat_rak', $kode);
        $this->db->where('a.id_company', $this->session->userdata("id_company"));
        $this->db->order_by('e_tingkat_rak_name');
        return $this->db->get();
    }

    public function rak($cari)
    {
        $sql = <<<SQL
            SELECT distinct d.i_bagian, d.e_bagian_name, c.id_bagian, c.i_zona, c.e_zona_name, b.id_zona, b.i_lorong, b.e_lorong_name, a.id_lorong, a.id, a.i_rak, a.e_rak_name 
            from tr_bagian_rak a
            inner join tr_bagian_lorong b on b.id = a.id_lorong
            inner join tr_bagian_zona c on c.id = b.id_zona
            inner join tr_bagian d on d.id = c.id_bagian
            where a.id_company = $this->company and a.f_status = 't' and a.e_rak_name ilike '%$cari%'
        SQL;

        return $this->db->query($sql);
    }

    public function parent($cari, $rak) {
        $sql = <<<SQL
            SELECT distinct i_bagian, e_bagian_name, id_bagian, i_zona, e_zona_name, b.id_zona, b.i_lorong, b.e_lorong_name, b.id_lorong, b.id_rak, b.i_rak, b.e_rak_name, a.id, a.i_tingkat_rak, a.e_tingkat_rak_name 
            from tr_bagian_tingkat_rak a
            inner join vw_bagian b on b.id_rak = a.id_rak
            where a.id_company = $this->company and a.f_status = 't' and a.e_tingkat_rak_name ilike '%$cari%' and a.f_tingkat_rak = 't' and a.id_rak = $rak
        SQL;

        return $this->db->query($sql);
    }

    public function cek_data($id){
        $sql = <<<SQL
            SELECT distinct a.*, b.i_rak, b.e_rak_name, b.id_rak, b.i_lorong, b.e_lorong_name, i_bagian, e_bagian_name, id_bagian, i_zona, e_zona_name, b.id_zona, c.i_tingkat_rak as i_tingkat_rak_parent, c.e_tingkat_rak_name as e_tingkat_rak_name_parent
            FROM tr_bagian_tingkat_rak a
            JOIN vw_bagian b ON b.id_rak = a.id_rak
            left join tr_bagian_tingkat_rak c on c.id = a.id_parent
            WHERE a.id = '$id'
        SQL;
        return $this->db->query($sql);
    }

    public function insert($ikode,$enama,$irak,$itingkatrakrfid,$id_parent,$f_tingkat_rak){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_tingkat_rak'      => $ikode,
            'e_tingkat_rak_name' => $enama,
            // 'i_tingkat_rak_rfid' => null,
            'id_company'    => $idcompany,
            'id_rak'=> $irak,
            'id_parent' => ($id_parent == '') ? null : $id_parent,
            'f_tingkat_rak' => $f_tingkat_rak
        );
        $this->db->insert('tr_bagian_tingkat_rak', $data);
        return $this->db->insert_id();
    }

    public function update($id,$ikode,$enama,$irak,$itingkatrakrfid,$id_parent,$f_tingkat_rak){
        $data = array(
            'i_tingkat_rak'      => $ikode,
            'e_tingkat_rak_name' => $enama,
            'i_tingkat_rak_rfid' => null,
            'id_rak'      => $irak,
            'id_parent' => ($id_parent == '') ? null : $id_parent,
            'f_tingkat_rak' => $f_tingkat_rak
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bagian_tingkat_rak', $data);
    }
}

/* End of file Mmaster.php */