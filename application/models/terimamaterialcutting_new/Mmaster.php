<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

use function Complex\sec;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_masuk_material_cutting_new';
    protected $table_item = 'tm_masuk_material_cutting_item_new';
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

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
        WITH CTE AS (        
            SELECT
                DISTINCT 0 AS NO,
                a.id AS id,
                'new' AS jenis_dokumen,
                initcap(y.name) as pengirim,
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
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                x.id_company,
                k.id_closing,
                '$this->table_header' AS tablename,
                a.d_document AS document_ymd,
                a.id_company AS id_company_pembuat
            FROM
                tm_masuk_material_cutting_new a
                INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
                INNER JOIN tr_bagian d ON (d.i_bagian = a.i_bagian AND a.id_company = d.id_company)
                LEFT JOIN tm_stb_material_cutting_new e ON (e.id = a.id_document_referensi)
                LEFT JOIN tr_menu_approve g ON (
                    a.i_approve_urutan = g.n_urut
                    AND g.i_menu = '$i_menu'
                )
                LEFT JOIN public.tr_level l ON (g.i_level = l.i_level)
                INNER JOIN tm_stb_material_cutting_new x ON a.id_document_referensi = x.id
                INNER JOIN public.company y ON x.id_company = y.id
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            /* WHERE
                a.i_status <> '5'
                AND a.id_company = '$this->company' $and 
                AND a.i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')*/
                WHERE
                a.i_status <> '5'
                AND (
                    a.id_company = '$this->company'
                    AND a.i_bagian IN (
                        SELECT i_bagian FROM tr_departement_cover
                        WHERE i_departement = '$this->i_departement'
                        AND id_company = '$this->id_company'
                        AND username = '$this->username'
                    ))
                $and 
                /*AND (
                    a.id_company = '$this->company'
                    AND a.i_bagian IN (
                        SELECT i_bagian FROM tr_departement_cover
                        WHERE i_departement = '$this->i_departement'
                        AND id_company = '$this->id_company'
                        AND username = '$this->username'
                    )
                ) OR (x.id_company = '$this->company' $and)*/
            
            UNION ALL

           -- DATA LAMA 
            SELECT
                DISTINCT 0 AS NO,
                a.id AS id,
                'old' AS jenis_dokumen,
                initcap(m.name) as pengirim,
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
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                e.id_company,
                k.id_closing,
                'tm_masuk_material_cutting' AS tablename,
                a.d_document AS document_ymd,
                a.id_company AS id_company_pembuat
            FROM
                tm_masuk_material_cutting a
                INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
                INNER JOIN tr_bagian d ON (d.i_bagian = a.i_bagian AND a.id_company = d.id_company)
                LEFT JOIN tm_stb_material_cutting e ON (e.id = a.id_document_referensi)
                LEFT JOIN tr_menu_approve g ON (
                    a.i_approve_urutan = g.n_urut
                    AND g.i_menu = '$i_menu'
                )
                LEFT JOIN public.tr_level l ON (g.i_level = l.i_level)
                LEFT JOIN public.company m ON e.id_company = m.id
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
                AND a.id_company = '$this->company' $and 
                AND a.i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY document_ymd DESC, 3 DESC
        )
        SELECT 
            NO, id, jenis_dokumen, pengirim, i_document, d_document,
            e_bagian_name, document_referensi, e_remark, e_status_name,
            label_color, i_level, e_level_name, i_status,
            i_menu, folder, dfrom, dto, id_company, id_closing,
            tablename, document_ymd, id_company_pembuat
        FROM CTE 
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, document_ymd DESC
        SQL;
        
        $datatables->query($sql, FALSE);
                    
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
            $id_company_kirim = $data['id_company'];
            $d_document = $data['d_document'];
            $id_company_pembuat = $data['id_company_pembuat'];
            $jenis_dokumen = $data['jenis_dokumen'];
            $id_closing        = $data['id_closing'];

            $data       = '';

            if (check_role($i_menu, 2)) {
                if ($jenis_dokumen == 'new') {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
                } else {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view_old/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
                }
            }
            if ($this->company == $id_company_pembuat && $id_closing == null) {
                if (check_role($i_menu, 3) && $jenis_dokumen == 'new') {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1) && ($jenis_dokumen == 'new')) {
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
        $datatables->hide('jenis_dokumen');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_company');
        $datatables->hide('tablename');
        $datatables->hide('document_ymd');
        $datatables->hide('id_company_pembuat');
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

    /*----------  RUNNING NO DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("SELECT 
                substring(i_document, 1, 3) AS kode 
            FROM tm_masuk_material_cutting_new 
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
                tm_masuk_material_cutting_new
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
        $this->db->from('tm_masuk_material_cutting_new');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI DATA REFERENSI  ----------*/

    public function data_referensi($cari, $i_bagian, $i_company)
    {
        return $this->db->query(
            "SELECT DISTINCT a.id || '|' || a.id_company id,
                i_document || ' - ' || to_char(d_document,
                'dd FMMonth yyyy') i_document
            FROM tm_stb_material_cutting_new a
            INNER JOIN tm_stb_material_cutting_item_new b ON (b.id_document = a.id)
            INNER JOIN tr_bagian c ON (c.id = a.id_bagian_tujuan)
            WHERE a.id = b.id_document
                AND c.id_company = '$this->id_company'
                AND c.i_bagian = '$i_bagian'
                AND a.id_company = '$i_company'
                AND i_document ILIKE '%$cari%'
                AND a.i_status = '6'
                AND n_quantity_sisa > 0
                AND b.id NOT IN (
                    SELECT a.id_document_referensi_item
                    FROM tm_masuk_material_cutting_item_new a, tm_masuk_material_cutting_new b
                    WHERE a.id_document = b.id AND b.i_status IN ('1', '2', '3', '6') 
                )
            ORDER BY 2"
        );
    }

    public function data_referensi_company($cari, $i_bagian)
    {
        return $this->db->query(
            "SELECT DISTINCT d.id AS id, d.name AS e_company_name
            FROM tm_stb_material_cutting_new a
            INNER JOIN tm_stb_material_cutting_item_new b ON (b.id_document = a.id)
            INNER JOIN tr_bagian c ON (c.id = a.id_bagian_tujuan)
            INNER JOIN public.company d ON (d.id = a.id_company)
            WHERE a.id = b.id_document
                AND c.id_company = '$this->id_company'
                AND c.i_bagian = '$i_bagian'
                AND i_document ILIKE '%$cari%'
                AND a.i_status = '6'
                AND n_quantity_sisa > 0
                AND b.id NOT IN (
                    SELECT a.id_document_referensi_item
                    FROM tm_masuk_material_cutting_item_new a, tm_masuk_material_cutting_new b
                    WHERE a.id_document = b.id AND b.i_status IN ('1', '2', '3', '6') 
                )
            ORDER BY 2"
        );
    }

    /*----------  DETAIL DATA REFERENSI  ----------*/

    public function detail_referensi($id, $i_bagian)
    {
        $id = explode('|',$id)[0];
        // return $this->db->query("sSELECT a.*, bb.i_product_wip, bb.e_product_wipname, cc.e_color_name, b.i_material, b.e_material_name, c.e_satuan_name,
        // p.v_gelar, p.v_set, 
        // case when p.v_gelar is null or p.v_gelar = 0 then 0 else (floor(a.n_quantity * p.v_set / NULLIF(p.v_gelar,0) + 0.01)::int) / p.v_set::int end AS jumlah_gelar,
        // s.e_remark AS e_size_remark
        // FROM tm_stb_material_cutting_item a
        // LEFT JOIN tr_material b ON (a.id_material = b.id) 
        // LEFT JOIN tr_satuan c ON (
        //     c.i_satuan_code = b.i_satuan_code 
        //     AND b.id_company = c.id_company
        // )
        // LEFT JOIN tr_product_wip bb ON (a.id_product_wip = bb.id) 
        // LEFT JOIN tr_color cc ON (
        //     cc.i_color = bb.i_color 
        //     AND bb.id_company = cc.id_company
        // )
        // LEFT JOIN tr_polacutting_new p ON (
        //     p.id_product_wip = a.id_product_wip 
        //     AND a.id_material = p.id_material and p.f_marker_utama = true and p.v_gelar <> 0 
        // )
        // LEFT JOIN tr_size s ON s.id = bb.id_size
        // INNER JOIN tr_type_makloon q ON (q.id = ANY(p.id_type_makloon))
        // WHERE id_document = '$id' and (q.e_type_makloon_name ILIKE '%CUTTING%' or q.e_type_makloon_name ILIKE '%AUTO%')
        // /*AND id_document::varchar||a.id_product_wip::varchar||a.id_material::varchar NOT IN (
        //     SELECT id_document_referensi::varchar||id_product_wip::varchar||id_material::varchar 
        //     FROM tm_masuk_material_cutting_item a, tm_masuk_material_cutting b 
        //     WHERE a.id_document = b.id AND b.i_status IN ('1','2','3','6') AND id_document_referensi = '$id'
        // )*/
        // and a.id not in (select a.id_item_keluar FROM tm_masuk_material_cutting_item a, tm_masuk_material_cutting b 
        //     WHERE a.id_document = b.id AND b.i_status IN ('1','2','3','6') AND id_document_referensi = '$id' )
        // ORDER BY bb.i_product_wip, b.i_material");

        // return $this->db->query("
        //     SELECT a.*, bb.i_product_wip, bb.e_product_wipname, cc.e_color_name, b.i_material, b.e_material_name, c.e_satuan_name,
        //     p.v_gelar, p.v_set, case when p.v_gelar is null or p.v_gelar = 0 then 0 else (floor(a.n_quantity * p.v_set / NULLIF(p.v_gelar,0) + 0.01)::int) / p.v_set::int end AS jumlah_gelar,
        //     s.e_remark AS e_size_remark
        //     FROM tm_stb_material_cutting_item a
        //     inner JOIN tr_material b ON (a.id_material = b.id) 
        //     inner JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
        //     inner JOIN tr_product_wip bb ON (a.id_product_wip = bb.id) 
        //     inner JOIN tr_color cc ON (cc.i_color = bb.i_color AND bb.id_company = cc.id_company)
        //     LEFT JOIN (
        //         SELECT distinct a.id_product_wip, a.id_material, a.f_marker_utama, a.id_type_makloon, v_gelar, v_set
        //         FROM tr_polacutting_new a
        //         INNER JOIN tr_type_makloon b ON (b.id = ANY(a.id_type_makloon))
        //         WHERE cardinality(a.id_type_makloon) > 0
        //         AND (b.e_type_makloon_name ILIKE '%CUTTING%' or b.e_type_makloon_name ILIKE '%AUTO%') 
        //         AND a.v_bisbisan = '0' AND a.f_marker_utama = 't' and a.f_status = 't'  
        //     ) p ON (p.id_product_wip = a.id_product_wip AND a.id_material = p.id_material)
        //     inner JOIN tr_size s ON s.id = bb.id_size
        //     WHERE id_document = '$id'
        //     and a.id not in (select a.id_item_keluar FROM tm_masuk_material_cutting_item a, tm_masuk_material_cutting b 
        //         WHERE a.id_document = b.id AND b.i_status IN ('1','2','3','6') AND id_document_referensi = '$id' )
        //     ORDER BY a.id_product_wip , b.i_material
        // ");

        return $this->db->query(
            "SELECT c.id_product_wip, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_size_name, b.id_material, g.i_material, g.e_material_name, h.e_satuan_name, 
            b.v_gelar, b.v_set, a.id, round(sum((a.n_quantity * b.v_set)/b.v_gelar),2) AS n_quantity_product, a.n_quantity,
            a.n_quantity_hasil_gelar, a.n_quantity_gelaran
            FROM tm_stb_material_cutting_item_new a
            INNER JOIN tm_fccutting_material_new b ON (b.id = a.id_fccutting_material_new)
            INNER JOIN tm_fccutting_detail_new c ON (c.id = b.id_fccutting_detail)
            INNER JOIN tr_product_wip d ON (d.id = c.id_product_wip)
            INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
            LEFT JOIN tr_size f ON (f.id = d.id_size)
            INNER JOIN tr_material g ON (g.id = b.id_material)
            INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
            WHERE a.id_document = $id
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            ORDER BY a.id 
        ");        
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_material_cutting_new');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $i_document, $d_document, $i_bagian, $i_referensi, $e_remark)
    {
        $explode = explode('|',$i_referensi);
        $id_referensi = $explode[0];
        $id_company_referensi = $explode[1];
        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_document_referensi' => $id_referensi,
            'id_company_referensi' => $id_company_referensi,
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_masuk_material_cutting_new', $data);
    }

    public function simpandetail($id, $id_material, $id_product_wip, $n_quantity_kirim, $n_quantity_hasil_gelar, $n_quantity, $n_quantity_gelaran, $n_quantity_product, $v_gelar, $v_set, $e_remark_item, $id_item_keluar)
    {
        $data = array(
            'id_document' => $id,
            'id_document_referensi_item' => $id_item_keluar,
            'id_material' => $id_material,
            'id_product_wip' => $id_product_wip,
            'n_quantity_kirim' => $n_quantity_kirim,
            'n_quantity_hasil_gelar' => $n_quantity_hasil_gelar,
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity,
            'n_quantity_gelaran' => $n_quantity_gelaran,
            'v_gelar' => $v_gelar,
            'v_set' => $v_set,
            'e_remark' => $e_remark_item,
            'n_quantity_product' => $n_quantity_product
        );
        $this->db->insert('tm_masuk_material_cutting_item_new', $data);
    }

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit($id)
    {
        $sql = "SELECT a.*, c.id||'|'||c.id_company id_document_referensi, b.e_bagian_name, c.i_document||' - '||to_char(c.d_document, 'dd FMMonth yyyy') i_document_referensi, c.id_company as id_company_referensi, cc.name as e_company_name_referensi
            FROM tm_masuk_material_cutting_new a 
                INNER JOIN tr_bagian b ON (
                    b.i_bagian = a.i_bagian 
                    AND a.id_company = b.id_company
                )
            INNER JOIN tm_stb_material_cutting_new c ON (c.id = a.id_document_referensi)
            INNER JOIN public.company cc ON (cc.id = c.id_company)
            WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    public function dataedit_old($id)
    {
        $sql = "SELECT a.*, c.id||'|'||c.id_company id_document_referensi, b.e_bagian_name, c.i_document||' - '||to_char(c.d_document, 'dd FMMonth yyyy') i_document_referensi, c.id_company as id_company_referensi, cc.name as e_company_name_referensi
                FROM tm_masuk_material_cutting a 
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                INNER JOIN tm_stb_material_cutting c ON (c.id = a.id_document_referensi)
                INNER JOIN public.company cc ON (cc.id = c.id_company)
                WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        $sql = "SELECT a.id, a.id_product_wip, b.i_product_wip, b.e_product_wipname, c.e_color_name,
        d.e_size_name, e.i_material, e.e_material_name, f.e_satuan_name, round(a.n_quantity_product,2) AS n_quantity_product,
        a.n_quantity_kirim, a.n_quantity_hasil_gelar,  a.n_quantity_sisa, a.n_quantity,
        a.n_quantity_gelaran, a.e_remark, a.v_gelar, a.v_set
        FROM tm_masuk_material_cutting_item_new a
        INNER JOIN tr_product_wip b ON a.id_product_wip = b.id
        INNER JOIN tr_color c ON (b.i_color = c.i_color AND b.id_company = c.id_company)
        INNER JOIN tr_size d ON b.id_size = d.id
        INNER JOIN tr_material e ON a.id_material = e.id
        INNER JOIN tr_satuan f ON (e.i_satuan_code = f.i_satuan_code AND e.id_company = f.id_company)
        WHERE a.id_document = $id";

        return $this->db->query($sql);
    }

    public function dataeditdetail_old($id)
    {
        $sql = "SELECT a.*, bb.i_product_wip, bb.e_product_wipname, cc.e_color_name, b.i_material, b.e_material_name, c.e_satuan_name, d.n_quantity n_quantity_reff, d.n_quantity_sisa n_quantity_reff_sisa, s.e_remark AS e_size_remark 
        FROM tm_masuk_material_cutting_item a 
        INNER JOIN tr_material b ON (b.id = a.id_material)
        INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
        inner join tm_stb_material_cutting_item d on (a.id_item_keluar = d.id)
        INNER JOIN tr_product_wip bb ON (a.id_product_wip = bb.id) 
        INNER JOIN tr_color cc ON (cc.i_color = bb.i_color AND bb.id_company = cc.id_company)
        LEFT JOIN tr_size s ON s.id = bb.id_size
        WHERE a.id_document = '$id'
        ORDER BY a.id";

        return $this->db->query($sql);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $e_remark)
    {
        $data = array(
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_material_cutting_new', $data);
    }

    public function updatedetail($id_item, $n_quantity, $n_quantity_gelaran, $e_remark_item)
    {
        $data = array(
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity,
            'n_quantity_gelaran' => $n_quantity_gelaran,
            'e_remark' => $e_remark_item,
        );
        $this->db->where('id', $id_item);
        $this->db->update('tm_masuk_material_cutting_item_new', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_masuk_material_cutting_item_new');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_masuk_material_cutting_new a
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_masuk_material_cutting_new');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_material_cutting_new', $data);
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
        $this->db->update('tm_masuk_material_cutting', $data);
    } */

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {
        /*----------  Cek ada data atau tidak  ----------*/
        $query = $this->db->query("SELECT b.id_document_referensi_item, id_document_referensi, id_product_wip, id_material, n_quantity
            FROM tm_masuk_material_cutting_new a, tm_masuk_material_cutting_item_new b 
            WHERE a.id = b.id_document AND a.id = $id");

        /*----------  Jika Data Ada  ----------*/
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Hitung Quantity Product Berdasarkan Quantity Terima (n_quantity)  ----------*/
                $qty_terima = $this->db->query("SELECT sum((n_quantity * v_set) / v_gelar) AS n_quantity_product FROM tm_masuk_material_cutting_item_new
                                                WHERE id_document_referensi_item = $key->id_document_referensi_item")->row()->n_quantity_product;

                /*----------  Update Quantity Product Sesuai Dengan Quantity Terima  ----------*/
                $this->db->query("UPDATE tm_masuk_material_cutting_item_new
                                    SET n_quantity_product = $qty_terima
                                    WHERE id_document_referensi_item = $key->id_document_referensi_item
                                ", FALSE);

                /*----------  Cek Sisa Di Item Tidak Kurang Dari Pemenuhan  ----------*/
                $ceksisa1 = $this->db->query("SELECT n_quantity_sisa
                    FROM tm_stb_material_cutting_item_new
                    WHERE id_document = $key->id_document_referensi
                        AND id = $key->id_document_referensi_item
                ", FALSE);

                if ($ceksisa1->num_rows() > 0) {

                    /*----------  Update Sisa Di Packing  ----------*/
                    $this->db->query("UPDATE tm_stb_material_cutting_item_new
                        SET 
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE 
                            id_document = $key->id_document_referensi
                            AND id = $key->id_document_referensi_item
                    ", FALSE);

                } else {
                    return "gagal";
                }
            }
        } else {
            return "gagal";
        }
    }

    public function running_number($tgl, $i_bagian) {        
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_masuk_material_cutting_new');
        return $running_number->generate();
    }
}
/* End of file Mmaster.php */