<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $id_company = $this->session->userdata('id_company');
        $sql = <<<SQL
                    SELECT 
                        a.id, a.i_sl_ekspedisi, a.e_sl_ekspedisi, a.e_sl_ekspedisi_city, b.n_area, a.f_sl_ekspedisi_active,
                        '$i_menu' as i_menu, 
                        '$folder' as folder,
                        a.d_entry
                    FROM tr_sl_ekspedisi a
                    INNER JOIN (
                        SELECT id_sl_ekspedisi, count(id_area) AS n_area
                        FROM tr_sl_ekspedisi_item 
                        GROUP BY id_sl_ekspedisi
                    ) b ON b.id_sl_ekspedisi = a.id
                    WHERE a.id_company = '$id_company'
                    ORDER BY a.d_entry DESC
        SQL;
        $datatables->query($sql, FALSE);
        $datatables->edit('f_sl_ekspedisi_active', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $status     = $data['f_sl_ekspedisi_active'];
            $text = 'Tidak Aktif';
            $warna = 'danger';
            if ($status == 't') {
                $text = 'Aktif';
                $warna = 'success';
            }

            $data    = '';
            if (check_role($id_menu, 3)) {
                $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$text</span></a>";
            } else {
                $data   .= "<span class=\"label label-$warna\">$text</span>";
            }
            return $data;

        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data = '';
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
        $datatables->hide('d_entry');
        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_sl_ekspedisi_active');
        $this->db->from('tr_sl_ekspedisi');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row    = $query->row();
            $status = $row->f_sl_ekspedisi_active;
            if ($status == 't') {
                $stat = 'f';
            } else {
                $stat = 't';
            }
        }
        $data = array(
            'f_sl_ekspedisi_active' => $stat,
            'd_update' => 'now()'
        );
        $this->db->where('id', $id);
        $this->db->update('tr_sl_ekspedisi', $data);
    }

    public function insert_header($i_sl_ekspedisi, $e_sl_ekspedisi, $e_sl_ekspedisi_address, $e_sl_ekspedisi_city, $e_sl_ekspedisi_phone, $e_sl_ekspedisi_fax, $id_company) 
    {
        $data = [
            'i_sl_ekspedisi' => $i_sl_ekspedisi,
            'e_sl_ekspedisi' => $e_sl_ekspedisi,
            'e_sl_ekspedisi_address' => $e_sl_ekspedisi_address,
            'e_sl_ekspedisi_city' => $e_sl_ekspedisi_city,
            'e_sl_ekspedisi_phone' => $e_sl_ekspedisi_phone,
            'e_sl_ekspedisi_fax' => $e_sl_ekspedisi_fax,
            'id_company' => $id_company,
            'd_entry' => 'now()'
        ];

        $this->db->insert('tr_sl_ekspedisi', $data);
    }

    public function update_header($id, $i_sl_ekspedisi, $e_sl_ekspedisi, $e_sl_ekspedisi_address, $e_sl_ekspedisi_city, $e_sl_ekspedisi_phone, $e_sl_ekspedisi_fax, $id_company) 
    {
        $data = [
            'i_sl_ekspedisi' => $i_sl_ekspedisi,
            'e_sl_ekspedisi' => $e_sl_ekspedisi,
            'e_sl_ekspedisi_address' => $e_sl_ekspedisi_address,
            'e_sl_ekspedisi_city' => $e_sl_ekspedisi_city,
            'e_sl_ekspedisi_phone' => $e_sl_ekspedisi_phone,
            'e_sl_ekspedisi_fax' => $e_sl_ekspedisi_fax,
            'id_company' => $id_company,
            'd_update' => 'now()'
        ];

        $this->db->where('id', $id);
        $this->db->update('tr_sl_ekspedisi', $data);
    }

    public function insert_item($id_sl_ekspedisi, $id_area)
    {
        $data = [
            'id_sl_ekspedisi' => $id_sl_ekspedisi,
            'id_area' => $id_area
        ];

        $this->db->insert('tr_sl_ekspedisi_item', $data);
    }

    public function delete_detail($id_sl_ekspedisi)
    {
        $this->db->where('id_sl_ekspedisi', $id_sl_ekspedisi);
        $this->db->delete('tr_sl_ekspedisi_item');
    }

    public function get_area($id_area)
    {
        $sql = "SELECT * FROM tr_area WHERE id = '$id_area'";

        return $this->db->query($sql);
    }

    public function get_area_all($q)
    {
        $sql = "SELECT * FROM tr_area WHERE e_area ILIKE '%$q%' AND f_status = 't' ORDER BY e_area ASC";

        return $this->db->query($sql);
    }

    public function get_data_header($id)
    {
        $sql = <<<SQL
            SELECT 
                a.*
            FROM tr_sl_ekspedisi a
            WHERE a.id = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail($id_sl_ekspedisi)
    {
        $sql = <<<SQL
            SELECT 
                a.*, b.i_area, b.e_area
            FROM tr_sl_ekspedisi_item a
            INNER JOIN tr_area b ON b.id = a.id_area
            WHERE a.id_sl_ekspedisi = '$id_sl_ekspedisi'
        SQL;

        return $this->db->query($sql);
    }

    public function validate_area($area)
    {
        $sql = "SELECT a.*, b.i_sl_ekspedisi, b.e_sl_ekspedisiname
                FROM tr_sl_ekspedisi a
                INNER JOIN tr_area b on b.id = a.id_area
                WHERE b.id = '$area' AND a.f_sl_ekspedisi_active = 't'";

        return $this->db->query($sql);
    }
    
}

/* End of file Mmaster.php */