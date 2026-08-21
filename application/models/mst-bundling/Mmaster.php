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
                        a.id, b.i_product_base, b.e_product_basename, d.e_color_name, e.i_size, c.n_qty_item, a.f_status,
                        '$i_menu' as i_menu, 
                        '$folder' as folder,
                        a.d_entry
                    FROM tr_product_bundling a
                    INNER JOIN tr_product_base b ON b.id = a.id_product_base
                    INNER JOIN (
                        SELECT id_product_bundling, count(id) AS n_qty_item
                        FROM tr_product_bundling_item 
                        GROUP BY id_product_bundling
                    ) c ON c.id_product_bundling = a.id
                    INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
                    INNER JOIN tr_size e ON e.id = b.id_size 
                    WHERE b.id_company = '$id_company'
                    ORDER BY a.d_entry DESC
        SQL;
        $datatables->query($sql, FALSE);
        $datatables->edit('f_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $status     = $data['f_status'];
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
        $this->db->select('f_status');
        $this->db->from('tr_product_bundling');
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
            'f_status' => $stat,
            'd_update' => 'now()'
        );
        $this->db->where('id', $id);
        $this->db->update('tr_product_bundling', $data);
    }

    public function get_product($cari)
    {
        return $this->db->query(
            "SELECT a.id, i_product_base||' - '||e_product_basename||' '||e_color_name||' ('||i_size||')' as text
            FROM tr_product_base a
            INNER JOIN tr_color b ON (
                b.i_color = a.i_color AND a.id_company = b.id_company
            )
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE a.id_company = '$this->id_company' AND (
                i_product_base ilike '%$cari%' 
                OR e_product_basename ilike '%$cari%'
                OR e_color_name ilike '%$cari%'
            )
            ORDER BY 2
        "
        );
    }

    public function insert_header($id_product_base, $e_remark='', $id_company) 
    {
        $data = [
            'id_product_base' => $id_product_base,
            'e_remark' => $e_remark,
            'id_company' => $id_company
        ];

        $this->db->insert('tr_product_bundling', $data);
    }

    public function update_header($id, $id_product_base, $e_remark='', $id_company) 
    {
        $data = [
            'id_product_base' => $id_product_base,
            'e_remark' => $e_remark,
            'id_company' => $id_company
        ];

        $this->db->where('id', $id);
        $this->db->update('tr_product_bundling', $data);
    }

    public function insert_item($id_product_bundling, $id_product_base, $n_qty, $e_remark='')
    {
        $data = [
            'id_product_bundling' => $id_product_bundling,
            'id_product_base' => $id_product_base,
            'n_qty' => $n_qty,
            'e_remark' => $e_remark
        ];

        $this->db->insert('tr_product_bundling_item', $data);
    }

    public function delete_detail($id_product_bundling)
    {
        $this->db->where('id_product_bundling', $id_product_bundling);
        $this->db->delete('tr_product_bundling_item');
    }

    public function get_product_base($id_product_base)
    {
        $sql = "SELECT * FROM tr_product_base WHERE id = '$id_product_base'";

        return $this->db->query($sql);
    }

    public function get_data_header($id)
    {
        $sql = <<<SQL
            SELECT 
                a.*, b.i_product_base, b.e_product_basename, d.e_color_name, e.i_size
            FROM tr_product_bundling a
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
            INNER JOIN tr_size e ON e.id = b.id_size 
            WHERE a.id = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail($id_product_bundling)
    {
        $sql = <<<SQL
            SELECT 
                a.*, b.i_product_base, b.e_product_basename, d.e_color_name, e.i_size
            FROM tr_product_bundling_item a
            INNER JOIN tr_product_base b ON b.id = a.id_product_base                
            INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
            INNER JOIN tr_size e ON e.id = b.id_size 
            WHERE a.id_product_bundling = '$id_product_bundling'
        SQL;

        return $this->db->query($sql);
    }

    public function validate_bundling_product($id_product_base)
    {
        $sql = "SELECT a.*, b.i_product_base, b.e_product_basename
                FROM tr_product_bundling a
                INNER JOIN tr_product_base b on b.id = a.id_product_base
                WHERE a.id_product_base = '$id_product_base' AND a.f_status = 't'";

        return $this->db->query($sql);
    }
    
}

/* End of file Mmaster.php */