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

        $datatables->query("SELECT
                a.id,
                c.e_coa_type_name,
                b.e_coa_ledger_name,
                a.i_coa,
                a.e_coa_name,
                a.id_company,
                CASE
                    WHEN a.f_status = 't'
                    THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                '$i_menu' as i_menu,
                '$folder' as folder
            FROM tr_coa a
            LEFT JOIN tr_coa_ledger b ON (a.i_coa_ledger = b.i_coa_ledger)
            LEFT JOIN tr_coa_type c ON (a.id_coa_type = c.id)
            ORDER BY a.i_coa
        ", FALSE);
        $datatables->edit('status', function ($data) {
            $id         = trim($data['i_coa']);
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
                //$data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                $data   .= "<span class=\"label label-$warna\">$status</span>";
            } else {
                $data   .= "<span class=\"label label-$warna\">$status</span>";
            }
            return $data;
        });

        $datatables->add('action', function ($data) {
            $icoa   = trim($data['i_coa']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$icoa/\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$icoa/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg ml-2'></i></a>";
            }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id_company');

        return $datatables->generate();
    }

    public function cekkode($kode)
    {
        return $this->db->query("SELECT i_coa FROM tr_coa WHERE i_coa ='$kode'", FALSE);
    }

    public function cek_data($id)
    {
        return $this->db->query("
                                SELECT
                                    a.*,
                                    b.e_coa_ledger_name,
                                    c.e_coa_type_name
                                FROM
                                    tr_coa a
                                    LEFT JOIN
                                        tr_coa_ledger b ON (a.i_coa_ledger = b.i_coa_ledger)
                                    LEFT JOIN
                                        tr_coa_type c ON (a.id_coa_type = c.id AND b.id_coa_type = c.id)
                                WHERE
                                    i_coa='$id'
                                ", FALSE);
    }

    function get_coa()
    {
        $this->db->select('*');
        $this->db->from('tr_coa');
        return $this->db->get();
    }

    public function insert($icoa, $ecoaname, $icoagroup, $icoatype, $idcoatype)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'i_coa'         => $icoa,
            'e_coa_name'    => $ecoaname,
            'i_coa_ledger'  => $icoagroup,
            'i_coa_type'   => $icoatype,
            'id_coa_type'   => $idcoatype,
            'id_company'    => 0,
        );
        $this->db->insert('tr_coa', $data);
    }

    public function update($id, $icoa, $ecoaname, $icoagroup, $icoatype, $idcoatype)
    {
        $data = array(
            'i_coa'         => $icoa,
            'e_coa_name'    => $ecoaname,
            'i_coa_ledger'  => $icoagroup,
            'i_coa_type'   => $icoatype,
            'id_coa_type'   => $idcoatype
        );

        $this->db->where('id', $id);
        $this->db->update('tr_coa', $data);
    }


    public function groupcoa($cari)
    {
        return $this->db->query(
            "SELECT
                i_coa_ledger,
                concat(a.i_coa_ledger, ' ~ ', a.e_coa_ledger_name) as e_coa_ledger_name,
                concat(b.i_coa_type,' ~ ',b.e_coa_type_name) as e_coa_type_name
            FROM tr_coa_ledger a
            INNER JOIN tr_coa_type b ON (a.id_coa_type = b.id)
            WHERE a.f_status = 't' AND (i_coa_ledger like '%$cari%' or e_coa_ledger_name like '%$cari%')
            ORDER BY 3, i_coa_ledger
            ",
            FALSE
        );
    }

    public function gettype($id)
    {
        return $this->db->query("SELECT
                a.id_coa_type,
                b.i_coa_type,
                b.e_coa_type_name
            FROM tr_coa_ledger a
            INNER JOIN tr_coa_type b ON (a.id_coa_type = b.id)
            WHERE b.f_status = 't' AND a.i_coa_ledger = '$id'
            ", FALSE);
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_coa');
        $this->db->where('i_coa', $id);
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
        $this->db->where('i_coa', $id);
        $this->db->update('tr_coa', $data);
    }

    public function get_data()
    {
        $sql = <<<SQL
            SELECT aa.i_coa_type, aa.e_coa_type_name, aaa.i_coa_ledger, aaa.e_coa_ledger_name, a.i_coa, a.e_coa_name,
            COALESCE (b.f_kas_kecil, FALSE) AS f_kas_kecil,
            coalesce(b.f_kas_besar, FALSE) AS f_kas_besar,
            coalesce(b.f_kas_bank, FALSE) AS f_kas_bank,
            coalesce(b.f_alokasi_bank_masuk, FALSE) AS f_alokasi_bank_masuk,
            coalesce(b.f_alokasi_bank_keluar, FALSE) AS f_alokasi_bank_keluar,
            coalesce(b.f_alokasi_kas_besar, FALSE) AS f_alokasi_kas_besar,
            coalesce(b.f_alokasi_meterai, FALSE) AS f_alokasi_meterai,
            coalesce(b.f_alokasi_kas_masuk, FALSE) AS f_alokasi_kas_masuk,
            coalesce(b.f_alokasi_hutang_lain, FALSE) AS f_alokasi_hutang_lain,
            case when b.i_coa is null then 'f' else 't' end as f_status
            FROM tr_coa a
            INNER JOIN tr_coa_type aa ON (aa.id = a.id_coa_type)
            INNER JOIN tr_coa_ledger aaa ON (aaa.i_coa_ledger = a.i_coa_ledger)
            LEFT JOIN tr_coa_cover b ON (b.i_coa = a.i_coa AND b.id_company = '$this->id_company')
            WHERE a.f_status = TRUE
            ORDER BY 1,3,5
        SQL;
        return $this->db->query($sql);
    }
}

/* End of file Mmaster.php */
