<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{
    public $GUDANG_BAHAN_BAKU = '01';
    public $GUDANG_ACC_JAHIT = '02';
    public $GUDANG_ACC_PACKING = '03';
    public $GUDANG_JADI = '04';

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

    public function get_bagian($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, e_type_name
            FROM tr_bagian a
            LEFT JOIN tr_type b ON b.i_type = a.i_type
            WHERE id_company = '$this->id_company' AND a.f_status = TRUE AND f_stok_gudang = TRUE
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

    public function get_bagian_konsinyasi()
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, e_type_name
            FROM tr_bagian a
            LEFT JOIN tr_type b ON b.i_type = a.i_type
            WHERE id_company = '$this->id_company' AND a.f_status = TRUE AND f_stok_gudang = TRUE
            AND f_konsinyasi = TRUE
            AND a.i_type = '04'
            AND i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                    AND username = '$this->username'
                    AND id_company = $this->id_company
            ) ORDER BY 2;"
        );
    }

    public function get_bagian_gudang($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, e_type_name
            FROM tr_bagian a
            LEFT JOIN tr_type b ON b.i_type = a.i_type
            WHERE id_company = '$this->id_company' AND a.f_status = TRUE
            AND a.i_type IN ('$this->GUDANG_BAHAN_BAKU', '$this->GUDANG_ACC_JAHIT', '$this->GUDANG_ACC_PACKING', '$this->GUDANG_JADI', '$this->GUDANG_SPAREPART', '$this->GUDANG_PERLENGKAPAN', '$this->GUDANG_BENANG')
            AND i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                    AND username = '$this->username'
                    AND id_company = $this->id_company
            )
            AND e_bagian_name ILIKE '%$q%' ORDER BY 2;"
        );
    }

    public function data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $i_status, $laporan, $no_limit = true, $i_supplier_group = null, $isupplier = null, $i_type = null)
    {

        $where = '';
        $like = '';
        $and = '';
        $or = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        if ($laporan == 'exp_gudang_jadi') {
            if (strlen($search) > 0) {
                $like = "AND (
                    a.i_product_base ILIKE '%$search%' OR
                    a.e_product_basename ILIKE '%$search%' OR
                    b.e_color_name ILIKE '%$search%' OR
                    e_class_name ILIKE '%$search%'
                ) ";
            }

            /** all gudang jadi untuk CIA */
            $where_tipe_gudang_jadi = '';
            if ($ibagian == 'GDJD00') {
                $ibagian = '';
                $where_tipe_gudang_jadi = "AND c.i_type = '$this->GUDANG_JADI'";
            }

            return $this->db->query(
                "SELECT x.*, a.i_product_base, upper(a.e_product_basename) AS e_product_basename, e_class_name,
                case
                    when e_jenis_bagian isnull then initcap(e_bagian_name)
                    else initcap(e_bagian_name||' - '||coalesce(e_jenis_bagian,''))
                end as e_bagian_name,
                upper(b.e_color_name) AS e_color_name, s.e_remark AS e_size_remark
				from f_mutasi_stock_gudang_jadi_git('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
				INNER JOIN tr_product_base a ON (a.id_company = x.id_company AND a.id = x.id_product_base)
				INNER JOIN tr_color b ON (a.id_company = b.id_company AND a.i_color = b.i_color)
				INNER JOIN tr_class_product cc ON (cc.id = a.id_class_product)
				LEFT JOIN tr_bagian c ON (c.i_bagian = x.i_bagian AND x.id_company=c.id_company)
                LEFT JOIN tr_size s ON s.id = a.id_size
				WHERE x.id_company is not null  AND (a.f_status = TRUE OR (x.n_saldo_awal_total + x.n_masuk_total + x.n_keluar_total + x.n_adjustment + x.n_so_total + x.n_git_penjualan + x.n_git_internal_cabang + x.n_git_internal_pusat) > 0)
                    /* AND a.f_status = 't' */ $where_tipe_gudang_jadi
                $like ORDER BY e_class_name, a.i_product_wip, e_product_basename, e_color_name $paginate;"
            );
        } else if ($laporan == 'exp_gudang_material') {
            if (strlen($search) > 0) {
                $like = "AND (
                    a.i_material ILIKE '%$search%' OR
                    a.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT x.*, a.i_material, upper(a.e_material_name) AS e_material_name,
                CASE WHEN e_jenis_bagian isnull
                    THEN initcap(e_bagian_name)
                    ELSE initcap(e_bagian_name||' - '||coalesce(e_jenis_bagian,''))
                END AS e_bagian_name, b.i_satuan_code, b.e_satuan_name,
                e.i_brand, e.e_brand_name
                FROM tr_material a
                INNER JOIN tr_satuan b ON a.i_satuan_code = b.i_satuan_code AND b.id_company = a.id_company
                INNER JOIN tr_bagian c ON c.i_bagian = '$ibagian' AND a.id_company=c.id_company
                INNER JOIN tr_type d ON d.i_type = c.i_type
                    AND d.i_kode_group_barang = a.i_kode_group_barang /* allow terima material dari gudang lain, jahit -> packing*/
                INNER JOIN f_mutasi_material_git('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status', '') x
                    ON x.id_company = a.id_company AND x.id_material = a.id
                LEFT JOIN tr_brand e on e.i_brand = a.i_brand and e.id_company = a.id_company
                WHERE a.id_company = '$this->id_company' AND (a.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk_total + x.n_keluar_total + x.n_adjustment + x.n_so + x.n_git_penjualan + x.n_git_internal) > 0)
                /* tampilkan semua material by tipe secara default dan yg bukan tipe nya jika ada nilai masuk / keluar */
                /* AND (d.i_kode_group_barang = a.i_kode_group_barang OR x.n_masuk_total > 0 OR x.n_keluar_total > 0) */ $where $like
                ORDER BY a.i_material, e_material_name $paginate;"
            );
        } else if ($laporan == 'exp_gudang_benang') {
            $sql = <<<SQL
                SELECT x.*, a.i_material, upper(a.e_material_name) AS e_material_name,
                CASE WHEN e_jenis_bagian isnull
                    THEN initcap(e_bagian_name)
                    ELSE initcap(e_bagian_name||' - '||coalesce(e_jenis_bagian,''))
                END AS e_bagian_name, b.i_satuan_code, b.e_satuan_name
                FROM f_mutasi_material_tekstil('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
                INNER JOIN tr_material a ON a.id_company = x.id_company AND a.id = x.id_material
                INNER JOIN tr_satuan b ON a.i_satuan_code = b.i_satuan_code AND b.id_company = a.id_company
                LEFT JOIN tr_bagian c ON c.i_bagian = '$ibagian' AND x.id_company=c.id_company
                WHERE x.id_company IS NOT NULL AND a.f_bahan_mentah = 't'  AND (a.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk_total + x.n_keluar_total + x.n_so) > 0) $where $like ORDER BY a.i_material, e_material_name $paginate
            SQL;
            // echo'<pre>'; var_dump($sql); echo'</pre>'; die();

            return $this->db->query($sql);
        } elseif ($laporan == 'exp_mutasi_makloon') {
            if (strlen($search) > 0) {
                $like = "AND (
                    z.i_material ILIKE '%$search%' OR
                    z.e_material_name ILIKE '%$search%'
                ) ";
            }

            $from = "SELECT *, 'tr_material' as e_table_name FROM produksi.f_mutasi_unit_gudang_material_external('$this->id_company', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$isupplier', '$i_status', '$i_type') x";

            return $this->db->query("
                WITH CTE AS (
                    $from
                )
                SELECT x.id_product as id_product_base, x.id_supplier, sup.e_supplier_name, comp.name as e_company_name, z.i_material as i_product_base, z.e_material_name as e_product_basename, '' as e_color_name, '' as e_size_name, '' as e_class_name,
                    n_saldo_awal, n_masuk, n_keluar, n_retur,
                    n_saldo_akhir, n_so, n_selisih
                FROM CTE x
                INNER JOIN tr_supplier sup ON sup.id = x.id_supplier
                INNER JOIN public.company comp ON comp.id = x.id_company
                LEFT JOIN (
                    SELECT a.id as id_material, a.id_company, a.i_material, a.e_material_name, b.e_satuan_name, a.f_status, 'tr_material' as e_table_name
                    FROM tr_material a
                    INNER JOIN tr_satuan b on b.i_satuan_code = a.i_satuan_code and b.id_company = a.id_company
                    WHERE a.f_status = 't'
                ) z ON (x.id_product = z.id_material and z.e_table_name = x.e_table_name)
                WHERE (
                    (z.id_company = $this->id_company AND (z.f_status = TRUE OR (x.n_saldo_awal + x.n_masuk + x.n_keluar + x.n_retur + x.n_so) > 0))
                ) $like
                ORDER BY z.i_material, z.e_material_name
                $paginate
            ");
        } else if ($laporan == 'exp_service_level') {
            $where_supplier_group = '';
            if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND s.i_supplier_group = '$i_supplier_group'";
            }

            return $this->db->query(
                "WITH spb AS (
                    SELECT sum(qty_spb) AS qty_spb, sum(qty_sj) AS qty_sj
                    FROM (
                        SELECT sum(n_quantity) AS qty_spb, 0 AS qty_sj
                        FROM tm_spb_item b
                        INNER JOIN tm_spb a ON (a.id = b.id_document)
                        INNER JOIN tr_customer s ON s.id = a.id_customer
                        WHERE a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.id_company = '$this->id_company' AND a.d_document BETWEEN '$dfrom' AND '$dto' $where_supplier_group
                        UNION ALL
                        SELECT 0 AS qty_spb, sum(b.n_quantity) AS n_quantity
                        FROM tm_sj a
                        INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                        INNER JOIN tr_customer s ON s.id = a.id_customer
                        WHERE a.id_company = '$this->id_company' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto' $where_supplier_group
                    ) qty
                )
                SELECT hari||' Hari' AS hari, qty_spb, qty_pending, round((sum(COALESCE (c.n_quantity,0)) / qty_spb) * 100,2)||'%' AS persen, sum(COALESCE (c.n_quantity,0)) AS qty_sj
                FROM tm_spb a
                LEFT JOIN (
                    SELECT a.d_document, a.id_document_reff, sum(b.n_quantity) AS n_quantity
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                    INNER JOIN tr_customer s ON s.id = a.id_customer
                    WHERE a.id_company = '$this->id_company'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' $where_supplier_group
                GROUP BY 1,2
                ) c ON (c.id_document_reff = a.id),
                LATERAL (
                    select GREATEST (count(x.hari) - 1,0) as hari
                    from (
                        select generate_series(a.d_document::date, COALESCE (c.d_document, null)::date , interval '1 day')::date as hari
                    ) as x
                    where (x.hari not in (select d_holiday from tr_holiday) and extract('ISODOW' FROM x.hari) < 7)
                ) z,
                LATERAL (
                    SELECT qty_spb, qty_spb - qty_sj AS qty_pending FROM spb
                ) x
                WHERE a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.id_company = '$this->id_company'
                GROUP BY 2,3, hari
                ORDER BY hari::int"
            );
        } else if ($laporan == 'exp_service_level_all') {

            $where_and = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_and = " AND cc.i_supplier_group = '$i_supplier_group'";
            }

            return $this->db->query(
                "WITH spb AS (
                SELECT id_customer, sum(qty_spb) AS qty_spb, sum(qty_sj) AS qty_sj
                FROM (
                    SELECT a.id_customer, sum(n_quantity) AS qty_spb, 0 AS qty_sj
                    FROM tm_spb_item b
                    INNER JOIN tm_spb a ON (a.id = b.id_document)
                    WHERE a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.id_company = '$this->id_company' AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1
                    UNION ALL
                    SELECT a.id_customer, 0 AS qty_spb, sum(b.n_quantity) AS n_quantity
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                    WHERE a.id_company = '$this->id_company'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1
                ) qty
                GROUP BY 1
            )
            SELECT hari||' Hari' AS hari, cc.e_customer_name||' ~ '||cc.i_customer AS customer, qty_spb, qty_pending, round((sum(COALESCE (c.n_quantity,0)) / qty_spb) * 100,2)||'%' AS persen, sum(COALESCE (c.n_quantity,0)) AS qty_sj
            FROM tm_spb a
            INNER JOIN tr_customer cc ON (cc.id = a.id_customer)
            LEFT JOIN (
                SELECT a.d_document, a.id_document_reff, sum(b.n_quantity) AS n_quantity
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                WHERE a.id_company = '$this->id_company' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto'
                GROUP BY 1,2
            ) c ON (c.id_document_reff = a.id)
            LEFT JOIN spb b ON (b.id_customer = a.id_customer),
            LATERAL (
                select GREATEST (count(x.hari) - 1,0) as hari
                from (
                    select generate_series(a.d_document::date, COALESCE (c.d_document, null)::date , interval '1 day')::date as hari
                ) as x
                where (x.hari not in (select d_holiday from tr_holiday) and extract('ISODOW' FROM x.hari) < 7)
            ) z,
            LATERAL (
                SELECT COALESCE (b.qty_spb,0) - COALESCE (b.qty_sj,0) AS qty_pending
            ) x
            WHERE a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.id_company = '$this->id_company' $where_and
            GROUP BY 2,3,4, hari
            ORDER BY customer, hari::int;"
            );
        } else if ($laporan == 'exp_transaction') {
            /** kondisi CIA tampilkan semua gudang jadi */
            if ($ibagian == 'GDJD00') {
                $i_type = $this->GUDANG_JADI;
            } else {
                $i_type = $this->get_row_bagian($this->id_company, $ibagian, 'i_type');
                if ($i_type == null) return;
            }

            $sql = null;

            switch (true) {
                case $i_type == $this->GUDANG_JADI:
                    $sql = $this->get_sql_data_transaction_gudang_jadi($ibagian, $dfrom, $dto, $paginate, $search, $i_status);
                    break;

                case $i_type == $this->GUDANG_BAHAN_BAKU:
                case $i_type == $this->GUDANG_ACC_JAHIT:
                case $i_type == $this->GUDANG_ACC_PACKING:
                    if (@$_GET['report_type'] != null && $_GET['report_type'] == 'product') {
                        $sql = $this->get_sql_data_transaction_gudang_material_as_product($ibagian, $dfrom, $dto, $paginate, $search, $i_status);
                    } else {
                        $sql = $this->get_sql_data_transaction_gudang_material($ibagian, $dfrom, $dto, $paginate, $search, $i_status);
                    }
                    break;
                case $i_type == $this->GUDANG_SPAREPART:
                case $i_type == $this->GUDANG_PERLENGKAPAN:

                    if (@$_GET['report_type'] != null && $_GET['report_type'] == 'product') {
                        $sql = "SELECT NULL WHERE FALSE";
                    } else {
                        $sql = $this->get_sql_data_transaction_gudang_material_sparepart($ibagian, $dfrom, $dto, $paginate, $search, $i_status);
                    }
                    break;

                case $i_type == $this->GUDANG_BENANG:
                    $sql = $this->get_sql_data_transaction_gudang_benang($ibagian, $dfrom, $dto, $paginate, $search, $i_status);
                    break;
                default:
                    break;
            }

            return $this->db->query($sql);
        } else if ($laporan == 'exp_spb_vs_sj') {
            return $this->db->query(
                "SELECT b.i_customer, b.e_customer_name, f.e_supplier_group_name AS e_jenis, a.i_referensi, a.i_document, a.d_document, a.e_remark, d.i_product_base, d.e_product_basename, e.e_color_name, k.e_nama_kelompok, t.e_type_name,
                c.n_quantity AS qty_spb, g.i_document AS i_document_sj, g.d_document AS d_document_sj, COALESCE (g.n_quantity,0) AS qty_sj, g.d_document - a.d_document AS umur_spb,  c.n_quantity - COALESCE (g.n_quantity,0) AS qty_pending,
                i.i_document AS i_document_nota, i.d_document AS d_document_nota, e_remark_sj, c.e_remark AS e_remark_item
                FROM tm_spb a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                INNER JOIN tm_spb_item c ON (c.id_document = a.id)
                INNER JOIN tr_product_base d ON (d.id = c.id_product)
                INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                INNER JOIN tr_supplier_group f ON (f.i_supplier_group = b.i_supplier_group AND b.id_company = f.id_company)
                INNER JOIN tr_kelompok_barang k ON (k.i_kode_kelompok = d.i_kode_kelompok AND d.id_company = k.id_company)
                INNER JOIN tr_item_type t ON (t.i_type_code = d.i_type_code AND d.id_company = t.id_company)
                LEFT JOIN (
                    SELECT coalesce(b.i_document_new,b.i_document) AS i_document, b.d_document, b.e_remark AS e_remark_sj, a.* FROM tm_sj_item a
                    INNER JOIN tm_sj b ON (b.id = a.id_document)
                    WHERE b.id_company = $this->id_company AND b.i_status = '6'
                ) g ON (g.id_document_reff = c.id_document AND c.id_product = g.id_product)
                LEFT JOIN (
                    SELECT coalesce(b.i_document_new,b.i_document) AS i_document, b.d_document, a.* FROM tm_nota_penjualan_item a
                    INNER JOIN tm_nota_penjualan b ON (b.id = a.id_document)
                    WHERE b.id_company = $this->id_company AND b.i_status = '6'
                ) i ON (i.id_document_reff = g.id)
                WHERE a.id_company = '$this->id_company' AND a.i_status IN ('6') AND a.d_document BETWEEN '$dfrom' AND '$dto' AND c.n_quantity > 0 AND (b.e_customer_name ILIKE '%$search%' OR a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%' OR g.i_document ILIKE '%$search%' OR d.i_product_base ILIKE '%$search%' OR d.e_product_basename ILIKE '%$search%')
                ORDER BY a.d_document, a.i_document, g.d_document, d.i_product_base
                $paginate"
            );
        } else if ($laporan == 'exp_spb_vs_sj_group') {
            return $this->db->query(
                "SELECT b.i_customer, b.e_customer_name, f.e_supplier_group_name AS e_jenis, a.i_referensi, a.i_document, a.d_document, a.e_remark, d.i_product_base, d.e_product_basename, k.e_nama_kelompok, t.e_type_name,
                sum(c.n_quantity) AS qty_spb, g.i_document AS i_document_sj, g.d_document AS d_document_sj, sum(COALESCE (g.n_quantity,0)) AS qty_sj, g.d_document - a.d_document AS umur_spb,  sum(c.n_quantity - COALESCE (g.n_quantity,0)) AS qty_pending,
                i.i_document AS i_document_nota, i.d_document AS d_document_nota, e_remark_sj
                FROM tm_spb a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                INNER JOIN tm_spb_item c ON (c.id_document = a.id)
                INNER JOIN tr_product_base d ON (d.id = c.id_product)
                INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                INNER JOIN tr_supplier_group f ON (f.i_supplier_group = b.i_supplier_group AND b.id_company = f.id_company)
                INNER JOIN tr_kelompok_barang k ON (k.i_kode_kelompok = d.i_kode_kelompok AND d.id_company = k.id_company)
                INNER JOIN tr_item_type t ON (t.i_type_code = d.i_type_code AND d.id_company = t.id_company)
                LEFT JOIN (
                    SELECT coalesce(b.i_document_new,b.i_document) AS i_document, b.d_document, b.e_remark AS e_remark_sj, a.* FROM tm_sj_item a
                    INNER JOIN tm_sj b ON (b.id = a.id_document)
                    WHERE b.id_company = $this->id_company AND b.i_status = '6'
                ) g ON (g.id_document_reff = c.id_document AND c.id_product = g.id_product)
                LEFT JOIN (
                    SELECT coalesce(b.i_document_new,b.i_document) AS i_document, b.d_document, a.* FROM tm_nota_penjualan_item a
                    INNER JOIN tm_nota_penjualan b ON (b.id = a.id_document)
                    WHERE b.id_company = $this->id_company AND b.i_status = '6'
                ) i ON (i.id_document_reff = g.id)
                WHERE a.id_company = '$this->id_company' AND a.i_status IN ('6') AND a.d_document BETWEEN '$dfrom' AND '$dto' AND c.n_quantity > 0 AND (b.e_customer_name ILIKE '%$search%' OR a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%' OR g.i_document ILIKE '%$search%' OR d.i_product_base ILIKE '%$search%' OR d.e_product_basename ILIKE '%$search%')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,13,14,16,18,19,20
                ORDER BY a.d_document, a.i_document, g.d_document, d.i_product_base
                $paginate"
            );
        } else if ($laporan == 'exp_spb_vs_sj_global') {
            $where_and = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_and = " AND b.i_supplier_group = '$i_supplier_group'";
            }
            return $this->db->query(
                "SELECT d.i_product_base, d.e_product_basename, e.e_color_name, sum(c.n_quantity) AS qty_spb, sum(COALESCE (g.n_quantity,0)) AS qty_sj,  sum(c.n_quantity) - sum(COALESCE (g.n_quantity,0)) AS qty_pending
                FROM tm_spb a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                INNER JOIN tm_spb_item c ON (c.id_document = a.id)
                INNER JOIN tr_product_base d ON (d.id = c.id_product)
                INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                INNER JOIN tr_supplier_group f ON (f.i_supplier_group = b.i_supplier_group AND b.id_company = f.id_company)
                LEFT JOIN (
                    SELECT coalesce(b.i_document_new,b.i_document) AS i_document, b.d_document, a.* FROM tm_sj_item a
                    INNER JOIN tm_sj b ON (b.id = a.id_document)
                    WHERE b.id_company = $this->id_company AND b.i_status = '6'
                ) g ON (g.id_document_reff = c.id_document AND c.id_product = g.id_product)
                WHERE a.id_company = '$this->id_company' AND a.i_status IN ('6') AND a.d_document BETWEEN '$dfrom' AND '$dto' AND c.n_quantity > 0 AND (b.e_customer_name ILIKE '%$search%' OR a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%' OR g.i_document ILIKE '%$search%' OR d.i_product_base ILIKE '%$search%' OR d.e_product_basename ILIKE '%$search%')
                $where_and
                GROUP BY 1,2,3
                ORDER BY d.i_product_base
                $paginate"
            );
        } else if ($laporan == 'exp_barcode_btb') {

            $sql = "with cte as (
                        with base as (
                            select b.id as id_btb, b.i_btb, b.d_btb, f.e_supplier_name, a.id as id_barcode, a.id_company, a.i_material, e.e_material_name,
                            a.n_qty_prod, c.e_satuan_name as satuan_produksi, d.e_satuan_name as satuan_per_barcode
                            from tm_btb_barcode a
                            inner join tm_btb b on a.id_btb = b.id
                            inner join tr_satuan c on (a.i_satuan_code_prod = c.i_satuan_code and a.id_company = c.id_company)
                            inner join tr_satuan d on (a.i_satuan_code_barcode = d.i_satuan_code and a.id_company = d.id_company)
                            inner join tr_material e on a.i_material = e.i_material and a.id_company = e.id_company
                            inner join tr_supplier f on b.i_supplier = f.i_supplier and b.id_company = f.id_company
                            where a.id_company = $this->id_company and b.i_status = '6'
                        ), stb as (
                            select a.id_btb_barcode as id_barcode, sum(a.n_qty_prod) as n_qty_prod_stb
                            from tm_stb_material_cutting_item_new_barcode a
                            inner join tm_stb_material_cutting_item_new b on a.id_item = b.id
                            inner join tm_stb_material_cutting_new c on b.id_document = c.id
                            where c.id_company = $this->id_company and c.i_status = '6'
                            group by 1
                        ), sj as (
                            select a.id_btb_barcode as id_barcode, sum(a.n_qty_prod) as n_qty_prod_sj
                            from tm_sj_barcode_btb a
                            inner join tm_sj_item b on a.id_item = b.id
                            inner join tm_sj c on b.id_document = c.id
                            where c.id_company = $this->id_company and c.i_status = '6'
                            group by 1
                        ), makloon as (
                            select a.id_btb_barcode as id_barcode, sum(a.n_qty_prod) as n_qty_prod_makloon
                            from tm_sj_makloon_keluar_item_barcode a
                            inner join tm_sj_makloon_keluar_item b on a.id_item = b.id
                            inner join tm_keluar_makloon c on b.id_document = c.id
                            where c.id_company = $this->id_company and c.i_status = '6'
                            group by 1
                        ) select
                            a.id_btb,
                            a.i_btb, a.d_btb, a.e_supplier_name,
                            a.id_company,
                            a.id_barcode,
                            l2.barcode,
                            a.i_material,
                            a.e_material_name,
                            a.satuan_per_barcode,
                            a.n_qty_prod as qty_awal,
                            l1.qty_stb,
                            l1.qty_sj,
                            l1.qty_makloon,
                            (a.n_qty_prod - (l1.qty_stb + l1.qty_sj + l1.qty_makloon)) as qty_sisa,
                            a.satuan_produksi
                            from base a
                        left join stb b on a.id_barcode = b.id_barcode
                        left join sj c on a.id_barcode = c.id_barcode
                        left join makloon d on a.id_barcode = d.id_barcode
                        , lateral (
                            select coalesce(n_qty_prod_sj,0) as qty_sj, coalesce(n_qty_prod_stb,0) as qty_stb, coalesce(n_qty_prod_makloon,0) as qty_makloon
                        ) as l1,
                        lateral (
                            select produksi.convert_barcode_roll(a.id_barcode) as barcode
                        ) as l2
                        order by 1 asc
                    ) select * from cte a
                    inner join tm_btb b on a.id_btb = b.id
                    where b.i_bagian = '$ibagian'
                    and (a.barcode ilike '%$search%' or a.i_material ilike '%$search%' or a.e_material_name ilike '%$search%')
                    $paginate";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_barcode_btb_detail') {

            $sql = "with barcode as (
                        select
                            a.id as id_barcode,
                            b.id as id_btb,
                            produksi.convert_barcode_roll(a.id) as barcode,
                            d.e_satuan_name,
                            c.i_material,
                            c.e_material_name
                        from tm_btb_barcode a
                        inner join tm_btb b on a.id_btb = b.id
                        inner join tr_material c on a.i_material = c.i_material and a.id_company = c.id_company
                        inner join tr_satuan d on a.i_satuan_code_prod = d.i_satuan_code and a.id_company = d.id_company
                        where a.id_company = $this->id_company and b.i_status = '6'
                    )
                    -- STB
                    select
                        'STB GUDANG MATERIAL KE CUTTING' as jenis_dokumen,
                        c.i_document as no_dokumen,
                        d.e_bagian_name,
                        bc.id_barcode,
                        bc.barcode,
                        bc.i_material,
                        bc.e_material_name,
                        to_char(c.d_document, 'DD FMMonth YYYY') as tanggal_dokumen,
                        sum(a.n_qty_prod) as qty_digunakan,
                        bc.e_satuan_name
                    from tm_stb_material_cutting_item_new_barcode a
                    inner join tm_stb_material_cutting_item_new b on a.id_item = b.id
                    inner join tm_stb_material_cutting_new c on b.id_document = c.id
                    inner join tr_bagian d on c.i_bagian = d.i_bagian and c.id_company = d.id_company
                    inner join barcode bc on a.id_btb_barcode = bc.id_barcode
                    where c.id_company = $this->id_company and c.i_status = '6'
                    and d.i_bagian = '$ibagian'
                    and c.d_document between '$dfrom' and '$dto'
                    and (c.i_document ilike '%$search%' or bc.barcode ilike '%$search%' or bc.i_material ilike '%$search%' or bc.e_material_name ilike '%$search%')
                    group by 1,2,3,4,5,6,7,8,10
                    union all
                    -- SJ
                    select
                        'SJ MATERIAL' as jenis_dokumen,
                        c.i_document as no_dokumen,
                        d.e_bagian_name,
                        bc.id_barcode,
                        bc.barcode,
                        bc.i_material,
                        bc.e_material_name,
                        to_char(c.d_document, 'DD FMMonth YYYY') as tanggal_dokumen,
                        sum(a.n_qty_prod) as qty_digunakan,
                        bc.e_satuan_name
                    from tm_sj_barcode_btb a
                    inner join tm_sj_item b on a.id_item = b.id
                    inner join tm_sj c on b.id_document = c.id
                    inner join tr_bagian d on c.i_bagian = d.i_bagian and c.id_company = d.id_company
                    inner join barcode bc on a.id_btb_barcode = bc.id_barcode
                    where c.id_company = $this->id_company and c.i_status = '6'
                    and d.i_bagian = '$ibagian'
                    and c.d_document between '$dfrom' and '$dto'
                    and (c.i_document ilike '%$search%' or bc.barcode ilike '%$search%' or bc.i_material ilike '%$search%' or bc.e_material_name ilike '%$search%')
                    group by 1,2,3,4,5,6,7,8,10
                    union all
                    -- MAKLOON
                    select
                        'MAKLOON KELUAR' as jenis_dokumen,
                        c.i_document as no_dokumen,
                        d.e_bagian_name,
                        bc.id_barcode,
                        bc.barcode,
                        bc.i_material,
                        bc.e_material_name,
                        to_char(c.d_document, 'DD FMMonth YYYY') as tanggal_dokumen,
                        sum(a.n_qty_prod) as qty_digunakan,
                        bc.e_satuan_name
                    from tm_sj_makloon_keluar_item_barcode a
                    inner join tm_sj_makloon_keluar_item b on a.id_item = b.id
                    inner join tm_keluar_makloon c on b.id_document = c.id
                    inner join tr_bagian d on c.i_bagian = d.i_bagian and c.id_company = d.id_company
                    inner join barcode bc on a.id_btb_barcode = bc.id_barcode
                    where c.id_company = $this->id_company and c.i_status = '6'
                    and d.i_bagian = '$ibagian'
                    and c.d_document between '$dfrom' and '$dto'
                    and (c.i_document ilike '%$search%' or bc.barcode ilike '%$search%' or bc.i_material ilike '%$search%' or bc.e_material_name ilike '%$search%')
                    group by 1,2,3,4,5,6,7,8,10
                    order by 5,6 asc
                    $paginate";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_sjp') {
            $where_and = '';
            /* if (@$i_supplier_group != null && $i_supplier_group != '') {
                $where_and = " AND b.i_supplier_group = '$i_supplier_group'";
            } */
            return $this->db->query(
                "SELECT d.i_area, concat(d.e_area,' ~ ',k.e_bagian_name) AS e_area,  e.i_document AS no_spmb, e.d_document AS tgl_spmb, a.i_document AS no_sjp, a.d_document AS tgl_sjp, a.d_receive AS tgl_terima,  a.d_approve, a.e_remark,
                s.i_product_base AS kode, s.e_product_basename AS nama, x.e_color_name AS warna, c.n_quantity AS qty_spmb, b.n_quantity AS qty_kirim, b.n_quantity_receive AS qty_terima
                FROM tm_sjp a
                INNER JOIN tr_area d ON (d.id = a.id_area)
                INNER JOIN tm_sjp_item b ON (b.id_document = a.id)
                INNER JOIN tm_spmb_item c ON (c.id_document = b.id_document_reff AND b.id_product = c.id_product)
                INNER JOIN tm_spmb e ON (e.id = c.id_document)
                INNER JOIN tr_product_base s ON (s.id = b.id_product)
                INNER JOIN tr_color x ON (x.i_color = s.i_color AND s.id_company = x.id_company)
                INNER JOIN tr_bagian g ON (g.id = a.id_bagian)
                INNER JOIN tr_bagian k ON (k.id = e.id_bagian)
                WHERE a.d_document BETWEEN '$dfrom' AND '$dto' AND g.i_bagian = '$ibagian' AND a.i_status IN ('6') AND e.i_status IN ('6')  AND a.id_company = $this->id_company
                AND (d.e_area ILIKE '%$search%' OR d.i_area ILIKE '%$search%' OR e.i_document ILIKE '%$search%' OR a.i_document ILIKE '%$search%' OR s.i_product_base ILIKE '%$search%' OR s.e_product_basename ILIKE '%$search%')
                ORDER BY 1,4,3
                $paginate"
            );
        } else if ($laporan == 'exp_spmb') {
            $where_and = '';
            /* if (@$i_supplier_group != null && $i_supplier_group != '') {
                $where_and = " AND b.i_supplier_group = '$i_supplier_group'";
            } */
            return $this->db->query(
                "SELECT c.i_area, c.e_area, a.i_document, a.d_document, a.d_approve, a.e_remark, d.i_product_base, d.e_product_basename, e.e_color_name, b.n_quantity
                FROM tm_spmb a
                INNER JOIN tm_spmb_item b ON (b.id_document = a.id)
                INNER JOIN tr_area c ON (c.id = a.id_area)
                INNER JOIN tr_product_base d ON (d.id = b.id_product)
                INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                INNER JOIN tr_bagian g ON (g.id = a.id_bagian)
                WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND g.i_bagian = '$ibagian' AND a.i_status IN ('6')
                AND (c.e_area ILIKE '%$search%' OR c.i_area ILIKE '%$search%' OR a.i_document ILIKE '%$search%' OR d.i_product_base ILIKE '%$search%' OR d.e_product_basename ILIKE '%$search%')
                ORDER BY 2,1,b.id
                $paginate"
            );
        } else if ($laporan == 'exp_memo_vs_gudang') {
            $where_and = '';
            /* if (@$i_supplier_group != null && $i_supplier_group != '') {
                $where_and = " AND b.i_supplier_group = '$i_supplier_group'";
            } */
            return $this->db->query(
                "SELECT a.i_document, ab.e_bagian_name, a.d_document, t.e_type_name, c.i_document AS i_document_stb, c.d_document AS d_document_stb, d.i_product_wip,
                concat(d.e_product_wipname, ' ~ ', e.e_color_name, ' ~ ',f.e_size_name) AS e_product_wipname, m.i_material, m.e_material_name, s.e_satuan_name,
                round(b.n_quantity,2) AS n_quantity, round(GREATEST (COALESCE (c.n_quantity_stb,0),0),2) AS n_quantity_stb, round(b.n_quantity - GREATEST (COALESCE (c.n_quantity_stb,0),0),2) AS n_kekurangan, b.e_remark
                FROM tm_memo_permintaan a
                INNER JOIN tm_memo_permintaan_item b ON (b.id_document = a.id)
                INNER JOIN tr_bagian ab ON (ab.i_bagian = a.i_bagian AND a.id_company = ab.id_company)
                INNER JOIN tr_type t ON (t.id = a.id_type_penerima)
                INNER JOIN tr_bagian bg ON (bg.i_type = t.i_type AND bg.id_company = $this->id_company)
                INNER JOIN tr_product_wip d ON (d.id = b.id_product)
                INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material)
                INNER JOIN tr_satuan s ON (s.i_satuan_code = m.i_satuan_code AND m.id_company = s.id_company)
                LEFT JOIN tr_size f ON (f.id = d.id_size)
                LEFT JOIN (
                    SELECT b.id_referensi_item, a.i_document, a.d_document, c.e_bagian_name, d.e_bagian_name, sum(b.n_quantity) AS n_quantity_stb
                    FROM tm_stb_material a
                    INNER JOIN tm_stb_material_item b ON (b.id_document = a.id)
                    INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                    INNER JOIN tr_bagian d ON (d.i_bagian = a.i_bagian_receive AND a.id_company_receive = d.id_company)
                    WHERE a.id_company = $this->id_company AND a.i_status = '6' AND a.i_bagian = '$ibagian'
                    GROUP BY 1,2,3,4,5
                    ORDER BY 1
                ) c ON (b.id = c.id_referensi_item)
                WHERE a.id_company = $this->id_company AND a.i_status = '6' AND bg.i_bagian = '$ibagian' AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND (a.i_document ILIKE '%$search%' OR d.i_product_wip ILIKE '%$search%' OR d.e_product_wipname ILIKE '%$search%' OR m.i_material ILIKE '%$search%' OR m.e_material_name ILIKE '%$search%')
                ORDER BY 2,1
                $paginate"
            );
        } else if ($laporan == 'exp_bapb_sjp') {
            $where_and = '';
            return $this->db->query(
                "SELECT distinct
                a.id,
                x.e_bagian_name,
                b.e_area,
                a.i_document,
                a.d_document,
                a.v_total
            FROM
                tm_bapb_sjp a
            INNER JOIN tr_area b ON
                (b.id = a.id_area)
            INNER JOIN tm_user_area c ON
                (c.id_area = a.id_area)
            inner join tm_bapb_sjp_item d on (d.id_document=a.id)
            inner join tm_sjp e on (e.id=d.id_document_ref)
            INNER JOIN tr_bagian x ON a.i_bagian = x.i_bagian AND a.id_company = x.id_company
            WHERE a.id_company = '$this->id_company'
                AND (a.i_document ILIKE '%$search%' OR b.e_area ILIKE '%$search%')
                AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status = '6'
            ORDER BY 1
                $paginate"
            );
        } else if ($laporan == 'exp_spmb_not_realisasi') {

            $current_periode = date('Ym');
            $current_start = date('Y-m-01', strtotime($current_periode . "01"));
            $current_end   = date('Y-m-t',  strtotime($current_periode . "01"));

            $sql = " select
                        a.id,
                        a.id_company,
                        b.i_area || ' - ' || initcap(b.e_area) as e_area_name,
                        a.i_document,
                        a.d_document,
                        d.i_product_base,
                        d.e_product_basename,
                        tc.e_color_name,
                        e.e_status_produksi,
                        f.e_nama_kelompok,
                        g.e_type_name,
                        coalesce(c.n_quantity,0) as n_order,
                        coalesce(c.n_acc,0) as n_acc,
                        coalesce(h.qty_kirim,0) as n_deliver,
                        coalesce(y.n_saldo_akhir,0) as n_stock,
                        c.e_remark
                    from tm_spmb a
                    inner join tr_area b on a.id_area = b.id
                    inner join tm_spmb_item c on a.id = c.id_document
                    inner join tr_product_base d on c.id_product = d.id
                    inner join tr_status_produksi e on d.i_status_produksi = e.i_status_produksi
                    inner join tr_kelompok_barang f on d.i_kode_kelompok = f.i_kode_kelompok and d.id_company = f.id_company
                    inner join tr_item_type g on d.i_type_code = g.i_type_code and d.id_company = g.id_company
                    left join tr_color tc on d.i_color = tc.i_color and d.id_company = tc.id_company
                    left join (
                        select b.id_product, b.id_document_reff, sum(n_quantity) as qty_kirim from tm_sjp a
                        inner join tm_sjp_item b on a.id = b.id_document
                        where a.i_status = '6'
                        group by 1,2
                    ) h on c.id_document = h.id_document_reff and c.id_product = h.id_product
                    inner join tr_bagian x on a.id_bagian = x.id
                    left join (
                        select * from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company','$current_periode','9999-01-01','9999-01-31','$current_start','$current_end','') as a
                        inner join tr_bagian b on a.i_bagian = b.i_bagian and a.id_company = b.id_company
                        where b.f_pusat = true
                    ) y on c.id_product = y.id_product_base
                    where a.d_document between '$dfrom' and '$dto'
                    and x.i_bagian = '$ibagian'
                    and a.id_company = $this->id_company
                    and c.n_sisa > 0
                    AND (a.i_document ILIKE '%$search%' OR d.i_product_base ILIKE '%$search%' OR d.e_product_basename ILIKE '%$search%')
                    $paginate";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_so') {
            $sql = "
                select a.id, d.i_document, b.i_product_base, b.e_product_basename, c.e_color_name, e.e_size_name, a.n_quantity, a.n_quantity_gradeb
                from tm_stockopname_gdjadi_item a
                inner join tr_product_base b on a.id_product = b.id
                inner join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company
                inner join tm_stockopname_gdjadi d on a.id_document = d.id
                left join tr_size e on b.id_size = e.id
                where a.id_company = $this->id_company and d.d_document between '$dfrom' and '$dto' and d.i_bagian = '$ibagian'
                AND (b.i_product_base ILIKE '%$search%' OR b.e_product_basename ILIKE '%$search%' OR d.i_document ILIKE '%$search%')
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_realisasiitem') {

            $search = str_replace("'", "''", $search);

            $sql = "select
                        a.id,
                        a.i_document,
                        x.i_document as i_document_sj,
                        c.i_customer || ' ~ ' || upper(c.e_customer_name) as e_customer_name,
                        initcap(d.e_area) as e_area,
                        initcap(b.e_sales) as e_sales,
                        case
                            when a.f_spb_stockdaerah = 't' then 'CABANG'
                            else 'PUSAT'
                        end as e_pemenuhan,
                        f.i_product_base,
                        f.e_product_basename,
                        y.n_quantity
                    from tm_spb a
                    inner join tr_salesman b on a.id_salesman = b.id
                    inner join tr_customer c on a.id_customer = c.id
                    inner join tr_area d on a.id_area = d.id
                    inner join tm_spb_item e on a.id = e.id_document
                    inner join tr_product_base f on e.id_product = f.id
                    inner join public.tm_user_area g on a.id_area = g.id_area and a.id_company = g.id_company
                    inner join tm_sj x on a.id = x.id_document_reff
                    inner join tm_sj_item y on x.id = y.id_document and y.id_product = e.id_product
                    where g.username = '$this->username'
                    and a.id_company = $this->id_company
                    and a.d_realisasi is not null
                    and c.d_approve is not null
                    and x.d_document between '$dfrom' and '$dto'
                    and x.i_bagian = '$ibagian'
                    and x.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND (f.i_product_base ILIKE '%$search%' OR f.e_product_basename ILIKE '%$search%' OR a.i_document ILIKE '%$search%' OR c.i_customer ILIKE '%$search%' OR c.e_customer_name ILIKE '%$search%' OR x.i_document ILIKE '%$search%')
                    $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_stock_oh_nasional') {

            $i_periode = date('Ym', strtotime($dfrom));

            // JIka gudang jadi all maka kosongkan
            if ($ibagian == 'GDJD00') {
                $ibagian = '';
            }
            $sql = "
            with cte as (
                select
                    SUBSTRING(f.e_class_name,3) as kategori_penjualan,
                    e.e_bagian_name,
                    b.i_product_base,
                    b.e_product_basename,
                    c.e_color_name,
                    'BAGUS' as grade,
                    a.n_saldo_akhir
                from (
                    select * from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagian')
                ) a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company
                inner join tr_status_produksi d on b.i_status_produksi = d.i_status_produksi
                inner join tr_bagian e on a.i_bagian = e.i_bagian and a.id_company = e.id_company
                left join tr_class_product f on b.id_class_product = f.id
                where a.id_company = $this->id_company
                union all
                select
                    SUBSTRING(f.e_class_name,3) as kategori_penjualan,
                    e.e_bagian_name,
                    b.i_product_base,
                    b.e_product_basename,
                    c.e_color_name,
                    'GRADE B' as grade,
                    a.n_saldo_akhir_gradeb as n_saldo_akhir
                from (
                    select * from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagian')
                ) a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company
                inner join tr_status_produksi d on b.i_status_produksi = d.i_status_produksi
                inner join tr_bagian e on a.i_bagian = e.i_bagian and a.id_company = e.id_company
                left join tr_class_product f on b.id_class_product = f.id
                where a.id_company = $this->id_company
            ) select kategori_penjualan, e_bagian_name, i_product_base, e_product_basename, e_color_name, grade, n_saldo_akhir
            from cte
            order by 4 asc
            $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_stock_nasional') {

            $i_periode = date('Ym', strtotime($dfrom));

            $sql = "
                select
                    SUBSTRING(g.e_class_name,3) as kategori_penjualan,
                    b.i_product_base,
                    b.e_product_basename,
                    c.e_color_name,
                    d.e_nama_kelompok,
                    e.e_type_name,
                    f.e_style_name,
                    sum(a.n_saldo_akhir) as n_saldo_akhir
                from (
                    select * from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','')
                ) a
                inner join tr_product_base b on a.id_product_base = b.id
                inner join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company
                inner join tr_kelompok_barang d on b.i_kode_kelompok = d.i_kode_kelompok and b.id_company = d.id_company
                inner join tr_item_type e on b.i_type_code = e.i_type_code and b.id_company = e.id_company
                inner join tr_style f on b.i_style = f.i_style and b.id_company = f.id_company
                left join tr_class_product g on b.id_class_product = g.id
                group by 1,2,3,4,5,6,7
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_bbm') {
            $where_bagian = " AND a.i_bagian='$ibagian'";
            if ($ibagian == 'GDJD00') {
                $where_bagian = " AND a.i_bagian=a.i_bagian AND f.i_type='04'";
            }
            $sql = <<<SQL
                SELECT a.i_bagian, f.e_bagian_name, CONCAT(a.i_bagian, ' - ', f.e_bagian_name) AS e_bagian, a.i_document, a.d_document, b.e_area, c.i_customer, c.e_customer_name, d.i_document AS i_document_ref, d.d_document AS d_document_ref,
                    e.i_sales, e.e_sales, ab.i_product_base, ab.e_product_basename, ac.e_color_name, ad.e_size_name,
                    concat(ab.e_product_basename, ' - ', ac.e_color_name, ' - ', ad.e_size_name) AS e_product,
                    aa.n_quantity, aa.e_remark
                FROM tm_bbm_retur a
                INNER JOIN tm_bbm_retur_item aa ON aa.id_document = a.id
                INNER JOIN tr_product_base ab ON ab.id = aa.id_product
                INNER JOIN tr_color ac ON ac.i_color = ab.i_color AND ac.id_company = ab.id_company
                LEFT JOIN tr_size ad ON ad.id = ab.id_size
                INNER JOIN tr_area b ON b.id = a.id_area
                INNER JOIN tr_customer c ON c.id = a.id_customer
                INNER JOIN tm_retur_penjualan d ON d.id = a.id_referensi
                INNER JOIN tr_salesman e ON e.id = a.id_sales
                INNER JOIN tr_bagian f ON f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                WHERE a.id_company = $this->id_company
                    $where_bagian
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND (
                        a.i_document ILIKE '%$search%' OR d.i_document ILIKE '%$search%'
                        OR ab.i_product_base ILIKE '%$search%' OR ab.e_product_basename ILIKE '%$search%' OR ac.e_color_name ILIKE '%$search%'
                        OR e.i_sales ILIKE '%$search%' OR e.e_sales ILIKE '%$search%'
                        OR b.e_area ILIKE '%$search%'
                        OR c.i_customer ILIKE '%$search%' OR c.e_customer_name ILIKE '%$search%'
                        OR f.i_bagian ILIKE '%$search%' OR f.e_bagian_name ILIKE '%$search%'
                    )
                ORDER BY 1 DESC
                $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_surat_jalan') {
            $where_bagian = " AND a.i_bagian='$ibagian'";
            if ($ibagian == 'GDJD00') {
                $where_bagian = " AND a.i_bagian=a.i_bagian AND g.i_type='04'";
            }
            $sql = <<<SQL
                    SELECT a.id, a.i_bagian, g.e_bagian_name, CONCAT(a.i_bagian, ' - ', g.e_bagian_name) AS e_bagian, a.i_document, a.d_document, c.i_customer, c.e_customer_name, d.i_area, d.e_area, e.e_city_name,
                        f.f_spb_stockdaerah, CASE WHEN f.f_spb_stockdaerah = 't' THEN 'CABANG' ELSE 'PUSAT' END AS e_pemenuhan,
                        h.e_lokasi_name, f.i_document AS i_document_spb, f.d_document AS d_document_spb, a.d_receive, a.d_receive - a.d_document AS d_receive_to_sj,
                        string_agg(DISTINCT i.i_document_dkb, ', ') AS i_document_dkb,
                        string_agg(DISTINCT to_char(i.d_document_dkb, 'dd-mm-YYYY')::text, ', ') AS d_document_dkb,
                        string_agg(DISTINCT i.ekspedisi, ', ') AS ekspedisi
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON b.id_document = a.id
                    INNER JOIN tr_customer c ON c.id = a.id_customer
                    LEFT JOIN tr_area d ON d.id = c.id_area
                    LEFT JOIN tr_city e ON e.id = c.id_city
                    INNER JOIN tm_spb f ON f.id = b.id_document_reff AND f.i_status::TEXT = ANY (string_to_array('6', ',')) AND a.e_table_name = 'tm_spb'
                    INNER JOIN tr_bagian g ON g.i_bagian = a.i_bagian AND g.id_company = a.id_company
                    LEFT JOIN tr_bagian g2 ON g2.id = COALESCE(a.id_bagian_realisasi, g.id)
                    LEFT JOIN tr_lokasi h ON h.i_lokasi = g2.i_lokasi AND h.id_company = g2.id_company
                    LEFT JOIN (
                        SELECT DISTINCT a.id_sj, b.i_sl AS i_document_dkb, b.d_sl AS d_document_dkb, c.ekspedisi
                        FROM tm_sl_item a
                        INNER JOIN tm_sl b ON b.id = a.id_sl
                        LEFT JOIN (
                            SELECT id_sl, string_agg(b.e_sl_ekspedisi,', ') AS ekspedisi
                            FROM tm_sl_ekspedisi_item a
                            INNER JOIN tm_sl ab ON (ab.id = a.id_sl)
                            INNER JOIN tr_sl_ekspedisi b ON (b.id = a.id_sl_ekspedisi)
                            WHERE ab.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND ab.id_company = $this->id_company
                            GROUP BY 1
                            ORDER BY 1
                        ) c ON (c.id_sl = b.id)
                        WHERE b.id_company = $this->id_company AND b.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    ) i ON i.id_sj = a.id
                    WHERE a.id_company = $this->id_company AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' AND (
                        g.e_bagian_name ILIKE '%$search%' OR c.i_customer ILIKE '%$search%' OR c.e_customer_name ILIKE '%$search%'
                        OR d.i_area ILIKE '%$search%' OR d.e_area ILIKE '%$search%' OR e.e_city_name ILIKE '%$search%'
                        OR a.i_document ILIKE '%$search%' OR f.i_document ILIKE '%$search%' OR i.i_document_dkb ILIKE '%$search%'
                    )
                    $where_bagian
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18
                    ORDER BY 1 desc
                    $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_spmb_acc') {
            $where_and = '';
            return $this->db->query(
                "WITH cte AS (
                    SELECT b.id_document_reff, b.id_product, sum(b.n_quantity) AS n_realisasi
                    FROM tm_sjp a
                    INNER JOIN tm_sjp_item b ON (b.id_document=a.id)
                    WHERE a.id_company = $this->id_company AND a.i_status = '6'
                    GROUP BY 1,2
                    ORDER BY 1,2
                )
                SELECT c.i_area, c.e_area, a.i_document, a.d_document, b.e_remark, d.i_product_base, d.e_product_basename, r.e_color_name, s.e_size_name, b.n_quantity AS n_order, b.n_acc, COALESCE(e.n_realisasi,0) AS n_deliver
                FROM tm_spmb a
                INNER JOIN tm_spmb_item b ON (b.id_document = a.id)
                INNER JOIN tr_bagian g ON (g.id = a.id_bagian)
                INNER JOIN tr_area c ON (c.id = a.id_area)
                INNER JOIN tr_product_base d ON (d.id = b.id_product)
                INNER JOIN tr_color r ON (r.i_color = d.i_color AND d.id_company = r.id_company)
                LEFT JOIN tr_size s ON (s.id = d.id_size)
                LEFT JOIN cte e ON (e.id_document_reff = b.id_document AND b.id_product = e.id_product)
                WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND (c.e_area ILIKE '%$search%' OR c.i_area ILIKE '%$search%' OR a.i_document ILIKE '%$search%' OR d.i_product_base ILIKE '%$search%' OR d.e_product_basename ILIKE '%$search%')
                AND g.i_bagian = '$ibagian' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                ORDER BY 4,2,1,5
                $paginate"
            );
        } else if ($laporan == 'exp_konsinyasi') {

            $f_mutasi_konsinyasi = "f_mutasi_konsinyasi('$this->id_company', '$i_periode', '9999-09-09', '9999-09-09', '$dfrom', '$dto', $ibagian, '$i_status')";

            if ($ibagian == '00') {
                $f_mutasi_konsinyasi = "f_mutasi_konsinyasi('$this->id_company', '$i_periode', '9999-09-09', '9999-09-09', '$dfrom', '$dto', null, '$i_status')";
            }

            $sql = "
                select
                    a.id_product_base,
                    b.i_product_base,
                    concat(b.e_product_basename, ' - ', c.e_color_name, ' - ', d.e_size_name) as e_product_basename,
                    a.sawal as n_saldo_awal,
                    a.m_sjp as sjp_receive,
                    a.m_sjrpb as sjrpb_receive,
                    a.k_sjpb as sjpb,
                    a.k_sjpr as sjp_retur,
                    a.sahir as n_sahir,
                    a.g_in as git_in,
                    a.g_out as git_out
                from $f_mutasi_konsinyasi a
                inner join tr_product_base b on a.id_product_base = b.id
                left join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company
                left join tr_size d on b.id_size = d.id
                where (b.e_product_basename ilike '%$search%' or b.i_product_base ilike '%$search%')
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_hitung_nilai_stock_hpp') {
            $search = str_replace(" ", "", $search);
            // $periodeYm = date('Ym', strtotime($periode.'-01'));
            $dfrom = date('Y-m-01', strtotime($i_periode . '-01'));
            $dto = date('Y-m-t', strtotime($i_periode . '-01'));

            $sql_mutasi = $this->get_sql_mutasi_hpp($this->id_company, $dfrom, $dto, $search);

            $sql = <<<SQL
                    $sql_mutasi
                    $paginate
            SQL;
            // var_dump($sql); die();

            return $this->db->query($sql);
        }
    }

    public function konsinyasi_git_detail($search, $offset, $limit, $tipe, $id_product_base, $i_bagian, $dfrom, $dto, $no_limit = true)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $like = '';
        if (strlen($search) > 0) {
            $like = " AND (
                e_bagian_name ILIKE '%$search%' OR
                i_document ILIKE '%$search%'
            ) ";
        }

        $f_in = 'true';
        if ($tipe == 'OUT') {
            $f_in = 'false';
        }


        if ($i_bagian == 'GDJD00') {
            $id_bagian = 'NULL';
        } else {
            $id_bagian = $this->db->query("SELECT id FROM tr_bagian where i_bagian = '$i_bagian' AND id_company = $this->id_company")->row()->id;
        }

        $sql = "
            select f_in, e_type, e_bagian_name, i_document, d_document, n_git
            from f_mutasi_konsinyasi_detail_git('$this->id_company', $f_in,  '$dfrom', '$dto', $id_bagian, $id_product_base)
            $like
            $paginate
        ";

        return $this->db->query($sql);
    }

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id=$id";
        return $this->db->query($sql);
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

    public function get_product($id)
    {
        $sql = <<<SQL
            SELECT a.*, b.e_color_name
            FROM tr_product_base a
            INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function get_kartu_stock($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $ibagian, $i_status = '6', $id_product_base)
    {
        $id_company = $this->id_company;

        if ($ibagian == 'GDJD00') {
            $ibagian = '';
        }

        $sql = <<<SQL
            SELECT
                f.*,
                a.i_product_base,
                a.e_product_basename,
                b.e_color_name
            FROM tr_product_base a
            INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
            INNER JOIN f_mutasi_stock_gudang_jadi_kartu_git_new(
                '$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$ibagian', '$i_status', '$id_product_base'
                ) f ON f.id_product_base = a.id
            WHERE a.id = $id_product_base
            -- ORDER BY 2 ASC NULLS FIRST, 3 ASC
        SQL;

        // var_dump($sql); die();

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

        $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    a.*
                FROM produksi.f_mutasi_unit_gudang_material_external_kartu_new(
                    $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_supplier', '6', $id_material, '$i_type'
                ) a
            )
            SELECT a.*
            FROM CTE a
            -- ORDER BY CASE WHEN a.i_document ILIKE '%saldo awal%' THEN 0 ELSE 1 END ASC, 1 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product($id_company)
    {
        $sql = <<<SQL
            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.i_size, d.e_remark as e_size_remark
            FROM tr_product_base a
            INNER JOIN tr_product_wip b ON b.id_product_base = a.id AND b.f_status = 't'
            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
            INNER JOIN tr_size d ON d.id = a.id_size
            WHERE a.id_company = $id_company
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_material($id_company, $i_bagian, $i_kode_group_barang = null)
    {
        $where_and = <<<SQL
            AND a.i_kode_group_barang = (
                SELECT b.i_kode_group_barang
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE id_company = $id_company AND i_bagian = '$i_bagian'
            )
        SQL;

        if ($i_kode_group_barang != null) {
            $where_and = "AND a.i_kode_group_barang='$i_kode_group_barang'";
        }

        $sql = <<<SQL
           SELECT a.id AS id_material,
                a.i_material,
                a.e_material_name,
                b.e_nama_group_barang
            FROM tr_material a
            INNER JOIN tr_group_barang b ON b.i_kode_group_barang = a.i_kode_group_barang AND b.id_company = a.id_company
            WHERE a.id_company = $id_company $where_and
        SQL;

        return $this->db->query($sql);
    }

    public function get_type($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_type, a.e_type_name
                FROM tr_type a
                INNER JOIN tr_bagian b ON b.i_type = a.i_type
                WHERE b.id_company = '$this->id_company' AND a.f_status = TRUE
                AND a.i_type IN ('01','02','03','27')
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

    public function get_type_name($i_type)
    {
        $sql = "SELECT INITCAP(e_type_name) e_type_name FROM produksi.tr_type WHERE i_type='$i_type'";
        return $this->db->query($sql)->row()->e_type_name;
    }

    public function update_exp_gudang_jadi($dataUpload, $id_company, $i_bagian, $e_mutasi_periode)
    {
        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_jadi (id_company, i_bagian, e_mutasi_periode, i_product_base, n_saldo_awal, id_product_base)';
        $sql_conflict = 'ON CONFLICT (id_company, e_mutasi_periode, i_bagian, id_product_base) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal ;';

        $values = [];
        foreach ($dataUpload as $data) {
            $i_product_base = $data['i_product_base'];
            $n_saldo_awal = $data['n_saldo_awal'];
            $id_product = $data['id_product'];

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_product_base', $n_saldo_awal, $id_product)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function update_exp_gudang_material($dataUpload, $id_company, $i_bagian, $e_mutasi_periode)
    {
        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)';
        $sql_conflict = 'ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal;';

        $values = [];
        foreach ($dataUpload as $data) {
            $i_material = $data['i_material'];
            $n_saldo_awal = $data['n_saldo_awal'];
            $id_material = $data['id_material'];

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_material', $n_saldo_awal, $id_material)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
    }

    public function update_exp_gudang_benang($dataUpload, $id_company, $i_bagian, $e_mutasi_periode)
    {
        $sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)';
        $sql_conflict = 'ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal;';

        $values = [];
        foreach ($dataUpload as $data) {
            $i_material = $data['i_material'];
            $n_saldo_awal = $data['n_saldo_awal'];
            $id_material = $data['id_material'];

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_material', $n_saldo_awal, $id_material)";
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

    private function get_sql_data_transaction_gudang_jadi($ibagian, $dfrom, $dto, $paginate, $search, $i_status)
    {
        $where_bagian = "AND trb.i_bagian = '$ibagian'";
        if ($ibagian == 'GDJD00') {
            $where_bagian = '';
        }

        $sql = <<<SQL
                SELECT * FROM (
                    /** transaksi masuk */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                            a.i_document, a.d_document,
                            x.i_document AS i_referensi, x.d_document AS d_referensi, a.e_remark,
                            g.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                            c.i_product_base, c.e_product_basename, e.e_color_name, f.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity,d.e_satuan_name, '' as i_document_om
                    FROM produksi.tm_btb_distributor a
                    INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_btb_distributor_item b ON (a.id = b.id_document)
                    INNER JOIN produksi.tr_product_base c ON (c.id = b.id_product)
                    INNER JOIN tr_satuan d ON d.i_satuan_code = b.i_satuan_code AND d.id_company = c.id_company
                    LEFT JOIN tr_color e ON e.i_color = c.i_color AND e.id_company = c.id_company
                    LEFT JOIN tr_size f ON f.id = c.id_size
                    LEFT JOIN tr_supplier g on g.i_supplier = a.i_supplier and g.id_company = a.id_company
                    LEFT JOIN tm_opbb_distributor x on b.id_op_distributor = x.id
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    /** transaksi masuk */
                    SELECT 'Masuk' AS jenis_transaksi, trb.e_bagian_name,
                        a.i_document, a.d_document,
                        CASE
                            WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL
                                THEN CASE WHEN d.i_type = '12'
                                    THEN '[PCK] '
                                    WHEN d.i_type = '23'
                                        THEN '[WIP] '
                                        ELSE '' END || e.i_keluar_qc
                            WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL
                                THEN f.i_document
                            ELSE 'Tanpa Referensi'
                        END AS i_referensi,
                        CASE
                            WHEN f.d_document ISNULL AND e.d_keluar_qc NOTNULL
                                THEN e.d_keluar_qc
                            WHEN f.d_document NOTNULL AND e.d_keluar_qc ISNULL
                                THEN f.d_document
                            ELSE null
                        END AS d_referensi,
                        a.e_remark,
                        concat(d.e_bagian_name, ' - ', c2.name) AS bagian_tujuan, k.e_jenis_name,
                        g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name,
                        c.e_remark AS e_remark_item, c.n_quantity, j.e_satuan_name, a.i_document_om
                    FROM tm_masuk_gudang_jadi a
                    INNER JOIN tr_bagian trb ON trb.i_bagian = a.i_bagian AND trb.id_company = a.id_company
                    INNER JOIN tm_masuk_gudang_jadi_item c ON (c.id_document = a.id)
                    INNER JOIN tr_bagian d ON (d.id = a.id_bagian_pengirim)
                    LEFT JOIN public.company c2 ON c2.id = d.id_company
                    LEFT JOIN tm_keluar_qc e ON (e.id = a.id_document_reff AND d.i_bagian = e.i_bagian)
                    LEFT JOIN tm_keluar_gudang_jadi f ON (f.id = a.id_document_reff AND a.id_bagian_pengirim = f.id_bagian_tujuan)
                    LEFT JOIN tr_product_base g ON g.id = c.id_product_base
                    LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                    LEFT JOIN tr_size i ON i.id = g.id_size
                    LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                    LEFT JOIN tr_jenis_barang_keluar k ON k.id = a.id_jenis_barang_keluar
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Masuk' AS jenis_transaksi, trb.e_bagian_name,
                            a.i_document, a.d_document,
                            c.i_document AS i_referensi, c.d_document AS d_referensi, a.e_remark,
                            a.e_customer_name AS bagian_tujuan, '' AS e_jenis_name,
                            g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity,j.e_satuan_name, x.i_document as i_document_om
                    FROM tm_bbm_retur a
                    INNER JOIN tm_bbm_retur_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian trb ON trb.i_bagian = a.i_bagian AND trb.id_company = a.id_company
                    INNER JOIN tm_retur_penjualan c ON c.id = a.id_referensi
                    LEFT JOIN tr_product_base g ON g.id = b.id_product
                    LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                    LEFT JOIN tr_size i ON i.id = g.id_size
                    LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_bbm_retur'
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    /** penerimaan SJP dari pusat */
                    SELECT 'Masuk' AS jenis_transaksi, trb.e_bagian_name,
                            a.i_document, a.d_document,
                            '-' AS i_referensi, null AS d_referensi, a.e_remark,
                            c.e_bagian_name AS bagian_tujuan, k.e_jenis_name,
                            g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity,j.e_satuan_name, x.i_document as i_document_om
                    FROM produksi.tm_sjp a
                    INNER JOIN produksi.tm_sjp_item b ON a.id = b.id_document
                    INNER JOIN (
                                SELECT id_company, id, id_bagian as id_bagian_spmb
                                FROM produksi.tm_spmb
                                ) bb on (bb.id = a.id_document_reff)
                    INNER JOIN produksi.tr_bagian trb on trb.id = bb.id_bagian_spmb
                    INNER JOIN produksi.tr_bagian c ON c.id = a.id_bagian
                    LEFT JOIN tr_product_base g ON g.id = b.id_product
                    LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                    LEFT JOIN tr_size i ON i.id = g.id_size
                    LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                    LEFT JOIN tr_jenis_barang_keluar k ON k.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_sjp'
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_receive BETWEEN '$dfrom' AND '$dto'
                    /* end penerimaan SJP dari pusat */
                    UNION ALL
                    /* penerimaan masuk retur cabang */
                    SELECT 'Masuk' AS jenis_transaksi, trb.e_bagian_name,
                        a.i_document, a.d_receive AS d_document,
                        '-' AS i_referensi, null AS d_referensi, a.e_remark,
                        b3.e_bagian_name AS bagian_tujuan, k.e_jenis_name,
                        g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name,
                        b.e_remark AS e_remark_item, b.n_receive AS n_quantity,j.e_satuan_name, x.i_document as i_document_om
                    FROM produksi.tm_pb a
                    INNER JOIN produksi.tm_pb_item b on a.id = b.id_document
                    INNER JOIN tr_bagian b3 ON b3.id = a.id_bagian
                    INNER JOIN tr_bagian trb on (trb.id = a.id_bagian_receive)
                    LEFT JOIN tr_product_base g ON g.id = b.id_product
                    LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                    LEFT JOIN tr_size i ON i.id = g.id_size
                    LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                    LEFT JOIN tr_jenis_barang_keluar k ON k.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_pb'
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_receive BETWEEN '$dfrom' AND '$dto'
                    UNION all
                    /* penerimaan masuk konversi stock */
                    SELECT 'Masuk' AS jenis_transaksi, e_bagian_name,
                        i_document, d_document,
                        '-' AS i_referensi, null::date AS d_referensi, e_remark,
                        '-' AS bagian_tujuan, e_jenis_name,
                        i_product_base, e_product_basename, e_color_name, e_size_name,
                        '' AS e_remark_item, sum(n_quantity) AS n_quantity, e_satuan_name, null as i_document_om
                    FROM (
                        SELECT trb.e_bagian_name, a.i_document, a.d_document, a.e_remark, k.e_jenis_name,
                        g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name, sum(a.n_quantity) AS n_quantity,j.e_satuan_name
                        FROM produksi.tm_konversi_stock a
                        inner join produksi.tr_bagian trb on (trb.i_bagian = a.i_bagian and trb.id_company = a.id_company)
                        LEFT JOIN tr_product_base g ON g.id = a.id_product_base
                        LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                        LEFT JOIN tr_size i ON i.id = g.id_size
                        LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                        LEFT JOIN tr_jenis_barang_keluar k ON k.id = 1
                        WHERE a.id_company = $this->id_company $where_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto' and a.id_jenis_konversi = 2
                        GROUP BY 1,2,3,4,5,6,7,8,9,11
                        UNION ALL
                        SELECT trb.e_bagian_name, b.i_document, b.d_document, a.e_remark, k.e_jenis_name,
                        g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name, sum(a.n_quantity) AS n_quantity,j.e_satuan_name
                        FROM produksi.tm_konversi_stock_item a
                        INNER JOIN produksi.tm_konversi_stock b on b.id = a.id_document
                        inner join produksi.tr_bagian trb on (trb.i_bagian = b.i_bagian and trb.id_company = b.id_company)
                        LEFT JOIN tr_product_base g ON g.id = a.id_product_base_item
                        LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                        LEFT JOIN tr_size i ON i.id = g.id_size
                        LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                        LEFT JOIN tr_jenis_barang_keluar k ON k.id = 1
                        WHERE b.id_company = $this->id_company $where_bagian
                            AND b.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND b.d_document BETWEEN '$dfrom' AND '$dto' and b.id_jenis_konversi = 1
                        GROUP BY 1,2,3,4,5,6,7,8,9,11
                    ) x
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,16
                    /** transaksi keluar */
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, trb.e_bagian_name,
                            coalesce(a.i_document_new,a.i_document) AS i_document, a.d_document,
                            d.i_document AS i_referensi, d.d_document AS d_referensi, a.e_remark,
                            a.e_customer_name AS bagian_tujuan, k.e_jenis_name,
                            e.i_product_base, e.e_product_basename, f.e_color_name, g.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, h.e_satuan_name, x.i_document as i_document_om
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian trb ON trb.i_bagian = a.i_bagian AND trb.id_company = a.id_company
                    INNER JOIN tm_spb d ON d.id = a.id_document_reff
                    LEFT JOIN tr_product_base e ON e.id = b.id_product
                    LEFT JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company
                    LEFT JOIN tr_size g ON g.id = e.id_size
                    LEFT JOIN tr_satuan h ON h.i_satuan_code = e.i_satuan_code AND h.id_company = e.id_company
                    LEFT JOIN tr_jenis_barang_keluar k ON k.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_sj'
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, trb.e_bagian_name,
                            a.i_document, a.d_document,
                            '-' AS i_referensi, null AS d_referensi, a.e_remark,
                            c2.e_bagian_name AS bagian_tujuan, k.e_jenis_name,
                            e.i_product_base, e.e_product_basename, f.e_color_name, g.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, h.e_satuan_name, x.i_document as i_document_om
                    FROM tm_retur_produksi_gdjd a
                    INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian trb ON trb.i_bagian = a.i_bagian AND trb.id_company = a.id_company
                    /* INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company*/
                    INNER JOIN tr_bagian c2 ON c2.id = a.id_bagian_tujuan
                    LEFT JOIN tr_product_base e ON e.id = b.id_product
                    LEFT JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company
                    LEFT JOIN tr_size g ON g.id = e.id_size
                    LEFT JOIN tr_satuan h ON h.i_satuan_code = e.i_satuan_code AND h.id_company = e.id_company
                    LEFT JOIN tr_jenis_barang_keluar k on k.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_retur_produksi_gdjd'
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' AND trb.i_type = '04'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, trb.e_bagian_name,
                            a.i_document, a.d_document,
                            '-' AS i_referensi, null AS d_referensi, a.e_remark,
                            c2.e_bagian_name AS bagian_tujuan, k.e_jenis_name,
                            e.i_product_base, e.e_product_basename, f.e_color_name, g.e_size_name,
                            b.e_remark AS e_remark_item, b.n_receive AS n_quantity, h.e_satuan_name, x.i_document as i_document_om
                    FROM produksi.tm_pb a
                    INNER JOIN produksi.tm_pb_item b on a.id = b.id_document
                    INNER JOIN produksi.tr_bagian trb on trb.id = a.id_bagian
                    INNER JOIN produksi.tr_bagian c2 on c2.id = a.id_bagian_receive
                    LEFT JOIN tr_product_base e ON e.id = b.id_product
                    LEFT JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company
                    LEFT JOIN tr_size g ON g.id = e.id_size
                    LEFT JOIN tr_satuan h ON h.i_satuan_code = e.i_satuan_code AND h.id_company = e.id_company
                    LEFT JOIN tr_jenis_barang_keluar k ON k.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_pb'
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, trb.e_bagian_name,
                            a.i_document, a.d_document,
                            d.i_document AS i_referensi, d.d_document AS d_referensi, a.e_remark,
                            c2.e_bagian_name AS bagian_tujuan, k.e_jenis_name,
                            e.i_product_base, e.e_product_basename, f.e_color_name, g.e_size_name,
                            b.e_remark AS e_remark_item, b.n_quantity, h.e_satuan_name, x.i_document as i_document_om
                    FROM produksi.tm_sjp a
                    INNER JOIN produksi.tm_sjp_item b ON a.id = b.id_document
                    INNER JOIN produksi.tr_bagian trb on trb.id = a.id_bagian
                    INNER JOIN tm_spmb d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian c2 ON c2.id = d.id_bagian
                    LEFT JOIN tr_product_base e ON e.id = b.id_product
                    LEFT JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company
                    LEFT JOIN tr_size g ON g.id = e.id_size
                    LEFT JOIN tr_satuan h ON h.i_satuan_code = e.i_satuan_code AND h.id_company = e.id_company
                    LEFT JOIN tr_jenis_barang_keluar k on k.id = a.id_Jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_sjp'
                    WHERE a.id_company = $this->id_company $where_bagian
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    /* penerimaan masuk konversi stock */
                    SELECT 'Keluar' AS jenis_transaksi, e_bagian_name,
                        i_document, d_document,
                        '-' AS i_referensi, null::date AS d_referensi, e_remark,
                        '-' AS bagian_tujuan, e_jenis_name,
                        i_product_base, e_product_basename, e_color_name, e_size_name,
                        '' AS e_remark_item, sum(n_quantity) AS n_quantity, e_satuan_name, null as i_document_om
                    FROM (
                        SELECT trb.e_bagian_name, a.i_document, a.d_document, a.e_remark, k.e_jenis_name,
                        g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name, sum(a.n_quantity) AS n_quantity,j.e_satuan_name
                        FROM produksi.tm_konversi_stock a
                        inner join produksi.tr_bagian trb on (trb.i_bagian = a.i_bagian and trb.id_company = a.id_company)
                        LEFT JOIN tr_product_base g ON g.id = a.id_product_base
                        LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                        LEFT JOIN tr_size i ON i.id = g.id_size
                        LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                        LEFT JOIN tr_jenis_barang_keluar k ON k.id = 1
                        WHERE a.id_company = $this->id_company $where_bagian
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto' and a.id_jenis_konversi = 1
                        GROUP BY 1,2,3,4,5,6,7,8,9,11
                        UNION ALL
                        SELECT trb.e_bagian_name, b.i_document, b.d_document, a.e_remark, k.e_jenis_name,
                        g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name, sum(a.n_quantity) AS n_quantity,j.e_satuan_name
                        FROM produksi.tm_konversi_stock_item a
                        INNER JOIN produksi.tm_konversi_stock b on b.id = a.id_document
                        inner join produksi.tr_bagian trb on (trb.i_bagian = b.i_bagian and trb.id_company = b.id_company)
                        LEFT JOIN tr_product_base g ON g.id = a.id_product_base_item
                        LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                        LEFT JOIN tr_size i ON i.id = g.id_size
                        LEFT JOIN tr_satuan j ON j.i_satuan_code = g.i_satuan_code AND j.id_company = g.id_company
                        LEFT JOIN tr_jenis_barang_keluar k ON k.id = 1
                        WHERE b.id_company = $this->id_company $where_bagian
                            AND b.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND b.d_document BETWEEN '$dfrom' AND '$dto' and b.id_jenis_konversi = 2
                        GROUP BY 1,2,3,4,5,6,7,8,9,11
                    ) x
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,16
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    ORDER BY a.d_document $paginate
            SQL;

        // var_dump($sql); die();
        return $sql;
    }

    private function get_sql_data_transaction_gudang_material($ibagian, $dfrom, $dto, $paginate, $search, $i_status)
    {
        $sql = <<<SQL
                SELECT * FROM (
                    /** transaksi masuk */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_btb AS  i_document, a.d_btb AS d_document,
                                a.i_sj_supplier AS i_referensi, a.d_sj_supplier::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                a.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                                c.i_material, c.e_material_name ,
                                b.e_remark AS e_remark_item,
                                CASE
                                    WHEN b.e_operator = '/' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor
                                    /*WHEN b.e_operator = '*' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor*/
                                    ELSE (b.n_quantity + b.n_toleransi) / NULLIF (b.n_faktor,0)
                                END AS n_quantity, /* b.n_quantity + b.n_toleransi AS n_quantity, */ d.e_satuan_name, x.i_document as i_document_om
                    FROM produksi.tm_btb a
                    INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_btb_item b ON (a.id = b.id_btb)
                    INNER JOIN produksi.tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_btb'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_btb BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    /** masuk dari retur cutting */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document AS i_document, a.d_document AS d_document,
                                e.i_document AS i_referensi, a.d_document::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                f.e_bagian_name ||' - '||g.name AS bagian_tujuan, '' AS e_jenis_name,
                                c.i_material, c.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity_terima AS n_quantity, d.e_satuan_name, ''  as i_document_om
                    FROM produksi.tm_terima_retur_cutting a
                    INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_terima_retur_cutting_item b ON (a.id = b.id_document)
                    INNER JOIN produksi.tr_material c ON c.id = b.id_material
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    INNER JOIN tm_cutting_retur e ON e.id = a.id_document_reff
                    INNER JOIN tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                    INNER JOIN public.company g ON g.id = f.id_company
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                c.i_document AS i_referensi, c.d_document::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                c2.e_bagian_name AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, e.e_satuan_name, x.i_document as i_document_om
                    FROM tm_masuk_material a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN tm_masuk_material_item b ON b.id_document = a.id
                    INNER JOIN tm_stb_material c ON c.id = a.id_document_referensi
                    INNER JOIN tr_bagian c2 ON c2.i_bagian = c.i_bagian AND c2.id_company = c.id_company
                    INNER JOIN tr_material d ON d.id = b.id_material
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_material'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                '' AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, e.e_satuan_name, x.i_document as i_document_om
                    FROM tm_masuk_material_hibah a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN tm_masuk_material_hibah_item b ON b.id_document = a.id
                    INNER JOIN tr_material d ON d.id = b.id_material
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_material_hibah'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                c.i_document AS i_referensi, c.d_document::text AS d_referensi, a.i_document_supplier as i_sj_supplier, a.d_supplier::text as d_sj_supplier, a.e_remark,
                                COALESCE(f.e_supplier_name, bg.e_bagian_name) AS bagian_tujuan, '' AS e_jenis_name,
                                dd.i_material, dd.e_material_name,
                                b.e_remark AS e_remark_item, b.n_quantity, p.e_satuan_name, x.i_document as i_document_om
                    FROM tm_masuk_makloon a
                    INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN tm_masuk_makloon_item b ON b.id_document = a.id
                    INNER JOIN tm_keluar_makloon c ON c.id = b.id_document_reff
                    INNER JOIN tm_sj_makloon_keluar_masuk_item d ON d.id = b.id_document_reff_item
                    INNER JOIN tr_material dd ON dd.id = b.id_material
                    INNER JOIN tr_satuan p ON (p.i_satuan_code = dd.i_satuan_code AND dd.id_company = p.id_company)
                    LEFT JOIN tr_supplier f ON f.id = a.id_supplier
                    LEFT JOIN tr_bagian bg ON (bg.i_bagian = c.i_bagian AND c.id_company = bg.id_company)
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_makloon'
                    WHERE a.id_company = $this->id_company
                        AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /*UNION ALL
                    SELECT 'Masuk' AS jenis_transaksi, d.e_bagian_name,
                                a.i_document, a.d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                                e.i_material, e.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, f.e_satuan_name
                    FROM tm_retur_produksi_gdjd a
                    INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                    INNER JOIN tm_retur_produksi_gdjd_item_detail c ON c.id_document = a.id AND c.id_product = b.id_product
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                    INNER JOIN tr_material e ON e.id = c.id_material
                    INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'*/
                    UNION ALL
                    SELECT 'Masuk' AS jenis_transaksi, d.e_bagian_name,
                        a.i_document, a.d_document,
                        c.i_document AS i_referensi, c.d_document::varchar AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                        d2.e_customer_name AS bagian_tujuan, '' AS e_jenis_name,
                        e.i_material, e.e_material_name ,
                        b.e_remark AS e_remark_item, b.n_quantity, f.e_satuan_name, x.i_document as i_document_om
                    FROM tm_bbm_retur a
                    INNER JOIN tm_bbm_retur_item b ON b.id_document = a.id
                    INNER JOIN tm_retur_penjualan c ON (c.id = a.id_referensi)
                    INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                    INNER JOIN tr_customer d2 ON d2.id = a.id_customer
                    INNER JOIN tr_product_base bb ON (bb.id = b.id_product)
                    INNER JOIN tr_material e ON e.id = bb.id_material_jual
                    INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_bbm_retur'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                                a.i_retur_beli AS i_document, a.d_retur AS d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                a.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, e.e_satuan_name, x.i_document as i_document_om
                    FROM tm_retur_belibahanbaku a
                    INNER JOIN tm_retur_belibahanbaku_item b ON b.id_retur_beli = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_material d ON d.i_material = b.i_material AND d.id_company = b.id_company
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_retur_belibahanbaku'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Masuk' AS jenis_transaksi, c.e_bagian_name,
                                a.i_document AS i_document, a.d_document AS d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                cc.e_bagian_name AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_qty_terima as n_quantity, e.e_satuan_name, x.i_document as i_document_om
                    FROM tm_masuk_retur_gudang a
                    INNER JOIN tm_masuk_retur_gudang_item b ON b.id_retur_masuk = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian cc ON cc.i_bagian = a.i_tujuan AND cc.id_company = a.id_company
                    INNER JOIN tr_material d ON d.id = b.id_material AND d.id_company = b.id_company
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_retur_gudang'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT  'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                e.i_document AS i_referensi, e.d_document::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                f.e_bagian_name AS bagian_tujuan, '' AS e_jenis_name,
                                c.i_material, c.e_material_name ,
                                b.e_remark AS e_remark_item,
                                b.n_quantity_konversi AS n_quantity, d.e_satuan_name, '' as i_document_om
                    FROM produksi.tm_penerimaan_dari_grey a
                    INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_penerimaan_dari_grey_item b ON b.id_document = a.id
                    INNER JOIN produksi.tr_material c ON c.id = b.id_material
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    INNER JOIN produksi.tm_stb_grey e ON e.id = a.id_document_ref
                    INNER JOIN produksi.tr_bagian f ON f.i_bagian = e.i_bagian AND f.id_company = e.id_company
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    /** transaksi keluar */
                    SELECT 'Keluar' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                f.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity_keluar AS n_quantity, e.e_satuan_name, x.i_document as i_document_om
                    FROM tm_keluar_makloon a
                    INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN tm_sj_makloon_keluar_item b ON b.id_document = a.id
                    INNER JOIN tr_material d ON d.id = b.id_material_keluar
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tr_supplier f ON f.id = a.id_supplier
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_makloon'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian' AND a.f_jasa = 'f'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                                a.i_document, a.d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                concat (c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, e.e_satuan_name, x.i_document as i_document_om
                    FROM tm_stb_material a
                    INNER JOIN tm_stb_material_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_bagian_receive AND c2.id_company = a.id_company_receive
                    INNER JOIN public.company c3 ON c3.id = c2.id_company
                    INNER JOIN tr_material d ON d.id = b.id_material
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_stb_material'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                                a.i_document, a.d_document,
                                f.i_document AS i_referensi, f.d_document::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                concat (c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, e.e_satuan_name, x.i_document as i_document_om
                    FROM tm_stb_material_cutting a
                    INNER JOIN tm_stb_material_cutting_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_bagian_receive AND c2.id_company = a.id_company_receive
                    INNER JOIN public.company c3 ON c3.id = c2.id_company
                    INNER JOIN tr_material d ON d.id = b.id_material
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tm_fccutting f ON f.id = ANY (a.id_referensi)
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_stb_material_cutting'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /*GROUP BY 1,2,3,4,6,7,8,9,10,11,12,13*/
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                            a.i_document, a.d_document,
                            string_agg(f.i_document,', ') AS i_referensi, string_agg(f.d_document::text, ', ') AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                            concat (c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, '' AS e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, SUM(b.n_quantity) AS n_quantity, e.e_satuan_name, y.i_document as i_document_om
                    FROM tm_stb_material_cutting_new a
                    INNER JOIN tm_stb_material_cutting_item_new b ON b.id_document = a.id
                    INNER JOIN tm_fccutting_material_new ab ON (ab.id = b.id_fccutting_material_new)
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian c2 ON c2.id = a.id_bagian_tujuan
                    INNER JOIN public.company c3 ON c3.id = c2.id_company
                    INNER JOIN tr_material d ON d.id = ab.id_material
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    INNER JOIN tm_fccutting_detail_new x ON (x.id = ab.id_fccutting_detail)
                    LEFT JOIN tm_fccutting_new f ON f.id = x.id_forecast
                    LEFT JOIN tm_order_makloon_material y on a.id = y.id_document_ref and y.table_name = 'tm_stb_material_cutting_new'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1,2,3,4,7,8,9,10,11,12,13,14,/*13*/16,17
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                                a.i_keluar_qc AS i_document, a.d_keluar_qc AS d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                concat (c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, g.e_jenis_name,
                                d.i_material, d.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, e.e_satuan_name, x.i_document as i_document_om
                                FROM tm_keluar_qc a
                    INNER JOIN (
                                SELECT id_keluar_qc id_document, id_material, a.e_remark, sum(n_quantity_product * (1 / NULLIF (v_set,0) * v_gelar)) n_quantity
                                FROM tm_keluar_qc_item a
                                INNER JOIN tr_product_base b ON (b.id = a.id_product)
                                INNER JOIN tr_product_wip c ON (c.i_product_wip = b.i_product_wip AND b.i_color = c.i_color AND c.id_company = b.id_company)
                                INNER JOIN tr_polacutting_new d ON (d.id_product_wip = c.id)
                                INNER JOIN tr_material e ON (e.id = d.id_material)
                                INNER JOIN tm_keluar_qc a2 ON a2.id = a.id_keluar_qc
                                WHERE e.i_kode_group_barang = 'GRB0004'
                                    AND a2.id_company = $this->id_company AND a2.i_bagian = '$ibagian'
                                    AND a2.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                                    AND a2.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                                GROUP BY 1,2,3
                    )b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_tujuan AND c2.id_company = a.id_company_tujuan
                    INNER JOIN public.company c3 ON c3.id = c2.id_company
                    INNER JOIN tr_material d ON d.id = b.id_material
                    INNER JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_qc'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                                coalesce(a.i_document_new,a.i_document) AS i_document, a.d_document,
                                '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                a.e_customer_name AS bagian_tujuan, gg.e_jenis_name,
                                e.i_material, e.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, f.e_satuan_name, x.i_document as i_document_om
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_product_base d ON d.id = b.id_product
                    INNER JOIN tr_material e ON e.id = d.id_material_jual
                    INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
                    INNER JOIN tm_spb g ON g.id = a.id_document_reff
                    LEFT JOIN tr_jenis_barang_keluar gg ON gg.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_sj'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%')
                ORDER BY a.d_document ASC, a.i_document ASC $paginate
        SQL;
        return $sql;
    }

    private function get_sql_data_transaction_gudang_material_sparepart($ibagian, $dfrom, $dto, $paginate, $search, $i_status)
    {
        $sql = <<<SQL
                SELECT * FROM (
                    /** transaksi masuk */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_btb AS  i_document, a.d_btb AS d_document,
                                a.i_sj_supplier AS i_referensi, a.e_remark,
                                a.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                                c.i_material, c.e_material_name ,
                                b.e_remark AS e_remark_item,
                                CASE
                                    WHEN b.e_operator = '/' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor
                                    /*WHEN b.e_operator = '*' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor*/
                                    ELSE (b.n_quantity + b.n_toleransi) / NULLIF (b.n_faktor,0)
                                END AS n_quantity, /* b.n_quantity + b.n_toleransi AS n_quantity, */ d.e_satuan_name, x.i_document as i_document_om
                    FROM produksi.tm_btb a
                    INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_btb_item b ON (a.id = b.id_btb)
                    INNER JOIN produksi.tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_btb'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_btb BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                                coalesce(a.i_document_new,a.i_document) AS i_document, a.d_document,
                                '' AS i_referensi, a.e_remark,
                                a.e_customer_name AS bagian_tujuan, gg.e_jenis_name,
                                e.i_material, e.e_material_name ,
                                b.e_remark AS e_remark_item, b.n_quantity, f.e_satuan_name, x.i_document as i_document_om
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_product_base d ON d.id = b.id_product
                    INNER JOIN tr_material e ON e.id = d.id_material_jual
                    INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
                    INNER JOIN tm_spb g ON g.id = a.id_document_reff
                    LEFT JOIN tr_jenis_barang_keluar gg ON gg.id = a.id_jenis_barang_keluar
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_sj'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    UNION ALL
                    SELECT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                        a.i_document, a.d_document,
                        '-' AS i_referensi, '' as e_remark,
                        a.e_remark AS bagian_tujuan, 'Penggunaan Material' as e_jenis_name,
                        e.i_material, e.e_material_name ,
                        b.e_remark AS e_remark_item, b.n_quantity, f.e_satuan_name, x.i_document as i_document_om
                    FROM tm_stb_sparepart a
                    INNER JOIN tm_stb_sparepart_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                    INNER JOIN tr_material e ON e.id = b.id_material
                    INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
                    LEFT JOIN tm_order_makloon_material x on a.id = x.id_document_ref and x.table_name = 'tm_stb_sparepart'
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%')
                ORDER BY a.d_document ASC, a.i_document ASC $paginate
        SQL;
        return $sql;
    }

    private function get_sql_data_transaction_gudang_material_as_product($ibagian, $dfrom, $dto, $paginate, $search, $i_status)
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
                        )
                        /** transaksi masuk */
                        SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                    a.i_document, a.d_document,
                                    c.i_document AS i_referensi, c.d_document::text AS d_referensi, a.i_document_supplier as i_sj_supplier, a.d_supplier::text as d_sj_supplier, a.e_remark,
                                    f.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                                    b.e_remark AS e_remark_item, b.n_quantity, p.e_satuan_name, x.i_document as i_document_om
                        FROM tm_masuk_makloon a
                        INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                        INNER JOIN tm_masuk_makloon_item b ON b.id_document = a.id
                        INNER JOIN tm_keluar_makloon c ON c.id = b.id_document_reff
                        INNER JOIN tm_sj_makloon_keluar_masuk_item d ON d.id = b.id_document_reff_item
                        INNER JOIN CTE p ON p.id_product_wip = d.id_product
                        INNER JOIN tr_supplier f ON f.id = a.id_supplier
                        LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_makloon'
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        /** masuk dari retur cutting */
                        SELECT DISTINCT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                    a.i_document, a.d_document,
                                    c.i_document AS i_referensi, c.d_document::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                    f.e_bagian_name||' - '||g.name AS bagian_tujuan, '' AS e_jenis_name,
                                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                                    b.e_remark AS e_remark_item, (b.n_quantity_terima/bb.v_gelar) AS n_quantity, p.e_satuan_name,
                                    '' as i_document_om
                        FROM tm_terima_retur_cutting a
                        INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                        INNER JOIN tm_terima_retur_cutting_item b ON b.id_document = a.id
                        INNER JOIN tr_polacutting_new bb ON bb.id_product_wip = b.id_product_wip AND bb.id_material = b.id_material AND bb.v_set = b.v_set AND bb.v_gelar = b.v_gelar
                        INNER JOIN tm_cutting_retur c ON c.id = a.id_document_reff
                        INNER JOIN tm_cutting_retur_item cc ON cc.id_document = c.id AND cc.id_product_wip = b.id_product_wip AND cc.id_material = b.id_material
                        INNER JOIN CTE p ON p.id_product_wip = b.id_product_wip
                        INNER JOIN tr_bagian f ON f.i_bagian = c.i_bagian AND f.id_company = c.id_company
                        INNER JOIN public.company g ON g.id = f.id_company
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                    a.i_document, a.d_document,
                                    c.i_document AS i_referensi, c.d_document::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                    c2.e_bagian_name AS bagian_tujuan, '' AS e_jenis_name,
                                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                                    b.e_remark AS e_remark_item, b.n_quantity, p.e_satuan_name, x.i_document as i_document_om
                        FROM tm_masuk_material a
                        INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                        INNER JOIN tm_masuk_material_item b ON b.id_document = a.id
                        LEFT JOIN tm_stb_material c ON c.id = a.id_document_referensi
                        LEFT JOIN tr_bagian c2 ON c2.i_bagian = c.i_bagian AND c2.id_company = c.id_company
                        LEFT JOIN tm_stb_material_item c3 ON c3.id = b.id_item_stb
                        LEFT JOIN tm_memo_permintaan_item c4 ON c4.id = c3.id_referensi_item
                        INNER JOIN CTE p ON p.id_product_wip = c4.id_product
                        LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_masuk_material'
                        WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT 'Masuk' AS jenis_transaksi, d.e_bagian_name,
                                    a.i_document, a.d_document,
                                    '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                    d2.e_bagian_name AS bagian_tujuan, g.e_jenis_name,
                                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                                    b.e_remark AS e_remark_item, b.n_quantity, p.e_satuan_name, x.i_document as i_document_om
                        FROM tm_retur_produksi_gdjd a
                        INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
                        INNER JOIN tr_bagian d2 ON d2.i_bagian = a.i_tujuan AND d2.id_company = a.id_company
                        INNER JOIN CTE p ON id_product_base = b.id_product
                        LEFT JOIN tr_jenis_barang_keluar g ON g.id = a.id_jenis_barang_keluar
                        LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_retur_produksi_gdjd'
                        WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        /** transaksi keluar */
                        SELECT 'Keluar' AS jenis_transaksi, a2.e_bagian_name,
                                    a.i_document, a.d_document,
                                    '' AS i_referensi, '' AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                    f.e_supplier_name AS bagian_tujuan, '' AS e_jenis_name,
                                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                                    b.e_remark AS e_remark_item, b.n_quantity_keluar AS n_quantity, p.e_satuan_name, x.i_document as i_document_om
                        FROM tm_keluar_makloon a
                        INNER JOIN produksi.tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                        INNER JOIN tm_sj_makloon_keluar_item b ON b.id_document = a.id
                        INNER JOIN CTE p ON p.id_product_wip = b.id_product
                        INNER JOIN tr_supplier f ON f.id = a.id_supplier
                        LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_keluar_makloon'
                        WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian' AND a.f_jasa = 'f'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        SELECT DISTINCT 'Keluar' AS jenis_transaksi, c.e_bagian_name,
                                    a.i_document, a.d_document,
                                    c5.i_document AS i_referensi, c5.d_document::text AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier, a.e_remark,
                                    concat (c2.e_bagian_name, ' - ', c3.name) AS bagian_tujuan, '' AS e_jenis_name,
                                    p.i_product_base, p.e_product_basename, p.e_color_name, p.e_size_name,
                                    b.e_remark AS e_remark_item, c4.n_quantity_product AS n_quantity, p.e_satuan_name, x.i_document as i_document_om
                        FROM tm_stb_material a
                        INNER JOIN tm_stb_material_item b ON b.id_document = a.id
                        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                        INNER JOIN tr_bagian c2 ON c2.i_bagian = a.i_bagian_receive AND c2.id_company = a.id_company_receive
                        INNER JOIN public.company c3 ON c3.id = c2.id_company
                        INNER JOIN tm_memo_permintaan_item c4 ON c4.id = b.id_referensi_item
                        INNER JOIN tm_memo_permintaan c5 ON c5.id = c4.id_document
                        INNER JOIN CTE p ON p.id_product_wip = c4.id_product
                        LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_stb_material'
                        WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                            AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        UNION ALL
                        select 'Keluar' as jenis_transaksi,  e_bagian_name, i_document, d_document, i_reff AS i_referensi, d_reff AS d_referensi, '' as i_sj_supplier, '' as d_sj_supplier,
                        x.e_remark, tujuan AS bagian_tujuan,  '' as e_jenis_name, p.i_product_base , p.e_product_basename,
                        z.e_color_name, aa.e_size_name, x.e_remark_item, x.n_qty_product AS n_quantity, ab.e_satuan_name, x.i_document_om
                        from (
                            SELECT distinct a.id, c.e_bagian_name, a.i_document, a.d_document, string_agg(distinct f.i_document, ',') as i_reff,
                            string_agg(distinct f.d_document::text, ',') as d_reff,
                            g.e_bagian_name as tujuan, e.id_product_wip, round(b.n_quantity * d.v_set / d.v_gelar,2) as n_qty_product , a.e_remark,
                            b.e_remark AS e_remark_item, x.i_document as i_document_om
                            FROM tm_stb_material_cutting_new a
                            inner join tm_stb_material_cutting_item_new b on (a.id = b.id_document)
                            inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
                            inner join tm_fccutting_material_new d on (b.id_fccutting_material_new = d.id)
                            inner join tm_fccutting_detail_new e on (d.id_fccutting_detail = e.id)
                            inner join tm_fccutting_new f on (e.id_forecast = f.id)
                            inner join tr_bagian g on (a.id_bagian_tujuan = g.id)
                            LEFT JOIN tm_order_makloon_barang_jadi x on a.id = x.id_document_ref and x.table_name = 'tm_stb_material_cutting_new'
                            where a.id_company = $this->id_company
                            AND a.i_bagian = '$ibagian'
                            and a.d_document between '$dfrom' and '$dto' and a.i_status = '$i_status'
                            group by 1,2,3,4,7,8,9,10,11,12
                        ) as x
                        inner join tr_product_wip y on (x.id_product_wip = y.id)
                        inner join tr_color z on (y.i_color = z.i_color and y.id_company = z.id_company)
                        left join tr_size aa on (y.id_size = aa.id )
                        inner join tr_satuan ab on (y.i_satuan_code = ab.i_satuan_code and y.id_company = ab.id_company)
                        INNER JOIN CTE p ON (x.id_product_wip = p.id_product_wip)
                    ) a
                    WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                    OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                    OR a.i_product_base ILIKE '%$search%' OR a.e_product_basename ILIKE '%$search%'
                    OR a.bagian_tujuan ILIKE '%$search%')
                    ORDER BY a.d_document ASC, a.i_document ASC $paginate
        SQL;

        return $sql;
    }

    private function get_sql_data_transaction_gudang_benang($ibagian, $dfrom, $dto, $paginate, $search, $i_status)
    {
        $sql = <<<SQL
                SELECT * FROM (
                    /** transaksi masuk */
                    /** penerimaan retur warping */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                e.i_document AS i_referensi, e.d_document::text AS d_referensi,
                                '' AS i_sj_supplier, '' AS d_sj_supplier,
                                a.e_remark,
                                e2.e_bagian_name AS bagian_tujuan, 'Retur' AS e_jenis_name,
                                c.i_material, c.e_material_name,
                                b.e_remark AS e_remark_item,
                                b.n_quantity, d.e_satuan_name, '' as i_document_om
                    FROM produksi.tm_masuk_retur_warping a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_masuk_retur_warping_item b ON b.id_document = a.id
                    INNER JOIN produksi.tr_material c ON c.id = b.id_material
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    INNER JOIN produksi.tm_stb_warping e ON e.id = a.id_document_ref
                    INNER JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** penerimaan retur warping */
                    UNION ALL
                    /** penerimaan retur knitting */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                e.i_document AS i_referensi, e.d_document::text AS d_referensi,
                                '' AS i_sj_supplier, '' AS d_sj_supplier,
                                a.e_remark,
                                e2.e_bagian_name AS bagian_tujuan, 'Retur' AS e_jenis_name,
                                c.i_material, c.e_material_name,
                                b.e_remark AS e_remark_item,
                                b.n_quantity, d.e_satuan_name, '' as i_document_om
                    FROM produksi.tm_masuk_retur_knitting a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_masuk_retur_knitting_item b ON b.id_document = a.id
                    INNER JOIN produksi.tr_material c ON c.id = b.id_material
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    INNER JOIN produksi.tm_stb_knitting e ON e.id = a.id_document_ref
                    INNER JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** penerimaan retur knitting */
                    UNION ALL
                    /** masuk makloon */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_document, a.d_document,
                                e.i_document AS i_referensi, e.d_document::text AS d_referensi,
                                '' AS i_sj_supplier, '' AS d_sj_supplier,
                                a.e_remark,
                                e2.e_bagian_name AS bagian_tujuan, '' AS e_jenis_name,
                                c.i_material, c.e_material_name,
                                b.e_remark AS e_remark_item,
                                b.n_quantity, d.e_satuan_name, '' as i_document_om
                    FROM produksi.tm_masuk_makloon_gudang_benang a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_masuk_makloon_gudang_benang_item b ON b.id_document = a.id
                    INNER JOIN tr_material c ON c.id = b.id_material
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    INNER JOIN produksi.tm_keluar_makloon_gudang_benang e ON e.id = a.id_document_ref
                    INNER JOIN tr_bagian e2 ON e2.i_bagian = e.i_bagian AND e2.id_company = e.id_company
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** masuk makloon */
                    UNION ALL
                    /** penerimaan pembelian */
                    SELECT 'Masuk' AS jenis_transaksi, a2.e_bagian_name,
                                a.i_pp AS i_document, a.d_pp AS d_document,
                                '' AS i_referensi, ''::text AS d_referensi,
                                '' AS i_sj_supplier, '' AS d_sj_supplier,
                                a.e_remark,
                                '' AS bagian_tujuan, '' AS e_jenis_name,
                                c.i_material, c.e_material_name,
                                b.e_remark AS e_remark_item,
                                b.n_quantity, d.e_satuan_name, '' as i_document_om
                    FROM produksi.tm_pp a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN produksi.tm_pp_item b ON b.id_pp = a.id
                    INNER JOIN produksi.tr_material c ON c.i_material = b.i_material AND c.id_company = b.id_company
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_pp BETWEEN '$dfrom' AND '$dto'
                    /** penerimaan pembelian */
                    UNION ALL
                    /** transaksi keluar */
                    /** STB Gudang Benang */
                    SELECT 'Keluar' AS jenis_transaksi, a2.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, ''::text AS d_referensi,
                        '' AS i_sj_supplier, '' AS d_sj_supplier,
                        a.e_remark,
                        e.e_bagian_name AS bagian_tujuan, 'BAGUS' AS e_jenis_name,
                        c.i_material, c.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, d.e_satuan_name, '' as i_document_om
                    FROM tm_stb_gudang_benang a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN tm_stb_gudang_benang_item b ON b.id_document = a.id
                    INNER JOIN tr_material c ON c.id = b.id_material
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    INNER JOIN tr_bagian e ON e.id = a.id_bagian_tujuan
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** STB Gudang Benang */
                    UNION ALL
                    /** keluar makloon */
                    SELECT 'Keluar' AS jenis_transaksi, a2.e_bagian_name,
                        a.i_document, a.d_document,
                        '' AS i_referensi, ''::text AS d_referensi,
                        '' AS i_sj_supplier, '' AS d_sj_supplier,
                        a.e_remark,
                        e.e_supplier_name AS bagian_tujuan, 'BAGUS' AS e_jenis_name,
                        c.i_material, c.e_material_name,
                        b.e_remark AS e_remark_item, b.n_quantity, d.e_satuan_name, '' as i_document_om
                    FROM tm_keluar_makloon_gudang_benang a
                    INNER JOIN tr_bagian a2 ON a2.i_bagian = a.i_bagian AND a2.id_company = a.id_company
                    INNER JOIN tm_keluar_makloon_gudang_benang_item b ON b.id_document = a.id
                    INNER JOIN tr_material c ON c.id = b.id_material
                    INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                    INNER JOIN tr_supplier e ON e.id = a.id_supplier
                    WHERE a.id_company = $this->id_company AND a.i_bagian = '$ibagian'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** keluar makloon */
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_material ILIKE '%$search%' OR a.e_material_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%')
                ORDER BY a.d_document ASC, a.i_document ASC $paginate
        SQL;
        return $sql;
    }

    public function get_list_supplier_group($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_supplier_group, e_supplier_group_name FROM tr_supplier_group WHERE f_status_cari = 't' AND id_company = $id_company";
        return $this->db->query($sql);
    }

    public function get_detail_bagian($i_bagian, $column_name = '')
    {
        $select = "*";

        if ($column_name == 'i_kode_group_barang') {
            $select = "COALESCE (b.i_kode_group_barang, '') i_kode_group_barang";
        }

        if ($column_name == 'i_type') {
            $select = "a.i_type";
        }

        $sql = <<<SQL
                SELECT $select
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE id_company = $this->id_company AND i_bagian = '$i_bagian'
        SQL;

        if ($select != '*') {
            return $this->db->query($sql)->row()->$column_name ?? '';
        }

        return $this->db->query($sql)->row();
    }


    public function get_kartu_stock_material($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $ibagian, $i_status = '6', $id_material)
    {
        $id_company = $this->id_company;

        $sql = <<<SQL
            SELECT
                f.*,
                a.i_material,
                a.e_material_name,
                b.e_satuan_name
            FROM tr_material a
            INNER JOIN tr_satuan b ON a.i_satuan_code = b.i_satuan_code AND b.id_company = a.id_company
            INNER JOIN tr_bagian c ON c.i_bagian = '$ibagian' AND a.id_company=c.id_company
            INNER JOIN tr_type d ON d.i_type = c.i_type
                AND d.i_kode_group_barang = a.i_kode_group_barang /* allow terima material dari gudang lain, jahit -> packing*/
            INNER JOIN f_mutasi_material_kartu_git_new(
                '$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$ibagian', '$i_status',  '', '$id_material'
                ) f ON f.id_material = a.id
            WHERE a.id = $id_material
            -- ORDER BY d_document ASC NULLS FIRST, id_transaksi ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_kartu_stock_material_tekstil($i_periode, $d_jangka_awal, $d_jangka_akhir, $d_from, $d_to, $ibagian, $i_status = '6', $id_material)
    {
        $id_company = $this->id_company;

        $sql = <<<SQL
            SELECT
                f.*,
                a.i_material,
                a.e_material_name,
                b.e_satuan_name
            FROM tr_material a
            INNER JOIN tr_satuan b ON a.i_satuan_code = b.i_satuan_code AND b.id_company = a.id_company
            INNER JOIN tr_bagian c ON c.i_bagian = '$ibagian' AND a.id_company=c.id_company
            INNER JOIN tr_type d ON d.i_type = c.i_type
                AND d.i_kode_group_barang = a.i_kode_group_barang /* allow terima material dari gudang lain, jahit -> packing*/
            INNER JOIN f_mutasi_material_tekstil_kartu(
                '$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$ibagian', '$i_status',  '', '$id_material'
                ) f ON f.id_material = a.id
            WHERE a.id = $id_material
            -- ORDER BY d_document ASC NULLS FIRST, id_transaksi ASC
        SQL;

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function get_material($id)
    {
        $sql = <<<SQL
            SELECT a.*
            FROM tr_material a
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function exp_surat_jalan_view($id)
    {
        $sql = <<<SQL
            SELECT a.i_document, c.i_customer, c.e_customer_name, d.i_area, d.e_area, e.e_city_name,
                f.i_product_base, f.e_product_basename, g.e_color_name, h.e_size_name, b.n_quantity
            FROM tm_sj a
            INNER JOIN tm_sj_item b ON b.id_document = a.id
            INNER JOIN tr_customer c ON c.id = a.id_customer
            LEFT JOIN tr_area d ON d.id = c.id_area
            LEFT JOIN tr_city e ON e.id = c.id_city
            INNER JOIN tr_product_base f ON f.id = b.id_product
            INNER JOIN tr_color g ON g.i_color = f.i_color AND g.id_company = f.id_company
            LEFT JOIN tr_size h ON h.id = f.id_size
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    private function get_sql_mutasi_hpp($id_company, $dfrom, $dto, $search = '')
    {
        $sql = <<<SQL
            WITH
                PRODUCT AS (
                    SELECT a.id, a.i_product_base, a.e_product_basename, b.e_color_name, c.e_size_name
                    FROM tr_product_base a
                    INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                    LEFT JOIN tr_size c ON c.id = a.id_size
                    WHERE a.id_company = $id_company AND a.f_status = 't'
                ),
                PEMBELIAN AS (
                    /** pembelian barang jadi Distributor */
                    SELECT
                        TRUE AS f_beli, b.id_product,
                        ROUND(b.v_price_manual, 2)::numeric AS v_price_manual,
                        round(b.v_total_diskon, 2)::NUMERIC AS v_total_diskon,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                        b.n_quantity::numeric AS n_quantity_beli
                    FROM tm_faktur_pembelian_barang_jadi a
                    INNER JOIN tm_faktur_pembelian_barang_jadi_item b ON b.id_document = a.id
                    INNER JOIN tm_btb_distributor c ON c.id = b.id_btb_distributor
                    INNER JOIN tr_bagian d ON d.i_bagian = c.i_bagian AND d.id_company = c.id_company
                    WHERE a.id_company = $id_company
                        AND a.i_status IN ('6','11')
                        /*AND to_char(a.d_document, 'YYYY-MM') = '2025-10'*/
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    /** pembelian barang jadi Distributor */
                    UNION ALL
                    /* PENERIMAAN DARI SUPPLIER BTB */
                    SELECT
                        TRUE AS f_beli,
                        b.id_product_base,
                        b.v_price_manual,
                        b.v_total_diskon,
                        COALESCE(a.d_btb::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                        b.n_quantity
                    FROM produksi.tm_btb a
                    INNER JOIN (
                            SELECT a.id_company, a.id_btb, b.id_product_base, a.n_quantity + a.n_toleransi AS n_quantity,
                                COALESCE(d.v_price_manual, a.v_price, 0)  v_price_manual,
                                COALESCE(d.v_total_diskon, 0) v_total_diskon
                            FROM produksi.tm_btb_item a
                            INNER JOIN produksi.tr_material b on (b.i_material = a.i_material and b.id_company = a.id_company)
                            INNER JOIN produksi.tr_product_base c ON c.id = b.id_product_base AND c.f_status = 't'
                            LEFT JOIN (
                                        SELECT b.id_btb, b.i_material, b.v_price_manual, b.v_total_diskon
                                        FROM tm_notabtb a
                                        INNER JOIN tm_notabtb_item b ON b.id_btb = a.id
                                        WHERE a.id_company = $id_company AND a.i_status = '6'
                                        ORDER BY 1 DESC
                            ) d ON d.id_btb = a.id_btb AND d.i_material = a.i_material
                            WHERE a.id_company = $id_company
                            ORDER BY 1 DESC
                    ) b ON (a.id = b.id_btb)
                    WHERE a.d_btb BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = '6'
                    AND a.id_company = $id_company
                    /* PENERIMAAN DARI SUPPLIER BTB */
                    UNION ALL
                    /** hitung dari mutasi jangka + harga */
                    SELECT
                        false AS f_beli,
                        x.id_product_base AS id_product,
                        COALESCE(x.v_price_manual, 0) v_price_manual,
                        COALESCE(x.v_total_diskon, 0) v_total_diskon,
                        x.d_entry,
                        x.n_quantity
                    FROM (
                            /** saldo awal */
                            SELECT id_product_base, v_price AS v_price_manual, v_total_diskon, d_entry, n_saldo_awal AS n_quantity
                            FROM tm_mutasi_saldoawal_hpp
                            WHERE id_company = $id_company AND e_mutasi_periode = to_char('$dfrom'::date, 'YYYYMM')
                            UNION ALL
                            /** saldo awal */
                            /* PENERIMAAN DARI PACKING BAGUS */
                                SELECT
                                    b.id_product_base,
                                    COALESCE(0) AS v_price_manual,
                                    COALESCE(0) AS v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    b.n_quantity
                                FROM produksi.tm_masuk_gudang_jadi a
                                INNER JOIN produksi.tm_masuk_gudang_jadi_item b ON b.id_document = a.id
                                INNER JOIN produksi.tr_bagian ab ON (ab.id = a.id_bagian_pengirim)
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status::TEXT = '6'
                                AND a.id_company = $id_company
                                AND a.id_jenis_barang_keluar = '1'
                                AND ab.i_type IN ('12', '36')
                                UNION ALL
                                SELECT
                                    c.id_product AS id_product_base,
                                    COALESCE(cc.v_price_manual, 0) v_price_manual,
                                    coalesce(cc.v_diskon, 0) v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    ((c.n_quantity_bundling / d.n_quantity_product) * b.n_quantity)::int AS n_quantity
                                FROM produksi.tm_masuk_gudang_jadi a
                                INNER JOIN (
                                            SELECT DISTINCT id_company, id_document, id_product_base AS id_product_base, n_quantity
                                            FROM produksi.tm_masuk_gudang_jadi_item
                                ) b ON (a.id = b.id_document)
                                RIGHT JOIN (
                                            SELECT id_keluar_qc, id_keluar_qc_item, id_product, n_quantity_bundling
                                            FROM produksi.tm_keluar_qc_bundling a
                                            LEFT JOIN produksi.tr_product_bundling_item b ON b.id_product_base = a.id_product
                                            WHERE b.id_product_base IS NULL
                                            /* WHERE id_product NOT IN (
                                                                    SELECT id_product_base
                                                                    FROM produksi.tr_product_bundling_item
                                                                    ) */
                                            ORDER BY 1 DESC
                                ) c ON (a.id_document_reff = c.id_keluar_qc)
                                RIGHT JOIN produksi.tm_keluar_qc_item d ON (c.id_keluar_qc_item = d.id AND b.id_product_base = d.id_product)
                                INNER JOIN produksi.tr_bagian ab ON (ab.id = a.id_bagian_pengirim)
                                LEFT JOIN (
                                            SELECT b.id_document_ref, b.id_product_base, b.v_price_manual, b.v_diskon
                                            FROM tm_faktur_makloon_barang_jadi a
                                            INNER JOIN tm_faktur_makloon_barang_jadi_item b ON b.id_document = a.id
                                            WHERE a.id_company = $id_company
                                            AND b.table_name = 'tm_masuk_gudang_jadi'
                                            AND a.i_status IN ('6', '11')
                                            ORDER BY 1 DESC
                                ) cc ON cc.id_document_ref = a.id AND cc.id_product_base = b.id_product_base
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status::TEXT = '6'
                                AND a.id_company = $id_company
                                AND a.id_jenis_barang_keluar = '1'
                                AND ab.i_type IN ('12', '36')
                                /* PENERIMAAN DARI PACKING BAGUS */
                                UNION ALL
                                /* PENERIMAAN DARI PACKING HASIL PERBAIKAN */
                                SELECT
                                    b.id_product_base,
                                    coalesce(0) AS v_price_manual,
                                    coalesce(0) AS v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    b.n_quantity
                                FROM produksi.tm_masuk_gudang_jadi a
                                INNER JOIN produksi.tm_masuk_gudang_jadi_item b ON b.id_document = a.id
                                INNER JOIN produksi.tr_bagian ab ON (ab.id = a.id_bagian_pengirim)
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status::TEXT = '6'
                                AND a.id_company = $id_company
                                AND a.id_jenis_barang_keluar = '2'
                                AND ab.i_type IN ('12', '36')
                                UNION ALL
                                SELECT
                                    c.id_product AS id_product_base,
                                    coalesce(0) AS v_price_manual,
                                    coalesce(0) AS v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    ((c.n_quantity_bundling / d.n_quantity_product) * b.n_quantity)::int AS n_quantity
                                FROM produksi.tm_masuk_gudang_jadi a
                                INNER JOIN (
                                            SELECT DISTINCT id_company, id_document, id_product_base AS id_product_base, n_quantity
                                            FROM produksi.tm_masuk_gudang_jadi_item) b ON (a.id = b.id_document)
                                RIGHT JOIN (SELECT id_keluar_qc, id_keluar_qc_item, id_product, n_quantity_bundling FROM produksi.tm_keluar_qc_bundling WHERE id_product NOT IN (SELECT id_product_base FROM produksi.tr_product_bundling_item )) c ON (a.id_document_reff = c.id_keluar_qc )
                                RIGHT JOIN produksi.tm_keluar_qc_item d ON (c.id_keluar_qc_item = d.id AND b.id_product_base = d.id_product)
                                INNER JOIN produksi.tr_bagian ab ON (ab.id = a.id_bagian_pengirim)
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                    AND a.i_status::TEXT = '6' AND a.id_company = $id_company
                                    AND a.id_jenis_barang_keluar = '2'
                                    AND ab.i_type IN ('12', '36')
                                /* PENERIMAAN DARI PACKING PERBAIKAN */
                                UNION ALL
                                /* PENERIMAAN DARI WIP GRADE B */
                                SELECT
                                    b.id_product_base,
                                    coalesce(0) AS v_price_manual,
                                    coalesce(0) AS v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    b.n_quantity
                                FROM produksi.tm_masuk_gudang_jadi a
                                INNER JOIN produksi.tr_bagian ab ON (ab.id = a.id_bagian_pengirim)
                                INNER JOIN (
                                            SELECT DISTINCT
                                                id_company, id_document, id_product_base, n_quantity
                                            FROM produksi.tm_masuk_gudang_jadi_item
                                ) b ON (a.id = b.id_document)
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status::TEXT = '6' AND a.id_company = $id_company AND a.id_jenis_barang_keluar = '3'
                                AND ab.i_type = '23'
                                /* PENERIMAAN DARI WIP GRADE B */
                                UNION ALL
                                /* PENERIMAAN DARI RETUR CUSTOMER */
                                SELECT
                                    b.id_product,
                                    COALESCE(l1.v_price_manual, 0) v_price_manual,
                                    COALESCE(l1.v_total_diskon, 0) v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    b.n_quantity
                                FROM produksi.tm_bbm_retur a
                                INNER JOIN produksi.tm_bbm_retur_item b ON a.id = b.id_document
                                INNER JOIN produksi.tm_retur_penjualan c ON c.id = b.id_referensi
                                INNER JOIN produksi.tm_retur_penjualan_item d ON d.id_document = c.id
                                    AND d.id_product = b.id_product
                                INNER JOIN tm_nota_penjualan e ON e.id = d.id_referensi
                                LEFT JOIN LATERAL (
                                            SELECT  id_product_base, v_price AS v_price_manual, v_total_diskon, d_entry, n_saldo_awal AS n_quantity
                                            FROM tm_mutasi_saldoawal_hpp
                                            WHERE id_product_base = b.id_product
                                            AND d_entry::date <= e.d_document::date ORDER BY d_entry DESC LIMIT 1
                                ) l1 ON TRUE
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status::TEXT = '6'
                                AND a.id_company = $id_company
                                /* PENERIMAAN DARI RETUR CUSTOMER */
                                UNION ALL
                                /* PENERIMAAN SJP DARI PUSAT
                                * support RFID, hitung dari status receive
                                * */
                                SELECT
                                    b.id_product,
                                    coalesce(bc.v_price, 0) v_price_manual,
                                    coalesce(0) v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    b.n_quantity_receive n_quantity
                                FROM produksi.tm_sjp a
                                INNER JOIN produksi.tm_sjp_item b ON b.id_document = a.id
                                INNER JOIN produksi.tm_spmb bb ON bb.id = a.id_document_reff
                                INNER JOIN produksi.tm_spmb_item bc ON bc.id_document = bb.id
                                    AND bc.id_product = b.id_product
                                INNER JOIN produksi.tr_bagian c ON c.id = bb.id_bagian
                                WHERE a.d_receive BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status_receive = '6'
                                AND a.id_company = $id_company
                                /* PENERIMAAN SJP DARI PUSAT */
                                UNION ALL
                                /* PENERIMAAN RETUR DARI CABANG
                                * support RFID, hitung dari status receive
                                * */
                                SELECT
                                    b.id_product,
                                    COALESCE(b.v_price, 0) AS v_price_manual,
                                    coalesce(0) AS v_total_diskon,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    n_receive AS n_quantity
                                FROM produksi.tm_pb a
                                INNER JOIN produksi.tm_pb_item b on a.id = b.id_document
                                INNER JOIN produksi.tr_bagian c on (c.id = a.id_bagian_receive)
                                WHERE a.d_receive BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status_receive = '6'
                                AND a.id_company = $id_company
                                /* PENERIMAAN RETUR DARI CABANG */
                                /*UNION ALL*/
                                /* PENERIMAAN DARI KONVERSI STOCK */
                                /*SELECT
                                    a.id_product_base,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    n_quantity
                                FROM produksi.tm_konversi_stock a
                                INNER JOIN produksi.tr_bagian c on (c.i_bagian = a.i_bagian and c.id_company = a.id_company)
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status::TEXT = '6' AND a.id_company = $id_company
                                AND c.i_bagian = 'GDJD05'
                                AND a.id_jenis_konversi = 2
                                UNION ALL
                                SELECT
                                    a.id_product_base_item as id_product_base,
                                    COALESCE(b.d_document::text||' '||to_char(b.d_entry, 'HH24:MI:SS.MS'), b.d_entry::text)::timestamp AS d_entry,
                                    a.n_quantity
                                FROM produksi.tm_konversi_stock_item a
                                INNER JOIN produksi.tm_konversi_stock b on b.id = a.id_document
                                INNER JOIN produksi.tr_bagian c on (c.i_bagian = b.i_bagian and c.id_company = b.id_company)
                                WHERE b.d_document BETWEEN '$dfrom' AND '$dto'
                                AND b.i_status::TEXT = ANY (string_to_array('6', ',')) AND b.id_company = $id_company
                                AND c.i_bagian = 'GDJD05' and b.id_jenis_konversi = 1*/
                    ) x
                ),
                PENJUALAN AS (
                    /* nota penjualan */
                    /*SELECT
                        b.id_product, SUM(b.n_quantity)::numeric AS n_quantity_jual
                    FROM tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON b.id_document = a.id
                    WHERE a.id_company = $this->id_company
                        AND a.i_status IN ('6')
                        AND to_char(a.d_document, 'YYYY-MM') = '2025-10'
                    GROUP BY 1*/
                    /* nota penjualan */
                    /* ambil dari fungsi mutasi jangka */
                    SELECT
                        id_product, SUM(n_quantity)::numeric AS n_quantity_jual
                    FROM (
                            /******* START KELUAR **********/
                            /* KIRIM KE CUSTOMER BAGUS */
                            SELECT
                                b.id_product,
                                COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                b.n_quantity
                            FROM produksi.tm_sj a
                            INNER JOIN produksi.tm_sj_item b ON (a.id = b.id_document)
                            INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                            inner join produksi.tm_spb d on (a.id_document_reff = d.id)
                            WHERE a.d_document BETWEEN '$dfrom' AND '$dto' AND a.id_jenis_barang_keluar = '1'
                                AND c.i_type = '04'
                                AND a.i_status::TEXT = '6'
                                AND a.id_company = $id_company
                                AND a.f_jasa = 'f' and d.f_kons = 'f'
                            /* KIRIM KE CUSTOMER BAGUS */
                            UNION ALL
                            /* KIRIM KE CUSTOMER GRADE B */
                            SELECT
                                b.id_product,
                                COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                b.n_quantity
                            FROM produksi.tm_sj a
                            INNER JOIN produksi.tm_sj_item b ON (a.id = b.id_document)
                            INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                            inner join produksi.tm_spb d on (a.id_document_reff = d.id)
                            WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.id_jenis_barang_keluar = '3'
                                AND c.i_type = '04'
                                AND a.i_status::TEXT = '6'
                                AND a.id_company = $id_company
                                AND a.f_jasa = 'f' and d.f_kons = 't'
                            /* KIRIM KE CUSTOMER GRADE B */
                            UNION ALL
                            /* KIRIM RETUR KE PACKING*/
                            SELECT
                                b.id_product AS id_product_base,
                                COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                b.n_quantity
                            FROM produksi.tm_retur_produksi_gdjd a
                            INNER JOIN produksi.tr_bagian g ON (g.i_bagian = a.i_bagian AND a.id_company = g.id_company)
                            INNER JOIN (
                                        SELECT DISTINCT
                                            id_company, id_document, id_product, n_quantity
                                        FROM produksi.tm_retur_produksi_gdjd_item
                            ) b ON (a.id = b.id_document)
                            WHERE a.d_document  BETWEEN '$dfrom' AND '$dto'
                            AND a.i_status::TEXT = '6'
                            AND a.id_company = $id_company
                            AND g.i_type = '04'
                            /* KIRIM RETUR KE PACKING*/
                            UNION ALL
                            /* KIRIM RETUR DARI CABANG KE PUSAT */
                            SELECT
                            b.id_product_base,
                            COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                            b.n_acc
                            FROM produksi.tm_pb a
                            INNER JOIN (
                                        SELECT DISTINCT
                                            id_company, id_document, id_product id_product_base, n_acc
                                        FROM produksi.tm_pb_item
                            ) b on (a.id = b.id_document)
                            INNER JOIN produksi.tr_bagian c on (c.id = a.id_bagian)
                            WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                            AND a.i_status::TEXT = '6' AND a.id_company = $id_company
                            /* KIRIM RETUR DARI CABANG KE PUSAT */
                            UNION ALL
                            /* KIRIM SJP DARI PUSAT KE CABANG */
                            SELECT
                                b.id_product_base,
                                COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                b.n_quantity
                            FROM produksi.tm_sjp a
                            INNER JOIN (
                                        SELECT DISTINCT
                                            id_company, id_document, id_document_reff, id_product id_product_base, n_quantity
                                        FROM produksi.tm_sjp_item
                                        ) b ON (a.id = b.id_document)
                            INNER JOIN produksi.tr_bagian c on (c.id = a.id_bagian)
                            WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                            AND a.i_status::TEXT = '6'
                            AND a.id_company = $id_company
                            /* KIRIM SJP DARI PUSAT KE CABANG */
                            /*UNION ALL */
                            /* KIRIM KELUAR KONVERSI STOK */
                                /*SELECT
                                    a.id_product_base,
                                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                                    n_quantity
                                FROM produksi.tm_konversi_stock a
                                INNER JOIN produksi.tr_bagian c on (c.i_bagian = a.i_bagian and c.id_company = a.id_company)
                                WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status::TEXT = '6'
                                AND a.id_company = $id_company
                                AND a.id_jenis_konversi = 1
                                UNION ALL
                                SELECT
                                    a.id_product_base_item as id_product_base,
                                    COALESCE(b.d_document::text||' '||to_char(b.d_entry, 'HH24:MI:SS.MS'), b.d_entry::text)::timestamp AS d_entry,
                                    a.n_quantity
                                FROM produksi.tm_konversi_stock_item a
                                INNER JOIN produksi.tm_konversi_stock b on b.id = a.id_document
                                INNER JOIN produksi.tr_bagian c on (c.i_bagian = b.i_bagian and c.id_company = b.id_company)
                                WHERE b.d_document BETWEEN '$dfrom' AND '$dto'
                                AND b.i_status = '6'
                                AND b.id_company = $id_company
                                AND b.id_jenis_konversi = 2*/
                            /* KIRIM KELUAR KONVERSI STOK */
                    ) x
                    GROUP BY 1
                ),
                KUMULATIF AS (
                    SELECT
                        a.*,
                        COALESCE(
                            SUM(n_quantity_beli) OVER (
                                PARTITION BY id_product
                                ORDER BY CASE WHEN f_beli = FALSE THEN 0 ELSE 1 END, d_entry
                                ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                            ), 0
                        ) AS kumulatif_beli
                    FROM PEMBELIAN a
                ),
                FIFO AS (
                        SELECT
                        b.f_beli,
                        b.id_product,
                        b.v_price_manual,
                        b.v_total_diskon,
                        b.d_entry,
                        b.n_quantity_beli,
                        /* how many units from this batch are considered sold (FIFO) */
                        GREATEST(
                            0,
                            LEAST(
                            b.n_quantity_beli,
                            COALESCE(st.n_quantity_jual, 0) - b.kumulatif_beli
                            )
                        )::numeric AS n_quantity_jual,
                        (b.n_quantity_beli- GREATEST(
                            0,
                            LEAST(
                            b.n_quantity_beli,
                            COALESCE(st.n_quantity_jual, 0) - b.kumulatif_beli
                            )
                        ))::numeric AS n_quantity_sisa
                        FROM KUMULATIF b
                        LEFT JOIN PENJUALAN st ON st.id_product = b.id_product
                        ORDER BY b.id_product, CASE WHEN f_beli = FALSE THEN 0 ELSE 1 END, b.d_entry
                )
                SELECT
                    b.i_product_base, b.e_product_basename, b.e_color_name, b.e_size_name,
                    a.id_product, a.v_price_manual, a.v_total_diskon, a.d_entry,
                    /*SUM(a.n_saldo_awal) n_saldo_awal,*/
                    SUM(a.n_quantity_beli) n_quantity_beli,
                    SUM(a.n_quantity_jual) n_quantity_jual,
                    SUM(a.n_quantity_sisa) n_quantity_sisa
                    /*SUM(a.n_saldo_awal + a.n_quantity_sisa) n_saldo_akhir*/
                FROM FIFO a
                INNER JOIN PRODUCT b ON b.id = a.id_product
                WHERE (
                        b.i_product_base ILIKE '%$search%'
                        OR b.e_product_basename ILIKE '%$search%'
                        OR b.e_color_name ILIKE '%$search%'
                        OR CONCAT(b.i_product_base, b.e_color_name) ILIKE '%$search%'
                    )
                GROUP BY 1,2,3,4,5,6,7,8
                ORDER BY b.i_product_base ASC, b.e_color_name ASC
        SQL;
        // var_dump($sql); die();

        return $sql;
    }

    public function get_supplier($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_supplier, a.e_supplier_name
                FROM tr_supplier a
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND (a.i_supplier ILIKE '%$q%' OR a.e_supplier_name ILIKE '%$q%')
                ORDER BY 2, 3 ASC;"
        );
    }

    public function hitung_hpp($i_periode)
    {
        $i_periode_next = date('Ym', strtotime($i_periode . '-01 +1 month'));
        /** delete insert */
        $sql = <<<SQL
            DELETE FROM tm_mutasi_saldoawal_hpp WHERE id_company = $this->id_company AND e_mutasi_periode = '$i_periode_next'
        SQL;
        $this->db->query($sql);

        $dfrom = date('Y-m-01', strtotime($i_periode . '-01'));
        $dto = date('Y-m-t', strtotime($i_periode . '-01'));

        $sql_mutasi = $this->get_sql_mutasi_hpp($this->id_company, $dfrom, $dto);
        $sql = <<<SQL
                WITH CTE AS (
                    $sql_mutasi
                )
                INSERT INTO produksi.tm_mutasi_saldoawal_hpp (
                    id_company, e_mutasi_periode, id_product_base, d_entry, v_price, n_saldo_awal
                )
                SELECT
                    $this->id_company, '$i_periode_next', a.id_product, a.d_entry, a.v_price_manual, a.n_quantity_sisa
                FROM CTE a
                WHERE n_quantity_sisa > 0
                ORDER BY i_product_base ASC, e_color_name ASC, d_entry
                ON CONFLICT (id_company, e_mutasi_periode, id_product_base, v_price, d_entry) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal
        SQL;
        return $this->db->query($sql);
    }

    public function hitungMutasiHPP($periode)
    {
        $i_periode = date('Ym', strtotime($periode));
        $periode_next = date('Ym', strtotime($periode . '-01 +1 month'));

        /** DELETE DATA PERIODE SAAT INI */
        $sql = <<<SQL
            DELETE FROM tm_mutasi_hpp WHERE id_company = $this->id_company AND i_periode = '$i_periode'
        SQL;
        // $this->db->query($sql);

        /** AMBIL DATA SALDO AWAL, SALDO AKHIR DLL DARI PERIODE SEBELUMNYA */
        $dfrom = date('Y-m-01', strtotime($periode . '-01'));
        $dto = date('Y-m-t', strtotime($periode . '-01'));
        $sql_mutasi = $this->queryMutasiHPP($this->id_company, $dfrom, $dto);

        /** INSERT DATA PERIODE SEBELUMNYA KE PERIODE SAAT INI */
        $sql = <<<SQL
                WITH CTE AS (
                    $sql_mutasi
                )
                INSERT INTO produksi.tm_mutasi_hpp (id_company, i_periode, id_product_base, v_price, v_total_diskon, n_qty_saldo_awal, v_saldo_awal, n_qty_beli_masuk, v_beli_masuk, n_qty_retur_masuk, v_retur_masuk, n_qty_retur_masuk_cab, v_retur_masuk_cab, n_qty_jual_keluar, v_jual_keluar, n_qty_retur_keluar, v_retur_keluar, n_qty_retur_keluar_cab, v_retur_keluar_cab, n_qty_bbkh_keluar, v_bbkh_keluar, n_qty_saldo_akhir, v_saldo_akhir, d_entry)
                SELECT
                    $this->id_company, '$i_periode', a.id_product, a.v_price_manual, a.v_total_diskon, a.n_quantity_sisa, a.v_saldo_akhir, a.n_qty_beli_masuk, a.v_beli_masuk, a.n_qty_retur_masuk, a.v_retur_masuk, a.n_qty_retur_masuk_cab, a.v_retur_masuk_cab, a.n_qty_jual_keluar, a.v_jual_keluar, a.n_qty_retur_keluar, a.v_retur_keluar, a.n_qty_retur_keluar_cab, a.v_retur_keluar_cab, a.n_qty_bbkh_keluar, a.v_bbkh_keluar, l1.n_saldo_akhir, l1.v_saldo_akhir, d_entry
                FROM CTE a,
                lateral (
                    select ((a.n_quantity_sisa + a.n_qty_beli_masuk + a.n_qty_retur_masuk + a.n_qty_retur_masuk_cab) - (a.n_qty_jual_keluar + a.n_qty_retur_keluar + a.n_qty_retur_keluar_cab + a.n_qty_bbkh_keluar)) as n_saldo_akhir,
                    ((a.v_saldo_akhir + a.v_beli_masuk + a.v_retur_masuk + a.v_retur_masuk_cab) - (a.v_jual_keluar + a.v_retur_keluar + a.v_retur_keluar_cab + a.v_bbkh_keluar)) as v_saldo_akhir
                ) as l1
                WHERE n_quantity_sisa > 0
                ORDER BY i_product_base ASC, e_color_name ASC, d_entry
                ON CONFLICT ON CONSTRAINT u_tm_mutasi_hpp
                DO UPDATE SET
                    n_qty_saldo_awal  = EXCLUDED.n_qty_saldo_awal,
                    v_saldo_awal      = EXCLUDED.v_saldo_awal,
                    n_qty_saldo_akhir = EXCLUDED.n_qty_saldo_akhir,
                    v_saldo_akhir     = EXCLUDED.v_saldo_akhir
        SQL;
        $this->db->query($sql);

        /** INSERT DATA PERIODE SELANJUTNYA MENGGUNAKAN PERIODE SAAT INI YANG BARU SAJA DI INSERT */
        $sql = <<<SQL
            INSERT INTO produksi.tm_mutasi_hpp (id_company, i_periode, id_product_base, v_price, v_total_diskon, n_qty_saldo_awal, v_saldo_awal, d_entry)
            SELECT $this->id_company, '$periode_next', id_product_base, v_price, v_total_diskon, n_qty_saldo_akhir, v_saldo_akhir, d_entry
            FROM tm_mutasi_hpp
            WHERE id_company = $this->id_company
            AND i_periode = '$i_periode'
            ON CONFLICT ON CONSTRAINT u_tm_mutasi_hpp
            DO UPDATE SET
                n_qty_saldo_awal = EXCLUDED.n_qty_saldo_awal,
                v_saldo_awal     = EXCLUDED.v_saldo_awal
        SQL;
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
