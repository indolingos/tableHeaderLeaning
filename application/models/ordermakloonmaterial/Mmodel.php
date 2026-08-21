<?php
defined("BASEPATH") or exit("No direct script access allowed");

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmodel extends CI_Model
{
    private $TYPE_PACKING = '12';

    protected $table_header = 'tm_order_makloon_material';
    protected $table_detail = 'tm_order_makloon_material_item';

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
            WITH CTE AS (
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
                    coalesce(b.n_price, 0) AS n_price,
                    a.i_status,
                    f.i_level,
                    e.e_status_name,
                    g.e_level_name,
                    e.label_color AS label,
                    '$dfrom' as dfrom,
                    '$dto' as dto,
                    a.f_print,
                    a.n_print,
                    k.id_closing,
                    p.e_departement_name, a.n_revisi
                FROM $this->table_header a
                LEFT JOIN (
                    SELECT
                        id_document,
                        count(id_document) AS n_price
                    FROM $this->table_detail a
                    WHERE v_price = 0
                    GROUP BY 1
                    ORDER BY 1
                ) b ON b.id_document = a.id
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                LEFT JOIN tm_keluar_makloon r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon'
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
                LEFT JOIN tr_departement p ON p.i_departement = case when '1' = f.i_departement then f.i_departement when '1' = f.i_departement_jasa then f.i_departement_jasa else f.i_departement end
                WHERE a.i_status NOT IN ('5')
                AND a.id_company = $this->id_company $where
                ORDER BY a.d_document DESC, a.id DESC
            )
            SELECT
                nomor, id, i_document, d_document, e_type_makloon_name, i_document_ref, d_document_ref, e_bagian_name, e_supplier_name,
                n_price, i_status, i_level, e_status_name, e_level_name, label, dfrom, dto, f_print, n_print,
                id_closing, e_departement_name, n_revisi
            FROM CTE
            ORDER BY CASE WHEN i_status='2' THEN 0 ELSE 1 END, d_document DESC, id DESC
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit("e_status_name", function ($data) {
            $i_status = trim($data["i_status"]);
            $n_revisi = $data['n_revisi'];
            // if ($i_status == '2') {
            //     return '<div class="text-center"><span class="label label-' .
            //         $data["label"] .
            //         ' label-rouded">' .
            //         $data["e_status_name"] . ' ' . $data['e_level_name'] .
            //         "</span></div>";
            // } else {
            //     return '<div class="text-center"><span class="label label-' .
            //         $data["label"] .
            //         ' label-rouded">' .
            //         $data["e_status_name"] .
            //         "</span></div>";
            // }

            if ($i_status == '2') {
                /** tambah label revisi */
                $is_revisi = '';
                if ($n_revisi > 0) {
                    $is_revisi = ' Revisi';
                    /** 17 -> Revisi dokumen */
                    $data['label_color'] = $this->get_label_color('17');
                }
                $angka_revisi = ($n_revisi > 1) ? ' ke-' . $n_revisi : ' ';

                $departemen = ($data['e_departement_name'] == null) ? $data['e_bagian_name'] : $data['e_departement_name'];
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $departemen . $is_revisi . $angka_revisi;
            }
            return '<span class="label label-' . $data['label'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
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

        $datatables->edit('n_price', function ($data) {
            if ($data['n_price'] != '0') {
                $status = 'Harga Kosong : ('.$data['n_price'].')';
                $warna  = 'inverse';
                return '<div class="text-center"><span class="label label-' . $warna . ' label-rouded">' . $status . '</span></div>';
            }
        });

        $datatables->edit('e_type_makloon_name', function ($data) {
            $text = str_replace("MAKLOON", "", $data['e_type_makloon_name']);
            return trim($text);
        });

        $datatables->edit('d_document', function ($data) {
            return formatdmY($data['d_document']);
        });

        $datatables->edit('d_document_ref', function ($data) {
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

            if ($id_closing == null) {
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
                    // $action .= "<a href=\"#\" title='Print OM Versi 3' onclick='cetak_v3(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-danger fa-lg mr-2'></i></a>";
                }
            }

            if ($id_closing == null && ($i_status == 1 or $i_status == 2) && ($i_level == $this->i_level || $this->i_level == 1)) {
                /** refresh ulang jika status nya draft atau wait approve dan sesuai level approval */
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
        $datatables->hide('e_level_name');
        $datatables->hide('i_level');
        $datatables->hide('e_departement_name');
        $datatables->hide('n_revisi');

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
                /* if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status'  => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
                } */
                $data = array(
                    'i_status'  => $istatus,
                    'i_approve_urutan' => 1
                );
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6' && $this->is_harga_item_valid($id)
                /** validasi harga product sudah terisi */
            ) {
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
                LEFT JOIN tm_keluar_makloon r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon'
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
                    e.n_tax, d.jenis_pembelian, f.e_type_makloon_name, d.f_pkp, g.e_name AS e_name_approve,
                    p.data_json
                FROM $this->table_header a
                LEFT JOIN tm_keluar_makloon r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon'
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                LEFT JOIN tr_supplier d ON d.id = r1.id_supplier
                LEFT JOIN tr_tax_amount e ON COALESCE(r1.d_document) BETWEEN e.d_start AND e.d_finish
                LEFT JOIN tr_type_makloon f ON f.id = r1.id_type_makloon
                LEFT JOIN public.tm_user g ON g.username = a.e_approve AND g.id_company = a.id_company
                LEFT JOIN (
                        SELECT
                            id,
                            jsonb_agg(j.value) AS data_json
                        FROM (
                                SELECT $id AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                b.e_level_name,u.e_name,
                                                b.e_level_name||'_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_menu_approve a
                                INNER JOIN tr_level b ON b.i_level = a.i_level
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = $this->id_company
                                WHERE a.i_document = $id AND a.i_menu = '$this->i_menu'
                                UNION ALL
                                SELECT $id AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                'staff_spj', u.e_name,
                                                'staff_spj_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_order_makloon_material a
                                LEFT JOIN tm_spj o ON o.id_referensi_makloon = $id and o.e_table_name = 'tm_order_makloon_material'
                                LEFT JOIN tm_spb p ON p.id_referensi_makloon = $id AND p.tabel_reff_makloon = 'tm_order_makloon_material'
                                LEFT JOIN public.tm_user u ON u.username = coalesce(o.e_approve, p.e_approve_keuangan) AND u.f_status = 't' AND u.id_company = coalesce(o.id_company, p.id_company)
                                WHERE a.id = $id
                        ) t
                        CROSS JOIN LATERAL jsonb_array_elements(t.data_json::jsonb) j(value)
                        GROUP BY id
                ) p ON p.id = a.id
                WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    /** ini baca referensi SJ nya dari material keluar */
    // public function get_data_detail($id)
    // {
    //     $sql = <<<SQL
    //             SELECT
    //                 b.*, c.i_material, c.e_material_name, d.e_satuan_name,
    //                 r3.i_material AS i_material_masuk, r3.e_material_name AS e_material_name_masuk, r2.n_quantity_masuk, r4.e_satuan_name AS e_satuan_name_masuk,  b.e_remark,
    //                 UPPER(x.elem->>'e_nama_jasa') AS e_nama_jasa
    //             FROM $this->table_header a
    //             INNER JOIN $this->table_detail b ON b.id_document = a.id
    //             INNER JOIN tr_material c ON c.id = b.id_material
    //             INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
    //             LEFT JOIN tm_keluar_makloon r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon' AND r1.i_status = '6'
    //             LEFT JOIN tm_sj_makloon_keluar_masuk_item r2 ON r2.id_document = r1.id AND r2.id_material_keluar = b.id_material
    //             LEFT JOIN tr_material r3 ON r3.id = r2.id_material_masuk
    //             LEFT JOIN tr_satuan r4 ON r4.i_satuan_code = r3.i_satuan_code AND r4.id_company = r3.id_company
    //             LEFT JOIN tr_supplier s ON s.id = r1.id_supplier
    //             LEFT JOIN tr_type_makloon m ON m.id = r1.id_type_makloon
    //             LEFT JOIN LATERAL jsonb_array_elements(m.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = b.i_kode_jasa
    //             WHERE a.id = $id
    //     SQL;

    //     return $this->db->query($sql);
    // }

    /** ini baca referensi SJ nya dari material masuk */
    public function get_data_detail($id)
    {
        /** update 20250814, cek case dari SJ Makloon nya 1 material out tapi 2 material in */
        $sql = <<<SQL
                SELECT DISTINCT ON (b.id, b.id_document, b.id_document_ref, b.id_material)
                    b.*, c.i_material, c.e_material_name, d.e_satuan_name,
                    r3.i_material AS i_material_keluar, r3.e_material_name AS e_material_name_keluar, r2.id_material_keluar,
                    r11.n_quantity_keluar, /*b.n_quantity AS n_quantity_keluar, */
                    r4.e_satuan_name AS e_satuan_name_keluar,  b.e_remark,
                    UPPER(x.elem->>'e_nama_jasa') AS e_nama_jasa,
                    string_agg(r11.e_remark, ', ') AS e_remark_sj,
                    r11.id AS id_makloon_keluar_item, r2.n_urutan
                FROM $this->table_header a
                INNER JOIN $this->table_detail b ON b.id_document = a.id
                INNER JOIN tr_material c ON c.id = b.id_material
                INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                LEFT JOIN tm_keluar_makloon r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon' AND r1.i_status = '6'
                LEFT JOIN tm_sj_makloon_keluar_item r11 ON r11.id_document = r1.id
                LEFT JOIN tm_sj_makloon_keluar_masuk_item r2 ON r2.id_document = r1.id AND r2.n_urutan = r11.n_urutan AND r2.id_material_masuk = b.id_material
                LEFT JOIN tr_material r3 ON r3.id = r2.id_material_keluar
                LEFT JOIN tr_satuan r4 ON r4.i_satuan_code = r3.i_satuan_code AND r4.id_company = r3.id_company
                LEFT JOIN tr_supplier s ON s.id = r1.id_supplier
                LEFT JOIN tr_type_makloon m ON m.id = r1.id_type_makloon
                LEFT JOIN LATERAL jsonb_array_elements(m.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = b.i_kode_jasa
                WHERE a.id = $id /* AND r3.id IS NOT NULL <- material keluar tidak boleh kosong */
                GROUP BY 1,2,3,4,5,6,7,8,9,10,
                    c.i_material, c.e_material_name, d.e_satuan_name, r3.i_material, r3.e_material_name,
                    r2.id_material_masuk, r2.id_material_keluar, r4.e_satuan_name, x.elem, r11.id, r2.n_urutan
        SQL;

        $sql = "WITH CTE AS ($sql) SELECT * FROM CTE a ORDER BY id_makloon_keluar_item, n_urutan";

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
        $result = (int) $query->row()->max + 1;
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
        if ($query->num_rows() >= 1) {
            $result = $query->row();

            $sql = null;
            switch ($result->table_name) {
                case 'tm_keluar_makloon': {
                        $sql = "UPDATE tm_keluar_makloon SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";
                        break;
                    }

                case 'tm_sj_keluar_makloon_jasa': {
                        $sql = "UPDATE tm_sj_keluar_makloon_jasa SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";

                        /** proses tambahan dari OM unit/jasa */
                        /* batalkan generated dokumen STB Keluar Jasa dan STB Masuk Jasa */
                        $this->update_stb_keluar_masuk_makloon_jasa($id_document_generated = $id_document_ref, $e_table_name_generated = 'tm_sj_keluar_makloon_jasa', $i_status);
                        break;
                    }

                default:
                    break;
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

    public function get_label_color($i_status = '1')
    {
        $sql = "SELECT label_color FROM tr_status_document WHERE i_status = '$i_status'";
        $query = $this->db->query($sql);
        return @$query->row()->label_color ?? 'info';
    }

    public function check_update_makloon_price($id)
    {
        $sql = <<<SQL
            WITH DOCUMENT AS (
                SELECT DISTINCT b.id_company, b.id_supplier, b.id_type_makloon, a.id_material
                FROM tm_order_makloon_material_item a
                INNER JOIN tm_order_makloon_material b ON b.id = a.id_document
                WHERE a.id_document = $id
            ),
            CTE as (
                select id, id_supplier, id_type_makloon, id_material, d_berlaku, d_akhir,
                (LEAD(d_berlaku) OVER (
                    PARTITION BY id_supplier, id_type_makloon, id_material ORDER BY d_berlaku asc
                ) - interval '1 days')::date AS next_d_berlaku
                from tr_makloon_material
                WHERE i_status = '6' AND d_akhir ISNULL
                AND id_company = (SELECT DISTINCT id_company FROM DOCUMENT)
                AND id_material IN (SELECT DISTINCT id_material FROM DOCUMENT)
                AND id_supplier IN (SELECT DISTINCT id_supplier FROM DOCUMENT)
                ORDER BY id_supplier, id_type_makloon, id_material, d_berlaku
            )
            UPDATE tr_makloon_material a SET d_akhir = next_d_berlaku
            FROM (
                select *
                from cte
                WHERE next_d_berlaku IS NOT null
                ORDER BY 1
            ) b WHERE a.id = b.id
        SQL;

        return $this->db->query($sql);
    }

    public function update_stb_keluar_masuk_makloon_jasa($id_document_generated, $e_table_name_generated, $i_status)
    {
        $sql = <<<SQL
            UPDATE tm_stb_keluar_makloon_jasa SET i_status = '$i_status' WHERE id_document_generated = $id_document_generated AND e_table_name_generated = '$e_table_name_generated'
        SQL;
        $this->db->query($sql);

        $sql = <<<SQL
            UPDATE tm_stb_masuk_makloon_jasa SET i_status = '$i_status' WHERE id_document_generated = $id_document_generated AND e_table_name_generated = '$e_table_name_generated'
        SQL;
        $this->db->query($sql);
    }

    public function get_company_jasa($id)
    {
        $sql = <<<SQL
            SELECT DISTINCT * FROM (
                SELECT b.*, a.i_status
                FROM tm_spj a
                INNER JOIN public.company b ON b.id = a.id_company
                WHERE id_referensi_makloon = $id AND e_table_name = 'tm_order_makloon_material'
                UNION ALL
                SELECT b.*, a.i_status
                FROM tm_spb a
                INNER JOIN public.company b ON b.id = a.id_company
                WHERE id_referensi_makloon = $id AND tabel_reff_makloon = 'tm_order_makloon_material'
            ) a;
        SQL;

        return $this->db->query($sql);
    }

    public function get_company()
    {
        $sql = <<<SQL
            SELECT * FROM public.company WHERE id = $this->id_company
        SQL;

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
