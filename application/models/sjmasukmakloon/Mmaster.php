<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    /*----------  DAFTAR DATA MASUK MAKLOON  ----------*/

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $and = "";
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        }
        /* $cek = $this->db->query("SELECT i_bagian FROM tm_masuk_makloon a WHERE i_status <> '5' AND id_company = '$this->id_company' $and AND i_bagian IN 
        (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')");
        if ($this->i_departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')";
            }
        } */
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT 0 AS NO, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                d.e_supplier_name, a.i_document_supplier,string_agg(DISTINCT e.i_document,', ') AS i_referensi, a.e_remark, e_status_name,
                label_color, l.i_level, l.e_level_name, a.i_status, k.id_closing, '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom, '$dto' AS dto
            FROM
                tm_masuk_makloon a
            INNER JOIN (SELECT DISTINCT id_document, id_document_reff FROM tm_masuk_makloon_item) aa ON (aa.id_document = a.id)
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            LEFT JOIN tr_supplier d ON (d.id = a.id_supplier)
            INNER JOIN tm_keluar_makloon e ON (e.id = aa.id_document_reff)
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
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
                a.i_status <> '5' AND a.id_company = '$this->id_company'
                $and 
                AND a.i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')
            GROUP BY
                2,3,4,5,6,8,9,10,11,12,13,14
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END,
                a.id DESC"
        );

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('i_referensi', function ($data) {
            return '<span>' . str_replace(",", "<br>", $data['i_referensi']) . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id         = $data['id'];
            $i_status   = trim($data['i_status']);
            $i_level    = trim($data['i_level']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $id_closing        = $data['id_closing'];
            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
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
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_status');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  TYPE MAKLOON  ----------*/

    public function type($i_menu)
    {
        $this->db->select('b.id, e_type_makloon_name AS e_name')->distinct();
        $this->db->from('tr_makloon_menu a');
        $this->db->join('tr_type_makloon b', 'b.id = a.id_makloon AND a.id_company = b.id_company', 'inner');
        $this->db->where('b.f_status', 't');
        $this->db->where('a.id_company', $this->id_company);
        $this->db->where('a.i_menu', $i_menu);
        $this->db->order_by('e_type_makloon_name');
        return $this->db->get();
    }

    /*----------  BACA BAGIAN PEMBUAT  ----------*/

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('i_departement', $this->i_departement);
        $this->db->where('a.f_status', 't');
        $this->db->where('i_level', $this->i_level);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->id_company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ");
    }

    public function ge_bagian_referensi($id_referensi)
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
            AND a.i_bagian IN (SELECT i_bagian_receive FROM tm_keluar_makloon WHERE id = $id_referensi)
			ORDER BY 4, 3 ASC NULLS LAST
        ");
    }

    /*----------  BACA PARTNER  ----------*/

    public function partner($ibagian, $cari)
    {
        return $this->db->query("SELECT DISTINCT id_supplier AS id, b.e_supplier_name AS e_name
            FROM
                tm_keluar_makloon a
            INNER JOIN tr_supplier b ON (b.id = a.id_supplier)
            INNER JOIN tm_sj_makloon_keluar_item d ON (d.id_document = a.id)
            INNER JOIN tm_sj_makloon_keluar_masuk_item e ON (e.id_document = a.id and e.id_keluar = d.id_keluar)
            WHERE
                e.n_quantity_sisa > 0 AND a.i_bagian_receive = '$ibagian'
                AND b.e_supplier_name ILIKE '%$cari%' AND a.i_status = '6'
                AND a.id_company = '$this->id_company'
            ORDER BY 2
        ", FALSE);
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/
    public function runningnumber($thbl, $tahun, $ibagian, $i_jenis = null)
    {
        $id_company = $this->session->userdata('id_company');

        // $type = 'SJ';

        /** update 20250714 penerimaan yang berkaitan dengan Order Makloon menggunakan kode BTM */
        $type = "STB";
        if ($i_jenis != null && $i_jenis == 2) {
            $type = 'BTM';
        }

        $sql = <<<SQL
                SELECT 
                    COALESCE (
                        MAX(CAST(SUBSTRING(i_document FROM '.*-([0-9]+)$') AS integer))
                        , 0
                    )::NUMERIC + 1 AS max	
                FROM tm_masuk_makloon a
                WHERE 
                    id_company = $id_company
                    AND i_bagian = '$ibagian'
                    AND i_document ILIKE '$type%'
                    AND i_status <> '5'
                    AND to_char(d_document, 'YYMM') = '$thbl'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        $max = sprintf('%06d', $max);

        // $kode_lokasi_pengirim = strtoupper($this->session->userdata('short'));
        // if ($type == 'STB') {
        $sql = <<<SQL
                SELECT b.e_kode_lokasi 
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type 
                WHERE i_bagian = '$ibagian' AND id_company = $id_company
            SQL;
        $query = $this->db->query($sql);
        $kode_lokasi_pengirim = $query->row()->e_kode_lokasi;
        // }


        $generated = "$type-$kode_lokasi_pengirim-$thbl-$max";

        return $generated;
    }

    public function runningnumber_old($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("SELECT  substring(i_document, 1, 2) AS kode 
            FROM tm_masuk_makloon WHERE i_status <> '5' AND i_bagian = '$ibagian'
            AND id_company = '$this->id_company'ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJ';
        }
        $query  = $this->db->query("SELECT max(substring(i_document, 9, 4)) AS max
            FROM tm_masuk_makloon
            WHERE to_char (d_document, 'yymm') = '$thbl' AND i_status <> '5'
            AND i_bagian = '$ibagian' AND id_company = '$this->id_company'
            AND substring(i_document, 1, 2) = '$kode'
            AND substring(i_document, 4, 2) = substring('$thbl',1,2)
        ");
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
        $this->db->from('tm_masuk_makloon');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI DATA REFERENSI  ----------*/

    public function datareferensi($cari, $idpartner, $idtype, $id_kategori_jahit = '1')
    {
        $where_and = " AND a.id_kategori_jahit = '$id_kategori_jahit'";
        $where_and_supplier = '';
        if ($id_kategori_jahit == '2') {
            $where_and .= " AND a.id_supplier = '$idpartner'";
            $where_and_supplier = " AND b.id_supplier = $idpartner";
        }

        $sql = <<<SQL
                SELECT DISTINCT
                    a.id,
                    CASE WHEN e_type_makloon_name IS NULL 
                        THEN a.i_document
                        ELSE a.i_document || '/' || mm.i_document || ', Makloon : ' || initcap(REPLACE (e_type_makloon_name, 'MAKLOON','')) 
                    END AS i_document,
                    to_char(a.d_document, 'dd/mm/yyyy') AS d_document
                FROM
                    tm_keluar_makloon a
                INNER JOIN tm_sj_makloon_keluar_item d ON (d.id_document = a.id)
                INNER JOIN tm_sj_makloon_keluar_masuk_item e ON (e.id_document = a.id and e.id_keluar = d.id_keluar)
                LEFT JOIN tm_order_makloon_material mm ON (mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_makloon' AND mm.i_status IN ('6'))
                LEFT JOIN tr_type_makloon c ON (c.id = a.id_type_makloon)
                LEFT JOIN (
                        SELECT id_document_reff, id_document_reff_item, sum(a.n_quantity) AS n_quantity_terima
                        FROM tm_masuk_makloon_item a 
                        INNER JOIN tm_masuk_makloon b ON b.id = a.id_document
                        WHERE b.i_status = '6' AND b.id_company = $this->id_company $where_and_supplier
                        GROUP BY 1,2
                    ) x ON x.id_document_reff = a.id AND x.id_document_reff_item = e.id
                WHERE a.i_status = '6'
                    AND a.id_company = '$this->id_company'                    
                    AND i_bagian_receive = '$idtype'
                    /* AND n_quantity_sisa > 0*/
                    AND e.n_quantity_masuk > COALESCE(x.n_quantity_terima, 0)
                    AND (a.i_document ILIKE '%$cari%' OR e_type_makloon_name ILIKE '%$cari%') $where_and 
                ORDER BY 2
        SQL;

        return $this->db->query($sql, FALSE);
    }

    /*----------  REFERENSI HEADER  ----------*/

    public function ref($id)
    {
        $in_str = "'" . implode("', '", $id) . "'";
        $where  = "WHERE id IN (" . $in_str . ")";
        return $this->db->query("SELECT 
                max(to_char(d_document,'dd-mm-yyyy')) AS d_date,
                string_agg(to_char(d_document, 'dd-mm-yyyy'),', ') AS d_document,
                id_type_makloon
            FROM
                tm_keluar_makloon
            $where
            GROUP BY 3
        ", FALSE);
    }

    /*----------  DETAIL DATA REFERENSI  ----------*/

    public function detailreferensi($id)
    {
        // $in_str = "'" . implode("', '", $id) . "'";
        // $where  = "AND a.id_document IN (" . $in_str . ")";
        // return $this->db->query("SELECT
        //         e.id, a.id_material_keluar, i_document, a.id_document, b.i_material as i_material_keluar,
        //         b.e_material_name, bb.e_satuan_name, a.n_quantity_keluar,
        //         e.id_material_masuk, c.i_material AS i_material_masuk,
        //         c.e_material_name AS e_material_masuk,
        //         cc.e_satuan_name AS e_satuan_masuk,
        //         e.n_quantity_masuk, e.n_quantity_sisa,
        //         dd.e_product_wipname,
        //         dd.i_product_wip,
        //         e.id_keluar
        //     FROM
        //         tm_sj_makloon_keluar_item a
        //     INNER JOIN tm_keluar_makloon aa ON (aa.id = a.id_document)
        //     INNER JOIN tm_sj_makloon_keluar_masuk_item e ON (a.id_document = e.id_document
        //                                                         AND a.id_keluar = e.id_keluar
        //                                                         AND (a.id_material_keluar = e.id_material_keluar
        //                                                             OR (a.id_material_keluar IS NULL
        //                                                                 AND e.id_material_keluar IS NULL) AND e.id_material_masuk IS NOT NULL ))
        //     INNER JOIN tr_material b ON (b.id = a.id_material_keluar)
        //     INNER JOIN tr_satuan bb ON (bb.i_satuan_code = b.i_satuan_code AND b.id_company = bb.id_company)
        //     INNER JOIN tr_material c ON (c.id = e.id_material_masuk)
        //     INNER JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
        //     INNER JOIN tr_product_wip dd ON (dd.id = e.id_product)
        //     WHERE e.n_quantity_sisa > 0
        //     $where
        //     ORDER BY dd.i_product_wip, a.id_material_keluar");

        $in_str = "'" . implode("', '", $id) . "'";
        $where  = "AND a.id_document IN (" . $in_str . ")";
        return $this->db->query("SELECT DISTINCT
            a.id, a.id_document, i_document,
            a.id_material_masuk, b.i_material AS i_material_masuk,
            b.e_material_name AS e_material_masuk,
            bb.e_satuan_name AS e_satuan_masuk,
            a.n_quantity_masuk, /*a.n_quantity_sisa*/ (a.n_quantity_masuk - COALESCE(x.n_quantity_terima, 0)) AS n_quantity_sisa,
            dd.e_product_wipname,
            dd.i_product_wip,
            a.id_keluar,
            c.e_color_name,
            s.e_remark AS e_size_remark,
            aaa.n_quantity_keluar,
            y.e_type_makloon_name
        FROM
            tm_sj_makloon_keluar_masuk_item a
        INNER JOIN tm_keluar_makloon aa ON (aa.id = a.id_document)
        INNER JOIN tm_sj_makloon_keluar_item aaa ON aaa.id_document = aa.id AND aaa.n_urutan = a.n_urutan
        INNER JOIN tr_material b ON (b.id = a.id_material_masuk)
        INNER JOIN tr_satuan bb ON (bb.i_satuan_code = b.i_satuan_code AND b.id_company = bb.id_company)
        INNER JOIN tr_product_wip dd ON (dd.id = a.id_product)
        INNER JOIN tr_color c ON c.i_color = dd.i_color and c.id_company = dd.id_company
        LEFT JOIN tr_size s ON s.id = dd.id_size
        LEFT JOIN (
                    SELECT id_document_reff, id_document_reff_item, sum(a.n_quantity) AS n_quantity_terima
                    FROM tm_masuk_makloon_item a 
                    INNER JOIN tm_masuk_makloon b ON b.id = a.id_document
                    WHERE b.i_status = '6' AND b.id_company = $this->id_company
                    GROUP BY 1,2
        ) x ON x.id_document_reff = aa.id AND x.id_document_reff_item = a.id
        LEFT JOIN tr_type_makloon y ON y.id = aa.id_type_makloon
        WHERE /* a.n_quantity_sisa > 0 */ a.n_quantity_masuk > COALESCE(x.n_quantity_terima, 0)
        $where
        ORDER BY dd.i_product_wip, a.id_keluar");
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_makloon');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $idocument, $ddocument, $ibagian, $idtype = null, $idpartner = null, $eremark, $idocumentsup, $dsup, $i_document_om = null)
    {
        if ($idtype == '') {
            $idtype = null;
        }

        if ($idpartner == '') {
            $idpartner = null;
        }

        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'i_document' => $idocument,
            'd_document' => $ddocument,
            'i_bagian' => $ibagian,
            'id_supplier' => $idpartner,
            'id_type_makloon' => $idtype,
            'e_remark' => $eremark,
            'i_document_supplier' => $idocumentsup,
            'd_supplier'      => $dsup
        );

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->insert('tm_masuk_makloon', $data);
    }

    public function simpandetail($id, $iddocument, $idreferensiitem, $idmateriallist, $nqtylist, $eremark, $n_qty_masuk_keuangan = null)
    {
        $data = array(
            'id_document' => $id,
            'id_document_reff' => $iddocument,
            'id_document_reff_item' => $idreferensiitem,
            'id_material' => $idmateriallist,
            'n_quantity' => $nqtylist,
            'e_remark' => $eremark,
            'n_quantity_masuk_keuangan' => $n_qty_masuk_keuangan,
        );
        $this->db->insert('tm_masuk_makloon_item', $data);
    }

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit($id)
    {
        return $this->db->query("SELECT a.i_bagian, b.e_bagian_name, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_type_makloon, a.id_supplier, d.e_supplier_name, a.e_remark, a.i_status, a.i_document_supplier, a.d_supplier, a.i_document_om
            FROM
                tm_masuk_makloon a
            INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            LEFT JOIN tr_supplier d ON (d.id = a.id_supplier)
            WHERE a.id = $id
        ");
    }

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE MULTIPLE  ----------*/

    public function dataeditreferensi($id)
    {
        return $this->db->query("SELECT DISTINCT b.id, 
            CASE WHEN e_type_makloon_name IS NULL 
                THEN b.i_document
                ELSE b.i_document || ', Makloon : ' || initcap(REPLACE (e_type_makloon_name, 'MAKLOON','')) 
            END AS i_document,
            to_char(d_document, 'dd-mm-yyyy') AS d_document
            FROM tm_masuk_makloon_item a
            INNER JOIN tm_keluar_makloon b ON (b.id = a.id_document_reff)
            LEFT JOIN tr_type_makloon c ON (c.id = b.id_type_makloon)
            WHERE a.id_document = $id
            ORDER BY 2
            ");
    }

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE TANGGAL REFERENSI  ----------*/

    public function tanggalreferensi($id)
    {
        return $this->db->query("SELECT DISTINCT  max(to_char(d_document, 'dd-mm-yyyy')) AS d_document
            FROM tm_masuk_makloon_item a
            INNER JOIN tm_keluar_makloon b ON (b.id = a.id_document_reff)
            WHERE a.id_document = $id")->row()->d_document;
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        return $this->db->query("SELECT b.id, b.id_document, b.id_product as id_product_wip, d.i_product_wip, d.e_product_wipname, c.i_document, b.id_material_masuk, e.i_material, e.e_material_name, 
            f.e_satuan_name, b.n_quantity_masuk, b.n_quantity_sisa, g.i_material i_material_list, a.id_material id_material_list, g.e_material_name e_material_list, 
            h.e_satuan_name e_satuan_list, a.n_quantity n_quantity_list, a.e_remark , b.id_keluar, cc.e_color_name, s.e_remark AS e_size_remark, a.n_quantity_masuk_keuangan
            FROM tm_masuk_makloon_item a
            INNER JOIN tm_sj_makloon_keluar_masuk_item b ON (b.id = a.id_document_reff_item)
            INNER JOIN tm_keluar_makloon c ON (c.id = b.id_document)
            INNER JOIN tr_product_wip d ON (d.id = b.id_product)
            INNER JOIN tr_material e ON (e.id = b.id_material_masuk)
            INNER JOIN tr_satuan f ON (f.i_satuan_code = e.i_satuan_code AND e.id_company = f.id_company)
            INNER JOIN tr_material g ON (g.id = a.id_material)
            INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
            INNER JOIN tr_color cc ON cc.i_color = d.i_color and cc.id_company = d.id_company
            LEFT JOIN tr_size s ON s.id = d.id_size
            WHERE a.id_document = '$id'
            ORDER BY b.id_product, b.id_keluar, b.id_document");
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $idocument, $ddocument, $ibagian, $idtype, $idpartner, $eremark, $idocumentsup, $dsup, $i_document_om = null)
    {
        $data = array(
            'i_document' => $idocument,
            'd_document' => $ddocument,
            'i_bagian' => $ibagian,
            'id_supplier' => $idpartner,
            'id_type_makloon' => $idtype,
            'e_remark' => $eremark,
            'i_document_supplier' => $idocumentsup,
            'd_supplier'      => $dsup,
            'd_update' => current_datetime(),
        );

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->where('id', $id);
        $this->db->update('tm_masuk_makloon', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_masuk_makloon_item');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    /* public function changestatus($id,$istatus)
    {
        if ($istatus=='6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_makloon', $data);
    } */

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_masuk_makloon a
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
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->userdata('username'),
                        'd_approve' => date('Y-m-d'),
                    );


                    /** update sisa OM */
                    $this->update_sisa_by_document_om($id, $this->id_company);
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_masuk_makloon');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_makloon', $data);
    }

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {

        /*----------  Cek ada data atau tidak  ----------*/

        $query = $this->db->query("SELECT id_document_reff_item, id_material, n_quantity
            FROM tm_masuk_makloon_item WHERE id_document = $id");

        /*----------  Jika Data Ada  ----------*/

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Cek Sisa Di Item Tidak Kurang Dari Pemenuhan  ----------*/

                $ceksisa1 = $this->db->query("SELECT n_quantity_sisa
                    FROM tm_sj_makloon_keluar_masuk_item
                    WHERE id = $key->id_document_reff_item
                        AND id_material_masuk = $key->id_material
                        AND n_quantity_sisa >= $key->n_quantity
                ", FALSE);
                if ($ceksisa1->num_rows() > 0) {

                    /*----------  Update Sisa Di Packing  ----------*/

                    $this->db->query("UPDATE tm_sj_makloon_keluar_masuk_item
                        SET 
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE 
                            id = $key->id_document_reff_item
                            AND id_material_masuk = $key->id_material
                            AND n_quantity_sisa >= $key->n_quantity
                    ", FALSE);
                } else {
                    return "gagal";
                    /* $data = array(
                        'i_status'  => '4',
                    );
                    $this->db->where('id', $id);
                    $this->db->update('tm_masuk_makloon', $data);
                    break; */
                }
            }
        }
    }

    /*----------  SIMPAN KE JURNAL  ----------*/

    public function simpanjurnal($id, $title)
    {
        $this->db->query("
            INSERT
                INTO
                tm_jurnal_dokumen (id_company,
                id_document,
                i_document,
                i_periode,
                id_material,
                id_product_wip,
                id_product_base,
                i_coa,
                e_coa,
                id_payment_type,
                v_price,
                n_quantity_material,
                n_quantity_wip,
                n_quantity_base,
                n_total,
                title)
            SELECT
                a.id_company,
                b.id_document,
                a.i_document,
                to_char(a.d_document, 'yyyymm') AS i_periode,
                b.id_material_list AS id_material,
                NULL AS id_product_wip,
                NULL AS id_product_base,
                '110-81000' AS i_coa,
                'BAHAN BAKU (BENANG/KAIN, QUILTING, EMBOSS)' AS e_coa,
                NULL AS id_payment_type,
                NULL AS v_price,
                b.n_quantity_list AS n_quantity_material,
                NULL AS n_quatity_wip,
                NULL AS n_quatity_base,
                NULL AS total,
                '$title' AS title
            FROM
                tm_masuk_makloon a
            INNER JOIN tm_masuk_makloon_item b ON
                (b.id_document = a.id)
            WHERE
                a.id = $id
        ", FALSE);
    }

    public function get_kategori_jahit($q = '')
    {
        $sql = <<<SQL
            SELECT id, e_nama_kategori AS e_name FROM tr_kategori_jahit WHERE f_status = 't' AND e_nama_kategori ILIKE '%$q%'
        SQL;

        return $this->db->query($sql);
    }

    public function data_referensi($id_company, $dfrom, $dto, $i_menu = null)
    {
        $sql_joined = null;
        $query = $this->db->get_where("produksi.tr_link_db", ['f_status' => 'true', 'id_company_tujuan' => $id_company]);

        if ($query->num_rows() > 0) {
            $all_sql = [];
            foreach ($query->result() as $row) {
                $sql = <<<SQL
                    SELECT b.id_company, 
                        0 AS id_customer, /*b.id_supplier,*/
                        a.i_sj AS i_document_sj,
                        a.d_sj AS d_document_sj,
                        i.id AS id_product_base_sj,
                        a.i_product AS i_product_base_sj,
                        a.e_product_name AS e_product_basename_sj,
                        j.e_color_name AS e_color_name_sj,
                        b.d_entry,
                        a.n_deliver AS n_quantity,
                        a.n_item_no,
                        c.id_supplier,
                        c.id_type_makloon,
                        b.i_document AS i_document_om,
                        b.id AS id_om,
                        c.id AS id_referensi,
                        cc.id AS id_referensi_item,
                        cb.id_keluar,
                        c.i_document AS i_document_ref,
                        c.d_document AS d_document_ref,	
                        m.id AS id_material_keluar,
                        m.i_material AS i_material_keluar,
                        m.e_material_name AS e_material_name_keluar,
                        mm.e_satuan_name AS e_satuan_name_keluar,
                        cb.n_quantity_keluar,
                        mx.id AS id_material_masuk,
                        mx.i_material AS i_material_masuk,
                        mx.e_material_name AS e_material_name_masuk,
                        nn.e_satuan_name AS e_satuan_name_masuk,
                        cc.n_quantity_masuk ,
                        i.id AS id_product_base,
                        i.i_product_base,
                        i.e_product_basename,
                        j.e_color_name,
                        q.e_size_name,
                        COALESCE(r.n_quantity,
                        0) AS n_quantity_terima,
                        LEAST ( n_quantity_masuk,
                                    GREATEST(a.n_deliver - COALESCE( SUM(n_quantity_masuk) OVER (PARTITION BY a.i_spb_po, mx.i_material, cc.id ORDER BY mx.i_material ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING) ,
                                0) ,
                            0) 
                        ) AS nx
                    FROM (
                            SELECT *
                            FROM
                                produksi.dblink( 'host=$row->url_db port=$row->db_port user=$row->user_postgre password=$row->password_postgre dbname=$row->db_name',
                                $$
                                SELECT
                                    a.i_company,
                                    a.i_store,
                                    a.i_customer_id,
                                    a.i_sj,
                                    a.d_sj,
                                    c.i_product_supplier AS i_product,
                                    REGEXP_REPLACE(
                                        b.e_product_name,
                                        'JASA +TUTUP +BESI +',
                                        '',
                                        'gi'
                                    ) AS e_product_name,
                                    REPLACE(d.e_product_motifname,
                                    'STD',
                                    'TIDAK ADA') AS e_product_motifname,
                                    s.e_size_name,
                                    a.d_sj_entry,
                                    b.n_deliver,
                                    b.n_item_no,
                                    e.i_spb_po
                                FROM tm_sj a
                                INNER JOIN tm_sj_item b ON (a.i_sj = b.i_sj AND a.i_store = b.i_store AND a.i_company = b.i_company)
                                INNER JOIN tr_product_company c ON (b.i_product = c.i_product AND b.i_company = c.i_company)
                                INNER JOIN tr_product_motif d ON (c.i_product = d.i_product AND b.i_product_motif = d.i_product_motif AND d.f_product_motifaktif = TRUE and d.i_size = b.i_size)
                                LEFT JOIN tr_size s ON (s.i_size = d.i_size)
                                LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                                WHERE a.d_sj BETWEEN '$dfrom' AND '$dto'
                                    AND a.i_sj_type = '02'
                                    AND b.n_deliver > 0
                                    AND a.i_customer_id = '$row->id_company_from'
                                    AND a.i_company = '$row->id_company_unity'
                                    AND ( 
                                        b.i_product ILIKE '%CT' 
                                        OR b.i_product ILIKE '%LS' 
                                        OR b.i_product ILIKE '%US' 
                                        OR b.i_product ILIKE '%BR' 
                                        OR b.i_product ILIKE '%BL'
                                        OR b.i_product ILIKE '%PT' 
                                        OR b.i_product ILIKE '%GD' 
                                        OR b.i_product ILIKE '%PD' 
                                        OR b.i_product ILIKE '%PR' 
                                        OR b.i_product ILIKE '%TB'
                                        OR b.i_product ILIKE '%PK'
                                        OR b.i_product ILIKE '%PAJ'
                                        )  
                                ORDER BY a.d_sj DESC, a.i_sj ASC, n_item_no ASC $$ ) AS get_data (
                                i_company int, i_store varchar(10), i_customer_id int, i_sj varchar(50),
                                d_sj date, i_product varchar(50), e_product_name TEXT, e_product_motifname varchar(30), e_size_name varchar(30),
                                d_sj_entry timestamp WITHOUT time ZONE, n_deliver NUMERIC, n_item_no int, i_spb_po varchar 
                                )
                    ) a
                    INNER JOIN tm_order_makloon_material b ON b.i_document = a.i_spb_po AND b.id_company = $id_company AND b.i_status = '6'
                    INNER JOIN tm_keluar_makloon c ON c.id = b.id_document_ref AND b.table_name = 'tm_keluar_makloon'
                    INNER JOIN tm_sj_makloon_keluar_item cb ON cb.id_document = c.id
                    INNER JOIN tm_sj_makloon_keluar_masuk_item cc ON cc.id_document = c.id
                    INNER JOIN tr_material mx ON (mx.id = cc.id_material_masuk)
                    INNER JOIN tm_order_makloon_material_item bb ON bb.id_document = b.id
                        AND cc.id_keluar = cb.id_keluar
                        AND cc.n_urutan = cb.n_urutan
                        AND cc.id_material_masuk = bb.id_material AND concat(mx.i_material, bb.i_kode_jasa) = a.i_product
                    INNER JOIN tr_supplier d ON d.id = b.id_supplier
                    INNER JOIN tr_type_makloon e ON e.id = b.id_type_makloon
                    INNER JOIN public.company f ON f.id = d.id_company
                    INNER JOIN tr_product_wip h ON h.id = cb.id_product
                    INNER JOIN tr_product_base i ON i.id = h.id_product_base
                    INNER JOIN tr_color j ON j.i_color = i.i_color AND j.id_company = i.id_company
                    LEFT JOIN tr_material m ON m.id = cb.id_material_keluar
                    LEFT JOIN tr_satuan mm ON mm.i_satuan_code = m.i_satuan_code AND mm.id_company = m.id_company
                    LEFT JOIN tr_satuan nn ON nn.i_satuan_code = mx.i_satuan_code AND nn.id_company = mx.id_company
                    LEFT JOIN tr_size q ON q.id = i.id_size AND upper(trim(q.e_size_name)) = upper(trim(a.e_size_name))
                    LEFT JOIN (
                            SELECT a.*
                            FROM tm_masuk_makloon_item a
                            INNER JOIN tm_masuk_makloon b ON b.id = a.id_document
                            WHERE b.id_company = id_company
                                AND b.i_status IN ('1', '2', '3', '6') 
                            ) r ON r.id_document_reff_item = cc.id
                SQL;

                $all_sql[] = $sql;
            }

            $sql_joined = join(" UNION ALL ", $all_sql);
        }
        // var_dump($sql_joined); die();

        if ($sql_joined == null) {
            $sql_joined = ''; // replace with empty string
        } else {
            $sql_joined = " UNION ALL $sql_joined";
        }

        $sql_jasa_union = <<<SQL
            UNION ALL            	
            SELECT
                b.id_company,
                0 AS id_customer,
                a.i_document AS i_document_sj,
                a.d_document AS d_document_sj,
                i.id AS id_product_base_sj,
                aa.i_product_jasa AS i_product_base_sj,
                aa.e_product_jasa_name AS e_product_basename_sj,
                j.e_color_name AS e_color_name_sj,
                b.d_entry,
                aa.n_quantity,
                aa.id AS n_item_no,
                c.id_supplier,
                c.id_type_makloon,
                b.i_document AS i_document_om,
                b.id AS id_om,
                c.id AS id_referensi,
                cc.id AS id_referensi_item,
                cb.id_keluar,
                c.i_document AS i_document_ref,
                c.d_document AS d_document_ref,
                m.id AS id_material_keluar,
                m.i_material AS i_material_keluar,
                m.e_material_name AS e_material_name_keluar,
                mm.e_satuan_name AS e_satuan_name_keluar,
                cb.n_quantity_keluar,
                n.id AS id_material_masuk,
                n.i_material AS i_material_masuk,
                n.e_material_name AS e_material_name_masuk,
                nn.e_satuan_name AS e_satuan_name_masuk,
                cc.n_quantity_masuk ,
                i.id AS id_product_base,
                i.i_product_base,
                i.e_product_basename,
                j.e_color_name,
                q.e_size_name,
                COALESCE(r.n_quantity, 0) AS n_quantity_terima,
                LEAST ( n_quantity_masuk, 
                    GREATEST(aa.n_quantity 
                            - COALESCE(SUM(n_quantity_masuk) OVER (PARTITION BY b.i_document, n.i_material, cc.id ORDER BY n.i_material ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING)
                                    , 0) 
                    , 0) 
                ) AS nx
            FROM tm_sj a
            INNER JOIN tm_sj_item aa ON aa.id_document = a.id AND a.f_jasa = 't' AND a.e_table_name = 'tm_spj'
            INNER JOIN tm_spj ab ON ab.id = a.id_document_reff
            /* INNER JOIN tm_order_makloon_material b ON b.id = ab.id_referensi_makloon  */
            INNER JOIN tm_order_makloon_material b ON b.id = ab.id_referensi_makloon AND ab.e_table_name = 'tm_order_makloon_material' 
            INNER JOIN tm_order_makloon_material_item bb ON bb.id_document = b.id AND bb.id_material = aa.id_product
            INNER JOIN tm_keluar_makloon c ON c.id = b.id_document_ref AND b.table_name = 'tm_keluar_makloon'
            INNER JOIN tm_sj_makloon_keluar_item cb ON cb.id_document = c.id
            INNER JOIN tm_sj_makloon_keluar_masuk_item cc ON cc.id_document = c.id AND cc.id_keluar = cb.id_keluar
                AND cc.n_urutan = cb.n_urutan AND cc.id_material_masuk = bb.id_material
            INNER JOIN tr_supplier d ON d.id = b.id_supplier
            INNER JOIN tr_type_makloon e ON e.id = b.id_type_makloon
            INNER JOIN tr_type_makloon_base ee ON ee.id = e.id_type_makloon_base
            INNER JOIN public.company f ON f.id = d.id_company
            INNER JOIN tr_customer g ON g.id = a.id_customer AND g.id_company_customer = $this->id_company
            INNER JOIN tr_product_wip h ON h.id = cb.id_product
            INNER JOIN tr_product_base i ON i.id = h.id_product_base
            INNER JOIN tr_color j ON j.i_color = i.i_color AND j.id_company = i.id_company
            LEFT JOIN tr_material m ON m.id = cb.id_material_keluar
            LEFT JOIN tr_satuan mm ON mm.i_satuan_code = m.i_satuan_code AND mm.id_company = m.id_company
            LEFT JOIN tr_material n ON n.id = bb.id_material AND ( n.id = cc.id_material_masuk OR concat(n.i_material, bb.i_kode_jasa) = aa.i_product_jasa )
            LEFT JOIN tr_satuan nn ON nn.i_satuan_code = n.i_satuan_code AND nn.id_company = n.id_company
            LEFT JOIN tr_size q ON q.id = i.id_size
            LEFT JOIN (
                SELECT a.*
                FROM tm_masuk_makloon_item a
                INNER JOIN tm_masuk_makloon b ON b.id = a.id_document
                WHERE b.id_company = $id_company AND b.i_status IN ('1', '2', '3', '6') 
            ) r ON r.id_document_reff_item = cc.id
            WHERE
                b.i_status = '6'
                AND b.id_company = $id_company	
                AND ee.i_kode_jasa IN ('CT','LS','US','BR','BL','PT','GD','PD','PR','TB','PK','PAJ')	
        SQL;

        $sql = <<<SQL
            WITH CTE AS (
                        SELECT
                                a.id_company,
                                a.id_customer,
                                coalesce(a.i_document_new, a.i_document) AS i_document_sj,
                                a.d_document AS d_document_sj,
                                c.id AS id_product_base_sj,
                                c.i_product_base AS i_product_base_sj,
                                c.e_product_basename AS e_product_basename_sj,
                                d.e_color_name AS e_color_name_sj,
                                a.d_entry,
                                b.n_quantity,
                                ROW_NUMBER() OVER(PARTITION BY a.id ORDER BY b.id ASC) AS n_item_no,
                                i.id_supplier,
                                i.id_type_makloon,
                                g.i_document AS i_document_om,
                                g.id AS id_om,
                                i.id AS id_referensi,
                                k.id AS id_referensi_item,
                                k.id_keluar,
                                i.i_document AS i_document_ref,
                                i.d_document AS d_document_ref,
                                m.id AS id_material_keluar,
                                m.i_material AS i_material_keluar,
                                m.e_material_name AS e_material_name_keluar,
                                mm.e_satuan_name AS e_satuan_name_keluar,
                                j.n_quantity_keluar,
                                n.id AS id_material_masuk,
                                n.i_material AS i_material_masuk,
                                n.e_material_name AS e_material_name_masuk,
                                nn.e_satuan_name AS e_satuan_name_masuk,
                                k.n_quantity_masuk,
                                o.id AS id_product_base,
                                o.i_product_base,
                                o.e_product_basename,
                                p.e_color_name,
                                q.e_size_name,
                                COALESCE(r.n_quantity, 0) AS n_quantity_terima,
                                LEAST(
                                    n_quantity_masuk,	
                                    GREATEST(b.n_quantity - 
                                                        COALESCE(
                                                                SUM(n_quantity_masuk) OVER (PARTITION BY a.i_document, n.i_material, k.id ORDER BY n.i_material ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING)
                                                                , 0)
                                            , 0)
                                ) AS nx
                        FROM tm_sj a
                        INNER JOIN tm_sj_item b ON b.id_document = a.id
                        INNER JOIN tr_product_base c ON c.id = b.id_product 
                        INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company 
                        LEFT JOIN tr_size e ON e.id = c.id_size
                        INNER JOIN tm_spb f ON f.id = b.id_document_reff
                        INNER JOIN tm_order_makloon_material g ON g.id = f.id_referensi_makloon AND f.tabel_reff_makloon = 'tm_order_makloon_material'
                        /* INNER JOIN tm_order_makloon_material_item h ON h.id_document = g.id
                        INNER JOIN tm_keluar_makloon i ON i.id = g.id_document_ref
                        INNER JOIN tm_sj_makloon_keluar_item j ON j.id_document = i.id
                        INNER JOIN tm_sj_makloon_keluar_masuk_item k ON k.id_document = i.id 
                            AND k.id_keluar = j.id_keluar 
                            AND k.n_urutan = j.n_urutan 
                        INNER JOIN tr_product_base_mapping_makloon l ON l.id_company = a.id_company 
                            AND l.id_company_customer = g.id_company 
                            AND l.id_product_customer = h.id_material AND l.e_tabel_name = 'tr_material' */
                        INNER JOIN tr_product_base_mapping_makloon l ON l.id_company = a.id_company 
                            AND l.id_company_customer = g.id_company 
                            and b.id_product = l.id_product_base
                            AND l.e_tabel_name = 'tr_material'
                        INNER JOIN tm_order_makloon_material_item h ON h.id_document = g.id AND l.id_product_customer = h.id_material
                        INNER JOIN tm_keluar_makloon i ON i.id = g.id_document_ref
                        INNER JOIN tm_sj_makloon_keluar_item j ON j.id_document = i.id
                        INNER JOIN tm_sj_makloon_keluar_masuk_item k ON k.id_document = i.id and k.id_material_masuk = l.id_product_customer
                            AND k.id_keluar = j.id_keluar 
                            AND k.n_urutan = j.n_urutan 
                        LEFT JOIN tr_material m ON m.id = j.id_material_keluar
                        LEFT JOIN tr_satuan mm ON mm.i_satuan_code = m.i_satuan_code AND mm.id_company = m.id_company
                        LEFT JOIN tr_material n ON n.id = k.id_material_masuk
                        LEFT JOIN tr_satuan nn ON nn.i_satuan_code = n.i_satuan_code AND nn.id_company = n.id_company
                        LEFT JOIN tr_product_wip oo ON oo.id = j.id_product 
                        LEFT JOIN tr_product_base o ON o.id = oo.id_product_base
                        LEFT JOIN tr_color p ON p.i_color = o.i_color AND p.id_company = o.id_company 
                        LEFT JOIN tr_size q ON q.id = o.id_size
                        LEFT JOIN (
                            SELECT a.*
                            FROM tm_masuk_makloon_item a
                            INNER JOIN tm_masuk_makloon b ON b.id = a.id_document 
                            WHERE b.id_company = $id_company AND b.i_status IN ('1', '2', '3', '6')
                        ) r ON r.id_document_reff_item = k.id
                        /*LEFT JOIN tm_masuk_makloon_item r ON r.id_document_reff_item = k.id
                        LEFT JOIN tm_masuk_makloon s ON s.id = r.id_document AND s.i_status IN ('1','2','3','6')*/
                        WHERE g.id_company = $id_company
                            AND f.f_jasa = 't'
                            AND a.i_status = '6'
                            AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        GROUP BY 1,2,3,4,5,6,7,8,9,
                            i.id_supplier,i.id_type_makloon,g.i_document,g.id,i.id,k.id,
                            m.id,mm.e_satuan_name, j.n_quantity_keluar, n.id, nn.e_satuan_name, o.id, p.e_color_name,
                            q.e_size_name, r.n_quantity, b.id,a.id
                        /*HAVING (n_quantity_keluar - COALESCE(r.n_quantity, 0)) > 0*/
                        HAVING (k.n_quantity_masuk - COALESCE(r.n_quantity, 0)) > 0
                        $sql_joined
                        $sql_jasa_union
                        ORDER BY id_referensi, id_referensi_item
                    )
                    SELECT
                        ROW_NUMBER() OVER() AS no,
                        a.i_document_sj,
                        a.d_document_sj,
                        a.i_document_om,
                        a.i_document_ref,
                        a.d_document_ref,
                        b.e_supplier_name,
                        a.id_supplier,
                        a.id_referensi,
                        a.id_type_makloon,
                        c.e_type_makloon_name,
                        json_agg(a) AS data_json
                    FROM CTE a 
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    INNER JOIN tr_type_makloon c ON c.id = a.id_type_makloon
                    LEFT JOIN tm_masuk_makloon d ON d.i_document_supplier = a.i_document_sj
                        AND d.i_document_om = a.i_document_om AND d.i_status NOT IN ('5', '9')
                    WHERE d.id IS NULL
                    GROUP BY 2,3,4,5,6,7,8,9,10,11/*,12,13,14,15*/
        SQL;

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);

        $datatables->add('action', function ($data) use ($dfrom, $dto) {
            $no = $data['no'];
            $id_supplier = $data['id_supplier'];
            $i_document_om = $data['i_document_om'];
            $i_document_sj = $data['i_document_sj'];
            $d_document_sj = $data['d_document_sj'];
            $id_referensi = $data['id_referensi'];
            $i_document_ref = $data['i_document_ref'];
            $d_document_ref = $data['d_document_ref'];
            $id_type_makloon = $data['id_type_makloon'];
            $e_type_makloon_name = $data['e_type_makloon_name'];
            $json = $data['data_json'];
            $json_value = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');
            // $action = <<<HTML
            //     <label class="custom-control custom-checkbox">
            //         <input type="checkbox" id="chk_$no" name="items[$no][chk]">
            //         <input type="hidden" id="dfrom_$no" name="items[$no][dfrom]" value="$dfrom">
            //         <input type="hidden" id="dto_$no" name="items[$no][dto]" value="$dto">
            //         <input type="hidden" id="id_supplier_$no" name="items[$no][id_supplier]" value="$id_supplier">
            //         <input type="hidden" id="i_document_om_$no" name="items[$no][i_document_om]" value="$i_document_om">
            //         <input type="hidden" id="i_document_sj_$no" name="items[$no][i_document_sj]" value="$i_document_sj">
            //         <input type="hidden" id="d_document_sj_$no" name="items[$no][d_document_sj]" value="$d_document_sj">
            //         <input type="hidden" id="id_referensi_$no" name="items[$no][id_referensi]" value="$id_referensi">
            //         <input type="hidden" id="i_document_ref_$no" name="items[$no][i_document_ref]" value="$i_document_ref">
            //         <input type="hidden" id="d_document_ref_$no" name="items[$no][d_document_ref]" value="$d_document_ref">
            //         <input type="hidden" id="id_type_makloon_$no" name="items[$no][id_type_makloon]" value="$id_type_makloon">
            //         <input type="hidden" id="e_type_makloon_name_$no" name="items[$no][e_type_makloon_name]" value="$e_type_makloon_name">
            //         <input type="hidden" id="data_json_$no" name="items[$no][data_json]" value='$json_value'>
            //     </label>
            // HTML;
            $action = <<<HTML
                <label class="custom-control custom-checkbox d-none">
                    <input type="checkbox" id="chk_$no" name="items[$no][chk]">
                    <input type="hidden" id="dfrom_$no" name="items[$no][dfrom]" value="$dfrom">
                    <input type="hidden" id="dto_$no" name="items[$no][dto]" value="$dto">
                    <input type="hidden" id="id_supplier_$no" name="items[$no][id_supplier]" value="$id_supplier">
                    <input type="hidden" id="i_document_om_$no" name="items[$no][i_document_om]" value="$i_document_om">
                    <input type="hidden" id="i_document_sj_$no" name="items[$no][i_document_sj]" value="$i_document_sj">
                    <input type="hidden" id="d_document_sj_$no" name="items[$no][d_document_sj]" value="$d_document_sj">
                    <input type="hidden" id="id_referensi_$no" name="items[$no][id_referensi]" value="$id_referensi">
                    <input type="hidden" id="i_document_ref_$no" name="items[$no][i_document_ref]" value="$i_document_ref">
                    <input type="hidden" id="d_document_ref_$no" name="items[$no][d_document_ref]" value="$d_document_ref">
                    <input type="hidden" id="id_type_makloon_$no" name="items[$no][id_type_makloon]" value="$id_type_makloon">
                    <input type="hidden" id="e_type_makloon_name_$no" name="items[$no][e_type_makloon_name]" value="$e_type_makloon_name">
                    <input type="hidden" id="data_json_$no" name="items[$no][data_json]" value='$json_value'>
                </label>
                <a href="javascript:void(0)" class="submit-form" onclick="submitForm($no)">
                    <i class='fa-lg ti-new-window'></i>
                </a>
            HTML;
            return $action;
        });

        // $datatables->hide('no');
        $datatables->hide('id_supplier');
        $datatables->hide('data_json');
        $datatables->hide('id_referensi');
        $datatables->hide('d_document_ref');
        $datatables->hide('id_type_makloon');
        $datatables->hide('e_type_makloon_name');
        // $datatables->hide('i_product_base');
        // $datatables->hide('e_product_basename');
        // $datatables->hide('e_color_name');
        // $datatables->hide('e_size_name');
        return $datatables->generate();
    }

    public function query_supplier($id = null)
    {
        $where_and = '';
        if ($id != null) {
            $where_and = " AND id=$id";
        }

        $sql = <<<SQL
            SELECT * FROM tr_supplier WHERE f_status = 't' $where_and
        SQL;

        return $this->db->query($sql);
    }

    public function data_referensi_by_id($id_company, $id)
    {
        $sql = <<<SQL
            WITH CTE AS (
                        SELECT
                                a.id_company,
                                a.id_customer,
                                coalesce(a.i_document_new, a.i_document) AS i_document_sj,
                                a.d_document AS d_document_sj,
                                c.id AS id_product_base_sj,
                                c.i_product_base AS i_product_base_sj,
                                c.e_product_basename AS e_product_basename_sj,
                                d.e_color_name AS e_color_name_sj,
                                a.d_entry,
                                b.n_quantity,
                                ROW_NUMBER() OVER(PARTITION BY a.id ORDER BY b.id ASC) AS n_item_no,
                                i.id_supplier,
                                i.id_type_makloon,
                                g.i_document AS i_document_om,
                                g.id AS id_om,
                                i.id AS id_referensi,
                                k.id AS id_referensi_item,
                                k.id_keluar,
                                i.i_document AS i_document_ref,
                                i.d_document AS d_document_ref,
                                m.id AS id_material_keluar,
                                m.i_material AS i_material_keluar,
                                m.e_material_name AS e_material_name_keluar,
                                mm.e_satuan_name AS e_satuan_name_keluar,
                                j.n_quantity_keluar,
                                n.id AS id_material_masuk,
                                n.i_material AS i_material_masuk,
                                n.e_material_name AS e_material_name_masuk,
                                nn.e_satuan_name AS e_satuan_name_masuk,
                                k.n_quantity_masuk,
                                o.id AS id_product_base,
                                o.i_product_base,
                                o.e_product_basename,
                                p.e_color_name,
                                q.e_size_name,
                                COALESCE(r.n_quantity, 0) AS n_quantity_terima,
                                LEAST(
                                    n_quantity_masuk,	
                                    GREATEST(b.n_quantity - 
                                                        COALESCE(
                                                                SUM(n_quantity_masuk) OVER (PARTITION BY a.i_document, n.i_material, k.id ORDER BY n.i_material ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING)
                                                                , 0)
                                            , 0)
                                ) AS nx
                        FROM tm_sj a
                        INNER JOIN tm_sj_item b ON b.id_document = a.id
                        INNER JOIN tr_product_base c ON c.id = b.id_product 
                        INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company 
                        LEFT JOIN tr_size e ON e.id = c.id_size
                        INNER JOIN tm_spb f ON f.id = b.id_document_reff
                        INNER JOIN tm_order_makloon_material g ON g.id = f.id_referensi_makloon AND f.tabel_reff_makloon = 'tm_order_makloon_material'
                        /* INNER JOIN tm_order_makloon_material_item h ON h.id_document = g.id
                        INNER JOIN tm_keluar_makloon i ON i.id = g.id_document_ref
                        INNER JOIN tm_sj_makloon_keluar_item j ON j.id_document = i.id
                        INNER JOIN tm_sj_makloon_keluar_masuk_item k ON k.id_document = i.id 
                            AND k.id_keluar = j.id_keluar 
                            AND k.n_urutan = j.n_urutan 
                        INNER JOIN tr_product_base_mapping_makloon l ON l.id_company = a.id_company 
                            AND l.id_company_customer = g.id_company 
                            AND l.id_product_customer = h.id_material AND l.e_tabel_name = 'tr_material' */
                        INNER JOIN tr_product_base_mapping_makloon l ON l.id_company = a.id_company 
                            AND l.id_company_customer = g.id_company 
                            and b.id_product = l.id_product_base
                            AND l.e_tabel_name = 'tr_material'
                        INNER JOIN tm_order_makloon_material_item h ON h.id_document = g.id AND l.id_product_customer = h.id_material
                        INNER JOIN tm_keluar_makloon i ON i.id = g.id_document_ref
                        INNER JOIN tm_sj_makloon_keluar_item j ON j.id_document = i.id
                        INNER JOIN tm_sj_makloon_keluar_masuk_item k ON k.id_document = i.id and k.id_material_masuk = l.id_product_customer
                            AND k.id_keluar = j.id_keluar 
                            AND k.n_urutan = j.n_urutan 
                        LEFT JOIN tr_material m ON m.id = j.id_material_keluar
                        LEFT JOIN tr_satuan mm ON mm.i_satuan_code = m.i_satuan_code AND mm.id_company = m.id_company
                        LEFT JOIN tr_material n ON n.id = k.id_material_masuk
                        LEFT JOIN tr_satuan nn ON nn.i_satuan_code = n.i_satuan_code AND nn.id_company = n.id_company
                        LEFT JOIN tr_product_wip oo ON oo.id = j.id_product 
                        LEFT JOIN tr_product_base o ON o.id = oo.id_product_base
                        LEFT JOIN tr_color p ON p.i_color = o.i_color AND p.id_company = o.id_company 
                        LEFT JOIN tr_size q ON q.id = o.id_size
                        LEFT JOIN (
                            SELECT a.*
                            FROM tm_masuk_makloon_item a
                            INNER JOIN tm_masuk_makloon b ON b.id = a.id_document 
                            WHERE b.id_company = $id_company AND b.i_status IN ('1', '2', '3', '6')
                        ) r ON r.id_document_reff_item = k.id
                        /*LEFT JOIN tm_masuk_makloon_item r ON r.id_document_reff_item = k.id
                        LEFT JOIN tm_masuk_makloon s ON s.id = r.id_document AND s.i_status IN ('1','2','3','6')*/
                        WHERE g.id_company = $id_company
                            AND f.f_jasa = 't'
                            AND a.i_status = '6'
                        GROUP BY 1,2,3,4,5,6,7,8,9,
                            i.id_supplier,i.id_type_makloon,g.i_document,g.id,i.id,k.id,
                            m.id,mm.e_satuan_name, j.n_quantity_keluar, n.id, nn.e_satuan_name, o.id, p.e_color_name,
                            q.e_size_name, r.n_quantity, b.id,a.id
                        /*HAVING (n_quantity_keluar - COALESCE(r.n_quantity, 0)) > 0*/
                        HAVING (k.n_quantity_masuk - COALESCE(r.n_quantity, 0)) > 0
                        ORDER BY id_referensi, id_referensi_item
                    )
                    SELECT
                        ROW_NUMBER() OVER() AS no,
                        a.i_document_sj,
                        a.d_document_sj,
                        a.i_document_om,
                        a.i_document_ref,
                        a.d_document_ref,
                        b.e_supplier_name,
                        a.id_supplier,
                        a.id_referensi,
                        a.id_type_makloon,
                        c.e_type_makloon_name,
                        json_agg(a) AS data_json
                    FROM CTE a 
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    INNER JOIN tr_type_makloon c ON c.id = a.id_type_makloon
                    LEFT JOIN tm_masuk_makloon d ON d.i_document_supplier = a.i_document_sj
                        AND d.i_document_om = a.i_document_om AND d.i_status NOT IN ('5', '9')
                    WHERE d.id = $id
                    GROUP BY 2,3,4,5,6,7,8,9,10,11/*,12,13,14,15*/
        SQL;
        return $this->db->query($sql);
    }

    public function update_sisa_by_document_om($id, $id_company)
    {
        /** cek dokumen OM */
        $sql = "SELECT i_document_om FROM tm_masuk_makloon WHERE id=$id";
        $query = $this->db->query($sql);

        if ($query->num_rows() >= 1 && @$query->row()->i_document_om != '') {
            $i_document_om = $query->row()->i_document_om;

            /** konvert i_dokumen_om ke array */
            $array = explode(',', $i_document_om);
            foreach ($array as $i) {
                /** sanitize input */
                $i = trim($i);
                /** cek ke OM barang jadi */
                $sql = "SELECT * FROM tm_order_makloon_material WHERE i_document = '$i' AND id_company=$id_company AND i_status = '6'";
                $query = $this->db->query($sql);
                if ($query->num_rows() >= 1) {
                    /** sebelum update check hasil dari sisa, jika minus return error */
                    $sql = <<<SQL
                        SELECT (a.n_quantity_sisa - x.n_quantity) AS n_quantity_sisa
                        FROM tm_order_makloon_material_item a
                        INNER JOIN (
                            SELECT d.id, b.id_material, b.n_quantity		
                            FROM tm_masuk_makloon a
                            INNER JOIN tm_masuk_makloon_item b ON b.id_document = a.id
                            LEFT JOIN tm_order_makloon_material c ON c.i_document = a.i_document_om AND c.id_company = a.id_company
                            LEFT JOIN tm_order_makloon_material_item d ON d.id_document = c.id AND d.id_material = b.id_material
                            WHERE a.id = $id AND a.i_document_om = '$i_document_om' AND c.i_status = '6' AND a.i_status NOT IN ('5', '9') AND a.id_company = $id_company
                        ) x ON x.id = a.id
                    SQL;
                    $query = $this->db->query($sql);

                    foreach (@$query->result() as $row) {
                        if ((int) $row->n_quantity_sisa < 0) {
                            // break the process
                            $data = [
                                'error' => [
                                    'message' => 'Sisa OM kurang dari quantity pemenuhan (Minus)!'
                                ]
                            ];
                            echo json_encode($data);
                            die();
                        }
                    }

                    /** update quantity sisa */
                    $sql = <<<SQL
                        UPDATE tm_order_makloon_material_item a
                        SET n_quantity_sisa = n_quantity_sisa - x.n_quantity
                        FROM ( 
                            SELECT d.id, b.id_material, SUM(b.n_quantity) AS n_quantity
                            FROM tm_masuk_makloon a
                            INNER JOIN tm_masuk_makloon_item b ON b.id_document = a.id
                            INNER JOIN tm_order_makloon_material c ON c.i_document = a.i_document_om AND c.id_company = a.id_company 
                            INNER JOIN tm_order_makloon_material_item d ON d.id_document = c.id AND d.id_material = b.id_material
                            WHERE a.id = $id AND a.i_document_om = '$i_document_om' AND c.i_status = '6' AND a.i_status NOT IN ('5', '9') AND a.id_company = $id_company
                            GROUP BY 1, 2
                        ) x
                        WHERE x.id = a.id
                    SQL;
                    $this->db->query($sql);
                }
            }
        }
    }
}
/* End of file Mmaster.php */