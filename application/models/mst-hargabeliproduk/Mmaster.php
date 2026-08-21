<?php

defined("BASEPATH") or exit("No direct script access allowed");
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
 
    public $table = 'tr_supplier_product_price';
 
 
    function data($d_berlaku=null, $i_supplier, $i_menu, $folder, $f_active='f')
    {
        $datatables = new Datatables(new CodeigniterAdapter());
        if ($d_berlaku == null) {
            $d_berlaku = date('Y-m-d');
        }

        $where_supplier = "x.i_supplier=x.i_supplier";
        if ($i_supplier != "ALL" && strval($i_supplier) != '') {
            $where_supplier = "x.i_supplier='$i_supplier'";
        }

        $where_f_active = '';
        if ($f_active == 't') {
            $where_f_active = " AND a.d_akhir IS NULL AND a.f_status = 't'" ;
        }

        $sql = <<<SQL
            SELECT
                x.no,
                x.d_akhir_tmp,
                x.id_hargabarang,
                x.i_supplier,
                x.e_supplier_name,
                x.i_product_base,                
                x.e_product_basename||' - '||x.e_color_name||' - '||x.e_size_name AS e_product_basename,
                x.i_satuan_konversi,
                x.e_satuan_name,
                x.e_type_name,
                x.v_price,
                x.d_berlaku,
                x.d_akhir,
                '$d_berlaku' AS tanggal_berlaku,
                x.id_company,
                x.i_level, 
                x.e_level_name,
                x.e_departement_name,
                x.i_status, 
                x.e_status_name, 
                x.label_color,
                x.status,
                x.id_product_base
            FROM(
                    SELECT
                    ROW_NUMBER() OVER() AS NO,
                    CASE WHEN a.d_akhir IS NOT NULL THEN a.d_akhir ELSE '5000-01-01' END AS d_akhir_tmp,
                    a.id AS id_hargabarang,
                    a.i_supplier,
                    b.e_supplier_name,
                    c.i_product_base,
                    c.e_product_basename,
                    a.i_satuan_konversi,
                    d.e_satuan_name,
                    e.e_type_name,
                    a.v_price,
                    a.d_berlaku,
                    a.d_akhir,
                    a.id_company,
                    f.i_level, 
                    l.e_level_name,
                    p.e_departement_name,
                    a.i_status, 
                    a.i_product_base_supplier,
                    e_status_name, 
                    label_color, 
                    CASE WHEN a.f_status = TRUE 
                        THEN 'Aktif' 
                        ELSE  'Tidak Aktif' 
                    END AS status,
                    a.id_product_base,
                    cc.e_color_name, cd.e_size_name
                    FROM $this->table a 
                    INNER JOIN tr_status_document h ON (h.i_status = a.i_status)
                    LEFT JOIN tr_supplier b ON a.i_supplier = b.i_supplier AND a.id_company = b.id_company
                    LEFT JOIN tr_product_base c ON c.id = a.id_product_base
                    LEFT JOIN tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company AND cc.f_status = 't'
                    LEFT JOIN tr_size cd ON cd.id = c.id_size AND cd.f_status = 't'
                    LEFT JOIN tr_satuan d ON a.i_satuan_konversi = d.i_satuan_code AND a.id_company = d.id_company
                    LEFT JOIN tr_item_type e ON e.i_type_code = c.i_type_code AND a.id_company = e.id_company
                    LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
                    LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
                    LEFT JOIN public.tr_departement p ON (p.i_departement = f.i_departement)
                    WHERE
                        a.id_company = $this->id_company
                        AND a.i_status <> '5' $where_f_active
            ) AS x
            WHERE $where_supplier
            ORDER BY CASE WHEN x.i_status = '2' THEN 0 ELSE 1 END
        SQL;

        // var_dump($sql); die();

        $datatables->query($sql);

        $datatables->edit('e_supplier_name', function ($data) {
            $i_supplier = $data['i_supplier'];
            $supplier_name = $data['e_supplier_name'];
            return "$i_supplier - $supplier_name";
        });

        $datatables->edit("status", function ($data) use ($i_menu, $folder, $i_supplier) {
            $idhargabarang = trim($data["id_hargabarang"]);
            $kode = trim($data["i_product_base"]);
            $status = $data["status"];
            if ($status == "Aktif") {
                $warna = "success";
            } else {
                $warna = "danger";
            }
            $data = "";
            $data .= "<span class=\"label label-$warna\">$status</span>";

            /*
            if (check_role($i_menu, 3)) {
                // $data .= "<a href=\"#\" title='Update Status' onclick='status(\"$combine\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                $data .= "<a href=\"#\" title='Update Status' onclick='toggle_status(\"$idhargabarang\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
            } else {
                $data .= "<span class=\"label label-$warna\">$status</span>";
            }
            */

            return $data;
        });

		$datatables->edit('e_status_name', function ($data) {
			$i_status = $data['i_status'];
			if ($i_status == '2') {
				$data['e_status_name'] = $data['e_status_name']. ' '. $data['e_level_name']  ;
			}
            return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status_name'].'</span>';
        });

        $datatables->edit("v_price", function ($data) {
            return "Rp.".formatRoundOrInt($data["v_price"]);
        });

        $datatables->edit("d_akhir", function ($data) {
            $d_akhir = $data["d_akhir"];
            if ($d_akhir == "") {
                return "";
            } else {
                return date("d-m-Y", strtotime($d_akhir));
            }
        });

        $datatables->add("action", function ($data) use ($i_menu, $folder, $i_supplier) {
            $id = $data["id_hargabarang"];
            $id_product_base = $data["id_product_base"];
            $i_level = $data["i_level"];
            $i_status = $data["i_status"];
            $d_berlaku = $data["d_berlaku"];
            $dfrom = $data["tanggal_berlaku"];
            $i_supplier = $data["i_supplier"];
            $status = $data["status"]; 
            $data = "";
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$i_supplier/$id_product_base\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if (check_role($i_menu, 3) && ($i_status == '1' or $i_status == '3') && @$status == 'Aktif') {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/$i_supplier/$id_product_base/$d_berlaku/$i_supplier/$dfrom\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
            }
			if (check_role($i_menu, 7) && $i_status == '2') {
			    if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1) ) {
			        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$i_supplier/$id_product_base/$d_berlaku/$i_supplier/$dfrom\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
			    }
			} 

            return $data;
        });
        
        $datatables->hide("i_supplier");
        $datatables->hide("i_satuan_konversi");
        $datatables->hide("d_akhir_tmp");
        $datatables->hide("tanggal_berlaku");
        $datatables->hide("id_hargabarang");
        $datatables->hide("id_company");
		$datatables->hide('i_status');
		$datatables->hide('label_color');
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
		$datatables->hide('e_departement_name');
        $datatables->hide('id_product_base');

        return $datatables->generate();
    }

    function data_export($i_supplier = null, $f_active = false)
    {
        $dberlaku = date('Y-m-d');

        $where_supplier = "x.i_supplier=x.i_supplier";
        if ($i_supplier != "ALL" && strval($i_supplier) != '') {
            $where_supplier = "x.i_supplier='$i_supplier'";
        }

        $where_f_active = '';
        if ($f_active == 't') {
            $where_f_active = " AND a.d_akhir IS NULL AND a.f_status = 't'" ;
        }

        $sql = <<<SQL
            SELECT
                x.no,
                x.d_akhir_tmp,
                x.id_hargabarang,
                x.i_supplier,
                x.e_supplier_name,
                x.i_product_base,                
                x.e_product_basename,
                x.e_color_name,
                x.e_size_name,
                x.i_satuan_konversi,
                x.e_satuan_name,
                x.e_type_name,
                x.v_price,
                x.d_berlaku,
                x.d_akhir,
                x.d_berlaku,
                x.id_company,
                x.status,
                x.id_product_base,
                x.f_ppn, x.e_nama_kelompok, x.n_order, x.i_product_base_supplier, x.e_status_produksi
            FROM(
                    SELECT
                    ROW_NUMBER() OVER() AS NO,
                    CASE WHEN a.d_akhir IS NOT NULL THEN a.d_akhir ELSE '5000-01-01' END AS d_akhir_tmp,
                    a.id AS id_hargabarang,
                    a.i_supplier,
                    b.e_supplier_name,
                    c.i_product_base,
                    c.e_product_basename,
                    a.i_satuan_konversi,
                    d.e_satuan_name,
                    cf.e_type_name,
                    a.v_price,
                    a.d_berlaku,
                    a.d_akhir,
                    a.id_company,
                    a.i_status, 
                    a.i_product_base_supplier,
                    CASE WHEN a.f_status = TRUE 
                        THEN 'Aktif' 
                        ELSE  'Tidak Aktif' 
                    END AS status,
                    a.id_product_base,
                    cc.e_color_name, cd.e_size_name,
                    a.f_ppn,
                    ce.e_nama_kelompok,
                    a.n_order,
                    e.e_status_produksi
                    FROM $this->table a 
                    INNER JOIN tr_status_document h ON (h.i_status = a.i_status)
                    LEFT JOIN tr_supplier b ON a.i_supplier = b.i_supplier AND a.id_company = b.id_company
                    LEFT JOIN tr_product_base c ON c.id = a.id_product_base
                    LEFT JOIN tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company AND cc.f_status = 't'
                    LEFT JOIN tr_size cd ON cd.id = c.id_size AND cd.f_status = 't'
                    LEFT JOIN tr_kelompok_barang ce ON ce.i_kode_kelompok = c.i_kode_kelompok AND ce.id_company = c.id_company AND ce.f_status = 't'
                    LEFT JOIN tr_item_type cf ON cf.i_type_code = c.i_type_code AND cf.id_company = c.id_company AND cf.f_status = 't'
                    LEFT JOIN tr_satuan d ON a.i_satuan_konversi = d.i_satuan_code AND a.id_company = d.id_company
                    LEFT JOIN tr_status_produksi e on c.i_status_produksi = e.i_status_produksi
                    WHERE
                        a.id_company = $this->id_company
                        AND a.i_status <> '5' $where_f_active
            ) AS x
            WHERE $where_supplier
            ORDER BY e_supplier_name, e_nama_kelompok, e_type_name, i_product_base
        SQL;

        return $this->db->query($sql);
    }

    public function getId($isupplier, $barang, $harga, $isatuansupp, $hargakonversi, $norder, $imaterialsupplier, $dateberlaku)
    {
        $id_company = $this->session->userdata("id_company");
        return $this->db->query("SELECT id 
                        FROM $this->table 
                        WHERE i_supplier = '$isupplier' AND
                            i_material = '$barang' AND
                            v_price = '$harga' AND
                            i_satuan_konversi = '$isatuansupp' AND
                            v_harga_konversi = '$hargakonversi' AND
                            n_order = '$norder' AND
                            i_material_supplier = '$imaterialsupplier' AND
                            d_berlaku = '$dateberlaku' AND
                            id_company = '$id_company'");
    }

    public function toggle_status($id)
    {
       $sql = <<<SQL
            UPDATE $this->table SET f_status = NOT f_status WHERE id = $id
       SQL;
       
       return $this->db->query($sql);
    }

    public function get_list_supplier($q='', $id_company)
    {
        $sql = <<<SQL
            SELECT id, i_supplier, e_supplier_name, e_supplier_address, i_type_pajak, f_pkp, n_supplier_toplength, jenis_pembelian
            FROM tr_supplier a
            WHERE f_status = 't' AND id_company = $id_company AND id_company_erp IS NOT NULL
                AND (i_supplier ILIKE '%$q%' OR e_supplier_name ILIKE '%$q%')
                AND id_company_erp <> $id_company
                ORDER BY 2, 3
        SQL;
        return $this->db->query($sql, false);
    }

    public function supplier($q='', $id_company)
    {
        return $this->db->query(
            "
                              SELECT
                                 i_supplier,
                                 e_supplier_name,
                                 f_pkp,
                                 i_type_pajak
                              FROM
                                 tr_supplier 
                              WHERE
                                 id_company = '$id_company'
                              AND i_supplier_group = 'KTG01'
                              AND f_status = 't'
                              AND
                                 (
                                    i_supplier ilike '%$q=''%' 
                                    or e_supplier_name ilike '%$q=''%'
                                 )
                              ORDER BY
                                 e_supplier_name
                              ",
            false
        );
    }

    public function getkelompokbarang($isupplier, $id_company)
    {
        return $this->db->query(
            "
                            SELECT 
                              a.i_kode_kelompok,
                              c.e_nama_kelompok
                            FROM
                              tr_supplier_kelompokbarang a
                              LEFT JOIN tr_supplier b
                              ON (a.i_supplier = b.i_supplier and a.id_company = b.id_company)
                              LEFT JOIN tr_kelompok_barang c
                              ON (a.i_kode_kelompok = c.i_kode_kelompok and a.id_company = c.id_company)
                            WHERE 
                              a.i_supplier = '$isupplier'
                            AND
                              a.id_company = '$id_company'
                            ",
            false
        );
    }

    public function getjenisbarang($ikodekelompok, $id_company)
    {
        $this->db->select("i_type_code, e_type_name");
        $this->db->from("tr_item_type");
        $this->db->where("id_company", $id_company);
        if ($ikodekelompok != "AKB") {
            $this->db->where("i_kode_kelompok", $ikodekelompok);
        }
        $this->db->order_by("i_type_code");
        return $this->db->get();
    }

    public function get_product($q='', $i_supplier, $i_type_code='', $i_kode_kelompok='') 
    {
        $where_and = '';
        if (strval($i_type_code) != '') {
            $where_and .= "AND b.i_type_code IN ('$i_type_code')";
        }

        if (strval($i_kode_kelompok) != '') {
            $where_and .= "AND b.i_kode_kelompok IN ('$i_kode_kelompok')";
        }

        $sql = <<<SQL
            SELECT b.id, b.i_product_base, b.e_product_basename, bc.e_color_name, bd.e_size_name, b.i_satuan_code, be.e_satuan_name, c.e_nama_kelompok, d.e_type_name
            FROM tr_supplier a	
            INNER JOIN tr_product_base b ON b.id_company = a.id_company
                AND b.f_status = 't' AND b.i_kode_group_barang = '$this->I_KODE_GROUP_BARANG_JADI'
            INNER JOIN tr_color bc ON bc.i_color = b.i_color AND bc.id_company = b.id_company AND bc.f_status = 't'
            INNER JOIN tr_size bd ON bd.id = b.id_size AND bd.f_status = 't'
            INNER JOIN tr_satuan be ON be.i_satuan_code = b.i_satuan_code AND be.id_company = b.id_company AND be.f_status = 't'
            INNER JOIN tr_kelompok_barang c ON c.i_kode_kelompok = b.i_kode_kelompok AND c.id_company = b.id_company AND c.f_status = 't'
            INNER JOIN tr_item_type d ON d.i_type_code = b.i_type_code AND d.id_company = b.id_company AND d.f_status = 't'
            WHERE a.i_supplier = '$i_supplier' AND a.id_company = $this->id_company AND b.id_company = $this->id_company $where_and
                AND (b.i_product_base ILIKE '%$q%' OR b.e_product_basename ILIKE '%$q%' OR bc.e_color_name ILIKE '%$q%')
            ORDER BY 1 LIMIT 100
        SQL;
        // var_dump($sql);
        return $this->db->query($sql, false);
    }

    public function getnamasupplier($isupplier, $id_company)
    {
        return $this->db->query(
            "
                              SELECT
                                a.i_supplier,
                                a.e_supplier_name,
                                a.f_pkp,
                                a.i_type_pajak,
                                b.e_type_pajak_name
                              FROM
                                tr_supplier a
                                INNER JOIN 
                              	tr_type_pajak b 
                              	ON (a.i_type_pajak = b.i_type_pajak)
                              WHERE
                                i_supplier = '$isupplier' 
                                AND id_company = '$id_company'",
            false
        );
    }

    public function getinput(
        $ikodekelompok,
        $ikodejenis,
        $isupplier,
        $imaterial,
        $id_company
    ) {
        $where = "";
        if ($ikodejenis != "AJB") {
            $where .= " AND c.i_type_code = '$ikodejenis'";
        }

        if ($ikodekelompok != "AKB") {
            $where .= " AND d.i_kode_kelompok = '$ikodekelompok'";
        }
        if ($imaterial != "BRG") {
            $where .= " AND a.i_material = '$imaterial'";
        }

        if ($ikodejenis == "AJB") {
            $q = $this->db
                ->query(
                    "SELECT * FROM tr_material WHERE i_material = '$imaterial' AND id_company = '$id_company'",
                    false
                )
                ->row();
        }

        return $this->db->query(
            "                            
                        SELECT
                          a.i_material,
                          a.e_material_name,
                          a.i_satuan_code,
                          b.e_satuan_name,
                          a.i_kode_kelompok,
                          d.e_nama_kelompok,
                          a.i_type_code,
                          c.e_type_name
                        FROM
                          tr_material a
                          LEFT JOIN tr_satuan b
                          ON (a.i_satuan_code = b.i_satuan_code and a.id_company = b.id_company)
                          LEFT JOIN tr_item_type c
                          ON (a.i_type_code = c.i_type_code and a.id_company = c.id_company)
                          LEFT JOIN tr_kelompok_barang d
                          ON (a.i_kode_kelompok = d.i_kode_kelompok and a.id_company = d.id_company)
                        WHERE 
                          a.id_company = '$id_company'
                        AND
                          a.i_material || '$isupplier' 
                          NOT IN (
                                  SELECT i_material || i_supplier FROM $this->table WHERE id_company = '$id_company' and f_status = 't')
                          AND a.f_status = 't'
                          $where  
                        ORDER BY a.i_material ASC
                        ",
            false
        );
    }

    public function getinputnew(
        $isupplier,
        $ikodekelompok,
        $ikodejenis
    ) {
        $where = "";
        if ($ikodejenis !=  '') {
            $where .= " AND a.i_type_code = '$ikodejenis'";
        }

        if ($ikodekelompok != '') {
            $where .= " AND a.i_kode_kelompok = '$ikodekelompok'";
        }

        return $this->db->query(
            "                            
                        SELECT
                          a.i_material,
                          a.e_material_name,
                          a.i_satuan_code,
                          b.e_satuan_name,
                          a.i_kode_kelompok,
                          d.e_nama_kelompok,
                          a.i_type_code,
                          c.e_type_name
                        FROM
                          tr_material a
                          LEFT JOIN tr_satuan b
                          ON (a.i_satuan_code = b.i_satuan_code and a.id_company = b.id_company)
                          LEFT JOIN tr_item_type c
                          ON (a.i_type_code = c.i_type_code and a.id_company = c.id_company)
                          LEFT JOIN tr_kelompok_barang d
                          ON (a.i_kode_kelompok = d.i_kode_kelompok and a.id_company = d.id_company)
                        WHERE 
                          a.id_company = '$this->id_company'
                        AND
                          a.i_material || '$isupplier' 
                          NOT IN (
                                  SELECT i_material || i_supplier FROM $this->table WHERE id_company = '$this->id_company' and f_status = 't')
                          AND a.f_status = 't'
                          $where  
                        ORDER BY a.i_material ASC
                        ",
            false
        );
    }

    public function getsatuan($q, $id_company)
    {
        return $this->db
            ->query(
                "SELECT i_satuan_code, e_satuan_name FROM tr_satuan WHERE id_company = '$id_company'  AND f_status='t' 
                    AND e_satuan_name ILIKE '%$q%'  ORDER BY e_satuan_name",
                false
            )
            ->result();
    }

    public function getrumus($satuan_awal, $satuan_akhir, $id_company)
    {
        return $this->db->query(
            "SELECT * FROM tr_konversi_satuan WHERE i_satuan_code = '$satuan_awal' AND i_satuan_code_konversi = '$satuan_akhir' AND id_company = '$id_company'",
            false
        );
    }

    public function insert($i_supplier, $id_product_base, $v_price, $i_satuan_code, $n_order, $i_product_base_supplier='', $d_berlaku, $f_ppn)
    {
        $id_company = $this->session->userdata("id_company");
        $dentry = date("Y-m-d");

        $sql = <<<SQL
            INSERT INTO $this->table (
                i_supplier, id_product_base, v_price, i_satuan_konversi, v_harga_konversi, n_order, i_product_base_supplier, 
                d_berlaku, f_ppn, id_company, d_entry, i_status
            ) 
            VALUES (
                '$i_supplier','$id_product_base','$v_price','$i_satuan_code','$v_price','$n_order','$i_product_base_supplier',
                '$d_berlaku','$f_ppn','$id_company','NOW()', '1'
            ) ON CONFLICT (
                id_company, i_supplier, id_product_base, d_berlaku, i_satuan_konversi
            ) DO UPDATE 
            SET v_price = excluded.v_price, 
            v_harga_konversi = excluded.v_harga_konversi,
            n_order = excluded.n_order,
            i_product_base_supplier = excluded.i_product_base_supplier,
            f_ppn = excluded.f_ppn,
            d_update = now();
        SQL;

        $this->db->query($sql, FALSE);
    }

    function cek_data($id)
    {
        return $this->db->query(
            "SELECT
                                a.*,
                                to_char(a.d_berlaku,'dd-mm-yyyy') as d_berlaku,
                                c.i_kode_kelompok,
                                f.e_nama_kelompok,
                                c.i_type_code,
                                g.e_type_name,
                                b.e_supplier_name,
                                b.f_pkp,
                                b.i_type_pajak,
                                c.i_product_base,
                                c.e_product_basename,
                                cc.e_color_name,
                                cd.e_size_name,
                                d.i_satuan_code,
                                h.e_satuan_name as satuan_perusahaan,
                                d.e_satuan_name,
                                f.e_nama_kelompok,
                                g.e_type_name
                              FROM
                                $this->table a
                                LEFT JOIN tr_supplier b ON (a.i_supplier = b.i_supplier and a.id_company = b.id_company)
                                LEFT JOIN tr_product_base c ON c.id = a.id_product_base
                                LEFT JOIN tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company AND cc.f_status = 't'
                                LEFT JOIN tr_size cd ON cd.id = c.id_size AND cd.f_status = 't'
                                LEFT JOIN tr_satuan d ON a.i_satuan_konversi = d.i_satuan_code and a.id_company = d.id_company AND d.f_status = 't'
                                LEFT JOIN tr_kelompok_barang f ON (c.i_kode_kelompok = f.i_kode_kelompok and a.id_company = f.id_company AND f.f_status = 't')
                                LEFT JOIN tr_item_type g ON (c.i_type_code = g.i_type_code AND c.id_company = g.id_company AND g.f_status = 't')
                                LEFT JOIN tr_satuan h ON (c.i_satuan_code = h.i_satuan_code and c.id_company = h.id_company AND c.f_status = 't')
                              WHERE a.id = '$id'
                              ORDER BY a.i_supplier, c.i_product_base
                              ",
            false
        );
    }

    public function update($id, $n_order, $v_price, $i_product_base_supplier, $d_akhir, $i_supplier=null, $d_berlaku=null) 
    {
        $data = [
            "v_price" => $v_price,
            "n_order" => $n_order,
            "i_product_base_supplier" => $i_product_base_supplier,
            "d_akhir" => $d_akhir,
            "d_update" => current_datetime(),
        ];

        if ($i_supplier != null) {
            $data['i_supplier'] = $i_supplier;             
        }

        if ($d_berlaku != null) {
            $data['d_berlaku'] = $d_berlaku;
        }

        $this->db->where("id", $id);
        $this->db->update($this->table, $data);
    }

    public function updatetglakhir(
        $id,
        $isupplier,
        $kodebrg,
        $harga,
        $isatuansupp,
        $hargakonversi,
        $norder,
        $imaterialsupplier,
        $fppn,
        $dateberlaku,
        $dateberlakusebelum,
        $id_company
    ) {
        $dakhir = date("Y-m-d", strtotime("-1 days", strtotime($dateberlaku))); //kurang tanggal sebanyak 1 hari

        $data = [
            "i_supplier" => $isupplier,
            "i_material" => $kodebrg,
            "v_price" => $harga,
            "i_satuan_konversi" => $isatuansupp,
            "v_harga_konversi" => $harga,
            "n_order" => $norder,
            'i_material_supplier' => $imaterialsupplier,
            "d_berlaku" => $dateberlaku,
            "f_ppn" => $fppn,
            "i_status" => '1',
            "id_company" => $id_company,
            "d_entry" => current_datetime(),
        ];
        $this->db->insert("$this->table", $data);

        $data2 = [
            "d_akhir" => $dakhir,
            "d_update" => current_datetime(),
        ];
        $this->db->where("i_material", $kodebrg);
        $this->db->where("i_supplier", $isupplier);
        $this->db->where("d_berlaku", $dateberlakusebelum);
        $this->db->where("id", $id);
        $this->db->where("id_company", $id_company);
        $this->db->update("$this->table", $data2);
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
    
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status',$istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function get_list_kategori($i_supplier, $q='')
    {
        $sql = <<<SQL
            SELECT c.e_nama_kelompok, string_agg(DISTINCT b.i_kode_kelompok, ',') i_kode_kelompok  
            FROM tr_supplier a	
            INNER JOIN tr_product_base b ON b.id_company = a.id_company_erp 
                AND b.f_status = 't' AND b.i_kode_group_barang = '$this->I_KODE_GROUP_BARANG_JADI'
            INNER JOIN tr_kelompok_barang c ON c.i_kode_kelompok = b.i_kode_kelompok 
                AND c.id_company = b.id_company AND c.f_status = 't'
            WHERE a.i_supplier = '$i_supplier' AND a.id_company = $this->id_company
                AND c.e_nama_kelompok ILIKE '%$q%'
            GROUP BY 1	
            ORDER BY 1 ASC 
        SQL;
        return $this->db->query($sql, false);
    }

    public function get_list_sub_kategori($i_supplier, $i_kode_kelompok='', $q='')
    {
        $sql = <<<SQL
            SELECT d.e_type_name, string_agg(DISTINCT d.i_type_code, ',') AS i_type_code
            FROM tr_supplier a	
            INNER JOIN tr_product_base b ON b.id_company = a.id_company_erp 
                AND b.f_status = 't' AND b.i_kode_group_barang = '$this->I_KODE_GROUP_BARANG_JADI'
            INNER JOIN tr_kelompok_barang c ON c.i_kode_kelompok = b.i_kode_kelompok 
                AND c.id_company = b.id_company AND c.f_status = 't'
            INNER JOIN tr_item_type d ON d.i_type_code = b.i_type_code 
                AND d.id_company = b.id_company AND d.f_status = 't'
            WHERE a.i_supplier = '$i_supplier' AND a.id_company = $this->id_company
                AND d.e_type_name ILIKE '%$q%'
                AND b.i_kode_kelompok IN ('$i_kode_kelompok')
            GROUP BY 1
            ORDER BY 1 ASC
        SQL;
        // var_dump($sql); die();
        return $this->db->query($sql, false);
    }

    /* referensi cutting schedule */

    public function getformat()
    {
        return $this->db->query("SELECT i_document FROM tm_schedule_new ORDER BY i_document DESC LIMIT 1");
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

    public function getdataitem($periode)
        {
            return $this->db->query("SELECT DISTINCT
            a.id_company,
            a.id_product_wip, 
            c.i_product_wip, 
            c.e_product_wipname,
            d.e_color_name,
            CASE 
                        WHEN sum(cast(e.f_bordir as int)) >= 1 AND sum(cast(e.f_print as int)) >= 1 AND sum(cast(e.f_quilting as int)) >= 1 THEN 'Print, Bordir, Quilting'
                        WHEN sum(cast(e.f_bordir as int)) >= 1 AND sum(cast(e.f_print as int)) >= 1 AND sum(cast(e.f_quilting as int)) < 1 THEN 'Print, Bordir'
                        WHEN sum(cast(e.f_bordir as int)) >= 1 AND sum(cast(e.f_print as int)) < 1 AND sum(cast(e.f_quilting as int)) < 1 THEN 'Bordir'
                        WHEN sum(cast(e.f_bordir as int)) < 1 AND sum(cast(e.f_print as int)) < 1 AND sum(cast(e.f_quilting as int)) < 1 THEN ''
                        WHEN sum(cast(e.f_bordir as int)) < 1 AND sum(cast(e.f_print as int)) >= 1 AND sum(cast(e.f_quilting as int)) >= 1 THEN 'Print, Quilting'
                        WHEN sum(cast(e.f_bordir as int)) < 1 AND sum(cast(e.f_print as int)) < 1 AND sum(cast(e.f_quilting as int)) >= 1 THEN 'Quilting'
                        WHEN sum(cast(e.f_bordir as int)) < 1 AND sum(cast(e.f_print as int)) >= 1 AND sum(cast(e.f_quilting as int)) < 1 THEN 'Print'
                        WHEN sum(cast(e.f_bordir as int)) >= 1 AND sum(cast(e.f_print as int)) < 1 AND sum(cast(e.f_quilting as int)) >= 1 THEN 'Bordir, Quilting'
            END progress,
            COALESCE(sum(a.n_fc_cutting), 0) AS n_fc_cutting,
            COALESCE(sum(a.n_fc_perhitungan), 0) AS n_fc_perhitungan,
            COALESCE(sum(a.n_kondisi_stock), 0) AS n_kondisi_stock
            FROM tm_fccutting_item_new a
            INNER JOIN tm_fccutting b ON
            (a.id_forecast = b.id AND b.i_periode = '$periode')
            LEFT JOIN tr_product_wip c
            ON (c.id = a.id_product_wip)
            LEFT JOIN tr_color d
            ON (d.i_color = c.i_color AND d.id_company = '$this->id_company')
            INNER JOIN tr_product_wip_item e
            ON (e.id_product_wip = a.id_product_wip)
            GROUP BY a.id_company ,a.id_product_wip,c.i_product_wip ,c.e_product_wipname, d.e_color_name");
        }
    

    public function data_list_harga($folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter());
        $sql = <<<SQL
            SELECT a.id AS no, a.id, c.e_supplier_name, b.i_product_base,
                b.e_product_basename||' - '||bc.e_color_name||' - '||bd.e_size_name AS e_product_basename, 
                d.e_satuan_name, a.v_price
            FROM $this->table a
            INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
            INNER JOIN tr_color bc ON bc.i_color = b.i_color AND bc.id_company = b.id_company
            INNER JOIN tr_size bd ON bd.id = b.id_size
            INNER JOIN tr_supplier c ON (c.i_supplier = a.i_supplier AND a.id_company = c.id_company)
            INNER JOIN tr_satuan d ON (d.i_satuan_code = a.i_satuan_konversi AND a.id_company = d.id_company)
            INNER JOIN public.tr_menu_approve e ON (e.i_menu = '$this->i_menu' 
                AND e.i_departement = '$this->i_departement'
                AND e.n_urut = a.i_approve_urutan
                AND e.i_level = '$this->i_level'
                )
            INNER JOIN public.tr_level l ON l.i_level = e.i_level
            WHERE a.id_company = '$this->id_company' AND i_status = '2' 
            ORDER BY 1
        SQL;
        // var_dump($sql); die();
        $datatables->query($sql);

        $datatables->edit("v_price", function ($data) {
            return "Rp.".formatRoundOrInt($data["v_price"]);
        });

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

    

}
/* End of file Mmaster.php */
