<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        $datatables->query(
            "SELECT a.id, a.i_bank, a.e_bank_name, concat(c.i_coa,' ~ ',c.e_coa_name) AS e_coa_name, b.e_area, d.e_jenis_name, 
            a.e_nomor_rekening,	a.e_nama_rekening, a.v_plafond, 
            concat(d_berlaku_awal::varchar, ' ~ ', COALESCE(d_berlaku_akhir, current_date)::varchar) AS d_berlaku, 
            case when a.f_status = TRUE then 'Aktif' else 'Tidak' end as status, '$i_menu' as i_menu, '$folder' as folder,
            LEAD(d_berlaku_awal) OVER (
                PARTITION BY a.id_coa, a.id_kas_type, a.id_area, a.id_company ORDER BY d_berlaku_awal asc
            ) AS next_d_berlaku
            FROM tr_bank_coa a
            INNER JOIN tr_area b ON (b.id = a.id_area)
            INNER JOIN tr_coa c ON (c.id = a.id_coa)
            LEFT JOIN tr_jenis_bank d ON (d.i_jenis = a.i_jenis_bank)
            WHERE a.id_company = '$idcompany'
            ORDER BY 3, d_berlaku_awal DESC, a.id DESC"
        );

        $datatables->edit('status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $status     = $data['status'];
            if ($status == 'Aktif') {
                $warna = 'success';
            } else {
                $warna = 'danger';
            }
            $data    = '';
            if (check_role($id_menu, 3)) {
                $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
            } else {
                $data   .= "<span class=\"label label-$warna\">$status</span>";
            }
            return $data;
        });

        $datatables->edit('v_plafond', function ($data) {
            return "Rp." . number_format($data['v_plafond']);
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $next_d_berlaku = $data['next_d_berlaku'];
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye fa-2x mr-2 text-success'></i></a>";
            }
            if (check_role($i_menu, 3) && $next_d_berlaku == '') {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x'></i></a>";
            }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('next_d_berlaku');
        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_bank_coa');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status == 't') {
                $stat = 'f';
            } else {
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bank_coa', $data);
    }

    public function get_area()
    {
        return $this->db->query("SELECT id, concat(i_area,' ~ ',e_area) AS e_area FROM tr_area WHERE f_status = TRUE AND '$this->id_company' = ANY(id_company) ORDER BY i_area")->result();
    }

    public function get_CoA($cari, $id_kas_type)
    {
        return $this->db->query(
            "SELECT id, concat(left(i_coa,3),right(i_coa,3)) AS i_coa, e_coa_name, concat(i_coa,' ~ ', e_coa_name) AS e_coa 
            FROM tr_coa WHERE id_kas_type = '$id_kas_type' AND f_status = TRUE AND (e_coa_name ILIKE '%$cari%' OR i_coa ILIKE '%$cari%')
            ORDER BY i_coa"
        );
    }

    public function get_data($id)
    {
        return $this->db->query(
            "SELECT a.*, b.i_coa, b.e_coa_name 
            FROM tr_bank_coa a
            INNER JOIN tr_coa b ON (b.id = a.id_coa)
            WHERE a.id = '$id'"
        );
    }

    function get_jenisvoucher()
    {
        $this->db->select('*');
        $this->db->from('tr_bank_coa');
        return $this->db->get();
    }

    public function insert()
    {
        $d_awal = (_post('d_berlaku_awal') == '') ? date('Y-m-d') : formatYmd(_post('d_berlaku_awal'));
        $d_akhir = (_post('d_berlaku_akhir') == '') ? '9999-09-09' : formatYmd(_post('d_berlaku_akhir'));
        $v_plafond = (replace_coma(_post('v_plafond')) == '') ? 0 : replace_coma(_post('v_plafond'));
        $id_kas_type = (_post('id_kas_type')) ? _post('id_kas_type') : null ;
        $id_area = (_post('id_area')) ? _post('id_area') : null ;
        $id_coa = (_post('id_coa')) ? _post('id_coa') : null ;

        /* $this->db->query(
            "UPDATE tr_bank_coa a SET d_berlaku_akhir = b.d_berakhir 
            FROM (
                SELECT id, ('$d_awal'::date - interval '1 day')::date AS d_berakhir 
                FROM tr_bank_coa 
                WHERE id_company = $this->id_company AND '$d_awal'::date BETWEEN d_berlaku_awal AND d_berlaku_akhir 
                AND id_kas_type = $id_kas_type AND id_area = '$id_area' AND id_coa = '$id_coa'
                ORDER BY d_berlaku_awal DESC LIMIT 1
            ) b WHERE b.id = a.id"
        ); */

        $data = array(
            'id_company' => $this->id_company,
            'id_coa' => $id_coa,
            'id_area' => $id_area,
            'id_kas_type' => $id_kas_type,
            'i_bank' => _post('i_bank'),
            'e_bank_name' => _post('e_bank_name'),
            'i_jenis_bank' => _post('i_jenis_bank'),
            'e_nomor_rekening' => _post('e_nomor_rekening'),
            'e_nama_rekening' => _post('e_nama_rekening'),
            'd_berlaku_awal' => $d_awal,
            'd_berlaku_akhir' => $d_akhir,
            'v_plafond' => $v_plafond,
        );
        $this->db->insert('tr_bank_coa', $data);

        $this->db->query(
            "UPDATE tr_bank_coa a SET d_berlaku_akhir = coalesce(b.next_d_berlaku,'9999-09-09'::date)
            FROM (
                select id, id_company, id_coa, id_area, id_kas_type, d_berlaku_awal, d_berlaku_akhir , 
                (LEAD(d_berlaku_awal) OVER (
                    PARTITION BY id_company, id_coa, id_area, id_kas_type ORDER BY d_berlaku_awal asc
                ) - interval '1 days')::date AS next_d_berlaku
                from tr_bank_coa 
                WHERE id_kas_type = $id_kas_type AND id_area = '$id_area' AND id_coa = '$id_coa' AND f_status = TRUE
                ORDER BY id_company, id_coa, id_area, id_kas_type, d_berlaku_awal    
            ) b WHERE b.id = a.id"
        );
    }

    public function update($id)
    {
        $d_awal = (_post('d_berlaku_awal') == '') ? date('Y-m-d') : formatYmd(_post('d_berlaku_awal'));
        $d_akhir = (_post('d_berlaku_akhir') == '') ? '9999-09-09' : formatYmd(_post('d_berlaku_akhir'));
        $v_plafond = (replace_coma(_post('v_plafond')) == '') ? 0 : replace_coma(_post('v_plafond'));
        $id_kas_type = (_post('id_kas_type')) ? _post('id_kas_type') : null ;
        $id_area = (_post('id_area')) ? _post('id_area') : null ;
        $id_coa = (_post('id_coa')) ? _post('id_coa') : null ;
        /* $this->db->query(
            "UPDATE tr_bank_coa a SET d_berlaku_akhir = b.d_berakhir 
            FROM (
                SELECT id, ('$d_awal'::date - interval '1 day')::date AS d_berakhir 
                FROM tr_bank_coa 
                WHERE id_company = $this->id_company AND '$d_awal'::date BETWEEN d_berlaku_awal AND d_berlaku_akhir 
                AND id_kas_type = $id_kas_type AND id_area = '$id_area' AND id_coa = '$id_coa' AND id <> '$id'
                ORDER BY d_berlaku_awal DESC LIMIT 1
            ) b WHERE b.id = a.id"
        ); */
        $data = array(
            'id_coa' => $id_coa,
            'id_area' => $id_area,
            'id_kas_type' => $id_kas_type,
            'i_bank' => _post('i_bank'),
            'e_bank_name' => _post('e_bank_name'),
            'i_jenis_bank' => _post('i_jenis_bank'),
            'e_nomor_rekening' => _post('e_nomor_rekening'),
            'e_nama_rekening' => _post('e_nama_rekening'),
            'd_berlaku_awal' => $d_awal,
            'd_berlaku_akhir' => $d_akhir,
            'v_plafond' => $v_plafond,
            'd_update' => current_datetime()
        );
        $this->db->where('id', $id);
        $this->db->update('tr_bank_coa', $data);

        $this->db->query(
            "UPDATE tr_bank_coa a SET d_berlaku_akhir = coalesce(b.next_d_berlaku,'9999-09-09'::date)
            FROM (
                select id, id_company, id_coa, id_area, id_kas_type, d_berlaku_awal, d_berlaku_akhir , 
                (LEAD(d_berlaku_awal) OVER (
                    PARTITION BY id_company, id_coa, id_area, id_kas_type ORDER BY d_berlaku_awal asc
                ) - interval '1 days')::date AS next_d_berlaku
                from tr_bank_coa 
                WHERE id_kas_type = $id_kas_type AND id_area = '$id_area' AND id_coa = '$id_coa' AND f_status = TRUE
                ORDER BY id_company, id_coa, id_area, id_kas_type, d_berlaku_awal    
            ) b WHERE b.id = a.id"
        );
    }


    public function jeniskas()
    {
        return $this->db->query("SELECT i_kas_type, e_kas_type_name FROM tr_kas_type WHERE f_status = 't' ORDER BY e_kas_type_name", FALSE);
    }

    public function cekkode($kode)
    {
        return $this->db->query("SELECT i_kode_kas FROM tr_bank_coa WHERE i_kode_kas = '$kode'", FALSE);
    }

    public function jenisbank($cari)
    {
        $cari = str_replace("'", "", $cari);
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("   SELECT 
                                        i_bank, 
                                        e_bank_name 
                                    FROM 
                                        tr_bank 
                                    WHERE 
                                        f_status = 't' 
                                    AND id_company = '$idcompany'
                                    AND (i_bank ilike '%$cari%' or e_bank_name ilike '%$cari%')", FALSE);
    }

    public function coa($cari, $kas)
    {
        $cari = str_replace("'", "", $cari);
        $jeniskas = $this->db->query("SELECT i_kas_type, e_kas_type_name FROM tr_kas_type WHERE i_kas_type = '$kas'", false)->row()->e_kas_type_name;
        return $this->db->query("
                                SELECT
                                    a.i_coa,
                                    a.e_coa_name
                                FROM
                                	tr_coa a
                                	LEFT JOIN 
                                		tr_coa_ledger b
                                		ON (a.i_coa_ledger = b.i_coa_ledger)
                                WHERE	
                                	a.e_coa_name ilike '%$jeniskas%' 
                                    OR b.e_coa_ledger_name ilike '%$jeniskas%'
                                ORDER BY
                                    a.i_coa
                                ", FALSE);
    }

    public function export()
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = "
            select
                concat(b.id, ' - ', b.e_kas_type_name) as jenis_kasbank,
                concat(c.i_coa, ' - ', c.e_coa_name) as coa,
                concat(left(c.i_coa,3),right(c.i_coa,3)) AS kode_kasbank,
                c.e_coa_name as nama_kasbank
            from tr_bank_coa a
            inner join tr_kas_type b on a.id_kas_type = b.id
            inner join tr_coa c on a.id_coa = c.id
            inner join tr_area d on a.id_area = d.id
            where a.id_company = $idcompany
        ";

        return $this->db->query($sql);
    }
}

/* End of file Mmaster.php */