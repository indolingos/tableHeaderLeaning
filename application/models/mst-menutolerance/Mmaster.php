<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function menu()
    {
        /* return $this->db->query("SELECT DISTINCT i_menu, e_menu
            FROM public.tm_menu a
            WHERE a.f_status = 't' AND e_folder <> '#' AND a.i_menu not in (SELECT i_menu FROM produksi.tm_menu_tolerance)
            ORDER BY 2 ASC
        ", false); */

        return $this->db->query("WITH RECURSIVE menu_tree AS (
            SELECT
                a.i_menu,
                a.e_menu,
                a.i_parent,
                a.e_menu::text AS menu_path
            FROM public.tm_menu a
            WHERE COALESCE(a.i_parent, '0') = '0'

            UNION ALL

            SELECT
                c.i_menu,
                c.e_menu,
                c.i_parent,
                mt.menu_path || ' > ' || c.e_menu
            FROM public.tm_menu c
            JOIN menu_tree mt
                ON c.i_parent = mt.i_menu
        )
        SELECT DISTINCT
            mt.i_menu,
            mt.menu_path e_menu
        FROM menu_tree mt
        WHERE mt.i_menu NOT IN (
            SELECT i_menu
            FROM produksi.tm_menu_tolerance
        )
        AND EXISTS (
            SELECT 1
            FROM public.tm_menu m
            WHERE m.i_menu = mt.i_menu
            AND m.f_status = 't'
            AND m.e_folder <> '#'
        )
        ORDER BY mt.menu_path;", false);
    }

    public function get_reference_types($q = null)
    {
        $where = '';
        if ($q) {
            $where = "WHERE e_name LIKE '%$q%'";
        }
        return $this->db->query("SELECT i_code, e_name, e_table_name, f_fill_reference FROM produksi.tr_tolerance_reference_type $where ORDER BY e_name ASC", false);
    }

    public function get_reference($table, $q = null)
    {
        $column_name = ($table != '') ? strtolower(substr($table, 3)) : '';
        $i_code = 'i_' . $column_name;
        $e_name = 'e_' . $column_name . '_name';
        $where = '';
        if ($q) {
            $where = "AND ($i_code ILIKE '%$q%' OR $e_name ILIKE '%$q%')";
        }
        return $this->db->query("SELECT id, $i_code as i_code, $e_name as e_name FROM $table WHERE f_status = 't' and id_company = $this->id_company $where order by $e_name ASC", false);
    }

    public function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                0 AS NO,
                a.id,
                a.i_menu,
                b.e_menu,
                a.e_remark,
                CASE WHEN a.f_status = TRUE THEN 'Aktif' ELSE 'Tidak Aktif' END AS status,
                '$i_menu' AS i_menu_current_folder,
                '$folder' AS folder
            FROM
                produksi.tm_menu_tolerance a
            INNER JOIN public.tm_menu b ON (b.i_menu = a.i_menu)
            ORDER BY
                a.id DESC
        ", FALSE);

        $datatables->edit('status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu_current_folder'];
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
            $id     = trim($data['id']);
            $folder = $data['folder'];
            $i_menu = $data['i_menu_current_folder'];
            $data   = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt text-info'></i></a>";
            }
            return $data;
        });

        $datatables->hide('i_menu_current_folder');
        $datatables->hide('id');
        $datatables->hide('folder');

        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('produksi.tm_menu_tolerance');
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
        $this->db->update('produksi.tm_menu_tolerance', $data);
    }

    public function insert_header($i_menu, $e_remark)
    {
        $data = array(
            'i_menu'    => $i_menu,
            'e_remark'  => $e_remark,
        );
        $this->db->insert('produksi.tm_menu_tolerance', $data);
        return $this->db->insert_id();
    }

    public function insert_item($id_header, $n_priority, $e_reference_type, $id_reference, $e_tolerance_type, $n_tolerance)
    {
        $data = array(
            'id_header'        => $id_header,
            'n_priority'       => $n_priority,
            'e_reference_type' => $e_reference_type,
            'id_reference'     => ($id_reference != '') ? $id_reference : null,
            'e_tolerance_type' => $e_tolerance_type,
            'n_tolerance'      => $n_tolerance,
        );
        $this->db->insert('produksi.tm_menu_tolerance_item', $data);
    }

    public function get_header($id)
    {
        $this->db->select('a.*, b.e_menu');
        $this->db->from('produksi.tm_menu_tolerance a');
        $this->db->join('public.tm_menu b', 'b.i_menu = a.i_menu', 'inner');
        $this->db->where('a.id', $id);
        return $this->db->get();
    }

    public function get_items($id_header)
    {
        $this->db->select("a.*, b.e_name as reference_type_name, b.e_table_name, b.f_fill_reference, c.reference_name");
        $this->db->from('produksi.tm_menu_tolerance_item a');
        $this->db->join('produksi.tr_tolerance_reference_type b', 'b.i_code = a.e_reference_type', 'left');
        $this->db->join("(
            select id as id_reference, concat(i_type_makloon, ' - ', e_type_makloon_name) as reference_name, 'tr_type_makloon'::text as e_table_name FROM produksi.tr_type_makloon
            union all
            select id as id_reference, concat(i_supplier, ' - ', e_supplier_name) as reference_name, 'tr_supplier'::text as e_table_name FROM produksi.tr_supplier
        ) c", "b.e_table_name = c.e_table_name AND c.id_reference = a.id_reference", 'left');
        $this->db->where('a.id_header', $id_header);
        $this->db->order_by('a.n_priority', 'ASC');
        return $this->db->get();
    }

    public function update_header($id, $e_remark)
    {
        $data = array(
            'e_remark'  => $e_remark,
            'd_update'  => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('produksi.tm_menu_tolerance', $data);
    }

    public function delete_items($id_header)
    {
        $this->db->where('id_header', $id_header);
        $this->db->delete('produksi.tm_menu_tolerance_item');
    }
}
/* End of file Mmaster.php */
