<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA CASH OPNAME  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto, $estatus)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        $encrypted_estatus = encrypt_url($estatus);
        $where = '';
        if ($estatus != '' || $estatus != null) {
            $where = "AND CASE WHEN a.i_status = '2' THEN e_status_name || ' ' || l.e_level_name || ' ' || td.e_departement_name = '$estatus' ELSE e_status_name = '$estatus' END";
        }
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                ROW_NUMBER() OVER () AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                ab.e_area,
                ac.e_rv_type_name,
                ad.e_coa_name,
                c.e_bagian_name,
                e_remark,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                a.i_status,
                a.i_approve_urutan,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$encrypted_estatus' as e_status
            FROM
                tm_cash_opname a
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian c on (c.id = a.id_bagian)
            INNER JOIN tr_area ab ON (ab.id = a.id_area) 
            INNER JOIN public.tr_rv_type ac ON (ac.i_rv_type = a.id_rv_type) 
            INNER JOIN tr_coa ad ON (ad.id = a.id_coa) 
            LEFT JOIN public.tr_menu_approve e on 
                (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
            LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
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
                AND a.id_company = $this->company
                AND d_document BETWEEN '$dfrom' AND '$dto'
                AND c.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
                AND a.id_area in (select id_area from public.tm_user_area_kas where id_company = '$this->company' and username = '$this->username')
                $where
            ORDER BY CASE WHEN a.i_status='2' THEN 0 ELSE 1 END, a.id desc
        ", FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        /* ,a.n_print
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
        ); */

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $ddocument = $data['d_document'];
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $estatus = $data['e_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing = $data['id_closing'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->level /* && $i_departement == $this->departement */) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }

                /* if (check_role($i_menu, 5)) {
                    if ($i_status >= '2') {
                        $data .= "<a href=\"#\" title='Print Cash Opname' onclick='cetak(\"$id\",\"$ddocument\",\"$estatus\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    }
                } */

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$estatus\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('e_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('i_approve_urutan');
        $datatables->hide('id_closing');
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
            tm_cash_opname a
        INNER JOIN tr_bagian b ON
            (a.id_bagian = b.id)
        INNER JOIN tr_status_document d ON
            (d.i_status = a.i_status)
        LEFT JOIN public.tr_menu_approve e on 
            (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
        LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
        LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
        WHERE
            a.i_status <> '5'
            AND a.id_company = $this->company
            AND d_document BETWEEN '$dfrom' AND '$dto'
            AND b.i_bagian IN (SELECT
                    i_bagian
                FROM
                    tr_departement_cover
                WHERE
                    i_departement = '$this->departement'
                    AND username = '$this->username'
                    AND id_company = $this->company)
            AND a.id_area in (select id_area from public.tm_user_area_kas where id_company = '$this->company' and username = '$this->username')");
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				LEFT JOIN tr_type c on (a.i_type = c.i_type)
				LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND c.i_type = '13'
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian, $iarea)
    {
        $kode = 'CO';
        $kodearea = $this->db->query("SELECT i_area FROM tr_area WHERE id = $iarea")->row()->i_area;
        if (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max 
                FROM tm_cash_opname
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_area = '$iarea'
                AND id_bagian = '$ibagian'
                AND id_company = '$this->id_company'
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
            $number = $kode . "-" . $thbl . "-" . $kodearea . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer = $kode . "-" . $thbl . "-" . $kodearea . "-" . $number;
            return $nomer;
        }
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_cash_opname');
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function denominasi()
    {
        return $this->db->query(
            "SELECT a.*, b.e_jenis FROM tr_denominasi_uang a
            INNER JOIN tr_jenis_uang b ON
                b.id = a.id_jenis_uang
            WHERE a.f_status = 't'
            ORDER BY b.e_jenis ASC, v_denominasi DESC",
            FALSE
        );
    }

    public function coa_get_saldo($id_company, $i_bagian, $e_periode, $i_coa, $jangka_awal, $jangka_akhir, $d_awal, $d_akhir)
    {
        $i_bagian = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id = $i_bagian")->row()->i_bagian;
        $sql = <<<SQL
        SELECT * FROM f_mutasi_coa('$id_company', '$i_bagian', '$e_periode', '$i_coa', '$jangka_awal', '$jangka_akhir', '$d_awal', '$d_akhir')
        SQL;

        return $this->db->query($sql);
    }

    /*----------  DATA MASTER AREA  ----------*/

    public function area()
    {
        return $this->db->query(
            "SELECT id, i_area, e_area FROM tr_area WHERE f_status = 't' 
            AND id IN (SELECT id_area FROM public.tm_user_area_kas WHERE id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY 2,3"
        );
    }

    public function get_type($cari, $iarea)
    {
        return $this->db->query(
            "SELECT i_rv_type, i_rv_type_id, initcap(e_rv_type_name) AS e_rv_type_name
            FROM public.tr_rv_type a
            INNER JOIN tr_coa c ON (c.id_kas_type = a.id_kas_type AND a.i_coa_group = c.i_coa_ledger)
            INNER JOIN tr_bank_coa d ON (d.id_coa = c.id AND c.id_kas_type = d.id_kas_type AND d.id_area = '$iarea' AND d.id_company = '$this->id_company')
            WHERE a.i_company = '$this->id_company' AND f_rv_type_active = 'true' 
            AND (a.e_rv_type_name ILIKE '%$cari%' OR a.i_rv_type_id ILIKE '%$cari%') AND a.id_kas_type = 1
            ORDER BY 3 ASC"
        );
    }

    public function coa_type($cari, $itype, $iarea, $ddocument)
    {
        return $this->db->query(
            "SELECT a.id as i_coa, a.i_coa as i_coa_id, CASE WHEN a.id_kas_type = 2 THEN concat(e_bank_name, ' ~ ',e_nomor_rekening) ELSE e_bank_name END AS e_coa_name
            FROM tr_coa a
            INNER JOIN tr_bank_coa b ON (b.id_coa = a.id)
            INNER JOIN public.tr_rv_type c ON (c.id_kas_type = b.id_kas_type AND c.i_coa_group = a.i_coa_ledger and c.i_company = b.id_company)
            WHERE (e_coa_name ILIKE '%$cari%' OR i_coa ILIKE '%$cari%') AND a.f_status = TRUE AND b.f_status = TRUE
            AND '$ddocument' BETWEEN b.d_berlaku_awal AND b.d_berlaku_akhir
            AND b.id_area = '$iarea' AND c.i_rv_type = '$itype'
            ORDER BY 2 ASC;"
        );
    }

    /*----------  RUNNING ID CASH OPNAME  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_cash_opname');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  NOT RUNNING ID CASH OPNAME  ----------*/

    public function notrunningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_cash_opname');
        return $this->db->get()->row()->id;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $idocument, $ddocument, $ibagian, $idarea, $idtype, $idcoa, $vsaldo, $vtotal, $vselisih, $vsimpanan, $eremarkh)
    {
        $data = array(
            'id'                => $id,
            'id_company'        => $this->company,
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'id_bagian'          => $ibagian,
            'id_area'           => $idarea,
            'id_rv_type'           => $idtype,
            'id_coa'           => $idcoa,
            'v_saldo'           => $vsaldo,
            'v_total'           => $vtotal,
            'v_simpanan'           => $vsimpanan,
            'e_remark'          => $eremarkh,
            'd_entry'           => current_datetime(),
        );
        $this->db->insert('produksi.tm_cash_opname', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetaildenominasi($id, $id_denominasi, $v_denominasi, $n_qty, $v_total)
    {
        $data = array(
            'id_document' => $id,
            'id_denominasi' => $id_denominasi,
            'v_denominasi' => $v_denominasi,
            'n_qty' => $n_qty,
            'v_total' => $v_total,
        );
        $this->db->insert('produksi.tm_cash_opname_item_denominasi', $data);
    }

    public function insertdetailkasbon($id, $d_kasbon, $e_nama, $e_remark, $v_jumlah)
    {
        $data = array(
            'id_document' => $id,
            'd_kasbon' => $d_kasbon,
            'e_nama' => $e_nama,
            'e_remark' => $e_remark,
            'v_jumlah' => $v_jumlah,
        );
        $this->db->insert('produksi.tm_cash_opname_item_kasbon', $data);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.id_bagian,
                b.i_bagian,
                e_bagian_name,
                i_document,
                to_char(d_document, 'dd-mm-yyyy') AS d_document,
                a.id_area,
                e_area,
                i_area,
                a.id_rv_type,
                e_rv_type_name,
                i_rv_type_id,
                a.id_coa,
                e_coa_name,
                i_coa,
                v_saldo,
                v_total,
                v_saldo - v_total as v_selisih,
                v_simpanan,
                e_remark,
                i_status,
                a.i_approve_urutan
            FROM
                tm_cash_opname a
            INNER JOIN tr_bagian b ON
                (b.id = a.id_bagian)
            INNER JOIN tr_area d ON
                (d.id = a.id_area)
            INNER JOIN public.tr_rv_type e ON
                (e.i_rv_type = a.id_rv_type)
            INNER JOIN tr_coa f ON
                (f.id = a.id_coa)
            WHERE
                a.id = $id
        ",
            FALSE
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititemdenominasi($id)
    {
        return $this->db->query(
            "SELECT
                a.*,
                c.e_jenis
            FROM
                tm_cash_opname_item_denominasi a 
            INNER JOIN tr_denominasi_uang b ON
                (b.id = a.id_denominasi)
            INNER JOIN tr_jenis_uang c ON
                (c.id = b.id_jenis_uang)
            WHERE
                a.id_document = '$id'
            ORDER BY
                b.id_jenis_uang ASC, b.v_denominasi DESC
        ",
            FALSE
        );
    }

    public function edititemkasbon($id)
    {
        return $this->db->query(
            "SELECT
                a.*
            FROM
                tm_cash_opname_item_kasbon a
            WHERE
                a.id_document = '$id'
            ORDER BY
                a.id
        ",
            FALSE
        );
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_cash_opname');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian <>', $ibagianold);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/

    public function deletedenominasi($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_cash_opname_item_denominasi');
    }

    public function deletekasbon($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_cash_opname_item_kasbon');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $idocument, $ddocument, $ibagian, $idarea, $idtype, $idcoa, $vsaldo, $vtotal, $vselisih, $vsimpanan, $eremarkh)
    {
        $data = array(
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'id_bagian'          => $ibagian,
            'id_area'           => $idarea,
            'id_rv_type'           => $idtype,
            'id_coa'           => $idcoa,
            'v_saldo'           => $vsaldo,
            'v_total'           => $vtotal,
            'v_simpanan'           => $vsimpanan,
            'e_remark'          => $eremarkh,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_cash_opname', $data);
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
        $now = date('Y-m-d');
        $awal = $this->db->query("
                SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut, coalesce(min(b.n_urut),1) as n_urut_min from tm_cash_opname a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2", FALSE)->row();
        if ($istatus == '3' || $istatus == '6') {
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
                    INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                        ('$this->i_menu','$this->level','$id','$this->username','$now','tm_cash_opname');", FALSE);
            }
        } else if ($istatus == '2') {
            $data = array(
                'i_status' => $istatus,
                'i_approve_urutan' => $awal->i_approve_urutan,
            );
        } else {
            $data = array(
                'i_status' => $istatus,
                'i_approve_urutan' => 1,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_cash_opname', $data);
    }

    /*----------  END RUBAH STATUS  ----------*/

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint($id)
    {
        $this->db->query("
            UPDATE tm_cash_opname SET n_print = n_print + 1 WHERE id = $id
        ", FALSE);
    }
}
/* End of file Mmaster.php */