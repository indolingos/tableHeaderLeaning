<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function datatable($folder, $i_menu, $periode)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $periode = date('Ym', strtotime($periode));
        $dfrom = date('Y-m-01', strtotime($periode));
        $dto = date('Y-m-t', strtotime($periode));

        $sql = $this->get_scheme_type();
        $deklarasi = '';
        $colom = '';
        if ($sql->num_rows() > 0) {
            $no = 1;
            foreach ($sql->result() as $key) {
                $columname = strtolower(str_replace(' ','_','s'.$key->i_scheme_label));
                $deklarasi .= $columname." JSONB, ";
                $colom .= "$columname AS $columname, ";
                $no++;
            }
        }
        $deklarasi = substr($deklarasi, 0, -2);
        $colom = substr($colom, 0, -2);

        $query = <<<SQL
            SELECT salesman[1] AS i_salesman, salesman[2] AS e_salesman_name, 
            $colom
            FROM crosstab(
                $$
                    select
                        array[id::varchar,
                        e_salesman_name] salesman,
                        i_scheme_label,
                        jsonb_agg(variable1) || jsonb_agg(v_incentive) || jsonb_agg(variable2) || jsonb_agg(n_pengurang) || jsonb_agg(f_gugur) as v_incentive
                    from
                        ( with data_sales as (
                        select
                            id_salesman,
                            1 as id_type,
                            round(sum(v_nota_netto) / nullif (sum(v_target), 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            tm_target_penjualan_item a
                        inner join tm_target_penjualan b on b.id = a.id_target
                        where
                            b.e_periode = '$periode' and id_company = $this->id_company
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            2 as id_type,
                            round(sum(v_realisasi) / nullif(sum(v_target), 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            f_perhitungan_target_collection($this->id_company, '$periode')
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            3 as id_type,
                            round(v_sisa / nullif(v_target, 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            (
                            select
                                id_salesman,
                                sum(v_target) as v_target,
                                coalesce(sum(v_sisa) filter (where (umur > 90)), 0) as v_sisa
                            from
                                (
                                select
                                    *,
                                    ((to_date('$periode', 'yyyymm') + interval '1 month') - interval '1 day')::date - d_jatuh_tempo_top as umur
                                from
                                    f_perhitungan_target_collection($this->id_company, '$periode')
                                order by
                                    umur desc ) a
                            group by
                                1 ) b
                    union all
                        select
                            id_salesman,
                            4 as id_type,
                            round(sum(oa) / nullif(sum(ob), 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            f_oa_ob ($this->id_company, '$periode', '$dfrom', '$dto')
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            5 as id_type,
                            round(sum(n_jumlah_order)/ nullif(sum(n_jumlah_hari), 0)* 100) as p,
                            round(sum(n_jumlah_kunjungan)/ nullif(sum(n_jumlah_hari), 0)* 100) as c,
                            true as f_java
                        from
                            tm_kunjungan a
                        inner join tr_area b on
                            b.id = a.id_area
                        where
                            a.e_periode = '$periode'
                            and a.id_company = $this->id_company
                            and b.f_java = 't'
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            6 as id_type,
                            round(sum(n_jumlah_order)/ nullif(sum(n_jumlah_hari), 0)* 100) as p,
                            round(sum(n_jumlah_kunjungan)/ nullif(sum(n_jumlah_hari), 0)* 100) as c,
                            false as f_java
                        from
                            tm_kunjungan a
                        inner join tr_area b on
                            b.id = a.id_area
                        where
                            a.e_periode = '$periode'
                            and a.id_company = $this->id_company
                            and b.f_java = 'f'
                        group by
                            1 ),
                        hitung_insentif as (
                        select
                            c.*,
                            b.id,
                            b.e_scheme_type_name,
                            coalesce(d.v_incentive, 0) v_incentive,
                            d.n_min1,
                            d.n_max1,
                            d.n_min2,
                            d.n_max2,
                            d.n_pengurang,
                            coalesce(d.f_gugur, false) f_gugur
                        from
                            tr_scheme_incentive a
                        inner join tr_scheme_type b on
                            (b.id = a.id_scheme_type)
                        inner join data_sales c on
                            (c.id_type = b.id)
                        left join tr_scheme_incentive_item d on
                            (d.id_scheme_incentive = a.id
                                and c.p between d.n_min1 and d.n_max1
                                and c.c between d.n_min2 and d.n_max2 )
                        WHERE a.f_status = 't'
                        order by
                            1,
                            5 )
                        select
                            a.id,
                            a.i_sales || ' - ' || a.e_sales as e_salesman_name,
                            b.i_scheme_label,
                            coalesce(c.f_gugur, case when b.id = 4 then false else true end) f_gugur,
                            sum(coalesce(c.p, 0)) as variable1,
                            sum(coalesce(c.c, 0)) as variable2,
                            sum(coalesce(c.n_pengurang, case when b.id = 4 then 10 else 0 end)) n_pengurang,
                            coalesce(sum(v_incentive), 0) as v_incentive
                        from
                            tr_salesman a
                        cross join tr_scheme_type b
                        left join hitung_insentif c on
                            c.id_salesman = a.id
                            and c.id = b.id
                        where
                            a.id_company = $this->id_company
                            and a.f_status = 't'
                            and b.f_java = coalesce(c.f_java, false)
                            and f_as = 'f'
                        group by
                            1,
                            2,
                            3,
                            4 ) a
                    group by
                        1,
                        2
                    order by
                        1,
                        2
                $$,$$
                    SELECT distinct i_scheme_label from tr_scheme_type order by 1
                $$
            ) AS final_result (
                salesman _varchar, s1 jsonb, s2 jsonb, s3 jsonb, s4 jsonb, s5 jsonb)
        SQL;

        $datatables->query($query, false);
        
        // $datatables->hide('id');
        return $datatables->generate();
    }

    function data_backup($folder, $i_menu, $periode)
    {
        $dateObject = DateTime::createFromFormat('Ym', $periode);

        // Check if the object was created successfully
        if ($dateObject !== false) {
            // Format the date object to the desired 'Y-m-d' format
            $date = $dateObject->format('Y-m-d');
        } else {
            $date = date('Y-m-d');
        }

        $dfrom = date('Y-m-01', strtotime($date));
        $dto = date('Y-m-t', strtotime($date));

        $sql = $this->get_scheme_type();
        $deklarasi = '';
        $colom = '';
        if ($sql->num_rows() > 0) {
            $no = 1;
            foreach ($sql->result() as $key) {
                $columname = strtolower(str_replace(' ','_','s'.$key->i_scheme_label));
                $deklarasi .= $columname." JSONB, ";
                $colom .= "$columname AS $columname, ";
                $no++;
            }
        }
        $deklarasi = substr($deklarasi, 0, -2);
        $colom = substr($colom, 0, -2);

        $query = <<<SQL
            SELECT salesman[1] AS i_salesman, salesman[2] AS e_salesman_name, 
            $colom
            FROM crosstab(
                $$
                    select
                        array[id::varchar,
                        e_salesman_name] salesman,
                        i_scheme_label,
                        jsonb_agg(variable1) || jsonb_agg(v_incentive) || jsonb_agg(variable2) || jsonb_agg(n_pengurang) || jsonb_agg(f_gugur) as v_incentive
                    from
                        ( with data_sales as (
                        select
                            id_salesman,
                            1 as id_type,
                            round(sum(v_nota_netto) / nullif (sum(v_target), 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            tm_target_penjualan_item a
                        inner join tm_target_penjualan b on b.id = a.id_target
                        where
                            b.e_periode = '$periode' and id_company = $this->id_company
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            2 as id_type,
                            round(sum(v_realisasi) / nullif(sum(v_target), 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            f_perhitungan_target_collection($this->id_company, '$periode')
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            3 as id_type,
                            round(v_sisa / nullif(v_target, 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            (
                            select
                                id_salesman,
                                sum(v_target) as v_target,
                                coalesce(sum(v_sisa) filter (where (umur > 90)), 0) as v_sisa
                            from
                                (
                                select
                                    *,
                                    ((to_date('$periode', 'yyyymm') + interval '1 month') - interval '1 day')::date - d_jatuh_tempo_top as umur
                                from
                                    f_perhitungan_target_collection($this->id_company, '$periode')
                                order by
                                    umur desc ) a
                            group by
                                1 ) b
                    union all
                        select
                            id_salesman,
                            4 as id_type,
                            round(sum(oa) / nullif(sum(ob), 0)* 100) as p,
                            0 as c,
                            false as f_java
                        from
                            f_oa_ob ($this->id_company, '$periode', '$dfrom', '$dto')
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            5 as id_type,
                            round(sum(n_jumlah_order)/ nullif(sum(n_jumlah_hari), 0)* 100) as p /* effective call */,
                            round(sum(n_jumlah_kunjungan)/ nullif(sum(n_jumlah_hari), 0)* 100) as c /* rata-rata call */,
                            true as f_java
                        from
                            tm_kunjungan a
                        inner join tr_area b on
                            b.id = a.id_area
                        where
                            a.e_periode = '$periode'
                            and a.id_company = $this->id_company
                            and b.f_java = 't'
                        group by
                            1
                    union all
                        select
                            id_salesman,
                            6 as id_type,
                            round(sum(n_jumlah_order)/ nullif(sum(n_jumlah_hari), 0)* 100) as p /* effective call */,
                            round(sum(n_jumlah_kunjungan)/ nullif(sum(n_jumlah_hari), 0)* 100) as c /* rata-rata call */,
                            false as f_java
                        from
                            tm_kunjungan a
                        inner join tr_area b on
                            b.id = a.id_area
                        where
                            a.e_periode = '$periode'
                            and a.id_company = $this->id_company
                            and b.f_java = 'f'
                        group by
                            1 ),
                        hitung_insentif as (
                        select
                            c.*,
                            b.id,
                            b.e_scheme_type_name,
                            coalesce(d.v_incentive, 0) v_incentive,
                            d.n_min1,
                            d.n_max1,
                            d.n_min2,
                            d.n_max2,
                            d.n_pengurang,
                            coalesce(d.f_gugur, false) f_gugur
                        from
                            tr_scheme_incentive a
                        inner join tr_scheme_type b on
                            (b.id = a.id_scheme_type)
                        inner join data_sales c on
                            (c.id_type = b.id)
                        left join tr_scheme_incentive_item d on
                            (d.id_scheme_incentive = a.id
                                and c.p between d.n_min1 and d.n_max1
                                and c.c between d.n_min2 and d.n_max2 )
                        WHERE a.f_status = 't'
                        order by
                            1,
                            5 )
                        select
                            a.id,
                            a.i_sales || ' - ' || a.e_sales as e_salesman_name,
                            b.i_scheme_label,
                            coalesce(c.f_gugur, case when b.id = 4 then false else true end) f_gugur,
                            sum(coalesce(c.p, 0)) as variable1,
                            sum(coalesce(c.c, 0)) as variable2,
                            sum(coalesce(c.n_pengurang, case when b.id = 4 then 10 else 0 end)) n_pengurang,
                            coalesce(sum(v_incentive), 0) as v_incentive
                        from
                            tr_salesman a
                        cross join tr_scheme_type b
                        left join hitung_insentif c on
                            c.id_salesman = a.id
                            and c.id = b.id
                        where
                            a.id_company = $this->id_company
                            and a.f_status = 't'
                            and b.f_java = coalesce(c.f_java, false)
                            and f_as = 'f'
                        group by
                            1,
                            2,
                            3,
                            4 ) a
                    group by
                        1,
                        2
                    order by
                        1,
                        2
                $$,$$
                    SELECT distinct i_scheme_label from tr_scheme_type order by 1
                $$
            ) AS final_result (
                salesman _varchar, s1 jsonb, s2 jsonb, s3 jsonb, s4 jsonb, s5 jsonb)
        SQL;
        
        // $datatables->hide('id');
        return $this->db->query($query, false);
    }

    function data($folder, $i_menu, $periode)
    {
        $dateObject = DateTime::createFromFormat('Ym', $periode);

        // Check if the object was created successfully
        if ($dateObject !== false) {
            // Format the date object to the desired 'Y-m-d' format
            $date = $dateObject->format('Y-m-d');
        } else {
            $date = date('Y-m-d');
        }

        $dfrom = date('Y-m-01', strtotime($date));
        $dto = date('Y-m-t', strtotime($date));

        $query = <<<SQL
            SELECT
                a.id::varchar as i_salesman,
                a.e_salesman_name AS e_salesman_name,
                jsonb_agg(
                    jsonb_build_object(
                        'i_scheme_label', a.i_scheme_label,
                        'e_scheme_label', a.e_scheme_label,
                        'variable1', coalesce(a.variable1, 0),
                        'variable2', coalesce(a.variable2, 0),
                        'n_pengurang', coalesce(a.n_pengurang, 0),
                        'v_incentive', coalesce(a.v_incentive, 0),
                        'f_gugur', a.f_gugur
                    )
                ) AS incentive_detail
            FROM (
                WITH data_sales AS (
                    select
                        id_salesman,
                        1 as id_type,
                        round(sum(v_nota_netto) / nullif (sum(v_target), 0)* 100) as p,
                        0 as c,
                        false as f_java
                    from
                        tm_target_penjualan_item a
                    inner join tm_target_penjualan b on b.id = a.id_target
                    where
                        b.e_periode = '$periode' and id_company = $this->id_company
                    group by
                        1
                union all
                    select
                        id_salesman,
                        2 as id_type,
                        round(sum(v_realisasi) / nullif(sum(v_target), 0)* 100) as p,
                        0 as c,
                        false as f_java
                    from
                        f_perhitungan_target_collection($this->id_company, '$periode')
                    group by
                        1
                union all
                    select
                        id_salesman,
                        3 as id_type,
                        round(v_sisa / nullif(v_target, 0)* 100) as p,
                        0 as c,
                        false as f_java
                    from
                        (
                        select
                            id_salesman,
                            sum(v_target) as v_target,
                            coalesce(sum(v_sisa) filter (where (umur > 90)), 0) as v_sisa
                        from
                            (
                            select
                                *,
                                ((to_date('$periode', 'yyyymm') + interval '1 month') - interval '1 day')::date - d_jatuh_tempo_top as umur
                            from
                                f_perhitungan_target_collection($this->id_company, '$periode')
                            order by
                                umur desc ) a
                        group by
                            1 ) b
                union all
                    select
                        id_salesman,
                        4 as id_type,
                        round(sum(oa) / nullif(sum(ob), 0)* 100) as p,
                        0 as c,
                        false as f_java
                    from
                        f_oa_ob ($this->id_company, '$periode', '$dfrom', '$dto')
                    group by
                        1
                union all
                    select
                        id_salesman,
                        5 as id_type,
                        round(sum(n_jumlah_order)/ nullif(sum(n_jumlah_hari), 0)* 100) as p /* effective call */,
                        round(sum(n_jumlah_kunjungan)/ nullif(sum(n_jumlah_hari), 0)* 100) as c /* rata-rata call */,
                        true as f_java
                    from
                        tm_kunjungan a
                    inner join tr_area b on
                        b.id = a.id_area
                    where
                        a.e_periode = '$periode'
                        and a.id_company = $this->id_company
                        and b.f_java = 't'
                    group by
                        1
                union all
                    select
                        id_salesman,
                        6 as id_type,
                        round(sum(n_jumlah_order)/ nullif(sum(n_jumlah_hari), 0)* 100) as p /* effective call */,
                        round(sum(n_jumlah_kunjungan)/ nullif(sum(n_jumlah_hari), 0)* 100) as c /* rata-rata call */,
                        false as f_java
                    from
                        tm_kunjungan a
                    inner join tr_area b on
                        b.id = a.id_area
                    where
                        a.e_periode = '$periode'
                        and a.id_company = $this->id_company
                        and b.f_java = 'f'
                    group by
                        1
                ),
                hitung_insentif AS (
                    select
                        c.*,
                        b.id,
                        b.e_scheme_type_name,
                        coalesce(d.v_incentive, 0) v_incentive,
                        d.n_min1,
                        d.n_max1,
                        d.n_min2,
                        d.n_max2,
                        d.n_pengurang,
                        coalesce(d.f_gugur, true) f_gugur
                    from
                        tr_scheme_incentive a
                    inner join tr_scheme_type b on
                        (b.id = a.id_scheme_type)
                    inner join data_sales c on
                        (c.id_type = b.id)
                    left join tr_scheme_incentive_item d on
                        (d.id_scheme_incentive = a.id
                            and c.p between d.n_min1 and d.n_max1
                            and c.c between d.n_min2 and d.n_max2 )
                    WHERE a.f_status = 't'
                    order by
                        1,
                        5
                )
                SELECT
                    a.id,
                    a.i_sales || ' - ' || a.e_sales AS e_salesman_name,
                    b.i_scheme_label,
                    b.e_scheme_label,
                    COALESCE(c.f_gugur, CASE WHEN b.id = 4 THEN false ELSE true END) AS f_gugur,
                    SUM(COALESCE(c.p, 0)) AS variable1,
                    SUM(COALESCE(c.c, 0)) AS variable2,
                    SUM(
                        COALESCE(
                            c.n_pengurang,
                            CASE WHEN b.id = 4 THEN 10 ELSE 0 END
                        )
                    ) AS n_pengurang,
                    COALESCE(SUM(c.v_incentive), 0) AS v_incentive
                FROM tr_salesman a
                CROSS JOIN tr_scheme_type b
                LEFT JOIN hitung_insentif c
                    ON c.id_salesman = a.id
                AND c.id = b.id
                WHERE
                    a.id_company = $this->id_company
                    AND a.f_status = 't'
                    AND b.f_java = COALESCE(c.f_java, false)
                    AND f_as = 'f'
                GROUP BY
                    a.id,
                    a.i_sales,
                    a.e_sales,
                    b.i_scheme_label,
                    b.e_scheme_label,
                    b.id,
                    c.f_gugur
            ) a
            GROUP BY
                a.id,
                a.e_salesman_name
            ORDER BY
                a.id;
        SQL;
        
        // $datatables->hide('id');
        return $this->db->query($query, false);
    }

    public function get_scheme_type()
    {
        return $this->db->query("SELECT distinct i_scheme_label, e_scheme_label from tr_scheme_type order by 1", false);
    }

    public function get_detail_insentif($id_sales, $id_scheme, $periode)
    {
        switch (true) {
            case $id_scheme == 1:
                $sql = $this->_get_detail_penjualan($id_sales, $periode);
                break;

            case $id_scheme == 2:
                $sql = $this->_get_detail_collection($id_sales, $periode);
                break;

            case $id_scheme == 3:
                $sql = $this->_get_detail_jatuhtempo($id_sales, $periode);
                break;

            case $id_scheme == 4:
                $sql = $this->_get_detail_oa_ob($id_sales, $periode);
                break;

            case $id_scheme == 5:
                $sql = $this->_get_detail_call($id_sales, $periode);
                break;
            
            default:
                break;
        }

        $query = <<<SQL
            $sql
        SQL;

        return $this->db->query($query, false);
    }

    private function _get_detail_penjualan($id_sales, $periode)
    {
        $penjualan_query = $this->_penjualan_query($periode);
        return <<<SQL
            with penjualan_query as (
                $penjualan_query
            )
            select 
                a.id_company,
                a.i_periode,
                a.id_salesman,
                c.e_sales,
                a.id_area,
                b.e_area,
                sum(v_target) v_target,
                sum(v_spb_netto) v_spb_netto,
                round(sum(v_spb_netto) / nullif(sum(v_target),0)*100) as n_spb_netto,
                sum(v_nota_netto) v_nota_netto,
                round(sum(v_nota_netto) / nullif(sum(v_target),0)*100) as n_nota_netto,
                sum(v_real) v_real,
                round(sum(v_real) / nullif(sum(v_target),0)*100) as n_real_netto,
                sum(v_retur) v_retur,
                round(sum(v_retur) / nullif(sum(v_target),0)*100) as n_retur_netto
            from penjualan_query a
            inner join tr_area b on b.id = a.id_area
            inner join tr_salesman c on c.id = a.id_salesman
            where a.id_salesman = $id_sales
            group by 1,2,3,4,5,6;
        SQL;
    }

    private function _get_detail_collection($id_sales, $periode)
    {
        return <<<SQL
            select a.id_salesman, b.e_sales, sum(v_target) as v_target, sum(v_realisasi) as v_pembayaran, sum(v_sisa) as v_sisa_piutang, round(sum(v_realisasi)/ nullif(sum(v_target),0)*100) as n_pembayaran
            from f_perhitungan_target_collection($this->id_company, '$periode') a
            inner join tr_salesman b on b.id = a.id_salesman
            where a.id_salesman = $id_sales
            group by 1,2
        SQL;
    }

    private function _get_detail_jatuhtempo($id_sales, $periode)
    {
        return <<<SQL
            select
                a.id_customer,
                concat(b.i_customer, ' - ', b.e_customer_name) as e_customer_name,
                a.id_area,
                concat(c.i_area, ' - ', c.e_area) as e_area,
                a.id_salesman,
                concat(d.i_sales, ' - ', d.e_sales) as e_sales,
                a.id_nota,
                e.i_document,
                e.d_document,
                e.i_document_sj,
                e.d_document_sj,
                e.d_receive,
                a.d_jatuh_tempo_top,
                sum(v_target) as v_target,
                coalesce(sum(v_sisa) filter (where (umur > 90)), 0) as v_sisa,
                a.umur
                -- sum(v_sisa) as v_sisa,
            from
            (
                select
                    *,
                    ((to_date('$periode', 'yyyymm') + interval '1 month') - interval '1 day')::date - d_jatuh_tempo_top as umur
                from
                    f_perhitungan_target_collection($this->id_company, '$periode')
                where id_salesman = $id_sales
                order by
                    umur desc 
            ) a
            inner join tr_customer b on b.id = a.id_customer
            inner join tr_area c on c.id = a.id_area
            inner join tr_salesman d on d.id = a.id_salesman
            inner join (
                select distinct a.id, a.id_company, a.d_document, a.i_document, d.i_document as i_document_sj, d.d_document as d_document_sj, d.d_receive 
                from tm_nota_penjualan a
                inner join tm_nota_penjualan_item b on b.id_document = a.id
                inner join tm_sj_item c on c.id = b.id_document_reff
                inner join tm_sj d on d.id = c.id_document
                where a.id_company = $this->id_company and a.i_status in ('6')
                order by 1,2,3,4,5
            ) e on e.id = a.id_nota
            -- where (umur > 90)
            group by
                1,2,3,4,5,6,7,8,9,10,11,12,13,a.umur
            order by a.umur desc
        SQL;
    }

    private function _get_detail_oa_ob($id_sales, $periode)
    {
        $dateObject = DateTime::createFromFormat('Ym', $periode);

        // Check if the object was created successfully
        if ($dateObject !== false) {
            // Format the date object to the desired 'Y-m-d' format
            $date = $dateObject->format('Y-m-d');
        } else {
            $date = date('Y-m-d');
        }

        $dfrom = date('Y-m-01', strtotime($date));
        $dto = date('Y-m-t', strtotime($date));

        return <<<SQL
            select a.id_salesman, ab.e_sales, a.oa, a.ob
            from f_oa_ob($this->id_company, '$periode', '$dfrom', '$dto') a
            inner join tr_salesman ab on ab.id = a.id_salesman
            where a.id_salesman = $id_sales; 
        SQL;
    }

    private function _get_detail_call($id_sales, $periode)
    {
        return <<<SQL
            select
                id_salesman,
                case when f_java is true then 'Luar Jawa' else 'Pulau Jawa' end as e_java,
                b.e_area,
                round(sum(n_jumlah_order)/ nullif(sum(n_jumlah_hari), 0)* 100) as rata_call,
                round(sum(n_jumlah_kunjungan)/ nullif(sum(n_jumlah_hari), 0)* 100) as rata_ecall
            from
                tm_kunjungan a
            inner join tr_area b on
                b.id = a.id_area
            where
                a.e_periode = '$periode'
                and a.id_company = $this->id_company
                and id_salesman = $id_sales
            group by
                1,2,3
        SQL;
    }

    private function _penjualan_query($periode)
    {
        return <<<SQL
            select id_company, i_periode, id_area, id_city, id_salesman, sum(v_real) v_real, sum(v_retur) v_retur, sum(v_spb_gross) v_spb_gross, sum(v_spb_netto) v_spb_netto, sum(v_nota_gross) v_nota_gross, sum(v_nota_netto) v_nota_netto, sum(v_target) v_target from (
                /* realisasi alokasi */
                select
                    b.id_company,
                    to_char(d_alokasi, 'yyyymm') as i_periode,
                    e.id_area,
                    e.id_city,
                    c.id_salesman,
                    sum(a.v_jumlah) as v_real,
                    0 as v_retur,
                    0 as v_spb_gross,
                    0 as v_spb_netto,
                    0 as v_nota_gross,
                    0 as v_nota_netto,
                    0 as v_target
                from
                    tm_alokasi_piutang_item a
                inner join tm_alokasi_piutang b on
                    b.i_alokasi = a.i_alokasi
                inner join tm_nota_penjualan c on
                    c.id = a.id_nota
                inner join tr_customer e on
                    e.id = b.id_customer
                where
                    to_char(b.d_alokasi, 'yyyymm') = '$periode'
                    and b.f_alokasi_cancel = 'f'
                    and b.i_status = '6'
                    and b.id_company = $this->id_company
                group by
                    1,
                    2,
                    3,
                    4,
                    5,
                    d_alokasi /* end realisasi alokasi */
            union all /* retur kredit nota */
                select
                    a.id_company,
                    to_char(d_document, 'yyyymm') as i_periode,
                    b.id_area,
                    b.id_city,
                    a.id_sales as id_salesman,
                    0 as v_real,
                    sum(a.v_bersih) as v_retur,
                    0 as v_spb_gross,
                    0 as v_spb_netto,
                    0 as v_nota_gross,
                    0 as v_nota_netto,
                    0 as v_target
                from
                    tm_kn a
                inner join tr_customer b on
                    b.id = a.id_customer
                where
                    to_char(a.d_document, 'yyyymm') = '$periode'
                    and a.i_status = '6'
                    and a.id_company = $this->id_company
                    and a.f_nota_retur = 't'
                group by
                    1,
                    2,
                    3,
                    4,
                    5 /* end retur kredit nota */
            union all /* spb netto dan gross */
                select
                    a.id_company,
                    to_char(d_document, 'yyyymm') as i_periode,
                    b.id_area,
                    b.id_city,
                    id_salesman,
                    0 as v_real,
                    0 as v_retur,
                    sum(v_bruto) as v_spb_gross,
                    sum(v_netto) as v_spb_netto,
                    0 as v_nota_gross,
                    0 as v_nota_netto,
                    0 as v_target
                from
                    tm_spb a
                inner join tr_customer b on
                    b.id = a.id_customer
                where
                    to_char(a.d_document, 'yyyymm') = '$periode'
                    and a.i_status = '6'
                    and a.id_company = $this->id_company
                group by
                    1,
                    2,
                    3,
                    4,
                    5 /* end spb netto dan gross */
            union all /* nota gross dan netto */
                select
                    a.id_company,
                    to_char(a.d_document, 'yyyymm') as i_periode,
                    c.id_area,
                    c.id_city,
                    a.id_salesman,
                    0 as v_real,
                    0 as v_retur,
                    0 as v_spb_gross,
                    0 as v_spb_netto,
                    sum(a.v_kotor) as v_nota_gross,
                    sum(a.v_bersih) as v_nota_netto,
                    0 as v_target
                from
                    tm_nota_penjualan a
                inner join tr_customer c on
                    c.id = a.id_customer
                where
                    to_char(a.d_document, 'yyyymm') = '$periode'
                    and a.i_status = '6'
                    and a.id_company = $this->id_company
                group by
                    1,
                    2,
                    3,
                    4,
                    5 /* end nota gross dan netto */
            union all /* target penjualan */
                select
                    a.id_company,
                    e_periode as i_periode,
                    a.id_area,
                    b.id_city,
                    b.id_salesman,
                    0 as v_real,
                    0 as v_retur,
                    0 as v_spb_gross,
                    0 as v_spb_netto,
                    0 as v_nota_gross,
                    0 as v_nota_netto,
                    sum(b.v_target) as v_target
                from
                    tm_target_penjualan a
                inner join tm_target_penjualan_item b on
                    b.id_target = a.id
                where
                    a.e_periode = '$periode'
                    and a.f_status = 't'
                    and a.id_company = $this->id_company
                group by
                    1,
                    2,
                    3,
                    4,
                    5 /* end target penjualan */
            ) a
            group by 1,2,3,4,5
        SQL;
    }

    public function simpanpenjualan($periode)
    {
        // $periode = date('Ym', strtotime($periode));

        $penjualan_query = $this->_penjualan_query($periode);

        /* GET BAGIAN PENJUALAN */
        $ibagian = $this->db->query("SELECT i_bagian from tr_bagian where i_type = '24' and id_company = $this->id_company")->row()->i_bagian;

        $this->db->query("WITH cte AS (
                $penjualan_query
            ), insert_header as (
                INSERT INTO produksi.tm_target_penjualan (e_periode, id_area, id_company, i_bagian, v_total)
                SELECT i_periode, id_area, id_company, '$ibagian' as i_bagian, sum(v_target) as v_target
                FROM cte
                GROUP BY 1,2,3,4
                ON CONFLICT (id_company, e_periode, id_area) DO UPDATE SET v_total = excluded.v_total, d_updated = current_timestamp
                RETURNING id, id_company, e_periode as i_periode, id_area
            )
            INSERT INTO produksi.tm_target_penjualan_item (id_target, id_city, id_salesman, v_target, v_real, v_retur, v_spb_gross, v_spb_netto, v_nota_gross, v_nota_netto)
            SELECT ih.id as id_target, id_city, id_salesman, v_target, v_real, v_retur, v_spb_gross, v_spb_netto, v_nota_gross, v_nota_netto FROM cte a
            JOIN insert_header ih ON 
                ih.id_company = a.id_company 
                AND ih.i_periode  = a.i_periode 
                AND ih.id_area    = a.id_area
            where a.id_area is not null and a.id_city is not null and a.id_salesman is not null
            ON CONFlICT (id_target, id_city, id_salesman) DO UPDATE 
            SET v_real = excluded.v_real, v_retur = excluded.v_retur, v_spb_gross = excluded.v_spb_gross, v_spb_netto = excluded.v_spb_netto, v_nota_gross = excluded.v_nota_gross, v_nota_netto = excluded.v_nota_netto;
        ");
    }

    public function simpankunjungan($dfrom, $dto, $lamaorder)
    {
        /* equipment */
        $iperiode = date('Ym', strtotime($dfrom));
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);

        /* Header */
        $sql = <<<SQL
            select
                $this->id_company as id_company,
                '$iperiode' as iperiode,
                id_area,
                id_salesman,
                $lamaorder as jmlhari,
                sum(jml) as jml,
                sum(jmlreal) as jmlreal,
                current_timestamp::timestamp as current_timestamp
            from
                (
                select
                    0 as jml,
                    0 as jmlreal,
                    a.i_status,
                    a.d_document,
                    c.id as id_area,
                    d.id as id_salesman,
                    b.id_customer,
                    d.e_sales,
                    c.e_area
                from
                    tm_rrkh a
                inner join tm_rrkh_item b on
                    (a.id = b.id_rrkh)
                inner join tr_area c on
                    (c.i_area = a.id_area and a.id_company = ANY(c.id_company))
                inner join tr_salesman d on
                    (d.i_sales = a.id_salesman and d.id_company = a.id_company)
                where a.d_document between '$dfrom' and '$dto'
                    and a.i_status = '6'	
                    and a.id_company = $this->id_company
                    and b.f_bukti = 't'
            union all
                select
                    count(*) as jml,
                    0 as jmlreal,
                    a.i_status,
                    a.d_document,
                    c.id as id_area,
                    d.id as id_salesman,
                    b.id_customer,
                    d.e_sales,
                    c.e_area
                from
                    tm_rrkh a
                inner join tm_rrkh_item b on
                    (a.id = b.id_rrkh)
                inner join tr_area c on
                    (c.i_area = a.id_area and a.id_company = ANY(c.id_company))
                inner join tr_salesman d on
                    (d.i_sales = a.id_salesman and d.id_company = a.id_company)
                where
                    a.d_document between '$dfrom' and '$dto'
                    and a.i_status = '6'
                    and a.id_company = $this->id_company
                    and b.f_bukti = 't'
                group by
                    5,6,7,8,9
            union all
                select
                    0 as jml,
                    count(*) as jmlreal,
                    a.i_status,
                    a.d_document,
                    c.id as id_area,
                    d.id as id_salesman,
                    b.id_customer,
                    d.e_sales,
                    c.e_area
                from
                    tm_rrkh a
                inner join tm_rrkh_item b on
                    (a.id = b.id_rrkh)
                inner join tr_area c on
                    (c.i_area = a.id_area and a.id_company = ANY(c.id_company))
                inner join tr_salesman d on
                    (d.i_sales = a.id_salesman and d.id_company = a.id_company)
                where
                    a.d_document between '$dfrom' and '$dto'
                    and a.i_status = '6'
                    and b.f_real = 't'
                    and b.f_bukti = 't'
                    and b.id_rencana = 1
                    and a.id_company = $this->id_company
                group by
                    5,6,7,8,9   
            ) as a
            group by
                1,2,3,4,5,8
            order by
                a.id_area,
                a.id_salesman
        SQL;

        $query = $this->db->query($sql);
        if($query->num_rows() > 0) {
            $this->db->query("delete from tm_kunjungan_item where e_periode='$iperiode' and id_company = '$this->id_company'");
            $this->db->query("delete from tm_kunjungan where e_periode='$iperiode' and id_company = '$this->id_company'");
            $this->db->query("INSERT INTO tm_kunjungan (id_company, e_periode, id_area, id_salesman, n_jumlah_hari, n_jumlah_kunjungan, n_jumlah_order, d_process)
                $sql           
            ");
        }

        /* Item */
        $sql_item = <<<SQL
            select
                $this->id_company as id_company,
                f.id,
                '$iperiode' as iperiode,
                cc.id as id_area,
                e.id as id_salesman,
                b.id as id_customer,
                b.e_customer_name,
                c.id as id_spb,
                c.d_document,
                a.id_rencana,
                coalesce(a.f_real, false) as f_kunjungan_realisasi,
                c.v_netto,
                c.v_discount
            from
                tm_rrkh_item a
            inner join tm_rrkh aa on
                (aa.id = a.id_rrkh)
            inner join tr_customer b on
                (b.id = a.id_customer)
            inner join tr_area cc on
                (cc.i_area = aa.id_area and aa.id_company = ANY(cc.id_company))
            inner join tr_salesman e on
                (e.i_sales = aa.id_salesman and e.id_company = aa.id_company)
            left join tm_kunjungan f on 
                (f.id_salesman = e.id and f.id_area = cc.id and f.id_company = aa.id_company)
            left join tm_spb c on
                ( a.id_customer = c.id_customer
                    and e.id = c.id_salesman 
                    and aa.id_company = c.id_company
                    and c.d_document between '$dfrom' and '$dto'
                    and c.i_status = '6')
            where
                a.id_rencana = 1
                and a.f_real = 't'
                and a.f_bukti = 't'
                and aa.d_document between '$dfrom' and '$dto'
                and aa.i_status = '6'
                and aa.id_company = $this->id_company
        SQL;

        $query_item = $this->db->query($sql_item);

        if($query_item->num_rows() > 0) {
            $this->db->query("INSERT INTO tm_kunjungan_item (id_company, id_kunjungan, e_periode, id_area, id_salesman, id_customer, e_customer_name, id_spb, d_spb, id_rencana, f_kunjungan_realisasi, v_spb_netto, v_spb_discounttotal)
                $sql_item
            ");
        }
    }
}
/* End of file Mmaster.php */