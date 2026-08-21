<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{

    // public $FINISHING = '23';
    // public $PENGESETAN = '08';
    // public $PENGADAAN = '09';
    // public $JAHIT = '10';
    // public $PACKING = '12';
    // public $CUTTING = '07';

    public $list_bagian_unit_jahit;
    public $list_bagian_unit_packing;
    public $list_bagian_unit_cutting;
    public $list_bagian_unit_pengesetan;
    public $list_bagian_unit_pengadaan;
    public $list_bagian_unit_finishing;
    public $list_bagian_grey;
    public $list_bagian_warping;
    public $list_bagian_knitting;

    public function __construct()
    {
        parent::__construct();
        $this->get_list_bagian_unit_jahit();
        $this->get_list_bagian_unit_packing();
        $this->get_list_bagian_unit_cutting();
        $this->get_list_bagian_unit_pengesetan();
        $this->get_list_bagian_unit_pengadaan();
        $this->get_list_bagian_unit_finishing();
        $this->get_list_bagian_grey();
        $this->get_list_bagian_warping();
        $this->get_list_bagian_knitting();
    }

    public function get_all_role()
    {
        $i_menu = $this->i_menu;
        $i_level = $this->session->userdata('i_level');
        $i_departement = $this->session->userdata('i_departement');
        $i_apps = $this->session->userdata('i_apps');

        $sql = <<<SQL
            select a.i_menu, a.e_menu, a.i_parent, a.n_urut, a.e_folder,
            REPLACE(btrim(jsonb_agg(c.e_name)::TEXT, '[]'), '"', '') e_name
            from tm_menu a
            left join tm_user_role b on(a.i_menu = b.i_menu)
            left join tm_user_power c on(b.id_user_power = c.id)
            where b.i_level = '$i_level'
            and b.i_departement = '$i_departement'
            and a.i_parent = '$i_menu'
            and b.i_apps = '$i_apps'
            and a.f_status = 't'
            GROUP BY 1,2,3,4
        SQL;

        return $this->db->query($sql);
    }

    public function get_supplier($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_supplier, a.e_supplier_name
                FROM tr_supplier a
                INNER JOIN tr_supplier_group b on b.i_supplier_group = a.i_supplier_group and b.id_company = a.id_company
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND (a.i_supplier ILIKE '%$q%' OR a.e_supplier_name ILIKE '%$q%')
                AND b.f_makloon = 't'
                ORDER BY 2, 3 ASC;"
        );
    }

    public function get_type($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_type, a.e_type_name
                FROM tr_type a
                INNER JOIN tr_bagian b ON b.i_type = a.i_type
                WHERE b.id_company = '$this->id_company' AND a.f_status = TRUE
                AND a.i_type IN (/* '09','36', */'08','10','12','34'/* ,'05'*/,'23')
                AND b.i_bagian IN (
                    SELECT
                        a.i_bagian
                    FROM
                        tr_departement_cover a
                    INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    WHERE
                        i_departement = '$this->i_departement'
                        AND a.id_company = '$this->id_company'
                        AND username = '$this->username'
                )
                -- AND b.f_stok = TRUE
                AND (a.i_type ILIKE '%$q%' OR a.e_type_name ILIKE '%$q%')
                ORDER BY 2, 3 ASC;"
        );
    }

    public function get_bagian($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, b.e_type_name
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND b.i_type NOT IN (/* '12', */'07')
                AND f_stok = TRUE
                AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%') and case when b.i_type = '10' then id_kategori_jahit = 1 else true end
                ORDER BY 5, 2, 3 ASC;"
        );
    }

    public function get_type_import($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_type, a.e_type_name
            FROM tr_type a
            INNER JOIN tr_bagian b ON b.i_type = a.i_type
            WHERE b.id_company = '$this->id_company' AND a.f_status = TRUE
            AND a.i_type IN (/* '09','36', */'10','12'/* ,'05','23' */)
            AND b.i_bagian IN (
                SELECT
                    a.i_bagian
                FROM
                    tr_departement_cover a
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                WHERE
                    i_departement = '$this->i_departement'
                    AND a.id_company = '$this->id_company'
                    AND username = '$this->username'
            )
            -- AND b.f_stok = TRUE
            AND (a.i_type ILIKE '%$q%' OR a.e_type_name ILIKE '%$q%')
            ORDER BY 2, 3 ASC;"
        );
    }

    public function get_bagian_import($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, b.e_type_name
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND f_stok = TRUE
                AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                ORDER BY 5, 2, 3 ASC;"
        );
    }

    public function get_supplier_import($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_supplier, e_supplier_name
                FROM tr_supplier a
                INNER JOIN tr_supplier_group b ON b.i_supplier_group = a.i_supplier_group AND b.id_company = a.id_company
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND (a.i_supplier ILIKE '%$q%' OR a.e_supplier_name ILIKE '%$q%')
                AND b.f_makloon = 't'
                ORDER BY 2, 3 ASC;"
        );
    }

    public function data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $i_status, $laporan, $no_limit = true, $filter_packing = null, $filter_cutting = null, $isupplier = null, $i_type = null)
    {
        $where = '';
        $like = '';
        $and = '';
        $or = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        if ($laporan == 'exp_mutasi') {
            if (strlen($search) > 0) {
                $like = "AND (
                    a.i_product_base ILIKE '%$search%' OR
                    a.e_product_basename ILIKE '%$search%' OR
                    b.e_color_name ILIKE '%$search%' OR
                    d.e_class_name ILIKE '%$search%'
                ) ";
            }

            /** list bagian by type */

            switch (true) {
                case in_array($ibagian, $this->list_bagian_unit_packing /* ['PACK01', 'JHB01', 'PCK001', 'PCK002', 'UP001', 'UP004'] */):
                    // $where_and = "AND x.i_bagian = '$ibagian' AND x.id_company = " . $this->id_company;

                    if ($ibagian == 'PACK00') {
                        $ibagian = '';
                        if ($filter_packing === '0') {
                            $select_from = "(
                                    SELECT * FROM f_mutasi_stock_packing('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian','$i_status')
                                    UNION
                                    SELECT * FROM f_mutasi_stock_packing_baca_eksternal('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian','$i_status')
                                )";
                        } else if ($filter_packing === '00') {
                            $select_from = "f_mutasi_stock_packing('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian','$i_status')";
                        } else if ($filter_packing === '000') {
                            $select_from = "f_mutasi_stock_packing_baca_eksternal('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian','$i_status')";
                        } else {
                            $data = $this->db->query("SELECT i_bagian, id_company FROM tr_bagian WHERE id = $filter_packing")->row();
                            if ($data->id_company == $this->id_company) {
                                $select_from = "f_mutasi_stock_packing('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$data->i_bagian','$i_status')";
                            } else {
                                $select_from = "f_mutasi_stock_packing_baca_eksternal('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$data->i_bagian','$i_status')";
                            }
                        }
                        $where_and = "AND (
                                            x.id_company = $this->id_company
                                            OR id_product_base IN (
                                                SELECT id FROM tr_product_base WHERE id_company = $this->id_company AND f_status = 't'
                                            )
                                        )";
                    } else {
                        /** selain PACK00 */
                        $select_from = "f_mutasi_stock_packing('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian','$i_status')";
                        $where_and = "AND (
                                            x.id_company = $this->id_company
                                            OR id_product_base IN (
                                                SELECT id FROM tr_product_base WHERE id_company = $this->id_company AND f_status = 't'
                                            )
                                        )";
                    }

                    return $this->db->query(
                        "SELECT x.id_product_base, a.i_product_wip AS kode, a.e_product_basename AS nama, c.i_bagian, c.e_bagian_name as nama_bagian, b.e_color_name AS warna, s.e_remark AS SIZE, d.e_class_name AS kategori,
                            n_saldo_awal, n_saldo_awal_repair, n_saldo_awal_total,
                            n_masuk_bagus, n_masuk_repair, n_masuk_pengadaan_bagus, n_masuk_pengadaan_repair, n_masuk_retur, n_masuk_makloon, n_masuk_konversi_bagus, n_keluar_bagus, n_keluar_repair, n_keluar_retur_bagus, n_keluar_retur_repair, n_keluar_makloon, n_keluar_konversi_repair,
                            n_saldo_akhir, n_saldo_akhir_repair, n_so, n_so_repair, n_selisih, n_selisih_repair, n_adjustment
                        FROM $select_from x
                        INNER JOIN tr_product_base a ON
                        (a.id = x.id_product_base)
                        INNER JOIN tr_color b ON
                        (a.id_company = b.id_company
                            AND a.i_color = b.i_color)
                        INNER JOIN tr_class_product d ON
                        (d.id = a.id_class_product)
                        LEFT JOIN tr_bagian c ON
                        (c.i_bagian = x.i_bagian
                            AND x.id_company = c.id_company)
                        LEFT JOIN tr_size s ON
                        s.id = a.id_size
                        WHERE x.id_company IS NOT NULL $where_and AND (a.f_status = TRUE OR (x.n_saldo_awal + x.n_saldo_awal_repair + x.n_masuk_bagus + x.n_masuk_repair + x.n_masuk_pengadaan_bagus + x.n_masuk_pengadaan_repair + x.n_masuk_retur + x.n_masuk_makloon + x.n_masuk_konversi_bagus + x.n_keluar_bagus + x.n_keluar_repair + x.n_keluar_retur_bagus + x.n_keluar_retur_repair + x.n_keluar_makloon + x.n_keluar_konversi_repair + x.n_so + x.n_so_repair) > 0)
                        $like
                        ORDER BY d.e_class_name, a.i_product_wip, a.e_product_basename, b.e_color_name
                        $paginate;"
                    );
                    break;

                /** pengesetan */
                case in_array($ibagian, $this->get_list_i_bagian($this->PENGESETAN)):
                    $sql = <<<SQL
                        SELECT x.*, a.i_product_wip, upper(a.e_product_wipname) AS e_product_basename, cc.e_class_name,
                        case when e_jenis_bagian isnull then upper(e_bagian_name) else upper(e_bagian_name||' - '||coalesce(e_jenis_bagian,'')) end as e_bagian_name,
                        upper(b.e_color_name) AS e_color_name,
                            upper(d.e_nama_kelompok) AS e_nama_kelompok,
                            upper(xx.e_brand_name) AS e_brand_name,
                            upper(e.e_type_name) AS e_type_name,
                            g.i_panel, g.bagian,
                            string_agg(
                                REPLACE(t.e_marker_name, 'Marker ', ''),
                                ', '
                            ) e_marker_name, /* g.id_material, g.n_qty_penyusun,  */ upper(e.e_type_name) AS e_material_name,/* h.i_material , h.e_material_name, */ s.e_size_name
                        FROM f_mutasi_saldoawal_pengesettan_panel('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
                        INNER JOIN tr_product_wip a ON a.id_company = x.id_company AND a.id = x.id_product_wip
                        INNER JOIN tr_product_base be ON be.id = a.id_product_base
                        INNER JOIN tr_color b ON a.id_company = b.id_company AND a.i_color = b.i_color
                        LEFT JOIN tm_panel_item g ON g.id_product_wip = x.id_product_wip AND g.i_panel = x.i_panel AND g.f_status = 't'
                        INNER JOIN tr_material h ON g.id_material = h.id
                        INNER JOIN tr_kelompok_barang d ON d.i_kode_kelompok = a.i_kode_kelompok AND a.id_company = d.id_company
                        INNER JOIN tr_item_type e ON e.i_type_code = a.i_type_code AND a.id_company = e.id_company
                        INNER JOIN tr_brand xx ON xx.i_brand = a.i_brand AND a.id_company = xx.id_company
                        INNER JOIN tr_class_product cc ON cc.id = be.id_class_product
                        LEFT JOIN tr_bagian c ON c.i_bagian = x.i_bagian AND x.id_company=c.id_company
                        LEFT JOIN tr_size s ON s.id = be.id_size
                        LEFT JOIN tr_marker t ON t.id = g.id_marker
                        WHERE x.id_company is not null AND g.i_panel IS NOT NULL AND (be.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk_cutting_bagus + x.n_masuk_cutting_repair + x.n_masuk_retur_pengadaan + x.n_masuk_makloon + x.n_keluar_cutting_baru + x.n_keluar_cutting_ganti + x.n_keluar_makloon + x.n_git + x.n_adjustment + x.n_so_bagus + x.n_so_repair) > 0)
                        AND (a.i_product_wip ILIKE '%$search%' OR a.e_product_wipname ILIKE '%$search%' OR h.i_material ILIKE '%$search%' OR h.e_material_name ILIKE '%$search%' OR g.i_panel ILIKE '%$search%')
                        GROUP BY 1,2,3,4,5,6,7,8,9,10,
                        11,12,13,14,15,16,17,18,19,20,
                        21,22,23,24,25,26,27,28,29,
                        31,32/*,33,34,35*/
                        ORDER BY cc.e_class_name, a.i_product_wip, x.i_panel $paginate
                    SQL;

                    //product pengesetan
                    if (@$_GET['report_type'] != null and $_GET['report_type'] == 'product') {
                        /* produk */
                        $sql = <<<SQL
                            SELECT x.*, be.i_product_base, be.e_product_basename, b.e_color_name, s.e_size_name
                            FROM f_mutasi_saldoawal_pengesettan_panel_produk('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
                            INNER JOIN tr_product_wip a ON a.id_company = x.id_company AND a.id = x.id_product_wip
                            INNER JOIN tr_product_base be ON be.id = a.id_product_base
                            INNER JOIN tr_color b ON a.id_company = b.id_company AND a.i_color = b.i_color
                            LEFT JOIN tr_bagian c ON c.i_bagian = x.i_bagian AND x.id_company=c.id_company
                            LEFT JOIN tr_size s ON s.id = be.id_size
                            WHERE (be.i_product_base ILIKE '%$search%' OR be.e_product_basename ILIKE '%$search%' OR e_color_name ILIKE '%$search%' OR e_size_name ILIKE '%$search%')
                            AND (be.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk_cutting_bagus + x.n_masuk_cutting_repair + x.n_masuk_retur_pengadaan + x.n_masuk_makloon + x.n_keluar_cutting_baru + x.n_keluar_cutting_ganti + x.n_keluar_makloon + x.n_git + x.n_adjustment + x.n_so_bagus + x.n_so_repair) > 0)
                            ORDER BY be.i_product_base, be.e_product_basename, e_color_name, e_size_name $paginate
                        SQL;
                    }

                    return $this->db->query($sql);
                    break;

                /** pengadaan */
                case in_array($ibagian, $this->get_list_i_bagian($this->PENGADAAN)):
                    // product
                    $sql = <<<SQL
                        SELECT x.*,a.i_product_wip,a.e_product_wipname,b.e_color_name, e.e_class_name, a3.e_size_name
                        FROM f_exp_mutasi_pengadaan('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
                        INNER JOIN tr_product_wip a ON (a.id_company = x.id_company AND a.id = x.id_product_wip)
                        INNER JOIN tr_product_base a2 ON a2.id = a.id_product_base
                        INNER JOIN tr_size a3 ON a3.id = a2.id_size
                        INNER JOIN tr_color b ON (a.id_company = b.id_company AND a.i_color = b.i_color)
                        INNER JOIN tr_product_base d ON (d.id = a.id_product_base)
                        INNER JOIN tr_class_product e ON (e.id = d.id_class_product)
                        LEFT JOIN tr_bagian c ON (c.i_bagian = x.i_bagian AND x.id_company=c.id_company)
                        WHERE x.id_company is not null AND (a2.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk_set_bagus + x.n_masuk_set_repair + x.n_masuk_retur_jahit + x.n_masuk_pengadaan + x.n_keluar_jahit + x.n_keluar_retur_jahit + x.n_keluar_retur_set + x.n_keluar_packing + x.n_keluar_retur_packing + x.n_keluar_pengadaan + x.n_git + x.n_adjustment + x.n_so_bagus + x.n_so_repair) > 0)
                        AND (a2.i_product_base ILIKE '%$search%' OR a2.e_product_basename ILIKE '%$search%')
                        ORDER BY e_class_name, a.i_product_wip, d.e_product_basename, b.e_color_name $paginate
                    SQL;

                    // material
                    if (@$_GET['report_type'] != null and $_GET['report_type'] == 'material') {
                        $sql = <<<SQL
                            SELECT DISTINCT x.*,a.i_material,a.e_material_name,b.e_satuan_name
                            FROM f_mutasi_material_pengadaan('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
                            INNER JOIN tr_material a ON (a.id_company = x.id_company AND a.id = x.id_material)
                            INNER JOIN tr_satuan b ON (a.id_company = b.id_company AND a.i_satuan_code = b.i_satuan_code)
                            WHERE x.id_company is not null /** request 20250723, tampilkan hanya aksesoris jahit saja */ AND a.i_kode_group_barang = 'GRB0005'
                            AND (a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%')
                            AND (a.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk_total + x.n_keluar_total + x.n_adjustment + x.n_so) > 0)
                            ORDER BY a.i_material, a.e_material_name, b.e_satuan_name $paginate
                        SQL;
                    }

                    return $this->db->query($sql);
                    break;

                /** finishing */
                case in_array($ibagian, $this->get_list_i_bagian($this->FINISHING)):
                    $sql = <<<SQL
                        SELECT x.*, a.i_product_base AS i_product_wip, upper(a.e_product_basename) AS e_product_basename, e_class_name,
                            CASE
                                WHEN e_jenis_bagian isnull THEN initcap(e_bagian_name)
                                ELSE initcap(e_bagian_name||' - '||coalesce(e_jenis_bagian,''))
                            END AS e_bagian_name,
                            upper(b.e_color_name) AS e_color_name,
                            upper(s.e_size_name) AS e_size_name
                        FROM f_mutasi_wip('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
                        INNER JOIN tr_product_base a ON a.id_company = x.id_company AND a.id = x.id_product_base
                        INNER JOIN tr_color b ON a.id_company = b.id_company AND a.i_color = b.i_color
                        INNER JOIN tr_class_product cc ON cc.id = a.id_class_product
                        LEFT JOIN tr_bagian c ON c.i_bagian = x.i_bagian AND x.id_company=c.id_company
                        LEFT JOIN tr_size s ON s.id = a.id_size
                        WHERE x.id_company IS NOT NULL AND (a.f_status = TRUE OR (x.n_saldo_awal_total + x.n_masuk_total + x.n_keluar_total + x.n_git + x.n_adjustment + x.n_so_total) > 0)
                        AND (a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%')
                        ORDER BY e_class_name, a.i_product_base, a.e_product_basename $paginate
                    SQL;

                    // material
                    if (@$_GET['report_type'] != null and $_GET['report_type'] == 'material') {
                        $sql = <<<SQL
                            SELECT DISTINCT x.*,a.i_material,a.e_material_name,b.e_satuan_name
                            FROM f_mutasi_material_finishing('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x
                            INNER JOIN tr_material a ON (a.id_company = x.id_company AND a.id = x.id_material)
                            INNER JOIN tr_satuan b ON (a.id_company = b.id_company AND a.i_satuan_code = b.i_satuan_code)
                            WHERE x.id_company is not null AND (a.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk_total + x.n_keluar_total + x.n_git + x.n_adjustment + x.n_so) > 0)
                            AND (a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%')
                            ORDER BY a.i_material, a.e_material_name, b.e_satuan_name $paginate
                        SQL;
                    }

                    return $this->db->query($sql);
                    break;

                case in_array($ibagian, $this->list_bagian_unit_jahit):
                    $where_and = "AND x.i_bagian = '$ibagian' AND x.id_company = " . $this->id_company;

                    if ($ibagian == 'UJ000') {
                        $ibagian = '';
                        $where_and = "AND (
                                            x.id_company = $this->id_company
                                            OR id_product_base IN (
                                                SELECT id FROM tr_product_base WHERE id_company = $this->id_company AND f_status = 't'
                                            )
                                        )";
                    }

                    /** all bagian internal */
                    if ($ibagian == 'UJ00') {
                        $ibagian = '';
                        $where_and = "AND c.i_bagian IN (
                            SELECT i_bagian FROM tr_bagian WHERE id_company = $this->id_company AND f_status = 't' AND f_stok = 't' AND id_kategori_jahit = '1' AND i_type = '10'
                        ) AND x.id_company = $this->id_company";
                    }

                    $sql = <<<SQL
                        SELECT x.*, a.i_product_base, upper(a.e_product_basename) AS e_product_basename, e_class_name,
                            /*CASE
                                WHEN (e_jenis_bagian IS NULL OR e_jenis_bagian = '') THEN upper(e_bagian_name||' - '||y.name)
                                ELSE upper(e_bagian_name||' - '||coalesce(e_jenis_bagian,''))
                            END as e_bagian_name, */
                            upper(e_bagian_name||' - '||y.name) e_bagian_name,
                            upper(b.e_color_name) AS e_color_name,
                            upper(d.e_nama_kelompok) AS e_nama_kelompok,
                            upper(xx.e_brand_name) AS e_brand_name,
                            upper(e.e_type_name) AS e_type_name,
                            upper(s.e_size_name) AS e_size_name
                        FROM (
                            SELECT * FROM f_mutasi_unitjahit_baca_external('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status')
                            /* WHERE (m_masuk + m_retur + m_tolakan + m_sample)::int > 0
                                OR (k_keluar + k_retur + k_reject)::int  > 0
                                OR saldo_akhir > 0
                                OR saldo_akhir_repair > 0 */
                        )  x
                        INNER JOIN tr_product_base a ON a.id = x.id_product_base /* AND a.id_company = $this->id_company -- agar kompatibel dengan perusahaan makloon: JKN */
                        INNER JOIN tr_color b ON a.id_company = b.id_company AND a.i_color = b.i_color
                        INNER JOIN tr_kelompok_barang d ON d.i_kode_kelompok = a.i_kode_kelompok AND a.id_company = d.id_company
                        INNER JOIN tr_item_type e ON e.i_type_code = a.i_type_code AND a.id_company = e.id_company
                        INNER JOIN tr_brand xx ON xx.i_brand = a.i_brand AND a.id_company = xx.id_company
                        INNER JOIN tr_class_product cc ON cc.id = a.id_class_product
                        LEFT JOIN tr_bagian c ON c.i_bagian = x.i_bagian AND x.id_company=c.id_company
                        LEFT JOIN tr_size s ON s.id = a.id_size
                        LEFT JOIN public.company y ON y.id = c.id_company
                        WHERE x.id_company IS NOT NULL $where_and  AND (a.f_status = TRUE OR (x.saldoawal + x.saldoawal_repair + x.m_masuk + x.m_retur + x.m_tolakan + x.m_sample + x.k_keluar + x.k_retur + x.k_reject + x.n_adjustment + x.so + x.so_repair) > 0)
                            AND (a.i_product_wip ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%')
                        ORDER BY e_class_name, a.i_product_wip, e_product_basename, e_color_name, e_bagian_name, id_company $paginate
                    SQL;

                    // report mutasi jahit BS
                    if (@$_GET['jahit_type'] != null and $_GET['jahit_type'] == 'bs') {
                        $id_bagian = $this->get_row_bagian($this->id_company, $ibagian, 'id') ?? 0;

                        $sql = <<<SQL
                        SELECT x.*, a.i_product_base, a.e_product_basename,
                            b.e_color_name, upper(c.e_bagian_name||' - '||c2.name) e_bagian_name, s.e_size_name
                        FROM f_mutasi_jahit_bs('$this->id_company', '$id_bagian', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$i_status') x
                        INNER JOIN tr_product_base a ON a.id = x.id_product_base /* AND a.id_company = $this->id_company */
                        INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                        INNER JOIN tr_kelompok_barang d ON d.i_kode_kelompok = a.i_kode_kelompok AND d.id_company = a.id_company
                        INNER JOIN tr_item_type e ON e.i_type_code = a.i_type_code AND e.id_company = a.id_company
                        INNER JOIN tr_bagian c ON c.id = x.id_bagian
                        INNER JOIN public.company c2 ON c2.id = c.id_company
                        LEFT JOIN tr_size s ON s.id = a.id_size
                        WHERE x.id_company = '$this->id_company' AND c.f_status = 't'  AND (a.f_status = TRUE OR (x.n_saldo_awal + x.m_jahit_bs_bagus + x.m_jahit_bs_perbaikan + x.m_konversi_bs + x.k_pengadaan + x.n_adjustment + x.n_so) > 0)
                        AND (a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%')
                        ORDER BY e_bagian_name, e_product_basename, e_color_name $paginate
                        SQL;
                    }

                    return $this->db->query($sql);
                    break;

                /** warping */
                case in_array($ibagian, $this->get_list_i_bagian($this->WARPING)):
                    $sql = <<<SQL
                        SELECT a.id, a.i_material, a.e_material_name, x.n_saldo_awal, x.n_masuk_1, x.n_masuk_2, x.n_keluar_1, x.n_keluar_2, x.n_keluar_3, x.n_saldo_akhir, x.n_so, x.n_selisih
                        FROM tr_material a
                        INNER JOIN f_mutasi_warping(
                            $this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status'
                        ) x ON x.id_material = a.id
                        WHERE a.id_company = $this->id_company AND (a.f_status = TRUE OR x.n_saldo_akhir > 0)
                            AND a.i_kode_group_barang = 'GRB0008' AND a.f_bahan_mentah = 't'
                            AND (a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%')
                            ORDER BY a.e_material_name ASC $paginate
                    SQL;

                    return $this->db->query($sql);
                    break;

                /** Knitting */
                case in_array($ibagian, $this->list_bagian_knitting):
                    if (@$_GET['report_type'] == 'benang') {
                        $array_i_kategori = $this->get_i_kategori_tekstil($this->id_company, $keyword = 'benang');
                        $i_kategori = join("','", $array_i_kategori);

                        $sql = <<<SQL
                            SELECT a.id, a.i_material, a.e_material_name, x.*
                            FROM tr_material a
                            INNER JOIN f_mutasi_knitting_category_benang(
                                $this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status'
                            ) x ON x.id_material = a.id
                            INNER JOIN LATERAL (
                                SELECT string_agg(distinct zz.i_kode_kelompok::text, ',') as i_kode_kelompok
                                FROM tr_bagian_kelompok_barang xx
                                inner join tr_bagian yy on (yy.id = xx.id_bagian)
                                INNER JOIN tr_kelompok_barang zz on (zz.id = xx.id_kelompok_barang and a.i_kode_group_barang = zz.i_kode_group_barang)
                                WHERE yy.i_bagian = '$ibagian' and xx.f_benang = 't'
                            ) c on true
                            WHERE a.id_company = $this->id_company AND (a.f_status = TRUE OR x.n_saldo_akhir > 0)
                                AND a.i_kode_kelompok IN (c.i_kode_kelompok)
                                AND (a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%')
                                ORDER BY a.e_material_name ASC $paginate
                        SQL;
                        return $this->db->query($sql);
                    }

                    if (@$_GET['report_type'] == 'grey') {
                        $array_i_kategori = $this->get_i_kategori_tekstil($this->id_company, $keyword = 'grey');
                        $i_kategori = join("','", $array_i_kategori);

                        $sql = <<<SQL
                            SELECT a.id, a.i_material, a.e_material_name, x.n_saldo_awal, x.n_masuk_1, x.n_masuk_2, x.n_keluar_1, x.n_keluar_2, x.n_saldo_akhir, x.n_so, x.n_selisih
                            FROM tr_material a
                            INNER JOIN f_mutasi_knitting_category_grey(
                                $this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status'
                            ) x ON x.id_material = a.id
                            INNER JOIN LATERAL (
                                SELECT string_agg(distinct zz.i_kode_kelompok::text, ',') as i_kode_kelompok
                                FROM tr_bagian_kelompok_barang xx
                                inner join tr_bagian yy on (yy.id = xx.id_bagian)
                                INNER JOIN tr_kelompok_barang zz on (zz.id = xx.id_kelompok_barang and a.i_kode_group_barang = zz.i_kode_group_barang)
                                WHERE yy.i_bagian = '$ibagian' and xx.f_benang = 'f'
                            ) c on true
                            WHERE a.id_company = $this->id_company AND (a.f_status = TRUE OR x.n_saldo_akhir > 0)
                                AND a.i_kode_kelompok IN (c.i_kode_kelompok)
                                AND (a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%')
                                ORDER BY a.e_material_name ASC $paginate
                        SQL;
                        return $this->db->query($sql);
                    }

                    break;

                /** Grey */
                case in_array($ibagian, $this->get_list_i_bagian($this->GREY)):
                    $sql = <<<SQL
                        SELECT a.id, a.i_material, a.e_material_name, s.e_satuan_name, ab.e_nama_group_barang,
                            x.n_saldo_awal, x.n_saldo_awal_roll,
                            x.n_masuk_1, x.n_masuk_1_roll, x.n_masuk_2, x.n_masuk_2_roll,
                            x.n_keluar_1, x.n_keluar_1_roll, x.n_keluar_2, x.n_keluar_2_roll,
                            x.n_adjustment,
                            x.n_saldo_akhir, x.n_saldo_akhir_roll,
                            x.n_so, x.n_so_roll, x.n_selisih, x.n_selisih_roll
                        FROM tr_material a
                        INNER JOIN tr_group_barang ab ON ab.i_kode_group_barang = a.i_kode_group_barang AND ab.id_company = a.id_company
                        INNER JOIN f_mutasi_grey(
                            $this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status'
                        ) x ON x.id_material = a.id
                        LEFT JOIN tr_satuan s ON (s.i_satuan_code = COALESCE (NULLIF (a.i_satuan_code_tekstil,''),a.i_satuan_code)) AND s.id_company = a.id_company
                        WHERE a.id_company = $this->id_company
                            AND (a.f_status = TRUE OR x.n_saldo_akhir > 0)
                            AND (a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%')
                            ORDER BY a.e_material_name ASC $paginate
                    SQL;

                    return $this->db->query($sql);
                    break;

                /** cutting */
                case in_array($ibagian, $this->list_bagian_unit_cutting):

                    // SEMUA
                    if ($filter_cutting === '0') {

                        $ibagian_arr = 'NULL';

                        // INTERNAL
                    } else if ($filter_cutting === '00') {

                        $internal = $this->db->query("
                            select id from tr_bagian where f_status = true and i_type = '07' and id_company = $this->id_company and coalesce(id_kategori_jahit, 1) = 1
                        ")->result();;

                        $ids = array_column($internal, 'id');
                        $ibagian_arr = '{' . implode(',', $ids) . '}';
                        $ibagian_arr = "'$ibagian_arr'";

                        // EKSTERNAL
                    } else if ($filter_cutting === '000') {

                        $eksternal = $this->db->query("
                            select * from tr_bagian where f_status = true and i_type = '07' and ( (id_company = $this->id_company and coalesce(id_kategori_jahit, 1) = 2) or (id_company <> $this->id_company and coalesce(id_kategori_jahit, 1) = 1) )
                        ")->result();

                        $ids = array_column($eksternal, 'id');
                        $ibagian_arr = '{' . implode(',', $ids) . '}';
                        $ibagian_arr = "'$ibagian_arr'";

                        // SATU
                    } else {
                        $ibagian_arr = '{' . $filter_cutting . '}';
                        $ibagian_arr = "'$ibagian_arr'";
                    }

                    $ibagian = '';
                    /*$sql = <<<SQL
                            SELECT e.short, d.e_bagian_name, b.i_material, b.e_material_name, c.e_satuan_name,  x.*
                            FROM f_mutasi_cutting_new($this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
                            INNER JOIN tr_material b ON b.id = x.id_material
                            INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company
                            INNER JOIN tr_bagian d ON d.i_bagian = x.i_bagian AND d.id_company = x.id_company
                            INNER JOIN public.company e ON e.id = d.id_company
                            WHERE b.i_material ILIKE '%$search%' OR b.e_material_name ILIKE '%$search%'
                            ORDER BY 1, 2 ASC $paginate
                    SQL;*/

                    $sql_new = "
                        select b.short, c.i_product_wip, concat(c.e_product_wipname, '', d.e_color_name, '',e.e_size_name) as e_product_name,
                        concat(f2.short, ' - ', f.i_bagian,' - ',f.e_bagian_name) as e_bagian_name, g.id as id_material, g.i_material, g.e_material_name, h.e_satuan_name,
                        sawal, n_masuk, n_retur, n_stb, sahir, sahir_product
                        from f_mutasi_cutting_new_v2($this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', $ibagian_arr, '6') a
                        inner join public.company b on (a.id_company_ref = b.id)
                        inner join tr_product_wip c on (a.id_product_wip = c.id)
                        inner join tr_color d on (c.i_color = d.i_color and c.id_company = d.id_company)
                        inner join tr_size e on (c.id_size = e.id)
                        inner join tr_bagian f on (a.id_bagian = f.id)
                        inner join public.company f2 on (f.id_company = f2.id)
                        inner join tr_material g on (a.id_material = g.id)
                        inner join tr_satuan h on (g.i_satuan_code = h.i_satuan_code and g.id_company = h.id_company)
                        WHERE (
                            g.i_material ILIKE '%$search%'
                            OR g.e_material_name ILIKE '%$search%'
                            OR concat(c.e_product_wipname, '', d.e_color_name, '',e.e_size_name) ILIKE '%$search%'
                            OR c.i_product_wip ILIKE '%$search%'
                        )
                        $paginate
                    ";

                    return $this->db->query($sql_new);
                    break;

                default:
                    break;
            }
        } elseif ($laporan == 'exp_mutasi_makloon') {
            if (strlen($search) > 0) {
                $like = "AND (
                    coalesce(y.i_product_base, z.i_material) ILIKE '%$search%' OR
                    coalesce(y.e_product_basename, z.e_material_name) ILIKE '%$search%' OR
                    e_class_name ILIKE '%$search%'
                ) ";
            }

            $from = '';
            if ($i_type == $this->JAHIT) {
                $from = "SELECT *, 0 as n_masuk_lain, 0 as n_keluar_lain, 'tr_product_base' as e_table_name FROM produksi.f_mutasi_unit_jahit_external('$this->id_company', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$isupplier', '$i_status') x";
            } else if ($i_type == $this->PACKING) {
                $from = "SELECT *, 0 as n_masuk_lain, 0 as n_keluar_lain, 'tr_product_base' as e_table_name FROM produksi.f_mutasi_unit_packing_external('$this->id_company', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$isupplier', '$i_status') x";
            } else if ($i_type == $this->GREY) {
                $from = "SELECT *, 'tr_material' as e_table_name FROM produksi.f_mutasi_unit_grey_external('$this->id_company', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$isupplier', '$i_status') x";
            } else if ($i_type == $this->PENGESETAN) {
                $from = "SELECT *, 0 as n_masuk_lain, 0 as n_keluar_lain, 'tm_panel_item' as e_table_name FROM produksi.f_mutasi_unit_pengesetan_external('$this->id_company', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$isupplier', '$i_status') x";
            } else if ($i_type == $this->FINISHING) {
                $from = "SELECT *, 0 as n_masuk_lain, 0 as n_keluar_lain, 'tr_product_base' as e_table_name FROM produksi.f_mutasi_unit_finishing_external('$this->id_company', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$isupplier', '$i_status') x";
            }

            return $this->db->query("
                WITH CTE AS (
                    $from
                )
                SELECT x.id_product as id_product_base, x.id_supplier, sup.e_supplier_name, comp.name as e_company_name, coalesce(y.i_product_base, z.i_material, w.i_panel) as i_product_base, coalesce(y.e_product_basename, z.e_material_name, w.i_panel) as e_product_basename, coalesce(y.e_color_name, '') as e_color_name, coalesce(y.e_remark, '') as e_size_name, coalesce(y.e_class_name, '') as e_class_name,
                    n_saldo_awal, n_masuk, n_masuk_lain, n_keluar, n_keluar_lain, n_retur,
                    n_saldo_akhir, n_so, n_selisih
                FROM CTE x
                INNER JOIN tr_supplier sup ON sup.id = x.id_supplier
                INNER JOIN public.company comp ON comp.id = x.id_company
                LEFT JOIN (
                    SELECT a.id as id_product_base, a.id_company, a.i_product_base, a.e_product_basename, b.e_color_name, d.e_class_name, s.e_remark, a.f_status, 'tr_product_base' as e_table_name
                    FROM tr_product_base a
                    INNER JOIN tr_color b ON
                    (a.id_company = b.id_company
                        AND a.i_color = b.i_color)
                    INNER JOIN tr_class_product d ON
                    (d.id = a.id_class_product)
                    LEFT JOIN tr_size s ON
                    s.id = a.id_size
                    WHERE a.f_status = 't'
                ) y ON (x.id_product = y.id_product_base and y.e_table_name = x.e_table_name)
                LEFT JOIN (
                    SELECT a.id as id_material, a.id_company, a.i_material, a.e_material_name, b.e_satuan_name, a.f_status, 'tr_material' as e_table_name
                    FROM tr_material a
                    INNER JOIN tr_satuan b on b.i_satuan_code = a.i_satuan_code and b.id_company = a.id_company
                    WHERE a.f_status = 't'
                ) z ON (x.id_product = z.id_material and z.e_table_name = x.e_table_name)
                LEFT JOIN (
                    SELECT a.id as id_panel, ab.id_company, a.i_panel, a.bagian, b.e_satuan_name, a.f_status, 'tm_panel_item' as e_table_name
                    FROM tm_panel_item a
                    INNER JOIN tr_product_wip ab on ab.id = a.id_product_wip
                    INNER JOIN tr_satuan b on b.i_satuan_code = ab.i_satuan_code and b.id_company = ab.id_company
                    WHERE a.f_status = 't'
                ) w ON (x.id_product = w.id_panel and w.e_table_name = x.e_table_name)
                WHERE (
                    (y.id_company = $this->id_company AND (y.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk + x.n_keluar + x.n_retur + x.n_so) > 0))
                    OR
                    (z.id_company = $this->id_company AND (z.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk + x.n_keluar + x.n_retur + x.n_so) > 0))
                    OR
                    (w.id_company = $this->id_company AND (w.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk + x.n_keluar + x.n_retur + x.n_so) > 0))
                ) $like
                ORDER BY coalesce(y.e_class_name, null), coalesce(y.i_product_base, z.i_material, w.i_panel), coalesce(y.e_product_basename, z.e_material_name, w.bagian), coalesce(y.e_color_name, null)
                $paginate
            ");
        } else if ($laporan == 'exp_mutasi_material') {
            if (strlen($search) > 0) {
                $like = "AND (
                    b.i_material ILIKE '%$search%' OR
                    b.e_material_name ILIKE '%$search%'
                ) ";
            }

            return $this->db->query("
                SELECT * from (
                    SELECT b.i_material, b.e_material_name, round(a.n_saldo_awal,4) AS n_saldo_awal, round(a.n_masuk_1,4) AS n_masuk_1, round(a.n_masuk_2,4) AS n_masuk_2, round(a.n_keluar_1,4) AS n_keluar_1, round(a.n_keluar_2,4) AS n_keluar_2, round(a.n_keluar_3,4) AS n_keluar_3, round(a.n_saldo_akhir,4) AS n_saldo_akhir, round(a.n_so,4) AS n_so, round(a.n_selisih,4) AS n_selisih
                    FROM f_mutasi_material_finishing('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') a
                    INNER JOIN tr_material b ON (b.id = a.id_material)
                    union all
                    SELECT b.i_material, b.e_material_name, round(a.n_saldo_awal,4) AS n_saldo_awal, round(a.n_masuk_1,4) AS n_masuk_1, round(a.n_masuk_2,4) AS n_masuk_2, round(a.n_keluar_1,4) AS n_keluar_1, round(a.n_keluar_2,4) AS n_keluar_2, round(a.n_keluar_3,4) AS n_keluar_3, round(a.n_saldo_akhir,4) AS n_saldo_akhir, round(a.n_so,4) AS n_so, round(a.n_selisih,4) AS n_selisih
                    FROM f_mutasi_material_pengadaan('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') a
                    INNER JOIN tr_material b ON (b.id = a.id_material)
                ) as x
                ORDER BY i_material
                $paginate;
            ");
        } else if ($laporan == 'exp_transaction_makloon') {
            $sql = null;
            switch (true) {
                case $i_type == $this->PACKING:
                    $sql = $this->get_sql_data_transaction_makloon_unit_packing($isupplier, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->JAHIT:
                    $sql = $this->get_sql_data_transaction_makloon_unit_jahit($isupplier, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->GREY:
                    $sql = $this->get_sql_data_transaction_makloon_unit_grey($isupplier, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                default:
                    break;
            }
            return $this->db->query($sql);
        } else if ($laporan == 'exp_transaction') {
            $i_type = $this->get_row_bagian($this->id_company, $ibagian, 'i_type');

            if ($ibagian == 'UJ00') {
                $i_type = $this->JAHIT;
                $ibagian = '';
            }

            if ($ibagian == 'PACK00') {
                $i_type = $this->PACKING;
                $ibagian = $filter_packing;
            }

            if ($ibagian == 'CUT00') {
                $i_type = $this->CUTTING;
                $ibagian = $filter_cutting;
            }

            $report_type = null;
            if (@$this->input->get('report_type') != null) {
                $report_type = $this->input->get('report_type');
            }

            $sql = null;
            switch (true) {
                case $i_type == $this->FINISHING and $report_type == 'material':
                    $sql = $this->get_sql_data_transaction_finishing_material($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->FINISHING:
                    $sql = $this->get_sql_data_transaction_finishing($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->PACKING:
                    $sql = $this->get_sql_data_transaction_packing($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->JAHIT:
                    $sql = $this->get_sql_data_transaction_jahit($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->CUTTING:
                    $sql = $this->get_sql_data_transaction_cutting($ibagian, $dfrom, $dto, $search, $paginate, $id_material = null, $i_status);
                    break;

                case $i_type == $this->PENGADAAN and $report_type == 'material':
                    $sql = $this->get_sql_data_transaction_pengadaan_material($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->PENGADAAN:
                    $sql = $this->get_sql_data_transaction_pengadaan_product($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->PENGESETAN and @$this->input->get('is_barang_jadi') == 1:
                    $sql = $this->get_sql_data_transaction_pengesetan_barang_jadi($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->PENGESETAN:
                    $sql = $this->get_sql_data_transaction_pengesetan($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->GREY:
                    $sql = $this->get_sql_data_transaction_grey($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->WARPING:
                    $sql = $this->get_sql_data_transaction_warping($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    break;

                case $i_type == $this->KNITTING:
                    if (@$_GET['report_type'] == null || $_GET['report_type'] == 'benang') {
                        $sql = $this->get_sql_data_transaction_knitting_category_benang($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    }
                    if (@$_GET['report_type'] == 'grey') {
                        $sql = $this->get_sql_data_transaction_knitting_category_grey($ibagian, $dfrom, $dto, $search, $paginate, $i_status);
                    }
                    break;

                default:
                    break;
            }
            return $this->db->query($sql);
        } else if ($laporan == 'exp_tracing') {
            if (strlen($search) > 0) {
                $like = "AND (
                    i_product_base ILIKE '%$search%' OR
                    e_product_basename ILIKE '%$search%'
                ) ";
            }

            // $sql = <<<SQL
            //         SELECT a.i_product_base, a.e_product_basename, c.e_color_name, e.e_status_produksi, f.e_nama_kelompok, g.e_type_name, h.e_brand_name,
            //             0 as n_fc_distributor,
            //             COALESCE(f1.n_fc_produksi, 0) AS n_fc_produksi,
            //             COALESCE(f2.n_uraian_fc_jahit, 0) AS n_uraian_fc_jahit,
            //             COALESCE(f3.n_saldo_akhir, 0) AS n_posisi_pengesetan,
            //             COALESCE(f4.n_saldo_akhir, 0) AS n_posisi_pengadaan,
            //             COALESCE(f5.n_saldo_akhir, 0) AS n_posisi_unit_jahit,
            //             COALESCE(f6.n_saldo_akhir, 0) AS n_posisi_finishing,
            //             COALESCE(f7.n_saldo_akhir, 0) AS n_posisi_packing,
            //             COALESCE(f7.n_saldo_akhir, 0) AS n_posisi_gudang_jadi,
            //             COALESCE(l1.n_sisa_forecast, 0) AS n_sisa_forecast
            //         FROM tr_product_base a
            //         INNER JOIN tr_product_wip b ON b.id_product_base = a.id
            //         INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
            //         INNER JOIN tr_size d ON d.id = a.id_size
            //         LEFT JOIN tr_status_produksi e ON e.i_status_produksi = a.i_status_produksi
            //         LEFT JOIN tr_kelompok_barang f ON f.i_kode_group_barang = a.i_kode_group_barang AND f.i_kode_kelompok = a.i_kode_kelompok AND f.id_company = a.id_company
            //         LEFT JOIN tr_item_type g ON g.i_kode_kelompok = a.i_kode_kelompok AND g.i_type_code = a.i_type_code AND g.id_company = a.id_company
            //         LEFT JOIN tr_brand h ON h.i_brand = a.i_brand AND h.id_company = a.id_company
            //         /** fc produksi */
            //         LEFT JOIN (
            //                     SELECT a.id_product, sum(a.n_quantity) n_fc_produksi
            //                     FROM  tm_forecast_produksi_item a
            //                     INNER JOIN tm_forecast_produksi b ON b.id = a.id_forecast
            //                     WHERE b.id_company = $this->id_company
            //                         AND i_status::TEXT = ANY (string_to_array('$i_status', ','))
            //                         AND (b.periode = to_char('$dfrom'::DATE, 'YYYYMM') OR b.periode = to_char('$dto'::date, 'YYYYMM'))
            //                         GROUP BY 1
            //         ) f1 ON f1.id_product = a.id
            //         /** uraian fc jahit */
            //         LEFT JOIN (
            //                     SELECT a.id_product_wip, sum(a.n_quantity) n_uraian_fc_jahit
            //                     FROM tm_uraianjahit_item a
            //                     INNER JOIN tm_uraianjahit b ON b.id = a.id_document
            //                     WHERE b.id_company = $this->id_company
            //                         AND b.i_status = '6'
            //                         AND b.d_document BETWEEN '$dfrom' AND '$dto'
            //                         GROUP BY 1
            //         ) f2 ON f2.id_product_wip = b.id
            //         /** posisi pengesetan */
            //         LEFT JOIN (
            //                     SELECT id_company, id_product_wip, sum(CAST(n_saldo_akhir AS INT4)) n_saldo_akhir
            //                     FROM f_mutasi_saldoawal_pengesettan_produk($this->id_company, '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
            //                     GROUP BY 1, 2
            //         ) f3 ON f3.id_product_wip = b.id
            //         LEFT JOIN (
            //                     SELECT id_company, id_product_wip, sum(n_saldo_akhir) n_saldo_akhir
            //                     FROM produksi.f_mutasi_pengadaan($this->id_company, '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
            //                     GROUP BY 1, 2
            //         ) f4 ON f4.id_product_wip = b.id
            //         LEFT JOIN (
            //                     /*SELECT id_company, id_product_base, sum(saldo_akhir) n_saldo_akhir
            //                     FROM f_mutasi_unitjahit_baca_external($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
            //                     GROUP BY 1, 2*/
            //                     SELECT id_product_base, sum(saldo_akhir) n_saldo_akhir
            //                     FROM f_mutasi_unitjahit_baca_external($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
            //                     GROUP BY 1
            //         ) f5 ON f5.id_product_base = a.id
            //         LEFT JOIN (
            //                     SELECT a.id_company, id_product_base, sum(n_saldo_akhir) n_saldo_akhir
            //                     FROM f_mutasi_wip($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','') a
            //                     INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company AND b.i_type = '23'
            //                     GROUP BY 1, 2
            //         ) f6 ON f6.id_product_base = a.id
            //         LEFT JOIN (
            //                     SELECT id_company, id_product_base, sum(n_saldo_akhir) n_saldo_akhir
            //                     FROM f_mutasi_stock_packing($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
            //                     GROUP BY 1, 2
            //         ) f7 ON f7.id_product_base = a.id
            //         LEFT JOIN (
            //                     SELECT id_company, id_product_base, sum(n_saldo_akhir) n_saldo_akhir
            //                     FROM f_mutasi_stock_gudang_jadi_git($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
            //                     GROUP BY 1, 2
            //         ) f8 ON f8.id_product_base = a.id,
            //         LATERAL (
            //                 SELECT n_fc_produksi
            //                     -COALESCE(f3.n_saldo_akhir, 0)
            //                     -COALESCE(f4.n_saldo_akhir, 0)
            //                     -COALESCE(f5.n_saldo_akhir, 0)
            //                     -COALESCE(f6.n_saldo_akhir, 0)
            //                     -COALESCE(f7.n_saldo_akhir, 0)
            //                     -COALESCE(f7.n_saldo_akhir, 0)
            //                 AS n_sisa_forecast
            //         )l1
            //         WHERE a.id_company = $this->id_company $like ORDER BY i_product_base ASC $paginate
            // SQL;

            $sql = "
                with cte as (
                    select id_product_wip, id_panel_item, sum(n_saldo_akhir) as n_saldo_akhir
                    FROM f_mutasi_saldoawal_pengesettan($this->id_company, '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','', '6') a
                    group by 1,2
                ), base as  (
                    select distinct b.id_product_wip, b.id_marker, b.id as id_panel_item, n_qty_penyusun from cte a
                    INNER JOIN tm_panel_item b ON (b.id_product_wip  = a.id_product_wip)
                    where b.f_status = true
                ), base2 as (
                    select a.id_product_wip, a.id_marker, min(CEIL(b.n_saldo_akhir/NULLIF(a.n_qty_penyusun,0))) n_saldo_akhir from base a
                    left join cte b on (a.id_panel_item = b.id_panel_item)
                    group by 1,2
                ) SELECT a.i_product_base, a.e_product_basename, c.e_color_name, e.e_status_produksi, f.e_nama_kelompok, g.e_type_name, h.e_brand_name,
                    COALESCE(f0.n_fc, 0) AS n_fc_distributor,
                    COALESCE(f1.n_fc_produksi, 0) AS n_fc_produksi,
                    COALESCE(f2.n_uraian_fc_jahit, 0) AS n_uraian_fc_jahit,
                    COALESCE(f3.n_saldo_akhir, 0) AS n_posisi_pengesetan,
                    COALESCE(f4.n_saldo_akhir, 0) AS n_posisi_pengadaan,
                    COALESCE(f5.n_saldo_akhir, 0) AS n_posisi_unit_jahit,
                    COALESCE(f6.n_saldo_akhir, 0) AS n_posisi_finishing,
                    COALESCE(f7.n_saldo_akhir, 0) AS n_posisi_packing,
                    COALESCE(f8.n_saldo_akhir, 0) AS n_posisi_gudang_jadi,
                    COALESCE(l1.n_sisa_forecast, 0) AS n_sisa_forecast
                FROM tr_product_base a
                INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                INNER JOIN tr_size d ON d.id = a.id_size
                LEFT JOIN tr_status_produksi e ON e.i_status_produksi = a.i_status_produksi
                LEFT JOIN tr_kelompok_barang f ON f.i_kode_group_barang = a.i_kode_group_barang AND f.i_kode_kelompok = a.i_kode_kelompok AND f.id_company = a.id_company
                LEFT JOIN tr_item_type g ON g.i_kode_kelompok = a.i_kode_kelompok AND g.i_type_code = a.i_type_code AND g.id_company = a.id_company
                LEFT JOIN tr_brand h ON h.i_brand = a.i_brand AND h.id_company = a.id_company
                /** FC Distributor */
                LEFT JOIN (
                    SELECT id_product, sum(n_fc) AS n_fc FROM (
                        SELECT a.id_company, id_customer, periode, b.id_product, sum(b.n_quantity) AS n_fc
                        FROM (
                            SELECT DISTINCT ON (id_customer, periode, i_bagian) id, id_customer , id_company , periode
                            FROM produksi.tm_forecast_distributor
                            WHERE id_company = $this->id_company AND f_over_budget = FALSE
                            AND i_status = '6'
                            AND periode BETWEEN to_char('$dfrom'::DATE, 'YYYYMM') AND to_char('$dto'::date, 'YYYYMM')
                            ORDER BY id_customer, periode, i_bagian, id  DESC
                        ) a
                        INNER JOIN produksi.tm_forecast_distributor_item b ON (b.id_forecast = a.id)
                        WHERE n_quantity > 0
                        GROUP BY 1,2,3,4
                        UNION ALL
                        SELECT a.id_company, a.id_customer,  periode, b.id_product, sum(b.n_quantity) AS n_fc
                        FROM produksi.tm_forecast_distributor a
                        INNER JOIN produksi.tm_forecast_distributor_item b ON (b.id_forecast = a.id)
                        WHERE n_quantity > 0 AND a.id_company = $this->id_company AND f_over_budget = TRUE
                        AND a.i_status = '6'
                        AND periode BETWEEN to_char('$dfrom'::DATE, 'YYYYMM') AND to_char('$dto'::date, 'YYYYMM')
                        GROUP BY 1,2,3,4
                        /* FORECAST */
                    ) a
                    GROUP BY 1
                    ORDER BY 1
                ) f0 ON (f0.id_product = a.id)
                /** fc produksi */
                LEFT JOIN (
                    SELECT a.id_product, sum(a.n_quantity) n_fc_produksi
                    FROM  tm_forecast_produksi_item a
                    INNER JOIN tm_forecast_produksi b ON b.id = a.id_forecast
                    WHERE b.id_company = $this->id_company AND b.i_status = '6'
                    AND b.periode BETWEEN to_char('$dfrom'::DATE, 'YYYYMM') AND to_char('$dto'::date, 'YYYYMM')
                    GROUP BY 1
                    ORDER BY 1
                ) f1 ON f1.id_product = a.id
                /** uraian fc jahit */
                LEFT JOIN (
                    SELECT a.id_product_wip, sum(a.n_quantity) n_uraian_fc_jahit
                    FROM tm_uraianjahit_item a
                    INNER JOIN tm_uraianjahit b ON b.id = a.id_document
                    INNER JOIN tm_fcjahit c ON (c.id = b.id_referensi)
                    WHERE b.id_company = $this->id_company AND b.i_status = '6'
                        AND c.i_periode BETWEEN to_char('$dfrom'::DATE, 'YYYYMM') AND to_char('$dto'::date, 'YYYYMM')
                        GROUP BY 1
                        ORDER BY 1
                ) f2 ON f2.id_product_wip = b.id
                /** posisi pengesetan */
                LEFT JOIN (
                    /* select id_product_wip, sum(n_saldo_akhir) as n_saldo_akhir from base2 group by 1 */
                    SELECT id_product_wip, min(n_saldo_akhir) AS n_saldo_akhir
                    FROM f_mutasi_saldoawal_pengesettan_panel($this->id_company, '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','', '6')
                    GROUP BY 1
                ) f3 ON f3.id_product_wip = b.id
                LEFT JOIN (
                    SELECT id_company, id_product_wip, sum(n_saldo_akhir) n_saldo_akhir
                    FROM produksi.f_exp_mutasi_pengadaan($this->id_company, '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto')
                    GROUP BY 1, 2
                ) f4 ON f4.id_product_wip = b.id
                LEFT JOIN (
                    /*SELECT id_product_base, sum(saldo_akhir) n_saldo_akhir
                    FROM f_mutasi_unitjahit_baca_external($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
                    GROUP BY 1*/
                    SELECT id_product_base, sum(n_saldo_akhir) AS  n_saldo_akhir
                    FROM f_mutasi_unit_jahit_all($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto')
                    GROUP BY 1
                ) f5 ON f5.id_product_base = a.id
                LEFT JOIN (
                            SELECT a.id_company, id_product_base, sum(n_saldo_akhir) n_saldo_akhir
                            FROM f_mutasi_wip($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','') a
                            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company AND b.i_type = '23'
                            GROUP BY 1, 2
                ) f6 ON f6.id_product_base = a.id
                LEFT JOIN (
                            /*SELECT id_company, id_product_base, sum(n_saldo_akhir) n_saldo_akhir
                            FROM f_mutasi_stock_packing($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
                            GROUP BY 1, 2*/
                            SELECT id_product_base, sum(n_saldo_akhir) AS  n_saldo_akhir
                            FROM f_mutasi_unit_packing_all($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto')
                            GROUP BY 1
                ) f7 ON f7.id_product_base = a.id
                LEFT JOIN (
                            SELECT id_company, id_product_base, sum(n_saldo_akhir) n_saldo_akhir
                            FROM f_mutasi_stock_gudang_jadi_git($this->id_company,'$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto','')
                            GROUP BY 1, 2
                ) f8 ON f8.id_product_base = a.id,
                LATERAL (
                        SELECT GREATEST(n_fc_produksi
                            -COALESCE(f3.n_saldo_akhir, 0)
                            -COALESCE(f4.n_saldo_akhir, 0)
                            -COALESCE(f5.n_saldo_akhir, 0)
                            -COALESCE(f6.n_saldo_akhir, 0)
                            -COALESCE(f7.n_saldo_akhir, 0)
                            -COALESCE(f8.n_saldo_akhir, 0),0)
                        AS n_sisa_forecast
                )l1
                WHERE a.id_company = $this->id_company $like ORDER BY i_product_base ASC $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_produksi_unit') {

            $sheet1_query1 = $this->db->query("
                select i_document as nama_unit from tm_sj where id_company = $this->id_company limit 10
            ");

            $sheet1_query2 = $this->db->query("
                select i_document as nama_unit from tm_sjp where id_company = $this->id_company limit 15
            ");

            $sheet1_query3 = $this->db->query("
                select i_document as penjualan from tm_nota_penjualan where id_company = $this->id_company limit 25
            ");

            $sheet1_query4 = $this->db->query("
                select e_nama_kelompok as kategori from tr_kelompok_barang where id_company = $this->id_company limit 40
            ");

            $sheet1_query5 = $this->db->query("
                select e_product_basename as nama_product from tr_product_base where id_company = $this->id_company limit 50
            ");

            $sheet2_query1 = $this->db->query("
                SELECT 'x' AS x
                FROM generate_series(1, 10);
            ");

            $sheet2_query2 = $this->db->query("
                SELECT 'x' AS x
                FROM generate_series(1, 15);
            ");

            $sheet2_query3 = $this->db->query("
                SELECT 'x' AS x
                FROM generate_series(1, 20);
            ");

            $sheet2_query4 = $this->db->query("
                SELECT 'x' AS x
                FROM generate_series(1, 25);
            ");

            $sheet2_query5 = $this->db->query("
                SELECT 'x' AS x
                FROM generate_series(1, 30);
            ");

            $query = [
                'sheet1_query1' => $sheet1_query1,
                'sheet1_query2' => $sheet1_query2,
                'sheet1_query3' => $sheet1_query3,
                'sheet1_query4' => $sheet1_query4,
                'sheet1_query5' => $sheet1_query5,
                'sheet2_query1' => $sheet2_query1,
                'sheet2_query2' => $sheet2_query2,
                'sheet2_query3' => $sheet2_query3,
                'sheet2_query4' => $sheet2_query4,
                'sheet2_query5' => $sheet2_query5,
            ];

            return $query;
        } else if ($laporan == 'exp_mutasi_stok_pg_gdjd') {
            if (strlen($search) > 0) {
                $like = "AND (
                    b.i_product_base ILIKE '%$search%' OR
                    b.e_product_basename ILIKE '%$search%'
                ) ";
            }

            $sql = "WITH base_types AS (
                        SELECT id AS id_type, initcap(e_type_name) as e_type_name, n_urut_report FROM produksi.tr_type WHERE id IN (4, 15, 16, 18, 37)
                    ), mutasi_source AS (
                        SELECT * FROM produksi.tm_mutasi_stokbase_cron WHERE id_company = $this->id_company AND i_periode = '$i_periode'
                    ), base_data AS (
                        select a.id_product_base, t.id_type, t.e_type_name, t.n_urut_report, COALESCE(c.n_saldo_awal, 0)  AS awal, COALESCE(c.n_masuk, 0) AS masuk,
                            COALESCE(c.n_keluar, 0) AS keluar, COALESCE(c.n_saldo_akhir, 0) AS akhir
                        FROM (
                            SELECT DISTINCT id_product_base FROM mutasi_source
                        ) a
                        CROSS JOIN base_types t
                        LEFT JOIN mutasi_source c ON c.id_product_base = a.id_product_base AND c.id_type = t.id_type
                    )
                    SELECT
                        id_product_base, b.i_product_base , b.e_product_basename, c.e_color_name, e.e_size_name, b.i_satuan_code , jsonb_agg(jsonb_build_object(
                            'e_type_name', e_type_name,
                            'awal', awal,
                            'masuk', masuk,
                            'keluar', keluar,
                            'akhir', akhir
                        ) ORDER BY n_urut_report) AS data_by_type
                    from base_data a
                    inner join tr_product_base b on (a.id_product_base = b.id)
                    inner join tr_color c on (b.i_color = c.i_color and b.id_company = c.id_company)
                    left join tr_size e on (b.id_size = e.id)
                    WHERE b.id_company = '$this->id_company' $like
                    GROUP BY 1,2,3,4,5,6
                    ORDER by 2 asc
                    $paginate
                ";

            return $this->db->query($sql);
        }
    }

    public function data_exp_ppic($search, $offset, $limit, $dfrom, $dto, $type, $no_limit = true, $d_jangka_awal, $d_jangka_akhir, $periode)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $akhir = DateTime::createFromFormat('Y-m-d', $dto);
        $periode_akhir = $akhir->format('Ym');

        if ($type == 'perbrand') {
            $query = "
                select
                    c.e_brand_name as type_ppic,
                    sum(a.sawal) as sawal,
                    0 as fc,
                    sum(a.urai) as urai,
                    sum(a.c1) as c1,
                    sum(a.c2) as c2,
                    sum(a.c3) as c3,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    sum(a.d) as d,
                    sum(a.x) as x,
                    sum(a.y) as y,
                    sum(a.n_adjustment) as n_adjustment,
                    round(COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00) * 100, 0),2) AS fc_urai,
	                round(COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00) * 100, 0),2) as c4_urai,
                    round(COALESCE(sum(x) / NULLIF(sum(d), 0.00) * 100, 0),2) as x_d,
                    ROUND(
                        COALESCE(
                            SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0) * 100,
                            0
                        ),
                    2) AS d_c4,
                    sum(a.sahir) as sahir
                from cte a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_brand c on b.i_brand = c.i_brand and b.id_company = c.id_company
                where a.id_company = $this->id_company
                and c.e_brand_name ILIKE '%$search%'
                group by 1
                union all
                select d.e_brand_name as type_ppic, 0 as sawal, sum(b.n_quantity) as fc, 0 as urai, 0 as c1, 0 as c2, 0 as c3, 0 as c4,
                0 as d, 0 as x, 0 as y, 0 as n_adjustment, 0 as fc_urai, 0 as c4_urai, 0 as x_d, 0 as d_c4, 0 as sahir
                from tm_forecast_produksi a
                inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                inner join tr_product_base c on b.id_product = c.id and b.id_company = c.id_company
                inner join tr_brand d on c.i_brand = d.i_brand and c.id_company = d.id_company
                where a.id_company = $this->id_company and a.periode between '$periode' and '$periode_akhir'
                and a.i_status = '6'
                group by 1
            ";
        } else if ($type == 'persubkategori') {
            $query = "
                select
                    c.e_type_name as type_ppic,
                    sum(a.sawal) as sawal,
                    0 as fc,
                    sum(a.urai) as urai,
                    sum(a.c1) as c1,
                    sum(a.c2) as c2,
                    sum(a.c3) as c3,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    sum(a.d) as d,
                    sum(a.x) as x,
                    sum(a.y) as y,
                    sum(a.n_adjustment) as n_adjustment,
                    round(COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00) * 100, 0),2) AS fc_urai,
	                round(COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00) * 100, 0),2) as c4_urai,
                    round(COALESCE(sum(x) / NULLIF(sum(d), 0.00) * 100, 0),2) as x_d,
                    ROUND(
                        COALESCE(
                            SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0) * 100,
                            0
                        ),
                    2) AS d_c4,
                    sum(a.sahir) as sahir
                from cte a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_item_type c on b.i_type_code = c.i_type_code and b.id_company = c.id_company
                where a.id_company = $this->id_company
                and c.e_type_name ILIKE '%$search%'
                group by 1
                union all
                select d.e_type_name as type_ppic, 0 as sawal, sum(b.n_quantity) as fc, 0 as urai, 0 as c1, 0 as c2, 0 as c3, 0 as c4,
                0 as d, 0 as x, 0 as y, 0 as n_adjustment, 0 as fc_urai, 0 as c4_urai, 0 as x_d, 0 as d_c4, 0 as sahir
                from tm_forecast_produksi a
                inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                inner join tr_product_base c on b.id_product = c.id and b.id_company = c.id_company
                inner join tr_item_type d on c.i_type_code = d.i_type_code and c.id_company = d.id_company
                where a.id_company = $this->id_company and a.periode between '$periode' and '$periode_akhir'
                and a.i_status = '6'
                group by 1
            ";
        } else if ($type == 'perkategoripenjualan') {
            $query = "
                select
                    c.e_class_name as type_ppic,
                    sum(a.sawal) as sawal,
                    0 as fc,
                    sum(a.urai) as urai,
                    sum(a.c1) as c1,
                    sum(a.c2) as c2,
                    sum(a.c3) as c3,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    sum(a.d) as d,
                    sum(a.x) as x,
                    sum(a.y) as y,
                    sum(a.n_adjustment) as n_adjustment,
                    round(COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00) * 100, 0),2) AS fc_urai,
	                round(COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00) * 100, 0),2) as c4_urai,
                    round(COALESCE(sum(x) / NULLIF(sum(d), 0.00) * 100, 0),2) as x_d,
                    ROUND(
                        COALESCE(
                            SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0) * 100,
                            0
                        ),
                    2) AS d_c4,
                    sum(a.sahir) as sahir
                from cte a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_class_product c on b.id_class_product = c.id
                where a.id_company = $this->id_company
                and c.e_class_name ILIKE '%$search%'
                group by 1
                union all
                select d.e_class_name as type_ppic, 0 as sawal, sum(b.n_quantity) as fc, 0 as urai, 0 as c1, 0 as c2, 0 as c3, 0 as c4,
                0 as d, 0 as x, 0 as y, 0 as n_adjustment, 0 as fc_urai, 0 as c4_urai, 0 as x_d, 0 as d_c4, 0 as sahir
                from tm_forecast_produksi a
                inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                inner join tr_product_base c on b.id_product = c.id and b.id_company = c.id_company
                inner join tr_class_product d on c.id_class_product = d.id
                where a.id_company = $this->id_company and a.periode between '$periode' and '$periode_akhir'
                and a.i_status = '6'
                group by 1
            ";
        } else if ($type == 'perunit') {
            $query = "
                , unions as (
                    select
                        coalesce(x.e_company_unit, cc.name) as type_ppic,
                        a.sawal as sawal,
                        0 as fc,
                        0 as urai,
                        a.c1 as c1,
                        a.c2 as c2,
                        a.c3 as c3,
                        a.d as d,
                        a.x as x,
                        a.y as y,
                        a.n_adjustment as n_adjustment,
                        a.sahir
                    from cte a
                    LEFT join tr_bagian b on a.id_bagian = b.id
                    left JOIN public.company cc ON (cc.id = b.id_company)
                    left join lateral (
                        select x3.name as e_company_unit from tr_bagian_supplier x1
                        inner join tr_bagian x2 on (x1.id_bagian = x2.id)
                        inner join public.company x3 on (x2.id_company = x3.id)
                        where x1.id_supplier = a.id_supplier and x1.id_company = a.id_company limit 1
                    ) as x on true
                    where a.id_company = $this->id_company
                    union all
                    select 
                        d.name as type_ppic,
                        0 as sawal,
                        0 as fc,
                        coalesce(b.n_quantity,0 ) as urai,
                        0 as c1,
                        0 as c2,
                        0 as c3,
                        0 as d,
                        0 as x,
                        0 as y,
                        0 as n_adjustment,
                        0 as sahir
                    from tm_uraianjahit a
                    inner join tm_uraianjahit_item b on (a.id = b.id_document)
                    inner join tr_product_wip c on (b.id_product_wip = c.id)
                    inner join public.company d on a.id_company_bagian = d.id
                    where a.id_company = $this->id_company
                    and a.i_periode between '$periode' and '$periode_akhir' and b.n_quantity > 0
                    AND a.i_status::TEXT = ANY (string_to_array('6', ',')) 
                ) select 
                    type_ppic,
                    sum(a.sawal) as sawal,
                    sum(a.fc) as fc,
                    sum(a.urai) as urai,
                    sum(a.c1) as c1,
                    sum(a.c2) as c2,
                    sum(a.c3) as c3,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    sum(a.d) as d,
                    sum(a.x) as x,
                    sum(a.y) as y,
                    sum(a.n_adjustment) as n_adjustment,
                    round(COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00) * 100, 0),2) AS fc_urai,
                    round(COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00) * 100, 0),2) as c4_urai,
                    round(COALESCE(sum(x) / NULLIF(sum(d), 0.00) * 100, 0),2) as x_d,
                    ROUND(
                        COALESCE(
                            SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0) * 100,
                            0
                        ),
                    2) AS d_c4,
                    sum(a.sahir) as sahir
                from unions a
                where (type_ppic ILIKE '%$search%')
                group by 1
            ";
        }

        if ($type == 'monthly') {
            $sql =
                "WITH bulan AS (
                    SELECT to_char(gs, 'YYYYMM') AS periode
                    FROM generate_series(
                        DATE '$dfrom',
                        DATE '$dto',
                        INTERVAL '1 month'
                    ) gs
                ), cte as (
                    select * from f_mutasi_produksi_unit_new($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '6')
                ) SELECT
                    to_char(to_date(b.periode, 'YYYYMM'), 'MON YYYY') AS periode,
                    SUM(a.urai) AS urai,
                    SUM(a.sawal) AS sawal,
                    SUM(a.c1) AS c1,
                    SUM(a.c2) AS c2,
                    SUM(a.c3) AS c3,
                    SUM(a.d) AS d,
                    SUM(a.sahir) AS sahir,
                    SUM(a.n_adjustment) AS n_adjustment,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    l1.fc as fc,
                    ROUND(COALESCE(SUM(a.c1 + a.c3 - a.c2) / NULLIF(l1.fc, 0) * 100,0),2) AS c4_fc,
                    round(COALESCE(sum(d) / NULLIF(sum(c1 - c2 + c3), 0.00) * 100, 0),2) as d_c4
                FROM bulan b
                LEFT JOIN cte a ON a.periode = b.periode
                left join (
                    select a.periode, sum(b.n_quantity) as n_quantity from tm_forecast_produksi a
                    inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                    where a.id_company = $this->id_company and a.i_status = '6'
                    group by 1
                ) c on a.periode = c.periode
                , lateral (
                    select coalesce(c.n_quantity, 0) as fc
                ) as l1
                WHERE a.id_company = $this->id_company
                GROUP BY b.periode, l1.fc
                ORDER BY b.periode
                $paginate
            ";
        } else {
            $sql = "
            with base as (
                with cte as (
                    select * from f_mutasi_produksi_unit_new($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '6')
                ) $query
            ) select
                a.type_ppic,
                sum(a.sawal) as sawal,
                sum(a.fc) as fc,
                sum(a.urai) as urai,
                sum(a.c1) as c1,
                sum(a.c2) as c2,
                sum(a.c3) as c3,
                sum(a.c1 + a.c3 - a.c2) AS c4,
                sum(a.d) as d,
                sum(a.x) as x,
                sum(a.y) as y,
                sum(a.n_adjustment) as n_adjustment,
                round(COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00) * 100, 0),2) AS fc_urai,
                round(COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00) * 100, 0),2) as c4_urai,
                round(COALESCE(sum(x) / NULLIF(sum(d), 0.00) * 100, 0),2) as x_d,
                ROUND(
                    COALESCE(
                        SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0) * 100,
                        0
                    ),
                2) AS d_c4,
                sum(a.sahir) as sahir
            from base a
            group by 1 $paginate";
        }

        return $this->db->query($sql);
    }

    public function data_exp_ppic_export($dfrom, $dto, $d_jangka_awal, $d_jangka_akhir, $periode)
    {
        $akhir = DateTime::createFromFormat('Y-m-d', $dto);
        $periode_akhir = $akhir->format('Ym');

        $sql_brand = "
            with base as (
                with cte as (
                    select * from f_mutasi_produksi_unit_new($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '6')
                ) select
                    c.e_brand_name,
                    sum(a.sawal) as sawal,
                    0 as fc,
                    sum(a.urai) as urai,
                    sum(a.c1) as c1,
                    sum(a.c2) as c2,
                    sum(a.c3) as c3,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    sum(a.d) as d,
                    sum(a.x) as x,
                    sum(a.y) as y,
                    SUM(a.n_adjustment) AS n_adjustment,
                    COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00), 0) AS fc_urai,
                    COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00), 0) as c4_urai,
                    COALESCE(sum(x) / NULLIF(sum(d), 0.00), 0) as x_d,
                    COALESCE(
                        SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0),
                        0
                    ) AS d_c4,
                    sum(a.sahir) as sahir
                from cte a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_brand c on b.i_brand = c.i_brand and b.id_company = c.id_company
                where a.id_company = $this->id_company
                group by 1
                union all
                select d.e_brand_name, 0 as sawal, sum(b.n_quantity) as fc, 0 as urai, 0 as c1, 0 as c2, 0 as c3, 0 as c4,
                0 as d, 0 as x, 0 as y, 0 as n_adjustment, 0 as fc_urai, 0 as c4_urai, 0 as x_d, 0 as d_c4, 0 as sahir
                from tm_forecast_produksi a
                inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                inner join tr_product_base c on b.id_product = c.id and b.id_company = c.id_company
                inner join tr_brand d on c.i_brand = d.i_brand and c.id_company = d.id_company
                where a.id_company = $this->id_company and a.periode between '$periode' and '$periode_akhir'
                and a.i_status = '6'
                group by 1
            ) select
                a.e_brand_name,
                sum(a.sawal) as sawal,
                sum(a.fc) as fc,
                sum(a.urai) as urai,
                sum(a.c1) as c1,
                sum(a.c2) as c2,
                sum(a.c3) as c3,
                sum(a.c1 + a.c3 - a.c2) AS c4,
                sum(a.d) as d,
                sum(a.x) as x,
                sum(a.y) as y,
                SUM(a.n_adjustment) AS n_adjustment,
                COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00), 0) AS fc_urai,
                COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00), 0) as c4_urai,
                COALESCE(sum(x) / NULLIF(sum(d), 0.00), 0) as x_d,
                COALESCE(
                    SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0),
                    0
                ) AS d_c4,
                sum(a.sahir) as sahir
            from base a
            group by 1
        ";

        $sql_subkategori = "
            with base as (
                with cte as (
                    select * from f_mutasi_produksi_unit_new($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '6')
                )
                select
                    c.e_type_name as subkategori,
                    sum(a.sawal) as sawal,
                    0 as fc,
                    sum(a.urai) as urai,
                    sum(a.c1) as c1,
                    sum(a.c2) as c2,
                    sum(a.c3) as c3,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    sum(a.d) as d,
                    sum(a.x) as x,
                    sum(a.y) as y,
                    SUM(a.n_adjustment) AS n_adjustment,
                    COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00), 0) AS fc_urai,
                    COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00), 0) as c4_urai,
                    COALESCE(sum(x) / NULLIF(sum(d), 0.00), 0) as x_d,
                    COALESCE(
                        SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0),
                        0
                    ) AS d_c4,
                    sum(a.sahir) as sahir
                from cte a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_item_type c on b.i_type_code = c.i_type_code and b.id_company = c.id_company
                where a.id_company = $this->id_company
                group by 1
                union all
                select d.e_type_name as subkategori, 0 as sawal, sum(b.n_quantity) as fc, 0 as urai, 0 as c1, 0 as c2, 0 as c3, 0 as c4,
                0 as d, 0 as x, 0 as y, 0 as n_adjustment, 0 as fc_urai, 0 as c4_urai, 0 as x_d, 0 as d_c4, 0 as sahir
                from tm_forecast_produksi a
                inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                inner join tr_product_base c on b.id_product = c.id and b.id_company = c.id_company
                inner join tr_item_type d on c.i_type_code = d.i_type_code and c.id_company = d.id_company
                where a.id_company = $this->id_company and a.periode between '$periode' and '$periode_akhir'
                and a.i_status = '6'
                group by 1
            ) select
                a.subkategori,
                sum(a.sawal) as sawal,
                sum(a.fc) as fc,
                sum(a.urai) as urai,
                sum(a.c1) as c1,
                sum(a.c2) as c2,
                sum(a.c3) as c3,
                sum(a.c1 + a.c3 - a.c2) AS c4,
                sum(a.d) as d,
                sum(a.x) as x,
                sum(a.y) as y,
                SUM(a.n_adjustment) AS n_adjustment,
                COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00), 0) AS fc_urai,
                COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00), 0) as c4_urai,
                COALESCE(sum(x) / NULLIF(sum(d), 0.00), 0) as x_d,
                COALESCE(
                    SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0),
                    0
                ) AS d_c4,
                sum(a.sahir) as sahir
            from base a
            group by 1
        ";

        $sql_kategoripenjualan = "
            with base as (
                with cte as (
                    select * from f_mutasi_produksi_unit_new($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '6')
                ) select
                    c.e_class_name as kategoripenjualan,
                    sum(a.sawal) as sawal,
                    0 as fc,
                    sum(a.urai) as urai,
                    sum(a.c1) as c1,
                    sum(a.c2) as c2,
                    sum(a.c3) as c3,
                    sum(a.c1 + a.c3 - a.c2) AS c4,
                    sum(a.d) as d,
                    sum(a.x) as x,
                    sum(a.y) as y,
                    SUM(a.n_adjustment) AS n_adjustment,
                    COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00), 0) AS fc_urai,
                    COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00), 0) as c4_urai,
                    COALESCE(sum(x) / NULLIF(sum(d), 0.00), 0) as x_d,
                    COALESCE(
                        SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0),
                        0
                    ) AS d_c4,
                    sum(a.sahir) as sahir
                from cte a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_class_product c on b.id_class_product = c.id
                where a.id_company = $this->id_company
                group by 1
                union all
                select d.e_class_name as kategoripenjualan, 0 as sawal, sum(b.n_quantity) as fc, 0 as urai, 0 as c1, 0 as c2, 0 as c3, 0 as c4,
                0 as d, 0 as x, 0 as y, 0 as n_adjustment, 0 as fc_urai, 0 as c4_urai, 0 as x_d, 0 as d_c4, 0 as sahir
                from tm_forecast_produksi a
                inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                inner join tr_product_base c on b.id_product = c.id and b.id_company = c.id_company
                inner join tr_class_product d on c.id_class_product = d.id
                where a.id_company = $this->id_company and a.periode between '$periode' and '$periode_akhir'
                and a.i_status = '6'
                group by 1
            ) select
                a.kategoripenjualan,
                sum(a.sawal) as sawal,
                sum(a.fc) as fc,
                sum(a.urai) as urai,
                sum(a.c1) as c1,
                sum(a.c2) as c2,
                sum(a.c3) as c3,
                sum(a.c1 + a.c3 - a.c2) AS c4,
                sum(a.d) as d,
                sum(a.x) as x,
                sum(a.y) as y,
                SUM(a.n_adjustment) AS n_adjustment,
                COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00), 0) AS fc_urai,
                COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00), 0) as c4_urai,
                COALESCE(sum(x) / NULLIF(sum(d), 0.00), 0) as x_d,
                COALESCE(
                    SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0),
                    0
                ) AS d_c4,
                sum(a.sahir) as sahir
            from base a
            group by 1
        ";

        $sql_unit = "
            with cte as (
                select * from f_mutasi_produksi_unit_new($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '6')
            ), unions as (
                select
                    coalesce(x.e_company_unit, cc.name) as type_ppic,
                    a.sawal as sawal,
                    0 as fc,
                    0 as urai,
                    a.c1 as c1,
                    a.c2 as c2,
                    a.c3 as c3,
                    a.d as d,
                    a.x as x,
                    a.y as y,
                    a.n_adjustment as n_adjustment,
                    a.sahir
                from cte a
                LEFT join tr_bagian b on a.id_bagian = b.id
                left JOIN public.company cc ON (cc.id = b.id_company)
                left join lateral (
                    select x3.name as e_company_unit from tr_bagian_supplier x1
                    inner join tr_bagian x2 on (x1.id_bagian = x2.id)
                    inner join public.company x3 on (x2.id_company = x3.id)
                    where x1.id_supplier = a.id_supplier and x1.id_company = a.id_company limit 1
                ) as x on true
                where a.id_company = $this->id_company
                union all
                select 
                    d.name as type_ppic,
                    0 as sawal,
                    0 as fc,
                    coalesce(b.n_quantity,0 ) as urai,
                    0 as c1,
                    0 as c2,
                    0 as c3,
                    0 as d,
                    0 as x,
                    0 as y,
                    0 as n_adjustment,
                    0 as sahir
                from tm_uraianjahit a
                inner join tm_uraianjahit_item b on (a.id = b.id_document)
                inner join tr_product_wip c on (b.id_product_wip = c.id)
                inner join public.company d on a.id_company_bagian = d.id
                where a.id_company = $this->id_company
                and a.i_periode between '$periode' and '$periode_akhir' and b.n_quantity > 0
                AND a.i_status::TEXT = ANY (string_to_array('6', ',')) 
            ) select
                type_ppic,
                sum(a.sawal) as sawal,
                sum(a.fc) as fc,
                sum(a.urai) as urai,
                sum(a.c1) as c1,
                sum(a.c2) as c2,
                sum(a.c3) as c3,
                sum(a.c1 + a.c3 - a.c2) AS c4,
                sum(a.d) as d,
                sum(a.x) as x,
                sum(a.y) as y,
                sum(a.n_adjustment) as n_adjustment,
                COALESCE(SUM(urai::numeric) / NULLIF(SUM(fc::numeric), 0.00), 0) AS fc_urai,
                COALESCE(sum(c1 - c2 + c3) / NULLIF(SUM(urai::numeric), 0.00), 0) as c4_urai,
                COALESCE(sum(x) / NULLIF(sum(d), 0.00), 0) as x_d,
                COALESCE(
                    SUM(a.d) / NULLIF(SUM(a.c1 + a.c3 - a.c2) + SUM(a.sawal), 0),
                    0
                ) AS d_c4,
                sum(a.sahir) as sahir
            from unions a
            where type_ppic is not null
            group by 1
        ";
        
        $sql_monthly = "
            WITH bulan AS (
                SELECT to_char(gs, 'YYYYMM') AS periode
                FROM generate_series(
                    DATE '$dfrom',
                    DATE '$dto',
                    INTERVAL '1 month'
                ) gs
            ), cte as (
                select * from f_mutasi_produksi_unit_new($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '6')
            ) SELECT
                to_char(to_date(b.periode, 'YYYYMM'), 'MON YYYY') AS periode,
                SUM(a.urai) AS urai,
                SUM(a.sawal) AS sawal,
                SUM(a.c1) AS c1,
                SUM(a.c2) AS c2,
                SUM(a.c3) AS c3,
                SUM(a.d) AS d,
                SUM(a.sahir) AS sahir,
                SUM(a.n_adjustment) AS n_adjustment,
                sum(a.c1 + a.c3 - a.c2) AS c4,
                l1.fc as fc,
                COALESCE(SUM(a.c1 + a.c3 - a.c2) / NULLIF(l1.fc, 0),0) AS c4_fc,
                COALESCE(sum(d) / NULLIF(sum(c1 - c2 + c3), 0.00), 0) as d_c4
            FROM bulan b
            LEFT JOIN cte a ON a.periode = b.periode
            left join (
                select a.periode, sum(b.n_quantity) as n_quantity from tm_forecast_produksi a
                inner join tm_forecast_produksi_item b on a.id = b.id_forecast
                where a.id_company = $this->id_company and a.i_status = '6'
                group by 1
            ) c on a.periode = c.periode
            , lateral (
                select coalesce(c.n_quantity, 0) as fc
            ) as l1
            WHERE a.id_company = $this->id_company
            GROUP BY b.periode, l1.fc
            ORDER BY b.periode
        ";

        $query = [
            'data_monthly' => $this->db->query($sql_monthly),
            'data_brand' => $this->db->query($sql_brand),
            'data_unit' => $this->db->query($sql_unit),
            'data_subkategori' => $this->db->query($sql_subkategori),
            'data_kategoripenjualan' => $this->db->query($sql_kategoripenjualan)
        ];

        return $query;
    }

    public function data_exp_mutasi_stok_pg_gdjd($dfrom, $dto)
    {
        $sql = "
            WITH periodes AS (
                SELECT to_char(d, 'YYYYMM')::char(6) AS i_periode
                FROM generate_series(to_date('$dfrom', 'YYYYMM'), to_date('$dto', 'YYYYMM'), interval '1 month') AS d
            ), base_types AS (
                SELECT id AS id_type, initcap(e_type_name) AS e_type_name, n_urut_report FROM produksi.tr_type WHERE id IN (4, 15, 16, 18, 37)
            ), mutasi_source AS (
                SELECT * FROM produksi.tm_mutasi_stokbase_cron WHERE id_company = $this->id_company AND i_periode BETWEEN '$dfrom' AND '$dto'
            ), base_data AS (
                SELECT DISTINCT m.id_product_base, pe.i_periode, t.id_type, t.e_type_name, t.n_urut_report
                FROM ( SELECT DISTINCT id_product_base FROM mutasi_source) m
                CROSS JOIN periodes pe
                CROSS JOIN base_types t
            ), data_expanded AS (
                SELECT b.id_product_base, b.i_periode, b.id_type, b.e_type_name, b.n_urut_report, COALESCE(m.n_saldo_awal, 0) AS awal,
                COALESCE(m.n_masuk, 0) AS masuk, COALESCE(m.n_keluar, 0) AS keluar, COALESCE(m.n_saldo_akhir, 0) AS akhir
                FROM base_data b
                LEFT JOIN mutasi_source m ON b.id_product_base = m.id_product_base AND b.i_periode = m.i_periode AND b.id_type = m.id_type
            )
            select d.id_product_base, b.i_product_base, b.e_product_basename, c.e_color_name, e.e_size_name, b.i_satuan_code,
                d.i_periode, to_char(to_date(d.i_periode, 'YYYYMM'), 'FMMonth YYYY') as e_periode,
                jsonb_agg(
                jsonb_build_object(
                    /*'periode', d.i_periode, to_char(to_date(d.i_periode, 'YYYYMM'), 'FMMonth YYYY'),*/
                    'e_type_name', d.e_type_name,
                    'awal', d.awal,
                    'masuk', d.masuk,
                    'keluar', d.keluar,
                    'akhir', d.akhir
                ) ORDER BY d.i_periode, d.n_urut_report
                ) AS data_by_type_periode
            FROM data_expanded d
            inner JOIN tr_product_base b ON d.id_product_base = b.id
            inner JOIN tr_color c ON b.i_color = c.i_color AND b.id_company = c.id_company
            LEFT JOIN tr_size e ON b.id_size = e.id
            GROUP BY 1,2,3,4,5,6,7,8
            ORDER BY 2,4
        ";

        return $this->db->query($sql);
    }

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_type_name($i_type)
    {
        $sql = "SELECT INITCAP(e_type_name) e_type_name FROM produksi.tr_type WHERE i_type='$i_type'";
        return $this->db->query($sql)->row()->e_type_name;
    }

    public function get_list_product($id_company)
    {
        $sql = <<<SQL
            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.i_size, d.e_remark as e_size_remark
            FROM tr_product_base a
            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
            INNER JOIN tr_size d ON d.id = a.id_size
            WHERE a.id_company = $id_company
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product_pengesetan($id_company)
    {
        $sql = <<<SQL
			SELECT
				b.id AS id_product_wip, a.id AS id_product_base,
				a.i_product_base, a.e_product_basename,
				c.e_color_name, d.e_size_name, trim(e.bagian) AS bagian,
				e.id AS id_panel_item,
				f.i_material
			FROM tr_product_base a
			INNER JOIN tr_product_wip b ON b.id_product_base = a.id
			INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
			INNER JOIN tr_size d ON d.id = a.id_size
			INNER JOIN tm_panel_item e ON e.id_product_wip = b.id
			INNER JOIN tr_material f on f.id = e.id_material
			WHERE a.id_company = $id_company AND e.f_status = TRUE
			ORDER BY i_product_base ASC, e_color_name ASC, e_size_name ASC, bagian ASC
		SQL;

        return $this->db->query($sql);
    }

    public function get_list_material($id_company, $i_bagian)
    {
        /** get i_kode_group_barang */
        $sql = <<<SQL
			SELECT b.i_kode_group_barang
			FROM tr_bagian a
			INNER JOIN tr_type b ON b.i_type = a.i_type
			WHERE i_bagian = '$i_bagian'
			AND id_company = $id_company
		SQL;
        $query = $this->db->query($sql);
        $i_kode_group_barang = $query->row()->i_kode_group_barang;

        $where_and = '';
        if ($i_kode_group_barang != null) {
            $where_and = "AND i_kode_group_barang = '$i_kode_group_barang'";
        }

        $sql = <<<SQL
			SELECT a.id, a.i_material, a.e_material_name
			FROM tr_material a
			WHERE a.id_company = $id_company $where_and
		SQL;

        return $this->db->query($sql);
    }

    public function update_exp_packing($dataUpload, $id_company, $i_bagian, $e_mutasi_periode)
    {
        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_unitpacking (id_company, i_bagian, e_mutasi_periode, n_saldo_awal, id_product_base, n_saldo_awal_repair) ';
        $sql_conflict = <<<SQL
            ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_base)
            DO UPDATE SET n_saldo_awal=CASE WHEN EXCLUDED.n_saldo_awal IS NOT NULL THEN EXCLUDED.n_saldo_awal ELSE tm_mutasi_saldoawal_base_unitpacking.n_saldo_awal END,
                n_saldo_awal_repair=CASE WHEN EXCLUDED.n_saldo_awal_repair IS NOT NULL THEN EXCLUDED.n_saldo_awal_repair ELSE tm_mutasi_saldoawal_base_unitpacking.n_saldo_awal_repair END;
        SQL;

        $values = [];
        foreach ($dataUpload as $data) {
            $id_product = $data['id_product'];
            $n_saldo_awal =  'NULL';
            if ($data['n_saldo_awal'] != null && $data['n_saldo_awal'] != '') {
                $n_saldo_awal = $data['n_saldo_awal'];
            }

            $n_saldo_awal_repair = 'NULL';
            if (@$data['n_saldo_awal_repair'] != null && $data['n_saldo_awal_repair'] != '') {
                $n_saldo_awal_repair = @$data['n_saldo_awal_repair'];
            }

            if ($n_saldo_awal === 'NULL' && $n_saldo_awal_repair === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', $n_saldo_awal, $id_product, $n_saldo_awal_repair)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function get_row_bagian($id_company, $i_bagian, $return = null)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id_company = $id_company AND i_bagian = '$i_bagian'";
        $query = $this->db->query($sql);
        if ($return != null) {
            return $query->row()->$return ?? null;
        }

        return $query->row();
    }

    private function get_sql_data_transaction_makloon_unit_jahit($idsupplier, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
                SELECT * FROM (
                    WITH CTE AS (
                        SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        WHERE a.id_company = $this->id_company
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, s.e_supplier_name as e_bagian_name,
                        a.i_keluar_pengadaan as i_document, a.d_keluar_pengadaan as d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        i.e_remark AS e_remark_item, i.n_quantity_product_wip as n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, h.i_document as i_document_om
                    FROM produksi.tm_keluar_pengadaan a
                    INNER JOIN produksi.tr_bagian b ON (b.i_bagian = a.i_tujuan AND a.id_company_bagian = b.id_company)
                    INNER JOIN produksi.tr_bagian_supplier c ON (c.id_bagian = b.id AND c.id_company = $this->id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = c.id_supplier)
                    INNER JOIN produksi.tm_keluar_pengadaan_item_new i ON (i.id_keluar_pengadaan = a.id)
                    INNER JOIN produksi.tr_product_wip w ON (w.id = i.id_product_wip)
                    INNER JOIN CTE p ON p.id_product_base = w.id_product_base
                    LEFT JOIN produksi.tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN produksi.tm_order_makloon_barang_jadi h ON h.id_document_ref = a.id AND h.table_name = 'tm_keluar_pengadaan'
                    WHERE a.id_company = $this->id_company AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.id_jenis_barang_keluar = '1'  AND (a.id_company_bagian <> $this->id_company OR b.id_kategori_jahit = 2)
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = c.id_supplier ELSE s.id = $idsupplier end
                    union all
                    SELECT
                        'Keluar' AS jenis_transaksi, s.e_supplier_name as e_bagian_name,
                        a.i_document, a.d_document,
                        c.i_keluar_jahit AS i_referensi, a.i_sj_supplier as i_sj_supplier, c.d_keluar_jahit as d_sj_supplier, a.e_remark,
                        bc.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        c.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, COALESCE(a.i_document_om, h.i_document) as i_document_om
                    FROM produksi.tm_masuk_qc a
                    INNER JOIN produksi.tm_masuk_qc_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tm_keluar_jahit c ON (c.id = a.id_reff AND c.i_status = ANY(string_to_array('$i_status', ',')))
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN produksi.tr_bagian bc ON (bc.i_bagian = c.i_bagian AND c.id_company = bc.id_company)
                    INNER JOIN produksi.tr_bagian_supplier cc ON (cc.id_bagian = bc.id AND cc.id_company = $this->id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = cc.id_supplier)
                    INNER JOIN CTE p ON p.id_product_base = b.id_product
                    LEFT JOIN produksi.tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN produksi.tm_order_makloon_barang_jadi h ON h.id_document_ref = c.id AND h.table_name = 'tm_keluar_jahit'
                    WHERE a.id_company = $this->id_company AND c.d_keluar_jahit BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.id_jenis_barang_keluar = '1' AND bg.i_type = '23' AND (c.id_company <> $this->id_company OR bc.id_kategori_jahit = 2)
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = cc.id_supplier ELSE s.id = $idsupplier END
                    UNION ALL
                    SELECT
                        case when b.n_quantity < 0 then 'Keluar' else 'Masuk' end AS jenis_transaksi, s.e_supplier_name as e_bagian_name,
                        a.i_adjustment as i_document, a.d_adjustment as d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, '' as e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, null as i_document_om
                    FROM produksi.tm_adjustment_jadi a
                    INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN produksi.tr_bagian_supplier cc ON (cc.id_bagian = bg.id AND cc.id_company = $this->id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = cc.id_supplier)
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND bg.i_type = '10'
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = cc.id_supplier ELSE s.id = $idsupplier END
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%')
                ORDER BY a.d_document $paginate
            SQL;

        return $sql;
    }

    public function get_sql_data_transaction_makloon_unit_packing($idsupplier, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
                SELECT DISTINCT * FROM (
                    WITH CTE AS (
                        SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        -- WHERE a.id_company = $this->id_company
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, s.e_supplier_name AS e_bagian_name,
                        a.i_keluar_qc as i_document, a.d_keluar_qc as d_document,
                        null AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        null AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        i.e_remark AS e_remark_item, i.n_quantity_product as n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        h.i_document AS i_document_om
                    FROM produksi.tm_keluar_qc a
                    INNER JOIN produksi.tr_bagian b ON (b.i_bagian = a.i_tujuan AND a.id_company_tujuan = b.id_company)
                    INNER JOIN produksi.tr_bagian_supplier c ON (c.id_bagian = b.id AND c.id_company = $this->id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = c.id_supplier)
                    INNER JOIN produksi.tm_keluar_qc_item i ON (i.id_keluar_qc = a.id)
                    INNER JOIN CTE p ON p.id_product_base = i.id_product
                    LEFT JOIN produksi.tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN produksi.tm_order_makloon_barang_jadi h ON h.id_document_ref = a.id AND h.table_name = 'tm_keluar_qc'
                    WHERE a.id_company = $this->id_company AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.id_jenis_barang_keluar = '1'  AND (a.id_company_tujuan <> $this->id_company OR b.id_kategori_jahit = 2)
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = c.id_supplier ELSE s.id = $idsupplier end
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, s.e_supplier_name AS e_bagian_name,
                        a.i_document, a.d_document,
                        c.i_keluar_qc AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        bg.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        COALESCE(h.i_document, a.i_document_om) AS i_document_om
                    FROM produksi.tm_masuk_gudang_jadi a
                    INNER JOIN produksi.tm_masuk_gudang_jadi_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tm_keluar_qc c ON (c.id = a.id_document_reff AND c.i_status = ANY(string_to_array('$i_status', ',')))
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN produksi.tr_bagian bc ON (bc.i_bagian = c.i_bagian AND c.id_company = bc.id_company)
                    INNER JOIN produksi.tr_bagian_supplier cc ON (cc.id_bagian = bc.id AND cc.id_company = $this->id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = cc.id_supplier)
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN produksi.tm_order_makloon_barang_jadi h ON h.id_document_ref = c.id AND h.table_name = 'tm_keluar_qc'
                    WHERE a.id_company = $this->id_company AND c.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.id_jenis_barang_keluar = '1' AND bg.i_type = '04' AND (c.id_company <> $this->id_company OR bc.id_kategori_jahit = 2)
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = cc.id_supplier ELSE s.id = $idsupplier END
                    UNION ALL
                    SELECT
                        case when b.n_quantity < 0 then 'Keluar' else 'Masuk' end AS jenis_transaksi, s.e_supplier_name as e_bagian_name,
                        a.i_adjustment as i_document, a.d_adjustment as d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, '' as e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        null as i_document_om
                    FROM produksi.tm_adjustment_jadi a
                    INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN produksi.tr_bagian_supplier cc ON (cc.id_bagian = bg.id AND cc.id_company = $this->id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = cc.id_supplier)
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND bg.i_type = '12'
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = cc.id_supplier ELSE s.id = $idsupplier END
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%')
                ORDER BY d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_makloon_unit_grey($idsupplier, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
                SELECT DISTINCT * FROM (
                    WITH CTE AS (
                        SELECT a.id AS id_material, a.i_material, a.e_material_name, e.e_satuan_name
                        FROM tr_material a
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code_tekstil AND e.id_company = a.id_company
                        -- WHERE a.id_company = $this->id_company
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, s.e_supplier_name AS e_bagian_name,
                        a.i_document as i_document, a.d_document as d_document,
                        null AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        null AS bagian_tujuan, null as e_jenis_name,
                        p.i_material as i_product_base, p.e_material_name as e_product_basename, '-' as e_color_name, '-' as e_size_name,
                        i.e_remark AS e_remark_item, i.n_quantity_in as n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        h.i_document AS i_document_om
                    FROM produksi.tm_makloon_keluar_grey a
                    INNER JOIN produksi.tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = a.id_supplier)
                    INNER JOIN produksi.tm_makloon_keluar_grey_item i ON (i.id_document = a.id)
                    INNER JOIN CTE p ON p.id_material = i.id_material_in
                    LEFT JOIN produksi.tm_order_makloon_material h ON h.id_document_ref = a.id AND h.table_name = 'tm_makloon_keluar_grey'
                    WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = a.id_supplier ELSE s.id = $idsupplier end
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, s.e_supplier_name AS e_bagian_name,
                        a.i_document, a.d_document,
                        c.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        bg.e_bagian_name AS bagian_tujuan, null as e_jenis_name,
                        p.i_material as i_product_base, p.e_material_name as e_product_basename, '-' as e_color_name, '-' as e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, greatest(b.n_quantity_tolerance, b.n_quantity_susut, 0) as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        COALESCE(h.i_document, a.i_referensi_om) AS i_document_om
                    FROM produksi.tm_makloon_masuk_grey a
                    INNER JOIN produksi.tm_makloon_masuk_grey_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tm_makloon_keluar_grey c ON (c.id = b.id_document_ref AND c.i_status = ANY(string_to_array('$i_status', ',')))
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN produksi.tr_supplier s ON (s.id = a.id_supplier)
                    INNER JOIN CTE p ON p.id_material = b.id_material_in
                    LEFT JOIN produksi.tm_order_makloon_material h ON h.id_document_ref = c.id AND h.table_name = 'tm_makloon_keluar_grey'
                    WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND CASE WHEN ($idsupplier = NULL OR $idsupplier = 0) THEN s.id = a.id_supplier ELSE s.id = $idsupplier END
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%')
                ORDER BY d_document $paginate
        SQL;

        return $sql;
    }

    private function get_sql_data_transaction_finishing($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
                SELECT * FROM (
                    WITH CTE AS (
                        SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        WHERE a.id_company = $this->id_company
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        d.i_keluar_jahit AS i_referensi, coalesce(a.i_sj_supplier, d.i_keluar_jahit) as i_sj_supplier, d.d_keluar_jahit as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, a.i_document_om
                    FROM tm_masuk_qc a
                    INNER JOIN tm_masuk_qc_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tm_keluar_jahit d ON d.id = a.id_reff
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_base = b.id_product
                    LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        d.i_document  AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, x.i_document as i_document_om
                    FROM tm_masuk_retur_wip a
                    INNER JOIN tm_masuk_retur_wip_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tm_retur_produksi_gdjd d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                    LEFT JOIN produksi.tm_masuk_retur_wip_bundling q ON q.id_product_item = b.id_product_wip and q.id_document = a.id
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_retur_wip'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' AND q.id is null
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        d.i_document  AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, x.i_document as i_document_om
                    FROM tm_masuk_retur_wip a
                    INNER JOIN tm_masuk_retur_wip_item b ON b.id_document = a.id
                    INNER JOIN tm_masuk_retur_wip_bundling dd ON (dd.id_product_item = b.id_product_wip and dd.id_document = a.id)
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tm_retur_produksi_gdjd d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_wip = dd.id_product
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_retur_wip'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, x.i_document as i_document_om
                    FROM tm_keluar_qc a
                    INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company_tujuan
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_base = b.id_product
                    LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_qc'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    /** keluar giftset */
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b2.n_quantity_bundling_kirim AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, x.i_document as i_document_om
                    FROM tm_keluar_qc a
                    INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                    INNER JOIN tm_keluar_qc_bundling b2 ON b2.id_keluar_qc_item = b.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company_tujuan
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_base = b2.id_product
                    LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_qc'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        d4.e_alasan_name, x.i_document as i_document_om
                    FROM tm_retur_keluar_wip a
                    INNER JOIN tm_retur_keluar_wip_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_bagian_company
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    LEFT JOIN tr_alasan_retur_repair d4 ON d4.id = b.id_alasan_retur_repair
                    INNER JOIN CTE p ON p.id_product_base = b.id_product
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_retur_keluar_wip'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        a.i_document_supplier AS i_referensi, a.i_document_supplier as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d2.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, x.i_document as i_document_om
                    FROM tm_masuk_makloon_packing a
                    INNER JOIN tm_masuk_makloon_packing_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_supplier d2 ON d2.id = a.id_supplier
                    INNER JOIN CTE p ON p.id_product_base = b.id_product
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_makloon_packing'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d2.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, x.i_document as i_document_om
                    FROM tm_keluar_makloon_packing a
                    INNER JOIN tm_keluar_makloon_packing_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_supplier d2 ON d2.id = a.id_supplier
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_makloon_packing'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        c.e_bagian_name AS bagian_tujuan, 'Repair' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, '' as i_document_om
                    FROM tm_konversi_bagus_repair a
                    INNER JOIN tm_konversi_bagus_repair_item b ON b.id_konversi = a.id
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND c.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        c.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, '' as i_document_om
                    FROM tm_konversi_bagus_repair a
                    INNER JOIN tm_konversi_bagus_repair_item b ON b.id_konversi = a.id
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND c.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_btb, a.d_btb,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        a.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, (n_quantity + n_toleransi) as n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, '' as i_document_om
                    FROM tm_btb a
                    INNER JOIN tm_btb_item b ON b.id_btb = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian and c.id_company = a.id_company
                    INNER JOIN tr_material d on d.i_material = b.i_material and d.id_company = a.id_company
                    INNER JOIN CTE p ON p.id_product_base = d.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND c.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_btb BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_retur_beli, a.d_retur,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        a.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, '' as i_document_om
                    FROM tm_retur_belibahanbaku a
                    INNER JOIN tm_retur_belibahanbaku_item b ON b.id_retur_beli = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian and c.id_company = a.id_company
                    INNER JOIN tr_material d on d.i_material = b.i_material and d.id_company = a.id_company
                    INNER JOIN CTE p ON p.id_product_base = d.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND c.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        case when b.n_quantity < 0 then 'Keluar' else 'Masuk' end AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                        a.i_adjustment as i_document, a.d_adjustment as d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, '' as e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' AS e_alasan_name, null as i_document_om
                    FROM produksi.tm_adjustment_jadi a
                    INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND bg.i_type = '23'
                    AND bg.i_bagian = '$ibagian'
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%')
                ORDER BY a.d_document $paginate
            SQL;

        return $sql;
    }

    private function get_sql_data_transaction_finishing_material($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
                SELECT
                    jenis_transaksi, e_bagian_name, i_document, d_document, i_referensi, i_sj_supplier, d_sj_supplier, e_remark, bagian_tujuan, e_jenis_name, i_material, e_material_name, e_remark_item,
                    sum (n_kebutuhan_material)::NUMERIC n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, e_satuan_name, i_document_om
                FROM (
                    /* Backup Perubahan Ambil dari Table Transaksi bukan dari Master*/
                    /*WITH CTE AS (
                        SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        WHERE a.id_company = $this->id_company
                    )
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, j.e_jenis_name,
                        g.i_material, g.e_material_name,
                        b.e_remark AS e_remark_item,
                        b.n_quantity_product * round(1 / f.v_set * f.v_gelar,4) AS n_kebutuhan_material,
                        h.e_satuan_name, '' as i_document_om
                    FROM tm_keluar_qc a
                    INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company_tujuan
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_base = b.id_product
                    INNER JOIN tr_polacutting_new f ON f.id_product_wip = p.id_product_wip AND f.id_company = a.id_company AND f.id_marker = b.id_marker
                    INNER JOIN tr_material g ON g.id = f.id_material AND (
                            g.i_kode_group_barang = 'GRB0004' OR (f.f_jahit = 't' AND f.f_packing = 't')
                        )
                    INNER JOIN tr_satuan h ON h.i_satuan_code = g.i_satuan_code AND h.id_company = g.id_company
                    INNER JOIN tr_marker i ON i.id = f.id_marker
                    LEFT JOIN tr_jenis_barang_keluar j on j.id = a.id_jenis_barang_keluar
                    -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_qc'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'   */
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name, a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document, null AS i_referensi, null AS i_sj_supplier, NULL AS d_sj_supplier, a.e_remark,
                        concat(bg.e_bagian_name, ' - ', cc.name) AS bagian_tujuan, jb.e_jenis_name,
                        m.i_material, m.e_material_name,
                        b.e_remark_item AS e_remark_item,
                        b.n_quantity AS n_kebutuhan_material,
                        s.e_satuan_name, om.i_document as i_document_om
                    FROM produksi.tm_keluar_qc a
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_tujuan AND a.id_company_tujuan = bg.id_company)
                    INNER JOIN public.company cc ON (cc.id = bg.id_company)
                    LEFT JOIN produksi.tr_jenis_barang_keluar jb ON (jb.id = a.id_jenis_barang_keluar)
                    INNER JOIN (
                        SELECT DISTINCT
                            a.id_keluar_qc id_document, a.id_product, b.id_material,
                            b.n_qty as n_quantity, a.e_remark AS e_remark_item
                        FROM produksi.tm_keluar_qc_item a
                        inner join produksi.tr_product_wip d on (d.id_product_base = a.id_product)
                        INNER JOIN produksi.tm_keluar_qc_material b ON (
                            b.id_product_base = a.id_product and b.id_keluar_qc = a.id_keluar_qc
                        )
                        INNER JOIN produksi.tr_material c ON (c.id = b.id_material)
                        WHERE d.id_company = $this->id_company
                        ORDER BY a.id_keluar_qc
                    ) b ON (b.id_document = a.id)
                    inner join produksi.tr_bagian c on (c.i_bagian = a.i_bagian and a.id_company = c.id_company)
                    INNER JOIN tr_material m ON (m.id = b.id_material)
                    INNER JOIN tr_satuan s ON (s.i_satuan_code = m.i_satuan_code AND m.id_company = s.id_company)
                    LEFT JOIN tm_order_makloon_barang_jadi om ON (om.id_document_ref = a.id AND om.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND om.table_name = 'tm_keluar_qc')
                    WHERE a.id_company = $this->id_company
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND c.i_type = '23' AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto' AND a.i_bagian = '$ibagian'
                    UNION ALL
                    SELECT
                            'Masuk' AS jenis_transaksi, ab.e_bagian_name,
                            aa.i_document, aa.d_document,
                            ac.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, aa.e_remark,
                            concat(ae.e_bagian_name, ' - ', af.name) AS bagian_tujuan, '' AS e_jenis_name,
                            b.i_material, b.e_material_name,
                            a.e_remark AS e_remark_item,
                            a.n_quantity,
                            c.e_satuan_name,
                            '' as i_document_om
                    FROM tm_masuk_material_item a
                    INNER JOIN tm_masuk_material aa ON aa.id = a.id_document
                    INNER JOIN tr_bagian ab ON ab.i_bagian = aa.i_bagian AND ab.id_company = aa.id_company
                    INNER JOIN tm_stb_material ac ON ac.id = aa.id_document_referensi
                    INNER JOIN tm_stb_material_item ad ON ad.id = a.id_item_stb
                    INNER JOIN tr_bagian ae ON ae.i_bagian = ac.i_bagian AND ae.id_company = ac.id_company
                    INNER JOIN public.company af ON af.id = ae.id_company
                    INNER JOIN tr_material b ON b.id = a.id_material
                    INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company
                    -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_material_item'
                    WHERE aa.id_company = $this->id_company
                        AND aa.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND aa.i_bagian = '$ibagian'
                        AND aa.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                    SELECT DISTINCT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_retur AS i_document, a.d_retur AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity_retur AS n_quantity, pp.e_satuan_name,
                        '' as i_document_om
                    FROM tm_retur_keluar_gudang a
                    INNER JOIN tm_retur_keluar_gudang_item b ON b.id_retur_keluar = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN tr_material p ON p.id = b.id_material
                    INNER JOIN tr_satuan pp ON pp.i_satuan_code = p.i_satuan_code AND pp.id_company = p.id_company
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_retur_keluar_gudang'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                        AND c.i_type = '23'
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,15,16,17,18
                ORDER BY a.d_document $paginate
            SQL;

        return $sql;
    }

    public function get_sql_data_transaction_packing($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        if ($ibagian === '0') {
            $sql = <<<SQL
                    SELECT DISTINCT * FROM (
                        WITH CTE AS (
                            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                            FROM tr_product_base a
                            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                            LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                            LEFT JOIN tr_size d ON d.id = a.id_size
                            LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                            /*WHERE a.id_company = $this->id_company*/
                        )
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e.i_keluar_qc
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f.i_document
                                ELSE ''
                            END AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short, ' ~ ',
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e2.e_bagian_name
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f2.e_bagian_name
                                ELSE ''
                            END) AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unit_packing a
                        INNER JOIN tm_masuk_unit_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        LEFT JOIN tm_keluar_qc e ON e.id = a.id_document_reff
                        LEFT JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                        LEFT JOIN tm_keluar_gudang_jadi f ON f.id = a.id_document_reff
                        LEFT JOIN tr_bagian f2 ON f2.i_bagian = f.i_bagian AND f2.id_company = f.id_company
                        LEFT JOIN public.company cc ON (cc.id = e2.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short, ' ~ ',d2.e_bagian_name) AS bagian_tujuan, 'Perbaikan' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_retur_wip a
                        INNER JOIN tm_masuk_retur_wip_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tm_retur_produksi_gdjd d ON d.id = a.id_document_reff
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                        INNER JOIN public.company cc ON (cc.id = d2.id_company)
                        INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_keluar_pengadaan AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short, ' ~ ',d2.e_bagian_name) AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_wip as n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unitpengadaan a
                        INNER JOIN tm_masuk_unitpengadaan_item b on b.id_document = a.id
                        INNER JOIN tr_bagian c on c.i_bagian = a.i_bagian and c.id_company = a.id_company
                        INNER JOIN tm_keluar_pengadaan_packing d on d.id = a.id_reff
                        INNER JOIN tr_bagian d2 on d2.i_bagian = a.i_bagian_pengirim and d2.id_company = a.id_company
                        INNER JOIN public.company cc ON (cc.id = d2.id_company)
                        INNER JOIN CTE p on p.id_product_wip = b.id_product_wip
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short,' ~ ',c2.e_bagian_name) AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_qc a
                        INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_tujuan
                        INNER JOIN public.company cc ON (cc.id = c2.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, d.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short,' ~ ',d2.e_bagian_name) AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_retur_produksi_gdjd a
                        INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                        /*INNER JOIN tm_retur_produksi_gdjd_item_detail c ON c.id_document = a.id AND c.id_product = b.id_product*/
                        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                        INNER JOIN public.company cc ON (cc.id = d2.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND d.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            a.i_document_supplier AS i_referensi, a.i_document_supplier as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_makloon_packing a
                        INNER JOIN tm_masuk_makloon_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_supplier d ON d.id = a.id_supplier
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, a.e_remark,
                            null as i_sj_supplier, null as d_sj_supplier,
                            d.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_makloon_packing a
                        INNER JOIN tm_keluar_makloon_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_supplier d ON d.id = a.id_supplier
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_konversi_repair_bagus a
                        INNER JOIN tm_konversi_repair_bagus_item b ON b.id_konversi = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND c.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c.e_bagian_name AS bagian_tujuan, 'Repair' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_konversi_repair_bagus a
                        INNER JOIN tm_konversi_repair_bagus_item b ON b.id_konversi = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND c.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    ) a
                    WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    UNION
                    SELECT DISTINCT * FROM (
                        WITH CTE AS (
                            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                            FROM tr_product_base a
                            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                            LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                            LEFT JOIN tr_size d ON d.id = a.id_size
                            LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                            --WHERE a.id_company = $this->id_company
                        )
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e.i_keluar_qc
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f.i_document
                                ELSE ''
                            END AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short, ' ~ ',
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e2.e_bagian_name
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f2.e_bagian_name
                                ELSE ''
                            END) AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unit_packing a
                        INNER JOIN tm_masuk_unit_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian_pengirim
                        LEFT JOIN tm_keluar_qc e ON e.id = a.id_document_reff
                        LEFT JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                        LEFT JOIN tm_keluar_gudang_jadi f ON f.id = a.id_document_reff
                        LEFT JOIN tr_bagian f2 ON f2.i_bagian = f.i_bagian AND f2.id_company = f.id_company
                        LEFT JOIN public.company cc ON (cc.id = c.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE c.id_company = $this->id_company AND c.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short, ' ~ ',d2.e_bagian_name) AS bagian_tujuan, 'Perbaikan' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_retur_wip a
                        INNER JOIN tm_masuk_retur_wip_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian_pengirim
                        INNER JOIN tm_retur_produksi_gdjd d ON d.id = a.id_document_reff
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                        INNER JOIN public.company cc ON (cc.id = d2.id_company)
                        INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                        WHERE c.id_company = $this->id_company AND c.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            concat(cc.short,' ~ ',c2.e_bagian_name) AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_qc a
                        INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_tujuan
                        INNER JOIN public.company cc ON (cc.id = c2.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE c2.id_company = $this->id_company AND c2.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, d.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_retur_produksi_gdjd a
                        INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                        /*INNER JOIN tm_retur_produksi_gdjd_item_detail c ON c.id_document = a.id AND c.id_product = b.id_product*/
                        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                        INNER JOIN tr_bagian d2 ON d2.id = a.id_bagian_tujuan
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE d2.id_company = $this->id_company AND d2.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            case when b.n_quantity < 0 then 'Keluar' else 'Masuk' end AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                            a.i_adjustment as i_document, a.d_adjustment as d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            '' AS bagian_tujuan, '' as e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM produksi.tm_adjustment_jadi a
                        INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                        INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND bg.i_type = '12'
                        AND bg.i_bagian = '$ibagian'
                    ) a
                    WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    ORDER BY d_document $paginate
            SQL;

            // var_dump($sql);
        } else if ($ibagian === '00') {
            $sql = <<<SQL
                    SELECT DISTINCT * FROM (
                        WITH CTE AS (
                            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                            FROM tr_product_base a
                            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                            LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                            LEFT JOIN tr_size d ON d.id = a.id_size
                            LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                            -- WHERE a.id_company = $this->id_company
                        )
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e.i_keluar_qc
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f.i_document
                                ELSE ''
                            END AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e2.e_bagian_name
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f2.e_bagian_name
                                ELSE ''
                            END AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unit_packing a
                        INNER JOIN tm_masuk_unit_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        LEFT JOIN tm_keluar_qc e ON e.id = a.id_document_reff
                        LEFT JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                        LEFT JOIN tm_keluar_gudang_jadi f ON f.id = a.id_document_reff
                        LEFT JOIN tr_bagian f2 ON f2.i_bagian = f.i_bagian AND f2.id_company = f.id_company
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, 'Perbaikan' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_retur_wip a
                        INNER JOIN tm_masuk_retur_wip_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tm_retur_produksi_gdjd d ON d.id = a.id_document_reff
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                        INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_keluar_pengadaan AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_wip as n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unitpengadaan a
                        INNER JOIN tm_masuk_unitpengadaan_item b on b.id_document = a.id
                        INNER JOIN tr_bagian c on c.i_bagian = a.i_bagian and c.id_company = a.id_company
                        INNER JOIN tm_keluar_pengadaan_packing d on d.id = a.id_reff
                        INNER JOIN tr_bagian d2 on d2.i_bagian = a.i_bagian_pengirim and d2.id_company = a.id_company
                        INNER JOIN CTE p on p.id_product_wip = b.id_product_wip
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_qc a
                        INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_tujuan
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, d.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_retur_produksi_gdjd a
                        INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                        /*INNER JOIN tm_retur_produksi_gdjd_item_detail c ON c.id_document = a.id AND c.id_product = b.id_product*/
                        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND d.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            a.i_document_supplier AS i_referensi, a.i_document_supplier as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_makloon_packing a
                        INNER JOIN tm_masuk_makloon_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_supplier d ON d.id = a.id_supplier
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_makloon_packing a
                        INNER JOIN tm_keluar_makloon_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_supplier d ON d.id = a.id_supplier
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = a.i_bagian  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_konversi_repair_bagus a
                        INNER JOIN tm_konversi_repair_bagus_item b ON b.id_konversi = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND c.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c.e_bagian_name AS bagian_tujuan, 'Repair' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_konversi_repair_bagus a
                        INNER JOIN tm_konversi_repair_bagus_item b ON b.id_konversi = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND c.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Adjust' AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                            a.i_adjustment as i_document, a.d_adjustment as d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            '' AS bagian_tujuan, '' as e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM produksi.tm_adjustment_jadi a
                        INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                        INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND bg.i_type = '12'
                        AND bg.i_bagian = '$ibagian'
                    ) a
                    WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    ORDER BY d_document $paginate
            SQL;
        } else if ($ibagian === '000') {
            $sql = <<<SQL
                    SELECT DISTINCT * FROM (
                        WITH CTE AS (
                            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                            FROM tr_product_base a
                            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                            LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                            LEFT JOIN tr_size d ON d.id = a.id_size
                            LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                            -- WHERE a.id_company = $this->id_company
                        )
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e.i_keluar_qc
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f.i_document
                                ELSE ''
                            END AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e2.e_bagian_name
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f2.e_bagian_name
                                ELSE ''
                            END AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unit_packing a
                        INNER JOIN tm_masuk_unit_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian_pengirim
                        LEFT JOIN tm_keluar_qc e ON e.id = a.id_document_reff
                        LEFT JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                        LEFT JOIN tm_keluar_gudang_jadi f ON f.id = a.id_document_reff
                        LEFT JOIN tr_bagian f2 ON f2.i_bagian = f.i_bagian AND f2.id_company = f.id_company
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE c.id_company = $this->id_company AND c.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, 'Perbaikan' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_retur_wip a
                        INNER JOIN tm_masuk_retur_wip_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian_pengirim
                        INNER JOIN tm_retur_produksi_gdjd d ON d.id = a.id_document_reff
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                        INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                        WHERE c.id_company = $this->id_company AND c.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_qc a
                        INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_tujuan
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE c2.id_company = $this->id_company AND c2.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, d.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_retur_produksi_gdjd a
                        INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                        /*INNER JOIN tm_retur_produksi_gdjd_item_detail c ON c.id_document = a.id AND c.id_product = b.id_product*/
                        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                        INNER JOIN tr_bagian d2 ON d2.id = a.id_bagian_tujuan
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE d2.id_company = $this->id_company AND d2.id_company <> a.id_company
                            AND a.i_bagian = a.i_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Adjust' AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                            a.i_adjustment as i_document, a.d_adjustment as d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            '' AS bagian_tujuan, '' as e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM produksi.tm_adjustment_jadi a
                        INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                        INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND bg.i_type = '12'
                        AND bg.i_bagian = '$ibagian'
                    ) a
                    WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    ORDER BY d_document $paginate
            SQL;
        } else {
            // $ibagian = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE /* id_company = $this->id_company AND */ id = $ibagian")->row()->i_bagian;
            $sql = <<<SQL
                    SELECT DISTINCT * FROM (
                        WITH CTE AS (
                            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                            FROM tr_product_base a
                            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                            LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                            LEFT JOIN tr_size d ON d.id = a.id_size
                            LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                            -- WHERE a.id_company = $this->id_company
                        )
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e.i_keluar_qc
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f.i_document
                                ELSE ''
                            END AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            CASE
                                WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN e2.e_bagian_name
                                WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f2.e_bagian_name
                                ELSE ''
                            END AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unit_packing a
                        INNER JOIN tm_masuk_unit_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        LEFT JOIN tm_keluar_qc e ON e.id = a.id_document_reff
                        LEFT JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                        LEFT JOIN tm_keluar_gudang_jadi f ON f.id = a.id_document_reff
                        LEFT JOIN tr_bagian f2 ON f2.i_bagian = f.i_bagian AND f2.id_company = f.id_company
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian'  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, 'Perbaikan' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_retur_wip a
                        INNER JOIN tm_masuk_retur_wip_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tm_retur_produksi_gdjd d ON d.id = a.id_document_reff
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                        INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian'  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_keluar_pengadaan AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_wip as n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_unitpengadaan a
                        INNER JOIN tm_masuk_unitpengadaan_item b on b.id_document = a.id
                        INNER JOIN tr_bagian c on c.i_bagian = a.i_bagian and c.id_company = a.id_company
                        INNER JOIN tm_keluar_pengadaan_packing d on d.id = a.id_reff
                        INNER JOIN tr_bagian d2 on d2.i_bagian = a.i_bagian_pengirim and d2.id_company = a.id_company
                        INNER JOIN CTE p on p.id_product_wip = b.id_product_wip
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian' AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_qc a
                        INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_tujuan
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian'  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, d.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_retur_produksi_gdjd a
                        INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                        /*INNER JOIN tm_retur_produksi_gdjd_item_detail c ON c.id_document = a.id AND c.id_product = b.id_product*/
                        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian' AND d.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            a.i_document_supplier AS i_referensi, a.i_document_supplier as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_masuk_makloon_packing a
                        INNER JOIN tm_masuk_makloon_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_supplier d ON d.id = a.id_supplier
                        INNER JOIN CTE p ON p.id_product_base = b.id_product
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian'  AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            d.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_keluar_makloon_packing a
                        INNER JOIN tm_keluar_makloon_packing_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_supplier d ON d.id = a.id_supplier
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian' AND c.i_type = '12'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Masuk' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_konversi_repair_bagus a
                        INNER JOIN tm_konversi_repair_bagus_item b ON b.id_konversi = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND c.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            c.e_bagian_name AS bagian_tujuan, 'Repair' AS e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM tm_konversi_repair_bagus a
                        INNER JOIN tm_konversi_repair_bagus_item b ON b.id_konversi = a.id
                        INNER JOIN tr_bagian c ON c.id = a.id_bagian
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company
                            AND c.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT
                            'Adjust' AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                            a.i_adjustment as i_document, a.d_adjustment as d_document,
                            '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                            '' AS bagian_tujuan, '' as e_jenis_name,
                            p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name
                        FROM produksi.tm_adjustment_jadi a
                        INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                        INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                        INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                        WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND bg.i_type = '12'
                        AND bg.i_bagian = '$ibagian'
                    ) a
                    WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    ORDER BY d_document $paginate
            SQL;
        }

        return $sql;
    }

    public function get_sql_data_transaction_jahit($ibagian = '', $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT DISTINCT * FROM (
                WITH CTE AS (
                    SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                    FROM tr_product_base a
                    INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                    LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                    LEFT JOIN tr_size d ON d.id = a.id_size
                    LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                    WHERE a.id_company = $this->id_company AND a.f_status = 't'
                )
                SELECT
                    'Masuk' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    d.i_keluar_pengadaan AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    CONCAT(d2.e_bagian_name, ' - ', d22.name) AS bagian_tujuan, g.e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity_wip AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    '' AS e_alasan_name
                FROM tm_masuk_unitjahit a
                INNER JOIN tm_masuk_unitjahit_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tm_keluar_pengadaan d ON d.id = a.id_reff
                INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                INNER JOIN public.company d22 ON d22.id = d2.id_company
                INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                WHERE a.id_company = $this->id_company
                    AND CASE WHEN '$ibagian' <> '' THEN a.i_bagian = '$ibagian' ELSE TRUE END
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Masuk' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    CONCAT(d2.e_bagian_name, ' - ', d22.name) AS bagian_tujuan, '' AS e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    d4.e_alasan_name
                FROM tm_masuk_retur_jahit a
                INNER JOIN tm_masuk_retur_jahit_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tm_retur_keluar_wip d ON d.id = a.id_reff
                INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = a.id_company
                INNER JOIN public.company d22 ON d22.id = d2.id_company
                INNER JOIN tm_retur_keluar_wip_item d3 ON d3.id_document = d.id AND d3.id_product = b.id_product
                LEFT JOIN tr_alasan_retur_repair d4 ON d4.id = d3.id_alasan_retur_repair
                INNER JOIN CTE p ON p.id_product_base = b.id_product
                WHERE a.id_company = $this->id_company
                    AND CASE WHEN '$ibagian' <> '' THEN a.i_bagian = '$ibagian' ELSE TRUE END
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Keluar' AS jenis_transaksi, c.e_bagian_name,
                    a.i_keluar_jahit AS i_document, a.d_keluar_jahit AS d_document,
                    '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    concat(c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, g.e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    '' AS e_alasan_name
                FROM tm_keluar_jahit a
                INNER JOIN tm_keluar_jahit_item b ON b.id_keluar_jahit = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_bagian
                INNER JOIN public.company c3 ON c3.id = c2.id_company
                INNER JOIN CTE p ON p.id_product_base = b.id_product
                LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                WHERE a.id_company = $this->id_company
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND CASE WHEN '$ibagian' <> '' THEN a.i_bagian = '$ibagian' ELSE TRUE END
                    AND a.d_keluar_jahit BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Keluar' AS jenis_transaksi, c.e_bagian_name,
                    a.i_keluar_jahit AS i_document, a.d_keluar_jahit AS d_document,
                    '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    concat(c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, g.e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity_product AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    '' AS e_alasan_name
                FROM tm_keluar_jahit a
                INNER JOIN tm_keluar_jahit_item b ON b.id_keluar_jahit = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_bagian
                INNER JOIN public.company c3 ON c3.id = c2.id_company
                INNER JOIN CTE p ON p.id_product_base = b.id_product
                LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                WHERE a.id_company_bagian = $this->id_company
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND CASE WHEN '$ibagian' <> '' THEN a.i_bagian = '$ibagian' ELSE TRUE END
                    AND a.d_keluar_jahit BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Keluar' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    concat(c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    c4.e_reject_name AS e_alasan_name
                FROM tm_stbjahit_retur a
                INNER JOIN tm_stbjahit_retur_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_bagian_company
                INNER JOIN public.company c3 ON c3.id = c2.id_company
                LEFT JOIN tr_reject c4 ON c4.id = b.id_reject
                INNER JOIN CTE p ON p.id_product_base = b.id_product
                WHERE a.id_company = $this->id_company
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND CASE WHEN '$ibagian' <> '' THEN a.i_bagian = '$ibagian' ELSE TRUE END
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Masuk' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    d.i_keluar_qc AS i_referensi, coalesce(a.i_sj_supplier, d.i_keluar_qc) as i_sj_supplier, d.d_keluar_qc::varchar as d_sj_supplier, a.e_remark,
                    concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    '' AS e_alasan_name
                FROM tm_masuk_gudang_jadi a
                INNER JOIN tm_masuk_gudang_jadi_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tm_keluar_qc d ON d.id = a.id_document_reff
                INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                INNER JOIN public.company d3 ON d3.id = d2.id_company
                INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                WHERE a.id_company = $this->id_company
                    AND c.i_type = '10' AND a.id_jenis_barang_keluar = '4'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND CASE WHEN '$ibagian' <> '' THEN a.i_bagian = '$ibagian' ELSE TRUE END
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Keluar' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    CONCAT(c.e_bagian_name, ' - ', c2.name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    'JAHIT BS' AS e_alasan_name
                FROM tm_jahit_bs a
                INNER JOIN tm_jahit_bs_item b ON b.id_jahit_bs = a.id
                INNER JOIN tr_bagian c ON c.id = a.id_bagian
                INNER JOIN public.company c2 ON c2.id = c.id_company
                INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                WHERE c.id_company = $this->id_company
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND CASE WHEN '$ibagian' <> '' THEN c.i_bagian = '$ibagian' ELSE TRUE END
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    case when b.n_quantity < 0 then 'Keluar' else 'Masuk' end AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                    a.i_adjustment as i_document, a.d_adjustment as d_document,
                    '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    '' AS bagian_tujuan, '' as e_jenis_name,
                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                    b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                    '' AS e_alasan_name
                FROM produksi.tm_adjustment_jadi a
                INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                AND bg.i_type = '10'
                AND bg.i_bagian = '$ibagian'
            ) a
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
            OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
            OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
            OR a.bagian_tujuan ILIKE '%$search%')
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_cutting($ibagian, $dfrom, $dto, $search, $paginate, $id_material = null, $i_status)
    {
        $where_and = '';
        if ($id_material != null) {
            $where_and = "AND a.id = $id_material";
        }

        $where_company = '';
        $where_company2 = '';
        $where_company3 = '';
        $where_bagian = '';
        if ($ibagian === '0') {
            $where_company = " (a.id_company = $this->id_company  OR a.id_company_referensi = $this->id_company ) AND";
            $where_company2 = " (a.id_company = $this->id_company  OR a.id_company_tujuan = $this->id_company ) AND";
            $where_company3 = " WHERE (ab.id_company = $this->id_company OR a.id_company_referensi = $this->id_company) ";
        } else if ($ibagian === '00') {
            $where_company = " a.id_company = $this->id_company AND";
            $where_company2 = " a.id_company = $this->id_company AND";
            $where_company3 = " WHERE ab.id_company = $this->id_company ";
        } else if ($ibagian === '000') {
            $where_company = " a.id_company <> $this->id_company AND a.id_company_referensi = $this->id_company AND";
            $where_company2 = " a.id_company <> $this->id_company AND a.id_company_tujuan = $this->id_company AND";
            $where_company3 = " WHERE ab.id_company <> $this->id_company AND a.id_company_referensi = $this->id_company";
        } else {
            /* $ibagian = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id = $ibagian");
            if($ibagian->num_rows() > 0) {
                $i_bagian = $ibagian->row()->i_bagian;
                $where_bagian = " AND a.i_bagian = '$i_bagian'";
            } */
            $where_bagian = " AND d.id = '$ibagian'";
            // $where_company = " (a.id_company = $this->id_company)";
            // $where_company2 = " (a.id_company = $this->id_company)";
            // $where_company3 = " (ab.id_company = $this->id_company)";
        }

        /* WITH CTE AS (
            SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
            FROM tr_material a
            INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
            WHERE TRUE $where_and
        )
        SELECT
            x.name AS company, 'Masuk' AS jenis_transaksi, c.e_bagian_name,
            a.i_document, a.d_document,
            d.i_document AS i_referensi, a.e_remark,
            concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
            p.i_material, p.e_material_name,
            b.e_remark AS e_remark_item,
            p.e_satuan_name,
            sum(b.n_quantity) n_quantity
        FROM tm_masuk_material_cutting a
        INNER JOIN tm_masuk_material_cutting_item b ON b.id_document = a.id
        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
        INNER JOIN tm_stb_material_cutting d ON d.id = a.id_document_referensi
        INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
        INNER JOIN public.company d3 ON d3.id = d2.id_company
        INNER JOIN public.company x ON a.id_company = x.id
        INNER JOIN CTE p ON p.id_material = b.id_material
        WHERE a.id_company = $this->id_company
            AND a.i_bagian = '$ibagian'
            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
        UNION ALL
        SELECT
            x.name AS company, 'Keluar' AS jenis_transaksi, c.e_bagian_name,
            a.i_document, a.d_document,
            bb.i_document AS i_referensi, a.e_remark,
            d.name AS bagian_tujuan, j.e_jenis_name,
            p.i_material, p.e_material_name,
            b.e_remark AS e_remark_item,
            p.e_satuan_name,
            sum(b.n_quantity) n_quantity
        FROM tm_stb_cutting a
        INNER JOIN tm_stb_cutting_item b ON b.id_document = a.id
        INNER JOIN tm_schedule_cutting_item ba ON ba.id = b.id_schedule_item
        INNER JOIN tm_schedule_cutting bb ON bb.id = ba.id_document
        INNER JOIN tm_panel_item bc ON bc.id = b.id_panel_item
        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
        INNER JOIN public.company d ON d.id = a.id_company_tujuan
        INNER JOIN public.company x ON a.id_company = x.id
        INNER JOIN CTE p ON p.id_material = bc.id_material
        LEFT JOIN tr_jenis_barang_keluar j ON j.id = a.id_jenis_barang_keluar
        WHERE a.id_company = $this->id_company
            AND a.i_bagian = '$ibagian'
            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
        UNION ALL
        SELECT
            x.name AS company, 'Keluar' AS jenis_transaksi, c.e_bagian_name,
            a.i_document, a.d_document,
            bb.i_document AS i_referensi, a.e_remark,
            d.name AS bagian_tujuan, j.e_jenis_name,
            p.i_material, p.e_material_name,
            b.e_remark AS e_remark_item,
            p.e_satuan_name,
            sum(b.n_quantity) n_quantity
        FROM tm_stb_cutting_new a
        INNER JOIN tm_stb_cutting_item_new b ON b.id_document = a.id
        INNER JOIN tm_realisasi_cutting_item ba ON ba.id = b.id_realisasi_item
        INNER JOIN tm_realisasi_cutting bb ON bb.id = ba.id_document
        INNER JOIN tm_panel_item bc ON bc.id = b.id_panel_item
        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
        INNER JOIN public.company d ON d.id = a.id_company_tujuan
        INNER JOIN public.company x ON a.id_company = x.id
        INNER JOIN CTE p ON p.id_material = bc.id_material
        LEFT JOIN tr_jenis_barang_keluar j ON j.id = a.id_jenis_barang_keluar
        WHERE a.id_company = $this->id_company
            AND a.i_bagian = '$ibagian'
            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
        UNION ALL
        SELECT
            x.name AS company, 'Keluar' AS jenis_transaksi, c.e_bagian_name,
            a.i_document, a.d_document,
            '-' AS i_referensi, a.e_remark,
            concat(e.name, ' - ', d.e_bagian_name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
            p.i_material, p.e_material_name,
            b.e_remark AS e_remark_item,
            p.e_satuan_name,
            sum(b.n_quantity) n_quantity
        FROM tm_retur_material_cutting a
        INNER JOIN tm_retur_material_cutting_item b ON b.id_document = a.id
        INNER JOIN CTE p ON p.id_material = b.id_material
        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian_receive AND d.id_company = a.id_company_receive
        INNER JOIN public.company e ON e.id = d.id_company
        INNER JOIN public.company x ON a.id_company = x.id
        WHERE a.id_company = $this->id_company
            AND a.i_bagian = '$ibagian'
            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
        UNION ALL
        SELECT
            x.name AS company, 'Keluar' AS jenis_transaksi, c.e_bagian_name,
            a.i_document, a.d_document,
            '-' AS i_referensi, a.e_remark,
            concat(e.name, ' - ', d.e_bagian_name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
            p.i_material, p.e_material_name,
            b.e_remark AS e_remark_item,
            p.e_satuan_name,
            sum(b.n_quantity_retur) n_quantity
        FROM tm_cutting_retur a
        INNER JOIN tm_cutting_retur_item b ON b.id_document = a.id
        INNER JOIN CTE p ON p.id_material = b.id_material
        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian_tujuan AND d.id_company = a.id_company_tujuan
        INNER JOIN public.company e ON e.id = d.id_company
        INNER JOIN public.company x ON a.id_company = x.id
        WHERE a.id_company = $this->id_company
            AND a.i_bagian = '$ibagian'
            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13 */

        $sql = <<<SQL
            SELECT * FROM (
                SELECT c.name AS e_company_name, 'Masuk' AS e_jenis_transaksi, cc.short||' - '||d.e_bagian_name as e_bagian_name, a.i_document, a.d_document,
                e.i_document AS i_referensi, e.d_document AS d_referensi, f.e_bagian_name AS e_pengirim_penerima, a.e_remark,
                g.i_product_wip AS i_product, concat(g.e_product_wipname, ' ~ ', h.e_color_name, ' ~ ', s.e_size_name) AS e_product_name,
                i.i_material, i.e_material_name, b.v_gelar, round(b.n_quantity_gelaran,2) AS n_quantity_gelaran, b.v_set, round(b.n_quantity_gelaran * b.v_set,2) AS v_set_total, b.n_quantity
                , 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, jumlah_komponen, x.i_document as i_document_om
                FROM tm_masuk_material_cutting_new a
                INNER JOIN tm_masuk_material_cutting_item_new b ON (b.id_document = a.id)
                INNER JOIN public.company c ON (c.id = a.id_company_referensi)
                INNER JOIN tr_bagian d ON (d.i_bagian = a.i_bagian AND a.id_company = d.id_company)
                INNER JOIN public.company cc ON (cc.id = a.id_company)
                INNER JOIN tm_stb_material_cutting_new e ON (e.id = a.id_document_referensi)
                INNER JOIN tr_bagian f ON (f.i_bagian = e.i_bagian AND e.id_company = f.id_company)
                INNER JOIN tr_product_wip g ON (g.id = b.id_product_wip)
                INNER JOIN tr_color h ON (h.i_color = g.i_color AND g.id_company = h.id_company)
                LEFT JOIN tr_size s ON (s.id = g.id_size)
                INNER JOIN tr_material i ON (i.id = b.id_material)
                LEFT JOIN (
                    SELECT ax.id_product_wip, ax.id_material, ax.n_panjang_gelar/100 AS v_gelar, ax.n_hasil_gelar AS v_set, count(*) AS jumlah_komponen
                    FROM tm_panel_item ax
                    INNER JOIN tr_polacutting_new bx ON (bx.id_product_wip = ax.id_product_wip AND ax.id_material = bx.id_material
                    AND bx.id_marker = ax.id_marker AND ax.n_panjang_gelar/100 = bx.v_gelar AND bx.v_set = ax.n_hasil_gelar)
                    WHERE bx.f_marker_utama = TRUE
                    GROUP BY 1,2,3,4
                    ORDER BY 1,2,3,4
                ) j ON (j.id_product_wip = b.id_product_wip AND b.id_material = j.id_material AND j.v_gelar = b.v_gelar AND b.v_set = j.v_set)
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_material_cutting_new'
                WHERE $where_company a.d_document BETWEEN '$dfrom' AND current_date AND a.i_status = ANY(string_to_array('$i_status', ',')) AND e.i_status = ANY(string_to_array('$i_status', ',')) $where_bagian
                    UNION ALL
                SELECT c.name AS e_company_name, 'Keluar' AS e_jenis_transaksi, cc.short||' - '||d.e_bagian_name as e_bagian_name, a.i_document, a.d_document,
                r.i_document AS i_referensi, r.d_document AS d_referensi, e.e_bagian_name AS e_pengirim_penerima, a.e_remark,
                f.i_product_wip AS i_product, concat(f.e_product_wipname, ' ~ ', h.e_color_name, ' ~ ', s.e_size_name) AS e_product_name,
                i.i_material, i.e_material_name, g.v_gelar, round(g.n_quantity_gelaran_realisasi,2) AS n_quantity_gelaran, g.v_set,
                round(g.n_quantity_gelaran_realisasi * g.v_set,2) AS v_set_total, g.n_quantity_realisasi AS n_quantity, count(b.*) AS jumlah_komponen,
                0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.i_document as i_document_om
                FROM tm_stb_cutting_new a
                INNER JOIN tm_stb_cutting_item_new b ON (b.id_document = a.id)
                INNER JOIN public.company c ON (c.id = a.id_company_tujuan)
                INNER JOIN tr_bagian d ON (d.i_bagian = a.i_bagian AND a.id_company = d.id_company)
                INNER JOIN public.company cc ON (cc.id = a.id_company)
                INNER JOIN tr_bagian e ON (e.i_bagian = a.i_bagian_tujuan AND a.id_company_tujuan = e.id_company)
                INNER JOIN tm_realisasi_cutting_item g ON (g.id = b.id_realisasi_item)
                INNER JOIN tr_material i ON (i.id = g.id_material)
                INNER JOIN tr_product_wip f ON (f.id = g.id_product_wip)
                INNER JOIN tr_color h ON (h.i_color = f.i_color AND f.id_company = h.id_company)
                LEFT JOIN tr_size s ON (s.id = f.id_size)
                LEFT JOIN (
                    SELECT DISTINCT a.id, e.i_document, e.d_document
                    FROM tm_realisasi_cutting_item a
                    INNER JOIN tm_realisasi_cutting ab ON (ab.id = a.id_document)
                    INNER JOIN tm_schedule_cutting_item_new b ON (b.id = a.id_schedule_cutting_item)
                    INNER JOIN tm_masuk_material_cutting_item_new c ON (c.id = b.id_masuk_material_cutting_item)
                    INNER JOIN tm_stb_material_cutting_item_new d ON (d.id = c.id_document_referensi_item)
                    INNER JOIN tm_stb_material_cutting_new e ON (e.id = d.id_document)
                    $where_company3
                    ORDER BY 1
                ) r ON (r.id = g.id)
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_stb_cutting_new'
                WHERE $where_company2 a.d_document BETWEEN '$dfrom' AND current_date AND a.i_status = ANY(string_to_array('$i_status', ',')) $where_bagian
                GROUP BY 1,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,20,x.i_document
                UNION ALL
                SELECT c.name AS e_company_name, 'Keluar' AS e_jenis_transaksi, cc.short||' - '||d.e_bagian_name as e_bagian_name, a.i_document, a.d_document,
                f.i_document AS i_referensi, f.d_document AS d_referensi, g.e_bagian_name AS e_pengirim_penerima, a.e_remark,
                h.i_product_wip AS i_product, concat(h.e_product_wipname, ' ~ ', j.e_color_name, ' ~ ', s.e_size_name) AS e_product_name,
                i.i_material, i.e_material_name, b.v_gelar, round(b.n_quantity_gelaran_retur,2) AS n_quantity_gelaran, b.v_set,
                round(b.n_quantity_gelaran_retur * b.v_set,2) AS v_set_total, b.n_quantity_retur AS n_quantity, COALESCE (jumlah_komponen,0) AS jumlah_komponen,
                0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.i_document as i_document_om
                FROM tm_cutting_retur a
                INNER JOIN tm_cutting_retur_item b ON (b.id_document = a.id)
                INNER JOIN public.company c ON (c.id = a.id_company_tujuan)
                INNER JOIN tr_bagian d ON (d.i_bagian = a.i_bagian AND a.id_company = d.id_company)
                INNER JOIN public.company cc ON (cc.id = a.id_company)
                INNER JOIN tm_masuk_material_cutting_item_new e ON (e.id = b.id_masuk_material_cutting_item)
                INNER JOIN tm_masuk_material_cutting_new f ON (f.id = e.id_document)
                INNER JOIN tr_bagian g ON (g.i_bagian = f.i_bagian AND f.id_company = g.id_company)
                INNER JOIN tr_product_wip h ON (h.id = b.id_product_wip)
                INNER JOIN tr_material i ON (i.id = b.id_material)
                INNER JOIN tr_color j ON (j.i_color = h.i_color AND h.id_company = j.id_company)
                LEFT JOIN tr_size s ON (s.id = h.id_size)
                LEFT JOIN (
                    SELECT ax.id_product_wip, ax.id_material, ax.n_panjang_gelar/100 AS v_gelar, ax.n_hasil_gelar AS v_set, count(*) AS jumlah_komponen
                    FROM tm_panel_item ax
                    INNER JOIN tr_polacutting_new bx ON (bx.id_product_wip = ax.id_product_wip AND ax.id_material = bx.id_material
                    AND bx.id_marker = ax.id_marker AND ax.n_panjang_gelar/100 = bx.v_gelar AND bx.v_set = ax.n_hasil_gelar)
                    WHERE bx.f_marker_utama = TRUE
                    GROUP BY 1,2,3,4
                    ORDER BY 1,2,3,4
                ) k ON (k.id_product_wip = b.id_product_wip AND b.id_material = k.id_material AND k.v_gelar = b.v_gelar AND b.v_set = k.v_set)
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_cutting_retur'
                WHERE $where_company2 a.d_document BETWEEN '$dfrom' AND current_date AND a.i_status = ANY(string_to_array('$i_status', ',')) $where_bagian
                ORDER BY 1, 3,5,4,7,6,8,9,10
            ) a
            /* test filter by company session */
            /*INNER JOIN public.company b ON b.name = a.e_company_name AND b.id = $this->id_company*/
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
            OR a.e_remark ILIKE '%$search%'
            OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
            OR a.e_bagian_name ILIKE '%$search%')
            ORDER BY a.d_document $paginate
            -- UNION ALL

        SQL;

        /* $sql .= <<<SQL
            SELECT * FROM (
                WITH CTE AS (
                    SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
                    FROM tr_material a
                    INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                    WHERE TRUE $where_and
                )
                SELECT
                    x.name AS company, 'Masuk' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                    p.i_material, p.e_material_name,
                    b.e_remark AS e_remark_item,
                    p.e_satuan_name,
                    sum(b.n_quantity) n_quantity
                FROM tm_masuk_material_cutting_new a
                INNER JOIN tm_masuk_material_cutting_item_new b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tm_stb_material_cutting_new d ON d.id = a.id_document_referensi
                INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                INNER JOIN public.company d3 ON d3.id = d2.id_company
                INNER JOIN public.company x ON a.id_company = x.id
                INNER JOIN CTE p ON p.id_material = b.id_material
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
                UNION ALL
                SELECT
                    x.name AS company, 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    bb.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    d.name AS bagian_tujuan, j.e_jenis_name,
                    p.i_material, p.e_material_name,
                    b.e_remark AS e_remark_item,
                    p.e_satuan_name,
                    sum(b.n_quantity) n_quantity
                FROM tm_stb_cutting_new a
                INNER JOIN tm_stb_cutting_item_new b ON b.id_document = a.id
                INNER JOIN tm_realisasi_cutting_item ba ON ba.id = b.id_realisasi_item
                INNER JOIN tm_realisasi_cutting  bb ON bb.id = ba.id_document
                INNER JOIN tm_panel_item bc ON bc.id = b.id_panel_item
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN public.company d ON d.id = a.id_company_tujuan
                INNER JOIN public.company x ON a.id_company = x.id
                INNER JOIN CTE p ON p.id_material = bc.id_material
                LEFT JOIN tr_jenis_barang_keluar j ON j.id = a.id_jenis_barang_keluar
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
                UNION ALL
                SELECT
                    x.name AS company, 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    '-' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    concat(e.name, ' - ', d.e_bagian_name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                    p.i_material, p.e_material_name,
                    b.e_remark AS e_remark_item,
                    p.e_satuan_name,
                    sum(b.n_quantity_retur) n_quantity
                FROM tm_cutting_retur a
                INNER JOIN tm_cutting_retur_item b ON b.id_document = a.id
                INNER JOIN CTE p ON p.id_material = b.id_material
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian_tujuan AND d.id_company = a.id_company_tujuan
                INNER JOIN public.company e ON e.id = d.id_company
                INNER JOIN public.company x ON a.id_company = x.id
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
            ) a
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
            OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
            OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
            OR a.bagian_tujuan ILIKE '%$search%')
            ORDER BY d_document $paginate
        SQL; */


        return $sql;
    }

    public function get_sql_data_transaction_pengadaan_product($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT DISTINCT * FROM (
                    WITH CTE AS (
                        SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        WHERE a.id_company = $this->id_company
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        d.i_keluar_qcset AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        CONCAT(d2.e_bagian_name, ' - ', d22.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity_terima AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        x.i_document as i_document_om
                    FROM tm_masuk_pengadaan a
                    INNER JOIN tm_masuk_pengadaan_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tm_keluar_qcset d ON d.id = a.id_reff
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                    INNER JOIN public.company d22 ON d22.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = d.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_pengadaan'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_keluar_pengadaan AS i_document, a.d_keluar_pengadaan AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d.e_bagian_name, ' - ', d2.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity_product_wip AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        x.i_document as i_document_om
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_tujuan AND d.id_company = a.id_company_bagian
                    INNER JOIN public.company d2 ON d2.id = d.id_company
                    INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                    LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_pengadaan'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        CONCAT(d2.e_bagian_name, ' - ', d22.name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity_wip AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        x.i_document as i_document_om
                    FROM tm_retur_masuk_pengadaan a
                    INNER JOIN tm_retur_masuk_pengadaan_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tm_stbjahit_retur d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                    INNER JOIN public.company d22 ON d22.id = d2.id_company
                    INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_retur_masuk_pengadaan'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_retur AS i_document, a.d_retur AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        CONCAT(d.e_bagian_name, ' - ', d2.name) AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity_set_return AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        x.i_document as i_document_om
                    FROM tm_retur_keluar_pengadaan a
                    LEFT JOIN (
                            SELECT DISTINCT id_retur_keluar, id_product_wip, max(n_quantity_set_return) AS n_quantity_set_return, string_agg(e_remark, ', ') AS e_remark
                            FROM tm_retur_keluar_pengadaan_item WHERE id_company = $this->id_company GROUP BY 1, 2
                    ) AS b ON b.id_retur_keluar = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_tujuan AND d.id_company = a.id_company
                    INNER JOIN public.company d2 ON d2.id = d.id_company
                    INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_retur_keluar_pengadaan'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_keluar_pengadaan AS i_document, a.d_keluar_pengadaan AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d.e_bagian_name, ' - ', d2.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity_product_wip AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        x.i_document as i_document_om
                    FROM tm_keluar_pengadaan_packing a
                    INNER JOIN tm_keluar_pengadaan_packing_item_new b ON b.id_keluar_pengadaan = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_tujuan AND d.id_company = a.id_company_bagian
                    INNER JOIN public.company d2 ON d2.id = d.id_company
                    INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                    LEFT JOIN tr_jenis_barang_keluar g on g.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_pengadaan_packing'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        case when b.n_quantity < 0 then 'Keluar' else 'Masuk' end AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                        a.i_adjustment as i_document, a.d_adjustment as d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, '' as e_jenis_name,
                        p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name, null as i_document_om
                    FROM produksi.tm_adjustment_jadi a
                    INNER JOIN produksi.tm_adjustment_jadi_item b ON (b.id_adjustment = a.id)
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN CTE p ON p.id_product_base = b.id_product_base
                    WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND bg.i_type = '09'
                    AND bg.i_bagian = '$ibagian'
            ) a
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
            OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
            OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
            OR a.bagian_tujuan ILIKE '%$search%')
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_pengadaan_material($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT * FROM (
                    WITH CTE AS (
                        SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
                        FROM tr_material a
                        INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                        WHERE a.id_company = $this->id_company AND a.i_kode_group_barang IN ('GRB0005', 'GRB0004')
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        d.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name, '' as i_document_om
                    FROM tm_masuk_material a
                    INNER JOIN tm_masuk_material_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tm_stb_material d ON d.id = a.id_document_referensi
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_material = b.id_material
                    -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_material'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT DISTINCT ON (b.id, b.id_product_wip, p.id_material)
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_keluar_pengadaan AS i_document, a.d_keluar_pengadaan AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item,
                        (b.n_quantity_product_wip * d.v_gelar) / nullif(COALESCE (d.v_set, 1),0) AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll,
                        p.e_satuan_name, '' as i_document_om
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_polacutting_new d ON d.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company_bagian
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_material = d.id_material
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_pengadaan'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT DISTINCT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_keluar_pengadaan AS i_document, a.d_keluar_pengadaan AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity_product_wip AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' as i_document_om
                    FROM tm_keluar_pengadaan_packing a
                    INNER JOIN tm_keluar_pengadaan_packing_item_new b ON b.id_keluar_pengadaan = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_polacutting_new d ON d.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company_bagian
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_material = d.id_material
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_pengadaan_packing'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT DISTINCT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_retur AS i_document, a.d_retur AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(d2.e_bagian_name, ' - ', d3.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity_retur AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        '' as i_document_om
                    FROM tm_retur_keluar_gudang a
                    INNER JOIN tm_retur_keluar_gudang_item b ON b.id_retur_keluar = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                    INNER JOIN public.company d3 ON d3.id = d2.id_company
                    INNER JOIN CTE p ON p.id_material = b.id_material
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_retur_keluar_gudang'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                        AND c.i_type = '09'
            ) a
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
            OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
            OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
            OR a.bagian_tujuan ILIKE '%$search%')
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_pengesetan($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT * FROM (
                    WITH CTE AS (
                        SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
                        FROM tr_material a
                        INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                        WHERE a.id_company = $this->id_company
                    ),
                    PRODUCT AS (
                        SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        INNER JOIN tr_size d ON d.id = a.id_size
                        INNER JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        e.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, c.bagian,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM tm_masuk_qcset_new a
                    INNER JOIN tm_masuk_qcset_item_new b ON b.id_document = a.id
                    INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tm_stb_cutting e ON e.id = a.id_document_reff
                    INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    /* LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_qcset_new' */
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        e.i_document AS i_referensi, e.i_document as i_sj_supplier, e.d_document as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, g.e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, c.bagian,
                        '' AS e_type_makloon_name, a.i_document_om
                    FROM tm_masuk_qcset_new2 a
                    INNER JOIN tm_masuk_qcset_item_new2 b ON b.id_document = a.id
                    INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tm_stb_cutting_new e ON e.id = a.id_document_reff
                    INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    /* LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_qcset_new2' */
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        d.i_retur AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d2.e_bagian_name AS bagian_tujuan, 'Perbaikan' AS e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_qty_terima AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, '' AS bagian,
                        '' AS e_type_makloon_name, x.i_document as i_document_om
                    FROM tm_masuk_retur_pengadaan a
                    INNER JOIN tm_masuk_retur_pengadaan_item b ON b.id_retur_masuk = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tm_retur_keluar_pengadaan d ON d.id = a.id_document_reff
                    INNER JOIN tm_retur_keluar_pengadaan_item di ON di.id_retur_keluar = d.id
                        AND di.id_panel_item = b.id_panel_item
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                    INNER JOIN CTE p ON p.id_material = b.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = b.id_product_wip
                    /* LEFT JOIN tm_order_makloon_panel x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_retur_pengadaan'*/
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_retur_pengadaan'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        a.i_document_supplier AS i_referensi, a.i_document_supplier as i_sj_supplier, a.d_supplier as d_sj_supplier, a.e_remark,
                        e.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, c.bagian,
                        m.e_type_makloon_name, a.i_document_om
                    FROM tm_masuk_makloonqcset a
                    INNER JOIN tm_masuk_makloonqcset_item b ON b.id_document = a.id
                    INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_supplier e ON e.id = a.id_supplier
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    LEFT JOIN tr_type_makloon m ON m.id = a.id_type_makloon
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_makloonqcset'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, d.e_bagian_name,
                        a.i_keluar_qcset AS i_document, a.d_keluar_qcset AS d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity_product_wip AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, c.bagian,
                        '' AS e_type_makloon_name, x.i_document as i_document_om
                    FROM tm_keluar_qcset a
                    INNER JOIN tm_keluar_qcset_item b ON b.id_keluar_qcset = a.id
                    INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    /* LEFT JOIN tm_order_makloon_panel x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_qcset' */
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_qcset'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_qcset BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        e.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, c.bagian,
                        m.e_type_makloon_name, x.i_document as i_document_om
                    FROM tm_keluar_makloon_qcset_new a
                    INNER JOIN tm_keluar_makloon_qcset_item_new b ON b.id_document = a.id
                    INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_supplier e ON e.id = a.id_supplier
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    LEFT JOIN tr_type_makloon m ON m.id = a.id_type_makloon
                    /* LEFT JOIN tm_order_makloon_panel x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_makloon_qcset_new' */
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_makloon_qcset_new'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        case when b.n_quantity < 0 then 'Keluar' else 'Masuk' end AS jenis_transaksi, bg.e_bagian_name as e_bagian_name,
                        a.i_adjustment as i_document, a.d_adjustment as d_document,
                        '' AS i_referensi, '' as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, '' as e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name, '' as bagian,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                        '' AS e_type_makloon_name, null as i_document_om
                    FROM produksi.tm_adjustment_panel a
                    INNER JOIN produksi.tm_adjustment_panel_item b ON (b.id_adjustment = a.id)
                    INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                    INNER JOIN produksi.tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    WHERE a.id_company = $this->id_company AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND bg.i_type = '08'
                    AND bg.i_bagian = '$ibagian'
                    /** konversi */
                    UNION ALL
                    SELECT DISTINCT
                        'Keluar' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null::date as d_sj_supplier, a.e_remark,
                        d2.e_bagian_name AS bagian_tujuan, 'BAGUS' AS e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, a.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, c.bagian,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM produksi.tm_konversi_panel a
                    INNER JOIN produksi.tm_konversi_panel_item b ON b.id_document = a.id
                    INNER JOIN tm_panel_item c ON c.id_product_wip = a.id_product_wip AND c.i_panel = a.i_panel
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_bagian AND d2.id_company = a.id_company
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT DISTINCT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null::date as d_sj_supplier, a.e_remark,
                        d2.e_bagian_name AS bagian_tujuan, 'BAGUS' AS e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name, c.bagian,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM produksi.tm_konversi_panel a
                    INNER JOIN produksi.tm_konversi_panel_item b ON b.id_document = a.id
                    INNER JOIN tm_panel_item c ON c.id_product_wip = b.id_product_wip AND c.i_panel = b.i_panel
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_bagian AND d2.id_company = a.id_company
                    INNER JOIN CTE p ON p.id_material = c.id_material
                    INNER JOIN PRODUCT t ON t.id_product_wip = c.id_product_wip
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** konversi */
            ) a
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
            OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
            OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
            OR a.bagian_tujuan ILIKE '%$search%' OR a.i_product_base ILIKE '%$search%'
            OR a.e_product_basename ILIKE '%$search%'
            )
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_pengesetan_barang_jadi($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT * FROM (
                WITH CTE AS (
                    SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, e.e_satuan_name
                    FROM tr_product_base a
                    INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                    LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                    LEFT JOIN tr_size d ON d.id = a.id_size
                    LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                    WHERE a.id_company = $this->id_company
                )
                SELECT
                    'Masuk' AS jenis_transaksi, d.e_bagian_name,
                    a.i_document, a.d_document,
                    e.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, g.e_jenis_name,
                    b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    '' AS e_type_makloon_name, x.i_document as i_document_om
                FROM tm_masuk_qcset_new a
                INNER JOIN (
                            SELECT DISTINCT ON (a.id_document, b.id_product_wip) a.id_document, b.id_product_wip, (a.n_quantity / a.n_quantity_penyusun) n_quantity, a.e_remark
                            FROM tm_masuk_qcset_item_new a
                            INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                            WHERE id_company = $this->id_company AND a.n_quantity_penyusun > 0
                ) b ON b.id_document = a.id
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                INNER JOIN tm_stb_cutting e ON e.id = a.id_document_reff
                INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                INNER JOIN public.company f2 ON f2.id = f.id_company
                LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_qcset_new'
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Masuk' AS jenis_transaksi, d.e_bagian_name,
                    a.i_document, a.d_document,
                    e.i_document AS i_referensi, e.i_document as i_sj_supplier, e.d_document as d_sj_supplier, a.e_remark,
                    concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, g.e_jenis_name,
                    b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    '' AS e_type_makloon_name, a.i_document_om
                FROM tm_masuk_qcset_new2 a
                INNER JOIN (
                            SELECT DISTINCT ON (a.id_document, b.id_product_wip) a.id_document, b.id_product_wip, (a.n_quantity / a.n_quantity_penyusun) n_quantity, a.e_remark
                            FROM tm_masuk_qcset_item_new2 a
                            INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                            INNER JOIN tm_masuk_qcset_new2 c ON c.id = a.id_document
                            WHERE id_company = $this->id_company AND a.n_quantity_penyusun > 0
                ) b ON b.id_document = a.id
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                INNER JOIN tm_stb_cutting_new e ON e.id = a.id_document_reff
                INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                INNER JOIN public.company f2 ON f2.id = f.id_company
                LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                -- LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_qcset_new2'
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Masuk' AS jenis_transaksi, c.e_bagian_name,
                    a.i_document, a.d_document,
                    d.i_retur AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    d2.e_bagian_name AS bagian_tujuan, 'Perbaikan' AS e_jenis_name,
                    '-' AS e_remark_item, b.n_qty_terima AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    '' AS e_type_makloon_name, x.i_document as i_document_om
                FROM tm_masuk_retur_pengadaan a
                INNER JOIN (
                            SELECT DISTINCT ON (a.id_retur_masuk, a.id_product_wip) a.id_retur_masuk, a.id_product_wip, a.n_qty_terima
                            FROM tm_masuk_retur_pengadaan_item a
                            WHERE id_company = $this->id_company
                ) b ON b.id_retur_masuk = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tm_retur_keluar_pengadaan d ON d.id = a.id_document_reff
                INNER JOIN tr_bagian d2 ON d2.i_bagian = d.i_bagian AND d2.id_company = d.id_company
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_retur_pengadaan'
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Masuk' AS jenis_transaksi, d.e_bagian_name,
                    a.i_document, a.d_document,
                    a.i_document_supplier AS i_referensi, a.i_document_supplier as i_sj_supplier, a.d_supplier as d_sj_supplier, a.e_remark,
                    e.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                    '-' AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    m.e_type_makloon_name, a.i_document_om
                FROM tm_masuk_makloonqcset a
                INNER JOIN (
                            SELECT DISTINCT ON (a.id_document, b.id_product_wip) a.id_document, b.id_product_wip, a.n_quantity
                            FROM tm_masuk_makloonqcset_item a
                            INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                            WHERE a.id_company = $this->id_company
                ) b ON b.id_document = a.id
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                INNER JOIN tr_supplier e ON e.id = a.id_supplier
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                LEFT JOIN tr_type_makloon m ON m.id = a.id_type_makloon
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_makloonqcset'
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Keluar' AS jenis_transaksi, d.e_bagian_name,
                    a.i_keluar_qcset AS i_document, a.d_keluar_qcset AS d_document,
                    '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                    '-' AS e_remark_item, b.n_quantity_product_wip AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    '' AS e_type_makloon_name, x.i_document as i_document_om
                FROM tm_keluar_qcset a
                INNER JOIN (
                            SELECT DISTINCT ON (a.id_keluar_qcset, a.id_product_wip) a.id_keluar_qcset, a.id_product_wip, n_quantity_product_wip
                            FROM tm_keluar_qcset_item a
                            WHERE a.id_company = $this->id_company
                ) b ON b.id_keluar_qcset = a.id
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_qcset'
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_keluar_qcset BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT
                    'Keluar' AS jenis_transaksi, d.e_bagian_name,
                    a.i_document, a.d_document,
                    '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                    e.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                    '-' AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    m.e_type_makloon_name, x.i_document as i_document_om
                FROM tm_keluar_makloon_qcset_new a
                INNER JOIN (
                            SELECT DISTINCT ON (a.id_document, b.id_product_wip) a.id_document, b.id_product_wip, a.n_quantity
                            FROM tm_keluar_makloon_qcset_item_new a
                            INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                            WHERE a.id_company = $this->id_company
                ) b ON b.id_document = a.id
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                INNER JOIN tr_supplier e ON e.id = a.id_supplier
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                LEFT JOIN tr_type_makloon m ON m.id = a.id_type_makloon
                LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_makloon_qcset_new'
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                /* konversi */
                UNION ALL
                SELECT DISTINCT
                    'Keluar' AS jenis_transaksi, d.e_bagian_name,
                    a.i_document, a.d_document,
                    '' AS i_referensi, null as i_sj_supplier, null::date as d_sj_supplier, a.e_remark,
                    d2.e_bagian_name AS bagian_tujuan, 'BAGUS' AS e_jenis_name,
                    '-' AS e_remark_item, (a.n_quantity/b.n_qty_penyusun) n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    '' AS e_type_makloon_name, '' as i_document_om
                FROM produksi.tm_konversi_panel a
                INNER JOIN (
                            SELECT a.id_product_wip, a.i_panel, a.n_qty_penyusun
                            FROM produksi.tm_panel_item a
                            inner join tr_product_wip b on b.id = a.id_product_wip and b.id_company = 12
                            where a.f_status = 't'
                ) b on b.id_product_wip = a.id_product_wip and b.i_panel = a.i_panel
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_bagian AND d2.id_company = a.id_company
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                UNION ALL
                SELECT DISTINCT
                    'Masuk' AS jenis_transaksi, d.e_bagian_name,
                    a.i_document, a.d_document,
                    '' AS i_referensi, null as i_sj_supplier, null::date as d_sj_supplier, a.e_remark,
                    d2.e_bagian_name AS bagian_tujuan, 'BAGUS' AS e_jenis_name,
                    '-' AS e_remark_item, (aa.n_quantity/b.n_qty_penyusun) n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, t.e_satuan_name,
                    t.i_product_base, t.e_product_basename, t.e_color_name, t.e_size_name,
                    '' AS e_type_makloon_name, '' as i_document_om
                FROM produksi.tm_konversi_panel a
                INNER JOIN produksi.tm_konversi_panel_item aa ON aa.id_document = a.id
                INNER JOIN (
                            SELECT a.id_product_wip, a.i_panel, a.n_qty_penyusun
                            FROM produksi.tm_panel_item a
                            inner join tr_product_wip b on b.id = a.id_product_wip and b.id_company = 12
                            where a.f_status = 't'
                ) b on b.id_product_wip = aa.id_product_wip and b.i_panel = aa.i_panel
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_bagian AND d2.id_company = a.id_company
                INNER JOIN CTE t ON t.id_product_wip = b.id_product_wip
                WHERE a.id_company = $this->id_company
                    AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                /* konversi */
        ) a
        WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
        OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
        OR a.bagian_tujuan ILIKE '%$search%')
        ORDER BY a.d_document $paginate
        SQL;
        // var_dump($sql); die();

        return $sql;
    }

    public function get_list_bagian_unit_jahit()
    {
        if ($this->list_bagian_unit_jahit != null) {
            return $this->list_bagian_unit_jahit;
        }

        $list_bagian_unit_jahit = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '10' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian_unit_jahit[] = $row->i_bagian;
        }
        /** custom bagian, all unit jahit */
        $list_bagian_unit_jahit[] = 'UJ000';

        /** all bagian internal jahit */
        $list_bagian_unit_jahit[] = 'UJ00';

        $this->list_bagian_unit_jahit = $list_bagian_unit_jahit;

        return $this->list_bagian_unit_jahit;
    }

    public function get_list_bagian_unit_packing()
    {
        if ($this->list_bagian_unit_packing != null) {
            return $this->list_bagian_unit_packing;
        }

        $list_bagian_unit_packing = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '12' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian_unit_packing[] = $row->i_bagian;
        }
        /** custom bagian, all unit packing */
        $list_bagian_unit_packing[] = 'PACK00';

        $this->list_bagian_unit_packing = $list_bagian_unit_packing;

        return $this->list_bagian_unit_packing;
    }

    public function get_list_bagian_unit_cutting()
    {
        if ($this->list_bagian_unit_cutting != null) {
            return $this->list_bagian_unit_cutting;
        }

        $list_bagian_unit_cutting = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '07' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian_unit_cutting[] = $row->i_bagian;
        }
        /** custom bagian, all unit cutting */
        $list_bagian_unit_cutting[] = 'CUT00';

        $this->list_bagian_unit_cutting = $list_bagian_unit_cutting;

        return $this->list_bagian_unit_cutting;
    }

    public function get_list_bagian_unit_pengesetan()
    {
        if ($this->list_bagian_unit_pengesetan != null) {
            return $this->list_bagian_unit_pengesetan;
        }

        $list_bagian = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '08' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian[] = $row->i_bagian;
        }

        $this->list_bagian_unit_pengesetan = $list_bagian;

        return $this->list_bagian_unit_pengesetan;
    }

    public function get_list_bagian_unit_pengadaan()
    {
        if ($this->list_bagian_unit_pengadaan != null) {
            return $this->list_bagian_unit_pengadaan;
        }

        $list_bagian = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '$this->PENGADAAN' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian[] = $row->i_bagian;
        }

        $this->list_bagian_unit_pengadaan = $list_bagian;

        return $this->list_bagian_unit_pengadaan;
    }

    public function get_list_bagian_unit_finishing()
    {
        if ($this->list_bagian_unit_finishing != null) {
            return $this->list_bagian_unit_finishing;
        }

        $list_bagian = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '$this->FINISHING' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian[] = $row->i_bagian;
        }

        $this->list_bagian_unit_finishing = $list_bagian;

        return $this->list_bagian_unit_finishing;
    }

    public function get_list_bagian_grey()
    {
        if ($this->list_bagian_grey != null) {
            return $this->list_bagian_grey;
        }

        $list_bagian = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '$this->GREY' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian[] = $row->i_bagian;
        }

        $this->list_bagian_grey = $list_bagian;

        return $this->list_bagian_grey;
    }

    public function get_list_bagian_warping()
    {
        if ($this->list_bagian_warping != null) {
            return $this->list_bagian_warping;
        }

        $list_bagian = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '$this->WARPING' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian[] = $row->i_bagian;
        }

        $this->list_bagian_warping = $list_bagian;

        return $this->list_bagian_warping;
    }

    public function get_list_bagian_knitting()
    {
        if ($this->list_bagian_knitting != null) {
            return $this->list_bagian_knitting;
        }

        $list_bagian = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '$this->KNITTING' AND f_status = 't' AND id_company = $this->id_company GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian[] = $row->i_bagian;
        }

        $this->list_bagian_knitting = $list_bagian;

        return $this->list_bagian_knitting;
    }

    public function query_bagian_unit_jahit_eksternal($cari = '', $dfrom = null, $dto = null, $i_status = null)
    {
        /** default parameter */
        $periode = date('Ym');
        if ($dfrom == null) {
            $dfrom = date('Y-m-01');
            $periode = date('Ym', strtotime($dfrom));
        }
        if ($dto == null) $dto = date('Y-m-d');
        if ($i_status == null) $i_status = '6';

        $sql = <<<SQL
                    SELECT
                        DISTINCT c.id, c.i_bagian, c.e_bagian_name, d.name
                    FROM (
                            SELECT *
                            FROM f_mutasi_unitjahit_baca_external($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '', '$i_status')
                            WHERE (m_masuk + m_retur + m_tolakan + m_sample)::int > 0
                                OR (k_keluar + k_retur + k_reject)::int  > 0
                                OR saldo_akhir > 0
                    ) a
                    INNER JOIN tr_product_base b ON b.id = a.id_product_base
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN public.company d ON d.id = c.id_company
                    WHERE a.id_company IS NOT NULL
                            AND (
                                a.id_company = $this->id_company
                                OR id_product_base IN (
                                    SELECT id FROM tr_product_base WHERE id_company = $this->id_company AND f_status = 't'
                                )
                            )
        SQL;

        return $this->db->query($sql);
    }

    public function query_bagian_unit_packing_eksternal($cari = '', $dfrom = null, $dto = null, $i_status = null)
    {
        /** default parameter */
        $periode = date('Ym');
        if ($dfrom == null) {
            $dfrom = date('Y-m-01');
            $periode = date('Ym', strtotime($dfrom));
        }
        if ($dto == null) $dto = date('Y-m-d');
        if ($i_status == null) $i_status = '6';

        $sql = <<<SQL
                    SELECT
                        DISTINCT c.id, c.i_bagian, c.e_bagian_name, d.name
                    FROM (
                            SELECT *
                            FROM f_mutasi_stock_packing_baca_eksternal($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '', '$i_status')
                            WHERE (n_masuk_total)::int > 0
                                OR (n_keluar_total)::int  > 0
                                OR n_saldo_akhir > 0
                            UNION
                            SELECT *
                            FROM f_mutasi_stock_packing($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '', '$i_status')
                            WHERE (n_masuk_total)::int > 0
                                OR (n_keluar_total)::int  > 0
                                OR n_saldo_akhir > 0
                    ) a
                    INNER JOIN tr_product_base b ON b.id = a.id_product_base
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN public.company d ON d.id = c.id_company
                    WHERE a.id_company IS NOT NULL
                            AND (
                                a.id_company = $this->id_company
                                OR id_product_base IN (
                                    SELECT id FROM tr_product_base WHERE id_company = $this->id_company AND f_status = 't'
                                )
                            )
        SQL;

        return $this->db->query($sql);
    }

    public function query_bagian_unit_cutting_eksternal($cari = '', $dfrom = null, $dto = null, $i_status = null)
    {
        /** default parameter */
        $periode = date('Ym');
        if ($dfrom == null) {
            $dfrom = date('Y-m-01');
            $periode = date('Ym', strtotime($dfrom));
        }
        if ($dto == null) $dto = date('Y-m-d');
        if ($i_status == null) $i_status = '6';

        $sql = <<<SQL
                    /* SELECT
                        DISTINCT c.id, c.i_bagian, c.e_bagian_name, d.name
                    FROM (
                            SELECT *
                            FROM f_mutasi_stock_packing_baca_eksternal($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '', '$i_status')
                            WHERE (n_masuk_total)::int > 0
                                OR (n_keluar_total)::int  > 0
                                OR n_saldo_akhir > 0
                            UNION
                            SELECT *
                            FROM f_mutasi_stock_packing($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '', '$i_status')
                            WHERE (n_masuk_total)::int > 0
                                OR (n_keluar_total)::int  > 0
                                OR n_saldo_akhir > 0
                    ) a
                    INNER JOIN tr_product_base b ON b.id = a.id_product_base
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN public.company d ON d.id = c.id_company
                    WHERE a.id_company IS NOT NULL
                            AND (
                                a.id_company = $this->id_company
                                OR id_product_base IN (
                                    SELECT id FROM tr_product_base WHERE id_company = $this->id_company AND f_status = 't'
                                )
                            ) */
                    SELECT DISTINCT c.id, c.i_bagian, c.e_bagian_name, d.name
                    FROM tr_bagian c
                    INNER JOIN public.company d ON d.id = c.id_company
                    WHERE c.i_type = '07' and c.f_status = 't'
                        AND (c.i_bagian ILIKE '%$cari%' OR c.e_bagian_name ILIKE '%$cari%' OR d.name ILIKE '%$cari%')
        SQL;

        return $this->db->query($sql);
    }

    public function import_saldo_makloon($data_product, $id_company, $i_supplier, $i_type, $e_mutasi_periode)
    {
        if (empty($data_product)) {
            return;
        }

        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_external (id_company, id_supplier, e_mutasi_periode, id_product, i_type, n_saldo_awal)';
        $sql_conflict = 'ON CONFLICT (id_company, id_supplier, e_mutasi_periode, id_product, i_type) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal ;';

        $values = [];
        foreach ($data_product as $data) {
            $i_product_wip = $data['i_product'];
            $id_product_wip = $data['id_product'];
            $n_saldo_awal = 'NULL';
            if ($data['n_saldo_awal'] !== null && $data['n_saldo_awal'] !== '') {
                $n_saldo_awal = $data['n_saldo_awal'];
            }

            if ($n_saldo_awal === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_supplier', '$e_mutasi_periode', '$id_product_wip', $i_type, $n_saldo_awal)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function import_saldo_pengadaan($data_product, $id_company, $i_bagian, $e_mutasi_periode)
    {
        if (empty($data_product)) {
            return;
        }

        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_pengadaan (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip)';
        $sql_conflict = 'ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal ;';

        $values = [];
        foreach ($data_product as $data) {
            $i_product_wip = $data['i_product'];
            $id_product_wip = $data['id_product'];
            $n_saldo_awal = 'NULL';
            if ($data['n_saldo_awal'] !== null && $data['n_saldo_awal'] !== '') {
                $n_saldo_awal = $data['n_saldo_awal'];
            }

            if ($n_saldo_awal === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_product_wip', $n_saldo_awal, $id_product_wip)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function import_saldo_finishing($data_product, $id_company, $i_bagian, $e_mutasi_periode)
    {
        if (empty($data_product)) {
            return;
        }

        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_wip (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)';
        $sql_conflict = <<<SQL
                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip)
                DO UPDATE SET n_saldo_awal=CASE WHEN EXCLUDED.n_saldo_awal IS NOT NULL THEN EXCLUDED.n_saldo_awal ELSE tm_mutasi_saldoawal_base_wip.n_saldo_awal END,
                    n_saldo_awal_repair=CASE WHEN EXCLUDED.n_saldo_awal_repair IS NOT NULL THEN EXCLUDED.n_saldo_awal_repair ELSE tm_mutasi_saldoawal_base_wip.n_saldo_awal_repair END;
        SQL;

        $values = [];
        foreach ($data_product as $data) {
            $i_product_wip = $data['i_product'];
            $id_product_wip = $data['id_product'];
            $n_saldo_awal = 'NULL';
            if ($data['n_saldo_awal'] !== null && $data['n_saldo_awal'] !== '') {
                $n_saldo_awal = $data['n_saldo_awal'];
            }

            $n_saldo_awal_repair = 'NULL';
            if ($data['n_saldo_awal_repair'] !== null && $data['n_saldo_awal_repair'] !== '') {
                $n_saldo_awal_repair = $data['n_saldo_awal_repair'];
            }

            if ($n_saldo_awal === 'NULL' && $n_saldo_awal_repair === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_product_wip', $n_saldo_awal, $id_product_wip, $n_saldo_awal_repair)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function import_saldo_material($data_material, $id_company, $i_bagian, $e_mutasi_periode)
    {
        if (empty($data_material)) {
            return;
        }

        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)';
        $sql_conflict = 'ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal ;';

        $values = [];
        foreach ($data_material as $data) {
            $id_material = $data['id_material'];
            $i_material = $data['i_material'];
            $n_saldo_awal = 'NULL';

            if ($data['n_saldo_awal'] !== null && $data['n_saldo_awal'] !== '') {
                $n_saldo_awal =  $data['n_saldo_awal'];
            }

            if ($n_saldo_awal === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_material', $n_saldo_awal, $id_material)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function import_saldo_packing($data_product, $id_company, $i_bagian, $e_mutasi_periode)
    {
        if (empty($data_product)) {
            return;
        }

        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_unitpacking (id_company, i_bagian, e_mutasi_periode, n_saldo_awal, id_product_base, n_saldo_awal_repair) ';
        $sql_conflict = <<<SQL
            ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_base)
            DO UPDATE SET n_saldo_awal=CASE WHEN EXCLUDED.n_saldo_awal IS NOT NULL THEN EXCLUDED.n_saldo_awal ELSE tm_mutasi_saldoawal_base_unitpacking.n_saldo_awal END,
                n_saldo_awal_repair=CASE WHEN EXCLUDED.n_saldo_awal_repair IS NOT NULL THEN EXCLUDED.n_saldo_awal_repair ELSE tm_mutasi_saldoawal_base_unitpacking.n_saldo_awal_repair END;
        SQL;

        $values = [];
        foreach ($data_product as $data) {
            $n_saldo_awal = $data['n_saldo_awal'];
            $id_product_base = $data['id_product'];
            $n_saldo_awal = 'NULL';
            if ($data['n_saldo_awal'] !== null && $data['n_saldo_awal'] !== '') {
                $n_saldo_awal = $data['n_saldo_awal'];
            }

            $n_saldo_awal_repair = 'NULL';
            if ($data['n_saldo_awal_repair'] !== null && $data['n_saldo_awal_repair'] !== '') {
                $n_saldo_awal_repair = $data['n_saldo_awal_repair'];
            }

            if ($n_saldo_awal === 'NULL' && $n_saldo_awal_repair === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', $n_saldo_awal, $id_product_base, $n_saldo_awal_repair)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function import_saldo_pengesetan($data_product, $id_company, $i_bagian, $e_mutasi_periode)
    {
        if (empty($data_product)) {
            return;
        }

        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_pengesettan (id_company, i_bagian, e_mutasi_periode, i_product_wip, id_panel_item, n_saldo_awal)';
        $sql_conflict = 'ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_panel_item, i_product_wip) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal ;';

        $values = [];
        foreach ($data_product as $data) {
            $id_panel = $data['id_product'];
            $i_product_wip = $data['i_product'];
            $n_saldo_awal = 'NULL';
            if ($data['n_saldo_awal'] !== null && $data['n_saldo_awal'] !== '') {
                $n_saldo_awal = $data['n_saldo_awal'];
            }

            if ($n_saldo_awal === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_product_wip', $id_panel, $n_saldo_awal)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function import_saldo_jahit($data_product, $id_company, $i_bagian, $e_mutasi_periode)
    {
        if (empty($data_product)) {
            return;
        }

        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_unitjahit (id_company, i_bagian, e_mutasi_periode, i_product_wip, id_product_wip, n_saldo_awal, n_saldo_awal_repair)';
        $sql_conflict = <<<SQL
            ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip)
            DO UPDATE SET n_saldo_awal=CASE WHEN EXCLUDED.n_saldo_awal IS NOT NULL THEN EXCLUDED.n_saldo_awal ELSE tm_mutasi_saldoawal_base_unitjahit.n_saldo_awal END,
                n_saldo_awal_repair=CASE WHEN EXCLUDED.n_saldo_awal_repair IS NOT NULL THEN EXCLUDED.n_saldo_awal_repair ELSE tm_mutasi_saldoawal_base_unitjahit.n_saldo_awal_repair END;
        SQL;

        $values = [];
        foreach ($data_product as $data) {
            $id_product_wip = $data['id_product'];
            $i_product_wip = $data['i_product'];
            $n_saldo_awal = 'NULL';
            if ($data['n_saldo_awal'] !== null && $data['n_saldo_awal'] !== '') {
                $n_saldo_awal = $data['n_saldo_awal'];
            }

            $n_saldo_awal_repair = 'NULL';
            if ($data['n_saldo_awal_repair'] !== null && $data['n_saldo_awal_repair'] !== '') {
                $n_saldo_awal_repair = $data['n_saldo_awal_repair'];
            }

            if ($n_saldo_awal === 'NULL' && $n_saldo_awal_repair === 'NULL') {
                continue;
            }

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_product_wip', $id_product_wip, $n_saldo_awal, $n_saldo_awal_repair)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function get_text_bagian($i_bagian, $id_company = null)
    {
        $text = '';

        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT * FROM tr_bagian WHERE i_bagian='$i_bagian' AND id_company = $id_company";
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $result = $query->row();
            $text = $result->e_bagian_name;
        }

        return $text;
    }

    public function get_lokasi($ibagian)
    {
        $sql = <<<SQL
            SELECT a.*, b.e_lokasi_name
            FROM tr_bagian a
            INNER JOIN tr_lokasi b ON b.i_lokasi = a.i_lokasi AND b.id_company = a.id_company
            WHERE a.i_bagian = '$ibagian'
        SQL;

        return $this->db->query($sql);
    }

    public function get_material($id_material)
    {
        $sql = "SELECT a.*, b.e_satuan_name FROM tr_material a
                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                WHERE a.id = $id_material";
        return $this->db->query($sql);
    }

    public function get_product($id_product_base = null, $id_product_wip = null)
    {
        $where_and = "AND b.id_product_base = $id_product_base";
        if ($id_product_wip != null) {
            $where_and = "AND b.id = $id_product_wip";
        }

        $sql = "SELECT a.i_product_base, a.e_product_basename,
                        b.i_product_wip, b.e_product_wipname,
                        c.e_color_name, d.e_size_name, e.e_satuan_name
                FROM tr_product_base a
                LEFT JOIN tr_product_wip b ON b.id_product_base = a.id
                LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                LEFT JOIN tr_size d ON d.id = a.id_size
                LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                WHERE a.f_status = 't' $where_and";

        return $this->db->query($sql);
    }

    public function get_panel_item($id_panel_item = null, $id_product_wip = null)
    {
        /** penggunaan I_PANEL */
        if ($id_panel_item != null && strpos($id_panel_item, "|") !== FALSE) {
            $arr = explode("|", $id_panel_item);
            $id_product_wip = $arr[0];
            $i_panel = trim($arr[1]);
            $sql = <<<SQL
                SELECT DISTINCT
                    b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name,
                    a.bagian, a.i_panel
                FROM tm_panel_item a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
                WHERE a.id_product_wip = $id_product_wip AND a.i_panel = '$i_panel'
            SQL;
            return $this->db->query($sql);
        }

        if ($id_product_wip != null) {
            $sql = "SELECT
                    b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name,
                    a.*
                FROM tm_panel_item a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
                WHERE a.id_product_wip = $id_product_wip";
            return $this->db->query($sql);
        }

        $sql = "SELECT
                    b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name,
                    a.*
                FROM tm_panel_item a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
                WHERE a.id = $id_panel_item";
        return $this->db->query($sql);
    }

    public function get_kartu_stock($i_bagian, $d_from, $d_to, $id_material)
    {
        /** default parameter */
        $awal = DateTime::createFromFormat('Y-m-d', $d_from);
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $d_from) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $id_company = $this->id_company;

        $sql = "";
        switch (true) {
            case in_array($i_bagian, $this->get_list_i_bagian($this->CUTTING)) || in_array($i_bagian, ['CUT00']): {
                    // $sql = $this->get_sql_data_transaction_cutting($i_bagian, $d_from, $d_to, '', '', $id_material);
                    $sql = <<<SQL
                    SELECT
                        a.*
                    FROM f_mutasi_stock_cutting_new_kartu_new(
                        $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', $id_material
                    ) a
                SQL;

                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGESETAN)): {
                    /** mode I_PANEL */
                    if (strpos($id_material, "|") !== FALSE) {
                        $arr = explode("|", $id_material);
                        $id_product_wip = $arr[0];
                        $i_panel = trim($arr[1]);

                        $sql = <<<SQL
                            SELECT
                                a.*
                            FROM f_mutasi_saldoawal_pengesettan_panel_kartu(
                                $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', $id_product_wip, '$i_panel'
                            ) a
                        SQL;
                    } else {
                        /** mode ID PANEL ITEM */
                        $sql = <<<SQL
                            SELECT
                                a.*
                            FROM f_mutasi_saldoawal_pengesettan_kartu_new(
                                $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', $id_material
                            ) a
                        SQL;
                    }

                    if (@$_POST['report_type'] == 'produk') {
                        $sql = <<<SQL
                            SELECT
                                a.*
                            FROM f_mutasi_saldoawal_pengesettan_produk_kartu_new(
                                $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', $id_material
                            ) a
                        SQL;
                    }

                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->PENGADAAN)): {
                    $sql = <<<SQL
                    SELECT
                        a.*
                    FROM f_mutasi_pengadaan_kartu_new(
                        $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', $id_material
                    ) a
                SQL;

                    if (@$_POST['report_type'] == 'material') {
                        $sql = <<<SQL
                        SELECT
                            a.*
                        FROM f_mutasi_material_pengadaan_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', $id_material
                        ) a
                    SQL;
                    }
                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->FINISHING)): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM f_mutasi_wip_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    if (@$_POST['report_type'] == 'material') {
                        $sql = <<<SQL
                        SELECT
                            a.*
                        FROM f_mutasi_material_finishing_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', $id_material
                        ) a
                    SQL;
                    }

                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->JAHIT)): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM f_mutasi_unit_jahit_internal_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->PACKING)): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM f_mutasi_unit_packing_internal_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->KNITTING)): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM f_mutasi_material_knitting_kartu(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', '', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    if (@$_POST['report_type'] == 'grey') {
                        $sql = <<<SQL
                         SELECT
                            a.*
                        FROM f_mutasi_material_knitting_grey_kartu(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', '', $id_material
                        ) a
                    SQL;
                    }

                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->WARPING)): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM f_mutasi_material_warping_kartu(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', '', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            case in_array($i_bagian, $this->get_list_i_bagian($this->GREY)): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM f_mutasi_material_grey_kartu(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', '', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            default:
                break;
        }

        return $this->db->query($sql);
    }

    public function get_kartu_stock_external($i_supplier, $d_from, $d_to, $id_material, $i_type)
    {
        /** default parameter */
        $awal = DateTime::createFromFormat('Y-m-d', $d_from);
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $d_from) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }

        $id_company = $this->id_company;

        $sql = "";
        switch (true) {
            case in_array($i_type, [$this->JAHIT]): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM produksi.f_mutasi_unit_jahit_external_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_supplier', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            case in_array($i_type, [$this->PACKING]): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM produksi.f_mutasi_unit_packing_external_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_supplier', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            case in_array($i_type, [$this->GREY]): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM produksi.f_mutasi_unit_grey_external_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_supplier', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            case in_array($i_type, [$this->PENGESETAN]): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM produksi.f_mutasi_unit_pengesetan_external_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_supplier', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            case in_array($i_type, [$this->FINISHING]): {
                    $sql = <<<SQL
                    WITH CTE AS (
                        SELECT
                            a.*
                        FROM produksi.f_mutasi_unit_finishing_external_kartu_new(
                            $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_supplier', '6', $id_material
                        ) a
                    )
                    SELECT a.*
                    FROM CTE a
                    -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
                SQL;

                    break;
                }

            default:
                break;
        }

        return $this->db->query($sql);
    }

    // public function get_list_i_bagian($i_type=null)
    // {
    //     $sql = "SELECT DISTINCT i_bagian FROM tr_bagian WHERE f_status = 't' AND i_type = '$i_type'";
    //     return $this->db->query($sql);
    // }

    public function get_list_i_bagian($i_type = null, $asArray = true)
    {
        if ($i_type == null) {
            $i_type = $this->CUTTING;
        }

        $sql = "SELECT DISTINCT i_bagian FROM tr_bagian WHERE f_status = 't' AND i_type = '$i_type' AND id_company = $this->id_company";
        $query = $this->db->query($sql);

        if ($asArray) {
            if ($query->num_rows() >= 1) {
                $array = [];
                foreach ($query->result() as $row) {
                    $array[] = $row->i_bagian;
                }

                return $array;
            }

            return [];
        } else {
            return $query;
        }
    }


    public function get_sql_data_transaction_grey($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT a.*, b.name AS company
            FROM (
                    WITH CTE AS (
                                SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
                                FROM tr_material a
                                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                                WHERE a.id_company = $this->id_company
                    )
                    SELECT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        e.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM tm_masuk_grey a
                    INNER JOIN tm_masuk_grey_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tm_stb_knitting e ON e.id = a.id_document_ref
                    INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        e.i_document AS i_referensi, e.i_document as i_sj_supplier, e.d_document as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, greatest(b.n_quantity_tolerance, b.n_quantity_susut, 0) as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        eg.e_type_makloon_name, /*m.i_document*/ '' AS i_document_om
                    FROM tm_makloon_masuk_grey a
                    INNER JOIN tm_makloon_masuk_grey_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tm_makloon_keluar_grey e ON e.id = b.id_document_ref
                    INNER JOIN tm_makloon_keluar_grey_item ee ON ee.id_document = e.id AND ee.id_material_in = b.id_material_in
                    INNER JOIN tr_type_makloon ef ON ef.id = e.id_type_makloon
                    INNER JOIN tr_type_makloon_base eg ON eg.id = ef.id_type_makloon_base
                    INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    INNER JOIN CTE x ON x.id_material = ee.id_material_in
                    /*LEFT JOIN tm_order_makloon_material m on m.id_document_ref = a.id and m.table_name = 'tm_makloon_keluar_grey'*/
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_stb_grey a
                    INNER JOIN tm_stb_grey_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.id = a.id_bagian_tujuan
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, '' as i_sj_supplier, NULL::date AS d_sj_supplier, a.e_remark,
                        e.e_supplier_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        p.i_material, p.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity_out AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, p.e_satuan_name,
                        cc.e_type_makloon_name, m.i_document AS i_document_om
                    FROM tm_makloon_keluar_grey a
                    INNER JOIN tm_makloon_keluar_grey_item b ON b.id_document = a.id
                    INNER JOIN tr_type_makloon c ON c.id = a.id_type_makloon
                    INNER JOIN tr_type_makloon_base cc ON cc.id = c.id_type_makloon_base
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_supplier e ON e.id = a.id_supplier
                    INNER JOIN CTE p ON p.id_material = b.id_material_out
                    LEFT JOIN tm_order_makloon_material m on m.id_document_ref = a.id and m.table_name = 'tm_makloon_keluar_grey'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
            ) a
            INNER JOIN public.company b ON b.id = $this->id_company
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%'
            )
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_warping($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT a.*, b.name AS company
            FROM (
                    WITH CTE AS (
                                SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
                                FROM tr_material a
                                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                                WHERE a.id_company = $this->id_company
                    )
                    /* masuk */
                    SELECT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        e.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM tm_masuk_warping a
                    INNER JOIN tm_masuk_warping_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tm_stb_gudang_benang e ON e.id = a.id_document_ref
                    INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    /** penyesuaian oli */
                    SELECT
                        'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        '' AS i_document, a.d_document AS d_document,
                        a.i_document AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity_tujuan AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM tm_stb_sparepart a
                    INNER JOIN tm_stb_sparepart_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_tujuan AND d.id_company = a.id_company
                    INNER JOIN tr_bagian f ON f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    INNER JOIN CTE x ON x.id_material = b.id_material_tujuan
                    WHERE a.id_company = $this->id_company
                        AND a.i_tujuan = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** penyesuaian oli */
                    /** end masuk */
                    UNION ALL
                    /** keluar */
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_stb_warping a
                    INNER JOIN tm_stb_warping_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.id = a.id_bagian_tujuan
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d.e_bagian_name AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_stb_warping_retur a
                    INNER JOIN tm_stb_warping_retur_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.id = a.id_bagian_tujuan
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, 'Konversi BS' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_konversi_bs_knitting a
                    INNER JOIN tm_konversi_bs_knitting_item b ON b.id_konversi_bs_knitting = a.id
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND c.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** end keluar */
            ) a
            INNER JOIN public.company b ON b.id = $this->id_company
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%'
            )
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_knitting_category_benang($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT a.*, b.name AS company
            FROM (
                    WITH CTE AS (
                                SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
                                FROM tr_material a
                                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                                WHERE a.id_company = $this->id_company
                    )
                    /* masuk */
                    SELECT
                       'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        COALESCE(e.i_document, e2.i_document) AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item,
                        COALESCE(b.n_quantity, b.v_netto) AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM tm_masuk_knitting a
                    INNER JOIN tm_masuk_knitting_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    LEFT JOIN tm_stb_gudang_benang e ON e.id = a.id_document_ref_gudang_benang
                    LEFT JOIN tm_stb_warping e2 ON e2.id = a.id_document_ref_warping
                    LEFT JOIN tr_bagian f ON f.i_bagian = COALESCE(e.i_bagian, e2.i_bagian)
                        AND f.id_company = COALESCE(e.id_company, e2.id_company)
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** end masuk */
                    UNION ALL
                    /** keluar */
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        ab.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_stb_knitting a
                    INNER JOIN tm_stb_knitting_item ab ON ab.id_document = a.id
                    INNER JOIN tm_stb_knitting_item_benang b ON b.id_document = a.id
                        AND b.id_item = ab.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.id = a.id_bagian_tujuan
                    INNER JOIN CTE x ON x.id_material = b.id_material_benang
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d.e_bagian_name AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_stb_knitting_retur a
                    INNER JOIN tm_stb_knitting_item_retur b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.id = a.id_bagian_tujuan
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        '' AS bagian_tujuan, 'Konversi BS' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_konversi_bs_knitting a
                    INNER JOIN tm_konversi_bs_knitting_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian AND c.id_company = a.id_company
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND c.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** end keluar */
            ) a
            INNER JOIN public.company b ON b.id = $this->id_company
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%'
            )
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_sql_data_transaction_knitting_category_grey($ibagian, $dfrom, $dto, $search, $paginate, $i_status)
    {
        $sql = <<<SQL
            SELECT a.*, b.name AS company
            FROM (
                    WITH CTE AS (
                                SELECT a.id AS id_material, a.i_material, a.e_material_name, b.e_satuan_name
                                FROM tr_material a
                                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                                WHERE a.id_company = $this->id_company
                    )
                    /* masuk */
                    SELECT
                       'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        COALESCE(e.i_document, e2.i_document) AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        concat(f.e_bagian_name, ' - ', f2.name) AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item,
                        COALESCE(b.n_quantity, b.v_netto) AS n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' as i_document_om
                    FROM tm_masuk_knitting a
                    INNER JOIN tm_masuk_knitting_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    LEFT JOIN tm_stb_gudang_benang e ON e.id = a.id_document_ref_gudang_benang
                    LEFT JOIN tm_stb_warping e2 ON e2.id = a.id_document_ref_warping
                    LEFT JOIN tr_bagian f ON f.i_bagian = COALESCE(e.i_bagian, e2.i_bagian)
                        AND f.id_company = COALESCE(e.id_company, e2.id_company)
                    INNER JOIN public.company f2 ON f2.id = f.id_company
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** end masuk */
                    UNION ALL
                    /** keluar */
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d.e_bagian_name AS bagian_tujuan, 'Bagus' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        ab.e_remark AS e_remark_item, ab.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_stb_knitting a
                    INNER JOIN tm_stb_knitting_item ab ON ab.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.id = a.id_bagian_tujuan
                    INNER JOIN CTE x ON x.id_material = ab.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT
                        'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, null as i_sj_supplier, null as d_sj_supplier, a.e_remark,
                        d.e_bagian_name AS bagian_tujuan, 'Retur' AS e_jenis_name,
                        x.i_material, x.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, 0 as n_quantity_tolerance_susut, 0 as n_quantity_roll, x.e_satuan_name,
                        '' AS e_type_makloon_name, '' AS i_document_om
                    FROM tm_stb_knitting_retur a
                    INNER JOIN tm_stb_knitting_item_retur b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian d ON d.id = a.id_bagian_tujuan
                    INNER JOIN CTE x ON x.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** end keluar */
            ) a
            INNER JOIN public.company b ON b.id = $this->id_company
            WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%'
            )
            ORDER BY a.d_document $paginate
        SQL;

        return $sql;
    }

    public function get_i_kategori_tekstil($id_company, $keyword = '')
    {
        $sql = <<<SQL
            SELECT * FROM tr_material WHERE i_kode_kelompok IN (
                SELECT i_kode_kelompok
                FROM tr_kelompok_barang WHERE id_company = $id_company AND f_status = 't'
                    AND i_kode_group_barang = 'GRB0008'
                    AND e_nama_kelompok ILIKE '%$keyword%'
            )
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $list_kategori = [];
            foreach ($query->result() as $row) {
                $list_kategori[] = $row->i_kode_kelompok;
            }
            return $list_kategori;
        }
    }
}
/* End of file Mmaster.php */
