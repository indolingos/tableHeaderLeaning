<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/

    function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $cek = $this->db->query("SELECT i_bagian FROM tm_masuk_material a WHERE i_status <> '5' AND id_company = '$this->id_company' $and AND i_bagian IN ( SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')", FALSE);
        if ($this->i_departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() == 1) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT DISTINCT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')";
            }
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "SELECT DISTINCT 0 AS NO,
                    a.id AS id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    d.e_bagian_name,
                    e.i_document document_referensi,
                    a.e_remark,
                    e_status_name,
                    label_color,
                    g.i_level,
                    l.e_level_name,
                    a.i_status,
                    k.id_closing,
                    '$i_menu' AS i_menu,
                    '$folder' AS folder,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto
                FROM tm_masuk_material a
                INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
                INNER JOIN tr_bagian d ON (d.i_bagian = a.i_bagian AND a.id_company = d.id_company)
                LEFT JOIN tm_stb_material e ON (e.id = a.id_document_referensi)
                LEFT JOIN tr_menu_approve g ON (
                    a.i_approve_urutan = g.n_urut
                    AND g.i_menu = '$i_menu'
                )
                LEFT JOIN public.tr_level l ON (g.i_level = l.i_level)
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.i_status <> '5' AND d.i_type = '09'
                    AND a.id_company = '$this->company' $and $bagian
                ORDER BY a.id";

        $cte = <<<SQL
            WITH CTE AS ($sql)
            SELECT NO, id, i_document, d_document, e_bagian_name, document_referensi, e_remark,
                e_status_name, label_color, i_level, e_level_name, i_status, id_closing,
                i_menu, folder, dfrom, dto 
            FROM CTE 
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;
        $datatables->query($cte);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id         = $data['id'];
            $i_status   = trim($data['i_status']);
            $i_level    = $data['i_level'];
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $id_closing        = $data['id_closing'];
            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  BACA BAGIAN PEMBUAT  ----------*/

    public function bagian()
    {
        $sql = "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement, a.id_company, cc.name
                    FROM tr_bagian a 
                    INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
                    LEFT JOIN tr_type c on (a.i_type = c.i_type)
                    LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
                    LEFT JOIN public.company cc ON cc.id=a.id_company
                    WHERE a.f_status = 't' 
                        AND b.i_departement = '$this->i_departement' 
                        AND username = '$this->username' 
                        AND a.id_company = '$this->id_company'
                    ORDER BY 5, 3 ASC NULLS LAST";

        // var_dump($sql);

        return $this->db->query($sql, false);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("SELECT 
                substring(i_document, 1, 3) AS kode 
            FROM tm_masuk_material 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '$this->id_company'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'BBM';
        }
        $query  = $this->db->query("SELECT
                max(substring(i_document, 10, 4)) AS max
            FROM
                tm_masuk_material
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '$this->id_company'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 2) = substring('$thbl',1,2)
        ", false);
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
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*----------  CEK NO DOKUMEN  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_material');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI DATA REFERENSI  ----------*/

    public function data_referensi($cari, $i_bagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->id_company;
        }

        $sql = "SELECT DISTINCT tsm.id, tsm.i_document||' - '||to_char(tsm.d_document, 'dd FMMonth yyyy') i_document, 
                        c.id AS id_company, c.name, 
                        c2.id AS id_company_pengirim, c2.name AS name_pengirim
                        FROM tm_stb_material tsm
                        INNER JOIN tm_stb_material_item tsmi ON tsmi.id_document = tsm.id
                        INNER JOIN public.company c ON c.id = tsm.id_company_receive
                        INNER JOIN public.company c2 ON c2.id = tsm.id_company
                        WHERE id_company_receive = '$id_company'
                            AND i_bagian_receive = '$i_bagian' 
                            AND i_document ILIKE '%$cari%' 
                            AND tsm.i_status = '6' 
                            AND round(n_quantity_sisa,4) > 0.0001
                        ORDER BY 3 ASC, 1 DESC ";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    /*----------  DETAIL DATA REFERENSI  ----------*/

    public function detail_referensi($id, $i_bagian)
    {
        /* return $this->db->query("SELECT a.*, b.i_material, b.e_material_name, c.e_satuan_name, a.id as id_item_stb FROM tm_stb_material_item a
        LEFT JOIN tr_material b ON (a.id_material = b.id) 
        LEFT JOIN tr_satuan c ON (
            c.i_satuan_code = b.i_satuan_code 
            AND b.id_company = c.id_company
        )
        WHERE id_document = '$id'
        ORDER BY b.i_material"); */
        return $this->db->query(
            "SELECT a.*, e.i_product_wip||' ~ '||e.e_product_wipname||' ~ '||f.e_color_name||' ~ '||g.e_size_name AS product, b.i_material, b.e_material_name, c.e_satuan_name, a.id as id_item_stb 
            FROM tm_stb_material_item a
            INNER JOIN tm_memo_permintaan_item d ON (d.id = a.id_referensi_item)
            INNER JOIN tr_product_wip e ON (e.id = d.id_product)
            INNER JOIN tr_color f ON (f.i_color = e.i_color AND e.id_company = f.id_company)
            LEFT JOIN tr_size g ON (g.id = e.id_size)
            LEFT JOIN tr_material b ON (a.id_material = b.id) 
            LEFT JOIN tr_satuan c ON (
                c.i_satuan_code = b.i_satuan_code 
                AND b.id_company = c.id_company
            )
            WHERE a.id_document = '$id' and round(a.n_quantity_sisa,4) > 0.0001
            ORDER BY b.i_material, product"
        );
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_material');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $i_document, $d_document, $i_bagian, $i_referensi, $e_remark, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->id_company;
        }

        $data = array(
            'id' => $id,
            'id_company' => $id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_document_referensi' => $i_referensi,
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_masuk_material', $data);
    }

    public function simpandetail($id, $id_material, $n_quantity, $e_remark_item, $id_item_stb)
    {
        $data = array(
            'id_document' => $id,
            'id_material' => $id_material,
            'id_item_stb' => $id_item_stb,
            'n_quantity' => $n_quantity,
            'e_remark' => $e_remark_item
        );
        $this->db->insert('tm_masuk_material_item', $data);
    }

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit($id)
    {
        return $this->db->query("SELECT a.*, b.e_bagian_name, c.i_document||' - '||to_char(c.d_document, 'dd FMMonth yyyy') i_document_referensi
            FROM tm_masuk_material a 
                INNER JOIN tr_bagian b ON (
                    b.i_bagian = a.i_bagian 
                    AND a.id_company = b.id_company
                )
                INNER JOIN tm_stb_material c ON (c.id = a.id_document_referensi)
            WHERE a.id = '$id'");
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        // return $this->db->query("SELECT a.*, b.i_material, b.e_material_name, c.e_satuan_name, d.n_quantity n_quantity_reff, d.n_quantity_sisa n_quantity_reff_sisa 
        //     FROM tm_masuk_material_item a 
        //     INNER JOIN tr_material b ON (b.id = a.id_material)
        //     INNER JOIN tr_satuan c ON (
        //         c.i_satuan_code = b.i_satuan_code
        //         AND b.id_company = c.id_company
        //     )
        //     INNER JOIN (
        //         SELECT a.id, b.id_material, b.n_quantity, b.n_quantity_sisa FROM tm_masuk_material a
        //         INNER JOIN tm_stb_material_item b ON (b.id_document = a.id_document_referensi)
        //         WHERE a.id = '$id'
        //     ) d ON (
        //         d.id = a.id_document AND a.id_material = d.id_material
        //     )
        //     WHERE id_document = '$id'
        //     ORDER BY a.id");

        return $this->db->query(
            "SELECT a.*, i_product_wip||' ~ '||e_product_wipname||' ~ '||e_color_name||' ~ '||e_size_name AS product, b.i_material, b.e_material_name, c.e_satuan_name, d.n_quantity n_quantity_reff, d.n_quantity_sisa n_quantity_reff_sisa 
            FROM tm_masuk_material_item a 
            INNER JOIN tr_material b ON (b.id = a.id_material)
            INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
            inner join tm_stb_material_item d on (d.id = a.id_item_stb)
            INNER JOIN tm_memo_permintaan_item e ON (e.id = d.id_referensi_item)
            INNER JOIN tr_product_wip f ON (f.id = e.id_product)
            INNER JOIN tr_color g ON (g.i_color = f.i_color AND f.id_company = g.id_company)
            LEFT JOIN tr_size h ON (h.id = f.id_size)
            WHERE a.id_document = '$id'
            ORDER BY i_material, product"
        );
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $i_document, $d_document, $i_bagian, $i_referensi, $e_remark)
    {
        $data = array(
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_document_referensi' => $i_referensi,
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_material', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_masuk_material_item');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_masuk_material a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status'  => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_masuk_material');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_material', $data);
    }
    /* public function changestatus($id,$istatus)
    {
        if ($istatus=='6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_material', $data);
    } */

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa_old($id)
    {
        /*----------  Cek ada data atau tidak  ----------*/

        $query = $this->db->query("sSELECT id_document_referensi, id_material, n_quantity
            FROM tm_masuk_material a, tm_masuk_material_item b 
            WHERE a.id = b.id_document AND a.id = $id");

        /*----------  Jika Data Ada  ----------*/

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Cek Sisa Di Item Tidak Kurang Dari Pemenuhan  ----------*/

                $ceksisa1 = $this->db->query("SELECT n_quantity_sisa
                    FROM tm_stb_material_item
                    WHERE id_document = $key->id_document_referensi
                        AND id_material = $key->id_material
                        AND n_quantity_sisa >= $key->n_quantity
                ", FALSE);
                if ($ceksisa1->num_rows() > 0) {

                    /*----------  Update Sisa Di Packing  ----------*/

                    $this->db->query("UPDATE tm_stb_material_item
                        SET 
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE 
                            id_document = $key->id_document_referensi
                            AND id_material = $key->id_material
                            AND n_quantity_sisa >= $key->n_quantity
                    ", FALSE);
                } else {
                    return "gagal";
                }
            }
        } else {
            return "gagal";
        }
    }


    public function updatesisa($id)
    {
        /*----------  Cek ada data atau tidak  ----------*/

        $query = $this->db->query("select id_item_stb , n_quantity from tm_masuk_material_item where id_document = $id");

        /*----------  Jika Data Ada  ----------*/

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Cek Sisa Di Item Tidak Kurang Dari Pemenuhan  ----------*/

                $ceksisa1 = $this->db->query("SELECT n_quantity_sisa FROM tm_stb_material_item where id  = $key->id_item_stb ", FALSE);
                if ($ceksisa1->num_rows() > 0) {

                    /*----------  Update Sisa Di Packing  ----------*/

                    $this->db->query("UPDATE tm_stb_material_item SET n_quantity_sisa = n_quantity_sisa - $key->n_quantity WHERE id = $key->id_item_stb
                    ", FALSE);
                } else {
                    return "gagal";
                }
            }
        } else {
            return "gagal";
        }
    }

    public function running_number($tgl, $i_bagian)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_masuk_material');
        return $running_number->generate();
    }

    public function check_quantity_sisa_referensi($id_item_stb)
    {
        $sql = <<<SQL
            SELECT n_quantity_sisa FROM tm_stb_material_item WHERE id = $id_item_stb
        SQL;

        return $this->db->query($sql);
    }

    public function validasi_sisa_stb_kirim($id)
    {
        $sql = <<<SQL
            SELECT a.n_quantity, b.n_quantity_sisa
            FROM tm_masuk_material_item a
            INNER JOIN tm_stb_material_item b ON b.id = a.id_item_stb
            WHERE a.id_document = $id
        SQL;

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */