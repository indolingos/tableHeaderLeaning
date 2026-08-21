<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function get_CoA($q = '')
    {
        return $this->db->query(
            "SELECT DISTINCT * FROM (
                SELECT DISTINCT a.id as i_coa, i_coa as i_coa_id,
                CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),a.e_coa_name) ELSE coalesce(ab.e_bank_name,a.e_coa_name) END AS e_coa_name
                FROM tr_coa a
                /* INNER JOIN public.tr_rv_type b ON (
                    CASE WHEN b.f_kas_besar = TRUE THEN b.i_coa_group = a.i_coa ELSE b.i_coa_group = a.i_coa_ledger /* AND b.i_coa_group <> a.i_coa */ END
                ) */
                INNER JOIN public.tr_rv_type b ON b.id_kas_type = a.id_kas_type
                INNER JOIN public.tm_user_kas_rv c ON (c.i_rv_type = b.i_rv_type)
                INNER JOIN tr_bank_coa ab ON (ab.id_coa = a.id AND '$this->id_company' = ab.id_company AND current_date BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                WHERE a.f_status = 'true' AND ab.f_status = TRUE AND b.i_company = '$this->id_company' AND c.username = '$this->username'
                AND ab.id_area IN (
                    SELECT id_area FROM public.tm_user_area_kas WHERE id_company = '$this->id_company' AND username = '$this->username'
                )
                UNION ALL
                SELECT DISTINCT a.id as i_coa, i_coa as i_coa_id,
                CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),a.e_coa_name) ELSE coalesce(ab.e_bank_name,a.e_coa_name) END AS e_coa_name
                FROM tr_coa a
                INNER JOIN tr_bank_coa ab ON (ab.id_coa = a.id AND '$this->id_company' = ab.id_company AND current_date BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                /* INNER JOIN public.tr_pv_type b ON (
                    CASE WHEN b.f_kas_besar = TRUE THEN b.i_coa_group = a.i_coa ELSE b.i_coa_group = a.i_coa_ledger /* AND b.i_coa_group <> a.i_coa */ END
                ) */
                INNER JOIN public.tr_pv_type b ON b.id_kas_type = a.id_kas_type
                INNER JOIN public.tm_user_kas_pv c ON (c.i_pv_type = b.i_pv_type)
                WHERE a.f_status = 'true' AND ab.f_status = TRUE AND b.i_company = '$this->id_company' AND c.username = '$this->username'
                AND ab.id_area IN (
                    SELECT id_area FROM public.tm_user_area_kas WHERE id_company = '$this->id_company' AND username = '$this->username'
                )
            ) AS coa
            WHERE (i_coa_id ILIKE '%$q%' OR e_coa_name ILIKE '%$q%')
            ORDER BY 2 ASC;"
        );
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

    public function get_customer($id_company)
    {
        $sql = "
            select id, i_customer, replace(e_customer_name, '`', '') AS e_customer_name
            from tr_customer
            where f_status = true
            and id_company = $id_company
        ";

        return $this->db->query($sql);
    }

    public function data($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $i_brand, $laporan, $type, $check = '6', $no_limit = true, $check_nota = null, $periode = null, $i_supplier_group = null)
    {
        $tanggal_saldo  = date('Y-m-01', strtotime($date_from));
        $i_periode      = date('Ym', strtotime($date_from));
        $date_from      = date('Y-m-d', strtotime($date_from));
        $date_to        = date('Y-m-d', strtotime($date_to));
        $date_from_min_one        = date('Y-m-d', strtotime($date_from . '-1 day'));
        $date_to_nota   = date('Y-m-d', strtotime($date_to_nota));

        $where = '';
        $like = '';
        $and = '';
        $or = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        if ($laporan == 'exp_kas_bank') {
            if (strlen($search) > 0) {
                $like = "WHERE (
                    x.kode ILIKE '%$search%' OR
                    x.e_coa_name ILIKE '%$search%' OR
                    x.e_remark ILIKE '%$search%' OR
                    x.i_coa ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "WITH saldo_plus_transaction_min_one_day as (
                    SELECT
                        row_number() over() as no_urut,
                        '$i_coa'::int as i_coa,
                        (sum(debet + saldo) OVER(
                    ORDER by
                        x,
                        tanggal,
                        d_entry,
                        kode,
                        id) - sum(credit) OVER(
                    ORDER by
                        x,
                        tanggal,
                        d_entry,
                        kode,
                        id)) AS belance
                    FROM
                        (
                        SELECT
                            0 AS x,
                            0 AS id,
                            NULL AS kode,
                            null as area,
                            ('$tanggal_saldo')::date AS tanggal,
                            ('$tanggal_saldo')::date AS tanggal_bukti,
                            null as area_item,
                            'Saldo Awal '||CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),b.e_coa_name) ELSE coalesce(ab.e_bank_name,b.e_coa_name) END AS e_remark,
                            NULL AS i_coa,
                            NULL AS e_coa_name,
                            n_saldo_awal AS saldo,
                            0 AS debet,
                            0 AS credit,
                            ('$tanggal_saldo')::date AS d_entry
                        FROM tm_mutasi_saldoawal_coa a
                        INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                        LEFT JOIN tr_bank_coa ab ON (ab.id_coa = b.id AND a.id_company = ab.id_company AND '$tanggal_saldo' BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                        WHERE
                            e_mutasi_periode = '$i_periode'
                            AND a.id_company = '$this->id_company'
                            AND b.id = '$i_coa'
                        UNION ALL
                        SELECT
                            1 AS x,
                            b.i_rv_item AS id,
                            i_rv_id AS kode,
                            c.e_area as area,
                            a.d_rv AS tanggal,
                            b.d_bukti AS tanggal_bukti,
                            r.e_area as area_item,
                            b.e_remark,
                            d.i_coa,
                            d.e_coa_name,
                            0 AS saldo,
                            b.v_rv AS debet,
                            0 AS credit,
                            a.d_entry
                        FROM tm_rv a
                        INNER JOIN tm_rv_item b ON (b.i_rv = a.i_rv)
                        INNER JOIN tr_area c ON (c.id = a.i_area)
                        INNER JOIN tr_coa d ON (d.id = b.i_coa)
                        LEFT JOIN tr_area r on (r.id = b.i_area)
                        INNER JOIN (SELECT DISTINCT id_area FROM tm_user_area_kas WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.id_area = c.id)
                        WHERE a.i_status::int IN ($check)
                            AND a.d_rv BETWEEN '$tanggal_saldo' AND '$date_from_min_one'
                            AND a.i_company = '$this->id_company'
                            AND a.i_coa = '$i_coa'
                        UNION ALL
                        SELECT
                            1 AS x,
                            b.i_pv_item AS id,
                            i_pv_id AS kode,
                            c.e_area as area,
                            a.d_pv AS tanggal,
                            b.d_bukti AS tanggal_bukti,
                            r.e_area as area_item,
                            b.e_remark,
                            d.i_coa,
                            d.e_coa_name,
                            0 AS saldo,
                            0 AS debet,
                            b.v_pv AS credit,
                            a.d_entry
                        FROM tm_pv a
                        INNER JOIN tm_pv_item b ON (b.i_pv = a.i_pv)
                        INNER JOIN tr_area c ON (c.id = a.i_area)
                        LEFT JOIN tr_area r on (r.id = b.i_area)
                        INNER JOIN (SELECT DISTINCT id_area FROM tm_user_area_kas WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.id_area = c.id)
                        INNER JOIN tr_coa d ON (d.id = b.i_coa)
                        WHERE
                            a.i_status::int IN ($check)
                            AND a.d_pv BETWEEN '$tanggal_saldo' AND '$date_from_min_one'
                            AND a.i_company = '$this->id_company'
                            AND a.i_coa = '$i_coa'
                        UNION ALL
                        SELECT
                            3 AS x,
                            0 AS id,
                            NULL AS kode,
                            null as area,
                            /*(DATE_TRUNC('MONTH', */'$date_to'::date/*) + INTERVAL '1 month - 1 day')::date*/ AS tanggal,
                            /*(DATE_TRUNC('MONTH', */'$date_to'::date/*) + INTERVAL '1 month - 1 day')::date*/ AS tanggal_bukti,
                            null as area_item,
                            'Saldo Akhir' AS e_remark,
                            NULL AS i_coa,
                            NULL AS e_coa_name,
                            0 AS saldo,
                            0 AS debet,
                            0 AS credit,
                            /*(DATE_TRUNC('MONTH', */'$date_to'::date/*) + INTERVAL '1 month - 1 day')::date*/ AS d_entry
                    ) AS x
                    ORDER BY 1 DESC LIMIT 1
                )
                SELECT
                    id,
                    kode,
                    area,
                    tanggal,
                    e_remark_head,
                    tanggal_bukti,
                    area_item,
                    e_remark,
                    i_coa,
                    trim(e_coa_name) e_coa_name,
                    debet AS debet,
                    credit AS credit,
                    (sum(debet + saldo) OVER(
                ORDER by
                    x,
                    tanggal,
                    d_entry,
                    kode,
                    id) - sum(credit) OVER(
                ORDER by
                    x,
                    tanggal,
                    d_entry,
                    kode,
                    id)) AS belance
                FROM
                    (
                    SELECT
                        0 AS x,
                        0 AS id,
                        NULL AS kode,
                        null as area,
                        ('$tanggal_saldo')::date AS tanggal,
                        '' as e_remark_head,
                        ('$tanggal_saldo')::date AS tanggal_bukti,
                        null as area_item,
                        'Saldo Awal '||CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ',e_nomor_rekening),b.e_coa_name) ELSE coalesce(ab.e_bank_name,b.e_coa_name) END AS e_remark,
                        NULL AS i_coa,
                        NULL AS e_coa_name,
                        belance AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$tanggal_saldo')::date AS d_entry
                    FROM saldo_plus_transaction_min_one_day a
                    INNER JOIN tr_coa b ON (b.id = a.i_coa)
                    LEFT JOIN tr_bank_coa ab ON (ab.id_coa = b.id AND '$this->id_company' = ab.id_company AND '$tanggal_saldo' BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                    WHERE b.id = '$i_coa'
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_rv_item AS id,
                        i_rv_id AS kode,
                        c.e_area as area,
                        a.d_rv AS tanggal,
                        a.e_remark as e_remark_head,
                        b.d_bukti AS tanggal_bukti,
                        r.e_area as area_item,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        0 AS saldo,
                        b.v_rv AS debet,
                        0 AS credit,
                        a.d_entry
                    FROM
                        tm_rv a
                    INNER JOIN tm_rv_item b ON
                        (b.i_rv = a.i_rv)
                    INNER JOIN tr_area c ON
                        (c.id = a.i_area)
                    INNER JOIN tr_coa d ON
                        (d.id = b.i_coa)
                    LEFT JOIN tr_area r on (r.id = b.i_area)
                    INNER JOIN (SELECT DISTINCT i_area FROM tm_user_area WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.i_area = c.i_area)
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_rv BETWEEN '$date_from' AND '$date_to'
                        AND a.i_company = '$this->id_company'
                        AND a.i_coa = '$i_coa'
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_pv_item AS id,
                        i_pv_id AS kode,
                        c.e_area as area,
                        a.d_pv AS tanggal,
                        a.e_remark as e_remark_head,
                        b.d_bukti AS tanggal_bukti,
                        r.e_area as area_item,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        0 AS saldo,
                        0 AS debet,
                        b.v_pv AS credit,
                        a.d_entry
                    FROM
                        tm_pv a
                    INNER JOIN tm_pv_item b ON
                        (b.i_pv = a.i_pv)
                    INNER JOIN tr_area c ON
                        (c.id = a.i_area)
                    LEFT JOIN tr_area r on (r.id = b.i_area)
                    INNER JOIN (SELECT DISTINCT i_area FROM tm_user_area WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.i_area = c.i_area)
                    INNER JOIN tr_coa d ON
                        (d.id = b.i_coa)
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_pv BETWEEN '$date_from' AND '$date_to'
                        AND a.i_company = '$this->id_company'
                        AND a.i_coa = '$i_coa'
                    UNION ALL
                    SELECT
                        3 AS x,
                        0 AS id,
                        NULL AS kode,
                        null as area,
                        /*(DATE_TRUNC('MONTH', */'$date_to'::date/*) + INTERVAL '1 month - 1 day')::date*/ AS tanggal,
                        '' as e_remark_head,
                        /*(DATE_TRUNC('MONTH', */'$date_to'::date/*) + INTERVAL '1 month - 1 day')::date*/ AS tanggal_bukti,
                        null as area_item,
                        'Saldo Akhir' AS e_remark,
                        NULL AS i_coa,
                        NULL AS e_coa_name,
                        0 AS saldo,
                        0 AS debet,
                        0 AS credit,
                        /*(DATE_TRUNC('MONTH', */'$date_to'::date/*) + INTERVAL '1 month - 1 day')::date*/ AS d_entry
                ) AS x
                $like
                $paginate;"
            );
        } else if ($laporan == 'exp_kas_all') {
            if (strlen($search) > 0) {
                $like = "WHERE (
                    x.kode ILIKE '%$search%' OR
                    x.e_coa_name ILIKE '%$search%' OR
                    x.e_remark ILIKE '%$search%' OR
                    x.i_coa ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT
                    to_char(tanggal, 'MM') as bln,
                    id,
                    kode,
                    area,
                    tanggal,
                    tanggal_bukti,
                    e_remark,
                    i_coa,
                    trim(e_coa_name) e_coa_name,
                    i_coa_header,
                    trim(e_coa_name_header) e_coa_name_header,
                    debet AS debet,
                    credit AS credit,
                    case when i_coa_header <> lag(i_coa_header) OVER(
                    ORDER by
                        i_coa_header,
                        x,
                        tanggal,
                        d_entry,
                        kode,
                        id)
                    then
                        (saldo)
                    else
                        (sum(debet + saldo) OVER( PARTITION BY i_coa_header
                    ORDER by
                        i_coa_header,
                        x,
                        tanggal,
                        d_entry,
                        kode,
                        id) - sum(credit) OVER( PARTITION BY i_coa_header
                    ORDER by
                        i_coa_header,
                        x,
                        tanggal,
                        d_entry,
                        kode,
                        id))
                    end AS belance
                FROM
                    (
                    select
                        0 AS x,
                        0 AS id,
                        NULL AS kode,
                        null as area,
                        ('$date_from')::date AS tanggal,
                        ('$date_from')::date AS tanggal_bukti,
                        'Saldo Awal '||CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),b.e_coa_name) ELSE coalesce(ab.e_bank_name,b.e_coa_name) END AS e_remark,
                        null AS i_coa,
                        null AS e_coa_name,
                        b.i_coa as i_coa_header,
                        CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),b.e_coa_name) ELSE coalesce(ab.e_bank_name,b.e_coa_name) END as e_coa_name_header,
                        n_saldo_awal AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$date_from')::date AS d_entry
                    FROM tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                    LEFT JOIN tr_bank_coa ab ON (ab.id_coa = b.id AND a.id_company = ab.id_company AND '$date_from' BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                    WHERE e_mutasi_periode = '$i_periode'
                        AND a.id_company = '$this->id_company'
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_rv_item AS id,
                        i_rv_id AS kode,
                        e_area as area,
                        a.d_rv AS tanggal,
                        b.d_bukti AS tanggal_bukti,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        dd.i_coa as i_coa_header,
                        CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),dd.e_coa_name) ELSE coalesce(ab.e_bank_name,dd.e_coa_name) END as e_coa_name_header,
                        0 AS saldo,
                        b.v_rv AS debet,
                        0 AS credit,
                        a.d_entry
                    FROM
                        tm_rv a
                    INNER JOIN tm_rv_item b ON (b.i_rv = a.i_rv)
                    INNER JOIN tr_area c ON (c.id = a.i_area)
                    INNER JOIN tr_coa d ON (d.id = b.i_coa)
                    INNER JOIN tr_coa dd ON (dd.id = a.i_coa)
                    INNER JOIN (SELECT DISTINCT id_area FROM tm_user_area_kas WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.id_area = c.id)
                    LEFT JOIN tr_bank_coa ab ON (ab.id_coa = a.i_coa AND a.i_company = ab.id_company AND a.d_rv BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_rv BETWEEN '$date_from' AND '$date_to'
                        AND a.i_company = '$this->id_company'
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_pv_item AS id,
                        i_pv_id AS kode,
                        e_area as area,
                        a.d_pv AS tanggal,
                        b.d_bukti AS tanggal_bukti,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        dd.i_coa as i_coa_header,
                        CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),dd.e_coa_name) ELSE coalesce(ab.e_bank_name,dd.e_coa_name) END as e_coa_name_header,
                        0 AS saldo,
                        0 AS debet,
                        b.v_pv AS credit,
                        a.d_entry
                    FROM tm_pv a
                    INNER JOIN tm_pv_item b ON (b.i_pv = a.i_pv)
                    INNER JOIN tr_area c ON (c.id = a.i_area)
                    INNER JOIN tr_coa d ON (d.id = b.i_coa)
                    INNER JOIN tr_coa dd ON (dd.id = a.i_coa)
                    INNER JOIN (SELECT DISTINCT id_area FROM tm_user_area_kas WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.id_area = c.id)
                    LEFT JOIN tr_bank_coa ab ON (ab.id_coa = a.i_coa AND a.i_company = ab.id_company AND a.d_pv BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_pv BETWEEN '$date_from' AND '$date_to'
                        AND a.i_company = '$this->id_company'
                    UNION all
                    select
                        2 AS x,
                        0 AS id,
                        NULL AS kode,
                        null as area,
                        ('$date_to')::date AS tanggal,
                        ('$date_to')::date AS tanggal_bukti,
                        'Saldo Akhir '||CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),b.e_coa_name) ELSE coalesce(ab.e_bank_name,b.e_coa_name) END AS e_remark,
                        NULL AS i_coa,
                        null AS e_coa_name,
                        b.i_coa as i_coa_header,
                        CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name,' ~ ', e_nomor_rekening),b.e_coa_name) ELSE coalesce(ab.e_bank_name,b.e_coa_name) END as e_coa_name_header,
                        0 AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$date_to')::date AS d_entry
                    FROM tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                    LEFT JOIN tr_bank_coa ab ON (ab.id_coa = b.id AND a.id_company = ab.id_company AND '$date_to' BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
                    WHERE
                        e_mutasi_periode = '$i_periode'
                        AND a.id_company = '$this->id_company'
                ) AS x
                $like
                $paginate


                /* SELECT
                    to_char(tanggal, 'MM') as bln,
                    id,
                    kode,
                    area,
                    tanggal,
                    tanggal_bukti,
                    e_remark,
                    i_coa,
                    trim(e_coa_name) e_coa_name,
                    i_coa_header,
                    trim(e_coa_name_header) e_coa_name_header,
                    i_rv_type_id,
                    debet AS debet,
                    credit AS credit,
                    case when i_rv_type_id <> lag(i_rv_type_id) OVER(
                    ORDER by
                        i_rv_type_id,
                        x,
                        d_entry,
                        tanggal,
                        kode,
                        id)
                    then
                        (saldo)
                    else
                        (sum(debet + saldo) OVER( PARTITION BY i_rv_type_id
                    ORDER by
                        i_rv_type_id,
                        x,
                        d_entry,
                        tanggal,
                        kode,
                        id) - sum(credit) OVER( PARTITION BY i_rv_type_id
                    ORDER by
                        i_rv_type_id,
                        x,
                        d_entry,
                        tanggal,
                        kode,
                        id))
                    end AS belance
                FROM
                    (
                    SELECT
                        0 AS x,
                        0 AS id,
                        NULL AS kode,
                        null as area,
                        ('$date_from')::date AS tanggal,
                        ('$date_from')::date AS tanggal_bukti,
                        'Saldo Awal '||b.e_coa_name AS e_remark,
                        NULL AS i_coa,
                        null AS e_coa_name,
                        null as i_coa_header,
                        null as e_coa_name_header,
                        n_saldo_awal AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$date_from')::date AS d_entry,
                        i_rv_type_id
                    FROM
                        tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = b.i_coa_ledger and e.i_company = '$this->id_company'
                    WHERE
                        e_mutasi_periode = '$i_periode'
                        AND a.id_company = '$this->id_company'
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_rv_item AS id,
                        i_rv_id AS kode,
                        e_area as area,
                        a.d_rv AS tanggal,
                        b.d_bukti AS tanggal_bukti,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        dd.i_coa as i_coa_header,
                        dd.e_coa_name as e_coa_name_header,
                        0 AS saldo,
                        b.v_rv AS debet,
                        0 AS credit,
                        a.d_entry,
                        e.i_rv_type_id
                    FROM
                        tm_rv a
                    INNER JOIN tm_rv_item b ON
                        (b.i_rv = a.i_rv)
                    INNER JOIN tr_area c ON
                        (c.id = a.i_area)
                    INNER JOIN tr_coa d ON
                        (d.id = b.i_coa)
                    INNER JOIN tr_coa dd ON
                        (dd.id = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = dd.i_coa_ledger and e.i_company = '$this->id_company'
                    INNER JOIN (SELECT DISTINCT i_area FROM tm_user_area WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.i_area = c.i_area)
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_rv BETWEEN '$date_from' AND '$date_to'
                        AND a.i_company = '$this->id_company'
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_pv_item AS id,
                        i_pv_id AS kode,
                        e_area as area,
                        a.d_pv AS tanggal,
                        b.d_bukti AS tanggal_bukti,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        dd.i_coa as i_coa_header,
                        dd.e_coa_name as e_coa_name_header,
                        0 AS saldo,
                        0 AS debet,
                        b.v_pv AS credit,
                        a.d_entry,
                        e.i_pv_type_id
                    FROM
                        tm_pv a
                    INNER JOIN tm_pv_item b ON
                        (b.i_pv = a.i_pv)
                    INNER JOIN tr_area c ON
                        (c.id = a.i_area)
                    INNER JOIN (SELECT DISTINCT i_area FROM tm_user_area WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.i_area = c.i_area)
                    INNER JOIN tr_coa d ON
                        (d.id = b.i_coa)
                    INNER JOIN tr_coa dd ON
                        (dd.id = a.i_coa)
                    inner join public.tr_pv_type e on e.i_coa_group = dd.i_coa_ledger and e.i_company = '$this->id_company'
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_pv BETWEEN '$date_from' AND '$date_to'
                        AND a.i_company = '$this->id_company'
                    UNION ALL
                    SELECT
                        2 AS x,
                        0 AS id,
                        NULL AS kode,
                        null as area,
                        ('$date_to')::date AS tanggal,
                        ('$date_to')::date AS tanggal_bukti,
                        'Saldo Akhir '||b.e_coa_name AS e_remark,
                        NULL AS i_coa,
                        null AS e_coa_name,
                        null as i_coa_header,
                        null as e_coa_name_header,
                        0 AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$date_to')::date AS d_entry,
                        i_rv_type_id
                    FROM
                        tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = b.i_coa_ledger and e.i_company = '$this->id_company'
                    WHERE
                        e_mutasi_periode = '$i_periode'
                        AND a.id_company = '$this->id_company'
                ) AS x
                $like
                $paginate */;"
            );
        } else if ($laporan == 'alokasi_bm') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND ad.id_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "AND h.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    g.e_area ILIKE '%$search%' OR
                    coalesce(a.i_document_new, a.i_document) ILIKE '%$search%'
                    OR c.i_alokasi_id ILIKE '%$search%'
                    OR h.e_customer_name ILIKE '%$search%'
                    OR ts1.e_sales ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("SELECT distinct
                    c.i_alokasi,
                    g.i_area || ' - ' || initcap(g.e_area) as e_area_name,
                    h.i_customer as codee,
                    initcap(h.e_customer_name) as e_customer_name,
                    a.id as i_nota,
                    coalesce(a.i_document_new, a.i_document) AS i_document,
                    a.d_document,
                    a.n_customer_toplength,
                    ad.d_receive,
                    (COALESCE(ad.d_receive, (a.d_document + INTERVAL '1 day' * h.n_customer_toleransi)::date) + INTERVAL '1 day' * a.n_customer_toplength::int)::date AS d_jatuh_tempo,
                    f.e_rv_refference_type_name,
                    case
                        when f.i_rv_refference_type_id = 'TF' then tf.i_kum_id
                        else ''
                    end as tf,
                    case
                        when f.i_rv_refference_type_id = 'TN' then tn.i_tunai_id
                        else ''
                    end as tn,
                    case
                        when f.i_rv_refference_type_id = 'GR' then gr.i_giro_id
                        else ''
                    end as gr,
                    e.i_rv_id,
                    e.d_rv,
                    c.i_alokasi_id,
                    c.d_alokasi,
                    e.v_rv as jumlahbm,
                    b.v_jumlah as jumlahalokasi,
                    c.v_lebih as v_lebih,
                    a.v_bersih AS jumlah_nota,
                    b.v_sisa AS sisa_nota,
                    b.e_remark,
                    ts1.e_sales,
                    case
                        when f.i_rv_refference_type_id = 'TF' then d1.i_dt_id
                        when f.i_rv_refference_type_id = 'TN' then d2.i_dt_id
                        else d2.i_dt_id
                    end as i_dt_id
                from
                    tm_nota_penjualan a
                inner join tm_nota_penjualan_item ab on
                    (ab.id_document = a.id)
                inner join tr_product_base z on
                    (z.id = ab.id_product)
                inner join tm_sj_item ac on
                    (ac.id = ab.id_document_reff)
                inner join tm_sj ad on
                    (ad.id = ac.id_document)
                left join tr_salesman ts1 on ts1.id = a.id_salesman
                inner join tm_alokasi_piutang_item b on
                    (b.id_nota = a.id)
                inner join tm_alokasi_piutang c on
                    (c.i_alokasi = b.i_alokasi and c.i_status::int IN ($check))
                inner join tm_rv_item d on
                    (d.i_rv_item = c.i_rv_item)
                inner join tm_rv e on
                    (e.i_rv = c.i_rv)
                left join public.tr_rv_refference_type f on
                    (f.i_rv_refference_type = d.i_rv_refference_type)
                inner join tr_area g on
                    (g.id = ad.id_area)
                inner join tr_customer h on
                    (h.id = a.id_customer)
                left join tm_kum tf on
                    (tf.i_kum = d.i_rv_refference)
                left join tm_tunai tn on
                    (tn.i_tunai = d.i_rv_refference)
                left join tm_giro_masuk gr on
                    (gr.i_giro = d.i_rv_refference)
                left join tm_dt d1 on
                    (d1.i_dt = tf.i_dt)
                left join tm_dt d2 on
                    (d2.i_dt = tn.i_dt)
                left join tm_dt d3 on
                    (d3.i_dt = gr.i_dt)
                inner join public.tm_user_area u on
                    (u.id_area = ad.id_area
                        and u.username = '$this->username' and u.id_company = '$this->id_company')
                where
                    c.f_alokasi_cancel = 'f'
                    and c.id_company = '$this->id_company'
                    and c.d_alokasi between '$date_from' AND '$date_to'
                    $where $where_supplier_group $where_brand
                    $like
                order by
                    c.d_alokasi asc
                $paginate");
        } else if ($laporan == 'exp_opname_nota') {
            $where = '';
            if ($i_area != 0) {
                // $where = "AND j.id_area = '$i_area'";
                $where = "AND b.i_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND h.i_brand IN ($i_brand)";
            }

            $where_nota = '';
            if ($check_nota != null and $check_nota == 'nota') {
                $where_nota = "AND d_nota::DATE <= '$date_to_nota'::DATE";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "AND g.i_supplier_group = '$i_supplier_group'";
            }

            if ($check_nota != null and $check_nota == 'jatuh_tempo') {
                $where_nota = "AND d_jatuh_tempo_top::DATE <= '$date_to_nota'::DATE";
            }

            /* if ($check_nota != null and $check_nota == 'jatuh_tempo') {
                $orderby = "ORDER BY d_jatuh_tempo_top ASC";
            }else{
                $orderby = "ORDER BY d_nota ASC";
            } */

            if (strlen($search) > 0) {
                $like = " AND (
                    x.e_area_name ILIKE '%$search%' OR
                    x.i_sj ILIKE '%$search%' OR
                    x.i_nota ILIKE '%$search%' OR
                    x.codee ILIKE '%$search%' OR
                    x.e_customer_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT DISTINCT
                    e_area_name,
                    i_sj,
                    d_sj,
                    i_nota,
                    d_nota,
                    n_customer_toplength,
                    n_toleransi_pusat,
                    d_jatuh_tempo_top,
                    e_salesman_name,
                    codee,
                    e_customer_name,
                    e_customer_address,
                    e_city_name,
                    e_customer_phone,
                    pkp,
                    netto,
                    (COALESCE (v_future_bayar, 0) + sisa) sisa,
                    CASE
                        WHEN (v_future_bayar+sisa) >= netto THEN ''
                        ELSE e_remark
                    END AS e_remark,
                    CASE
                        WHEN (v_future_bayar+sisa) >= netto THEN 'Utuh'
                        ELSE status
                    END AS status,
                    '$date_to_nota' AS dto,
                    d_receive,
                    v_future_bayar
                FROM(
                    SELECT
                        coalesce(a.i_document_new, a.i_document) AS i_nota,
                        a.e_remark as e_remark,
                        b.i_area || ' - ' || initcap(b.e_area) AS e_area_name,
                        e.d_sj,
                        a.d_document as d_nota,
                        a.n_customer_toplength,
                        g.n_customer_toleransi AS n_toleransi_pusat,
                        a.d_jatuh_tempo,
                        CAST(coalesce(e.d_receive, (a.d_document + CAST(g.n_customer_toleransi || 'days' AS INTERVAL))) + CAST(a.n_customer_toplength || 'days' AS INTERVAL) AS date) AS d_jatuh_tempo_top,
                        f.i_sales || ' - ' || initcap(f.e_sales) AS e_salesman_name,
                        g.i_customer AS codee,
                        g.e_customer_name AS e_customer_name,
                        initcap(h.e_city_name) AS e_city_name,
                        g.e_customer_address,
                        g.e_customer_phone,
                        CASE
                            WHEN g.f_pkp = TRUE THEN 'Ya'
                            ELSE 'Tidak'
                        END AS pkp,
                        a.v_bersih AS netto,
                        a.v_sisa AS sisa,
                        CASE
                            WHEN a.v_bersih <> v_sisa THEN 'Sisa'
                            ELSE 'Utuh'
                        END AS status,
                        e.d_receive,
                        future_bayar.v_jumlah AS v_future_bayar,
                        /* STRING_AGG(DISTINCT i_sj, ',') as  */i_sj
                    FROM
                        tm_nota_penjualan a
                    /* INNER JOIN (
                        SELECT
                            DISTINCT id_document,
                            id_document_reff
                        FROM
                            tm_nota_penjualan_item) c ON
                        (c.id_document = a.id)
                    INNER JOIN (
                        SELECT
                            DISTINCT id, id_document,
                            id_document_reff
                        FROM
                            tm_sj_item) d ON
                        (d.id = c.id_document_reff)
                    INNER JOIN tm_sj e ON
                        (e.id = d.id_document)
                    INNER JOIN tm_spb j ON
                        (j.id = d.id_document_reff) */
                    INNER JOIN (
                        /* SELECT DISTINCT a.id_document, COALESCE (c.i_document_new,c.i_document) AS i_sj, c.d_document AS d_sj, c.d_receive
                        FROM tm_nota_penjualan_item a
                        INNER JOIN tm_sj_item b ON (b.id = a.id_document_reff)
                        INNER JOIN tm_sj c ON (c.id = b.id_document)
                        WHERE a.id_company = '$this->id_company' AND c.i_status = '6' */
                        SELECT a.id_document, string_agg(DISTINCT COALESCE (c.i_document_new,c.i_document),', ' ORDER BY COALESCE (c.i_document_new,c.i_document)) AS i_sj, string_agg(DISTINCT c.d_document::varchar,', ' ORDER BY c.d_document::varchar) AS d_sj, max(c.d_receive) AS d_receive
                        FROM tm_nota_penjualan_item a
                        INNER JOIN tm_sj_item b ON (b.id = a.id_document_reff)
                        INNER JOIN tm_sj c ON (c.id = b.id_document)
                        inner join tr_product_base h on h.id = a.id_product
                        WHERE a.id_company = $this->id_company AND c.i_status = '6' $where_brand --and c.i_document IN ('SJ-2407-0103','SJ-2407-0110','SJ-2407-0161','SJ-2407-0344') --AND a.id_document = 76657
                        GROUP BY 1
                    ) e ON (e.id_document = a.id)
                    INNER JOIN tr_area b ON
                        (b.id = a.id_area)
                    INNER JOIN tr_salesman f ON
                        (f.id = a.id_salesman)
                    INNER JOIN tr_customer g ON
                        (g.id = a.id_customer)
                    LEFT JOIN tr_city h ON
                        (h.id = g.id_city)
                    inner join public.tm_user_area u on
                        (u.id_area = b.id and u.username = '$this->username')
                    LEFT JOIN (
                                SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                                FROM tm_alokasi_piutang_item a
                                INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                                WHERE b.d_alokasi::date > '$date_to_nota'
                                    AND b.i_status  = '6' AND b.id_company = '$this->id_company'
                                GROUP BY 1
                    ) future_bayar ON future_bayar.id_nota = a.id
                    WHERE
                        a.i_status::int IN ($check)
                        /* AND v_sisa > 0 */
                        AND a.id_company = '$this->id_company' $where $where_supplier_group
                    /* GROUP BY 1,2,3,4,5,6,7,8,9,10,
                            11,12,13,14,15,16,17,18,19,20,
                            21 */
                ) AS x
                WHERE COALESCE (v_future_bayar,0) + sisa > 0
                $where_nota
                $like
                ORDER BY d_jatuh_tempo_top ASC
                $paginate;"
            );
        } else if ($laporan == 'exp_opname_nota_hutang') {
            $where = '';
            $where_nota = '';
            $where_faktur = '';
            $where_faktur_supplier = '';
            // if ($check_nota != null and $check_nota == 'nota') {
            //     /* $where_nota = "AND a.d_nota::DATE <= '$date_to_nota'::DATE";
            //     $where_faktur = "AND a.d_document::DATE <= '$date_to_nota'::DATE"; */
            //     }

            // var_dump($date_to_nota);
            $where_faktur_supplier = "AND a.d_faktur_supplier::DATE <= '$date_to_nota'::DATE";

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND h.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    x.e_supplier_name ILIKE '%$search%' OR
                    x.i_op ILIKE '%$search%' OR
                    x.i_btb ILIKE '%$search%' OR
                    x.i_nota ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT *, CASE WHEN v_sisa >= v_total THEN 'Utuh' ELSE 'Cicil' END AS status, '$date_to_nota' AS d_to
                FROM (
                    SELECT DISTINCT
                        a.e_supplier_name,
                        a.i_supplier,
                        CASE WHEN d.f_pkp = TRUE THEN 'PKP' ELSE 'Non-PKP' END AS pkp,
                        a.n_top ||' Hari' n_top,
                        p.i_op,
                        p.d_op,
                        string_agg(concat(c.i_btb,'/',c.i_sj_supplier),', ') AS i_btb,
                        string_agg(DISTINCT COALESCE(c.d_sj_supplier, c.d_btb)::varchar,', ') AS d_btb,
                        COALESCE (a.i_faktur_supplier,a.i_nota) AS i_nota,
                        COALESCE (a.d_faktur_supplier,a.d_nota) AS d_nota,
                        a.d_jatuh_tempo,
                        a.v_total,
                        a.v_sisa + COALESCE (v.v_jumlah,0) AS v_sisa
                    FROM tm_notabtb a
                    INNER JOIN (
                        SELECT DISTINCT id_btb, id_nota
                        FROM tm_notabtb_item WHERE id_company = '$this->id_company'
                        ORDER BY 2
                    ) b ON (b.id_nota = a.id)
                    INNER JOIN tm_btb c ON (c.id = b.id_btb AND c.i_status = '6')
                    INNER JOIN (
                        SELECT DISTINCT a.id_btb, c.i_op, c.d_op
                        FROM tm_btb_item a
                        INNER JOIN tm_opbb_item b ON (b.id_op = a.id_op AND a.i_material = b.i_material)
                        INNER JOIN tm_opbb c ON (c.id = b.id_op)
                        WHERE c.id_company = '$this->id_company' AND c.i_status = '6'
                        ORDER BY 1
                    ) p ON (p.id_btb = b.id_btb)
                    INNER JOIN tr_supplier d ON (
                        d.i_supplier = a.i_supplier AND a.id_company = d.id_company
                    )
                    LEFT JOIN (
                        SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                        FROM tm_alokasi_hutang_item a
                        INNER JOIN tm_alokasi_hutang b ON b.i_alokasi = a.i_alokasi
                        WHERE b.d_alokasi::date > '$date_to_nota' AND b.i_status  = '6' AND b.id_company = '$this->id_company' AND a.table_name = 'tm_notabtb'
                        GROUP BY 1
                    ) v ON v.id_nota = a.id
                    WHERE a.id_company = '$this->id_company' AND a.i_status::int IN ($check)
                        $where_faktur_supplier
                    GROUP BY 1,2,3,4,5,6,9,10,11,12,13
                    UNION ALL
                    /* makloon barang jadi */
                    SELECT p.e_supplier_name, p.i_supplier, CASE WHEN p.f_pkp = TRUE THEN 'PKP' ELSE 'Non-PKP' END AS pkp, p.n_supplier_toplength ||' Hari' n_top,
                        q.i_op, q.d_op, string_agg(DISTINCT q.i_btb,', ') AS i_btb, string_agg(DISTINCT q.d_btb::varchar,', ') AS d_btb,
                        COALESCE (a.i_faktur_supplier,a.i_document) AS i_nota, COALESCE (a.d_faktur_supplier, a.d_document) AS d_faktur_supplier,
                        a.d_jatuh_tempo, a.v_total_netto, a.v_sisa + COALESCE (v.v_jumlah,0) AS v_sisa
                    FROM tm_faktur_makloon_barang_jadi a
                    INNER JOIN tr_supplier p ON p.id = a.id_supplier
                    LEFT JOIN (
                        SELECT DISTINCT b.i_document AS i_op, b.d_document AS d_op,
                        COALESCE(
                            NULLIF(concat(c.i_document,'/'||c.i_sj_supplier),''),
                            NULLIF(concat(d.i_document,'/'||d.i_sj_supplier),''),
                            NULLIF(concat(e.i_document,'/'||e.i_sj_supplier),''),
                            NULLIF(concat(f.i_document,'/'||f.i_sj_supplier),'')
                        ) AS i_btb,
                        COALESCE(c.d_document, d.d_document, e.d_document, f.d_document) AS d_btb, a.table_name, a.id_document
                        FROM tm_faktur_makloon_barang_jadi_item a
                        LEFT JOIN tm_order_makloon_barang_jadi b ON (b.id = a.id_om)
                        LEFT JOIN tm_masuk_qc c ON (c.id = a.id_document_ref AND a.table_name = 'tm_masuk_qc')
                        LEFT JOIN tm_masuk_gudang_jadi d ON (d.id = a.id_document_ref AND a.table_name = 'tm_masuk_gudang_jadi')
                        LEFT JOIN (
                            SELECT DISTINCT a.id, a.i_document, a.d_document, string_agg(DISTINCT COALESCE(b.i_document_sj_kirim,a.i_document_supplier),', ') AS i_sj_supplier
                            FROM tm_masuk_makloon_packing a
                            INNER JOIN tm_masuk_makloon_packing_item b ON (b.id_document = a.id)
                            WHERE a.id_company = $this->id_company AND a.i_status = '6'
                            GROUP BY 1,2,3
                            ORDER BY 1
                        ) e ON (e.id = a.id_document_ref AND a.table_name = 'tm_masuk_makloon_packing')
                        LEFT JOIN (
                            SELECT DISTINCT a.id, a.i_document, a.d_document, string_agg(DISTINCT COALESCE(trim(b.i_document_sj_kirim),trim(a.i_document_supplier)),', ') AS i_sj_supplier
                            FROM tm_masuk_makloonqcset a
                            INNER JOIN tm_masuk_makloonqcset_item b ON (b.id_document = a.id)
                            WHERE a.id_company = $this->id_company AND a.i_status = '6'
                            GROUP BY 1,2,3
                            ORDER BY 1
                        ) f ON (f.id = a.id_document_ref AND a.table_name = 'tm_masuk_makloonqcset')
                        WHERE b.id_company = $this->id_company
                    ) q ON (q.id_document = a.id)
                    LEFT JOIN (
                        SELECT id_nota, sum(a.v_jumlah) AS v_jumlah FROM (
                            SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                            FROM tm_alokasi_hutang_item a
                            INNER JOIN tm_alokasi_hutang b ON b.i_alokasi = a.i_alokasi
                            WHERE b.d_alokasi::date > '$date_to_nota' AND b.i_status  = '6' AND b.id_company = '$this->id_company' AND a.table_name = 'tm_faktur_makloon_barang_jadi'
                            GROUP BY 1
                            UNION ALL
                            SELECT b.id_nota,
                                sum(b.v_biaya_pph) as v_alokasi_pph
                            FROM produksi.tm_alokasi_biaya_pph a
                            INNER JOIN produksi.tm_alokasi_biaya_pph_item b on (b.i_alokasi = a.i_alokasi)
                            WHERE a.d_alokasi::date > '$date_to_nota'
                                AND i_status = '6'
                                AND a.id_company = '$this->id_company'
                                and a.e_table_name = 'tr_supplier'  AND b.e_table_name = 'tm_faktur_makloon_barang_jadi'
                                GROUP BY 1
                        ) a
                        GROUP BY 1
                    ) v ON v.id_nota = a.id
                    WHERE a.id_company = '$this->id_company'
                        $where_faktur_supplier
                        AND a.i_status::int IN ($check)
                    GROUP BY 1,2,3,4,5,6,9,10,11,12,13
                    UNION ALL
                    /**makloon material */
                    SELECT p.e_supplier_name, p.i_supplier, CASE WHEN p.f_pkp = TRUE THEN 'PKP' ELSE 'Non-PKP' END AS pkp, p.n_supplier_toplength ||' Hari' n_top,
                        b.i_op, b.d_op, string_agg(DISTINCT b.i_btb,', ') AS i_btb, string_agg(DISTINCT b.d_btb::varchar,', ') AS d_btb,
                        COALESCE (a.i_faktur_supplier, a.i_document) AS i_nota, COALESCE (a.d_faktur_supplier, a.d_document) AS d_nota,
                        a.d_jatuh_tempo,
                        a.v_total_netto,
                        a.v_sisa + COALESCE (v.v_jumlah,0) AS v_sisa
                    FROM tm_faktur_makloon_material a
                    INNER JOIN tr_supplier p ON p.id = a.id_supplier
                    LEFT JOIN (
                    SELECT DISTINCT a.id_document, e.i_document AS i_op, d.d_document AS d_op, string_agg(DISTINCT NULLIF(concat(b.i_document,'/'||b.i_document_supplier),''),', ') AS i_btb, COALESCE(b.d_supplier, b.d_document) AS d_btb
                    FROM tm_faktur_makloon_material_item a
                    INNER JOIN tm_masuk_makloon b ON (b.id = a.id_document_ref)
                    INNER JOIN tm_masuk_makloon_item c ON (c.id_document = b.id)
                    INNER JOIN tm_keluar_makloon d ON (d.id = c.id_document_reff)
                    LEFT JOIN tm_order_makloon_material e ON (e.id_document_ref = d.id AND e.table_name = 'tm_keluar_makloon')
                    WHERE b.i_status = '6' --AND b.id_company = $this->id_company
                    GROUP BY 1,2,3,5
                    ORDER BY 1
                    ) b ON (b.id_document = a.id)
                    LEFT JOIN (
                        SELECT id_nota, sum(a.v_jumlah) AS v_jumlah FROM (
                            SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                            FROM tm_alokasi_hutang_item a
                            INNER JOIN tm_alokasi_hutang b ON b.i_alokasi = a.i_alokasi
                            WHERE b.d_alokasi::date > '$date_to_nota' AND b.i_status  = '6' AND b.id_company = '$this->id_company' AND a.table_name = 'tm_faktur_makloon_material'
                            GROUP BY 1
                            UNION ALL
                            SELECT b.id_nota,
                                sum(b.v_biaya_pph) as v_alokasi_pph
                            FROM produksi.tm_alokasi_biaya_pph a
                            INNER JOIN produksi.tm_alokasi_biaya_pph_item b on (b.i_alokasi = a.i_alokasi)
                            WHERE a.d_alokasi::date > '$date_to_nota'
                                AND i_status = '6'
                                AND a.id_company = '$this->id_company'
                                and a.e_table_name = 'tr_supplier'  AND b.e_table_name = 'tm_faktur_makloon_material'
                                GROUP BY 1
                        ) a
                        GROUP BY 1
                    ) v ON v.id_nota = a.id
                    WHERE a.id_company = '$this->id_company'
                        $where_faktur_supplier
                        AND a.i_status::int IN ($check)
                    GROUP BY 1,2,3,4,5,6,9,10,11,12,13
                ) x WHERE v_sisa > 0 $like
                ORDER BY d_jatuh_tempo
                $paginate;"
            );
        } else if ($laporan == 'exp_opname_meterai') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND j.id_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_nota = '';
            if ($check_nota != null and $check_nota == 'nota') {
                $where_nota = "AND d_nota::DATE <= '$date_to_nota'::DATE";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "AND g.i_supplier_group = '$i_supplier_group'";
            }

            /* if ($check_nota != null and $check_nota == 'jatuh_tempo') {
                $where_nota = "AND d_jatuh_tempo_top::DATE <= '$date_to_nota'::DATE";
            } */

            /* if ($check_nota != null and $check_nota == 'jatuh_tempo') {
                $orderby = "ORDER BY d_jatuh_tempo_top ASC";
            }else{
                $orderby = "ORDER BY d_nota ASC";
            } */

            if (strlen($search) > 0) {
                $like = " AND (
                    x.e_area_name ILIKE '%$search%' OR
                    x.i_sj ILIKE '%$search%' OR
                    x.i_nota ILIKE '%$search%' OR
                    x.codee ILIKE '%$search%' OR
                    x.e_customer_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT DISTINCT
                    e_area_name,
                    i_sj,
                    d_sj,
                    i_nota,
                    d_nota,
                    n_customer_toplength,
                    n_toleransi_pusat,
                    d_jatuh_tempo_top,
                    e_salesman_name,
                    codee,
                    e_customer_name,
                    e_customer_address,
                    e_city_name,
                    e_customer_phone,
                    pkp,
                    netto,
                    (COALESCE (v_future_bayar, 0) + sisa) sisa,
                    CASE
                        WHEN (v_future_bayar+sisa) >= netto THEN ''
                        ELSE e_remark
                    END AS e_remark,
                    CASE
                        WHEN (v_future_bayar+sisa) >= netto THEN 'Utuh'
                        ELSE status
                    END AS status,
                    '$date_to_nota' AS dto,
                    d_receive,
                    v_future_bayar
                FROM(
                    SELECT
                        coalesce(a.i_document_new, a.i_document) AS i_nota,
                        a.e_remark as e_remark,
                        b.i_area || ' - ' || initcap(b.e_area) AS e_area_name,
                        /*j.i_document as i_spb,
                        j.d_document as d_spb,
                        e.i_document as i_sj,*/
                        e.d_document as d_sj,
                        a.d_document as d_nota,
                        a.n_customer_toplength,
                        g.n_customer_toleransi AS n_toleransi_pusat,
                        a.d_jatuh_tempo,
                        CAST(coalesce(e.d_receive, (a.d_document + CAST(g.n_customer_toleransi || 'days' AS INTERVAL))) + CAST(a.n_customer_toplength || 'days' AS INTERVAL) AS date) AS d_jatuh_tempo_top,
                        f.i_sales || ' - ' || initcap(f.e_sales) AS e_salesman_name,
                        g.i_customer AS codee,
                        g.e_customer_name AS e_customer_name,
                        initcap(h.e_city_name) AS e_city_name,
                        g.e_customer_address,
                        g.e_customer_phone,
                        CASE
                            WHEN g.f_pkp = TRUE THEN 'Ya'
                            ELSE 'Tidak'
                        END AS pkp,
                        a.v_meterai AS netto,
                        a.v_meterai_sisa AS sisa,
                        CASE
                            WHEN a.v_bersih <> v_sisa THEN 'Sisa'
                            ELSE 'Utuh'
                        END AS status,
                        e.d_receive,
                        future_bayar.v_jumlah AS v_future_bayar,
                        STRING_AGG(DISTINCT coalesce(e.i_document_new, e.i_document), ',') as i_sj
                    FROM
                        tm_nota_penjualan a
                    INNER JOIN (
                        SELECT
                            DISTINCT id_document,
                            id_document_reff
                        FROM
                            tm_nota_penjualan_item) c ON
                        (c.id_document = a.id)
                    INNER JOIN (
                        SELECT
                            DISTINCT id, id_document,
                            id_document_reff
                        FROM
                            tm_sj_item) d ON
                        (d.id = c.id_document_reff)
                    INNER JOIN tm_sj e ON
                        (e.id = d.id_document)
                    INNER JOIN tm_spb j ON
                        (j.id = d.id_document_reff)
                    INNER JOIN tr_area b ON
                        (b.id = e.id_area)
                    INNER JOIN tr_salesman f ON
                        (f.id = j.id_salesman)
                    INNER JOIN tr_customer g ON
                        (g.id = e.id_customer)
                    INNER JOIN tr_city h ON
                        (h.id = g.id_city)
                    inner join public.tm_user_area u on
                        (u.id_area = b.id and u.username = '$this->username')
                    LEFT JOIN (
                                SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                                FROM tm_alokasimt_item a
                                INNER JOIN tm_alokasimt b ON b.i_alokasimt = a.i_alokasimt
                                WHERE b.d_alokasimt::date > '$date_to_nota'
                                    AND b.i_status  = '6'
                                GROUP BY 1
                    ) future_bayar ON future_bayar.id_nota = a.id
                    WHERE
                        a.i_status::int IN ($check)
                        /* AND v_sisa > 0 */
                        AND a.id_company = '$this->id_company' $where $where_supplier_group
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,
                            11,12,13,14,15,16,17,18,19,20,
                            21
                ) AS x
                WHERE COALESCE (v_future_bayar,0) + sisa > 0
                $where_nota
                $like
                ORDER BY d_jatuh_tempo_top ASC
                $paginate;"
            );
        } else if ($laporan == 'exp_ikhp') {
            $dfrom  = date('Y-m-d', strtotime($date_from));
            $dto    = date('Y-m-d', strtotime($date_to));

            $dtod = date('Y-m-t', strtotime($dto));
            $dtotod = date('Y-m-01', strtotime('+1 month', strtotime(date('Y-m', strtotime($dtod)))));
            /* var_dump($i_area);
            die; */
            $i_area = $this->db->query("SELECT id AS i_area FROM tr_area WHERE i_area = '$i_area' AND $this->id_company = ANY(id_company) ")->row()->i_area;

            if ($dto == $dtod) {
                $this->db->query(
                    "INSERT INTO produksi.tm_saldo_ikhp
                    (id_company, d_ikhp, i_area, v_saldo_tunai, v_saldo_giro, d_entry)
                    SELECT $this->id_company, '$dtotod', $i_area, saldo_akhir_tunai, saldo_akhir_giro, now() from	(
                        select
                        ROW_NUMBER () OVER (ORDER BY tanggal),
                        *
                        from produksi.f_perhitungan_ikhp ($this->id_company,$i_area,'$dfrom','$dto','$check') order by 1 desc limit 1 ) t
                    ON CONFLICT (id_company, d_ikhp, i_area) DO UPDATE
                    SET v_saldo_tunai = excluded.v_saldo_tunai, v_saldo_giro = excluded.v_saldo_giro, d_update = now()
                    "
                );
            }
            if (strlen($search) > 0) {
                $like = "WHERE (
                    e_remark ILIKE '%$search%' OR
                    kode ILIKE '%$search%' OR
                    tanggal::text ILIKE '%$search%'
                ) ";
            }

            return $this->db->query("SELECT * from produksi.f_perhitungan_ikhp ($this->id_company,$i_area,'$dfrom','$dto', '$check') $like $paginate;", FALSE);
        } else if ($laporan == 'ar-reportkartupiutang') {
            $dfrom  = date('Y-m-d', strtotime($date_from));
            $dto    = date('Y-m-d', strtotime($date_to));

            $id_company = $this->id_company;
            $jangka_awal = date('Y-m-01', strtotime('9999-01-01'));
            $jangka_akhir = date('Y-m-d', strtotime("$dfrom -1 days"));
            $periode = date('Ym', strtotime($dfrom));

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_and = '';
            $_id_customer = 0;
            if (isset($id_customer) > 0) {
                $_id_customer = isset($id_customer);
                $where_and = " AND a.id_customer=$_id_customer";
            }

            if ($i_area > 0) {
                $where_and = " AND c.id=$i_area";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    i_customer ILIKE '%$search%' OR
                    e_customer_name ILIKE '%$search%'OR
                    e_area ILIKE '%$search%'
                ) ";
            }

            $sql = <<<SQL
                SELECT ROW_NUMBER() OVER() AS no,
                    b.i_customer,
                    b.e_customer_name,
                    c.e_area,
                    a.v_saldo_awal,
                    a.v_nota,
                    a.v_alokasi_bm,
                    a.v_alokasi_kn_retur,
                    a.v_alokasi_kn,
                    a.v_alokasi_hl,
                    a.v_alokasi_pph,
                    a.v_saldo_akhir
                FROM f_mutasi_piutang(
                    $id_company, '$periode', '$jangka_awal', '$jangka_akhir', '$dfrom', '$dto', $_id_customer
                ) a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                INNER JOIN tr_area c ON c.id = b.id_area
                WHERE a.id_company = $id_company $where_supplier_group
                    /* AND b.f_status = 't' */
                    $where_and $like
                ORDER BY e_area, e_customer_name ASC $paginate
            SQL;

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'targetcollection') {

            $id_company = $this->id_company;

            $_periode = date('Ym');
            if ($periode != '') {
                $_periode = str_replace("-", "", $periode);
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    e_area ILIKE '%$search%'
                ) ";
            }

            //     $sql = <<<SQL
            //             /** cari summary bayar/telat bayar dari periode tertentu */
            //             WITH CTE AS (
            //                         SELECT d.i_area, f_telat, sum(a.v_jumlah) AS v_jumlah
            //                         FROM tm_alokasi_piutang_item a
            //                         INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
            //                         INNER JOIN tr_customer c ON c.id = b.id_customer
            //                         INNER JOIN tr_area d ON d.id = c.id_area
            //                         INNER JOIN tm_nota_penjualan e ON e.id = a.id_nota,
            //                             LATERAL (SELECT (d_alokasi > e.d_jatuh_tempo)::bool AS f_telat) AS q_telat
            //                         WHERE b.i_status = '6'
            //                             AND to_char(b.d_alokasi, 'YYYYMM') = '$_periode'
            //                             AND to_char(e.d_jatuh_tempo, 'YYYYMM') <= '$_periode'
            //                             AND b.id_company = $id_company
            //                         GROUP BY 1,2
            //             )
            //             SELECT a.id AS id_area, a.e_area,
            //                     COALESCE (t.v_target, 0)::NUMERIC AS v_target,
            //                     COALESCE (t.v_target - v_total, 0)::NUMERIC AS v_belum_bayar,
            //                     COALESCE (c.v_jumlah, 0)::NUMERIC AS v_bayar,
            //                     COALESCE (persen_bayar.n_persen, 0)::numeric n_persen_bayar,
            //                     COALESCE (d.v_jumlah, 0)::NUMERIC AS v_bayar_telat,
            //                     COALESCE (persen_bayar_telat.n_persen, 0)::numeric n_persen_bayar_telat,
            //                     COALESCE (v_total, 0)::NUMERIC AS v_total,
            //                     COALESCE (persen_total.n_persen, 0)::numeric AS n_persen_total
            //             FROM tr_area a
            //             LEFT JOIN (
            //                         SELECT c.i_area, sum(a.v_sisa) AS v_target
            //                         FROM tm_nota_penjualan a
            //                         INNER JOIN tr_customer b ON b.id = a.id_customer
            //                         INNER JOIN tr_area c ON c.id = b.id_area
            //                         WHERE i_status = '6'
            //                             AND to_char(d_jatuh_tempo, 'YYYYMM') <= '$_periode'
            //                             AND a.id_company = $id_company
            //                         GROUP BY 1
            //             ) b ON b.i_area = a.i_area
            //             LEFT JOIN CTE c ON c.i_area = a.i_area AND c.f_telat = 'f'
            //             LEFT JOIN CTE d ON d.i_area = a.i_area AND d.f_telat = 't'
            //             LEFT JOIN (
            //                 SELECT id_area, sum(v_target) AS v_target
            //                 FROM tm_target_collection
            //                 WHERE id_company = $id_company AND e_periode = '$_periode'
            //                 GROUP BY 1
            //             ) t ON t.id_area = a.id,
            //             LATERAL (SELECT (COALESCE (c.v_jumlah, 0)/NULLIF(t.v_target, 0)* 100) AS n_persen) persen_bayar,
            //             LATERAL (SELECT (COALESCE (d.v_jumlah, 0)/NULLIF(t.v_target, 0)* 100) AS n_persen) persen_bayar_telat,
            //             LATERAL (SELECT (COALESCE (c.v_jumlah,0)) + COALESCE (d.v_jumlah, 0) AS v_total) q_total,
            //             LATERAL (SELECT (COALESCE (v_total/NULLIF(t.v_target, 0)* 100)) n_persen) persen_total
            //             WHERE f_status = 't'
            //                 AND '$id_company' = any(id_company) $where_and AND (a.e_area ILIKE '%$search%')
            //             ORDER BY e_area ASC $paginate
            // SQL;

            $sql = <<<SQL
                SELECT a.id_area, b.i_area||' ~ '||b.e_area AS e_area,
                    sum(v_target) AS v_target, sum(v_sisa) AS v_belum_bayar,
                    sum(v_tidak_telat) AS v_bayar, sum(v_tidak_telat) / nullif(sum(v_target),0) * 100 as n_persen_bayar,
                    sum(v_telat) AS v_bayar_telat, sum(v_telat) / nullif(sum(v_target),0) * 100 as n_persen_bayar_telat,
                    sum(v_realisasi) AS v_total, sum(v_realisasi) / nullif(sum(v_target),0) * 100 as n_persen_total
                FROM f_perhitungan_target_collection('$id_company', '$_periode') a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tr_customer c on c.id = a.id_customer
                WHERE TRUE $where_supplier_group $like
                GROUP BY 1,2
                ORDER BY 1,2
                $paginate
            SQL;

            /* var_dump($sql);
            die; */

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'targetcollectionsalesman') {

            $id_company = $this->id_company;

            $_periode = date('Ym');
            if ($periode != '') {
                $_periode = str_replace("-", "", $periode);
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND c.i_supplier_group = '$i_supplier_group'";
            }

            if ($i_supplier_group == '0') {
                $where_supplier_group = "";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    i_sales ILIKE '%$search%' OR
                    e_sales ILIKE '%$search%'
                ) ";
            }

            $sql = <<<SQL
                    SELECT b.i_sales||' ~ '||b.e_sales AS e_sales,
                        sum(v_target) AS v_target, sum(v_sisa) AS v_sisa,
                        sum(v_tidak_telat) AS v_tidak_telat, sum(v_tidak_telat) / nullif(sum(v_target),0) * 100 as p_tidak_telat,
                        sum(v_telat) AS v_telat, sum(v_telat) / nullif(sum(v_target),0) * 100 as p_telat,
                        sum(v_realisasi) AS v_realisasi, sum(v_realisasi) / nullif(sum(v_target),0) * 100 as p_realisasi
                    FROM f_perhitungan_target_collection('$id_company', '$_periode') a
                    INNER JOIN tr_salesman b ON (b.id = a.id_salesman)
                    INNER JOIN tr_customer c on c.id = a.id_customer
                    WHERE TRUE $where_supplier_group $like
                    GROUP BY 1
                    ORDER BY 1
                    $paginate
                SQL;

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'hitungplafon') {
            $dfrom  = date('Ym', strtotime($date_from));
            $dto    = date('Ym', strtotime($date_to));
            $id_company = $this->id_company;

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND a.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                // $search = replace_kutip($search);
                $like = " AND (
                    e_area ILIKE '%$search%' OR
                    e_customer_name ILIKE '%$search%'
                ) ";
            }

            $sql = "select id_area, e_area, i_customer, e_customer_name, d_signin, n_customer_toplength, e_kategori, n_index, n_ratatelat, v_totalpenjualan, v_maxpenjualan, v_ratapenjualan, v_plafonn, v_plafonsblmnya, periodeawal, periodeakhir from (
                select
                    distinct on
                    (id_customer) data.*,
                    case
                        when v_ratapenjualan isnull then 0
                        else
                    cast(n_index * v_ratapenjualan as integer)
                    end as v_plafonn,
                    v_plafon as v_plafonsblmnya,
                    '$dfrom' as periodeawal,
                    '$dto' as periodeakhir
                from
                    (
                    select
                        a.id_area,
                        area.e_area,
                        a.id as id_customer,
                        a.i_customer,
                        e_customer_name,
                        e_customer_address,
                        ab.e_city_name,
                        to_char(d_join, 'dd-mm-yyyy') as d_signin,
                        n_customer_toplength,
                        v_plafon,
                        case
                            when n_ratatelat isnull then '99-Toko Baru'
                            else
                                case
                                    when n_ratatelat <= 30 then '01-Baik Sekali'
                                    when n_ratatelat <= 45 then '02-Baik'
                                    when n_ratatelat <= 60 then '03-Cukup'
                                    when n_ratatelat <= 70 then '04-Calon BL'
                                else '05-Black List'
                            end
                        end as e_kategori,
                        case
                            when n_ratatelat isnull then
                                0
                            else
                                case
                                    when n_ratatelat <= 30 then 2
                                    when n_ratatelat <= 45 then 1.5
                                    when n_ratatelat <= 60 then 1
                                    when n_ratatelat <= 75 then 0.5
                                else 0
                            end
                        end as n_index,
                        n_ratatelat,
                        case
                            when v_totalpenjualan is null then 0
                            when v_totalpenjualan is not null then v_totalpenjualan
                        end
                v_totalpenjualan,
                        case
                            when v_maxpenjualan is null then 0
                            when v_maxpenjualan is not null then v_maxpenjualan
                        end
                v_maxpenjualan,
                        case
                            when v_ratapenjualan is null then 0
                            when v_ratapenjualan is not null then v_ratapenjualan
                        end
                v_ratapenjualan
                    from
                        tr_customer a
                    left join tr_area area on
                        (area.id = a.id_area and a.id_company = any(area.id_company))
                    left join tr_city ab on
                        ab.id = a.id_city and ab.id_area = area.id
                    left join produksi.f_keterlambatan_alokasi_piutang_percustomer('$dfrom',
                        '$dto',
                        $id_company, '$check') c on
                        (c.id_customer = a.id)
                    left join produksi.f_penjualan_percustomer('$dfrom',
                        '$dto',
                        $id_company, '$check') d on
                        (d.id_customer = a.id)
                    where a.id_company = $id_company and a.f_status = 't' $where_supplier_group
                    order by
                        a.id_area,
                        e_customer_name,
                        a.id
                ) as data
                order by
                    id_customer,
                    e_customer_name
            ) t
            WHERE TRUE $like
            $paginate";

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'daftar_bayar') {

            $id_company = $this->id_company;

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND c.id_area = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND h.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND f.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    g.e_area ILIKE '%$search%'
                ) ";
            }

            $sql = <<<SQL
                SELECT g.i_area||' ~ '||g.e_area AS e_area, coalesce(a.i_document_new, a.i_document) AS i_nota, a.d_document AS d_nota,
                    string_agg(DISTINCT coalesce(d.i_document_new, d.i_document),', ' ORDER BY coalesce(d.i_document_new, d.i_document)) AS i_sj,
                    string_agg(DISTINCT d.d_document::varchar,', ') AS d_sj,
                    string_agg(DISTINCT e.i_document,', ' ORDER BY e.i_document) AS i_spb,
                    string_agg(DISTINCT e.d_document::varchar,', ') AS d_spb,
                    f.i_customer||' ~ '||f.e_customer_name AS e_customer,
                    a.v_diskon, a.v_bersih, a.v_sisa, a.id
                FROM tm_nota_penjualan a
                INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                INNER JOIN tm_sj_item c ON (c.id = b.id_document_reff)
                INNER JOIN tm_sj d ON (d.id = c.id_document)
                INNER JOIN tm_spb e ON (e.id = d.id_document_reff)
                INNER JOIN tr_customer f ON (f.id = a.id_customer)
                INNER JOIN tr_area g ON (g.id = a.id_area)
                inner join tr_product_base h on h.id = c.id_product
                WHERE a.id_company = '$id_company' AND a.i_status::int IN ($check) AND a.d_document BETWEEN '$date_from' AND '$date_to'
                $where_supplier_group $where_and $like $where_brand
                GROUP BY 1,2,3,8,9,10,11,12
                ORDER BY 1,3,2
                $paginate
            SQL;

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'setor_tunai') {

            $id_company = $this->id_company;

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND a.id_area = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND g.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    d.e_area ILIKE '%$search%' OR
                    COALESCE (e.i_document_new,e.i_document) ILIKE '%$search%' OR
                    c.i_tunai_id ILIKE '%$search%' OR
                    a.i_st_id ILIKE '%$search%' OR
                    g.e_customer_name ILIKE '%$search%' OR
                    g.i_customer ILIKE '%$search%'
                ) ";
            }

            $sql = <<<SQL
                SELECT d.i_area, d.e_area, a.d_st, a.i_st_id, c.d_tunai, c.i_tunai_id, a.v_jumlah AS v_setor, c.v_jumlah AS v_tunai, COALESCE (h.v_jumlah,0) AS v_alokasi, g.e_customer_name,
                COALESCE (e.i_document_new,e.i_document) AS i_document, e.v_bersih AS v_netto, c.e_remark, a.d_entry AS d_entry_setor, c.d_entry AS d_entry_tunai
                FROM tm_st a
                INNER JOIN tm_st_item b ON (b.i_st = a.i_st)
                INNER JOIN tm_tunai c ON (c.i_tunai = b.i_tunai)
                INNER JOIN tm_tunai_item f ON (f.i_tunai = c.i_tunai)
                INNER JOIN tr_area d ON (d.id = a.id_area)
                INNER JOIN tm_nota_penjualan e ON (e.id = f.id_nota)
                INNER JOIN tr_customer g ON (g.id = e.id_customer)
                LEFT JOIN (
                    SELECT c.id_nota, a.i_rv_refference, c.v_jumlah FROM tm_rv_item a
                    INNER JOIN tm_rv b ON (b.i_rv = a.i_rv)
                    INNER JOIN tm_alokasi_piutang_item c ON (c.i_rv_item = a.i_rv_item)
                    INNER JOIN tm_alokasi_piutang d ON (d.i_alokasi = c.i_alokasi)
                    INNER JOIN public.tr_rv_refference_type e ON (e.i_rv_refference_type = a.i_rv_refference_type)
                    INNER JOIN tm_nota_penjualan f ON (f.id = c.id_nota)
                    INNER JOIN tm_nota_penjualan_item g ON (g.id_document = f.id)
                    INNER JOIN tr_product_base h ON (h.id = g.id_product)
                    WHERE d.i_status ::int IN ($check) AND b.i_status ::int IN ($check) AND e.f_tunai = TRUE AND b.i_company = $id_company AND d.id_company = $id_company $where_brand
                ) h ON (h.id_nota = e.id AND a.i_st = h.i_rv_refference)
                WHERE a.id_company = $id_company AND a.i_status ::int IN ($check) AND c.i_status ::int IN ($check) AND e.i_status ::int IN ($check) AND a.d_st BETWEEN '$date_from' AND '$date_to'
                $where_supplier_group $where_and $like
                ORDER BY 1,3,4,5,6
                $paginate
            SQL;

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'keterlambatan_percustomer') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND j.id_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_nota = '';
            if ($check_nota != null and $check_nota == 'nota') {
                $where_nota = "AND d_nota::DATE <= '$date_to_nota'::DATE";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "AND g.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    x.e_area_name ILIKE '%$search%' OR
                    x.i_sj ILIKE '%$search%' OR
                    x.i_nota ILIKE '%$search%' OR
                    x.codee ILIKE '%$search%' OR
                    x.e_customer_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT DISTINCT
                    codee,
                    e_customer_name,
                    n_customer_toplength,
                    id_customer,
                    COALESCE(sum(COALESCE (v_future_bayar, 0) + sisa) FILTER (WHERE lama <= 0),0) AS n_jt,
                    COALESCE(sum(COALESCE (v_future_bayar, 0) + sisa) FILTER (WHERE lama between 1 and 7),0) AS n_1_7,
                    COALESCE(sum(COALESCE (v_future_bayar, 0) + sisa) FILTER (WHERE lama between 8 and 30),0) AS n_8_30,
                    COALESCE(sum(COALESCE (v_future_bayar, 0) + sisa) FILTER (WHERE lama between 31 and 60),0) AS n_31_60,
                    COALESCE(sum(COALESCE (v_future_bayar, 0) + sisa) FILTER (WHERE lama between 61 and 90),0) AS n_61_90,
                    COALESCE(sum(COALESCE (v_future_bayar, 0) + sisa) FILTER (WHERE lama >= 90),0) AS n_greater_90,
                    e_type_industry_name,
                    sum(COALESCE (v_future_bayar, 0) + sisa) sisa
                FROM(
                    select DISTINCT
                        a.id_customer,
                        g.i_customer AS codee,
                        g.e_customer_name AS e_customer_name,
                        a.n_customer_toplength,
                        a.v_sisa AS sisa,
                        l.lama,
                        a.d_document as d_nota,
                        kk.e_type_industry_name,
                        future_bayar.v_jumlah AS v_future_bayar
                    FROM
                        tm_nota_penjualan a
                    INNER JOIN (
                        SELECT
                            DISTINCT id_document,
                            id_document_reff
                        FROM
                            tm_nota_penjualan_item a
                        INNER JOIN tr_product_base z ON (a.id_product = z.id)
                        WHERE z.id_company = $this->id_company $where_brand
                    ) c ON
                        (c.id_document = a.id)
                    INNER JOIN (
                        SELECT
                            DISTINCT id, id_document,
                            id_document_reff
                        FROM
                            tm_sj_item) d ON
                        (d.id = c.id_document_reff)
                    INNER JOIN tm_sj e ON
                        (e.id = d.id_document)
                    INNER JOIN tm_spb j ON
                        (j.id = d.id_document_reff)
                    INNER JOIN tr_area b ON
                        (b.id = e.id_area)
                    INNER JOIN tr_salesman f ON
                        (f.id = j.id_salesman)
                    INNER JOIN tr_customer g ON
                        (g.id = e.id_customer)
                    INNER JOIN tr_city h ON
                        (h.id = g.id_city)
                    inner join public.tm_user_area u on
                        (u.id_area = b.id and u.username = '$this->username')
                    inner join tr_type_industry kk on
                        (kk.i_type_industry = g.i_type_industry and kk.id_company = g.id_company)
                    LEFT JOIN (
                                SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                                FROM tm_alokasi_piutang_item a
                                INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                                WHERE b.d_alokasi::date > '$date_to_nota'
                                    AND b.i_status  = '6'
                                GROUP BY 1
                    ) future_bayar ON future_bayar.id_nota = a.id,
                    lateral (select CAST(coalesce(e.d_receive, (a.d_document + CAST(g.n_customer_toleransi || 'days' AS INTERVAL))) + CAST(a.n_customer_toplength || 'days' AS INTERVAL) AS date) AS d_jatuh_tempo_top) i,
                    lateral (select '$date_to_nota'::date AS dto) k,
                    lateral (select k.dto - i.d_jatuh_tempo_top as lama) l
                    WHERE
                        a.i_status::int IN ($check)
                        /* AND v_sisa > 0 */
                        AND a.id_company = '$this->id_company' $where $where_supplier_group
                ) AS x
                WHERE COALESCE (v_future_bayar,0) + sisa > 0
                $where_nota
                $like
                group by 1,2,3,4,e_type_industry_name
                ORDER BY codee ASC
                $paginate;"

            );
        } else if ($laporan == 'giro_pelanggan') {

            $dfrom  = date('Y-m-d', strtotime($date_from));
            $dto    = date('Y-m-d', strtotime($date_to));

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND b.id = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_giro_id ILIKE '%$search%' OR
                    c.e_customer_name ILIKE '%$search%'OR
                    c.i_customer ILIKE '%$search%' OR
                    b.e_area ILIKE '%$search%'
                ) ";
            }

            $sql = "select
                        a.i_giro,
                        a.i_giro_id,
                        to_char(a.d_giro, 'DD FMMonth YYYY') as d_giro,
                        b.i_area || ' - ' || initcap(b.e_area) as e_area,
                        c.i_customer,
                        c.e_customer_name,
                        a.d_giro_terima,
                        a.d_giro_cair,
                        a.d_giro_tolak,
                        a.d_giro_duedate,
                        a.e_giro_bank,
                        a.v_jumlah as jml,
                        a.e_giro_description
                    from tm_giro_masuk a
                    inner join tr_area b on a.i_area = b.id
                    inner join tr_customer c on a.i_customer = c.id
                    inner join public.tm_user_area d on a.i_area = d.id_area and d.username = '$this->username' and a.i_company = d.id_company
                    where a.i_company = $this->id_company
                    and a.f_giro_batal = 'f'
                    and a.d_giro between '$dfrom' and '$dto'
                    $where_and
                    $like
                    $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'stockhargabeli') {

            $i_periode = date('Ym', strtotime($date_from));

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND b.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " WHERE (
                    b.i_product_base ILIKE '%$search%' OR
                    b.e_product_basename ILIKE '%$search%'OR
                    e.e_bagian_name ILIKE '%$search%'
                ) ";
            }

            $sql = "select b.i_product_base, b.e_product_basename, d.e_color_name, a.n_saldo_akhir, c.v_price,
                    e.e_bagian_name
                    from (
                        select * from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company','$i_periode','9999-01-01','9999-01-31','$date_from','$date_to','')
                    ) as a
                    inner join tr_product_base b on a.id_product_base = b.id
                    inner join tr_supplier_product_price c on a.id_product_base = c.id_product_base
                    left join tr_color d on b.i_color = d.i_color and b.id_company = d.id_company
                    inner join tr_bagian e on a.i_bagian = e.i_bagian and a.id_company = e.id_company
                    $like $where_brand
                    $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'itembarang_pertoko') {

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND a.id_area = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND d.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    d.i_product_base ILIKE '%$search%' OR
                    d.e_product_basename ILIKE '%$search%'OR
                    c.e_customer_name ILIKE '%$search%' OR
                    c.i_customer ILIKE '%$search%' OR
                    a.i_document ILIKE '%$search%'
                ) ";
            }

            $sql = "
                select b.id_product, a.i_document, c.i_customer, c.e_customer_name, d.i_product_base, concat(d.e_product_basename, ' - ', f.e_color_name) as e_product_basename,
                e.e_harga, (b.v_price + (b.v_price * a.n_ppn / 100)) AS v_price,
                b.n_quantity, ((b.v_price + (b.v_price * a.n_ppn / 100)) * b.n_quantity) AS jumlah,
                b.v_diskon_total as diskon, b.v_netto as total
                from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on a.id = b.id_document
                inner join tr_customer c on a.id_customer = c.id
                inner join tr_product_base d on b.id_product = d.id
                inner join tr_harga_kode e on c.id_harga_kode = e.id
                left join tr_color f on d.i_color = f.i_color and d.id_company = f.id_company
                where a.i_status = '6'
                and a.id_company = $this->id_company
                and a.d_document between '$date_from' and '$date_to'
                $where_and $where_brand
                $like
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'info_kum') {

            $id_company = $this->id_company;

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND (
                    b.i_area = '$i_area' AND $id_company = ANY(b.id_company)
                )";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND (
                    (g.i_supplier_group = '$i_supplier_group' AND g.id_company = $id_company)
                )";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    d.e_area ILIKE '%$search%' OR
                    e.i_kum_id ILIKE '%$search%' OR
                    g.e_customer_name ILIKE '%$search%' OR
                    g.i_customer ILIKE '%$search%'
                ) ";
            }

            $sql = <<<SQL
            SELECT a.i_kum_id,
                a.i_kum_id_manual,
                to_char(a.d_kum, 'dd-mm-yyyy') as d_kum,
                '[' || b.i_area || '] - ' || b.e_area AS e_area,
                c.i_customer||' - '|| c.e_customer_name AS e_customer_name,
                d.e_sales,
                a.e_send_name,
                a.v_jumlah AS v_jumlah
            FROM
                tm_kum a
            INNER JOIN tr_area b ON (a.i_area = b.id)
            INNER JOIN tr_customer c ON (c.id = a.i_customer)
            INNER JOIN tr_salesman d ON (d.id = a.i_salesman)
            INNER JOIN tr_supplier_group g ON g.i_supplier_group = c.i_supplier_group AND g.id_company = c.id_company
            WHERE a.i_company = $id_company AND a.i_status ::int IN ($check) AND a.d_kum BETWEEN '$date_from' AND '$date_to'
                $where_supplier_group $where_and $like
                ORDER BY 1,3,4,5,6
                $paginate
            SQL;

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'alokasi_hl') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND ad.id_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "AND h.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    g.e_area ILIKE '%$search%' OR
                    coalesce(a.i_document_new, a.i_document) ILIKE '%$search%'
                    OR c.i_alokasi_id ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("select distinct
                    c.i_alokasi,
                    g.i_area || ' - ' || initcap(g.e_area) as e_area_name,
                    h.i_customer as codee,
                    initcap(h.e_customer_name) as e_customer_name,
                    a.id as i_nota,
                    coalesce(a.i_document_new, a.i_document) AS i_document,
                    a.d_document,
                    a.n_customer_toplength,
                    ad.d_receive,
                    (COALESCE(ad.d_receive, (a.d_document + INTERVAL '1 day' * h.n_customer_toleransi)::date) + INTERVAL '1 day' * a.n_customer_toplength::int)::date AS d_jatuh_tempo,
                    e.i_rv_id,
                    e.d_rv,
                    c.i_alokasi_id,
                    c.d_alokasi,
                    e.v_rv as jumlahbm,
                    c.v_jumlah as jumlahalokasi,
                    c.v_lebih as v_lebih,
                    b.v_jumlah AS jumlah_nota,
                    b.v_sisa AS sisa_nota,
                    b.e_remark
                from
                    tm_nota_penjualan a
                inner join tm_nota_penjualan_item ab on
                    (ab.id_document = a.id)
                inner join tm_sj_item ac on
                    (ac.id = ab.id_document_reff)
                inner join tm_sj ad on
                    (ad.id = ac.id_document)
                inner join tr_product_base z on z.id = ac.id_product
                inner join tm_alokasi_hutang_lain_lain_item b on
                    (b.id_nota = a.id)
                inner join tm_alokasi_hutang_lain_lain c on
                    (c.i_alokasi = b.i_alokasi)
                inner join tm_rv_item d on
                    (d.i_rv_item = c.i_alokasihl_ref_id)
                inner join tm_rv e on
                    (e.i_rv = d.i_rv)
                inner join tr_area g on
                    (g.id = ad.id_area)
                inner join tr_customer h on
                    (h.id = a.id_customer)
                inner join public.tm_user_area u on
                    (u.id_area = ad.id_area
                        and u.username = '$this->username' and u.id_company = '$this->id_company')
                where
                    c.f_alokasi_cancel = 'f'
                    and c.i_status ='6'
                    and c.id_company = '$this->id_company'
                    and c.d_alokasi between '$date_from' AND '$date_to'
                    $where $where_supplier_group $where_brand
                    $like
                order by
                    c.d_alokasi asc
                $paginate");
        } else if ($laporan == 'info_dt') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND c.i_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    g.e_area ILIKE '%$search%' OR
                    OR c.i_dt_id ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("select distinct
                    c.i_dt,
                    to_char(c.d_dt,'dd-mm-yyyy') as d_dt,
                    c.i_dt_id,
                    g.i_area || ' - ' || g.e_area as e_area_name,
                    c.v_jumlah as jumlah
                from tm_dt c
                inner join tm_dt_item b on
                    (b.i_dt = c.i_dt)
                inner join tm_nota_penjualan d on
                    (d.id = b.i_nota)
                inner join tm_nota_penjualan_item e on
                    (e.id_document = d.id)
                inner join tr_product_base z on
                    (z.id = e.id_product)
                inner join tr_area g on
                    (g.id = c.i_area)
                inner join public.tm_user_area u on
                    (u.id_area = c.i_area
                        and u.username = '$this->username' and u.id_company = '$this->id_company')
                where
                    c.i_status = '6'
                    and c.i_company = '$this->id_company'
                    and c.d_dt between '$date_from' AND '$date_to'
                    $where
                    $like
                    $where_brand
                order by
                    e_area_name, c.i_dt_id
                $paginate");
        } else if ($laporan == 'info_dt_detail') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND g.i_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "AND h.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    g.e_area ILIKE '%$search%' OR
                    coalesce(a.i_document_new, a.i_document) ILIKE '%$search%'
                    OR c.i_dt_id ILIKE '%$search%'
                    OR h.e_customer_name ilike '%$search%'
                ) ";
            }
            return $this->db->query("select distinct
                    c.i_dt,
                    c.i_dt_id,
                    g.i_area || ' - ' || initcap(g.e_area) as e_area_name,
                    h.i_customer as codee,
                    initcap(h.e_customer_name) as e_customer_name,
                    a.id as i_nota,
                    coalesce(a.i_document_new, a.i_document) AS i_document,
                    a.d_document,
                    a.n_customer_toplength,
                    ad.d_receive,
                    (COALESCE(ad.d_receive, (a.d_document + INTERVAL '1 day' * h.n_customer_toleransi)::date) + INTERVAL '1 day' * a.n_customer_toplength::int)::date AS d_jatuh_tempo,
                    to_char(c.d_dt,'dd-mm-yyyy') as d_dt,
                    c.v_jumlah as jumlah,
                    b.v_bayar AS jumlah_nota,
                    b.v_sisa AS sisa_nota,
                    b.n_item_no,
                    c.e_remark
                from
                    tm_nota_penjualan a
                inner join tm_nota_penjualan_item ab on
                    (ab.id_document = a.id)
                inner join tm_sj_item ac on
                    (ac.id = ab.id_document_reff)
                inner join tm_sj ad on
                    (ad.id = ac.id_document)
                inner join tr_product_base z on z.id = ac.id_product
                inner join tm_dt_item b on
                    (b.i_nota = a.id)
                inner join tm_dt c on
                    (c.i_dt = b.i_dt)
                inner join tr_area g on
                    (g.id = ad.id_area)
                inner join tr_customer h on
                    (h.id = a.id_customer)
                inner join public.tm_user_area u on
                    (u.id_area = ad.id_area
                        and u.username = '$this->username' and u.id_company = '$this->id_company')
                where
                    c.i_status = '6'
                    and c.i_company = '$this->id_company'
                    and c.d_dt between '$date_from' AND '$date_to'
                    $where $where_supplier_group $where_brand
                    $like
                order by
                    e_area_name, d_dt, c.i_dt_id, b.n_item_no
                $paginate");
        } else if ($laporan == 'penjualan_vs_collection') {

            $id_company = $this->id_company;

            $_periode = date('Ym');
            if ($periode != '') {
                $_periode = str_replace("-", "", $periode);
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND h.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND c.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    i_sales ILIKE '%$search%' OR
                    e_sales ILIKE '%$search%'
                ) ";
            }

            $sql = <<<SQL
                        WITH target_jual as (
                            SELECT a.id_area, b.id_salesman,
                                sum(b.v_target) AS v_target
                            FROM tm_target_penjualan a
                            INNER JOIN tm_target_penjualan_item b ON (b.id_target = a.id)
                            WHERE a.id_company = $id_company AND a.e_periode = '$_periode'
                            GROUP BY 1,2
                        ),
                        spb as (
                            SELECT a.id_area, a.id_salesman,
                                sum(a.v_netto) AS v_spb
                            FROM tm_spb a
                            WHERE a.id_company = $id_company AND to_char(a.d_document,'yyyymm')  = '$_periode'
                            AND a.id_area IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                            AND a.id_salesman IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username')
                            GROUP BY 1,2
                        ),
                        retur as (
                            SELECT b.id_area, b.id_salesman, sum(a.v_bersih) AS v_retur
                            FROM tm_retur_penjualan a
                            INNER JOIN (
                                SELECT DISTINCT b.id_document, f.id AS id_area, e.id_salesman
                                FROM tm_retur_penjualan_item b
                                INNER JOIN tm_nota_penjualan_item c ON (c.id = b.id_referensi_detail)
                                INNER JOIN tm_sj_item d ON (d.id = c.id_document_reff)
                                INNER JOIN tm_spb e ON (e.id = d.id_document_reff)
                                INNER JOIN tr_area f ON (f.id = e.id_area)
                                INNER JOIN tr_salesman g ON (g.id = e.id_salesman)
                                INNER JOIN tr_product_base h ON (h.id = c.id_product)
                                WHERE f.id IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                                AND g.id IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username')
                                $where_brand
                            ) b ON (b.id_document = a.id)
                            WHERE a.id_company = $id_company AND to_char(a.d_document,'yyyymm') = '$_periode'
                            GROUP BY 1,2
                        ),
                        nota as
                        (
                            SELECT a.id_area, a.id_salesman,
                                sum(a.v_bersih) AS v_nota
                            FROM tm_nota_penjualan a
                            WHERE a.id_company = $id_company AND to_char(a.d_document,'yyyymm') = '$_periode'
                            AND a.id_area IN (SELECT id_area FROM public.tm_user_area WHERE id_company =' $id_company' AND username = '$this->username')
                            AND a.id_salesman IN (SELECT id_salesman FROM public.tm_user_salesman WHERE id_company =' $id_company' AND username = '$this->username')
                            GROUP BY 1,2
                        ),
                        target_coll as (
                            SELECT a.id_area, a.id_salesman,
                                sum(v_target) AS v_target, sum(v_sisa) AS v_sisa,
                                sum(v_tidak_telat) AS v_tidak_telat, sum(v_tidak_telat) / nullif(sum(v_target),0) * 100 as p_tidak_telat,
                                sum(v_telat) AS v_telat, sum(v_telat) / nullif(sum(v_target),0) * 100 as p_telat,
                                sum(v_realisasi) AS v_realisasi, sum(v_realisasi) / nullif(sum(v_target),0) * 100 as p_realisasi
                            FROM f_perhitungan_target_collection('$id_company', '$_periode') a
                            GROUP BY 1,2
                        ),
                        nota90 as (
                            SELECT a.id_area, a.id_salesman,
                                sum(v_target) AS v_target, sum(v_sisa) AS v_sisa,
                                sum(v_tidak_telat) AS v_tidak_telat, sum(v_tidak_telat) / nullif(sum(v_target),0) * 100 as p_tidak_telat,
                                sum(v_telat) AS v_telat, sum(v_telat) / nullif(sum(v_target),0) * 100 as p_telat,
                                sum(v_realisasi) AS v_realisasi, sum(v_realisasi) / nullif(sum(v_target),0) * 100 as p_realisasi
                            FROM f_perhitungan_target_collection('$id_company', '$_periode') a
                            where (a.d_jatuh_tempo_top + interval '90 day') <= now()
                            GROUP BY 1,2
                        )
                        SELECT dt.id_area, g.i_area, g.e_area, dt.id_salesman, f.e_sales
                            , sum(v_target_jual) v_target_jual
                            , sum(v_spb) v_spb
                            , sum(v_retur) v_retur
                            , sum(v_nota) v_nota
                            , sum(v_target_coll) v_target_coll
                            , sum(v_coll) v_coll
                            , sum(v_nota90) v_nota90
                        from
                        (
                            select id_area, id_salesman, v_target v_target_jual, 0 v_spb, 0 v_retur, 0 v_nota, 0 v_target_coll, 0 v_coll, 0 v_nota90 from target_jual
                            union all
                            select id_area, id_salesman, 0 v_target_jual, v_spb, 0 v_retur, 0 v_nota, 0 v_target_coll, 0 v_coll, 0 v_nota90  from spb
                            union all
                            select id_area, id_salesman, 0 v_target_jual, 0 v_spb, v_retur, 0 v_nota, 0 v_target_coll, 0 v_coll, 0 v_nota90  from retur
                            union all
                            select id_area, id_salesman, 0 v_target_jual, 0 v_spb, 0 v_retur, v_nota, 0 v_target_coll, 0 v_coll, 0 v_nota90  from nota
                            union all
                            select id_area, id_salesman, 0 v_target_jual, 0 v_spb, 0 v_retur, 0 v_nota, v_target v_target_coll, v_sisa v_coll, 0 v_nota90  from target_coll
                            union all
                            select id_area, id_salesman, 0 v_target_jual, 0 v_spb, 0 v_retur, 0 v_nota, v_target v_target_coll, v_sisa v_coll, v_sisa v_nota90  from nota90
                        ) AS dt
                    LEFT JOIN tr_salesman f ON (f.id = dt.id_salesman)
                    LEFT JOIN tr_area g ON (g.id = dt.id_area)
                    GROUP BY 1,2,3,4,5
                    ORDER BY 2,5
                    $paginate
                SQL;

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'alokasi_retur') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND ad.id_area = '$i_area'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "AND h.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    g.e_area ILIKE '%$search%' OR
                    coalesce(a.i_document_new, a.i_document) ILIKE '%$search%'
                    OR c.i_document ILIKE '%$search%'
                    OR h.e_customer_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("select distinct
                    c.id,
                    c.i_document,
                    g.i_area || ' - ' || initcap(g.e_area) as e_area_name,
                    h.i_customer as codee,
                    initcap(h.e_customer_name) as e_customer_name,
                    f.i_sales || ' - ' || initcap(f.e_sales) AS e_salesman_name,
                    c.i_document,
                    a.id as i_nota,
                    coalesce(a.i_document_new, a.i_document) AS i_nota,
                    a.d_document d_nota,
                    a.n_customer_toplength,
                    ad.d_receive,
                    (COALESCE(ad.d_receive, (a.d_document + INTERVAL '1 day' * h.n_customer_toleransi)::date) + INTERVAL '1 day' * a.n_customer_toplength::int)::date AS d_jatuh_tempo,
                    to_char(c.d_document,'dd-mm-yyyy') as d_document,
                    tk.i_document as i_kn,
                    tk.v_bersih as jumlah_kn,
                    c.v_jumlah as jumlah,
                    a.v_bersih AS jumlah_nota,
                    b.v_jumlah AS jumlah_bayar,
                    a.v_sisa AS sisa_nota,
                    b.e_remark
                from tm_alokasi_kn_item b
                inner join tm_alokasi_kn c on (c.id = b.id_document)
                INNER JOIN tm_kn tk ON (tk.id = c.id_referensi)
                inner join tm_nota_penjualan a on (b.id_referensi_nota = a.id)
                inner join tm_nota_penjualan_item ab on (ab.id_document = a.id)
                inner join tm_sj_item ac on (ac.id = ab.id_document_reff)
                inner join tm_sj ad on (ad.id = ac.id_document)
                INNER JOIN tr_salesman f ON (f.id = a.id_salesman)
                inner join tr_area g on (g.id = ad.id_area)
                inner join tr_customer h on (h.id = a.id_customer)
                inner join tr_product_base z on z.id = ac.id_product
                inner join public.tm_user_area u on (u.id_area = ad.id_area and u.username = '$this->username' and u.id_company = '$this->id_company')
                where
                    c.i_status = '6'
                    and c.id_company = '$this->id_company'
                    and c.d_document between '$date_from' AND '$date_to'
                    $where $where_supplier_group $where_brand
                    $like
                order by
                    e_area_name, d_document, c.i_document
                $paginate");
        } else if ($laporan == 'alokasi_bk') {
            $where = '';

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    COALESCE (tn.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier) ILIKE '%$search%'
                    OR tap.i_alokasi_id ILIKE '%$search%'
                    OR tr.i_pv_id ILIKE '%$search%'
                    OR ts.e_supplier_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("SELECT distinct
                    tap.i_alokasi,
                    ts.e_supplier_name,
                    COALESCE (tn.d_nota+tn.n_top::int, r1.d_jatuh_tempo, r2.d_jatuh_tempo, r3.d_jatuh_tempo  )::date  AS d_jatuh_tempo,
                    tr.i_pv_id,
                    tr.d_pv,
                    tap.i_alokasi_id,
                    tap.d_alokasi,
                    tr.v_pv as jumlahbk,
                    tapi.v_jumlah as jumlahalokasi,
                    tap.v_lebih,
                    COALESCE (tn.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier) AS i_nota,
                    COALESCE (tn.d_faktur_supplier, r1.d_faktur_supplier, r2.d_faktur_supplier, r3.d_faktur_supplier) AS d_nota,
                    COALESCE (tn.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier) AS i_faktur_supplier,
                    CASE
                        WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_sisa
                        WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa
                        WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa
                        WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa
                    END  AS sisa_nota,
                    CASE
                        WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_total
                        WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_total_netto
                        WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_total_netto
                        WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_total_netto
                    END AS jumlah_nota,
                    tapi.e_remark
                FROM tm_alokasi_hutang_item tapi
                INNER JOIN tm_alokasi_hutang tap ON tap.i_alokasi = tapi.i_alokasi
                INNER JOIN tm_pv tr ON tr.i_pv = tap.i_pv
                INNER JOIN tm_pv_item tri ON tri.i_pv_item = tap.i_pv_item
                INNER JOIN tr_supplier ts ON ts.id = tap.id_supplier
                LEFT JOIN tm_notabtb tn ON tn.id = tapi.id_nota AND (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb')
                LEFT JOIN tm_faktur_makloon_barang_jadi r1 ON r1.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_barang_jadi'
                LEFT JOIN tm_faktur_makloon_material r2 ON r2.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_material'
                LEFT JOIN tm_faktur_makloon_panel r3 ON r3.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_panel'
                where
                    tap.f_alokasi_cancel = 'f'
                    and tap.id_company = '$this->id_company'
                    and tap.d_alokasi between '$date_from' AND '$date_to'
                    $where $where_supplier_group
                    $like
                order by
                    tap.d_alokasi asc
                $paginate");
        } else if ($laporan == 'alokasimeterai') {

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND b.id_area = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_document ILIKE '%$search%' OR
                    b.i_document ILIKE '%$search%'OR
                    d.e_customer_name ILIKE '%$search%' OR
                    f.e_sales ILIKE '%$search%'
                ) ";
            }

            $sql = "
                with cte as (
                    select a.i_alokasimt_id as i_document, b.id_nota, b.v_jumlah, 'Dibayar Toko' as jenis_bayar, true as f_jenis_bayar
                    from tm_alokasimt a
                    inner join tm_alokasimt_item b on a.i_alokasimt = b.i_alokasimt
                    where a.id_company = $this->id_company and a.d_alokasimt between '$date_from' and '$date_to' and a.f_alokasimt_cancel = false
                    union all
                    select a.i_document, b.id_nota, b.v_jumlah, 'Dibayar Perusahaan' as jenis_bayar, false as f_jenis_bayar
                    from tm_meterai a
                    inner join tm_meterai_item b on a.id = b.id_document
                    where a.id_company = $this->id_company and a.d_document between '$date_from' and '$date_to' and a.i_status = '6'
                ) select b.i_document, b.d_document, i.d_jatuh_tempo, c.e_area, e.e_city_name, d.e_customer_name,
                b.n_customer_toplength, f.e_sales, b.v_bersih as v_nota_netto, b.v_sisa as v_sisa,
                a.v_jumlah as v_jumlah, b.v_meterai_sisa as v_meterai_sisa, a.i_document as i_document_alokasi, a.jenis_bayar
                from cte a
                inner join tm_nota_penjualan b on a.id_nota = b.id
                inner join tr_area c on b.id_area = c.id
                inner join tr_customer d on b.id_customer = d.id
                inner join tr_city e on d.id_city = e.id
                inner join tr_salesman f on b.id_salesman = f.id
                inner join public.tm_user_area g on b.id_area = g.id_area and b.id_company = g.id_company
                INNER JOIN (
                    SELECT DISTINCT a.id_document as id_nota, c.d_receive
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_sj_item b ON a.id_document_reff = b.id
                    inner join tm_sj c on b.id_document = c.id
                    inner join tr_product_base z on z.id = b.id_product
                    WHERE c.id_company = $this->id_company
                    $where_brand
                    ORDER BY a.id_document
                ) h ON (h.id_nota = b.id),
                LATERAL (
                    SELECT (COALESCE(d_receive, b.d_document) + INTERVAL '1 day' * (b.n_customer_toplength::numeric))::date AS d_jatuh_tempo
                ) i
                where g.username = '$this->username'
                $where_and $like
                order by 2 desc
                $paginate;
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'kreditnotaretur') {

            $where_and = '';
            if ($i_area > 0) {
                // $where_and = " AND a.id_area = $i_area";
                $where_and = " AND (d.i_area = '$i_area' AND $this->id_company = ANY(d.id_company))";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND pb.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_document ILIKE '%$search%' OR
                    b.i_document ILIKE '%$search%'OR
                    e.e_customer_name ILIKE '%$search%' OR
                    f.e_sales ILIKE '%$search%' OR
                    d.e_area ILIKE '%$search%'
                ) ";
            }

            $sql = "
                select DISTINCT a.i_document, to_char(a.d_document, 'DD FMMonth YYYY') AS d_document,
                b.id as id_bbm, b.i_document as i_document_bbm, to_char(b.d_document, 'DD FMMonth YYYY') AS d_document_bbm,
                d.e_area, e.i_customer, e.e_customer_name, f.e_sales, a.v_bersih, a.v_sisa
                from tm_kn a
                inner join tm_bbm_retur b on a.id_referensi = b.id
                inner join tm_retur_penjualan c on b.id_referensi = c.id
                inner join tm_retur_penjualan_item cc on cc.id_document = c.id
                inner join tr_product_base pb on pb.id = cc.id_product
                inner join tr_area d on a.id_area = d.id
                inner join tr_customer e on a.id_customer = e.id
                inner join tr_salesman f on a.id_sales = f.id
                inner join public.tm_user_area g on a.id_area = g.id_area and a.id_company = g.id_company
                where a.id_company = $this->id_company
                and a.d_document between '$date_from' and '$date_to'
                and g.username = '$this->username'
                $where_and
                $where_brand
                $like
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'kreditnotanonretur') {

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND a.id_area = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND pb.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_document ILIKE '%$search%' OR
                    f.i_document ILIKE '%$search%'OR
                    c.i_customer ILIKE '%$search%' OR
                    c.e_customer_name ILIKE '%$search%' OR
                    d.e_sales ILIKE '%$search%' OR
                    b.e_area ILIKE '%$search%'
                ) ";
            }

            $sql = "
                select a.i_document, to_char(a.d_document, 'DD FMMonth YYYY') AS d_document,
                f.i_document as i_document_nota, to_char(f.d_document, 'DD FMMonth YYYY') as d_document_nota, b.e_area,
                c.i_customer, c.e_customer_name, d.e_sales, a.v_bersih, a.v_sisa
                from tm_kn a
                left join tr_area b on a.id_area = b.id
                inner join tr_customer c on a.id_customer = c.id
                left join tr_salesman d on a.id_sales = d.id
                left join public.tm_user_area e on a.id_area = e.id_area and a.id_company = e.id_company
                left join tm_nota_penjualan f on a.text_referensi = f.i_document and a.id_company = f.id_company
                left join tm_nota_penjualan_item g on g.id_document = f.id
                left join tr_product_base pb on pb.id = g.id_product
                where a.id_company = $this->id_company
                and a.d_document between '$date_from' and '$date_to'
                and e.username = '$this->username'
                and a.f_nota_retur = false and a.i_status = '6'
                $where_and
                $where_brand
                $like
                order by 3 asc
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'ttdnota') {

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND a.id_area = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_document ILIKE '%$search%' OR
                    e.i_document ILIKE '%$search%'OR
                    c.i_customer ILIKE '%$search%' OR
                    c.e_customer_name ILIKE '%$search%' OR
                    f.e_sales ILIKE '%$search%' OR
                    b.e_area ILIKE '%$search%'
                ) ";
            }

            $sql = "
                SELECT
                distinct
                    a.id_company ,
                    b.i_area || ' - ' || initcap(b.e_area) as e_area,
                    c.i_customer as i_customer,
                    initcap(c.e_customer_name) as e_customer_name,
                    initcap(f.e_sales) as e_sales,
                    e.i_document as i_document_sj,
                    e.d_document as d_document_sj,
                    a.i_document,
                    a.d_document,
                    a.v_bersih as v_bersih,
                    a.v_sisa as v_sisa,
                    case when a.n_print = 0 then 'Belum' else 'Sudah' end as n_print
                from
                    tm_nota_penjualan a
                inner join tr_area b on
                    (a.id_area = b.id and a.id_company = any(b.id_company))
                inner join tr_customer c on
                    (c.id = a.id_customer)
                inner join tm_nota_penjualan_item d on
                    (d.id_document = a.id)
                inner join tm_sj_item de on
                    (de.id = d.id_document_reff and de.id_product = d.id_product)
                inner join tm_sj e on
                    (e.id = de.id_document)
                inner join tr_product_base z on z.id = de.id_product
                inner join tr_salesman f on
                    (f.id = a.id_salesman)
                where
                    a.i_status = '6'
                    and a.id_company = '$this->id_company'
                    and a.d_document between '$date_from' and '$date_to'
                    AND a.i_bagian IN (SELECT
                                            i_bagian
                                        FROM
                                            tr_departement_cover
                                        WHERE
                                            i_departement = '" . $this->session->userdata('i_departement') . "'
                                            AND i_level = '" . $this->session->userdata('i_level') . "'
                                            AND id_company = '" . $this->session->userdata('id_company') . "'
                                            AND username = '" . $this->session->userdata('username') . "')
                    $where_and $where_brand
                    $like
                order by
                    4 asc
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_alokasi_non_retur') {

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND b.id = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND pb.i_brand IN ($i_brand)";
            }

            return $this->db->query(
                "SELECT DISTINCT
                    a.id,
                    b.i_area || ' - ' || initcap(b.e_area) as e_area_name,
                    a.i_document AS i_alokasi,
                    a.d_document as d_alokasi,
                    d.i_document AS i_kn,
                    d.d_document AS d_kn,
                    c.i_customer as i_customer,
                    initcap(c.e_customer_name) as e_customer_name,
                    e.e_remark,
                    a.v_jumlah,
                    a.v_lebih,
                    f.i_document as i_nota_id,
                    f.d_document as d_nota,
                    f.v_sisa
                FROM tm_alokasi_kn a
                inner join tr_customer c ON c.id = a.id_customer
                inner join tr_area b ON b.id = c.id_area
                inner join tm_kn d on d.id = a.id_referensi
                inner join tm_alokasi_kn_item e on e.id_document = a.id
                inner join tm_nota_penjualan f ON f.id = e.id_referensi_nota
                inner join tm_nota_penjualan_item g on g.id_document = f.id
                inner join tr_product_base pb on pb.id = g.id_product
                inner join public.tm_user_area u on (u.id_area = c.id_area and u.id_company = c.id_company AND u.username = '$this->username')
                WHERE a.i_status = '6' AND d.f_nota_retur = FALSE
                AND a.id_company = '$this->id_company' AND a.d_document BETWEEN '$date_from' AND '$date_to'
                AND (
                    a.i_document ILIKE '%$search%' OR
                    f.i_document ILIKE '%$search%'OR
                    c.e_customer_name ILIKE '%$search%' OR
                    b.i_area ILIKE '%$search%' OR
                    b.e_area ILIKE '%$search%'
                )
                $where_and $where_brand $like
                ORDER BY a.d_document ASC  $paginate;"
            );
        } else if ($laporan == 'revisibatalnota') {

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND a.id_area = $i_area";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_document ILIKE '%$search%' OR
                    b.i_customer ILIKE '%$search%' OR
                    b.e_customer_name ILIKE '%$search%'
                ) ";
            }

            $sql = "
                SELECT a.id, status_batal, to_char(a.d_entry, 'YYYY-MM-DD HH24:mm:ss') as d_entry, i_document, d_document, b.i_customer, b.e_customer_name, v_bersih_old, case when i_status IN ('4','9') is true then 0 else v_bersih end as v_bersih, c.e_alasan_name from tm_nota_penjualan_log_revisi_batal a
                inner join tr_customer b on b.id = a.id_customer
                left join tr_alasan_batal_nota c on c.id = a.id_alasan_batal
                where a.id_company = $this->id_company AND a.d_entry::date <= '$date_to' $where_and $like ORDER BY 2 DESC
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_stock_nas_harga_beli') {

            $i_periode = date('Ym');

            if (strlen($search) > 0) {
                $like = " WHERE (
                    b.i_product_base ILIKE '%$search%' OR
                    b.e_product_basename ILIKE '%$search%'OR
                    e.e_bagian_name ILIKE '%$search%'
                ) ";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND b.i_brand IN ($i_brand)";
            }

            $sql = "select a.id_product_base AS id, b.i_product_base, b.e_product_basename, d.e_color_name, a.n_saldo_akhir, c.v_price,
                    e.e_bagian_name, dd.e_size_name, f.e_lokasi_name
                    from (
                        select * from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company','$i_periode','9999-01-01','9999-01-31','$date_from','$date_to','')
                    ) as a
                    inner join tr_product_base b on a.id_product_base = b.id
                    inner join tr_supplier_product_price c on a.id_product_base = c.id_product_base
                    left join tr_color d on b.i_color = d.i_color and b.id_company = d.id_company
                    LEFT JOIN tr_size dd ON dd.id = b.id_size
                    inner join tr_bagian e on a.i_bagian = e.i_bagian and a.id_company = e.id_company
                    LEFT JOIN tr_lokasi f ON f.i_lokasi = e.i_lokasi AND f.id_company = e.id_company
                    $like $where_brand
                    $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'exp_cash_opname') {
            $where = '';
            if ($i_coa != 0) {
                $where = "AND c.id = '$i_coa'";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    b.e_area ILIKE '%$search%'
                    OR a.i_document ILIKE '%$search%'
                    OR c.e_coa_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query("SELECT i_document, d_document, concat(i_area, ' - ', e_area) as e_area_name, e_coa_name, v_saldo, v_total, (v_saldo - v_total) as v_selisih,  e_remark
                from tm_cash_opname a
                inner join tr_area b on b.id = a.id_area
                inner join tr_coa c on c.id = a.id_coa
                where
                    a.i_status = '6'
                    and a.id_company = '$this->id_company'
                    and a.d_document between '$date_from' AND '$date_to'
                    $where
                    $like
                order by
                    1,3,4
                $paginate");
        } else if ($laporan == 'biaya_vs_omset') {

            $dfrom  = date('Y-m-d', strtotime($date_from));
            $dto    = date('Y-m-d', strtotime($date_to));

            $sql = "
                with biaya as (
                    select c.i_area as id_area,
                    sum(c.v_pv) filter (where b.f_kas_kecil = true) as v_kas_kecil,
                    sum(c.v_pv) filter (where b.f_kas_besar = true) as v_kas_besar,
                    sum(c.v_pv) filter (where b.f_kas_bank = true) as v_kas_bank
                    from tm_pv a
                    inner join tr_pv_type b on (a.i_company = b.i_company and a.i_pv_type = b.i_pv_type)
                    inner join tm_pv_item c on (a.i_pv = c.i_pv)
                    inner join tr_coa d on (c.i_coa = d.id)
                    where a.i_company = '$this->id_company' and to_char(a.d_pv, 'yyyymm') between to_char('$dfrom'::date, 'yyyymm') AND to_char('$dto'::date, 'yyyymm')
                    and a.i_status = '6'
                    and d.f_biaya = true
                    group by 1
                ), nota as (
                    SELECT id_area, sum(v_bersih) as v_omset from tm_nota_penjualan
                    where id_company = '$this->id_company' and to_char(d_document, 'yyyymm') between to_char('$dfrom'::date, 'yyyymm') AND to_char('$dto'::date, 'yyyymm')
                    and i_status = '6'
                    group by 1
                )
                select a.id as id_area, i_area, e_area, l1.v_kas_kecil, l1.v_kas_besar, l1.v_kas_bank,
                l1.v_kas_kecil + l1.v_kas_besar + l1.v_kas_bank as v_total_biaya, l1.v_omset,
                coalesce(round(l1.v_omset / NULLIF((l1.v_kas_kecil + l1.v_kas_besar + l1.v_kas_bank), 0) * 100,2),0) AS n_percent
                from tr_area a
                left join biaya b on (a.id = b.id_area)
                left join nota c on (a.id = c.id_area)
                , lateral (
                    select coalesce(v_kas_kecil,0) as v_kas_kecil, coalesce(v_kas_besar,0) as v_kas_besar,
                    coalesce(v_kas_bank,0) as v_kas_bank, coalesce(v_omset,0) as v_omset
                ) as l1
                where $this->id_company = any(a.id_company) and a.f_status = true
                order by a.i_area
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'pemakaian_meterai') {

            $where_and = '';
            if ($i_area > 0) {
                // $where_and = " AND b.id_area = $i_area";
                $where_and = " AND (b.i_area = '$i_area' AND $this->id_company = any(b.id_company))";
            }

            $where_brand = '';
            $i_brand = decrypt_url($i_brand);
            if (@$i_brand != null && $i_brand != '' && $i_brand != '0') {
                $where_brand = " AND z.i_brand IN ($i_brand)";
            }

            $sql = <<<SQL
                WITH cte AS (
                    SELECT a.i_alokasimt_id AS i_alokasi, a.d_alokasimt AS d_alokasi, b.id_nota, sum(b.v_jumlah) AS v_alokasi
                    FROM tm_alokasimt a
                    INNER JOIN tm_alokasimt_item b ON (b.i_alokasimt = a.i_alokasimt)
                    WHERE a.id_company = '$this->id_company' AND i_status = '6'
                    GROUP BY 1,2,3
                )
                SELECT a.i_document, a.d_document, cc.d_jatuh_tempo_top AS d_jatuh_tempo, b.e_area, c.i_customer, c.e_customer_name, a.n_customer_toplength, s.e_sales,
                a.v_bersih, a.v_sisa, a.v_meterai, m.v_alokasi, m.i_alokasi, m.d_alokasi
                FROM tm_nota_penjualan a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                LEFT JOIN tr_salesman s ON (s.id = a.id_salesman)
                LEFT JOIN cte m ON (m.id_nota = a.id)
                INNER JOIN public.tm_user_area g on g.id_area = a.id_area and a.id_company = g.id_company
                INNER JOIN (
                    SELECT DISTINCT a.id_document, c.d_receive
                    FROM produksi.tm_nota_penjualan_item a
                    INNER JOIN produksi.tm_sj_item b ON (b.id = a.id_document_reff)
                    INNER JOIN produksi.tm_sj c ON (c.id = b.id_document)
                    inner join tr_product_base z on z.id = b.id_product
                    WHERE a.id_company = $this->id_company
                    $where_brand
                    ORDER BY 1
                ) bb ON (bb.id_document = a.id),
                LATERAL (SELECT (COALESCE(d_receive, (a.d_document + INTERVAL '1 day' * c.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (a.n_customer_toplength::numeric))::date AS d_jatuh_tempo_top ) cc
                WHERE a.d_document BETWEEN '$date_from' AND '$date_to' AND a.v_meterai > 0 AND a.id_company = $this->id_company AND a.i_status = '6' AND g.username = '$this->username'
                AND (
                    a.i_document ILIKE '%$search%' OR
                    m.i_alokasi ILIKE '%$search%'OR
                    c.e_customer_name ILIKE '%$search%' OR
                    b.e_area ILIKE '%$search%' OR
                    s.e_sales ILIKE '%$search%'
                ) $where_and $paginate
            SQL;
            return $this->db->query($sql);
        } else if ($laporan == 'exp_hitung_nilai_stock_hpp') {
            $search = str_replace(" ", "", $search);
            // $periodeYm = date('Ym', strtotime($periode.'-01'));
            $dfrom = date('Y-m-01', strtotime($periode . '-01'));
            $dto = date('Y-m-t', strtotime($periode . '-01'));

            $sql_mutasi = $this->get_sql_mutasi_hpp($this->id_company, $dfrom, $dto, $search);

            $sql = <<<SQL
                    $sql_mutasi
                    $paginate
            SQL;
            // var_dump($sql); die();

            return $this->db->query($sql);
        } else if ($laporan == 'saldo_hllpd') {
            $th = substr($periode, 0, 4);
            $bl = substr($periode, 5, 2);
            $date_from = $periode . '-01';
            $i_periode = $th . $bl;

            if ($bl == '12') {
                $bl = '01';
                $th = $th + 1;
                $date_to = $th . '-' . $bl . '-01';
            } else {
                $bl = $bl + 1;
                $date_to =  $th . '-' . $bl . '-01';
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    x.e_coa_name ILIKE '%$search%' OR
                    x.i_coa ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT
                    id,
                    area,
                    trim(e_coa_name_header) e_coa_name_header,
                    i_document,
                    tanggal_bukti d_document,
                    i_bukti AS no_voucher,
                    tanggal tanggal_voucher,
                    i_coa,
                    trim(e_coa_name) e_coa_name,
                    i_coa_header,
                    debet AS debet,
                    credit AS credit,
                    sum(saldo) over (partition by i_coa order by d_entry , i_document) AS balance
                FROM
                    (
                    select
                        0 AS x,
                        0 AS id,
                        NULL AS i_document,
                        NULL AS i_bukti,
                        null as area,
                        ('$date_from')::date AS tanggal,
                        ('$date_from')::date AS tanggal_bukti,
                        'Saldo Awal '||b.e_coa_name AS e_remark,
                        null AS i_coa,
                        null AS e_coa_name,
                        b.i_coa as i_coa_header,
                        b.e_coa_name as e_coa_name_header,
                        n_saldo_awal AS debet,
                        0 AS credit,
                        n_saldo_awal AS saldo,
                        ('$date_from')::date AS d_entry
                    FROM
                        tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                    WHERE
                        e_mutasi_periode = '$i_periode'
                        AND a.id_company = '$this->id_company'
                        AND b.f_alokasi_hutang_lain = true
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_rv_item AS id,
                        i_rv_id AS i_document,
                        i_rv_id AS i_bukti,
                        e_area as area,
                        a.d_rv AS tanggal,
                        b.d_bukti AS tanggal_bukti,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        dd.i_coa as i_coa_header,
                        dd.e_coa_name as e_coa_name_header,
                        b.v_rv AS debet,
                        0 AS credit,
                        b.v_rv AS saldo,
                        a.d_entry
                    FROM
                        tm_rv a
                    INNER JOIN tm_rv_item b ON
                        (b.i_rv = a.i_rv)
                    INNER JOIN tr_area c ON
                        (c.id = a.i_area)
                    INNER JOIN tr_coa d ON
                        (d.id = b.i_coa)
                    INNER JOIN tr_coa dd ON
                        (dd.id = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = dd.i_coa_ledger and e.i_company = '$this->id_company'
                    INNER JOIN (SELECT DISTINCT i_area FROM tm_user_area WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.i_area = c.i_area)
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_rv BETWEEN '$date_from' AND '$date_to'::date - INTERVAL '1 day'
                        AND a.i_company = '$this->id_company'
                        AND d.f_alokasi_hutang_lain = true
                UNION ALL
                    SELECT
                        1 AS x,
                        b.i_pv_item AS id,
                        i_pv_id AS i_document,
                        i_pv_id AS i_bukti,
                        e_area as area,
                        a.d_pv AS tanggal,
                        b.d_bukti AS tanggal_bukti,
                        b.e_remark,
                        d.i_coa,
                        d.e_coa_name,
                        dd.i_coa as i_coa_header,
                        dd.e_coa_name as e_coa_name_header,
                        0 AS debet,
                        b.v_pv AS credit,
                        b.v_pv*-1 AS saldo,
                        a.d_entry
                    FROM
                        tm_pv a
                    INNER JOIN tm_pv_item b ON
                        (b.i_pv = a.i_pv)
                    INNER JOIN tr_area c ON
                        (c.id = a.i_area)
                    INNER JOIN (SELECT DISTINCT i_area FROM tm_user_area WHERE username = '$this->username' AND id_company = '$this->id_company') u ON (u.i_area = c.i_area)
                    INNER JOIN tr_coa d ON
                        (d.id = b.i_coa)
                    INNER JOIN tr_coa dd ON
                        (dd.id = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = dd.i_coa_ledger and e.i_company = '$this->id_company'
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_pv BETWEEN '$date_from' AND '$date_to'::date - INTERVAL '1 day'
                        AND a.i_company = '$this->id_company'
                        AND d.f_alokasi_hutang_lain = true
                UNION ALL
                    SELECT
                        1 AS x,
                        a.i_alokasi AS id,
                        a.i_alokasi_id AS i_document,
                        d.i_rv_id AS i_bukti,
                        e_area as area,
                        a.d_alokasi  AS tanggal,
                        c.d_bukti AS tanggal_bukti,
                        '' e_remark,
                        co.i_coa,
                        a.e_bank_name,
                        co.i_coa as i_coa_header,
                        c.e_coa_name as e_coa_name_header,
                        0 AS debet,
                        a.v_jumlah AS credit,
                        a.v_jumlah*-1 AS saldo,
                        a.d_entry
                    FROM tm_alokasi_hutang_lain_lain a
                    INNER JOIN tm_rv_item c ON c.i_rv_item = a.i_alokasihl_ref_id
                    INNER JOIN tm_rv d ON d.i_rv = c.i_rv
                    LEFT JOIN tr_coa co ON co.id = c.i_coa
                    INNER JOIN tr_area i ON i.id = a.id_area
                    WHERE
                        a.i_status::int IN ($check)
                        AND a.d_alokasi BETWEEN '$date_from' AND '$date_to'::date - INTERVAL '1 day'
                        AND a.id_company = '$this->id_company'
                ) AS x
                $like
                order by d_entry , i_document
                $paginate
                ;"

            );
        } else if ($laporan == 'umur_piutang') {
            $th = substr($date_to_nota, 0, 4);

            if (strlen($search) > 0) {
                $like = " WHERE (
                    dt.e_area_name ILIKE '%$search%' OR
                    dt.i_customer ILIKE '%$search%' OR
                    dt.e_customer_name ILIKE '%$search%'
                ) ";
            }

            $where_and = '';
            if (@$i_area != null && $i_area != '' && $i_area != '0') {
                $where_and = "AND (b.i_area = ''$i_area'' AND $this->id_company = ANY(b.id_company))";
            }

            return $this->db->query(
                "select dt.e_area_name,
                            dt.e_customer_name e_customer_name, dt.i_customer, dt.i_customer_id, dt.total,
                            dt.kategori1, dt.kategori2, dt.kategori3, dt.kategori4, dt.kategori5,
                            dt2.kategori1 bln0, dt2.kategori2 bln1, dt2.kategori3 bln2, dt2.kategori4 bln3, dt2.kategori5 bln4,
                            dt2.kategori6 bln5, dt2.kategori7 bln6, dt2.kategori8 bln7, dt2.kategori9 bln8, dt2.kategori10 bln9,
                            dt2.kategori11 bln10, dt2.kategori12 bln11, dt2.kategori13 bln12
                            , $this->id_company as i_company, dt.i_area, '$date_to_nota' AS dto, now() tglproses
                            from
                            (
                            select i_area||'-'||e_area_name e_area_name, e_customer_name, i_customer, i_customer_id, i_area,
                            coalesce(kategori1,0)+coalesce(kategori2,0)+coalesce(kategori3,0)+coalesce(kategori4,0)+coalesce(kategori5,0) total
                            , coalesce(kategori1,0) kategori1, coalesce(kategori2,0) kategori2, coalesce(kategori3,0) kategori3
                            , coalesce(kategori4,0) kategori4, coalesce(kategori5,0) kategori5
                            from crosstab('select e_customer_name, i_customer, i_customer_id, i_area, e_area_name, kategori, sum(v_sisa) saldo
                            from (
                            select
                                e_area_name,i_nota,d_nota,d_jatuh_tempo,e_customer_name,v_nota_netto,sum(v_sisa) v_sisa,
                                ''$date_to_nota''::date-d_jatuh_tempo as umur,
                                case when ''$date_to_nota''::date-d_jatuh_tempo > 90 then ''>90 hari''
                                    when ''$date_to_nota''::date-d_jatuh_tempo > 60 and ''$date_to_nota''::date-d_jatuh_tempo<91 then ''61-90 hari''
                                    when ''$date_to_nota''::date-d_jatuh_tempo > 30 and ''$date_to_nota''::date-d_jatuh_tempo<61 then ''31-60 hari''
                                    when ''$date_to_nota''::date-d_jatuh_tempo >= 0 and ''$date_to_nota''::date-d_jatuh_tempo<31 then ''0-30 hari''
                                    else ''Piutang Berjalan''
                                end as kategori,i_company,i_area,i_customer, i_customer_id
                                from (
                                    SELECT
                                        distinct initcap(b.e_area) AS e_area_name, coalesce(a.i_document_new, a.i_document) AS i_nota,a.d_document as d_nota,
                                        CAST(coalesce(e.d_receive, (a.d_document + CAST(g.n_customer_toleransi || ''days'' AS INTERVAL))) + CAST(a.n_customer_toplength || ''days'' AS INTERVAL) AS date) AS d_jatuh_tempo,
                                        g.e_customer_name||''(''||g.i_customer||'')''  AS e_customer_name, a.v_bersih v_nota_netto, COALESCE (future_bayar.v_jumlah, 0)+a.v_sisa v_sisa,
                                        a.id_company i_company, b.i_area, g.i_customer, a.id_customer AS i_customer_id
                                    FROM
                                        tm_nota_penjualan a
                                    INNER JOIN (
                                        SELECT a.id_document, string_agg(DISTINCT COALESCE (c.i_document_new,c.i_document),'', '' ORDER BY COALESCE (c.i_document_new,c.i_document)) AS i_sj, string_agg(DISTINCT c.d_document::varchar,'', '' ORDER BY c.d_document::varchar) AS d_sj, max(c.d_receive) AS d_receive
                                        FROM tm_nota_penjualan_item a
                                        INNER JOIN tm_sj_item b ON (b.id = a.id_document_reff)
                                        INNER JOIN tm_sj c ON (c.id = b.id_document)
                                        WHERE a.id_company = $this->id_company AND c.i_status = ''6''
                                        GROUP BY 1
                                    ) e ON (e.id_document = a.id)
                                    INNER JOIN tr_area b ON
                                        (b.id = a.id_area)
                                    INNER JOIN tr_customer g ON
                                        (g.id = a.id_customer)
                                    LEFT JOIN tr_city h ON
                                        (h.id = g.id_city)
                                    inner join public.tm_user_area u on
                                        (u.id_area = b.id and u.username = ''$this->username'')
                                    LEFT JOIN (
                                                SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                                                FROM tm_alokasi_piutang_item a
                                                INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                                                WHERE b.d_alokasi::date > ''$date_to_nota''
                                                    AND b.i_status  = ''6'' AND b.id_company = $this->id_company
                                                GROUP BY 1
                                    ) future_bayar ON future_bayar.id_nota = a.id
                                    where a.i_status=''6'' and a.id_company = $this->id_company
                                        and COALESCE (future_bayar.v_jumlah, 0)+a.v_sisa > 0 $where_and
                                ) dt
                                where d_nota <= ''$date_to_nota''
                                group by e_area_name,i_nota,d_nota,d_jatuh_tempo,e_customer_name,v_nota_netto,i_company,i_area,i_customer, i_customer_id
                                ORDER BY d_nota, i_nota
                                ) dt
                                group by e_customer_name, i_area, e_area_name, i_customer, i_customer_id, kategori
                                order by e_customer_name, i_customer, i_customer_id, kategori',
                                'select e_aging from public.tr_aging') as
                                ( e_customer_name varchar, i_customer varchar, i_customer_id bigint,i_area varchar, e_area_name varchar, kategori1 numeric,kategori2 numeric,kategori3 numeric,kategori4 numeric,kategori5 numeric)
                            ) dt
                            left join
                            (
                                select i_area||'-'||e_area_name e_area_name, e_customer_name, i_customer, i_customer_id, i_area,
                                coalesce(kategori1,0) kategori1, coalesce(kategori2,0) kategori2, coalesce(kategori3,0) kategori3
                                , coalesce(kategori4,0) kategori4, coalesce(kategori5,0) kategori5
                                , coalesce(kategori6,0) kategori6, coalesce(kategori7,0) kategori7, coalesce(kategori8,0) kategori8
                                , coalesce(kategori9,0) kategori9, coalesce(kategori10,0) kategori10, coalesce(kategori11,0) kategori11
                                , coalesce(kategori12,0) kategori12, coalesce(kategori13,0) kategori13
                              from crosstab('select e_customer_name, i_customer, i_customer_id, i_area, e_area_name, kategori, sum(v_sisa) saldo
                                from (
                                select
                                    e_area_name,i_nota,d_nota,d_jatuh_tempo,e_customer_name,v_nota_netto,sum(v_sisa) v_sisa,
                                    ''$date_to_nota''::date-d_jatuh_tempo as umur,
                                        case when to_char(d_nota,''yyyy'')<''$th'' then ''0-Tahun Lalu''
                                        else to_char(d_nota,''yyyymm'')
                                    end as kategori,i_company,i_area,i_customer, i_customer_id
                                    from (
                                        SELECT
                                            distinct initcap(b.e_area) AS e_area_name, coalesce(a.i_document_new, a.i_document) AS i_nota,a.d_document as d_nota,
                                            CAST(coalesce(e.d_receive, (a.d_document + CAST(g.n_customer_toleransi || ''days'' AS INTERVAL))) + CAST(a.n_customer_toplength || ''days'' AS INTERVAL) AS date) AS d_jatuh_tempo,
                                            g.e_customer_name||''(''||g.i_customer||'')''  AS e_customer_name, a.v_bersih v_nota_netto, COALESCE (future_bayar.v_jumlah, 0)+a.v_sisa v_sisa,
                                            a.id_company i_company, b.i_area, g.i_customer, a.id_customer AS i_customer_id
                                        FROM
                                            tm_nota_penjualan a
                                        INNER JOIN (
                                            SELECT a.id_document, string_agg(DISTINCT COALESCE (c.i_document_new,c.i_document),'', '' ORDER BY COALESCE (c.i_document_new,c.i_document)) AS i_sj, string_agg(DISTINCT c.d_document::varchar,'', '' ORDER BY c.d_document::varchar) AS d_sj, max(c.d_receive) AS d_receive
                                            FROM tm_nota_penjualan_item a
                                            INNER JOIN tm_sj_item b ON (b.id = a.id_document_reff)
                                            INNER JOIN tm_sj c ON (c.id = b.id_document)
                                            WHERE a.id_company = $this->id_company AND c.i_status = ''6''
                                            GROUP BY 1
                                        ) e ON (e.id_document = a.id)
                                        INNER JOIN tr_area b ON
                                            (b.id = a.id_area)
                                        INNER JOIN tr_customer g ON
                                            (g.id = a.id_customer)
                                        LEFT JOIN tr_city h ON
                                            (h.id = g.id_city)
                                        inner join public.tm_user_area u on
                                            (u.id_area = b.id and u.username = ''$this->username'')
                                        LEFT JOIN (
                                                    SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                                                    FROM tm_alokasi_piutang_item a
                                                    INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                                                    WHERE b.d_alokasi::date > ''$date_to_nota''
                                                        AND b.i_status  = ''6'' AND b.id_company = $this->id_company
                                                    GROUP BY 1
                                        ) future_bayar ON future_bayar.id_nota = a.id
                                        where a.i_status=''6'' and a.id_company = $this->id_company
                                            and COALESCE (future_bayar.v_jumlah, 0)+a.v_sisa > 0 $where_and
                                    ) dt
                                    where d_nota <= ''$date_to_nota''
                                    group by e_area_name,i_nota,d_nota,d_jatuh_tempo,e_customer_name,v_nota_netto,i_company,i_area,i_customer, i_customer_id
                                    ORDER BY d_nota, i_nota
                                    ) dt
                                    group by e_customer_name, i_area, e_area_name, i_customer, i_customer_id, kategori
                                    order by e_customer_name, i_customer, i_customer_id, kategori',
                                    'select distinct year_month_date from public.dt_date dd where year_date =''$th'' union all select ''0-Tahun Lalu'' order by year_month_date ') as
                                    ( e_customer_name varchar, i_customer varchar, i_customer_id bigint,i_area varchar, e_area_name varchar, kategori1 numeric,kategori2 numeric,kategori3 numeric,kategori4 numeric,kategori5 numeric,kategori6 numeric, kategori7 numeric,kategori8 numeric,kategori9 numeric,kategori10 numeric,kategori11 numeric,kategori12 numeric,kategori13 numeric)
                                ) dt2 on dt.i_area=dt2.i_area and dt.i_customer_id=dt2.i_customer_id
                                $like
                                ORDER BY dt.i_area,dt.e_customer_name, dt.i_customer
                                $paginate;"
            );
        } else if ($laporan == 'dnap_retur') {

            /*$where_and = '';

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_dn_ap_retur_beli ILIKE '%$search%' OR
                    e.e_supplier_name ILIKE '%$search%'
                ) ";
            }

            $sql = "select a.i_dn_ap_retur_beli i_document,
                    to_char(a.d_dn_ap_retur_beli, 'DD FMMonth YYYY') AS d_document,
                    c.id as id_retur, c.i_document as i_document_sjr,
                    to_char(c.d_document, 'DD FMMonth YYYY') AS d_document_sjr,
                    e.i_supplier, e.e_supplier_name,
                    a.v_total as v_bersih, a.v_sisa
                from tm_dn_ap_retur_beli a
    			INNER JOIN tm_dn_ap_retur_beli_item b ON (a.id = b.id_dn_ap_retur_beli AND a.id_company = b.id_company)
    			INNER JOIN tm_nota_retur_beli c ON (b.id_retur_beli = c.id AND b.id_company = c.id_company)
    			INNER JOIN tr_supplier e ON (a.i_supplier = e.i_supplier AND a.id_company = e.id_company)
                where a.id_company = $this->id_company
                and a.d_dn_ap_retur_beli between '$date_from' and '$date_to'
                $where_and
                $like
                $paginate
            ";*/

            return $this->db->query(
                "WITH BBK AS (
                    SELECT DISTINCT a.id_document, COALESCE(b.i_retur_beli, c.i_document) AS i_bbk, COALESCE(b.d_retur, c.d_document) AS d_bbk
                    FROM tm_nota_retur_beli_item a
                    LEFT JOIN tm_retur_belibahanbaku b ON (b.id = a.id_referensi AND a.id_retur_gudang = '1')
                    LEFT JOIN tm_retur_pembelian_distributor c ON (c.id = a.id_referensi AND a.id_retur_gudang = '5')
                    WHERE a.id_company = $this->id_company
                    ORDER BY 1
                )
                SELECT b.i_supplier, b.e_supplier_name, a.i_document, a.d_document, c.i_bbk AS i_document_bbm, c.d_bbk AS d_document_bbm, a.v_gross, a.v_discount, a.v_netto, a.v_sisa, a.e_remark
                FROM tm_nota_retur_beli a
                INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
                LEFT JOIN BBK c ON (c.id_document = a.id)
                WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$date_from' AND '$date_to'
                AND (
                    a.i_document ILIKE '%$search%' OR
                    c.i_bbk ILIKE '%$search%' OR
                    b.e_supplier_name ILIKE '%$search%'
                )
                $paginate"
            );
        } else if ($laporan == 'alokasidnap_retur') {
            $where = '';

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = "";
            }

            return $this->db->query(
                "SELECT * FROM (
                    SELECT DISTINCT
                        s.i_supplier,
                        s.e_supplier_name,
                        b.i_alokasi_id AS i_document,
                        b.d_alokasi AS d_document,
                        c.i_document AS i_dn,
                        c.d_document AS d_dn,
                        a.v_jumlah AS v_dn,
                        COALESCE (r0.i_nota, r1.i_document, r2.i_document, r3.i_document, r4.i_document, r5.i_ap_cn) AS i_nota,
                        COALESCE (r0.d_nota, r1.d_document, r2.d_document, r3.d_document, r4.d_document, r5.d_ap_cn) AS d_nota,
                        COALESCE (r0.d_jatuh_tempo, r1.d_jatuh_tempo, r2.d_jatuh_tempo, r3.d_jatuh_tempo, r4.d_jatuh_tempo, r5.d_ap_cn) AS d_jatuh_tempo,
                        COALESCE (r0.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier, r4.i_nota_supplier, 'Kredit Nota') AS i_faktur_supplier,
                        /* CASE
                            WHEN (a.table_name IS NULL OR a.table_name = 'tm_notabtb') THEN r0.v_sisa
                            WHEN a.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa
                            WHEN a.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa
                            WHEN a.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa
                            WHEN a.table_name = 'tm_faktur_pembelian_barang_jadi' THEN r4.v_sisa
                            WHEN a.table_name = 'tm_ap_cn' THEN r5.v_sisa
                        END  AS sisa_nota,
                        CASE
                            WHEN (a.table_name IS NULL OR a.table_name = 'tm_notabtb') THEN r0.v_sisa + a.v_jumlah
                            WHEN a.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa + a.v_jumlah
                            WHEN a.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa + a.v_jumlah
                            WHEN a.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa + a.v_jumlah
                            WHEN a.table_name = 'tm_faktur_pembelian_barang_jadi' THEN r4.v_sisa + a.v_jumlah
                            WHEN a.table_name = 'tm_ap_cn' THEN r5.v_sisa + a.v_jumlah
                        END  AS jumlah_nota, */
                        a.v_jumlah AS v_alokasi,
                        a.v_sisa AS v_sisa_nota,
                        a.v_sisa + a.v_jumlah  AS v_jumlah_nota,
                        a.e_remark
                    FROM tm_alokasi_dn_item a
                    INNER JOIN tm_alokasi_dn b ON (b.i_alokasi = a.i_alokasi)
                    INNER JOIN tm_nota_retur_beli c ON (c.id = b.id_dn)
                    INNER JOIN tr_supplier s ON s.id = b.id_supplier
                    LEFT JOIN tm_notabtb r0 ON (r0.id = a.id_nota AND (a.table_name IS NULL OR a.table_name = 'tm_notabtb'))
                    LEFT JOIN tm_faktur_makloon_barang_jadi r1 ON r1.id = a.id_nota AND a.table_name = 'tm_faktur_makloon_barang_jadi'
                    LEFT JOIN tm_faktur_makloon_material r2 ON r2.id = a.id_nota AND a.table_name = 'tm_faktur_makloon_material'
                    LEFT JOIN tm_faktur_makloon_panel r3 ON (r3.id = a.id_nota AND a.table_name = 'tm_faktur_makloon_panel')
                    LEFT JOIN tm_faktur_pembelian_barang_jadi r4 ON (r4.id = a.id_nota AND a.table_name = 'tm_faktur_pembelian_barang_jadi')
                    LEFT JOIN tm_ap_cn r5 ON (r5.id = a.id_nota AND a.table_name = 'tm_ap_cn')
                    WHERE b.id_company = '$this->id_company' AND b.d_alokasi BETWEEN '$date_from' AND '$date_to'
                    ORDER BY b.d_alokasi ASC
                ) a
                WHERE (
                    i_supplier ILIKE '%$search%' OR
                    e_supplier_name ILIKE '%$search%' OR
                    i_document ILIKE '%$search%' OR
                    i_dn ILIKE '%$search%' OR
                    i_nota ILIKE '%$search%' OR
                    i_faktur_supplier ILIKE '%$search%'
                )
                $paginate"
            );
        } else if ($laporan == 'dnap_nonretur') {

            $where_and = '';

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_dn_nr ILIKE '%$search%' OR
                    e.e_supplier_name ILIKE '%$search%' OR
                    c.i_coa ILIKE '%$search%' OR
                    c.e_coa_name ILIKE '%$search%' OR
                    a.e_remark ILIKE '%$search%'
                ) ";
            }

            $sql = "
                SELECT a.i_dn_nr as i_document, a.d_dn_nr AS d_document,
                e.i_supplier, e.e_supplier_name,  c.i_coa , c.e_coa_name, a.i_referensi, a.d_referensi,
                a.v_gross , a.v_disc, a.v_total, a.v_sisa, a.e_remark
                from tm_dn_nr a
                INNER JOIN tr_supplier e ON (a.i_supplier = e.i_supplier AND a.id_company = e.id_company)
                inner join tr_coa c on (a.id_coa = c.id)
                where a.id_company = $this->id_company
                and a.i_status::int IN ($check) and a.d_dn_nr between '$date_from' and '$date_to'
                $where_and
                $like
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'alokasidnap_nonretur') {
            // $where = '';

            // $where_supplier_group = '';
            // if (@$i_supplier_group != null && $i_supplier_group != '') {
            //     $where_supplier_group = "";
            // }

            // if (strlen($search) > 0) {
            //     $like = "AND (
            //         i_nota ILIKE '%$search%'
            //         OR tap.i_alokasi_id ILIKE '%$search%'
            //     ) ";
            // }
            // return $this->db->query("select distinct
            //         tap.i_alokasi,
            //         ts.e_supplier_name,
            //         COALESCE (tn.d_nota+tn.n_top::int, r1.d_jatuh_tempo, r2.d_jatuh_tempo, r3.d_jatuh_tempo  )::date  AS d_jatuh_tempo,
            //         tp.i_dn_nr i_pv_id,
            //         tp.d_dn_nr d_pv,
            //         tap.i_alokasi_id,
            //         tap.d_alokasi,
            //         tp.v_total as jumlahbk,
            //         tapi.v_jumlah as jumlahalokasi,
            //         tap.v_lebih,
            //         COALESCE (tn.i_nota, r1.i_document, r2.i_document, r3.i_document) AS i_nota,
            //         COALESCE (tn.d_nota, r1.d_document, r2.d_document, r3.d_document) AS d_nota,
            //         COALESCE (tn.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier) AS i_faktur_supplier,
            //         CASE
            //             WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_sisa
            //             WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa
            //             WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa
            //             WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa
            //         END  AS sisa_nota,
            //         CASE
            //             WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_sisa + tapi.v_jumlah
            //             WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa + tapi.v_jumlah
            //             WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa + tapi.v_jumlah
            //             WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa + tapi.v_jumlah
            //         END AS jumlah_nota,
            //         tapi.e_remark
            //     FROM tm_alokasi_dn_nr_item tapi
            //     INNER JOIN tm_alokasi_dn_nr tap ON tap.i_alokasi = tapi.i_alokasi
            //     INNER JOIN tm_dn_nr tp ON tp.id = tap.id_dn
            //     INNER JOIN tr_supplier ts ON ts.id = tap.id_supplier
            //     LEFT JOIN tm_notabtb tn ON tn.id = tapi.id_nota AND (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb')
            //     LEFT JOIN tm_faktur_makloon_barang_jadi r1 ON r1.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_barang_jadi'
            //     LEFT JOIN tm_faktur_makloon_material r2 ON r2.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_material'
            //     LEFT JOIN tm_faktur_makloon_panel r3 ON r3.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_panel'
            //     where tap.i_status::int IN ($check) and
            //         tap.f_alokasi_cancel = 'f'
            //         and tap.id_company = '$this->id_company'
            //         and tap.d_alokasi between '$date_from' AND '$date_to'
            //         $where $where_supplier_group
            //         $like
            //     order by tap.d_alokasi asc
            //     $paginate");
            return $this->db->query("
                SELECT b.i_alokasi_id as i_document, b.d_alokasi as d_document,
                c.i_dn_nr as i_document_ref, c.d_dn_nr as d_document_ref,
                d.i_supplier , d.e_supplier_name, e.e_coa_name, b.v_jumlah as v_alokasi_total,  b.v_lebih as v_alokasi_total_lebih,
                COALESCE (tn.i_nota, r1.i_document, r2.i_document, r3.i_document) AS i_nota,
                COALESCE (tn.d_nota, r1.d_document, r2.d_document, r3.d_document) AS d_nota,
                a.v_sisa + a.v_jumlah as v_nota_alokasi, a.v_jumlah, a.v_sisa as v_sisa_nota,
                COALESCE (tn.d_jatuh_tempo, r1.d_jatuh_tempo, r2.d_jatuh_tempo, r3.d_jatuh_tempo) AS d_jatuh_tempo,
                COALESCE (tn.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier) AS i_faktur_supplier
                from tm_alokasi_dn_nr_item a
                INNER JOIN tm_alokasi_dn_nr b ON a.i_alokasi = b.i_alokasi
                INNER JOIN tm_dn_nr c ON c.id = b.id_dn
                INNER JOIN tr_supplier d ON d.id = b.id_supplier
                inner join tr_coa e on (c.id_coa = e.id)
                LEFT JOIN tm_notabtb tn ON tn.id = a.id_nota AND (a.table_name IS NULL OR a.table_name = 'tm_notabtb')
                LEFT JOIN tm_faktur_makloon_barang_jadi r1 ON r1.id = a.id_nota AND a.table_name = 'tm_faktur_makloon_barang_jadi'
                LEFT JOIN tm_faktur_makloon_material r2 ON r2.id = a.id_nota AND a.table_name = 'tm_faktur_makloon_material'
                LEFT JOIN tm_faktur_makloon_panel r3 ON r3.id = a.id_nota AND a.table_name = 'tm_faktur_makloon_panel'
                where b.i_status::int IN ($check) and b.id_company = $this->id_company
                and b.d_alokasi between '$date_from' and '$date_to'
                AND (
                    b.i_alokasi_id ILIKE '%$search%' OR
                    c.i_dn_nr ILIKE '%$search%' OR
                    d.e_supplier_name ILIKE '%$search%' OR
                    e.e_coa_name ILIKE '%$search%' OR
                    tn.i_nota ILIKE '%$search%' OR
                    r1.i_document ILIKE '%$search%' OR
                    r2.i_document ILIKE '%$search%' OR
                    r3.i_document ILIKE '%$search%'
                )
                order by b.d_alokasi asc
                $paginate
            ");
        } else if ($laporan == 'cnap') {

            $where_and = '';

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_ap_cn ILIKE '%$search%' OR
                    e.e_supplier_name ILIKE '%$search%'
                ) ";
            }

            $sql = "
                select a.i_ap_cn i_document, to_char(a.d_ap_cn, 'DD FMMonth YYYY') AS d_document,
                e.i_supplier, e.e_supplier_name, a.v_total v_bersih, a.v_sisa
                from tm_ap_cn a
    			INNER JOIN tr_supplier e ON (a.i_supplier = e.i_supplier AND a.id_company = e.id_company)
                where a.id_company = $this->id_company
                and a.d_ap_cn between '$date_from' and '$date_to'
                $where_and
                $like
                $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'cash_flow') {

            $id_company = $this->id_company;

            $_periode = date('Ym');
            if ($periode != '') {
                $_periode = str_replace("-", "", $periode);
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '' && $i_supplier_group != '0') {
                $where_supplier_group = " AND i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    e_area ILIKE '%$search%'
                ) ";
            }

            $tahun = substr($periode, 0, 4);
            $nbln = (int) substr($periode, 5, 2);
            $tahunx  = (int)$tahun - 1;
            $ntot    = $nbln + 1;
            $_periode_x = $tahunx . '12';

            $sql = <<<SQL
                select ROW_NUMBER() OVER (ORDER BY dt.i_coa) as no
                                    , i_company,tahun,i_coa,e_coa_name
                                    , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04
                                    , sum(bln05) bln05, sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09
                                    , sum(bln10) bln10, sum(bln11) bln11, sum(bln12) bln12
                                    , '$_periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_rv,''yyyy'') tahun, to_char(tr.d_rv,''mm'') bln, sum(tri.v_rv) v_nilai
                                from tm_rv_item tri
                                join tm_rv tr using (i_rv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_rv,''yyyy'')=''$tahun'' and to_char(tr.d_rv,''yyyymm'')<=''$_periode''
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar,i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_rv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_rv_item tri
                                join tm_rv tr using (i_rv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_rv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                            ) dt
                            group by i_company,tahun,i_coa,e_coa_name
                            order by i_coa
                    $paginate
                SQL;

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'opname_giro') {

            $dfrom  = date('Y-m-d', strtotime($date_from));
            $dto    = date('Y-m-d', strtotime($date_to));

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND b.id = $i_area";
            }

            if (strlen($search) > 0) {
                $like = " AND (
                    a.i_giro_id ILIKE '%$search%' OR
                    c.e_customer_name ILIKE '%$search%'OR
                    c.i_customer ILIKE '%$search%' OR
                    b.e_area ILIKE '%$search%'
                ) ";
            }

            $sql = "select
                        a.i_giro,
                        a.i_giro_id,
                        to_char(a.d_giro, 'DD FMMonth YYYY') as d_giro,
                        b.i_area || ' - ' || initcap(b.e_area) as e_area,
                        c.i_customer,
                        c.e_customer_name,
                        a.d_giro_terima,
                        a.d_giro_cair,
                        a.d_giro_tolak,
                        a.d_giro_duedate,
                        a.e_giro_bank,
                        a.v_jumlah as jml,
                        a.e_giro_description
                    from tm_giro_masuk a
                    inner join tr_area b on a.i_area = b.id
                    inner join tr_customer c on a.i_customer = c.id
                    inner join public.tm_user_area d on a.i_area = d.id_area and d.username = '$this->username' and a.i_company = d.id_company
                    where a.i_company = $this->id_company
                    and a.f_giro_batal = 'f'
                    and a.f_giro_cair = 'f'
                    and a.i_status_cair <> '6'
                    $where_and
                    $like
                    $paginate
            ";

            return $this->db->query($sql);
        } else if ($laporan == 'mutasi_nilai_stock_hpp') {
            $search = str_replace(" ", "", $search);
            // $periodeYm = date('Ym', strtotime($periode.'-01'));
            $dfrom = date('Y-m-01', strtotime($periode . '-01'));
            $dto = date('Y-m-t', strtotime($periode . '-01'));

            $sql_mutasi = $this->queryMutasiHPP($this->id_company, $dfrom, $dto, $search);

            $sql = <<<SQL
                    $sql_mutasi
                    $paginate
            SQL;
            // var_dump($sql); die();

            return $this->db->query($sql);
        } // end if

    }

    public function cf_kasmasuk_total($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                select i_company,tahun
                                    , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04
                                    , sum(bln05) bln05, sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09
                                    , sum(bln10) bln10, sum(bln11) bln11, sum(bln12) bln12
                                    , '$_periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_rv,''yyyy'') tahun, to_char(tr.d_rv,''mm'') bln, sum(tri.v_rv) v_nilai
                                from tm_rv_item tri
                                join tm_rv tr using (i_rv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_rv,''yyyy'')=''$tahun'' and to_char(tr.d_rv,''yyyymm'')<=''$_periode''
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar,i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_rv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_rv_item tri
                                join tm_rv tr using (i_rv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_rv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                            ) dt
                            group by i_company,tahun
                SQL;

        return $this->db->query($sql, FALSE);
    }

    public function cf_kaskeluar($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                        select ROW_NUMBER() OVER (ORDER BY coalesce(dt.i_kategori1,'04'), coalesce(dt.i_kategori2,'99'), coalesce(dt.i_kategori3,'99'), coalesce(dt.i_kategori4,'99'), dt.i_coa) as no
                                , coalesce(dt.i_kategori1,'04')||coalesce(dt.i_kategori2,'99')||coalesce(dt.i_kategori3,'99') || coalesce(dt.i_kategori4,'99') i_kategori
                                , coalesce(tck.e_kategori1_name,'BIAYA') e_kategori1_name
                                , coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA') e_kategori2_name
                                , coalesce(tck3.e_kategori3_name,'PENGELUARAN  LAINNYA') e_kategori3_name
                                , coalesce(tck4.e_kategori4_name,'PENGELUARAN  LAINNYA') e_kategori4_name
                                , coalesce(dt.i_kategori1,'04') i_kategori1
                                , coalesce(dt.i_kategori2,'99') i_kategori2
                                , coalesce(dt.i_kategori3,'99') i_kategori3
                                , coalesce(dt.i_kategori4,'99') i_kategori4
                                , i_company,tahun,i_coa,e_coa_name
                                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                                , sum(bln12) bln12
                                , '$periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                                group by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar, i_kategori1 bpchar(2), i_kategori2 bpchar(2), i_kategori3 bpchar(2), i_kategori4 bpchar(2), i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, tc.i_coa, tc.e_coa_name, sum(tri.v_pv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa, i_kategori1, i_kategori2, i_kategori3, i_kategori4
                            ) dt
                            left join tr_coa_kategori1 tck using (i_kategori1)
                            left join tr_coa_kategori2 tck2 using (i_kategori1,i_kategori2)
                            left join tr_coa_kategori3 tck3 using (i_kategori1,i_kategori2,i_kategori3)
                            left join tr_coa_kategori4 tck4 using (i_kategori1,i_kategori2,i_kategori3,i_kategori4)
                            group by coalesce(tck.e_kategori1_name,'BIAYA'), coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA')
                                , coalesce(tck3.e_kategori3_name,'PENGELUARAN  LAINNYA')
                                , coalesce(tck4.e_kategori4_name,'PENGELUARAN  LAINNYA')
                                , coalesce(dt.i_kategori1,'04')
                                , coalesce(dt.i_kategori2,'99')
                                , coalesce(dt.i_kategori3,'99')
                                , coalesce(dt.i_kategori4,'99')
                                , i_company,tahun,i_coa,e_coa_name
                            order by i_kategori1, i_kategori2, i_kategori3, i_kategori4, dt.i_coa
                        SQL;

        return $this->db->query($sql, FALSE);
    }


    public function cf_kaskeluar_total($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                        select i_company,tahun
                                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                                , sum(bln12) bln12
                                , '$periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                                group by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar, i_kategori1 bpchar(2), i_kategori2 bpchar(2), i_kategori3 bpchar(2), i_kategori4 bpchar(2), i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, tc.i_coa, tc.e_coa_name, sum(tri.v_pv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa, i_kategori1, i_kategori2, i_kategori3, i_kategori4
                            ) dt
                            left join tr_coa_kategori1 tck using (i_kategori1)
                            left join tr_coa_kategori2 tck2 using (i_kategori1,i_kategori2)
                            left join tr_coa_kategori3 tck3 using (i_kategori1,i_kategori2,i_kategori3)
                            left join tr_coa_kategori4 tck4 using (i_kategori1,i_kategori2,i_kategori3,i_kategori4)
                            group by i_company,tahun
                SQL;

        return $this->db->query($sql, FALSE);
    }

    public function cf_kasmasukkeluar_total($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                select i_company,tahun
                                    , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04
                                    , sum(bln05) bln05, sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09
                                    , sum(bln10) bln10, sum(bln11) bln11, sum(bln12) bln12
                                    , '$_periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_rv,''yyyy'') tahun, to_char(tr.d_rv,''mm'') bln, sum(tri.v_rv) v_nilai
                                from tm_rv_item tri
                                join tm_rv tr using (i_rv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_rv,''yyyy'')=''$tahun'' and to_char(tr.d_rv,''yyyymm'')<=''$_periode''
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar,i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_rv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_rv_item tri
                                join tm_rv tr using (i_rv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_rv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                                union all
                                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0)*-1 bln01, coalesce(bln02,0)*-1 bln02, coalesce(bln03,0)*-1 bln03
                                , coalesce(bln04,0)*-1 bln04, coalesce(bln05,0)*-1 bln05, coalesce(bln06,0)*-1 bln06, coalesce(bln07,0)*-1 bln07, coalesce(bln08,0)*-1 bln08
                                , coalesce(bln09,0)*-1 bln09, coalesce(bln10,0)*-1 bln10, coalesce(bln11,0)*-1 bln11, coalesce(bln12,0)*-1 bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_pv)*-1 bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                            ) dt
                            group by i_company,tahun
                SQL;

        return $this->db->query($sql, FALSE);
    }

    public function cf_kaskeluartotal1($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                        select
                                 coalesce(i_kategori1,'04') i_kategori1
                                , coalesce(tck.e_kategori1_name,'BIAYA') e_kategori1_name
                                , i_company,tahun
                                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                                , sum(bln12) bln12
                                , '$periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                                group by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar, i_kategori1 bpchar(2), i_kategori2 bpchar(2), i_kategori3 bpchar(2), i_kategori4 bpchar(2), i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, tc.i_coa, tc.e_coa_name, sum(tri.v_pv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa, i_kategori1, i_kategori2, i_kategori3, i_kategori4
                            ) dt
                            left join tr_coa_kategori1 tck using (i_kategori1)
                            left join tr_coa_kategori2 tck2 using (i_kategori1,i_kategori2)
                            left join tr_coa_kategori3 tck3 using (i_kategori1,i_kategori2,i_kategori3)
                            left join tr_coa_kategori4 tck4 using (i_kategori1,i_kategori2,i_kategori3,i_kategori4)
                            group by i_company,tahun,coalesce(i_kategori1,'04'),coalesce(tck.e_kategori1_name,'BIAYA')
                            order by i_company,tahun,i_kategori1,e_kategori1_name
                        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cf_kaskeluartotal2($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                        select
                                 coalesce(i_kategori1,'04') i_kategori1
                                , coalesce(tck.e_kategori1_name,'BIAYA') e_kategori1_name
                                , coalesce(i_kategori2,'99') i_kategori2
                                , coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA') e_kategori2_name
                                , i_company,tahun
                                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                                , sum(bln12) bln12
                                , '$periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                                group by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar, i_kategori1 bpchar(2), i_kategori2 bpchar(2), i_kategori3 bpchar(2), i_kategori4 bpchar(2), i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, tc.i_coa, tc.e_coa_name, sum(tri.v_pv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa, i_kategori1, i_kategori2, i_kategori3, i_kategori4
                            ) dt
                            left join tr_coa_kategori1 tck using (i_kategori1)
                            left join tr_coa_kategori2 tck2 using (i_kategori1,i_kategori2)
                            left join tr_coa_kategori3 tck3 using (i_kategori1,i_kategori2,i_kategori3)
                            left join tr_coa_kategori4 tck4 using (i_kategori1,i_kategori2,i_kategori3,i_kategori4)
                            group by i_company,tahun,coalesce(i_kategori1,'04'), coalesce(tck.e_kategori1_name,'BIAYA'), coalesce(i_kategori2,'99'), coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA')
                            order by i_company,tahun,i_kategori1,i_kategori2,e_kategori2_name
                        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cf_kaskeluartotal3($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                        select
                                 coalesce(i_kategori1,'04') i_kategori1
                                , coalesce(tck.e_kategori1_name,'BIAYA') e_kategori1_name
                                , coalesce(i_kategori2,'99') i_kategori2
                                , coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA') e_kategori2_name
                                , coalesce(i_kategori3,'99') i_kategori3
                                , coalesce(tck3.e_kategori3_name,'PENGELUARAN  LAINNYA') e_kategori3_name
                                , i_company,tahun
                                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                                , sum(bln12) bln12
                                , '$periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                                group by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar, i_kategori1 bpchar(2), i_kategori2 bpchar(2), i_kategori3 bpchar(2), i_kategori4 bpchar(2), i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, tc.i_coa, tc.e_coa_name, sum(tri.v_pv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa, i_kategori1, i_kategori2, i_kategori3, i_kategori4
                            ) dt
                            left join tr_coa_kategori1 tck using (i_kategori1)
                            left join tr_coa_kategori2 tck2 using (i_kategori1,i_kategori2)
                            left join tr_coa_kategori3 tck3 using (i_kategori1,i_kategori2,i_kategori3)
                            left join tr_coa_kategori4 tck4 using (i_kategori1,i_kategori2,i_kategori3,i_kategori4)
                            group by i_company,tahun,coalesce(i_kategori1,'04'), coalesce(tck.e_kategori1_name,'BIAYA'), coalesce(i_kategori2,'99'), coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA'), coalesce(i_kategori3,'99'), coalesce(tck3.e_kategori3_name,'PENGELUARAN  LAINNYA')
                            order by i_company,tahun,i_kategori1,i_kategori2,i_kategori3,e_kategori3_name
                        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cf_kaskeluartotal4($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
                        select
                                 coalesce(i_kategori1,'04') i_kategori1
                                , coalesce(tck.e_kategori1_name,'BIAYA') e_kategori1_name
                                , coalesce(i_kategori2,'99') i_kategori2
                                , coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA') e_kategori2_name
                                , coalesce(i_kategori3,'99') i_kategori3
                                , coalesce(tck3.e_kategori3_name,'PENGELUARAN  LAINNYA') e_kategori3_name
                                , coalesce(i_kategori4,'99') i_kategori4
                                , coalesce(tck4.e_kategori4_name,'PENGELUARAN  LAINNYA') e_kategori4_name
                                , i_company,tahun
                                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                                , sum(bln12) bln12
                                , '$periode' AS i_periode, now() tglproses
                            from
                            (
                                select i_company, tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                                from crosstab('select tc.i_coa, tc.e_coa_name, tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                                group by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                                order by tc.i_kategori1, tc.i_kategori2, tc.i_kategori3, tc.i_kategori4, tr.i_company, tahun, tc.i_coa,  bln',
                                'select i_month from tr_month') as
                                ( i_coa varchar, e_coa_name varchar, i_kategori1 bpchar(2), i_kategori2 bpchar(2), i_kategori3 bpchar(2), i_kategori4 bpchar(2), i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                                union all
                                select tr.i_company, '$tahun' tahun, i_kategori1, i_kategori2, i_kategori3, i_kategori4, tc.i_coa, tc.e_coa_name, sum(tri.v_pv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                                from tm_pv_item tri
                                join tm_pv tr using (i_pv)
                                left join tr_coa tc on tc.id=tri.i_coa
                                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa, i_kategori1, i_kategori2, i_kategori3, i_kategori4
                            ) dt
                            left join tr_coa_kategori1 tck using (i_kategori1)
                            left join tr_coa_kategori2 tck2 using (i_kategori1,i_kategori2)
                            left join tr_coa_kategori3 tck3 using (i_kategori1,i_kategori2,i_kategori3)
                            left join tr_coa_kategori4 tck4 using (i_kategori1,i_kategori2,i_kategori3,i_kategori4)
                            group by i_company,tahun,coalesce(i_kategori1,'04'), coalesce(tck.e_kategori1_name,'BIAYA'), coalesce(i_kategori2,'99'), coalesce(tck2.e_kategori2_name,'PENGELUARAN  LAINNYA')
                            , coalesce(i_kategori3,'99'), coalesce(tck3.e_kategori3_name,'PENGELUARAN  LAINNYA'), coalesce(i_kategori4,'99'), coalesce(tck4.e_kategori4_name,'PENGELUARAN  LAINNYA')
                            order by i_company,tahun,i_kategori1,i_kategori2,i_kategori3,i_kategori4,e_kategori4_name
                        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cf_saldokasbank($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $periodeawal = $tahun . '01';
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
            select
                i_company,tahun, case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then '110' else i_coa end i_coa
                , case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then 'SALDO KAS BESAR + KAS KECIL' else (case when i_coa='9' then e_coa_name else 'SALDO '||e_coa_name end ) end e_coa_name
                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                , sum(bln12) bln12
                , '$periode' AS i_periode, now() tglproses
            from
            (
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, i_company, substring(e_mutasi_periode,1,4) tahun, substring(e_mutasi_periode,5,2) bln, sum(n_saldo_awal) v_nilai
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                    WHERE e_mutasi_periode >= ''$periodeawal'' AND e_mutasi_periode <= ''$periode'' AND a.id_company = $id_company
                    group by i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                    order by i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(n_saldo_awal) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                WHERE e_mutasi_periode = '$_periode_x' AND a.id_company = $id_company
                group by i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_rv,''yyyy'') tahun, to_char(tr.d_rv,''mm'') bln, sum(tri.v_rv) v_nilai
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_rv,''yyyy'')=''$tahun'' and to_char(tr.d_rv,''yyyymm'')<=''$_periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar,i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_rv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_rv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0)*-1 bln01, coalesce(bln02,0)*-1 bln02, coalesce(bln03,0)*-1 bln03
                , coalesce(bln04,0)*-1 bln04, coalesce(bln05,0)*-1 bln05, coalesce(bln06,0)*-1 bln06, coalesce(bln07,0)*-1 bln07, coalesce(bln08,0)*-1 bln08
                , coalesce(bln09,0)*-1 bln09, coalesce(bln10,0)*-1 bln10, coalesce(bln11,0)*-1 bln11, coalesce(bln12,0)*-1 bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_pv)*-1 bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
            ) dt
            group by i_company,tahun,case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then '110' else i_coa end
                , case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then 'SALDO KAS BESAR + KAS KECIL' else (case when i_coa='9' then e_coa_name else 'SALDO '||e_coa_name end ) end
            order by i_company,tahun,i_coa, e_coa_name
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cf_saldokasbank_sel($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $periodeawal = $tahun . '01';
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
            select
                i_company,tahun, case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then '110' else i_coa end i_coa
                , case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then '+/-SALDO KAS BESAR + KAS KECIL' else (case when i_coa='9' then e_coa_name else '+/-SALDO '||e_coa_name end ) end e_coa_name
                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                , sum(bln12) bln12
                , '$periode' AS i_periode, now() tglproses
            from
            (
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, i_company, substring(e_mutasi_periode,1,4) tahun, substring(e_mutasi_periode,5,2) bln, sum(n_saldo_awal) v_nilai
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                    WHERE e_mutasi_periode >= ''$periodeawal'' AND e_mutasi_periode <= ''$periode'' AND a.id_company = $id_company
                    group by i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                    order by i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(n_saldo_awal) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                WHERE e_mutasi_periode = '$_periode_x' AND a.id_company = $id_company
                group by i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_rv,''yyyy'') tahun, to_char(tr.d_rv,''mm'') bln, sum(tri.v_rv) v_nilai
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_rv,''yyyy'')=''$tahun'' and to_char(tr.d_rv,''yyyymm'')<=''$_periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar,i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_rv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_rv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0)*-1 bln01, coalesce(bln02,0)*-1 bln02, coalesce(bln03,0)*-1 bln03
                , coalesce(bln04,0)*-1 bln04, coalesce(bln05,0)*-1 bln05, coalesce(bln06,0)*-1 bln06, coalesce(bln07,0)*-1 bln07, coalesce(bln08,0)*-1 bln08
                , coalesce(bln09,0)*-1 bln09, coalesce(bln10,0)*-1 bln10, coalesce(bln11,0)*-1 bln11, coalesce(bln12,0)*-1 bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_pv)*-1 bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0)*-1 bln01, coalesce(bln02,0)*-1 bln02, coalesce(bln03,0)*-1 bln03
                , coalesce(bln04,0)*-1 bln04, coalesce(bln05,0)*-1 bln05, coalesce(bln06,0)*-1 bln06, coalesce(bln07,0)*-1 bln07, coalesce(bln08,0)*-1 bln08
                , coalesce(bln09,0)*-1 bln09, coalesce(bln10,0)*-1 bln10, coalesce(bln11,0)*-1 bln11, coalesce(bln12,0)*-1 bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, i_company, substring(e_mutasi_periode,1,4) tahun, substring(e_mutasi_periode,5,2) bln, sum(n_saldo_awal) v_nilai
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                    WHERE e_mutasi_periode >= ''$periodeawal'' AND e_mutasi_periode <= ''$periode'' AND a.id_company = $id_company
                    group by i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                    order by i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
            ) dt
            group by i_company,tahun,case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then '110' else i_coa end
                , case when (i_coa ilike '110-11%' or i_coa ilike '110-12%') then '+/-SALDO KAS BESAR + KAS KECIL' else (case when i_coa='9' then e_coa_name else '+/-SALDO '||e_coa_name end ) end
            order by i_company,tahun,i_coa, e_coa_name
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cf_saldokasbank_total($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $periodeawal = $tahun . '01';
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
            select
                i_company,tahun, sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                , sum(bln12) bln12
                , '$periode' AS i_periode, now() tglproses
            from
            (
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, i_company, substring(e_mutasi_periode,1,4) tahun, substring(e_mutasi_periode,5,2) bln, sum(n_saldo_awal) v_nilai
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                    WHERE e_mutasi_periode >= ''$periodeawal'' AND e_mutasi_periode <= ''$periode'' AND a.id_company = $id_company
                    group by i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                    order by i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(n_saldo_awal) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                WHERE e_mutasi_periode = '$_periode_x' AND a.id_company = $id_company
                group by i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_rv,''yyyy'') tahun, to_char(tr.d_rv,''mm'') bln, sum(tri.v_rv) v_nilai
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_rv,''yyyy'')=''$tahun'' and to_char(tr.d_rv,''yyyymm'')<=''$_periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar,i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_rv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_rv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0)*-1 bln01, coalesce(bln02,0)*-1 bln02, coalesce(bln03,0)*-1 bln03
                , coalesce(bln04,0)*-1 bln04, coalesce(bln05,0)*-1 bln05, coalesce(bln06,0)*-1 bln06, coalesce(bln07,0)*-1 bln07, coalesce(bln08,0)*-1 bln08
                , coalesce(bln09,0)*-1 bln09, coalesce(bln10,0)*-1 bln10, coalesce(bln11,0)*-1 bln11, coalesce(bln12,0)*-1 bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_pv)*-1 bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
            ) dt
            group by i_company,tahun
            order by i_company,tahun
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cf_saldokasbank_total_selisih($periode)
    {
        $id_company = $this->id_company;

        $_periode = date('Ym');
        if ($periode != '') {
            $_periode = str_replace("-", "", $periode);
        }

        $tahun = substr($periode, 0, 4);
        $nbln = (int) substr($periode, 5, 2);
        $periodeawal = $tahun . '01';
        $tahunx  = (int)$tahun - 1;
        $ntot    = $nbln + 1;
        $_periode_x = $tahunx . '12';

        $sql = <<<SQL
            select
                i_company,tahun
                , sum(bln00) bln00, sum(bln01) bln01, sum(bln02) bln02, sum(bln03) bln03, sum(bln04) bln04, sum(bln05) bln05
                , sum(bln06) bln06, sum(bln07) bln07, sum(bln08) bln08, sum(bln09) bln09, sum(bln10) bln10, sum(bln11) bln11
                , sum(bln12) bln12
                , '$periode' AS i_periode, now() tglproses
            from
            (
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, i_company, substring(e_mutasi_periode,1,4) tahun, substring(e_mutasi_periode,5,2) bln, sum(n_saldo_awal) v_nilai
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                    WHERE e_mutasi_periode >= ''$periodeawal'' AND e_mutasi_periode <= ''$periode'' AND a.id_company = $id_company
                    group by i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                    order by i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(n_saldo_awal) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                WHERE e_mutasi_periode = '$_periode_x' AND a.id_company = $id_company
                group by i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0) bln01, coalesce(bln02,0) bln02, coalesce(bln03,0) bln03
                , coalesce(bln04,0) bln04, coalesce(bln05,0) bln05, coalesce(bln06,0) bln06, coalesce(bln07,0) bln07, coalesce(bln08,0) bln08
                , coalesce(bln09,0) bln09, coalesce(bln10,0) bln10, coalesce(bln11,0) bln11, coalesce(bln12,0) bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_rv,''yyyy'') tahun, to_char(tr.d_rv,''mm'') bln, sum(tri.v_rv) v_nilai
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_rv,''yyyy'')=''$tahun'' and to_char(tr.d_rv,''yyyymm'')<=''$_periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar,i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_rv) bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_rv_item tri
                join tm_rv tr using (i_rv)
                join public.tr_rv_type e on e.i_rv_type = tr.i_rv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_rv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0)*-1 bln01, coalesce(bln02,0)*-1 bln02, coalesce(bln03,0)*-1 bln03
                , coalesce(bln04,0)*-1 bln04, coalesce(bln05,0)*-1 bln05, coalesce(bln06,0)*-1 bln06, coalesce(bln07,0)*-1 bln07, coalesce(bln08,0)*-1 bln08
                , coalesce(bln09,0)*-1 bln09, coalesce(bln10,0)*-1 bln10, coalesce(bln11,0)*-1 bln11, coalesce(bln12,0)*-1 bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, tr.i_company, to_char(tr.d_pv,''yyyy'') tahun, to_char(tr.d_pv,''mm'') bln, sum(tri.v_pv) v_nilai
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status=''6'' and tc.f_cash_flow=''t'' and tr.i_company=$id_company and to_char(tr.d_pv,''yyyy'')=''$tahun'' and to_char(tr.d_pv,''yyyymm'')<=''$periode''
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                order by tr.i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
                union all
                select tr.i_company, '$tahun' tahun, tc.i_coa, tc.e_coa_name, sum(tri.v_pv)*-1 bln00, 0 bln01, 0 bln02, 0 bln03, 0 bln04, 0 bln05, 0 bln06
                , 0 bln07, 0 bln08, 0 bln09, 0 bln10, 0 bln11, 0 bln12
                from tm_pv_item tri
                join tm_pv tr using (i_pv)
                join public.tr_pv_type e on e.i_pv_type = tr.i_pv_type and e.i_company = tr.i_company
                left join tr_coa tc on tc.i_coa=e.i_coa_group
                where tr.i_status='6' and tc.f_cash_flow='t' and tr.i_company=$id_company and to_char(tr.d_pv,'yyyymm')='$_periode_x'
                group by tr.i_company, tc.e_coa_name, tahun, tc.i_coa
                union all
                select i_company, tahun, i_coa, e_coa_name, 0 bln00, coalesce(bln01,0)*-1 bln01, coalesce(bln02,0)*-1 bln02, coalesce(bln03,0)*-1 bln03
                , coalesce(bln04,0)*-1 bln04, coalesce(bln05,0)*-1 bln05, coalesce(bln06,0)*-1 bln06, coalesce(bln07,0)*-1 bln07, coalesce(bln08,0)*-1 bln08
                , coalesce(bln09,0)*-1 bln09, coalesce(bln10,0)*-1 bln10, coalesce(bln11,0)*-1 bln11, coalesce(bln12,0)*-1 bln12
                from crosstab('select tc.i_coa, tc.e_coa_name, i_company, substring(e_mutasi_periode,1,4) tahun, substring(e_mutasi_periode,5,2) bln, sum(n_saldo_awal) v_nilai
                    from tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa tc ON (tc.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = tc.i_coa_ledger and e.i_company = $id_company
                    WHERE e_mutasi_periode >= ''$periodeawal'' AND e_mutasi_periode <= ''$periode'' AND a.id_company = $id_company
                    group by i_company, tc.e_coa_name, tahun, tc.i_coa,  bln
                    order by i_company, tahun, tc.i_coa,  bln',
                'select i_month from tr_month') as
                ( i_coa varchar, e_coa_name varchar, i_company bigint, tahun varchar(4),bln01 numeric,bln02 numeric,bln03 numeric,bln04 numeric,bln05 numeric,bln06 numeric,bln07 numeric,bln08 numeric,bln09 numeric,bln10 numeric,bln11 numeric,bln12 numeric)
            ) dt
            group by i_company,tahun
            order by i_company,tahun
        SQL;
        return $this->db->query($sql, FALSE);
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

    public function get_area_by_id($id)
    {
        $sql = "SELECT * FROM tr_area WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_area_by_i_area($i_area)
    {
        $sql = "SELECT * FROM tr_area WHERE i_area='$i_area'";
        return $this->db->query($sql);
    }

    public function get_area_by_coa($id)
    {
        $sql = "SELECT trim(replace(e_coa_name,'Kas Kecil','')) AS e_area FROM tr_coa WHERE id=$id";
        return $this->db->query($sql);
    }

    public function kreditnotaretur_detail($search, $offset, $limit, $id_bbm, $no_limit = true)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $like = '';
        if (strlen($search) > 0) {
            $like = " AND (
                c.i_product_base ILIKE '%$search%' OR
                c.e_product_basename ILIKE '%$search%'
            ) ";
        }

        $sql = "
            select c.i_product_base, c.e_product_basename, d.n_diskon1, d.n_diskon2, d.n_diskon3, d.id_referensi,
            a.n_quantity, a.v_price, e.i_pajak, e.d_pajak, a.e_remark
            from tm_bbm_retur_item a
            inner join tm_bbm_retur b on a.id_document = b.id
            inner join tr_product_base c on a.id_product = c.id
            inner join (
                select b.id_document, b.id_product, b.id_referensi, b.n_diskon1, b.n_diskon2, b.n_diskon3
                from tm_retur_penjualan a
                inner join tm_retur_penjualan_item b on a.id = b.id_document
                where a.id_company = $this->id_company
            ) d on a.id_referensi = d.id_document and a.id_product = d.id_product
            inner join tm_nota_penjualan e on e.id = d.id_referensi
            where a.id_document = $id_bbm
            $like
            $paginate
        ";
        return $this->db->query($sql);
    }

    public function kreditnotaretur_detail_export($id_bbm)
    {
        $idbbm = implode(', ', $id_bbm);

        $sql = "
            select c.i_product_base, c.e_product_basename, d.n_diskon1, d.n_diskon2, d.n_diskon3, d.id_referensi,
            a.n_quantity, a.v_price, e.i_pajak, e.d_pajak, a.e_remark
            from tm_bbm_retur_item a
            inner join tm_bbm_retur b on a.id_document = b.id
            inner join tr_product_base c on a.id_product = c.id
            inner join (
                select b.id_document, b.id_product, b.id_referensi, b.n_diskon1, b.n_diskon2, b.n_diskon3
                from tm_retur_penjualan a
                inner join tm_retur_penjualan_item b on a.id = b.id_document
                where a.id_company = $this->id_company
            ) d on a.id_referensi = d.id_document and a.id_product = d.id_product
            inner join tm_nota_penjualan e on e.id = d.id_referensi
            where a.id_document IN ($idbbm)
        ";

        return $this->db->query($sql);
    }

    public function biaya_vs_omset_detail($search, $offset, $limit, $id_area, $d_from, $d_to, $no_limit = true)
    {
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $and = '';
        if ($id_area != 'null') {
            $and = " and b.i_area = $id_area";
        }

        $like = '';
        if (strlen($search) > 0) {
            $like = " AND (
                a.e_coa_name ILIKE '%$search%' OR
                a.i_coa ILIKE '%$search%'
            ) ";
        }

        $sql = "
            select a.i_coa , a.e_coa_name, coalesce(sum(c.v_pv),0) as v_pv
            from tr_coa a
            left join tm_pv_item b on (b.i_coa = a.id $and)
            left join tm_pv c on (b.i_pv = c.i_pv and c.i_company = $this->id_company and to_char(c.d_pv, 'yyyymm') between to_char('$d_from'::date, 'yyyymm') AND to_char('$d_to'::date, 'yyyymm')
            and c.i_status = '6')
            where a.f_biaya = true
            $like
            group by 1,2
            order by a.i_coa
            $paginate
        ";

        return $this->db->query($sql);
    }

    public function dataExportBiayaVsOmset($dfrom, $dto)
    {
        $sql1 = "
            with biaya as (
                select c.i_area as id_area,
                sum(c.v_pv) filter (where b.f_kas_kecil = true) as v_kas_kecil,
                sum(c.v_pv) filter (where b.f_kas_besar = true) as v_kas_besar,
                sum(c.v_pv) filter (where b.f_kas_bank = true) as v_kas_bank
                from tm_pv a
                inner join tr_pv_type b on (a.i_company = b.i_company and a.i_pv_type = b.i_pv_type)
                inner join tm_pv_item c on (a.i_pv = c.i_pv)
                inner join tr_coa d on (c.i_coa = d.id)
                where a.i_company = '$this->id_company' and to_char(a.d_pv, 'yyyymm') between to_char('$dfrom'::date, 'yyyymm') AND to_char('$dto'::date, 'yyyymm') and a.i_status = '6'
                and d.f_biaya = true
                group by 1
            ), nota as (
                SELECT id_area, sum(v_bersih) as v_omset from tm_nota_penjualan
                where id_company = '$this->id_company' and to_char(d_document, 'yyyymm') between to_char('$dfrom'::date, 'yyyymm') AND to_char('$dto'::date, 'yyyymm') and i_status = '6'
                group by 1
            )
            select a.id as id_area, i_area, e_area, l1.v_kas_kecil, l1.v_kas_besar, l1.v_kas_bank,
            l1.v_kas_kecil + l1.v_kas_besar + l1.v_kas_bank as v_total_biaya, l1.v_omset,
            coalesce(l1.v_omset / NULLIF((l1.v_kas_kecil + l1.v_kas_besar + l1.v_kas_bank), 0),0) AS n_percent
            from tr_area a
            left join biaya b on (a.id = b.id_area)
            left join nota c on (a.id = c.id_area)
            , lateral (
                select coalesce(v_kas_kecil,0) as v_kas_kecil, coalesce(v_kas_besar,0) as v_kas_besar,
                coalesce(v_kas_bank,0) as v_kas_bank, coalesce(v_omset,0) as v_omset
            ) as l1
            where $this->id_company = any(a.id_company) and a.f_status = true
            order by a.i_area
        ";

        $sql2 = "
            select a.i_coa , a.e_coa_name, coalesce(sum(c.v_pv),0) as v_pv
            from tr_coa a
            left join tm_pv_item b on (b.i_coa = a.id)
            left join tm_pv c on (b.i_pv = c.i_pv and c.i_company = $this->id_company and to_char(c.d_pv, 'yyyymm') between to_char('$dfrom'::date, 'yyyymm') AND to_char('$dto'::date, 'yyyymm')
            and c.i_status = '6')
            where a.f_biaya = true
            group by 1,2
            order by a.i_coa
        ";

        $sql3 = "
            select b.i_area, b.e_area, a.i_coa , a.e_coa_name, coalesce(sum(c.v_pv),0) as v_pv
            from tr_coa a
            cross join tr_area b
            left join lateral (
                select x.i_area, x.i_coa, x.v_pv from tm_pv_item x
                inner join tm_pv y on (x.i_pv = y.i_pv)
                where x.i_coa = a.id and x.i_area = b.id
                and y.i_company = $this->id_company and to_char(y.d_pv, 'yyyymm') between to_char('$dfrom'::date, 'yyyymm') AND to_char('$dto'::date, 'yyyymm') and y.i_status = '6'
            ) as c on (a.id = c.i_coa and b.id = c.i_area)
            where a.f_biaya = true and $this->id_company = any(b.id_company) and b.f_status = true
            group by 1,2,3,4
            order by b.i_area, b.e_area, a.i_coa
        ";

        $data = [
            'sheet1' => $this->db->query($sql1),
            'sheet2' => $this->db->query($sql2),
            'sheet3' => $this->db->query($sql3),
        ];

        return $data;
    }

    public function target_collection_detail($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $id_area, $laporan, $type, $check = '6', $no_limit = true, $check_nota = null, $periode = null)
    {
        $where = '';
        $like = '';
        $and = '';
        $or = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        $id_company = $this->id_company;
        $_periode = str_replace("-", "", $periode);

        /** detail type nota */
        // $sql_nota = <<<SQL
        //         /** target collection by area by nota */
        //         WITH CTE AS (
        //                     SELECT d.i_area, c.e_customer_name, a.d_nota, e.id AS id_nota, e.i_document, f_telat, sum(a.v_jumlah) AS v_jumlah
        //                     FROM tm_alokasi_piutang_item a
        //                     INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
        //                     INNER JOIN tr_customer c ON c.id = b.id_customer
        //                     INNER JOIN tr_area d ON d.id = c.id_area
        //                     INNER JOIN tm_nota_penjualan e ON e.id = a.id_nota,
        //                         LATERAL (SELECT (b.d_alokasi > e.d_jatuh_tempo)::bool AS f_telat) AS q_telat
        //                     WHERE b.i_status = '6'
        //                         AND to_char(b.d_alokasi, 'YYYYMM') = '$_periode'
        //                         AND to_char(e.d_jatuh_tempo, 'YYYYMM') <= '$_periode'
        //                         AND b.id_company = $id_company
        //                         AND d.id = $id_area
        //                     GROUP BY 1,2,3,4,5,6
        //         )
        //         SELECT a.i_area, a.e_area,
        //                 b.e_customer_name,
        //                 b.d_document,
        //                 b.i_document,
        //                 COALESCE (t.v_target, 0)::NUMERIC AS v_target,
        //                 COALESCE (t.v_target - v_total, 0)::NUMERIC AS v_belum_bayar,
        //                 COALESCE (c.v_jumlah, 0)::NUMERIC AS v_bayar,
        //                 COALESCE (persen_bayar.n_persen, 0)::numeric n_persen_bayar,
        //                 COALESCE (d.v_jumlah, 0)::NUMERIC AS v_bayar_telat,
        //                 COALESCE (persen_bayar_telat.n_persen, 0)::numeric n_persen_bayar_telat,
        //                 COALESCE (v_total, 0)::NUMERIC AS v_total,
        //                 COALESCE (persen_total.n_persen, 0)::numeric AS n_persen_total
        //         FROM tr_area a
        //         LEFT JOIN (
        //                     SELECT c.id AS id_area, b.e_customer_name, a.d_document, a.i_document, a.id AS id_nota, sum(a.v_sisa) AS v_target
        //                     FROM tm_nota_penjualan a
        //                     INNER JOIN tr_customer b ON b.id = a.id_customer
        //                     INNER JOIN tr_area c ON c.id = b.id_area
        //                     WHERE a.i_status = '6'
        //                         AND to_char(d_jatuh_tempo, 'YYYYMM') <= '$_periode'
        //                         AND a.id_company = $id_company
        //                         AND c.id = $id_area
        //                     GROUP BY 1, 2, 3, 4, 5
        //         ) b ON b.id_area = a.id
        //         LEFT JOIN tm_target_collection t ON t.id_area = b.id_area AND t.id_nota = b.id_nota AND t.e_periode = '$_periode'
        //         LEFT JOIN CTE c ON c.i_area = a.i_area AND c.f_telat = 'f' AND c.id_nota = b.id_nota AND c.e_customer_name = b.e_customer_name
        //         LEFT JOIN CTE d ON d.i_area = a.i_area AND d.f_telat = 't' AND d.id_nota = b.id_nota AND d.e_customer_name = b.e_customer_name,
        //         LATERAL (SELECT (COALESCE (c.v_jumlah,0)) + COALESCE (d.v_jumlah, 0) AS v_total) q_total,
        //         LATERAL (SELECT (COALESCE (c.v_jumlah, 0)/NULLIF(t.v_target, 0)* 100) AS n_persen) persen_bayar,
        //         LATERAL (SELECT (COALESCE (d.v_jumlah, 0)/NULLIF(t.v_target, 0)* 100) AS n_persen) persen_bayar_telat,
        //         LATERAL (SELECT (COALESCE (v_total/NULLIF(t.v_target, 0)* 100)) n_persen) persen_total
        //         WHERE f_status = 't'
        //             AND a.id = $id_area
        //             AND (a.e_area ILIKE '%$search%' OR b.e_customer_name ILIKE '%$search%' OR b.i_document ILIKE '%$search%') $paginate
        // SQL;

        $sql_nota = <<<SQL
                /** target collection by area by nota */
                SELECT b.i_area, b.e_area, d.e_customer_name, d.d_document, coalesce(d.i_document_new, d.i_document) AS i_document,
                    sum(v_target) AS v_target, sum(a.v_sisa) AS v_belum_bayar,
                    sum(v_tidak_telat) AS v_bayar, sum(v_tidak_telat) / nullif(sum(v_target),0) * 100 as n_persen_bayar,
                    sum(v_telat) AS v_bayar_telat, sum(v_telat) / nullif(sum(v_target),0) * 100 as n_persen_bayar_telat,
                    sum(v_realisasi) AS v_total, sum(v_realisasi) / nullif(sum(v_target),0) * 100 as n_persen_total
                FROM f_perhitungan_target_collection('$id_company', '$_periode') a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tm_nota_penjualan d ON (d.id = a.id_nota)
                WHERE a.id_area = '$id_area' AND (d.e_customer_name ILIKE '%$search%' OR coalesce(d.i_document_new, d.i_document) ILIKE '%$search%')
                GROUP BY 1,2,3,4,5
                ORDER BY 4,5
                $paginate
            SQL;

        /** detail type sales */
        /* $sql_sales = <<<SQL
                WITH CTE AS (
                            SELECT d.id AS id_area, f.id_salesman, f.e_sales, f_telat, sum(a.v_jumlah) AS v_jumlah
                            FROM tm_alokasi_piutang_item a
                            INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                            INNER JOIN tr_customer c ON c.id = b.id_customer
                            INNER JOIN tr_area d ON d.id = c.id_area
                            INNER JOIN tm_nota_penjualan e ON e.id = a.id_nota
                            INNER JOIN (
                                        SELECT DISTINCT a.id, d.id_salesman, e.e_sales
                                        FROM tm_nota_penjualan a
                                        INNER JOIN tm_nota_penjualan_item b ON b.id_document = a.id
                                        INNER JOIN tm_sj_item c ON c.id = b.id_document_reff
                                        INNER JOIN tm_spb d ON d.id = c.id_document_reff
                                        INNER JOIN tr_salesman e ON e.id = d.id_salesman
                                        WHERE a.i_status = '6'
                                            AND a.id_company = $id_company
                                            AND d.id_area = $id_area
                                            AND to_char(a.d_jatuh_tempo, 'YYYYMM') <= '$_periode'
                            ) f ON f.id = e.id,
                            LATERAL (SELECT (d_alokasi > e.d_jatuh_tempo)::bool AS f_telat) AS q_telat
                            WHERE b.i_status = '6'
                                AND to_char(b.d_alokasi, 'YYYYMM') = '$_periode'
                                AND to_char(e.d_jatuh_tempo, 'YYYYMM') <= '$_periode'
                                AND b.id_company = $id_company
                                AND d.id = $id_area
                            GROUP BY 1,2,3,4
                )
                SELECT a.id, a.e_area,
                        b.e_sales,
                        COALESCE (t.v_target, 0)::NUMERIC AS v_target,
                        COALESCE (t.v_target - v_total, 0)::NUMERIC AS v_belum_bayar,
                        COALESCE (c.v_jumlah, 0)::NUMERIC AS v_bayar,
                        COALESCE (persen_bayar.n_persen, 0)::numeric n_persen_bayar,
                        COALESCE (d.v_jumlah, 0)::NUMERIC AS v_bayar_telat,
                        COALESCE (persen_bayar_telat.n_persen, 0)::numeric n_persen_bayar_telat,
                        COALESCE (v_total, 0)::NUMERIC AS v_total,
                        COALESCE (persen_total.n_persen, 0)::numeric AS n_persen_total
                FROM tr_area a
                LEFT JOIN (
                            SELECT d.id, b.id_salesman, b.e_sales, sum(a.v_sisa) AS v_belum_bayar
                            FROM tm_nota_penjualan a
                            INNER JOIN (
                                        SELECT DISTINCT a.id, d.id_salesman, e.e_sales
                                        FROM tm_nota_penjualan a
                                        INNER JOIN tm_nota_penjualan_item b ON b.id_document = a.id
                                        INNER JOIN tm_sj_item c ON c.id = b.id_document_reff
                                        INNER JOIN tm_spb d ON d.id = c.id_document_reff
                                        INNER JOIN tr_salesman e ON e.id = d.id_salesman
                                        WHERE a.id_company = $id_company
                                            AND a.i_status = '6'
                                            AND d.id_area = $id_area
                                            AND to_char(a.d_jatuh_tempo, 'YYYYMM') <= '$_periode'
                            ) b ON b.id = a.id
                            INNER JOIN tr_customer c ON c.id = a.id_customer
                            INNER JOIN tr_area d ON d.id = c.id_area
                            WHERE a.id_company = $id_company
                                AND c.id_area = $id_area
                                AND to_char(a.d_document, 'YYYYMM') <= '$_periode'
                            GROUP BY 1,2,3
                ) b ON b.id = a.id
                LEFT JOIN (
                    SELECT id_area, id_sales, sum(v_target) AS v_target
                    FROM tm_target_collection
                    WHERE id_company = $id_company AND e_periode = '$_periode' AND id_area = $id_area
                    GROUP BY 1, 2
                ) t ON t.id_area = a.id AND t.id_sales = b.id_salesman
                LEFT JOIN CTE c ON c.id_area = a.id AND c.f_telat = 'f' AND c.id_salesman = b.id_salesman
                LEFT JOIN CTE d ON d.id_area = a.id AND d.f_telat = 't' AND d.id_salesman = b.id_salesman,
                LATERAL (SELECT (COALESCE (c.v_jumlah,0)) + COALESCE (d.v_jumlah, 0) AS v_total) q_total,
                LATERAL (SELECT (COALESCE (c.v_jumlah, 0)/NULLIF(b.v_belum_bayar+v_total, 0)* 100) AS n_persen) persen_bayar,
                LATERAL (SELECT (COALESCE (d.v_jumlah, 0)/NULLIF(b.v_belum_bayar+v_total, 0)* 100) AS n_persen) persen_bayar_telat,
                LATERAL (SELECT (COALESCE (v_total/NULLIF(b.v_belum_bayar+v_total, 0)* 100)) n_persen) persen_total
                WHERE f_status = 't'
                    AND a.id = $id_area
                    AND (a.e_area ILIKE '%$search%' OR b.e_sales ILIKE '%$search%') $paginate
        SQL; */
        $sql_sales = <<<SQL
                SELECT a.id_area, b.e_area, c.e_sales,
                    sum(v_target) AS v_target, sum(a.v_sisa) AS v_belum_bayar,
                    sum(v_tidak_telat) AS v_bayar, sum(v_tidak_telat) / nullif(sum(v_target),0) * 100 as n_persen_bayar,
                    sum(v_telat) AS v_bayar_telat, sum(v_telat) / nullif(sum(v_target),0) * 100 as n_persen_bayar_telat,
                    sum(v_realisasi) AS v_total, sum(v_realisasi) / nullif(sum(v_target),0) * 100 as n_persen_total
                FROM f_perhitungan_target_collection('$id_company', '$_periode') a
                INNER JOIN tr_area b ON (b.id = a.id_area)
                INNER JOIN tr_salesman c ON (c.id = a.id_salesman)
                WHERE a.id_area = '$id_area' AND (c.e_sales ILIKE '%$search%')
                GROUP BY 1,2,3
                ORDER BY 3
                $paginate
        SQL;

        if ($type == 'nota') {
            return $this->db->query($sql_nota);
        }

        return $this->db->query($sql_sales);
    }

    public function get_list_supplier_group($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_supplier_group, e_supplier_group_name FROM tr_supplier_group WHERE f_status_cari = 't' AND id_company = $id_company";
        return $this->db->query($sql);
    }

    public function get_info($id_nota, $date_from = null, $date_to = null)
    {
        if ($id_nota !== 0) {
            return $this->db->query(
                "SELECT coalesce(c.i_document_new, c.i_document) as i_document, c.d_document, c.v_bersih, b.i_alokasi_id, b.d_alokasi, e.i_rv_id, f.e_coa_name, a.v_jumlah, a.v_sisa
                FROM tm_alokasi_piutang_item a
                INNER JOIN tm_alokasi_piutang b ON (b.i_alokasi = a.i_alokasi)
                INNER JOIN tm_nota_penjualan c ON (c.id = a.id_nota)
                INNER JOIN tm_rv_item d ON (d.i_rv_item = a.i_rv_item)
                INNER JOIN tm_rv e ON (e.i_rv = d.i_rv)
                INNER JOIN tr_coa f ON (f.id = e.i_coa)
                WHERE a.id_nota = '$id_nota' AND b.i_status = '6'
                ORDER BY b.d_alokasi;"
            );
        } else {
            return $this->db->query(
                "SELECT coalesce(c.i_document_new, c.i_document) as i_document, c.d_document, c.v_bersih, b.i_alokasi_id, b.d_alokasi, e.i_rv_id, f.e_coa_name, a.v_jumlah, a.v_sisa
                FROM tm_alokasi_piutang_item a
                INNER JOIN tm_alokasi_piutang b ON (b.i_alokasi = a.i_alokasi)
                INNER JOIN tm_nota_penjualan c ON (c.id = a.id_nota)
                INNER JOIN tm_rv_item d ON (d.i_rv_item = a.i_rv_item)
                INNER JOIN tm_rv e ON (e.i_rv = d.i_rv)
                INNER JOIN tr_coa f ON (f.id = e.i_coa)
                WHERE c.d_document BETWEEN '$date_from' AND '$date_to' AND b.i_status = '6'
                ORDER BY coalesce(c.i_document_new, c.i_document), c.d_document, b.d_alokasi;"
            );
        }
    }

    public function get_info_keterlambatan_percustomer($id_customer, $date_to_nota, $check_nota, $check = '6')
    {
        $where = '';

        $where_nota = '';
        if ($check_nota != null and $check_nota == 'nota') {
            $where_nota = "AND d_nota::DATE <= '$date_to_nota'::DATE";
        }

        $where_id_customer = '';
        if ($id_customer != null) {
            $where_id_customer = "AND a.id_customer = $id_customer";
        }

        return $this->db->query(
            "SELECT distinct
                i_customer,
                i_nota,
                d_nota,
                d_jatuh_tempo_top,
                i_sj,
                netto,
                lama,
                n_customer_toplength,
                e_type_industry_name,
                sum(COALESCE (v_future_bayar, 0) + sisa) sisa
            FROM(
                select
                    g.i_customer,
                    coalesce(a.i_document_new, a.i_document) AS i_nota,
                    a.d_document as d_nota,
                    CAST(coalesce(e.d_receive, (a.d_document + CAST(g.n_customer_toleransi || 'days' AS INTERVAL))) + CAST(a.n_customer_toplength || 'days' AS INTERVAL) AS date) AS d_jatuh_tempo_top,
                    a.v_bersih AS netto,
                    a.v_sisa AS sisa,
                    l.lama,
                    a.n_customer_toplength,
                    kk.e_type_industry_name,
                    future_bayar.v_jumlah AS v_future_bayar,
                    STRING_AGG(DISTINCT coalesce(e.i_document_new, e.i_document), ',') as i_sj
                FROM
                    tm_nota_penjualan a
                INNER JOIN (
                    SELECT
                        DISTINCT id_document,
                        id_document_reff
                    FROM
                        tm_nota_penjualan_item) c ON
                    (c.id_document = a.id)
                INNER JOIN (
                    SELECT
                        DISTINCT id, id_document,
                        id_document_reff
                    FROM
                        tm_sj_item) d ON
                    (d.id = c.id_document_reff)
                INNER JOIN tm_sj e ON
                    (e.id = d.id_document)
                INNER JOIN tm_spb j ON
                    (j.id = d.id_document_reff)
                INNER JOIN tr_area b ON
                    (b.id = e.id_area)
                INNER JOIN tr_salesman f ON
                    (f.id = j.id_salesman)
                INNER JOIN tr_customer g ON
                    (g.id = e.id_customer)
                INNER JOIN tr_city h ON
                    (h.id = g.id_city)
                inner join public.tm_user_area u on
                    (u.id_area = b.id and u.username = '$this->username')
                inner join tr_type_industry kk on
                    (kk.i_type_industry = g.i_type_industry and kk.id_company = g.id_company)
                LEFT JOIN (
                            SELECT id_nota, sum(a.v_jumlah) AS v_jumlah
                            FROM tm_alokasi_piutang_item a
                            INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                            WHERE b.d_alokasi::date > '$date_to_nota'
                                AND b.i_status  = '6'
                            GROUP BY 1
                ) future_bayar ON future_bayar.id_nota = a.id,
                lateral (select CAST(coalesce(e.d_receive, (a.d_document + CAST(g.n_customer_toleransi || 'days' AS INTERVAL))) + CAST(a.n_customer_toplength || 'days' AS INTERVAL) AS date) AS d_jatuh_tempo_top) i,
                lateral (select '$date_to_nota'::date AS dto) k,
                lateral (select k.dto - i.d_jatuh_tempo_top as lama) l
                WHERE
                    a.i_status::int IN ($check)
                    /* AND v_sisa > 0 */
                    AND a.id_company = '$this->id_company' $where $where_id_customer
                group by 1,2,3,4,5,6,7,8,9,10
            ) AS x
            WHERE COALESCE (v_future_bayar,0) + sisa > 0
            $where_nota
            group by 1,2,3,4,5,6,7,8,9
            ORDER BY i_customer, i_nota ASC;"
        );
    }

    public function exp_stock_nas_harga_beli_view($id)
    {
        $sql = <<<SQL
            select a.id_product_base AS id, b.i_product_base, b.e_product_basename, d.e_color_name, a.n_saldo_akhir, c.v_price,
            e.e_bagian_name, f.e_size_name, (a.n_saldo_akhir * c.v_price) AS v_total
            from (
                select * from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company')
            ) as a
            inner join tr_product_base b on a.id_product_base = b.id
            inner join tr_supplier_product_price c on a.id_product_base = c.id_product_base
            left join tr_color d on b.i_color = d.i_color and b.id_company = d.id_company
            left join tr_size f on f.id = b.id_size
            inner join tr_bagian e on a.i_bagian = e.i_bagian and a.id_company = e.id_company
            WHERE b.id = $id
        SQL;

        return $this->db->query($sql);
    }

    // public function hitung_hpp_old($i_periode)
    // {
    //     $i_periode_next = date('Ym', strtotime($i_periode. '-01 +1 month'));
    //     /** delete insert */
    //     $sql = <<<SQL
    //         DELETE FROM tm_mutasi_saldoawal_hpp WHERE id_company = $this->id_company AND i_periode = '$i_periode_next'
    //     SQL;
    //     $this->db->query($sql);

    //     $sql = <<<SQL
    //                 WITH
    //                 PRODUCT AS (
    //                     SELECT a.id, a.i_product_base, a.e_product_basename, b.e_color_name, c.e_size_name
    //                     FROM tr_product_base a
    //                     INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
    //                     LEFT JOIN tr_size c ON c.id = a.id_size
    //                     WHERE a.id_company = $this->id_company AND a.f_status = 't'
    //                 ),
    //                 PEMBELIAN AS (
    //                     SELECT
    //                         b.id_product,
    //                         ROUND(b.v_price_manual, 2)::numeric AS v_price_manual,
    //                         round(b.v_total_diskon, 2)::NUMERIC AS v_total_diskon,
    //                         COALESCE(a.d_entry, a.d_document::timestamp) AS d_entry,
    //                         SUM(b.n_quantity)::numeric AS n_quantity_beli
    //                     FROM tm_faktur_pembelian_barang_jadi a
    //                     INNER JOIN tm_faktur_pembelian_barang_jadi_item b ON b.id_document = a.id
    //                     INNER JOIN tm_btb_distributor c ON c.id = b.id_btb_distributor
    //                     INNER JOIN tr_bagian d ON d.i_bagian = c.i_bagian AND d.id_company = c.id_company
    //                     WHERE a.id_company = $this->id_company
    //                         AND a.i_status IN ('6','11')
    //                         AND to_char(a.d_document, 'YYYY-MM') = '$i_periode'
    //                     GROUP BY 1,2,3,4
    //                 ),
    //                 PENJUALAN AS (
    //                     SELECT
    //                         b.id_product,
    //                         SUM(b.n_quantity)::numeric AS n_quantity_jual
    //                     FROM tm_nota_penjualan a
    //                     JOIN tm_nota_penjualan_item b ON b.id_document = a.id
    //                     WHERE a.id_company = $this->id_company
    //                         AND a.i_status IN ('6')
    //                         AND to_char(a.d_document, 'YYYY-MM') = '$i_periode'
    //                     GROUP BY 1
    //                 ),
    //                 KUMULATIF AS (
    //                     SELECT
    //                         a.*,
    //                         COALESCE(
    //                         SUM(n_quantity_beli) OVER (
    //                             PARTITION BY id_product
    //                             ORDER BY d_entry
    //                             ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
    //                         ), 0
    //                         ) AS kumulatif_beli
    //                     FROM PEMBELIAN a
    //                 ),
    //                 FIFO AS (
    //                         SELECT
    //                         b.id_product,
    //                         b.v_price_manual,
    //                         b.v_total_diskon,
    //                         b.d_entry,
    //                         b.n_quantity_beli,
    //                         /* how many units from this batch are considered sold (FIFO) */
    //                         GREATEST(
    //                             0,
    //                             LEAST(
    //                             b.n_quantity_beli,
    //                             COALESCE(st.n_quantity_jual, 0) - b.kumulatif_beli
    //                             )
    //                         )::numeric AS n_quantity_jual,
    //                         (b.n_quantity_beli- GREATEST(
    //                             0,
    //                             LEAST(
    //                             b.n_quantity_beli,
    //                             COALESCE(st.n_quantity_jual, 0) - b.kumulatif_beli
    //                             )
    //                         ))::numeric AS n_quantity_sisa
    //                         FROM KUMULATIF b
    //                         LEFT JOIN PENJUALAN st ON st.id_product = b.id_product
    //                         ORDER BY b.id_product, b.d_entry
    //                 )
    //                 INSERT INTO produksi.tm_mutasi_saldoawal_hpp (
    //                     id_company, i_periode, id_product_base, d_faktur_pembelian_barang_jadi, v_price, n_saldo_awal
    //                 )
    //                 SELECT
    //                     $this->id_company, '$i_periode_next', a.id_product, a.d_entry, a.v_price_manual, a.n_quantity_sisa
    //                 FROM FIFO a
    //                 INNER JOIN PRODUCT b ON b.id = a.id_product
    //                 WHERE a.n_quantity_sisa > 0
    //                 ORDER BY b.i_product_base ASC, b.e_color_name ASC, a.d_entry
    //                 ON CONFLICT (id_company, i_periode, id_product_base, v_price, d_faktur_pembelian_barang_jadi) DO NOTHING
    //         SQL;
    //         return $this->db->query($sql);
    // }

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

    public function queryMutasiHPP($id_company, $dfrom, $dto, $search = '')
    {
        $sql = "
            with product as (
                SELECT a.id, a.i_product_base, a.e_product_basename, b.e_color_name, c.e_size_name
                FROM tr_product_base a
                INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                LEFT JOIN tr_size c ON c.id = a.id_size
                WHERE a.id_company = $id_company AND a.f_status = 't'
            ), pembelian as (
                /** pembelian barang jadi Distributor */
                SELECT
                    TRUE AS f_beli, b.id_product,
                    0 AS n_saldoawal,
                    0 AS v_saldoawal,
                    b.n_quantity::numeric AS n_qty_beli_masuk,
                    ROUND(b.v_price_manual, 2)::numeric AS v_price_manual,
                    round(b.v_total_diskon, 2)::NUMERIC AS v_total_diskon,
                    0 as n_qty_retur_masuk,
                    0 as v_retur_masuk,
                    0 as n_qty_retur_masuk_cab,
                    0 as v_retur_masuk_cab,
                    COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
                FROM tm_faktur_pembelian_barang_jadi a
                INNER JOIN tm_faktur_pembelian_barang_jadi_item b ON b.id_document = a.id
                INNER JOIN tm_btb_distributor c ON c.id = b.id_btb_distributor
                INNER JOIN tr_bagian d ON d.i_bagian = c.i_bagian AND d.id_company = c.id_company
                WHERE a.id_company = $id_company
                AND a.i_status IN ('6','11')
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                /** pembelian barang jadi Distributor */
                UNION ALL
                /* PENERIMAAN DARI SUPPLIER BTB */
                SELECT
                    TRUE AS f_beli,
                    b.id_product_base,
                    0 AS n_saldoawal,
                    0 AS v_saldoawal,
                    b.n_quantity as n_qty_beli_masuk,
                    b.v_price_manual as v_price_manual,
                    b.v_total_diskon,
                    0 as n_qty_retur_masuk,
                    0 as v_retur_masuk,
                    0 as n_qty_retur_masuk_cab,
                    0 as v_retur_masuk_cab,
                    COALESCE(a.d_btb::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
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
                SELECT
                    false AS f_beli,
                    x.id_product_base AS id_product,
                    x.n_saldoawal,
                    x.v_saldoawal,
                    x.n_qty_beli_masuk,
                    COALESCE(x.v_price_manual, 0) v_price_manual,
                    COALESCE(x.v_total_diskon, 0) v_total_diskon,
                    x.n_qty_retur_masuk,
                    x.v_retur_masuk,
                    x.n_qty_retur_masuk_cab,
                    x.v_retur_masuk_cab,
                    x.d_entry
                FROM (
                    /** saldo awal */
                    SELECT
                        id_product_base,
                        n_saldo_awal AS n_saldoawal,
                        v_price AS v_saldoawal,
                        0 AS n_qty_beli_masuk,
                        0 AS v_price_manual,
                        v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        d_entry
                    FROM tm_mutasi_saldoawal_hpp
                    WHERE id_company = $id_company AND e_mutasi_periode = to_char('$dfrom'::date, 'YYYYMM')
                    /** saldo awal */
                    UNION ALL
                    /* PENERIMAAN DARI PACKING BAGUS */
                    SELECT
                        b.id_product_base,
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        b.n_quantity as n_qty_beli_masuk,
                        COALESCE(0) AS v_price_manual,
                        COALESCE(0) AS v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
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
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        ((c.n_quantity_bundling / d.n_quantity_product) * b.n_quantity)::int AS n_qty_beli_masuk,
                        COALESCE(cc.v_price_manual, 0) v_price_manual,
                        coalesce(cc.v_diskon, 0) v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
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
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        b.n_quantity as n_qty_beli_masuk,
                        coalesce(0) AS v_price_manual,
                        coalesce(0) AS v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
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
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        ((c.n_quantity_bundling / d.n_quantity_product) * b.n_quantity)::int AS n_qty_beli_masuk,
                        coalesce(0) AS v_price_manual,
                        coalesce(0) AS v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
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
                    /* PENERIMAAN DARI PACKING HASIL PERBAIKAN */
                    UNION all
                    /* PENERIMAAN DARI WIP GRADE B */
                    SELECT
                        b.id_product_base,
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        b.n_quantity as n_qty_beli_masuk,
                        coalesce(0) AS v_price_manual,
                        coalesce(0) AS v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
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
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        0 as n_qty_beli_masuk,
                        0 as v_price_manual,
                        b.v_diskon_total,
                        b.n_quantity as n_qty_retur_masuk,
                        b.v_price as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
                    FROM produksi.tm_bbm_retur a
                    INNER JOIN produksi.tm_bbm_retur_item b ON a.id = b.id_document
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
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        b.n_quantity_receive as n_qty_beli_masuk,
                        coalesce(bc.v_price, 0) as v_price_manual,
                        coalesce(0) as v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        0 as n_qty_retur_masuk_cab,
                        0 as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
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
                        0 AS n_saldoawal,
                        0 AS v_saldoawal,
                        0 AS n_qty_beli_masuk,
                        0 AS v_price_manual,
                        coalesce(0) AS v_total_diskon,
                        0 as n_qty_retur_masuk,
                        0 as v_retur_masuk,
                        n_receive as n_qty_retur_masuk_cab,
                        COALESCE(b.v_price, 0) as v_retur_masuk_cab,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry
                    FROM produksi.tm_pb a
                    INNER JOIN produksi.tm_pb_item b on a.id = b.id_document
                    INNER JOIN produksi.tr_bagian c on (c.id = a.id_bagian_receive)
                    WHERE a.d_receive BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status_receive = '6'
                    AND a.id_company = $id_company
                    /* PENERIMAAN RETUR DARI CABANG */
                ) x
            ), penjualan as (
                SELECT
                    id_product,
                    SUM(n_qty_jual_keluar)::numeric AS n_qty_jual_keluar,
                    sum(v_jual_keluar)::numeric as v_jual_keluar,
                    SUM(n_qty_retur_keluar)::numeric AS n_qty_retur_keluar,
                    sum(v_retur_keluar)::numeric as v_retur_keluar,
                    SUM(n_qty_retur_keluar_cab)::numeric AS n_qty_retur_keluar_cab,
                    sum(v_retur_keluar_cab)::numeric as v_retur_keluar_cab,
                    SUM(n_qty_bbkh_keluar)::numeric AS n_qty_bbkh_keluar,
                    sum(v_bbkh_keluar)::numeric as v_bbkh_keluar
                FROM (
                    /******* START KELUAR **********/
                    /* KIRIM KE CUSTOMER BAGUS */
                    SELECT
                        b.id_product,
                        COALESCE(a.d_document::text||' '||to_char(a.d_entry, 'HH24:MI:SS.MS'), a.d_entry::text)::timestamp AS d_entry,
                        b.n_quantity as n_qty_jual_keluar,
                        0 as v_jual_keluar,
                        0 as n_qty_retur_keluar,
                        0 as v_retur_keluar,
                        0 as n_qty_retur_keluar_cab,
                        0 as v_retur_keluar_cab,
                        0 as n_qty_bbkh_keluar,
                        0 as v_bbkh_keluar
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
                        b.n_quantity as n_qty_jual_keluar,
                        0 as v_jual_keluar,
                        0 as n_qty_retur_keluar,
                        0 as v_retur_keluar,
                        0 as n_qty_retur_keluar_cab,
                        0 as v_retur_keluar_cab,
                        0 as n_qty_bbkh_keluar,
                        0 as v_bbkh_keluar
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
                        0 as n_qty_jual_keluar,
                        0 as v_jual_keluar,
                        b.n_quantity as n_qty_retur_keluar,
                        0 as v_retur_keluar,
                        0 as n_qty_retur_keluar_cab,
                        0 as v_retur_keluar_cab,
                        0 as n_qty_bbkh_keluar,
                        0 as v_bbkh_keluar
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
                    b.n_acc as n_qty_jual_keluar,
                    0 as v_jual_keluar,
                    0 as n_qty_retur_keluar,
                    0 as v_retur_keluar,
                    0 as n_qty_retur_keluar_cab,
                    0 as v_retur_keluar_cab,
                    0 as n_qty_bbkh_keluar,
                    0 as v_bbkh_keluar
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
                        0 as n_qty_jual_keluar,
                        0 as v_jual_keluar,
                        0 as n_qty_retur_keluar,
                        0 as v_retur_keluar,
                        b.n_quantity as n_qty_retur_keluar_cab,
                        0 as v_retur_keluar_cab,
                        0 as n_qty_bbkh_keluar,
                        0 as v_bbkh_keluar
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
                ) x
                group by 1
            ), KUMULATIF AS (
                SELECT
                    a.*,
                    COALESCE(
                        SUM(n_qty_beli_masuk) OVER (
                            PARTITION BY id_product
                            ORDER BY CASE WHEN f_beli = FALSE THEN 0 ELSE 1 END, d_entry
                            ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                        ), 0
                    ) AS kumulatif_beli
                FROM PEMBELIAN a
            ), FIFO AS (
                SELECT
                    b.f_beli,
                    b.id_product,
                    b.n_saldoawal,
                    b.v_saldoawal,
                    /* MASUK */
                    b.n_qty_beli_masuk,
                    b.v_price_manual,
                    b.n_qty_retur_masuk,
                    b.v_retur_masuk,
                    b.n_qty_retur_masuk_cab,
                    b.v_retur_masuk_cab,
                    b.v_total_diskon,
                    /* KELUAR (join dari penjualan) */
                    COALESCE(st.n_qty_jual_keluar, 0) AS n_qty_jual_keluar,
                    COALESCE(st.v_jual_keluar, 0) AS v_jual_keluar,
                    COALESCE(st.n_qty_retur_keluar, 0) AS n_qty_retur_keluar,
                    COALESCE(st.v_retur_keluar, 0) AS v_retur_keluar,
                    COALESCE(st.n_qty_retur_keluar_cab, 0) AS n_qty_retur_keluar_cab,
                    COALESCE(st.v_retur_keluar_cab, 0) AS v_retur_keluar_cab,
                    COALESCE(st.n_qty_bbkh_keluar, 0) AS n_qty_bbkh_keluar,
                    COALESCE(st.v_bbkh_keluar, 0) AS v_bbkh_keluar,
                    /* FIFO QTY TERPAKAI */
                    GREATEST(
                        0,
                        LEAST(
                            b.n_qty_beli_masuk,
                            COALESCE(st.n_qty_jual_keluar, 0) - b.kumulatif_beli
                        )
                    )::numeric AS n_qty_fifo_keluar,
                    /* SISA FIFO */
                    (b.n_qty_beli_masuk - GREATEST(
                        0,
                        LEAST(
                            b.n_qty_beli_masuk,
                            COALESCE(st.n_qty_jual_keluar, 0) - b.kumulatif_beli
                        )
                    ))::numeric AS n_quantity_sisa,
                    /* SALDO AWAL (hanya batch saldo awal f_beli = false) */
                    CASE WHEN b.f_beli = FALSE THEN b.n_qty_beli_masuk ELSE 0 END AS n_qty_saldo_awal,
                    CASE WHEN b.f_beli = FALSE THEN b.v_price_manual ELSE 0 END AS v_saldo_awal,
                    /* SALDO AKHIR */
                    CASE
                        WHEN b.f_beli = TRUE THEN
                            (b.n_qty_beli_masuk - GREATEST(
                                0,
                                LEAST(
                                    b.n_qty_beli_masuk,
                                    COALESCE(st.n_qty_jual_keluar, 0) - b.kumulatif_beli
                                )
                            ))
                        ELSE 0
                    END AS n_qty_saldo_akhir,
                    CASE
                        WHEN b.f_beli = TRUE THEN
                            (b.v_price_manual * (b.n_qty_beli_masuk - GREATEST(
                                0,
                                LEAST(
                                    b.n_qty_beli_masuk,
                                    COALESCE(st.n_qty_jual_keluar, 0) - b.kumulatif_beli
                                )
                            )))
                        ELSE 0
                    END AS v_saldo_akhir,
                    b.d_entry,
                    b.kumulatif_beli
                FROM KUMULATIF b
                LEFT JOIN PENJUALAN st ON st.id_product = b.id_product
                ORDER BY
                    b.id_product,
                    CASE WHEN b.f_beli = FALSE THEN 0 ELSE 1 END,
                    b.d_entry
            ) SELECT
                b.i_product_base, concat(b.e_product_basename, ' - ', b.e_color_name) as e_product_basename, b.e_color_name, b.e_size_name,
                a.id_product, a.v_price_manual, a.v_total_diskon, a.d_entry,
                -- saldo awal
                sum(a.n_saldoawal) as n_saldoawal,
                sum(a.v_saldoawal) as v_saldoawal,
                -- pembelian
                SUM(a.n_qty_beli_masuk) as n_qty_beli_masuk,
                SUM(a.v_price_manual * a.n_qty_beli_masuk) as v_beli_masuk,
                SUM(a.n_qty_retur_masuk) as n_qty_retur_masuk,
                SUM(a.v_price_manual * n_qty_retur_masuk) as v_retur_masuk,
                SUM(a.n_qty_retur_masuk_cab) as n_qty_retur_masuk_cab,
                SUM(a.v_price_manual * a.n_qty_retur_masuk_cab) as v_retur_masuk_cab,
                -- penjualan
                SUM(a.n_qty_jual_keluar) as n_qty_jual_keluar,
                SUM(a.v_jual_keluar) as v_jual_keluar,
                SUM(a.n_qty_retur_keluar) as n_qty_retur_keluar,
                SUM(a.v_retur_keluar) as v_retur_keluar,
                SUM(a.n_qty_retur_keluar_cab) as n_qty_retur_keluar_cab,
                SUM(a.v_retur_keluar_cab) as v_retur_keluar_cab,
                SUM(a.n_qty_bbkh_keluar) as n_qty_bbkh_keluar,
                SUM(a.v_bbkh_keluar) as v_bbkh_keluar,
                -- saldo akhir
                SUM(a.n_quantity_sisa) as n_quantity_sisa,
                SUM(a.v_saldo_akhir) as v_saldo_akhir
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
        ";

        return $sql;
    }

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
                    AND (i_area ILIKE '%$q%' OR e_area ILIKE '%$q%')
                    ORDER BY 2, 3
        SQL;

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
}
/* End of file Mmaster.php */
