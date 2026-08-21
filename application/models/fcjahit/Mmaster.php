<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{


    /*----------  DATA HEADER KN  ----------*/
    /*
    * Bercocok Tanam Diprogram
    * Jenis Gudang Retur{
        Jika 1 = Gudang Bahan Baku
        Jika 2 = Gudang Aksesoris
        Jika 3 = Gudang Bahan Pembantu
        Jika 4 = Gudang Jadi
    }
    */

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH CTE AS (
            SELECT
                DISTINCT 0 AS NO,
                a.id,
                i_document,
                to_char(d_document, 'DD FMMonth YYYY') AS d_document,
                to_char(to_date(a.i_periode,'yyyymm'), 'FMMonth YYYY') AS i_periode,
                e_bagian_name,
                sum(aa.n_quantity) AS qty_fc,
                a.e_remark,
                e_status_name,
                label_color,
                a.i_status,
                l.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM tm_fcjahit a
            INNER JOIN tm_fcjahit_item aa ON (aa.id_forecast = a.id)
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            INNER JOIN tr_bagian b ON 
                (b.i_bagian = a.i_bagian 
                    AND a.id_company = b.id_company)
            LEFT JOIN public.tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE
                a.i_status <> '5'
                AND a.id_company = '$this->company'
                $and
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company')
            GROUP BY 2,3,4,5,6,8,9,10,11,12,13,14
            ORDER BY a.id DESC
        )
        SELECT NO, id, i_document, d_document, i_periode, e_bagian_name, qty_fc, e_remark, e_status_name, label_color, i_status,
                i_level, e_level_name, id_closing, i_menu, folder, dfrom, dto
        FROM CTE
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        ",
            FALSE
        );

        $datatables->edit('qty_fc', function ($data) {
            return number_format($data['qty_fc']);
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $i_level  = $data['i_level'];
            $id_closing  = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-2'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2')) {
                    if (($i_level == $this->session->userdata('i_level')) || $this->session->userdata('i_level') == 1) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-2'></i></a>";
                    }
                }

                // if (check_role($i_menu, 4)  && ($i_status == '1')) {
                //     $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>";
                // }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DAFTAR DATA REFERENSI  ----------*/

    public function datareferensi($folder, $i_menu, $dfrom, $dto)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                0 as no,
                a.id,
                a.i_document,
                bulan(to_date(a.periode, 'YYYYmm')) || ' ' || substring(a.periode, 1, 4) as periode,
                substring(a.periode, 1, 4) as tahun,
                substring(a.periode, 5, 6) as bulan,
                CASE WHEN f_over_budget = TRUE THEN 'Ya' ELSE 'Tidak' END over_budget,
                c.e_bagian_name,
                e_remark,
                a.i_bagian,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            from
            tm_forecast_produksi a
            inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = a.periode)
            where to_date(a.periode, 'YYYYmm') BETWEEN to_date('$dfrom', '01-mm-yyyy') AND to_date('$dto', '01-mm-yyyy')
                and a.i_status = '6' and a.id_company = '$this->company'
                and a.id not in (select id_referensi from tm_fcjahit where i_status in ('1', '2', '3', '6'))
            ", FALSE);

        $datatables->add('action', function ($data) {
            $id           = $data['id'];
            $i_menu       = $data['i_menu'];
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_bagian     = $data['i_bagian'];
            $tahun        = $data['tahun'];
            $bulan        = $data['bulan'];
            $id_closing        = $data['id_closing'];
            $data         = '';
            if (check_role($i_menu, 1) && $id_closing == null) {
                $data .= "<a href=\"#\" title='Buat FC Jahit' onclick='show(\"$folder/cform/prosesdata/$id/$dfrom/$dto/$tahun/$bulan\",\"#main\"); return false;'><i class='ti-new-window fa-lg'></i></a>";
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_bagian');
        $datatables->hide('tahun');
        $datatables->hide('bulan');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  GET DATA DETAIL REFERENSI  ----------*/

    public function datadetail($id, $iperiode = null)
    {
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        if ($dto = $jangkaawal) {
            $jangkaawal = date('9999-01-01');
            $jangkaakhir = date('9999-12-31');
        }
        $periode = date('Ym');


        $i_periode = ($iperiode == null) ? $periode : $iperiode;
        /* Backup Sebelum Forecast Distributornya Dibenerin */
        // return $this->db->query(
        //     "WITH cte AS (	
        //         SELECT a.id_product, c.id AS id_product_wip, c.i_product_wip, c.e_product_wipname AS e_product_name, d.e_color_name, e.e_type_name, s.e_remark AS e_size_remark,
        //         a.n_fc_berjalan AS n_fc_bulan_sebelumnya, a.n_quantity_fc AS n_fc_bulan_berjalan, a.n_fc_next AS n_fc_bulan_selanjutnya, n_total_fc,
        //         a.n_quantity_stock AS n_stock_gudang_jadi, a.n_quantity_packing AS n_stock_packing, a.n_quantity_wip AS n_stock_finishing, a.n_quantity_unitjahit AS n_stock_jahit, a.n_quantity_pengadaan AS n_stock_pengadaan, 
        //         n_total_stock, n_quantity AS n_fc_produksi, 
        //         /*CASE 
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit = 0 AND n_quantity_pengadaan < n_fc_buffer THEN n_quantity + n_quantity_pengadaan
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit < n_fc_buffer AND n_quantity_pengadaan > (n_fc_buffer - n_total_stock_gj_jahit) THEN n_fc_buffer - n_total_stock_gj_jahit
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit <= n_fc_buffer AND n_quantity_pengadaan < (n_fc_buffer - n_total_stock_gj_jahit) THEN n_quantity + n_quantity_pengadaan
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit > n_fc_buffer AND n_quantity_pengadaan > 0 THEN n_quantity
        //             WHEN n_fc_buffer = 0 AND n_total_stock_gj_jahit = 0 AND n_quantity_pengadaan > 0 THEN 0
        //             ELSE 0
        //         END AS n_quantity*/
        //         CASE 
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit = 0 AND n_quantity_pengadaan < n_fc_buffer THEN n_quantity + n_quantity_pengadaan
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit < n_fc_buffer AND n_quantity_pengadaan >= (n_fc_buffer - n_total_stock_gj_jahit) THEN n_fc_buffer - n_total_stock_gj_jahit
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit <= n_fc_buffer AND n_quantity_pengadaan < (n_fc_buffer - n_total_stock_gj_jahit) THEN n_quantity + n_quantity_pengadaan
        //             WHEN n_fc_buffer > 0 AND n_total_stock_gj_jahit > n_fc_buffer AND n_quantity_pengadaan > 0 THEN 0
        //             WHEN n_fc_buffer = 0 AND n_total_stock_gj_jahit = 0 AND n_quantity_pengadaan > 0 THEN 0
        //             ELSE 0
        //         END AS n_quantity
        //         FROM tm_forecast_produksi_item a
        //         INNER JOIN tm_forecast_produksi b ON (a.id_forecast = b.id)
        //         INNER JOIN tr_product_wip c ON (c.id_product_base = a.id_product)
        //         INNER JOIN tr_color d ON (d.i_color = c.i_color AND c.id_company = d.id_company)
        //         INNER JOIN tr_item_type e ON (
        //             e.i_type_code = c.i_type_code AND c.id_company = e.id_company
        //         )
        //         LEFT JOIN tr_size s ON s.id = c.id_size,
        //         LATERAL (SELECT a.n_fc_berjalan + a.n_quantity_fc + a.n_fc_next AS n_total_fc) t1,
        //         LATERAL (SELECT a.n_quantity_stock + a.n_quantity_packing + a.n_quantity_wip + a.n_quantity_unitjahit + a.n_quantity_pengadaan AS n_total_stock) t2,
        //         LATERAL (SELECT a.n_quantity_stock + a.n_quantity_packing + a.n_quantity_wip + a.n_quantity_unitjahit AS n_total_stock_gj_jahit) t3,
        //         LATERAL (SELECT n_total_fc + a.persen_up AS n_fc_buffer) t4
        //         WHERE a.id_forecast = $id
        //         ORDER BY 2,3,4
        //     )
        //     SELECT id_product_wip, i_product_wip, e_product_name, e_color_name, e_type_name, e_size_remark, sum(n_stock_pengadaan) AS pengadaan, sum(n_stock_pengadaan) AS n_pengadaan, sum(n_quantity) as n_quantity, sum(n_fc) as n_fc
        //     FROM (
        //         SELECT id_product_wip, i_product_wip, e_product_name, e_color_name, e_type_name, e_size_remark, n_stock_pengadaan, n_quantity AS n_quantity, n_quantity AS n_fc 
        //         FROM cte
        //         WHERE id_product NOT IN (SELECT id_product_base FROM tr_product_bundling WHERE id_company = '$this->id_company')
        //         UNION ALL 
        //         SELECT id_product_wip, i_product_wip, e_product_name, e_color_name, e_type_name, e_size_remark, sum(n_stock_pengadaan) AS n_stock_pengadaan, sum(a.n_quantity * j.n_qty) AS n_quantity, sum(a.n_quantity * j.n_qty) AS n_fc 
        //         FROM cte a
        //         INNER JOIN (
        //             SELECT a.id_product_base AS id_product_base_bundling, b.id_product_base, b.n_qty
        //             FROM tr_product_bundling a
        //             INNER JOIN tr_product_bundling_item b ON (b.id_product_bundling = a.id)
        //         ) j ON (j.id_product_base_bundling = a.id_product)
        //         GROUP BY 1,2,3,4,5,6
        //     ) AS x
        //     GROUP BY 1,2,3,4,5,6;"
        // );

        /* BACKUP 2024/05/21 */
        return $this->db->query(
            "SELECT id_product_wip, i_product_wip, e_product_name, e_color_name, e_type_name, pengadaan, n_pengadaan, e_size_remark, sum(n_quantity) as n_quantity, sum(n_fc) as n_fc
            FROM (
                SELECT
                    DISTINCT d.id AS id_product_wip,
                    d.i_product_wip,
                    initcap(d.e_product_wipname) AS e_product_name,
                    a.n_quantity AS n_quantity,
                    a.n_quantity AS n_fc,
                    COALESCE(n_saldo_akhir, 0) AS pengadaan,
                    COALESCE(n_saldo_akhir, 0) AS n_pengadaan,
                    trim(h.e_color_name) AS e_color_name,
                    c.e_type_name,
                    s.e_remark AS e_size_remark
                FROM
                    tm_forecast_produksi_item a
                INNER JOIN tm_forecast_produksi b ON (a.id_forecast = b.id)
                INNER JOIN tr_product_base e ON (e.id = a.id_product)
                INNER JOIN tr_product_wip d ON d.id_product_base = e.id
                INNER JOIN tr_color h ON (
                    h.i_color = d.i_color AND d.id_company = h.id_company
                )
                INNER JOIN tr_item_type c ON (
                    c.i_type_code = e.i_type_code AND e.id_company = c.id_company
                )
                LEFT JOIN (SELECT id_product_wip, id_company, i_bagian, n_saldo_akhir FROM produksi.f_exp_mutasi_pengadaan('$this->id_company', '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$dto', '')) cc ON
                    (cc.id_product_wip = d.id AND cc.id_company = d.id_company AND cc.i_bagian = b.i_bagian)
                LEFT JOIN tr_size s ON s.id = e.id_size
                WHERE
                    a.id_forecast = '$id' AND a.id_product NOT IN (SELECT id_product_base FROM tr_product_bundling WHERE id_company = '$this->id_company' AND f_status = 't')
                UNION ALL 
                SELECT
                    d.id AS id_product_wip,
                    d.i_product_wip,
                    initcap(d.e_product_wipname) AS e_product_name,
                    sum(a.n_quantity * j.n_qty) AS n_quantity,
                    sum(a.n_quantity * j.n_qty) AS n_fc,
                    COALESCE(n_saldo_akhir, 0) AS pengadaan,
                    COALESCE(n_saldo_akhir, 0) AS n_pengadaan,
                    trim(h.e_color_name) AS e_color_name,
                    c.e_type_name,
                    s.e_remark AS e_size_remark
                FROM
                    tm_forecast_produksi_item a
                INNER JOIN tm_forecast_produksi b ON (a.id_forecast = b.id)
                INNER JOIN (
                    SELECT a.id_product_base AS id_product_base_bundling, b.id_product_base, b.n_qty
                    FROM tr_product_bundling a
                    INNER JOIN tr_product_bundling_item b ON (b.id_product_bundling = a.id)
                    WHERE a.id_company = '$this->id_company' AND a.f_status = true
                ) j ON (j.id_product_base_bundling = a.id_product)
                INNER JOIN tr_product_base e ON (e.id = j.id_product_base)
                INNER JOIN tr_product_wip d ON d.id_product_base = e.id
                INNER JOIN tr_color h ON h.i_color = e.i_color AND h.id_company = e.id_company
                INNER JOIN tr_item_type c ON c.i_type_code = e.i_type_code AND e.id_company = c.id_company
                LEFT JOIN (SELECT id_product_wip, id_company, n_saldo_akhir FROM produksi.f_exp_mutasi_pengadaan('$this->id_company', '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$dto', '')) cc ON
                    (cc.id_product_wip = d.id AND cc.id_company = d.id_company)
                LEFT JOIN tr_size s ON s.id = e.id_size
                WHERE
                    a.id_forecast = '$id'
                GROUP BY d.id, cc.n_saldo_akhir,h.e_color_name, c.e_type_name, s.e_remark
            ) AS a
            GROUP BY 1,2,3,4,5,6,7,8
            ORDER BY
                a.e_type_name,
                a.i_product_wip,
                a.e_product_name,
                a.e_color_name"
        );
    }
    /* Backup 2024-01-25 Karena Penambahan Bundling
    return $this->db->query(
            "SELECT
                DISTINCT d.id AS id_product_wip,
                d.i_product_wip,
                initcap(d.e_product_wipname) AS e_product_name,
                a.n_quantity AS n_quantity,
                a.n_quantity AS n_fc,
                COALESCE(n_saldo_akhir, 0) AS pengadaan,
	            COALESCE(n_saldo_akhir, 0) AS n_pengadaan,
                trim(h.e_color_name) AS e_color_name,
                c.e_type_name,
                s.e_remark AS e_size_remark
            FROM
                tm_forecast_produksi_item a
            INNER JOIN tm_forecast_produksi b ON (a.id_forecast = b.id)
            INNER JOIN tr_product_base e ON (e.id = a.id_product)
            INNER JOIN tr_product_wip d ON (
                d.i_product_wip = e.i_product_wip AND e.id_company = d.id_company AND d.i_color = e.i_color
            )
            INNER JOIN tr_color h ON (
                h.i_color = d.i_color AND d.id_company = h.id_company
            )
            INNER JOIN tr_item_type c ON (
                c.i_type_code = e.i_type_code AND e.id_company = c.id_company
            )
            LEFT JOIN (SELECT id_product_wip, id_company, n_saldo_akhir FROM produksi.f_mutasi_pengadaan($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$dto', '')) cc ON
                (cc.id_product_wip = d.id AND cc.id_company = d.id_company)
            LEFT JOIN tr_size s ON s.id = e.id_size
            WHERE
                a.id_forecast = '$id'
            ORDER BY
                c.e_type_name,
                d.i_product_wip,
                e_product_name,
                e_color_name");
    }*/

    /*----------  GET DATA DETAIL ITEM REFERENSI  ----------*/

    /* Perbaikan 2021-11-19 */
    /* public function datadetaill($id)
    {
        return $this->db->query("SELECT
                DISTINCT x.id_material,
                i_material,
                e_material_name,
                x.e_satuan_name,
                COALESCE (saldoakhir,
                0) AS mutasi,
                y.e_operator,
                y.n_faktor,
                CASE
                    WHEN y.i_satuan_code_konversi ISNULL THEN x.i_satuan_code
                    ELSE y.i_satuan_code_konversi
                END AS i_satuan_konversi,
                CASE
                    WHEN z.e_satuan_name ISNULL THEN x.e_satuan_name
                    ELSE z.e_satuan_name
                END AS e_satuan_konversi,
                sum(kebutuhan) AS kebutuhan
            FROM
                (
                SELECT
                    c.id AS id_product_base,
                    c.i_product_base,
                    c.e_product_basename,
                    a.n_quantity,
                    e.n_quantity AS pemakaian,
                    f.id AS id_material,
                    f.i_material,
                    f.e_material_name,
                    a.n_quantity * e.n_quantity AS kebutuhan,
                    g.i_satuan_code,
                    g.e_satuan_name,
                    h.saldoakhir
                FROM
                    tm_forecast_produksi_item a
                INNER JOIN tm_forecast_produksi b ON
                    (b.id = a.id_forecast)
                INNER JOIN tr_product_base c ON
                    (c.id = a.id_product)
                LEFT JOIN tr_product_wip d ON
                    (d.i_product_wip = c.i_product_wip
                        AND c.id_company = d.id_company)
                LEFT JOIN tr_product_wip_item e ON
                    (e.id_product_wip = d.id)
                LEFT JOIN tr_material f ON
                    (f.id = e.id_material)
                LEFT JOIN tr_satuan g ON
                    (g.i_satuan_code = f.i_satuan_code
                        AND f.id_company = g.id_company)
                LEFT JOIN (
                    SELECT
                        *
                    FROM
                        f_mutasi_stock_harian (5,
                        to_char(current_date, 'YYYYmm'),
                        '9999-12-01',
                        '9999-12-31',
                        TO_CHAR(current_date, 'yyyy-mm-01')::date,
                        current_date,
                        'i_bagian')) h ON
                    (h.id_company = a.id_company
                        AND f.i_material = h.i_material)
                WHERE
                    b.id = '$id') AS x
            LEFT JOIN tr_material_konversi y ON
                (y.id_material = x.id_material
                    AND y.f_default = 't')
            LEFT JOIN tr_satuan z ON
                (z.id_company = y.id_company
                    AND y.i_satuan_code_konversi = z.i_satuan_code)
            GROUP BY
                1,2,3,4,5,6,7,8,9
        ", FALSE);
    } */

    /*----------  GET DATA DETAIL ITEM REFERENSI  ----------*/
    /* Perbaikan 2021-11-19 */
    // public function datadetaill($id)
    // {
    //     return $this->db->query("SELECT
    //             DISTINCT x.id_material,
    //             x.i_material,
    //             e_material_name,
    //             x.e_satuan_name,
    //             COALESCE (saldoakhir,
    //             0) AS mutasi,
    //             COALESCE (estimasi,
    //             0) AS estimasi,
    //             COALESCE (op_sisa,
    //             0) AS op_sisa,
    //             y.e_operator,
    //             y.n_faktor,
    //             CASE
    //                 WHEN y.i_satuan_code_konversi ISNULL THEN x.i_satuan_code
    //                 ELSE y.i_satuan_code_konversi
    //             END AS i_satuan_konversi,
    //             CASE
    //                 WHEN z.e_satuan_name ISNULL THEN x.e_satuan_name
    //                 ELSE z.e_satuan_name
    //             END AS e_satuan_konversi,
    //             sum(kebutuhan) AS kebutuhan
    //         FROM
    //             (
    //             SELECT
    //                 c.id AS id_product_base,
    //                 c.i_product_base,
    //                 initcap(c.e_product_basename) AS e_product_basename,
    //                 a.n_quantity,
    //                 e.n_quantity AS pemakaian,
    //                 f.id AS id_material,
    //                 f.i_material,
    //                 initcap(f.e_material_name) AS e_material_name,
    //                 a.n_quantity * e.n_quantity AS kebutuhan,
    //                 g.i_satuan_code,
    //                 initcap(g.e_satuan_name) AS e_satuan_name,
    //                 h.saldoakhir,
    //                 a.id_company,
    //                 estimasi,
    //                 op_sisa
    //             FROM
    //                 tm_forecast_produksi_item a
    //             INNER JOIN tm_forecast_produksi b ON
    //                 (b.id = a.id_forecast)
    //             INNER JOIN tr_product_base c ON
    //                 (c.id = a.id_product)
    //             LEFT JOIN tr_product_wip d ON
    //                 (d.i_product_wip = c.i_product_wip
    //                     AND c.id_company = d.id_company)
    //             LEFT JOIN tr_product_wip_item e ON
    //                 (e.id_product_wip = d.id)
    //             LEFT JOIN tr_material f ON
    //                 (f.id = e.id_material)
    //             LEFT JOIN tr_satuan g ON
    //                 (g.i_satuan_code = f.i_satuan_code
    //                     AND f.id_company = g.id_company)
    //             LEFT JOIN (
    //                 SELECT
    //                     *
    //                 FROM
    //                     f_mutasi_stock_harian (5,
    //                     to_char(current_date, 'YYYYmm'),
    //                     '9999-12-01',
    //                     '9999-12-31',
    //                     TO_CHAR(current_date, 'yyyy-mm-01')::date,
    //                     current_date,
    //                     'i_bagian')) h ON
    //                 (h.id_company = a.id_company
    //                     AND f.i_material = h.i_material)
    //             LEFT JOIN (
    //                 SELECT
    //                     a.i_material,
    //                     a.id_company,
    //                     sum(a.n_sisa) + COALESCE (sum(c.n_sisa),0) AS estimasi
    //                 FROM
    //                     tm_pp_item a
    //                 JOIN tm_pp b ON (a.id_pp = b.id) 
    //                 LEFT JOIN tm_opbb_item c ON (c.id_pp = a.id_pp AND a.i_material = c.i_material)
    //                 LEFT JOIN tm_opbb d ON (d.id = c.id_op AND d.i_status = '6' AND d.f_op_close = 'f')
    //                 WHERE b.i_status = '6'
    //                     AND a.id_company = '$this->company'
    //                     AND a.id_pp NOT IN (
    //                     SELECT
    //                         id_pp
    //                     FROM
    //                         tm_btb_item a,
    //                         tm_btb b
    //                     WHERE
    //                         a.id_btb = b.id
    //                         AND b.i_status = '6'
    //                         AND b.id_company = '$this->company'
    //                         AND a.id_pp NOTNULL)
    //                 GROUP BY 1,2) q ON
    //                 (q.i_material = f.i_material
    //                     AND a.id_company = q.id_company)
    //             LEFT JOIN (
    //                 SELECT
    //                     b.i_material,
    //                     b.id_company,
    //                     sum(b.n_sisa) AS op_sisa
    //                 FROM
    //                     tm_opbb a
    //                 INNER JOIN tm_opbb_item b ON
    //                     (b.id_op = a.id)
    //                 WHERE
    //                     a.i_status = '6'
    //                     AND f_op_close = 't'
    //                     AND a.id_company = '$this->company'
    //                     AND to_char(a.d_op, 'YYYYMM') = to_char(current_date, 'YYYYMM')
    //                 GROUP BY
    //                     1,
    //                     2) s ON
    //                 (s.i_material = f.i_material
    //                     AND a.id_company = s.id_company)
    //             WHERE
    //                 b.id = '$id') AS x
    //         LEFT JOIN tr_material_konversi y ON
    //             (y.id_material = x.id_material
    //                 AND y.f_default = 't')
    //         LEFT JOIN tr_satuan z ON
    //             (z.id_company = y.id_company
    //                 AND y.i_satuan_code_konversi = z.i_satuan_code)
    //         GROUP BY
    //             1,2,3,4,5,6,7,8,9,10,11
    //     ", FALSE);
    // }

    // /*----------  GET DATA DETAIL ITEM REFERENSI BISBISAN  ----------*/

    // public function datadetailbisbisan($id)
    // {
    //     return $this->db->query("WITH cte AS (
    //         SELECT
    //             c.id AS id_product_wip,
    //             a.n_quantity
    //         FROM
    //             tm_forecast_produksi_item a
    //         INNER JOIN tr_product_base b ON
    //             (a.id_product = b.id)
    //         INNER JOIN tr_product_wip c ON
    //             (b.i_product_wip = c.i_product_wip
    //                 AND b.i_color_wip = c.i_color )
    //         WHERE
    //             a.id_forecast = '$id'
    //         )
    //         SELECT
    //             c.i_material,
    //             initcap(c.e_material_name) AS e_material_name,
    //             d.n_quantity,
    //             b.n_bisbisan ,
    //             initcap(e.e_jenis_potong) AS e_jenis_potong,
    //             initcap(f.e_satuan_name) AS e_satuan_name,
    //             COALESCE (a.v_bisbisan / b.v_panjang_bis,
    //             0) AS pemakaian,
    //             COALESCE (sum((a.v_bisbisan / b.v_panjang_bis) * n_quantity),
    //             0) AS kebutuhan
    //         FROM
    //             tr_polacutting_new a
    //         INNER JOIN tr_material_bisbisan b ON
    //             (b.id = a.id_bisbisan)
    //         INNER JOIN tr_material c ON
    //             (c.id = a.id_material)
    //         INNER JOIN cte d ON
    //             (a.id_product_wip = d.id_product_wip)
    //         INNER JOIN tr_jenis_potong e ON
    //             (b.id_jenis_potong = e.id)
    //         INNER JOIN tr_satuan f ON
    //             (c.i_satuan_code = f.i_satuan_code
    //                 AND c.id_company = f.id_company)
    //         GROUP BY
    //             1,2,3,4,5,6,7
    //     ", FALSE);
    // }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("
            SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
            left join tr_type c on (a.i_type = c.i_type)
            left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' 
            ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 2) AS kode
            FROM tm_fcjahit
            WHERE 
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'FC';
        }
        $query  = $this->db->query("
            SELECT
                MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS max
            FROM
                tm_fcjahit
            WHERE 
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND substring(i_document, 1, 2) = '$kode'
                AND substring(i_document, 4, 2) = substring('$thbl',1,2)
                AND to_char (d_document, 'yymm') = '$thbl'
            ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 2) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_fcjahit');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  RUNNING ID  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_fcjahit');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $idocument, $ddocument, $ibagian, $idreferensi, $iperiode, $eremark)
    {
        $data = array(
            'id'               => $id,
            'id_company'       => $this->company,
            'i_document'       => $idocument,
            'd_document'       => $ddocument,
            'i_bagian'         => $ibagian,
            'id_referensi'     => $idreferensi,
            'i_periode'        => $iperiode,
            'e_remark'         => $eremark,
            'i_status'         => 1,
        );
        $this->db->insert('tm_fcjahit', $data);
    }

    /*----------  SIMPAN DATA ITEM BASE ----------*/

    public function insertdetailbase($id, $idproduct, $n_quantity, $n_pengadaan, $n_fcjahit, $n_fcjahit_internal, $n_fcjahit_eksternal, $n_fcjahit_ade, $e_remark)
    {
        $data = array(
            'id_company'            => $this->company,
            'id_forecast'           => $id,
            'id_product_wip'        => $idproduct,
            'n_fc'                  => $n_quantity,
            'n_pengadaan'           => $n_pengadaan,
            'n_quantity'            => $n_fcjahit,
            'n_quantity_internal'   => $n_fcjahit_internal,
            'n_quantity_eksternal'  => $n_fcjahit_eksternal,
            'n_quantity_ade'        => $n_fcjahit_ade,
            'n_sisa'                => $n_fcjahit,
            'e_remark'              => $e_remark,
        );
        $this->db->insert('tm_fcjahit_item', $data);
    }

    /*----------  SIMPAN DATA ITEM MATERIAL ----------*/

    // public function insertdetailmaterial($id, $idreferensi, $id_material_item, $nilai_kebutuhan_item, $nilai_mutasi, $nilai_budgeting, $i_satuan_konversi, $up, $ket, $nilai_estimasi,$nilai_op_sisa)
    // {
    //     $data = array(
    //         'id_company'             => $this->company,
    //         'id_document'            => $id,
    //         'id_referensi'           => $idreferensi,
    //         'id_material'            => $id_material_item,
    //         'n_kebutuhan'            => $nilai_kebutuhan_item,
    //         'n_mutasi'               => $nilai_mutasi,
    //         'n_budgeting'            => $nilai_budgeting,
    //         'n_budgeting_sisa'       => $nilai_budgeting,
    //         'i_satuan_code_konversi' => $i_satuan_konversi,
    //         'persen_up'              => $up,
    //         'e_remark'               => $ket,
    //         'n_estimasi'             => $nilai_estimasi,
    //         'n_op_sisa'              => $nilai_op_sisa,
    //     );
    //     $this->db->insert('tm_fcjahit_item', $data);
    // }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query("
            SELECT
                a.id,
                a.i_bagian,
                e_bagian_name,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                to_char(a.d_document, 'DD FMMonth YYYY') AS ddocument,
                id_referensi,i_periode,
                substring(a.i_periode, 1, 4) AS tahun,
                substring(a.i_periode, 5, 6) AS bulan,
                a.e_remark,
                a.i_status
            FROM
                tm_fcjahit a
            INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM BASE ----------*/

    public function edititembase($id)
    {

        return $this->db->query("SELECT distinct 
                d.id AS id_product_wip,
                d.i_product_wip,
                upper(d.e_product_wipname) AS e_product_name,
                n_fc , n_pengadaan, n_quantity, n_quantity_internal, n_quantity_eksternal, n_quantity_ade,
                initcap(trim(h.e_color_name)) AS e_color_name, a.e_remark,
                e_type_name,
                s.e_remark AS e_size_remark
            FROM
                tm_fcjahit_item a
            INNER JOIN tr_product_wip d on (d.id = a.id_product_wip AND a.id_company = d.id_company)
            /* INNER JOIN tr_product_base b ON (b.i_product_wip = d.i_product_wip AND d.i_color = b.i_color AND b.id_company = d.id_company) */
            inner JOIN tr_product_base b ON (b.id = d.id_product_base)
            INNER JOIN tr_item_type t ON (t.i_type_code = b.i_type_code AND b.id_company = t.id_company)
            INNER JOIN tr_color h on (h.i_color = d.i_color AND d.id_company = h.id_company)
            LEFT JOIN tr_size s ON s.id = b.id_size
            where a.id_forecast = '$id'
            ORDER BY e_type_name, d.i_product_wip, e_product_name, e_color_name
        ", FALSE);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM MATERIAL ----------*/

    public function edititemmaterial($id)
    {
        return $this->db->query("SELECT
                a.id_material,
                b.i_material,
                e_material_name,
                c.e_satuan_name,
                a.i_satuan_code_konversi AS i_satuan_konversi,
                f.e_satuan_name AS e_satuan_konversi,
                COALESCE (d.saldoakhir,0) AS mutasi,
                a.n_kebutuhan AS kebutuhan,
                a.n_budgeting,
                a.e_remark,
                a.persen_up,
                a.n_estimasi AS estimasi,
                a.n_op_sisa AS op_sisa,
                y.e_operator,
                y.n_faktor
            FROM
                tm_fcjahit_item a
            INNER JOIN tr_material b ON
                (b.id = a.id_material)
            INNER JOIN tr_satuan c ON
                (c.i_satuan_code = b.i_satuan_code
                    AND b.id_company = c.id_company)
            LEFT JOIN tr_satuan f ON
                (f.i_satuan_code = a.i_satuan_code_konversi
                    AND a.id_company = f.id_company)
            LEFT JOIN (SELECT * FROM f_mutasi_stock_harian ($this->company,to_char(current_date, 'YYYYmm'),'9999-12-01','9999-12-31',TO_CHAR(current_date, 'yyyy-mm-01')::date,current_date,'i_bagian')) d ON 
                (d.id_company = a.id_company AND b.i_material = d.i_material)
            LEFT JOIN tr_material_konversi y ON
                (y.id_material = a.id_material
                    AND y.f_default = 't')
            WHERE
                a.id_document = '$id'
            ORDER BY a.id ASC
        ", FALSE);
    }

    /*----------  GET DATA EDIT DETAIL ITEM REFERENSI BISBISAN  ----------*/

    public function editdatadetailbisbisan($id)
    {
        return $this->db->query("WITH cte AS (
            SELECT
                c.id AS id_product_wip,
                a.n_quantity
            FROM
                tm_forecast_produksi_item a
            INNER JOIN tr_product_base b ON
                (a.id_product = b.id)
            INNER JOIN tr_product_wip c ON
                (b.i_product_wip = c.i_product_wip
                    AND b.i_color_wip = c.i_color )
            WHERE
                a.id_forecast = (
                SELECT
                    id_referensi
                FROM
                    tm_fcjahit
                WHERE
                    id = '$id')
            )
            SELECT
                c.i_material,
                initcap(c.e_material_name) AS e_material_name,
                d.n_quantity,
                b.n_bisbisan ,
                initcap(e.e_jenis_potong) AS e_jenis_potong,
                initcap(f.e_satuan_name) AS e_satuan_name,
                COALESCE (a.v_bisbisan / b.v_panjang_bis,
                0) AS pemakaian,
                COALESCE (sum((a.v_bisbisan / b.v_panjang_bis) * n_quantity),
                0) AS kebutuhan
            FROM
                tr_polacutting_new a
            INNER JOIN tr_material_bisbisan b ON
                (b.id = a.id_bisbisan)
            INNER JOIN tr_material c ON
                (c.id = a.id_material)
            INNER JOIN cte d ON
                (a.id_product_wip = d.id_product_wip)
            INNER JOIN tr_jenis_potong e ON
                (b.id_jenis_potong = e.id)
            INNER JOIN tr_satuan f ON
                (c.i_satuan_code = f.i_satuan_code
                    AND c.id_company = f.id_company)
            WHERE a.f_marker_utama = 't'
            GROUP BY
                1,2,3,4,5,6,7
        ", FALSE);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_fcjahit');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian <>', $ibagianold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/

    public function delete($id)
    {
        $this->db->where('id_forecast', $id);
        $this->db->delete('tm_fcjahit_item');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $idocument, $ddocument, $ibagian, $idreferensi, $iperiode, $eremark)
    {
        $data = array(
            'id_company'       => $this->company,
            'i_document'       => $idocument,
            'd_document'       => $ddocument,
            'i_bagian'         => $ibagian,
            'i_status'         => '1',
            'id_referensi'     => $idreferensi,
            'i_periode'        => $iperiode,
            'e_remark'         => $eremark,
            'd_update'         => current_datetime()
        );
        $this->db->where('id', $id);
        $this->db->update('tm_fcjahit', $data);
    }

    /*----------  RUBAH STATUS  ----------*/

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    // public function changestatus($id, $istatus)
    // {
    //     if ($istatus == '6') {
    //         $data = array(
    //             'i_status'  => $istatus,
    //             'e_approve' => $this->username,
    //             'd_approve' => date('Y-m-d'),
    //         );
    //     } else {
    //         $data = array(
    //             'i_status'  => $istatus,
    //         );
    //     }
    //     $this->db->where('id', $id);
    //     $this->db->update('tm_fcjahit', $data);
    // }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_fcjahit a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2", FALSE)->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status'  => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->userdata('username'),
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_fcjahit');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_fcjahit', $data);
    }

    /*----------  END RUBAH STATUS  ----------*/
}
/* End of file Mmaster.php */