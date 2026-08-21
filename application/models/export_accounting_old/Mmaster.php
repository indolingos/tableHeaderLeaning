<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function data($search, $offset, $limit, $date_from, $date_to, $laporan, $type, $i_status = '6', $no_limit = true, $i_bagian = null, $i_periode = null, $i_type_group = null)
    {
        $date_from      = formatYmd($date_from);
        $date_to        = formatYmd($date_to);

        $like = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        if ($laporan == 'exp_mutasi_internal_makloon') {
            $filter = ($type == 'internal') ? "AND a.id_type_makloon IS NULL" : "AND a.id_type_makloon IS NOT NULL";
            if (strlen($search) > 0) {
                $like = "AND (
                    c.i_material ILIKE '%$search%' OR 
                    f.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%' OR 
                    f.e_material_name ILIKE '%$search%' OR
                    a.i_document ILIKE '%$search%' OR
                    h.i_document ILIKE '%$search%' OR
                    i.e_bagian_name ILIKE '%$search%' OR
                    r.e_bagian_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT a.i_document AS i_document_masuk, a.d_document AS d_document_masuk, i.e_bagian_name AS e_bagian_pengirim, COALESCE (m.e_type_makloon_name,a.e_remark) AS e_jenis_makloon, 
                    COALESCE (s.e_supplier_name, 'INTERNAL') AS e_supplier_name,
                    c.i_material AS i_material_masuk, d.e_satuan_name AS e_satuan_masuk, c.e_material_name AS e_material_masuk, COALESCE (ab.n_quantity_keluar,0) AS n_quantity_masuk,
                    h.i_document AS i_document_keluar, h.d_document AS d_document_keluar, r.e_bagian_name AS e_bagian_penerima, f.i_material AS i_material_keluar, g.e_satuan_name AS e_satuan_keluar, f.e_material_name AS e_material_keluar, COALESCE (e.n_quantity,0) AS n_quantity_keluar
                FROM tm_keluar_makloon a
                LEFT JOIN tm_sj_makloon_keluar_masuk_item b ON (b.id_document = a.id)
                LEFT JOIN tm_sj_makloon_keluar_item ab ON (ab.id_document = b.id_document AND b.id_keluar = ab.id_keluar AND ab.id_material_keluar = b.id_material_keluar)
                LEFT JOIN tr_material c ON (c.id = b.id_material_keluar)
                LEFT JOIN tr_satuan d ON (d.i_satuan_code = c.i_satuan_code AND c.id_company = d.id_company)
                LEFT JOIN tm_masuk_makloon_item e ON (e.id_document_reff_item = b.id)
                LEFT JOIN tm_masuk_makloon h ON (h.id = e.id_document)
                LEFT JOIN tr_material f ON (f.id = e.id_material)
                LEFT JOIN tr_satuan g ON (g.i_satuan_code = f.i_satuan_code AND f.id_company = g.id_company)
                LEFT JOIN tr_bagian i ON (i.i_bagian = a.i_bagian AND a.id_company = i.id_company)
                LEFT JOIN tr_type_makloon m ON (m.id = a.id_type_makloon)
                LEFT JOIN tr_supplier s ON (s.id = a.id_supplier)
                LEFT JOIN tr_bagian r ON (r.i_bagian = a.i_bagian_receive AND a.id_company = r.id_company)
                WHERE a.id_company = $this->id_company AND a.i_status::int IN ($i_status) $filter
                AND a.d_document BETWEEN '$date_from' AND '$date_to' AND (COALESCE (ab.n_quantity_keluar,0) > 0 OR COALESCE (e.n_quantity,0) > 0) $like
                ORDER BY 2,1,b.id 
                $paginate;
            "
            );
        } else if ($laporan == 'exp_mutasi_hpp') {
            $default_periode = date('Ym');
            if (@$i_periode != null) {
                $default_periode = $i_periode;
            }

            $default_d_from = date('Y-m-01');
            if (@$date_from != null) {
                $default_d_from = $date_from;
            }

            $default_d_to = date('Y-m-d');
            if (@$date_to != null) {
                $default_d_to = $date_to;
            }

            $default_i_type_group = '';
            if (@$i_type_group != null) {
                $default_i_type_group = $i_type_group;
            }
            /** contoh format periode : '2026-01' */
            $sqlhpp_v3 = new Sqlhpp_v3($this->id_company, $default_i_type_group, $default_periode = null, $default_d_from, $default_d_to);

            /** data view */
            $sql_view = $sqlhpp_v3->sql_view();
            $sql = <<<SQL
                WITH CTE AS ($sql_view)
                SELECT * FROM CTE
                WHERE row_to_json(cte)::text ILIKE '%$search%'
                $paginate
            SQL;

            return $this->db->query($sql);
        } // end if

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

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_list_bagian($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_bagian, e_bagian_name FROM tr_bagian WHERE f_status = 't' AND id_company = $id_company AND i_type IN ('01','02','03')";
        return $this->db->query($sql);
    }

    public function get_bagian($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, e_type_name
            FROM tr_bagian a
            LEFT JOIN tr_type b ON b.i_type = a.i_type
            WHERE id_company = '$this->id_company' AND a.f_status = TRUE
            AND (
                a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%'
            )
            AND i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                    AND username = '$this->username'
                    AND id_company = $this->id_company
            ) ORDER BY 2;"
        );
    }

    public function get_list_type_group($q = '')
    {
        $sql = <<<SQL
            SELECT DISTINCT a.i_group, string_agg(DISTINCT e_type_name, ', ') AS e_type_name, e_group_name
            FROM tr_type a
            INNER JOIN tr_bagian b ON b.i_type = a.i_type AND b.f_status = 't'
            WHERE a.e_kode_lokasi IS NOT NULL AND b.f_stok_gudang 
            AND (e_group_name ILIKE '%$q%' OR e_type_name ILIKE '%$q%')
            GROUP BY 1, 3
            ORDER BY 3 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_text_type_group_name($i_type_group)
    {
        $sql = <<<SQL
            SELECT * FROM tr_type WHERE i_group = '$i_type_group' LIMIT 1;
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return $query->row()->e_group_name;
        }
        return;
    }

    public function get_kartu_stock($i_type, $d_from, $d_to, $id_product_material_panel, $v_price, $n_discount = 0)
    {
        $sqlhpp_v3 = new Sqlhpp_v3();
        $sqlhpp_v3->id_company = $this->id_company;
        $sqlhpp_v3->i_type_group = $i_type;
        // $sqlhpp_v3->i_periode = date('Ym', strtotime($d_from));
        $sqlhpp_v3->d_from = $d_from;
        $sqlhpp_v3->d_to = $d_to;

        $sql = "";
        switch ($i_type) {
            case $this->I_TYPE_CUTTING: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price);
                    break;
                }

            case $this->I_TYPE_PENGADAAN:
            case $this->I_TYPE_UNIT_JAHIT:
            case $this->I_TYPE_FINISHING: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }
            case $this->I_TYPE_GUDANG_JADI: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            default:
                break;
        }

        return $this->db->query($sql);
    }

    public function hitung_hpp($i_type_group, $periode = null, $dfrom, $d_to)
    {
        // $default_periode = date('Ym');
        // if (@$periode != null) {
        //     $default_periode = $periode;            
        // }
        $default_d_from = date('Y-m-01');
        if (@$dfrom != null) {
            $default_d_from = formatYmd($dfrom);
        }

        $default_d_to = date('Y-m-d');
        if (@$d_to != null) {
            $default_d_to = formatYmd($d_to);
        }

        $default_i_type_group = '';
        if (@$i_type_group != null) {
            $default_i_type_group = $i_type_group;
        }

        /** jika d_from & d_to melewati 1 bulan makan iterasi setiap bulan */
        $this->iterateByMonth($default_d_from, $default_d_to, function ($result_d_from, $result_d_to) use ($default_i_type_group) {

            $sqlhpp_v3 = new Sqlhpp_v3($this->id_company, $default_i_type_group, null, $result_d_from, $result_d_to);
            $sql_mutasi = $sqlhpp_v3->sql_mutasi();
            /** refresh data mutasi */
            if ($sql_mutasi == '') {
                return false;
            }

            $this->db->query($sql_mutasi);
        });

        return true;
    }

    function iterateByMonth(string $d_from, string $d_to, callable $callback)
    {
        $start = new DateTime($d_from);
        $end   = new DateTime($d_to);

        // normalize end to include the last day
        $end->setTime(23, 59, 59);

        while ($start <= $end) {
            $monthStart = clone $start;
            $monthEnd   = (clone $start)->modify('last day of this month');

            if ($monthEnd > $end) {
                $monthEnd = clone $end;
            }

            // execute callback for this month range
            $callback(
                $monthStart->format('Y-m-d'),
                $monthEnd->format('Y-m-d')
            );

            // move to first day of next month
            $start = $monthEnd->modify('+1 day')->setTime(0, 0, 0);
        }
    }

    public function get_type_group_name($i_group)
    {
        $sql = <<<SQL
            SELECT e_group_name FROM tr_type WHERE i_group='$i_group' LIMIT 1
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return $query->row()->e_group_name;
        }
        return '';
    }
}
/* End of file Mmaster.php */


class Sqlhpp_v3 extends Mmaster
{

    public $id_company = null;
    public $i_type_group = null;

    /** default parameter */
    public $i_periode = null;
    public $d_from = null;
    public $d_to = null;

    public $tm_mutasi_saldo_awal_material = 'tm_mutasi_saldo_awal_hpp_material';
    public $tm_mutasi_saldo_awal_panel = 'tm_mutasi_saldo_awal_hpp_panel';
    public $tm_mutasi_saldo_awal_product = 'tm_mutasi_saldo_awal_hpp_product';
    public $tm_mutasi_saldo_awal_aksesoris = 'tm_mutasi_saldo_awal_hpp_aksesoris';


    public function __construct($id_company = null, $i_type_group = null, $i_periode = null, $d_from = null, $d_to = null)
    {
        if ($id_company != null) {
            $this->id_company = $id_company;
        }

        if ($i_type_group != null) {
            $this->i_type_group = $i_type_group;
        }

        if ($d_from != null) {
            $this->d_from = $d_from;
        }

        if ($d_to != null) {
            $this->d_to = $d_to;
        }

        if ($i_periode != null) {
            if (strpos($i_periode, '-') !== false) {
                $i_periode = str_replace('-', '', $i_periode);
            }
            $this->i_periode = $i_periode;
        }

        // $this->init();
    }

    public function init()
    {
        if (
            $this->id_company == null
            || $this->i_type_group == null
            /* || $this->i_periode == null */
            || $this->d_from == null
            || $this->d_to == null
        ) {
            var_dump('Error Parameter');
            die();
        }

        /** init periode */
        $this->i_periode = date('Ym', strtotime($this->d_from));
    }

    public function sql_mutasi()
    {
        $this->init();

        $sql = '';

        switch ($this->i_type_group) {
            case $this->I_TYPE_CUTTING: {
                    $sql = $this->sql_mutasi_cutting();
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    $sql = $this->sql_mutasi_pengesetan();
                    break;
                }

            case $this->I_TYPE_PENGADAAN: {
                    /** eksekusi akesoris */
                    $__sql = $this->sql_mutasi_pengadaan_material();
                    $this->db->query($__sql);

                    $sql = $this->sql_mutasi_pengadaan();
                    break;
                }

            case $this->I_TYPE_UNIT_JAHIT: {
                    $sql = $this->sql_mutasi_unit_jahit();
                    break;
                }

            case $this->I_TYPE_FINISHING: {
                    $__sql = $this->sql_mutasi_finishing_material();
                    $this->db->query($__sql);

                    $sql = $this->sql_mutasi_finishing();
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    $sql = $this->sql_mutasi_unit_packing();
                    break;
                }

            case $this->I_TYPE_GUDANG_JADI: {
                    $sql = $this->sql_mutasi_gudang_jadi();
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $sql = $this->sql_mutasi_gudang_bahan_baku_pembantu();
                    break;
                }

            default:
                break;
        }

        return $sql;
    }

    public function sql_view()
    {
        $sql = '';

        switch ($this->i_type_group) {
            case $this->I_TYPE_CUTTING: {
                    $sql = $this->sql_view_cutting();
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    $sql = $this->sql_view_pengesetan();
                    break;
                }

            case $this->I_TYPE_PENGADAAN: {
                    $sql = $this->sql_view_pengadaan();
                    break;
                }

            case $this->I_TYPE_UNIT_JAHIT: {
                    $sql = $this->sql_view_unit_jahit();
                    break;
                }

            case $this->I_TYPE_FINISHING: {
                    $sql = $this->sql_view_finishing();
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    $sql = $this->sql_view_unit_packing();
                    break;
                }

            case $this->I_TYPE_GUDANG_JADI: {
                    $sql = $this->sql_view_gudang_jadi();
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $sql = $this->sql_view_gudang_bahan_baku_pembantu();
                }

            default:
                break;
        }

        return $sql;
    }

