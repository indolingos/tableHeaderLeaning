<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    /** List Datatable */
    public function data($i_menu, $folder)
    {
        $dfrom = (_post('dfrom')=='') ? _uri(4) : _post('dfrom') ;
        $dto = (_post('dto')=='') ? _uri(5) : _post('dto') ;
        $dfrom = formatYMD($dfrom);
        $dto = formatYMD($dto);

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT a.id AS no, a.id AS id, i_document, d_document, to_char(d_document,'yyyymm') AS i_periode, c.e_status_name,
                c.label_color, f.i_level, l.e_level_name, a.i_status,
                '$dfrom' AS dfrom, '$dto' AS dto, '$i_menu' as i_menu, '$folder' AS folder
            FROM tm_jurnal_voucher a
            INNER JOIN tr_status_document c ON (a.i_status = c.i_status)
            LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu g ON (g.i_menu = '$i_menu')
            WHERE a.id_company = '$this->id_company' AND a.i_status NOT IN ('5') AND d_document BETWEEN '$dfrom' AND '$dto'
            ORDER BY 1 DESC"
        );

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        /** Cek Hak Akses, Apakah User Bisa Edit */
        $datatables->add('action', function ($data) {
            $id         = encrypt_url(trim($data['id']));
            $i_status   = $data['i_status'];
            $dfrom      = encrypt_url($data['dfrom']);
            $dto        = encrypt_url($data['dto']);
            $date_from = $data['dfrom'];
            $date_to = $data['dto'];
            $i_periode  = $data['i_periode'];
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $i_level    = $data['i_level'];
            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-2x'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-2x'></i></a>";
                }

                if($i_status == '2'){
                    $data .= "<a href=\"#\" title='Tarik Dokumen' onclick='statuschange(\"$folder\",\"$id\",\"1\",\"$date_from\",\"$date_to\"); return false;'><i class='ti-reload text-warning fa-2x mr-3'></i></a>";
                }
            }

            if (check_role($i_menu, 7) && $i_status == '2') {
                if (($i_level == $this->i_level || $this->i_level == 1)) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-2x'></i></a>";
                }
            }

            if (check_role($i_menu, 4) && ($i_status == '1')) {
                $data .= "<a href=\"#\" title='Send Dokumen' onclick='statuschange(\"$folder\",\"$id\",\"2\",\"$date_from\",\"$date_to\"); return false;'><i class='fa fa-paper-plane-o text-primary fa-2x mr-3'></i></a>";
                $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$date_from\",\"$date_to\",\"all\"); return false;'><i class='ti-close text-danger mr-3 fa-2x'></i></a>";
            }

            if (check_role($i_menu, 5)) {
                if ($i_status == '6' or $i_status == '4') {
                    $data .= "<a href=\"#\" title='Cetak Voucher' onclick='cetak(\"$id\"); return false;'><i class='ti-printer fa-2x mr-3 text-warning'></i></a>";
                    // $data .= "<a href=\"" . base_url($folder . '/cform/cetak/' . encrypt_url($id)) . "\" title='Print' target='_blank'><i class='ti-printer text-warning mr-3 fa-lg'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('i_periode');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        return $datatables->generate();
    }

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND a.i_type = '16' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /** Get Area */
    public function get_CoA($cari, $i_coa)
    {
        $and = "";
        if ($i_coa) {
            $placeholders = implode(",", $i_coa);
            $and = " AND id NOT IN ($placeholders)";
        }
        return $this->db->query(
            "SELECT id AS i_coa, i_coa||' ~ '||e_coa_name AS coa
            FROM tr_coa
            WHERE f_status = TRUE AND (i_coa ILIKE '%$cari%' OR e_coa_name ILIKE '%$cari%') $and
            ORDER BY 2"
        );
    }

    /** Running Number Dokumen*/
    public function running_number($thbl, $tahun, $bln)
    {
        $cek = $this->db->query("SELECT substring(i_document, 1, 2) AS kode FROM tm_jurnal_voucher WHERE id_company = '$this->id_company' ORDER BY i_document DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'JV';
        }
        $query  = $this->db->query(
            "SELECT max(substring(i_document, 9, 5)) AS max
            FROM tm_jurnal_voucher
            WHERE to_char (d_document, 'yyyy') = '$tahun'
            AND to_char (d_document, 'MM') = '$bln'
            AND id_company = '$this->id_company'
            AND substring(i_document, 1, 2) = '$kode'
         ",
            false
        );
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 5) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "00001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /** Simpan Data */
    public function save()
    {
        $d_document = formatYmd(_post('d_document'));
        $ym = date('ym', strtotime($d_document));
        $Y = date('Y', strtotime($d_document));
        $bln = date('m', strtotime($d_document));
        $id_bagian = _post('id_bagian');
        $i_document = $this->running_number($ym, $Y, $bln);
        $table = array(
            'id_company' => $this->id_company,
            'id_bagian' => $id_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
        );
        $this->db->insert('tm_jurnal_voucher', $table);
        // Get the inserted ID
        $id = $this->db->insert_id();

        if ($this->input->post('jml') > 0) {
            if (is_array(_post('i_coa')) || is_object(_post('i_coa'))) {
                $i = 0;
                foreach (_post('i_coa') as $i_coa) {
                    $v_debet = str_replace(",", "", _post('v_debet_item')[$i]);
                    $v_kredit = str_replace(",", "", _post('v_kredit_item')[$i]);
                    $e_remark = _post('e_remark_item')[$i];
                    $f_debet = ($v_debet > 0) ? 't' : 'f';
                    $item = array(
                        'id_document'    => $id,
                        'id_coa'         => $i_coa,
                        'f_debet_credit' => $f_debet,
                        'v_debet'        => $v_debet,
                        'v_credit'       => $v_kredit,
                        'e_remark'       => $e_remark,
                        'n_sort'         => $i,
                    );
                    $this->db->insert('tm_jurnal_voucher_item', $item);
                    $i++;
                }
            } else {
                die;
            }
        } else {
            die;
        }

        return $id;
    }

    /** Get Data Untuk Edit */
    public function get_data($id)
    {
        return $this->db->query(
            "SELECT * FROM tm_jurnal_voucher WHERE id = '$id'"
        );
    }

    /** Get Data Untuk Edit Detail */
    public function get_data_detail($id)
    {
        return $this->db->query(
            "SELECT a.*, b.i_coa||' ~ '||b.e_coa_name AS coa
            FROM tm_jurnal_voucher_item a
            INNER JOIN tr_coa b ON (b.id = a.id_coa)
            WHERE id_document = $id ORDER BY n_sort"
        );
    }

    /** Update Data */
    public function update()
    {
        $id = _post('id');
        $d_document = formatYmd(_post('d_document'));
        $table = array(
            'd_document' => $d_document,
            'd_update'   => current_datetime(),
            'i_status'   => '1',
            'i_approve_urutan'   => '1'
        );
        $this->db->where('id', $id);
        $this->db->update('tm_jurnal_voucher', $table);

        if ($this->input->post('jml') > 0) {
            if (is_array(_post('i_coa')) || is_object(_post('i_coa'))) {
                $this->db->where('id_document', $id);
                $this->db->delete('tm_jurnal_voucher_item');
                $i = 0;
                foreach (_post('i_coa') as $i_coa) {
                    $v_debet = str_replace(",", "", _post('v_debet_item')[$i]);
                    $v_kredit = str_replace(",", "", _post('v_kredit_item')[$i]);
                    $e_remark = _post('e_remark_item')[$i];
                    $f_debet = ($v_debet > 0) ? 't' : 'f';
                    $item = array(
                        'id_document'    => $id,
                        'id_coa'         => $i_coa,
                        'f_debet_credit' => $f_debet,
                        'v_debet'        => $v_debet,
                        'v_credit'       => $v_kredit,
                        'e_remark'       => $e_remark,
                        'n_sort'         => $i,
                    );
                    $this->db->insert('tm_jurnal_voucher_item', $item);
                    $i++;
                }
            } else {
                die;
            }
        } else {
            die;
        }
    }

    /** Change Status */
    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query(
                "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				FROM tm_jurnal_voucher a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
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
                    $this->db->query("UPDATE tm_jurnal_voucher SET f_set_jurnal = TRUE WHERE id = '$id'");
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_jurnal_voucher');", FALSE);
            }
        } else {
            $data = array(
                'i_status' => $istatus,
                'i_approve_urutan' => 1,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_jurnal_voucher', $data);
    }
}
/* End of file Mmaster.php */
