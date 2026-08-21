<?php

/** 
 * hasil generate claude ai
 * 
 * 
 */

// require APPPATH . 'models/' . $this->global['folder'] . '/Mmaster.php';  


function sql_mutasi_pengesetan($id_company, $i_periode, $dfrom, $dto, $i_type_group)
{
    $__sql = <<<SQL
        WITH saldo AS (
            /* Saldo Awal */
            SELECT id_company, 
                '$i_type_group' AS i_type, 
                '$i_periode' AS i_periode, 
                0 AS id_document, 
                'tm_mutasi_saldo_awal_hpp_panel' AS e_table_name, 
                'Saldo Awal' AS e_transaksi_name,
                false AS f_out, 
                d_entry, 
                id_panel_item AS id_product_master, 
                v_price, 
                0 AS n_disc, 
                n_saldo_awal AS n_qty
            FROM tm_mutasi_saldo_awal_hpp_panel 
            WHERE id_company = $id_company 
            AND i_periode = '$i_periode' 
            AND i_type = '$i_type_group'

            UNION ALL

            /* Saldo Awal dari Penerimaan QC Set */
            SELECT x.id_company, 
                '$i_type_group' AS i_type, 
                to_char(x.d_document, 'yyyymm') AS i_periode, 
                x.id AS id_document,  
                'tm_mutasi_saldo_awal_hpp_panel' AS e_table_name, 
                'Saldo Awal' AS e_transaksi_name,
                false AS f_out, 
                (x.d_document::date + coalesce(x.d_update, x.d_entry)::time) AS d_entry,
                b.id_panel_item AS id_product_master, 
                coalesce(d.v_price / SUM(b.n_quantity) OVER (PARTITION BY b.id_document, b.id_realisasi_item), 0) AS v_price,
                coalesce(d.n_discount,0) as n_disc,
                0 AS n_qty /* Sesuai skrip asal, n_quantity di-set 0 untuk referensi awal */
            FROM tm_masuk_qcset_new2 x
            INNER JOIN tm_masuk_qcset_item_new2  a ON (x.id = a.id_document)
            INNER JOIN tm_stb_cutting_item_new   b ON (a.id_stb_cutting_item = b.id)
            INNER JOIN tm_realisasi_cutting_item c ON (b.id_realisasi_item   = c.id)
            INNER JOIN LATERAL (
                SELECT
                    SUM(lx.v_price * lx.n_qty) / NULLIF(SUM(lx.n_qty), 0) AS v_price,
                    AVG(lx.n_discount)                                      AS n_discount,
                    SUM(lx.n_qty)                                           AS n_qty
                FROM tm_mutasi_hpp_material lx
                WHERE lx.i_type       = '07'
                    AND lx.e_table_name = 'tm_stb_cutting_new'
                    AND lx.id_document  = b.id_document
                    AND lx.id_material  = c.id_material
            ) AS d ON TRUE
            WHERE x.id_company = $id_company
                AND x.d_document BETWEEN '$dfrom' AND '$dto'
                AND x.i_status   = '6'
        ),

        masuk_pembelian AS (
            /* Transaksi Masuk QC Set (Cutting Pabrikan) */
            SELECT x.id_company, 
                '$i_type_group' AS i_type, 
                to_char(x.d_document, 'yyyymm') AS i_periode, 
                x.id AS id_document,  
                'tm_masuk_qcset_new' AS e_table_name, 
                'Masuk Dari Cutting Pabrikan' AS e_transaksi_name, 
                false AS f_out, 
                (x.d_document::date + coalesce(x.d_update, x.d_entry)::time) AS d_entry,
                b.id_panel_item AS id_product_master, 
                coalesce(d.v_price / SUM(b.n_quantity) OVER (PARTITION BY b.id_document, b.id_realisasi_item), 0) AS v_price,
                coalesce(d.n_discount,0) as n_disc,
                a.n_quantity AS n_qty
            FROM tm_masuk_qcset_new2 x
            INNER JOIN tm_masuk_qcset_item_new2  a ON (x.id = a.id_document)
            INNER JOIN tm_stb_cutting_item_new   b ON (a.id_stb_cutting_item = b.id)
            INNER JOIN tm_realisasi_cutting_item c ON (b.id_realisasi_item   = c.id)
            INNER JOIN LATERAL (
                SELECT
                    SUM(lx.v_price * lx.n_qty) / NULLIF(SUM(lx.n_qty), 0) AS v_price,
                    AVG(lx.n_discount)                                      AS n_discount,
                    SUM(lx.n_qty)                                           AS n_qty
                FROM tm_mutasi_hpp_material lx
                WHERE lx.i_type       = '07'
                    AND lx.e_table_name = 'tm_stb_cutting_new'
                    AND lx.id_document  = b.id_document
                    AND lx.id_material  = c.id_material
            ) AS d ON TRUE
            WHERE x.id_company = $id_company
                AND x.d_document BETWEEN '$dfrom' AND '$dto'
                AND x.i_status   = '6'
        ),

        masuk_non_makloon AS (
            /* Masuk Dari Retur Pengadaan Pabrikan */
            SELECT
                a.id_company,
                '$i_type_group'                              AS i_type,
                to_char(a.d_document, 'yyyymm')             AS i_periode,
                a.id                                         AS id_document,
                'tm_masuk_retur_pengadaan'                   AS e_table_name,
                'Masuk Dari Retur Pengadaan Pabrikan'        AS e_transaksi_name,
                false                                        AS f_out,
                (a.d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                b.id_panel_item                              AS id_product_master,
                COALESCE(v.v_price, 0)                       AS v_price,
                0                                            AS n_disc,
                SUM(b.n_qty_retur)                           AS n_qty
            FROM tm_masuk_retur_pengadaan a
            INNER JOIN tm_masuk_retur_pengadaan_item b ON (a.id = b.id_retur_masuk)
            INNER JOIN tr_bagian                     c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            LEFT JOIN LATERAL (
                SELECT DISTINCT ON (x.id_product_master)
                    x.id_product_master,
                    x.v_price
                FROM saldo x
                WHERE x.id_product_master = b.id_panel_item
                    AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                ORDER BY x.id_product_master, x.d_entry DESC
            ) v ON TRUE
            WHERE a.id_company = $id_company
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status   = '6'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11

            UNION ALL

            /* Adjustment In */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_adjustment, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_adjustment' AS e_table_name, 
                'Adjustment In' AS e_transaksi_name, 
                false AS f_out, 
                (a.d_adjustment::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, 
                b.id_panel_item AS id_product_master, 
                COALESCE(v.v_price, 0) AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity) AS n_qty
            FROM tm_adjustment_panel a
            INNER JOIN tm_adjustment_panel_item b ON (a.id = b.id_adjustment)
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            INNER JOIN tm_panel_item d ON d.id = b.id_panel_item AND d.f_status = 't'
            LEFT JOIN LATERAL (
                SELECT DISTINCT ON (x.id_product_master)
                    x.id_product_master,
                    x.v_price
                FROM saldo x
                WHERE x.id_product_master = b.id_panel_item 
                AND (a.d_adjustment::date + coalesce(a.d_update,a.d_entry)::time) >= x.d_entry
                ORDER BY id_product_master, d_entry DESC
            ) v ON TRUE
            WHERE a.id_company = $id_company
            AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            AND c.i_type IN ('$i_type_group')
            AND b.n_quantity > 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11
        ),

        keluar AS (
            /* Keluar ke Pengadaan Pabrikan */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_keluar_qcset, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_keluar_qcset' AS e_table_name, 
                'Keluar ke Pengadaan Pabrikan' AS e_transaksi_name, 
                true AS f_out, 
                (a.d_keluar_qcset::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                b.id_panel_item AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity_akhir) AS n_qty
            FROM tm_keluar_qcset a
            INNER JOIN tm_keluar_qcset_item   b  ON (a.id = b.id_keluar_qcset)
            INNER JOIN produksi.tm_panel_item bc ON (bc.id = b.id_panel_item AND bc.f_status = 't')
            INNER JOIN tr_bagian              c  ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            WHERE a.id_company = $id_company
                AND a.d_keluar_qcset BETWEEN '$dfrom' AND '$dto'
                AND a.i_status              = '6'
                AND a.id_jenis_barang_keluar = 1
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11

            UNION ALL

            /* Keluar Retur ke Pengadaan Pabrikan */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_keluar_qcset, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_keluar_qcset' AS e_table_name, 
                'Keluar Retur ke Pengadaan Pabrikan' AS e_transaksi_name, 
                true AS f_out, 
                (a.d_keluar_qcset::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                b.id_panel_item AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity_akhir) AS n_qty
            FROM tm_keluar_qcset a
            INNER JOIN tm_keluar_qcset_item   b  ON (a.id = b.id_keluar_qcset)
            INNER JOIN produksi.tm_panel_item bc ON (bc.id = b.id_panel_item AND bc.f_status = 't')
            INNER JOIN tr_bagian              c  ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            WHERE a.id_company = $id_company
                AND a.d_keluar_qcset BETWEEN '$dfrom' AND '$dto'
                AND a.i_status              = '6'
                AND a.id_jenis_barang_keluar = 2
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11

            UNION ALL

            /* Keluar Makloon Pengesetan */
            SELECT
                a.id_company,
                '$i_type_group'                              AS i_type,
                to_char(a.d_document, 'yyyymm')             AS i_periode,
                a.id                                         AS id_document,
                'tm_keluar_makloon_qcset_new'                AS e_table_name,
                'Keluar Makloon Pengesetan'                  AS e_transaksi_name,
                true                                         AS f_out,
                (a.d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                b.id_panel_item                              AS id_product_master,
                NULL::numeric                                AS v_price,
                0                                            AS n_disc,
                SUM(b.n_quantity)                            AS n_qty
            FROM tm_keluar_makloon_qcset_new a
            INNER JOIN tm_keluar_makloon_qcset_item_new b ON (a.id = b.id_document)
            INNER JOIN tr_bagian                        c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            WHERE a.id_company = $id_company
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status   = '6'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11

            UNION ALL

            /* Adjustment Out */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_adjustment, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_adjustment' AS e_table_name, 
                'Adjustment Out' AS e_transaksi_name, 
                true AS f_out, 
                (a.d_adjustment::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, 
                b.id_panel_item AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(abs(b.n_quantity)) AS n_qty
            FROM tm_adjustment_panel a
            INNER JOIN tm_adjustment_panel_item b ON (a.id = b.id_adjustment)
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            INNER JOIN tm_panel_item d ON d.id = b.id_panel_item AND d.f_status = 't'
            WHERE a.id_company = $id_company
            AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            AND c.i_type IN ('$i_type_group')
            AND b.n_quantity < 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11
        ),

        mutasi_tanpa_makloon AS (
            /* Gabungan semua transaksi KECUALI masuk makloon — 
            masuk makloon diproses terpisah karena butuh harga dari FIFO keluar */
            SELECT DISTINCT * FROM (
                SELECT * FROM saldo
                UNION ALL
                SELECT * FROM masuk_pembelian
                UNION ALL 
                SELECT * FROM masuk_non_makloon
                UNION ALL 
                SELECT * FROM keluar
            ) a
        ),

        stock_in_tahap1 AS (
            /* FIFO tahap 1: hanya dari saldo + pembelian + masuk non-makloon
            Tujuan: menghitung harga HPP untuk dokumen keluar makloon */
            SELECT 
                id_company, id_document, e_table_name, e_transaksi_name, 
                f_out, d_entry, id_product_master, n_qty, v_price, n_disc,
                ROW_NUMBER() OVER (
                    PARTITION BY id_product_master 
                    ORDER BY 
                        CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' THEN 1 ELSE 2 END ASC, 
                        d_entry ASC, id_document ASC       
                ) AS fifo_rank,
                COALESCE(SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY 
                        CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' THEN 1 ELSE 2 END ASC, 
                        d_entry ASC, id_document ASC
                    ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                ), 0) AS cum_start,
                SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY 
                        CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' THEN 1 ELSE 2 END ASC, 
                        d_entry ASC, id_document ASC
                ) AS cum_end
            FROM mutasi_tanpa_makloon 
            WHERE f_out = false AND n_qty > 0
        ),

        stock_out_tahap1 AS (
            SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                COALESCE(SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY d_entry, id_document 
                    ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                ), 0) AS cum_start,
                SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY d_entry, id_document
                ) AS cum_end
            FROM mutasi_tanpa_makloon 
            WHERE f_out = true
        ),

        allocation_tahap1 AS (
            /* Alokasi FIFO untuk SEMUA keluar, termasuk keluar makloon */
            SELECT 
                i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, 
                i.d_entry, i.id_product_master, i.v_price, i.n_disc, i.n_qty AS n_qty_in,
                i.fifo_rank, 
                o.id_document AS id_document_out, 
                o.e_table_name AS e_table_name_out, 
                o.e_transaksi_name AS e_transaksi_name_out,
                o.d_entry AS d_entry_out, 
                CASE 
                    WHEN o.id_product_master IS NOT NULL THEN
                        LEAST(i.n_qty, GREATEST(0, LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                    ELSE 0 
                END AS n_qty_allocated
            FROM stock_in_tahap1 i
            LEFT JOIN stock_out_tahap1 o 
                ON i.id_product_master = o.id_product_master 
                AND i.cum_start < o.cum_end 
                AND i.cum_end > o.cum_start
        ),

        /* ============================================================
        CIRCULAR FIFO:
        Hitung harga per unit weighted average untuk setiap 
        dokumen keluar makloon, berdasarkan alokasi FIFO tahap 1.
        Harga ini akan diwariskan ke masuk makloon yang mereferensikan
        dokumen keluar tersebut.
        ============================================================ */
        /* ============================================================
        HARGA KELUAR MAKLOON PER MATERIAL
        Weighted avg harga FIFO per (dokumen keluar, id_panel_keluar).
        Ini adalah "harga asal" sebelum proses konversi material.
        ============================================================ */
        harga_keluar_makloon_qcset AS (
            SELECT 
                id_document_out                                          AS id_keluar_makloon,
                id_product_master                                        AS id_panel_keluar,
                CASE 
                    WHEN SUM(n_qty_allocated) > 0 
                    THEN SUM(v_price * n_qty_allocated) / SUM(n_qty_allocated)
                    ELSE 0 
                END                                                      AS v_price_avg,
                SUM(n_qty_allocated)                                     AS n_qty_keluar
            FROM allocation_tahap1
            WHERE n_qty_allocated > 0
                AND e_table_name_out = 'tm_keluar_makloon_qcset_new'
            GROUP BY id_document_out, id_product_master
        ),
        /* ============================================================
        harga referensi material keluar yang sudah menjadi HPP
        ============================================================ */
        harga_referensi AS (
            SELECT DISTINCT ON (id_document, id_panel_item, e_table_name, d_entry) id_document, id_panel_item, e_table_name, d_entry, v_price  
            FROM tm_mutasi_hpp_panel h
            WHERE h.v_price > 0
                AND id_company = $id_company AND i_type = '$i_type_group'
            ORDER BY d_entry
        ),
        /* ============================================================
        MASUK MAKLOON: gabungkan qty dari tm_masuk_makloon
        dengan harga circular yang sudah dihitung di atas
        ============================================================ */
        masuk_makloon AS (
            /* Masuk Dari Makloon Pengesetan Pabrikan */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_document, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_masuk_makloonqcset' AS e_table_name, 
                'Masuk Dari Makloon Pengesetan Pabrikan' AS e_transaksi_name, 
                false AS f_out, 
                (a.d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                b.id_panel_item AS id_product_master, 
                COALESCE(hkp.v_price_avg, r.v_price, 0) AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity) AS n_qty
            FROM tm_masuk_makloonqcset a
            INNER JOIN tm_masuk_makloonqcset_item b ON (a.id = b.id_document)
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            -- Circular join: cari harga dari keluar makloon packing yang jadi referensi item ini
            LEFT JOIN harga_keluar_makloon_qcset hkp
                ON  hkp.id_keluar_makloon  = b.id_document_reff
                AND hkp.id_panel_keluar  = b.id_panel_item
            LEFT JOIN harga_referensi r
                ON  r.id_document = b.id_document_reff
                AND r.e_table_name  = 'tm_keluar_makloon_qcset_new'
                AND r.id_panel_item = b.id_panel_item
            WHERE a.id_company = $id_company
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11
        ),

        mutasi AS (
            /* Gabung semua mutasi termasuk masuk makloon yang sudah diisi harga circular */
            SELECT DISTINCT * FROM (
                SELECT * FROM saldo
                UNION ALL
                SELECT * FROM masuk_pembelian
                UNION ALL 
                SELECT * FROM masuk_non_makloon
                UNION ALL
                SELECT * FROM masuk_makloon    -- << harga circular sudah masuk di sini
                UNION ALL 
                SELECT * FROM keluar
            ) a
        ),

        stock_in AS (
            SELECT 
                id_company, id_document, e_table_name, e_transaksi_name, 
                f_out, d_entry, id_product_master, n_qty, v_price, n_disc,
                ROW_NUMBER() OVER (
                    PARTITION BY id_product_master 
                    ORDER BY 
                        CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' THEN 1 ELSE 2 END ASC, 
                        d_entry ASC, id_document ASC       
                ) AS fifo_rank,
                COALESCE(SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY 
                        CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' THEN 1 ELSE 2 END ASC, 
                        d_entry ASC, id_document ASC
                    ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                ), 0) AS cum_start,
                SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY 
                        CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' THEN 1 ELSE 2 END ASC, 
                        d_entry ASC, id_document ASC
                ) AS cum_end
            FROM mutasi WHERE f_out = false AND n_qty > 0
        ),

        stock_out AS (
            SELECT
                id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                COALESCE(SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY d_entry, id_document 
                    ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                ), 0) AS cum_start,
                SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY d_entry, id_document
                ) AS cum_end
            FROM mutasi 
            WHERE f_out = true
        ),

        allocation AS (
            SELECT 
                i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, 
                i.d_entry, i.id_product_master, i.v_price, i.n_disc, i.n_qty AS n_qty_in,
                i.fifo_rank, 
                o.id_document AS id_document_out, 
                o.e_table_name AS e_table_name_out, 
                o.e_transaksi_name AS e_transaksi_name_out,
                o.d_entry AS d_entry_out, 
                CASE 
                    WHEN o.id_product_master IS NOT NULL THEN
                        LEAST(i.n_qty, GREATEST(0, LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                    ELSE 0 
                END AS n_qty_allocated
            FROM stock_in i
            LEFT JOIN stock_out o 
                ON i.id_product_master = o.id_product_master 
                AND i.cum_start < o.cum_end 
                AND i.cum_end > o.cum_start
        ),

        delete_hpp AS (
            DELETE FROM produksi.tm_mutasi_hpp_panel
            WHERE id_company = $id_company 
                AND i_type = '$i_type_group' 
                AND i_periode = '$i_periode'
            RETURNING 1
        ),

        insert_hpp AS (
            INSERT INTO produksi.tm_mutasi_hpp_panel(
                id_company, i_type, i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_panel_item, v_price, n_discount, n_qty
            )
            SELECT id_company, '$i_type_group' AS i_type, 
                to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, 
                COALESCE(n_disc, 0) AS n_disc, n_qty 
            FROM stock_in
            UNION ALL
            SELECT id_company, '$i_type_group' AS i_type, 
                to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, 
                e_transaksi_name_out, true AS f_out, d_entry_out, id_product_master, v_price, 
                COALESCE(n_disc, 0) AS n_disc, sum(n_qty_allocated) AS n_qty_allocated 
            FROM allocation WHERE n_qty_allocated > 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11
            ON CONFLICT (id_company, i_type, i_periode, id_panel_item, d_entry, v_price, id_document, e_table_name, e_transaksi_name) 
            DO NOTHING
            RETURNING 2
        ),

        delete_next_saldo AS (
            DELETE FROM tm_mutasi_saldo_awal_hpp_panel 
            WHERE id_company = $id_company 
                AND i_type = '$i_type_group' 
                AND i_periode = to_char(to_date('$i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
            RETURNING 3
        ),

        insert_next_saldo AS (
            INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_panel(
                id_company, i_type, i_periode, id_panel_item, d_entry, v_price, n_discount, n_saldo_awal
            )
            SELECT id_company, '$i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp(l1.next_periode || '01', 'YYYYMMDD')::timestamp 
                    + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) 
                    * interval '1 millisecond')
                ) AS d_entry_new,
                v_price, COALESCE(n_disc, 0) AS n_disc, sahir
            FROM (
                SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, 
                    v_price, n_disc, 
                    MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                FROM allocation
                GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                ORDER BY id_company, id_product_master, fifo_rank_final
            ) AS x , 
            LATERAL (
                SELECT to_char(to_date('$i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode
            ) AS l1
            WHERE sahir > 0
            RETURNING 4
        ),

        delete_harga_cutting AS (
            DELETE FROM produksi.tr_material_price_hpp
            WHERE id_company = $id_company 
                AND i_type = '07' 
                AND e_periode = '$i_periode'
            RETURNING 5
        ),

        insert_harga_cutting AS (
            INSERT INTO produksi.tr_material_price_hpp
                (id_company, i_type, e_periode, d_transaction, id_material, v_price, n_disc, n_qty)
            SELECT id_company, '07' AS i_type, 
                to_char(d_entry_out, 'yyyymm') AS e_periode, d_entry_out, id_product_master, 
                v_price, COALESCE(n_disc, 0) AS n_disc, sum(n_qty_allocated) AS n_qty_allocated
            FROM allocation 
            WHERE n_qty_allocated > 0 
                AND e_table_name_out = 'tm_stb_material_cutting_new'
            GROUP BY 1,3,4,5,6,7
            ON CONFLICT (id_company, i_type, e_periode, id_material, v_price, d_transaction) 
            DO NOTHING
            RETURNING 6
        )

        SELECT * FROM delete_hpp
        UNION ALL
        SELECT * FROM insert_hpp
        UNION ALL
        SELECT * FROM delete_next_saldo
        UNION ALL
        SELECT * FROM insert_next_saldo
        UNION ALL
        SELECT * FROM delete_harga_cutting
        UNION ALL
        SELECT * FROM insert_harga_cutting                
        ORDER BY 1 ASC;
    SQL;

    return $__sql;
}
