<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function get_laporan_pembelian_credit($date_from, $date_to, $check = 'tgl_sj', $i_supplier = '0', $i_status = '6')
    {
        if ($check == 'tgl_sj') {
            $and = "AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to' ";
        } else {
            $and = "AND a.d_btb BETWEEN '$date_from' AND '$date_to' ";
        }

        $where = '';
        if ($i_supplier != '0') {
            $where = " AND a.i_supplier = '$i_supplier' ";
        }
        // return $this->db->query("SELECT
        //         *,
        //         total / n_dpp dpp,
        //         ((total / n_dpp) * ppn) ppn
        //     FROM
        //         (
        //         SELECT
        //             a.i_supplier,
        //             upper(a.e_supplier_name) e_supplier_name,
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             b.i_material,
        //             c.e_material_name,
        //             c.i_kode_group_barang,
        //             e.i_coa,
        //             bc.v_price v_price ,
        //             (b.n_quantity + b.n_toleransi) n_quantity,
        //             d.e_satuan_name,
        //             bc.v_price * (b.n_quantity + b.n_toleransi) total,
        //             '0' discount,
        //             SUM(bc.v_price * (b.n_quantity + b.n_toleransi)) OVER ( PARTITION BY a.i_sj_supplier,
        //                 -- d_sj_supplier,
        //                 a.i_supplier
        //             ORDER BY
        //                 i_sj_supplier,
        //                 d_sj_supplier,
        //                 a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) hutang_dagang,
        //             (bc.n_ppn + 100) /10a.id n_dpp,
        //             bc.n_ppn / 100 ppn
        //         FROM
        //             tm_btb a
        //         INNER JOIN tm_btb_item b ON
        //             (b.id_btb = a.id)
        //         INNER JOIN tm_opbb_item bc ON
        //             (bc.id_op = b.id_op AND b.i_material = bc.i_material AND bc.id_company = b.id_company)
        //         INNER JOIN tm_opbb cc ON
        //             (cc.id = bc.id_op AND cc.jenis_pembelian = 'credit')
        //         INNER JOIN tr_material c ON
        //             (c.i_material = b.i_material AND b.id_company = c.id_company)
        //         INNER JOIN tr_satuan d ON
        //             (d.i_satuan_code = c.i_satuan_code AND c.id_company = d.id_company)
        //         LEFT JOIN tr_kelompok_barang e ON
        //             (e.i_kode_kelompok = c.i_kode_kelompok
        //                 AND c.id_company = e.id_company)
        //         LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material)
        //         /* LEFT JOIN public.tr_tax_amount e ON
        //             (a.d_btb BETWEEN e.d_start AND e.d_finish) */
        //         WHERE
        //             a.i_status = '6'
        //             $and
        //         ORDER BY
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             a.i_supplier) x
        // ");

        // return $this->db->query("SELECT
        //         *,
        //         /* total / n_dpp dpp,
        //         ((total / n_dpp) * ppn) ppn */
        //         total dpp,
        //         (total * ppn) ppn
        //     FROM
        //         (
        //         SELECT
        //             a.i_supplier,
        //             upper(a.e_supplier_name) e_supplier_name,
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             i_faktur_supplier,
        //             d_faktur_supplier,
        //             b.i_material,
        //             c.e_material_name,
        //             c.i_kode_group_barang,
        //             e.i_coa,
        //             e.e_nama_kelompok , f.e_type_name,
        //             /*bc.v_price v_price,*/
        //             CASE
        //                 WHEN n.v_price_manual ISNULL THEN bc.v_price
        //                 ELSE n.v_price_manual
        //             END v_price,
        //             CASE
        //                 WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
        //                 WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
        //                 ELSE b.n_quantity
        //             END n_quantity,
        //             (b.n_quantity + b.n_toleransi) n_quantity,
        //             d.e_satuan_name,
        //             (CASE
        //                 WHEN n.v_price_manual ISNULL THEN bc.v_price
        //                 ELSE n.v_price_manual
        //             END) * (CASE
        //                 WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
        //                 WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
        //                 ELSE b.n_quantity
        //             END) total,
        //             '0' discount,
        //             SUM(
        //             (CASE WHEN n.v_price_manual ISNULL THEN bc.v_price ELSE n.v_price_manual END) * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi) WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi) ELSE b.n_quantity END)) OVER ( PARTITION BY a.i_sj_supplier,
        //             -- d_sj_supplier,
        //             a.i_supplier
        //         ORDER BY
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) hutang_dagang,
        //             (bc.n_ppn + 100) / 100 AS n_dpp,
        //             bc.n_ppn / 100 ppn
        //         FROM
        //             tm_btb a
        //         INNER JOIN tm_btb_item b ON
        //             (b.id_btb = a.id)
        //         INNER JOIN tm_opbb_item bc ON
        //             (bc.id_op = b.id_op
        //                 AND b.i_material = bc.i_material
        //                 AND bc.id_company = b.id_company)
        //         INNER JOIN tm_opbb cc ON
        //             (cc.id = bc.id_op
        //                 AND cc.jenis_pembelian = 'credit')
        //         INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
        //         INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
        //         LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
        //         left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
        //         LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material)
        //         LEFT JOIN tm_notabtb mm ON (n.id_nota = mm.id)
        //         /* LEFT JOIN public.tr_tax_amount e ON
        //             (a.d_btb BETWEEN e.d_start AND e.d_finish) */
        //         WHERE
        //             a.i_status = '6' and (mm.i_status is null or mm.i_status in ('1','2','11','12','13'))
        //             AND a.id_company = '$this->id_company'
        //             $where
        //             $and
        //         ORDER BY
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             a.i_supplier) x;
        //         ");

        $type = 'credit';
        $sql = <<<SQL
            SELECT DISTINCT
                a.i_supplier,
                upper(a.e_supplier_name) e_supplier_name,
                i_sj_supplier,
                d_sj_supplier,
                i_faktur_supplier,
                d_faktur_supplier,
                b.i_material,
                c.e_material_name,
                c.i_kode_group_barang,
                e.i_coa,
                e.e_nama_kelompok,
                f.e_type_name,
                CASE
                    WHEN n.v_price_manual ISNULL THEN b.v_price
                    ELSE n.v_price_manual
                END v_price,
                CASE
                    WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                    ELSE b.n_quantity
                END n_quantity,
                d.e_satuan_name,
                COALESCE (
                    CASE
                        WHEN b.e_operator = '/' THEN COALESCE(n.v_price_manual, b.v_price) / NULLIF (b.n_faktor,0)
                        ELSE COALESCE(n.v_price_manual, b.v_price) * NULLIF (b.n_faktor,0)
                    END
                ,0) AS v_price_konversi,
                CASE
                WHEN b.e_operator = '/' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor
                /*WHEN b.e_operator = '*' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor*/
                ELSE (b.n_quantity + b.n_toleransi) / NULLIF (b.n_faktor,0)
                END AS n_quantity_konversi,
                dd.e_satuan_name AS e_satuan_name_konversi,
                (CASE
                    WHEN n.v_price_manual ISNULL THEN b.v_price
                    ELSE n.v_price_manual
                END) * (
                        CASE
                            WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                            WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                            ELSE b.n_quantity
                        END
                ) total,
                /*COALESCE (mm.v_total_diskon, 0) discount,*/
                COALESCE (n.v_total_diskon, 0) discount,
                /*SUM(
                    (((CASE WHEN n.v_price_manual ISNULL THEN b.v_price ELSE n.v_price_manual END)
                    * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                        ELSE b.n_quantity END) )
                    - COALESCE (mm.v_total_diskon, 0))
                    * (COALESCE (t.n_tax, 0) + 100) / 100
                ) OVER (
                    PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                    ) hutang_dagang,*/
                SUM(COALESCE(n.v_total, 0)) OVER (
                    PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                    ) hutang_dagang,
                (COALESCE (t.n_tax, 0) + 100) / 100 AS n_dpp,
                (COALESCE (t.n_tax, 0) / 100) ppn,
                case when cc.f_pkp = 't' then 'PKP' else 'Non PKP' end as status_pkp,
                s.f_pkp,
                COALESCE (
                    (CASE
                        WHEN n.v_price_manual ISNULL THEN b.v_price
                        ELSE n.v_price_manual
                    END) * (
                            CASE
                                WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                ELSE b.n_quantity
                            END
                    ) - COALESCE (mm.v_total_diskon, 0),
                    n.v_dpp
                )
                AS dpp,
                n.v_ppn AS ppn,
                n.v_total
            FROM tm_btb a
            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
            INNER JOIN tm_opbb cc ON (cc.id = b.id_op)
            INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
            INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
            LEFT JOIN tr_satuan dd ON (dd.i_satuan_code = COALESCE(b.i_satuan_code_konversi, b.i_satuan_code) AND b.id_company = dd.id_company)
            LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
            left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
            LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material AND n.n_quantity_btb = b.n_quantity)
            INNER JOIN tm_notabtb mm ON (n.id_nota = mm.id)
            INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
            LEFT JOIN public.tr_tax_amount t ON t.f_active = 't' AND a.d_btb BETWEEN t.d_start AND t.d_finish AND cc.f_pkp = 't'
            WHERE a.i_status = '6'
                AND a.id_company = '$this->id_company'
                AND s.jenis_pembelian = lower(trim('$type'))
                AND mm.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[]) $where $and
            ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier
        SQL;

        return $this->db->query($sql);
    }

    public function get_laporan_pembelian_cash($date_from, $date_to, $check = 'tgl_Sj', $i_supplier = '0', $i_status = '6')
    {
        // if ($check == 'tgl_sj') {
        //     $and = "AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to' ";
        // } else {
        //     $and = "AND a.d_btb BETWEEN '$date_from' AND '$date_to' ";
        // }

        $and = "AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to' ";

        $where = '';
        if ($i_supplier != '0') {
            $where = " AND a.i_supplier = '$i_supplier' ";
        }

        // return $this->db->query("SELECT
        //         *,
        //         /* total / n_dpp dpp,
        //         ((total / n_dpp) * ppn) ppn */
        //         total dpp,
        //         (total * ppn) ppn
        //     FROM
        //         (
        //         SELECT
        //             a.i_supplier,
        //             upper(a.e_supplier_name) e_supplier_name,
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             i_faktur_supplier,
        //             d_faktur_supplier,
        //             b.i_material,
        //             c.e_material_name,
        //             c.i_kode_group_barang,
        //             e.i_coa,
        //             e.e_nama_kelompok , f.e_type_name,
        //             /*bc.v_price v_price,*/
        //             CASE
        //                 WHEN n.v_price_manual ISNULL THEN bc.v_price
        //                 ELSE n.v_price_manual
        //             END v_price,
        //             CASE
        //                 WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
        //                 WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
        //                 ELSE b.n_quantity
        //             END n_quantity,
        //             /*(b.n_quantity + b.n_toleransi) n_quantity,*/
        //             d.e_satuan_name,
        //             (CASE
        //                 WHEN n.v_price_manual ISNULL THEN bc.v_price
        //                 ELSE n.v_price_manual
        //             END) * (CASE
        //                 WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
        //                 WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
        //                 ELSE b.n_quantity
        //             END) total,
        //             '0' discount,
        //             SUM(
        //             (CASE WHEN n.v_price_manual ISNULL THEN bc.v_price ELSE n.v_price_manual END) * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi) WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi) ELSE b.n_quantity END)) OVER ( PARTITION BY a.i_sj_supplier,
        //             -- d_sj_supplier,
        //             a.i_supplier
        //         ORDER BY
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) hutang_dagang,
        //             (bc.n_ppn + 100) / 100 AS n_dpp,
        //             bc.n_ppn / 100 ppn
        //         FROM
        //             tm_btb a
        //         INNER JOIN tm_btb_item b ON
        //             (b.id_btb = a.id)
        //         INNER JOIN tm_opbb_item bc ON
        //             (bc.id_op = b.id_op
        //                 AND b.i_material = bc.i_material
        //                 AND bc.id_company = b.id_company)
        //         INNER JOIN tm_opbb cc ON
        //             (cc.id = bc.id_op
        //                 AND cc.jenis_pembelian = 'cash')
        //         INNER JOIN tr_material c ON
        //             (c.i_material = b.i_material
        //                 AND b.id_company = c.id_company)
        //         INNER JOIN tr_satuan d ON
        //             (d.i_satuan_code = b.i_satuan_code
        //                 AND b.id_company = d.id_company)
        //         LEFT JOIN tr_kelompok_barang e ON
        //             (e.i_kode_kelompok = c.i_kode_kelompok
        //                 AND c.id_company = e.id_company)
        //         left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
        //         LEFT JOIN tm_notabtb_item n ON
        //             (n.id_btb = b.id_btb
        //                 AND b.i_material = n.i_material)
        //         LEFT JOIN tm_notabtb mm ON (n.id_nota = mm.id)
        //         /* LEFT JOIN public.tr_tax_amount e ON
        //             (a.d_btb BETWEEN e.d_start AND e.d_finish) */
        //         WHERE
        //             a.i_status = '6' and (mm.i_status is null or mm.i_status in ('1','2','11','12','13'))
        //             AND a.id_company = '$this->id_company'
        //             $where
        //             $and
        //         ORDER BY
        //             i_sj_supplier,
        //             d_sj_supplier,
        //             a.i_supplier) x;
        // ");

        $type = 'cash';
        $sql = <<<SQL
            SELECT DISTINCT
                a.i_supplier,
                upper(a.e_supplier_name) e_supplier_name,
                i_sj_supplier,
                d_sj_supplier,
                i_faktur_supplier,
                d_faktur_supplier,
                b.i_material,
                c.e_material_name,
                c.i_kode_group_barang,
                e.i_coa,
                e.e_nama_kelompok,
                f.e_type_name,
                CASE
                    WHEN n.v_price_manual ISNULL THEN b.v_price
                    ELSE n.v_price_manual
                END v_price,
                CASE
                    WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                    ELSE b.n_quantity
                END n_quantity,
                d.e_satuan_name,
                COALESCE (
                    CASE
                        WHEN b.e_operator = '/' THEN COALESCE(n.v_price_manual, b.v_price) / NULLIF (b.n_faktor,0)
                        ELSE COALESCE(n.v_price_manual, b.v_price) * NULLIF (b.n_faktor,0)
                    END
                ,0) AS v_price_konversi,
                CASE
                WHEN b.e_operator = '/' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor
                /*WHEN b.e_operator = '*' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor*/
                ELSE (b.n_quantity + b.n_toleransi) / NULLIF (b.n_faktor,0)
                END AS n_quantity_konversi,
                dd.e_satuan_name AS e_satuan_name_konversi,
                (CASE
                    WHEN n.v_price_manual ISNULL THEN b.v_price
                    ELSE n.v_price_manual
                END)
                * (
                    CASE
                        WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                        ELSE b.n_quantity
                    END) total,
                /*COALESCE (mm.v_total_diskon, 0) discount,*/
                COALESCE (n.v_total_diskon, 0) discount,
                /*SUM(
                    (((CASE WHEN n.v_price_manual ISNULL THEN b.v_price ELSE n.v_price_manual END)
                    * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                        ELSE b.n_quantity END) )
                    - COALESCE (mm.v_total_diskon, 0))
                    * (COALESCE (t.n_tax, 0) + 100) / 100
                ) OVER (
                    PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                    ) hutang_dagang,*/
                SUM(COALESCE(n.v_total, 0)) OVER (
                    PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                ) hutang_dagang,
                (COALESCE (t.n_tax, 0) + 100) / 100 AS n_dpp,
                (COALESCE (t.n_tax, 0) / 100) ppn,
                case when cc.f_pkp = 't' then 'PKP' else 'Non PKP' end as status_pkp,
                s.f_pkp,
                n.v_dpp AS dpp,
                n.v_ppn AS ppn,
                n.v_total
            FROM tm_btb a
            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
            INNER JOIN tm_opbb cc ON (cc.id = b.id_op)
            INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
            INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
            LEFT JOIN tr_satuan dd ON (dd.i_satuan_code = COALESCE(b.i_satuan_code_konversi, b.i_satuan_code) AND b.id_company = dd.id_company)
            LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
            left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
            LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material AND n.n_quantity_btb = b.n_quantity)
            INNER JOIN tm_notabtb mm ON (n.id_nota = mm.id)
            INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
            LEFT JOIN public.tr_tax_amount t ON t.f_active = 't' AND cc.f_pkp = 't' AND a.d_btb BETWEEN t.d_start AND t.d_finish
            WHERE a.i_status = '6'
                AND a.id_company = '$this->id_company'
                AND s.jenis_pembelian = lower(trim('$type'))
                AND mm.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[]) $where $and
            ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier
        SQL;

        return $this->db->query($sql);
    }

    /* public function get_supplier($date_from, $date_to, $i_supplier)
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND i_supplier = '$i_supplier'";
        }
        return $this->db->query("SELECT DISTINCT
                i_supplier,
                upper(e_supplier_name) e_supplier_name
            FROM
                tm_notabtb
            WHERE
                i_status IN ('6', '11', '13')
                AND d_nota BETWEEN '$date_from' AND '$date_to'
                AND id_company = '$this->id_company'
                $and
            ORDER BY 2");
    } */

    public function get_supplier_kartu_hutang($date_from, $date_to, $i_supplier, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND i_supplier = '$i_supplier'";
        }

        $sql = <<<SQL
            SELECT *
            FROM (
                SELECT DISTINCT
                    a.i_supplier, b.e_supplier_name
                FROM tm_notabtb a
                INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company
                WHERE a.id_company= $this->id_company
                    AND i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND d_nota BETWEEN '$date_from' AND '$date_to'
                UNION ALL
                SELECT DISTINCT
                    b.i_supplier, b.e_supplier_name
                FROM tm_faktur_makloon_panel a
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                WHERE a.id_company= $this->id_company
                    AND i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND d_document BETWEEN '$date_from' AND '$date_to'
                UNION ALL
                SELECT DISTINCT
                    b.i_supplier, b.e_supplier_name
                FROM tm_faktur_makloon_material a
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                WHERE a.id_company= $this->id_company
                    AND i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND d_document BETWEEN '$date_from' AND '$date_to'
                UNION ALL
                SELECT DISTINCT
                    b.i_supplier, b.e_supplier_name
                FROM tm_faktur_makloon_barang_jadi a
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                WHERE a.id_company= $this->id_company
                    AND i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND d_document BETWEEN '$date_from' AND '$date_to'
            ) x WHERE TRUE $and
        SQL;

        return $this->db->query($sql);
    }

    public function get_kartu_hutang($date_from, $date_to, $i_supplier, $check)
    {
        // if ($check == 'tgl_sj') {
        //     $and = "AND b.d_faktur_supplier BETWEEN '$date_from' AND '$date_to' ";
        // } else {
        //     $and = "AND b.d_nota BETWEEN '$date_from' AND '$date_to' ";
        // }
        /* return $this->db->query("SELECT
                b.e_supplier_name,
                b.d_nota,
                d.d_sj_supplier,
                b.d_faktur_supplier,
                e.e_material_name,
                CASE WHEN b.i_faktur_supplier ISNULL OR b.i_faktur_supplier = '' THEN d.i_sj_supplier ELSE b.i_faktur_supplier||'/'||d.i_sj_supplier END faktur_sj,
                a.v_total
            FROM
                tm_notabtb_item a
            INNER JOIN tm_notabtb b ON
                (b.id = a.id_nota)
            INNER JOIN tm_btb_item c ON
                (c. id_btb = a.id_btb
                    AND a.i_material = c.i_material
                    AND c.id_company = a.id_company)
            INNER JOIN tm_btb d ON
                (d.id = c.id_btb)
            INNER JOIN tr_material e ON
                (e.i_material = a.i_material
                    AND a.id_company = e.id_company)
            WHERE
                b.i_status IN ('6', '11', '13')
                AND b.d_nota BETWEEN '$date_from' AND '$date_to'
                AND b.id_company = '$this->id_company'
                AND b.i_supplier = '$id_supplier'
            ORDER BY d.d_sj_supplier, b.d_faktur_supplier, b.d_nota ASC"); */
        // return $this->db->query("SELECT *,
        //     SUM(v_total - COALESCE (v_total_bayar,0)) OVER ( PARTITION BY e_supplier_name
        //         ORDER BY
        //             e_supplier_name, d_nota ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) saldo_akhir
        //     FROM (
        //         SELECT DISTINCT
        //             b.e_supplier_name,
        //             b.i_nota,
        //             b.d_nota,
        //             b.d_faktur_supplier,
        //             b.i_faktur_supplier faktur_sj,
        //             b.v_total,
        //             b.v_total-b.v_sisa v_total_bayar
        //         FROM
        //             tm_notabtb_item a
        //         INNER JOIN tm_notabtb b ON
        //             (b.id = a.id_nota)
        //         /* LEFT JOIN (SELECT DISTINCT a.id_nota, a.v_nota_bayar, a.id_company
        //         FROM tm_kasbank_keluarap_item a
        //         INNER JOIN tm_kasbank_keluarap b ON (b.id = a.id_kasbank_keluarap AND b.i_jenis_faktur = '1')
        //         WHERE b.i_status = '6' AND b.id_company = '$this->id_company') e ON (e.id_nota = b.id AND b.id_company = e.id_company) */
        //         WHERE b.i_status IN ('6', '11', '13')
        //         $and
        //         AND b.id_company = '$this->id_company'
        //         AND b.i_supplier = '$id_supplier'
        //         ORDER BY e_supplier_name, d_nota
        //     ) x");

        $dfrom         = date('Y-m-d', strtotime($date_from));
        $dto           = date('Y-m-d', strtotime($date_to));
        $jangka_awal   = date('Y-m-01', strtotime($dfrom));
        $jangka_akhir  = date('Y-m-d', strtotime("$dfrom -1 days"));
        if ($jangka_awal == $dfrom) {
            $jangka_awal = '9999-01-01';
            $jangka_akhir = '9999-01-31';
        }
        $periode = date('Ym', strtotime($dfrom));

        $where = "WHERE";
        if ($i_supplier != '0') {
            $where = "WHERE b.i_supplier = '$i_supplier' ";
        }

        $sql = <<<SQL
                    SELECT * FROM (SELECT b.e_supplier_name, i_faktur_supplier, c.d_faktur_supplier d_faktur_supplier,
                        a.*, SUM((v_saldo_awal + v_nota + v_pembelian_lain + v_pembelian_makloon) - (v_retur + v_alokasi + v_credit_note + a.v_pembulatan)) OVER ( PARTITION BY b.e_supplier_name
                        ORDER BY b.e_supplier_name, d_faktur_supplier, c.i_faktur_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) belance
                        FROM f_mutasi_hutang_nota('$this->id_company', '$periode', '$jangka_awal', '$jangka_akhir', '$dfrom', '$dto') a
                        INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
                        LEFT JOIN (
                                    SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_notabtb' AS table_ref
                                    FROM tm_notabtb
                                    WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                                    UNION ALL
                                    SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_panel' AS table_ref
                                    FROM tm_faktur_makloon_panel
                                    WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                                    UNION ALL
                                    SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_material' AS table_ref
                                    FROM tm_faktur_makloon_material
                                    WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                                    UNION ALL
                                    SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_barang_jadi' AS table_ref
                                    FROM tm_faktur_makloon_barang_jadi
                                    WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                        ) c ON c.id = a.id_nota AND c.table_ref = a.table_ref
                        $where
                    ) as x
            SQL;
        // var_dump($sql); die();
        return $this->db->query($sql);

        // return $this->db->query(
        //     "SELECT b.e_supplier_name, c.i_nota, c.d_nota, c.i_faktur_supplier, c.d_faktur_supplier, a.*,
        //     SUM((v_saldo_awal + v_nota + v_pembelian_lain + v_pembelian_makloon) - (v_retur + v_alokasi + v_credit_note + a.v_pembulatan)) OVER ( PARTITION BY b.e_supplier_name
        //         ORDER BY b.e_supplier_name, d_faktur_supplier, c.i_faktur_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) belance
        //     FROM f_mutasi_hutang_nota('$this->id_company', '$periode', '$jangka_awal', '$jangka_akhir', '$dfrom', '$dto') a
        //     INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
        //     LEFT JOIN (
        //                 SELECT id, i_nota, d_nota, i_faktur_supplier, d_faktur_supplier, 'tm_notabtb' AS table_ref
        //                 FROM tm_notabtb
        //                 WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
        //                 UNION ALL
        //                 SELECT id, i_document AS i_nota, d_document AS d_nota, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_panel' AS table_ref
        //                 FROM tm_faktur_makloon_panel
        //                 WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
        //                 UNION ALL
        //                 SELECT id, i_document AS i_nota, d_document AS d_nota, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_material' AS table_ref
        //                 FROM tm_faktur_makloon_material
        //                 WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
        //                 UNION ALL
        //                 SELECT id, i_document AS i_nota, d_document AS d_nota, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_barang_jadi' AS table_ref
        //                 FROM tm_faktur_makloon_barang_jadi
        //                 WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
        //             ) c ON c.id = a.id_nota AND c.table_ref = a.table_ref
        //     WHERE b.i_supplier = '$id_supplier'"
        // );
    }

    public function get_laporan_opname_hutang($date_from, $date_to, $check, $i_status = '6')
    {
        if ($check == 'tgl_sj') {
            $and = "AND d_faktur_supplier BETWEEN '$date_from' AND '$date_to' ";
        } else {
            $and = "AND d_nota BETWEEN '$date_from' AND '$date_to' ";
        }
        return $this->db->query("SELECT * FROM (
            SELECT DISTINCT
                a.d_nota,
                a.i_nota,
                a.n_top ||' Hari' n_top,
                a.i_faktur_supplier,
                a.d_faktur_supplier,
                a.d_jatuh_tempo,
                a.i_supplier,
                a.e_supplier_name,
                e.e_supplier_group_name,
                a.v_total v_sisa,
                string_agg(c.d_sj_supplier::TEXT,', ') AS d_sj_supplier,
                string_agg(c.i_sj_supplier,', ') AS i_sj_supplier
            FROM
                tm_notabtb a
            INNER JOIN (
                SELECT
                    DISTINCT id_btb,
                    id_nota
                FROM
                    tm_notabtb_item) b ON
                (b.id_nota = a.id)
            INNER JOIN tm_btb c ON
                (c.id = b.id_btb AND c.i_status = '6')
            INNER JOIN tr_supplier d ON
                (d.i_supplier = a.i_supplier
                    AND a.id_company = d.id_company)
            INNER JOIN tr_supplier_group e ON
                (e.i_supplier_group = d.i_supplier_group
                    AND d.id_company = e.id_company)
            WHERE
                a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.id_company = '$this->id_company'
                $and
            GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10
            UNION ALL
            /* makloon panel */
            SELECT
                a.d_document, a.i_document,
                p.n_supplier_toplength ||' Hari' n_top,
                a.i_faktur_supplier,
                a.d_faktur_supplier,
                a.d_jatuh_tempo,
                p.i_supplier, p.e_supplier_name, q.e_supplier_group_name,
                a.v_total_netto v_sisa,
                string_agg(a.d_faktur_supplier::varchar,', ') AS d_faktur_supplier,
                string_agg(a.i_faktur_supplier::varchar,', ') AS i_faktur_supplier
            FROM tm_faktur_makloon_panel a
            INNER JOIN tr_supplier p ON p.id = a.id_supplier
            INNER JOIN tr_supplier_group q ON q.i_supplier_group = p.i_supplier_group AND q.id_company = p.id_company
            WHERE a.id_company = '$this->id_company'
                AND a.d_document  BETWEEN '$date_from' AND '$date_to'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10
            UNION ALL
            /**makloon material */
            SELECT a.d_document, a.i_document,
                p.n_supplier_toplength ||' Hari' n_top,
                a.i_faktur_supplier,
                a.d_faktur_supplier,
                a.d_jatuh_tempo,
                p.i_supplier, p.e_supplier_name, q.e_supplier_group_name,
                a.v_total_netto v_sisa,
                string_agg(a.d_faktur_supplier::varchar,', ') AS d_faktur_supplier,
                string_agg(a.i_faktur_supplier::varchar,', ') AS i_faktur_supplier
            FROM tm_faktur_makloon_material a
            INNER JOIN tr_supplier p ON p.id = a.id_supplier
            INNER JOIN tr_supplier_group q ON q.i_supplier_group = p.i_supplier_group AND q.id_company = p.id_company
            WHERE a.id_company = '$this->id_company'
                AND a.d_document BETWEEN '$date_from' AND '$date_to'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10
            UNION ALL
            SELECT a.d_document, a.i_document,
                p.n_supplier_toplength ||' Hari' n_top,
                a.i_faktur_supplier,
                a.d_faktur_supplier,
                a.d_jatuh_tempo,
                p.i_supplier, p.e_supplier_name, q.e_supplier_group_name,
                a.v_total_netto v_sisa,
                string_agg(a.d_faktur_supplier::varchar,', ') AS d_faktur_supplier,
                string_agg(a.i_faktur_supplier::varchar,', ') AS i_faktur_supplier
            FROM tm_faktur_makloon_barang_jadi a
            INNER JOIN tr_supplier p ON p.id = a.id_supplier
            INNER JOIN tr_supplier_group q ON q.i_supplier_group = p.i_supplier_group AND q.id_company = p.id_company
            WHERE a.id_company = '$this->id_company'
                AND a.d_document BETWEEN '$date_from' AND '$date_to'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10
            )x WHERE TRUE $and
        ");
    }

    public function get_rekapitulasi($date_from, $date_to, $check, $i_supplier = 0, $i_status = '6')
    {
        $dfrom  = date('Y-m-d', strtotime($date_from));
        $dto    = date('Y-m-d', strtotime($date_to));

        $id_company = $this->id_company;
        $jangka_awal   = date('Y-m-01', strtotime($dfrom));
        $jangka_akhir  = date('Y-m-d', strtotime("$dfrom -1 days"));
        if ($jangka_awal == $dfrom) {
            $jangka_awal = '9999-01-01';
            $jangka_akhir = '9999-01-31';
        }
        $periode = date('Ym', strtotime($dfrom));

        return $this->db->query(
            "SELECT b.i_supplier, b.e_supplier_name, a.v_saldo_awal as saldo_awal,
                v_nota as pembelian, v_pembelian_lain as pembelian_lain, v_pembelian_makloon as pembelian_makloon,
                v_retur as retur, v_alokasi as pelunasan, v_credit_note as cn, v_pembulatan as pembulatan, v_alokasi_pph as alokasi_pph,
                v_saldo_akhir as saldo_akhir
                FROM f_mutasi_hutang($id_company, '$periode', '$jangka_awal', '$jangka_akhir', '$dfrom', '$dto', $i_supplier, '$i_status') a
                INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
                ORDER BY 2"
        );
    }

    public function get_rekapitulasi_buku($date_from, $date_to, $check, $i_status = '6')
    {
        if ($check == 'tgl_sj') {
            $and = "AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to' ";
        } else {
            $and = "AND a.d_nota BETWEEN '$date_from' AND '$date_to' ";
        }
        return $this->db->query("SELECT
                e_supplier_name,
                '' coa,
                sum(v_total) ap,
                sum(v_dpp) dpp,
                sum(v_ppn) ppn,
                0 retur,
                0 pph21,
                0 pph23,
                0 skb,
                sum(v_total) total_hutang
            FROM
                tm_notabtb a
            WHERE
                a.id_company = '$this->id_company'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                $and
            GROUP BY
                1");
    }

    public function get_op_vs_btb($date_from, $date_to, $i_supplier, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND a.i_supplier = '$i_supplier' ";
        }

        return $this->db->query(
            "WITH BTB AS (
                SELECT id_pp, id_op, i_material, b.i_supplier, sum(n_quantity) n_quantity, sum(n_toleransi) n_toleransi,
                string_agg(DISTINCT b.i_btb,', ' ORDER BY b.i_btb) AS i_btb, string_agg(DISTINCT b.d_btb::varchar,', ' ORDER BY b.d_btb::varchar) AS d_btb,
                string_agg(DISTINCT b.i_sj_supplier,', ' ORDER BY b.i_sj_supplier) AS i_sj_supplier, string_agg(DISTINCT b.d_sj_supplier::varchar,', ' ORDER BY b.d_sj_supplier::varchar) AS d_sj_supplier
                FROM tm_btb_item a
                INNER JOIN tm_btb b ON (b.id = a.id_btb)
                WHERE b.id_company = '$this->id_company' AND b.i_status IN ('1','2','3','6')
                GROUP BY 1,2,3,4
            )
            SELECT
                pp.i_pp, pp.d_pp, a.d_op, a.i_op, a.i_supplier, c.e_supplier_name, a.e_remark,
                d.i_material, trim(upper(d.e_material_name)) e_material_name, upper(g.e_nama_group_barang) e_nama_group_barang, upper(trim(e.e_satuan_name)) e_satuan_name,
                b.n_quantity, COALESCE (f.n_quantity,0) n_quantity_sj, b.n_quantity - COALESCE (f.n_quantity,0) n_quantity_sisa,
                coalesce(f.n_toleransi, 0) n_toleransi, i_btb, d_btb, i_sj_supplier, d_sj_supplier
            FROM tm_opbb a
            INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
            LEFT JOIN tm_pp pp ON (pp.id = b.id_pp AND pp.i_status = '6' AND pp.id_company = a.id_company)
            INNER JOIN tr_supplier c ON (
                c.i_supplier = a.i_supplier AND a.id_company = c.id_company
            )
            INNER JOIN tr_material d ON (
                d.i_material = b.i_material AND b.id_company = d.id_company
            )
            INNER JOIN tr_satuan e ON (
                e.i_satuan_code = b.i_satuan_code_beli AND b.id_company = e.id_company
            )
            LEFT JOIN BTB f ON (f.id_op = b.id_op AND f.id_pp = b.id_pp AND b.i_material = f.i_material AND a.i_supplier = f.i_supplier)
            INNER JOIN tr_group_barang g ON (
                g.i_kode_group_barang = d.i_kode_group_barang and g.id_company = d.id_company
            )
            WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            AND a.d_op BETWEEN '$date_from' AND '$date_to'
            AND a.id_company = '$this->id_company'
            $and
            ORDER BY c.e_supplier_name, a.d_op, a.i_op;"
        );
    }

    public function get_om_vs_btm($date_from, $date_to, $i_supplier, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND i_supplier = '$i_supplier' ";
        }

        $sql = "WITH cte AS (
                    SELECT
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    FROM tm_order_makloon_barang_jadi a
                    INNER JOIN tm_order_makloon_barang_jadi_item b ON (b.id_document = a.id)
                    INNER JOIN tr_product_base c ON (c.id = b.id_product_base)
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    INNER JOIN tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    LEFT JOIN tr_satuan e on c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company
                    LEFT JOIN tr_supplier f on a.id_supplier = f.id
                    LEFT JOIN (
                        SELECT a.d_document, a.i_document, a.i_document_om, c.i_keluar_jahit AS i_document_sj, c.d_keluar_jahit::varchar AS d_document_sj, a.id_company, b.id_product, sum(b.n_quantity) as n_quantity
                        FROM tm_masuk_qc a
                        INNER JOIN tm_masuk_qc_item b ON (b.id_document = a.id)
                        INNER JOIN tm_keluar_jahit c ON (c.id = a.id_reff)
                        WHERE a.id_company = '$this->id_company' AND a.i_status = '6'
                        group by 1,2,3,4,5,6,7
                    ) x ON (x.i_document_om = a.i_document AND a.id_company = x.id_company and x.id_product = b.id_product_base AND a.table_name = 'tm_keluar_pengadaan')
                    WHERE a.id_company = $this->id_company AND table_name = 'tm_keluar_pengadaan' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, '' AS d_document_sj, b.id_product, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloon_packing a
                        inner join tm_masuk_makloon_packing_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_product = b.id_product_base and a.table_name = 'tm_keluar_makloon_packing')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_packing' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select a.i_document_om, a.d_document, a.i_document, c.i_keluar_qc AS i_document_sj, c.d_keluar_qc::varchar AS d_document_sj, b.id_product_base, sum(b.n_quantity) as n_quantity
                        from tm_masuk_gudang_jadi a
                        inner join tm_masuk_gudang_jadi_item b on a.id = b.id_document
                        INNER JOIN tm_keluar_qc c ON (c.id = a.id_document_reff)
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.i_document_om = a.i_document and x.id_product_base = b.id_product_base and a.table_name = 'tm_keluar_qc')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_qc' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, '' AS d_document_sj, b.id_product, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloon_packing a
                        inner join tm_masuk_makloon_packing_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_product = b.id_product_base and a.table_name = 'tm_keluar_makloon_packing')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_packing' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_material as i_product_base,
                        c.e_material_name as e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        '-' AS e_color_name,
                        '-' AS e_size_name
                    from tm_order_makloon_material a
                    inner join tm_order_makloon_material_item b on a.id = b.id_document
                    inner join tr_material c on c.id = b.id_material
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, a.d_supplier::varchar AS d_document_sj, b.id_material, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloon a
                        inner join tm_masuk_makloon_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_material = b.id_material and a.table_name = 'tm_keluar_makloon')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18
                    UNION ALL

                    /* JASA MAKLOON UNIT */

                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        concat(c.i_product_base,mm.i_kode_jasa) AS i_product_base,
                        concat(upper(mm.e_nama_jasa),' ', c.e_product_basename) as e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    INNER JOIN tm_sj_keluar_makloon_jasa ab ON (ab.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa')
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on COALESCE(a.id_supplier,ab.id_supplier) = f.id
                    LEFT JOIN tr_type_makloon m ON (m.id = a.id_type_makloon)
                    LEFT JOIN tr_type_makloon_base mm ON (mm.id = m.id_type_makloon_base)
                    left join (
                        select a.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, d_document_supplier AS d_document_sj, b.id_product, sum(b.n_quantity) as n_quantity
                        from tm_sj_masuk_makloon_jasa a
                        inner join tm_sj_masuk_makloon_jasa_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_product = b.id_product_base and a.table_name = 'tm_sj_keluar_makloon_jasa')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_sj_keluar_makloon_jasa' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20

                    UNION ALL
                    /*
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        g.i_supplier,
                        g.e_supplier_name,
                        c.i_panel as i_product_base,
                        c.bagian as e_product_basename,
                        e.e_nama_group_barang,
                        f.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status
                    from tm_order_makloon_panel a
                    inner join tm_order_makloon_panel_item b on a.id = b.id_document
                    inner join tm_panel_item c on c.id = b.id_panel_item
                    inner join tr_product_wip d on c.id_product_wip = d.id
                    inner join tr_group_barang e on (d.i_kode_group_barang = e.i_kode_group_barang and d.id_company = e.id_company)
                    left join tr_satuan f on (d.i_satuan_code = f.i_satuan_code and d.id_company = f.id_company)
                    left join tr_supplier g on a.id_supplier = g.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, a.d_supplier::varchar AS d_document_sj, b.id_panel_item, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloonqcset a
                        inner join tm_masuk_makloonqcset_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_panel_item = b.id_panel_item and a.table_name = 'tm_keluar_makloon_qcset_new')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_qcset_new'
                    */
                    SELECT
                        a.d_document AS d_document_om,
                        a.i_document AS i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity AS qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    FROM tm_order_makloon_barang_jadi a
                    INNER JOIN tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    INNER JOIN tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    INNER JOIN tr_size ccc ON (ccc.id = c.id_size)
                    INNER JOIN tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    INNER JOIN tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    INNER JOIN tr_supplier f on a.id_supplier = f.id
                    LEFT JOIN (
                        SELECT b.id_document_reff AS id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, a.d_supplier::varchar AS d_document_sj, d.id_product_base,
                            ROUND(
                                sum(
                                    DISTINCT b.n_quantity::numeric/
                                        CASE WHEN c.n_qty_penyusun::int = 0 THEN 1 ELSE c.n_qty_penyusun END
                                )
                            , 2) AS n_quantity
                        FROM tm_masuk_makloonqcset a
                        INNER JOIN tm_masuk_makloonqcset_item b ON a.id = b.id_document
                        INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                        INNER JOIN tr_product_wip d ON d.id = c.id_product_wip
                        WHERE a.id_company = '$this->id_company' and a.i_status = '6'
                        GROUP BY 1,2,3,4,5,6
                        ORDER BY 1 DESC
                    ) x on (x.id = a.id_document_ref and x.id_product_base = c.id and a.table_name = 'tm_keluar_makloon_qcset_new')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_qcset_new' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    ORDER BY i_document_om DESC
                )
                SELECT DISTINCT *, '' AS e_remark FROM cte
                WHERE i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                AND id_company = '$this->id_company'
                AND d_document_om BETWEEN '$date_from' AND '$date_to' $and
                ORDER BY i_supplier, d_document_om, i_document_om ASC";

        return $this->db->query($sql);
    }

    public function get_pp_ob($date_from, $date_to, $i_supplier, $ob, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND a.i_supplier = '$i_supplier' ";
        }
        $budget = '';
        if ($ob == 'ob') {
            $budget = "AND a.f_budgeting = 'f'";
        } else {
            $budget = "AND a.f_budgeting = 't'";
        }
        return $this->db->query(
            "SELECT
                a.d_pp, a.i_pp, f.i_supplier, f.e_supplier_name,
                d.i_material, trim(upper(d.e_material_name)) e_material_name, upper(trim(e.e_satuan_name)) e_satuan_name,
                b.n_quantity,
                COALESCE (f.n_quantity,0) n_quantity_sj,
                b.n_quantity - COALESCE (f.n_quantity,0) n_quantity_sisa,
                g.e_nama_group_barang
            FROM tm_pp a
            INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
            INNER JOIN tr_material d ON (
                d.i_material = b.i_material AND b.id_company = d.id_company
            )
            INNER JOIN tr_satuan e ON (
                e.i_satuan_code = b.i_satuan_code AND b.id_company = e.id_company
            )
            inner join (
                select a.i_kode_kelompok, a.id_company, b.e_nama_group_barang FROM tr_kelompok_barang a inner join tr_group_barang b ON (a.i_kode_group_barang = b.i_kode_group_barang and a.id_company = b.id_company) WHERE a.f_status = 't'
            ) g ON (g.i_kode_kelompok = b.i_kode_kelompok and b.id_company = g.id_company)
            LEFT JOIN (
                SELECT id_op, id_pp, i_material, b.i_supplier, c.e_supplier_name, sum(n_quantity) n_quantity
                FROM tm_opbb_item a
                INNER JOIN tm_opbb b ON (b.id = a.id_op)
                INNER JOIN tr_supplier c ON (c.i_supplier = b.i_supplier AND b.id_company = c.id_company)
                WHERE b.id_company = '$this->id_company' AND b.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                GROUP BY 1,2,3,4,5
            ) f ON (f.id_pp = b.id_pp AND b.i_material = f.i_material)
            WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            AND a.id_company = '$this->id_company' $budget
            AND a.d_pp BETWEEN '$date_from' AND '$date_to' $and
            ORDER BY f.e_supplier_name, a.d_pp, a.i_pp"
        );
    }

    public function get_budgeting_realisasi($date_from, $date_to)
    {
        return $this->db->query(
            "SELECT c.i_material, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name,
                sum(b.n_budgeting) n_budgeting_qty, sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn))) n_budgeting_rp,
                sum(e.n_quantity) n_realisasi_qty, sum(e.v_total) n_realisasi_rp
            FROM
            tm_budgeting a
            INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id)
            INNER JOIN tr_material c ON (c.id = b.id_material)
            INNER JOIN tr_satuan d ON (
                d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
            )
            LEFT JOIN (
                SELECT a.id_budgeting, e.i_material, e.n_quantity, e.v_total, e.id_company
                FROM tm_pp a
                INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                INNER JOIN tm_notabtb_item e ON (
                    e.id_pp = b.id_pp AND b.i_material = e.i_material AND e.id_company = b.id_company
                )
                INNER JOIN tm_notabtb f ON (f.id = e.id_nota)
                WHERE a.f_budgeting = 't' AND a.i_status = '6' AND f.i_status IN ('11','12','13') AND a.id_company = '$this->id_company'
            ) e ON (e.id_budgeting = b.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
            WHERE
            a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status = '6' /* AND b.id_supplier NOTNULL  */
            AND a.id_company = '$this->id_company'
            GROUP BY 1,2,3
            ORDER BY 1,2,3;"
        );
    }

    public function get_btb_vs_faktur($date_from, $date_to, $i_supplier, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND a.i_supplier = '$i_supplier' ";
        }
        // return $this->db->query(
        //     "SELECT x.i_op, x.d_op, a.d_btb, a.i_btb, a.i_sj_supplier, a.i_supplier, e.e_supplier_name, f.i_nota, f.d_nota,
        //         c.i_material, c.e_material_name, g.e_nama_group_barang, d.e_satuan_name,
        //         sum(b.n_quantity + b.n_toleransi) n_quantity_btb, sum(f.n_quantity) n_quantity_faktur
        //     FROM tm_btb a
        //     INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
        //     INNER JOIN tm_opbb x ON (x.id = b.id_op)
        //     INNER JOIN tr_material c ON (
        //         c.i_material = b.i_material AND b.id_company = c.id_company
        //     )
        //     INNER JOIN tr_satuan d ON (
        //         d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
        //     )
        //     INNER JOIN tr_supplier e ON (
        //         e.i_supplier = a.i_supplier AND a.id_company = e.id_company
        //     )
        //     LEFT JOIN (
        //         SELECT a.i_nota, a.d_nota, b.id_btb, b.i_material, a.i_supplier, a.id_company, sum(b.n_quantity) n_quantity
        //         FROM tm_notabtb a
        //         INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
        //         WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
        //             AND a.id_company = '$this->id_company'
        //         GROUP BY 1,2,3,4,5,6
        //     ) f ON (f.id_btb = b.id_btb AND b.i_material = f.i_material AND f.id_company = b.id_company AND a.i_supplier = f.i_supplier)
        //     INNER JOIN tr_group_barang g ON (
        //         g.i_kode_group_barang = c.i_kode_group_barang and g.id_company = c.id_company
        //     )
        //     WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
        //     AND a.d_btb BETWEEN '$date_from' AND '$date_to'
        //     AND a.id_company = '$this->id_company'
        //     $and
        //     GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
        //     ORDER BY 5,1,2,4,6;
        //     "
        // );

        /** disamakan dengan funcion data */
        return $this->db->query(
            "SELECT i.i_op, i.d_op, a.d_btb, a.i_btb, a.i_sj_supplier, a.i_supplier, e.e_supplier_name, f.i_nota, f.d_nota,
                c.i_material, c.e_material_name, g.e_nama_group_barang, d.e_satuan_name,
                sum(b.n_quantity) n_quantity_btb, sum(f.n_quantity) n_quantity_nota,
                COALESCE (sum(f.v_price), sum(h.v_price)) v_price,
                COALESCE (sum(h.v_price * h.n_quantity), 0) v_dpp,
                COALESCE (sum((h.v_price_ppn - h.v_price) * h.n_quantity), 0) v_ppn,
                COALESCE (sum(h.v_price_ppn * h.n_quantity), 0) v_total
            FROM tm_btb a
            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
            INNER JOIN tr_material c ON (
                c.i_material = b.i_material AND b.id_company = c.id_company
            )
            INNER JOIN tr_satuan d ON (
                d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
            )
            INNER JOIN tr_supplier e ON (
                e.i_supplier = a.i_supplier AND a.id_company = e.id_company
            )
            LEFT JOIN (
                SELECT a.i_faktur_supplier AS i_nota, a.d_faktur_supplier AS d_nota, b.id_btb, b.i_material, a.i_supplier, a.id_company,
                    sum(b.n_quantity) n_quantity, sum(b.v_price) v_price/*, sum(b.v_dpp) v_dpp, sum(b.v_ppn) v_ppn, sum(b.v_total) v_total*/
                FROM tm_notabtb a
                INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                AND a.id_company = '$this->id_company'
                GROUP BY 1,2,3,4,5,6
            ) f ON (f.id_btb = b.id_btb AND b.i_material = f.i_material AND f.id_company = b.id_company AND a.i_supplier = f.i_supplier)
            LEFT JOIN tr_group_barang g ON (
                g.i_kode_group_barang = c.i_kode_group_barang and g.id_company = c.id_company
            )
            LEFT JOIN tm_opbb_item h ON h.id_op = b.id_op AND h.i_material = b.i_material AND h.id_pp = b.id_pp
            LEFT JOIN tm_opbb i ON i.id = h.id_op
            WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
            AND a.d_btb BETWEEN '$date_from' AND '$date_to'
            AND a.id_company = '$this->id_company' $and
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
            ORDER BY 5,1,2,4,6;
            "
        );
    }

    public function get_op_vs_faktur($date_from, $date_to, $i_supplier, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND a.i_supplier = '$i_supplier' ";
        }
        return $this->db->query(
            "SELECT a.d_op, a.i_op, a.i_supplier, e.e_supplier_name, f.i_nota, f.d_nota,
            c.i_material, c.e_material_name, d.e_satuan_name,
            sum(b.n_quantity) n_quantity_op, sum(f.n_quantity) n_quantity_faktur
            FROM tm_opbb a
            INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
            INNER JOIN tr_material c ON (
                c.i_material = b.i_material AND b.id_company = c.id_company
            )
            INNER JOIN tr_satuan d ON (
                d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
            )
            INNER JOIN tr_supplier e ON (
                e.i_supplier = a.i_supplier AND a.id_company = e.id_company
            )
            LEFT JOIN tm_btb_item bb ON (bb.id_op = a.id)
            LEFT JOIN (
                SELECT a.i_faktur_supplier AS i_nota, a.d_faktur_supplier AS d_nota, b.id_btb, b.i_material, a.i_supplier, a.id_company, sum(b.n_quantity) n_quantity
                FROM tm_notabtb a
                INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.id_company = '$this->id_company'
                GROUP BY 1,2,3,4,5,6
            ) f ON (f.id_btb = bb.id_btb AND b.i_material = f.i_material AND f.id_company = b.id_company AND a.i_supplier = f.i_supplier)
            WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            AND a.d_op BETWEEN '$date_from' AND '$date_to'
            AND a.id_company = '$this->id_company' $and
            GROUP BY 1,2,3,4,5,6,7,8,9
            ORDER BY 5,1,2,4,6
            "
        );
    }

    public function get_rekap_persupplier($date_from, $date_to, $i_status = '6')
    {
        // return $this->db->query(
        //     "SELECT a.i_supplier, b.e_supplier_name, c.e_supplier_group_name, sum(a.v_dpp) v_dpp, sum(a.v_ppn) v_ppn, sum(a.v_total) v_total
        //     FROM tm_notabtb a
        //     INNER JOIN tr_supplier b ON (
        //         b.i_supplier = a.i_supplier AND a.id_company = b.id_company
        //     )
        //     INNER JOIN tr_supplier_group c ON (
        //         c.i_supplier_group = b.i_supplier_group AND b.id_company = c.id_company
        //     )
        //     WHERE a.i_status IN ('1', '2', '3', '11','12','13')
        //     AND a.id_company = '$this->id_company' AND d_nota BETWEEN '$date_from' AND '$date_to'
        //     GROUP BY 1,2,3
        //     ORDER BY 3,2
        //     "
        // );

        /* source get_laporan_pembelian_credit */
        $type = 'credit';
        $sql_credit = <<<SQL
                        SELECT DISTINCT
                            a.i_supplier,
                            upper(a.e_supplier_name) e_supplier_name,
                            i_sj_supplier,
                            d_sj_supplier,
                            i_faktur_supplier,
                            d_faktur_supplier,
                            b.i_material,
                            c.e_material_name,
                            c.i_kode_group_barang,
                            e.i_coa,
                            e.e_nama_kelompok,
                            f.e_type_name,
                            CASE
                                WHEN n.v_price_manual ISNULL THEN b.v_price
                                ELSE n.v_price_manual
                            END v_price,
                            CASE
                                WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                ELSE b.n_quantity
                            END n_quantity,
                            d.e_satuan_name,
                            (CASE
                                WHEN n.v_price_manual ISNULL THEN b.v_price
                                ELSE n.v_price_manual
                            END) * (
                                    CASE
                                        WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                        ELSE b.n_quantity
                                    END
                            ) total,
                            COALESCE (n.v_total_diskon, mm.v_total_diskon) discount,
                            SUM(
                                COALESCE(n.v_total
                                ,
                                (CASE WHEN n.v_price_manual ISNULL THEN b.v_price ELSE n.v_price_manual END)
                                * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                    ELSE b.n_quantity END)
                                - COALESCE (mm.v_total_diskon, 0)
                                * (COALESCE (t.n_tax, 0) + 100) / 100)
                            )
                            OVER (
                                PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                            ) hutang_dagang,
                            s.f_pkp,
                            COALESCE (
                                n.v_dpp,
                                (CASE
                                    WHEN n.v_price_manual ISNULL THEN b.v_price
                                    ELSE n.v_price_manual
                                END) * (
                                        CASE
                                            WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                            WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                            ELSE b.n_quantity
                                        END
                                ) - COALESCE (mm.v_total_diskon, 0)
                            )
                            AS dpp,
                            COALESCE (
                                n.v_ppn,
                                (
                                    (CASE
                                        WHEN n.v_price_manual ISNULL THEN b.v_price
                                        ELSE n.v_price_manual
                                    END) * (
                                            CASE
                                                WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                                WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                                ELSE b.n_quantity
                                            END
                                    ) * COALESCE (t.n_tax, 0) / 100)
                            ) AS ppn
                        FROM tm_btb a
                        INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                        INNER JOIN tm_opbb cc ON (cc.id = b.id_op)
                        INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                        INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
                        LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
                        left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
                        LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material AND n.n_quantity_btb = b.n_quantity)
                        LEFT JOIN tm_notabtb mm ON (n.id_nota = mm.id)
                        INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                        LEFT JOIN public.tr_tax_amount t ON t.f_active = 't' AND a.d_btb BETWEEN t.d_start AND t.d_finish AND s.f_pkp = 't'
                        WHERE a.i_status = '6'
                            AND a.id_company = '$this->id_company'
                            AND s.jenis_pembelian = lower(trim('$type'))
                            /*AND (mm.i_status is null or mm.i_status in ('1','2','11','12','13'))*/
                            AND (mm.i_status IS NULL OR mm.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[]))
                            AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to'
        SQL;

        /* source get_laporan_pembelian_cash */
        $type = 'cash';
        $sql_cash = <<<SQL
                        SELECT DISTINCT
                            a.i_supplier,
                            upper(a.e_supplier_name) e_supplier_name,
                            i_sj_supplier,
                            d_sj_supplier,
                            i_faktur_supplier,
                            d_faktur_supplier,
                            b.i_material,
                            c.e_material_name,
                            c.i_kode_group_barang,
                            e.i_coa,
                            e.e_nama_kelompok,
                            f.e_type_name,
                            CASE
                                WHEN n.v_price_manual ISNULL THEN b.v_price
                                ELSE n.v_price_manual
                            END v_price,
                            CASE
                                WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                ELSE b.n_quantity
                            END n_quantity,
                            d.e_satuan_name,
                            (CASE
                                WHEN n.v_price_manual ISNULL THEN b.v_price
                                ELSE n.v_price_manual
                            END) * (
                                    CASE
                                        WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                        ELSE b.n_quantity
                                    END
                            ) total,
                            COALESCE (n.v_total_diskon, mm.v_total_diskon) discount,
                            SUM(
                                COALESCE(n.v_total
                                ,
                                (CASE WHEN n.v_price_manual ISNULL THEN b.v_price ELSE n.v_price_manual END)
                                * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                    ELSE b.n_quantity END)
                                - COALESCE (mm.v_total_diskon, 0)
                                * (COALESCE (t.n_tax, 0) + 100) / 100)
                            )
                            OVER (
                                PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                            ) hutang_dagang,
                            s.f_pkp,
                            COALESCE (
                                n.v_dpp,
                                (CASE
                                    WHEN n.v_price_manual ISNULL THEN b.v_price
                                    ELSE n.v_price_manual
                                END) * (
                                        CASE
                                            WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                            WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                            ELSE b.n_quantity
                                        END
                                ) - COALESCE (mm.v_total_diskon, 0)
                            )
                            AS dpp,
                            COALESCE (
                                n.v_ppn,
                                (
                                    (CASE
                                        WHEN n.v_price_manual ISNULL THEN b.v_price
                                        ELSE n.v_price_manual
                                    END) * (
                                            CASE
                                                WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                                WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                                ELSE b.n_quantity
                                            END
                                    ) * COALESCE (t.n_tax, 0) / 100)
                            ) AS ppn
                        FROM tm_btb a
                        INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                        INNER JOIN tm_opbb cc ON (cc.id = b.id_op)
                        INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                        INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
                        LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
                        left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
                        LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material AND n.n_quantity_btb = b.n_quantity)
                        LEFT JOIN tm_notabtb mm ON (n.id_nota = mm.id)
                        INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                        LEFT JOIN public.tr_tax_amount t ON t.f_active = 't' AND s.f_pkp = 't' AND a.d_btb BETWEEN t.d_start AND t.d_finish
                        WHERE a.i_status = '6'
                            AND a.id_company = '$this->id_company'
                            AND s.jenis_pembelian = lower(trim('$type'))
                            /* AND (mm.i_status is null or mm.i_status in ('1','2','11','12','13')) */
                            AND (mm.i_status IS NULL OR mm.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[]))
                            AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to'
        SQL;

        $sql = <<<SQL
            WITH CTE AS (
                $sql_credit
                UNION ALL
                $sql_cash
            ),
            CTB AS (
                SELECT
                    a.i_supplier,
                    b.e_supplier_name,
                    c.e_supplier_group_name,
                    sum(a.dpp) v_dpp,
                    sum(a.ppn) v_ppn,
                    sum(a.dpp) + sum(a.ppn) v_total
                FROM CTE a
                INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = $this->id_company
                LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = $this->id_company
                GROUP BY 1,2,3
                /*ORDER BY 3, 2 */
                /** tambahan faktur jasa makloon */
                UNION ALL
                SELECT
                    b.i_supplier, b.e_supplier_name, c.e_supplier_group_name, a.v_total_dpp AS v_dpp, a.v_total_ppn AS v_ppn, a.v_total_netto AS v_total
                FROM tm_faktur_makloon_barang_jadi a
                LEFT JOIN tr_supplier b ON b.id = a.id_supplier
                LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = b.id_company
                WHERE a.id_company = $this->id_company
                    AND a.i_status = '12'
                    AND (lower(trim(b.jenis_pembelian)) = 'credit' OR lower(trim(b.jenis_pembelian)) = 'cash')
                    AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                UNION ALL
                SELECT
                    b.i_supplier, b.e_supplier_name, c.e_supplier_group_name, a.v_total_dpp AS v_dpp, a.v_total_ppn AS v_ppn, a.v_total_netto AS v_total
                FROM tm_faktur_makloon_material a
                LEFT JOIN tr_supplier b ON b.id = a.id_supplier
                LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = b.id_company
                WHERE a.id_company = $this->id_company
                    AND a.i_status = '12'
                    AND (lower(trim(b.jenis_pembelian)) = 'credit' OR lower(trim(b.jenis_pembelian)) = 'cash')
                    AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                UNION ALL
                SELECT
                    b.i_supplier, b.e_supplier_name, c.e_supplier_group_name, a.v_total_dpp AS v_dpp, a.v_total_ppn AS v_ppn, a.v_total_netto AS v_total
                FROM tm_faktur_makloon_panel a
                LEFT JOIN tr_supplier b ON b.id = a.id_supplier
                LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = b.id_company
                WHERE a.id_company = $this->id_company
                    AND a.i_status = '12'
                    AND (lower(trim(b.jenis_pembelian)) = 'credit' OR lower(trim(b.jenis_pembelian)) = 'cash')
                    AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
            )
            SELECT
                i_supplier,
                e_supplier_name,
                e_supplier_group_name,
                sum(v_dpp) v_dpp,
                sum(v_ppn) v_ppn,
                sum(v_dpp) + sum(v_ppn) v_total
            FROM CTB
            GROUP BY 1,2,3
            ORDER BY 3, 2 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_btb($date_from, $date_to, $i_supplier, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND a.i_supplier = '$i_supplier' ";
        }
        return $this->db->query(
            "SELECT a.d_btb, a.i_btb, a.i_sj_supplier, c.i_material, c.e_material_name, g.e_nama_group_barang, d.e_satuan_name,
                    a.i_supplier, e.e_supplier_name, b.n_quantity, b.v_price, f.n_ppn
            FROM tm_btb a
            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
            INNER JOIN tr_material c ON (
                c.i_material = b.i_material AND b.id_company = c.id_company
            )
            INNER JOIN tr_satuan d ON (
                d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
            )
            INNER JOIN tr_supplier e ON (
                e.i_supplier = a.i_supplier AND a.id_company = e.id_company
            )
            INNER JOIN tm_opbb_item f ON (
                f.id_op = b.id_op AND b.i_material = f.i_material AND f.id_company = b.id_company
            )
            INNER JOIN tr_group_barang g ON (
                g.i_kode_group_barang = c.i_kode_group_barang and g.id_company = c.id_company
            )
            WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            AND a.id_company = '$this->id_company' AND a.d_btb BETWEEN '$date_from' AND '$date_to' $and
            ORDER BY 1,2,4,5"
        );
    }

    public function get_btb_dibatalkan($date_from, $date_to, $i_supplier)
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND a.i_supplier = '$i_supplier' ";
        }
        return $this->db->query(
            "SELECT a.d_btb, a.i_btb, a.i_sj_supplier, c.i_material, c.e_material_name, d.e_satuan_name,
                    a.i_supplier, e.e_supplier_name, b.n_quantity, b.v_price, f.n_ppn
            FROM tm_btb a
            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
            INNER JOIN tr_material c ON (
                c.i_material = b.i_material AND b.id_company = c.id_company
            )
            INNER JOIN tr_satuan d ON (
                d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
            )
            INNER JOIN tr_supplier e ON (
                e.i_supplier = a.i_supplier AND a.id_company = e.id_company
            )
            INNER JOIN tm_opbb_item f ON (
                f.id_op = b.id_op AND b.i_material = f.i_material AND f.id_company = b.id_company
            )
            WHERE a.i_status = '9' AND a.id_company = '$this->id_company' AND a.d_btb BETWEEN '$date_from' AND '$date_to' $and
            ORDER BY 1,2,4,5"
        );
    }

    public function get_faktur($date_from, $date_to, $i_supplier, $i_status = '6')
    {
        $and = '';
        if ($i_supplier != '0') {
            $and = "AND a.i_supplier = '$i_supplier' ";
        }
        return $this->db->query(
            "SELECT a.i_nota, a.d_nota, a.i_supplier, f.e_supplier_name, b.i_material, d.e_material_name, g.e_nama_group_barang, e.e_satuan_name,
                    b.n_quantity, b.v_price, b.n_diskon, b.v_total_diskon, b.v_dpp, b.v_ppn, b.v_total
            FROM tm_notabtb a
            INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
            INNER JOIN tm_btb_item c ON (
                c.id_btb = b.id_btb AND b.i_material = c.i_material AND c.id_company = b.id_company
            )
            INNER JOIN tr_material d ON (
                d.i_material = b.i_material AND b.id_company = d.id_company
            )
            INNER JOIN tr_satuan e ON (
                e.i_satuan_code = c.i_satuan_code AND c.id_company = e.id_company
            )
            INNER JOIN tr_supplier f ON (
                f.i_supplier = a.i_supplier AND a.id_company = f.id_company
            )
            INNER JOIN tr_group_barang g ON (
                g.i_kode_group_barang = d.i_kode_group_barang and g.id_company = d.id_company
            )
            WHERE a.id_company = '$this->id_company'
            AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            AND a.d_nota BETWEEN '$date_from' AND '$date_to' $and
            ORDER BY 2,1,5,6"
        );
    }

    public function get_kategori($date_from, $date_to, $i_supplier = 0, $i_status = '6')
    {
        $where_and = "";
        if ($i_supplier != 0) {
            $where_and = "AND a.i_supplier = '$i_supplier'";
        }

        return $this->db->query(
            "SELECT b.i_material, d.e_material_name, e.e_satuan_name, g.e_nama_group_barang, h.e_nama_kelompok, b.v_price, sum(b.n_quantity) n_quantity
            FROM tm_notabtb a
            INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
            INNER JOIN tm_btb_item c ON (
                c.id_btb = b.id_btb AND b.i_material = c.i_material AND c.id_company = b.id_company
            )
            INNER JOIN tr_material d ON (
                d.i_material = b.i_material AND b.id_company = d.id_company
            )
            INNER JOIN tr_satuan e ON (
                e.i_satuan_code = c.i_satuan_code AND c.id_company = e.id_company
            )
            INNER JOIN tr_supplier f ON (
                f.i_supplier = a.i_supplier AND a.id_company = f.id_company
            )
            INNER JOIN tr_group_barang g ON (
                g.i_kode_group_barang = d.i_kode_group_barang AND d.id_company = g.id_company
            )
            INNER JOIN tr_kelompok_barang h ON (
                h.i_kode_kelompok = d.i_kode_kelompok AND d.id_company = h.id_company
            )
            WHERE a.id_company = '$this->id_company'
            AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            AND a.d_nota BETWEEN '$date_from' AND '$date_to' $where_and
            GROUP BY 1,2,3,4,5,6
            ORDER BY 4,5,2,3;
            "
        );
    }

    public function get_pp($date_from, $date_to, $i_status = '6')
    {
        return $this->db->query(
            "WITH cte_op AS (
                SELECT b.id_pp, b.i_material, sum(e.n_qty_op) AS n_quantity
                FROM tm_opbb a
                INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                INNER JOIN tm_pp pp ON (pp.id = b.id_pp)
                INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                LEFT JOIN tr_material_konversi d ON (d.id_material = c.id AND b.i_satuan_code_beli = d.i_satuan_code_konversi),
                LATERAL (
                    SELECT CASE
                        WHEN b.i_satuan_code = b.i_satuan_code_beli THEN b.n_quantity
                        WHEN d.id IS NOT NULL AND d.e_operator = '*' THEN b.n_quantity / d.n_faktor
                        WHEN d.id IS NOT NULL AND d.e_operator = '/' THEN b.n_quantity * d.n_faktor ELSE b.n_quantity
                    END AS n_qty_op
                ) e
                WHERE pp.id_company = '$this->id_company'
                AND pp.d_pp BETWEEN '$date_from' AND '$date_to'
                AND pp.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                GROUP BY 1, 2
            )
            SELECT
                a.d_pp,
                a.i_pp,
                g.e_bagian_name,
                c.i_material,
                c.e_material_name,
                d.e_satuan_name,
                b.n_quantity,
                /* CASE
                    WHEN b.n_sisa > b.n_quantity THEN b.n_quantity
                    ELSE b.n_sisa
                END AS n_sisa, */
                GREATEST (b.n_quantity - COALESCE (op.n_quantity,0),0) AS n_sisa,
                CASE
                    WHEN b.e_remark = 'null'
                    OR b.e_remark = '' THEN NULL
                    ELSE b.e_remark
                END AS e_remark,
                CASE
                    WHEN a.f_budgeting = TRUE THEN 'Budgeting'
                    ELSE 'Out of Budget'
                END budgeting
            FROM
                tm_pp a
            INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
            INNER JOIN tr_material c ON (c.i_material = b.i_material AND a.id_company = c.id_company)
            INNER JOIN tr_satuan d ON (
                d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
            )
            INNER JOIN tr_bagian g ON (
                g.i_bagian = a.i_bagian AND a.id_company = g.id_company
            )
            LEFT JOIN cte_op op ON (op.id_pp = b.id_pp AND b.i_material = op.i_material)
            WHERE
                a.id_company = '$this->id_company'
                AND a.d_pp BETWEEN '$date_from' AND '$date_to'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            ORDER BY
                1,2,4,5
            "
        );
    }

    public function get_btb_persupplier_peritem($date_from, $date_to, $i_supplier, $type, $i_status = '6')
    {
        $where = '';
        if ($i_supplier != '0') {
            $where = " AND a.i_supplier = '$i_supplier' ";
        }
        if ($type == 'per_supplier') {
            return $this->db->query(
                "SELECT a.i_bagian, f.e_bagian_name, a.i_supplier, e.e_supplier_name, sum(b.n_quantity + b.n_toleransi) n_quantity, sum(b.v_price) v_price
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                INNER JOIN tr_bagian f ON (
                    f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                )
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.id_company = '$this->id_company'
                AND a.d_btb BETWEEN '$date_from' AND '$date_to' $where
                GROUP BY 1,2,3,4
                ORDER BY 4 ASC"
            );
        } else {
            return $this->db->query(
                "SELECT a.d_btb, a.i_btb, a.i_bagian, f.e_bagian_name, a.i_sj_supplier, a.i_supplier, e.e_supplier_name,
                    c.i_material, c.e_material_name, d.e_satuan_name,
                    sum(b.n_quantity + b.n_toleransi) n_quantity_btb, sum(b.v_price) v_price
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                INNER JOIN tr_bagian f ON (
                    f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                )
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.d_btb BETWEEN '$date_from' AND '$date_to'
                AND a.id_company = '$this->id_company' $where
                GROUP BY 1,2,3,4,5,6,7,8,9,10
                ORDER BY 5,1,2,4,6;
                "
            );
        }
    }

    public function get_op_persupplier_peritem($date_from, $date_to, $i_supplier, $type, $i_status = '6')
    {
        $where = '';
        if ($i_supplier != '0') {
            $where = " AND a.i_supplier = '$i_supplier' ";
        }
        if ($type == 'per_supplier') {
            return $this->db->query(
                "SELECT a.i_bagian, a.d_op, a.i_op, c.i_material, c.e_material_name, d.e_satuan_name,
                    f.e_bagian_name, a.i_supplier, e.e_supplier_name, sum(b.n_quantity) as n_quantity_op,
                    sum(
                        CASE
                            WHEN e.f_pkp = 't' THEN b.v_price_ppn
                            ELSE b.v_price
                        END
                    ) as v_price
                FROM tm_opbb a
                INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                INNER JOIN tr_bagian f ON (
                    f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                )
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.id_company = '$this->id_company'
                AND a.d_op BETWEEN '$date_from' AND '$date_to' $where
                GROUP BY 1,2,3,4,5,6,7,8,9
                ORDER BY 4 ASC"
            );
        } else {
            return $this->db->query(
                "SELECT a.d_op, a.i_op, a.i_bagian, f.e_bagian_name, a.i_supplier, e.e_supplier_name,
                    c.i_material, c.e_material_name, d.e_satuan_name, b.e_remark,
                    sum(b.n_quantity) AS n_quantity,
                    sum(
                        CASE
                            WHEN e.f_pkp = 't' THEN b.v_price_ppn
                            ELSE b.v_price
                        END) v_price,
                    sum(b.n_quantity) * sum(CASE
                                                WHEN e.f_pkp = 't' THEN b.v_price_ppn
                                                ELSE b.v_price
                                            END) total
                FROM tm_opbb a
                INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                INNER JOIN tr_bagian f ON (
                    f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                )
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.d_op BETWEEN '$date_from' AND '$date_to'
                AND a.id_company = '$this->id_company' $where
                GROUP BY 1,2,3,4,5,6,7,8,9,10
                ORDER BY 5,1,2,4,6;
                "
            );
        }
    }

    public function get_op_dibatalkan_persupplier_peritem($date_from, $date_to, $i_supplier, $type)
    {
        $where = '';
        if ($i_supplier != '0') {
            $where = " AND a.i_supplier = '$i_supplier' ";
        }
        if ($type == 'per_supplier') {
            return $this->db->query(
                "SELECT a.i_bagian, f.e_bagian_name, a.i_supplier, e.e_supplier_name, sum(b.n_quantity) as n_quantity, sum(b.v_price) as v_price
                FROM tm_opbb a
                INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                INNER JOIN tr_bagian f ON (
                    f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                )
                WHERE a.i_status = '9' AND a.id_company = '$this->id_company'
                AND a.d_op BETWEEN '$date_from' AND '$date_to' $where
                GROUP BY 1,2,3,4
                ORDER BY 4 ASC"
            );
        } else {
            return $this->db->query(
                "SELECT a.d_op, a.i_op, a.i_bagian, f.e_bagian_name, a.i_supplier, e.e_supplier_name,
                    c.i_material, c.e_material_name, d.e_satuan_name,
                    sum(b.n_quantity) n_quantity_op, sum(b.v_price) v_price
                FROM tm_opbb a
                INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                INNER JOIN tr_bagian f ON (
                    f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                )
                WHERE a.i_status = '9' AND a.d_op BETWEEN '$date_from' AND '$date_to'
                AND a.id_company = '$this->id_company' $where
                GROUP BY 1,2,3,4,5,6,7,8,9
                ORDER BY 5,1,2,4,6;
                "
            );
        }
    }

    public function get_budgeting_realisasi_persupplier_peritem($date_from, $date_to, $i_supplier, $type, $i_status = '6')
    {
        if ($type == 'per_supplier') {
            // return $this->db->query(
            //     "SELECT f.i_supplier, f.e_supplier_name,
            //         sum(b.n_budgeting) n_budgeting_qty, round(sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn)))) n_budgeting_rp,
            //         sum(coalesce(e.n_quantity,0)) n_realisasi_qty, sum(coalesce(e.v_total,0)) n_realisasi_rp
            //     FROM tm_budgeting a
            //     INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
            //     INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id)
            //     INNER JOIN tr_material c ON (c.id = b.id_material)
            //     INNER JOIN tr_satuan d ON (
            //         d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
            //     )
            //     LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
            //     LEFT JOIN (
            //         SELECT a.id_budgeting, d.i_material, COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity, COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total, a.id_company
            //         FROM tm_pp a
            //         INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
            //         INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
            //         INNER JOIN (
            //             SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
            //             FROM tm_btb_item a
            //             INNER JOIN tm_btb b ON (b.id = a.id_btb)
            //             WHERE b.i_status = '6' AND b.id_company = '$this->id_company'
            //         ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
            //         left JOIN (
            //             SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
            //             INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
            //             WHERE b.i_status IN ('6','11','12','13') AND b.id_company = '$this->id_company'
            //         ) e ON (
            //             e.id_btb = d.id_btb AND d.i_material = e.i_material
            //         )
            //         WHERE a.f_budgeting = 't'  AND a.id_company = '$this->id_company'
            //     ) e ON (e.id_budgeting = b.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
            //     WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm')
            //     AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            //     AND b.id_supplier NOTNULL
            //     AND a.id_company = '$this->id_company'
            //     GROUP BY 1,2
            //     ORDER BY 1,2"
            // );
            $sql = <<<SQL
                    SELECT f.i_supplier, f.e_supplier_name,
                        sum(b.n_budgeting) n_budgeting_qty,
                        round(sum(b.n_budgeting * (ad.v_price+(ad.v_price * ad.n_ppn)))) n_budgeting_rp,
                        sum(coalesce(e.n_quantity,0)) n_realisasi_qty,
                        sum(coalesce(e.v_total,0)) n_realisasi_rp
                    FROM tm_budgeting a
                    INNER JOIN tm_budgeting_rp ac ON ac.id_referensi = a.id
                    INNER JOIN tm_budgeting_rp_item ad ON ad.id_document = ac.id AND ad.id_referensi = a.id
                    INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
                    INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id AND b.id_material = ad.id_material)
                    INNER JOIN tr_material c ON (c.id = ad.id_material)
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                    )
                    LEFT JOIN tr_supplier f ON (f.id = COALESCE(b.id_supplier, ad.id_supplier) AND f.id_company = b.id_company)
                    LEFT JOIN (
                        SELECT a.id_budgeting, d.i_material,
                            COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity,
                            COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total,
                            a.id_company
                        FROM tm_pp a
                        INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                        INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
                        INNER JOIN (
                                    SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
                                    FROM tm_btb_item a
                                    INNER JOIN tm_btb b ON (b.id = a.id_btb)
                                    WHERE b.i_status = '6' AND b.id_company = $this->id_company
                        ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
                        left JOIN (
                            SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
                            INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
                            WHERE b.i_status IN ('6','11','12','13') AND b.id_company = $this->id_company
                        ) e ON (
                            e.id_btb = d.id_btb AND d.i_material = e.i_material
                        )
                        WHERE a.f_budgeting = 't'  AND a.id_company = $this->id_company
                    ) e ON (e.id_budgeting = ad.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
                    WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm')
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND COALESCE(b.id_supplier, ad.id_supplier) NOTNULL
                    AND a.id_company = $this->id_company
                    GROUP BY 1,2
                    ORDER BY 1,2
            SQL;

            return $this->db->query($sql);
        } else {
            // return $this->db->query(
            //     "SELECT c.i_material, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name, f.i_supplier, f.e_supplier_name,
            //         sum(b.n_budgeting) n_budgeting_qty, round(sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn)))) n_budgeting_rp,
            //         sum(coalesce(e.n_quantity,0)) n_realisasi_qty, sum(coalesce(e.v_total,0)) n_realisasi_rp
            //     FROM tm_budgeting a
            //     INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
            //     INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id)
            //     INNER JOIN tr_material c ON (c.id = b.id_material)
            //     INNER JOIN tr_satuan d ON (
            //         d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
            //     )
            //     LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
            //     LEFT JOIN (
            //         SELECT a.id_budgeting, d.i_material, COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity, COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total, a.id_company
            //         FROM tm_pp a
            //         INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
            //         INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
            //         INNER JOIN (
            //             SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
            //             FROM tm_btb_item a
            //             INNER JOIN tm_btb b ON (b.id = a.id_btb)
            //             WHERE b.i_status = '6' AND b.id_company = '$this->id_company'
            //         ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
            //         left JOIN (
            //             SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
            //             INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
            //             WHERE b.i_status IN ('6','11','12','13') AND b.id_company = '$this->id_company'
            //         ) e ON (
            //             e.id_btb = d.id_btb AND d.i_material = e.i_material
            //         )
            //         WHERE a.f_budgeting = 't'  AND a.id_company = '$this->id_company'
            //     ) e ON (e.id_budgeting = b.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
            //     WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm')
            //     AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
            //     AND b.id_supplier NOTNULL
            //     AND a.id_company = '$this->id_company'
            //     GROUP BY 1,2,3,4,5
            //     ORDER BY 5,1,2,3;"
            // );
            $sql = <<<SQL
                        SELECT c.i_material,
                            upper(c.e_material_name) e_material_name,
                            upper(d.e_satuan_name) e_satuan_name,
                            f.i_supplier,
                            f.e_supplier_name,
                            upper(c.e_material_name) e_material_name,
                            upper(d.e_satuan_name) e_satuan_name,
                            sum(b.n_budgeting) n_budgeting_qty,
                            round(sum(b.n_budgeting * (ad.v_price +(ad.v_price * ad.n_ppn)))) n_budgeting_rp,
                            sum(COALESCE(e.n_quantity, 0)) n_realisasi_qty,
                            sum(COALESCE(e.v_total, 0)) n_realisasi_rp
                        FROM tm_budgeting a
                        INNER JOIN tm_budgeting_rp ac ON ac.id_referensi = a.id
                        INNER JOIN tm_budgeting_rp_item ad ON ad.id_document = ac.id AND ad.id_referensi = a.id
                        INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
                        INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id AND b.id_material = ad.id_material)
                        INNER JOIN tr_material c ON (c.id = b.id_material)
                        INNER JOIN tr_satuan d ON (
                            d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                        )
                        LEFT JOIN tr_supplier f ON (f.id = COALESCE(b.id_supplier, ad.id_supplier) AND f.id_company = b.id_company)
                        LEFT JOIN (
                            SELECT a.id_budgeting, d.i_material, COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity, COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total, a.id_company
                            FROM tm_pp a
                            INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                            INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
                            INNER JOIN (
                                SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
                                FROM tm_btb_item a
                                INNER JOIN tm_btb b ON (b.id = a.id_btb)
                                WHERE b.i_status = '6' AND b.id_company = $this->id_company
                            ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
                            left JOIN (
                                SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
                                INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
                                WHERE b.i_status IN ('6','11','12','13') AND b.id_company = $this->id_company
                            ) e ON (
                                e.id_btb = d.id_btb AND d.i_material = e.i_material
                            )
                            WHERE a.f_budgeting = 't'  AND a.id_company = $this->id_company
                        ) e ON (e.id_budgeting = ad.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
                        WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm') AND a.i_status = '6'
                        AND COALESCE(b.id_supplier, ad.id_supplier) NOTNULL
                        AND a.id_company = $this->id_company
                        GROUP BY 1,2,3,4,5
                        ORDER BY 5, 1,2,3
                SQL;

            return $this->db->query($sql);
        }
    }

    public function get_budgeting_rupiah_persupplier_peritem($date_from, $date_to, $i_supplier, $type, $i_status = '6')
    {
        if ($type == 'per_supplier') {
            return $this->db->query(
                "SELECT a.d_document, a.i_document, f.i_supplier, f.e_supplier_name,
                    sum(b.n_budgeting) n_budgeting_qty, sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn))) n_budgeting_rp
                FROM
                tm_budgeting_rp a
                INNER JOIN tm_budgeting_rp_item b ON (b.id_document = a.id)
                INNER JOIN tr_material c ON (c.id = b.id_material)
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                )
                LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
                WHERE
                a.d_document BETWEEN '$date_from' AND '$date_to'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND b.id_supplier NOTNULL
                AND a.id_company = '$this->id_company'
                GROUP BY 1,2,3,4
                ORDER BY 1,2;"
            );
        } else {
            return $this->db->query(
                "SELECT a.d_document, a.i_document, c.i_material, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name, f.i_supplier, f.e_supplier_name,
                    sum(b.n_budgeting) n_budgeting_qty, sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn))) n_budgeting_rp
                FROM
                tm_budgeting_rp a
                INNER JOIN tm_budgeting_rp_item b ON (b.id_document = a.id)
                INNER JOIN tr_material c ON (c.id = b.id_material)
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                )
                LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
                WHERE
                a.d_document BETWEEN '$date_from' AND '$date_to'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND b.id_supplier NOTNULL
                AND a.id_company = '$this->id_company'
                GROUP BY 1,2,3,4,5,6,7
                ORDER BY 1,2,3;"
            );
        }
    }

    public function get_budgeting_dibatalkan($date_from, $date_to, $i_supplier, $type)
    {
        return $this->db->query(
            "SELECT a.d_document, a.i_document, c.i_material, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name, f.i_supplier, f.e_supplier_name,
                sum(b.n_budgeting) n_budgeting_qty, sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn))) n_budgeting_rp
            FROM
            tm_budgeting a
            INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id)
            INNER JOIN tr_material c ON (c.id = b.id_material)
            INNER JOIN tr_satuan d ON (
                d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
            )
            LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
            WHERE
            a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status = '9' AND b.id_supplier NOTNULL
            AND a.id_company = '$this->id_company'
            GROUP BY 1,2,3,4,5,6,7
            ORDER BY 1,2,3;"
        );
    }

    public function data($search, $offset, $limit, $date_from, $date_to, $i_supplier, $laporan, $type, $no_limit = true, $i_status = '6')
    {
        $where = '';
        $like = '';
        $and = '';
        $or = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        if ($laporan == 'exp_pembelian') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%' OR
                    a.i_supplier ILIKE '%$search%' OR
                    a.e_supplier_name ILIKE '%$search%' OR
                    i_sj_supplier ILIKE '%$search%' OR
                    i_faktur_supplier ILIKE '%$search%'
                ) ";
            }

            // query backup
            // return $this->db->query("SELECT
            //     *,
            //     total dpp,
            //     (total * ppn) ppn
            // FROM
            //     (
            //     SELECT DISTINCT
            //         a.i_supplier,
            //         upper(a.e_supplier_name) e_supplier_name,
            //         i_sj_supplier,
            //         d_sj_supplier,
            //         i_faktur_supplier,
            //         d_faktur_supplier,
            //         b.i_material,
            //         c.e_material_name,
            //         c.i_kode_group_barang,
            //         e.i_coa,
            //         e.e_nama_kelompok ,
            //         f.e_type_name,
            //         CASE
            //             WHEN n.v_price_manual ISNULL THEN bc.v_price
            //             ELSE n.v_price_manual
            //         END v_price,
            //         CASE
            //             WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
            //             WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
            //             ELSE b.n_quantity
            //         END n_quantity,
            //         /* (b.n_quantity + b.n_toleransi) n_quantity, */
            //         d.e_satuan_name,
            //         (CASE
            //             WHEN n.v_price_manual ISNULL THEN bc.v_price
            //             ELSE n.v_price_manual
            //         END) * (CASE
            //             WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
            //             WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
            //             ELSE b.n_quantity
            //         END) total,
            //         '0' discount,
            //         SUM(
            //         (CASE WHEN n.v_price_manual ISNULL THEN bc.v_price ELSE n.v_price_manual END) * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi) WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi) ELSE b.n_quantity END) * (bc.n_ppn + 100) / 100) OVER ( PARTITION BY a.i_sj_supplier,
            //         -- d_sj_supplier,
            //         a.i_supplier
            //     ORDER BY
            //         i_sj_supplier,
            //         d_sj_supplier,
            //         a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) hutang_dagang,
            //         (bc.n_ppn + 100) / 100 AS n_dpp,
            //         bc.n_ppn / 100 ppn
            //     FROM
            //         tm_btb a
            //     INNER JOIN tm_btb_item b ON
            //         (b.id_btb = a.id)
            //     INNER JOIN tm_opbb_item bc ON
            //         (bc.id_op = b.id_op
            //             AND b.i_material = bc.i_material
            //             AND bc.id_company = b.id_company)
            //     INNER JOIN tm_opbb cc ON
            //         (cc.id = bc.id_op)
            //     INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
            //     INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
            //     LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
            //     left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
            //     LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material)
            //     LEFT JOIN tm_notabtb mm ON (n.id_nota = mm.id)
            //     WHERE
            //         a.i_status = '6'
            //         AND a.id_company = '$this->id_company'
            //         AND lower(cc.jenis_pembelian) = lower(trim('$type'))
            //         AND a.d_btb BETWEEN '$date_from' AND '$date_to'
            //         AND (mm.i_status is null or mm.i_status in ('1','2','11','12','13')) $where $like
            //     ORDER BY
            //         i_sj_supplier,
            //         d_sj_supplier,
            //         a.i_supplier) x $paginate;
            //     ");

            // query penyesuaian dengan tirai, 2 item sama dalam 1 dokumen
            $sql = <<<SQL
                SELECT DISTINCT
                    a.i_supplier,
                    upper(a.e_supplier_name) e_supplier_name,
                    i_sj_supplier,
                    d_sj_supplier,
                    i_faktur_supplier,
                    d_faktur_supplier,
                    b.i_material,
                    c.e_material_name,
                    c.i_kode_group_barang,
                    e.i_coa,
                    e.e_nama_kelompok,
                    f.e_type_name,
                    CASE
                        WHEN n.v_price_manual ISNULL THEN b.v_price
                        ELSE n.v_price_manual
                    END v_price,
                    CASE
                        WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                        ELSE b.n_quantity
                    END n_quantity,
                    d.e_satuan_name,
                    COALESCE (
                        CASE
                            WHEN b.e_operator = '/' THEN COALESCE(n.v_price_manual, b.v_price) / NULLIF (b.n_faktor,0)
                            ELSE COALESCE(n.v_price_manual, b.v_price) * NULLIF (b.n_faktor,0)
                        END
                    ,0) AS v_price_konversi,
                    CASE
                    WHEN b.e_operator = '/' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor
                    /*WHEN b.e_operator = '*' THEN (b.n_quantity + b.n_toleransi) * b.n_faktor*/
                    ELSE (b.n_quantity + b.n_toleransi) / NULLIF (b.n_faktor,0)
                    END AS n_quantity_konversi,
                    dd.e_satuan_name AS e_satuan_name_konversi,
                    (CASE
                        WHEN n.v_price_manual ISNULL THEN b.v_price
                        ELSE n.v_price_manual
                    END)
                    * (CASE
                            WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                            WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                            ELSE b.n_quantity
                        END
                        ) total,
                    /* COALESCE (mm.v_total_diskon, 0) discount,*/
                    COALESCE (n.v_total_diskon, 0) discount,
                    /*SUM(
                        (((CASE WHEN n.v_price_manual ISNULL THEN b.v_price ELSE n.v_price_manual END)
                        * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                            WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                            ELSE b.n_quantity END) )
                        - COALESCE (mm.v_total_diskon, 0))
                        * (COALESCE (t.n_tax, 0) + 100) / 100
                    ) OVER (
                        PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                        ) hutang_dagang,*/
                    SUM(COALESCE(n.v_total, 0)) OVER (
                        PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                        ) hutang_dagang,
                    (COALESCE (t.n_tax, 0) + 100) / 100 AS n_dpp,
                    (COALESCE (t.n_tax, 0) / 100) ppn,
                    s.f_pkp,
                    COALESCE (
                        (CASE
                            WHEN n.v_price_manual ISNULL THEN b.v_price
                            ELSE n.v_price_manual
                        END) * (
                                CASE
                                    WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                    ELSE b.n_quantity
                                END
                        ) - COALESCE (mm.v_total_diskon, 0),
                        n.v_dpp
                    )
                    AS dpp,
                    n.v_ppn AS ppn,
                    case when cc.f_pkp = 't' then 'PKP' else 'Non PKP' end as status_pkp,
                    n.v_total
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                INNER JOIN tm_opbb cc ON (cc.id = b.id_op)
                INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
                LEFT JOIN tr_satuan dd ON (dd.i_satuan_code = COALESCE(b.i_satuan_code_konversi, b.i_satuan_code) AND b.id_company = dd.id_company)
                LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
                left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
                LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material AND n.n_quantity_btb = b.n_quantity)
                INNER JOIN tm_notabtb mm ON (n.id_nota = mm.id)
                INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                LEFT JOIN public.tr_tax_amount t ON t.f_active = 't' AND cc.f_pkp = 't' AND a.d_btb BETWEEN t.d_start AND t.d_finish
                WHERE a.i_status = '6'
                    AND a.id_company = '$this->id_company'
                    /* AND lower(cc.jenis_pembelian) = lower(trim('$type')) */
                    AND s.jenis_pembelian = lower(trim('$type'))
                    AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to'
                    /* AND (mm.i_status is null or mm.i_status in ('1','2','11','12','13'))*/
                    AND mm.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                    $where $like
                ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier
                $paginate;
            SQL;

            return $this->db->query($sql);
        } elseif ($laporan == 'exp_kartu') {
            if ($i_supplier != '0') {
                $where = " AND i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    b.i_faktur_supplier ILIKE '%$search%' OR
                    b.i_nota ILIKE '%$search%' OR
                    b.e_supplier_name ILIKE '%$search%'
                ) ";
            }
            /* return $this->db->query("SELECT *,
            SUM(v_total - COALESCE (v_total_bayar,0)) OVER ( PARTITION BY e_supplier_name
                ORDER BY
                    e_supplier_name, d_nota ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) saldo_akhir
            FROM (
                SELECT DISTINCT
                    b.e_supplier_name,
                    b.i_nota,
                    b.d_nota,
                    b.d_faktur_supplier,
                    b.i_faktur_supplier faktur_sj,
                    b.v_total,
                    COALESCE (v_total_bayar,0) AS v_total_bayar
                FROM
                    tm_notabtb_item a
                INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
                LEFT JOIN (
                    SELECT a.id_nota, sum(a.v_jumlah) AS v_total_bayar
                    FROM tm_alokasi_hutang_item a
                    INNER JOIN tm_alokasi_hutang b ON (b.i_alokasi = a.i_alokasi)
                    WHERE b.i_status = '6' AND d_alokasi BETWEEN '$date_from' AND '$date_to' AND b.id_company = '$this->id_company'
                    GROUP BY 1
                ) c ON (c.id_nota = b.id)
                WHERE b.i_status IN ('6', '11', '12', '13')
                AND b.d_nota BETWEEN '$date_from' AND '$date_to'
                AND b.id_company = '$this->id_company' $where $like
                ORDER BY e_supplier_name, d_nota
            ) x $paginate"); */

            $dfrom         = date('Y-m-d', strtotime($date_from));
            $dto           = date('Y-m-d', strtotime($date_to));
            $jangka_awal   = date('Y-m-01', strtotime($dfrom));
            $jangka_akhir  = date('Y-m-d', strtotime("$dfrom -1 days"));
            if ($jangka_awal == $dfrom) {
                $jangka_awal = '9999-01-01';
                $jangka_akhir = '9999-01-31';
            }
            $periode = date('Ym', strtotime($dfrom));
            return $this->db->query(
                "SELECT *, v_nota + v_pembelian_lain + v_pembelian_makloon AS v_pembelian_all FROM (SELECT b.e_supplier_name, i_faktur_supplier, c.d_faktur_supplier d_faktur_supplier,
                    a.*, SUM((v_saldo_awal + v_nota + v_pembelian_lain + v_pembelian_makloon) - (v_retur + v_alokasi + v_credit_note + a.v_pembulatan + v_alokasi_pph)) OVER ( PARTITION BY b.e_supplier_name
                    ORDER BY b.e_supplier_name, d_faktur_supplier, c.i_faktur_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) belance
                FROM f_mutasi_hutang_nota('$this->id_company', '$periode', '$jangka_awal', '$jangka_akhir', '$dfrom', '$dto') a
                INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
                LEFT JOIN (
                            SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_notabtb' AS table_ref
                            FROM tm_notabtb
                            WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                            UNION ALL
                            SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_panel' AS table_ref
                            FROM tm_faktur_makloon_panel
                            WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                            UNION ALL
                            SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_material' AS table_ref
                            FROM tm_faktur_makloon_material
                            WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                            UNION ALL
                            SELECT id, i_faktur_supplier, d_faktur_supplier, 'tm_faktur_makloon_barang_jadi' AS table_ref
                            FROM tm_faktur_makloon_barang_jadi
                            WHERE id_company = $this->id_company AND i_status IN ('6', '12', '11', '13')
                        ) c ON c.id = a.id_nota AND c.table_ref = a.table_ref
                ) as x
                WHERE (x.i_faktur_supplier ILIKE '%$search%' OR x.e_supplier_name ILIKE '%$search%' )
                $where
                $paginate"
            );
        } elseif ($laporan == 'exp_opname') {
            if ($i_supplier != '0') {
                $where = " AND i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    i_faktur_supplier ILIKE '%$search%' OR
                    i_nota ILIKE '%$search%' OR
                    e_supplier_name ILIKE '%$search%' OR
                    i_supplier ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("SELECT * FROM (
                SELECT DISTINCT
                    a.d_nota,
                    a.i_nota,
                    a.n_top ||' Hari' n_top,
                    a.i_faktur_supplier,
                    a.d_faktur_supplier,
                    a.d_jatuh_tempo,
                    a.i_supplier,
                    a.e_supplier_name,
                    e.e_supplier_group_name,
                    a.v_total v_sisa,
                    string_agg(c.i_sj_supplier,', ') AS i_sj_supplier,
                    string_agg(c.d_sj_supplier::varchar,', ') AS d_sj_supplier
                FROM
                    tm_notabtb a
                INNER JOIN (
                    SELECT
                        DISTINCT id_btb,
                        id_nota
                    FROM
                        tm_notabtb_item) b ON
                    (b.id_nota = a.id)
                INNER JOIN tm_btb c ON
                    (c.id = b.id_btb AND c.i_status = '6')
                INNER JOIN tr_supplier d ON
                    (d.i_supplier = a.i_supplier
                        AND a.id_company = d.id_company)
                INNER JOIN tr_supplier_group e ON
                    (e.i_supplier_group = d.i_supplier_group
                        AND d.id_company = e.id_company)
                WHERE
                    a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                    AND a.d_nota BETWEEN '$date_from' AND '$date_to'
                    AND a.id_company = '$this->id_company'
                GROUP BY 1,2,3,4,5,6,7,8,9,10
                /*ORDER BY a.e_supplier_name,d_faktur_supplier*/
                UNION ALL
                /* makloon panel */
                SELECT
                    a.d_document, a.i_document, p.n_supplier_toplength ||' Hari' n_top,
                    a.i_faktur_supplier, a.d_faktur_supplier, a.d_jatuh_tempo,
                    p.i_supplier, p.e_supplier_name, q.e_supplier_group_name,
                    a.v_total_netto v_sisa,
                    string_agg(a.i_faktur_supplier,', ') AS i_sj_supplier,
                    string_agg(a.d_faktur_supplier::varchar,', ') AS d_sj_supplier
                FROM tm_faktur_makloon_panel a
                INNER JOIN tr_supplier p ON p.id = a.id_supplier
                INNER JOIN tr_supplier_group q ON q.i_supplier_group = p.i_supplier_group AND q.id_company = p.id_company
                WHERE a.id_company = '$this->id_company'
                    AND a.d_document  BETWEEN '$date_from' AND '$date_to'
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                GROUP BY 1,2,3,4,5,6,7,8,9,10
                UNION ALL
                /**makloon material */
                SELECT a.d_document, a.i_document, p.n_supplier_toplength ||' Hari' n_top,
                        a.i_faktur_supplier, a.d_faktur_supplier, a.d_jatuh_tempo,
                        p.i_supplier, p.e_supplier_name, q.e_supplier_group_name,
                        a.v_total_netto v_sisa,
                        string_agg(a.i_faktur_supplier,', ') AS i_sj_supplier,
                        string_agg(a.d_faktur_supplier::varchar,', ') AS d_sj_supplier
                FROM tm_faktur_makloon_material a
                INNER JOIN tr_supplier p ON p.id = a.id_supplier
                INNER JOIN tr_supplier_group q ON q.i_supplier_group = p.i_supplier_group AND q.id_company = p.id_company
                WHERE a.id_company = '$this->id_company'
                    AND a.d_document BETWEEN '$date_from' AND '$date_to'
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                GROUP BY 1,2,3,4,5,6,7,8,9,10
                UNION ALL
                SELECT a.d_document, a.i_document, p.n_supplier_toplength ||' Hari' n_top,
                        a.i_faktur_supplier, a.d_faktur_supplier, a.d_jatuh_tempo,
                        p.i_supplier, p.e_supplier_name, q.e_supplier_group_name,
                        a.v_total_netto v_sisa,
                        string_agg(a.i_faktur_supplier,', ') AS i_sj_supplier,
                        string_agg(a.d_faktur_supplier::varchar,', ') AS d_sj_supplier
                FROM tm_faktur_makloon_barang_jadi a
                INNER JOIN tr_supplier p ON p.id = a.id_supplier
                INNER JOIN tr_supplier_group q ON q.i_supplier_group = p.i_supplier_group AND q.id_company = p.id_company
                WHERE a.id_company = '$this->id_company'
                    AND a.d_document BETWEEN '$date_from' AND '$date_to'
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                GROUP BY 1,2,3,4,5,6,7,8,9,10
                )x WHERE TRUE $where $like ORDER BY e_supplier_name, d_faktur_supplier $paginate;
            ");
        } elseif ($laporan == 'exp_rekapitulasi') {
            $id_company = $this->id_company;
            $dfrom         = date('Y-m-d', strtotime($date_from));
            $dto           = date('Y-m-d', strtotime($date_to));
            $jangka_awal   = date('Y-m-01', strtotime($dfrom));
            $jangka_akhir  = date('Y-m-d', strtotime("$dfrom -1 days"));
            if ($jangka_awal == $dfrom) {
                $jangka_awal = '9999-01-01';
                $jangka_akhir = '9999-01-31';
            }
            $periode = date('Ym', strtotime($dfrom));

            if ($i_supplier != '0') {
                $where = " AND b.i_supplier = '$i_supplier' ";
            }

            return $this->db->query(
                "SELECT b.i_supplier, b.e_supplier_name, a.v_saldo_awal as saldo_awal,
                v_nota as pembelian, v_pembelian_lain as pembelian_lain, v_pembelian_makloon as pembelian_makloon,
                v_retur as retur, v_alokasi as pelunasan, v_credit_note as cn, v_pembulatan as pembulatan, v_alokasi_pph as alokasi_pph,
                v_saldo_akhir as saldo_akhir
                FROM f_mutasi_hutang($id_company, '$periode', '$jangka_awal', '$jangka_akhir', '$dfrom', '$dto', $i_supplier, '$i_status') a /* update f_mutasi_hutang_jangka */
                INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
                WHERE (
                    b.e_supplier_name ILIKE '%$search%' OR
                    b.i_supplier ILIKE '%$search%'
                ) $where
                ORDER BY 2
                $paginate;"
            );
        } elseif ($laporan == 'exp_buku') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    a.e_supplier_name ILIKE '%$search%' OR
                    a.i_supplier ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("SELECT
                e_supplier_name,
                '' coa,
                sum(v_total) ap,
                sum(v_dpp) dpp,
                sum(v_ppn) ppn,
                0 retur,
                0 pph21,
                0 pph23,
                0 skb,
                sum(v_total) total_hutang
            FROM
                tm_notabtb a
            WHERE
                a.id_company = '$this->id_company'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                AND a.d_nota BETWEEN '$date_from' AND '$date_to'
                $where $like
            GROUP BY
                1
            ORDER BY 1 $paginate;");
        } elseif ($laporan == 'exp_opvsbtb') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    a.e_supplier_name ILIKE '%$search%' OR
                    a.i_supplier ILIKE '%$search%' OR
                    d.i_material ILIKE '%$search%' OR
                    pp.i_pp ILIKE '%$search%' OR
                    a.i_op ILIKE '%$search%' OR
                    i_btb ILIKE '%$search%' OR
                    i_sj_supplier ILIKE '%$search%' OR
                    d.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "WITH BTB AS (
                    SELECT id_pp, id_op, i_material, b.i_supplier, sum(n_quantity) n_quantity, sum(n_toleransi) n_toleransi,
                    string_agg(DISTINCT b.i_btb,', ' ORDER BY b.i_btb) AS i_btb, string_agg(DISTINCT b.d_btb::varchar,', ' ORDER BY b.d_btb::varchar) AS d_btb,
                    string_agg(DISTINCT b.i_sj_supplier,', ' ORDER BY b.i_sj_supplier) AS i_sj_supplier, string_agg(DISTINCT b.d_sj_supplier::varchar,', ' ORDER BY b.d_sj_supplier::varchar) AS d_sj_supplier
                    FROM tm_btb_item a
                    INNER JOIN tm_btb b ON (b.id = a.id_btb)
                    WHERE b.id_company = '$this->id_company' AND b.i_status IN ('1','2','3','6')
                    GROUP BY 1,2,3,4
                )
                SELECT
                    pp.i_pp, pp.d_pp, a.d_op, a.i_op, a.i_supplier, c.e_supplier_name, a.e_remark,
                    d.i_material, trim(upper(d.e_material_name)) e_material_name, upper(g.e_nama_group_barang) e_nama_group_barang, upper(trim(e.e_satuan_name)) e_satuan_name,
                    b.n_quantity, COALESCE (f.n_quantity,0) n_quantity_sj, b.n_quantity - COALESCE (f.n_quantity,0) n_quantity_sisa,
                    coalesce(f.n_toleransi,0) n_toleransi, i_btb, d_btb, i_sj_supplier, d_sj_supplier
                FROM tm_opbb a
                INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                LEFT JOIN tm_pp pp ON (pp.id = b.id_pp AND pp.i_status = '6' AND pp.id_company = a.id_company)
                INNER JOIN tr_supplier c ON (
                    c.i_supplier = a.i_supplier AND a.id_company = c.id_company
                )
                INNER JOIN tr_material d ON (
                    d.i_material = b.i_material AND b.id_company = d.id_company
                )
                INNER JOIN tr_satuan e ON (
                    e.i_satuan_code = b.i_satuan_code_beli AND b.id_company = e.id_company
                )
                LEFT JOIN BTB f ON (f.id_op = b.id_op AND f.id_pp = b.id_pp AND b.i_material = f.i_material AND a.i_supplier = f.i_supplier)
                LEFT JOIN tr_group_barang g ON (
                    g.i_kode_group_barang = d.i_kode_group_barang and g.id_company = d.id_company
                )
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                AND a.id_company = '$this->id_company'
                AND a.d_op BETWEEN '$date_from' AND '$date_to' $where $like
                ORDER BY c.e_supplier_name, a.d_op, a.i_op $paginate;"
            );
        } elseif ($laporan == 'exp_omvsbtm') {

            if ($i_supplier != '0') {
                $where = " AND i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    i_document_btm ILIKE '%$search%' OR
                    i_document_om ILIKE '%$search%' OR
                    i_document_sj ILIKE '%$search%' OR
                    e_supplier_name ILIKE '%$search%' OR
                    i_supplier ILIKE '%$search%' OR
                    i_product_base ILIKE '%$search%' OR
                    e_product_basename ILIKE '%$search%'
                ) ";
            }

            $sql = "WITH cte AS (
                    SELECT
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    FROM tm_order_makloon_barang_jadi a
                    INNER JOIN tm_order_makloon_barang_jadi_item b ON (b.id_document = a.id)
                    INNER JOIN tr_product_base c ON (c.id = b.id_product_base)
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    INNER JOIN tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    LEFT JOIN tr_satuan e on c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company
                    LEFT JOIN tr_supplier f on a.id_supplier = f.id
                    LEFT JOIN (
                        SELECT a.d_document, a.i_document, a.i_document_om, c.i_keluar_jahit AS i_document_sj, c.d_keluar_jahit::varchar AS d_document_sj, a.id_company, b.id_product, sum(b.n_quantity) as n_quantity
                        FROM tm_masuk_qc a
                        INNER JOIN tm_masuk_qc_item b ON (b.id_document = a.id)
                        INNER JOIN tm_keluar_jahit c ON (c.id = a.id_reff)
                        WHERE a.id_company = '$this->id_company' AND a.i_status = '6'
                        group by 1,2,3,4,5,6,7
                    ) x ON (x.i_document_om = a.i_document AND a.id_company = x.id_company and x.id_product = b.id_product_base AND a.table_name = 'tm_keluar_pengadaan')
                    WHERE a.id_company = $this->id_company AND table_name = 'tm_keluar_pengadaan' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, '' AS d_document_sj, b.id_product, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloon_packing a
                        inner join tm_masuk_makloon_packing_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_product = b.id_product_base and a.table_name = 'tm_keluar_makloon_packing')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_packing' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select a.i_document_om, a.d_document, a.i_document, c.i_keluar_qc AS i_document_sj, c.d_keluar_qc::varchar AS d_document_sj, b.id_product_base, sum(b.n_quantity) as n_quantity
                        from tm_masuk_gudang_jadi a
                        inner join tm_masuk_gudang_jadi_item b on a.id = b.id_document
                        INNER JOIN tm_keluar_qc c ON (c.id = a.id_document_reff)
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.i_document_om = a.i_document and x.id_product_base = b.id_product_base and a.table_name = 'tm_keluar_qc')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_qc' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, '' AS d_document_sj, b.id_product, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloon_packing a
                        inner join tm_masuk_makloon_packing_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_product = b.id_product_base and a.table_name = 'tm_keluar_makloon_packing')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_packing' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    UNION ALL
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_material as i_product_base,
                        c.e_material_name as e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        '-' AS e_color_name,
                        '-' AS e_size_name
                    from tm_order_makloon_material a
                    inner join tm_order_makloon_material_item b on a.id = b.id_document
                    inner join tr_material c on c.id = b.id_material
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on a.id_supplier = f.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, a.d_supplier::varchar AS d_document_sj, b.id_material, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloon a
                        inner join tm_masuk_makloon_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_material = b.id_material and a.table_name = 'tm_keluar_makloon')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18
                    UNION ALL

                    /* JASA MAKLOON UNIT */

                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        concat(c.i_product_base,mm.i_kode_jasa) AS i_product_base,
                        concat(upper(mm.e_nama_jasa),' ', c.e_product_basename) as e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    from tm_order_makloon_barang_jadi a
                    INNER JOIN tm_sj_keluar_makloon_jasa ab ON (ab.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa')
                    inner join tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    inner join tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    LEFT JOIN tr_size ccc ON (ccc.id = c.id_size)
                    inner join tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    left join tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    left join tr_supplier f on COALESCE(a.id_supplier,ab.id_supplier) = f.id
                    LEFT JOIN tr_type_makloon m ON (m.id = a.id_type_makloon)
                    LEFT JOIN tr_type_makloon_base mm ON (mm.id = m.id_type_makloon_base)
                    left join (
                        select a.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, d_document_supplier AS d_document_sj, b.id_product, sum(b.n_quantity) as n_quantity
                        from tm_sj_masuk_makloon_jasa a
                        inner join tm_sj_masuk_makloon_jasa_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_product = b.id_product_base and a.table_name = 'tm_sj_keluar_makloon_jasa')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_sj_keluar_makloon_jasa' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20

                    UNION ALL
                    /*
                    select
                        a.d_document as d_document_om,
                        a.i_document as i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        g.i_supplier,
                        g.e_supplier_name,
                        c.i_panel as i_product_base,
                        c.bagian as e_product_basename,
                        e.e_nama_group_barang,
                        f.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity as qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status
                    from tm_order_makloon_panel a
                    inner join tm_order_makloon_panel_item b on a.id = b.id_document
                    inner join tm_panel_item c on c.id = b.id_panel_item
                    inner join tr_product_wip d on c.id_product_wip = d.id
                    inner join tr_group_barang e on (d.i_kode_group_barang = e.i_kode_group_barang and d.id_company = e.id_company)
                    left join tr_satuan f on (d.i_satuan_code = f.i_satuan_code and d.id_company = f.id_company)
                    left join tr_supplier g on a.id_supplier = g.id
                    left join (
                        select b.id_document_reff as id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, a.d_supplier::varchar AS d_document_sj, b.id_panel_item, sum(b.n_quantity) as n_quantity
                        from tm_masuk_makloonqcset a
                        inner join tm_masuk_makloonqcset_item b on a.id = b.id_document
                        where a.id_company = '$this->id_company' and a.i_status = '6'
                        group by 1,2,3,4,5,6
                    ) x on (x.id = a.id_document_ref and x.id_panel_item = b.id_panel_item and a.table_name = 'tm_keluar_makloon_qcset_new')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_qcset_new'
                    */
                    SELECT
                        a.d_document AS d_document_om,
                        a.i_document AS i_document_om,
                        string_agg(DISTINCT x.d_document::varchar,', ') as d_document_btm,
                        string_agg(DISTINCT x.i_document,', ') as i_document_btm,
                        string_agg(DISTINCT x.d_document_sj::varchar, ', ') as d_document_sj,
                        string_agg(DISTINCT x.i_document_sj,', ') as i_document_sj,
                        f.i_supplier,
                        f.e_supplier_name,
                        c.i_product_base,
                        c.e_product_basename,
                        d.e_nama_group_barang,
                        e.e_satuan_name,
                        b.v_price_manual,
                        b.n_quantity AS qty_om,
                        sum(coalesce(x.n_quantity, 0)) as qty_btm,
                        b.n_quantity - sum(coalesce(x.n_quantity,0)) as sisa_om,
                        a.id_company,
                        a.i_status,
                        cc.e_color_name,
                        ccc.e_size_name
                    FROM tm_order_makloon_barang_jadi a
                    INNER JOIN tm_order_makloon_barang_jadi_item b on a.id = b.id_document
                    INNER JOIN tr_product_base c on c.id = b.id_product_base
                    INNER JOIN tr_color cc on (cc.i_color = c.i_color AND c.id_company = cc.id_company)
                    INNER JOIN tr_size ccc ON (ccc.id = c.id_size)
                    INNER JOIN tr_group_barang d on (c.i_kode_group_barang = d.i_kode_group_barang and c.id_company = d.id_company)
                    INNER JOIN tr_satuan e on (c.i_satuan_code = e.i_satuan_code and c.id_company = e.id_company)
                    INNER JOIN tr_supplier f on a.id_supplier = f.id
                    LEFT JOIN (
                        SELECT b.id_document_reff AS id, a.d_document, a.i_document, a.i_document_supplier AS i_document_sj, a.d_supplier::varchar AS d_document_sj, d.id_product_base,
                            ROUND(
                                sum(
                                    DISTINCT b.n_quantity::numeric/
                                        CASE WHEN c.n_qty_penyusun::int = 0 THEN 1 ELSE c.n_qty_penyusun END
                                )
                            , 2) AS n_quantity
                        FROM tm_masuk_makloonqcset a
                        INNER JOIN tm_masuk_makloonqcset_item b ON a.id = b.id_document
                        INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                        INNER JOIN tr_product_wip d ON d.id = c.id_product_wip
                        WHERE a.id_company = '$this->id_company' and a.i_status = '6'
                        GROUP BY 1,2,3,4,5,6
                        ORDER BY 1 DESC
                    ) x on (x.id = a.id_document_ref and x.id_product_base = c.id and a.table_name = 'tm_keluar_makloon_qcset_new')
                    where a.id_company = '$this->id_company' and a.table_name = 'tm_keluar_makloon_qcset_new' and a.i_status NOT IN ('5','4','9')
                    GROUP BY 1,2,7,8,9,10,11,12,13,14,17,18,19,20
                    ORDER BY i_document_om DESC
                )
                SELECT DISTINCT *, '' AS e_remark FROM cte
                WHERE i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                AND id_company = '$this->id_company'
                AND d_document_om BETWEEN '$date_from' AND '$date_to' $where $like
                ORDER BY i_supplier, d_document_om, i_document_om ASC
                $paginate
            ";

            return $this->db->query($sql);
        } elseif ($laporan == 'exp_btb_faktur') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT i.i_op, i.d_op, a.d_btb, a.i_btb, a.i_sj_supplier, a.i_supplier, e.e_supplier_name, f.i_nota, f.d_nota,
                    c.i_material, c.e_material_name, g.e_nama_group_barang, d.e_satuan_name,
                    sum(b.n_quantity) n_quantity_btb, sum(f.n_quantity) n_quantity_nota,
                    COALESCE (sum(f.v_price), sum(h.v_price)) v_price,
                    COALESCE (sum(h.v_price * h.n_quantity), 0) v_dpp,
                    COALESCE (sum((h.v_price_ppn - h.v_price) * h.n_quantity), 0) v_ppn,
                    COALESCE (sum(h.v_price_ppn * h.n_quantity), 0) v_total
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                LEFT JOIN (
                    SELECT a.i_faktur_supplier AS i_nota, a.d_faktur_supplier AS d_nota, b.id_btb, b.i_material, a.i_supplier, a.id_company,
                        sum(b.n_quantity) n_quantity, sum(b.v_price) v_price/*, sum(b.v_dpp) v_dpp, sum(b.v_ppn) v_ppn, sum(b.v_total) v_total*/
                    FROM tm_notabtb a
                    INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
                    WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                    AND a.id_company = '$this->id_company'
                    GROUP BY 1,2,3,4,5,6
                ) f ON (f.id_btb = b.id_btb AND b.i_material = f.i_material AND f.id_company = b.id_company AND a.i_supplier = f.i_supplier)
                LEFT JOIN tr_group_barang g ON (
                    g.i_kode_group_barang = c.i_kode_group_barang and g.id_company = c.id_company
                )
                LEFT JOIN tm_opbb_item h ON h.id_op = b.id_op AND h.i_material = b.i_material AND h.id_pp = b.id_pp
                LEFT JOIN tm_opbb i ON i.id = h.id_op
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                AND a.d_btb BETWEEN '$date_from' AND '$date_to'
                AND a.id_company = '$this->id_company' $where $like
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
                ORDER BY 5,1,2,4,6 $paginate;
                "
            );
        } elseif ($laporan == 'exp_rekap_supplier') {
            $where_and = '';
            if ($i_supplier != '0') {
                $where_and = " AND a.i_supplier = '$i_supplier' ";
            }

            $where_like = '';
            if (strlen($search) > 0) {
                $where_like = "AND (
                    b.e_supplier_name ILIKE '%$search%' OR
                    b.i_supplier ILIKE '%$search%'
                ) ";
            }
            // return $this->db->query(
            //     "SELECT a.i_supplier, b.e_supplier_name, c.e_supplier_group_name, sum(a.v_dpp) v_dpp, sum(a.v_ppn) v_ppn, sum(a.v_total) v_total
            //     FROM tm_notabtb a
            //     INNER JOIN tr_supplier b ON (
            //         b.i_supplier = a.i_supplier AND a.id_company = b.id_company
            //     )
            //     INNER JOIN tr_supplier_group c ON (
            //         c.i_supplier_group = b.i_supplier_group AND b.id_company = c.id_company
            //     )
            //     WHERE a.i_status IN ('11','12','13')
            //     AND a.id_company = '$this->id_company' AND d_nota BETWEEN '$date_from' AND '$date_to'
            //     $where $like
            //     GROUP BY 1,2,3
            //     ORDER BY 3,2 $paginate"
            // );

            /* source get_laporan_pembelian_credit */
            $type = 'credit';
            $sql_credit = <<<SQL
                            SELECT DISTINCT
                                a.i_supplier,
                                upper(a.e_supplier_name) e_supplier_name,
                                i_sj_supplier,
                                d_sj_supplier,
                                i_faktur_supplier,
                                d_faktur_supplier,
                                b.i_material,
                                c.e_material_name,
                                c.i_kode_group_barang,
                                e.i_coa,
                                e.e_nama_kelompok,
                                f.e_type_name,
                                CASE
                                    WHEN n.v_price_manual ISNULL THEN b.v_price
                                    ELSE n.v_price_manual
                                END v_price,
                                CASE
                                    WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                    ELSE b.n_quantity
                                END n_quantity,
                                d.e_satuan_name,
                                (CASE
                                    WHEN n.v_price_manual ISNULL THEN b.v_price
                                    ELSE n.v_price_manual
                                END) * (
                                        CASE
                                            WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                            WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                            ELSE b.n_quantity
                                        END
                                ) total,
                                COALESCE (n.v_total_diskon, mm.v_total_diskon) discount,
                                SUM(
                                    COALESCE(n.v_total
                                    ,
                                    (CASE WHEN n.v_price_manual ISNULL THEN b.v_price ELSE n.v_price_manual END)
                                    * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                        ELSE b.n_quantity END)
                                    - COALESCE (mm.v_total_diskon, 0)
                                    * (COALESCE (t.n_tax, 0) + 100) / 100)
                                )
                                OVER (
                                    PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                                ) hutang_dagang,
                                s.f_pkp,
                                COALESCE (
                                    n.v_dpp,
                                    (CASE
                                        WHEN n.v_price_manual ISNULL THEN b.v_price
                                        ELSE n.v_price_manual
                                    END) * (
                                            CASE
                                                WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                                WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                                ELSE b.n_quantity
                                            END
                                    ) - COALESCE (mm.v_total_diskon, 0)
                                )
                                AS dpp,
                                COALESCE (
                                    n.v_ppn,
                                    (
                                        (CASE
                                            WHEN n.v_price_manual ISNULL THEN b.v_price
                                            ELSE n.v_price_manual
                                        END) * (
                                                CASE
                                                    WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                                    ELSE b.n_quantity
                                                END
                                        ) * COALESCE (t.n_tax, 0) / 100)
                                ) AS ppn
                            FROM tm_btb a
                            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                            INNER JOIN tm_opbb cc ON (cc.id = b.id_op)
                            INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                            INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
                            LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
                            left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
                            LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material AND n.n_quantity_btb = b.n_quantity)
                            LEFT JOIN tm_notabtb mm ON (n.id_nota = mm.id)
                            INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                            LEFT JOIN public.tr_tax_amount t ON t.f_active = 't' AND a.d_btb BETWEEN t.d_start AND t.d_finish AND s.f_pkp = 't'
                            WHERE a.i_status = '6'
                                AND a.id_company = '$this->id_company'
                                AND s.jenis_pembelian = lower(trim('$type'))
                                /*AND (mm.i_status is null or mm.i_status in ('1','2','11','12','13'))*/
                                AND (mm.i_status IS NULL OR mm.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[]))
                                AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to'
            SQL;

            /* source get_laporan_pembelian_cash */
            $type = 'cash';
            $sql_cash = <<<SQL
                            SELECT DISTINCT
                                a.i_supplier,
                                upper(a.e_supplier_name) e_supplier_name,
                                i_sj_supplier,
                                d_sj_supplier,
                                i_faktur_supplier,
                                d_faktur_supplier,
                                b.i_material,
                                c.e_material_name,
                                c.i_kode_group_barang,
                                e.i_coa,
                                e.e_nama_kelompok,
                                f.e_type_name,
                                CASE
                                    WHEN n.v_price_manual ISNULL THEN b.v_price
                                    ELSE n.v_price_manual
                                END v_price,
                                CASE
                                    WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                    ELSE b.n_quantity
                                END n_quantity,
                                d.e_satuan_name,
                                (CASE
                                    WHEN n.v_price_manual ISNULL THEN b.v_price
                                    ELSE n.v_price_manual
                                END) * (
                                        CASE
                                            WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                            WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                            ELSE b.n_quantity
                                        END
                                ) total,
                                COALESCE (n.v_total_diskon, mm.v_total_diskon) discount,
                                SUM(
                                    COALESCE(n.v_total
                                    ,
                                    (CASE WHEN n.v_price_manual ISNULL THEN b.v_price ELSE n.v_price_manual END)
                                    * (CASE WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                        WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                        ELSE b.n_quantity END)
                                    - COALESCE (mm.v_total_diskon, 0)
                                    * (COALESCE (t.n_tax, 0) + 100) / 100)
                                )
                                OVER (
                                    PARTITION BY a.i_sj_supplier, a.i_supplier ORDER BY i_sj_supplier, d_sj_supplier, a.i_supplier ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                                ) hutang_dagang,
                                s.f_pkp,
                                COALESCE (
                                    n.v_dpp,
                                    (CASE
                                        WHEN n.v_price_manual ISNULL THEN b.v_price
                                        ELSE n.v_price_manual
                                    END) * (
                                            CASE
                                                WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                                WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                                ELSE b.n_quantity
                                            END
                                    ) - COALESCE (mm.v_total_diskon, 0)
                                )
                                AS dpp,
                                COALESCE (
                                    n.v_ppn,
                                    (
                                        (CASE
                                            WHEN n.v_price_manual ISNULL THEN b.v_price
                                            ELSE n.v_price_manual
                                        END) * (
                                                CASE
                                                    WHEN n.f_toleransi ISNULL THEN (b.n_quantity + b.n_toleransi)
                                                    WHEN n.f_toleransi = 't' THEN (b.n_quantity + b.n_toleransi)
                                                    ELSE b.n_quantity
                                                END
                                        ) * COALESCE (t.n_tax, 0) / 100)
                                ) AS ppn
                            FROM tm_btb a
                            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                            INNER JOIN tm_opbb cc ON (cc.id = b.id_op)
                            INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                            INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
                            LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
                            left join tr_item_type f on (c.i_type_code = f.i_type_code and c.id_company = f.id_company)
                            LEFT JOIN tm_notabtb_item n ON (n.id_btb = b.id_btb AND b.i_material = n.i_material AND n.n_quantity_btb = b.n_quantity)
                            LEFT JOIN tm_notabtb mm ON (n.id_nota = mm.id)
                            INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                            LEFT JOIN public.tr_tax_amount t ON t.f_active = 't' AND s.f_pkp = 't' AND a.d_btb BETWEEN t.d_start AND t.d_finish
                            WHERE a.i_status = '6'
                                AND a.id_company = '$this->id_company'
                                AND s.jenis_pembelian = lower(trim('$type'))
                                /* AND (mm.i_status is null or mm.i_status in ('1','2','11','12','13')) */
                                AND (mm.i_status IS NULL OR mm.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::int[]))
                                AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to'
            SQL;

            $sql = <<<SQL
                WITH CTE AS (
                    $sql_credit
                    UNION ALL
                    $sql_cash
                ),
                CTB AS (
                    SELECT
                        a.i_supplier,
                        b.e_supplier_name,
                        c.e_supplier_group_name,
                        sum(a.dpp) v_dpp,
                        sum(a.ppn) v_ppn,
                        sum(a.dpp) + sum(a.ppn) v_total
                    FROM CTE a
                    INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = $this->id_company
                    LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = $this->id_company
                    WHERE 1=1 $where_and $where_like
                    GROUP BY 1,2,3
                    /*ORDER BY 3, 2 */
                    /** tambahan faktur jasa makloon */
                    UNION ALL
                    SELECT
                        b.i_supplier, b.e_supplier_name, c.e_supplier_group_name, a.v_total_dpp AS v_dpp, a.v_total_ppn AS v_ppn, a.v_total_netto AS v_total
                    FROM tm_faktur_makloon_barang_jadi a
                    LEFT JOIN tr_supplier b ON b.id = a.id_supplier
                    LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = b.id_company
                    WHERE a.id_company = $this->id_company
                        AND a.i_status = '12'
                        AND (lower(trim(b.jenis_pembelian)) = 'credit' OR lower(trim(b.jenis_pembelian)) = 'cash')
                        AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                    UNION ALL
                    SELECT
                        b.i_supplier, b.e_supplier_name, c.e_supplier_group_name, a.v_total_dpp AS v_dpp, a.v_total_ppn AS v_ppn, a.v_total_netto AS v_total
                    FROM tm_faktur_makloon_material a
                    LEFT JOIN tr_supplier b ON b.id = a.id_supplier
                    LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = b.id_company
                    WHERE a.id_company = $this->id_company
                        AND a.i_status = '12'
                        AND (lower(trim(b.jenis_pembelian)) = 'credit' OR lower(trim(b.jenis_pembelian)) = 'cash')
                        AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                    UNION ALL
                    SELECT
                        b.i_supplier, b.e_supplier_name, c.e_supplier_group_name, a.v_total_dpp AS v_dpp, a.v_total_ppn AS v_ppn, a.v_total_netto AS v_total
                    FROM tm_faktur_makloon_panel a
                    LEFT JOIN tr_supplier b ON b.id = a.id_supplier
                    LEFT JOIN tr_supplier_group c ON c.i_supplier_group = b.i_supplier_group AND c.id_company = b.id_company
                    WHERE a.id_company = $this->id_company
                        AND a.i_status = '12'
                        AND (lower(trim(b.jenis_pembelian)) = 'credit' OR lower(trim(b.jenis_pembelian)) = 'cash')
                        AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                )
                SELECT
                    i_supplier,
                    e_supplier_name,
                    e_supplier_group_name,
                    sum(v_dpp) v_dpp,
                    sum(v_ppn) v_ppn,
                    sum(v_dpp) + sum(v_ppn) v_total
                FROM CTB
                GROUP BY 1,2,3
                ORDER BY 3, 2 ASC
            SQL;

            return $this->db->query($sql);
        } elseif ($laporan == 'exp_btb_dan_faktur') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    a.i_supplier ILIKE '%$search%' OR
                    a.e_supplier_name ILIKE '%$search%' OR
                    e_material_name ILIKE '%$search%' OR
                    b.i_material ILIKE '%$search%'
                ) ";
            }

            if ($type == 'btb') {
                return $this->db->query(
                    "SELECT a.d_btb, a.i_btb, a.i_sj_supplier, c.i_material, c.e_material_name, g.e_nama_group_barang, d.e_satuan_name,
                            a.i_supplier, e.e_supplier_name, b.n_quantity, b.v_price, f.n_ppn
                    FROM tm_btb a
                    INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                    INNER JOIN tr_material c ON (
                        c.i_material = b.i_material AND b.id_company = c.id_company
                    )
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_supplier e ON (
                        e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                    )
                    INNER JOIN tm_opbb_item f ON (
                        f.id_op = b.id_op AND b.i_material = f.i_material AND f.id_company = b.id_company
                    )
                    LEFT JOIN tr_group_barang g ON (
                        g.i_kode_group_barang = c.i_kode_group_barang and g.id_company = c.id_company
                    )
                    WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND a.id_company = '$this->id_company'
                    AND a.d_btb BETWEEN '$date_from' AND '$date_to' $where $like
                    ORDER BY 1,2,4,5 $paginate"
                );
            } else {
                return $this->db->query(
                    "SELECT a.i_nota, a.d_nota, a.i_supplier, f.e_supplier_name, b.i_material, d.e_material_name, g.e_nama_group_barang, e.e_satuan_name,
                            b.n_quantity, b.v_price, b.n_diskon, b.v_total_diskon, b.v_dpp, b.v_ppn, b.v_total
                    FROM tm_notabtb a
                    INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
                    INNER JOIN tm_btb_item c ON (
                        c.id_btb = b.id_btb AND b.i_material = c.i_material AND c.id_company = b.id_company
                    )
                    INNER JOIN tr_material d ON (
                        d.i_material = b.i_material AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_satuan e ON (
                        e.i_satuan_code = c.i_satuan_code AND c.id_company = e.id_company
                    )
                    INNER JOIN tr_supplier f ON (
                        f.i_supplier = a.i_supplier AND a.id_company = f.id_company
                    )
                    LEFT JOIN tr_group_barang g ON (
                        g.i_kode_group_barang = d.i_kode_group_barang and g.id_company = d.id_company
                    )
                    WHERE a.id_company = '$this->id_company'
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND a.d_nota BETWEEN '$date_from' AND '$date_to' $where $like
                    ORDER BY 2,1,5,6 $paginate"
                );
            }
        } elseif ($laporan == 'exp_per_kategori') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    d.e_material_name ILIKE '%$search%' OR
                    d.i_material ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT b.i_material, d.e_material_name, e.e_satuan_name, g.e_nama_group_barang, h.e_nama_kelompok, b.v_price, sum(b.n_quantity) n_quantity
                FROM tm_notabtb a
                INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
                INNER JOIN tm_btb_item c ON (
                    c.id_btb = b.id_btb AND b.i_material = c.i_material AND c.id_company = b.id_company
                )
                INNER JOIN tr_material d ON (
                    d.i_material = b.i_material AND b.id_company = d.id_company
                )
                INNER JOIN tr_satuan e ON (
                    e.i_satuan_code = c.i_satuan_code AND c.id_company = e.id_company
                )
                INNER JOIN tr_supplier f ON (
                    f.i_supplier = a.i_supplier AND a.id_company = f.id_company
                )
                INNER JOIN tr_group_barang g ON (
                    g.i_kode_group_barang = d.i_kode_group_barang AND d.id_company = g.id_company
                )
                INNER JOIN tr_kelompok_barang h ON (
                    h.i_kode_kelompok = d.i_kode_kelompok AND d.id_company = h.id_company
                )
                WHERE a.id_company = '$this->id_company'
                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.d_nota BETWEEN '$date_from' AND '$date_to'
                $where $like
                GROUP BY 1,2,3,4,5,6
                ORDER BY 4,5,2,3 $paginate;"
            );
        } elseif ($laporan == 'exp_pp') {
            if (strlen($search) > 0) {
                $like = "AND (
                    a.i_pp ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "WITH cte_op AS (
                    SELECT b.id_pp, b.i_material, sum(e.n_qty_op) AS n_quantity
                    FROM tm_opbb a
                    INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                    INNER JOIN tm_pp pp ON (pp.id = b.id_pp)
                    INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                    LEFT JOIN tr_material_konversi d ON (d.id_material = c.id AND b.i_satuan_code_beli = d.i_satuan_code_konversi),
                    LATERAL (
                        SELECT CASE
                            WHEN b.i_satuan_code = b.i_satuan_code_beli THEN b.n_quantity
                            WHEN d.id IS NOT NULL AND d.e_operator = '*' THEN b.n_quantity / d.n_faktor
                            WHEN d.id IS NOT NULL AND d.e_operator = '/' THEN b.n_quantity * d.n_faktor ELSE b.n_quantity
                        END AS n_qty_op
                    ) e
                    WHERE pp.id_company = '$this->id_company'
                    AND pp.d_pp BETWEEN '$date_from' AND '$date_to'
                    AND pp.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    GROUP BY 1, 2
                )
                SELECT
                    a.d_pp,
                    a.i_pp,
                    g.e_bagian_name,
                    c.i_material,
                    c.e_material_name,
                    d.e_satuan_name,
                    b.n_quantity,
                    /* CASE
                        WHEN b.n_sisa > b.n_quantity THEN b.n_quantity
                        ELSE b.n_sisa
                    END AS n_sisa, */
                    GREATEST (b.n_quantity - COALESCE (op.n_quantity,0),0) AS n_sisa,
                    CASE
                        WHEN b.e_remark = 'null'
                        OR b.e_remark = '' THEN NULL
                        ELSE b.e_remark
                    END AS e_remark,
                    CASE
                        WHEN a.f_budgeting = TRUE THEN 'Budgeting'
                        ELSE 'Out of Budget'
                    END budgeting
                FROM
                    tm_pp a
                INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                INNER JOIN tr_material c ON (c.i_material = b.i_material AND a.id_company = c.id_company)
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_bagian g ON (
                    g.i_bagian = a.i_bagian AND a.id_company = g.id_company
                )
                LEFT JOIN cte_op op ON (op.id_pp = b.id_pp AND b.i_material = op.i_material)
                WHERE
                    a.id_company = '$this->id_company'
                    AND a.d_pp BETWEEN '$date_from' AND '$date_to'
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    $like
                ORDER BY 1,2,4,5 $paginate;"
            );
        } elseif ($laporan == 'exp_obpp') {
            if ($i_supplier != '0') {
                $where = " AND f.i_supplier = '$i_supplier' ";
            }
            $budget = '';
            if ($type == 'overbudget') {
                $budget = " AND a.f_budgeting = 'f'";
            } else {
                $budget = " AND a.f_budgeting = 't'";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    f.e_supplier_name ILIKE '%$search%' OR
                    f.i_supplier ILIKE '%$search%' OR
                    d.i_material ILIKE '%$search%' OR
                    d.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT
                    a.d_pp, a.i_pp, f.i_supplier, f.e_supplier_name,
                    d.i_material, trim(upper(d.e_material_name)) e_material_name, upper(trim(e.e_satuan_name)) e_satuan_name,
                    b.n_quantity, COALESCE (f.n_quantity,0) n_quantity_sj, b.n_quantity - COALESCE (f.n_quantity,0) n_quantity_sisa,
                    CASE WHEN a.f_budgeting = 't' THEN 'BUKAN OB' ELSE 'OB' END AS f_budgeting, g.e_nama_group_barang
                FROM tm_pp a
                INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                INNER JOIN tr_material d ON (
                    d.i_material = b.i_material AND b.id_company = d.id_company
                )
                INNER JOIN tr_satuan e ON (
                    e.i_satuan_code = b.i_satuan_code AND b.id_company = e.id_company
                )
                inner join (
                    select a.i_kode_kelompok, a.id_company, b.e_nama_group_barang FROM tr_kelompok_barang a inner join tr_group_barang b ON (a.i_kode_group_barang = b.i_kode_group_barang and a.id_company = b.id_company) WHERE a.f_status = 't'
                ) g ON (g.i_kode_kelompok = b.i_kode_kelompok and b.id_company = g.id_company)
                LEFT JOIN (
                    SELECT id_op, id_pp, i_material, b.i_supplier, c.e_supplier_name, sum(n_quantity) n_quantity
                    FROM tm_opbb_item a
                    INNER JOIN tm_opbb b ON (b.id = a.id_op)
                    INNER JOIN tr_supplier c ON (c.i_supplier = b.i_supplier AND b.id_company = c.id_company)
                    WHERE b.id_company = '$this->id_company' AND b.i_status = '6'
                    GROUP BY 1,2,3,4,5
                ) f ON (f.id_pp = b.id_pp AND b.i_material = f.i_material)
                WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.id_company = '$this->id_company' $budget
                AND a.d_pp BETWEEN '$date_from' AND '$date_to' $where $like
                ORDER BY f.e_supplier_name, a.d_pp, a.i_pp $paginate;"
            );
        } elseif ($laporan == 'exp_op_faktur') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT a.d_op, a.i_op, a.i_supplier, e.e_supplier_name, f.i_nota, f.d_nota,
                    c.i_material, c.e_material_name, d.e_satuan_name,
                    sum(b.n_quantity) n_quantity_op, sum(f.n_quantity) n_quantity_nota
                FROM tm_opbb a
                INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                LEFT JOIN tm_btb_item bb ON (bb.id_op = a.id)
                LEFT JOIN (
                    SELECT a.i_faktur_supplier AS i_nota, a.d_faktur_supplier AS d_nota, b.id_btb, b.i_material, a.i_supplier, a.id_company, sum(b.n_quantity) n_quantity
                    FROM tm_notabtb a
                    INNER JOIN tm_notabtb_item b ON (b.id_nota = a.id)
                    WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND a.id_company = '$this->id_company'
                    GROUP BY 1,2,3,4,5,6
                ) f ON (f.id_btb = bb.id_btb AND b.i_material = f.i_material AND f.id_company = b.id_company AND a.i_supplier = f.i_supplier)
                WHERE a.i_status::INT = ANY(STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.d_op BETWEEN '$date_from' AND '$date_to'
                AND a.id_company = '$this->id_company' $where $like
                GROUP BY 1,2,3,4,5,6,7,8,9
                ORDER BY 5,1,2,4,6 $paginate;
                "
            );
        } else if ($laporan == 'exp_btb') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    a.i_supplier ILIKE '%$search%' OR
                    a.e_supplier_name ILIKE '%$search%' OR
                    e_material_name ILIKE '%$search%' OR
                    b.i_material ILIKE '%$search%'
                ) ";
            }
            if ($type == 'per_supplier') {
                return $this->db->query(
                    "SELECT a.i_bagian, f.e_bagian_name, a.i_supplier, e.e_supplier_name,
                        sum(b.n_quantity + b.n_toleransi) n_quantity_btb, sum(b.v_price) v_price
                    FROM tm_btb a
                    INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                    INNER JOIN tr_material c ON (
                        c.i_material = b.i_material AND b.id_company = c.id_company
                    )
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_supplier e ON (
                        e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                    )
                    INNER JOIN tr_bagian f ON (
                        f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                    )
                    WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND a.id_company = '$this->id_company'
                    AND a.d_btb BETWEEN '$date_from' AND '$date_to' $where AND (a.i_supplier ILIKE '%$search%' OR a.e_supplier_name ILIKE '%$search%')
                    GROUP BY 1,2,3,4
                    ORDER BY 4 $paginate"
                );
            } else {
                return $this->db->query(
                    "SELECT a.d_btb, a.i_btb, a.i_bagian, f.e_bagian_name, a.i_sj_supplier, a.i_supplier, e.e_supplier_name,
                        c.i_material, c.e_material_name, d.e_satuan_name,
                        sum(b.n_quantity + b.n_toleransi) n_quantity_btb, sum(b.v_price) v_price
                    FROM tm_btb a
                    INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                    INNER JOIN tr_material c ON (
                        c.i_material = b.i_material AND b.id_company = c.id_company
                    )
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_supplier e ON (
                        e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                    )
                    INNER JOIN tr_bagian f ON (
                        f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                    )
                    WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND a.d_btb BETWEEN '$date_from' AND '$date_to'
                    AND a.id_company = '$this->id_company' $where $like
                    GROUP BY 1,2,3,4,5,6,7,8,9,10
                    ORDER BY 5,1,2,4,6 $paginate;
                    "
                );
            }
        } else if ($laporan == 'exp_op') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            if ($type == 'per_supplier') {
                return $this->db->query(
                    "SELECT a.i_supplier, e.e_supplier_name, a.i_bagian, f.e_bagian_name,
                        sum(b.n_quantity) as n_quantity, /*sum(b.v_price) as v_price*/
                        SUM (
                            CASE
                                WHEN e.f_pkp = 't' THEN b.v_price_ppn
                                ELSE b.v_price
                            END
                        ) AS v_price
                    FROM tm_opbb a
                    INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                    INNER JOIN tr_material c ON (
                        c.i_material = b.i_material AND b.id_company = c.id_company
                    )
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_supplier e ON (
                        e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                    )
                    INNER JOIN tr_bagian f ON (
                        f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                    )
                    WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND a.d_op BETWEEN '$date_from' AND '$date_to'
                    AND a.id_company = '$this->id_company' $where AND (e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%')
                    GROUP BY 1,2,3,4
                    ORDER BY 2 $paginate;
                    "
                );
            } else {
                return $this->db->query(
                    "SELECT a.d_op, a.i_op, a.i_supplier, e.e_supplier_name, a.i_bagian, f.e_bagian_name,
                        c.i_material, c.e_material_name, d.e_satuan_name, b.e_remark,
                        sum(b.n_quantity) n_quantity_op,
                        /*sum(b.v_price) v_price, */
                        SUM (
                            CASE
                                WHEN e.f_pkp = 't' THEN b.v_price_ppn
                                ELSE b.v_price
                            END
                        ) v_price,
                        sum(b.n_quantity) * sum(CASE
                                                    WHEN e.f_pkp = 't' THEN b.v_price_ppn
                                                    ELSE b.v_price
                                                END) total
                    FROM tm_opbb a
                    INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                    INNER JOIN tr_material c ON (
                        c.i_material = b.i_material AND b.id_company = c.id_company
                    )
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_supplier e ON (
                        e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                    )
                    INNER JOIN tr_bagian f ON (
                        f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                    )
                    WHERE a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND a.d_op BETWEEN '$date_from' AND '$date_to'
                    AND a.id_company = '$this->id_company' $where $like
                    GROUP BY 1,2,3,4,5,6,7,8,9,10
                    ORDER BY 5,1,2,4,6 $paginate;
                    "
                );
            }
        } else if ($laporan == 'exp_budgeting_realisasi') {
            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            if ($type == 'per_supplier') {
                // return $this->db->query(
                //     "SELECT f.i_supplier, f.e_supplier_name,
                //         sum(b.n_budgeting) n_budgeting_qty, round(sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn)))) n_budgeting_rp,
                //         sum(coalesce(e.n_quantity,0)) n_realisasi_qty, sum(coalesce(e.v_total,0)) n_realisasi_rp
                //     FROM tm_budgeting a
                //     INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
                //     INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id)
                //     INNER JOIN tr_material c ON (c.id = b.id_material)
                //     INNER JOIN tr_satuan d ON (
                //         d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                //     )
                //     LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
                //     LEFT JOIN (
                //         SELECT a.id_budgeting, d.i_material, COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity, COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total, a.id_company
                //         FROM tm_pp a
                //         INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                //         INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
                //         INNER JOIN (
                //             SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
                //             FROM tm_btb_item a
                //             INNER JOIN tm_btb b ON (b.id = a.id_btb)
                //             WHERE b.i_status = '6' AND b.id_company = '$this->id_company'
                //         ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
                //         left JOIN (
                //             SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
                //             INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
                //             WHERE b.i_status IN ('6','11','12','13') AND b.id_company = '$this->id_company'
                //         ) e ON (
                //             e.id_btb = d.id_btb AND d.i_material = e.i_material
                //         )
                //         WHERE a.f_budgeting = 't'  AND a.id_company = '$this->id_company'
                //     ) e ON (e.id_budgeting = b.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
                //     WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm')
                //     AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                //     AND b.id_supplier NOTNULL
                //     AND a.id_company = '$this->id_company' $like
                //     GROUP BY 1,2
                //     ORDER BY 1,2
                //     $paginate;"
                // );
                $sql = <<<SQL
                        SELECT f.i_supplier, f.e_supplier_name,
                            sum(b.n_budgeting) n_budgeting_qty,
                            round(sum(b.n_budgeting * (ad.v_price+(ad.v_price * ad.n_ppn)))) n_budgeting_rp,
                            sum(coalesce(e.n_quantity,0)) n_realisasi_qty,
                            sum(coalesce(e.v_total,0)) n_realisasi_rp
                        FROM tm_budgeting a
                        INNER JOIN tm_budgeting_rp ac ON ac.id_referensi = a.id
                        INNER JOIN tm_budgeting_rp_item ad ON ad.id_document = ac.id AND ad.id_referensi = a.id
                        INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
                        INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id AND b.id_material = ad.id_material)
                        INNER JOIN tr_material c ON (c.id = ad.id_material)
                        INNER JOIN tr_satuan d ON (
                            d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                        )
                        LEFT JOIN tr_supplier f ON (f.id = COALESCE(b.id_supplier, ad.id_supplier) AND f.id_company = b.id_company)
                        LEFT JOIN (
                            SELECT a.id_budgeting, d.i_material,
                                COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity,
                                COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total,
                                a.id_company
                            FROM tm_pp a
                            INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                            INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
                            INNER JOIN (
                                        SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
                                        FROM tm_btb_item a
                                        INNER JOIN tm_btb b ON (b.id = a.id_btb)
                                        WHERE b.i_status = '6' AND b.id_company = $this->id_company
                            ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
                            left JOIN (
                                SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
                                INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
                                WHERE b.i_status IN ('6','11','12','13') AND b.id_company = $this->id_company
                            ) e ON (
                                e.id_btb = d.id_btb AND d.i_material = e.i_material
                            )
                            WHERE a.f_budgeting = 't'  AND a.id_company = $this->id_company
                        ) e ON (e.id_budgeting = ad.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
                        WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm')
                        AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                        AND COALESCE(b.id_supplier, ad.id_supplier) NOTNULL
                        AND a.id_company = $this->id_company $like
                        GROUP BY 1,2
                        ORDER BY 1,2
                        $paginate;
                SQL;

                return $this->db->query($sql);
            } else {
                // return $this->db->query(
                //     "SELECT c.i_material, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name, f.i_supplier, f.e_supplier_name, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name,
                //         sum(b.n_budgeting) n_budgeting_qty, round(sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn)))) n_budgeting_rp,
                //         sum(coalesce(e.n_quantity,0)) n_realisasi_qty, sum(coalesce(e.v_total,0)) n_realisasi_rp
                //     FROM tm_budgeting a
                //     INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
                //     INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id)
                //     INNER JOIN tr_material c ON (c.id = b.id_material)
                //     INNER JOIN tr_satuan d ON (
                //         d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                //     )
                //     LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
                //     LEFT JOIN (
                //         SELECT a.id_budgeting, d.i_material, COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity, COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total, a.id_company
                //         FROM tm_pp a
                //         INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                //         INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
                //         INNER JOIN (
                //             SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
                //             FROM tm_btb_item a
                //             INNER JOIN tm_btb b ON (b.id = a.id_btb)
                //             WHERE b.i_status = '6' AND b.id_company = '$this->id_company'
                //         ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
                //         left JOIN (
                //             SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
                //             INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
                //             WHERE b.i_status IN ('6','11','12','13') AND b.id_company = '$this->id_company'
                //         ) e ON (
                //             e.id_btb = d.id_btb AND d.i_material = e.i_material
                //         )
                //         WHERE a.f_budgeting = 't'  AND a.id_company = '$this->id_company'
                //     ) e ON (e.id_budgeting = b.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
                //     WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm') AND a.i_status = '6' AND b.id_supplier NOTNULL
                //     AND a.id_company = '$this->id_company' $like
                //     GROUP BY 1,2,3,4,5
                //     ORDER BY 5, 1,2,3
                //     $paginate;"
                // );
                $sql = <<<SQL
                        SELECT c.i_material,
                            upper(c.e_material_name) e_material_name,
                            upper(d.e_satuan_name) e_satuan_name,
                            f.i_supplier,
                            f.e_supplier_name,
                            upper(c.e_material_name) e_material_name,
                            upper(d.e_satuan_name) e_satuan_name,
                            sum(b.n_budgeting) n_budgeting_qty,
                            round(sum(b.n_budgeting * (ad.v_price +(ad.v_price * ad.n_ppn)))) n_budgeting_rp,
                            sum(COALESCE(e.n_quantity, 0)) n_realisasi_qty,
                            sum(COALESCE(e.v_total, 0)) n_realisasi_rp
                        FROM tm_budgeting a
                        INNER JOIN tm_budgeting_rp ac ON ac.id_referensi = a.id
                        INNER JOIN tm_budgeting_rp_item ad ON ad.id_document = ac.id AND ad.id_referensi = a.id
                        INNER JOIN tm_forecast_produksi ab ON (ab.id = a.id_referensi)
                        INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id AND b.id_material = ad.id_material)
                        INNER JOIN tr_material c ON (c.id = b.id_material)
                        INNER JOIN tr_satuan d ON (
                            d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                        )
                        LEFT JOIN tr_supplier f ON (f.id = COALESCE(b.id_supplier, ad.id_supplier) AND f.id_company = b.id_company)
                        LEFT JOIN (
                            SELECT a.id_budgeting, d.i_material, COALESCE (e.n_quantity, d.n_quantity_toleransi) AS n_quantity, COALESCE (e.v_total, round(d.n_quantity * (d.v_price * ((c.n_ppn + 100)/100)))) AS v_total, a.id_company
                            FROM tm_pp a
                            INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                            INNER JOIN tm_opbb_item c ON (c.id_pp = b.id_pp AND b.i_material = c.i_material)
                            INNER JOIN (
                                SELECT a.id_op, a.id_btb, a.i_material, a.v_price, a.n_quantity, a.n_quantity + a.n_toleransi AS n_quantity_toleransi
                                FROM tm_btb_item a
                                INNER JOIN tm_btb b ON (b.id = a.id_btb)
                                WHERE b.i_status = '6' AND b.id_company = $this->id_company
                            ) d ON (d.id_op = c.id_op AND c.i_material = d.i_material)
                            left JOIN (
                                SELECT i_material, id_btb, n_quantity + n_toleransi AS n_quantity, a.v_total  FROM tm_notabtb_item a
                                INNER JOIN tm_notabtb b ON (b.id = a.id_nota)
                                WHERE b.i_status IN ('6','11','12','13') AND b.id_company = $this->id_company
                            ) e ON (
                                e.id_btb = d.id_btb AND d.i_material = e.i_material
                            )
                            WHERE a.f_budgeting = 't'  AND a.id_company = $this->id_company
                        ) e ON (e.id_budgeting = ad.id_document AND c.i_material = e.i_material AND e.id_company = b.id_company)
                        WHERE ab.periode BETWEEN to_char('$date_from'::date,'yyyymm') AND to_char('$date_to'::date,'yyyymm') AND a.i_status = '6'
                        AND COALESCE(b.id_supplier, ad.id_supplier) NOTNULL
                        AND a.id_company = $this->id_company $like
                        GROUP BY 1,2,3,4,5
                        ORDER BY 5, 1,2,3
                        $paginate
                SQL;

                return $this->db->query($sql);
            }
        } else if ($laporan == 'exp_budgeting_rupiah') {
            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            if ($type == 'per_supplier') {
                return $this->db->query(
                    "SELECT a.d_document, a.i_document, f.i_supplier, f.e_supplier_name,
                        sum(b.n_budgeting) n_budgeting_qty, sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn))) n_budgeting_rp
                    FROM
                    tm_budgeting_rp a
                    INNER JOIN tm_budgeting_rp_item b ON (b.id_document = a.id)
                    INNER JOIN tr_material c ON (c.id = b.id_material)
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                    )
                    LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
                    WHERE
                    a.d_document BETWEEN '$date_from' AND '$date_to'
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND b.id_supplier NOTNULL
                    AND a.id_company = '$this->id_company' $like
                    GROUP BY 1,2,3,4
                    ORDER BY 1,2 $paginate;"
                );
            } else {
                return $this->db->query(
                    "SELECT a.d_document, a.i_document, c.i_material, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name, f.i_supplier, f.e_supplier_name,
                        sum(b.n_budgeting) n_budgeting_qty, sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn))) n_budgeting_rp
                    FROM
                    tm_budgeting_rp a
                    INNER JOIN tm_budgeting_rp_item b ON (b.id_document = a.id)
                    INNER JOIN tr_material c ON (c.id = b.id_material)
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                    )
                    LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
                    WHERE
                    a.d_document BETWEEN '$date_from' AND '$date_to'
                    AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    AND b.id_supplier NOTNULL
                    AND a.id_company = '$this->id_company' $like
                    GROUP BY 1,2,3,4,5,6,7
                    ORDER BY 1,2,3 $paginate;"
                );
            }
        } else if ($laporan == 'exp_budgeting_rupiah_dibatalkan') {
            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT a.d_document, a.i_document, c.i_material, upper(c.e_material_name) e_material_name, upper(d.e_satuan_name) e_satuan_name, f.i_supplier, f.e_supplier_name,
                    sum(b.n_budgeting) n_budgeting_qty, sum(b.n_budgeting * (b.v_price+(b.v_price * b.n_ppn))) n_budgeting_rp
                FROM
                tm_budgeting a
                INNER JOIN tm_budgeting_item_material b ON (b.id_document = a.id)
                INNER JOIN tr_material c ON (c.id = b.id_material)
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code_konversi AND b.id_company = d.id_company
                )
                LEFT JOIN tr_supplier f ON (f.id = b.id_supplier AND f.id_company = b.id_company)
                WHERE
                a.d_document BETWEEN '$date_from' AND '$date_to' AND a.i_status = '9' AND b.id_supplier NOTNULL
                AND a.id_company = '$this->id_company' $like
                GROUP BY 1,2,3,4,5,6,7
                ORDER BY 1,2,3 $paginate;"
            );
        } else if ($laporan == 'exp_btb_dibatalkan') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }
            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT a.d_btb, a.i_btb, a.i_sj_supplier, a.i_supplier, e.e_supplier_name,
                    c.i_material, c.e_material_name, d.e_satuan_name,
                    sum(b.n_quantity) n_quantity_btb, sum(b.v_price) v_price
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                INNER JOIN tr_material c ON (
                    c.i_material = b.i_material AND b.id_company = c.id_company
                )
                INNER JOIN tr_satuan d ON (
                    d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                )
                INNER JOIN tr_supplier e ON (
                    e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                )
                WHERE a.i_status = '9' AND a.d_btb BETWEEN '$date_from' AND '$date_to'
                AND a.id_company = '$this->id_company' $where $like
                GROUP BY 1,2,3,4,5,6,7,8
                ORDER BY 5,1,2,4,6 $paginate;"
            );
        } else if ($laporan == 'exp_op_dibatalkan') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%' OR
                    c.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%'
                ) ";
            }
            if ($type == 'per_supplier') {
                return $this->db->query(
                    "SELECT a.i_supplier, e.e_supplier_name, a.i_bagian, f.e_bagian_name,
                        sum(b.n_quantity) as n_quantity, sum(b.v_price) as v_price
                    FROM tm_opbb a
                    INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                    INNER JOIN tr_material c ON (
                        c.i_material = b.i_material AND b.id_company = c.id_company
                    )
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_supplier e ON (
                        e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                    )
                    INNER JOIN tr_bagian f ON (
                        f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                    )
                    WHERE a.i_status = '9' AND a.d_op BETWEEN '$date_from' AND '$date_to'
                    AND a.id_company = '$this->id_company' $where AND (e.e_supplier_name ILIKE '%$search%' OR
                    e.i_supplier ILIKE '%$search%')
                    GROUP BY 1,2,3,4
                    ORDER BY 2 $paginate;
                    "
                );
            } else {
                return $this->db->query(
                    "SELECT a.d_op, a.i_op, a.i_supplier, e.e_supplier_name, a.i_bagian, f.e_bagian_name,
                        c.i_material, c.e_material_name, d.e_satuan_name,
                        sum(b.n_quantity) n_quantity_op, sum(b.v_price) v_price
                    FROM tm_opbb a
                    INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
                    INNER JOIN tr_material c ON (
                        c.i_material = b.i_material AND b.id_company = c.id_company
                    )
                    INNER JOIN tr_satuan d ON (
                        d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company
                    )
                    INNER JOIN tr_supplier e ON (
                        e.i_supplier = a.i_supplier AND a.id_company = e.id_company
                    )
                    INNER JOIN tr_bagian f ON (
                        f.i_bagian = a.i_bagian AND f.id_company = a.id_company
                    )
                    WHERE a.i_status = '9' AND a.d_op BETWEEN '$date_from' AND '$date_to'
                    AND a.id_company = '$this->id_company' $where $like
                    GROUP BY 1,2,3,4,5,6,7,8,9
                    ORDER BY 5,1,2,4,6 $paginate;
                    "
                );
            }
        } elseif ($laporan == 'exp_obpp_dibatalkan') {
            if ($i_supplier != '0') {
                $where = " AND f.i_supplier = '$i_supplier' ";
            }
            $budget = '';
            if ($type == 'overbudget') {
                $budget = " AND a.f_budgeting = 'f'";
            } else {
                $budget = " AND a.f_budgeting = 't'";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    f.e_supplier_name ILIKE '%$search%' OR
                    f.i_supplier ILIKE '%$search%' OR
                    d.i_material ILIKE '%$search%' OR
                    d.e_material_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT
                    a.d_pp, a.i_pp, f.i_supplier, f.e_supplier_name,
                    d.i_material, trim(upper(d.e_material_name)) e_material_name, upper(trim(e.e_satuan_name)) e_satuan_name,
                    b.n_quantity, COALESCE (f.n_quantity,0) n_quantity_sj, b.n_quantity - COALESCE (f.n_quantity,0) n_quantity_sisa,
                    CASE WHEN a.f_budgeting = 't' THEN 'BUKAN OB' ELSE 'OB' END AS f_budgeting, g.e_nama_group_barang
                FROM tm_pp a
                INNER JOIN tm_pp_item b ON (b.id_pp = a.id)
                INNER JOIN tr_material d ON (
                    d.i_material = b.i_material AND b.id_company = d.id_company
                )
                INNER JOIN tr_satuan e ON (
                    e.i_satuan_code = b.i_satuan_code AND b.id_company = e.id_company
                )
                inner join (
                    select a.i_kode_kelompok, a.id_company, b.e_nama_group_barang FROM tr_kelompok_barang a inner join tr_group_barang b ON (a.i_kode_group_barang = b.i_kode_group_barang and a.id_company = b.id_company) WHERE a.f_status = 't'
                ) g ON (g.i_kode_kelompok = b.i_kode_kelompok and b.id_company = g.id_company)
                LEFT JOIN (
                    SELECT id_op, id_pp, i_material, b.i_supplier, c.e_supplier_name, sum(n_quantity) n_quantity
                    FROM tm_opbb_item a
                    INNER JOIN tm_opbb b ON (b.id = a.id_op)
                    INNER JOIN tr_supplier c ON (c.i_supplier = b.i_supplier AND b.id_company = c.id_company)
                    WHERE b.id_company = '$this->id_company' AND b.i_status = '9'
                    GROUP BY 1,2,3,4,5
                ) f ON (f.id_pp = b.id_pp AND b.i_material = f.i_material)
                WHERE a.i_status = '9'
                AND a.id_company = '$this->id_company' $budget
                AND a.d_pp BETWEEN '$date_from' AND '$date_to' $where $like
                ORDER BY f.e_supplier_name, a.d_pp, a.i_pp $paginate;"
            );
        } else if ($laporan == 'exp_makloon') {
            if ($i_supplier != '0') {
                $where = " AND x.i_supplier = '$i_supplier' ";
            }

            // if (strlen($search) > 0) {
            $like = "WHERE (
                    x.i_supplier ILIKE '%$search%' OR
                    x.e_supplier_name ILIKE '%$search%' OR
                    x.i_document ILIKE '%$search%' OR
                    x.i_faktur_supplier ILIKE '%$search%' OR
                    x.kode_barang ILIKE '%$search%'
                ) ";
            // }

            $sql = <<<SQL
                    SELECT x.*, SUM(v_total + v_cones_price + COALESCE(x.v_ppn, 0)) OVER (
                                PARTITION BY i_document, i_supplier
                                ORDER BY i_document, d_document, i_supplier, kode_barang ASC
                                ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                                ) hutang_dagang, v_dpp * (v_tarif_pph / 100) AS v_pph
                    FROM (
                            WITH supplier AS (
                                SELECT id, i_supplier, e_supplier_name, f_pkp, n_tarif AS v_tarif_pph
                                FROM tr_supplier
                                WHERE id_company = $this->id_company
                            ),
                            category AS (
                                SELECT a.i_kode_kelompok, b.i_type_code, e_nama_kelompok, e_type_name, a.i_coa, COALESCE(d.e_coa_name, 'lainnya') e_coa_name
                                FROM tr_kelompok_barang a
                                INNER JOIN tr_item_type b ON b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
                                INNER JOIN tr_coa d ON d.i_coa = a.i_coa
                                WHERE a.id_company = $this->id_company
                                ORDER BY 3 ASC
                            )
                            /** makloon panel */
                            SELECT p.i_supplier, p.e_supplier_name, case when p.f_pkp = 't' then 'PKP' else 'Non PKP' end as status_pkp, a.i_document, a.d_document, i_faktur_supplier, d_faktur_supplier,
                                r.i_document_supplier AS i_sj_supplier, r.d_supplier AS d_sj_supplier,
                                d.i_product_wip AS kode_barang,
                                c.bagian AS list_barang, y.e_nama_kelompok, y.e_type_name,
                                n.i_coa, n.e_coa_name AS text_jenis, m.e_type_makloon_name,
                                n_quantity, f.e_satuan_name,
                                v_price_manual, v_dpp, v_ppn, v_diskon, v_total, 0 AS v_cones_price, coalesce(p.v_tarif_pph, 0) AS v_tarif_pph
                            FROM tm_faktur_makloon_panel a
                            INNER JOIN tm_faktur_makloon_panel_item b ON b.id_document = a.id
                            INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                            INNER JOIN tr_product_wip d ON d.id = c.id_product_wip
                            INNER JOIN tr_product_base e ON e.id = d.id_product_base
                            INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
                            LEFT JOIN supplier p ON p.id = a.id_supplier
                            LEFT JOIN category y ON y.i_type_code = e.i_type_code AND y.i_kode_kelompok = e.i_kode_kelompok
                            LEFT JOIN tm_masuk_makloonqcset r ON r.id = b.id_document_ref
                            LEFT JOIN tr_type_makloon m ON (m.id = b.id_type_makloon)
                            left join tr_coa n on n.i_coa = m.i_coa
                            WHERE a.id_company = $this->id_company AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                            /** end makloon panel */
                            UNION ALL
                            /* makloon material*/
                            SELECT p.i_supplier, p.e_supplier_name, case when p.f_pkp = 't' then 'PKP' else 'Non PKP' end as status_pkp, a.i_document, a.d_document, a.i_faktur_supplier, a.d_faktur_supplier,
                                r.i_document_supplier AS i_sj_supplier, r.d_supplier AS d_sj_supplier,
                                c.i_material AS kode_barang,
                                c.e_material_name AS list_barang, y.e_nama_kelompok, y.e_type_name,
                                n.i_coa, n.e_coa_name AS text_jenis, m.e_type_makloon_name,
                                n_quantity, d.e_satuan_name, v_price_manual, v_dpp + COALESCE(v_cones_price, 0) AS v_dpp, (v_dpp + COALESCE(v_cones_price, 0)) * (b.n_tax / 100) AS v_ppn, v_diskon, v_total, COALESCE(v_cones_price, 0) AS v_cones_price, coalesce(p.v_tarif_pph, 0) AS v_tarif_pph
                            FROM tm_faktur_makloon_material a
                            INNER JOIN tm_faktur_makloon_material_item b ON b.id_document = a.id
                            INNER JOIN tr_material c ON c.id = b.id_material
                            INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                            LEFT JOIN supplier p ON p.id = a.id_supplier
                            LEFT JOIN category y ON y.i_type_code = c.i_type_code AND y.i_kode_kelompok = c.i_kode_kelompok
                            LEFT JOIN tm_masuk_makloon r ON r.id = b.id_document_ref
                            LEFT JOIN tr_type_makloon m ON (m.id = b.id_type_makloon)
                            left join tr_coa n on n.i_coa = m.i_coa
                            WHERE a.id_company = $this->id_company AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                            /* end makloon material*/
                            UNION ALL
                            /* makloon barang wip */
                            SELECT p.i_supplier, p.e_supplier_name, case when p.f_pkp = 't' then 'PKP' else 'Non PKP' end as status_pkp, a.i_document, a.d_document, a.i_faktur_supplier, a.d_faktur_supplier,
                            COALESCE (r1.i_keluar_jahit, r3.i_keluar_qc, r4.i_document_supplier, r5.i_document_sj, r6.i_document_supplier) AS i_sj_supplier,
                            COALESCE (r1.d_keluar_jahit, r3.d_keluar_qc, r4.d_document, r5.d_document_sj, r6.d_document_supplier) AS d_sj_supplier, /* default tgl dokumen terima sama dengan tgl sj supplier */
                            x.i_product_base AS kode_barang,
                            x.e_product_basename AS list_barang, y.e_nama_kelompok, y.e_type_name,
                            n.i_coa, n.e_coa_name AS text_jenis, m.e_type_makloon_name,
                            n_quantity, d.e_satuan_name, v_price_manual, v_dpp, v_ppn, v_diskon, v_total, 0 AS v_cones_price, coalesce(p.v_tarif_pph, 0) AS v_tarif_pph
                            FROM tm_faktur_makloon_barang_jadi a
                            INNER JOIN tm_faktur_makloon_barang_jadi_item b ON b.id_document = a.id
                            /* INNER JOIN tr_product_base c ON c.id = b.id_product_base */
                            LEFT JOIN tm_masuk_qc r ON r.id = b.id_document_ref AND b.table_name = 'tm_masuk_qc'
                            LEFT JOIN tm_keluar_jahit r1 ON r1.id = r.id_reff
                            LEFT JOIN tm_masuk_gudang_jadi r2 ON r2.id = b.id_document_ref AND b.table_name = 'tm_masuk_gudang_jadi'
                            LEFT JOIN tm_keluar_qc r3 ON r3.id = r2.id_document_reff
                            LEFT JOIN tm_masuk_makloon_packing r4 ON r4.id = b.id_document_ref AND b.table_name = 'tm_masuk_makloon_packing'
                            LEFT JOIN (
                                SELECT DISTINCT a.id, coalesce(string_agg(DISTINCT b.i_document_sj_kirim,', '), a.i_document_supplier) AS i_document_sj, a.d_supplier AS d_document_sj
                                FROM tm_masuk_makloonqcset a
                                INNER JOIN tm_masuk_makloonqcset_item b ON (b.id_document = a.id)
                                WHERE a.id_company = $this->id_company AND a.i_status = '6'
                                GROUP BY 1
                                ORDER BY 1
                            ) r5 ON r5.id = b.id_document_ref AND b.table_name = 'tm_masuk_makloonqcset'
                            LEFT JOIN tm_sj_masuk_makloon_jasa r6 ON (r6.id = b.id_document_ref AND b.table_name = 'tm_sj_masuk_makloon_jasa')
                            LEFT JOIN (
                                SELECT c.id AS id_product_base, c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name, 'tr_product_base' AS e_table_name, c.i_satuan_code, c.i_type_code, c.i_kode_kelompok, c.id_company
                                FROM tr_product_base c
                                INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
                                INNER JOIN tr_size e ON	e.id = c.id_size
                                WHERE c.f_status = 't'
                                UNION ALL
                                SELECT a.id AS id_product_base, a.i_material AS i_product_base, a.e_material_name AS e_product_basename, '-' AS e_color_name, '-' AS e_size_name, 'tr_material' AS e_table_name, a.i_satuan_code, a.i_type_code, a.i_kode_kelompok, a.id_company
                                FROM tr_material a
                                WHERE a.f_status = 't'
                            ) x ON x.id_product_base = b.id_product_base AND x.e_table_name = CASE
                                    WHEN b.table_name = 'tm_sj_masuk_makloon_jasa' AND r6.e_table_name = 'tm_order_makloon_barang_jadi' THEN 'tr_product_base'
                                    WHEN b.table_name = 'tm_sj_masuk_makloon_jasa' AND r6.e_table_name = 'tm_order_makloon_material' THEN 'tr_material'
                                    ELSE 'tr_product_base' END
                            LEFT JOIN tr_satuan d ON d.i_satuan_code = x.i_satuan_code AND d.id_company = x.id_company
                            LEFT JOIN supplier p ON p.id = a.id_supplier
                            LEFT JOIN category y ON y.i_type_code = x.i_type_code AND y.i_kode_kelompok = x.i_kode_kelompok
                            LEFT JOIN tr_type_makloon m ON (m.id = b.id_type_makloon)
                            left join tr_coa n on n.i_coa = m.i_coa
                            WHERE a.id_company = $this->id_company AND a.d_faktur_supplier BETWEEN '$date_from' AND '$date_to'
                                AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                    ) x $like $where
                    ORDER BY i_document, d_document, i_supplier, kode_barang $paginate
            SQL;

            if (@$type != null && $type == 'is_total') {
                $sql = <<<SQL
                    WITH CTE AS ($sql)
                    SELECT
                        i_document, d_document, i_supplier, kode_barang, max(hutang_dagang) AS hutang_dagang
                    FROM CTE
                    GROUP BY 1,2,3,4
                    ORDER BY 1,2,3,4
                SQL;
            }

            // var_dump($sql);

            return $this->db->query($sql);
        } else if ($laporan == 'exp_brgsup') {

            if ($i_supplier != '0') {
                $where = " AND g.i_supplier = '$i_supplier' ";
            }

            $like = "AND (
                a.i_product_base ILIKE '%$search%' OR
                a.e_product_basename ILIKE '%$search%' OR
                c.e_nama_kelompok ILIKE '%$search%' OR
                g.e_supplier_name ILIKE '%$search%' OR
                b.e_nama_group_barang ILIKE '%$search%'
            )";

            $sql = "select
                        a.id,
                        a.d_entry::date as d_entry,
                        COALESCE(f.d_update, f.d_entry)::date AS d_update,
                        a.i_product_base,
                        a.e_product_basename,
                        b.e_nama_group_barang,
                        c.e_nama_kelompok,
                        e.e_status_produksi,
                        case
                            when a.f_status = 't' then 'Aktif'
                            else 'Nonaktif'
                        end as act,
                        g.e_supplier_name,
                        f.v_price as v_price
                    from tr_product_base a
                    inner join tr_group_barang b on a.i_kode_group_barang = b.i_kode_group_barang and a.id_company = b.id_company
                    inner join tr_kelompok_barang c on a.i_kode_kelompok = c.i_kode_kelompok and a.id_company = c.id_company
                    inner join tr_color d on a.i_color = d.i_color and a.id_company = d.id_company
                    inner join tr_status_produksi e on a.i_status_produksi = e.i_status_produksi
                    left join tr_supplier_product_price f on a.id = f.id_product_base and f.f_status is true
                    left join tr_supplier g on f.i_supplier = g.i_supplier and f.id_company = g.id_company
                    where a.d_entry::date between '$date_from' and '$date_to'
                    and a.id_company = $this->id_company
                    $where
                    $like
                    $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_daftar_harga_beli') {

            if ($i_supplier != '0') {
                $where = " AND b.i_supplier = '$i_supplier' ";
            }

            $i_periode = date('Ym', strtotime($date_from));

            $like = "AND (
                a.i_product_base ILIKE '%$search%' OR
                a.e_product_basename ILIKE '%$search%' OR
                d.e_nama_kelompok ILIKE '%$search%' OR
                g.e_supplier_name ILIKE '%$search%' OR
                c.e_brand_name ILIKE '%$search%'
            ) ";

            $sql = "select
                        a.id,
                        a.i_product_base,
                        a.e_product_basename,
                        j.e_color_name,
                        COALESCE(round(b.v_price), 0) AS v_price,
                        c.e_brand_name,
                        d.e_nama_kelompok,
                        e.e_type_name,
                        a.d_entry::date as d_product_entry,
                        CASE
                            WHEN a.f_status = 't' THEN 'Aktif'
                            ELSE 'Tidak Aktif'
                        END AS f_status,
                        f.e_status_produksi,
                        g.i_supplier,
                        g.e_supplier_name,
                        coalesce(i.n_saldo_akhir,0) as n_stock,
                        h.e_supplier_group_name
                    from tr_product_base a
                    inner join(
                        select distinct on (i_supplier, id_product_base) *
                        from tr_supplier_product_price
                        where f_status = true
                        and id_company = $this->id_company
                        and i_status = '6'
                        order by i_supplier, id_product_base, d_berlaku desc
                    ) b on a.id = b.id_product_base
                    inner join tr_brand c on a.i_brand = c.i_brand and a.id_company = c.id_company
                    inner join tr_kelompok_barang d on a.i_kode_kelompok = d.i_kode_kelompok and a.id_company = d.id_company
                    inner join tr_item_type e on a.i_type_code = e.i_type_code and a.id_company = e.id_company
                    inner join tr_status_produksi f on a.i_status_produksi = f.i_status_produksi
                    left join tr_supplier g on b.i_supplier = g.i_supplier and b.id_company = g.id_company
                    left join tr_supplier_group h on g.i_supplier_group = h.i_supplier_group and g.id_company = h.id_company
                    left join (
                        select a.id_product_base, a.id_company, a.n_saldo_akhir
                        from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company','$i_periode','9999-01-01','9999-01-31','$date_from','$date_to','') as a
                        inner join tr_bagian b on a.i_bagian = b.i_bagian and a.id_company = b.id_company
                        where b.f_pusat is true
                    ) i ON a.id = i.id_product_base AND a.id_company = i.id_company
                    left join tr_color j on a.i_color = j.i_color and a.id_company = j.id_company
                    where a.id_company = $this->id_company
                    $where
                    $like
                    $paginate";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_realisasi_pembelian') {
            if ($i_supplier != '0') {
                $where = " AND x.i_supplier = '$i_supplier' ";
            }

            $sql = <<<SQL
                SELECT c.e_supplier_name, a.i_supplier,
                    r.e_area, COALESCE(f.i_document, ff.i_document) AS i_document_sp, COALESCE(f.d_document, ff.d_document) AS d_document_sp,
                    a.i_document, a.d_document, d.i_product_base, d.e_product_basename, b.n_quantity AS n_order,
                    e.i_document_do, e.d_document_do,
                    COALESCE (n_deliver,0) AS n_deliver
                FROM tm_opbb_distributor a
                INNER JOIN tm_opbb_distributor_item b ON (b.id_document = a.id)
                INNER JOIN tr_supplier c ON (c.i_supplier = a.i_supplier AND a.id_company = c.id_company)
                INNER JOIN tr_product_base d ON (d.id = b.id_product)
                LEFT JOIN (
                    SELECT b.id_op_distributor, b.id_product, sum(b.n_quantity) AS n_deliver,
                    string_agg(a.i_document,', ' ORDER BY a.d_document, a.i_document) AS i_document_do,
                    string_agg(a.d_document::varchar, ', ' ORDER BY a.d_document, a.i_document) AS d_document_do,
                    string_agg(a.i_sj_supplier, ', ' ORDER BY a.d_document, a.i_document) AS i_referensi
                    FROM tm_btb_distributor a
                    INNER JOIN tm_btb_distributor_item b ON (b.id_document = a.id)
                    WHERE a.i_status = '6' AND a.id_company = $this->id_company
                    GROUP BY 1,2
                    ORDER BY 1
                ) e ON (e.id_op_distributor = b.id_document AND b.id_product = e.id_product)
                LEFT JOIN tm_spmb f ON (f.id = b.id_spmb AND f.i_status = '6')
                LEFT JOIN tm_spb ff ON (ff.id = b.id_spb AND ff.i_status = '6')
                LEFT JOIN tr_area r ON (r.id = COALESCE(f.id_area, ff.id_area))
                WHERE a.id_company = $this->id_company AND a.i_status::INT = ANY (STRING_TO_ARRAY('$i_status', ',')::INT[])
                AND a.d_document BETWEEN '$date_from' AND '$date_to'
                ORDER BY a.d_document, a.i_document
            SQL;

            if (@$type != null && $type == 'is_total') {
                $sql = <<<SQL
                    WITH CTE AS (
                        $sql
                    )
                    SELECT * FROM CTE x
                    WHERE (
                        x.i_supplier ILIKE '%$search%' OR
                        x.e_supplier_name ILIKE '%$search%' OR
                        x.i_document ILIKE '%$search%' OR
                        x.i_document_sp ILIKE '%$search%' OR
                        x.e_product_basename ILIKE '%$search%' OR
                        x.i_document_do ILIKE '%$search%' OR
                        x.i_product_base ILIKE '%$search%'
                    ) $where
                    GROUP BY 1,2,3,4
                    ORDER BY 1,2,3,4
                SQL;
            }

            // var_dump($sql);

            return $this->db->query($sql);
        } else if ($laporan == 'exp_op_vs_btb_distributor') {
            if ($i_supplier != '0') {
                $where = " AND a.i_supplier = '$i_supplier' ";
            }

            $like = "AND (
                c.i_product_base ILIKE '%$search%' OR
                c.e_product_basename ILIKE '%$search%' OR
                a.i_document ILIKE '%$search%' OR
                d.i_document_btb ILIKE '%$search%' OR
                f.e_supplier_name ILIKE '%$search%'
            ) ";

            $sql = "select a.i_document as i_document_op, to_char(a.d_document, 'DD FMmonth YYYY') as d_document_op,
                    d.i_document_btb, d.d_document_btb,
                    c.i_product_base, concat(c.e_product_basename, ' - ', g.e_color_name) as e_product_basename, b.n_quantity as qty_op, d.qty_btb,
                    CASE
                        WHEN b.n_quantity <> 0 THEN ROUND((d.qty_btb / b.n_quantity::NUMERIC) * 100, 2)
                        ELSE 0
                    END AS persen_pemenuhan_qty,
                    f.e_supplier_name
                    from tm_opbb_distributor a
                    inner join tm_opbb_distributor_item b on a.id = b.id_document
                    inner join tr_product_base c on b.id_product = c.id
                    inner join (
                        select b.id_op_distributor, b.id_product,
                        string_agg(a.i_document, ', ') as i_document_btb,
                        string_agg(to_char(a.d_document, 'DD FMmonth YYYY'), ', ') as d_document_btb,
                        sum(b.n_quantity) as qty_btb
                        from tm_btb_distributor a
                        inner join tm_btb_distributor_item b on a.id = b.id_document
                        where a.i_status::int = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                        group by 1,2
                    ) d on b.id_document = d.id_op_distributor and b.id_product = d.id_product
                    inner join tr_supplier f on a.i_supplier = f.i_supplier and a.id_company = f.id_company
                    left join tr_color g on c.i_color = g.i_color and c.id_company = g.id_company
                    where a.id_company = $this->id_company and a.d_document between '$date_from' and '$date_to' and a.i_status::int = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                    $where
                    $like
                    $paginate";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_pembelian_detail') {
            if ($i_supplier != '0') {
                $where = " AND x.i_supplier = '$i_supplier' ";
            }

            $sql = <<<SQL
                SELECT * FROM (
                    SELECT
                        b.id AS id_item,
                        d.e_supplier_name,
                        f.i_document AS i_op,
                        a.i_document AS i_btb,
                        a.d_document AS d_btb,
                        a.i_sj_supplier AS i_do,
                        a.d_sj_supplier AS d_do,
                        c.i_product_base AS i_product,
                        concat(c.e_product_basename,' ~ ', r.e_color_name) AS e_product_name,
                        b.n_quantity AS n_do,
                        e.v_price,
                        ((b.n_quantity * e.v_price)) AS v_do
                    FROM tm_btb_distributor a
                    INNER JOIN tm_btb_distributor_item b ON (b.id_document = a.id)
                    INNER JOIN tr_product_base c ON (c.id = b.id_product)
                    INNER JOIN tr_color r ON (r.i_color = c.i_color AND c.id_company = r.id_company)
                    INNER JOIN tr_supplier d ON (d.i_supplier = a.i_supplier AND a.id_company = d.id_company)
                    INNER JOIN tm_opbb_distributor_item e ON (e.id_document = b.id_op_distributor AND b.id_product = e.id_product)
                    INNER JOIN tm_opbb_distributor f ON (f.id = e.id_document)
                    WHERE a.i_status::int = ANY (STRING_TO_ARRAY('$i_status', ',')::int[]) AND a.id_company = '$this->id_company'
                        AND a.d_sj_supplier BETWEEN '$date_from' AND '$date_to'
                    ORDER BY a.d_sj_supplier, b.id ASC
                ) x
                WHERE (
                    x.i_product ILIKE '%$search%' OR
                    x.e_supplier_name ILIKE '%$search%' OR
                    x.e_product_name ILIKE '%$search%' OR
                    x.i_op ILIKE '%$search%' OR
                    x.i_btb ILIKE '%$search%' OR
                    x.i_do ILIKE '%$search%'
                )
                $where
                $paginate
            SQL;

            if (@$type != null && $type == 'is_total') {
                $sql = <<<SQL
                    WITH CTE AS (
                        $sql
                    )
                    SELECT * FROM CTE x
                    WHERE (
                        x.i_product ILIKE '%$search%' OR
                        x.e_supplier_name ILIKE '%$search%' OR
                        x.e_product_name ILIKE '%$search%' OR
                        x.i_op ILIKE '%$search%' OR
                        x.i_do ILIKE '%$search%'
                    )
                    ORDER BY 1,2,3,4
                SQL;
            }

            // var_dump($sql);

            return $this->db->query($sql);
        } else if ($laporan == 'exp_daftar_barang') {
            $like = "AND (
                a.i_product_base ILIKE '%$search%' OR
                a.e_product_basename ILIKE '%$search%' OR
                c.e_nama_kelompok ILIKE '%$search%'
            ) ";

            $sql = <<<SQL
                SELECT a.d_daftar, a.i_product_base, a.e_product_basename,
                    /* CASE
                        WHEN a.id_class_product IN (2,3,4) THEN 'REGULER'
                        ELSE trim(REPLACE(e.e_class_name, e.id||'.', ''))
                    END AS e_kategori_produksi, */
                    g.e_nama_group_barang,
                    c.e_nama_kelompok,
                    f.e_style_name,
                    /* '' AS e_grade,
                    '' AS e_motif,*/
                    b.e_color_name,
                    d.e_status_produksi,
                    CASE WHEN a.f_jual = 't' THEN 'Aktif' ELSE 'Non Aktif' END AS f_sellable,
                    CASE WHEN a.f_beli = 't' THEN 'Aktif' ELSE 'Non Aktif' END AS f_buyable,
                    CASE WHEN a.f_pareto = 't' THEN 'Pareto' ELSE 'Non Pareto' END AS f_pareto,
                    CASE WHEN a.f_status = 't' THEN 'Aktif' ELSE 'Non Aktif' END AS f_status
                FROM tr_product_base a
                INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                INNER JOIN tr_kelompok_barang c on c.i_kode_kelompok = a.i_kode_kelompok and c.id_company = a.id_company
                INNER JOIN tr_status_produksi d on d.i_status_produksi = a.i_status_produksi
                LEFT JOIN tr_class_product e ON e.id = a.id_class_product
                LEFT JOIN tr_style f ON f.i_style = a.i_style AND f.id_company = a.id_company
                INNER JOIN tr_group_barang g ON g.i_kode_group_barang = a.i_kode_group_barang AND g.id_company = a.id_company
                WHERE a.id_company = $this->id_company AND a.d_daftar BETWEEN '$date_from' AND '$date_to' $where $like
                ORDER BY 1,2,3,4,5,6,7,8 $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_op_vs_do') {
            $sql = <<<SQL
                WITH cte AS (
                    SELECT b.id_product, id_op_distributor, sum(b.n_quantity) AS n_do
                    FROM tm_btb_distributor a
                    INNER JOIN tm_btb_distributor_item b ON (b.id_document = a.id)
                    WHERE a.i_status = '6' AND a.id_company = $this->id_company
                    GROUP BY 1,2
                    ORDER BY 2,1
                )
                SELECT c.i_product_base AS i_product, c.e_product_basename AS e_product_name, s.e_supplier_name, sum(a.n_quantity) AS n_op, sum(a.v_price * a.n_quantity) AS v_op,
                sum(COALESCE (d.n_do,0)) AS n_do, sum(a.v_price * COALESCE(d.n_do,0)) AS v_do, (sum(COALESCE (d.n_do,0)) / sum(a.n_quantity)) * 100 AS persen
                FROM tm_opbb_distributor_item a
                INNER JOIN tm_opbb_distributor b ON (b.id = a.id_document)
                INNER JOIN tr_product_base c ON (c.id = a.id_product)
                INNER JOIN tr_supplier s ON (s.i_supplier = b.i_supplier AND b.id_company = s.id_company)
                LEFT JOIN cte d ON (d.id_op_distributor = a.id_document AND a.id_product = d.id_product)
                WHERE b.id_company = $this->id_company AND b.i_status::int = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                AND b.d_document BETWEEN '$date_from' AND '$date_to' AND (
                    c.i_product_base ILIKE '%$search%' OR
                    c.e_product_basename ILIKE '%$search%' OR
                    s.e_supplier_name ILIKE '%$search%'
                )
                GROUP BY 1,2,3
                $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_rincian_pembelian') {
            if ($i_supplier != '0') {
                $where = " AND e.i_supplier = '$i_supplier' ";
            }

            $sql = <<<SQL
                SELECT DISTINCT
                    a.id,
                    COALESCE (b.i_nota_supplier,b.i_document) AS i_nota_supplier,
                    COALESCE (d.d_sj_supplier, b.d_document) AS d_nota_supplier,
                    d.i_document AS i_btb,
                    d.d_document AS d_btb,
                    d.i_sj_supplier,
                    COALESCE (d.d_sj_supplier, d.d_document) AS d_sj_supplier,
                    e.e_supplier_name,
                    f.i_product_base AS i_product,
                    concat(f.e_product_basename, ' ~ ', g.e_color_name) AS e_product_name,
                    a.n_quantity as n_qty,
                    round(a.v_price_manual,2) as v_price,
                    round(a.n_quantity * a.v_price_manual,2) as v_subtotal ,
                    round(a.v_diskon_1 + a.v_diskon_2 + a.v_diskon_3,2) as v_discount ,
                    round(a.v_dpp,2) AS v_dpp,
                    round(case when b.d_document < '2025-01-01' then a.v_dpp else a.v_dpp_lain END,2) as v_dpp_lain,
                    round(a.v_ppn,2) AS v_ppn,
                    round(a.v_netto,2) as v_netto
                FROM tm_faktur_pembelian_barang_jadi_item a
                INNER JOIN tm_faktur_pembelian_barang_jadi b on (b.id = a.id_document)
                INNER JOIN tm_btb_distributor_item c on (c.id_document = a.id_btb_distributor AND a.id_product = c.id_product)
                INNER JOIN tm_btb_distributor d on (d.id = c.id_document)
                inner join tr_supplier e on (e.id = b.id_supplier)
                inner join tr_product_base f on (f.id = c.id_product)
                INNER JOIN tr_color g ON (g.i_color = f.i_color AND f.id_company = g.id_company)
                WHERE
                    d.i_status = '6' AND b.i_status::int = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
                    AND b.id_company = '$this->id_company'
                    AND COALESCE (d.d_sj_supplier, d.d_document) BETWEEN '$date_from' AND '$date_to'
                    AND b.d_document BETWEEN '$date_from' AND '$date_to' AND (
                        f.i_product_base ILIKE '%$search%' OR
                        f.e_product_basename ILIKE '%$search%' OR
                        d.i_sj_supplier ILIKE '%$search%' OR
                        b.i_nota_supplier ILIKE '%$search%' OR
                        d.i_document ILIKE '%$search%' OR
                        e.e_supplier_name ILIKE '%$search%'
                    )
                    $where
                ORDER BY
                    5 ASC
                $paginate
            SQL;

            return $this->db->query($sql);
        }
    }

    public function get_supplier($cari)
    {
        return $this->db->query("SELECT i_supplier, UPPER(e_supplier_name) AS e_supplier_name FROM tr_supplier WHERE id_company = '$this->id_company' AND (i_supplier ILIKE '%$cari%' OR e_supplier_name ILIKE '%$cari%') ORDER BY 2,1");
    }

    public function data_export_op_vs_btb_dist($date_from, $date_to, $i_supplier, $i_status)
    {
        $where = '';
        if ($i_supplier != '0') {
            $where = " AND a.i_supplier = '$i_supplier' ";
        }

        $sql = "
            select a.i_document as i_document_op, to_char(a.d_document, 'DD FMmonth YYYY') as d_document_op,
            e.i_document as i_document_btb, to_char(e.d_document, 'DD FMmonth YYYY') as d_document_btb,
            c.i_product_base, c.e_product_basename, b.n_quantity as qty_op, d.n_quantity as qty_btb,
            f.e_supplier_name
            from tm_opbb_distributor a
            inner join tm_opbb_distributor_item b on a.id = b.id_document
            inner join tr_product_base c on b.id_product = c.id
            inner join tm_btb_distributor_item d on b.id_document = d.id_op_distributor and b.id_product = d.id_product
            inner join tm_btb_distributor e on d.id_document = e.id and a.i_status::int = ANY (STRING_TO_ARRAY('$i_status', ',')::int[])
            inner join tr_supplier f on a.i_supplier = f.i_supplier and a.id_company = f.id_company
            where a.id_company = $this->id_company
            and a.d_document between '$date_from' and '$date_to'
            $where
            order by 1 desc
        ";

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
}
/* End of file Mmaster.php */
