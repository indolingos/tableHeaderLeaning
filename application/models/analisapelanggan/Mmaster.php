<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $periode)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "SELECT 
                    ROW_NUMBER() OVER() AS no,
                    a.id,
                    a.i_customer,
                    a.e_customer_name,
                    a.e_customer_address, 
                    b.e_city_name,  
                    a.e_customer_phone
                FROM tr_customer a
                INNER JOIN tr_city b ON b.id = a.id_city 
                WHERE a.id_company = '$this->id_company' 
                    AND a.f_status = 't'";

        $datatables->query($sql, false);

        $datatables->add('action', function ($data) use($i_menu, $folder, $periode) {
            $id = trim($data['id']);
            $action = '';

            if (check_role($i_menu, 2)) {
                $action .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$periode\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }

            return $action;
        });
        
        $datatables->hide('id');
        return $datatables->generate();
    }

    public function get_customer($id_customer)
    {
        $sql = "SELECT 
                    b.e_city_name, a.*
                FROM tr_customer a
                INNER JOIN tr_city b ON b.id = a.id_city 
                WHERE a.id = '$id_customer'";

        return $this->db->query($sql);
    }

    public function get_min_max($year, $id_customer) 
    {
        /** nilai total order perbulan  */
        $sql = <<<SQL
                SELECT min(v_bersih) AS min, max(v_bersih) AS max
                FROM (
                    SELECT id_customer, to_char(d_document, 'YYYY-MM'), sum(v_bersih) AS v_bersih
                    FROM tm_nota_penjualan
                    WHERE id_customer = $id_customer
                        AND to_char(d_document, 'YYYY') = '$year'
                        AND  i_status = '6'
                    GROUP BY 1, 2
                    ORDER BY 3 DESC
                ) x
        SQL;
        return $this->db->query($sql);
    }

    public function get_avg($year, $id_customer)
    {
        /** rata-rata pertahun */
        $sql = <<<SQL
                SELECT avg(v_bersih) AS avg
                FROM tm_nota_penjualan 
                WHERE id_customer = $id_customer
                    AND to_char(d_document, 'YYYY') = '$year'
                    AND  i_status = '6'
        SQL;
        return $this->db->query($sql);
    }

    public function get_min_max_nota($year, $id_customer)
    {
        $sql = <<<SQL
                SELECT min(v_bersih) AS min, max(v_bersih) AS max
                FROM (
                    SELECT id_customer, v_bersih
                    FROM tm_nota_penjualan
                    WHERE id_customer = $id_customer
                        AND to_char(d_document, 'YYYY') = '$year'
                        AND  i_status = '6'
                )x
        SQL;

        return $this->db->query($sql);
    }

    public function get_last_order($year, $id_customer)
    {
        $sql = <<<SQL
                    SELECT d_document, v_bersih 
                    FROM tm_nota_penjualan
                    WHERE id_customer = $id_customer 
                        AND to_char(d_document, 'YYYY') = '$year'
                        AND i_status = '6'
                    ORDER BY d_document::date DESC 
                    LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function get_summary_monthly($year, $id_customer)
    {
        // $sql = <<<SQL
        //         SELECT
        //             LPAD(
        //                 EXTRACT(MONTH FROM d_document::DATE)::TEXT, 2, '0'
        //             )
        //             AS month, sum(v_bersih) AS v_bersih
        //         FROM tm_nota_penjualan
        //         WHERE id_customer = $id_customer
        //         AND to_char(d_document, 'YYYY')  = '$year'
        //         GROUP BY 1
        // SQL;

        $sql = <<<SQL
                WITH CTE AS (
                    SELECT 
                        a.id_customer, 
                        LPAD(
                            EXTRACT(MONTH FROM a.d_document::DATE)::TEXT, 2, '0'
                        )
                        AS month, COALESCE(ceil(avg(b.lama_bayar)), 0) lama_bayar
                    FROM tm_nota_penjualan a
                    LEFT JOIN (
                        SELECT a.id_nota, b.d_alokasi, a.d_nota, (b.d_alokasi::DATE - a.d_nota::DATE) lama_bayar
                        FROM tm_alokasi_piutang_item a
                        INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                        WHERE b.i_status = '6' AND b.id_customer = $id_customer
                        GROUP BY 1, 2, 3
                    ) b ON b.id_nota = a.id
                    WHERE a.id_customer = $id_customer
                        AND to_char(a.d_document, 'YYYY') = '$year'
                        AND a.i_status = '6'
                    GROUP BY 1, 2
                ),  nota AS (
                    SELECT
                        LPAD(
                            EXTRACT(MONTH FROM a.d_document::DATE)::TEXT, 2, '0'
                        )
                        AS month, sum(v_bersih) AS v_bersih	 
                    FROM tm_nota_penjualan a
                    WHERE a.id_customer = $id_customer
                    AND to_char(d_document, 'YYYY')  = '$year'
                    GROUP BY 1
                )
                SELECT a.MONTH, a.v_bersih, b.lama_bayar
                FROM nota a
                LEFT JOIN CTE b ON b.MONTH = a.month
        SQL;

        return $this->db->query($sql);
    }

    public function get_lama_bayar($year, $id_customer)
    {
        $sql = <<<SQL
            WITH CTE AS (
                SELECT a.id_customer, to_char(a.d_document, 'YYYY-MM') AS month, COALESCE(ceil(avg(b.lama_bayar)), 0) lama_bayar
                FROM tm_nota_penjualan a
                LEFT JOIN (
                            SELECT a.id_nota, b.d_alokasi, a.d_nota, (b.d_alokasi::DATE - a.d_nota::DATE) lama_bayar
                            FROM tm_alokasi_piutang_item a
                            INNER JOIN tm_alokasi_piutang b ON b.i_alokasi = a.i_alokasi
                            WHERE b.i_status = '6' AND b.id_customer = '$id_customer'
                            GROUP BY 1, 2, 3
                ) b ON b.id_nota = a.id
                WHERE a.id_customer = '$id_customer'
                    AND to_char(a.d_document, 'YYYY') = '$year'
                    AND a.i_status = '6'
                GROUP BY 1, 2
            )
            SELECT min(lama_bayar), max(lama_bayar), COALESCE (CEIL(avg(lama_bayar)), 0) avg
            FROM CTE
        SQL;

        return $this->db->query($sql);
    }

    public function get_cara_bayar($year, $id_customer)
    {
        $sql = <<<SQL
            SELECT a.id_customer, d.e_rv_refference_type_name AS cara_bayar, count(a.id_customer)
            FROM tm_nota_penjualan a
            LEFT JOIN tm_alokasi_piutang_item b ON b.id_nota = a.id
            INNER JOIN tm_alokasi_piutang b1 ON b1.i_alokasi = b.i_alokasi 
            INNER JOIN tm_rv_item c ON c.i_rv_item = b.i_rv_item 
            INNER JOIN public.tr_rv_refference_type d ON d.i_rv_refference_type = c.i_rv_refference_type AND d.i_company = a.id_company 
            WHERE a.id_customer = $id_customer
                AND b1.i_status = '6'
                AND to_char(a.d_document, 'YYYY') = '$year'
                AND a.i_status = '6'
            GROUP BY 1,2
            ORDER BY 3 DESC 
            LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */