<?php

/** 
 * hasil generate claude ai
 * 
 * 
 */

// require APPPATH . 'models/' . $this->global['folder'] . '/Mmaster.php';  


function sql_mutasi_gudang_bahan_baku_pembantu($id_company, $i_periode, $dfrom, $dto, $i_type_group)
{
    $__sql = <<<SQL
            WITH saldo AS (
                /* Saldo Awal */
                SELECT a.id_company, '$i_type_group' AS i_type, a.i_periode, 0 AS id_document, 
                    'tm_mutasi_saldo_awal_hpp_material' AS e_table_name, 
                    'SALDO AWAL' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_material AS id_product_master, 
                    a.v_price, 0 AS n_disc, sum(a.n_saldo_awal) AS n_qty 
                FROM tm_mutasi_saldo_awal_hpp_material a
                INNER JOIN tr_material m ON (m.id = a.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_group = a.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                WHERE a.id_company = $id_company 
                    AND a.i_periode = '$i_periode' 
                    AND a.i_type IN ('$i_type_group')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL

                SELECT d.id_company, /* e.i_type, */ '$i_type_group' AS i_type, to_char(d.d_btb, 'yyyymm') AS i_periode, d.id AS id_document, 
                        'tm_mutasi_saldo_awal_hpp_material' AS e_table_name, 
                        'SALDO AWAL' AS e_transaksi_name,
                        FALSE AS f_out, concat(COALESCE(a.d_faktur_supplier, d.d_sj_supplier,a.d_nota, d.d_btb),' ',to_char(COALESCE (a.d_entry,d.d_entry),'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                        m.id AS id_product, v_harga_fix, COALESCE (a.n_diskon,0) AS n_disc, 0 AS n_qty
                    FROM tm_btb d
                    INNER JOIN tm_btb_item c ON (c.id_btb = d.id)
                    INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                    INNER JOIN tr_material m ON (m.i_material = c.i_material AND c.id_company = m.id_company)
                    INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                    LEFT JOIN (
                        SELECT id_btb, id_op, i_material, i_status, d_faktur_supplier, d_nota, v_price_manual, n_diskon, b.d_entry
                        FROM tm_notabtb_item a
                        INNER JOIN tm_notabtb b ON b.id = a.id_nota
                        WHERE b.i_status IN ('11','12','6')
                    ) a ON (a.id_btb = c.id_btb and a.id_op = c.id_op and a.i_material = c.i_material),
                    LATERAL (
                        SELECT COALESCE (
                                CASE 
                                    WHEN e_operator = '/' THEN COALESCE(v_price_manual, c.v_price) / NULLIF (n_faktor,0)  
                                    ELSE COALESCE(v_price_manual, c.v_price) * NULLIF (n_faktor,0)
                                END
                            ,0) AS v_harga_fix
                    ) n2
                    WHERE d.id_company = $id_company
                        AND coalesce(d.i_status, a.i_status) IN ('6','11','12')
                        AND d.d_btb BETWEEN '$dfrom' AND '$dto' and e.i_type in ('01','02','03')
            ),

            masuk_pembelian AS (
                /** dari pembelian */
                SELECT d.id_company, '$i_type_group' AS i_type, to_char(d.d_btb, 'yyyymm') AS i_periode, 
                    d.id AS id_document, 'tm_btb' AS e_table_name, 
                    'MASUK DARI PEMBELIAN' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(COALESCE(b.d_faktur_supplier, d.d_sj_supplier, b.d_nota, d.d_btb),' ',
                        to_char(COALESCE(b.d_entry, d.d_entry),'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                    m.id AS id_product, 
                    COALESCE(
                        CASE
                            WHEN e_operator = '/' THEN COALESCE(v_price_manual, c.v_price) / NULLIF(n_faktor,0)
                            ELSE COALESCE(v_price_manual, c.v_price) * NULLIF(n_faktor,0)
                        END
                    ,0) AS v_price,	
                    COALESCE(b.n_diskon, 0) AS n_disc, 
                    SUM(
                        COALESCE(
                            CASE 
                                WHEN e_operator = '/'
                                THEN ((COALESCE(c.n_quantity,0) + COALESCE(c.n_toleransi,0)) * n_faktor)
                                ELSE ((COALESCE(c.n_quantity,0) + COALESCE(c.n_toleransi,0)) / NULLIF(n_faktor,0))
                            END
                        ,0)
                    ) AS n_qty
                FROM tm_btb d
                INNER JOIN tm_btb_item c ON (c.id_btb = d.id)
                INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)
                INNER JOIN tr_material m ON (m.i_material = c.i_material AND c.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN (
                    SELECT id_btb, id_op, i_material, i_status, d_faktur_supplier, d_nota, v_price_manual, n_diskon, b.d_entry
                    FROM tm_notabtb_item a
                    INNER JOIN tm_notabtb b ON b.id = a.id_nota
                    WHERE b.i_status IN ('11','12','6')
                    AND b.id_company = $id_company
                ) b ON (b.id_btb = c.id_btb AND b.id_op = c.id_op AND b.i_material = c.i_material)
                WHERE d.id_company = $id_company
                    AND coalesce(d.i_status, b.i_status) IN ('6','11','12')
                    AND d.d_btb BETWEEN '$dfrom' AND '$dto'
                    AND e.i_type IN ('01','02','03')    
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
            ),

            masuk_non_makloon AS (
                /** Masuk Dari Gudang Lain **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_masuk_material' AS e_table_name, 
                    'MASUK DARI GUDANG LAIN' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity 
                FROM produksi.tm_masuk_material a
                INNER JOIN produksi.tm_masuk_material_item b ON (b.id_document = a.id)
                INNER JOIN produksi.tr_bagian e ON (e.i_bagian = a.i_bagian AND e.id_company = a.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_material) id_material, x.v_price 
                    FROM tm_mutasi_hpp_material x
                    WHERE x.id_material = m.id 
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry 
                        AND x.i_type = e.i_type and x.id_document = a.id_document_referensi AND x.e_table_name = 'tm_stb_material'
                    ORDER BY id_material, d_entry DESC
                ) AS v ON true 
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND e.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /* Penerimaan Retur Penjualan */
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_bbm_retur' AS e_table_name, 
                    'MASUK DARI RETUR PENJUALAN' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    d.id AS id_product, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity 
                FROM produksi.tm_bbm_retur a
                INNER JOIN produksi.tm_bbm_retur_item b ON b.id_document = a.id 
                INNER JOIN produksi.tm_retur_penjualan_item bb ON (bb.id_document = b.id_referensi AND b.id_product = bb.id_product1)
                INNER JOIN produksi.tm_nota_penjualan cc ON (cc.id = bb.id_referensi)
                INNER JOIN produksi.tm_nota_penjualan_item dd on (dd.id_document = cc.id and dd.id_product = bb.id_product1)
                inner join produksi.tm_sj_item ee on (ee.id_document = dd.id_document_reff and ee.id_product = dd.id_product)
                INNER JOIN produksi.tr_product_base c ON c.id = b.id_product 
                INNER JOIN produksi.tr_material d ON d.id = c.id_material_jual 
                INNER JOIN produksi.tr_bagian e ON (e.i_bagian = a.i_bagian AND e.id_company = a.id_company)
                INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = d.i_kode_group_barang
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_material) id_material, x.v_price 
                    FROM tm_mutasi_hpp_material x
                    WHERE x.id_material = d.id 
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry 
                        AND x.i_type = e.i_type and x.id_document = ee.id_document AND x.e_table_name = 'tm_sj'
                    ORDER BY id_material, d_entry DESC
                ) AS v ON true 
                WHERE a.id_company = $id_company AND a.i_status = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND e.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /** Masuk dari penerimaan Grey **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_penerimaan_dari_grey' AS e_table_name, 
                    'MASUK DARI TEKSTIL' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity 
                FROM produksi.tm_penerimaan_dari_grey a
                INNER JOIN produksi.tm_penerimaan_dari_grey_item b ON b.id_document = a.id
                INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = b.id_material 
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry 
                        AND x.i_type = c.i_type
                    ORDER BY id_product_master, d_entry DESC
                ) AS v ON true 
                WHERE a.id_company = $id_company AND a.i_status = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type = '01'
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /** Masuk dari retur Pengadaan dan Finishing **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_masuk_retur_gudang' AS e_table_name, 
                    'MASUK DARI RETUR' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc, 
                    sum(b.n_qty_terima) AS n_quantity 
                FROM produksi.tm_masuk_retur_gudang a
                INNER JOIN produksi.tm_masuk_retur_gudang_item b ON b.id_retur_masuk = a.id
                INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN produksi.tr_bagian c2 ON (c2.i_bagian = a.i_tujuan AND a.id_company = c2.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price
                    FROM (
                        -- 1) HPP historis dari pengadaan dan finishing material
                        SELECT h.id_material AS id_product_master, h.v_price, h.d_entry, h.i_type
                        FROM produksi.tm_mutasi_hpp_aksesoris h
                        WHERE h.id_company = a.id_company
                        AND h.i_type IN ('23', '09')
                        AND h.v_price > 0
                        AND h.f_out = false
                    ) x
                    WHERE x.id_product_master = b.id_material
                    AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry
                    AND x.i_type = c2.i_type
                    ORDER BY id_product_master, d_entry DESC
                ) AS v ON true
                WHERE a.id_company = $id_company AND a.i_status = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /** Masuk Konversi Material Ke Barcode **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_konv_barcode_material' AS e_table_name, 
                    'MASUK KONVERSI' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc, 
                    sum(b.n_qty) AS n_quantity 
                FROM produksi.tm_konv_barcode_material a
                INNER JOIN produksi.tm_konv_barcode_material_item b ON a.id = b.id_header
                INNER JOIN produksi.tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = b.id_material 
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry 
                        AND x.i_type = c.i_type
                    ORDER BY id_product_master, d_entry DESC
                ) AS v ON true 
                WHERE a.id_company = $id_company AND a.i_status = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /** Masuk penerimaan retur dari cutting **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_terima_retur_cutting' AS e_table_name, 
                    'MASUK DARI CUTTING' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity_terima) AS n_quantity
                FROM produksi.tm_terima_retur_cutting a
                INNER JOIN produksi.tm_terima_retur_cutting_item b ON a.id = b.id_document 
                INNER JOIN produksi.tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_material) id_material, x.v_price 
                    FROM tm_mutasi_hpp_material x
                    WHERE x.id_material = m.id 
                        AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry 
                        AND x.i_type = c.i_type and x.id_document = a.id_document_reff AND x.e_table_name = 'tm_cutting_retur'
                    ORDER BY id_material, d_entry DESC
                ) AS v ON true 
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /** Masuk adjustment (qty positif) **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_adjustment, 'yyyymm') AS i_periode, 
                    a.id AS id_adjustment, 'tm_adjustment_material' AS e_table_name, 
                    'ADJUSTMENT' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_adjustment_material a
                INNER JOIN produksi.tm_adjustment_material_item b ON a.id = b.id_adjustment 
                INNER JOIN produksi.tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN LATERAL (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = b.id_material 
                        AND concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry 
                        AND x.i_type = c.i_type
                    ORDER BY id_product_master, d_entry DESC
                ) AS v ON true 
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_adjustment BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01','02','03') 
                    AND b.n_quantity > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
            ),

            keluar AS (
                /** Retur Pembelian **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_retur, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_retur_belibahanbaku' AS e_table_name, 
                    'RETUR KE SUPPLIER' AS e_transaksi_name, 
                    TRUE AS f_out, 
                    concat(a.d_retur,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    m.id AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_retur_belibahanbaku a
                INNER JOIN produksi.tm_retur_belibahanbaku_item b ON (b.id_retur_beli = a.id)
                INNER JOIN produksi.tr_material m ON (m.i_material = b.i_material AND b.id_company = m.id_company)
                INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.i_status = '6' 
                    AND a.d_retur BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL                    
                /* SJ Keluar Makloon + Proses Internal — digabung jadi SATU query
                untuk mencegah double counting di stock_out_tahap1.
                Pembedaan MAKLOON vs INTERNAL dilakukan via CASE pada e_transaksi_name
                sehingga setiap (id_document, id_material) hanya muncul sekali. */
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_keluar_makloon' AS e_table_name, 
                    CASE 
                        WHEN a.id_type_makloon IS NOT NULL AND a.id_supplier IS NOT NULL 
                        THEN 'KELUAR MAKLOON'
                        ELSE 'KELUAR INTERNAL PROSES'
                    END AS e_transaksi_name,
                    TRUE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_keluar_makloon a
                INNER JOIN (
                    SELECT id_document, id_material_keluar AS id_material, sum(n_quantity_keluar) AS n_quantity
                    FROM produksi.tm_sj_makloon_keluar_item
                    GROUP BY 1,2
                ) b ON (b.id_document = a.id)
                INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.f_jasa = 'f'
                    AND a.i_status = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND b.id_material IS NOT NULL 
                    AND c.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL
                /* STB Material */
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_stb_material' AS e_table_name, 
                    'KELUAR KE GUDANG LAIN' AS e_transaksi_name, 
                    TRUE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_stb_material a
                INNER JOIN produksi.tm_stb_material_item b ON (b.id_document = a.id)
                INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.i_status::TEXT = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /* STB Material Cutting */
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_stb_material_cutting_new' AS e_table_name, 
                    'KELUAR KE CUTTING' AS e_transaksi_name, 
                    TRUE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    d.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_stb_material_cutting_new a
                INNER JOIN produksi.tm_stb_material_cutting_item_new b ON b.id_document = a.id
                INNER JOIN produksi.tm_fccutting_material_new d ON d.id = b.id_fccutting_material_new
                INNER JOIN produksi.tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = d.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.i_status::TEXT = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /** SJP Gudang Material */
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_sj' AS e_table_name, 
                    'KELUAR KE PELANGGAN' AS e_transaksi_name, 
                    TRUE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    d.id AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_sj a
                INNER JOIN produksi.tm_spb ab ON (ab.id = a.id_document_reff)
                INNER JOIN produksi.tm_sj_item b ON b.id_document = a.id 
                INNER JOIN produksi.tr_product_base c ON c.id = b.id_product 
                INNER JOIN produksi.tr_material d ON d.id = c.id_material_jual 
                INNER JOIN produksi.tr_bagian e ON (e.i_bagian = a.i_bagian AND e.id_company = a.id_company)
                INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = d.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.i_status::TEXT = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND ab.f_jasa = FALSE 
                    AND e.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /* Keluar Konversi Material Ke Barcode */
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_konv_barcode_material' AS e_table_name, 
                    'KELUAR KONVERSI' AS e_transaksi_name, 
                    TRUE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_qty) AS n_quantity
                FROM produksi.tm_konv_barcode_material a
                INNER JOIN produksi.tm_konv_barcode_material_item b ON a.id = b.id_header
                INNER JOIN produksi.tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.i_status::TEXT = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL
                /* Penggunaan Material */
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 'tm_stb_sparepart' AS e_table_name, 
                    'KELUAR PENGGUNAAN MATERIAL' AS e_transaksi_name, 
                    TRUE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_stb_sparepart a
                INNER JOIN produksi.tm_stb_sparepart_item b ON b.id_document = a.id 
                INNER JOIN produksi.tr_material d ON d.id = b.id_material
                INNER JOIN produksi.tr_bagian e ON (e.i_bagian = a.i_bagian AND e.id_company = a.id_company)
                INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = d.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.i_status::TEXT = '6' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND e.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL	
                /** Keluar adjustment (qty negatif) **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_adjustment, 'yyyymm') AS i_periode, 
                    a.id AS id_adjustment, 'tm_adjustment_material' AS e_table_name, 
                    'ADJUSTMENT' AS e_transaksi_name, 
                    TRUE AS f_out, 
                    concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_material AS id_product, NULL::numeric AS v_price, 0 AS n_disc, 
                    sum(b.n_quantity) AS n_quantity
                FROM produksi.tm_adjustment_material a
                INNER JOIN produksi.tm_adjustment_material_item b ON a.id = b.id_adjustment 
                INNER JOIN produksi.tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = c.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_adjustment BETWEEN '$dfrom' AND '$dto' 
                    AND c.i_type IN ('01','02','03') 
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
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, 
                            d_entry ASC, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY 
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, 
                            d_entry ASC, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY 
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, 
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
            Weighted avg harga FIFO per (dokumen keluar, id_material_keluar).
            Ini adalah "harga asal" sebelum proses konversi material.
            ============================================================ */
            harga_keluar_makloon AS (
                SELECT 
                    id_document_out                                          AS id_keluar_makloon,
                    id_product_master                                        AS id_material_keluar,
                    CASE 
                        WHEN SUM(n_qty_allocated) > 0 
                        THEN SUM(v_price * n_qty_allocated) / SUM(n_qty_allocated)
                        ELSE 0 
                    END                                                      AS v_price_avg,
                    SUM(n_qty_allocated)                                     AS n_qty_keluar
                FROM allocation_tahap1
                WHERE n_qty_allocated > 0
                    AND e_table_name_out = 'tm_keluar_makloon'
                GROUP BY id_document_out, id_product_master
            ),

            /* ============================================================
            MAPPING KONVERSI MATERIAL PER DOKUMEN KELUAR
            Menentukan relasi input→output dan skenario konversinya:
                - 1→1  : 1 material keluar, 1 material masuk
                - 1→N  : 1 material keluar, banyak material masuk
                - N→1  : banyak material keluar, 1 material masuk
            Jika mapping NULL → fallback ke weighted avg semua keluar
            pada dokumen yang sama.
            ============================================================ */
            /* ============================================================
            MAPPING KONVERSI MATERIAL PER DOKUMEN KELUAR
            id_document di tm_sj_makloon_keluar_masuk_item mereferensikan
            tm_keluar_makloon (bukan tm_masuk_makloon).

            Deteksi pola relasi per dokumen keluar:
                n_output_per_input : jumlah distinct id_material_masuk per 1 id_material_keluar
                n_input_per_output : jumlah distinct id_material_keluar per 1 id_material_masuk

            Pola:
                1→1       : n_output_per_input = 1 AND n_input_per_output = 1
                1→N       : n_output_per_input > 1 AND n_input_per_output = 1
                N→1       : n_input_per_output > 1 AND n_output_per_input = 1
                N→N       : keduanya > 1 → fallback weighted avg
            ============================================================ */
            mapping_konversi AS (
                /* COUNT(DISTINCT) tidak bisa sebagai window function di PostgreSQL.
                Solusi: pre-aggregate di subquery terpisah lalu join balik. */
                SELECT
                    mp.id_document                                           AS id_keluar_makloon,
                    mp.id_material_keluar_filled                  AS id_material_keluar,
                    agg_keluar.id_material_masuk					 as id_material_masuk,
                    agg_keluar.n_output_per_input,
                    agg_masuk.n_input_per_output
                FROM (
                    -- Subquery: resolve NULL id_material_keluar via window function
                    -- SEBELUM dipakai di JOIN condition
                    SELECT
                        id_document,
                        id_product,
                        COALESCE(
                            id_material_masuk,
                            MAX(id_material_masuk) OVER (PARTITION BY id_document, id_product)
                        )                                                    AS id_material_masuk_filled,
                        COALESCE(
                            id_material_keluar,
                            MAX(id_material_keluar) OVER (PARTITION BY id_document, id_product)
                        )                                                    AS id_material_keluar_filled
                    FROM tm_sj_makloon_keluar_masuk_item
                ) mp
                -- Jumlah distinct material masuk per 1 material keluar (deteksi pola 1->N)
                INNER JOIN (
                    SELECT
                        id_document,
                        id_product,
                        id_material_keluar_filled AS id_material_keluar,
                        array_agg(distinct id_material_masuk) as id_material_masuk,
                        COUNT(DISTINCT id_material_masuk) AS n_output_per_input
                    FROM (
                        WITH GroupedData AS (
                            SELECT
                                id_document,
                                id_product,
                                id_material_masuk,
                                id_material_keluar,
                                n_urutan,
                                -- LANGKAH 1: Membuat Grup. 
                                -- COUNT akan mengabaikan NULL. Angkanya akan bertambah 1 
                                -- hanya ketika menemukan id_material_keluar yang memiliki nilai.
                                COUNT(id_material_keluar) OVER (
                                    PARTITION BY id_document, id_product 
                                    ORDER BY n_urutan ASC
                                ) AS grp
                            FROM tm_sj_makloon_keluar_masuk_item
                            WHERE id_material_masuk IS NOT NULL
                            -- Group by tetap dipertahankan sesuai struktur awalmu untuk mencegah duplikasi
                            GROUP BY 
                                id_document, id_product, id_material_masuk, id_material_keluar, n_urutan
                        )
                        SELECT
                            id_document,
                            id_product,
                            id_material_masuk,			    
                            -- BONUS: Memperbaiki id_material_keluar_filled yang sebelumnya masih ada [NULL]
                            -- Karena dalam 1 'grp' hanya ada 1 nilai yang tidak NULL, kita bisa pakai MAX()
                            MAX(id_material_keluar) OVER (
                                PARTITION BY id_document, id_product, grp
                            ) AS id_material_keluar_filled
                        FROM GroupedData
                        ORDER BY 
                            id_document, id_product, grp ASC
                    ) sub
                    GROUP BY id_document, id_product, id_material_keluar_filled
                ) agg_keluar
                    ON  agg_keluar.id_document        = mp.id_document
                    and agg_keluar.id_product        = mp.id_product
                    AND agg_keluar.id_material_keluar = mp.id_material_keluar_filled
                    --and mp.id_material_masuk_filled = any(agg_keluar.id_material_masuk)
                -- Jumlah distinct material keluar per 1 material masuk (deteksi pola N->1)
                INNER JOIN (
                    SELECT
                        id_document,
                        id_product,
                        id_material_masuk_filled AS id_material_masuk,
                        array_agg(distinct id_material_keluar) as id_material_keluar,
                        COUNT(DISTINCT id_material_keluar) AS n_input_per_output
                    FROM (
                        WITH GroupedData AS (
                            SELECT
                                id_document,
                                id_product,
                                id_material_masuk,
                                id_material_keluar,
                                n_urutan,
                                -- LANGKAH 1: Membuat Grup. 
                                -- COUNT akan mengabaikan NULL. Angkanya akan bertambah 1 
                                -- hanya ketika menemukan id_material_masuk yang memiliki nilai.
                                COUNT(id_material_masuk) OVER (
                                    PARTITION BY id_document, id_product 
                                    ORDER BY n_urutan ASC
                                ) AS grp
                            FROM tm_sj_makloon_keluar_masuk_item
                            WHERE id_material_keluar IS NOT NULL
                            -- Group by tetap dipertahankan sesuai struktur awalmu untuk mencegah duplikasi
                            GROUP BY 
                                id_document, id_product, id_material_masuk, id_material_keluar, n_urutan
                        )
                        SELECT
                            id_document,
                            id_product,
                            id_material_keluar,			    
                            -- BONUS: Memperbaiki id_material_masuk_filled yang sebelumnya masih ada [NULL]
                            -- Karena dalam 1 'grp' hanya ada 1 nilai yang tidak NULL, kita bisa pakai MAX()
                            MAX(id_material_masuk) OVER (
                                PARTITION BY id_document, id_product, grp
                            ) AS id_material_masuk_filled
                        FROM GroupedData
                        ORDER BY 
                            id_document, id_product, grp ASC
                    ) sub
                    GROUP BY id_document, id_product, id_material_masuk_filled
                ) agg_masuk
                    ON  agg_masuk.id_document        = mp.id_document
                    and agg_masuk.id_product        = mp.id_product
                    AND agg_masuk.id_material_masuk  = mp.id_material_masuk_filled
                    --and mp.id_material_keluar_filled = any(agg_masuk.id_material_keluar)
                /*WHERE mp.id_material_masuk IS NOT NULL
                    AND mp.id_material_keluar IS NOT null*/
                --group by 1,4,5
            ),

            /* ============================================================
            TOTAL QTY MASUK PER (dokumen_keluar, material_keluar)
            Dipakai untuk proporsi harga pada skenario 1→N.
            Diambil dari tm_masuk_makloon_item via id_document_reff.
            ============================================================ */
            qty_masuk_per_keluar AS (
                SELECT
                    mi.id_document_reff                                      AS id_keluar_makloon,
                    mk.id_material_keluar,
                    SUM(mi.n_quantity)                                       AS n_qty_masuk_total
                FROM produksi.tm_masuk_makloon_item mi
                INNER JOIN mapping_konversi mk
                    ON mk.id_keluar_makloon = mi.id_document_reff
                    AND mi.id_material = any(mk.id_material_masuk)
                GROUP BY mi.id_document_reff, mk.id_material_keluar
            ),

            /* ============================================================
            HARGA PER MATERIAL MASUK (circular dari keluar)
            Sumber: harga_keluar_makloon (FIFO weighted avg per material keluar)
            Diwariskan ke material masuk berdasarkan pola konversi:

            Ada mapping eksplisit:
                1→1  : v_price = v_price_avg keluar (sama persis)
                1→N  : v_price = v_price_avg × (qty item ini / total qty semua output dari input yg sama)
                N→1  : v_price = SUM(v_price_avg) semua material keluar yang berkontribusi ke 1 output ini
                N→N  : fallback weighted avg semua keluar di dokumen

            Tidak ada mapping (NULL):
                Fallback = weighted avg semua material keluar pada dokumen yang sama
                (total nilai keluar / total qty keluar)
            ============================================================ */
            /* Pre-aggregate untuk skenario N→1:
            Jumlahkan v_price_avg semua material keluar yang berkontribusi ke 1 material masuk.
            Dilakukan di CTE terpisah agar tidak perlu window function di dalam COALESCE. */
            harga_n_ke_1 AS (
                /*
                * Skenario N→1: banyak material keluar → 1 material masuk.
                * Harga material masuk = SUM semua v_price_avg dari material keluar
                * yang terdaftar di mapping untuk id_material_masuk yang sama.
                *
                * Langsung dari tm_sj_makloon_keluar_masuk_item untuk menghindari
                * masalah COALESCE di mapping_konversi yang bisa menduplikasi baris.
                * Filter n_input_per_output > 1 diambil dari subquery mandiri.
                */
                SELECT
                    mp.id_document                                           AS id_keluar_makloon,
                    mp.id_material_masuk,
                    SUM(hkm.v_price_avg)                                     AS v_price_sum
                FROM (
                    -- Ambil pasangan (material_keluar, material_masuk) yang punya banyak input per output
                    SELECT
                        raw.id_document,
                        raw.id_material_keluar,
                        raw.id_material_masuk_filled as id_material_masuk
                    FROM (
                        select 
                            id_document, 
                            id_material_keluar, 
                            COALESCE(
                                id_material_masuk,
                                MAX(id_material_masuk) OVER (PARTITION BY id_document)
                            ) AS id_material_masuk_filled
                        from tm_sj_makloon_keluar_masuk_item
                        where id_material_keluar IS NOT null
                    ) raw
                    INNER JOIN (
                        -- Hitung berapa material keluar per 1 material masuk per dokumen
                        SELECT
                            id_document,
                            id_material_masuk_filled,
                            COUNT(DISTINCT id_material_keluar)               AS n_input_per_output
                        FROM (
                                SELECT
                                    id_document,
                                    id_material_keluar,
                                    -- Isi NULL dengan nilai non-null dalam dokumen yang sama
                                    COALESCE(
                                        id_material_masuk,
                                        MAX(id_material_masuk) OVER (PARTITION BY id_document)
                                    ) AS id_material_masuk_filled
                                FROM tm_sj_makloon_keluar_masuk_item
                                WHERE id_material_keluar IS NOT NULL
                        ) sub
                        WHERE /*id_material_masuk IS NOT NULL
                            AND*/ id_material_keluar IS NOT null
                        GROUP BY id_document, id_material_masuk_filled
                        HAVING COUNT(DISTINCT id_material_keluar) > 1       -- hanya pola N→1
                    ) ctr
                        ON  ctr.id_document       = raw.id_document
                        AND ctr.id_material_masuk_filled = raw.id_material_masuk_filled
                ) mp
                INNER JOIN harga_keluar_makloon hkm
                    ON  hkm.id_keluar_makloon  = mp.id_document
                    AND hkm.id_material_keluar = mp.id_material_keluar
                GROUP BY mp.id_document, mp.id_material_masuk
            ),

            harga_masuk_makloon AS (
                SELECT
                    mi.id_document                                           AS id_masuk_makloon,
                    mi.id_material                                           AS id_material_masuk,
                    mi.id_document_reff                                      AS id_keluar_makloon,
                    mi.n_quantity,
                    mi.id_material,
                    COALESCE(
                        CASE
                            WHEN mk.id_material_masuk IS NOT NULL THEN
                                CASE
                                    /* N→N: banyak input, banyak output → fallback weighted avg */
                                    WHEN mk.n_input_per_output > 1 AND mk.n_output_per_input > 1 THEN
                                        fallback.v_price_fallback

                                    /* N→1: banyak input → 1 output
                                    Ambil dari pre-aggregate harga_n_ke_1 */
                                    WHEN mk.n_input_per_output > 1 THEN
                                        n1.v_price_sum

                                    /* 1→N: 1 input → banyak output
                                    Bagi harga proporsional: harga × qty item / total qty output dari input ini */
                                    WHEN mk.n_output_per_input > 1 THEN
                                        hkm.v_price_avg
                                        * NULLIF(mi.n_quantity, 0)
                                        / NULLIF(qmk.n_qty_masuk_total, 0)

                                    /* 1→1: harga sama persis */
                                    ELSE
                                        hkm.v_price_avg
                                END
                            -- Tidak ada mapping eksplisit → NULL, lanjut ke fallback
                        END,
                        -- Fallback: weighted avg total semua keluar per dokumen
                        fallback.v_price_fallback,
                        NULL
                    )                                                        AS v_price_circular
                FROM produksi.tm_masuk_makloon_item mi
                -- Mapping konversi (bisa NULL jika tidak ada di tm_sj_makloon_keluar_masuk_item)
                LEFT JOIN mapping_konversi mk
                    ON mk.id_keluar_makloon = mi.id_document_reff
                    AND mi.id_material = any(mk.id_material_masuk)
                -- Harga FIFO dari material keluar yang terpetakan (untuk 1→1 dan 1→N)
                LEFT JOIN harga_keluar_makloon hkm
                    ON hkm.id_keluar_makloon = mi.id_document_reff
                    AND hkm.id_material_keluar = mk.id_material_keluar
                -- Pre-aggregate harga N→1
                LEFT JOIN harga_n_ke_1 n1
                    ON n1.id_keluar_makloon = mi.id_document_reff
                    AND n1.id_material_masuk = mi.id_material
                -- Total qty masuk per (dokumen_keluar, material_keluar) untuk proporsi 1→N
                LEFT JOIN qty_masuk_per_keluar qmk
                    ON qmk.id_keluar_makloon = mi.id_document_reff
                    AND qmk.id_material_keluar = mk.id_material_keluar
                -- Fallback: weighted avg (total nilai keluar / total qty keluar) per dokumen
                LEFT JOIN (
                    SELECT
                        id_keluar_makloon,
                        CASE
                            WHEN SUM(n_qty_keluar) > 0
                            THEN SUM(v_price_avg * n_qty_keluar) / SUM(n_qty_keluar)
                            ELSE NULL
                        END                                                  AS v_price_fallback
                    FROM harga_keluar_makloon
                    GROUP BY id_keluar_makloon
                ) fallback ON fallback.id_keluar_makloon = mi.id_document_reff
            ),
            /* ============================================================
            harga referensi material keluar yang sudah menjadi HPP
            ============================================================ */
            harga_referensi AS (
                SELECT DISTINCT ON (id_document, id_material, e_table_name, d_entry) id_document, id_material, e_table_name, d_entry, v_price  
                FROM tm_mutasi_hpp_material h
                WHERE h.v_price > 0
                    AND id_company = $id_company AND i_type = '$i_type_group'
                ORDER BY d_entry
            ),
            /* ============================================================
            MASUK MAKLOON: gabungkan qty dari tm_masuk_makloon
            dengan harga circular yang sudah dihitung di atas
            ============================================================ */
            masuk_makloon AS (
                /** Masuk Makloon (id_type_makloon IS NOT NULL) **/
                SELECT 
                    a.id_company, '$i_type_group' AS i_type, 
                    to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 
                    'tm_masuk_makloon' AS e_table_name, 
                    'MASUK MAKLOON' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                    b.id_material AS id_product, 
                    COALESCE(h.v_price_circular, r.v_price, 0) AS v_price,
                    0 AS n_disc, 
                    SUM(b.n_quantity) AS n_quantity
                FROM produksi.tm_masuk_makloon a
                INNER JOIN produksi.tm_masuk_makloon_item b ON b.id_document = a.id
                INNER JOIN produksi.tm_keluar_makloon bb ON bb.id = b.id_document_reff
                INNER JOIN produksi.tr_bagian e ON e.i_bagian = a.i_bagian AND e.id_company = a.id_company
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                -- Join harga circular yang sudah menangani semua skenario konversi
                LEFT JOIN harga_masuk_makloon h
                    ON h.id_masuk_makloon = b.id_document
                    AND h.id_material_masuk = b.id_material
                    AND h.id_keluar_makloon = b.id_document_reff
                LEFT JOIN harga_referensi r ON r.id_document = bb.id AND r.e_table_name = 'tm_keluar_makloon' AND r.id_material = b.id_material
                WHERE a.id_company = $id_company 
                    AND a.i_status = '6' 
                    AND bb.f_jasa = 'f'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND a.id_type_makloon IS NOT NULL 
                    AND e.i_type IN ('01','02','03')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11

                UNION ALL

                /** Masuk Proses Internal (id_type_makloon IS NULL OR id_supplier IS NULL) **/
                SELECT 
                    a.id_company, '$i_type_group' AS i_type, 
                    to_char(a.d_document, 'yyyymm') AS i_periode, 
                    a.id AS id_document, 
                    'tm_masuk_makloon' AS e_table_name, 
                    'MASUK PROSES INTERNAL' AS e_transaksi_name, 
                    FALSE AS f_out, 
                    concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry, 
                    b.id_material AS id_product,
                    COALESCE(h.v_price_circular, r.v_price, 0) AS v_price,
                    0 AS n_disc, 
                    SUM(b.n_quantity) AS n_quantity
                FROM produksi.tm_masuk_makloon a
                INNER JOIN produksi.tm_masuk_makloon_item b ON b.id_document = a.id
                INNER JOIN produksi.tm_keluar_makloon bb ON bb.id = b.id_document_reff
                INNER JOIN produksi.tr_bagian e ON e.i_bagian = a.i_bagian AND e.id_company = a.id_company
                INNER JOIN tr_material m ON (m.id = b.id_material AND a.id_company = m.id_company)
                INNER JOIN tr_type t ON t.i_type = e.i_type AND t.i_kode_group_barang = m.i_kode_group_barang
                LEFT JOIN harga_masuk_makloon h
                    ON h.id_masuk_makloon = b.id_document
                    AND h.id_material_masuk = b.id_material
                    AND h.id_keluar_makloon = b.id_document_reff
                LEFT JOIN harga_referensi r ON r.id_document = bb.id AND r.e_table_name = 'tm_keluar_makloon' AND r.id_material = b.id_material
                WHERE a.id_company = $id_company 
                    AND a.i_status = '6' 
                    AND bb.f_jasa = 'f'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND (a.id_type_makloon IS NULL OR a.id_supplier IS NULL) 
                    AND e.i_type IN ('01','02','03')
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
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, 
                            d_entry ASC, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY 
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, 
                            d_entry ASC, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY 
                            CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_material' THEN 1 ELSE 2 END ASC, 
                            d_entry ASC, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false AND n_qty > 0
            ),

            stock_out AS (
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
                DELETE FROM produksi.tm_mutasi_hpp_material
                WHERE id_company = $id_company 
                    AND i_type = '$i_type_group' 
                    AND i_periode = '$i_periode'
                RETURNING 1
            ),

            insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_material(
                    id_company, i_type, i_periode, id_document, e_table_name, 
                    e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty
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
                ON CONFLICT (id_company, i_type, i_periode, id_document, id_material, d_entry, v_price, n_discount) 
                DO NOTHING
                RETURNING 2
            ),

            delete_next_saldo AS (
                DELETE FROM tm_mutasi_saldo_awal_hpp_material 
                WHERE id_company = $id_company 
                    AND i_type = '$i_type_group' 
                    AND i_periode = to_char(to_date('$i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                RETURNING 3
            ),

            insert_next_saldo AS (
                INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_material(
                    id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal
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
