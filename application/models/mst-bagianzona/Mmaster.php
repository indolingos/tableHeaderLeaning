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
                a.i_zona,
                a.e_zona_name,
                b.e_bagian_name,
                a.id_company,
                CASE
                    WHEN a.f_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                $i_menu AS i_menu,
                '$folder' AS folder
            FROM
                tr_bagian_zona a
            INNER JOIN tr_bagian b ON
                (b.id = a.id_bagian)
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
            $kode   = $data['i_zona'];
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
        $this->db->from('tr_bagian_zona');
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
        $this->db->update('tr_bagian_zona', $data);
    }

    public function generate_kode($ibagian, $id = null)
    {
        $where = '';
        if($id != null) {
            $where = " and a.id <> $id";
        }
        $excluded_values = <<<SQL
            select distinct a.id, a.i_zona AS char
            FROM tr_bagian_zona a
            inner join vw_bagian b on b.id_bagian = a.id_bagian
            WHERE a.id_company = $this->company and b.id_bagian = $ibagian $where
            ORDER BY id, a.i_zona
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
            SELECT char as i_zona
            FROM generate_chars
            WHERE char NOT IN (SELECT char FROM excluded_values)
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return $res->row()->i_zona;
    }

    public function cek_kode($kode){
        $this->db->select('*');
        $this->db->from('tr_bagian_zona a');
        $this->db->join('tr_bagian b', 'b.id = a.id_bagian');
        $this->db->where('i_zona', $kode);
        $this->db->where('a.id_company', $this->session->userdata("id_company"));
        $this->db->order_by('e_zona_name');
        return $this->db->get();
    }

    public function bagian($cari)
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */

        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				LEFT JOIN tr_type c on (a.i_type = c.i_type)
				LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.e_bagian_name ilike '%$cari%' and c.i_type in ('04', '12', '23')
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function cek_data($id){
        $this->db->select('a.*, b.i_bagian, b.e_bagian_name');
        $this->db->from('tr_bagian_zona a');
        $this->db->join('tr_bagian b', 'b.id = a.id_bagian');
        $this->db->where('a.id', $id);
        return $this->db->get();
    }

    public function insert($ikode,$enama,$ibagian){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_zona'      => $ikode,
            'e_zona_name' => $enama,
            'id_company'    => $idcompany,
            'id_bagian'=> $ibagian,
        );
        $this->db->insert('tr_bagian_zona', $data);
        return $this->db->insert_id();
    }

    public function update($id,$ikode,$enama,$ibagian){
        $data = array(
            'i_zona'      => $ikode,
            'e_zona_name' => $enama,
            'id_bagian'      => $ibagian,
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bagian_zona', $data);
    }
}

/* End of file Mmaster.php */