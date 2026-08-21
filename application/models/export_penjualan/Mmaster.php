<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function get_area_cover($id_company, $i_area = null, $q = '', $username)
    {
        $where_area = '';
        if ($i_area != null and (int) $i_area != 0) {
            $where_area = " AND i_area = '$i_area'";
        }

        $sql = <<<SQL
                    WITH CTE AS (
                        SELECT a.id, a.i_area, a.e_area, UNNEST(a.id_company) id_company
                        FROM tr_area a
                        WHERE f_status  = 't'
                            AND $id_company = ANY (a.id_company)
                            ORDER BY e_area ASC
                    )
                    SELECT *
                    FROM CTE WHERE id_company = $id_company $where_area
                    AND i_area IN (
                        SELECT i_area FROM tm_user_area WHERE username = '$username'
                        AND id_company = $id_company
                    )
        SQL;

        return $this->db->query($sql);
    }

    public function get_area($id_company, $i_area = null, $q = '')
    {
        $where_area = '';
        if ($i_area != null and (int) $i_area != 0) {
            $where_area = " AND i_area = '$i_area'";
        }

        $sql = <<<SQL
                    WITH CTE AS (
                        SELECT a.id, a.i_area, a.e_area, UNNEST(a.id_company) id_company
                        FROM tr_area a
                        WHERE f_status  = 't'
                            AND $id_company = ANY (a.id_company)
                            ORDER BY e_area ASC
                    )
                    SELECT * FROM CTE WHERE id_company = $id_company $where_area
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND h.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND f.i_area = '$i_area' ";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                d.i_customer ILIKE '%$search%' OR
                d.e_customer_name ILIKE '%$search%' OR
                g.i_sales ILIKE '%$search%' OR
                g.e_sales ILIKE '%$search%' OR
                h.i_product_base ILIKE '%$search%' OR
                h.e_product_basename ILIKE '%$search%' OR
                i.e_nama_kelompok ILIKE '%$search%' OR
                j.e_type_name ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = <<<SQL
                SELECT f.i_area, f.e_area,
                    d.i_customer,
                    d.e_customer_name AS nama_lang,
                    a.e_jenis_spb,
                    g.i_sales, g.e_sales,
                    CASE WHEN d.f_pareto = 't' THEN 'TRUE'
                        ELSE 'FALSE'
                    END is_pareto,
                    '' AS kategori_pareto,
                    h.i_product_base,
                    CONCAT(h.e_product_basename, ' - ', l.e_color_name, ' - ', m.i_size) AS e_product_basename,
                    i.e_nama_kelompok,
                    j.e_type_name,
                    k.e_class_name,
                    TO_CHAR(a.d_document::date, 'Month') AS bulan,
                    EXTRACT (YEAR FROM a.d_document) AS tahun,
                    COALESCE (nota.jml_nota, 0) AS jml_nota
                FROM tm_spb a
                INNER JOIN tm_spb_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                INNER JOIN tr_customer d ON d.id = a.id_customer
                INNER JOIN tr_harga_kode e ON e.id = a.id_harga_kode
                INNER JOIN tr_area f ON f.id = a.id_area
                INNER JOIN tr_salesman g ON g.id = a.id_salesman
                INNER JOIN tr_product_base h ON h.id = b.id_product
                LEFT JOIN tr_kelompok_barang i ON i.i_kode_kelompok = h.i_kode_kelompok AND i.id_company = a.id_company
                LEFT JOIN tr_item_type j ON j.i_kode_kelompok = i.i_kode_kelompok AND j.id_company = a.id_company AND j.i_type_code = h.i_type_code
                LEFT JOIN tr_class_product k ON k.id = h.id_class_product
                LEFT JOIN tr_color l ON l.i_color = h.i_color AND l.id_company = h.id_company
                LEFT JOIN tr_size m ON m.id = h.id_size
                LEFT JOIN (
                        SELECT b.id_customer, a.id_product, count(*) AS jml_nota
                        FROM tm_nota_penjualan_item a
                        INNER JOIN tm_nota_penjualan b ON b.id = a.id_document
                        WHERE b.id_company = '$id_company' AND b.i_status IN ('$i_status')
                        GROUP BY 1, 2
                ) nota ON nota.id_customer = a.id_customer AND nota.id_product = h.id
                WHERE '$id_company' = any(f.id_company) and a.id_company = '$id_company' AND a.i_status IN ('$i_status')
                    AND f.i_area IN (
                        SELECT i_area FROM tm_user_area WHERE username = '$username'
                        AND id_company = $id_company
                    )
                    AND a.d_document::date BETWEEN '$date_from' AND '$date_to' $where_and $where_like $where_brand ORDER BY e_area ASC, i_customer ASC $paginate;
        SQL;

        /* var_dump($sql);
        die; */
        return $this->db->query($sql);
    }

    public function get_data_realisasi_pemenuhan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND h.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND f.i_area = '$i_area' ";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                f.e_area ILIKE '%$search%' OR
                a.i_document ILIKE '%$search%' OR
                g.i_sales ILIKE '%$search%' OR
                g.e_sales ILIKE '%$search%' OR
                h.i_product_base ILIKE '%$search%' OR
                h.e_product_basename ILIKE '%$search%' OR
                sj.i_document ILIKE '%$search%' OR
                d.i_customer ILIKE '%$search%' OR
                d.e_customer_name ILIKE '%$search%' OR
                nota.i_document ILIKE '%$search%'
            ) ";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql =
            <<<SQL
        SELECT f.e_area, cc.e_city_name, a.i_document AS spb_i_document,
            concat(p.i_promo_code, ' ~ ', p.e_promo_name) AS promo, a.d_document AS spb_d_document,
            d.i_customer||' - '||d.e_customer_name AS customer,
            g.i_sales||' - '||g.e_sales AS salesman,
            l.e_nama_divisi,
            i.e_nama_kelompok AS i_type_code,
            e_type_name AS e_sub_category,
            h.i_product_base,
            trim(CONCAT(h.e_product_basename, ' - ', n.i_size)) e_product_basename,
            m.e_color_name,
            b.n_quantity AS n_pesan,
            sj.n_quantity AS n_kirim,
            (b.v_price * ((a.n_ppn + 100)/100)) AS v_price,
            sj.i_document AS sj_i_document,
            nota.i_document AS nota_i_document,
            nota.d_document	AS nota_d_document,
            coalesce(v_diskon_nota,0) AS v_diskon_nota,
            coalesce(v_netto_nota,0) AS v_netto_nota
        FROM tm_spb a
        INNER JOIN tm_spb_item b ON b.id_document = a.id
        INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
        INNER JOIN tr_customer d ON d.id = a.id_customer
        LEFT JOIN tr_city cc ON cc.id = d.id_city
        INNER JOIN tr_area f ON f.id = a.id_area
        INNER JOIN tr_salesman g ON g.id = a.id_salesman
        INNER JOIN tr_product_base h ON h.id = b.id_product
        LEFT JOIN tr_kelompok_barang i ON i.i_kode_kelompok = h.i_kode_kelompok
                    AND i.id_company = h.id_company
        LEFT JOIN tr_item_type j ON j.i_kode_kelompok = i.i_kode_kelompok
                    AND j.id_company = i.id_company
                    AND j.i_type_code = h.i_type_code
        LEFT JOIN tr_divisi_new l ON l.id = i.id_divisi
        LEFT JOIN tr_color m ON m.i_color = h.i_color AND m.id_company = h.id_company
        LEFT JOIN tr_size n ON n.id = h.id_size
        LEFT JOIN (
            SELECT b.id AS id_sj_item, a.id_document_reff, coalesce(a.i_document_new,a.i_document) AS i_document, a.d_document, b.id_product,  b.n_quantity,
                CASE WHEN n_quantity > 0 THEN v_price
                    ELSE 0
                END AS v_price
            FROM tm_sj a
            INNER JOIN tm_sj_item b ON b.id_document = a.id
            WHERE a.i_status IN ('$i_status')
                AND a.id_company = $id_company
        ) sj ON sj.id_document_reff = b.id_document AND sj.id_product = b.id_product
        LEFT JOIN (
            SELECT coalesce(a.i_document_new, a.i_document) AS i_document, a.d_document, b.id_document_reff, b.id_product, b.v_price,
            b.v_diskon_total AS v_diskon_nota, b.v_netto AS v_netto_nota
            FROM tm_nota_penjualan a
            INNER JOIN tm_nota_penjualan_item b ON b.id_document = a.id
            WHERE a.i_status IN ('$i_status')
                AND a.id_company = $id_company
        ) nota ON nota.id_document_reff = sj.id_sj_item AND nota.id_product = sj.id_product
        /*LEFT JOIN tr_promo_type p ON (p.id_promo_type = a.i_promo AND a.id_company = p.id_company)*/
        left join tm_promo p on (a.i_promo = p.id_promo)
        WHERE a.id_company = $id_company AND a.i_status IN ('$i_status')
            AND a.d_document::date BETWEEN '$date_from' AND '$date_to'
            AND f.i_area IN (
                SELECT i_area FROM tm_user_area WHERE username = '$username'
                AND id_company = $id_company
            ) $where_and $where_like $where_brand ORDER BY 1 ASC, 2 DESC, h.e_product_basename ASC $paginate
        SQL;

        return $this->db->query($sql);
    }

    public function get_spb_perarea($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND b.i_brand IN ($i_brand)";
        }

        /* $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND f.i_area = '$i_area' ";
        } */

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                a.e_area ILIKE '%$search%'
            ) ";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $where_supplier_group = '';
        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND c.i_supplier_group = '$i_supplier_group'";
        }

        $sql =
            <<<SQL
            WITH spb AS (
                SELECT a.id_area, sum(a.v_bruto) AS v_bruto, sum(a.v_netto) AS v_netto, sum(b.n_quantity) AS n_qty
                FROM tm_spb a
                INNER JOIN (SELECT id_document, sum(n_quantity) AS n_quantity FROM tm_spb_item a INNER JOIN tr_product_base b ON b.id = a.id_product $where_brand GROUP BY 1) b ON (b.id_document = a.id)
                INNER JOIN tr_customer c ON c.id = a.id_customer
                WHERE a.id_company = $id_company AND a.i_status IN ('$i_status') AND a.d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                GROUP BY 1
            ), target AS (
                SELECT id_area, sum(v_total) v_target
                FROM tm_target_penjualan
                WHERE to_date(concat(LEFT(e_periode, 4), '-', RIGHT(e_periode, 2), '-01'), 'YYYY-MM-DD')::date BETWEEN '$date_from' AND '$date_to' AND id_company = '$id_company'
                GROUP BY 1
                UNION ALL
                SELECT c.id_area, sum(v_target) v_target
                FROM tm_target_customer a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                WHERE to_date(concat(LEFT(e_periode, 4), '-', RIGHT(e_periode, 2), '-01'), 'YYYY-MM-DD')::date BETWEEN '$date_from' AND '$date_to' AND a.id_company = '$id_company' $where_supplier_group
                GROUP BY 1
            ), cover AS (
                SELECT i_area FROM tm_user_area WHERE username = '$username' AND id_company = '$id_company'
            )
            SELECT id, i_area, upper(e_area) AS e_area, COALESCE (v_bruto,0) AS v_bruto,
            COALESCE (v_netto,0) AS v_netto, COALESCE (n_qty,0) AS n_qty,
            COALESCE (v_target, 0) AS v_target
            FROM tr_area a
            LEFT JOIN spb b ON (b.id_area = a.id)
            LEFT JOIN target c ON c.id_area = a.id
            WHERE $id_company = ANY(id_company) AND f_status = TRUE
            AND EXISTS (
                SELECT 1 FROM cover dc WHERE dc.i_area = a.i_area
            )  $where_like
            ORDER BY i_area $paginate
        SQL;

        return $this->db->query($sql);
    }

    public function get_spb_vs_sj($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND b.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND a.i_area = '$i_area' ";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                a.e_area ILIKE '%$search%'
            ) ";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND i_supplier_group = '$i_supplier_group'";
        }

        $sql = <<<SQL
            WITH SPB AS (
                SELECT a.id_company, a.id_area, sum(a.v_netto) AS v_spb
                FROM tm_spb a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                WHERE a.id_company = '$id_company' AND a.i_status IN ('$i_status')
                    AND a.d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                GROUP BY 1, 2
            ),
            SJ AS (
                SELECT a.id_company, a.id_area, sum(a.v_bersih) AS v_sj
                FROM tm_sj a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                WHERE a.id_company = '$id_company' AND a.i_status IN ('$i_status')
                    AND a.d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                GROUP BY 1, 2
            ),
            NOTA AS (
                SELECT a.id_company, a.id_area, sum(a.v_bersih) AS v_nota
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                WHERE a.id_company = '$id_company' AND a.i_status IN ('$i_status')
                    AND a.d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                GROUP BY 1, 2
            ), TARGET AS (
                SELECT a.id_company, a.id_area, sum(a.v_total) AS v_target
                FROM tm_target_penjualan a
                WHERE a.id_company = '$id_company' AND a.f_status = TRUE
                AND e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm')
                GROUP BY 1,2
                UNION ALL
                SELECT c.id_company, c.id_area, sum(a.v_target) AS v_target
                FROM tm_target_customer a
                INNER JOIN tr_customer c ON c.id = a.id_customer
                WHERE e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm') AND a.id_company = '$id_company' $where_supplier_group
                GROUP BY 1, 2
            )
            SELECT UPPER(a.e_area) e_area, COALESCE (sum(b.v_spb), 0) v_spb, COALESCE(sum(c.v_sj), 0) v_sj, COALESCE (sum(d.v_nota), 0) v_nota, COALESCE (sum(e.v_target), 0) v_target
            FROM tr_area a
            LEFT JOIN SPB b ON b.id_area = a.id
            LEFT JOIN SJ c ON c.id_area = a.id
            LEFT JOIN NOTA d ON d.id_area = a.id
            LEFT JOIN TARGET e ON e.id_area = a.id
            WHERE (a.f_status = 't' OR (COALESCE (b.v_spb, 0) + COALESCE(c.v_sj, 0) + COALESCE (d.v_nota, 0) + COALESCE (e.v_target, 0)) > 0) AND $id_company = ANY(a.id_company)
            AND a.i_area IN (
                SELECT i_area FROM tm_user_area WHERE username = '$username'
                AND id_company = $id_company
            ) $where_and $where_like
            GROUP BY 1
            ORDER BY 1 ASC $paginate
        SQL;

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function get_price_list($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND b.i_brand IN ($i_brand)";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        // ambil semua referensi harga
        $sql = "SELECT *, REPLACE(regexp_replace(trim(e_harga), '[^a-zA-Z0-9 ]', '', 'g'),' ','_') AS e_harga FROM tr_harga_kode WHERE id_company = '$id_company' AND f_status = 't' ORDER BY id ASC ;";
        $query = $this->db->query($sql);

        $declaration = '';
        $columns = '';
        if ($query->num_rows() >= 1) {
            foreach ($query->result() as $row) {
                $column = strtolower(str_replace(' ', '_', $row->e_harga));
                // $columns .= "COALESCE($column, 0) AS $column, ";
                $columns .= "SUM(COALESCE($column, 0)) AS $column, ";
                $declaration .= $column . " NUMERIC, ";
            }
        }

        // remove trailing comma
        $declaration = substr($declaration, 0, -2);
        $columns = substr($columns, 0, -2);

        $sql = <<<SQL
                SELECT ROW_NUMBER() OVER (ORDER BY e_product_basename) AS no,
                    b.i_product_base, b.e_product_basename, c.e_color_name, d.e_size_name,
                $columns
                FROM (
                    SELECT * FROM crosstab (
                        $$
                            SELECT id_product_base, id_harga_kode, round(v_price * coalesce(n_dpp,1)) as v_price--, d.i_satuan_code
                            FROM tr_harga_jualbrgjd a
                            INNER JOIN tr_satuan d on d.id = a.id_satuan
                            left join tr_tax_amount b on (a.d_berlaku between b.d_start and b.d_finish)
                            WHERE a.id_company = '$id_company' AND a.f_status = 't' /*AND i_status IN ('$i_status')
                            AND d_berlaku::date BETWEEN '$date_from' AND '$date_to'*/
                            order by 1,2
                        $$,$$
                            SELECT id AS id_harga_kode
                            FROM tr_harga_kode WHERE id_company = '$id_company' AND f_status = 't'
                            order by 1
                        $$
                    ) AS ct(id_product_base INT, $declaration/* , i_satuan_code varchar */)
                ) AS a
                INNER JOIN tr_product_base b ON b.id = a.id_product_base --and a.i_satuan_code = b.i_satuan_code
                INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
                INNER JOIN tr_size d ON d.id = b.id_size
                WHERE (b.i_product_base ILIKE '%$search%' OR b.e_product_basename ILIKE '%$search%')
                $where_brand
                GROUP BY 2,3,4,5 $paginate
            SQL;

            // var_dump($sql);
        return $this->db->query($sql);
    }

    public function get_harga_kode($id_company)
    {
        $sql = "SELECT *, REPLACE(regexp_replace(trim(e_harga), '[^a-zA-Z0-9 ]', '', 'g'),' ','_') AS e_harga FROM tr_harga_kode WHERE id_company = '$id_company' AND f_status = 't' ORDER BY i_harga ASC ;";
        return $this->db->query($sql);
    }

    public function get_area_name($id_company)
    {
        $sql = "SELECT *, REPLACE(regexp_replace(trim(e_area), '[^a-zA-Z0-9 ]', '', 'g'),' ','_') AS e_area FROM tr_area WHERE '$id_company' = ANY(id_company) AND f_status = 't' ORDER BY i_area ASC ;";
        return $this->db->query($sql);
    }

    public function get_service_level($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND b.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND aa.i_area = '$i_area' ";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND c.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                a.e_area ILIKE '%$search%' OR
                a.i_spb ILIKE '%$search%' OR
                a.i_sj ILIKE '%$search%' OR
                a.i_nota ILIKE '%$search%' OR
                a.i_reff_salesforce ILIKE '%$search%' OR
                a.e_sales ILIKE '%$search%' OR
                a.e_customer ILIKE '%$search%' OR
                a.status ILIKE '%$search%'
            ) ";
        }

        /* if ($i_status != '6') {
            $i_status = explode (",", $i_status);
            $i_status = join("', '", $i_status);
        } */

        $sql = <<<SQL
            SELECT DISTINCT *,
                to_date(d_approve_ar,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_ar,
                to_date(d_sj,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_sj,
                to_date(d_dkb,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_dkb,
                to_date(d_receive,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_receive,
                to_date(d_dkb,'dd-mm-yyyy') - to_date(d_sj,'dd-mm-yyyy') AS d_sj_dkb,
                to_date(d_receive,'dd-mm-yyyy') - to_date(d_dkb,'dd-mm-yyyy') AS d_dkb_receive
            FROM (
                SELECT a.i_document AS i_spb, to_char(a.d_document, 'dd-mm-yyyy') AS d_spb,
                    to_char(a.d_approve_as, 'dd-mm-yyyy') AS d_approve_sales,
                    to_char(a.d_approve_keuangan, 'dd-mm-yyyy') AS d_approve_ar,
                    b.i_sales ||' ~ '|| b.e_sales AS e_sales,
                    c.i_customer ||' ~ '|| c.e_customer_name AS e_customer,
                    d.i_area ||' ~ '|| d.e_area AS e_area, a.v_netto AS v_spb, COALESCE (v_bersih,0) AS v_nota, a.v_netto - COALESCE (v_bersih, 0) AS v_pendingan, round((COALESCE (v_bersih, 0) / NULLIF (a.v_netto,0))*100,2)||' %' AS persentase,
                    CASE
                        WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dikirim ke Atasan'
                        WHEN a.i_status = '2' AND d_approve_sales ISNULL THEN 'Menunggu Dokumen SPB Disetujui Admin Sales'
                        WHEN a.i_status = '2' AND d_approve_ar ISNULL THEN 'Menunggu Dokumen SPB Disetujui AR'
                        WHEN a.i_status = '9' THEN 'Dokumen SPB Dibatalkan'
                        WHEN a.i_status = '4' THEN 'Dokumen SPB Direject'
                        WHEN a.i_status = '5' THEN 'Dokumen SPB Dihapus'
                        WHEN a.i_status = '6' AND i_status_sj IS NULL THEN 'Menunggu Dokumen SPB dibuat SJ'
                        WHEN a.i_status = '6' AND i_status_sj = '1' THEN 'Menunggu Dokumen SJ Dikirim ke Atasan'
                        WHEN a.i_status = '6' AND i_status_sj = '2' THEN 'Menunggu Dokumen SJ Disetujui SPV Gudang'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive IS NULL THEN 'Menunggu Dokumen SJ diterima Toko'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota IS NULL THEN 'Menunggu Dokumen SPB dibuat Nota'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '1' THEN 'Menunggu Dokumen Nota Dikirim ke SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '2' THEN 'Menunggu Dokumen Nota disetujui SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '6' THEN 'Dokumen SPB Sudah Dinotakan'
                    END AS status, i_sj, to_char(e.d_sj, 'dd-mm-yyyy') AS d_sj, to_char(j.d_sl, 'dd-mm-yyyy') AS d_dkb, i_nota, to_char(d_nota, 'dd-mm-yyyy') AS d_nota, to_char(e.d_receive, 'dd-mm-yyyy') AS d_receive, a.i_reff_salesforce, i.i_document AS i_spb_turunan
                FROM tm_spb a
                INNER JOIN tr_area aa ON (aa.id = a.id_area)
                INNER JOIN tr_salesman b ON (b.id = a.id_salesman)
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN tr_area d ON (d.id = a.id_area)
                LEFT JOIN (
                    SELECT a.i_document, max(a.d_approve) AS d_approve_sales FROM tm_menu_approve a
                    INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                    WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '5' AND b.id_company = '$id_company'
                    GROUP BY 1
                    ORDER BY 1
                ) f ON (f.i_document = a.id)
                LEFT JOIN (
                    SELECT a.i_document, max(a.d_approve) AS d_approve_ar FROM tm_menu_approve a
                    INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                    WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '13' AND b.id_company = '$id_company'
                    GROUP BY 1
                    ORDER BY 1
                ) g ON (g.i_document = a.id)
                LEFT JOIN (
                    SELECT DISTINCT a.i_status AS i_status_sj, a.id AS id_sj, b.id_document_reff, coalesce(a.i_document_new, a.i_document) AS i_sj, a.d_document AS d_sj, a.d_receive
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                    WHERE a.id_company = '$id_company' AND a.i_status IN ('1','2','3','6')
                    ORDER BY a.id
                ) e ON (e.id_document_reff = a.id)
                LEFT JOIN (
                    SELECT id_sj, a.i_status AS i_status_nota, coalesce(a.i_document_new, a.i_document) AS i_nota, a.d_document AS d_nota, a.v_bersih
                    FROM tm_nota_penjualan a
                    INNER JOIN (
                        SELECT DISTINCT a.id_document AS id_nota, c.id_document AS id_sj
                        FROM tm_nota_penjualan_item a
                        INNER JOIN tm_sj_item c ON (c.id = a.id_document_reff)
                        ORDER BY a.id_document
                    ) b ON (b.id_nota = a.id)
                    WHERE a.id_company = '$id_company' AND a.i_status IN ('1','2','3','6')
                    ORDER BY id_sj
                ) h ON (h.id_sj = e.id_sj)
                LEFT JOIN tm_spb i ON (a.id_spb_turunan = i.id)
                LEFT JOIN (
                    /* SELECT b.id_sj, a.d_sl, a.i_sl
                    FROM tm_sl a
                    INNER JOIN tm_sl_item b ON (b.id_sl = a.id)
                    WHERE a.i_status = '6'
                    ORDER BY b.id_sj */
                    SELECT b.id_sj, max(a.d_sl) AS d_sl
                    FROM tm_sl a
                    INNER JOIN tm_sl_item b ON (b.id_sl = a.id)
                    WHERE a.i_status = '6'
                    GROUP BY 1
                    ORDER BY b.id_sj
                ) j ON (j.id_sj = e.id_sj)
                WHERE a.id_company = '$id_company' AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.id_area IN (
                    SELECT id_area FROM tm_user_area WHERE username = '$username'
                    AND id_company = $id_company
                ) AND a.id_salesman IN (
                    SELECT id_salesman FROM public.tm_user_salesman WHERE username = '$username' AND id_company = $id_company
                ) $where_and ORDER BY 2,1
            ) a
            $where_like
            $paginate;
        SQL;


        return $this->db->query($sql);
    }

    public function get_spb_status($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND b.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND aa.i_area = '$i_area' ";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND c.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                a.e_area ILIKE '%$search%' OR
                a.i_spb ILIKE '%$search%' OR
                a.e_sales ILIKE '%$search%' OR
                a.e_customer ILIKE '%$search%' OR
                a.i_customer ILIKE '%$search%' OR
                a.status ILIKE '%$search%'
            ) ";
        }

        /* if ($i_status != '6') {
            $i_status = explode (",", $i_status);
            $i_status = join("', '", $i_status);
        } */

        $sql = <<<SQL
            SELECT DISTINCT *
            FROM (
                SELECT a.i_document AS i_spb, to_char(a.d_document, 'dd-mm-yyyy') AS d_spb,
                    to_char(a.d_document, 'yyyymm') AS i_periode,
                    to_char(a.d_approve_as, 'dd-mm-yyyy') AS d_approve_sales,
                    to_char(a.d_approve_keuangan, 'dd-mm-yyyy') AS d_approve_ar,
                    b.i_sales ||' ~ '|| b.e_sales AS e_sales,
                    c.i_customer,
                    c.i_customer ||' ~ '|| c.e_customer_name AS e_customer,
                    d.i_area ||' ~ '|| d.e_area AS e_area, cc.e_city_name,
                    CASE WHEN a.f_spb_stockdaerah = TRUE THEN 'DAERAH' ELSE 'PUSAT'
                    END AS e_pemenuhan, a.v_netto AS v_spb, COALESCE (v_bersih,0) AS v_nota,
                    CASE
                        WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dicek'
                        WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dikirim ke Atasan'
                        WHEN a.i_status = '2' AND a.d_approve_as ISNULL THEN 'Menunggu Dokumen SPB Disetujui Admin Sales'
                        WHEN a.i_status = '2' AND a.d_approve_keuangan ISNULL THEN 'Menunggu Dokumen SPB Disetujui AR'
                        WHEN a.i_status = '9' THEN 'Dokumen SPB Dibatalkan'
                        WHEN a.i_status = '4' THEN 'Dokumen SPB Direject'
                        WHEN a.i_status = '5' THEN 'Dokumen SPB Dihapus'
                        WHEN a.i_status = '6' AND i_status_sj IS NULL THEN 'Menunggu Dokumen SPB dibuat SJ'
                        WHEN a.i_status = '6' AND i_status_sj = '1' THEN 'Menunggu Dokumen SJ Dikirim ke Atasan'
                        WHEN a.i_status = '6' AND i_status_sj = '2' THEN 'Menunggu Dokumen SJ Disetujui SPV Gudang'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive IS NULL THEN 'Menunggu Dokumen SJ diterima Toko'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota IS NULL THEN 'Menunggu Dokumen SPB dibuat Nota'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '1' THEN 'Menunggu Dokumen Nota Dikirim ke SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '2' THEN 'Menunggu Dokumen Nota disetujui SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '6' THEN 'Dokumen SPB Sudah Dinotakan'
                    END AS status
                FROM tm_spb a
                INNER JOIN tr_area aa ON (aa.id = a.id_area)
                INNER JOIN tr_salesman b ON (b.id = a.id_salesman)
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN tr_area d ON (d.id = a.id_area)
                LEFT JOIN tr_city cc ON (cc.id = c.id_city)
                LEFT JOIN (
                    SELECT DISTINCT a.i_status AS i_status_sj, a.id AS id_sj, b.id_document_reff, coalesce(a.i_document_new, a.i_document) AS i_sj, a.d_document AS d_sj, a.d_receive
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                    WHERE a.id_company = '$id_company' AND a.i_status IN ('1','2','3','6')
                    /* ORDER BY a.id_document_reff */
                ) e ON (e.id_document_reff = a.id)
                LEFT JOIN (
                    SELECT id_sj, a.i_status AS i_status_nota, coalesce(a.i_document_new, a.i_document) AS i_nota, a.d_document AS d_nota, a.v_bersih
                    FROM tm_nota_penjualan a
                    INNER JOIN (
                        SELECT DISTINCT a.id_document AS id_nota, c.id_document AS id_sj
                        FROM tm_nota_penjualan_item a
                        INNER JOIN tm_sj_item c ON (c.id = a.id_document_reff)
                        ORDER BY a.id_document
                    ) b ON (b.id_nota = a.id)
                    WHERE a.id_company = '$id_company' AND a.i_status IN ('1','2','3','6')
                    ORDER BY id_sj
                ) h ON (h.id_sj = e.id_sj)
                WHERE a.id_company = '$id_company' AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.id_area IN (
                    SELECT id_area FROM tm_user_area WHERE username = '$username'
                    AND id_company = $id_company
                ) AND a.id_salesman IN (
                    SELECT id_salesman FROM public.tm_user_salesman WHERE username = '$username' AND id_company = $id_company
                ) $where_and ORDER BY 2,1
            ) a
            $where_like
            $paginate;
        SQL;


        return $this->db->query($sql);
    }

    public function get_spb_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND j.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND e.i_area = '$i_area' ";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND b.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                a.e_area_name ILIKE '%$search%' OR
                a.i_document_spb ILIKE '%$search%' OR
                a.i_document_sj ILIKE '%$search%' OR
                a.i_document_invoice ILIKE '%$search%' OR
                a.e_sales_name ILIKE '%$search%' OR
                a.e_customer_name ILIKE '%$search%' OR
                a.i_product ILIKE '%$search%' OR
                a.e_customer_name ILIKE '%$search%' OR
                a.status ILIKE '%$search%'
            ) ";
        }

        /* if ($i_status != '6') {
            $i_status = explode (",", $i_status);
            $i_status = join("', '", $i_status);
        } */

        $sql = <<<SQL
            SELECT * FROM (
                WITH spb_item AS (
                    SELECT i.id_document, j.i_product_base AS i_product, j.e_product_basename AS e_product_name, k.e_nama_kelompok AS e_category_name,
                        l.e_type_name AS e_sub_category_name, m.e_brand_name, n.e_style_name AS e_seri_name,
                        o.e_class_name, round(i.v_price,2) AS v_price, i.n_diskon1, i.n_diskon2, i.n_diskon3, i.n_diskon4, string_agg(distinct j.d_daftar::varchar,', ') AS d_register, sum(i.n_quantity) AS n_order, COALESCE(string_agg(NULLIF(i.e_remark, ''), ', '), '') AS e_remark_item
                    FROM tm_spb_item i
                    INNER JOIN tm_spb ii ON (ii.id = i.id_document)
                    LEFT JOIN tr_product_base j ON (j.id = i.id_product)
                    LEFT JOIN tr_kelompok_barang k ON (k.i_kode_kelompok = j.i_kode_kelompok AND j.id_company = k.id_company)
                    LEFT JOIN tr_item_type l ON (l.i_type_code = j.i_type_code AND j.id_company = l.id_company)
                    LEFT JOIN tr_brand m ON (m.i_brand = j.i_brand AND j.id_company = m.id_company)
                    LEFT JOIN tr_style n ON (n.i_style = j.i_style AND j.id_company = n.id_company)
                    LEFT JOIN tr_class_product o ON (o.id = j.id_class_product)
                    WHERE i.id_company = $id_company AND ii.d_document BETWEEN '$date_from' AND '$date_to' $where_brand
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
                ), sj AS (
                    SELECT a.id_document_reff, j.i_product_base AS i_product, b.i_status AS i_status_sj, b.d_receive, b.i_document AS i_document_sj, b.d_document AS d_document_sj, round(a.v_price,2) AS v_price, sum(a.n_quantity) AS n_deliver
                    FROM tm_sj_item a
                    INNER JOIN tm_sj b ON (b.id = a.id_document)
                    INNER JOIN tr_product_base j ON (j.id = a.id_product)
                    WHERE b.i_status IN ('1','2','3','6') AND b.id_company = $id_company AND b.e_table_name = 'tm_spb' AND b.d_document BETWEEN '$date_from' AND '$date_to' $where_brand
                    GROUP BY 1,2,3,4,5,6,7
                    ORDER BY 1,2
                ), nota AS (
                    SELECT c.id_document_reff, j.i_product_base AS i_product, a.i_status AS i_status_nota, COALESCE (a.i_document_new, a.i_document) AS i_document_invoice, a.d_document AS d_document_invoice, round(b.v_price,2) AS v_price, sum(b.n_quantity) AS n_invoice
                    FROM tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                    INNER JOIN tm_sj_item c ON (c.id = b.id_document_reff)
                    INNER JOIN tr_product_base j ON (j.id = b.id_product)
                    WHERE a.id_company = $id_company AND a.i_status IN ('1','2','3','6') AND a.d_document BETWEEN '$date_from' AND '$date_to' $where_brand
                    GROUP BY 1,2,3,4,5,6
                    ORDER BY 1,2
                )
                SELECT a.i_document AS i_document_spb, a.d_document AS d_document_spb, to_char(a.d_document, 'yyyymm') AS periode_spb,
                    a.d_approve_as, c.e_name AS e_approve_as, a.d_approve_keuangan, d.e_name AS e_approve_keuangan,
                    trim(b.i_customer) AS i_customer, trim(b.e_customer_name) AS e_customer_name,
                    f.e_type_industry_name AS e_jenis_customer, b.n_customer_toplength, e.e_area AS e_area_name,
                    g.e_city_name, h.e_sales AS e_sales_name, i.i_product, i.e_product_name, i.e_category_name, e_sub_category_name,
                    d_register, e_seri_name, e_brand_name, i.e_class_name, i.n_order, coalesce(j.n_deliver,0) AS n_deliver, coalesce(k.n_invoice,0) AS n_invoice,
                    i.n_order - coalesce(j.n_deliver,0) AS n_pending, round(i.v_price,2) AS v_price, vs_1.v_gross_spb, i.n_diskon1, i.n_diskon2, i.n_diskon3,
                    v_discount1, v_discount2, v_discount3, vs_10.v_netto, i_document_sj, d_document_sj, i_document_invoice, d_document_invoice, v_gross_nota,
                    i.n_diskon1, i.n_diskon2, i.n_diskon3, v_discount_nota1, v_discount_nota2, v_discount_nota3, v_netto_nota, vs_10.v_netto - v_netto_nota AS v_pending,
                    CASE
                        WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dicek'
                        WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dikirim ke Atasan'
                        WHEN a.i_status = '2' AND a.d_approve_as ISNULL THEN 'Menunggu Dokumen SPB Disetujui Admin Sales'
                        WHEN a.i_status = '2' AND a.d_approve_keuangan ISNULL THEN 'Menunggu Dokumen SPB Disetujui AR'
                        WHEN a.i_status = '9' THEN 'Dokumen SPB Dibatalkan'
                        WHEN a.i_status = '4' THEN 'Dokumen SPB Direject'
                        WHEN a.i_status = '5' THEN 'Dokumen SPB Dihapus'
                        WHEN a.i_status = '6' AND i_status_sj IS NULL THEN 'Menunggu Dokumen SPB dibuat SJ'
                        WHEN a.i_status = '6' AND i_status_sj = '1' THEN 'Menunggu Dokumen SJ Dikirim ke Atasan'
                        WHEN a.i_status = '6' AND i_status_sj = '2' THEN 'Menunggu Dokumen SJ Disetujui SPV Gudang'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND j.d_receive IS NULL THEN 'Menunggu Dokumen SJ diterima Toko'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND j.d_receive NOTNULL AND i_status_nota IS NULL THEN 'Menunggu Dokumen SPB dibuat Nota'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND j.d_receive NOTNULL AND i_status_nota = '1' THEN 'Menunggu Dokumen Nota Dikirim ke SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND j.d_receive NOTNULL AND i_status_nota = '2' THEN 'Menunggu Dokumen Nota disetujui SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND j.d_receive NOTNULL AND i_status_nota = '6' THEN 'Dokumen SPB Sudah Dinotakan'
                    END AS status, CASE WHEN a.f_spb_stockdaerah = TRUE THEN 'DAERAH' ELSE 'PUSAT' END AS e_pemenuhan, d_receive, s.i_document AS i_referensi_turunan,
                    pm.i_promo_code, pm.e_promo_name, a.d_entry, e_remark_item
                FROM tm_spb a
                INNER JOIN public.company cp ON (cp.id = a.id_company)
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                LEFT JOIN tm_spb s ON (s.id = a.id_base_spb_turunan)
                LEFT JOIN tm_promo pm ON (pm.id_promo = a.i_promo)
                LEFT JOIN public.tr_tax_amount x ON (a.d_document BETWEEN x.d_start AND x.d_finish AND x.f_active = true)
                LEFT JOIN public.tm_user c ON (c.username = a.e_approve_as AND c.id_company = a.id_company)
                LEFT JOIN public.tm_user d ON (d.username = a.e_approve_keuangan AND d.id_company = a.id_company)
                LEFT JOIN tr_area e ON (e.id = b.id_area)
                LEFT JOIN tr_type_industry f ON (f.i_type_industry = b.i_type_industry AND b.id_company = f.id_company)
                LEFT JOIN tr_city g ON (g.id = b.id_city)
                LEFT JOIN tr_salesman h ON (h.id = a.id_salesman)
                LEFT JOIN spb_item i ON (i.id_document = a.id)
                LEFT JOIN sj j ON (j.id_document_reff = i.id_document AND i.i_product = j.i_product AND j.v_price = i.v_price)
                LEFT JOIN nota k ON (k.id_document_reff = i.id_document AND i.i_product = k.i_product AND k.v_price = i.v_price),
                LATERAL ( SELECT round(i.v_price * i.n_order, 2) AS v_gross_spb) vs_1,
                LATERAL ( SELECT round(v_gross_spb * (i.n_diskon1 / 100::numeric), 2) AS v_discount1) vs_2,
                LATERAL ( SELECT round((v_gross_spb - v_discount1) * (i.n_diskon2 / 100::numeric), 2) AS v_discount2) vs_3,
                LATERAL ( SELECT round((v_gross_spb - v_discount1 - v_discount2) * (i.n_diskon3 / 100::numeric), 2) AS v_discount3) vs_4,
                LATERAL ( SELECT round((v_gross_spb - v_discount1 - v_discount2 - v_discount3) * (coalesce(i.n_diskon4,0) / 100::numeric), 2) AS v_discount4) vs_5,
                LATERAL ( SELECT round(v_discount1 + v_discount2 + v_discount3 + v_discount4, 2) AS v_discount_total) vs_6,
                LATERAL ( SELECT round(v_gross_spb - v_discount_total, 2) AS v_dpp) vs_7,
                LATERAL ( SELECT round(vs_7.v_dpp * ((x.pengali*cp.f_plus_ppn::int4) / x.pembagi), 2) AS v_dpp_new) vs_8,
                LATERAL ( SELECT round(vs_8.v_dpp_new * (x.pembagi / 100::numeric), 2) AS v_ppn) vs_9,
                LATERAL ( SELECT round(vs_7.v_dpp + vs_9.v_ppn, 2) AS v_netto) vs_10,
                LATERAL ( SELECT round(i.v_price * coalesce(k.n_invoice,0), 2) AS v_gross_nota) vs_11,
                LATERAL ( SELECT round(v_gross_nota * (i.n_diskon1 / 100::numeric), 2) AS v_discount_nota1) vs_12,
                LATERAL ( SELECT round((v_gross_nota - v_discount1) * (i.n_diskon2 / 100::numeric), 2) AS v_discount_nota2) vs_13,
                LATERAL ( SELECT round((v_gross_nota - v_discount_nota1 - v_discount_nota2) * (i.n_diskon3 / 100::numeric), 2) AS v_discount_nota3) vs_14,
                LATERAL ( SELECT round((v_gross_nota - v_discount_nota1 - v_discount_nota2 - v_discount_nota3) * (coalesce(i.n_diskon4,0) / 100::numeric), 2) AS v_discount_nota4) vs_15,
                LATERAL ( SELECT round(v_discount_nota1 + v_discount_nota2 + v_discount_nota3 + v_discount_nota4, 2) AS v_discount_nota_total) vs_16,
                LATERAL ( SELECT round(v_gross_nota - v_discount_nota_total, 2) AS v_dpp_nota) vs_17,
                LATERAL ( SELECT round(v_dpp_nota * ((x.pengali*cp.f_plus_ppn::int4) / x.pembagi), 2) AS v_dpp_nota_new) vs_18,
                LATERAL ( SELECT round(v_dpp_nota_new * (x.pembagi / 100::numeric), 2) AS v_ppn_nota) vs_19,
                LATERAL ( SELECT round(v_dpp_nota + v_ppn_nota, 2) AS v_netto_nota) vs_20
                WHERE a.id_company = '$id_company' AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.id_area IN (
                    SELECT id_area FROM tm_user_area WHERE username = '$username' AND id_company = $id_company
                ) AND a.id_salesman IN (
                    SELECT id_salesman FROM public.tm_user_salesman WHERE username = '$username' AND id_company = $id_company
                ) $where_and ORDER BY 2,1
            ) a
            $where_like
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_penjualan_barang_area_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND c.i_brand IN ($i_brand)";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                a.e_nama_kelompok ILIKE '%$search%' OR
                a.i_product_base ILIKE '%$search%' OR
                a.e_product_basename ILIKE '%$search%' OR
                a.e_color_name ILIKE '%$search%' OR
                a.e_remark_size ILIKE '%$search%'
            ) ";
        }

        $query = $this->get_area_name($id_company);

        $declaration = '';
        $columns = '';
        if ($query->num_rows() >= 1) {
            foreach ($query->result() as $row) {
                $column = strtolower(str_replace(' ', '_', $row->e_area));
                // $columns .= "COALESCE($column, 0) AS $column, ";
                $columns .= "SUM(COALESCE($column, 0)) AS $column, ";
                $declaration .= $column . " NUMERIC, ";
            }
        }

        // remove trailing comma
        $declaration = substr($declaration, 0, -2);
        $columns = substr($columns, 0, -2);

        $sql = <<<SQL
            SELECT ROW_NUMBER() OVER (ORDER BY e_nama_kelompok, i_product_base, e_product_basename, e_color_name, e_remark_size) AS no,
                a.e_nama_kelompok, a.i_product_base, a.e_product_basename, a.e_color_name, a.e_remark_size,
            $columns
            FROM (
                SELECT * FROM crosstab (
                    $$
                        WITH cte AS (
                            SELECT
                                DISTINCT a.id_product,
                                d.e_nama_kelompok,
                                c.i_product_base,
                                c.e_product_basename,
                                ca.e_color_name,
                                cb.e_remark,
                                y.id as id_area,
                                y.e_area,
                                y.i_area
                            FROM
                                tm_spb_item a
                            INNER JOIN tm_spb b ON
                                (a.id_document = b.id)
                            INNER JOIN tr_product_base c ON
                                (c.id = a.id_product)
                            inner join tr_color ca on
                                (ca.i_color = c.i_color and ca.id_company = c.id_company)
                            inner join tr_size cb on
                                (cb.id = c.id_size)
                            INNER JOIN tr_kelompok_barang d ON
                                (d.i_kode_kelompok = c.i_kode_kelompok and d.id_company = c.id_company)
                            CROSS JOIN tr_area y
                            WHERE
                                '$id_company' = any(y.id_company)
                                AND b.id_company = '$id_company'
                                AND b.i_status = '6'
                                AND b.d_document BETWEEN '$date_from' AND '$date_to' $where_brand
                        )
                        SELECT
                            y.id_product,
                            y.e_nama_kelompok,
                            y.i_product_base,
                            y.e_product_basename,
                            y.e_color_name,
                            y.e_remark as e_remark_size,
                            y.e_area AS e_area,
                            COALESCE(x.n_deliver, 0) AS n_deliver
                        FROM
                            (
                            SELECT
                                a.id_product ,
                                b.id_area,
                                sum(a.n_quantity) AS n_deliver
                            FROM
                                tm_spb_item a
                            INNER JOIN tm_spb b ON
                                (a.id_document = b.id)
                            WHERE
                                b.id_company = '$id_company'
                                AND b.i_status = '6'
                                AND b.d_document BETWEEN '$date_from' AND '$date_to'
                            GROUP BY
                                1,
                                2
                        ) AS x
                        RIGHT JOIN cte y ON
                            (x.id_product = y.id_product
                                AND x.id_area = y.id_area)
                        order by 2,3,4,5,6
                    $$,$$
                        SELECT REPLACE(regexp_replace(trim(e_area), '[^a-zA-Z0-9 ]', '', 'g'),' ','_') AS e_area FROM tr_area WHERE '$id_company' = ANY(id_company) AND f_status = 't' ORDER BY i_area ASC
                    $$
                ) AS ct(id_product_base INT, e_nama_kelompok varchar(100), i_product_base varchar(10), e_product_basename varchar(100), e_color_name varchar(50), e_remark_size text, $declaration)
            ) AS a
            $where_like
            GROUP BY 2,3,4,5,6 $paginate
        SQL;


        return $this->db->query($sql);
    }

    public function get_penjualan_barang_area_nota($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND c.i_brand IN ($i_brand)";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                a.e_nama_kelompok ILIKE '%$search%' OR
                a.i_product_base ILIKE '%$search%' OR
                a.e_product_basename ILIKE '%$search%' OR
                a.e_color_name ILIKE '%$search%' OR
                a.e_remark_size ILIKE '%$search%'
            ) ";
        }

        $query = $this->get_area_name($id_company);

        $declaration = '';
        $columns = '';
        if ($query->num_rows() >= 1) {
            foreach ($query->result() as $row) {
                $column = strtolower(str_replace(' ', '_', $row->e_area));
                // $columns .= "COALESCE($column, 0) AS $column, ";
                $columns .= "SUM(COALESCE($column, 0)) AS $column, ";
                $declaration .= $column . " NUMERIC, ";
            }
        }

        // remove trailing comma
        $declaration = substr($declaration, 0, -2);
        $columns = substr($columns, 0, -2);

        $sql = <<<SQL
            SELECT ROW_NUMBER() OVER (ORDER BY e_nama_kelompok, i_product_base, e_product_basename, e_color_name, e_remark_size) AS no,
                a.e_nama_kelompok, a.i_product_base, a.e_product_basename, a.e_color_name, a.e_remark_size,
            $columns
            FROM (
                SELECT * FROM crosstab (
                    $$
                        WITH cte AS (
                            SELECT
                                DISTINCT a.id_product,
                                d.e_nama_kelompok,
                                c.i_product_base,
                                c.e_product_basename,
                                ca.e_color_name,
                                cb.e_remark,
                                y.id as id_area,
                                y.e_area,
                                y.i_area
                            FROM
                                tm_nota_penjualan_item a
                            INNER JOIN tm_nota_penjualan b ON
                                (a.id_document = b.id)
                            INNER JOIN tr_product_base c ON
                                (c.id = a.id_product)
                            inner join tr_color ca on
                                (ca.i_color = c.i_color and ca.id_company = c.id_company)
                            inner join tr_size cb on
                                (cb.id = c.id_size)
                            INNER JOIN tr_kelompok_barang d ON
                                (d.i_kode_kelompok = c.i_kode_kelompok and d.id_company = c.id_company)
                            CROSS JOIN tr_area y
                            WHERE
                                '$id_company' = any(y.id_company)
                                AND b.id_company = '$id_company'
                                AND b.i_status = '6'
                                AND b.d_document BETWEEN '$date_from' AND '$date_to' $where_brand
                        )
                        SELECT
                            y.id_product,
                            y.e_nama_kelompok,
                            y.i_product_base,
                            y.e_product_basename,
                            y.e_color_name,
                            y.e_remark as e_remark_size,
                            y.e_area AS e_area,
                            COALESCE(x.n_deliver, 0) AS n_deliver
                        FROM
                            (
                            SELECT
                                a.id_product ,
                                b.id_area,
                                sum(a.n_quantity) AS n_deliver
                            FROM
                                tm_nota_penjualan_item a
                            INNER JOIN tm_nota_penjualan b ON
                                (a.id_document = b.id)
                            WHERE
                                b.id_company = '$id_company'
                                AND b.i_status = '6'
                                AND b.d_document BETWEEN '$date_from' AND '$date_to'
                            GROUP BY
                                1,
                                2
                        ) AS x
                        RIGHT JOIN cte y ON
                            (x.id_product = y.id_product
                                AND x.id_area = y.id_area)
                        order by 2,3,4,5,6
                    $$,$$
                        SELECT REPLACE(regexp_replace(trim(e_area), '[^a-zA-Z0-9 ]', '', 'g'),' ','_') AS e_area FROM tr_area WHERE '$id_company' = ANY(id_company) AND f_status = 't' ORDER BY i_area ASC
                    $$
                ) AS ct(id_product_base INT, e_nama_kelompok varchar(100), i_product_base varchar(10), e_product_basename varchar(100), e_color_name varchar(50), e_remark_size text, $declaration)
            ) AS a
            $where_like
            GROUP BY 2,3,4,5,6 $paginate
        SQL;


        return $this->db->query($sql);
    }

    public function get_data_spb_detail($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND b.i_area = '$i_area' ";
        }

        $where_supplier_group = '';
        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND e.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                e.e_customer_name ILIKE '%$search%' OR
                a.i_document ILIKE '%$search%' OR
                d.i_sj ILIKE '%$search%' OR
                e.i_customer ILIKE '%$search%' OR
                b.e_area ILIKE '%$search%' OR
                f.i_product_base ILIKE '%$search%' OR
                f.e_product_basename ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join(",", $i_status);
        }

        $sql = <<<SQL
            WITH spb_filtered AS (
                SELECT
                    a.id, a.i_document, a.d_document, a.id_area, a.id_salesman,
                    a.id_customer, a.i_status, a.d_approve_as, a.d_approve_keuangan,
                    a.i_promo, a.i_reff_salesforce, a.i_referensi,
                    a.e_telat_as, a.e_telat_keuangan, a.e_telat_other,
                    a.f_spb_stockdaerah
                FROM tm_spb a
                WHERE a.id_company = $this->id_company
                AND a.i_status::int IN ($i_status)
                AND a.d_document BETWEEN '$date_from' AND '$date_to'
            ), sj AS (
                SELECT
                    a.id AS id_sj,
                    a.id_document_reff,
                    COALESCE(a.i_document_new, a.i_document::text) AS i_sj,
                    a.d_document AS d_sj,
                    b.id,
                    b.id_product,
                    b.n_quantity AS n_qty_sj,
                    b.v_total AS v_total_sj,
                    b.v_diskon_total,
                    b.v_ppn,
                    b.v_netto AS v_netto_sj,
                    a.i_status,
                    a.d_receive,
                    np.i_nota,
                    np.d_nota,
                    np.i_status_nota
                FROM tm_sj a
                INNER JOIN spb_filtered spb ON spb.id = a.id_document_reff
                INNER JOIN tm_sj_item b ON b.id_document = a.id
                LEFT JOIN LATERAL (
                    SELECT
                        COALESCE(np_a.i_document_new, np_a.i_document) AS i_nota,
                        np_a.d_document AS d_nota,
                        np_a.i_status AS i_status_nota
                    FROM tm_nota_penjualan_item np_b
                    INNER JOIN tm_nota_penjualan np_a ON np_a.id = np_b.id_document
                    WHERE np_b.id_document_reff = b.id
                    AND np_a.i_status = '6'
                    AND np_a.id_company = '$this->id_company'
                    AND np_a.d_document >= '$date_from'
                    LIMIT 1
                ) np ON true
                WHERE a.i_status = '6'
                AND a.id_company = $this->id_company
                AND a.e_table_name = 'tm_spb'
                AND a.d_document >= '$date_from'
            )
            SELECT
                b.i_area, b.e_area,
                c.i_sales, c.e_sales,
                to_char(a.d_document, 'MON') AS e_periode,
                a.i_document AS i_document_spb, a.d_document AS d_document_spb,
                d.i_sj AS i_document_sj, d.d_sj AS d_document_sj, d.i_nota AS i_document_nota,
                e.i_customer, e.e_customer_name, ti.e_type_industry_name AS type_customer,
                e.e_customer_address AS alamat_customer, ct.e_city_name AS kota_customer, e.v_plafon,
                f.i_product_base, f.e_product_basename, h.e_style_name AS series,
                i.e_nama_kelompok AS kategori, j.e_type_name AS subkategori, f.d_launching,
                g.v_price,
                CASE
                    WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dikirim ke Atasan'
                    WHEN a.i_status = '2' AND a.d_approve_as IS NULL THEN 'Menunggu Dokumen SPB Disetujui Admin Sales'
                    WHEN a.i_status = '2' AND a.d_approve_keuangan IS NULL THEN 'Menunggu Dokumen SPB Disetujui AR'
                    WHEN a.i_status = '9' THEN 'Dokumen SPB Dibatalkan'
                    WHEN a.i_status = '4' THEN 'Dokumen SPB Direject'
                    WHEN a.i_status = '5' THEN 'Dokumen SPB Dihapus'
                    WHEN a.i_status = '6' AND d.i_status IS NULL THEN 'Menunggu Dokumen SPB dibuat SJ'
                    WHEN a.i_status = '6' AND d.i_status = '1' THEN 'Menunggu Dokumen SJ Dikirim ke Atasan'
                    WHEN a.i_status = '6' AND d.i_status = '2' THEN 'Menunggu Dokumen SJ Disetujui SPV Gudang'
                    WHEN a.i_status = '6' AND d.i_status = '6' AND d.d_receive IS NULL THEN 'Menunggu Dokumen SJ diterima Toko'
                    WHEN a.i_status = '6' AND d.i_status = '6' AND d.d_receive IS NOT NULL AND d.i_status_nota IS NULL THEN 'Menunggu Dokumen SPB dibuat Nota'
                    WHEN a.i_status = '6' AND d.i_status = '6' AND d.d_receive IS NOT NULL AND d.i_status_nota = '1' THEN 'Menunggu Dokumen Nota Dikirim ke SPV Keuangan'
                    WHEN a.i_status = '6' AND d.i_status = '6' AND d.d_receive IS NOT NULL AND d.i_status_nota = '2' THEN 'Menunggu Dokumen Nota disetujui SPV Keuangan'
                    WHEN a.i_status = '6' AND d.i_status = '6' AND d.d_receive IS NOT NULL AND d.i_status_nota = '6' THEN 'Dokumen SPB Sudah Dinotakan'
                    ELSE NULL
                END AS status,
                COALESCE(a.i_reff_salesforce, a.i_referensi) AS i_referensi,
                k.i_promo_code,
                COALESCE(a.e_telat_as, a.e_telat_keuangan, a.e_telat_other) AS alasan,
                CASE WHEN a.f_spb_stockdaerah IS TRUE THEN 'CABANG/DAERAH' ELSE 'PUSAT' END AS pemenuhan,
                l.e_brand_name,
                sum(g.n_quantity) AS qty_spb,
                sum(COALESCE(d.n_qty_sj, 0)) AS qty_sj,
                sum(g.v_total) AS total_spb,
                sum(COALESCE(d.v_total_sj,0)) AS total_sj,
                round(sum(g.v_diskon_total) / NULLIF(sum(g.v_total), 0) * 100, 2) AS n_diskon_total,
                sum(g.v_diskon_total) AS diskon_spb,
                sum(COALESCE(d.v_diskon_total, 0)) AS diskon_sj,
                sum(g.v_ppn) AS ppn_spb,
                sum(COALESCE(d.v_ppn, 0)) AS ppn_sj,
                round(sum(g.v_netto),0) AS netto_spb,
                round(sum(COALESCE(d.v_netto_sj, 0)),0) AS netto_sj,
                sum(g.n_quantity - COALESCE(d.n_qty_sj, 0)) AS selisih_qty,
                round(sum(g.v_netto - COALESCE(d.v_netto_sj, 0)),0) AS selisih_netto
            FROM spb_filtered a
            INNER JOIN tr_area b ON b.id = a.id_area
            INNER JOIN tr_salesman c ON c.id = a.id_salesman
            INNER JOIN tr_customer e ON e.id = a.id_customer
            LEFT JOIN tr_type_industry ti ON ti.i_type_industry = e.i_type_industry AND ti.id_company = e.id_company
            LEFT JOIN tr_city ct ON ct.id = e.id_city
            INNER JOIN tm_spb_item g ON g.id_document = a.id
            LEFT JOIN sj d ON d.id_document_reff = a.id AND g.id_product = d.id_product
            INNER JOIN tr_product_base f ON f.id = g.id_product
            INNER JOIN tr_style h ON h.i_style = f.i_style AND f.id_company = h.id_company
            INNER JOIN tr_kelompok_barang i ON i.i_kode_kelompok = f.i_kode_kelompok AND f.id_company = i.id_company
            INNER JOIN tr_item_type j ON j.i_type_code = f.i_type_code AND f.id_company = j.id_company
            INNER JOIN tr_brand l ON l.i_brand = f.i_brand AND f.id_company = l.id_company
            LEFT JOIN tm_promo k ON k.id_promo = a.i_promo
            WHERE TRUE $where_supplier_group $where_area $where_brand $where_like
            GROUP BY
                b.i_area, b.e_area, c.i_sales, c.e_sales, e_periode,
                a.i_document, a.d_document, d.i_sj, d.d_sj, d.i_nota,
                e.i_customer, e.e_customer_name, ti.e_type_industry_name,
                e.e_customer_address, ct.e_city_name, e.v_plafon,
                f.i_product_base, f.e_product_basename, h.e_style_name,
                i.e_nama_kelompok, j.e_type_name, f.d_launching, g.v_price,
                status, i_referensi, k.i_promo_code, alasan, pemenuhan, l.e_brand_name,
                a.i_status, a.d_approve_as, a.d_approve_keuangan,
                d.i_status, d.d_receive, d.i_status_nota,a.i_reff_salesforce
            $paginate
        SQL;
        /* var_dump($sql); // Debugging line to check the generated SQL query
        die; */
        return $this->db->query($sql);
    }

    public function get_data_spb_detail_20260626($search, $offset, $limit, $date_from, $date_to, $i_area, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND a.i_area = '$i_area' ";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                d.e_customer_name ILIKE '%$search%' OR
                d.i_customer ILIKE '%$search%' OR
                e.e_area ILIKE '%$search%' OR
                d.kota_customer ILIKE '%$search%' OR
                g.i_product_base ILIKE '%$search%' OR
                g.e_product_basename ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "
            with spb as (
                select
                    a.*, b.id_product, b.v_total as total_spb, b.n_quantity as qty_spb,
                    b.v_ppn as ppn_spb, b.v_diskon_total as diskon_spb, b.v_netto as netto_spb
                from tm_spb a
                inner join tm_spb_item b on a.id = b.id_document
                where b.id_company = $this->id_company
            ), sj as (
                select
                    a.*, b.id as id_sj_item, b.id_product, b.n_quantity as qty_sj, b.v_total as total_sj,
                    b.v_ppn as ppn_sj, b.v_diskon_total as diskon_sj, b.v_netto as netto_sj
                from tm_sj a
                inner join tm_sj_item b on a.id = b.id_document
                where a.id_company = $this->id_company
            ), nota as (
                select a.*, b.id_document_reff from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on a.id = b.id_document
                where a.id_company = $this->id_company
            ), customer as (
                select
                    a.id as id_customer, a.i_customer, a.e_customer_name,
                    b.e_type_industry_name as type_customer, c.e_city_name as kota_customer
                from tr_customer a
                inner join tr_type_industry b on a.i_type_industry = b.i_type_industry and a.id_company = b.id_company
                left join tr_city c on a.id_city = c.id
                where a.id_company = $this->id_company
            ) select
                a.id as id_spb,
                concat(e.i_area, ' - ', e.e_area) as e_area,
                f.e_sales,
                to_char(a.d_document, 'TMMonth YYYY') as periode,
                a.i_document as i_document_spb,
                a.d_document as d_document_spb,
                b.i_document as i_document_sj,
                b.d_document as d_document_sj,
                c.i_document as i_document_nota,
                concat(d.i_customer, ' - ', d.e_customer_name) as customer,
                d.type_customer,
                d.kota_customer,
                g.i_product_base,
                g.e_product_basename,
                g.series,
                g.kategori,
                g.subkategori,
                g.d_launching,
                a.i_referensi,
                CASE
                    WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dikirim ke Atasan'
                    WHEN a.i_status = '2' AND h.d_approve_sales ISNULL THEN 'Menunggu Dokumen SPB Disetujui Admin Sales'
                    WHEN a.i_status = '2' AND d_approve_ar ISNULL THEN 'Menunggu Dokumen SPB Disetujui AR'
                    WHEN a.i_status = '9' THEN 'Dokumen SPB Dibatalkan'
                    WHEN a.i_status = '4' THEN 'Dokumen SPB Direject'
                    WHEN a.i_status = '5' THEN 'Dokumen SPB Dihapus'
                    WHEN a.i_status = '6' AND b.i_status IS NULL THEN 'Menunggu Dokumen SPB dibuat SJ'
                    WHEN a.i_status = '6' AND b.i_status = '1' THEN 'Menunggu Dokumen SJ Dikirim ke Atasan'
                    WHEN a.i_status = '6' AND b.i_status = '2' THEN 'Menunggu Dokumen SJ Disetujui SPV Gudang'
                    WHEN a.i_status = '6' AND b.i_status = '6' AND b.d_receive IS NULL THEN 'Menunggu Dokumen SJ diterima Toko'
                    WHEN a.i_status = '6' AND b.i_status = '6' AND b.d_receive NOTNULL AND c.i_status IS NULL THEN 'Menunggu Dokumen SPB dibuat Nota'
                    WHEN a.i_status = '6' AND b.i_status = '6' AND b.d_receive NOTNULL AND c.i_status = '1' THEN 'Menunggu Dokumen Nota Dikirim ke SPV Keuangan'
                    WHEN a.i_status = '6' AND b.i_status = '6' AND b.d_receive NOTNULL AND c.i_status = '2' THEN 'Menunggu Dokumen Nota disetujui SPV Keuangan'
                    WHEN a.i_status = '6' AND b.i_status = '6' AND b.d_receive NOTNULL AND c.i_status = '6' THEN 'Dokumen SPB Sudah Dinotakan'
                END AS status,
                j.i_promo_code,
                CASE
                    WHEN a.f_spb_stockdaerah is true THEN 'CABANG/DAERAH'
                    ELSE 'PUSAT'
                END AS pemenuhan,
                coalesce(a.e_telat_as, a.e_telat_keuangan, a.e_telat_other) as alasan,
                coalesce(sum(a.qty_spb), 0) as qty_spb,
                coalesce(sum(a.total_spb), 0) as total_spb,
                coalesce(sum(a.diskon_spb), 0) as diskon_spb,
                coalesce(sum(a.ppn_spb), 0) as ppn_spb,
                coalesce(sum(a.netto_spb), 0) as netto_spb,
                coalesce(sum(b.qty_sj), 0) as qty_sj,
                coalesce(sum(b.total_sj), 0) as total_sj,
                coalesce(sum(b.diskon_sj), 0) as diskon_sj,
                coalesce(sum(b.ppn_sj), 0) as ppn_sj,
                coalesce(sum(b.netto_sj), 0) as netto_sj,
                coalesce(sum(a.qty_spb), 0) - coalesce(sum(b.qty_sj), 0) as selisih_qty,
                coalesce(sum(a.netto_spb), 0) - coalesce(sum(b.netto_sj), 0) as selisih_netto
            from spb a
            left join sj b on a.id = b.id_document_reff and a.id_product = b.id_product
            left join nota c on b.id_sj_item = c.id_document_reff
            inner join customer d on a.id_customer = d.id_customer
            inner join tr_area e on a.id_area = e.id
            inner join tr_salesman f on a.id_salesman = f.id
            inner join (
                select
                    a.id as id_product, a.i_product_base, a.e_product_basename, to_char(a.d_launching, 'DD-MM-YYYY') as d_launching,
                    b.e_style_name as series, c.e_nama_kelompok as kategori, d.e_type_name as subkategori
                from tr_product_base a
                inner join tr_style b on a.i_style = b.i_style and a.id_company = b.id_company
                inner join tr_kelompok_barang c on a.i_kode_kelompok = c.i_kode_kelompok and a.id_company = c.id_company
                inner join tr_item_type d on a.i_type_code = d.i_type_code and a.id_company = d.id_company
            ) g on a.id_product = g.id_product
            LEFT JOIN (
                SELECT a.i_document, max(a.d_approve) AS d_approve_sales FROM tm_menu_approve a
                INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '5' AND b.id_company = $this->id_company
                GROUP BY 1
                ORDER BY 1
            ) h ON (h.i_document = a.id)
            LEFT JOIN (
                SELECT a.i_document, max(a.d_approve) AS d_approve_ar FROM tm_menu_approve a
                INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '13' AND b.id_company = $this->id_company
                GROUP BY 1
                ORDER BY 1
            ) i ON (i.i_document = a.id)
            left join tm_promo j on a.i_promo = j.id_promo and a.id_company = j.id_company
            where a.id_company = $this->id_company
            and b.d_document between '$date_from' and '$date_to'
            and a.i_status::int IN ($i_status)
            $where_and
            $where_like
            group by 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23
            $paginate
        ";

        return $this->db->query($sql);
    }

    public function get_data_spb_vs_nota_perarea_salesman($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND a.i_area = '$i_area' ";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                a.e_area ILIKE '%$search%' OR
                a.e_sales ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = <<<SQL
            WITH SPB AS (
                SELECT a.id_company, a.id_area, c.i_area, c.e_area, a.id_salesman, d.e_sales, sum(a.v_netto) AS v_spb
                FROM tm_spb a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                INNER JOIN tr_area c ON c.id = a.id_area
                INNER JOIN tr_salesman d ON d.id = a.id_salesman
                WHERE a.id_company = '$this->id_company' AND a.i_status::int IN ($i_status)
                    AND a.d_document BETWEEN '$date_from' AND '$date_to'
                GROUP BY 1,2,3,4,5,6
            ),
            SJ AS (
                SELECT a.id_company, a.id_area, c.id_salesman, sum(a.v_bersih) AS v_sj
                FROM tm_sj a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                inner join tm_spb c on a.id_document_reff = c.id
                WHERE a.id_company = '$this->id_company' AND a.i_status::int IN ($i_status)
                    AND a.d_document BETWEEN '$date_from' AND '$date_to'
                GROUP BY 1,2,3
            ),
            NOTA AS (
                SELECT a.id_company, a.id_area, a.id_salesman, sum(a.v_bersih) AS v_nota
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                WHERE a.id_company = '$this->id_company' AND a.i_status::int IN ($i_status)
                    AND a.d_document BETWEEN '$date_from' AND '$date_to'
                GROUP BY 1,2,3
            ), TARGET AS (
                SELECT a.id_company, a.id_area, b.id_salesman, sum(a.v_total) AS v_target
                FROM tm_target_penjualan a
                inner join tm_target_penjualan_item b on a.id = b.id_target
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm')
                GROUP BY 1,2,3
                UNION ALL
                SELECT a.id_company, b.id_area, s.id_salesman, sum(a.v_target) AS v_target
                FROM tm_target_customer a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                INNER JOIN tr_customer_salesman s ON (s.id_customer = a.id_customer AND a.e_periode = s.e_periode)
                WHERE a.id_company = '$this->id_company' AND a.e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm')
                AND b.id_area IN (SELECT id_area FROM public.tm_user_area WHERE id_company = '$this->id_company' AND username = '$this->username')
                AND s.id_salesman IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company = '$this->id_company' AND username = '$this->username')
                GROUP BY 1,2,3
            )
            SELECT UPPER(a.e_area) e_area, a.e_sales, COALESCE (sum(a.v_spb), 0) v_spb, COALESCE(sum(c.v_sj), 0) v_sj, COALESCE (sum(d.v_nota), 0) v_nota, COALESCE (sum(e.v_target), 0) v_target
            FROM SPB a
            LEFT JOIN SJ c ON c.id_area = a.id_area and c.id_salesman = a.id_salesman
            LEFT JOIN NOTA d ON d.id_area = a.id_area and d.id_salesman = a.id_salesman
            LEFT JOIN TARGET e ON e.id_area = a.id_area and e.id_salesman = a.id_salesman
            WHERE a.id_area IN (
                SELECT id_area FROM tm_user_area WHERE username = '$this->username'
                AND id_company = $this->id_company
            )
            $where_like
            $where_and
            GROUP BY 1,2
            ORDER BY 1 ASC
            $paginate
        SQL;

        return $this->db->query($sql);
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

    public function get_exp_faktur_penjualan(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $i_customer = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND b.i_area = '$i_area' AND $this->id_company = ANY(b.id_company)";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '0' && $i_supplier_group != '') {
            $where_and .= " AND g.i_supplier_group = '$i_supplier_group'";
        }

        if (@$i_customer != null && $i_customer != '' && $i_customer != '0') {
            $where_and .= " AND g.id = '$i_customer'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                x.e_area_name ILIKE '%$search%' OR
                x.i_document ILIKE '%$search%' OR
                x.e_salesman_name ILIKE '%$search%' OR
                x.e_customer_name ILIKE '%$search%' OR
                x.e_remark ILIKE '%$search%'
            ) ";
        }

        $sql = <<<SQL
            SELECT DISTINCT
                x.*,
                'date_to_nota' AS dto
            FROM
                (
                WITH tagihan AS (
                    SELECT string_agg(a.i_dt_id, ',') AS i_dt_id, b.i_nota
                    FROM tm_dt a
                    INNER JOIN tm_dt_item b ON (b.i_dt = a.i_dt)
                    WHERE a.i_company = $this->id_company AND a.i_status IN ('1','2','3','6')
                    GROUP BY b.i_nota
                )
                SELECT
                    b.i_area || ' - ' || initcap(b.e_area) e_area_name,
                    a.d_document,
                    coalesce(a.i_document_new,a.i_document) AS i_document,
                    f.i_sales || ' - ' || initcap(f.e_sales) e_salesman_name,
                    g.i_customer,
                    g.e_customer_name,
                    initcap(h.e_city_name) e_city_name,
                    g.e_customer_address,
                    g.e_customer_phone,
                    a.e_remark,
                    CASE
                        WHEN g.f_pkp = TRUE THEN 'Ya'
                        ELSE 'Tidak'
                    END AS pkp,
                    a.v_kotor,
                    a.v_diskon,
                    a.v_dpp,
                    a.v_dpp_new,
                    a.v_ppn,
                    a.v_bersih,
                    a.i_pajak,
                    aa.i_document_sj,
                    aa.i_document_spb,
                    aa.i_document_order,
                    t.i_dt_id AS i_document_tagihan,
                    (COALESCE(d_receive, (a.d_document + INTERVAL '1 day' * g.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (a.n_customer_toplength::numeric))::date AS d_document_jatuh_tempo,
                    round(a.v_tarif_pph,0) AS v_tarif_pph
                FROM tm_nota_penjualan a
                INNER JOIN (
                    SELECT DISTINCT a.id_document, max(c.d_receive) AS d_receive, string_agg(DISTINCT coalesce(c.i_document_new,c.i_document),', ') AS i_document_sj, string_agg(DISTINCT coalesce(d.i_document,e.i_document),', ') AS i_document_spb,
                    string_agg(DISTINCT coalesce(d.i_referensi,e.i_referensi_om),', ') AS i_document_order
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_nota_penjualan aa ON (aa.id = a.id_document)
                    INNER JOIN tm_sj_item b ON (b.id = a.id_document_reff)
                    INNER JOIN tm_sj c ON (c.id = b.id_document)
                    LEFT JOIN tm_spb d ON (d.id = c.id_document_reff AND c.e_table_name = 'tm_spb' AND d.i_status = '6')
                    LEFT JOIN tm_spj e ON (e.id = c.id_document_reff AND c.e_table_name = 'tm_spj' AND e.i_status = '6')
                    WHERE c.i_status = '6' AND aa.id_company = '$this->id_company' AND aa.d_document BETWEEN '$date_from' AND '$date_to'
                    GROUP BY 1
                ) aa ON (aa.id_document = a.id)
                INNER JOIN tr_area b ON	(b.id = a.id_area)
                INNER JOIN tr_salesman f ON	(f.id = a.id_salesman)
                INNER JOIN tr_customer g ON	(g.id = a.id_customer)
                LEFT JOIN tr_city h ON	(h.id = g.id_city)
                LEFT JOIN tagihan t ON	(t.i_nota = a.id)
                INNER JOIN public.tm_user_area u ON	(u.id_area = b.id AND u.username = '$username')
                WHERE a.i_status::int IN ($i_status)
                    AND a.d_document BETWEEN '$date_from' AND '$date_to'
                    AND a.id_company = '$this->id_company' $where_and
            ) AS x $where_like ORDER BY 1, 2, 3 ASC $paginate
        SQL;

        if ($asGrandTotal) {
            $sql = <<<SQL
                WITH CTE AS ($sql)
                SELECT SUM(v_kotor) v_kotor, SUM(v_diskon) v_diskon, SUM(v_dpp) v_dpp, sum(v_dpp_new) v_dpp_new, SUM(v_ppn) v_ppn, SUM(v_bersih) v_bersih, SUM(v_tarif_pph) v_tarif_pph
                FROM CTE
            SQL;
        }

        return $this->db->query($sql);
    }

    public function get_exp_faktur_penjualan_detail(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $i_customer = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_and = '';
        if (@$i_area != null && $i_area != '' && $i_area != '0') {
            // $where_and = " AND a.id_area = '$i_area' ";
            $where_and = " AND (d.i_area = '$i_area' AND $this->id_company = ANY(d.id_company) ) ";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND b.i_supplier_group = '$i_supplier_group'";
        }

        if (@$i_customer != null && $i_customer != '' && $i_customer != '0') {
            $where_and .= " AND b.id = '$i_customer'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                d.e_area ILIKE '%$search%' OR
                coalesce(a.i_document_new,a.i_document) ILIKE '%$search%' OR
                b.i_customer ILIKE '%$search%' OR
                i_document_sj ILIKE '%$search%' OR
                b.e_customer_name ILIKE '%$search%'
            ) ";
        }

        /*$sql = <<<SQL
                    SELECT
                    x.e_area_name,
                    x.d_document,
                    x.i_document,
                    x.i_pajak,
                    x.i_customer,
                    x.e_customer_name,
                    x.i_product_base,
                    x.e_product_basename,
                    x.e_satuan_name,
                    x.v_price,
                    sum(x.n_quantity) n_quantity,
                    sum(x.v_total) v_total,
                    sum(x.v_diskon_total) v_diskon_total,
                    sum(x.v_dpp) v_dpp,
                    sum(x.v_ppn) v_ppn,
                    sum(x.v_netto) v_netto,
                    'date_to_nota' AS dto
                    FROM
                        (
                            SELECT DISTINCT
                            b.i_area || ' - ' || initcap(b.e_area) e_area_name,
                            a.d_document,
                            a.i_document,
                            g.i_customer,
                            g.e_customer_name,
                            p.i_product_base,
                            p.e_product_basename,
                            r.e_color_name,
                            s.e_satuan_name,
                            a.i_pajak,
                            a1.v_price,
                            a1.n_quantity,
                            a1.v_total,
                            a1.v_diskon_total,
                            a1.v_dpp,
                            a1.v_ppn,
                            a1.v_netto
                        FROM tm_nota_penjualan a
                        INNER JOIN tm_nota_penjualan_item a1 ON a1.id_document = a.id
                        INNER JOIN tr_customer g ON	(g.id = a.id_customer)
                        INNER JOIN tr_area b ON	(b.id = g.id_area)
                        INNER JOIN tr_city h ON	(h.id = g.id_city)
                        INNER JOIN public.tm_user_area u ON	(u.id_area = b.id AND u.username = '$this->username')
                        INNER JOIN tr_product_base p ON p.id = a1.id_product
                        INNER JOIN tr_color r ON r.i_color = p.i_color AND r.id_company = p.id_company
                        INNER JOIN tr_satuan s ON s.i_satuan_code = p.i_satuan_code AND s.id_company = p.id_company
                        LEFT JOIN tr_size z ON z.id = p.id_size
                        WHERE a.i_status::int IN ($i_status)
                            AND a.d_document BETWEEN '$date_from' AND '$date_to'
                            AND a.id_company = '$this->id_company' $where_and
                    ) AS x $where_like
                    GROUP BY 1,2,3,4,5,6,7,8,9,10
                    ORDER BY 1, 2, 3 ASC $paginate
        SQL;*/

        /* $sql = <<<SQL
            WITH cte AS (
                SELECT id_document, i_product_base,e_product_basename,i_satuan_code,v_price,n_quantity,v_gross AS v_total,v_discount_total AS v_diskon_total,v_dpp,v_ppn,v_netto
                FROM f_perhitungan_nota_item_report ($this->id_company, '$date_from'::date, '$date_to'::date)
                WHERE (d_document >= '2024-11-01' OR id_document IN (78288,78289,78395,78422,6811))
                UNION ALL
                SELECT id_document, i_product_base,e_product_basename,i_satuan_code,v_price, sum(n_quantity) AS n_quantity, sum(v_gross) AS v_total, sum(v_discount_total) AS v_diskon_total, sum(v_dpp) AS v_dpp, sum(v_ppn) AS v_ppn, sum(v_netto) AS v_netto
                FROM f_perhitungan_nota_item_old_report($this->id_company, '$date_from'::date, '$date_to'::date)
                WHERE d_document < '2024-11-01' AND id_document NOT IN (78288,78289,78395,78422,6811)
                GROUP BY 1,2,3,4,5
            )
            SELECT i_area || ' - ' || initcap(e_area) e_area_name, a.d_document, a.i_document, i_customer, b.e_customer_name, i_pajak,
            e.*, 'date_to_nota' AS dto, f.i_document AS i_document_sj, f.d_document AS d_document_sj, (COALESCE(d_receive, (a.d_document + INTERVAL '1 day' * b.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (a.n_customer_toplength::numeric))::date AS d_document_jatuh_tempo
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            INNER JOIN tr_salesman c ON (c.id = a.id_salesman)
            INNER JOIN tr_area d ON (d.id = a.id_area)
            INNER JOIN (
                SELECT id_document, i_product_base,e_product_basename,i_satuan_code AS e_satuan_name, v_price, n_quantity, v_total, v_diskon_total, v_dpp, v_ppn, v_netto
                FROM cte
            ) e ON (e.id_document = a.id)
            INNER JOIN (
                SELECT DISTINCT a.id, x.i_product_base, d.i_document, d.d_document, d.d_receive
                FROM tm_nota_penjualan a
                INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                INNER JOIN tr_product_base x ON (x.id = b.id_product)
                INNER JOIN tm_sj_item c ON (c.id = b.id_document_reff)
                INNER JOIN tm_sj d ON (d.id = c.id_document)
                WHERE a.i_status::int IN ($i_status) AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.id_company = '$this->id_company' AND d.i_status = '6'
            ) f ON (f.id = e.id_document AND f.i_product_base = e.i_product_base)
            WHERE a.i_status::int IN ($i_status) AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.id_company = '$this->id_company' $where_and $where_like
            ORDER BY 1, 2, 3 ASC $paginate
        SQL; */

        $sql = <<<SQL
            WITH cte AS (
                SELECT id_document, id_document_sj, i_product_base,e_product_basename,e_brand_name AS e_brand_name,i_satuan_code,v_price,n_quantity,v_gross AS v_total,v_discount_total AS v_diskon_total,v_dpp,v_ppn,v_netto
                FROM f_perhitungan_nota_item_report_coretax ($this->id_company, '$date_from'::date, '$date_to'::date)
                WHERE d_document >= '2025-02-01'
                UNION ALL
                SELECT id_document, id_document_sj, i_product_base,e_product_basename,'' AS e_brand_name,i_satuan_code,v_price,n_quantity,v_gross AS v_total,v_discount_total AS v_diskon_total,v_dpp,v_ppn,v_netto
                FROM f_perhitungan_nota_item_report_mod ($this->id_company, '$date_from'::date, '$date_to'::date)
                WHERE ((d_document >= '2024-11-01' AND d_document < '2025-02-01') OR id_document IN (78288,78289,78395,78422,6811))
                UNION ALL
                SELECT id_document, id_document_sj,i_product_base,e_product_basename,'' AS e_brand_name,i_satuan_code,v_price, sum(n_quantity) AS n_quantity, sum(v_gross) AS v_total, sum(v_discount_total) AS v_diskon_total, sum(v_dpp) AS v_dpp, sum(v_ppn) AS v_ppn, sum(v_netto) AS v_netto
                FROM f_perhitungan_nota_item_old_report_mod($this->id_company, '$date_from'::date, '$date_to'::date)
                WHERE d_document < '2024-11-01' AND id_document NOT IN (78288,78289,78395,78422,6811)
                GROUP BY 1,2,3,4,5,6,7
            ), tagihan AS (
                SELECT string_agg(DISTINCT a.i_dt_id,', ') AS i_dt_id, b.i_nota
                FROM tm_dt a
                INNER JOIN tm_dt_item b ON (b.i_dt = a.i_dt)
                WHERE a.i_company = $this->id_company AND a.i_status IN ('1','2','3','6')
                GROUP BY 2
            )
            SELECT i_area || ' - ' || initcap(e_area) e_area_name, a.d_document, coalesce(a.i_document_new,a.i_document) AS i_document, i_customer, b.e_customer_name, i_pajak,
            e.*, 'date_to_nota' AS dto, e.i_document_sj, e.d_document_sj, (COALESCE(d_receive, (a.d_document + INTERVAL '1 day' * b.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (a.n_customer_toplength::numeric))::date AS d_document_jatuh_tempo, c.e_sales AS e_salesman_name,
            t.i_dt_id AS i_document_tagihan,
            coalesce((e.v_dpp * a.n_tarif_pph) / 100, 0) v_tarif_pph
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            INNER JOIN tr_salesman c ON (c.id = a.id_salesman)
            INNER JOIN tr_area d ON (d.id = a.id_area)
            INNER JOIN (
                SELECT id_document, coalesce(b.i_document_new,b.i_document) AS i_document_sj, coalesce(d.i_referensi,e.i_referensi_om) AS i_document_order, b.d_document AS d_document_sj, b.d_receive, a.i_product_base,a.e_product_basename, e_brand_name, a.i_satuan_code AS e_satuan_name, v_price, n_quantity, v_total, v_diskon_total, a.v_dpp, round(a.v_dpp*c.pengali/c.pembagi,2) as v_dpp_new, a.v_ppn, a.v_netto
                FROM cte a
                INNER JOIN tm_sj b ON (b.id = a.id_document_sj) AND b.i_status NOT IN ('5', '9')
                INNER JOIN public.tr_tax_amount c ON (b.d_document BETWEEN c.d_start AND c.d_finish)
                LEFT JOIN tm_spb d ON (d.id = b.id_document_reff AND b.e_table_name = 'tm_spb')
                LEFT JOIN tm_spj e ON (e.id = b.id_document_reff AND b.e_table_name = 'tm_spj')
            ) e ON (e.id_document = a.id)
            LEFT JOIN tagihan t ON (t.i_nota = a.id)
            WHERE a.i_status::int IN ($i_status) AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.id_company = '$this->id_company' $where_and $where_like
            ORDER BY 1, 2, 3 ASC $paginate
        SQL;

        if ($asGrandTotal) {
            $sql = <<<SQL
                WITH CTE AS ($sql)
                SELECT SUM(n_quantity) n_quantity, SUM(v_total) v_total, SUM(v_diskon_total) v_diskon_total, SUM(v_dpp) v_dpp, SUM(v_dpp_new) as v_dpp_new, SUM(v_ppn) v_ppn, SUM(v_netto) v_netto, SUM(v_tarif_pph) v_tarif_pph
                FROM CTE
            SQL;
        }

        // var_dump($sql); die;

        return $this->db->query($sql);
    }

    public function get_target_real_sales(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND id_area = '$i_area' ";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND s.i_supplier_group = '$i_supplier_group'";
        }

        $sql = <<<SQL
            SELECT id_area, e_area, e_sales, sum(v_target) AS v_target,
                sum(v_spb_gross) AS v_spb_gross, COALESCE (round(sum(v_spb_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_gross, sum(v_spb_netto) AS v_spb_netto, COALESCE (round(sum(v_spb_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_netto,
                sum(v_nota_gross) AS v_nota_gross, COALESCE (round(sum(v_nota_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_gross, sum(v_nota_netto) AS v_nota_netto, COALESCE (round(sum(v_nota_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_netto,
                sum(v_retur_gross) AS v_retur_gross, COALESCE (round(sum(v_retur_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_retur_gross, sum(v_retur_netto) AS v_retur_netto, COALESCE (round(sum(v_retur_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_retur_netto
            FROM (
                /*TARGET*/
                SELECT c.id AS id_area, c.e_area, d.e_sales, sum(b.v_target) AS v_target, 0 AS v_spb_gross, 0 AS v_spb_netto, 0 AS v_nota_gross, 0 AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_target_penjualan a
                INNER JOIN tm_target_penjualan_item b ON (b.id_target = a.id)
                INNER JOIN tr_area c ON (c.id = a.id_area)
                INNER JOIN tr_salesman d ON (d.id = b.id_salesman)
                WHERE a.id_company = $id_company AND a.e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm')
                AND c.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                AND d.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username')
                GROUP BY 1,2,3
                UNION ALL
                SELECT c.id AS id_area, c.e_area, d.e_sales, sum(a.v_target) AS v_target, 0 AS v_spb_gross, 0 AS v_spb_netto, 0 AS v_nota_gross, 0 AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_target_customer a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                INNER JOIN tr_area c ON (c.id = b.id_area)
                INNER JOIN tr_customer_salesman s ON (s.id_customer = a.id_customer AND a.e_periode = s.e_periode)
                INNER JOIN tr_salesman d ON (d.id = s.id_salesman)
                WHERE a.id_company = $id_company AND a.e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm')
                AND c.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company ='$id_company' AND username = '$this->username')
                AND d.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company ='$id_company' AND username = '$this->username')
                GROUP BY 1,2,3
                /*TARGET*/
                UNION ALL
                /*SPB*/
                SELECT b.id AS id_area, b.e_area, c.e_sales, 0 AS v_target, sum(a.v_bruto) AS v_spb_gross, sum(a.v_netto) AS v_spb_netto, 0 AS v_nota_gross, 0 AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_spb a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tr_salesman c ON (c.id = a.id_salesman)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status::int IN ($i_status)
                AND b.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                AND c.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username') $where_supplier_group
                GROUP BY 1,2,3
                /*SPB*/
                UNION ALL
                /*NOTA*/
                SELECT a.id_area, b.e_area, c.e_sales, 0 AS v_target, 0 AS v_spb_gross, 0 AS v_spb_netto, sum(a.v_kotor) AS v_nota_gross, sum(a.v_bersih) AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_nota_penjualan a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tr_salesman c ON (c.id = a.id_salesman)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status::int IN ($i_status)
                AND a.id_area IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                AND a.id_salesman IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username') $where_supplier_group
                GROUP BY 1,2,3
                /*NOTA*/
                UNION ALL
                /*RETUR*/
                SELECT b.id_area, b.e_area, b.e_sales, 0 AS v_target, 0 AS v_spb_gross, 0 AS v_spb_netto, 0 AS v_nota_gross, 0 AS v_nota_netto, sum(a.v_kotor) AS v_retur_gross, sum(a.v_bersih) AS v_retur_netto
                FROM tm_retur_penjualan a
                INNER JOIN (
                    SELECT DISTINCT b.id_document, f.id AS id_area, f.e_area, g.e_sales
                    FROM tm_retur_penjualan_item b
                    INNER JOIN tm_nota_penjualan_item c ON (c.id = b.id_referensi_detail)
                    INNER JOIN tm_sj_item d ON (d.id = c.id_document_reff)
                    INNER JOIN tm_spb e ON (e.id = d.id_document_reff)
                    INNER JOIN tr_area f ON (f.id = e.id_area)
                    INNER JOIN tr_salesman g ON (g.id = e.id_salesman)
                    WHERE f.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                    AND g.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username')
                ) b ON (b.id_document = a.id)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status::int IN ($i_status) $where_supplier_group
                GROUP BY 1,2,3
                /*RETUR*/
            ) AS foo
            WHERE (
                e_area ILIKE '%$search%' OR
                e_sales ILIKE '%$search%'
            ) $where_and
            GROUP BY 1,2,3
            ORDER BY 2,3
            $paginate
        SQL;

        if ($asGrandTotal) {
            $sql = <<<SQL
                WITH CTE AS (
                    $sql
                )
                SELECT sum(v_target) AS v_target,
                    sum(v_spb_gross) AS v_spb_gross, COALESCE (round(sum(v_spb_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_gross, sum(v_spb_netto) AS v_spb_netto, COALESCE (round(sum(v_spb_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_netto,
                    sum(v_nota_gross) AS v_nota_gross, COALESCE (round(sum(v_nota_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_gross, sum(v_nota_netto) AS v_nota_netto, COALESCE (round(sum(v_nota_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_netto,
                    sum(v_retur_gross) AS v_retur_gross, COALESCE (round(sum(v_retur_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_retur_gross, sum(v_retur_netto) AS v_retur_netto, COALESCE (round(sum(v_retur_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_retur_netto
                FROM CTE
            SQL;
        }

        return $this->db->query($sql);
    }

    public function get_sales_performance(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND s.i_supplier_group = '$i_supplier_group'";
        }

        $sql = <<<SQL
            SELECT to_char(to_date(e_periode, 'yyyymm'),'mm FMMonth') AS periode, sum(v_target) AS v_target, sum(v_spb) AS v_spb, sum(v_sj) AS v_sj, sum(v_nota) AS v_nota, sum(v_spb) - sum(v_nota) AS v_lost, round(sum(v_nota) / NULLIF (sum(v_target),0)*100,2) AS n_nota_to_target
            FROM (
                SELECT e_periode, sum(v_total) AS v_target, 0 AS v_spb, 0 AS v_sj, 0 AS v_nota
                FROM tm_target_penjualan
                WHERE id_company = $id_company AND e_periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm') AND f_status = TRUE
                GROUP BY 1
                UNION ALL
                SELECT e_periode, sum(v_target) AS v_target, 0 AS v_spb, 0 AS v_sj, 0 AS v_nota
                FROM tm_target_customer
                WHERE id_company = $id_company AND e_periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm')
                GROUP BY 1
                UNION ALL
                SELECT to_char(d_document, 'yyyymm') AS periode, 0 AS v_target,	round(sum(v_netto)) AS v_spb, 0 AS v_sj, 0 AS v_nota
                FROM tm_spb a
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.i_status IN ('$i_status')
                    AND a.d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                GROUP BY 1
                UNION ALL
                SELECT to_char(d_document, 'yyyymm') AS periode, 0 AS v_target,	0 AS v_spb, round(sum(v_bersih)) AS v_sj, 0 AS v_nota
                FROM tm_sj a
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.i_status IN ('$i_status')
                    AND d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                GROUP BY 1
                UNION ALL
                SELECT to_char(d_document, 'yyyymm') AS periode, 0 AS v_target,	0 AS v_spb, 0 AS v_sj, round(sum(v_bersih)) AS v_nota
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.i_status IN ('$i_status')
                    AND d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                GROUP BY 1
            ) AS x
            GROUP BY 1
            ORDER BY 1
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_pulau(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND s.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                select a.id_customer AS i_customer, a.i_document AS i_nota, c.e_island_name AS e_area_island, a.d_document AS d_nota, b.n_quantity AS n_deliver, a.v_bersih AS v_nota_netto
                from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on (b.id_document = a.id)
                inner join tr_product_base f on (f.id = b.id_product)
                inner join tr_area c on (c.id = a.id_area)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                where a.id_company = $id_company and a.i_status IN ('$i_status') and
                (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                or a.d_document between '$date_from'::date and '$date_to'::date) $where_supplier_group $where_area $where_brand
                order by d_document desc, i_document desc
            ), netsales as (
                select distinct i_nota, e_area_island, d_nota, v_nota_netto from item
            ), frekuensi as (
                select distinct i_customer, e_area_island, d_nota from item
            ), island as (
                select distinct e_island_name AS e_area_island from tr_area where $id_company = ANY(id_company) AND e_island_name NOTNULL order by 1
            ), ob as (
                select distinct e_island_name AS e_area_island, count(distinct id_customer) as ob from tm_nota_penjualan a
                inner join tr_area b on (a.id_area = b.id)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                where a.id_company = $id_company and a.i_status IN ('$i_status') and s.f_status = 't' and
                a.d_document between DATE_TRUNC('year', '$date_from'::date) - interval '1 year' and '$date_to' $where_supplier_group $where_area
                group by 1 order by 1
            ), curprev as (
                select e_area_island, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                    select e_area_island,
                    count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                    count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                    0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                    from frekuensi
                    group by 1
                    union all
                    select e_area_island, 0 as prev_oa, 0 as oa,
                    sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                    sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty
                    , 0 as prev_nett, 0 as nett
                    from item
                    group by 1
                    union all
                    select e_area_island, 0 as prev_oa, 0 as oa, 0 as prev_qty, 0 as qty,
                    sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                    sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                        from netsales
                        group by 1
                    ) as a
                    group by 1 order by 1
            )
            select a.e_area_island as id, a.e_area_island, l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from island a
            left join ob b on (a.e_area_island = b.e_area_island)
            left join curprev c on (a.e_area_island = c.e_area_island)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from netsales) as d
            , lateral (
                    select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                    coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                    select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                    round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                    round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                    round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),1) as p_ctr
            ) as l2
            WHERE a.e_area_island ilike '%$search%'
            order by e_area_island ASC
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_area(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND s.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                select a.id_customer AS i_customer, a.i_document AS i_nota, c.i_area, a.d_document AS d_nota, b.n_quantity AS n_deliver, a.v_bersih AS v_nota_netto
                from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on (a.id = b.id_document)
                inner join tr_product_base f on (f.id = b.id_product)
                inner join tr_area c on (a.id_area = c.id)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                where a.id_company = $id_company and a.i_status = '$i_status' and
                (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand
                order by d_nota desc, i_nota desc
            ), netsales as (
                select distinct i_nota, i_area, d_nota, v_nota_netto from item
            ), frekuensi as (
                select distinct i_customer, i_area, d_nota from item
            ), area as (
                select distinct i_area, e_area AS e_area_name, e_island_name AS e_area_island from tr_area where $id_company = ANY(id_company) AND f_status = TRUE order by 1
            ), ob as (
                select distinct b.i_area, count(distinct id_customer) as ob from tm_nota_penjualan a
                inner join tr_area b on (a.id_area = b.id)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                where a.id_company = $id_company and a.i_status = '$i_status' and s.f_status = 't' and
                a.d_document between DATE_TRUNC('year', '$date_from'::date) - interval '1 year' and '$date_to' $where_supplier_group $where_area
                group by 1 order by 1
            ), curprev as (
                select i_area, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                    select i_area,
                    count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                from frekuensi
                group by 1
                union all
                select i_area, 0 as prev_oa, 0 as oa,
                sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty
                , 0 as prev_nett, 0 as nett
                from item
                group by 1
                union all
                select i_area, 0 as prev_oa, 0 as oa, 0 as prev_qty, 0 as qty,
                sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                    from netsales
                    group by 1
                ) as a
                group by 1 order by 1
            )
            select a.i_area as id, a.e_area_name, a.e_area_island, l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from area a
            left join ob b on (a.i_area = b.i_area)
            left join curprev c on (a.i_area = c.i_area)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from netsales) as d
            , lateral (
                select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),1) as p_ctr
            ) as l2
            WHERE (a.e_area_island ilike '%$search%' OR a.e_area_name ilike '%$search%')
            order by 3 asc, 2 ASC
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_kota(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                    select a.id_customer AS i_customer, a.i_document AS i_nota, e.id as i_city , a.d_document AS d_nota, b.n_quantity AS n_deliver, a.v_bersih AS v_nota_netto from tm_nota_penjualan a
                    inner join tm_nota_penjualan_item b on (a.id = b.id_document)
                    inner join tr_area c on (a.id_area = c.id)
                    inner join tr_customer d on (a.id_customer = d.id)
                    inner join tr_city e on (d.id_city = e.id)
                    inner join tr_product_base f on f.id = b.id_product
                    where a.id_company = $id_company and a.i_status = '$i_status' and
                    (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                    or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand
                    order by d_document desc, i_document desc
            ), netsales as (
                    select distinct i_nota, i_city, d_nota, v_nota_netto from item
            ), frekuensi as (
                    select distinct i_customer, i_city, d_nota from item
            ), city as (
                    select distinct a.id as i_city, e_area AS e_area_name, e_island_name AS e_area_island, a.e_city_name from tr_city a
                    inner join tr_area c on (a.id_area = c.id)
                    where $id_company = ANY (c.id_company) AND a.f_status= TRUE AND c.f_status = TRUE
                    order by 1,2,3
            ), ob as (
                    select distinct e.id as i_city, count(distinct a.id_customer) as ob from tm_nota_penjualan a
                    inner join tr_area c on (a.id_area = c.id)
                    inner join tr_customer d on (a.id_customer = d.id)
                    inner join tr_city e on (d.id_city = e.id)
                    where a.id_company = $id_company and a.i_status = '$i_status' and d.f_status = 't' and
                    a.d_document between DATE_TRUNC('year', '$date_from'::date) - interval '1 year' and '$date_to' $where_supplier_group $where_area
                    group by 1 order by 1
            ), curprev as (
                    select i_city, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                        select i_city,
                        count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                        count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                        0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                        from frekuensi
                        group by 1
                        union all
                        select i_city, 0 as prev_oa, 0 as oa,
                        sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                        sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty
                        , 0 as prev_nett, 0 as nett
                        from item
                        group by 1
                        union all
                        select i_city, 0 as prev_oa, 0 as oa, 0 as prev_qty, 0 as qty,
                        sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                        sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                        from netsales
                        group by 1
                    ) as a
                    group by 1 order by 1
            )
            select a.i_city as id, a.e_area_island, a.e_area_name, a.e_city_name,  l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from city a
            left join ob b on (a.i_city = b.i_city)
            left join curprev c on (a.i_city = c.i_city)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from netsales) as d
            , lateral (
                    select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                    coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                    select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                    round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                    round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                    round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            WHERE (a.e_area_island ilike '%$search%' OR a.e_area_name ilike '%$search%' OR a.e_city_name ilike '%$search%')
            order by 2,3,4 ASC
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_kecenderungan_toko_peritem(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                    SELECT a.id_area AS i_area, a.id_customer AS i_customer, b.i_product_base AS i_product, c.e_area AS e_area_name, d.i_customer AS i_customer_id,
                    d.e_customer_name, b.i_product_base AS i_product_id, b.e_product_basename AS e_product_name, a.i_document AS i_nota, a.d_document AS d_nota,
                    b.n_quantity AS n_deliver, round(b.v_netto,0) as v_nota_netto
                    from tm_nota_penjualan a
                    INNER JOIN f_perhitungan_nota_item_report_coretax($id_company, ('$date_from'::date - interval '1 years')::date, '$date_to') b ON (b.id_document = a.id)
                    inner join tr_area c on (a.id_area = c.id)
                    inner join tr_customer d on (a.id_customer = d.id)
                    inner join tr_product_base f on (f.i_product_base = b.i_product_base and f.id_company = $id_company)
                    where a.id_company = $id_company and a.i_status = '$i_status' and
                    (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                    or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand
                    order by a.d_document desc, a.i_document desc
            ), frekuensi as (
                    select distinct i_area, i_customer, i_product, d_nota from item
            ), trenditem as (
                    select distinct i_area, i_customer, i_product, e_area_name, i_customer_id, e_customer_name, i_product_id, e_product_name from item order by 4,6,7,8
            ), curprev as (
                    select i_area, i_customer, i_product, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                        select i_area, i_customer, i_product,
                        count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                        count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                        0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                        from frekuensi
                        group by 1,2,3
                        union all
                        select i_area, i_customer, i_product, 0 as prev_oa, 0 as oa,
                        sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                        sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty ,
                        sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                        sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                        from item
                        group by 1,2,3
                    ) as a
                    group by 1,2,3 order by 1
            )
            select row_number() over(order by e_area_name, e_customer_name, i_product_id, e_product_name asc) as id,
            e_area_name, i_customer_id, e_customer_name, i_product_id, e_product_name,  l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from trenditem a
            left join curprev c on (a.i_area = c.i_area and a.i_product = c.i_product and a.i_customer = c.i_customer)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from item) as d
            , lateral (
                    select coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                    coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                    select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                    round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                    round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                    round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),6) as p_ctr
            ) as l2
            WHERE (a.e_product_name ilike '%$search%' OR a.i_product_id ilike '%$search%' OR a.i_customer_id ilike '%$search%' OR a.e_customer_name ilike '%$search%' OR a.e_area_name ilike '%$search%')
            order by 2,4,6 ASC
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_kecenderungan_toko(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND e.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                    select a.id_area AS i_area, a.id_customer AS i_customer, e.i_product_base AS i_product, c.e_area AS e_area_name, d.i_customer AS i_customer_id,
                    d.e_customer_name, e.i_product_base AS i_product_id, e.e_product_basename AS e_product_name, a.i_document AS i_nota, a.d_document AS d_nota,
                    b.n_quantity AS n_deliver, a.v_bersih as v_nota_netto
                    from tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                    inner join tr_area c on (a.id_area = c.id)
                    inner join tr_customer d on (a.id_customer = d.id)
                    inner join tr_product_base e on (e.id = b.id_product)
                    where a.id_company = $id_company and a.i_status = '$i_status' and
                    (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                    or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand
                    order by a.d_document desc, a.i_document desc
            ), netsales as (
                    select distinct i_nota, i_area, i_customer, d_nota, v_nota_netto from item
            ), frekuensi as (
                    select distinct i_area, i_customer, d_nota from item
            ), trendheader as (
                    select distinct i_area, i_customer, e_area_name, i_customer_id, e_customer_name from item order by 3, 5
            ), curprev as (
                    select i_area, i_customer, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                        select i_area, i_customer,
                        count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                        count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                        0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                        from frekuensi
                        group by 1,2
                        union all
                        select i_area, i_customer, 0 as prev_oa, 0 as oa,
                        sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                        sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty
                        , 0 as prev_nett, 0 as nett
                        from item
                        group by 1,2
                        union all
                        select i_area, i_customer, 0 as prev_oa, 0 as oa, 0 as prev_qty, 0 as qty,
                        sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                        sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                        from netsales
                        group by 1,2
                    ) as a
                    group by 1,2 order by 1,2
            )
            select row_number() over(order by e_area_name, e_customer_name asc) as id,
            e_area_name, i_customer_id, e_customer_name, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from trendheader a
            left join curprev c on (a.i_area = c.i_area and a.i_customer = c.i_customer)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from netsales) as d
            , lateral (
                    select coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                    coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                    select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                    round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                    round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                    round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            WHERE (a.i_customer_id ilike '%$search%' OR a.e_customer_name ilike '%$search%' OR a.e_area_name ilike '%$search%')
            order by 2,4 ASC
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_klasifikasi_toko(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                    select a.id_customer AS i_customer, a.i_document AS i_nota, d.i_type_industry AS i_customer_type , a.d_document AS d_nota, b.n_quantity AS n_deliver, a.v_bersih AS v_nota_netto
                    from tm_nota_penjualan a
                    inner join tm_nota_penjualan_item b on (a.id = b.id_document)
                    inner join tr_area c on (a.id_area = c.id)
                    inner join tr_customer d on (a.id_customer = d.id)
                    inner join tr_product_base f on (f.id = b.id_product)
                    where a.id_company = $id_company and a.i_status = '$i_status' and
                    (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                    or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand
                    order by d_document desc, i_document desc
            ), netsales as (
                    select distinct i_nota, i_customer_type, d_nota, v_nota_netto from item
            ), frekuensi as (
                    select distinct i_customer, i_customer_type, d_nota from item
            ), ob as (
                    select distinct d.i_type_industry AS i_customer_type, count(distinct a.id_customer) as ob from tm_nota_penjualan a
                    inner join tr_customer d on (a.id_customer = d.id)
                    where a.id_company = $id_company and a.i_status = '$i_status' and d.f_status = 't' and
                    a.d_document between DATE_TRUNC('year', '$date_from'::date) - interval '1 year' and '$date_to' $where_supplier_group $where_area
                    group by 1 order by 1
            ), curprev as (
                    select i_customer_type, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                        select i_customer_type,
                        count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                        count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                        0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                        from frekuensi
                        group by 1
                        union all
                        select i_customer_type, 0 as prev_oa, 0 as oa,
                        sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                        sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty
                        , 0 as prev_nett, 0 as nett
                        from item
                        group by 1
                        union all
                        select i_customer_type, 0 as prev_oa, 0 as oa, 0 as prev_qty, 0 as qty,
                        sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                        sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                        from netsales
                        group by 1
                    ) as a
                    group by 1 order by 1
            )
            select a.i_type_industry as id, a.e_type_industry_name AS e_customer_typename, l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from tr_type_industry a
            left join ob b on (a.i_type_industry = b.i_customer_type)
            left join curprev c on (a.i_type_industry = c.i_customer_type)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from netsales) as d
            , lateral (
                    select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                    coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                    select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                    round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                    round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                    round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            where a.id_company = $id_company AND (a.e_type_industry_name ilike '%$search%')
            order by 2 ASC
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_bulanan(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                select a.id_customer AS i_customer, a.i_document AS i_nota, to_char(a.d_document, 'mm') as i_periode,  a.d_document AS d_nota, b.n_quantity AS n_deliver, a.v_bersih AS v_nota_netto
                from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on (a.id = b.id_document)
                inner join tr_area c on (a.id_area = c.id)
                inner join tr_customer d on (a.id_customer = d.id)
                inner join tr_product_base f on (f.id = b.id_product)
                where a.id_company = $id_company and a.i_status = '$i_status' and
                (EXTRACT(YEAR FROM a.d_document) between to_char('$date_from'::date,'YYYY')::int - 1 and to_char('$date_from'::date,'YYYY')::int - 1
                or EXTRACT(YEAR FROM a.d_document) between to_char('$date_from'::date,'YYYY')::int and to_char('$date_from'::date,'YYYY')::int) $where_supplier_group $where_area $where_brand
                order by d_document desc, i_document desc
            ), netsales as (
                select distinct i_nota, i_periode, d_nota, v_nota_netto from item
            ), frekuensi as (
                select distinct i_customer, i_periode, d_nota from item order by 2, 3 asc
            ), ob as (
                select distinct to_char(a.d_document, 'mm') as i_periode, count(distinct a.id_customer) as ob from tm_nota_penjualan a
                inner join tr_customer d on (a.id_customer = d.id)
                where a.id_company = $id_company and a.i_status = '$i_status' and d.f_status = 't' and
                EXTRACT(YEAR FROM a.d_document) BETWEEN to_char('$date_from'::date,'YYYY')::int - 1 AND to_char('$date_from'::date,'YYYY')::int $where_supplier_group $where_area
                group by 1 order by 1
            ), bulan as (
                SELECT to_char(mon, 'mm') as i_periode, to_char(mon, 'FMMonth') as e_periode from (
                    SELECT DATE_TRUNC('month', to_date('$date_from', 'yyyy')) + interval '1 month' * generate_series(0, 11) as mon
                ) as x
                order by 1
            ), curprev as (
                select i_periode, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                    select i_periode,
                    count(distinct i_customer) filter (where EXTRACT(YEAR FROM d_nota) = to_char('$date_from'::date,'YYYY')::int - 1) as prev_oa,
                    count(distinct i_customer) filter (where EXTRACT(YEAR FROM d_nota) = to_char('$date_from'::date,'YYYY')::int) as oa,
                    0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                    from frekuensi
                    group by 1
                    union all
                    select i_periode, 0 as prev_oa, 0 as oa,
                    sum(n_deliver) filter (where EXTRACT(YEAR FROM d_nota) = to_char('$date_from'::date,'YYYY')::int - 1) as prev_qty,
                    sum(n_deliver) filter (where EXTRACT(YEAR FROM d_nota) = to_char('$date_from'::date,'YYYY')::int) as qty
                    , 0 as prev_nett, 0 as nett
                    from item
                    group by 1
                    union all
                    select i_periode, 0 as prev_oa, 0 as oa, 0 as prev_qty, 0 as qty,
                    sum(v_nota_netto) filter (where EXTRACT(YEAR FROM d_nota) = to_char('$date_from'::date,'YYYY')::int - 1) as prev_nett,
                    sum(v_nota_netto) filter (where EXTRACT(YEAR FROM d_nota) = to_char('$date_from'::date,'YYYY')::int) as nett
                    from netsales
                    group by 1
                ) as a
                group by 1 order by 1
            )
            select a.i_periode as id, a.e_periode, l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from bulan a
            left join ob b on (a.i_periode = b.i_periode)
            left join curprev c on (a.i_periode = c.i_periode)
            cross join (select sum(v_nota_netto) filter (where EXTRACT(YEAR FROM d_nota) = to_char('$date_from'::date,'YYYY')::int) as nett_ctr from netsales) as d
            , lateral (
                select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            where a.e_periode ilike '%$search%'
            order by 1 ASC
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_merek(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND e.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                select a.id_customer AS i_customer, a.i_document AS i_nota, e.i_brand AS i_product_group , a.d_document AS d_nota,
                b.n_quantity AS n_deliver, round(b.v_netto,0) as v_nota_netto
                from tm_nota_penjualan a
                INNER JOIN f_perhitungan_nota_item_report_coretax($id_company, ('$date_from'::date - interval '1 years')::date, '$date_to') b ON (b.id_document = a.id)
                inner join tr_area c on (a.id_area = c.id)
                inner join tr_customer d on (a.id_customer = d.id)
                inner join (
                    select distinct on (i_product_base, id_company) i_product_base, id_company, i_brand from tr_product_base
                    where id_company = $id_company
                    order by i_product_base, id_company , f_status desc, i_brand asc
                ) as e on (b.i_product_base = e.i_product_base AND e.id_company = $id_company)
                where a.id_company = $id_company and a.i_status = '$i_status' and
                (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand
                order by a.d_document desc, a.i_document desc
            ), frekuensi as (
                select distinct i_customer, i_product_group, d_nota from item
            ), ob as (
                select distinct d.i_brand AS i_product_group, count(distinct a.id_customer) as ob from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on (a.id = b.id_document)
                inner join tr_product_base d on (b.id_product = d.id)
                inner join tr_customer s on (s.id = a.id_customer)
                where a.id_company = $id_company and a.i_status = '$i_status' and s.f_status = 't' and
                a.d_document between DATE_TRUNC('year', '$date_from'::date) - interval '1 year' and '$date_to' $where_supplier_group $where_area
                group by 1 order by 1
            ), curprev as (
                select i_product_group, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                    select i_product_group,
                    count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                    count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                    0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                    from frekuensi
                    group by 1
                    union all
                    select i_product_group, 0 as prev_oa, 0 as oa,
                    sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                    sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty,
                    sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                    sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                    from item
                    group by 1
                ) as a
                group by 1 order by 1
            )
            select a.id as id, a.e_brand_name AS e_product_groupname, l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from tr_brand a
            left join ob b on (a.i_brand = b.i_product_group)
            left join curprev c on (a.i_brand = c.i_product_group)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from item) as d
            , lateral (
                select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            where a.id_company = $id_company AND a.e_brand_name ilike '%$search%'
            order by 2 asc
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_kategori(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            with item as (
                select a.id_customer AS i_customer, a.i_document AS i_nota, e.i_kode_kelompok AS i_product_category , a.d_document AS d_nota,
                b.n_quantity AS n_deliver, round(b.v_netto,0) as v_nota_netto
                from tm_nota_penjualan a
                INNER JOIN f_perhitungan_nota_item_report_coretax($id_company, ('$date_from'::date - interval '1 years')::date, '$date_to') b ON (b.id_document = a.id)
                inner join tr_area c on (a.id_area = c.id)
                inner join tr_customer d on (a.id_customer = d.id)
                inner join (
                    select distinct on (i_product_base, id_company) i_product_base, id_company, i_kode_kelompok from tr_product_base
                    where id_company = $id_company
                    order by i_product_base, id_company , f_status desc, i_kode_kelompok asc
                ) as e on (b.i_product_base = e.i_product_base AND e.id_company = $id_company)
                where a.id_company = $id_company and a.i_status = '$i_status' and
                (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area
                order by a.d_document desc, a.i_document desc
            ), frekuensi as (
                select distinct i_customer, i_product_category, d_nota from item
            ), ob as (
                select distinct d.i_kode_kelompok AS i_product_category, count(distinct a.id_customer) as ob from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on (a.id = b.id_document)
                inner join tr_product_base d on (b.id_product = d.id)
                inner join tr_customer s on (s.id = a.id_customer)
                where a.id_company = $id_company and a.i_status = '$i_status' and s.f_status = 't' and
                a.d_document between DATE_TRUNC('year', '$date_from'::date) - interval '1 year' and '$date_to' $where_supplier_group $where_area
                group by 1 order by 1
            ), curprev as (
                select i_product_category, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                    select i_product_category,
                    count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                    count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                    0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                    from frekuensi
                    group by 1
                    union all
                    select i_product_category, 0 as prev_oa, 0 as oa,
                    sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                    sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty,
                    sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                    sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                    from item
                    group by 1
                ) as a
                group by 1 order by 1
            )
            select a.id as id, a.e_nama_kelompok AS e_product_categoryname, l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from tr_kelompok_barang a
            left join ob b on (a.i_kode_kelompok = b.i_product_category)
            left join curprev c on (a.i_kode_kelompok = c.i_product_category)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from item) as d
            , lateral (
                select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            where a.id_company = $id_company AND a.e_nama_kelompok ilike '%$search%'
            order by 2 asc
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_barang(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $sql = <<<SQL
            WITH item as (
                select a.id_customer AS i_customer, a.i_document AS i_nota, b.i_product_base AS i_product, b.i_product_base AS i_product_id, b.e_product_basename AS e_product_name, a.d_document AS d_nota,
                sum(b.n_quantity) AS n_deliver, round(sum(b.v_netto),0) as v_nota_netto
                from tm_nota_penjualan a
                INNER JOIN f_perhitungan_nota_item_report_coretax($id_company, ('$date_from'::date - interval '1 years')::date, '$date_to') b ON (b.id_document = a.id)
                inner join tr_area c on (a.id_area = c.id)
                inner join tr_customer d on (a.id_customer = d.id)
                inner join tr_product_base f on (f.i_product_base = b.i_product_base and f.id_company = $id_company)
                where a.id_company = $id_company and a.i_status = '$i_status' and
                (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years'
                or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand
                group by 1,2,3,4,5,6
                order by a.d_document desc, a.i_document desc
            ), frekuensi as (
                select distinct i_customer, i_product, d_nota from item
            ), product as (
                select distinct on (i_product, i_product_id) i_product, i_product_id, e_product_name from item order by i_product, i_product_id, e_product_name asc
            ), ob as (
                select distinct c.i_product_base AS i_product, count(distinct a.id_customer) as ob from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on (a.id = b.id_document)
                inner join tr_product_base c on (c.id = b.id_product)
                inner join tr_customer s on (s.id = a.id_customer)
                where a.id_company = $id_company and a.i_status = '$i_status' and s.f_status = 't' and
                a.d_document between DATE_TRUNC('year', '$date_from'::date) - interval '1 year' and '$date_to' $where_supplier_group $where_area
                group by 1 order by 1
            ), curprev as (
                select i_product, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                    select i_product,
                    count(distinct i_customer) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_oa,
                    count(distinct i_customer) filter (where d_nota between '$date_from' and '$date_to') as oa,
                    0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                    from frekuensi
                    group by 1
                    union all
                    select i_product, 0 as prev_oa, 0 as oa,
                    sum(n_deliver) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_qty,
                    sum(n_deliver) filter (where d_nota between '$date_from' and '$date_to') as qty,
                    sum(v_nota_netto) filter (where d_nota between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years') as prev_nett,
                    sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett
                    from item
                    group by 1
                ) as a
                group by 1 order by 1
            )
            select a.i_product, a.i_product_id, a.e_product_name, l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty,
            l1.qty, l2.p_qty, l1.prev_nett, l1.nett, p_nett, p_ctr from product a
            left join ob b on (a.i_product = b.i_product)
            left join curprev c on (a.i_product = c.i_product)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from item) as d
            , lateral (
                select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett
            ) as l1
            , lateral (
                select round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            where (a.i_product_id ilike '%$search%' OR a.e_product_name ilike '%$search%')
            order by 3 asc, 2 asc
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_spb_vs_sj_nasional(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND aa.i_area = '$i_area' ";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND c.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                a.e_area ILIKE '%$search%' OR
                a.i_spb ILIKE '%$search%' OR
                a.i_sj ILIKE '%$search%' OR
                a.i_nota ILIKE '%$search%' OR
                a.e_customer ILIKE '%$search%' OR
                a.status ILIKE '%$search%'
            ) ";
        }

        $sql = <<<SQL
            SELECT DISTINCT *,
                to_date(d_approve_ar,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_ar,
                to_date(d_approve_sales,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_as,
                to_date(d_sj,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_sj,
                to_date(d_nota,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_nota,
                to_date(d_dkb,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_dkb,
                to_date(d_receive,'dd-mm-yyyy') - to_date(d_spb,'dd-mm-yyyy') AS d_spb_receive,
                to_date(d_dkb,'dd-mm-yyyy') - to_date(d_sj,'dd-mm-yyyy') AS d_sj_dkb,
                to_date(d_receive,'dd-mm-yyyy') - to_date(d_dkb,'dd-mm-yyyy') AS d_dkb_receive
            FROM (
                SELECT a.i_document AS i_spb, to_char(a.d_document, 'dd-mm-yyyy') AS d_spb,
                    to_char(a.d_approve_as, 'dd-mm-yyyy') AS d_approve_sales,
                    to_char(a.d_approve_keuangan, 'dd-mm-yyyy') AS d_approve_ar,
                    b.i_sales ||' ~ '|| b.e_sales AS e_sales,
                    c.i_customer ||' ~ '|| c.e_customer_name AS e_customer,
                    d.i_area ||' ~ '|| d.e_area AS e_area, a.v_netto AS v_spb, COALESCE (v_bersih,0) AS v_nota, a.v_netto - COALESCE (v_bersih, 0) AS v_pendingan, round((COALESCE (v_bersih, 0) / NULLIF (a.v_netto,0))*100,2)||' %' AS persentase,
                    CASE
                        WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dikirim ke Atasan'
                        WHEN a.i_status = '2' AND d_approve_sales ISNULL THEN 'Menunggu Dokumen SPB Disetujui Admin Sales'
                        WHEN a.i_status = '2' AND d_approve_ar ISNULL THEN 'Menunggu Dokumen SPB Disetujui AR'
                        WHEN a.i_status = '9' THEN 'Dokumen SPB Dibatalkan'
                        WHEN a.i_status = '4' THEN 'Dokumen SPB Direject'
                        WHEN a.i_status = '5' THEN 'Dokumen SPB Dihapus'
                        WHEN a.i_status = '6' AND i_status_sj IS NULL THEN 'Menunggu Dokumen SPB dibuat SJ'
                        WHEN a.i_status = '6' AND i_status_sj = '1' THEN 'Menunggu Dokumen SJ Dikirim ke Atasan'
                        WHEN a.i_status = '6' AND i_status_sj = '2' THEN 'Menunggu Dokumen SJ Disetujui SPV Gudang'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive IS NULL THEN 'Menunggu Dokumen SJ diterima Toko'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota IS NULL THEN 'Menunggu Dokumen SPB dibuat Nota'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '1' THEN 'Menunggu Dokumen Nota Dikirim ke SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '2' THEN 'Menunggu Dokumen Nota disetujui SPV Keuangan'
                        WHEN a.i_status = '6' AND i_status_sj = '6' AND e.d_receive NOTNULL AND i_status_nota = '6' THEN 'Dokumen SPB Sudah Dinotakan'
                    END AS status, i_sj, to_char(e.d_sj, 'dd-mm-yyyy') AS d_sj, to_char(j.d_sl, 'dd-mm-yyyy') AS d_dkb, i_nota, to_char(d_nota, 'dd-mm-yyyy') AS d_nota, to_char(e.d_receive, 'dd-mm-yyyy') AS d_receive, a.i_reff_salesforce, i.i_document AS i_spb_turunan,
                    cc.e_city_name
                FROM tm_spb a
                INNER JOIN tr_area aa ON (aa.id = a.id_area)
                INNER JOIN tr_salesman b ON (b.id = a.id_salesman)
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN tr_city cc ON (cc.id = c.id_city)
                INNER JOIN tr_area d ON (d.id = a.id_area)
                LEFT JOIN (
                    SELECT a.i_document, max(a.d_approve) AS d_approve_sales FROM tm_menu_approve a
                    INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                    WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '5' AND b.id_company = '$id_company'
                    GROUP BY 1
                    ORDER BY 1
                ) f ON (f.i_document = a.id)
                LEFT JOIN (
                    SELECT a.i_document, max(a.d_approve) AS d_approve_ar FROM tm_menu_approve a
                    INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                    WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '13' AND b.id_company = '$id_company'
                    GROUP BY 1
                    ORDER BY 1
                ) g ON (g.i_document = a.id)
                LEFT JOIN (
                    SELECT DISTINCT a.i_status AS i_status_sj, a.id AS id_sj, b.id_document_reff, coalesce(a.i_document_new, a.i_document) AS i_sj, a.d_document AS d_sj, a.d_receive
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                    WHERE a.id_company = '$id_company' AND a.i_status IN ('1','2','3','6')
                    ORDER BY a.id
                ) e ON (e.id_document_reff = a.id)
                LEFT JOIN (
                    SELECT id_sj, a.i_status AS i_status_nota, coalesce(a.i_document_new, a.i_document) AS i_nota, a.d_document AS d_nota, a.v_bersih
                    FROM tm_nota_penjualan a
                    INNER JOIN (
                        SELECT DISTINCT a.id_document AS id_nota, c.id_document AS id_sj
                        FROM tm_nota_penjualan_item a
                        INNER JOIN tm_sj_item c ON (c.id = a.id_document_reff)
                        ORDER BY a.id_document
                    ) b ON (b.id_nota = a.id)
                    WHERE a.id_company = '$id_company' AND a.i_status IN ('1','2','3','6')
                    ORDER BY id_sj
                ) h ON (h.id_sj = e.id_sj)
                LEFT JOIN tm_spb i ON (a.id_spb_turunan = i.id)
                LEFT JOIN (
                    /* SELECT b.id_sj, a.d_sl, a.i_sl
                    FROM tm_sl a
                    INNER JOIN tm_sl_item b ON (b.id_sl = a.id)
                    WHERE a.i_status = '6'
                    ORDER BY b.id_sj */
                    SELECT b.id_sj, max(a.d_sl) AS d_sl
                    FROM tm_sl a
                    INNER JOIN tm_sl_item b ON (b.id_sl = a.id)
                    WHERE a.i_status = '6'
                    GROUP BY 1
                    ORDER BY b.id_sj
                ) j ON (j.id_sj = e.id_sj)
                WHERE a.id_company = '$id_company' AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.id_area IN (
                    SELECT id_area FROM tm_user_area WHERE username = '$username'
                    AND id_company = $id_company
                ) AND a.id_salesman IN (
                    SELECT id_salesman FROM public.tm_user_salesman WHERE username = '$username' AND id_company = $id_company
                ) $where_and ORDER BY 2,1
            ) a
            $where_like
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_salesman(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND d.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND a.id_area = '$i_area'";
        }

        $start = new DateTime($date_from);
        $end = new DateTime($date_to);

        $period = new DatePeriod($start, new DateInterval('P1M'), $end);

        $union_target_collection = '';

        foreach ($period as $e_periode) {
            $periode_str = $e_periode->format('Ym');
            $union_target_collection .= <<<SQL
                SELECT id_area AS i_area, id_salesman AS i_salesman, sum(v_target) AS v_target_coll, sum(v_realisasi) AS v_real_coll
                FROM f_perhitungan_target_collection($id_company, '$periode_str')
                GROUP BY 1,2
                union
            SQL;
        }

        $union_target_collection = substr($union_target_collection, 0, -5);

        $sql = <<<SQL
            with base as (
                    SELECT a.id_customer AS i_customer, a.id AS i_nota, a.id_area AS i_area, a.id_salesman AS i_salesman, TRUE AS f_insentif,
                    a.d_document AS d_nota,  c.d_jatuh_tempo_top AS d_jatuh_tempo, ab.n_quantity AS n_deliver, a.v_bersih AS v_nota_netto, a.v_sisa
                    FROM produksi.tm_nota_penjualan a
                    INNER JOIN produksi.tr_customer cc ON (cc.id = a.id_customer)
                    INNER JOIN produksi.tm_nota_penjualan_item ab ON ab.id_document = a.id
                    INNER JOIN produksi.tm_sj_item bc ON (bc.id = ab.id_document_reff)
                    INNER JOIN produksi.tm_sj cd ON (cd.id = bc.id_document)
                    INNER JOIN produksi.tr_product_base f on f.id = ab.id_product,
                    LATERAL (SELECT (COALESCE(d_receive, (a.d_document + INTERVAL '1 day' * cc.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (a.n_customer_toplength::numeric))::date AS d_jatuh_tempo_top ) c
                    WHERE a.i_status = '$i_status' AND a.id_company = $id_company AND
                    (a.d_document between '$date_from'::date - interval '1 years' and '$date_to'::date - interval '1 years' or a.d_document between '$date_from' and '$date_to') $where_supplier_group $where_area $where_brand /*a.d_document BETWEEN '$date_from' AND '$date_to' and cc.f_status = 't'*/
            ), nota as (
                    select distinct i_customer, i_nota, i_area, i_salesman, f_insentif , d_jatuh_tempo, d_nota, v_nota_netto, v_sisa from base
            ), collection as (
                    SELECT i_area, i_salesman, sum(v_target_coll) AS v_target_coll, sum(v_real_coll) AS v_real_coll
                    FROM (
                        $union_target_collection
                    ) as x
                    group by 1,2 order by 1,2
            ), target as  (
                    select i_area, i_salesman, sum(v_target) v_target, sum(v_realisasi) v_realisasi from (
                        select id_area AS i_area, b.id_salesman AS i_salesman, sum(b.v_target) as v_target, 0 as v_realisasi
                        from tm_target_penjualan_item b
                        INNER JOIN tm_target_penjualan a ON (a.id = b.id_target)
                        WHERE a.f_status = TRUE AND a.id_company = $id_company and e_periode between to_char('$date_from'::date, 'yyyymm') and to_char('$date_to'::date, 'yyyymm') $where_supplier_group $where_area
                        group by 1,2
                        union ALL
                        select id_area, id_salesman , 0 as v_target , sum(v_bersih) as v_realisasi
                        from tm_nota_penjualan
                        where id_company = $id_company and i_status = '$i_status'
                        and to_char(d_document,'yyyymm') between to_char('$date_from'::date, 'yyyymm') and to_char('$date_to'::date, 'yyyymm') $where_supplier_group $where_area
                        group by 1,2
                    ) as x
                    group by 1,2 order by 1,2
            ), frekuensi as (
                    select distinct i_customer, i_area, i_salesman, d_nota from base
            ), sales as (
                    select distinct i_area, i_salesman , e_area_name, e_salesman_name from (
                        select distinct d.id AS i_area, a.id_salesman AS i_salesman, d.e_area AS e_area_name, c.e_sales AS e_salesman_name
                        from tr_customer_salesman a
                        INNER JOIN tr_customer b ON (b.id = a.id_customer)
                        inner join tr_salesman c on (a.id_salesman = c.id)
                        inner join tr_area d on (c.id_area = d.id)
                        where a.id_company = $id_company  AND a.e_periode between to_char('$date_from'::date, 'yyyymm') and to_char('$date_to'::date, 'yyyymm') $where_area
                        union all
                        select distinct a.i_area, a.i_salesman, e_area AS e_area_name, e_sales AS e_salesman_name from nota a
                        inner join tr_salesman c on (a.i_salesman = c.id)
                        inner join tr_area d on (a.i_area  = d.id)
                    ) as d
                    where d.i_area is not null
            ), ob as (
                    /*select distinct i_area , i_salesman, count(distinct i_customer) as ob from nota
                    where d_nota between (DATE_TRUNC('year', '$date_from'::date)- interval '1 year')::date and eomonth('$date_to'::date)
                    group by 1,2 order by 1,2 */
                    select c.id_area as i_area, a.id_salesman as i_salesman, count(distinct a.id_customer) as ob from produksi.tr_customer_salesman a
                    inner join (
                        select distinct a.id_customer, d.id_salesman, e.i_sales, a.d_document from produksi.tm_nota_penjualan a
                        inner join produksi.tm_nota_penjualan_item b on (a.id = b.id_document)
                        inner join produksi.tm_sj_item c on (b.id_document_reff = c.id)
                        inner join produksi.tm_spb d on (c.id_document_reff = d.id)
                        inner join produksi.tr_salesman e on (d.id_salesman = e.id)
                        where a.id_company = $id_company and a.i_status = '$i_status' and
                        a.d_document between (DATE_TRUNC('year', '$date_from'::date)- interval '1 year')::date and eomonth('$date_to'::date)
                        order by 3 desc
                    ) as b on (a.id_customer = b.id_customer)
                     inner join produksi.tr_salesman c on (a.id_salesman = c.id)
                    where a.id_company = $id_company and a.f_status = true and to_date(a.e_periode, 'yyyymm') between '$date_from' and '$date_to'
                    group by 1,2
            ), curprev as (
                    select i_area, i_salesman, sum(prev_oa) prev_oa, sum(oa) oa, sum(prev_qty) prev_qty, sum(qty) qty, sum(prev_nett) prev_nett, sum(nett) nett from (
                        select i_area, i_salesman,
                        count(distinct i_customer) filter (where d_nota between ('$date_from'::date - interval '1 year')::date and eomonth(('$date_to'::date - interval '1 years')::date)) as prev_oa,
                        count(distinct i_customer) filter (where d_nota between '$date_from'::date and eomonth('$date_to'::date)) as oa,
                        0 as prev_qty, 0 as qty, 0 as prev_nett, 0 as nett
                        from frekuensi
                        group by 1,2
                        union all
                        select i_area, i_salesman, 0 as prev_oa, 0 as oa,
                        sum(n_deliver) filter (where d_nota between ('$date_from'::date - interval '1 year')::date and eomonth(('$date_to'::date - interval '1 years')::date)) as prev_qty,
                        sum(n_deliver) filter (where d_nota between '$date_from'::date and eomonth('$date_to'::date)) as qty
                        , 0 as prev_nett, 0 as nett
                        from base
                        group by 1,2
                        union all
                        select i_area, i_salesman, 0 as prev_oa, 0 as oa, 0 as prev_qty, 0 as qty,
                        sum(v_nota_netto) filter (where d_nota between ('$date_from'::date - interval '1 year')::date and eomonth(('$date_to'::date - interval '1 years')::date)) as prev_nett,
                        sum(v_nota_netto) filter (where d_nota between '$date_from'::date and eomonth('$date_to'::date)) as nett
                        from nota
                        group by 1,2
                    ) as a
                    group by 1,2 order by 1
            )
            select row_number() over(order by a.e_area_name, a.e_salesman_name asc) as id, a.e_area_name, a.e_salesman_name,
            l1.v_target_coll, l1.v_real_coll, l2.p_coll, l1.v_target, l1.v_realisasi, l2.p_target,
            l1.ob, l1.prev_oa, l1.oa, l2.p_oa, l1.prev_qty, l1.qty, l2.p_qty,
            l1.prev_nett, l1.nett, p_nett, p_ctr from sales a
            left join ob b on (a.i_area = b.i_area and a.i_salesman = b.i_salesman)
            left join curprev c on (a.i_area = c.i_area and a.i_salesman = c.i_salesman)
            left join collection e on (a.i_area = e.i_area and a.i_salesman = e.i_salesman)
            left join target f on (a.i_area = f.i_area and a.i_salesman = f.i_salesman)
            cross join (select sum(v_nota_netto) filter (where d_nota between '$date_from' and '$date_to') as nett_ctr from nota) as d
            , lateral (
                    select coalesce(ob,0) ob, coalesce(prev_oa,0) prev_oa, coalesce(oa,0) oa, coalesce(prev_qty,0) prev_qty, coalesce(qty,0) qty,
                    coalesce(prev_nett,0) prev_nett, coalesce(nett,0) nett, coalesce(v_target_coll,0) v_target_coll, coalesce(v_real_coll,0) v_real_coll,
                    coalesce(v_target,0) v_target, coalesce(v_realisasi,0) v_realisasi
            ) as l1
            , lateral (
                    select round(coalesce((l1.v_real_coll - l1.v_target_coll) / nullif(l1.v_target_coll,0) * 100,0),2) as p_coll,
                    round(coalesce((l1.v_realisasi - l1.v_target) / nullif(l1.v_target,0) * 100,0),2) as p_target,
                    round(coalesce((l1.oa - l1.prev_oa) / nullif(l1.prev_oa,0) * 100,0),2) as p_oa,
                    round(coalesce((l1.qty - l1.prev_qty) / nullif(l1.prev_qty,0) * 100,0),2) as p_qty,
                    round(coalesce((l1.nett - l1.prev_nett) / nullif(l1.prev_nett,0) * 100,0),2) as p_nett,
                    round(coalesce(l1.nett / nullif(d.nett_ctr,0) * 100,0),4) as p_ctr
            ) as l2
            where (a.e_area_name ilike '%$search%' OR a.e_salesman_name ilike '%$search%')
            order by 2,3 asc
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_monthly(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = "WHERE b.i_supplier_group = '$i_supplier_group'";
        }

        $sql = <<<SQL
            SELECT concat(right(a.i_periode,2),' ',to_char(to_date(a.i_periode,'yyyymm'), 'FMMonth')) AS e_periode, sum(n_target) AS n_target, sum(v_target) AS v_target, sum(n_fc) AS n_fc, sum(v_fc) AS v_fc, sum(n_spb) AS n_spb, sum(v_spb) AS v_spb, sum(n_sj) AS n_sj, sum(v_sj) AS v_sj,
            sum(n_pending) AS n_pending, sum(v_spb) - sum(v_sj) AS v_pending,
            round(COALESCE (sum(n_spb) / NULLIF (sum(n_target),0),0),2) * 100 AS n_spb_to_target,
            round(COALESCE (sum(n_sj) / NULLIF (sum(n_target),0),0),2) * 100 AS n_sj_to_target,
            round(COALESCE (sum(n_spb) / NULLIF (sum(n_fc),0),0),2) * 100 AS n_spb_to_fc,
            round(COALESCE (sum(n_sj) / NULLIF (sum(n_fc),0),0),2) * 100 AS n_sj_to_fc,
            round(COALESCE (sum(n_sj) / NULLIF (sum(n_spb),0),0),2) * 100 AS n_sj_to_spb,
            round(COALESCE (sum(n_pending) / NULLIF (sum(n_target),0),0),2) * 100 AS n_pending_to_target,
            round(COALESCE (sum(n_pending) / NULLIF (sum(n_fc),0),0),2) * 100 AS n_pending_to_fc,
            round(COALESCE (sum(n_pending) / NULLIF (sum(n_spb),0),0),2) * 100 AS n_pending_to_spb
            FROM f_sales_report_distributor_old('$id_company','$date_from','$date_to') a
            INNER JOIN tr_customer b ON (b.id = a.id_customer),
            LATERAL (SELECT n_spb - n_sj AS n_pending) c
            $where_supplier_group
            GROUP BY 1
            ORDER BY 1
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_omset(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = "WHERE b.i_supplier_group = '$i_supplier_group'";
        }

        $sql = <<<SQL
            SELECT b.e_customer_name, sum(n_target) AS n_target, sum(v_target) AS v_target, sum(n_fc) AS n_fc, sum(v_fc) AS v_fc, sum(n_spb) AS n_spb, sum(v_spb) AS v_spb, sum(n_sj) AS n_sj, sum(v_sj) AS v_sj,
            sum(n_pending) AS n_pending, sum(v_spb) - sum(v_sj) AS v_pending,
            round(COALESCE (sum(n_spb) / NULLIF (sum(n_target),0),0),2) * 100 AS n_spb_to_target,
            round(COALESCE (sum(n_sj) / NULLIF (sum(n_target),0),0),2) * 100 AS n_sj_to_target,
            round(COALESCE (sum(n_spb) / NULLIF (sum(n_fc),0),0),2) * 100 AS n_spb_to_fc,
            round(COALESCE (sum(n_sj) / NULLIF (sum(n_fc),0),0),2) * 100 AS n_sj_to_fc,
            round(COALESCE (sum(n_sj) / NULLIF (sum(n_spb),0),0),2) * 100 AS n_sj_to_spb,
            round(COALESCE (sum(n_pending) / NULLIF (sum(n_target),0),0),2) * 100 AS n_pending_to_target,
            round(COALESCE (sum(n_pending) / NULLIF (sum(n_fc),0),0),2) * 100 AS n_pending_to_fc,
            round(COALESCE (sum(n_pending) / NULLIF (sum(n_spb),0),0),2) * 100 AS n_pending_to_spb
            FROM f_sales_report_distributor_old('$id_company','$date_from','$date_to') a
            INNER JOIN tr_customer b ON (b.id = a.id_customer),
            LATERAL (SELECT n_spb - n_sj AS n_pending) c
            $where_supplier_group
            GROUP BY 1
            ORDER BY 1
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_customer(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = "WHERE b.i_supplier_group = '$i_supplier_group'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND f.i_brand IN ($i_brand)";
        }

        $sql = <<<SQL
            SELECT *, round(v_sj_now / NULLIF(SUM(v_sj_now) OVER (),0) * 100,2) AS net
            FROM (
                SELECT
                    e_customer_name,
                    sum(n_fc_last) AS n_fc_last,
                    sum(n_fc_now) AS n_fc_now,
                    COALESCE ((sum(n_fc_now)/NULLIF(sum(n_fc_last),0)) - 1,0) * 100 AS n_growth_fc,
                    sum(n_spb_last) AS n_spb_last,
                    sum(n_spb_now) AS n_spb_now,
                    COALESCE ((sum(n_spb_now)/NULLIF(sum(n_spb_last),0)) - 1,0) * 100 AS n_growth_spb,
                    sum(n_sj_last) AS n_sj_last,
                    sum(n_sj_now) AS n_sj_now,
                    COALESCE ((sum(n_sj_now)/NULLIF(sum(n_sj_last),0)) - 1,0) * 100 AS n_growth_sj,
                    sum(n_pending_last) AS n_pending_last,
                    sum(n_pending_now) AS n_pending_now,
                    COALESCE ((sum(n_pending_now)/NULLIF(sum(n_pending_last),0)) - 1,0) * 100 AS n_growth_pending,
                    sum(v_fc_last) AS v_fc_last,
                    sum(v_fc_now) AS v_fc_now,
                    COALESCE ((sum(v_fc_now)/NULLIF(sum(v_fc_last),0)) - 1,0) * 100 AS v_growth_fc,
                    sum(v_spb_last) AS v_spb_last,
                    sum(v_spb_now) AS v_spb_now,
                    COALESCE ((sum(v_spb_now)/NULLIF(sum(v_spb_last),0)) - 1,0) * 100 AS v_growth_spb,
                    sum(v_sj_last) AS v_sj_last,
                    sum(v_sj_now) AS v_sj_now,
                    COALESCE ((sum(v_sj_now)/NULLIF(sum(v_sj_last),0)) - 1,0) * 100 AS v_growth_sj,
                    sum(v_pending_last) AS v_pending_last,
                    sum(v_pending_now) AS v_pending_now,
                    COALESCE ((sum(v_pending_now)/NULLIF(sum(v_pending_last),0)) - 1,0) * 100 AS v_growth_pending
                FROM (
                    SELECT b.e_customer_name,
                        0 AS n_fc_last, sum(n_fc) AS n_fc_now,
                        0 AS v_fc_last, sum(v_fc) AS v_fc_now,
                        0 AS n_spb_last, sum(n_spb) AS n_spb_now,
                        0 AS v_spb_last, sum(v_spb) AS v_spb_now,
                        0 AS n_sj_last, sum(n_sj) AS n_sj_now,
                        0 AS v_sj_last, sum(v_sj) AS v_sj_now,
                        0 AS n_pending_last, sum(n_spb) - sum(n_sj) AS n_pending_now,
                        0 AS v_pending_last, sum(v_spb) - sum(v_sj) AS v_pending_now
                    FROM f_sales_report_distributor_old('$id_company','$date_from','$date_to') a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    $where_supplier_group
                    GROUP BY 1
                    UNION ALL
                    SELECT b.e_customer_name,
                        sum(n_fc) AS n_fc_last, 0 AS n_fc_now,
                        sum(v_fc) AS v_fc_last, 0 AS v_fc_now,
                        sum(n_spb) AS n_spb_last, 0 AS n_spb_now,
                        sum(v_spb) AS v_spb_last, 0 AS v_spb_now,
                        sum(n_sj) AS n_sj_last, 0 AS n_sj_now,
                        sum(v_sj) AS v_sj_last, 0 AS v_sj_now,
                        sum(n_spb) - sum(n_sj) AS n_pending_last, 0 AS n_pending_now,
                        sum(v_spb) - sum(v_sj) AS v_pending_last, 0 AS v_pending_now
                    FROM f_sales_report_distributor_old('$id_company',('$date_from'::date - INTERVAL '1 YEAR')::date,('$date_to'::date - INTERVAL '1 YEAR')::date) a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    $where_supplier_group
                    GROUP BY 1
                ) AS x
                GROUP BY 1
            ) y
            ORDER BY 1
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_item(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = "WHERE b.i_supplier_group = '$i_supplier_group'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND i_brand IN ($i_brand)";
        }

        $sql = <<<SQL
            SELECT *, round(v_sj_now / NULLIF(SUM(v_sj_now) OVER (),0) * 100,2) AS net
            FROM (
                SELECT
                    i_product_base,
                    e_product_basename,
                    sum(n_fc_last) AS n_fc_last,
                    sum(n_fc_now) AS n_fc_now,
                    COALESCE ((sum(n_fc_now)/NULLIF(sum(n_fc_last),0)) - 1,0) * 100 AS n_growth_fc,
                    sum(n_spb_last) AS n_spb_last,
                    sum(n_spb_now) AS n_spb_now,
                    COALESCE ((sum(n_spb_now)/NULLIF(sum(n_spb_last),0)) - 1,0) * 100 AS n_growth_spb,
                    sum(n_sj_last) AS n_sj_last,
                    sum(n_sj_now) AS n_sj_now,
                    COALESCE ((sum(n_sj_now)/NULLIF(sum(n_sj_last),0)) - 1,0) * 100 AS n_growth_sj,
                    sum(n_pending_last) AS n_pending_last,
                    sum(n_pending_now) AS n_pending_now,
                    COALESCE ((sum(n_pending_now)/NULLIF(sum(n_pending_last),0)) - 1,0) * 100 AS n_growth_pending,
                    sum(v_fc_last) AS v_fc_last,
                    sum(v_fc_now) AS v_fc_now,
                    COALESCE ((sum(v_fc_now)/NULLIF(sum(v_fc_last),0)) - 1,0) * 100 AS v_growth_fc,
                    sum(v_spb_last) AS v_spb_last,
                    sum(v_spb_now) AS v_spb_now,
                    COALESCE ((sum(v_spb_now)/NULLIF(sum(v_spb_last),0)) - 1,0) * 100 AS v_growth_spb,
                    sum(v_sj_last) AS v_sj_last,
                    sum(v_sj_now) AS v_sj_now,
                    COALESCE ((sum(v_sj_now)/NULLIF(sum(v_sj_last),0)) - 1,0) * 100 AS v_growth_sj,
                    sum(v_pending_last) AS v_pending_last,
                    sum(v_pending_now) AS v_pending_now,
                    COALESCE ((sum(v_pending_now)/NULLIF(sum(v_pending_last),0)) - 1,0) * 100 AS v_growth_pending
                FROM (
                    SELECT c.i_product_base, c.e_product_basename,
                        0 AS n_fc_last, sum(n_fc) AS n_fc_now,
                        0 AS v_fc_last, sum(v_fc) AS v_fc_now,
                        0 AS n_spb_last, sum(n_spb) AS n_spb_now,
                        0 AS v_spb_last, sum(v_spb) AS v_spb_now,
                        0 AS n_sj_last, sum(n_sj) AS n_sj_now,
                        0 AS v_sj_last, sum(v_sj) AS v_sj_now,
                        0 AS n_pending_last, sum(n_spb) - sum(n_sj) AS n_pending_now,
                        0 AS v_pending_last, sum(v_spb) - sum(v_sj) AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company','$date_from','$date_to') a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename
                        FROM tr_product_base
                        WHERE id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1,2
                    UNION ALL
                    SELECT c.i_product_base, c.e_product_basename,
                        sum(n_fc) AS n_fc_last, 0 AS n_fc_now,
                        sum(v_fc) AS v_fc_last, 0 AS v_fc_now,
                        sum(n_spb) AS n_spb_last, 0 AS n_spb_now,
                        sum(v_spb) AS v_spb_last, 0 AS v_spb_now,
                        sum(n_sj) AS n_sj_last, 0 AS n_sj_now,
                        sum(v_sj) AS v_sj_last, 0 AS v_sj_now,
                        sum(n_spb) - sum(n_sj) AS n_pending_last, 0 AS n_pending_now,
                        sum(v_spb) - sum(v_sj) AS v_pending_last, 0 AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company',('$date_from'::date - INTERVAL '1 YEAR')::date,('$date_to'::date - INTERVAL '1 YEAR')::date) a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename
                        FROM tr_product_base
                        WHERE id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1,2
                ) AS x
                GROUP BY 1,2
            ) y
            WHERE (i_product_base ILIKE '%$search%' OR e_product_basename ILIKE '%$search%')
            ORDER BY 1,2
            $paginate
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_itemcustomer(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = "WHERE b.i_supplier_group = '$i_supplier_group'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND i_brand IN ($i_brand)";
        }

        $sql = <<<SQL
            SELECT *, round(v_sj_now / NULLIF(SUM(v_sj_now) OVER (),0) * 100,2) AS net
            FROM (
                SELECT
                    e_customer_name,
                    i_product_base,
                    e_product_basename,
                    sum(n_fc_last) AS n_fc_last,
                    sum(n_fc_now) AS n_fc_now,
                    COALESCE ((sum(n_fc_now)/NULLIF(sum(n_fc_last),0)) - 1,0) * 100 AS n_growth_fc,
                    sum(n_spb_last) AS n_spb_last,
                    sum(n_spb_now) AS n_spb_now,
                    COALESCE ((sum(n_spb_now)/NULLIF(sum(n_spb_last),0)) - 1,0) * 100 AS n_growth_spb,
                    sum(n_sj_last) AS n_sj_last,
                    sum(n_sj_now) AS n_sj_now,
                    COALESCE ((sum(n_sj_now)/NULLIF(sum(n_sj_last),0)) - 1,0) * 100 AS n_growth_sj,
                    sum(n_pending_last) AS n_pending_last,
                    sum(n_pending_now) AS n_pending_now,
                    COALESCE ((sum(n_pending_now)/NULLIF(sum(n_pending_last),0)) - 1,0) * 100 AS n_growth_pending,
                    sum(v_fc_last) AS v_fc_last,
                    sum(v_fc_now) AS v_fc_now,
                    COALESCE ((sum(v_fc_now)/NULLIF(sum(v_fc_last),0)) - 1,0) * 100 AS v_growth_fc,
                    sum(v_spb_last) AS v_spb_last,
                    sum(v_spb_now) AS v_spb_now,
                    COALESCE ((sum(v_spb_now)/NULLIF(sum(v_spb_last),0)) - 1,0) * 100 AS v_growth_spb,
                    sum(v_sj_last) AS v_sj_last,
                    sum(v_sj_now) AS v_sj_now,
                    COALESCE ((sum(v_sj_now)/NULLIF(sum(v_sj_last),0)) - 1,0) * 100 AS v_growth_sj,
                    sum(v_pending_last) AS v_pending_last,
                    sum(v_pending_now) AS v_pending_now,
                    COALESCE ((sum(v_pending_now)/NULLIF(sum(v_pending_last),0)) - 1,0) * 100 AS v_growth_pending
                FROM (
                    SELECT b.e_customer_name, c.i_product_base, c.e_product_basename,
                        0 AS n_fc_last, sum(n_fc) AS n_fc_now,
                        0 AS v_fc_last, sum(v_fc) AS v_fc_now,
                        0 AS n_spb_last, sum(n_spb) AS n_spb_now,
                        0 AS v_spb_last, sum(v_spb) AS v_spb_now,
                        0 AS n_sj_last, sum(n_sj) AS n_sj_now,
                        0 AS v_sj_last, sum(v_sj) AS v_sj_now,
                        0 AS n_pending_last, sum(n_spb) - sum(n_sj) AS n_pending_now,
                        0 AS v_pending_last, sum(v_spb) - sum(v_sj) AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company','$date_from','$date_to') a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename
                        FROM tr_product_base
                        WHERE id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1,2,3
                    UNION ALL
                    SELECT b.e_customer_name, c.i_product_base, c.e_product_basename,
                        sum(n_fc) AS n_fc_last, 0 AS n_fc_now,
                        sum(v_fc) AS v_fc_last, 0 AS v_fc_now,
                        sum(n_spb) AS n_spb_last, 0 AS n_spb_now,
                        sum(v_spb) AS v_spb_last, 0 AS v_spb_now,
                        sum(n_sj) AS n_sj_last, 0 AS n_sj_now,
                        sum(v_sj) AS v_sj_last, 0 AS v_sj_now,
                        sum(n_spb) - sum(n_sj) AS n_pending_last, 0 AS n_pending_now,
                        sum(v_spb) - sum(v_sj) AS v_pending_last, 0 AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company',('$date_from'::date - INTERVAL '1 YEAR')::date,('$date_to'::date - INTERVAL '1 YEAR')::date) a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename
                        FROM tr_product_base
                        WHERE id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1,2,3
                ) AS x
                GROUP BY 1,2,3
            ) y
            WHERE (e_customer_name ILIKE '%$search%' OR i_product_base ILIKE '%$search%' OR e_product_basename ILIKE '%$search%')
            ORDER BY 1,2,3
            $paginate
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_category(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " WHERE b.i_supplier_group = '$i_supplier_group'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $sql = <<<SQL
            SELECT *, round(v_sj_now / NULLIF(SUM(v_sj_now) OVER (),0) * 100,2) AS net
            FROM (
                SELECT
                    e_category_name,
                    i_product_base,
                    e_product_basename,
                    sum(n_fc_last) AS n_fc_last,
                    sum(n_fc_now) AS n_fc_now,
                    COALESCE ((sum(n_fc_now)/NULLIF(sum(n_fc_last),0)) - 1,0) * 100 AS n_growth_fc,
                    sum(n_spb_last) AS n_spb_last,
                    sum(n_spb_now) AS n_spb_now,
                    COALESCE ((sum(n_spb_now)/NULLIF(sum(n_spb_last),0)) - 1,0) * 100 AS n_growth_spb,
                    sum(n_sj_last) AS n_sj_last,
                    sum(n_sj_now) AS n_sj_now,
                    COALESCE ((sum(n_sj_now)/NULLIF(sum(n_sj_last),0)) - 1,0) * 100 AS n_growth_sj,
                    sum(n_pending_last) AS n_pending_last,
                    sum(n_pending_now) AS n_pending_now,
                    COALESCE ((sum(n_pending_now)/NULLIF(sum(n_pending_last),0)) - 1,0) * 100 AS n_growth_pending,
                    sum(v_fc_last) AS v_fc_last,
                    sum(v_fc_now) AS v_fc_now,
                    COALESCE ((sum(v_fc_now)/NULLIF(sum(v_fc_last),0)) - 1,0) * 100 AS v_growth_fc,
                    sum(v_spb_last) AS v_spb_last,
                    sum(v_spb_now) AS v_spb_now,
                    COALESCE ((sum(v_spb_now)/NULLIF(sum(v_spb_last),0)) - 1,0) * 100 AS v_growth_spb,
                    sum(v_sj_last) AS v_sj_last,
                    sum(v_sj_now) AS v_sj_now,
                    COALESCE ((sum(v_sj_now)/NULLIF(sum(v_sj_last),0)) - 1,0) * 100 AS v_growth_sj,
                    sum(v_pending_last) AS v_pending_last,
                    sum(v_pending_now) AS v_pending_now,
                    COALESCE ((sum(v_pending_now)/NULLIF(sum(v_pending_last),0)) - 1,0) * 100 AS v_growth_pending
                FROM (
                    SELECT c.e_category_name, c.i_product_base, c.e_product_basename,
                        0 AS n_fc_last, sum(n_fc) AS n_fc_now,
                        0 AS v_fc_last, sum(v_fc) AS v_fc_now,
                        0 AS n_spb_last, sum(n_spb) AS n_spb_now,
                        0 AS v_spb_last, sum(v_spb) AS v_spb_now,
                        0 AS n_sj_last, sum(n_sj) AS n_sj_now,
                        0 AS v_sj_last, sum(v_sj) AS v_sj_now,
                        0 AS n_pending_last, sum(n_spb) - sum(n_sj) AS n_pending_now,
                        0 AS v_pending_last, sum(v_spb) - sum(v_sj) AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company','$date_from','$date_to') a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename, e_nama_kelompok AS e_category_name
                        FROM tr_product_base a
                        INNER JOIN tr_kelompok_barang c ON (c.i_kode_kelompok = a.i_kode_kelompok AND a.id_company = c.id_company)
                        WHERE a.id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, a.f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1,2,3
                    UNION ALL
                    SELECT c.e_category_name, c.i_product_base, c.e_product_basename,
                        sum(n_fc) AS n_fc_last, 0 AS n_fc_now,
                        sum(v_fc) AS v_fc_last, 0 AS v_fc_now,
                        sum(n_spb) AS n_spb_last, 0 AS n_spb_now,
                        sum(v_spb) AS v_spb_last, 0 AS v_spb_now,
                        sum(n_sj) AS n_sj_last, 0 AS n_sj_now,
                        sum(v_sj) AS v_sj_last, 0 AS v_sj_now,
                        sum(n_spb) - sum(n_sj) AS n_pending_last, 0 AS n_pending_now,
                        sum(v_spb) - sum(v_sj) AS v_pending_last, 0 AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company',('$date_from'::date - INTERVAL '1 YEAR')::date,('$date_to'::date - INTERVAL '1 YEAR')::date) a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename, e_nama_kelompok AS e_category_name
                        FROM tr_product_base a
                        INNER JOIN tr_kelompok_barang c ON (c.i_kode_kelompok = a.i_kode_kelompok AND a.id_company = c.id_company)
                        WHERE a.id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, a.f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1,2,3
                ) AS x
                GROUP BY 1,2,3
            ) y
            WHERE (e_category_name ILIKE '%$search%' OR i_product_base ILIKE '%$search%' OR e_product_basename ILIKE '%$search%')
            ORDER BY 1,2,3
            $paginate
        SQL;
        return $this->db->query($sql);
    }

    public function get_sales_performance_brand(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = "WHERE b.i_supplier_group = '$i_supplier_group'";
        }

        $sql = <<<SQL
            SELECT *, round(v_sj_now / NULLIF(SUM(v_sj_now) OVER (),0) * 100,2) AS net
            FROM (
                SELECT
                    e_brand_name,
                    sum(n_fc_last) AS n_fc_last,
                    sum(n_fc_now) AS n_fc_now,
                    COALESCE ((sum(n_fc_now)/NULLIF(sum(n_fc_last),0)) - 1,0) * 100 AS n_growth_fc,
                    sum(n_spb_last) AS n_spb_last,
                    sum(n_spb_now) AS n_spb_now,
                    COALESCE ((sum(n_spb_now)/NULLIF(sum(n_spb_last),0)) - 1,0) * 100 AS n_growth_spb,
                    sum(n_sj_last) AS n_sj_last,
                    sum(n_sj_now) AS n_sj_now,
                    COALESCE ((sum(n_sj_now)/NULLIF(sum(n_sj_last),0)) - 1,0) * 100 AS n_growth_sj,
                    sum(n_pending_last) AS n_pending_last,
                    sum(n_pending_now) AS n_pending_now,
                    COALESCE ((sum(n_pending_now)/NULLIF(sum(n_pending_last),0)) - 1,0) * 100 AS n_growth_pending,
                    sum(v_fc_last) AS v_fc_last,
                    sum(v_fc_now) AS v_fc_now,
                    COALESCE ((sum(v_fc_now)/NULLIF(sum(v_fc_last),0)) - 1,0) * 100 AS v_growth_fc,
                    sum(v_spb_last) AS v_spb_last,
                    sum(v_spb_now) AS v_spb_now,
                    COALESCE ((sum(v_spb_now)/NULLIF(sum(v_spb_last),0)) - 1,0) * 100 AS v_growth_spb,
                    sum(v_sj_last) AS v_sj_last,
                    sum(v_sj_now) AS v_sj_now,
                    COALESCE ((sum(v_sj_now)/NULLIF(sum(v_sj_last),0)) - 1,0) * 100 AS v_growth_sj,
                    sum(v_pending_last) AS v_pending_last,
                    sum(v_pending_now) AS v_pending_now,
                    COALESCE ((sum(v_pending_now)/NULLIF(sum(v_pending_last),0)) - 1,0) * 100 AS v_growth_pending
                FROM (
                    SELECT c.e_brand_name,
                        0 AS n_fc_last, sum(n_fc) AS n_fc_now,
                        0 AS v_fc_last, sum(v_fc) AS v_fc_now,
                        0 AS n_spb_last, sum(n_spb) AS n_spb_now,
                        0 AS v_spb_last, sum(v_spb) AS v_spb_now,
                        0 AS n_sj_last, sum(n_sj) AS n_sj_now,
                        0 AS v_sj_last, sum(v_sj) AS v_sj_now,
                        0 AS n_pending_last, sum(n_spb) - sum(n_sj) AS n_pending_now,
                        0 AS v_pending_last, sum(v_spb) - sum(v_sj) AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company','$date_from','$date_to') a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename, e_brand_name
                        FROM tr_product_base a
                        INNER JOIN tr_brand b ON (b.i_brand = a.i_brand AND a.id_company = b.id_company)
                        WHERE a.id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, a.f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1
                    UNION ALL
                    SELECT c.e_brand_name,
                        sum(n_fc) AS n_fc_last, 0 AS n_fc_now,
                        sum(v_fc) AS v_fc_last, 0 AS v_fc_now,
                        sum(n_spb) AS n_spb_last, 0 AS n_spb_now,
                        sum(v_spb) AS v_spb_last, 0 AS v_spb_now,
                        sum(n_sj) AS n_sj_last, 0 AS n_sj_now,
                        sum(v_sj) AS v_sj_last, 0 AS v_sj_now,
                        sum(n_spb) - sum(n_sj) AS n_pending_last, 0 AS n_pending_now,
                        sum(v_spb) - sum(v_sj) AS v_pending_last, 0 AS v_pending_now
                    FROM f_sales_report_distributor_item_old('$id_company',('$date_from'::date - INTERVAL '1 YEAR')::date,('$date_to'::date - INTERVAL '1 YEAR')::date) a
                    INNER JOIN tr_customer b ON (b.id = a.id_customer)
                    INNER JOIN (
                        SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename, e_brand_name
                        FROM tr_product_base a
                        INNER JOIN tr_brand b ON (b.i_brand = a.i_brand AND a.id_company = b.id_company)
                        WHERE a.id_company = '$id_company' $where_brand
                        ORDER BY 1 ASC, a.f_status DESC
                    ) c ON (c.i_product_base = a.i_product_base)
                    $where_supplier_group
                    GROUP BY 1
                ) AS x
                GROUP BY 1
            ) y
            WHERE (e_brand_name ILIKE '%$search%')
            ORDER BY 1
            $paginate
        SQL;
        return $this->db->query($sql);
    }

    public function get_customer_list(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND a.id_area = '$i_area' ";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_and .= " AND br.i_brand IN ($i_brand)";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND a.i_supplier_group = '$i_supplier_group'";
        }

        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $sql = <<<SQL
            SELECT DISTINCT aa.e_area, a.i_customer, a.e_customer_name, a.e_customer_address, '' AS e_kecamatan, b.e_city_name, a.e_customer_phone, a.n_customer_toplength,
                a.v_plafon, a.v_customer_discount, a.v_customer_discount2, a.v_customer_discount3, coalesce(x.ks,'') AS ks, a.e_customer_contact, a.d_join,
                CASE WHEN a.f_status = TRUE THEN 'Aktif' ELSE 'Tidak' END AS status, c.e_harga, CASE WHEN a.f_pkp = TRUE THEN 'PKP' ELSE 'NON PKP' END AS status_pkp,
                a.e_customer_npwp, a.i_customer_npwp_address, a.i_customer_npwp, a.e_nik_name, a.e_nik_alamat, a.i_nik, '' AS ttl_pemilik, d.e_type_industry_name AS jenis_pelanggan,
                '' AS status_pelanggan, l.e_level_name, '' AS status_toko, '-' AS pola_pembayaran, a.e_shipping_address
            FROM tr_customer a
            INNER JOIN tr_area aa ON (aa.id = a.id_area)
            LEFT JOIN tr_city b ON (b.id = a.id_city)
            INNER JOIN tr_harga_kode c ON (c.id = a.id_harga_kode)
            INNER JOIN tr_type_industry d ON (d.i_type_industry = a.i_type_industry AND a.id_company = d.id_company)
            LEFT JOIN tr_level_perusahaan l ON (l.i_level = a.i_level AND a.id_company = l.id_company)
            left join (
                /* SELECT latest.id_customer, string_agg(DISTINCT b.i_sales, ',' ORDER BY b.i_sales) AS ks
                FROM (
                    SELECT DISTINCT ON (a.id_customer) a.id_customer, a.e_periode
                    FROM tr_customer_salesman a
                    WHERE a.id_company = $id_company
                    ORDER BY a.id_customer, a.e_periode ASC
                ) latest
                JOIN tr_customer_salesman a ON a.id_customer = latest.id_customer AND a.e_periode = latest.e_periode
                JOIN tr_salesman b ON a.id_salesman = b.id
                GROUP BY 1 */
                SELECT a.id_customer, string_agg(DISTINCT b.i_sales, ',' ORDER BY b.i_sales) AS ks
                FROM (
                    SELECT DISTINCT ON (a.id_customer) a.id_customer, a.id_salesman, a.d_document
                    FROM tm_spb a
                    WHERE a.id_company = $id_company AND i_status = '6'
                    ORDER BY a.id_customer, a.d_document ASC
                ) a
                JOIN tr_salesman b ON a.id_salesman = b.id
                GROUP BY 1
            ) as x on (a.id = x.id_customer)
            LEFT JOIN tr_brand br on (br.id = any(a.id_brand))
            WHERE a.id_company = '$id_company' /* AND a.f_status = TRUE */ AND (a.i_customer ILIKE '%$search%' OR a.e_customer_name ILIKE '%$search%') $where_and and f_hidden = 'f'
            ORDER BY 2
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_supplier_group($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_supplier_group, e_supplier_group_name FROM tr_supplier_group WHERE f_status_cari = 't' AND id_company = $id_company";
        return $this->db->query($sql);
    }

    public function get_list_customer($cari, $id_company = null, $i_supplier_group = null, $i_area = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $where_supplier = '';
        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier = " AND a.i_supplier_group = '$i_supplier_group'";
        }

        $where_area = '';
        if ($i_area != null && $i_area != '0') {
            $where_area = " AND b.i_area = '$i_area'";
        }

        $sql = "SELECT a.id, a.i_customer, a.e_customer_name FROM tr_customer a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                WHERE a.f_status = 't' AND (a.i_customer ILIKE '%$cari%' OR a.e_customer_name ILIKE '%$cari%') AND a.id_company = $id_company $where_supplier $where_area";
        return $this->db->query($sql);
    }

    public function get_list_brand($cari, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = <<<SQL
            SELECT i_brand, e_brand_name
            FROM tr_brand
            WHERE id_company = $id_company AND f_status = TRUE
            ORDER BY 2
            SQL;
        return $this->db->query($sql);
    }

    public function get_e_supplier_group_name($id_company, $i_supplier_group)
    {
        $sql = "SELECT * FROM tr_supplier_group WHERE id_company = $id_company AND i_supplier_group = '$i_supplier_group'";
        $query = $this->db->query($sql);
        return $query->row()->e_supplier_group_name ?? '';
    }

    public function get_e_customer_name($id_company, $i_customer)
    {
        $sql = "SELECT * FROM tr_customer WHERE id_company = $id_company AND id = '$i_customer'";
        $query = $this->db->query($sql);
        return $query->row()->e_customer_name ?? '';
    }

    public function getSpbPerbulan($id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group)
    {
        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND a.i_area = '$i_area'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $where_supplier = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier = " AND c.i_supplier_group = '$i_supplier_group'";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "WITH periode AS (
                SELECT TO_CHAR(d, 'YYYYMM') AS periode
                FROM GENERATE_SERIES('$date_from'::DATE, '$date_to'::DATE, '1 month') d
            ), cte AS (
                SELECT CONCAT(b.i_area, ' - ', b.e_area) AS e_area, c.i_customer, d.e_city_name,
                e.e_type_industry_name, c.e_customer_name, c.e_customer_address,
                TO_CHAR(a.d_document, 'YYYYMM') AS periode, SUM(v_netto) AS v_netto
                FROM tm_spb a
                INNER JOIN tr_area b ON a.id_area = b.id
                INNER JOIN tr_customer c ON (a.id_customer = c.id AND a.id_company = c.id_company)
                INNER JOIN tr_city d ON c.id_city = d.id
                INNER JOIN tr_type_industry e ON (c.i_type_industry = e.i_type_industry AND c.id_company = e.id_company)
                WHERE (a.d_document >= '$date_from' AND a.d_document <= '$date_to')
                AND a.id_company = $id_company
                AND a.i_status IN ('$i_status')
                $where_area
                $where_supplier
                GROUP BY 1,2,3,4,5,6,7
            ),
            filled_data AS (
                SELECT  b.e_area, b.i_customer, b.e_city_name, b.e_type_industry_name,
                b.e_customer_name, b.e_customer_address, a.periode, COALESCE(c.v_netto, 0) AS v_netto
                FROM periode a
                CROSS JOIN (
                    SELECT DISTINCT e_area, i_customer, e_city_name,
                    e_type_industry_name, e_customer_name, e_customer_address
                    FROM cte
                ) b
                LEFT JOIN cte c ON (
                    b.e_area = c.e_area
                    AND b.i_customer = c.i_customer
                    AND b.e_city_name = c.e_city_name
                    AND b.e_type_industry_name = c.e_type_industry_name
                    AND b.e_customer_name = c.e_customer_name
                    AND a.periode = c.periode
                )
            ) SELECT initcap(e_area) AS e_area, i_customer, initcap(e_city_name) AS e_city_name,
            initcap(e_type_industry_name) AS e_type_industry_name, e_customer_name,
            initcap(e_customer_address) AS e_customer_address,
            JSONB_AGG(v_netto ORDER BY periode) AS v_netto, SUM(v_netto) AS total_v_spb
            FROM filled_data
            GROUP BY 1,2,3,4,5,6
            ORDER BY 1,3";

        return $this->db->query($sql);
    }

    public function getNotaPerbulan($id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group)
    {
        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND b.i_area = '$i_area'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $where_supplier = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier = " AND c.i_supplier_group = '$i_supplier_group'";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "WITH periode AS (
                SELECT TO_CHAR(d, 'YYYYMM') AS periode
                FROM GENERATE_SERIES('$date_from'::DATE, '$date_to'::DATE, '1 month') d
            ), cte AS (
                SELECT CONCAT(b.i_area, ' - ', b.e_area) AS e_area, c.i_customer, d.e_city_name,
                e.e_type_industry_name, c.e_customer_name, c.e_customer_address,
                TO_CHAR(a.d_document, 'YYYYMM') AS periode, SUM(v_bersih) AS v_netto
                FROM tm_nota_penjualan a
                INNER JOIN tr_area b ON a.id_area = b.id
                INNER JOIN tr_customer c ON (a.id_customer = c.id AND a.id_company = c.id_company)
                INNER JOIN tr_city d ON c.id_city = d.id
                INNER JOIN tr_type_industry e ON (c.i_type_industry = e.i_type_industry AND c.id_company = e.id_company)
                WHERE (a.d_document >= '$date_from' AND a.d_document <= '$date_to')
                AND a.id_company = $id_company
                AND a.i_status IN ('$i_status') $where_area $where_supplier
                GROUP BY 1,2,3,4,5,6,7
            ),
            filled_data AS (
                SELECT b.e_area, b.i_customer, b.e_city_name, b.e_type_industry_name,
                b.e_customer_name, b.e_customer_address, a.periode, COALESCE(c.v_netto, 0) AS v_netto
                FROM periode a
                CROSS JOIN (
                    SELECT DISTINCT e_area, i_customer, e_city_name,
                    e_type_industry_name, e_customer_name, e_customer_address
                    FROM cte
                ) b
                LEFT JOIN cte c ON (
                    b.e_area = c.e_area
                    AND b.i_customer = c.i_customer
                    AND b.e_city_name = c.e_city_name
                    AND b.e_type_industry_name = c.e_type_industry_name
                    AND b.e_customer_name = c.e_customer_name
                    AND a.periode = c.periode
                )
            ) SELECT initcap(e_area) AS e_area, i_customer, initcap(e_city_name) AS e_city_name,
            initcap(e_type_industry_name) AS e_type_industry_name, e_customer_name,
            initcap(e_customer_address) AS e_customer_address,
            JSONB_AGG(v_netto ORDER BY periode) AS v_netto, SUM(v_netto) AS total_v_spb
            FROM filled_data
            GROUP BY 1,2,3,4,5,6";

        return $this->db->query($sql);
    }

    public function getNotaPerbulan_pareto($id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group)
    {
        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND b.i_area = '$i_area'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $where_supplier = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier = " AND c.i_supplier_group = '$i_supplier_group'";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "WITH periode AS (
                SELECT TO_CHAR(d, 'YYYYMM') AS periode
                FROM GENERATE_SERIES('$date_from'::DATE, '$date_to'::DATE, '1 month') d
            ), cte AS (
                SELECT CONCAT(b.i_area, ' - ', b.e_area) AS e_area, c.i_customer, d.e_city_name,
                e.e_type_industry_name, c.e_customer_name, c.e_customer_address,
                TO_CHAR(a.d_document, 'YYYYMM') AS periode, SUM(v_bersih) AS v_netto
                FROM tm_nota_penjualan a
                INNER JOIN tr_area b ON a.id_area = b.id
                INNER JOIN tr_customer c ON (a.id_customer = c.id AND a.id_company = c.id_company)
                INNER JOIN tr_city d ON c.id_city = d.id
                INNER JOIN tr_type_industry e ON (c.i_type_industry = e.i_type_industry AND c.id_company = e.id_company)
                WHERE (a.d_document >= '$date_from' AND a.d_document <= '$date_to')
                AND a.id_company = $id_company and c.f_pareto='t'
                AND a.i_status IN ('$i_status')
                $where_area
                $where_supplier
                GROUP BY 1,2,3,4,5,6,7
            ),
            filled_data AS (
                SELECT  b.e_area, b.i_customer, b.e_city_name, b.e_type_industry_name,
                b.e_customer_name, b.e_customer_address, a.periode, COALESCE(c.v_netto, 0) AS v_netto
                FROM periode a
                CROSS JOIN (
                    SELECT DISTINCT e_area, i_customer, e_city_name,
                    e_type_industry_name, e_customer_name, e_customer_address
                    FROM cte
                ) b
                LEFT JOIN cte c ON (
                    b.e_area = c.e_area
                    AND b.i_customer = c.i_customer
                    AND b.e_city_name = c.e_city_name
                    AND b.e_type_industry_name = c.e_type_industry_name
                    AND b.e_customer_name = c.e_customer_name
                    AND a.periode = c.periode
                )
            ) SELECT initcap(e_area) AS e_area, i_customer, initcap(e_city_name) AS e_city_name,
            initcap(e_type_industry_name) AS e_type_industry_name, e_customer_name,
            initcap(e_customer_address) AS e_customer_address,
            JSONB_AGG(v_netto ORDER BY periode) AS v_netto, SUM(v_netto) AS total_v_spb
            FROM filled_data
            GROUP BY 1,2,3,4,5,6";

        return $this->db->query($sql);
    }

    public function getDataCustomerCard($id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group)
    {
        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND c.i_area = '$i_area'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $where_supplier = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier = " AND b.i_supplier_group = '$i_supplier_group'";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "
            WITH periode AS (
                SELECT TO_CHAR(d, 'YYYYMM') AS periode
                FROM GENERATE_SERIES('$date_from'::DATE, '$date_to'::DATE, '1 month') d
            ), cte AS (
                SELECT
                    c.e_area, b.i_customer, b.e_customer_name, coalesce(d.e_city_name,'UNKNOWN') as e_city_name,
                    coalesce(f.e_type_industry_name,'UNKNOWN') as e_type_industry_name, b.e_customer_address,
                    g.i_product_base, '-' AS supplier,
                    TO_CHAR(a.d_document, 'YYYYMM') AS periode,
                    string_agg(concat(h.i_sales, ' - ', h.e_sales),',') as sales,
                    SUM(g.n_quantity) AS n_quantity,
                    SUM(g.v_netto) AS v_price
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer b ON a.id_customer = b.id
                INNER JOIN tr_area c ON b.id_area = c.id
                left JOIN tr_city d ON b.id_city = d.id
                left JOIN tr_type_industry f ON (b.i_type_industry = f.i_type_industry AND b.id_company = f.id_company)
                LEFT JOIN (
                    WITH cte AS (
                        SELECT id_document, id_document_sj, i_product_base,e_product_basename,i_satuan_code,v_price,n_quantity,v_gross AS v_total,v_discount_total AS v_diskon_total,v_dpp,v_ppn,v_netto
                        FROM f_perhitungan_nota_item_report_coretax ($id_company, '$date_from'::date, '$date_to'::date)
                        WHERE d_document >= '2025-02-01'
                        UNION ALL
                        SELECT id_document, id_document_sj, i_product_base,e_product_basename,i_satuan_code,v_price,n_quantity,v_gross AS v_total,v_discount_total AS v_diskon_total,v_dpp,v_ppn,v_netto
                        FROM f_perhitungan_nota_item_report_mod ($id_company, '$date_from'::date, '$date_to'::date)
                        WHERE ((d_document >= '2024-11-01' AND d_document < '2025-02-01') OR id_document IN (78288,78289,78395,78422,6811))
                        UNION ALL
                        SELECT id_document, id_document_sj,i_product_base,e_product_basename,i_satuan_code,v_price, sum(n_quantity) AS n_quantity, sum(v_gross) AS v_total, sum(v_discount_total) AS v_diskon_total, sum(v_dpp) AS v_dpp, sum(v_ppn) AS v_ppn, sum(v_netto) AS v_netto
                        FROM f_perhitungan_nota_item_old_report_mod($id_company, '$date_from'::date, '$date_to'::date)
                        WHERE d_document < '2024-11-01' AND id_document NOT IN (78288,78289,78395,78422,6811)
                        GROUP BY 1,2,3,4,5,6
                    )
                    select a.* from cte a
                    inner join tm_nota_penjualan b on (a.id_document = b.id)
                ) g on a.id = g.id_document
                INNER JOIN tr_salesman h on a.id_salesman = h.id
                WHERE a.id_company = $id_company
                AND (a.d_document >= '$date_from' AND a.d_document <= '$date_to')
                AND a.i_status IN ('$i_status')
                $where_area
                $where_supplier
                GROUP BY 1,2,3,4,5,6,7,8,9
            )
            SELECT
                b.e_area, b.i_customer, b.e_customer_name, b.e_city_name,
                b.e_type_industry_name, b.e_customer_address, b.i_product_base,
                d.e_product_basename, b.supplier, b.sales,
                JSONB_AGG(concat(COALESCE(c.n_quantity, 0), ' | ', COALESCE(c.v_price), 0) ORDER BY a.periode) AS penjualan,
                JSONB_AGG(
                    jsonb_build_object(
                        'periode', a.periode,
                        'qty', COALESCE(c.n_quantity, 0),
                        'price', COALESCE(ROUND(c.v_price), 0)
                    ) ORDER BY a.periode
                ) AS penjualan,
                ROUND(SUM(c.n_quantity)) AS total_qty,
                ROUND(SUM(c.v_price)) AS total_rp
            from periode a
            CROSS JOIN (
                SELECT DISTINCT e_area, i_customer, e_customer_name, e_city_name,
                e_type_industry_name, e_customer_address, i_product_base,
                supplier, sales
                FROM cte
            ) b
            LEFT JOIN cte c ON (b.i_customer = c.i_customer AND b.i_product_base = c.i_product_base AND a.periode = c.periode)
            LEFT JOIN (
                SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename from tr_product_base
                WHERE id_company = $id_company and f_status = true
                ORDER BY i_product_base, e_product_basename asc
            ) d ON d.i_product_base = b.i_product_base
            GROUP BY 1,2,3,4,5,6,7,8,9,10
        ";

        return $this->db->query($sql);
    }

    public function getSpbPerSalesman($id_company, $date_from, $date_to, $i_area, $i_brand, $i_status, $i_supplier_group)
    {
        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND b.i_area = '$i_area'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND a.i_brand IN ($i_brand)";
        }

        $where_supplier = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier = " AND b.i_supplier_group = '$i_supplier_group'";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $periode_from = date("Ym", strtotime($date_from));
        $periode_to = date("Ym", strtotime($date_to));

        /*$sql =
            "WITH salesman AS (
                SELECT id_salesman FROM public.tm_user_salesman WHERE username = '$this->username' AND id_company = $id_company
            ), target AS (
                SELECT a.id_salesman, b.id_area, sum(a.v_target) AS v_target FROM tm_target_penjualan_item a
                INNER JOIN tm_target_penjualan b ON a.id_target = b.id
                WHERE b.e_periode BETWEEN '$periode_from' AND '$periode_to'
                GROUP BY 1,2
            ) SELECT
                a.id AS id_salesman,
                CONCAT(d.i_area, ' - ', d.e_area) AS e_area,
                CONCAT(a.i_sales, ' - ', a.e_sales) AS e_sales,
                COALESCE(c.v_target, 0) AS v_target,
                COALESCE(SUM(b.v_bruto), 0) AS v_kotor,
                COALESCE(SUM(b.v_netto), 0) AS v_bersih,
                CASE
                    WHEN COALESCE(c.v_target, 0) > 0
                    THEN ROUND((COALESCE(SUM(b.v_netto), 0) / COALESCE(c.v_target, 0)) * 100, 2)
                    ELSE 0
                END AS bersih_v_target
            FROM tr_salesman a
            LEFT JOIN tm_spb b ON a.id = b.id_salesman
            LEFT JOIN target c ON a.id = c.id_salesman AND c.id_area = b.id_area
            INNER JOIN tr_area d ON c.id_area = d.id
            INNER JOIN salesman e ON a.id = e.id_salesman
            WHERE b.id_company = $id_company
            AND b.d_document BETWEEN '$date_from' AND '$date_to'
            $where_area
            AND b.i_status IN ('$i_status')
            GROUP BY 1,2,3,4
            ORDER BY 1 DESC";*/

        $sql = "WITH salesman AS (
                SELECT id_salesman FROM public.tm_user_salesman WHERE username = '$this->username' AND id_company = $id_company
            ), target AS (
                SELECT a.id_salesman, b.id_area, sum(a.v_target) AS v_target FROM tm_target_penjualan_item a
                INNER JOIN tm_target_penjualan b ON a.id_target = b.id
                WHERE b.e_periode BETWEEN '$periode_from' AND '$periode_to' and b.id_company = $id_company
                GROUP BY 1,2
                UNION ALL
                SELECT s.id_salesman, b.id_area, sum(a.v_target) AS v_target
                FROM tm_target_customer a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                INNER JOIN tr_customer_salesman s ON (s.id_customer = a.id_customer AND a.e_periode = s.e_periode)
                WHERE a.e_periode BETWEEN '$periode_from' AND '$periode_to' and b.id_company = $id_company
                GROUP BY 1,2
            ) SELECT
                a.id_salesman,
                CONCAT(b.i_area, ' - ', b.e_area) AS e_area,
                CONCAT(d.i_sales, ' - ', d.e_sales) AS e_sales,
                COALESCE(a.v_target, 0) AS v_target,
                COALESCE(SUM(c.v_bruto), 0) AS v_kotor,
                COALESCE(SUM(c.v_netto), 0) AS v_bersih,
                CASE
                    WHEN COALESCE(a.v_target, 0) > 0
                    THEN ROUND((COALESCE(SUM(c.v_netto), 0) / COALESCE(a.v_target, 0)) * 100, 2)
                    ELSE 0
                END AS bersih_v_target
            FROM target a
            inner join tr_area b on a.id_area = b.id
            left join tm_spb c on a.id_salesman = c.id_salesman and a.id_area = c.id_area AND c.d_document BETWEEN '$date_from' AND '$date_to'
            left join tr_salesman d on a.id_salesman = d.id
            inner join salesman e on a.id_salesman = e.id_salesman
            GROUP BY 1,2,3,4
            ORDER BY 3 ASC
        ";

        return $this->db->query($sql);
    }

    public function getReturPenjualan($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null, $asGrandTotal = false)
    {
        $paginate = '';
        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND e.i_area = '$i_area'";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND p.i_brand IN ($i_brand)";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $sql =
            "SELECT a.i_document, a.d_document, e.i_area, e.e_area, r.i_customer, r.e_customer_name, s.i_sales, s.e_sales,
            b.e_alasan_name, a.e_remark, round(a.v_bersih,2) AS v_retur, d.i_document AS i_nota, d.d_document AS d_nota, p.i_product_base,
            concat(p.e_product_basename, ' WARNA/MOTIF ', cl.e_color_name, ' UKURAN ',z.e_size_name) AS e_product_basename, c.n_quantity, c.n_quantity1 AS n_quantity_terima, round(c.v_price,2) as v_price, round(c.v_total,2) v_total, round(c.v_diskon_total,2) v_diskon_total, round(c.v_dpp,2) as v_dpp, round(c.v_ppn,2) as v_ppn, round(c.v_netto,2) v_netto
            FROM tm_retur_penjualan a
            INNER JOIN tr_alasan_retur b ON (b.id = a.id_alasan_retur)
            INNER JOIN tm_retur_penjualan_item c ON (c.id_document = a.id)
            INNER JOIN tm_nota_penjualan d ON (d.id = c.id_referensi)
            INNER JOIN tr_area e ON (e.id = d.id_area)
            INNER JOIN tr_salesman s ON (s.id = d.id_salesman)
            INNER JOIN tr_customer r ON (r.id = d.id_customer)
            INNER JOIN tr_product_base p ON (p.id = c.id_product)
            INNER JOIN tr_color cl ON (cl.i_color = p.i_color AND p.id_company = cl.id_company)
            LEFT JOIN tr_size z ON (z.id = p.id_size)
            WHERE a.id_company = $id_company AND a.i_status IN ('$i_status') AND a.d_document BETWEEN '$date_from' AND '$date_to' AND (a.i_document ILIKE '%$search%' OR r.e_customer_name ILIKE '%$search%' OR p.i_product_base ILIKE '%$search%')  $where_area $where_brand
            ORDER BY 2,1
            $paginate";

        return $this->db->query($sql);
    }

    public function get_pencapaian_omset(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND id_area = '$i_area' ";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND s.i_supplier_group = '$i_supplier_group'";
        }

        $sql = <<<SQL
            SELECT id_area, e_area, e_sales, sum(v_target) AS v_target,
                sum(v_spb_gross) AS v_spb_gross, COALESCE (round(sum(v_spb_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_gross, sum(v_spb_netto) AS v_spb_netto, COALESCE (round(sum(v_spb_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_netto,
                sum(v_nota_gross) AS v_nota_gross, COALESCE (round(sum(v_nota_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_gross, sum(v_nota_netto) AS v_nota_netto, COALESCE (round(sum(v_nota_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_netto,
                sum(v_retur_gross) AS v_retur_gross, COALESCE (round(sum(v_retur_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_retur_gross, sum(v_retur_netto) AS v_retur_netto, COALESCE (round(sum(v_retur_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_retur_netto
            FROM (
                /*TARGET*/
                SELECT c.id AS id_area, '['||c.i_area||'] '||c.e_area e_area, d.e_sales, sum(b.v_target) AS v_target, 0 AS v_spb_gross, 0 AS v_spb_netto, 0 AS v_nota_gross, 0 AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_target_penjualan a
                INNER JOIN tm_target_penjualan_item b ON (b.id_target = a.id)
                INNER JOIN tr_area c ON (c.id = a.id_area)
                INNER JOIN tr_salesman d ON (d.id = b.id_salesman)
                WHERE a.id_company = $id_company AND a.e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm')
                AND c.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                AND d.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username')
                GROUP BY 1,2,3
                UNION ALL
                SELECT c.id AS id_area, '['||c.i_area||'] '||c.e_area e_area, d.e_sales, sum(a.v_target) AS v_target, 0 AS v_spb_gross, 0 AS v_spb_netto, 0 AS v_nota_gross, 0 AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_target_customer a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                INNER JOIN tr_area c ON (c.id = b.id_area)
                INNER JOIN tr_customer_salesman s ON (s.id_customer = a.id_customer AND a.e_periode = s.e_periode)
                INNER JOIN tr_salesman d ON (d.id = s.id_salesman)
                WHERE a.id_company = $id_company AND a.e_periode BETWEEN to_char('$date_from'::date, 'yyyymm') AND to_char('$date_to'::date, 'yyyymm')
                AND c.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                AND d.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username')
                GROUP BY 1,2,3
                /*TARGET*/
                UNION ALL
                /*SPB*/
                SELECT b.id AS id_area, '['||b.i_area||'] '||b.e_area e_area, c.e_sales, 0 AS v_target, sum(a.v_bruto) AS v_spb_gross, sum(a.v_netto) AS v_spb_netto, 0 AS v_nota_gross, 0 AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_spb a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tr_salesman c ON (c.id = a.id_salesman)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status::int IN ($i_status)
                AND b.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                AND c.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username') $where_supplier_group
                GROUP BY 1,2,3
                /*SPB*/
                UNION ALL
                /*NOTA*/
                SELECT a.id_area, '['||b.i_area||'] '||b.e_area e_area, c.e_sales, 0 AS v_target, 0 AS v_spb_gross, 0 AS v_spb_netto, sum(a.v_kotor) AS v_nota_gross, sum(a.v_bersih) AS v_nota_netto, 0 AS v_retur_gross, 0 AS v_retur_netto
                FROM tm_nota_penjualan a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tr_salesman c ON (c.id = a.id_salesman)
                INNER JOIN tr_customer s ON s.id = a.id_customer
                WHERE a.id_company = $id_company AND a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status::int IN ($i_status)
                AND a.id_area IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                AND a.id_salesman IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username') $where_supplier_group
                GROUP BY 1,2,3
                /*NOTA*/
            ) AS foo
            WHERE (
                e_area ILIKE '%$search%' OR
                e_sales ILIKE '%$search%'
            ) $where_and
            GROUP BY 1,2,3
            ORDER BY 2,3
            $paginate
        SQL;

        if ($asGrandTotal) {
            $sql = <<<SQL
                WITH CTE AS (
                    $sql
                )
                SELECT sum(v_target) AS v_target,
                    sum(v_spb_gross) AS v_spb_gross, COALESCE (round(sum(v_spb_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_gross, sum(v_spb_netto) AS v_spb_netto, COALESCE (round(sum(v_spb_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_spb_netto,
                    sum(v_nota_gross) AS v_nota_gross, COALESCE (round(sum(v_nota_gross) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_gross, sum(v_nota_netto) AS v_nota_netto, COALESCE (round(sum(v_nota_netto) / NULLIF (sum(v_target),0)*100,2),0) AS n_nota_netto
                FROM CTE
            SQL;
        }

        return $this->db->query($sql);
    }

    public function get_jumlah_sj_nota(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND j.id_area = '$i_area' ";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND p.i_brand IN ($i_brand)";
        }

        $where_supplier_group = '';
        if ($i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND g.i_supplier_group = '$i_supplier_group'";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                x.e_area_name ILIKE '%$search%' OR
                x.i_document ILIKE '%$search%'
            ) ";
        }

        $sql = <<<SQL
                    SELECT DISTINCT
                        x.*,
                        'date_to_nota' AS dto
                    FROM
                        (
                        SELECT
                            b.i_area || ' - ' || initcap(b.e_area) e_area_name,
                            g.i_customer,
                            g.e_customer_name,
                            aa.i_document_sj,
                            aa.d_document_sj,
                            aa.v_kotor_sj,
                            coalesce(a.i_document_new,a.i_document) AS i_document,
                            a.d_document,
                            coalesce(a.v_kotor,0) AS v_kotor,
                            coalesce(a.v_diskon,0) AS v_diskon,
                            coalesce(a.v_dpp,0) AS v_dpp,
                            coalesce(a.v_dpp_new,0) AS v_dpp_new,
                            coalesce(a.v_ppn,0) AS v_ppn,
                            coalesce(a.v_bersih,0) AS v_bersih
                        FROM
                        (
                            SELECT DISTINCT a.id_document, max(c.d_document) AS d_document_sj
                                , string_agg(DISTINCT coalesce(c.i_document_new,c.i_document),', ') AS i_document_sj
                                , string_agg(DISTINCT d.i_document,', ') AS i_document_spb
                                , max(c.v_kotor) v_kotor_sj
                            FROM tm_sj_item b
                            INNER JOIN tm_sj c ON (c.id = b.id_document)
                            INNER JOIN tm_spb d ON (d.id = c.id_document_reff)
                            LEFT JOIN  tm_nota_penjualan_item a ON (b.id = a.id_document_reff)
                            INNER JOIN tm_nota_penjualan aa ON (aa.id = a.id_document)
                            inner join tr_product_base p ON (p.id = b.id_product)
                            WHERE d.i_status = '6' AND c.i_status = '6' AND c.id_company = '$this->id_company'
                                AND c.d_document BETWEEN '$date_from' AND '$date_to'
                                $where_and $where_brand $where_supplier_group
                            GROUP BY 1
                        ) aa
                        LEFT JOIN tm_nota_penjualan a ON (aa.id_document = a.id)
                        INNER JOIN tr_area b ON	(b.id = a.id_area)
                        INNER JOIN tr_salesman f ON	(f.id = a.id_salesman)
                        INNER JOIN tr_customer g ON	(g.id = a.id_customer)
                        INNER JOIN public.tm_user_area u ON	(u.id_area = b.id AND u.username = '$username')
                    ) AS x $where_like ORDER BY 1, 2, 3 ASC $paginate
        SQL;

        if ($asGrandTotal) {
            $sql = <<<SQL
                WITH CTE AS ($sql)
                SELECT SUM(v_kotor_sj) v_kotor_sj, SUM(v_kotor) v_kotor, SUM(v_diskon) v_diskon, SUM(v_dpp) v_dpp, sum(v_dpp_new) v_dpp_new, SUM(v_ppn) v_ppn, SUM(v_bersih) v_bersih
                FROM CTE
            SQL;
        }

        return $this->db->query($sql);
    }

    public function get_data_customer_spb($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND b.i_area = '$i_area' ";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND p.i_brand IN ($i_brand)";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                a.i_document ILIKE '%$search%' OR
                c.e_customer_name ILIKE '%$search%' OR
                d.i_sales ILIKE '%$search%' OR
                d.e_sales ILIKE '%$search%' OR
                b.i_area ILIKE '%$search%' OR
                b.e_area ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "
            select
                a.id,
                a.i_document,
                a.d_document,
                c.i_customer || ' - ' || c.e_customer_name as e_customer_name,
                b.i_area || ' - ' || b.e_area as e_area,
                d.e_sales,
                f.e_harga,
                case when a.f_spb_stockdaerah is true then 'CABANG' else 'PUSAT' end as pemenuhan,
                e.e_bagian_name,
                CASE
                    WHEN a.i_status = '1' THEN 'Menunggu Dokumen SPB Dikirim ke Atasan'
                    WHEN a.i_status = '2' AND h.d_approve_sales ISNULL THEN 'Menunggu Dokumen SPB Disetujui Admin Sales'
                    WHEN a.i_status = '2' AND d_approve_ar ISNULL THEN 'Menunggu Dokumen SPB Disetujui AR'
                    WHEN a.i_status = '9' THEN 'Dokumen SPB Dibatalkan'
                    WHEN a.i_status = '4' THEN 'Dokumen SPB Direject'
                    WHEN a.i_status = '5' THEN 'Dokumen SPB Dihapus'
                    WHEN a.i_status = '6' AND g.i_status IS NULL THEN 'Menunggu Dokumen SPB dibuat SJ'
                    WHEN a.i_status = '6' AND g.i_status = '1' THEN 'Menunggu Dokumen SJ Dikirim ke Atasan'
                    WHEN a.i_status = '6' AND g.i_status = '2' THEN 'Menunggu Dokumen SJ Disetujui SPV Gudang'
                    WHEN a.i_status = '6' AND g.i_status = '6' AND g.d_receive IS NULL THEN 'Menunggu Dokumen SJ diterima Toko'
                    WHEN a.i_status = '6' AND g.i_status = '6' AND g.d_receive NOTNULL AND j.i_status IS NULL THEN 'Menunggu Dokumen SPB dibuat Nota'
                    WHEN a.i_status = '6' AND g.i_status = '6' AND g.d_receive NOTNULL AND j.i_status = '1' THEN 'Menunggu Dokumen Nota Dikirim ke SPV Keuangan'
                    WHEN a.i_status = '6' AND g.i_status = '6' AND g.d_receive NOTNULL AND j.i_status = '2' THEN 'Menunggu Dokumen Nota disetujui SPV Keuangan'
                    WHEN a.i_status = '6' AND g.i_status = '6' AND g.d_receive NOTNULL AND j.i_status = '6' THEN 'Dokumen SPB Sudah Dinotakan'
                END AS status,
                coalesce(a.v_netto::money, '0') as v_netto,
                a.i_referensi as reff,
                case when a.id_spb_turunan notnull then (select i_document from tm_spb r where r.id = a.id_spb_turunan) else '' end as reff_turunan
            from tm_spb a
            inner join tr_area b on a.id_area = b.id
            inner join tr_customer c on a.id_customer = c.id
            inner join tr_salesman d on a.id_salesman = d.id
            inner join tr_bagian e on a.i_bagian = e.i_bagian and a.id_company = e.id_company
            left join tr_harga_kode f on c.id_harga_kode = f.id and c.id_company =  f.id_company
            LEFT JOIN (
                SELECT DISTINCT a.i_status, a.id AS id_sj, b.id_document_reff, coalesce(a.i_document_new, a.i_document) AS i_sj, a.d_document AS d_sj, a.d_receive
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                inner join tr_product_base p ON (p.id = b.id_product)
                WHERE a.id_company = '$this->id_company' AND a.i_status IN ('1','2','3','6') $where_brand $where_supplier_group
                ORDER BY a.id
            ) g ON (g.id_document_reff = a.id)
            LEFT JOIN (
                SELECT a.i_document, max(a.d_approve) AS d_approve_sales FROM tm_menu_approve a
                INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '5' AND b.id_company = $this->id_company
                GROUP BY 1
                ORDER BY 1
            ) h ON (h.i_document = a.id)
            LEFT JOIN (
                SELECT a.i_document, max(a.d_approve) AS d_approve_ar FROM tm_menu_approve a
                INNER JOIN public.tm_user_deprole b ON (b.username = a.e_approve AND b.i_departement = a.i_departement)
                WHERE i_menu IN ('20718','2110401','21103') AND b.i_departement = '13' AND b.id_company = $this->id_company
                GROUP BY 1
                ORDER BY 1
            ) i ON (i.i_document = a.id)
            LEFT JOIN (
                SELECT id_sj, a.i_status, coalesce(a.i_document_new, a.i_document) AS i_nota, a.d_document AS d_nota, a.v_bersih
                FROM tm_nota_penjualan a
                INNER JOIN (
                    SELECT DISTINCT a.id_document AS id_nota, c.id_document AS id_sj
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_sj_item c ON (c.id = a.id_document_reff)
                    INNER JOIN tr_product_base p ON (p.id = c.id_product)
                    WHERE a.id_company = '$this->id_company' $where_brand $where_supplier_group
                    ORDER BY a.id_document
                ) b ON (b.id_nota = a.id)
                WHERE a.id_company = '$this->id_company' AND a.i_status IN ('1','2','3','6')
                ORDER BY id_sj
            ) j ON (j.id_sj = g.id_sj)
            where a.id_company = $this->id_company
            and a.d_document between '$date_from' and '$date_to'
            and a.i_status in ('$i_status')
            $where_and
            $where_like
            $paginate
        ";

        return $this->db->query($sql);
    }

    public function get_data_customer_card_pareto($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND d.i_area = '$i_area' ";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND e.i_brand IN ($i_brand)";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                c.e_customer_name ILIKE '%$search%' OR
                d.i_area ILIKE '%$search%' OR
                d.e_area ILIKE '%$search%' OR
                e.i_product_base ILIKE '%$search%' OR
                e.e_product_basename ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        /*$sql = "
            SELECT 0 AS no, attribut[1] AS e_area, attribut[2] AS e_customer, attribut[3] AS i_product_base, attribut[4] AS e_product_basename, COALESCE(january, 0) AS january, COALESCE(february, 0) AS february, COALESCE(march, 0) AS march, COALESCE(april, 0) AS april, COALESCE(may, 0) AS may, COALESCE(june, 0) AS june, COALESCE(july, 0) AS july, COALESCE(august, 0) AS august, COALESCE(september, 0) AS september, COALESCE(october, 0) AS october, COALESCE(november, 0) AS november, COALESCE(december, 0) AS december
            FROM (
                SELECT * FROM crosstab(
                $$
                SELECT ARRAY[e_area, e_customer, i_product_base, e_product_basename] AS attribut, bulan, n_quantity
                FROM (
                    SELECT d.i_area ||' ~ '||d.e_area AS e_area, c.i_customer ||' ~ '||c.e_customer_name AS e_customer,
                    e.i_product_base, e.e_product_basename, to_char(d_document, 'mm') AS bulan, sum(b.n_quantity) AS n_quantity
                    FROM tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON a.id = b.id_document
                    INNER JOIN tr_customer c ON a.id_customer = c.id
                    INNER JOIN tr_area d ON c.id_area = d.id
                    INNER JOIN tr_product_base e ON b.id_product = e.id
                    WHERE a.id_company = '$this->id_company'
                    -- AND c.f_pareto = 't'
                    and a.i_status in ('$i_status')
                    and a.d_document between '$date_from' and '$date_to'
                    $where_and
                    $where_like
                    GROUP BY 1,2,3,4,5
                    ORDER BY 5,1,3
                ) AS tabel
                $$,
                $$
                    SELECT to_char(DATE '1001-01-01' + (interval '1' month * generate_series(0,11)), 'mm') AS bulan ORDER BY 1
                $$
                ) AS ct(attribut _text, january NUMERIC, february NUMERIC, march NUMERIC, april NUMERIC, may NUMERIC, june NUMERIC, july NUMERIC, august NUMERIC, september NUMERIC, october NUMERIC, november NUMERIC, december NUMERIC)
            ) AS tabel
            $paginate
        ";*/

        $sql = "
            SELECT 0 AS no, attribut[1] as tahun, attribut[2] AS e_area, attribut[3] AS e_customer, attribut[4] AS i_product_base, attribut[5] AS e_product_basename, COALESCE(sum(january), 0) AS january, COALESCE(sum(february), 0) AS february, COALESCE(sum(march), 0) AS march, COALESCE(sum(april), 0) AS april, COALESCE(sum(may), 0) AS may, COALESCE(sum(june), 0) AS june, COALESCE(sum(july), 0) AS july, COALESCE(sum(august), 0) AS august, COALESCE(sum(september), 0) AS september, COALESCE(sum(october), 0) AS october, COALESCE(sum(november), 0) AS november, COALESCE(sum(december), 0) AS december
            FROM (
                SELECT * FROM crosstab(
                $$
                SELECT ARRAY[tahun, e_area, e_customer, i_product_base, e_product_basename] AS attribut, bulan, n_quantity
                FROM (
                    SELECT to_char(a.d_document, 'YYYY') as tahun, d.i_area ||' ~ '||d.e_area AS e_area, c.i_customer ||' ~ '||c.e_customer_name AS e_customer,
                    e.i_product_base, e.e_product_basename, to_char(d_document, 'mm') AS bulan, sum(b.n_quantity) AS n_quantity
                    FROM tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON a.id = b.id_document
                    INNER JOIN tr_customer c ON a.id_customer = c.id
                    INNER JOIN tr_area d ON c.id_area = d.id
                    INNER JOIN tr_product_base e ON b.id_product = e.id
                    WHERE a.id_company = '$this->id_company'
                    AND c.f_pareto = 't'
                    and a.i_status in ('$i_status')
                    and a.d_document between '$date_from' and '$date_to'
                    $where_and
                    $where_like
                    $where_brand
                    GROUP BY 1,2,3,4,5,6
                    ORDER BY 5,1,3
                ) AS tabel
                $$,
                $$
                    SELECT to_char(DATE '1001-01-01' + (interval '1' month * generate_series(0,11)), 'mm') AS bulan ORDER BY 1
                $$
                ) AS ct(attribut _text, january NUMERIC, february NUMERIC, march NUMERIC, april NUMERIC, may NUMERIC, june NUMERIC, july NUMERIC, august NUMERIC, september NUMERIC, october NUMERIC, november NUMERIC, december NUMERIC)
            ) AS tabel
            group by 2,3,4,5,6
            order by 2 desc
            $paginate
        ";

        return $this->db->query($sql);
    }

    public function get_data_pencapaian_pertoko19($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND e.i_brand IN ($i_brand)";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND a.i_area = '$i_area' ";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                y.e_customer_name ILIKE '%$search%' OR
                y.i_customer ILIKE '%$search%' OR
                y.e_area ILIKE '%$search%' OR
                y.e_city_name ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "
            with raya as (
                select distinct
                    to_char(a.d_document, 'YYYY') as tahun,
                    b.id as id_customer,
                    b.i_customer,
                    b.e_customer_name,
                    c.e_city_name,
                    d.e_area
                from tm_spb a
                inner join tr_customer b on a.id_customer = b.id
                left join tr_city c on b.id_city = c.id
                inner join tr_area d on b.id_area = d.id
                inner join public.tm_user_area e on d.id = e.id_area and e.username = '$this->username'
                where a.id_company = $this->id_company
                and a.i_status in ('$i_status')
                $where_and
                and a.d_document between '$date_from' and '$date_to' /*to_char(a.d_document, 'YYYY') = '2025'*/
            ) select
                y.tahun,
                y.id_customer,
                y.i_customer,
                y.e_customer_name,
                y.e_city_name,
                y.e_area,
                SUM(CASE WHEN x.bulan = '01' THEN x.v_spb ELSE 0 END)::money AS januari,
                SUM(CASE WHEN x.bulan = '02' THEN x.v_spb ELSE 0 END)::money AS februari,
                SUM(CASE WHEN x.bulan = '03' THEN x.v_spb ELSE 0 END)::money AS maret,
                SUM(CASE WHEN x.bulan = '04' THEN x.v_spb ELSE 0 END)::money AS april,
                SUM(CASE WHEN x.bulan = '05' THEN x.v_spb ELSE 0 END)::money AS mei,
                SUM(CASE WHEN x.bulan = '06' THEN x.v_spb ELSE 0 END)::money AS juni,
                SUM(CASE WHEN x.bulan = '07' THEN x.v_spb ELSE 0 END)::money AS juli,
                SUM(CASE WHEN x.bulan = '08' THEN x.v_spb ELSE 0 END)::money AS agustus,
                SUM(CASE WHEN x.bulan = '09' THEN x.v_spb ELSE 0 END)::money AS september,
                SUM(CASE WHEN x.bulan = '10' THEN x.v_spb ELSE 0 END)::money AS oktober,
                SUM(CASE WHEN x.bulan = '11' THEN x.v_spb ELSE 0 END)::money AS november,
                SUM(CASE WHEN x.bulan = '12' THEN x.v_spb ELSE 0 END)::money AS desember,
                SUM(COALESCE(x.v_spb, 0))::money AS total
            from (
                select
                    to_char(a.d_document, 'YYYY') as tahun,
                    a.id_customer,
                    b.e_customer_name,
                    TO_CHAR(a.d_document, 'MM') AS bulan,
                    sum(a.v_netto) as v_spb
                from tm_spb a
                inner join tr_customer b on a.id_customer = b.id
                where a.id_company = $this->id_company
                and a.i_status in ('$i_status')
                $where_and
                and a.d_document between '$date_from' and '$date_to' /*to_char(a.d_document, 'YYYY') = '2025'*/
                group by 1,2,3,4
            ) as x
            RIGHT JOIN raya y ON (x.id_customer = y.id_customer and x.tahun = y.tahun)
            $where_like
            group by 1,2,3,4,5,6
            ORDER BY 1
            $paginate
        ";

        return $this->db->query($sql);
    }

    public function get_data_pencapaian_pertoko_pareto10($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND a.i_area = '$i_area' ";
        }

        $where_brand = '';
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND e.i_brand IN ($i_brand)";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "WHERE (
                a.e_customer_name ILIKE '%$search%' OR
                a.i_customer ILIKE '%$search%' OR
                a.e_area ILIKE '%$search%' OR
                a.e_city_name ILIKE '%$search%'
            )";
        }

        if ($i_status != '6' || $i_status != '1') {
            $i_status = explode(",", $i_status);
            $i_status = join("', '", $i_status);
        }

        $sql = "
            WITH CTE AS (
                SELECT *
                FROM crosstab(
                    $$
                        SELECT ARRAY[tahun, id_customer, i_customer, e_customer_name, e_city_name, e_area] AS attribut, bulan, v_netto
                        FROM (
                            select distinct
                                to_char(a.d_document, 'yyyy') as tahun,
                                a.id_customer::text as id_customer,
                                b.i_customer,
                                b.e_customer_name,
                                c.e_city_name,
                                d.e_area,
                                to_char(a.d_document, 'mm') AS bulan,
                                sum(v_netto) AS v_netto
                            from tm_spb a
                            inner join tr_customer b on a.id_customer = b.id
                            left join tr_city c on b.id_city = c.id
                            inner join tr_area d on a.id_area = d.id
                            inner join public.tm_user_area e on d.id = e.id_area and e.username = '$this->username'
                            where a.id_company = $this->id_company
                            and a.i_status in ('$i_status')
                            and b.f_pareto = 't'
                            $where_and
                            and a.d_document between '$date_from' and '$date_to'
                            group by 1,2,3,4,5,6,7
                        ) AS tabel
                    $$,
                    $$
                        SELECT to_char(DATE '1001-01-01' + (INTERVAL '1' MONTH * generate_series(0, 11)), 'MM') AS bulan
                    $$
                ) AS ct(
                    attribut _text,
                    januari NUMERIC, februari NUMERIC, maret NUMERIC, april NUMERIC, mei NUMERIC, juni NUMERIC, juli NUMERIC, agustus NUMERIC, september NUMERIC, oktober NUMERIC, november NUMERIC, desember NUMERIC
                )
            ), QUERY AS (
                select attribut[1] as tahun, attribut[2] AS id_customer, attribut[3] AS i_customer, attribut[4] AS e_customer_name,
                    attribut[5] AS e_city_name, attribut[6] AS e_area,
                    COALESCE(januari, 0)::money as januari,
                    COALESCE(februari, 0)::money as februari,
                    COALESCE(maret, 0)::money as maret,
                    COALESCE(april, 0)::money as april,
                    COALESCE(mei, 0)::money as mei,
                    COALESCE(juni, 0)::money as juni,
                    COALESCE(juli, 0)::money as juli,
                    COALESCE(agustus, 0)::money as agustus,
                    COALESCE(september, 0)::money as september,
                    COALESCE(oktober, 0)::money as oktober,
                    COALESCE(november, 0)::money as november,
                    COALESCE(desember, 0)::money as desember
                FROM CTE
            ) select tahun, id_customer, i_customer, e_customer_name, e_city_name, e_area,
                januari, februari, maret, april, mei, juni, juli, agustus, september, oktober, november, desember,
                sum (januari + februari + maret + april + mei + juni + juli + agustus + september + oktober + november + desember) AS total
            FROM QUERY a
            $where_like
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18
            $paginate
        ";

        return $this->db->query($sql);
    }




    public function get_customer_npwp(
        $search,
        $offset,
        $limit,
        $date_from,
        $date_to,
        $i_area,
        $i_brand,
        $no_limit = true,
        $id_company,
        $i_status,
        $username,
        $i_supplier_group = null,
        $asGrandTotal = false
    ) {
        $paginate = '';
        $where_and = '';
        if ($i_area != '0') {
            $where_and = " AND a.id_area = '$i_area' ";
        }

        $where_brand = '';
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND e.i_brand IN ($i_brand)";
        }

        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_and .= " AND a.i_supplier_group = '$i_supplier_group'";
        }

        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }
        if ($asGrandTotal) {
            $paginate = '';
        }

        $sql = <<<SQL
            SELECT b.i_area, b.e_area, a.i_customer, a.e_customer_name,
            CASE WHEN a.f_pkp = TRUE THEN 'PKP' ELSE 'Non-PKP' END AS pkp,
            a.i_customer_npwp, a.e_customer_npwp, a.i_customer_npwp_address,
            a.i_nik, a.e_nik_name, a.e_nik_alamat,
            CASE WHEN a.f_status = TRUE THEN 'Aktif' ELSE 'Non-Aktif' END AS status_customer
            FROM tr_customer a
            INNER JOIN tr_area b ON (b.id = a.id_area AND a.id_company = ANY(b.id_company))
            WHERE a.id_company = '$this->id_company' AND (
                a.i_customer ILIKE '%$search%' OR
                a.e_customer_name ILIKE '%$search%' OR
                a.i_customer_npwp ILIKE '%$search%' OR
                a.e_customer_npwp ILIKE '%$search%' OR
                a.i_nik ILIKE '%$search%' OR
                a.e_nik_name ILIKE '%$search%'
            ) $where_and and f_hidden = 'f'
            ORDER BY 1,3
            $paginate;
        SQL;
        return $this->db->query($sql);
    }

    public function get_spbsjnota_perarea($search, $offset, $limit, $date_from, $date_to, $i_area, $i_brand, $no_limit = true, $id_company, $i_status, $username, $i_supplier_group = null)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $where_brand = '';
        $i_brand = decrypt_url($i_brand);
        if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
            $where_brand = " AND pb.i_brand IN ($i_brand)";
        }

        $where_area = '';
        if ($i_area != '0') {
            $where_area = " AND a.i_area = '$i_area' ";
        }

        $where_like = '';
        if (strlen($search) > 0) {
            $where_like = "AND (
                a.e_area ILIKE '%$search%'
            ) ";
        }

        $where_supplier_group = '';
        if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
            $where_supplier_group = " AND c.i_supplier_group = '$i_supplier_group'";
        }

        $sql =
            <<<SQL
            WITH filtered_spb AS (
                SELECT a.id, a.id_area, id_customer, i_status, v_dpp, v_netto
                FROM tm_spb a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                WHERE a.id_company = $this->id_company
                AND i_status IN ('1','2','3','6')
                AND d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
            ), brand_qty AS (
                SELECT
                    si.id_document,
                    rb.e_brand_name,
                    sum(si.n_quantity) AS n_quantity
                FROM tm_spb_item si
                INNER JOIN tr_product_base pb ON pb.id = si.id_product
                INNER JOIN tr_brand rb ON rb.i_brand = pb.i_brand AND rb.id_company = pb.id_company
                WHERE si.id_document IN (SELECT id FROM filtered_spb) $where_brand
                GROUP BY 1,2
            ), spb AS (
                SELECT
                    s.id_area,
                    string_agg(DISTINCT b.e_brand_name, ', ' ORDER BY b.e_brand_name) AS e_brand_name,
                    sum(s.v_dpp)      FILTER (WHERE s.i_status = '6')             AS v_dpp_final,
                    sum(s.v_dpp)      FILTER (WHERE s.i_status IN ('1','2','3'))  AS v_dpp_waiting,
                    sum(s.v_netto)    FILTER (WHERE s.i_status = '6')             AS v_netto_final,
                    sum(s.v_netto)    FILTER (WHERE s.i_status IN ('1','2','3'))  AS v_netto_waiting,
                    sum(b.n_quantity) FILTER (WHERE s.i_status = '6')             AS n_qty_final,
                    sum(b.n_quantity) FILTER (WHERE s.i_status IN ('1','2','3'))  AS n_qty_waiting
                FROM filtered_spb s
                INNER JOIN brand_qty b ON b.id_document = s.id
                INNER JOIN tr_customer c ON c.id = s.id_customer
                GROUP BY s.id_area
            ), target AS (
                SELECT id_area, sum(v_total) AS v_target
                FROM tm_target_penjualan
                WHERE id_company = $this->id_company
                AND e_periode BETWEEN TO_CHAR('$date_from'::date, 'YYYYMM') AND TO_CHAR('$date_to'::date, 'YYYYMM')
                GROUP BY id_area
                UNION ALL
                SELECT c.id_area, sum(a.v_target) AS v_target
                FROM tm_target_customer a
                INNER JOIN tr_customer c ON c.id = a.id_customer
                WHERE a.id_company = $this->id_company $where_supplier_group
                AND a.e_periode BETWEEN TO_CHAR('$date_from'::date, 'YYYYMM') AND TO_CHAR('$date_to'::date, 'YYYYMM')
                GROUP BY c.id_area
            ), sj AS (
                SELECT a.id_area, sum(a.v_bersih) AS v_netto_sj
                FROM tm_sj a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                WHERE a.id_company = $this->id_company
                AND a.i_status = '6' $where_supplier_group
                AND a.d_document BETWEEN '$date_from' AND '$date_to'
                AND EXISTS (
                    SELECT 1 FROM tm_sj_item si
                    INNER JOIN tr_product_base pb ON (pb.id = si.id_product)
                    WHERE si.id_document = a.id
                        AND si.id_company = $this->id_company
                        AND si.e_table_name = 'tr_product_base'
                        $where_brand
                )
                GROUP BY a.id_area
            ), nota AS (
                SELECT a.id_area, sum(a.v_bersih) AS v_netto_nota
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                WHERE a.id_company = $this->id_company
                AND a.i_status = '6' $where_supplier_group
                AND a.d_document BETWEEN '$date_from' AND '$date_to'
                AND EXISTS (
                    SELECT 1 FROM tm_nota_penjualan_item ni
                    INNER JOIN tr_product_base pb ON (pb.id = ni.id_product)
                    WHERE ni.id_document = a.id
                        AND ni.id_company = $this->id_company
                        AND ni.e_table_name = 'tr_product_base' $where_brand
                )
                GROUP BY a.id_area
            ), retur AS (
                SELECT a.id_area, sum(a.v_bersih) AS v_netto_kn
                FROM tm_kn a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                WHERE a.id_company = $this->id_company
                AND a.i_status = '6'
                AND a.f_nota_retur = TRUE
                AND a.d_document BETWEEN '$date_from' AND '$date_to' $where_supplier_group
                AND EXISTS (
                    SELECT 1 FROM tm_kn_item ki
                    INNER JOIN tr_product_base pb ON (pb.id = ki.id_product)
                    WHERE ki.id_document = a.id
                        AND ki.id_company = $this->id_company
                        $where_brand
                )
                GROUP BY a.id_area
            ), cover AS (
                SELECT i_area
                FROM tm_user_area
                WHERE username = '$username'
                AND id_company = $this->id_company
            )
            SELECT
                a.i_area,
                a.e_area,
                b.e_brand_name,
                COALESCE(c.v_target, 0)  AS v_target,
                b.v_netto_waiting,
                b.v_dpp_waiting,
                b.n_qty_waiting,
                COALESCE (round(b.v_netto_waiting / NULLIF(COALESCE(c.v_target, 0),0)*100,2),0) AS v_target_to_spb_waiting,
                b.v_netto_final,
                b.v_dpp_final,
                b.n_qty_final,
                COALESCE (round(b.v_netto_final / NULLIF(COALESCE(c.v_target, 0),0)*100,2),0) AS v_target_to_spb_final,
                d.v_netto_sj,
                COALESCE (round(d.v_netto_sj / NULLIF(COALESCE(c.v_target, 0),0)*100,2),0) AS v_target_to_sj_final,
                e.v_netto_nota,
                COALESCE (round(e.v_netto_nota / NULLIF(COALESCE(c.v_target, 0),0)*100,2),0) AS v_target_to_nota_final,
                f.v_netto_kn,
                COALESCE (round(f.v_netto_kn / NULLIF(COALESCE(c.v_target, 0),0)*100,2),0) AS v_target_to_kn_final,
                COALESCE (round((coalesce(b.v_netto_waiting,0) + coalesce(b.v_netto_final,0)) / NULLIF(COALESCE(e.v_netto_nota, 0),0)*100,2),0) AS v_spb_to_nota_final
            FROM tr_area a
            LEFT JOIN spb    b ON b.id_area = a.id
            LEFT JOIN target c ON c.id_area = a.id
            LEFT JOIN sj     d ON d.id_area = a.id
            LEFT JOIN nota   e ON e.id_area = a.id
            LEFT JOIN retur  f ON f.id_area = a.id
            WHERE $this->id_company = ANY(a.id_company)
            AND a.f_status = TRUE $where_area $where_like
            AND EXISTS (SELECT 1 FROM cover dc WHERE dc.i_area = a.i_area)
            ORDER BY a.i_area $paginate
        SQL;
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
