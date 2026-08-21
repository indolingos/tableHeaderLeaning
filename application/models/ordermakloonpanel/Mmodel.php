<?php
defined("BASEPATH") or exit("No direct script access allowed");

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmodel extends CI_Model
{
    private $TYPE_PACKING = '12';

    protected $table_header = 'tm_order_makloon_panel';
    protected $table_detail = 'tm_order_makloon_panel_item';

    /** default satuan untuk jasa adalah bahan */
    public $DEFAULT_SATUAN = 'Bahan';

    public function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != "" && $dto != "") {
            $dfrom = date("Y-m-d", strtotime($dfrom));
            $dto = date("Y-m-d", strtotime($dto));
            $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter());        

        $sql = <<<SQL
                SELECT DISTINCT
                    a.id AS nomor,
                    a.id,
                    a.i_document,
                    a.d_document,
                    m.e_type_makloon_name,
                    COALESCE (r1.i_document) AS i_document_ref,
                    COALESCE (r1.d_document) AS d_document_ref,
                    initcap(s.e_bagian_name) AS e_bagian_name, 
                    initcap(d.e_supplier_name) AS e_supplier_name,
                    a.i_status,
                    f.i_level,
                    e.e_status_name,
                    g.e_level_name,
                    e.label_color AS label,
                    '$dfrom' as dfrom,
                    '$dto' as dto,
                    a.f_print,
                    a.n_print,
                    k.id_closing
                FROM $this->table_header a
                INNER JOIN $this->table_detail b ON b.id_document = a.id
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company 
                LEFT JOIN tm_keluar_makloon_qcset_new r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new'
                LEFT JOIN tr_bagian s ON s.i_bagian = COALESCE(r1.i_bagian) AND s.id_company = $this->id_company
                LEFT JOIN tr_type_makloon m ON m.id = r1.id_type_makloon
                LEFT JOIN tr_supplier d ON d.id = COALESCE(r1.id_supplier)
                LEFT JOIN tr_status_document e ON e.i_status = a.i_status
                LEFT JOIN tr_menu_approve f ON a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu'
                LEFT JOIN public.tr_level g ON f.i_level = g.i_level
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.i_status NOT IN ('5')
                AND a.id_company = $this->id_company $where
                ORDER BY a.d_document DESC, a.id DESC     
        SQL;
        
        $datatables->query($sql, FALSE);

        $datatables->edit("e_status_name", function ($data) {
            $i_status = trim($data["i_status"]);
            if ($i_status == '2') {
                return '<div class="text-center"><span class="label label-' .
                    $data["label"] .
                    ' label-rouded">' .
                    $data["e_status_name"] . ' ' . $data['e_level_name'] .
                    "</span></div>";
            } else {
                return '<div class="text-center"><span class="label label-' .
                    $data["label"] .
                    ' label-rouded">' .
                    $data["e_status_name"] .
                    "</span></div>";
            }
        });

        $datatables->edit('n_print', function ($data) {
            if ($data['n_print'] > 0) {
                $status = 'Sudah ' . $data['n_print'] . ' x';
                $warna  = 'info';
            } else {
                $status = 'Belum';
                $warna  = 'danger';
            }
            return '<div class="text-center"><span class="label label-' . $warna . ' label-rouded">' . $status . '</span></div>';
        });

        $datatables->edit('e_type_makloon_name', function($data) {        
            $text = str_replace("MAKLOON", "", $data['e_type_makloon_name']);
            return trim($text);
        });

        $datatables->edit('d_document', function($data) {
            return formatdmY($data['d_document']);
        });

        $datatables->edit('d_document_ref', function($data) {
            return formatdmY($data['d_document_ref']);
        });

        $datatables->add("action", function ($data) use ($folder, $i_menu) {
            $id = $data["id"];
            $i_status = $data["i_status"];
            $dfrom = $data["dfrom"];
            $dto = $data["dto"];
            $f_print = $data["f_print"];
            $id_closing = $data["id_closing"];
            $i_level  = $data['i_level'];

            $action = "";
            if (check_role($i_menu, 2)) {
                $action .= "<a href=\"#\" title='Lihat Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if($id_closing == null) {
                if (check_role($i_menu, 3) && $i_status != '5' && $i_status != '6' && $i_status != '9' && $i_status != '16' && ($i_level == $this->i_level)) {
                    $action .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                }

                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $action .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }

                if ($i_status == '6') {
                    $action .= "<a href=\"#\" title='Print OM' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-warning fa-lg mr-2'></i></a>";
                }
            }

            if ($id_closing == null && $i_status == 1) {
                /** refresh ulang jika status nya draft*/
                $action .= "<a href=\"#\" title='Refresh Ulang' onclick='generate_ulang(\"$id\"); return false;'><i class='ti-reload mr-2 text-danger fa-lg'></i></a>";
            }


            // if (check_role($i_menu, 5) && ($i_status == '6')) {                
            //     if ($f_print == 't') {
            //         $action .= "<a href=\"#\" title='Cetak Ulang' onclick='cetak_ulang(\"$id\"); return false;'><i class='ti-reload mr-3 text-danger fa-lg'></i></a>";
            //     } else {
            //         $action .= "<a href=\"#\" title='Print OM' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-warning fa-lg mr-2'></i></a>";
            //     }
            // }

            return $action;
        });
        
        $datatables->hide("label");
        $datatables->hide("dfrom");
        $datatables->hide("dto");
        $datatables->hide("i_status");
        $datatables->hide("id");
        $datatables->hide('id_closing');
        $datatables->hide('f_print');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');

        return $datatables->generate();
    }

    
    public function changestatus($id, $istatus)
    {
        /** tidak ada level approval */
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from $this->table_header a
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
            } else if ($istatus == '6' && $this->is_harga_item_valid($id) /** validasi harga product sudah terisi */) {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','$this->table_header');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }

        /* kondisi change status berefek ke SJ */
        if ($istatus == '4' || $istatus == '9') {
            $this->update_status_sj($id, $istatus, $this->i_level);
        }

        $this->db->where("id", $id);
        $this->db->update($this->table_header, $data);
    }

    public function updateprint($id)
    {
        $sql = "UPDATE $this->table_header SET f_print = TRUE, n_print = n_print + 1 WHERE id = $id";
        $this->db->query($sql, false);
    }

    public function get_data_header($id)
    {
        $sql = <<<SQL
                SELECT
                    a.*,
                    COALESCE (r1.i_document) AS i_document_ref,
                    COALESCE (r1.d_document) AS d_document_ref,
                    c.e_bagian_name, d.e_supplier_name,
                    (
                        trim(
                            replace(e_type_makloon_name, 'MAKLOON', '')
                        )
                    ) AS e_type_makloon_name_ref,
                    s.e_bagian_name AS e_bagian_name_ref
                FROM $this->table_header a
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company 
                LEFT JOIN tm_keluar_makloon_qcset_new r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new'
                LEFT JOIN tr_bagian s ON s.i_bagian = COALESCE(r1.i_bagian) AND s.id_company = $this->id_company
                LEFT JOIN tr_type_makloon m ON m.id = r1.id_type_makloon                
                LEFT JOIN tr_supplier d ON d.id = COALESCE(r1.id_supplier)
                WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_header_cetak($id)
    {
        $sql = <<<SQL
                SELECT
                    a.*,
                    COALESCE (r1.i_document) AS i_document_ref,
                    COALESCE (r1.d_document) AS d_document_ref,
                    c.e_bagian_name, d.e_supplier_name, d.e_supplier_address, d.e_supplier_city,
                    e.n_tax, d.jenis_pembelian, f.e_type_makloon_name, d.f_pkp, g.e_name AS e_name_approve
                FROM $this->table_header a
                LEFT JOIN tm_keluar_makloon_qcset_new r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new'
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company 
                LEFT JOIN tr_supplier d ON d.id = r1.id_supplier
                LEFT JOIN tr_tax_amount e ON COALESCE(r1.d_document) BETWEEN e.d_start AND e.d_finish
                LEFT JOIN tr_type_makloon f ON f.id = r1.id_type_makloon
                LEFT JOIN public.tm_user g ON g.username = a.e_approve AND g.id_company = a.id_company
                WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail($id)
    {
        $sql = <<<SQL
                SELECT
                    b.*, c.i_panel, c.bagian,
                    e.i_product_base, e.e_product_basename, e_satuan_name,
                    g.e_color_name, 
                    CASE 
                        WHEN COUNT(e2.id) > 1 THEN h.e_size_name
                        ELSE ''
                    END AS e_size_name,
                    i.i_material, i.e_material_name,
                    UPPER(x.elem->>'e_nama_jasa') AS e_nama_jasa
                FROM $this->table_header a
                INNER JOIN $this->table_detail b ON b.id_document = a.id
                INNER JOIN tm_panel_item c ON c.id = b.id_panel_item
                LEFT JOIN tr_product_wip d ON d.id = c.id_product_wip
                LEFT JOIN tr_product_base e ON e.id = d.id_product_base
                LEFT JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
                LEFT JOIN tr_color g ON g.i_color = e.i_color AND g.id_company = e.id_company
                LEFT JOIN tr_size h ON h.id = e.id_size
                LEFT JOIN tr_material i on i.id = c.id_material
                LEFT JOIN tm_keluar_makloon_qcset_new r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new' AND r1.i_status = '6'
                LEFT JOIN tr_supplier s ON s.id = r1.id_supplier
                LEFT JOIN tr_type_makloon m ON m.id = r1.id_type_makloon
                LEFT JOIN LATERAL jsonb_array_elements(m.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = b.i_kode_jasa
                /* kondisi tampilkan nama ukuran jika produk punya lebih dari 1 jenis ukuran */
                LEFT JOIN tr_size e2 ON e2.id_company = a.id_company AND e2.f_status = 't'
                WHERE a.id = $id
                GROUP BY b.id, c.i_panel, c.bagian, e.i_product_base, e.e_product_basename, f.e_satuan_name, g.e_color_name,
                    h.e_size_name, i.i_material, i.e_material_name, x.elem
                ORDER BY c.i_panel, c.bagian, e.i_product_base, e.e_product_basename
                
        SQL;

        return $this->db->query($sql);
    }


    public function runningnumber($thbl, $tahun)
    {        
        $prefix = "OM";
        $sql = <<<SQL
                SELECT max(substring(i_document, 9, 6)) AS max
                FROM $this->table_header
                WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                AND id_company = $this->id_company
                AND substring(i_document, 1, 2) = '$prefix'
                AND substring(i_document, 4, 2) = substring('$thbl',1,2)
        SQL;

        $query = $this->db->query($sql, false);
        $result = (int) $query->row()->max +1;
        $max = sprintf('%06d', $result);

        return "$prefix-$thbl-$max";
    }

    public function update_header($id, $d_document, $e_remark)
    {
        $data = [
            'd_document' => $d_document,
            'e_remark' => $e_remark,
            'd_update' => 'NOW()'
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function update_detail($id, $v_price_manual, $v_total, $v_diskon_1, $v_dpp, $v_dpp_new, $v_ppn, $v_netto, $e_remark)
    {
        $data = [
            'v_price_manual' => $v_price_manual,
            'v_total' => $v_total,
            'v_diskon_1' => $v_diskon_1,
            'v_diskon_total' => $v_diskon_1,
            'v_dpp' => $v_dpp,
            'v_dpp_new' => $v_dpp_new,
            'v_ppn' => $v_ppn,
            'v_netto' => $v_netto,
            'e_remark' => $e_remark
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_detail, $data);
    }

    public function update_header_total($id)
    {
        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail 
                WHERE id_document = $id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header.id;
        SQL;
        $this->db->query($sql);
    }

    public function cetak_ulang($id)
    {
        $sql = "UPDATE $this->table_header SET f_print = FALSE, i_status='1' WHERE id=$id";
        $this->db->query($sql);
    }

    public function check_generate_sj_makloon_finishing($dfrom, $dto)
    {
        require_once APPPATH . 'libraries/Generate_order_makloon_sj_makloon_finishing.php';
        $generator = new Generate_order_makloon_sj_makloon_finishing($this->id_company, $dfrom, $dto);
    }

    public function get_all_order($dfrom, $dto)
    {
        $sql = <<<SQL
            SELECT * FROM $this->table_header WHERE d_document BETWEEN '$dfrom' AND '$dto' AND i_status NOT IN ('5', '9');
        SQL;
        return $this->db->query($sql);
    }

    public function get_tablename($id)
    {
        $sql = "SELECT table_name FROM $this->table_header WHERE id = $id";
        return $this->db->query($sql)->row()->table_name ?? '';
    }

    public function is_harga_item_valid($id)
    {   
        $is_valid = false;

        $sql = <<<SQL
            SELECT a.id, a.id_document_ref, COUNT(*) FILTER (WHERE COALESCE(b.v_price_manual, 0) = 0) AS count_zero_price  
            FROM $this->table_header a
            INNER JOIN $this->table_detail b ON b.id_document = a.id
            WHERE a.id = $id
            GROUP BY 1, 2
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return $query->row()->count_zero_price == 0 ? true : false;
        }

        return $is_valid;
    }

    public function update_status_sj($id, $i_status, $i_level)
    {
        /** generate keterangan */
        $text_status = $this->get_text_status($i_status);
        $text_level = $this->get_text_level($i_level);
        $remark = '[' . ucwords($text_status) . " by " . ucwords($text_level) . ']';

        /** data OM */
        $sql = "SELECT * FROM $this->table_header WHERE id=$id";
        $query = $this->db->query($sql);
        if ($query->num_rows() >=1 ) {
            $result = $query->row();

            $sql = null;
            switch ($result->table_name) {
                case 'tm_keluar_makloon_qcset_new': {
                    $sql = "UPDATE tm_keluar_makloon_qcset_new SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";
                    break;
                }

                default: break;
            }

            if ($sql != null) {
                $this->db->query($sql);
            }
        }
    }

    public function get_text_status($i_status)
    {
        $sql = "SELECT * FROM tr_status_document WHERE i_status = '$i_status'";
        $query = $this->db->query($sql);
        return @$query->row()->e_status_name ?? '-';
    }

    public function get_text_level($i_level)
    {
        $sql = "SELECT * FROM public.tr_level WHERE i_level = '$i_level'";
        $query = $this->db->query($sql);
        return @$query->row()->e_level_name ?? '-';
    }

}
/* End of file Mmaster.php */
