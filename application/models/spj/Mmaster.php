<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPB  ----------*/
    public function data($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        $datatables = new Datatables(new CodeigniterAdapter);
        /* optimasi query */
        $sql = <<<SQL
        SELECT a.id as no, a.id, a.id_customer, a.i_document, a.d_document, b.e_customer_name, a.i_referensi_om, a.i_referensi_sj, a.d_referensi_om,
            upper(c.e_type_makloon_name) AS e_type_makloon_name, a.v_netto,
            string_agg(sj.i_document, ', ') AS i_document_sj,
            string_agg(to_char(sj.d_document, 'dd-mm-YYYY')::TEXT, ', ') AS d_document_sj,
            s.e_status_name, s.label_color,
            l.i_level, l.e_level_name, td.i_departement, td.e_departement_name, a.i_status, k.id_closing,
            '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom, '$dto' AS dto
        FROM tm_spj a
        INNER JOIN tr_customer b ON (b.id = a.id_customer)
        INNER JOIN tr_type_makloon_base c ON (c.id = a.id_type_makloon)
        INNER JOIN tr_status_document s ON (s.i_status = a.i_status)
        LEFT JOIN tm_sj sj ON (sj.id_document_reff = a.id AND sj.e_table_name = 'tm_spj' AND sj.i_status in ('1','2','3','6'))
        LEFT JOIN public.tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
        LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
        LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
        LEFT JOIN public.tm_menu g ON (g.i_menu = '$i_menu')
        LEFT JOIN (
            SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
            FROM tm_closing a
            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
            WHERE a.id_company = '$this->id_company' and b.f_open_closing = 'f'
        ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
        WHERE a.i_status <> '5' AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.id_bagian IN (
            SELECT b.id
            FROM tr_departement_cover a
            INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            WHERE i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
        )
        GROUP BY 1,2,3,4,5,6,7,8,9,10,
        11,/*12,13,*/14,15,16,17,18,19,20,
        21,22,23,24,25
        ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC
        SQL;
        $datatables->query($sql, FALSE);
        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('e_type_makloon_name', function ($data) {
            return '<span class="label label-inverse" style="border-radius: 4px;">' . $data['e_type_makloon_name'] . '</span>';
        });

        $datatables->edit('v_netto', function ($data) {
            return "Rp. " . number_format($data['v_netto']);
        });

        $datatables->add('action', function ($data) {
            $current_date = date('Y-m-d');
            $id = trim($data['id']);
            $i_menu = $data['i_menu'];
            $d_document = $data['d_document'];
            $new_date = date('Y-m-d', strtotime('+3 days', strtotime($d_document)));
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing = $data['id_closing'];
            $valid_date = ($new_date >= $current_date) ? 't' : 'f';
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success fa-2x mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 1)) {
                    if ($i_status == '1') {
                        $data .= "<a href=\"#\" title='Send Dokumen' onclick='statuschange(\"$folder\",\"$id\",\"2\",\"$dfrom\",\"$dto\"); return false;'><i class='fa fa-paper-plane-o text-primary fa-2x mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 1)) {
                    if ($i_status == '2') {
                        $data .= "<a href=\"#\" title='Tarik Dokumen' onclick='statuschange(\"$folder\",\"$id\",\"1\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-reload text-warning fa-2x mr-3'></i></a>";
                    }
                }

                /* if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x mr-3'></i></a>";
                    }
                } */

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if ($i_level == $this->level || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-2x mr-3'></i></a>";
                    }
                }


                if (check_role($i_menu, 4) && ($i_status == '1') && $valid_date == 't') {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-close text-danger fa-2x mr-3'></i></a>";
                }


                if ($i_status == '6' && check_role($i_menu, 5)) {
                    $data .= "<a href=\"#\" title='Print OM' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-danger fa-2x mr-2'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_customer');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }
    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement
            FROM tr_bagian a
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND a.i_type = '24' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company'
            ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }



    public function customer_list()
    {
        return $this->db->query(
            "SELECT id, i_customer, e_customer_name
            FROM tr_customer
            WHERE id_company = $this->company AND f_status = 't' AND id_company_customer IS NOT NULL
            ORDER BY e_customer_name"
        );
    }

    /*----------  DAFTAR DATA TRANSFER OP  ----------*/

    public function data_referensi($folder, $i_menu, $dfrom, $dto, $icustomer)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));

        if ($icustomer != 'ALL') {
            $where = "AND b.id = '$icustomer'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH cte AS (
                SELECT row_number() over (order by a.d_document, a.i_document) AS i, * FROM (
                    SELECT a.id, a.i_document, a.d_document, i_document_sj, a.d_document AS d_document_sj, upper(n.e_type_makloon_name) AS e_type_makloon_name, b.e_customer_name,
                    b.n_customer_toplength, a.v_total_bruto AS v_om_customer, v_om AS v_om,
                    CASE
                        WHEN v_om ISNULL THEN 'Belum Ada Harga di Master Unit'
                        WHEN v_om IS NOT NULL AND v_om <> a.v_total_bruto THEN 'Nilai OM Tidak Sesuai'
                        WHEN v_om = a.v_total_bruto THEN 'Nilai OM Sesuai'
                        ELSE 'Data Tidak Valid'
                    END AS status, 'tm_order_makloon_barang_jadi' AS table_name
                    FROM tm_order_makloon_barang_jadi a
                    INNER JOIN tr_customer b ON (b.id_company_customer = a.id_company)
                    INNER JOIN tr_supplier ss ON (ss.id = a.id_supplier AND ss.id_company_erp = '$this->id_company')
                    INNER JOIN tr_type_makloon m ON (m.id = a.id_type_makloon)
                    INNER JOIN tr_type_makloon_base n ON (n.id = m.id_type_makloon_base)
                    LEFT JOIN (
                        SELECT a.id_document, sum(a.n_quantity * d.v_price) AS v_om
                        FROM tm_order_makloon_barang_jadi_item a
                        INNER JOIN tm_order_makloon_barang_jadi b ON (b.id = a.id_document)
                        INNER JOIN tr_customer c ON (c.id_company_customer = b.id_company)
                        INNER JOIN tr_type_makloon t ON (t.id = b.id_type_makloon)
                        INNER JOIN tr_type_makloon_base m ON (m.id = t.id_type_makloon_base)
                        LEFT JOIN tr_product_price_makloon d ON (d.id_company = $this->id_company AND d.id_product_base = a.id_product_base AND c.id = d.id_customer AND m.id = d.id_type_makloon_base AND b.d_document BETWEEN d.d_berlaku AND COALESCE (d.d_akhir, current_date) AND d.f_status = TRUE AND d.table_name = 'tr_product_base'  AND d.i_status = '6')
                        WHERE b.d_document BETWEEN '$dfrom' AND '$dto' AND b.i_status = '6'
                        GROUP BY 1
                    ) c ON (c.id_document = a.id)
                    LEFT JOIN tm_spj s ON (s.i_status IN ('1','2','3','6') AND s.id_company = $this->id_company
                        /* AND (a.i_document_sj = s.i_referensi_sj OR a.i_document = s.i_referensi_om)*/
                        AND s.id_referensi_makloon = a.id AND s.e_table_name = 'tm_order_makloon_barang_jadi'
                    )
                    WHERE a.i_status = '6' AND a.d_document BETWEEN '$dfrom' AND '$dto' AND b.id_company = $this->id_company AND s.id ISNULL  $where
                    UNION ALL
                    SELECT a.id, a.i_document, a.d_document, i_document_sj, a.d_document AS d_document_sj, upper(n.e_type_makloon_name) AS e_type_makloon_name, b.e_customer_name,
                    b.n_customer_toplength, a.v_total_bruto AS v_om_customer, v_om AS v_om,
                    CASE
                        WHEN v_om ISNULL THEN 'Belum Ada Harga di Master Unit'
                        WHEN v_om IS NOT NULL AND v_om <> a.v_total_bruto THEN 'Nilai OM Tidak Sesuai'
                        WHEN v_om = a.v_total_bruto THEN 'Nilai OM Sesuai'
                        ELSE 'Data Tidak Valid'
                    END AS status, 'tm_order_makloon_material' AS table_name
                    FROM tm_order_makloon_material a
                    INNER JOIN tr_customer b ON (b.id_company_customer = a.id_company)
                    INNER JOIN tr_supplier ss ON (ss.id = a.id_supplier AND ss.id_company_erp = '$this->id_company')
                    INNER JOIN tr_type_makloon m ON (m.id = a.id_type_makloon)
                    INNER JOIN tr_type_makloon_base n ON (n.id = m.id_type_makloon_base)
                    LEFT JOIN (
                        SELECT a.id_document, sum(a.n_quantity * d.v_price) AS v_om
                        FROM tm_order_makloon_material_item a
                        INNER JOIN tm_order_makloon_material b ON (b.id = a.id_document)
                        INNER JOIN tr_customer c ON (c.id_company_customer = b.id_company)
                        INNER JOIN tr_type_makloon t ON (t.id = b.id_type_makloon)
                        INNER JOIN tr_type_makloon_base m ON (m.id = t.id_type_makloon_base)
                        LEFT JOIN tr_product_price_makloon d ON (d.id_company = $this->id_company AND d.id_product_base = a.id_material AND c.id = d.id_customer AND m.id = d.id_type_makloon_base AND b.d_document BETWEEN d.d_berlaku AND COALESCE (d.d_akhir, current_date) AND d.f_status = TRUE AND d.table_name = 'tr_material'  AND d.i_status = '6')
                        WHERE b.d_document BETWEEN '$dfrom' AND '$dto' AND b.i_status = '6'
                        GROUP BY 1
                    ) c ON (c.id_document = a.id)
                    LEFT JOIN tm_spj s ON (s.i_status IN ('1','2','3','6') AND s.id_company = $this->id_company
                        /* AND (a.i_document_sj = s.i_referensi_sj OR a.i_document = s.i_referensi_om) */
                        AND s.id_referensi_makloon = a.id AND s.e_table_name = 'tm_order_makloon_material'
                    )
                    WHERE a.i_status = '6' AND a.d_document BETWEEN '$dfrom' AND '$dto' AND b.id_company = $this->id_company AND s.id ISNULL  $where
                    ORDER BY 3,2
                ) a
            )
            SELECT i, id, i_document, d_document, i_document_sj, d_document_sj, '' AS d_receive, e_type_makloon_name, e_customer_name, n_customer_toplength, v_om_customer, v_om, status,
            (select count(i) as jml from cte) as jml, table_name
            FROM cte
        "
        );

        $datatables->edit('v_om_customer', function ($data) {
            return "Rp. " . number_format($data['v_om_customer']);
        });

        $datatables->edit('v_om', function ($data) {
            return "Rp. " . number_format($data['v_om']);
        });

        $datatables->edit('e_type_makloon_name', function ($data) {
            return '<span class="label label-inverse" style="border-radius: 4px;">' . $data['e_type_makloon_name'] . '</span>';
        });

        $datatables->edit('d_receive', function ($data) {
            $d_om = $data['d_document'];
            $id   = "'" . $data["id"] . '|' . $data['table_name'] . "'";
            $i = $data['i'];
            return '<input type="date" onchange="get_date(' . $id . ', ' . $i . ',$(this).val());" id="dateFilter_' . $i . '" max="' . date('Y-m-d') . '" min="' . $d_om . '" placeholder="Filter date" value="' . date('Y-m-d') . '">';
        });

        $datatables->edit('status', function ($data) {
            $status = $data['status'];
            if ($status == 'Nilai OM Sesuai') {
                $warna  = 'success';
            } else {
                $warna  = 'danger';
            }
            return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
        });

        $datatables->add('action', function ($data) {
            $i              = $data["i"];
            $id             = $data["id"] . '|' . $data['table_name'] . '|' . date('Y-m-d');
            $jml            = $data["jml"];
            $status         = $data['status'];
            $idx            = "'" . $data["id"] . '|' . $data['table_name'] . "'";
            $data           = '<div class="action-wrapper">';
            $data .= '<a href="#" title="Detail" onclick="Show_Modal(' . $idx . ');"><i class="ti-eye text-success fa-2x mr-3"></i></a>';
            if ($status == 'Nilai OM Sesuai') {
                $data .= "<label class='custom-control custom-checkbox' style='zoom:1.3;'>
                    <input type='checkbox' id='chk$i' name='chk$i' data-i='$i' data-id='$id' class='custom-control-input cekbok'>
                    <span class='custom-control-indicator'></span>
                    <span class='custom-control-description'></span>
                    <input id='id$i' name='id$i' value='$id' type='hidden'>
                    <input id='jml' name='jml' value='$jml' type='hidden'>";
            }
            $data .= '</div>';
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('jml');
        $datatables->hide('table_name');
        return $datatables->generate();
    }

    public function save_transfer_makloon($idx)
    {
        $explode = explode('|', $idx);
        $id = $explode[0];
        $table_name = $explode[1];
        $d_receive = $explode[2];

        /** 20260619 tambahkan username approve ketika transfer order */
        if ($table_name == 'tm_order_makloon_barang_jadi') {
            return $this->db->query(
                "WITH insert_header AS (
                    INSERT INTO produksi.tm_spj
                    (id_company, id_bagian, id_customer, id_type_makloon, id_referensi_makloon, e_table_name,
                    i_document, d_document, i_referensi_om, i_referensi_sj, d_referensi_om, e_jenis,
                    v_bruto, v_discount, v_dpp, v_dpp_lain, n_ppn, v_ppn, v_netto, i_status,
                    e_approve, d_approve
                    )
                    SELECT $this->id_company AS id_company, (SELECT id FROM tr_bagian WHERE i_type = '24' AND id_company = $this->id_company) AS id_bagian,
                    d.id AS id_customer, c.id AS id_type_makloon, a.id AS id_referensi_makloon, 'tm_order_makloon_barang_jadi' AS table_name,
                    'SPJ-'|| TO_CHAR('$d_receive'::date, 'YYMM') || '-' || LPAD(CAST((coalesce(x.last_number,0)) + ROW_NUMBER() OVER (PARTITION BY TO_CHAR('$d_receive'::date, 'YYYY') ORDER BY a.d_document, a.i_document) AS TEXT), 6, '0') AS i_document,
                    '$d_receive'::date AS d_document, a.i_document, a.i_document_sj, a.d_document, 'Transfer' AS e_jenis,
                    v_total_bruto, v_total_diskon, v_total_dpp, v_total_dpp_lain, coalesce(z.n_tax, 11) AS n_ppn, v_total_ppn, v_total_netto, '2',
                    '$this->username', 'NOW()'
                    FROM tm_order_makloon_barang_jadi a
                    INNER JOIN tr_type_makloon b ON (b.id = a.id_type_makloon)
                    INNER JOIN tr_type_makloon_base c ON (c.id = b.id_type_makloon_base)
                    INNER JOIN tr_customer d ON (d.id_company_customer = a.id_company AND d.id_company = $this->id_company)
                    LEFT JOIN (
                        SELECT id_company, max(RIGHT(i_document, 6)::int) AS last_number
                        FROM tm_spj a
                        WHERE id_company = $this->id_company AND i_status <> '5'
                        AND to_char(d_document, 'yyyy') = to_char('$d_receive'::date, 'yyyy')
                        GROUP BY 1
                    ) x ON (x.id_company = $this->id_company)
                    LEFT JOIN public.tr_tax_amount z ON ('$d_receive'::date BETWEEN z.d_start AND z.d_finish AND z.f_active = TRUE)
                    WHERE a.id IN ($id) AND a.i_status = '6' AND a.id NOT IN (SELECT id_referensi_makloon FROM tm_spj WHERE id_referensi_makloon IN ($id) AND e_table_name = 'tm_order_makloon_barang_jadi' AND i_status IN ('1','2','3','6') AND id_company = $this->id_company)
                    RETURNING id
                ),
                INSERT_ITEM AS (
                    INSERT INTO produksi.tm_spj_item
                    (id_document, id_product, e_table_name, i_product_jasa,
                    e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark,
                    v_price, v_total, n_diskon1, n_diskon2, n_diskon3, n_diskon4, v_diskon1, v_diskon2, v_diskon3, v_diskon4, v_diskon_tambahan, v_diskon_total, v_dpp, v_dpp_lain, v_ppn, v_netto)
                    SELECT (SELECT id FROM insert_header) AS id_document, a.id_product_base, 'tr_product_base' AS e_table_name, upper(trim(concat(e.i_product_base,d.i_kode_jasa))) AS i_product_jasa,
                    upper(trim(concat(d.e_nama_jasa,' ',e.e_product_basename))) AS e_product_jasa_name, f.id AS id_satuan, a.n_quantity, a.n_quantity, a.e_remark,
                    a.v_price, a.v_total, a.n_diskon_1, a.n_diskon_2, a.n_diskon_3, 0 AS n_diskon_4, a.v_diskon_1, a.v_diskon_2, a.v_diskon_3, 0 AS v_diskon_4, 0 AS v_diskon_tambahan, a.v_diskon_total, a.v_dpp, a.v_dpp_new, a.v_ppn, a.v_netto
                    FROM tm_order_makloon_barang_jadi_item a
                    INNER JOIN tm_order_makloon_barang_jadi b ON (b.id = a.id_document)
                    INNER JOIN tr_type_makloon c ON (c.id = b.id_type_makloon)
                    INNER JOIN tr_type_makloon_base d ON (d.id = c.id_type_makloon_base)
                    INNER JOIN tr_product_base e ON (e.id = a.id_product_base)
                    INNER JOIN tr_satuan f ON (f.i_satuan_code = e.i_satuan_code AND e.id_company = f.id_company)
                    WHERE a.id_document = '$id' AND a.id_document NOT IN (SELECT id_referensi_makloon FROM tm_spj WHERE id_referensi_makloon IN ($id) AND e_table_name = 'tm_order_makloon_barang_jadi' AND i_status IN ('1','2','3','6') AND id_company = $this->id_company)
                    ORDER BY a.id
                    RETURNING id_document
                ),
                INSERT_APPROVAL AS (
                    INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database)
                    VALUES ('$this->i_menu','$this->i_level',(SELECT DISTINCT id_document FROM INSERT_ITEM),'$this->username','NOW()','tm_spj')
                    RETURNING *
                )
                SELECT * FROM INSERT_APPROVAL
                "
            );
        } else {
            return $this->db->query(
                "WITH insert_header AS (
                    INSERT INTO produksi.tm_spj
                    (id_company, id_bagian, id_customer, id_type_makloon, id_referensi_makloon, e_table_name,
                    i_document, d_document, i_referensi_om, i_referensi_sj, d_referensi_om, e_jenis,
                    v_bruto, v_discount, v_dpp, v_dpp_lain, n_ppn, v_ppn, v_netto, i_status,
                    e_approve, d_approve
                    )
                    SELECT $this->id_company AS id_company, (SELECT id FROM tr_bagian WHERE i_type = '24' AND id_company = $this->id_company) AS id_bagian,
                    d.id AS id_customer, c.id AS id_type_makloon, a.id AS id_referensi_makloon, 'tm_order_makloon_material' AS table_name,
                    'SPJ-'|| TO_CHAR('$d_receive'::date, 'YYMM') || '-' || LPAD(CAST((coalesce(x.last_number,0)) + ROW_NUMBER() OVER (PARTITION BY TO_CHAR('$d_receive'::date, 'YYYY') ORDER BY a.d_document, a.i_document) AS TEXT), 6, '0') AS i_document,
                    '$d_receive'::date AS d_document, a.i_document, a.i_document_sj, a.d_document, 'Transfer' AS e_jenis,
                    v_total_bruto, v_total_diskon, v_total_dpp, v_total_dpp_lain, coalesce(z.n_tax, 11) AS n_ppn, v_total_ppn, v_total_netto, '6',
                    '$this->username', 'NOW()'
                    FROM tm_order_makloon_material a
                    INNER JOIN tr_type_makloon b ON (b.id = a.id_type_makloon)
                    INNER JOIN tr_type_makloon_base c ON (c.id = b.id_type_makloon_base)
                    INNER JOIN tr_customer d ON (d.id_company_customer = a.id_company AND d.id_company = $this->id_company)
                    LEFT JOIN (
                        SELECT id_company, max(RIGHT(i_document, 6)::int) AS last_number
                        FROM tm_spj a
                        WHERE id_company = $this->id_company AND i_status <> '5'
                        AND to_char(d_document, 'yyyy') = to_char('$d_receive'::date, 'yyyy')
                        GROUP BY 1
                    ) x ON (x.id_company = $this->id_company)
                    LEFT JOIN public.tr_tax_amount z ON ('$d_receive'::date BETWEEN z.d_start AND z.d_finish AND z.f_active = TRUE)
                    WHERE a.id IN ($id) AND a.i_status = '6' AND a.id NOT IN (SELECT id_referensi_makloon FROM tm_spj WHERE id_referensi_makloon IN ($id) AND e_table_name = 'tm_order_makloon_material' AND i_status IN ('1','2','3','6') AND id_company = $this->id_company)
                    RETURNING id
                ),
                INSERT_ITEM AS (
                    INSERT INTO produksi.tm_spj_item
                    (id_document, id_product, e_table_name, i_product_jasa,
                    e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark,
                    v_price, v_total, n_diskon1, n_diskon2, n_diskon3, n_diskon4, v_diskon1, v_diskon2, v_diskon3, v_diskon4, v_diskon_tambahan, v_diskon_total, v_dpp, v_dpp_lain, v_ppn, v_netto)
                    SELECT (SELECT id FROM insert_header) AS id_document, a.id_material, 'tr_material' AS e_table_name, upper(trim(concat(e.i_material,d.i_kode_jasa))) AS i_product_jasa,
                    upper(trim(concat(d.e_nama_jasa,' ',e.e_material_name))) AS e_product_jasa_name, f.id AS id_satuan, a.n_quantity, a.n_quantity, a.e_remark,
                    a.v_price, a.v_total, a.n_diskon_1, a.n_diskon_2, a.n_diskon_3, 0 AS n_diskon_4, a.v_diskon_1, a.v_diskon_2, a.v_diskon_3, 0 AS v_diskon_4, 0 AS v_diskon_tambahan, a.v_diskon_total, a.v_dpp, a.v_dpp_new, a.v_ppn, a.v_netto
                    FROM tm_order_makloon_material_item a
                    INNER JOIN tm_order_makloon_material b ON (b.id = a.id_document)
                    INNER JOIN tr_type_makloon c ON (c.id = b.id_type_makloon)
                    INNER JOIN tr_type_makloon_base d ON (d.id = c.id_type_makloon_base)
                    INNER JOIN tr_material e ON (e.id = a.id_material)
                    INNER JOIN tr_satuan f ON (f.i_satuan_code = e.i_satuan_code AND e.id_company = f.id_company)
                    WHERE a.id_document = '$id' AND a.id_document NOT IN (SELECT id_referensi_makloon FROM tm_spj WHERE id_referensi_makloon IN ($id) AND e_table_name = 'tm_order_makloon_material' AND i_status IN ('1','2','3','6') AND id_company = $this->id_company)
                    ORDER BY a.id
                    RETURNING id_document
                ),
                INSERT_APPROVAL AS (
                    INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database)
                    VALUES ('$this->i_menu','$this->i_level',(SELECT DISTINCT id_document FROM INSERT_ITEM),'$this->username','NOW()','tm_spj')
                    RETURNING *
                )
                SELECT * FROM INSERT_APPROVAL
                "
            );
        }
    }

    public function get_data_header_om($id, $table_name)
    {
        if ($table_name == 'tm_order_makloon_barang_jadi') {
            return $this->db->query(
                "SELECT d.e_customer_name, a.i_document, a.d_document, coalesce(a.i_document_sj,'-') AS i_document_sj, a.v_total_bruto
                FROM tm_order_makloon_barang_jadi a
                INNER JOIN tr_customer d ON (d.id_company_customer = a.id_company AND d.id_company = $this->id_company)
                WHERE a.id = '$id'"
            );
        } else {
            return $this->db->query(
                "SELECT d.e_customer_name, a.i_document, a.d_document, coalesce(a.i_document_sj,'-') AS i_document_sj, a.v_total_bruto
                FROM tm_order_makloon_material a
                INNER JOIN tr_customer d ON (d.id_company_customer = a.id_company AND d.id_company = $this->id_company)
                WHERE a.id = '$id'"
            );
        }
    }

    public function get_data_detail_om($id, $table_name)
    {
        if ($table_name == 'tm_order_makloon_barang_jadi') {
            return $this->db->query(
                "SELECT a.n_quantity, a.v_price, a.v_total, upper(trim(concat(b.i_product_base,n.i_kode_jasa))) AS i_product_jasa, upper(trim(concat(n.e_nama_jasa,' ',b.e_product_basename))) AS e_product_jasa_name,
                c.e_color_name, s.e_size_name, coalesce(z.v_price,0) AS v_price_unit, coalesce(z.v_price,0) * a.n_quantity AS v_om, case when coalesce(z.v_price,0) <> a.v_price then 'Harga Tidak Seseuai' else 'Harga Sesuai' end as status
                FROM tm_order_makloon_barang_jadi_item a
                INNER JOIN tm_order_makloon_barang_jadi d ON (d.id = a.id_document)
                INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
                INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                LEFT JOIN tr_size s ON (s.id = b.id_size)
                INNER JOIN tr_type_makloon m ON (m.id = d.id_type_makloon)
                INNER JOIN tr_type_makloon_base n ON (n.id = m.id_type_makloon_base)
                INNER JOIN tr_customer dd ON (dd.id_company_customer = d.id_company AND dd.id_company = $this->id_company)
                LEFT JOIN tr_product_price_makloon z ON (z.id_company = $this->id_company AND z.id_product_base = a.id_product_base AND dd.id = z.id_customer AND n.id = z.id_type_makloon_base AND d.d_document BETWEEN z.d_berlaku AND COALESCE (z.d_akhir, current_date) AND z.f_status = TRUE AND z.table_name = 'tr_product_base' AND z.i_status = '6')
                WHERE a.id_document = '$id'
                ORDER BY a.id"
            );
        } else {
            return $this->db->query(
                "SELECT a.n_quantity, a.v_price, a.v_total, upper(trim(concat(b.i_material,n.i_kode_jasa))) AS i_product_jasa, upper(trim(concat(n.e_nama_jasa,' ',b.e_material_name))) AS e_product_jasa_name,
                '-' AS e_color_name, '-' AS e_size_name, coalesce(z.v_price,0) AS v_price_unit, coalesce(z.v_price,0) * a.n_quantity AS v_om, case when coalesce(z.v_price,0) <> a.v_price then 'Harga Tidak Seseuai' else 'Harga Sesuai' end as status
                FROM tm_order_makloon_material_item a
                INNER JOIN tm_order_makloon_material d ON (d.id = a.id_document)
                INNER JOIN tr_material b ON (b.id = a.id_material)
                INNER JOIN tr_type_makloon m ON (m.id = d.id_type_makloon)
                INNER JOIN tr_type_makloon_base n ON (n.id = m.id_type_makloon_base)
                INNER JOIN tr_customer dd ON (dd.id_company_customer = d.id_company AND dd.id_company = $this->id_company)
                LEFT JOIN tr_product_price_makloon z ON (z.id_company = $this->id_company AND z.id_product_base = a.id_material AND dd.id = z.id_customer AND n.id = z.id_type_makloon_base AND d.d_document BETWEEN z.d_berlaku AND COALESCE (z.d_akhir, current_date) AND z.f_status = TRUE AND z.table_name = 'tr_material' AND z.i_status = '6')
                WHERE a.id_document = '$id'
                ORDER BY a.id"
            );
        }
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    /* public function runningnumber($thbl, $tahun, $ibagian, $idcustomer)
    {
        $kode = 'SPJ';
        $sql = $this->db->query(
            "SELECT max(right(i_document, 6)) AS max
                FROM tm_spj
                WHERE to_char (d_document, 'yyyy') = '$tahun'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'"
        );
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
        }
    } */

    /*----------  RUNNING ID SPBD  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_spj');
        return $this->db->get()->row()->id + 1;
    }


    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query(
            "SELECT a.*, b.e_bagian_name, c.e_type_makloon_name, r.e_customer_name
            FROM tm_spj a
            INNER JOIN tr_bagian b ON (b.id = a.id_bagian)
            INNER JOIN tr_type_makloon_base c ON (c.id = a.id_type_makloon)
            INNER JOIN tr_customer r ON (r.id = a.id_customer)
            WHERE a.id = '$id'"
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id)
    {
        return $this->db->query(
            "SELECT a.*, coalesce(c.e_color_name,' - ') AS e_color_name, coalesce(s.e_size_name,' - ') AS e_size_remark, coalesce(sj.n_quantity,0) AS n_quantity_sj
            FROM tm_spj_item a
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            LEFT JOIN (
                SELECT a.id_document_reff, a.id_product, sum(n_quantity) AS n_quantity
                FROM tm_sj_item a
                INNER JOIN tm_sj b ON (b.id = a.id_document)
                WHERE b.e_table_name = 'tm_spj' AND b.i_status IN ('1','2','3','6') AND a.id_document_reff = '$id'
                GROUP BY 1,2
                ORDER BY 1,2
            ) sj ON (sj.id_document_reff = a.id_document AND a.id_product = sj.id_product)
            WHERE id_document = '$id' ORDER BY id"
        );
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
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_spj a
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
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->username,
                        'd_approve' => date('Y-m-d H:i:s'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_spj');", FALSE);
            }
        } else {
            $data = [
                "i_status" => $istatus,
            ];
        }
        $this->db->where("id", $id);
        $this->db->update("tm_spj", $data);

        /*
        status Batal dokumen maka: OM Batal, SJ Keluar Batal
        status Reject dokumen maka: OM Revisi Dokumen, SJ Keluar Revisi Dokumen
        n_revisi di SJ keluar +1 & n_revisi di OM +1
        */
        if ($istatus == '4' || $istatus == '9') {
            $status_update = $istatus; // batal
            if ($istatus == '4') {
                $status_update = '17'; // revisi dokumen
            }
            /** update SPJ, OM, SJ */
            $this->update_referensi_all($id, $status_update);
        }
    }


    private function update_referensi_all($id, $istatus)
    {
        $table_spj_om = $this->db->query("SELECT id_referensi_makloon as id_om, e_table_name as e_table_om FROM tm_spj WHERE id = $id")->row();
        $table_sj = $this->db->query("SELECT table_name as e_table_sj, id_document_ref as id_sj from $table_spj_om->e_table_om where id = $table_spj_om->id_om")->row();
        $sql_update = <<<SQL
            with update_dok_om as (
                UPDATE produksi.$table_spj_om->e_table_om SET i_status = CASE WHEN '$istatus' = '9' THEN '9' ELSE '1' END, i_approve_urutan = '1', e_remark = CASE WHEN '$istatus' = '9' THEN 'Dibatalkan dari produksi' ELSE 'Revisi Dokumen dari Unit' END, n_revisi = n_revisi + 1 WHERE id IN ($table_spj_om->id_om)
            )
            UPDATE produksi.$table_sj->e_table_sj SET i_status = '$istatus', i_approve_urutan = '1', e_remark = concat(e_remark, CASE WHEN '$istatus' = '9' THEN 'Dibatalkan dari produksi' ELSE 'Revisi Dokumen dari Unit' END), n_revisi = n_revisi + 1 WHERE id IN ($table_sj->id_sj)
        SQL;
        $this->db->query($sql_update);
    }

    public function get_data_om($id)
    {
        $sql = <<<SQL
            SELECT a.id_referensi_makloon, a.e_table_name FROM tm_spj a WHERE a.id = $id;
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
                                FROM tm_spj a
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = a.id_company
                                WHERE a.id_referensi_makloon = $id_om AND a.e_table_name = 'tm_order_makloon_barang_jadi'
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
                                FROM tm_spj a
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = a.id_company
                                WHERE a.id_referensi_makloon = $id_om AND a.e_table_name = 'tm_order_makloon_material'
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

    public function get_company_customer($id_om, $e_table_name)
    {
        $sql = <<<SQL
            SELECT b.*
            FROM tm_spj a
            LEFT JOIN tm_order_makloon_barang_jadi c ON c.id = a.id_referensi_makloon AND a.e_table_name = 'tm_order_makloon_barang_jadi'
            LEFT JOIN tm_order_makloon_material d ON d.id = a.id_referensi_makloon AND a.e_table_name = 'tm_order_makloon_material'
            INNER JOIN public.company b ON b.id = coalesce(c.id_company, d.id_company)
            WHERE a.id_referensi_makloon = $id_om AND a.e_table_name = '$e_table_name';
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
