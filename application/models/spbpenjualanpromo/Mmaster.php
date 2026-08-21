<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto, $i_supplier_group = '')
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        if ($i_supplier_group != '' && $i_supplier_group != 'undefined') {
            $and .= " AND i_supplier_group = '$i_supplier_group'";
        }
        // $cek = $this->db->query("SELECT
        //         i_bagian
        //     FROM
        //         tm_spb
        //     WHERE
        //         i_status <> '5'
        //         AND id_company = $this->company
        //         AND i_bagian IN (
        //             SELECT
        //                 i_bagian
        //             FROM
        //                 tr_departement_cover
        //             WHERE
        //                 i_departement = '$this->departement'
        //                 AND username = '$this->username'
        //                 AND id_company = $this->company)
        //     ", FALSE);
        // if ($this->departement=='1') {
        //     $bagian = "";
        // }else{
        //     if ($cek->num_rows()>0) {
        //         $i_bagian = $cek->row()->i_bagian;
        //         $bagian = "AND a.i_bagian = '$i_bagian' ";
        //     }else{
        //         $bagian = "AND a.i_bagian IN (SELECT
        //                 i_bagian
        //             FROM
        //                 tr_departement_cover
        //             WHERE
        //                 i_departement = '$this->departement'
        //                 AND username = '$this->username'
        //                 AND id_company = $this->company) ";
        //     }
        // }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                a.id AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_customer,
                b.e_customer_name,
                e_area,
                e_sales,
                a.i_referensi,
                spb.i_document AS i_spb_asal,
                case when a.f_spb_stockdaerah = true then 'Cabang' else 'Pusat' end as f_spb_stockdaerah,
                a.v_netto,
                o.e_harga,
                a.e_remark,
                j.i_document AS i_sj,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                a.i_status,
                a.n_print,
                a.e_jenis_spb,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_spb a
            INNER JOIN tr_customer b ON
                (a.id_customer = b.id)
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            INNER JOIN tr_salesman ss ON (ss.id = a.id_salesman)
            INNER JOIN tr_area aa ON (aa.id = a.id_area)
            LEFT JOIN tm_spb spb ON (spb.id = a.id_base_spb_turunan)
            LEFT JOIN public.tr_menu_approve e on
                (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on
                (e.i_level = l.i_level)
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
            LEFT JOIN (
                SELECT DISTINCT b.id_document_reff, coalesce(a.i_document_new,a.i_document) AS i_document
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON b.id_document = a.id
                WHERE a.id_company = $this->id_company AND a.i_status IN ('1','2','3','6')
            ) j ON j.id_document_reff = a.id
            LEFT JOIN tr_harga_kode o ON o.id = a.id_harga_kode
            WHERE
                a.i_status <> '5'
                AND a.id_company = $this->company
                AND a.i_promo NOTNULL
                $and
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
                AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')
            ORDER BY
                a.id ASC
        ");

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_netto', function ($data) {
            return "Rp. " . number_format($data['v_netto']);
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

        $datatables->add('action', function ($data) use ($i_supplier_group) {
            $id         = trim($data['id']);
            $idcustomer = trim($data['id_customer']);
            $ddocument  = $data['d_document'];
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $i_status   = $data['i_status'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $jenis      = $data['e_jenis_spb'];
            $i_level    = $data['i_level'];
            $id_closing    = $data['id_closing'];
            $i_departement = $data['i_departement'];
            $i_sj = $data['i_sj'];
            $data       = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$jenis/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-eye text-success mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$jenis/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->level && $i_departement == $this->departement) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$jenis/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3'></i></a>";
                    }
                }


                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3'></i></a>";
                }

                if (check_role($i_menu, 8)  && ($i_status == '6') && $i_sj == '') {
                    $data .= "<a href=\"#\" title='Reset Status' onclick='refresh_ulang(\"".encrypt_url($id)."\"); return false;'><i class='ti-reload mr-3 text-info fa-lg'></i></a>";
                }
            }
            if (check_role($i_menu, 5)) {
                /* if ($i_status == '6') { */
                if ($i_status != '5' && $i_status != '1' && $i_status != '9' && $i_status != '3') {
                    $data .= "<a href=\"#\" title='Print SPB' onclick='cetak(\"$id\",\"$ddocument\",\"$idcustomer\",\"$jenis\"); return false;'><i class='ti-printer text-warning mr-3'></i></a>";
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
        $datatables->hide('e_jenis_spb');
        $datatables->hide('id_closing');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        return $datatables->generate();
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */

        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
				LEFT JOIN tr_type c on (a.i_type = c.i_type)
				LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.i_type in ('25','24','21')
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian, $iarea)
    {
        if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, null, $iarea);
        }
        $cek = $this->db->query("SELECT
                substring(i_document, 1, 3) AS kode
            FROM tm_spb
            WHERE
                i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SPB';
        }
        $query  = $this->db->query("SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_spb
            WHERE
                i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND id_company = $this->company
                AND substring(i_document, 1, 3) = '$kode'
                /* AND substring(i_document, 5, 2) = substring('$thbl',1,2) */
                AND to_char (d_document, 'yyyy') = '$tahun'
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

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_spb');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /** Get Promo */
    public function get_promo($cari, $tanggal)
    {
        $tanggal = date('Y-m-d', strtotime($tanggal));
        return $this->db->query("SELECT
                DISTINCT
                id_promo,
                i_promo_code,
                e_promo_name
            FROM
                tm_promo
            WHERE
                (e_promo_name ILIKE '%$cari%'
                OR i_promo_code ILIKE '%$cari%')
                AND id_company = '$this->company'
                AND f_status = 'f'
                AND (d_promo_start <= '$tanggal'
                AND d_promo_finish >= '$tanggal')
            ORDER BY 3 ASC
        ", FALSE);
    }

    /** Get Detail Promo */
    public function get_promo_detail($ipromo)
    {
        return $this->db->query(
            "SELECT a.*, b.f_plus_discount
            FROM
                tm_promo a, tr_promo_type b
            WHERE
                a.id_promo_type = b.id_promo_type
                AND a.id_promo = '$ipromo'
        ",
            FALSE
        );
    }

    /** Get Detail Promo */
    public function get_promo_detail_product($i_promo)
    {
        return $this->db->query(
            "SELECT a.id_product AS id, i_product_base, e_product_basename, e_color_name, a.v_unit_price
            FROM tm_promo_item a
            INNER JOIN tr_product_base ab ON (ab.id = a.id_product)
            INNER JOIN tr_color c on c.i_color = ab.i_color and c.id_company = ab.id_company
            WHERE ab.id_company = '$this->company' AND ab.f_status = TRUE AND a.id_promo = '$i_promo'
            ORDER BY i_product_base ASC"
        );
    }

    /** Get Customer */
    public function get_customer($cari, $i_area, $i_promo, $f_all_customer)
    {
        if ($f_all_customer == 't') {
            return $this->db->query("SELECT
                    id, i_customer , e_customer_name
                FROM
                    tr_customer
                WHERE
                    (e_customer_name ILIKE '%$cari%' OR i_customer ILIKE '%$cari%')
                    AND id_company = '$this->company'
                    AND f_status = 'true'
                    AND id_area = '$i_area'
                ORDER BY 3 ASC
            ", FALSE);
        } else {
            return $this->db->query("SELECT
                    id, i_customer , e_customer_name
                FROM
                    tr_customer
                WHERE
                    (e_customer_name ILIKE '%$cari%' OR i_customer ILIKE '%$cari%')
                    AND id_company = '$this->company'
                    AND f_status = 'true'
                    AND id_area = '$i_area'
                    AND id IN (SELECT id_customer FROM tm_promo_customer WHERE id_promo = '$i_promo')
                ORDER BY 3 ASC
            ", FALSE);
        }
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function customer($cari, $iarea)
    {
        return $this->db->query("
            SELECT
                a.id,
                i_customer,
                e_customer_name
            FROM
                tr_customer a
            INNER JOIN tr_type_industry b ON
                (b.i_type_industry = a.i_type_industry
                AND a.id_company = b.id_company)
            /* INNER JOIN tr_type_spb c ON
                (c.id_type_industry = b.id) */
            WHERE
                a.id_company = $this->company
                AND (i_customer ILIKE '%$cari%'
                OR e_customer_name ILIKE '%$cari%')
                AND a.f_status = 't'
                AND a.id_area = '$iarea'
                /* AND c.i_type = '3' */
            ORDER BY
                e_customer_name
            ", FALSE);
    }

    /*----------  GET DISKON SESUAI PELANGGAN  ----------*/

    public function getdetailcustomer($idcustomer)
    {
        return $this->db->query("
            SELECT
                v_customer_discount,
                v_customer_discount2,
                v_customer_discount3,
                id_harga_kode,
                i_harga||' - '||e_harga AS e_harga_kode,
                e_customer_name
            FROM
                tr_customer a
            INNER JOIN tr_harga_kode b ON
                (b.id = a.id_harga_kode)
            WHERE
                a.id = $idcustomer
            ", FALSE);
    }

    /** Get Detail Customer */
    public function get_customer_detail($icustomer, $ipromo)
    {
        // return $this->db->query("SELECT
        //         id_harga_kode,
        //         v_customer_discount AS n_customer_discount1,
        //         v_customer_discount2 AS n_customer_discount2,
        //         v_customer_discount3 AS n_customer_discount3,
        //         i_harga||' - '||e_harga AS e_harga_kode,
        //         e_customer_name
        //     FROM
        //         tr_customer a
        //     INNER JOIN tr_harga_kode b ON
        //         (b.id = a.id_harga_kode)
        //     WHERE
        //         a.id = '$icustomer'
        // ", FALSE);

        return $this->db->query(
            "SELECT coalesce(b.id_harga, a.id_harga_kode) as id_harga_kode,
                /* v_customer_discount AS n_customer_discount1,
                v_customer_discount2 AS n_customer_discount2,
                v_customer_discount3 AS n_customer_discount3, */
                c.i_harga||' - '||c.e_harga AS e_harga_kode,
                a.e_customer_name,
                case
                    when d.i_type_code = '01' then b.n_promo_discount1
                    when d.i_type_code = '02' then 0
                    when d.i_type_code = '03' then b.n_promo_discount1
                    when d.i_type_code = '04' then a.v_customer_discount
                    when d.i_type_code = '05' then b.n_promo_discount1
                    when d.i_type_code = '06' then b.n_promo_discount1
                end as n_customer_discount1,
                case
                    when d.i_type_code = '01' then b.n_promo_discount2
                    when d.i_type_code = '02' then 0
                    when d.i_type_code = '03' then case when b.n_promo_discount2 = 0 then a.v_customer_discount else b.n_promo_discount2 end
                    when d.i_type_code = '04' then a.v_customer_discount2
                    when d.i_type_code = '05' then case when b.n_promo_discount2 = 0 then a.v_customer_discount else b.n_promo_discount2 end
                    when d.i_type_code = '06' then b.n_promo_discount2
                end as n_customer_discount2,
                case
                    when d.i_type_code = '01' then 0
                    when d.i_type_code = '02' then 0
                    when d.i_type_code = '03' then case when b.n_promo_discount2 > 0 then a.v_customer_discount else b.n_promo_discount2 end
                    when d.i_type_code = '04' then a.v_customer_discount3
                    when d.i_type_code = '05' then case when b.n_promo_discount2 > 0 then a.v_customer_discount else b.n_promo_discount2 end
                    when d.i_type_code = '06' then 0
                end as n_customer_discount3,
                case
                    when d.i_type_code = '01' then 0
                    when d.i_type_code = '02' then 0
                    when d.i_type_code = '03' then a.v_customer_discount2
                    when d.i_type_code = '04' then 0
                    when d.i_type_code = '05' then a.v_customer_discount2
                    when d.i_type_code = '06' then 0
                end as n_customer_discount4
            FROM tr_customer a
            INNER JOIN tm_promo b on (b.id_promo = $ipromo)
            INNER JOIN tr_harga_kode c on (c.id = coalesce(b.id_harga, a.id_harga_kode))
            INNER JOIN tr_promo_type d on (d.id_promo_type = b.id_promo_type)
            where a.id = $icustomer
        ", FALSE);
    }

    /** Get Area */
    public function get_area($cari, $i_promo, $f_all_area)
    {
        if ($f_all_area == 't') {
            return $this->db->query("SELECT
                DISTINCT
                    id,
                    i_area,
                    e_area
                FROM tr_area
                WHERE (e_area ILIKE '%$cari%' OR i_area ILIKE '%$cari%')
                    AND f_status = true AND $this->id_company = any(id_company)
                ORDER BY 2 ASC
                ", FALSE);
        } else {
            return $this->db->query("SELECT
                DISTINCT
                    id,
                    i_area,
                    e_area
                FROM
                    tr_area
                WHERE
                    (e_area ILIKE '%$cari%' OR i_area ILIKE '%$cari%')
                    AND f_status = true  AND $this->company = any(id_company)
                    AND id IN (SELECT id_area FROM tm_promo_area WHERE id_promo = '$i_promo')
                ORDER BY 2 ASC
                ", FALSE);
        }
    }



    /*----------  DATA MASTER AREA  ----------*/

    public function area()
    {
        return $this->db->query("
            SELECT
                id,
                i_area,
                e_area
            FROM
                tr_area
            WHERE
                f_status = 't' AND $this->company = any(id_company)
            ORDER BY
                i_area
        ", FALSE);
    }

    /*----------  DATA MASTER SALESMAN  ----------*/

    public function sales()
    {
        return $this->db->query("
            SELECT
                id,
                i_sales,
                e_sales
            FROM
                tr_salesman
            WHERE
                f_status = 't' AND id_company = '$this->company'
            ORDER BY
                i_sales
        ", FALSE);
    }

    /*----------  DATA KELOMPOK BARANG  ----------*/

    public function kelompok($cari, $ibagian)
    {
        return $this->db->query("
            SELECT
                i_kode_kelompok,
                e_nama_kelompok
            FROM
                tr_kelompok_barang
            WHERE
                f_status = 't'
                AND i_kode_kelompok IN (
                    SELECT
                        i_kode_kelompok
                    FROM
                        tr_bagian_kelompokbarang
                    WHERE
                        e_nama_kelompok ILIKE '%$cari%'
                        AND id_company = $this->company
                        AND i_bagian = '$ibagian' )
                        AND id_company = $this->company
                    ORDER BY
                        e_nama_kelompok
            ", FALSE);
    }

    /*----------  DATA JENIS BARANG  ----------*/

    public function jenis($cari, $ikelompok, $ibagian)
    {
        $jenis = "";
        if ($this->departement != '5' || $this->departement != '1') {
            if (($ikelompok != '' || $ikelompok != null) && $ikelompok != 'all') {
                $jenis = "AND i_kode_kelompok = '$ikelompok' ";
            } else {
                $jenis = "AND i_kode_kelompok IN
                (SELECT
                    i_kode_kelompok
                FROM
                    tr_bagian_kelompokbarang
                WHERE
                    i_bagian = '$ibagian'
                    AND id_company = $this->company)";
            }
        }
        return $this->db->query("
            SELECT
                DISTINCT i_type_code,
                e_type_name
            FROM
                tr_item_type
            WHERE
                e_type_name ILIKE '%$cari%'
                AND f_status = 't'
                AND id_company = $this->company
                $jenis
            ORDER BY
                e_type_name
        ", FALSE);
    }

    /** Get Product */
    public function get_product($cari, $i_price_group, $i_promo, $f_all_product)
    {
        if ($f_all_product == 't') {
            return $this->db->query("SELECT DISTINCT
                    a.id,
                    i_product_base,
                    e_product_basename,
                    e_color_name
                FROM
                    tr_product_base a
                INNER JOIN tr_harga_jualbrgjd b ON
                    (a.id = id_product_base
                    AND a.id_company = b.id_company AND id_harga_kode = $i_price_group)
                INNER JOIN tr_color c on c.i_color = a.i_color and c.id_company = a.id_company
                WHERE
                    a.f_status = 't'
                    AND (i_product_base ILIKE '%$cari%'
                    OR e_product_basename ILIKE '%$cari%')
                    AND a.id_company = '$this->company'
                    AND a.f_jual = 't'
                ORDER BY
                    i_product_base
            ", FALSE);
        } else {
            return $this->db->query("SELECT
                    a.id_product AS id,
                    i_product_base,
                    e_product_basename,
                    e_color_name
                FROM
                    tm_promo_item a
                INNER JOIN tr_product_base ab ON
                    (ab.id = a.id_product)
                INNER JOIN tr_color c on c.i_color = ab.i_color and c.id_company = ab.id_company
                WHERE
                    (ab.e_product_basename ILIKE '%$cari%'
                        OR ab.i_product_base ILIKE '%$cari%')
                    AND ab.id_company = '$this->company'
                    AND ab.f_status = TRUE
                    AND a.id_promo = '$i_promo'
                ORDER BY
                    i_product_base ASC
            ", FALSE);
        }
    }


    public function get_product_price($i_price_group, $i_product, $i_promo, $f_all_product)
    {
        // var_dump($i_price_group);
        if ($f_all_product == 't') {
            return $this->db->query("SELECT DISTINCT
                    v_price,
                    1 AS n_quantity_min
                FROM tr_product_base a
                INNER JOIN tr_harga_jualbrgjd b ON  (a.id = id_product_base AND a.id_company = b.id_company AND id_harga_kode = $i_price_group)
                WHERE a.f_status = 't' AND current_date BETWEEN b.d_berlaku AND coalesce(b.d_akhir,'9999-12-31')
                    AND a.id = '$i_product' AND b.f_status = 't'
                    AND a.id_company = '$this->company'
        ", FALSE);
        } else {
            // return $this->db->query("SELECT
            //         a.v_unit_price AS v_price,
            //         a.n_quantity_min
            //     FROM
            //         tm_promo_item a
            //     INNER JOIN tr_product_base ab ON
            //         (ab.id = a.id_product)
            //     WHERE
            //         a.id_product = '$i_product'
            //         AND a.id_promo = '$i_promo'
            // ", FALSE);

            return $this->db->query("
                SELECT case when coalesce(a.v_unit_price,0) <= 0 then b.v_price else a.v_unit_price end AS v_price,
                a.n_quantity_min , b.id_harga_kode, a.id_product, a.id_promo
                from tm_promo_item a
                INNER JOIN tr_product_base ab ON (ab.id = a.id_product)
                left JOIN tr_harga_jualbrgjd b ON (a.id_product = b.id_product_base AND b.id_harga_kode = $i_price_group)
                where a.id_product = '$i_product' AND a.id_promo = '$i_promo'
            ", FALSE);
        }
    }

    /*----------  BACA BARANG JADI  ----------*/

    public function product($cari, $ikategori, $ijenis, $ibagian, $idharga)
    {
        $kategori = "";
        $jenis    = "";
        if ($this->departement != '5' || $this->departement != '1') {
            if (($ikategori != '' || $ikategori != null) && $ikategori != 'all') {
                $kategori = "AND i_kode_kelompok = '$ikategori' ";
            } else {
                $kategori = "AND i_kode_kelompok
                IN (SELECT
                        i_kode_kelompok
                    FROM
                        tr_bagian_kelompokbarang
                    WHERE
                        i_bagian = '$ibagian'
                        AND id_company = $this->company)";
            }

            if (($ijenis != '' || $ijenis != null) && $ijenis != 'all') {
                $jenis = "AND i_type_code = '$ijenis' ";
            } else {
                $jenis = "AND i_type_code
                IN (SELECT
                        i_type_code
                    FROM
                        tr_item_type
                    WHERE
                        f_status = 't'
                        AND id_company = $this->company
                        AND i_kode_kelompok IN
                            (SELECT
                                i_kode_kelompok
                            FROM
                                tr_bagian_kelompokbarang
                            WHERE
                                i_bagian = '$ibagian'
                                AND id_company = $this->company))";
            }
        }
        return $this->db->query("SELECT DISTINCT
                a.id,
                i_product_base,
                e_product_basename,
                e_color_name
            FROM
                tr_product_base a
            INNER JOIN tr_harga_jualbrgjd b ON
                (a.id = id_product_base
                AND a.id_company = b.id_company AND id_harga_kode = $idharga)
            INNER JOIN tr_color c on
                c.i_color = a.i_color and c.id_company = a.id_company
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$cari%'
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = $this->company
                AND a.f_jual = 't'
                $kategori
                $jenis
            ORDER BY
                i_product_base
        ", FALSE);
    }

    /*----------  GET DETAIL BARANG JADI  ----------*/

    public function getproduct($idproduct, $idharga, $ddocument, $idcustomer)
    {
        $dberlaku  = date('Y-m-d', strtotime($ddocument));
        $dakhir    = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        $periode   = date('Ym', strtotime($ddocument));

        return $this->db->query("
            SELECT
                x.*,
                CASE
                    WHEN e.id IS NOT NULL THEN COALESCE(d.n_quantity_sisa, 0)
                    ELSE 9999
                END AS fc
            FROM
                (
                SELECT
                    a.id_company,
                    a.id AS id_product,
                    a.i_product_base,
                    a.e_product_basename,
                    b.v_price,
                    b.d_berlaku,
                    CASE
                        WHEN d_akhir ISNULL THEN '$dakhir'
                        ELSE d_akhir
                    END AS d_akhir,
                    $idcustomer AS id_customer,
                    '$periode' AS periode
                FROM
                    tr_product_base a
                INNER JOIN tr_harga_jualbrgjd b ON
                    (a.id = id_product_base
                    AND a.id_company = b.id_company)
                WHERE
                    a.id_company = $this->company
                    AND a.id = '$idproduct'
                    AND id_harga_kode = $idharga ) AS x
            LEFT JOIN f_get_forecast_distributor($this->company,
                '$periode',$idcustomer) d ON
                (d.id_company = x.id_company
                AND d.periode = x.periode
                AND d.id_customer = x.id_customer
                AND d.id_product = x.id_product)
            LEFT JOIN tr_customer_transfer e ON
                (x.id_company = e.id_company
                AND x.id_customer = e.id_customer)
            WHERE
                x.d_berlaku <= '$dberlaku'
                AND x.d_akhir >= '$dberlaku'
            ", FALSE);
    }

    /*----------  RUNNING ID SPBD  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_spb');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  NOT RUNNING ID SPBD  ----------*/

    public function notrunningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_spb');
        return $this->db->get()->row()->id;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $etypespb, $ipromo, $f_spb_stockdaerah)
    {
        $n_ppn = $this->get_ppn($ddocument);
        $n_ppn = ($this->f_plus_ppn=='t') ? $n_ppn : 0;
        $data = array(
            'id'                => $id,
            'id_company'        => $this->company,
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_customer'       => $idcustomer,
            'id_area'           => $idarea,
            'id_salesman'       => $idsales,
            'i_referensi'       => $ireferensi,
            'n_ppn'             => $n_ppn,
            /* 'v_bruto'           => $vkotor,
            'v_discount'        => $vdiskon,
            'v_dpp'             => $vdpp,
            'v_ppn'             => $vppn,
            'v_netto'           => $vbersih, */
            'id_harga_kode'     => $idharga,
            'e_remark'          => $eremarkh,
            'e_jenis_spb'       => $etypespb,
            'i_promo'           => $ipromo,
            'd_entry'           => current_datetime(),
            'f_spb_stockdaerah' => $f_spb_stockdaerah
        );
        $this->db->insert('tm_spb', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $ndiskon4, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskon4, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark)
    {
        $data = array(
            'id_company'        => $this->company,
            'id_document'       => $id,
            'id_product'        => $idproduct,
            'n_quantity'        => $nquantity,
            'n_quantity_sisa'   => $nquantity,
            'v_price'           => $vprice,
            'n_diskon1'         => $ndiskon1,
            'n_diskon2'         => $ndiskon2,
            'n_diskon3'         => $ndiskon3,
            'n_diskon4'         => $ndiskon4,
            /* 'v_diskon1'         => $vdiskon1,
            'v_diskon2'         => $vdiskon2,
            'v_diskon3'         => $vdiskon3,
            'v_diskon4'         => $vdiskon4,
            'v_diskon_tambahan' => $vdiskonplus,
            'v_diskon_total'    => $vtotaldiskon,
            'v_total'           => $vtotal, */
            'e_remark'          => $eremark,
        );
        $this->db->insert('tm_spb_item', $data);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query("SELECT
                a.id,
                a.i_bagian,
                e_bagian_name,
                i_document,
                to_char(d_document, 'dd-mm-yyyy') AS d_document,
                id_customer,
                i_customer,
                e.e_customer_name,
                a.id_harga_kode,
                i_harga,
                e_harga,
                a.id_area,
                a.id_salesman,
                e_area,
                i_area,
                i_referensi,
                e_remark,
                i_status,
                v_netto AS v_bersih,
                v_discount AS v_diskon,
                v_dpp,
                v_ppn,
                n_ppn,
                v_bruto AS v_kotor,
                e.v_customer_discount,
                e.v_customer_discount2,
                e.v_customer_discount3,
                e_customer_address,
                e_city_name,
                concat(i_sales, ' - ', e_sales) AS e_sales,
                to_char(e.d_join, 'dd-mm-yyyy') AS d_join,
                h.*,
                n_valid, f_plus_discount,
                a.f_spb_stockdaerah,
                coalesce(e.n_top_print::varchar, '-') AS n_top_print,
                e.v_plafon,
                to_char(a.d_document, 'yyyymmdd') AS cut_of_print
            FROM
                tm_spb a
            INNER JOIN tr_bagian b ON
                (b.i_bagian = a.i_bagian
                AND a.id_company = b.id_company)
            INNER JOIN tr_harga_kode c ON
                (c.id = a.id_harga_kode)
            INNER JOIN tr_area d ON
                (d.id = a.id_area)
            INNER JOIN tr_customer e ON
                (e.id = a.id_customer)
            LEFT JOIN tr_city f ON
                (f.id = e.id_city)
            INNER JOIN tr_salesman g ON
                (g.id = a.id_salesman)
            INNER JOIN tm_promo h ON
                (h.id_promo = a.i_promo)
            INNER JOIN tr_promo_type i ON
                (i.id_promo_type = h.id_promo_type)
            WHERE
                a.id = $id
        ", FALSE);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id, $jenis)
    {
        return $this->db->query("SELECT DISTINCT
                a.*,
                b.i_product_base,
                b.e_product_basename,
                bc.e_color_name,
                c.id_customer,
                to_char(c.d_document, 'yyyymm'),
                a.n_quantity_sisa as fc,
                e_satuan_name ,
                COALESCE(n_quantity_min,1) AS n_quantity_min,
                coalesce(x.n_quantity,0) as n_quantity_sj
            FROM
                tm_spb_item a
            INNER JOIN
                tr_product_base b
                ON (b.id = a.id_product)
            INNER JOIN
                tr_color bc
                on bc.i_color = b.i_color and bc.id_company = b.id_company
            INNER JOIN
                tr_satuan s
                ON (s.i_satuan_code = b.i_satuan_code
                AND b.id_company = s.id_company)
            INNER JOIN
                tm_spb c
                ON (a.id_document = c.id)
            LEFT JOIN tm_promo_item i ON (i.id_product = a.id_product AND c.i_promo = i.id_promo)
            LEFT JOIN (
                SELECT b.id_document_reff, id_product, n_quantity
                FROM tm_sj_item b
                INNER JOIN tm_sj a ON (b.id_document = a.id)
                WHERE a.i_status = '6'
            ) x ON (x.id_document_reff = a.id_document AND a.id_product = x.id_product)
            WHERE
                a.id_document = '$id'
            ORDER BY
                a.id
        ", FALSE);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_spb');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian <>', $ibagianold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_spb_item');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $ipromo, $f_spb_stockdaerah)
    {
        $data = array(
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_customer'       => $idcustomer,
            'id_area'           => $idarea,
            'id_salesman'       => $idsales,
            'i_referensi'       => $ireferensi,
            /* 'v_bruto'           => $vkotor,
            'v_discount'        => $vdiskon,
            'v_dpp'             => $vdpp,
            'v_ppn'             => $vppn,
            'v_netto'           => $vbersih, */
            'id_harga_kode'     => $idharga,
            'e_remark'          => $eremarkh,
            'i_promo'           => $ipromo,
            'd_update'          => current_datetime(),
            'f_spb_stockdaerah' => $f_spb_stockdaerah
        );
        $this->db->where('id', $id);
        $this->db->update('tm_spb', $data);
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
        /* if ($istatus=='6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_spb', $data); */
        $now = date('Y-m-d H:i:s');
        $f_spb_stockdaerah = $this->db->query("SELECT f_spb_stockdaerah from tm_spb where id = '$id'")->row()->f_spb_stockdaerah;
        $awal = $this->db->query("
                SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut, coalesce(min(b.n_urut),1) as n_urut_min from tm_spb a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2", FALSE)->row();
        if ($istatus == '3' || $istatus == '6') {

            if ($f_spb_stockdaerah == 't') {
                if ($istatus == '3') {
                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->n_urut,
                    );
                    $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->level' and i_document = '$id' ", FALSE);
                } else if ($istatus == '6') {
                    if ($awal->i_approve_urutan - 1 < $awal->n_urut_min) {
                        $data = array(
                            'i_status' => $istatus,
                            'i_approve_urutan' => $awal->i_approve_urutan - 1,
                            'e_approve' => $this->username,
                            'd_approve' => $now,
                        );
                    } else {
                        $data = array(
                            'i_approve_urutan' => $awal->i_approve_urutan - 1,
                        );
                    }
                    $this->db->query("
                        INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database, i_departement) VALUES
                         ('$this->i_menu','$this->level','$id','$this->username','$now','tm_spb', $this->departement);", FALSE);

                    if ($this->departement == '5') {
                        $sql = <<<SQL
                            UPDATE tm_spb SET d_approve_as = 'NOW()', e_approve_as = '$this->username' WHERE id = $id
                        SQL;
                        $this->db->query($sql);
                    }

                    if ($this->departement == '13') {
                        $sql = <<<SQL
                            UPDATE tm_spb SET d_approve_keuangan = 'NOW()', e_approve_keuangan = '$this->username' WHERE id = $id
                        SQL;
                        $this->db->query($sql);
                    }
                }
            } else {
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
                    } else {
                        $data = array(
                            'i_approve_urutan' => $awal->i_approve_urutan + 1,
                        );
                    }
                    $this->db->query("
                        INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database, i_departement) VALUES
                        ('$this->i_menu','$this->level','$id','$this->username','$now','tm_spb', $this->departement);", FALSE);
                    if ($this->departement == '5') {
                        $sql = <<<SQL
                            UPDATE tm_spb SET d_approve_as = 'NOW()', e_approve_as = '$this->username' WHERE id = $id
                        SQL;
                        $this->db->query($sql);
                    }

                    if ($this->departement == '13') {
                        $sql = <<<SQL
                            UPDATE tm_spb SET d_approve_keuangan = 'NOW()', e_approve_keuangan = '$this->username' WHERE id = $id
                        SQL;
                        $this->db->query($sql);
                    }
                }
            }
        } else if ($istatus == '2') {
            $data = array(
                'i_status' => $istatus,
                'i_approve_urutan' => ($f_spb_stockdaerah == 't') ? $awal->n_urut : $awal->n_urut_min,
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }

        // change request, status kembali ke draft
        if ($istatus == '1') {
            /** delete approval existing */
            $sql = "DELETE FROM tm_menu_approve WHERE i_document = $id AND e_database = 'tm_spb'";
            $this->db->query($sql);
        }

        $this->db->where('id', $id);
        $this->db->update('tm_spb', $data);
    }

    /*----------  END RUBAH STATUS  ----------*/

    /*----------  BACA HISTORY PENJUALAN 6 BULAN KE BELAKANG  ----------*/

    public function history($ddocument, $idcustomer)
    {
        $periode1 = date('Ym', strtotime('-1 month', strtotime($ddocument)));
        $periode2 = date('Ym', strtotime('-2 month', strtotime($ddocument)));
        $periode3 = date('Ym', strtotime('-3 month', strtotime($ddocument)));
        $periode4 = date('Ym', strtotime('-4 month', strtotime($ddocument)));
        $periode5 = date('Ym', strtotime('-5 month', strtotime($ddocument)));
        $periode6 = date('Ym', strtotime('-6 month', strtotime($ddocument)));
        return $this->db->query("
            SELECT
                sum(v_total1) AS v_total1,
                sum(v_total2) AS v_total2,
                sum(v_total3) AS v_total3,
                sum(v_total4) AS v_total4,
                sum(v_total5) AS v_total5,
                sum(v_total6) AS v_total6
            FROM(
                SELECT
                    sum(v_bersih) AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode1'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    sum(v_bersih) AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode2'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    sum(v_bersih) AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode3'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    sum(v_bersih) AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode4'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    sum(v_bersih) AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode5'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    sum(v_bersih) AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode6'
                    AND id_customer = '$idcustomer'
            ) AS x
        ", FALSE);
    }

    /*----------  BACA SISA PIUTANG CUSTOMER  ----------*/

    public function piutang($idcustomer)
    {
        return $this->db->query("
            SELECT
                coalesce(sum(v_sisa),0) AS piutang
            FROM
                tm_nota_penjualan
            WHERE
                id_company = '$this->company'
                AND i_status = '6'
                AND id_customer = '$idcustomer'
                AND v_sisa > 0
        ", FALSE)->row()->piutang;
    }

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint($id)
    {
        $this->db->query("
            UPDATE tm_spb SET n_print = n_print + 1 WHERE id = $id
        ", FALSE);
    }

    public function get_ppn($date)
    {
        return $this->db->query("SELECT n_tax FROM public.tr_tax_amount WHERE f_active = 't' AND '$date' BETWEEN d_start AND d_finish")->row()->n_tax;
    }

    public function edititem_grouped($id, $ddocument)
    {
        if (formatYmd($ddocument) < periode_perubahan_hitungan()) {
            /* result grouped by product */
            $sql = <<<SQL
                SELECT DISTINCT
                    b.i_product_base,
                    b.e_product_basename,
                    c.id_customer,
                    e_satuan_name,
                    a.v_price,
                    sum(a.n_quantity) AS n_quantity,
                    sum(a.v_diskon_total) AS v_diskon_total,
                    sum(a.v_total) AS v_total,
                    STRING_AGG(a.n_quantity||' '||initcap(trim(lower(co.e_color_name))), ', ') AS e_remark
                FROM
                    tm_spb_item a
                INNER JOIN tr_product_base b ON	(b.id = a.id_product)
                INNER JOIN tr_color co ON (b.i_color = co.i_color AND b.id_company = co.id_company)
                INNER JOIN tr_satuan s ON (s.i_satuan_code = b.i_satuan_code AND b.id_company = s.id_company)
                INNER JOIN tm_spb c ON (a.id_document = c.id)
                LEFT JOIN tr_customer_transfer e ON (a.id_company = e.id_company AND c.id_customer = e.id_customer)
                LEFT JOIN tr_size ss ON ss.id = b.id_size
                WHERE a.id_document = $id AND a.n_quantity > 0
                GROUP BY 1, 2, 3, 4, 5
                ORDER BY 1
            SQL;
        } else {
            $sql = <<<SQL
                SELECT *, i_satuan_code AS e_satuan_name, v_discount_total AS v_diskon_total, v_gross AS v_total FROM f_perhitungan_spb_item(0, '$id') WHERE n_quantity > 0 ORDER BY 1;
            SQL;
        }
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

    /*----------  CARI PELANGGAN  ----------*/

    public function customertransfer()
    {
        return $this->db->query(
            "SELECT distinct
                a.id,
                i_customer,
                e_customer_name
            FROM
                tr_customer a
            INNER JOIN tr_customer_transfer b ON
                (b.id_customer = a.id)
            WHERE
                a.id_company = $this->company and b.id_company = $this->company
                AND a.f_status = 't' AND b.f_status = 't' and b.f_jasa = 'f'
            ORDER BY
                e_customer_name
            ",
            FALSE
        );
    }

    /*----------  DAFTAR DATA TRANSFER OP  ----------*/

    public function datatransfer($folder, $i_menu, $dfrom, $dto, $icustomer)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto = date('Y-m-d', strtotime($dto));
            $and = "AND d_op BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and = "";
        }

        if ($icustomer != 'SD') {
            $where = "AND y.id_customer = '$icustomer'";
        } else {
            $where = "";
        }

        $custransfer = $this->db->query(
            "SELECT y.* FROM tr_customer a
            INNER JOIN tr_customer_transfer y ON (y.id_customer = a.id)
            WHERE y.id_company = $this->company /* AND a.id = 51991 */ AND y.f_status = 't' and y.f_jasa = 'f' $where"
        );

        $sql = '';
        if ($custransfer->num_rows() > 0) {
            foreach ($custransfer->result() as $key) {
                if ($key->type_database == 'erp_distributor') {
                    $sql .= <<<SQL
                        SELECT
                            i_op AS no,
                            x.i_supplier,
                            i_op,
                            to_char(d_op, 'dd-mm-yyyy') AS d_op,
                            e_customer_name,
                            e_area,
                            e_op_remark,
                            x.db_name,
                            x.id_customer,
                            '$dfrom' AS dfrom,
                            '$dto' AS dto,
                            '$folder' AS folder,
                            '$i_menu' AS i_menu
                        FROM
                            (
                            SELECT
                                *
                            FROM
                                dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT
                                    a.i_supplier,
                                    a.i_po_id AS i_po,
                                    a.d_po,
                                    a.e_po_remark,
                                    a.n_top_length,
                                    b.i_area_id || ' - ' || e_area_name AS area,
                                    sum(c.n_order) n_order,
                                    array_agg(c.i_product) as i_product,
                                    'distributor' AS db_name,
                                    '$key->id_customer' AS id_customer
                                FROM tm_po a
                                INNER JOIN tm_po_item c ON (c.i_po = a.i_po)
                                INNER JOIN tr_area b ON (b.i_area = a.i_area)
                                inner join tr_supplier d on (d.i_supplier = a.i_supplier)
                                WHERE a.f_po_cancel = 'f' AND a.i_supplier = '$key->id_customer_from'
                                    and c.n_order > 0
                                    AND d_po BETWEEN '$dfrom' AND '$dto'
                                GROUP BY 1,2,3,4,5,6
                                ORDER BY a.i_po_id ASC $$
                            ) AS get_op (
                                i_supplier varchar(50), i_op varchar(30),
                                d_op date, e_op_remark CHARACTER VARYING (500),
                                n_top_length NUMERIC (3,0),
                                e_area CHARACTER(50),
                                n_order numeric,
                                i_product _varchar,
                                db_name CHARACTER(15),
                                id_customer integer)) AS x
                        INNER JOIN tr_customer_transfer y ON
                            (y.id_customer_from = x.i_supplier
                            AND y.db_name = '$key->db_name' AND y.f_status = TRUE AND y.id_customer = '$key->id_customer')
                        INNER JOIN tr_customer z ON
                            (z.id = y.id_customer)
                        LEFT JOIN (
                            SELECT a.i_referensi, sum(b.n_quantity) as n_quantity, array_agg(c.i_product_base) AS i_product
                            FROM tm_spb a
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id)
                            INNER JOIN tr_product_base c ON (c.id = b.id_product)
                            WHERE a.id_company = $this->company AND a.id_customer = '$key->id_customer' AND a.i_status IN ('1', '2', '3', '6')
                            GROUP BY 1
                        ) s ON (s.i_referensi = i_op),
                        LATERAL (SELECT ARRAY(
                            SELECT unnest(x.i_product)
                            EXCEPT
                            SELECT unnest(s.i_product)
                        ) AS i_product_exist) xxx
                        WHERE array_length(i_product_exist, 1) > 0 and coalesce(s.n_quantity,0) < x.n_order $where

                        UNION ALL
                    SQL;
                }elseif ($key->type_database == 'distributor') {
                    $sql .= <<<SQL
                        SELECT
                            i_op AS no,
                            x.i_supplier,
                            i_op,
                            to_char(d_op, 'dd-mm-yyyy') AS d_op,
                            e_customer_name,
                            e_area,
                            e_op_remark,
                            x.db_name,
                            x.id_customer,
                            '$dfrom' AS dfrom,
                            '$dto' AS dto,
                            '$folder' AS folder,
                            '$i_menu' AS i_menu
                        FROM
                            (
                            SELECT
                                *
                            FROM
                                dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT
                                    a.i_supplier,
                                    a.i_op,
                                    a.d_op,
                                    a.e_op_remark,
                                    a.n_top_length,
                                    a.i_area || ' - ' || e_area_name AS area,
                                    sum(c.n_order) n_order,
                                    array_agg(c.i_product) as i_product,
                                    '$key->db_name' AS db_name,
                                    '$key->id_customer' AS id_customer
                                FROM tm_op a
                                INNER JOIN tm_op_item c ON (c.i_op = a.i_op)
                                INNER JOIN tr_area b ON (b.i_area = a.i_area)
                                WHERE a.i_area = b.i_area AND a.f_op_cancel = 'f'
                                    AND a.i_supplier = '$key->id_customer_from'
                                    and c.n_order > 0
                                    $and
                                GROUP BY 1,2,3,4,5,6
                                ORDER BY a.i_op ASC $$
                            ) AS get_op (
                                i_supplier varchar(5), i_op varchar(14),
                                d_op date, e_op_remark CHARACTER VARYING (100),
                                n_top_length NUMERIC (3,0),
                                e_area CHARACTER(50),
                                n_order numeric,
                                i_product _varchar,
                                db_name CHARACTER(15),
                                id_customer integer)) AS x
                        INNER JOIN tr_customer_transfer y ON (
                            y.id_customer_from = x.i_supplier AND y.db_name = '$key->db_name' AND y.f_status = TRUE AND y.id_customer = '$key->id_customer'
                        )
                        INNER JOIN tr_customer z ON (z.id = y.id_customer)
                        LEFT JOIN (
                            SELECT a.i_referensi, sum(b.n_quantity) as n_quantity, array_agg(c.i_product_base) AS i_product
                            FROM tm_spb a
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id)
                            INNER JOIN tr_product_base c ON (c.id = b.id_product)
                            WHERE a.id_company = $this->company AND a.id_customer = '$key->id_customer' AND a.i_status IN ('1', '2', '3', '6')
                            GROUP BY 1
                        ) s ON (s.i_referensi = i_op),
                        LATERAL (SELECT ARRAY(
                            SELECT unnest(x.i_product)
                            EXCEPT
                            SELECT unnest(s.i_product)
                        ) AS i_product_exist) xxx
                        WHERE array_length(i_product_exist, 1) > 0 and coalesce(s.n_quantity,0) < x.n_order $where
                        /* WHERE
                            (x.i_op NOT IN (
                            SELECT
                                i_referensi
                            FROM
                                tm_spb
                            WHERE
                                i_status in ('1','2','3','6')
                                AND id_customer = $key->id_customer)) AND x.id_customer = '$key->id_customer' */
                        UNION ALL
                    SQL;
                } elseif ($key->type_database == 'unit') {
                    $sql .= <<<SQL
                        SELECT
                            i_op AS no,
                            x.i_supplier,
                            i_op,
                            to_char(d_op, 'dd-mm-yyyy') AS d_op,
                            e_customer_name,
                            e_area,
                            e_op_remark,
                            x.db_name,
                            x.id_customer,
                            '$dfrom' AS dfrom,
                            '$dto' AS dto,
                            '$folder' AS folder,
                            '$i_menu' AS i_menu
                        FROM
                            (
                            SELECT
                                *
                            FROM
                                dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                    SELECT
                                        a.i_supplier_id,
                                        a.i_op,
                                        a.d_op,
                                        a.e_op_remark,
                                        a.n_top_length,
                                        a.i_area || ' - ' || e_area_name AS area,
                                        sum(c.n_order) n_order,
                                        array_agg(c.i_product) as i_product,
                                        '$key->db_name' AS db_name,
                                        '$key->id_customer' AS id_customer
                                    FROM tm_op a
                                    INNER JOIN tm_op_item c ON (c.i_op = a.i_op and c.i_company = a.i_company)
                                    INNER JOIN tr_area b ON (b.i_area = a.i_area AND b.i_company = a.i_company)
                                    inner join tr_customer_company d on (d.i_customer_id = a.i_supplier_id and d.i_partner_type = '02' and d.i_company = a.i_company)
                                    WHERE a.f_op_cancel = 'f'
                                        AND a.i_supplier_id = '$key->id_customer_from'
                                        AND a.i_company = '$key->id_company_from'
                                        and c.n_order > 0
                                        $and
                                    GROUP BY 1,2,3,4,5,6
                                    ORDER BY a.i_op ASC $$
                                ) AS get_op (
                                    i_supplier varchar(5), i_op varchar(14),
                                    d_op date, e_op_remark CHARACTER VARYING (100),
                                    n_top_length NUMERIC (3,0),
                                    e_area CHARACTER(50),
                                    n_order numeric,
                                    i_product _varchar,
                                    db_name CHARACTER(15),
                                    id_customer integer)) AS x
                        INNER JOIN tr_customer_transfer y ON
                            (y.id_customer_from = x.i_supplier
                            AND y.db_name = '$key->db_name' AND y.f_status = TRUE AND y.id_customer = '$key->id_customer')
                        INNER JOIN tr_customer z ON
                            (z.id = y.id_customer)
                        LEFT JOIN (
                            SELECT a.i_referensi, sum(b.n_quantity) as n_quantity, array_agg(c.i_product_base) AS i_product
                            FROM tm_spb a
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id)
                            INNER JOIN tr_product_base c ON (c.id = b.id_product)
                            WHERE a.id_company = $this->company AND a.id_customer = '$key->id_customer' AND a.i_status IN ('1', '2', '3', '6')
                            GROUP BY 1
                        ) s ON (s.i_referensi = i_op),
                        LATERAL (SELECT ARRAY(
                            SELECT unnest(x.i_product)
                            EXCEPT
                            SELECT unnest(s.i_product)
                        ) AS i_product_exist) xxx
                        WHERE array_length(i_product_exist, 1) > 0 and coalesce(s.n_quantity,0) < x.n_order $where
                        /* WHERE
                            (x.i_op NOT IN (
                            SELECT
                                i_referensi
                            FROM
                                tm_spb
                            WHERE
                                i_status in ('1','2','3','6')
                                AND id_customer = $key->id_customer)) AND x.id_customer = '$key->id_customer'
                            $where */
                        UNION ALL
                    SQL;
                } elseif ($key->type_database == 'produksi_jadul') {
                    $sql .= <<<SQL
                        SELECT
                            i_op AS no,
                            x.i_supplier,
                            i_op,
                            to_char(d_op, 'dd-mm-yyyy') AS d_op,
                            e_customer_name,
                            e_area,
                            e_op_remark,
                            x.db_name,
                            x.id_customer,
                            '$dfrom' AS dfrom,
                            '$dto' AS dto,
                            '$folder' AS folder,
                            '$i_menu' AS i_menu
                        FROM
                            (
                            SELECT
                                *
                            FROM
                                dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT
                                    b.kode_supplier,
                                    a.i_no_op,
                                    a.d_op,
                                    a.e_keterangan,
                                    b.kota AS area,
                                    sum(c.n_qty) n_order,
                                    array_agg(d.i_kode_brg) as i_product,
                                    '$key->db_name' AS db_name,
                                    '$key->id_customer' AS id_customer
                                FROM
                                    tm_op_pp a
                                inner join tm_op_pp_detail c on c.i_op = a.i_id
                                inner join tr_barang d on d.i_id = c.i_brg
                                inner join tr_supplier_pemb b on a.i_supplier = b.id
                                WHERE
                                    a.f_status_aktif = 't'
                                AND b.kode_supplier = '$key->id_customer_from'
                                and c.n_qty > 0
                                $and
                                GROUP BY 1,2,3,4,5
                                ORDER BY
                                    a.i_no_op ASC $$) AS get_op ( i_supplier varchar(5),
                                i_op varchar(50),
                                d_op date,
                                e_op_remark CHARACTER VARYING (100),
                                e_area CHARACTER(50),
                                n_order numeric,
                                i_product _varchar,
                                db_name CHARACTER(15),
                                id_customer integer)
                            ) AS x
                        INNER JOIN tr_customer_transfer y ON
                            (y.id_customer_from = x.i_supplier
                            AND y.db_name = '$key->db_name' AND y.f_status = TRUE AND y.id_customer = '$key->id_customer')
                        INNER JOIN tr_customer z ON
                            (z.id = y.id_customer)
                        LEFT JOIN (
                            SELECT a.i_referensi, sum(b.n_quantity) as n_quantity, array_agg(c.i_product_base) AS i_product
                            FROM tm_spb a
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id)
                            INNER JOIN tr_product_base c ON (c.id = b.id_product)
                            WHERE a.id_company = $this->company AND a.id_customer = '$key->id_customer' AND a.i_status IN ('1', '2', '3', '6')
                            GROUP BY 1
                        ) s ON (s.i_referensi = i_op),
                        LATERAL (SELECT ARRAY(
                            SELECT unnest(x.i_product)
                            EXCEPT
                            SELECT unnest(s.i_product)
                        ) AS i_product_exist) xxx
                        WHERE array_length(i_product_exist, 1) > 0 and coalesce(s.n_quantity,0) < x.n_order $where
                        /* WHERE
                            (x.i_op NOT IN (
                            SELECT
                                i_referensi
                            FROM
                                tm_spb
                            WHERE
                                i_status in ('1','2','3','6')
                                AND id_customer = $key->id_customer)) AND x.id_customer = '$key->id_customer'
                            $where */
                        UNION ALL
                    SQL;
                } else if ($key->type_database == 'produksi') {
                    $sql .= <<<SQL
                        SELECT
                            i_op AS no,
                            x.i_supplier,
                            x.i_op,
                            x.d_op,
                            x.e_customer_name,
                            x.e_area,
                            x.e_op_remark,
                            '$key->db_name' as db_name,
                            '$key->id_customer' as id_customer,
                            '$dfrom' AS dfrom,
                            '$dto' AS dto,
                            '$folder' AS folder,
                            '$i_menu' AS i_menu
                        from (
                            select
                                b.id::text as i_supplier,
                                i_op,
                                to_char(d_op, 'dd-mm-yyyy') as d_op,
                                e_customer_name,
                                d.e_area as e_area,
                                a.e_remark as e_op_remark,
                                sum(ab.n_quantity) n_quantity,
                                array_agg(e.i_material) as i_product
                            from
                                tm_opbb a
                            inner join tm_opbb_item ab on
                                (ab.id_op = a.id)
                            inner join tr_supplier b on
                                (b.i_supplier = a.i_supplier
                                    and b.id_company = a.id_company)
                            inner join tr_customer c on
                                (c.id = '$key->id_customer')
                            inner join tr_area d on
                                (d.id = c.id_area)
                            inner join tr_material e on
                                (e.i_material = ab.i_material
                                    and e.id_company = ab.id_company)
                            where
                                b.id = '$key->id_customer_from'
                                and a.id_company = '$key->id_company_from'
                                and a.i_status = '6'
                                and ab.n_quantity > 0
                                $and
                            group by
                            1,
                            2,
                            3,
                            4,
                            5,
                            6
                        ) x
                        INNER JOIN tr_customer_transfer y ON (
                            y.id_customer_from = x.i_supplier AND y.db_name = '$key->db_name' AND y.f_status = TRUE AND y.id_customer = '$key->id_customer'
                        )
                        INNER JOIN tr_customer z ON (z.id = y.id_customer)
                        LEFT JOIN (
                            SELECT a.i_referensi, sum(b.n_quantity) as n_quantity, array_agg(c.i_product_base) AS i_product_spb
                            FROM tm_spb a
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id)
                            INNER JOIN tr_product_base c ON (c.id = b.id_product)
                            WHERE a.id_company = $this->company AND a.id_customer = '$key->id_customer' AND a.i_status IN ('1', '2', '3', '6')
                            GROUP BY 1
                        ) s ON (s.i_referensi = x.i_op),
                        LATERAL (SELECT ARRAY(
                            SELECT unnest(x.i_product)
                            EXCEPT
                            SELECT unnest(s.i_product_spb)
                        ) AS i_product_exist) xxx
                        WHERE array_length(i_product_exist, 1) > 0 and coalesce(s.n_quantity,0) < x.n_quantity and x.n_quantity > 0 $where
                        /* WHERE
                            (a.i_op NOT IN (
                            SELECT
                                i_referensi
                            FROM
                                tm_spb
                            WHERE
                                i_status in ('1','2','3','6')
                                AND id_customer = $key->id_customer))
                            AND a.i_status = '6'
                            and a.id_company = $key->id_company_from
                            and b.id = $key->id_customer_from
                            $and */
                        UNION ALL
                    SQL;
                }
            }
            $sql = substr($sql, 0, -9);
        } else {
            die;
        }
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH xx AS (
                SELECT
                    NO,
                    ROW_NUMBER() OVER (
                    ORDER BY id_customer, i_op) AS i,
                    id_customer,
                    i_supplier,
                    i_op,
                    d_op,
                    e_customer_name,
                    e_area,
                    e_op_remark,
                    db_name,
                    dfrom,
                    dto,
                    folder,
                    i_menu
                FROM
                    ($sql) AS x
            )
            SELECT
                NO,
                i,
                (
                SELECT
                    count(i) AS jml
                FROM
                    xx) AS jml,
                i_supplier,
                id_customer,
                i_op,
                d_op,
                e_customer_name,
                e_area,
                e_op_remark,
                k.id_closing,
                db_name,
                dfrom,
                dto,
                folder,
                xx.i_menu
            FROM
                xx
            LEFT JOIN public.tm_menu g ON
                    (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(TO_DATE(xx.d_op, 'DD-MM-YYYY')::DATE, 'yyyymm'))
            ORDER BY
                id_customer, i_op, e_customer_name
        ",
            FALSE
        );

        $datatables->add('action', function ($data) {
            $jml = $data['jml'];
            $i = $data['i'];
            $i_op = $data['i_op'];
            $i_menu = $data['i_menu'];
            $id_customer = $data['id_customer'];
            $e_customer_name = $data['e_customer_name'];
            $db_name = $data['db_name'];
            $folder = $data['folder'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $id_closing = $data['id_closing'];
            $data = '';
            if (check_role($i_menu, 1) && $id_closing == null) {
                $data .= "
                <label class=\"custom-control custom-checkbox\">
                <input type=\"checkbox\" id=\"chk_" . $i . "\" name=\"chk" . $i . "\" onclick=\"removeCheck(" . $i . ");\" class=\"custom-control-input singleCheckbox\">
                <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                <input name=\"iop" . $i . "\" value=\"" . $i_op . "\" type=\"hidden\">
                <input name=\"dfrom\" value=\"" . $dfrom . "\" type=\"hidden\">
                <input name=\"dto\" value=\"" . $dto . "\" type=\"hidden\">
                <input name=\"idcustomer" . $i . "\" value=\"" . $id_customer . "\" type=\"hidden\">";
            }
            return $data;
        });
        $datatables->hide('id_customer');
        $datatables->hide('i_supplier');
        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('db_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function cekdataquantityfc($values, $id_customer)
    {
        $sql = <<<SQL
            with cau as (
                WITH cte(id_product, n_qty, d_referensi) AS (
                    VALUES $values
                ), cte_sum as (
                    select id_product, d_referensi, sum(n_qty) as n_qty from cte
                    group by 1,2
                )
                select a.*, b.i_product_base, c.e_color_name, coalesce(e.n_quantity_sisa, 0) as n_fc from cte_sum a
                inner JOIN tr_product_base b ON (a.id_product = b.id)
                inner join tr_color c on (b.i_color = c.i_color and b.id_company = c.id_company)
                left join f_get_forecast_distributor($this->id_company, to_char(a.d_referensi::date, 'yyyymm'), $id_customer) e on (e.id_company = b.id_company and e.id_product = b.id and e.id_customer = $id_customer)
            )
            select string_agg(i_product_base||' ~ '||e_color_name, ',') as i_product_base from cau a
            where n_qty > n_fc;
        SQL;
        $exec_sql = $this->db->query($sql);

        if ($exec_sql->num_rows() > 0 && $exec_sql->row()->i_product_base != null) {
            return $exec_sql->row()->i_product_base;
        }

        return true;
    }

    /*----------  GET DATA HEADER DISTIBUTOR  ----------*/

    public function dataheader($idcustomer)
    {
        return $this->db->query(
            "SELECT
                e_customer_name,
                id_harga_kode,
                i_harga,
                e_harga,
                v_customer_discount,
                v_customer_discount2,
                v_customer_discount3,
                id_area
            FROM
                tr_customer a,
                tr_harga_kode b
            WHERE
                b.id = a.id_harga_kode
                AND a.id_company = b.id_company
                AND a.f_status = 't'
                AND b.f_status = 't'
                AND a.id = $idcustomer
        ",
            FALSE
        );
    }

    public function datadetail($idcustomer, $iop, $dfrom, $dto)
    {
        $i_periode_mutasi = date('Ym');
        $dfrom_mutasi = date('Y-m-01');
        $dto_mutasi = date('Y-m-t');

        $and = "AND a.i_op IN (" . $iop . ")";
        $query = $this->db->query("SELECT * FROM tr_customer_transfer WHERE id_customer = $idcustomer and f_jasa = 'f'", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                if ($key->type_database == 'erp_distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_po_id AS i_op, a.d_po AS d_op, b.e_remark, d.i_area_id AS i_area, LEFT(c.i_product_id, 7) AS i_product, b.n_order, $idcustomer AS id_customer,
                                    sum (n_order) over(PARTITION BY LEFT(c.i_product_id, 7)) AS total_qty_order
                                FROM tm_po a
                                INNER JOIN tm_po_item b ON (b.i_po = a.i_po)
                                INNER JOIN tr_product c ON (c.i_product = b.i_product)
                                INNER JOIN tr_area d ON (d.i_area = a.i_area)
                                WHERE a.f_po_cancel = 'f' AND a.i_supplier = '$key->id_customer_from' AND a.i_po_id IN ($iop)
                                ORDER BY a.i_po, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order integer
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (LEFT(a.i_product_base,7) = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                }elseif ($key->type_database == 'distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, b.i_product AS i_product, b.n_order, $idcustomer AS id_customer,
                                    sum (n_order) over(PARTITION BY LEFT(b.i_product, 7)) AS total_qty_order
                                FROM tm_op a INNER JOIN tm_op_item b ON (b.i_op = a.i_op) WHERE a.f_op_cancel = 'f' AND a.i_supplier = '$key->id_customer_from' $and
                                ORDER BY a.i_op, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(14), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order integer
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (LEFT(a.i_product_base,7) = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                } elseif ($key->type_database == 'unit') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, LEFT(b.i_product,7) AS i_product, sum(b.n_order) n_order, $idcustomer AS id_customer,
                                    sum (n_order) /* over(PARTITION BY LEFT(b.i_product, 7)) */ AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op AND a.i_company = b.i_company)
                                WHERE a.f_op_cancel = 'f' AND a.i_company = '$key->id_company_from' AND a.i_supplier_id = '$key->id_customer_from' $and
                                group by 1,2,3,4,5
                                ORDER BY a.i_op, 5 ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(14), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order integer
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                } elseif ($key->type_database == 'produksi_jadul') {
                    $and = "AND a.i_no_op IN (" . $iop . ")";
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_no_op, a.d_op, a.e_keterangan, c.kota, d.i_kode_brg AS i_product, b.n_qty, $idcustomer AS id_customer,
                                    sum (n_qty) over(PARTITION BY LEFT(d.i_kode_brg, 7)) AS total_qty_order
                                FROM tm_op_pp a INNER JOIN tm_op_pp_detail b ON (b.i_op = a.i_id) inner join tr_supplier_pemb c on c.id = a.i_supplier inner join tr_barang d on d.i_id = b.i_brg WHERE a.f_status_aktif = 't' AND c.kode_supplier = '$key->id_customer_from' $and
                                ORDER BY a.i_no_op, b.i_kode_brg ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                } else if ($key->type_database == 'produksi') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            /*CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,*/
                            l1.n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                select
                                    a.i_op,
                                    a.d_op,
                                    a.e_remark as e_op_remark,
                                    d.i_area as i_area,
                                    e.i_material as i_product,
                                    b.i_material_supplier AS i_material_supplier,
                                    b.n_quantity as n_order,
                                    $idcustomer as id_customer,
                                    sum (n_quantity) over(partition by left(e.i_material,
                                    7)) as total_qty_order
                                from
                                    tm_opbb a
                                inner join tm_opbb_item b on
                                    (b.id_op = a.id)
                                INNER JOIN tr_customer c on
                                    (c.id = $idcustomer)
                                INNER JOIN tr_area d on
                                    (d.id = c.id_area)
                                inner join tr_material e on
                                    b.i_material = e.i_material and a.id_company = e.id_company
                                inner join tr_supplier f on
                                    f.i_supplier = a.i_supplier and f.id_company = a.id_company
                                where
                                    a.i_status = '6'
                                    and f.id = '$key->id_customer_from' $and
                                order by
                                    a.i_op,
                                    e.i_material asc
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = COALESCE(x.i_material_supplier, x.i_product) AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id),
                            LATERAL (
                                SELECT CASE
                                    WHEN a.id IS NOT NULL THEN trim(TRAILING '00' FROM (round(x.n_order / count(a.id) OVER (PARTITION BY x.i_op, a.id_company, a.i_product_base), 2))::TEXT)::NUMERIC
                                    ELSE 0
                                END AS n_order_warna
                            ) l1
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                }
            }
        }
    }

    public function get_master_promo()
    {
        return $this->db->query("SELECT id_promo, i_promo_code, e_promo_name FROM tm_promo WHERE id_company = $this->id_company AND f_status = FALSE AND current_date BETWEEN d_promo_start AND d_promo_finish ;");
    }

    public function cekspb($iopref, $idcustomer)
    {
        return $this->db->query("select i_referensi from tm_spb where i_referensi = '$iopref' and i_promo is not null and id_customer = $idcustomer and id_company = $this->company and i_status in ('1','2','3', '6')", FALSE);
    }

    public function refresh_ulang($id)
    {
        $sql = "DELETE FROM tm_menu_approve WHERE i_document = $id AND e_database = 'tm_spb'";
        $this->db->query($sql);

        $this->db->query("UPDATE tm_spb SET i_status = '1', e_approve = NULL, d_approve = NULL, i_approve_urutan = 1 WHERE id = '$id';");
    }

    public function get_i_op_all($periode, $idcustomer, $current_i_op=[])
    {
        $periode = "'" . join("','", $periode) . "'";
        $sql = <<<SQL
            SELECT DISTINCT i_referensi
            FROM tm_spb
            WHERE id_company = $this->id_company
            AND id_customer = $idcustomer
            AND to_char(d_document, 'YYYYMM') IN ($periode)
            AND i_status IN ('1','2','3','6')
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $all_i_op = [];
            foreach ($query->result() as $row) {
                $all_i_op[] = $row->i_referensi;
            }

            if (!empty($current_i_op)) {
                $all_i_op = array_merge($all_i_op, $current_i_op);
            }
            return $all_i_op;
        }
        return [];
    }

    /** ambil semua data OP lain sesuai customer terpilih untuk estimasi pembuata OB
     * $params = array of array
     */
    public function datadetail_pending($idcustomer, $iop, $dfrom, $dto, $params=[])
    {
        $i_periode_mutasi = date('Ym');
        $dfrom_mutasi = date('Y-m-01');
        $dto_mutasi = date('Y-m-t');

        /** konversi array ke text string */
        $param_periode = '';
        $param_i_op = '';
        $param_i_product = '';
        if (@$params['periode']) {
            $param_periode = "'" . join("','", $params['periode']) . "'";
        }
        if (@$params['i_op']) {
            $param_i_op = "'" . join("','", $params['i_op']) . "'";
        }
        if (@$params['i_product']) {
            $param_i_product = "'" . join("','", $params['i_product']) . "'";
        }

        $and = "AND a.i_op IN (" . $iop . ")";
        $query = $this->db->query("SELECT * FROM tr_customer_transfer WHERE id_customer = $idcustomer and f_jasa = 'f'", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                if ($key->type_database == 'erp_distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_po_id AS i_op, a.d_po AS d_op, b.e_remark, d.i_area_id AS i_area, LEFT(c.i_product_id, 7) AS i_product, b.n_order, $idcustomer AS id_customer,
                                    sum (n_order) over(PARTITION BY LEFT(c.i_product_id, 7)) AS total_qty_order
                                FROM tm_po a
                                INNER JOIN tm_po_item b ON (b.i_po = a.i_po)
                                INNER JOIN tr_product c ON (c.i_product = b.i_product)
                                INNER JOIN tr_area d ON (d.i_area = a.i_area)
                                WHERE a.f_po_cancel = 'f'
                                    AND a.i_supplier = '$key->id_customer_from'
                                    AND a.i_po_id NOT IN ($param_i_op)
                                    AND to_char(a.d_po, 'YYYYMM') IN ($param_periode)
                                    AND LEFT(c.i_product_id, 7) IN ($param_i_product)
                                ORDER BY a.i_po, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order integer
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                }elseif ($key->type_database == 'distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, b.i_product AS i_product, b.n_order, $idcustomer AS id_customer,
                                    sum (n_order) over(PARTITION BY LEFT(b.i_product, 7)) AS total_qty_order
                                FROM tm_op a INNER JOIN tm_op_item b ON (b.i_op = a.i_op)
                                WHERE a.f_op_cancel = 'f' AND a.i_supplier = '$key->id_customer_from'
                                    AND a.i_op NOT IN ($param_i_op)
                                    AND to_char(a.d_op, 'YYYYMM') IN ($param_periode)
                                    AND b.i_product IN ($param_i_product)
                                ORDER BY a.i_op, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(14), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order integer
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                } elseif ($key->type_database == 'unit') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, LEFT(b.i_product,7) AS i_product, sum(b.n_order) n_order, $idcustomer AS id_customer,
                                    sum (n_order) /* over(PARTITION BY LEFT(b.i_product, 7)) */ AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op AND a.i_company = b.i_company)
                                WHERE a.f_op_cancel = 'f' AND a.i_company = '$key->id_company_from' AND a.i_supplier_id = '$key->id_customer_from'
                                    AND a.i_op NOT IN ($param_i_op)
                                    AND to_char(a.d_op, 'YYYYMM') IN ($param_periode)
                                    AND LEFT(b.i_product,7) IN ($param_i_product)
                                group by 1,2,3,4,5
                                ORDER BY a.i_op, 5 ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(14), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order integer
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                } elseif ($key->type_database == 'produksi_jadul') {
                    $and = "AND a.i_no_op IN (" . $iop . ")";
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_no_op, a.d_op, a.e_keterangan, c.kota, d.i_kode_brg AS i_product, b.n_qty, $idcustomer AS id_customer,
                                    sum (n_qty) over(PARTITION BY LEFT(d.i_kode_brg, 7)) AS total_qty_order
                                FROM tm_op_pp a INNER JOIN tm_op_pp_detail b ON (b.i_op = a.i_id) inner join tr_supplier_pemb c on c.id = a.i_supplier inner join tr_barang d on d.i_id = b.i_brg
                                WHERE a.f_status_aktif = 't' AND c.kode_supplier = '$key->id_customer_from'
                                    AND a.i_no_op NOT IN ($param_i_op)
                                    AND to_char(a.d_op, 'YYYYMM') IN ($param_periode)
                                    AND d.i_kode_brg IN ($param_i_product)
                                ORDER BY a.i_no_op, b.i_kode_brg ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id)
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                } else if ($key->type_database == 'produksi') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            /*CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,*/
                            l1.n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                select
                                    a.i_op,
                                    a.d_op,
                                    a.e_remark as e_op_remark,
                                    d.i_area as i_area,
                                    e.i_material as i_product,
                                    b.i_material_supplier AS i_material_supplier,
                                    b.n_quantity as n_order,
                                    $idcustomer as id_customer,
                                    sum (n_quantity) over(partition by left(e.i_material,
                                    7)) as total_qty_order
                                from
                                    tm_opbb a
                                inner join tm_opbb_item b on
                                    (b.id_op = a.id)
                                INNER JOIN tr_customer c on
                                    (c.id = $idcustomer)
                                INNER JOIN tr_area d on
                                    (d.id = c.id_area)
                                inner join tr_material e on
                                    b.i_material = e.i_material and a.id_company = e.id_company
                                inner join tr_supplier f on
                                    f.i_supplier = a.i_supplier and f.id_company = a.id_company
                                where
                                    a.i_status = '6'
                                    and f.id = '$key->id_customer_from'
                                    AND a.i_op NOT IN ($param_i_op)
                                    AND to_char(a.d_op, 'YYYYMM') IN ($param_periode)
                                    AND e.i_material IN ($param_i_product)
                                order by
                                    a.i_op,
                                    e.i_material asc
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = COALESCE(x.i_material_supplier, x.i_product) AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            -- left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                            LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                            LEFT JOIN (SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') GROUP BY 1,2) f ON (f.id_product_base = a.id AND a.id_company = f.id_company)
                            LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                            left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id),
                            LATERAL (
                                SELECT CASE
                                    WHEN a.id IS NOT NULL THEN trim(TRAILING '00' FROM (round(x.n_order / count(a.id) OVER (PARTITION BY x.i_op, a.id_company, a.i_product_base), 2))::TEXT)::NUMERIC
                                    ELSE 0
                                END AS n_order_warna
                            ) l1
                            where a.i_product_base not in (select c.i_product_base from tm_spb_item a
                                inner join tm_spb b on b.id = a.id_document
                                inner join tr_product_base c on c.id = a.id_product
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer' and i_referensi IN ($iop) and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                }
            }
        }
    }

}
/* End of file Mmaster.php */
