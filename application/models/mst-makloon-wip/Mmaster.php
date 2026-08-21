<?php
defined("BASEPATH") or exit("No direct script access allowed");
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public $STATUS_REVISI_DOKUMEN = '17';


    function data($d_berlaku=null, $id_supplier=null, $i_menu, $folder, $f_active='f')
    {
        $datatables = new Datatables(new CodeigniterAdapter());
        $id_company = $this->session->userdata("id_company");

        $where_d_berlaku = '';
        if ($d_berlaku != null) {
            $d_berlaku = date('Y-m-d', strtotime($d_berlaku));
            /* $where_d_berlaku = " AND a.d_berlaku::date >= '$d_berlaku'"; */
            $where_d_berlaku = " AND (a.d_berlaku::date >= '$d_berlaku' OR '$d_berlaku'::date BETWEEN a.d_berlaku::date AND COALESCE (a.d_akhir,'9999,09-09')::date)";
        }

        $where_f_active = '';
        if ($f_active == 't') {
            $where_f_active = " AND d_akhir IS NULL" ;
        }

        $where_supplier = '';
        if ($id_supplier != null and $id_supplier != 'ALL') {
            $where_supplier = " AND a.id_supplier = '$id_supplier'";
        }

        // $sql = <<<SQL
        //     SELECT a.id, g.e_supplier_name, REPLACE(m.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name,
        //         d.i_product_base, d.e_product_basename,
        //         e.e_color_name, f.i_size, a.v_price, a.d_berlaku, a.d_akhir, a.i_status,
        //         i.e_status_name, i.label_color, j.i_level, l.e_level_name,
        //         '$i_menu' as i_menu,
        //         '$folder' as folder
        //     FROM tr_makloon_wip a
        //     INNER JOIN tr_product_base d ON	d.id = a.id_product_base
        //     INNER JOIN tr_color e ON e.i_color = d.i_color	AND e.id_company = d.id_company
        //     LEFT JOIN tr_size f ON	f.id = d.id_size
        //     INNER JOIN tr_supplier g ON	g.id = a.id_supplier
        //     INNER JOIN tr_status_document i ON	i.i_status::INT = a.i_status
        //     LEFT JOIN tr_menu_approve j ON	a.i_approve_urutan = j.n_urut AND j.i_menu = '$i_menu'
        //     LEFT JOIN public.tr_level l ON	j.i_level = l.i_level
        //     INNER JOIN tr_type_makloon m ON m.id = a.id_type_makloon
        //     WHERE d.id_company = '$id_company' AND a.i_status NOT IN ('5')
        //         $where_supplier $where_f_active
        //     ORDER BY CASE WHEN a.i_status = '2' THEN '1' when a.i_status = '1' then '2' ELSE '3' END, d_berlaku
        // SQL;

        $sql = <<<SQL
            SELECT a.id, g.e_supplier_name, REPLACE(m.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name,
                COALESCE(d.i_product_base, dd.i_material) i_product_base,
                COALESCE(d.e_product_basename, dd.e_material_name) e_product_basename,
                e.e_color_name, f.i_size, a.v_price, a.d_berlaku, a.d_akhir, a.i_status,
                i.e_status_name, i.label_color, j.i_level, l.e_level_name,
                '$i_menu' as i_menu,
                '$folder' as folder
            FROM tr_makloon_wip a
            LEFT JOIN tr_product_base d ON d.id = a.id_product_base AND a.e_table_name = 'tr_product_base'
            LEFT JOIN tr_color e ON e.i_color = d.i_color	AND e.id_company = d.id_company
            LEFT JOIN tr_size f ON	f.id = d.id_size
            LEFT JOIN tr_material dd ON dd.id = a.id_product_base AND a.e_table_name = 'tr_material'
            INNER JOIN tr_supplier g ON	g.id = a.id_supplier
            INNER JOIN tr_status_document i ON	i.i_status::INT = a.i_status
            LEFT JOIN tr_menu_approve j ON	a.i_approve_urutan = j.n_urut AND j.i_menu = '$i_menu'
            LEFT JOIN public.tr_level l ON	j.i_level = l.i_level
            INNER JOIN tr_type_makloon m ON m.id = a.id_type_makloon
            WHERE a.id_company = '$id_company' AND a.i_status NOT IN ('5') AND a.d_berlaku < coalesce(a.d_akhir, '9999-09-09')
                $where_supplier $where_f_active
            ORDER BY CASE WHEN a.i_status = '2' THEN '1' when a.i_status = '1' then '2' ELSE '3' END, d_berlaku
        SQL;

        $datatables->query($sql, false);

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

        $datatables->edit("v_price", function ($data) {
            return number_format($data['v_price'], 2, ".", ",");
        });

        /* $datatables->edit("d_berlaku", function ($data) {
            return date('d-m-Y', strtotime($data['d_berlaku']));
        }); */

        $datatables->edit("d_akhir", function ($data) {
            if ($data['d_akhir'] == '') {
                return '';
            }
            // return date('d-m-Y', strtotime($data['d_akhir']));
            return $data['d_akhir'];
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
        // $datatables->hide('e_status_name');
        // $datatables->hide('id_item');
		// $datatables->hide('e_material_name');
        // $datatables->hide('e_product_wipname');
		$datatables->hide('i_level');
        $datatables->hide('e_level_name');

        return $datatables->generate();
    }

    public function data_export($id_supplier = null, $f_active = false)
    {
        $where_and = '';

        if ($f_active == 'true') {
            $where_and .= " AND d_akhir IS NULL";
        }

        if (strval($id_supplier) != 'ALL') {
            $where_and .= " AND a.id_supplier = '$id_supplier'";
        }

        $sql = <<<SQL
            SELECT a.id, a.d_berlaku, a.d_akhir, g.e_supplier_name, REPLACE(j.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name,
                b.i_product_base, b.e_product_basename, e.e_color_name, f.i_size,
                a.v_price, a.d_berlaku, a.i_status, i.e_status_name, i.label_color, s.e_satuan_name, a.i_product_supplier
            FROM tr_makloon_wip a
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_color e ON e.i_color = b.i_color AND e.id_company = b.id_company
            LEFT JOIN tr_size f ON f.id = b.id_size
            INNER JOIN tr_supplier g ON g.id = a.id_supplier
            INNER JOIN tr_status_document i ON i.i_status::INT = a.i_status
            INNER JOIN tr_type_makloon j ON j.id = a.id_type_makloon
            LEFT JOIN tr_satuan s ON s.i_satuan_code = b.i_satuan_code AND s.id_company = b.id_company
            WHERE a.id_company = $this->id_company AND a.i_status NOT IN ('5') $where_and
        SQL;

        return $this->db->query($sql);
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
        $sql = "UPDATE tr_makloon_wip_item SET f_status = NOT f_status WHERE id = '$id'";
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

    public function get_list_product($id_company, $q='')
    {
        $sql = <<<SQL
                SELECT
                    a.id, a.i_product_base, a.e_product_basename,
                    d.i_color,
                    d.e_color_name,
                    e.i_size,
                    f.e_satuan_name
                FROM tr_product_base a
                INNER JOIN tr_color d ON d.i_color = a.i_color AND d.id_company = a.id_company
                LEFT JOIN tr_size e ON e.id = a.id_size
                LEFT JOIN tr_satuan f ON f.i_satuan_code = a.i_satuan_code AND f.id_company = a.id_company
                WHERE a.id_company = '$id_company'
                    AND ( a.i_product_base ILIKE '%$q%'
                        OR a.e_product_basename  ILIKE '%$q%'
                        OR d.i_color ILIKE '%$q%'
                        OR d.e_color_name ILIKE '%$q%'
                        OR CONCAT(a.i_product_base, ' ', e_color_name, ' ', e.i_size, ' ') ILIKE '%$q%'
                        OR CONCAT(a.i_product_base, ' ', e.i_size, ' ') ILIKE '%$q%')
                ORDER BY 2 ASC
                LIMIT 50;
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product_makloon()
    {
        $where_and = '';
        if (!$this->is_company_jasa()) {
            $where_and = " AND a.id_company = $this->id_company ";
        }

        $sql = <<<SQL
                SELECT
                    a.i_product_base, a.e_product_basename,
                    d.i_color,
                    d.e_color_name,
                    e.e_size_name,
                    f.e_satuan_name
                FROM tr_product_base a
                INNER JOIN tr_color d ON d.i_color = a.i_color AND d.id_company = a.id_company
                LEFT JOIN tr_size e ON e.id = a.id_size
                LEFT JOIN tr_satuan f ON f.i_satuan_code = a.i_satuan_code AND f.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                ORDER BY 2 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product_penerimaan_jasa($id_company, $q='')
    {
        $sql = <<<SQL
                WITH CTE AS (
                    SELECT a.id, 'tr_product_base' AS e_table_name, b.e_color_name, e_size_name, d.short
                    FROM tr_product_base a
                    INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                    INNER JOIN tr_size c ON c.id = a.id_size
                    INNER JOIN public.company d ON d.id = a.id_company
                    WHERE a.f_status = 't' AND d.f_status = 't'
                    UNION ALL
                    SELECT a.id, 'tr_material' AS e_table_name, '' AS e_color_name, '' AS e_size_name, d.short
                    FROM tr_material a
                    INNER JOIN public.company d ON d.id = a.id_company
                    WHERE a.f_status = 't' AND d.f_status = 't'
                    ORDER BY 1
                )
                SELECT DISTINCT concat(d.short, ' - ',i_product_jasa) AS i_product_jasa, a.e_product_jasa_name, id_product, a.e_table_name, c.e_satuan_name, d.e_color_name, d.e_size_name
                FROM tm_penerimaan_order_item a
                INNER JOIN tm_penerimaan_order b ON b.id = a.id_document
                INNER JOIN tr_satuan c ON c.id = a.id_satuan
                INNER JOIN CTE d ON d.id = a.id_product AND d.e_table_name = a.e_table_name
                WHERE b.id_company = $id_company AND (
                    i_product_jasa ILIKE '%$q%' OR e_product_jasa_name ILIKE '%$q%'
                )
                ORDER BY i_product_jasa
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

    // public function insert_header($id_supplier, $e_remark='', $i_status=null)
    // {
    //     /** default status FINAL APPROVE */
    //     if ($i_status == null) {
    //         $i_status = '6';
    //     }

    //     $data = [
    //         'id_supplier' => $id_supplier,
    //         'e_remark' => $e_remark,
    //         'i_status' => $i_status
    //     ];

    //     $this->db->insert('tr_makloon_wip', $data);
    // }

    public function update_header($id, $id_supplier, $e_remark='')
    {
        $data = [
            'id_supplier' => $id_supplier,
            'e_remark' => $e_remark
        ];

        $this->db->where('id', $id);
        $this->db->update('tr_makloon_wip', $data);
    }

    public function insert($id_supplier, $id_product_base, $d_berlaku, $n_qty=0, $v_price, $e_remark='', $i_status=null, $id_type_makloon, $i_product_supplier=null, $e_table_name=null)
    {
        /** default status FINAL APPROVE */
        if ($i_status == null) {
            $i_status = '1';
        }

        /** default id_company */
        $data = [
            'id_supplier' => $id_supplier,
            'id_product_base' => $id_product_base,
            'd_berlaku' => $d_berlaku,
            'n_qty' => $n_qty,
            'v_price' => $v_price,
            'e_remark' => $e_remark,
            'i_status' => $i_status,
            'id_type_makloon' => $id_type_makloon,
            'id_company' => $this->id_company
        ];

        if ($i_product_supplier != null) {
            $data['i_product_supplier'] = $i_product_supplier;
        }

        if ($e_table_name != null) {
            $data['e_table_name'] = $e_table_name;
        }

        $on_conflict = " ON CONFLICT (id_supplier, id_type_makloon, id_product_base, d_berlaku, v_price, e_table_name) DO UPDATE SET v_price=EXCLUDED.v_price, d_update=NOW(), i_product_supplier=EXCLUDED.i_product_supplier, i_status='1', i_approve_urutan=1";
        $sql = $this->db->insert_string('tr_makloon_wip', $data). $on_conflict;
        $this->db->query($sql);
    }

    public function get_data($id)
    {
        // $sql = <<<SQL
        //     SELECT a.id, a.d_berlaku, a.d_akhir, g.e_supplier_name, REPLACE(j.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name,
        //         b.i_product_base, b.e_product_basename, e.e_color_name, f.i_size,
        //         a.v_price, a.d_berlaku, a.i_status, i.e_status_name, i.label_color, s.e_satuan_name, a.i_product_supplier
        //     FROM tr_makloon_wip a
        //     INNER JOIN tr_product_base b ON b.id = a.id_product_base
        //     INNER JOIN tr_color e ON e.i_color = b.i_color AND e.id_company = b.id_company
        //     LEFT JOIN tr_size f ON f.id = b.id_size
        //     INNER JOIN tr_supplier g ON g.id = a.id_supplier
        //     INNER JOIN tr_status_document i ON i.i_status::INT = a.i_status
        //     INNER JOIN tr_type_makloon j ON j.id = a.id_type_makloon
        //     LEFT JOIN tr_satuan s ON s.i_satuan_code = b.i_satuan_code AND s.id_company = b.id_company
        //     WHERE a.id = $id
        // SQL;

        $sql = <<<SQL
            SELECT a.id, a.d_berlaku, a.d_akhir, g.e_supplier_name, REPLACE(j.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name,
                COALESCE(b.i_product_base, bb.i_material) i_product_base,
                COALESCE(b.e_product_basename, bb.e_material_name) e_product_basename,
                e.e_color_name, f.i_size,
                a.v_price, a.d_berlaku, a.i_status, i.e_status_name, i.label_color, s.e_satuan_name, a.i_product_supplier,
                a.id_product_price_makloon, a.e_remark
            FROM tr_makloon_wip a
            LEFT JOIN tr_product_base b ON b.id = a.id_product_base AND a.e_table_name = 'tr_product_base'
            LEFT JOIN tr_color e ON e.i_color = b.i_color AND e.id_company = b.id_company
            LEFT JOIN tr_size f ON f.id = b.id_size
            LEFT JOIN tr_material bb ON bb.id = a.id_product_base AND a.e_table_name = 'tr_material'
            INNER JOIN tr_supplier g ON g.id = a.id_supplier
            INNER JOIN tr_status_document i ON i.i_status::INT = a.i_status
            INNER JOIN tr_type_makloon j ON j.id = a.id_type_makloon
            LEFT JOIN tr_satuan s ON s.i_satuan_code = COALESCE(b.i_satuan_code, bb.i_satuan_code) AND s.id_company = COALESCE(b.id_company, bb.id_company)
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
        $this->db->update('tr_makloon_wip', $data);
    }

    public function changestatus($id,$istatus)
    {
    	$now = date('Y-m-d');
        if ($istatus=='3' || $istatus== '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tr_makloon_wip a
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
                        'd_approve' => date('Y-m-d'),
                    );

                    // /** update harga barang yg lama */
                    // // $this->update_d_akhir_harga_lama($id);
                    // $this->update_harga_lama_all();

            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
            	}
            	$this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tr_makloon_wip');", FALSE);

                /** update panel item */
                // $sql = "UPDATE tr_makloon_wip_item SET i_status = '$istatus' WHERE id ='$id'";
                // $this->db->query($sql);
            }
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }

        /** reject harga dari generated hasil jasa */
        if ($istatus == '4') {
            if ($this->is_hasil_generated_jasa($id)) {
                $this->set_revisi_dokumen_jasa($id);
            }
        }

        $this->db->where('id', $id);
        $this->db->update('tr_makloon_wip', $data);
    }

    public function change_status_item_by_header($id, $i_status)
    {
        $sql = <<<SQL
            UPDATE tr_makloon_wip_item SET i_status = '$i_status' WHERE id_makloon_panel = '$id'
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
        // $sql = <<<SQL
        //     SELECT a.id AS no, a.id,
        //         b.e_supplier_name,
        //         CONCAT (c.i_product_base, ' - ', c.e_product_basename, ' - ', d.e_color_name) AS product,
        //         f.e_satuan_name,
        //         a.v_price,
        //         a.d_berlaku
        //     FROM tr_makloon_wip a
        //     INNER JOIN tr_supplier b ON b.id = a.id_supplier AND b.id_company = $this->id_company
        //     INNER JOIN tr_product_base c ON c.id = a.id_product_base
        //     INNER JOIN tr_color d on d.i_color = c.i_color AND d.id_company = c.id_company
        //     INNER JOIN public.tr_menu_approve e ON (
        //             e.i_menu = '$this->i_menu'
        //             AND (e.i_level = '$this->i_level' OR '$this->i_level' = '1') /** level 1 is administrator */
        //             AND e.n_urut = a.i_approve_urutan
        //         )
        //     LEFT JOIN tr_satuan f ON f.i_satuan_code = c.i_satuan_code AND f.id_company = c.id_company
        //     WHERE b.id_company = $this->id_company AND a.i_status = '2' ORDER BY 1 DESC
        // SQL;

        $sql = <<<SQL
            SELECT a.id AS no, a.id,
                b.e_supplier_name,
                CONCAT (
                        COALESCE(c.i_product_base, cc.i_material), ' - ',
                        COALESCE(c.e_product_basename, cc.e_material_name)
                    ) AS product,
                dd.e_type_makloon_name,
                f.e_satuan_name,
                a.v_price,
                a.d_berlaku
            FROM tr_makloon_wip a
            INNER JOIN tr_supplier b ON b.id = a.id_supplier AND b.id_company = $this->id_company
            LEFT JOIN tr_product_base c ON c.id = a.id_product_base AND a.e_table_name = 'tr_product_base'
            LEFT JOIN tr_color d on d.i_color = c.i_color AND d.id_company = c.id_company
            LEFT JOIN tr_material cc ON cc.id = a.id_product_base AND a.e_table_name = 'tr_material'
            INNER JOIN tr_type_makloon dd ON dd.id = a.id_type_makloon
            INNER JOIN public.tr_menu_approve e ON (
                    e.i_menu = '$this->i_menu'
                    AND (e.i_level = '$this->i_level' OR '$this->i_level' = '1') /** level 1 is administrator */
                    AND e.n_urut = a.i_approve_urutan
                )
            LEFT JOIN tr_satuan f ON f.i_satuan_code = COALESCE(c.i_satuan_code, cc.i_satuan_code) AND f.id_company = COALESCE(c.id_company, cc.id_company)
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
        if ($this->is_final_approve($id) == false) {
            return;
        }

        /** current item */
        $sql = "SELECT * FROM tr_makloon_wip WHERE id = $id";
        $query = $this->db->query($sql);
        $src = $query->row();

        $id_supplier = $src->id_supplier;
        $id_type_makloon = $src->id_type_makloon;
        $id_product_base = $src->id_product_base;

        $sql = <<<SQL
            WITH cte AS (
                SELECT id, id_supplier, id_type_makloon, id_product_base, d_berlaku, d_akhir,
                (LEAD(d_berlaku) OVER (
                    PARTITION BY id_supplier, id_type_makloon, id_product_base ORDER BY d_berlaku asc
                ) - interval '1 days')::date AS next_d_berlaku
                from tr_makloon_wip
                WHERE i_status = '6'
                AND id_product_base = $id_product_base
                AND id_supplier = $id_supplier
                AND id_type_makloon = $id_type_makloon
                ORDER BY id_supplier, id_type_makloon, id_product_base, d_berlaku
            )
            UPDATE tr_makloon_wip a SET d_akhir = next_d_berlaku FROM (
            select * from cte
            ) b WHERE a.id = b.id;
        SQL;
        // var_dump($sql); die();
        $this->db->query($sql);

        // $d_berlaku = $src->d_berlaku;
        // $d_before = date('Y-m-d', strtotime("$d_berlaku -1 days"));

        /** check data lama */
        // $sql = <<<SQL
        //     SELECT * FROM tr_makloon_wip
        //     WHERE id_supplier = $id_supplier
        //         AND id_type_makloon = $id_type_makloon
        //         AND id_product_base = $id_product_base
        //         AND d_berlaku <= '$d_berlaku'
        //         AND id <> $id
        //         AND d_akhir IS NULL
        //     ORDER BY d_berlaku DESC LIMIT 1
        // SQL;
        // $query = $this->db->query($sql);
        // if ($query->num_rows() >= 1) {
        //     /** update tanggal akhir */
        //     $old_data = $query->row();

        //     if (strtotime($d_before) < strtotime($old_data->d_berlaku)) {
        //         $d_before = $old_data->d_berlaku;
        //     }

        //     $sql = "UPDATE tr_makloon_wip SET d_akhir = '$d_before' WHERE id = $old_data->id";
        //     $this->db->query($sql);
        // }
    }

    public function is_hasil_generated_jasa($id)
    {
        $sql = <<<SQL
            SELECT id_product_price_makloon FROM tr_makloon_wip WHERE id = $id
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            if ((int) $result->id_product_price_makloon > 0) {
                return true;
            }
        }

        return false;
    }

    public function set_revisi_dokumen_jasa($id)
    {
        $sql = <<<SQL
            UPDATE tr_product_price_makloon SET i_status = '$this->STATUS_REVISI_DOKUMEN', i_approve_urutan = 1
            FROM (
                SELECT id_product_price_makloon
                FROM tr_makloon_wip WHERE id = $id
            ) x
            WHERE x.id_product_price_makloon = tr_product_price_makloon.id
        SQL;
        $this->db->query($sql);
    }

    public function is_unique_exists($id_supplier, $id_type_makloon, $id_product_base, $d_berlaku, $v_price, $e_table_name='tr_product_base', $i_status='6')
    {
        $sql = <<<SQL
            SELECT * FROM tr_makloon_wip
            WHERE id_supplier=$id_supplier AND id_type_makloon=$id_type_makloon AND id_product_base=$id_product_base
                AND d_berlaku = '$d_berlaku' AND v_price = $v_price AND e_table_name = '$e_table_name' AND i_status = '$i_status'
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return true;
        }
        return false;
    }

    public function update_harga_lama_all($id_product_base)
    {
        /*UPDATE TANGGAL BERLAKU HARGA MAKLOON BARANG WIP*/
        $sql = <<<SQL
                with cte as (
                    select id, id_supplier, id_type_makloon, id_product_base, d_berlaku, d_akhir,
                    (LEAD(d_berlaku) OVER (
                        PARTITION BY id_supplier, id_type_makloon, id_product_base ORDER BY d_berlaku asc
                    ) - interval '1 days')::date AS next_d_berlaku
                    from tr_makloon_wip
                    WHERE i_status = '6' AND d_akhir ISNULL AND id_company = $this->id_company AND id_product_base = $id_product_base
                    ORDER BY id_supplier, id_type_makloon, id_product_base, d_berlaku
                )
                UPDATE tr_makloon_wip a SET d_akhir = next_d_berlaku FROM (
                select * from cte
                ) b WHERE a.id = b.id;
        SQL;

        return $this->db->query($sql);
    }


    public function validasi_item_exists($id_supplier, $id_type_makloon, $id_product_base, $v_price, $d_berlaku, $e_table_name='tr_product_base')
    {
        if ($e_table_name=='tr_product_base') {
            $sql = <<<SQL
                SELECT a.id, b.i_product_base, c.e_color_name, d.e_size_name, a.v_price, a.d_berlaku
                FROM tr_makloon_wip a
                INNER JOIN tr_product_base b ON b.id = a.id_product_base
                INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
                LEFT JOIN tr_size d ON d.id = b.id_size
                WHERE id_supplier=$id_supplier
                    AND a.e_table_name = 'tr_product_base'
                    AND a.id_company = $this->id_company
                    AND id_type_makloon=$id_type_makloon
                    AND a.id_product_base=$id_product_base
                    AND v_price=$v_price
                    AND d_berlaku='$d_berlaku'
                    AND i_status NOT IN ('5', '9')
            SQL;
        }else{
            $sql = <<<SQL
                SELECT a.id, b.i_material AS i_product_base, '' AS e_color_name, '' AS e_size_name, a.v_price, a.d_berlaku
                FROM tr_makloon_wip a
                INNER JOIN tr_material b ON b.id = a.id_product_base
                WHERE id_supplier=$id_supplier
                    AND a.e_table_name = 'tr_material'
                    AND a.id_company = $this->id_company
                    AND id_type_makloon=$id_type_makloon
                    AND a.id_product_base=$id_product_base
                    AND v_price=$v_price
                    AND d_berlaku='$d_berlaku'
                    AND i_status NOT IN ('5', '9')
            SQL;
        }

        $query = $this->db->query($sql);
        return @$query->row() ?? null;
    }

    public function is_final_approve($id)
    {
        $sql = <<<SQL
            SELECT i_status FROM tr_makloon_wip WHERE id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->row()->i_status == '6') {
            return true;
        }
        return false;
    }

    public function is_company_jasa()
    {
        $sql = <<<SQL
            SELECT e_jenis_company FROM public.company WHERE id = $this->id_company
        SQL;

        $query = $this->db->query($sql);
        if (@$query->num_rows() >= 1 && $query->row()->e_jenis_company == $this->COMPANY_JASA) {
            return true;
        }
        return false;
    }

    public function get_list_makloon()
    {
        $sql = <<<SQL
            SELECT replace(upper(a.e_type_makloon_name), 'MAKLOON ', '') e_type_makloon_name,
                upper(b.e_nama_jasa) e_nama_jasa, a.id AS id_type_makloon
            FROM tr_type_makloon a
            INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
            WHERE a.id_company = $this->id_company
                AND a.f_status = 't'
            ORDER BY 1, 2
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_supplier()
    {
        $sql = <<<SQL
                SELECT i_supplier, e_supplier_name, f_pkp, i_type_pajak, n_supplier_toplength, jenis_pembelian, id
                FROM tr_supplier WHERE id_company = $this->id_company AND f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_data_product()
    {
        $where_and = '';
        if (!$this->is_company_jasa()) {
            $where_and = " AND a.id_company = $this->id_company ";
        }

        $sql = <<<SQL
                SELECT a.id, i_product_base, e_product_basename, e_color_name, e_size_name, a.i_satuan_code, e_satuan_name
                FROM tr_product_base a
                INNER JOIN tr_color b on b.i_color = a.i_color AND b.id_company = a.id_company
                INNER JOIN tr_size c on c.id = a.id_size AND c.f_status = 't'
                INNER JOIN tr_satuan d on d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_data_makloon()
    {
        $sql = <<<SQL
            SELECT replace(upper(a.e_type_makloon_name), 'MAKLOON ', '') e_type_makloon_name,
                upper(b.e_nama_jasa) e_nama_jasa, a.id AS id_type_makloon
            FROM tr_type_makloon a
            INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
            WHERE a.id_company = $this->id_company
                AND a.f_status = 't'
            ORDER BY 1, 2
        SQL;

        return $this->db->query($sql);
    }

    public function data_duplicate_check($params=[])
    {
        foreach ($params as $param) {
            $product = $param['i_product_base'] . '-' . $param['e_color_name'] . '-' . $param['e_size_name'] . '-' . $param['e_satuan_name'];
            $string_json = json_encode($param);
            /**
             * id_supplier, id_type_makloon, id_product_base, d_berlaku, v_price
             */
            $_sql = "('{$param['i_supplier']}','{$param['e_type_makloon_name']}','{$param['d_berlaku']}','{$param['v_price']}','{$product}','{$string_json}')";
            $_data_upload[] = $_sql;
        }
        $_data_upload = join(",", $_data_upload);

        $sql = <<<SQL
            WITH CTE (i_supplier, e_type_makloon_name, d_berlaku, v_price, product, string_json)
            AS (
                VALUES $_data_upload
            )
            , QUERY AS (
                SELECT DISTINCT c.i_supplier, b.product, d.e_type_makloon_name, a.d_berlaku, a.v_price, a.id
                FROM tr_makloon_wip a
                INNER JOIN (
                    SELECT a.id, CONCAT(a.i_product_base, '-', b.e_color_name, '-', c.e_size_name, '-', d.e_satuan_name) AS product
                    FROM tr_product_base a
                    INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                    INNER JOIN tr_size c ON c.id = a.id_size
                    INNER JOIN tr_satuan d ON d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
                    WHERE a.f_status = 't' AND c.f_status = 't' AND a.id_company = $this->id_company
                    ORDER BY 1
                ) b ON b.id = a.id_product_base
                INNER JOIN tr_supplier c ON c.id = a.id_supplier
                INNER JOIN tr_type_makloon d ON d.id = a.id_type_makloon
                WHERE i_status NOT IN ('5', '9') AND a.id_company = $this->id_company
            )
            SELECT DISTINCT ON (i_supplier, product, e_type_makloon_name, d_berlaku)
                a.*, b.id
            FROM CTE a
            LEFT JOIN QUERY b ON b.i_supplier = a.i_supplier
                AND b.product = a.product
                AND b.d_berlaku = a.d_berlaku::date
                AND b.v_price = a.v_price::numeric
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_harga_makloon_wip_exists($id_company)
    {
        $sql = <<<SQL
            SELECT concat(b.i_supplier, replace(upper(c.e_type_makloon_name), 'MAKLOON ', ''), d.i_product_base, e.e_color_name, f.e_size_name, g.e_satuan_name, a.v_price, a.d_berlaku) as key_value
            FROM tr_makloon_wip a
            INNER JOIN tr_supplier b on b.id = a.id_supplier
            INNER JOIN tr_type_makloon c on c.id = a.id_type_makloon
            INNER JOIN tr_product_base d on d.id = a.id_product_base
            INNER JOIN tr_color e on e.i_color = d.i_color AND e.id_company = d.id_company
            INNER JOIN tr_size f on f.id = d.id_size
            INNER JOIN tr_satuan g on g.i_satuan_code = d.i_satuan_code AND g.id_company = d.id_company
            WHERE a.id_company = $id_company AND a.i_status <> '5'
        SQL;

        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */
