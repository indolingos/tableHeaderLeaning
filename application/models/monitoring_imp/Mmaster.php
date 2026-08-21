<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Mmaster extends CI_Model
{

    public function data($dfrom, $dto)
    {
        $date_from = formatYmd($dfrom);
        $date_to = formatYmd($dto);
        $periode_from = formatYm($date_from);
        $periode_to = formatYm($date_to);
        $sql_based = <<<SQL
            SELECT DISTINCT
                i_menu, e_menu, i_parent, e_folder, e_database,
                column_detail->>'id' as detail_id,
                column_detail->>'id_company' as detail_id_company,
                column_detail->>'d_document' as detail_d_document,
                column_detail->>'i_status' as detail_i_status,
                column_detail->>'referensi_menu' as detail_referensi_menu,
                e_date_type
            FROM public.tm_menu
            WHERE f_status = TRUE AND e_database IS NOT NULL AND column_detail IS NOT NULL AND column_detail->>'id_company' <> ''
        SQL;

        /* var_dump($sql_based);
        die; */
        $sql_base_menu = $sql_based;
        $sql_based = $this->db->query($sql_based);
        $sql_parts = [];
        if ($sql_based->num_rows() > 0) {
            foreach ($sql_based->result() as $row) {
                $where_date = '';
                if ($row->e_date_type == 'date') {
                    $where_date = "AND a.$row->detail_d_document BETWEEN '$date_from' AND '$date_to'";
                } elseif ($row->e_date_type == 'periode') {
                    $where_date = "AND a.$row->detail_d_document BETWEEN '$periode_from' AND '$periode_to'";
                }
                $sql_parts[] =
                    "SELECT * FROM (
                        SELECT '$row->detail_id' AS e_menu, '$row->e_folder' AS e_folder, '$row->detail_referensi_menu' AS detail_referensi_menu, count($row->detail_id) AS total
                        FROM $row->e_database a
                        WHERE a.$row->detail_id_company = '$this->id_company'
                        $where_date
                    ) foo WHERE total > 0
                ";
            }
        }

        // Jika lebih dari 1 query → UNION
        if (count($sql_parts) > 1) {
            $sql = implode(" UNION ALL ", $sql_parts);
        } else {
            $sql = $sql_parts[0] ?? null;
        }

        $sql_full = <<<SQL
            WITH CTE AS (
                $sql_base_menu
            )
            SELECT (SELECT count(*) FROM CTE) AS all_module, count(*) AS use_module, (SELECT count(*) FROM CTE) - count(*) AS unused_module, sum(total) AS total_document
            FROM (
                $sql
            ) AS subquery
        SQL;

        /* var_dump($sql_full);
        die; */

        if ($sql_full) {
            $result = $this->db->query($sql_full);
        } else {
            $result = false;
        }
        return $result;
    }

    public function data_table($dfrom, $dto)
    {
        $date_from = formatYmd($dfrom);
        $date_to = formatYmd($dto);
        $periode_from = formatYm($date_from);
        $periode_to = formatYm($date_to);
        $sql_based = <<<SQL
            SELECT DISTINCT
                i_menu, e_menu, i_parent, e_folder, e_database,
                column_detail->>'id' as detail_id,
                column_detail->>'id_company' as detail_id_company,
                column_detail->>'d_document' as detail_d_document,
                column_detail->>'i_status' as detail_i_status,
                column_detail->>'referensi_menu' as detail_referensi_menu,
                column_detail->>'d_entry' as d_entry,
                e_date_type,
                b.e_closing_transaction_name AS e_module
            FROM public.tm_menu a
            LEFT JOIN tr_closing_transaction b ON (b.id = a.id_closing_transaction)
            WHERE f_status = TRUE AND e_database IS NOT NULL AND column_detail IS NOT NULL AND column_detail->>'id_company' <> ''
        SQL;

        $sql_base_menu = $sql_based;
        $sql_based = $this->db->query($sql_based);
        $sql_parts = [];
        if ($sql_based->num_rows() > 0) {
            foreach ($sql_based->result() as $row) {
                $where_date = '';
                if ($row->e_date_type == 'date') {
                    $where_date = "AND a.$row->detail_d_document BETWEEN '$date_from' AND '$date_to'";
                } elseif ($row->e_date_type == 'periode') {
                    $where_date = "AND a.$row->detail_d_document BETWEEN '$periode_from' AND '$periode_to'";
                }

                if ($row->d_entry == '') {
                    $row->d_entry = 'd_entry';
                }

                $sql_parts[] =
                    "SELECT * FROM (
                        SELECT '$row->e_menu' AS e_menu, '$row->e_folder' AS e_folder, '$row->detail_referensi_menu' AS detail_referensi_menu, count($row->detail_id) AS total, max(a.$row->d_entry) AS last_input, '$row->e_module' AS e_module
                        FROM $row->e_database a
                        WHERE a.$row->detail_id_company = '$this->id_company'
                        $where_date
                    ) foo
                ";
            }
        }

        // Jika lebih dari 1 query → UNION
        if (count($sql_parts) > 1) {
            $sql = implode(" UNION ALL ", $sql_parts);
        } else {
            $sql = $sql_parts[0] ?? null;
        }

        if ($sql) {
            $result = $this->db->query($sql);
        } else {
            $result = false;
        }
        return $result;
    }
}

/* End of file Mmaster.php */
