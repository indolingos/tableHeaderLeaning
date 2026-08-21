<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');
        
        $sql = "SELECT a.id, a.i_spg, a.e_spg_name, b.e_area, a.e_alamat, a.f_status,
                CASE
                    WHEN a.f_status = TRUE THEN 'Aktif'
                    ELSE 'Non Aktif'
                END AS status,
                '$i_menu' as i_menu, 
                '$folder' as folder
                FROM tr_spg a
                INNER JOIN tr_area b on a.id_area = b.id
                WHERE a.id_company = $idcompany";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_status'];
            $status     = $data['status'];
            
            if ($f_status == 't') {
                $warna = 'success';
            } else {
                $warna = 'danger';
            }

            $data    = '';
            if (check_role($id_menu, 3)) {
                $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
            } else {
                $data   .= "<span class=\"label label-$warna\">$status</span>";
            }
            return $data;
        });

        $datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data   = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
            }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('status');

        return $datatables->generate();
    }

    public function getData($id)
    {
        return $this->db->query("
            SELECT a.*, b.e_area FROM tr_spg a
            inner join tr_area b on a.id_area = b.id
            where a.id = '$id'
        ", FALSE);
    }

    public function cek_spg($i_spg, $id = null)
    {
        $idcompany  = $this->session->userdata('id_company');
        
        $and = "";
        if ($id) {
            $and = " and id <> $id";
        }

        $sql = "SELECT * FROM tr_spg where upper(i_spg) = '$i_spg' and id_company = $idcompany $and";

        return $this->db->query($sql)->num_rows();
    }

    public function simpan($i_spg, $e_spg_name, $id_area, $e_telepon, $e_alamat)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_company' => $idcompany,
            'i_spg' => $i_spg,
            'e_spg_name' => $e_spg_name,
            'id_area' => $id_area,
            'e_telepon' => $e_telepon,
            'e_alamat' => $e_alamat
        );
        $this->db->insert('tr_spg', $data);
    }

    public function update($id, $i_spg, $e_spg_name, $id_area, $e_telepon, $e_alamat)
    {
        $data = array(
            'i_spg' => $i_spg,
            'e_spg_name' => $e_spg_name,
            'id_area' => $id_area,
            'e_telepon' => $e_telepon,
            'e_alamat' => $e_alamat
        );
        $this->db->where('id', $id);
        $this->db->update('tr_spg', $data);
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_spg');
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
        $this->db->update('tr_spg', $data);
    }

    public function getArea($cari)
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = "
            select id, i_area, e_area
            from tr_area
            where $idcompany = any(id_company)
            and f_status = true
            and (i_area ilike '%$cari%' or e_area ilike '%$cari%')
        ";

        return $this->db->query($sql);
    }

}