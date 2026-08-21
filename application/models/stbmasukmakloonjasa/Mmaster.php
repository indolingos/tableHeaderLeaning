<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_stb_masuk_makloon_jasa';
    protected $table_item = 'tm_stb_masuk_makloon_jasa_item';

    function data($i_menu, $folder, $dfrom, $dto, $id_bagian)
    {
        $idcompany  = $this->id_company;

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
        } else {
            $dfrom = date('Y-m-01');
            $dto   = date('Y-m-d');
        }

        $bag = "";
        if ($id_bagian != '' && $id_bagian != 'all') {
            $bag = "AND aaa.id_bagian_pembuat = '$id_bagian'";
        }

        $sql = <<<SQL
            WITH dept_cover AS (
                SELECT b.id
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b
                    ON b.i_bagian = a.i_bagian
                    AND a.id_company = b.id_company
                WHERE a.i_departement = '$this->i_departement'
                    AND a.id_company = '$this->id_company'
                    AND a.username = '$this->username'
            ), closing_data AS (
                SELECT
                    b.id_closing,
                    b.id_closing_transaction,
                    a.i_periode
                FROM tm_closing a
                INNER JOIN tm_closing_item b
                    ON b.id_closing = a.id
                WHERE a.id_company = $this->id_company
                    AND b.f_open_closing = false
            ), CTE AS (
                SELECT
                    DISTINCT
                    aaa.id as no,
                    aaa.id,
                    aaa.i_document,
                    to_char(aaa.d_document, 'dd-mm-yyyy') as d_document,
                    concat(e.e_bagian_name, ' (', e.i_bagian, ')') as e_bagian_pembuat,
                    concat(ee.e_bagian_name, ' (', ee.i_bagian, ')') as e_bagian_pengirim,
                    aa.i_document as i_document_referensi,
                    to_char(aa.d_document, 'dd-mm-yyyy') as d_document_referensi,
                    b.i_referensi_om,
                    to_char(b.d_referensi_om, 'dd-mm-yyyy') as d_referensi_om,
                    b.i_referensi_sj,
                    concat(c.e_customer_name, ' (', c.i_customer, ')') as e_customer_name,
                    aaa.e_remark,
                    e_status_name,
                    label_color,
                    l.i_level,
                    l.e_level_name,
                    td.i_departement,
                    td.e_departement_name,
                    aaa.i_status,
                    k.id_closing
                FROM
                    tm_stb_masuk_makloon_jasa aaa
                INNER JOIN tm_stb_keluar_makloon_jasa aa ON
                    (aa.id = aaa.id_document_reff)
                INNER JOIN tm_penerimaan_order a ON
                    (a.id_document_om = aa.id_document_om and a.id_document_om = aaa.id_document_om)
                INNER JOIN tm_spj b ON
                    (b.id = a.id_document_reff)
                INNER JOIN tr_customer c ON
                    (c.id = b.id_customer)
                inner join tr_type_makloon_base d on
                    (d.id = aaa.id_type_makloon)
                inner join tr_bagian e on
                    (e.id = aaa.id_bagian_pembuat)
                inner join tr_bagian ee on
                    (ee.id = aaa.id_bagian_pengirim)
                INNER JOIN tr_status_document st ON
                    (st.i_status = aaa.i_status)
                LEFT JOIN public.tr_menu_approve f on
                    (aaa.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
                LEFT JOIN public.tr_departement td on (f.i_departement = td.i_departement)
                LEFT JOIN public.tm_menu g ON (g.i_menu = '$i_menu')
                LEFT JOIN closing_data k ON g.id_closing_transaction = k.id_closing_transaction AND k.i_periode = EXTRACT(YEAR FROM aaa.d_document)::text || LPAD(EXTRACT(MONTH FROM aaa.d_document)::text, 2, '0')
                WHERE
                    aaa.i_status <> '5'
                    and a.i_status = '6'
                    and aaa.id_company = '$idcompany'
                    AND aaa.d_document BETWEEN '$dfrom' AND '$dto'
                    AND EXISTS (
                        SELECT 1 FROM dept_cover dc
                        WHERE dc.id IN (aaa.id_bagian_pengirim, aaa.id_bagian_pembuat)
                    )
                    $bag
            )
            SELECT no, id, i_document, d_document, e_bagian_pembuat, e_bagian_pengirim, i_document_referensi, d_document_referensi, i_referensi_om, d_referensi_om, i_referensi_sj, e_customer_name, e_remark, e_status_name, label_color, i_level, e_level_name, i_departement, e_departement_name, i_status, id_closing
            FROM CTE
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $departemen = /* ($data['e_departement_name']==null) ? $data['e_bagian_pembuat'] : */ $data['e_departement_name'] ;
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name']. ' ' . $departemen;
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) use($i_menu, $folder, $dfrom, $dto, $id_bagian) {
            $id      = trim($data['id']);
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                /* if (check_role($i_menu, 5) && $i_status == '6') {
                    // $data .= "<a href=\"#\" title='Print Harga' onclick='printx(\"$iop\",\"$idpp\",\"$idop\",\"#main\"); return false;'><i class='ti-printer mr-3'></i></a>";
                    $data .= "<a href=\"#\" title='Print STB Keluar' onclick='printnonharga(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-success mr-3'></i></a>";
                }

                if (check_role($i_menu, 5) && $i_status != '9') {
                    // $data .= "<a href=\"#\" title='Print Harga' onclick='printx(\"$iop\",\"$idpp\",\"$idop\",\"#main\"); return false;'><i class='ti-printer mr-3'></i></a>";
                    $data .= "<a href=\"#\" title='Print STB' onclick='printstb(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-info mr-3'></i></a>";
                } */

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$id_bagian\"); return false;'><i class='ti-close fa-lg text-danger mr-3'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_departement');
        $datatables->hide('e_departement_name');
        // $datatables->hide('id_bagian_pembuat');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    function datastbkeluar($i_menu, $folder, $dfrom, $dto, $id_bagian)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and aa.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $dfrom = date('Y-m-01');
            $dto   = date('Y-m-d');
            $where = "";
        }

        $bag = "";
        if ($id_bagian != '' && $id_bagian != 'all') {
            $bag = "AND aa.id_bagian_penerima = '$id_bagian'";
        }

        // var_dump($id_bagian, $bag);

        /** filter user cover */
        // $where_bagian_cover = "AND aa.id_bagian_pembuat IN (SELECT
        //         b.id
        //     FROM
        //         tr_departement_cover a
        //     INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
        //     WHERE
        //         i_departement = '" . $this->session->userdata('i_departement') . "'
        //         AND i_level = '" . $this->session->userdata('i_level') . "'
        //         AND a.id_company = '" . $this->session->userdata('id_company') . "'
        //         AND username = '" . $this->session->userdata('username') . "')";

        // $sql = <<<SQL
        //     WITH CTE AS (
        //         SELECT aa.id, aa.id_company, aa.i_document, aa.d_document,
        //             d.i_customer, d.e_customer_name,
        //             c.i_referensi_om, c.i_referensi_sj,
        //             ab.id_product, ab.n_quantity, COALESCE(x.n_quantity_jasa_kirim, 0) AS n_quantity_jasa_kirim,
        //             CASE
        //                 WHEN x.n_quantity_jasa_kirim::numeric > 0
        //                     THEN x.n_quantity_jasa_kirim::numeric / nullif(ab.n_quantity::numeric,0)
        //                     ELSE 0
        //             END	AS persentase_item
        //         FROM tm_stb_keluar_makloon_jasa aa
        //         inner join tm_stb_keluar_makloon_jasa_item ab on ab.id_document = aa.id
        //         inner join tm_penerimaan_order a on a.id_document_om = aa.id_document_om
        //         INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id and b.id_product = ab.id_product
        //         INNER JOIN tm_spj c ON c.id = a.id_document_reff
        //         INNER JOIN tr_customer d ON d.id = c.id_customer
        //         LEFT JOIN (
        //             /** dummy query * update dengan baca ke tm_sj */
        //             SELECT a.id_document_reff as id, b.id_product AS id_product, sum(b.n_quantity) AS n_quantity_jasa_kirim
        //             from tm_stb_masuk_makloon_jasa a
        //             inner join tm_stb_masuk_makloon_jasa_item b on b.id_document = a.id
        //             where a.id_company = $this->id_company and a.i_status IN ('1','2','3','6')
        //             group by 1,2
        //         ) x ON x.id = aa.id AND x.id_product = ab.id_product
        //         WHERE a.id_company = $this->id_company AND a.i_status = '6'
        //         AND aa.id_bagian_penerima in (
        //             SELECT
        //                 b.id
        //             FROM
        //                 tr_departement_cover a
        //             INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
        //             WHERE
        //                 i_departement = '$this->i_departement'
        //                 AND a.id_company = '$this->id_company'
        //                 AND username = '$this->username'
        //         )
        //         AND aa.id_bagian_pembuat in (
        //             SELECT
        //                 b.id
        //             FROM
        //                 tr_departement_cover a
        //             INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
        //             WHERE
        //                 i_departement = '$this->i_departement'
        //                 AND a.id_company = '$this->id_company'
        //                 AND username = '$this->username'
        //         )
        //     )
        //     SELECT
        //         id, id_company, i_document, d_document, i_customer, e_customer_name,
        //         i_referensi_om, i_referensi_sj,
        //         (
        //             sum(a.persentase_item) /* OVER (PARTITION BY i_document) */::numeric /
        //             count(a.i_document)
        //         ) AS persentase_document
        //     FROM CTE a
        //     GROUP BY
        //     id, id_company, i_document, d_document, i_customer, e_customer_name,
        //     i_referensi_om, i_referensi_sj/* , persentase_item */
        // SQL;

        // $sql_full = <<<SQL
        //     SELECT
        //         DISTINCT
        //         aa.id AS no,
        //         aa.id,
        //         b.id as id_spj,
        //         aa.id_document_om,
        //         aa.e_table_name,
        //         concat(e.e_bagian_name, ' (', e.i_bagian, ')') as e_bagian_pembuat,
        //         aa.i_document,
        //         aa.d_document,
        //         concat(ee.e_bagian_name, ' (', ee.i_bagian, ')') as e_bagian_penerima,
        //         b.i_referensi_om,
        //         to_char(b.d_referensi_om, 'dd-mm-yyyy') AS d_referensi_om,
        //         b.i_referensi_sj,
        //         aa.e_remark,
        //         k.id_closing,
        //         l.persentase_document,
        //         aa.id_bagian_penerima
        //     FROM
        //         tm_stb_keluar_makloon_jasa aa
        //     INNER JOIN tm_penerimaan_order a ON
        //         (a.id_document_om = aa.id_document_om AND a.i_status = '6')
        //     INNER JOIN tm_spj b ON
        //         (b.id = a.id_document_reff AND b.i_status = '6')
        //     INNER JOIN tr_customer c ON
        //         (c.id = b.id_customer)
        //     inner join tr_bagian e on
        //         (e.id = aa.id_bagian_pembuat)
        //     inner join tr_bagian ee on
        //         (ee.id = aa.id_bagian_penerima)
        //     LEFT JOIN public.tm_menu gg ON
        //         (gg.i_menu = '$i_menu')
        //     LEFT JOIN (
        //         SELECT b.id_closing, id_closing_transaction,
        //             a.i_periode, b.f_open_closing
        //         FROM tm_closing a
        //         INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
        //         WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
        //     ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(aa.d_document, 'yyyymm'))
        //     LEFT JOIN (
        //         $sql
        //     ) l ON l.id = aa.id
        //     WHERE
        //         aa.i_status = '6'
        //         AND aa.id_company = '$this->id_company' $bag
        //         $where $where_bagian_cover and l.persentase_document < 1
        //     ORDER BY
        //         5 DESC
        // SQL;

        // var_dump($sql_full);

        /* OPTIMALISASI QUERY 29-05-2026 */

        /*$sql_optimalisasi = <<<SQL
            WITH dept_cover AS (
                -- Pisahkan dan pakai sekali, bukan 3x subquery IN yang sama
                SELECT b.id
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b ON b.i_bagian   = a.i_bagian AND b.id_company = a.id_company
                WHERE a.i_departement = '$this->i_departement'
                AND a.i_level       = '$this->i_level'
                AND a.id_company    = $this->id_company
                AND a.username      = '$this->username'
            ),
            closing_data AS (
                SELECT b.id_closing, b.id_closing_transaction, a.i_periode
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON b.id_closing = a.id
                WHERE a.id_company    = $this->id_company
                AND b.f_open_closing = FALSE
            ),
            stb_masuk_agg AS (
                -- Agregasi SJ masuk sekali, bukan inline subquery
                SELECT
                    a.id_document_reff AS id_stb_keluar,
                    b.id_product,
                    SUM(b.n_quantity)  AS n_quantity_jasa_kirim
                FROM tm_stb_masuk_makloon_jasa a
                INNER JOIN tm_stb_masuk_makloon_jasa_item b ON b.id_document = a.id
                WHERE a.id_company = $this->id_company
                AND a.i_status IN ('1','2','3','6')
                GROUP BY a.id_document_reff, b.id_product
            ),
            po_filter AS (
                -- Filter tm_penerimaan_order sekali, dipakai dua kali di bawah
                SELECT id, id_document_reff, id_document_om
                FROM tm_penerimaan_order
                WHERE id_company = $this->id_company
                AND i_status   = '6'
            ),
            persentase AS (
                -- CTE ini menggantikan subquery l yang boros sort 11 MB
                -- Filter dept_cover LEBIH AWAL agar rows yang diproses lebih sedikit
                SELECT
                    aa.id,
                    SUM(
                        CASE
                            WHEN COALESCE(x.n_quantity_jasa_kirim, 0) > 0
                                THEN COALESCE(x.n_quantity_jasa_kirim, 0) / NULLIF(ab.n_quantity, 0)
                            ELSE 0
                        END
                    ) / COUNT(aa.id) AS persentase_document
                FROM tm_stb_keluar_makloon_jasa aa
                INNER JOIN tm_stb_keluar_makloon_jasa_item ab ON ab.id_document = aa.id
                INNER JOIN po_filter a ON a.id_document_om = aa.id_document_om
                INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id
                AND b.id_product  = ab.id_product
                LEFT JOIN stb_masuk_agg x ON x.id_stb_keluar = aa.id
                AND x.id_product    = ab.id_product
                -- Filter dept_cover di sini agar GroupAggregate lebih sedikit rows
                WHERE EXISTS (
                    SELECT 1 FROM dept_cover dc
                    WHERE dc.id IN (aa.id_bagian_penerima, aa.id_bagian_pembuat)
                )
                $bag
                GROUP BY aa.id
                -- FILTER HAVING lebih efisien daripada filter di WHERE luar
                HAVING SUM(
                    CASE
                        WHEN COALESCE(x.n_quantity_jasa_kirim, 0) > 0
                            THEN COALESCE(x.n_quantity_jasa_kirim, 0) / NULLIF(ab.n_quantity, 0)
                        ELSE 0
                    END
                ) / COUNT(aa.id) < 1
            )
            SELECT
                aa.id AS no,
                aa.id,
                b.id                                            AS id_spj,
                aa.id_document_om,
                aa.e_table_name,
                CONCAT(e.e_bagian_name,  ' (', e.i_bagian,  ')') AS e_bagian_pembuat,
                aa.i_document,
                aa.d_document,
                CONCAT(ee.e_bagian_name, ' (', ee.i_bagian, ')') AS e_bagian_penerima,
                b.i_referensi_om,
                TO_CHAR(b.d_referensi_om, 'dd-mm-yyyy')         AS d_referensi_om,
                b.i_referensi_sj,
                aa.e_remark,
                k.id_closing,
                l.persentase_document,
                aa.id_bagian_penerima,
                '$id_bagian' AS id_bagian
            FROM tm_stb_keluar_makloon_jasa aa
            -- HAPUS DISTINCT — GROUP BY di CTE + join ke persentase sudah deduplikasi
            INNER JOIN po_filter a
                ON a.id_document_om = aa.id_document_om
            INNER JOIN tm_spj b
                ON b.id = a.id_document_reff
            INNER JOIN tr_customer c  ON c.id = b.id_customer
            INNER JOIN tr_bagian e    ON e.id = aa.id_bagian_pembuat
            INNER JOIN tr_bagian ee   ON ee.id = aa.id_bagian_penerima
            INNER JOIN persentase l   ON l.id = aa.id
            -- GANTI LEFT JOIN ke INNER JOIN karena WHERE l.persentase_document < 1
            -- memaksa l harus ada — LEFT JOIN + filter di WHERE = implicit INNER JOIN
            LEFT JOIN tm_menu gg ON gg.i_menu = '$i_menu'
            LEFT JOIN closing_data k ON k.id_closing_transaction = gg.id_closing_transaction AND k.i_periode = EXTRACT(YEAR FROM aa.d_document)::text || LPAD(EXTRACT(MONTH FROM aa.d_document)::text, 2, '0')
            AND k.i_periode = TO_CHAR(aa.d_document, 'yyyymm')
            WHERE aa.i_status    = '6'
            AND aa.id_company  = $this->id_company
            AND aa.d_document BETWEEN '$dfrom' AND '$dto'
            AND EXISTS (
                SELECT 1 FROM dept_cover dc
                WHERE dc.id = aa.id_bagian_pembuat
            )
            ORDER BY aa.e_table_name DESC
        SQL;*/

        /* OPTIMALISASI QUERY 06-08-2026 */

        $sql_optimalisasi = <<<SQL
            WITH dept_cover AS (
                -- Pisahkan dan pakai sekali, bukan 3x subquery IN yang sama
                SELECT b.id
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b ON b.i_bagian   = a.i_bagian AND b.id_company = a.id_company
                WHERE a.i_departement = '$this->i_departement'
                AND a.i_level       = '$this->i_level'
                AND a.id_company    = $this->id_company
                AND a.username      = '$this->username'
            ),
            closing_data AS (
                SELECT b.id_closing, b.id_closing_transaction, a.i_periode
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON b.id_closing = a.id
                WHERE a.id_company    = '$this->id_company'
                AND b.f_open_closing = FALSE
            ),
            stb_masuk_agg AS (
                -- Agregasi SJ masuk sekali, bukan inline subquery
                SELECT
                    a.id_document_reff AS id_stb_keluar,
                    b.id_product,
                    SUM(b.n_quantity)  AS n_quantity_jasa_kirim
                FROM tm_stb_masuk_makloon_jasa a
                INNER JOIN tm_stb_masuk_makloon_jasa_item b ON b.id_document = a.id
                WHERE a.id_company = '$this->id_company'
                AND a.i_status IN ('1','2','3','6')
                GROUP BY a.id_document_reff, b.id_product
            ), stb_keluar_sisa AS (
                SELECT b.id_document AS id_stb_keluar, (sum(coalesce(c.n_quantity_jasa_kirim,0)) / sum(b.n_quantity)) AS persentase_document
                FROM tm_stb_keluar_makloon_jasa aa
                INNER JOIN tm_stb_keluar_makloon_jasa_item b ON (b.id_document = aa.id)
                LEFT JOIN stb_masuk_agg c ON (c.id_stb_keluar = b.id_document AND b.id_product = c.id_product)
                WHERE aa.id_company = '$this->id_company' AND aa.i_status = '6' AND (b.n_quantity - coalesce(c.n_quantity_jasa_kirim,0)) > 0
                AND aa.d_document BETWEEN '$dfrom' AND '$dto'  AND EXISTS (
                    SELECT 1 FROM dept_cover dc
                    WHERE dc.id IN (aa.id_bagian_penerima, aa.id_bagian_pembuat)
                )
                $bag
                GROUP BY 1
            )
            SELECT
                aa.id AS no,
                aa.id,
                aa.id_document_om,
                aa.e_table_name,
                CONCAT(e.e_bagian_name,  ' (', e.i_bagian,  ')') AS e_bagian_pembuat,
                aa.i_document,
                aa.d_document,
                CONCAT(ee.e_bagian_name, ' (', ee.i_bagian, ')') AS e_bagian_penerima,
                COALESCE(om1.i_document, om2.i_document) AS i_referensi_om,
                TO_CHAR(COALESCE(om1.d_document, om2.d_document), 'dd-mm-yyyy')         AS d_referensi_om,
                COALESCE(om1.i_document_sj, om2.i_document_sj) AS i_referensi_sj,
                aa.e_remark,
                k.id_closing,
                l.persentase_document,
                aa.id_bagian_penerima,
                '$id_bagian' AS id_bagian
            FROM tm_stb_keluar_makloon_jasa aa
            INNER JOIN tr_bagian e    ON e.id = aa.id_bagian_pembuat
            INNER JOIN tr_bagian ee   ON ee.id = aa.id_bagian_penerima
            INNER JOIN stb_keluar_sisa l   ON l.id_stb_keluar = aa.id
            LEFT JOIN tm_order_makloon_barang_jadi om1 ON om1.id = aa.id_document_om AND aa.e_table_name = 'tm_order_makloon_barang_jadi'
            LEFT JOIN tm_order_makloon_material om2 ON om2.id = aa.id_document_om AND aa.e_table_name = 'tm_order_makloon_material'
            -- memaksa l harus ada — LEFT JOIN + filter di WHERE = implicit INNER JOIN
            LEFT JOIN tm_menu gg ON gg.i_menu = '2093603'
            LEFT JOIN closing_data k ON k.id_closing_transaction = gg.id_closing_transaction AND k.i_periode = EXTRACT(YEAR FROM aa.d_document)::text || LPAD(EXTRACT(MONTH FROM aa.d_document)::text, 2, '0')
            AND k.i_periode = TO_CHAR(aa.d_document, 'yyyymm')
            WHERE aa.i_status    = '6'
            AND aa.id_company  = '$this->id_company'
            AND aa.d_document BETWEEN '$dfrom' AND '$dto'
            AND EXISTS (
                SELECT 1 FROM dept_cover dc
                WHERE dc.id = aa.id_bagian_pembuat
            )
            $bag
            ORDER BY aa.e_table_name DESC
        SQL;

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql_optimalisasi, FALSE);

        $datatables->edit('persentase_document', function ($data) {
            $persentase_document = number_format($data['persentase_document'], 2) * 100;
            if($persentase_document > 80 && $persentase_document <= 100) {
                $color = 'success';
            } else if ($persentase_document > 40 && $persentase_document <= 80) {
                $color = 'warning';
            } else {
                $color = 'red';
            }
            $html = '<span class="label label-' . $color . ' label-rounded text-right">' . $persentase_document . '%</span>';
            return $html;
        });

        $datatables->add('action', function ($data) use($i_menu, $folder, $dfrom, $dto) {
            $id      = trim($data['id']);
            $id_document_om = trim($data['id_document_om']);
            $id_closing     = $data['id_closing'];
            $id_bagian     = $data['id_bagian'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambah/$id/$id_document_om/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_document_om');
        $datatables->hide('e_table_name');
        $datatables->hide('id_closing');
        $datatables->hide('id_bagian_penerima');
        $datatables->hide('id_bagian');

        return $datatables->generate();
    }

    public function gudang()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
            AND a.i_type IN ('36','23','10','09','12')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function getdatastbkeluar($id, $id_om)
    {
        return $this->db->query(
            "SELECT
                DISTINCT
                aa.id,
                b.id as id_spj,
                aa.id_document_om,
                aa.id_bagian_pembuat,
                aa.id_bagian_penerima,
                aa.e_table_name,
                aa.id_type_makloon,
                b.id_customer,
                aa.i_document as i_document_referensi,
                to_char(aa.d_document, 'dd-mm-yyyy') AS d_document_referensi,
                concat(e.e_bagian_name, ' (', e.i_bagian, ')') as e_bagian_pembuat,
                concat(ee.e_bagian_name, ' (', ee.i_bagian, ')') as e_bagian_penerima,
                concat(d.e_type_makloon_name, ' (', d.i_type_makloon, ')') as e_type_makloon_name,
                concat(c.e_customer_name, ' (', c.i_customer, ')') as e_customer_name,
                b.i_referensi_om,
                b.i_referensi_sj,
                to_char(b.d_referensi_om, 'dd-mm-yyyy') AS d_referensi_om,
                aa.e_remark
            FROM
                tm_stb_keluar_makloon_jasa aa
            INNER JOIN tm_penerimaan_order a ON
                (a.id_document_om = aa.id_document_om)
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff AND b.i_status = '6')
            INNER JOIN tr_customer c ON
                (c.id = b.id_customer)
            inner join tr_type_makloon_base d on
                (d.id = aa.id_type_makloon)
            inner join tr_bagian e on
                (e.id = aa.id_bagian_pembuat)
            inner join tr_bagian ee on
                (ee.id = aa.id_bagian_penerima)
            WHERE
                aa.id = '$id' AND aa.id_document_om = '$id_om'
                AND aa.i_status = '6'
        ", FALSE);
    }

    public function getdatastbkeluaritem($id, $id_om)
    {
        $get_sql_sum_quantity_stb_masuk = $this->get_sql_sum_quantity_stb_masuk();
        return $this->db->query(
            "SELECT
                aa.id,
                b.id as id_spj,
                aa.id_document_om,
                aab.e_table_name,
                aa.id_type_makloon,
                aab.id_product,
                aab.i_product_jasa,
                aab.e_product_jasa_name,
                aab.id_satuan,
                concat(c.e_satuan_name, ' (', c.i_satuan_code, ')') as e_satuan_name,
                aab.n_quantity,
                aab.n_quantity - coalesce(x.n_quantity_kepake,0) as n_quantity_sisa,
                aa.i_document as i_document_stb,
                b.i_referensi_om as i_document_om,
                aa.e_remark,
                coalesce(pc.e_color_name, 'TIDAK ADA') AS e_color_name,
                coalesce(ps.e_size_name, 'TIDAK ADA') AS e_size_name
            FROM
                tm_stb_keluar_makloon_jasa aa
            inner join tm_stb_keluar_makloon_jasa_item aab on
                (aab.id_document = aa.id)
            INNER JOIN tm_penerimaan_order a ON
                (a.id_document_om = aa.id_document_om AND a.i_status = '6')
            inner join tm_penerimaan_order_item ab on
                (ab.id_document = a.id and ab.id_product = aab.id_product)
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff AND b.i_status = '6')
            inner join tr_satuan c on
                (c.id = ab.id_satuan)
            LEFT JOIN tr_product_base pb ON pb.id = aab.id_product AND aab.e_table_name = 'tr_product_base'
            LEFT JOIN tr_color pc ON pc.i_color = pb.i_color AND pb.id_company = pc.id_company
            LEFT JOIN tr_size ps ON ps.id = pb.id_size
            LEFT JOIN (
                $get_sql_sum_quantity_stb_masuk
            ) x on x.id_document_reff = aa.id and aab.id_product = x.id_product
            WHERE
                aa.id = '$id' AND aa.id_document_om = '$id_om' AND (aab.n_quantity - coalesce(x.n_quantity_kepake,0)) > 0
                AND aa.i_status = '6'
        ", FALSE);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_stb_masuk_makloon_jasa');
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian_pembuat', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_stb_masuk_makloon_jasa');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        /* $cek = $this->db->query("
            SELECT
                substring(i_document, 1, 3) AS kode
            FROM tm_stb_masuk_makloon_jasa
            WHERE i_status <> '5'
            AND id_bagian_pembuat = '$ibagian'
            AND id_company = '$this->id_company'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STB';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_stb_masuk_makloon_jasa
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND id_bagian_pembuat = '$ibagian'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 4) = substring('$thbl',1,4)
            AND id_company = '$this->id_company'
        ", false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 6) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        } */
        $kode = 'STB';

        $sql = <<<SQL
            WITH CTE AS (
                SELECT i_type FROM tr_bagian WHERE id = $ibagian
            )
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
            FROM $this->table_header a
            INNER JOIN tr_bagian b ON b.id = a.id_bagian_pembuat
            WHERE b.i_type IN (SELECT i_type FROM CTE)
                AND a.id_company = $this->id_company
                AND to_char(d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_document LIKE '%$kode%';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        $kode_gudang = $this->get_kode_gudang($ibagian);

        return $kode . '-' . $kode_gudang . '-' . $thbl . '-' . sprintf('%06d', $count);
    }

    public function get_kode_gudang($id_bagian_pembuat)
    {
        $text = '-';

        $sql = <<<SQL
            SELECT e_kode_lokasi
            FROM tr_type a
            INNER JOIN tr_bagian b ON b.i_type = a.i_type
            WHERE b.id = $id_bagian_pembuat
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $text = $query->row()->e_kode_lokasi;
        }

        return $text;
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_stb_masuk_makloon_jasa a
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' and e_database = 'tm_stb_masuk_makloon_jasa'", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    /* $this->db->query(
                        "UPDATE tm_opbb_item a SET n_sisa = n_sisa - b.n_quantity FROM (
                            SELECT id_op, i_material, n_quantity, id_pp
                            FROM tm_btb_item
                            WHERE id_btb = '$id'
                        ) b WHERE a.id_op = b.id_op AND a.n_sisa >= b.n_quantity AND a.id_pp = b.id_pp AND a.i_material = b.i_material AND a.id_company = '$this->id_company'"
                    ); */
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d H:i:s'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stb_masuk_makloon_jasa');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stb_masuk_makloon_jasa', $data);
    }

    public function bagian($cari, $ibagian)
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function insertheader($id, $idocument, $ddocument, $idtypemakloon, $etablename, $ibagian, $remark, $idreferensiom, $igudang, $idreferensistb)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id'                => $id,
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'id_bagian_pembuat' => $igudang,
            'id_bagian_pengirim'=> $ibagian,
            'id_type_makloon'   => $idtypemakloon,
            'id_document_om'    => $idreferensiom,
            'id_document_reff'    => $idreferensistb,
            'e_table_name'      => $etablename,
            'e_remark'          => $remark,
            'id_company'        => $idcompany,
            'd_entry'           => current_datetime(),
        );
        $this->db->insert('tm_stb_masuk_makloon_jasa', $data);
    }

    public function updateheader($id, $idocument, $ddocument, $idtypemakloon, $etablename, $ibagian, $remark, $idreferensiom, $igudang, $idreferensistb)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'id_bagian_pembuat' => $igudang,
            'id_bagian_pengirim'=> $ibagian,
            'id_type_makloon'   => $idtypemakloon,
            'id_document_om'    => $idreferensiom,
            'id_document_reff'    => $idreferensistb,
            'e_table_name'      => $etablename,
            'e_remark'          => $remark,
            'id_company'        => $idcompany,
            'd_update'          => current_datetime(),
            'i_status'          => '1',
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stb_masuk_makloon_jasa', $data);
    }

    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_stb_masuk_makloon_jasa_item');
    }

    public function insertdetail($id, $idproduct, $iproductjasa, $eproductjasa, $idsatuan, $nquantity, $note, $i_document_om, $i_document_stb, $etablename)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_document'            => $id,
            'id_product'             => $idproduct,
            'i_product_jasa'         => $iproductjasa,
            'e_product_jasa_name'    => $eproductjasa,
            'id_satuan'    => $idsatuan,
            'n_quantity'        => $nquantity,
            'n_quantity_sisa'   => $nquantity,
            'e_remark'          => $note,
            'i_document_om'          => $i_document_om,
            'i_document_stb'          => $i_document_stb,
            'e_table_name'          => $etablename,
        );
        $this->db->insert('tm_stb_masuk_makloon_jasa_item', $data);
    }

    public function getdata($id)
    {
        return $this->db->query("
            SELECT
                DISTINCT
                aaa.id,
                aaa.i_document,
                to_char(aaa.d_document, 'dd-mm-yyyy') as d_document,
                aa.i_document as i_document_referensi,
                to_char(aa.d_document, 'dd-mm-yyyy') as d_document_referensi,
                aaa.i_status,
                aa.id as id_stb,
                b.id as id_spj,
                aaa.id_document_om,
                aaa.id_bagian_pembuat,
                aaa.id_bagian_pengirim,
                aaa.e_table_name,
                aaa.id_type_makloon,
                b.id_customer,
                concat(e.e_bagian_name, ' (', e.i_bagian, ')') as e_bagian_pembuat,
                concat(ee.e_bagian_name, ' (', ee.i_bagian, ')') as e_bagian_pengirim,
                concat(d.e_type_makloon_name, ' (', d.i_type_makloon, ')') as e_type_makloon_name,
                concat(c.e_customer_name, ' (', c.i_customer, ')') as e_customer_name,
                b.i_referensi_om,
                b.i_referensi_sj,
                to_char(b.d_referensi_om, 'dd-mm-yyyy') AS d_referensi_om,
                aaa.e_remark
            FROM
                tm_stb_masuk_makloon_jasa aaa
            INNER JOIN tm_stb_keluar_makloon_jasa aa ON
                (aa.id = aaa.id_document_reff)
            INNER JOIN tm_penerimaan_order a ON
                (a.id_document_om = aa.id_document_om and a.id_document_om = aaa.id_document_om)
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff)
            INNER JOIN tr_customer c ON
                (c.id = b.id_customer)
            inner join tr_type_makloon_base d on
                (d.id = aaa.id_type_makloon)
            inner join tr_bagian e on
                (e.id = aaa.id_bagian_pembuat)
            inner join tr_bagian ee on
                (ee.id = aaa.id_bagian_pengirim)
            WHERE
                aaa.id = '$id'
                AND a.i_status = '6'
        ", FALSE);
    }

    public function getdataitem($id)
    {
        $get_sql_sum_quantity_stb_masuk = $this->get_sql_sum_quantity_stb_masuk($id);
        return $this->db->query(
            "SELECT
                aaa.id,
                b.id as id_spj,
                aaa.id_document_om,
                aaab.e_table_name,
                aaa.id_type_makloon,
                aaab.id_product,
                aaab.i_product_jasa,
                aaab.e_product_jasa_name,
                aaab.id_satuan,
                aaab.e_remark,
                concat(c.e_satuan_name, ' (', c.i_satuan_code, ')') as e_satuan_name,
                aab.n_quantity as n_quantity_stb,
                aab.n_quantity_sisa as n_quantity_stb_sisa,
                aaab.n_quantity,
                aab.n_quantity - coalesce(x.n_quantity_kepake, 0) as n_quantity_sisa,
                aa.i_document as i_document_stb,
                b.i_referensi_om as i_document_om,
                coalesce(pc.e_color_name, 'TIDAK ADA') AS e_color_name,
                coalesce(ps.e_size_name, 'TIDAK ADA') AS e_size_name
            FROM
                tm_stb_masuk_makloon_jasa aaa
            INNER JOIN tm_stb_masuk_makloon_jasa_item aaab on
                (aaab.id_document = aaa.id)
            inner join tm_stb_keluar_makloon_jasa aa on
                (aa.id = aaa.id_document_reff and aa.id_document_om = aaa.id_document_om)
            inner join tm_stb_keluar_makloon_jasa_item aab on
                (aab.id_document = aa.id and aab.id_product = aaab.id_product)
            inner join tm_penerimaan_order a on
                (a.id_document_om = aa.id_document_om and a.id_document_om = aaa.id_document_om)
            inner join tm_penerimaan_order_item ab on
                (a.id = ab.id_document and ab.id_product = aab.id_product and ab.id_product = aaab.id_product)
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff)
            inner join tr_satuan c on
                (c.id = aaab.id_satuan)
            LEFT JOIN tr_product_base pb ON pb.id = aaab.id_product AND aaab.e_table_name = 'tr_product_base'
            LEFT JOIN tr_color pc ON pc.i_color = pb.i_color AND pb.id_company = pc.id_company
            LEFT JOIN tr_size ps ON ps.id = pb.id_size
            LEFT JOIN (
                $get_sql_sum_quantity_stb_masuk
            ) x on x.id_document_reff = aa.id and aab.id_product = x.id_product
            WHERE
                aaa.id = '$id'
                AND a.i_status = '6'"
        );
    }

    public function cetak($id)
    {
        return $this->db->query(
            "SELECT a.id, a.i_btb, to_char(d_btb, 'dd-mm-yyyy') as d_btb, a.i_sj_supplier,  to_char(d_sj_supplier, 'dd-mm-yyyy') as d_sj_supplier  , e_supplier_name, b.i_op
            , c.e_bagian_name , d.e_lokasi_name, sum(e.n_toleransi) AS n_toleransi
            from tm_btb a
            inner join (
                select distinct a.id_btb, b.i_op as i_op from tm_btb_item a
                inner join tm_opbb b on (a.id_op = b.id and a.id_company = b.id_company)
                where id_btb = '$id'
            ) as b on (a.id = b.id_btb)
            inner join tr_bagian c on (c.i_bagian = a.i_bagian and a.id_company = c.id_company)
            inner join tr_lokasi d on (c.i_lokasi = d.i_lokasi and c.id_company = d.id_company)
            INNER JOIN tm_btb_item e ON (e.id_btb = a.id)
            where a.id = '$id'
            GROUP BY 1,2,4,4,5,6,7,8,9"
        );
    }

    public function cetak_item($id)
    {
        return $this->db->query(
            "
                select ROW_NUMBER() OVER(order by c.e_material_name) as no, a.i_material, c.e_material_name, b.e_satuan_name , a.n_quantity, a.n_toleransi from tm_btb_item a
                inner join tr_satuan b on (a.i_satuan_code = b.i_satuan_code and a.id_company = b.id_company)
                inner join tr_material c on (a.i_material = c.i_material and a.id_company = c.id_company)
                where a.id_btb = '$id'
            ",
            FALSE
        );
    }

    public function get_approve($idbtb)
    {
        return $this->db->query("SELECT DISTINCT
                e_approve ||', '|| to_char(d_approve, 'dd FMMonth YYYY') approve
            FROM
                tm_menu_approve
            WHERE
                i_menu = '$this->i_menu' AND i_document = '$idbtb' AND e_database = 'tm_stb_keluar_makloon_jasa'
            ORDER BY
                1 ASC
            ;
        ");
    }

    public function get_sisa($id)
    {
        return $this->db->query(
            "SELECT b.n_quantity, a.n_quantity as n_quantity_pemenuhan,
                b.n_quantity - COALESCE((
                    SELECT sum(n_quantity) FROM tm_btb aa, tm_btb_item bb
                    WHERE bb.id_btb = aa.id AND aa.i_status = '6'
                    AND bb.id_op = b.id_op AND b.i_material = bb.i_material
                    AND aa.id_company = '$this->id_company'
                ),0) AS n_quantity_sisa
            FROM tm_btb_item a
            INNER JOIN tm_opbb_item b ON (b.id_op = a.id_op AND a.i_material = b.i_material)
            WHERE a.id_btb = '$id';"
        );
    }

    public function get_sql_sum_quantity_stb_masuk($id_masuk = null)
    {
        $where_id_masuk = "";
        if($id_masuk != null) {
            $where_id_masuk = " AND a.id not in ($id_masuk)";
        }
        $sql = <<<SQL
            SELECT a.id_document_reff, b.id_product, sum(b.n_quantity) as n_quantity_kepake FROM tm_stb_masuk_makloon_jasa a
            INNER JOIN tm_stb_masuk_makloon_jasa_item b on b.id_document = a.id
            WHERE a.id_company = $this->id_company and a.i_status in ('1','2','3','6') $where_id_masuk
            group by 1,2
        SQL;

        return $sql;
    }
}

/* End of file Mmaster.php */
