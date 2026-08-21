<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $dfrom, $dto)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
        SELECT
            0 as no,
            a.i_transfer_keluar as id,
            a.i_transfer_keluar_id,
            to_char(a.d_transfer_keluar, 'dd-mm-yyyy') as d_transfer_keluar,
            c.i_supplier||' - '|| c.e_supplier_name AS e_supplier_name,
            a.v_jumlah::money AS v_jumlah,
            a.i_status,
            e.e_status_name,
            e.label_color,
            f.i_level,
            l.e_level_name,
            k.id_closing,
            '$dfrom' AS dfrom,
            '$dto' AS dto,
            '$i_menu' as i_menu,
            '$folder' AS folder
        FROM tm_transfer_keluar a 
        INNER JOIN tr_supplier c ON c.id = a.i_supplier
        JOIN tr_status_document e ON a.i_status = e.i_status
        LEFT JOIN tr_menu_approve f ON a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu'
        LEFT JOIN public.tr_level l ON f.i_level = l.i_level
        LEFT JOIN public.tm_menu gg ON
            (gg.i_menu = '$this->i_menu')
        LEFT JOIN (
            SELECT b.id_closing, id_closing_transaction,
            a.i_periode, b.f_open_closing
            FROM tm_closing a
            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
            WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
        ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_transfer_keluar, 'yyyymm'))
        WHERE 
            a.i_company = '$this->id_company' AND
            a.i_status <> '5'AND
            a.d_transfer_keluar BETWEEN to_date('$dfrom','dd-mm-yyyy') AND to_date('$dto','dd-mm-yyyy')
        ORDER BY a.d_transfer_keluar DESC
        SQL;

        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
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
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }

            if($id_closing == null) {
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
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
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
            "SELECT id, i_area, e_area FROM tr_area WHERE f_status = 't' AND i_area IN (SELECT i_area FROM public.tm_user_area WHERE id_company = '$this->id_company' AND username = '$this->username') ORDER BY 2,3"
        );
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian, $iarea, $id)
    {
        $area = $this->db->query("SELECT i_area FROM tr_area WHERE id = '$iarea' ")->row()->i_area;
        $cek = $this->db->query(
            "SELECT substring(i_transfer_keluar_id, 1, 2) AS kode FROM tm_transfer_keluar WHERE i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company' AND i_area = '$iarea' ORDER BY i_transfer_keluar DESC LIMIT 1"
        );

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'TF';
        }
        if (strlen($id) > 0) {
            $query = $this->db->query(
                "SELECT max(substring(i_transfer_keluar_id, 12, 4)) AS max FROM tm_transfer_keluar WHERE to_char (d_transfer_keluar, 'yyyy') = '$tahun' 
                AND i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company'
                AND i_transfer_keluar_id ILIKE '%$kode%' AND i_transfer_keluar <> '$id' "
            );
        } else {
            $query = $this->db->query(
                "SELECT max(substring(i_transfer_keluar_id, 12, 4)) AS max FROM tm_transfer_keluar WHERE to_char (d_transfer_keluar, 'yyyy') = '$tahun' 
                AND i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company'
                AND i_transfer_keluar_id ILIKE '%$kode%'"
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

    /*----------  CARI Supplier  ----------*/
    public function supplier($cari)
    {
        return $this->db->query(
            "SELECT id, i_supplier, '[ ' || i_supplier || ' ] - ' || e_supplier_name AS name
            FROM tr_supplier
            WHERE (e_supplier_name ILIKE '%$cari%' OR i_supplier ILIKE '%$cari%') AND f_status = 't' AND id_company = '$this->id_company'
            ORDER BY 3"
        );
    }

    /*----------  SIMPAN DATA  ----------*/
    public function runningid()
    {
        $this->db->select('max(i_transfer_keluar) AS id');
        $this->db->from('tm_transfer_keluar');
        return $this->db->get()->row()->id + 1;
    }
    
    public function create($id, $i_transfer_keluar_id, $i_bagian, $i_supplier, $i_bank, $d_transfer_keluar, $v_jumlah, $e_remark)
    {
        $data = array(
            'i_transfer_keluar' => $id,
            'i_transfer_keluar_id' => $i_transfer_keluar_id,
            'i_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_supplier' => $i_supplier,
            'i_bank' => $i_bank,
            'd_transfer_keluar' => $d_transfer_keluar,
            'v_jumlah' => $v_jumlah,
            'e_remark' => $e_remark
        );
        $this->db->insert('tm_transfer_keluar', $data);
    }
    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        $sql = <<<SQL
        SELECT a.*, b.i_bagian, b.e_bagian_name, d.i_supplier as i_supplier_code, 
            d.e_supplier_name, g.i_bank as i_bank_code, g.e_bank_name
            FROM tm_transfer_keluar a
            INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.i_company = b.id_company)
            INNER JOIN tr_supplier d ON (d.id = a.i_supplier)
            LEFT JOIN tr_bank g ON (g.id = a.i_bank)
            WHERE a.i_transfer_keluar = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function update($id, $i_transfer_keluar_id, $i_bagian, $i_supplier, $i_bank, $d_transfer_keluar, $v_jumlah, $e_remark)
    {
        $data = array(
            'i_transfer_keluar_id' => $i_transfer_keluar_id,
            'i_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_supplier' => $i_supplier,
            'i_bank' => $i_bank,
            'd_transfer_keluar' => $d_transfer_keluar,
            'v_jumlah' => $v_jumlah,
            'e_remark' => $e_remark,
            'd_update' => current_datetime()
        );
        $this->db->where('i_transfer_keluar', $id);
        $this->db->update('tm_transfer_keluar', $data);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query(
                "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_transfer_keluar a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.i_transfer_keluar = '$id'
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_transfer_keluar');", FALSE);
            }
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('i_transfer_keluar', $id);
        $this->db->update('tm_transfer_keluar', $data);
    }

    public function generate_nomor_dokumen($i_bagian=null, $i_tujuan=null, $tanggal=null) 
    {
        $kode = 'TFO';

        /** reformat tanggal dd-mm-yyyy ke yyyy-mm-dd */
        $_tanggal = date('Y-m-d', strtotime($tanggal));

        $id_company = $this->id_company;

        $e_periode = date('Y-m', strtotime($_tanggal));
        $where_tanggal = " AND to_char(d_transfer_keluar, 'yyyy-mm') = '$e_periode'";
        $periode = date('ym', strtotime($tanggal));

        $sql = "SELECT MAX(CAST(SUBSTRING(i_transfer_keluar_id FROM '-([0-9]+)$') AS integer)) AS max
                    FROM tm_transfer_keluar
                    WHERE i_bagian = '$i_bagian'
                    AND i_company = '$id_company'
                    $where_tanggal 
                    AND i_status <> '5'";

        $query = $this->db->query($sql);
        $result = $query->row()->max;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $count);

        return $generated;
    }

}
/* End of file Mmaster.php */