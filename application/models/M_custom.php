<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class M_custom extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->i_level           = $this->session->userdata('i_level');
        $this->i_departement     = $this->session->userdata('i_departement');
        $this->i_apps            = $this->session->userdata('i_apps');
        $this->id_company        = $this->session->userdata('id_company');
    }

    public function check_akses_status($i_user, $i_company)
    {
        return $this->db->query("
            SELECT EXISTS (
                select 1 as n from public.tr_akses_rutin where f_status = true and isodow = EXTRACT(ISODOW FROM current_date) and current_time between d_on and d_off 
                union all
                select 1 as n from public.tr_akses_memo where $i_company = any(i_company) and f_status = true and now() between d_on and d_off
                /*union all
                select 1 as n from tm_user where i_user = $i_user and f_open_akses = true*/
            ) AS f_akses_status;
        ", FALSE)->row()->f_akses_status;
    }

    function cek_role($i_menu, $id)
    {
        $i_level = $this->session->userdata('i_level');
        $i_departement = $this->session->userdata('i_departement');
        $i_apps = $this->session->userdata('i_apps');

        $query = $this->db->query("select a.i_menu, a.e_menu, a.i_parent, a.n_urut, c.e_name, a.e_folder, a.doc_qe, a.e_database, a.column_detail->>'id' as id_primary, column_detail->>'i_approve_urutan' as i_approve_urutan, column_detail->>'f_runber_isperiode' as f_runber_isperiode, column_detail->>'f_runber_bagianarea' as f_runber_bagianarea from tm_menu a
        left join tm_user_role b on(a.i_menu = b.i_menu)
        left join tm_user_power c on(b.id_user_power = c.id)        

        where c.id = '$id'
        and b.i_level = '$i_level'
        and b.i_departement = '$i_departement'
        and a.i_menu = '$i_menu'
        and b.i_apps = '$i_apps'
        and a.f_status = 't'
                
        order by a.n_urut");
        $query = $query->result_array();
        return $query;
    }

    function check_role_folder($e_folder, $id)
    {
        $i_level = $this->session->userdata('i_level');
        $i_departement = $this->session->userdata('i_departement');
        $i_apps = $this->session->userdata('i_apps');

        $query = $this->db->query("select a.i_menu, a.e_menu, a.i_parent, a.n_urut, c.e_name, a.e_folder, a.doc_qe, a.e_database, a.column_detail->>'id' as id_primary, column_detail->>'i_approve_urutan' as i_approve_urutan from tm_menu a
        left join tm_user_role b on(a.i_menu = b.i_menu)
        left join tm_user_power c on(b.id_user_power = c.id)        

        where c.id = '$id'
        and b.i_level = '$i_level'
        and b.i_departement = '$i_departement'
        and a.e_folder = '$e_folder'
        and b.i_apps = '$i_apps'
        and a.f_status = 't'
                
        order by a.n_urut");
        $query = $query->result_array();
        return $query;
    }

    public function mutasi_material()
    {
        $datefrom = date('Y-m-01');
        $dateto = date('Y-m-t');
        $iperiode = date('Ym');
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT a.id no, b.i_material, b.e_material_name, c.e_satuan_name, n_saldo_akhir
            FROM f_mutasi_material ('$this->id_company',
                    '$iperiode',
                    '9999-01-01',
                    '9999-01-31',
                    '$datefrom',
                    '$dateto',
                    '') a
            INNER JOIN tr_material b ON (b.id = a.id_material)
            INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
            ORDER BY 2
        "
        );
        return $datatables->generate();
    }

    public function mutasi_wip()
    {
        $datefrom = date('Y-m-01');
        $dateto = date('Y-m-t');
        $iperiode = date('Ym');
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT 
                a.id no,
                y.i_product_base,
                y.e_product_basename,
                z.e_color_name,
                sum(stok_jadi) AS stok_jadi,
                sum(stok_wip) AS stok_wip,
                sum(stok_jahit) AS stok_jahit,
                sum(stok_pengadaan) AS stok_pengadaan
            FROM (
                SELECT id_company, id_product_base, n_saldo_akhir AS stok_jadi, a.id stok_wip, a.id stok_jahit, a.id stok_pengadaan 
                FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company',
                    '$iperiode',
                    '9999-01-01',
                    '9999-01-31',
                    '$datefrom',
                    '$dateto',
                    '')
                UNION ALL 
                SELECT id_company, id_product_base,  a.id stok_jadi, n_saldo_akhir AS stok_wip, a.id stok_jahit, a.id stok_pengadaan 
                FROM produksi.f_mutasi_wip ('$this->id_company',
                    '$iperiode',
                    '9999-01-01',
                    '9999-01-31',
                    '$datefrom',
                    '$dateto',
                    '')
                UNION ALL 
                SELECT id_company, id_product_base, a.id stok_jadi, a.id stok_wip, saldo_akhir AS stok_jahit, a.id stok_pengadaan 
                FROM produksi.f_mutasi_unitjahit ('$this->id_company',
                    '$iperiode',
                    '9999-01-01',
                    '9999-01-31',
                    '$datefrom',
                    '$dateto',
                    '')
                UNION ALL 
                SELECT a.id_company, c.id id_product_base, a.id stok_jadi, a.id stok_wip, a.id stok_jahit, n_saldo_akhir AS stok_pengadaan 
                FROM produksi.f_mutasi_pengadaan ('$this->id_company',
                    '$iperiode',
                    '9999-01-01',
                    '9999-01-31',
                    '$datefrom',
                    '$dateto',
                    '') a
                INNER JOIN produksi.tr_product_wip b ON (b.id = a.id_product_wip)
                INNER JOIN produksi.tr_product_base c ON (c.i_product_wip = b.i_product_wip AND b.i_color = c.i_color AND c.id_company = b.id_company)
                ) AS x
            INNER JOIN produksi.tr_product_base y ON (y.id = x.id_product_base AND x.id_company = y.id_company)
            INNER JOIN produksi.tr_color z ON (z.i_color = y.i_color AND y.id_company = z.id_company)
            GROUP BY 4,2,3
            ORDER BY 2
        "
        );
        return $datatables->generate();
    }

    /* public function get_notif_old($id_company, $i_level, $username, $i_departement)
    {
        $sql_based = <<<SQL
            select distinct 
                i_menu as i_menu, 
                e_menu, 
                i_parent, 
                e_folder, 
                e_database, 
                id_closing_transaction, 
                column_detail->>'id' as column_detail_id, 
                column_detail->>'id_company' as column_detail_id_company, 
                column_detail->>'d_document' as column_detail_d_document, 
                column_detail->>'i_status' as column_detail_i_status, 
                column_detail->>'i_approve_urutan' as column_detail_i_approve_urutan, 
                column_detail->>'inner_clause' as column_detail_inner_clause, 
                column_detail->>'where_clause' as column_detail_where_clause, 
                column_detail->>'f_where_bagian' as column_detail_f_where_bagian, 
                column_detail->>'i_bagian' as column_detail_i_bagian, 
                column_detail->>'i_bagian_in' as column_detail_i_bagian_in, 
                e_date_type
            FROM public.tm_menu
            where e_database is not null and f_status = 't' and column_detail is not null
        SQL;
        $res_menu = $this->db->query($sql_based);
        $sql_union = '';
        if($res_menu->num_rows() > 0) {
            foreach($res_menu->result() as $row) {
                $where_f_bagian = '';
                if($row->column_detail_f_where_bagian == 't') {
                    $where_f_bagian = "AND a.$row->column_detail_i_bagian IN (
                    SELECT
                        $row->column_detail_i_bagian_in
                    FROM
                        tr_departement_cover a
                    INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    WHERE
                        i_departement = '$i_departement'
                        AND username = '$username'
                        AND a.id_company = '$id_company')";
                }
                $where_status_clause = '';
                if($row->e_database != 'koreksifaktur') {
                    $where_status_clause = "AND a.$row->column_detail_i_status = '2'";
                }
                $where_company_clause = '';
                if($row->column_detail_id_company != '') {
                    $where_company_clause = <<<SQL
                        and a.$row->column_detail_id_company = '$id_company'
                    SQL;
                }
                $where_date_clause = '';
                if($row->e_date_type == 'date') {
                    $where_date_clause = <<<SQL
                        to_char(dfrom, 'dd-mm-yyyy') as dfrom, to_char(dto, 'dd-mm-yyyy') as dto
                    SQL;
                } else {
                    $where_date_clause = <<<SQL
                        '01-' || substring(dfrom, 5, 2) || '-' || substring(dfrom, 0, 5) as dfrom, '01-' || substring(dto, 5, 2) || '-' || substring(dto, 0, 5) as dto
                    SQL;
                }
                $where = '';
                if($row->e_database == 'public.tm_sjp_umum') {
                    $where = " (username_approval = '$username' AND id_sender_company = $id_company AND i_status = '2')";
                } else {
                    $where = " (e.i_level = '$i_level' $where_status_clause and f.i_menu in (select i_menu from cte ) $where_company_clause $row->column_detail_where_clause $where_f_bagian)";
                }
                $sql_union .= <<<SQL
                    select i_menu, e_menu, e_folder, total, $where_date_clause from (
                        select f.i_menu, f.e_menu, f.e_folder , count(a.$row->column_detail_id) as total, min($row->column_detail_d_document) as dfrom, max($row->column_detail_d_document) as dto  from $row->e_database a
                        $row->column_detail_inner_clause
                        inner join public.tr_menu_approve e on (a.$row->column_detail_i_approve_urutan = e.n_urut and e.i_menu = '$row->i_menu')
                        inner join public.tm_menu f on (f.i_menu = '$row->i_menu')
                        where $where
                    group by 1,2,3
                ) as x
                union
                SQL;
            }
        }
        $sql_union = substr($sql_union, 0, -5);
        $sql_cte_based = <<<SQL
            select distinct b.i_menu as i_menu
            from public.tm_user_role a
            inner join public.tm_menu b on (a.i_menu = b.i_menu)
            where a.i_departement = '$i_departement' and a.i_level = '$i_level' and a.id_user_power = '7' and b.e_database is not null and b.f_status = 't'
        SQL;
        $sql = <<<SQL
            WITH cte as (
                $sql_cte_based
            )
            select * from (
                $sql_union
            ) x
        SQL;
        return $this->db->query($sql);
    } */

    public function get_notif($id_company, $i_level, $username, $i_departement)
    {
        $sql_based = <<<SQL
            select distinct 
                i_menu as i_menu, 
                e_menu, 
                i_parent, 
                e_folder, 
                e_database, 
                id_closing_transaction, 
                column_detail->>'id' as column_detail_id, 
                column_detail->>'id_company' as column_detail_id_company, 
                column_detail->>'d_document' as column_detail_d_document, 
                column_detail->>'i_status' as column_detail_i_status, 
                column_detail->>'i_approve_urutan' as column_detail_i_approve_urutan, 
                column_detail->>'inner_clause' as column_detail_inner_clause, 
                column_detail->>'where_clause' as column_detail_where_clause, 
                column_detail->>'f_where_bagian' as column_detail_f_where_bagian, 
                column_detail->>'i_bagian' as column_detail_i_bagian, 
                column_detail->>'i_bagian_in' as column_detail_i_bagian_in, 
                e_date_type
            FROM public.tm_menu
            where e_database is not null and f_status = 't' and column_detail is not null and i_menu NOT IN ('2010306')
        SQL;
        $res_menu = $this->db->query($sql_based);
        $sql_cte_based = <<<SQL
            WITH cte as (
                select distinct b.i_menu as i_menu
                from public.tm_user_role a
                inner join public.tm_menu b on (a.i_menu = b.i_menu)
                where a.i_departement = '$i_departement' 
                and a.i_level = '$i_level' 
                and a.id_user_power = CASE WHEN '$i_level' IN ('8','14') and a.id_user_power <> 7 THEN 2 ELSE 7 end and b.e_database is not null and b.f_status = 't'
            )
        SQL;
        $sql_union = '';
        if ($res_menu->num_rows() > 0) {
            foreach ($res_menu->result() as $row) {
                $where_f_bagian = '';
                if ($row->column_detail_f_where_bagian == 't') {
                    $where_f_bagian = "AND a.$row->column_detail_i_bagian IN (
                    SELECT
                        $row->column_detail_i_bagian_in
                    FROM
                        tr_departement_cover a
                    INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    WHERE
                        i_departement = '$i_departement'
                        AND username = '$username'
                        AND a.id_company = '$id_company')";
                }
                $where_status_clause = '';
                if ($row->e_database != 'koreksifaktur') {
                    $where_status_clause = "AND a.$row->column_detail_i_status = '2'";
                }
                $where_id_user_approve = '';
                if ($row->e_database == 'public.tm_sjp_umum') {
                    $where_id_user_approve = " AND username_approval = '$username'";
                }
                $where_company_clause = '';
                if ($row->column_detail_id_company != '') {
                    $where_company_clause = <<<SQL
                        and a.$row->column_detail_id_company = '$id_company'
                    SQL;
                }
                $where_date_clause = '';
                if ($row->e_date_type == 'date') {
                    $where_date_clause = <<<SQL
                        to_char(dfrom, 'dd-mm-yyyy') as dfrom, 
                        to_char(dto, 'dd-mm-yyyy') as dto
                    SQL;
                } else {
                    $where_date_clause = <<<SQL
                        '01-' || substring(dfrom, 5, 2) || '-' || substring(dfrom, 0, 5) as dfrom, 
                        '01-' || substring(dto, 5, 2) || '-' || substring(dto, 0, 5) as dto
                    SQL;
                }
                $sql_union_clean = <<<SQL
                    SELECT
                        i_menu, 
                        e_menu, 
                        e_folder, 
                        sum(total) as total, 
                        sum(total2) as total2, 
                        $where_date_clause, 
                        jsonb_agg(
                            json_build_object(
                                'n_urut', n_urut,
                                'i_level', i_level,
                                'e_level_name', e_level_name,
                                'n_pending', total_filter,
                                'class_name', case 
                                                when total_filter = 0 and (total_filter_bawah > 0 OR total_filter_bawah_bawah > 0) then 'pending' /* ABUABU */
                                                when total_filter > 0 then 'active' /* KUNING */
                                                when total_filter = 0 then 'done' /* HIJAU */
                                            end,
                                'label_name', case 
                                                when total_filter = 0 and (total_filter_bawah > 0 OR total_filter_bawah_bawah > 0) then 'Pending'
                                                when total_filter > 0 then 'Pending'
                                                when total_filter = 0 then 'Approved'
                                            end,
                                'icon_lottie', case 
                                                when total_filter = 0 and (total_filter_bawah > 0 OR total_filter_bawah_bawah > 0) then 'loading.json'
                                                when total_filter > 0 then 'loading.json'
                                                when total_filter = 0 then 'Success.json'
                                            end
                            ) ORDER BY n_urut ASC
                        ) AS notif
                     FROM (
                        select 
                            f.i_menu, 
                            f.e_menu, 
                            f.e_folder, 
                            e.n_urut, 
                            e.i_level, 
                            l.e_level_name, 
                            g.n_urut as n_urut_current, 
                            count(a.$row->column_detail_id) filter (where a.i_approve_urutan+1 = e.n_urut) as total_filter_bawah, 
                            count(a.$row->column_detail_id) filter (where a.i_approve_urutan+2 = e.n_urut) as total_filter_bawah_bawah, 
                            count(a.$row->column_detail_id) filter (where a.$row->column_detail_i_approve_urutan = e.n_urut) as total_filter, 
                            count(a.$row->column_detail_id) FILTER (where a.i_approve_urutan = e.n_urut AND e.i_level = '$i_level') as total, 
                            count(a.$row->column_detail_id) FILTER (
                                WHERE a.i_approve_urutan BETWEEN (g.n_urut::int - 1) AND (g.n_urut::int + 
                                                                                            CASE
                                                                                                WHEN '$i_level' IN ('8', '14') and e.i_level not in ('8', '14') THEN 0
                                                                                                ELSE 1
                                                                                            END) and coalesce(case when '$i_departement' = g.i_departement then g.i_departement when '$i_departement' = g.i_departement_jasa then g.i_departement_jasa else g.i_departement end, '$i_departement') = '$i_departement'
                            ) AS total2, 
                            min($row->column_detail_d_document) as dfrom, 
                            max($row->column_detail_d_document) as dto
                        from $row->e_database a
                        $row->column_detail_inner_clause
                        inner join public.tr_menu_approve e on (e.i_menu = '$row->i_menu')
                        inner join public.tm_menu f on (f.i_menu = '$row->i_menu')
                        INNER JOIN public.tr_level l ON (l.i_level = e.i_level)
                        LEFT JOIN  public.tr_menu_approve g ON (g.i_menu = '$row->i_menu' AND g.i_level = CASE WHEN '$i_level' IN ('8','14') and e.i_level not in ('8', '14') THEN '6' ELSE '$i_level' end and coalesce(case when '$i_departement' = g.i_departement then g.i_departement when '$i_departement' = g.i_departement_jasa then g.i_departement_jasa else g.i_departement end, '$i_departement') = '$i_departement')
                        where f.i_menu in (select i_menu from cte) 
                        $where_status_clause 
                        $where_company_clause 
                        $where_f_bagian 
                        $where_id_user_approve 
                        AND e.n_urut BETWEEN (g.n_urut::int - 1) AND (g.n_urut::int + CASE WHEN '$i_level' IN ('8','14') and e.i_level not in ('8', '14') THEN 0 ELSE 1 end) and coalesce(case when '$i_departement' = g.i_departement then g.i_departement when '$i_departement' = g.i_departement_jasa then g.i_departement_jasa else g.i_departement end, '$i_departement') = '$i_departement' 
                        /* AND a.$row->column_detail_i_approve_urutan BETWEEN (g.n_urut::int - 1) AND (g.n_urut::int + CASE WHEN '$i_level' NOT IN (SELECT i_level FROM public.tr_menu_approve WHERE i_menu = '$row->i_menu') THEN 0 ELSE 1 end)  */
                        $row->column_detail_where_clause
                        group by 1,2,3,4,5,6,7
                        ORDER BY e.n_urut ASC 
                    ) a
                    GROUP BY 1,2,3,7,6
                SQL;
                $sql_union_w_cte = <<<SQL
                    $sql_cte_based
                    $sql_union_clean
                SQL;
                $res = $this->db->query($sql_union_w_cte);
                if ($res->num_rows() > 0) {
                    if ($res->row()->total2 > 0) {
                        $sql_union .= <<<SQL
                            $sql_union_clean
                            union
                        SQL;
                    }
                }
            }
        }
        $sql_union = substr($sql_union, 0, -5);

        $sql = <<<SQL
            $sql_cte_based
            select * from (
                $sql_union
            ) x
            WHERE x.total2 > 0
        SQL;
        if (strlen($sql_union) > 0) {
            return $this->db->query($sql);
        } else {
            return false;
        }
    }

    public function get_notif_referensi($id_company, $i_level, $username, $i_departement)
    {
        $sql_based = <<<SQL
            SELECT DISTINCT
                a.i_menu, e_menu, i_parent, e_folder, e_database_referensi, id_closing_transaction, 
                referensi_detail->>'id' as detail_id, 
                referensi_detail->>'id_company' as detail_id_company, 
                referensi_detail->>'d_document' as detail_d_document, 
                referensi_detail->>'i_status' as detail_i_status, 
                referensi_detail->>'referensi_menu' as detail_referensi_menu, 
                referensi_detail->>'jml' as jml, 
                e_date_type
            FROM public.tm_menu a
            INNER JOIN public.tm_user_role b ON (b.i_menu = a.i_menu)
            WHERE e_database_referensi IS NOT NULL AND f_status = TRUE 
            AND referensi_detail IS NOT NULL AND b.i_departement = '$i_departement' AND b.i_level = '$i_level' AND b.id_user_power = '1'
        SQL;

        /* var_dump($sql_based);
        die; */
        $sql_based = $this->db->query($sql_based);
        $sql_parts = [];
        if ($sql_based->num_rows() > 0) {
            foreach ($sql_based->result() as $row) {
                $where_date = '';
                if ($row->e_date_type == 'date') {
                    $where_date = "AND a.$row->detail_d_document >= '2026-03-01'";
                } elseif ($row->e_date_type == 'periode') {
                    $where_date = "AND a.$row->detail_d_document >= '202603'";
                }
                $sql_parts[] =
                    "SELECT * FROM (
                        SELECT '$row->e_menu' AS e_menu, '$row->e_folder' AS e_folder, '$row->detail_referensi_menu' AS detail_referensi_menu, $row->jml AS total
                        FROM $row->e_database_referensi a
                        WHERE a.$row->detail_i_status = '6'
                        AND a.$row->detail_id_company = '$id_company'
                        $where_date
                        AND a.f_referensi_create = FALSE
                    ) foo WHERE total > 0
                ";
            }
        }

        /* var_dump($sql_parts);
        exit; */
        // Jika lebih dari 1 query → UNION
        if (count($sql_parts) > 1) {
            $sql = implode(" UNION ALL ", $sql_parts);
        } else {
            $sql = $sql_parts[0] ?? null;
        }

        // var_dump($sql);

        if ($sql) {
            $result = $this->db->query($sql);
        } else {
            $result = false;
        }
        return $result;
    }

    public function get_notifold($id_company, $i_level, $username, $i_departement)
    {
        return $this->db->query(
            "WITH cte as (
                select distinct b.i_menu as i_menu  
                from tm_user_role a
                inner join tm_menu b on (a.i_menu = b.i_menu)
                where a.i_departement = '$i_departement' and a.i_level = '$i_level' and a.id_user_power = '7' and b.e_database is not null
            )
            select * from (
                /*forecast distributor*/
                select i_menu, e_menu, e_folder, total, '01-' || substring(dfrom, 5, 2) || '-' || substring(dfrom, 0, 5) as dfrom  , 
                '01-' || substring(dto, 5, 2) || '-' || substring(dto, 0, 5) as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(periode) as dfrom, max(periode) as dto  from tm_forecast_distributor a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '20701')
                    inner join tm_menu f on (f.i_menu = '20701')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x		
                /*end forecast distributor*/
                union all
                /*forecast produksi*/
                select i_menu, e_menu, e_folder, total, '01-' || substring(dfrom, 5, 2) || '-' || substring(dfrom, 0, 5) as dfrom  , 
                '01-' || substring(dto, 5, 2) || '-' || substring(dto, 0, 5) as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(periode) as dfrom, max(periode) as dto  
                    from tm_forecast_produksi a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090701')
                    inner join tm_menu f on (f.i_menu = '2090701')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end forecast produksi*/
                union all
                /*budgeting qty*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_budgeting a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090702')
                    inner join tm_menu f on (f.i_menu = '2090702')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end budgeting qty*/
                union all
                /*budgeting rupiah*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_budgeting_rp a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '20200')
                    inner join tm_menu f on (f.i_menu = '20200')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end budgeting rupiah*/
                union all
                /*master harga material per supplier*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, max(d_berlaku) as dfrom, max(d_berlaku) as dto  
                    from tr_supplier_materialprice a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2010501')
                    inner join tm_menu f on (f.i_menu = '2010501')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end master harga material per supplier*/
                union all
                /*permintaan pembelian*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_pp) as dfrom, max(d_pp) as dto  
                    from tm_pp a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '20201')
                    inner join tm_menu f on (f.i_menu = '20201')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end permintaan pembelian*/
                union all
                /*order pembelian*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_op) as dfrom, max(d_op) as dto  
                    from tm_opbb a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '20202')
                    inner join tm_menu f on (f.i_menu = '20202')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end order pembelian*/
                union all
                /*nota pembelian*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_nota) as dfrom, max(d_nota) as dto  
                    from tm_notabtb a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2040101')
                    inner join tm_menu f on (f.i_menu = '2040101')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end nota pembelian*/
                union all
                /*bukti terima barang*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_btb) as dfrom, max(d_btb) as dto  
                    from tm_btb a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '20207')
                    inner join tm_menu f on (f.i_menu = '20207')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end bukti terima barang*/
                union all
                /*surat jalan pengadaan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_keluar_makloon_pengadaan a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090303')
                    inner join tm_menu f on (f.i_menu = '2090303')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end surat jalan pengadaan*/
                union all
                /*stb pengesetan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_keluar_qcset) as dfrom, max(d_keluar_qcset) as dto  
                    from tm_keluar_qcset a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090202')
                    inner join tm_menu f on (f.i_menu = '2090202')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end stb pengesetan*/
                union all
                /*surat jalan pengadaan retur*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_keluar_makloon_pengadaan_retur a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090311')
                    inner join tm_menu f on (f.i_menu = '2090311')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end surat jalan pengadaan retur*/
                union all
                /*penerimaan pengadaan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto 
                    from tm_masuk_pengadaan a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090301')
                    inner join tm_menu f on (f.i_menu = '2090301')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end penerimaan pengadaan*/
                union all
                /*stb pengadaan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_keluar_pengadaan) as dfrom, max(d_keluar_pengadaan) as dto  
                    from tm_keluar_pengadaan a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090302')
                    inner join tm_menu f on (f.i_menu = '2090302')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end stb pengadaan*/
                union all
                /*stb pengadaan retur*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_keluar_pengadaan_retur) as dfrom, max(d_keluar_pengadaan_retur) as dto  
                    from tm_keluar_pengadaan_retur a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090312')
                    inner join tm_menu f on (f.i_menu = '2090312')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end stb pengadaan retur*/
                union all
                /*stb jahit*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_keluar_jahit) as dfrom, max(d_keluar_jahit) as dto  
                    from tm_keluar_jahit a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090403')
                    inner join tm_menu f on (f.i_menu = '2090403')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x		
                /*end stb jahit*/
                union all
                /*penerimaan jahit*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_unitjahit a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090401')
                    inner join tm_menu f on (f.i_menu = '2090401')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end penerimaan jahit*/
                union all
                /*surat jalan keluar ke makloon pengesetan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_keluar_makloonqcset a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090207')
                    inner join tm_menu f on (f.i_menu = '2090207')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end surat jalan keluar ke makloon pengesetan*/
                union all
                /*penerimaan finishing*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto 
                    from tm_masuk_qc a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090501')
                    inner join tm_menu f on (f.i_menu = '2090501')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end penerimaan finishing*/
                union all
                /*stb finishing*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_keluar_qc) as dfrom, max(d_keluar_qc) as dto  
                    from tm_keluar_qc a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090503')
                    inner join tm_menu f on (f.i_menu = '2090503')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end stb finishing*/
                union all
                /*stok opname pengesetan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_stockopname_qcset a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090205')
                    inner join tm_menu f on (f.i_menu = '2090205')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end stok opname pengesetan*/
                union all
                /*stb gudang barang jadi (retur)*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_retur_produksi_gdjd a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2050118')
                    inner join tm_menu f on (f.i_menu = '2050118')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end stb gudang barang jadi (retur)*/
                union all
                /*stockopname pengadaan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_stockopname_pengadaan a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090308')
                    inner join tm_menu f on (f.i_menu = '2090308')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end stockopname pengadaan*/
                union all
                /*penerimaan finishing retur*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_retur_wip a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090508')
                    inner join tm_menu f on (f.i_menu = '2090508')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end penerimaan finishing retur*/
                union all
                /*stockopname unit jahit*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_stockopname_unitjahit a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090409')
                    inner join tm_menu f on (f.i_menu = '2090409')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x
                /*end stockopname unit jahit*/
                union all
                /*stockopname pengesetan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_stockopname_qc a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090507')
                    inner join tm_menu f on (f.i_menu = '2090507')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /*end stockopname pengesetan*/
                union all
                /** penerimaan Gudang Jadi **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_gudang_jadi a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2050102')
                    inner join tm_menu f on (f.i_menu = '2050102')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End penerimaan Gudang Jadi **/
                union all
                /** STB Cutting **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_keluar_cutting a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090105')
                    inner join tm_menu f on (f.i_menu = '2090105')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End STB Cutting **/
                union all
                /** Penerimaan Pengesetan **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_qcset a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090201')
                    inner join tm_menu f on (f.i_menu = '2090201')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End Penerimaan Pengesetan **/
                UNION ALL
                /** SJ WIP (Pengeluaran Makloon WIP (Batal)) **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_keluar_makloonqc a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090504')
                    inner join tm_menu f on (f.i_menu = '2090504')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End SJ WIP (Pengeluaran Makloon WIP (Batal)) **/
                UNION ALL
                /** Terima Retur Jahit **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_retur_masuk_pengadaan a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090305')
                    inner join tm_menu f on (f.i_menu = '2090305')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End Terima Retur Jahit **/
                UNION ALL
                /** Penerimaan Pengadaan **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_pengadaan_fgudang a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090310')
                    inner join tm_menu f on (f.i_menu = '2090310')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End Penerimaan Pengadaan **/
                UNION ALL
                /** Penerimaan Pengadaan Packing **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_packing_fgudang a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090609')
                    inner join tm_menu f on (f.i_menu = '2090609')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End Penerimaan Pengadaan Packing **/
                UNION ALL
                /** SPB Distributor **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_spb_distributor a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '20718')
                    inner join tm_menu f on (f.i_menu = '20718')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End SPB Distributor **/
                UNION ALL
                /** SJ Penjualan **/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_sj a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2050113')
                    inner join tm_menu f on (f.i_menu = '2050113')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /** End SJ Penjualan **/
                union all /*forecast cutting*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_fccutting a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090100')
                    inner join tm_menu f on (f.i_menu = '2090100')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                union all /*schedule cutting*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_schedule a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090101')
                    inner join tm_menu f on (f.i_menu = '2090101')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                union all /*STB cutting*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_stb_cutting a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2050204')
                    inner join tm_menu f on (f.i_menu = '2050204')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                union all /*Penerimaan cutting*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_cutting a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090103')
                    inner join tm_menu f on (f.i_menu = '2090103')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                union all /*FC Jahit*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_fcjahit a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090412')
                    inner join tm_menu f on (f.i_menu = '2090412')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                union all /*Uraian Jahit*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_uraianjahit a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090413')
                    inner join tm_menu f on (f.i_menu = '2090413')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                union all /*Retur Jahit Ke Pengadaan*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_retur_jahit_topengadaan a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090405')
                    inner join tm_menu f on (f.i_menu = '2090405')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x		
                union all /*Retur WIP Ke Jahit*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_retur_keluar_wip a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090505')
                    inner join tm_menu f on (f.i_menu = '2090505')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x		
                union all /*Penerimaan Retur WIP*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_masuk_retur_jahit a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090407')
                    inner join tm_menu f on (f.i_menu = '2090407')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x		
                union all /*STB Retur Jahit*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_document) as dfrom, max(d_document) as dto  
                    from tm_stbjahit_retur a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2090406')
                    inner join tm_menu f on (f.i_menu = '2090406')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x		
                union all /*Harga Jual Barang jadi*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.id) as total, min(d_berlaku) as dfrom, max(d_berlaku) as dto  
                    from tr_harga_jualbrgjd a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2010503')
                    inner join tm_menu f on (f.i_menu = '2010503')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.id_company = '$id_company'
                    group by 1,2,3
                ) as x	
                /* lanjutan oleh Fahmi ada di bawah ￬￬￬￬￬￬￬ */
                union all /*kas bank masuk*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.i_rv) as total, min(d_rv) as dfrom, max(d_rv) as dto  
                    from tm_rv a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2040316')
                    inner join tm_menu f on (f.i_menu = '2040316')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.i_company = '$id_company'
                    group by 1,2,3
                ) as x	
                union all /*kas bank keluar*/
                select i_menu, e_menu, e_folder, total, to_char(dfrom, 'dd-mm-yyyy') as dfrom  , 
                to_char(dto, 'dd-mm-yyyy') as dto from (
                    select f.i_menu, f.e_menu, f.e_folder , count(a.i_pv) as total, min(d_pv) as dfrom, max(d_pv) as dto  
                    from tm_pv a
                    inner join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '2040317')
                    inner join tm_menu f on (f.i_menu = '2040317')
                    where e.i_level = '$i_level' and a.i_status = '2' and f.i_menu in (select i_menu from cte ) and a.i_company = '$id_company'
                    group by 1,2,3
                ) as x	
            ) as x
        ",
            FALSE
        );
    }

    public function get_menu()
    {
        return $this->db->query(" SELECT
                a.i_menu,
                a.e_menu,
                a.e_folder,
                a.i_parent,
                a.n_urut,
                icon
            FROM
                tm_menu a
                LEFT JOIN tm_user_role b ON
                (a.i_menu = b.i_menu)
                LEFT JOIN tm_user_power c ON
                (b.id_user_power = c.id)
            WHERE
                c.id = '2'
                AND b.i_level = '$this->i_level'
                AND b.i_departement = '$this->i_departement'
                AND a.i_parent = '0'
                AND b.i_apps = '$this->i_apps'
                AND a.f_status = 't'
            ORDER BY
        a.n_urut
        ");
    }

    public function get_submenu($i_menu)
    {
        return $this->db->query(" SELECT
                a.i_menu,
                a.e_menu,
                a.e_folder,
                a.i_parent,
                a.n_urut,
                icon
            FROM
                tm_menu a
                LEFT JOIN tm_user_role b ON
                (a.i_menu = b.i_menu)
                LEFT JOIN tm_user_power c ON
                (b.id_user_power = c.id)
            WHERE
                c.id = '2'
                AND b.i_level = '$this->i_level'
                AND b.i_departement = '$this->i_departement'
                AND a.i_parent = '$i_menu'
                AND b.i_apps = '$this->i_apps'
                AND a.f_status = 't'
            ORDER BY
        a.n_urut
        ");
    }

    public function get_list_product($q = '', $params = [])
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT a.id, a.i_product_base, a.e_product_basename, b.e_color_name, s.e_size_name, s.e_remark
        FROM tr_product_base a
        INNER JOIN tr_color b ON b.i_color = a.i_color AND a.id_company = b.id_company
        LEFT JOIN tr_size s ON s.id = a.id_size
        WHERE a.id_company = '$id_company' AND (
            a.i_product_base ILIKE '%$q%' 
            OR a.e_product_basename ILIKE '%$q%'
            OR b.e_color_name ILIKE '%$q%'
            OR s.e_size_name ILIKE '%$q%'
            OR s.e_remark ILIKE '%$q%'
        ) AND a.i_kode_group_barang = 'GRB0003' AND a.f_hidden = 'f'
        ORDER BY 3 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function is_rfid($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT * FROM public.company WHERE id = $id_company";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return @$query->row()->f_rfid == 't' ? true : false;
        }

        return false;
    }

    public function date_closing($folder, $id_company)
    {

        $menu = $this->db->query("SELECT i_menu, coalesce(id_closing_transaction,0) id_closing_transaction FROM public.tm_menu WHERE lower(trim(e_folder)) = lower(trim('$folder')) and f_status = 't'", false)->row();

        $sql = <<<SQL
            WITH cte AS (
                SELECT 
                    a.i_periode, 
                    b.id_closing_transaction
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $id_company AND f_open_closing = 'f' and b.id_closing_transaction = coalesce($menu->id_closing_transaction, null)
            ), open_transaction as (
                SELECT 
                    a.i_periode, 
                    b.id_closing_transaction
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $id_company AND f_open_closing = 't' and b.id_closing_transaction = coalesce($menu->id_closing_transaction, null)
            )
            SELECT 
                jsonb_agg(
                    jsonb_build_object(
                        'year', CAST(SUBSTRING(b.i_periode, 1, 4) AS INTEGER),
                        'month', CAST(SUBSTRING(b.i_periode, 5, 2) AS INTEGER) - 1
                    )
                ) AS year_month_array,
                to_char(TO_DATE(min(coalesce(c.i_periode, b.i_periode)), 'YYYYMM'), 'dd-mm-yyyy') as min_date,
                to_char(TO_DATE(min(coalesce(c.i_periode, b.i_periode)), 'YYYYMM'), 'FMMonth yyyy') as min_date_m_y
            FROM public.tm_menu a
            LEFT JOIN cte b ON b.id_closing_transaction = a.id_closing_transaction
            LEFT JOIN open_transaction c ON c.id_closing_transaction = a.id_closing_transaction
            WHERE i_menu = '$menu->i_menu'
        SQL;

        return $this->db->query($sql)->row();
    }


    public function get_all_role_laporan($i_menu)
    {
        $i_level = $this->session->userdata('i_level');
        $i_departement = $this->session->userdata('i_departement');
        $i_apps = $this->session->userdata('i_apps');
        $username = $this->session->userdata('username');
        $sql = <<<SQL
            select a.i_menu, a.e_menu, a.i_parent, a.n_urut, a.e_folder, a.e_filter_type,
            REPLACE(btrim(jsonb_agg(c.e_name)::TEXT, '[]'), '"', '') e_name
            from public.tm_menu a
            INNER join public.tm_user_role b on(a.i_menu = b.i_menu)
            INNER join public.tm_user_power c on(b.id_user_power = c.id)
            INNER JOIN public.tm_user_deprole d ON (d.i_departement = b.i_departement AND b.i_level = d.i_level AND d.i_apps = b.i_apps)
            where b.i_level = '$i_level'
            and b.i_departement = '$i_departement'
            and a.i_parent = '$i_menu'
            and b.i_apps = '$i_apps'
            AND d.username = '$username'
            and a.f_status = 't'
            GROUP BY 1,2,3,4,5
            ORDER BY a.n_urut
        SQL;
        return $this->db->query($sql);
    }

    public function get_property_menu($i_menu)
    {
        $sql_based = <<<SQL
            select distinct 
                i_menu as i_menu, 
                e_database,
                id_closing_transaction, 
                column_detail->>'id' as id, 
                column_detail->>'id_company' as id_company, 
                column_detail->>'d_document' as d_document, 
                column_detail->>'i_document' as i_document, 
                column_detail->>'i_area' as i_area, 
                column_detail->>'i_bagian' as i_bagian,
                column_detail->>'i_status' as i_status, 
                column_detail->>'i_approve_urutan' as i_approve_urutan,
                column_detail_runber->>'f_runber_isperiode' as f_runber_isperiode,
                column_detail_runber->>'f_runber_bagian' as f_runber_bagian,
                column_detail_runber->>'f_runber_area' as f_runber_area,
                column_detail_runber->>'inner_runber_clause' as inner_runber_clause,
                column_detail_runber->>'where_runber_clause' as where_runber_clause,
                column_detail_runber->>'e_kode_document' as e_kode_document,
                column_detail_runber->>'e_format_document' as e_format_document,
                column_detail_runber->>'n_length_running' as n_length_running,
                e_date_type
            FROM public.tm_menu
            where e_database is not null and f_status = 't' and column_detail is not null and column_detail_runber is not null and i_menu IN ('$i_menu')
        SQL;

        return $this->db->query($sql_based);
    }

    public function get_data_type_bagian_area($i_menu, $type)
    {
        $selected = ($type == 'area')
            ? "case when b.data_type = 'integer' then 'id_area' else 'i_area' end as column_area_bagian"
            : "case when b.data_type = 'integer' then 'id_bagian' else 'i_bagian' end as column_area_bagian";
        $sql = <<<SQL
            with cte as (
                SELECT 
                    table_schema,
                    table_name,
                    column_name,
                    data_type
                FROM information_schema.columns
                WHERE column_name ILIKE '%$type'
                ORDER BY table_schema, table_name
            )
            select $selected from tm_menu a
            inner join cte b on b.table_name = a.e_database
            where e_database is not null and f_status = 't' and column_detail is not null AND a.i_menu = '$i_menu'
        SQL;
        return $this->db->query($sql)->row();
    }

    public function get_kode_and_where_bagian_area($i_menu, $menusbagianarea, $type, $type_name, $with, $sql)
    {
        $col = $this->get_data_type_bagian_area($i_menu, $type_name);
        $data = $this->db->query(
            "SELECT kode FROM (
                    $sql
                ) a
                WHERE a.$col->column_area_bagian = '$type'"
        )->row();
        $where = ($type != null) ? "AND $menusbagianarea = '$type'" : '';
        $kode = '';
        if ($with == 't') {
            $kode = "$data->kode";
        }
        return [
            'where' => $where,
            'kode'  => $kode
        ];
    }

    public function running_number($i_menu, $thbl, $tahun, $ibagian = null, $iarea = null, $is_periode = null, $withbagian = null, $witharea = null, $attributes = [], $id_company_transfer = null)
    {
        $id_company = $this->id_company;
        if ($id_company_transfer != null) {
            $id_company = $id_company_transfer;
        }

        $menus = $this->get_property_menu($i_menu)->row();

        if ($is_periode == null) {
            $is_periode = $menus->f_runber_isperiode;
        }

        $where_periode_annual = '';
        if ($is_periode == 't') {
            $where_periode_annual = "AND to_char($menus->d_document, 'yymm') = '$thbl'";
        } else {
            $where_periode_annual = "AND to_char($menus->d_document, 'yyyy') = '$tahun'";
        }


        if ($withbagian == null) {
            $withbagian = $menus->f_runber_bagian;
        }

        $kode_bagian = '';
        $where_bagian = '';
        if ($ibagian != null) {
            $sql_bagian = <<<SQL
                SELECT a.id as id_bagian, i_bagian, b.e_kode_lokasi as kode 
                FROM produksi.tr_bagian a 
                INNER JOIN tr_type b ON 
                    b.i_type = a.i_type 
                WHERE a.id_company = $id_company
                AND a.f_status = 't'
            SQL;
            $data_kode_bagian = $this->get_kode_and_where_bagian_area($i_menu, $menus->i_bagian, $ibagian, 'bagian', $withbagian, $sql_bagian);
            $where_bagian = $data_kode_bagian['where'];
            $kode_bagian = $data_kode_bagian['kode'];
        }


        if ($witharea == null) {
            $witharea = $menus->f_runber_area;
        }

        $kode_area = '';
        $where_area = '';
        if ($iarea != null) {
            $sql_area = <<<SQL
                SELECT a.id as id_area, i_area, i_area as kode
                FROM produksi.tr_area a
                WHERE /* $id_company = ANY(a.id_company) AND */ a.f_status = 't'
            SQL;
            $data_kode_area = $this->get_kode_and_where_bagian_area($i_menu, $menus->i_area, $iarea, 'area', $witharea, $sql_area);
            $where_area = $data_kode_area['where'];
            $kode_area = $data_kode_area['kode'];
        }

        $default_running_number = "$menus->e_kode_document$kode_area$kode_bagian-$thbl-000001";

        $sql = <<<SQL
            WITH prefix AS (
                SELECT '$menus->e_kode_document' AS kode
            ),
            maxnum AS (
                SELECT 
                    p.kode,
                    MAX((right((l.string_splitted)[array_length(l.string_splitted, 1)],$menus->n_length_running))::int) AS max_no
                FROM produksi.$menus->e_database t
                CROSS JOIN prefix p,
                LATERAL (select string_to_array($menus->i_document, '-') as string_splitted) l
                WHERE $menus->i_status <> '5'
                AND $menus->id_company = $id_company
                $where_periode_annual
                $where_bagian
                $where_area
                $menus->where_runber_clause
                group by 1
            )
            /* SELECT 
                prefix.kode || '$kode_area$kode_bagian-$thbl-' || LPAD((COALESCE(maxnum.max_no, 0) + 1)::text, 6, '0') AS running_number
            FROM prefix, maxnum */
            SELECT
                REPLACE(
                    REPLACE(
                        REPLACE(
                            REPLACE(
                                '$menus->e_format_document',
                                'KD', '$menus->e_kode_document'
                            ),
                            'AG', '$kode_area$kode_bagian'
                        ),
                        'YYMM', '$thbl'
                    ),
                    'XXXXXX',
                    LPAD((COALESCE(b.max_no, 0) + 1)::text, $menus->n_length_running, '0')
                ) AS running_number
            FROM prefix a
            left JOIN maxnum b on b.kode = a.kode
            -- CROSS JOIN maxnum
        SQL;

        $query = $this->db->query($sql, $attributes);
        return $query->row()->running_number;

        /* if($query->num_rows() > 0) {
            return $query->row()->running_number;
        } else {
            return $default_running_number;
        } */
    }

    public function order_running_number()
    {
        $sql = <<<SQL
            WITH cfg AS (
                SELECT format
                FROM prefix
                WHERE prefix = :prefix
            ),
            maxnum AS (
                SELECT
                    MAX(
                        RIGHT(kode, 6)::int
                    ) AS max_no
                FROM transaksi
                WHERE kode LIKE :prefix || '%'
            )
            SELECT
                string_agg(
                    CASE part
                        WHEN 'KD'   THEN :prefix
                        WHEN 'AA'   THEN :kode_area
                        WHEN 'BB'   THEN :kode_bagian
                        WHEN 'YYMM' THEN :thbl
                        WHEN 'XXXXXX' THEN LPAD((COALESCE(maxnum.max_no,0)+1)::text,6,'0')
                    END,
                    '-'
                    ORDER BY ord
                ) AS kode_baru
            FROM (
                SELECT
                    unnest(string_to_array(cfg.format,'-')) AS part,
                    generate_series(1,array_length(string_to_array(cfg.format,'-'),1)) AS ord
                FROM cfg
            ) f
            CROSS JOIN maxnum;
        SQL;
    }

    public function get_max_date_transaksi($i_menu, $e_folder, $ibagian = null, $iarea = null, $date_refferences = null, $attributes = [])
    {
        $thbl = date('ym');
        $tahun = date('Y');
        $menus = $this->get_property_menu($i_menu)->row();

        if ($date_refferences != null) {
            $document_end = "CASE
                                    WHEN to_char((MAX($menus->d_document) - INTERVAL '1 day')::date, 'yyyymm') = to_char(max(max_ref_document), 'yyyymm') 
                                    THEN GREATEST((MAX($menus->d_document) - INTERVAL '1 day')::date, max(max_ref_document))
                                    ELSE (MAX($menus->d_document) - INTERVAL '1 day')::date
                                END AS d_document_end";
            $lateral = ",lateral (select '$date_refferences'::date - INTERVAL '1 day' as max_ref_document) as l";
            $where_min_date = "AND a.base_date > '$date_refferences'::date - INTERVAL '1 day'";
        } else {
            $document_end = "(MAX($menus->d_document) - INTERVAL '1 day')::date AS d_document_end";
            $lateral = "";
            $where_min_date = "";
        }

        $is_periode = $menus->f_runber_isperiode;

        $where_periode_annual = '';
        if ($is_periode == 't') {
            $where_periode_annual = "AND to_char($menus->d_document, 'yymm') = '$thbl'";
        } else {
            $where_periode_annual = "AND to_char($menus->d_document, 'yyyy') = '$tahun'";
        }

        $where_bagian = '';
        if ($ibagian != null) {
            $where_bagian = "AND $menus->i_bagian = '$ibagian'";
        }

        $where_area = '';
        if ($iarea != null) {
            $where_area = "AND $menus->i_area = '$iarea'";
        }

        $default_tanggal = date('01-m-Y');

        $sql_closing_min_periode = <<<SQL
            SELECT 
                TO_DATE(min(a.i_periode), 'YYYYMM')
            FROM tm_closing a
            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
            WHERE a.id_company = $this->id_company and b.id_closing_transaction = coalesce($menus->id_closing_transaction, null)
        SQL;

        $sql = <<<SQL
            WITH base_periode AS (
                SELECT generate_series(
                    coalesce(
                        ($sql_closing_min_periode AND f_open_closing = 't')
                        , 
                        ($sql_closing_min_periode AND f_open_closing = 'f'),
                        '2024-01-01'
                    )
                , current_date, INTERVAL '1 day')::date AS base_date
            ), x AS (
                SELECT 
                    to_char($menus->d_document,'yyyymm') AS periode,
                    date_trunc('month', $menus->d_document)::date AS d_document_start,
                    $document_end
                FROM $menus->e_database a
                $lateral
                WHERE $menus->d_document BETWEEN current_date - INTERVAL '1 year' and current_date
                    AND $menus->i_status <> '5'
                    AND $menus->id_company = $this->id_company
                    $where_bagian
                    $where_area
                    $menus->where_runber_clause
                GROUP BY 1,2
            )
            SELECT jsonb_agg(to_char(base_date::date, 'dd-mm-yyyy') order by base_date) AS date_enabled
            FROM base_periode a
            LEFT JOIN public.tm_menu c ON (c.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) b ON (b.id_closing_transaction = c.id_closing_transaction AND b.i_periode = to_char(base_date, 'yyyymm'))
            LEFT JOIN (
                SELECT gs::date AS tanggal_buka
                FROM x,
                LATERAL generate_series(d_document_start, d_document_end, INTERVAL '1 day') AS gs
            ) d ON (d.tanggal_buka = a.base_date)
            WHERE b.id_closing ISNULL AND d.tanggal_buka ISNULL $where_min_date;
        SQL;

        $query = $this->db->query($sql, $attributes);

        return $query->row();
    }
}

/* End of file M_custom.php */

/* $sql_old = <<<SQL
    WITH x AS (
        SELECT 
            to_char($menus->d_document,'yyyymm') AS periode,
            MAX($menus->d_document) AS d_document_max,
            (date_trunc('month', MAX($menus->d_document)) + INTERVAL '1 month - 1 day')::date AS d_document_end
        FROM $menus->e_database a
        LEFT JOIN public.tm_menu b ON (b.i_menu = '$i_menu')
        LEFT JOIN (
            SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
            FROM tm_closing a
            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
            WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
        ) k ON (b.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.$menus->d_document, 'yyyymm'))
        WHERE $menus->d_document BETWEEN current_date - INTERVAL '1 year' and current_date
            AND $menus->i_status <> '5'
            AND $menus->id_company = $this->id_company
            $where_bagian
            $where_area
            $menus->where_runber_clause
            AND k.id_closing ISNULL
        GROUP BY 1
    )
    SELECT
        jsonb_agg(to_char(gs::date, 'dd-mm-yyyy') order by gs) AS date_enabled
    FROM x,
    LATERAL generate_series(d_document_max, d_document_end, INTERVAL '1 day') AS gs
    
    SELECT 
        to_char(MAX(t.$menus->d_document), 'dd-mm-yyyy') AS min_date
    FROM $menus->e_database t
    WHERE $menus->i_status <> '5'
    AND $menus->id_company = $this->id_company
    $where_periode_annual
    $where_bagian
    $where_area
    $menus->where_runber_clause
SQL; */