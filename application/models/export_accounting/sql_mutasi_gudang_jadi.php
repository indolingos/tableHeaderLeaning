<?php

/** 
 * hasil generate claude ai
 * 
 * 
 */

// require APPPATH . 'models/' . $global['folder'] . '/Mmaster.php';  


function sql_mutasi_gudang_jadi($id_company, $i_periode, $dfrom, $dto, $i_type_group)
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
                /** transaksi masuk */
                SELECT id_company, '$i_type_group' AS i_type, id_document, 'tm_masuk_gudang_jadi' AS e_table_name, 'Terima Dari Packing' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product_base, m.v_price, 
                        sum(b.n_quantity) AS n_qty
                        /* sum(coalesce(m.n_qty, b.n_quantity, 0)) AS n_qty */
                    FROM tm_masuk_gudang_jadi a
                    INNER JOIN tm_masuk_gudang_jadi_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tm_keluar_qc d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian e ON e.i_bagian = d.i_bagian AND e.id_company = d.id_company
                    INNER JOIN tr_type f ON f.i_type = e.i_type
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_document_reff AND m.e_table_name = 'tm_keluar_qc' AND m.id_product = b.id_product_base
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a                
                UNION ALL
                SELECT id_company, '$i_type_group' AS i_type, id_document, 'tm_masuk_gudang_jadi' AS e_table_name, 'Terima Dari Finishing' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_gudang_jadi a
                    INNER JOIN tm_masuk_gudang_jadi_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tm_keluar_qc d ON d.id = a.id_document_reff
                    INNER JOIN tr_bagian e ON e.i_bagian = d.i_bagian AND e.id_company = d.id_company
                    INNER JOIN tr_type f ON f.i_type = e.i_type
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_document_reff AND m.e_table_name = 'tm_keluar_qc' AND m.id_product = b.id_product_base
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND f.i_group = '23'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT id_company, '$i_type_group' AS i_type, id_document, 'tm_bbm_retur' AS e_table_name, 'Retur Toko/Distributor' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product AS id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_bbm_retur a
                    INNER JOIN tm_bbm_retur_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_referensi AND m.e_table_name = 'tm_retur_penjualan' AND m.id_product = b.id_product
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT id_company, '$i_type_group' AS i_type, id_document, 'tm_btb_distributor' AS e_table_name, 'Dari Pembelian' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product AS id_product_base, m.v_price, sum(b.n_quantity) AS n_qty
                    FROM tm_btb_distributor a
                    INNER JOIN tm_btb_distributor_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = b.id_op_distributor AND m.e_table_name = 'tm_opbb_distributor' AND m.id_product = b.id_product
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                UNION ALL
                SELECT a.id_company, '$i_type_group' AS i_type, id_document, 'tm_pb' AS e_table_name, 'Retur Cabang' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(v.v_price, a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_product AS id_product_base, b.v_price, sum(b.n_receive) AS n_qty
                    FROM tm_pb a
                    INNER JOIN tm_pb_item b ON a.id = b.id_document
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian_receive
                    WHERE a.id_company = $id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                    GROUP BY 1,2,3,4,5,6
                ) AS a
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = a.id_product_base AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = '$i_type_group'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v on true
                UNION ALL
                SELECT id_company, '$i_type_group' AS i_type, id_document, 'tm_konversi_stock' AS e_table_name, 'Konversi Stock' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(v.v_price, a.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry,
                        a.id_product_base AS id_product_base, 0 AS v_price, sum(a.n_quantity) AS n_qty
                    FROM produksi.tm_konversi_stock a
                    INNER JOIN produksi.tr_bagian c on (c.i_bagian = a.i_bagian and c.id_company = a.id_company)
                    WHERE a.id_company = $id_company
                        AND id_jenis_konversi = 2 /* Banyak Barang Ke 1 */
                        AND i_status = '6'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1,2,3
                    UNION ALL 
                    SELECT b.id_company, b.d_document, b.id AS id_document, (d_document::date + coalesce(b.d_update, b.d_entry)::time) AS d_entry,
                        a.id_product_base_item AS id_product_base, 0 AS v_price, sum(a.n_quantity) AS n_qty
                    FROM produksi.tm_konversi_stock_item a
                    INNER JOIN produksi.tm_konversi_stock b on b.id = a.id_document
                    INNER JOIN produksi.tr_bagian c on (c.i_bagian = b.i_bagian and c.id_company = b.id_company)
                    WHERE b.id_company = $id_company
                        AND id_jenis_konversi = 1 /* 1 Barang Ke Banyak */
                        AND b.i_status = '6'
                        AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    GROUP BY 1,2,3, a.id_product_base_item
                ) AS a
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = a.id_product_base 
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                        AND x.v_price > 0
                    ORDER BY id_product_master, d_entry DESC
                ) AS v on true 
                UNION ALL
                /** adjustment in */
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, a.id AS id_document, 'tm_adjustment' AS e_table_name, 'Adjustment In' AS e_transaksi_name, 
                    false AS f_out, (d_adjustment::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, b.id_product_base, sum(n_quantity) AS n_qty, 
                    COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc
                FROM tm_adjustment_jadi a
                INNER JOIN tm_adjustment_jadi_item b ON (a.id = b.id_adjustment)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                INNER JOIN tr_product_base d ON d.id = b.id_product_base AND d.f_status = 't'
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = d.id AND concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                    ORDER BY id_product_master, d_entry DESC
                ) v ON TRUE
                WHERE a.id_company = $id_company
                AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6'
                AND c.i_type = '04'
                AND b.n_quantity > 0
                GROUP BY 1,2,3,4,5,6,7,8, v.v_price
                /** adjustment in */
                /** transaksi masuk */
            ),

            /* ============================================================
            KELUAR (semua jenis keluar termasuk keluar makloon packing)
            ============================================================ */
            keluar AS (
                /** transaksi keluar */
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, a.id AS id_document, 'tm_sj' AS e_table_name, 'Pelanggan' AS e_transaksi_name, 
                    true AS f_out, (a.d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, 
                    sum(n_quantity) AS n_qty, null::numeric AS v_price, null::numeric AS n_disc
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON b.id_document = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                INNER JOIN produksi.tm_spb d on (a.id_document_reff = d.id)
                WHERE a.id_company = $id_company
                    AND a.id_jenis_barang_keluar = '1' 
                    AND c.i_type = '04'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    AND a.f_jasa = 'f' AND d.f_kons = 'f'
                GROUP BY 1,2,3,4,5,6,7,8
                UNION ALL
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, a.id AS id_document, 'tm_retur_produksi_gdjd' AS e_table_name, 'Retur Packing' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, sum(n_quantity) AS n_qty, null::numeric AS v_price, null::numeric AS n_disc
                FROM tm_retur_produksi_gdjd a
                INNER JOIN tm_retur_produksi_gdjd_item b ON b.id_document = a.id
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,8
                UNION ALL
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, a.id AS id_document, 'tm_retur_pembelian_distributor' AS e_table_name, 'Retur Supplier' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product_base, sum(n_quantity) AS n_qty, null::numeric AS v_price, null::numeric AS n_disc
                FROM tm_retur_pembelian_distributor a
                INNER JOIN tm_retur_pembelian_distributor_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,8
                UNION ALL
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, a.id AS id_document, 'tm_sjp' AS e_table_name, 'Kirim Cabang' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, sum(n_quantity) AS n_qty, null::numeric AS v_price, null::numeric AS n_disc
                FROM tm_sjp a
                INNER JOIN tm_sjp_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.id = a.id_bagian
                WHERE a.id_company = $id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,8
                UNION ALL
                /** konversi stok */
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, a.id AS id_document, 'tm_konversi_stock' AS e_table_name, 'Konversi Stock' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    a.id_product_base, sum(n_quantity) AS n_qty, null::numeric AS v_price, null::numeric AS n_disc
                FROM tm_konversi_stock a
                WHERE id_company = $id_company
                    AND id_jenis_konversi = 1
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,8
                UNION ALL 
                SELECT b.id_company AS id_company, '$i_type_group' AS i_type, b.id AS id_document, 'tm_konversi_stock' AS e_table_name, 'Konversi Stock' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(b.d_update, b.d_entry)::time) AS d_entry, 
                    a.id_product_base_item AS id_product_base, sum(a.n_quantity) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_konversi_stock_item a
                INNER JOIN tm_konversi_stock b ON b.id = a.id_document
                WHERE id_jenis_konversi = 2
                    AND b.id_company = $id_company
                    AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    AND b.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,8
                /** konversi stok */
                UNION ALL
                /** adjustment out */
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, a.id AS id_document, 'tm_adjustment' AS e_table_name, 'Adjustment Out' AS e_transaksi_name, 
                    true AS f_out, (d_adjustment::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, b.id_product_base, sum(abs(n_quantity)) AS n_qty, 
                    COALESCE(v.v_price) AS v_price, 0 AS n_disc
                FROM tm_adjustment_jadi a
                INNER JOIN tm_adjustment_jadi_item b ON (a.id = b.id_adjustment)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                INNER JOIN tr_product_base d ON d.id = b.id_product_base AND d.f_status = 't'
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = d.id AND concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                    ORDER BY id_product_master, d_entry DESC
                ) v ON TRUE
                WHERE a.id_company = $id_company
                AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6'
                AND c.i_type = '04'
                AND b.n_quantity < 0
                GROUP BY 1,2,3,4,5,6,7,8, v.v_price
                /** adjustment out */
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
            MUTASI FINAL: gabung semua termasuk masuk makloon packing
            yang sudah berisi harga circular
            ============================================================ */
            mutasi AS (
                SELECT * FROM saldo WHERE n_qty > 0
                UNION ALL
                SELECT * FROM masuk_non_makloon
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
