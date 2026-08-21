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
            SELECT DISTINCT 0 AS NO, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.e_remark, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto,
                a.id_company
            FROM tm_cutting_retur a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
            INNER JOIN tm_cutting_retur_item x ON a.id = x.id_document
            WHERE a.i_status <> '5'
            AND a.id_company = '$this->id_company' $and 
            AND a.i_bagian IN (
                SELECT i_bagian FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                AND id_company = '$this->id_company'
                AND username = '$this->username'
            )
            ORDER BY a.id ASC
        )
        SELECT 
            NO, id, i_document, d_document, e_remark, e_status_name, label_color, i_status, i_level, e_level_name,
            i_menu, folder, dfrom, dto, id_company
        FROM CTE 
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id ASC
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
            $data       = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if ($this->id_company == $id_company) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1) ) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }

                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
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
        $datatables->hide('id_company');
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
        $kode = 'STBR';
        $query  = $this->db->query("SELECT                
                MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS max
            FROM
                tm_cutting_retur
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
        $this->db->from('tm_cutting_retur');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_cutting_retur');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/

    public function simpan($id, $i_document, $d_document, $i_bagian, $id_company_tujuan, $i_bagian_tujuan, $e_remark)
    {
        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_company_tujuan' => $id_company_tujuan,
            'i_bagian_tujuan' => $i_bagian_tujuan,
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_cutting_retur', $data);
    }

    public function simpandetail($id, $id_masuk_material_cutting_item, $id_product_wip, $id_material, $n_quantity_retur, $n_quantity_gelaran_retur, $n_quantity_product, $v_gelar, $v_set, $e_remark_item){
        

        $data = array(
            'id_document' => $id,
            'id_masuk_material_cutting_item' => $id_masuk_material_cutting_item,
            'id_product_wip' => $id_product_wip,
            'id_material' => $id_material,
            'n_quantity_retur' => $n_quantity_retur,
            'n_quantity_sisa_retur' => $n_quantity_retur,
            'n_quantity_gelaran_retur' => $n_quantity_gelaran_retur,
            'n_quantity_product' => $n_quantity_product,
            'v_set' => $v_set,
            'v_gelar' => $v_gelar,
            'e_remark' => $e_remark_item
        );
        $this->db->insert('tm_cutting_retur_item', $data);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $d_document, $e_remark)
    {
        $data = array(
            'd_document' => $d_document,
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_cutting_retur', $data);
    }

    public function updatedetail($id_item, $n_quantity_retur, $n_quantity_gelaran_retur, $e_remark_item)
    {

        $data = array(
            'n_quantity_retur' => $n_quantity_retur,
            'n_quantity_sisa_retur' => $n_quantity_retur,
            'n_quantity_gelaran_retur' => $n_quantity_gelaran_retur,
            'e_remark' => $e_remark_item
        );
        $this->db->where('id', $id_item);
        $this->db->update('tm_cutting_retur_item', $data);
    }

    
    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditheader($id)
    {
        $sql = "SELECT a.id, b.e_bagian_name, a.i_document, a.d_document,  a.i_status,
        d.name AS company_name, c.e_bagian_name AS bagian_tujuan, a.e_remark
        FROM tm_cutting_retur a
        INNER JOIN tr_bagian b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company)
        INNER JOIN tr_bagian c ON (a.i_bagian_tujuan = c.i_bagian AND a.id_company_tujuan = c.id_company)
        INNER JOIN public.company d ON a.id_company_tujuan = d.id
        WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        $sql = "WITH cte AS (
                    SELECT a.id, c.short AS company, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_size_name,
                    a.n_quantity_product, g.i_material, g.e_material_name, h.e_satuan_name, a.v_gelar, a.v_set,
                    x.n_quantity_retur AS qty_retur_lain, -- QTY RETUR DOKUMEN LAIN SELAIN ID SAAT INI
                    x.n_quantity_gelaran_retur AS gelaran_retur_lain, -- GELARAN RETUR DOKUMEN LAIN SELAIN ID SAAT INI
                    a.n_quantity_retur, a.n_quantity_gelaran_retur, -- QUANTITY DAN GELARAN RETUR ID SAAT INI
                    i.n_quantity AS n_quantity_kirim, i.n_quantity_gelaran AS n_quantity_gelaran_kirim, -- QUANTITY DAN GELARAN KIRIM
                    COALESCE(k.n_quantity_realisasi,0) AS n_quantity_realisasi, COALESCE(k.n_quantity_gelaran_realisasi,0) AS n_quantity_gelaran_realisasi, -- QUANTITY DAN GELARAN REALISASI
                    a.e_remark
                    FROM tm_cutting_retur_item a
                    INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                    INNER JOIN public.company c ON b.id_company_tujuan = c.id
                    INNER JOIN tr_product_wip d ON a.id_product_wip = d.id
                    INNER JOIN tr_color e ON d.i_color = e.i_color AND d.id_company = e.id_company
                    INNER JOIN tr_size f ON d.id_size = f.id
                    INNER JOIN tr_material g ON a.id_material = g.id
                    INNER JOIN tr_satuan h ON (g.i_satuan_code = h.i_satuan_code AND g.id_company = h.id_company)
                    LEFT JOIN tm_masuk_material_cutting_item_new i ON a.id_masuk_material_cutting_item = i.id
                    LEFT JOIN tm_schedule_cutting_item_new j ON i.id = j.id_masuk_material_cutting_item
                    LEFT JOIN (
                        SELECT a.id_schedule_cutting_item,
                        sum(a.n_quantity_realisasi) AS n_quantity_realisasi,
                        sum(a.n_quantity_gelaran_realisasi) AS n_quantity_gelaran_realisasi
                        FROM tm_realisasi_cutting_item a
                        INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
                        WHERE b.i_status IN ('1', '2', '3', '6')
                        GROUP BY 1
                    ) k ON j.id = k.id_schedule_cutting_item
                    LEFT JOIN (
                        SELECT
                            a.id_masuk_material_cutting_item, 
                            sum(n_quantity_retur) AS n_quantity_retur,
                            sum(n_quantity_gelaran_retur) AS n_quantity_gelaran_retur
                        FROM tm_cutting_retur_item a 
                        INNER JOIN tm_cutting_retur b ON a.id_document = b.id 
                        WHERE b.i_status IN ('1', '2', '3', '6')
                        AND b.id <> $id
                        GROUP BY 1
                    ) x ON (x.id_masuk_material_cutting_item = a.id_masuk_material_cutting_item)
                    WHERE b.id = $id
                ) SELECT id, company, i_product_wip, e_product_wipname, e_color_name, e_size_name, n_quantity_product,
                i_material, e_material_name, e_satuan_name, v_gelar, v_set,
                sum(n_quantity_kirim - COALESCE(qty_retur_lain, 0) - n_quantity_realisasi) AS qty_bisa_retur,
                sum(n_quantity_gelaran_kirim - COALESCE(gelaran_retur_lain, 0) - n_quantity_gelaran_realisasi) AS gelaran_bisa_retur,
                n_quantity_retur, n_quantity_gelaran_retur, e_remark
                FROM cte
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,15,16,17";

        return $this->db->query($sql);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_cutting_retur a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_cutting_retur');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_cutting_retur', $data);
    }

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {

        /*----------  Cek ada data atau tidak  ----------*/
        $query = $this->db->query("
            SELECT id, id_masuk_material_cutting_item, n_quantity_retur, n_quantity_product
            FROM tm_cutting_retur_item
            WHERE id_document = $id
        ", FALSE);

        /*----------  Jika Data Ada  ----------*/
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Hitung Quantity Product Berdasarkan Quantity Retur  ----------*/
                $qty_retur = $this->db->query("
                    SELECT sum((n_quantity_retur * v_set) / v_gelar) AS n_quantity_product
                    FROM tm_cutting_retur_item
                    WHERE id = $key->id
                ")->row()->n_quantity_product;

                /**--------- Update Quantity Product Sesuai Dengan Quantity Retur ------------ */
                $this->db->query("
                    UPDATE tm_cutting_retur_item
                    SET n_quantity_product = $qty_retur
                    WHERE id = $key->id
                ", FALSE);
            }
        } else {
            return "gagal";
        }
    }

    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/

    function list_data_retur($i_menu, $folder, $dfrom, $dto)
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
                    SELECT a.id,
                    b.id_company_referensi, e.short AS company_name, d.i_bagian AS i_pengirim, d.e_bagian_name AS pengirim, -- COMPANY DAN BAGIAN PENGIRIM
                    a.id_product_wip, f.i_product_wip, f.e_product_wipname, g.e_color_name, h.e_size_name, round(a.n_quantity_product,2) AS n_quantity_product, -- PRODUCT, WARNA, SIZE DAN QTY PRODUCT
                    a.id_material, i.i_material, i.e_material_name, j.e_satuan_name, -- MATERIAL DAN SATUAN
                    a.v_set, a.v_gelar, -- V SET DAN V GELAR
                    a.n_quantity - sum(COALESCE(l.n_quantity_realisasi, 0) + COALESCE(m.n_quantity_retur,0)) AS qty_retur, -- QTY YANG BISA DI RETUR
                    a.n_quantity_gelaran - SUM(COALESCE(l.n_quantity_gelaran_realisasi, 0) + COALESCE(m.n_quantity_gelaran_retur, 0)) AS gelaran_retur, -- GELARAN RETUR
                    a.e_remark, b.d_document
                    FROM tm_masuk_material_cutting_item_new a
                    INNER JOIN tm_masuk_material_cutting_new b ON a.id_document = b.id
                    INNER JOIN tm_stb_material_cutting_new c ON b.id_document_referensi = c.id
                    INNER JOIN tr_bagian d ON c.i_bagian = d.i_bagian AND c.id_company = d.id_company 
                    INNER JOIN public.company e ON c.id_company = e.id
                    INNER JOIN tr_product_wip f ON a.id_product_wip = f.id
                    INNER JOIN tr_color g ON (f.i_color = g.i_color AND f.id_company = g.id_company)
                    LEFT JOIN tr_size h ON f.id_size = h.id
                    INNER JOIN tr_material i ON a.id_material = i.id
                    INNER JOIN tr_satuan j ON (i.i_satuan_code = j.i_satuan_code AND i.id_company = j.id_company)
                    LEFT JOIN tm_schedule_cutting_item_new k ON a.id = k.id_masuk_material_cutting_item
                    LEFT JOIN (
                        SELECT a.* FROM tm_realisasi_cutting_item a 
                        INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
                        WHERE b.i_status IN ('1', '2', '3', '6')
                    ) l ON l.id_schedule_cutting_item = k.id
                    LEFT JOIN (
                        SELECT a.* FROM tm_cutting_retur_item a 
                        INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                        WHERE b.i_status IN ('1', '2', '3', '6')
                    ) m ON a.id = m.id_masuk_material_cutting_item
                    WHERE b.i_status = '6'
                    AND b.id_company = '$this->id_company'
                    $and
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,13,14,15,20,21
                ), fix_data AS (
                    SELECT *, ROW_NUMBER() OVER (ORDER BY id) AS i FROM cte
                    WHERE qty_retur > 0
                ) SELECT id,
                id_company_referensi, company_name, i_pengirim, pengirim,
                id_product_wip, i_product_wip, e_product_wipname, e_color_name, e_size_name, n_quantity_product,
                id_material, i_material, e_material_name, e_satuan_name,
                v_set, v_gelar, qty_retur, gelaran_retur,
                d_document, e_remark, i,
                (select count(i) as jumlah from fix_data) As jumlah
                FROM fix_data a
                WHERE (a.id NOT IN (
                    SELECT id_masuk_material_cutting_item FROM tm_cutting_retur_item a
                    INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                    WHERE b.i_status IN ('1', '2', '3', '6') 
                ) OR qty_retur > 0)";

        $datatables->query($sql);

        $datatables->add('action', function ($data) {
            $i              = $data["i"];
            $jumlah         = $data["jumlah"];
            $id             = $data['id'];
            $id_material    = $data['id_material'];
            $id_product_wip = $data['id_product_wip'];
            $id_company_referensi = $data['id_company_referensi'];
            $i_pengirim = $data['i_pengirim'];

            $data   = '';
            $data .= "<label class='custom-control custom-checkbox'> 
                <input type='checkbox' id='chk$i' name='chk$i' class='custom-control-input'>
                <span class='custom-control-indicator'></span>
                <span class='custom-control-description'></span>
                <input id='id$i' name='id$i' value='$id' type='hidden'>
                <input id='id_material$i' name='id_material$i' value='$id_material' type='hidden'>
                <input id='id_product_wip$i' name='id_product_wip$i' value='$id_product_wip' type='hidden'>
                <input id='id_company_referensi$i' name='id_company_referensi$i' value='$id_company_referensi' type='hidden'>
                <input id='i_pengirim$i' name='i_pengirim$i' value='$i_pengirim' type='hidden'>
                <input id='jumlah' name='jumlah' value='$jumlah' type='hidden'>";
            return $data;
        });
        
        $datatables->hide('id_company_referensi');
        $datatables->hide('i_pengirim');
        $datatables->hide('gelaran_retur');
        $datatables->hide('i');
        $datatables->hide('v_set');
        $datatables->hide('jumlah');
        $datatables->hide('id_material');
        $datatables->hide('id_product_wip');
        return $datatables->generate();
    }

    public function datadetail_create($id)
    {
        $sql = "WITH cte AS (
            SELECT a.id,
            b.id_company_referensi, e.short AS company_name, d.i_bagian AS i_pengirim, d.e_bagian_name AS pengirim, -- COMPANY DAN BAGIAN PENGIRIM
            a.id_product_wip, f.i_product_wip, f.e_product_wipname, g.e_color_name, h.e_size_name, round(a.n_quantity_product,2) AS n_quantity_product, -- PRODUCT, WARNA, SIZE DAN QTY PRODUCT
            a.id_material, i.i_material, i.e_material_name, j.e_satuan_name, -- MATERIAL DAN SATUAN
            a.v_set, a.v_gelar, -- V SET DAN V GELAR
            a.n_quantity - sum(COALESCE(l.n_quantity_realisasi, 0) + COALESCE(m.n_quantity_retur,0)) AS qty_retur, -- QTY YANG BISA DI RETUR
            a.n_quantity_gelaran - SUM(COALESCE(l.n_quantity_gelaran_realisasi, 0) + COALESCE(m.n_quantity_gelaran_retur, 0)) AS gelaran_retur, -- GELARAN RETUR
            a.e_remark, b.d_document
            FROM tm_masuk_material_cutting_item_new a
            INNER JOIN tm_masuk_material_cutting_new b ON a.id_document = b.id
            INNER JOIN tm_stb_material_cutting_new c ON b.id_document_referensi = c.id
            INNER JOIN tr_bagian d ON c.i_bagian = d.i_bagian AND c.id_company = d.id_company 
            INNER JOIN public.company e ON c.id_company = e.id
            INNER JOIN tr_product_wip f ON a.id_product_wip = f.id
            INNER JOIN tr_color g ON (f.i_color = g.i_color AND f.id_company = g.id_company)
            LEFT JOIN tr_size h ON f.id_size = h.id
            INNER JOIN tr_material i ON a.id_material = i.id
            INNER JOIN tr_satuan j ON (i.i_satuan_code = j.i_satuan_code AND i.id_company = j.id_company)
            LEFT JOIN tm_schedule_cutting_item_new k ON a.id = k.id_masuk_material_cutting_item
            LEFT JOIN (
                SELECT a.* FROM tm_realisasi_cutting_item a 
                INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
                WHERE b.i_status IN ('1', '2', '3', '6')
            ) l ON l.id_schedule_cutting_item = k.id
            LEFT JOIN (
                SELECT a.* FROM tm_cutting_retur_item a 
                INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                WHERE b.i_status IN ('1', '2', '3', '6')
            ) m ON a.id = m.id_masuk_material_cutting_item
            WHERE a.id IN ($id)
            GROUP BY 1,2,3,4,5,6,7,8,9,10,13,14,15,20,21
        ), fix_data AS (
            SELECT *, ROW_NUMBER() OVER (ORDER BY id) AS i FROM cte
            WHERE qty_retur > 0
        ) SELECT id,
        id_company_referensi, company_name, i_pengirim, pengirim,
        id_product_wip, i_product_wip, e_product_wipname, e_color_name, e_size_name, n_quantity_product,
        id_material, i_material, e_material_name, e_satuan_name,
        v_set, v_gelar, qty_retur, gelaran_retur,
        d_document, e_remark, i,
        (select count(i) as jumlah from fix_data) As jumlah
        FROM fix_data";
        
        return $this->db->query($sql);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function dataeditheader_print($id)
    {
        $sql = "SELECT a.id, b.e_bagian_name, a.i_document, a.d_document AS date_document,  a.i_status,
        d.name AS company_name, c.e_bagian_name AS e_bagian_receive_name, a.e_remark
        FROM tm_cutting_retur a
        INNER JOIN tr_bagian b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company)
        INNER JOIN tr_bagian c ON (a.i_bagian_tujuan = c.i_bagian AND a.id_company_tujuan = c.id_company)
        INNER JOIN public.company d ON a.id_company_tujuan = d.id
        WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    public function dataeditdetail_print($id)
    {
        $sql = "WITH cte AS (
                    SELECT a.id, c.short AS company, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_size_name,
                    a.n_quantity_product, g.i_material, g.e_material_name, h.e_satuan_name, a.v_gelar, a.v_set,
                    x.n_quantity_retur AS qty_retur_lain, -- QTY RETUR DOKUMEN LAIN SELAIN ID SAAT INI
                    x.n_quantity_gelaran_retur AS gelaran_retur_lain, -- GELARAN RETUR DOKUMEN LAIN SELAIN ID SAAT INI
                    a.n_quantity_retur, a.n_quantity_gelaran_retur, -- QUANTITY DAN GELARAN RETUR ID SAAT INI
                    i.n_quantity AS n_quantity_kirim, i.n_quantity_gelaran AS n_quantity_gelaran_kirim, -- QUANTITY DAN GELARAN KIRIM
                    COALESCE(k.n_quantity_realisasi,0) AS n_quantity_realisasi, COALESCE(k.n_quantity_gelaran_realisasi,0) AS n_quantity_gelaran_realisasi, -- QUANTITY DAN GELARAN REALISASI
                    a.e_remark
                    FROM tm_cutting_retur_item a
                    INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                    INNER JOIN public.company c ON b.id_company_tujuan = c.id
                    INNER JOIN tr_product_wip d ON a.id_product_wip = d.id
                    INNER JOIN tr_color e ON d.i_color = e.i_color AND d.id_company = e.id_company
                    INNER JOIN tr_size f ON d.id_size = f.id
                    INNER JOIN tr_material g ON a.id_material = g.id
                    INNER JOIN tr_satuan h ON (g.i_satuan_code = h.i_satuan_code AND g.id_company = h.id_company)
                    LEFT JOIN tm_masuk_material_cutting_item_new i ON a.id_masuk_material_cutting_item = i.id
                    LEFT JOIN tm_schedule_cutting_item_new j ON i.id = j.id_masuk_material_cutting_item
                    LEFT JOIN (
                        SELECT a.id_schedule_cutting_item,
                        sum(a.n_quantity_realisasi) AS n_quantity_realisasi,
                        sum(a.n_quantity_gelaran_realisasi) AS n_quantity_gelaran_realisasi
                        FROM tm_realisasi_cutting_item a
                        INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
                        WHERE b.i_status IN ('1', '2', '3', '6')
                        GROUP BY 1
                    ) k ON j.id = k.id_schedule_cutting_item
                    LEFT JOIN (
                        SELECT
                            a.id_masuk_material_cutting_item, 
                            sum(n_quantity_retur) AS n_quantity_retur,
                            sum(n_quantity_gelaran_retur) AS n_quantity_gelaran_retur
                        FROM tm_cutting_retur_item a 
                        INNER JOIN tm_cutting_retur b ON a.id_document = b.id 
                        WHERE b.i_status IN ('1', '2', '3', '6')
                        AND b.id <> $id
                        GROUP BY 1
                    ) x ON (x.id_masuk_material_cutting_item = a.id_masuk_material_cutting_item)
                    WHERE b.id = $id
                ) SELECT id, company, i_product_wip, e_product_wipname, e_color_name, e_size_name, n_quantity_product,
                i_material, e_material_name, e_satuan_name, v_gelar, v_set,
                sum(n_quantity_kirim - COALESCE(qty_retur_lain, 0) - n_quantity_realisasi) AS qty_bisa_retur,
                sum(n_quantity_gelaran_kirim - COALESCE(gelaran_retur_lain, 0) - n_quantity_gelaran_realisasi) AS gelaran_bisa_retur,
                n_quantity_retur, n_quantity_gelaran_retur, e_remark
                FROM cte
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,15,16,17";

        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */