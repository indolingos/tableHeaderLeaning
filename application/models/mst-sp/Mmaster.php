<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');
        
        $sql = "SELECT id, i_sp_id, e_sp_name, e_sp_note,
                CASE
                    WHEN f_sp_order = TRUE THEN 'Dapat Melakukan Order'
                    ELSE 'Tidak Dapat Melakukan Order'
                END AS f_sp_order,
                f_sp_status,
                CASE
                    WHEN f_sp_status = TRUE THEN 'Aktif'
                    ELSE 'Non Aktif'
                END AS status,
                '$i_menu' as i_menu, 
                '$folder' as folder
                FROM tr_sp
                WHERE id_company = $idcompany";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_sp_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_sp_status'];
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
            SELECT a.* FROM tr_sp a
            where a.id = '$id'
        ", FALSE);
    }

    public function insert($i_sp_id, $sp_name, $sp_note, $norut, $f_sp_order)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_sp_id' => $i_sp_id,
            'e_sp_name' => $sp_name,
            'e_sp_note' => $sp_note,
            'n_sp_urut' => $norut,
            'f_sp_order' => $f_sp_order,
            'id_company' => $idcompany
        );
        $this->db->insert('tr_sp', $data);
    }

    public function update($id, $i_sp_id, $sp_name, $sp_note, $norut, $f_sp_order)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_sp_id' => $i_sp_id,
            'e_sp_name' => $sp_name,
            'e_sp_note' => $sp_note,
            'n_sp_urut' => $norut,
            'f_sp_order' => $f_sp_order,
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tr_sp', $data);
    }

    public function status($id)
    {
        $this->db->select('f_sp_status');
        $this->db->from('tr_sp');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_sp_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_sp_status' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_sp', $data);
    }

}