<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_masuk_qcset_new2';
    protected $table_item = 'tm_masuk_qcset_item_new2';

    public function data($i_menu, $folder, $dfrom, $dto)
    {

        $id_company = $this->id_company;
        // $cek = $this->db->query("
        //     SELECT
        //         i_bagian
        //     FROM
        //         tm_masuk_qcset_new2
        //     WHERE
        //         i_status <> '5'
        //         and d_document between to_date('$dfrom','dd-mm-yyyy') and to_date('$dto','dd-mm-yyyy') and  id_company = '$id_company'
        //         AND i_bagian IN (
        //             SELECT
        //                 i_bagian
        //             FROM
        //                 tr_departement_cover
        //             WHERE
        //                 i_departement = '" . $this->session->userdata('i_departement') . "'
        //                 /*AND i_level = '" . $this->session->userdata('i_level') . "'*/
        //                 AND username = '" . $this->session->userdata('username') . "'
        //                 AND id_company = '$id_company')

        // ", FALSE);
        // if ($this->session->userdata('i_departement') == '1') {
        //     $bagian = "";
        // } else {
        //     if ($cek->num_rows() > 0) {
        //         $i_bagian = $cek->row()->i_bagian;
        //         $bagian = "AND a.i_bagian = '$i_bagian' ";
        //     } else {
        //         $bagian = "AND a.i_bagian IN (SELECT
        //                 i_bagian
        //             FROM
        //                 tr_departement_cover
        //             WHERE
        //                 i_departement = '" . $this->session->userdata('i_departement') . "'
        //                 AND i_level = '" . $this->session->userdata('i_level') . "'
        //                 AND username = '" . $this->session->userdata('username') . "'
        //                 AND id_company = '$id_company')";
        //     }
        // }

        $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND username = '" . $this->session->userdata('username') . "'
                        AND id_company = '$id_company')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("
        WITH CTE AS (
            SELECT
                0 AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_document_reff,
                CONCAT(dt.i_document,' | ',je.e_jenis_name) as i_document_reff,
                a.i_bagian,
                bg.e_bagian_name,
                concat(cc.short,' ~ ',be.e_bagian_name) as e_pengirim_name,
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
                '$dto' AS dto,
                a.d_document AS document_ymd,
                '$this->table_header' AS tablename,
                'new' AS jenis
            FROM tm_masuk_qcset_new2 a
            inner join tm_masuk_qcset_item_new2 ai on (a.id = ai.id_document)
            inner join tm_stb_cutting_new dt on (dt.id = a.id_document_reff)
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian bg ON (bg.i_bagian = a.i_bagian AND bg.id_company = '$id_company')
            LEFT JOIN public.tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN tr_bagian be ON (be.i_bagian = a.i_pengirim AND be.id_company = dt.id_company)
            LEFT JOIN tr_jenis_barang_keluar je ON (a.id_jenis_barang_keluar = je.id)
            LEFT JOIN public.company cc on (cc.id = be.id_company)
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
            group by  a.id, a.i_document, dt.i_document, je.e_jenis_name, cc.short, bg.e_bagian_name, be.e_bagian_name, a.d_document, e_status_name, label_color, a.i_status, f.i_level, l.e_level_name, k.id_closing

                    UNION ALL

            SELECT
                0 AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_document_reff,
                CONCAT(dt.i_document,' | ',je.e_jenis_name) as i_document_reff,
                a.i_bagian,
                bg.e_bagian_name,
                concat(cc.short,' ~ ',be.e_bagian_name) as e_pengirim_name,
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
                '$dto' AS dto,
                a.d_document AS document_ymd,
                'tm_masuk_qcset_new' AS tablename,
                'old' AS jenis
            FROM tm_masuk_qcset_new a
            inner join tm_masuk_qcset_item_new ai on (a.id = ai.id_document)
            inner join tm_stb_cutting dt on (dt.id = a.id_document_reff)
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian bg ON (bg.i_bagian = a.i_bagian AND bg.id_company = '$id_company')
            LEFT JOIN public.tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN tr_bagian be ON (be.i_bagian = a.i_pengirim AND be.id_company = dt.id_company)
            LEFT JOIN tr_jenis_barang_keluar je ON (a.id_jenis_barang_keluar = je.id)
            LEFT JOIN public.company cc on (cc.id = be.id_company)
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
            group by  a.id, a.i_document, dt.i_document, je.e_jenis_name, cc.short, bg.e_bagian_name, be.e_bagian_name, a.d_document, e_status_name, label_color, a.i_status, f.i_level, l.e_level_name, k.id_closing
            ORDER BY document_ymd DESC
        )
        SELECT 
            NO, id, i_document, d_document, id_document_reff, i_document_reff,
            i_bagian, e_bagian_name, e_pengirim_name, e_remark, e_status_name, label_color,
            i_status, i_level, e_level_name, id_closing,
            i_menu, folder, dfrom, dto, document_ymd,
            tablename, jenis
        FROM CTE 
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, document_ymd DESC
        ", FALSE);

        $datatables->edit('i_status', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('id_document_reff', function ($data) {
            return '<span>' . str_replace("}", "", str_replace("{", "", str_replace(",", "<br>", $data['id_document_reff']))) . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $i_level  = trim($data['i_level']);
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $d_document = $data['d_document'];
            $tablename = $data['tablename'];
            $jenis = $data['jenis'];
            $id_closing      = $data['id_closing'];

            $data     = '';

            if (check_role($i_menu, 2)) {
                if (/* formatYMD($d_document) >= '2025-03-01' ||  */$jenis == 'new') {
                    $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
                } else {
                    $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view_old/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
                }
            }

            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        if (/* formatYMD($d_document) >= '2025-03-01' ||  */$jenis == 'new') {
                            $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                        } else {
                            $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval_old/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                        }
                    }
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('id_document_reff');
        $datatables->hide('i_bagian');
        $datatables->hide('e_status_name');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('document_ymd');
        $datatables->hide('tablename');
        $datatables->hide('jenis');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DATA BAGIAN PEMBUAT DOKUMENT  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT * FROM tr_bagian WHERE id_company = $this->id_company AND i_type = '08'", false);
    }

    public function pengirim($cari, $pembuat)
    {
        $sql = "SELECT distinct b.id AS i_bagian, concat(short,' ~ ',b.e_bagian_name) AS e_bagian_name, upper(c.name) as name
        from tm_stb_cutting_new a 
        inner join tr_bagian b on (a.id_company = b.id_company and a.i_bagian = b.i_bagian)
        inner join public.company c on (c.id = b.id_company)
        where a.id_company_tujuan = '$this->id_company' AND b.e_bagian_name ILIKE '%$cari%'
        ORDER BY 3,2";

        return $this->db->query($sql);
    }

    /*----------  DATA TYPE MAKLOON SESUAI MENU  ----------*/

    public function typemakloon($i_menu)
    {
        $this->db->select('b.id, b.e_type_makloon_name');
        $this->db->from('tr_makloon_menu a');
        $this->db->join('tr_type_makloon b', 'b.id = a.id_makloon AND a.id_company = b.id_company', 'inner');
        $this->db->where('i_menu', $i_menu);
        $this->db->where('b.f_status', 't');
        $this->db->where('a.id_company', $this->id_company);
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $kode = 'BBM';
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 4)) AS max
            FROM
                tm_masuk_qcset_new2
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '$this->id_company'
            AND i_document ILIKE '%$kode%'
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
                AND a.id_company = '$this->id_company'
            ORDER BY
                b.e_supplier_name
        ", FALSE);
    }


    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_qcset_new2');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $idocument, $ddocument, $ibagian, $id_document_reff, $idjenis, $pengirim, $eremarkh, $i_document_om=null)
    {
        $pengirim = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id = '$pengirim'")->row()->i_bagian;
        $data = array(
            'id'              => $id,
            'id_company'      => $this->id_company,
            'i_document'      => $idocument,
            'd_document'      => $ddocument,
            'i_bagian'        => $ibagian,
            'id_document_reff' => $id_document_reff,
            'e_remark'        => $eremarkh,
            'd_entry'         => current_datetime(),
            'id_jenis_barang_keluar' => $idjenis,
            'i_pengirim'      => $pengirim
        );
        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }
        $this->db->insert('tm_masuk_qcset_new2', $data);
    }

    public function simpandetail($id, $id_stb_cutting_item, $idpanel, $nquantity, $e_remark_item, $qty_penyusun)
    {
        $data = array(
            'id_document'         => $id,
            'id_stb_cutting_item' => $id_stb_cutting_item,
            'id_panel_item'       => $idpanel,
            'n_quantity'          => $nquantity,
            'n_quantity_penyusun' => $qty_penyusun,
            'e_remark'            => $e_remark_item,
        );
        $this->db->insert('tm_masuk_qcset_item_new2', $data);
    }

    public function changestatus($id, $istatus)
    {
        $cek_table = $this->db->query("SELECT * FROM tm_masuk_qcset_new2 WHERE id = '$id'");
        $table_name = ($cek_table->num_rows() > 0) ? 'tm_masuk_qcset_new2' : 'tm_masuk_qcset_new';
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from $table_name a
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
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stb_cutting_new');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($table_name, $data);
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
                a.i_pengirim,
                a.id_document_reff,
                a.i_status,
                a.e_remark,
                e.e_bagian_name,
                ef.e_bagian_name as e_pengirim_name,
                f.i_document as i_document_reff, 
                f.id as id_reff, 
                to_char(f.d_document, 'dd-mm-yyyy') as d_document_reff,
                a.id_jenis_barang_keluar,
                je.e_jenis_name,
                a.i_document_om
            FROM tm_masuk_qcset_new2 a
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian e ON (e.i_bagian = a.i_bagian AND a.id_company = e.id_company)
            INNER JOIN tm_stb_cutting_new f ON (a.id_document_reff = f.id)
            INNER JOIN tr_bagian ef ON (ef.i_bagian = a.i_pengirim AND ef.id_company = f.id_company)
            LEFT JOIN tr_jenis_barang_keluar je ON (a.id_jenis_barang_keluar = je.id)
            WHERE a.id = '$id'
        ", FALSE);
    }

    public function dataedit_old($id)
    {
        return $this->db->query("
            SELECT
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.i_bagian,
                a.i_pengirim,
                a.id_document_reff,
                a.i_status,
                a.e_remark,
                e.e_bagian_name,
                ef.e_bagian_name as e_pengirim_name,
                f.i_document as i_document_reff, 
                f.id as id_reff, 
                to_char(f.d_document, 'dd-mm-yyyy') as d_document_reff,
                a.id_jenis_barang_keluar,
                je.e_jenis_name
            FROM tm_masuk_qcset_new a
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian e ON (e.i_bagian = a.i_bagian AND a.id_company = e.id_company)
            INNER JOIN tm_stb_cutting f ON (a.id_document_reff = f.id)
            INNER JOIN tr_bagian ef ON (ef.i_bagian = a.i_pengirim AND ef.id_company = f.id_company)
            LEFT JOIN tr_jenis_barang_keluar je ON (a.id_jenis_barang_keluar = je.id)
            WHERE a.id = '$id'
        ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id)
    {
        $sql = "SELECT b.id AS id_item, k.i_document, ki.id_realisasi_item::varchar||c.id||p.id_material::varchar as id_product_wip, c.i_product_wip, c.e_product_wipname, d.e_color_name, ki.n_quantity as keluarfull, ki.n_quantity as keluar, 
                    COALESCE(b.n_quantity, 0) as masuk, b.e_remark, p.id as id_panel, p.bagian, p.i_panel, b.n_quantity_penyusun, m.i_material, m.e_material_name, s.e_remark AS e_size_remark
                FROM tm_masuk_qcset_new2 a
                INNER JOIN tm_masuk_qcset_item_new2 b ON (a.id = b.id_document)
                INNER JOIN tm_stb_cutting_new k ON (k.id = a.id_document_reff)
                INNER JOIN tm_stb_cutting_item_new ki ON (
                    k.id = ki.id_document AND b.id_panel_item = ki.id_panel_item AND b.id_stb_cutting_item = ki.id
                )
                INNER JOIN tm_panel_item p ON (b.id_panel_item = p.id)
                inner join tr_product_wip c on (
                    p.id_product_wip = c.id and c.id_company = $this->id_company
                )
                INNER JOIN tr_color d ON (
                    c.i_color = d.i_color and c.id_company = d.id_company
                )
                INNER JOIN tr_material m ON (m.id = p.id_material)
                LEFT JOIN tr_size s ON s.id = c.id_size
                WHERE a.id = '$id'
                ORDER BY a.i_document, c.e_product_wipname ASC";

        return $this->db->query($sql, FALSE);
    }

    public function dataeditdetail_old($id)
    {
        return $this->db->query("SELECT a.id, k.i_document, c.id||p.id_material::varchar as id_product_wip, c.i_product_wip, c.e_product_wipname, d.e_color_name, ki.n_quantity as keluarfull, ki.n_quantity as keluar, 
                COALESCE(b.n_quantity, 0) as masuk, b.e_remark, p.id as id_panel, p.bagian, p.i_panel, b.n_quantity_penyusun, m.i_material, m.e_material_name, s.e_remark AS e_size_remark
            FROM tm_masuk_qcset_new a
            INNER JOIN tm_masuk_qcset_item_new b ON (a.id = b.id_document)
            INNER JOIN tm_stb_cutting k ON (k.id = a.id_document_reff)
            INNER JOIN tm_stb_cutting_item ki ON (
                k.id = ki.id_document AND b.id_panel_item = ki.id_panel_item
            )
            INNER JOIN tm_panel_item p ON (b.id_panel_item = p.id)
            inner join tr_product_wip c on (
                p.id_product_wip = c.id and c.id_company = $this->id_company
            )
            INNER JOIN tr_color d ON (
                c.i_color = d.i_color and c.id_company = d.id_company
            )
            INNER JOIN tr_material m ON (m.id = p.id_material)
            LEFT JOIN tr_size s ON s.id = c.id_size
            WHERE a.id = '$id'
            ORDER BY a.i_document, c.e_product_wipname ASC
        ", FALSE);
    }


    public function update($id, $e_remark, $i_document_om=null)
    {
        $data = array(
            'e_remark'        => $e_remark,
            'd_update'        => current_datetime(),
        );

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->where('id', $id);
        $this->db->update('tm_masuk_qcset_new2', $data);
    }

    public function updatedetail($id_item, $n_quantity, $e_remark_item)
    {
        $data = array(
            'n_quantity' => $n_quantity,
            'e_remark'   => $e_remark_item,
        );
        $this->db->where('id', $id_item);
        $this->db->update('tm_masuk_qcset_item_new2', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (ON UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_masuk_qcset_item_new2');
    }


    public function referensieks($cari, $pembuat, $pengirim)
    {
        $cari = str_replace("'", "", $cari);
        $sql = "SELECT DISTINCT a.i_document, a.id, to_char(d_document, 'dd-mm-yyyy') AS d_document, e_jenis_name
                FROM tm_stb_cutting_new a
                INNER JOIN tm_stb_cutting_item_new b ON (a.id = b.id_document)
                INNER JOIN tm_panel_item e ON (b.id_panel_item = e.id )
                INNER JOIN tr_product_wip c ON (e.id_product_wip = c.id)
                INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
                INNER JOIN tr_bagian bg ON (bg.i_bagian = a.i_bagian AND a.id_company = bg.id_company)
                LEFT JOIN tr_jenis_barang_keluar je ON (je.id = 1)
                WHERE a.i_status = '6'
                AND a.id NOT IN (
                    SELECT id_document_reff FROM tm_masuk_qcset_new2 WHERE i_status IN ('1', '2', '3', '6') AND i_bagian = '$pembuat'
                )
                AND COALESCE(b.n_quantity, 0) > 0
                AND (TRIM(a.i_document) ILIKE '%$cari%')
                AND a.id_company_tujuan = $this->id_company
                AND bg.id = '$pengirim'
                AND a.i_bagian_tujuan = '$pembuat'
                ORDER BY 1";

        return $this->db->query($sql, FALSE);
    }

    public function getdetailrefeks($id)
    {
        $sql = "SELECT a.i_document, a.id, 1 AS id_jenis_barang_keluar, b.id_panel_item, /*c.id||e.id_material::varchar*/ b.id_realisasi_item::varchar||c.id||e.id_material::varchar AS id_product_wip,
            f.i_material, f.e_material_name,g.e_satuan_name,c.i_product_wip, c.e_product_wipname, d.e_color_name, b.n_quantity, 
            e.id AS id_panel, e.bagian, e.i_panel, e.n_qty_penyusun AS n_quantity_penyusun, s.e_remark AS e_size_remark,
            b.id AS id_stb_cutting_item, b.e_remark
            FROM tm_stb_cutting_new a
            INNER JOIN tm_stb_cutting_item_new b ON (a.id = b.id_document)
            INNER JOIN tm_panel_item e ON (b.id_panel_item = e.id )
            INNER JOIN tr_product_wip c ON (e.id_product_wip = c.id)
            INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
            INNER JOIN tr_material f ON (f.id = e.id_material)
            INNER JOIN tr_satuan g ON (g.i_satuan_code = f.i_satuan_code AND f.id_company = g.id_company)
            LEFT JOIN tr_size s ON s.id = c.id_size
            WHERE COALESCE (b.n_quantity, 0) > 0
            AND a.id = $id
            ORDER BY a.i_document, c.e_product_wipname ASC";

        return $this->db->query($sql, FALSE);
    }


    public function updatekeluar($id_document_reff, $idpanel, $nquantity)
    {
        $this->db->query("
            update tm_stb_cutting_item_new set n_quantity = $nquantity where id_document = '$id_document_reff' and id_panel_item = '$idpanel'
        ", FALSE);
    }

    public function cek_approve($kode)
    {
        $this->db->select('id');
        $this->db->from('tm_masuk_qcset_new2');
        $this->db->where('id_document_reff', $kode);
        $this->db->where('i_status', '6');
        $this->db->where('id_company', $this->id_company);
        return $this->db->get();
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_qcset_new2');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function cek_kodeedit($kode, $kodeold, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_qcset_new2');
        $this->db->where('i_document', $kode);
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_bagian', $ibagian);
        // $this->db->where('id_type_makloon <>', $itypeold);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function running_number($tgl, $i_bagian, $i_document_ref=null)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, $this->table_header, null, null, null, null, null, 'STB', null, null, null, true, $i_document_ref);
        return $running_number->generate();
    }
}
/* End of file Mmaster.php */
