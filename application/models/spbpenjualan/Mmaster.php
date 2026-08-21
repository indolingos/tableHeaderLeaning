<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto, $estatus, $ejenis, $i_supplier_group = '')
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        $encrypted_estatus = encrypt_url($estatus);
        $encrypted_ejenis = encrypt_url($ejenis);
        $where = '';
        if ($estatus != '' || $estatus != null) {
            $where = "AND CASE WHEN a.i_status = '2' THEN e_status_name || ' ' || l.e_level_name || ' ' || td.e_departement_name = '$estatus' ELSE e_status_name = '$estatus' END";
        }
        if ($i_supplier_group != 'null') {
            $where .= " AND i_supplier_group = '$i_supplier_group'";
        }
        if ($ejenis != '' || $ejenis != null) {
            $where .= " AND a.e_jenis_spb = '$ejenis'";
        }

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
        /* optimasi query */
        $sql = <<<SQL
        WITH CTE AS (
            SELECT
                ROW_NUMBER() OVER () AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_customer,
                i_customer||' ~ '||b.e_customer_name as e_customer_name,
                aa.e_area,
                e_sales,
                a.i_referensi,
                s.i_document AS i_spb_awal,
                a.e_jenis_spb,
                case when a.f_spb_stockdaerah = true then 'Cabang' else 'Pusat' end as f_spb_stockdaerah,
                a.v_netto,
                o.e_harga,
                a.e_remark,
                j.i_document AS i_document_sj,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                a.i_status,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$encrypted_estatus' as e_status,
                '$encrypted_ejenis' as e_jenis,
                a.n_print,
                a.id_area,
                a.f_jasa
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
            LEFT JOIN tm_spb s ON (a.id = s.id_spb_turunan)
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
                    AND a.d_document >= ('$dfrom'::date - INTERVAL '3 months')
                ORDER BY b.id_document_reff
            ) j ON j.id_document_reff = a.id
            LEFT JOIN tr_harga_kode o ON o.id = a.id_harga_kode
            WHERE
                a.i_status <> '5'
                AND a.f_customer_new = 'f'
                AND a.id_company = $this->company
                AND a.i_promo ISNULL
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
                /*AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')*/
                $where
            ORDER BY a.id desc
        )
        SELECT
            no,id,i_document,d_document,id_customer,e_customer_name,e_area,e_sales,i_referensi,i_spb_awal,e_jenis_spb,f_spb_stockdaerah,v_netto,e_harga,e_remark,i_document_sj,e_status_name,label_color,i_level,e_level_name,i_departement,e_departement_name,i_status,id_closing,i_menu,folder,dfrom,dto,e_status,e_jenis,n_print,id_area, f_jasa
        FROM CTE a
        WHERE a.id_area IN (
            select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username'
        )
        SQL;
        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('e_jenis_spb', function ($data) {
            $e_jenis_spb = $data['e_jenis_spb'];
            if ($e_jenis_spb == 'Manual') {
                $label_color = 'success';
            } else if ($e_jenis_spb == 'Transfer') {
                $label_color = 'warning';
            } else {
                $label_color = 'red';
            }
            return '<span class="label label-' . $label_color . ' label-rouded">' . $e_jenis_spb . '</span>';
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
            $id = trim($data['id']);
            $idcustomer = trim($data['id_customer']);
            $ddocument = $data['d_document'];
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $estatus = $data['e_status'];
            $ejenis = $data['e_jenis'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $jenis = $data['e_jenis_spb'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing = $data['id_closing'];
            $i_document_sj = $data['i_document_sj'];
            $jasa = $data['f_jasa'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$jenis/$estatus/$i_supplier_group/$ejenis/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$jenis/$estatus/$i_supplier_group/$ejenis/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->level && $i_departement == $this->departement) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$jenis/$estatus/$i_supplier_group/$ejenis/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }


                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$estatus\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }

                if (check_role($i_menu, 8)  && ($i_status == '6') && $i_document_sj == '') {
                    $data .= "<a href=\"#\" title='Reset Status' onclick='refresh_ulang(\"" . encrypt_url($id) . "\"); return false;'><i class='ti-reload mr-3 text-info fa-lg'></i></a>";
                }
            }
            if (check_role($i_menu, 5)) {
                if ($i_status != '5' && $i_status != '1' && $i_status != '9' && $i_status != '3') {
                    if ($jasa == 'f') {
                        $data .= "<a href=\"#\" title='Print SPB' onclick='cetak(\"$id\",\"$ddocument\",\"$idcustomer\",\"$jenis\",\"$estatus\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    } else {
                        $data .= "<a href=\"#\" title='Print OM' onclick='cetak_om(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-danger fa-2x mr-2'></i></a>";
                    }
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_customer');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('e_status');
        $datatables->hide('e_jenis');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('f_jasa');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('id_closing');
        $datatables->hide('id_area');
        return $datatables->generate();
    }

    public function getStatus($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        return $this->db->query("SELECT DISTINCT
        CASE WHEN a.i_status = '2' THEN
            e_status_name || ' ' || l.e_level_name || ' ' || td.e_departement_name
        ELSE
            e_status_name
        END as e_status_name
        FROM
            tm_spb a
        INNER JOIN tr_customer b ON
            (a.id_customer = b.id)
        INNER JOIN tr_status_document d ON
            (d.i_status = a.i_status)
        LEFT JOIN public.tr_menu_approve e on
            (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
        LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
        LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
        WHERE
            a.i_status <> '5'
            AND a.f_customer_new = 'f'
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
            AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')");
    }

    public function getJenis($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        return $this->db->query("SELECT DISTINCT
            e_jenis_spb
        FROM
            tm_spb a
        INNER JOIN tr_customer b ON
            (a.id_customer = b.id)
        INNER JOIN tr_status_document d ON
            (d.i_status = a.i_status)
        LEFT JOIN public.tr_menu_approve e on
            (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
        LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
        LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
        WHERE
            a.i_status <> '5'
            AND a.f_customer_new = 'f'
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
            AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')");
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

    public function runningnumber($thbl, $tahun, $ibagian, $idcustomer, $iarea)
    {
        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, null, $iarea);
        }
        $kode = 'SPB';
        // if ($idcustomer != '' || $idcustomer != null) {
        //     $query = $this->db->query("SELECT e_doc_penjualan
        //     FROM tr_supplier_group WHERE i_supplier_group IN (
        //         SELECT i_supplier_group FROM tr_customer WHERE id_company = '$this->id_company' AND id = $idcustomer)
        //     AND id_company = '$this->id_company'");
        //     if ($query->num_rows() > 0) {
        //         $kode = $query->row()->e_doc_penjualan;
        //     }
        // }
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_spb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_spb
                WHERE to_char (d_document, 'yyyy') = '$tahun' AND d_document >= '2025-08-01'
                AND i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_spb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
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

    public function runningnumber_salesforce($thbl, $tahun, $idarea, $idcustomer, $id_company)
    {
        $i_menu = @$this->i_menu ?? '20718';
        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($i_menu, $thbl, $tahun, null, $idarea, null, null, null, [], $id_company);
        }
        // $kode = 'SPB';
        // if ($idcustomer != '' || $idcustomer != null) {
        //     $query = $this->db->query("SELECT coalesce(e_doc_penjualan,'SPB') as e_doc_penjualan
        //     FROM produksi.tr_supplier_group WHERE i_supplier_group IN (
        //         SELECT i_supplier_group FROM produksi.tr_customer WHERE id_company = '$id_company' AND id = $idcustomer)
        //     AND id_company = '$id_company'");
        //     if ($query->num_rows() > 0) {
        //         $kode = $query->row()->e_doc_penjualan;
        //     }
        // }
        // if (strlen($kode) == 4) {
        //     $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
        //         FROM produksi.tm_spb
        //         WHERE to_char (d_document, 'yymm') = '$thbl'
        //         AND i_status <> '5'
        //         AND i_bagian = '$ibagian'
        //         AND id_company = '$id_company'
        //         AND i_document ILIKE '$kode%'
        //     ", false);
        // } elseif (strlen($kode) == 3) {
        //     $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
        //         FROM produksi.tm_spb
        //         WHERE to_char (d_document, 'yyyy') = '$tahun' AND d_document >= '2025-08-01'
        //         AND i_status <> '5'
        //         /* AND i_bagian = '$ibagian' */
        //         AND id_company = '$id_company'
        //         AND i_document ILIKE '$kode%'
        //     ", false);
        // } elseif (strlen($kode) == 2) {
        //     $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
        //         FROM produksi.tm_spb
        //         WHERE to_char (d_document, 'yymm') = '$thbl'
        //         AND i_status <> '5'
        //         AND i_bagian = '$ibagian'
        //         AND id_company = '$id_company'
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
            AND a.f_status = 't' and a.id_area  = '$iarea' AND a.f_customer_new = 'f'
            ORDER by e_customer_name
            ", FALSE);
    }

    /*----------  CARI SALESMAN  ----------*/

    public function salesman($cari, $icustomer)
    {
        return $this->db->query("
            select distinct b.id, b.i_sales , b.e_sales from tr_customer_salesman a
            inner join tr_salesman b on (a.id_salesman = b.id)
            where a.e_periode = to_char(current_date, 'yyyymm')  and a.id_customer = $icustomer and (b.e_sales ilike '%$cari%' or b.i_sales ilike '%$cari%')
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
        return $this->db->query("
            SELECT id, a.i_area, e_area from tr_area a
            inner join public.tm_user_area b on (b.id_company = any(a.id_company) and a.i_area = b.i_area)
            where f_status = 't' and b.id_company = '$this->id_company' and b.username = '$this->username'
            ORDER BY 2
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
                f_status = 't'
            ORDER BY
                i_sales
        ", FALSE);
    }

    /*----------  DATA KELOMPOK BARANG  ----------*/

    public function kelompok($cari, $ibagian, $i_kode_group_barang = null)
    {
        return $this->db->query("
            SELECT i_kode_kelompok, e_nama_kelompok, COALESCE(b.e_nama_divisi, 'Non Divisi') e_nama_divisi
            FROM tr_kelompok_barang a
            LEFT JOIN tr_divisi_new b ON b.id = a.id_divisi
            WHERE
                a.f_status = 't' AND i_kode_group_barang = '$i_kode_group_barang'
                AND (i_kode_kelompok ILIKE '%$cari%' OR e_nama_kelompok ILIKE '%$cari%')
                AND id_company = $this->company
            ORDER BY e_nama_kelompok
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

    public function product($cari, $ikategori, $ijenis, $ibagian, $idharga, $id_jenis_barang_keluar, $i_kode_group_barang, $f_jasa = false)
    {
        $where_group_barang = "";
        $kategori = "";
        $jenis = "";
        $jasa = '';
        if ($i_kode_group_barang != '' && $i_kode_group_barang != null && $i_kode_group_barang != 'all') {
            $where_group_barang = " OR i_kode_group_barang = '$i_kode_group_barang'";
        }
        if (($ikategori != '' || $ikategori != null) && $ikategori != 'all') {
            $kategori = "AND i_kode_kelompok = '$ikategori' ";
        }

        if (($ijenis != '' || $ijenis != null) && $ijenis != 'all') {
            $jenis = "AND i_type_code = '$ijenis' ";
        }

        if ($f_jasa != null && $f_jasa == 't') {
            $jasa = "AND f_jasa = 't'";
        }

        return $this->db->query("SELECT DISTINCT
                a.id,
                i_product_base,
                /*e_product_basename || ' - '|| e_color_name || ' ' || s.e_remark AS e_product_basename*/
                CONCAT(e_product_basename, ' - ', e_color_name, ' ', s.e_remark) AS e_product_basename
            FROM
                tr_product_base a
            INNER JOIN tr_harga_jualbrgjd b ON
                (a.id = id_product_base
                AND a.id_company = b.id_company AND id_harga_kode = '$idharga' AND id_jenis_barang_keluar = '$id_jenis_barang_keluar')
            INNER JOIN tr_color c ON
                (c.id_company = a.id_company AND a.i_color = c.i_color)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$cari%'
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = $this->company
                /*AND a.f_jual = 't'*/
                AND (
                    a.f_jual = 't'
                    $where_group_barang
                )
                $kategori $jenis $jasa
            ORDER BY i_product_base
        ", FALSE);
    }

    /*----------  GET DETAIL BARANG JADI  ----------*/

    public function getproduct($idproduct, $idharga, $ddocument, $idcustomer, $id_jenis_barang_keluar)
    {
        $dberlaku = date('Y-m-d', strtotime($ddocument));
        $dakhir = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        $periode = date('Ym', strtotime($ddocument));

        return $this->db->query(
            "SELECT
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
                    AND id_harga_kode = '$idharga'
                    AND id_jenis_barang_keluar = '$id_jenis_barang_keluar' ) AS x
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
            ",
            FALSE
        );
    }

    /*----------  RUNNING ID SPBD  ----------*/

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

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $etypespb, $id_jenis_barang_keluar, $nppn, $i_area_distributor, $f_spb_stockdaerah, $f_jasa, $tabel_reff = null, $i_referensi)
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
            'f_jasa'            => $f_jasa,
            'tabel_reff_makloon' => $tabel_reff,
            'i_referensi' => $ireferensi,
        );
        if ($f_jasa == 't') {
            $data['id_referensi_makloon'] = $i_referensi;
        }

        /** default NULL safety */
        if (@$data['id_referensi_makloon'] == '') {
            $data['id_referensi_makloon'] = NULL;
        }

        $this->db->insert('produksi.tm_spb', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark)
    {
        $ndiskon1 = ($ndiskon1 == '') ? '0' : $ndiskon1 ;
        $ndiskon2 = ($ndiskon2 == '') ? '0' : $ndiskon2 ;
        $ndiskon3 = ($ndiskon3 == '') ? '0' : $ndiskon3 ;
        $vdiskon1 = ($vdiskon1 == '') ? '0' : $vdiskon1 ;
        $vdiskon2 = ($vdiskon2 == '') ? '0' : $vdiskon2 ;
        $vdiskon3 = ($vdiskon3 == '') ? '0' : $vdiskon3 ;
        $vdiskonplus = ($vdiskonplus == '') ? '0' : $vdiskonplus ;
        $vtotaldiskon = ($vtotaldiskon == '') ? '0' : $vtotaldiskon ;
        $vtotal = ($vtotal == '') ? '0' : $vtotal ;
        $data = array(
            'id_company' => $this->company,
            'id_document' => $id,
            'id_product' => $idproduct,
            'n_quantity' => $nquantity,
            'n_quantity_default' => $nquantity,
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

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.i_bagian,
                e_bagian_name,
                i_document,
                to_char(d_document, 'dd-mm-yyyy') AS d_document,
                id_customer,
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
                concat(g.i_sales, ' - ', g.e_sales) AS e_sales,
                to_char(e.d_join, 'dd-mm-yyyy') AS d_join,
                id_jenis_barang_keluar,
                n_ppn,
                e_jenis_name,
                a.f_spb_stockdaerah,
                a.f_jasa,
                a.e_jenis_spb,
                coalesce(e.n_top_print::varchar, '-') as n_top_print,
                e.v_plafon,
                a.id_referensi_makloon, i_kode_group_barang,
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
            INNER JOIN tr_jenis_barang_keluar h ON
                (h.id = a.id_jenis_barang_keluar)
            LEFT JOIN (
                SELECT DISTINCT a.id_document, b.f_jasa AS f_jasa, b.i_kode_group_barang
                FROM tm_spb_item a
                INNER JOIN tr_product_base b ON b.id = a.id_product
                WHERE a.id_document = $id
            ) i ON i.id_document = a.id
            WHERE
                a.id = $id
        ",
            FALSE
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id, $jenis)
    {
        if ($jenis == "Manual") {
            return $this->db->query(
                "SELECT DISTINCT
                    a.*,
                    b.i_product_base,
                    b.e_product_basename,
                    c.id_customer,
                    to_char(c.d_document, 'yyyymm'),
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
            ",
                FALSE
            );
        } else if ($jenis == "FC") {
            return $this->db->query(
                "SELECT DISTINCT
                    a.*,
                    b.i_product_base,
                    b.e_product_basename,
                    c.id_customer,
                    to_char(c.d_document, 'yyyymm'),
                    case when e.id is not null then coalesce(d.n_quantity_sisa, 0) else 9999 end as fc,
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
            ",
                FALSE
            );
        } else if ($jenis == "Transfer") {
            /* result per item*/
            return $this->db->query(
                "SELECT DISTINCT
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
            ",
                FALSE
            );
        } else if ($jenis == "Jasa") {
            /* result per item*/
            return $this->db->query(
                "SELECT DISTINCT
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
            ",
                FALSE
            );
        }
    }

    public function edititem_grouped($id, $ddocument)
    {
        /* result grouped by product */

        if (formatYmd($ddocument) < periode_perubahan_hitungan() && $id <> '9849') {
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

    public function updateheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $id_jenis_barang_keluar, $nppn, $f_spb_stockdaerah, $f_jasa)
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
            'f_spb_stockdaerah' => $f_spb_stockdaerah,
            'f_jasa'            => $f_jasa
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
        if ($istatus == '4' || $istatus == '9') {
            /** cek maksimal 3 hari dari tanggal dokumen */
            $this->is_valid_3_days($id);

            $status_update = $istatus; // batal
            if ($istatus == '4') {
                $status_update = '17'; // revisi dokumen
            }

            /** update OM */
            $sql = <<<SQL
                SELECT a.i_referensi, c.id AS id_om
                FROM tm_spb a
                INNER JOIN tr_customer_transfer b ON b.id_company = a.id_company AND b.id_customer = a.id_customer
                INNER JOIN tm_order_makloon_material c ON c.i_document = a.i_referensi
                    AND c.id_company = b.id_company_from
                    AND c.id_supplier = b.id_customer_from::int
                WHERE a.id = $id
            SQL;
            $query = $this->db->query($sql);
            if (@$query->row()->id_om != null) {
                $id_om = $query->row()->id_om;
                /** 20250829, status di OM jadi draft saja */
                $sql = <<<SQL
                    WITH CTE AS (
                        UPDATE tm_order_makloon_material SET i_status = '1', n_revisi = n_revisi +1, i_approve_urutan = 1 WHERE id = $id_om
                        RETURNING *
                    )
                    SELECT * FROM CTE;
                SQL;
                $returning = $this->db->query($sql);

                /** Update SJ Keluar */
                if (@$returning->row() != null && $returning->row()->id != '') {
                    $row = $returning->row();
                    $sql = <<<SQL
                        UPDATE $row->table_name SET i_status = '$status_update', n_revisi = n_revisi +1, i_approve_urutan = 1 WHERE id = $row->id_document_ref
                    SQL;
                    $this->db->query($sql);
                }
            }
        }

        $this->db->where('id', $id);
        $this->db->update('tm_spb', $data);
    }

    /*----------  END RUBAH STATUS  ----------*/

    /*----------  CARI PELANGGAN  ----------*/

    public function customertransfer($where = '')
    {
        return $this->db->query(
            "SELECT distinct
                a.id,
                i_customer,
                concat(i_customer, ' ~ ',e_customer_name) AS e_customer_name
            FROM
                tr_customer a
            INNER JOIN tr_customer_transfer b ON
                (b.id_customer = a.id)
            WHERE
                a.id_company = $this->company and b.id_company = $this->company
                AND a.f_status = 't' AND b.f_status = 't' AND b.f_jasa = 'f' $where
            ORDER BY
                e_customer_name
            ",
            FALSE
        );
    }

    public function customertransfermakloonjasa()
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
                AND a.f_status = 't' AND b.f_status = 't' AND b.f_jasa = 't'
            ORDER BY
                e_customer_name
            ",
            FALSE
        );
    }

    public function datacust($idcustomer)
    {
        $sql = <<<SQL
            SELECT
                a.id,
                i_customer,
                concat(i_customer, ' ~ ',e_customer_name) AS e_customer_name
            FROM
                tr_customer a
            INNER JOIN tr_customer_transfer b ON
                (b.id_customer = a.id)
            WHERE
                a.id_company = $this->company
                AND a.f_status = 't' AND b.f_status = 't'
                AND a.id in ($idcustomer)
                AND b.f_warna = 't'
            ORDER BY
                e_customer_name
        SQL;
        return $this->db->query($sql);
    }

    /*----------  DAFTAR DATA TRANSFER OP  ----------*/

    public function datatransfermakloonjasa($folder, $i_menu, $dfrom, $dto, $icustomer)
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
            WHERE y.id_company = $this->company AND y.f_status = 't' AND y.f_jasa = 't' /* AND y.id_company_from = '5' */ $where"
        );

        $sql = '';
        if ($custransfer->num_rows() > 0) {
            foreach ($custransfer->result() as $key) {
                if ($key->type_database == 'produksi') {
                    $sql .= <<<SQL
                        SELECT
                            x.i_op AS no,
                            x.id_referensi_makloon,
                            x.table_reff,
                            x.i_supplier,
                            x.i_op,
                            x.d_op,
                            x.e_customer_name,
                            x.e_area,
                            x.e_op_remark,
                            x.n_quantity,
                            '$key->db_name' as db_name,
                            '$key->id_customer' as id_customer,
                            '$dfrom' AS dfrom,
                            '$dto' AS dto,
                            '$folder' AS folder,
                            '$i_menu' AS i_menu
                        from (
                            select
                                a.id AS id_referensi_makloon,
                                b.id::text as i_supplier,
                                i_document AS i_op,
                                to_char(d_document, 'dd-mm-yyyy') as d_op,
                                e_customer_name,
                                d.e_area as e_area,
                                a.e_remark as e_op_remark,
                                sum(ab.n_quantity) n_quantity,
                                array_agg(f.i_product_base) as i_product,
                                'tm_order_makloon_material' AS table_reff
                            FROM tm_order_makloon_material a
                            inner join tm_order_makloon_material_item ab ON (ab.id_document = a.id)
                            inner join tr_supplier b ON (b.id = a.id_supplier)
                            inner join tr_customer c ON (c.id = '$key->id_customer')
                            inner join tr_area d ON (d.id = c.id_area)
                            left join tr_product_base_mapping_makloon e ON (e.id_company_customer = $key->id_company_from
                                and ab.id_material = e.id_product_customer
                                AND e.e_tabel_name = 'tr_material')
                            left JOIN tr_product_base f ON (f.id = e.id_product_base)
                            where
                                b.id = '$key->id_customer_from'
                                and a.id_company = '$key->id_company_from'
                                and a.i_status = '6'
                                and ab.n_quantity > 0
                                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                            group by 1,2,3,4,5,6,7
                            union all
                            /* select
                                a.id AS id_referensi_makloon,
                                b.id::text as i_supplier,
                                i_document AS i_op,
                                to_char(d_document, 'dd-mm-yyyy') as d_op,
                                e_customer_name,
                                d.e_area as e_area,
                                a.e_remark as e_op_remark,
                                sum(ab.n_quantity) n_quantity,
                                array_agg(f.i_product_base) as i_product,
                                'tm_order_makloon_panel' AS table_reff
                            FROM tm_order_makloon_panel a
                            inner join tm_order_makloon_panel_item ab ON (ab.id_document = a.id)
                            inner join tr_supplier b ON (b.id = a.id_supplier)
                            inner join tr_customer c ON (c.id = '$key->id_customer')
                            inner join tr_area d ON (d.id = c.id_area)
                            left join tr_product_base_mapping_makloon e ON (e.id_company_customer = $key->id_company_from and ab.id_panel_item = e.id_product_customer AND e.e_tabel_name = 'tm_panel_item')
                            INNER JOIN tr_product_base f ON (f.id = e.id_product_base)
                            where
                                b.id = '$key->id_customer_from'
                                and a.id_company = '$key->id_company_from'
                                and a.i_status = '6'
                                and ab.n_quantity > 0
                                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                            group by 1,2,3,4,5,6,7
                            union all */
                            select
                                a.id AS id_referensi_makloon,
                                b.id::text as i_supplier,
                                i_document AS i_op,
                                to_char(d_document, 'dd-mm-yyyy') as d_op,
                                e_customer_name,
                                d.e_area as e_area,
                                a.e_remark as e_op_remark,
                                sum(ab.n_quantity) n_quantity,
                                array_agg(f.i_product_base) as i_product,
                                'tm_order_makloon_barang_jadi' AS table_reff
                            FROM tm_order_makloon_barang_jadi a
                            inner join tm_order_makloon_barang_jadi_item ab ON (ab.id_document = a.id)
                            inner join tr_supplier b ON (b.id = a.id_supplier)
                            inner join tr_customer c ON (c.id = '$key->id_customer')
                            inner join tr_area d ON (d.id = c.id_area)
                            left join tr_product_base_mapping_makloon e ON (e.id_company_customer = $key->id_company_from and ab.id_product_base = e.id_product_customer AND e.e_tabel_name = 'tr_product_base')
                            left JOIN tr_product_base f ON (f.id = e.id_product_base)
                            where
                                b.id = '$key->id_customer_from'
                                and a.id_company = '$key->id_company_from'
                                and a.i_status = '6'
                                and ab.n_quantity > 0
                                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                            group by 1,2,3,4,5,6,7
                        ) x
                        INNER JOIN tr_customer_transfer y ON (
                            y.id_customer_from = x.i_supplier AND y.f_jasa = TRUE AND y.f_status = TRUE AND y.id_customer = '$key->id_customer'
                        )
                        INNER JOIN tr_customer z ON (z.id = y.id_customer)
                        LEFT JOIN (
                            SELECT a.id_referensi_makloon, a.tabel_reff_makloon, sum(b.n_quantity) as n_quantity, array_agg(c.i_product_base) AS i_product_spb
                            FROM tm_spb a
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id)
                            INNER JOIN tr_product_base c ON (c.id = b.id_product)
                            WHERE a.id_company = $key->id_company AND a.id_customer = $key->id_customer AND a.i_status IN ('1', '2', '3', '6')
                            GROUP BY 1,2
                        ) s ON (s.id_referensi_makloon = x.id_referensi_makloon and x.table_reff = s.tabel_reff_makloon),
                        LATERAL (SELECT ARRAY(
                            SELECT unnest(x.i_product)
                            EXCEPT
                            SELECT unnest(s.i_product_spb)
                        ) AS i_product_exist) xxx
                        -- WHERE array_length(i_product_exist, 1) > 0 and coalesce(s.n_quantity,0) < x.n_quantity and x.n_quantity > 0
                        WHERE s.id_referensi_makloon is null --and array_length(i_product_exist, 1) > 0 and coalesce(s.n_quantity,0) < x.n_quantity and x.n_quantity > 0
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
                    id_referensi_makloon,
                    table_reff,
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
                id_referensi_makloon,
                table_reff,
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
            $id_referensi_makloon = $data['id_referensi_makloon'];
            $table_reff = $data['table_reff'];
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
                <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" class=\"custom-control-input\">
                <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                <input name=\"iop" . $i . "\" value=\"" . $i_op . "\" type=\"hidden\">
                <input name=\"id_referensi_makloon" . $i . "\" value=\"" . $id_referensi_makloon . "\" type=\"hidden\">
                <input name=\"e_table_reff" . $i . "\" value=\"" . $table_reff . "\" type=\"hidden\">
                <input name=\"dfrom\" value=\"" . $dfrom . "\" type=\"hidden\">
                <input name=\"dto\" value=\"" . $dto . "\" type=\"hidden\">
                <input name=\"idcustomer" . $i . "\" value=\"" . $id_customer . "\" type=\"hidden\">";
            }
            return $data;
        });
        $datatables->hide('id_customer');
        $datatables->hide('id_referensi_makloon');
        $datatables->hide('table_reff');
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
            WHERE y.id_company = $this->company AND y.f_status = 't' and y.f_jasa = 'f' /* AND y.id_company_from = '5' */ $where"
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
                            x.id_customer AS id_customer_new,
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
                                    array_agg(left(cc.i_product_id, 7)) as i_product,
                                    'distributor' AS db_name,
                                    '$key->id_customer' AS id_customer
                                FROM tm_po a
                                INNER JOIN tm_po_item c ON (c.i_po = a.i_po)
                                inner join tr_product cc on (c.i_product = cc.i_product)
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
                } elseif ($key->type_database == 'distributor') {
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
                            x.id_customer AS id_customer_new,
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
                            x.id_customer AS id_customer_new,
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
                            x.id_customer AS id_customer_new,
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
                                group by 1,2,3,4,5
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
                            x.i_op AS no,
                            x.i_supplier,
                            x.i_op,
                            x.d_op,
                            x.e_customer_name,
                            x.e_area,
                            x.e_op_remark,
                            '$key->db_name' as db_name,
                            '$key->id_customer' as id_customer,
                            '$key->id_customer' AS id_customer_new,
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
                } elseif ($key->type_database == 'produksi_op') {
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
                            z.id AS id_customer,
                            x.id_customer AS id_customer_new,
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
                                    f.i_customer_code AS kode_supplier,
                                    a.i_op_code AS i_no_op,
                                    a.d_op,
                                    a.i_op_ref AS e_keterangan,
                                    b.e_branch_city AS area,
                                    sum(c.n_count) n_order,
                                    array_agg(d.i_product) as i_product,
                                    '$key->db_name' AS db_name,
                                    '$key->id_customer' AS id_customer
                                FROM tm_op a
                                inner join tm_op_item c on c.i_op = a.i_op
                                inner join tr_product_motif d on d.i_product_motif = c.i_product
                                INNER JOIN tr_branch b ON (b.i_branch_code = a.i_branch)
                                INNER JOIN tr_customer f ON (f.i_customer = a.i_customer)
                                INNER JOIN tr_areads e ON (e.i_areads = b.i_code)
                                WHERE a.f_op_cancel = 'f'
                                and c.n_count > 0 $and
                                group by 1,2,3,4,5 ORDER BY a.i_op_code ASC $$) AS get_op ( i_supplier varchar,
                                i_op varchar,
                                d_op date,
                                e_op_remark varchar,
                                e_area varchar,
                                n_order numeric,
                                i_product _varchar,
                                db_name varchar,
                                id_customer integer)
                            ) AS x
                        INNER JOIN tr_customer_transfer y ON (y.db_name = '$key->db_name' AND y.f_status = TRUE AND y.id_customer = '$key->id_customer')
                        INNER JOIN tr_customer z ON (z.i_customer = x.i_supplier AND z.id_company = $this->company)
                        LEFT JOIN (
                            SELECT a.i_referensi, sum(b.n_quantity) as n_quantity, array_agg(c.i_product_base) AS i_product
                            FROM tm_spb a
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id)
                            INNER JOIN tr_product_base c ON (c.id = b.id_product)
                            WHERE a.id_company = $this->company AND a.i_status IN ('1', '2', '3', '6')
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
                } else {
                    $sql = "SELECT
                                0 AS no,
                                0 AS i_supplier,
                                '' AS i_op,
                                null AS d_op,
                                'Tidak Ada OP' AS e_customer_name,
                                '' AS e_area,
                                '' AS e_op_remark,
                                '' AS db_name,
                                '0' AS id_customer,
                                '0' AS id_customer_new,
                                '$dfrom' AS dfrom,
                                '$dto' AS dto,
                                '$folder' AS folder,
                                '$i_menu' AS i_menu
                                ";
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
                    id_customer_new,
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
                id_customer_new,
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
            $id_customer_new = $data['id_customer_new'];
            $e_customer_name = $data['e_customer_name'];
            $db_name = $data['db_name'];
            $folder = $data['folder'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $id_closing = $data['id_closing'];
            $data = '';
            if (check_role($i_menu, 1) && $id_closing == null && $e_customer_name != 'Tidak Ada OP') {
                $data .= "
                <label class=\"custom-control custom-checkbox\">
                <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" class=\"custom-control-input\">
                <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                <input name=\"iop" . $i . "\" value=\"" . $i_op . "\" type=\"hidden\">
                <input name=\"dfrom\" value=\"" . $dfrom . "\" type=\"hidden\">
                <input name=\"dto\" value=\"" . $dto . "\" type=\"hidden\">
                <input name=\"idcustomer" . $i . "\" value=\"" . $id_customer . "\" type=\"hidden\">
                <input name=\"idcustomer_new" . $i . "\" value=\"" . $id_customer_new . "\" type=\"hidden\">";
            }
            return $data;
        });
        $datatables->hide('id_customer');
        $datatables->hide('id_customer_new');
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

    public function datadetail($idcustomer, $iop, $dfrom, $dto, $idcustomerx)
    {
        $i_periode_mutasi = date('Ym');
        $dfrom_mutasi = date('Y-m-01');
        $dto_mutasi = date('Y-m-t');

        $and = "AND a.i_op IN (" . $iop . ")";
        $query = $this->db->query("SELECT * FROM tr_customer_transfer WHERE id_customer = $idcustomer AND f_jasa = 'f' AND f_status = 't'", FALSE);


        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                // var_dump($key->type_database); die();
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
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna, */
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
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (LEFT(a.i_product_base,7) = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                } elseif ($key->type_database == 'distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna, */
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
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (LEFT(a.i_product_base,7) = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,*/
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
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, LEFT(c.i_product_supplier,7) AS i_product, sum(b.n_order) n_order, $idcustomer AS id_customer,
                                    sum (n_order) /* over(PARTITION BY LEFT(b.i_product, 7)) */ AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op AND a.i_company = b.i_company)
                                inner join tr_product_company c on c.i_company = b.i_company and c.i_product = b.i_product
                                WHERE a.f_op_cancel = 'f' AND a.i_company = '$key->id_company_from' AND a.i_supplier_id = '$key->id_customer_from' $and
                                group by 1,2,3,4,5
                                ORDER BY a.i_op, 5 ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            /* LEFT JOIN (
                                SELECT DISTINCT ON (i_product_base) i_product_base, e_product_basename, i_kode_group_barang, id_company, f_status, i_color, id
                                FROM tr_product_base
                                WHERE id_company = $this->id_company AND f_status = 't'
                            ) a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true) */
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */  and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna, */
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
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base,id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */  and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                                trim(TRAILING '00' FROM (round(x.n_order / count(a.id) OVER (PARTITION BY x.i_op, a.id_company, a.i_product_base), 2))::TEXT)::NUMERIC
                                ELSE 0
                            END AS n_order_warna,*/
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,*/
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            l1.n_order_warna,
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                select distinct
                                    a.i_op,
                                    a.d_op,
                                    b.e_remark as e_op_remark,
                                    d.i_area as i_area,
                                    e.i_material as i_product,
                                    b.i_material_supplier as i_material_supplier,
                                    sum(b.n_quantity) over(partition by a.i_op, b.i_material_supplier) as n_order,
                                    $idcustomer as id_customer,
                                    sum (n_quantity) over(partition by a.i_op, b.i_material_supplier) as total_qty_order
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
                            LEFT JOIN tr_product_base a ON (upper(a.i_product_base) = upper(COALESCE(trim(x.i_material_supplier), trim(x.i_product))) AND a.id_company = $this->id_company AND a.f_status = TRUE)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT /* DISTINCT ON (id_product_base,id_harga_kode) */ id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                } elseif ($key->type_database == 'produksi_op') {
                    $and = "AND a.i_op_code IN (" . $iop . ")";
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, 0 AS fc, a.id AS id_product_base, concat(a.e_product_basename,' ~ ', s.e_size_name) AS e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.total_qty_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op_code AS i_no_op, a.d_op, a.i_op_ref AS e_keterangan, f.e_branch_city AS kota, d.i_product, b.n_count AS n_qty, $idcustomerx AS id_customer,
                                    sum (n_count) over(PARTITION BY LEFT(d.i_product, 7)) AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op)
                                inner join tr_customer c on c.i_customer = a.i_customer
                                INNER JOIN tr_branch f ON (f.i_branch_code = a.i_branch)
                                INNER JOIN tr_areads r ON (r.i_areads = f.i_code)
                                inner join tr_product_motif d on d.i_product_motif = b.i_product
                                WHERE a.f_op_cancel = 'f' $and
                                ORDER BY a.i_op_code , b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            LEFT JOIN tr_size s ON (s.id = a.id_size)
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company) AND d.id_area = b.id)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base,id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */  and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                }
            }
        }
    }

    public function datadetailperwarna($idcustomer, $iop, $dfrom, $dto)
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
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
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
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company)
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
                } elseif ($key->type_database == 'distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif,
                            'TIDAK ADA' AS e_product_motifname
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, b.i_product AS i_product, b.n_order, $idcustomer AS id_customer,
                                    sum (n_order) over(PARTITION BY LEFT(b.i_product, 7)) AS total_qty_order
                                FROM tm_op a INNER JOIN tm_op_item b ON (b.i_op = a.i_op) WHERE a.f_op_cancel = 'f' AND a.i_supplier = '$key->id_customer_from' $and
                                ORDER BY a.i_op, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company)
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
                            SELECT DISTINCT x.i_op, x.d_op, x.e_op_remark, x.i_area, left(x.i_product,7) as i_product, x.n_order, x.id_customer, x.i_product_motif, x.e_product_motifname, x.total_qty_order, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.i_product_base_original as i_product_base, a.e_product_basename, a.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, left(d.i_product_supplier,7)||c.e_product_motifname AS i_product, b.n_order, $idcustomer AS id_customer, b.i_product_motif, replace(c.e_product_motifname, 'STD', 'TIDAK ADA') e_product_motifname,
                                    sum (n_order) over(PARTITION BY left(b.i_product,7)||c.e_product_motifname) AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op AND a.i_company = b.i_company)
                                INNER JOIN tr_product_motif c on (c.i_product = b.i_product and c.i_product_motif = b.i_product_motif)
                                inner join tr_product_company d on d.i_company = b.i_company and d.i_product = b.i_product
                                WHERE a.f_op_cancel = 'f' AND a.i_company = '$key->id_company_from' AND a.i_supplier_id = '$key->id_customer_from' $and
                                ORDER BY a.i_op, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, i_product_motif varchar(5), e_product_motifname varchar(100), total_qty_order numeric
                                )
                            ) AS x
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND $this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            LEFT JOIN (
                                select a.id, a.i_product_base||co.e_color_name as i_product_base, a.i_product_base as i_product_base_original, a.e_product_basename, a.id_company, a.f_status, co.e_color_name, a.i_kode_group_barang
                                from tr_product_base a
                                inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            ) a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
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
                        ) AS op ORDER by i_op asc, i_product asc, e_color_name asc"
                    );
                } elseif ($key->type_database == 'produksi_jadul') {
                    $and = "AND a.i_no_op IN (" . $iop . ")";
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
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
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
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
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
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
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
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
                }
            }
        }
    }

    public function datadetailmakloonjasa($idcustomer, $referensi_makloon, $dfrom, $dto)
    {
        $i_periode_mutasi = date('Ym');
        $dfrom_mutasi = date('Y-m-01');
        $dto_mutasi = date('Y-m-t');

        $query = $this->db->query("SELECT * FROM tr_customer_transfer WHERE id_customer = $idcustomer and f_jasa = 't'", FALSE)->row();

        $sql = <<<SQL
            SELECT op.id, op.i_op, op.d_op, op.e_op_remark, op.i_product_customer as i_product, round(sum(op.n_order_warna),2) n_order_warna, op.id_product_base, op.e_product_basename, op.e_color_name , op.i_area, op.id_area, op.e_customer_name, op.i_product_base,
            coalesce(op.v_price,0) as v_price, coalesce(op.v_price_transfer,0) as v_price_transfer, CASE WHEN op.v_price_transfer <> coalesce(op.v_price,0) THEN 'Harga Tidak Sesuai' ELSE 'Harga Sesuai' END AS e_status_harga, CASE WHEN op.v_price_transfer <> coalesce(op.v_price,0) THEN 'f' ELSE 't' END AS f_status_harga,
            op.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir, op.table_reff, to_char(d_op, 'dd-mm-yyyy') AS d_referensi
            FROM (
                SELECT x.id, x.i_op, x.d_op, x.e_op_remark, x.i_product_customer, sum(x.n_order_warna) n_order_warna, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.i_area, b.id AS id_area, d.e_customer_name, a.i_product_base,
                coalesce(c.v_price,0) as v_price, x.v_price as v_price_transfer, CASE WHEN x.v_price <> coalesce(c.v_price,0) THEN 'Harga Tidak Sesuai' ELSE 'Harga Sesuai' END AS e_status_harga, CASE WHEN x.v_price <> coalesce(c.v_price,0) THEN 'f' ELSE 't' END AS f_status_harga,
                b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir, table_reff
                FROM (
                    SELECT * FROM (
                        select
                            a.id,
                            a.i_document AS i_op,
                            a.d_document AS d_op,
                            coalesce(ab.e_remark_gudang, ab.e_remark, a.e_remark) as e_op_remark,
                            f.id as id_product_base,
                            f.i_product_base as i_product,
                            g.id as id_product_customer,
                            mm.i_material as i_product_customer,
                            sum(ab.n_quantity) as n_order_warna,
                            ab.v_price,
                            'tm_order_makloon_material' AS table_reff
                        FROM tm_order_makloon_material a
                        inner join tm_order_makloon_material_item ab ON (ab.id_document = a.id)
                        inner join tr_supplier b ON (b.id = a.id_supplier)
                        inner join tr_type_makloon c on (c.id = a.id_type_makloon)
                        INNER JOIN tr_material mm ON (mm.id = ab.id_material)
                        left join tr_product_base_mapping_makloon e ON (e.id_company_customer = $query->id_company_from and ab.id_material = e.id_product_customer AND e.e_tabel_name = 'tr_material')
                        left join tr_type_makloon d on (d.id = e.id_type_makloon AND c.e_type_makloon_name = d.e_type_makloon_name)
                        left JOIN tr_product_base f ON (f.id = e.id_product_base)
                        left JOIN tr_material g ON (g.id = e.id_product_customer)
                        WHERE ab.n_quantity > 0
                        group by 1,2,3,4,5,6,7,8,10
                        UNION ALL
                        select
                            a.id,
                            a.i_document AS i_op,
                            a.d_document AS d_op,
                            a.e_remark as e_op_remark,
                            f.id as id_product_base,
                            f.i_product_base as i_product,
                            g.id as id_product_customer,
                            bs.i_product_base as i_product_customer,
                            sum(ab.n_quantity) as n_order_warna,
                            ab.v_price,
                            'tm_order_makloon_barang_jadi' AS table_reff
                        FROM tm_order_makloon_barang_jadi a
                        inner join tm_order_makloon_barang_jadi_item ab ON (ab.id_document = a.id)
                        inner join tr_supplier b ON (b.id = a.id_supplier)
                        inner join tr_type_makloon c on (c.id = a.id_type_makloon)
                        inner join tr_product_base bs on (bs.id = ab.id_product_base)
                        left join tr_product_base_mapping_makloon e ON (e.id_company_customer = $query->id_company_from and ab.id_product_base = e.id_product_customer AND e.e_tabel_name = 'tr_product_base')
                        left join tr_type_makloon d on (d.id = e.id_type_makloon AND c.e_type_makloon_name = d.e_type_makloon_name)
                        left JOIN tr_product_base f ON (f.id = e.id_product_base)
                        left JOIN tr_product_base g ON (g.id = e.id_product_customer)
                        WHERE ab.n_quantity > 0
                        group by 1,2,3,4,5,6,7,8,10
                        UNION ALL
                        select
                            a.id,
                            a.i_document AS i_op,
                            a.d_document AS d_op,
                            a.e_remark as e_op_remark,
                            f.id as id_product_base,
                            f.i_product_base as i_product,
                            g.id as id_product_customer,
                            g.i_panel as i_product_customer,
                            sum(ab.n_quantity) as n_order_warna,
                            ab.v_price,
                            'tm_order_makloon_panel' AS table_reff
                        FROM tm_order_makloon_panel a
                        inner join tm_order_makloon_panel_item ab ON (ab.id_document = a.id)
                        inner join tr_supplier b ON (b.id = a.id_supplier)
                        inner join tr_type_makloon c on (c.id = a.id_type_makloon)
                        left join tr_product_base_mapping_makloon e ON (e.id_company_customer = $query->id_company_from and ab.id_panel_item = e.id_product_customer AND e.e_tabel_name = 'tm_panel_item')
                        left join tr_type_makloon d on (d.id = e.id_type_makloon AND c.e_type_makloon_name = d.e_type_makloon_name)
                        left JOIN tr_product_base f ON (f.id = e.id_product_base)
                        left JOIN tm_panel_item g ON (g.id = e.id_product_customer)
                        WHERE ab.n_quantity > 0
                        group by 1,2,3,4,5,6,7,8,10
                    ) a
                    WHERE a.id::varchar||table_reff IN ($referensi_makloon)
                ) AS x
                LEFT JOIN tr_product_base a ON (a.id = x.id_product_base)
                LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                INNER JOIN tr_customer d ON (d.id = $query->id_customer)
                INNER JOIN tr_area b ON (b.id = d.id_area)
                /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                left JOIN (
                    SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, d_akhir, v_price, id_jenis_barang_keluar
                    FROM tr_harga_jualbrgjd
                    WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                    ORDER BY 1,2 asc, 3 desc
                ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1')
                where a.id not in (
                    select a.id_product from tm_spb_item a
                    inner join tm_spb b on b.id = a.id_document
                    where a.id_company = $query->id_company and e_jenis_spb = 'Jasa' and id_referensi_makloon::varchar||tabel_reff_makloon IN ($referensi_makloon) and id_customer = $query->id_customer and i_status in ('1','2','3','6')
                )
                group by 1,2,3,4,5,7,8,9,10,11,12,13,14,15,16,17,18,19,20
            ) AS op
            group by 1,2,3,4,5,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21
            ORDER by i_op asc, i_product_base asc, e_color_name asc
        SQL;

        return $this->db->query($sql);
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

        $sql = <<<SQL
            select id, i_referensi from tm_spb where i_referensi = '$iopref' and id_customer = $idcustomer and id_company = $this->company and i_status in ('1','2','3', '6') AND i_promo IS NULL
        SQL;

        return $this->db->query($sql, FALSE);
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

    public function insertheader_salesforce($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomername, $idarea, $idsales, $ireferensi, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp, $idharga, $etypespb, $id_jenis_barang_keluar, $nppn, $i_area_distributor, $f_spb_stockdaerah, $idcompany, $i_spb_reff, $id_area_item = null)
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
            'f_spb_stockdaerah' => $f_spb_stockdaerah,
            'id_area_item' => $id_area_item
        );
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

    public function group_barang($id_company)
    {
        $sql = "SELECT * FROM tr_group_barang WHERE id_company = $id_company AND f_jual = 't'";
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

    public function get_promo()
    {
        return $this->db->query("SELECT id_promo, i_promo_code, e_promo_name FROM tm_promo WHERE id_company = $this->id_company AND f_status = FALSE AND current_date BETWEEN d_promo_start AND d_promo_finish ;");
    }

    public function refresh_ulang($id)
    {
        $sql = "DELETE FROM tm_menu_approve WHERE i_document = $id AND e_database = 'tm_spb'";
        $this->db->query($sql);

        $this->db->query("UPDATE tm_spb SET i_status = '1', e_approve = NULL, d_approve = NULL, i_approve_urutan = 1 WHERE id = '$id';");
    }

    public function is_valid_3_days($id)
    {
        $sql = <<<SQL
            SELECT
                CASE
                    WHEN a.d_document < NOW() - interval '3 days' THEN 't'
                    ELSE 'f'
                END AS is_expired
            FROM tm_spb a
            INNER JOIN tr_customer_transfer b ON b.id_company = a.id_company AND b.id_customer = a.id_customer
            LEFT JOIN tm_order_makloon_material c ON c.i_document = a.i_referensi
                AND c.id_company = b.id_company_from
                AND c.id_supplier = b.id_customer_from::int
                AND c.i_status = '6'
            LEFT JOIN tm_order_makloon_barang_jadi d ON d.i_document = a.i_referensi
                AND d.id_company = b.id_company_from
                AND d.id_supplier = b.id_customer_from::int
                AND d.i_status = '6'
            WHERE a.id = $id AND (c.i_document IS NOT NULL OR d.i_document IS NOT NULL)
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1 && @$query->row()->is_expired == 't') {
            // break the process
            $data = [
                'error' => [
                    'message' => 'Revisi dan Batal maksimal 3 hari dari tanggal penerimaan!'
                ]
            ];
            echo json_encode($data);
            die();
        }
    }

    /** ambil semua data OP lain sesuai customer terpilih untuk estimasi pembuata OB
     * $params = array of array
     */
    public function datadetail_pending($idcustomer, $iop, $dfrom, $dto, $idcustomerx, $params = [])
    {
        $i_periode_mutasi = date('Ym');
        $dfrom_mutasi = date('Y-m-01');
        $dto_mutasi = date('Y-m-t');

        $and = "AND a.i_op IN (" . $iop . ")";
        $query = $this->db->query("SELECT * FROM tr_customer_transfer WHERE id_customer = $idcustomer AND f_jasa = 'f' AND f_status = 't'", FALSE);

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

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                // var_dump($key->type_database); die();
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
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna, */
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
                                WHERE a.f_po_cancel = 'f' AND a.i_supplier = '$key->id_customer_from'
                                    AND a.i_po_id NOT IN ($param_i_op)
                                    AND to_char(a.d_po, 'YYYYMM') IN ($param_periode)
                                    AND LEFT(c.i_product_id, 7) IN ($param_i_product)
                                ORDER BY a.i_po, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                } elseif ($key->type_database == 'distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna, */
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
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,*/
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
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, LEFT(c.i_product_supplier,7) AS i_product, sum(b.n_order) n_order, $idcustomer AS id_customer,
                                    sum (n_order) /* over(PARTITION BY LEFT(b.i_product, 7)) */ AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op AND a.i_company = b.i_company)
                                inner join tr_product_company c on c.i_company = b.i_company and c.i_product = b.i_product
                                WHERE a.f_op_cancel = 'f' AND a.i_company = '$key->id_company_from' AND a.i_supplier_id = '$key->id_customer_from'
                                    AND a.i_op NOT IN ($param_i_op)
                                    AND to_char(a.d_op, 'YYYYMM') IN ($param_periode)
                                    AND LEFT(c.i_product_supplier,7) IN ($param_i_product)
                                group by 1,2,3,4,5
                                ORDER BY a.i_op, 5 ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company AND $this->id_company = ANY(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base, id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */  and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna, */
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
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base,id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */  and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                                trim(TRAILING '00' FROM (round(x.n_order / count(a.id) OVER (PARTITION BY x.i_op, a.id_company, a.i_product_base), 2))::TEXT)::NUMERIC
                                ELSE 0
                            END AS n_order_warna,*/
                            /* trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,*/
                            /* trim(TRAILING '00' FROM (
                                round(x.total_qty_order / count(x.i_product) OVER (PARTITION BY x.i_product, co.e_color_name), 2)
                                )::TEXT
                            )::NUMERIC AS n_order_warna, */
                            l1.n_order_warna,
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                select distinct
                                    a.i_op,
                                    a.d_op,
                                    a.e_remark as e_op_remark,
                                    d.i_area as i_area,
                                    e.i_material as i_product,
                                    b.i_material_supplier as i_material_supplier,
                                    sum(b.n_quantity) over(partition by a.i_op, b.i_material_supplier) as n_order,
                                    $idcustomer as id_customer,
                                    sum (n_quantity) over(partition by a.i_op, b.i_material_supplier) as total_qty_order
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
                            LEFT JOIN tr_product_base a ON (upper(a.i_product_base) = upper(COALESCE(trim(x.i_material_supplier), trim(x.i_product))) AND a.id_company = $this->id_company AND a.f_status = TRUE)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base,id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */ and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                                where a.id_company = $this->id_company and e_jenis_spb = 'Transfer'
                                and i_referensi IN ($param_i_op)  and id_customer = $idcustomer and i_status in ('1','2','3','6')
                            )
                        ) AS op ORDER by i_op asc, scale(n_order_warna) desc, i_product asc, e_color_name asc"
                    );
                } elseif ($key->type_database == 'produksi_op') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, 0 AS fc, a.id AS id_product_base, concat(a.e_product_basename,' ~ ', s.e_size_name) AS e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name, a.i_product_base,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            CASE
                                WHEN a.id IS NOT NULL THEN
                                    trim(trailing '00' FROM (round(x.total_qty_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric
                                ELSE 0
                            END AS n_order_warna,
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op_code AS i_no_op, a.d_op, a.i_op_ref AS e_keterangan, f.e_branch_city AS kota, d.i_product, b.n_count AS n_qty, $idcustomerx AS id_customer,
                                    sum (n_count) over(PARTITION BY LEFT(d.i_product, 7)) AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op)
                                inner join tr_customer c on c.i_customer = a.i_customer
                                INNER JOIN tr_branch f ON (f.i_branch_code = a.i_branch)
                                INNER JOIN tr_areads r ON (r.i_areads = f.i_code)
                                inner join tr_product_motif d on d.i_product_motif = b.i_product
                                WHERE a.f_op_cancel = 'f'
                                    AND a.i_op_code NOT IN ($param_i_op)
                                    AND to_char(a.d_op, 'YYYYMM') IN ($param_periode)
                                    AND d.i_product IN ($param_i_product)
                                ORDER BY a.i_op_code , b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            LEFT JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            LEFT join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            LEFT JOIN tr_size s ON (s.id = a.id_size)
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            INNER JOIN tr_area b ON ($this->id_company = any(b.id_company) AND d.id_area = b.id)
                            /* left JOIN tr_harga_jualbrgjd c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and c.d_berlaku <= x.d_op and CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END >= x.d_op  AND id_jenis_barang_keluar = '1') */
                            left JOIN (
                                SELECT DISTINCT ON (id_product_base,id_harga_kode) id_product_base, id_harga_kode, d_berlaku, coalesce(d_akhir, current_date) as d_akhir, v_price, id_jenis_barang_keluar
                                FROM tr_harga_jualbrgjd
                                WHERE id_company = $this->id_company /* AND i_status = '6' */  and f_status = 't'
                                ORDER BY 1,2 asc, 3 desc
                            ) c ON (c.id_product_base = a.id AND c.id_harga_kode = d.id_harga_kode and x.d_op between c.d_berlaku and c.d_akhir AND id_jenis_barang_keluar = '1')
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
                }
            }
        }
    }

    public function get_i_op_all($periode, $idcustomer, $current_i_op = [])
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

    public function datadetailperwarna_pending($idcustomer, $iop, $dfrom, $dto, $params = [])
    {
        $i_periode_mutasi = date('Ym');
        $dfrom_mutasi = date('Y-m-01');
        $dto_mutasi = date('Y-m-t');

        $and = "AND a.i_op IN (" . $iop . ")";
        $query = $this->db->query("SELECT * FROM tr_customer_transfer WHERE id_customer = $idcustomer and f_jasa = 'f'", FALSE);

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

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                if ($key->type_database == 'erp_distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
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
                                WHERE a.f_po_cancel = 'f' AND a.i_supplier = '$key->id_customer_from'
                                    AND a.i_po_id IN ($param_i_op)
                                    AND to_char(a.d_po, 'YYYYMM') IN ($param_periode)
                                    AND LEFT(c.i_product_id, 7) IN ($param_i_product)
                                ORDER BY a.i_po, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company)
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
                } elseif ($key->type_database == 'distributor') {
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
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
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, total_qty_order numeric
                                )
                            ) AS x
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND a.id_company =  $this->id_company)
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
                            SELECT DISTINCT x.i_op, x.d_op, x.e_op_remark, x.i_area, left(x.i_product,7) as i_product, x.n_order, x.id_customer, x.i_product_motif, x.e_product_motifname, x.total_qty_order, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.i_product_base_original as i_product_base, a.e_product_basename, a.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            case when a.i_kode_group_barang <> 'GRB0003' then 'f' else 't' end as f_is_brg_jadi,
                            COALESCE(f.n_saldo_akhir,0) - COALESCE(h.n_quantity_sj,0) AS n_stock_outstanding,
                            COALESCE(f.n_saldo_akhir,0) as saldo_akhir,
                            coalesce(i.n_quantity_op, x.total_qty_order) as n_op_kumulatif,
                            coalesce(i.n_quantity_do,0) as n_do_kumulatif
                            FROM (
                                SELECT * FROM dblink('host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                                $$
                                SELECT a.i_op, a.d_op, a.e_op_remark, a.i_area, left(d.i_product_supplier,7)||c.e_product_motifname AS i_product, b.n_order, $idcustomer AS id_customer, b.i_product_motif, replace(c.e_product_motifname, 'STD', 'TIDAK ADA') e_product_motifname,
                                    sum (n_order) over(PARTITION BY left(b.i_product,7)||c.e_product_motifname) AS total_qty_order
                                FROM tm_op a
                                INNER JOIN tm_op_item b ON (b.i_op = a.i_op AND a.i_company = b.i_company)
                                INNER JOIN tr_product_motif c on (c.i_product = b.i_product and c.i_product_motif = b.i_product_motif)
                                inner join tr_product_company d on d.i_company = b.i_company and d.i_product = b.i_product
                                WHERE a.f_op_cancel = 'f' AND a.i_company = '$key->id_company_from' AND a.i_supplier_id = '$key->id_customer_from'
                                    AND a.i_op NOT IN ($param_i_op)
                                    AND to_char(a.d_op, 'YYYYMM') IN ($param_periode)
                                    AND LEFT(d.i_product_supplier,7) IN ($param_i_product)
                                ORDER BY a.i_op, b.i_product ASC
                                $$
                                ) AS get_op (
                                    i_op varchar(50), d_op date, e_op_remark CHARACTER VARYING(100), i_area CHARACTER VARYING(255), i_product CHARACTER VARYING(20),
                                    n_order NUMERIC, id_customer integer, i_product_motif varchar(5), e_product_motifname varchar(100), total_qty_order numeric
                                )
                            ) AS x
                            INNER JOIN tr_area b ON (b.i_area = x.i_area AND $this->id_company = any(b.id_company))
                            INNER JOIN tr_customer d ON (d.id = x.id_customer)
                            LEFT JOIN (
                                select a.id, a.i_product_base||co.e_color_name as i_product_base, a.i_product_base as i_product_base_original, a.e_product_basename, a.id_company, a.f_status, co.e_color_name, a.i_kode_group_barang
                                from tr_product_base a
                                inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
                            ) a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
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
                        ) AS op ORDER by i_op asc, i_product asc, e_color_name asc"
                    );
                } elseif ($key->type_database == 'produksi_jadul') {
                    $and = "AND a.i_no_op IN (" . $iop . ")";
                    return $this->db->query(
                        "SELECT *, to_char(d_op, 'dd-mm-yyyy') AS d_referensi FROM (
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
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
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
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
                            SELECT DISTINCT ON (id_product_base, i_op) x.*, coalesce(e.n_quantity_sisa, 0) AS fc, a.id AS id_product_base, a.e_product_basename, co.e_color_name , b.id AS id_area, d.e_customer_name,
                            coalesce(c.v_price,0) as v_price, b.e_area, CASE WHEN d_akhir ISNULL THEN '9999-12-31' ELSE d_akhir END AS d_akhir ,
                            trim(trailing '00' FROM (round(x.n_order / count(a.id) over (partition by x.i_op, a.id_company, a.i_product_base),2))::text)::numeric as n_order_warna,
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
                            INNER JOIN tr_product_base a ON (a.i_product_base = x.i_product AND a.id_company =  $this->id_company and a.f_status = true)
                            inner join tr_color co on (a.i_color = co.i_color and a.id_company = co.id_company)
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
                }
            }
        }
    }

    public function get_data_om($id)
    {
        $sql = <<<SQL
            SELECT a.id_referensi_makloon AS id_referensi_makloon, a.tabel_reff_makloon AS e_table_name FROM tm_spb a WHERE a.id = $id;
        SQL;

        return $this->db->query($sql);
    }

    public function get_company_customer($id_om, $e_table_name)
    {
        $sql = <<<SQL
            SELECT b.*
            FROM tm_spb a
            LEFT JOIN tm_order_makloon_barang_jadi c ON c.id = a.id_referensi_makloon AND a.tabel_reff_makloon = 'tm_order_makloon_barang_jadi'
            LEFT JOIN tm_order_makloon_material d ON d.id = a.id_referensi_makloon AND a.tabel_reff_makloon = 'tm_order_makloon_material'
            INNER JOIN public.company b ON b.id = coalesce(c.id_company, d.id_company)
            WHERE a.id_referensi_makloon = $id_om AND a.tabel_reff_makloon = '$e_table_name';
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
                                FROM tm_spb a
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve_keuangan AND u.f_status = 't' AND u.id_company = a.id_company
                                WHERE a.id_referensi_makloon = $id_om AND a.tabel_reff_makloon = 'tm_order_makloon_barang_jadi'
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
                                FROM tm_spb a
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve_keuangan AND u.f_status = 't' AND u.id_company = a.id_company
                                WHERE a.id_referensi_makloon = $id_om AND a.tabel_reff_makloon = 'tm_order_makloon_material'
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
}
/* End of file Mmaster.php */
