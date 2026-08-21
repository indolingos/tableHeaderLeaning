<?php

/** 
 * hasil generate claude ai
 * 
 * 
 */

// require APPPATH . 'models/' . $this->global['folder'] . '/Mmaster.php';  


function sql_mutasi_pengadaan($id_company, $i_periode, $dfrom, $dto, $i_type_group)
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
            ),

            masuk_pembelian AS (
                /** transaksi masuk */
                select id_company, '$i_type_group' AS i_type, to_char(a.d_document,'YYYYMM') as i_periode, id_document, 'tm_masuk_pengadaan' AS e_table_name, 'Masuk Dari Pengesetan' AS e_transaksi_name, 
                false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(v_price, 0) AS v_price, 0 AS n_disc
                from
                (
                    select
                        a.id_company, a.d_document, a.id as id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry,
                        d.id_product_base, 
                        coalesce(b.n_quantity_product_wip,0) as n_qty,
                        coalesce(sum(
                            (greatest(c.v_price,0) * (1 - coalesce(c.n_discount,0)/100)) * c.n_qty
                        ),0) / nullif(coalesce(b.n_quantity_product_wip,0),0) as v_price
                    from tm_masuk_pengadaan a
                    inner join tm_keluar_qcset_item b on a.id_reff = b.id_keluar_qcset and a.id_company = b.id_company
                    LEFT join tm_mutasi_hpp_panel c on (b.id_panel_item = c.id_panel_item and c.id_document = b.id_keluar_qcset and c.e_table_name = 'tm_keluar_qcset')
                    inner join tr_product_wip d on b.id_product_wip = d.id
                    inner join tr_bagian e on (a.i_bagian = e.i_bagian and a.id_company = e.id_company)
                    WHERE a.id_company = $id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6' AND e.i_type in ('$i_type_group')
                    group by 1,2,3,4,5,6
                ) as a
            ),

            masuk_non_makloon AS (
                SELECT id_company, '$i_type_group' AS i_type, to_char(a.d_document,'YYYYMM') as i_periode, id_document, 'tm_retur_masuk_pengadaan' AS e_table_name, 'Terima Retur BB Dari Unit Jahit' AS e_transaksi_name,
                    false AS f_out, a.d_entry, a.id_product_base AS id_product_master, n_qty, coalesce(v.v_price, 0) AS v_price, 0 AS n_disc
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        bb.id_product_base, sum(b.n_quantity_wip) AS n_qty
                    FROM tm_retur_masuk_pengadaan a
                    INNER JOIN tm_retur_masuk_pengadaan_item b ON a.id = b.id_document
                    INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    WHERE a.id_company = $id_company                    
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6' AND c.i_type in ('$i_type_group')
                    GROUP BY 1,2,3,4,5
                ) AS a
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = a.id_product_base AND concat(a.d_document,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = '$i_type_group'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v on true
                UNION ALL	
                /** Start masuk adjustment **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_adjustment,'YYYYMM') as i_periode, a.id AS id_adjustment, 'tm_adjustment_jadi' AS e_table_name, 'ADJUSTMENT' AS e_transaksi_name, 
                    FALSE AS f_out, concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_product_base AS id_product, sum(b.n_quantity) AS n_quantity, COALESCE(v.v_price, 0) AS v_price, 0 AS n_disc
                FROM produksi.tm_adjustment_jadi a
                inner join produksi.tm_adjustment_jadi_item b on a.id = b.id_adjustment 
                inner join produksi.tr_bagian c on (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                inner join produksi.tr_product_wip d on (d.id_product_base = b.id_product_base)
                LEFT JOIN lateral (
                    SELECT DISTINCT ON (x.id_product_master) id_product_master, x.v_price 
                    FROM saldo x
                    WHERE x.id_product_master = d.id_product_base AND concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp >= x.d_entry AND x.i_type = '$i_type_group'
                    ORDER BY id_product_master, d_entry DESC
                ) AS v on true
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_adjustment BETWEEN '$dfrom' AND '$dto' and c.i_type in ('$i_type_group') AND b.n_quantity > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,11
                /** End masuk adjustment **/
            ),

            keluar AS (
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, to_char(a.d_keluar_pengadaan,'YYYYMM') as i_periode, a.id AS id_document, 'tm_keluar_pengadaan' AS e_table_name, 'STB Pengadaan' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id_product_base, sum(n_quantity_product_wip) AS n_qty, 0 AS v_price, 0 AS n_disc
                FROM tm_keluar_pengadaan a
                INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $id_company
                    AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6' AND c.i_type in ('$i_type_group')
                GROUP BY 1,2,3,4,5,6,7,8,9
                /* COMMENT: alur transaksi searah dulu
                * */
                UNION ALL
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, to_char(a.d_retur,'YYYYMM') as i_periode, a.id AS id_document, 'tm_retur_keluar_pengadaan' AS e_table_name, 'Retur Pengadaan' AS e_transaksi_name,
                    true AS f_out, (d_retur::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id_product_base, sum(n_quantity_set_return) AS n_qty, 0 AS v_price, 0 AS n_disc
                FROM tm_retur_keluar_pengadaan a
                INNER JOIN (
                    SELECT DISTINCT id_retur_keluar, id_product_wip, ceil(max(n_quantity_set_return)) as n_quantity_set_return
                    FROM tm_retur_keluar_pengadaan_item 
                    WHERE id_company = $id_company
                    group by 1,2
                    ORDER BY 1 DESC 
                ) b ON b.id_retur_keluar = a.id
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $id_company 
                    AND a.d_retur BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6' AND c.i_type in ('$i_type_group')
                GROUP BY 1,2,3,4,5,6,7,8,9
                UNION ALL
                SELECT a.id_company AS id_company, '$i_type_group' AS i_type, to_char(a.d_keluar_pengadaan,'YYYYMM') as i_periode, a.id AS id_document, 'tm_keluar_pengadaan_packing' AS e_table_name, 'STB Pengadaan ke Packing' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bb.id_product_base, sum(n_quantity_product_wip) AS n_qty, 0 AS v_price, 0 AS n_disc
                FROM tm_keluar_pengadaan_packing a
                INNER JOIN tm_keluar_pengadaan_packing_item_new b ON b.id_keluar_pengadaan = a.id
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $id_company
                    AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6' AND c.i_type in ('$i_type_group')
                GROUP BY 1,2,3,4,5,6,7,8,9
                UNION ALL	
                /** Start keluar adjustment **/
                SELECT a.id_company, '$i_type_group' AS i_type, to_char(a.d_adjustment,'YYYYMM') as i_periode, a.id AS id_adjustment, 'tm_adjustment_jadi' AS e_table_name, 'ADJUSTMENT' AS e_transaksi_name, 
                    TRUE AS f_out, concat(a.d_adjustment,' ',to_char(a.d_entry,'HH24:MI:SS.MS'))::timestamp AS d_entry,
                    b.id_product_base AS id_product, sum(b.n_quantity) AS n_quantity, 0 AS v_price, 0 AS n_disc
                FROM produksi.tm_adjustment_jadi a
                inner join produksi.tm_adjustment_jadi_item b on a.id = b.id_adjustment 
                inner join produksi.tr_bagian c on (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
                inner join produksi.tr_product_wip d on (d.id_product_base = b.id_product_base)
                WHERE a.id_company = $id_company AND a.i_status = '6'
                    AND a.d_adjustment BETWEEN '$dfrom' AND '$dto' and c.i_type in ('$i_type_group') AND b.n_quantity < 0
                GROUP BY 1,2,3,4,5,6,7,8,9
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

            mutasi AS (
                /* Gabung semua mutasi termasuk masuk makloon yang sudah diisi harga circular */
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
