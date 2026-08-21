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
            "SELECT a.id AS NO, a.id, c.e_provinsi, b.e_kota, a.i_kode, a.e_kecamatan,
                CASE
                    WHEN a.f_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                a.f_status,
                $i_menu AS i_menu,
                '$folder' AS folder
            FROM tr_kecamatan a
            INNER JOIN tr_kota b ON (b.id = a.id_kota)
            INNER JOIN tr_provinsi c ON (c.id = b.id_provinsi)
            ORDER BY 4, 3"
        );

        $datatables->edit('status', function ($data) {
            $id         = trim($data['id']);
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
        });

        $datatables->add('action', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $i_menu     = $data['i_menu'];
            $f_status   = $data['f_status'];
            $data       = '';
            /* if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='text-success ti-eye fa-2x mr-2'></i></a>";
            } */
            if (check_role($i_menu, 3) && $f_status == 't') {
                $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x ml-2'></i></a>";
            }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id');
        $datatables->hide('f_status');

        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_kecamatan');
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
        $this->db->update('tr_kecamatan', $data);
    }

    public function get_kota($provinsi, $cari)
    {
        $this->db->select('*');
        $this->db->from('tr_kota');
        $this->db->where('id_provinsi', $provinsi);
        $this->db->where('f_status', 't');

        if (!empty($cari)) {
            $this->db->group_start();
            $this->db->where("e_kota ILIKE '%{$cari}%'", NULL, FALSE);
            $this->db->or_where("i_kode ILIKE '%{$cari}%'", NULL, FALSE);
            $this->db->group_end();
        }

        return $this->db->get();
    }

    public function cek_kode($kode)
    {
        $this->db->select('*');
        $this->db->from('tr_kecamatan');
        $this->db->where('i_kode', $kode);
        return $this->db->get();
    }

    public function cek_data($id)
    {
        $this->db->select('a.*, b.e_kota');
        $this->db->from('tr_kecamatan a');
        $this->db->join('tr_kota b','b.id = a.id_kota', 'inner');
        $this->db->where('a.id', $id);
        return $this->db->get();
    }

    public function insert($kode_kecamatan, $nama_kecamatan, $kota, $provinsi)
    {
        $data = array(
            'i_kode' => $kode_kecamatan,
            'id_provinsi' => $provinsi,
            'id_kota' => $kota,
            'i_kode_id' => $kode_kecamatan,
            'e_kecamatan' => $nama_kecamatan,
        );
        $this->db->insert('tr_kecamatan', $data);
    }

    public function update($id, $kode_kecamatan, $nama_kecamatan, $kota, $provinsi)
    {
        $data = array(
            'i_kode' => $kode_kecamatan,
            'id_provinsi' => $provinsi,
            'id_kota' => $kota,
            'i_kode_id' => $kode_kecamatan,
            'e_kecamatan' => $nama_kecamatan,
        );
        $this->db->where('id', $id);
        $this->db->update('tr_kecamatan', $data);
    }
}

/* End of file Mmaster.php */