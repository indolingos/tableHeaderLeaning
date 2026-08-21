<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;

use function Complex\sec;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_konv_barcode_material';
    protected $table_item = 'tm_konv_barcode_material_item';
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

        $sql = "
            SELECT a.id, a.i_document, a.d_document, b.e_bagian_name, 
            concat(c.i_material, ' - ', c.e_material_name) as material, 
            coalesce(sum(x.n_qty),0) as jumlah_konversi, a.e_remark,
            CASE
                WHEN a.n_print = 0 THEN 'Ditandai Belum Dicetak'
                ELSE 'Ditandai Sudah Dicetak'
            END AS info_print,
            d.e_status_name,
            a.n_print,
            label_color,
            a.i_status,
            l.i_level,
            l.e_level_name,
            k.id_closing,
            '$i_menu' AS i_menu,
            '$folder' AS folder,
            '$dfrom' AS dfrom,
            '$dto' AS dto
            FROM tm_konv_barcode_material a
            INNER JOIN tm_konv_barcode_material_item x on a.id = x.id_header
            INNER JOIN tr_bagian b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company)
            INNER JOIN tr_material c ON a.id_material = c.id
            INNER JOIN tr_status_document d ON a.i_status = d.i_status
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
                a.i_status <> '5'
                AND a.id_company = '$this->id_company'
                $and
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->i_departement'
                        AND id_company = '$this->id_company'
                        AND username = '$this->username')
            group by 1,2,4,5,7,9,11,12,13,14,15
            ORDER BY a.id ASC
        ";
        
        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('info_print', function ($data) {
            $n_print = $data['n_print'];
            if ($n_print == 0) {
                $print = '<span class="label label-warning label-rouded">' . $data['info_print'] . '</span>';
            } else {
                $print = '<span class="label label-info label-rouded">' . $data['info_print'] . '</span>';
            }
            return $print;
        });

        $datatables->add('action', function ($data) {
            $id         = $data['id'];
            $i_status   = trim($data['i_status']);
            $i_level    = trim($data['i_level']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $n_print    = $data['n_print'];

            $data       = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            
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

            if (check_role($i_menu, 5) && ($i_status == '6') && ($n_print == 0)) {
                $data .= "&nbsp;&nbsp;<a href=\"#\" onclick='print(\"$id\",\"$folder\"); return false;'><i class='ti-printer text-warning fa-lg'></i></a>";
            }
            
            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('n_print');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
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

    /*----------  RUNNING NO DOKUMEN  ----------*/
    public function runningnumber($thbl, $ibagian)
    {
        $kode = 'KMTR';
        $query = $this->db->query("
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS max
            FROM tm_konv_barcode_material
            WHERE to_char(d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '$this->id_company'
            AND i_document ILIKE '%$kode%'
        ", false);

        $no = 0; // default jika tidak ada hasil
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max ?? 0;
            }
        }

        $number = $no + 1;
        $number = str_pad($number, 4, "0", STR_PAD_LEFT);
        return $kode . "-" . $thbl . "-" . $number;
    }


    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_konv_barcode_material');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER DAN ITEM  ----------*/
    public function simpan($id, $i_bagian, $i_document, $d_document, $id_material, $e_remark)
    {
        $data = array(
            'id'            => $id,
            'id_company'    => $this->id_company,
            'i_bagian'      => $i_bagian,
            'i_document'    => $i_document,
            'd_document'    => $d_document,
            'id_material'   => $id_material,
            'e_remark'      => $e_remark
        );
        $this->db->insert('tm_konv_barcode_material', $data);
    }

    public function simpanitem($id, $id_material_item, $id_product_item, $qty_item, $e_remark_item)
    {
        $data = array(
            'id_header' => $id,
            'id_material'   => $id_material_item,
            'id_product_base' => $id_product_item,
            'n_qty' => $qty_item,
            'e_remark' => $e_remark_item
        );
        $this->db->insert('tm_konv_barcode_material_item', $data);
    }
    /*----------  SIMPAN DATA HEADER DAN ITEM  ----------*/

    /*----------  UPDATE DATA  ----------*/
    public function update($id, $d_document, $id_material, $e_remark)
    {
        $data = array(
            'd_document'    => $d_document,
            'id_material'   => $id_material,
            'e_remark'      => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_konv_barcode_material', $data);
    }

    public function updateitem($id_item)
    {

        $data = array(
            'e_remark' => $e_remark_item,
        );
        $this->db->where('id', $id_item);
        $this->db->update('tm_konv_barcode_material_item', $data);
    }
    /*----------  UPDATE DATA  ----------*/

    public function deleteItem($id)
    {
        $this->db->where('id_header', $id);
        $this->db->delete('tm_konv_barcode_material_item');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_konv_barcode_material a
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
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    
                    // INSERT BARCODE
                    $this->insertBarcode($id);

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => $now,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_konv_barcode_material');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }

        $this->db->where('id', $id);
        $this->db->update('tm_konv_barcode_material', $data);
    }

    public function insertBarcode($id)
    {
        // AMBIL ITEM YANG AKAN DI INSERT KE tm_konv_barcode_material_code
        $getDataItem = $this->db->query("
            select * from tm_konv_barcode_material_item where id_header = $id
        ");

        if ($getDataItem->num_rows() > 0) {
            foreach ($getDataItem->result() as $key) {

                // GENERATE BARCODE PER KUANTITAS
                for ($i=0; $i < $key->n_qty; $i++) {

                    // CEK BARCODE PERTAMA
                    $id_barcode_pertama = $this->db->query("
                        select coalesce(max(id), 0) +1 as id_barcode from tm_konv_barcode_material_code where id_company = $this->id_company
                    ")->row()->id_barcode;
                    
                    // JIKA ID BARCODE KESATU == 1 BERARTI SEBELUMNYA 0 ALIAS NULL ATAU TIDAK ADA DATA, MAKA CEK BARCODE KEDUA DI COMPANY
                    if ($id_barcode_pertama == 1) {

                        // CEK BARCODE KEDUA
                        $id_barcode_kedua = $this->db->query("
                            select coalesce(max(n_last_barcode), 0) +1 as id_barcode from public.company where id = $this->id_company 
                        ")->row()->id_barcode;

                        // CEK APAKAH DI COMPANY MEMILIKI KODE BARCODE, JIKA IYA GUNAKAN COMPANY JIKA TIDAK KEMBALI KE BARCODE PERTAMA
                        $id_barcode = ($id_barcode_kedua > 1) ? $id_barcode_kedua : $id_barcode_pertama;
                    } else {
                        $id_barcode = $id_barcode_pertama;
                    }

                    // AMBIL PREFIX BARCODE DARI COMPANY
                    $prefix = $this->db->query("
                        select prefix_barcode from public.company where id = $this->id_company
                    ")->row()->prefix_barcode;
                
                    $generateBarcode = $this->db->query("
                        SELECT convert_barcode(?, ?) AS barcode", 
                        [$prefix, $id_barcode]
                    )->row()->barcode;

                    $data = [
                        'id_company' => $this->id_company,
                        'id' => $id_barcode,
                        'id_konv_item' => $key->id,
                        'i_barcode' => $generateBarcode
                    ];
                    $this->db->insert('tm_konv_barcode_material_code', $data);
                }
            }
        }
    }

    public function statusPrint($id)
    {
        $this->db->select('n_print');
        $this->db->from('tm_konv_barcode_material');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $n_print = $row->n_print;

            if ($n_print == 0) {
                $stat = 1;
            }else{
                $stat = $n_print + 1;
            }
        }
        $data = array(
            'n_print' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tm_konv_barcode_material', $data);
    }

    /** GET DATA EDIT VIEW APPROVE */
    public function getDataHeader($id)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $sql = "
            SELECT a.*, b.e_bagian_name, concat(c.i_material, ' - ', c.e_material_name) AS material, d.n_stock
            FROM tm_konv_barcode_material a
            INNER JOIN tr_bagian b ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company
            INNER JOIN tr_material c ON a.id_material = c.id 
            LEFT JOIN (
                SELECT id_material, coalesce(n_saldo_akhir,0) as n_stock 
                FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '','6','') 
            ) d ON a.id_material = d.id_material
            WHERE a.id = $id
        ";

        return $this->db->query($sql);
    }

    public function getDataItem($id)
    {
        $sql = "
            SELECT a.*, concat(b.i_material, ' - ',  b.e_material_name) AS material, 
            concat(c.i_product_base, ' - ', c.e_product_basename) AS product
            FROM tm_konv_barcode_material_item a
            INNER JOIN tr_material b ON a.id_material = b.id
            INNER JOIN tr_product_base c ON a.id_product_base = c.id
            WHERE a.id_header = $id
        ";

        return $this->db->query($sql);
    }

    public function cekStockMaterialApprove($id)
    {
        $getData = $this->db->query("
            SELECT i_bagian, id_material FROM tm_konv_barcode_material WHERE id = $id
        ")->row();

        $stokMaterial = $this->cekStockMaterial($getData->id_material, $getData->i_bagian)->row()->n_stock;
        $stokAprove = $this->db->query("
            select coalesce(sum(n_qty),0) as n_qty from tm_konv_barcode_material_item where id_header = $id
        ")->row()->n_qty;

        if ($stokAprove > $stokMaterial) {
            return false;
        } else {
            return true;
        }
    }

    /** GET DATA SELECT2 */
    public function get_list_material($cari, $material)
    {
        $where = "";
        if ($material) {
            $where = "AND id <> $material AND f_hasil_barcode = TRUE";
        } else {
            $where = " AND f_bahan_barcode = TRUE";
        }
        
        $sql = "
            SELECT * FROM tr_material
            WHERE id_company = '$this->id_company'
            AND (i_material ILIKE '%$cari%' OR e_material_name ILIKE '%$cari%')
            AND f_status = TRUE
            $where
        ";

        return $this->db->query($sql);
    }

    public function cekStockMaterial($id_material, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $sql = "
            SELECT coalesce(n_saldo_akhir,0) as n_stock 
            FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian','6','') 
            WHERE id_material = '$id_material'
        ";

        return $this->db->query($sql);
    }

    public function get_list_product($cari, $id_material_item)
    {
        $sql = "
            SELECT a.*, b.e_color_name, c.e_size_name
            FROM tr_product_base a
            inner join tr_color b on a.i_color = b.i_color and a.id_company = b.id_company
            left join tr_size c on a.id_size = c.id
            WHERE a.id_company = '$this->id_company'
            AND (a.i_product_base ILIKE '%$cari%' OR a.e_product_basename ILIKE '%$cari%')
            AND a.f_status = TRUE
        ";

        return $this->db->query($sql);
    }

    public function getProductByMaterial($id_material_item)
    {
        $sql = "
            SELECT id_product_base FROM tr_material
            WHERE id_company = $this->id_company
            AND id = $id_material_item
        ";

        return $this->db->query($sql);
    }

    public function getProduct($id_product_base)
    {
        $sql = "
            SELECT id, concat(i_product_base, ' - ', e_product_basename) as e_product_basename
            FROM tr_product_base
            WHERE id_company = $this->id_company
            AND id = $id_product_base
        ";

        return $this->db->query($sql);
    }

    public function getBarcode($id)
    {
        $id_item = $this->db->query("
            select string_agg(id::text, ',') as id_item from tm_konv_barcode_material_item where id_header = $id
        ")->row()->id_item;

        $listbarcode = $this->db->query("
            select id_konv_item, i_barcode from tm_konv_barcode_material_code where id_konv_item in ($id_item) and id_company = $this->id_company
        ");
        
        return $listbarcode;
    }

    public function exportSheet1($dfrom, $dto) 
    {
        $sql = "
            SELECT a.id, a.i_document, a.d_document, b.e_bagian_name, 
            concat(c.i_material, ' - ', c.e_material_name) as material, 
            coalesce(sum(x.n_qty),0) as jumlah_konversi, a.e_remark,
            CASE
                WHEN a.n_print = 0 THEN 'Ditandai Belum Dicetak'
                ELSE 'Ditandai Sudah Dicetak'
            END AS info_print,
            d.e_status_name
            FROM tm_konv_barcode_material a
            INNER JOIN tm_konv_barcode_material_item x on a.id = x.id_header
            INNER JOIN tr_bagian b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company)
            INNER JOIN tr_material c ON a.id_material = c.id
            INNER JOIN tr_status_document d ON a.i_status = d.i_status
            WHERE a.d_document::date BETWEEN '$dfrom' AND '$dto'
            AND a.id_company = $this->id_company
            group by 1,2,3,4,5,9
        ";

        return $this->db->query($sql);
    }

    public function exportSheet2($dfrom, $dto)
    {
        $sql = "
            select e.i_document, b.i_material, c.i_product_base,
            b.e_material_name as material_item, c.e_product_basename as product_item,
            a.n_qty, a.e_remark, string_agg(d.i_barcode, ', ') as barcode 
            from tm_konv_barcode_material_item a
            inner join tr_material b on a.id_material = b.id
            inner join tr_product_base c on a.id_product_base = c.id
            left join tm_konv_barcode_material_code d on a.id = d.id_konv_item
            inner join tm_konv_barcode_material e on a.id_header = e.id
            where e.d_document::date between '$dfrom' AND '$dto'
            AND e.id_company = $this->id_company
            group by 1,2,3,4,5,6,7
        ";

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */