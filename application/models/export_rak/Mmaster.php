<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function get_bagian($cari)
    {
        return $this->db->query("SELECT '0' AS id, '-' AS i_bagian, 'SEMUA BAGIAN' AS e_bagian_name
                                UNION ALL
                                SELECT DISTINCT a.id, a.i_bagian, a.e_bagian_name
                                FROM tr_bagian a
                                INNER JOIN tr_departement_cover b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company)
                                WHERE a.id_company = '12' 
                                AND a.f_status = TRUE
                                AND a.i_type = '04'
                                AND b.username = '$this->username'
                                AND e_bagian_name ILIKE '%$cari%'
        ");
    }

    public function get_zona($cari, $i_bagian)
    {
        if ($i_bagian == '0') {
            $sql = "SELECT 0 AS id, '-' AS i_zona, 'Semua Zona' AS e_zona_name
                    UNION ALL
                    SELECT a.id, a.i_zona, concat(a.e_zona_name, ' - ', initcap(b.e_bagian_name)) AS bagian
                    FROM tr_bagian_zona a
                    INNER JOIN tr_bagian b ON a.id_bagian = b.id
                    WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE AND (a.e_zona_name ILIKE '%$cari%' OR b.e_bagian_name ILIKE '%$cari%')";
        } else {
            $sql = "SELECT 0 AS id, '-' AS i_zona, 'Semua Zona' AS e_zona_name
                    UNION ALL
                    SELECT a.id, a.i_zona, concat(a.e_zona_name, ' - ', initcap(b.e_bagian_name)) AS bagian
                    FROM tr_bagian_zona a
                    INNER JOIN tr_bagian b ON a.id_bagian = b.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.f_status = TRUE
                    AND a.id_bagian = '$i_bagian'
                    AND (a.e_zona_name ILIKE '%$cari%' OR b.e_bagian_name ILIKE '%$cari%')";
        }

        return $this->db->query($sql);
    }

    public function get_lorong($cari, $i_zona)
    {
        if ($i_zona == '0') {
            $sql = "SELECT 0 AS id, '-' AS i_lorong, 'Semua Lorong' AS e_lorong_name
                    UNION ALL
                    SELECT a.id, a.i_lorong, concat(a.e_lorong_name, ' - (', b.e_zona_name, ')') AS e_zona_name 
                    FROM tr_bagian_lorong a
                    INNER JOIN tr_bagian_zona b ON a.id_zona = b.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.e_lorong_name ILIKE '%$cari%'
                    AND a.f_status = TRUE";
        } else {
            $sql = "SELECT 0 AS id, '-' AS i_lorong, 'Semua Lorong' AS e_lorong_name
                    UNION ALL
                    SELECT a.id, a.i_lorong, concat(a.e_lorong_name, ' - (', b.e_zona_name, ')') AS e_zona_name 
                    FROM tr_bagian_lorong a
                    INNER JOIN tr_bagian_zona b ON a.id_zona = b.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.e_lorong_name ILIKE '%$cari%'
                    AND a.id_zona = '$i_zona'
                    AND a.f_status = TRUE";
        }
        return $this->db->query($sql);
    }

    public function get_rak($cari, $i_lorong)
    {
        if ($i_lorong == '0') {
            $sql = "SELECT 0 AS id, '-' AS i_rak, 'Semua Rak' AS e_rak_name
                    UNION ALL
                    SELECT a.id, a.i_rak, concat(a.e_rak_name, ' - (', b.e_lorong_name, ' - ', c.e_zona_name, ')') AS e_rak_name
                    FROM tr_bagian_rak a
                    INNER JOIN tr_bagian_lorong b ON a.id_lorong = b.id
                    INNER JOIN tr_bagian_zona c ON b.id_zona = c.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.e_rak_name ILIKE '%$cari%'
                    AND a.f_status = TRUE";
        } else {
            $sql = "SELECT 0 AS id, '-' AS i_rak, 'Semua Rak' AS e_rak_name
                    UNION ALL
                    SELECT a.id, a.i_rak, concat(a.e_rak_name, ' - (', b.e_lorong_name, ' - ', c.e_zona_name, ')') AS e_rak_name
                    FROM tr_bagian_rak a
                    INNER JOIN tr_bagian_lorong b ON a.id_lorong = b.id
                    INNER JOIN tr_bagian_zona c ON b.id_zona = c.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.e_rak_name ILIKE '%$cari%'
                    AND a.id_lorong = '$i_lorong'
                    AND a.f_status = TRUE";
        }
        return $this->db->query($sql);
    }

    public function get_tingkat_rak($cari, $i_rak)
    {
        if ($i_rak == '0') {
            $sql = "SELECT 0 AS id, '-' AS i_tingkat_rak, 'Semua Tingkat Rak' AS e_tingkat_rak_name
                    UNION ALL
                    SELECT a.id, a.i_tingkat_rak, concat(a.e_tingkat_rak_name, ' - (', b.e_rak_name, ' - ', c.e_lorong_name, ' - ', d.e_zona_name, ')') AS e_tingkat_rak_name
                    FROM tr_bagian_tingkat_rak a
                    INNER JOIN tr_bagian_rak b ON a.id_rak = b.id
                    INNER JOIN tr_bagian_lorong c ON b.id_lorong = c.id
                    INNER JOIN tr_bagian_zona d ON c.id_zona = d.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.e_tingkat_rak_name ILIKE '%$cari%'
                    AND a.f_status = TRUE";
        } else {
            $sql = "SELECT 0 AS id, '-' AS i_tingkat_rak, 'Semua Tingkat Rak' AS e_tingkat_rak_name
                    UNION ALL
                    SELECT a.id, a.i_tingkat_rak, concat(a.e_tingkat_rak_name, ' - (', b.e_rak_name, ' - ', c.e_lorong_name, ' - ', d.e_zona_name, ')') AS e_tingkat_rak_name
                    FROM tr_bagian_tingkat_rak a
                    INNER JOIN tr_bagian_rak b ON a.id_rak = b.id
                    INNER JOIN tr_bagian_lorong c ON b.id_lorong = c.id
                    INNER JOIN tr_bagian_zona d ON c.id_zona = d.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.id_rak = '$i_rak'
                    AND a.e_tingkat_rak_name ILIKE '%$cari%'
                    AND a.f_status = TRUE";
        }
        return $this->db->query($sql);
    }

    public function get_produk($cari)
    {
        return $this->db->query("SELECT id, i_product_base, concat(i_product_base, ' - ', e_product_basename) AS e_product_basename
                                FROM tr_product_base
                                WHERE id_company = '$this->id_company'
                                AND (i_product_base ILIKE '%$cari%' OR e_product_basename ILIKE '%$cari%')");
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

    public function data($search, $offset, $limit, $laporan, $i_bagian, $i_zona, $i_lorong, $i_rak, $i_tingkat_rak, $i_product, $no_limit = true)
    {
        $where_bagian = '';
        if ($i_bagian != '0') {
            $where_bagian = " AND b.id_bagian = $i_bagian";
        }

        $where_zona = '';
        if ($i_zona != '0') {
            $where_zona = " AND b.id_zona = $i_zona";
        }

        $where_lorong = '';
        if ($i_lorong != '0') {
            $where_lorong = " AND b.id_lorong = $i_lorong";
        }

        $where_rak = '';
        if ($i_rak != '0') {
            $where_rak = " AND b.id_rak = $i_rak";
        }

        $where_tingkat_rak = '';
        if ($i_tingkat_rak != '0') {
            $where_tingkat_rak = " AND b.id_tingkat_rak = $i_tingkat_rak";
        }

        $where_product = '';
        if ($i_product != '0') {
            $where_product = " AND e.i_product_base = '$i_product'";
        }

        $like = '';
        if (strlen($search) > 0) {
            $like = "AND (
                b.e_bagian_name ILIKE '%$search%' OR 
                b.e_zona_name ILIKE '%$search%' OR 
                e.i_product_base ILIKE '%$search%' OR
                e.e_product_basename ILIKE '%$search%'
            ) ";
        }
        
        
        if ($laporan == 'export_barang_rak') {
            $sql = "WITH cte as (
                SELECT distinct on (a.i_rfid) a.i_rfid, id_bagian, b.e_bagian_name AS bagian, CONCAT(b.i_zona, ' - ', b.e_zona_name) AS zona,
                CONCAT(b.i_lorong, ' - ', b.e_lorong_name) AS lorong, b.e_rak_name AS bagian_rak,
                b.e_tingkat_rak_name AS tingkat_rak,  e.i_product_base,e.e_product_basename,
                f.e_color_name AS color, g.e_size_name
                FROM tm_rak_trans a
                INNER JOIN vw_bagian b ON a.id_tingkat_rak = b.id_tingkat_rak
                INNER JOIN tr_rfid_mapping_item c ON a.i_rfid = c.i_rfid 
                INNER JOIN tr_rfid_mapping d ON c.id_rfid_mapping = d.id
                INNER JOIN tr_product_base e ON d.id_product_base = e.id
                INNER JOIN tr_color f ON (e.i_color = f.i_color AND e.id_company = f.id_company)
                INNER JOIN tr_size g ON e.id_size = g.id
                where a.id is not null
                AND b.id_company = '$this->id_company'
                $where_bagian
                $where_zona
                $where_lorong
                $where_rak
                $where_tingkat_rak
                $where_product
                $like
                order by a.i_rfid, a.d_trans desc
            ), base as (
                select e_table, id_document, i_rfid 
                from tm_document_rfid where e_table in ('tm_retur_produksi_gdjd', 'tm_masuk_gudang_jadi', 'tm_sj', 'tm_sjp', 'tm_sjp_receive', 'tm_bbm_retur', 'tm_pb', 'tm_pb_receive')
                and i_rfid in (select i_rfid from cte)
            ), unions as (
                select distinct on (id_bagian, i_rfid) id_bagian, i_rfid, f_out from (
                    select c.id as id_bagian, a.i_rfid, b.d_document, d_scan, false as f_out from base a
                    inner join tm_bbm_retur b on (a.id_document = b.id)
                    inner join tr_bagian c on (b.id_company = c.id_company and b.i_bagian = c.i_bagian )
                    where a.e_table = 'tm_bbm_retur' and i_status in ('16', '6')
                    union all
                    select b.id_bagian_receive as id_bagian, a.i_rfid, b.d_receive as d_document, d_scan_receive as d_scan, false as f_out from base a
                    inner join tm_pb b on (a.id_document = b.id)
                    where a.e_table = 'tm_pb_receive' and i_status_receive in ('16', '6')
                    union all
                    select b.id_bagian, a.i_rfid, b.d_document, d_scan, true as f_out from base a
                    inner join tm_pb b on (a.id_document = b.id)
                    where a.e_table = 'tm_pb' and i_status in ('16', '6')
                    union all
                    select c.id_bagian, a.i_rfid, b.d_receive as d_document, d_scan_receive as d_scan, false as f_out from base a
                    inner join tm_sjp b on (a.id_document = b.id)
                    inner join tm_spmb c on (b.id_document_reff = c.id)
                    where a.e_table = 'tm_sjp_receive' and i_status_receive in ('16', '6')
                    union all
                    select b.id_bagian, a.i_rfid, b.d_document, d_scan, true as f_out from base a
                    inner join tm_sjp b on (a.id_document = b.id)
                    where a.e_table = 'tm_sjp' and i_status in ('16', '6')
                    union all
                    select c.id as id_bagian, a.i_rfid, b.d_document, d_scan, false as f_out from base a
                    inner join tm_masuk_gudang_jadi b on (a.id_document = b.id)
                    inner join tr_bagian c on (b.id_company = c.id_company and b.i_bagian = c.i_bagian )
                    where a.e_table = 'tm_masuk_gudang_jadi' and i_status in ('16', '6')	
                    union all
                    select c.id as id_bagian, a.i_rfid, b.d_document, d_scan, true as f_out from base a
                    inner join tm_retur_produksi_gdjd b on (a.id_document = b.id)
                    inner join tr_bagian c on (b.id_company = c.id_company and b.i_bagian = c.i_bagian )
                    where a.e_table = 'tm_retur_produksi_gdjd' and i_status in ('16', '6')
                    union all 
                    select c.id as id_bagian, a.i_rfid, b.d_document, d_scan, true as f_out from base a
                    inner join tm_sj b on (a.id_document = b.id)
                    inner join tr_bagian c on (b.id_company = c.id_company and b.i_bagian = c.i_bagian )
                    where a.e_table = 'tm_sj' and i_status in ('16', '6')
                ) as x
                order by id_bagian, i_rfid, d_document desc, d_scan desc
            )
            select a.id_bagian, bagian, zona, lorong, bagian_rak, tingkat_rak, 
            i_product_base, e_product_basename, color, e_size_name, count(*) as n_qty from cte a
            left join unions b on (a.id_bagian = b.id_bagian and a.i_rfid = b.i_rfid)
            ,lateral ( select coalesce(b.f_out, false) as f_out) as l1
            where l1.f_out = false
            group by 1,2,3,4,5,6,7,8,9,10";
            
            return $this->db->query($sql);
        } 
    }

}