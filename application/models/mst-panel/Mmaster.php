<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $dfrom, $dto)
    {
        $idcompany = $this->session->userdata('id_company');
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH cte AS (
                SELECT id_product_wip, id_marker, count(b.id) AS jml FROM tm_panel_item a
                LEFT JOIN tm_stb_cutting_item_new b ON (b.id_panel_item = a.id)
                GROUP BY 1,2
                ORDER BY 1,2
            )
            SELECT
                a.id as no,
                a.id,
                a.id_product_wip,
                a.id_marker,
                d.e_marker_name,
                CONCAT(c.i_product_wip,' - ',c.e_product_wipname) as i_product_wip,
                b.e_color_name,
                s.e_remark AS e_size_remark,
                a.e_remark,
                CASE WHEN coalesce(bb.jml,0) > 0 THEN 'Sudah Ada Transaksi' ELSE 'Belum Ada Transaksi' END AS status,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder
                FROM tm_panel a
                INNER JOIN tr_product_wip c ON c.id = a.id_product_wip
                INNER JOIN tr_product_base cc ON cc.id = c.id_product_base 
                INNER JOIN tr_color b ON (b.i_color = cc.i_color AND b.id_company = cc.id_company)
                INNER JOIN tr_marker d ON (d.id = a.id_marker)
                LEFT JOIN tr_size s ON s.id = cc.id_size 
                LEFT JOIN cte bb ON (bb.id_product_wip = a.id_product_wip AND a.id_marker = bb.id_marker)
                WHERE a.id_company = $idcompany
                order by a.id desc
        ", false);

        $datatables->edit('status', function ($data) {
            $status = $data['status'];
            $color = ($status == 'Sudah Ada Transaksi') ? 'danger' : 'success';
            return '<span class="label label-'.$color.' label-rouded">'.$status.'</span>';
        });

        $datatables->add('action', function ($data) {
            $id         = trim($data['id_product_wip']);
            $id_marker  = $data['id_marker'];
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $data       = '';

            if (check_role($i_menu, 2)) {
                $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$id_marker\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if (check_role($i_menu, 3)) {
                $data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$id_marker\",\"#main\"); return false;'><i class='ti-pencil-alt  fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if (check_role($i_menu, 5)) {
                $data .= "<a href=\"#\" title='Print' onclick='cetak($id); return false;'><i class='ti-printer fa-lg text-warning'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if (check_role($i_menu, 6)) {
                $data .= "<a href=\"#\" title='Download' id='download' onclick='downloads($id, $id_marker); return false;'><i class='ti-download fa-lg text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            // if (check_role($i_menu, 4)) {
            //     $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>";
            // }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_product_wip');
        $datatables->hide('id_marker');
        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        return $datatables->generate();
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('b.id_company', $this->session->userdata('id_company'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function tujuan($i_menu, $idcompany)
    {
        return $this->db->query(" 
                                SELECT 
                                    a.*,
                                    b.e_bagian_name 
                                FROM 
                                    tr_tujuan_menu a
                                JOIN tr_bagian b 
                                ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company
                                WHERE
                                  a.i_menu = '$i_menu'
                                  AND a.id_company = '$idcompany'
                                ORDER BY 
                                  b.e_bagian_name");
    }

    public function jeniskeluar()
    {
        return $this->db->get("tr_jenis_barang_keluar");
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian, $itujuan)
    {
        $id_company = $this->session->userdata('id_company');
        $cek = $this->db->query("
        SELECT 
            a.i_bagian,
            b.e_no_doc as kode
        FROM
            tr_tujuan_menu a
        INNER JOIN
            tr_kategori_jahit b 
            ON (b.id = a.id_kategori)
        WHERE
            id_company = '$id_company'
            AND a.i_menu = '$this->i_menu'
            AND a.i_bagian = '$itujuan'
        ");

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJ';
        }
        $count = strlen($kode);
        $start = $count + 2;
        $sub = $start + 7;
        $query  = $this->db->query("
            SELECT
                max(substring(i_keluar_pengadaan, $sub, 6)) AS max
            FROM
                tm_keluar_pengadaan
            WHERE to_char (d_keluar_pengadaan, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND i_tujuan = '$itujuan'
            AND id_company = '$id_company'
            AND substring(i_keluar_pengadaan, 1, $count) = '$kode'
            AND substring(i_keluar_pengadaan, $start, 2) = substring('$thbl', 1, 2)
        ", false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 4) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_keluar_pengadaan');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function cek_kodeedit($kode, $kodeold, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_keluar_pengadaan');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_keluar_pengadaan <>', $kodeold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI BARANG  ----------*/

    public function product($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        // return $this->db->query("            
        // SELECT 
        //     a.id,
        //     a.i_product_wip,
        //     UPPER(a.e_product_wipname) AS e_product_wipname,
        //     b.id as id_color,
        //     a.i_color,
        //     b.e_color_name                
        // FROM
        //     tr_product_wip a
        // INNER JOIN tr_color b ON
        //     (a.i_color = b.i_color
        //     AND a.id_company = b.id_company)
        // WHERE (a.id) NOT IN (SELECT id_product_wip FROM tm_panel)
        //     AND a.id_company = '$idcompany'
        //     AND a.f_status = 't'
        //     AND b.f_status = 't'
        //     AND (a.i_product_wip ILIKE '%$cari%'
        //     OR a.e_product_wipname ILIKE '%$cari%'
        //     OR b.e_color_name ILIKE '%$cari%')
        // ORDER BY
        //     a.i_product_wip ASC
        //                         ", FALSE);
        return $this->db->query("            
        SELECT 
            a.id,
            a.i_product_wip,
            UPPER(a.e_product_wipname) AS e_product_wipname,
            c.id as id_color,
            a.i_color,
            c.e_color_name,
            s.e_remark AS e_size_remark,
            s.e_size_name
        FROM
            tr_product_wip a
        INNER JOIN tr_product_base b ON b.id = a.id_product_base
        INNER JOIN tr_color c ON (c.i_color = b.i_color AND c.id_company = b.id_company)
        LEFT JOIN tr_size s ON s.id = b.id_size
        WHERE
            a.id_company = '$idcompany'
            AND a.f_status = 't'
            AND b.f_status = 't'
            AND (a.i_product_wip ILIKE '%$cari%'
            OR a.e_product_wipname ILIKE '%$cari%'
            OR c.e_color_name ILIKE '%$cari%')
        ORDER BY
            a.i_product_wip ASC
                                ", FALSE);
    }

    /*----------  CARI MARKER  ----------*/

    public function marker($cari, $i_color, $id_product_wip)
    {
        $idcompany = $this->session->userdata("id_company");
        return $this->db->query("SELECT
            a.id,
            a.e_marker_name
        FROM tr_marker a
        WHERE
            (a.id) NOT IN (/* SELECT id_marker FROM tm_panel b INNER JOIN tr_product_wip c ON (c.id = b.id_product_wip) WHERE c.i_color = '$i_color' */ select id_marker from tm_panel b where b.id_product_wip = '$id_product_wip') AND
            a.f_status = 't'
            AND a.e_marker_name ILIKE '%$cari%';", false);
    }

    public function get_header_print($idproduct, $idmarker)
    {
        $product = $this->db->query("            
            SELECT 
                a.id,
                a.i_product_wip,
                UPPER(a.e_product_wipname) AS e_product_wipname,
                b.id as id_color,
                a.i_color,
                b.e_color_name,
                c.e_brand_name,
                d.e_style_name
            FROM
                tr_product_wip a
            INNER JOIN tr_color b ON
                (a.i_color = b.i_color
                AND a.id_company = b.id_company)
            LEFT JOIN tr_brand c ON
                (c.i_brand = a.i_brand
                AND c.id_company = a.id_company)
            LEFT JOIN tr_style d ON
                (d.i_style = a.i_style
                AND d.id_company = a.id_company)
            WHERE
                a.id = '$idproduct'
            ORDER BY
                a.i_product_wip ASC
                                ", FALSE);

        $marker = $this->db->query("SELECT
                a.id as id_marker,
                a.e_marker_name
            FROM tr_marker a
            WHERE
                a.id = '$idmarker' AND
                a.f_status = 't'", false);
        $obj_merged = (object) array_merge((array) $product->row(), (array) $marker->row());
        return $obj_merged;
    }

    public function get_material()
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("            
                SELECT 
                    a.id,
                    a.i_material,
                    a.e_material_name,
                    b.e_satuan_name,
                    c.e_type_name,
                    d.e_nama_kelompok,
                    e.e_nama_group_barang
                FROM tr_material a
                INNER JOIN tr_satuan b ON (b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company)
                LEFT JOIN tr_item_type c ON (c.i_type_code = a.i_type_code AND c.id_company = a.id_company)
                LEFT JOIN tr_kelompok_barang d ON (d.i_kode_kelompok = a.i_kode_kelompok AND d.id_company = a.id_company)
                LEFT JOIN tr_group_barang e ON (e.i_kode_group_barang = a.i_kode_group_barang AND e.id_company = a.id_company)
                WHERE
                    a.id_company = '$idcompany' AND a.i_kode_group_barang = 'GRB0001'
                ORDER BY 3 ASC;
                                ", FALSE);
    }

    public function material($cari, $id_marker, $id_product)
    {
        return $this->db->query("            
            SELECT 
                a.id,
                a.i_material,
                a.e_material_name,
                b.e_type_name
            FROM tr_material a
            inner join tr_item_type b on a.i_type_code = b.i_type_code and a.id_company = b.id_company
            WHERE
                (a.id) IN (SELECT id_material FROM tr_polacutting_new WHERE id_marker = '$id_marker' AND id_product_wip = '$id_product')
                AND a.id_company = $this->id_company
                AND (a.i_material ILIKE '%$cari%' OR a.e_material_name ILIKE '%$cari%')
                                ", FALSE);
    }

    /*----------  DETAIL BARANG  ----------*/

    public function detailproduct($id, $color)
    {
        return $this->db->query("SELECT DISTINCT
                a.id AS id_product_wip,
                a.i_product_wip,
                UPPER(a.e_product_wipname) AS e_product_wipname,
                d.id AS id_color,
                d.e_color_name,
                b.id_material,
                c.i_material,
                c.e_material_name
            FROM
                tr_product_wip a
            INNER JOIN tr_polacutting_new b ON 
                (b.id_product_wip = a.id)
            INNER JOIN tr_material c ON 
                (c.id = b.id_material)
            INNER JOIN tr_color d ON
                (a.i_color = d.i_color
                AND a.id_company = d.id_company)
            WHERE
                a.f_status = 't'
                AND a.id = '$id'
                AND d.id = '$color'
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.f_marker_utama = 't'
            ORDER BY
                a.i_product_wip
        ", FALSE);
    }

    public function getstok($idproduct, $ibagian)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("            
            SELECT DISTINCT 
                a.id,
                a.i_product_wip,
                CASE
                 WHEN c.saldo_akhir IS NULL THEN 0
                 WHEN c.saldo_akhir < 0 THEN 0 ELSE c.saldo_akhir
                END AS saldo_akhir
            FROM
                tr_product_wip a
            INNER JOIN tr_color b ON
                (a.i_color = b.i_color
                AND a.id_company = b.id_company)
                LEFT JOIN (SELECT * FROM produksi.f_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) c ON
                (c.id_product_wip = a.id AND c.id_company = '$idcompany')
            WHERE
                a.id = '$idproduct'
                AND a.id_company = '$idcompany'
                AND a.f_status = 't'
                AND b.f_status = 't'
            ORDER BY
                a.i_product_wip ASC
                                ", FALSE);
    }


    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_panel');
        return $this->db->get()->row()->id + 1;
    }

    public function insertheader($id, $idproduct, $eremarkh, $idmarker)
    {
        $data = array(
            'id'                  => $id,
            'id_product_wip'      => $idproduct,
            'e_remark'            => $eremarkh,
            'd_entry'             => current_datetime(),
            'id_company'          => $this->session->userdata('id_company'),
            'id_marker'           => $idmarker
        );
        $this->db->insert('tm_panel', $data);
    }

    public function insertdetail($idproduct, $idmarker, $imaterial, $ebagian, $ipanel, $edesc, $n_qty_penyusun, $n_panjang_cm, $n_lebar_cm, $print, $bordir,$n_pg_cm, $n_lg_cm, $n_hg_set, $n_efficiency, $f_khusus_pengadaan, $imaterialmakloon)
    {
        if($imaterialmakloon == "") $imaterialmakloon = null;
        
        $data = array(
            'id_product_wip' => $idproduct,
            'id_marker'      => $idmarker,
            'id_material'    => $imaterial,
            'i_panel'        => $ipanel,
            'bagian'         => $ebagian,
            'e_remark'       => $edesc,
            'n_qty_penyusun' => $n_qty_penyusun,
            'n_panjang_cm'   => $n_panjang_cm,
            'n_lebar_cm'     => $n_lebar_cm,
            'n_panjang_gelar' => $n_pg_cm,
            'n_lebar_gelar'   => $n_lg_cm,
            'n_hasil_gelar'   => $n_hg_set,
            'n_efficiency'    => $n_efficiency,
            'f_print'        => $print,
            'f_bordir'       => $bordir,
            'f_khusus_pengadaan'        => $f_khusus_pengadaan,
            'id_material_makloon'       => $imaterialmakloon,
        );
        $this->db->insert('tm_panel_item', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id, $id_marker)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
        SELECT 
            a.id,
            a.id_product_wip,
            b.i_product_wip,
            b.e_product_wipname,
            c.i_color,
            c.e_color_name,
            a.e_remark,
            a.id_marker, e.e_marker_name,
            s.e_remark AS e_size_remark,
            s.e_size_name
        FROM tm_panel a
        JOIN tr_product_wip b ON b.id = a.id_product_wip AND b.id_company = $this->id_company
        JOIN tr_product_base bb ON bb.id = b.id_product_base
        JOIN tr_color c ON c.i_color = bb.i_color AND c.id_company = bb.id_company
        INNER JOIN tr_marker e ON (e.id = a.id_marker)
        LEFT JOIN tr_size s ON s.id = b.id_size
        WHERE
            a.id_product_wip = $id AND a.id_marker = '$id_marker'
                                ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id, $id_marker)
    {
        return $this->db->query(
            "WITH cte AS (
                SELECT a.id, count(b.id) AS jml FROM tm_panel_item a
                LEFT JOIN tm_stb_cutting_item_new b ON (b.id_panel_item = a.id)
                GROUP BY 1
                ORDER BY 1 
            )
            SELECT DISTINCT
                a.*,
                c.i_material,
                c.e_material_name,
                c2.i_material as i_material_makloon,
                c2.e_material_name as e_material_makloon,
                d.i_product_wip,
                d.i_color,
                a.id_marker, e.e_marker_name, coalesce(f.jml,0) AS transaksi,
                g.e_type_name
            FROM tm_panel_item a
            INNER JOIN tm_panel b ON (b.id_product_wip = a.id_product_wip)
            INNER JOIN tr_material c ON (c.id = a.id_material)
            LEFT JOIN tr_material c2 ON (c2.id = a.id_material_makloon)
            INNER JOIN tr_product_wip d ON (d.id = a.id_product_wip)
            INNER JOIN tr_product_base dd ON dd.id = d.id_product_base
            INNER JOIN tr_marker e ON (e.id = a.id_marker)
            LEFT JOIN cte f ON (f.id = a.id)
            inner join tr_item_type g on c.i_type_code = g.i_type_code and c.id_company = g.id_company
            WHERE a.id_product_wip = $id and a.f_status = true AND a.id_marker = '$id_marker'", FALSE);
    }


    public function updateheader($id, $eremarkh)
    {
        $data = array(
            'e_remark' => $eremarkh,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_panel', $data);
    }

    public function updatestatus($id, $status)
    {
        $data = [
            'f_status' => $status,
        ];
        $this->db->where('id', $id);
        $this->db->update('tm_panel_item', $data);
    }

    public function updatedetail($id, $idproduct, $idmarker, $imaterial, $ebagian, $ipanel, $edesc, $n_qty_penyusun, $n_panjang_cm, $n_lebar_cm, $status, $print, $bordir,$n_pg_cm, $n_lg_cm, $n_hg_set, $n_efficiency, $f_khusus_pengadaan, $imaterialmakloon)
    {
        if($imaterialmakloon == "") $imaterialmakloon = null;

        $print = ($print == true) ? 't' : 'f';
        $bordir = ($bordir == true) ? 't' : 'f';

        $data = array(
            'id'             => $id,
            'id_product_wip' => $idproduct,
            'id_marker'      => $idmarker,
            'id_material'    => $imaterial,
            'i_panel'        => $ipanel,
            'bagian'         => $ebagian,
            'e_remark'       => $edesc,
            'n_qty_penyusun' => $n_qty_penyusun,
            'n_panjang_cm'   => $n_panjang_cm,
            'n_lebar_cm'     => $n_lebar_cm,
            'n_panjang_gelar' => $n_pg_cm,
            'n_lebar_gelar'   => $n_lg_cm,
            'n_hasil_gelar'   => $n_hg_set,
            'n_efficiency'    => $n_efficiency,
            'f_status'       => $status,
            'f_print'        => $print,
            'f_bordir'       => $bordir,
            'f_khusus_pengadaan'        => $f_khusus_pengadaan,
            'id_material_makloon'       => $imaterialmakloon,
        );
        $this->db->where('id',$id);
        $this->db->update('tm_panel_item', $data);
    }

    public function deletedetail($id)
    {
        $this->db->query("DELETE FROM tm_panel_item WHERE id_product_wip ='$id'", false);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_keluar_pengadaan a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status'  => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_pengadaan');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_pengadaan', $data);
    }

    public function changestatus_20211213($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_pengadaan', $data);
    }

    public function get_data_referensi($id_product, $id_marker)
    {
        $sql = <<<SQL
            SELECT a.*, b.i_material, b.e_material_name, d.i_material AS i_material_makloon, d.e_material_name AS e_material_name_makloon, coalesce(e.e_type_name, f.e_nama_kelompok) as e_type_name
            FROM tm_panel_item a
            INNER JOIN tr_material b ON b.id = a.id_material
            INNER JOIN tr_product_wip c on c.id = a.id_product_wip AND c.f_status = 't'
            LEFT JOIN tr_material d ON d.id = a.id_material_makloon
            LEFT join tr_item_type e on b.i_type_code = e.i_type_code and b.id_company = e.id_company
            LEFT JOIN tr_kelompok_barang f on b.i_kode_kelompok = f.i_kode_kelompok and b.id_company = f.id_company
            WHERE a.id_product_wip = $id_product AND a.id_marker = $id_marker
            AND a.f_status = 't'
        SQL;

        return $this->db->query($sql);
    }

    public function marker_ref($id_product_wip)
    {
        return $this->db->query("SELECT
            a.id,
            a.e_marker_name
        FROM tr_marker a
        INNER JOIN (
            SELECT DISTINCT id_marker
            FROM tm_panel_item 
            WHERE id_product_wip = $id_product_wip
            AND f_status = 't'
        ) b ON b.id_marker = a.id", false);
    }

    public function is_company_jasa()
    {
        $sql = <<<SQL
            SELECT e_jenis_company FROM public.company WHERE id = $this->id_company
        SQL;

        $query = $this->db->query($sql);
        if (@$query->num_rows() >= 1 && $query->row()->e_jenis_company == $this->COMPANY_JASA) {
            return true;
        }
        return false;
    }

    public function get_list_product($q='')
    {
		$id_company = $this->id_company;

        $sql = <<<SQL
                SELECT
                    b.id, a.i_product_base, a.e_product_basename,
                    d.i_color,
                    d.e_color_name,
                    e.e_size_name
                FROM tr_product_base a
                INNER JOIN tr_product_wip b on b.id_product_base = a.id
                INNER JOIN tr_color d ON d.i_color = a.i_color AND d.id_company = a.id_company
                LEFT JOIN tr_size e ON e.id = a.id_size
                WHERE a.id_company = '$id_company'
                    AND ( a.i_product_base ILIKE '%$q%'
                        OR a.e_product_basename  ILIKE '%$q%'
                        OR d.i_color ILIKE '%$q%'
                        OR d.e_color_name ILIKE '%$q%'
                        OR CONCAT(a.i_product_base, ' ', e_color_name, ' ', e.e_size_name, ' ') ILIKE '%$q%'
                        OR CONCAT(a.i_product_base, ' ', e.e_size_name, ' ') ILIKE '%$q%')
                ORDER BY 2 ASC;
        SQL;

        return $this->db->query($sql);
    }

	public function get_list_material($id_company, $q='')
    {
        $sql = <<<SQL
                SELECT id, i_material, e_material_name
                FROM tr_material 
                WHERE id_company = '$id_company'
                    AND f_status = 't'
                    AND (
                        i_material ilike '%$q%' OR
                        e_material_name ilike '%$q%'
                    )
                ORDER BY e_material_name ASC
        SQL;

        return $this->db->query($sql);
    }

	public function get_list_marker()
    {
        $sql = <<<SQL
            SELECT id, e_marker_name
            FROM tr_marker a
            ORDER BY e_marker_name ASC
        SQL;
        
        return $this->db->query($sql);
    }

	public function get_data_material()
    {
        $sql = <<<SQL
                SELECT i_material, e_material_name, id
                FROM tr_material WHERE id_company = $this->id_company AND f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_data_product()
    {
        $where_and = '';
        if (!$this->is_company_jasa()) {
            $where_and = " AND a.id_company = $this->id_company ";
        }

        $sql = <<<SQL
                SELECT ab.id, i_product_base, e_product_basename, e_color_name, e_size_name
                FROM tr_product_base a
                INNER JOIN tr_product_wip ab on ab.id_product_base = a.id
                INNER JOIN tr_color b on b.i_color = a.i_color AND b.id_company = a.id_company
                LEFT JOIN tr_size c on c.id = a.id_size AND c.f_status = 't'
                WHERE a.f_status = 't' $where_and
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_data_marker()
    {
        $sql = <<<SQL
            SELECT id, e_marker_name
            FROM tr_marker a
            ORDER BY 1, 2
        SQL;
        
        return $this->db->query($sql);
    }

    public function cek_product_panel($unique)
    {
        $sql = <<<SQL
            SELECT a.id
            FROM tm_panel a
            INNER JOIN tr_product_wip ab on ab.id = a.id_product_wip
            INNER JOIN tr_color b on b.i_color = ab.i_color AND b.id_company = ab.id_company
            LEFT JOIN tr_size c on c.id = ab.id_size AND c.f_status = 't'
            LEFT JOIN tr_marker e on e.id = a.id_marker
            WHERE CONCAT(trim(upper(ab.i_product_wip)), '-', trim(upper(b.e_color_name)), '-', trim(upper(c.e_size_name)), '-', trim(upper(e.e_marker_name))) = '$unique'
            AND a.f_status = 't' AND a.id_company = $this->id_company
        SQL;
        
        return $this->db->query($sql);
    }


}
/* End of file Mmaster.php */