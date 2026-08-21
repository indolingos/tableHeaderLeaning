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
                a.i_rak,
                a.e_rak_name,
                b.e_lorong_name,
                c.e_zona_name,
                d.e_bagian_name,
                a.id_company,
                CASE
                    WHEN a.f_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                $i_menu AS i_menu,
                '$folder' AS folder
            FROM
                tr_bagian_rak a
            INNER JOIN tr_bagian_lorong b ON
                (b.id = a.id_lorong)
            inner join tr_bagian_zona c on
                (c.id = b.id_zona)
            inner join tr_bagian d on
                (d.id = c.id_bagian)
            WHERE
                a.id_company = '$idcompany'
            ORDER BY
                a.id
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
            $kode   = $data['i_rak'];
            $folder = $data['folder'];
            $data   = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$kode\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            }
            if(check_role($i_menu, 3)){
                $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$kode\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
			return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id');
        $datatables->hide('id_company');

        return $datatables->generate();
	}

    public function status($id){
        $this->db->select('f_status');
        $this->db->from('tr_bagian_rak');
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
        $this->db->update('tr_bagian_rak', $data);
    }

    public function generate_kode($f_rak, $ibagian, $izona, $id = null)
    {
        $where = '';
        if($id != null) {
            $where = " and a.id <> $id";
        }
        $excluded_values = <<<SQL
            select distinct a.id, a.i_rak AS char
            FROM tr_bagian_rak a
            inner join tr_bagian_lorong b on b.id = a.id_lorong
            inner join tr_bagian_zona c on c.id = b.id_zona
            inner join tr_bagian d on d.id = c.id_bagian
            WHERE a.id_company = $this->company AND b.id_zona = $izona and c.id_bagian = $ibagian and f_rak = '$f_rak' $where
            ORDER BY a.id, a.i_rak
        SQL;

        if($f_rak == 't') {
            $generated = <<<SQL
                WITH single_chars AS (
                    SELECT chr(i) as char1, chr(i) AS char
                    FROM generate_series(ascii('A'), ascii('Z')) AS i
                    WHERE chr(i) NOT IN ('P', 'B')
                ),
                double_chars AS (
                    with double_char as (
                    select distinct c1.char1 || c2.char1 as char
                    FROM single_chars c1, single_chars c2
                    )
                    select char as char from double_char
                    order by 1
                ),
                triple_chars AS (
                        with single_char as (
                            SELECT chr(i) AS char1
                            FROM generate_series(ascii('A'), ascii('Z')) AS i
                        )
                    SELECT c1.char1 || c2.char1 || c3.char1 AS char
                    FROM single_char c1, single_char c2, single_char c3
                )
                SELECT char FROM single_chars
                UNION ALL
                SELECT char FROM double_chars
                UNION ALL
                SELECT char FROM triple_chars
            SQL;

            
        } else {
            $generated = <<<SQL
                SELECT 'P'||i::TEXT AS char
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
            SELECT char as i_rak
            FROM generate_chars
            WHERE char NOT IN (SELECT char FROM excluded_values)
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return $res->row()->i_rak;
    }

    public function cek_kode($kode, $id_zona, $id_bagian){
        $this->db->select('*');
        $this->db->from('tr_bagian_rak a');
        $this->db->join('tr_bagian_lorong b', 'b.id = a.id_lorong');
        $this->db->join('tr_bagian_zona c', 'c.id = b.id_zona');
        $this->db->where('i_rak', $kode);
        $this->db->where('id_bagian', $id_bagian);
        $this->db->where('id_zona', $id_zona);
        $this->db->where('a.id_company', $this->session->userdata("id_company"));
        $this->db->order_by('e_rak_name');
        return $this->db->get();
    }

    public function lorong($cari)
    {
        $sql = <<<SQL
            SELECT distinct c.i_bagian, c.e_bagian_name, b.id_bagian, b.i_zona, b.e_zona_name, a.id_zona, a.i_lorong, a.e_lorong_name, a.id
            from tr_bagian_lorong a
            inner join tr_bagian_zona b on b.id = a.id_zona
            inner join tr_bagian c on c.id = b.id_bagian
            where a.id_company = $this->company and a.f_status = 't' and a.e_lorong_name ilike '%$cari%'
        SQL;

        return $this->db->query($sql);
    }

    public function cek_data($id){
        $sql = <<<SQL
            SELECT distinct a.*, b.i_lorong, b.e_lorong_name, d.i_bagian, d.e_bagian_name, c.id_bagian, c.i_zona, c.e_zona_name, b.id_zona
            FROM tr_bagian_rak a
            inner join tr_bagian_lorong b on b.id = a.id_lorong
            inner join tr_bagian_zona c on c.id = b.id_zona
            inner join tr_bagian d on d.id = c.id_bagian
            WHERE a.id = '$id'
        SQL;
        return $this->db->query($sql);
    }

    public function insert($ikode,$enama,$ilorong,$frak){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_rak'      => $ikode,
            'e_rak_name' => $enama,
            'id_company'    => $idcompany,
            'id_lorong'=> $ilorong,
            'f_rak' => $frak
        );
        $this->db->insert('tr_bagian_rak', $data);
        return $this->db->insert_id();
    }

    public function update($id,$ikode,$enama,$ilorong,$frak){
        $data = array(
            'i_rak'      => $ikode,
            'e_rak_name' => $enama,
            'id_lorong'      => $ilorong,
            'f_rak' => $frak
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bagian_rak', $data);
    }
}

/* End of file Mmaster.php */