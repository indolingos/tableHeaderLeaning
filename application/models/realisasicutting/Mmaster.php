<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_realisasi_cutting';
    protected $table_item = 'tm_realisasi_cutting_item';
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

        $sql_old = <<<SQL
                SELECT
                    DISTINCT 0 AS NO,
                    b.id AS id,
                    b.i_document,
                    to_char(b.d_document, 'dd-mm-yyyy') AS d_document,
                    b.e_remark,
                    '' as e_company_name,
                    e_status_name,
                    label_color,
                    b.i_status,
                    l.i_level,
                    l.e_level_name,
                    '2090117' AS i_menu,
                    '$folder' AS folder,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto,
                    b.id_company,
                    b.d_document AS document_ymd,
                    'tm_schedule_cutting' AS tablename
                FROM tm_schedule_cutting_item a
                INNER JOIN tm_schedule_cutting b ON b.id = a.id_document 
                INNER JOIN tr_status_document c ON (c.i_status = b.i_status)
                LEFT JOIN public.tr_menu_approve f ON (b.i_approve_urutan = f.n_urut AND f.i_menu = '2090101')
                LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
                WHERE a.d_schedule_realisasi IS NOT NULL 
                    AND b.i_status <> '5'
                    AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    AND (b.id_company = $this->id_company
                        AND b.i_bagian IN (
                                        SELECT i_bagian
                                        FROM tr_departement_cover
                                        WHERE i_departement = '$this->i_departement' 
                                            AND id_company = $this->id_company 
                                            AND username = '$this->username' 
                            ) )
                    OR (a.id_company_referensi = $this->id_company AND b.d_document BETWEEN '$dfrom' AND '$dto')
        SQL;

        $sql = <<<SQL
        WITH CTE AS (
            SELECT DISTINCT 0 AS NO, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.e_remark, concat(c.short, ' - ', c.name) as e_company_name, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto,
                a.id_company,
                a.d_document AS document_ymd, '$this->table_header' AS tablename
            FROM tm_realisasi_cutting a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            INNER JOIN tm_realisasi_cutting_item x ON a.id = x.id_document
            inner join public.company c on c.id = x.id_company_referensi
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
            WHERE a.i_status <> '5'
            $and 
            AND (a.id_company = '$this->id_company'
                AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover
                    WHERE i_departement = '$this->i_departement'
                    AND id_company = '$this->id_company'
                    AND username = '$this->username'
                )
            ) OR (x.id_company_referensi = '$this->id_company' AND a.d_document BETWEEN '$dfrom' AND '$dto')
            UNION ALL ($sql_old)
            ORDER BY document_ymd DESC
        )
        SELECT NO, id, i_document, d_document, e_remark, e_company_name, e_status_name, label_color, i_status, i_level, e_level_name,
            i_menu, folder, dfrom, dto, id_company, document_ymd, tablename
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
            $tablename = $data['tablename'];
            $data       = '';

            if (check_role($i_menu, 2)) {
                if ($tablename == $this->table_header) {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                } else {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view_old/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                }
            }
            if ($this->id_company == $id_company) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }

                if ($tablename != $this->table_header) {
                    return $data;
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1) ) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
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
        $datatables->hide('document_ymd');
        $datatables->hide('tablename');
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
        $kode = 'RCT';
        $query  = $this->db->query("SELECT                
                MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS max
            FROM
                tm_realisasi_cutting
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
        $this->db->from('tm_realisasi_cutting');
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
        $this->db->from('tm_realisasi_cutting');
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
        $this->db->insert('tm_realisasi_cutting', $data);
    }

    public function simpandetail($id, $id_company_referensi, $id_schedule_cutting_item, $id_product_wip, $id_material, $n_quantity_schedule, $n_quantity_gelar_schedule, $n_quantity_realisasi, $n_quantity_gelaran_realisasi, $d_realisasi, $jam, $n_quantity_product, $v_set, $v_gelar, $e_pic_gelar, $e_pic_set, $e_remark_item){
        
        $d_realisasi = date('Y-m-d H:i:s', strtotime($d_realisasi . ' ' . $jam));

        $data = array(
            'id_document' => $id,
            'id_company_referensi' => $id_company_referensi,
            'id_schedule_cutting_item' => $id_schedule_cutting_item,
            'id_product_wip' => $id_product_wip,
            'id_material' => $id_material,
            'n_quantity_schedule' => $n_quantity_schedule,
            'n_quantity_gelar_schedule' => $n_quantity_gelar_schedule,
            'n_quantity_realisasi' => $n_quantity_realisasi,
            'n_quantity_sisa_realisasi' => $n_quantity_realisasi,
            'n_quantity_gelaran_realisasi' => $n_quantity_gelaran_realisasi,
            'd_realisasi' => $d_realisasi,
            'n_quantity_product' => $n_quantity_product,
            'v_set' => $v_set,
            'v_gelar' => $v_gelar,
            'e_pic_gelar' => $e_pic_gelar,
            'e_pic_set' => $e_pic_set,
            'e_remark' => $e_remark_item
        );
        $this->db->insert('tm_realisasi_cutting_item', $data);
    }

    
    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit($id)
    {
        $sql = "SELECT a.*, b.e_bagian_name, to_char(a.d_document, 'dd-mm-yyyy') AS date_document
        FROM tm_realisasi_cutting a
        LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
        WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {        
        $sql = "WITH cte AS (
            SELECT 
                a.id,
                b.short AS company,
                c.i_product_wip,
                c.e_product_wipname,
                d.e_color_name,
                e.e_size_name,
                a.n_quantity_product,
                f.i_material,
                f.e_material_name,
                g.e_satuan_name,
                i.n_quantity_schedule,
                i.n_quantity_gelaran_schedule as n_quantity_gelar_schedule,
                a.n_quantity_realisasi,
                a.n_quantity_gelaran_realisasi,
                x.n_quantity_realisasi AS qty_realisasi_lain, -- QTY REALISASI DOKUMEN LAIN SELAIN ID SAAT INI
                x.n_quantity_gelaran_realisasi AS gelaran_realisasi_lain,  -- GELARAN REALISASI DOKUMEN LAIN SELAIN ID SAAT INI
                COALESCE(l.n_quantity_retur,0) AS n_quantity_retur,
                COALESCE(l.n_quantity_gelaran_retur, 0) AS n_quantity_gelaran_retur,
                a.v_gelar,
                a.v_set,
                TO_CHAR(a.d_realisasi, 'DD-MM-YYYY') AS tgl_realisasi,
                TO_CHAR(a.d_realisasi, 'HH24:MI') AS jam_realisasi,
                a.e_remark AS e_remark_item,
                a.e_pic_gelar,
                a.e_pic_set,
                TO_CHAR(i.d_schedule, 'DD-MM-YYYY HH24:MI') AS d_schedule,
                j.i_document AS i_document_schedule
            FROM tm_realisasi_cutting_item a
            INNER JOIN public.company b ON a.id_company_referensi = b.id
            INNER JOIN tr_product_wip c ON a.id_product_wip = c.id
            INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
            LEFT JOIN tr_size e ON c.id_size = e.id
            INNER JOIN tr_material f ON a.id_material = f.id
            INNER JOIN tr_satuan g ON (f.i_satuan_code = g.i_satuan_code AND f.id_company = g.id_company)
            INNER JOIN tm_realisasi_cutting h ON a.id_document = h.id
            INNER JOIN tm_schedule_cutting_item_new i ON a.id_schedule_cutting_item = i.id
            INNER JOIN tm_schedule_cutting_new j ON i.id_document = j.id
            LEFT JOIN tm_masuk_material_cutting_item_new k ON i.id_masuk_material_cutting_item = k.id
            LEFT JOIN (
                SELECT a.* FROM tm_cutting_retur_item a
                INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                WHERE b.i_status IN ('1', '2', '3', '6')
            ) l ON k.id = l.id_masuk_material_cutting_item
            LEFT JOIN (
                SELECT
                    a.id_schedule_cutting_item, 
                    sum(n_quantity_realisasi) AS n_quantity_realisasi,
                    sum(n_quantity_gelaran_realisasi) AS n_quantity_gelaran_realisasi
                FROM tm_realisasi_cutting_item a 
                INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id 
                WHERE b.i_status IN ('1', '2', '3', '6')
                AND b.id <> '$id'
                GROUP BY 1
            ) x ON (x.id_schedule_cutting_item = a.id_schedule_cutting_item)
            WHERE a.id_document = '$id'
            AND (h.id_company = '$this->id_company' OR a.id_company_referensi = '$this->id_company')
        ) SELECT id,
                company,
                i_product_wip,
                e_product_wipname,
                e_color_name,
                e_size_name,
                n_quantity_product,
                i_material,
                e_material_name,
                e_satuan_name,
                (((n_quantity_schedule - COALESCE(qty_realisasi_lain,0)) - COALESCE(n_quantity_retur,0))) AS n_quantity_schedule,
                (((n_quantity_gelar_schedule - COALESCE(gelaran_realisasi_lain,0)) - COALESCE(n_quantity_gelaran_retur,0))) AS n_quantity_gelar_schedule,
                n_quantity_realisasi,
                n_quantity_gelaran_realisasi,
                v_gelar,
                v_set,
                tgl_realisasi,
                jam_realisasi,
                e_remark_item,
                e_pic_gelar,
                e_pic_set,
                d_schedule,
                i_document_schedule
                FROM cte";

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
        $this->db->update('tm_realisasi_cutting', $data);
    }

    public function updatedetail($id_realisasi_item, $d_realisasi, $jam, $n_quantity_realisasi, $n_quantity_gelaran_realisasi, $e_remark_item, $e_pic_gelar, $e_pic_set)
    {
        $d_realisasi = date('Y-m-d H:i:s', strtotime($d_realisasi . ' ' . $jam));

        $data = array(
            'n_quantity_realisasi' => $n_quantity_realisasi,
            'n_quantity_sisa_realisasi' => $n_quantity_realisasi,
            'n_quantity_gelaran_realisasi' => $n_quantity_gelaran_realisasi,
            'd_realisasi' => $d_realisasi,
            'e_remark' => $e_remark_item,
            'e_pic_gelar' => $e_pic_gelar,
            'e_pic_set' => $e_pic_set,
        );
        $this->db->where('id', $id_realisasi_item);
        $this->db->update('tm_realisasi_cutting_item', $data);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_realisasi_cutting a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_realisasi_cutting');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_realisasi_cutting', $data);
    }

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {

        /*----------  Cek ada data atau tidak  ----------*/
        $query = $this->db->query("
            SELECT id, id_schedule_cutting_item, n_quantity_realisasi, n_quantity_product
            FROM tm_realisasi_cutting_item
            WHERE id_document = $id
        ", FALSE);

        /*----------  Jika Data Ada  ----------*/
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                /*----------  Hitung Quantity Product Berdasarkan Quantity Realisasi  ----------*/
                $qty_realisasi = $this->db->query("
                    SELECT sum((n_quantity_realisasi * v_set) / v_gelar) AS n_quantity_product
                    FROM tm_realisasi_cutting_item
                    WHERE id = $key->id
                ")->row()->n_quantity_product;

                /**--------- Update Quantity Product Sesuai Dengan Quantity Realisasi ------------ */
                $this->db->query("
                    UPDATE tm_realisasi_cutting_item
                    SET n_quantity_product = $qty_realisasi
                    WHERE id = $key->id
                ", FALSE);

                /* Update Quantity Sisa Dari Tabel Referensi (tm_schedule_cutting_item_new) 
                $this->db->query("
                    UPDATE tm_schedule_cutting_item_new
                    SET n_quantity_sisa_schedule = n_quantity_sisa_schedule - $key->n_quantity_realisasi
                    WHERE id = $key->id_schedule_cutting_item
                ", FALSE);*/
            }
        } else {
            return "gagal";
        }
    }

    public function ceksisa($id)
    {
        $item = $this->db->query("
            select a.*, b.i_material from tm_realisasi_cutting_item a
            left join tr_material b on a.id_material = b.id
            where a.id_document = $id
        ");

        $result = true;
        $message = '';

        if ($item->num_rows() > 0) {
            foreach ($item->result() as $check) {
                $id_schedule = $check->id_schedule_cutting_item;
                
                $sisa_schedule = $this->db->query("
                    select (a.n_quantity_schedule - coalesce(b.n_quantity_realisasi,0)) as sisa
                    from tm_schedule_cutting_item_new a
                    left join (
                        select x.id_schedule_cutting_item, sum(n_quantity_realisasi) as n_quantity_realisasi
                        from tm_realisasi_cutting_item x
                        inner join tm_realisasi_cutting y on x.id_document = y.id
                        where id_schedule_cutting_item = $id_schedule
                        and y.i_status = '6'
                        group by 1
                    ) as b on a.id = b.id_schedule_cutting_item
                    where id = $id_schedule
                ")->row()->sisa;
                
                if ($check->n_quantity_realisasi > $sisa_schedule) {
                    $result = false;
                    $message = "Kuantitas realisasi material $check->i_material melebihi sisa schedule.";
                    break;
                }
            }
        } else {
            $result = false;
            $message = "Data Item Realisasi Tidak Ditemukan.";
        }

        $data = [
            'result' => $result,
            'message' => $message
        ];

        return $data;
    }

    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/

    function data_schedule($dfrom, $dto)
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
                    SELECT a.id, g.id AS id_company_referensi, b.i_document, upper(g.short) AS company, -- COMPANY
                    a.id_product_wip, c.i_product_wip, c.e_product_wipname, -- PRODUCT WIP
                    e.e_color_name, h.e_size_name, -- COLOR DAN SIZE
                    round(a.n_quantity_product,2) AS n_quantity_product,
                    a.id_material, d.i_material, d.e_material_name, -- MATERIAL
                    f.e_satuan_name, a.e_remark,
                    a.v_set, a.v_gelar,
                    a.n_quantity_schedule, a.n_quantity_gelaran_schedule,
                    COALESCE(i.n_quantity_realisasi,0) AS n_quantity_realisasi,
                    COALESCE(i.n_quantity_gelaran_realisasi,0) AS n_quantity_gelaran_realisasi, 
                    SUM(a.n_quantity_schedule - COALESCE(i.n_quantity_realisasi, 0)) AS n_quantity_sisa,
                    j.n_quantity - SUM(COALESCE(i.n_quantity_realisasi, 0) + COALESCE(k.n_quantity_retur,0)) AS qty_retur, 
                    j.n_quantity_gelaran - SUM(COALESCE(i.n_quantity_gelaran_realisasi, 0) + COALESCE(k.n_quantity_gelaran_retur, 0)) AS gelaran_retur,
                    to_char(a.d_schedule, 'DD-MM-YYYY HH24:MI') AS d_schedule,
                    ROW_NUMBER() OVER (ORDER BY a.id) AS i
                    FROM tm_schedule_cutting_item_new a
                    INNER JOIN tm_schedule_cutting_new b ON (b.id = a.id_document)
                    INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
                    INNER JOIN tr_material d ON (d.id = a.id_material)
                    INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
                    INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
                    INNER JOIN public.company g on (a.id_company_referensi = g.id)
                    LEFT JOIN tr_size h ON h.id = c.id_size
                    LEFT JOIN (
                        SELECT a.id_schedule_cutting_item,
                        sum(a.n_quantity_realisasi) AS n_quantity_realisasi,
                        sum(a.n_quantity_gelaran_realisasi) AS n_quantity_gelaran_realisasi
                        FROM tm_realisasi_cutting_item a
                        INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
                        WHERE b.i_status IN ('1', '2', '3', '6')
                        GROUP BY 1
                    ) i ON (a.id = i.id_schedule_cutting_item)
                    LEFT JOIN tm_masuk_material_cutting_item_new j ON a.id_masuk_material_cutting_item = j.id
                    LEFT JOIN (
                        SELECT a.* FROM tm_cutting_retur_item a
                        INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                        WHERE b.i_status IN ('1', '2', '3', '6')
                    ) k ON j.id = k.id_masuk_material_cutting_item
                    WHERE b.i_status = '6' $and
                    AND b.id_company = '$this->id_company'
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,j.n_quantity,j.n_quantity_gelaran, i.n_quantity_gelaran_realisasi
                ), cte2 AS (
                    SELECT id, id_company_referensi, i_document, company,
                    id_product_wip, i_product_wip, e_product_wipname,
                    e_color_name, e_size_name,
                    round(SUM((n_quantity_sisa * v_set) / v_gelar),2) AS n_quantity_product,
                    id_material, i_material, e_material_name, e_satuan_name,
                    v_gelar, v_set AS vset,
                    CASE
                        WHEN qty_retur < n_quantity_schedule THEN qty_retur
                        ELSE n_quantity_schedule - n_quantity_realisasi
                    END AS n_quantity,
                    CASE
                        WHEN gelaran_retur < n_quantity_gelaran_schedule THEN gelaran_retur
                        ELSE n_quantity_gelaran_schedule - n_quantity_gelaran_realisasi
                    END AS n_quantity_gelaran,
                    d_schedule, e_remark, v_set, i
                    FROM cte
                    GROUP BY 1,2,3,4,5,6,7,8,9,11,12,13,14,15,16,17,18,19,20,21,22
                ) SELECT id, id_company_referensi, i_document, company,
                    id_product_wip, i_product_wip, e_product_wipname,
                    e_color_name, e_size_name,
                    n_quantity_product,
                    id_material, i_material, e_material_name, e_satuan_name,
                    v_gelar, vset AS v_set,
                    n_quantity, n_quantity_gelaran,
                    d_schedule, e_remark, i,
                    (select count(i) as jumlah from cte) As jumlah
                FROM cte2
                WHERE (id NOT IN (
                    SELECT id_schedule_cutting_item FROM tm_realisasi_cutting_item a
                    INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
                    WHERE b.i_status IN ('1', '2', '3', '6') 
                ) OR n_quantity > 0)";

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
            e.e_color_name, h.e_size_name, -- COLOR DAN SIZE
            round(a.n_quantity_product,2) AS n_quantity_product,
            a.id_material, d.i_material, d.e_material_name, -- MATERIAL
            f.e_satuan_name, a.e_remark,
            a.v_set, a.v_gelar,
            a.n_quantity_schedule, a.n_quantity_gelaran_schedule,
            COALESCE(i.n_quantity_realisasi,0) AS n_quantity_realisasi,
            COALESCE(i.n_quantity_gelaran_realisasi,0) AS n_quantity_gelaran_realisasi, 
            SUM(a.n_quantity_schedule - COALESCE(i.n_quantity_realisasi, 0)) AS n_quantity_sisa,
            j.n_quantity - SUM(COALESCE(i.n_quantity_realisasi, 0) + COALESCE(k.n_quantity_retur,0)) AS qty_retur, 
            j.n_quantity_gelaran - SUM(COALESCE(i.n_quantity_gelaran_realisasi, 0) + COALESCE(k.n_quantity_gelaran_retur, 0)) AS gelaran_retur,
            b.i_document AS i_document_schedule, to_char(a.d_schedule, 'DD-MM-YYYY HH24:MI') AS d_schedule,
            ROW_NUMBER() OVER (ORDER BY a.id) AS i
            FROM tm_schedule_cutting_item_new a
            INNER JOIN tm_schedule_cutting_new b ON (b.id = a.id_document)
            INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
            INNER JOIN tr_material d ON (d.id = a.id_material)
            INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
            INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
            INNER JOIN public.company g on (a.id_company_referensi = g.id)
            LEFT JOIN tr_size h ON h.id = c.id_size
            LEFT JOIN (
                SELECT a.id_schedule_cutting_item,
                sum(a.n_quantity_realisasi) AS n_quantity_realisasi,
                sum(a.n_quantity_gelaran_realisasi) AS n_quantity_gelaran_realisasi
                FROM tm_realisasi_cutting_item a
                INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
                WHERE b.i_status IN ('1', '2', '3', '6')
                GROUP BY 1
            ) i ON (a.id = i.id_schedule_cutting_item)
            LEFT JOIN tm_masuk_material_cutting_item_new j ON a.id_masuk_material_cutting_item = j.id
            LEFT JOIN (
                SELECT a.* FROM tm_cutting_retur_item a
                INNER JOIN tm_cutting_retur b ON a.id_document = b.id
                WHERE b.i_status IN ('1', '2', '3', '6')
            ) k ON j.id = k.id_masuk_material_cutting_item
            WHERE a.id IN ($id)
            GROUP BY 1,2,3,4,5,6,7,8,11,12,13,18,19,20,24,j.n_quantity,j.n_quantity_gelaran
        ), cte2 AS (
            SELECT id, id_company_referensi, company,
            id_product_wip, i_product_wip, e_product_wipname,
            e_color_name, e_size_name,
            round(SUM((n_quantity_sisa * v_set) / v_gelar),2) AS n_quantity_product,
            id_material, i_material, e_material_name, e_satuan_name,
            v_gelar, v_set AS vset,
            CASE
                WHEN qty_retur < n_quantity_schedule THEN qty_retur
                ELSE n_quantity_schedule - n_quantity_realisasi
            END AS n_quantity,
            CASE
                WHEN gelaran_retur < n_quantity_gelaran_schedule THEN gelaran_retur
                ELSE n_quantity_gelaran_schedule - n_quantity_gelaran_realisasi
            END AS n_quantity_gelaran,
            i_document_schedule, d_schedule, e_remark, v_set, i
            FROM cte
            GROUP BY 1,2,3,4,5,6,7,8,10,11,12,13,14,15,16,17,18,19,20,21,22
        ) SELECT id, id_company_referensi, company,
            id_product_wip, i_product_wip, e_product_wipname,
            e_color_name, e_size_name,
            n_quantity_product,
            id_material, i_material, e_material_name, e_satuan_name,
            v_gelar, vset AS v_set,
            n_quantity, n_quantity_gelaran,
            i_document_schedule, d_schedule, e_remark, i,
            (select count(i) as jumlah from cte) As jumlah
        FROM cte2
        WHERE (id NOT IN (
            SELECT id_schedule_cutting_item FROM tm_realisasi_cutting_item a
            INNER JOIN tm_realisasi_cutting b ON a.id_document = b.id
            WHERE b.i_status IN ('1', '2', '3', '6') 
        ) OR n_quantity > 0)";
        
        return $this->db->query($sql);
    }


    /** old function */
    public function dataedit_old($id)
    {
        return $this->db->query("SELECT a.*, b.e_bagian_name, to_char(a.d_document, 'dd-mm-yyyy') AS date_document
            FROM tm_schedule_cutting a
            LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            WHERE a.id = '$id'");
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail_old($id, $i_bagian)
    {
        return $this->db->query("SELECT a.*, 0 AS n_stock,
                b.i_product_wip, b.e_product_wipname, bb.e_color_name, s.e_remark AS e_size_remark,
                c.i_material, c.e_material_name, cc.e_satuan_name,
                d.e_pic_name e_pic_name_cutting, e.e_pic_name e_pic_name_gelar, co.name,to_char(a.jam, 'HH24:MI') as jam , to_char(a.jam_realisasi, 'HH24:MI') as jam_realisasi , a.d_schedule_realisasi
            FROM
                tm_schedule_cutting_item a
            LEFT JOIN tr_material c ON (c.id = a.id_material)
            LEFT JOIN tr_satuan cc ON (
                cc.i_satuan_code = c.i_satuan_code
                AND c.id_company = cc.id_company
            )
            LEFT JOIN tr_product_wip b ON (b.id = a.id_product_wip)
            LEFT JOIN tr_color bb ON (
                bb.i_color = b.i_color
                AND b.id_company = bb.id_company
            )
            LEFT JOIN tr_pic d ON (d.id = a.id_pic_cutting)
            LEFT JOIN tr_pic e ON (e.id = a.id_pic_gelar)
            LEFT JOIN public.company co ON (co.id = a.id_company_referensi)
            LEFT JOIN tr_size s ON s.id = b.id_size
            WHERE
                id_document = '$id'
            ORDER BY a.id, c.i_material,c.id");
    }
}
/* End of file Mmaster.php */