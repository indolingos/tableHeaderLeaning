<?php

use Restserver\Libraries\REST_Controller;

defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Crontab extends REST_Controller
{

    public function __construct()
    {
        // Construct the parent class
        parent::__construct();
        $this->db->query("SET search_path TO produksi");
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        date_default_timezone_set('Asia/Jakarta');
        $this->api_key = 'c3bb2d80-0bd4-4e0a-9f7d-54e3e07f15e1';
        /* $this->load->library('upload');
        $this->load->database('rest_database_group', TRUE); */
        $this->api_key = 'c3bb2d80-0bd4-4e0a-9f7d-54e3e07f15e1';
    }

    public function index_get()
    {
        echo 'HAI CRONTAB';
    }

    private function get_company()
    {
        return $this->db->query("SELECT id, short, name FROM public.company where f_status = 't'", false);
    }

    private function get_coa_kasbank($id_company)
    {
        /* return $this->db->query(
            "SELECT b.i_coa
            from public.tr_rv_type a
            inner join produksi.tr_coa b on b.i_coa_ledger = a.i_coa_group
            where a.i_company = $id_company and a.f_rv_type_active = 't'"
        , false); */

        return $this->db->query(
            "SELECT b.i_coa 
            FROM produksi.tr_bank_coa a
            INNER JOIN produksi.tr_coa b ON (b.id = a.id_coa)
            WHERE a.id_company = $id_company AND a.f_status = TRUE 
            AND current_date BETWEEN a.d_berlaku_awal AND a.d_berlaku_akhir",
            false
        );
    }

    private function get_bagian_kasbank($id_company)
    {
        return $this->db->query(
            "SELECT a.i_bagian
            from produksi.tr_bagian a
            where a.id_company = $id_company and f_status = 't' and i_type = '13'
            limit 1",
            false
        );
    }


    private function get_bagian_based_by_type($id_company, $i_type_where = '')
    {
        return $this->db->query("SELECT id, i_bagian, e_bagian_name, i_type FROM produksi.tr_bagian WHERE id_company = $id_company AND f_status = TRUE $i_type_where");
    }

    private function get_supplier($id_company)
    {
        return $this->db->query("SELECT id, i_supplier, e_supplier_name FROM produksi.tr_supplier WHERE id_company = $id_company AND f_status = TRUE");
    }

    public function closing_saldo_awal_get()
    {
        $periode_before = date('Ym', strtotime('-1 month'));
        $date_awal_before = date('Y-m-01', strtotime('-1 month'));
        $date_akhir_before = date('Y-m-t', strtotime('-1 month'));

        $periode_current = date('Ym');
        $date_awal_current = date('Y-m-01');
        $date_akhir_current = date('Y-m-t');

        $this->db->trans_begin();

        $company = $this->get_company();

        if ($company->num_rows() > 0) {
            foreach ($company->result() as $c) {
                /* Closing Saldo Awal Kas/Bank */
                $this->closing_saldo_awal_kas_bank($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Kas/Bank */

                /* Closing Saldo Awal Gudang Jadi */
                $this->closing_saldo_awal_gudang_jadi($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Gudang Jadi */

                /* Closing Saldo Awal Gudang Bahan Baku Pembantu */
                $this->closing_saldo_awal_gudang_bahan_baku_pembantu($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Gudang Bahan Baku Pembantu */

                /* Closing Saldo Awal Produksi Packing */
                $this->closing_saldo_awal_produksi_packing($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Produksi Packing */

                /* Closing Saldo Awal Produksi Finishing */
                $this->closing_saldo_awal_produksi_finishing($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Produksi Finishing */

                /* Closing Saldo Awal Produksi Jahit */
                $this->closing_saldo_awal_produksi_jahit($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Produksi Jahit */

                /* Closing Saldo Awal Produksi Warping */
                /* Belum Ada */
                /* End Closing Saldo Awal Produksi Warping */

                /* Closing Saldo Awal Produksi Kniting */
                /* Belum Ada */
                /* End Closing Saldo Awal Produksi Kniting */

                /* Closing Saldo Awal Produksi Grey */
                /* Belum Ada */
                /* End Closing Saldo Awal Produksi Grey */

                /* Closing Saldo Awal Produksi PPIC */
                /* Belum Ada */
                /* End Closing Saldo Awal Produksi PPIC */

                /* Closing Saldo Awal Produksi Cutting */
                /* Belum Ada */
                /* End Closing Saldo Awal Produksi Cutting */

                /* Closing Saldo Awal Produksi Pengadaan */
                $this->closing_saldo_awal_produksi_pengadaan($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Produksi Pengadaan */

                /* Closing Saldo Awal Produksi Pengesetan */
                $this->closing_saldo_awal_produksi_pengesetan($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Produksi Pengesetan */

                /* Closing Saldo Awal AP */
                $this->closing_saldo_awal_ap($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal AP */

                /* Closing Saldo Awal AR */
                $this->closing_saldo_awal_ar($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal AR */

                /* Closing Saldo Awal Jasa */
                $this->closing_saldo_awal_jasa($c->id, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current);
                /* End Closing Saldo Awal Jasa */
            }
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->response([
                'status' => false,
                'message' => 'Pemindahan Semua Saldo Awal Periode ' . $periode_before . ' ke Periode ' . $periode_current . ' Gagal',
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Pemindahan Semua Saldo Awal Periode ' . $periode_before . ' ke Periode ' . $periode_current . ' Berhasil');
            $this->response([
                'status' => true,
                'message' => 'Pemindahan Semua Saldo Awal Periode ' . $periode_before . ' ke Periode ' . $periode_current . ' Berhasil',
            ], REST_Controller::HTTP_OK);
        }
    }

    private function closing_saldo_awal_kas_bank($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $bagian = $this->get_bagian_kasbank($id_company);
        $coa = $this->get_coa_kasbank($id_company);

        if ($coa->num_rows() > 0 && $bagian->num_rows() > 0) {
            $i_bagian = $bagian->row()->i_bagian;
            foreach ($coa->result() as $key) {
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_coa WHERE e_mutasi_periode = '$periode_current' and id_company = $id_company and i_bagian = '$i_bagian' and i_coa = '$key->i_coa'
                                ", false);
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_coa (id_company, i_bagian, e_mutasi_periode, i_coa, n_saldo_awal)
                        select $id_company, '$i_bagian', '$periode_current', i_coa, n_saldo_akhir from produksi.f_mutasi_coa($id_company, '$i_bagian', '$periode_before', '$key->i_coa', '9999-01-01', '9999-12-31', '$date_awal_before', '$date_akhir_before') ;", false);
            }
        }
    }

    private function closing_saldo_awal_gudang_jadi($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $ibagian = $this->get_bagian_based_by_type($id_company, "AND i_type IN ('04')");

        if ($ibagian->num_rows() > 0) {
            foreach ($ibagian->result() as $row) {
                /*----------  Mutasi Gudang Jadi  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_base_jadi WHERE id_company = $id_company AND e_mutasi_periode = '$periode_current' AND i_bagian='$row->i_bagian'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_jadi (id_company, i_bagian, e_mutasi_periode, i_product_base, n_saldo_awal, id_product_base, n_saldo_awal_repair, n_saldo_awal_gradeb)
                    SELECT a.id_company, '$row->i_bagian', '$periode_current', b.i_product_base, a.n_saldo_akhir, a.id_product_base, 0, a.n_saldo_akhir_gradeb 
                    FROM produksi.f_mutasi_stock_gudang_jadi ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') a
                    INNER JOIN produksi.tr_product_base b ON (b.id = a.id_product_base)
                    WHERE a.n_saldo_akhir >= 0
                ");
            }
        }
    }

    private function closing_saldo_awal_gudang_bahan_baku_pembantu($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $ibagian = $this->get_bagian_based_by_type($id_company, "AND i_type IN ('02','03','01','27','35','19','23','09')");

        if ($ibagian->num_rows() > 0) {
            foreach ($ibagian->result() as $row) {
                /*----------  Mutasi Material  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_base_material WHERE id_company = $id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$periode_current'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)
                    SELECT a.id_company, '$row->i_bagian', '$periode_current', b.i_material, a.n_saldo_akhir, a.id_material
                    FROM produksi.f_mutasi_material_git ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian', '6', '') a
                    INNER JOIN produksi.tr_material b ON (b.id = a.id_material)
                    WHERE a.n_saldo_akhir >= 0
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                ");
                if (in_array($row->i_type, ['01', '02', '03'])) {
                    /*----------  Update Harga Saldo Awal Material  ----------*/
                    $this->db->query("UPDATE produksi.tm_mutasi_saldoawal_base_material AS query
                        SET v_price = subquery.v_price
                        FROM (SELECT id_material, v_price
                            FROM produksi.f_mutasi_material_rp_hitung($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') 
                        ) AS subquery
                        WHERE query.id_material = subquery.id_material AND query.e_mutasi_periode = '$periode_current' AND query.i_bagian = '$row->i_bagian' ;
                    ");
                }
            }
        }
    }

    private function closing_saldo_awal_produksi_packing($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $ibagian = $this->get_bagian_based_by_type($id_company, "AND i_type in ('12')");
        /* $isupplier = $this->get_supplier($id_company); */

        if ($ibagian->num_rows() > 0 /* || $isupplier->num_rows() > 0 */) {
            foreach ($ibagian->result() as $row) {
                /* i_type for closing production : ['07','08','26','09','10','12','23'] */
                /**
                 * '07' => Cutting (Query update stok blm ada),
                 * '08' => Pengesettan,
                 * '09' => Pengadaan,
                 * '10' => Unit Jahit,
                 * '12' => Unit Packing,
                 * '23' => WIP,
                 * '26' => Mesin Warping (Query upadte stok blm ada)
                 */
                /*----------  Mutasi Packing  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_base_unitpacking WHERE id_company = $id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$periode_current'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_unitpacking (id_company, i_bagian, e_mutasi_periode, n_saldo_awal, id_product_base, n_saldo_awal_repair)
                    SELECT id_company, '$row->i_bagian',  '$periode_current',  n_saldo_akhir,  id_product_base, n_saldo_akhir_repair
                    FROM produksi.f_mutasi_stock_packing ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian')
                    WHERE (n_saldo_akhir >= 0 OR n_saldo_akhir_repair >= 0) 
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_base) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal, n_saldo_awal_repair = EXCLUDED.n_saldo_awal_repair
                ");
            }

            /* Mutasi Unit Jahit External */
            /* foreach($isupplier->result() as $row) { */
            $sql = <<<SQL
                    WITH detele_before_insert_packing AS (
                        DELETE FROM produksi.tm_mutasi_saldoawal_external WHERE  i_type = '12' AND e_mutasi_periode = to_char('$date_awal_before'::date + INTERVAL '1 month', 'yyyymm')
                        AND id_company = $id_company
                        RETURNING TRUE
                    ), insert_after_delete_packing AS (
                        INSERT INTO produksi.tm_mutasi_saldoawal_external
                        (id_company, id_supplier, e_mutasi_periode, id_product, i_type, n_saldo_awal)
                        SELECT id_company, id_supplier, to_char('$date_awal_before'::date + INTERVAL '1 month', 'yyyymm') AS e_mutasi_periode, id_product, '12' AS i_type, n_saldo_akhir 
                        FROM f_mutasi_unit_packing_external($id_company, '9999-12-01','9999-12-31', '$date_awal_before', '$date_akhir_before', '0')
                        RETURNING TRUE
                    )
                    SELECT 1 FROM detele_before_insert_packing
                    UNION ALL 
                    SELECT 2 FROM insert_after_delete_packing
                SQL;
            $this->db->query($sql);
            /* } */
        }
    }

    private function closing_saldo_awal_produksi_finishing($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $ibagian = $this->get_bagian_based_by_type($id_company, "AND i_type in ('23')");

        if ($ibagian->num_rows() > 0) {
            foreach ($ibagian->result() as $row) {
                /* i_type for closing production : ['07','08','26','09','10','12','23'] */
                /**
                 * '07' => Cutting (Query update stok blm ada),
                 * '08' => Pengesettan,
                 * '09' => Pengadaan,
                 * '10' => Unit Jahit,
                 * '12' => Unit Packing,
                 * '23' => WIP,
                 * '26' => Mesin Warping (Query upadte stok blm ada)
                 */
                /*----------  Mutasi WIP  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_base_wip WHERE id_company = $id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$periode_current'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_wip (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)
                    SELECT a.id_company, '$row->i_bagian',  '$periode_current',  b.i_product_wip,  a.n_saldo_akhir, b.id,  
                        CASE 
                            WHEN a.n_saldo_akhir_repair < 0 THEN 0
                            ELSE a.n_saldo_akhir_repair
                        END AS n_saldo_akhir_repair
                    FROM produksi.f_mutasi_wip ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') a
                    INNER JOIN produksi.tr_product_base ab ON (ab.id = a.id_product_base)
                    INNER JOIN produksi.tr_product_wip b ON (b.id_product_base = ab.id)
                    WHERE (a.n_saldo_akhir >= 0 OR a.n_saldo_akhir_repair >= 0)
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal, n_saldo_awal_repair = EXCLUDED.n_saldo_awal_repair
                ");

                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)
                    SELECT a.id_company, '$row->i_bagian', '$periode_current', b.i_material, a.n_saldo_akhir, a.id_material
                    FROM produksi.f_mutasi_material_finishing ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') a
                    INNER JOIN produksi.tr_material b ON (b.id = a.id_material)
                    WHERE a.n_saldo_akhir >= 0
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                ");
            }
        }
    }

    private function closing_saldo_awal_produksi_jahit($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $ibagian = $this->get_bagian_based_by_type($id_company, "AND i_type in ('10')");
        /* $isupplier = $this->get_supplier($id_company); */

        if ($ibagian->num_rows() > 0 /* || $isupplier->num_rows() > 0 */) {
            foreach ($ibagian->result() as $row) {
                /* i_type for closing production : ['07','08','26','09','10','12','23'] */
                /**
                 * '07' => Cutting (Query update stok blm ada),
                 * '08' => Pengesettan,
                 * '09' => Pengadaan,
                 * '10' => Unit Jahit,
                 * '12' => Unit Packing,
                 * '23' => WIP,
                 * '26' => Mesin Warping (Query upadte stok blm ada)
                 */
                /*----------  Mutasi Unit Jahit  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_base_unitjahit WHERE id_company = $id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$periode_current'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_unitjahit (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)
                    SELECT a.id_company, '$row->i_bagian',  '$periode_current',  b.i_product_wip,  a.saldo_akhir, b.id, a.saldo_akhir_repair
                    FROM produksi.f_mutasi_unitjahit ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') a
                    INNER JOIN produksi.tr_product_base ab ON (ab.id = a.id_product_base)
                    /* INNER JOIN produksi.tr_product_wip b ON (
                        b.i_product_wip = ab.i_product_wip AND ab.i_color = b.i_color AND b.id_company = ab.id_company AND b.id_size = ab.id_size
                    ) */
                    INNER JOIN produksi.tr_product_wip b ON (b.id_product_base = ab.id)
                    WHERE (a.saldo_akhir >= 0 OR a.saldo_akhir_repair >= 0)
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal, n_saldo_awal_repair = EXCLUDED.n_saldo_awal_repair
                ");
            }

            /* Mutasi Unit Jahit External */
            /* foreach($isupplier->result() as $row) { */
            $sql = <<<SQL
                    WITH detele_before_insert_jahit AS (
                        DELETE FROM produksi.tm_mutasi_saldoawal_external WHERE  i_type = '10' AND e_mutasi_periode = to_char('$date_awal_before'::date + INTERVAL '1 month', 'yyyymm')
                        AND id_company = $id_company
                        RETURNING TRUE
                    ), insert_after_delete_jahit AS (
                        INSERT INTO produksi.tm_mutasi_saldoawal_external
                        (id_company, id_supplier, e_mutasi_periode, id_product, i_type, n_saldo_awal)
                        SELECT id_company, id_supplier, to_char('$date_awal_before'::date + INTERVAL '1 month', 'yyyymm') AS e_mutasi_periode, id_product, '10' AS i_type, n_saldo_akhir 
                        FROM f_mutasi_unit_jahit_external($id_company, '9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before', '0')
                        RETURNING TRUE
                    )
                    SELECT 1 FROM detele_before_insert_jahit
                    UNION ALL 
                    SELECT 2 FROM insert_after_delete_jahit
                SQL;
            $this->db->query($sql);
            /* } */
        }
    }

    private function closing_saldo_awal_produksi_pengadaan($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $ibagian = $this->get_bagian_based_by_type($id_company, "AND i_type in ('09')");

        if ($ibagian->num_rows() > 0) {
            foreach ($ibagian->result() as $row) {
                /* i_type for closing production : ['07','08','26','09','10','12','23'] */
                /**
                 * '07' => Cutting (Query update stok blm ada),
                 * '08' => Pengesettan,
                 * '09' => Pengadaan,
                 * '10' => Unit Jahit,
                 * '12' => Unit Packing,
                 * '23' => WIP,
                 * '26' => Mesin Warping (Query upadte stok blm ada)
                 */
                /*----------  Mutasi Pengadaan  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_base_pengadaan WHERE id_company = $id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$periode_current'");
                $this->db->query(
                    "INSERT INTO produksi.tm_mutasi_saldoawal_base_pengadaan (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip)
                    SELECT a.id_company, '$row->i_bagian', '$periode_current', b.i_product_wip, a.n_saldo_akhir, a.id_product_wip
                    FROM produksi.f_exp_mutasi_pengadaan ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') a
                    INNER JOIN produksi.tr_product_wip b ON (b.id = a.id_product_wip)
                    WHERE a.n_saldo_akhir >= 0
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                    "
                );
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)
                    SELECT a.id_company, '$row->i_bagian', '$periode_current', b.i_material, a.n_saldo_akhir, a.id_material
                    FROM produksi.f_mutasi_material_pengadaan ($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') a
                    INNER JOIN produksi.tr_material b ON (b.id = a.id_material)
                    WHERE a.n_saldo_akhir >= 0
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                ");
            }
        }
    }

    private function closing_saldo_awal_produksi_pengesetan($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $ibagian = $this->get_bagian_based_by_type($id_company, "AND i_type in ('08')");

        if ($ibagian->num_rows() > 0) {
            foreach ($ibagian->result() as $row) {
                /* i_type for closing production : ['07','08','26','09','10','12','23'] */
                /**
                 * '07' => Cutting (Query update stok blm ada),
                 * '08' => Pengesettan,
                 * '09' => Pengadaan,
                 * '10' => Unit Jahit,
                 * '12' => Unit Packing,
                 * '23' => WIP,
                 * '26' => Mesin Warping (Query upadte stok blm ada)
                 */
                /*----------  Mutasi Pengesettan  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_base_pengesettan WHERE id_company = $id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$periode_current'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_pengesettan
                    (id_company, i_bagian, e_mutasi_periode, i_product_wip, id_panel_item, n_saldo_awal)
                    SELECT DISTINCT ON  (id_company, i_bagian, e_mutasi_periode, id_panel_item, i_product_wip) 
                    a.id_company, '$row->i_bagian' AS i_bagian, '$periode_current' AS e_mutasi_periode, b.i_product_wip, id_panel_item, n_saldo_akhir 
                    FROM produksi.f_mutasi_saldoawal_pengesettan($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->i_bagian') a
                    INNER JOIN produksi.tr_product_wip b ON (b.id = a.id_product_wip)
                    WHERE a.n_saldo_akhir >= 0
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_panel_item, i_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal");
            }
        }
    }

    private function closing_saldo_awal_ap($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_hutang WHERE id_company = $id_company AND e_mutasi_periode = '$periode_current'");
        $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_hutang (id_company, id_supplier, e_mutasi_periode, v_saldo_awal)
                select id_company, id_supplier, '$periode_current', v_saldo_akhir from produksi.f_mutasi_hutang($id_company, '$periode_before', '9999-12-01', '9999-12-31', '$date_awal_before', '$date_akhir_before',0,'6,11,12,13') ;", false);

        $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_hutang_nota WHERE id_company = $id_company AND e_mutasi_periode = '$periode_current'");
        $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_hutang_nota (id_company, id_supplier, id_nota, e_mutasi_periode, v_saldo_awal, table_ref)
                select id_company, id_supplier, id_nota, '$periode_current', v_saldo_akhir, table_ref from produksi.f_mutasi_hutang_nota_closing($id_company, '$periode_before', '9999-12-01', '9999-12-31', '$date_awal_before', '$date_akhir_before') ;", false);
    }

    private function closing_saldo_awal_ar($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_piutang WHERE id_company = $id_company AND e_mutasi_periode = '$periode_current'");
        $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_piutang (id_company, id_customer, e_mutasi_periode, v_saldo_awal)
                select id_company, id_customer, '$periode_current', v_saldo_akhir from produksi.f_mutasi_piutang($id_company, '$periode_before', '9999-12-01', '9999-12-31', '$date_awal_before', '$date_akhir_before') ;", false);
    }

    private function closing_saldo_awal_jasa($id_company, $periode_before, $date_awal_before, $date_akhir_before, $periode_current, $date_awal_current, $date_akhir_current)
    {
        /* Internal */
        $ibagian = $this->get_bagian_based_by_type($id_company);

        /* Eksternal */
        $isupplier = $this->get_supplier($id_company);

        if ($ibagian->num_rows() > 0 || $isupplier->num_rows() > 0) {
            foreach ($ibagian->result() as $row) {
                /*----------  Mutasi Makloon Jasa Internal  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_product_jasa WHERE id_company = $id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$periode_current'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_product_jasa
                    (id_company, i_bagian, e_mutasi_periode, id_product, e_table_name, id_type_makloon_base, n_saldo_awal, n_git_awal)
                    SELECT DISTINCT ON  (id_company, i_bagian, e_mutasi_periode, id_product, e_table_name, id_type_makloon_base) 
                    a.id_company, /* '$row->i_bagian' AS */ b.i_bagian, '$periode_current' AS e_mutasi_periode, a.id_product, a.e_table_name, a.id_type_makloon_base, a.n_saldo_akhir, a.n_git 
                    FROM produksi.f_mutasi_jasa_cabang($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->id') a
                    INNER JOIN produksi.tr_bagian b on b.id = a.id_bagian
                    WHERE a.n_saldo_akhir >= 0
                    ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product, e_table_name, id_type_makloon_base) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal");
            }

            foreach ($isupplier->result() as $row) {
                /*----------  Mutasi Makloon Jasa Eksternal  ----------*/
                $this->db->query("DELETE FROM produksi.tm_mutasi_saldoawal_product_jasa_makloon WHERE id_company = $id_company AND id_supplier = '$row->id' AND e_mutasi_periode = '$periode_current'");
                $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_product_jasa_makloon
                    (id_company, id_supplier, e_mutasi_periode, id_product, e_table_name, id_type_makloon_base, n_saldo_awal)
                    SELECT DISTINCT ON  (id_company, id_supplier, e_mutasi_periode, id_product, e_table_name, id_type_makloon_base) 
                    a.id_company, /* '$row->id' AS */ a.id_supplier, '$periode_current' AS e_mutasi_periode, a.id_product, a.e_table_name, a.id_type_makloon_base, a.n_saldo_akhir
                    FROM produksi.f_mutasi_jasa_makloon($id_company,'$periode_before','9999-12-01','9999-12-31','$date_awal_before','$date_akhir_before','$row->id') a
                    WHERE a.n_saldo_akhir >= 0
                    ON CONFLICT (id_company, id_supplier, e_mutasi_periode, id_product, e_table_name, id_type_makloon_base) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal");
            }
        }
    }

    private function mutasi_saldoawal_ppic($periode)
    {
        $this->db->where('e_mutasi_periode', $periode);
        $this->db->delete('tm_mutasi_saldoawal_produksi_unit_new');

        $sql = "
            insert into tm_mutasi_saldoawal_produksi_unit_new(id_company, id_bagian, id_supplier, e_mutasi_periode, id_product_base, n_saldo_awal)
            select a.id_company, c.id as id_bagian, null as id_supplier, a.e_mutasi_periode, b.id_product_base, a.n_saldo_awal
            from tm_mutasi_saldoawal_base_unitjahit a
            inner join tr_product_wip b on a.id_product_wip = b.id
            inner join tr_bagian c on a.i_bagian = c.i_bagian and a.id_company = c.id_company and c.id_kategori_jahit = 1
            where a.e_mutasi_periode = '$periode'
            union all
            select a.id_company, null as id_bagian, id_supplier, a.e_mutasi_periode, id_product as id_product_base, a.n_saldo_awal
            from tm_mutasi_saldoawal_external a
            where a.e_mutasi_periode = '$periode'
            and i_type = '10'
        ";

        $this->db->query($sql);
    }

    public function mutasi_saldoawal_ppic_loop_get($periode_awal = null, $reset_sawal = '')
    {
        if ($reset_sawal == 'true') {
            $this->mutasi_saldoawal_ppic($periode_awal);
        }

        $current_periode = date('Ym');

        $start = DateTime::createFromFormat('Ym', $periode_awal);
        $end   = DateTime::createFromFormat('Ym', $current_periode);

        while ($start < $end) {
            $periode    = $start->format('Ym');
            $dfrom      = $start->format('Y-m-01');
            $dto        = $start->format('Y-m-t');
            
            $i_periode = (new DateTime($periode . '01'))->modify('+1 month')->format('Ym');
            
            $this->db->where('e_mutasi_periode', $i_periode);
            $this->db->delete('tm_mutasi_saldoawal_produksi_unit_new');

            $sql = "
                select
                    a.id_company,
                    a.id_bagian,
                    a.id_supplier,
                    '$i_periode' as e_mutasi_periode,
                    a.id_product_base,
                    sahir as saldo_awal
                from f_mutasi_produksi_unit_new(0, '$periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '6') a     
            ";

            $this->db->query("
                insert into tm_mutasi_saldoawal_produksi_unit_new(id_company, id_bagian, id_supplier, e_mutasi_periode, id_product_base, n_saldo_awal)
                $sql
            ");

            $start->modify('+1 month');
        }
    }
}
