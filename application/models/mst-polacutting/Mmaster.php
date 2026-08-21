<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');
        $datatables->query("SELECT
                DISTINCT
                0 AS NO,
                e.e_marker_name,
                e.id as id_marker,
                a.f_marker_utama,
                d.i_product_wip,
                e_product_wipname,
                dd.i_color,
                e_color_name,
                s.e_remark AS e_size_remark,
                a.id_company,
                CASE
                    WHEN a.f_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                a.id_product_wip,
                dd.id_size
            FROM
                tr_polacutting_new a
            INNER JOIN tr_product_wip d ON (d.id = a.id_product_wip)
            INNER JOIN tr_product_base dd ON dd.id = d.id_product_base
            INNER JOIN tr_material b ON	(b.id = a.id_material)
            INNER JOIN tr_color c ON (c.i_color = dd.i_color AND c.id_company = dd.id_company)
            LEFT JOIN tr_marker e ON (e.id = a.id_marker)
            LEFT JOIN tr_size s ON s.id = dd.id_size
            WHERE
                a.id_company = '$idcompany'
            ", FALSE);

        $datatables->edit(
            'status',
            function ($data) {
                /* $id         = trim($data['i_product_wip']).'|'.trim($data['i_color']); */
                $folder = $data['folder'];
                $id_menu = $data['i_menu'];
                $status = $data['status'];
                $id = $data['id_product_wip'];
                $id_marker = $data['id_marker'];
                if ($status == 'Aktif') {
                    $warna  = 'success';
                } else {
                    $warna  = 'danger';
                }
                $data       = '';
                if (check_role($id_menu, 3)) {
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status_redaksi(\"$id\",\"$folder\", \"$id_marker\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                } else {
                    $data   .= "<span class=\"label label-$warna\">$status</span>";
                }
                return $data;
            }
        );

        $datatables->edit(
            'e_marker_name',
            function ($data) {
                $f_marker_utama = $data['f_marker_utama'];
                $e_marker_name = $data['e_marker_name'];
                if ($f_marker_utama == 't') {
                    $data   = "<span class=\"label label-default text-info font-weight-bold\"><b>$e_marker_name</b></span>";
                } else {
                    $data   = "<span class=\"label label-default text-danger font-weight-bold\"><b>$e_marker_name</b></span>";
                }
                return $data;
            }
        );

        $i_departement = $this->i_departement;
        $i_departement_mis = $this->I_DEPARTEMENT_MIS;

        $datatables->add('action', function ($data) use ($i_departement, $i_departement_mis) {
            /*$id      = $data['id'];*/
            $product = trim($data['i_product_wip']);
            $icolor  = trim($data['i_color']);
            $id_marker  = trim($data['id_marker']);
            $id_size = trim($data['id_size']);
            $i_menu  = $data['i_menu'];
            $folder  = $data['folder'];
            $id_product_wip = $data['id_product_wip'];
            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title=\"view\" onclick='show(\"$folder/cform/view/$product/$icolor/$id_marker/$id_size\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" title=\"edit\" onclick='show(\"$folder/cform/edit/$product/$icolor/$id_marker/$id_size\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
            }

            /** role generate HPP bahan baku, sementara admin only */
            if (check_role($i_menu, 11) /* && ($i_departement == $i_departement_mis) */) {
                $data .= "<a href=\"#\" title=\"Generate HPP\" onclick='callback(\"$folder/cform/generate_hpp/$id_product_wip/$id_marker\",\"#main\"); return false;'><i class='ti-reload text-danger fa-lg mr-3'></i></a>";
            }

            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('i_color');
        $datatables->hide('id_marker');
        $datatables->hide('id_company');
        $datatables->hide('id_product_wip');
        $datatables->hide('f_marker_utama');
        $datatables->hide('id_size');
        /* $datatables->hide('d_entry');
        $datatables->hide('d_update'); */

        return $datatables->generate();
    }

    public function status(/* $iproduct, $icolor,  */$id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('f_status');
        $this->db->from('tr_polacutting_new');
        $this->db->where('id_product_wip', $id);
        $this->db->limit(1, 'ASC');
        /* $this->db->where('i_product_wip', $iproduct);
        $this->db->where('i_color', $icolor); */
        $this->db->where('id_company', $idcompany);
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
        $this->db->where('id_product_wip', $id);
        /* $this->db->where('i_product_wip', $iproduct);
        $this->db->where('i_color', $icolor); */
        $this->db->where('id_company', $idcompany);
        $this->db->update('tr_polacutting_new', $data);
    }

    public function status_redaksi($id_product_wip, $id_marker)
    {
        $sql = <<<SQL
            UPDATE tr_polacutting_new
            SET f_status = NOT f_status
            WHERE id_product_wip = $id_product_wip
            AND id_marker = $id_marker
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function productwip($cari)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
            SELECT
                a.id,
                a.i_product_wip,
                initcap(e_product_wipname) AS e_product_wipname,
                a.i_color,
                initcap(e_color_name) AS e_color_name,
                s.e_remark
            FROM tr_product_wip a, tr_color b, tr_size s, tr_product_base d
            WHERE
                a.i_color = b.i_color AND a.id_company = b.id_company AND a.id_size = s.id AND a.id_product_base = d.id
                AND a.f_status = 't'
                AND a.id_company = '$idcompany'
                AND (a.i_product_wip ILIKE '%$cari%'
                     OR e_product_wipname ILIKE '%$cari%'
                     OR e_color_name ILIKE '%$cari%'
                     OR s.e_remark ILIKE '%$cari%')
            ORDER BY i_product_wip
        ", FALSE);
    }

    public function get_bisbisan($cari, $i_material)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.id,
                n_bisbisan,
                b.e_jenis_potong
            FROM
                tr_material_bisbisan a
            INNER JOIN tr_jenis_potong b ON
                (b.id = a.id_jenis_potong)
            INNER JOIN tr_material c ON
                (c.id = a.id_material)
            WHERE
                c.i_material = '$i_material'
                AND c.id_company = '$idcompany'
                AND (b.e_jenis_potong ILIKE '%$cari%')
                AND a.f_status = 't'
            ORDER BY 3,2
        ", FALSE);
    }

    public function get_type_makloon($cari)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                id,
                initcap(REPLACE (e_type_makloon_name,'MAKLOON','')) AS name
            FROM
                tr_type_makloon
            WHERE
                id_company = '$idcompany'
                AND (e_type_makloon_name ILIKE '%$cari%')
                AND f_status = 't'
            ORDER BY 2
        ", FALSE);
    }

    public function productwipref($cari, $i_product_wip, $i_color, $id_marker)
    {
        $idcompany  = $this->session->userdata('id_company');
        $colmar = $i_color.$id_marker;
        return $this->db->query("SELECT
                DISTINCT
                a.i_product_wip,
                initcap(e_product_wipname) AS e_product_wipname,
                a.i_color,
                initcap(e_color_name) AS e_color_name,
                a.id AS id_product_wip, ab.i_size, ab.e_size_name
            FROM tr_product_wip a
            INNER JOIN tr_product_base aa ON aa.id = a.id_product_base
            INNER JOIN tr_size ab ON ab.id = aa.id_size
            INNER JOIN tr_polacutting_new b ON (b.id_product_wip = a.id)
            INNER JOIN tr_color c ON (c.i_color = a.i_color AND a.id_company = c.id_company)
            WHERE a.f_status = 't'
                AND a.id_company = '$idcompany'
                AND a.i_product_wip = '$i_product_wip'
                AND a.i_color||b.id_marker <> '$colmar'
                AND (a.i_product_wip ILIKE '%$cari%'
                    OR e_product_wipname ILIKE '%$cari%'
                    OR e_color_name ILIKE '%$cari%')
            ORDER BY
                i_product_wip
        ", FALSE);
    }

    public function getdetailref($i_product_wip, $i_color, $id_marker, $id_product_wip_ref=null)
    {
        $idcompany  = $this->session->userdata('id_company');

        $where_id_product_wip = '';
        if ($id_product_wip_ref != null) {
            $where_id_product_wip = "AND a.id_product_wip = $id_product_wip_ref";
        }

        return $this->db->query("SELECT
                DISTINCT
                a.*,
                e.i_material,
                e.e_material_name,
                v_bisbisan,
                n_bisbisan,
                c.e_jenis_potong,
                a.e_bagian AS bagian,
                string_agg(trim(e_bagian_name),', ') AS gudang,
	            jsonb_agg(j.id) type_makloon_id,
                jsonb_agg(trim(COALESCE (e_type_makloon_name,''))) e_type_makloon_name,
                e_nama_group_barang,
                e.i_kode_group_barang,
                ea.i_satuan_code, ea.e_satuan_name
	            /* jsonb_agg(e_type_makloon_name) e_type_makloon_name */
            FROM
                tr_polacutting_new a
            LEFT JOIN tr_material_bisbisan b ON
                (b.id_material = a.id_material
                    AND a.id_bisbisan = b.id)
            LEFT JOIN tr_material e ON
                (e.id = a.id_material)
            LEFT JOIN tr_satuan ea ON ea.i_satuan_code = e.i_satuan_code AND ea.id_company = e.id_company
            LEFT JOIN tr_jenis_potong c ON
                (c.id = b.id_jenis_potong)
            LEFT JOIN tr_product_wip d ON
                (d.id = a.id_product_wip)
            LEFT JOIN tr_bagian_kelompokbarang h ON (h.i_kode_kelompok = e.i_kode_kelompok AND e.id_company = h.id_company)
            LEFT JOIN tr_bagian i ON (i.i_bagian = h.i_bagian AND h.id_company = i.id_company)
            LEFT JOIN (SELECT id, initcap(REPLACE (e_type_makloon_name,'MAKLOON','')) e_type_makloon_name FROM tr_type_makloon j ORDER BY id) j ON (j.id = any(a.id_type_makloon))
            LEFT JOIN tr_group_barang g ON (g.i_kode_group_barang = e.i_kode_group_barang AND e.id_company = g.id_company)
            WHERE
                a.f_status = 't'
                AND a.id_company = '$idcompany'
                AND d.i_product_wip = '$i_product_wip'
                AND d.i_color = '$i_color'
                AND a.id_marker = '$id_marker' $where_id_product_wip
            GROUP BY 1,e.i_material,e.e_material_name,n_bisbisan,c.e_jenis_potong,a.e_bagian,e_nama_group_barang, e.i_kode_group_barang, ea.i_satuan_code, ea.e_satuan_name
            ORDER BY e.i_kode_group_barang ASC, e.e_material_name ASC
        ", FALSE);
    }

    public function material($cari)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                i_material,
                e_material_name,
                b.e_satuan_name
            FROM tr_material a
            INNER JOIN tr_satuan b ON (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
            WHERE
                a.id_company = '$idcompany'
                AND
                a.f_status = 't'
                AND (i_material ILIKE '%$cari%' OR e_material_name ILIKE '%$cari%')
            ORDER BY i_material
        ", FALSE);
    }

    public function getdetailmaterial($i_material)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT i_material, d.e_nama_group_barang AS e_bagian_name/* string_agg(trim(e_bagian_name),', ') AS e_bagian_name */
            FROM tr_material a
            LEFT JOIN tr_bagian_kelompokbarang b ON (b.i_kode_kelompok = a.i_kode_kelompok AND a.id_company = b.id_company)
            LEFT JOIN tr_group_barang d ON (d.i_kode_group_barang = a.i_kode_group_barang AND a.id_company = d.id_company)
            LEFT JOIN tr_bagian c ON (c.i_bagian = b.i_bagian AND b.id_company = c.id_company)
            WHERE i_material = '$i_material' AND a.f_status = 't'
            AND a.id_company = '$idcompany'
            /* GROUP BY 1 */
        ", FALSE);
    }

    public function cekdata($iproduct, $icolor, $imaterial)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('i_product_wip, i_material, i_color');
        $this->db->from('tr_polacutting');
        $this->db->where('id_company', $idcompany);
        $this->db->where('i_product_wip', $iproduct);
        $this->db->where('i_material', $imaterial);
        $this->db->where('i_color', $icolor);
        return $this->db->get();
    }

    /* public function insertdetail($imaterial,$vtoset,$vgelar,$vset,$fbis,$iproductwip,$icolor,$n_bagibis,$bagian,$bis3,$bis4){
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'i_product_wip' => $iproductwip,
            'i_material'    => $imaterial,
            'i_color'       => $icolor,
            'v_gelar'       => $vgelar,
            'v_set'         => $vset,
            'f_bisbisan'    => $fbis,
            'v_toset'       => $vtoset,
            'n_bagibis'     => $n_bagibis,
            'id_company'    => $idcompany,
            'd_entry'       => current_datetime(),
            'bagian'        => $bagian,
            'n_bis3'        => $bis3,
            'n_bis4_5'      => $bis4,
        );
        $this->db->insert('tr_polacutting', $data);
    } */


    public function insertdetail($imaterial, $vgelar, $vset, $iproductwip, $icolor, $bagian, $bis3, $id_bisbisan, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting, $f_jahit, $f_packing, $id_marker, $f_marker_utama, $id_product_wip=null)
    {
        if ($bis3 == '') {
            $bis3 = 0;
        }
        $idcompany  = $this->session->userdata('id_company');
        $iproductwip = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproductwip' AND i_color = '$icolor' AND id_company = '$idcompany' ", FALSE)->row()->id;
        $imaterial = $this->db->query("SELECT id FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$idcompany' ", FALSE)->row()->id;

        if ($id_product_wip != null) {
            $iproductwip = $id_product_wip;
        }
        // $data = array(
        //     'id_company'        => $idcompany,
        //     'id_product_wip'    => $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproductwip' AND i_color = '$icolor' AND id_company = '$idcompany' ", FALSE)->row()->id,
        //     'id_material'       => $this->db->query("SELECT id FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$idcompany' ", FALSE)->row()->id,
        //     'e_bagian'          => $bagian,
        //     'v_gelar'           => $vgelar,
        //     'v_set'             => $vset,
        //     'v_bisbisan'        => $bis3,
        //     'id_bisbisan'       => $id_bisbisan,
        //     'f_cutting'         => $f_cutting,
        //     'f_autocutter'      => $autocutter,
        //     'f_badan'           => $badan,
        //     'f_print'           => $print,
        //     'f_bordir'          => $bordir,
        //     'f_quilting'        => $quilting

        // );
        //$this->db->insert('tr_polacutting_new', $data);

        /* $this->db->query("INSERT
        INTO tr_polacutting_new(id_company,id_product_wip,id_material,e_bagian,v_gelar,v_set,v_bisbisan,id_bisbisan,f_cutting,f_autocutter,f_badan,f_print,f_bordir,f_quilting)
        VALUES ('$idcompany','$iproductwip','$imaterial','$bagian','$vgelar','$vset','$bis3',$id_bisbisan,'$f_cutting','$autocutter','$badan','$print','$bordir','$quilting')
        "); */
        /* var_dump(to_pg_array($id_type_makloon));
        die; */


        // var_dump($id_type_makloon);
        if ($id_type_makloon === NULL || $id_type_makloon === 'NULL') {
            $id_type_makloon = "NULL";
        } else {
            $id_type_makloon = to_pg_array($id_type_makloon);
            $id_type_makloon = "ARRAY[$id_type_makloon]";
        }

        /* var_dump($id_type_makloon);
        die; */
        /* die;
        if ($id_type_makloon!== NULL || $id_type_makloon!== 'NULL') {
            echo "kesini";
        }else{
            echo "kesana";
        } */
        if ($bis3 == 'null') {
            $bis3 = 0;
        }

        $this->db->query("INSERT
        INTO tr_polacutting_new
                (id_company,id_product_wip,id_material,e_bagian,v_gelar,v_set,v_bisbisan,id_bisbisan,id_type_makloon,f_kain_utama,f_budgeting, f_jahit, f_packing, id_marker, f_marker_utama)
        VALUES ('$idcompany','$iproductwip','$imaterial','$bagian','$vgelar','$vset','$bis3',$id_bisbisan,$id_type_makloon,'$f_kain_utama','$f_budgeting', '$f_jahit', '$f_packing', '$id_marker','$f_marker_utama')
        ");
    }

    public function updatedetail($imaterial, $vtoset, $vgelar, $vset, $fbis, $iproductwip, $icolor, $n_bagibis, $bagian, $bis3, $bis4, $id_bisbisan, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting, $f_jahit, $f_packing, $id_marker, $f_marker_utama, $id_product_wip=null, $id_item=null)
    {
        if ($bis3 == '') {
            $bis3 = 0;
        }
        $id_type_makloon = "{" . to_pg_array($id_type_makloon) . "}";
        $idcompany  = $this->session->userdata('id_company');

        $_id_product_wip = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproductwip' AND i_color = '$icolor' AND id_company = '$idcompany' ", FALSE)->row()->id;
        $_id_material = $this->db->query("SELECT id FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$idcompany' ", FALSE)->row()->id;

        if ($id_product_wip != null) {
            $_id_product_wip = $id_product_wip;
        }

        $data = array(
            'id_company'        => $idcompany,
            'id_product_wip'    => $_id_product_wip,
            'id_material'       => $_id_material,
            'e_bagian'          => $bagian,
            'v_gelar'           => $vgelar,
            'v_set'             => $vset,
            'v_bisbisan'        => $bis3,
            // 'f_cutting'         => $f_cutting,
            // 'f_autocutter'      => $autocutter,
            // 'f_badan'           => $badan,
            // 'f_print'           => $print,
            // 'f_bordir'          => $bordir,
            // 'f_quilting'        => $quilting,
            'id_bisbisan'       => $id_bisbisan,
            'id_type_makloon'   => $id_type_makloon,
            'f_kain_utama'      => $f_kain_utama,
            'f_budgeting'       => $f_budgeting,
            'f_jahit'           => $f_jahit,
            'f_packing'         => $f_packing,
            'd_update'          => current_datetime(),
            'id_marker'         => $id_marker,
            'f_marker_utama'    => $f_marker_utama
        );

        if ($id_item != null) {
            $this->db->where('id', $id_item);
            $this->db->update('tr_polacutting_new', $data);
            return;
        }

        // $this->db->insert('tr_polacutting_new', $data);
        $this->insertWithConflict($data);
    }

    public function insertWithConflict($data) {
        // $conflict_column = 'id_company, id_product_wip, id_material, v_gelar, v_set, v_bisbisan, f_kain_utama, id_marker'; // Adjust based on unique constraint
        $conflict_column = 'id_company, id_product_wip, id_material, e_bagian, v_gelar, v_set, v_bisbisan, f_kain_utama, id_marker';

        $update_parts = [];
        foreach ($data as $key => $value) {
            if ($key !== 'd_update') { // Skip updating timestamps if necessary
                $update_parts[] = "$key = EXCLUDED.$key";
            }
        }
        $update_query = implode(", ", $update_parts);

        $columns = implode(", ", array_keys($data));
        $values  = implode(", ", array_fill(0, count($data), '?'));

        $sql = "INSERT INTO tr_polacutting_new ($columns) VALUES ($values)
                ON CONFLICT ($conflict_column) DO UPDATE SET $update_query";

        $this->db->query($sql, array_values($data));
        return $this->db->affected_rows();
    }

    public function insertdetailall($imaterial, $vtoset, $vgelar, $vset, $fbis, $iproductwip, $icolor, $n_bagibis, $bagian, $bis3, $bis4, $id_bisbisan, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting,$id_type_makloon, $f_kain_utama, $f_budgeting, $f_jahit, $f_packing, $id_marker,$f_marker_utama)
    {
        if ($bis3 == '') {
            $bis3 = 0;
        }

        $idcompany  = $this->session->userdata('id_company');
        $query = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproductwip' AND id_company = '$idcompany' ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                $data = array(
                    'id_company'        => $idcompany,
                    'id_product_wip'    => $key->id,
                    'id_material'       => $this->db->query("SELECT id FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$idcompany' ", FALSE)->row()->id,
                    'e_bagian'          => $bagian,
                    'v_gelar'           => $vgelar,
                    'v_set'             => $vset,
                    'v_bisbisan'        => $bis3,
                    'id_bisbisan'       => $id_bisbisan,
                    // 'f_cutting'         => $f_cutting,
                    // 'f_autocutter'      => $autocutter,
                    // 'f_badan'           => $badan,
                    // 'f_print'           => $print,
                    // 'f_bordir'          => $bordir,
                    // 'f_quilting'        => $quilting,
                    'f_jahit'           => $f_jahit,
                    'f_packing'         => $f_packing,
                );
                $this->db->insert('tr_polacutting_new', $data);
            }
        }
    }

    public function updatedetailall($imaterial, $vtoset, $vgelar, $vset, $fbis, $iproductwip, $icolor, $n_bagibis, $bagian, $bis3, $bis4, $id_bisbisan, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting, $id_marker, $f_marker_utama)
    {
        $idcompany  = $this->session->userdata('id_company');
        $id_type_makloon = "{" . to_pg_array($id_type_makloon) . "}";
        $query = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproductwip' AND id_company = '$idcompany' ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                $data = array(
                    'id_company'        => $idcompany,
                    'id_product_wip'    => $key->id,
                    'id_material'       => $this->db->query("SELECT id FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$idcompany' ", FALSE)->row()->id,
                    'e_bagian'          => $bagian,
                    'v_gelar'           => $vgelar,
                    'v_set'             => $vset,
                    'v_bisbisan'        => $bis3,
                    'id_bisbisan'       => $id_bisbisan,
                    'f_cutting'         => $f_cutting,
                    'f_autocutter'      => $autocutter,
                    'f_badan'           => $badan,
                    'f_print'           => $print,
                    'f_bordir'          => $bordir,
                    'f_quilting'        => $quilting,
                    'f_kain_utama'      => $f_kain_utama,
                    'f_budgeting'       => $f_budgeting,
                    'id_type_makloon'   => $id_type_makloon,
                    'd_update'          => current_datetime(),
                    'id_marker'         => $id_marker,
                    'f_marker_utama'    => $f_marker_utama
                );
                $this->db->insert('tr_polacutting_new', $data);
            }
        }
    }

    public function insertdetailwip($iproductwip, $imaterial, $n_quantity, $bagian, $icolor, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting)
    {


        $id_type_makloon = "{" . to_pg_array($id_type_makloon) . "}";
        $idcompany  = $this->session->userdata('id_company');
        $query = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproductwip' AND i_color = '$icolor' AND id_company = '$idcompany' ", FALSE);
        if ($query->num_rows() > 0) {
            $sql = $this->db->query("SELECT id FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$idcompany'", FALSE);
            if ($sql->num_rows() > 0) {
                $data = array(
                    'id_company'       => $idcompany,
                    'id_product_wip'   => $query->row()->id,
                    'id_material'      => $sql->row()->id,
                    'n_quantity'       => $n_quantity,
                    'bagian'           => $bagian,
                    'f_cutting'        => $f_cutting,
                    'f_autocutter'     => $autocutter,
                    'f_badan'          => $badan,
                    'f_print'          => $print,
                    'f_bordir'         => $bordir,
                    'f_quilting'       => $quilting,
                    'id_type_makloon'  => $id_type_makloon,
                    'f_kain_utama'     => $f_kain_utama,
                    'f_budgeting'      => $f_budgeting,
                );
                $this->db->insert('tr_product_wip_item', $data);
            }
        }
    }

    public function insertdetailwipall($iproductwip, $imaterial, $n_quantity, $bagian, $f_cutting, $autocutter, $badan, $print, $bordir, $quilting, $id_type_makloon, $f_kain_utama, $f_budgeting)
    {
        $idcompany  = $this->session->userdata('id_company');
        $id_type_makloon = "{" . to_pg_array($id_type_makloon) . "}";
        $query = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproductwip' AND id_company = '$idcompany' ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $sql = $this->db->query("SELECT id FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$idcompany'", FALSE);
                if ($sql->num_rows() > 0) {
                    $data = array(
                        'id_company'     => $idcompany,
                        'id_product_wip' => $row->id,
                        'id_material'    => $sql->row()->id,
                        'n_quantity'     => $n_quantity,
                        'bagian'         => $bagian,
                        'f_cutting'      => $f_cutting,
                        'f_autocutter'   => $autocutter,
                        'f_badan'        => $badan,
                        'f_print'        => $print,
                        'f_bordir'       => $bordir,
                        'f_quilting'     => $quilting,
                        'id_type_makloon' => $id_type_makloon,
                        'f_kain_utama'   => $f_kain_utama,
                        'f_budgeting'    => $f_budgeting,
                    );
                    $this->db->insert('tr_product_wip_item', $data);
                }
            }
        }
    }

    public function datawip($iproduct, $icolor, $id_marker, $id_size)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('b.i_product_wip, b.id, e_product_wipname, b.i_color, e_color_name, id_marker, e_marker_name, f_marker_utama, s.e_remark AS e_size_remark')->distinct();
        $this->db->from('tr_polacutting_new a');
        $this->db->join('tr_product_wip b', 'b.id = a.id_product_wip');
        $this->db->join('tr_product_base bb', 'bb.id = b.id_product_base');
        $this->db->join('tr_color c', 'c.i_color = bb.i_color AND bb.id_company = c.id_company');
        $this->db->join('tr_marker d', 'd.id = a.id_marker', 'left');
        $this->db->join('tr_size s', 's.id = bb.id_size', 'left');
        /*$this->db->where('a.id', $id);*/
        $this->db->where('bb.i_product_base', $iproduct);
        $this->db->where('bb.i_color', $icolor);
        $this->db->where('a.id_marker', $id_marker);
        $this->db->where('bb.id_company', $idcompany);
        $this->db->where('bb.id_size', $id_size);
        return $this->db->get();
    }

    public function checkmarkerutama($iproductwip)
    {
        return $this->db->query("SELECT * FROM tr_polacutting_new WHERE id_product_wip = '$iproductwip' AND f_marker_utama IS TRUE");
    }

    public function detail(/*$id, */$iproduct, $icolor, $id_marker, $id_size)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.*,
                a.e_bagian AS bagian,
                a.v_bisbisan AS n_bis3,
                b.i_material,
                b.e_material_name AS e_material_name,
                n_bisbisan,
                f.e_jenis_potong,
                string_agg(trim(e_bagian_name), ', ') AS gudang,
                jsonb_agg(j.id) type_makloon_id,
                jsonb_agg(initcap(j.e_type_makloon_name)) e_type_makloon_name,
                jsonb_agg(initcap(j.id||'|'||j.e_type_makloon_name)) makloon,
                e_nama_group_barang,
                a.v_ukuran,
                e_satuan_name
            FROM
                tr_polacutting_new a
            JOIN tr_material b ON
                b.id = a.id_material
            JOIN tr_product_wip c ON c.id = a.id_product_wip
            JOIN tr_product_base cc ON cc.id = c.id_product_base
            LEFT JOIN tr_material_bisbisan e ON
                e.id = a.id_bisbisan
            LEFT JOIN tr_jenis_potong f ON
                f.id = e.id_jenis_potong
            LEFT JOIN tr_satuan s ON
                s.i_satuan_code = b.i_satuan_code
                AND b.id_company = s.id_company
            LEFT JOIN tr_bagian_kelompokbarang h ON
                h.i_kode_kelompok = b.i_kode_kelompok
                AND b.id_company = h.id_company
            LEFT JOIN tr_bagian i ON
                i.i_bagian = h.i_bagian
                AND h.id_company = i.id_company
            LEFT JOIN (SELECT id, initcap(REPLACE (e_type_makloon_name,'MAKLOON','')) e_type_makloon_name FROM tr_type_makloon j ORDER BY id) j ON (j.id = any(a.id_type_makloon))
            LEFT JOIN tr_group_barang g ON (g.i_kode_group_barang = b.i_kode_group_barang AND b.id_company = g.id_company)
            WHERE
                cc.i_product_base = '$iproduct'
                AND cc.i_color = '$icolor'
                AND id_marker = '$id_marker'
                AND a.id_company = '$idcompany'
                AND cc.id_size = '$id_size'
            GROUP BY
                1,
                e_nama_group_barang,
                b.i_material,
                b.e_material_name,
                s.e_satuan_name,
                e.n_bisbisan,
                f.e_jenis_potong
            ORDER BY
                e_nama_group_barang,
                a.id");
        /** Query diubah 2022-07-13 */
        /* $this->db->select("aa.*, a.e_bagian AS bagian, a.v_bisbisan AS n_bis3, b.i_material, b.e_material_name||' - '||e_satuan_name AS e_material_name, n_bisbisan, f.e_jenis_potong,  string_agg(trim(e_bagian_name),', ') AS gudang");
        $this->db->from('tr_polacutting_new a');
        $this->db->join('tr_material b', 'b.id = a.id_material');
        $this->db->join('tr_product_wip c', 'c.id = a.id_product_wip');
        $this->db->join('tr_material_bisbisan e', 'e.id = a.id_bisbisan', 'left');
        $this->db->join('tr_jenis_potong f', 'f.id =  e.id_jenis_potong', 'left');
        $this->db->join('tr_satuan s', 's.i_satuan_code =  b.i_satuan_code AND b.id_company = s.id_company', 'left');
        $this->db->join('tr_bagian_kelompokbarang h', 'h.i_kode_kelompok = b.i_kode_kelompok AND b.id_company = h.id_company', 'left');
        $this->db->join('tr_bagian i', 'i.i_bagian = h.i_bagian AND h.id_company = i.id_company', 'left');
        $this->db->where('i_product_wip', $iproduct);
        $this->db->where('i_color', $icolor);
        $this->db->where('a.id_company', $idcompany);
        $this->db->order_by('a.id');
        $this->db->group_by('1, b.i_material, b.e_material_name, s.e_satuan_name, e.n_bisbisan, f.e_jenis_potong');
        return $this->db->get(); */
        // return $this->db->query("
        //     select a.*, a.e_bagian AS bagian, a.v_bisbisan AS n_bis3, b.i_material, b.e_material_name, n_bisbisan, f.e_jenis_potong
        //     from tr_polacutting_new a
        //     inner join tr_material b on b.id = a.id_material
        // ", FALSE);
    }

    public function delete($iproduct, $icolor, $cek='off', $id_marker=1, $id_product_wip=null)
    {
        $idcompany  = $this->session->userdata('id_company');
        if ($cek != 'on') {
            $query = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproduct' AND i_color = '$icolor' AND id_company = '$idcompany' ", FALSE);
        } else {
            $query = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproduct' /* AND i_color = '$icolor' */ AND id_company = '$idcompany' ", FALSE);
        }

        if ($id_product_wip != null) {
            $this->db->where('id_product_wip', $id_product_wip);
            $this->db->where('id_marker', $id_marker);
            $this->db->delete('tr_polacutting_new');
        } else {
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $this->db->where('id_product_wip', $row->id);
                    $this->db->where('id_marker', $id_marker);
                    $this->db->delete('tr_polacutting_new');
                }
            }
        }

        /* if($cek!='on'){

            $this->db->where('id_product_wip', $iproduct);
            $this->db->where('id_company', $idcompany);
            $this->db->delete('tr_polacutting_new');
        }else{
            $this->db->where('id_company', $idcompany);
            $this->db->delete('tr_polacutting_new');
        } */
    }

    /* public function delete($iproduct,$icolor)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('i_product_wip', $iproduct);
        $this->db->where('i_color', $icolor);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tr_polacutting');
    } */

    public function deletewip($iproduct, $icolor)
    {
        $idcompany  = $this->session->userdata('id_company');
        $query = $this->db->query("SELECT id FROM tr_product_wip WHERE i_product_wip = '$iproduct' AND i_color = '$icolor' AND id_company = '$idcompany' ", FALSE);
        if ($query->num_rows() > 0) {
            $this->db->where('id_product_wip', $query->row()->id);
            /* $this->db->where('i_color', $icolor); */
            $this->db->where('id_company', $idcompany);
            $this->db->delete('tr_product_wip_item');
        }
    }


    // EXPORT
    public function data_export()
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.id,
                upper(trim(i_product_base)) AS i_product_base,
                a.e_product_basename,
                b.e_color_name,
                s.i_size,
                f.e_nama_divisi,
                c.e_nama_kelompok,
                d.e_type_name,
                e.e_class_name,
                id_class_product,
                (select s.e_style_name from tr_style s where s.i_style = a.i_style and s.id_company = a.id_company)as series,
                (select b.e_brand_name from tr_brand b where b.i_brand = a.i_brand and b.id_company = a.id_company)as brand
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
            INNER JOIN tr_kelompok_barang c ON
                (c.i_kode_kelompok = a.i_kode_kelompok
                    AND a.id_company = c.id_company)
            INNER JOIN tr_item_type d ON
                (d.i_type_code = a.i_type_code
                    AND a.id_company = d.id_company)
            LEFT JOIN tr_class_product e ON
                (e.id = a.id_class_product)
            LEFT JOIN tr_divisi_new f ON
                (f.id = c.id_divisi)
            INNER JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.f_status = 't'
                AND a.id_company = '$idcompany'
            ORDER BY
                a.i_product_base,
                a.e_product_basename ASC
        ", FALSE);
    }


    public function get_dataheader()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
        a.id,
        a.i_material,
        a.e_material_name,
        a.i_satuan_code,
        c.e_satuan_name,
        a.i_type_code,
        b.e_type_name,
        a.i_kode_kelompok,
        e.e_nama_kelompok,
        a.i_kode_group_barang,
        g.e_nama_group_barang,
        a.i_supplier,
        f.e_supplier_name,
        to_char(a.d_entry,'dd-mm-yyyy') AS d_register,
        a.id_company
      FROM
        tr_material a
      JOIN tr_item_type b ON
        a.i_type_code = b.i_type_code AND a.id_company = b.id_company
      JOIN tr_satuan c ON
        a.i_satuan_code = c.i_satuan_code AND a.id_company = c.id_company
      JOIN tr_kelompok_barang e ON
        a.i_kode_kelompok = e.i_kode_kelompok AND a.id_company = e.id_company
      LEFT JOIN tr_supplier f ON
        a.i_supplier = f.i_supplier AND a.id_company = f.id_company
      JOIN tr_group_barang g ON
        a.i_kode_group_barang = g.i_kode_group_barang AND a.id_company = g.id_company
      WHERE
        a.f_status = 't' AND
        a.id_company = '$idcompany'
      order by a.d_entry desc nulls last, a.d_update desc nulls last, a.i_material, a.e_material_name");
    }

    public function get_datadetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.*,
                c.i_material,
                c.e_material_name,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material_konversi a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code_konversi
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_material c ON
                (c.id = a.id_material)
            WHERE
                a.id_material IN ('$id')
            ORDER BY
                c.i_material, c.e_material_name", FALSE);
    }

    public function get_datamaterial($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT DISTINCT
                a.i_material,
                a.e_material_name,
                c.e_operator,
                c.n_faktor,
                initcap(c.e_satuan_name) AS e_satuan_name_konversi,
                case when c.f_default = true then 'Ya' else 'Tidak' end as f_default,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN (SELECT
                a.id_material,
                a.e_operator,
                a.n_faktor,
                a.i_satuan_code_konversi,
                a.f_default,
                b.e_satuan_name
                FROM tr_material_konversi a
                LEFT JOIN tr_satuan b
                ON (a.i_satuan_code_konversi = i_satuan_code)) C
            ON (c.id_material = a.id)
            WHERE
                a.id IN ('$id')
                AND c.e_operator IS NOT NULL
            ORDER BY
                a.i_material, a.e_material_name", FALSE);
    }

    public function get_databisbisan($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
            SELECT a.id, a.id_jenis_potong, a.id_material, a.e_material_name,
            a.n_bisbisan , a.v_lebar_kain_awal, b.n_hilang_lebar, v_lebar_kain_akhir , v_jumlah_roll,
            b.n_tambah_panjang , n_panjang_bis, v_panjang_bis , b.e_jenis_potong,
            c.i_material
            from tr_material_bisbisan a
            inner join tr_jenis_potong b on (a.id_jenis_potong = b.id)
            LEFT JOIN tr_material c ON (c.id = a.id_material)
            where a.id_material IN ('$id') and a.f_status = 't' and a.id_company = '$idcompany'
            order by c.i_material, a.e_material_name
        ", FALSE);
    }

    public function data_export_redaksi()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
            SELECT c.id as IDBarang_system , c.i_product_wip, c.e_product_wipname , e.e_color_name, s2.i_size, d.id as IDMaterial_system, d.i_material, d.e_material_name,
            gb.e_nama_group_barang , gb.i_kode_group_barang ,
            b.e_bagian, b.v_gelar, b.v_set, f.n_bisbisan, b.v_bisbisan, f.id_jenis_potong || '.' || g.e_jenis_potong as jenis_potong, f.v_lebar_kain_awal,
            f.v_panjang_bis as v_panjang_bis_bahan, COALESCE(b.v_bisbisan / NULLIF (f.v_panjang_bis,0),
            0) AS v_panjang_bis_produk,
            ((1 /  NULLIF (b.v_set,0)) * b.v_gelar) + COALESCE(b.v_bisbisan /  NULLIF (f.v_panjang_bis,0),
            0) AS total, s.e_satuan_name ,
            coalesce(string_agg(e_type_makloon_name, ', '), '') as e_type_makloon_name
            from tr_product_wip c
            INNER JOIN tr_polacutting_new b on (b.id_product_wip = c.id)
            INNER JOIN tr_material d on (b.id_material = d.id AND b.id_company = d.id_company)
            inner join tr_satuan s on (d.i_satuan_code = s.i_satuan_code and d.id_company = s.id_company)
            INNER JOIN tr_color e on (c.i_color = e.i_color AND c.id_company = e.id_company)
            inner join tr_group_barang gb on (d.i_kode_group_barang = gb.i_kode_group_barang AND d.id_company = gb.id_company )
            LEFT JOIN tr_material_bisbisan f ON (f.id_material = b.id_material and f.id = b.id_bisbisan)
            left join tr_jenis_potong g on (f.id_jenis_potong = g.id)
            LEFT JOIN (SELECT id, initcap(REPLACE (e_type_makloon_name,'MAKLOON','')) e_type_makloon_name FROM tr_type_makloon j ORDER BY id) j ON (j.id = any(b.id_type_makloon))
            INNER JOIN tr_size s2 ON s2.id = c.id_size
            where c.id_company = '$idcompany' and c.f_status = true
            group by 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15, 16, 17, 18, 19,20, 21
            order by c.i_product_wip, e.e_color_name, gb.i_kode_group_barang
        ", FALSE);
    }

    public function data_export_panel()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
            SELECT c.i_product_wip , c.e_product_wipname , d.e_color_name , e.i_material , e.e_material_name, s.i_size,
            a.i_panel , a.bagian , a.n_qty_penyusun , n_panjang_cm, n_lebar_cm, n_panjang_gelar, n_lebar_gelar, n_hasil_gelar, n_qty_per_gelar, n_efficiency,
            case when f_print = true then 'Ya' else 'Tidak' end as print, case when f_bordir = true then 'Ya' else 'Tidak' end as bordir,   g.e_style_name as e_series_name
            from tm_panel_item a
            inner join tm_panel b on (a.id_product_wip = b.id_product_wip)
            inner join tr_product_wip c on (a.id_product_wip = c.id)
            INNER JOIN tr_color d on (c.i_color = d.i_color AND c.id_company = d.id_company)
            INNER JOIN tr_material e on (a.id_material = e.id AND b.id_company = e.id_company)
            inner join tr_style g on (c.i_style = g.i_style and c.id_company = g.id_company)
            INNER JOIN tr_size s ON s.id = c.id_size
            where b.id_company = '$idcompany' and a.f_status = true
            order by 1,2,3, 5 asc;
        ", FALSE);
    }


    public function data_export_gabungan()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query(
            "WITH cte as (
                SELECT DISTINCT c.id as id_product_wip, d.id as id_material, c.i_product_wip, c.e_product_wipname , e.e_color_name, s.i_size, d.i_material, d.e_material_name,
                (b.v_gelar * 100)::numeric as v_gelar, b.v_set, g.e_style_name, CASE WHEN t.f_cutting = TRUE THEN 'Ya' ELSE null END AS note_cutting,
                m.e_marker_name, b.id_marker
                from tr_product_wip c
                INNER JOIN tr_polacutting_new b on (b.id_product_wip = c.id)
                INNER JOIN tr_material d on (b.id_material = d.id AND b.id_company = d.id_company)
                INNER JOIN tr_color e on (c.i_color = e.i_color AND c.id_company = e.id_company)
                inner join tr_style g on (c.i_style = g.i_style and c.id_company = g.id_company)
                INNER JOIN tr_size s ON s.id = c.id_size
                LEFT JOIN tr_type_makloon t ON (t.id = ANY(b.id_type_makloon))
                LEFT JOIN tr_marker m ON (m.id = b.id_marker)
                where c.id_company = '$idcompany' and c.f_status = true and d.i_kode_group_barang = 'GRB0001'
                and b.v_gelar <> 0 AND b.v_bisbisan <= 0 AND d.i_material NOT ILIKE 'BIS%'
                /*and c.i_product_wip = 'DGG4412' and d.i_material = 'KAI0878'
                group by 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15, 16, 17, 18, 19,20*/
                order by c.i_product_wip, e.e_color_name, d.i_material
            )
            SELECT a.*, b.i_panel, b.bagian , b.n_qty_penyusun, b.n_panjang_gelar , b.n_hasil_gelar, b.n_panjang_cm , b.n_lebar_cm, note_cutting
            from cte a
            left join tm_panel_item b on (a.id_product_wip = b.id_product_wip
                and a.id_material = b.id_material and b.f_status = true
                and a.v_gelar = b.n_panjang_gelar and a.v_set = b.n_hasil_gelar AND b.id_marker = a.id_marker)
            order by i_product_wip, e_color_name, i_size, i_material , bagian
        ", FALSE);
    }

    public function data_export_template($id_marker=null, $id_company=null)
    {
        $default_company = $this->session->userdata('id_company');
        if ($id_company != null) {
            $default_company = $id_company;
        }

        $default_marker = 1;
        $default_marker = null;

        if ($id_marker != null) {
            $default_marker = $id_marker;
        }
        $sql = <<<SQL
            SELECT DISTINCT ON (a.id)
                w.i_product_wip, w.e_product_wipname, c.e_color_name, s2.i_size, m.i_material, m.e_material_name, s.e_satuan_name,
            a.id AS id_redaksi, a.id_company, a.id_product_wip, a.id_material, a.e_bagian, a.v_gelar, a.v_set, a.v_bisbisan, a.id_bisbisan,
            a.f_status, a.d_entry,
            /* a.f_cutting, */
            CASE WHEN t.id IS NOT NULL THEN TRUE ELSE FALSE END AS f_cutting,
            a.id_type_makloon,
            a.f_kain_utama, a.f_budgeting, a.f_status_kirim_produksi, id_marker, a.f_marker_utama, a.f_jahit, a.f_packing, mm.e_marker_name
            FROM tr_polacutting_new a
            INNER JOIN tr_product_wip w ON w.id = a.id_product_wip
            INNER JOIN tr_product_base y ON y.id = w.id_product_base
            INNER JOIN tr_color c ON c.i_color = y.i_color AND c.id_company = y.id_company
            INNER JOIN tr_material m ON m.id = a.id_material AND m.id_company = a.id_company
            INNER JOIN tr_satuan s ON s.i_satuan_code = m.i_satuan_code AND s.id_company = m.id_company
            INNER JOIN tr_size s2 ON s2.id = w.id_size
            LEFT JOIN tr_marker mm on (mm.id = a.id_marker)
            LEFT JOIN tr_type_makloon t ON t.id = ANY (a.id_type_makloon) AND t.e_type_makloon_name ILIKE '%cutting%'
            WHERE /* id_marker = $default_marker AND */ a.id_company = '$default_company'
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product($id_company)
    {
        $sql = <<<SQL
            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.i_size, d.e_size_name
            FROM tr_product_base a
            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
            INNER JOIN tr_size d ON d.id = a.id_size
            WHERE a.id_company = $id_company
            ORDER BY 2 ASC, 4 ASC, 6 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_material($id_company, $asArray=false)
    {
        $sql = <<<SQL
           SELECT a.id AS id_material,
                a.i_material,
                a.e_material_name,
                b.e_nama_group_barang,
                a.i_satuan_code
            FROM tr_material a
            INNER JOIN tr_group_barang b ON b.i_kode_group_barang = a.i_kode_group_barang AND b.id_company = a.id_company
            WHERE a.i_kode_group_barang IN ('GRB0001', 'GRB0004', 'GRB0005', 'GRB0006', 'GRB0007')
            AND a.id_company = $id_company AND a.f_status = 't'
            ORDER BY 2 ASC
        SQL;

        if ($asArray) {
            /** tanpa nama group barang */
            $sql = <<<SQL
                WITH CTE AS ($sql)
                SELECT id_material, i_material, e_material_name, i_satuan_code
                FROM CTE
            SQL;
            $query = $this->db->query($sql);
            return $query->result_array();
        }

        return $this->db->query($sql);
    }

    public function get_list_bisbisan($id_company)
    {
        $sql = <<<SQL
            SELECT a.id AS id_bisbisan, c.id AS id_material, c.e_material_name, b.e_jenis_potong, n_bisbisan, v_lebar_kain_awal
            FROM tr_material_bisbisan a
            INNER JOIN tr_jenis_potong b ON b.id = a.id_jenis_potong
            INNER JOIN tr_material c ON c.id = a.id_material
            WHERE a.id_company = $id_company and a.f_status = 't';
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_makloon($id_company)
    {
        $sql = <<<SQL
                SELECT id AS id_type_makloon, i_type_makloon, e_type_makloon_name
                FROM tr_type_makloon WHERE id_company = $id_company AND f_status = 't'
        SQL;

        return $this->db->query($sql);
    }

    public function upload_redaksi($data_upload, $id_company)
    {
        /** delete first */
        foreach ($data_upload as $data) {
            $v_bisbisan = 0;
            if (@$data['v_bisbisan'] && $data['v_bisbisan'] != '') {
                $v_bisbisan = $data['v_bisbisan'];
            }

            $id_product_wip = $data['id_product_wip'];
            $id_material = $data['id_material'];
            $e_bagian = $data['e_bagian'];
            $v_gelar = $data['v_gelar'];
            $v_set = $data['v_set'];
            $id_bisbisan = $data['id_bisbisan'];
            $v_bisbisan = $v_bisbisan;
            $id_type_makloon = $data['id_type_makloon'];
            $f_kain_utama = $data['f_kain_utama'] == 't' ? "'t'" : "'f'";
            $f_budgeting = $data['f_budgeting'] == 't' ? "'t'" : "'f'";
            $f_jahit = $data['f_jahit'] == 't' ? "'t'" : "'f'";
            $f_packing = $data['f_packing'] == 't' ? "'t'" : "'f'";
            $f_cutting = "'t'";
            $f_status_kirim_produksi = "'t'";
            // $id_marker = 1;
            $id_marker = $data['e_marker'];
            if (strval($id_marker) == '') {
                $id_marker = 1;
            }
            // $f_marker_utama = "'f'";
            $f_marker_utama = $data['f_marker_utama'] == 't' ? "'t'" : "'f'";

            $sql = <<<SQL
                DELETE FROM tr_polacutting_new 
                WHERE id_product_wip = $id_product_wip AND id_material = $id_material AND trim(e_bagian) = trim('$e_bagian') AND v_gelar = $v_gelar AND v_set = v_set 
                AND id_marker=$id_marker
            SQL;

            $this->db->query($sql);
        }

        $sql_insert = 'INSERT INTO produksi.tr_polacutting_new (
            id_company, id_product_wip, id_material, e_bagian, v_gelar, v_set,
            v_bisbisan, id_bisbisan,
            f_cutting, id_type_makloon, f_kain_utama,
            f_budgeting, f_status_kirim_produksi, id_marker, f_marker_utama,
            f_jahit, f_packing
        ) ';
        // $sql_conflict = 'ON CONFLICT (id_company, id_product_wip, id_material, e_bagian, v_gelar, v_set, id_bisbisan, v_bisbisan, f_kain_utama, f_budgeting, id_marker, f_jahit, f_packing)';
        // $sql_conflict = 'ON CONFLICT (id_company, id_product_wip, id_material, v_gelar, v_set, v_bisbisan, f_kain_utama, id_marker) ';
        $sql_conflict = 'ON CONFLICT (id_company, id_product_wip, id_material, e_bagian, v_gelar, v_set, v_bisbisan, f_kain_utama, id_marker)';
        $sql_conflict .= 'DO UPDATE SET f_status=TRUE, d_update=NOW(), id_bisbisan=EXCLUDED.id_bisbisan, v_bisbisan=EXCLUDED.v_bisbisan, id_type_makloon=EXCLUDED.id_type_makloon, f_kain_utama=EXCLUDED.f_kain_utama, f_budgeting=EXCLUDED.f_budgeting, f_jahit=EXCLUDED.f_jahit, f_packing=EXCLUDED.f_packing, f_marker_utama=EXCLUDED.f_marker_utama;';

        /** single insert */
        foreach ($data_upload as $data) {
            $v_bisbisan = 0;
            if (@$data['v_bisbisan'] && $data['v_bisbisan'] != '') {
                $v_bisbisan = $data['v_bisbisan'];
            }

            $id_product_wip = $data['id_product_wip'];
            $id_material = $data['id_material'];
            $e_bagian = $data['e_bagian'];
            $v_gelar = $data['v_gelar'];
            $v_set = $data['v_set'];
            $id_bisbisan = $data['id_bisbisan'];
            $v_bisbisan = $v_bisbisan;
            $id_type_makloon = $data['id_type_makloon'];
            $f_kain_utama = $data['f_kain_utama'] == 't' ? "'t'" : "'f'";
            $f_budgeting = $data['f_budgeting'] == 't' ? "'t'" : "'f'";
            $f_jahit = $data['f_jahit'] == 't' ? "'t'" : "'f'";
            $f_packing = $data['f_packing'] == 't' ? "'t'" : "'f'";
            $f_cutting = "'t'";
            $f_status_kirim_produksi = "'t'";
            // $id_marker = 1;
            $id_marker = $data['e_marker'];
            if (strval($id_marker) == '') {
                $id_marker = 1;
            }
            // $f_marker_utama = "'f'";
            $f_marker_utama = $data['f_marker_utama'] == 't' ? "'t'" : "'f'";

            $value = "($id_company, $id_product_wip, $id_material, '$e_bagian', $v_gelar, $v_set, $v_bisbisan, $id_bisbisan, $f_cutting, '$id_type_makloon', $f_kain_utama,
                $f_budgeting, $f_status_kirim_produksi, $id_marker, $f_marker_utama, $f_jahit, $f_packing)";

            $sql = <<<SQL
                $sql_insert VALUES $value $sql_conflict
            SQL;

            $this->db->query($sql);

            /** aksi default set semua marker utama as false
             *  jika data upload ada marker utama, maka update semua panel sebagai marker utama
             * 
            */
            $sql = "UPDATE tr_polacutting_new SET f_marker_utama = 'f' WHERE id_product_wip = $id_product_wip AND id_marker = $id_marker";
            $this->db->query($sql);
            if ($f_marker_utama == "'t'") {
                $sql = "UPDATE tr_polacutting_new SET f_marker_utama = 't' WHERE id_product_wip = $id_product_wip AND id_marker = $id_marker";
                $this->db->query($sql);
            }
        }

        /** batch insert */
        // $values = [];
        // foreach ($data_upload as $data) {
        //     $id_product_wip = $data['id_product_wip'];
        //     $id_material = $data['id_material'];
        //     $e_bagian = $data['e_bagian'];
        //     $v_gelar = $data['v_gelar'];
        //     $v_set = $data['v_set'];
        //     $id_bisbisan = $data['id_bisbisan'];
        //     $v_bisbisan = $data['v_bisbisan'];
        //     $id_type_makloon = $data['id_type_makloon'];
        //     $f_kain_utama = $data['f_kain_utama'] == '' ? "'f'" : "'t'";
        //     $f_budgeting = $data['f_budgeting'] == '' ? "'f'" : "'t'";
        //     $f_jahit = $data['f_jahit'] == '' ? "'f'" : "'t'";
        //     $f_packing = $data['f_packing'] == '' ? "'f'" : "'t'";
        //     $f_cutting = "'t'";
        //     $f_status_kirim_produksi = "'t'";
        //     $id_marker = 1;
        //     $f_marker_utama = "'t'";

        //     $value = "($id_company, $id_product_wip, $id_material, '$e_bagian', $v_gelar, $v_set, $v_bisbisan, $id_bisbisan, $f_cutting, '$id_type_makloon', $f_kain_utama,
        //         $f_budgeting, $f_status_kirim_produksi, $id_marker, $f_marker_utama, $f_jahit, $f_packing)";
        //     $values[] = $value;
        // }

        // $sql = $sql_insert;
        // $sql .= "VALUES " . join(", ", $values);
        // $sql .= $sql_conflict;

        // return $this->db->query($sql);
    }

    public function get_id_product($i_product, $e_warna, $e_size)
	{
		$sql = <<<SQL
            SELECT b.id AS id_product_wip
            FROM tr_product_base a
            INNER JOIN tr_product_wip b on b.id_product_base = a.id
            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
            INNER JOIN tr_size d ON d.id = a.id_size
            WHERE a.i_product_base = '$i_product' AND c.e_color_name = '$e_warna' AND d.e_size = '$e_size'
        SQL;

		return $this->db->query($sql);
	}

    public function delete_item_detail($id)
    {
        $sql = <<<SQL
            DELETE FROM tr_polacutting_new WHERE id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function update_f_marker_utama($id_product_wip, $id_marker, $f_marker_utama)
    {
        if ($f_marker_utama == 't') {
            $sql = <<<SQL
                UPDATE tr_polacutting_new SET f_marker_utama = 't' WHERE id_product_wip = $id_product_wip AND id_marker = $id_marker
            SQL;
        } else {
            $sql = <<<SQL
                UPDATE tr_polacutting_new SET f_marker_utama = 'f' WHERE id_product_wip = $id_product_wip AND id_marker = $id_marker
            SQL;
        }
        return $this->db->query($sql);
    }

    public function get_list_product_base_wip($q='')
    {
        $sql = <<<SQL
            SELECT a.id, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, b.id AS id_product_wip
            FROM tr_product_base a
            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
            INNER JOIN tr_size d ON d.id = a.id_size
            WHERE a.f_status = 't' AND b.f_status = 't'
                AND a.id_company = $this->id_company
                AND (
                    a.i_product_base ILIKE '%$q%' OR a.e_product_basename ILIKE '%$q%' OR c.e_color_name ILIKE '%$q%' OR d.e_size_name ILIKE '%$q%'
                    OR CONCAT(a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name) ILIKE '%$q%'
                )
            ORDER BY a.i_product_base ASC
            LIMIT 200
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_marker($q='')
    {
        $sql = <<<SQL
            SELECT id, e_marker_name
            FROM tr_marker
            WHERE f_status = 't' AND e_marker_name ILIKE '%$q%'
            ORDER BY e_marker_name ASC
        SQL;

        return $this->db->query($sql);
    }

    public function set_marker_utama_non_aktif($id_company, $id_product)
    {
        $sql = <<<SQL
            UPDATE tr_polacutting_new SET f_marker_utama = 'f' WHERE id_company = $id_company
            AND id_product_wip = $id_product
        SQL;

        return $this->db->query($sql);
    }

    public function delete_redaksi_by_product_wip($id_company, $id_product, $id_marker)
    {
        $sql = <<<SQL
            DELETE FROM tr_polacutting_new WHERE id_company = $id_company AND id_product_wip = $id_product AND id_marker = $id_marker
        SQL;

        return $this->db->query($sql);
    }

    public function delete_panel_by_product_wip($id_product, $id_marker)
    {
        $sql = <<<SQL
            DELETE FROM tm_panel_item WHERE id_product_wip = $id_product AND id_marker = $id_marker
        SQL;

        return $this->db->query($sql);
    }

    public function upload_redaksi_rnd($param=[], $id_company)
    {
        $sql_insert = 'INSERT INTO produksi.tr_polacutting_new (
            id_company, id_product_wip, id_material, e_bagian, v_gelar, v_set,
            v_bisbisan, id_bisbisan,
            f_cutting, id_type_makloon, f_kain_utama,
            f_budgeting, f_status_kirim_produksi, id_marker, f_marker_utama,
            f_jahit, f_packing
        ) ';

        // $sql_conflict = 'ON CONFLICT (id_company, id_product_wip, id_material, v_gelar, v_set, v_bisbisan, f_kain_utama, id_marker) ';
        $sql_conflict = 'ON CONFLICT (id_company, id_product_wip, id_material, e_bagian, v_gelar, v_set, v_bisbisan, f_kain_utama, id_marker)';
        $sql_conflict .= 'DO UPDATE SET f_status=TRUE, d_update=NOW(), id_bisbisan=EXCLUDED.id_bisbisan, v_bisbisan=EXCLUDED.v_bisbisan, id_type_makloon=EXCLUDED.id_type_makloon, f_kain_utama=EXCLUDED.f_kain_utama, f_budgeting=EXCLUDED.f_budgeting, f_jahit=EXCLUDED.f_jahit, f_packing=EXCLUDED.f_packing;';

        /** single insert */
        $id_product_wip = $param['id_product_wip'];
        $id_material = $param['id_material'];
        $e_bagian = $param['e_bagian'];
        $v_gelar = $param['v_gelar'];
        $v_set = $param['v_set'];
        $id_bisbisan = @$param['id_bisbisan'] ?? 'null';
        $v_bisbisan = $param['v_bisbisan'];
        $id_type_makloon = $param['id_type_makloon'];
        $f_kain_utama = $param['f_kain_utama'];  
        $f_budgeting = $param['f_budgeting'];
        $f_jahit = $param['f_jahit'];
        $f_packing = $param['f_packing'];
        $f_cutting = "t";
        $f_status_kirim_produksi = "t";
        $id_marker = $param['id_marker'];
        $f_marker_utama = $param['f_marker_utama'];        

        $value = "($id_company, $id_product_wip, $id_material, '$e_bagian', $v_gelar, $v_set, $v_bisbisan, $id_bisbisan, '$f_cutting', '$id_type_makloon', '$f_kain_utama',
            '$f_budgeting', '$f_status_kirim_produksi', $id_marker, '$f_marker_utama', '$f_jahit', '$f_packing')";

        $sql = <<<SQL
            $sql_insert VALUES $value $sql_conflict
        SQL;

        $this->db->query($sql);
    }

    public function insert_update_header_panel($id_product, $e_remark='', $id_company, $id_marker)
    {
        $sql = <<<SQL
            SELECT setval('produksi.tm_panel_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_panel), 1), false);
            INSERT INTO tm_panel (
                id_company, id_product_wip, e_remark, d_entry, id_marker
            ) VALUES (
                $id_company, $id_product, '$e_remark', NOW(), $id_marker
            )
            ON CONFLICT (id_product_wip, id_marker, id_company)
            DO UPDATE SET d_update = NOW(), e_remark = '$e_remark'
        SQL;

        return $this->db->query($sql);
    }

    public function insert_item_panel(
        $id_product_wip,
        $id_material,
        $bagian,
        $e_remark,
        $i_panel,
        $n_qty_penyusun,
        $n_panjang_cm,
        $n_lebar_cm,
        $f_status, $f_print, $f_bordir,
        $n_panjang_gelar, $n_lebar_gelar, $n_hasil_gelar, $n_qty_per_gelar, $n_efficiency,
        $f_khusus_pengadaan, $id_marker
    )
    {
        $sql = <<<SQL
            INSERT into tm_panel_item (
                id_product_wip, id_material, bagian, e_remark,
                i_panel, n_qty_penyusun, n_panjang_cm, n_lebar_cm,
                f_status, f_print, f_bordir,
                n_panjang_gelar, n_lebar_gelar, n_hasil_gelar, n_qty_per_gelar, n_efficiency,
                f_khusus_pengadaan, id_marker
            )
            VALUES (
                $id_product_wip, $id_material, '$bagian', '$e_remark',
                '$i_panel', $n_qty_penyusun, $n_panjang_cm, $n_lebar_cm,
                '$f_status', '$f_print', '$f_bordir',
                $n_panjang_gelar, $n_lebar_gelar, $n_hasil_gelar, $n_qty_per_gelar, $n_efficiency,
                '$f_khusus_pengadaan', $id_marker
            )
        SQL;

        return $this->db->query($sql);
    }

    public function generate_hpp($id_product_wip, $id_marker, $id_process='null')
    {
        $default_date = date('Y-m-01');

        $i_document = $this->generate_nomor_dokumen();

        $sql = <<<SQL
            WITH DATE_PRODUCT AS (
                SELECT DISTINCT ON (b.id)
                    b.id,
                    /* COALESCE(c.d_update::date, a.d_daftar::date, to_char(now(), 'YYYY-MM-DD')::date) d_register */
                    now()::date AS d_register
                FROM tr_product_base a
                INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                INNER JOIN tr_polacutting_new c ON c.id_product_wip = b.id
                WHERE a.f_status = 't' AND b.f_status = 't' AND c.f_status = 't'
                    AND b.id = $id_product_wip
                ORDER BY 1, 2 DESC
            ),
            BTB AS (
                SELECT d.id_company,
                    concat(COALESCE(a.d_faktur_supplier, d.d_sj_supplier,a.d_nota, d.d_btb),' ',to_char(COALESCE (a.d_entry,d.d_entry),'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    m.id AS id_material, m.i_satuan_code, v_harga_fix, d.id AS id_btb
                FROM tm_btb d
                INNER JOIN tm_btb_item c ON (c.id_btb = d.id)
                INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                INNER JOIN tr_material m ON (m.i_material = c.i_material AND c.id_company = m.id_company)
                LEFT JOIN tm_notabtb_item b ON (b.id_btb = c.id_btb AND b.i_material = c.i_material)
                LEFT JOIN tm_notabtb a ON (a.id = b.id_nota AND d.i_status = '6'),
                LATERAL (
                    SELECT COALESCE (
                                CASE
                                    WHEN e_operator = '/' THEN COALESCE(v_price_manual, c.v_price, 1) / NULLIF (n_faktor,0)
                                    ELSE COALESCE(v_price_manual, c.v_price) * NULLIF (n_faktor,0)
                                END
                            ,0) AS v_harga_fix
                ) n2
                WHERE d.id_company = $this->id_company
                        AND coalesce(d.i_status, a.i_status) IN ('6','11','12')
                        /* AND COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb) <= '$default_date' */
                        AND COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb) <= (SELECT d_register FROM date_product)
            ),
            HARGA_SUPPLIER AS (
                SELECT DISTINCT ON (a.i_supplier, a.i_material)
                    a.id_company, a.d_entry, c.id AS id_material, a.i_satuan_konversi, /*a.v_price, */n2.v_harga_fix,  c.i_satuan_code,
                    a.id AS id_supplier_materialprice
                FROM tr_supplier_materialprice a
                INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company
                INNER JOIN tr_material c ON c.i_material = a.i_material AND c.id_company = a.id_company
                INNER JOIN tr_material_konversi d ON d.id_material = c.id AND d.i_satuan_code_konversi = a.i_satuan_konversi,
                LATERAL (
                    SELECT COALESCE (
                                CASE
                                    WHEN e_operator = '/' THEN a.v_price / NULLIF (n_faktor,0)
                                    ELSE a.v_price * NULLIF (n_faktor,0)
                                END
                            ,0) AS v_harga_fix
                ) n2
                WHERE a.id_company = $this->id_company /* AND a.f_status = 't' */
                    AND d_akhir IS NULL AND i_status = '6'
                    /* AND c.i_satuan_code <> a.i_satuan_konversi */
                    AND d_berlaku <= (SELECT d_register FROM date_product)
                    ORDER BY a.i_supplier, a.i_material, a.d_berlaku DESC, a.d_entry DESC
            )
            , HARGA_FIX AS (
                SELECT DISTINCT ON (id_material)
                    a.id_material, COALESCE(a.d_entry, b.d_entry) d_entry, COALESCE (a.v_harga_fix, b.v_harga_fix, 0) AS v_price, a.i_satuan_code,
                    a.id_btb, b.id_supplier_materialprice
                FROM BTB a
                LEFT JOIN HARGA_SUPPLIER b ON b.id_material = a.id_material
                ORDER BY id_material, d_entry DESC
            )
            , QUERY AS (
                SELECT a.id_product_wip, a.id_material, COALESCE(b.i_satuan_code, '') i_satuan_code, v_gelar, v_set, COALESCE(b.v_price, 0) v_price,
                    (1/nullif(a.v_set, 0) * v_gelar) * COALESCE(b.v_price, 0)  AS v_price_hpp,
                    b.id_btb, b.id_supplier_materialprice
                FROM tr_polacutting_new a
                LEFT JOIN HARGA_FIX b ON b.id_material = a.id_material
                WHERE id_product_wip = $id_product_wip AND id_marker = $id_marker AND f_status = 't' AND a.f_budgeting = 't'
            )
            , INSERT_HEADER AS (
                INSERT INTO tr_hpp_redaksi (
                    id_company, i_document, d_document, id_product_wip, id_marker, v_price, d_entry, id_process
                )
                SELECT DISTINCT $this->id_company AS id_company, '$i_document' AS i_document, NOW()::date AS d_document, id_product_wip, $id_marker AS id_marker,
                    v_price_header, NOW()::timestamp d_entry, '$id_process'
                FROM QUERY a
                CROSS JOIN (
                    SELECT sum(v_price_hpp) v_price_header
                    FROM QUERY
                ) b
                RETURNING *
            )
            , INSERT_ITEM AS (
                INSERT INTO tr_hpp_redaksi_item (
                    id_document, id_material, i_satuan, v_gelar, v_set, v_price, id_document_ref_btb, id_document_ref_supplier_materialprice
                )
                SELECT
                    (SELECT id FROM INSERT_HEADER),
                    id_material, i_satuan_code, v_gelar, v_set, v_price, id_btb, id_supplier_materialprice
                FROM QUERY a
                RETURNING *
            )
            SELECT * FROM INSERT_ITEM
        SQL;

        return $this->db->query($sql);
    }

    public function generate_nomor_dokumen()
    {
        /* contoh format dari user
        074/CV KGH/COST CONTROL/8/2025
        */
        /** sequence urutan */
        $kode1 = sprintf('%04d', 1);

        /** short company */
        $kode2 = $this->get_company('short');

        /** static */
        $kode3 = 'COST CONTROL';

        /** periode bulan */
        $kode4 = sprintf('%02d', date('m'));

        /** periode tahun */
        $kode5 = date('Y');

        $sql = <<<SQL
            SELECT MAX(
                CASE
                    WHEN part ~ '^[0-9]+$' THEN part::int
                    ELSE 0
                END
            ) AS count
            FROM (
                SELECT SUBSTRING(i_document FROM '^[^/]+') AS part
                FROM tr_hpp_redaksi
                WHERE id_company = $this->id_company
            ) t;
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        $generated = sprintf('%06d', $count) . "/$kode2/$kode3/$kode4/$kode5" ;

        return $generated;
    }

    public function get_company($column='*')
    {
        $sql = <<<SQL
            SELECT $column FROM public.company WHERE id = $this->id_company
        SQL;
        $query = $this->db->query($sql);

        if ($column != '*') {
            return $query->row()->$column;
        }

        return $query->row();
    }

    public function generate_hpp_all_process($id_process=null)
    {
        // all redaksi with marker
        $sql = <<<SQL
            SELECT DISTINCT a.id_product_wip, a.id_marker
            FROM tr_polacutting_new a
            INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
            WHERE a.id_company = $this->id_company
            AND a.f_status = 't' AND a.f_budgeting = 't';
        SQL;
        $query = $this->db->query($sql);

        // temp table for monitoring
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $id_product_wip = $row->id_product_wip;
                $id_marker = $row->id_marker;

                // generate hpp for each redaksi
                $this->generate_hpp($id_product_wip, $id_marker, $id_process);
            }
        }
    }

    public function generate_hpp_all_monitoring($id_process)
    {
        $sql = <<<SQL
            SELECT * FROM produksi.tm_monitoring_process WHERE id_process = '$id_process';
        SQL;

        return $this->db->query($sql);

    }

    public function generate_hpp_all_process_get_total_row()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT DISTINCT a.id_product_wip, a.id_marker
                FROM tr_polacutting_new a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                WHERE a.id_company = $this->id_company
                AND a.f_status = 't' AND a.f_budgeting = 't'
            )
            SELECT count(*) AS count FROM cte
        SQL;

        $query = $this->db->query($sql);
        return $query->row()->count ?? 0;
    }

}
/* End of file Mmaster.php */

