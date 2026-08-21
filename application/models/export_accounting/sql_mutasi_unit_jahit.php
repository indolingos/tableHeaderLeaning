<?php

/** 
 * hasil generate claude ai
 * 
 * 
 */

// require APPPATH . 'models/' . $this->global['folder'] . '/Mmaster.php';  


function sql_mutasi_unit_jahit($id_company, $i_periode, $dfrom, $dto, $i_type_group, $bagian_internal_jahit, $bagian_eksternal_jahit)
{
    $__sql = <<<SQL
        WITH saldo AS (
            SELECT
                id_company, '$i_type_group' AS i_type, '$i_periode' as i_periode, 0 AS id_document,
                'tm_mutasi_saldo_awal_hpp_product' AS e_table_name,
                'Saldo Awal' AS e_transaksi_name,
                false AS f_out, d_entry,
                id_product AS id_product_master,
                n_saldo_awal AS n_qty, v_price, 0 AS n_disc
            FROM tm_mutasi_saldo_awal_hpp_product
            WHERE id_company = $id_company
                AND i_periode = '$i_periode'
                AND i_type = '$i_type_group'

            UNION ALL

            /* Saldo Awal dari Penerimaan (QTY = 0) untuk ambil harga referensi */
            SELECT id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_entry, 'yyyymm') AS i_periode, 
                id_document, 
                'tm_mutasi_saldo_awal_hpp_product' AS e_table_name, 
                'Saldo Awal' AS e_transaksi_name, 
                false AS f_out, 
                a.d_entry, 
                a.id_product_base AS id_product_master, 
                COALESCE(a.v_price, 0) AS v_price, 
                0 AS n_disc, 
                0 AS n_qty
            FROM (
                SELECT id_company, d_document, id_document, d_entry, id_product_base, sum(v_price) v_price, sum(n_qty) n_qty
                FROM (
                    /* hitung barang jadi */
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, 
                        sum(m.v_price) v_price, 
                        b.n_quantity_wip AS n_qty
                    FROM tm_masuk_unitjahit a
                    INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $id_company 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_internal_jahit)
                    GROUP BY 1,2,3,4,5,7

                    UNION ALL

                    /* Sama Seperti yang atas, bedanya bagian eksternal */
                    SELECT a.id_company, a.d_keluar_pengadaan, a.id AS id_keluar_pengadaan, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, 
                        sum(m.v_price) v_price, 
                        b.n_quantity_product_wip AS n_qty
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON a.id = b.id_keluar_pengadaan
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id AND m.e_table_name = 'tm_keluar_pengadaan'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $id_company 
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_eksternal_jahit)
                        AND a.id_jenis_barang_keluar = '1'  
                    GROUP BY 1,2,3,4,5,7
                    
                    UNION ALL 				
                    
                    /* hitung hpp aksesoris jahit */
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        bb.id_product_base, sum(COALESCE (m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                    FROM tm_masuk_unitjahit a
                    INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tm_keluar_pengadaan bc ON bc.id = a.id_reff
                    INNER JOIN tm_keluar_pengadaan_material bd ON bd.id_keluar_pengadaan = bc.id AND bd.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)				
                    LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan' AND m.id_material = bd.id_material
                    WHERE a.id_company = $id_company 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_internal_jahit)
                    GROUP BY 1, 2, 3, 4, 5

                    UNION ALL

                    /* hitung hpp aksesoris jahit eksternal */
                    SELECT a.id_company, a.d_keluar_pengadaan, a.id AS id_document, (d_keluar_pengadaan::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        bb.id_product_base, sum(COALESCE(m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON a.id = b.id_keluar_pengadaan
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tm_keluar_pengadaan_material bd ON bd.id_keluar_pengadaan = a.id AND bd.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)				
                    LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id AND m.e_table_name = 'tm_keluar_pengadaan' AND m.id_material = bd.id_material
                    WHERE a.id_company = $id_company 
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_eksternal_jahit)
                        AND a.id_jenis_barang_keluar = '1'  
                    GROUP BY 1, 2, 3, 4, 5
                ) x
                GROUP BY 1,2,3,4,5
            ) AS a
        ),

        /* ============================================================
        MASUK NON-MAKLOON
        Semua transaksi masuk KECUALI tm_masuk_makloon_packing.
        Harga dari referensi dokumen atau lateral join ke saldo.
        ============================================================ */
        masuk_non_makloon AS (
            /* Masuk Dari Pengadaan (Barang Normal) */
            SELECT id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_entry, 'yyyymm') AS i_periode, 
                id_document, 
                'tm_masuk_unitjahit' AS e_table_name, 
                'Masuk Dari Pengadaan' AS e_transaksi_name, 
                false AS f_out, 
                a.d_entry, 
                a.id_product_base AS id_product_master, 
                COALESCE(a.v_price, 0) AS v_price, 
                0 AS n_disc,
                n_qty
            FROM (
                SELECT id_company, d_document, id_document, d_entry, id_product_base, sum(v_price) v_price, sum(n_qty) n_qty
                FROM (
                    /* hitung barang jadi */
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, 
                        sum(m.v_price) v_price, 
                        b.n_quantity_wip AS n_qty
                    FROM tm_masuk_unitjahit a
                    INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    /* INNER JOIN tm_keluar_pengadaan bc ON bc.id = a.id_reff
                    INNER JOIN tm_keluar_pengadaan_item_new bd ON bd.id_keluar_pengadaan = bc.id AND bd.id_product_wip = b.id_product_wip */
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $id_company 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_internal_jahit)
                        AND a.id_jenis_barang_keluar = '1'  
                    GROUP BY 1,2,3,4,5,7

                    UNION ALL

                    /* Sama Seperti yang atas, bedanya bagian eksternal */
                    SELECT a.id_company, a.d_keluar_pengadaan, a.id AS id_keluar_pengadaan, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, 
                        sum(m.v_price) v_price, 
                        b.n_quantity_product_wip AS n_qty
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON a.id = b.id_keluar_pengadaan
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id AND m.e_table_name = 'tm_keluar_pengadaan'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $id_company 
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_eksternal_jahit)
                        AND a.id_jenis_barang_keluar = '1'  
                    GROUP BY 1,2,3,4,5,7
                    
                    UNION ALL 				
                    
                    /* hitung hpp aksesoris jahit */
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        bb.id_product_base, sum(COALESCE(m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                    FROM tm_masuk_unitjahit a
                    INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tm_keluar_pengadaan bc ON bc.id = a.id_reff
                    INNER JOIN tm_keluar_pengadaan_material bd ON bd.id_keluar_pengadaan = bc.id AND bd.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)				
                    LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan' AND m.id_material = bd.id_material
                    WHERE a.id_company = $id_company 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_internal_jahit)
                        AND a.id_jenis_barang_keluar = '1'  
                    GROUP BY 1, 2, 3, 4, 5

                    UNION ALL

                    /* hitung hpp aksesoris jahit eksternal */
                    SELECT a.id_company, a.d_keluar_pengadaan, a.id AS id_keluar_pengadaan, (d_keluar_pengadaan::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        bb.id_product_base, sum(COALESCE(m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON a.id = b.id_keluar_pengadaan
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tm_keluar_pengadaan_material bd ON bd.id_keluar_pengadaan = a.id AND bd.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)				
                    LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id AND m.e_table_name = 'tm_keluar_pengadaan' AND m.id_material = bd.id_material
                    WHERE a.id_company = $id_company 
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_eksternal_jahit)
                        AND a.id_jenis_barang_keluar = '1'  
                    GROUP BY 1, 2, 3, 4, 5
                ) x
                GROUP BY 1,2,3,4,5
            ) AS a

            UNION ALL

            /* Retur Dari Finishing */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_entry, 'yyyymm') AS i_periode, 
                a.id_document, 
                'tm_masuk_retur_jahit' AS e_table_name, 
                'Retur Dari Finishing' AS e_transaksi_name, 
                false AS f_out, 
                a.d_entry, 
                a.id_product_base AS id_product_master, 
                COALESCE(a.v_price, 0) AS v_price, 
                0 AS n_disc,
                a.n_qty
            FROM (
                SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    b.id_product AS id_product_base, v.v_price, sum(b.n_quantity) AS n_qty
                FROM tm_masuk_retur_jahit a
                INNER JOIN tm_masuk_retur_jahit_item b ON a.id = b.id_document
                INNER JOIN tr_product_base bb ON bb.id = b.id_product
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = bb.id AND concat(a.d_document,' ',to_char((a.d_document::date + coalesce(a.d_update, a.d_entry)::time),'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                    ORDER BY id_product_master, d_entry DESC
                ) v ON TRUE
                WHERE a.id_company = $id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6
            ) AS a

            UNION ALL

            /* Masuk Dari Pengadaan Retur (Reject) */
            SELECT id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_entry, 'yyyymm') AS i_periode, 
                id_document, 
                'tm_masuk_unitjahit' AS e_table_name, 
                'Masuk Dari Pengadaan Retur' AS e_transaksi_name, 
                false AS f_out, 
                a.d_entry, 
                a.id_product_base AS id_product_master, 
                COALESCE(a.v_price, 0) AS v_price, 
                0 AS n_disc,
                n_qty
            FROM (
                SELECT id_company, d_document, id_document, d_entry, id_product_base, sum(v_price) v_price, sum(n_qty) n_qty
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, 
                        sum(m.v_price) v_price, 
                        b.n_quantity_wip AS n_qty
                    FROM tm_masuk_unitjahit a
                    INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $id_company 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_internal_jahit)
                        AND a.id_jenis_barang_keluar = '2'
                    GROUP BY 1,2,3,4,5,7
                    
                    UNION ALL 		

                    SELECT a.id_company, a.d_keluar_pengadaan, a.id AS id_keluar_pengadaan, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, 
                        sum(m.v_price) v_price, 
                        b.n_quantity_product_wip AS n_qty
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON a.id = b.id_keluar_pengadaan
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    LEFT JOIN tm_mutasi_hpp_product m ON m.id_document = a.id AND m.e_table_name = 'tm_keluar_pengadaan'
                        AND m.id_product = bb.id_product_base
                    WHERE a.id_company = $id_company 
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_eksternal_jahit)
                        AND a.id_jenis_barang_keluar = '2'
                    GROUP BY 1,2,3,4,5,7
                    
                    UNION ALL 				
                    
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        bb.id_product_base, sum(COALESCE(m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                    FROM tm_masuk_unitjahit a
                    INNER JOIN tm_masuk_unitjahit_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tm_keluar_pengadaan bc ON bc.id = a.id_reff
                    INNER JOIN tm_keluar_pengadaan_material bd ON bd.id_keluar_pengadaan = bc.id AND bd.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)				
                    LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id_reff AND m.e_table_name = 'tm_keluar_pengadaan' AND m.id_material = bd.id_material
                    WHERE a.id_company = $id_company 
                        AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_internal_jahit)
                        AND a.id_jenis_barang_keluar = '2'  
                    GROUP BY 1, 2, 3, 4, 5

                    union all

                    SELECT a.id_company, a.d_keluar_pengadaan, a.id AS id_keluar_pengadaan, (d_keluar_pengadaan::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry,
                        bb.id_product_base, sum(COALESCE(m.v_price, 0) * bd.n_qty) AS v_price, 0 AS n_qty
                    FROM tm_keluar_pengadaan a
                    INNER JOIN tm_keluar_pengadaan_item_new b ON a.id = b.id_keluar_pengadaan
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tm_keluar_pengadaan_material bd ON bd.id_keluar_pengadaan = a.id AND bd.id_product_wip = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)		
                    LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id AND m.e_table_name = 'tm_keluar_pengadaan' AND m.id_material = bd.id_material
                    WHERE a.id_company = $id_company 
                        AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status = '6'
                        AND c.i_bagian IN ($bagian_eksternal_jahit)
                        AND a.id_jenis_barang_keluar = '2'  
                    GROUP BY 1, 2, 3, 4, 5
                ) x
                GROUP BY 1,2,3,4,5
            ) AS a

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
                b.id_product_base AS id_product_master, 
                COALESCE(v.v_price, 0) AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity) AS n_qty
            FROM tm_adjustment_jadi a
            INNER JOIN tm_adjustment_jadi_item b ON (a.id = b.id_adjustment)
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            INNER JOIN tr_product_base d ON d.id = b.id_product_base AND d.f_status = 't'
            LEFT JOIN LATERAL (
                SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                FROM saldo x
                WHERE x.id_product_master = d.id 
                AND (a.d_adjustment::date + coalesce(a.d_update,a.d_entry)::time) >= x.d_entry
                ORDER BY id_product_master, d_entry DESC
            ) v ON TRUE
            WHERE a.id_company = $id_company
            AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            AND c.i_bagian IN ($bagian_internal_jahit)
            AND b.n_quantity > 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11
        ),

        /* ============================================================
        KELUAR (semua jenis keluar termasuk keluar makloon packing)
        ============================================================ */
        keluar AS (
            /* Keluar Ke Finishing */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_keluar_jahit, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_keluar_jahit' AS e_table_name, 
                'Keluar Ke Finishing' AS e_transaksi_name, 
                true AS f_out, 
                (a.d_keluar_jahit::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                b.id_product AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity_product) AS n_qty
            FROM tm_keluar_jahit a
            INNER JOIN tm_keluar_jahit_item b ON b.id_keluar_jahit = a.id
            INNER JOIN tr_product_base bb ON bb.id = b.id_product
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            WHERE a.id_company = $id_company
            AND a.d_keluar_jahit BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            AND c.i_bagian IN ($bagian_internal_jahit)
            AND a.id_jenis_barang_keluar = '1'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11

            UNION ALL

            /* Keluar Ke Finishing Eksternal */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_document, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_keluar_jahit' AS e_table_name, 
                'Keluar Ke Finishing' AS e_transaksi_name, 
                true AS f_out, 
                (a.d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                b.id_product AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity) AS n_qty
            FROM tm_masuk_qc a
            INNER JOIN tm_masuk_qc_item b ON b.id_document = a.id
            INNER JOIN tr_product_base bb ON bb.id = b.id_product
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            WHERE a.id_company = $id_company
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            AND c.i_bagian IN ($bagian_eksternal_jahit)
            AND a.id_jenis_barang_keluar = '1'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11

            UNION ALL

            /* Retur Ke WIP */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_keluar_jahit, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_keluar_jahit' AS e_table_name, 
                'Retur Ke WIP' AS e_transaksi_name, 
                true AS f_out, 
                (a.d_keluar_jahit::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                b.id_product AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity_product) AS n_qty
            FROM tm_keluar_jahit a
            INNER JOIN tm_keluar_jahit_item b ON b.id_keluar_jahit = a.id
            INNER JOIN tr_product_base bb ON bb.id = b.id_product
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            WHERE a.id_company = $id_company
            AND a.d_keluar_jahit BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            AND c.i_bagian IN ($bagian_internal_jahit)
            AND a.id_jenis_barang_keluar = '2'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11

            UNION ALL

            /* Retur Ke Pengadaan */
            SELECT a.id_company, 
                '$i_type_group' AS i_type, 
                to_char(a.d_document, 'yyyymm') AS i_periode, 
                a.id AS id_document, 
                'tm_stbjahit_retur' AS e_table_name, 
                'Retur Ke Pengadaan' AS e_transaksi_name, 
                true AS f_out, 
                (a.d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                b.id_product AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(b.n_quantity) AS n_qty
            FROM tm_stbjahit_retur a
            INNER JOIN tm_stbjahit_retur_item b ON b.id_document= a.id
            INNER JOIN tr_product_base bb ON bb.id = b.id_product
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            WHERE a.id_company = $id_company
            AND a.d_document BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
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
                b.id_product_base AS id_product_master, 
                0::numeric AS v_price, 
                0 AS n_disc,
                sum(abs(b.n_quantity)) AS n_qty
            FROM tm_adjustment_jadi a
            INNER JOIN tm_adjustment_jadi_item b ON (a.id = b.id_adjustment)
            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
            INNER JOIN tr_product_base d ON d.id = b.id_product_base AND d.f_status = 't'
            WHERE a.id_company = $id_company
            AND a.d_adjustment BETWEEN '$dfrom' AND '$dto'
            AND a.i_status = '6'
            AND c.i_bagian IN ($bagian_internal_jahit)
            AND b.n_quantity < 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11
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
