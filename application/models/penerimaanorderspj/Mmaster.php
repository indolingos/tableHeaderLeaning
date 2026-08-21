<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPJ  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));

        $datatables = new Datatables(new CodeigniterAdapter);
        /* optimasi query */
        /* $sql = <<<SQL
            select
                no,
                id,
                i_document,
                d_document,
                d_receive,
                id_customer,
                e_bagian_penerima,
                e_customer_name,
                i_spj,
                d_spj,
                concat(i_referensi_om,'/',i_referensi_sj) AS i_referensi,
                e_remark,
                e_status_name,
                label_color,
                i_level,
                e_level_name,
                i_departement,
                e_departement_name,
                i_status,
                id_closing,
                is_expired,
                select_gudang,
                json_agg(
                    distinct
                    jsonb_build_object(
                        'id', x.id,
                        'id_bagian_pembuat', x.id_bagian_pembuat,
                        'e_bagian_pembuat', x.e_bagian_pembuat,
                        'id_bagian_penerima', x.id_bagian_penerima,
                        'e_bagian_penerima', x.e_bagian_penerima,
                        'i_document', x.i_document,
                        'd_document', x.d_document,
                        'i_referensi_om', x.i_referensi_om,
                        'd_referensi_om', x.d_referensi_om,
                        'i_referensi_sj', x.i_referensi_sj,
                        'd_referensi_sj', x.d_referensi_om,
                        'e_type_makloon_name', e_type_makloon_name,
                        'e_table_name', x.e_table_name,
                        'e_remark', coalesce(x.e_remark, ''),
                        'i_status', x.i_status,
                        'is_expired', x.is_expired,
                        'data_detail', data_detail
                    )
                ) as data_penerimaan_order
                from (
                    SELECT
                        ROW_NUMBER() OVER () AS NO,
                        a.id,
                        a.i_document,
                        a.d_document,
                        a.d_receive,
                        ab.id_customer,
                        b.e_customer_name,
                        ab.i_document as i_spj,
                        ab.d_document as d_spj,
                        a.e_remark,
                        e_status_name,
                        label_color,
                        l.i_level,
                        l.e_level_name,
                        td.i_departement,
                        td.e_departement_name,
                        a.i_status,
                        k.id_closing,
                        cc.id as id_bagian_pembuat,
                        concat(cc.e_bagian_name, ' (', cc.i_bagian, ')') as e_bagian_pembuat,
                        dd.id as id_bagian_penerima,
                        concat(dd.e_bagian_name, ' (', dd.i_bagian, ')') as e_bagian_penerima,
                        concat(e_type_makloon_name, ' (', i_type_makloon, ')') e_type_makloon_name,
                        ab.i_referensi_om,
                        ab.d_referensi_om,
                        ab.i_referensi_sj,
                        a.e_table_name,
                        CASE
                            WHEN coalesce(a.d_receive, ab.d_document) < NOW() - interval '3 days' THEN 't'
                            ELSE 'f'
                        END AS is_expired,
                        json_agg(
                            distinct
                            jsonb_build_object(
                                'id_document', aa.id_document,
                                'id_product', aa.id_product,
                                'i_product_jasa', aa.i_product_jasa,
                                'e_product_jasa_name', aa.e_product_jasa_name,
                                'e_color_name', COALESCE(cl.e_color_name,'-'),
                                'e_size_name', COALESCE(ss.e_size_name,'-'),
                                'e_table_name', aa.e_table_name,
                                'id_satuan', aa.id_satuan,
                                'e_satuan_name', concat(ee.e_satuan_name, ' (', ee.i_satuan_code, ')'),
                                'n_quantity', aab.n_quantity,
                                'n_quantity_sisa', aab.n_quantity_sisa,
                                'n_quantity_terima', aa.n_quantity,
                                'n_quantity_terima_sisa', aa.n_quantity_sisa,
                                'e_remark', coalesce(aa.e_remark, '')
                            )
                        ) data_detail,
                        json_agg(
                            distinct
                            jsonb_build_object(
                                'id', z.id,
                                'text', case when z.id is not null then concat(z.e_bagian_name, ' (', z.i_bagian, ')') else null end
                            )
                        )::text as select_gudang
                    FROM tm_penerimaan_order a
                    INNER JOIN tm_penerimaan_order_item aa on (aa.id_document = a.id)
                    INNER JOIN tm_spj ab on (ab.id = a.id_document_reff)
                    INNER JOIN tm_spj_item aab on (aab.id_document = ab.id and aab.id_product = aa.id_product )
                    LEFT JOIN tr_product_base br ON (br.id = aa.id_product AND aa.e_table_name = 'tr_product_base')
                    LEFT JOIN tr_color cl ON (cl.i_color = br.i_color AND br.id_company = cl.id_company)
                    LEFT JOIN tr_size ss ON (ss.id = br.id_size)
                    inner join tr_satuan ee on ee.id = aa.id_satuan
                    inner join tr_bagian cc on (cc.id = a.id_bagian_pembuat)
                    inner join tr_bagian dd on (dd.id = a.id_bagian_penerima)
                    INNER JOIN tr_customer b ON
                        (ab.id_customer = b.id)
                    INNER JOIN tr_status_document d ON
                        (d.i_status = a.i_status)
                    inner join tr_type_makloon_base bb on bb.id = a.id_type_makloon
                    left join (
                        SELECT
                            b.*
                        FROM
                            tr_departement_cover a
                        INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                        WHERE
                            i_departement = '$this->departement'
                            AND username = '$this->username'
                            AND a.id_company = $this->company
                        ORDER BY b.id_company, b.i_type, b.f_status
                    ) z on z.id_company = a.id_company and z.i_type = '09' and z.f_status = true --and d.f_pusat = 'f'
                    LEFT JOIN public.tr_menu_approve e on
                        (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
                    LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
                    LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
                    LEFT JOIN public.tm_menu g ON
                            (g.i_menu = '$i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    WHERE
                        a.i_status <> '5'
                        AND a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.id_bagian_penerima IN (SELECT
                            b.id
                        FROM
                            tr_departement_cover a
                        INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                        WHERE
                            i_departement = '$this->departement'
                            AND username = '$this->username'
                            AND a.id_company = $this->company)
                    group by 2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27
                    ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC
                ) x
                group by 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22
                ORDER BY CASE WHEN x.i_status = '2' THEN 0 ELSE 1 END, x.id DESC
        SQL; */


        /** OPTIMALISASI QUERY 29 MEI 2026 */
        $sql = <<<SQL
            WITH cte_user_bagian AS (
                -- Dihitung sekali, dipakai 3x (WHERE, subquery z, join b_2)
                SELECT b.id, b.i_bagian, b.i_type, b.f_status, b.id_company, b.e_bagian_name
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
                WHERE a.i_departement = '$this->departement'
                AND a.username = '$this->username'
                AND a.id_company = $this->company
            ),
            cte_gudang AS (
                -- Subquery z: sebelumnya di-Materialize 3253x, sekarang 1x
                SELECT b.id, b.e_bagian_name, b.i_bagian, b.id_company
                FROM cte_user_bagian b
                WHERE b.f_status = true AND b.i_type = '09'
                ORDER BY b.id_company, b.i_type, b.f_status
            ),
            cte_closing AS (
                -- Subquery k: sebelumnya join per baris dokumen, sekarang 1x
                SELECT b.id_closing, b.id_closing_transaction, a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON b.id_closing = a.id
                WHERE a.id_company = $this->id_company AND b.f_open_closing = false
            ),
            cte_approve AS (
                -- Join tr_menu_approve + tr_level + tr_departement sekali saja
                -- Menghilangkan Join Filter waste 1.1M + 3.7M rows
                SELECT e.n_urut, l.i_level, l.e_level_name, td.i_departement, td.e_departement_name
                FROM tr_menu_approve e
                INNER JOIN tr_level l ON l.i_level = e.i_level
                LEFT JOIN tr_departement td ON td.i_departement = COALESCE(e.i_departement_jasa, e.i_departement)
                WHERE e.i_menu = '$i_menu'
            ),
            cte_menu AS (
                SELECT id_closing_transaction, i_menu
                FROM tm_menu
                WHERE i_menu = '$i_menu'
                LIMIT 1
            ),
            inner_agg AS (
                SELECT
                    a.id,
                    a.i_document,
                    a.d_document,
                    a.d_receive,
                    ab.id_customer,
                    b.e_customer_name,
                    ab.i_document                                          AS i_spj,
                    ab.d_document                                          AS d_spj,
                    a.e_remark,
                    d.e_status_name,
                    d.label_color,
                    ap.i_level,
                    ap.e_level_name,
                    ap.i_departement,
                    ap.e_departement_name,
                    a.i_status,
                    cl_item.id_closing,
                    cc.id                                                  AS id_bagian_pembuat,
                    concat(cc.e_bagian_name, ' (', cc.i_bagian, ')')      AS e_bagian_pembuat,
                    dd.id                                                  AS id_bagian_penerima,
                    concat(dd.e_bagian_name, ' (', dd.i_bagian, ')')      AS e_bagian_penerima,
                    concat(bb.e_type_makloon_name,' (',bb.i_type_makloon,')')  AS e_type_makloon_name,
                    ab.i_referensi_om,
                    ab.d_referensi_om,
                    ab.i_referensi_sj,
                    a.e_table_name,
                    CASE
                        WHEN coalesce(a.d_receive, ab.d_document) < NOW() - interval '3 days' THEN 't'
                        ELSE 'f'
                    END AS is_expired,
                    json_agg(DISTINCT jsonb_build_object(
                        'id_document',         aa.id_document,
                        'id_product',          aa.id_product,
                        'i_product_jasa',      aa.i_product_jasa,
                        'e_product_jasa_name', aa.e_product_jasa_name,
                        'e_color_name',        COALESCE(cl.e_color_name, '-'),
                        'e_size_name',         COALESCE(ss.e_size_name, '-'),
                        'e_table_name',        aa.e_table_name,
                        'id_satuan',           aa.id_satuan,
                        'e_satuan_name',       concat(ee.e_satuan_name,' (',ee.i_satuan_code,')'),
                        'n_quantity',          aab.n_quantity,
                        'n_quantity_sisa',     aab.n_quantity_sisa,
                        'n_quantity_terima',   aa.n_quantity,
                        'n_quantity_terima_sisa', aa.n_quantity_sisa,
                        'e_remark',            COALESCE(aa.e_remark, '')
                    ))                                                     AS data_detail,
                    (
                        SELECT json_agg(DISTINCT jsonb_build_object(
                            'id',   g2.id,
                            'text', concat(g2.e_bagian_name,' (',g2.i_bagian,')')
                        ))::text
                        FROM cte_gudang g2
                        WHERE g2.id_company = a.id_company
                    )                                                      AS select_gudang
                FROM tm_penerimaan_order a
                INNER JOIN tm_penerimaan_order_item  aa  ON aa.id_document = a.id
                INNER JOIN tm_spj                    ab  ON ab.id = a.id_document_reff
                INNER JOIN tm_spj_item               aab ON aab.id_document = ab.id AND aab.id_product = aa.id_product
                LEFT  JOIN tr_product_base           br  ON br.id = aa.id_product AND aa.e_table_name = 'tr_product_base'
                LEFT  JOIN tr_color                  cl  ON cl.i_color = br.i_color AND br.id_company = cl.id_company
                LEFT  JOIN tr_size                   ss  ON ss.id = br.id_size
                INNER JOIN tr_satuan                 ee  ON ee.id = aa.id_satuan
                INNER JOIN tr_bagian                 cc  ON cc.id = a.id_bagian_pembuat
                INNER JOIN tr_bagian                 dd  ON dd.id = a.id_bagian_penerima
                INNER JOIN tr_customer               b   ON b.id = ab.id_customer
                INNER JOIN tr_status_document        d   ON d.i_status = a.i_status
                INNER JOIN tr_type_makloon_base      bb  ON bb.id = a.id_type_makloon
                LEFT  JOIN cte_approve               ap  ON ap.n_urut = a.i_approve_urutan
                LEFT  JOIN cte_menu                  g   ON true
                LEFT  JOIN cte_closing               cl_item
                            ON g.id_closing_transaction = cl_item.id_closing_transaction
                            AND cl_item.i_periode = to_char(a.d_document, 'yyyymm')
                WHERE a.i_status     <> '5'
                AND a.id_company    = $this->id_company
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.id_bagian_penerima IN (SELECT id FROM cte_user_bagian)
                GROUP BY
                    a.id, a.i_document, a.d_document, a.d_receive,
                    ab.id_customer, b.e_customer_name, ab.i_document, ab.d_document,
                    a.e_remark, d.e_status_name, d.label_color,
                    ap.i_level, ap.e_level_name, ap.i_departement, ap.e_departement_name,
                    a.i_status, cl_item.id_closing,
                    cc.id, cc.e_bagian_name, cc.i_bagian,
                    dd.id, dd.e_bagian_name, dd.i_bagian,
                    bb.e_type_makloon_name, bb.i_type_makloon,
                    ab.i_referensi_om, ab.d_referensi_om, ab.i_referensi_sj,
                    a.e_table_name, is_expired
            )
            SELECT
                ROW_NUMBER() OVER (ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC) AS no,
                id,
                i_document,
                d_document,
                d_receive,
                id_customer,
                e_bagian_penerima,
                e_customer_name,
                i_spj,
                d_spj,
                concat(i_referensi_om,'/',i_referensi_sj) AS i_referensi,
                e_remark,
                e_status_name,
                label_color,
                i_level,
                e_level_name,
                i_departement,
                e_departement_name,
                i_status,
                id_closing,
                is_expired,
                select_gudang,
                json_agg(DISTINCT jsonb_build_object(
                    'id',                x.id,
                    'id_bagian_pembuat',  x.id_bagian_pembuat,
                    'e_bagian_pembuat',   x.e_bagian_pembuat,
                    'id_bagian_penerima', x.id_bagian_penerima,
                    'e_bagian_penerima',  x.e_bagian_penerima,
                    'i_document',         x.i_document,
                    'd_document',         x.d_document,
                    'i_referensi_om',     x.i_referensi_om,
                    'd_referensi_om',     x.d_referensi_om,
                    'i_referensi_sj',     x.i_referensi_sj,
                    'd_referensi_sj',     x.d_referensi_om,
                    'e_type_makloon_name',x.e_type_makloon_name,
                    'e_table_name',       x.e_table_name,
                    'e_remark',           COALESCE(x.e_remark, ''),
                    'i_status',           x.i_status,
                    'is_expired',         x.is_expired,
                    'data_detail',        data_detail
                )) AS data_penerimaan_order
            FROM inner_agg x
            GROUP BY
                id, i_document, d_document, d_receive, id_customer,
                e_bagian_penerima, e_customer_name, i_spj, d_spj,
                i_referensi_om, i_referensi_sj,
                e_remark, e_status_name, label_color,
                i_level, e_level_name, i_departement, e_departement_name,
                i_status, id_closing, is_expired, select_gudang
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;

        // var_dump($sql); die;
        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) use ($folder, $i_menu, $dfrom, $dto) {
            $id = trim($data['id']);
            $idcustomer = trim($data['id_customer']);
            $ddocument = $data['d_document'];
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing = $data['id_closing'];
            $is_expired = $data['is_expired'];
            $data_penerimaan_order = $data['data_penerimaan_order'];
            $select_gudang = $data['select_gudang'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='showModal(\"$folder\",$id, $data_penerimaan_order, \"view\", $select_gudang); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='showModal(\"$folder\",$id, $data_penerimaan_order, \"edit\", $select_gudang); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->level /* && $i_departement == $this->departement */) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='showModal(\"$folder\",$id, $data_penerimaan_order, \"approve\", $select_gudang); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }


                if (check_role($i_menu, 4) && ($i_status == '1') && $is_expired == 'f') {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }

                // if ($i_status == '6') {
                //     $data .= "<a href=\"#\" title='Print OM' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-danger fa-lg mr-2'></i></a>";
                // }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_customer');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('id_closing');
        $datatables->hide('is_expired');
        $datatables->hide('select_gudang');
        return $datatables->generate();
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        /* $kode = 'SJTB';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_spj
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_spj
                WHERE to_char (d_document, 'yyyy') = '$tahun' AND d_document >= '2025-08-01'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_spj
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        } */
        $kode = 'SJTB';

        $sql = <<<SQL
            WITH CTE AS (
                SELECT i_type FROM tr_bagian WHERE id = $ibagian
            )
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
            FROM tm_penerimaan_order a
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

        return $kode . /* '-' . $kode_gudang . */ '-' . $thbl . '-' . sprintf('%06d', $count);
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($id)
    {
        $this->db->select('i_document');
        $this->db->from('tm_penerimaan_order');
        $this->db->where('id_document_reff', $id);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', ['5', '9']);
        return $this->db->get();
    }

    /*----------  RUNNING ID SPJD  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_penerimaan_order');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $id_bagian, $id_bagian_penerima, $iddocumentreff, $id_type_makloon, $id_referensi_makloon, $e_table_name, $i_document, $d_document, $e_remark, $d_receive)
    {
        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'id_bagian_pembuat' => $id_bagian,
            'id_bagian_penerima' => $id_bagian_penerima,
            'id_document_reff' => $iddocumentreff,
            'id_type_makloon' => $id_type_makloon,
            'id_document_om' => $id_referensi_makloon,
            'e_table_name' => $e_table_name,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'e_remark' => $e_remark,
            'd_receive' => $d_receive
        );

        $this->db->insert('produksi.tm_penerimaan_order', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $id_product, $i_product_jasa, $e_product_jasa_name, $id_satuan, $n_quantity, $n_quantity_sisa, $e_remark, $e_table_name)
    {
        $data = array(
            'id_document' => $id,
            'id_product' => $id_product,
            'i_product_jasa' => $i_product_jasa,
            'e_product_jasa_name' => $e_product_jasa_name,
            'id_satuan' => $id_satuan,
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity_sisa,
            'e_remark' => $e_remark,
            'e_table_name' => $e_table_name
        );
        $this->db->insert('produksi.tm_penerimaan_order_item', $data);
    }

    public function update_bagian_penerima($id, $id_bagian_penerima)
    {
        $data = array(
            'id_bagian_penerima' => $id_bagian_penerima,
        );
        $this->db->where('id', $id);
        $this->db->update('produksi.tm_penerimaan_order', $data);
    }

    /*----------  RUBAH STATUS  ----------*/

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        $now = date('Y-m-d H:i:s');
        $awal = $this->db->query("
                SELECT b.i_menu , a.i_approve_urutan, ab.i_referensi_om, a.id_bagian_pembuat, a.id_bagian_penerima, ab.id as id_spj, coalesce(max(b.n_urut),1) as n_urut, coalesce(min(b.n_urut),1) as n_urut_min from tm_penerimaan_order a
                inner join tm_spj ab on ab.id = a.id_document_reff
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2,3,4,5,6", FALSE)->row();
        if ($istatus == '3' || $istatus == '6') {
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status' => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => $now,
                    );
                    $stb_keluar = $this->insert_stb_keluar_makloon_jasa($id, $awal->id_bagian_pembuat);
                    $this->insert_stb_masuk_makloon_jasa($stb_keluar, $awal->i_referensi_om, $awal->id_bagian_penerima);
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
                    INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database, i_departement) VALUES
                    ('$this->i_menu','$this->level','$id','$this->username','$now','tm_penerimaan_order', $this->departement);", FALSE);
            }
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }

        // change request, status kembali ke draft
        if ($istatus == '1') {
            /** delete approval existing */
            $sql = "DELETE FROM tm_menu_approve WHERE i_document = $id AND e_database = 'tm_penerimaan_order'";
            $this->db->query($sql);
        }

        /*
        status Batal dokumen maka: OM Batal, SJ Keluar Batal
        status Reject dokumen maka: OM Revisi Dokumen, SJ Keluar Revisi Dokumen
        n_revisi di SJ keluar +1 & n_revisi di OM +1
        */
        if ($istatus == '4' || $istatus == '9') {
            /** cek maksimal 3 hari dari tanggal dokumen */
            $this->is_valid_3_days($id);

            $status_update = $istatus; // batal
            if ($istatus == '4') {
                $status_update = '17'; // revisi dokumen
            }

            /** update SPJ, OM, SJ */
            $this->update_referensi_all($id, $status_update);
        }

        $this->db->where('id', $id);
        $this->db->update('tm_penerimaan_order', $data);
    }

    private function runningidstbkeluar()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_stb_keluar_makloon_jasa');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumberstbkeluar($thbl, $tahun, $ibagian)
    {
        /* $kode = 'STB';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yyyy') = '$tahun' --AND d_document >= '2025-08-01'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        } */
        $kode = 'STB';

        $sql = <<<SQL
            WITH CTE AS (
                SELECT i_type FROM tr_bagian WHERE id = $ibagian
            )
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
            FROM tm_stb_keluar_makloon_jasa a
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

    private function insert_stb_keluar_makloon_jasa($id, $ibagian)
    {
        $idstbkeluar = $this->runningidstbkeluar();

        $default_date = date('Y-m-d');
        /** tgl dokumen referensi */
        $d_document_ref = $this->get_referensi_header($id, 'd_document');
        if ($d_document_ref != null) {
            $default_date = $d_document_ref;
        }

        $idocumentstbkeluar = $this->runningnumberstbkeluar(date('ym', strtotime($default_date)), date('Y', strtotime($default_date)), $ibagian);
        $sql = <<<SQL
            WITH insert_header as (
                INSERT INTO produksi.tm_stb_keluar_makloon_jasa (id, id_company, id_bagian_pembuat, id_bagian_penerima, id_type_makloon, id_document_om, e_table_name, i_document, d_document, i_status, e_approve, d_approve, e_remark, i_approve_urutan,
                    id_document_generated, e_table_name_generated)
                select $idstbkeluar, id_company, id_bagian_pembuat, id_bagian_penerima, id_type_makloon, id_document_om, e_table_name, '$idocumentstbkeluar' as i_document, '$default_date' as d_document, '6' i_status, '$this->username' as e_approve, now() as d_approve, 'Generate By System' as e_remark, 2 as i_approve_urutan,
                    $id, 'tm_penerimaan_order'
                from tm_penerimaan_order
                where id = $id
            )
            insert into produksi.tm_stb_keluar_makloon_jasa_item(id_document, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, e_table_name)
            select $idstbkeluar, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, e_table_name from tm_penerimaan_order_item
            where id_document = $id
        SQL;
        $this->db->query($sql);
        return [
            'idstbkeluar' => $idstbkeluar,
            'idocumentstbkeluar' => $idocumentstbkeluar,
            'd_document_ref' => $default_date
        ];
    }

    private function runningidstbmasuk()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_stb_masuk_makloon_jasa');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumberstbmasuk($thbl, $tahun, $ibagian)
    {
        /* $kode = 'STB';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yyyy') = '$tahun' --AND d_document >= '2025-08-01'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        } */
        $kode = 'STB';

        $sql = <<<SQL
            WITH CTE AS (
                SELECT i_type FROM tr_bagian WHERE id = $ibagian
            )
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
            FROM tm_stb_masuk_makloon_jasa a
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

    private function insert_stb_masuk_makloon_jasa($stb_keluar, $i_referensi_om, $ibagian)
    {
        $idstbmasuk = $this->runningidstbmasuk();
        $idstbkeluar = $stb_keluar['idstbkeluar'];
        $idocumentstbkeluar = $stb_keluar['idocumentstbkeluar'];
        $d_document_ref = $stb_keluar['d_document_ref'];
        $idocumentstbmasuk = $this->runningnumberstbmasuk(date('ym'), date('Y'), $ibagian);
        $sql = <<<SQL
            WITH insert_header as (
                INSERT INTO produksi.tm_stb_masuk_makloon_jasa (id, id_company, id_bagian_pembuat, id_bagian_pengirim, id_document_reff, id_type_makloon, id_document_om, e_table_name, i_document, d_document, i_status, e_approve, d_approve, e_remark, i_approve_urutan,
                    id_document_generated, e_table_name_generated)
                select $idstbmasuk, id_company, id_bagian_penerima, id_bagian_pembuat, $idstbkeluar as id_document_reff, id_type_makloon, id_document_om, e_table_name, '$idocumentstbmasuk' as i_document, '$d_document_ref' as d_document, '6' i_status, '$this->username' as e_approve, now() as d_approve, e_remark, 2 as i_approve_urutan,
                    $idstbkeluar, 'tm_stb_keluar_makloon_jasa'
                from tm_stb_keluar_makloon_jasa
                where id = $idstbkeluar
            )
            insert into produksi.tm_stb_masuk_makloon_jasa_item(id_document, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, i_document_om, i_document_stb, e_table_name)
            select $idstbmasuk, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, '$i_referensi_om' as i_document_om, '$idocumentstbkeluar' as i_document_stb, e_table_name from tm_stb_keluar_makloon_jasa_item
            where id_document = $idstbkeluar
        SQL;
        $this->db->query($sql);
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

    private function update_referensi_all($id, $istatus)
    {
        $table_spj_om = $this->db->query("
            SELECT 'tm_spj' as e_table_spj, id_document_reff as id_spj, id_document_om as id_om, e_table_name as e_table_om FROM tm_penerimaan_order WHERE id = $id
        ")->row();
        $table_sj = $this->db->query("
            select table_name as e_table_sj, id_document_ref as id_sj from $table_spj_om->e_table_om where id = $table_spj_om->id_om
        ")->row();
        $sql_update = <<<SQL
            with update_dok_spj as (
                UPDATE produksi.$table_spj_om->e_table_spj SET i_status = '$istatus', i_approve_urutan = '1', e_remark =  'Koreksi dari produksi' WHERE id IN ($table_spj_om->id_spj)
            ), update_dok_om as (
                UPDATE produksi.$table_spj_om->e_table_om SET i_status = CASE WHEN '$istatus' = '9' THEN '9' ELSE '1' END, i_approve_urutan = '1', e_remark = CASE WHEN '$istatus' = '9' THEN 'Dibatalkan dari unit' ELSE 'Revisi Dokumen dari Unit' END, n_revisi = n_revisi + 1 WHERE id IN ($table_spj_om->id_om)
            )
            UPDATE produksi.$table_sj->e_table_sj SET i_status = '$istatus', i_approve_urutan = '1', e_remark = concat(e_remark, CASE WHEN '$istatus' = '9' THEN 'Dibatalkan dari unit' ELSE 'Revisi Dokumen dari Unit' END), n_revisi = n_revisi + 1 WHERE id IN ($table_sj->id_sj)
        SQL;
        $this->db->query($sql_update);
    }

    public function get_bagian_gudangjasa()
    {
        return $this->db->query("SELECT id, i_bagian FROM tr_bagian WHERE id_company = $this->id_company and i_type = '36' and f_status = 't' and f_pusat = 't' limit 1", FALSE);
    }

    public function get_header_spj($id)
    {
        return $this->db->query("SELECT * FROM tm_spj WHERE id = $id", FALSE);
    }

    public function get_detail_spj($id)
    {
        return $this->db->query("SELECT * FROM tm_spj_item WHERE id_document = $id", FALSE);
    }


    public function datatransfer($folder, $i_menu, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto = date('Y-m-d', strtotime($dto));
            $and = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and = "";
        }

        $sql = <<<SQL
            WITH xx AS (
                select
                    x.no,
                    id,
                    i_document,
                    d_document,
                    i_referensi_om,
                    d_referensi_om,
                    i_referensi_sj,
                    d_referensi_sj,
                    e_customer_name,
                    e_bagian_name,
                    e_type_makloon_name,
                    i_status,
                    i_approve_urutan,
                    select_gudang,
                    json_agg(
                        distinct
                        jsonb_build_object(
                            'id', x.id,
                            'i_bagian', x.e_bagian_name,
                            'i_document', x.i_document,
                            'd_document', x.d_document,
                            'i_referensi_om', x.i_referensi_om,
                            'd_referensi_om', x.d_referensi_om,
                            'i_referensi_sj', coalesce(x.i_referensi_sj, ''),
                            'd_referensi_sj', x.d_referensi_sj,
                            'e_type_makloon_name', e_type_makloon_name,
                            'e_table_name', x.e_table_name,
                            'e_remark', coalesce(x.e_remark, ''),
                            'data_detail', data_detail
                        )
                    ) as data_spj
                from (
                    select
                        row_number()
                            over(order by b.e_customer_name, a.i_document) as no,
                        a.id,
                        a.i_document,
                        to_char(a.d_document, 'dd-mm-yyyy') d_document,
                        a.i_referensi_om,
                        to_char(a.d_referensi_om, 'dd-mm-yyyy') d_referensi_om,
                        a.i_referensi_sj,
                        to_char(a.d_referensi_om, 'dd-mm-yyyy') d_referensi_sj,
                        b.e_customer_name,
                        concat(dd.e_bagian_name, ' (', dd.i_bagian, ')') as e_bagian_name,
                        concat(e_type_makloon_name, ' (', i_type_makloon, ')') e_type_makloon_name,
                        a.e_table_name,
                        a.e_remark,
                        i_status,
                        i_approve_urutan,
                        json_agg(
                            distinct
                            jsonb_build_object(
                                'id', d.id,
                                'text', case when d.id is not null then concat(d.e_bagian_name, ' (', d.i_bagian, ')') else null end
                            )
                        )::text as select_gudang,
                        json_agg(
                            distinct
                            jsonb_build_object(
                                'id_document', aa.id_document,
                                'id_product', aa.id_product,
                                'i_product_jasa', aa.i_product_jasa,
                                'e_product_jasa_name', aa.e_product_jasa_name,
                                'e_color_name', COALESCE(cl.e_color_name,'-'),
                                'e_size_name', COALESCE(ss.e_size_name,'-'),
                                'e_table_name', aa.e_table_name,
                                'id_satuan', aa.id_satuan,
                                'e_satuan_name', concat(e.e_satuan_name, ' (', e.i_satuan_code, ')'),
                                'n_quantity', aa.n_quantity,
                                'n_quantity_sisa', aa.n_quantity_sisa,
                                'e_remark', coalesce(aa.e_remark, '')
                            )
                        ) data_detail
                    from tm_spj a
                    inner join tm_spj_item aa on aa.id_document = a.id
                    LEFT JOIN tr_product_base br ON (br.id = aa.id_product AND aa.e_table_name = 'tr_product_base')
                    LEFT JOIN tr_color cl ON (cl.i_color = br.i_color AND br.id_company = cl.id_company)
                    LEFT JOIN tr_size ss ON (ss.id = br.id_size)
                    inner join tr_customer b on b.id = a.id_customer
                    inner join tr_type_makloon_base c on c.id = a.id_type_makloon
                    inner join tr_bagian dd on dd.id = a.id_bagian
                    inner join tr_satuan e on e.id = aa.id_satuan
                    left join (
                        SELECT
                            b.*
                        FROM
                            tr_departement_cover a
                        INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                        WHERE
                            i_departement = '$this->departement'
                            AND username = '$this->username'
                            AND a.id_company = $this->company
                        ORDER BY b.id_company, b.i_type, b.f_status
                    ) d on d.id_company = a.id_company and d.i_type = '09' and d.f_status = true --and d.f_pusat = 'f'
                    where a.id_company = $this->id_company and a.i_status IN ('1','2','3','6') $and AND a.id NOT IN (
                        SELECT id_document_reff FROM tm_penerimaan_order WHERE id_company = $this->id_company and i_status IN ('1','2','3','6')
                    )
                    group by 2,3,4,5,6,7,8,9,10,11,12,13,14
                    order by b.e_customer_name, a.i_document
                ) x
                group by 1,2,3,4,5,6,7,8,9,10,11,12,13,14
            )
            SELECT
                NO,
                (
                    SELECT
                        count(no) AS jml
                    FROM
                        xx
                ) AS jml,
                xx.id,
                i_document,
                d_document,
                i_referensi_om,
                d_referensi_om,
                i_referensi_sj,
                d_referensi_sj,
                e_customer_name,
                '' as d_receive,
                select_gudang,
                data_spj,
                f.e_status_name,
                f.label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                xx.i_status,
                id_closing
            FROM
                xx
            inner join tr_status_document f on f.i_status = xx.i_status
            LEFT JOIN public.tr_menu_approve e on (xx.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
            LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
            LEFT JOIN public.tm_menu g ON
                    (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(TO_DATE(xx.d_document, 'DD-MM-YYYY')::DATE, 'yyyymm'))
            ORDER BY e_customer_name, i_document
        SQL;

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql, FALSE);

        /* $datatables->add('d_terima', function ($data) use($folder, $i_menu, $dfrom, $dto) {
            $no = $data['no'];
            $data = '';
            if (check_role($i_menu, 1)) {
                $data .= '
                <input class="form-control input-sm date" readonly="" type="text" name="d_document[]" id="d_document'.$no.'" value="'.date('d-m-Y').'">';
            }
            return $data;
        }); */

        /* $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        }); */

        $datatables->edit('d_receive', function ($data) {
            $d_om = $data['d_referensi_om'];
            $id   = $data["id"];
            $no = $data['no'];
            /* onchange="get_date(' . $id . ', ' . $no . ',$(this).val());" */
            return '<input type="date" id="d_receive' . $no . '" max="' . date('Y-m-d') . '" min="' . date('Y-m-d', strtotime($d_om)) . '" placeholder="Filter date" value="' . date('Y-m-d') . '" name="items[' . $no . '][d_receive]">';
        });

        $datatables->add('id_bagian_penerima', function ($data) use ($folder, $i_menu, $dfrom, $dto) {
            $select_gudang = json_decode($data['select_gudang']);
            $no = $data['no'];
            $i_status = $data['i_status'];
            $data = '';
            $disabled = '';
            if ($i_status != '6') {
                $disabled = 'disabled';
            }
            if (check_role($i_menu, 1)) {
                $data_option = null;
                foreach ($select_gudang as $key => $value) {
                    $id = $value->id;
                    $text = $value->text;
                    $data_option .= <<<HTML
                        <option value="$id">$text</option>
                    HTML;
                }
                $data .= '
                <select name="items[' . $no . '][id_bagian_penerima]" id="id_bagian_penerima' . $no . '" class="form-control select2" data-placeholder="Pilih Gudang" ' . $disabled . '>
                ' .
                    $data_option
                    . '
                </select>
                ';
            }
            return $data;
        });

        $datatables->add('pilih', function ($data) use ($folder, $i_menu, $dfrom, $dto) {
            $jml = $data['jml'];
            $no = $data['no'];
            $i_document = $data['i_document'];
            $id = $data['id'];
            $id_closing = $data['id_closing'];
            $i_status = $data['i_status'];
            $label_color = $data['label_color'];
            $e_status_name = $data['e_status_name'];
            $e_level_name = $data['e_level_name'];
            $e_departement_name = $data['e_departement_name'];
            $data = '';
            if ($i_status == '2') {
                $e_status_name = $e_status_name . ' ' . $e_level_name . ' ' . $e_departement_name;
            }
            if (check_role($i_menu, 1) && $id_closing == null) {
                if ($i_status == '6') {
                    $data .= "
                    <label class=\"custom-control custom-checkbox\">
                    <input type=\"checkbox\" id=\"chk" . $no . "\" name=\"items[" . $no . "][chk]\" class=\"custom-control-input\">
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                    <input name=\"items[" . $no . "][jml]\" value=\"" . $jml . "\" type=\"hidden\">
                    <input name=\"items[" . $no . "][idocument]\" value=\"" . $i_document . "\" type=\"hidden\">
                    <input name=\"items[" . $no . "][dfrom]\" value=\"" . $dfrom . "\" type=\"hidden\">
                    <input name=\"items[" . $no . "][dto]\" value=\"" . $dto . "\" type=\"hidden\">
                    <input name=\"items[" . $no . "][id]\" value=\"" . $id . "\" type=\"hidden\">";
                } else {
                    $data .= '<span class="label label-' . $label_color . ' label-rouded">' . $e_status_name . '</span>';
                }
            }
            return $data;
        });

        $datatables->add('action', function ($data) use ($folder, $i_menu, $dfrom, $dto) {
            $id = trim($data['id']);
            $data_spj = trim($data['data_spj']);
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='showModal(\"$folder\",$id, $data_spj); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            return $data;
        });
        $datatables->hide('jml');
        $datatables->hide('id');
        $datatables->hide('select_gudang');
        $datatables->hide('id_closing');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_status_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        return $datatables->generate();
    }

    public function is_valid_3_days($id)
    {
        $sql = <<<SQL
            SELECT
                CASE
                    WHEN coalesce(aa.d_receive, a.d_document) < NOW() - interval '3 days' THEN 't'
                    ELSE 'f'
                END AS is_expired
            FROM tm_penerimaan_order aa
            INNER JOIN tm_spj a ON a.id = aa.id_document_reff
            LEFT JOIN tm_order_makloon_material c ON c.id = a.id_referensi_makloon AND c.i_status = '6'
            LEFT JOIN tm_order_makloon_barang_jadi d ON d.id = a.id_referensi_makloon AND d.i_status = '6'
            WHERE aa.id = $id AND (c.i_document IS NOT NULL OR d.i_document IS NOT NULL)
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1 && @$query->row()->is_expired == 't') {
            // break the process
            $data = [
                'error' => [
                    'message' => 'Revisi dan Batal maksimal 3 hari dari tanggal penerimaan!'
                ]
            ];
            echo json_encode($data);
            die();
        }
    }

    public function get_referensi_header($id, $column='*')
    {
        $sql = <<<SQL
            SELECT $column FROM tm_penerimaan_order WHERE id = $id
        SQL;

        if ($column != '*') {
            return $this->db->query($sql)->row()->$column;
        }

        return $this->db->query($sql);
    }

    public function get_data_om($id)
    {
        $sql = <<<SQL
            SELECT a.id_document_om, a.e_table_name FROM tm_penerimaan_order a WHERE a.id = $id;
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_header_cetak_om_barang_jadi($id_om, $id_company_om)
    {
        $sql = <<<SQL
                SELECT
                    a.*,
                    COALESCE(r1.i_document, r2.i_keluar_pengadaan, r3.i_keluar_qc, r4.i_document, r5.i_document, r6.i_document) AS i_document_ref,
                    COALESCE(r1.d_document, r2.d_keluar_pengadaan, r3.d_keluar_qc, r4.d_document, r5.d_document, r6.d_document) AS d_document_ref,
                    c.e_bagian_name, d.e_supplier_name,
                    COALESCE(xx.e_type_makloon_name, m.e_type_makloon_name, mb.e_type_makloon_name) AS e_type_makloon_name,
                    COALESCE(s.e_bagian_name , s4.e_bagian_name)AS e_bagian_name_ref,
                    d.e_supplier_address,
                    d.e_supplier_city,
                    e.n_tax,
                    d.jenis_pembelian,
                    d.f_pkp,
                    n.e_name AS e_name_approve,
                    p.data_json
                FROM tm_order_makloon_barang_jadi a
                LEFT JOIN tm_keluar_makloon_packing r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_packing'
                LEFT JOIN tm_keluar_pengadaan r2 ON r2.id = a.id_document_ref AND a.table_name = 'tm_keluar_pengadaan'
                LEFT JOIN tm_keluar_qc r3 ON r3.id = a.id_document_ref AND a.table_name = 'tm_keluar_qc'
                LEFT JOIN tm_stb_material_cutting_new r4 ON r4.id = a.id_document_ref AND a.table_name = 'tm_stb_material_cutting_new'
                LEFT JOIN tm_keluar_makloon_qcset_new r5 ON r5.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new'
                LEFT JOIN tm_sj_keluar_makloon_jasa r6 ON r6.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                LEFT JOIN tr_bagian s ON s.i_bagian = COALESCE(r1.i_bagian, r2.i_bagian, r3.i_bagian, r4.i_bagian, r5.i_bagian) AND s.id_company = $id_company_om
                LEFT JOIN tr_bagian s2 ON s2.i_bagian = COALESCE(r2.i_tujuan, r3.i_tujuan) AND s2.id_company = COALESCE(r2.id_company_bagian, r3.id_company_tujuan)
                LEFT JOIN tr_bagian s4 ON s4.id = COALESCE(r4.id_bagian_tujuan, r6.id_bagian_pembuat)
                LEFT JOIN tr_bagian_supplier l ON l.id_bagian = COALESCE(s2.id, s4.id) AND l.id_company = $id_company_om
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                LEFT JOIN tr_supplier d ON d.id = COALESCE(r1.id_supplier, l.id_supplier, r5.id_supplier, r6.id_supplier)
                LEFT JOIN tr_tax_amount e ON COALESCE (r1.d_document,
                    r2.d_keluar_pengadaan,
                    r3.d_keluar_qc,
                    r4.d_document,
                    r5.d_document,
                    r6.d_document)  BETWEEN e.d_start AND e.d_finish
                LEFT JOIN tr_type_makloon m ON m.id = COALESCE (r1.id_type_makloon, r5.id_type_makloon, s2.id_type_makloon_jasa)
                LEFT JOIN public.tm_user n ON n.username = a.e_approve AND n.id_company = a.id_company
                LEFT JOIN (                    
                        SELECT
                            id,
                            jsonb_agg(j.value) AS data_json
                        FROM (
                                SELECT $id_om AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                b.e_level_name,u.e_name,
                                                b.e_level_name||'_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_menu_approve a
                                INNER JOIN tr_level b ON b.i_level = a.i_level
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = $id_company_om
                                WHERE a.i_document = $id_om 
                                    AND a.i_menu = '$this->i_menu_om_barang_jadi' AND a.e_database = 'tm_order_makloon_barang_jadi'
                                UNION ALL
                                SELECT $id_om AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                'staff_spj', u.e_name,
                                                'staff_spj_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_menu_approve a
                                INNER JOIN tr_level b ON b.i_level = a.i_level
                                LEFT JOIN tm_penerimaan_order o ON o.id_document_om = $id_om
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = o.id_company
                                WHERE a.i_document = o.id AND a.i_menu = '$this->i_menu'
                        ) t
                        CROSS JOIN LATERAL jsonb_array_elements(t.data_json::jsonb) j(value)
                        GROUP BY id
                ) p ON p.id = a.id
                LEFT JOIN tr_type_makloon_base mb ON mb.id = r6.id_type_makloon
                LEFT JOIN tr_type_makloon xx ON xx.id = a.id_type_makloon
                WHERE
                    a.id = $id_om
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_header_cetak_om_material($id_om, $id_company_om)
    {
        $sql = <<<SQL
                SELECT
                    a.*,
                    COALESCE (r1.i_document) AS i_document_ref,
                    COALESCE (r1.d_document) AS d_document_ref,
                    c.e_bagian_name, d.e_supplier_name, d.e_supplier_address, d.e_supplier_city,
                    e.n_tax, d.jenis_pembelian, f.e_type_makloon_name, d.f_pkp, g.e_name AS e_name_approve,
                    p.data_json
                FROM tm_order_makloon_material a
                LEFT JOIN tm_keluar_makloon r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon'
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company 
                LEFT JOIN tr_supplier d ON d.id = r1.id_supplier
                LEFT JOIN tr_tax_amount e ON COALESCE(r1.d_document) BETWEEN e.d_start AND e.d_finish
                LEFT JOIN tr_type_makloon f ON f.id = r1.id_type_makloon
                LEFT JOIN public.tm_user g ON g.username = a.e_approve AND g.id_company = a.id_company
                LEFT JOIN (                    
                        SELECT
                            id,
                            jsonb_agg(j.value) AS data_json
                        FROM (
                                SELECT $id_om AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                b.e_level_name,u.e_name,
                                                b.e_level_name||'_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_menu_approve a
                                INNER JOIN tr_level b ON b.i_level = a.i_level
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = $id_company_om
                                WHERE a.i_document = $id_om AND a.i_menu = '$this->i_menu_om_material'
                                UNION ALL
                                SELECT $id_om AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                'staff_spj', u.e_name,
                                                'staff_spj_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_menu_approve a
                                INNER JOIN tr_level b ON b.i_level = a.i_level
                                LEFT JOIN tm_penerimaan_order o ON o.id_document_om = $id_om
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = o.id_company
                                WHERE a.i_document = o.id AND a.i_menu = '$this->i_menu'
                        ) t
                        CROSS JOIN LATERAL jsonb_array_elements(t.data_json::jsonb) j(value)
                        GROUP BY id
                ) p ON p.id = a.id
                WHERE a.id = $id_om
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail_om_barang_jadi($id)
    {
        $sql = <<<SQL
                SELECT
                    b.*, coalesce(r61.i_product_jasa, c.i_product_base) as i_product_base, coalesce(r61.e_product_jasa_name,c.e_product_basename) as e_product_basename, f.e_color_name, 
                    CASE 
                        WHEN COUNT(e2.id) > 1 THEN e.e_size_name
                        ELSE ''
                    END AS e_size_name,                        
                    case when table_name = 'tm_keluar_makloon_qcset_new' then 'SET' else d.e_satuan_name end as e_satuan_name,
                    UPPER(x.elem->>'e_nama_jasa') AS e_nama_jasa
                FROM tm_order_makloon_barang_jadi a
                INNER JOIN tm_order_makloon_barang_jadi_item b ON b.id_document = a.id
                INNER JOIN tr_product_base c ON c.id = b.id_product_base
                INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company 
                INNER JOIN tr_size e ON e.id = c.id_size
                INNER JOIN tr_color f ON f.i_color = c.i_color AND f.id_company = c.id_company
                LEFT JOIN tm_keluar_pengadaan r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_pengadaan'
                LEFT JOIN tm_keluar_qc r2 ON r2.id = a.id_document_ref AND a.table_name = 'tm_keluar_qc'
                LEFT JOIN tm_keluar_makloon_packing r3 ON r3.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_packing'
                LEFT JOIN tm_sj_keluar_makloon_jasa r6 ON r6.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                LEFT JOIN tm_sj_keluar_makloon_jasa_item r61 ON r61.id_document = r6.id AND r61.id_product = b.id_product_base AND r61.e_table_name = 'tr_product_base'
                LEFT JOIN tr_bagian n ON n.i_bagian = COALESCE(r1.i_tujuan, r2.i_tujuan) AND n.id_company = COALESCE(r1.id_company_bagian, r2.id_company_tujuan)
                LEFT JOIN tr_supplier s ON s.id = r3.id_supplier
                LEFT JOIN tr_type_makloon m ON m.id = COALESCE(n.id_type_makloon_jasa, r3.id_type_makloon, n.id_type_makloon_jasa)
                LEFT JOIN LATERAL jsonb_array_elements(m.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = b.i_kode_jasa
                /* kondisi tampilkan nama ukuran jika produk punya lebih dari 1 jenis ukuran */
                LEFT JOIN tr_size e2 ON e2.id_company = a.id_company AND e2.f_status = 't'
                WHERE a.id = $id AND (
                                        CASE 
                                            WHEN a.table_name = 'tm_sj_keluar_makloon_jasa' THEN 
                                                r61.id IS NOT NULL 
                                            ELSE TRUE 
                                        END
                                    ) 
                GROUP BY b.id, coalesce(r61.i_product_jasa, c.i_product_base), coalesce(r61.e_product_jasa_name,c.e_product_basename), f.e_color_name, e.e_size_name, a.table_name, d.e_satuan_name, x.elem
                UNION ALL
                SELECT
                    b.*,
                    coalesce(ee.i_product_jasa, c.i_material) AS i_product_base,
                    coalesce(ee.e_product_jasa_name,c.e_material_name) AS e_product_basename,
                    '' AS e_color_name,
                    '' AS e_size_name,
                    d.e_satuan_name,
                    f.i_kode_jasa
                FROM tm_order_makloon_barang_jadi a
                INNER JOIN tm_order_makloon_barang_jadi_item b ON b.id_document = a.id
                INNER JOIN tr_material c ON c.id = b.id_product_base
                INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company 
                INNER JOIN tm_sj_keluar_makloon_jasa e ON e.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                INNER JOIN tm_sj_keluar_makloon_jasa_item ee ON ee.id_document = e.id AND ee.id_product = b.id_product_base AND ee.e_table_name = 'tr_material'
                INNER JOIN tr_type_makloon_base f ON f.id = e.id_type_makloon 
                WHERE a.id = $id
                ORDER BY i_product_base, e_product_basename, e_color_name, e_size_name
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function get_data_detail_om_material($id)
    {
        /** update 20250814, cek case dari SJ Makloon nya 1 material out tapi 2 material in */
        $sql = <<<SQL
                SELECT DISTINCT ON (b.id, b.id_document, b.id_document_ref, b.id_material)
                    b.*, c.i_material AS i_product_base, c.e_material_name AS e_product_basename, '' AS e_color_name, '' AS e_size_name, d.e_satuan_name,
                    r3.i_material AS i_material_keluar, r3.e_material_name AS e_material_name_keluar, r2.id_material_keluar,  
                    r11.n_quantity_keluar, /*b.n_quantity AS n_quantity_keluar, */
                    r4.e_satuan_name AS e_satuan_name_keluar,  b.e_remark,
                    UPPER(x.elem->>'e_nama_jasa') AS e_nama_jasa,
                    string_agg(r11.e_remark, ', ') AS e_remark_sj,
                    r11.id AS id_makloon_keluar_item, r2.n_urutan
                FROM tm_order_makloon_material a
                INNER JOIN tm_order_makloon_material_item b ON b.id_document = a.id
                INNER JOIN tr_material c ON c.id = b.id_material
                INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                LEFT JOIN tm_keluar_makloon r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon' AND r1.i_status = '6'
                LEFT JOIN tm_sj_makloon_keluar_item r11 ON r11.id_document = r1.id   
                LEFT JOIN tm_sj_makloon_keluar_masuk_item r2 ON r2.id_document = r1.id AND r2.n_urutan = r11.n_urutan AND r2.id_material_masuk = b.id_material
                LEFT JOIN tr_material r3 ON r3.id = r2.id_material_keluar
                LEFT JOIN tr_satuan r4 ON r4.i_satuan_code = r3.i_satuan_code AND r4.id_company = r3.id_company
                LEFT JOIN tr_supplier s ON s.id = r1.id_supplier
                LEFT JOIN tr_type_makloon m ON m.id = r1.id_type_makloon
                LEFT JOIN LATERAL jsonb_array_elements(m.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = b.i_kode_jasa
                WHERE a.id = $id /* AND r3.id IS NOT NULL <- material keluar tidak boleh kosong */ 
                GROUP BY 1,2,3,4,5,6,7,8,9,10,
                    c.i_material, c.e_material_name, d.e_satuan_name, r3.i_material, r3.e_material_name,
                    r2.id_material_masuk, r2.id_material_keluar, r4.e_satuan_name, x.elem, r11.id, r2.n_urutan
        SQL;

        $sql = "WITH CTE AS ($sql) SELECT * FROM CTE a ORDER BY id_makloon_keluar_item, n_urutan";

        return $this->db->query($sql);
    }

    public function get_company()
    {
        $sql = <<<SQL
            SELECT * FROM public.company WHERE id = $this->id_company
        SQL;
        
        return $this->db->query($sql);
    }

    public function get_company_customer($id_om)
    {
        $sql = <<<SQL
            SELECT b.*
            FROM tm_penerimaan_order a
            LEFT JOIN tm_order_makloon_barang_jadi c ON c.id = a.id_document_om AND a.e_table_name = 'tm_order_makloon_barang_jadi'
            LEFT JOIN tm_order_makloon_material d ON d.id = a.id_document_om AND a.e_table_name = 'tm_order_makloon_material'
            INNER JOIN public.company b ON b.id = coalesce(c.id_company, d.id_company)
            WHERE a.id_document_om = $id_om;
        SQL;
        
        return $this->db->query($sql);
    }

    public function get_company_customer_constant($id)
    {
        $sql = <<<SQL
            SELECT constant, detail_constant FROM public.constant WHERE id_company = $id
        SQL;
        
        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */
