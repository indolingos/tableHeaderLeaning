<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT id, i_bank, e_bank_name, '$i_menu' AS i_menu
            FROM tr_bank a
            WHERE f_status = TRUE 
            ORDER BY id"
        );
        // $datatables->edit('status', function ($data) {
        //     $id         = trim($data['id']);
        //     $id_menu    = $data['i_menu'];
        //     $status     = $data['status'];
        //     if ($status == 'Aktif') {
        //         $warna = 'success';
        //     } else {
        //         $warna = 'danger';
        //     }
        //     $data    = '';
        //     if (check_role($id_menu, 3)) {
        //         $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"mst-bank\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
        //     } else {
        //         $data   .= "<span class=\"label label-$warna\">$status</span>";
        //     }
        //     return $data;
        // });

        $datatables->add('action', function ($data) {
            $ibank = trim($data['id']);
            $i_menu = $data['i_menu'];
            $data = '';
            /* if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"mst-bank/cform/view/$ibank/\",\"#main\"); return false;'><i class='ti-eye fa-2x text-success mr-2'></i></a>";
            } */
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"mst-bank/cform/edit/$ibank/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x'></i></a>";
            }
            if (check_role($i_menu, 4)) {
                $data .= "<a href=\"#\" onclick='status(\"$ibank\",\"mst-bank\"); return false;'><i class='fa-2x ti-close text-danger ml-2'></i></a>";
            }
            return $data;
        });
        $datatables->hide('i_menu');
        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_bank');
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
        $this->db->update('tr_bank', $data);
    }

    public function cek_data($id)
    {
        return $this->db->query("SELECT * FROM tr_bank WHERE id = '$id'");
    }

    public function get_jenisbank($cari)
    {
        return $this->db->query("SELECT * FROM tr_jenis_bank WHERE (i_jenis like '%$cari%' or e_jenis_name like '%$cari%') ORDER BY i_jenis", FALSE);
    }

    public function cekkode($kode)
    {
        return $this->db->query("SELECT i_bank FROM tr_bank WHERE i_bank ='$kode'", FALSE);
    }

    public function insert($ibank, $ebankname)
    {
        $data = array(
            'i_bank' => $ibank,
            'e_bank_name' => $ebankname,
        );
        $this->db->insert('tr_bank', $data);
    }

    public function update($id, $ibank, $ebankname)
    {
        $data = array(
            'i_bank' => $ibank,
            'e_bank_name' => $ebankname,
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bank', $data);
    }
}

/* End of file Mmaster.php */