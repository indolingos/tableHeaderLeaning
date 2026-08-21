<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{
    /*----------  LIST DATA SJ  ----------*/

    public function data($i_menu, $folder, $dfrom, $dto, $i_supplier_group = '')
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        if ($i_supplier_group != '') {
            $and .= " AND b.i_supplier_group = '$i_supplier_group'";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                a.id AS NO,
                a.id,
                coalesce(a.i_document_new,a.i_document) as i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_customer,
                b.e_customer_name,
                a.id_document_reff,
                ba.i_document AS document_referensi,
                ba.i_referensi,
                bg.e_bagian_name,
                case when ba.f_spb_stockdaerah = true then 'Cabang' else 'Pusat' end as f_spb_stockdaerah,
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
                coalesce(b.f_include_print,'f') as f_include_print,
                coalesce(s.f_print_price,'f') as f_print_price,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_sj a
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            LEFT JOIN tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
            INNER JOIN tm_spb ba ON (a.id_document_reff = ba.id AND a.e_table_name = 'tm_spb')
            LEFT JOIN tr_customer b ON
                (b.id = a.id_customer AND
                b.id_company = a.id_company)
            LEFT JOIN public.tr_menu_approve e on
                (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on
                (e.i_level = l.i_level)
            LEFT JOIN tr_supplier_group s ON (s.i_supplier_group = b.i_supplier_group AND b.id_company = s.id_company)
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
                AND a.id_company = '$this->company' AND a.f_material_jual = 'f'
                AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')
                $and
                /* AND a.i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company') */
                ORDER BY case when a.i_status = '2' then 1 else 2 end, a.id asc",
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
            function ($data) use ($i_supplier_group) {
                $id            = trim($data['id']);
                $id_customer   = trim($data['id_customer']);
                $i_status      = trim($data['i_status']);
                $dfrom         = trim($data['dfrom']);
                $dto           = trim($data['dto']);
                $i_menu        = $data['i_menu'];
                $folder        = trim($data['folder']);
                $i_level       = $data['i_level'];
                $d_document    = $data['d_document'];
                $d_receive     = $data['d_receive'];
                $f_printed     = $data['f_printed'];
                $f_include_print = $data['f_include_print'];
                $f_print_price = $data['f_print_price'];
                $id_closing = $data['id_closing'];
                $data = '';
                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$d_document/$dfrom/$dto/$id_customer/$i_supplier_group\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-2'></i></a>";
                }
                if ($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$d_document/$dfrom/$dto/$id_customer/$i_supplier_group\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                        }
                    }
                    if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                        if ($i_level == $this->i_level || 1 == $this->i_level) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$d_document/$dfrom/$dto/$id_customer/$i_supplier_group\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-2'></i></a>";
                        }
                    }
                }
                if (check_role($i_menu, 5)) {
                    if ($i_status == '6' && $f_printed == 'f') {
                        if ($f_print_price == 't') {
                            $data .= "<a href=\"#\" title='Print Harga' onclick='cetak($id,\"y\"); return false;'><i class='ti-printer fa-lg mr-2 text-warning'></i></a>";
                            if ($f_include_print == 't' && $this->f_include_print == 't') {
                                $data .= "<a href=\"#\" title='Print Harga Include' class='text-danger' onclick='cetak_include($id,\"t\"); return false;'><i class='ti-printer fa-lg mr-2'></i></a>";
                            }
                        }
                        $data .= "<a href=\"#\" title='Print Non Harga' class='text-success' onclick='cetak($id,\"t\"); return false;'><i class='ti-printer fa-lg mr-2'></i></a>";
                    }
                }

                /** user power rollback 8 */
                if (check_role($i_menu, 8) && ($i_status == '6') && ($f_printed == 't')) {
                    $data .= "<a href=\"#\" title='Cetak Ulang' onclick='cetak_ulang(\"$id\"); return false;'><i class='ti-reload mr-3 text-danger fa-lg'></i></a>";
                }

                if ($id_closing == null) {
                    if (check_role($i_menu, 4) && ($i_status == '1')) {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-2'></i></a>";
                    }

                    // receive
                    // receive tidak pakai kondisi closing
                    // if ($i_status == '6' and $d_receive == null) {
                    //     $data .= "<a href=\"#\" title='Terima Barang' onclick='show(\"$folder/cform/receive/$id/$d_document/$dfrom/$dto/$id_customer/$i_supplier_group\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
                    // }
                }

                // receive
                if ($i_status == '6' and $d_receive == null) {
                    if (check_role($i_menu, 1)) {
                        $data .= "<a href=\"#\" title='Terima Barang' onclick='show(\"$folder/cform/receive/$id/$d_document/$dfrom/$dto/$id_customer/$i_supplier_group\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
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
        $datatables->hide('f_include_print');
        $datatables->hide('f_print_price');
        $datatables->hide('f_printed');
        $datatables->hide('id_closing');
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
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.i_type in ('04')
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NO DOKUMEN BERDASARKAN TANGGAL DAN BAGIAN PEMBUAT  ----------*/
    /** gabung semua bagian gudang, hapus kondisi where bagian */
    public function runningnumber($thbl, $tahun, $ibagian)
    {
        /* if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun);
        } */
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

        // generate nomor baru
        // $cek = $this->db->query(
        //     "SELECT
        //         substring(i_document, 1, 2) AS kode
        //     FROM tm_sj
        //     WHERE i_status <> '5'
        //         /* AND i_bagian = '$ibagian' */
        //         AND id_company = '$this->company'
        //     ORDER BY id DESC"
        // );
        // if ($cek->num_rows() > 0) {
        //     $kode = $cek->row()->kode;
        // } else {
        //     $kode = 'SJ';
        // }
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
            WHERE
                a.f_status = 't'
                AND a.id IN (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')
                AND (i_area LIKE '%$cari%'
                    OR e_area ILIKE '%$cari%')
            ORDER BY 2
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
                        trim(a.i_document ||' ~ '||a.i_referensi)||' ('||e_jenis_name||')' AS i_document,
                        a.id,
                        to_char(d_document, 'dd-mm-yyyy') as d_document
                    FROM tm_spb a
                    INNER JOIN tm_spb_item c ON a.id = c.id_document AND a.id_company = c.id_company
                    INNER JOIN tr_jenis_barang_keluar d ON (d.id = a.id_jenis_barang_keluar)
                    INNER JOIN tr_product_base e ON e.id = c.id_product
                    INNER JOIN tr_bagian f ON f.i_bagian = '$ibagian' AND f.id_company = e.id_company
                    INNER JOIN tr_type g ON g.i_type = f.i_type
                    /* INNER JOIN (
                        SELECT * FROM (
                            SELECT to_char(current_date,'yyyymm') AS i_periode
                            UNION ALL
                            SELECT a.i_periode
                            FROM tm_closing a
                            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                            WHERE a.id_company = $this->company and b.f_open_closing = 't' and b.id_closing_transaction = 4
                        ) a --ORDER BY 1 DESC LIMIT 1
                    ) x on (to_char(a.d_document, 'yyyymm') IN (x.i_periode)) */
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$this->i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and to_char(a.d_document, 'yyyymm') = k.i_periode)
                    WHERE
                        a.i_status = '6'
                        AND a.id_area = '$iarea'
                        AND a.id_company = '$this->company'
                        AND k.id_closing is null
                        /*AND (to_char(a.d_document, 'yyyymm') = coalesce(x.i_periode,'202501'))*/
                        /*AND (to_char(a.d_document, 'yyyymm')::int +1 >= to_char(current_date, 'yyyymm')::Int)*/
                        AND a.id_customer = '$icustomer'
                        AND COALESCE(c.n_quantity_sisa, 0) > 0
                        AND ((TRIM(a.i_document) ILIKE '%$cari%') OR (TRIM(a.i_referensi) ILIKE '%$cari%'))
                        AND a.id NOT IN (
                            SELECT id_document_reff
                            FROM tm_sj
                            WHERE i_status IN ('1', '2', '4', '6')
                            AND id_company = $this->company AND id_customer = $icustomer
                        )
                        AND e.i_kode_group_barang = g.i_kode_group_barang
        SQL;
        return $this->db->query($sql);
    }

    /*----------  GET DETAIL REFERENSI  ----------*/

    public function getdetailrefeks($id, $i_customer, $i_bagian, $d_document = null)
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
                COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) AS n_stock,
                COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir-COALESCE(h.n_quantity_sj,0) ELSE f.n_saldo_akhir_gradeb-COALESCE(h.n_quantity_sj,0) END, 0) AS n_stock_outstanding,
                CASE
                    WHEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) >= b.n_quantity_sisa THEN b.n_quantity_sisa
                    WHEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) < b.n_quantity_sisa
                    AND COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) > 0
                    THEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0)
                    ELSE 0
                END AS n_do,
                COALESCE(n_quantity_fc, 0) AS n_quantity_fc,
                s.e_remark AS e_size_remark, a.f_jasa
                /* COALESCE(n_saldo_akhir, 0) AS n_stock,
                CASE
                    WHEN COALESCE(f.n_saldo_akhir, 0) >= b.n_quantity_sisa THEN b.n_quantity_sisa
                    WHEN COALESCE(f.n_saldo_akhir, 0) < b.n_quantity_sisa AND COALESCE(f.n_saldo_akhir, 0) > 0 THEN COALESCE(f.n_saldo_akhir, 0)
                    ELSE 0
                END AS n_do */
            FROM
                tm_spb a
            INNER JOIN tm_spb_item b ON
                (a.id = b.id_document
                AND a.id_company = b.id_company)
            INNER JOIN tr_product_base c ON
                (b.id_product = c.id
                AND b.id_company = c.id_company)
            INNER JOIN tr_customer d
                ON (a.id_customer = d.id
                AND a.id_company = d.id_company)
            INNER JOIN tr_color e
                ON (e.i_color = c.i_color
                AND c.id_company = e.id_company)
            /*LEFT JOIN produksi.f_mutasi_gudang_jadi ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') f ON (f.id_product_base = c.id AND c.id_company = f.id_company)*/
            LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$i_bagian') f ON (f.id_product_base = c.id AND c.id_company = f.id_company)
            LEFT JOIN (SELECT id_product, sum(n_quantity_fc) AS n_quantity_fc FROM produksi.f_get_forecast_distributor('$this->id_company','$i_periode','$i_customer') GROUP BY 1) g ON (g.id_product = c.id)
            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' AND a.id_document_reff <> '$id' GROUP BY 1) h ON (h.id_product = c.id)
            LEFT JOIN tr_size s on s.id = c.id_size
            WHERE
                COALESCE (b.n_quantity_sisa, 0) > 0
                AND a.id = '$id'
            ORDER BY b.id ASC
        ", FALSE);
    }

    public function getdetailrefeks_scan($id, $i_customer, $i_bagian, $d_document = null)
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


        return $this->db->query("SELECT DISTINCT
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
                COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) AS n_stock,
                COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir-COALESCE(h.n_quantity_sj,0) ELSE f.n_saldo_akhir_gradeb-COALESCE(h.n_quantity_sj,0) END, 0) AS n_stock_outstanding,
                CASE
                    WHEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) >= b.n_quantity_sisa THEN b.n_quantity_sisa
                    WHEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) < b.n_quantity_sisa
                    AND COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) > 0
                    THEN COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0)
                    ELSE 0
                END AS n_do,
                COALESCE(n_quantity_fc, 0) AS n_quantity_fc,
                s.e_remark AS e_size_remark, a.f_jasa,
                CASE
                    WHEN x.id_product_base is not null then x.id_product_base
                    ELSE null
                END AS scan_barcode
                /* COALESCE(n_saldo_akhir, 0) AS n_stock,
                CASE
                    WHEN COALESCE(f.n_saldo_akhir, 0) >= b.n_quantity_sisa THEN b.n_quantity_sisa
                    WHEN COALESCE(f.n_saldo_akhir, 0) < b.n_quantity_sisa AND COALESCE(f.n_saldo_akhir, 0) > 0 THEN COALESCE(f.n_saldo_akhir, 0)
                    ELSE 0
                END AS n_do */
            FROM
                tm_spb a
            INNER JOIN tm_spb_item b ON
                (a.id = b.id_document
                AND a.id_company = b.id_company)
            INNER JOIN tr_product_base c ON
                (b.id_product = c.id
                AND b.id_company = c.id_company)
            INNER JOIN tr_customer d
                ON (a.id_customer = d.id
                AND a.id_company = d.id_company)
            INNER JOIN tr_color e
                ON (e.i_color = c.i_color
                AND c.id_company = e.id_company)
            /*LEFT JOIN produksi.f_mutasi_gudang_jadi ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') f ON (f.id_product_base = c.id AND c.id_company = f.id_company)*/
            LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$i_bagian') f ON (f.id_product_base = c.id AND c.id_company = f.id_company)
            LEFT JOIN (SELECT id_product, sum(n_quantity_fc) AS n_quantity_fc FROM produksi.f_get_forecast_distributor('$this->id_company','$i_periode','$i_customer') GROUP BY 1) g ON (g.id_product = c.id)
            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' AND a.id_document_reff <> '$id' GROUP BY 1) h ON (h.id_product = c.id)
            LEFT JOIN tr_size s on s.id = c.id_size
            LEFT JOIN tm_konv_barcode_material_item x ON b.id_product = x.id_product_base
            WHERE
                COALESCE (b.n_quantity_sisa, 0) > 0
                AND a.id = '$id'
        ", FALSE);
    }

    /*----------  RUNNING ID SJ  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_sj');
        return $this->db->get()->row()->id + 1;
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

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $isj, $datedocument, $ibagian, $ireferensi, $icustomer, $ecustomername, $ncustop, $idarea, $idharga, $eremark, $fjasa)
    {
        // $runnimg_number_new = (get_flag_number() == 't') ? $this->running_number_new($datedocument, $ibagian, $idarea) : null;
        $runnimg_number_new = $this->running_number_new($datedocument, $ibagian, $idarea);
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
            'f_jasa'                => $fjasa,
        );
        $this->db->insert('tm_sj', $data);
        return $runnimg_number_new;
    }

    /*----------  SIMPAN DARA ITEM  ----------*/

    public function insertdetail($id, $ireferensi, $iproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vdiskontotal, $vtotal, $edesc, $id_barcodes = [])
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
        return $this->db->insert_id();
    }

    public function insertbarcode($id_sj_item, $i_barcode)
    {
        $data = [
            'id_sj_item' => $id_sj_item,
            'i_barcode'  => $i_barcode
        ];
        $this->db->insert('tm_sj_barcode', $data);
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
                coalesce(a.i_document_new,a.i_document) AS i_document,
                coalesce(a.i_document_new,a.i_document) as i_document_cetak,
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
                COALESCE(a.v_dpp_new, a.v_dpp) v_dpp_new,
                a.v_dpp,
                '' as e_jenis_spb,
                a.n_ppn,
                c.i_referensi AS i_referensi_spb,
                c.id_spb_turunan,
                b.f_include_print,
                a.e_remark_scan,
                COALESCE(x.jumlah_rfid, 0) jumlah_rfid,
                c.f_jasa,
                c.e_remark as e_note_spb,
                cp.f_plus_ppn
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
            LEFT JOIN tr_city h ON
                (h.id = b.id_city)
            LEFT JOIN (
                SELECT id_document, count(i_rfid) AS jumlah_rfid
                FROM tm_document_rfid
                WHERE id_document = $id AND e_table = 'tm_sj'
                GROUP BY 1
            ) x ON x.id_document = a.id
            LEFT JOIN public.company cp ON (cp.id = a.id_company)
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    /*----------  BACA EDIT DETAIL  ----------*/

    public function baca_detail($id, $d_document = null)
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

        return $this->db->query(
            "SELECT * FROM (SELECT
                DISTINCT ON
                (a.id_product) b.id,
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
                COALESCE(CASE WHEN e.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) saldo_akhir,
                cc.e_color_name,
                array_to_json(a.id_barcodes) AS id_barcodes,
                ss.e_remark AS e_size_remark,
                d.id AS id_spb_item,
                c.f_jasa
            FROM
                tm_sj_item a
            JOIN tm_sj b ON
                b.id = a.id_document
            JOIN tr_product_base c ON
                a.id_product = c.id
            JOIN tr_satuan s ON
                s.i_satuan_code = c.i_satuan_code
                AND c.id_company = s.id_company
            JOIN tm_spb_item d ON
                (b.id_document_reff = d.id_document)
                AND (d.id_product = a.id_product)
            JOIN tm_spb e ON (e.id = d.id_document)
            LEFT JOIN f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') f ON
                (f.id_product_base = c.id AND c.id_company = f.id_company AND b.i_bagian = f.i_bagian)
            LEFT JOIN tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
            LEFT JOIN tr_size ss ON ss.id = c.id_size
            WHERE
                b.id = '$id') a
            ORDER BY id_spb_item
        ",
            FALSE
        );
    }

    public function baca_detail_grouped($id, $jenisspb, $d_document = null)
    {
        /* if ($d_document!=null || $d_document!='') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)).'-01';
            $dto = date('Y-m-t', strtotime($d_document));
        }else{
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        } */

        if ($d_document < periode_perubahan_hitungan() && $id <> '10149') {
            $sql = <<<SQL
                SELECT
                    b.id_company,
                    b.i_document,
                    b.id_document_reff,
                    c.i_product_base,
                    c.e_product_basename,
                    s.i_satuan_code as e_satuan_name,
                    a.v_price,
                    SUM(a.n_quantity) AS n_quantity,
                    SUM(a.v_total) AS v_total,
                    STRING_AGG(CASE WHEN a.e_remark <> '' THEN a.e_remark END, ', ') AS e_remark,
                    STRING_AGG(a.n_quantity||' '||initcap(trim(g.e_color_name)), ', ') e_color_name,
                    STRING_AGG(CASE WHEN a.e_remark <> '' THEN a.e_remark END, ', ') AS e_note
                FROM tm_sj_item a
                JOIN tm_sj b ON b.id = a.id_document
                JOIN tr_product_base c ON a.id_product = c.id
                JOIN tr_satuan s ON s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
                LEFT JOIN tr_color g ON g.i_color = c.i_color AND g.id_company = c.id_company
                WHERE b.id = '$id' AND a.n_quantity > 0
                GROUP BY 1,2,3,4,5,6,7
            SQL;
        } else {
            $sql = <<<SQL
                /* SELECT *, i_satuan_code AS e_satuan_name, v_discount_total AS v_diskon_total, v_gross AS v_total FROM f_perhitungan_sj_item (0, '$id') WHERE n_quantity > 0 ORDER BY 1 */
                SELECT a.*, i_satuan_code AS e_satuan_name, a.v_discount_total AS v_diskon_total, v_gross AS v_total,
                v_price_inc, v_gross_inc AS v_total_inc, v_discount_total_inc, v_netto_inc
                FROM f_perhitungan_sj_item (0, '$id') a,
                LATERAL (SELECT v_price * ((100+n_ppn)/100) AS v_price_inc) ab,
                LATERAL ( SELECT round(ab.v_price_inc * a.n_quantity, 0) AS v_gross_inc) b,
                LATERAL ( SELECT round(b.v_gross_inc * (a.n_diskon1 / 100::numeric), 0) AS v_discount_inc1) c,
                LATERAL ( SELECT round((b.v_gross_inc - c.v_discount_inc1) * (a.n_diskon2 / 100::numeric), 0) AS v_discount_inc2) d,
                LATERAL ( SELECT round((b.v_gross_inc - c.v_discount_inc1 - d.v_discount_inc2) * (a.n_diskon3 / 100::numeric), 0) AS v_discount_inc3) e,
                LATERAL ( SELECT round((b.v_gross_inc - c.v_discount_inc1 - d.v_discount_inc2 - e.v_discount_inc3) * (a.n_diskon4 / 100::numeric), 0) AS v_discount_inc4) ee,
                LATERAL ( SELECT c.v_discount_inc1 + d.v_discount_inc2 + e.v_discount_inc3 + ee.v_discount_inc4 AS v_discount_total_inc) f,
                LATERAL ( SELECT b.v_gross_inc - f.v_discount_total_inc AS v_netto_inc) g
                WHERE n_quantity > 0 ORDER BY 1
            SQL;
        }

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

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function cekStokProductMaterial($id)
    {
        $getData = $this->db->query("SELECT i_bagian, id_jenis_barang_keluar, d_document FROM tm_sj WHERE id = $id")->row();
        $ibagian = $getData->i_bagian;
        $jenis_barang = $getData->id_jenis_barang_keluar;
        $d_document = $getData->d_document;

        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        /** default */
        $dfrom = $today;
        $dto = $today;

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        }

        /** override periode cek saldo sesuai tanggal dokumen dibuat */
        $sql = "SELECT * FROM tm_sj WHERE id = $id";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $d_document = $query->row()->d_document;
            $periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        }
        /** */

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            SELECT a.id_product as id_product_base, a.n_quantity, b.i_product_base
            FROM tm_sj_item a
            INNER JOIN tr_product_base b ON a.id_product =  b.id
            WHERE a.id_document = $id")->result();

        foreach ($list_product as $product) {

            /** AMBIL SALDO AKHIR PRODUCT */
            $sql = <<<SQL
                SELECT
                    COALESCE (
                    (SELECT
                        CASE
                            WHEN 1 = 1 THEN n_saldo_akhir
                            ELSE n_saldo_akhir_gradeb
                        END
                        FROM produksi.f_mutasi_stock_gudang_jadi_git($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$dto', '$ibagian')
                    WHERE id_product_base = '$product->id_product_base'
                    )
                    , 0) AS n_saldo_akhir
            SQL;

            $cek_saldo_product = $this->db->query($sql)->row();

            /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($product->n_quantity > $cek_saldo_product->n_saldo_akhir) {
                return $product->i_product_base;
            }
        }

        return true;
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

                    /** jika terdatapa item jasa maka tidak cek saldo */
                    // $is_item_jasa = $this->is_document_has_item_jasa($id);

                    // /** validasi ulang quantity saldo akhir */
                    // if ($is_item_jasa == false && !$this->validasi_saldo($id)) {
                    //     die('Saldo invalid');
                    // }

                    /** testing RFID, update sisa di nonaktifkan */
                    if (!$this->M_custom->is_rfid()) {
                        $this->updatesisa($id);
                    }

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => $now,
                    );

                    $getRfid = $this->db->query("SELECT * FROM tm_document_rfid WHERE id_document = $id AND e_table = 'tm_sj'")->result();
                    $tujuan = $this->db->query("SELECT b.id_company_distributor FROM tm_sj a
                                                INNER JOIN tr_customer b ON a.id_customer = b.id
                                                WHERE a.id = $id")->row();

                    if ($getRfid && $tujuan) {
                        foreach ($getRfid as $rfid) {
                            $this->db->query("UPDATE tr_rfid_mapping_item SET id_company_distributor = ? WHERE i_rfid = ?", [$tujuan->id_company_distributor, $rfid->i_rfid]);
                        }
                    }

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
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sj');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }

        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data);
    }




    public function changestatus_new($id, $istatus)
    {
        $now = date('Y-m-d');
        $awal = $this->db->query("
            SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_sj a
            inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
            where a.id = '$id'
            group by 1,2", FALSE)->row();
        $this->db->query("
                INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sj');", FALSE);

        $data = [
            'i_status'  => $istatus,
            'i_approve_urutan'  => $awal->i_approve_urutan + 1,
            'e_approve' => $this->username,
            'd_approve' => $now,
        ];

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

    public function runningidspb($ijenis = '1')
    {
        /* if ($ijenis == '1') {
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
        } */
        $this->db->select('max(id) AS id');
        $this->db->from('tm_spb');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  RUNNING NOMOR DOKUMEN SPB TURUNAN  ----------*/

    public function runningnumberspb($thbl, $tahun, $id_area)
    {
        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number('20718', $thbl, $tahun, null, $id_area);
        }
        $kode = 'SPB';
        $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_spb
                WHERE to_char (d_document, 'yyyy') = '$tahun' AND d_document >= '2025-08-01'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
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
    }

    public function cek_turunan($id_spb)
    {
        return $this->db->query("SELECT id FROM tm_spb WHERE id_base_spb_turunan = '$id_spb' AND i_status NOT IN ('5','9') ");
    }

    public function cek_turunan_new($id_sj)
    {
        return $this->db->query("SELECT id FROM tm_spb WHERE id_base_spb_turunan IN (SELECT id_document_reff FROM tm_sj WHERE id = $id_sj) AND i_status NOT IN ('5','9') ");
    }

    public function get_spb_old($id_sj)
    {
        return $this->db->query("SELECT * FROM tm_spb WHERE id IN (SELECT id_document_reff FROM tm_sj WHERE id = $id_sj)");
    }

    public function create_spb_turunan($id, $id_spb, $id_spb_new, $idocument)
    {
        $f_auto_approve = $this->db->query("SELECT f_auto_approve FROM public.company WHERE id = '$this->company' ")->row()->f_auto_approve;
        $i_status = ($f_auto_approve == 't') ? '6' : '1';
        $i_approve_urutan = ($f_auto_approve == 't') ? '3' : '1';
        $this->db->query(
            "WITH create_header AS (
                INSERT INTO produksi.tm_spb
                (id, id_company, i_document, d_document, i_bagian, id_customer, id_harga_kode, id_area, id_salesman, i_referensi,
                i_status, e_approve, d_approve, e_remark, d_entry, i_approve_urutan, i_promo, e_jenis_spb, i_approve_keuangan,
                d_approve_keuangan, e_approve_keuangan, i_not_approve_keuangan, d_not_approve_keuangan, e_not_approve_keuangan,
                id_jenis_barang_keluar, n_ppn, i_reff_salesforce, f_spb_stockdaerah, i_area_distributor, f_customer_new,
                id_base_spb_turunan, i_document_new, f_jasa, d_approve_as, e_approve_as, id_referensi_makloon, tabel_reff_makloon,
                e_approve_other, d_approve_other, i_approve_departement_other)
                SELECT
                '$id_spb_new', id_company, '$idocument', d_document, i_bagian, id_customer, id_harga_kode, id_area, id_salesman, i_referensi,
                '$i_status', e_approve, d_approve, e_remark, now(), '$i_approve_urutan', i_promo, e_jenis_spb, i_approve_keuangan,
                d_approve_keuangan, e_approve_keuangan, i_not_approve_keuangan, d_not_approve_keuangan, e_not_approve_keuangan,
                id_jenis_barang_keluar, n_ppn, i_reff_salesforce, f_spb_stockdaerah, i_area_distributor, f_customer_new,
                id, i_document_new, f_jasa, d_approve_as, e_approve_as, id_referensi_makloon, tabel_reff_makloon,
                e_approve_other, d_approve_other, i_approve_departement_other
                FROM tm_spb WHERE id = '$id_spb'
            ), create_item AS (
                INSERT INTO produksi.tm_spb_item
                (id_company, id_document, id_product, n_quantity, n_quantity_sisa, v_price, n_diskon1, n_diskon2, n_diskon3, n_diskon4,
                e_remark, n_quantity_default)
                SELECT b.id_company, '$id_spb_new', b.id_product, c.n_quantity_turunan AS n_quantity,
                c.n_quantity_turunan AS n_quantity_sisa, b.v_price, b.n_diskon1, b.n_diskon2, b.n_diskon3, b.n_diskon4,
                b.e_remark, c.n_quantity_turunan
                FROM tm_sj_item a
                INNER JOIN tm_spb_item b ON (b.id_document = a.id_document_reff AND a.id_product = b.id_product),
                LATERAL (SELECT b.n_quantity - a.n_quantity AS n_quantity_turunan ) c
                WHERE c.n_quantity_turunan > 0 AND a.id_document = '$id'
            ), update_item AS (
                UPDATE tm_spb_item a SET n_quantity = b.n_quantity_sj, n_quantity_sisa = 0, n_deliver = b.n_quantity_sj FROM (
                SELECT b.id, a.n_quantity AS n_quantity_sj
                FROM tm_sj_item a
                INNER JOIN tm_spb_item b ON (b.id_document = a.id_document_reff AND a.id_product = b.id_product)
                WHERE a.id_document = '$id'
                ) b WHERE b.id = a.id
            ), update_sj AS (
                UPDATE tm_sj SET f_sj_turunan = TRUE WHERE id = '$id'
            )
            UPDATE tm_spb SET id_spb_turunan = $id_spb_new WHERE id = '$id_spb'"
        );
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

            $f_auto_approve = $this->db->query("SELECT f_auto_approve FROM public.company WHERE id = '$this->company' ")->row()->f_auto_approve;
            if ($f_auto_approve == 'f') {
                $sql = <<<SQL
                        INSERT INTO produksi.tm_spb (
                            id, id_company, i_document, d_document, i_bagian, id_customer, id_area, id_salesman, i_referensi,
                            v_bruto, v_discount, v_dpp, v_ppn, v_netto, id_harga_kode, e_remark, e_jenis_spb, d_entry,
                            id_jenis_barang_keluar, n_ppn, f_spb_stockdaerah, id_base_spb_turunan, i_promo, f_jasa,
                            id_referensi_makloon, tabel_reff_makloon
                        )
                        SELECT $idbaru, $this->company, '$idocument', d_document, i_bagian, id_customer, id_area, id_salesman, i_referensi,
                            v_bruto, v_discount, v_dpp, v_ppn, v_netto, id_harga_kode, e_remark, e_jenis_spb, NOW(),
                            id_jenis_barang_keluar, n_ppn, f_spb_stockdaerah, id, i_promo, f_jasa,
                            id_referensi_makloon, tabel_reff_makloon
                        FROM tm_spb
                        WHERE id = '$ireferensi'
                SQL;
            } else {
                $sql = <<<SQL
                        INSERT INTO produksi.tm_spb (
                            id, id_company, i_document, d_document, i_bagian, id_customer, id_area, id_salesman, i_referensi,
                            v_bruto, v_discount, v_dpp, v_ppn, v_netto, id_harga_kode, e_remark, e_jenis_spb, d_entry,
                            id_jenis_barang_keluar, n_ppn, f_spb_stockdaerah, id_base_spb_turunan, i_status, e_approve, d_approve, i_approve_urutan, i_promo, f_jasa,
                            id_referensi_makloon, tabel_reff_makloon
                        )
                        SELECT $idbaru, $this->company, '$idocument', d_document, i_bagian, id_customer, id_area, id_salesman, i_referensi,
                            v_bruto, v_discount, v_dpp, v_ppn, v_netto, id_harga_kode, e_remark, e_jenis_spb, NOW(),
                            id_jenis_barang_keluar, n_ppn, f_spb_stockdaerah, id, i_status, e_approve, d_approve, i_approve_urutan, i_promo, f_jasa,
                            id_referensi_makloon, tabel_reff_makloon
                        FROM tm_spb
                        WHERE id = '$ireferensi'
                SQL;
            }

            // var_dump($sql); die();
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
                'n_quantity_default' => $nsisab,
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
                    SELECT DISTINCT a.id, a.i_document, a.d_jatuh_tempo, d.d_receive, a.d_document, a.n_customer_toplength,
                        f.q_receive, g.q_nota, q_jatuh_tempo
                    FROM tm_nota_penjualan a
                    INNER JOIN tm_nota_penjualan_item b ON b.id_document = a.id
                    LEFT JOIN tm_sj_item c ON c.id = b.id_document_reff
                    LEFT JOIN tm_sj d ON d.id = c.id_document
                    INNER JOIN tr_customer e ON e.id = a.id_customer,
                    LATERAL (SELECT (d_receive::date + (a.n_customer_toplength::int))::date AS q_receive) f,
                    LATERAL (SELECT (a.d_document::date + (a.n_customer_toplength::int))::date AS q_nota) g,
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
                UPDATE tm_nota_penjualan a SET d_jatuh_tempo = CTE.q_jatuh_tempo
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

    public function get_list_supplier_group($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_supplier_group, e_supplier_group_name FROM tr_supplier_group WHERE f_status_cari = 't' AND id_company = $id_company";
        return $this->db->query($sql);
    }

    public function cetak_ulang($id)
    {
        $sql = "UPDATE tm_sj SET f_printed = FALSE WHERE id=$id";
        $this->db->query($sql);
    }

    public function is_referensi_exists($id_spb)
    {
        $sql = "SELECT * FROM tm_sj WHERE id_document_reff = $id_spb AND i_status IN ('1', '2', '4', '6', '15', '16')";
        $query = $this->db->query($sql);
        return ($query->num_rows() > 0) ? TRUE : FALSE;
    }

    public function validasi_saldo($id)
    {
        /** default parameter */
        $id_company = $this->session->userdata('id_company');
        $d_jangka_awal = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $d_awal = date('Y-m-01');
        $d_akhir = date('Y-m-d');
        $periode = date('Ym', strtotime($d_awal));
        $i_status = '6';

        $sql = <<<SQL
            SELECT b.id, c.id AS id_product_base, c.i_product_base, b.n_quantity, x.n_saldo_akhir
            FROM tm_sj a
            INNER JOIN tm_sj_item b ON b.id_document = a.id
            LEFT JOIN f_mutasi_stock_gudang_jadi(
                $id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_awal', '$d_akhir', '', '$i_status'
            ) x ON x.id_company = a.id_company AND x.i_bagian = a.i_bagian AND x.id_product_base = b.id_product
            LEFT JOIN tr_product_base c ON c.id = b.id_product
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                // jika terdapat satu saja quantity yg melebihi saldo akhir, maka dokumen tidak valid.
                if ((float) $row->n_quantity > (float) $row->n_saldo_akhir) {
                    var_dump($row);
                    return false;
                }
            }

            return true;
        }

        return false;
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

    public function is_document_has_item_jasa($id)
    {
        $sql = <<<SQL
            SELECT b.f_jasa
            FROM tm_sj a
            INNER JOIN tm_spb b ON b.id = a.id_document_reff
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0 && @$query->row()->f_jasa == 't') {
            return true;
        }

        return false;
    }

    public function cekStokProduct($id, $check_order = false)
    {
        $row = $this->db->query("SELECT d_document, i_bagian, id_jenis_barang_keluar FROM tm_sj WHERE id = '$id'")->row();
        $d_document = $row->d_document;
        $i_bagian = $row->i_bagian;
        $id_jenis_barang_keluar = $row->id_jenis_barang_keluar;
        /** build param */
        $periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));
        $date_2 = date('Y-m-d');

        if ($check_order == false) {
            /** CEK STOK */
            $list_product = $this->db->query(
                "WITH cek_saldo as (
                    SELECT b.i_product_base, sum(n_quantity) AS n_quantity, sum(greatest(coalesce(s.n_saldo_akhir,0),0)) AS n_quantity_stok
                    FROM tm_sj_item a
                    INNER JOIN tr_product_base b ON a.id_product =  b.id
                    LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$date_1', '$date_2', '$i_bagian') c ON (c.id_product_base = b.id),
                    LATERAL (
                        SELECT CASE WHEN '$id_jenis_barang_keluar' = 1 THEN n_saldo_akhir
                            ELSE n_saldo_akhir_gradeb
                        END AS n_saldo_akhir
                    ) s
                    WHERE a.id_document = $id
                    GROUP BY 1
                )
                SELECT string_agg(i_product_base, ', ') as i_product
                FROM cek_saldo
                where n_quantity > n_quantity_stok"
            );
        } else {
            /** CEK ORDER */
            $list_product = $this->db->query(
                "WITH cek_saldo as (
                    SELECT c.i_product_base, sum(a.n_quantity) AS n_quantity, sum(b.n_quantity) AS n_quantity_order
                    FROM tm_sj_item a
                    INNER JOIN tm_spb_item b ON (b.id_document = a.id_document_reff AND a.id_product = b.id_product)
                    INNER JOIN tr_product_base c ON (c.id = a.id_product)
                    WHERE a.id_document = '$id'
                    GROUP BY 1
                )
                SELECT string_agg(i_product_base, ', ') as i_product
                FROM cek_saldo
                where n_quantity > n_quantity_order"
            );
        }
        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product != null) {
            return $list_product->row()->i_product;
        }
        return true;
    }

    public function cekTurunan($id)
    {
        /** CEK PEMENUHAN */
        $list_product = $this->db->query(
            "WITH cek_saldo as (
                SELECT c.i_product_base, sum(a.n_quantity) AS n_quantity, sum(b.n_quantity) AS n_quantity_order
                FROM tm_sj_item a
                INNER JOIN tm_spb_item b ON (b.id_document = a.id_document_reff AND a.id_product = b.id_product)
                INNER JOIN tr_product_base c ON (c.id = a.id_product)
                WHERE a.id_document = '$id'
                GROUP BY 1
            )
            SELECT string_agg(i_product_base, ', ') as i_product
            FROM cek_saldo
            where n_quantity < n_quantity_order"
        );
        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product != null) {
            return $list_product->row()->i_product;
        }
        return true;
    }
}
/* End of file Mmaster.php */
