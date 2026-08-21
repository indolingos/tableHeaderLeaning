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

        /* $cek = $this->db->query("SELECT i_bagian FROM tm_stb_material_cutting a WHERE i_status <> '5' AND id_company = '$this->id_company' $and
                AND i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')");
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
        $datatables->query("SELECT a.id AS NO, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                g.e_bagian_name, a.i_bagian, e.e_bagian_name||' - '||k.name e_bagian_name_receive, a.e_remark, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name, kk.id_closing,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto
            FROM
                tm_stb_material_cutting a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            INNER JOIN tr_bagian g ON (g.i_bagian = a.i_bagian AND a.id_company = g.id_company)
            LEFT JOIN tr_bagian e ON (e.i_bagian = a.i_bagian_receive AND a.id_company_receive = e.id_company)
            LEFT JOIN public.company k ON (k.id = e.id_company)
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
            ) kk ON (gg.id_closing_transaction = kk.id_closing_transaction and kk.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status <> '5' AND a.id_company = '$this->id_company' $and 
            AND a.i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY a.d_document desc, a.id desc ");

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
            $i_level    = trim($data['i_level']);
            $i_bagian   = trim($data['i_bagian']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $id_closing        = $data['id_closing'];
            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }
    
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                }
    
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Checklist Sheet' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\", \"cetak_sheet\"); return false;'><i class='ti-printer text-primary fa-lg mr-3'></i></a>";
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
        $datatables->hide('i_bagian');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  BACA BAGIAN PEMBUAT  ----------*/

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

    public function bagian_receive()
    {
        return $this->db->query("SELECT id, i_bagian, e_bagian_name FROM tr_bagian WHERE id_company = '$this->id_company' AND i_bagian IN (
            SELECT i_bagian FROM tr_tujuan_menu WHERE id_company = '$this->id_company' AND i_menu = '$this->i_menu' ORDER BY id
            )");
    }

    public function bagian_receive_schedule()
    {
        return $this->db->query("SELECT a.id, i_bagian||'|'||id_company AS i_bagian, e_bagian_name||' - '||name AS e_bagian_name
            FROM tr_bagian a
            JOIN public.company b ON (b.id = a.id_company)
            WHERE a.id IN (SELECT id_bagian FROM tr_tujuan_menu WHERE i_menu = '$this->i_menu' AND id_company = '$this->id_company')
            ORDER BY 3");
    }

    public function getbag(/* $idmaterial, $idproductwip */$idtypemakloon)
    {
        $sql = "SELECT a.id, e_bagian_name||' - '||name AS e_bagian_name
                    FROM tr_bagian a
                    JOIN public.company b ON (b.id = a.id_company)
                    WHERE a.id IN (SELECT id_bagian FROM tr_tujuan_menu WHERE i_menu = '$this->i_menu' AND id_company = '$this->id_company')
                    AND array[$idtypemakloon] && a.id_type_makloon
                    ORDER BY 2";

        return $this->db->query($sql);
    }

    public function getbagbyid($id)
    {
        return $this->db->query("SELECT a.id, a.i_bagian, b.id as id_company, e_bagian_name||' - '||name AS e_bagian_name
        FROM tr_bagian a
        JOIN public.company b ON (b.id = a.id_company)
        WHERE a.id = '$id'");
    }

    public function product($cari, $dfrom, $dto, $i_bagian)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
        return $this->db->query("SELECT
                d.id,
                d.i_material,
                d.e_material_name,
                e.e_satuan_name,
                round(sum(coalesce(b.n_quantity,0))) n_quantity
            FROM
                tm_schedule_jahit a
            INNER JOIN tm_schedule_jahit_item_new b ON
                (b.id_document = a.id)
            LEFT JOIN tr_polacutting_new c ON
                (c.id_product_wip = b.id_product_wip)
            LEFT JOIN tr_material d ON
                (d.id = c.id_material)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = d.i_satuan_code
                    AND d.id_company = e.id_company)
            WHERE
                a.i_status = '6' AND
                d.i_kode_group_barang = (
                    SELECT i_kode_group_barang FROM tr_type a
                    LEFT JOIN tr_bagian b ON (b.i_type = a.i_type)
                    WHERE id_company = '$this->id_company'AND i_bagian = '$i_bagian'
                )
                /* AND a.d_document BETWEEN '$dfrom' AND '$dto' */
                AND (d.i_material ILIKE '%$cari%' OR d.e_material_name ILIKE '%$cari%')
                AND c.f_marker_utama = 't'
            GROUP BY
                1,2,3,4");
    }

    public function get_stock($id_material, $dfrom, $dto, $i_bagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        $query = $this->db->query("SELECT round(coalesce(n_saldo_akhir,0),4) as n_stock 
            FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$i_bagian', '6', '') 
            WHERE id_material = '$id_material'");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return $this->db->query("SELECT 0 n_stock");
        }
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/
    public function runningnumber($thbl, $ibagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->id_company;
        }

        $type = 'STB';
        if ($this->id_company != $id_company) {
            $type = 'SJP';
        }
        /* override kode.
        Ketentuan 2025-02-12, Gudang material ke cutting & Cutting ke pengesetan pakai kode STB
        */
        $type = 'STB';

        $sql = <<<SQL
                SELECT 
                    COALESCE (
                        MAX(CAST(SUBSTRING(i_document FROM '.*-([0-9]+)$') AS integer))
                        , 0
                    )::NUMERIC + 1 AS max	
                FROM tm_stb_material_cutting a
                WHERE 
                    id_company = $this->id_company
                    AND i_bagian = '$ibagian'
                    AND i_document ILIKE '$type%'
                    AND i_status <> '5'
                    AND to_char(d_document, 'YYMM') = '$thbl'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        $max = sprintf('%06d', $max);

        $kode_lokasi_pengirim = strtoupper($this->session->userdata('short'));
        if ($type == 'STB') {
            $sql = <<<SQL
                SELECT b.e_kode_lokasi 
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type 
                WHERE i_bagian = '$ibagian' AND id_company = $id_company
            SQL;
            $query = $this->db->query($sql);
            if ($query->num_rows() > 0) {
                $kode_lokasi_pengirim = $query->row()->e_kode_lokasi;
            } else {                
                $kode_lokasi_pengirim = $this->session->userdata('short');
            }
            
        }

        $generated = "$type-$kode_lokasi_pengirim-$thbl-$max";

        return $generated;
    }

    public function runningnumber_old($thbl, $ibagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->id_company;
        }

        // $query = $this->db->query("SELECT b.e_no_doc_retur, b.e_no_doc FROM tr_bagian a 
        //     INNER JOIN tr_kategori_jahit b ON (b.id = a.id_kategori_jahit) 
        //     WHERE id_company = '$this->id_company' AND a.i_bagian = '$ibagian'");
        // if ($query->num_rows() > 0) {
        //     $kode = $query->row()->e_no_doc;
        // } else {
        //     $kode = 'SJ';
        // }

        $kode = 'STB';
        if ($this->id_company != $id_company) {
            $kode = 'SJ';
        }

        if (strlen($kode) == 4) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 11, 4)) AS max 
                FROM tm_stb_material_cutting
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian_receive = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 10, 4)) AS max 
                FROM tm_stb_material_cutting
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian_receive = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 9, 4)) AS max 
                FROM tm_stb_material_cutting
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian_receive = '$ibagian'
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
    /* public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("SELECT 
                substring(i_document, 1, 2) AS kode 
            FROM tm_stb_material_cutting 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '$this->id_company'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJ';
        }
        $query  = $this->db->query("SELECT
                max(substring(i_document, 9, 4)) AS max
            FROM
                tm_stb_material_cutting
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '$this->id_company'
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
    } */

    /*----------  CEK NO DOKUMEN  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_stb_material_cutting');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_stb_material_cutting');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark, $for_caset)
    {
        $explode = explode('|', $i_bagian_receive);
        $i_bagian_receive = $explode[0];
        $id_company_receive = $explode[1];
        $for_caset = "{" . $for_caset . "}";
        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'i_bagian_receive' => $i_bagian_receive,
            'id_company_receive' => $id_company_receive,
            'e_remark' => $e_remark,
            'id_referensi' => $for_caset
        );
        $this->db->insert('tm_stb_material_cutting', $data);
    }

    public function simpandetail($id, $id_material, $id_product_wip, $n_quantity, $e_remark, $v_gelar = null, $id_forecast=null)
    {
        $_v_gelar = null;
        if ($v_gelar != null) {
            $_v_gelar = $v_gelar;
        }

        $data = array(
            'id_document' => $id,
            'id_material' => $id_material,
            'id_product_wip' => $id_product_wip,
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity,
            'e_remark' => $e_remark,
            /* 'v_gelar' => $_v_gelar */
        );

        if ($id_forecast != null) {
            $data['id_forecast'] = $id_forecast;
        }

        $this->db->insert('tm_stb_material_cutting_item', $data);
    }


    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit($id)
    {
        return $this->db->query("SELECT a.*, b.e_bagian_name, a.i_bagian_receive||'|'||a.id_company_receive as i_bagian_receive, c.e_bagian_name||' - '||d.name e_bagian_receive_name, to_char(a.d_document, 'dd-mm-yyyy') AS date_document
            FROM tm_stb_material_cutting a
            LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            LEFT JOIN tr_bagian c ON (c.i_bagian = a.i_bagian_receive AND a.id_company_receive = c.id_company)
            LEFT JOIN public.company d ON (d.id = c.id_company)
            WHERE a.id = '$id'");
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id, $i_bagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        /** array string */
        /* '99203'||'58434','99203'||'58433' */

        return $this->db->query(
            "SELECT DISTINCT c.i_material, c.e_material_name, cc.e_satuan_name, a.*, coalesce(n_saldo_akhir,0) n_stock,
                b.i_product_wip, b.e_product_wipname, bb.e_color_name, s.e_remark AS e_size_remark, COALESCE(r.v_gelar, 0) v_gelar,
                COALESCE(a.id_forecast, fc.id_forecast) AS id_forecast_cutting
            FROM tm_stb_material_cutting_item a
            LEFT JOIN tr_material c ON (c.id = a.id_material)
            LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
            LEFT JOIN tr_product_wip b ON (b.id = a.id_product_wip)
            LEFT JOIN tr_color bb ON (bb.i_color = b.i_color AND b.id_company = bb.id_company)
            LEFT JOIN (
                SELECT id_material, n_saldo_akhir 
                FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$i_bagian', '6', '')
            ) ccc ON (ccc.id_material = a.id_material)
            LEFT JOIN tr_size s ON s.id = b.id_size
            LEFT JOIN tr_polacutting_new r ON r.id_product_wip = b.id AND r.id_material = c.id AND r.id_bisbisan IS NULL AND r.f_marker_utama = 't' and r.f_status = 't'
            INNER JOIN tr_type_makloon t ON (t.id = ANY(r.id_type_makloon) AND (t.e_type_makloon_name ILIKE '%CUTTING%' OR t.e_type_makloon_name ILIKE '%AUTO%'))
            LEFT JOIN (
                SELECT DISTINCT id, id_referensi[1] AS id_forecast
                FROM tm_stb_material_cutting WHERE id = $id	
            ) fc ON fc.id = a.id_document
            WHERE id_document = '$id'
                AND (a.id_product_wip::varchar||a.id_material::varchar) IN (
                    /** array string */
                    SELECT id_product_wip::varchar||id_material::varchar
                    FROM tm_stb_material_cutting_item 
                    WHERE id_document = $id
                ) AND cardinality(id_type_makloon) > 0
                AND r.v_gelar > 0 ORDER BY a.id
        ");
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark)
    {
        $explode = explode('|', $i_bagian_receive);
        $i_bagian_receive = $explode[0];
        $id_company_receive = $explode[1];
        $data = array(
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'i_bagian_receive' => $i_bagian_receive,
            'id_company_receive' => $id_company_receive,
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stb_material_cutting', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_stb_material_cutting_item');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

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
        $this->db->update('tm_stb_material_cutting', $data);
    } */

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_stb_material_cutting a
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
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stb_material_cutting');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stb_material_cutting', $data);
    }

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {

        /*----------  Cek ada data atau tidak  ----------*/

        $query = $this->db->query("
            SELECT 
                id_document_reff,
                id_material,
                id_material_list,
                n_quantity,
                n_quantity_list
            FROM 
                tm_stb_material_cutting_item
            WHERE id_document = $id
        ", FALSE);

        /*----------  Jika Data Ada  ----------*/

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Cek Sisa Di Item Tidak Kurang Dari Pemenuhan  ----------*/

                $ceksisa1 = $this->db->query("
                    SELECT 
                        n_quantity_sisa, n_quantity_list_sisa
                    FROM 
                        tm_memo_bb_item
                    WHERE 
                        id_document = $key->id_document_reff
                        AND id_material = $key->id_material
                        AND id_material_list = $key->id_material_list
                        AND n_quantity_sisa >= $key->n_quantity
                        AND n_quantity_list_sisa >= $key->n_quantity_list
                ", FALSE);
                if ($ceksisa1->num_rows() > 0) {

                    /*----------  Update Sisa Di Packing  ----------*/

                    $this->db->query("
                        UPDATE 
                            tm_memo_bb_item
                        SET 
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity,
                            n_quantity_list_sisa = n_quantity_list_sisa - $key->n_quantity_list
                        WHERE 
                            id_document = $key->id_document_reff
                            AND id_material = $key->id_material
                        AND id_material_list = $key->id_material_list
                        AND n_quantity_sisa >= $key->n_quantity
                        AND n_quantity_list_sisa >= $key->n_quantity_list
                    ", FALSE);
                } else {
                    die();
                }
            }
        }
    }

    /*----------  SIMPAN KE JURNAL  ----------*/

    public function simpanjurnal($id, $title)
    {
        $this->db->query("INSERT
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
                b.v_unitprice_list AS v_price,
                b.n_quantity_list AS n_quantity_material,
                NULL AS n_quatity_wip,
                NULL AS n_quatity_base,
                b.v_unitprice_list * b.n_quantity_list AS total,
                '$title' AS title
            FROM
                tm_stb_material_cutting a
            INNER JOIN tm_stb_material_cutting_item b ON
                (b.id_document = a.id)
            WHERE
                a.id = $id
        ", FALSE);
    }

    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/

    function data_schedule($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        /* $cek = $this->db->query("SELECT i_bagian FROM tm_stb_material_cutting a WHERE i_status <> '5' AND id_company = '$this->id_company' $and
                AND i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')");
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

        // $datatables->query("
        //     WITH CTE AS (
        //         SELECT 0 AS no, ab.i_periode, c.i_product_wip, initcap(c.e_product_wipname) e_product_wipname,  a.id_product_wip, e.e_color_name, 
        //         b.id_material, d.i_material, initcap(d.e_material_name) e_material_name, initcap(f.e_satuan_name) e_satuan_name, a.n_fc_cutting, b.n_quantity, 
        //         (round(b.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
        //         string_agg(g.d_document::varchar,', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id
        //         FROM tm_fccutting_detail a
        //         INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
        //         INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
        //         INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
        //         INNER JOIN (
        //             SELECT a.id_product_wip, a.id_material, a.f_marker_utama, sum((1/a.v_set) * a.v_gelar) as n_quantity
        //             FROM tr_polacutting_new a
        //             WHERE 49 = any(id_type_makloon) and a.f_marker_utama = 't' and a.f_status = 't' group by 1,2,3
        //         ) b ON (b.id_product_wip = a.id_product_wip)
        //         INNER JOIN tr_material d ON (d.id = b.id_material)
        //         INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
        //         LEFT JOIN (
        //             SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
        //         ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(ab.id_referensi))
        //         LEFT JOIN (
        //             SELECT b.id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
        //             FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
        //             WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')  group by 1,2,3
        //         ) h ON ( h.id_product_wip = b.id_product_wip AND b.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
        //         WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
        //         AND (round(b.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
        //         AND d.i_kode_group_barang = 'GRB0001' AND b.f_marker_utama = 't' $and
        //         GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity
        //         ORDER BY id_product_wip, e_color_name, i_material
        //     )
        //     SELECT no, id, i, i_periode, i_product_wip, e_product_wipname, id_product_wip, e_color_name, 
        //     id_material, i_material, e_material_name, e_satuan_name, n_fc_cutting, 
        //     n_quantity, qty, tanggal_schedule, dfrom, dto, folder, (select count(i) as jml from CTE) As jml from CTE
        //     /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/
        // ");

        /* backup tgl 15 desember 2022 */
        // $datatables->query("
        //     WITH CTE AS (
        //         SELECT 0 AS no, ab.i_periode, c.i_product_wip, initcap(c.e_product_wipname) e_product_wipname,  a.id_product_wip, e.e_color_name, 
        //         b.id_material, d.i_material, initcap(d.e_material_name) e_material_name, initcap(f.e_satuan_name) e_satuan_name, a.n_fc_cutting, b.n_quantity, 
        //         (round(b.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
        //         string_agg(g.d_document::varchar,', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, b.id_type_makloon
        //         FROM tm_fccutting_detail a
        //         INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
        //         INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
        //         INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
        //         INNER JOIN (
        //             SELECT a.id_product_wip, a.id_material, a.f_marker_utama, a.id_type_makloon, sum((1/a.v_set) * a.v_gelar) as n_quantity
        //             FROM tr_polacutting_new a
        //             INNER JOIN tr_type_makloon b ON (b.id = ANY(a.id_type_makloon))
        //             WHERE id_type_makloon NOTNULL AND (b.e_type_makloon_name ILIKE '%CUTTING%' or b.e_type_makloon_name ILIKE '%AUTO%') AND a.v_bisbisan = '0' AND a.f_marker_utama = 't' and a.f_status = 't' group by 1,2,3,4
        //         ) b ON (b.id_product_wip = a.id_product_wip)
        //         INNER JOIN tr_material d ON (d.id = b.id_material)
        //         INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
        //         LEFT JOIN (
        //             SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
        //         ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(ab.id_referensi))
        //         LEFT JOIN (
        //             SELECT b.id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
        //             FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
        //             WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')  group by 1,2,3
        //         ) h ON ( h.id_product_wip = b.id_product_wip AND b.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
        //         WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
        //         AND (round(b.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
        //         AND d.i_kode_group_barang = 'GRB0001' $and
        //         GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,b.id_type_makloon
        //         ORDER BY id_product_wip, e_color_name, i_material
        //     )
        //     SELECT no, id, i, i_periode, i_product_wip, e_product_wipname, id_product_wip, e_color_name, 
        //     id_material, i_material, e_material_name, e_satuan_name, n_fc_cutting, 
        //     n_quantity, qty, tanggal_schedule, dfrom, dto, folder, (select count(i) as jml from CTE) As jml, id_type_makloon from CTE 
        //     /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/
        // ");

        $datatables->query(
            "WITH CTE AS (
                SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
                (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty, k.id_closing.
                string_agg(g.d_document::varchar,', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
                FROM tm_fccutting_material a
                INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
                INNER JOIN tr_material d ON (d.id = a.id_material)
                LEFT JOIN (
                    SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
                ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
                LEFT JOIN (
                    select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
                ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = a.i_periode)
                WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
                AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
                AND d.i_kode_group_barang = 'GRB0001' $and
                GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon,k.id_closing
                ORDER BY id_product_wip, e_color_name, i_material
            )
            SELECT no, id, i, i_periode, i_product_wip, e_product_wipname, id_product_wip, e_color_name, 
            id_material, i_material, e_material_name, e_satuan_name, n_fc_cutting, 
            n_quantity, qty, tanggal_schedule, dfrom, dto, folder, id_closing, (select count(i) as jml from CTE) As jml, id_type_makloon from CTE 
            /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/
        "
        );

        $datatables->add('action', function ($data) {
            $i              = $data["i"];
            $jml            = $data["jml"];
            $folder         = $data['folder'];
            $dfrom          = $data['dfrom'];
            $dto            = $data['dto'];
            $i_periode      = $data['i_periode'];
            $id             = $data['id_product_wip'] . '|' . $data['id_material'];
            $id_material    = $data['id_material'];
            $id_product_wip = $data['id_product_wip'];
            $id_type_makloon = $data['id_type_makloon'];
            $id_closing = $data['id_closing'];
            $data   = '';
            if($id_closing == null) {
                $data .= "<label class='custom-control custom-checkbox'> 
                    <input type='checkbox' id='chk$i' name='chk$i' class='custom-control-input'>
                    <span class='custom-control-indicator'></span>
                    <span class='custom-control-description'></span>
                    <input id='id_material$i' name='id_material$i' value='$id_material' type='hidden'>
                    <input id='id_product_wip$i' name='id_product_wip$i' value='$id_product_wip' type='hidden'>
                    <input id='id_type_makloon$i' name='id_type_makloon$i' value='$id_type_makloon' type='hidden'>
                    <input id='id$i' name='id$i' value='$id' type='hidden'>
                    <input id='i_periode$i' name='i_periode$i' value='$i_periode' type='hidden'>
                    <input id='jml' name='jml' value='$jml' type='hidden'>";
            }
            return $data;
        });
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('i_periode');
        $datatables->hide('id');
        $datatables->hide('n_fc_cutting');
        $datatables->hide('n_quantity');
        $datatables->hide('id_material');
        $datatables->hide('id_product_wip');
        $datatables->hide('id_type_makloon');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/


    public function dataeditdetail_schedule($id_material, $id_product_wip, $ibagian, $i_periode, $id)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        // return $this->db->query("
        //     SELECT
        //         DISTINCT a.id_forecast, b.id_material,
        //         d.i_material,
        //         initcap(d.e_material_name) e_material_name,
        //         initcap(f.e_satuan_name) e_satuan_name,
        //         c.i_product_wip, initcap(c.e_product_wipname) e_product_wipname,  a.id_product_wip, initcap(e.e_color_name) e_color_name,
        //         round(b.n_quantity * a.n_fc_cutting, 4) - COALESCE (h.n_quantity,0) n_quantity_sisa, round(b.n_quantity * a.n_fc_cutting, 4) - COALESCE (h.n_quantity,0) n_quantity,
        //         coalesce(n_saldo_akhir, 0) n_stock
        //     FROM
        //         tm_fccutting_detail a
        //     INNER JOIN tm_fccutting ab ON
        //         (ab.id = a.id_forecast)
        //     INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
        //     INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
        //     INNER JOIN (
        //         SELECT a.id_product_wip, a.id_material, a.f_marker_utama,
        //             case 
        //                 when COALESCE(c.v_panjang_bis,0) > 0 then ((1/a.v_set) * a.v_gelar) + 
        //                 (COALESCE (v_bisbisan,0)/COALESCE (v_panjang_bis,0)) 
        //                 else ((1/a.v_set) * a.v_gelar) 
        //             end as n_quantity
        //         FROM tr_polacutting_new a
        //         left join tr_material_bisbisan c on (c.id = a.id_bisbisan and a.id_material = c.id_material)
        //         INNER JOIN tr_type_makloon b ON (b.id = ANY(a.id_type_makloon))
        //         WHERE id_type_makloon NOTNULL AND b.e_type_makloon_name ILIKE '%CUTTING%' and a.f_budgeting = 't' and a.f_status = 't'
        //         AND a.f_marker_utama = 't'
        //     ) b ON (b.id_product_wip = a.id_product_wip)
        //     INNER JOIN tr_material d ON
        //         (d.id = b.id_material)
        //     INNER JOIN tr_satuan f ON
        //         (f.i_satuan_code = d.i_satuan_code
        //             AND d.id_company = f.id_company)
        //     LEFT JOIN (
        //         SELECT id_material, n_saldo_akhir 
        //         FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '') ) 
        //         ccc ON (ccc.id_material = b.id_material
        //     )
        //     LEFT JOIN (
        //         SELECT b.id_referensi, id_product_wip, a.id_material, n_quantity 
        //         FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
        //         WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
        //     ) h ON (
        //         h.id_product_wip = b.id_product_wip AND b.id_material = h.id_material 
        //         AND a.id_forecast = ANY(h.id_referensi)
        //     )
        //     WHERE
        //         ab.i_status = '6'
        //         AND ab.id_company = '$this->id_company'
        //     AND (round(b.n_quantity * a.n_fc_cutting, 4) - COALESCE (h.n_quantity,0)) > 0
        //         AND b.id_material IN ($id_material)
        //         AND a.id_product_wip IN ($id_product_wip)
        //         AND ab.i_periode IN ($i_periode)
        //         AND d.i_kode_group_barang = 'GRB0001'
        //         AND a.id_product_wip||'|'||b.id_material IN ($id)
        //     ORDER BY
        //         i_product_wip, i_material
        // ");

        // return $this->db->query("
        //     SELECT
        //         a.id_forecast, b.id_material,
        //         d.i_material,
        //         initcap(d.e_material_name) e_material_name,
        //         initcap(f.e_satuan_name) e_satuan_name,
        //         c.i_product_wip, initcap(c.e_product_wipname) e_product_wipname,  a.id_product_wip, initcap(e.e_color_name) e_color_name,
        //         round(b.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0) n_quantity_sisa, round(b.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0) n_quantity,
        //         coalesce(n_saldo_akhir, 0) n_stock, b.id_type_makloon
        //     from tm_fccutting_detail a
        //     INNER JOIN tm_fccutting ab on (ab.id = a.id_forecast)
        //     INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
        //     INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
        //     INNER JOIN (
        //         SELECT a.id_product_wip, a.id_material, a.f_marker_utama, sum((1/a.v_set) * a.v_gelar) as n_quantity, a.id_type_makloon
        //         FROM tr_polacutting_new a
        //         WHERE /* 49 = any(id_type_makloon) and */ a.f_marker_utama = 't' and a.f_status = 't' group by 1,2,3,5
        //     ) b ON (b.id_product_wip = a.id_product_wip)
        //     INNER JOIN tr_material d on (d.id = b.id_material)
        //     INNER JOIN tr_satuan f on (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
        //     LEFT JOIN (
        //         SELECT id_material, n_saldo_akhir FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '')
        //     ) ccc ON (ccc.id_material = b.id_material)
        //     LEFT JOIN (
        //         SELECT b.id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
        //         FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
        //         WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')  group by 1,2,3
        //     ) h ON ( h.id_product_wip = b.id_product_wip AND b.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
        //     WHERE ab.i_status = '6' AND ab.id_company = '4' AND (round(b.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0 
        //     AND b.id_material IN ($id_material)
        //     AND a.id_product_wip IN ($id_product_wip)
        //     AND ARRAY[b.id_type_makloon] && (SELECT id_type_makloon FROM tr_bagian WHERE id = '$ibagian')
        //     AND ab.i_periode IN ($i_periode)
        //     AND d.i_kode_group_barang = 'GRB0001'
        //     AND a.id_product_wip||'|'||b.id_material IN ($id)
        //     ORDER BY i_product_wip, i_material
        // ");

        // return $this->db->query(
        //     "SELECT
        //         a.id_forecast, a.id_material,
        //         a.i_material,
        //         initcap(a.e_material_name) e_material_name,
        //         initcap(a.e_satuan_name) e_satuan_name,
        //         a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, initcap(a.e_color_name) e_color_name,
        //         round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0) n_quantity_sisa, round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0) n_quantity,
        //         coalesce(n_saldo_akhir, 0) n_stock, a.id_type_makloon, s.e_remark AS e_size_remark
        //     from tm_fccutting_material a
        //     INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
        //     INNER JOIN tr_material d on (d.id = a.id_material)
        //     LEFT JOIN (
        //         SELECT id_material, n_saldo_akhir FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '')
        //     ) ccc ON (ccc.id_material = a.id_material)
        //     LEFT JOIN (
        //         select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
        //             LATERAL (SELECT unnest(id_referensi) as item) l1 
        //             WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
        //             FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
        //             WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
        //             group by 1,2,3
        //     ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
        //     INNER JOIN tr_product_wip w ON w.id = a.id_product_wip
        //     LEFT JOIN tr_size s ON s.id = w.id_size
        //     WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company' AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0 
        //     /*AND a.id_material IN ($id_material) AND a.id_product_wip IN ($id_product_wip)*/
        //     AND ARRAY[a.id_type_makloon] && (SELECT id_type_makloon FROM tr_bagian WHERE id = '$ibagian')
        //     AND a.i_periode IN ($i_periode)
        //     AND d.i_kode_group_barang = 'GRB0001'
        //     AND a.id_product_wip||'|'||a.id_material||'|'||a.id IN ($id)
        //     ORDER BY i_product_wip, i_material
        // ");

        return $this->db->query(
            "WITH cte as (
                SELECT
                    a.id_forecast, 
                    a.id_material,
                    a.i_material,
                    initcap(a.e_material_name) e_material_name,
                    initcap(a.e_satuan_name) e_satuan_name,
                    a.i_product_wip, 
                    initcap(a.e_product_wipname) e_product_wipname,  
                    a.id_product_wip, 
                    initcap(a.e_color_name) e_color_name,
                    a.id_type_makloon, 
                    s.e_remark AS e_size_remark,
                    /* round(coalesce(n_saldo_akhir, 0),4) */ 0 as n_stock, 
                    sum(DISTINCT round(a.n_quantity * a.n_fc_cutting, 2)) as n_quantity_sisa, 
                    sum(DISTINCT round(a.n_quantity * a.n_fc_cutting, 2)) as n_quantity,
                    string_agg(COALESCE(r.v_gelar, 0)::varchar,', ') v_gelar
                from tm_fccutting_material a
                INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
                INNER JOIN tr_material d on (d.id = a.id_material)
                /* LEFT JOIN (
                    SELECT id_material, n_saldo_akhir FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '')
                ) ccc ON (ccc.id_material = a.id_material) */
                INNER JOIN tr_product_wip w ON w.id = a.id_product_wip
                LEFT JOIN tr_size s ON s.id = w.id_size
                LEFT JOIN tr_polacutting_new r ON r.id_product_wip = a.id_product_wip AND r.id_material = a.id_material AND r.f_marker_utama = TRUE
                WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
                AND ARRAY[a.id_type_makloon] && (SELECT id_type_makloon FROM tr_bagian WHERE id = '$ibagian')
                AND a.i_periode IN ($i_periode)
                AND d.i_kode_group_barang = 'GRB0001'
                AND a.id_product_wip||'|'||a.id_material||'|'||a.id IN ($id)
                group by 1,2,3,4,5,6,7,8,9,10,11,12
                ORDER BY i_product_wip, i_material
            ), pengurang as (
                select
                    b.id_referensi,
                    a.id_product_wip,
                    a.id_material,
                    sum(a.n_quantity) as n_quantity_stb
                from tm_stb_material_cutting_item a
                inner join tm_stb_material_cutting b on (b.id = a.id_document)
                inner join cte c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and c.id_forecast = any(b.id_referensi))
                where i_status in ('1', '2', '3', '6') 
                group by 1, 2, 3
            )
            select a.id_forecast, a.id_material,
                    a.i_material,
                    initcap(a.e_material_name) e_material_name,
                    initcap(a.e_satuan_name) e_satuan_name,
                    a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, initcap(a.e_color_name) e_color_name,
                    n_quantity_sisa - l1.n_quantity_stb as n_quantity_sisa, 
                    n_quantity - l1.n_quantity_stb as n_quantity,
                    n_stock, a.id_type_makloon, e_size_remark, v_gelar 
            from cte a
            left join pengurang c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and a.id_forecast = any(c.id_referensi))
            , lateral (select coalesce(n_quantity_stb,0) as n_quantity_stb) as l1
            where n_quantity_sisa - l1.n_quantity_stb > 0
        "
        );
    }


    function data_example($search, $offset, $limit)
    {
        $where = "";
        if (strlen($search) > 0) {
            $where = "WHERE (i_product_wip ILIKE '%$search%' OR e_product_wipname ILIKE '%$search%') ";
        }
        return $this->db->query(
            "WITH CTE AS (
                SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
                (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
                string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
                FROM tm_fccutting_material a
                INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
                INNER JOIN tr_material d ON (d.id = a.id_material)
                LEFT JOIN (
                    SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
                ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
                LEFT JOIN (
                    select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
                ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
                WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
                AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
                AND d.i_kode_group_barang = 'GRB0001'
                GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
                ORDER BY id_product_wip, e_color_name, i_material
            )
            SELECT id, i_product_wip, e_product_wipname, n_quantity from CTE $where
        "
        );
    }

    function data_example_limit($search, $offset, $limit)
    {
        $and = '';
        if (strlen($limit) > 0) {
            $and = "LIMIT $limit OFFSET $offset";
        }
        return $this->db->query(
            "WITH CTE AS (
                SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
                (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
                string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
                FROM tm_fccutting_material a
                INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
                INNER JOIN tr_material d ON (d.id = a.id_material)
                LEFT JOIN (
                    SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
                ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
                LEFT JOIN (
                    select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
                ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
                WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
                AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
                AND d.i_kode_group_barang = 'GRB0001'
                GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
                ORDER BY id_product_wip, e_color_name, i_material
            )
            SELECT id, i_product_wip, e_product_wipname, n_quantity from CTE WHERE (i_product_wip ILIKE '%$search%' OR e_product_wipname ILIKE '%$search%') 
            $and
        "
        );
    }

    public function schedule_detail($folder, $dfrom, $dto, $i_product_wip, $i_material)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $where_and = "";
        if ($i_product_wip) {
            $i_product_wip = to_pg_array($i_product_wip);
            $where_and = "AND a.id_product_wip IN ($i_product_wip)";
        }

        $like = "";
        if ($i_material) {
            $i_material = to_pg_array($i_material);
            $like = "AND a.id_material IN ($i_material)";
        }

        // $sql = "WITH CTE AS (
        //     SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
        //     a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
        //     (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
        //     string_agg(g.d_document::varchar,', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon,
        //     s.e_remark AS e_size_remark
        //     FROM tm_fccutting_material a
        //     INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
        //     INNER JOIN tr_material d ON (d.id = a.id_material)
        //     LEFT JOIN (
        //         SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
        //     ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
        //     LEFT JOIN (
        //         select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
        //             LATERAL (SELECT unnest(id_referensi) as item) l1 
        //             WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
        //             FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
        //             WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
        //             group by 1,2,3    
        //     ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))            
        //     INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
        //     LEFT JOIN tr_size s ON s.id = b.id_size
        //     WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
        //     AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
        //     AND d.i_kode_group_barang = 'GRB0001' $and $or $like
        //     GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon, s.e_remark
        //     ORDER BY id_product_wip, e_color_name, i_material
        // )
        // SELECT no, id, i, i_periode, i_product_wip, e_product_wipname, id_product_wip, e_color_name, 
        // id_material, i_material, e_material_name, e_satuan_name, n_fc_cutting, 
        // n_quantity, qty, tanggal_schedule, dfrom, dto, folder, (select count(i) as jml from CTE) As jml, id_type_makloon, e_size_remark from CTE 
        // /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/";

        // var_dump($sql);

        $sql = <<<SQL
            with CTE as (
                select 0 as no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname, a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, 
                a.n_quantity,  round(a.n_quantity * a.n_fc_cutting, 2) AS qty, string_agg(g.d_document::varchar, ', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, 
                row_number() over ( order by a.id) as i, a.id, a.id_type_makloon, s.e_remark as e_size_remark , a.id_forecast , concat(ab.i_document, ' (', ab.i_periode, ')') as i_doc
                from tm_fccutting_material a
                inner join tm_fccutting ab on (ab.id = a.id_forecast)
                inner join tr_material d on (d.id = a.id_material)
                left join (
                    select
                        id_document,
                        id_product_wip,
                        d_schedule d_document
                    from tm_schedule_jahit_item_new 
                ) g on ( g.id_product_wip = a.id_product_wip and g.id_document = any(a.id_referensi))
                inner join tr_product_wip b on b.id = a.id_product_wip
                left join tr_size s on s.id = b.id_size
                where
                    ab.i_status = '6' and ab.id_company = '$this->id_company'
                    and d.i_kode_group_barang = 'GRB0001'
                    and ab.d_document between '$dfrom' and '$dto'
                group by 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, a.id, a.id_type_makloon, s.e_remark , a.id_forecast, ab.i_document, ab.i_periode 	
                order by id_product_wip, e_color_name, i_material 
            ), pengurang as (
                select
                    b.id_referensi,
                    a.id_product_wip,
                    a.id_material,
                    sum(a.n_quantity) as n_quantity_stb
                from tm_stb_material_cutting_item a
                inner join tm_stb_material_cutting b on (b.id = a.id_document)
                inner join cte c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and c.id_forecast = any(b.id_referensi))
                where i_status in ('1', '2', '3', '6') 
                group by 1, 2, 3
            )
            select no, id, i, i_periode, a.i_product_wip, e_product_wipname, a.id_product_wip, e_color_name, a.id_material, i_material, 
            e_material_name, e_satuan_name, n_fc_cutting, n_quantity, qty - l1.n_quantity_stb as qty, tanggal_schedule, dfrom, dto, folder, 
            (select count(i) as jml from CTE) as jml, id_type_makloon, e_size_remark, id_forecast, i_doc from CTE a
            left join pengurang c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and a.id_forecast = any(c.id_referensi))
            , lateral (select coalesce(n_quantity_stb,0) as n_quantity_stb) as l1 
            where qty - l1.n_quantity_stb > 0 $where_and            
        SQL;

        return $this->db->query($sql);
    }

    public function schedule_detail_material($dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        return $this->db->query("WITH CTE AS (
            SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
            a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
            (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
            string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
            FROM tm_fccutting_material a
            INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
            INNER JOIN tr_material d ON (d.id = a.id_material)
            LEFT JOIN (
                SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
            ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
            LEFT JOIN (
                select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
            ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
            WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
            AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
            AND d.i_kode_group_barang = 'GRB0001' $and
            GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
            ORDER BY id_product_wip, e_color_name, i_material
        )
        SELECT DISTINCT id_material, i_material, e_material_name from CTE
        /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/");
    }

    public function schedule_detail_wip($dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        return $this->db->query("WITH CTE AS (
            SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
            a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
            (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
            string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
            FROM tm_fccutting_material a
            INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
            INNER JOIN tr_material d ON (d.id = a.id_material)
            LEFT JOIN (
                SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
            ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
            LEFT JOIN (
                select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
            ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
            WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
            AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
            AND d.i_kode_group_barang = 'GRB0001' $and
            GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
            ORDER BY id_product_wip, e_color_name, i_material
        )
        SELECT DISTINCT i_product_wip, e_product_wipname||' - '||initcap(e_color_name) as e_product_wipname, id_product_wip from CTE 
        /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/");
    }

    public function dataedit_print($id)
    {
        return $this->db->query("SELECT a.*, b.e_bagian_name, a.i_bagian_receive, d.name AS e_company_receive_name,
                c.e_bagian_name AS e_bagian_receive_name, 
                to_char(a.d_document, 'dd-mm-yyyy') AS date_document,
                d.name AS e_company_receive_name
            FROM tm_stb_material_cutting a
            LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            LEFT JOIN tr_bagian c ON (c.i_bagian = a.i_bagian_receive AND a.id_company_receive = c.id_company)
            LEFT JOIN public.company d ON (d.id = c.id_company)
            WHERE a.id = '$id'");
    }

    public function dataeditdetail_print($id, $i_bagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query(
            "SELECT DISTINCT /*c.i_material, c.e_material_name, cc.e_satuan_name, a.*, coalesce(n_saldo_akhir,0) n_stock,
            b.i_product_wip, b.e_product_wipname, bb.e_color_name, b.id AS id_product, b.i_satuan_code, s.e_remark AS e_size_remark, COALESCE(r.v_gelar, 0) v_gelar*/
            c.i_material, c.e_material_name, cc.e_satuan_name, a.id_document,a.id_product_wip,a.id_material,a.n_quantity,a.n_quantity_sisa,a.e_remark,a.v_gelar,a.id_forecast, coalesce(n_saldo_akhir,0) n_stock,
            b.i_product_wip, b.e_product_wipname, bb.e_color_name, b.id AS id_product, b.i_satuan_code, s.e_remark AS e_size_remark, COALESCE(r.v_gelar, 0) v_gelar
            FROM tm_stb_material_cutting_item a
            LEFT JOIN tr_material c ON (c.id = a.id_material)
            LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
            LEFT JOIN tr_product_wip b ON (b.id = a.id_product_wip)
            LEFT JOIN tr_color bb ON (bb.i_color = b.i_color AND b.id_company = bb.id_company)
            LEFT JOIN (
                        SELECT id_material, n_saldo_akhir 
                        FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$i_bagian', '6', '') 
                    ) ccc ON (ccc.id_material = a.id_material)
            LEFT JOIN tr_size s ON s.id = b.id_size
            LEFT JOIN tr_polacutting_new r ON r.id_product_wip = b.id AND r.id_material = c.id AND r.v_gelar > 0
            inner JOIN tr_type_makloon t ON (t.id = ANY(r.id_type_makloon) AND (t.e_type_makloon_name ILIKE '%CUTTING%' or t.e_type_makloon_name ILIKE '%AUTO%'))
            WHERE id_document = '$id'
            ORDER BY id_product_wip ASC, c.i_material"
        );
    }

    public function dataeditdetail_print_sheet($id, $i_bagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $sql = <<<SQL
            SELECT
                c.i_material,
                b.i_product_wip,
                c.e_material_name,
                cc.e_satuan_name,
                b.e_product_wipname,
                bb.e_color_name,
                b.i_satuan_code,
                s.e_remark AS e_size_remark,
                p.i_panel, p.bagian, p.n_qty_penyusun, COALESCE(r.v_gelar, 0) as gelaran,
                a.*
            FROM tm_stb_material_cutting_item a
            LEFT JOIN tr_material c ON (c.id = a.id_material) 
            LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
            LEFT JOIN tr_product_wip b ON (b.id = a.id_product_wip)
            LEFT JOIN tr_color bb ON (bb.i_color = b.i_color AND b.id_company = bb.id_company)
            LEFT JOIN (
                    SELECT id_material, n_saldo_akhir 
                    FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$i_bagian', '6', '')
                ) ccc ON (ccc.id_material = a.id_material)
            LEFT JOIN tr_size s ON s.id = b.id_size
            LEFT JOIN tm_panel_item p ON p.id_product_wip = b.id AND p.id_material = c.id AND p.id_marker = 1
            LEFT JOIN tr_polacutting_new r ON r.id_product_wip = b.id AND r.id_material = c.id AND r.f_kain_utama = 't'
            WHERE id_document = '$id'
            AND (a.id_product_wip::varchar||a.id_material::varchar) IN (
                /** array string */
                SELECT id_product_wip::varchar||id_material::varchar
                FROM tm_stb_material_cutting_item 
                WHERE id_document = $id
            ) AND cardinality(id_type_makloon) > 0
            ORDER BY id_product_wip ASC, c.i_material
        SQL;

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function get_kode_lokasi_bagian($i_bagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->id_company;
        }

        $sql = "SELECT e_kode_lokasi
                FROM tr_bagian tb
                INNER JOIN tr_type tt ON tt.i_type = tb.i_type AND tb.id_company = '$id_company'
                AND tb.i_bagian = '$i_bagian'";

        return $this->db->query($sql);
    }

    function data_fccutting($i_menu, $folder, $dfrom, $dto, $i_tujuan=null)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);

        $where_and = '';
        if ($i_tujuan != null) {
            $id_type_makloon = $this->get_tujuan_makloon($i_tujuan);
            $where_and = "AND id_type_makloon && ARRAY[$id_type_makloon]";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH CTE as (
                SELECT a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname, a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, 
                a.n_quantity,  round(a.n_quantity * a.n_fc_cutting, 2) AS qty, string_agg(g.d_document::varchar, ', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, 
                row_number() over ( order by a.id) as i, a.id, a.id_type_makloon, s.e_remark as e_size_remark , a.id_forecast , concat(ab.i_document, ' (', ab.i_periode, ')') as i_doc, k.id_closing
                from tm_fccutting_material a
                inner join tm_fccutting ab on (ab.id = a.id_forecast)
                inner join tr_material d on (d.id = a.id_material)
                left join (
                    select
                        id_document,
                        id_product_wip,
                        d_schedule d_document
                    from tm_schedule_jahit_item_new 
                ) g on ( g.id_product_wip = a.id_product_wip and g.id_document = any(a.id_referensi))
                inner join tr_product_wip b on b.id = a.id_product_wip
                left join tr_size s on s.id = b.id_size
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = a.i_periode)
                where
                    ab.i_status = '6' and ab.id_company = '$this->id_company'
                    and d.i_kode_group_barang = 'GRB0001'
                    and ab.d_document between '$dfrom' and '$dto' $where_and
                group by 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, a.id, a.id_type_makloon, s.e_remark , a.id_forecast, ab.i_document, ab.i_periode, k.id_closing 	
                order by id_product_wip, e_color_name, i_material 
            ), pengurang as (
                select
                    b.id_referensi,
                    a.id_product_wip,
                    a.id_material,
                    sum(a.n_quantity) as n_quantity_stb
                from tm_stb_material_cutting_item a
                inner join tm_stb_material_cutting b on (b.id = a.id_document)
                inner join cte c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and c.id_forecast = any(b.id_referensi))
                where i_status in ('1', '2', '3', '6') 
                group by 1, 2, 3
            )
            select id as no, '' as edit, id, i, i_doc, i_periode, a.i_product_wip, e_product_wipname, a.id_product_wip, e_color_name, e_size_remark, a.id_material, i_material, 
            e_material_name, e_satuan_name, n_fc_cutting, n_quantity, qty - l1.n_quantity_stb as qty, tanggal_schedule, dfrom, dto, folder, id_closing,
            (select count(i) as jml from CTE) as jml, id_type_makloon, id_forecast from CTE a
            left join pengurang c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and a.id_forecast = any(c.id_referensi))
            , lateral (select coalesce(n_quantity_stb,0) as n_quantity_stb) as l1 
            where qty - l1.n_quantity_stb > 0
            ORDER BY i_periode DESC, id DESC"
        );

        $datatables->edit('edit', function ($data) {
            $i              = $data["i"];
            $id_fc          = $data["id"];
            $jml            = $data["jml"];
            $folder         = $data['folder'];
            $dfrom          = $data['dfrom'];
            $dto            = $data['dto'];
            $i_periode      = $data['i_periode'];
            $id_forecast    = $data['id_forecast'];
            $id_material    = $data['id_material'];
            $id_product_wip = $data['id_product_wip'];
            $id             = $id_product_wip . '|' . $id_material. '|' . $id_fc;
            $id_type_makloon = $data['id_type_makloon'];
            $id_closing = $data['id_closing'];
            $data   = '';
            if($id_closing == null) {
                $data .= "<label class='custom-control custom-checkbox'> 
                    <input type='checkbox' id='chk$i' name='chk$i' data-i='$i' data-id='$id' class='custom-control-input cekbok'>
                    <span class='custom-control-indicator'></span>
                    <span class='custom-control-description'></span>
                    <input id='id_material$i' name='id_material$i' value='$id_material' type='hidden'>
                    <input id='id_product_wip$i' name='id_product_wip$i' value='$id_product_wip' type='hidden'>
                    <input id='id_type_makloon$i' name='id_type_makloon$i' value='$id_type_makloon' type='hidden'>
                    <input id='id$i' name='id$i' value='$id' type='hidden'>
                    <input id='i_periode$i' name='i_periode$i' value='$i_periode' type='hidden'>
                    <input id='id_forecast$i' name='id_forecast$i' value='$id_forecast' type='hidden'>
                    <input id='jml' name='jml' value='$jml' type='hidden'>";
            }
            return $data;
        });
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('i_periode');
        $datatables->hide('id');
        $datatables->hide('n_fc_cutting');
        $datatables->hide('n_quantity');
        $datatables->hide('id_material');
        $datatables->hide('id_product_wip');
        $datatables->hide('id_type_makloon');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function get_tujuan_makloon($bagian)
    {
        /** contoh format i_bagian CUT001|19 */
        $array_bagian = explode("|", urldecode($bagian));
        $i_bagian = $array_bagian[0];
        $id_company = $array_bagian[1];

        $sql = <<<SQL
            SELECT REPLACE(btrim(jsonb_agg(id_type_makloon)::TEXT, '[]'), '"', '') id_type_makloon FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $id_company
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return $query->row()->id_type_makloon;
        }

        return '';
    }

    public function get_v_gelar($id_product_wip, $id_material)
    {
        $sql = "SELECT * FROM tr_polacutting_new WHERE id_product_wip = $id_product_wip AND id_material = $id_material AND v_gelar > 0;";
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {            
            return $this->db->query($sql)->row()->v_gelar;
        }

        return 0;
    }

}
/* End of file Mmaster.php */
