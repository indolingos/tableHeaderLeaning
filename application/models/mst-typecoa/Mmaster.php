<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT id,
                i_coa_type,
                e_coa_type_name,
                case when f_status = TRUE then 'Aktif' else 'Tidak' end as status,
                '$folder' as folder,
                '$i_menu' as i_menu
            FROM
                tr_coa_type
            WHERE f_status = 't'
            ORDER BY
                i_coa_type",
            FALSE
        );
        /* $datatables->edit('status', function ($data) {
            $id         = trim($data['i_coa_type']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $status     = $data['status'];
            if ($status == 'Aktif') {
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
        }); */
        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data = '';
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x'></i></a>";
            }
            if (check_role($i_menu, 4)) {
                $data .= "<a href=\"#\" onclick='hapus(\"$id\"); return false;'><i class='fa-2x ti-close text-danger ml-2'></i></a>";
            }
            return $data;
        });
        $datatables->hide('status');
        $datatables->hide('folder');
        $datatables->hide('i_menu');
        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_coa_type');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status == 't') {
                $stat = 'f';
            } else {
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat
        );
        $this->db->where('id', $id);
        $this->db->update('tr_coa_type', $data);
    }

    public function cekkode($kode)
    {
        return $this->db->query("SELECT i_coa_type FROM tr_coa_type WHERE i_coa_type ='$kode'", FALSE);
    }

    public function insert($i_code, $e_name)
    {
        $data = array(
            'i_coa_type' => $i_code,
            'e_coa_type_name' => $e_name,
        );
        $this->db->insert('tr_coa_type', $data);
    }

    public function cek_data($id)
    {
        return $this->db->query("SELECT * FROM tr_coa_type WHERE id = '$id'");
    }

    public function update($id, $i_code, $e_name)
    {
        $data = array(
            'i_coa_type' => $i_code,
            'e_coa_type_name' => $e_name,
        );
        $this->db->where('id', $id);
        $this->db->update('tr_coa_type', $data);
    }

    public function cancel($id)
    {
        $data = array(
            'f_status' => 'f',
        );
        $this->db->where('id', $id);
        $this->db->update('tr_coa_type', $data);
    }
}
/* End of file Mmaster.php */
