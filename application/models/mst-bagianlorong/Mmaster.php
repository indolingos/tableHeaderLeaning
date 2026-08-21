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
                a.i_lorong,
                a.e_lorong_name,
                b.e_zona_name,
                c.e_bagian_name,
                a.id_company,
                CASE
                    WHEN a.f_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                $i_menu AS i_menu,
                '$folder' AS folder
            FROM
                tr_bagian_lorong a
            INNER JOIN tr_bagian_zona b ON
                (b.id = a.id_zona)
            INNER JOIN tr_bagian c on
                (c.id = b.id_bagian)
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
            $kode   = $data['i_lorong'];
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
        $this->db->from('tr_bagian_lorong');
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
        $this->db->update('tr_bagian_lorong', $data);
    }

    public function generate_kode($ibagian, $izona, $id = null)
    {
        $where = '';
        if($id != null) {
            $where = " and a.id <> $id";
        }
        $excluded_values = <<<SQL
            select distinct a.id, a.i_lorong AS char
            FROM tr_bagian_lorong a
            inner join tr_bagian_zona b on b.id = a.id_zona
            inner join tr_bagian c on c.id = b.id_bagian
            WHERE a.id_company = $this->company AND a.id_zona = $izona and b.id_bagian = $ibagian $where
            ORDER BY id, a.i_lorong
        SQL;

        $generated = <<<SQL
            SELECT lpad(i::TEXT, 2, '0') AS char
            FROM generate_series(1, 99) AS i
        SQL;

        $sql = <<<SQL
            WITH generate_chars AS (
                $generated
            ),
            excluded_values AS (
                $excluded_values
            )
            SELECT char as i_lorong
            FROM generate_chars
            WHERE char NOT IN (SELECT char FROM excluded_values)
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return $res->row()->i_lorong;
    }

    public function cek_kode($kode){
        $this->db->select('*');
        $this->db->from('tr_bagian_lorong a');
        $this->db->join('tr_bagian_zona b', 'b.id = a.id_zona');
        $this->db->where('i_lorong', $kode);
        $this->db->where('a.id_company', $this->session->userdata("id_company"));
        $this->db->order_by('e_lorong_name');
        return $this->db->get();
    }

    public function zona($cari)
    {
        $sql = <<<SQL
            SELECT distinct b.i_bagian, b.e_bagian_name, a.id_bagian, a.id, a.i_zona, a.e_zona_name 
            from tr_bagian_zona a
            inner join tr_bagian b on b.id = a.id_bagian
            where a.id_company = $this->company and a.f_status = 't' and a.e_zona_name ilike '%$cari%'
        SQL;

        return $this->db->query($sql);
    }

    public function cek_data($id){
        $sql = <<<SQL
            SELECT distinct a.*, c.i_bagian, c.e_bagian_name, b.id_bagian, b.i_zona, b.e_zona_name, a.id_zona
            FROM tr_bagian_lorong a
            JOIN tr_bagian_zona b ON b.id = a.id_zona
            join tr_bagian c on c.id = b.id_bagian
            WHERE a.id = '$id'
        SQL;
        return $this->db->query($sql);
    }

    public function insert($ikode,$enama,$izona){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_lorong'      => $ikode,
            'e_lorong_name' => $enama,
            'id_company'    => $idcompany,
            'id_zona'=> $izona,
        );
        $this->db->insert('tr_bagian_lorong', $data);
        return $this->db->insert_id();
    }

    public function update($id,$ikode,$enama,$izona){
        $data = array(
            'i_lorong'      => $ikode,
            'e_lorong_name' => $enama,
            'id_zona'      => $izona,
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bagian_lorong', $data);
    }
}

/* End of file Mmaster.php */