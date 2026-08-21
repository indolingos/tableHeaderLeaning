<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    private $symbols = '!@#$%^&*()_+-={}[]:;<>?,./\|~';

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        /* if ($dfrom != '' && $dto != '') {
            $and = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and = "";
        }
        $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_spb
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

        /* $area_cover = " AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')"; */
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                0 AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_customer,
                i_customer||' ~ '||b.e_customer_name as e_customer_name,
                e_area,
                e_sales,
                v_customer_discount,
                n_customer_toplength,
                v_plafon,
                a.i_referensi,
                a.e_jenis_spb,
                case when a.f_spb_stockdaerah = true then 'Cabang' else 'Pusat' end as f_spb_stockdaerah,
                a.v_netto,
                e_remark,
                j.i_document AS i_sj,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                a.i_status,
                b.id_area as i_area,
                b.i_supplier_group,
                b.i_level as i_levelcompany,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                a.n_print,
                a.d_check,
                a.n_rollback,
                b.d_approve as d_approve_customer
            FROM
                tm_spb a
            INNER JOIN tr_customer b ON
                (a.id_customer = b.id)
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            INNER JOIN tr_salesman ss ON (ss.id = a.id_salesman)
            INNER JOIN tr_area aa ON (aa.id = a.id_area)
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
            LEFT JOIN (
                SELECT DISTINCT b.id_document_reff, coalesce(a.i_document_new,a.i_document) AS i_document
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON b.id_document = a.id
                WHERE a.id_company = $this->id_company AND a.i_status IN ('1','2','3','6')
            ) j ON j.id_document_reff = a.id
            WHERE
                a.i_status <> '5'
                AND a.f_customer_new = 't'
                AND a.id_company = $this->company 
                AND a.i_promo ISNULL
                AND d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
                AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')
            ORDER BY CASE WHEN a.i_status='2' THEN 0 ELSE 1 END,
                a.id desc
        ", FALSE);

        $datatables->edit('v_plafon', function ($data) {
            return '<span>' . number_format($data['v_plafon']) . '</span>';
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if (($data['d_approve_customer'] == null || $data['d_approve_customer'] == null) && $i_status == '1') {
                return '<span class="label label-primary label-rouded">Waiting for Approve Customer</span>';
            }

            if (($data['d_check'] == null || $data['d_check'] == null) && $i_status == '1') {
                return '<span class="label label-primary label-rouded">Waiting for Checking SPB</span>';
            }

            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_netto', function ($data) {
            return "Rp. " . number_format($data['v_netto']);
        });

        $datatables->edit('d_check', function ($data) {
            $text = '';
            if ($data['d_check'] != '') {
                $text = "Sudah di Cek Tanggal " . formatYmd($data['d_check']);
            }
            return $text;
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

        $datatables->edit('n_rollback', function ($data) {
            if ($data['n_rollback'] == '0') {
                $n_rollback = 'Belum';
                $label_color = 'success';
            } else {
                $n_rollback = $data['n_rollback'] . ' x';
                $label_color = 'warning';
            }
            return '<span class="label label-' . $label_color . ' label-rouded">' . $n_rollback . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $idcustomer = trim($data['id_customer']);
            $ddocument = $data['d_document'];
            $dcheck = $data['d_check'];
            $d_approve_customer = $data['d_approve_customer'];
            $i_menu = $data['i_menu'];
            $i_area = $data['i_area'];
            $i_supplier_group = $data['i_supplier_group'];
            $i_levelcompany = $data['i_levelcompany'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $jenis = $data['e_jenis_spb'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing = $data['id_closing'];
            $i_sj = $data['i_sj'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$jenis/$idcustomer/$i_area/$i_supplier_group/$i_levelcompany/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' class='web' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$jenis/$idcustomer/$i_area/$i_supplier_group/$i_levelcompany/web/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                        /* $data .= "<a href=\"#\" title='Edit' class='mobile' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$jenis/$idcustomer/$i_area/$i_supplier_group/$i_levelcompany/mobile/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>"; */
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->level && $i_departement == $this->departement) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$jenis/$idcustomer/$i_area/$i_supplier_group/$i_levelcompany/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '1' && $dcheck == '' && $d_approve_customer != null) {
                    if (('8' == $this->level && '5' == $this->departement) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Cek SPB' onclick='show(\"$folder/cform/check_spb/$id/$dfrom/$dto/$jenis/$idcustomer/$i_area/$i_supplier_group/$i_levelcompany/\",\"#main\"); return false;'><i class='ti-check text-success fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '1' && $dcheck == null && $d_approve_customer == null && ($this->departement == $i_departement || $this->departement == '1')) {
                    // $data .= "<a href=\"#\" title='Approve Pelanggan' onclick='statusChange(\"$idcustomer\",\"$folder\",\"1\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    $data .= "<a href=\"#\" title='Approve Customer' onclick='show(\"$folder/cform/approval_customer/$id/$dfrom/$dto/$jenis/$idcustomer/$i_area/$i_supplier_group/$i_levelcompany/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                }


                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }

                if (check_role($i_menu, 8)  && ($i_status == '6') && $i_sj == '') {
                    $data .= "<a href=\"#\" title='Reset Status' onclick='refresh_ulang(\"" . encrypt_url($id) . "\"); return false;'><i class='ti-reload mr-3 text-info fa-lg'></i></a>";
                }
            }
            if (check_role($i_menu, 5)) {
                /* if ($i_status == '6') { */
                if ($i_status != '5' && $i_status != '1' && $i_status != '9' && $i_status != '3') {
                    $data .= "<a href=\"#\" title='Print SPB' onclick='cetak(\"$id\",\"$ddocument\",\"$idcustomer\",\"$jenis\",\"$i_area\",\"$i_supplier_group\",\"$i_levelcompany\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_customer');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('i_area');
        $datatables->hide('i_supplier_group');
        $datatables->hide('i_levelcompany');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('id_closing');
        $datatables->hide('d_approve_customer');
        return $datatables->generate();
    }

    public function get_periode_kunjungan()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_kode, 
                initcap(e_name) AS e_name ,
                n_hari
            FROM 
                tr_periode_kunjungan a
            WHERE 
                f_status = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_status_customer()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_status, 
                initcap(e_status_name) AS e_status_name
            FROM 
                tr_status_customer a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    public function get_agama()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_agama, 
                initcap(e_agama_name) AS e_agama_name
            FROM 
                tr_agama a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    public function get_accessible_by()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_access, 
                initcap(e_access_name) AS e_access_name
            FROM 
                tr_accessible_by a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    public function get_customer_status()
    {
        return $this->db->query("SELECT 
                id , i_customer_status , e_customer_status_name 
            FROM 
                tr_customer_status tsg 
            WHERE id_company = '$this->id_company' and f_status = true
                and f_status_awal = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_payment()
    {
        return $this->db->query("SELECT 
                id , i_pola_pembayaran , e_pola_pembayaran_name 
            FROM 
                tr_pola_pembayaran tsg 
            WHERE f_status = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_status_pernikahan()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_status, 
                initcap(e_status_name) AS e_status_name
            FROM 
                tr_status_pernikahan a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    /** Get provinsi */
    public function get_provinsi($cari)
    {
        return $this->db->query("SELECT 
                a.id, 
                i_kode_id, 
                initcap(e_provinsi) AS e_provinsi_name  
            FROM 
                tr_provinsi a
            WHERE 
                (e_provinsi ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_kota($cari, $i_provinsi)
    {
        return $this->db->query("SELECT 
                DISTINCT
                a.id, 
                i_kode_id, 
                initcap(e_kota) AS e_kota_name  
            FROM 
                tr_kota a
            WHERE 
                (e_kota ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
                AND id_provinsi = '$i_provinsi'
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_kecamatan($cari, $i_provinsi, $i_kota)
    {
        return $this->db->query("SELECT 
                DISTINCT
                a.id, 
                i_kode_id, 
                initcap(e_kecamatan) AS e_kecamatan_name  
            FROM 
                tr_kecamatan a
            WHERE 
                (e_kecamatan ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
                AND id_provinsi = '$i_provinsi'
                AND id_kota = '$i_kota'
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_kelurahan($cari, $i_provinsi, $i_city, $i_region)
    {
        return $this->db->query("SELECT 
                DISTINCT
                a.id, 
                i_kode_id, 
                initcap(e_kelurahan) AS e_kelurahan_name  
            FROM 
                tr_kelurahan a
            WHERE 
                (e_kelurahan ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
                AND id_provinsi = '$i_provinsi'
                AND id_kota = '$i_city'
                AND id_kecamatan = '$i_region'
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_pro_kot_kec_kel($provinsi, $kota, $kecamatan, $kelurahan)
    {
        $where_kec = '';
        $select = "DISTINCT a.id_kota, c.e_kota, c.i_kode_id as i_kota_id, a.id_provinsi, d.e_provinsi, d.i_kode_id as i_provinsi_id";
        if ($kecamatan != '') {
            $select = "a.*, b.e_kecamatan, b.i_kode_id as i_kecamatan_id, c.e_kota, c.i_kode_id as i_kota_id, d.e_provinsi, d.i_kode_id as i_provinsi_id";
            $where_kec = "AND REGEXP_REPLACE(upper(b.e_kecamatan), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$kecamatan%'), '\s', '', 'g')";
        }
        $where_kel = '';
        if ($kelurahan != '') {
            $select = "a.*, b.e_kecamatan, b.i_kode_id as i_kecamatan_id, c.e_kota, c.i_kode_id as i_kota_id, d.e_provinsi, d.i_kode_id as i_provinsi_id";
            $where_kel = "AND REGEXP_REPLACE(upper(a.e_kelurahan), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$kelurahan%'), '\s', '', 'g')";
        }
        $where_prov = '';
        if ($provinsi != '') {
            $where_kel = "AND REGEXP_REPLACE(upper(d.e_provinsi), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$provinsi%'), '\s', '', 'g')";
        }
        return $this->db->query(
            "select $select from tr_kelurahan a
            inner join tr_kecamatan b on b.id = a.id_kecamatan
            inner join tr_kota c on c.id = b.id_kota and c.id = a.id_kota
            inner join tr_provinsi d on d.id = c.id_provinsi and d.id = b.id_provinsi and d.id = a.id_provinsi
            where REGEXP_REPLACE(upper(c.e_kota), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$kota%'), '\s', '', 'g') $where_prov $where_kec $where_kel",
            FALSE
        );
    }

    /* NEW RUNNING NUMBER CUSTOMER */
    public function running_number_customer($id_area)
    {
        $generateA01ZZZ =
            "WITH single_chars AS (
            SELECT chr(i) as char1, chr(i) || LPAD(c::text,2,'0') AS char
            FROM generate_series(ascii('A'), ascii('Z')) AS i
            cross join generate_series(1, 99) as c
        ),
        double_chars AS (
            with double_char as (
            select distinct c1.char1 || c2.char1 as char
            FROM single_chars c1, single_chars c2
            )
            select char || c.text as char from double_char
            cross join generate_series(1, 9) as c
            order by 1
        ),
        triple_chars AS (
                with single_char as (
                    SELECT chr(i) AS char1
                    FROM generate_series(ascii('A'), ascii('Z')) AS i
                )
            SELECT c1.char1 || c2.char1 || c3.char1 AS char
            FROM single_char c1, single_char c2, single_char c3
        )
        SELECT char FROM single_chars
        UNION ALL
        SELECT char FROM double_chars
        UNION ALL
        SELECT char FROM triple_chars";

        $i_area = $this->db->query("SELECT i_area i_area FROM tr_area WHERE id = '$id_area' and f_status = 't'")->row()->i_area;
        $query = $this->db->query(
            "WITH generate_chars AS (
                $generateA01ZZZ
            ),
            generate_series_with_padding AS (
                SELECT LPAD(i::TEXT, 3, '0') AS char
                FROM generate_series(1, 999) AS i
            ),
            all_combinations AS (
                SELECT char FROM generate_series_with_padding
                UNION ALL
                SELECT char FROM generate_chars
            ),
            excluded_values AS (
                with NumericIDs AS (
                    SELECT LEFT(i_customer, 2) AS kode_area, RIGHT(i_customer, 3)::INT AS id
                    FROM tr_customer
                    WHERE RIGHT(i_customer, 3) ~ '^[0-9]+$' AND id_company = '$this->id_company' AND id_area = '$id_area' /* and f_status = 't' */
                    ORDER BY id
                ),
                AlphanumericIDs AS (
                    SELECT LEFT(i_customer, 2) AS kode_area,
                        SUBSTRING(RIGHT(i_customer, 3) FROM '^[A-Z]*') AS prefix,
                        CAST(SUBSTRING(RIGHT(i_customer, 3) FROM '[0-9]+$') AS INTEGER) AS num
                    FROM tr_customer
                    WHERE (
                                (RIGHT(i_customer, 3) ~ '^[A-Z]+[0-9]+$') or 
                                (RIGHT(i_customer, 3) ~ '^[A-Z]+$')
                            ) AND id_company = '$this->id_company' AND id_area = '$id_area' /* and f_status = 't' */
                )
                select LPAD(id::text, 3, '0') as char from NumericIDs
                union all
                select prefix || case when num is not null then case when length(prefix) < 2 then LPAD(num::text, 2, '0') else num::text end else '' end as char from AlphanumericIDs
                order by char
            )
            SELECT min(char) as i_customer
            FROM all_combinations
            WHERE char NOT IN (SELECT char FROM excluded_values)
            ORDER BY i_customer;",
            FALSE
        );

        if ($query->num_rows() > 0) {
            $number = $query->row()->i_customer;
            $nomor = $i_area . $number;
            return $nomor;
        } else {
            return false;
        }
    }

    public function get_group()
    {
        $idcompany  = $this->session->userdata('id_company');
        /* return $this->db->query("SELECT * FROM tr_supplier_group WHERE id_company = '$idcompany' AND e_supplier_group_name IN (SELECT e_supplier_group_name FROM tr_supplier_group WHERE e_supplier_group_name ilike '%Customer%' or e_supplier_group_name ilike '%Toko%' or e_supplier_group_name ilike '%Distributor%')", FALSE)->result(); */
        return $this->db->query("SELECT * FROM tr_supplier_group WHERE id_company = '$idcompany' AND f_status = TRUE AND f_status_cari = TRUE", FALSE)->result();
    }

    public function get_type_industry()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_type_industry');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function get_level_company()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_level_perusahaan');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function get_brand_barang()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_brand');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function getpusat($isuppliergroup, $ilevelcompany)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT 
                                    i_customer as i_kepala_pusat, 
                                    e_customer_name as e_pusat, 
                                    i_level as level
                                FROM 
                                    tr_customer 
                                WHERE 
                                    f_status = 't'
                                    AND i_supplier_group = '$isuppliergroup'
                                    AND i_level = 'PLV00'
                                    AND id_company = '$idcompany'
                                ", FALSE);
    }

    public function getcity($iarea)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT 
                                    id,
                                    i_city,
                                    e_city_name
                                FROM 
                                    tr_city 
                                WHERE 
                                    f_status = 't'
                                AND     
                                    id_area = '$iarea'
                                ORDER BY 
                                    e_city_name
                                ", FALSE);
    }

    public function harga()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                    SELECT
                                       id,
                                       i_harga,
                                       e_harga 
                                    FROM
                                       tr_harga_kode 
                                    WHERE
                                       id_company = '$idcompany' AND f_status = 't'
                                    ORDER BY
                                       e_harga

                                ", FALSE)->result();
    }

    public function bank()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT i_bank, e_bank_name FROM tr_bank WHERE f_status = 't' ORDER BY e_bank_name", FALSE)->result();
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

    public function runningnumber($thbl, $tahun, $iarea, $idcustomer)
    {
        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, null, $iarea);
        }
        // $kode = 'SPB';
        // if ($idcustomer != '' || $idcustomer != null) {
        //     $query = $this->db->query("SELECT e_doc_penjualan 
        //     FROM tr_supplier_group WHERE i_supplier_group IN (
        //         SELECT i_supplier_group FROM tr_customer WHERE id_company = '$this->id_company' AND e_customer_name = '$idcustomer')
        //     AND id_company = '$this->id_company'");
        //     if ($query->num_rows() > 0) {
        //         $kode = $query->row()->e_doc_penjualan;
        //     }
        // }
        // if (strlen($kode) == 4) {
        //     $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max 
        //         FROM tm_spb
        //         WHERE to_char (d_document, 'yymm') = '$thbl'
        //         AND i_status <> '5'
        //         -- AND i_bagian = '$ibagian'
        //         AND id_company = '$this->id_company'
        //         AND i_document ILIKE '$kode%'
        //     ", false);
        // } elseif (strlen($kode) == 3) {
        //     $sql = $this->db->query("SELECT max(substring(i_document, 10, 6)) AS max
        //         FROM tm_spb
        //         WHERE to_char (d_document, 'yymm') = '$thbl'
        //         AND i_status <> '5'
        //         -- AND i_bagian = '$ibagian'
        //         AND id_company = '$this->id_company'
        //         AND i_document ILIKE '$kode%'
        //     ", false);
        // } elseif (strlen($kode) == 2) {
        //     $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max 
        //         FROM tm_spb
        //         WHERE to_char (d_document, 'yymm') = '$thbl'
        //         AND i_status <> '5'
        //         -- AND i_bagian = '$ibagian'
        //         AND id_company = '$this->id_company'
        //         AND i_document ILIKE '$kode%'
        //     ", false);
        // }
        // if ($sql->num_rows() > 0) {
        //     foreach ($sql->result() as $row) {
        //         $no = $row->max;
        //     }
        //     $number = $no + 1;
        //     settype($number, "string");
        //     $n = strlen($number);
        //     while ($n < 6) {
        //         $number = "0" . $number;
        //         $n = strlen($number);
        //     }
        //     $number = $kode . "-" . $thbl . "-" . $number;
        //     return $number;
        // } else {
        //     $number = "000001";
        //     $nomer = $kode . "-" . $thbl . "-" . $number;
        //     return $nomer;
        // }
    }

    public function runningnumber_salesforce($thbl, $tahun, $ibagian, $idcustomer, $id_company)
    {
        $kode = 'SPB';
        if ($idcustomer != '' || $idcustomer != null) {
            $query = $this->db->query("SELECT coalesce(e_doc_penjualan,'SPB') as e_doc_penjualan
            FROM produksi.tr_supplier_group WHERE i_supplier_group IN (
                SELECT i_supplier_group FROM produksi.tr_customer WHERE id_company = '$id_company' AND id = $idcustomer)
            AND id_company = '$id_company'");
            if ($query->num_rows() > 0) {
                $kode = $query->row()->e_doc_penjualan;
            }
        }
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max 
                FROM produksi.tm_spb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql = $this->db->query("SELECT max(substring(i_document, 10, 6)) AS max 
                FROM produksi.tm_spb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND id_company = '$id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max 
                FROM produksi.tm_spb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$id_company'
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
        }
    }

    public function runningnumber_20220622($thbl, $tahun, $ibagian, $idcustomer)
    {
        $cek = $this->db->query("SELECT 
                substring(i_document, 1, 3) AS kode
            FROM tm_spb
            WHERE 
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SPB';
        }
        $query = $this->db->query("SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_spb
            WHERE 
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND substring(i_document, 1, 3) = '$kode'
                AND substring(i_document, 5, 2) = substring('$thbl',1,2)
                AND to_char (d_document, 'yyyy') >= '$tahun'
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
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

    /*----------  CARI PELANGGAN  ----------*/

    public function customer($cari, $iarea)
    {
        return $this->db->query("
            SELECT a.id, i_customer, e_customer_name FROM tr_customer a
            INNER JOIN tr_type_industry b on (b.i_type_industry = a.i_type_industry AND a.id_company = b.id_company)
            where a.id_company = $this->company AND (i_customer ILIKE '%$cari%' OR e_customer_name ILIKE '%$cari%')
            AND a.f_status = 't' and a.id_area  = '$iarea'
            ORDER by e_customer_name
            ", FALSE);
    }

    /*----------  CARI SALESMAN  ----------*/

    public function salesman($cari/* , $icustomer */)
    {
        return $this->db->query("
            select distinct b.id, b.i_sales , b.e_sales
            from tr_salesman b
            LEFT JOIN public.tm_user_salesman c on c.id_salesman = b.id
            LEFT JOIN public.tm_user d on d.username = c.username
            where (b.e_sales ilike '%$cari%' or b.i_sales ilike '%$cari%') AND b.id_company = $this->company and b.f_status = 't'
            order by 2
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
                e_customer_name, (select id from tr_salesman where id_company = '$this->id_company' and e_sales ilike '%office%' limit 1) as id_sales
            FROM
                tr_customer a
            INNER JOIN tr_harga_kode b ON
                (b.id = a.id_harga_kode)
            WHERE
                a.id = $idcustomer
            ", FALSE);
    }

    /*----------  DATA MASTER AREA  ----------*/
    public function area()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT id as id_area, i_area, e_area FROM tr_area WHERE $idcompany = any(id_company) AND f_status = TRUE ORDER BY e_area", FALSE)->result();
    }

    /*----------  DATA MASTER SALESMAN  ----------*/

    public function sales_session($e_name)
    {
        $username  = $this->session->userdata('username');
        return $this->db->query("
            SELECT DISTINCT
                a.id,
                a.i_sales,
                a.e_sales,
                c.e_name
            FROM
                tr_salesman a
            LEFT JOIN 
                public.tm_user_salesman b on b.id_salesman = a.id
            LEFT JOIN
                public.tm_user c on c.username = b.username
            WHERE
                a.f_status = 't' AND b.username = '$username' and lower(a.e_sales) = lower('$e_name') 
            ORDER BY
                i_sales
        ", FALSE);
    }

    public function sales()
    {
        $username  = $this->session->userdata('username');
        return $this->db->query("
            SELECT DISTINCT
                a.id,
                a.i_sales,
                a.e_sales,
                c.e_name
            FROM
                tr_salesman a
            LEFT JOIN 
                public.tm_user_salesman b on b.id_salesman = a.id
            LEFT JOIN
                public.tm_user c on c.username = b.username
            WHERE
                a.f_status = 't'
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

    /*----------  BACA BARANG JADI  ----------*/

    public function product($cari, $ikategori, $ijenis, $ibagian, $idharga, $id_jenis_barang_keluar, $id_brand)
    {
        $filter_brand = "";
        if ($id_brand) {
            $id_brand = to_pg_array($id_brand);
            $filter_brand = " AND br.id IN ($id_brand) ";
        }
        $kategori = "";
        $jenis = "";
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
                e_product_basename || ' - '|| e_color_name || ' ' || s.e_remark AS e_product_basename
            FROM
                tr_product_base a
            INNER JOIN tr_harga_jualbrgjd b ON 
                (a.id = id_product_base 
                AND a.id_company = b.id_company AND id_harga_kode = '$idharga' AND id_jenis_barang_keluar = '$id_jenis_barang_keluar')
            INNER JOIN tr_color c ON
                (c.id_company = a.id_company AND a.i_color = c.i_color)
            INNER JOIN tr_brand br on (br.i_brand = a.i_brand and br.id_company = a.id_company)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$cari%' 
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = $this->company
                AND a.f_jual = 't'
                $filter_brand
                /* $kategori
                $jenis */
            ORDER BY
                i_product_base
        ", FALSE);
    }

    /*----------  GET DETAIL BARANG JADI  ----------*/

    public function getproduct($idproduct, $idharga, $ddocument, $idcustomer, $id_jenis_barang_keluar)
    {
        $dberlaku = date('Y-m-d', strtotime($ddocument));
        $dakhir = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        $periode = date('Ym', strtotime($ddocument));

        return $this->db->query("
            SELECT
                x.*,
                9999 AS fc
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
                    '$idcustomer' AS id_customer,
                    '$periode' AS periode
                FROM
                    tr_product_base a
                INNER JOIN tr_harga_jualbrgjd b ON
                    (a.id = id_product_base
                    AND a.id_company = b.id_company)
                WHERE
                    a.id_company = $this->company
                    AND a.id = '$idproduct'
                    AND id_harga_kode = '$idharga'
                    AND id_jenis_barang_keluar = '$id_jenis_barang_keluar' ) AS x
            WHERE
                x.d_berlaku <= '$dberlaku'
                AND x.d_akhir >= '$dberlaku'
            ", FALSE);
    }

    public function getproductselaras($idproduct, $idharga, $ddocument, $idcustomer, $id_jenis_barang_keluar)
    {
        $dberlaku = date('Y-m-d', strtotime($ddocument));
        $dakhir = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        $periode = date('Ym', strtotime($ddocument));

        $i_product = $this->db->query("SELECT i_product_base FROM tr_product_base where id = $idproduct")->row()->i_product_base;

        return $this->db->query("
            SELECT
                x.*,
                9999 AS fc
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
                    '$idcustomer' AS id_customer,
                    '$periode' AS periode
                FROM
                    tr_product_base a
                INNER JOIN tr_harga_jualbrgjd b ON
                    (a.id = id_product_base
                    AND a.id_company = b.id_company)
                WHERE
                    a.id_company = $this->company
                    AND a.i_product_base = '$i_product'
                    AND a.id <> $idproduct
                    AND id_harga_kode = '$idharga'
                    AND id_jenis_barang_keluar = '$id_jenis_barang_keluar' ) AS x
            WHERE
                x.d_berlaku <= '$dberlaku'
                AND x.d_akhir >= '$dberlaku'
            ", FALSE);
    }

    /*----------  RUNNING ID SPBD  ----------*/

    public function runningidcustomer()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tr_customer');
        return $this->db->get()->row()->id + 1;
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_spb');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  NOT RUNNING ID SPBD  ----------*/

    public function notrunningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_spb');
        return $this->db->get()->row()->id;
    }

    public function cek_data($icustomer)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT
                                    a.*,
                                    b.e_type_industry_name,
                                    c.e_level_name,
                                    f.e_supplier_group_name,
                                    a.i_level,
                                    g.e_bank_name
                                FROM
                                    tr_customer a
                                    LEFT JOIN tr_type_industry b 
                                    ON (a.i_type_industry = b.i_type_industry and a.id_company = b.id_company)
                                    LEFT JOIN tr_level_perusahaan c
                                    ON (a.i_level = c.i_level and a.id_company = c.id_company)
                                    LEFT JOIN tr_supplier_group f
                                    ON (a.i_supplier_group = f.i_supplier_group and a.id_company = f.id_company)
                                    LEFT JOIN tr_bank g
                                    ON (a.i_bank = g.i_bank)
                                WHERE 
                                    a.i_customer = '$icustomer'
                                AND 
                                    a.id_company = '$idcompany'
                                ", FALSE);
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insert($id, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar, $id_brand, $id_company_customer, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon)
    {
        $idcompany  = $this->session->userdata('id_company');
        $d_survey = (strlen($d_survey) > 0) ? formatYmd($d_survey) : null;

        $data = array(
            'id'                      => $id,
            'i_customer'              => $icustomer,
            'e_customer_name'         => $ecustomername,
            'e_customer_address'      => $ecustomeraddress,
            'id_city'                 => $ecity,
            'e_customer_postalcode'   => $epostalcode,
            'e_customer_phone'        => $ecustomerphone,
            'e_customer_fax'          => $ecustomerfax,
            'e_customer_contact'      => $ecustomercontact,
            'v_customer_discount'     => $ncustomerdiscount,
            'f_customer_konsinyasi'   => $fkonsinyasi,
            'n_customer_toplength'    => $ncustomertop,
            'f_pkp'                   => $fpkp,
            'i_customer_npwp'         => $icustomernpwp,
            'e_customer_npwp'         => $ecustomernpwpname,
            'i_customer_npwp_address' => $icustomerpwpaddress,
            'i_bank'                  => $ibank,
            'i_no_rekening'           => $inorekening,
            'e_nama_rekening'         => $enamarekening,
            'i_supplier_group'        => $igroup,
            'i_type_industry'         => $itypeindustry,
            'i_level'                 => $ilevelcompany,
            'i_kepala_pusat'          => $ikepalapusat,
            'id_company'              => $idcompany,
            'id_area'                 => $iarea,
            'v_customer_discount2'    => $ncustomerdiscount2,
            'v_customer_discount3'    => $ncustomerdiscount3,
            'id_harga_kode'           => ($iharga != '') ? $iharga : null,
            'd_entry'                 => current_datetime(),
            'e_shipping_address'      => $e_shipping_address,
            'e_billing_address'       => $e_billing_address,
            'f_customer_new'          => true,
            'f_meterai'               => $f_meterai,
            'i_nik'                   => $i_nik,
            'e_nik_name'              => $e_nik_name,
            'e_nik_alamat'            => $e_nik_alamat,
            'd_join'                  => date('Y-m-d'),
            'd_survey'                => $d_survey,
            'id_customer_idtku'       => $id_customer_idtku,
            'n_top_print'             => $n_top_print,
            'id_brand'    => $id_brand,
            'id_company_customer' => null,
            'id_periode_kunjungan' => ($iperiodekunjungan != '') ? $iperiodekunjungan : null,
            'id_provinsi' => $iprovinsi,
            'id_kota' => $ikota,
            'id_kecamatan' => $ikecamatan,
            'id_kelurahan' => $ikelurahan,
            'i_latitude' => $ilatitude,
            'i_longitude' => $ilongitude,
            'e_penanda_toko' => $epenandatoko,
            'n_building_m2' => ($nbuildingm2 != '') ? $nbuildingm2 : 0,
            'd_tanggal' => $tanggal,
            'd_start' => $d_start,
            'id_status_customer' => ($istatuscustomer != '') ? $istatuscustomer : null,
            'e_tempat_lahir_owner' => $tempat_lahir_owner,
            'e_tanggal_lahir_owner' => $tanggal_lahir_owner,
            'e_jenis_kelamin_owner' => $e_jenis_kelamin_owner,
            'id_agama' => ($iagama != '') ? $iagama : null,
            'e_email' => $eemail,
            'n_umur' => ($numur != '') ? $numur : 0,
            'e_nama_pasangan_pemilik' => $nama_pasangan_pemilik,
            'e_tempat_lahir_pasangan_owner' => $tempat_lahir_pasangan_owner,
            'd_birth_pasangan_owner' => $d_birth_pasangan_owner,
            'n_umur_pasangan' => ($n_umur_pasangan != '') ? $n_umur_pasangan : 0,
            'e_alamat_rumah' => $e_alamat_rumah,
            'id_accessible_by' => ($i_accessible_by != '') ? $i_accessible_by : null,
            'f_biaya_parkir' => $fbiayaparkir,
            'f_biaya_kuli' => $fbiayakuli,
            'v_plafon' => $plafon,
            'e_pic_name' => $epicname,
            'e_pic_phone' => $epicphone,
            'i_bank2' => $ibank2,
            'i_no_rekening2' => $inorekening2,
            'e_nama_rekening2' => $enamarekening2,
            'i_bank3' => $ibank3,
            'i_no_rekening3' => $inorekening3,
            'e_nama_rekening3' => $enamarekening3,
            'e_kompetitor1' => $ekompetitor1,
            'e_kompetitor2' => $ekompetitor2,
            'e_kompetitor3' => $ekompetitor3,
            'e_ekspedisi_pelanggan' => $eekspedisipelanggan,
            'e_ekspedisi_bayar' => $eekspedisibayar,
            'id_customer_status' => ($istatus != '') ? $istatus : null,
            'id_customer_payment' => ($ipayment != '') ? $ipayment : null,
            'id_status_pernikahan' => ($istatuspernikahan != '') ? $istatuspernikahan : null,
            'f_ppn' => $fppn,
            'f_kontra_bon' => $fkontrabon,
            'f_diskon_fleksibel' => $fdiskonfleksibel,
            'i_kode_group_bayar' => ($i_kode_group_bayar != '') ? $i_kode_group_bayar : null,
            'id_company_customer' => ($id_company_customer != '') ? $id_company_customer : null,
            'f_hidden'          => 't',
            'f_status'          => 'f',
        );

        $this->db->insert('tr_customer', $data);
    }

    public function update($id, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar, $id_brand, $id_company_customer, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon)
    {
        $idcompany  = $this->session->userdata('id_company');

        $d_survey = (strlen($d_survey) > 0) ? formatYmd($d_survey) : null;
        $data = array(
            'e_customer_name'         => $ecustomername,
            'e_customer_address'      => $ecustomeraddress,
            'id_city'                 => $ecity,
            'e_customer_postalcode'   => $epostalcode,
            'e_customer_phone'        => $ecustomerphone,
            'e_customer_fax'          => $ecustomerfax,
            'e_customer_contact'      => $ecustomercontact,
            'v_customer_discount'     => $ncustomerdiscount,
            'f_customer_konsinyasi'   => $fkonsinyasi,
            'n_customer_toplength'    => $ncustomertop,
            'f_pkp'                   => $fpkp,
            'i_customer_npwp'         => $icustomernpwp,
            'e_customer_npwp'         => $ecustomernpwpname,
            'i_customer_npwp_address' => $icustomerpwpaddress,
            'i_bank'                  => $ibank,
            'i_no_rekening'           => $inorekening,
            'e_nama_rekening'         => $enamarekening,
            'i_supplier_group'        => $igroup,
            'i_type_industry'         => $itypeindustry,
            'i_level'                 => $ilevelcompany,
            'i_kepala_pusat'          => $ikepalapusat,
            'id_company'              => $idcompany,
            'id_area'                 => $iarea,
            'v_customer_discount2'    => $ncustomerdiscount2,
            'v_customer_discount3'    => $ncustomerdiscount3,
            'id_harga_kode'           => ($iharga != '') ? $iharga : null,
            'd_entry'                 => current_datetime(),
            'e_shipping_address'      => $e_shipping_address,
            'e_billing_address'       => $e_billing_address,
            'f_customer_new'          => true,
            'f_meterai'               => $f_meterai,
            'i_nik'                   => $i_nik,
            'e_nik_name'              => $e_nik_name,
            'e_nik_alamat'            => $e_nik_alamat,
            'd_join'                  => date('Y-m-d'),
            'd_survey'                => $d_survey,
            'id_customer_idtku'       => $id_customer_idtku,
            'n_top_print'             => $n_top_print,
            'id_brand'    => $id_brand,
            'id_company_customer' => null,
            'id_periode_kunjungan' => ($iperiodekunjungan != '') ? $iperiodekunjungan : null,
            'id_provinsi' => $iprovinsi,
            'id_kota' => $ikota,
            'id_kecamatan' => $ikecamatan,
            'id_kelurahan' => $ikelurahan,
            'i_latitude' => $ilatitude,
            'i_longitude' => $ilongitude,
            'e_penanda_toko' => $epenandatoko,
            'n_building_m2' => ($nbuildingm2 != '') ? $nbuildingm2 : 0,
            'd_tanggal' => $tanggal,
            'd_start' => $d_start,
            'id_status_customer' => ($istatuscustomer != '') ? $istatuscustomer : null,
            'e_tempat_lahir_owner' => $tempat_lahir_owner,
            'e_tanggal_lahir_owner' => $tanggal_lahir_owner,
            'e_jenis_kelamin_owner' => $e_jenis_kelamin_owner,
            'id_agama' => ($iagama != '') ? $iagama : null,
            'e_email' => $eemail,
            'n_umur' => ($numur != '') ? $numur : 0,
            'e_nama_pasangan_pemilik' => $nama_pasangan_pemilik,
            'e_tempat_lahir_pasangan_owner' => $tempat_lahir_pasangan_owner,
            'd_birth_pasangan_owner' => $d_birth_pasangan_owner,
            'n_umur_pasangan' => ($n_umur_pasangan != '') ? $n_umur_pasangan : 0,
            'e_alamat_rumah' => $e_alamat_rumah,
            'id_accessible_by' => ($i_accessible_by != '') ? $i_accessible_by : null,
            'f_biaya_parkir' => $fbiayaparkir,
            'f_biaya_kuli' => $fbiayakuli,
            'v_plafon' => $plafon,
            'e_pic_name' => $epicname,
            'e_pic_phone' => $epicphone,
            'i_bank2' => $ibank2,
            'i_no_rekening2' => $inorekening2,
            'e_nama_rekening2' => $enamarekening2,
            'i_bank3' => $ibank3,
            'i_no_rekening3' => $inorekening3,
            'e_nama_rekening3' => $enamarekening3,
            'e_kompetitor1' => $ekompetitor1,
            'e_kompetitor2' => $ekompetitor2,
            'e_kompetitor3' => $ekompetitor3,
            'e_ekspedisi_pelanggan' => $eekspedisipelanggan,
            'e_ekspedisi_bayar' => $eekspedisibayar,
            'id_customer_status' => ($istatus != '') ? $istatus : null,
            'id_customer_payment' => ($ipayment != '') ? $ipayment : null,
            'id_status_pernikahan' => ($istatuspernikahan != '') ? $istatuspernikahan : null,
            'f_ppn' => $fppn,
            'f_kontra_bon' => $fkontrabon,
            'f_diskon_fleksibel' => $fdiskonfleksibel,
            'i_kode_group_bayar' => ($i_kode_group_bayar != '') ? $i_kode_group_bayar : null,
            'id_company_customer' => ($id_company_customer != '') ? $id_company_customer : null,
        );

        $this->db->where('id', $id);
        $this->db->update('tr_customer', $data);
    }

    public function insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $etypespb, $id_jenis_barang_keluar, $nppn, $i_area_distributor, $f_spb_stockdaerah)
    {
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
            'v_bruto'           => $vkotor,
            'v_discount'        => $vdiskon,
            'v_dpp'             => $vdpp,
            'v_ppn'             => $vppn,
            'v_netto'           => $vbersih,
            'id_harga_kode'     => $idharga,
            'e_remark'          => $eremarkh,
            'e_jenis_spb'       => $etypespb,
            'd_entry'           => current_datetime(),
            'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
            'n_ppn'             => $nppn,
            'f_spb_stockdaerah' => $f_spb_stockdaerah,
            'f_customer_new'    => true
        );

        /** kondisi jika customer termasuk kategori toko, maka d_check, i_check, e_check otomotis diisi */
        if ($this->is_customer_distributor($idcustomer)) {
            $data['i_check'] = $this->username;
            $data['e_check'] = 'Automatis Distributor';
            $data['d_check'] = date('Y-m-d');
        }

        $this->db->insert('produksi.tm_spb', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark)
    {
        $ndiskon1 = (strlen(trim($ndiskon1)) > 0) ? $ndiskon1 : 0;
        $ndiskon2 = (strlen(trim($ndiskon2)) > 0) ? $ndiskon2 : 0;
        $ndiskon3 = (strlen(trim($ndiskon3)) > 0) ? $ndiskon3 : 0;
        $data = array(
            'id_company' => $this->company,
            'id_document' => $id,
            'id_product' => $idproduct,
            'n_quantity' => $nquantity,
            'n_quantity_sisa' => $nquantity,
            'v_price' => $vprice,
            'n_diskon1' => $ndiskon1,
            'n_diskon2' => $ndiskon2,
            'n_diskon3' => $ndiskon3,
            'v_diskon1' => $vdiskon1,
            'v_diskon2' => $vdiskon2,
            'v_diskon3' => $vdiskon3,
            'v_diskon_tambahan' => $vdiskonplus,
            'v_diskon_total' => $vtotaldiskon,
            'v_total' => $vtotal,
            'e_remark' => $eremark,
        );
        $this->db->insert('produksi.tm_spb_item', $data);
    }

    public function get_data($id)
    {
        $jumlah_kolom = $this->db->query("SELECT COUNT(*) AS jumlah_kolom
                            FROM information_schema.columns
                            WHERE table_schema = 'produksi'
                            AND table_name = 'tr_customer'")->row()->jumlah_kolom;
        $groupBy = implode(', ', range(1, ($jumlah_kolom + 22)));
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query(
            "SELECT a.*, b.e_city_name, coalesce(a.d_entry, a.d_update) as d_entry, concat(c.i_area, ' - ', c.e_area) as e_area, e_city_name, CASE WHEN a.f_pkp = TRUE THEN 'PKP' ELSE 'Non-PKP' END AS pkp,
            d.e_type_industry_name AS e_customer_classname, e.i_sales AS i_salesman, e.e_sales AS e_salesman_name, f.i_harga as i_price_group, f.e_harga, a.i_kode_group_bayar, g.e_name as e_periode_kunjungan_name, concat(h.i_kode_id, ' - ', h.e_provinsi) as e_provinsi, concat(i.i_kode_id, ' - ', i.e_kota) as e_kota, concat(j.i_kode_id, ' - ', j.e_kecamatan) as e_kecamatan, concat(k.i_kode_id, ' - ', k.e_kelurahan) as e_kelurahan, l.e_status_name as e_status_customer_name, m.e_agama_name, n.e_access_name, concat(o.i_customer_status, ' - ', o.e_customer_status_name) e_customer_status_name, concat(p.i_pola_pembayaran, ' - ', p.e_pola_pembayaran_name) e_customer_payment_name, q.e_status_name as e_status_pernikahan_name, jsonb_agg(u.id) as id_brand /* jsonb_agg(json_build_object('id', u.id, 'i_kode_group_barang', u.i_kode_group_barang, 'e_nama_group_barang', u.e_nama_group_barang)) as product_group */
            FROM tr_customer  a
            inner join tr_area c on (c.id = a.id_area)
            left JOIN tr_city b ON a.id_city = b.id
            LEFT JOIN tr_type_industry d ON (
                d.i_type_industry = a.i_type_industry AND a.id_company = d.id_company
            )
            LEFT JOIN (
                SELECT id_customer, i_sales, e_sales 
                FROM tm_spb a
                INNER JOIN tr_salesman b ON (b.id = a.id_salesman)
                WHERE a.id_company = '$idcompany' AND id_customer = '$id' 
                ORDER BY d_document ASC LIMIT 1
            ) e ON (e.id_customer = a.id)
            LEFT JOIN tr_harga_kode f ON (f.id = a.id_harga_kode)
            LEFT JOIN tr_periode_kunjungan g ON (g.id = a.id_periode_kunjungan)
            LEFT JOIN tr_provinsi h ON (h.id = a.id_provinsi)
            LEFT JOIN tr_kota i ON (i.id = a.id_kota)
            LEFT JOIN tr_kecamatan j ON (j.id = a.id_kecamatan)
            LEFT JOIN tr_kelurahan k ON (k.id = a.id_kelurahan)
            LEFT JOIN tr_status_customer l ON (l.id = a.id_status_customer)
            LEFT JOIN tr_agama m ON (m.id = a.id_agama)
            LEFT JOIN tr_accessible_by n ON (n.id = a.id_accessible_by)
            LEFT JOIN tr_customer_status o ON (o.id = a.id_customer_status)
            LEFT JOIN tr_pola_pembayaran p ON (p.id = a.id_customer_payment)
            LEFT JOIN tr_status_pernikahan q ON (q.id = a.id_status_pernikahan)
            LEFT JOIN tr_customer r ON (r.i_customer = a.i_kepala_pusat and r.id_company = a.id_company)
            LEFT JOIN tr_brand u ON (u.id = any(a.id_brand))
            WHERE a.id = '$id' 
            AND a.id_company = '$idcompany'
            GROUP BY $groupBy"
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query("
            SELECT
                a.id,
                a.i_bagian,
                e_bagian_name,
                i_document,
                to_char(d_document, 'dd-mm-yyyy') AS d_document,
                a.id_customer,
                i_customer,
                i_customer||' ~ '||e.e_customer_name AS e_customer_name,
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
                v_bruto AS v_kotor,
                e.v_customer_discount,
                e.v_customer_discount2,
                e.v_customer_discount3,
                e_customer_address,
                e_city_name,
                concat(i_sales, ' - ', e_sales) AS e_sales,
                to_char(e.d_join, 'dd-mm-yyyy') AS d_join,
                id_jenis_barang_keluar,
                n_ppn,
                e_jenis_name,
                a.f_spb_stockdaerah,
                e.d_survey,
                e.v_plafon,
                coalesce(e.n_top_print::varchar, '-') AS n_top_print,
                coalesce(ff.n_lama_bayar,0) as n_lama_bayar 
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
            INNER JOIN tr_city f ON 
                (f.id = e.id_city)
            INNER JOIN tr_salesman g ON 
                (g.id = a.id_salesman)
            INNER JOIN tr_jenis_barang_keluar h ON
                (h.id = a.id_jenis_barang_keluar)
            left join (
                with base as ( 
                    SELECT DISTINCT 
                        dx.id as id_customer, dx.e_customer_name, cx.i_document,
                        bx.d_alokasi as d_bukti, COALESCE(e1x.d_receive, cx.d_document) AS d_receive, 
                        dx.n_customer_toplength, cx.d_document, ax.v_jumlah, cara_bayar.cara_bayar
                    from produksi.tm_alokasi_piutang_item ax
                    inner join produksi.tm_alokasi_piutang bx ON (bx.i_alokasi = ax.i_alokasi)
                    inner join produksi.tm_nota_penjualan cx on(ax.id_nota=cx.id)
                    INNER JOIN produksi.tm_nota_penjualan_item c1x ON c1x.id_document = cx.id
                    inner join produksi.tr_customer dx on(cx.id_customer=dx.id)    
                    LEFT JOIN (
                            /** diambil dari cara pembayaran terbanyak */
                            SELECT DISTINCT  bx.i_alokasi_item, ax.id_customer, dx.e_rv_refference_type_name AS cara_bayar, count(ax.id_customer), ax.id_company
                            FROM produksi.tm_nota_penjualan ax
                            LEFT JOIN produksi.tm_alokasi_piutang_item bx ON bx.id_nota = ax.id
                            INNER JOIN produksi.tm_alokasi_piutang b1x ON b1x.i_alokasi = bx.i_alokasi 
                            INNER JOIN produksi.tm_rv_item cx ON cx.i_rv_item = bx.i_rv_item 
                            INNER JOIN tr_rv_refference_type dx ON dx.i_rv_refference_type = cx.i_rv_refference_type AND dx.i_company = ax.id_company 
                            WHERE b1x.i_status = '6'
                                AND ax.i_status = '6'
                                AND ax.id_company = $this->id_company
                            GROUP BY 1,2,3,5
                            ORDER BY 3 DESC 
                    ) cara_bayar ON cara_bayar.i_alokasi_item = ax.i_alokasi_item
                    LEFT JOIN produksi.tm_sj_item ex ON ex.id_document_reff = c1x.id
                    LEFT JOIN produksi.tm_sj e1x ON e1x.id = ex.id_document
                    where cx.i_status = '6' 
                        and bx.i_status = '6' 
                        and ax.v_jumlah > 0
                        AND ax.id_company = $this->id_company
                    order by 7 DESC
                ), sorting as (
                    select * from (
                        select *,  DENSE_RANK() OVER (ORDER BY substring(i_document, 4, 4) DESC) as n_month from base
                    ) as a
                    where n_month <= 6
                )
                select id_customer, to_char(d_document, 'yyyymm') n_urut,
                to_char(d_document, 'FMMonth') as e_month, to_char(d_document, 'yyyy') as e_year, 
                round(avg(n_customer_toplength),0) as n_customer_toplength,
                sum(v_jumlah) as v_jumlah,  round(avg(d_bukti - d_receive),0) as n_lama_bayar, string_agg( distinct cara_bayar, ', ') as e_bayar
                from sorting
                group by 1,2,3,4
                order by 2
            ) as ff on (ff.id_customer = e.id)
            WHERE
                a.id = $id
        ", FALSE);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id, $jenis)
    {
        if ($jenis == "Manual") {
            return $this->db->query("
                SELECT DISTINCT
                    a.*,
                    b.i_product_base,
                    b.e_product_basename,
                    c.id_customer,
                    to_char(c.d_document, 'yyyymm') as d_document,
                    a.n_quantity_sisa as fc, 
                    e_satuan_name,
                    e_color_name, v_diskon_total,
                    ss.e_remark AS e_size_remark,
                    coalesce(x.n_quantity,0) as n_quantity_sj 
                FROM
                   tm_spb_item a 
                   INNER JOIN
                      tr_product_base b 
                      ON (b.id = a.id_product) 
                   INNER JOIN
                      tr_satuan s 
                      ON (s.i_satuan_code = b.i_satuan_code 
                      AND b.id_company = s.id_company) 
                   INNER JOIN
                      tm_spb c 
                      ON (a.id_document = c.id) 
                    INNER JOIN
                        tr_color t 
                        ON (t.i_color = b.i_color 
                        AND t.id_company = b.id_company) 
                    LEFT JOIN tr_size ss ON ss.id = b.id_size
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
        } else if ($jenis == "FC") {
            return $this->db->query("
                SELECT DISTINCT
                    a.*,
                    b.i_product_base,
                    b.e_product_basename,
                    c.id_customer, 
                    to_char(c.d_document, 'yyyymm'),
                    case when e.id is not null then coalesce(d.n_quantity_fc, 0) else 9999 end as fc,
                    e_satuan_name, co.e_color_name, ss.e_remark AS e_size_remark,
                    coalesce(x.n_quantity,0) as n_quantity_sj 
                FROM
                    tm_spb_item a
                    INNER JOIN tr_product_base b ON (b.id = a.id_product)
                    inner join tr_color co on (b.i_color = co.i_color and b.id_company = co.id_company)
                    INNER JOIN tr_satuan s ON (s.i_satuan_code = b.i_satuan_code AND b.id_company = s.id_company)
                    INNER JOIN tm_spb c ON (a.id_document = c.id)
                    LEFT JOIN f_get_forecast_distributor($this->company,to_char(d_document, 'yyyymm'), c.id_customer) d 
                        ON (d.id_company = a.id_company and d.periode = to_char(c.d_document, 'yyyymm')  and c.id_customer = d.id_customer and a.id_product = d.id_product)
                    LEFT JOIN tr_customer_transfer e on (a.id_company = e.id_company and c.id_customer = e.id_customer)
                    LEFT JOIN tr_size ss ON ss.id = b.id_size
                    LEFT JOIN (
                        SELECT b.id_document_reff, id_product, n_quantity
                        FROM tm_sj_item b
                        INNER JOIN tm_sj a ON (b.id_document = a.id)
                        WHERE a.i_status = '6'
                    ) x ON (x.id_document_reff = a.id_document AND a.id_product = x.id_product)
                WHERE
                    a.id_document = $id
                ORDER BY
                    a.id
            ", FALSE);
        } else if ($jenis == "Transfer") {
            return $this->db->query("
                SELECT DISTINCT
                    a.*,
                    b.i_product_base,
                    b.e_product_basename,
                    c.id_customer, 
                    to_char(c.d_document, 'yyyymm'),
                    a.n_quantity_sisa as fc,
                    e_satuan_name, co.e_color_name,
                    s.e_remark AS e_size_remark,
                    coalesce(x.n_quantity,0) as n_quantity_sj 
                FROM
                    tm_spb_item a
                    INNER JOIN tr_product_base b ON (b.id = a.id_product)
                    inner join tr_color co on (b.i_color = co.i_color and b.id_company = co.id_company)
                    INNER JOIN tr_satuan s ON (s.i_satuan_code = b.i_satuan_code AND b.id_company = s.id_company)
                    INNER JOIN tm_spb c ON (a.id_document = c.id)
                    LEFT JOIN tr_customer_transfer e on (a.id_company = e.id_company and c.id_customer = e.id_customer)
                    LEFT JOIN tr_size ss ON ss.id = b.id_size
                    LEFT JOIN (
                        SELECT b.id_document_reff, id_product, n_quantity
                        FROM tm_sj_item b
                        INNER JOIN tm_sj a ON (b.id_document = a.id)
                        WHERE a.i_status = '6'
                    ) x ON (x.id_document_reff = a.id_document AND a.id_product = x.id_product)
                WHERE
                    a.id_document = $id
                ORDER BY
                    a.id
            ", FALSE);
        }
    }

    public function edititem_grouped($id, $ddocument)
    {
        /* result grouped by product */
        // $sql = <<<SQL
        //         SELECT DISTINCT
        //             b.i_product_base,
        //             b.e_product_basename,
        //             c.id_customer,
        //             to_char(c.d_document, 'yyyymm'),
        //             a.n_quantity_sisa AS fc,
        //             e_satuan_name,                        
        //             a.v_price,
        //             sum(a.n_quantity) AS n_quantity,
        //             sum(a.v_diskon_total) AS v_diskon_total,
        //             sum(a.v_total) AS v_total,
        //             /* STRING_AGG(a.e_remark, ', ') AS e_remark */
        //             /* STRING_AGG(CASE WHEN a.e_remark <> '' THEN a.e_remark END, ', ') AS e_remark*/
        //             STRING_AGG(initcap(trim(lower(co.e_color_name))), ', ') AS e_remark
        //         FROM
        //             tm_spb_item a
        //         INNER JOIN tr_product_base b ON	(b.id = a.id_product)
        //         INNER JOIN tr_color co ON (b.i_color = co.i_color AND b.id_company = co.id_company)
        //         INNER JOIN tr_satuan s ON (s.i_satuan_code = b.i_satuan_code AND b.id_company = s.id_company)
        //         INNER JOIN tm_spb c ON (a.id_document = c.id)
        //         LEFT JOIN tr_customer_transfer e ON (a.id_company = e.id_company AND c.id_customer = e.id_customer)
        //         LEFT JOIN tr_size ss ON ss.id = b.id_size
        //         WHERE a.id_document = $id
        //         GROUP BY 1, 2, 3, 4, 5, 6, 7
        //         ORDER BY 1
        // SQL;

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

    public function updateheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $id_jenis_barang_keluar, $nppn, $f_spb_stockdaerah)
    {
        $data = array(
            'i_document' => $idocument,
            'd_document' => $ddocument,
            'i_bagian' => $ibagian,
            'id_customer' => $idcustomer,
            'id_area' => $idarea,
            'id_salesman' => $idsales,
            'i_referensi' => $ireferensi,
            'v_bruto' => $vkotor,
            'v_discount' => $vdiskon,
            'v_dpp' => $vdpp,
            'v_ppn' => $vppn,
            'v_netto' => $vbersih,
            'id_harga_kode' => $idharga,
            'e_remark' => $eremarkh,
            'd_update' => current_datetime(),
            'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
            'n_ppn' => $nppn,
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

    public function changestatusold($id, $istatus)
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
                SELECT b.i_menu , a.i_approve_urutan, a.id_customer, coalesce(max(b.n_urut),1) as n_urut, coalesce(min(b.n_urut),1) as n_urut_min from tm_spb a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2,3", FALSE)->row();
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

                    if ($this->departement != '13' && $this->departement != '5') {
                        $sql = <<<SQL
                            UPDATE tm_spb SET d_approve_other = 'NOW()', e_approve_other = '$this->username', i_approve_departement_other='$this->departement'
                            WHERE id = $id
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

                    if ($this->departement != '13' && $this->departement != '5') {
                        $sql = <<<SQL
                            UPDATE tm_spb SET d_approve_other = 'NOW()', e_approve_other = '$this->username', i_approve_departement_other='$this->departement'
                            WHERE id = $id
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

            if ($this->departement != '13' && $this->departement != '5') {
                $sql = <<<SQL
                    UPDATE tm_spb SET d_approve_other = 'NOW()', e_approve_other = '$this->username', i_approve_departement_other='$this->departement'  
                    WHERE id = $id
                SQL;
                $this->db->query($sql);
            }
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

        /* 
        status Batal dokumen maka: OM Batal, SJ Keluar Batal
        status Reject dokumen maka: OM Revisi Dokumen, SJ Keluar Revisi Dokumen 
        n_revisi di SJ keluar +1 & n_revisi di OM +1 
        */
        if ($istatus == '4' || $istatus == '9' || $istatus == '5') {
            $id_customer = $awal->id_customer;
            while (true) {
                $symbol = $this->generate_symbol_5();

                // cek apakah simbol sudah ada
                $exists = $this->db->where('i_customer', $symbol)->where('id_company', $this->id_company)->count_all_results('tr_customer');

                if ($exists == 0) {
                    break; // aman dipakai
                }
            }
            $dati = array(
                'e_approve' => null,
                'd_approve' => null,
                'f_status'  => 'f',
                'f_hidden'  => 't',
                'f_customer_new' => 't',
                'i_customer' => $symbol
            );
            $this->db->where('id', $id_customer);
            $this->db->update('tr_customer', $dati);
        }

        $this->db->where('id', $id);
        $this->db->update('tm_spb', $data);
    }

    private function generate_symbol_5()
    {
        $result = '';
        for ($i = 0; $i < 5; $i++) {
            $result .= $this->symbols[random_int(0, strlen($this->symbols) - 1)];
        }
        return $result;
    }

    public function statuschange($idcustomer, $id, $istatus)
    {
        if ($istatus == '1') {
            $data = array(
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
                'f_status'  => 't',
                'f_hidden'  => 'f',
                'f_customer_new' => 'f'
            );
            $this->db->where('id', $idcustomer);
            $this->db->update('tr_customer', $data);
        } else {
            $data = array(
                'e_approve' => null,
                'd_approve' => null,
                'f_status'  => 'f',
                'f_hidden'  => 't',
                'f_customer_new' => 't'
            );
            $this->db->where('id', $idcustomer);
            $this->db->update('tr_customer', $data);

            $this->changestatus($id, '4');
        }
    }

    public function update_check_spb($id, $e_check)
    {
        $data = [
            'e_check' => $e_check,
            'i_check' => $this->username,
            'd_check' => date('Y-m-d')
        ];

        $this->db->where('id', $id);
        $this->db->update('tm_spb', $data);

        $this->changestatus($id, '2');
    }

    public function cek_spb($id)
    {
        return $this->db->query(
            "SELECT a.d_check, b.d_approve FROM tm_spb a
            INNER JOIN tr_customer b on b.id = a.id_customer
            WHERE a.id = $id"
        );
    }

    /*----------  END RUBAH STATUS  ----------*/

    /*----------  CARI PELANGGAN  ----------*/

    public function customertransfer()
    {
        return $this->db->query("
            SELECT
                a.id,
                i_customer,
                e_customer_name
            FROM
                tr_customer a
            INNER JOIN tr_customer_transfer b ON
                (b.id_customer = a.id)
            WHERE
                a.id_company = $this->company
                AND a.f_status = 't'
            ORDER BY
                e_customer_name
            ", FALSE);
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

        $custransfer = $this->db->query("
            SELECT
                y.*
            FROM
                tr_customer a
            INNER JOIN tr_customer_transfer y ON
                (y.id_customer = a.id)
            WHERE
                y.id_company = $this->company
                AND y.f_status = 't'
                $where
        ", FALSE);

        $sql = '';
        if ($custransfer->num_rows() > 0) {
            foreach ($custransfer->result() as $key) {
                $sql .= "
                    SELECT
                        0 AS no,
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
                                '$key->db_name' AS db_name,
                                '$key->id_customer' AS id_customer
                            FROM
                                tm_op a,
                                tr_area b
                            WHERE
                                a.i_area = b.i_area
                                AND a.f_op_cancel = 'f'
                                AND a.i_supplier = '$key->id_customer_from'
                                $and
                            ORDER BY
                                a.i_op ASC $$) AS get_op ( i_supplier varchar(5),
                            i_op varchar(14),
                            d_op date,
                            e_op_remark CHARACTER VARYING (100),
                            n_top_length NUMERIC (3,
                            0),
                            e_area CHARACTER(50),
                            db_name CHARACTER(15),
                            id_customer integer)) AS x
                    INNER JOIN tr_customer_transfer y ON
                        (y.id_customer_from = x.i_supplier
                        AND y.db_name = '$key->db_name')
                    INNER JOIN tr_customer z ON
                        (z.id = y.id_customer)
                    WHERE
                        (x.i_op NOT IN (
                        SELECT
                            i_referensi
                        FROM
                            tm_spb
                        WHERE
                            i_status in ('1','2','3','6')
                            AND id_customer = $key->id_customer))
                        $where
                    UNION ALL";
            }
            $sql = substr($sql, 0, -9);
        } else {
            foreach ($custransfer->result() as $key) {
                $sql .= "
                    SELECT
                        0 AS no,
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
                                '$key->db_name' AS db_name,
                                '$key->id_customer' AS id_customer
                            FROM
                                tm_op a,
                                tr_area b
                            WHERE
                                a.i_area = b.i_area
                                AND a.f_op_cancel = 'f'
                                AND a.i_supplier = '$key->id_customer_from'
                                $and
                            ORDER BY
                                a.i_op ASC $$) AS get_op ( i_supplier varchar(5),
                            i_op varchar(14),
                            d_op date,
                            e_op_remark CHARACTER VARYING (100),
                            n_top_length NUMERIC (3,
                            0),
                            e_area CHARACTER(50),
                            db_name CHARACTER(15),
                            id_customer integer)) AS x
                    INNER JOIN tr_customer_transfer y ON
                        (y.id_customer_from = x.i_supplier
                        AND y.db_name = '$key->db_name')
                    INNER JOIN tr_customer z ON
                        (z.id = y.id_customer)
                    WHERE
                        (x.i_op NOT IN (
                        SELECT
                            i_referensi
                        FROM
                            tm_spb
                        WHERE
                           i_status in ('1','2','3','6')
                            AND id_customer = $key->id_customer))
                        $where";
            }
        }
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("
            WITH xx AS (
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
                db_name,
                dfrom,
                dto,
                folder,
                i_menu
            FROM
                xx
            ORDER BY 
                id_customer, i_op, e_customer_name
        ", FALSE);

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
            $data = '';
            if (check_role($i_menu, 1)) {
                $data .= "
                <label class=\"custom-control custom-checkbox\">
                <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" class=\"custom-control-input\">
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
        return $datatables->generate();
    }

    /*----------  GET DATA HEADER DISTIBUTOR  ----------*/

    public function dataheader($idcustomer)
    {
        return $this->db->query("
            SELECT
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
        ", FALSE);
    }

    public function datadetail($idcustomer, $iop, $dfrom, $dto)
    {

        $i_periode_mutasi = date('Ym');
        $dfrom_mutasi = date('Y-m-01');
        $dto_mutasi = date('Y-m-t');

        $and = "AND a.i_op IN (" . $iop . ")";
        $query = $this->db->query("
            SELECT 
                *
            FROM
                tr_customer_transfer
            WHERE 
                id_customer = $idcustomer
        ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                return $this->db->query("
                   SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM ( 
                         SELECT x.*, coalesce(e.n_quantity_fc, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, 
                         coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                         trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
                         COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding, COALESCE(f.n_saldo_akhir,0) as saldo_akhir,coalesce(i.n_quantity_op,0) as n_op_kumulatif, coalesce(i.n_quantity_do,0) as n_do_kumulatif
                         FROM ( 
                              SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                              $$ 
                              SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, b.i_product AS i_product, b.n_order, $idcustomer AS id_customer 
                              FROM tm_op a INNER JOIN tm_op_item b ON (b.i_op = a.i_op) WHERE a.f_op_cancel = 'f' AND a.i_supplier = '$key->id_customer_from' $and
                               ORDER BY a.i_op, b.i_product ASC 
                              $$
                              ) AS get_op ( 
                                   i_op varchar(14), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20), 
                                   n_order NUMERIC, id_customer integer
                              )
                         ) AS x 
                         INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true) 
                         inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                         INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company) 
                         INNER JOIN tr_customer d ON (d.id = x.id_customer) 
                         left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                         LEFT JOIN f_get_forecast_distributor( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) e on (a.id_company = e.id_company and a.id = e.id_product and d.id = e.id_customer)
                         LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_mutasi','9999-01-01','9999-01-31','$dfrom_mutasi','$dto_mutasi','') f ON (f.id_product_base = a.id AND a.id_company = f.id_company) 
                         LEFT JOIN (SELECT id_product, sum(n_quantity) AS n_quantity_sj FROM tm_sj a, tm_sj_item b WHERE a.id = b.id_document AND a.i_status IN ('1','2','3') AND a.id_company = '$this->id_company' GROUP BY 1) h ON (h.id_product = a.id)
                         left join f_get_opdo_kumulatif( $this->id_company,to_char(x.d_op, 'yyyymm'), $idcustomer) i ON (i.id_product = a.id) 
                    ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc
                ", FALSE);
            }
        }
    }

    /*----------  CEK SPB REFERENSI SUDAH ADA  ----------*/

    public function cekspb($iopref, $idcustomer)
    {
        // $this->db->select('i_referensi');
        // $this->db->from('tm_spb');
        // $this->db->where('i_referensi', $iopref);
        // $this->db->where('id_customer', $idcustomer);
        // $this->db->where('id_company', $this->company);
        // $this->db->where_in('i_status', '5');

        return $this->db->query("select i_referensi from tm_spb where i_referensi = '$iopref' and id_customer = $idcustomer and id_company = $this->company and i_status in ('1','2','3', '6')", FALSE);
    }

    public function getforecast($cari, $idcustomer)
    {
        return $this->db->query("
            WITH cte as (
                 select distinct periode , substring(periode,0,5) as tahun, to_char(to_date(periode, 'yyyymm'),'FMMonth') as bulan 
                 from tm_forecast_distributor where id_customer = '$idcustomer' and id_company = '$this->id_company' and i_status = '6'
            )
            select * from cte
            where periode ilike '%$cari%' or tahun ilike '%$cari%' or bulan ilike '%$cari%'
        ", false);
    }
    /*----------  GET DETAIL BARANG JADI FORECAST  ----------*/

    public function getdetailforecast($idcustomer, $periode)
    {
        $tanggal = date('d');
        $ddocument = substr($periode, 0, 4) . '-' . substr($periode, 4, 6) . '-' . $tanggal;
        $dberlaku = date('Y-m-d', strtotime($ddocument));
        $dakhir = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        //$periode   = date('Ym', strtotime($ddocument));

        return $this->db->query("
            SELECT * from (
                 select DISTINCT on (a.id_product) a.id_product, b.i_product_base AS i_product, b.e_product_basename AS e_product, 
                 COALESCE (a.n_quantity_sisa, 0) AS n_quantity_fc, coalesce(c.v_price,0) as v_price, c.d_berlaku, co.e_color_name
                 from f_get_forecast_distributor($this->company, '$periode', $idcustomer) a
                 INNER JOIN tr_product_base b on (b.id = a.id_product AND a.id_company = b.id_company)
                 INNER JOIN tr_color co on (b.i_color = co.i_color AND co.id_company = b.id_company)
                 inner join tr_customer cu on (cu.id = $idcustomer)
                 left JOIN tr_harga_jualbrgjd c on (c.id_product_base = b.id AND b.id_company = c.id_company and c.id_harga_kode = cu.id_harga_kode AND id_jenis_barang_keluar = '1'
                 and c.d_berlaku <= '$dberlaku' and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= '$dakhir')
                 where a.n_quantity_sisa > 0 
            ) AS x
            ORDER by 2, 3
            ", FALSE);
    }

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


    public function update_spb_new_word($id_spb)
    {
        $query = $this->db->query(
            "SELECT b.id id_item, n_ppn, id_product, a.id, n_quantity, v_price, n_diskon1, n_diskon2, n_diskon3, n_diskon4, v_diskon_tambahan
            FROM tm_spb a, tm_spb_item b
            WHERE a.id = b.id_document AND a.id = '$id_spb' "
        );

        if ($query->num_rows() > 0) {
            $v_bruto = 0;
            $v_netto = 0;
            $v_dpp = 0;
            $v_ppn = 0;
            $v_discount = 0;
            $n_ppn = $query->row()->n_ppn;
            foreach ($query->result() as $key) {
                $jumlah = $key->n_quantity * $key->v_price;
                $v_discount1 = $jumlah * ($key->n_diskon1 / 100);
                $v_discount2 = ($jumlah - $v_discount1) * ($key->n_diskon2 / 100);
                $v_discount3 = ($jumlah - $v_discount1 - $v_discount2) * ($key->n_diskon3 / 100);
                // $v_discount4 = ($jumlah - $v_discount1 - $v_discount2 - $v_discount3) * ($key->n_diskon4/100);
                $v_total_discount = $v_discount1 + $v_discount2 + $v_discount3 + $key->v_diskon_tambahan;
                // $v_total = $jumlah - $v_total_discount;

                $item = array(
                    'v_diskon1' => $v_discount1,
                    'v_diskon2' => $v_discount2,
                    'v_diskon3' => $v_discount3,
                    'v_diskon_total' => $v_total_discount,
                    'v_total' => $jumlah,
                );
                $this->db->where('id', $key->id_item);
                $this->db->update('tm_spb_item', $item);

                $v_bruto += $jumlah;
                $v_discount += $v_total_discount;
            }
            $v_dpp = $v_bruto - $v_discount;
            $v_ppn = $v_dpp * ($n_ppn / 100);
            $v_netto = $v_dpp + $v_ppn;
            $header = array(
                'v_bruto' => $v_bruto,
                'v_discount' => $v_discount,
                'v_dpp' => $v_dpp,
                'v_ppn' => $v_ppn,
                'v_netto' => $v_netto,
            );
            $this->db->where('id', $id_spb);
            $this->db->update('tm_spb', $header);
        }
    }

    public function insertheader_salesforce($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $etypespb, $id_jenis_barang_keluar, $nppn, $i_area_distributor, $f_spb_stockdaerah, $idcompany, $i_spb_reff)
    {
        $data = array(
            'id' => $id,
            'id_company' => $idcompany,
            'i_document' => $idocument,
            'd_document' => $ddocument,
            'i_bagian' => $ibagian,
            'id_customer' => $idcustomer,
            'id_area' => $idarea,
            'id_salesman' => $idsales,
            'i_referensi' => $i_spb_reff,
            'v_bruto' => $vkotor,
            'v_discount' => $vdiskon,
            'v_dpp' => $vdpp,
            'v_ppn' => $vppn,
            'v_netto' => $vbersih,
            'id_harga_kode' => $idharga,
            'e_remark' => $eremarkh,
            'e_jenis_spb' => $etypespb,
            'd_entry' => current_datetime(),
            'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
            'n_ppn' => $nppn,
            'i_status' => '2',
            'i_area_distributor' => $i_area_distributor,
            'i_reff_salesforce' => $i_spb_reff,
            'f_spb_stockdaerah' => $f_spb_stockdaerah
        );

        /** kondisi jika customer termasuk kategori toko, maka d_check, i_check, e_check otomotis diisi */
        if ($this->is_customer_distributor($idcustomer)) {
            $data['i_check'] = $this->username;
            $data['e_check'] = 'Automatis Distributor';
            $data['d_check'] = date('Y-m-d');
        }

        $this->db->insert('produksi.tm_spb', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail_salesforce($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark, $idcompany)
    {
        $data = array(
            'id_company' => $idcompany,
            'id_document' => $id,
            'id_product' => $idproduct,
            'n_quantity' => $nquantity,
            'n_quantity_sisa' => $nquantity,
            'v_price' => $vprice,
            'n_diskon1' => $ndiskon1,
            'n_diskon2' => $ndiskon2,
            'n_diskon3' => $ndiskon3,
            'v_diskon1' => $vdiskon1,
            'v_diskon2' => $vdiskon2,
            'v_diskon3' => $vdiskon3,
            'v_diskon_tambahan' => $vdiskonplus,
            'v_diskon_total' => $vtotaldiskon,
            'v_total' => $vtotal,
            'e_remark' => $eremark,
        );
        $this->db->insert('produksi.tm_spb_item', $data);
    }

    public function refresh_ulang($id)
    {
        $sql = "DELETE FROM tm_menu_approve WHERE i_document = $id AND e_database = 'tm_spb'";
        $this->db->query($sql);

        $this->db->query("UPDATE tm_spb SET i_status = '1', e_approve = NULL, d_approve = NULL, i_approve_urutan = 1, n_rollback = n_rollback + 1 WHERE id = '$id';");
    }

    public function get_all_kode_group_bayar($id_company)
    {
        $sql = <<<SQL
            SELECT i_kode_group_bayar, e_kode_group_bayar_name FROM tm_group_bayar WHERE id_company = $id_company AND f_status = 't'
        SQL;
        return $this->db->query($sql);
    }

    public function udpateplafontop($id, $ncustomertop, $n_top_print, $plafon)
    {
        $sql = <<<SQL
            UPDATE tr_customer SET n_customer_toplength = $ncustomertop, n_top_print = $n_top_print, v_plafon = $plafon WHERE id = $id
        SQL;
        $this->db->query($sql);
    }
}
/* End of file Mmaster.php */