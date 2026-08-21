<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{
    /*----------  LIST DATA SJ  ----------*/

    public function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        /* $cek = $this->db->query(
            "
            SELECT
                i_bagian
            FROM
                tm_sj a
            WHERE
                i_status <> '5'
                $and
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company')",
            FALSE
        );

        if ($this->departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company')";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH CTE AS (SELECT DISTINCT
                0 AS NO,
                bg.e_bagian_name,
                a.id,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_customer,
                b.e_customer_name,
                a.id_document_reff,
                ba.i_referensi AS document_referensi,
                a.e_remark,
                to_char(a.d_receive, 'dd-mm-yyyy') AS d_receive,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                a.i_status,
                a.n_print,
                a.f_printed,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                a.f_packing_list
            FROM
                tm_sj a
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            LEFT JOIN tm_spb ba ON
                (a.id_document_reff = ba.id AND
                ba.id_company = a.id_company)
            LEFT JOIN tr_customer b ON
                (b.id = a.id_customer AND
                b.id_company = a.id_company)
            LEFT JOIN public.tr_menu_approve e on
                (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on
                (e.i_level = l.i_level)
            LEFT JOIN tr_bagian bg ON bg.i_bagian = a.i_bagian AND bg.id_company = a.id_company
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE
                a.i_status <> '5'
                AND a.id_company = '$this->company' AND a.f_material_jual = 't'
                $and
                AND a.i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company')
            )
            SELECT NO, e_bagian_name, id, i_document, d_document, id_customer, e_customer_name, id_document_reff, document_referensi,
                e_remark, d_receive, e_status_name, label_color, i_level, e_level_name, i_status, n_print, f_printed, id_closing, i_menu,
                folder, dfrom, dto, f_packing_list
            FROM CTE
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
            ",
            FALSE
        );

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit(
            'n_print',
            function ($data) {
                if ($data['n_print'] > 0) {
                    $status = 'Sudah ' . $data['n_print'] . ' x';
                    $warna  = 'info';
                } else {
                    $status = 'Belum';
                    $warna  = 'danger';
                }
                return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
            }
        );

        $datatables->add(
            'action',
            function ($data) {
                $id            = trim($data['id']);
                $id_customer   = trim($data['id_customer']);
                $i_status      = trim($data['i_status']);
                $dfrom         = trim($data['dfrom']);
                $dto           = trim($data['dto']);
                $i_menu        = $data['i_menu'];
                $folder        = trim($data['folder']);
                $i_level       = $data['i_level'];
                $d_document    = $data['d_document'];
                $d_receive = $data['d_receive'];
                $n_print = $data['n_print'];
                $f_printed     = $data['f_printed'];
                $id_closing = $data['id_closing'];
                $f_packing_list = $data['f_packing_list'];
                $data = '';
                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$d_document/$dfrom/$dto/$id_customer\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-2'></i></a>";
                }
                if ($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$d_document/$dfrom/$dto/id_customer\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                        }
                    }
                    if (check_role($i_menu, 7) && $i_status == '2') {
                        if ($i_level == $this->i_level || 1 == $this->i_level) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$d_document/$dfrom/$dto/$id_customer\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-2'></i></a>";
                        }
                    }
                    if (check_role($i_menu, 5)) {
                        if ($i_status == '6' && $f_printed == 'f') {
                            // $data .= "<a href=\"#\" title='Print Harga' onclick='cetak($id,\"y\"); return false;'><i class='ti-printer fa-lg mr-2 text-warning'></i></a>";
                            $data .= "<a href=\"#\" title='Print Non Harga' class='text-success' onclick='cetak($id,\"t\"); return false;'><i class='ti-printer fa-lg mr-2'></i></a>";

                            // cek packing list
                            if ($f_packing_list == 't') {
                                $data .= "<a href=\"#\" title='Print Packing List' class='text-danger' onclick='cetak($id,\"packing_list\"); return false;'><i class='ti-printer fa-lg mr-2'></i></a>";
                            }
                        }
                    }

                    /** user power rollback 8 */
                    if (check_role($i_menu, 8) && ($i_status == '6') && ($f_printed == 't')) {
                        $data .= "<a href=\"#\" title='Cetak Ulang' onclick='cetak_ulang(\"$id\"); return false;'><i class='ti-reload mr-3 text-danger fa-lg'></i></a>";
                    }

                    if (check_role($i_menu, 4) && ($i_status == '1')) {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-2'></i></a>";
                    }

                    // receive
                    if ($i_status == '6' and $d_receive == null) {
                        $data .= "<a href=\"#\" title='Terima Barang' onclick='show(\"$folder/cform/receive/$id/$d_document/$dfrom/$dto/$id_customer\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
                    }
                }

                return $data;
            }
        );
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('id');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_customer');
        $datatables->hide('id_document_reff');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        $datatables->hide('f_printed');
        $datatables->hide('f_packing_list');
        return $datatables->generate();
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.i_type in ('01','02','03')
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NO DOKUMEN BERDASARKAN TANGGAL DAN BAGIAN PEMBUAT  ----------*/
    /** bagian diabaikan, gudang jadi, gudang material, gudang aks gabung dalam satu urutan */
    public function runningnumber($thbl, $tahun, $ibagian)
    {
        /* if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun);
        } */
        // $id_company = $this->session->userdata('id_company');

        // $type = 'SJ';

        // /** cek dulu nomor delete pada periode yg sama */
        // $sql = <<<SQL
        //     SELECT i_document
        //     FROM tm_sj
        //     WHERE i_status IN ('5')
        //         AND to_char(d_document, 'yymm') = '$thbl'
        //         AND i_document LIKE '%SJ%'
        //         AND id_company = $this->company
        //         AND i_document NOT IN (
        //                                 SELECT i_document
        //                                 FROM tm_sj
        //                                 WHERE i_status IN ('1', '2', '3', '6')
        //                                     AND to_char(d_document, 'yymm') = '$thbl'
        //                                     AND i_document LIKE '%SJ%'
        //                                     AND id_company = $this->company
        //         )
        //     ORDER BY i_document ASC
        // SQL;

        // $query = $this->db->query($sql, false);
        // if ($query->num_rows() > 0) {
        //     $result = $query->result()[0];
        //     return $result->i_document;
        // }

        // /** generate nomor dokumen baru */
        // /** penomoran percompany bukan bagian */
        // $sql = <<<SQL
        //         SELECT max(right(i_document, 4))::NUMERIC + 1 AS max
        //         FROM tm_sj a
        //         WHERE
        //             id_company = $id_company
        //             AND i_document ILIKE '$type%'
        //             AND i_status <> '5'
        //             AND to_char(d_document, 'YYYY') = '$tahun'
        // SQL;

        // $query = $this->db->query($sql);
        // $max = $query->row()->max;
        // $max = sprintf('%04d', $max);

        // // $kode_lokasi_pengirim = strtoupper($this->session->userdata('short'));
        // // if ($type == 'STB') {
        // //     $sql = <<<SQL
        // //         SELECT b.e_kode_lokasi
        // //         FROM tr_bagian a
        // //         INNER JOIN tr_type b ON b.i_type = a.i_type
        // //         WHERE i_bagian = '$ibagian' AND id_company = $id_company
        // //     SQL;
        // //     $query = $this->db->query($sql);
        // //     $kode_lokasi_pengirim = $query->row()->e_kode_lokasi;
        // // }

        // $generated = "$type-$thbl-$max";

        // return $generated;


        /** cek dulu nomor delete pada periode yg sama */
        $sql = <<<SQL
            SELECT i_document
            FROM tm_sj
            WHERE i_status IN ('5')
                AND to_char(d_document, 'yymm') = '$thbl'
                AND i_document LIKE '%SJ%'
                AND id_company = $this->company
                AND i_document NOT IN (
                                        SELECT i_document
                                        FROM tm_sj
                                        WHERE i_status IN ('1', '2', '3', '6')
                                            AND to_char(d_document, 'yymm') = '$thbl'
                                            AND i_document LIKE '%SJ%'
                                            AND id_company = $this->company
                )
            ORDER BY i_document ASC
        SQL;

        $query = $this->db->query($sql, false);
        if ($query->num_rows() > 0) {
            $result = $query->result()[0];
            return $result->i_document;
        }

        $kode = 'SJ';

        $query = $this->db->query(
            "SELECT
                /* max(substring(i_document, 9, 4)) AS max */
                max(split_part(i_document, '-', 3)::int) as max
            FROM
                tm_sj
            WHERE to_char (d_document, 'yyyy') = '$tahun'
                AND i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND substring(i_document, 1, 2) = '$kode'
                /*AND substring(i_document, 4, 2) = substring('$thbl', 1, 2)*/
                AND id_company = '$this->company'",
            FALSE
        );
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

    public function running_number_new($tahun, $ibagian, $id_area)
    {
        $thbl = format_ym($tahun);
        $tahun = format_Y($tahun);
        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, null, $id_area);
        }
        $kode_area = $this->db->query("SELECT i_area FROM tr_area WHERE id = '$id_area'")->row()->i_area;
        $kode = 'SJ';
        $query = $this->db->query(
            "SELECT max(right(i_document_new, 4)) AS max
            FROM tm_sj
            WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5' AND id_area = '$id_area'
                AND id_company = '$this->company'"
        );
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
            $number = $kode . "-" . $thbl . "-" . $kode_area . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer  = $kode . "-" . $thbl . "-" . $kode_area . $number;
            return $nomer;
        }
    }

    public function runningnumber_old($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query(
            "SELECT
                substring(i_document, 1, 2) AS kode
            FROM tm_sj
            WHERE i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND id_company = '$this->company'
            ORDER BY id DESC"
        );
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJ';
        }
        $query = $this->db->query(
            "SELECT
                max(substring(i_document, 9, 4)) AS max
            FROM
                tm_sj
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                AND substring(i_document, 1, 2) = '$kode'
                AND substring(i_document, 4, 2) = substring('$thbl', 1, 2)
                AND id_company = '$this->company'",
            FALSE
        );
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

    /*----------  CEK DOKUMENT SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_sj');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI AREA BERDASARKAN JENIS SPB  ----------*/

    public function area($cari)
    {
        return $this->db->query("SELECT
                DISTINCT a.id,
                a.i_area,
                a.e_area
            FROM
                tr_area a
            JOIN tm_spb b ON
                (b.id_area = a.id)
            JOIN tm_spb_item c ON
                (c.id_document = b.id)
            WHERE
                a.f_status = 't'
                AND b.i_status = '6'
                AND b.id_company = $this->company
                AND (i_area LIKE '%$cari%'
                    OR e_area ILIKE '%$cari%')
                AND c.n_quantity_sisa > 0
            ORDER BY id
            ", FALSE);
    }

    /*----------  CARI CUSTOMER BERDASARKAN AREA DAN JENIS SPB  ----------*/

    public function customer($cari, $iarea)
    {
        return $this->db->query("SELECT
            DISTINCT a.id,
                a.i_customer,
                a.e_customer_name
            FROM
                tr_customer a
            JOIN tm_spb b ON
                (a.id = b.id_customer
                AND b.id_company = a.id_company)
            JOIN tm_spb_item c ON
                (c.id_document = b.id)
            WHERE
                a.f_status = 't'
                AND b.i_status = '6'
                AND b.id_area = '$iarea'
                AND (a.e_customer_name ILIKE '%$cari%'
                OR a.i_customer ILIKE '%$cari%')
                AND a.id_company = '$this->company'
                AND c.n_quantity_sisa > 0
            ORDER BY 3
        ", FALSE);
    }

    /*----------  CARI REFERENSI BERDASARKAN JENIS SPB DAN CUSTOMER  ----------*/

    public function referensi($cari, $icustomer, $iarea, $ibagian)
    {
        $sql = <<<SQL
            SELECT DISTINCT
                a.i_document||' ~ '||coalesce(nullif(a.i_referensi, ''),'Tidak Ada No. Referensi') AS i_document, a.id, to_char(d_document, 'dd-mm-yyyy') as d_document
            FROM tm_spb a
            INNER JOIN tm_spb_item c ON a.id = c.id_document AND a.id_company = c.id_company
            INNER JOIN tr_jenis_barang_keluar d ON (d.id = a.id_jenis_barang_keluar)
            INNER JOIN tr_product_base e ON e.id = c.id_product
            INNER JOIN tr_bagian f ON f.i_bagian = '$ibagian' AND f.id_company = e.id_company
            INNER JOIN tr_type g ON g.i_type = f.i_type
            LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status = '6'
                AND a.id_area = '$iarea'
                AND a.id_customer = '$icustomer'
                AND COALESCE(c.n_quantity_sisa, 0) > 0
                AND (TRIM(a.i_document) ILIKE '%$cari%')
                AND a.id NOT IN (SELECT id_document_reff
                                    FROM tm_sj
                                    WHERE i_status IN ('1', '2', '6')
                                    AND id_company = '$this->company'
                                )
                AND e.f_status = 't' AND e.id_material_jual IS NOT NULL
                AND e.i_kode_group_barang = g.i_kode_group_barang
                AND k.id_closing IS NULL
        SQL;
        return $this->db->query($sql);
    }

    /*----------  GET DETAIL REFERENSI  ----------*/

    public function getdetailrefeks($id, $i_customer, $d_document = null, $i_bagian = null)
    {
        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }


        return $this->db->query("SELECT
                a.i_document,
                a.id,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_harga_kode,
                b.id_product,
                c.i_product_base,
                c.e_product_basename,
                b.n_quantity,
                b.n_quantity_sisa,
                b.v_price,
                b.n_diskon1,
                b.n_diskon2,
                b.n_diskon3,
                b.v_diskon_tambahan,
                d.n_customer_toplength,
                d.e_customer_name,
                e.e_color_name,
                COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE 0 END, 0) AS n_stock,
                COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir-COALESCE(h.n_quantity_sj,0) ELSE 0-COALESCE(h.n_quantity_sj,0) END, 0) AS n_stock_outstanding,
                CASE
                    WHEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE 0 END, 0) >= b.n_quantity_sisa THEN b.n_quantity_sisa
                    WHEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE 0 END, 0) < b.n_quantity_sisa
                    AND COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE 0 END, 0) > 0
                    THEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE 0 END, 0)
                    ELSE 0
                END AS n_do,
                COALESCE(n_quantity_fc, 0) AS n_quantity_fc,
                s.e_remark AS e_size_remark,
                a.f_jasa,
                x.f_barcode_roll,
                c.id_material_jual
            FROM tm_spb a
            INNER JOIN tm_spb_item b ON (a.id = b.id_document AND a.id_company = b.id_company)
            INNER JOIN tr_product_base c ON (b.id_product = c.id AND b.id_company = c.id_company)
            INNER JOIN tr_customer d ON (a.id_customer = d.id AND a.id_company = d.id_company)
            INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
            LEFT JOIN produksi.f_mutasi_material_git('$this->id_company', '$i_periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '$i_bagian', '6', '') f ON (f.id_material = c.id_material_jual)
            LEFT JOIN (SELECT id_product, sum(n_quantity_fc) AS n_quantity_fc FROM produksi.f_get_forecast_distributor('$this->id_company','$i_periode','$i_customer') GROUP BY 1) g ON (g.id_product = c.id)
            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' AND a.id_document_reff <> '$id' GROUP BY 1) h ON (h.id_product = c.id)
            LEFT JOIN tr_size s on s.id = c.id_size
            LEFT JOIN tr_material x on c.id_material_jual = x.id
            WHERE
                COALESCE (b.n_quantity_sisa, 0) > 0
                AND a.id = '$id'
            ORDER BY b.id ASC
        ", FALSE);
    }

    /*----------  RUNNING ID SJ  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_sj');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $isj, $datedocument, $ibagian, $ireferensi, $icustomer, $ecustomername, $ncustop, $idarea, $idharga, $eremark)
    {
        $runnimg_number_new = /* (get_flag_number() == 't') ? */ $this->running_number_new($datedocument, $ibagian, $idarea) /* : null */;
        $data = array(
            'id'                    => $id,
            'id_company'            => $this->company,
            'i_document'            => $isj,
            'i_document_new'        => $runnimg_number_new,
            'd_document'            => $datedocument,
            'i_bagian'              => $ibagian,
            'id_document_reff'      => $ireferensi,
            'id_customer'           => $icustomer,
            'e_customer_name'       => $ecustomername,
            'n_customer_toplength'  => $ncustop,
            'id_area'               => $idarea,
            'id_harga_kode'         => $idharga,
            'e_remark'              => $eremark,
            'f_material_jual' => 't'
        );
        $this->db->insert('tm_sj', $data);
        return $runnimg_number_new;
    }

    /*----------  SIMPAN DARA ITEM  ----------*/

    public function insertdetail($id, $ireferensi, $iproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vdiskontotal, $vtotal, $edesc, $id_barcodes = [], $barcode = [])
    {
        if (!empty($id_barcodes)) {
            $id_barcodes = "{" . join(",", $id_barcodes) . "}";
        }

        $data = array(
            'id_company'            => $this->company,
            'id_document'           => $id,
            'id_document_reff'      => $ireferensi,
            'id_product'            => $iproduct,
            'n_quantity'            => $nquantity,
            'n_quantity_sisa'       => $nquantity,
            'v_price'               => $vprice,
            'n_diskon1'             => $ndiskon1,
            'n_diskon2'             => $ndiskon2,
            'n_diskon3'             => $ndiskon3,
            'v_diskon1'             => $vdiskon1,
            'v_diskon2'             => $vdiskon2,
            'v_diskon3'             => $vdiskon3,
            'v_diskon_tambahan'     => $vdiskonplus,
            'v_diskon_total'        => $vdiskontotal,
            'v_total'               => $vtotal,
            'e_remark'              => $edesc,
            'id_barcodes' => $id_barcodes
        );
        $this->db->insert('tm_sj_item', $data);
        $id_item = $this->db->insert_id();

        // INSERT BARCODE BTB
        if (!empty($barcode)) {
            foreach ($barcode as $bc) {
                $qty = replace_coma($bc['n_quantity_barcode']);
                if ($qty > 0) {
                    $this->db->insert('tm_sj_barcode_btb', [
                        'id_item'        => $id_item,
                        'id_btb_barcode' => $bc['id'],
                        'n_qty_prod'     => $qty,
                    ]);
                }
            }
        }
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_sj');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian <>', $ibagianold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  BACA EDIT HEADER  ----------*/

    public function baca_header($id)
    {
        return $this->db->query("SELECT
                a.id,
                a.id_company,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.i_bagian,
                e.e_bagian_name,
                c.i_bagian AS ibagian_reff,
                a.id_document_reff,
                c.i_document AS i_referensi,
                to_char(c.d_document, 'dd-mm-yyyy') AS d_referensi,
                a.id_customer,
                i_customer,
                b.e_customer_name,
                e_city_name,e_customer_address,
                a.id_area,
                i_area,
                f.e_area,
                a.i_status,
                d.e_status_name,
                a.e_remark,
                a.n_customer_toplength,
                a.id_harga_kode,
                a.v_diskon,
                a.v_kotor,
                a.v_ppn,
                a.v_bersih,
                a.v_dpp,
                COALESCE(a.v_dpp_new, a.v_dpp) AS v_dpp_new,
                '' as e_jenis_spb,
                a.n_ppn,
                c.i_referensi AS i_referensi_spb,
                c.f_jasa
            FROM
                tm_sj a
            INNER JOIN tr_area f ON
                a.id_area = f.id
            INNER JOIN tr_customer b ON
                a.id_customer = b.id
                AND a.id_company = b.id_company
            INNER JOIN tm_spb c ON
                a.id_document_reff = c.id
                AND a.id_company = c.id_company
            INNER JOIN tr_status_document d ON
                d.i_status = a.i_status
            INNER JOIN tr_bagian e ON
                e.i_bagian = a.i_bagian
                AND a.id_company = e.id_company
            INNER JOIN tr_city h ON
                (h.id = b.id_city)
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    /*----------  BACA EDIT DETAIL  ----------*/

    public function baca_detail($id, $d_document = null, $i_bagian)
    {
        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        // periode ambil ke waktu saat ini
        // $i_periode = date('Ym');
        // $dfrom = date('Y-m-01');
        // $dto = date('Y-m-t');

        $sql = <<<SQL
            SELECT
                DISTINCT ON
                (a.id_product) b.id,
                a.id,
                b.id_company,
                b.i_document,
                b.id_document_reff,
                a.id_product,
                c.i_product_base,
                c.e_product_basename,
                e_satuan_name,
                d.n_quantity AS nquantity_permintaan,
                d.n_quantity_sisa AS nquantity_pemenuhan,
                a.n_quantity,
                a.n_quantity_sisa,
                d.v_price,
                d.n_diskon1,
                d.n_diskon2,
                d.n_diskon3,
                d.v_diskon_tambahan,
                a.e_remark,
                /* f.saldo_akhir */
                /* COALESCE(CASE WHEN e.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) saldo_akhir,*/
                COALESCE (x.n_saldo_akhir, 0) AS saldo_akhir,
                cc.e_color_name,
                array_to_json(a.id_barcodes) AS id_barcodes,
                ss.e_remark AS e_size_remark,
                y.f_barcode_roll,
                c.id_material_jual,
                z.barcode
            FROM tm_sj_item a
            JOIN tm_sj b ON b.id = a.id_document
            JOIN tr_product_base c ON a.id_product = c.id
            JOIN tr_satuan s ON s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
            JOIN tm_spb_item d ON (b.id_document_reff = d.id_document) AND (d.id_product = a.id_product)
            JOIN tm_spb e ON (e.id = d.id_document)
            /* LEFT JOIN f_mutasi_stock_gudang_jadi_git (
                '$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto',''
                ) f ON (f.id_product_base = c.id AND c.id_company = f.id_company) */
            LEFT JOIN f_mutasi_material_git(
                '$this->id_company', '$i_periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '$i_bagian', '6', ''
                ) x ON x.id_material = c.id_material_jual
            LEFT JOIN tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
            LEFT JOIN tr_size ss ON ss.id = c.id_size
            LEFT JOIN tr_material y on c.id_material_jual = y.id
            LEFT JOIN (
                SELECT a.id_item,
                    jsonb_agg(jsonb_build_object(
                        'id', a.id_btb_barcode,
                        'kodebarcode', convert_barcode_roll(a.id_btb_barcode),
                        'id_material_barcode', b.i_material,
                        'n_qty_prod', b.n_qty_prod,
                        'e_satuan_name', c.e_satuan_name,
                        'sisa', (b.n_qty_prod - coalesce(x.qty_digunakan,0)),
                        'n_quantity_barcode', a.n_qty_prod
                    )) AS barcode
                FROM tm_sj_barcode_btb a
                INNER JOIN tm_btb_barcode b ON a.id_btb_barcode = b.id
                LEFT JOIN tr_satuan c ON b.i_satuan_code_prod = c.i_satuan_code AND b.id_company = c.id_company
                LEFT JOIN f_stock_btb_barcode($this->id_company) x ON x.id_barcode = b.id
                GROUP BY 1
            ) z ON (z.id_item = a.id)
            WHERE b.id = '$id'
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function baca_detail_grouped($id, $d_document = null)
    {
        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        $sql = <<<SQL
                SELECT
                    b.id_company,
                    coalesce(b.i_document_new, b.i_document) AS i_document,
                    b.id_document_reff,
                    c.i_product_base,
                    c.e_product_basename,
                    e_satuan_name,
                    d.n_diskon1,
                    d.n_diskon2,
                    d.n_diskon3,
                    d.v_diskon_tambahan,
                    d.v_price,
                    COALESCE(CASE
                        WHEN e.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir
                        ELSE f.n_saldo_akhir_gradeb
                    END, 0) saldo_akhir,
                    SUM(a.n_quantity) AS n_quantity,
                    SUM(a.v_total) AS v_total,
                    STRING_AGG(CASE WHEN a.e_remark <> '' THEN a.e_remark END, ', ') AS e_remark
                FROM tm_sj_item a
                JOIN tm_sj b ON b.id = a.id_document
                JOIN tr_product_base c ON a.id_product = c.id
                JOIN tr_satuan s ON s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
                JOIN tm_spb_item d ON (b.id_document_reff = d.id_document) AND (d.id_product = a.id_product)
                JOIN tm_spb e ON (e.id = d.id_document)
                LEFT JOIN f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') f
                    ON (f.id_product_base = c.id AND c.id_company = f.id_company)
                WHERE b.id = '$id'
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function baca_detail_grouped_cetak($id, $d_document = null)
    {
        $sql = <<<SQL
                SELECT
                    b.id_company,
                    coalesce(b.i_document_new, b.i_document) AS i_document,
                    b.id_document_reff,
                    c.i_product_base,
                    c.e_product_basename,
                    a.v_price,
                    e_satuan_name,
                    round(SUM(a.n_quantity),2) AS n_quantity,
                    STRING_AGG(CASE WHEN a.e_remark <> '' THEN a.e_remark END, ', ') AS e_remark
                FROM tm_sj_item a
                JOIN tm_sj b ON b.id = a.id_document
                JOIN tr_product_base c ON a.id_product = c.id
                JOIN tr_satuan s ON s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
                JOIN tm_spb_item d ON (b.id_document_reff = d.id_document) AND (d.id_product = a.id_product)
                JOIN tm_spb e ON (e.id = d.id_document)
                WHERE b.id = '$id'
                GROUP BY 1,2,3,4,5,6,7
        SQL;

        return $this->db->query($sql, FALSE);
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $isj, $datedocument, $ibagian, $ireferensi, $icustomer, $ecustomername, $ncustop, $idarea, $idharga, $eremark)
    {
        $data = array(
            'id_company'            => $this->company,
            /* 'i_document'            => $isj, */
            'd_document'            => $datedocument,
            'i_bagian'              => $ibagian,
            'id_document_reff'      => $ireferensi,
            'id_customer'           => $icustomer,
            'e_customer_name'       => $ecustomername,
            'n_customer_toplength'  => $ncustop,
            'id_area'               => $idarea,
            'id_harga_kode'         => $idharga,
            'e_remark'              => $eremark,
            'd_update'              => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data);
    }

    /*----------  DELETE DETAIL SAAT UPDATE  ----------*/

    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_sj_item');
    }

    public function deleteBarcode($id_item)
    {
        $this->db->where('id_item', $id_item);
        $this->db->delete('tm_sj_barcode_btb');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function cekStokMaterial($id)
    {
        $i_periode = date('Ym');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-t');

        $getData = $this->db->query("
            SELECT b.i_bagian, c.id_material_jual, a.n_quantity, d.i_material FROM tm_sj_item a
            INNER JOIN tm_sj b on a.id_document = b.id
            LEFT JOIN tr_product_base c on a.id_product = c.id and a.id_company = c.id_company
            LEFT JOIN tr_material d on c.id_material_jual = d.id
            where a.id_document = $id
        ");

        $result = true;
        $message = '';

        if ($getData->num_rows() > 0) {
            foreach ($getData->result() as $data) {
                $id_material = $data->id_material_jual;
                $i_bagian = $data->i_bagian;

                $check = $this->db->query("
                    select a.id AS id_material, COALESCE(n_saldo_akhir, 0) as n_saldo_akhir
                    FROM tr_material a
                    LEFT JOIN produksi.f_mutasi_material_git('$this->id_company', '$i_periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '$i_bagian', '6', '') b ON b.id_material = a.id
                    where a.id = $id_material
                ")->row();

                if ((bool) !$check || ((int) $data->n_quantity > (int) $check->n_saldo_akhir)) {
                    $result = false;
                    $message = "Jumlah Material $data->i_material Melebihi Stok Tersedia.";
                    break;
                }
            }
        }

        $data = [
            'result' => $result,
            'message' => $message
        ];

        return $data;
    }

    public function cekStokBarcode($id)
    {
        $barcode = $this->db->query("
            select a.id_btb_barcode, sum(n_qty_prod) as total_qty_prod
            from tm_sj_barcode_btb a
            inner join tm_sj_item b on a.id_item = b.id
            where b.id_document = $id
            group by 1
        ");

        $result = true;
        $message = '';

        if ($barcode->num_rows() > 0) {
            foreach ($barcode->result() as $data) {

                $qty = $data->total_qty_prod;

                $cekstok = $this->db->query("
                    select * from f_stock_btb_barcode($this->id_company) where id_barcode = $data->id_btb_barcode
                ")->row();

                if ($qty > $cekstok->qty_sisa) {
                    $result = false;
                    $message = "Kuantitas Barcode Material $cekstok->i_material Melebihi Stok Tersedia.";
                    break;
                }
            }
        }

        $data = [
            'result' => $result,
            'message' => $message
        ];

        return $data;
    }

    public function changestatus($id, $istatus)
    {
        /* if ($istatus == '6') {
            $this->updatesisa($id);
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data); */
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_sj a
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
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $this->updatesisa($id);
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => $now,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sj');", FALSE);

                /** update ke tm_spb, ada constraint check n_quantity vs n_deliver */
                $sql = <<<SQL
                    UPDATE tm_spb_item SET n_deliver = x.n_quantity
                    FROM (
                        SELECT b.id_document_reff, b.id_product, b.n_quantity
                        FROM tm_sj a
                        INNER JOIN tm_sj_item b ON b.id_document = a.id
                        WHERE a.id = $id
                    ) x
                    WHERE x.id_document_reff = tm_spb_item.id_document AND x.id_product = tm_spb_item.id_product
                SQL;
                $this->db->query($sql);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }

        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data);
    }

    /*----------  END UPDATE STATUS DOKUMEN  ----------*/

    /*----------  UPDATE SISA  ----------*/

    public function updatesisa($id)
    {
        $idtypespb = $this->db->query("
            SELECT
                i_type_spb
            FROM
                tm_sj
            WHERE
                id = $id
            ", FALSE)->row()->i_type_spb;
        $query = $this->db->query("
            SELECT
                id_document,
                id_product,
                n_quantity,
                n_quantity_sisa,
                id_document_reff
            FROM
                tm_sj_item
            WHERE
                id_document = '$id'
            ", FALSE);

        // default idtypespb = 1
        if ($idtypespb == null or $idtypespb == '') {
            $idtypespb = '1';
        }

        if ($idtypespb == '1') {
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key) {
                    $nsisa = $this->db->query("
                        SELECT
                            n_quantity_sisa
                        FROM
                            tm_spb_item
                        WHERE
                            id_document     = '$key->id_document_reff'
                            AND id_product  = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                    ", FALSE);

                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                        UPDATE
                            tm_spb_item
                        SET
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE
                            id_document     = '$key->id_document_reff'
                            AND id_product  = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                        ", FALSE);
                    } else {
                        die();
                    }
                }
            }
        } else if ($idtypespb == '2') {
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key) {
                    $nsisa = $this->db->query("
                        SELECT
                            n_quantity_sisa
                        FROM
                            tm_spb_ds_item
                        WHERE
                            id_document     = '$key->id_document_reff'
                            AND id_product  = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                    ", FALSE);

                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                        UPDATE
                            tm_spb_ds_item
                        SET
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE
                            id_document     = '$key->id_document_reff'
                            AND id_product  = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                        ", FALSE);
                    } else {
                        die();
                    }
                }
            }
        } else if ($idtypespb == '3') {
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key) {
                    $nsisa = $this->db->query("
                        SELECT
                            n_quantity_sisa
                        FROM
                            tm_spb_distributor_item
                        WHERE
                            id_document     = '$key->id_document_reff'
                            AND id_product  = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                    ", FALSE);

                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                        UPDATE
                            tm_spb_distributor_item
                        SET
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE
                            id_document     = '$key->id_document_reff'
                            AND id_product  = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                        ", FALSE);
                    } else {
                        die();
                    }
                }
            }
        }
    }

    /*----------  RUNNING ID SPB TURUNAN  ----------*/

    public function runningidspb($ijenis)
    {
        if ($ijenis == '1') {
            $this->db->select('max(id) AS id');
            $this->db->from('tm_spb');
            return $this->db->get()->row()->id + 1;
        } else if ($ijenis == '2') {
            $this->db->select('max(id) AS id');
            $this->db->from('tm_spb_ds');
            return $this->db->get()->row()->id + 1;
        } else if ($ijenis == '3') {
            $this->db->select('max(id) AS id');
            $this->db->from('tm_spb_distributor');
            return $this->db->get()->row()->id + 1;
        }
    }

    /*----------  RUNNING NOMOR DOKUMEN SPB TURUNAN  ----------*/

    public function runningnumberspb($thbl, $tahun, $ibagian, $ijenis, $id_area = null)
    {
        // if ($ijenis == '1') {
        //     $cek = $this->db->query(
        //         "
        //         SELECT
        //             substring(i_document, 1, 3) AS kode
        //         FROM
        //             tm_spb
        //         WHERE
        //             i_status <> '5'
        //             AND i_bagian = '$ibagian'
        //             AND id_company = '$this->company'
        //         ORDER BY
        //             id DESC"
        //     );
        //     if ($cek->num_rows() > 0) {
        //         $kode = $cek->row()->kode;
        //     } else {
        //         $kode = 'SPB';
        //     }
        //     $query = $this->db->query("
        //         SELECT
        //             max(substring(i_document, 10, 4)) AS max
        //         FROM
        //             tm_spb
        //         WHERE to_char (d_document, 'YYMM') >= '$thbl'
        //             AND i_status <> '5'
        //             AND i_bagian = '$ibagian'
        //             AND substring(i_document, 1, 3) = '$kode'
        //             AND id_company = '$this->company'
        //     ", false);
        //     if ($query->num_rows() > 0) {
        //         $row = $query->row();
        //         $number = $row->max + 1;
        //         $number = sprintf('%04d', $number);
        //         $number = $kode . "-" . $thbl . "-" . $number;
        //         return $number;
        //     } else {
        //         $number = "0001";
        //         $nomer  = $kode . "-" . $thbl . "-" . $number;
        //         return $nomer;
        //     }
        // } else if ($ijenis == '2') {
        //     $cek = $this->db->query("
        //         SELECT
        //             substring(i_document, 1, 5) AS kode
        //         FROM
        //             tm_spb_ds
        //         WHERE
        //             i_status <> '5'
        //             AND i_bagian = '$ibagian'
        //             AND id_company = '$this->company'
        //         ORDER BY id DESC", FALSE);
        //     if ($cek->num_rows() > 0) {
        //         $kode = $cek->row()->kode;
        //     } else {
        //         $kode = 'SPBDS';
        //     }
        //     $query = $this->db->query("
        //         SELECT
        //             max(substring(i_document, 12, 6)) AS max
        //         FROM
        //             tm_spb_ds
        //         WHERE
        //             to_char (d_document, 'yyyy') >= '$tahun'
        //             AND i_status <> '5'
        //             AND i_bagian = '$ibagian'
        //             AND id_company = '$this->company'
        //             AND substring(i_document, 1, 5) = '$kode'
        //             AND substring(i_document, 7, 2) = substring('$thbl',1,2)
        //         ", FALSE);
        //     if ($query->num_rows() > 0) {
        //         foreach ($query->result() as $row) {
        //             $no = $row->max;
        //         }
        //         $number = $no + 1;
        //         settype($number, "string");
        //         $n = strlen($number);
        //         while ($n < 6) {
        //             $number = "0" . $number;
        //             $n = strlen($number);
        //         }
        //         $number = $kode . "-" . $thbl . "-" . $number;
        //         return $number;
        //     } else {
        //         $number = "000001";
        //         $nomer  = $kode . "-" . $thbl . "-" . $number;
        //         return $nomer;
        //     }
        // } else if ($ijenis == '3') {
        //     $cek = $this->db->query(
        //         "
        //         SELECT
        //             substring(i_document, 1, 4) AS kode
        //         FROM
        //             tm_spb_distributor
        //         WHERE
        //             i_status <> '5'
        //             AND i_bagian = '$ibagian'
        //             AND id_company = '$this->company'
        //             ORDER BY id DESC LIMIT 1",
        //         FALSE
        //     );

        //     if ($cek->num_rows() > 0) {
        //         $kode = $cek->row()->kode;
        //     } else {
        //         $kode = 'SPBD';
        //     }
        //     $query = $this->db->query("
        //         SELECT
        //             max(substring(i_document, 11, 4)) AS max
        //         FROM
        //             tm_spb_distributor
        //         WHERE
        //             i_status <> '5'
        //             AND i_bagian = '$ibagian'
        //             AND id_company = '$this->company'
        //             AND substring(i_document, 1, 4) = '$kode'
        //             AND substring(i_document, 6, 2) = substring('$thbl',1,2)
        //             AND to_char (d_document, 'yyyy') >= '$tahun'
        //         ", FALSE);
        //     if ($query->num_rows() > 0) {
        //         foreach ($query->result() as $row) {
        //             $no = $row->max;
        //         }
        //         $number = $no + 1;
        //         settype($number, "string");
        //         $n = strlen($number);
        //         while ($n < 4) {
        //             $number = "0" . $number;
        //             $n = strlen($number);
        //         }
        //         $number = $kode . "-" . $thbl . "-" . $number;
        //         return $number;
        //     } else {
        //         $number = "0001";
        //         $nomer  = $kode . "-" . $thbl . "-" . $number;
        //         return $nomer;
        //     }
        // }

        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number('20718', $thbl, $tahun, null, $id_area);
        }

        $kode = 'SPB';
        $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_spb
                WHERE to_char (d_document, 'yyyy') = '$tahun' AND d_document >= '2025-08-01'
                AND i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $no = $row->max;
            }
            $number = (int) $no + 1;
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
    }

    /*----------  INSERT HEADER SPB TURUNAN  ----------*/

    public function insertspbnew($idbaru, $ibagian, $idocument, $datedocument, $iarea, $icustomer, $ireferensi, $datereferensi, $ndiskontotal, $nkotor, $nbersih, $vdpp, $vppn, $eremark, $ijenis, $idkodeharga, $ejenisspb)
    {
        if ($ijenis == '1') {
            // $query = $this->db->query("
            //     SELECT
            //         d_estimate,
            //         id_area,
            //         id_sales,
            //         i_referensi_op
            //     FROM
            //         tm_spb
            //     WHERE
            //         id = '$ireferensi'
            //         AND d_document = '$datereferensi'
            //     ", FALSE);
            // if ($query->num_rows() > 0) {
            //     foreach ($query->result() as $key) {
            //         $destimate    = $key->d_estimate;
            //         $idarea       = $key->id_area;
            //         $idsales      = $key->id_sales;
            //         $ireferensiop = $key->i_referensi_op;
            //     }
            // }

            // $data = array(
            //     'id'               => $idbaru,
            //     'id_company'       => $this->company,
            //     'i_document'       => $idocument,
            //     'd_document'       => $datedocument,
            //     'i_bagian'         => $ibagian,
            //     'd_estimate'       => $destimate,
            //     'id_customer'      => $icustomer,
            //     'id_area'          => $idarea,
            //     'id_sales'         => $idsales,
            //     'id_spb_referensi' => $ireferensi,
            //     'v_diskon'         => $ndiskontotal,
            //     'v_kotor'          => $nkotor,
            //     'v_ppn'            => $vppn,
            //     'v_bersih'         => $nbersih,
            //     'v_dpp'            => $vdpp,
            //     'id_harga_kode'    => $idkodeharga,
            //     'e_remark'         => $eremark,
            //     'd_entry'          => current_datetime(),
            // );
            // $this->db->insert('tm_spb', $data);

            $sql = <<<SQL
                    INSERT INTO produksi.tm_spb (
                        id, id_company, i_document, d_document, i_bagian, id_customer, id_area, id_salesman, i_referensi,
                        v_bruto, v_discount, v_dpp, v_ppn, v_netto, id_harga_kode, e_remark, e_jenis_spb, d_entry,
                        id_jenis_barang_keluar, n_ppn, f_spb_stockdaerah
                    )
                    SELECT $idbaru, $this->company, '$idocument', NOW(), i_bagian, id_customer, id_area, id_salesman, i_referensi,
                        v_bruto, v_discount, v_dpp, v_ppn, v_netto, id_harga_kode, '$eremark (Turunan)', e_jenis_spb, NOW(),
                        id_jenis_barang_keluar, n_ppn, f_spb_stockdaerah
                    FROM tm_spb
                    WHERE id = '$ireferensi'
            SQL;
            $this->db->query($sql);

            $sql = <<<SQL
                    UPDATE tm_spb SET id_spb_turunan = $idbaru WHERE id = '$ireferensi'
            SQL;
            $this->db->query($sql);
        } else if ($ijenis == '2') {
            $query = $this->db->query("
                SELECT
                    d_estimate,
                    id_area,
                    id_sales,
                    i_referensi_op
                FROM
                    tm_spb_ds
                WHERE
                    id = '$ireferensi'
                    AND d_document = '$datereferensi'
            ", FALSE);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key) {
                    $destimate    = $key->d_estimate;
                    $idarea       = $key->id_area;
                    $idsales      = $key->id_sales;
                    $ireferensiop = $key->i_referensi_op;
                }
            }

            $data = array(
                'id'               => $idbaru,
                'id_company'       => $this->company,
                'i_document'       => $idocument,
                'd_document'       => $datedocument,
                'i_bagian'         => $ibagian,
                'd_estimate'       => $destimate,
                'id_customer'      => $icustomer,
                'id_area'          => $idarea,
                'id_sales'         => $idsales,
                'id_spb_referensi' => $ireferensi,
                'v_diskon'         => $ndiskontotal,
                'v_kotor'          => $nkotor,
                'v_ppn'            => $vppn,
                'v_bersih'         => $nbersih,
                'v_dpp'            => $vdpp,
                'id_harga_kode'    => $idkodeharga,
                'e_remark'         => $eremark,
                'd_entry'          => current_datetime(),
            );
            $this->db->insert('tm_spb_ds', $data);
        } else if ($ijenis == '3') {
            $query = $this->db->query("
                SELECT
                    id_area,
                    i_referensi
                FROM
                    tm_spb_distributor
                WHERE
                    id = '$ireferensi'
                    AND d_document = '$datereferensi'
                ", FALSE);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key) {
                    $idarea       = $key->id_area;
                    $ireferensiop = $key->i_referensi;
                }
            }

            $data = array(
                'id'               => $idbaru,
                'id_company'       => $this->company,
                'i_document'       => $idocument,
                'd_document'       => $datedocument,
                'i_bagian'         => $ibagian,
                'i_referensi'      => $ireferensiop,
                'id_customer'      => $icustomer,
                'id_area'          => $idarea,
                'id_spb_referensi' => $ireferensi,
                'v_diskon'         => $ndiskontotal,
                'v_kotor'          => $nkotor,
                'v_ppn'            => $vppn,
                'v_bersih'         => $nbersih,
                'v_dpp'            => $vdpp,
                'id_harga_kode'    => $idkodeharga,
                'e_remark'         => $eremark,
                'e_jenis_spb'      => $ejenisspb,
                'd_entry'          => current_datetime(),
            );
            $this->db->insert('tm_spb_distributor', $data);
        }
    }

    /*----------  INSERT DETAIL SPB TURUNAN  ----------*/

    public function insertdetailspb($idbaru, $iproduct, $nsisa, $vprice, $_1ndiskon, $_2ndiskon, $_3ndiskon, $_1vdiskon, $_2vdiskon, $_3vdiskon, $vdiskonadd, $vtdiskon, $vtotal, $vtotalbersih, $edesc, $nsisab, $ijenis)
    {
        if ($ijenis == '1') {
            $data = array(
                'id_company'        => $this->company,
                'id_document'       => $idbaru,
                'id_product'        => $iproduct,
                'n_quantity'        => $nsisab,
                'n_quantity_sisa'   => $nsisab,
                'v_price'           => $vprice,
                'n_diskon1'         => $_1ndiskon,
                'n_diskon2'         => $_2ndiskon,
                'n_diskon3'         => $_3ndiskon,
                'v_diskon1'         => $_1vdiskon,
                'v_diskon2'         => $_2vdiskon,
                'v_diskon3'         => $_3vdiskon,
                'v_diskon_tambahan'  => $vdiskonadd,
                'v_diskon_total'  => $vtdiskon,
                'v_total'           => $vtotal,
                'e_remark'          => $edesc,
            );
            $this->db->insert('tm_spb_item', $data);
        } else if ($ijenis == '2') {
            $data = array(
                'id_company'        => $this->company,
                'id_document'       => $idbaru,
                'id_product'        => $iproduct,
                'n_quantity'        => $nsisab,
                'n_quantity_sisa'   => $nsisab,
                'v_price'           => $vprice,
                'n_diskon1'         => $_1ndiskon,
                'n_diskon2'         => $_2ndiskon,
                'n_diskon3'         => $_3ndiskon,
                'v_diskon1'         => $_1vdiskon,
                'v_diskon2'         => $_2vdiskon,
                'v_diskon3'         => $_3vdiskon,
                'v_diskontambahan'  => $vdiskonadd,
                'v_total_discount'  => $vtdiskon,
                'v_total'           => $vtotal,
                'e_remark'          => $edesc,
            );
            $this->db->insert('tm_spb_ds_item', $data);
        } else if ($ijenis == '3') {
            $data = array(
                'id_company'        => $this->company,
                'id_document'       => $idbaru,
                'id_product'        => $iproduct,
                'n_quantity'        => $nsisab,
                'n_quantity_sisa'   => $nsisab,
                'v_price'           => $vprice,
                'n_diskon1'         => $_1ndiskon,
                'n_diskon2'         => $_2ndiskon,
                'n_diskon3'         => $_3ndiskon,
                'v_diskon1'         => $_1vdiskon,
                'v_diskon2'         => $_2vdiskon,
                'v_diskon3'         => $_3vdiskon,
                'v_diskon_tambahan' => $vdiskonadd,
                'v_diskon_total'    => $vtdiskon,
                'v_total'           => $vtotal,
                'e_remark'          => $edesc,
            );
            $this->db->insert('tm_spb_distributor_item', $data);
        }
    }

    /*----------  UPDATE HEADER SPB  ----------*/

    public function updateheaderspbold($ireferensi, $dreferensi, $nkotorold, $nbersihold, $vdppold, $vppnold, $ijenis)
    {
        if ($ijenis == '1') {
            $data = array(
                'v_bruto'           => $nkotorold,
                'v_ppn'             => $vppnold,
                'v_netto'          => $nbersihold,
                'v_dpp'             => $vdppold,
            );
            $this->db->where('id', $ireferensi);
            $this->db->where('id_company', $this->company);
            $this->db->update('tm_spb', $data);
        } else if ($ijenis == '2') {
            $data = array(
                'v_kotor'           => $nkotorold,
                'v_ppn'             => $vppnold,
                'v_bersih'          => $nbersihold,
                'v_dpp'             => $vdppold,
            );
            $this->db->where('id', $ireferensi);
            $this->db->where('id_company', $this->company);
            $this->db->update('tm_spb_ds', $data);
        } else if ($ijenis == '3') {
            $data = array(
                'v_kotor'           => $nkotorold,
                'v_ppn'             => $vppnold,
                'v_bersih'          => $nbersihold,
                'v_dpp'             => $vdppold,
            );
            $this->db->where('id', $ireferensi);
            $this->db->where('id_company', $this->company);
            $this->db->update('tm_spb_distributor', $data);
        }
    }

    /*----------  UPDATE DETAIL SPB  ----------*/

    public function updatedetailspbold($ireferensi, $iproduct, $nquantity, $vtotalold, $vtotalbersihold, $ijenis)
    {
        if ($ijenis == '1') {
            $data = array(
                'n_quantity'        => $nquantity,
                'n_quantity_sisa'   => 0,
                'v_total'           => $vtotalold,
            );
            $this->db->where('id_document', $ireferensi);
            $this->db->where('id_product', $iproduct);
            $this->db->where('id_company', $this->company);
            $this->db->update('tm_spb_item', $data);
        } else if ($ijenis == '2') {
            $data = array(
                'n_quantity'        => $nquantity,
                'n_quantity_sisa'   => 0,
                'v_total'           => $vtotalold,
            );
            $this->db->where('id_document', $ireferensi);
            $this->db->where('id_product', $iproduct);
            $this->db->where('id_company', $this->company);
            $this->db->update('tm_spb_ds_item', $data);
        } else if ($ijenis == '3') {
            $data = array(
                'n_quantity'        => $nquantity,
                'n_quantity_sisa'   => 0,
                'v_total'           => $vtotalold,
            );
            $this->db->where('id_document', $ireferensi);
            $this->db->where('id_product', $iproduct);
            $this->db->where('id_company', $this->company);
            $this->db->update('tm_spb_distributor_item', $data);
        }
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function updatestatus($id)
    {
        $data = array(
            'i_status'  => '6',
            'e_approve' => $this->username,
            'd_approve' => date('Y-m-d'),
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $this->company);
        $this->db->update('tm_sj', $data);
    }

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_sj SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }

    public function cetak_ulang($id)
    {
        $sql = "UPDATE tm_sj SET f_printed = FALSE WHERE id=$id";
        $this->db->query($sql);
    }

    public function verifikasi_barcode($id, $id_reff = null)
    {
        $sql = "SELECT b.*, a.id_product_base, a.id_product_wip
                FROM tr_proses a
                INNER JOIN tr_proses_detail b ON b.id = a.id
                INNER JOIN (
                    SELECT a.id, b.id, b.id_barcodes, i_status
                    FROM tm_masuk_gudang_jadi_item b
                    INNER JOIN tm_masuk_gudang_jadi a ON a.id = b.id_document
                    WHERE
                        a.i_status = '6'
                        AND id_barcodes IS NOT NULL
                        AND '$id' = ANY(id_barcodes)
                ) g ON b.id = ANY(id_barcodes)
                WHERE b.id='$id'";

        return $this->db->query($sql);
    }

    public function get_status_document_reference($id_reff)
    {
        $sql = "SELECT a.id, a.i_document, a.i_status, array_to_json(b.id_barcodes) AS id_barcodes
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON b.id_document = a.id
                WHERE a.id_document_reff = '$id_reff'
                    AND i_status NOT IN ('5', '9')";

        return $this->db->query($sql);
    }

    public function receive_save($id, $d_receive)
    {
        $data = [
            'd_receive' => $d_receive,
            'd_update' => 'NOW()'
        ];

        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data);

        /** update jatuh tempo nota penjualan */
        $sql = <<<SQL
                WITH CTE AS (
                    SELECT DISTINCT a.id, a.i_document, a.d_jatuh_tempo, d.d_receive, a.d_document, e.n_customer_toplength,
                        f.q_receive, g.q_nota, q_jatuh_tempo
                    FROM tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON b.id_document = a.id
                    LEFT JOIN tm_sj_item c ON c.id = b.id_document_reff
                    LEFT JOIN tm_sj d ON d.id = c.id_document
                    INNER JOIN tr_customer e ON e.id = a.id_customer,
                    LATERAL (SELECT (d_receive::date + (e.n_customer_toplength::int))::date AS q_receive) f,
                    LATERAL (SELECT (a.d_document::date + (e.n_customer_toplength::int + e.n_customer_toleransi))::date AS q_nota) g,
                    LATERAL (
                        SELECT (
                            CASE
                                WHEN d_receive IS NULL THEN q_nota
                                    ELSE q_receive
                            END
                        ) AS q_jatuh_tempo
                    )h
                    WHERE d.id = $id
                )
                UPDATE tm_nota_penjualan a SET d_jatuh_tempo = CTE.d_jatuh_tempo
                FROM CTE
                WHERE a.id = CTE.id
        SQL;
        $this->db->query($sql);
    }

    public function get_company()
    {
        $sql = "SELECT * FROM public.company WHERE id = $this->id_company";
        return $this->db->query($sql);
    }

    public function get_customer($id)
    {
        $sql = "SELECT * FROM tr_customer WHERE id = $id";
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

    public function is_company_packing_list()
    {
        $sql = "SELECT f_packing_list FROM public.company WHERE id = $this->id_company";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if (@$query->row()->f_packing_list == 't') {
                return true;
            }
        }
        return false;
    }

    public function insert_packing_list($id_document, $e_deskripsi, $n_quantity, $e_satuan, $w_bruto = 0, $w_netto = 0, $id_product)
    {
        $data = [
            'id_document' => $id_document,
            'e_deskripsi' => $e_deskripsi,
            'n_quantity' => $n_quantity,
            'e_satuan' => $e_satuan,
            'w_bruto' => $w_bruto,
            'w_netto' => $w_netto,
            'id_product' => $id_product
        ];

        $this->db->insert('tm_sj_packing_list', $data);

        // update header
        $sql = <<<SQL
            UPDATE tm_sj SET f_packing_list = TRUE WHERE id = $id_document
        SQL;

        return $this->db->query($sql);
    }

    public function get_packing_list($id_document)
    {
        $sql = <<<SQL
            SELECT a.*, b.i_product_base, b.e_product_basename, c.e_color_name, d.e_size_name
            FROM tm_sj_packing_list a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
            LEFT JOIN tr_size d ON d.id = b.id_size
            WHERE a.id_document = $id_document ORDER BY 1 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function delete_packing_list($id_document)
    {
        $sql = <<<SQL
            SELECT setval('produksi.tm_sj_packing_list_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_sj_packing_list), 1), false);
            DELETE FROM tm_sj_packing_list WHERE id_document = $id_document;
            UPDATE tm_sj SET f_packing_list = FALSE WHERE id = $id_document;
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product_sj($id_referensi)
    {
        $sql = <<<SQL
            SELECT b.id, b.i_product_base, b.e_product_basename, c.e_color_name, COALESCE(d.e_size_name, '-') e_size_name
            FROM tm_spb_item a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
            LEFT JOIN tr_size d ON d.id = b.id_size
            WHERE a.id_document = $id_referensi;
        SQL;

        return $this->db->query($sql);
    }

    public function is_referensi_exists($id_spb)
    {
        $sql = "SELECT * FROM tm_sj WHERE id_document_reff = $id_spb AND i_status IN ('1', '2', '4', '6', '15', '16')";
        $query = $this->db->query($sql);
        return ($query->num_rows() > 0) ? TRUE : FALSE;
    }
}
/* End of file Mmaster.php */
