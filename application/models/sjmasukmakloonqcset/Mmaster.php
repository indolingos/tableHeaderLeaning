<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function data($i_menu, $folder, $dfrom, $dto)
    {

        $id_company = $this->session->userdata('id_company');
        /*$cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_masuk_makloonqcset
            WHERE
                i_status <> '5'
                and d_document between to_date('$dfrom','dd-mm-yyyy') and to_date('$dto','dd-mm-yyyy') and  id_company = '$id_company'
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '".$this->session->userdata('i_departement')."'
                        AND i_level = '".$this->session->userdata('i_level')."'
                        AND username = '".$this->session->userdata('username')."'
                        AND id_company = '$id_company')

        ", FALSE);
        if ($this->session->userdata('i_departement')=='1') {
            $bagian = "";
        }else{
            if ($cek->num_rows()>0) {                
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            }else{
                $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '".$this->session->userdata('i_departement')."'
                        AND i_level = '".$this->session->userdata('i_level')."'
                        AND username = '".$this->session->userdata('username')."'
                        AND id_company = '$id_company')";
            }
        }*/

        $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND username = '" . $this->session->userdata('username') . "'
                        AND id_company = '$id_company')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                a.id AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                b.e_supplier_name,
                c.e_type_makloon_name,
                array_agg(distinct(dt.i_document)) AS i_reff,
                a.i_document_supplier,
                a.e_remark,
                e_status_name,
                label_color,
                a.i_status,
                f.i_level,
			    l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM tm_masuk_makloonqcset a
            inner join tm_masuk_makloonqcset_item ai on (a.id = ai.id_document)
            inner join tm_keluar_makloon_qcset_new dt on (dt.id = ai.id_document_reff)
            INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
            INNER JOIN tr_type_makloon c ON (c.id = a.id_type_makloon)
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            LEFT JOIN public.tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status <> '5' and a.d_document between to_date('$dfrom','dd-mm-yyyy') and to_date('$dto','dd-mm-yyyy') and a.id_company = '$id_company' $bagian
            group by  a.id, a.i_document, a.d_document, b.e_supplier_name, c.e_type_makloon_name, e_status_name, label_color, a.i_status, f.i_level, l.e_level_name, k.id_closing
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.i_document ASC
        ",
            FALSE
        );

        $datatables->edit('i_status', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('i_reff', function ($data) {
            return '<span>' . str_replace("}", "", str_replace("{", "", str_replace(",", "<br>", $data['i_reff']))) . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 2)) {
                $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 7)) {
                    if ($i_status == '2') {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('e_status_name');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DATA BAGIAN PEMBUAT DOKUMENT  ----------*/

    public function bagian()
    {
        $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian AND a.id_company = b.id_company', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->where('a.i_type', '08');
        $this->db->order_by('e_bagian_name');
        return $this->db->get();
    }

    /*----------  DATA TYPE MAKLOON SESUAI MENU  ----------*/

    public function typemakloon($i_menu)
    {
        /* $this->db->select('b.id, b.e_type_makloon_name');
        $this->db->from('tr_makloon_menu a');
        $this->db->join('tr_type_makloon b','b.id = a.id_makloon AND a.id_company = b.id_company','inner');
        $this->db->where('i_menu', $i_menu);
        $this->db->where('b.f_status', 't');
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        return $this->db->get(); */
        return $this->db->query("SELECT * FROM tr_type_makloon WHERE id_company = $this->id_company and f_panel = 't' and f_status = 't'");
    }

    public function runningnumber($thbl, $tahun, $ibagian, $itype)
    {
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 2) AS kode 
            FROM tm_masuk_makloonqcset 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_type_makloon = '$itype'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJ';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 9, 6)) AS max
            FROM
                tm_masuk_makloonqcset
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_type_makloon = '$itype'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            AND substring(i_document, 1, 2) = '$kode'
            AND substring(i_document, 4, 2) = substring('$thbl',1,2)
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

    /*----------  BACA PARTNER (SUPPLIER)  ----------*/

    public function partner($cari)
    {
        return $this->db->query("
            SELECT
                DISTINCT b.id,
                b.e_supplier_name
            FROM
                tr_supplier_makloon a
            INNER JOIN tr_supplier b ON
                (b.i_supplier = a.i_supplier
                AND a.id_company = b.id_company)
            INNER JOIN tr_type_makloon c ON
                (c.i_type_makloon = a.i_type_makloon
                AND a.id_company = c.id_company)
            WHERE
                b.f_status = 't'
                AND (e_supplier_name ILIKE '%$cari%')
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY
                b.e_supplier_name
        ", FALSE);
    }


    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_makloonqcset');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, $idocumentsup, $eremarkh, $dsup, $i_document_om = null)
    {
        $data = array(
            'id'              => $id,
            'id_company'      => $this->session->userdata('id_company'),
            'i_document'      => $idocument,
            'd_document'      => $ddocument,
            'i_bagian'        => $ibagian,
            'id_type_makloon' => $itype,
            'id_supplier'     => $ipartner,
            'i_document_supplier' => $idocumentsup,
            'e_remark'        => $eremarkh,
            'd_entry'         => current_datetime(),
            'd_supplier'      => ($dsup != '') ? $dsup : date('Y-m-d')
        );

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->insert('tm_masuk_makloonqcset', $data);
    }

    public function simpandetail($id, $id_reff, $idpanel, $qty, $eremark, $idmarker, $i_document_om = null, $i_document_sj_kirim = null, $n_quantity_sj_kirim = null, $id_product_wip = null, $n_qty_penyusun = null)
    {
        $data = array(
            'id_company'      => $this->session->userdata('id_company'),
            'id_document'     => $id,
            'id_document_reff' => $id_reff,
            'id_panel_item'   => $idpanel,
            'n_quantity'      => $qty,
            'n_quantity_sisa' => $qty,
            'e_remark'        => $eremark,
            'id_marker'       => $idmarker
        );

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        if ($i_document_sj_kirim != null) {
            $data['i_document_sj_kirim'] = $i_document_sj_kirim;
        }

        if ($n_quantity_sj_kirim != null) {
            $data['n_quantity_sj_kirim'] = $n_quantity_sj_kirim;
        }

        if ($id_product_wip != null) {
            $data['id_product_wip'] = $id_product_wip;
        }

        if ($n_qty_penyusun != null) {
            $data['n_qty_penyusun'] = $n_qty_penyusun;
        }

        $this->db->insert('tm_masuk_makloonqcset_item', $data);
    }

    public function changestatus($id, $istatus)
    {
        // if ($istatus=='6') {
        //     $data = array(
        //         'i_status'  => $istatus,
        //         'e_approve' => $this->session->userdata('username'),
        //         'd_approve' => date('Y-m-d'),
        //     );
        // }else{
        //     $data = array(
        //         'i_status' => $istatus,
        //     );
        // }
        // $this->db->where('id', $id);
        // $this->db->update('tm_masuk_makloonqcset', $data);

        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from tm_masuk_makloonqcset a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();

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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );

                    // update keluar qcset
                    $this->update_sisa_keluar($id);

                    /** update sisa OM */
                    $check = $this->update_sisa_by_document_om($id, $this->id_company);
                    
                    if (@$check['status'] === false) {
                        $response = [
                            'status' => 'saldo',
                            'message' => 'Sisa OM kurang dari quantity pemenuhan (Minus)!'
                        ];
                        echo json_encode($response); die();
                    }

                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_makloon_qcset_new');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_makloonqcset', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        return $this->db->query("
            SELECT
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.i_bagian,
                a.id_type_makloon,
                a.id_supplier,
                b.e_supplier_name,
                a.i_document_supplier,
                a.d_supplier,
                a.i_status,
                a.e_remark,
                e.e_bagian_name,
                f.e_type_makloon_name,
                a.i_document_om
            FROM tm_masuk_makloonqcset a
            INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian e ON (e.i_bagian = a.i_bagian AND a.id_company = e.id_company)
            INNER JOIN tr_type_makloon f ON (f.id = a.id_type_makloon)
            WHERE a.id = '$id'
        ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id)
    {
        return $this->db->query("
            SELECT a.id, b.id_document_reff, k.i_document, b.i_document_om, c.id as id_product_wip, c.i_product_wip, c.e_product_wipname, d.e_color_name, ki.n_quantity as keluarfull, ki.n_quantity_sisa as keluar, COALESCE(b.n_quantity, 0) as masuk, b.e_remark, p.id as id_panel, p.bagian, p.i_panel, b.id_marker, m.e_marker_name, 
                COALESCE(b.n_qty_penyusun, ki.n_qty_penyusun, p.n_qty_penyusun) n_qty_penyusun,
                COALESCE(b.n_quantity / COALESCE(b.n_qty_penyusun, ki.n_qty_penyusun, p.n_qty_penyusun)) AS n_quantity_product_wip, COALESCE(n.i_document, b.i_document_om) AS i_document_om
            FROM tm_masuk_makloonqcset a
            INNER JOIN tm_masuk_makloonqcset_item b ON (a.id = b.id_document)
            INNER JOIN tm_keluar_makloon_qcset_new k ON (k.id = b.id_document_reff)
            INNER JOIN tm_keluar_makloon_qcset_item_new ki ON (k.id = ki.id_document and b.id_panel_item = ki.id_panel_item)
            INNER JOIN tm_panel_item p ON (b.id_panel_item = p.id AND b.id_marker = p.id_marker)
            INNER JOIN tr_marker m ON (b.id_marker = m.id)
            inner join tr_product_wip c on (p.id_product_wip = c.id and c.id_company = $this->id_company)
            INNER JOIN tr_color d ON (c.i_color = d.i_color and c.id_company = d.id_company)
            LEFT JOIN tm_order_makloon_barang_jadi n ON n.id_document_ref = k.id AND n.table_name = 'tm_keluar_makloon_qcset_new'
            WHERE a.id = '$id'
            ORDER BY a.i_document, b.id, c.e_product_wipname ASC
        ", FALSE);
    }


    public function update($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, $idocumentsup, $eremarkh, $dsup, $i_document_om = null)
    {
        $data = array(
            /*'i_document'      => $idocument,*/
            'd_document'      => $ddocument,
            'i_bagian'        => $ibagian,
            'id_type_makloon' => $itype,
            'id_supplier'     => $ipartner,
            'i_document_supplier' => $idocumentsup,
            'e_remark'        => $eremarkh,
            'd_update'        => current_datetime(),
            'd_supplier'      => $dsup
        );
        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_makloonqcset', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (ON UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_masuk_makloonqcset_item');
    }


    public function referensieks($cari, $partner, $itype)
    {
        $cari = str_replace("'", "", $cari);
        // $sql = <<<SQL
        //     SELECT DISTINCT a.i_document, a.id, to_char(a.d_document, 'dd-mm-yyyy') as d_document
        //     FROM tm_keluar_makloon_qcset_new a
        //     INNER JOIN tm_keluar_makloon_qcset_item_new b ON (a.id = b.id_document)
        //     INNER JOIN tm_panel_item e ON (b.id_panel_item = e.id )
        //     inner join tr_product_wip c on (e.id_product_wip = c.id and c.id_company = $this->id_company)
        //     INNER JOIN tr_color d ON (c.i_color = d.i_color and c.id_company = d.id_company)
        //     left join tm_masuk_makloonqcset_item f ON (f.id_document_reff = b.id_document and f.id_document_reff = a.id)
        //     LEFT JOIN (
        //             SELECT id_document_reff, id_panel_item, sum(n_quantity) AS n_quantity
        //             FROM tm_masuk_makloonqcset_item a
        //             INNER JOIN tm_masuk_makloonqcset b ON b.id = a.id_document
        //             WHERE b.i_status IN ('1', '2', '3', '6')
        //             GROUP BY 1, 2
        //     ) x ON x.id_panel_item = b.id_panel_item AND x.id_document_reff = a.id
        //     LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_makloon_qcset_new' AND mm.i_status = '6'
        //     WHERE a.i_status = '6' 
        //         AND COALESCE(b.n_quantity, 0) > 0
        //         AND a.id_supplier = '$partner'
        //         AND a.id_type_makloon = '$itype' 
        //         /*AND (COALESCE((b.n_quantity - x.n_quantity), 0) > 0	OR f.id_document_reff IS NULL)*/
        //         AND (TRIM(a.i_document) ILIKE '%$cari%')
        //     GROUP BY 1,2,3	
        //     HAVING sum(b.n_quantity) > COALESCE (sum(x.n_quantity), 0)
        // SQL;
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    DISTINCT a.i_document, a.id, to_char(a.d_document,'dd-mm-yyyy') AS d_document, b.n_quantity AS n_quantity_keluar, COALESCE(x.n_quantity, 0) AS n_quantity_masuk
                FROM tm_keluar_makloon_qcset_new a
                INNER JOIN tm_keluar_makloon_qcset_item_new b ON (a.id = b.id_document)
                INNER JOIN tm_panel_item e ON (b.id_panel_item = e.id )
                INNER JOIN tr_product_wip c ON (e.id_product_wip = c.id AND c.id_company = $this->id_company)
                INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
                LEFT JOIN tm_masuk_makloonqcset_item f ON (f.id_document_reff = b.id_document AND f.id_document_reff = a.id)
                LEFT JOIN (	
                    SELECT
                        id_document_reff,
                        id_panel_item,
                        sum(n_quantity) AS n_quantity
                    FROM tm_masuk_makloonqcset_item a
                    INNER JOIN tm_masuk_makloonqcset b ON b.id = a.id_document
                    WHERE b.i_status IN ('1', '2', '3', '6') 
                    GROUP BY 1, 2 		
                ) x ON x.id_panel_item = b.id_panel_item AND x.id_document_reff = a.id
                LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id
                    AND mm.table_name = 'tm_keluar_makloon_qcset_new'
                    AND mm.i_status = '6'
                WHERE a.i_status = '6'
                    AND COALESCE(b.n_quantity, 0) > 0
                    AND a.id_supplier = '$partner'
                    AND a.id_type_makloon = '$itype' 
                    AND (TRIM(a.i_document) ILIKE '%$cari%')	
            ) 	
            SELECT 
                i_document, id, d_document
            FROM CTE	
            GROUP BY 1,2,3
            HAVING sum(n_quantity_keluar) > sum(n_quantity_masuk)
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function getdetailrefeks($id)
    {
        if (count($id) < 2) {
            $and = "AND a.id IN (" . $id[0] . ")";
            $and_ref = "AND a.id_document_reff IN (" . $id[0] . ")";
        } else {
            $in_str = "'" . implode("', '", $id) . "'";
            $and   = "AND a.id IN (" . $in_str . ")";
            $and_ref = "AND a.id_document_reff IN (" . $in_str . ")";
        }
        return $this->db->query(
            "SELECT a.i_document, a.id, b.id_panel_item, c.id as id_product_wip, 
            c.i_product_wip, c.e_product_wipname, d.e_color_name, b.n_quantity as n_quantity,e.id as id_panel, 
            e.bagian, e.i_panel, b.id_marker, m.e_marker_name, b.e_remark, x.n_quantity AS n_quantity_terima,
            COALESCE(b.n_qty_penyusun, e.n_qty_penyusun) n_qty_penyusun, 
            (b.n_quantity / e.n_qty_penyusun) AS n_quantity_product_wip, n.i_document AS i_document_om
            FROM tm_keluar_makloon_qcset_new a
            INNER JOIN tm_keluar_makloon_qcset_item_new b ON (a.id = b.id_document)
            INNER JOIN tm_panel_item e ON (b.id_panel_item = e.id and b.id_marker = e.id_marker)
            inner join tr_product_wip c on (e.id_product_wip = c.id and c.id_company = $this->id_company)
            INNER JOIN tr_color d ON (c.i_color = d.i_color and c.id_company = d.id_company)
            INNER JOIN tr_marker m ON (b.id_marker = m.id)
            LEFT JOIN (
                    SELECT id_panel_item, id_document_reff, sum(n_quantity) AS n_quantity FROM tm_masuk_makloonqcset_item a
                    INNER JOIN tm_masuk_makloonqcset b ON b.id = a.id_document
                    WHERE b.i_status IN ('1', '2', '3', '6')
                        $and_ref
                    GROUP BY 1, 2
            ) x on x.id_panel_item = b.id_panel_item AND x.id_document_reff = a.id
            LEFT JOIN tm_order_makloon_barang_jadi n ON n.id_document_ref = a.id AND n.table_name = 'tm_keluar_makloon_qcset_new'
            WHERE  COALESCE (b.n_quantity, 0) > 0 $and
            ORDER BY
                a.i_document, c.i_product_wip, c.e_product_wipname ASC
        ",
            FALSE
        );
    }


    public function updatekeluar($id_document_reff, $idpanel, $nquantity)
    {
        $this->db->query("
            update tm_keluar_makloon_qcset_item_new set n_quantity_sisa = n_quantity - $nquantity where id_document = '$id_document_reff' and id_panel_item = '$idpanel'
        ", FALSE);
    }

    public function cek_kode($kode, $ibagian, $itype)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_makloonqcset');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_type_makloon', $itype);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function cek_kodeedit($kode, $kodeold, $ibagian, $itype, $itypeold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_makloonqcset');
        $this->db->where('i_document', $kode);
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_type_makloon', $itype);
        // $this->db->where('id_type_makloon <>', $itypeold);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function running_number($tgl, $i_bagian)
    {
        $tanggal = date('Y-m-d', strtotime($tgl));
        $periode = date('ym', strtotime($tanggal));

        /** tentukan prefix berdasarkan bagian yang dituju */
        // $kode = 'SJ';
        /** update 20250714 penerimaan yang berkaitan dengan Order Makloon menggunakan kode BTM */
        $kode = "BTM";

        $sql = <<<SQL
                WITH CTE AS (
                    SELECT i_type FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
                )
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM tm_masuk_makloonqcset a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    WHERE b.i_type = (SELECT i_type FROM CTE)
                    AND a.id_company = $this->id_company
                    AND to_char(d_document, 'yymm') = '$periode'
                    AND i_status <> '5'
                    AND i_document LIKE '%$kode%';
        SQL;
        // var_dump($sql); die();

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        // $kode_lokasi = $this->session->userdata('short');
        $sql = <<<SQL
            SELECT b.e_kode_lokasi 
            FROM tr_bagian a
            INNER JOIN tr_type b ON b.i_type = a.i_type 
            WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $kode_lokasi = $query->row()->e_kode_lokasi;
        } else {
            $kode_lokasi = '000';
        }

        $generated = $kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);

        return $generated;
    }

    public function get_supplier($id)
    {
        $sql = "SELECT * FROM tr_supplier WHERE id = $id";
        return $this->db->query($sql);
    }

    public function data_referensi($id_company, $dfrom, $dto, $i_menu)
    {
        $sql_joined = null;
        $query = $this->db->get_where("produksi.tr_link_db", ['f_status' => 'true', 'id_company_tujuan' => $id_company]);

        if ($query->num_rows() > 0) {
            $all_sql = [];
            foreach ($query->result() as $key) {
                $sql = <<<SQL
                    SELECT * 
                    FROM produksi.dblink(
                        'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
                        $$ 
                        SELECT a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , regexp_replace(c.i_product_supplier, '(BR|PT)$', '') as i_product, replace(b.e_product_name, 'JASA PENGISIAN ', '') as e_product_name,
                        replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, s.e_size_name, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
                        from tm_sj a 
                        inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                        LEFT JOIN tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                        LEFT JOIN tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true and d.i_size = b.i_size)
                        LEFT JOIN tr_size s ON (s.i_size = d.i_size)
                        LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                        WHERE a.d_sj BETWEEN '$dfrom' AND '$dto'
                            AND a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from' 
                            AND a.i_company = '$key->id_company_unity' 
                            AND (b.i_product like '%BR' OR b.i_product like '%PT')
                            AND a.f_sj_cancel = FALSE AND b.n_deliver > 0
                            AND e.i_spb_po IS NOT NULL
                        ORDER by a.d_sj DESC, n_item_no asc
                        $$
                    ) AS get_data (
                        i_company int,
                        i_store varchar(10),
                        i_customer_id int,
                        i_sj varchar(50),
                        d_sj date,
                        i_product varchar(50),
                        e_product_name text,
                        e_product_motifname varchar(30),
                        e_size_name varchar(30),
                        d_sj_entry timestamp,
                        n_deliver NUMERIC,
                        n_item_no int,
                        i_spb_po varchar
                    )
                SQL;

                $all_sql[] = $sql;
            }

            $sql_joined = join(" UNION ALL ", $all_sql);
        }

        if ($sql_joined == null) {
            $sql_joined = '';
        }

        $sql_jasa_union = <<<SQL
            SELECT
                a.id_company,
                NULL AS i_store,
                NULL AS i_customer_id,
                a.i_document AS i_sj,
                a.d_document AS d_sj,
                e.i_product_base AS i_product,
                e.e_product_basename AS e_product_name,
                f.e_color_name AS e_product_motifname,
                g.e_size_name AS e_size_name,
                a.d_entry AS d_sj_entry,
                b.n_quantity AS n_deliver,
                b.id AS n_item_no,
                c.i_referensi_om AS i_spb_po
            FROM tm_sj a
            INNER JOIN tm_sj_item b ON b.id_document = a.id AND a.f_jasa = 't' AND a.e_table_name = 'tm_spj'
            INNER JOIN tm_spj c ON c.id = a.id_document_reff 
            INNER JOIN tr_customer d ON d.id = a.id_customer AND d.id_company_customer = $this->id_company
            INNER JOIN tr_product_base e ON e.id = b.id_product 
            INNER JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company 
            LEFT JOIN tr_size g ON g.id = e.id_size 	
            WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                AND (
                    (b.i_product_jasa LIKE '%BR' OR b.i_product_jasa LIKE '%PT')
                    AND c.i_referensi_om ILIKE '%PSN%'
                )
                AND a.i_status = '6'
                AND b.n_quantity > 0
            ORDER BY d_sj DESC, n_item_no ASC
        SQL;

        if ($sql_joined != '') {
            $sql_jasa_union = ' UNION ALL ' . $sql_jasa_union;
        }

        $sql = <<<SQL
            WITH CTE AS ($sql_joined $sql_jasa_union),
                CTB AS (
                SELECT distinct a.*,
                    c.i_document, d.e_supplier_name, b.id AS id_om, c.id AS id_document_ref,
                    c.i_document AS i_document_ref, c.id_supplier, c.id_type_makloon, 
                    cc.id_product_wip, e.i_product_base, f.e_color_name, g.e_size_name, cc.id_marker, cc.id_panel_item, p.bagian , p.i_panel, 
                    COALESCE(cc.n_qty_penyusun, p.n_qty_penyusun) n_qty_penyusun, 
                    cc.n_quantity AS n_quantity_panel, 
                    (cc.n_quantity / COALESCE(cc.n_qty_penyusun, p.n_qty_penyusun)) n_quantity_product_wip, 
                    m.i_material, m.e_material_name, cc.e_remark, cc.id
                FROM CTE a
                INNER JOIN tm_order_makloon_barang_jadi b ON b.i_document = a.i_spb_po AND b.table_name = 'tm_keluar_makloon_qcset_new' AND b.i_status = '6'
                INNER JOIN tm_order_makloon_barang_jadi_item bb ON bb.id_document = b.id
                INNER JOIN tr_product_wip bbc on bbc.id_product_base = bb.id_product_base
                INNER JOIN tm_keluar_makloon_qcset_new c ON c.id = b.id_document_ref AND c.id_company = b.id_company
                INNER JOIN tm_keluar_makloon_qcset_item_new cc ON cc.id_document = c.id AND cc.id_product_wip = bbc.id 
                INNER JOIN tr_supplier d ON d.id = c.id_supplier
                INNER JOIN tr_product_base e ON e.id = bbc.id_product_base AND trim(e.i_product_base) = trim(a.i_product)
                INNER JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company AND trim(f.e_color_name) = trim(a.e_product_motifname)
                INNER JOIN tm_panel_item p ON cc.id_panel_item = p.id
                INNER JOIN tr_material m ON p.id_material = m.id
                INNER JOIN tr_size g ON g.id = e.id_size AND upper(trim(g.e_size_name)) = upper(trim(a.e_size_name))
                LEFT JOIN (
                    SELECT h.i_document_sj_kirim, i.id
                    FROM tm_masuk_makloonqcset_item h 
                    INNER JOIN tm_masuk_makloonqcset i ON i.id = h.id_document
                    WHERE i.i_status NOT IN ('5','9') AND h.id_company = $this->id_company
                    ORDER BY 1 DESC
                ) i ON i.i_document_sj_kirim = a.i_sj
                /*
                LEFT JOIN tm_masuk_makloonqcset_item h ON h.i_document_sj_kirim = a.i_sj AND h.i_document_om = a.i_spb_po AND h.id_product_wip = bbc.id
                LEFT JOIN tm_masuk_makloonqcset i ON i.id = h.id_document AND i.i_status NOT IN ('5', '9')
                */
                WHERE b.i_status = '6' 
                    AND b.id_company = $this->id_company
                    AND bb.n_quantity_sisa > 0 /** cek masih ada sisa OM */
                    AND i.id IS NULL /** cek dokumen sudah diterima */
                ORDER BY i_sj, cc.id ASC 
            )
            SELECT 
                ROW_NUMBER() OVER() AS no, i_sj, d_sj, i_spb_po, i_document, e_supplier_name, id_om, id_document_ref, 
                i_document_ref, id_supplier, id_type_makloon, json_agg(a) AS data_json
            FROM CTB a
            GROUP BY 2,3,4,5,6,7,8,9,10,11
        SQL;

        // var_dump($sql); die();

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);

        $datatables->add('action', function ($data) use ($dfrom, $dto) {
            $no = $data['no'];
            $id_supplier = $data['id_supplier'];
            $id_document_ref = $data['id_document_ref'];
            $i_document_ref = $data['i_document_ref'];
            $json = $data['data_json'];
            $json_value = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');
            $action = <<<HTML
                <label class="custom-control custom-checkbox">
                        <input type="checkbox" id="chk_$no" name="items[$no][chk]" class="custom-control-input">
                        <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                        <input type="hidden" id="dfrom_$no" name="items[$no][dfrom]" value="$dfrom">
                        <input type="hidden" id="dto_$no" name="items[$no][dto]" value="$dto">
                        <input type="hidden" id="id_supplier_$no" name="items[$no][id_supplier]" value="$id_supplier">
                        <input type="hidden" id="id_document_ref_$no" name="items[$no][id_document_ref]" value="$id_document_ref">
                        <input type="hidden" id="i_document_ref_$no" name="items[$no][i_document_ref]" value="$i_document_ref">
                        <input type="hidden" id="data_json_$no" name="items[$no][data_json]" value='$json_value'>
                </label>
            HTML;
            return $action;
        });

        $datatables->hide('id_om');
        $datatables->hide('id_document_ref');
        $datatables->hide('i_document_ref');
        $datatables->hide('id_supplier');
        $datatables->hide('id_type_makloon');
        $datatables->hide('data_json');
        return $datatables->generate();
    }

    public function update_sisa_by_document_om($id, $id_company)
    {
        /** cek dokumen OM */
        $sql = "SELECT i_document_om FROM tm_masuk_makloonqcset_item WHERE id_document=$id";
        $query = $this->db->query($sql);

        if ($query->num_rows() >= 1 && @$query->row()->i_document_om != '') {
            $i_document_om = $query->row()->i_document_om;

            /** konvert i_dokumen_om ke array */
            $array = explode(',', $i_document_om);
            foreach ($array as $i) {
                /** sanitize input */
                $i = trim($i);
                /** cek ke OM barang jadi */
                $sql = "SELECT * FROM tm_order_makloon_barang_jadi WHERE i_document = '$i' AND id_company=$id_company AND i_status = '6'";
                $query = $this->db->query($sql);
                if ($query->num_rows() >= 1) {
                    /** sebelum update check hasil dari sisa, jika minus return error */
                    $sql = <<<SQL
                        SELECT (a.n_quantity_sisa - x.n_quantity) AS n_quantity_sisa  
                        FROM tm_order_makloon_barang_jadi_item a
                        INNER JOIN  (
                            SELECT
                                d.id,
                                b.id_marker,
                                bb.id_product_base,
                                b.n_quantity_sj_kirim AS n_quantity
                            FROM tm_masuk_makloonqcset a
                            INNER JOIN tm_masuk_makloonqcset_item b ON b.id_document = a.id
                            INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip 
                            INNER JOIN tm_order_makloon_barang_jadi c ON c.i_document = b.i_document_om AND c.id_company = a.id_company
                            INNER JOIN tm_order_makloon_barang_jadi_item d ON d.id_document = c.id AND d.id_product_base = bb.id_product_base
                            WHERE a.id = $id AND b.i_document_om = '$i_document_om' AND c.i_status = '6' AND a.i_status NOT IN ('5', '9') AND b.id_company = $id_company
                            GROUP BY 1,2,3,4
                        ) x ON x.id = a.id
                    SQL;

                    $is_error = false;
                    $query = $this->db->query($sql);
                    foreach (@$query->result() as $row) {
                        if ((int) $row->n_quantity_sisa < 0) {
                            // break the process
                            $is_error = true;
                            // echo json_encode($data);
                            break;
                        }
                    }

                    if ($is_error) {
                        $error = [
                            'status' => false,
                            'message' => 'Sisa OM kurang dari quantity pemenuhan (Minus)!'
                        ];
                        return $error;
                    }

                    /** update quantity sisa */
                    $sql = <<<SQL
                        UPDATE tm_order_makloon_barang_jadi_item a
                        SET n_quantity_sisa = n_quantity_sisa - x.n_quantity
                        FROM ( 
                            SELECT
                                d.id,
                                b.id_marker,
                                bb.id_product_base,
                                b.n_quantity_sj_kirim AS n_quantity
                            FROM tm_masuk_makloonqcset a
                            INNER JOIN tm_masuk_makloonqcset_item b ON b.id_document = a.id
                            INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip 
                            INNER JOIN tm_order_makloon_barang_jadi c ON c.i_document = b.i_document_om AND c.id_company = a.id_company
                            INNER JOIN tm_order_makloon_barang_jadi_item d ON d.id_document = c.id AND d.id_product_base = bb.id_product_base
                            WHERE a.id = $id AND b.i_document_om = '$i_document_om' AND c.i_status = '6' AND a.i_status NOT IN ('5', '9') AND b.id_company = $id_company
                            GROUP BY 1,2,3,4
                        ) x
                        WHERE x.id = a.id
                    SQL;
                    $this->db->query($sql);
                }
            }
        }
    }

    public function update_sisa_keluar($id_document)
    {
        $sql = <<<SQL
            UPDATE tm_keluar_makloon_qcset_item_new a
            SET n_quantity_sisa = a.n_quantity_sisa - x.n_quantity
            FROM (
                SELECT b.id, a.n_quantity 
                FROM tm_masuk_makloonqcset_item a
                INNER JOIN tm_keluar_makloon_qcset_item_new b ON b.id_document = a.id_document_reff
                    AND b.id_panel_item = a.id_panel_item
                WHERE a.id_document = $id_document
            ) x
            WHERE a.id = x.id
        SQL;
        
        $this->db->query($sql);
    }
}
/* End of file Mmaster.php */