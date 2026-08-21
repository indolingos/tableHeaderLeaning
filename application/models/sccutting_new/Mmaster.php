<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;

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

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
        WITH CTE AS (
            SELECT DISTINCT a.id AS NO, 'new' AS jenis_dokumen, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.e_remark, concat(c.short, ' - ', c.name) as e_company_name, to_char(coalesce(a.d_update,a.d_entry),'YYYY-MM-DD HH24:MI') AS d_entry, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name, k.id_closing,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto,
                a.id_company
            FROM tm_schedule_cutting_new a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            INNER JOIN tm_schedule_cutting_item_new x ON a.id = x.id_document
            INNER JOIN public.company c on c.id = x.id_company_referensi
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
            /*WHERE a.i_status <> '5'
            AND a.id_company = '$this->id_company' $and 
            AND a.i_bagian IN (
                SELECT i_bagian FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                AND id_company = '$this->id_company'
                AND username = '$this->username'
            )*/
            WHERE a.i_status <> '5'
            $and 
            AND (a.id_company = '$this->id_company' 
                AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover
                    WHERE i_departement = '$this->i_departement'
                    AND id_company = '$this->id_company'
                    AND username = '$this->username'
                )
            ) OR (x.id_company_referensi = '$this->id_company' $and)

            UNION ALL

            SELECT DISTINCT a.id AS NO, 'old' AS jenis_dokumen, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.e_remark, /* concat(c.short, ' - ', c.name) */ '' as e_company_name, to_char(coalesce(a.d_update,a.d_entry),'YYYY-MM-DD HH24:MI') AS d_entry, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name, k.id_closing,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto,
                a.id_company
            FROM
                tm_schedule_cutting a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            INNER JOIN public.company c on c.id = a.id_company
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
            WHERE a.i_status <> '5' AND a.id_company = '$this->id_company' $and 
            AND a.i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY id ASC
        )
        SELECT NO, jenis_dokumen, id, i_document, d_document, e_remark, e_company_name, d_entry, e_status_name, label_color, 
            i_status, i_level, e_level_name, id_closing, i_menu,  folder, dfrom, dto, id_company
        FROM CTE 
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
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
            $id         = $data['id'];
            $i_status   = trim($data['i_status']);
            $i_level    = trim($data['i_level']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $id_company = $data['id_company'];
            $d_document = $data['d_document'];
            $jenis_dokumen = $data['jenis_dokumen'];
            $id_closing        = $data['id_closing'];

            $data       = '';

            if (check_role($i_menu, 2)) {
                if ($jenis_dokumen == 'new') {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                } else {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view_old/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                }
            }
            if ($this->id_company == $id_company && $id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') && ($jenis_dokumen == 'new')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }

                if (formatYMD($d_document) < '2025-02-01') {
                    return $data;
                }

                if (check_role($i_menu, 7) && $i_status == '2' && $jenis_dokumen == 'new') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }

                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Schedule Cutting' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                }
            }

            return $data;
        });


        $datatables->hide('id');
        $datatables->hide('jenis_dokumen');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_status');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_company');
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

    public function runningnumber($thbl, $ibagian)
    {
        $kode = 'SCC';
        $query  = $this->db->query("SELECT                
                MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS max
            FROM
                tm_schedule_cutting_new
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

    /*----------  CEK NO DOKUMEN  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_schedule_cutting_new');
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
        $this->db->from('tm_schedule_cutting_new');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $i_document, $d_document, $i_bagian, $e_remark)
    {
        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_schedule_cutting_new', $data);
    }

    public function simpandetail($id, $id_company_referensi, $id_masuk_material_cutting_item, $id_product_wip, $id_material, $n_quantity_terima, $n_quantity_gelar_terima, $n_quantity_schedule, $n_quantity_gelaran_schedule, $d_schedule, $jam, $n_quantity_product, $v_set, $v_gelar, $e_remark_item)
    {

        $d_schedule = date('Y-m-d H:i:s', strtotime($d_schedule . ' ' . $jam));

        $data = array(
            'id_document' => $id,
            'id_company_referensi' => $id_company_referensi,
            'id_masuk_material_cutting_item' => $id_masuk_material_cutting_item,
            'id_product_wip' => $id_product_wip,
            'id_material' => $id_material,
            'n_quantity_terima' => $n_quantity_terima,
            'n_quantity_gelar_terima' => $n_quantity_gelar_terima,
            'n_quantity_schedule' => $n_quantity_schedule,
            'n_quantity_sisa_schedule' => $n_quantity_schedule,
            'n_quantity_gelaran_schedule' => $n_quantity_gelaran_schedule,
            'd_schedule' => $d_schedule,
            'n_quantity_product' => $n_quantity_product,
            'v_set' => $v_set,
            'v_gelar' => $v_gelar,
            'e_remark' => $e_remark_item
        );
        $this->db->insert('tm_schedule_cutting_item_new', $data);
    }


    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit($id)
    {
        $sql = "SELECT a.*, b.e_bagian_name, to_char(a.d_document, 'dd-mm-yyyy') AS date_document
        FROM tm_schedule_cutting_new a
        LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
        WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    public function dataedit_old($id)
    {
        $sql = "SELECT a.*, b.e_bagian_name, to_char(a.d_document, 'dd-mm-yyyy') AS date_document
        FROM tm_schedule_cutting a
        LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
        WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        $sql = "SELECT a.id, b.short AS company, c.i_product_wip, c.e_product_wipname, d.e_color_name, e.e_size_name,
        a.n_quantity_product, f.i_material, f.e_material_name, g.e_satuan_name, a.n_quantity_terima,
        a.n_quantity_gelar_terima, a.n_quantity_schedule, a.n_quantity_gelaran_schedule, a.v_gelar, a.v_set,
        TO_CHAR(a.d_schedule, 'DD-MM-YYYY') AS tgl_schedule, TO_CHAR(a.d_schedule, 'HH24:MI') AS jam_schedule,
        a.e_remark AS e_remark_item
        FROM tm_schedule_cutting_item_new a
        INNER JOIN public.company b ON a.id_company_referensi = b.id
        INNER JOIN tr_product_wip c ON a.id_product_wip = c.id 
        INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
        LEFT JOIN tr_size e ON c.id_size = e.id 
        INNER JOIN tr_material f ON a.id_material = f.id
        INNER JOIN tr_satuan g ON (f.i_satuan_code = g.i_satuan_code AND f.id_company = g.id_company)
        INNER JOIN tm_schedule_cutting_new h ON h.id = a.id_document
        WHERE a.id_document = '$id'
        AND (h.id_company = '$this->id_company' OR a.id_company_referensi = '$this->id_company')";

        return $this->db->query($sql);
    }

    public function dataeditdetail_old($id)
    {
        $sql = "SELECT a.*, 0 AS n_stock,
        b.i_product_wip, b.e_product_wipname, bb.e_color_name, s.e_remark AS e_size_remark,
        c.i_material, c.e_material_name, cc.e_satuan_name,
        d.e_pic_name e_pic_name_cutting, e.e_pic_name e_pic_name_gelar, co.name,to_char(a.jam, 'HH24:MI') as jam , to_char(a.jam_realisasi, 'HH24:MI') as jam_realisasi , a.d_schedule_realisasi
        FROM tm_schedule_cutting_item a
        LEFT JOIN tr_material c ON (c.id = a.id_material)
        LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
        LEFT JOIN tr_product_wip b ON (b.id = a.id_product_wip)
        LEFT JOIN tr_color bb ON (bb.i_color = b.i_color AND b.id_company = bb.id_company)
        LEFT JOIN tr_pic d ON (d.id = a.id_pic_cutting)
        LEFT JOIN tr_pic e ON (e.id = a.id_pic_gelar)
        LEFT JOIN public.company co ON (co.id = a.id_company_referensi)
        LEFT JOIN tr_size s ON s.id = b.id_size
        WHERE id_document = '$id'
        ORDER BY a.id, c.i_material,c.id";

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
        $this->db->update('tm_schedule_cutting_new', $data);
    }

    public function updatedetail($id_schedule_item, $d_schedule, $jam, $n_quantity_schedule, $n_quantity_gelaran_schedule, $e_remark_item)
    {
        $d_schedule = date('Y-m-d H:i:s', strtotime($d_schedule . ' ' . $jam));

        $data = array(
            'n_quantity_schedule' => $n_quantity_schedule,
            'n_quantity_sisa_schedule' => $n_quantity_schedule,
            'n_quantity_gelaran_schedule' => $n_quantity_gelaran_schedule,
            'd_schedule' => $d_schedule,
            'e_remark' => $e_remark_item,
        );
        $this->db->where('id', $id_schedule_item);
        $this->db->update('tm_schedule_cutting_item_new', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_schedule_cutting_new a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_schedule_cutting_new');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_schedule_cutting_new', $data);
    }

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {

        /*----------  Cek ada data atau tidak  ----------*/
        $query = $this->db->query("
            SELECT id, id_masuk_material_cutting_item, n_quantity_schedule, n_quantity_product
            FROM tm_schedule_cutting_item_new
            WHERE id_document = $id
        ", FALSE);

        /*----------  Jika Data Ada  ----------*/
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Hitung Quantity Product Berdasarkan Quantity Schedule  ----------*/
                $qty_schedule = $this->db->query("
                    SELECT sum((n_quantity_schedule * v_set) / v_gelar) AS n_quantity_product
                    FROM tm_schedule_cutting_item_new
                    WHERE id = $key->id
                ")->row()->n_quantity_product;

                /**--------- Update Quantity Product Sesuai Dengan Quantity Schedule ------------ */
                $this->db->query("
                    UPDATE tm_schedule_cutting_item_new
                    SET n_quantity_product = $qty_schedule
                    WHERE id = $key->id
                ", FALSE);

                /* Update Quantity Sisa Dari Tabel Referensi (tm_masuk_material_cutting_item_new)
                $this->db->query("
                    UPDATE tm_masuk_material_cutting_item_new
                    SET n_quantity_sisa = n_quantity_sisa - $key->n_quantity_schedule
                    WHERE id = $key->id_masuk_material_cutting_item
                ", FALSE);*/
            }
        } else {
            return "gagal";
        }
    }

    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/

    function data_penerimaan($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND b.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "WITH cte AS (
                    SELECT a.id, g.id AS id_company_referensi, upper(g.short) AS company, -- COMPANY
                    a.id_product_wip, c.i_product_wip, c.e_product_wipname, -- PRODUCT WIP
                    e.e_color_name, s.e_size_name, -- COLOR DAN SIZE
                    round(a.n_quantity_product,2) AS n_quantity_product,
                    a.id_material, d.i_material, d.e_material_name, -- MATERIAL
                    f.e_satuan_name, a.e_remark,
                    a.v_set, a.v_gelar,
                    SUM(a.n_quantity - COALESCE(x.n_quantity_schedule, 0)) AS n_quantity_sisa,
                    SUM(a.n_quantity_gelaran - COALESCE(x.n_quantity_gelaran_schedule, 0)) AS gelaran_sisa,
                    to_char(b.d_approve, 'DD-MM-YYYY') AS tgl_terima,
                    ROW_NUMBER() OVER (ORDER BY a.id) AS i
                    FROM tm_masuk_material_cutting_item_new a
                    INNER JOIN tm_masuk_material_cutting_new b ON (b.id = a.id_document)
                    INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
                    INNER JOIN tr_material d ON (d.id = a.id_material)
                    INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
                    INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
                    INNER JOIN public.company g on (b.id_company_referensi = g.id)
                    LEFT JOIN tr_size s ON s.id = c.id_size
                    LEFT JOIN (
                        SELECT x.id_masuk_material_cutting_item,
                        sum(x.n_quantity_schedule) AS n_quantity_schedule,
                        sum(x.n_quantity_gelaran_schedule) AS n_quantity_gelaran_schedule
                        FROM tm_schedule_cutting_item_new x
                        INNER JOIN tm_schedule_cutting_new y ON x.id_document = y.id
                        WHERE y.i_status IN ('1', '2', '3', '6')
                        GROUP BY 1
                    ) x ON (a.id = x.id_masuk_material_cutting_item)
                    WHERE b.i_status = '6' $and
                    AND b.id_company = '$this->id_company'
                    GROUP BY 1,2,3,4,5,6,7,8,11,12,13,19, b.d_approve, b.d_update, b.d_entry
                    ORDER BY b.d_approve ASC, COALESCE(b.d_update, b.d_entry) ASC
                ) SELECT a.id, a.id_company_referensi, a.company, -- COMPANY
                a.id_product_wip, a.i_product_wip, a.e_product_wipname, -- PRODUCT WIP
                a.e_color_name, a.e_size_name, -- COLOR DAN SIZE
                round(SUM((a.n_quantity_sisa * a.v_set) / a.v_gelar),2) AS n_quantity_product,
                a.id_material, a.i_material, a.e_material_name, -- MATERIAL
                a.e_satuan_name,  a.v_gelar, a.n_quantity_sisa AS n_quantity, a.gelaran_sisa AS n_quantity_gelaran, -- SISA
                a.tgl_terima, a.e_remark, a.v_set,
                a.i, (select count(i) as jumlah from CTE) As jumlah
                FROM cte a
                WHERE (a.id NOT IN (
                    SELECT id_masuk_material_cutting_item FROM tm_schedule_cutting_item_new a
                    INNER JOIN tm_schedule_cutting_new b ON a.id_document = b.id
                    WHERE b.i_status IN ('1', '2', '3', '6') 
                ) OR n_quantity_sisa > 0)
                GROUP BY 1,2,3,4,5,6,7,8,10,11,12,13,14,15,16,17,18,19,20";

        $datatables->query($sql);

        $datatables->add('action', function ($data) {
            $i              = $data["i"];
            $jumlah         = $data["jumlah"];
            $id             = $data['id'];
            $id_material    = $data['id_material'];
            $id_product_wip = $data['id_product_wip'];
            $data   = '';
            $data .= "<label class='custom-control custom-checkbox'> 
                <input type='checkbox' id='chk$i' name='chk$i' class='custom-control-input'>
                <span class='custom-control-indicator'></span>
                <span class='custom-control-description'></span>
                <input id='id_material$i' name='id_material$i' value='$id_material' type='hidden'>
                <input id='id_product_wip$i' name='id_product_wip$i' value='$id_product_wip' type='hidden'>
                <input id='id$i' name='id$i' value='$id' type='hidden'>
                <input id='jumlah' name='jumlah' value='$jumlah' type='hidden'>";
            return $data;
        });

        $datatables->hide('id_company_referensi');
        $datatables->hide('n_quantity_gelaran');
        $datatables->hide('i');
        $datatables->hide('v_set');
        $datatables->hide('jumlah');
        $datatables->hide('id_material');
        $datatables->hide('id_product_wip');
        return $datatables->generate();
    }

    public function dataeditdetail_penerimaan($id)
    {
        $sql = "WITH cte AS (
            SELECT a.id, g.id AS id_company_referensi, upper(g.short) AS company, -- COMPANY
            a.id_product_wip, c.i_product_wip, c.e_product_wipname, -- PRODUCT WIP
            e.e_color_name, s.e_size_name, -- COLOR DAN SIZE
            round(a.n_quantity_product,2) AS n_quantity_product,
            a.id_material, d.i_material, d.e_material_name, -- MATERIAL
            f.e_satuan_name, a.e_remark,
            a.v_set, a.v_gelar,
            SUM(a.n_quantity - COALESCE(x.n_quantity_schedule, 0)) AS n_quantity_sisa,
            SUM(a.n_quantity_gelaran - COALESCE(x.n_quantity_gelaran_schedule, 0)) AS gelaran_sisa,
            to_char(b.d_approve, 'DD-MM-YYYY') AS tgl_terima,
            ROW_NUMBER() OVER (ORDER BY a.id) AS i
            FROM tm_masuk_material_cutting_item_new a
            INNER JOIN tm_masuk_material_cutting_new b ON (b.id = a.id_document)
            INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
            INNER JOIN tr_material d ON (d.id = a.id_material)
            INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
            INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
            INNER JOIN public.company g on (b.id_company_referensi = g.id)
            LEFT JOIN tr_size s ON s.id = c.id_size
            LEFT JOIN (
                SELECT x.id_masuk_material_cutting_item,
                sum(x.n_quantity_schedule) AS n_quantity_schedule,
                sum(x.n_quantity_gelaran_schedule) AS n_quantity_gelaran_schedule
                FROM tm_schedule_cutting_item_new x
                INNER JOIN tm_schedule_cutting_new y ON x.id_document = y.id
                WHERE y.i_status IN ('1', '2', '3', '6')
                GROUP BY 1
            ) x ON (a.id = x.id_masuk_material_cutting_item)
            WHERE a.id IN ($id)
            GROUP BY 1,2,3,4,5,6,7,8,11,12,13,19, b.d_approve, b.d_update, b.d_entry
            ORDER BY b.d_approve ASC, COALESCE(b.d_update, b.d_entry) ASC
        ) SELECT a.id, a.id_company_referensi, a.company, -- COMPANY
        a.id_product_wip, a.i_product_wip, a.e_product_wipname, -- PRODUCT WIP
        a.e_color_name, a.e_size_name, -- COLOR DAN SIZE
        round(SUM((a.n_quantity_sisa * a.v_set) / a.v_gelar),2) AS n_quantity_product,
        a.id_material, a.i_material, a.e_material_name, -- MATERIAL
        a.e_satuan_name, a.n_quantity_sisa AS n_quantity, a.gelaran_sisa AS n_quantity_gelaran, -- SISA
        a.e_remark, a.v_set, a.v_gelar, a.tgl_terima,
        a.i, (select count(i) as jumlah from CTE) As jumlah
        FROM cte a
        WHERE (a.id NOT IN (
            SELECT id_masuk_material_cutting_item FROM tm_schedule_cutting_item_new a
            INNER JOIN tm_schedule_cutting_new b ON a.id_document = b.id
            WHERE b.i_status IN ('1', '2', '3', '6') 
        ) OR n_quantity_sisa > 0)
        GROUP BY 1,2,3,4,5,6,7,8,10,11,12,13,14,15,16,17,18,19,20";

        return $this->db->query($sql);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */