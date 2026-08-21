<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function get_CoA()
    {
        return $this->db->query(
            "SELECT DISTINCT * FROM (
                SELECT DISTINCT id as i_coa, i_coa as i_coa_id, e_coa_name
                FROM tr_coa a
                INNER JOIN public.tr_rv_type b ON (
                    CASE WHEN b.f_kas_besar = TRUE THEN b.i_coa_group = a.i_coa ELSE b.i_coa_group = a.i_coa_ledger AND b.i_coa_group <> a.i_coa END
                )
                INNER JOIN public.tm_user_kas_rv c ON (c.i_rv_type = b.i_rv_type)
                WHERE f_status = 'true' AND b.i_company = '$this->id_company' AND c.username = '$this->username'
                UNION ALL 
                SELECT DISTINCT id as i_coa, i_coa as i_coa_id, e_coa_name
                FROM tr_coa a
                INNER JOIN public.tr_pv_type b ON (
                    CASE WHEN b.f_kas_besar = TRUE THEN b.i_coa_group = a.i_coa ELSE b.i_coa_group = a.i_coa_ledger AND b.i_coa_group <> a.i_coa END
                )
                INNER JOIN public.tm_user_kas_pv c ON (c.i_pv_type = b.i_pv_type)
                WHERE f_status = 'true' AND b.i_company = '$this->id_company' AND c.username = '$this->username'
            ) AS coa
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

    public function data($search, $offset, $limit, $date_from, $date_to, $date_to_nota, $i_coa, $i_area, $laporan, $type, $check = '6', $no_limit = true, $check_nota = null, $periode = null, $i_supplier_group = null)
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
                $like = "AND (
                    x.e_coa_name ILIKE '%$search%' OR 
                    x.e_remark ILIKE '%$search%' OR
                    x.i_coa ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "WITH saldo_plus_transaction_min_one_day as (
                    SELECT
                        row_number() over() as no_urut,
                        $i_coa as i_coa,
                        (sum(debet + saldo) OVER(
                    ORDER by
                        x,
                        d_entry,
                        tanggal,
                        kode,
                        id) - sum(credit) OVER(
                    ORDER by
                        x,
                        d_entry,
                        tanggal,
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
                            'Saldo Awal '||b.e_coa_name AS e_remark,
                            NULL AS i_coa,
                            NULL AS e_coa_name,
                            n_saldo_awal AS saldo,
                            0 AS debet,
                            0 AS credit,
                            ('$tanggal_saldo')::date AS d_entry
                        FROM
                            tm_mutasi_saldoawal_coa a
                        INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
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
                    d_entry,
                    tanggal,
                    kode,
                    id) - sum(credit) OVER(
                ORDER by
                    x,
                    d_entry,
                    tanggal,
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
                        'Saldo Awal '||b.e_coa_name AS e_remark,
                        NULL AS i_coa,
                        NULL AS e_coa_name,
                        belance AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$tanggal_saldo')::date AS d_entry
                    FROM
                        saldo_plus_transaction_min_one_day a
                    INNER JOIN tr_coa b ON (b.id = a.i_coa)
                    WHERE b.id = '$i_coa'        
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
                $like = "AND (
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
                    i_type_id,
                    debet AS debet,
                    credit AS credit,
                    case when i_coa_header <> lag(i_coa_header) OVER(
                    ORDER by
                        i_coa_header,
                        i_type_id,
                        x,
                        d_entry,
                        tanggal,
                        kode,
                        id)
                    then
                        (saldo)
                    else
                        (sum(debet + saldo) OVER( PARTITION BY i_coa_header 
                    ORDER by
                        i_coa_header,
                        i_type_id,
                        x,
                        d_entry,
                        tanggal,
                        kode,
                        id) - sum(credit) OVER( PARTITION BY i_coa_header
                    ORDER by
                        i_coa_header,
                        i_type_id,
                        x,
                        d_entry,
                        tanggal,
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
                        'Saldo Awal '||b.e_coa_name AS e_remark,
                        null AS i_coa,
                        null AS e_coa_name,
                        b.i_coa as i_coa_header,
                        b.e_coa_name as e_coa_name_header,
                        n_saldo_awal AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$date_from')::date AS d_entry,
                        i_rv_type_id as i_type_id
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
                        e.i_rv_type_id as i_type_id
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
                        e.i_rv_type_id as i_type_id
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
                        'Saldo Akhir '||b.e_coa_name AS e_remark,
                        NULL AS i_coa,
                        null AS e_coa_name,
                        b.i_coa as i_coa_header,
                        b.e_coa_name as e_coa_name_header,
                        0 AS saldo,
                        0 AS debet,
                        0 AS credit,
                        ('$date_to')::date AS d_entry,
                        i_rv_type_id as i_type_id
                    FROM
                        tm_mutasi_saldoawal_coa a
                    INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                    inner join public.tr_rv_type e on e.i_coa_group = b.i_coa_ledger and e.i_company = '$this->id_company'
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

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
                $where_supplier_group = "AND h.i_supplier_group = '$i_supplier_group'";
            }

            if (strlen($search) > 0) {
                $like = "AND (
                    g.e_area ILIKE '%$search%' OR 
                    coalesce(a.i_document_new, a.i_document) ILIKE '%$search%'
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
                    c.v_jumlah as jumlahalokasi,
                    c.v_lebih as v_lebih,
                    a.v_bersih as jumlah_nota,
                    a.v_sisa as sisa_nota,
                    b.e_remark,
                    case
                        when f.i_rv_refference_type_id = 'TF' then d1.i_dt_id
                        when f.i_rv_refference_type_id = 'TN' then d2.i_dt_id
                        else d2.i_dt_id
                    end as i_dt_id
                from
                    tm_nota_penjualan a
                inner join tm_nota_penjualan_item ab on
                    (ab.id_document = a.id)
                inner join tm_sj_item ac on
                    (ac.id = ab.id_document_reff)
                inner join tm_sj ad on
                    (ad.id = ac.id_document)
                inner join tm_alokasi_piutang_item b on
                    (b.id_nota = a.id)
                inner join tm_alokasi_piutang c on
                    (c.i_alokasi = b.i_alokasi)
                inner join tm_rv_item d on
                    (d.i_rv_item = c.i_rv_item)
                inner join tm_rv e on
                    (e.i_rv = c.i_rv)
                inner join public.tr_rv_refference_type f on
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
                    $where $where_supplier_group
                    $like
                order by
                    c.d_alokasi asc
                $paginate");
        } else if ($laporan == 'exp_opname_nota') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND j.id_area = '$i_area'";
            }

            $where_nota = '';
            if ($check_nota != null and $check_nota == 'nota') {
                $where_nota = "AND d_nota::DATE <= '$date_to_nota'::DATE";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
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
                        a.v_bersih AS netto,
                        a.v_sisa AS sisa,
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
                                FROM tm_alokasi_piutang_item a
                                INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                                WHERE b.d_alokasi::date > '$date_to_nota'    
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
        } else if ($laporan == 'exp_opname_meterai') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND j.id_area = '$i_area'";
            }

            $where_nota = '';
            if ($check_nota != null and $check_nota == 'nota') {
                $where_nota = "AND d_nota::DATE <= '$date_to_nota'::DATE";
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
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

            if ($dto == $dtod) {
                $this->db->query(
                    "INSERT INTO produksi.tm_saldo_ikhp
                    (id_company, d_ikhp, i_area, v_saldo_tunai, v_saldo_giro, d_entry)
                    SELECT $this->id_company, '$dtotod', $i_area, saldo_akhir_tunai, saldo_akhir_giro, now() from	(
                        select
                        ROW_NUMBER () OVER (ORDER BY tanggal),
                        *
                        from produksi.f_perhitungan_ikhp ($this->id_company,$i_area,'$dfrom','$dto','$check')order by 1 desc limit 1 ) t	  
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
            if (@$i_supplier_group != null && $i_supplier_group != '') {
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

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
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

            return $this->db->query($sql, FALSE);
        } else if ($laporan == 'targetcollectionsalesman') {

            $id_company = $this->id_company;

            $_periode = date('Ym');
            if ($periode != '') {
                $_periode = str_replace("-", "", $periode);
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
                $where_supplier_group = " AND c.i_supplier_group = '$i_supplier_group'";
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

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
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

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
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
                WHERE a.id_company = '$id_company' AND a.i_status::int IN ($check) AND a.d_document BETWEEN '$date_from' AND '$date_to'
                $where_supplier_group $where_and $like
                GROUP BY 1,2,3,8,9,10,11,12
                ORDER BY 1,3,2 
            $paginate
        SQL;

            return $this->db->query($sql, FALSE);
<<<<<<< HEAD
        } else if ($laporan == 'setor_tunai') {

            $id_company = $this->id_company;

            $where_and = '';
            if ($i_area > 0) {
                $where_and = " AND a.id_area = $i_area";
=======
        } else if ($laporan == 'keterlambatan_percustomer') {
            $where = '';
            if ($i_area != 0) {
                $where = "AND j.id_area = '$i_area'";
            }

            $where_nota = '';
            if ($check_nota != null and $check_nota == 'nota') {
                $where_nota = "AND d_nota::DATE <= '$date_to_nota'::DATE";
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
            }

            $where_supplier_group = '';
            if (@$i_supplier_group != null && $i_supplier_group != '') {
<<<<<<< HEAD
                $where_supplier_group = " AND g.i_supplier_group = '$i_supplier_group'";
=======
                $where_supplier_group = "AND g.i_supplier_group = '$i_supplier_group'";
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
            }

            if (strlen($search) > 0) {
                $like = " AND (
<<<<<<< HEAD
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
                    WHERE d.i_status ::int IN ($check) AND b.i_status ::int IN ($check) AND e.f_tunai = TRUE AND b.i_company = $id_company AND d.id_company = $id_company 
                ) h ON (h.id_nota = e.id AND a.i_st = h.i_rv_refference)
                WHERE a.id_company = $id_company AND a.i_status ::int IN ($check) AND c.i_status ::int IN ($check) AND e.i_status ::int IN ($check) AND a.d_st BETWEEN '$date_from' AND '$date_to'
                $where_supplier_group $where_and $like
                ORDER BY 1,3,4,5,6
                $paginate
            SQL;

            return $this->db->query($sql, FALSE);
=======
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
                        AND a.id_company = '$this->id_company' $where $where_supplier_group
                ) AS x
                WHERE COALESCE (v_future_bayar,0) + sisa > 0
                $where_nota
                $like
                group by 1,2,3,4,e_type_industry_name
                ORDER BY codee ASC
                $paginate;"
            );
>>>>>>> 5541a14a29e6e60215d0ce76edc3195cf2fa2255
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

    public function get_area_by_id($id)
    {
        $sql = "SELECT * FROM tr_area WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_area_by_coa($id)
    {
        $sql = "SELECT trim(replace(e_coa_name,'Kas Kecil','')) AS e_area FROM tr_coa WHERE id=$id";
        return $this->db->query($sql);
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
        if($id_customer != null) {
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
}
/* End of file Mmaster.php */