<?php
defined("BASEPATH") or exit("No direct script access allowed");
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table = 'tr_makloon_panel';

    function data($d_berlaku=null, $id_supplier=null, $i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter());
        $id_company = $this->session->userdata("id_company");

        $where_d_berlaku = '';
        if ($d_berlaku != null) {
            $d_berlaku = date('Y-m-d', strtotime($d_berlaku));
            $where_d_berlaku = " AND a.d_berlaku::date >= '$d_berlaku'";
        }

        $where_supplier = '';
        if ($id_supplier != null and $id_supplier != 'ALL') {
            $where_supplier = " AND a.id_supplier = '$id_supplier'";
        }

        $sql = <<<SQL
            SELECT a.id, g.e_supplier_name, REPLACE(m.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name, 
                h.e_material_name, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.i_size, c.bagian, 
                h.i_material, a.v_price, a.d_berlaku, a.i_status, i.e_status_name, i.label_color, j.i_level, l.e_level_name,
                '$i_menu' as i_menu, 
                '$folder' as folder
            FROM tr_makloon_panel a
            INNER JOIN tm_panel_item c ON c.id = a.id_panel_item
            INNER JOIN tr_product_wip d ON d.id = c.id_product_wip
            INNER JOIN tr_color e ON e.i_color = d.i_color AND e.id_company = d.id_company
            LEFT JOIN tr_size f ON f.id = d.id_size
            INNER JOIN tr_supplier g ON g.id = a.id_supplier
            INNER JOIN tr_material h ON h.id = c.id_material
            INNER JOIN tr_status_document i ON i.i_status::INT = a.i_status
            LEFT JOIN tr_menu_approve j on a.i_approve_urutan = j.n_urut AND j.i_menu = '$i_menu'
            LEFT JOIN public.tr_level l on j.i_level = l.i_level
            INNER JOIN tr_type_makloon m on m.id = a.id_type_makloon
            WHERE d.id_company = '$id_company' AND a.i_status NOT IN ('5')
                $where_d_berlaku $where_supplier
            ORDER BY 1 DESC
        SQL;

        $datatables->query($sql, false);

        $datatables->edit("v_price", function ($data) {
            return number_format($data['v_price'], 2, ".", ",");
        });

        $datatables->edit("d_berlaku", function ($data) {
            return date('d-m-Y', strtotime($data['d_berlaku']));
        });

        // $datatables->edit("i_status", function ($data) {
        //     $id = $data['id'];      
        //     $folder = $data["folder"];
        //     $id_menu = $data["i_menu"];
        //     $status = $data["e_status_name"];
        //     $label_color = $data['label_color'];
        //     $data = "";
        //     if (check_role($id_menu, 3)) {
        //         $data .= "<a href=\"#\" title='Update Status' onclick='status(\"$folder\",\"$id\"); return false;'><span class=\"label label-$label_color\">$status</span></a>";
        //     } else {
        //         $data .= "<span class=\"label label-$label_color\">$status</span>";
        //     }
        //     return $data;
        // });

        $datatables->edit("e_status_name", function ($data) {
            $i_status = trim($data["i_status"]);
            if ($i_status == '2') {
                return '<div class="text-center"><span class="label label-' .
                    $data["label_color"] .
                    ' label-rouded">' .
                    $data["e_status_name"] . ' ' . $data['e_level_name'] .
                    "</span></div>";
            } else {
                return '<div class="text-center"><span class="label label-' .
                    $data["label_color"] .
                    ' label-rouded">' .
                    $data["e_status_name"] .
                    "</span></div>";
            }
        });

        // $datatables->edit("f_status", function ($data) {
        //     $id = $data['id_item'];
        //     $folder = $data["folder"];
        //     $id_menu = $data["i_menu"];
        //     $f_status = $data["f_status"];

        //     $text = 'Tidak Aktif';
        //     $warna = "danger";
        //     if ($f_status == "t") {
        //         $text = 'Aktif';
        //         $warna = "success";
        //     }
        //     $data = "";
        //     if (check_role($id_menu, 3)) {
        //         $data .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$text</span></a>";
        //     } else {
        //         $data .= "<span class=\"label label-$warna\">$text</span>";
        //     }
        //     return $data;
        // });

        $datatables->add("action", function ($data) {
            $id = $data["id"];
            $i_menu = $data["i_menu"];
            $folder = $data["folder"];
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];
            $data = "";
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye mr-2 text-success'></i></a>";
            }
            if (check_role($i_menu, 3) && $i_status != '6' && $i_status != '5' && $i_status != '9') {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2'></i></a>";
            }
			if (check_role($i_menu, 7) && $i_status == '2') {
			    if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1) ) {
			        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/\",\"#main\"); return false;'><i class='ti-check-box text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
			    }
			}
            if (check_role($i_menu, 4) && ($i_status!='4' && $i_status!='6' && $i_status!='9' && $i_status!='2')) {
                $data .= "<a href=\"#\" title='Cancel' onclick='changestatus(\"$folder\",\"$id\",\"9\"); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
            }

            return $data;
        });

        $datatables->hide("i_menu");
        $datatables->hide("folder");
        // $datatables->hide("i_supplier");
        // $datatables->hide("i_satuan_konversi");
        // $datatables->hide("d_akhir_tmp");
        // $datatables->hide("tanggal_berlaku");
        // $datatables->hide("isupplier");
        // $datatables->hide("id_hargabarang");
        // $datatables->hide("id_company");
		$datatables->hide('i_status');
		$datatables->hide('label_color');
        $datatables->hide('e_level_name');
        $datatables->hide('label_color');
        // $datatables->hide('id_item');
		$datatables->hide('e_material_name');
        $datatables->hide('e_product_wipname');
		$datatables->hide('i_level');

        return $datatables->generate();
    }

    public function getId($isupplier, $barang, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku)
    {
        $idcompany = $this->session->userdata("id_company");
        return $this->db->query("SELECT id 
                        FROM tr_supplier_materialprice 
                        WHERE i_supplier = '$isupplier' AND
                            i_material = '$barang' AND
                            v_price = '$harga' AND
                            i_satuan_konversi = '$isatuansupp' AND
                            v_harga_konversi = '$hargakonversi' AND
                            n_order = '$norder' AND
                            i_material_supplier = '$imaterialsupplier' AND
                            d_berlaku = '$dateberlaku' AND
                            id_company = '$idcompany'");
    }

    public function status($id)
    {
        $sql = "UPDATE tr_makloon_panel_item SET f_status = NOT f_status WHERE id = '$id'";
        return $this->db->query($sql);
    }
    
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status',$istatus);
        return $this->db->get()->row()->e_status_name;
    }
    public function bagian() {
        return $this->db->query("
				SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function getperiode(){
        return $this->db->query("SELECT i_periode FROM tm_fccutting WHERE i_status = '6' ");
    }

    public function get_list_panel_item($id_company, $q='')
    {
        $sql = <<<SQL
            SELECT a.id, b.i_product_wip, b.e_product_wipname, d.i_color, d.e_color_name, e.i_size,
                c.i_material, c.e_material_name, a.bagian, f.e_satuan_name
            FROM tm_panel_item a
            INNER JOIN tr_product_wip b ON b.id = a.id_product_wip 
            INNER JOIN tr_product_base b2 ON b2.id = b.id_product_base
            INNER JOIN tr_material c ON c.id = a.id_material 
            INNER JOIN tr_color d ON d.i_color = b2.i_color AND d.id_company = b2.id_company 
            LEFT JOIN tr_size e ON e.id = b2.id_size
            LEFT JOIN tr_satuan f ON f.i_satuan_code = b2.i_satuan_code AND f.id_company = b2.id_company
            WHERE b.id_company = '$id_company' AND (
                a.i_panel ILIKE '%$q%' OR
                b.i_product_wip ILIKE '%$q%' OR
                b.e_product_wipname ILIKE '%$q%' OR
                d.i_color ILIKE '%$q%' OR
                d.e_color_name ILIKE '%$q%' OR
                c.i_material ILIKE '%$q%' OR
                c.e_material_name ILIKE '%$q%' OR
                CONCAT(b.i_product_wip, ' ', e_color_name, ' ', e.i_size, ' ', a.bagian) ILIKE '%$q%' OR
                CONCAT(b.i_product_wip, ' ', e.i_size, ' ', a.bagian) ILIKE '%$q%' OR
                CONCAT(b.i_product_wip, ' ', a.bagian, ' ', c.e_material_name) ILIKE '%$q%' OR
                CONCAT(b.i_product_wip, ' ', c.e_material_name) ILIKE '%$q%'
            )
            ORDER BY 2 ASC
            LIMIT 50;
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_supplier($id_company, $q='')
    {
        /**@ref tr_supplier_group */
        $tipe_makloon = 'KTG02';

        $sql = <<<SQL
                SELECT id, i_supplier, e_supplier_name, f_pkp, i_type_pajak
                FROM tr_supplier 
                WHERE id_company = '$id_company'
                    AND f_status = 't'
                    AND i_supplier_group = '$tipe_makloon'
                    AND (
                        i_supplier ilike '%$q%' OR
                        e_supplier_name ilike '%$q%'
                    )
                ORDER BY e_supplier_name ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_supplier_name($isupplier, $idcompany)
    {
        $sql = <<<SQL
                SELECT
                    a.i_supplier,
                    a.e_supplier_name,
                    a.f_pkp,
                    a.i_type_pajak,
                b.e_type_pajak_name
                FROM tr_supplier a
                INNER JOIN  tr_type_pajak b ON (a.i_type_pajak = b.i_type_pajak)
                WHERE i_supplier = '$isupplier' 
                    AND id_company = '$idcompany'
        SQL;
        
        return $this->db->query($sql, false);
    }

    public function get_supplier($id_supplier)
    {
        $sql = "SELECT * FROM tr_supplier WHERE id = '$id_supplier'";
        return $this->db->query($sql);
    }

    public function insert_header($id_supplier, $e_remark='', $i_status=null) 
    {
        /** default status FINAL APPROVE */
        if ($i_status == null) {
            $i_status = '6';
        }

        $data = [
            'id_supplier' => $id_supplier,
            'e_remark' => $e_remark,
            'i_status' => $i_status
        ];

        $this->db->insert('tr_makloon_panel', $data);
    }

    public function update_header($id, $id_supplier, $e_remark='') 
    {
        $data = [
            'id_supplier' => $id_supplier,
            'e_remark' => $e_remark
        ];

        $this->db->where('id', $id);
        $this->db->update('tr_makloon_panel', $data);
    }

    public function insert($id_supplier, $id_panel_item, $d_berlaku, $n_qty=0, $v_price, $e_remark='', $i_status=null, $id_type_makloon, $i_product_supplier=null)
    {
        /** default status FINAL APPROVE */
        if ($i_status == null) {
            $i_status = '1';
        }

        /** default id_company */        
        $data = [
            'id_supplier' => $id_supplier,
            'id_panel_item' => $id_panel_item,
            'd_berlaku' => $d_berlaku,
            'n_qty' => $n_qty,
            'v_price' => $v_price,
            'e_remark' => $e_remark,
            'i_status' => $i_status,
            'id_type_makloon' => $id_type_makloon,
            'id_company' => $this->id_company
        ];

        if ($i_product_supplier != null) {
            $data['i_product_supplier'] = strtoupper($i_product_supplier);
        }

        $on_conflict = " ON CONFLICT (id_supplier, id_type_makloon, id_panel_item, d_berlaku) DO UPDATE SET v_price=EXCLUDED.v_price, d_update=NOW(), i_product_supplier=EXCLUDED.i_product_supplier";
        $sql = $this->db->insert_string('tr_makloon_panel', $data). $on_conflict;
        $this->db->query($sql);
    }

    public function get_data($id)
    {
        $sql = <<<SQL
            SELECT a.id, g.e_supplier_name, h.e_material_name, c.i_panel,
                d.i_product_wip, d.e_product_wipname, e.e_color_name, f.i_size, c.bagian, h.i_material,
                a.v_price, a.d_berlaku, a.d_akhir, a.i_status, i.e_status_name, i.label_color,
                a.id AS id_item,
                REPLACE(j.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name, k.e_satuan_name, a.i_product_supplier
            FROM tr_makloon_panel a
            INNER JOIN tm_panel_item c ON c.id = a.id_panel_item
            INNER JOIN tr_product_wip d ON d.id = c.id_product_wip
            INNER JOIN tr_product_base d2 ON d2.id = d.id_product_base
            INNER JOIN tr_color e ON e.i_color = d2.i_color AND e.id_company = d2.id_company
            LEFT JOIN tr_size f ON f.id = d2.id_size
            INNER JOIN tr_supplier g ON g.id = a.id_supplier
            INNER JOIN tr_material h ON h.id = c.id_material
            INNER JOIN tr_status_document i ON i.i_status::INT = a.i_status
            INNER JOIN tr_type_makloon j ON j.id = a.id_type_makloon
            LEFT JOIN tr_satuan k ON k.i_satuan_code = d2.i_satuan_code AND k.id_company = d2.id_company
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function update_item($id, $d_berlaku, $v_price, $i_product_supplier=null)
    {
        $data = [
            'd_berlaku' => $d_berlaku,
            'v_price' => $v_price,
            'd_update' => 'now()'
        ];

        if ($i_product_supplier != null) {
            $data['i_product_supplier'] = strtoupper($i_product_supplier);
        }

        $this->db->where('id', $id);
        $this->db->update('tr_makloon_panel', $data);
    }

    public function changestatus($id,$istatus)
    {
    	$now = date('Y-m-d');
        if ($istatus=='3' || $istatus== '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from $this->table a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();
            if ($istatus == '3') {
            	if ($awal->i_approve_urutan - 1 == 0 ) {
            		$data = array(
	                    'i_status'  => $istatus,
                    );
            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
            	}
            	$this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6'){
                if ($awal->i_approve_urutan + 1 > $awal->n_urut ) {
            		$data = array(
	                    'i_status'  => $istatus,
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );

                    /** update harga barang yg lama */
                    $this->update_d_akhir_harga_lama($id);

            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
            	}
            	$this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','$this->table');", FALSE);
            }
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    public function change_status_item_by_header($id, $i_status) 
    {
        $sql = <<<SQL
            UPDATE tr_makloon_panel_item SET i_status = '$i_status' WHERE id_makloon_panel = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function get_makloon_type($id_supplier)
    {
        $sql = <<<SQL
            SELECT c.id, a.i_supplier, a.e_supplier_name, b.i_type_makloon, c.e_type_makloon_name  
            FROM tr_supplier a
            INNER JOIN tr_supplier_makloon b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company 
            INNER JOIN tr_type_makloon c ON c.i_type_makloon = b.i_type_makloon AND c.id_company = b.id_company 
            WHERE a.id = '$id_supplier'
        SQL;

        return $this->db->query($sql);
    }

    public function data_list_approval($folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter());
        $sql = <<<SQL
            SELECT a.id AS no, a.id, 
                b.e_supplier_name,
                CONCAT (ee.i_product_base, ' - ', ef.e_color_name, ' - ', eg.e_size_name, ' - ', c.bagian) AS product,
                f.e_satuan_name,
                a.v_price,
                a.d_berlaku
            FROM $this->table a
            INNER JOIN tr_supplier b ON b.id = a.id_supplier AND b.id_company = $this->id_company
            INNER JOIN tm_panel_item c ON c.id = a.id_panel_item
            INNER JOIN tr_product_wip d ON d.id = c.id_product_wip
            INNER JOIN tr_product_base ee ON ee.id = d.id_product_base
            INNER JOIN tr_color ef ON ef.i_color = ee.i_color AND ef.id_company = ee.id_company
            INNER JOIN tr_size eg ON eg.id = ee.id_size
            INNER JOIN public.tr_menu_approve e ON (
                    e.i_menu = '$this->i_menu' 
                    AND (e.i_level = '$this->i_level' OR '$this->i_level' = '1') /** level 1 is administrator */
                    AND e.n_urut = a.i_approve_urutan 
                )
            LEFT JOIN tr_satuan f ON f.i_satuan_code = ee.i_satuan_code AND f.id_company = ee.id_company
            WHERE b.id_company = $this->id_company AND a.i_status = '2' ORDER BY 1 DESC
        SQL;

        $datatables->query($sql);

        $datatables->add("action", function ($data) {
            $id = $data["id"];
            $data = "";
            $data .="<label class=\"custom-control custom-checkbox\">
                <input type='checkbox' data-id='$id' class='custom-control-input form-control cekbok'>
                <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>";
            return $data;
        });
        $datatables->hide("id");
        return $datatables->generate();
    }

    public function update_d_akhir_harga_lama($id)
    {
        /** current item */
        $sql = "SELECT * FROM tr_makloon_panel WHERE id = $id";
        $query = $this->db->query($sql);
        $src = $query->row();

        $id_supplier = $src->id_supplier;
        $id_type_makloon = $src->id_type_makloon;
        $id_panel_item = $src->id_panel_item;
        $d_berlaku = $src->d_berlaku;
        $d_before = date('Y-m-d', strtotime("$d_berlaku -1 days"));

        /** check data lama */
        $sql = <<<SQL
            SELECT * FROM tr_makloon_panel 
            WHERE id_supplier = $id_supplier 
                AND id_type_makloon = $id_type_makloon 
                AND id_panel_item = $id_panel_item
                AND d_berlaku <= '$d_berlaku'
                AND id <> $id
                AND d_akhir IS NULL
            ORDER BY d_berlaku DESC LIMIT 1
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            /** update tanggal akhir */
            $old_data = $query->row();

            if (strtotime($d_before) < strtotime($old_data->d_berlaku)) {
                $d_before = $old_data->d_berlaku;
            }

            $sql = "UPDATE tr_makloon_panel SET d_akhir = '$d_before' WHERE id = $old_data->id";
            $this->db->query($sql);
        }
    }

}
/* End of file Mmaster.php */
