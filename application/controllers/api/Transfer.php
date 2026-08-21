<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Transfer extends Ci_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        echo "Transfer Unity";
    }

    public function get_surat_jalan()
    {
        $this->load->model('bonkeluarqc/mmaster');

        $this->db->trans_begin();
        $query = $this->db->get_where("produksi.tr_link_db", ['f_status'=>'true'/* , 'id_company'=>'25' */]);
        if ($query->num_rows()>0) {
            foreach ($query->result() as $key) {
                $id_company_duta = $key->id_company_tujuan;
                // if ($key->id_company_tujuan != 12) continue;
                /******** SIMPAN UNIT JAHIT *********/
                $this->db->query(
                    "SELECT setval('produksi.tm_keluar_jahit_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_jahit), 1), false);
                    WITH sj AS (
                        SELECT * FROM produksi.dblink(
                            'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                            $$
                            select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , 
                            /* regexp_replace(regexp_replace(regexp_replace(regexp_replace(c.i_product_supplier, 'J$', ''), 'N$', ''), 'DOT$', ''), 'JP$', '')  AS i_product, */
                            LEFT(c.i_product_supplier,7)  AS i_product,
                            replace(b.e_product_name, 'JASA JAHIT ', '') as e_product_name, 
                            replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, /* sum(b.n_deliver) AS n_deliver, */ b.n_deliver, b.n_item_no, e.i_spb_po
                            from tm_sj a 
                            inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                            inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                            inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                            LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                            WHERE a.i_sj_type = '02' 
                                AND a.i_customer_id = '$key->id_company_from' AND a.i_company = '$key->id_company_unity' and (
                                    b.i_product like '%J' OR b.i_product like '%N' 
                                    OR b.i_product LIKE '%DOT' 
                                    OR b.i_product LIKE '%JP' 
                                    OR b.i_product LIKE '%JPE' 
                                    OR b.i_product LIKE '%PJ'
                                    OR b.i_product LIKE '%BT'
                                    OR b.i_product LIKE '%BK'
                                    OR b.i_product LIKE '%BB'
                                    OR b.i_product LIKE '%EB'
                                    OR b.i_product LIKE '%HJ'
                                    OR b.i_product LIKE '%JH'
                                    OR b.i_product LIKE '%JD'
                                    OR b.i_product LIKE '%PD'
                                    OR b.i_product LIKE '%PB'
                                    OR b.i_product LIKE '%JP'
                                    OR b.i_product LIKE '%JA'
                                ) /*and a.i_store = 'JKN11'*/ /*and b.n_deliver > 0*/ and a.f_sj_cancel = FALSE
                            AND a.d_sj >= current_date - INTERVAL '7 days'
                            AND (a.d_sj_entry >= now() - INTERVAL '30 minute' OR a.d_sj_update >= now() - INTERVAL '30 minute')
                            /*AND a.i_sj = 'SJ-2410-006296'*/
                            /* GROUP BY 1,2,3,4,5,6,7,8,9,11 */
                            order by a.d_sj desc, n_item_no asc
                            $$
                        ) AS get_data (
                            i_company int,
                            i_store varchar(10),
                            i_customer_id int,
                            i_sj varchar(50),
                            d_sj date,
                            i_product varchar(50),
                            e_product_name text,
                            e_product_motifname varchar(30),
                            d_sj_entry timestamp WITHOUT time ZONE,
                            n_deliver NUMERIC,
                            n_item_no int,
                            i_spb_po varchar
                        )	
                    ),
                    a AS (
                        INSERT INTO produksi.tm_keluar_jahit
                        (id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian)
                        select DISTINCT ON (id_company, i_sj, d_sj) id_company, i_sj, d_sj, i_bagian, 
                        l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian from ( 
                            select $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                            c.i_bagian as i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 
                            1 AS id_jenis_barang_keluar, $id_company_duta AS id_company_bagian,  COUNT(*) OVER (PARTITION BY i_sj, d_sj, c.i_bagian) AS count_wip
                            FROM sj a
                            INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                            left JOIN (
                                SELECT distinct on (b.id,  c.id) b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name, d.i_bagian
                                FROM produksi.tr_product_base b 
                                INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                                left join produksi.tr_bagian d on (d.i_type = '23' and d.id_company = b.id_company and b.i_brand  = any(d.id_brand_cover))
                                WHERE b.id_company = $id_company_duta 
                                order by b.id,  c.id, d.i_bagian 
                            ) c ON (c.i_product = a.i_product AND a.e_product_motifname = c.e_color_name and c.i_bagian is not null)
                            WHERE b.id_company = $key->id_company AND b.i_type = '10'
                            order by 2 desc
                        ) as x
                        , lateral (select case when $id_company_duta in (12) and i_tujuan is not null then i_tujuan else (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = $id_company_duta AND i_type = '23' ORDER BY id asc LIMIT 1) end as i_tujuan) as l1
                        ORDER BY id_company, i_sj, d_sj, count_wip DESC
                        ON CONFLICT (id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                        RETURNING id, i_keluar_jahit, d_keluar_jahit
                    ),
                    b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no, i_spb_po) AS (
                        SELECT i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no, i_spb_po
                        FROM sj a
                        INNER JOIN (
                            SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            WHERE b.id_company = $id_company_duta AND b.f_status = true
                        ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                    )

                    INSERT INTO produksi.tm_keluar_jahit_item
                    (id_company, id_keluar_jahit, id_product, id_color, n_quantity_product, n_sisa, e_remark, no_urut_unity)
                    SELECT $key->id_company AS id_company, a.id AS id_keluar_jahit, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, b.n_item_no
                    FROM a
                    INNER JOIN b ON (b.i_sj = a.i_keluar_jahit AND a.d_keluar_jahit = b.d_sj)
                    ON CONFLICT (id_company,id_keluar_jahit,id_product) DO UPDATE 
                        SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa, no_urut_unity=EXCLUDED.no_urut_unity;"
                );
                
                /******** SIMPAN UNIT PACKING *********/
                // $this->db->query(
                //     "SELECT setval('produksi.tm_keluar_qc_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_qc), 1), false);
                //     WITH sj AS (
                //         SELECT * FROM produksi.dblink(
                //             'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                //             $$
                //             select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , c.i_product_supplier as i_product, replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
                //             replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, sum(b.n_deliver) AS n_deliver 
                //             from tm_sj a 
                //             inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                //             inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                //             inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                //             where a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from' AND a.i_company = '$key->id_company_unity' and b.i_product like '%P' /*and a.i_store = 'JKN11'*/ /*and b.n_deliver > 0*/ and a.f_sj_cancel = FALSE
                //             /* AND a.d_sj >= current_date - INTERVAL '7 days' */
                //             AND (a.d_sj_entry >= now() - INTERVAL '30 minute' OR a.d_sj_update >= now() - INTERVAL '30 minute')
                //             /*and a.i_sj = 'SJ-2303-001439'*/
                //             GROUP BY 1,2,3,4,5,6,7,8,9
                //             order by a.d_sj desc
                //             $$
                //         ) AS get_data (
                //             i_company int,
                //             i_store varchar(10),
                //             i_customer_id int,
                //             i_sj varchar(50),
                //             d_sj date,
                //             i_product varchar(50),
                //             e_product_name text,
                //             e_product_motifname varchar(30),
                //             d_sj_entry timestamp WITHOUT time ZONE,
                //             n_deliver NUMERIC
                //         )	
                //     ),
                //     a AS (
                //         INSERT INTO produksi.tm_keluar_qc
                //         (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_tujuan)
                //         SELECT DISTINCT $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = '$id_company_duta' AND i_type = '04' ORDER BY id DESC LIMIT 1) AS i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 1 AS id_jenis_barang_keluar, $id_company_duta AS id_company_bagian
                //         FROM sj a
                //         INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                //         WHERE b.id_company = '$key->id_company' AND b.i_type = '12'
                //         ON CONFLICT (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                //         RETURNING id, i_keluar_qc, d_keluar_qc
                //     ),
                //     b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname) AS (
                //         SELECT i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname
                //         FROM sj a
                //         INNER JOIN (
                //             SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                //             INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                //             WHERE b.id_company = $id_company_duta
                //         ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                //     )
                //     INSERT INTO produksi.tm_keluar_qc_item
                //     (id_keluar_qc, id_product, id_color, n_quantity_product, n_sisa, e_remark, id_company, id_marker)
                //     SELECT a.id AS id_keluar_qc, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, $key->id_company AS id_company, 1 AS id_marker
                //     FROM a
                //     INNER JOIN b ON (b.i_sj = a.i_keluar_qc AND a.d_keluar_qc = b.d_sj)
                //     ON CONFLICT (id_company,id_keluar_qc,id_product) DO UPDATE 
                //         SET (n_quantity_product, n_sisa) = (produksi.tm_keluar_qc_item.n_quantity_product, produksi.tm_keluar_qc_item.n_sisa);"
                // );
                /** update sequence */
                $sql = "SELECT setval('produksi.tm_keluar_qc_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_qc), 1), false)";
                $this->db->query($sql);

                $sql_sj = "SELECT * FROM produksi.dblink(
                            'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                            $$
                            select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , LEFT(c.i_product_supplier,7) as i_product, replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
                            replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, /* sum(b.n_deliver) AS n_deliver, */ b.n_deliver, b.n_item_no, e.i_spb_po
                            from tm_sj a 
                            inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                            inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                            inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                            LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                            where a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from' 
                                AND a.i_company = '$key->id_company_unity' 
                                and (((
                                        b.i_product like '%P' OR b.i_product LIKE '%PE'
                                    ) and b.i_product not like '%JP') 
                                OR b.i_product LIKE '%PACK' OR b.i_product LIKE '%PG' OR b.i_product LIKE '%PR')
                                /*and a.i_store = 'JKN11'*/ /*and b.n_deliver > 0*/ 
                                and a.f_sj_cancel = FALSE
                                AND a.d_sj >= current_date - INTERVAL '7 days'
                                AND (a.d_sj_entry >= now() - INTERVAL '30 minute' OR a.d_sj_update >= now() - INTERVAL '30 minute')
                                /*AND (a.d_sj_entry >= now() - INTERVAL '1 day' OR a.d_sj_update >= now() - INTERVAL '1 day')*/
                            /*and a.i_sj = 'SJ-2306-003130'*/
                            /* GROUP BY 1,2,3,4,5,6,7,8,9 */
                            ORDER by a.d_sj DESC, n_item_no asc
                            $$
                        ) AS get_data (
                            i_company int,
                            i_store varchar(10),
                            i_customer_id int,
                            i_sj varchar(50),
                            d_sj date,
                            i_product varchar(50),
                            e_product_name text,
                            e_product_motifname varchar(30),
                            d_sj_entry timestamp,
                            n_deliver NUMERIC,
                            n_item_no int,
                            i_spb_po varchar
                        )   ";                
                
                $sql ="WITH sj AS ($sql_sj),
                    a AS (
                        INSERT INTO produksi.tm_keluar_qc
                        (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_tujuan)
                        /* SELECT DISTINCT $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                                (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = '$id_company_duta' AND i_type = '04' 
                                    ORDER BY id ASC LIMIT 1
                                ) AS i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 
                                'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 1 AS id_jenis_barang_keluar, 
                                $id_company_duta AS id_company_bagian
                        FROM sj a
                        INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                        WHERE b.id_company = '$key->id_company' AND b.i_type = '12'  */
                        select DISTINCT ON (id_company, i_sj, d_sj) id_company, i_sj, d_sj, i_bagian, 
                        l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian from ( 
                            select $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                            c.i_bagian as i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 
                            1 AS id_jenis_barang_keluar, $id_company_duta  AS id_company_bagian,  COUNT(*) OVER (PARTITION BY i_sj, d_sj, c.i_bagian) AS count_wip
                            FROM sj a
                            INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                            left JOIN (
                                SELECT distinct on (b.id,  c.id) b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name, d.i_bagian
                                FROM produksi.tr_product_base b 
                                INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                                left join produksi.tr_bagian d on (d.i_type = '04' and d.id_company = b.id_company and b.i_brand  = any(d.id_brand_cover))
                                WHERE b.id_company = $id_company_duta  
                                order by b.id,  c.id, d.i_bagian 
                            ) c ON (c.i_product = a.i_product AND a.e_product_motifname = c.e_color_name and c.i_bagian is not null)
                            WHERE b.id_company = $key->id_company AND b.i_type = '12'
                            order by 2 desc
                        ) as x
                        , lateral (select case when $id_company_duta in (12) and i_tujuan is not null then i_tujuan else (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = '$id_company_duta' AND i_type = '04' AND f_pusat = TRUE ORDER BY id asc LIMIT 1) end as i_tujuan) as l1
                        ORDER BY id_company, i_sj, d_sj, count_wip DESC
                        ON CONFLICT (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                        RETURNING id, i_keluar_qc, d_keluar_qc
                    ),
                    b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no, i_spb_po) AS (
                        SELECT i_sj, d_sj, id_product, id_color, sum(n_deliver) AS n_deliver, e_product_motifname, n_item_no, i_spb_po
                        FROM sj a
                        INNER JOIN (
                            SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            WHERE b.id_company = $id_company_duta AND b.f_status = true
                        ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                        GROUP BY 1,2,3,4,6,7,8
                    ),
                    c AS (
                        INSERT INTO produksi.tm_keluar_qc_item
                        (id_keluar_qc, id_product, id_color, n_quantity_product, n_sisa, e_remark, id_company, id_marker, no_urut_unity, i_document_om)
                        SELECT a.id AS id_keluar_qc, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, $key->id_company AS id_company, 1 AS id_marker, b.n_item_no, i_spb_po
                        FROM a
                        INNER JOIN b ON (b.i_sj = a.i_keluar_qc AND a.d_keluar_qc = b.d_sj) 
                        ON CONFLICT (id_company,id_keluar_qc,id_product) DO UPDATE 
                        SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa, no_urut_unity=EXCLUDED.no_urut_unity, i_document_om = EXCLUDED.i_document_om
                    )
                    SELECT id FROM a";

                $query = $this->db->query($sql);                

                /** generate tr_proses */
                // foreach ($query->result() as $row) {
                //     $id = $row->id;
                //     $this->mmaster->generate_tr_proses($id);
                // }
                /** */
            }
        }
        if ($this->db->trans_status() === false || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo "<center><h1>Data Gagal Disimpan :(</h1></center>";
        } else {
            $this->db->trans_commit();
            echo "<center><h1>Data Berhasil Disimpan :)</h1></center>";
        }
    }

    public function get_surat_jalan_unity()
    {
        $this->load->model('bonkeluarqc/mmaster');

        $this->db->trans_begin();
        $query = $this->db->get_where("produksi.tr_link_db", ['f_status'=>'true', 'id_company_tujuan'=>'14' , 'id_company'=>'21']);
        if ($query->num_rows()>0) {
            foreach ($query->result() as $key) {
                $id_company_duta = $key->id_company_tujuan;
                // if ($key->id_company_tujuan != 12) continue;
                /******** SIMPAN UNIT JAHIT *********/
                $this->db->query(
                    "SELECT setval('produksi.tm_keluar_jahit_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_jahit), 1), false);
                    WITH sj AS (
                        SELECT * FROM produksi.dblink(
                            'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                            $$
                            select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , 
                            /* regexp_replace(regexp_replace(regexp_replace(regexp_replace(c.i_product_supplier, 'J$', ''), 'N$', ''), 'DOT$', ''), 'JP$', '')  AS i_product, */
                            LEFT(c.i_product_supplier,7)  AS i_product,
                            replace(b.e_product_name, 'JASA JAHIT ', '') as e_product_name, 
                            replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, b.n_deliver/* , sum(b.n_deliver) AS n_deliver */, b.n_item_no
                            from tm_sj a 
                            inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                            inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                            inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                            WHERE a.i_sj_type = '02' AND b.n_deliver > 0
                                AND a.i_customer_id = '$key->id_company_from' AND a.i_company = '$key->id_company_unity' 
                                and (
                                    b.i_product like '%J' OR b.i_product like '%N' 
                                    OR b.i_product LIKE '%DOT' 
                                    OR b.i_product LIKE '%JP' 
                                    OR b.i_product LIKE '%JPE' 
                                    OR b.i_product LIKE '%PJ'
                                    OR b.i_product LIKE '%BT'
                                    OR b.i_product LIKE '%BK'
                                    OR b.i_product LIKE '%BB'
                                    OR b.i_product LIKE '%EB'
                                    OR b.i_product LIKE '%HJ'
                                    OR b.i_product LIKE '%JH'
                                    OR b.i_product LIKE '%JD'
                                    OR b.i_product LIKE '%PD'
                                    OR b.i_product LIKE '%PB'
                                    OR b.i_product LIKE '%JP'
                                    OR b.i_product LIKE '%JA')
                             /*and a.i_store = 'JKN11'*/ /*and b.n_deliver > 0*/ and a.f_sj_cancel = FALSE
                            /* AND a.d_sj >= current_date - INTERVAL '1 days' */
                            /* AND (a.d_sj_entry >= now() - INTERVAL '30 minute' OR a.d_sj_update >= now() - INTERVAL '30 minute') */
                            /* AND a.i_sj IN ('SJ-2503-003164') */
                            AND a.i_sj IN ('SJ-2505-003597')
                            /* GROUP BY 1,2,3,4,5,6,7,8,9,11 */
                            order by a.d_sj desc, n_item_no asc
                            $$
                        ) AS get_data (
                            i_company int,
                            i_store varchar(10),
                            i_customer_id int,
                            i_sj varchar(50),
                            d_sj date,
                            i_product varchar(50),
                            e_product_name text,
                            e_product_motifname varchar(30),
                            d_sj_entry timestamp WITHOUT time ZONE,
                            n_deliver NUMERIC,
                            n_item_no int
                        )	
                    ),
                    a AS (
                        INSERT INTO produksi.tm_keluar_jahit
                        (id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian)
                        select DISTINCT ON (id_company, i_sj, d_sj) id_company, i_sj, d_sj, i_bagian, 
                        l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian from ( 
                            select $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                            c.i_bagian as i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 
                            1 AS id_jenis_barang_keluar, $id_company_duta AS id_company_bagian,  COUNT(*) OVER (PARTITION BY i_sj, d_sj, c.i_bagian) AS count_wip
                            FROM sj a
                            INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                            left JOIN (
                                SELECT distinct on (b.id,  c.id) b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name, d.i_bagian
                                FROM produksi.tr_product_base b 
                                INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                                left join produksi.tr_bagian d on (d.i_type = '23' and d.id_company = b.id_company and b.i_brand  = any(d.id_brand_cover))
                                WHERE b.id_company = $id_company_duta 
                                order by b.id,  c.id, d.i_bagian 
                            ) c ON (c.i_product = a.i_product AND a.e_product_motifname = c.e_color_name and c.i_bagian is not null)
                            WHERE b.id_company = $key->id_company AND b.i_type = '10'
                            order by 2 desc
                        ) as x
                        , lateral (select case when $id_company_duta in (12) and i_tujuan is not null then i_tujuan else (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = $id_company_duta AND i_type = '23' ORDER BY id asc LIMIT 1) end as i_tujuan) as l1
                        ORDER BY id_company, i_sj, d_sj, count_wip DESC
                        ON CONFLICT (id_company, i_keluar_jahit, d_keluar_jahit, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                        RETURNING id, i_keluar_jahit, d_keluar_jahit
                    ),
                    b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no) AS (
                        SELECT i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname, n_item_no
                        FROM sj a
                        INNER JOIN (
                            SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            WHERE b.id_company = $id_company_duta AND b.f_status = true
                        ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                    )

                    INSERT INTO produksi.tm_keluar_jahit_item
                    (id_company, id_keluar_jahit, id_product, id_color, n_quantity_product, n_sisa, e_remark, no_urut_unity)
                    SELECT $key->id_company AS id_company, a.id AS id_keluar_jahit, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, b.n_item_no
                    FROM a
                    INNER JOIN b ON (b.i_sj = a.i_keluar_jahit AND a.d_keluar_jahit = b.d_sj)
                    ON CONFLICT (id_company,id_keluar_jahit,id_product) DO UPDATE 
                        SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa, no_urut_unity=EXCLUDED.no_urut_unity;"
                );
                
                /******** SIMPAN UNIT PACKING *********/
                // $this->db->query(
                //     "SELECT setval('produksi.tm_keluar_qc_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_qc), 1), false);
                //     WITH sj AS (
                //         SELECT * FROM produksi.dblink(
                //             'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                //             $$
                //             select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , c.i_product_supplier as i_product, replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
                //             replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, sum(b.n_deliver) AS n_deliver 
                //             from tm_sj a 
                //             inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                //             inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                //             inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                //             where a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from' AND a.i_company = '$key->id_company_unity' and b.i_product like '%P' /*and a.i_store = 'JKN11'*/ /*and b.n_deliver > 0*/ and a.f_sj_cancel = FALSE
                //             /* AND a.d_sj >= current_date - INTERVAL '7 days' */
                //             AND (a.d_sj_entry >= now() - INTERVAL '30 minute' OR a.d_sj_update >= now() - INTERVAL '30 minute')
                //             /*and a.i_sj = 'SJ-2303-001439'*/
                //             GROUP BY 1,2,3,4,5,6,7,8,9
                //             order by a.d_sj desc
                //             $$
                //         ) AS get_data (
                //             i_company int,
                //             i_store varchar(10),
                //             i_customer_id int,
                //             i_sj varchar(50),
                //             d_sj date,
                //             i_product varchar(50),
                //             e_product_name text,
                //             e_product_motifname varchar(30),
                //             d_sj_entry timestamp WITHOUT time ZONE,
                //             n_deliver NUMERIC
                //         )	
                //     ),
                //     a AS (
                //         INSERT INTO produksi.tm_keluar_qc
                //         (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_tujuan)
                //         SELECT DISTINCT $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = '$id_company_duta' AND i_type = '04' ORDER BY id DESC LIMIT 1) AS i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 1 AS id_jenis_barang_keluar, $id_company_duta AS id_company_bagian
                //         FROM sj a
                //         INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                //         WHERE b.id_company = '$key->id_company' AND b.i_type = '12'
                //         ON CONFLICT (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                //         RETURNING id, i_keluar_qc, d_keluar_qc
                //     ),
                //     b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname) AS (
                //         SELECT i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname
                //         FROM sj a
                //         INNER JOIN (
                //             SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                //             INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                //             WHERE b.id_company = $id_company_duta
                //         ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                //     )
                //     INSERT INTO produksi.tm_keluar_qc_item
                //     (id_keluar_qc, id_product, id_color, n_quantity_product, n_sisa, e_remark, id_company, id_marker)
                //     SELECT a.id AS id_keluar_qc, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, $key->id_company AS id_company, 1 AS id_marker
                //     FROM a
                //     INNER JOIN b ON (b.i_sj = a.i_keluar_qc AND a.d_keluar_qc = b.d_sj)
                //     ON CONFLICT (id_company,id_keluar_qc,id_product) DO UPDATE 
                //         SET (n_quantity_product, n_sisa) = (produksi.tm_keluar_qc_item.n_quantity_product, produksi.tm_keluar_qc_item.n_sisa);"
                // );
                /** update sequence */
                $sql = "SELECT setval('produksi.tm_keluar_qc_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_qc), 1), false)";
                $this->db->query($sql);

                $sql_sj = "SELECT * FROM produksi.dblink(
                            'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                            $$
                            select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , LEFT(c.i_product_supplier,7) as i_product, replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
                            replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, b.n_deliver /* , sum(b.n_deliver) AS n_deliver  */
                            from tm_sj a 
                            inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                            inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                            inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                            where a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from' 
                                AND a.i_company = '$key->id_company_unity' 
                                and ((b.i_product like '%P' and b.i_product not like '%JP') OR b.i_product LIKE '%PACK' OR b.i_product LIKE '%PG' OR b.i_product LIKE '%PR')
                                /*and a.i_store = 'JKN11'*/ /*and b.n_deliver > 0*/ 
                                and a.f_sj_cancel = FALSE
                                AND a.d_sj >= current_date - INTERVAL '1 days'
                                /* AND (a.d_sj_entry >= now() - INTERVAL '30 minute' OR a.d_sj_update >= now() - INTERVAL '30 minute') */
                                /*AND (a.d_sj_entry >= now() - INTERVAL '1 day' OR a.d_sj_update >= now() - INTERVAL '1 day')*/
                           and a.i_sj in ('SJ-2505-006430','SJ-2505-006428')
                            /* GROUP BY 1,2,3,4,5,6,7,8,9 */
                            ORDER by a.d_sj DESC, n_item_no asc
                            $$
                        ) AS get_data (
                            i_company int,
                            i_store varchar(10),
                            i_customer_id int,
                            i_sj varchar(50),
                            d_sj date,
                            i_product varchar(50),
                            e_product_name text,
                            e_product_motifname varchar(30),
                            d_sj_entry timestamp,
                            n_deliver NUMERIC
                        )   ";                
                
                $sql ="WITH sj AS ($sql_sj),
                    a AS (
                        INSERT INTO produksi.tm_keluar_qc
                        (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_tujuan)
                        select DISTINCT ON (id_company, i_sj, d_sj) id_company, i_sj, d_sj, i_bagian, 
                        l1.i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_bagian from ( 
                            select $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                            c.i_bagian as i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 
                            1 AS id_jenis_barang_keluar, $id_company_duta  AS id_company_bagian,  COUNT(*) OVER (PARTITION BY i_sj, d_sj, c.i_bagian) AS count_wip
                            FROM sj a
                            INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                            left JOIN (
                                SELECT distinct on (b.id,  c.id) b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name, d.i_bagian
                                FROM produksi.tr_product_base b 
                                INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                                left join produksi.tr_bagian d on (d.i_type = '04' and d.id_company = b.id_company and b.i_brand  = any(d.id_brand_cover))
                                WHERE b.id_company = $id_company_duta  
                                order by b.id,  c.id, d.i_bagian 
                            ) c ON (c.i_product = a.i_product AND a.e_product_motifname = c.e_color_name and c.i_bagian is not null)
                            WHERE b.id_company = $key->id_company AND b.i_type = '12'
                            order by 2 desc
                        ) as x
                        , lateral (select case when $id_company_duta in (12) and i_tujuan is not null then i_tujuan else (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = '$id_company_duta' AND i_type = '04' ORDER BY id ASC LIMIT 1) end as i_tujuan) as l1
                        ORDER BY id_company, i_sj, d_sj, count_wip DESC
                        ON CONFLICT (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, d_entry) DO UPDATE SET d_update = now()
                        RETURNING id, i_keluar_qc, d_keluar_qc
                    ),
                    b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname) AS (
                        SELECT i_sj, d_sj, id_product, id_color, sum(n_deliver) AS n_deliver, e_product_motifname
                        FROM sj a
                        INNER JOIN (
                            SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            WHERE b.id_company = $id_company_duta AND b.f_status = true
                        ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                        GROUP BY 1,2,3,4,6
                    ),
                    c AS (
                        INSERT INTO produksi.tm_keluar_qc_item
                        (id_keluar_qc, id_product, id_color, n_quantity_product, n_sisa, e_remark, id_company, id_marker)
                        SELECT a.id AS id_keluar_qc, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, $key->id_company AS id_company, 1 AS id_marker
                        FROM a
                        INNER JOIN b ON (b.i_sj = a.i_keluar_qc AND a.d_keluar_qc = b.d_sj) 
                        ON CONFLICT (id_company,id_keluar_qc,id_product) DO UPDATE 
                        SET n_quantity_product = excluded.n_quantity_product, n_sisa = excluded.n_sisa
                    )
                    SELECT id FROM a";

                $query = $this->db->query($sql);                

                /** generate tr_proses */
                // foreach ($query->result() as $row) {
                //     $id = $row->id;
                //     $this->mmaster->generate_tr_proses($id);
                // }
                /** */
            }
        }
        if ($this->db->trans_status() === false || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo "<center><h1>Data Gagal Disimpan :(</h1></center>";
        } else {
            $this->db->trans_commit();
            echo "<center><h1>Data Berhasil Disimpan :)</h1></center>";
        }
    }

    public function import_sj_from_dbunit()
    {
        $this->load->model('bonkeluarqc/mmaster');

        $this->db->trans_begin();
        $id_company_duta = 4;
        $query = $this->db->get_where("produksi.tr_link_db", ['f_status'=>'true']);
        if ($query->num_rows()>0) {
            foreach ($query->result() as $key) {                
                /******** SIMPAN UNIT PACKING *********/
                
                /** update sequence */
                $sql = "SELECT setval('produksi.tm_keluar_qc_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_keluar_qc), 1), false)";
                $this->db->query($sql);

                $sql_sj = "SELECT * FROM produksi.dblink(
                            'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                            $$
                            select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , c.i_product_supplier as i_product, replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
                            replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, sum(b.n_deliver) AS n_deliver 
                            from tm_sj a 
                            inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                            inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                            inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
                            where a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from' 
                                AND a.i_company = '$key->id_company_unity' 
                                and b.i_product like '%P' 
                                /*and a.i_store = 'JKN11'*/ /*and b.n_deliver > 0*/ 
                                and a.f_sj_cancel = FALSE
                                /* AND a.d_sj >= current_date - INTERVAL '7 days' */
                                AND (a.d_sj_entry >= now() - INTERVAL '30 minute' OR a.d_sj_update >= now() - INTERVAL '30 minute')
                                /*AND (a.d_sj_entry >= now() - INTERVAL '1 day' OR a.d_sj_update >= now() - INTERVAL '1 day')*/
                            /*and a.i_sj = 'SJ-2306-003130'*/
                            GROUP BY 1,2,3,4,5,6,7,8,9
                            ORDER by a.d_sj DESC
                            $$
                        ) AS get_data (
                            i_company int,
                            i_store varchar(10),
                            i_customer_id int,
                            i_sj varchar(50),
                            d_sj date,
                            i_product varchar(50),
                            e_product_name text,
                            e_product_motifname varchar(30),
                            d_sj_entry timestamp WITHOUT time ZONE,
                            n_deliver NUMERIC
                        )	";                
                
                $sql ="WITH sj AS ($sql_sj),
                    a AS (
                        INSERT INTO produksi.tm_keluar_qc
                        (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status, e_approve, d_approve, e_remark, d_entry, id_jenis_barang_keluar, id_company_tujuan)
                        SELECT DISTINCT $key->id_company AS id_company, i_sj, d_sj, b.i_bagian, 
                                (SELECT i_bagian FROM produksi.tr_bagian WHERE id_company = '$id_company_duta' AND i_type = '04' 
                                    ORDER BY id DESC LIMIT 1
                                ) AS i_tujuan, 6 AS i_status, 'System' AS e_approve, current_date AS d_approve, 
                                'Transfer dari unity' AS e_remark, d_sj_entry AS d_entry, 1 AS id_jenis_barang_keluar, 
                                $id_company_duta AS id_company_bagian
                        FROM sj a
                        INNER JOIN produksi.tr_bagian b ON (b.id_company_unity = a.i_company AND lower(trim(a.i_store)) = lower(trim(b.i_store_unity)))
                        WHERE b.id_company = '$key->id_company' AND b.i_type = '12' 
                            AND a.i_sj NOT IN (
                                SELECT i_keluar_qc FROM produksi.tm_keluar_qc
                                WHERE lower(e_approve) = 'system' AND lower(e_remark) = 'transfer dari unity' AND id_company = '$key->id_company'
                            )
                            /*
                            AND concat(trim(a.i_company::text), trim(a.i_sj)) NOT IN (
                                SELECT concat(trim(id_company::text), trim(i_keluar_qc)) FROM produksi.tm_keluar_qc 
                                    WHERE lower(e_approve) = 'system'
                                    AND lower(e_remark) = 'transfer dari unity' 
                                    AND id_company = '$key->id_company'
                            )
                            */
                        /*ON CONFLICT (id_company, i_keluar_qc, d_keluar_qc, i_bagian, i_tujuan, i_status) DO NOTHING*/
                        RETURNING id, i_keluar_qc, d_keluar_qc
                    ),
                    b (i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname) AS (
                        SELECT i_sj, d_sj, id_product, id_color, n_deliver, e_product_motifname
                        FROM sj a
                        INNER JOIN (
                            SELECT b.id AS id_product, i_product_base AS i_product, c.id AS id_color, c.e_color_name FROM produksi.tr_product_base b 
                            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                            WHERE b.id_company = $id_company_duta
                        ) b ON (b.i_product = a.i_product AND a.e_product_motifname = b.e_color_name)
                    ),
                    c AS (
                        INSERT INTO produksi.tm_keluar_qc_item
                        (id_keluar_qc, id_product, id_color, n_quantity_product, n_sisa, e_remark, id_company, id_marker)
                        SELECT a.id AS id_keluar_qc, b.id_product, b.id_color, b.n_deliver AS n_quantity_product, b.n_deliver AS n_sisa, b.e_product_motifname AS e_remark, $key->id_company AS id_company, 1 AS id_marker
                        FROM a
                        INNER JOIN b ON (b.i_sj = a.i_keluar_qc AND a.d_keluar_qc = b.d_sj) 
                        ON CONFLICT (id_company,id_keluar_qc,id_product) DO NOTHING
                    )
                    SELECT id FROM a";

                $query = $this->db->query($sql);                

                /** generate tr_proses */
                foreach ($query->result() as $row) {
                    $id = $row->id;
                    $this->mmaster->generate_tr_proses($id);
                }
                /** */
            }
        }
        if ($this->db->trans_status() === false || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo "<center><h1>Data Gagal Disimpan :(</h1></center>";
        } else {
            $this->db->trans_commit();
            echo "<center><h1>Data Berhasil Disimpan :)</h1></center>";
        }
    }
}
