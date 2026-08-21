<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $periode)
    {
        $id_company = $this->id_company;
        $_periode = str_replace("-", "", $periode);
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
                    /** cari summary bayar/telat bayar dari periode tertentu */
                    WITH CTE AS (
                                SELECT d.i_area, f_telat, sum(a.v_jumlah) AS v_jumlah
                                FROM tm_alokasi_piutang_item a
                                INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi 
                                INNER JOIN tr_customer c ON c.id = b.id_customer 
                                INNER JOIN tr_area d ON d.id = c.id_area
                                INNER JOIN tm_nota_penjualan e ON e.id = a.id_nota,
                                    LATERAL (SELECT (d_alokasi > e.d_jatuh_tempo)::bool AS f_telat) AS q_telat
                                WHERE b.i_status = '6'
                                    AND to_char(b.d_alokasi, 'YYYYMM') = '$_periode'
                                    AND to_char(e.d_jatuh_tempo, 'YYYYMM') <= '$_periode'
                                    AND b.id_company = $id_company
                                GROUP BY 1,2
                    )
                    SELECT a.id AS id_area, a.e_area, 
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
                                SELECT c.i_area, sum(a.v_sisa) AS v_target
                                FROM tm_nota_penjualan a  
                                INNER JOIN tr_customer b ON b.id = a.id_customer
                                INNER JOIN tr_area c ON c.id = b.id_area
                                WHERE i_status = '6'
                                    AND to_char(d_jatuh_tempo, 'YYYYMM') <= '$_periode'
                                    AND a.id_company = $id_company
                                GROUP BY 1
                    ) b ON b.i_area = a.i_area
                    LEFT JOIN CTE c ON c.i_area = a.i_area AND c.f_telat = 'f'
                    LEFT JOIN CTE d ON d.i_area = a.i_area AND d.f_telat = 't'
                    LEFT JOIN (
                        SELECT id_area, sum(v_target) AS v_target
                        FROM tm_target_collection 
                        WHERE id_company = $id_company AND e_periode = '$_periode'
                        GROUP BY 1
                    ) t ON t.id_area = a.id,
                    LATERAL (SELECT (COALESCE (c.v_jumlah, 0)/NULLIF(b.v_target, 0)* 100) AS n_persen) persen_bayar,
                    LATERAL (SELECT (COALESCE (d.v_jumlah, 0)/NULLIF(b.v_target, 0)* 100) AS n_persen) persen_bayar_telat,
                    LATERAL (SELECT (COALESCE (c.v_jumlah,0)) + COALESCE (d.v_jumlah, 0) AS v_total) q_total,
                    LATERAL (SELECT (COALESCE (v_total/NULLIF(b.v_target, 0)* 100)) n_persen) persen_total
                    WHERE f_status = 't'
                        AND '$id_company' = any(id_company)
                    ORDER BY 2 ASC 
        SQL;

        $datatables->query($sql, false);

        $datatables->edit('v_target', function($data) {
            return number_format($data['v_target'], 0, ".", ",");
        });
        $datatables->edit('v_belum_bayar', function($data) {
            return number_format($data['v_belum_bayar'], 0, ".", ",");
        });
        $datatables->edit('v_bayar', function($data) {
            return number_format($data['v_bayar'], 0, ".", ",");
        });
        $datatables->edit('v_bayar_telat', function($data) {
            return number_format($data['v_bayar_telat'], 0, ".", ",");
        });
        $datatables->edit('v_total', function($data) {
            return number_format($data['v_total'], 0, ".", ",");
        });
        $datatables->edit('n_persen_bayar', function($data) {
            return number_format($data['n_persen_bayar'], 2, ".", ",");
        });
        $datatables->edit('n_persen_bayar_telat', function($data) {
            return number_format($data['n_persen_bayar_telat'], 2, ".", ",");
        });
        $datatables->edit('n_persen_total', function($data) {
            return number_format($data['n_persen_total'], 2, ".", ",");
        });

        $datatables->add('action', function ($data) use($folder, $periode) {
            $id_area = trim($data['id_area']);

            $action = '';
            $action .= "<a href=\"#\" title='Detail Per Nota' onclick='show(\"$folder/cform/view/$id_area/$periode/nota\",\"#main\"); return false;'><i class='ti-folder text-success mr-3 fa-lg'></i></a>";
            $action .= "<a href=\"#\" title='Detail Per Sales' onclick='show(\"$folder/cform/view/$id_area/$periode/sales\",\"#main\"); return false;'><i class='ti-user text-success mr-3 fa-lg'></i></a>";
            
            return $action;
        });
        
        
        return $datatables->generate();
    }

    public function get_detail_collection_by_nota($id_area, $periode)
    {
        $id_company = $this->id_company;
        $_periode = str_replace("-", "", $periode);
        $sql = <<<SQL
                /** target collection by area by nota */
                WITH CTE AS (			
                            SELECT d.i_area, c.e_customer_name, a.d_nota, e.id AS id_nota, e.i_document, f_telat, sum(a.v_jumlah) AS v_jumlah
                            FROM tm_alokasi_piutang_item a
                            INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi 
                            INNER JOIN tr_customer c ON c.id = b.id_customer 
                            INNER JOIN tr_area d ON d.id = c.id_area
                            INNER JOIN tm_nota_penjualan e ON e.id = a.id_nota,
                                LATERAL (SELECT (b.d_alokasi > e.d_jatuh_tempo)::bool AS f_telat) AS q_telat
                            WHERE b.i_status = '6'
                                AND to_char(b.d_alokasi, 'YYYYMM') = '$_periode'
                                AND to_char(e.d_jatuh_tempo, 'YYYYMM') <= '$_periode'
                                AND b.id_company = $id_company
                                AND d.id = $id_area
                            GROUP BY 1,2,3,4,5,6
                )
                SELECT a.i_area, a.e_area, 
                        b.e_customer_name,
                        b.d_document,
                        b.i_document,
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
                            SELECT c.id AS id_area, b.e_customer_name, a.d_document, a.i_document, a.id AS id_nota, sum(a.v_sisa) AS v_target
                            FROM tm_nota_penjualan a  
                            INNER JOIN tr_customer b ON b.id = a.id_customer 
                            INNER JOIN tr_area c ON c.id = b.id_area
                            WHERE a.i_status = '6'
                                AND to_char(d_jatuh_tempo, 'YYYYMM') <= '$_periode'
                                AND a.id_company = $id_company
                                AND c.id = $id_area
                            GROUP BY 1, 2, 3, 4, 5	
                ) b ON b.id_area = a.id 
                LEFT JOIN tm_target_collection t ON t.id_area = b.id_area AND t.id_nota = b.id_nota AND t.e_periode = '$_periode'
                LEFT JOIN CTE c ON c.i_area = a.i_area AND c.f_telat = 'f' AND c.id_nota = b.id_nota AND c.e_customer_name = b.e_customer_name
                LEFT JOIN CTE d ON d.i_area = a.i_area AND d.f_telat = 't' AND d.id_nota = b.id_nota AND d.e_customer_name = b.e_customer_name,
                LATERAL (SELECT (COALESCE (c.v_jumlah,0)) + COALESCE (d.v_jumlah, 0) AS v_total) q_total,
                LATERAL (SELECT (COALESCE (c.v_jumlah, 0)/NULLIF(b.v_target+v_total, 0)* 100) AS n_persen) persen_bayar,
                LATERAL (SELECT (COALESCE (d.v_jumlah, 0)/NULLIF(b.v_target+v_total, 0)* 100) AS n_persen) persen_bayar_telat,
                LATERAL (SELECT (COALESCE (v_total/NULLIF(b.v_target+v_total, 0)* 100)) n_persen) persen_total
                WHERE f_status = 't'
                    AND a.id = $id_area
                ORDER BY 2 ASC 
        SQL;

        $datatables = new Datatables(new CodeigniterAdapter);

        $datatables->query($sql, false);

        $datatables->edit('v_target', function($data) {
            return number_format($data['v_target'], 0, ".", ",");
        });
        $datatables->edit('v_belum_bayar', function($data) {
            return number_format($data['v_belum_bayar'], 0, ".", ",");
        });
        $datatables->edit('v_bayar', function($data) {
            return number_format($data['v_bayar'], 0, ".", ",");
        });
        $datatables->edit('v_bayar_telat', function($data) {
            return number_format($data['v_bayar_telat'], 0, ".", ",");
        });
        $datatables->edit('v_total', function($data) {
            return number_format($data['v_total'], 0, ".", ",");
        });
        $datatables->edit('n_persen_bayar', function($data) {
            return number_format($data['n_persen_bayar'], 2, ".", ",");
        });
        $datatables->edit('n_persen_bayar_telat', function($data) {
            return number_format($data['n_persen_bayar_telat'], 2, ".", ",");
        });
        $datatables->edit('n_persen_total', function($data) {
            return number_format($data['n_persen_total'], 2, ".", ",");
        });        
        
        return $datatables->generate();
    }

    public function get_detail_collection_by_sales($id_area, $periode)
    {
        $id_company = $this->id_company;
        $_periode = str_replace("-", "", $periode);

        $sql = <<<SQL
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
                ORDER BY 2 ASC 
        SQL;

        $datatables = new Datatables(new CodeigniterAdapter);

        $datatables->query($sql, false);

        $datatables->edit('v_target', function($data) {
            return number_format($data['v_target'], 0, ".", ",");
        });
        $datatables->edit('v_belum_bayar', function($data) {
            return number_format($data['v_belum_bayar'], 0, ".", ",");
        });
        $datatables->edit('v_bayar', function($data) {
            return number_format($data['v_bayar'], 0, ".", ",");
        });
        $datatables->edit('v_bayar_telat', function($data) {
            return number_format($data['v_bayar_telat'], 0, ".", ",");
        });
        $datatables->edit('v_total', function($data) {
            return number_format($data['v_total'], 0, ".", ",");
        });
        $datatables->edit('n_persen_bayar', function($data) {
            return number_format($data['n_persen_bayar'], 2, ".", ",");
        });
        $datatables->edit('n_persen_bayar_telat', function($data) {
            return number_format($data['n_persen_bayar_telat'], 2, ".", ",");
        });
        $datatables->edit('n_persen_total', function($data) {
            return number_format($data['n_persen_total'], 2, ".", ",");
        });        
        
        return $datatables->generate();
    }

}
/* End of file Mmaster.php */