<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->id_company;

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
        } else {
            $dfrom = date('Y-m-01');
            $dto   = date('Y-m-d');
        }

        /* $cek = $this->db->query("
            SELECT
                bagian_pembuat as i_bagian
            FROM
                tm_btb
            WHERE
                i_status <> '5'
                $where
                AND bagian_pembuat IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'                        
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')
        ", FALSE);
        if ($this->session->userdata('i_departement') == '4' || $this->session->userdata('i_departement') == '1' || $this->session->userdata('i_departement') == '2') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.bagian_pembuat = '$i_bagian' ";
            } else {
                $bagian = "AND a.bagian_pembuat IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'                        
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("WITH cte AS (
                SELECT
                    DISTINCT
                    0 AS no,
                    a.id,
                    i_btb,
                    to_char(d_btb, 'dd-mm-yyyy') AS d_btb,
                    initcap(ab.e_bagian_name) AS e_bagian_name,
                    i_sj_supplier,
                    i_pp,
                    to_char(d_pp, 'dd-mm-yyyy') AS d_pp,
                    i_op,
                    to_char(d_op, 'dd-mm-yyyy') AS d_op,
                    COALESCE (s.e_supplier_name, a.e_supplier_name) e_supplier_name,
                    a.e_remark,
                    a.i_status,
                    e_status_name,
                    a.id_company,
                    label_color,
                    g.i_level,
                    l.e_level_name,
                    p.e_departement_name,
                    k.id_closing,
                    a.f_cetak_btb_barcode,
                    '$i_menu' AS i_menu,
                    '$folder' AS folder,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto
                FROM
                    tm_btb a
                INNER JOIN tr_bagian ab ON (ab.i_bagian = a.i_bagian AND a.id_company = ab.id_company)
                LEFT JOIN tm_btb_item b ON
                    (b.id_btb = a.id)
                LEFT JOIN tm_opbb_item d ON
                    (d.id_op = b.id_op and b.i_material = d.i_material)
                LEFT JOIN tm_opbb c ON
                    (c.id = d.id_op)
                LEFT JOIN tm_pp e ON
                    (e.id = d.id_pp)
                LEFT JOIN tr_status_document f ON
                    (f.i_status = a.i_status)
                LEFT JOIN tr_menu_approve g ON (a.i_approve_urutan = g.n_urut AND g.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l ON (g.i_level = l.i_level)
			    left join public.tr_departement p on (p.i_departement = g.i_departement)
                LEFT JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_btb, 'yyyymm'))
                WHERE
                    a.i_status <> '5'
                AND
                    a.id_company = '$idcompany'
                    AND d_btb BETWEEN '$dfrom' AND '$dto'
                    AND a.bagian_pembuat IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->i_departement'                        
                        AND id_company = '$this->id_company'
                        AND username = '$this->username')
                ORDER BY 
                    a.id DESC
            )
            select no, id, i_btb, d_btb, e_bagian_name, i_sj_supplier, string_agg(i_pp || ' (' || d_pp || ') ', ', ') as i_pp, i_op, d_op,
            e_supplier_name, e_remark, i_status, e_status_name, id_company, label_color, i_menu, folder, dfrom, dto, i_level, e_level_name, e_departement_name, id_closing, f_cetak_btb_barcode
            from cte
            group by  no, id, i_btb, d_btb, e_bagian_name, i_sj_supplier, i_op, d_op,
            e_supplier_name, e_remark, i_status, e_status_name, id_company, label_color, i_menu, folder, dfrom, dto, i_level, e_level_name, e_departement_name, e_bagian_name, id_closing, f_cetak_btb_barcode
            order by CASE WHEN i_status='2' THEN 0 ELSE 1 END, id desc
        ", FALSE);

        /* $datatables->edit('e_status_name', function ($data) {
            return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status_name'].'</span>';
        }); */

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $departemen = ($data['e_departement_name'] == null) ? $data['e_bagian_name'] : $data['e_departement_name'];
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $departemen;
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id      = trim($data['id']);
            $i_menu  = $data['i_menu'];
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];
            $folder  = $data['folder'];
            $dfrom   = $data['dfrom'];
            $dto     = $data['dto'];
            $id_closing     = $data['id_closing'];
            $f_print = $data['f_cetak_btb_barcode'];

            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 5) && $i_status == '6') {
                    // $data .= "<a href=\"#\" title='Print Harga' onclick='printx(\"$iop\",\"$idpp\",\"$idop\",\"#main\"); return false;'><i class='ti-printer mr-3'></i></a>";
                    $data .= "<a href=\"#\" title='Print BTB' onclick='printnonharga(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-success mr-3'></i></a>";
                }

                if (check_role($i_menu, 5) && $i_status != '9') {
                    // $data .= "<a href=\"#\" title='Print Harga' onclick='printx(\"$iop\",\"$idpp\",\"$idop\",\"#main\"); return false;'><i class='ti-printer mr-3'></i></a>";
                    $data .= "<a href=\"#\" title='Print STB' onclick='printstb(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-info mr-3'></i></a>";
                }

                if (check_role($i_menu, 5) && $f_print == 'f') {
                    $data .= "<a href=\"#\" title='Tandai Sudah Dicetak BTB Barcode' onclick='status(\"$id\",\"$folder\"); return false;'><i class='ti-check text-info fa-lg mr-3'></i></a>";
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 3) && ($i_status != '1' && $i_status != '7' && $i_status != '9')) {
                    $data .= "<a href=\"#\" title='Edit SJ Supplier' onclick='show(\"$folder/cform/edit_sj/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg text-primary mr-3'></i></a>";
                }


                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger mr-3'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('id_company');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('id_closing');
        $datatables->hide('f_cetak_btb_barcode');

        return $datatables->generate();
    }

    function dataop($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and d_op BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and = "and d_pp BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and = "";
        }

        $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_pp
            WHERE
                i_status <> '5'
                $and
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')
                AND id_company = '" . $this->session->userdata('id_company') . "'
        ", FALSE);
        if ($this->session->userdata('i_departement') == '4' || $this->session->userdata('i_departement') == '1' || $this->session->userdata('i_departement') == '2') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";
            }
        }

        /** filter user cover */
        $where_bagian_cover = "AND d.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH CTE AS (
                    SELECT
                        DISTINCT 
                        0 AS no,
                        a.id,
                        b.id_pp,
                        i_op,
                        to_char(d_op, 'dd-mm-yyyy') AS d_op,
                        e_bagian_name,
                        s.e_supplier_name,
                        STRING_AGG(DISTINCT 
                            kode_fix, ', ' ORDER BY kode_fix ASC
                        ) AS i_material_supplier,					
                        STRING_AGG(DISTINCT 
                            '<span hidden>'||kode_fix||'</span>'||m.e_material_name || ' ~ <b>Sisa OP : ' || n_quantity - COALESCE(qty_btb, 0) || '</b>', '| '
                            ORDER BY '<span hidden>'||kode_fix||'</span>'||m.e_material_name || ' ~ <b>Sisa OP : ' || n_quantity - COALESCE(qty_btb, 0) || '</b>' ASC
                        ) AS e_material_name,
                        sum(n_quantity) AS qty,
                        sum(n_quantity-COALESCE(qty_btb,0)) AS sisa,
                        a.e_remark,
                        k.id_closing,
                        '$i_menu' AS i_menu,
                        '$folder' AS folder,
                        '$dfrom' AS dfrom,
                        '$dto' AS dto                
                    FROM
                        tm_opbb a
                    INNER JOIN tm_opbb_item b ON
                        (b.id_op = a.id)
                    INNER JOIN tm_pp d ON d.id = b.id_pp
                    INNER JOIN tr_bagian c ON
                        (c.i_bagian = d.i_bagian AND d.id_company = c.id_company)
                    LEFT JOIN tr_material m ON (m.id_company = b.id_company AND m.i_material = b.i_material)
                    LEFT JOIN (
                            SELECT 
                                id_pp,
                                id_op,
                                i_material, 
                                a.id_company,
                                sum(n_quantity)AS qty_btb
                            FROM tm_btb_item a
                            INNER JOIN tm_btb b ON (a.id_btb = b.id)
                            WHERE a.id_company = '$this->id_company' AND b.i_status IN ('1', '2', '3', '6')
                            GROUP BY 1,2,3,4
                    ) op ON (op.i_material = b.i_material AND b.id_op = op.id_op AND op.id_company = b.id_company AND op.id_pp = b.id_pp)
                    LEFT JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$this->i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_op, 'yyyymm')),
                    LATERAL (
                        SELECT CASE WHEN LENGTH(b.i_material_supplier) > 1 THEN b.i_material_supplier ELSE b.i_material END AS kode_fix
                    ) l
                    WHERE
                        a.i_status = '6'
                        AND a.f_op_close = 'f'
                        AND (b.n_quantity - COALESCE(qty_btb, 0)) > 0
                        AND a.f_op_close = 'f'
                        AND a.id_company = '$this->id_company'
                        /* AND a.d_deliv::date > now()::date */ /** batas pemenuhan */
                        $where $where_bagian_cover
                    GROUP BY 
                        2,3,4,5,6,a.e_remark, s.e_supplier_name,k.id_closing
                    ORDER BY 
                        3 DESC
            ) SELECT no, id, id_pp, i_op, d_op, e_bagian_name, e_supplier_name, i_material_supplier, e_material_name, qty, sisa, e_remark, i_menu, folder, dfrom, dto, id_closing
             FROM CTE
             WHERE sisa > 0
        ",
            FALSE
        );

        $datatables->edit('i_material_supplier', function ($data) {
            $kode_material = preg_replace('/(.+?),(.+?),(.+?),(.+?),(.+?),/', '$1,$2,$3,$4,$5<br>', $data['i_material_supplier']);
            return '<span>' . str_replace(",", "<br>", $kode_material) . '</span>';
        });

        $datatables->edit('e_material_name', function ($data) {
            $nama = str_replace("|", "<br>", $data['e_material_name']);
            return "<span>$nama</span>";
        });

        $datatables->add('action', function ($data) {
            $id      = trim($data['id']);
            $id_pp = trim($data['id_pp']);
            $i_menu  = $data['i_menu'];
            $folder  = $data['folder'];
            $dfrom   = $data['dfrom'];
            $dto     = $data['dto'];
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambah/$id/$id_pp/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_pp');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    function dataoptransfer($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and = "and d_pp BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and = "";
        }

        $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_pp
            WHERE
                i_status <> '5'
                $and
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')
                AND id_company = '" . $this->session->userdata('id_company') . "'
        ", FALSE);
        if ($this->session->userdata('i_departement') == '4' || $this->session->userdata('i_departement') == '1' || $this->session->userdata('i_departement') == '2') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";
            }
        }

        /** filter user cover */
        $where_bagian_cover = "AND ff.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH btb AS (
                SELECT DISTINCT a.id, b.id_op, a.i_bagian, a.i_sj_supplier, b.i_material
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                INNER JOIN tr_supplier c ON (c.i_supplier = a.i_supplier AND a.id_company = c.id_company)
                WHERE a.i_status IN ('1','2','3','6') AND a.id_company = $this->id_company
                ORDER BY 1,2
            )
            SELECT DISTINCT 0 AS no, ff.i_bagian, g.e_bagian_name, COALESCE(a.i_document_new, a.i_document) AS i_document, a.d_document, ab.i_referensi AS i_op, e.d_op, string_agg(distinct ff.i_pp, ', ') as i_pp, d.name AS e_supplier_name,a.e_remark, a.id,e.id as id_op, string_agg(distinct ee.id_pp::text, ',') as id_pp, k.id_closing,
            '$i_menu' AS i_menu,
            '$folder' AS folder,
            '$dfrom' AS dfrom,
            '$dto' AS dto     
            FROM tm_sj a
            INNER JOIN tm_sj_item ac ON (ac.id_document = a.id)
            INNER JOIN tr_product_base bs ON (bs.id = ac.id_product)
            INNER JOIN tm_spb ab ON (ab.id = a.id_document_reff)
            INNER JOIN tr_customer_transfer b ON (b.id_customer = a.id_customer AND b.id_company = a.id_company and b.f_status = true)
            INNER JOIN tr_supplier s ON (s.id = b.id_customer_from::int)
            INNER JOIN public.company d ON (d.id = a.id_company)
            INNER JOIN tm_opbb e ON (e.i_op = ab.i_referensi AND s.i_supplier = e.i_supplier AND e.id_company = b.id_company_from and e.i_status = '6')
            INNER JOIN tm_opbb_item f ON (COALESCE(f.i_material_supplier, f.i_material) = bs.i_product_base AND f.id_op = e.id)
            INNER JOIN tm_pp_item ee ON (ee.id_pp = f.id_pp AND f.i_material = ee.i_material)
            INNER JOIN tm_pp ff ON (ff.id = ee.id_pp)
            INNER JOIN tr_bagian g ON (g.i_bagian = ff.i_bagian AND ff.id_company = g.id_company)
            LEFT JOIN btb dd ON (dd.id_op = e.id AND dd.i_bagian = g.i_bagian AND COALESCE(a.i_document_new, a.i_document) = dd.i_sj_supplier)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.f_transfer = FALSE AND b.id_company_from = $this->id_company AND a.i_status = '6' AND a.d_document >= '2025-10-01' AND dd.id ISNULL 
            $where $where_bagian_cover
            GROUP BY 1,2,3,4,5,6,7,9,10,11,12,14
        ",
            FALSE
        );

        $datatables->add('action', function ($data) {
            $id      = trim($data['id']);
            $id_op = trim($data['id_op']);
            $id_pp = encrypt_url(trim($data['id_pp']));
            $i_bagian = trim($data['i_bagian']);
            $i_menu  = $data['i_menu'];
            $folder  = $data['folder'];
            $dfrom   = $data['dfrom'];
            $dto     = $data['dto'];
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambahtransfer/$id/$id_op/$id_pp/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_op');
        $datatables->hide('id_pp');
        $datatables->hide('i_bagian');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function gudang()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name');
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata("id_company"));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */

        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function getdataop($id, $id_pp)
    {
        return $this->db->query(
            "SELECT
                DISTINCT 
                a.id,
                i_op,
                b.id_pp,
                to_char(d_op, 'dd-mm-yyyy') AS d_op,
                c.i_pp,
                to_char(d_op, 'dd-mm-yyyy') AS d_pp,
                a.i_supplier,
                COALESCE (s.e_supplier_name, a.e_supplier_name) e_supplier_name,
                d.i_bagian
            FROM
                tm_opbb a
            INNER JOIN tm_opbb_item b ON
                (b.id_op = a.id)
            INNER JOIN tm_pp d ON d.id = b.id_pp
            INNER JOIN tm_pp c ON (c.id = b.id_pp)
            INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
            WHERE
                a.id = '$id' AND b.id_pp = '$id_pp'
                AND a.i_status = '6'
                /*AND n_sisa > 0*/  
        ",
            FALSE
        );
    }

    public function getdataopitem($id, $id_pp)
    {
        return $this->db->query(
            "SELECT
                e_bagian_name,
                b.i_material,
                e_material_name,
                e.e_satuan_name,
                /* n_sisa, */
                b.n_quantity AS n_quantity_op,
                (b.n_quantity - COALESCE (g.n_quantity,0)) AS n_sisa,
                v_price,
                b.id_pp,
                b.i_satuan_code_beli,
                coalesce(f.e_operator, '*') as e_operator,
                coalesce(f.n_faktor, 1) as n_faktor,
                d.i_satuan_code as i_satuan_code_konversi,
                e2.e_satuan_name as e_satuan_name_master,
                /* cast(n_sisa * e.n_toleransi / 100 as decimal(10,2)) as toleransi,
                cast(n_sisa +  (n_sisa * e.n_toleransi / 100) as decimal(10,2)) as maximum */
                CAST((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100 AS decimal(10, 2)) AS toleransi,
	            CAST((b.n_quantity - COALESCE (g.n_quantity,0)) + ((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100) AS decimal(10, 2)) AS maximum
            FROM
                tm_opbb a
            INNER JOIN tm_opbb_item b ON
                (b.id_op = a.id)
            INNER JOIN tr_bagian c ON
                (c.i_bagian = a.i_bagian 
                AND a.id_company = c.id_company)
            INNER JOIN tr_material d ON
                (d.i_material = b.i_material 
                AND b.id_company = d.id_company)
            LEFT JOIN tr_material_konversi f ON
                (d.id = f.id_material 
                AND d.id_company = f.id_company and  CASE WHEN b.i_satuan_code_beli = d.i_satuan_code then f.i_satuan_code_konversi is not null else f.f_default = true end
                AND f.i_satuan_code_konversi = COALESCE (b.i_satuan_code_beli, b.i_satuan_code))
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = b.i_satuan_code_beli
                AND b.id_company = e.id_company)
            LEFT JOIN tr_satuan e2 ON e2.i_satuan_code = d.i_satuan_code AND e2.id_company = d.id_company
            LEFT JOIN (
                        SELECT b.id_op, b.id_pp, b.i_material, b.id_company, sum(b.n_quantity) AS n_quantity
                        FROM tm_btb a
                        INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                        WHERE a.i_status IN ('1', '2', '3', '6') AND a.id_company = '$this->id_company'
                        GROUP BY 1,2,3,4
            ) g ON (g.id_op = b.id_op AND b.i_material = g.i_material AND g.id_company = b.id_company AND g.id_pp = b.id_pp)
            WHERE
                a.id = '$id' AND b.id_pp = '$id_pp'
                AND a.i_status = '6'
                AND (b.n_quantity - COALESCE (g.n_quantity,0)) > 0
                /*AND d.i_kode_group_barang = CASE
                    WHEN (
                    SELECT
                        i_kode_group_barang
                    FROM
                        tr_type
                    WHERE
                        i_departement = '$this->i_departement') ISNULL THEN d.i_kode_group_barang
                    ELSE (
                    SELECT
                        i_kode_group_barang
                    FROM
                        tr_type
                    WHERE
                        i_departement = '$this->i_departement')
                END*/
            ORDER BY d.i_material, e_material_name
        ",
            FALSE
        );
    }

    public function getdataopitem_new($id, $id_pp)
    {
        $sql =
            "SELECT
            e_bagian_name,
            b.i_material,
            e_material_name,
            (b.n_quantity - COALESCE (g.n_quantity,0)) AS n_sisa,
            v_price,
            b.id_pp,
            b.i_satuan_code,
            e.e_satuan_name,
            coalesce(f.e_operator, '*') as e_operator,
            coalesce(f.n_faktor, 1) as n_faktor,
            d.i_satuan_code as i_satuan_produksi,
            x.e_satuan_name as e_satuan_produksi,
            CAST((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100 AS decimal(10, 2)) AS toleransi,
            CAST((b.n_quantity - COALESCE (g.n_quantity,0)) + ((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100) AS decimal(10, 2)) AS maximum,
            d.f_barcode_roll
        FROM tm_opbb a
        INNER JOIN tm_opbb_item b ON (b.id_op = a.id)
        INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
        INNER JOIN tr_material d ON (d.i_material = b.i_material AND b.id_company = d.id_company)
        LEFT JOIN tr_material_konversi f ON (
            d.id = f.id_material AND 
            d.id_company = f.id_company AND 
            CASE WHEN b.i_satuan_code_beli = d.i_satuan_code THEN f.i_satuan_code_konversi IS NOT NULL ELSE f.f_default = true END
            AND f.i_satuan_code_konversi = COALESCE (b.i_satuan_code_beli, b.i_satuan_code)
        )
        LEFT JOIN tr_satuan e ON (e.i_satuan_code = b.i_satuan_code_beli AND b.id_company = e.id_company)
        LEFT JOIN (
            SELECT b.id_op, b.id_pp, b.i_material, b.id_company, sum(b.n_quantity) AS n_quantity
            FROM tm_btb a
            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
            WHERE a.i_status IN ('1', '2', '3', '6') AND a.id_company = '$this->id_company'
            GROUP BY 1,2,3,4
        ) g ON (g.id_op = b.id_op AND b.i_material = g.i_material AND g.id_company = b.id_company AND g.id_pp = b.id_pp)
        LEFT JOIN tr_satuan x ON (x.i_satuan_code = d.i_satuan_code AND d.id_company = x.id_company)
        WHERE a.id = '$id' AND b.id_pp = '$id_pp'
        AND a.i_status = '6'
        AND (b.n_quantity - COALESCE (g.n_quantity,0)) > 0
        ORDER BY d.i_material, e_material_name";

        return $this->db->query($sql, FALSE);
    }

    public function getdataoptransfer($id, $id_pp, $id_sj)
    {
        return $this->db->query(
            "SELECT
                DISTINCT 
                a.id,
                i_op,
                b.id_pp,
                aa.id as id_sj,
                to_char(d_op, 'dd-mm-yyyy') AS d_op,
                c.i_pp,
                to_char(d_op, 'dd-mm-yyyy') AS d_pp,
                coalesce(aa.i_document_new, aa.i_document) as i_sj,
                to_char(aa.d_document, 'dd-mm-yyyy') AS d_sj,
                a.i_supplier,
                COALESCE (s.e_supplier_name, a.e_supplier_name) e_supplier_name,
                d.i_bagian
            FROM tm_sj aa
            INNER JOIN tm_sj_item ac ON (ac.id_document = aa.id)
            INNER JOIN tr_product_base bs ON (bs.id = ac.id_product)
            INNER JOIN tm_spb ab ON (ab.id = aa.id_document_reff)
            INNER JOIN tr_customer_transfer bb ON (bb.id_customer = aa.id_customer AND bb.id_company = aa.id_company and bb.f_status = true)
            INNER JOIN tr_supplier ss ON (ss.id::varchar = bb.id_customer_from)
            INNER JOIN public.company dd ON (dd.id = aa.id_company)
            INNER JOIN tm_opbb a ON (a.i_op = ab.i_referensi AND ss.i_supplier = a.i_supplier AND a.id_company = bb.id_company_from and a.i_status = '6')
            INNER JOIN tm_opbb_item b ON
                (COALESCE(b.i_material_supplier, b.i_material) = bs.i_product_base AND b.id_op = a.id)
            INNER JOIN tm_pp d ON d.id = b.id_pp
            INNER JOIN tm_pp c ON (c.id = b.id_pp)
            INNER JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
            WHERE
                a.id = '$id' AND b.id_pp IN ($id_pp) and aa.id = '$id_sj'
                AND a.i_status = '6'
                /*AND n_sisa > 0*/  
        ",
            FALSE
        );
    }

    public function getdataopitemtransfer($id, $id_pp, $id_sj)
    {
        return $this->db->query(
            "SELECT
                e_bagian_name,
                b.i_material,
                e_material_name,
                e_satuan_name,
                /* n_sisa, */
                (b.n_quantity - COALESCE (g.n_quantity,0)) AS n_sisa,
                ac.n_quantity n_masuk,
                greatest(ac.n_quantity - b.n_quantity, 0) AS n_toleransi,
                b.v_price,
                b.id_pp,
                b.i_satuan_code_beli,
                coalesce(f.e_operator, '*') as e_operator,
                coalesce(f.n_faktor, 1) as n_faktor,
                d.i_satuan_code as i_satuan_code_konversi,
                /* cast(n_sisa * e.n_toleransi / 100 as decimal(10,2)) as toleransi,
                cast(n_sisa +  (n_sisa * e.n_toleransi / 100) as decimal(10,2)) as maximum */
                CAST((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100 AS decimal(10, 2)) AS toleransi,
	            CAST((b.n_quantity - COALESCE (g.n_quantity,0)) + ((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100) AS decimal(10, 2)) AS maximum
            FROM tm_sj aa
            INNER JOIN tm_sj_item ac ON (ac.id_document = aa.id)
            INNER JOIN tr_product_base bs ON (bs.id = ac.id_product)
            INNER JOIN tm_spb ab ON (ab.id = aa.id_document_reff)
            INNER JOIN tr_customer_transfer bb ON (bb.id_customer = aa.id_customer AND bb.id_company = aa.id_company and bb.f_status = true)
            INNER JOIN tr_supplier s ON (s.id::varchar = bb.id_customer_from)
            INNER JOIN public.company dd ON (dd.id = aa.id_company)
            INNER JOIN tm_opbb a on (a.i_op = ab.i_referensi AND s.i_supplier = a.i_supplier AND a.id_company = bb.id_company_from and a.i_status = '6')
            INNER JOIN tm_opbb_item b ON (COALESCE(b.i_material_supplier, b.i_material) = bs.i_product_base AND b.id_op = a.id)
            INNER JOIN tr_bagian c ON
                (c.i_bagian = a.i_bagian 
                AND a.id_company = c.id_company)
            INNER JOIN tr_material d ON
                (d.i_material = b.i_material 
                AND b.id_company = d.id_company)
            LEFT JOIN tr_material_konversi f ON
                (d.id = f.id_material 
                AND d.id_company = f.id_company and  CASE WHEN b.i_satuan_code_beli = d.i_satuan_code then f.i_satuan_code_konversi is not null else f.f_default = true end
                AND f.i_satuan_code_konversi = COALESCE (b.i_satuan_code_beli, b.i_satuan_code))
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = b.i_satuan_code_beli
                AND b.id_company = e.id_company)
            LEFT JOIN (
                        SELECT b.id_op, b.id_pp, b.i_material, b.id_company, a.i_sj_supplier, sum(b.n_quantity) AS n_quantity
                        FROM tm_btb a
                        INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                        WHERE a.i_status IN ('1', '2', '3', '6') AND a.id_company = '$this->id_company'
                        GROUP BY 1,2,3,4,5
            ) g ON (g.id_op = b.id_op AND b.i_material = g.i_material AND g.id_company = b.id_company AND g.id_pp = b.id_pp and g.i_sj_supplier = aa.i_document)
            WHERE
                a.id = '$id' AND b.id_pp IN ($id_pp) and aa.id = '$id_sj'
                AND a.i_status = '6'
                AND (b.n_quantity - COALESCE (g.n_quantity,0)) > 0
                /*AND d.i_kode_group_barang = CASE
                    WHEN (
                    SELECT
                        i_kode_group_barang
                    FROM
                        tr_type
                    WHERE
                        i_departement = '$this->i_departement') ISNULL THEN d.i_kode_group_barang
                    ELSE (
                    SELECT
                        i_kode_group_barang
                    FROM
                        tr_type
                    WHERE
                        i_departement = '$this->i_departement')
                END*/
            ORDER BY d.i_material, e_material_name
        ",
            FALSE
        );
    }

    public function getdataopitemtransfer_new($id, $id_pp, $id_sj)
    {
        $sql =
            "SELECT
            e_bagian_name,
            b.i_material,
            e_material_name,
            (b.n_quantity - COALESCE (g.n_quantity,0)) AS n_sisa,
            ac.n_quantity n_masuk,
            greatest(ac.n_quantity - b.n_quantity, 0) AS n_toleransi,
            b.v_price,
            b.id_pp,
            a.id id_op,
            aa.id id_sj,
            b.i_satuan_code,
            e.e_satuan_name,
            coalesce(f.e_operator, '*') as e_operator,
            coalesce(f.n_faktor, 1) as n_faktor,
            d.i_satuan_code as i_satuan_produksi,
            x.e_satuan_name as e_satuan_produksi,
            CAST((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100 AS decimal(10, 2)) AS toleransi,
            CAST((b.n_quantity - COALESCE (g.n_quantity,0)) + ((b.n_quantity - COALESCE (g.n_quantity,0)) * e.n_toleransi / 100) AS decimal(10, 2)) AS maximum,
            d.f_barcode_roll
        FROM tm_sj aa
        INNER JOIN tm_sj_item ac ON (ac.id_document = aa.id)
        INNER JOIN tr_product_base bs ON (bs.id = ac.id_product)
        INNER JOIN tm_spb ab ON (ab.id = aa.id_document_reff)
        INNER JOIN tr_customer_transfer bb ON (bb.id_customer = aa.id_customer AND bb.id_company = aa.id_company and bb.f_status = true)
        INNER JOIN tr_supplier s ON (s.id::varchar = bb.id_customer_from)
        INNER JOIN public.company dd ON (dd.id = aa.id_company)
        INNER JOIN tm_opbb a on (a.i_op = ab.i_referensi AND s.i_supplier = a.i_supplier AND a.id_company = bb.id_company_from and a.i_status = '6')
        INNER JOIN tm_opbb_item b ON (COALESCE(b.i_material_supplier, b.i_material) = bs.i_product_base AND b.id_op = a.id)
        INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
        INNER JOIN tr_material d ON (d.i_material = b.i_material AND b.id_company = d.id_company)
        LEFT JOIN tr_material_konversi f ON (
            d.id = f.id_material AND 
            d.id_company = f.id_company AND 
            CASE WHEN b.i_satuan_code_beli = d.i_satuan_code THEN f.i_satuan_code_konversi IS NOT NULL ELSE f.f_default = true END
            AND f.i_satuan_code_konversi = COALESCE (b.i_satuan_code_beli, b.i_satuan_code)
        )
        LEFT JOIN tr_satuan e ON (e.i_satuan_code = b.i_satuan_code_beli AND b.id_company = e.id_company)
        LEFT JOIN (
            SELECT b.id_op, b.id_pp, b.i_material, b.id_company, sum(b.n_quantity) AS n_quantity
            FROM tm_btb a
            INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
            WHERE a.i_status IN ('1', '2', '3', '6') AND a.id_company = '$this->id_company'
            GROUP BY 1,2,3,4
        ) g ON (g.id_op = b.id_op AND b.i_material = g.i_material AND g.id_company = b.id_company AND g.id_pp = b.id_pp)
        LEFT JOIN tr_satuan x ON (x.i_satuan_code = d.i_satuan_code AND d.id_company = x.id_company)
        WHERE a.id = '$id' AND b.id_pp IN ('$id_pp') and aa.id_sj = '$id_sj'
        AND a.i_status = '6'
        AND (b.n_quantity - COALESCE (g.n_quantity,0)) > 0
        ORDER BY d.i_material, e_material_name";

        return $this->db->query($sql, FALSE);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_btb');
        $this->db->from('tm_btb');
        $this->db->where('i_btb', $kode);
        $this->db->where('bagian_pembuat', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_btb');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT 
                substring(i_btb, 1, 3) AS kode 
            FROM tm_btb 
            WHERE i_status <> '5'
            AND bagian_pembuat = '$ibagian'
            AND id_company = '$this->id_company'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'BTB';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_btb, 10, 6)) AS max
            FROM
                tm_btb
            WHERE to_char (d_btb, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND bagian_pembuat = '$ibagian'
            AND substring(i_btb, 1, 3) = '$kode'
            AND substring(i_btb, 5, 2) = substring('$thbl',1,2)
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
        }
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
				from tm_btb a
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
                    /* $query = $this->db->query("SELECT id_op, i_material, n_quantity, id_pp 
                        FROM tm_btb_item
                        WHERE id_btb = '$id' ", FALSE);
                    if ($query->num_rows() > 0) {
                        foreach ($query->result() as $key) {
                            $this->db->query("UPDATE
                                    tm_opbb_item
                                SET
                                    n_sisa = n_sisa - $key->n_quantity
                                WHERE
                                    id_op = '$key->id_op'
                                    AND id_pp = '$key->id_pp'
                                    AND i_material = '$key->i_material'
                                    AND id_company = '$this->id_company'
                            ", FALSE);
                        }
                    } */

                    $this->db->query(
                        "UPDATE tm_opbb_item a SET n_sisa = n_sisa - b.n_quantity FROM (
                            SELECT id_op, i_material, n_quantity, id_pp 
                            FROM tm_btb_item
                            WHERE id_btb = '$id'
                        ) b WHERE a.id_op = b.id_op AND a.n_sisa >= b.n_quantity AND a.id_pp = b.id_pp AND a.i_material = b.i_material AND a.id_company = '$this->id_company'"
                    );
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_btb');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_btb', $data);
        /* if ($istatus=='6') {
            $query = $this->db->query("
                SELECT id_op, i_material, n_quantity, id_pp 
                FROM tm_btb_item
                WHERE id_btb = '$id' ", FALSE);
            if ($query->num_rows()>0) {
                foreach ($query->result() as $key) {
                    $this->db->query("
                        UPDATE
                            tm_opbb_item
                        SET
                            n_sisa = n_sisa - $key->n_quantity
                        WHERE
                            id_op = '$key->id_op'
                            AND id_pp = '$key->id_pp'
                            AND i_material = '$key->i_material'
                            AND id_company = '".$this->session->userdata('id_company')."'
                    ", FALSE);
                }
            }
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_btb', $data); */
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
        /* return $this->db->query("
            SELECT
                *
            FROM
                tr_bagian
            WHERE
                e_bagian_name ILIKE '%$cari%'
                AND i_type IN (
                SELECT
                    i_type
                FROM
                    tr_bagian
                WHERE
                    i_bagian = '$ibagian')
                AND id_company = '$this->id_company'
                AND id_company = '" . $this->session->userdata('id_company') . "'
        ", FALSE); */
    }

    public function satuan()
    {
        return $this->db->order_by('e_satuan_name', 'ASC')->where('f_status', 't')->where('id_company', $this->session->userdata('id_company'))->get('tr_satuan');
    }

    public function insertheader($id, $ibtb, $dbtb, $isj, $dsj, $isupplier, $ibagian, $remark, $esupplier, $igudang)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id'                => $id,
            'i_btb'             => $ibtb,
            'd_btb'             => $dbtb,
            'i_sj_supplier'     => $isj,
            'd_sj_supplier'     => $dsj,
            'i_supplier'        => $isupplier,
            'i_bagian'          => $igudang,
            'e_supplier_name'   => $esupplier,
            'bagian_pembuat'    => $igudang,
            'e_remark'          => $remark,
            'id_company'        => $idcompany,
            'd_entry'           => current_datetime(),
        );
        $this->db->insert('tm_btb', $data);
    }

    public function updateheader($id, $ibtb, $dbtb, $isj, $dsj, $isupplier, $ibagian, $remark, $esupplier, $igudang)
    {
        $data = array(
            'i_btb'             => $ibtb,
            'd_btb'             => $dbtb,
            'i_sj_supplier'     => $isj,
            'd_sj_supplier'     => $dsj,
            'i_supplier'        => $isupplier,
            'i_bagian'          => $igudang,
            'e_remark'          => $remark,
            'd_update'          => current_datetime(),
            'e_supplier_name'   => $esupplier,
            'i_status'          => '1',
            'bagian_pembuat'    => $igudang,
        );
        $this->db->where('id', $id);
        $this->db->update('tm_btb', $data);
    }

    public function update_sj($id, $isj, $dsj)
    {
        $data = array(
            'i_sj_supplier'     => $isj,
            'd_sj_supplier'     => $dsj,
        );
        $this->db->where('id', $id);
        $this->db->update('tm_btb', $data);
    }

    public function deletedetail($id)
    {
        $this->db->where('id_btb', $id);
        $this->db->delete('tm_btb_item');
    }

    public function insertdetail($id, $idop, $imaterial, $isatuaneks, $nquantityeks, $isatuan, $nquantity, $price, $idpp, $e_note, $n_toleransi, $eoperator, $nfaktor, $ikonversi)
    {
        $idcompany  = $this->session->userdata('id_company');

        if ($isatuaneks != '' || $isatuaneks != null) {
            $satuaneks = $isatuaneks;
        } else {
            $satuaneks = $isatuan;
        }
        if (($nquantityeks != '' || $nquantityeks != null) && $nquantityeks > 0) {
            $quantityex = $nquantityeks;
        } else {
            $quantityex = $nquantity;
        }
        $data = array(
            'id_btb'            => $id,
            'id_op'             => $idop,
            'i_material'        => $imaterial,
            'i_satuan_code_eks' => $satuaneks,
            'n_quantity_eks'    => $quantityex,
            'i_satuan_code'     => $isatuan,
            'n_quantity'        => $nquantity,
            'n_quantity_sisa'   => $nquantity,
            'v_price'           => $price,
            'n_retur_sisa'      => $nquantity + $n_toleransi,
            'id_company'        => $idcompany,
            'id_pp'             => $idpp,
            'e_remark'          => $e_note,
            'n_toleransi'       => $n_toleransi,
            'd_entry'           => current_datetime(),
            'e_operator'        => $eoperator,
            'n_faktor'          => $nfaktor,
            'i_satuan_code_konversi' => $ikonversi,
        );
        $this->db->insert('tm_btb_item', $data);
    }

    public function getdata($id)
    {
        return $this->db->query("
            SELECT
                DISTINCT a.id,
                i_btb,
                to_char(d_btb, 'dd-mm-yyyy') AS d_btb,
                a.i_supplier,
                a.e_supplier_name,
                i_sj_supplier,
                to_char(d_sj_supplier, 'dd-mm-yyyy') AS d_sj,
                a.e_remark,
                i_op,
                to_char(d_op, 'dd-mm-yyyy') AS d_op,
                i_pp,
                to_char(d_pp, 'dd-mm-yyyy') AS d_pp,
                c.id_op,
                a.i_status,
                a.i_bagian,
                f.e_bagian_name,
                bagian_pembuat,
                g.e_bagian_name AS e_bagian
            FROM
                tm_btb a
            LEFT JOIN tm_btb_item b ON
                (b.id_btb = a.id)
            LEFT JOIN tm_opbb_item c ON
                (c.id_op = b.id_op
                AND b.i_material = c.i_material 
                AND c.id_company = b.id_company)
            LEFT JOIN tm_opbb d ON
                (d.id = c.id_op)
            LEFT JOIN tm_pp e ON
                (e.id = c.id_pp)
            LEFT JOIN tr_bagian f ON
                (f.i_bagian = a.i_bagian 
                AND a.id_company = f.id_company)
            LEFT JOIN tr_bagian g ON 
                (a.bagian_pembuat = g.i_bagian 
                AND g.id_company = a.id_company)
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    public function getdataitem_new($id)
    {
        $sql = "
            select
                e_bagian_name,
                a.i_material,
                e_material_name,
                (sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) as n_sisa,
                a.v_price,
                a.id_pp,
                a.i_satuan_code,
                c.e_satuan_name,
                a.e_operator,
                a.n_faktor,
                a.i_satuan_code_konversi as i_satuan_produksi,
                x.e_satuan_name as e_satuan_produksi,
                a.n_toleransi as toleransi,
                CAST((sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) + ((sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) * c.n_toleransi / 100) AS decimal(10, 2)) AS maximum,
                b.f_barcode_roll,
                sum(coalesce(f.n_quantity,0)) qty_op,
                n_quantity_eks,
                a.n_quantity,
                a.i_satuan_code_eks,
                a.e_remark,
                z.barcode
            FROM tm_btb_item a
            INNER JOIN tr_material b ON (b.i_material = a.i_material AND a.id_company = b.id_company)
            INNER JOIN tr_satuan c ON (c.i_satuan_code = a.i_satuan_code AND a.id_company = c.id_company)
            INNER JOIN tm_opbb_item f ON 
                (
                    (f.id_op = a.id_op AND a.i_material = f.i_material AND a.id_company = f.id_company) and 
                    (a.id_pp = f.id_pp or a.id_pp isnull)
                )
            INNER JOIN tm_opbb d ON (d.id = f.id_op)
            INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)            
            LEFT JOIN (
                SELECT b.id_pp, b.id_op, b.i_material, b.id_company, sum(b.n_quantity) AS n_quantity
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                WHERE a.i_status IN ('1', '2', '3', '6') AND a.id <> '$id' AND a.id_company = '27'
                GROUP BY 1,2,3,4
            ) g ON (g.id_pp = f.id_pp AND g.id_op = f.id_op AND f.i_material = g.i_material AND g.id_company = f.id_company)
            LEFT JOIN tr_satuan x ON (x.i_satuan_code = a.i_satuan_code_konversi AND a.id_company = x.id_company)
            left join (
                select a.id_btb, a.i_material,
                    jsonb_agg(jsonb_build_object(
                        'e_satuan_btb_barcode', b.e_satuan_name, 
                        'e_satuan_produksi_barcode', c.e_satuan_name, 
                        'i_satuan_barcode', a.i_satuan_code_barcode, 
                        'i_satuan_btb_barcode', a.i_satuan_code_btb, 
                        'i_satuan_produksi_barcode', a.i_satuan_code_prod, 
                        'i_satuan_text', concat(a.i_satuan_code_barcode, ' - ', d.e_satuan_name),
                        'kode_barcode', convert_barcode_roll(a.id), 
                        'qty_btb', a.n_qty_btb,
                        'qty_produksi', a.n_qty_prod
                    )) AS barcode
                from tm_btb_barcode a
                inner join tr_satuan b on a.i_satuan_code_btb = b.i_satuan_code and a.id_company = b.id_company
                inner join tr_satuan c on a.i_satuan_code_prod = c.i_satuan_code and a.id_company = c.id_company
                inner join tr_satuan d on a.i_satuan_code_barcode = d.i_satuan_code and a.id_company = d.id_company
                group by 1,2
            ) z on (z.i_material = a.i_material and z.id_btb = '$id')
            WHERE a.id_btb = '$id'
            GROUP BY 1,2,3,g.n_quantity,5,6,7,8,9,10,11,12,13,c.n_toleransi,15,17,18,19,20,21
            order by e_material_name
        ";

        return $this->db->query($sql);
    }

    public function getdataitem($id)
    {
        // return $this->db->query("SELECT
        //         a.i_material,
        //         e_material_name,
        //         n_quantity_eks,
        //         a.n_quantity,
        //         a.i_satuan_code_eks,
        //         a.i_satuan_code,
        //         e_satuan_name,
        //         a.v_price,
        //         e_bagian_name,
        //         /* n_sisa, */
        //         (COALESCE (f.n_quantity,0) - COALESCE (g.n_quantity,0)) as n_sisa,
        //         a.id_pp,
        //         a.e_remark,
        //         a.n_toleransi as toleransi,
        //         a.e_operator,
        //         a.n_faktor,
        //         a.i_satuan_code_konversi,
        //         /* cast(n_sisa +  (n_sisa * c.n_toleransi / 100) as decimal(10,2)) as maximum, */
        //         CAST((COALESCE (f.n_quantity,0) - COALESCE (g.n_quantity,0)) + ((COALESCE (f.n_quantity,0) - COALESCE (g.n_quantity,0)) * c.n_toleransi / 100) AS decimal(10, 2)) AS maximum,
        //         coalesce(f.n_quantity,0) qty_op
        //     FROM
        //         tm_btb_item a
        //     INNER JOIN tr_material b ON
        //         (b.i_material = a.i_material 
        //         AND a.id_company = b.id_company)
        //     INNER JOIN tr_satuan c ON
        //         (c.i_satuan_code = a.i_satuan_code 
        //         AND a.id_company = c.id_company)
        //     INNER JOIN tm_opbb_item f ON 
        //         (
        //         (f.id_op = a.id_op 
        //         AND a.i_material = f.i_material 
        //         AND a.id_company = f.id_company)
        //         and (a.id_pp = f.id_pp or a.id_pp isnull) )
        //     INNER JOIN tm_opbb d ON
        //         (d.id = f.id_op)
        //     INNER JOIN tr_bagian e ON
        //         (e.i_bagian = d.i_bagian 
        //         AND d.id_company = e.id_company)            
        //     LEFT JOIN (
        //         SELECT b.id_op, b.i_material, b.id_company, sum(b.n_quantity) AS n_quantity
        //         FROM tm_btb a
        //         INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
        //         WHERE a.i_status IN ('1', '2', '3', '6') AND a.id <> '$id' AND a.id_company = '$this->id_company'
        //         GROUP BY 1,2,3
        //     ) g ON (g.id_op = f.id_op AND f.i_material = g.i_material AND g.id_company = f.id_company)
        //     WHERE
        //         a.id_btb = '$id'
        //     order by e_material_name
        // ", FALSE);


        return $this->db->query(
            "SELECT
                a.i_material,
                e_material_name,
                n_quantity_eks,
                a.n_quantity,
                a.i_satuan_code_eks,
                a.i_satuan_code,
                c.e_satuan_name,
                c2.e_satuan_name as e_satuan_name_master,
                a.v_price,
                e_bagian_name,
                /* n_sisa, */
                (sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) as n_sisa,
                a.id_pp,
                a.e_remark,
                a.n_toleransi as toleransi,
                a.e_operator,
                a.n_faktor,
                a.i_satuan_code_konversi,
                /* cast(n_sisa +  (n_sisa * c.n_toleransi / 100) as decimal(10,2)) as maximum, */
                CAST((sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) + ((sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) * c.n_toleransi / 100) AS decimal(10, 2)) AS maximum,
                sum(coalesce(f.n_quantity,0)) qty_op
            FROM
                tm_btb_item a
            INNER JOIN tr_material b ON
                (b.i_material = a.i_material 
                AND a.id_company = b.id_company)
            INNER JOIN tr_satuan c ON
                (c.i_satuan_code = a.i_satuan_code 
                AND a.id_company = c.id_company)
            INNER JOIN tr_satuan c2 ON c2.i_satuan_code = b.i_satuan_code AND c2.id_company = b.id_company
            INNER JOIN tm_opbb_item f ON 
                (
                (f.id_op = a.id_op 
                AND a.i_material = f.i_material 
                AND a.id_company = f.id_company)
                and (a.id_pp = f.id_pp or a.id_pp isnull) )
            INNER JOIN tm_opbb d ON
                (d.id = f.id_op)
            INNER JOIN tr_bagian e ON
                (e.i_bagian = d.i_bagian 
                AND d.id_company = e.id_company)            
            LEFT JOIN (
                SELECT b.id_pp, b.id_op, b.i_material, b.id_company, sum(b.n_quantity) AS n_quantity
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                WHERE a.i_status IN ('1', '2', '3', '6') AND a.id <> '$id' AND a.id_company = '$this->id_company'
                GROUP BY 1,2,3,4
            ) g ON (g.id_pp = f.id_pp AND g.id_op = f.id_op AND f.i_material = g.i_material AND g.id_company = f.id_company)
            WHERE
                a.id_btb = '$id'
                GROUP BY 1,2,3,4,5,6,7,8,9,10,12,13,14,15,16,17, g.n_quantity, c.n_toleransi
            order by e_material_name"
        );
    }

    public function cetak_btb($idbtb)
    {
        return $this->db->query(
            "SELECT a.id, a.i_btb, to_char(d_btb, 'dd-mm-yyyy') as d_btb, a.i_sj_supplier,  to_char(d_sj_supplier, 'dd-mm-yyyy') as d_sj_supplier  , e_supplier_name, b.i_op
            , c.e_bagian_name , d.e_lokasi_name, sum(e.n_toleransi) AS n_toleransi 
            from tm_btb a 
            inner join (
                select distinct a.id_btb, b.i_op as i_op from tm_btb_item a
                inner join tm_opbb b on (a.id_op = b.id and a.id_company = b.id_company)
                where id_btb = '$idbtb'
            ) as b on (a.id = b.id_btb)
            inner join tr_bagian c on (c.i_bagian = a.i_bagian and a.id_company = c.id_company)
            inner join tr_lokasi d on (c.i_lokasi = d.i_lokasi and c.id_company = d.id_company)
            INNER JOIN tm_btb_item e ON (e.id_btb = a.id)
            where a.id = '$idbtb'
            GROUP BY 1,2,4,4,5,6,7,8,9"
        );
    }

    public function cetak_item_btb($idbtb)
    {
        return $this->db->query(
            "
                select ROW_NUMBER() OVER(order by c.e_material_name) as no, a.i_material, c.e_material_name, b.e_satuan_name , a.n_quantity, a.n_toleransi from tm_btb_item a 
                inner join tr_satuan b on (a.i_satuan_code = b.i_satuan_code and a.id_company = b.id_company)
                inner join tr_material c on (a.i_material = c.i_material and a.id_company = c.id_company)
                where a.id_btb = '$idbtb'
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
                i_menu = '$this->i_menu' AND i_document = '$idbtb' AND e_database = 'tm_btb'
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

    public function statusPrint($id)
    {
        $this->db->select('f_cetak_btb_barcode');
        $this->db->from('tm_btb');
        $this->db->where('id', $id);

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row    = $query->row();
            $status = @$row->f_cetak_btb_barcode;
            if ($status == 't') {
                $stat = 'f';
            } else {
                $stat = 't';
            }
        }

        $data = array(
            'f_cetak_btb_barcode' => $stat
        );

        $this->db->where('id', $id);
        $this->db->update('tm_btb', $data);
    }
}

/* End of file Mmaster.php */
