<?php

/** 
 * hasil generate claude ai
 * 
 * 
 */

// require APPPATH . 'models/' . $global['folder'] . '/Mmaster.php';  


function sql_mutasi_finishing($id_company, $i_periode, $dfrom, $dto, $i_type_group)
{
    $__sql = <<<SQL
            WITH saldo AS (
                SELECT
                    id_company, '$i_type_group' AS i_type, 0 AS id_document,
                    'tm_mutasi_saldo_awal_hpp_product' AS e_table_name,
                    'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry,
                    id_product AS id_product_master,
                    n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM tm_mutasi_saldo_awal_hpp_product
                WHERE id_company = $id_company
                    AND i_periode = '$i_periode'
                    AND i_type = '$i_type_group'
            ),

            /* ============================================================
            MASUK NON-MAKLOON
            Semua transaksi masuk KECUALI tm_masuk_makloon_packing.
            Harga dari referensi dokumen atau lateral join ke saldo.
            ============================================================ */
            masuk_non_makloon AS (
                /* Penerimaan Finishing (D, Y) */
                SELECT
                    id_company, '$i_type_group' AS i_type, id_document,
                    'tm_masuk_qc' AS e_table_name,
                    'Penerimaan Finishing (D, Y)' AS e_transaksi_name,
                    false AS f_out, a.d_entry,
                    a.id_product AS id_product_master,
                    n_qty, COALESCE(a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT
                        a.id_company, a.d_document, a.id AS id_document,
                        (d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        b.id_product, m.v_price, SUM(b.n_quantity) AS n_qty
                    FROM tm_masuk_qc a
                    INNER JOIN (
                        SELECT DISTINCT id_company, id_document, id_product, n_quantity
                        FROM produksi.tm_masuk_qc_item
                        WHERE id_company = $id_company
                        ORDER BY id_document
                    ) b ON (a.id = b.id_document)
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m
                        ON m.id_document = a.id_reff
                        AND m.e_table_name = 'tm_keluar_jahit'
                        AND m.id_product = b.id_product
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_type = '$i_type_group'
                    GROUP BY 1,2,3,4,5,6
                ) AS a

                UNION ALL

                /* Penerimaan Finishing (Retur) */
                SELECT
                    id_company, '$i_type_group' AS i_type, id_document,
                    'tm_masuk_retur_wip' AS e_table_name,
                    'Penerimaan Finishing (Retur)' AS e_transaksi_name,
                    false AS f_out, a.d_entry,
                    a.id_product AS id_product_master,
                    n_qty, COALESCE(v.v_price, a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT
                        a.id_company, a.d_document, a.id AS id_document,
                        (d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        d.id_product_base AS id_product, m.v_price, SUM(b.n_quantity) AS n_qty
                    FROM tm_masuk_retur_wip a
                    INNER JOIN tm_masuk_retur_wip_item b ON (a.id = b.id_document)
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tr_product_wip d ON b.id_product_wip = d.id
                    LEFT JOIN tm_mutasi_hpp_product m
                        ON m.id_document = a.id_document_reff
                        AND m.e_table_name = 'tm_retur_produksi_gdjd'
                        AND m.id_product = d.id_product_base
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_type = '$i_type_group'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price
                    FROM saldo x
                    WHERE x.id_product_master = a.id_product
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                        AND x.i_type = '$i_type_group'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v ON true

                UNION ALL

                /* Masuk Adjustment (qty positif) */
                SELECT
                    a.id_company, '$i_type_group' AS i_type, a.id AS id_document,
                    'tm_adjustment_jadi' AS e_table_name,
                    'ADJUSTMENT' AS e_transaksi_name,
                    false AS f_out,
                    concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_product_base AS id_product_master,
                    SUM(b.n_quantity) AS n_qty,
                    COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc
                FROM produksi.tm_adjustment_jadi a
                INNER JOIN produksi.tm_adjustment_jadi_item b ON a.id = b.id_adjustment
                INNER JOIN produksi.tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                INNER JOIN produksi.tr_product_wip d ON (d.id_product_base = b.id_product_base)
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price
                    FROM saldo x
                    WHERE x.id_product_master = d.id_product_base
                        AND concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                        AND x.i_type = '$i_type_group'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v ON true
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                    AND c.i_type IN ('$i_type_group') AND b.n_quantity > 0
                GROUP BY 1,2,3,4,5,6,7,8,10
            ),

            /* ============================================================
            KELUAR (semua jenis keluar termasuk keluar makloon packing)
            ============================================================ */
            keluar AS (
                /* STB Finishing */
                SELECT
                    id_company, '$i_type_group' AS i_type, id_document,
                    'tm_keluar_qc' AS e_table_name,
                    'STB Finishing' AS e_transaksi_name,
                    true AS f_out, a.d_entry,
                    a.id_product AS id_product_master,
                    SUM(n_quantity_product) AS n_qty,
                    NULL::numeric AS v_price, NULL::numeric AS n_disc
                FROM (
                    SELECT
                        a.id_company, a.d_keluar_qc AS d_document, a.id AS id_document,
                        (a.d_keluar_qc::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        b.id_product, b.n_quantity_product
                    FROM tm_keluar_qc a
                    INNER JOIN tm_keluar_qc_item b ON (a.id = b.id_keluar_qc)
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    WHERE a.id_company = $id_company
                        AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_type = '$i_type_group'
                    UNION ALL
                    SELECT
                        a.id_company, a.d_keluar_qc AS d_document, a.id AS id_document,
                        (a.d_keluar_qc::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        b.id_product, cc.n_quantity_bundling_kirim AS n_quantity_product
                    FROM tm_keluar_qc a
                    INNER JOIN tm_keluar_qc_item b ON (a.id = b.id_keluar_qc)
                    INNER JOIN produksi.tm_keluar_qc_bundling cc
                        ON cc.id_keluar_qc = a.id AND cc.id_keluar_qc_item = b.id
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    WHERE a.id_company = $id_company
                        AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_type = '$i_type_group'
                ) AS a
                GROUP BY 1,2,3,4,5,6,7,8

                UNION ALL

                /* STB Repair (X) */
                SELECT
                    id_company, '$i_type_group' AS i_type, id_document,
                    'tm_retur_keluar_wip' AS e_table_name,
                    'STB Repair (X)' AS e_transaksi_name,
                    true AS f_out, a.d_entry,
                    a.id_product AS id_product_master,
                    SUM(n_quantity) AS n_qty,
                    NULL::numeric AS v_price, NULL::numeric AS n_disc
                FROM (
                    SELECT
                        a.id_company, a.d_document, a.id AS id_document,
                        (a.d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        b.id_product, b.n_quantity
                    FROM tm_retur_keluar_wip a
                    INNER JOIN tm_retur_keluar_wip_item b ON (a.id = b.id_document)
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_type = '$i_type_group'
                ) AS a
                GROUP BY 1,2,3,4,5,6,7,8

                UNION ALL

                /* Surat Jalan Keluar Ke Makloon Packing */
                SELECT
                    id_company, '$i_type_group' AS i_type, id_document,
                    'tm_keluar_makloon_packing' AS e_table_name,
                    'Surat Jalan Keluar Ke Makloon' AS e_transaksi_name,
                    true AS f_out, a.d_entry,
                    a.id_product_base AS id_product_master,
                    SUM(n_quantity) AS n_qty,
                    NULL::numeric AS v_price, NULL::numeric AS n_disc
                FROM (
                    SELECT
                        a.id_company, a.d_document, a.id AS id_document,
                        (a.d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        b.id_product_base, b.n_quantity
                    FROM tm_keluar_makloon_packing a
                    INNER JOIN tm_keluar_makloon_packing_item b ON (a.id = b.id_document)
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_type = '$i_type_group'
                ) AS a
                GROUP BY 1,2,3,4,5,6,7,8

                UNION ALL

                /* Keluar Adjustment (qty negatif) */
                SELECT
                    a.id_company, '$i_type_group' AS i_type, a.id AS id_document,
                    'tm_adjustment_jadi' AS e_table_name,
                    'ADJUSTMENT' AS e_transaksi_name,
                    true AS f_out,
                    concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_product_base AS id_product_master,
                    SUM(b.n_quantity) AS n_qty,
                    COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc
                FROM produksi.tm_adjustment_jadi a
                INNER JOIN produksi.tm_adjustment_jadi_item b ON a.id = b.id_adjustment
                INNER JOIN produksi.tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                INNER JOIN produksi.tr_product_wip d ON (d.id_product_base = b.id_product_base)
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price
                    FROM saldo x
                    WHERE x.id_product_master = d.id_product_base
                        AND concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                        AND x.i_type = '$i_type_group'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v ON true
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                    AND c.i_type IN ('$i_type_group') AND b.n_quantity < 0
                GROUP BY 1,2,3,4,5,6,7,8,10
            ),

            /* ============================================================
            TAHAP 1: FIFO tanpa masuk makloon packing
            Tujuan: menghitung harga FIFO untuk dokumen keluar makloon
            packing, yang kemudian diwariskan secara circular ke masuk
            makloon packing.
            ============================================================ */
            mutasi_tanpa_makloon AS (
                SELECT * FROM saldo WHERE n_qty > 0
                UNION ALL
                SELECT * FROM masuk_non_makloon
                UNION ALL
                SELECT * FROM keluar
            ),

            stock_in_tahap1 AS (
                SELECT
                    id_company, id_document, e_table_name, e_transaksi_name,
                    f_out, d_entry, id_product_master, n_qty, v_price, n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master
                        ORDER BY
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_product' THEN 1 ELSE 2 END ASC,
                            d_entry ASC, id_document ASC
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master
                        ORDER BY
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_product' THEN 1 ELSE 2 END ASC,
                            d_entry ASC, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master
                        ORDER BY
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_product' THEN 1 ELSE 2 END ASC,
                            d_entry ASC, id_document ASC
                    ) AS cum_end
                FROM mutasi_tanpa_makloon
                WHERE f_out = false AND n_qty > 0
            ),

            stock_out_tahap1 AS (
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
                FROM mutasi_tanpa_makloon
                WHERE f_out = true
            ),

            allocation_tahap1 AS (
                SELECT
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name,
                    i.d_entry, i.id_product_master, i.v_price, i.n_disc,
                    i.n_qty AS n_qty_in, i.fifo_rank,
                    o.id_document AS id_document_out,
                    o.e_table_name AS e_table_name_out,
                    o.e_transaksi_name AS e_transaksi_name_out,
                    o.d_entry AS d_entry_out,
                    CASE
                        WHEN o.id_product_master IS NOT NULL THEN
                            LEAST(i.n_qty, GREATEST(0,
                                LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)
                            ))
                        ELSE 0
                    END AS n_qty_allocated
                FROM stock_in_tahap1 i
                LEFT JOIN stock_out_tahap1 o
                    ON  i.id_product_master = o.id_product_master
                    AND i.cum_start < o.cum_end
                    AND i.cum_end > o.cum_start
            ),

            /* ============================================================
            CIRCULAR FIFO: harga keluar makloon packing
            Weighted average harga per unit dari alokasi FIFO tahap 1
            untuk setiap dokumen keluar makloon packing.
            Karena 1→1 (kode barang sama), cukup 1 harga per
            (id_document_out, id_product_master).
            ============================================================ */
            harga_keluar_makloon_packing AS (
                SELECT
                    id_document_out                                          AS id_keluar_makloon_packing,
                    id_product_master,
                    CASE
                        WHEN SUM(n_qty_allocated) > 0
                        THEN SUM(v_price * n_qty_allocated) / SUM(n_qty_allocated)
                        ELSE 0
                    END                                                      AS v_price_avg
                FROM allocation_tahap1
                WHERE n_qty_allocated > 0
                    AND e_table_name_out = 'tm_keluar_makloon_packing'
                GROUP BY id_document_out, id_product_master
            ),
            /* ============================================================
            harga referensi material keluar yang sudah menjadi HPP
            ============================================================ */
            harga_referensi AS (
                SELECT DISTINCT ON (id_document, id_product, e_table_name, d_entry) id_document, id_product, e_table_name, d_entry, v_price  
                FROM tm_mutasi_hpp_product h
                WHERE h.v_price > 0
                    AND id_company = $id_company AND i_type = '$i_type_group'
                ORDER BY d_entry
            ),
            /* ============================================================
            MASUK MAKLOON PACKING: harga circular dari keluar referensi
            id_document_reff ada di level item (tm_masuk_makloon_packing_item)
            dan mereferensikan tm_keluar_makloon_packing.
            Karena 1→1, harga langsung diambil dari harga_keluar_makloon_packing
            berdasarkan (id_document_reff, id_product_base).
            Fallback ke 0 jika tidak ditemukan (dokumen keluar di luar periode).
            ============================================================ */
            masuk_makloon_packing AS (
                SELECT
                    a.id_company, '$i_type_group' AS i_type,
                    a.id AS id_document,
                    'tm_masuk_makloon_packing' AS e_table_name,
                    'Surat Jalan Masuk Dari Makloon' AS e_transaksi_name,
                    false AS f_out,
                    (a.d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                    b.id_product AS id_product_master,
                    SUM(b.n_quantity) AS n_qty,
                    -- Circular: ambil harga dari dokumen keluar yang direferensikan
                    COALESCE(hkp.v_price_avg, r.v_price, 0) AS v_price,
                    0 AS n_disc
                FROM tm_masuk_makloon_packing a
                INNER JOIN tm_masuk_makloon_packing_item b ON (a.id = b.id_document)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                -- Circular join: cari harga dari keluar makloon packing yang jadi referensi item ini
                LEFT JOIN harga_keluar_makloon_packing hkp
                    ON  hkp.id_keluar_makloon_packing = b.id_document_reff
                    AND hkp.id_product_master         = b.id_product
                LEFT JOIN harga_referensi r
                    ON  r.id_document = b.id_document_reff
                    AND r.e_table_name  = 'tm_keluar_makloon_packing'
                    AND r.id_product    = b.id_product
                WHERE a.id_company = $id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    AND c.i_type = '$i_type_group'
                GROUP BY 1,2,3,4,5,6,7,8,10
            ),

            /* ============================================================
            MUTASI FINAL: gabung semua termasuk masuk makloon packing
            yang sudah berisi harga circular
            ============================================================ */
            mutasi AS (
                SELECT * FROM saldo WHERE n_qty > 0
                UNION ALL
                SELECT * FROM masuk_non_makloon
                UNION ALL
                SELECT * FROM masuk_makloon_packing   -- << harga circular sudah masuk di sini
                UNION ALL
                SELECT * FROM keluar
            ),

            stock_in AS (
                SELECT
                    id_company, id_document, e_table_name, e_transaksi_name,
                    f_out, d_entry, id_product_master, n_qty, v_price, n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master
                        ORDER BY
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_product' THEN 1 ELSE 2 END ASC,
                            d_entry ASC, id_document ASC
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master
                        ORDER BY
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_product' THEN 1 ELSE 2 END ASC,
                            d_entry ASC, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master
                        ORDER BY
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_product' THEN 1 ELSE 2 END ASC,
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
                    i.d_entry, i.id_product_master, i.v_price, i.n_disc,
                    i.n_qty AS n_qty_in, i.fifo_rank,
                    o.id_document AS id_document_out,
                    o.e_table_name AS e_table_name_out,
                    o.e_transaksi_name AS e_transaksi_name_out,
                    o.d_entry AS d_entry_out,
                    CASE
                        WHEN o.id_product_master IS NOT NULL THEN
                            LEAST(i.n_qty, GREATEST(0,
                                LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)
                            ))
                        ELSE 0
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o
                    ON  i.id_product_master = o.id_product_master
                    AND i.cum_start < o.cum_end
                    AND i.cum_end > o.cum_start
            ),

            delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_product
                WHERE id_company = $id_company
                    AND i_type = '$i_type_group'
                    AND i_periode = '$i_periode'
                RETURNING 1
            ),

            insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_product(
                    id_company, i_type, i_periode, id_document, e_table_name,
                    e_transaksi_name, f_out, d_entry, id_product, v_price, n_discount, n_qty
                )
                SELECT
                    id_company, '$i_type_group' AS i_type,
                    to_char(d_entry, 'yyyymm') AS i_periode,
                    id_document, e_table_name, e_transaksi_name,
                    f_out, d_entry, id_product_master, v_price, n_disc, n_qty
                FROM stock_in
                UNION ALL
                SELECT
                    id_company, '$i_type_group' AS i_type,
                    to_char(d_entry_out, 'yyyymm') AS i_periode,
                    id_document_out, e_table_name_out, e_transaksi_name_out,
                    true AS f_out, d_entry_out, id_product_master,
                    v_price, n_disc, SUM(n_qty_allocated) AS n_qty_allocated
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            ),

            delete_next_saldo AS (
                DELETE FROM tm_mutasi_saldo_awal_hpp_product
                WHERE id_company = $id_company
                    AND i_type = '$i_type_group'
                    AND i_periode = to_char(to_date('$i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                RETURNING 3
            ),

            insert_next_saldo AS (
                INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_product(
                    id_company, i_type, i_periode, id_product, d_entry, v_price, n_discount, n_saldo_awal
                )
                SELECT
                    id_company, '$i_type_group', l1.next_periode, id_product_master,
                    (
                        to_timestamp(l1.next_periode || '01', 'YYYYMMDD')::timestamp
                        + (ROW_NUMBER() OVER (
                            PARTITION BY id_product_master ORDER BY fifo_rank_final ASC
                        ) * interval '1 millisecond')
                    ) AS d_entry_new,
                    v_price, n_disc, sahir
                FROM (
                    SELECT
                        id_company, id_product_master,
                        MAX(fifo_rank) AS fifo_rank_final,
                        v_price, n_disc,
                        MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x,
                LATERAL (
                    SELECT to_char(
                        to_date('$i_periode', 'YYYYMM') + interval '1 month',
                        'YYYYMM'
                    ) AS next_periode
                ) AS l1
                WHERE sahir > 0
                RETURNING 4
            )

            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 ASC;
    SQL;

    return $__sql;
}
