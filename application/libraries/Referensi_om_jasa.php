<?php

class Referensi_om_jasa
{

    protected $CI;
    protected $table_src = 'tm_penerimaan_order';
    protected $table_src_item = 'tm_penerimaan_order_item';
    protected $table_sj = 'tm_sj';
    protected $table_sj_item = 'tm_sj_item';

    public $id_company;

    private $d_from;
    private $d_to;

    public $data_header = [];
    public $data_detail = [];

    public $STATUS_FINAL_APPROVE = '6';

    public function __construct($id_company = null, $d_from = null, $d_to = null)
    {
        $this->CI = &get_instance();

        /** default parameter */
        if ($id_company == null) {
            $id_company = $_SESSION['userdata']['id_company'];
        }
        $this->id_company = $id_company;

        if ($d_from == null) {
            $d_from = date('Y-m-d');
        }
        $this->d_from = $d_from;

        if ($d_to == null) {
            $d_to = date('Y-m-d');
        }
        $this->d_to = $d_to;

        $this->init();
    }

    public function init()
    {
        /** baca referensi di perimaan sesuai tgl */
        /** Data header */
        $sql = $this->get_sql_penerimaan_order_spb();
    }

    public function get_sql_penerimaan_order_spb()
    {
        /* optimasi query */
        // $sql = <<<SQL
        //     WITH CTE AS (
        //         SELECT a.id, a.id_company, a.i_document, a.d_document,
        //             d.i_customer, d.e_customer_name,
        //             c.i_referensi_om, c.i_referensi_sj,
        //             b.id_product, b.n_quantity, COALESCE(x.n_quantity_jasa_kirim, 0) AS n_quantity_jasa_kirim,
        //             CASE
        //                 WHEN x.n_quantity_jasa_kirim::numeric > 0
        //                     THEN x.n_quantity_jasa_kirim::numeric / b.n_quantity::numeric
        //                     ELSE 0
        //             END	AS persentase_item
        //         FROM tm_penerimaan_order a
        //         INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id
        //         INNER JOIN tm_spj c ON c.id = a.id_document_reff
        //         INNER JOIN tr_customer d ON d.id = c.id_customer
        //         LEFT JOIN (
        //             /** dummy query * update dengan baca ke tm_sj */
        //             SELECT 1 AS id, '' AS i_product_jasa, 0 AS n_quantity_jasa_kirim
        //         ) x ON x.id = a.id AND x.i_product_jasa = b.i_product_jasa
        //         WHERE a.id_company = $this->id_company AND a.i_status = '$this->STATUS_FINAL_APPROVE'
        //     )
        //     SELECT
        //         id, id_company, i_document, d_document, i_customer, e_customer_name,
        //         i_referensi_om, i_referensi_sj,
        //         (
        //             sum(a.persentase_item) OVER (PARTITION BY i_document)::numeric /
        //             count(a.i_document)
        //         ) AS persentase_document
        //     FROM CTE a
        //     GROUP BY
        //     id, id_company, i_document, d_document, i_customer, e_customer_name,
        //     i_referensi_om, i_referensi_sj, persentase_item
        // SQL;

        /** persentase by persen item */
        // $sql = <<<SQL
        //     WITH CTE AS (
        //         SELECT
        //             a.id,
        //             a.id_company,
        //             a.i_document,
        //             a.d_document,
        //             d.i_customer,
        //             d.e_customer_name,
        //             c.i_referensi_om,
        //             c.i_referensi_sj,
        //             b.id_product,
        //             b.n_quantity,
        //             COALESCE(x.n_quantity_jasa_kirim, 0) AS n_quantity_jasa_kirim,
        //             CASE
        //                 WHEN x.n_quantity_jasa_kirim::NUMERIC > 0 THEN x.n_quantity_jasa_kirim::NUMERIC / b.n_quantity::NUMERIC
        //                 ELSE 0
        //             END AS persentase_kirim,
        //             x.total_item
        //         FROM tm_penerimaan_order a
        //         INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id
        //         INNER JOIN tm_spj c ON c.id = a.id_document_reff
        //         INNER JOIN tr_customer d ON d.id = c.id_customer
        //         LEFT JOIN (
        //                 SELECT
        //                     a.id,
        //                     b.i_product_jasa,
        //                     f.n_quantity AS n_quantity_jasa_kirim,
        //                     d.n_quantity AS n_quantity_spj,
        //                     count(a.id) AS total_item
        //                 FROM tm_penerimaan_order a
        //                 INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id
        //                 INNER JOIN tm_spj c ON c.id = a.id_document_reff AND c.i_status = '6'
        //                 INNER JOIN tm_spj_item d ON d.id_document = c.id AND d.id_product = b.id_product
        //                 LEFT JOIN tm_sj e ON e.id_document_reff = c.id
        //                     AND e.f_jasa = 't'
        //                     AND e.i_status IN ('1','2','3','6')
        //                 LEFT JOIN tm_sj_item f ON f.id_document = e.id AND f.id_product = d.id_product
        //                 GROUP BY 1,2,3,4
        //             ) x ON x.id = a.id AND x.i_product_jasa = b.i_product_jasa
        //         WHERE a.id_company = $this->id_company AND a.i_status = '$this->STATUS_FINAL_APPROVE'
        //     )
        //     SELECT DISTINCT
        //         id,
        //         id_company,
        //         i_document,
        //         d_document,
        //         i_customer,
        //         e_customer_name,
        //         i_referensi_om,
        //         i_referensi_sj,
        //         sum(a.persentase_kirim),
        //         sum(a.total_item),
        //         (sum(a.persentase_kirim) / sum(a.total_item)) AS persentase_document
        //     FROM CTE a
        //     GROUP BY id, id_company, i_document, d_document, i_customer, e_customer_name, i_referensi_om, i_referensi_sj
        //     /* HAVING (sum(a.persentase_kirim) / sum(a.total_item)) < 1 */
        // SQL;

        /** persentase by quantity */
        /* $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    a.id,
                    a.id_company,
                    a.i_document,
                    a.d_document,
                    d.i_customer,
                    d.e_customer_name,
                    c.i_referensi_om,
                    c.i_referensi_sj,
                    b.id_product,
                    b.n_quantity,
                    COALESCE(x.n_quantity_jasa_kirim, 0) AS n_quantity_jasa_kirim
                FROM tm_penerimaan_order a
                INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id
                INNER JOIN tm_spj c ON c.id = a.id_document_reff
                INNER JOIN tr_customer d ON d.id = c.id_customer
                LEFT JOIN (
                    SELECT
                        a.id,
                        d.id_product,
                        d.e_table_name,
                        sum(f.n_quantity) AS n_quantity_jasa_kirim,
                        sum(d.n_quantity) AS n_quantity_spj
                    FROM tm_penerimaan_order a
                    INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id
                    INNER JOIN tm_spj c ON c.id = a.id_document_reff AND c.i_status = '6'
                    INNER JOIN tm_spj_item d ON d.id_document = c.id AND d.id_product = b.id_product
                    LEFT JOIN tm_sj e ON e.id_document_reff = c.id AND e.f_jasa = 't' AND e.i_status IN ('1', '2', '3', '6')
                    LEFT JOIN tm_sj_item f ON f.id_document = e.id AND f.id_product = d.id_product
                    GROUP BY 1, 2, 3
                ) x ON x.id = a.id AND x.id_product = b.id_product AND x.e_table_name = b.e_table_name
                WHERE a.id_company = $this->id_company AND a.i_status = '$this->STATUS_FINAL_APPROVE'
            )
            SELECT
                id,
                id_company,
                i_document,
                d_document,
                i_customer,
                e_customer_name,
                i_referensi_om,
                i_referensi_sj,
                round(
                    (sum(n_quantity_jasa_kirim )/ sum(n_quantity))
                , 2) AS persentase_document
            FROM CTE a
            GROUP BY id, id_company, i_document, d_document,	i_customer, e_customer_name, i_referensi_om, i_referensi_sj
        SQL; */


        $sql = <<<SQL
            WITH SJ AS (
                SELECT b.id_document_reff, b.id_product, sum(b.n_quantity) AS n_quantity_sj
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                WHERE a.i_status IN ('1','2','3','6') AND a.id_company = '$this->id_company'
                GROUP BY 1,2
                /* ORDER BY 1,2 */
            )
            SELECT aaab.id_document, aaab.i_product_jasa AS i_product,
            CASE WHEN aaab.e_table_name  = 'tr_product_base' THEN concat(aaab.e_product_jasa_name, ' ~ ', c.e_color_name, ' ~ ', d.e_size_name) ELSE a.e_product_jasa_name END AS e_product_name, COALESCE(aaab.n_quantity,0) AS n_quantity, sum(COALESCE(b.n_quantity_sj,0)) AS n_realisasi
            FROM tm_penerimaan_order aaa
            INNER JOIN tm_penerimaan_order_item aaab ON aaab.id_document = aaa.id
            INNER JOIN tm_spj aa on aa.id = aaa.id_document_reff AND aa.i_status = '6'
            INNER JOIN tm_spj_item a on a.id_document = aa.id AND a.id_product = aaab.id_product
            LEFT JOIN tr_product_base ab ON (ab.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = ab.i_color AND ab.id_company = c.id_company)
            LEFT JOIN tr_size d ON (d.id = ab.id_size)
            LEFT JOIN SJ b	ON (b.id_document_reff = a.id_document AND a.id_product = b.id_product)
            WHERE aaa.id_company = '$this->id_company' AND aaa.i_status = '6'
            GROUP BY 1,2,3,4
            /* ORDER BY 1,2,3 */
        SQL;
        // var_dump($sql); die();
        return $sql;
    }
}
