<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $dfrom, $dto)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                a.i_dt as no,
                a.i_dt as id,
                a.i_dt_id,
                to_char(a.d_dt, 'dd-mm-yyyy') as d_dt,
                '[' || b.i_area || '] - ' || b.e_area AS e_area,
                string_agg(DISTINCT r.e_customer_name,', ') AS e_customer_namme, 
                v_jumlah AS v_jumlah,
                a.i_status,
                c.e_status_name,
                c.label_color,
                f.i_level,
                l.e_level_name,
                a.n_print,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder
            FROM tm_dt a 
            INNER JOIN tm_dt_item x ON (x.i_dt = a.i_dt)
            INNER JOIN tm_nota_penjualan n ON (n.id = x.i_nota)
            INNER JOIN tr_customer r ON (r.id = n.id_customer)
            JOIN tr_area b ON (a.i_area = b.id) 
            JOIN tr_status_document c ON (a.i_status = c.i_status) 
            LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_dt, 'yyyymm'))
            WHERE a.i_company = '$this->id_company' AND a.i_status <> '5'AND a.d_dt BETWEEN to_date('$dfrom','dd-mm-yyyy') AND to_date('$dto','dd-mm-yyyy')
                AND b.i_area IN (SELECT i_area FROM public.tm_user_area WHERE id_company = '$this->id_company' AND username = '$this->username')
            GROUP BY 1,2,3,4,5,7,8,9,10,11,12,13,14
            ORDER BY case when a.i_status = '2' then 1 else 2 end, a.d_dt asc
        ", false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_jumlah', function ($data) {
            return 'Rp.' . number_format($data['v_jumlah']);
        });

        $datatables->edit('e_customer_namme', function ($data) {
            $string = $data['e_customer_namme'];
            // return smart_wordwrap($string, 30) . "<br>";
            // return implode(PHP_EOL, str_split($string, 25
            return wordwrap($string, 35, "<br>", true);
        });

        $datatables->edit('n_print', function ($data) {
            if ($data['n_print'] == '0') {
                $data = "<span class='label label-primary'>Belum</span>";
            } else {
                $data = "<span class='label label-info'>Sudah " . $data['n_print'] . 'x' . "</span>";
            }
            return $data;
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $id_closing = $data['id_closing'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success ml-2 fa-lg'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt ml-2 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary ml-2 fa-lg'></i></a>";
                    }
                }

                $encrypt_id = encrypt_url($id);
                if (check_role($i_menu, 5)) {
                    /* $id = encrypt_url($id); */
                    if ($i_status == '6' or $i_status == '4') {
                        $data .= "<a href=\"#\" title='Cetak DT' onclick='cetak(\"$encrypt_id\",\"t\"); return false;'><i class='ti-printer fa-lg ml-2 text-warning'></i></a>";
                        $data .= "<a href=\"#\" title='Cetak Kontrabon' onclick='cetak(\"$encrypt_id\",\"f\"); return false;'><i class='ti-printer fa-lg ml-2 text-primary'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger ml-2 fa-lg'></i></a>";
                }

                if (check_role($i_menu, 8)  && ($i_status == '6')) {
                    /* $id = encrypt_url($id); */
                    $data .= "<a href=\"#\" title='Reset Status' onclick='refresh_ulang(\"$encrypt_id\"); return false;'><i class='ti-reload ml-2 text-info fa-lg'></i></a>";
                }
            }
            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function area()
    {
        return $this->db->query(
            "SELECT id, i_area, e_area FROM tr_area WHERE f_status = 't' 
            AND i_area IN (SELECT i_area FROM public.tm_user_area WHERE id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY 2,3"
        );
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function customer($cari, $iarea)
    {
        return $this->db->query("
                                    SELECT 
                                        z.id_partner id,
                                        z.i_partner as i_customer,
                                        z.e_partner e_customer_name,
                                        z.jenis_faktur,
                                        z.group_partner,
                                        z.id_company
                                    FROM(
                                            SELECT
                                                DISTINCT a.id as id_partner,
                                                a.i_customer as i_partner,
                                                a.e_customer_name as e_partner,
                                                'faktur_barangjadi' as jenis_faktur,
                                                'customer' as group_partner,
                                                b.id_company
                                                FROM 
                                                    tr_customer a
                                                JOIN tm_nota_penjualan b ON
                                                    (b.id_customer = a.id
                                                    AND a.id_company = b.id_company)
                                                    WHERE b.i_status ='6' and b.id_area = '$iarea'
                                                    AND b.v_sisa > 0
                                        )as z
                                        WHERE
                                            (z.e_partner ILIKE '%$cari%'
                                            OR z.i_partner ILIKE '%$cari%')
                                            AND z.id_company = '$this->id_company'
                                        ORDER BY
                                            e_partner ASC         
                                ", FALSE);
    }

    public function getdetailcustomer($idcustomer)
    {
        return $this->db->query("            
            SELECT 
                v_customer_discount,
                v_customer_discount2,
                v_customer_discount3,
                e_customer_name
            FROM
                tr_customer a
            WHERE
                a.id = $idcustomer
            ", FALSE);
    }

    /*----------  CARI CUSTOMER YANG MASIH PUNYA HUTANG  ----------*/

    public function customer2($cari)
    {
        return $this->db->query("
                                    SELECT 
                                        z.id_partner,
                                        z.i_partner,
                                        z.e_partner,
                                        z.jenis_faktur,
                                        z.group_partner,
                                        z.id_company
                                    FROM(
                                            SELECT
                                                DISTINCT a.id as id_partner,
                                                a.i_customer as i_partner,
                                                a.e_customer_name as e_partner,
                                                'faktur_barangjadi' as jenis_faktur,
                                                'customer' as group_partner,
                                                b.id_company
                                                FROM 
                                                    tr_customer a
                                                JOIN tm_nota_penjualan b ON
                                                    (b.id_customer = a.id
                                                    AND a.id_company = b.id_company)
                                                    WHERE b.i_status ='6'
                                                    AND b.v_sisa > 0
                                              UNION ALL
                                            SELECT 
                                                DISTINCT a.id_partner,
                                                CASE 
                                                   WHEN e_partner_type = 'customer' THEN b.i_customer
                                                   WHEN e_partner_type = 'bagian' THEN c.i_bagian
                                                   WHEN e_partner_type = 'supplier' THEN d.i_supplier
                                                   WHEN e_partner_type = 'karyawan' THEN e.e_nik
                                                END AS i_partner,
                                                a.e_partner_name as e_partner,
                                                'faktur_bahanbaku' as jenis_faktur,
                                                a.e_partner_type as group_partner,
                                                a.id_company
                                            FROM 
                                            tm_nota_penjualan_bb a
                                            LEFT JOIN tr_customer b ON a.id_partner = b.id AND a.id_company = b.id_company
                                            LEFT JOIN tr_bagian c ON a.id_partner = c.id AND a.id_company = c.id_company
                                            LEFT JOIN tr_supplier d ON a.id_partner = d.id AND a.id_company = d.id_company
                                            LEFT JOIN tr_karyawan e ON a.id_partner = e.id AND a.id_company = e.id_company
                                            WHERE a.i_status ='6'
                                            AND a.v_sisa > 0
                                        )as z
                                        WHERE
                                            (z.e_partner ILIKE '%$cari%'
                                            OR z.i_partner ILIKE '%$cari%')
                                            AND z.id_company = '$this->company'
                                        ORDER BY
                                            e_partner ASC         
                                ", FALSE);
    }

    /*----------  GET DETAIL CUSTOMER  ----------*/

    public function getcustomer($idpartner)
    {

        // $in_str = "'".implode("', '", $idpartner)."'";
        // $where = " ";
        return $this->db->query("
                                    SELECT 
                                        z.id_partner,
                                        z.i_partner,
                                        z.e_partner,
                                        z.jenis_faktur,
                                        z.group_partner,
                                        z.id_company
                                    FROM(
                                            SELECT
                                                DISTINCT a.id as id_partner,
                                                a.i_customer as i_partner,
                                                a.e_customer_name as e_partner,
                                                'faktur_barangjadi' as jenis_faktur,
                                                'customer' as group_partner,
                                                b.id_company
                                                FROM 
                                                    tr_customer a
                                                JOIN tm_nota_penjualan b ON
                                                    (b.id_customer = a.id
                                                    AND a.id_company = b.id_company)
                                                    WHERE b.i_status ='6'
                                                    AND b.v_sisa > 0
                                              UNION ALL
                                            SELECT 
                                                DISTINCT a.id_partner,
                                                CASE 
                                                   WHEN e_partner_type = 'customer' THEN b.i_customer
                                                   WHEN e_partner_type = 'bagian' THEN c.i_bagian
                                                   WHEN e_partner_type = 'supplier' THEN d.i_supplier
                                                   WHEN e_partner_type = 'karyawan' THEN e.e_nik
                                                END AS i_partner,
                                                a.e_partner_name as e_partner,
                                                'faktur_bahanbaku' as jenis_faktur,
                                                a.e_partner_type as group_partner,
                                                a.id_company
                                            FROM 
                                            tm_nota_penjualan_bb a
                                            LEFT JOIN tr_customer b ON a.id_partner = b.id AND a.id_company = b.id_company
                                            LEFT JOIN tr_bagian c ON a.id_partner = c.id AND a.id_company = c.id_company
                                            LEFT JOIN tr_supplier d ON a.id_partner = d.id AND a.id_company = d.id_company
                                            LEFT JOIN tr_karyawan e ON a.id_partner = e.id AND a.id_company = e.id_company
                                            WHERE a.i_status ='6'
                                            AND a.v_sisa > 0
                                        )as z
                                    WHERE
                                        z.id_company = '$this->company'
                                        AND z.id_partner||z.group_partner||z.jenis_faktur IN ($idpartner)
                                    ORDER BY
                                        e_partner ASC   
                                ", FALSE);
    }

    /*----------  RUNNING ID  ----------*/

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    /** ketentuan nomor dokumen, reset per Area, per bulan */
    public function runningnumber($date, $ibagian, $id_area)
    {
        $prefix = 'DT';
        $area = '00';

        /** kode area */
        $sql = "SELECT * FROM tr_area WHERE id = $id_area";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $result = $query->row();
            $area = $result->i_area;
        }


        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $periode = date('Y-m', strtotime($date));
        $ym = date('ym', strtotime($date));

        $sql = <<<SQL
            SELECT 
                COALESCE (
                            MAX(CAST(SUBSTRING(i_dt_id FROM '-([0-9]+)$') AS integer))
                            , 0
                ) + 1 AS cnt
            FROM tm_dt a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
            INNER JOIN tr_type c ON	c.i_type = b.i_type
            INNER JOIN public.company d ON d.id = a.i_company
            WHERE a.i_company = $this->id_company 
                AND a.i_area = $id_area
                AND to_char(a.d_dt, 'yyyy-mm') = '$periode'
                AND a.i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = (int) $query->row()->cnt;
        $max = sprintf('%04d', $result);

        $generated = "$prefix-$area-$ym-$max";

        return $generated;
    }

    /** ketentuan nomor dokumen, reset per Area, per bulan */
    public function runningnumber2($date, $ibagian, $id_area)
    {
        $prefix = 'KTR';
        $area = '00';

        /** kode area */
        $sql = "SELECT * FROM tr_area WHERE id = $id_area";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $result = $query->row();
            $area = $result->i_area;
        }


        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $periode = date('Y-m', strtotime($date));
        $ym = date('ym', strtotime($date));

        $sql = <<<SQL
            SELECT 
                COALESCE (
                            MAX(CAST(SUBSTRING(i_dt_id FROM '-([0-9]+)$') AS integer))
                            , 0
                ) + 1 AS cnt
            FROM tm_dt a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
            INNER JOIN tr_type c ON	c.i_type = b.i_type
            INNER JOIN public.company d ON d.id = a.i_company
            WHERE a.i_company = $this->id_company 
                AND a.i_area = $id_area
                AND to_char(a.d_dt, 'yyyy-mm') = '$periode'
                AND a.i_status <> '5'
                AND a.f_kontrabon='t';
        SQL;

        $query = $this->db->query($sql);
        $result = (int) $query->row()->cnt;
        $max = sprintf('%04d', $result);

        $generated = "$prefix-$area-$ym-$max";

        return $generated;
    }
    public function runningnumber_old($thbl, $tahun, $ibagian, $iarea, $id)
    {
        $area = $this->db->query("SELECT i_area FROM tr_area WHERE id = '$iarea' ")->row()->i_area;
        $cek = $this->db->query(
            "SELECT substring(i_dt_id, 1, 2) AS kode FROM tm_dt WHERE i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company' AND i_area = '$iarea' ORDER BY i_dt DESC LIMIT 1"
        );

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'DT';
        }
        if (strlen($id) > 0) {
            $query = $this->db->query(
                "SELECT max(substring(i_dt_id, 12, 4)) AS max FROM tm_dt WHERE to_char (d_dt, 'yyyy') = '$tahun' 
                AND i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company'
                AND i_dt_id ILIKE '%$kode%' AND i_dt <> '$id' "
            );
        } else {
            $query = $this->db->query(
                "SELECT max(substring(i_dt_id, 12, 4)) AS max FROM tm_dt WHERE to_char (d_dt, 'yyyy') = '$tahun' 
                AND i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company'
                AND i_dt_id ILIKE '%$kode%'"
            );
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
            $number = $kode . "-" . $area . '-' . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $number = $kode . "-" . $area . '-' . $thbl . "-" . $number;
            return $number;
        }
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_dt');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function cek_kodeedit($kode, $kodeold, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_dt');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_keluar_pengadaan <>', $kodeold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI BARANG  ----------*/

    // public function nota($cari, $i_area)
    // {
    //     return $this->db->query(
    //         "SELECT a.id, COALESCE(a.i_document_new, a.i_document) as i_document, a.d_document, c.i_customer, '[ ' || c.i_customer || ' ] - ' || c.e_customer_name AS e_customer_name
    //         FROM tm_nota_penjualan a
    //         INNER JOIN tr_customer c ON (c.id = a.id_customer)
    //         INNER JOIN (SELECT DISTINCT id_area, b.id_document FROM tm_sj a
    //         INNER JOIN tm_sj_item c ON (c.id_document = a.id)
    //         INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)) b ON (b.id_document = a.id)
    //         WHERE a.i_status = '6' AND a.f_kontrabon = 'f' and a.v_sisa > 0 and a.id_company = '$this->id_company' and b.id_area = '$i_area' AND (COALESCE(a.i_document_new, a.i_document) ILIKE '%$cari%' OR c.e_customer_name ILIKE '%$cari%' OR c.i_customer ILIKE '%$cari%')"
    //     );
    // }

    /** list nota dengan kode group bayar */
    public function nota($cari, $i_area)
    {
        $sql = <<<SQL
                WITH CTE AS (
                    SELECT id, i_kode_group_bayar 	
                    FROM tr_customer 
                    WHERE id_company = $this->id_company AND f_status = 't'
                        AND id_area = '$i_area' AND i_kode_group_bayar IS NOT NULL
                )
                SELECT
                    a.id,
                    COALESCE(a.i_document_new,
                    a.i_document) AS i_document,
                    a.d_document,
                    c.i_customer,
                    '[ ' || c.i_customer || ' ] - ' || c.e_customer_name || COALESCE(' / '||c.i_kode_group_bayar, '')
                    AS e_customer_name
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN (
                            SELECT
                                DISTINCT id_area,
                                b.id_document
                            FROM tm_sj a
                            INNER JOIN tm_sj_item c ON (c.id_document = a.id)
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)
                    ) b ON (b.id_document = a.id)
                WHERE
                    a.i_status = '6'
                    AND a.f_kontrabon = 'f'
                    AND a.v_sisa > 0
                    AND a.id_company = $this->id_company
                    AND b.id_area = '$i_area'
                    AND (
                            COALESCE(a.i_document_new, a.i_document) ILIKE '%$cari%' 
                            OR c.e_customer_name ILIKE '%$cari%' 
                            OR c.i_customer ILIKE '%$cari%'
                            OR c.i_kode_group_bayar ILIKE '%$cari%'
                        )
                UNION ALL
                SELECT
                    a.id,
                    COALESCE(a.i_document_new,
                    a.i_document) AS i_document,
                    a.d_document,
                    c.i_customer,
                    '[ ' || c.i_customer || ' ] - ' || c.e_customer_name || COALESCE(' / '||c.i_kode_group_bayar, '')
                    AS e_customer_name
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN (
                            SELECT
                                DISTINCT id_area,
                                b.id_document
                            FROM tm_sj a
                            INNER JOIN tm_sj_item c ON (c.id_document = a.id)
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)
                    ) b ON (b.id_document = a.id)
                WHERE
                    a.i_status = '6'
                    AND c.i_kode_group_bayar IN (
                        SELECT i_kode_group_bayar FROM CTE
                    )
                    AND a.f_kontrabon = 'f'
                    AND a.v_sisa > 0
                    AND a.id_company = $this->id_company
                    AND (
                            COALESCE(a.i_document_new, a.i_document) ILIKE '%$cari%' 
                            OR c.e_customer_name ILIKE '%$cari%' 
                            OR c.i_customer ILIKE '%$cari%'
                            OR c.i_kode_group_bayar ILIKE '%$cari%'
                        )

        SQL;

        $sql_distinct = "SELECT DISTINCT * FROM ($sql) a";

        return $this->db->query($sql_distinct);
    }

    public function nota2($cari, $i_area, $idcustomer)
    {
        $sql = <<<SQL
                WITH CTE AS (
                    SELECT id, i_kode_group_bayar 	
                    FROM tr_customer 
                    WHERE id_company = $this->id_company AND f_status = 't'
                        AND id_area = '$i_area' AND id=$idcustomer AND i_kode_group_bayar IS NOT NULL
                )
                SELECT
                    a.id,
                    COALESCE(a.i_document_new,
                    a.i_document) AS i_document,
                    a.d_document,
                    c.i_customer,
                    '[ ' || c.i_customer || ' ] - ' || c.e_customer_name || COALESCE(' / '||c.i_kode_group_bayar, '')
                    AS e_customer_name
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN (
                            SELECT
                                DISTINCT id_area,
                                b.id_document
                            FROM tm_sj a
                            INNER JOIN tm_sj_item c ON (c.id_document = a.id)
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)
                    ) b ON (b.id_document = a.id)
                LEFT JOIN (
                            SELECT a.i_dt, i_nota FROM tm_dt_item a
                            INNER JOIN tm_dt b ON b.i_dt = a.i_dt
                            WHERE i_company = $this->id_company
                            AND b.i_status NOT IN ('5', '9')
                            ORDER BY 1 DESC 
                    ) d ON d.i_nota = a.id
                WHERE
                    a.i_status = '6'
                    AND a.f_kontrabon = 'f'
                    AND a.v_sisa > 0
                    AND a.id_company = $this->id_company
                    AND b.id_area = '$i_area'
                    and c.id = $idcustomer
                    AND (
                            COALESCE(a.i_document_new, a.i_document) ILIKE '%$cari%' 
                            OR c.e_customer_name ILIKE '%$cari%' 
                            OR c.i_customer ILIKE '%$cari%'
                            OR c.i_kode_group_bayar ILIKE '%$cari%'
                        )
                    AND d.i_dt IS NULL
                UNION ALL
                SELECT
                    a.id,
                    COALESCE(a.i_document_new,
                    a.i_document) AS i_document,
                    a.d_document,
                    c.i_customer,
                    '[ ' || c.i_customer || ' ] - ' || c.e_customer_name || COALESCE(' / '||c.i_kode_group_bayar, '')
                    AS e_customer_name
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN (
                            SELECT
                                DISTINCT id_area,
                                b.id_document
                            FROM tm_sj a
                            INNER JOIN tm_sj_item c ON (c.id_document = a.id)
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)
                    ) b ON (b.id_document = a.id)
                LEFT JOIN (
                            SELECT a.i_dt, i_nota FROM tm_dt_item a
                            INNER JOIN tm_dt b ON b.i_dt = a.i_dt
                            WHERE i_company = $this->id_company
                            AND b.i_status NOT IN ('5', '9')
                            ORDER BY 1 DESC 
                    ) d ON d.i_nota = a.id
                WHERE
                    a.i_status = '6'
                    and c.id = $idcustomer      
                    AND c.i_kode_group_bayar IN (
                        SELECT i_kode_group_bayar FROM CTE
                    )
                    AND a.f_kontrabon = 'f'
                    AND a.v_sisa > 0
                    AND a.id_company = $this->id_company
                    AND (
                            COALESCE(a.i_document_new, a.i_document) ILIKE '%$cari%' 
                            OR c.e_customer_name ILIKE '%$cari%' 
                            OR c.i_customer ILIKE '%$cari%'
                            OR c.i_kode_group_bayar ILIKE '%$cari%'
                        )
                    AND d.i_dt IS NULL

        SQL;

        $sql_distinct = "SELECT DISTINCT * FROM ($sql) a";

        return $this->db->query($sql_distinct);
    }

    /*----------  DETAIL BARANG  ----------*/

    public function detailnota($id)
    {
        return $this->db->query(
            "SELECT b.e_customer_name, d_document as d_nota, to_char(d_document, 'DD FMMonth YYYY') AS d_document, to_char(COALESCE (d_jatuh_tempo, (d_document + INTERVAL '1 day' * (a.n_customer_toplength::int + b.n_customer_toleransi))::date), 'DD FMMonth YYYY') AS d_jatuh_tempo, v_bersih, v_sisa 
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            WHERE a.id = '$id'"
        );
    }

    /*----------  SIMPAN DATA  ----------*/
    public function runningid()
    {
        $this->db->select('max(i_dt) AS id');
        $this->db->from('tm_dt');
        return $this->db->get()->row()->id + 1;
    }

    public function create_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah, $fkontrabon = 'f', $arr_id_salesman = [])
    {
        // $fkontrabon = ($fkontrabon == '') ? 'f' : 't';
        $data = array(
            'i_dt' => $id,
            'i_dt_id' => $i_dt_id,
            'i_bagian' => $ibagian,
            'i_company' => $this->id_company,
            'i_area' => $i_area,
            'd_dt' => $d_dt,
            'v_jumlah' => $v_jumlah,
            'f_kontrabon' => $fkontrabon,
        );

        if (count($arr_id_salesman) > 0) {
            $id_salesman = '{' . to_pg_array($arr_id_salesman) . '}';
            $data['id_salesman'] = $id_salesman;
        }

        $this->db->insert('tm_dt', $data);
    }

    public function create_detail($id, $i_nota, $d_nota, $v_sisa, $v_bayar, $n_item_no)
    {
        $data = array(
            'i_dt' => $id,
            'i_nota' => $i_nota,
            'd_nota' => $d_nota,
            'v_sisa' => $v_sisa,
            'v_bayar' => $v_bayar,
            'n_item_no' => $n_item_no,
        );
        $this->db->insert('tm_dt_item', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        return $this->db->query(
            "SELECT DISTINCT a.*, to_char(a.d_dt, 'dd-mm-yyyy') as d_dt, b.e_bagian_name, c.e_area as e_area_name 
            FROM tm_dt a, tr_bagian b, tr_area c WHERE a.i_bagian = b.i_bagian AND b.id_company = a.i_company AND a.i_area = c.id AND a.i_dt = '$id'
            "
        );
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id)
    {
        /* return $this->db->query(
            "SELECT a.*, b.i_document, c.i_customer, c.e_customer_name AS e_customer, '[ ' || c.i_customer || ' ] - ' || c.e_customer_name AS e_customer_name, e_city_name,
                b.d_document, to_char(b.d_document, 'DD FMMonth YYYY') as d_nota, 
            CASE 
                WHEN b.d_jatuh_tempo IS NULL 
                    THEN (
                            to_char(
                                to_char(b.d_document, 'YYYY-MM-DD')::date + 30	
                            , 'DD FMMonth YYYY')					
                        )::text
                ELSE to_char(b.d_jatuh_tempo, 'DD FMMonth YYYY')::text
                END AS d_jatuh_tempo,
            b.v_meterai,
            b.v_bersih,
            b.v_dpp,
            b.v_ppn,
            b.i_pajak
            FROM tm_dt_item a
            INNER JOIN tm_nota_penjualan b ON (b.id = a.i_nota)
            INNER JOIN tr_customer c ON (c.id = b.id_customer)
            INNER JOIN tr_city d ON (d.id = c.id_city)
            WHERE a.i_dt = '$id' ORDER BY n_item_no" */
        return $this->db->query(
            "SELECT DISTINCT a.*, coalesce(b.i_document_new, b.i_document) AS i_document, c.i_customer, c.e_customer_name AS e_customer, '[ ' || c.i_customer || ' ] - ' || c.e_customer_name AS e_customer_name, e_city_name,
                b.d_document, to_char(b.d_document, 'DD FMMonth YYYY') as d_nota, 
                to_char((COALESCE(d_receive, (b.d_document + INTERVAL '1 day' * c.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (b.n_customer_toplength::numeric))::date, 'DD FMMonth YYYY') AS d_jatuh_tempo,
                b.v_meterai,
                b.v_bersih,
                b.v_dpp,
                b.v_ppn,
                b.i_pajak
            FROM tm_dt_item a
            INNER JOIN tm_nota_penjualan b ON (b.id = a.i_nota)
            INNER JOIN (
                SELECT DISTINCT a.id_document, c.d_receive
                FROM produksi.tm_nota_penjualan_item a
                INNER JOIN produksi.tm_sj_item b ON (b.id = a.id_document_reff)
                INNER JOIN produksi.tm_sj c ON (c.id = b.id_document)
            ) ab ON (ab.id_document = b.id)
            INNER JOIN tr_customer c ON (c.id = b.id_customer)
            LEFT JOIN tr_city d ON (d.id = c.id_city)
            WHERE a.i_dt = '$id' ORDER BY n_item_no;"
        );
    }

    public function data_customer($id)
    {
        return $this->db->query(
            "SELECT DISTINCT c.e_customer_name, c.e_customer_address 
            FROM tm_dt_item a
            INNER JOIN tm_nota_penjualan b ON (b.id = a.i_nota)
            INNER JOIN tr_customer c ON (c.id = b.id_customer)
            WHERE a.i_dt = '$id'"
        );
    }


    public function update_header($id, $i_dt_id, $ibagian, $i_area, $d_dt, $v_jumlah, $arr_id_salesman)
    {
        $id_salesman = null;
        if (count($arr_id_salesman) > 0) {
            $id_salesman = '{' . to_pg_array($arr_id_salesman) . '}';
            $data['id_salesman'] = $id_salesman;
        }

        $data = array(
            /* 'i_dt_id' => $i_dt_id, */
            'i_bagian' => $ibagian,
            'i_company' => $this->id_company,
            'i_area' => $i_area,
            'd_dt' => $d_dt,
            'v_jumlah' => $v_jumlah,
            'd_update' => current_datetime(),
            'id_salesman' => $id_salesman
        );
        $this->db->where('i_dt', $id);
        $this->db->update('tm_dt', $data);
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM tm_dt_item WHERE i_dt = '$id'");
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query(
                "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_dt a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.i_dt = '$id'
				GROUP BY 1,2"
            )->row();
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_dt');", FALSE);
            }
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('i_dt', $id);
        $this->db->update('tm_dt', $data);
    }

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_dt SET n_print = n_print + 1 WHERE i_dt = $id");
    }

    public function update_f_kontrabon($id)
    {
        $sql = <<<SQL
                UPDATE tm_nota_penjualan a
                SET f_kontrabon = 't'
                FROM (
                        SELECT b.i_nota
                        FROM tm_dt a
                        INNER JOIN tm_dt_item b ON b.i_dt = a.i_dt 
                        WHERE b.i_dt = $id
                ) x 
                WHERE x.i_nota = a.id
        SQL;

        $this->db->query($sql);
    }

    public function refresh_ulang($id)
    {
        $this->db->query("UPDATE tm_dt SET i_status = '1', e_approve = NULL, d_approve = NULL, i_approve_urutan = 1 WHERE i_dt = '$id';");
        $this->db->query(
            "UPDATE tm_nota_penjualan SET f_kontrabon = FALSE WHERE id IN (
                SELECT i_nota FROM tm_dt_item WHERE i_dt = '$id'
            )"
        );
    }

    public function get_list_salesman($q = '', $id_area = null)
    {
        $where_and = '';
        if ($id_area != null) {
            $where_and = " AND id_area = $id_area ";
        }
        $sql = <<<SQL
            SELECT * FROM tr_salesman WHERE id_company = $this->id_company
                AND (i_sales ILIKE '%$q%' OR e_sales ILIKE '%q%')
                -- $where_and
        SQL;

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */