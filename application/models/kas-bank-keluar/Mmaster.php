<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $dfrom, $dto, $i_area, $i_pv_type)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
        if ($i_area == 'all') {
            $and = "AND a.i_area IN (SELECT id_area FROM public.tm_user_area_kas WHERE id_company = '$this->id_company' AND username = '$this->username')";
        } else {
            $and = "AND a.i_area = '$i_area' ";
        }
        if ($i_pv_type == 'all') {
            $or = "AND a.i_pv_type IN (SELECT i_pv_type FROM public.tm_user_kas_pv WHERE username = '$this->username' AND i_company = '$this->id_company')";
        } else {
            $or = "AND a.i_pv_type = '$i_pv_type' ";
        }
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                ROW_NUMBER() OVER () AS NO,
                a.i_pv as id,
                a.i_pv_id,
                to_char(a.d_pv, 'dd-mm-yyyy') as d_pv,
                cc.i_coa,
                CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name, ' ~ ',e_nomor_rekening),cc.e_coa_name) ELSE coalesce(ab.e_bank_name,cc.e_coa_name) END AS e_coa_name,
                '[' || b.i_area || '] - ' || b.e_area AS e_area,
                v_pv AS v_jumlah,
                coalesce(aa.v_pv_saldo, 0) AS v_pv_saldo,
                a.i_status,
                c.e_status_name,
                c.label_color,
                f.i_level,
                l.e_level_name,
                n_print,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder
            FROM tm_pv a
            LEFT JOIN tr_bank_coa ab ON (ab.id_coa = a.i_coa AND ab.id_area = a.i_area AND a.i_company = ab.id_company AND a.d_pv BETWEEN ab.d_berlaku_awal AND ab.d_berlaku_akhir)
            INNER JOIN tr_coa cc ON (cc.id = a.i_coa)
            LEFT JOIN (
                SELECT i_pv, sum(v_pv) - sum(v_pv_saldo) AS v_pv_saldo FROM tm_pv_item GROUP BY 1 ORDER BY 1
            ) aa ON (aa.i_pv = a.i_pv)
            INNER JOIN tr_area b ON (a.i_area = b.id)
            INNER JOIN tr_status_document c ON (a.i_status = c.i_status)
            LEFT JOIN public.tr_pv_type d ON (d.i_pv_type = a.i_pv_type)
            LEFT JOIN tr_menu_approve f ON (
                a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu'
            )
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu g ON (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_pv, 'yyyymm'))
            WHERE
                a.i_company = '$this->id_company' AND a.i_status <> '5'AND a.d_pv BETWEEN '$dfrom' AND '$dto'
                $and $or
            ORDER BY CASE WHEN a.i_status='2' THEN 0 ELSE 1 END, a.i_pv_id DESC"
        );

        $datatables->edit('v_jumlah', function ($data) {
            return number_format($data['v_jumlah'], 2);
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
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
            $v_pv_saldo = $data['v_pv_saldo'];
            $closing       = $data['id_closing'];
            $periode_pv = formatYm($data['d_pv']);
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }
            if ($closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"all\"); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }

                if (check_role($i_menu, 8)  && ($i_status == '6') && $v_pv_saldo <= 0 /* && $periode_pv <= get_periode_aktif() */) {
                    $data .= "<a href=\"#\" title='Reset Status' onclick='refresh_ulang(\"" . encrypt_url($id) . "\"); return false;'><i class='ti-reload mr-3 text-info fa-lg'></i></a>";
                }
            }

            if (check_role($i_menu, 5)) {
                if ($i_status == '6' or $i_status == '4') {
                    $id = encrypt_url($id);
                    $data .= "<a href=\"#\" title='Cetak Voucher' onclick='cetak(\"$id\"); return false;'><i class='ti-printer fa-lg mr-3 text-warning'></i></a>";
                    // $data .= "<a href=\"" . base_url($folder . '/cform/cetak/' . encrypt_url($id)) . "\" title='Print' target='_blank'><i class='ti-printer text-warning mr-3 fa-lg'></i></a>";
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
        $datatables->hide('v_pv_saldo');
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
            AND id IN (SELECT id_area FROM public.tm_user_area_kas WHERE id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY 2,3"
        );
    }

    public function get_area($cari)
    {
        return $this->db->query(
            "SELECT id, i_area, e_area FROM tr_area WHERE f_status = 't'
            AND '$this->id_company' = any(id_company)
            AND (i_area ILIKE '%$cari%' OR e_area ILIKE '%$cari%')
            ORDER BY 2,3"
        );
    }

    public function pvtype()
    {
        return $this->db->query(
            "SELECT DISTINCT i_pv_type, i_pv_type_id , initcap(e_pv_type_name) AS e_pv_type_name
            FROM tr_pv_type
            WHERE i_company = '$this->id_company' AND f_pv_type_active = 'true'
            AND i_pv_type IN (SELECT i_pv_type FROM tm_user_kas_pv WHERE username = '$this->username' AND i_company = '$this->id_company')
            ORDER BY 3 ASC"
        );
    }

    public function get_type($cari, $i_area)
    {
        return $this->db->query(
            "SELECT DISTINCT i_pv_type, i_pv_type_id, initcap(e_pv_type_name) AS e_pv_type_name
            FROM public.tr_pv_type a
            INNER JOIN tr_coa c ON (c.id_kas_type = a.id_kas_type AND a.i_coa_group = c.i_coa_ledger)
            INNER JOIN tr_bank_coa d ON (d.id_coa = c.id AND c.id_kas_type = d.id_kas_type AND d.id_area = '$i_area' AND d.id_company = '$this->id_company')
            WHERE a.i_company = '$this->id_company' AND f_pv_type_active = 'true'
            AND (a.e_pv_type_name ILIKE '%$cari%' OR a.i_pv_type_id ILIKE '%$cari%')
            ORDER BY 3 ASC"
        );
    }

    public function coa_type($cari, $i_pv_type, $i_area, $date_document)
    {
        // return $this->db->query(
        //     "SELECT id as i_coa, i_coa as i_coa_id, e_coa_name
        //     FROM tr_coa a
        //     INNER JOIN tr_pv_type b ON (
        //         b.i_pv_type = '$i_pv_type' AND CASE WHEN b.f_kas_besar = TRUE THEN b.i_coa_group = a.i_coa ELSE b.i_coa_group = a.i_coa_ledger AND b.i_coa_group <> a.i_coa END
        //         /* b.i_coa_group = a.i_coa_ledger AND (b.i_coa_group <> a.i_coa AND b.i_pv_type = '$i_pv_type' */
        //     )
        //     WHERE
        //         (e_coa_name ILIKE '%$cari%' OR i_coa ILIKE '%$cari%')
        //         AND f_status = 'true'
        //     ORDER BY 2 ASC;"
        // );

        /* Perubahan ke Bank Cabang */
        return $this->db->query(
            "SELECT a.id as i_coa, a.i_coa as i_coa_id, CASE WHEN a.id_kas_type = 2 THEN concat(e_bank_name, ' ~ ',e_nomor_rekening) ELSE e_bank_name END AS e_coa_name, f_ayat_silang
            FROM tr_coa a
            INNER JOIN tr_bank_coa b ON (b.id_coa = a.id AND b.id_company = $this->id_company)
            INNER JOIN public.tr_pv_type c ON (c.id_kas_type = b.id_kas_type  AND CASE WHEN a.id_kas_type <> 2 THEN c.i_coa_group = a.i_coa_ledger ELSE TRUE END)
            WHERE (e_coa_name ILIKE '%$cari%' OR i_coa ILIKE '%$cari%') AND a.f_status = TRUE AND b.f_status = TRUE
            AND '$date_document' BETWEEN b.d_berlaku_awal AND b.d_berlaku_akhir
            AND b.id_area = '$i_area' AND c.i_pv_type = '$i_pv_type'
            ORDER BY 2 ASC;"
        );
    }

    public function reference_type($cari)
    {
        return $this->db->query(
            "SELECT
                i_pv_refference_type, e_pv_refference_type_name
            FROM
                tr_pv_refference_type
            WHERE
                (e_pv_refference_type_name ILIKE '%$cari%')
                AND i_company = '$this->id_company'
                AND f_pv_refference_type_active = 'true'
            ORDER BY 2 DESC"
        );
    }

    public function runningnumber_old($thbl, $tahun, $i_bagian, $i_area, $i_pv_type, $i_coa, $id)
    {
        if (strlen($i_bagian) > 0 && strlen($i_area) > 0 && strlen($i_pv_type) > 0 && strlen($i_coa) > 0) {
            $cek = $this->db->query(
                "SELECT substring(i_pv_id, 1, 2) AS kode
            FROM tm_pv WHERE i_status <> '5'
            AND i_bagian = '$i_bagian' AND i_company = '$this->id_company'
            AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' ORDER BY i_pv DESC LIMIT 1"
            );

            if ($cek->num_rows() > 0) {
                $kode = $cek->row()->kode;
            } else {
                $kode = 'PV';
            }

            $sql = $this->db->query("SELECT f_kas_kecil FROM public.tr_pv_type WHERE i_pv_type = '$i_pv_type'");
            if ($sql->num_rows() > 0) {
                $f_kas_kecil = $sql->row()->f_kas_kecil;
            } else {
                $f_kas_kecil = 'f';
            }

            if (strlen($id) > 0) {
                if ($f_kas_kecil == 't') {
                    $query = $this->db->query(
                        "SELECT max(substring(i_pv_id, 9, 6)) AS max FROM tm_pv WHERE to_char (d_pv, 'yymm') = '$thbl'
                        AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->id_company'
                        AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%' AND i_pv <> '$id' "
                    );
                } else {
                    $query = $this->db->query(
                        "SELECT max(substring(i_pv_id, 9, 6)) AS max FROM tm_pv WHERE to_char (d_pv, 'yyyy') = '$tahun'
                        AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->id_company'
                        AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%' AND i_pv <> '$id' "
                    );
                }
            } else {
                if ($f_kas_kecil == 't') {
                    $query = $this->db->query(
                        "SELECT max(substring(i_pv_id, 9, 6)) AS max FROM tm_pv WHERE to_char (d_pv, 'yymm') = '$thbl'
                        AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->id_company'
                        AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%'"
                    );
                } else {
                    $query = $this->db->query(
                        "SELECT max(substring(i_pv_id, 9, 6)) AS max FROM tm_pv WHERE to_char (d_pv, 'yyyy') = '$tahun'
                        AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->id_company'
                        AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%'"
                    );
                }
            }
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
                $number = $kode . "-" . $thbl . "-" . $number;
                return $number;
            }
        } else {
            return "PV-$thbl-000001";
        }
    }

    public function runningnumber($thbl, $tahun, $i_bagian, $i_area, $i_pv_type, $i_coa, $id)
    {
        if (strlen($i_bagian) > 0 && strlen($i_area) > 0 && strlen($i_pv_type) > 0 && strlen($i_coa) > 0) {
            $kode = 'PV';
            if (strlen($id) > 0) {
                $query = $this->db->query(
                    "SELECT max(substring(i_pv_id, 9, 6)) AS max FROM tm_pv WHERE to_char (d_pv, 'yymm') = '$thbl'
                        AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->id_company'
                        AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%' AND i_pv <> '$id' "
                );
            } else {
                $query = $this->db->query(
                    "SELECT max(substring(i_pv_id, 9, 6)) AS max FROM tm_pv WHERE to_char (d_pv, 'yymm') = '$thbl'
                        AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->id_company'
                        AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%'"
                );
            }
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
                $number = $kode . "-" . $thbl . "-" . $number;
                return $number;
            }
        } else {
            return "PV-$thbl-000001";
        }
    }

    /** ketentuan nomor dokumen per Area, per bulan, per CoA */
    public function runningnumber_old_old($date, $i_bagian, $i_area, $i_pv_type, $i_coa)
    {
        $prefix = 'PV';

        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $periode = date('Y-m', strtotime($date));
        $ym = date('ym', strtotime($date));

        $sql = <<<SQL
                SELECT
                    COALESCE (
                                MAX(CAST(SUBSTRING(i_pv_id FROM '-([0-9]+)$') AS integer))
                                , 0
                    ) + 1 AS cnt
                FROM tm_pv a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
                WHERE a.i_company = $this->id_company
                    AND a.i_area = $i_area
                    AND a.i_coa = $i_coa
                    AND to_char(a.d_pv, 'yyyy-mm') = '$periode'
                    AND a.i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = (int) $query->row()->cnt;
        $max = sprintf('%06d', $result);

        $generated = "$prefix-$ym-$max";

        return $generated;
    }

    public function coa($cari, $i_pv_type)
    {
        $query = $this->db->query("SELECT f_kas_kecil, f_kas_besar, f_kas_bank FROM tr_pv_type WHERE i_pv_type = '$i_pv_type'", FALSE);
        if ($query->num_rows() > 0) {
            $f_kas_kecil = $query->row()->f_kas_kecil;
            $f_kas_besar = $query->row()->f_kas_besar;
            $f_kas_bank = $query->row()->f_kas_bank;
            return $this->db->query("SELECT
                    b.id AS i_coa, a.i_coa AS i_coa_id , e_coa_name, ab.e_coa_ledger_name AS name, b.f_alokasi_hutang_lain
                FROM tr_coa_cover a
                INNER JOIN tr_coa b ON (b.i_coa = a.i_coa)
                INNER JOIN tr_coa_ledger ab on (ab.i_coa_ledger = b.i_coa_ledger)
                WHERE a.id_company = '$this->id_company' AND
                    (e_coa_name ILIKE '%$cari%' OR a.i_coa ILIKE '%$cari%')
                    AND b.f_status = 'true'
                    AND
                        CASE
                            WHEN '$f_kas_kecil' = 't' AND '$f_kas_besar' = 'f' AND '$f_kas_bank' = 'f' THEN a.f_kas_kecil = 't'
                            WHEN '$f_kas_kecil' = 'f' AND '$f_kas_besar' = 't' AND '$f_kas_bank' = 'f' THEN a.f_kas_besar = 't'
                            WHEN '$f_kas_kecil' = 'f' AND '$f_kas_besar' = 'f' AND '$f_kas_bank' = 't' THEN a.f_kas_bank = 't'
                        END
                ORDER BY 3 ASC
            ", FALSE);
        } else {
            return $this->db->query("SELECT
                    a.id AS i_coa, i_coa AS i_coa_id , e_coa_name, ab.e_coa_ledger_name AS name, a.f_alokasi_hutang_lain
                FROM tr_coa a
                INNER JOIN tr_coa_ledger ab on (ab.i_coa_ledger = a.i_coa_ledger)
                WHERE (e_coa_name ILIKE '%$cari%' OR i_coa ILIKE '%$cari%') AND a.f_status = 'true'
                ORDER BY 3 ASC
            ", FALSE);
        }
    }

    public function get_hll($cari)
    {
        return $this->db->query(
            "SELECT id, concat(i_rv_id,' ~ ',e_rv_type_name,' ~ ',round((v_rv_saldo - coalesce(b.v_pv_saldo,0)), 2)::money) as name,
            (v_rv_saldo - coalesce(b.v_pv_saldo,0)) AS param, a.table_name
            FROM (
                SELECT
                    z.id AS id,
                    CASE WHEN d.e_rv_type_name = 'BM' THEN b.d_rv ELSE l.d_document END AS d_rv,
                    CASE WHEN d.e_rv_type_name = 'BM' THEN b.i_rv_id ELSE l.i_document END AS i_rv_id,
                    CASE WHEN d.e_rv_type_name = 'BM' THEN ar.e_area ELSE r.e_area END AS e_area_name,
                    CASE WHEN d.e_rv_type_name = 'BM' THEN d.e_rv_type_name ELSE 'KN RETUR' END AS e_rv_type_name, c.e_coa_name,
                    z.v_sisa AS v_rv_saldo,
                    'HLL' AS sumber,
                    'tm_alokasihl_ref' AS table_name
                FROM tm_alokasihl_ref z
                LEFT JOIN tm_rv_item a ON a.i_rv_item = z.id_ref_rv_item
                LEFT JOIN tr_area ar on (ar.id = a.i_area)
                LEFT JOIN tm_rv b ON b.i_rv = a.i_rv
                left join public.tr_rv_type bc on bc.i_rv_type = b.i_rv_type
                LEFT JOIN tr_coa c ON c.id = a.i_coa
                LEFT JOIN tr_rv_type d ON d.i_rv_type = b.i_rv_type
                LEFT JOIN tm_alokasi_kn_item k ON (k.id = z.id_ref_kn_item)
                LEFT JOIN tm_alokasi_kn l ON (l.id = k.id_document)
                left join tm_kn m on (m.id = l.id_referensi)
                LEFT JOIN tr_area r ON (r.id = m.id_area)
                WHERE z.id_company = '$this->id_company' AND z.v_sisa > 0
                    and b.i_status in ('6')
                    and l.i_status in ('6')
                    and m.i_status in ('6')
                UNION
                SELECT a.i_rv_item AS id,
                    b.d_rv,
                    b.i_rv_id,
                    d.e_area,
                    e.e_rv_type_name,
                    c.e_coa_name,
                    a.v_rv_saldo AS v_rv_saldo,
                    'BM' AS sumber,
                    'tm_rv_item' AS table_name
                FROM tm_rv_item a
                INNER JOIN tm_rv b ON (b.i_rv = a.i_rv)
                INNER JOIN tr_coa c ON (c.id = a.i_coa)
                INNER JOIN tr_area d ON (d.id = a.i_area)
                INNER JOIN tr_rv_type e ON (e.i_rv_type = b.i_rv_type)
                WHERE c.f_alokasi_hutang_lain = TRUE AND b.i_company = $this->id_company AND a.v_rv_saldo > 0
                    and b.i_status in ('6')
            ) a
            LEFT JOIN (
                select a.i_alokasi_hl_ref, a.table_name, sum(a.v_pv_saldo) as v_pv_saldo
                from tm_pv_item a
                inner join tm_pv b on b.i_pv = a.i_pv
                where b.i_company = $this->id_company and b.i_status in ('1','2','3','6')
                group by 1,2
                order by 1,2
            ) b on b.i_alokasi_hl_ref = a.id and b.table_name = a.table_name
            WHERE (i_rv_id ILIKE '%$cari%' OR sumber ILIKE '%$cari%') and (a.v_rv_saldo - coalesce(b.v_pv_saldo,0)) > 0"
        );
    }

    // public function referensi($cari, $i_area, $i_pv_refference_type)
    // {
    //     $query = $this->db->query("SELECT f_tunai, f_giro, f_transfer FROM tr_pv_refference_type WHERE i_pv_refference_type = '$i_pv_refference_type'");
    //     if ($query->num_rows() > 0) {
    //         $f_tunai = $query->row()->f_tunai;
    //         $f_giro = $query->row()->f_giro;
    //         $f_transfer = $query->row()->f_transfer;
    //         if ($f_tunai == 't' && $f_giro == 'f' && $f_transfer == 'f') {
    //             return $this->db->query("SELECT
    //                     i_st AS id,
    //                     i_st_id AS kode,
    //                     v_jumlah,
    //                     'TN' AS referensi
    //                 FROM
    //                     tm_st
    //                 WHERE
    //                     f_st_cancel = 'f'
    //                     and i_status = '6'
    //                     AND id_company = '$this->id_company'
    //                     AND i_st_id ILIKE '%$cari%'
    //                     AND i_st NOT IN (SELECT
    //                             i_pv_refference AS i_st
    //                         FROM
    //                             tm_pv_item a,
    //                             tm_pv b
    //                         WHERE
    //                             b.i_pv = a.i_pv
    //                             AND b.i_status = '6'
    //                             AND i_pv_refference_type = '$i_pv_refference_type'
    //                             AND b.i_company = '$this->id_company'
    //                             AND i_pv_refference NOTNULL )
    //             ", FALSE);
    //         } elseif ($f_tunai == 'f' && $f_giro == 't' && $f_transfer == 'f') {
    //             return $this->db->query("SELECT
    //                     i_giro AS id,
    //                     i_giro_id AS kode,
    //                     v_jumlah,
    //                     'GR' AS referensi
    //                 FROM
    //                     tm_giro_masuk
    //                 WHERE
    //                     f_giro_batal = 'f'
    //                     and i_status = '6'
    //                     AND i_company = '$this->id_company'
    //                     /*AND f_giro_cair = 't'*/
    //                     AND i_giro_id ILIKE '%$cari%'
    //                 AND i_giro NOT IN (SELECT
    //                         i_pv_refference AS i_gr
    //                     FROM
    //                         tm_pv_item a,
    //                         tm_pv b
    //                     WHERE
    //                         b.i_pv = a.i_pv
    //                         AND b.i_status = '6'
    //                         AND i_pv_refference_type = '$i_pv_refference_type'
    //                         AND b.i_company = '$this->id_company'
    //                         AND i_pv_refference NOTNULL )
    //             ", FALSE);
    //         } else if ($f_tunai == 'f' && $f_giro == 'f' && $f_transfer == 't') {
    //             return $this->db->query(
    //                 "SELECT
    //                     i_kum AS id, i_kum_id AS kode, b.e_area, v_jumlah::money as v_jumlah, 'TF' AS referensi
    //                 FROM
    //                     tm_kum a
    //                 INNER JOIN tr_area b ON (b.id = a.i_area)
    //                 WHERE
    //                     i_status = '6'
    //                     AND a.i_company = '$this->id_company'
    //                     AND i_kum_id ILIKE '%$cari%'
    //                     AND a.i_area = '$i_area'
    //                     AND i_kum NOT IN (
    //                     SELECT
    //                         i_pv_refference AS i_kum
    //                     FROM
    //                         tm_pv_item a,
    //                         tm_pv b
    //                     WHERE
    //                         b.i_pv = a.i_pv
    //                         AND b.i_status = '6'
    //                         AND i_pv_refference_type = '$i_pv_refference_type'
    //                         AND b.i_company = '$this->id_company'
    //                         AND i_pv_refference NOTNULL )
    //                 ORDER BY
    //                     1 DESC"
    //             );
    //         }
    //     }
    // }

    // public function get_detail_referensi($id, $i_pv_refference_type)
    // {
    //     return $this->db->query(
    //         "SELECT * FROM
    //             (
    //             SELECT
    //                 i_giro AS id,
    //                 i_giro_id AS kode,
    //                 i_area as araa,
    //                 v_jumlah,
    //                 'GR' AS referensi
    //             FROM
    //                 tm_giro_masuk
    //             WHERE
    //                 i_status = '6'
    //                 AND i_company = '$this->id_company'
    //                 /*AND f_giro_cair = 't'*/
    //         UNION ALL
    //             SELECT
    //                 i_st AS id,
    //                 i_st_id AS kode,
    //                 id_area as araa,
    //                 v_jumlah,
    //                 'TN' AS referensi
    //             FROM
    //                 tm_st
    //             WHERE
    //                 i_status = '6'
    //                 AND id_company = '$this->id_company'
    //         UNION ALL
    //             SELECT
    //                 i_kum AS id,
    //                 i_kum_id AS kode,
    //                 i_area as araa,
    //                 v_jumlah,
    //                 'TF' AS referensi
    //             FROM
    //                 tm_kum
    //             WHERE
    //                 i_status = '6'
    //                 AND i_company = '$this->id_company'
    //         ) AS x
    //         WHERE
    //             id = '$id'
    //             AND referensi = (
    //             SELECT
    //                 i_pv_refference_type_id
    //             FROM
    //                 tr_pv_refference_type
    //             WHERE
    //                 i_pv_refference_type = '$i_pv_refference_type')
    //         ORDER by 1 desc
    //     ",
    //         FALSE
    //     );
    // }
    /*----------  SIMPAN DATA  ----------*/
    public function runningid()
    {
        $this->db->select('max(i_pv) AS id');
        $this->db->from('tm_pv');
        return $this->db->get()->row()->id + 1;
    }

    public function create_header($id, $i_bagian, $i_pv_id, $i_pv_type, $i_area, $i_coa, $d_pv, $v_pv, $e_remark)
    {
        $i_pv_id = $this->runningnumber(format_ym($d_pv), format_Y($d_pv), $i_bagian, $i_area, $i_pv_type, $i_coa, $id);
        // $i_pv_id = $this->generate_nomor_dokumen($i_bagian, null, $d_pv);

        $data = array(
            'i_pv' => $id,
            'i_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_pv_id' => $i_pv_id,
            'i_pv_type' => $i_pv_type,
            'i_area' => $i_area,
            'i_coa' => $i_coa,
            'd_pv' => $d_pv,
            'v_pv' => $v_pv,
            'e_remark' => $e_remark
        );
        $this->db->insert('tm_pv', $data);
    }

    public function create_detail($id, $i_area_item, $i_coa_item, $d_bukti, $e_coa_name, $v_pv_item, $e_remark_item, $no, $i_pv_refference_type, $i_pv_refference, $i_hl_refference, $table_name)
    {
        $data = array(
            'i_pv' => $id,
            'i_area' => $i_area_item,
            'i_coa' => $i_coa_item,
            'd_bukti' => $d_bukti,
            'e_coa_name' => $e_coa_name,
            'v_pv' => $v_pv_item,
            'v_pv_saldo' => $v_pv_item,
            'e_remark' => $e_remark_item,
            'n_item_no' => $no,
            'i_pv_refference_type' => $i_pv_refference_type,
            'i_pv_refference' => $i_pv_refference,
            'i_alokasi_hl_ref' => $i_hl_refference,
            'table_name' => $table_name,
        );
        $this->db->insert('tm_pv_item', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        return $this->db->query(
            "SELECT
                a.*,
                to_char(d_pv, 'DD FMMonth YYYY') AS date_pv,
                b.i_area as i_area_id,b.e_area,c.i_coa as i_coa_id,
                CASE WHEN ab.id_kas_type = 2 THEN coalesce(concat(e_bank_name, ' ~ ',e_nomor_rekening),c.e_coa_name) ELSE coalesce(ab.e_bank_name,c.e_coa_name) END AS e_coa_name,
                d.i_pv_type_id,d.e_pv_type_name,
                e.e_bagian_name
            FROM tm_pv a
            LEFT JOIN tr_bank_coa ab ON (ab.id_coa = a.i_coa AND ab.id_company = $this->id_company)
            INNER JOIN tr_area b ON
                (b.id = a.i_area)
            INNER JOIN tr_coa c ON
                (c.id = a.i_coa)
            INNER JOIN tr_pv_type d ON
                (d.i_pv_type = a.i_pv_type)
            INNER JOIN tr_bagian e ON
                (e.i_bagian = a.i_bagian AND a.i_company = e.id_company)
            WHERE a.i_pv = '$id'"
        );
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id)
    {
        return $this->db->query(
            "SELECT
                a.*,
                to_char(d_bukti, 'DD FMMonth YYYY') AS date_bukti,
                d.i_coa as i_coa_id,
                d.e_coa_name,
                b.e_pv_refference_type_name,
                h.i_area as i_area_id,
                h.e_area,
                CASE
                    /*WHEN b.f_tunai = 't' AND b.f_giro = 'f' AND b.f_transfer = 'f' THEN e.i_st_id|| ' #( '||e.v_jumlah||')' || ' # '||rr.e_area_name */
                    WHEN b.f_tunai = 'f' AND b.f_giro = 't' AND b.f_transfer = 'f' THEN f.i_giro_id|| ' - '||f.v_jumlah
                    WHEN b.f_tunai = 'f' AND b.f_giro = 'f' AND b.f_transfer = 't' THEN g.i_transfer_keluar_id|| ' - '||g.v_jumlah
                END AS i_referensi,
                concat(coalesce(l.i_rv_id,r.i_rv_id),' ~ ',coalesce(l.e_rv_type_name,r.e_rv_type_name),' ~ ',round(coalesce(coalesce(l.v_sisa,0),coalesce(r.v_sisa,0))+a.v_pv)::money) as name
            FROM
                tm_pv_item a
            INNER JOIN tr_coa d ON
                (d.id = a.i_coa)
            LEFT JOIN tr_pv_refference_type b ON
                (b.i_pv_refference_type = a.i_pv_refference_type)
            /*LEFT JOIN tm_st e ON
                (e.i_st = a.i_pv_refference)*/
            LEFT JOIN tm_giro_keluar f ON
                (f.i_giro = a.i_pv_refference)
            LEFT JOIN tm_transfer_keluar g ON
                (g.i_transfer_keluar = a.i_pv_refference)
            left join tr_area h on (h.id = a.i_area)
            left join (
                select
                    *
                from
                    (
                    select
                        a.id,
                        case
                            when f.e_rv_type_name = 'BM' then d.i_rv_id
                            else b.i_document
                        end as i_rv_id,
                        case
                            when f.e_rv_type_name = 'BM' then d.d_rv
                            else b.d_document
                        end as d_rv,
                        a.v_sisa,
                        coalesce(e_rv_type_name, 'KN RETUR') as e_rv_type_name,
                        'HLL' as sumber
                    from
                        tm_alokasihl_ref a
                    LEFT JOIN tm_alokasi_kn_item k ON (k.id = a.id_ref_kn_item)
                    LEFT JOIN tm_alokasi_kn l ON (l.id = k.id_document)
                    left join tm_kn b on (b.id = l.id_referensi)
                    left join tm_rv_item c on
                        (c.i_rv_item = a.id_ref_rv_item)
                    left join tm_rv d on
                        (d.i_rv = c.i_rv)
                    left join tr_coa e on
                        (e.id = c.i_coa)
                    left join tr_rv_type f on
                        (f.i_rv_type = d.i_rv_type)
                    where
                        a.id_company = '$this->id_company' ) a
                order by
                    1 ) l on
                (l.id = a.i_alokasi_hl_ref
                    and a.table_name = 'tm_alokasihl_ref')
            left join (
                select
                    *
                from
                    (
                    select
                        c.i_rv_item,
                        d.i_rv_id,
                        d.d_rv,
                        c.v_rv_saldo as v_sisa,
                        e_rv_type_name,
                        'BM' as sumber
                    from
                        tm_rv_item c
                    inner join tm_rv d on
                        (d.i_rv = c.i_rv)
                    inner join tr_coa e on
                        (e.id = c.i_coa)
                    inner join tr_rv_type f on
                        (f.i_rv_type = d.i_rv_type)
                    where
                        d.i_company = '$this->id_company' ) a
                order by
                    1 ) r on
                (r.i_rv_item = a.i_alokasi_hl_ref
                    and a.table_name = 'tm_rv_item')
            WHERE
                i_pv = '$id'
            ORDER BY
                n_item_no ASC"
        );
    }


    public function update_header($id, $i_bagian, $i_pv_id, $i_pv_type, $i_area, $i_coa, $d_pv, $v_pv, $e_remark)
    {
        // $i_pv_id = $this->runningnumber(format_ym($d_pv), format_Y($d_pv), $i_bagian, $i_area, $i_pv_type, $i_coa, $id);
        $data = array(
            'i_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_pv_id' => $i_pv_id,
            'i_pv_type' => $i_pv_type,
            'i_area' => $i_area,
            'i_coa' => $i_coa,
            'd_pv' => $d_pv,
            'v_pv' => $v_pv,
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
            'i_status' => '1',
            'i_approve_urutan' => '1',
        );
        $this->db->where('i_pv', $id);
        $this->db->update('tm_pv', $data);
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM tm_pv_item WHERE i_pv = '$id'");
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query(
                "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				FROM tm_pv a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.i_pv = '$id'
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

                    $res = $this->db->query("SELECT i_alokasi_hl_ref, v_pv_saldo, table_name from tm_pv_item where i_pv = $id")->row();
                    if($res->i_alokasi_hl_ref != null && $res->i_alokasi_hl_ref != '') {
                        if($res->table_name == 'tm_rv_item') {
                            $this->db->query("UPDATE tm_rv_item SET v_rv_saldo = v_rv_saldo - $res->v_pv_saldo WHERE i_rv_item = $res->i_alokasi_hl_ref");
                        } else {
                            $this->db->query("UPDATE tm_alokasihl_ref SET v_sisa = v_sisa - $res->v_pv_saldo WHERE id = $res->i_alokasi_hl_ref");
                        }
                    }
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_pv');", FALSE);
            }
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('i_pv', $id);
        $this->db->update('tm_pv', $data);
    }

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_pv SET n_print = n_print + 1 WHERE i_pv = $id");
    }

    public function referensi($cari = '', $i_pv_refference_type)
    {
        $query = $this->db->query("SELECT f_tunai, f_giro, f_transfer FROM tr_pv_refference_type WHERE i_pv_refference_type = '$i_pv_refference_type'")->row();
        /** transfer */
        $sql = <<<SQL
        SELECT i_transfer_keluar AS id, i_transfer_keluar_id AS kode, v_jumlah::money as v_jumlah,  'TFO' AS referensi
        FROM tm_transfer_keluar a
        WHERE i_status = '6'
            AND a.i_company = '$this->id_company'
            AND i_transfer_keluar_id ILIKE '%$cari%'
            AND i_transfer_keluar NOT IN (
                                            SELECT i_pv_refference AS i_transfer_keluar
                                            FROM tm_pv_item a, tm_pv b
                                            WHERE b.i_pv = a.i_pv AND b.i_status = '6'
                                                AND i_pv_refference_type = '$i_pv_refference_type'
                                                AND b.i_company = '$this->id_company'
                                                AND i_pv_refference NOTNULL
                )
        ORDER BY 1 DESC
        SQL;

        /** giro */
        $sql_giro = <<<SQL
        SELECT i_giro AS id, i_giro_id AS kode, v_jumlah, 'GR' AS referensi
        FROM tm_giro_keluar
        WHERE f_giro_batal = 'f'
            and i_status = '6'
            AND i_company = '$this->id_company'
            AND i_giro_id ILIKE '%$cari%'
            AND i_giro NOT IN (
                                SELECT i_pv_refference AS i_gr
                                FROM tm_pv_item a, tm_pv b
                                WHERE
                                    b.i_pv = a.i_pv
                                    AND b.i_status = '6'
                                    AND i_pv_refference_type = '$i_pv_refference_type'
                                    AND b.i_company = '$this->id_company'
                                    AND i_pv_refference NOTNULL
                            )
        SQL;

        /** default sql transfer */
        if ($query->f_giro == 't') {
            $sql = $sql_giro;
        }

        return $this->db->query($sql);
    }

    public function get_detail_referensi($id, $i_pv_refference_type)
    {
        $query = $this->db->query("SELECT f_tunai, f_giro, f_transfer FROM tr_pv_refference_type WHERE i_pv_refference_type = '$i_pv_refference_type'")->row();
        $sql = <<<SQL
        SELECT * FROM
            (
                SELECT i_transfer_keluar AS id, i_transfer_keluar_id AS kode, v_jumlah, 'TF' AS referensi
                FROM tm_transfer_keluar
                WHERE i_status = '6' AND i_company = '$this->id_company'
            ) AS x
            WHERE id = '$id' AND referensi = (
                SELECT i_pv_refference_type_id
                FROM tr_pv_refference_type
                WHERE i_pv_refference_type = '$i_pv_refference_type'
            )
            ORDER by 1 desc
        SQL;

        /** giro */
        $sql_giro = <<<SQL
        SELECT i_giro AS id, i_giro_id AS kode, v_jumlah, 'GR' AS referensi
        FROM tm_giro_keluar
        WHERE f_giro_batal = 'f'
            and i_giro = '$id'
            and i_status = '6'
            AND i_company = '$this->id_company'
        SQL;

        if ($query->f_giro == 't') {
            $sql = $sql_giro;
        }

        return $this->db->query($sql);
    }

    public function generate_nomor_dokumen($i_bagian = null, $i_tujuan = null, $tanggal = null)
    {
        $kode = 'PV';

        /** reformat tanggal dd-mm-yyyy ke yyyy-mm-dd */
        $_tanggal = date('Y-m-d', strtotime($tanggal));

        $id_company = $this->id_company;

        $e_periode = date('Y-m', strtotime($_tanggal));
        $where_tanggal = " AND to_char(d_pv, 'yyyy-mm') = '$e_periode'";
        $periode = date('ym', strtotime($tanggal));

        $sql = <<<SQL
            SELECT MAX(CAST(SUBSTRING(i_pv_id FROM '-([0-9]+)$') AS integer)) AS count
            FROM tm_pv
            WHERE i_bagian = '$i_bagian'
                AND i_company = '$id_company'
                $where_tanggal
                AND i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $count);

        return $generated;
    }

    public function coa_get_saldo($id_company, $i_bagian, $e_periode, $i_coa, $jangka_awal, $jangka_akhir, $d_awal, $d_akhir)
    {
        $sql = <<<SQL
        SELECT * FROM f_mutasi_coa('$id_company', '$i_bagian', '$e_periode', '$i_coa', '$jangka_awal', '$jangka_akhir', '$d_awal', '$d_akhir')
        SQL;

        return $this->db->query($sql);
    }

    public function validasi_refresh($id)
    {
        $sql = "
            select r.i_pv,  string_agg(s.sumber || ' : ' || s.dokumen, ' | ') as i_alokasi
            from tm_pv r
            inner join (
            select i_pv, sumber, string_agg(i_alokasi_id::text, ', ' order by i_alokasi_id) as dokumen from (
                select 'Alokasi Hutang' as sumber, i_alokasi_id, i_pv from tm_alokasi_hutang where i_status not in ('4','5','9') and i_pv = $id
            ) x
            group by i_pv, sumber	  
            ) s on s.i_pv = r.i_pv
            where r.i_pv = $id
            group by r.i_pv
            order by r.i_pv
        ";

        return $this->db->query($sql);
    }

    public function refresh_ulang($id)
    {
        $this->db->query("UPDATE tm_pv SET i_status = '1', i_approve_urutan = 1, e_approve = NULL, d_approve = NULL WHERE i_pv = '$id';");

        $this->db->query("UPDATE tm_rv_item a SET v_rv_saldo = v_rv_saldo + b.v_pv FROM(
            SELECT table_name, i_alokasi_hl_ref, v_pv FROM tm_pv_item WHERE i_pv = '$id'
        ) b WHERE b.table_name = 'tm_rv_item' AND a.i_rv_item = b.i_alokasi_hl_ref");
    }

    public function is_pv_valid($id_company, $i_pv_id)
    {
        $sql = "SELECT * FROM tm_pv WHERE i_company = $id_company AND i_pv_id = '$i_pv_id' AND i_status = '6'";
        return $this->db->query($sql)->num_rows() >= 1;
    }

    public function is_alokasi_hutang_valid($id_company, $i_pv_id)
    {
        $sql = "SELECT DISTINCT a.*
                FROM tm_pv a
                INNER JOIN tm_pv_item b ON b.i_pv = a.i_pv
                INNER JOIN tr_pv_type bb ON bb.i_pv_type = a.i_pv_type AND bb.i_pv_type_id = 'BK'
                LEFT JOIN tm_alokasi_hutang c ON c.i_pv = a.i_pv AND c.i_pv_item = b.i_pv_item AND c.i_status = '6'
                WHERE a.i_company = $id_company AND a.i_pv_id = '$i_pv_id' AND a.i_status = '6'";

        return $this->db->query($sql)->num_rows() >= 1;
    }

    public function revisi_pv_exec($id_company, $i_pv_id)
    {
        /** batalkan alokasi */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT a.i_pv, b.i_pv_item
                FROM tm_pv a
                INNER JOIN tm_pv_item b ON b.i_pv = a.i_pv
                INNER JOIN tr_pv_type bb ON bb.i_pv_type = a.i_pv_type AND bb.i_pv_type_id = 'BK'
                WHERE a.i_company = $id_company AND a.i_pv_id = '$i_pv_id' AND a.i_status = '6'
            ),
            CTB AS (
                SELECT DISTINCT a.i_alokasi
                FROM tm_alokasi_hutang a
                INNER JOIN CTE b ON b.i_pv = a.i_pv AND b.i_pv_item = b.i_pv_item
            )
            UPDATE tm_alokasi_hutang a SET i_status = '9', f_alokasi_cancel = 't'
            FROM CTB
            WHERE a.i_alokasi = CTB.i_alokasi
        SQL;
        $this->db->query($sql);

        /** kembalikan nilai voucher */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT a.i_pv, b.i_pv_item, a.i_company
                FROM tm_pv a
                INNER JOIN tm_pv_item b ON b.i_pv = a.i_pv
                INNER JOIN tr_pv_type bb ON bb.i_pv_type = a.i_pv_type AND bb.i_pv_type_id = 'BK'
                WHERE a.i_company = $id_company AND a.i_pv_id = '$i_pv_id' AND a.i_status = '6'
            ),
            CTB AS (
                SELECT a.i_pv_item, sum(v_jumlah) AS v_jumlah
                FROM tm_alokasi_hutang_item a
                INNER JOIN CTE b ON b.i_pv_item = a.i_pv_item AND b.i_company = a.id_company
                GROUP BY 1
            )
            UPDATE tm_pv_item a
            SET v_pv_saldo = CASE WHEN (v_pv_saldo + x.v_jumlah) > v_pv THEN v_pv ELSE (v_pv_saldo + x.v_jumlah) END
            FROM CTB x
            WHERE x.i_pv_item = a.i_pv_item
        SQL;
        $this->db->query($sql);

        /** kembalikan nilai nota, ambil referensi */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT a.i_pv, b.i_pv_item, a.i_company
                FROM tm_pv a
                INNER JOIN tm_pv_item b ON b.i_pv = a.i_pv
                INNER JOIN tr_pv_type bb ON bb.i_pv_type = a.i_pv_type AND bb.i_pv_type_id = 'BK'
                WHERE a.i_company = $id_company AND a.i_pv_id = '$i_pv_id' AND a.i_status = '6'
            ),
            CTB AS (
                SELECT a.id_nota, table_name, sum(v_jumlah) AS v_jumlah
                FROM tm_alokasi_hutang_item a
                INNER JOIN CTE b ON b.i_pv_item = a.i_pv_item AND b.i_company = a.id_company
                GROUP BY 1, 2
            )
            SELECT * FROM CTB;
        SQL;
        $query = $this->db->query($sql);

        $table_name = null;
        $v_jumlah = 0;

        if ($query->num_rows() >= 1 && @$query->row()->table_name != null) {
            $table_name = $query->row()->table_name;
            $v_jumlah = $query->row()->v_jumlah;
            $id = $query->row()->id_nota;

            $sql = null;
            switch ($table_name) {
                case 'tm_notabtb': {
                        $sql = <<<SQL
                        UPDATE tm_notabtb a SET i_status = '11', f_status_lunas = 'f', v_sisa = CASE WHEN (v_sisa + $v_jumlah) > a.v_total THEN a.v_total ELSE (v_sisa + $v_jumlah) END
                        WHERE id = $id
                    SQL;
                        break;
                    }

                case 'tm_faktur_makloon_material': {
                        $sql = <<<SQL
                        UPDATE tm_faktur_makloon_material a
                        SET i_status = '11', f_status_lunas = 'f', v_sisa = CASE WHEN (v_sisa + $v_jumlah) > a.v_total_netto THEN a.v_total_netto ELSE (v_sisa + $v_jumlah) END
                        WHERE id = $id
                    SQL;
                        break;
                    }

                case 'tm_faktur_makloon_panel': {
                        $sql = <<<SQL
                        UPDATE tm_faktur_makloon_panel a
                        SET i_status = '11', f_status_lunas = 'f', v_sisa = CASE WHEN (v_sisa + $v_jumlah) > a.v_total_netto THEN a.v_total_netto ELSE (v_sisa + $v_jumlah) END
                        WHERE id = $id
                    SQL;
                        break;
                    }

                case 'tm_faktur_makloon_barang_jadi': {
                        $sql = <<<SQL
                        UPDATE tm_faktur_makloon_barang_jadi a
                        SET i_status = '11', f_status_lunas = 'f', v_sisa = CASE WHEN (v_sisa + $v_jumlah) > a.v_total_netto THEN a.v_total_netto ELSE (v_sisa + $v_jumlah) END
                        WHERE id = $id
                    SQL;
                        break;
                    }

                default:
                    break;
            }

            if ($sql != null) {
                return $this->db->query($sql);
            }
        }

        echo ($i_pv_id . ' Belum jadi faktur');
    }


    public function cek_saldo($id)
    {
        $row = $this->db->query(
            "SELECT c.i_coa, a.i_bagian, a.d_pv, a.v_pv, COALESCE (-b.v_plafond,0) AS v_plafond
            FROM tm_pv a
            INNER JOIN tr_coa c ON (c.id = a.i_coa)
            LEFT JOIN tr_bank_coa b ON (b.id_coa = a.i_coa AND b.id_area = a.i_area AND a.i_company = b.id_company AND a.d_pv BETWEEN b.d_berlaku_awal AND b.d_berlaku_akhir)
            WHERE a.i_pv = '$id'
        ")->row();
        $d_document = $row->d_pv;
        $i_bagian = $row->i_bagian;
        $i_coa = $row->i_coa;
        $plafond = $row->v_plafond;
        $v_pv = $row->v_pv;
        /** build param */
        $e_periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));
        $date_2 = date('Y-m-d');
        /** CEK STOK */
        $saldo = $this->db->query(
            "WITH cek_saldo as (
                SELECT sum(n_saldo_akhir) AS v_saldo_akhir
                FROM f_mutasi_coa('$this->id_company', '$i_bagian', '$e_periode', '$i_coa', '9999-09-09', '9999-09-09', '$date_1', '$date_2')
            )
            SELECT '$plafond' AS v_plafond, v_saldo_akhir, '$v_pv' AS v_pv
            FROM cek_saldo
            WHERE '$plafond'::numeric > (v_saldo_akhir-$v_pv::numeric)"
        );
        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($saldo->num_rows() > 0) {
            if ($plafond < 0) {
                return "Nilai Voucher Melebihi Batas Plafon! Rp.".number_format($plafond,2);
            }
            return "Nilai Voucher Melebihi Saldo Akhir Rp.".number_format($saldo->row()->v_saldo_akhir,2);
        }
        return true;
    }
}
/* End of file Mmaster.php */
