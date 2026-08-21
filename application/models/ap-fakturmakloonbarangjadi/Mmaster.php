<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    protected $table_header = 'tm_faktur_makloon_barang_jadi';
    protected $table_item = 'tm_faktur_makloon_barang_jadi_item';
    protected $table_item_ref = 'tm_faktur_makloon_barang_jadi_item_ref_pengesetan';

    protected $ID_COMPANY_KKN = 12;
    protected $ID_COMPANY_PKN = 14;
    protected $ID_COMPANY_JKN = 21;
    protected $ID_COMPANY_JKT = 31;

    function data($i_menu, $folder, $dfrom, $dto, $search_product = '')
    {
        $idcompany  = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND a.d_faktur_supplier BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
                SELECT ROW_NUMBER() OVER() AS no, id,
                    i_faktur_supplier, to_char(d_faktur_supplier, 'DD-MM-YYYY') AS d_faktur_supplier, to_char(d_terima_faktur, 'DD-MM-YYYY') AS d_terima_faktur, i_supplier, e_supplier_name,
                    i_pajak, v_total_netto,
                    e_remark, i_status, id_company, e_status_name, v_sisa, label_color, i_level, e_level_name, id_closing,
                    '$i_menu' i_menu,
                    '$folder' folder,
                    '$dfrom' dfrom,
                    '$dto' dto
                FROM (
                        SELECT DISTINCT a.id, /* a.i_document, a.d_document, */a.i_faktur_supplier, a.d_faktur_supplier,
                                a.d_terima_faktur, b2.i_supplier, b2.e_supplier_name,
                                a.i_pajak, a.v_total_netto, a.e_remark, a.i_status, a.id_company,
                                d.e_status_name, d.label_color, l.i_level, l.e_level_name, a.v_sisa, f.i_menu, k.id_closing
                        FROM tm_faktur_makloon_barang_jadi a
                        INNER JOIN tm_faktur_makloon_barang_jadi_item b ON b.id_document = a.id
                        INNER JOIN tr_supplier b2 ON b2.id = a.id_supplier
                        JOIN tr_status_document d ON (a.i_status = d.i_status)
                        JOIN tr_departement_cover e ON (e.i_bagian = a.i_bagian AND a.id_company = e.id_company)
                        LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
                        LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
                        LEFT JOIN public.tm_menu gg ON
                            (gg.i_menu = '$i_menu')
                        LEFT JOIN (
                            SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                            FROM tm_closing a
                            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                            WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
                        ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                        WHERE a.i_status <> '5'
                            AND a.id_company = '$idcompany'
                            AND e.i_departement = '$this->i_departement'
                            AND e.i_level = '$this->i_level'
                            AND username = '$this->username'
                            $where
                ) as a
                order by case i_status when '2' then 1 else 2 end, d_faktur_supplier asc
        SQL;

        $datatables->query($sql, false);

        // $datatables->edit('v_total_netto', function ($data) {
        //     return number_format($data['v_total_netto'], 2);
        // });

        $datatables->edit('v_total_netto', function ($data) {
            $total = formatRoundOrInt($data['v_total_netto'], 2);
            $html = <<<HTML
                <div class="text-right">$total</div>
            HTML;
            return $html;
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_sisa', function ($data) {
            if ($data['i_status'] == '6') {
                if ((float) $data['v_sisa'] > 0) {
                    return '<span class="label label-primary label-rouded">Nunggu Bayar</span>';
                }
                return '<span class="label label-success label-rouded">Lunas</span>';
            }
            return '-';
        });

        $datatables->add(
            'action',
            function ($data) use ($search_product) {
                $id      = trim($data['id']);
                $i_menu  = $data['i_menu'];
                $i_status = $data['i_status'];
                $i_level = $data['i_level'];
                $isupplier = $data['i_supplier'];
                $folder  = $data['folder'];
                $dfrom   = $data['dfrom'];
                $dto     = $data['dto'];
                $id_closing     = $data['id_closing'];
                $data    = '';

                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;";
                }
                if ($id_closing == null || true) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 3)) {
                        if ($i_status == '11' || $i_status == '12' || $i_status == '13') {
                            $data .= "<a href=\"#\" title='Edit No Pajak' onclick='show(\"$folder/cform/editpajak/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 7) && $i_status == '2') {
                        if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 4) && ($i_status == '1')) {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$search_product\"); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                    }
                }
                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('i_supplier');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('id_company');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }


    public function bagian()
    {
        $sql = <<<SQL
            SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
            ORDER BY 4, 3 ASC NULLS LAST
        SQL;
        return $this->db->query($sql, false);
    }

    public function list_referensi_data($id_company, $d_from, $_dto)
    {
        /** special condition, referensi pengesetan dari JKN ke PKN ditagihkan jadi faktur */
        $where_condition_company = "AND c.i_document ILIKE 'SJ%' AND ((a.id_company = $this->ID_COMPANY_PKN AND c2.id_company = $this->ID_COMPANY_JKN) OR (a.id_company = $this->ID_COMPANY_KKN AND c2.id_company = $this->ID_COMPANY_JKT))";

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            SELECT
                ROW_NUMBER() OVER() AS NO, i_document, d_document, jenis_makloon, i_document_ref, d_document_ref, i_sj_supplier, i_document_om, concat(e_bagian_name, ' | ', supplier_name) AS partner,  e_remark, table_name, id, id_supplier, k.id_closing,
                (
                    d_document::date BETWEEN now()::date - INTERVAL '2 months' AND now()::date
                ) AS is_max_range_sj
            FROM (
                    WITH COVER_BAGIAN AS (
                        SELECT i_bagian
                        FROM tr_departement_cover
                        WHERE i_departement = '$this->i_departement' AND username = '$this->username' AND id_company = '$this->id_company'
                    )
                    /** Penerimaan Finishing */
                    SELECT a.i_document, a.d_document, coalesce(m2.e_type_makloon_name, 'MAKLOON JAHIT') AS jenis_makloon, b.i_keluar_jahit AS i_document_ref, b.d_keluar_jahit AS d_document_ref, b2.e_bagian_name, g2.e_supplier_name AS supplier_name, a.e_remark,
                        'tm_masuk_qc' AS table_name, a.id, g.id_supplier AS id_supplier, m.id AS id_type_makloon, a.i_sj_supplier, o.i_document AS i_document_om
                    FROM tm_masuk_qc a
                    INNER JOIN tm_keluar_jahit b ON b.id = a.id_reff
                    INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
                    INNER JOIN public.company b3 ON b3.id = b2.id_company
                    LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
                    LEFT JOIN tr_supplier g2 ON g2.id = g.id_supplier
                    LEFT JOIN tr_type_makloon m ON m.id_company = a.id_company AND m.e_type_makloon_name = 'MAKLOON JAHIT'
                    LEFT JOIN tm_order_makloon_barang_jadi o ON o.i_document = a.i_document_om AND o.id_company = a.id_company AND o.i_status = '6'
                    LEFT JOIN tr_type_makloon m2 ON m2.id = o.id_type_makloon
                    WHERE a.i_status = '6' AND (b3.id <> $id_company OR b2.id_kategori_jahit = '2') AND a.id_company = $id_company
                        AND a.d_document BETWEEN '$d_from' AND '$_dto'
                        AND a.id NOT IN (
                            SELECT b.id_document_ref
                            FROM $this->table_header a
                            INNER JOIN $this->table_item b ON b.id_document = a.id
                            WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_qc'
                        )
                        AND a.i_bagian IN (SELECT i_bagian FROM COVER_BAGIAN)
                    UNION ALL
                    /** penerimaan makloon Jasa*/
                    SELECT DISTINCT a.i_document, a.d_document, coalesce(m2.e_type_makloon_name, 'JASA') AS jenis_makloon, ab.i_document AS i_document_ref, a.d_document_supplier AS d_document_ref, b.i_supplier AS e_bagian_name, b.e_supplier_name AS supplier_name, a.e_remark,
                        'tm_sj_masuk_makloon_jasa' AS table_name, a.id, b.id AS id_supplier, ab.id_type_makloon, a.i_document_supplier AS i_sj_supplier, o.i_document AS i_document_om
                    FROM tm_sj_masuk_makloon_jasa a
                    INNER JOIN tm_sj_masuk_makloon_jasa_item aa ON aa.id_document = a.id
                    INNER JOIN tm_sj_keluar_makloon_jasa ab ON ab.id = a.id_document_reff
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    LEFT JOIN tm_order_makloon_barang_jadi o ON o.id_document_ref = ab.id AND o.table_name = 'tm_sj_keluar_makloon_jasa' AND o.i_status = '6'
                    INNER JOIN tr_bagian ba ON ba.id = a.id_bagian_penerima
                    LEFT JOIN tr_type_makloon m2 ON m2.id = o.id_type_makloon
                    WHERE a.i_status = '6' AND b.id_company = $id_company AND a.id_company = $id_company
                        AND a.d_document BETWEEN '$d_from' AND '$_dto'
                        AND a.id NOT IN (
                            SELECT b.id_document_ref
                            FROM $this->table_header a
                            INNER JOIN $this->table_item b ON b.id_document = a.id
                            WHERE a.id_company = $id_company AND a.i_status IN ('1', '2', '3', '6', '11') AND b.table_name = 'tm_sj_masuk_makloon_jasa'
                        )
                        AND ba.i_bagian IN (SELECT i_bagian FROM COVER_BAGIAN)
                    UNION ALL
                    /** penerimaan makloon Finishing & packing */
                    SELECT DISTINCT a.i_document, a.d_document, coalesce(m2.e_type_makloon_name, 'MAKLOON FINISHING') AS jenis_makloon, ab.i_document AS i_document_ref, a.d_document AS d_document_ref, b.i_supplier AS e_bagian_name, b.e_supplier_name AS supplier_name, a.e_remark,
                        'tm_masuk_makloon_packing' AS table_name, a.id, b.id AS id_supplier, ab.id_type_makloon, a.i_document_supplier AS i_sj_supplier, o.i_document AS i_document_om
                    FROM tm_masuk_makloon_packing a
                    INNER JOIN tm_masuk_makloon_packing_item aa ON aa.id_document = a.id
                    INNER JOIN tm_keluar_makloon_packing ab ON ab.id = aa.id_document_reff
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    LEFT JOIN tm_order_makloon_barang_jadi o ON o.id_document_ref = ab.id AND o.table_name = 'tm_keluar_makloon_packing' AND o.i_status = '6'
                    LEFT JOIN tr_type_makloon m2 ON m2.id = o.id_type_makloon
                    WHERE a.i_status = '6' AND b.id_company = $id_company AND a.id_company = $id_company
                        AND a.d_document BETWEEN '$d_from' AND '$_dto'
                        AND a.id NOT IN (
                            SELECT b.id_document_ref
                            FROM $this->table_header a
                            INNER JOIN $this->table_item b ON b.id_document = a.id
                            WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_makloon_packing'
                        )
                        AND a.i_bagian IN (SELECT i_bagian FROM COVER_BAGIAN)
                    UNION ALL
                    /** penerimaan makloon packing */
                    SELECT a.i_document, a.d_document, coalesce(m2.e_type_makloon_name, 'MAKLOON PACKING') AS jenis_makloon, b.i_keluar_qc AS i_document_ref, b.d_keluar_qc AS d_document_ref, b2.e_bagian_name, b3.name AS supplier_name, a.e_remark,
                        'tm_masuk_gudang_jadi' AS table_name, a.id, g.id_supplier AS id_supplier, m.id AS id_type_makloon, a.i_sj_supplier, o.i_document AS i_document_om
                    FROM tm_masuk_gudang_jadi a
                    INNER JOIN tm_keluar_qc b ON b.id = a.id_document_reff
                    INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
                    INNER JOIN public.company b3 ON b3.id = b2.id_company
                    LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
                    /*LEFT JOIN tr_type_makloon m ON m.id_company = a.id_company AND m.e_type_makloon_name = 'MAKLOON PACKING'*/
                    LEFT JOIN tr_type_makloon m ON m.id = b2.id_type_makloon_jasa
                    LEFT JOIN tm_order_makloon_barang_jadi o ON o.id_document_ref = b.id AND o.table_name = 'tm_keluar_qc' AND o.i_status = '6'
                    LEFT JOIN tr_type_makloon m2 ON m2.id = o.id_type_makloon
                    WHERE a.i_status = '6' AND (b3.id <> $id_company OR b2.id_kategori_jahit = '2') AND a.id_company = $id_company
                        AND a.d_document BETWEEN '$d_from' AND '$_dto'
                        AND a.id NOT IN (
                            SELECT b.id_document_ref
                            FROM $this->table_header a
                            INNER JOIN $this->table_item b ON b.id_document = a.id
                            WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_gudang_jadi'
                        )
                        AND a.i_bagian IN (SELECT i_bagian FROM COVER_BAGIAN)
                    UNION ALL
                    /** ini masuk ke referensi faktur makloon panel */
                    /** Penerimaan makloon pengsetan */
                    SELECT DISTINCT
                        a.i_document, a.d_document, coalesce(m2.e_type_makloon_name, 'PENGESETAN') AS jenis_makloon, coalesce(a.i_document_supplier,c.i_document) AS i_document_ref, COALESCE(a.d_supplier,c.d_document) AS d_document_ref, d.i_supplier AS e_bagian_name, d.e_supplier_name AS supplier_name, a.e_remark,
                        'tm_masuk_makloonqcset' AS table_name, a.id, d.id AS id_supplier, a.id_type_makloon, a.i_document_supplier AS i_sj_supplier, o.i_document AS i_document_om
                    FROM tm_masuk_makloonqcset a
                    INNER JOIN tm_masuk_makloonqcset_item b ON b.id_document = a.id
                    INNER JOIN tm_keluar_makloon_qcset_new c ON c.id = b.id_document_reff
                    INNER JOIN tr_supplier d ON d.id = a.id_supplier
                    LEFT JOIN tm_order_makloon_barang_jadi o ON o.id_document_ref = c.id AND o.table_name = 'tm_keluar_makloon_qcset_new' AND o.i_status = '6'
                    LEFT JOIN tr_type_makloon m2 ON m2.id = o.id_type_makloon
                    WHERE a.i_status = '6' AND b.id_company = $id_company AND a.id_company = $id_company
                        AND concat(a.id,'tm_masuk_makloonqcset') NOT IN (
                            SELECT concat(a.id_document_ref,'tm_masuk_makloonqcset')
                            FROM $this->table_item a
                            INNER JOIN $this->table_header b ON b.id = a.id_document
                            WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
                        )
                        AND a.d_document BETWEEN '$d_from' AND '$_dto'
                        AND a.i_bagian IN (SELECT i_bagian FROM COVER_BAGIAN)
                        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14
                    /*UNION ALL
                    /** penerimaan pengesetan, contoh case dari JKN ke PKN */
                    SELECT DISTINCT
                        a.i_document, a.d_document, 'PENGESETAN' AS jenis_makloon, c.i_document AS i_document_ref, c.d_document AS d_document_ref, c2.i_bagian AS e_bagian_name, d.e_supplier_name AS supplier_name,
                        a.e_remark, 'tm_masuk_qcset_new2' AS table_name, a.id, d.id AS id_supplier, COALESCE(m.id, 0) AS id_type_makloon, c.i_document AS i_sj_supplier, '' AS i_document_om
                    FROM tm_masuk_qcset_new2 a
                    INNER JOIN tm_masuk_qcset_item_new2 b ON b.id_document = a.id
                    INNER JOIN tm_stb_cutting_new c ON c.id = a.id_document_reff
                    INNER JOIN tr_bagian c2 ON c2.i_bagian = c.i_bagian AND c2.id_company = c.id_company
                    LEFT JOIN tr_bagian_supplier c3 ON c3.id_bagian = c2.id AND c3.id_company = $id_company
                    LEFT JOIN tr_supplier d ON d.id = c3.id_supplier
                    LEFT JOIN tr_type_makloon m ON m.id_company = $id_company AND m.f_cutting = 't' AND m.e_type_makloon_name ILIKE '%CUTTING%'
                    WHERE a.i_status = '6' AND a.id_company = $id_company
                        AND concat(a.id,'tm_masuk_qcset_new2') NOT IN (
                            SELECT concat(a.id_document_ref,'tm_masuk_qcset_new2')
                            FROM $this->table_item a
                            INNER JOIN $this->table_header b ON b.id = a.id_document
                            WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
                        )
                        AND a.d_document BETWEEN '$d_from' AND '$_dto' $where_condition_company
                        AND a.i_bagian IN (SELECT i_bagian FROM COVER_BAGIAN)*/
            ) x
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(x.d_document, 'yyyymm'))
        SQL;

        // var_dump($sql);

        $datatables->query($sql, FALSE);

        $datatables->edit('d_document', function ($row) {
            return date('d-m-Y', strtotime($row['d_document']));
        });

        /** alternatif text wrap */
        $datatables->edit('i_document_ref', function ($row) {
            return str_replace(', ', '</br>', $row['i_document_ref']);
        });

        $datatables->edit('d_document_ref', function ($row) {
            return date('d-m-Y', strtotime($row['d_document_ref']));
        });

        $datatables->add('action', function ($row) {
            $no = $row['no'];
            $id_supplier = $row['id_supplier'];
            $table_name = $row['table_name'];
            $id_document_ref = $row['id'];
            $id_closing = $row['id_closing'];
            $is_max_range_sj = $row['is_max_range_sj'];
            $data = '';

            if ($id_closing == null) {
                $data = <<<HTML
                    <label class="custom-control custom-checkbox">
                    <input type="checkbox" id="cb_$no" name="items[$no][chk]" class="custom-control-input">
                    <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                    <input name="items[$no][table_name]" value="$table_name" type="hidden">
                    <input name="items[$no][id_document_ref]" value="$id_document_ref" type="hidden">
                    <input name="items[$no][id_supplier]" id="id_supplier_$no" value="$id_supplier" type="hidden">
                HTML;
            }

            return $data;
        });

        $datatables->hide('table_name');
        $datatables->hide('id');
        $datatables->hide('id_supplier');
        $datatables->hide('id_closing');
        $datatables->hide('is_max_range_sj');

        return $datatables->generate();
    }

    public function list_referensi_data_transfer($id_company, $d_from, $_dto)
    {
        $link_db = null;
        $i_menu = $this->i_menu;
        $folder = $this->global['folder'];
        $sql = <<<SQL
            SELECT
                url_db, db_port, user_postgre, password_postgre, db_name,
                string_agg(DISTINCT id_company_tujuan::text, ',') AS id_company_tujuan,
                string_agg(DISTINCT id_company::text, ',') AS id_company,
                string_agg(DISTINCT id_company_unity::text, ',') AS id_company_unity,
                string_agg(DISTINCT id_company_from::text, ',') AS id_company_from
            FROM "produksi"."tr_link_db" WHERE "f_status" = 'true'
                AND "id_company_tujuan" = $id_company
                AND db_name = '$this->DB_UNITY'
            GROUP BY 1,2,3,4,5
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $link_db = $query->row();
        }

        if ($link_db == null) {
            return null;
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        // /*$sql = <<<SQL
        //     SELECT
        //         ROW_NUMBER() OVER() AS NO, i_document, d_document, i_pajak, d_pajak, d_receive, e_supplier_name, items, i_btm, i_sj, k.id_closing,
        //         (
        //             d_document::date BETWEEN now()::date - INTERVAL '2 months' AND now()::date
        //         ) AS is_max_range_sj
        //     FROM (
        //             /* UNITY  */
        //             with db_link as (
        //                 select
        //                     *
        //                 from
        //                 produksi.dblink( 'host=$link_db->url_db port=$link_db->db_port user=$link_db->user_postgre password=$link_db->password_postgre dbname=$link_db->db_name',
        //                 $$
        //                     select a.i_nota, a.d_nota, a.i_seri_pajak, d_pajak, d_sj_receive, a.i_customer_id, a.i_company, a.i_spb_po, a.i_sj, a.d_sj
        //                     from tm_sj a
        //                     where a.i_spb_po is not null
        //                         and a.f_nota_cancel = 'f'
        //                         and a.f_sj_cancel = 'f'
        //                         and a.i_nota is not null
        //                         AND a.i_customer_id IN ($link_db->id_company_from)
        //                         AND a.i_company IN ($link_db->id_company_unity)
        //                 $$ ) as get_data (
        //                     i_nota varchar(50),
        //                     d_nota date,
        //                     i_seri_pajak varchar(70),
        //                     d_pajak date,
        //                     d_sj_receive date,
        //                     i_customer int,
        //                     i_company int,
        //                     i_spb_po varchar(50),
        //                     i_sj varchar(50),
        //                     d_sj date
        //                 )
        //             )
        //             select distinct a.i_nota as i_document, a.d_nota as d_document, a.i_seri_pajak as i_pajak, a.d_pajak, coalesce(a.d_sj_receive, a.d_nota) as d_receive, c.name as e_supplier_name, jsonb_agg(distinct jsonb_build_object('id_supplier', coalesce(h.id_supplier, i.id_supplier, j.id_supplier, k.id_supplier), 'id_document_ref', coalesce(h.id, i.id, j.id, k.id), 'table_name', coalesce(h.table_name, i.table_name, j.table_name, k.table_name))) as items, string_agg(distinct concat(coalesce(h.i_document, i.i_document, j.i_document, k.i_document), ' - ', coalesce(h.d_document, i.d_document, j.d_document, k.d_document)), ', ') as i_btm, string_agg(distinct concat(a.i_sj, ' - ', a.d_sj, ' (', a.i_spb_po, ')'), ', ') as i_sj from db_link a
        //             inner join tr_link_db b on (b.id_company_from = a.i_customer and b.id_company_unity = a.i_company)
        //             inner join public.company c on c.id = b.id_company
        //             left join (
        //                 SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_qc' as table_name
        //                 FROM tm_masuk_qc a
        //                 INNER JOIN tm_keluar_jahit b ON b.id = a.id_reff
        //                 INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
        //                 INNER JOIN public.company b3 ON b3.id = b2.id_company
        //                 LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
        //                 WHERE a.id_company = $id_company and a.i_status = '6'
        //                 AND a.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_qc'
        //                 )
        //                 order by a.i_sj_supplier, a.i_document_om asc
        //             ) h on (h.i_sj_supplier = a.i_sj and h.i_document_om = a.i_spb_po)
        //             left join (
        //                 SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_gudang_jadi' as table_name
        //                 FROM tm_masuk_gudang_jadi a
        //                 INNER JOIN tm_keluar_qc b ON b.id = a.id_document_reff
        //                 INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
        //                 INNER JOIN public.company b3 ON b3.id = b2.id_company
        //                 LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
        //                 WHERE a.id_company = $id_company and a.i_status = '6'
        //                 AND a.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_gudang_jadi'
        //                 )
        //                 order by a.i_sj_supplier, a.i_document_om asc
        //             ) i on (i.i_sj_supplier = a.i_sj and i.i_document_om = a.i_spb_po)
        //             left join (
        //                 SELECT b.id, b.i_document, b.d_document, a.i_document_sj_kirim, a.i_document_om, b.id_supplier, 'tm_masuk_makloon_packing' as table_name
        //                 FROM tm_masuk_makloon_packing_item a
        //                 INNER JOIN tm_masuk_makloon_packing b on b.id = a.id_document
        //                 WHERE b.id_company = $id_company and b.i_status = '6'
        //                 AND b.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_makloon_packing'
        //                 )
        //                 order by a.i_document_sj_kirim, a.i_document_om asc
        //             ) j on (j.i_document_sj_kirim = a.i_sj and j.i_document_om = a.i_spb_po)
        //             left join (
        //                 select id, i_document, d_document, i_document_supplier, i_document_om, id_supplier, 'tm_masuk_makloonqcset' as table_name
        //                 FROM tm_masuk_makloonqcset
        //                 WHERE id_company = $id_company and i_status = '6'
        //                 AND id||'tm_masuk_makloonqcset' NOT IN (
        //                     SELECT a.id_document_ref||a.table_name
        //                     FROM $this->table_item a
        //                     INNER JOIN $this->table_header b ON b.id = a.id_document
        //                     WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
        //                 )
        //                 order by i_document_supplier, i_document_om asc
        //             ) k on (k.i_document_supplier = a.i_sj and k.i_document_om = a.i_spb_po)
        //             where b.id_company_tujuan = $id_company and (h.id is not null or i.id is not null or j.id is not null or k.id is not null) and a.d_nota between '$d_from' and '$_dto'
        //             group by 1,2,3,4,5,6
        //             /* UNITY  */
        //             union
        //             /* ERP PRODUKSI */
        //             SELECT distinct a.i_document, a.d_document, a.i_pajak, a.d_pajak, coalesce(d.d_receive, a.d_document) as d_receive, dd."name" as e_supplier_name, jsonb_agg(distinct jsonb_build_object('id_supplier', coalesce(h.id_supplier, i.id_supplier, j.id_supplier, k.id_supplier), 'id_document_ref', coalesce(h.id, i.id, j.id, k.id), 'table_name', coalesce(h.table_name, i.table_name, j.table_name, k.table_name))) as items, string_agg(distinct concat(coalesce(h.i_document, i.i_document, j.i_document, k.i_document), ' - ', coalesce(h.d_document, i.d_document, j.d_document, k.d_document)), ', ') as i_btm, string_agg(distinct concat(d.i_document, ' - ', d.d_document, ' (', e.i_referensi, ')'), ', ') as i_sj from tm_nota_penjualan a
        //             inner join tm_nota_penjualan_item b on b.id_document = a.id
        //             inner JOIN tr_product_base bs ON (bs.id = b.id_product and bs.id_company = b.id_company)
        //             inner join tm_sj_item c on c.id = b.id_document_reff and c.id_product = b.id_product
        //             inner join tm_sj d on d.id = c.id_document
        //             inner join tm_spb e on e.id = d.id_document_reff
        //             inner join tm_spb_item f on f.id_document = e.id and c.id_product = f.id_product
        //             inner JOIN tr_customer bb ON (bb.id = a.id_customer)
        //             inner JOIN public.company dd ON (dd.id = a.id_company)
        //             left join (
        //                 SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_qc' as table_name
        //                 FROM tm_masuk_qc a
        //                 INNER JOIN tm_keluar_jahit b ON b.id = a.id_reff
        //                 INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
        //                 INNER JOIN public.company b3 ON b3.id = b2.id_company
        //                 LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
        //                 WHERE a.id_company = $id_company and a.i_status = '6'
        //                 AND a.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_qc'
        //                 )
        //                 order by a.i_sj_supplier, a.i_document_om asc
        //             ) h on (h.i_sj_supplier = d.i_document and h.i_document_om = e.i_referensi)
        //             left join (
        //                 SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_gudang_jadi' as table_name
        //                 FROM tm_masuk_gudang_jadi a
        //                 INNER JOIN tm_keluar_qc b ON b.id = a.id_document_reff
        //                 INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
        //                 INNER JOIN public.company b3 ON b3.id = b2.id_company
        //                 LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
        //                 WHERE a.id_company = $id_company and a.i_status = '6'
        //                 AND a.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_gudang_jadi'
        //                 )
        //                 order by a.i_sj_supplier, a.i_document_om asc
        //             ) i on (i.i_sj_supplier = d.i_document and i.i_document_om = e.i_referensi)
        //             left join (
        //                 SELECT b.id, b.i_document, b.d_document, a.i_document_sj_kirim, a.i_document_om, b.id_supplier, 'tm_masuk_makloon_packing' as table_name
        //                 FROM tm_masuk_makloon_packing_item a
        //                 INNER JOIN tm_masuk_makloon_packing b on b.id = a.id_document
        //                 WHERE b.id_company = $id_company and b.i_status = '6'
        //                 AND b.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_makloon_packing'
        //                 )
        //                 order by a.i_document_sj_kirim, a.i_document_om asc
        //             ) j on (j.i_document_sj_kirim = d.i_document and j.i_document_om = e.i_referensi)
        //             left join (
        //                 select id, i_document, d_document, i_document_supplier, i_document_om, id_supplier, 'tm_masuk_makloonqcset' as table_name
        //                 FROM tm_masuk_makloonqcset
        //                 WHERE id_company = $id_company and i_status = '6'
        //                 AND id||'tm_masuk_makloonqcset' NOT IN (
        //                     SELECT a.id_document_ref||a.table_name
        //                     FROM $this->table_item a
        //                     INNER JOIN $this->table_header b ON b.id = a.id_document
        //                     WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
        //                 )
        //                 order by i_document_supplier, i_document_om asc
        //             ) k on (k.i_document_supplier = d.i_document and k.i_document_om = e.i_referensi)
        //             where a.i_status = '6' and d.i_status = '6' and (h.id is not null or i.id is not null or j.id is not null or k.id is not null) and e.i_status = '6' AND e.f_jasa = true and a.d_document between '$d_from' and '$_dto' AND bb.id_company_customer = $id_company
        //             group by 1,2,3,4,5,6
        //             /* ERP PRODUKSI */
        //             union
        //             /* ERP PRODUKSI JASA */
        //             SELECT distinct a.i_document, a.d_document, a.i_pajak, a.d_pajak, coalesce(d.d_receive, a.d_document) as d_receive, dd."name" as e_supplier_name, jsonb_agg(distinct jsonb_build_object('id_supplier', coalesce(h.id_supplier, i.id_supplier, j.id_supplier, k.id_supplier), 'id_document_ref', coalesce(h.id, i.id, j.id, k.id), 'table_name', coalesce(h.table_name, i.table_name, j.table_name, k.table_name))) as items, string_agg(distinct concat(coalesce(h.i_document, i.i_document, j.i_document, k.i_document), ' - ', coalesce(h.d_document, i.d_document, j.d_document, k.d_document)), ', ') as i_btm, string_agg(distinct concat(d.i_document, ' - ', d.d_document, ' (', e.i_referensi_om, ')'), ', ') as i_sj from tm_nota_penjualan a
        //             inner join tm_nota_penjualan_item b on b.id_document = a.id
        //             inner join tm_sj_item c on c.id = b.id_document_reff and c.id_product = b.id_product
        //             inner join tm_sj d on d.id = c.id_document
        //             inner join tm_spj e on e.id = d.id_document_reff and d.e_table_name = 'tm_spj'
        //             inner join tm_spj_item f on f.id_document = e.id and c.id_product = f.id_product and c.e_table_name = f.e_table_name
        //             inner JOIN tr_customer bb ON (bb.id = a.id_customer)
        //             inner JOIN public.company dd ON (dd.id = a.id_company)
        //             left join (
        //                 SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_qc' as table_name
        //                 FROM tm_masuk_qc a
        //                 INNER JOIN tm_keluar_jahit b ON b.id = a.id_reff
        //                 INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
        //                 INNER JOIN public.company b3 ON b3.id = b2.id_company
        //                 LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
        //                 WHERE a.id_company = $id_company and a.i_status = '6'
        //                 AND a.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_qc'
        //                 )
        //                 order by a.i_sj_supplier, a.i_document_om asc
        //             ) h on (h.i_sj_supplier = d.i_document and h.i_document_om = e.i_referensi_om)
        //             left join (
        //                 SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_gudang_jadi' as table_name
        //                 FROM tm_masuk_gudang_jadi a
        //                 INNER JOIN tm_keluar_qc b ON b.id = a.id_document_reff
        //                 INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
        //                 INNER JOIN public.company b3 ON b3.id = b2.id_company
        //                 LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
        //                 WHERE a.id_company = $id_company and a.i_status = '6'
        //                 AND a.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_gudang_jadi'
        //                 )
        //                 order by a.i_sj_supplier, a.i_document_om asc
        //             ) i on (i.i_sj_supplier = d.i_document and i.i_document_om = e.i_referensi_om)
        //             left join (
        //                 SELECT b.id, b.i_document, b.d_document, a.i_document_sj_kirim, a.i_document_om, b.id_supplier, 'tm_masuk_makloon_packing' as table_name
        //                 FROM tm_masuk_makloon_packing_item a
        //                 INNER JOIN tm_masuk_makloon_packing b on b.id = a.id_document
        //                 WHERE b.id_company = $id_company and b.i_status = '6'
        //                 AND b.id NOT IN (
        //                     SELECT b.id_document_ref
        //                     FROM $this->table_header a
        //                     INNER JOIN $this->table_item b ON b.id_document = a.id
        //                     WHERE a.id_company = $id_company AND a.i_status NOT IN ('5', '9') /* a.i_status IN ('1', '2', '3', '6', '11') */ AND b.table_name = 'tm_masuk_makloon_packing'
        //                 )
        //                 order by a.i_document_sj_kirim, a.i_document_om asc
        //             ) j on (j.i_document_sj_kirim = d.i_document and j.i_document_om = e.i_referensi_om)
        //             left join (
        //                 select id, i_document, d_document, i_document_supplier, i_document_om, id_supplier, 'tm_masuk_makloonqcset' as table_name
        //                 FROM tm_masuk_makloonqcset
        //                 WHERE id_company = $id_company and i_status = '6'
        //                 AND id||'tm_masuk_makloonqcset' NOT IN (
        //                     SELECT a.id_document_ref||a.table_name
        //                     FROM $this->table_item a
        //                     INNER JOIN $this->table_header b ON b.id = a.id_document
        //                     WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
        //                 )
        //                 order by i_document_supplier, i_document_om asc
        //             ) k on (k.i_document_supplier = d.i_document and k.i_document_om = e.i_referensi_om)
        //             where a.i_status = '6' and d.i_status = '6' and (h.id is not null or i.id is not null or j.id is not null or k.id is not null) and e.i_status = '6' and a.d_document between '$d_from' and '$_dto' AND bb.id_company_customer = $id_company
        //             group by 1,2,3,4,5,6
        //             /* ERP PRODUKSI JASA */
        //     ) x
        //     LEFT JOIN public.tm_menu gg ON
        //         (gg.i_menu = '$this->i_menu')
        //     LEFT JOIN (
        //         SELECT b.id_closing, id_closing_transaction,
        //         a.i_periode, b.f_open_closing
        //         FROM tm_closing a
        //         INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
        //         WHERE a.id_company = $id_company and b.f_open_closing = 'f'
        //     ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(x.d_document, 'yyyymm'))
        // SQL;*/

        $sql = <<<SQL
            SELECT
                ROW_NUMBER() OVER() AS NO, i_document, d_document, i_pajak, d_pajak, d_receive, e_supplier_name, items, i_btm, i_sj, k.id_closing,
                (
                    d_document::date BETWEEN now()::date - INTERVAL '2 months' AND now()::date
                ) AS is_max_range_sj
            FROM (
                    /* UNITY  */
                    with db_link as (
                        select
                            *
                        from
                        produksi.dblink( 'host=$link_db->url_db port=$link_db->db_port user=$link_db->user_postgre password=$link_db->password_postgre dbname=$link_db->db_name',
                        $$
                            select a.i_nota, a.d_nota, a.i_seri_pajak, d_pajak, d_sj_receive, a.i_customer_id, a.i_company, a.i_spb_po, a.i_sj, a.d_sj
                            from tm_sj a
                            where a.i_spb_po is not null
                                and a.f_nota_cancel = 'f'
                                and a.f_sj_cancel = 'f'
                                and a.i_nota is not null
                                AND a.i_customer_id IN ($link_db->id_company_from)
                                AND a.i_company IN ($link_db->id_company_unity)
                        $$ ) as get_data (
                            i_nota varchar(50),
                            d_nota date,
                            i_seri_pajak varchar(70),
                            d_pajak date,
                            d_sj_receive date,
                            i_customer int,
                            i_company int,
                            i_spb_po varchar(50),
                            i_sj varchar(50),
                            d_sj date
                        )
                    ), faktur_blocked AS (
                        SELECT b.id_document_ref, b.table_name
                        FROM tm_faktur_makloon_barang_jadi a
                        JOIN tm_faktur_makloon_barang_jadi_item b ON b.id_document = a.id
                        WHERE a.id_company = $id_company AND a.i_status NOT IN ('5','9')
                    ), qc AS (
                        SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_qc' AS table_name
                        FROM tm_masuk_qc a
                        JOIN tm_keluar_jahit b ON b.id = a.id_reff
                        JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
                        LEFT JOIN tr_bagian_supplier g ON g.id_bagian = b2.id AND g.id_company = a.id_company
                        WHERE a.id_company = $id_company AND a.i_status = '6'
                        AND NOT EXISTS (
                            SELECT 1 FROM faktur_blocked fb WHERE fb.id_document_ref = a.id AND fb.table_name = 'tm_masuk_qc'
                        )
                    ), gudang AS (
                        SELECT a.id, a.i_document, a.d_document, a.i_sj_supplier, a.i_document_om, g.id_supplier, 'tm_masuk_gudang_jadi' AS table_name
                        FROM tm_masuk_gudang_jadi a
                        JOIN tm_keluar_qc b ON b.id = a.id_document_reff
                        JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
                        LEFT JOIN tr_bagian_supplier g ON g.id_bagian = b2.id AND g.id_company = a.id_company
                        WHERE a.id_company = $id_company
                        AND a.i_status = '6'
                        AND NOT EXISTS (
                            SELECT 1 FROM faktur_blocked fb WHERE fb.id_document_ref = a.id AND fb.table_name = 'tm_masuk_gudang_jadi'
                        )
                    ), packing AS (
                        SELECT b.id, b.i_document, b.d_document, a.i_document_sj_kirim, a.i_document_om, b.id_supplier, 'tm_masuk_makloon_packing' AS table_name
                        FROM tm_masuk_makloon_packing_item a
                        JOIN tm_masuk_makloon_packing b ON b.id = a.id_document
                        WHERE b.id_company = $id_company
                        AND b.i_status = '6'
                        AND NOT EXISTS (
                            SELECT 1 FROM faktur_blocked fb WHERE fb.id_document_ref = b.id AND fb.table_name = 'tm_masuk_makloon_packing'
                        )
                    ), qcset AS (
                        SELECT
                            id, i_document, d_document, i_document_supplier, i_document_om, id_supplier, 'tm_masuk_makloonqcset' AS table_name
                        FROM tm_masuk_makloonqcset a
                        WHERE a.id_company = $id_company
                        AND a.i_status = '6'
                        AND NOT EXISTS (
                            SELECT 1 FROM faktur_blocked fb WHERE fb.id_document_ref = a.id AND fb.table_name = 'tm_masuk_makloonqcset'
                        )
                    )
                    select distinct a.i_nota as i_document, a.d_nota as d_document, a.i_seri_pajak as i_pajak, a.d_pajak, coalesce(a.d_sj_receive, a.d_nota) as d_receive, c.name as e_supplier_name, jsonb_agg(
                            DISTINCT jsonb_build_object(
                                'id_supplier', COALESCE(qc.id_supplier, gudang.id_supplier, packing.id_supplier, qcset.id_supplier),
                                'id_document_ref', COALESCE(qc.id, gudang.id, packing.id, qcset.id),
                                'table_name', COALESCE(qc.table_name, gudang.table_name, packing.table_name, qcset.table_name)
                            )
                        ) AS items,	string_agg(
                            DISTINCT CONCAT(
                                COALESCE(qc.i_document, gudang.i_document, packing.i_document, qcset.i_document),
                                ' - ',
                                COALESCE(qc.d_document, gudang.d_document, packing.d_document, qcset.d_document)
                            ), ', '
                        ) AS i_btm,	 string_agg(distinct concat(a.i_sj, ' - ', a.d_sj, ' (', a.i_spb_po, ')'), ', ') as i_sj from db_link a
                    inner join tr_link_db b on (b.id_company_from = a.i_customer and b.id_company_unity = a.i_company)
                    inner join public.company c on c.id = b.id_company
                    LEFT JOIN qc ON qc.i_sj_supplier = a.i_sj AND qc.i_document_om = a.i_spb_po
                    LEFT JOIN gudang ON gudang.i_sj_supplier = a.i_sj AND gudang.i_document_om = a.i_spb_po
                    LEFT JOIN packing ON packing.i_document_sj_kirim = a.i_sj AND packing.i_document_om = a.i_spb_po
                    LEFT JOIN qcset ON qcset.i_document_supplier = a.i_sj AND qcset.i_document_om = a.i_spb_po
                    where b.id_company_tujuan = $id_company
                    AND (qc.id IS NOT NULL OR gudang.id IS NOT NULL OR packing.id IS NOT NULL OR qcset.id IS NOT NULL)
                    and a.d_nota between '$d_from' and '$_dto'
                    group by 1,2,3,4,5,6
                    /* UNITY  */
                    union ALL
                    /* ERP PRODUKSI */
                    SELECT distinct coalesce(a.i_document_new, a.i_document) as i_document, a.d_document, a.i_pajak, a.d_pajak, coalesce(d.d_receive, a.d_document) as d_receive, dd."name" as e_supplier_name, jsonb_agg(
                            DISTINCT jsonb_build_object(
                                'id_supplier', COALESCE(qc.id_supplier, gudang.id_supplier, packing.id_supplier, qcset.id_supplier),
                                'id_document_ref', COALESCE(qc.id, gudang.id, packing.id, qcset.id),
                                'table_name', COALESCE(qc.table_name, gudang.table_name, packing.table_name, qcset.table_name)
                            )
                        ) AS items,	string_agg(
                            DISTINCT CONCAT(
                                COALESCE(qc.i_document, gudang.i_document, packing.i_document, qcset.i_document),
                                ' - ',
                                COALESCE(qc.d_document, gudang.d_document, packing.d_document, qcset.d_document)
                            ), ', '
                        ) AS i_btm,	string_agg(distinct concat(d.i_document, ' - ', d.d_document, ' (', e.i_referensi, ')'), ', ') as i_sj
                    from tm_nota_penjualan a
                    inner join tm_nota_penjualan_item b on b.id_document = a.id
                    inner JOIN tr_product_base bs ON (bs.id = b.id_product and bs.id_company = b.id_company)
                    inner join tm_sj_item c on c.id = b.id_document_reff and c.id_product = b.id_product
                    inner join tm_sj d on d.id = c.id_document
                    inner join tm_spb e on e.id = d.id_document_reff
                    inner join tm_spb_item f on f.id_document = e.id and c.id_product = f.id_product
                    inner JOIN tr_customer bb ON (bb.id = a.id_customer)
                    inner JOIN public.company dd ON (dd.id = a.id_company)
                    LEFT JOIN qc ON qc.i_sj_supplier = d.i_document AND qc.i_document_om = e.i_referensi
                    LEFT JOIN gudang ON gudang.i_sj_supplier = d.i_document AND gudang.i_document_om = e.i_referensi
                    LEFT JOIN packing ON packing.i_document_sj_kirim = d.i_document AND packing.i_document_om = e.i_referensi
                    LEFT JOIN qcset ON qcset.i_document_supplier = d.i_document AND qcset.i_document_om = e.i_referensi
                    where a.i_status = '6' and d.i_status = '6'
                    AND (qc.id IS NOT NULL OR gudang.id IS NOT NULL OR packing.id IS NOT NULL OR qcset.id IS NOT NULL)
                    and e.i_status = '6' AND e.f_jasa = true and a.d_document between '$d_from' and '$_dto' AND bb.id_company_customer = $id_company
                    group by 1,2,3,4,5,6
                    /* ERP PRODUKSI */
                    UNION ALL
                    /* ERP JASA */
                    SELECT
                        coalesce(a.i_document_new, a.i_document) as i_document,
                        a.d_document,
                        a.i_pajak,
                        a.d_pajak,
                        COALESCE(d.d_receive, a.d_document) AS d_receive,
                        dd.name AS e_supplier_name,
                        jsonb_agg(
                            DISTINCT jsonb_build_object(
                                'id_supplier', COALESCE(qc.id_supplier, gudang.id_supplier, packing.id_supplier, qcset.id_supplier),
                                'id_document_ref', COALESCE(qc.id, gudang.id, packing.id, qcset.id),
                                'table_name', COALESCE(qc.table_name, gudang.table_name, packing.table_name, qcset.table_name)
                            )
                        ) AS items,
                        string_agg(
                            DISTINCT CONCAT(
                                COALESCE(qc.i_document, gudang.i_document, packing.i_document, qcset.i_document),
                                ' - ',
                                COALESCE(qc.d_document, gudang.d_document, packing.d_document, qcset.d_document)
                            ), ', '
                        ) AS i_btm,
                        string_agg(
                            DISTINCT CONCAT(
                                d.i_document, ' - ', d.d_document, ' (', e.i_referensi_om, ')'
                            ), ', '
                        ) AS i_sj
                    FROM tm_nota_penjualan a
                    JOIN tm_nota_penjualan_item b ON b.id_document = a.id
                    JOIN tm_sj_item c ON c.id = b.id_document_reff
                    JOIN tm_sj d ON d.id = c.id_document
                    JOIN tm_spj e ON e.id = d.id_document_reff
                    JOIN tr_customer bb ON bb.id = a.id_customer
                    JOIN company dd ON dd.id = a.id_company
                    LEFT JOIN qc ON qc.i_sj_supplier = d.i_document AND qc.i_document_om = e.i_referensi_om
                    LEFT JOIN gudang ON gudang.i_sj_supplier = d.i_document AND gudang.i_document_om = e.i_referensi_om
                    LEFT JOIN packing ON packing.i_document_sj_kirim = d.i_document AND packing.i_document_om = e.i_referensi_om
                    LEFT JOIN qcset ON qcset.i_document_supplier = d.i_document AND qcset.i_document_om = e.i_referensi_om
                    WHERE a.i_status = '6'
                    AND d.i_status = '6'
                    AND e.i_status = '6'
                    AND a.d_document BETWEEN '$d_from' AND '$_dto'
                    AND bb.id_company_customer = $id_company
                    AND (qc.id IS NOT NULL OR gudang.id IS NOT NULL OR packing.id IS NOT NULL OR qcset.id IS NOT NULL)
                    group by 1,2,3,4,5,6
                    /* ERP PRODUKSI JASA */
            ) x
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(x.d_document, 'yyyymm'))
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('d_document', function ($row) {
            return date('d-m-Y', strtotime($row['d_document']));
        });

        $datatables->add('action', function ($row) use ($i_menu, $folder, $d_from, $_dto) {
            $no = $row['no'];
            $items = $row['items'];
            $i_document = $row['i_document'];
            $d_document = $row['d_document'];
            $i_pajak = $row['i_pajak'];
            $d_pajak = $row['d_pajak'];
            $d_receive = $row['d_receive'];
            $data_nota = [
                'i_document' => $i_document,
                'd_document' => $d_document,
                'i_pajak' => $i_pajak,
                'd_pajak' => $d_pajak,
                'd_receive' => $d_receive,
            ];
            $items = $row['items'];
            $id_closing = $row['id_closing'];
            $is_max_range_sj = $row['is_max_range_sj'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/proses_transfer/" . encrypt_url($items) . "/" . encrypt_url(json_encode($data_nota)) . "/$d_from/$_dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });

        $datatables->hide('items');
        $datatables->hide('i_pajak');
        $datatables->hide('d_pajak');
        $datatables->hide('d_receive');
        $datatables->hide('id_closing');
        $datatables->hide('is_max_range_sj');

        return $datatables->generate();
    }

    public function get_supplier($id_supplier)
    {
        $sql = "SELECT * FROM tr_supplier WHERE id=$id_supplier";
        return $this->db->query($sql);
    }

    /**@params Array
     * [
     *  id_document_ref integer,
     *  table_name string,
     * ]
     */
    public function get_data_ref($params = array())
    {
        $idcompany  = $this->session->userdata('id_company');

        $param_result = [];
        // merge the params
        foreach ($params as $item) {
            $table_name = $item['table_name'];
            $id_document_ref = $item['id_document_ref'];

            if (!isset($param_result[$table_name])) {
                $param_result[$table_name] = [
                    'id_document_ref' => (string)$id_document_ref,
                    'table_name' => $table_name,
                ];
            } else {
                $param_result[$table_name]['id_document_ref'] .= ',' . $id_document_ref;
            }
        }

        // Convert the associative array back to an indexed array
        $param_result = array_values($param_result);
        $query_table = [];
        foreach ($param_result as $param) {

            $id_document_ref = $param['id_document_ref'];
            switch (true) {

                case $param['table_name'] == 'tm_masuk_qc':
                    $sql = <<<SQL
                        SELECT a.i_document, a.d_document, /*b.i_keluar_jahit*/ a.i_document AS i_document_ref, b2.e_bagian_name, b3.name AS supplier_name, a.e_remark,
                            'tm_masuk_qc' AS table_name, a.id, g.id_supplier AS id_supplier,
                            ab.id AS id_product_base, ab.i_product_base, ab.e_product_basename, ac.e_color_name, ad.e_size_name, aa.n_quantity,
                            COALESCE(p.v_price, w.v_price, 0) v_price,
                            CASE
                                WHEN s.f_pkp = 't' THEN t.n_tax
                                ELSE 0
                            END AS n_tax, a.id AS id_document_ref, aa.id::text AS id_document_ref_item,
                            COALESCE(m.id, l1.id_makloon_company_penerima, o.id_type_makloon) AS id_type_makloon,
                            t.pengali, t.pembagi, a.i_sj_supplier, o.i_document AS i_document_om, o.id AS id_om
                        FROM tm_masuk_qc a
                        INNER JOIN tm_masuk_qc_item aa ON aa.id_document = a.id
                        INNER JOIN tr_product_base ab ON ab.id = aa.id_product
                        INNER JOIN tr_color ac ON ac.i_color = ab.i_color AND ac.id_company = ab.id_company
                        INNER JOIN tr_size ad ON ad.id = ab.id_size
                        INNER JOIN tm_keluar_jahit b ON b.id = a.id_reff
                        INNER JOIN tm_keluar_jahit_item ba ON ba.id_keluar_jahit = b.id AND ba.id_product = aa.id_product
                        INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
                        INNER JOIN public.company b3 ON b3.id = b2.id_company
                        LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
                        LEFT JOIN (
                            SELECT DISTINCT id_supplier, id_product_base, v_price, d_berlaku, COALESCE (d_akhir, current_date) AS d_akhir, a.d_entry
                            FROM tr_makloon_wip a
                            INNER JOIN tr_type_makloon b ON (b.id = a.id_type_makloon)
                            WHERE b.id_company = $idcompany AND b.f_jahit = TRUE AND a.i_status = '6'
                            ORDER BY id_supplier, id_product_base, d_berlaku DESC, d_entry DESC
                        ) w ON w.id_supplier = g.id_supplier AND w.id_product_base = ab.id AND b.d_keluar_jahit BETWEEN d_berlaku AND d_akhir
                        LEFT JOIN tr_supplier s ON s.id = g.id_supplier
                        LEFT JOIN tr_tax_amount t ON t.d_start <= b.d_keluar_jahit AND t.d_finish >= b.d_keluar_jahit
                        LEFT JOIN tr_type_makloon n ON n.id = b2.id_type_makloon_jasa
                        LEFT JOIN tr_type_makloon m ON m.id_company = a.id_company AND m.e_type_makloon_name = n.e_type_makloon_name
                        LEFT JOIN tm_order_makloon_barang_jadi o ON o.i_document = a.i_document_om AND o.id_company = a.id_company AND o.i_status = '6'
                        LEFT JOIN tm_order_makloon_barang_jadi_item p ON p.id_document = o.id AND p.id_product_base =  ab.id,
                        LATERAL (
                        /** dapatkan id makloon sesuai perusahan penerima */
                            SELECT (
                                SELECT c.id
                                FROM tr_type_makloon a
                                INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
                                INNER JOIN tr_type_makloon c ON c.id_type_makloon_base = b.id AND c.id_company = $this->id_company
                                WHERE a.id = o.id_type_makloon AND c.f_status = 't' ORDER BY c.id DESC LIMIT 1
                            ) AS id_makloon_company_penerima
                        ) l1
                        WHERE a.id IN ($id_document_ref)
                    SQL;
                    $query_table[] = $sql;
                    break;

                case $param['table_name'] == 'tm_masuk_makloon_packing':
                    $sql = <<<SQL
                        SELECT a.i_document, a.d_document, a.i_document AS i_document_ref, b.i_supplier AS e_bagian_name, b.e_supplier_name AS supplier_name, a.e_remark,
                            'tm_masuk_makloon_packing' AS table_name, a.id, b.id AS id_supplier,
                            ab.id AS id_product_base, ab.i_product_base, ab.e_product_basename, ac.e_color_name, ad.e_size_name, aa.n_quantity,
                            COALESCE(p.v_price, w.v_price, 0) v_price,
                            CASE
                                WHEN b.f_pkp = 't' THEN t.n_tax
                                ELSE 0
                            END AS n_tax, a.id AS id_document_ref, aa.id::text AS id_document_ref_item,
                            COALESCE(aaa.id_type_makloon, l1.id_makloon_company_penerima, o.id_type_makloon) AS id_type_makloon,
                            t.pengali, t.pembagi, a.i_document_supplier AS i_sj_supplier, o.i_document AS i_document_om, o.id AS id_om
                        FROM tm_masuk_makloon_packing a
                        INNER JOIN tm_masuk_makloon_packing_item aa ON aa.id_document = a.id
                        INNER JOIN tm_keluar_makloon_packing aaa ON aaa.id = aa.id_document_reff
                        INNER JOIN tr_product_base ab ON ab.id = aa.id_product
                        INNER JOIN tr_color ac ON ac.i_color = ab.i_color AND ac.id_company = ab.id_company
                        INNER JOIN tr_size ad ON ad.id = ab.id_size
                        INNER JOIN tr_supplier b ON b.id = a.id_supplier
                        LEFT JOIN (
                            SELECT DISTINCT a.id_type_makloon, id_supplier, id_product_base, v_price, d_berlaku, COALESCE (d_akhir, current_date) AS d_akhir, a.d_entry
                            FROM tr_makloon_wip a
                            INNER JOIN tr_type_makloon b ON (b.id = a.id_type_makloon)
                            WHERE b.id_company = $idcompany /*AND b.f_packing = TRUE*/ AND a.i_status = '6'
                            ORDER BY id_supplier, id_product_base, d_entry DESC
                        ) w ON w.id_supplier = b.id AND w.id_product_base = ab.id AND a.d_document BETWEEN d_berlaku AND d_akhir and aaa.id_type_makloon = w.id_type_makloon
                        LEFT JOIN tr_tax_amount t ON t.d_start <= a.d_document AND t.d_finish >= a.d_document
                        LEFT JOIN tm_order_makloon_barang_jadi o ON o.id_document_ref = aaa.id AND o.table_name = 'tm_keluar_makloon_packing' AND o.i_status = '6'
                        LEFT JOIN tm_order_makloon_barang_jadi_item p ON p.id_document = o.id AND p.id_product_base =  ab.id,
                        LATERAL (
                        /** dapatkan id makloon sesuai perusahan penerima */
                            SELECT (
                                SELECT c.id
                                FROM tr_type_makloon a
                                INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
                                INNER JOIN tr_type_makloon c ON c.id_type_makloon_base = b.id AND c.id_company = $this->id_company
                                WHERE a.id = o.id_type_makloon AND c.f_status = 't' ORDER BY c.id DESC LIMIT 1
                            ) AS id_makloon_company_penerima
                        ) l1
                        WHERE a.id IN ($id_document_ref)
                    SQL;
                    $query_table[] = $sql;
                    break;

                case $param['table_name'] == 'tm_masuk_gudang_jadi':
                    $sql = <<<SQL
                        SELECT a.i_document, a.d_document, a.i_document AS i_document_ref, b2.e_bagian_name, b3.name AS supplier_name, a.e_remark,
                            'tm_masuk_gudang_jadi' AS table_name, a.id, g.id_supplier AS id_supplier,
                            ab.id AS id_product_base, ab.i_product_base, ab.e_product_basename, ac.e_color_name, ad.e_size_name, aa.n_quantity,
                            COALESCE(p.v_price, w.v_price, 0) v_price,
                            CASE
                                WHEN s.f_pkp = 't' THEN t.n_tax
                                ELSE 0
                            END AS n_tax, a.id AS id_document_ref, aa.id::text AS id_document_ref_item,
                            COALESCE(m.id, l1.id_makloon_company_penerima, o.id_type_makloon) AS id_type_makloon,
                            t.pengali, t.pembagi, a.i_sj_supplier, o.i_document AS i_document_om, o.id AS id_om
                        FROM tm_masuk_gudang_jadi a
                        INNER JOIN tm_masuk_gudang_jadi_item aa ON aa.id_document = a.id
                        INNER JOIN tr_product_base ab ON ab.id = aa.id_product_base
                        INNER JOIN tr_color ac ON ac.i_color = ab.i_color AND ac.id_company = ab.id_company
                        INNER JOIN tr_size ad ON ad.id = ab.id_size
                        INNER JOIN tm_keluar_qc b ON b.id = a.id_document_reff
                        INNER JOIN tm_keluar_qc_item ba ON ba.id_keluar_qc = b.id AND ba.id_product = aa.id_product_base
                        INNER JOIN tr_bagian b2 ON b2.i_bagian = b.i_bagian AND b2.id_company = b.id_company
                        INNER JOIN public.company b3 ON b3.id = b2.id_company
                        LEFT JOIN tr_bagian_supplier g on g.id_bagian = b2.id AND g.id_company = a.id_company
                        LEFT JOIN tr_type_makloon n ON n.id = b2.id_type_makloon_jasa
                        LEFT JOIN tr_type_makloon m ON m.id_company = a.id_company AND m.e_type_makloon_name = n.e_type_makloon_name
                        LEFT JOIN (
                            SELECT DISTINCT id_supplier, id_product_base, id_type_makloon, v_price, d_berlaku, COALESCE (d_akhir, current_date) AS d_akhir, a.d_entry
                            FROM tr_makloon_wip a
                            INNER JOIN tr_type_makloon b ON (b.id = a.id_type_makloon)
                            WHERE b.id_company = $idcompany AND b.f_packing = TRUE AND a.i_status = '6'
                            ORDER BY id_supplier, id_product_base, id_type_makloon, d_berlaku DESC, d_entry DESC
                        ) w ON w.id_supplier = g.id_supplier AND w.id_product_base = ab.id AND b.d_keluar_qc BETWEEN d_berlaku AND d_akhir and w.id_type_makloon = m.id
                        LEFT JOIN tr_supplier s ON s.id = g.id_supplier
                        LEFT JOIN tr_tax_amount t ON t.d_start <= b.d_keluar_qc AND t.d_finish >= b.d_keluar_qc
                        LEFT JOIN tm_order_makloon_barang_jadi o ON (
                                o.id_document_ref = b.id
                                OR (
                                    o.i_document = a.i_document_om
                                    AND o.id_company = a.id_company
                                )
                        ) AND o.table_name = 'tm_keluar_qc' AND o.i_status = '6'
                        LEFT JOIN tm_order_makloon_barang_jadi_item p ON p.id_document = o.id AND p.id_product_base =  aa.id_product_base,
                        LATERAL (
                        /** dapatkan id makloon sesuai perusahan penerima */
                            SELECT (
                                SELECT c.id
                                FROM tr_type_makloon a
                                INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
                                INNER JOIN tr_type_makloon c ON c.id_type_makloon_base = b.id AND c.id_company = $this->id_company
                                WHERE a.id = o.id_type_makloon AND c.f_status = 't' ORDER BY c.id DESC LIMIT 1
                            ) AS id_makloon_company_penerima
                        ) l1
                        WHERE a.id IN ($id_document_ref) /*AND m.id = w.id_type_makloon*/
                    SQL;
                    $query_table[] = $sql;
                    break;

                case $param['table_name'] == 'tm_masuk_makloonqcset':
                    $sql = <<<SQL
                    select i_document, d_document, i_document_ref, i_supplier, e_supplier_name, e_remark,
                        table_name, id, id_supplier,
                        id_product_base, i_product_base, e_product_basename, e_color_name, e_size_name,
                        n_quantity,
                        v_price,
                        n_tax,
                        id_document_ref, id_document_ref_item,
                        id_type_makloon,
                        pengali, pembagi, i_sj_supplier, i_document_om, id_om
                    from (
                        WITH CTE AS (
                            SELECT DISTINCT
                                a.i_document, coalesce(a.d_supplier,a.d_document) AS d_document, a.i_document AS i_document_ref, d.i_supplier, d.e_supplier_name, a.e_remark,
                                'tm_masuk_makloonqcset' AS table_name, a.id, c.id_supplier,
                                g.id AS id_product_base, g.i_product_base, g.e_product_basename, h.e_color_name, i.e_size_name,
                                array_agg(b.n_quantity/b.n_qty_penyusun) n_quantity_array,
                                /*COALESCE(b.n_quantity_sj_kirim, b.n_quantity)AS n_quantity, */
                                COALESCE(p.v_price, j.v_price, 0) v_price,
                                CASE
                                    WHEN d.f_pkp = 't' THEN k.n_tax
                                    ELSE 0
                                END AS n_tax,
                                a.id AS id_document_ref, string_agg(b.id::text, ',') AS id_document_ref_item,
                                COALESCE(l.id, l1.id_makloon_company_penerima, o.id_type_makloon) AS id_type_makloon,
                                k.pengali, k.pembagi, a.i_document_supplier AS i_sj_supplier, o.i_document AS i_document_om, o.id AS id_om
                            FROM tm_masuk_makloonqcset a
                            INNER JOIN tm_masuk_makloonqcset_item b ON b.id_document = a.id
                            INNER JOIN tm_keluar_makloon_qcset_new c ON c.id = b.id_document_reff
                            INNER JOIN tr_bagian c2 ON c2.i_bagian = c.i_bagian AND c2.id_company = c.id_company
                            INNER JOIN public.company C3 ON C3.id = c2.id_company
                            INNER JOIN tr_supplier d ON d.id = c.id_supplier
                            INNER JOIN tm_panel_item e ON e.id = b.id_panel_item
                            INNER JOIN tr_product_wip f ON f.id = e.id_product_wip
                            INNER JOIN tr_product_base g ON g.id = f.id_product_base
                            INNER JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                            INNER JOIN tr_size i ON i.id = g.id_size
                            LEFT JOIN tr_type_makloon ii ON ii.id = a.id_type_makloon
                            LEFT JOIN tr_type_makloon iii ON iii.e_type_makloon_name = ii.e_type_makloon_name AND iii.id_company = a.id_company
                            LEFT JOIN (
                                    SELECT DISTINCT ON (id_supplier, id_type_makloon, id_product_base)
                                        id_supplier, id_type_makloon, id_product_base, v_price, d_berlaku,
                                        COALESCE(d_akhir, '9999-12-31') d_akhir,  d_entry
                                    FROM tr_makloon_wip
                                    WHERE i_status = '6'
                                    ORDER BY id_supplier, id_type_makloon, id_product_base ASC, d_berlaku DESC
                                ) j ON j.id_supplier = d.id AND j.id_product_base = g.id  AND c.d_document BETWEEN j.d_berlaku AND j.d_akhir
                                    AND j.id_type_makloon = iii.id
                            LEFT JOIN tr_tax_amount k ON k.d_start <= c.d_document AND k.d_finish >= c.d_document
                            LEFT JOIN tr_type_makloon l ON l.id = a.id_type_makloon
                            LEFT JOIN tm_order_makloon_barang_jadi o ON o.id_document_ref = c.id AND o.table_name = 'tm_keluar_makloon_qcset_new' AND o.i_status = '6'
                            LEFT JOIN tm_order_makloon_barang_jadi_item p ON p.id_document = o.id AND p.id_product_base =  g.id,
                            LATERAL (
                            /** dapatkan id makloon sesuai perusahan penerima */
                                SELECT (
                                    SELECT c.id
                                    FROM tr_type_makloon a
                                    INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
                                    INNER JOIN tr_type_makloon c ON c.id_type_makloon_base = b.id AND c.id_company = $this->id_company
                                    WHERE a.id = o.id_type_makloon AND c.f_status = 't' ORDER BY c.id DESC LIMIT 1
                                ) AS id_makloon_company_penerima
                            ) l1
                            WHERE a.id IN ($id_document_ref)
                            GROUP BY 1,2,3,4,5,6,7,8,9,10,
                                11,12,13,14,/*15,*/16,17,18,20,
                                21,22,23,24,25
                            HAVING (
                                SELECT SUM(val)
                                FROM unnest(array_agg(b.n_quantity / e.n_qty_penyusun)) AS val
                            ) > 0
                        ),
                        CTB AS (
                            SELECT a.*,
                                COALESCE(array_length(n_quantity_array, 1), 1) AS array_length,
                                sum(x) AS total_sum
                            FROM CTE a, unnest(n_quantity_array) AS x
                            GROUP BY 1,2,3,4,5,6,7,8,9,10,
                                11,12,13,14,15,16,17,18,19,20,
                                21,22,23, a.i_document_om, a.id_om
                        )
                        SELECT DISTINCT a.*, COALESCE(round(a.total_sum/a.array_length), 0) AS n_quantity
                        FROM CTB a
                    )x
                    SQL;
                    $query_table[] = $sql;
                    break;

                case $param['table_name'] == 'tm_masuk_qcset_new2':
                    $sql = <<<SQL
                    select i_document, d_document, i_document_ref, i_supplier, e_supplier_name, e_remark,
                        table_name, id, id_supplier,
                        id_product_base, i_product_base, e_product_basename, e_color_name, e_size_name,
                        n_quantity,
                        v_price,
                        n_tax,
                        id_document_ref, id_document_ref_item,
                        id_type_makloon,
                        pengali, pembagi, i_sj_supplier, i_document_om, id_om
                    from (
                        WITH CTE AS (
                            SELECT DISTINCT
                                a.i_document,
                                a.d_document,
                                c.i_document AS i_document_ref,
                                d.i_supplier,
                                d.e_supplier_name,
                                a.e_remark,
                                'tm_masuk_qcset_new2' AS table_name,
                                a.id,
                                c3.id_supplier,
                                g.id AS id_product_base,
                                g.i_product_base,
                                g.e_product_basename,
                                h.e_color_name,
                                i.e_size_name,
                                array_agg(b.n_quantity/b.n_quantity_penyusun) n_quantity_array,
                                COALESCE(j.v_price, 0) v_price,
                                CASE
                                    WHEN d.f_pkp = 't' THEN k.n_tax
                                    ELSE 0
                                END AS n_tax,
                                a.id AS id_document_ref,
                                string_agg(b.id::text, ',') AS id_document_ref_item,
                                l.id AS id_type_makloon,
                                k.pengali,
                                k.pembagi,
                                '' AS i_sj_supplier,
                                '' AS i_document_om, NULL AS id_om
                            FROM tm_masuk_qcset_new2 a
                            INNER JOIN tm_masuk_qcset_item_new2 b ON b.id_document = a.id
                            INNER JOIN tm_stb_cutting_new c ON c.id = a.id_document_reff
                            INNER JOIN tr_bagian c2 ON c2.i_bagian = c.i_bagian AND c2.id_company = c.id_company
                            INNER JOIN tr_bagian_supplier c3 ON c3.id_bagian = c2.id AND c3.id_company = a.id_company
                            LEFT JOIN tr_supplier d ON d.id = c3.id_supplier
                            INNER JOIN tm_panel_item e ON e.id = b.id_panel_item
                            INNER JOIN tr_product_wip f ON f.id = e.id_product_wip
                            INNER JOIN tr_product_base g ON g.id = f.id_product_base
                            INNER JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company
                            INNER JOIN tr_size i ON i.id = g.id_size
                            LEFT JOIN (
                                SELECT DISTINCT ON
                                    (id_supplier, id_type_makloon, id_product_base)
                                    id_supplier, id_type_makloon, id_product_base, v_price, d_berlaku,
                                    COALESCE(d_akhir, '9999-12-31') d_akhir,  d_entry
                                FROM tr_makloon_wip
                                WHERE i_status = '6'
                                ORDER BY id_supplier, id_type_makloon, id_product_base ASC, d_entry DESC
                                    ) j ON
                                j.id_supplier = d.id
                                AND j.id_product_base = g.id AND j.id_supplier = d.id  AND c.d_document BETWEEN j.d_berlaku AND j.d_akhir
                            LEFT JOIN tr_tax_amount k ON k.d_start <= c.d_document AND k.d_finish >= c.d_document
                            LEFT JOIN tr_type_makloon l ON l.id_company = a.id_company
                                AND l.f_cutting = 't' AND l.e_type_makloon_name ILIKE '%CUTTING%'
                            WHERE a.id IN ($id_document_ref)
                            GROUP BY 1,2,3,4,5,6,7,8,9,10,
                                11,12,13,14,/*15,*/16,17,18,/*19,*/20,
                                21,22,23
                            HAVING (
                                SELECT SUM(val)
                                FROM unnest(array_agg(b.n_quantity / b.n_quantity_penyusun)) AS val
                            ) > 0 /** hanya yg punya total quantity > 0 */
                        ),
                        CTB AS (
                                SELECT a.*,
                                    COALESCE(array_length(n_quantity_array, 1), 1) AS array_length,
                                    sum(x) AS total_sum
                                FROM CTE a, unnest(n_quantity_array) AS x
                                GROUP BY 1,2,3,4,5,6,7,8,9,10,
                                    11,12,13,14,15,16,17,18,19,20,
                                    21,22,23, a.i_document_om, a.id_om
                        )
                        SELECT DISTINCT a.*, COALESCE(round(a.total_sum/a.array_length), 0) AS n_quantity
                        FROM CTB a
                    ) x
                    SQL;

                    $query_table[] = $sql;
                    break;

                case $param['table_name'] == 'tm_sj_masuk_makloon_jasa':
                    $sql = <<<SQL
                        SELECT
                            a.i_document,
                            a.d_document,
                            a.i_document AS i_document_ref,
                            c2.e_bagian_name,
                            d.e_supplier_name,
                            a.e_remark,
                            'tm_sj_masuk_makloon_jasa' AS table_name,
                            a.id,
                            c.id_supplier,
                            b.id_product AS id_product_base,
                            b.i_product_jasa AS i_product_base,/*e.i_product_base,*/
                            b.e_product_jasa_name AS e_product_basename,/*e.e_product_basename,*/
                            /*'' AS e_color_name,*/ coalesce(ee.e_color_name, e.e_color_name) AS e_color_name,
                            /*'' AS e_size_name,*/coalesce(ee.e_size_name, e.e_size_name) AS e_size_name,
                            b.n_quantity,
                            COALESCE(p.v_price, 0) v_price,
                            CASE
                                WHEN d.f_pkp = 't' THEN k.n_tax
                                ELSE 0
                            END AS n_tax,
                            a.id AS id_document_ref,
                            cd.id::TEXT AS id_document_ref_item,
                            COALESCE(m.id, l1.id_makloon_company_penerima, o.id_type_makloon) AS id_type_makloon,
                            k.pengali,
                            k.pembagi,
                            a.i_document_supplier AS i_sj_supplier,
                            o.i_document AS i_document_om,
                            o.id AS id_om
                        FROM tm_sj_masuk_makloon_jasa a
                        INNER JOIN tm_sj_masuk_makloon_jasa_item b ON b.id_document = a.id
                        INNER JOIN tm_sj_keluar_makloon_jasa c ON c.id = a.id_document_reff
                        INNER JOIN tm_sj_keluar_makloon_jasa_item cd ON cd.id_document = c.id AND cd.id_product = b.id_product AND cd.e_table_name = b.e_table_name
                        INNER JOIN tr_bagian c2 ON c2.id = c.id_bagian_pembuat
                        INNER JOIN tr_supplier d ON d.id = c.id_supplier
                        LEFT JOIN (
                            SELECT a.id, a.i_product_base, a.e_product_basename, b.e_color_name, c.e_size_name, 'tr_product_base' AS e_table_name
                            FROM tr_product_base a
                            INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                            INNER JOIN tr_size c ON c.id = a.id_size
                        ) e ON e.id = b.id_product
                        LEFT JOIN (
                            SELECT a.id, a.i_material AS i_product_base, a.e_material_name AS e_product_basename, '' AS e_color_name, '' AS e_size_name, 'tr_material' AS e_table_name
                            FROM tr_material a
                            WHERE a.f_status = 't'
                        ) ee ON ee.id = b.id_product and ee.e_table_name = b.e_table_name
                        LEFT JOIN tr_tax_amount k ON k.d_start <= c.d_document AND k.d_finish >= c.d_document
                        LEFT JOIN tr_type_makloon m ON m.id_type_makloon_base = c.id_type_makloon AND m.id_company = c.id_company AND m.id = c.id_type_makloon
                        LEFT JOIN tm_order_makloon_barang_jadi o ON o.id_document_ref = c.id AND o.table_name = 'tm_sj_keluar_makloon_jasa'
                        LEFT JOIN tm_order_makloon_barang_jadi_item p ON p.id_document = o.id AND p.id_product_base = cd.id_product /* AND cd.e_table_name = 'tr_product_base' */,
                        LATERAL (
                            /** dapatkan id makloon sesuai perusahan penerima */
                                SELECT (
                                    SELECT c.id
                                    FROM tr_type_makloon a
                                    INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
                                    INNER JOIN tr_type_makloon c ON c.id_type_makloon_base = b.id AND c.id_company = $this->id_company
                                    WHERE a.id = o.id_type_makloon AND c.f_status = 't' ORDER BY c.id DESC LIMIT 1
                                ) AS id_makloon_company_penerima
                            ) l1
                        WHERE a.id IN ($id_document_ref)
                    SQL;
                    $query_table[] = $sql;
                    /* var_dump($sql);
                    die; */
                    break;

                default:
                    break;
            }
        }

        $joined_query_table = join("\nUNION ALL\n", $query_table);
        // var_dump($joined_query_table); die();

        $sql = <<<SQL
            SELECT DISTINCT *, k.id_closing FROM ($joined_query_table) x
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(x.d_document, 'yyyymm'))
        SQL;

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function generate_nomor_dokumen($date, $i_bagian)
    {
        $prefix = 'FP';

        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $e_periode = date('Y-m', strtotime($date));
        $where_tanggal = " AND to_char(a.d_document, 'yyyy-mm') = '$e_periode'";
        $ym = date('ym', strtotime($date));

        $sql = <<<SQL
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS cnt
            FROM $this->table_header a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
            INNER JOIN tr_type c ON	c.i_type = b.i_type
            INNER JOIN public.company d ON d.id = a.id_company
            WHERE a.i_bagian = '$i_bagian'
                AND a.id_company = '$this->id_company'
                $where_tanggal
                AND a.i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = (int) $query->row()->cnt + 1;
        $max = sprintf('%06d', $result);

        return "$prefix-$ym-$max";
    }

    public function insert_header(
        $i_bagian,
        $i_document,
        $d_document,
        $id_supplier,
        $i_pajak,
        $d_pajak,
        $i_faktur_supplier,
        $d_faktur_supplier,
        $d_terima_faktur,
        $d_jatuh_tempo,
        $e_remark,
        $v_total_dpp = 0,
        $v_total_ppn = 0,
        $v_total_bruto = 0,
        $v_total_diskon = 0,
        $v_total_netto = 0,
        $id_company,
        $n_digit_pembulatan = 2
    ) {
        $data = [
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_supplier' => $id_supplier,
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'i_faktur_supplier' => $i_faktur_supplier,
            'd_faktur_supplier' => $d_faktur_supplier,
            'd_terima_faktur' => $d_terima_faktur,
            'd_jatuh_tempo' => $d_jatuh_tempo,
            'e_remark' => $e_remark,
            'v_total_dpp' => $v_total_dpp,
            'v_total_ppn' => $v_total_ppn,
            'v_total_bruto' => $v_total_bruto,
            'v_total_diskon' => $v_total_diskon,
            'v_total_netto' => $v_total_netto,
            'v_sisa' => $v_total_netto,
            'id_company' => $id_company,
            'n_digit_pembulatan' => $n_digit_pembulatan,
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header(
        $id,
        $i_bagian,
        $i_document,
        $d_document,
        $id_supplier,
        $i_pajak,
        $d_pajak,
        $i_faktur_supplier,
        $d_faktur_supplier,
        $d_terima_faktur,
        $d_jatuh_tempo,
        $e_remark,
        $v_total_dpp = 0,
        $v_total_ppn = 0,
        $v_total_bruto = 0,
        $v_total_diskon = 0,
        $v_total_netto = 0,
        $id_company,
        $n_digit_pembulatan = 2
    ) {
        $data = [
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_supplier' => $id_supplier,
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'i_faktur_supplier' => $i_faktur_supplier,
            'd_faktur_supplier' => $d_faktur_supplier,
            'd_terima_faktur' => $d_terima_faktur,
            'd_jatuh_tempo' => $d_jatuh_tempo,
            'e_remark' => $e_remark,
            'v_total_dpp' => $v_total_dpp,
            'v_total_ppn' => $v_total_ppn,
            'v_total_bruto' => $v_total_bruto,
            'v_total_diskon' => $v_total_diskon,
            'v_total_netto' => $v_total_netto,
            'v_sisa' => $v_total_netto,
            'id_company' => $id_company,
            'i_status' => '1',
            'd_update' => date("Y-m-d H:i:s"),
            'n_digit_pembulatan' => $n_digit_pembulatan
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function delete_detail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_item);

        $this->db->where('id_document', $id);
        $this->db->delete($this->table_item_ref);
    }

    public function insert_detail(
        $insert_id,
        $id_document_ref,
        $id_document_ref_item,
        $table_name,
        $id_product_base,
        $n_quantity,
        $v_price_makloon = 0,
        $v_price_manual = 0,
        $v_dpp = 0,
        $v_ppn = 0,
        $n_diskon = 0,
        $v_diskon = 0,
        $v_total = 0,
        $v_pembulatan = 0,
        $e_remark,
        $n_tax = 0,
        $id_type_makloon,
        $id_om = null
    ) {

        $data = [
            'id_document' => $insert_id,
            'id_document_ref' => $id_document_ref,
            'id_document_ref_item' => $id_document_ref_item,
            'table_name' => $table_name,
            'id_product_base' => $id_product_base,
            'n_quantity' => $n_quantity,
            'v_price_makloon' => $v_price_makloon,
            'v_price_manual' => $v_price_manual,
            'v_dpp' => $v_dpp,
            'v_ppn' => $v_ppn,
            'n_diskon' => $n_diskon,
            'v_diskon' => $v_diskon,
            'v_total' => $v_total,
            'v_pembulatan' => $v_pembulatan,
            'e_remark' => $e_remark,
            'n_tax' => $n_tax,
            // 'id_type_makloon' => $id_type_makloon,
        ];

        if ($id_type_makloon != null) {
            $data['id_type_makloon'] = $id_type_makloon;
        }

        if ($id_om != null && (int) $id_om > 0) {
            $data['id_om'] = $id_om;
        }

        $this->db->insert($this->table_item, $data);
    }

    public function insert_detail_ref($id_document, $id_document_item, $id_document_item_ref, $id_om = null)
    {

        $data = [
            'id_document' => $id_document,
            'id_document_item' => $id_document_item,
            'id_document_item_ref' => $id_document_item_ref,
        ];

        if ($id_om != null && (int) $id_om > 0) {
            $data['id_om'] = $id_om;
        }

        $this->db->insert($this->table_item_ref, $data);
    }

    public function data_header($id)
    {
        $sql = <<<SQL
            SELECT a.*, b.i_supplier, b.e_supplier_name, b.f_pkp, b.n_supplier_toplength
            FROM $this->table_header a
            INNER JOIN tr_supplier b on b.id = a.id_supplier
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function data_detail($id)
    {
        $sql = <<<SQL
            WITH CTE AS (
                SELECT b.*,
                    COALESCE(j1.i_document, j2.i_document, j3.i_document, j4.i_document, j5.i_document, j6.i_document) AS i_document_ref,
                    COALESCE(j1.d_document, j2.d_document, j3.d_document, j4.d_document, j5.d_document, j6.d_document) AS d_document_ref,
                    COALESCE(j1.i_sj_supplier, j2.i_document_supplier, j3.i_sj_supplier, j4.i_document_supplier, j6.i_document_supplier) AS i_document_supplier,
                    g.i_document AS i_document_om,
                    x.i_product_base, x.e_product_basename, x.e_color_name, x.e_size_name,
                    a.id_supplier,
                    string_agg(f.id_document_item_ref::text, ',') AS id_document_ref_item_array
                FROM $this->table_header a
                INNER JOIN $this->table_item b ON b.id_document = a.id
                LEFT JOIN tm_masuk_qc j1 ON j1.id = b.id_document_ref AND b.table_name = 'tm_masuk_qc'
                LEFT JOIN tm_masuk_makloon_packing j2 ON j2.id = b.id_document_ref AND b.table_name = 'tm_masuk_makloon_packing'
                LEFT JOIN tm_masuk_gudang_jadi j3 ON j3.id = b.id_document_ref AND b.table_name = 'tm_masuk_gudang_jadi'
                LEFT JOIN tm_masuk_makloonqcset j4 ON j4.id = b.id_document_ref AND b.table_name = 'tm_masuk_makloonqcset'
                LEFT JOIN tm_masuk_qcset_new2 j5 ON j5.id = b.id_document_ref AND b.table_name = 'tm_masuk_qcset_new2'
                LEFT JOIN tm_sj_masuk_makloon_jasa j6 ON j6.id = b.id_document_ref AND b.table_name = 'tm_sj_masuk_makloon_jasa'
                LEFT JOIN (
                        SELECT c.id AS id_product_base, c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name, 'tr_product_base' AS e_table_name
                        FROM tr_product_base c
                        INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
                        INNER JOIN tr_size e ON	e.id = c.id_size
                        WHERE c.f_status = 't'
                        UNION ALL
                        SELECT a.id AS id_product_base, a.i_material AS i_product_base, a.e_material_name AS e_product_basename, '-' AS e_color_name, '-' AS e_size_name, 'tr_material' AS e_table_name
                        FROM tr_material a
                        WHERE a.f_status = 't'
                ) x ON x.id_product_base = b.id_product_base
                AND x.e_table_name = CASE
                WHEN b.table_name = 'tm_sj_masuk_makloon_jasa' AND j6.e_table_name = 'tm_order_makloon_barang_jadi' THEN 'tr_product_base'
                WHEN b.table_name = 'tm_sj_masuk_makloon_jasa' AND j6.e_table_name = 'tm_order_makloon_material' THEN 'tr_material'
                ELSE 'tr_product_base' END
                LEFT JOIN tm_faktur_makloon_barang_jadi_item_ref_pengesetan f ON f.id_document = a.id AND f.id_document_item = b.id
                LEFT JOIN tm_order_makloon_barang_jadi g ON g.id = b.id_om
                WHERE a.id = $id
                GROUP BY 1,2,3,4,5,6,7,8,9,10,
                11,12,13,14,15,16,17,18,19,20,
                21,22,23,24,25,26,27,28
            )
            SELECT
                a.id, id_document, id_document_ref, COALESCE (id_document_ref_item::text, id_document_ref_item_array::text) id_document_ref_item,
                table_name, id_product_base, n_quantity, v_price_makloon, v_price_manual, v_dpp, v_ppn, a.n_diskon, v_diskon, v_total, v_pembulatan,
                /*a.n_tax, */
                e_remark, id_type_makloon, i_document_ref, d_document_ref, i_document_supplier, i_document_om, i_product_base, e_product_basename, e_color_name, e_size_name, id_supplier,
                CASE
                    WHEN s.f_pkp = 't' THEN t.n_tax
                    ELSE 0
                END AS n_tax,
                t.pengali,
                t.pembagi
            FROM CTE a
            LEFT JOIN tr_tax_amount t ON t.d_start <= a.d_document_ref AND t.d_finish >= a.d_document_ref
            LEFT JOIN tr_supplier s ON s.id = a.id_supplier
        SQL;

        return $this->db->query($sql);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '9' || $istatus == '5') {
            // action batal atau hapus
            $this->db->where('id', $id);
            $this->db->update($this->table_header, ['i_status' => $istatus]);
        } else {
            if ($istatus == '3' || $istatus == '11') {
                $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from $this->table_header a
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
                    $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
                } else if ($istatus == '11') {

                    if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                        $data = array(
                            'i_status'  => $istatus,
                            'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                            'e_approve' => $this->username,
                            'd_approve' => date('Y-m-d'),
                        );
                    } else {
                        $data = array(
                            'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        );
                    }

                    $now = date('Y-m-d');
                    $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_notabtb');", FALSE);
                }
            } else {
                $data = array(
                    'i_status'  => $istatus,
                );
            }
            $this->db->where('id', $id);
            $this->db->update($this->table_header, $data);

            // last status = nunggu bayar
            if (@$data['i_status'] == '11') {
                $this->check_update_harga_material_supplier($id);
            }
        }
    }

    public function update_pajak($id, $i_pajak, $d_pajak, $i_faktur_supplier)
    {
        $data = [
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'i_faktur_supplier' => $i_faktur_supplier,
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    // tambah harga makloon wip jika kosong,
    // jika ada tambah dan update tgl berlaku
    public function check_update_harga_material_supplier($id)
    {
        //get all product price in document
        $sql = <<<SQL
            SELECT a.id_supplier, b.*
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON b.id_document = a.id
            WHERE a.id = $id
        SQL;

        $all_item = $this->db->query($sql);

        foreach (@$all_item->result() as $row) {

            $harga_makloon = (float) $row->v_price_makloon;
            $harga_manual = (float) $row->v_price_manual;

            if ($harga_makloon == $harga_manual) {
                continue;
            }

            $id_supplier = $row->id_supplier;
            $id_type_makloon = $row->id_type_makloon;
            $id_product_base = $row->id_product_base;
            $v_price = $row->v_price_manual;

            // insert baru
            $this->insert_harga_makloon_wip($id_supplier, $id_type_makloon, $id_product_base, $v_price);

            // update harga sebelumnya
            $d_berlaku = date('Y-m-d');
            $this->update_tanggal_berlaku_harga_lama($id_supplier, $id_type_makloon, $id_product_base, $d_berlaku);
        }
    }

    public function insert_harga_makloon_wip($id_supplier, $id_type_makloon, $id_product_base, $v_price)
    {
        $sql = <<<SQL
            INSERT INTO tr_makloon_wip (id_supplier, id_type_makloon, id_product_base, v_price, n_qty, d_berlaku, e_remark, i_status, d_entry, d_approve, i_approve_urutan)
            VALUES ($id_supplier, $id_type_makloon, $id_product_base, $v_price, 1, 'NOW()', 'System', '6', 'NOW()', 'NOW()', '2' )
            ON CONFLICT (id_supplier, id_type_makloon, id_product_base, d_berlaku) DO UPDATE SET v_price = EXCLUDED.v_price;
        SQL;

        return $this->db->query($sql);
    }

    public function update_tanggal_berlaku_harga_lama($id_supplier, $id_type_makloon, $id_product, $d_berlaku)
    {
        $sql = <<<SQL
            SELECT * FROM tr_makloon_wip
            WHERE id_supplier = $id_supplier AND id_type_makloon = $id_type_makloon AND id_product_base = $id_product AND d_berlaku < '$d_berlaku'
            ORDER BY d_berlaku DESC ;
        SQL;

        $all_harga_lama = $this->db->query($sql);

        $d_akhir = $d_berlaku;
        foreach ($all_harga_lama->result() as $row) {

            // update tanggal berkahir
            $sql = <<<SQL
                UPDATE tr_makloon_wip SET d_akhir = '$d_akhir' WHERE id = $row->id;
            SQL;
            $this->db->query($sql);

            $d_akhir = $row->d_berlaku;
        }
    }

    public function get_all_data_header($id_company = null)
    {
        $where_and = '';
        if ($id_company != null) {
            $where_and = " AND a.id_company = $id_company ";
        }

        $sql = <<<SQL
            SELECT *
            FROM tm_faktur_makloon_barang_jadi a
            WHERE id > 0
            $where_and;
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_data_item($id_header = null)
    {
        $where_and = '';
        if ($id_header != null) {
            $where_and = " AND a.id_document = $id_header";
        }

        $sql = <<<SQL
            SELECT * FROM tm_faktur_makloon_barang_jadi_item a
            WHERE a.id > 0
            $where_and;
        SQL;

        return $this->db->query($sql);
    }

    public function update_header_netto($id, $v_total_bruto, $v_total_dpp, $v_total_ppn, $v_total_netto)
    {
        $data = [
            'v_total_bruto' => $v_total_bruto,
            'v_total_dpp' => $v_total_dpp,
            'v_total_ppn' => $v_total_ppn,
            'v_total_netto' => $v_total_netto,
        ];

        $this->db->where('id', $id);
        $this->db->update('tm_faktur_makloon_barang_jadi', $data);
    }

    public function get_list_harga_makloon_aktif($id_supplier, $id_type_makloon, $id_product_base, $d_document)
    {
        $sql = <<<SQL
            SELECT DISTINCT ON (v_price)
                v_price, d_berlaku, d_akhir, id_supplier, id_type_makloon, id_product_base, n_qty, e_remark, i_product_supplier, e_table_name, id_product_price_makloon
            FROM tr_makloon_wip
            WHERE id_supplier = $id_supplier AND id_type_makloon=$id_type_makloon
            AND id_product_base = $id_product_base
            AND d_berlaku >= '$d_document'
            AND i_status = '6'
            ORDER BY v_price, d_berlaku DESC
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_supplier()
    {
        $sql = <<<SQL
                SELECT i_supplier, e_supplier_name, f_pkp, i_type_pajak, n_supplier_toplength, jenis_pembelian
                FROM tr_supplier WHERE id_company = $this->id_company AND f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_product()
    {
        $where_and = '';
        if (!$this->is_company_jasa()) {
            $where_and = " AND a.id_company = $this->id_company ";
        }

        $sql = <<<SQL
                SELECT i_product_base, e_product_basename, e_color_name, e_size_name, a.i_satuan_code, e_satuan_name
                FROM tr_product_base a
                INNER JOIN tr_color b on b.i_color = a.i_color AND b.id_company = a.id_company
                INNER JOIN tr_size c on c.id = a.id_size AND c.f_status = 't'
                INNER JOIN tr_satuan d on d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_bagian_produksi()
    {
        $sql = <<<SQL
                SELECT i_bagian, e_bagian_name, c.e_type_name, b.e_lokasi_name
                FROM tr_bagian a
                LEFT JOIN tr_lokasi b ON b.i_lokasi = a.i_lokasi AND b.id_company = a.id_company
                LEFT JOIN tr_type c ON c.i_type = a.i_type
                LEFT JOIN public.company d ON d.id = a.id_company
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
                    AND c.i_type IN (
                        '$this->I_TYPE_PENGESETAN', '$this->I_TYPE_PENGADAAN', '$this->I_TYPE_FINISHING', '$this->I_TYPE_PACKING',
                        (CASE WHEN d.e_jenis_company = '$this->COMPANY_JASA' THEN '$this->I_TYPE_GUDANG_JASA' ELSE '' END)
                    )
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function default_i_bagian_upload()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_AP' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function default_i_bagian_ap()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_AP' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_makloon()
    {
        $sql = <<<SQL
            SELECT replace(upper(a.e_type_makloon_name), 'MAKLOON ', '') e_type_makloon_name,
                upper(b.e_nama_jasa) e_nama_jasa, a.id AS id_type_makloon
            FROM tr_type_makloon a
            INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
            WHERE a.id_company = $this->id_company
                AND a.f_status = 't'
            ORDER BY 1, 2
        SQL;

        return $this->db->query($sql);
    }

    public function data_duplicate_check($params = [])
    {
        /** distinct sum using PHP */
        $params_new = [];
        foreach ($params as $param) {
            $product = $param['i_product_base'] . $param['e_color_name'] . $param['e_size_name'];
            $unique = $param['i_faktur_supplier'] . $param['i_sj_supplier'] . $param['i_bagian_produksi'] . $param['i_supplier'] . $product;

            if (isset($params_new[$unique])) {
                $params_new[$unique]['n_quantity'] += $param['n_quantity'];
                $params_new[$unique]['v_discount'] += $param['v_discount'];
                $params_new[$unique]['v_total'] += $param['v_total'];
                $params_new[$unique]['v_dpp'] += $param['v_dpp'];
                $params_new[$unique]['v_ppn'] += $param['v_ppn'];
            } else {
                $params_new[$unique] = $param;
            }
        }
        /** distinct sum using PHP */

        $_data_upload = [];
        foreach ($params_new as $param) {
            $product = $param['i_product_base'] . $param['e_color_name'] . $param['e_size_name'];
            $string_json = json_encode($param);
            $_sql = "('{$param['i_faktur_supplier']}','{$param['i_sj_supplier']}','{$param['i_bagian_produksi']}','{$param['i_supplier']}','{$product}','{$string_json}')";
            $_data_upload[] = $_sql;
        }
        $_data_upload = join(",", $_data_upload);

        $sql = <<<SQL
            WITH CTE (i_faktur_supplier, i_sj_supplier, i_bagian_produksi, i_supplier, product, string_json)
            AS (
                VALUES $_data_upload
            )
            , QUERY AS (
                SELECT DISTINCT a.i_faktur_supplier, c.i_product_base, d.e_color_name, e.e_size_name, concat (c.i_product_base, d.e_color_name, e.e_size_name) AS product, a.id
                FROM tm_faktur_makloon_barang_jadi a
                INNER JOIN tm_faktur_makloon_barang_jadi_item b ON b.id_document = a.id
                INNER JOIN tr_product_base c ON c.id = b.id_product_base
                INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
                INNER JOIN tr_size e ON e.id = c.id_size
                WHERE a.i_status NOT IN ('5', '9') AND a.id_company = $this->id_company
                ORDER BY a.i_faktur_supplier, c.i_product_base, d.e_color_name, e.e_size_name DESC
            )
            SELECT DISTINCT ON (i_faktur_supplier, i_sj_supplier, i_bagian_produksi, i_supplier, product)
                a.*, b.id
            FROM CTE a
            LEFT JOIN QUERY b ON b.i_faktur_supplier = a.i_faktur_supplier
                AND b.product = a.product
        SQL;

        return $this->db->query($sql);
    }

    public function is_company_jasa()
    {
        $sql = <<<SQL
            SELECT e_jenis_company FROM public.company WHERE id = $this->id_company
        SQL;

        $query = $this->db->query($sql);
        if (@$query->num_rows() >= 1 && $query->row()->e_jenis_company == $this->COMPANY_JASA) {
            return true;
        }
        return false;
    }

    public function simpan_upload($params = [])
    {
        $keys_data_upload = array_keys($params[0]);
        $keys_data_upload = join(",", $keys_data_upload);

        $values_data_upload = [];
        foreach ($params as $key => $param) {
            $__value = "('" . join("','", array_values($param)) . "')";
            $values_data_upload[] = $__value;
        }
        $values_data_upload = join(",", $values_data_upload);

        $sql_alter_sequence = <<<SQL
            SELECT setval('produksi.tm_faktur_makloon_barang_jadi_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_faktur_makloon_barang_jadi), 1), false);
        SQL;
        $this->db->query($sql_alter_sequence);

        $where_and = "AND a.id_company = $this->id_company";
        if ($this->is_company_jasa()) {
            $where_and = "";
        }
        /* INSERT QUERY */
        $sql = <<<SQL
            WITH DATA_UPLOAD ($keys_data_upload) AS (VALUES $values_data_upload)
            , INSERT_HEADER AS (
                INSERT INTO produksi.tm_faktur_makloon_barang_jadi (
                    i_document,  d_document, i_pajak, d_pajak, i_bagian, id_supplier,
                    i_status, e_approve, d_approve, i_faktur_supplier, d_faktur_supplier, d_terima_faktur, d_jatuh_tempo,
                    v_total_dpp, v_total_ppn, v_total_diskon, v_total_bruto, v_total_netto, v_sisa, e_remark,
                    f_status_lunas, i_approve_urutan, d_entry, id_company, n_digit_pembulatan
                )
                SELECT
                    concat(
                            l1.updated,
                            LPAD(
                                (ROW_NUMBER() OVER(PARTITION BY to_char(d_sj_supplier::date, 'YYYY-MM') ORDER BY d_sj_supplier) + l0.max)::TEXT
                                , 6, '0'
                            )
                    ) AS i_document, d_sj_supplier::date AS d_document, NULL AS i_pajak, NULL AS d_pajak, i_bagian_ap AS i_bagian, b.id AS id_supplier,
                    '6' AS i_status, 'migrasi' AS e_approve, now() AS d_approve, i_faktur_supplier AS i_faktur_supplier, d_sj_supplier::date AS d_faktur_supplier,
                    d_sj_supplier::date AS d_terima_faktur, d_sj_supplier::date + INTERVAL '30 days' d_jatuh_tempo,
                    0 AS v_total_dpp, 0 AS v_total_ppn, 0 AS v_total_diskon, 0 AS v_total_bruto, 0as v_total_netto, 0 AS v_sisa,
                    concat (a.i_faktur_supplier, a.i_sj_supplier, a.i_bagian_produksi, a.i_supplier) AS e_remark,
                    FALSE AS f_status_lunas, 1 AS i_approve_urutan, now() AS d_entry, $this->id_company AS id_company, 0 AS n_digit_pembulatan
                FROM (
                    SELECT DISTINCT ON (i_faktur_supplier, i_sj_supplier, i_bagian_produksi, i_supplier) *
                    FROM DATA_UPLOAD
                ) a
                LEFT JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = $this->id_company,
                LATERAL (
                        SELECT COALESCE(max(substring(i_document, 9, 6))::int4, 1)::int4 AS max
                        FROM tm_faktur_makloon_barang_jadi
                        WHERE to_char (d_document, 'YYMM') >= to_char(a.d_sj_supplier::date, 'YYMM')
                        AND i_status <> '5'
                        AND id_company = $this->id_company
                        AND i_bagian = ''
                        AND substring(i_document, 1, 2) = 'FP'
                ) AS l0,
                LATERAL (
                        SELECT (
                            concat('FP-', to_char(d_sj_supplier::date, 'YYMM'), '-')
                        ) updated
                ) AS l1
                ORDER BY i_faktur_supplier, i_sj_supplier, i_bagian_produksi, a.i_supplier ASC
                RETURNING *
        )
        , INSERT_ITEM AS (
            INSERT INTO produksi.tm_faktur_makloon_barang_jadi_item (
                id_document, id_document_ref, id_document_ref_item, table_name, id_product_base,
                n_quantity, v_price_makloon, v_price_manual,
                v_dpp, v_ppn, n_diskon, v_diskon, v_total, v_pembulatan, n_tax,
                e_remark, id_type_makloon, id_om
            )
            SELECT
                d.id AS id_document, NULL AS id_document_ref, NULL AS id_document_ref_item,
                NULL AS table_name, b.id AS id_product_base,
                a.n_quantity::numeric AS n_quantity, v_price_exclude::numeric v_price_makloon, v_price_exclude::numeric AS v_price_manual,
                v_dpp::numeric, v_ppn::numeric AS v_ppn, 0 AS n_diskon, v_discount::numeric AS v_diskon, v_total::numeric, 0 as v_pembulatan, 11 AS n_tax,
                'generated' AS e_remark, c.id_type_makloon AS id_type_makloon, c.id AS id_om
            FROM DATA_UPLOAD a
            LEFT JOIN (
                SELECT DISTINCT ON (i_product_base, e_color_name, e_size_name)
                    i_product_base, e_color_name, e_size_name, concat(i_product_base, e_color_name, e_size_name) as product, a.id
                FROM tr_product_base a
                INNER JOIN tr_color b on b.i_color = a.i_color AND b.id_company = a.id_company
                INNER JOIN tr_size c ON c.id = a.id_size
                WHERE a.f_status = 't' $where_and
            ) b ON b.product = concat(a.i_product_base, a.e_color_name, a.e_size_name)
            LEFT JOIN tm_order_makloon_barang_jadi c ON c.id_company = $this->id_company AND c.i_document = a.i_document_om AND c.i_status = '6'
            INNER JOIN INSERT_HEADER d ON d.e_remark = concat(a.i_faktur_supplier, a.i_sj_supplier, a.i_bagian_produksi, a.i_supplier)
            RETURNING *
        )
        SELECT * FROM INSERT_ITEM
        /* , UPDATE_HEADER AS (
            UPDATE tm_faktur_makloon_barang_jadi a
            SET v_total_dpp = x.v_total_dpp, v_total_ppn = x.v_total_ppn,
                v_total_diskon = x.v_total_diskon, v_total_bruto = x.v_total_bruto,
                v_total_netto = x.v_total_netto, v_sisa = x.v_total_netto
            FROM (
                SELECT b.id_document, sum(b.v_dpp) v_total_dpp, sum(v_ppn) v_total_ppn, sum(v_diskon) v_total_diskon, sum(n_quantity * v_price_manual) v_total_bruto,
                    sum(b.v_dpp) + sum(v_ppn) v_total_netto
                FROM INSERT_HEADER a
                INNER JOIN INSERT_ITEM b ON b.id_document = a.id
                WHERE a.id_company = $this->id_company AND a.e_approve = 'migrasi'
                GROUP BY 1
            ) x
            WHERE x.id_document = a.id
            RETURNING *
        )
        SELECT * FROM UPDATE_HEADER */
        SQL;

        return $this->db->query($sql);
    }

    public function update_upload_header()
    {
        $sql = <<<SQL
            UPDATE tm_faktur_makloon_barang_jadi a
            SET v_total_dpp = x.v_total_dpp, v_total_ppn = x.v_total_ppn,
                v_total_diskon = x.v_total_diskon, v_total_bruto = x.v_total_bruto,
                v_total_netto = x.v_total_netto, v_sisa = x.v_total_netto
            FROM (
                SELECT b.id_document, sum(b.v_dpp) v_total_dpp, sum(v_ppn) v_total_ppn, sum(v_diskon) v_total_diskon, sum(n_quantity * v_price_manual) v_total_bruto,
                    sum(b.v_dpp) + sum(v_ppn) v_total_netto
                FROM tm_faktur_makloon_barang_jadi a
                INNER JOIN tm_faktur_makloon_barang_jadi_item b ON b.id_document = a.id
                WHERE a.id_company = $this->id_company AND a.e_approve = 'migrasi' AND a.d_entry::date = NOW()::date
                GROUP BY 1
            ) x
            WHERE x.id_document = a.id
        SQL;

        return $this->db->query($sql);
    }
}

/* End of file Mmaster.php */
