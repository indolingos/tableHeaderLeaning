<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $search='')
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $id_company = $this->session->userdata('id_company');
        $sql = <<<SQL
                    SELECT DISTINCT
                        a.id_product_base, b.i_product_base, b.e_product_basename, d.e_color_name, e.i_size, f.i_type_makloon, f.e_type_makloon_name, h.id_product_spb,
                        '$search' as search,
                        '$i_menu' as i_menu,
                        '$folder' as folder
                    FROM tr_product_base_mapping_makloon a
                    INNER JOIN tr_product_base b ON b.id = a.id_product_base
                    INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company
                    LEFT JOIN tr_size e ON e.id = b.id_size
                    INNER JOIN tr_type_makloon f on f.id = a.id_type_makloon
                    INNER JOIN (
                        SELECT a.id, a.id_company, 'tr_product_base' as tabel_name, i_product_base||' - '||e_product_basename||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') as text
                        FROM tr_product_base a
                        INNER JOIN tr_color b ON (
                            b.i_color = a.i_color AND a.id_company = b.id_company
                        )
                        LEFT JOIN tr_size s ON s.id = a.id_size
                        WHERE a.id_company <> '$id_company' AND a.f_status = 't'
                        UNION ALL
                        SELECT a.id, a.id_company, 'tr_material' as tabel_name, i_material||' - '||e_material_name as text
                        FROM tr_material a
                        WHERE a.id_company <> '$id_company' AND a.f_status = 't'
                        /* UNION ALL
                        SELECT a.id, b.id_company, 'tm_panel_item' as tabel_name, a.i_panel || ' - ' || e_product_wipname||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') || coalesce('['||m.e_marker_name||']', '') as text
                        FROM tm_panel_item a
                        inner join tr_product_wip b on b.id = a.id_product_wip
                        INNER JOIN tr_color c ON (
                            c.i_color = b.i_color AND c.id_company = b.id_company
                        )
                        LEFT JOIN tr_size s ON s.id = b.id_size
                        LEFT JOIN tr_marker m on m.id = a.id_marker
                        WHERE b.id_company <> '$id_company' AND a.f_status = 't' */
                        ORDER BY 2,3
                    ) g on (g.id = a.id_product_customer and g.id_company = a.id_company_customer and g.tabel_name = a.e_tabel_name)
                    LEFT JOIN (
                        SELECT distinct a.id_product as id_product_spb, a.id_company
                        FROM tm_spb_item a
                        INNER JOIN tm_spb b on b.id = a.id_document
                        WHERE b.id_company = $id_company and b.f_jasa = 't' and b.i_status in ('1','2','3','6') and b.id_referensi_makloon is not null
                    ) h on (h.id_product_spb = a.id_product_base and h.id_company = a.id_company)
                    WHERE b.id_company = '$id_company' AND g.text ilike '%$search%'
                    ORDER BY 1 DESC
        SQL;
        $datatables->query($sql, FALSE);
        // $datatables->edit('f_status', function ($data) {
        //     $id         = trim($data['id']);
        //     $folder     = $data['folder'];
        //     $id_menu    = $data['i_menu'];
        //     $status     = $data['f_status'];
        //     $text = 'Tidak Aktif';
        //     $warna = 'danger';
        //     if ($status == 't') {
        //         $text = 'Aktif';
        //         $warna = 'success';
        //     }

        //     $data    = '';
        //     if (check_role($id_menu, 3)) {
        //         $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$text</span></a>";
        //     } else {
        //         $data   .= "<span class=\"label label-$warna\">$text</span>";
        //     }
        //     return $data;

        // });

        $datatables->add('action', function ($data) {
            $id = trim($data['id_product_base']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $id_product_spb = $data['id_product_spb'];
            $search = encrypt_url($data['search']);
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$search/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if (check_role($i_menu, 3) && $id_product_spb == null) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/$search/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
            }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id_product_spb');
        $datatables->hide('search');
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

    public function get_product($cari, $limit = null, $page = null)
    {
        $limitquery = '';
        if($limit != null && $page != null) {
            $offset = ($page > 1) ? $limit * ($page - 1) : 0;
            $limitquery = "LIMIT $limit OFFSET $offset";
        }
        return $this->db->query(
            "SELECT a.id, i_product_base||' - '||e_product_basename||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') as text
            FROM tr_product_base a
            INNER JOIN tr_color b ON (
                b.i_color = a.i_color AND a.id_company = b.id_company
            )
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE a.id_company = '$this->id_company' AND (
                i_product_base ilike '%$cari%'
                OR e_product_basename ilike '%$cari%'
                OR e_color_name ilike '%$cari%'
            ) AND a.f_status = 't' AND a.f_jasa = 't'
            ORDER BY 2
            $limitquery
        "
        );
    }

    public function get_product_customer($cari, $id_company_customer, $id_type_makloon, $id_product_base = null, $limit = null, $page = null)
    {
        $id_company = $this->session->userdata('id_company');

        $where_id_product_base = '';
        $where_id_product_base_panel = '';
        if($id_product_base != '') {
            $where_id_product_base = "AND c.id_product_base <> $id_product_base";
            $where_id_product_base_panel = "AND cc.id_product_base <> $id_product_base";
        }

        $limitquery = '';
        if($limit != null && $page != null) {
            $offset = ($page > 1) ? $limit * ($page - 1) : 0;
            $limitquery = "LIMIT $limit OFFSET $offset";
        }
        return $this->db->query(
            "SELECT a.id, 'tr_product_base' as tabel_name, i_product_base||' - '||e_product_basename||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') as text
            FROM tr_product_base a
            INNER JOIN tr_color b ON (
                b.i_color = a.i_color AND a.id_company = b.id_company
            )
            LEFT JOIN tr_size s ON s.id = a.id_size
            LEFT JOIN tr_product_base_mapping_makloon c ON c.id_product_customer = a.id AND c.id_company_customer = a.id_company AND c.e_tabel_name = 'tr_product_base' AND c.id_company = $id_company AND c.id_type_makloon = $id_type_makloon $where_id_product_base
            WHERE a.id_company = '$id_company_customer' AND (
                i_product_base ilike '%$cari%'
                OR e_product_basename ilike '%$cari%'
                OR e_color_name ilike '%$cari%'
            ) AND a.f_status = 't' AND c.id IS NULL
            UNION ALL
            SELECT a.id, 'tr_material' as tabel_name, i_material||' - '||e_material_name as text
            FROM tr_material a
            LEFT JOIN tr_product_base_mapping_makloon c ON c.id_product_customer = a.id AND c.id_company_customer = a.id_company AND c.e_tabel_name = 'tr_material' AND c.id_company = $id_company AND c.id_type_makloon = $id_type_makloon $where_id_product_base
            WHERE a.id_company = '$id_company_customer' AND (
                i_material ilike '%$cari%'
                OR e_material_name ilike '%$cari%'
            ) AND a.f_status = 't' AND c.id IS NULL
            /*UNION ALL
            SELECT a.id, 'tm_panel_item' as tabel_name, a.i_panel || ' - ' || e_product_wipname||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') || coalesce(' ['||m.e_marker_name||']', '') as text
            FROM tm_panel_item a
            inner join tr_product_wip b on b.id = a.id_product_wip
            INNER JOIN tr_color c ON (
                c.i_color = b.i_color AND c.id_company = b.id_company
            )
            LEFT JOIN tr_size s ON s.id = b.id_size
            LEFT JOIN tr_marker m on m.id = a.id_marker
            LEFT JOIN tr_product_base_mapping_makloon cc ON cc.id_product_customer = a.id AND cc.id_company_customer = b.id_company AND cc.e_tabel_name = 'tm_panel_item' AND cc.id_company = $id_company $where_id_product_base_panel
            WHERE b.id_company = '$id_company_customer' AND (
                a.i_panel ilike '%$cari%'
            ) AND a.f_status = 't' AND cc.id IS NULL*/
            ORDER BY 2,3
            $limitquery
        "
        );
    }

    public function get_company($cari)
    {
        return $this->db->query(
            "SELECT a.id, short||' - '||name as text
            FROM public.company a
            WHERE a.id <> '$this->id_company' AND (
                short ilike '%$cari%'
                OR name ilike '%$cari%'
            ) AND f_status = 't' AND f_jasa = 'f' and a.id <> 0 and a.i_apps = '2'
            ORDER BY 2
        "
        );
    }

    public function get_type_makloon($cari)
    {
        return $this->db->query(
            "SELECT a.id, i_type_makloon||' - '||e_type_makloon_name as text
            FROM tr_type_makloon a
            WHERE a.id_company = '$this->id_company' AND (
                i_type_makloon ilike '%$cari%'
                OR e_type_makloon_name ilike '%$cari%'
            ) AND f_status = 't'
            ORDER BY 2
        "
        );
    }

    public function delete_all($id_product_base)
    {
        $this->db->where('id_product_base', $id_product_base);
        $this->db->where('id_company', $this->id_company);
        $this->db->delete('produksi.tr_product_base_mapping_makloon');
    }

    public function insert_header($id_product_base, $id_type_makloon, $id_company, $id_product_customer, $id_company_customer, $e_tabel_name)
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tr_product_base_mapping_makloon');
        $id = $this->db->get()->row()->id + 1;

        $data = [
            'id' => $id,
            'id_product_base' => $id_product_base,
            'id_type_makloon' => $id_type_makloon,
            'id_company' => $id_company,
            'id_product_customer' => $id_product_customer,
            'id_company_customer' => $id_company_customer,
            'e_tabel_name' => $e_tabel_name
        ];

        $this->db->insert('tr_product_base_mapping_makloon', $data);
        return $id;
    }

    public function update_header($id, $id_product_base, $id_type_makloon, $id_company, $id_product_customer, $id_company_customer, $e_tabel_name)
    {
        $data = [
            'id_product_base' => $id_product_base,
            'id_type_makloon' => $id_type_makloon,
            'id_company' => $id_company,
            'id_product_customer' => $id_product_customer,
            'id_company_customer' => $id_company_customer,
            'e_tabel_name' => $e_tabel_name
        ];

        $this->db->where('id', $id);
        $this->db->update('tr_product_base_mapping_makloon', $data);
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
                a.*, b.i_product_base||' - '||b.e_product_basename||' '||coalesce('['||d.e_color_name||']', '')||' '||coalesce('('||e.i_size||')', '') as text_product_header, f.text as text_product_item, aa.short||' - '||aa.name as text_company, bb.i_type_makloon||' - '||bb.e_type_makloon_name as text_type_makloon
            FROM tr_product_base_mapping_makloon a
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company
            LEFT JOIN tr_size e ON e.id = b.id_size
            INNER JOIN (
                SELECT a.id, a.id_company, 'tr_product_base' as tabel_name, i_product_base||' - '||e_product_basename||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') as text
                FROM tr_product_base a
                INNER JOIN tr_color b ON (
                    b.i_color = a.i_color AND a.id_company = b.id_company
                )
                LEFT JOIN tr_size s ON s.id = a.id_size
                WHERE a.id_company <> '$this->id_company' AND a.f_status = 't'
                UNION ALL
                SELECT a.id, a.id_company, 'tr_material' as tabel_name, i_material||' - '||e_material_name as text
                FROM tr_material a
                WHERE a.id_company <> '$this->id_company' AND a.f_status = 't'
                /* UNION ALL
                SELECT a.id, b.id_company, 'tm_panel_item' as tabel_name, a.i_panel || ' - ' || e_product_wipname||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') || coalesce('['||m.e_marker_name||']', '') as text
                FROM tm_panel_item a
                inner join tr_product_wip b on b.id = a.id_product_wip
                INNER JOIN tr_color c ON (
                    c.i_color = b.i_color AND c.id_company = b.id_company
                )
                LEFT JOIN tr_size s ON s.id = b.id_size
                LEFT JOIN tr_marker m on m.id = a.id_marker
                WHERE b.id_company <> '$this->id_company' AND a.f_status = 't' */
                ORDER BY 2,3
            ) f on (f.id = a.id_product_customer and f.id_company = a.id_company_customer and f.tabel_name = a.e_tabel_name)
            INNER JOIN public.company aa on aa.id = a.id_company_customer
            inner join tr_type_makloon bb on bb.id = a.id_type_makloon
            WHERE a.id_product_base = '$id' and a.id_company = $this->id_company
        SQL;

        return $this->db->query($sql);
    }

    public function validate_mapping_product($id_product_base)
    {
        $sql = "SELECT a.*, b.i_product_base, b.e_product_basename
                FROM tr_product_base_mapping_makloon a
                INNER JOIN tr_product_base b on b.id = a.id_product_base
                WHERE a.id_product_base = '$id_product_base'";

        return $this->db->query($sql);
    }

    public function data_product($id_company, $jenis_barang) {
        $where = '';
        if($jenis_barang != '') {
            if ($jenis_barang == 'BB_BP') {
                $where = "WHERE x.tabel_name = 'tr_material';";
            }else{
                $where = "WHERE x.tabel_name = 'tr_product_base';";
            }
        }
        return $this->db->query(
            "SELECT * FROM (
                SELECT a.id, cp.short, 'tr_product_base' as tabel_name, a.i_product_base AS i_product_customer, concat(a.e_product_basename,' ~ ',b.e_color_name, ' ~ ',s.e_size_name) as e_product_name_customer, bb.i_product_base AS i_product, bb.e_product_basename||' ~ '||d.e_color_name||' ~ '||ss.e_size_name as e_product_name
                FROM tr_product_base a
                INNER JOIN public.company cp ON (cp.id = a.id_company)
                INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
                LEFT JOIN tr_size s ON s.id = a.id_size
                LEFT JOIN tr_product_base_mapping_makloon c ON c.id_product_customer = a.id AND c.id_company_customer = a.id_company AND c.e_tabel_name = 'tr_product_base' AND c.id_company = $this->id_company
                LEFT JOIN tr_product_base bb ON (bb.id = c.id_product_base)
                LEFT JOIN tr_color d ON (d.i_color = bb.i_color AND bb.id_company = d.id_company)
                LEFT JOIN tr_size ss ON (ss.id = bb.id_size)
                WHERE a.id_company = '$id_company' AND a.f_status = 't' AND c.id IS NULL
                UNION ALL
                SELECT a.id, cp.short, 'tr_material' as tabel_name, i_material AS i_product_customer, e_material_name as e_product_name_customer, i_product_base AS i_product, e_product_basename||' ~ '||e_color_name||' ~ '||e_size_name as e_product_name
                FROM tr_material a
                INNER JOIN public.company cp ON (cp.id = a.id_company)
                LEFT JOIN tr_product_base_mapping_makloon c ON (c.id_product_customer = a.id AND c.id_company_customer = a.id_company AND c.e_tabel_name = 'tr_material' AND c.id_company = $this->id_company)
                LEFT JOIN tr_product_base b ON (b.id = c.id_product_base)
                LEFT JOIN tr_color d ON (d.i_color = b.i_color AND b.id_company = d.id_company)
                LEFT JOIN tr_size s ON (s.id = b.id_size)
                WHERE a.id_company = '$id_company' AND a.f_status = 't'
                ORDER BY 6 NULLS LAST
            ) AS x
            $where;
        ");
    }

}

/* End of file Mmaster.php */
