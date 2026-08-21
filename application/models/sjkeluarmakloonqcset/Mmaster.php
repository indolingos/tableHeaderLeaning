<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR SJ MAKLOON  ----------=*/

    function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        /* $cek = $this->db->query("SELECT i_bagian FROM tm_keluar_makloon_qcset_new WHERE i_status <> '5' AND id_company = '$this->id_company' $and AND i_bagian IN (
            SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')", FALSE);
        if ($this->i_departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')";
            }
        } */
        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
        WITH CTE AS (
            SELECT
                DISTINCT 0 AS NO, a.id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document, e_nama_kategori,
                e_type_makloon_name, b.e_supplier_name, a.e_remark, e_status_name, label_color, a.i_bagian,
                a.i_status, f.i_level, l.e_level_name, k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                CASE
                    WHEN mm.id IS NOT NULL THEN true
                    ELSE false
                END AS is_om_valid,
                a.f_printed, a.n_print,
                CASE WHEN sum(COALESCE(aa.id_product_wip, 0)) > 0 THEN 1 ELSE 0 END AS id_product_wip
            FROM
                tm_keluar_makloon_qcset_new a
            INNER JOIN tr_supplier b ON
                (b.id = a.id_supplier)
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            INNER JOIN tr_kategori_jahit c ON
                (c.id = a.id_kategori_jahit)
            INNER JOIN tr_type_makloon e ON
                (e.id = a.id_type_makloon)
            LEFT JOIN tr_menu_approve f ON
                (a.i_approve_urutan = f.n_urut
                AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON
                (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            /* LEFT JOIN tm_order_makloon_panel mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_makloon_qcset_new' AND mm.i_status = '6' */
            LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_makloon_qcset_new' AND mm.i_status = '6'
            LEFT JOIN tm_keluar_makloon_qcset_item_new aa ON aa.id_document = a.id
            WHERE
                a.i_status <> '5'
                AND a.id_company = '$this->id_company'
                $and
                AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username'
                )
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,mm.id,21,22
            ORDER BY
                a.id
        )
        SELECT NO, id, i_document, d_document, e_nama_kategori, e_type_makloon_name, e_supplier_name, e_remark, e_status_name, label_color,
            i_bagian, i_status, i_level, e_level_name, id_closing,
            i_menu, folder, dfrom, dto, is_om_valid,
            f_printed, n_print, id_product_wip
        FROM CTE
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;
        $datatables->query($sql, FALSE);

        // $datatables->edit('i_status', function ($data) {
        //     $i_status = $data['i_status'];
        //     if ($i_status == '2') {
        //         $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
        //     }

        //     return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        // });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            /** cetak material dan pengesetan boleh tanpa approval OM - 20250806 */
            // $is_om_valid = true;
            $id_closing = $data['id_closing'];
            $f_printed = $data['f_printed'];
            $n_print = $data['n_print'];
            $i_document = $data['i_document'];
            $i_status = $data['i_status'];

            $label = '';
            $text  = '';

            if ($id_closing === null) {
                $is_sj = (strpos(strtolower($i_document), 'sj') !== false) ? true : false;
                $printed = ($f_printed === 't');

                if ($is_sj) {
                    if ($is_om_valid) {
                        $label = 'danger';
                        $text  = 'Belum';
                        if ($printed) {
                            $label = 'info';
                            $text  = "Sudah {$n_print}X";
                        }
                    } else {
                        $label = 'primary';
                        $text  = 'Menunggu OM Final Approve';
                    }
                } else {
                    if ($printed) {
                        $label = 'info';
                        $text  = "Sudah {$n_print}X";
                    } else {
                        $label = 'danger';
                        $text  = 'Belum';
                    }
                }
                // batal
                if ($i_status == '9' || $i_status == '4') {
                    $label = '';
                    $text = '';
                }
            } else {
                $label = 'inverse';
                $text  = 'Closing';
            }

            return "<span class=\"label label-{$label} label-rouded\">{$text}</span>";
        });


        $datatables->add('action', function ($data) {
            $id       = $data['id'];
            $i_status = trim($data['i_status']);
            $i_bagian = trim($data['i_bagian']);
            $i_level  = $data['i_level'];
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            /** cetak material dan pengesetan boleh tanpa approval OM - 20250806 */
            // $is_om_valid = true;
            $is_sj = (strpos(strtolower($data['i_document']), "sj") !== false) ? true: false;
            $id_product_wip = (int) $data['id_product_wip'] ?? 0;
            $data     = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_bagian/$id_product_wip\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '17')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_bagian/$id_product_wip\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg ml-2'></i></a>";
                    }
                }
                 if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1) ) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_bagian/$id_product_wip\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg ml-2'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg ml-2'></i></a>";
                }
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    if ($is_sj) {
                        // sementara tidak perlu menunggu approve OM
                        if ($is_om_valid) {
                            $data .= "<a href=\"#\" title='Print' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg ml-2'></i></a>";
                        }
                    } else {
                        $data .= "<a href=\"#\" title='Print' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg ml-2'></i></a>";
                    }
                    // $data .= "<a href=\"#\" title='Print' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-2'></i></a>";
                    $data .= "<a href=\"#\" title='Checklist Sheet' onclick='cetak_sheet(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-primary fa-lg ml-2'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        // $datatables->hide('e_status_name');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_bagian');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        $datatables->hide('is_om_valid');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');
        $datatables->hide('id_product_wip');
        return $datatables->generate();
    }

    /*----------  DATA BAGIAN PEMBUAT DOKUMENT  ----------*/

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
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

    /*----------  DATA TYPE MAKLOON SESUAI MENU  ----------*/

    public function typemakloon($i_menu)
    {
        $this->db->select('b.id, b.e_type_makloon_name');
        $this->db->from('tr_type_makloon b');
        $this->db->where('b.f_status', 't');
        $this->db->where('b.f_panel', 't');
        $this->db->where('b.id_company', $this->session->userdata('id_company'));
        return $this->db->get();
    }

    /*----------  CEK KODE  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_keluar_makloon_qcset_new');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  RUNNING NO DOK  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian, $itujuan)
    {
        $kode = $this->db->query("SELECT e_no_doc FROM tr_kategori_jahit WHERE id = '$itujuan'")->row()->e_no_doc;
        if (strlen($kode) == '3') {
            $query  = $this->db->query("SELECT max(substring(i_document, 10, 4)) AS max
                FROM tm_keluar_makloon_qcset_new
                WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND substring(i_document, 1, 3) = '$kode'
                AND substring(i_document, 5, 2) = substring('$thbl',1,2)
            ", false);
        } elseif (strlen($kode) == '2') {
            $query  = $this->db->query("SELECT max(substring(i_document, 9, 4)) AS max
                FROM tm_keluar_makloon_qcset_new
                WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND substring(i_document, 1, 2) = '$kode'
                AND substring(i_document, 4, 2) = substring('$thbl',1,2)
            ", false);
        }

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 4) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*----------  BACA PARTNER (SUPPLIER)  ----------*/

    public function partner($cari, $idtype, $itujuan)
    {
        return $this->db->query("SELECT
                DISTINCT b.id,
                b.e_supplier_name
            FROM
                tr_supplier_makloon a
            INNER JOIN tr_supplier b ON
                (b.i_supplier = a.i_supplier
                AND a.id_company = b.id_company)
            INNER JOIN tr_type_makloon c ON
                (c.i_type_makloon = a.i_type_makloon
                AND a.id_company = c.id_company)
            WHERE
                c.id = '$idtype'
                AND b.id_kategori_jahit = '$itujuan'
                AND b.f_status = 't'
                AND (e_supplier_name ILIKE '%$cari%')
                AND a.id_company = '$this->id_company'
            ORDER BY
                b.e_supplier_name
        ", FALSE);
    }

    /*----------  CARI BARANG  ----------*/

    public function product($cari, $idsupplier, $ddocument, $itype, $id_marker)
    {

        $where = '';
        if($itype == 50){
            $where = ' AND a.f_print = true ';
        } else if($itype == 51) {
            $where = ' AND a.f_bordir = true ';
        }
        return $this->db->query("SELECT
                a.id,
                a.bagian,
                a.i_panel,
                c.i_material,
                c.e_material_name,
                concat(e.e_color_name,' ~ ',coalesce(s.e_size_name,'ALL SIZE')) as e_color_name
            FROM
                tm_panel_item a
            INNER JOIN tm_panel b ON
                (a.id_product_wip = b.id_product_wip and a.id_marker = b.id_marker)
            INNER JOIN tr_material c ON
                (a.id_material = c.id AND b.id_company = c.id_company)
            INNER JOIN tr_product_wip d ON
                (b.id_product_wip = d.id AND b.id_company = d.id_company)
            LEFT JOIN tr_color e ON
                (d.i_color = e.i_color AND b.id_company = e.id_company)
            LEFT JOIN tr_size s ON s.id = d.id_size
            WHERE a.f_status = 't'
                AND (a.bagian ILIKE '%$cari%'
                    OR a.i_panel ILIKE '%$cari%'
                    OR e.e_color_name ILIKE '%$cari%'
                    OR s.e_remark ILIKE '%$cari%'
                    OR d.i_product_wip ILIKE '%$cari%'
                )
                AND b.id_company = '$this->id_company'
                AND a.id_marker = '$id_marker'

                $where
            ", FALSE);
    }


    public function marker($id_product_wip, $cari='')
    {
        $idcompany = $this->session->userdata("id_company");
        // return $this->db->query("SELECT
        //     *
        // FROM
        //     tr_marker a
        // WHERE f_status = 't'
        //     AND e_marker_name ILIKE '%$cari%';", false);
        // AND
        // d.id = '$id_product_wip'
        $sql = <<<SQL
            SELECT distinct a.* 
            FROM tr_marker a
            inner join tm_panel_item b on b.id_marker = a.id and b.id_product_wip = $id_product_wip and b.f_status = 't'
            WHERE a.f_status = 't' AND a.e_marker_name ILIKE '%$cari%'
                and (b.f_print = 't' or b.f_bordir = 't');
        SQL;
        return $this->db->query($sql);
    }
    /* return $this->db->query(" SELECT
            z.id_product,
            z.i_product,
            z.e_product,
            z.v_price_int AS v_price,
            z.e_color_name
        FROM
            (
            SELECT
                a.id_supplier,
                b.id_product,
                b.i_product,
                c.e_product,
                b.v_price_int,
                d_berlaku,
                a.id_type_makloon,
                a.id_company,
                c.e_color_name,
                CASE
                    WHEN d_akhir IS NOT NULL THEN d_akhir
                    ELSE '5000-01-01'
                END AS d_akhir_tmp
            FROM
                tr_harga_makloon_supplier a
            INNER JOIN tr_harga_makloon_supplier_item b ON
                (a.id = b.id_harga
                AND a.id_company = b.id_company)
            INNER JOIN (
                SELECT
                    a.id AS id_product,
                    a.i_product_base AS i_product,
                    a.e_product_basename AS e_product,
                    a.i_type_code AS i_type_code,
                    a.id_company,
                    b.e_color_name
                FROM
                    tr_product_base a
                INNER JOIN tr_color b ON
                    (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
                WHERE
                    a.id_company = '".$this->session->userdata('id_company')."'
                    AND a.f_status = 't') c ON
                (b.id_product = c.id_product
                AND b.i_product = c.i_product
                AND b.id_company = c.id_company)
            INNER JOIN tr_supplier g ON
                (a.id_supplier = g.id
                AND a.id_company = g.id_company)
            WHERE
                a.id_company = '".$this->session->userdata('id_company')."' ) AS z
        WHERE
            z.d_berlaku <= to_date('$ddocument', 'dd-mm-yyyy')
            AND z.d_akhir_tmp >= to_date('$ddocument', 'dd-mm-yyyy')
            AND z.id_type_makloon = '$idtype'
            AND z.id_supplier = '$idsupplier'
            AND z.id_company = '".$this->session->userdata('id_company')."'
            AND (z.i_product ILIKE '%$cari%' OR z.e_product ILIKE '%$cari%')
        ORDER BY
            z.i_product
    ", FALSE);
    } */

    public function price($id, $idtype, $idsupplier, $ddocument, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d',strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("SELECT
                a.id AS id_product,
                i_product_base AS i_product,
                e_product_basename AS e_product,
                e_color_name,
                coalesce(n_saldo_akhir,0) n_saldo_akhir
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                AND a.id_company = b.id_company)
            LEFT JOIN (SELECT * FROM produksi.f_mutasi_stock_packing($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) e ON
                (e.id_product_base = a.id AND e.id_company = a.id_company)
            WHERE
                a.f_status = 't'
                AND a.id = '$id'
                AND a.id_company = '$this->id_company'
            ORDER BY
                2 ASC", FALSE);
        /* $idcompany = $this->session->userdata('id_company');
        return $this->db->query("
                                     SELECT
                                        z.id_product,
                                        z.i_product,
                                        z.e_product,
                                        z.v_price_int AS v_price,
                                        z.e_color_name
                                    FROM
                                        (
                                        SELECT
                                            a.id_supplier,
                                            b.id_product,
                                            b.i_product,
                                            c.e_product,
                                            b.v_price_int,
                                            d_berlaku,
                                            a.id_type_makloon,
                                            a.id_company,
                                            c.e_color_name,
                                            CASE
                                                WHEN d_akhir IS NOT NULL THEN d_akhir
                                                ELSE '5000-01-01'
                                            END AS d_akhir_tmp
                                        FROM
                                            tr_harga_makloon_supplier a
                                        INNER JOIN tr_harga_makloon_supplier_item b ON
                                            (a.id = b.id_harga
                                            AND a.id_company = b.id_company)
                                        INNER JOIN (
                                            SELECT
                                                a.id AS id_product,
                                                a.i_product_base AS i_product,
                                                a.e_product_basename AS e_product,
                                                a.i_type_code AS i_type_code,
                                                a.id_company,
                                                b.e_color_name
                                            FROM
                                                tr_product_base a
                                            INNER JOIN tr_color b ON
                                                (b.i_color = a.i_color
                                                AND a.id_company = b.id_company)
                                            WHERE
                                                a.id_company = '$idcompany'
                                                AND a.f_status = 't') c ON
                                            (b.id_product = c.id_product
                                            AND b.i_product = c.i_product
                                            AND b.id_company = c.id_company)
                                        INNER JOIN tr_supplier g ON
                                            (a.id_supplier = g.id
                                            AND a.id_company = g.id_company)
                                        WHERE
                                            a.id_company = '$idcompany' ) AS z
                                    WHERE
                                        z.d_berlaku <= to_date('$ddocument', 'dd-mm-yyyy')
                                        AND z.d_akhir_tmp >= to_date('$ddocument', 'dd-mm-yyyy')
                                        AND z.id_type_makloon = '$idtype'
                                        AND z.id_supplier = '$idsupplier'
                                        AND z.id_company = '$idcompany'
                                        AND z.id_product = '$id'
                                    ORDER BY
                                        z.i_product
                                ", FALSE); */
    }

    public function getqty($id,$bagian)
    {
        // $today = date('Y-m-d');
        // $jangkaawal = date('Y-m-01');
        // $jangkaakhir = date('Y-m-d',strtotime("-1 days"));
        $jangkaawal = date('Y-m-01', strtotime('9999-01-01'));
        $jangkaakhir = date('Y-m-d',strtotime('9999-01-31'));

        $periode = date('Ym');
        $d_awal = date('Y-m-01');
        $d_akhir = date('Y-m-d');

        return $this->db->query("SELECT
                coalesce(a.n_saldo_akhir,0) AS n_saldo_akhir,
                b.bagian,
                b.i_panel
            FROM
                produksi.f_mutasi_saldoawal_pengesettan_panel($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$d_awal', '$d_akhir', '$bagian', '6') a
            INNER JOIN tm_panel_item b ON b.id_product_wip = a.id_product_wip AND b.i_panel = a.i_panel
            WHERE
                id_panel_item = $id
                AND id_company = '$this->id_company'
                ", FALSE);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_makloon_qcset_new');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, /* $iforecast, $dforecast, */ $eremarkh, $itujuan)
    {
        $data = array(
            'id'                => $id,
            'id_company'        => $this->session->userdata('id_company'),
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_type_makloon'   => $itype,
            'id_supplier'       => $ipartner,
            /* 'i_forecast'      => $iforecast,
            'd_forecast'      => $dforecast, */
            'e_remark'          => $eremarkh,
            'd_entry'           => current_datetime(),
            'id_kategori_jahit' => $itujuan
        );
        $this->db->insert('tm_keluar_makloon_qcset_new', $data);
    }

    public function simpandetail($id, $idproduct, $nquantity, $eremark, $idmarker, $id_product_wip=null, $n_qty_penyusun=null)
    {
        $data = array(
            'id_company'      => $this->session->userdata('id_company'),
            'id_document'     => $id,
            'id_panel_item'   => $idproduct,
            'n_quantity'      => $nquantity,
            'n_quantity_sisa' => $nquantity,
            'e_remark'        => $eremark,
            'id_marker'       => $idmarker,
        );

        if ($id_product_wip != null) {
            $data['id_product_wip'] = $id_product_wip;
        }

        if ($n_qty_penyusun != null) {
            $data['n_qty_penyusun'] = $n_qty_penyusun;
        }

        $this->db->insert('tm_keluar_makloon_qcset_item_new', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        return $this->db->query("SELECT
                a.*,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                c.e_supplier_name,
                e_type_makloon_name,
                e_nama_kategori,
                b.e_bagian_name,
                mm.i_document AS i_document_om
            FROM
                tm_keluar_makloon_qcset_new a
            INNER JOIN tr_bagian b ON
                (b.i_bagian = a.i_bagian
                AND a.id_company = b.id_company)
            INNER JOIN tr_supplier c ON
                (c.id = a.id_supplier)
            INNER JOIN tr_type_makloon d ON
                (d.id = a.id_type_makloon)
            INNER JOIN tr_kategori_jahit e ON
                (e.id = a.id_kategori_jahit)
            /* LEFT JOIN tm_order_makloon_panel mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_makloon_qcset_new' AND mm.i_status = '6' */
            LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_makloon_qcset_new' AND mm.i_status IN ('1','2','3','6')
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id,$ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d',strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("WITH CTE AS (
                SELECT * FROM tm_keluar_makloon_qcset_new WHERE id = $id
            )
            SELECT
                a.* , b.id_material,b.bagian , b.i_panel , c.i_material , c.e_material_name , coalesce(n_saldo_akhir,0) n_saldo_akhir , e.e_marker_name, a.id_marker, f.e_satuan_name,
                g.i_product_base, g.e_product_basename, g.e_color_name, g.e_size_name,
                COALESCE(a.n_qty_penyusun, b.n_qty_penyusun) n_qty_penyusun,
                (a.n_quantity/ COALESCE(a.n_qty_penyusun, b.n_qty_penyusun)) n_quantity_product_wip
            FROM tm_keluar_makloon_qcset_item_new a
            INNER JOIN tm_panel_item b ON a.id_panel_item = b.id
            INNER JOIN tr_material c ON b.id_material = c.id
            LEFT JOIN produksi.f_mutasi_saldoawal_pengesettan_panel(
                (SELECT id_company FROM CTE),
                (SELECT to_char(d_document, 'YYYYMM') FROM CTE),
                '9999-01-01',
                '9999-01-31',
                (SELECT to_char(d_document, 'YYYY-MM-01')::date FROM CTE),
                (SELECT d_document::date FROM CTE),
                (SELECT i_bagian FROM CTE)
            ) d ON d.id_product_wip = b.id_product_wip AND d.i_panel = b.i_panel
            INNER JOIN tr_marker e ON a.id_marker = e.id
            /* INNER JOIN tr_satuan f ON f.i_satuan_code = c.i_satuan_code AND f.id_company = c.id_company */
            LEFT JOIN (
                SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, a.i_satuan_code, a.id_company, d.e_size_name
                FROM tr_product_base a
                INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                LEFT JOIN tr_size d ON d.id = a.id_size
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
            ) g ON (g.id_product_wip = b.id_product_wip)
            left JOIN tr_satuan f ON (f.i_satuan_code = g.i_satuan_code AND f.id_company = g.id_company)
            WHERE a.id_document = '$id'
            ORDER BY b.id_product_wip ASC, a.id ASC
        ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function detail_print($id,$ibagian)
    {
        return $this->db->query(
            "SELECT DISTINCT
                g.i_product_base, concat(g.e_product_basename,' ~ ',g.e_color_name,' ~ ',g.e_size_name) AS e_product_basename, g.e_color_name, g.e_size_name,
                round((a.n_quantity/ coalesce(a.n_qty_penyusun,b.n_qty_penyusun)),0) AS n_quantity, 'SET' AS e_satuan_name, string_agg(nullif(a.e_remark,''), ', ') as e_remark
            FROM tm_keluar_makloon_qcset_item_new a
            INNER JOIN tm_panel_item b ON a.id_panel_item = b.id
            INNER JOIN tr_material c ON b.id_material = c.id
            INNER JOIN tr_marker e ON a.id_marker = e.id
            /* INNER JOIN tr_satuan f ON f.i_satuan_code = c.i_satuan_code AND f.id_company = c.id_company */
            LEFT JOIN (
                SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, a.i_satuan_code, a.id_company, d.e_size_name
                FROM tr_product_base a
                INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                LEFT JOIN tr_size d ON d.id = a.id_size
                WHERE a.id_company = '$this->id_company' AND a.f_status = 't'
            ) g ON (g.id_product_wip = b.id_product_wip)
            left JOIN tr_satuan f ON (f.i_satuan_code = g.i_satuan_code AND f.id_company = g.id_company)
            WHERE a.id_document = '$id'
            GROUP BY 1,2,3,4,5,6
            ORDER BY 1 ASC", FALSE);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, /* $iforecast, $dforecast,  */$eremarkh,$itujuan)
    {
        $data = array(
            'id_company'        => $this->session->userdata('id_company'),
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_type_makloon'   => $itype,
            'id_supplier'       => $ipartner,
            /* 'i_forecast'      => $iforecast,
            'd_forecast'      => $dforecast, */
            'e_remark'          => $eremarkh,
            'd_update'          => current_datetime(),
            'id_kategori_jahit' => $itujuan
        );
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_makloon_qcset_new', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (ON UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_keluar_makloon_qcset_item_new');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus($id, $istatus)
    {
        /* if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_makloon_qcset_new', $data); */

        if ($istatus=='3' || $istatus== '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_keluar_makloon_qcset_new a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();
            if ($istatus == '3') {
            	if ($awal->i_approve_urutan - 1 == 0 ) {
            		$data = array(
	                    'i_status'  => $istatus,
                    );
            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
            	}
            	$this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6'){
            	if ($awal->i_approve_urutan + 1 > $awal->n_urut ) {
            		$data = array(
	                    'i_status' => $istatus,
	                    'i_approve_urutan' => $awal->i_approve_urutan + 1,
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_makloon_qcset_new');", FALSE);

                /** tujuan external maka buat order makloon barang jadi */
                if ($this->is_company_tujuan_external($id)) {
                    /** otomatis membuat order makloon */
                    require_once APPPATH . 'libraries/Generator_order_makloon.php';
                    $generator = new Generator_order_makloon($this->id_company, null, null, $this->global['folder']);
                    $generator->generate_ref($id);
                }
            }
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_makloon_qcset_new', $data);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function running_number($tgl, $i_bagian, $itujuan)
    {
        $tanggal = date('Y-m-d', strtotime($tgl));
        $periode = date('ym', strtotime($tanggal));

        /** tentukan prefix berdasarkan bagian yang dituju */
        $kode = 'STB';

        if ($itujuan == 2) {
            $kode = 'SJ';
        }

        $sql = <<<SQL
                WITH CTE AS (
                    SELECT i_type FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
                )
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM tm_keluar_makloon_qcset_new a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                WHERE b.i_type IN (SELECT i_type FROM CTE)
                    AND a.id_company = $this->id_company
                    AND to_char(d_document, 'yymm') = '$periode'
                    AND a.i_status <> '5'
                    AND a.i_document LIKE '%$kode%';
        SQL;

        // var_dump($sql); die();

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        $kode_lokasi = $this->session->userdata('short');
        // if ($kode == 'STB') {
            $sql = <<<SQL
                SELECT b.e_kode_lokasi
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
            SQL;
            $query = $this->db->query($sql);
            if ($query->num_rows() >= 1) {
                $kode_lokasi = $query->row()->e_kode_lokasi;
            } else {
                $kode_lokasi = '000';
            }
        // }

        if ($kode == 'SJ') {
            $kode_lokasi = $this->session->userdata('short') . '-' . $kode_lokasi;
        }

        $generated = $kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);

        return $generated;
    }

    public function is_company_tujuan_external($id)
    {
        $result = false;
        $sql = <<<SQL
            SELECT a.id_kategori_jahit
            FROM tm_keluar_makloon_qcset_new a
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if (
            $query->num_rows() > 0 &&
            ($query->row()->id_kategori_jahit == 2)
        ) {
            $result = true;
        }

        return $result;
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_keluar_makloon_qcset_new SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }

    public function product_wip($cari)
    {
        $idcompany = $this->session->userdata("id_company");
        return $this->db->query("SELECT DISTINCT
                a.id,
                a.i_product_wip,
                UPPER(a.e_product_wipname) AS e_product_wipname,
                b.e_color_name,
                s.e_size_name,
                s.e_remark
            FROM tm_panel_item x
            INNER JOIN tr_product_wip a ON (a.id = x.id_product_wip)
            INNER JOIN tr_product_base aa ON aa.id = a.id_product_base
            INNER JOIN tr_color b ON (aa.i_color = b.i_color AND aa.id_company = b.id_company)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.id_company = '$idcompany'
                AND aa.f_hidden = 'f'
                AND a.f_status = 't'
                AND b.f_status = 't'
                AND (a.i_product_wip ILIKE '%$cari%'
                    OR a.e_product_wipname ILIKE '%$cari%'
                    OR s.e_size_name ILIKE '%$cari%' OR s.e_remark ILIKE '%$cari%')
            ORDER BY
                a.i_product_wip ASC", false);
    }

    public function detailproduct($id, $i_bagian, $id_marker, $id_type_makloon=null, $d_document)
    {
        // $i_periode = date('Ym');
        // // $i_periode = date('202208');
        $d_jangka_awal  = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        // $d_from = date('Y-m-01');
        // // $d_from = date('Y-08-01');
        // $d_to = date('Y-m-t', strtotime($d_from));

        $d_document = date('Y-m-d', strtotime($d_document));
        $i_periode = date('Ym', strtotime($d_document));
        $d_from = date('Y-m-01', strtotime($d_document));
        $d_to = $d_document;


        $and_where = '';
        if ($id_type_makloon != null) {
            $sql = "SELECT f_printing, f_bordir FROM tr_type_makloon WHERE id = $id_type_makloon";
            $query = $this->db->query($sql);
            if ($query->num_rows() >=1) {
                $f_printing = $query->row()->f_printing;
                $f_bordir = $query->row()->f_bordir;
                if ($f_printing == 't') {
                    $and_where = "AND a.f_print = 't'";
                }

                if ($f_bordir == 't') {
                    $and_where = "AND a.f_bordir = 't'";
                }
            }
        }

        $sql = <<<SQL
            SELECT DISTINCT a.id, a.id_product_wip, a.i_panel, a.bagian,
                a.n_qty_penyusun, c.i_product_wip, UPPER(c.e_product_wipname) AS e_product_wipname,
                d.id AS id_color, d.e_color_name, b.id AS id_material, b.i_material,
                UPPER(b.e_material_name) AS e_material_name, coalesce(n_saldo_akhir,0) n_saldo_akhir
            FROM tm_panel_item a
            INNER JOIN tr_material b ON (b.id = a.id_material)
            INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
            INNER JOIN tr_color d ON (d.i_color = c.i_color AND d.id_company = c.id_company )
            INNER JOIN tm_panel e ON (e.id_product_wip = a.id_product_wip)
            LEFT JOIN (
                SELECT id_product_wip, i_panel, SUM(n_saldo_akhir) n_saldo_akhir 
                FROM f_mutasi_saldoawal_pengesettan_panel
                ('$this->id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian')
                GROUP BY 1, 2
            ) f ON f.id_product_wip = a.id_product_wip AND f.i_panel = a.i_panel
            WHERE a.id_product_wip = '$id' 
                AND a.id_marker = '$id_marker' 
                AND a.f_status = 't' 
                AND c.id_company = '$this->id_company'
                $and_where
            ORDER BY c.i_product_wip, b.i_material ASC
        SQL;

        return $this->db->query($sql);
    }

    public function detail_sheet($id)
    {
        return $this->db->query(
            "SELECT DISTINCT
                g.i_product_base, g.id_product_wip, g.e_product_basename, g.e_color_name, g.e_size_name,
                round((a.n_quantity/ b.n_qty_penyusun),0) n_quantity_wip, 'SET' AS e_satuan_name, a.e_remark,
                b.i_panel, b.bagian, b.n_qty_penyusun, b.n_panjang_gelar, a.n_quantity
            FROM tm_keluar_makloon_qcset_item_new a
            INNER JOIN tm_panel_item b ON a.id_panel_item = b.id
            INNER JOIN tr_material c ON b.id_material = c.id
            INNER JOIN tr_marker e ON a.id_marker = e.id
            /* INNER JOIN tr_satuan f ON f.i_satuan_code = c.i_satuan_code AND f.id_company = c.id_company */
            LEFT JOIN (
                SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, a.i_satuan_code, a.id_company, d.e_size_name
                FROM tr_product_base a
                INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                LEFT JOIN tr_size d ON d.id = a.id_size
                WHERE a.id_company = '$this->id_company' AND a.f_status = 't'
            ) g ON (g.id_product_wip = b.id_product_wip)
            left JOIN tr_satuan f ON (f.i_satuan_code = g.i_satuan_code AND f.id_company = g.id_company)
            WHERE a.id_document = '$id'
            ORDER BY 1 ASC", FALSE);
    }

    public function validasi_stok($id)
    {
        $is_valid = true;

        $sql = <<<SQL
            WITH CTE_ITEM AS (
                SELECT b.id_company, b.id, b.i_document, b.d_document, b.i_bagian, b.id_kategori_jahit, 
                    a.id_panel_item, a.n_quantity, a.n_quantity_sisa, a.id_marker, a.id_product_wip, c.i_panel
                FROM tm_keluar_makloon_qcset_item_new a
                INNER JOIN tm_keluar_makloon_qcset_new b ON b.id = a.id_document
                INNER JOIN tm_panel_item c ON c.id = a.id_panel_item
                WHERE b.id = $id
            ),
            CTE_HEADER AS (
                SELECT DISTINCT id, id_company, i_document, d_document, i_bagian, id_kategori_jahit,
                    to_char(d_document, 'YYYY-MM-01') AS d_from,
                    d_document AS d_to
                FROM CTE_ITEM
            ),
            QUERY AS (
                SELECT 
                    a.id_product_wip, a.i_panel, a.n_quantity,
                    COALESCE(b.n_saldo_akhir, 0) n_saldo_akhir, 
                    (COALESCE(b.n_saldo_akhir, 0) - a.n_quantity) AS n_sisa
                FROM CTE_ITEM a
                LEFT JOIN f_mutasi_saldoawal_pengesettan_panel(
                    (SELECT id_company FROM CTE_HEADER),
                    (SELECT to_char(d_document, 'YYYYMM')),
                    '9999-01-01',
                    '9999-01-31',
                    (SELECT d_from::date FROM CTE_HEADER),
                    (SELECT d_to::date FROM CTE_HEADER),
                    (SELECT i_bagian FROM CTE_HEADER)
                ) b ON b.id_product_wip = a.id_product_wip AND b.i_panel = a.i_panel
            )
            SELECT sum(
                    CASE
                        WHEN n_sisa < 0 THEN 1
                        ELSE 0
                    END
                ) AS is_has_minus
            FROM QUERY
        SQL;
        $query = $this->db->query($sql);
        if ($query->row()->is_has_minus > 0) {
            $is_valid = false;
        }

        return $is_valid;
    }

}
/* End of file Mmaster.php */
