<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->company     = $this->session->id_company;
        $this->departement = $this->session->i_departement;
        $this->username    = $this->session->username;
        $this->level       = $this->session->i_level;
    }

    public function data($folder, $i_menu, $dfrom, $dto, $i_supplier_group = '')
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        if ($i_supplier_group != '') {
            $and .= " AND i_supplier_group = '$i_supplier_group'";
        }
        /* $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_nota_penjualan
            WHERE
                i_status <> '5'
                AND id_company = $this->company
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
            ", FALSE);
        if ($this->departement == '1') {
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
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company) ";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        /*$datatables->query(
            "WITH cte AS (
                SELECT distinct a.id_document, string_agg(distinct coalesce(c.i_document_new, c.i_document), ', ') as i_document_sj, string_agg(distinct coalesce(d.i_referensi, e.i_referensi_om), ', ') as i_document_opom, string_agg(distinct f.i_dt_id, ', ') as i_document_dt
                FROM tm_nota_penjualan_item a
                INNER JOIN tm_sj_item b on b.id = a.id_document_reff
                INNER JOIN tm_sj c on c.id = b.id_document
                LEFT JOIN tm_spb d on d.id = c.id_document_reff and c.e_table_name = 'tm_spb'
                LEFT JOIN tm_spj e on e.id = c.id_document_reff and c.e_table_name = 'tm_spj'
                LEFT JOIN (
                    SELECT i_dt_id, i_nota
                    FROM tm_dt_item a
                    INNER JOIN tm_dt b ON (b.i_dt = a.i_dt)
                    WHERE b.i_status IN ('1','2','3','6') AND b.i_company = $this->company
                    ORDER BY 2
                ) f on f.i_nota = a.id_document
                WHERE a.id_company = $this->company
                GROUP BY 1
                ORDER BY 1
            )
            SELECT DISTINCT
                ROW_NUMBER() OVER () AS NO,
                a.id,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_customer,
                b.e_customer_name,
                a.f_jasa,
                ab.i_document_sj,
                ab.i_document_opom,
                ab.i_document_dt,
                a.v_bersih,
                a.v_sisa,
                a.v_meterai,
                a.v_meterai_sisa,
                a.i_status,
                d.e_status_name,
                d.label_color,
                l.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                a.n_print,
                a.f_printed
            FROM
                tm_nota_penjualan a
            INNER JOIN cte ab on ab.id_document = a.id
            JOIN tr_customer b ON (
                a.id_customer = b.id AND a.id_company = b.id_company
            )
            JOIN tr_status_document d ON (a.i_status = d.i_status)
            LEFT JOIN public.tr_menu_approve e on (
                a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu'
            )
            LEFT JOIN public.tr_level l on
                (e.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE
                a.i_status <> '5'
                AND a.id_company = $this->company
                $and
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
            ORDER BY i_document DESC
        ",
            FALSE
        );*/

        $sql = <<<SQL
            WITH base AS (
                SELECT a.id, d_document,
                    id_customer, a.e_customer_name,
                    coalesce(i_document_new, i_document) AS i_document,
                    f_jasa,
                    v_bersih,
                    v_sisa,
                    v_meterai,
                    v_meterai_sisa,
                    i_status,
                    i_approve_urutan,
                    n_print,
                    f_printed
                FROM tm_nota_penjualan a
                INNER JOIN tr_departement_cover tr ON a.i_bagian = tr.i_bagian AND tr.id_company = a.id_company AND tr.i_departement = '$this->departement' AND tr.i_level = '$this->i_level' AND tr.username = '$this->username'
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                WHERE a.id_company = $this->company
                AND i_status <> '5'
                $and
            ), agg AS (
                SELECT
                    a.id_document,
                    string_agg(DISTINCT COALESCE(c.i_document_new, c.i_document), ', ') AS i_document_sj,
                    string_agg(DISTINCT coalesce(d.i_referensi, e.i_referensi_om), ', ') AS i_document_opom,
                    string_agg(DISTINCT f.i_dt_id, ', ') AS i_document_dt,
                    string_agg(DISTINCT coalesce(tmb.e_type_makloon_name, ''), ', ') AS e_type_makloon_name
                FROM tm_nota_penjualan_item a
                JOIN base b ON b.id = a.id_document   -- 🔥 filter awal (penting)
                JOIN tm_sj_item sj ON sj.id = a.id_document_reff
                JOIN tm_sj c ON c.id = sj.id_document
                LEFT JOIN tm_spb d ON d.id = c.id_document_reff AND c.e_table_name = 'tm_spb'
                LEFT JOIN tm_spj e ON e.id = c.id_document_reff AND c.e_table_name = 'tm_spj'
                LEFT JOIN tr_type_makloon_base tmb ON tmb.id = e.id_type_makloon
                LEFT JOIN (
                    SELECT a.i_nota, b.i_dt_id
                    FROM tm_dt_item a
                    JOIN tm_dt b  ON b.i_dt = a.i_dt
                    WHERE b.i_status IN ('1','2','3','6') AND b.i_company = $this->company
                ) f ON f.i_nota = a.id_document
                WHERE a.id_company = $this->company
                GROUP BY a.id_document
            ), closing AS (
                SELECT b.id_closing, b.id_closing_transaction, a.i_periode
                FROM tm_closing a
                JOIN tm_closing_item b ON b.id_closing = a.id
                WHERE a.id_company = $this->company AND b.f_open_closing = false
            )
            SELECT ROW_NUMBER() OVER (ORDER BY a.id DESC) AS no,
                a.id, a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_customer, a.e_customer_name,
                a.f_jasa, ab.e_type_makloon_name, ab.i_document_sj,
                ab.i_document_opom,
                ab.i_document_dt,
                a.v_bersih, a.v_sisa,
                a.v_meterai, a.v_meterai_sisa,
                a.i_status, d.e_status_name,
                d.label_color,
                l.i_level, l.e_level_name,
                k.id_closing,
                a.n_print,
                a.f_printed,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM base a
            JOIN agg ab ON ab.id_document = a.id
            JOIN tr_status_document d ON d.i_status = a.i_status
            LEFT JOIN tr_menu_approve e ON e.n_urut = a.i_approve_urutan AND e.i_menu = '$this->i_menu'
            LEFT JOIN tr_level l ON l.i_level = e.i_level
            LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
            LEFT JOIN closing k ON k.i_periode = to_char(a.d_document, 'yyyymm') AND gg.id_closing_transaction = k.id_closing_transaction
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END ASC, a.i_document ASC
        SQL;

        $datatables->query($sql, FALSE);

        /* $datatables->edit('i_document_sj', function ($data) {
            $string = $data['i_document_sj'];
            // return smart_wordwrap($string, 30) . "<br>";
            // return implode(PHP_EOL, str_split($string, 25
            return wordwrap($string, 35, "<br>", true);
        }); */

        /* $datatables->edit('i_document_opom', function ($data) {
            $string = $data['i_document_opom'];
            // return smart_wordwrap($string, 30) . "<br>";
            // return implode(PHP_EOL, str_split($string, 25
            return wordwrap($string, 35, "<br>", true);
        }); */

        $datatables->edit('i_document_sj', function ($data) {
            $full = $data['i_document_sj'];
            $max  = 16;

            if (strlen($full) <= $max) {
                return $full;
            }

            $short = substr($full, 0, $max) . '...';

            return '
                <span class="text-short">' . $short . '</span>
                <span class="text-full d-none">' . $full . '</span>
                <a href="javascript:void(0)" class="btn-toggle text-primary"><b><i class="fa-2x fa fa-eye"></i></b></a>
            ';
        });

        $datatables->edit('i_document_opom', function ($data) {
            $full = $data['i_document_opom'];
            $max  = 16;

            if (strlen($full) <= $max) {
                return $full;
            }

            $short = substr($full, 0, $max) . '...';

            return '
                <span class="text-short">' . $short . '</span>
                <span class="text-full d-none">' . $full . '</span>
                <a href="javascript:void(0)" class="btn-toggle text-primary"><b><i class="fa-2x fa fa-eye"></i></b></a>
            ';
        });

        $datatables->edit('f_jasa', function ($data) {
            $f_jasa = $data['f_jasa'];
            $e_type_makloon_name = $data['e_type_makloon_name'];
            if ($f_jasa == 't' && $e_type_makloon_name != '') {
                $e_status_name = 'JASA (' . $e_type_makloon_name . ')';
                $color = 'inverse';
            } elseif ($f_jasa == 't') {
                $e_status_name = 'JASA';
                $color = 'inverse';
            } else {
                $color = 'info';
                $e_status_name = 'Non-JASA';
            }
            return '<span class="label label-' . $color . ' label-rouded">' . $e_status_name . '</span>';
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('n_print', function ($data) {
            if ($data['n_print'] > 0) {
                $status = 'Sudah ' . $data['n_print'] . ' x';
                $warna  = 'info';
            } else {
                $status = 'Belum';
                $warna  = 'danger';
            }
            return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
        });

        $datatables->edit('v_bersih', function ($data) {
            $data = "Rp. " . number_format($data['v_bersih']);
            return $data;
        });

        $datatables->edit('v_sisa', function ($data) {
            $data = "Rp. " . number_format($data['v_sisa']);
            return $data;
        });

        $datatables->edit('v_meterai', function ($data) {
            $data = "Rp. " . number_format($data['v_meterai']);
            return $data;
        });

        $datatables->edit('v_meterai_sisa', function ($data) {
            $data = "Rp. " . number_format($data['v_meterai_sisa']);
            return $data;
        });

        $datatables->add('action', function ($data) use ($i_supplier_group) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $id_customer = $data['id_customer'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $n_print = $data['n_print'];
            $f_printed = $data['f_printed'];
            $d_document = $data['d_document'];
            $id_closing = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-eye text-success fa-2x mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-2x'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2')) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-2x'></i></a>";
                }

                if (check_role($i_menu, 5)  && ($i_status == '6')) {
                    $btn_cetak = "<a href=\"#\" title='Cetak Nota' onclick='cetak(\"$id\",\"y\",\"$id_customer\",\"$d_document\"); return false;'><i class='ti-printer mr-3 text-inverse fa-2x'></i></a>";
                    if ($f_printed == 't') {
                        $btn_cetak = "<a href=\"javascript:void(0)\" title='Sudah Cetak " . $n_print . "x' class=\"disabled\"><i class='ti-printer mr-3 fa-lg' style='color: #999 !important'></i></a>";
                        $btn_cetak = '';
                    }
                    $data .= $btn_cetak;
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-2x'></i></a>";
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
        $datatables->hide('i_level');
        $datatables->hide('id_customer');
        $datatables->hide('e_level_name');
        // $datatables->hide('n_print');
        $datatables->hide('f_printed');
        $datatables->hide('id_closing');
        $datatables->hide('e_type_makloon_name');
        return $datatables->generate();
    }

    public function awalnext()
    {
        $idcompany  = $this->session->userdata('id_company');
        $datatables = new Datatables(new CodeigniterAdapter);
        /* $datatables->query(
            "WITH tm_closing_data AS (
                SELECT
                    b.id_closing,
                    b.id_closing_transaction,
                    a.i_periode,
                    b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b
                    ON b.id_closing = a.id
                WHERE a.id_company = '$idcompany'
                    AND b.f_open_closing = FALSE
            ),
            excluded_documents AS (
                SELECT DISTINCT c.id_document
                FROM tm_nota_penjualan_item a
                INNER JOIN tm_nota_penjualan b
                    ON b.id = a.id_document
                INNER JOIN tm_sj_item c
                    ON c.id = a.id_document_reff
                WHERE b.i_status IN ('1','2','3','6')
                    AND b.id_company = '$idcompany'
            ),
            CTE AS (
                SELECT
                    a.id AS no,
                    ROW_NUMBER() OVER (ORDER BY a.d_document, a.i_document, e.e_customer_name) AS i,
                    a.id_company,
                    a.id_customer,
                    a.id,
                    e.e_customer_name,
                    coalesce(a.i_document_new,a.i_document) AS i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_sj,
                    k.id_closing,
                    ARRAY[b.i_document::TEXT, to_char(b.d_document, 'dd-mm-yyyy')::TEXT, b.i_referensi::TEXT] AS i_spb
                FROM tm_sj a
                INNER JOIN tr_customer e
                    ON a.id_customer = e.id
                    AND a.id_company = e.id_company
                LEFT JOIN tm_spb b
                    ON a.id_document_reff = b.id
                    AND a.id_company = b.id_company
                LEFT JOIN public.tm_menu gg
                    ON gg.i_menu = '$this->i_menu'
                LEFT JOIN tm_closing_data k
                    ON gg.id_closing_transaction = k.id_closing_transaction
                    AND k.i_periode = to_char(a.d_document, 'yyyymm')
                WHERE a.id_company = '$idcompany'
                    AND a.i_status = '6'
                    AND a.f_nota_created = FALSE
                    AND NOT EXISTS (
                        SELECT 1 FROM excluded_documents ed WHERE ed.id_document = a.id
                    )
            )
            SELECT
                no,
                i,
                id,
                id_customer,
                e_customer_name,
                i_document,
                d_sj,
                id_closing,
                i_spb[1] AS i_spb,
                i_spb[2] AS d_spb,
                i_spb[3] AS i_referensi,
                (SELECT COUNT(*) FROM CTE) AS jml
            FROM CTE
            ORDER BY d_sj, i_document, e_customer_name"
        ); */


        $datatables->query(
            "WITH tm_closing_data AS (
                SELECT
                    b.id_closing,
                    b.id_closing_transaction,
                    a.i_periode,
                    b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b
                    ON b.id_closing = a.id
                WHERE a.id_company = '$idcompany'
                    AND b.f_open_closing = FALSE
            ),CTE AS (
                SELECT a.id AS no, a.id, ROW_NUMBER() OVER (ORDER BY a.d_document, coalesce(a.i_document_new, a.i_document), a.e_customer_name) AS i, a.id_customer,
                upper(a.e_customer_name) AS e_customer_name, a.f_jasa, coalesce(tmb.e_type_makloon_name, '') as e_type_makloon_name, coalesce(a.i_document_new, a.i_document) AS i_document, a.d_document, COALESCE(b.i_document, c.i_document) AS i_document_reff,
                COALESCE(b.d_document, c.d_document) AS d_document_reff, COALESCE (b.i_referensi, concat(c.i_referensi_om,'/',c.i_referensi_sj)) AS i_referensi_order, (a.v_diskon / a.v_kotor) * 100 AS n_discount, a.v_bersih,
                s.e_status_name, a.i_status, k.id_closing, s.label_color
                FROM tm_sj a
                INNER JOIN tr_status_document s ON (s.i_status = a.i_status)
                LEFT JOIN tm_spb b ON (b.id = a.id_document_reff AND a.e_table_name = 'tm_spb')
                LEFT JOIN tm_spj c ON (c.id = a.id_document_reff AND a.e_table_name = 'tm_spj')
                LEFT JOIN tr_type_makloon_base tmb ON (tmb.id = c.id_type_makloon)
                LEFT JOIN (
                    SELECT DISTINCT c.id_document
                    FROM tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                    INNER JOIN tm_sj_item c ON (c.id = b.id_document_reff)
                    WHERE a.i_status IN ('1','2','3','6') AND a.id_company = $idcompany AND a.d_document >= (current_date - INTERVAL '3 month')::date
                    ORDER BY 1
                ) j ON (j.id_document = a.id)
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                LEFT JOIN tm_closing_data k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.f_nota_created = FALSE AND a.id_company = $idcompany AND a.d_document >= (current_date - INTERVAL '3 month')::date AND j.id_document ISNULL AND a.i_status IN (/*'1','2','3',*/'6')
                ORDER BY 3,2
            )
            SELECT no, i, id, id_customer, e_customer_name, f_jasa, e_type_makloon_name, i_document, d_document, id_closing, i_document_reff AS i_spb, d_document_reff AS d_spb, i_referensi_order AS i_referensi, n_discount, v_bersih, (SELECT COUNT(*) FROM CTE) AS jml, e_status_name, i_status, label_color
            FROM CTE ORDER BY d_document, i_document, e_customer_name"
        );

        /* $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        }); */

        $datatables->edit('n_discount', function ($data) {
            $diskon = $data['n_discount'];
            if ($diskon > '0') {
                return '<span class="label label-danger label-rouded">' . formatRoundOrInt($diskon, 2) . '%</span>';
            } else {
                return "0%";
            }
        });

        $datatables->edit('v_bersih', function ($data) {
            return '<span class="label label-success label-rouded">' . "Rp." . number_format($data['v_bersih']) . '</span>';
        });

        $datatables->edit('f_jasa', function ($data) {
            $f_jasa = $data['f_jasa'];
            $e_type_makloon_name = $data['e_type_makloon_name'];
            if ($f_jasa == 't' && $e_type_makloon_name != '') {
                $e_status_name = 'JASA (' . $e_type_makloon_name . ')';
                $color = 'inverse';
            } elseif ($f_jasa == 't') {
                $e_status_name = 'JASA';
                $color = 'inverse';
            } else {
                $color = 'info';
                $e_status_name = 'Non-JASA';
            }
            return '<span class="label label-' . $color . ' label-rouded">' . $e_status_name . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id           = $data['id'];
            $jml          = $data['jml'];
            $i            = $data['i'];
            $id_customer  = $data['id_customer'];
            $id_closing   = $data['id_closing'];
            $i_status     = $data['i_status'];
            $label_color     = $data['label_color'];
            $e_status_name     = $data['e_status_name'];
            $data    = '';
            // $data   .= '<a href="#" title="Detail" onclick="Show_Modal(' . $id . ');"><i class="ti-eye text-success fa-2x mr-3"></i></a>';
            if ($id_closing == null && $i_status == '6') {
                $data  .= "
                    <label class=\"custom-control custom-checkbox\" style='zoom:1.3;'>
                    <input type='checkbox' id='chk$i' name='chk$i' data-i='$i' data-id='$id' class='custom-control-input cekbok'>
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                    <input name=\"id" . $i . "\" value=\"" . $id . "\" type=\"hidden\">
                    <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                    <input name=\"id_customer" . $i . "\" value=\"" . $id_customer . "\" type=\"hidden\">";
                //$data .= "<a href=\"#\" title='Edit' onclick='callswal(\"$id\",\"$isupplier\",\"$iop\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;";
            } else {
                $data .= '<span class="label label-' . $label_color . ' label-rouded">' . $e_status_name . '</span>';
            }

            return $data;
        });



        $datatables->add('action', function ($data) {
            $id      = $data['id'];
            $data    = '';
            $data   .= '<a href="#" title="Detail" onclick="Show_Modal(' . $id . ');"><i class="ti-eye text-success fa-2x mr-3"></i></a>';
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('id_customer');
        $datatables->hide('id_closing');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('e_status_name');
        $datatables->hide('e_type_makloon_name');
        return $datatables->generate();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        /* if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun);
        } */
        $kode = 'FP';
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 9, 6)) AS max
            FROM
                tm_nota_penjualan
            WHERE
                i_status <> '5'
                AND id_company = $this->company
                AND to_char (d_document, 'yymm') = '$thbl'
            ", FALSE);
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

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' /* AND a.i_type = '14' */ AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.i_type in ('06','14')
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function get_data_sj($id)
    {
        return $this->db->query(
            "SELECT id_salesman, x.f_jasa, e_sales, x.id_area, e_area, id_customer, n_ppn, to_char(tgl, 'dd-mm-yyyy') AS tgl, to_char(tgl, 'yyyymm') AS periode, to_char(tgl, 'yyyy') AS tahun, c.e_customer_name, c.n_customer_toplength, c.f_pkp, x.v_kotor, x.v_diskon, x.v_ppn, x.v_dpp, x.v_bersih, v_dpp_new,
                d.id_jenis_pph, e.e_jenis_name, d.n_tarif as n_tarif_pph, (x.v_dpp * d.n_tarif)/100 as v_tarif_pph
            FROM (
                SELECT a.id_customer, a.f_jasa, COALESCE(c.id_salesman,(SELECT id AS id_sales FROM tr_salesman WHERE id_company = '$this->id_company' AND f_default = TRUE ORDER BY 1 LIMIT 1)) AS id_salesman, e.e_sales, a.id_area, d.e_area, a.n_ppn, max(a.d_document) AS tgl, sum(v_kotor) AS v_kotor, sum(v_diskon) AS v_diskon, sum(a.v_ppn) AS v_ppn, sum(a.v_dpp) AS v_dpp, sum(v_bersih) AS v_bersih, sum(COALESCE (v_dpp_new,0)) AS v_dpp_new
                FROM tm_sj a
                LEFT JOIN tm_spb c ON (c.id = a.id_document_reff AND a.e_table_name = 'tm_spb')
                LEFT JOIN tr_salesman e ON (e.id = COALESCE (c.id_salesman,(SELECT id AS id_sales FROM tr_salesman WHERE id_company = '$this->id_company' AND f_default = TRUE ORDER BY 1 LIMIT 1)))
                LEFT JOIN tr_area d ON (d.id = a.id_area)
                LEFT JOIN tm_spj f ON (f.id =  a.id_document_reff AND a.e_table_name = 'tm_spj')
                WHERE a.id IN ($id)
                GROUP BY 1,2,3,4,5,6,7
            ) AS x
            INNER JOIN tr_customer c ON (x.id_customer = c.id)
            LEFT JOIN public.company d ON d.id = $this->id_company AND x.f_jasa = 't'
            LEFT JOIN produksi.tr_jenis_pph e on e.id = d.id_jenis_pph"
        );
    }


    public function get_data_sj_item($id)
    {
        return $this->db->query(
            "SELECT a.*, coalesce(a.i_product_jasa, b.i_product_base) AS i_product,
            CASE WHEN a.e_table_name = 'tr_product_base' THEN
                trim(concat(coalesce(coalesce(a.e_product_jasa_name, b.e_product_basename),m.e_material_name),' - ',coalesce(c.e_color_name,''), ' - ', COALESCE(s.e_size_name, '')))
            ELSE
                coalesce(a.e_product_jasa_name, m.e_material_name)
            END AS e_product_name, COALESCE(ab.i_document_new, ab.i_document) AS i_document, to_char(ab.d_document,'dd-mm-yyyy') AS d_document,
            coalesce(ac.i_referensi, ad.i_referensi_om) AS i_referensi_opom
            FROM tm_sj_item a
            INNER JOIN tm_sj ab ON (ab.id = a.id_document)
            LEFT JOIN tm_spb ac ON (ac.id = ab.id_document_reff AND ab.e_table_name = 'tm_spb')
            LEFT JOIN tm_spj ad ON (ad.id = ab.id_document_reff AND ab.e_table_name = 'tm_spj')
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            WHERE a.id_document IN ($id) AND a.n_quantity > 0
            ORDER BY a.id_document, a.id"
        );
    }

    function get_customer($id_sj, $id_customer)
    {
        $where  = " where a.id IN (" . $id_sj . ")";
        $this->db->select("
            id_salesman, e_sales, x.id_area, e_area, id_customer, n_ppn, to_char(tgl, 'dd-mm-yyyy') AS tgl, to_char(tgl, 'yyyymm') AS periode, to_char(tgl, 'yyyy') AS tahun, c.e_customer_name, c.n_customer_toplength, c.f_pkp, x.v_kotor, x.v_diskon, x.v_ppn, x.v_dpp, x.v_bersih
            FROM(
                SELECT a.id_customer, b.id_salesman, c.e_sales, b.id_area, d.e_area, b.n_ppn, max(a.d_document) AS tgl, sum(v_kotor) AS v_kotor, sum(v_diskon) AS v_diskon, sum(a.v_ppn) AS v_ppn, sum(a.v_dpp) AS v_dpp, sum(v_bersih) AS v_bersih
                FROM tm_sj a
                INNER JOIN tm_spb b ON (b.id = a.id_document_reff)
                INNER JOIN tr_salesman c ON (c.id = b.id_salesman)
                INNER JOIN tr_area d ON (d.id = b.id_area)
                $where
                GROUP BY 1,2,3,4,5,6
            ) AS x
            INNER JOIN tr_customer c ON (x.id_customer = c.id)");
        return $this->db->get();
    }


    function get_item2($idsj)
    {
        $where   = " AND id_document IN (" . $idsj . ")";
        $this->db->select("
        a.id,a.id_document, coalesce(b.i_document_new,b.i_document) as i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, c.i_product_base,
        c.e_product_basename,a.n_quantity, a.v_price, a.n_diskon1, a.v_diskon1, a.n_diskon2, a.v_diskon2,  a.n_diskon3,
        a.v_diskon3,a.v_diskon_tambahan, a.v_diskon_total, a.v_total, a.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tr_product_base c on (a.id_product = c.id and a.id_company = c.id_company)
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        WHERE a.n_quantity > 0 $where
        order by b.id , c.i_product_base
      ", FALSE);
        return $this->db->get();
    }

    function get_head_edit($id)
    {
        $this->db->select("
            a.id_company, a.id, coalesce(a.i_document_new, a.i_document) as i_document, to_char(a.d_document, 'dd-mm-yyyy') as d_document, to_char(a.d_terima_faktur, 'dd-mm-yyyy') as d_terima_faktur,
            a.n_customer_toplength, b.f_pkp, to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') as d_jatuh_tempo, a.i_pajak,  to_char(a.d_pajak, 'dd-mm-yyyy') as d_pajak,
            a.i_bagian, a.id_customer, a.e_customer_name, a.v_kotor, a.v_diskon, a.n_ppn, a.v_ppn, a.v_dpp_new, a.v_dpp, a.v_bersih, a.e_remark, a.i_status, c.e_bagian_name,
            coalesce(a.v_meterai,0) as v_meterai,
            coalesce(com.v_meterai_limit,0) as v_meterai_limit,
            com.f_plus_meterai,
            b.f_meterai, e_area, e_sales,
            a.f_insentif, a.f_masalah,
            a.id_jenis_pph, p.e_jenis_name, a.n_tarif_pph, a.v_tarif_pph
            from tm_nota_penjualan a
            inner join tr_customer b on (a.id_customer = b.id)
            inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
            inner join public.company com ON (com.id = a.id_company)
            left join tr_salesman s on (s.id = a.id_salesman)
            left join tr_area ar on (ar.id = a.id_area)
            LEFT JOIN tr_jenis_pph p ON p.id = a.id_jenis_pph
            where a.id = '$id'
      ", FALSE);
        return $this->db->get();
    }

    function get_item_edit($id_nota)
    {
        /* $idcompany  = $this->session->userdata('id_company');
        $this->db->select("
        a.id id_document_refferensi, a.id_document, b.i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, c.i_product_base, c.e_product_basename,
        round(a.n_quantity,2) as n_quantity_sj, round(d.n_quantity,2) AS n_quantity,
        d.v_price, d.n_diskon1, d.v_diskon1, d.n_diskon2, d.v_diskon2,  d.n_diskon3, d.v_diskon3,
        d.v_diskon_tambahan, d.v_diskon_total, d.v_total, d.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tr_product_base c on (a.id_product = c.id and a.id_company = c.id_company)
        inner join tm_nota_penjualan_item d on (d.id_document_reff = a.id)
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        where d.id_document = '$id_nota' and d.id_company = '$idcompany' AND d.n_quantity > 0
        order by b.id , c.e_product_basename
      ", FALSE);
        return $this->db->get(); */

        /* return $this->db->query(
            "SELECT a.*, coalesce(a.i_product_jasa, b.i_product_base) AS i_product,
            CASE WHEN a.e_table_name = 'tr_product_base' THEN
                trim(concat(coalesce(coalesce(a.e_product_jasa_name, b.e_product_basename),m.e_material_name),' - ',coalesce(c.e_color_name,''), ' - ', COALESCE(s.e_size_name, '')))
            ELSE
                coalesce(a.e_product_jasa_name, m.e_material_name)
            END AS e_product_name, coalesce(ab.i_document_new, ab.i_document) AS i_document, to_char(ab.d_document,'dd-mm-yyyy') AS d_document
            FROM tm_sj_item a
            INNER JOIN tm_nota_penjualan_item aa ON (aa.id_document_reff = a.id)
            INNER JOIN tm_sj ab ON (ab.id = a.id_document)
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            WHERE aa.id_document IN ($id_nota) AND a.n_quantity > 0
            ORDER BY a.id_document, a.id"
        ); */

        return $this->db->query(
            "SELECT aa.*, a.id_document as id_document_sj, coalesce(aa.i_product_jasa, b.i_product_base) AS i_product,
                CASE WHEN a.e_table_name = 'tr_product_base' THEN
                    trim(concat(coalesce(coalesce(a.e_product_jasa_name, b.e_product_basename),m.e_material_name),' - ',coalesce(c.e_color_name,''), ' - ', COALESCE(s.e_size_name, '')))
                ELSE
                    coalesce(a.e_product_jasa_name, m.e_material_name)
                END AS e_product_name, coalesce(ab.i_document_new, ab.i_document) AS i_document, to_char(ab.d_document,'dd-mm-yyyy') AS d_document,
                coalesce(ac.i_referensi, ad.i_referensi_om) AS i_referensi_opom
            FROM tm_sj_item a
            INNER JOIN tm_nota_penjualan_item aa ON (aa.id_document_reff = a.id)
            INNER JOIN tm_sj ab ON (ab.id = a.id_document)
            LEFT JOIN tm_spb ac ON (ac.id = ab.id_document_reff AND ab.e_table_name = 'tm_spb')
            LEFT JOIN tm_spj ad ON (ad.id = ab.id_document_reff AND ab.e_table_name = 'tm_spj')
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            WHERE aa.id_document IN ($id_nota) AND aa.n_quantity > 0
            ORDER BY a.id_document, a.id"
        );
    }

    public function baca_header($id, $id_customer)
    {
        return $this->db->query("SELECT DISTINCT
                a.id,
                a.id_company,
                coalesce(a.i_document_new, a.i_document) as i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                to_char(a.d_terima_faktur, 'dd-mm-yyyy') AS d_terima_faktur,
                to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') AS d_jatuh_tempo,
                a.i_bagian,
                e.e_bagian_name,
                c.i_bagian AS ibagian_reff,
                ca.id_document_reff,
                c.i_document AS i_referensi_do,
                to_char(c.d_document, 'dd-mm-yyyy') AS d_referensi,
                a.id_customer,
                i_customer,
                b.e_customer_name,
                e_city_name,e_customer_address,
                a.i_status,
                d.e_status_name,
                a.e_remark,
                a.n_customer_toplength,
                coalesce(a.v_diskon,0) as v_diskon,
                coalesce(a.v_kotor,0) as v_kotor,
                coalesce(a.v_ppn,0) as v_ppn,
                coalesce(a.v_bersih,0) as v_bersih,
                coalesce(a.v_dpp,0) as v_dpp,
                f.e_jenis_spb,
                f.id as id_spb,
                f.n_ppn,
                id_jenis_barang_keluar,
                f.i_document as i_referensi_op,
                coalesce(a.v_meterai,0) as v_meterai,
                coalesce(a.v_meterai_sisa,0) as v_meterai_sisa,
                com.name,
                coalesce(com.v_meterai,0) as v_meterai_root,
                coalesce(com.v_meterai_limit,0) as v_meterai_limit,
                com.f_plus_meterai,
                com.logo
            FROM
                tm_nota_penjualan a
            INNER JOIN tm_nota_penjualan_item ab ON
                ab.id_document = a.id
            INNER JOIN tm_sj_item ca ON
                ca.id = ab.id_document_reff
            INNER JOIN tr_customer b ON
                a.id_customer = b.id
                AND a.id_company = b.id_company
            INNER JOIN tm_sj c ON
                ca.id_document = c.id
                AND a.id_company = c.id_company
            INNER JOIN tm_spb f ON
                f.id = c.id_document_reff
            INNER JOIN tr_status_document d ON
                d.i_status = a.i_status
            INNER JOIN tr_bagian e ON
                e.i_bagian = a.i_bagian
                AND a.id_company = e.id_company
            INNER JOIN tr_city h ON
                (h.id = b.id_city)
            INNER JOIN public.company com ON
                (com.id = a.id_company)
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    public function baca_header_cetak_grouped($id)
    {
        $cte = <<<SQL
            SELECT DISTINCT
                a.id,
                /* a.id_company, */
                coalesce(a.i_document_new,a.i_document) as i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                /* to_char(a.d_terima_faktur, 'dd-mm-yyyy') AS d_terima_faktur, */
                /* to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') AS d_jatuh_tempo, */
                /* a.i_bagian,
                e.e_bagian_name,
                c.i_bagian AS ibagian_reff,
                ca.id_document_reff, */
                coalesce(c.i_document_new,c.i_document) AS i_referensi_do,
                to_char(c.d_document, 'dd-mm-yyyy') AS d_referensi,
                /* a.id_customer, */
                i_customer,
                b.e_customer_name,
                e_city_name,e_customer_address,
                /* a.i_status,
                d.e_status_name,
                a.e_remark, */
                b.n_customer_toplength,
                coalesce(b.n_top_print::varchar, '-') as n_top_print,
                b.i_customer_npwp,
                coalesce(a.v_diskon,0) as v_diskon,
                coalesce(a.v_kotor,0) as v_kotor,
                coalesce(a.v_ppn,0) as v_ppn,
                coalesce(a.v_bersih,0) as v_bersih,
                coalesce(a.v_dpp_new, a.v_dpp) as v_dpp_new,
                a.v_dpp,
                /* f.e_jenis_spb,
                f.id as id_spb, */
                c.n_ppn,
                /* f.id_jenis_barang_keluar, */
                coalesce(f.i_referensi,ff.i_referensi_om) as i_referensi_op,
                coalesce(a.v_meterai,0) as v_meterai,
                coalesce(a.v_meterai_sisa,0) as v_meterai_sisa,
                com.name,
                coalesce(com.v_meterai,0) as v_meterai_root,
                coalesce(com.v_meterai_limit,0) as v_meterai_limit,
                com.f_plus_meterai,
                com.logo,
                f1.i_sales,
                b.f_meterai,
                cp.f_plus_ppn
            FROM tm_nota_penjualan a
            INNER JOIN public.company cp ON (cp.id = a.id_company)
            INNER JOIN tm_nota_penjualan_item ab ON ab.id_document = a.id
            INNER JOIN tm_sj_item ca ON ca.id = ab.id_document_reff
            INNER JOIN tr_customer b ON a.id_customer = b.id AND a.id_company = b.id_company
            INNER JOIN tm_sj c ON ca.id_document = c.id AND a.id_company = c.id_company
            LEFT JOIN tm_spb f ON (f.id = c.id_document_reff AND c.e_table_name = 'tm_spb')
            LEFT JOIN tm_spj ff ON (ff.id = c.id_document_reff AND c.e_table_name = 'tm_spj')
            INNER JOIN tr_salesman f1 ON f1.id = a.id_salesman
            LEFT JOIN tr_city h ON h.id = b.id_city
            INNER JOIN public.company com ON com.id = a.id_company
            WHERE a.id = '$id' AND ab.n_quantity > 0
        SQL;

        $sql = <<<SQL
            WITH CTE AS ($cte)
            SELECT i_document, d_document, i_customer, e_customer_name, e_city_name, e_customer_address, i_customer_npwp, name, logo,
                /* d_jatuh_tempo, */
                v_diskon, v_kotor, v_ppn, v_bersih, v_dpp, v_dpp_new, v_meterai, n_ppn,
                n_customer_toplength, n_top_print, i_sales,
                v_meterai, v_meterai_limit, f_plus_meterai, f_meterai, f_plus_ppn,
                string_agg(i_referensi_do, ', ') i_referensi_do,
                string_agg(DISTINCT i_referensi_op, ', ') i_referensi_op
            FROM CTE
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function baca_detail_cetak($id)
    {
        return $this->db->query("
            SELECT
                a.*,
                b.*,
                c.i_product_base,
                c.e_product_basename,
                co.e_color_name,
                c.i_satuan_code,
                ss.e_remark AS e_size_remark
            FROM
                tm_nota_penjualan_item a
            JOIN tm_nota_penjualan b on b.id = a.id_document
            JOIN tr_product_base c on a.id_product = c.id
            JOIN tr_satuan s on s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
            JOIN tr_color co on c.i_color = co.i_color AND c.id_company = co.id_company
            LEFT JOIN tr_size ss ON ss.id = c.id_size
            where b.id = '$id' AND a.n_quantity > 0
        ", FALSE);
    }

    public function baca_detail_cetak_grouped($id, $d_document)
    {
        $excluded_ids = [78288, 78289, 78395, 78422, 6811];
        if (formatYmd($d_document) < periode_perubahan_hitungan() && !in_array($id, $excluded_ids)) {
            $sql = <<<SQL
                SELECT
                    c.i_product_base,
                    c.e_product_basename,
                    c.i_satuan_code,
                    a.v_price,
                    SUM(a.n_quantity) AS n_quantity,
                    SUM(a.v_total) AS v_total
                FROM
                    tm_nota_penjualan_item a
                JOIN tm_nota_penjualan b on b.id = a.id_document
                JOIN tr_product_base c on a.id_product = c.id
                JOIN tr_satuan s on s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
                where b.id = '$id' AND a.n_quantity > 0
                GROUP BY 1,2,3,4
            SQL;
        } else {
            $sql = <<<SQL
                /* SELECT i_product_base, e_product_basename, i_satuan_code, v_price, n_quantity, v_gross AS v_total FROM f_perhitungan_nota_item(0, '$id') WHERE n_quantity > 0 ORDER BY 1 */
                SELECT i_product_base, e_product_basename, i_satuan_code, v_price, n_quantity, v_gross AS v_total FROM f_perhitungan_nota_item_by_id_coretax('$id') WHERE n_quantity > 0 ORDER BY 1
            SQL;
        }
        return $this->db->query($sql, FALSE);
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/
    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_nota_penjualan');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  GET ID DOKUMEN  ----------*/
    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_nota_penjualan');
        return $this->db->get()->row()->id + 1;
    }

    public function running_number_new($ddocument, $id_area)
    {
        $tahun = format_Y($ddocument);
        $thbl = format_ym($ddocument);
        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, null, $id_area);
        }
        if (e_running_number_type() == 'distributor_lama') {
            $kode_area = $this->db->query("SELECT i_area FROM tr_area WHERE id = '$id_area'")->row()->i_area;
            $kode = 'FP';
            $query = $this->db->query(
                "SELECT max(right(i_document_new, 5))
            FROM tm_nota_penjualan
            WHERE
                i_status <> '5'
                AND id_company = $this->company
                AND to_char (d_document, 'yyyy') = '$tahun'
                AND id_area = '$id_area' "
            );
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no = $row->max;
                }
                $number = $no + 1;
                settype($number, "string");
                $n = strlen($number);
                while ($n < 5) {
                    $number = "0" . $number;
                    $n = strlen($number);
                }
                $number = $kode . "-" . $thbl . "-" . $kode_area . $number;
                return $number;
            } else {
                $number = "00001";
                $nomer  = $kode . "-" . $thbl . "-" . $kode_area . $number;
                return $nomer;
            }
        } elseif (e_running_number_type() == 'produksi_lama') {
            $query = $this->db->query(
                "SELECT max(right(i_document_new, 5))
            FROM tm_nota_penjualan
            WHERE
                i_status <> '5'
                AND id_company = $this->company
                AND to_char (d_document, 'yyyy') = '$tahun'"
            );
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no = $row->max;
                }
                $number = $no + 1;
                settype($number, "string");
                $n = strlen($number);
                while ($n < 5) {
                    $number = "0" . $number;
                    $n = strlen($number);
                }
                $number = $tahun . $number;
                return $number;
            } else {
                $number = "00001";
                $nomer  = $tahun . $number;
                return $nomer;
            }
        }
    }

    public function create_header(
        $id,
        $idocument,
        $ddocument,
        $ibagian,
        $id_customer,
        $e_customer_name,
        $f_pkp,
        $n_top,
        $djatuhtempo,
        $eremark,
        $id_area,
        $id_salesman,
        $f_jasa,
        $f_insentif,
        $f_masalah,
        $id_jenis_pph = null,
        $n_tarif_pph = 0,
        $v_tarif_pph = 0
    ) {
        $idocument = $this->runningnumber(format_ym($ddocument), format_Y($ddocument), $ibagian);
        $runnimg_number_new = /* (e_running_number_type() == 'normal') ? null : */ $this->running_number_new($ddocument, $id_area);
        $return_document = /* (e_running_number_type() == 'normal') ? $idocument : */ $runnimg_number_new;
        $data = array(
            'id'                    => $id,
            'id_company'            => $this->company,
            'i_document'            => $idocument,
            'i_document_new'        => $runnimg_number_new,
            'd_document'            => $ddocument,
            'i_bagian'              => $ibagian,
            'id_customer'           => $id_customer,
            'e_customer_name'       => $e_customer_name,
            'n_customer_toplength'  => $n_top,
            'd_jatuh_tempo'         => $djatuhtempo,
            'e_remark'              => $eremark,
            'd_entry'               => current_datetime(),
            'id_area'               => $id_area,
            'id_salesman'           => $id_salesman,
            'f_jasa'                => $f_jasa,
            'f_insentif'            => $f_insentif,
            'f_masalah'             => $f_masalah,
            'n_tarif_pph' => $n_tarif_pph,
            'v_tarif_pph' => $v_tarif_pph,
        );


        if ((int) $id_jenis_pph > 0) {
            $data['id_jenis_pph'] = $id_jenis_pph;
        }

        $this->db->insert('tm_nota_penjualan', $data);
        return $return_document;
    }

    public function cek_by_sj($id_sj)
    {
        if (!is_array($id_sj)) {
            $id_sj = [$id_sj];
        }
        return $this->db
        ->select('a.id')
        ->from('tm_nota_penjualan_item a')
        ->join('tm_nota_penjualan b', 'b.id = a.id_document', 'inner')
        ->where_in('a.id_document_reff', $id_sj)
        ->where_in('b.i_status', ['1', '2', '3', '6'])
        ->get();
    }

    public function crete_item($id, $id_item)
    {
        $this->db->query(
            "INSERT INTO produksi.tm_nota_penjualan_item
            (id_company, id_document, id_document_reff, id_product, n_quantity, v_price, n_diskon1, n_diskon2, n_diskon3, n_diskon4, e_remark, e_table_name, i_product_jasa, e_product_jasa_name)
            SELECT id_company, '$id' AS id_document, id, id_product, n_quantity, v_price, n_diskon1, n_diskon2, n_diskon3, n_diskon4, e_remark, e_table_name, i_product_jasa, e_product_jasa_name FROM tm_sj_item WHERE id = '$id_item'"
        );
    }

    public function insertheader($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih, $id_area, $id_salesman)
    {
        // otomatis generate i_faktur_komersial
        $i_faktur_komersial = $this->generate_faktur_komersial($this->company, format_Y($ddocument));
        $idocument = $this->runningnumber(format_ym($ddocument), format_Y($ddocument), $ibagian);
        $runnimg_number_new = /* (e_running_number_type() == 'normal') ? null : */ $this->running_number_new($ddocument, $id_area);

        $data = array(
            'id'                    => $id,
            'id_company'            => $this->company,
            'i_document'            => $idocument,
            'i_document_new'        => $runnimg_number_new,
            'd_document'            => $ddocument,
            'i_bagian'              => $ibagian,
            'id_customer'           => $id_customer,
            'e_customer_name'       => $e_customer_name,
            'd_terima_faktur'       => $dreceivefaktur,
            'n_customer_toplength'  => $n_customer_toplength,
            'd_jatuh_tempo'         => $djatuhtempo,
            'i_pajak'               => $ipajak,
            'd_pajak'               => $dpajak,
            /* 'v_kotor'               => $vkotor,
            'v_diskon'              => $vdiskon,
            'v_dpp'                 => $vdpp,
            'v_ppn'                 => $vppn,
            'v_bersih'              => $vbersih,
            'v_sisa'                => $vbersih, */
            'e_remark'              => $eremark,
            'd_entry'               => current_datetime(),
            'i_faktur_komersial'    => $i_faktur_komersial,
            'id_area'               => $id_area,
            'id_salesman'           => $id_salesman
        );
        $this->db->insert('tm_nota_penjualan', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/
    public function insertdetail($id, $id_document, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark)
    {
        $data = array(
            'id_company'        => $this->company,
            'id_document'       => $id,
            'id_document_reff'  => $id_document,
            'id_product'        => $idproduct,
            'n_quantity'        => $nquantity,
            'v_price'           => $vprice,
            'n_diskon1'         => $ndiskon1,
            'n_diskon2'         => $ndiskon2,
            'n_diskon3'         => $ndiskon3,
            /* 'v_diskon1'         => $vdiskon1,
            'v_diskon2'         => $vdiskon2,
            'v_diskon3'         => $vdiskon3, */
            'v_diskon_tambahan' => $vdiskonplus,
            /* 'v_diskon_total'    => $vtotaldiskon, */
            /* 'v_total'           => $vtotal, */
            'e_remark'          => $eremark,
        );
        $this->db->insert('tm_nota_penjualan_item', $data);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/
    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_nota_penjualan');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian <>', $ibagianold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function updateheader($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih, $f_insentif, $f_masalah)
    {

        $data = array(
            /* 'i_document'            => $idocument,
            'd_document'            => $ddocument,
            'i_bagian'              => $ibagian,
            'id_customer'           => $id_customer,
            'e_customer_name'       => $e_customer_name,
            'd_terima_faktur'       => $dreceivefaktur,
            'n_customer_toplength'  => $n_customer_toplength,
            'd_jatuh_tempo'         => $djatuhtempo,
            'i_pajak'               => $ipajak,
            'd_pajak'               => $dpajak, */
            /* 'v_kotor'               => $vkotor,
            'v_diskon'              => $vdiskon,
            'v_dpp'                 => $vdpp,
            'v_ppn'                 => $vppn,
            'v_bersih'              => $vbersih,
            'v_sisa'                => $vbersih, */
            'e_remark'              => $eremark,
            'f_insentif'            => $f_insentif,
            'f_masalah'             => $f_masalah,
            'd_update'              => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data);
    }

    public function updateheader_meterai($id)
    {
        // get updated data, harus dijalankan setelah transaction commit
        $sql = "SELECT * FROM tm_nota_penjualan WHERE id=$id";
        $header = $this->db->query($sql)->row();

        // tentukan nilai meterai dari 3 kondisi
        $is_company_meterai = $this->get_company()->f_plus_meterai;

        $company_meterai_limit = $this->get_company()->v_meterai_limit;
        $is_over_limit = ((float) $header->v_kotor > (float) $company_meterai_limit) ? TRUE : FALSE;

        $is_customer_meterai = $this->get_customer_by_id($header->id_customer)->f_meterai;

        if ($is_company_meterai == 't' and $is_over_limit and $is_customer_meterai == 't') {
            $v_meterai = $header->v_meterai;

            // update data
            // $sql = "UPDATE tm_nota_penjualan SET v_meterai = $v_meterai, v_meterai_sisa = v_meterai WHERE id = $id";
            // $this->db->query($sql);

            /** dilakukan di trigger database */
        }
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/
    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_nota_penjualan_item');
    }

    /* ----------------------- GET NAMA STATUS ----------------*/
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {

        /* if ($istatus == '6') {
            $this->db->query("update tm_sj set f_nota_created = 't' where id in (select id_document_reff from tm_nota_penjualan_item where id_document = '$id')", false);

            $this->db->query("update tm_sj_item set n_quantity_sisa = 0 where id_document in (select distinct(id_document_reff) from tm_nota_penjualan_item where id_document = '$id')", false);
        }

        if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data); */
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query(
                "SELECT b.i_menu , to_char(a.d_document,'yyyy') as tahun, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
                FROM tm_nota_penjualan a
				INNER JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2,3
            ",
                FALSE
            )->row();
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
                $this->db->query("DELETE from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $this->db->query(
                        "UPDATE tm_sj SET f_nota_created = 't' WHERE id IN (
                            SELECT DISTINCT id_document FROM tm_sj_item WHERE id IN (
                                SELECT id_document_reff FROM tm_nota_penjualan_item WHERE id_document = '$id'
                            )
                        )",
                        false
                    );
                    $this->db->query(
                        "UPDATE tm_sj_item SET n_quantity_sisa = 0 WHERE id in (
                            SELECT id_document_reff FROM tm_nota_penjualan_item WHERE id_document = '$id'
                        )",
                        false
                    );

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => $now,
                        /* 'i_faktur_komersial' => $i_faktur_komersial */
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_nota_penjualan');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data);
    }

    public function get_ppn($date)
    {
        return $this->db->query("SELECT n_tax FROM public.tr_tax_amount WHERE f_active = 't' AND '$date' BETWEEN d_start AND d_finish")->row()->n_tax;
    }

    public function generate_faktur_komersial($id_company = null, $tahun = null)
    {
        /** result format FK-2402-04857, FK-2403-05394 */
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $prefix = 'FK';
        $year = ($tahun == null) ? date('Y') : $tahun;
        $sequence = 1;

        $sql = <<<SQL
            SELECT COALESCE (
                    MAX(SPLIT_PART(i_faktur_komersial, '-', 3)::INT)
                , 0)::INT
                AS max
            FROM tm_nota_penjualan a
            WHERE id_company = '$id_company'
            AND to_char(d_document, 'YYYY') = '$year'
            AND i_status = '6'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        if ($max != null) {
            $sequence = $max + 1;
        }

        $periode = date('ym');
        $sequence = sprintf('%06d', $sequence);

        return "$prefix-$periode-$sequence";
    }

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_nota_penjualan SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id");
    }

    public function get_company()
    {
        $sql = "SELECT * FROM public.company WHERE id='" . $this->id_company . "'";
        return $this->db->query($sql)->row();
    }

    public function get_customer_by_id($id)
    {
        $sql = "SELECT * FROM tr_customer WHERE id=$id";
        return $this->db->query($sql)->row();
    }

    public function get_list_supplier_group($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_supplier_group, e_supplier_group_name FROM tr_supplier_group WHERE f_status_cari = 't' AND id_company = $id_company";
        return $this->db->query($sql);
    }

    public function get_current_tax($date)
    {
        $sql = "SELECT * FROM tr_tax_amount WHERE '$date' BETWEEN d_start AND d_finish";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return null;
    }

    public function get_data_header_sj($id)
    {
        return $this->db->query(
            "SELECT a.e_customer_name, g.e_bagian_name, a.i_document, a.d_document, coalesce(j.i_referensi_om,b.i_referensi) AS i_document_om,  coalesce(j.i_referensi_sj,'-') AS i_document_sj, coalesce(j.d_referensi_om, b.d_document) AS d_document_om,
            coalesce(a.v_kotor,0) AS v_kotor, coalesce(a.v_diskon,0) AS v_diskon, coalesce(a.v_dpp,0) AS v_dpp, coalesce(coalesce(a.v_dpp_new,a.v_dpp),0) AS v_dpp_new, coalesce(a.v_ppn,0) AS v_ppn, coalesce(a.v_bersih,0) AS v_bersih
            FROM tm_sj a
            INNER JOIN tr_customer d ON (d.id = a.id_customer)
            INNER JOIN tr_bagian g ON (g.i_bagian = a.i_bagian AND a.id_company = g.id_company)
            LEFT JOIN tm_spj j ON (j.id = a.id_document_reff AND a.e_table_name = 'tm_spj')
            LEFT JOIN tm_spb b ON (b.id = a.id_document_reff AND a.e_table_name = 'tm_spb')
            WHERE a.id = '$id'"
        );
    }

    public function get_data_detail_sj($id)
    {
        return $this->db->query(
            "SELECT a.n_quantity, coalesce(coalesce(a.i_product_jasa,b.i_product_base),m.i_material) AS i_product,
            coalesce(coalesce(a.e_product_jasa_name,b.e_product_basename),m.e_material_name) AS e_product_name,
            COALESCE(c.e_color_name,'-') AS e_color_name, COALESCE (s.e_size_name,'-') AS e_size_name,
            coalesce(a.v_price,0) AS v_price, coalesce(a.v_total,0) AS v_total
            FROM tm_sj_item a
            INNER JOIN tm_sj d ON (d.id = a.id_document)
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            WHERE a.id_document = '$id'
            ORDER BY 2, 1, a.id"
        );
    }

    public function cek_data_sj($id_sj)
    {
        return $this->db->query("SELECT id_customer, d_document, count(*) AS jml FROM tm_sj WHERE id IN ($id_sj) GROUP BY 1,2");
    }

    public function get_list_customer()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_customer, e_customer_name) AS no_urut,
                    i_customer,
                    e_customer_name,
                    i_harga,
                    e_harga
                FROM tr_customer a
                inner join tr_harga_kode b on b.id = a.id_harga_kode and b.id_company = a.id_company
                WHERE
                    a.id_company = $this->id_company
                    AND a.f_status = 't'
            )
            SELECT
                'Customer' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Customer', upper(i_customer),
                        'Nama Customer', upper(e_customer_name),
                        'Kode Harga', upper(i_harga),
                        'Nama Harga', upper(e_harga)
                    )
                    order by i_customer, e_customer_name, i_harga, e_harga
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_sales()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_sales, e_sales) AS no_urut,
                    i_sales,
                    e_sales
                FROM tr_salesman
                WHERE
                    id_company = $this->id_company
                    AND f_status = 't'
            )
            SELECT
                'Sales' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Sales', upper(i_sales),
                        'Nama Sales', upper(e_sales)
                    )
                    order by i_sales, e_sales
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_area()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_area, e_area) AS no_urut,
                    i_area,
                    e_area
                FROM tr_area
                WHERE
                    $this->id_company = ANY(id_company)
                    AND f_status = 't'
            )
            SELECT
                'Area' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Area', upper(i_area),
                        'Nama Area', upper(e_area)
                    )
                    order by i_area, e_area
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_harga_kode()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_harga, e_harga) AS no_urut,
                    i_harga,
                    e_harga
                FROM tr_harga_kode
                WHERE
                    id_company = $this->id_company
                    AND f_status = 't'
            )
            SELECT
                'Harga Kode' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Harga', upper(i_harga),
                        'Nama Harga', upper(e_harga)
                    )
                    order by i_harga, e_harga
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_jenis_barang_keluar()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY e_jenis_name) AS no_urut,
                    e_jenis_name
                FROM tr_jenis_barang_keluar
            )
            SELECT
                'Harga Kode' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Nama Harga', upper(e_jenis_name)
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_product_base()
    {
        $session_f_jasa = $this->session->userdata('f_jasa');
        if ($session_f_jasa == 't') {
            $sql = <<<SQL
                WITH cte AS (
                    SELECT
                        ROW_NUMBER() OVER (ORDER BY i_product_base, e_product_basename) AS no_urut,
                        concat(i_product_base, a.i_document, e_jenis_produk, e_color_name, e_size_name) as i_product_base,
                        e_product_basename
                    FROM (
                        select a.id, a.i_document, a.d_document, ab.id_product_base as id_product, d.i_product_base as i_product_base, concat(d.e_product_basename, ' - ', e.e_color_name, ' - ', f.e_size_name) as e_product_basename, e.e_color_name, f.e_size_name, 'JADI' as e_jenis_produk
                        from tm_order_makloon_barang_jadi a
                        inner join tm_order_makloon_barang_jadi_item ab on ab.id_document = a.id
                        inner join tr_type_makloon b on b.id = a.id_type_makloon
                        inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                        inner join tr_product_base d on d.id = ab.id_product_base
                        inner join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                        inner join tr_size f on f.id = d.id_size
                        inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                        inner join tr_supplier h on h.id = a.id_supplier
                        where i_status = '6' and h.id_company_erp = $this->id_company
                        union all
                        select a.id, a.i_document, a.d_document, ab.id_material as id_product, d.i_material as i_product_base, concat(d.e_material_name, ' - - - -') as e_product_basename, '-' as e_color_name, '-' as e_size_name, 'MATERIAL' as e_jenis_produk
                        from tm_order_makloon_material a
                        inner join tm_order_makloon_material_item ab on ab.id_document = a.id
                        inner join tr_type_makloon b on b.id = a.id_type_makloon
                        inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                        inner join tr_material d on d.id = ab.id_material
                        inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                        inner join tr_supplier h on h.id = a.id_supplier
                        where i_status = '6' and h.id_company_erp = $this->id_company
                        order by 1,2,3,4
                    ) a
                )
                SELECT
                    'Product Base' as title,
                    json_agg(
                        json_build_object(
                            'No', no_urut,
                            'Kode Product Base', upper(i_product_base),
                            'Nama Product Base', upper(e_product_basename)
                        )
                        order by no_urut
                    ) result
                FROM cte
            SQL;
        } else {
            $where_company = ($session_f_jasa != 't') ? "WHERE a.id_company = $this->id_company" : "";
            $sql = <<<SQL
                WITH cte AS (
                    SELECT
                        ROW_NUMBER() OVER (ORDER BY i_product_base, e_product_basename) AS no_urut,
                        concat(i_product_base, e_color_name, e_size_name) as i_product_base,
                        e_product_basename
                    FROM (
                        SELECT
                            i_product_base,
                            concat(e_product_basename, ' - ', e_color_name, ' - ', e_size_name) as e_product_basename,
                            e_color_name,
                            e_size_name
                        FROM tr_product_base a
                        inner join tr_color b on (b.i_color = a.i_color and b.id_company = a.id_company)
                        inner join tr_size c on (c.id = a.id_size)
                        $where_company
                        UNION ALL
                        SELECT
                            i_material as i_product_base,
                            e_material_name as e_product_basename,
                            '-' as e_color_name,
                            '-' as e_size_name
                        FROM tr_material a
                        $where_company
                        ORDER BY 1,2
                    ) a
                )
                SELECT
                    'Product Base' as title,
                    json_agg(
                        json_build_object(
                            'No', no_urut,
                            'Kode Product Base', upper(i_product_base),
                            'Nama Product Base', upper(e_product_basename)
                        )
                        order by no_urut
                    ) result
                FROM cte
            SQL;
        }
        return $this->db->query($sql);
    }

    public function get_list_color()
    {
        $where_company = ($this->session->userdata('f_jasa') != 't') ? "AND id_company = $this->id_company" : "";

        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_color, e_color_name) AS no_urut,
                    i_color,
                    e_color_name
                FROM (
                    SELECT
                        DISTINCT
                        i_color,
                        e_color_name
                    FROM tr_color
                    WHERE
                        f_status = 't' $where_company
                ) a
            )
            SELECT
                'Color' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Color', coalesce(upper(i_color), '-'),
                        'Nama Color', coalesce(upper(e_color_name), '-')
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_size()
    {
        $where_company = ($this->session->userdata('f_jasa') != 't') ? "AND id_company = $this->id_company" : "";

        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_size, e_size_name) AS no_urut,
                    i_size,
                    e_size_name
                FROM (
                    SELECT
                        DISTINCT
                        i_size,
                        e_size_name
                    FROM tr_size
                    WHERE
                        f_status = 't' $where_company
                ) a
            )
            SELECT
                'Size' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Size', coalesce(upper(i_size), '-'),
                        'Nama Size', coalesce(upper(e_size_name), '-')
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_bagian_realisasi()
    {
        $where_company = ($this->session->userdata('f_jasa') != 't') ? "AND id_company = $this->id_company" : "";

        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_bagian, e_bagian_name) AS no_urut,
                    i_bagian,
                    e_bagian_name
                FROM (
                    SELECT
                        DISTINCT
                        i_bagian,
                        e_bagian_name
                    FROM tr_bagian
                    WHERE
                        f_status = 't' and f_realisasi = 't' $where_company
                ) a
            )
            SELECT
                'Bagian Realisasi' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Bagian', coalesce(upper(i_bagian), '-'),
                        'Nama Bagian', coalesce(upper(e_bagian_name), '-')
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function default_i_bagian_spbj()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_SPBJ' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function default_i_bagian_sj()
    {
        $i_type_sj = ($this->session->userdata('f_jasa') == 't') ? $this->I_TYPE_SJ_JASA : $this->I_TYPE_SJ;
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$i_type_sj' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function default_i_bagian_nota()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_NOTA' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function cek_nota_exists($i_nota, $id_company)
    {
        $sql = <<<SQL
            SELECT id FROM tm_nota_penjualan WHERE i_document_new = '$i_nota' AND id_company = $id_company AND i_status <> '5'
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_om_exists($id_company)
    {
        $sql = <<<SQL
            aselect a.i_document from tm_order_makloon_barang_jadi a
            inner join tr_supplier h on h.id = a.id_supplier
            where i_status = '6' and h.id_company_erp = $id_company
            union all
            select a.i_document from tm_order_makloon_material a
            inner join tr_supplier h on h.id = a.id_supplier
            where i_status = '6' and h.id_company_erp = $id_company
            order by 1
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_nota_exists($id_company)
    {
        $sql = <<<SQL
            SELECT i_document_new FROM tm_nota_penjualan WHERE id_company = $id_company AND i_status <> '5'
        SQL;

        return $this->db->query($sql);
    }

    public function cek_sj_exists($i_sj, $id_company)
    {
        $sql = <<<SQL
            SELECT id FROM tm_sj WHERE i_document_new = '$i_sj' AND id_company = $id_company AND i_status <> '5'
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_sj_exists($id_company)
    {
        $sql = <<<SQL
            SELECT i_document_new FROM tm_sj WHERE id_company = $id_company AND i_status <> '5'
        SQL;

        return $this->db->query($sql);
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

        $this->restart_sequence();

        $sql_data_upload = <<<SQL
            BEGIN WORK;
            LOCK TABLE tm_spb, tm_sj, tm_nota_penjualan IN EXCLUSIVE MODE;
            WITH DATA_UPLOAD ($keys_data_upload) AS (VALUES $values_data_upload)
            , spb_base as (
                SELECT DISTINCT ON (i_sj, i_customer, a.i_area, a.i_sales)
                    a.*,
                    b.id as id_customer,
                    b.e_customer_name,
                    b.n_customer_toplength,
                    c.id as id_harga_kode,
                    d.id as id_area,
                    e.id as id_sales,
                    f.id as id_jenis_barang_keluar
                FROM DATA_UPLOAD a
                inner join tr_customer b on trim(upper(b.i_customer)) = trim(upper(a.i_customer)) and b.id_company = a.id_company::int
                inner join tr_harga_kode c on /* trim(upper(c.i_harga)) = trim(upper(a.i_harga)) */ c.id = b.id_harga_kode and c.id_company = a.id_company::int
                inner join tr_area d on /* trim(upper(d.i_area)) = trim(upper(a.i_area)) */ d.id = b.id_area and a.id_company::int = any(d.id_company)
                inner join tr_salesman e on trim(upper(e.i_sales)) = trim(upper(a.i_sales)) and e.id_company = a.id_company::int
                inner join tr_jenis_barang_keluar f on trim(upper(f.e_jenis_name)) = trim(upper(a.e_jenis_name))
                ORDER BY i_sj, i_customer, a.i_area, a.i_sales asc
            ), nota_base as (
                SELECT DISTINCT ON (i_nota, i_customer, a.i_area, a.i_sales)
                    a.*,
                    b.id as id_customer,
                    b.e_customer_name,
                    b.n_customer_toplength,
                    c.id as id_harga_kode,
                    d.id as id_area,
                    e.id as id_sales,
                    f.id as id_jenis_barang_keluar
                FROM DATA_UPLOAD a
                inner join tr_customer b on trim(upper(b.i_customer)) = trim(upper(a.i_customer)) and b.id_company = a.id_company::int
                inner join tr_harga_kode c on /* trim(upper(c.i_harga)) = trim(upper(a.i_harga)) */ c.id = b.id_harga_kode and c.id_company = a.id_company::int
                inner join tr_area d on /* trim(upper(d.i_area)) = trim(upper(a.i_area)) */ d.id = b.id_area and a.id_company::int = any(d.id_company)
                inner join tr_salesman e on trim(upper(e.i_sales)) = trim(upper(a.i_sales)) and e.id_company = a.id_company::int
                inner join tr_jenis_barang_keluar f on trim(upper(f.e_jenis_name)) = trim(upper(a.e_jenis_name))
                ORDER BY i_nota, i_customer, a.i_area, a.i_sales asc
            ), INSERT_SPB AS (
                INSERT INTO tm_spb(
                    id_company, i_document, d_document, i_bagian, id_customer, id_harga_kode, id_area, id_salesman, i_referensi, i_status, e_approve, d_approve, e_remark, d_entry, i_approve_urutan, e_jenis_spb, d_approve_keuangan, e_approve_keuangan, id_jenis_barang_keluar, n_ppn, d_approve_as, e_approve_as, e_approve_other, d_approve_other, d_check, e_check
                )
                select
                    a.id_company::int,
                    concat(
                        l1.updated,
                        LPAD((ROW_NUMBER() OVER(PARTITION BY to_char(a.d_spb_sj_nota::date, 'YYYY-MM') ORDER BY d_spb_sj_nota)+coalesce(l2.max_number,1))::TEXT, 6, '0')
                    ) AS i_document, a.d_spb_sj_nota::date AS d_document, a.i_bagian_spb AS i_bagian, a.id_customer,
                    a.id_harga_kode, a.id_area, a.id_sales, a.i_op as i_referensi, '6' AS i_status, 'generated' AS e_approve, now() AS d_approve,
                    concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales) AS e_remark,
                    now() AS d_entry, 2 AS i_approve_urutan, 'Manual' as e_jenis_psb, now() as d_approve_keuangan, 'Generated' as e_approve_keuangan,
                    a.id_jenis_barang_keluar, case when a.n_ppn <> '' then a.n_ppn::numeric else 0::numeric end as n_ppn,
                    now() as d_approve_as, 'Generated' as e_approve_as,
                    'Generated' as e_approve_other, now() as d_approve_other,
                    now() as d_check, 'Generated' as e_check
                from spb_base a,
                LATERAL (
                    SELECT (
                        concat('SPB-', to_char(d_spb_sj_nota::date, 'YYMM'), '-')
                    ) updated
                ) l1,
                lateral (
                    SELECT max(substring(i_document, 11, 6))::numeric AS max_number
                    FROM tm_spb
                    WHERE to_char (d_document, 'yymm') = to_char(a.d_spb_sj_nota::date, 'yymm')
                    AND i_status <> '5'
                    AND i_bagian = a.i_bagian_spb
                    AND id_company = a.id_company::int
                ) l2
                RETURNING *
            ), INSERT_SPB_ITEM AS (
                INSERT INTO tm_spb_item (
                    id_company, id_document, id_product, n_quantity, n_quantity_sisa, v_price, n_diskon1, n_diskon2, n_diskon3, e_remark
                )
                SELECT DISTINCT ON (i_sj, i_customer, a.i_area, a.i_sales, a.i_product_base, a.e_color_name, a.e_size_name)
                    a.id_company::int, d.id AS id_spb, b.id as id_product, case when n_quantity <> '' then n_quantity::numeric else 0::numeric end AS n_quantity, case when n_quantity <> '' then n_quantity::numeric else 0::numeric end AS n_sisa, case when v_price <> '' then v_price::numeric else 0::numeric end AS v_price,
                    case when n_diskon1 <> '' then n_diskon1::numeric else 0::numeric end AS n_diskon1, case when n_diskon2 <> '' then n_diskon2::numeric else 0::numeric end AS n_diskon2, case when n_diskon3 <> '' then n_diskon3::numeric else 0::numeric end AS n_diskon3, concat(d.e_remark, ' - ', b.id) AS e_remark
                FROM DATA_UPLOAD a
                LEFT JOIN (
                    select a.id, a.id_company::int, a.i_product_base, b.e_color_name, c.e_size_name
                    from tr_product_base a
                    inner join tr_color b on b.i_color = a.i_color and b.id_company = a.id_company::int
                    inner join tr_size c on c.id = a.id_size
                    /* WHERE a.f_status = 't' */
                    UNION ALL
                    SELECT
                        id, a.id_company, i_material as i_product_base, '-' as e_color_name, '-' as e_size_name
                    FROM tr_material a
                    /* WHERE a.f_status = 't' */
                    order by 1,2,3,4,5
                ) b ON trim(upper(b.i_product_base)) = trim(upper(a.i_product_base)) and trim(upper(b.e_color_name)) = trim(upper(a.e_color_name)) and trim(upper(b.e_size_name)) = trim(upper(a.e_size_name)) AND b.id_company = a.id_company::int
                INNER JOIN INSERT_SPB d ON d.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales)
                RETURNING *
            ), INSERT_SJ AS (
                INSERT INTO tm_sj(
                    id_company, i_document, d_document, i_bagian, id_document_reff, id_customer, e_customer_name, n_customer_toplength, id_area, id_harga_kode, n_ppn, i_status, e_approve, d_approve, e_remark, f_nota_created, i_approve_urutan, d_entry, d_receive, id_jenis_barang_keluar, i_document_new, e_table_name
                )
                select
                    a.id_company::int,
                    concat(
                        l1.updated,
                        LPAD((ROW_NUMBER() OVER(PARTITION BY to_char(a.d_spb_sj_nota::date, 'YYYY-MM') ORDER BY d_spb_sj_nota)+coalesce(l2.max_number,1))::TEXT, 4, '0')
                    ) AS i_document, a.d_spb_sj_nota::date AS d_document, a.i_bagian_sj AS i_bagian, b.id as id_spb, a.id_customer, a.e_customer_name,
                    a.n_customer_toplength, a.id_area, a.id_harga_kode, case when a.n_ppn <> '' then a.n_ppn::numeric else 0::numeric end as n_ppn, '6' AS i_status, 'generated' AS e_approve, now() AS d_approve,
                    concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales) AS e_remark, true as f_nota_created,
                    2 AS i_approve_urutan, now() AS d_entry, a.d_spb_sj_nota::date AS d_receive, a.id_jenis_barang_keluar, a.i_sj, 'tm_spb' as e_table_name
                from spb_base a
                inner join INSERT_SPB b on b.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales),
                LATERAL (
                        SELECT (
                            concat('SJ-', to_char(d_spb_sj_nota::date, 'YYMM'), '-')
                        ) updated
                    ) l1,
                lateral (
                    SELECT
                        max(split_part(i_document, '-', 3)::int) as max_number
                    FROM
                        tm_sj
                    WHERE to_char (d_document, 'yyyy') = to_char(a.d_spb_sj_nota::date, 'yyyy')
                        AND i_status <> '5'
                        AND id_company = a.id_company::int
                ) l2
                RETURNING *
            ), INSERT_SJ_ITEM AS (
                INSERT INTO tm_sj_item (
                    id_company, id_document, id_document_reff, id_product, n_quantity, n_quantity_sisa, v_price, n_diskon1, n_diskon2, n_diskon3, e_remark, e_table_name
                )
                SELECT DISTINCT ON (i_sj, i_customer, a.i_area, a.i_sales, a.i_product_base, a.e_color_name, a.e_size_name)
                    a.id_company::int, e.id as id_sj, d.id AS id_spb, b.id as id_product, case when n_quantity <> '' then n_quantity::numeric else 0::numeric end AS n_quantity, case when n_quantity <> '' then n_quantity::numeric else 0::numeric end AS n_sisa, case when v_price <> '' then v_price::numeric else 0::numeric end AS v_price,
                    case when n_diskon1 <> '' then n_diskon1::numeric else 0::numeric end AS n_diskon1, case when n_diskon2 <> '' then n_diskon2::numeric else 0::numeric end AS n_diskon2, case when n_diskon3 <> '' then n_diskon3::numeric else 0::numeric end AS n_diskon3, concat(d.e_remark, ' - ', b.id) AS e_remark, 'tr_product_base' as e_table_name
                FROM DATA_UPLOAD a
                LEFT JOIN (
                    select a.id, a.id_company::int, a.i_product_base, b.e_color_name, c.e_size_name
                    from tr_product_base a
                    inner join tr_color b on b.i_color = a.i_color and b.id_company = a.id_company::int
                    inner join tr_size c on c.id = a.id_size
                    /* WHERE a.f_status = 't' */
                    UNION ALL
                    SELECT
                        id, a.id_company, i_material as i_product_base, '-' as e_color_name, '-' as e_size_name
                    FROM tr_material a
                    /* WHERE a.f_status = 't' */
                    order by 1,2,3,4,5
                ) b ON trim(upper(b.i_product_base)) = trim(upper(a.i_product_base)) and trim(upper(b.e_color_name)) = trim(upper(a.e_color_name)) and trim(upper(b.e_size_name)) = trim(upper(a.e_size_name)) AND b.id_company = a.id_company::int
                INNER JOIN INSERT_SPB d ON d.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales)
                INNER JOIN INSERT_SJ e ON e.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales)
                RETURNING *
            ), INSERT_NOTA AS (
                INSERT INTO tm_nota_penjualan(
                    id_company, i_document, d_document, d_terima_faktur, n_customer_toplength, d_jatuh_tempo, i_pajak, d_pajak, i_bagian, id_customer, e_customer_name, i_status, e_approve, d_approve, n_ppn, e_remark, i_approve_urutan, d_entry, i_faktur_komersial, id_salesman, id_area, i_document_new
                )
                select
                    a.id_company::int,
                    concat(
                        l1.updated,
                        LPAD((ROW_NUMBER() OVER(PARTITION BY to_char(a.d_spb_sj_nota::date, 'YYYY-MM') ORDER BY d_spb_sj_nota)+coalesce(l2.max_number,1))::TEXT, 6, '0')
                    ) AS i_document, a.d_spb_sj_nota::date AS d_document, case when a.d_terima_faktur <> '' then a.d_terima_faktur::date else null end as d_terima_faktur, a.n_customer_toplength, a.d_jatuh_tempo::date,
                    a.i_pajak, case when a.d_pajak <> '' then a.d_pajak::date else null end as d_pajak, a.i_bagian_nota AS i_bagian, a.id_customer, a.e_customer_name, '6' AS i_status,
                    'generated' AS e_approve, now() AS d_approve, case when a.n_ppn <> '' then a.n_ppn::numeric else 0::numeric end as n_ppn,
                    concat(a.e_remark, ' - ', a.i_nota, a.i_customer, a.i_area, a.i_sales) AS e_remark, 2 AS i_approve_urutan, now() AS d_entry, a.i_faktur_komersial, a.id_sales, a.id_area, a.i_nota
                from nota_base a,
                LATERAL (
                        SELECT (
                            concat('FP-', to_char(d_spb_sj_nota::date, 'YYMM'), '-')
                        ) updated
                    ) l1,
                lateral (
                    SELECT
                        max(substring(i_document, 9, 6))::numeric AS max_number
                    FROM
                        tm_nota_penjualan
                    WHERE
                        i_status <> '5'
                        AND id_company = a.id_company::int
                        AND to_char (d_document, 'yymm') = to_char(a.d_spb_sj_nota::date, 'yymm')
                ) l2
                RETURNING *
            ), INSERT_NOTA_ITEM AS (
                INSERT INTO tm_nota_penjualan_item (
                    id_company, id_document, id_document_reff, id_product, n_quantity, v_price, n_diskon1, n_diskon2, n_diskon3, e_remark, e_table_name
                )
                SELECT DISTINCT ON (i_sj, i_customer, a.i_area, a.i_sales, a.i_product_base, a.e_color_name, a.e_size_name)
                    a.id_company::int, e.id as id_nota, d.id AS id_sj_item, b.id as id_product, case when a.n_quantity <> '' then a.n_quantity::numeric else 0::numeric end AS n_quantity, case when a.v_price <> '' then a.v_price::numeric else 0::numeric end AS v_price,
                    case when a.n_diskon1 <> '' then a.n_diskon1::numeric else 0::numeric end AS n_diskon1, case when a.n_diskon2 <> '' then a.n_diskon2::numeric else 0::numeric end AS n_diskon2, case when a.n_diskon3 <> '' then a.n_diskon3::numeric else 0::numeric end AS n_diskon3, concat(d.e_remark, ' - ', b.id) AS e_remark, 'tr_product_base' as e_table_name
                FROM DATA_UPLOAD a
                LEFT JOIN (
                    select a.id, a.id_company::int, a.i_product_base, b.e_color_name, c.e_size_name
                    from tr_product_base a
                    inner join tr_color b on b.i_color = a.i_color and b.id_company = a.id_company::int
                    inner join tr_size c on c.id = a.id_size
                    /* WHERE a.f_status = 't' */
                    UNION ALL
                    SELECT
                        id, a.id_company, i_material as i_product_base, '-' as e_color_name, '-' as e_size_name
                    FROM tr_material a
                    /* WHERE a.f_status = 't' */
                    order by 1,2,3,4,5
                ) b ON trim(upper(b.i_product_base)) = trim(upper(a.i_product_base)) and trim(upper(b.e_color_name)) = trim(upper(a.e_color_name)) and trim(upper(b.e_size_name)) = trim(upper(a.e_size_name)) AND b.id_company = a.id_company::int
                INNER JOIN INSERT_NOTA e ON e.e_remark = concat(a.e_remark, ' - ', a.i_nota, a.i_customer, a.i_area, a.i_sales)
                INNER JOIN INSERT_SJ_ITEM d ON d.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales, ' - ', b.id)
                RETURNING *
            )
            SELECT * FROM INSERT_NOTA_ITEM;
            COMMIT WORK;
        SQL;

        return $this->db->query($sql_data_upload);
    }

    public function simpan_upload_jasa($params = [])
    {
        $keys_data_upload = array_keys($params[0]);
        $keys_data_upload = join(",", $keys_data_upload);

        $values_data_upload = [];
        foreach ($params as $key => $param) {
            $__value = "('" . join("','", array_values($param)) . "')";
            $values_data_upload[] = $__value;
        }
        $values_data_upload = join(",", $values_data_upload);

        $this->restart_sequence_jasa();

        $sql_data_upload = <<<SQL
            BEGIN WORK;
            LOCK TABLE tm_spj, tm_sj, tm_nota_penjualan IN EXCLUSIVE MODE;
            WITH DATA_UPLOAD ($keys_data_upload) AS (VALUES $values_data_upload)
            , spj_base as (
                SELECT DISTINCT ON (a.i_sj, a.i_customer, a.i_area, a.i_sales)
                    a.*,
                    ab.id as id_bagian,
                    ac.id as id_bagian_realisasi,
                    b.id as id_customer,
                    b.e_customer_name,
                    b.n_customer_toplength,
                    c.id as id_harga_kode,
                    d.id as id_area,
                    e.id as id_sales,
                    f.id as id_jenis_barang_keluar,
                    g.id as id_om,
                    g.d_document as d_om,
                    g.e_table_name,
                    g.id_type_makloon_base,
                    g.v_bruto,
                    g.v_discount,
                    g.v_dpp,
                    g.v_dpp_lain,
                    g.v_ppn,
                    g.v_netto
                FROM DATA_UPLOAD a
                inner join tr_bagian ab on trim(upper(ab.i_bagian)) = trim(upper(a.i_bagian_spj)) and ab.id_company = a.id_company::int
                inner join tr_bagian ac on trim(upper(ac.i_bagian)) = trim(upper(a.i_bagian_realisasi)) and ac.id_company = a.id_company::int
                inner join tr_customer b on trim(upper(b.i_customer)) = trim(upper(a.i_customer)) and b.id_company = a.id_company::int
                inner join tr_harga_kode c on trim(upper(c.i_harga)) = trim(upper(a.i_harga)) and c.id_company = a.id_company::int
                inner join tr_area d on trim(upper(d.i_area)) = trim(upper(a.i_area)) and a.id_company::int = any(d.id_company)
                inner join tr_salesman e on trim(upper(e.i_sales)) = trim(upper(a.i_sales)) and e.id_company = a.id_company::int
                inner join tr_jenis_barang_keluar f on trim(upper(f.e_jenis_name)) = trim(upper(a.e_jenis_name))
                left join(
                    select a.id, a.id_company::int, a.i_document, a.d_document, b.id_type_makloon_base, a.v_total_bruto as v_bruto, a.v_total_diskon as v_discount, a.v_total_dpp as v_dpp, a.v_total_dpp_lain as v_dpp_lain, a.v_total_ppn as v_ppn, a.v_total_netto as v_netto, 'tm_order_makloon_barang_jadi' as e_table_name, 'JADI' as e_jenis_produk
                    from tm_order_makloon_barang_jadi a
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    where i_status = '6'
                    union all
                    select a.id, a.id_company::int, a.i_document, a.d_document, b.id_type_makloon_base, a.v_total_bruto as v_bruto, a.v_total_diskon as v_discount, a.v_total_dpp as v_dpp, a.v_total_dpp_lain as v_dpp_lain, a.v_total_ppn as v_ppn, a.v_total_netto as v_netto, 'tm_order_makloon_material' as e_table_name, 'MATERIAL' as e_jenis_produk
                    from tm_order_makloon_material a
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    where i_status = '6'
                    order by 1,2,3,4
                ) g on g.i_document = a.i_om and g.id_company = b.id_company_customer and trim(upper(g.e_jenis_produk)) = trim(upper(a.e_jenis_produk))
                ORDER BY i_sj, i_customer, a.i_area, a.i_sales asc
            ), nota_base as (
                SELECT DISTINCT ON (i_nota, i_customer, a.i_area, a.i_sales)
                    a.*,
                    b.id as id_customer,
                    b.e_customer_name,
                    b.n_customer_toplength,
                    c.id as id_harga_kode,
                    d.id as id_area,
                    e.id as id_sales,
                    f.id as id_jenis_barang_keluar
                FROM DATA_UPLOAD a
                inner join tr_customer b on trim(upper(b.i_customer)) = trim(upper(a.i_customer)) and b.id_company = a.id_company::int
                inner join tr_harga_kode c on trim(upper(c.i_harga)) = trim(upper(a.i_harga)) and c.id_company = a.id_company::int
                inner join tr_area d on trim(upper(d.i_area)) = trim(upper(a.i_area)) and a.id_company::int = any(d.id_company)
                inner join tr_salesman e on trim(upper(e.i_sales)) = trim(upper(a.i_sales)) and e.id_company = a.id_company::int
                inner join tr_jenis_barang_keluar f on trim(upper(f.e_jenis_name)) = trim(upper(a.e_jenis_name))
                ORDER BY i_nota, i_customer, a.i_area, a.i_sales asc
            ), INSERT_SPJ AS (
                INSERT INTO tm_spj(
                id_company,id_bagian,id_customer,id_type_makloon,id_referensi_makloon,e_table_name,i_document,d_document,i_referensi_om,i_status,e_approve,d_approve,e_remark,v_bruto,v_discount,v_dpp,v_dpp_lain,n_ppn,v_ppn,v_netto,d_entry,i_approve_urutan,d_referensi_om,e_jenis
                )
                select
                    a.id_company::int,
                    a.id_bagian,
                    a.id_customer,
                    a.id_type_makloon_base,
                    a.id_om,
                    a.e_table_name,
                    concat(
                        l1.updated,
                        LPAD((ROW_NUMBER() OVER(PARTITION BY to_char(a.d_spj_sj_nota::date, 'YYYY-MM') ORDER BY d_spj_sj_nota)+coalesce(l2.max_number,1))::TEXT, 6, '0')
                    ) AS i_document,
                    a.d_spj_sj_nota::date AS d_document,
                    a.i_om as i_document,
                    '6' AS i_status, '$this->username' AS e_approve, now() AS d_approve,
                    concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales) AS e_remark,
                    a.v_bruto,a.v_discount,a.v_dpp,a.v_dpp_lain,case when a.n_ppn <> '' then a.n_ppn::numeric else 0::numeric end as n_ppn,a.v_ppn,a.v_netto,
                    now() AS d_entry, 2 AS i_approve_urutan,
                    a.d_om, 'Upload' as e_jenis
                from spj_base a,
                LATERAL (
                        SELECT (
                            concat('SPJ-', to_char(d_spj_sj_nota::date, 'YYMM'), '-')
                        ) updated
                    ) l1,
                lateral (
                    SELECT max(substring(i_document, 11, 6))::numeric AS max_number
                    FROM tm_spj
                    WHERE to_char (d_document, 'yymm') = to_char(a.d_spj_sj_nota::date, 'yymm')
                    AND i_status <> '5'
                    AND id_bagian = a.id_bagian
                    AND id_company = a.id_company::int
                ) l2
                RETURNING *
            ), INSERT_SPJ_ITEM AS (
                INSERT INTO tm_spj_item (
                id_document,id_product,e_table_name,i_product_jasa,e_product_jasa_name,id_satuan,n_quantity,n_quantity_sisa,e_remark,v_price,v_total,n_diskon1,n_diskon2,n_diskon3,v_diskon1,v_diskon2,v_diskon3,v_diskon_total,v_dpp,v_dpp_lain,v_ppn,v_netto
                )
                SELECT DISTINCT ON (a.i_sj, a.i_customer, a.i_area, a.i_sales, a.i_product_base, a.e_color_name, a.e_size_name)
                    d.id AS id_spj, g.id_product as id_product, g.e_table_name, concat(g.i_product_jasa, g.i_kode_jasa) as i_product_jasa, g.e_product_jasa_name, g.id_satuan, g.n_quantity, g.n_quantity as n_quantity_sisa, concat(d.e_remark, ' - ', g.id_product) AS e_remark, a.v_price::numeric AS v_price, g.v_total, g.n_diskon_1, g.n_diskon_2, g.n_diskon_3, g.v_diskon_1, g.v_diskon_2, g.v_diskon_3, g.v_diskon_total, g.v_dpp, g.v_dpp_new, g.v_ppn, g.v_netto
                FROM DATA_UPLOAD a
                inner join tr_customer b on b.i_customer = a.i_customer and b.id_company = a.id_company::int
                left join(
                    select a.id, a.id_company::int, a.i_document, a.d_document, ab.id_product_base as id_product, d.i_product_base as i_product_jasa, c.i_kode_jasa, d.e_product_basename as e_product_jasa_name, g.id as id_satuan, e.e_color_name, f.e_size_name, ab.n_quantity, ab.v_price, ab.n_diskon_1, ab.v_diskon_1, ab.n_diskon_2, ab.v_diskon_2, ab.n_diskon_3, ab.v_diskon_3, ab.v_diskon_total, ab.v_total, ab.v_dpp, ab.v_dpp_new, ab.v_ppn, ab.v_netto, 'tr_product_base' as e_table_name, 'JADI' as e_jenis_produk
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item ab on ab.id_document = a.id
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                    inner join tr_product_base d on d.id = ab.id_product_base
                    inner join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                    inner join tr_size f on f.id = d.id_size
                    inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                    where i_status = '6'
                    union all
                    select a.id, a.id_company::int, a.i_document, a.d_document, ab.id_material as id_product, d.i_material as i_product_jasa, c.i_kode_jasa, d.e_material_name as e_product_jasa_name, g.id as id_satuan, '-' as e_color_name, '-' as e_size_name, ab.n_quantity, ab.v_price, ab.n_diskon_1, ab.v_diskon_1, ab.n_diskon_2, ab.v_diskon_2, ab.n_diskon_3, ab.v_diskon_3, ab.v_diskon_total, ab.v_total, ab.v_dpp, ab.v_dpp_new, ab.v_ppn, ab.v_netto, 'tr_material' as e_table_name, 'MATERIAL' as e_jenis_produk
                    from tm_order_makloon_material a
                    inner join tm_order_makloon_material_item ab on ab.id_document = a.id
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                    inner join tr_material d on d.id = ab.id_material
                    inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                    where i_status = '6'
                    order by 1,2,3,4
                ) g on g.i_document = a.i_om and g.id_company = b.id_company_customer and trim(upper(g.e_jenis_produk)) = trim(upper(a.e_jenis_produk)) and trim(upper(a.i_product_base)) = trim(upper(g.i_product_jasa)) and trim(upper(a.e_color_name)) = trim(upper(g.e_color_name)) and trim(upper(a.e_size_name)) = trim(upper(g.e_size_name))
                INNER JOIN INSERT_SPJ d ON d.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales)
                RETURNING *
            ), INSERT_SJ AS (
                INSERT INTO tm_sj(
                    id_company, i_document, d_document, i_bagian, id_document_reff, id_customer, e_customer_name, n_customer_toplength, id_area, id_harga_kode, n_ppn, i_status, e_approve, d_approve, e_remark, f_nota_created, i_approve_urutan, d_entry, d_receive, id_jenis_barang_keluar, i_document_new, e_table_name, f_jasa, id_bagian_realisasi
                )
                select
                    a.id_company::int,
                    concat(
                        l1.updated,
                        LPAD((ROW_NUMBER() OVER(PARTITION BY to_char(a.d_spj_sj_nota::date, 'YYYY-MM') ORDER BY d_spj_sj_nota)+coalesce(l2.max_number,1))::TEXT, 4, '0')
                    ) AS i_document, a.d_spj_sj_nota::date AS d_document, a.i_bagian_sj AS i_bagian, b.id as id_spj, a.id_customer, a.e_customer_name,
                    a.n_customer_toplength, a.id_area, a.id_harga_kode, case when a.n_ppn <> '' then a.n_ppn::numeric else 0::numeric end as n_ppn, '6' AS i_status, 'generated' AS e_approve, now() AS d_approve,
                    concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales) AS e_remark, true as f_nota_created,
                    2 AS i_approve_urutan, now() AS d_entry, a.d_spj_sj_nota::date AS d_receive, a.id_jenis_barang_keluar, a.i_sj, 'tm_spj' as e_table_name, true as f_jasa, a.id_bagian_realisasi
                from spj_base a
                inner join INSERT_SPJ b on b.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales),
                LATERAL (
                        SELECT (
                            concat('SJ-', to_char(d_spj_sj_nota::date, 'YYMM'), '-')
                        ) updated
                    ) l1,
                lateral (
                    SELECT
                        max(split_part(i_document, '-', 3)::int) as max_number
                    FROM
                        tm_sj
                    WHERE to_char (d_document, 'yyyy') = to_char(a.d_spj_sj_nota::date, 'yyyy')
                        AND i_status <> '5'
                        AND id_company = a.id_company::int
                ) l2
                RETURNING *
            ), INSERT_SJ_ITEM AS (
                INSERT INTO tm_sj_item (
                    id_company, id_document, id_document_reff, id_product, n_quantity, n_quantity_sisa, v_price, n_diskon1, n_diskon2, n_diskon3, e_remark, e_table_name, i_product_jasa, e_product_jasa_name
                )
                SELECT DISTINCT ON (a.i_sj, a.i_customer, a.i_area, a.i_sales, a.i_product_base, a.e_color_name, a.e_size_name)
                    a.id_company::int, e.id as id_sj, d.id AS id_spj, g.id_product as id_product, case when a.n_quantity <> '' then a.n_quantity::numeric else 0::numeric end AS n_quantity, case when a.n_quantity <> '' then a.n_quantity::numeric else 0::numeric end AS n_sisa, case when a.v_price <> '' then a.v_price::numeric else 0::numeric end AS v_price,
                    case when a.n_diskon1 <> '' then a.n_diskon1::numeric else 0::numeric end AS n_diskon1, case when a.n_diskon2 <> '' then a.n_diskon2::numeric else 0::numeric end AS n_diskon2, case when a.n_diskon3 <> '' then a.n_diskon3::numeric else 0::numeric end AS n_diskon3, concat(d.e_remark, ' - ', g.id_product) AS e_remark, g.e_table_name as e_table_name, concat(g.i_product_jasa, g.i_kode_jasa) as i_product_jasa, g.e_product_jasa_name
                FROM DATA_UPLOAD a
                inner join tr_customer b on b.i_customer = a.i_customer and b.id_company = a.id_company::int
                left join(
                    select a.id, a.id_company::int, a.i_document, a.d_document, ab.id_product_base as id_product, d.i_product_base as i_product_jasa, c.i_kode_jasa, d.e_product_basename as e_product_jasa_name, g.id as id_satuan, e.e_color_name, f.e_size_name, ab.n_quantity, ab.v_price, ab.n_diskon_1, ab.v_diskon_1, ab.n_diskon_2, ab.v_diskon_2, ab.n_diskon_3, ab.v_diskon_3, ab.v_diskon_total, ab.v_total, ab.v_dpp, ab.v_dpp_new, ab.v_ppn, ab.v_netto, 'tr_product_base' as e_table_name, 'JADI' as e_jenis_produk
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item ab on ab.id_document = a.id
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                    inner join tr_product_base d on d.id = ab.id_product_base
                    inner join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                    inner join tr_size f on f.id = d.id_size
                    inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                    where i_status = '6'
                    union all
                    select a.id, a.id_company::int, a.i_document, a.d_document, ab.id_material as id_product, d.i_material as i_product_jasa, c.i_kode_jasa, d.e_material_name as e_product_jasa_name, g.id as id_satuan, '-' as e_color_name, '-' as e_size_name, ab.n_quantity, ab.v_price, ab.n_diskon_1, ab.v_diskon_1, ab.n_diskon_2, ab.v_diskon_2, ab.n_diskon_3, ab.v_diskon_3, ab.v_diskon_total, ab.v_total, ab.v_dpp, ab.v_dpp_new, ab.v_ppn, ab.v_netto, 'tr_material' as e_table_name, 'MATERIAL' as e_jenis_produk
                    from tm_order_makloon_material a
                    inner join tm_order_makloon_material_item ab on ab.id_document = a.id
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                    inner join tr_material d on d.id = ab.id_material
                    inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                    where i_status = '6'
                    order by 1,2,3,4
                ) g on g.i_document = a.i_om and g.id_company = b.id_company_customer and trim(upper(g.e_jenis_produk)) = trim(upper(a.e_jenis_produk)) and trim(upper(a.i_product_base)) = trim(upper(g.i_product_jasa)) and trim(upper(a.e_color_name)) = trim(upper(g.e_color_name)) and trim(upper(a.e_size_name)) = trim(upper(g.e_size_name))
                INNER JOIN INSERT_SPJ d ON d.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales)
                INNER JOIN INSERT_SJ e ON e.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales)
                RETURNING *
            ), INSERT_NOTA AS (
                INSERT INTO tm_nota_penjualan(
                    id_company, i_document, d_document, d_terima_faktur, n_customer_toplength, d_jatuh_tempo, i_pajak, d_pajak, i_bagian, id_customer, e_customer_name, i_status, e_approve, d_approve, n_ppn, e_remark, i_approve_urutan, d_entry, i_faktur_komersial, id_salesman, id_area, i_document_new, f_jasa
                )
                select
                    a.id_company::int,
                    concat(
                        l1.updated,
                        LPAD((ROW_NUMBER() OVER(PARTITION BY to_char(a.d_spj_sj_nota::date, 'YYYY-MM') ORDER BY d_spj_sj_nota)+coalesce(l2.max_number,1))::TEXT, 6, '0')
                    ) AS i_document, a.d_spj_sj_nota::date AS d_document, case when a.d_terima_faktur <> '' then a.d_terima_faktur::date else null end as d_terima_faktur, a.n_customer_toplength, a.d_jatuh_tempo::date,
                    a.i_pajak, case when a.d_pajak <> '' then a.d_pajak::date else null end as d_pajak, a.i_bagian_nota AS i_bagian, a.id_customer, a.e_customer_name, '6' AS i_status,
                    'generated' AS e_approve, now() AS d_approve, case when a.n_ppn <> '' then a.n_ppn::numeric else 0::numeric end as n_ppn,
                    concat(a.e_remark, ' - ', a.i_nota, a.i_customer, a.i_area, a.i_sales) AS e_remark, 2 AS i_approve_urutan, now() AS d_entry, a.i_faktur_komersial, a.id_sales, a.id_area, a.i_nota, true as f_jasa
                from nota_base a,
                LATERAL (
                        SELECT (
                            concat('FP-', to_char(d_spj_sj_nota::date, 'YYMM'), '-')
                        ) updated
                    ) l1,
                lateral (
                    SELECT
                        max(substring(i_document, 9, 6))::numeric AS max_number
                    FROM
                        tm_nota_penjualan
                    WHERE
                        i_status <> '5'
                        AND id_company = a.id_company::int
                        AND to_char (d_document, 'yymm') = to_char(a.d_spj_sj_nota::date, 'yymm')
                ) l2
                RETURNING *
            ), INSERT_NOTA_ITEM AS (
                INSERT INTO tm_nota_penjualan_item (
                    id_company, id_document, id_document_reff, id_product, n_quantity, v_price, n_diskon1, n_diskon2, n_diskon3, e_remark, e_table_name, i_product_jasa, e_product_jasa_name
                )
                SELECT DISTINCT ON (a.i_sj, a.i_customer, a.i_area, a.i_sales, a.i_product_base, a.e_color_name, a.e_size_name)
                    a.id_company::int, e.id as id_nota, d.id AS id_sj_item, g.id_product as id_product, case when a.n_quantity <> '' then a.n_quantity::numeric else 0::numeric end AS n_quantity, case when a.v_price <> '' then a.v_price::numeric else 0::numeric end AS v_price,
                    case when a.n_diskon1 <> '' then a.n_diskon1::numeric else 0::numeric end AS n_diskon1, case when a.n_diskon2 <> '' then a.n_diskon2::numeric else 0::numeric end AS n_diskon2, case when a.n_diskon3 <> '' then a.n_diskon3::numeric else 0::numeric end AS n_diskon3, concat(d.e_remark, ' - ', g.id_product) AS e_remark, g.e_table_name as e_table_name, concat(g.i_product_jasa, g.i_kode_jasa) as i_product_jasa, g.e_product_jasa_name
                FROM DATA_UPLOAD a
                inner join tr_customer b on b.i_customer = a.i_customer and b.id_company = a.id_company::int
                left join(
                    select a.id, a.id_company::int, a.i_document, a.d_document, ab.id_product_base as id_product, d.i_product_base as i_product_jasa, c.i_kode_jasa, d.e_product_basename as e_product_jasa_name, g.id as id_satuan, e.e_color_name, f.e_size_name, ab.n_quantity, ab.v_price, ab.n_diskon_1, ab.v_diskon_1, ab.n_diskon_2, ab.v_diskon_2, ab.n_diskon_3, ab.v_diskon_3, ab.v_diskon_total, ab.v_total, ab.v_dpp, ab.v_dpp_new, ab.v_ppn, ab.v_netto, 'tr_product_base' as e_table_name, 'JADI' as e_jenis_produk
                    from tm_order_makloon_barang_jadi a
                    inner join tm_order_makloon_barang_jadi_item ab on ab.id_document = a.id
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                    inner join tr_product_base d on d.id = ab.id_product_base
                    inner join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                    inner join tr_size f on f.id = d.id_size
                    inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                    where i_status = '6'
                    union all
                    select a.id, a.id_company::int, a.i_document, a.d_document, ab.id_material as id_product, d.i_material as i_product_jasa, c.i_kode_jasa, d.e_material_name as e_product_jasa_name, g.id as id_satuan, '-' as e_color_name, '-' as e_size_name, ab.n_quantity, ab.v_price, ab.n_diskon_1, ab.v_diskon_1, ab.n_diskon_2, ab.v_diskon_2, ab.n_diskon_3, ab.v_diskon_3, ab.v_diskon_total, ab.v_total, ab.v_dpp, ab.v_dpp_new, ab.v_ppn, ab.v_netto, 'tr_material' as e_table_name, 'MATERIAL' as e_jenis_produk
                    from tm_order_makloon_material a
                    inner join tm_order_makloon_material_item ab on ab.id_document = a.id
                    inner join tr_type_makloon b on b.id = a.id_type_makloon
                    inner join tr_type_makloon_base c on c.id = b.id_type_makloon_base
                    inner join tr_material d on d.id = ab.id_material
                    inner join tr_satuan g on g.i_satuan_code = d.i_satuan_code and g.id_company = d.id_company
                    where i_status = '6'
                    order by 1,2,3,4
                ) g on g.i_document = a.i_om and g.id_company = b.id_company_customer and trim(upper(g.e_jenis_produk)) = trim(upper(a.e_jenis_produk)) and trim(upper(a.i_product_base)) = trim(upper(g.i_product_jasa)) and trim(upper(a.e_color_name)) = trim(upper(g.e_color_name)) and trim(upper(a.e_size_name)) = trim(upper(g.e_size_name))
                INNER JOIN INSERT_NOTA e ON e.e_remark = concat(a.e_remark, ' - ', a.i_nota, a.i_customer, a.i_area, a.i_sales)
                INNER JOIN INSERT_SJ_ITEM d ON d.e_remark = concat(a.e_remark, ' - ', a.i_sj, a.i_customer, a.i_area, a.i_sales, ' - ', g.id_product)
                RETURNING *
            )
            SELECT * FROM INSERT_NOTA_ITEM;
            COMMIT WORK;
        SQL;

        return $this->db->query($sql_data_upload);
    }

    public function restart_sequence()
    {
        $sql_alter_sequence = <<<SQL
            with set_seq_spb as (
                SELECT setval('produksi.tm_spb_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_spb), 1), false)
            ), set_seq_sj as (
                SELECT setval('produksi.tm_sj_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_sj), 1), false)
            ), set_seq_nota as (
                SELECT setval('produksi.tm_nota_penjualan_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_nota_penjualan), 1), false)
            )
            select * from set_seq_spb, set_seq_sj, set_seq_nota;
        SQL;
        $this->db->query($sql_alter_sequence);
    }

    public function restart_sequence_jasa()
    {
        $sql_alter_sequence = <<<SQL
            with set_seq_spj as (
                SELECT setval('produksi.tm_spj_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_spj), 1), false)
            ), set_seq_sj as (
                SELECT setval('produksi.tm_sj_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_sj), 1), false)
            ), set_seq_nota as (
                SELECT setval('produksi.tm_nota_penjualan_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_nota_penjualan), 1), false)
            )
            select * from set_seq_spj, set_seq_sj, set_seq_nota;
        SQL;
        $this->db->query($sql_alter_sequence);
    }
}
/* End of file Mmaster.php */