    public function sql_view_detail($id_material_panel_product, $v_price, $n_discount = 0)
    {
        $sql = '';

        switch ($this->i_type_group) {
            case $this->I_TYPE_CUTTING: {
                    $sql = $this->sql_view_detail_cutting($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    $sql = $this->sql_view_detail_pengesetan($id_material_panel_product, $v_price);
                    break;
                }

            case $this->I_TYPE_PENGADAAN: {
                    $sql = $this->sql_view_detail_pengadaan($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_UNIT_JAHIT: {
                    $sql = $this->sql_view_detail_unit_jahit($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_FINISHING: {
                    $sql = $this->sql_view_detail_finishing($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    $sql = $this->sql_view_detail_unit_packing($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_GUDANG_JADI: {
                    $sql = $this->sql_view_detail_gudang_jadi($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $sql = $this->sql_view_detail_gudang_bahan_baku_pembantu($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            default:
                break;
        }

        return $sql;
    }

    private function sql_mutasi_cutting()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                SELECT id_company, 0 AS id_document, '$this->tm_mutasi_saldo_awal_material' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_material AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM $this->tm_mutasi_saldo_awal_material 
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                SELECT a.id_company_referensi AS id_company, a.id AS id_document, 
                'tm_masuk_material_cutting_new' AS e_table_name, 'Masuk Dari Gudang Pabrikan' AS e_transaksi_name, 
                false AS f_out, (a.d_document::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, 
                b.id_material AS id_product_master, sum(b.n_qty) AS n_qty, v_price, n_discount as n_disc
                FROM tm_masuk_material_cutting_new a
                INNER JOIN tm_mutasi_hpp_material b ON (a.id_document_referensi = b.id_document and b.e_table_name = 'tm_stb_material_cutting_new')
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company_referensi = $this->id_company  
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7, 9, 10
                UNION ALL
                SELECT id_company, id_document, 'tm_stb_cutting_new' AS e_table_name, 'STB/SJ ke Pengesetan Pabrikan' AS e_transaksi_name, 
                    true AS f_out, a.d_entry, a.id_material AS id_product_master, sum(n_quantity_realisasi) AS n_qty, null AS v_price, null AS n_disc 
                FROM (
                    SELECT DISTINCT ON (d.id) id_company_tujuan AS id_company, a.d_document, a.id AS id_document, 
                    (d_document::date + coalesce(d_update,d_entry)::time) AS d_entry, d.id_material, d.n_quantity_realisasi
                    FROM tm_stb_cutting_new a
                    INNER JOIN tm_stb_cutting_item_new b ON (a.id = b.id_document)
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tm_realisasi_cutting_item d ON (b.id_realisasi_item = d.id)
                    WHERE a.id_company_tujuan = $this->id_company 
                        /* AND to_char(a.d_document, 'yyyymm') = '$this->i_periode' */
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND  a.i_status = '6'
                ) AS a
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL 
                SELECT id_company_tujuan AS id_company, a.id AS id_document, 'tm_cutting_retur' AS e_table_name, 'Retur ke Gudang Pabrikan' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(d_update,d_entry)::time) AS d_entry, b.id_material, sum(n_quantity_retur) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_cutting_retur a
                INNER JOIN tm_cutting_retur_item b ON (a.id = b.id_document)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company_tujuan = $this->id_company 
                    /* AND to_char(a.d_document, 'yyyymm') = '$this->i_periode' */
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
            )
            ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false
            )
            , stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                FROM mutasi 
                WHERE f_out = true
            )
            , allocation AS (
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
            )
            , delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_material
                WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            )
            , insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_material(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty)
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty 
                FROM stock_in
                UNION ALL
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated 
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            )
            , delete_next_saldo AS (
                DELETE FROM $this->tm_mutasi_saldo_awal_material WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            )
            , insert_next_saldo AS (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_material( id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal)
                SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                FROM (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x , 
                lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                WHERE sahir > 0
                returning 4
            )
            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 asc
        SQL;

        return $sql;
    }

    private function sql_view_cutting()
    {
        $sql = <<<SQL
            SELECT a.id_material, b.i_material, b.e_material_name, c.e_satuan_name, v_price, n_discount, sawal, masuk, stb, k_retur, 
                sawal + masuk - (stb + k_retur) AS sahir 
            FROM (
                    SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = '$this->tm_mutasi_saldo_awal_material'),0) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material_cutting_new'),0) AS masuk,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_cutting_new'),0) AS stb,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_cutting_retur'),0) AS k_retur
                    FROM produksi.tm_mutasi_hpp_material
                    WHERE id_company = $this->id_company 
                        AND i_type = '$this->i_type_group' 
                        /* AND i_periode = '$this->i_periode' */
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_material, v_price, n_discount
            ) AS a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            ORDER BY b.i_material , a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                SELECT a.id_material, v_price, n_discount, sawal, masuk, stb, k_retur
                FROM (
                        SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material_cutting_new'),0) AS masuk,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_cutting_new'),0) AS stb,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_cutting_retur'),0) AS k_retur
                        FROM produksi.tm_mutasi_hpp_material
                        WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_material, v_price, n_discount
                        ORDER BY d_entry ASC
                ) AS a
                UNION ALL
                SELECT a.id_material, v_price, n_discount, sawal + masuk - (stb + k_retur) AS sawal,
                0 AS masuk, 0 AS stb, 0 AS k_retur
                FROM (
                        SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material'),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material_cutting_new'),0) AS masuk,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_cutting_new'),0) AS stb,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_cutting_retur'),0) AS k_retur
                        FROM produksi.tm_mutasi_hpp_material
                        WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                        GROUP by id_material, v_price, n_discount
                        ORDER BY d_entry ASC
                ) AS a
            ) SELECT a.id_material, b.i_material, b.e_material_name, c.e_satuan_name, v_price, n_discount,
            sum(sawal) as sawal, sum(masuk) as masuk, sum(stb) as stb, sum(k_retur) as k_retur,
            sum(sawal) + sum(masuk) - (sum(stb) + sum(k_retur)) AS sahir  
            FROM cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            GROUP BY 1,2,3,4,5,6
            ORDER BY b.i_material ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_cutting($id_material, $v_price, $n_discount = 0)
    {
        $sql = <<<SQL
            SELECT a.id_material, a.id_document, a.e_table_name, b.i_material, b.e_material_name, c.e_satuan_name, a.v_price, a.n_discount,
                a.e_transaksi_name, 
                coalesce(d.i_document, e.i_document, f.i_document) as i_document,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN a.f_out = false THEN 'Saldo Masuk'
                    WHEN a.f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label, a.d_entry, a.n_qty,
                COALESCE(g.e_folder, '') AS e_folder
            FROM produksi.tm_mutasi_hpp_material a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_stb_cutting_new d ON a.e_table_name = 'tm_stb_cutting_new' AND d.id = a.id_document
            LEFT JOIN tm_masuk_material_cutting_new e ON a.e_table_name = 'tm_masuk_material_cutting_new' AND e.id = a.id_document
            LEFT JOIN tm_cutting_retur f ON a.e_table_name = 'tm_cutting_retur' AND f.id = a.id_document
            LEFT JOIN (
                    SELECT DISTINCT ON (e_database) e_database, e_folder
                    FROM tm_menu
                    WHERE f_status = 't' 
                        AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                        ORDER BY 1, 2 ASC
            )
            g ON g.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company 
                AND a.i_type = '$this->i_type_group' 
                /* AND a.i_periode = '$this->i_periode' */
                AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            AND a.id_material = $id_material AND a.v_price = $v_price AND a.n_discount = $n_discount
            ORDER BY a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    select id_material, v_price, n_discount, 'tm_mutasi_saldo_awal_hpp_material' as e_table_name, 0 as id_document,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    from tm_mutasi_hpp_material
                    where id_company = $this->id_company and i_type = '$this->i_type_group'
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND id_material = $id_material AND v_price = $v_price AND n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_material, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_material, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_material
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_material = $id_material AND v_price = $v_price AND n_discount = $n_discount
            ) select  a.id_material, a.id_document, a.e_table_name, b.i_material, b.e_material_name, c.e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document) as i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(g.e_folder, '') AS e_folder
            from cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_stb_cutting_new d ON a.e_table_name = 'tm_stb_cutting_new' AND d.id = a.id_document
            LEFT JOIN tm_masuk_material_cutting_new e ON a.e_table_name = 'tm_masuk_material_cutting_new' AND e.id = a.id_document
            LEFT JOIN tm_cutting_retur f ON a.e_table_name = 'tm_cutting_retur' AND f.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't'
                AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC
            ) g ON g.e_database = a.e_table_name
            order by d_entry asc
        SQL;

        return $sql_new;
    }


    private function sql_mutasi_pengesetan()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                SELECT id_company, 0 AS id_document, '$this->tm_mutasi_saldo_awal_panel' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_panel_item AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM $this->tm_mutasi_saldo_awal_panel 
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                SELECT x.id_company, x.id as id_document,  'tm_masuk_qcset_new' AS e_table_name, 'Masuk Dari Cutting Pabrikan' AS e_transaksi_name, 
                false AS f_out, x.d_entry, b.id_panel_item AS id_product_master, a.n_quantity,
                (d.v_price * d.n_qty) / SUM(b.n_quantity) OVER (PARTITION BY b.id_document, b.id_realisasi_item) AS v_price,
                d.n_discount as n_disc
                FROM tm_masuk_qcset_new2 x
                INNER join tm_masuk_qcset_item_new2 a on (x.id = a.id_document)
                INNER JOIN tm_stb_cutting_item_new b ON (a.id_stb_cutting_item = b.id)
                INNER join tm_realisasi_cutting_item c on (b.id_realisasi_item = c.id)
                inner join tm_mutasi_hpp_material d on (b.id_document = d.id_document and c.id_material = d.id_material and i_type = '07' and e_table_name = 'tm_stb_cutting_new') 
                WHERE x.id_company = $this->id_company AND x.d_document BETWEEN '$dfrom' AND '$dto' AND  x.i_status = '6'
                /* COMMENT: alur transaksi searah dulu
                *
                UNION ALL 
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_masuk_retur_pengadaan' AS e_table_name, 'Masuk Dari Retur Pengadaan Pabrikan' AS e_transaksi_name, 
                    false AS f_out, (d_document::date + coalesce(d_update,d_entry)::time) AS d_entry, b.id_panel_item, sum(n_qty_retur) AS n_qty, 0 AS v_price, 0 AS n_disc
                FROM tm_masuk_retur_pengadaan a
                INNER JOIN tm_masuk_retur_pengadaan_item b ON (a.id = b.id_retur_masuk)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                /*LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_panel_item) id_panel_item, x.v_price 
                    FROM tr_panel_price_hpp x
                    WHERE x.id_panel_item = b.id_panel_item AND a.d_document >= x.d_berlaku AND x.i_status = '6' AND x.i_type = '$this->i_type_group'
                    ORDER BY id_panel_item, d_berlaku DESC
                ) AS bx ON true */
                WHERE a.id_company = $this->id_company
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL 
                /*SELECT a.id_company AS id_company, a.id AS id_document, 'tm_masuk_makloonqcset' AS e_table_name, 'Masuk Dari Makloon Pengesetan Pabrikan' AS e_transaksi_name, 
                    false AS f_out, (d_document::date + coalesce(d_update,d_entry)::time) AS d_entry, b.id_panel_item, sum(n_quantity) AS n_qty, coalesce(bx.v_price, -1) AS v_price, 0 AS n_disc
                FROM tm_masuk_makloonqcset a
                INNER JOIN tm_masuk_makloonqcset_item b ON (a.id = b.id_document)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_panel_item) id_panel_item, x.v_price 
                    FROM tr_panel_price_hpp x
                    WHERE x.id_panel_item = b.id_panel_item AND a.d_document >= x.d_berlaku AND x.i_status = '6' AND x.i_type = '$this->i_type_group'
                    ORDER BY id_panel_item, d_berlaku DESC
                ) AS bx ON true 
                WHERE a.id_company = $this->id_company
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,bx.v_price
                UNION ALL */
                */
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_qcset' AS e_table_name, 'Keluar ke Pengadaan Pabrikan' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_qcset::date + coalesce(d_update,d_entry)::time) AS d_entry, b.id_panel_item, sum(n_quantity_akhir) AS n_qty, 0 AS v_price, 0 AS n_disc
                FROM tm_keluar_qcset a
                INNER JOIN tm_keluar_qcset_item b ON (a.id = b.id_keluar_qcset)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                /* AND to_char(a.d_keluar_qcset, 'yyyymm') = '$this->i_periode' */ 
                AND a.d_keluar_qcset BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6' 
                AND a.id_jenis_barang_keluar = 1
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL 
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_qcset' AS e_table_name, 'Keluar Retur ke Pengadaan Pabrikan' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_qcset::date + coalesce(d_update,d_entry)::time) AS d_entry, b.id_panel_item, sum(n_quantity_akhir) AS n_qty, 0 AS v_price, 0 AS n_disc
                FROM tm_keluar_qcset a
                INNER JOIN tm_keluar_qcset_item b ON (a.id = b.id_keluar_qcset)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                /* AND to_char(a.d_keluar_qcset, 'yyyymm') = '$this->i_periode' */ 
                AND a.d_keluar_qcset BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6' 
                AND a.id_jenis_barang_keluar = 2
                GROUP BY 1,2,3,4,5,6,7
                /* COMMENT: alur transaksi searah dulu
                *
                /*UNION ALL 
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_makloon_qcset_new' AS e_table_name, 'Keluar Retur ke Pengadaan Pabrikan' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(d_update,d_entry)::time) AS d_entry, b.id_panel_item, sum(n_quantity) AS n_qty, 0 AS v_price, 0 AS n_disc
                FROM tm_keluar_makloon_qcset_new a
                INNER JOIN tm_keluar_makloon_qcset_item_new b ON (a.id = b.id_document)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7*/
                */
            )
            ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_panel' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_panel' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_panel' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false
            )
            , stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                FROM mutasi 
                WHERE f_out = true
            )
            , allocation AS (
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
            )
            , delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_panel
                WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            )
            , insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_panel(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_panel_item, v_price, n_discount, n_qty)
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty 
                FROM stock_in
                UNION ALL
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated 
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            )
            , delete_next_saldo AS (
                DELETE FROM $this->tm_mutasi_saldo_awal_panel WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            )
            , insert_next_saldo AS (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_panel( id_company, i_type, i_periode, id_panel_item, d_entry, v_price, n_discount, n_saldo_awal)
                SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                FROM (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x , 
                lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                WHERE sahir > 0
                returning 4
            )
            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 asc
        SQL;

        return $sql;
    }

    private function sql_view_pengesetan()
    {
        $sql = <<<SQL
            select a.id_panel_item, b.bagian, b.i_panel, null as e_satuan_name, v_price, n_discount, sawal, masuk1, masuk2, masuk3, masuk4, keluar1, keluar2, 
            sawal + (masuk1 + masuk2 + masuk3 + masuk4) - (keluar1 + keluar2) as sahir from (
                select id_panel_item, v_price, n_discount, min(d_entry) as d_entry,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_mutasi_saldo_awal_hpp_panel'),0) as sawal,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new'),0) as masuk1,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new2'),0) as masuk2,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_retur_pengadaan'),0) as masuk3,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_makloonqcset'),0) as masuk4,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_qcset'),0) as keluar1,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_makloon_qcset_new'),0) as keluar2
                FROM produksi.tm_mutasi_hpp_panel
                WHERE id_company = $this->id_company
                AND i_type = '$this->i_type_group'
                /* AND i_periode = '$this->i_periode' */
                AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                GROUP by id_panel_item, v_price, n_discount
            ) as a
            inner join tm_panel_item b on (a.id_panel_item = b.id)
            order by b.i_panel , a.d_entry asc
        SQL;

        $sql_new = <<<SQL
            with cte as (
                select a.id_panel_item, v_price, n_discount, sawal,
                masuk1, masuk2, masuk3, masuk4, keluar1, keluar2, d_entry from (
                    select id_panel_item, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) as sawal,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new2'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_retur_pengadaan'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_makloonqcset'),0) as masuk4,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_qcset'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_makloon_qcset_new'),0) as keluar2
                    FROM produksi.tm_mutasi_hpp_panel
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_panel_item, v_price, n_discount
                ) as a
                UNION ALL
                SELECT a.id_panel_item, v_price, n_discount, sawal + (masuk1 + masuk2 + masuk3 + masuk4) - (keluar1 + keluar2) AS sawal,
                0 AS masuk1, 0 AS masuk2,0 AS  masuk3, 0 AS masuk4, 0 AS keluar1, 0 AS keluar2, d_entry
                FROM (
                    SELECT id_panel_item, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_mutasi_saldo_awal_hpp_panel'),0) as sawal,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new2'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_retur_pengadaan'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_makloonqcset'),0) as masuk4,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_qcset'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_makloon_qcset_new'),0) as keluar2
                    FROM produksi.tm_mutasi_hpp_panel
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group' 
                    AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                    GROUP by id_panel_item, v_price, n_discount
                    ORDER BY d_entry ASC
                ) AS a
            ) select a.id_panel_item, b.bagian, b.i_panel, null as e_satuan_name, v_price, n_discount,
            sum(sawal) as sawal,
            sum(masuk1) as masuk1, sum(masuk2) as masuk2, sum(masuk3) as masuk3,
            sum(masuk4) as masuk4, sum(keluar1) as keluar1, sum(keluar2) as keluar2,
            sum(sawal) + (sum(masuk1) + sum(masuk2) + sum(masuk3) + sum(masuk4)) - (sum(keluar1) + sum(keluar2)) as sahir
            from cte a
            inner join tm_panel_item b on (a.id_panel_item = b.id)
            group by 1,2,3,4,5,6,a.d_entry
            order by b.i_panel , a.d_entry asc
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_pengesetan($id_material, $v_price)
    {
        $sql = <<<SQL
            select a.id_panel_item, a.id_document, a.e_table_name, b.bagian, b.i_panel, null as e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document) as i_document,
            case 
                when id_document = 0 then 'Stok Awal Bulan'
                when a.f_out = false then 'Saldo Masuk'
                when a.f_out = true then 'Saldo Keluar'
                else 'Unknown'
            end as e_label, a.d_entry, a.n_qty,
            COALESCE(m.e_folder, '') AS e_folder
            FROM produksi.tm_mutasi_hpp_panel a
            inner join tm_panel_item b on (a.id_panel_item = b.id)
            LEFT JOIN tm_masuk_qcset_new d ON a.e_table_name = 'tm_masuk_qcset_new' AND d.id = a.id_document
            LEFT JOIN tm_masuk_qcset_new2 e ON a.e_table_name = 'tm_masuk_qcset_new2' AND e.id = a.id_document
            LEFT JOIN tm_masuk_retur_pengadaan f ON a.e_table_name = 'tm_masuk_retur_pengadaan' AND f.id = a.id_document
            LEFT JOIN tm_masuk_makloonqcset g ON a.e_table_name = 'tm_masuk_makloonqcset' AND g.id = a.id_document
            LEFT JOIN tm_keluar_qcset h ON a.e_table_name = 'tm_keluar_qcset' AND h.id = a.id_document
            LEFT JOIN tm_keluar_makloon_qcset_new i ON a.e_table_name = 'tm_keluar_makloon_qcset_new' AND i.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) m ON m.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company 
            AND a.i_type = '$this->i_type_group'
            AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            and a.id_panel_item = $id_material and a.v_price = $v_price and a.n_discount = 0
            order by a.d_entry asc
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    select a.id_panel_item, 'tm_mutasi_saldo_awal_hpp_panel' as e_table_name, a.v_price, a.n_discount, 0 as id_document,
                    coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_panel a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group'
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    and a.id_panel_item = $id_material and a.v_price = $v_price and a.n_discount = 0
                    group by 1,2,3,4
                ) select id_panel_item, v_price, n_discount,id_document, e_table_name,
                'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_panel_item, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_panel
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_panel_item = $id_material AND v_price = $v_price AND n_discount = 0
            ) select a.id_panel_item, a.id_document, a.e_table_name, b.bagian, b.i_panel, null as e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document) as i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(m.e_folder, '') AS e_folder
            from cte a
            inner join tm_panel_item b on (a.id_panel_item = b.id)
            LEFT JOIN tm_masuk_qcset_new d ON a.e_table_name = 'tm_masuk_qcset_new' AND d.id = a.id_document
            LEFT JOIN tm_masuk_qcset_new2 e ON a.e_table_name = 'tm_masuk_qcset_new2' AND e.id = a.id_document
            LEFT JOIN tm_masuk_retur_pengadaan f ON a.e_table_name = 'tm_masuk_retur_pengadaan' AND f.id = a.id_document
            LEFT JOIN tm_masuk_makloonqcset g ON a.e_table_name = 'tm_masuk_makloonqcset' AND g.id = a.id_document
            LEFT JOIN tm_keluar_qcset h ON a.e_table_name = 'tm_keluar_qcset' AND h.id = a.id_document
            LEFT JOIN tm_keluar_makloon_qcset_new i ON a.e_table_name = 'tm_keluar_makloon_qcset_new' AND i.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) m ON m.e_database = a.e_table_name
            order by d_entry asc
        SQL;

        return $sql_new;
    }

    private function sql_mutasi_pengadaan()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (     
                /* saldo awal */           
                SELECT id_company, 0 AS id_document, '$this->tm_mutasi_saldo_awal_product' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_product AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM $this->tm_mutasi_saldo_awal_product                 
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                /** transaksi masuk */
                select id_company, id_document, 'tm_masuk_pengadaan' AS e_table_name, 'Masuk Dari Pengesetan' AS e_transaksi_name, 
                false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(v_price, -1) AS v_price, 0 AS n_disc
                from
                (
                    select
                        a.id_company, a.d_document, a.id as id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry,
                        d.id_product_base, 
                        coalesce(b.n_quantity_product_wip,0) as n_qty,
                        coalesce(sum(
                            (greatest(c.v_price,0) * (1 - coalesce(c.n_discount,0)/100)) * c.n_qty
                        ),0) / nullif(coalesce(b.n_quantity_product_wip,0),0) as v_price
                    from tm_masuk_pengadaan a
                    inner join tm_keluar_qcset_item b on a.id_reff = b.id_keluar_qcset and a.id_company = b.id_company
                    LEFT join tm_mutasi_hpp_panel c on (b.id_panel_item = c.id_panel_item and c.id_document = b.id_keluar_qcset and c.e_table_name = 'tm_keluar_qcset')
                    inner join tr_product_wip d on b.id_product_wip = d.id
                    inner join tr_bagian e on (a.i_bagian = e.i_bagian and a.id_company = e.id_company)
                    WHERE a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    group by 1,2,3,4,5,6
                ) as a
                /*SELECT id_company, id_document, 'tm_masuk_pengadaan' AS e_table_name, 'Masuk Dari Pengesetan' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, /*coalesce(b.v_price, -1)*/ 0 AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, sum(b.n_quantity_wip) AS n_qty
                    FROM tm_masuk_pengadaan a
                    INNER JOIN tm_masuk_pengadaan_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5
                ) AS a
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product) id_product, x.v_price 
                    FROM tr_product_price_hpp x
                    WHERE x.id_product = a.id_product_base AND a.d_document >= x.d_transaction AND x.i_status = '6' AND x.i_type = '$this->i_type_group'
                    ORDER BY id_product, d_berlaku DESC
                ) AS b ON true*/
                /* COMMENT: alur transaksi searah dulu
                *
                UNION ALL
                SELECT id_company, id_document, 'tm_retur_masuk_pengadaan' AS e_table_name, 'Terima Retur BB Dari Unit Jahit' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, /*coalesce(b.v_price, -1)*/ 0 AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, sum(b.n_quantity_wip) AS n_qty
                    FROM tm_retur_masuk_pengadaan a
                    INNER JOIN tm_retur_masuk_pengadaan_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    WHERE a.id_company = $this->id_company                    
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5
                ) AS a
                */
                /*LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product) id_product, x.v_price 
                    FROM tr_product_price_hpp x
                    WHERE x.id_product = a.id_product_base AND a.d_document >= x.d_berlaku AND x.i_status = '6' AND x.i_type = '$this->i_type_group'
                    ORDER BY id_product, d_berlaku DESC
                ) AS b ON true */
                /** sementara untuk material di skip dulu */
                /*
                UNION ALL
                SELECT id_company, id_document, 'tm_masuk_material' AS e_table_name, 'Penerimaan Dari Gudang ACC Jahit' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(b.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bc.id_product_base, sum(ba.n_quantity) AS n_qty
                    FROM tm_masuk_material a
                    INNER JOIN tm_masuk_material_item b ON a.id = b.id_document
                    INNER JOIN tm_stb_material_item ba ON ba.id = b.id_item_stb
                    INNER JOIN tm_memo_permintaan_item bb ON bb.id = ba.id_referensi_item
                    INNER JOIN tr_product_wip bc ON bc.id = bb.id_product
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tr_type cc on cc.i_type = c.i_type
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_group = '$this->i_type_group'
                    GROUP BY 1,2,3,4,5
                ) AS a
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product) id_product, x.v_price 
                    FROM tr_product_price_hpp x
                    WHERE x.id_product = a.id_product_base AND a.d_document >= x.d_berlaku AND x.i_status = '6' AND x.i_type = '$this->i_type_group'
                    ORDER BY id_product, d_berlaku DESC
                ) AS b ON true 
                */
                /** transaksi masuk */
                UNION ALL
                /** transaksi keluar */
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_pengadaan' AS e_table_name, 'STB Pengadaan' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id_product_base, sum(n_quantity_product_wip) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_keluar_pengadaan a
                INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                /* COMMENT: alur transaksi searah dulu
                *
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_retur_keluar_pengadaan' AS e_table_name, 'Retur Pengadaan' AS e_transaksi_name,
                    true AS f_out, (d_retur::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id_product_base, sum(n_quantity_set_return) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_retur_keluar_pengadaan a
                INNER JOIN (
                    SELECT DISTINCT id_retur_keluar, id_product_wip, n_quantity_set_return
                    FROM tm_retur_keluar_pengadaan_item 
                    WHERE id_company = $this->id_company
                    ORDER BY 1 DESC 
                ) b ON b.id_retur_keluar = a.id
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company 
                    AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_pengadaan_packing' AS e_table_name, 'STB Pengadaan ke Packing' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id_product_base, sum(n_quantity_product_wip) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_keluar_pengadaan_packing a
                INNER JOIN tm_keluar_pengadaan_packing_item_new b ON b.id_keluar_pengadaan = a.id
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7 
                */
            )
            ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false
            )
            , stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                FROM mutasi 
                WHERE f_out = true
            )
            , allocation AS (
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
            )
            , delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_product
                WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            )
            , insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_product(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_product, v_price, n_discount, n_qty)
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty 
                FROM stock_in
                UNION ALL
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated 
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            )
            , delete_next_saldo AS (
                DELETE FROM $this->tm_mutasi_saldo_awal_product WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            )
            , insert_next_saldo AS (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_product( id_company, i_type, i_periode, id_product, d_entry, v_price, n_discount, n_saldo_awal)
                SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                FROM (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x , 
                lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                WHERE sahir > 0
                returning 4
            )
            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 asc
        SQL;

        return $sql;
    }

    private function sql_mutasi_pengadaan_material()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (     
                /* saldo awal */           
                SELECT id_company, 0 AS id_document, 'tm_mutasi_saldo_awal_hpp_aksesoris' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_material AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc, id_product_base
                FROM $this->tm_mutasi_saldo_awal_aksesoris
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                /** transaksi masuk */
                SELECT id_company, id_document, 'tm_masuk_material' AS e_table_name, 'Penerimaan Dari Gudang ACC Jahit' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_material AS id_product_master, n_qty, coalesce(v_price, -1) AS v_price, 0 AS n_disc, id_product_base
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_material, COALESCE(m2.v_price, m.v_price) v_price, bc.id_product_base, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_material a
                    INNER JOIN tm_masuk_material_item b ON a.id = b.id_document
                    INNER JOIN tm_stb_material_item ba ON ba.id = b.id_item_stb
                    INNER JOIN tm_memo_permintaan_item bb ON bb.id = ba.id_referensi_item
                    INNER JOIN tr_product_wip bc ON bc.id = bb.id_product
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tr_type cc on cc.i_type = c.i_type
                    LEFT JOIN tm_mutasi_hpp_material m ON m.id_document = a.id_document_referensi
                        AND m.e_table_name = 'tm_stb_material' AND m.id_material = b.id_material
                    LEFT JOIN tm_mutasi_hpp_material m2 ON m2.id_document = a.id_document_referensi
                        AND m2.e_table_name = 'tm_stb_material' AND m2.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND cc.i_group = '$this->i_type_group'
                    GROUP BY 1,2,3,4,5,6,7
                ) AS a
                /** transaksi masuk */
                UNION ALL
                /** transaksi keluar */
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_pengadaan' AS e_table_name, 'STB Pengadaan' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bc.id_material, sum(n_qty) AS n_qty, null AS v_price, null AS n_disc, bb.id_product_base
                FROM tm_keluar_pengadaan a
                INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                INNER JOIN tm_keluar_pengadaan_material bc ON bc.id_keluar_pengadaan = a.id AND bc.id_product_wip = b.id_product_wip
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,11
        )
        ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                        ROW_NUMBER() OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                ) AS fifo_rank,
                COALESCE(SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                ), 0) AS cum_start,
                SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                ) AS cum_end,
                id_product_base
            FROM mutasi WHERE f_out = false
        )
        , stock_out AS (
            SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end,
                id_product_base
            FROM mutasi 
            WHERE f_out = true
        )
        , allocation AS (
            SELECT 
                i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                CASE 
                    WHEN o.id_product_master IS NOT NULL THEN
                        /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                        LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                    ELSE 0 
                END AS n_qty_allocated,
                i.id_product_base
            FROM stock_in i
            LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master 
                AND i.id_product_base = o.id_product_base
                AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
        )
        , delete_hpp AS (
            DELETE FROM produksi.tm_mutasi_hpp_aksesoris
            WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
            RETURNING 1
        )
        , insert_hpp AS (
            INSERT INTO produksi.tm_mutasi_hpp_aksesoris(
                id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty, id_product_base
            )
            SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
            e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty, id_product_base 
            FROM stock_in
            UNION ALL
            SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
            d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated, id_product_base 
            FROM allocation WHERE n_qty_allocated > 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11, id_product_base
            RETURNING 2
        )
        , delete_next_saldo AS (
            DELETE FROM tm_mutasi_saldo_awal_hpp_aksesoris WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
            returning 3
        )
        , insert_next_saldo AS (
            INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_aksesoris(
                id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal, id_product_base
            )
            SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
            (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
            v_price, n_disc, sahir, id_product_base
            FROM (
                SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir, id_product_base
                FROM allocation
                GROUP BY id_company, id_product_master, d_entry, v_price, n_disc, id_product_base
                ORDER BY id_company, id_product_master, fifo_rank_final
            ) AS x , 
            lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
            WHERE sahir > 0
            returning 4
        )
        SELECT * FROM delete_hpp
        UNION ALL
        SELECT * FROM insert_hpp
        UNION ALL
        SELECT * FROM delete_next_saldo
        UNION ALL
        SELECT * FROM insert_next_saldo
        ORDER BY 1 asc
        SQL; 

        return $sql;
    }

    private function sql_view_pengadaan()
    {
        $sql = <<<SQL
            SELECT a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount, 
                sawal, 
                masuk_pengadaan, retur_masuk_pengadaan,
                keluar_pengadaan, retur_keluar_pengadaan, keluar_pengadaan_packing,
                (sawal + masuk_pengadaan + retur_masuk_pengadaan) 
                - (keluar_pengadaan + retur_keluar_pengadaan + keluar_pengadaan_packing) AS sahir 
            FROM (
                    SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(
                        SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product')
                        ,0
                    ) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_pengadaan'),0) AS masuk_pengadaan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_masuk_pengadaan'),0) AS retur_masuk_pengadaan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_keluar_pengadaan'),0) AS retur_keluar_pengadaan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_pengadaan_packing'),0) AS keluar_pengadaan_packing
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_product, v_price, n_discount
            ) AS a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (	
                SELECT a.id_product, v_price, n_discount, 
                    sawal, masuk_pengadaan, retur_masuk_pengadaan,
                    keluar_pengadaan, retur_keluar_pengadaan, keluar_pengadaan_packing,
                    v_keluar_pengadaan_acc,
                    d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_masuk_pengadaan'),0) AS masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_masuk_pengadaan'),0) AS retur_masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_keluar_pengadaan'),0) AS retur_keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan_packing'),0) AS keluar_pengadaan_packing,
                        coalesce(SUM(v_keluar_pengadaan_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS v_keluar_pengadaan_acc
                        FROM produksi.tm_mutasi_hpp_product a
                        /** langsung ambil harga acc per ID Dokumen, per ID Product */
                        LEFT JOIN (
                            SELECT id_document, e_table_name, id_product_base, 
                                sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_pengadaan_acc                                
                            FROM produksi.tm_mutasi_hpp_aksesoris 
                            WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                            AND f_out = 't'
                            GROUP BY 1, 2,3
                        ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                        WHERE id_company = $this->id_company
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_product, v_price, n_discount
                ) AS a
                union all
                SELECT a.id_product, v_price, n_discount, 
                    (sawal + masuk_pengadaan + retur_masuk_pengadaan) - (keluar_pengadaan + retur_keluar_pengadaan + keluar_pengadaan_packing) AS sawal,
                    0 as masuk_pengadaan, 0 as retur_masuk_pengadaan,
                    0 as keluar_pengadaan, 0 as retur_keluar_pengadaan, 0 as keluar_pengadaan_packing,
                    0 as v_keluar_pengadaan_acc,
                    d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_masuk_pengadaan'),0) AS masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_masuk_pengadaan'),0) AS retur_masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_keluar_pengadaan'),0) AS retur_keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan_packing'),0) AS keluar_pengadaan_packing,
                        coalesce(SUM(v_keluar_pengadaan_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS v_keluar_pengadaan_acc
                        FROM produksi.tm_mutasi_hpp_product a
                        /** langsung ambil harga acc per ID Dokumen, per ID Product */
                        LEFT JOIN (
                            SELECT id_document, e_table_name, id_product_base, 
                                sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_pengadaan_acc                                
                            FROM produksi.tm_mutasi_hpp_aksesoris 
                            WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                            AND f_out = 't'
                            GROUP BY 1, 2,3
                        ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                        GROUP by id_product, v_price, n_discount
                ) AS a
            ) select a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount, 
            sum(sawal) as sawal, sum(masuk_pengadaan) as masuk_pengadaan, sum(retur_masuk_pengadaan) as retur_masuk_pengadaan,
            sum(keluar_pengadaan) as keluar_pengadaan, sum(retur_keluar_pengadaan) as retur_keluar_pengadaan,
            sum(keluar_pengadaan_packing) as keluar_pengadaan_packing,
            (sum(sawal) + sum(masuk_pengadaan) + sum(retur_masuk_pengadaan)) -
            (sum(keluar_pengadaan) + sum(retur_keluar_pengadaan) + sum(keluar_pengadaan_packing)) AS sahir,
            sum(v_keluar_pengadaan_acc) as v_keluar_pengadaan_acc
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8,a.d_entry
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_pengadaan($id_product, $v_price, $n_discount = 0)
    {
        $sql = <<<SQL
            SELECT 
                a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
                a.v_price, a.n_discount, a.e_transaksi_name, 
                COALESCE(d.i_document, e.i_document, f.i_keluar_pengadaan, g.i_retur, h.i_keluar_pengadaan) AS i_document,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN a.f_out = FALSE THEN 'Saldo Masuk'
                    WHEN a.f_out = TRUE THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                a.d_entry,
                a.n_qty,
                COALESCE(i.e_folder, '') AS e_folder
            FROM produksi.tm_mutasi_hpp_product a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_pengadaan d ON a.e_table_name = 'tm_masuk_pengadaan' AND d.id = a.id_document
            LEFT JOIN tm_retur_masuk_pengadaan e ON a.e_table_name = 'tm_retur_masuk_pengadaan' AND e.id = a.id_document
            LEFT JOIN tm_keluar_pengadaan f ON a.e_table_name = 'tm_keluar_pengadaan' AND f.id = a.id_document
            LEFT JOIN tm_retur_keluar_pengadaan g ON a.e_table_name = 'tm_retur_keluar_pengadaan' AND g.id = a.id_document
            LEFT JOIN tm_keluar_pengadaan_packing h ON a.e_table_name = 'tm_keluar_pengadaan_packing' AND h.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) i ON i.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company 
                AND a.i_type = '$this->i_type_group' 
                AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
            ORDER BY a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT a.id_product,a.v_price, a.n_discount,
                    0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                    coalesce(SUM(a.n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    AND a.d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry, 'Saldo Awal' as e_transaksi_name, saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name,
            COALESCE(d.i_document, e.i_document, f.i_keluar_pengadaan, g.i_retur, h.i_keluar_pengadaan) AS i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(i.e_folder, '') AS e_folder 
            from cte a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_pengadaan d ON a.e_table_name = 'tm_masuk_pengadaan' AND d.id = a.id_document
            LEFT JOIN tm_retur_masuk_pengadaan e ON a.e_table_name = 'tm_retur_masuk_pengadaan' AND e.id = a.id_document
            LEFT JOIN tm_keluar_pengadaan f ON a.e_table_name = 'tm_keluar_pengadaan' AND f.id = a.id_document
            LEFT JOIN tm_retur_keluar_pengadaan g ON a.e_table_name = 'tm_retur_keluar_pengadaan' AND g.id = a.id_document
            LEFT JOIN tm_keluar_pengadaan_packing h ON a.e_table_name = 'tm_keluar_pengadaan_packing' AND h.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) i ON i.e_database = a.e_table_name
        SQL;

        return $sql_new;
    }

    private function sql_view_pengadaan_acc()
    {
        $sql = <<<SQL
            with cte as (	
                SELECT a.id_product_base, id_material, v_price, n_discount, 
                    sawal, masuk_pengadaan, keluar_pengadaan, 
                    d_entry
                FROM (
                        SELECT id_product_base, id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' AND to_char(d_entry, 'yyyymm') = to_char('2026-03-01'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material'),0) AS masuk_pengadaan,            
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan
                        FROM produksi.tm_mutasi_hpp_aksesoris
                        WHERE id_company = $this->id_company
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->dfrom' AND '$this->dto'
                        GROUP by id_product_base, id_material, v_price, n_discount
                ) AS a
                union all
                SELECT a.id_product_base, id_material, v_price, n_discount, 
                    (sawal + masuk_pengadaan) - (keluar_pengadaan) AS sawal,
                    0 as masuk_pengadaan, 0 as keluar_pengadaan,
                    d_entry
                FROM (
                        SELECT id_product_base, id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' AND to_char(d_entry, 'yyyymm') = to_char('$this->dfrom'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_pengadaan'),0) AS masuk_pengadaan,            
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan
                        FROM produksi.tm_mutasi_hpp_aksesoris
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date >= date_trunc('month', '$this->dfrom'::date) AND d_entry::date < '$this->dfrom'
                        GROUP by id_product_base, id_material, v_price, n_discount
                ) AS a
            ) 
            select a.id_product_base, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, 
                id_material, i_material, e_material_name,
                v_price, n_discount, 
            sum(sawal) as sawal, sum(masuk_pengadaan) as masuk_pengadaan,
            sum(keluar_pengadaan) as keluar_pengadaan,
            (sum(sawal) + sum(masuk_pengadaan)) - sum(keluar_pengadaan) AS sahir 
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_material d ON d.id = a.id_material
            group by 1,2,3,4,5,6,7,8,9,10,11,a.d_entry
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;
        
        return $this->db->query($sql);
    }

    private function sql_mutasi_unit_jahit()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                SELECT id_company, 0 AS id_document, '$this->tm_mutasi_saldo_awal_product' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_product AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM $this->tm_mutasi_saldo_awal_product 
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                /** transaksi masuk */
                SELECT id_company, id_document, 'tm_masuk_unitjahit' AS e_table_name, 'Masuk Dari Pengadaan' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, COALESCE (a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                        SELECT id_company, d_document, id_document, d_entry, id_product_base, sum(v_price) v_price, sum(n_qty) n_qty
                        FROM (
                                /* hitung barang jadi */
                                SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                                    bb.id_product_base, sum(m.v_price) v_price, sum(b.n_quantity_wip) AS n_qty
                                FROM tm_masuk_unitjahit a
                                INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                                LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan'
                                    AND m.id_product = bb.id_product_base
                                WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status = '6'
                                GROUP BY 1,2,3,4,5
                                UNION ALL 				
                                /** hitung hpp aksesoris jahit */
                                SELECT
                                    a.id_company, a.d_document, a.id AS id_document, (d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                                    bb.id_product_base, sum(COALESCE (m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                                FROM tm_masuk_unitjahit a
                                INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                                INNER JOIN tm_keluar_pengadaan bc ON bc.id = a.id_reff
                                INNER JOIN tm_keluar_pengadaan_material bd ON bd.id_keluar_pengadaan = bc.id
                                    AND bd.id_product_wip = b.id_product_wip
                                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)				
                                LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan'				
                                    AND m.id_material = bd.id_material
                                WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status = '6'
                                GROUP BY 1, 2, 3, 4, 5
                        ) x
                        GROUP BY 1,2,3,4,5
                ) AS a   
                /* COMMENT: alur transaksi searah dulu 
                *
                UNION ALL
                SELECT id_company, id_document, 'tm_masuk_retur_jahit' AS e_table_name, 'Retur Dari Finishing' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, COALESCE (a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product AS id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_retur_jahit a
                    INNER JOIN tm_masuk_retur_jahit_item b ON a.id = b.id_document
                    INNER JOIN tr_product_base bb ON bb.id = b.id_product
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_retur_keluar_wip'
                        AND m.id_product = b.id_product
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6   
                ) AS a
                */
                           
                /** transaksi masuk */
                UNION ALL
                /** transaksi keluar */
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_jahit' AS e_table_name, 'STB Jahit' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_jahit::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, sum(n_quantity_product) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_keluar_jahit a
                INNER JOIN tm_keluar_jahit_item b ON b.id_keluar_jahit = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_keluar_jahit BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                /* COMMENT: alur transaksi searah dulu 
                *
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_stbjahit_retur' AS e_table_name, 'Retur Ke Pengadaan' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_stbjahit_retur a
                INNER JOIN tm_stbjahit_retur_item b ON b.id_document= a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                */
            )
            ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false
            )
            , stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                FROM mutasi 
                WHERE f_out = true
            )
            , allocation AS (
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start))
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
            )
            , delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_product
                WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            )
            , insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_product(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_product, v_price, n_discount, n_qty)
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty 
                FROM stock_in
                UNION ALL
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated 
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            )
            , delete_next_saldo AS (
                DELETE FROM $this->tm_mutasi_saldo_awal_product WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            )
            , insert_next_saldo AS (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_product( id_company, i_type, i_periode, id_product, d_entry, v_price, n_discount, n_saldo_awal)
                SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                FROM (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x , 
                lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                WHERE sahir > 0
                returning 4
            )
            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 asc
        SQL; 

        return $sql;
    }

    private function sql_view_unit_jahit()
    {
        $sql = <<<SQL
            SELECT a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount, 
                sawal, 
                masuk_unit_jahit, retur_dari_finishing,
                keluar_unit_jahit, retur_pengadaan,
                (sawal + masuk_unit_jahit + retur_dari_finishing) 
                - (keluar_unit_jahit + retur_pengadaan) AS sahir 
            FROM (
                    SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(
                        SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product')
                        ,0
                    ) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitjahit'),0) AS masuk_unit_jahit,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_jahit'),0) AS retur_dari_finishing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_jahit'),0) AS keluar_unit_jahit,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stbjahit_retur'),0) AS retur_pengadaan
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_product, v_price, n_discount
            ) AS a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                SELECT a.id_product, v_price, n_discount, 
                    sawal, masuk_unit_jahit, retur_dari_finishing, keluar_unit_jahit, retur_pengadaan,
                    d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitjahit'),0) AS masuk_unit_jahit,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_jahit'),0) AS retur_dari_finishing,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_jahit'),0) AS keluar_unit_jahit,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stbjahit_retur'),0) AS retur_pengadaan
                        FROM produksi.tm_mutasi_hpp_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group'
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by 1,2,3
                ) AS a
                union all
                SELECT a.id_product, v_price, n_discount, 
                    (sawal + masuk_unit_jahit + retur_dari_finishing) - (keluar_unit_jahit + retur_pengadaan) as sawal,
                    0 as masuk_unit_jahit, 0 as retur_dari_finishing, 0 as keluar_unit_jahit,
                    0 as retur_pengadaan, d_entry
                FROM (
                    SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitjahit'),0) AS masuk_unit_jahit,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_jahit'),0) AS retur_dari_finishing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_jahit'),0) AS keluar_unit_jahit,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stbjahit_retur'),0) AS retur_pengadaan
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                    GROUP by 1,2,3
                ) AS a
            ) select a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount,
            sum(sawal) as sawal, sum(masuk_unit_jahit) as masuk_unit_jahit, sum(retur_dari_finishing) as retur_dari_finishing,
            sum(keluar_unit_jahit) as keluar_unit_jahit, sum(retur_pengadaan) as retur_pengadaan,
            (sum(sawal) + sum(masuk_unit_jahit) + sum(retur_dari_finishing)) - (sum(keluar_unit_jahit) + sum(retur_pengadaan)) AS sahir 
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8,a.d_entry
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_unit_jahit($id_product, $v_price, $n_discount = 0)
    {
        $sql = <<<SQL
            SELECT 
                a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
                a.v_price, a.n_discount, a.e_transaksi_name, 
                COALESCE(d.i_document, e.i_document, f.i_keluar_jahit, g.i_document) AS i_document,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN a.f_out = FALSE THEN 'Saldo Masuk'
                    WHEN a.f_out = TRUE THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                a.d_entry,
                a.n_qty,
                COALESCE(i.e_folder, '') AS e_folder
            FROM produksi.tm_mutasi_hpp_product a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_unitjahit d ON a.e_table_name = 'tm_masuk_unitjahit' AND d.id = a.id_document
            LEFT JOIN tm_masuk_retur_jahit e ON a.e_table_name = 'tm_masuk_retur_jahit' AND e.id = a.id_document
            LEFT JOIN tm_keluar_jahit f ON a.e_table_name = 'tm_keluar_jahit' AND f.id = a.id_document
            LEFT JOIN tm_stbjahit_retur g ON a.e_table_name = 'tm_stbjahit_retur' AND g.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) i ON i.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company 
                AND a.i_type = '$this->i_type_group' 
                AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
            ORDER BY a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_product, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select
            a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name, COALESCE(d.i_document, e.i_document, f.i_keluar_jahit, g.i_document) AS i_document,
            a.e_label, a.d_entry, a.n_qty, COALESCE(i.e_folder, '') AS e_folder 
            from cte a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_unitjahit d ON a.e_table_name = 'tm_masuk_unitjahit' AND d.id = a.id_document
            LEFT JOIN tm_masuk_retur_jahit e ON a.e_table_name = 'tm_masuk_retur_jahit' AND e.id = a.id_document
            LEFT JOIN tm_keluar_jahit f ON a.e_table_name = 'tm_keluar_jahit' AND f.id = a.id_document
            LEFT JOIN tm_stbjahit_retur g ON a.e_table_name = 'tm_stbjahit_retur' AND g.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) i ON i.e_database = a.e_table_name
            ORDER BY a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_mutasi_finishing()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                select id_company, 0 as id_document, '$this->tm_mutasi_saldo_awal_product' as e_table_name, 'Saldo Awal' as e_transaksi_name,
                false as f_out, d_entry, id_product as id_product_master, n_saldo_awal as n_qty, v_price, 0 as n_disc from $this->tm_mutasi_saldo_awal_product 
                where id_company = $this->id_company and i_periode = '$this->i_periode' and i_type = '$this->i_type_group'
                union all
                /* MASUK */
                -- Penerimaan Finishing (D, Y)
                select id_company, id_document, 'tm_masuk_qc' as e_table_name, 'Penerimaan Finishing (D, Y)' as e_transaksi_name, 
                false as f_out, a.d_entry, a.id_product as id_product_master, n_qty, coalesce(a.v_price, -1) as v_price, 0 as n_disc
                from (
                    SELECT a.id_company as id_company, a.d_document, a.id as id_document, (d_document::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, 
                    b.id_product, m.v_price, sum(b.n_quantity) as n_qty
                    from tm_masuk_qc a
                    inner join tm_masuk_qc_item b on (a.id = b.id_document)
                    inner join tr_bagian c on (a.id_company = c.id_company and a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_jahit' AND m.id_product = b.id_product
                    where a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6' 
                    and c.i_type = '$this->i_type_group'
                    group by 1,2,3,4,5,6
                ) as a
                /* COMMENT: alur transaksi searah dulu
                *
                union all
                -- Penerimaan Finishing (Retur)
                select id_company, id_document, 'tm_masuk_retur_wip' as e_table_name, 'Penerimaan Finishing (Retur)' as e_transaksi_name, 
                false as f_out, a.d_entry, a.id_product as id_product_master, n_qty, coalesce(a.v_price, -1) as v_price, 0 as n_disc
                from (
                    SELECT a.id_company as id_company, a.d_document, a.id as id_document, (d_document::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, 
                    d.id_product_base as id_product, m.v_price, sum(b.n_quantity) as n_qty
                    from tm_masuk_retur_wip a
                    inner join tm_masuk_retur_wip_item b on (a.id = b.id_document)
                    inner join tr_bagian c on (a.id_company = c.id_company and a.i_bagian = c.i_bagian)
                    inner join tr_product_wip d on b.id_product_wip = d.id 
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_document_reff AND m.e_table_name = 'tm_retur_produksi_gdjd' AND m.id_product = d.id_product_base
                    where a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    and c.i_type = '$this->i_type_group'
                    group by 1,2,3,4,5,6
                ) as a
                union all
                -- Surat Jalan Masuk Dari Makloon
                select id_company, id_document, 'tm_masuk_makloon_packing' as e_table_name, 'Surat Jalan Masuk Dari Makloon' as e_transaksi_name, 
                false as f_out, a.d_entry, a.id_product as id_product_master, n_qty, coalesce(a.v_price, -1) as v_price, 0 as n_disc
                from (
                    SELECT a.id_company as id_company, a.d_document, a.id as id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product, m.v_price, sum(b.n_quantity) as n_qty
                    from tm_masuk_makloon_packing a
                    inner join tm_masuk_makloon_packing_item b on (a.id = b.id_document)
                    inner join tr_bagian c on (a.id_company = c.id_company and a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = b.id_document_reff AND m.e_table_name = 'tm_retur_produksi_gdjd' AND m.id_product = b.id_product
                    where a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    and c.i_type = '$this->i_type_group'
                    group by 1,2,3,4,5,6
                ) as a
                union all
                */
                /* END MASUK */
                UNION ALL
                /* KELUAR */
                -- STB Finishing
                select id_company, id_document, 'tm_keluar_qc' as e_table_name, 'STB Finishing' as e_transaksi_name, 
                true as f_out, a.d_entry, a.id_product as id_product_master, sum(n_quantity_product) as n_qty, null as v_price, null as n_disc 
                from (
                    select a.id_company as id_company, a.d_keluar_qc as d_document, a.id as id_document, 
                    (a.d_keluar_qc::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, b.id_product, b.n_quantity_product
                    from tm_keluar_qc a
                    inner join tm_keluar_qc_item b on (a.id = b.id_keluar_qc)
                    inner join tr_bagian c on (a.id_company = c.id_company and a.i_bagian = c.i_bagian)
                    where a.id_company = $this->id_company
                    AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    and c.i_type = '$this->i_type_group'
                ) as a
                group by 1,2,3,4,5,6,7
                /* COMMENT: alur transaksi searah dulu
                *
                union all
                -- STB Repair (X)
                select id_company, id_document, 'tm_retur_keluar_wip' as e_table_name, 'STB Repair (X)' as e_transaksi_name, 
                true as f_out, a.d_entry, a.id_product as id_product_master, sum(n_quantity) as n_qty, null as v_price, null as n_disc 
                from (
                    select a.id_company as id_company, a.d_document as d_document, a.id as id_document, 
                    (a.d_document::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, b.id_product, b.n_quantity
                    from tm_retur_keluar_wip a
                    inner join tm_retur_keluar_wip_item b on (a.id = b.id_document)
                    inner join tr_bagian c on (a.id_company = c.id_company and a.i_bagian = c.i_bagian)
                    where a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    and c.i_type = '$this->i_type_group'
                ) as a
                group by 1,2,3,4,5,6,7
                union all
                -- Surat Jalan Keluar Ke Makloon
                select id_company, id_document, 'tm_keluar_makloon_packing' as e_table_name, 'Surat Jalan Keluar Ke Makloon' as e_transaksi_name, 
                true as f_out, a.d_entry, a.id_product_base as id_product_master, sum(n_quantity) as n_qty, null as v_price, null as n_disc 
                from (
                    select a.id_company as id_company, a.d_document as d_document, a.id as id_document, 
                    (a.d_document::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, b.id_product_base, b.n_quantity
                    from tm_keluar_makloon_packing a
                    inner join tm_keluar_makloon_packing_item b on (a.id = b.id_document)
                    inner join tr_bagian c on (a.id_company = c.id_company and a.i_bagian = c.i_bagian)
                    where a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    and c.i_type = '$this->i_type_group'
                ) as a
                group by 1,2,3,4,5,6,7
                */
                /* END KELUAR */
            ), stock_in AS (
                SELECT 
                id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) as fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) as cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) as cum_end
                FROM mutasi WHERE f_out = false
            ), stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) as cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) as cum_end
                FROM mutasi 
            WHERE f_out = true
            ), allocation AS (
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty as n_qty_in,
                    i.fifo_rank, o.id_document as id_document_out, o.e_table_name as e_table_name_out, o.e_transaksi_name as e_transaksi_name_out /*,i.cum_start as cum_start_in, i.cum_end as cum_end_in,o.cum_start, o.cum_end*/ 
                    ,o.d_entry as d_entry_out, CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END as n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
            ), delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_product
                WHERE id_company = $this->id_company and i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            ), insert_hpp as (
                INSERT INTO produksi.tm_mutasi_hpp_product(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_product, v_price, n_discount, n_qty)
                select id_company, '$this->i_type_group' as i_type, to_char(d_entry, 'yyyymm') as i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty from stock_in
                union all
                select id_company, '$this->i_type_group' as i_type, to_char(d_entry_out, 'yyyymm') as i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true as f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) as n_qty_allocated from allocation where n_qty_allocated > 0
                group by 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            ), delete_next_saldo as (
                delete from $this->tm_mutasi_saldo_awal_product where id_company = $this->id_company and i_type = '$this->i_type_group' 
                and i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            ), insert_next_saldo as (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_product( id_company, i_type, i_periode, id_product, d_entry, v_price, n_discount, n_saldo_awal)
                select id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (partition by id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                from (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) as sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) as x , 
                lateral (select to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') as next_periode) as l1
                where sahir > 0
                returning 4
            )
            select * from delete_hpp
            union all
            select * from insert_hpp
            union all
            select * from delete_next_saldo
            union all
            select * from insert_next_saldo
            order by 1 asc
        SQL;

        return $sql;
    }

    private function sql_mutasi_finishing_material()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                    SELECT
                        id_company, 0 AS id_document, 'tm_mutasi_saldo_awal_hpp_product' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                        FALSE AS f_out, d_entry, id_material AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc, id_product_base
                    FROM $this->tm_mutasi_saldo_awal_aksesoris
                    WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                    /** saldo awal */
                    UNION ALL 
                    /* MASUK */
                    SELECT id_company, id_document, 'tm_masuk_material' AS e_table_name, 'Penerimaan Dari Gudang ACC Jahit' AS e_transaksi_name,
                        false AS f_out, a.d_entry, a.id_material, n_qty, coalesce(v_price, -1) AS v_price, 0 AS n_disc, id_product_base
                    FROM (
                            SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                                b.id_material, COALESCE(m2.v_price, m.v_price) v_price, bc.id_product_base, sum(b.n_quantity) AS n_qty
                            FROM tm_masuk_material a
                            INNER JOIN tm_masuk_material_item b ON a.id = b.id_document
                            INNER JOIN tm_stb_material_item ba ON ba.id = b.id_item_stb
                            INNER JOIN tm_memo_permintaan_item bb ON bb.id = ba.id_referensi_item
                            INNER JOIN tr_product_wip bc ON bc.id = bb.id_product
                            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                            INNER JOIN tr_type cc on cc.i_type = c.i_type
                            LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id_document_referensi 
                                AND m.e_table_name = 'tm_stb_material' AND m.id_material = b.id_material            	
                            LEFT JOIN tm_mutasi_hpp_material m2 ON m2.id_document = a.id_document_referensi 
                                AND m2.e_table_name = 'tm_stb_material' AND m2.id_material = b.id_material
                            WHERE a.id_company = $this->id_company
                                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status = '6'
                                AND cc.i_group = '$this->i_type_group'
                            GROUP BY 1,2,3,4,5,6,7
                    ) AS a
                    /* END MASUK */
                    UNION ALL
                    /* KELUAR */
                    SELECT 
                        id_company, id_document, 'tm_keluar_qc' AS e_table_name, 'STB Finishing' AS e_transaksi_name,
                        TRUE AS f_out, a.d_entry, 
                        a.id_material, sum(n_qty) AS n_qty, NULL AS v_price, NULL AS n_disc, id_product AS id_product_base
                    FROM ( 
                            SELECT
                                a.id_company AS id_company,a.d_keluar_qc AS d_document, a.id AS id_document,
                                (a.d_keluar_qc::date + COALESCE(d_update, d_entry)::time) AS d_entry, b.id_product,
                                bc.n_qty, bc.id_material
                            FROM tm_keluar_qc a
                            INNER JOIN tm_keluar_qc_item b ON (a.id = b.id_keluar_qc)					
                            INNER JOIN tm_keluar_qc_material bc ON bc.id_keluar_qc = a.id AND bc.id_product_base = b.id_product
                            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                            WHERE a.id_company = $this->id_company
                                AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status = '6'
                                AND c.i_type = '$this->i_type_group' 
                        ) AS a
                    GROUP BY 1, 2, 3, 4, 5, 6, 7, 11 
                    /* END KELUAR */
                )
                , stock_in AS (
                    SELECT id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_product_master, n_qty, v_price, n_disc, 
                        ROW_NUMBER() OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry ASC, id_document ASC 
                        ) AS fifo_rank,
                        COALESCE(SUM(n_qty) OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry ASC, id_document ASC 
                            ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING )
                        , 0) AS cum_start,
                        SUM(n_qty) OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry ASC, id_document ASC 
                        ) AS cum_end,
                        id_product_base
                    FROM mutasi WHERE f_out = FALSE 
                )
                , stock_out AS (
                    SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master, 
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end,
                    id_product_base
                    FROM mutasi 
                    WHERE f_out = TRUE 
                )
                , allocation AS (
                    SELECT
                        i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price, n_disc, n_qty AS n_qty_in, 
                        i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                        CASE
                            WHEN o.id_product_master IS NOT NULL THEN 
                                /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                                LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                            ELSE 0
                        END AS n_qty_allocated,
                        i.id_product_base
                    FROM stock_in i
                    LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master 
                        AND i.id_product_base = o.id_product_base
                        AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start 
                )
                , delete_hpp AS (
                    DELETE FROM produksi.tm_mutasi_hpp_aksesoris 
                    WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode' 
                    RETURNING 1 
                )
                , insert_hpp AS (
                    INSERT INTO produksi.tm_mutasi_hpp_aksesoris(
                        id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty, id_product_base
                    )
                    SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, e_transaksi_name,
                        f_out, d_entry, id_product_master, v_price, n_disc, n_qty, id_product_base
                    FROM stock_in
                    UNION ALL
                    SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, 
                        TRUE AS f_out, d_entry_out, id_product_master, v_price, n_disc, 
                        sum(n_qty_allocated) AS n_qty_allocated, id_product_base
                    FROM allocation
                    WHERE n_qty_allocated > 0
                    GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, id_product_base
                    RETURNING 2
                )
                , delete_next_saldo AS (
                    DELETE FROM tm_mutasi_saldo_awal_hpp_aksesoris
                    WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = to_char(to_date('$this->i_periode',
                        'YYYYMM') + INTERVAL '1 month',
                        'YYYYMM') RETURNING 3 
                )
                , insert_next_saldo AS (
                    INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_aksesoris(
                        id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal, id_product_base
                    )
                    SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master,
                        (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * INTERVAL '1 millisecond')) AS d_entry_new ,
                        v_price, n_disc, sahir, id_product_base
                    FROM (
                            SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir, id_product_base
                            FROM allocation
                            GROUP BY id_company, id_product_master, d_entry, v_price, n_disc, id_product_base
                            ORDER BY id_company, id_product_master, fifo_rank_final 
                        ) AS x ,
                        LATERAL (
                            SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + INTERVAL '1 month', 'YYYYMM') AS next_periode) AS l1
                        WHERE sahir > 0 
                    RETURNING 4
                )
                SELECT * FROM delete_hpp
                UNION ALL
                SELECT * FROM insert_hpp
                UNION ALL
                SELECT * FROM delete_next_saldo
                UNION ALL
                SELECT * FROM insert_next_saldo
                ORDER BY 1 ASC
        SQL;

        return $sql;
    }

    private function sql_view_finishing()
    {
        $sql = <<<SQL
            select a.id_product, b.i_product_base, b.e_product_basename, d.e_color_name,  e.e_size_name,
            c.e_satuan_name, v_price, n_discount, sawal, masuk1, masuk2, masuk3, keluar1, keluar2, keluar3, 
            sawal + (masuk1 + masuk2 + masuk3) - (keluar1 + keluar2 + keluar3) as sahir from (
                select id_product, v_price, n_discount, min(d_entry) as d_entry,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) as sawal,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qc'),0) as masuk1,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_retur_wip'),0) as masuk2,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_makloon_packing'),0) as masuk3,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_qc'),0) as keluar1,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_retur_keluar_wip'),0) as keluar2,
                coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_makloon_packing'),0) as keluar3
                FROM produksi.tm_mutasi_hpp_product
                WHERE id_company = $this->id_company
                AND i_type = '$this->i_type_group'
                AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                GROUP by id_product, v_price, n_discount
            ) as a
            inner join tr_product_base b on (a.id_product = b.id)
            inner join tr_satuan c on (b.id_company = c.id_company and b.i_satuan_code = c.i_satuan_code)
            left join tr_color d on b.i_color = d.i_color and b.id_company = d.id_company
            left join tr_size e on b.id_size = e.id
            order by b.i_product_base , a.d_entry asc
        SQL;

        $sql_new = <<<SQL
            with cte as (
                select
                    a.id_product, v_price, n_discount,
                    sawal, masuk1, masuk2, masuk3,
                    keluar1, keluar2, keluar3, 
                    v_keluar_qc_acc,
                    d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) as sawal,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_qc'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_retur_wip'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_makloon_packing'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_qc'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_retur_keluar_wip'),0) as keluar2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_makloon_packing'),0) as keluar3,
                    coalesce(SUM(v_keluar_qc_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_qc'),0) AS v_keluar_qc_acc
                    FROM produksi.tm_mutasi_hpp_product a
                    /** langsung ambil harga acc per ID Dokumen, per ID Product */
                    LEFT JOIN (
                        SELECT id_document, e_table_name, id_product_base, 
                            sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_qc_acc
                        FROM produksi.tm_mutasi_hpp_aksesoris 
                        WHERE id_company = $this->id_company 
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        AND f_out = 't'
                        GROUP BY 1, 2,3
                    ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_product, v_price, n_discount
                ) as a
                union all
                select a.id_product, v_price, n_discount, (sawal + (masuk1 + masuk2 + masuk3)) - (keluar1 + keluar2 + keluar3) as sawal,
                0 as masuk1, 0 as masuk2, 0 as masuk3, 0 as keluar1, 0 as keluar2, 0 as keluar3, 
                0 as v_keluar_qc, d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) as sawal,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_qc'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_retur_wip'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_makloon_packing'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_qc'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_retur_keluar_wip'),0) as keluar2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_makloon_packing'),0) as keluar3,
                    coalesce(SUM(v_keluar_qc_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_qc'),0) AS v_keluar_qc_acc
                    FROM produksi.tm_mutasi_hpp_product a
                    /** langsung ambil harga acc per ID Dokumen, per ID Product */
                    LEFT JOIN (
                        SELECT id_document, e_table_name, id_product_base, 
                            sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_qc_acc
                        FROM produksi.tm_mutasi_hpp_aksesoris 
                        WHERE id_company = $this->id_company 
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        AND f_out = 't'
                        GROUP BY 1, 2,3
                    ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                    GROUP by id_product, v_price, n_discount
                ) as a
            ) select a.id_product, b.i_product_base, b.e_product_basename, d.e_color_name,  e.e_size_name,
            c.e_satuan_name, v_price, n_discount, sum(sawal) as sawal,
            sum(masuk1) as masuk1, sum(masuk2) as masuk2, sum(masuk3) as masuk3,
            sum(keluar1) as keluar1, sum(keluar2) as keluar2, sum(keluar3) as keluar3,
            (sum(sawal) + sum(masuk1) + sum(masuk2) + sum(masuk3)) - (sum(keluar1) + sum(keluar2) + sum(keluar3)) as sahir,
            sum(v_keluar_qc_acc) as v_keluar_qc_acc
            from cte a
            inner join tr_product_base b on (a.id_product = b.id)
            inner join tr_satuan c on (b.id_company = c.id_company and b.i_satuan_code = c.i_satuan_code)
            left join tr_color d on b.i_color = d.i_color and b.id_company = d.id_company
            left join tr_size e on b.id_size = e.id
            group by 1,2,3,4,5,6,7,8,a.d_entry
            order by b.i_product_base, a.d_entry asc
        SQL; 

        return $sql_new;
    }

    private function sql_view_detail_finishing($id_product, $v_price, $n_discount = 0)
    {
        $sql = <<<SQL
            select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, b2.e_color_name, b3.e_size_name, c.e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document, g.i_keluar_qc, h.i_document, i.i_document) as i_document,
            case 
                when id_document = 0 then 'Saldo Stok Awal Bulan'
                when a.f_out = false then 'Saldo Masuk'
                when a.f_out = true then 'Saldo Keluar'
                else 'Unknown'
            end as e_label, a.d_entry, a.n_qty,
            COALESCE(j.e_folder, '') AS e_folder 
            FROM produksi.tm_mutasi_hpp_product a
            inner join tr_product_base b on (a.id_product = b.id)
            left join tr_color b2 on b.i_color = b2.i_color and b.id_company = b2.id_company
            left join tr_size b3 on b.id_size = b3.id
            inner join tr_satuan c on (b.id_company = c.id_company and b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_masuk_qc d ON a.e_table_name = 'tm_masuk_qc' AND d.id = a.id_document
            LEFT JOIN tm_masuk_retur_wip e ON a.e_table_name = 'tm_masuk_retur_wip' AND e.id = a.id_document
            LEFT JOIN tm_masuk_makloon_packing f ON a.e_table_name = 'tm_masuk_makloon_packing' AND f.id = a.id_document
            LEFT JOIN tm_keluar_qc g ON a.e_table_name = 'tm_keluar_qc' AND g.id = a.id_document
            LEFT JOIN tm_retur_keluar_wip h ON a.e_table_name = 'tm_retur_keluar_wip' AND h.id = a.id_document
            LEFT JOIN tm_keluar_makloon_packing i ON a.e_table_name = 'tm_keluar_makloon_packing' AND i.id = a.id_document
            LEFT JOIN (
                    SELECT DISTINCT ON (e_database) e_database, e_folder
                    FROM tm_menu
                    WHERE f_status = 't' 
                        AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                        ORDER BY 1, 2 ASC
            ) j ON j.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company AND a.i_type = '$this->i_type_group' AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
            order by a.d_entry asc
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    select id_product, v_price, n_discount, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name, 0 as id_document,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    from tm_mutasi_hpp_product
                    where id_company = $this->id_company and i_type = '$this->i_type_group'
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, b2.e_color_name, b3.e_size_name, c.e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document, g.i_keluar_qc, h.i_document, i.i_document) as i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(j.e_folder, '') AS e_folder 
            from cte a
            inner join tr_product_base b on (a.id_product = b.id)
            left join tr_color b2 on b.i_color = b2.i_color and b.id_company = b2.id_company
            left join tr_size b3 on b.id_size = b3.id
            inner join tr_satuan c on (b.id_company = c.id_company and b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_masuk_qc d ON a.e_table_name = 'tm_masuk_qc' AND d.id = a.id_document
            LEFT JOIN tm_masuk_retur_wip e ON a.e_table_name = 'tm_masuk_retur_wip' AND e.id = a.id_document
            LEFT JOIN tm_masuk_makloon_packing f ON a.e_table_name = 'tm_masuk_makloon_packing' AND f.id = a.id_document
            LEFT JOIN tm_keluar_qc g ON a.e_table_name = 'tm_keluar_qc' AND g.id = a.id_document
            LEFT JOIN tm_retur_keluar_wip h ON a.e_table_name = 'tm_retur_keluar_wip' AND h.id = a.id_document
            LEFT JOIN tm_keluar_makloon_packing i ON a.e_table_name = 'tm_keluar_makloon_packing' AND i.id = a.id_document
            LEFT JOIN (
                    SELECT DISTINCT ON (e_database) e_database, e_folder
                    FROM tm_menu
                    WHERE f_status = 't' 
                        AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                        ORDER BY 1, 2 ASC
            ) j ON j.e_database = a.e_table_name
            order by d_entry asc
        SQL;

        return $sql_new;
    }

    private function sql_mutasi_unit_packing()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                SELECT id_company, 0 AS id_document, '$this->tm_mutasi_saldo_awal_product' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_product AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM $this->tm_mutasi_saldo_awal_product 
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                /** transaksi masuk */
                SELECT id_company, id_document, 'tm_masuk_unit_packing' AS e_table_name, 'Masuk Dari Finishing' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                        SELECT id_company, d_document, id_document, d_entry, id_product_base, sum(v_price) v_price, sum(n_qty) n_qty
                        FROM (
                                /* Barang jadi */
                                SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                                    bb.id as id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                                FROM tm_masuk_unit_packing a
                                INNER JOIN tm_masuk_unit_packing_item b ON a.id = b.id_document
                                INNER JOIN tr_product_base bb ON bb.id = b.id_product_base
                                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                                LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_document_reff
                                    AND m.e_table_name = COALESCE('tm_keluar_qc', 'tm_keluar_gudang_jadi')
                                    AND m.id_product = b.id_product_base
                                WHERE a.id_company = $this->id_company
                                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                                    AND a.i_status = '6'
                                    AND c.i_type = '$this->i_type_group'
                                GROUP BY 1,2,3,4,5,6
                                UNION ALL
                                /* Material */
                                SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                                    bb.id as id_product_base, sum(COALESCE (m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                                FROM tm_masuk_unit_packing a
                                INNER JOIN tm_masuk_unit_packing_item b ON a.id = b.id_document
                                INNER JOIN tr_product_base bb ON bb.id = b.id_product_base
                                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                                INNER JOIN tm_keluar_qc bc ON bc.id = a.id_document_reff 
                                INNER JOIN tm_keluar_qc_material bd ON bd.id_keluar_qc = bc.id AND bd.id_product_base = b.id_product_base 
                                LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id_document_reff
                                    AND m.e_table_name = COALESCE('tm_keluar_qc', 'tm_keluar_gudang_jadi')
                                    AND m.id_material = bd.id_material
                                WHERE a.id_company = $this->id_company
                                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                                    AND a.i_status = '6'
                                    AND c.i_type = '$this->i_type_group'
                                GROUP BY 1,2,3,4,5
                        ) x
                        GROUP BY 1,2,3,4,5
                ) AS a
                /* COMMENT: alur transaksi searah dulu
                *
                UNION ALL
                SELECT id_company, id_document, 'tm_masuk_unitpengadaan' AS e_table_name, 'Masuk Dari Pengadaan' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, m.v_price, sum(b.n_quantity_wip) AS n_qty
                    FROM tm_masuk_unitpengadaan a
                    INNER JOIN tm_masuk_unitpengadaan_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan_packing'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT id_company, id_document, 'tm_masuk_retur_wip' AS e_table_name, 'Terima Retur Dari Gd jadi' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_retur_wip a
                    INNER JOIN tm_masuk_retur_wip_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_document_reff AND m.e_table_name = 'tm_retur_produksi_gdjd'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT id_company, id_document, 'tm_masuk_makloon_packing' AS e_table_name, 'Terima dari Makloon' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id as id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_makloon_packing a
                    INNER JOIN tm_masuk_makloon_packing_item b ON a.id = b.id_document
                    INNER JOIN tr_product_base bb ON bb.id = b.id_product
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = b.id_document_reff AND m.e_table_name = 'tm_keluar_makloon_packing'
                        AND m.id_product = b.id_product
                    WHERE a.id_company = $this->id_company                    
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                */
                /** transaksi masuk */
                UNION ALL
                /** transaksi keluar */
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_qc' AS e_table_name, 'Keluar Ke Gudang Jadi' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_qc::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id as id_product_base, sum(n_quantity_product) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_keluar_qc a
                INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company AND c.i_type = '$this->i_type_group'
                    AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                /* COMMENT: alur transaksi searah dulu
                *
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_retur_produksi_gdjd' AS e_table_name, 'Keluar Retur Finishing' AS e_transaksi_name,
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id as id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_retur_produksi_gdjd a
                INNER JOIN (
                    SELECT DISTINCT id_document, id_product, n_quantity
                    FROM tm_retur_produksi_gdjd_item 
                    WHERE id_company = $this->id_company
                    ORDER BY 1 DESC 
                ) b ON b.id_document = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_makloon_packing' AS e_table_name, 'Keluar Ke Makloon' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id as id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_keluar_makloon_packing a
                INNER JOIN tm_keluar_makloon_packing_item b ON b.id_document = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product_base
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                */
            )
            ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false
            )
            , stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                FROM mutasi 
                WHERE f_out = true
            )
            , allocation AS (
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
            )
            , delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_product
                WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            )
            , insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_product(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_product, v_price, n_discount, n_qty)
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty 
                FROM stock_in
                UNION ALL
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated 
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            )
            , delete_next_saldo AS (
                DELETE FROM $this->tm_mutasi_saldo_awal_product WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            )
            , insert_next_saldo AS (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_product( id_company, i_type, i_periode, id_product, d_entry, v_price, n_discount, n_saldo_awal)
                SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                FROM (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x , 
                lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                WHERE sahir > 0
                returning 4
            )
            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 asc
        SQL;

        return $sql;
    }

    private function sql_view_unit_packing()
    {
        $sql = <<<SQL
            SELECT a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount, 
                sawal, 
                masuk1, masuk2, masuk3, masuk4,
                keluar1, keluar2, keluar3,
                (sawal + masuk1 + masuk2 + masuk3 + masuk4) 
                - (keluar1 + keluar2 + keluar3) AS sahir 
            FROM (
                    SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(
                        SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product')
                        ,0
                    ) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unit_packing'),0) AS masuk1,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitpengadaan'),0) AS masuk2,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_wip'),0) AS masuk3,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon_packing'),0) AS masuk4,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_qc'),0) AS keluar1,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS keluar2,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon_packing'),0) AS keluar3
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_product, v_price, n_discount
            ) AS a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                SELECT a.id_product, v_price, n_discount, sawal, 
                    masuk1, masuk2, masuk3, masuk4,
                    keluar1, keluar2, keluar3, d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unit_packing'),0) AS masuk1,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitpengadaan'),0) AS masuk2,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_wip'),0) AS masuk3,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon_packing'),0) AS masuk4,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_qc'),0) AS keluar1,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS keluar2,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon_packing'),0) AS keluar3
                        FROM produksi.tm_mutasi_hpp_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_product, v_price, n_discount
                ) AS a
                union all
                select a.id_product, v_price, n_discount,
                (sawal + masuk1 + masuk2 + masuk3 + masuk4) - (keluar1 + keluar2 + keluar3) as sawal,
                0 as masuk1, 0 as masuk2, 0 as masuk3, 0 as masuk4, 0 as keluar1, 0 as keluar2, 0 as keluar3, d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unit_packing'),0) AS masuk1,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitpengadaan'),0) AS masuk2,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_wip'),0) AS masuk3,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon_packing'),0) AS masuk4,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_qc'),0) AS keluar1,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS keluar2,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon_packing'),0) AS keluar3
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                    GROUP by id_product, v_price, n_discount
                ) as a
            ) select a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount,
            sum(sawal) as sawal, sum(masuk1) as masuk1, sum(masuk2) as masuk2, sum(masuk3) as masuk3, sum(masuk4) as masuk4,
            sum(keluar1) as keluar1, sum(keluar2) as keluar2, sum(keluar3) as keluar3,
            (sum(sawal) + sum(masuk1) + sum(masuk2) + sum(masuk3) + sum(masuk4)) - (sum(keluar1) + sum(keluar2) + sum(keluar3)) as sahir
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8,a.d_entry
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_unit_packing($id_product, $v_price, $n_discount = 0)
    {
        $sql = <<<SQL
            SELECT 
                a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
                a.v_price, a.n_discount, a.e_transaksi_name, 
                COALESCE(d.i_document, e.i_document, f.i_document, g.i_document, h.i_keluar_qc, i.i_document, j.i_document) AS i_document,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN a.f_out = FALSE THEN 'Saldo Masuk'
                    WHEN a.f_out = TRUE THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                a.d_entry,
                a.n_qty,
                COALESCE(ii.e_folder, '') AS e_folder
            FROM produksi.tm_mutasi_hpp_product a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_unit_packing d ON a.e_table_name = 'tm_masuk_unit_packing' AND d.id = a.id_document
            LEFT JOIN tm_masuk_unitpengadaan e ON a.e_table_name = 'tm_masuk_unitpengadaan' AND e.id = a.id_document
            LEFT JOIN tm_masuk_retur_wip f ON a.e_table_name = 'tm_masuk_retur_wip' AND f.id = a.id_document
            LEFT JOIN tm_masuk_makloon_packing g ON a.e_table_name = 'tm_masuk_makloon_packing' AND g.id = a.id_document
            LEFT JOIN tm_keluar_qc h ON a.e_table_name = 'tm_keluar_qc' AND h.id = a.id_document
            LEFT JOIN tm_retur_produksi_gdjd i ON a.e_table_name = 'tm_retur_produksi_gdjd' AND i.id = a.id_document
            LEFT JOIN tm_keluar_makloon_packing j ON a.e_table_name = 'tm_keluar_makloon_packing' AND j.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) ii ON ii.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company 
                AND a.i_type = '$this->i_type_group' 
                AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
            ORDER BY a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_product, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name,
            COALESCE(d.i_document, e.i_document, f.i_document, g.i_document, h.i_keluar_qc, i.i_document, j.i_document) AS i_document,
            a.e_label, a.d_entry, a.n_qty,  COALESCE(ii.e_folder, '') AS e_folder 
            from cte a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_unit_packing d ON a.e_table_name = 'tm_masuk_unit_packing' AND d.id = a.id_document
            LEFT JOIN tm_masuk_unitpengadaan e ON a.e_table_name = 'tm_masuk_unitpengadaan' AND e.id = a.id_document
            LEFT JOIN tm_masuk_retur_wip f ON a.e_table_name = 'tm_masuk_retur_wip' AND f.id = a.id_document
            LEFT JOIN tm_masuk_makloon_packing g ON a.e_table_name = 'tm_masuk_makloon_packing' AND g.id = a.id_document
            LEFT JOIN tm_keluar_qc h ON a.e_table_name = 'tm_keluar_qc' AND h.id = a.id_document
            LEFT JOIN tm_retur_produksi_gdjd i ON a.e_table_name = 'tm_retur_produksi_gdjd' AND i.id = a.id_document
            LEFT JOIN tm_keluar_makloon_packing j ON a.e_table_name = 'tm_keluar_makloon_packing' AND j.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) ii ON ii.e_database = a.e_table_name
        SQL;

        return $sql_new;
    }

    private function sql_mutasi_gudang_jadi()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
                WITH saldo AS (
                    SELECT
                        id_company,
                        i_type,
                        i_periode,
                        0 AS id_document,
                        'tm_mutasi_saldo_awal_hpp_product' AS e_table_name,
                        'SALDO AWAL' AS e_transaksi_name,
                        FALSE AS f_out,
                        d_entry,
                        id_product AS id_product_master,
                        v_price,
                        n_discount,
                        n_saldo_awal AS n_qty
                    FROM tm_mutasi_saldo_awal_hpp_product
                    WHERE id_company = $this->id_company AND i_periode = '10' AND i_type IN ('04')	
                    UNION ALL	
                    SELECT 
                        d.id_company,
                        e.i_type,
                        to_char(d.d_document, 'yyyymm') AS i_periode,
                        d.id AS id_document,
                        'tm_btb' AS e_table_name,
                        'MASUK GUDANG JADI' AS e_transaksi_name,
                        FALSE AS f_out,
                        concat(d.d_document, ' ', to_char(COALESCE (d.d_document, d.d_entry), 'HH24:MI:SS.MS'))::timestamp AS d_entry,
                        m.id AS id_product,
                        p.v_price,
                        COALESCE (p.n_discount, 0) AS n_disc,
                        0 AS n_qty
                    FROM tm_masuk_gudang_jadi d
                    INNER JOIN tm_masuk_gudang_jadi_item c ON (c.id_document = d.id)
                    INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                    INNER JOIN tr_product_base m ON m.id = c.id_product_base
                    LEFT JOIN tm_mutasi_hpp_product p ON p.id_document = d.id AND p.e_table_name = 'tm_masuk_gudang_jadi'
                    WHERE d.id_company = $this->id_company
                        AND to_char(d_document, 'YYYYMM') = '202510' 
                        AND e.i_type IN ('04')
                )
                , mutasi AS (
                SELECT id_company, 0 AS id_document, '$this->tm_mutasi_saldo_awal_product' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_product AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM $this->tm_mutasi_saldo_awal_product 
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                /** transaksi masuk */
                SELECT id_company, id_document, 'tm_masuk_gudang_jadi' AS e_table_name, 'Terima Dari Packing' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_gudang_jadi a
                    INNER JOIN tm_masuk_gudang_jadi_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tm_keluar_qc d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian e ON e.i_bagian = d.i_bagian AND e.id_company = d.id_company
                    INNER JOIN tr_type f ON f.i_type = e.i_type
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_document_reff AND m.e_table_name = 'tm_keluar_qc' AND m.id_product = b.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND f.i_group = '$this->I_TYPE_UNIT_PACKING'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                /* COMMENT: alur transaksi searah dulu
                UNION ALL
                SELECT id_company, id_document, 'tm_masuk_gudang_jadi' AS e_table_name, 'Terima Dari Finishing' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_gudang_jadi a
                    INNER JOIN tm_masuk_gudang_jadi_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tm_keluar_qc d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian e ON e.i_bagian = d.i_bagian AND e.id_company = d.id_company
                    INNER JOIN tr_type f ON f.i_type = e.i_type
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_document_reff AND m.e_table_name = 'tm_keluar_qc' AND m.id_product = b.id_product_base
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND f.i_group = '$this->I_TYPE_FINISHING'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT id_company, id_document, 'tm_bbm_retur' AS e_table_name, 'Retur Toko/Distributor' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product AS id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_bbm_retur a
                    INNER JOIN tm_bbm_retur_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_referensi AND m.e_table_name = 'tm_retur_penjualan' AND m.id_product = b.id_product
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT id_company, id_document, 'tm_btb_distributor' AS e_table_name, 'Dari Pembelian' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product AS id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_btb_distributor a
                    INNER JOIN tm_btb_distributor_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = b.id_op_distributor AND m.e_table_name = 'tm_opbb_distributor' AND m.id_product = b.id_product
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT id_company, id_document, 'tm_pb' AS e_table_name, 'Retur Cabang' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(v.v_price, a.v_price -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product AS id_product_base, b.v_price, sum(b.n_receive) AS n_qty
                    FROM tm_pb a
                    INNER JOIN tm_pb_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian_receive
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = a.id_product_base AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = '$this->I_TYPE_GUDANG_JADI'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v on true
                UNION ALL
                SELECT id_company, id_document, 'tm_konversi_stock' AS e_table_name, 'Konversi Stock' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(v.v_price, a.v_price, -1) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry,
                        a.id_product_base AS id_product_base, 0 AS v_price, sum(a.n_quantity) AS n_qty
                    FROM tm_konversi_stock a
                    WHERE id_company = $this->id_company
                        AND id_jenis_konversi = 2 /* Banyak Barang Ke 1 */
                        AND i_status = '6'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1,2,3,4,5,6
                    UNION ALL 
                    SELECT b.id_company, b.d_document, b.id AS id_document, (b.d_document::date + coalesce(b.d_update, b.d_entry)::time) AS d_entry, 
                        a.id_product_base_item AS id_product_base, 0 AS v_price, sum(a.n_quantity) AS n_qty
                    FROM tm_konversi_stock_item a
                    INNER JOIN tm_konversi_stock b ON b.id = a.id_document
                    WHERE id_company = $this->id_company
                        AND id_jenis_konversi = 1 /* 1 Barang Ke Banyak */
                        AND b.i_status = '6'
                        AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = a.id_product_base 
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = '$this->I_TYPE_GUDANG_JADI'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v on true 
                */
                /** transaksi masuk */
                UNION ALL
                /** transaksi keluar */
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_sj' AS e_table_name, 'Pelanggan' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON b.id_document = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                /* COMMENT: alur transaksi searah dulu
                *
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_retur_produksi_gdjd' AS e_table_name, 'Retur Packing' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_retur_produksi_gdjd a
                INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_retur_pembelian_distributor' AS e_table_name, 'Retur Supplier' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_retur_pembelian_distributor a
                INNER JOIN tm_retur_pembelian_distributor_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_sjp' AS e_table_name, 'Kirim Cabang' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_sjp a
                INNER JOIN tm_sjp_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.id = a.id_bagian
                WHERE a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_konversi_stock' AS e_table_name, 'Konversi Stock' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    a.id_product_base, sum(n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_konversi_stock a
                WHERE id_company = $this->id_company
                    AND id_jenis_konversi = 1
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL 
                SELECT b.id_company AS id_company, b.id AS id_document, 'tm_konversi_stock' AS e_table_name, 'Konversi Stock' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(b.d_update, b.d_entry)::time) AS d_entry, 
                    a.id_product_base_item AS id_product_base, sum(a.n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_konversi_stock_item a
                INNER JOIN tm_konversi_stock b ON b.id = a.id_document
                WHERE id_jenis_konversi = 2
                    AND b.id_company = $this->id_company
                    AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    AND b.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7
                */
            )
            ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_product' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false
            )
            , stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                FROM mutasi 
                WHERE f_out = true
            )
            , allocation AS (
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
            )
            , delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_product
                WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            )
            , insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_product(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_product, v_price, n_discount, n_qty)
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty 
                FROM stock_in
                UNION ALL
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated 
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            )
            , delete_next_saldo AS (
                DELETE FROM $this->tm_mutasi_saldo_awal_product WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            )
            , insert_next_saldo AS (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_product( id_company, i_type, i_periode, id_product, d_entry, v_price, n_discount, n_saldo_awal)
                SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                FROM (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x , 
                lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                WHERE sahir > 0
                returning 4
            )
            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 asc
        SQL;

        return $sql;
    }

    private function sql_view_gudang_jadi()
    {
        $sql = <<<SQL
            SELECT a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount, 
                sawal, 
                masuk_gudang_jadi_packing, masuk_gudang_jadi_finishing, bbm_retur, btb_distributor, pb, konversi_stock_in,
                sj, retur_gudang_jadi, retur_pembelian, sjp, konversi_stock_out,
                (sawal + masuk_gudang_jadi_packing + masuk_gudang_jadi_finishing + bbm_retur + btb_distributor + pb + konversi_stock_in) 
                - (sj + retur_gudang_jadi + retur_pembelian + sjp + konversi_stock_out) AS sahir 
            FROM (
                    SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(
                        SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product')
                        ,0
                    ) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Packing'), 0) AS masuk_gudang_jadi_packing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Finishing'), 0) AS masuk_gudang_jadi_finishing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur'),0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb_distributor'),0) AS btb_distributor,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_pb'),0) AS pb,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 'f'),0) AS konversi_stock_in,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj'),0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS retur_gudang_jadi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_pembelian_distributor'),0) AS retur_pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sjp'),0) AS sjp,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 't'),0) AS konversi_stock_out
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_product, v_price, n_discount
            ) AS a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                SELECT 
                    a.id_product,
                    v_price,
                    n_discount, 
                    sawal,
                    masuk_gudang_jadi_packing,
                    masuk_gudang_jadi_finishing,
                    bbm_retur,
                    btb_distributor,
                    pb,
                    konversi_stock_in,
                    sj,
                    retur_gudang_jadi,
                    retur_pembelian,
                    sjp,
                    konversi_stock_out,
                    d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Packing'), 0) AS masuk_gudang_jadi_packing,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Finishing'), 0) AS masuk_gudang_jadi_finishing,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur'),0) AS bbm_retur,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb_distributor'),0) AS btb_distributor,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_pb'),0) AS pb,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 'f'),0) AS konversi_stock_in,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj'),0) AS sj,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS retur_gudang_jadi,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_pembelian_distributor'),0) AS retur_pembelian,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sjp'),0) AS sjp,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 't'),0) AS konversi_stock_out
                        FROM produksi.tm_mutasi_hpp_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_product, v_price, n_discount
                ) AS a
                union all
                select
                    a.id_product,
                    v_price,
                    n_discount,
                    (sawal + masuk_gudang_jadi_packing + masuk_gudang_jadi_finishing + bbm_retur + btb_distributor + pb + konversi_stock_in) 
                    - (sj + retur_gudang_jadi + retur_pembelian + sjp + konversi_stock_out) AS sawal,
                    0 as masuk_gudang_jadi_packing,
                    0 as masuk_gudang_jadi_finishing,
                    0 as bbm_retur,
                    0 as btb_distributor,
                    0 as pb,
                    0 as konversi_stock_in,
                    0 as sj,
                    0 as retur_gudang_jadi,
                    0 as retur_pembelian,
                    0 as sjp,
                    0 as konversi_stock_out,
                    d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Packing'), 0) AS masuk_gudang_jadi_packing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Finishing'), 0) AS masuk_gudang_jadi_finishing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur'),0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb_distributor'),0) AS btb_distributor,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_pb'),0) AS pb,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 'f'),0) AS konversi_stock_in,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj'),0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS retur_gudang_jadi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_pembelian_distributor'),0) AS retur_pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sjp'),0) AS sjp,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 't'),0) AS konversi_stock_out
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                    GROUP by id_product, v_price, n_discount
                ) as a
            ) select
                a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount,
                sum(sawal) as sawal,
                sum(masuk_gudang_jadi_packing) as masuk_gudang_jadi_packing,
                sum(masuk_gudang_jadi_finishing) as masuk_gudang_jadi_finishing,
                sum(bbm_retur) as bbm_retur,
                sum(btb_distributor) as btb_distributor,
                sum(pb) as pb,
                sum(konversi_stock_in) as konversi_stock_in,
                sum(sj) as sj,
                sum(retur_gudang_jadi) as retur_gudang_jadi,
                sum(retur_pembelian) as retur_pembelian,
                sum(sjp) as sjp,
                sum(konversi_stock_out) as konversi_stock_out,
                (sum(sawal) + sum(masuk_gudang_jadi_packing) + sum(masuk_gudang_jadi_finishing) + sum(bbm_retur) + sum(btb_distributor) + sum(pb) + sum(konversi_stock_in)) 
                - (sum(sj) + sum(retur_gudang_jadi) + sum(retur_pembelian) + sum(sjp) + sum(konversi_stock_out)) AS sahir 
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8,a.d_entry
            ORDER BY b.i_product_base , a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_gudang_jadi($id_product, $v_price, $n_discount = 0)
    {
        $sql = <<<SQL
            SELECT 
                a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
                a.v_price, a.n_discount, a.e_transaksi_name, 
                COALESCE(d.i_document, e.i_document, f.i_document, g.i_document, h.i_document, i.i_document, j.i_document, k.i_document, l.i_document) AS i_document,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN a.f_out = FALSE THEN 'Saldo Masuk'
                    WHEN a.f_out = TRUE THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                a.d_entry,
                a.n_qty,
                COALESCE(m.e_folder, '') AS e_folder
            FROM produksi.tm_mutasi_hpp_product a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_gudang_jadi d ON a.e_table_name = 'tm_masuk_gudang_jadi' AND d.id = a.id_document
            LEFT JOIN tm_bbm_retur e ON a.e_table_name = 'tm_bbm_retur' AND e.id = a.id_document
            LEFT JOIN tm_btb_distributor f ON a.e_table_name = 'tm_btb_distributor' AND f.id = a.id_document
            LEFT JOIN tm_pb g ON a.e_table_name = 'tm_pb' AND g.id = a.id_document
            LEFT JOIN tm_konversi_stock h ON a.e_table_name = 'tm_konversi_stock' AND h.id = a.id_document
            LEFT JOIN tm_sj i ON a.e_table_name = 'tm_sj' AND i.id = a.id_document
            LEFT JOIN tm_retur_produksi_gdjd j ON a.e_table_name = 'tm_retur_produksi_gdjd' AND j.id = a.id_document
            LEFT JOIN tm_retur_pembelian_distributor k ON a.e_table_name = 'tm_retur_pembelian_distributor' AND k.id = a.id_document
            LEFT JOIN tm_sjp l ON a.e_table_name = 'tm_sjp' AND l.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) m ON m.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company 
                AND a.i_type = '$this->i_type_group' 
                AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
            ORDER BY a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_product, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name, 
            COALESCE(d.i_document, e.i_document, f.i_document, g.i_document, h.i_document, i.i_document, j.i_document, k.i_document, l.i_document) AS i_document,
            a.e_label, a.d_entry, a.n_qty, COALESCE(m.e_folder, '') AS e_folder
            from cte a 
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_gudang_jadi d ON a.e_table_name = 'tm_masuk_gudang_jadi' AND d.id = a.id_document
            LEFT JOIN tm_bbm_retur e ON a.e_table_name = 'tm_bbm_retur' AND e.id = a.id_document
            LEFT JOIN tm_btb_distributor f ON a.e_table_name = 'tm_btb_distributor' AND f.id = a.id_document
            LEFT JOIN tm_pb g ON a.e_table_name = 'tm_pb' AND g.id = a.id_document
            LEFT JOIN tm_konversi_stock h ON a.e_table_name = 'tm_konversi_stock' AND h.id = a.id_document
            LEFT JOIN tm_sj i ON a.e_table_name = 'tm_sj' AND i.id = a.id_document
            LEFT JOIN tm_retur_produksi_gdjd j ON a.e_table_name = 'tm_retur_produksi_gdjd' AND j.id = a.id_document
            LEFT JOIN tm_retur_pembelian_distributor k ON a.e_table_name = 'tm_retur_pembelian_distributor' AND k.id = a.id_document
            LEFT JOIN tm_sjp l ON a.e_table_name = 'tm_sjp' AND l.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) m ON m.e_database = a.e_table_name
            ORDER BY a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_mutasi_gudang_bahan_baku_pembantu()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
                WITH saldo AS (
                    SELECT id_company, i_type, i_periode, 0 AS id_document, '$this->tm_mutasi_saldo_awal_material' AS e_table_name, 'SALDO AWAL' AS e_transaksi_name,
                        false AS f_out, d_entry, id_material AS id_product_master, v_price, 0 AS n_disc, n_saldo_awal AS n_qty 
                    FROM $this->tm_mutasi_saldo_awal_material 
                    WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type IN ('$this->i_type_group')
                    UNION ALL
                    /* TODO: check ulang query karena lama banget 
                    *
                    SELECT a.id_company, e.i_type, to_char(COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb), 'yyyymm') AS i_periode, 
                        d.id AS id_document, 'tm_btb' AS e_table_name, 'MASUK DARI PEMBELIAN' AS e_transaksi_name, FALSE AS f_out, concat(COALESCE(a.d_faktur_supplier, d.d_sj_supplier,a.d_nota, d.d_btb),' ',to_char(COALESCE (a.d_entry,d.d_entry),'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                        m.id AS id_product, v_harga_fix AS v_price, COALESCE (b.n_diskon,0) AS n_disc, 0 AS n_qty
                    FROM tm_btb d
                    INNER JOIN tm_btb_item c ON (c.id_btb = d.id)
                    INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                    INNER JOIN tr_material m ON (m.i_material = c.i_material AND c.id_company = m.id_company)
                    LEFT JOIN tm_notabtb a ON (d.id = c.id_btb AND d.i_status = '6')
                    LEFT JOIN tm_notabtb_item b ON (b.id_btb = c.id_btb AND b.i_material = c.i_material),
                    LATERAL (
                        SELECT COALESCE (b.n_quantity,c.n_quantity_eks,0) + COALESCE (b.n_toleransi, c.n_toleransi,0) AS n_quantity_beli
                    ) n1,
                    LATERAL (
                        SELECT
                        COALESCE (CASE WHEN e_operator = '/' THEN n_quantity_beli * n_faktor  
                        ELSE n_quantity_beli / NULLIF (n_faktor,0)
                        END,0) AS n_quantity_fix, 
                        COALESCE (CASE WHEN e_operator = '/' THEN COALESCE(v_price_manual, c.v_price) / NULLIF (n_faktor,0)  
                        ELSE COALESCE(v_price_manual, c.v_price) * NULLIF (n_faktor,0)
                        END,0) AS v_harga_fix
                    ) n2
                    WHERE a.id_company = $this->id_company
                        AND coalesce(d.i_status, a.i_status) IN ('6','11','12')
                        /* AND a.i_status IN ('6','11','12') */
                        AND COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb) BETWEEN '$dfrom' AND '$dto'
                        /* AND a.d_nota BETWEEN '$dfrom' AND '$dto' */
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                    */
                    /* alternatif perbaikan */
                    SELECT d.id_company, e.i_type, to_char(COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb), 'yyyymm') AS i_periode, 
                        d.id AS id_document, 'tm_btb' AS e_table_name, 'MASUK DARI PEMBELIAN' AS e_transaksi_name, FALSE AS f_out, concat(COALESCE(a.d_faktur_supplier, d.d_sj_supplier,a.d_nota, d.d_btb),' ',to_char(COALESCE (a.d_entry,d.d_entry),'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                        m.id AS id_product, v_harga_fix, COALESCE (b.n_diskon,0) AS n_disc, 0 AS n_qty
                    FROM tm_btb d
                    INNER JOIN tm_btb_item c ON (c.id_btb = d.id)
                    INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                    INNER JOIN tr_material m ON (m.i_material = c.i_material AND c.id_company = m.id_company)
                    LEFT JOIN tm_notabtb_item b ON (b.id_btb = c.id_btb AND b.i_material = c.i_material)
                    LEFT JOIN tm_notabtb a ON (a.id = b.id_nota AND d.i_status = '6'),
                    LATERAL (
                        SELECT COALESCE (
                                    CASE 
                                        WHEN e_operator = '/' THEN COALESCE(v_price_manual, c.v_price) / NULLIF (n_faktor,0)  
                                        ELSE COALESCE(v_price_manual, c.v_price) * NULLIF (n_faktor,0)
                                    END
                                ,0) AS v_harga_fix
                    ) n2
                    WHERE d.id_company = $this->id_company
                        AND coalesce(d.i_status, a.i_status) IN ('6','11','12')
                        AND COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb) BETWEEN '$dfrom' AND '$dto' 
                ), masuk AS (
                    /** dari pembelian */
                    /* SELECT d.id_company, e.i_type, to_char(COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb), 'yyyymm') AS i_periode, 
                        d.id AS id_document, 'tm_btb' AS e_table_name, 'MASUK DARI PEMBELIAN' AS e_transaksi_name, FALSE AS f_out, concat(COALESCE(a.d_faktur_supplier, d.d_sj_supplier,a.d_nota, d.d_btb),' ',to_char(COALESCE (a.d_entry,d.d_entry),'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                        m.id AS id_product, v_harga_fix AS v_price, COALESCE (b.n_diskon,0) AS n_disc, sum(n_quantity_fix) AS n_qty
                    FROM tm_btb d
                    INNER JOIN tm_btb_item c ON (c.id_btb = d.id)
                    INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                    INNER JOIN tr_material m ON (m.i_material = c.i_material AND c.id_company = m.id_company)
                    LEFT JOIN tm_notabtb_item b ON (b.id_btb = c.id_btb AND b.i_material = c.i_material)
                    LEFT JOIN tm_notabtb a ON (d.id = b.id_nota AND d.i_status = '6'),
                    LATERAL (
                        SELECT COALESCE (b.n_quantity,c.n_quantity_eks,0) + COALESCE (b.n_toleransi, c.n_toleransi,0) AS n_quantity_beli
                    ) n1,
                    LATERAL (
                        SELECT COALESCE (
                                    CASE WHEN e_operator = '/' THEN n_quantity_beli * n_faktor  
                                        ELSE n_quantity_beli / NULLIF (n_faktor,0)
                                    END
                                ,0) AS n_quantity_fix,
                                COALESCE (CASE WHEN e_operator = '/' THEN COALESCE(v_price_manual, c.v_price) / NULLIF (n_faktor,0)  
                                        ELSE COALESCE(v_price_manual, c.v_price) * NULLIF (n_faktor,0)
                                    END
                                ,0) AS v_harga_fix
                    ) n2
                    WHERE d.id_company = $this->id_company 
                        AND coalesce(d.i_status, a.i_status) IN ('6','11','12')
                        AND COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb) BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11 */
                    SELECT d.id_company, e.i_type, to_char(COALESCE(a.d_faktur_supplier, d.d_sj_supplier, a.d_nota, d.d_btb), 'yyyymm') AS i_periode, 
                        d.id AS id_document, 'tm_btb' AS e_table_name, 'MASUK DARI PEMBELIAN' AS e_transaksi_name, FALSE AS f_out, concat(COALESCE(a.d_faktur_supplier, d.d_sj_supplier,a.d_nota, d.d_btb),' ',to_char(COALESCE (a.d_entry,d.d_entry),'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                        m.id AS id_product, 
                        COALESCE(
                            CASE
                                WHEN e_operator = '/'
                                THEN COALESCE(v_price_manual, c.v_price) / NULLIF(n_faktor,0)
                                ELSE COALESCE(v_price_manual, c.v_price) * NULLIF(n_faktor,0)
                            END
                        ,0) AS v_price,	
                        COALESCE (b.n_diskon,0) AS n_disc, 
                        SUM(
                            COALESCE(
                                CASE 
                                    WHEN e_operator = '/'
                                    THEN (
                                        (COALESCE(b.n_quantity,c.n_quantity_eks,0)
                                        + COALESCE(b.n_toleransi,c.n_toleransi,0))
                                        * n_faktor
                                    )
                                    ELSE (
                                        (COALESCE(b.n_quantity,c.n_quantity_eks,0)
                                        + COALESCE(b.n_toleransi,c.n_toleransi,0))
                                        / NULLIF(n_faktor,0)
                                    )
                                END
                            ,0)
                        ) AS n_qty
                    FROM tm_btb d
                    INNER JOIN tm_btb_item c ON (c.id_btb = d.id)
                    INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                    INNER JOIN tr_material m ON (m.i_material = c.i_material AND c.id_company = m.id_company)
                    LEFT JOIN tm_notabtb_item b ON (b.id_btb = c.id_btb AND b.i_material = c.i_material)
                    LEFT JOIN tm_notabtb a ON (d.id = b.id_nota AND d.i_status = '6')
                    WHERE d.id_company = $this->id_company
                        AND coalesce(d.i_status, a.i_status) IN ('6','11','12')
                        AND (
                            a.d_faktur_supplier BETWEEN '$dfrom' AND '$dto'
                            OR d.d_sj_supplier BETWEEN '$dfrom' AND '$dto'
                            OR a.d_nota BETWEEN '$dfrom' AND '$dto'
                            OR d.d_btb BETWEEN '$dfrom' AND '$dto'
                        )    
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                    /** end dari pembelian */
                    /* COMMENT: alur transaksi searah dulu
                    *
                    UNION ALL
                    /** Start SJ Masuk Makloon **/
                    SELECT a.id_company, e.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_masuk_makloon' AS e_table_name, 
                    'MASUK MAKLOON' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                    b.id_material AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_quantity
                    FROM produksi.tm_masuk_makloon a
                    INNER JOIN produksi.tm_masuk_makloon_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tm_keluar_makloon bb on bb.id = b.id_document_reff
                    INNER JOIN produksi.tr_bagian e ON e.i_bagian = a.i_bagian AND e.id_company = a.id_company
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = b.id_material AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = e.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' AND bb.f_jasa = 'f'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.id_type_makloon IS NOT NULL
                    /** End SJ Masuk Makloon **/    
                    UNION ALL     
                    /** Start Masuk Proses internal **/
                    SELECT a.id_company, e.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_masuk_makloon' AS e_table_name, 
                    'MASUK PROSES INTERNAL' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                    b.id_material AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_quantity 
                    FROM produksi.tm_masuk_makloon a
                    INNER JOIN produksi.tm_masuk_makloon_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tm_keluar_makloon bb on bb.id = b.id_document_reff
                    INNER JOIN produksi.tr_bagian e ON e.i_bagian = a.i_bagian AND e.id_company = a.id_company
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = b.id_material AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = e.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' AND bb.f_jasa = 'f'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND (a.id_type_makloon IS NULL OR a.id_supplier IS NULL)
                    /** End Masuk Proses Internal **/		
                    UNION ALL     
                    /** Start Masuk Dari Gudang Lain **/
                    SELECT a.id_company, e.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_masuk_material' AS e_table_name, 
                    'MASUK DARI GUDANG LAIN' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_quantity 
                    FROM produksi.tm_masuk_material a
                    INNER JOIN produksi.tm_masuk_material_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tr_bagian e ON e.i_bagian = a.i_bagian AND e.id_company = a.id_company
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = b.id_material AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = e.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** End Masuk Dari Gudang Lain **/    
                    UNION ALL    
                    /* Start Penerimaan Retur Penjualan */	
                    SELECT a.id_company, e.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_bbm_retur' AS e_table_name, 
                    'MASUK DARI RETUR PENJUALAN' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    d.id AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_quantity 
                    FROM produksi.tm_bbm_retur a
                    INNER JOIN produksi.tm_bbm_retur_item b ON b.id_document = a.id 
                    INNER JOIN produksi.tm_retur_penjualan_item bb ON (bb.id_document = b.id_referensi AND b.id_product = bb.id_product1)
                    INNER JOIN produksi.tm_nota_penjualan cc ON (cc.id = bb.id_referensi)
                    INNER JOIN produksi.tr_product_base c ON c.id = b.id_product 
                    INNER JOIN produksi.tr_material d ON d.id = c.id_material_jual 
                    INNER JOIN produksi.tr_bagian e ON (e.i_bagian = a.i_bagian AND e.id_company = a.id_company)
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = d.id AND concat(cc.d_document,' ',to_char(cc.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = e.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'	
                    /* End Penerimaan Retur Penjualan */
                    UNION ALL	
                    /** Start masuk dari penerimaan Grey */	
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_penerimaan_dari_grey' AS e_table_name, 
                    'MASUK DARI TEKSTIL' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_quantity 
                    FROM produksi.tm_penerimaan_dari_grey a
                    INNER JOIN produksi.tm_penerimaan_dari_grey_item b ON b.id_document = a.id
                    INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = b.id_material AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = c.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' AND c.i_type = '01'
                    /** End masuk dari penerimaan Grey */		
                    UNION ALL	
                    /** Start masuk dari retur Pengadaan dan Finishing */	
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_masuk_retur_gudang' AS e_table_name, 
                    'MASUK DARI RETUR' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_qty_terima AS n_quantity 
                    FROM produksi.tm_masuk_retur_gudang a
                    INNER JOIN produksi.tm_masuk_retur_gudang_item b ON b.id_retur_masuk = a.id
                    INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = b.id_material AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = c.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** End masuk dari penerimaan Pengadaan dan Finishing  */	
                    UNION ALL	
                    /** Start Masuk Konversi Material Ke Barcode **/
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_konv_barcode_material' AS e_table_name, 
                    'MASUK KONVERSI' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_qty AS n_quantity 
                    FROM produksi.tm_konv_barcode_material a
                    inner join produksi.tm_konv_barcode_material_item b on a.id = b.id_header
                    inner join produksi.tr_bagian c on (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = b.id_material AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = c.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** End Masuk Konversi Material Ke Barcode **/		
                    UNION ALL	
                    /** Start masuk penerimaan retur dari cutting **/
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_terima_retur_cutting' AS e_table_name, 
                    'MASUK DARI CUTTING' AS e_transaksi_name, FALSE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, -1) AS v_price, 0 AS n_disc, b.n_quantity_terima AS n_quantity
                    FROM produksi.tm_terima_retur_cutting a
                    inner join produksi.tm_terima_retur_cutting_item b on a.id = b.id_document 
                    inner join produksi.tr_bagian c on (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                    LEFT JOIN lateral (
                        SELECT DISTINCT ON (x.id_product_master) id_material, x.v_price 
                        FROM saldo x
                        WHERE x.id_product_master = b.id_material AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = c.i_type
                        ORDER BY id_product_master, d_entry DESC
                    ) AS v on true 
                    WHERE a.id_company = $this->id_company AND a.i_status = '6'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** End masuk penerimaan retur dari cutting **/
                    */
                ), keluar AS (
                    /* COMMENT: alur transaksi searah dulu
                    *
                    /** Start Retur Pembelian **/
                    SELECT a.id_company, c.i_type, to_char(a.d_retur, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_retur_belibahanbaku' AS e_table_name, 
                    'RETUR KE SUPPLIER' AS e_transaksi_name, TRUE AS f_out, concat(a.d_retur,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    m.id AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_quantity
                    FROM produksi.tm_retur_belibahanbaku a
                    INNER JOIN produksi.tm_retur_belibahanbaku_item b ON (b.id_retur_beli = a.id)
                    INNER JOIN produksi.tr_material m ON (m.i_material = b.i_material AND b.id_company = m.id_company)
                    INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' 
                        AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                    /* End Retur Pembelian */
                    UNION ALL                    
                    /* Start SJ Keluar Makloon */
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_keluar_makloon' AS e_table_name, 
                    'KELUAR MAKLOON' AS e_transaksi_name, TRUE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material_keluar AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_quantity_keluar AS n_quantity
                    FROM produksi.tm_keluar_makloon a
                    INNER JOIN produksi.tm_sj_makloon_keluar_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    WHERE a.id_company = $this->id_company AND a.f_jasa = 'f'
                        AND a.i_status = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.id_type_makloon IS NOT NULL
                        AND b.id_material_keluar IS NOT NULL 
                    /* End SJ Keluar Makloon */
                    UNION ALL	
                    /* Start SJ Keluar Proses */
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_keluar_makloon' AS e_table_name, 
                    'KELUAR INTERNAL PROSES' AS e_transaksi_name, TRUE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material_keluar AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_quantity_keluar AS n_quantity
                    FROM produksi.tm_keluar_makloon a
                    INNER JOIN produksi.tm_sj_makloon_keluar_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    WHERE a.id_company = $this->id_company AND a.f_jasa = 'f'
                        AND a.i_status = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.id_type_makloon IS NULL
                        AND b.id_material_keluar IS NOT NULL 
                    /* End SJ Keluar Proses */	
                    UNION ALL	
                    */
                    /* Start STB Material */
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_stb_material' AS e_table_name, 
                    'KELUAR KE GUDANG LAIN' AS e_transaksi_name, TRUE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_quantity AS n_quantity
                    FROM produksi.tm_stb_material a
                    INNER JOIN produksi.tm_stb_material_item b ON (b.id_document = a.id)
                    INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    WHERE a.id_company = $this->id_company AND a.i_status::TEXT = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    /* End STB Material */
                    UNION ALL	
                    /* Start STB Material Cutting */
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_stb_material_cutting_new' AS e_table_name, 
                    'KELUAR KE CUTTING' AS e_transaksi_name, TRUE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    d.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_quantity AS n_quantity
                    FROM produksi.tm_stb_material_cutting_new a
                    INNER JOIN produksi.tm_stb_material_cutting_item_new b ON b.id_document = a.id
                    INNER JOIN produksi.tm_fccutting_material_new d ON d.id = b.id_fccutting_material_new
                    INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    WHERE a.id_company = $this->id_company AND a.i_status::TEXT = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    /* End STB Material Cutting */
                    /* COMMENT: alur transaksi searah dulu
                    UNION ALL	
                    /** SJP Gudang Material */
                    SELECT a.id_company, e.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_sj' AS e_table_name, 
                    'KELUAR KE PELANGGAN' AS e_transaksi_name, TRUE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    d.id AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_quantity AS n_quantity
                    FROM produksi.tm_sj a
                    INNER JOIN produksi.tm_spb ab ON (ab.id = a.id_document_reff)
                    INNER JOIN produksi.tm_sj_item b ON b.id_document = a.id 
                    INNER JOIN produksi.tr_product_base c ON c.id = b.id_product 
                    INNER JOIN produksi.tr_material d ON d.id = c.id_material_jual 
                    INNER JOIN produksi.tr_bagian e ON (e.i_bagian = a.i_bagian AND e.id_company = a.id_company)
                    WHERE a.id_company = $this->id_company AND a.i_status::TEXT = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' AND ab.f_jasa = FALSE
                    /** End SJP Gudang Material */  
                    UNION ALL	
                    /* Konversi Material Ke Barcode */
                    SELECT a.id_company, c.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_konv_barcode_material' AS e_table_name, 
                    'KELUAR KONVERSI' AS e_transaksi_name, TRUE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_qty AS n_quantity
                    FROM produksi.tm_konv_barcode_material a
                    inner join produksi.tm_konv_barcode_material_item b on a.id = b.id_header
                    inner join produksi.tr_bagian c on (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                    WHERE a.id_company = $this->id_company AND a.i_status::TEXT = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /* End Konversi Material Ke Barcode */
                    UNION ALL
                    /* Penggunaan MAterial */
                    SELECT a.id_company, e.i_type, to_char(a.d_document, 'yyyymm') AS i_periode, a.id AS id_document, 'tm_stb_sparepart' AS e_table_name, 
                    'KELUAR PENGGUNAAN MATERIAL' AS e_transaksi_name, TRUE AS f_out, concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, b.n_quantity AS n_quantity
                    FROM produksi.tm_stb_sparepart a
                    INNER JOIN produksi.tm_stb_sparepart_item b ON b.id_document = a.id 
                    INNER JOIN produksi.tr_material d ON d.id = b.id_material
                    INNER JOIN produksi.tr_bagian e ON (e.i_bagian = a.i_bagian AND e.id_company = a.id_company)
                    WHERE a.id_company = $this->id_company AND a.i_status::TEXT = '6' 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    /* End Penggunaan MAterial */
                    */
                ), mutasi AS (
                    SELECT DISTINCT * FROM (
                    SELECT * FROM saldo
                    UNION ALL
                    SELECT * FROM masuk
                    UNION ALL 
                    SELECT * FROM keluar
                    ) a
                ),stock_in AS (
                    SELECT 
                    id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                        ROW_NUMBER() OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                        ) AS fifo_rank,
                        COALESCE(SUM(n_qty) OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                            ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                        ), 0) AS cum_start,
                        SUM(n_qty) OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ) AS cum_end
                    FROM mutasi WHERE f_out = false AND n_qty > 0
                ), stock_out AS (
                    SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                        COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                        SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                    FROM mutasi 
                    WHERE f_out = true
                ), allocation AS (
                    SELECT 
                        i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                        i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out /*,i.cum_start AS cum_start_in, i.cum_end AS cum_end_in,o.cum_start, o.cum_end*/ 
                        ,o.d_entry AS d_entry_out, CASE 
                            WHEN o.id_product_master IS NOT NULL THEN
                                /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                                LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                            ELSE 0 
                        END AS n_qty_allocated
                    FROM stock_in i
                    LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
                ), delete_hpp AS (
                    DELETE FROM produksi.tm_mutasi_hpp_material
                    WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                    RETURNING 1
                ), insert_hpp AS (
                    INSERT INTO produksi.tm_mutasi_hpp_material(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty)
                    SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                    e_transaksi_name, f_out, d_entry, id_product_master, v_price, COALESCE(n_disc, 0) n_disc, n_qty FROM stock_in
                    UNION ALL
                    SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                    d_entry_out, id_product_master, v_price, COALESCE(n_disc, 0) n_disc, sum(n_qty_allocated) AS n_qty_allocated FROM allocation WHERE n_qty_allocated > 0
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                    ON CONFLICT (id_company, i_type, i_periode, id_document, id_material, d_entry, v_price, n_discount) DO NOTHING
                    RETURNING 2
                ), delete_next_saldo AS (
                    DELETE FROM tm_mutasi_saldo_awal_hpp_material WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' 
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                    returning 3
                ), insert_next_saldo AS (
                    INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_material( id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal)
                    SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                    (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (partition by id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                    v_price, COALESCE(n_disc, 0) n_disc, sahir
                    FROM (
                        SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                        FROM allocation
                        GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                        ORDER BY id_company, id_product_master, fifo_rank_final
                    ) AS x , 
                    lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                    WHERE sahir > 0
                    returning 4
                ), delete_harga_cutting AS (
                    DELETE FROM produksi.tr_material_price_hpp
                    WHERE id_company = $this->id_company AND i_type = '07' AND e_periode = '$this->i_periode'
                    RETURNING 5
                ), insert_harga_cutting AS (
                    INSERT INTO produksi.tr_material_price_hpp
                    (id_company, i_type, e_periode, d_transaction, id_material, v_price, n_disc, n_qty)
                    SELECT id_company, '07' AS i_type, to_char(d_entry_out, 'yyyymm') AS e_periode, d_entry_out, id_product_master, v_price, COALESCE(n_disc, 0) n_disc, sum(n_qty_allocated) AS n_qty_allocated
                    FROM allocation WHERE n_qty_allocated > 0 AND e_table_name_out = 'tm_stb_material_cutting_new'
                    GROUP BY 1,3,4,5,6,7
                    ON CONFLICT (id_company, i_type, e_periode, id_material, v_price, d_transaction) DO NOTHING
                    RETURNING 6
                )
                SELECT * FROM delete_hpp
                UNION ALL
                SELECT * FROM insert_hpp
                UNION ALL
                SELECT * FROM delete_next_saldo
                UNION ALL
                SELECT * FROM insert_next_saldo
                UNION ALL
                SELECT * FROM delete_harga_cutting
                UNION ALL
                SELECT * FROM insert_harga_cutting                
                ORDER BY 1 ASC;
        SQL;

        return $sql;
    }

    private function sql_view_gudang_bahan_baku_pembantu()
    {
        $sql = <<<SQL
            SELECT a.id_material, b.i_material, b.e_material_name, c.e_satuan_name, v_price, n_discount, 
                sawal, 
                pembelian,
                masuk_makloon,
                masuk_proses_internal,
                masuk_material,
                bbm_retur,
                penerimaan_grey,
                retur_gudang,
                masuk_konversi,
                masuk_cutting,
                    retur_supplier,
                    keluar_makloon,
                    keluar_internal_proses,
                    stb_material,
                    stb_material_cutting,
                    sj,
                    keluar_konversi,
                    stb_sparepart,
                sawal + (pembelian + masuk_makloon + masuk_proses_internal + masuk_material + bbm_retur + penerimaan_grey + retur_gudang + masuk_konversi + masuk_cutting) 
                - (retur_supplier + keluar_makloon + keluar_internal_proses + stb_material + stb_material_cutting + sj + keluar_konversi + stb_sparepart) 
                AS sahir 
                FROM (
                    SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material'),0) AS sawal,
                    /** masuk */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_notabtb'), 0) AS pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK MAKLOON'), 0) AS masuk_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK PROSES INTERNAL') ,0) AS masuk_proses_internal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material') ,0) AS masuk_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur') ,0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_penerimaan_dari_grey') ,0) AS penerimaan_grey,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_gudang') ,0) AS retur_gudang,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 'f') ,0) AS masuk_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_terima_retur_cutting') ,0) AS masuk_cutting,
                    /** keluar */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_belibahanbaku') ,0) AS retur_supplier,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR MAKLOON') ,0) AS keluar_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR INTERNAL PROSES') ,0) AS keluar_internal_proses,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material') ,0) AS stb_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj') ,0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material_cutting_new') ,0) AS stb_material_cutting,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 't') ,0) AS keluar_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_sparepart') ,0) AS stb_sparepart
                    FROM produksi.tm_mutasi_hpp_material
                    WHERE id_company = $this->id_company 
                        AND i_type = '$this->i_type_group' 
                        /* AND i_periode = '$this->i_periode' */
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_material, v_price, n_discount
                ) AS a
                INNER JOIN tr_material b ON (a.id_material = b.id)
                INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
                ORDER BY b.i_material , a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                SELECT
                    a.id_material, v_price, n_discount, 
                    sawal, 
                    pembelian,
                    masuk_makloon,
                    masuk_proses_internal,
                    masuk_material,
                    bbm_retur,
                    penerimaan_grey,
                    retur_gudang,
                    masuk_konversi,
                    masuk_cutting,
                    retur_supplier,
                    keluar_makloon,
                    keluar_internal_proses,
                    stb_material,
                    sj,
                    stb_material_cutting,
                    keluar_konversi,
                    stb_sparepart,
                    d_entry
                FROM (
                    SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                    /** masuk */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb'), 0) AS pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK MAKLOON'), 0) AS masuk_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK PROSES INTERNAL') ,0) AS masuk_proses_internal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material') ,0) AS masuk_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur') ,0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_penerimaan_dari_grey') ,0) AS penerimaan_grey,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_gudang') ,0) AS retur_gudang,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 'f') ,0) AS masuk_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_terima_retur_cutting') ,0) AS masuk_cutting,
                    /** keluar */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_belibahanbaku') ,0) AS retur_supplier,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR MAKLOON') ,0) AS keluar_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR INTERNAL PROSES') ,0) AS keluar_internal_proses,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material') ,0) AS stb_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj') ,0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material_cutting_new') ,0) AS stb_material_cutting,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 't') ,0) AS keluar_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_sparepart') ,0) AS stb_sparepart
                    FROM produksi.tm_mutasi_hpp_material
                    WHERE id_company = $this->id_company 
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_material, v_price, n_discount
                ) AS a
                union all
                SELECT
                    a.id_material, v_price, n_discount, 
                    sawal + (pembelian + masuk_makloon + masuk_proses_internal + masuk_material + bbm_retur + penerimaan_grey + retur_gudang + masuk_konversi + masuk_cutting) 
                    - (retur_supplier + keluar_makloon + keluar_internal_proses + stb_material + stb_material_cutting + sj + keluar_konversi + stb_sparepart) 
                    AS sahir,  
                    0 as pembelian,
                    0 as masuk_makloon,
                    0 as masuk_proses_internal,
                    0 as masuk_material,
                    0 as bbm_retur,
                    0 as penerimaan_grey,
                    0 as retur_gudang,
                    0 as masuk_konversi,
                    0 as masuk_cutting,
                    0 as retur_supplier,
                    0 as keluar_makloon,
                    0 as keluar_internal_proses,
                    0 as stb_material,
                    0 as stb_material_cutting,
                    0 as sj,
                    0 as keluar_konversi,
                    0 as stb_sparepart,
                    d_entry
                FROM (
                    SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material'),0) AS sawal,
                    /** masuk */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb'), 0) AS pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK MAKLOON'), 0) AS masuk_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK PROSES INTERNAL') ,0) AS masuk_proses_internal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material') ,0) AS masuk_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur') ,0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_penerimaan_dari_grey') ,0) AS penerimaan_grey,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_gudang') ,0) AS retur_gudang,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 'f') ,0) AS masuk_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_terima_retur_cutting') ,0) AS masuk_cutting,
                    /** keluar */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_belibahanbaku') ,0) AS retur_supplier,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR MAKLOON') ,0) AS keluar_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR INTERNAL PROSES') ,0) AS keluar_internal_proses,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material') ,0) AS stb_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj') ,0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material_cutting_new') ,0) AS stb_material_cutting,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 't') ,0) AS keluar_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_sparepart') ,0) AS stb_sparepart
                    FROM produksi.tm_mutasi_hpp_material
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date >= date_trunc('month', '$this->d_from'::date) AND d_entry::date < '$this->d_from'
                    GROUP by id_material, v_price, n_discount
                ) AS a
            ) select a.id_material, b.i_material, b.e_material_name, c.e_satuan_name, v_price, n_discount,
                sum(sawal) as sawal, 
                sum(pembelian) as pembelian,
                sum(masuk_makloon) as masuk_makloon,
                sum(masuk_proses_internal) as masuk_proses_internal,
                sum(masuk_material) as masuk_material,
                sum(bbm_retur) as bbm_retur,
                sum(penerimaan_grey) as penerimaan_grey,
                sum(retur_gudang) as retur_gudang,
                sum(masuk_konversi) as masuk_konversi,
                sum(masuk_cutting) as masuk_cutting,
                sum(retur_supplier) as retur_supplier,
                sum(keluar_makloon) as keluar_makloon,
                sum(keluar_internal_proses) as keluar_internal_proses,
                sum(stb_material) as stb_material,
                sum(sj) as sj,
                sum(stb_material_cutting) as stb_material_cutting,
                sum(keluar_konversi) as keluar_konversi,
                sum(stb_sparepart) as stb_sparepart,
                sum(sawal) + (sum(pembelian) + sum(masuk_makloon) + sum(masuk_proses_internal) + sum(masuk_material) + sum(bbm_retur) + sum(penerimaan_grey) + sum(retur_gudang) + sum(masuk_konversi) + sum(masuk_cutting)) 
                - (sum(retur_supplier) + sum(keluar_makloon) + sum(keluar_internal_proses) + sum(stb_material) + sum(stb_material_cutting) + sum(sj) + sum(keluar_konversi) + sum(stb_sparepart))
                as sahir
            from cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,a.d_entry
            ORDER BY b.i_material , a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_gudang_bahan_baku_pembantu($id_material, $v_price, $n_discount = 0)
    {
        $sql = <<<SQL
            SELECT 
                a.id_material, a.id_document, a.e_table_name, b.i_material, b.e_material_name, c.e_satuan_name,
                a.v_price, a.n_discount, a.e_transaksi_name, 
                COALESCE(cc.i_nota, d.i_document, e.i_document, f.i_document, g.i_document, h.i_document, i.i_document, j.i_document, k.i_retur_beli, l.i_document, m.i_document, n.i_document, o.i_document, p.i_document) AS i_document,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN a.f_out = FALSE THEN 'Saldo Masuk'
                    WHEN a.f_out = TRUE THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                a.d_entry,
                a.n_qty,
                COALESCE(q.e_folder, '') AS e_folder
            FROM produksi.tm_mutasi_hpp_material a
            INNER JOIN tr_material b ON (a.id_material = b.id)            
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_notabtb cc ON a.e_table_name = 'tm_notabtb' AND cc.id = a.id_document
            LEFT JOIN tm_masuk_makloon d ON a.e_table_name = 'tm_masuk_makloon' AND d.id = a.id_document
            LEFT JOIN tm_masuk_material e ON a.e_table_name = 'tm_masuk_material' AND e.id = a.id_document
            LEFT JOIN tm_bbm_retur f ON a.e_table_name = 'tm_bbm_retur' AND f.id = a.id_document
            LEFT JOIN tm_penerimaan_dari_grey g ON a.e_table_name = 'tm_penerimaan_dari_grey' AND g.id = a.id_document
            LEFT JOIN tm_masuk_retur_gudang h ON a.e_table_name = 'tm_masuk_retur_gudang' AND h.id = a.id_document
            LEFT JOIN tm_konv_barcode_material i ON a.e_table_name = 'tm_konv_barcode_material' AND i.id = a.id_document
            LEFT JOIN tm_terima_retur_cutting j ON a.e_table_name = 'tm_terima_retur_cutting' AND j.id = a.id_document
            LEFT JOIN tm_retur_belibahanbaku k ON a.e_table_name = 'tm_retur_belibahanbaku' AND k.id = a.id_document
            LEFT JOIN tm_keluar_makloon l ON a.e_table_name = 'tm_keluar_makloon' AND l.id = a.id_document
            LEFT JOIN tm_stb_material m ON a.e_table_name = 'tm_stb_material' AND m.id = a.id_document
            LEFT JOIN tm_stb_material_cutting_new n ON a.e_table_name = 'tm_stb_material_cutting_new' AND n.id = a.id_document
            LEFT JOIN tm_sj o ON a.e_table_name = 'tm_sj' AND o.id = a.id_document
            LEFT JOIN tm_stb_sparepart p ON a.e_table_name = 'tm_stb_sparepart' AND p.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) q ON q.e_database = a.e_table_name
            WHERE a.id_company = $this->id_company 
                AND a.i_type = '$this->i_type_group' 
                AND a.d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
            AND a.id_material = $id_material AND a.v_price = $v_price AND a.n_discount = $n_discount
            ORDER BY a.d_entry ASC
        SQL;

        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_material, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_material' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_material a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_material = $id_material AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3
                ) select id_material, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_material, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_material
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_material = $id_material AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_material, a.id_document, a.e_table_name, b.i_material, b.e_material_name, c.e_satuan_name,
            a.v_price, a.n_discount, a.e_transaksi_name, 
            COALESCE(cc.i_btb, d.i_document, e.i_document, f.i_document, g.i_document, h.i_document, i.i_document, j.i_document, k.i_retur_beli, l.i_document, m.i_document, n.i_document, o.i_document, p.i_document) AS i_document,
            a. e_label,
            a.d_entry,
            a.n_qty,
            COALESCE(q.e_folder, '') AS e_folder
            from cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)            
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_btb cc ON a.e_table_name = 'tm_btb' AND cc.id = a.id_document
            LEFT JOIN tm_masuk_makloon d ON a.e_table_name = 'tm_masuk_makloon' AND d.id = a.id_document
            LEFT JOIN tm_masuk_material e ON a.e_table_name = 'tm_masuk_material' AND e.id = a.id_document
            LEFT JOIN tm_bbm_retur f ON a.e_table_name = 'tm_bbm_retur' AND f.id = a.id_document
            LEFT JOIN tm_penerimaan_dari_grey g ON a.e_table_name = 'tm_penerimaan_dari_grey' AND g.id = a.id_document
            LEFT JOIN tm_masuk_retur_gudang h ON a.e_table_name = 'tm_masuk_retur_gudang' AND h.id = a.id_document
            LEFT JOIN tm_konv_barcode_material i ON a.e_table_name = 'tm_konv_barcode_material' AND i.id = a.id_document
            LEFT JOIN tm_terima_retur_cutting j ON a.e_table_name = 'tm_terima_retur_cutting' AND j.id = a.id_document
            LEFT JOIN tm_retur_belibahanbaku k ON a.e_table_name = 'tm_retur_belibahanbaku' AND k.id = a.id_document
            LEFT JOIN tm_keluar_makloon l ON a.e_table_name = 'tm_keluar_makloon' AND l.id = a.id_document
            LEFT JOIN tm_stb_material m ON a.e_table_name = 'tm_stb_material' AND m.id = a.id_document
            LEFT JOIN tm_stb_material_cutting_new n ON a.e_table_name = 'tm_stb_material_cutting_new' AND n.id = a.id_document
            LEFT JOIN tm_sj o ON a.e_table_name = 'tm_sj' AND o.id = a.id_document
            LEFT JOIN tm_stb_sparepart p ON a.e_table_name = 'tm_stb_sparepart' AND p.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) q ON q.e_database = a.e_table_name
            ORDER BY a.d_entry ASC
        SQL;

        return $sql_new;
    }
} 
/* End of file Sqlhpp_v3 */

/* 
*
******** Model Class Mmaster diatas coy!
*
*/