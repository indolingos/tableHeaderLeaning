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
        $datatables->query("WITH CTE AS (SELECT DISTINCT 0 AS NO, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.e_remark, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto,
                a.id_company
            FROM tm_terima_retur_cutting a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
            WHERE a.i_status <> '5'
            AND a.id_company = '$this->id_company' $and 
            AND a.i_bagian IN (
                SELECT i_bagian FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                AND id_company = '$this->id_company'
                AND username = '$this->username'
            )
            ORDER BY a.id ASC)
            SELECT NO, id, i_document, d_document, e_remark, e_status_name, label_color, i_status, i_level, e_level_name, i_menu, folder, dfrom, dto, id_company
            FROM CTE
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
            ");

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
        $kode = 'STBR-CTG';
        $query  = $this->db->query("SELECT                
                MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS max
            FROM
                tm_terima_retur_cutting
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

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_terima_retur_cutting');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/

    public function simpan($id, $i_document, $d_document, $i_bagian, $i_document_reff, $e_remark)
    {
        $explode = explode('|',$i_document_reff);
        $i_document_reff = $explode[0];
        
        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_document_reff' => $i_document_reff,
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_terima_retur_cutting', $data);
    }

    public function simpandetail($id, $id_cutting_retur_item, $id_product_wip, $id_material, $n_quantity_retur, $n_quantity_gelar_retur, $n_quantity_terima, $n_quantity_gelar_terima, $n_quantity_product, $v_gelar, $v_set, $e_remark_item){
        

        $data = array(
            'id_document' => $id,
            'id_cutting_retur_item' => $id_cutting_retur_item,
            'id_product_wip' => $id_product_wip,
            'id_material' => $id_material,
            'n_quantity_retur' => $n_quantity_retur,
            'n_quantity_gelar_retur' => $n_quantity_gelar_retur,
            'n_quantity_terima' => $n_quantity_terima,
            'n_quantity_gelar_terima' => $n_quantity_gelar_terima,
            'n_quantity_product' => $n_quantity_product,
            'v_set' => $v_set,
            'v_gelar' => $v_gelar,
            'e_remark' => $e_remark_item
        );
        $this->db->insert('tm_terima_retur_cutting_item', $data);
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
        $this->db->update('tm_terima_retur_cutting', $data);
    }

    public function updatedetail($id_item, $n_quantity_terima, $n_quantity_gelar_terima, $e_remark_item)
    {

        $data = array(
            'n_quantity_terima' => $n_quantity_terima,
            'n_quantity_gelar_terima' => $n_quantity_gelar_terima,
            'e_remark' => $e_remark_item
        );
        $this->db->where('id', $id_item);
        $this->db->update('tm_terima_retur_cutting_item', $data);
    }

    
    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditheader($id)
    {
        $sql = "SELECT a.id, b.e_bagian_name, a.i_document, a.d_document, d.e_bagian_name AS pengirim,
        concat(c.i_document, ' - ', TO_CHAR(c.d_document, 'DD FMMonth YYYY')) AS referensi, a.e_remark,
        a.i_status
        FROM tm_terima_retur_cutting a
        INNER JOIN tr_bagian b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company) 
        INNER JOIN tm_cutting_retur c ON a.id_document_reff = c.id 
        INNER JOIN tr_bagian d ON (c.i_bagian = d.i_bagian AND c.id_company = d.id_company)
        WHERE a.id = $id";

        return $this->db->query($sql);
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        $sql = "SELECT a.id,
        a.id_product_wip, b.i_product_wip, b.e_product_wipname, c.e_color_name, d.e_size_name, a.n_quantity_product, -- PRODUCT 
        a.id_material, e.i_material, e.e_material_name, f.e_satuan_name, -- MATERIAL
        a.v_gelar, a.v_set,
        a.n_quantity_retur, a.n_quantity_gelar_retur,
        a.n_quantity_terima, a.n_quantity_gelar_terima,
        a.e_remark
        FROM tm_terima_retur_cutting_item a
        INNER JOIN tr_product_wip b ON a.id_product_wip = b.id 
        INNER JOIN tr_color c ON (b.i_color = c.i_color AND b.id_company = c.id_company)
        LEFT JOIN tr_size d ON b.id_size = d.id 
        INNER JOIN tr_material e ON a.id_material = e.id 
        INNER JOIN tr_satuan f ON (e.i_satuan_code = f.i_satuan_code AND e.id_company = f.id_company)
        WHERE a.id_document = $id";

        return $this->db->query($sql);
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_terima_retur_cutting a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_terima_retur_cutting');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_terima_retur_cutting', $data);
    }

    public function datadetail_create($id)
    {
        $sql = "";
        
        return $this->db->query($sql);
    }

    public function referensi_pengirim($cari)
    {
        $sql = "SELECT distinct a.i_bagian, b.e_bagian_name from tm_cutting_retur a 
        inner join tr_bagian b on (a.id_company = b.id_company and a.i_bagian = b.i_bagian)
        where a.id_company_tujuan = '$this->id_company' AND b.e_bagian_name ILIKE '%$cari%'";
        
        return $this->db->query($sql);
    }

    public function data_referensi($cari, $i_bagian, $i_pengirim)
    {
        $sql = "SELECT DISTINCT a.id || '|' || a.id_company id,
                    i_document || ' - ' || to_char(d_document,
                    'dd FMMonth yyyy') i_document
                FROM tm_cutting_retur a
                INNER JOIN tm_cutting_retur_item b ON (b.id_document = a.id)
                WHERE a.id = b.id_document
                    AND a.id_company_tujuan = '$this->id_company'
                    AND a.i_bagian_tujuan = '$i_bagian'
                    AND a.i_bagian = '$i_pengirim'
                    AND i_document ILIKE '%$cari%'
                    AND a.i_status = '6'
                    AND n_quantity_retur > 0
                    AND b.id NOT IN (
                        SELECT a.id_cutting_retur_item
                        FROM tm_terima_retur_cutting_item a, tm_terima_retur_cutting b
                        WHERE a.id_document = b.id AND b.i_status IN ('1', '2', '3', '6')
                    )
                ORDER BY 2";

        return $this->db->query($sql);
    }

    public function detail_referensi($id)
    {
        $id = explode('|',$id)[0];

        $sql = "SELECT a.id,
        a.id_product_wip, b.i_product_wip, b.e_product_wipname, c.e_color_name, d.e_size_name, a.n_quantity_product, -- PRODUCT 
        a.id_material, e.i_material, e.e_material_name, f.e_satuan_name, -- MATERIAL
        a.v_gelar, a.v_set,
        a.n_quantity_retur, a.n_quantity_gelaran_retur
        FROM tm_cutting_retur_item a
        INNER JOIN tr_product_wip b ON a.id_product_wip = b.id
        INNER JOIN tr_color c ON (b.i_color = c.i_color AND b.id_company = c.id_company)
        LEFT JOIN tr_size d ON b.id_size = d.id 
        INNER JOIN tr_material e ON a.id_material = e.id 
        INNER JOIN tr_satuan f ON (e.i_satuan_code = f.i_satuan_code AND e.id_company = f.id_company)
        WHERE a.id_document = $id";

        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */