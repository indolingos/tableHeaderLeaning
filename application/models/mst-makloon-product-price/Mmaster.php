<?php
defined("BASEPATH") or exit("No direct script access allowed");

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    private $table = 'produksi.tr_product_price_makloon';
    private $table_product = 'tr_product_base';
    private $table_material = 'tr_material';

    function data($id_company_customer = null, $f_active = 'f')
    {
        $folder = $this->global['folder'];
        $datatables = new Datatables(new CodeigniterAdapter());

        $where_and = '';

        if ($f_active == 't') {
            $where_and = " AND d_akhir IS NULL";
        }

        if (strval($id_company_customer) != 'ALL') {
            $where_and = " AND id_company_customer = $id_company_customer";
        }

        $sql = <<<SQL
            WITH CTE AS (
                    SELECT
                        a.id,
                        n.e_customer_name,
                        m.e_nama_jasa,
                        m.i_kode_jasa, 
                        concat (b.i_product_base, ' - ', b.e_product_basename, ' - ', c.e_color_name, ' ', d.e_size_name) AS e_product,
                        a.v_price,
                        a.d_berlaku,
                        a.d_akhir,
                        a.i_status,
                        i.e_status_name,
                        i.label_color,
                        j.i_level,
                        l.e_level_name,
                        '$this->i_menu' AS i_menu,
                        '$folder' AS folder
                    FROM produksi.tr_product_price_makloon a
                    INNER JOIN tr_product_base b ON	b.id = a.id_product_base AND a.table_name = 'tr_product_base'
                    INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
                    INNER JOIN tr_size d ON d.id = b.id_size
                    INNER JOIN tr_satuan e ON e.i_satuan_code = b.i_satuan_code AND e.id_company = b.id_company  
                    INNER JOIN tr_status_document i ON i.i_status = a.i_status
                    LEFT JOIN tr_menu_approve j ON a.i_approve_urutan = j.n_urut AND j.i_menu = '2010705'
                    LEFT JOIN public.tr_level l ON j.i_level = l.i_level
                    INNER JOIN tr_type_makloon_base m ON m.id = a.id_type_makloon_base
                    INNER JOIN tr_customer n ON n.id = a.id_customer
                    WHERE a.id_company = $this->id_company AND a.i_status NOT IN ('5') $where_and
                    UNION ALL 
                    SELECT
                        a.id,
                        n.e_customer_name,
                        m.e_nama_jasa,
                        m.i_kode_jasa, 
                        concat (b.i_material, ' - ', b.e_material_name) AS e_product,
                        a.v_price,
                        a.d_berlaku,
                        a.d_akhir,
                        a.i_status,
                        i.e_status_name,
                        i.label_color,
                        j.i_level,
                        l.e_level_name,
                        '$this->i_menu' AS i_menu,
                        '$folder' AS folder
                    FROM produksi.tr_product_price_makloon a
                    INNER JOIN tr_material b ON b.id = a.id_product_base AND a.table_name = 'tr_material'
                    INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company
                    INNER JOIN tr_status_document i ON i.i_status = a.i_status
                    LEFT JOIN tr_menu_approve j ON a.i_approve_urutan = j.n_urut AND j.i_menu = '2010705'
                    LEFT JOIN public.tr_level l ON j.i_level = l.i_level
                    INNER JOIN tr_type_makloon_base m ON m.id = a.id_type_makloon_base
                    INNER JOIN tr_customer n ON n.id = a.id_customer 
                    WHERE a.id_company = $this->id_company AND a.i_status NOT IN ('5') $where_and
            )
            SELECT id, e_customer_name, e_nama_jasa, i_kode_jasa, e_product,
                    v_price, d_berlaku, d_akhir, i_status, e_status_name, label_color,
                    i_level, e_level_name, i_menu, folder
            FROM CTE a		
            ORDER BY CASE WHEN a.i_status = '2' THEN '0' WHEN a.i_status = '17' THEN '1' ELSE '2' END, d_berlaku 
        SQL;
        // var_dump($sql); die();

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

        $datatables->edit("d_berlaku", function ($data) {
            return date('d-m-Y', strtotime($data['d_berlaku']));
        });

        $datatables->edit("d_akhir", function ($data) {
            if ($data['d_akhir'] == '') {
                return '';
            }
            return date('d-m-Y', strtotime($data['d_akhir']));
        });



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
                if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/\",\"#main\"); return false;'><i class='ti-check-box text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                }
            }
            if (check_role($i_menu, 4) && ($i_status != '4' && $i_status != '6' && $i_status != '9' && $i_status != '2')) {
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

    public function data_export($id_company_customer = null, $f_active = false)
    {
        $where_and = '';

        if ($f_active == 'true') {
            $where_and = " AND d_akhir IS NULL";
        }

        if (strval($id_company_customer) != 'ALL') {
            $where_and = " AND id_company_customer = $id_company_customer";
        }

        $sql = <<<SQL
                    SELECT
                        a.*,
                        n.e_customer_name,
                        m.i_type_makloon, m.e_type_makloon_name,
                        m.e_nama_jasa,
                        m.i_kode_jasa, 
                        -- concat (b.i_product_base, ' - ', b.e_product_basename, ' - ', c.e_color_name, ' ' , d.i_size) AS e_product,
                        b.i_product_base,
                        b.e_product_basename,
                        c.e_color_name,
                        d.e_size_name,
                        a.v_price,
                        a.d_berlaku,
                        a.d_akhir
                    FROM produksi.tr_product_price_makloon a
                    INNER JOIN tr_product_base b ON	b.id = a.id_product_base AND a.table_name = 'tr_product_base'
                    INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
                    INNER JOIN tr_size d ON d.id = b.id_size
                    INNER JOIN tr_satuan e ON e.i_satuan_code = b.i_satuan_code AND e.id_company = b.id_company
                    INNER JOIN tr_type_makloon_base m ON m.id = a.id_type_makloon_base
                    INNER JOIN tr_customer n ON n.id = a.id_customer
                    WHERE a.id_company = $this->id_company AND a.i_status NOT IN ('5') $where_and
                    UNION ALL 
                    SELECT
                        a.*,
                        n.e_customer_name,
                        m.i_type_makloon, m.e_type_makloon_name,
                        m.e_nama_jasa,
                        m.i_kode_jasa, 
                        -- concat (b.i_material, ' - ', b.e_material_name) AS e_product,
                        b.i_material as i_product_base,
                        b.e_material_name as e_product_basename,
                        '' as e_color_name,
                        '' as e_size_name,
                        a.v_price,
                        a.d_berlaku,
                        a.d_akhir
                    FROM produksi.tr_product_price_makloon a
                    INNER JOIN tr_material b ON b.id = a.id_product_base AND a.table_name = 'tr_material'
                    INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company
                    INNER JOIN tr_type_makloon_base m ON m.id = a.id_type_makloon_base
                    INNER JOIN tr_customer n ON n.id = a.id_customer 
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
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }
    public function bagian()
    {
        return $this->db->query("
				SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function getperiode()
    {
        return $this->db->query("SELECT i_periode FROM tm_fccutting WHERE i_status = '6' ");
    }

    public function get_list_product($q = '', $id_company_customer, $limit = null, $page = null)
    {
        $sql = <<<SQL
            SELECT a.id, a.i_product_base AS i_product, a.e_product_basename AS e_product, 
                c.i_color, c.e_color_name, 
                d.i_satuan_code, d.e_satuan_name,
                e.i_size, e.e_size_name, 'tr_product_base' AS table_name
            FROM tr_product_base a
            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company 
            INNER JOIN tr_satuan d ON d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company 
            INNER JOIN tr_size e ON e.id = a.id_size
            WHERE a.id_company = $id_company_customer AND a.i_kode_group_barang = 'GRB0003' AND a.f_status = 't'
                AND (
                    a.i_product_base ILIKE '%$q%' OR a.e_product_basename ILIKE '%$q%' OR e_color_name ILIKE '%$q%'
                        OR e_satuan_name ILIKE '%$q%'
                        OR i_size ILIKE '%$q%'
                        OR e_size_name ILIKE '%$q%'
                )
            UNION ALL
            SELECT a.id, a.i_material AS i_product, a.e_material_name AS e_product, 
                '' AS i_color, '' AS e_color_name, 
                d.i_satuan_code, d.e_satuan_name,
                '' AS i_size, '' AS e_size_name, 'tr_material' AS table_name
            FROM tr_material a
            INNER JOIN tr_satuan d ON d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
            WHERE a.id_company = $id_company_customer AND a.f_status = 't'
                AND (
                    a.i_material ILIKE '%$q%' OR a.e_material_name ILIKE '%$q%' 
                        OR e_satuan_name ILIKE '%$q%'
                )
        SQL;

        /** override SQL */
        $sql = <<<SQL
            WITH CTE AS ($sql)
            , HARGA AS (
                SELECT DISTINCT ON (id_company, id_customer, id_product_base, id_type_makloon_base, d_berlaku, table_name)
                    a.*, 
                    b.id_company_customer,
                    (a.d_berlaku + INTERVAL '1 days')::date AS d_berlaku_start
                FROM tr_product_price_makloon a 
                INNER JOIN tr_customer b ON b.id = a.id_customer
                WHERE a.id_company = $this->id_company AND a.f_status = 't' AND a.i_status = '6'
                    AND b.id_company_customer = $id_company_customer
                    ORDER BY d_berlaku DESC
            )
            SELECT DISTINCT a.*, COALESCE(b.d_berlaku_start::text, '') d_berlaku_start
            FROM CTE a
            LEFT JOIN HARGA b ON b.id_product_base = a.id AND b.table_name = a.table_name
        SQL;

        $limitquery = '';
        if ($limit != null && $page != null) {
            $offset = ($page > 1) ? $limit * ($page - 1) : 0;
            $limitquery = "LIMIT $limit OFFSET $offset";
        }

        return $this->db->query("SELECT * FROM ($sql) a ORDER BY 2, 3 ASC $limitquery");
    }

    public function get_product($cari, $limit = null, $page = null)
    {
        $limitquery = '';
        if ($limit != null && $page != null) {
            $offset = ($page > 1) ? $limit * ($page - 1) : 0;
            $limitquery = "LIMIT $limit OFFSET $offset";
        }
        return $this->db->query(
            "SELECT a.id, i_product_base||' - '||e_product_basename||' '||coalesce('['||e_color_name||']', '')||' '||coalesce('('||i_size||')', '') as text
            FROM tr_product_base a
            INNER JOIN tr_color b ON (
                b.i_color = a.i_color AND a.id_company = b.id_company
            )
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE a.id_company = '$this->id_company' AND (
                i_product_base ilike '%$cari%' 
                OR e_product_basename ilike '%$cari%'
                OR e_color_name ilike '%$cari%'
            ) AND a.f_status = 't' AND a.f_jasa = 't'
            ORDER BY 2
            $limitquery
        "
        );
    }

    public function get_list_customer($id_company, $q = '')
    {
        $sql = <<<SQL
                SELECT id, i_customer, e_customer_name, f_pkp, id_company_customer
                FROM tr_customer
                WHERE id_company = '$id_company'
                    AND id_company_customer IS NOT NULL
                    AND f_status = 't'
                    AND (
                        i_customer ilike '%$q%' OR
                        e_customer_name ilike '%$q%'
                    )
                ORDER BY e_customer_name ASC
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

    public function update_header($id, $id_supplier, $e_remark = '')
    {
        $data = [
            'id_supplier' => $id_supplier,
            'e_remark' => $e_remark
        ];

        $this->db->where('id', $id);
        $this->db->update('tr_makloon_wip', $data);
    }

    public function insert($id_company, $id_customer, $id_product, $id_type_makloon_base, $v_price, $d_berlaku, $table_name)
    {
        /* validasi constraint unique tapi status final approve */
        // $sql = <<<SQL
        //     SELECT * FROM $this->table WHERE 
        //     id_company=$id_company AND id_customer = $id_customer 
        //     AND id_product_base=$id_product AND id_type_makloon_base=$id_type_makloon_base
        //     AND d_berlaku='$d_berlaku' AND table_name='$table_name' AND i_status = '6'
        // SQL;
        // $query = $this->db->query($sql);
        // if ((int) $query->num_rows() >= 1) {
        //     $data = [
        //         'error' => [
        //             'message' => 'Sudah ada produk & jasa yang sama untuk tanggal berlaku yang sama!'
        //         ]
        //     ];
        //     echo json_encode($data);
        //     die();
        // }

        /** default status draft DDL */

        $data = [
            'id_company' => $id_company,
            'id_customer' => $id_customer,
            'id_product_base' => $id_product,
            'id_type_makloon_base' => $id_type_makloon_base,
            'v_price' => $v_price,
            'd_berlaku' => $d_berlaku,
            'table_name' => $table_name,
        ];

        $on_conflict = <<<SQL
            ON CONFLICT (id_company, id_customer, id_product_base, id_type_makloon_base, d_berlaku, table_name)
            DO NOTHING /*UPDATE SET v_price=EXCLUDED.v_price, d_update=NOW()*/
        SQL;
        $sql = $this->db->insert_string($this->table, $data) . $on_conflict;
        $this->db->query($sql);
    }

    public function get_data($id)
    {
        $sql = <<<SQL
            SELECT 
                a.*, n.e_customer_name, m.i_type_makloon, m.e_type_makloon_name, m.e_nama_jasa, m.i_kode_jasa,  concat (b.i_product_base, ' - ', b.e_product_basename, ' - ', c.e_color_name, ' ' , d.i_size) AS e_product,
                a.v_price, a.d_berlaku, a.d_akhir
            FROM produksi.tr_product_price_makloon a
            INNER JOIN tr_product_base b ON	b.id = a.id_product_base AND a.table_name = 'tr_product_base'
            INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
            INNER JOIN tr_size d ON d.id = b.id_size
            INNER JOIN tr_satuan e ON e.i_satuan_code = b.i_satuan_code AND e.id_company = b.id_company
            INNER JOIN tr_type_makloon_base m ON m.id = a.id_type_makloon_base
            INNER JOIN tr_customer n ON n.id = a.id_customer
            WHERE a.id = $id
            UNION ALL 
            SELECT
                a.*, n.e_customer_name, m.i_type_makloon, m.e_type_makloon_name, m.e_nama_jasa, m.i_kode_jasa,  concat (b.i_material, ' - ', b.e_material_name) AS e_product, 
                a.v_price, a.d_berlaku, a.d_akhir
            FROM produksi.tr_product_price_makloon a
            INNER JOIN tr_material b ON b.id = a.id_product_base AND a.table_name = 'tr_material'
            INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company
            INNER JOIN tr_type_makloon_base m ON m.id = a.id_type_makloon_base
            INNER JOIN tr_customer n ON n.id = a.id_customer
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function update_item($id, $d_akhir, $v_price, $d_berlaku)
    {
        $data = [
            'd_berlaku' => $d_berlaku,
            'd_akhir' => $d_akhir,
            'v_price' => $v_price,
            'd_update' => 'now()'
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    public function changestatus($id, $istatus)
    {
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from $this->table a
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
                    );

                    // /** update harga barang yg lama */
                    // $this->update_d_akhir_harga_lama($id);

                    /** auto insert harga ke pabrikan */
                    $this->auto_insert_tr_makloon_wip_or_material($id);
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
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);

        // if ($data['i_status'] == '6') {
        //     /** update harga barang yg lama */
        //     $this->update_d_akhir_harga_lama($id);
        // }
    }

    public function change_status_item_by_header($id, $i_status)
    {
        $sql = <<<SQL
            UPDATE tr_makloon_wip_item SET i_status = '$i_status' WHERE id_makloon_panel = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_type_makloon_base($q = '')
    {
        $sql = "SELECT * FROM tr_type_makloon_base WHERE f_status = 't' AND (i_type_makloon ILIKE '%$q%' OR e_type_makloon_name ILIKE '%$q%' OR i_kode_jasa ILIKE '%$q%' OR e_nama_jasa ILIKE '%$q%') ORDER BY e_type_makloon_name ASC";

        return $this->db->query($sql);
    }

    public function data_list_approval($folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter());
        $sql = <<<SQL
        WITH CTE AS (
            SELECT ROW_NUMBER() OVER() AS no, a.id, 
                g.e_customer_name, h.e_type_makloon_name,
                CONCAT (b.i_product_base, ' - ', b.e_product_basename, ' - ', c.e_color_name, ' ', d.i_size) AS e_product,
                dd.e_satuan_name,
                a.v_price,
                a.d_berlaku
            FROM $this->table a
            INNER JOIN tr_product_base b ON b.id = a.id_product_base AND a.table_name = 'tr_product_base'
            INNER JOIN tr_color c on c.i_color = b.i_color AND c.id_company = b.id_company
            INNER JOIN tr_size d ON d.id = b.id_size
            INNER JOIN tr_satuan dd on dd.i_satuan_code = b.i_satuan_code AND dd.id_company = b.id_company
            INNER JOIN public.tr_menu_approve e ON (
                    e.i_menu = '$this->i_menu' 
                    AND (e.i_level = '$this->i_level' OR '$this->i_level' = '1')
                    AND e.n_urut = a.i_approve_urutan 
                )
            INNER JOIN tr_customer g ON g.id = a.id_customer
            INNER JOIN tr_type_makloon_base h ON h.id = a.id_type_makloon_base
            WHERE a.id_company = $this->id_company AND a.i_status = '2'
            UNION ALL
            SELECT ROW_NUMBER() OVER() AS no, a.id, 
                g.e_customer_name, h.e_type_makloon_name,
                CONCAT (b.i_material, ' - ', b.e_material_name) AS e_product,
                dd.e_satuan_name,
                a.v_price,
                a.d_berlaku
            FROM $this->table a
            INNER JOIN tr_material b ON b.id = a.id_product_base AND a.table_name = 'tr_material'
            INNER JOIN tr_satuan dd on dd.i_satuan_code = b.i_satuan_code AND dd.id_company = b.id_company
            INNER JOIN public.tr_menu_approve e ON (
                    e.i_menu = '$this->i_menu' 
                    AND (e.i_level = '$this->i_level' OR '$this->i_level' = '1')
                    AND e.n_urut = a.i_approve_urutan 
                )
            INNER JOIN tr_customer g ON g.id = a.id_customer
            INNER JOIN tr_type_makloon_base h ON h.id = a.id_type_makloon_base
            WHERE a.id_company = $this->id_company AND a.i_status = '2'
            ORDER BY 2 DESC
        )
        SELECT no, id, e_customer_name, e_type_makloon_name, e_product, e_satuan_name, v_price, d_berlaku
        FROM CTE
        ORDER BY e_customer_name, d_berlaku, e_product
        SQL;

        $datatables->query($sql);

        $datatables->edit('v_price', function ($data) {
            return number_format($data['v_price'], 2);
        });

        $datatables->edit('d_berlaku', function ($data) {
            return date('d-m-Y', strtotime($data['d_berlaku']));
        });

        $datatables->add("action", function ($data) {
            $id = $data["id"];
            $data = "";
            $data .= "<label class=\"custom-control custom-checkbox\">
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

        $sql = <<<SQL
            WITH CT0 AS (
                SELECT id_product_base FROM tr_product_price_makloon WHERE id = $id           
            )
            ,CTE AS (
                SELECT id, id_customer, id_type_makloon_base, id_product_base, d_berlaku, d_akhir, 
                (LEAD(d_berlaku) OVER (PARTITION BY id_customer, id_type_makloon_base, id_product_base ORDER BY d_berlaku asc) - interval '1 days')::date AS next_d_berlaku
                FROM  tr_product_price_makloon 
                WHERE i_status = '6' AND d_akhir ISNULL AND id_company = $this->id_company 
                    AND id_product_base IN (SELECT id_product_base FROM CT0)
                ORDER BY id_customer, id_type_makloon_base, id_product_base, d_berlaku
            )
            UPDATE tr_product_price_makloon a SET d_akhir = next_d_berlaku 
            FROM (
                SELECT * FROM CTE WHERE next_d_berlaku IS NOT NULL
            ) b WHERE a.id = b.id;
        SQL;

        return $this->db->query($sql);

        // /** current item */
        // $sql = "SELECT * FROM $this->table WHERE id = $id";
        // $query = $this->db->query($sql);
        // $src = $query->row();

        // $id_customer = $src->id_customer;
        // $id_type_makloon_base = $src->id_type_makloon_base;
        // $id_product_base = $src->id_product_base;
        // $d_berlaku = $src->d_berlaku;
        // $d_before = date('Y-m-d', strtotime("$d_berlaku -1 days"));

        // /** check data lama */
        // $sql = <<<SQL
        //     SELECT * FROM $this->table 
        //     WHERE id_customer = $id_customer 
        //         AND id_type_makloon_base = $id_type_makloon_base 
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

        //     $sql = "UPDATE $this->table SET d_akhir = '$d_before' WHERE id = $old_data->id";
        //     $this->db->query($sql);
        // }
    }

    public function get_customer($id_company, $id_company_customer)
    {
        $sql = <<<SQL
            SELECT * FROM tr_customer WHERE id_company = $id_company AND id_company_customer=$id_company_customer
        SQL;

        return $this->db->query($sql);
    }

    public function auto_insert_tr_makloon_wip_or_material($id)
    {
        $sql = <<<SQL
            SELECT * FROM $this->table WHERE id = $id
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() <= 0) {
            return;
        }

        /* default i_status  = 2 or wait approve */
        $i_status_default = '2';

        $sql = null;
        $src = $query->row();
        switch ($src->table_name) {
            case $this->table_product: {
                    $sql = <<<SQL
                        INSERT INTO produksi.tr_makloon_wip (
                            id_supplier, id_type_makloon, id_product_base,
                            n_qty, v_price, d_berlaku, e_remark,
                            i_status, d_entry, i_product_supplier, id_company,
                            id_product_price_makloon
                        )
                        SELECT c.id AS id_supplier, e.id AS id_type_makloon, a.id_product_base, 
                            0 AS n_qty, a.v_price, a.d_berlaku, 'Generated by System (Input dari Jasa)',
                            '$i_status_default', NOW(), concat (f.i_product_base, d.i_kode_jasa) AS i_product_supplier,	b.id_company_customer,
                            $id
                        FROM tr_product_price_makloon a
                        INNER JOIN tr_customer b ON b.id = a.id_customer 
                        INNER JOIN tr_supplier c ON c.id_company = b.id_company_customer 
                            AND c.id_company_erp = b.id_company  
                        INNER JOIN tr_type_makloon_base d ON d.id = a.id_type_makloon_base 
                        INNER JOIN tr_type_makloon e ON e.id_type_makloon_base = d.id AND e.id_company = b.id_company_customer AND e.f_status = TRUE
                        INNER JOIN tr_product_base f ON f.id = a.id_product_base	
                        WHERE a.id = $id AND a.table_name = '$this->table_product'
                        ON CONFLICT (id_supplier, id_type_makloon, id_product_base, d_berlaku, v_price, e_table_name) DO UPDATE SET id_product_price_makloon=$id;
                    SQL;
                    break;
                }

            case $this->table_material: {
                    $sql = <<<SQL
                        INSERT INTO produksi.tr_makloon_material (
                            id_supplier, id_type_makloon, id_material, d_berlaku,
                            n_qty, v_price, e_remark, i_status, d_entry,
                            i_product_supplier,	id_company,
                            id_product_price_makloon
                        )
                        SELECT c.id AS id_supplier, e.id AS id_type_makloon, a.id_product_base AS id_material, a.d_berlaku,
                            0 AS n_qty, a.v_price, 'Generated by System (Input dari Jasa)', '2', NOW(), 
                            concat (f.i_material, d.i_kode_jasa) AS i_product_supplier,	b.id_company_customer,
                            $id
                        FROM tr_product_price_makloon a
                        INNER JOIN tr_customer b ON b.id = a.id_customer 
                        INNER JOIN tr_supplier c ON c.id_company = b.id_company_customer 
                            AND c.id_company_erp = b.id_company  
                        INNER JOIN tr_type_makloon_base d ON d.id = a.id_type_makloon_base 
                        INNER JOIN tr_type_makloon e ON e.id_type_makloon_base = d.id AND e.id_company = b.id_company_customer AND e.f_status = TRUE
                        INNER JOIN tr_material f ON f.id = a.id_product_base
                        WHERE a.id = $id AND a.table_name = '$this->table_material'
                        ON CONFLICT (id_supplier, id_type_makloon, id_material, d_berlaku) DO UPDATE SET id_product_price_makloon=$id;
                    SQL;
                    break;
                }

            default:
                break;
        }

        // var_dump($sql); die();
        if ($sql != null) {
            $this->db->query($sql);
        }
    }

    public function is_final_approve($id)
    {
        $sql = <<<SQL
            SELECT i_status FROM $this->table WHERE id = $id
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

    public function get_data_customer()
    {
        $sql = <<<SQL
                SELECT i_customer, e_customer_name, f_pkp, n_customer_toplength, id
                FROM tr_customer WHERE id_company = $this->id_company AND f_status = 't'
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
                SELECT a.id, i_product_base, e_product_basename, e_color_name, e_size_name, a.i_satuan_code, e_satuan_name, 'tr_product_base' as table_name
                FROM tr_product_base a
                INNER JOIN tr_color b on b.i_color = a.i_color AND b.id_company = a.id_company
                LEFT JOIN tr_size c on c.id = a.id_size
                LEFT JOIN tr_satuan d on d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                UNION
                SELECT a.id, i_material, e_material_name, '-' as e_color_name, '-' as e_size_name, a.i_satuan_code, e_satuan_name, 'tr_material' as table_name
                FROM tr_material a
                LEFT JOIN tr_satuan d on d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                ORDER BY 1, 2 ASC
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
                    f.e_satuan_name,
                    'tr_product_base' as table_name
                FROM tr_product_base a
                INNER JOIN tr_color d ON d.i_color = a.i_color AND d.id_company = a.id_company
                LEFT JOIN tr_size e ON e.id = a.id_size
                LEFT JOIN tr_satuan f ON f.i_satuan_code = a.i_satuan_code AND f.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                union
                SELECT
                    a.i_material as i_product_base, a.e_material_name as e_product_basename,
                    '-' as i_color,
                    '-' as e_color_name,
                    '-' as e_size_name,
                    f.e_satuan_name,
                    'tr_material' as table_name
                FROM tr_material a
                LEFT JOIN tr_satuan f ON f.i_satuan_code = a.i_satuan_code AND f.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                ORDER BY 2 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_makloon()
    {
        $sql = <<<SQL
            SELECT replace(upper(a.e_type_makloon_name), 'MAKLOON ', '') e_type_makloon_name,
                upper(b.e_nama_jasa) e_nama_jasa, b.id AS id_type_makloon
            FROM tr_type_makloon a
            INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
            WHERE a.id_company = $this->id_company
                AND a.f_status = 't'
            ORDER BY 1, 2
        SQL;

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
