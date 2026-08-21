<?php
defined("BASEPATH") or exit("No direct script access allowed");

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmodel extends CI_Model
{
    private $TYPE_PACKING = '12';

    protected $table_header = 'tm_order_makloon_barang_jadi';
    protected $table_detail = 'tm_order_makloon_barang_jadi_item';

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
                    a.table_name,
                    COALESCE (r1.i_document, r2.i_keluar_pengadaan, r3.i_keluar_qc, r4.i_document, r5.i_document, r6.i_document) AS i_document_ref,
                    COALESCE (r1.d_document, r2.d_keluar_pengadaan, r3.d_keluar_qc, r4.d_document, r5.d_document, r6.d_document) AS d_document_ref,
                    initcap(COALESCE(s.e_bagian_name, s4.e_bagian_name)) AS e_bagian_name, s.i_type,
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
                    COALESCE(m.e_type_makloon_name, mb.e_type_makloon_name) AS e_type_makloon_name,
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
                /* INNER JOIN $this->table_detail b ON b.id_document = a.id */
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                LEFT JOIN tm_keluar_makloon_packing r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_packing'
                LEFT JOIN tm_keluar_pengadaan r2 ON r2.id = a.id_document_ref AND a.table_name = 'tm_keluar_pengadaan'
                LEFT JOIN tm_keluar_qc r3 ON r3.id = a.id_document_ref AND a.table_name = 'tm_keluar_qc'
                LEFT JOIN tm_stb_material_cutting_new r4 ON r4.id = a.id_document_ref AND a.table_name = 'tm_stb_material_cutting_new'
                LEFT JOIN tm_keluar_makloon_qcset_new r5 ON r5.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new'
                LEFT JOIN tm_sj_keluar_makloon_jasa r6 ON r6.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                LEFT JOIN tr_bagian s ON s.i_bagian = COALESCE(r1.i_bagian, r2.i_bagian, r3.i_bagian, r4.i_bagian, r5.i_bagian) AND s.id_company = $this->id_company
                LEFT JOIN tr_bagian s2 ON s2.i_bagian = COALESCE(r2.i_tujuan, r3.i_tujuan) AND s2.id_company = COALESCE(r2.id_company_bagian, r3.id_company_tujuan)
                LEFT JOIN tr_bagian s4 ON s4.id = COALESCE(r4.id_bagian_tujuan, r6.id_bagian_pembuat)
                LEFT JOIN tr_bagian_supplier l ON l.id_bagian = COALESCE(s2.id, s4.id) AND l.id_company = $this->id_company
                LEFT JOIN tr_supplier d ON d.id = COALESCE(r1.id_supplier, l.id_supplier, r5.id_supplier, r6.id_supplier)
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
                LEFT JOIN tr_type_makloon_base mb ON mb.id = r6.id_type_makloon
                LEFT JOIN tr_type_makloon m ON m.id = COALESCE (a.id_type_makloon, r1.id_type_makloon, r5.id_type_makloon, s2.id_type_makloon_jasa)
                LEFT JOIN tr_departement p ON p.i_departement = case when '$this->i_departement' = f.i_departement then f.i_departement when '$this->i_departement' = f.i_departement_jasa then f.i_departement_jasa else f.i_departement end
                WHERE a.i_status NOT IN ('5')
                AND a.id_company = $this->id_company $where
                ORDER BY a.d_document DESC, a.id DESC
            )
            SELECT
                nomor, id, i_document, d_document, table_name, i_document_ref, d_document_ref, e_bagian_name, i_type,
                e_supplier_name, n_price, i_status, i_level, e_status_name, e_level_name, label, dfrom, dto, f_print, n_print,
                id_closing, e_type_makloon_name, e_departement_name, n_revisi
            FROM CTE
            ORDER BY CASE WHEN i_status='2' THEN 0 ELSE 1 END, d_document DESC, id DESC
        SQL;
        // var_dump($sql); die();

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
                    $data['label'] = $this->get_label_color('17');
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
                $status = 'Harga Kosong : (' . $data['n_price'] . ')';
                $warna  = 'inverse';
                return '<div class="text-center"><span class="label label-' . $warna . ' label-rouded">' . $status . '</span></div>';
            }
        });

        $datatables->edit('table_name', function ($data) {
            $table_name = $data['table_name'];
            $i_type = $data['i_type'];
            $e_type_makloon_name = $data['e_type_makloon_name'];
            if ($e_type_makloon_name != '') {
                $text_gudang = str_replace('MAKLOON', '', $e_type_makloon_name);
                return trim(ucwords(strtolower($text_gudang)));
            }

            $text_gudang = '';

            switch ($table_name) {
                case ($table_name == 'tm_keluar_makloon_packing'): {
                        $text_gudang = 'Pengisian';
                        if ((int)$i_type == $this->TYPE_PACKING) {
                            $text_gudang = 'Packing';
                        }
                        break;
                    }

                case ($table_name == 'tm_keluar_pengadaan'): {
                        $text_gudang = 'Jahit';
                        break;
                    }

                case ($table_name == 'tm_keluar_qc'): {
                        $text_gudang = 'Packing';
                        break;
                    }

                case ($table_name == 'tm_stb_material_cutting_new'): {
                        $text_gudang = 'Cutting';
                        break;
                    }

                default:
                    $text_gudang = $table_name;
                    break;
            }

            return $text_gudang;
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
                $action .= "<a href=\"#\" title='Lihat Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-2'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3) && $i_status != '5' && $i_status != '6' && $i_status != '9' && $i_status != '16' && ($i_level == $this->i_level)) {
                    $action .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                }

                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $action .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-2'></i></a>";
                    }
                }

                if ($i_status == '6') {
                    $action .= "<a href=\"#\" title='Print OM' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-warning fa-lg mr-2'></i></a>";
                }
            }

            if ($id_closing == null && ($i_status == 1 or $i_status == 2) && ($i_level == $this->i_level || $this->i_level == 1)) {
                /** refresh ulang jika status nya draft atau wait approve dan sesuai level approval */
                $action .= "<a href=\"#\" title='Refresh Ulang' onclick='generate_ulang(\"$id\"); return false;'><i class='ti-reload text-danger fa-lg'></i></a>";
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
        // $datatables->hide('n_print');
        // $datatables->hide('e_status_name');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_type');
        $datatables->hide('e_type_makloon_name');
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
            } else if (
                $istatus == '6' && $this->is_harga_item_valid($id)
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
        // $sql = <<<SQL
        //         SELECT
        //             a.*,
        //             COALESCE (r1.i_document, r2.i_keluar_pengadaan, r3.i_keluar_qc, r4.i_document) AS i_document_ref,
        //             COALESCE (r1.d_document, r2.d_keluar_pengadaan, r3.d_keluar_qc, r4.d_document) AS d_document_ref,
        //             c.e_bagian_name, d.e_supplier_name,
        //             COALESCE (
        //                     m.e_type_makloon_name,
        //                     CASE
        //                         WHEN a.table_name = 'tm_keluar_makloon_packing'
        //                         AND s.i_type = '$this->TYPE_PACKING' THEN 'Packing'
        //                         WHEN a.table_name = 'tm_keluar_qc' THEN 'Packing'
        //                         WHEN a.table_name = 'tm_keluar_makloon_packing' THEN 'Pengisian'
        //                         WHEN a.table_name = 'tm_keluar_pengadaan' THEN 'Jahit'
        //                         WHEN a.table_name = 'tm_stb_material_cutting_new' THEN 'Cutting'
        //                     END
        //                 ) AS e_type_makloon_name_ref,
        //             s.e_bagian_name AS e_bagian_name_ref
        //         FROM tm_order_makloon_barang_jadi a
        //         LEFT JOIN tm_keluar_makloon_packing r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_packing'
        //         LEFT JOIN tm_keluar_pengadaan r2 ON r2.id = a.id_document_ref AND a.table_name = 'tm_keluar_pengadaan'
        //         LEFT JOIN tm_keluar_qc r3 ON r3.id = a.id_document_ref AND a.table_name = 'tm_keluar_qc'
        //         LEFT JOIN tm_stb_material_cutting_new r4 ON r4.id = a.id_document_ref AND a.table_name = 'tm_stb_material_cutting_new'
        //         LEFT JOIN tr_bagian s ON s.i_bagian = COALESCE(r1.i_bagian, r2.i_bagian, r3.i_bagian, r4.i_bagian) AND s.id_company = $this->id_company
        //         LEFT JOIN tr_bagian s2 ON s2.i_bagian = COALESCE(r2.i_tujuan, r3.i_tujuan) AND s2.id_company = COALESCE(r2.id_company_bagian, r3.id_company_tujuan)
        //         LEFT JOIN tr_bagian s4 ON s4.id = r4.id_bagian_tujuan
        //         LEFT JOIN tr_bagian_supplier l ON l.id_bagian = COALESCE(s2.id, s4.id) AND l.id_company = $this->id_company
        //         LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
        //         LEFT JOIN tr_supplier d ON d.id = COALESCE(r1.id_supplier, l.id_supplier)
        //         LEFT JOIN tr_type_makloon m ON m.id = COALESCE (r1.id_type_makloon)
        //         WHERE a.id = $id
        // SQL;

        $sql = <<<SQL
                SELECT
                    a.*,
                    COALESCE (r1.i_document, r2.i_keluar_pengadaan, r3.i_keluar_qc, r4.i_document, r5.i_document, r6.i_document) AS i_document_ref,
                    COALESCE (r1.d_document, r2.d_keluar_pengadaan, r3.d_keluar_qc, r4.d_document, r5.d_document, r6.d_document) AS d_document_ref,
                    c.e_bagian_name, d.e_supplier_name,
                    COALESCE (
                            COALESCE(m.e_type_makloon_name, mb.e_type_makloon_name),
                            CASE
                                WHEN a.table_name = 'tm_keluar_makloon_packing'
                                AND s.i_type = '$this->TYPE_PACKING' THEN 'Packing'
                                WHEN a.table_name = 'tm_keluar_qc' THEN 'Packing'
                                WHEN a.table_name = 'tm_keluar_makloon_packing' THEN 'Pengisian'
                                WHEN a.table_name = 'tm_keluar_pengadaan' THEN 'Jahit'
                                WHEN a.table_name = 'tm_stb_material_cutting_new' THEN 'Cutting'
                            END
                        ) AS e_type_makloon_name_ref,
                    COALESCE(s.e_bagian_name, s4.e_bagian_name) AS e_bagian_name_ref,
                    coalesce(r6.e_remark, a.e_remark) AS e_remark
                FROM tm_order_makloon_barang_jadi a
                LEFT JOIN tm_keluar_makloon_packing r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_packing'
                LEFT JOIN tm_keluar_pengadaan r2 ON r2.id = a.id_document_ref AND a.table_name = 'tm_keluar_pengadaan'
                LEFT JOIN tm_keluar_qc r3 ON r3.id = a.id_document_ref AND a.table_name = 'tm_keluar_qc'
                LEFT JOIN tm_stb_material_cutting_new r4 ON r4.id = a.id_document_ref AND a.table_name = 'tm_stb_material_cutting_new'
                LEFT JOIN tm_keluar_makloon_qcset_new r5 ON r5.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new'
                LEFT JOIN tm_sj_keluar_makloon_jasa r6 ON r6.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                LEFT JOIN tr_bagian s ON s.i_bagian = COALESCE(r1.i_bagian, r2.i_bagian, r3.i_bagian, r4.i_bagian, r5.i_bagian) AND s.id_company = $this->id_company
                LEFT JOIN tr_bagian s2 ON s2.i_bagian = COALESCE(r2.i_tujuan, r3.i_tujuan) AND s2.id_company = COALESCE(r2.id_company_bagian, r3.id_company_tujuan)
                LEFT JOIN tr_bagian s4 ON s4.id = COALESCE(r4.id_bagian_tujuan, r6.id_bagian_pembuat)
                LEFT JOIN tr_bagian_supplier l ON l.id_bagian = COALESCE(s2.id, s4.id) AND l.id_company = $this->id_company
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                LEFT JOIN tr_supplier d ON d.id = COALESCE(r1.id_supplier, l.id_supplier, r5.id_supplier, r6.id_supplier)
                LEFT JOIN tr_type_makloon_base mb ON mb.id = r6.id_type_makloon
                LEFT JOIN tr_type_makloon m ON m.id = COALESCE (a.id_type_makloon, r1.id_type_makloon, r5.id_type_makloon, s2.id_type_makloon_jasa)
                WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_header_cetak($id)
    {
        $sql = <<<SQL
                SELECT
                    a.*,
                    COALESCE(r1.i_document, r2.i_keluar_pengadaan, r3.i_keluar_qc, r4.i_document, r5.i_document, r6.i_document) AS i_document_ref,
                    COALESCE(r1.d_document, r2.d_keluar_pengadaan, r3.d_keluar_qc, r4.d_document, r5.d_document, r6.d_document) AS d_document_ref,
                    c.e_bagian_name, d.e_supplier_name,
                    COALESCE(xx.e_type_makloon_name, m.e_type_makloon_name, mb.e_type_makloon_name) AS e_type_makloon_name,
                    COALESCE(s.e_bagian_name , s4.e_bagian_name)AS e_bagian_name_ref,
                    d.e_supplier_address,
                    d.e_supplier_city,
                    e.n_tax,
                    d.jenis_pembelian,
                    d.f_pkp,
                    n.e_name AS e_name_approve,
                    p.data_json
                FROM tm_order_makloon_barang_jadi a
                LEFT JOIN tm_keluar_makloon_packing r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_packing'
                LEFT JOIN tm_keluar_pengadaan r2 ON r2.id = a.id_document_ref AND a.table_name = 'tm_keluar_pengadaan'
                LEFT JOIN tm_keluar_qc r3 ON r3.id = a.id_document_ref AND a.table_name = 'tm_keluar_qc'
                LEFT JOIN tm_stb_material_cutting_new r4 ON r4.id = a.id_document_ref AND a.table_name = 'tm_stb_material_cutting_new'
                LEFT JOIN tm_keluar_makloon_qcset_new r5 ON r5.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_qcset_new'
                LEFT JOIN tm_sj_keluar_makloon_jasa r6 ON r6.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                LEFT JOIN tr_bagian s ON s.i_bagian = COALESCE(r1.i_bagian, r2.i_bagian, r3.i_bagian, r4.i_bagian, r5.i_bagian) AND s.id_company = $this->id_company
                LEFT JOIN tr_bagian s2 ON s2.i_bagian = COALESCE(r2.i_tujuan, r3.i_tujuan) AND s2.id_company = COALESCE(r2.id_company_bagian, r3.id_company_tujuan)
                LEFT JOIN tr_bagian s4 ON s4.id = COALESCE(r4.id_bagian_tujuan, r6.id_bagian_pembuat)
                LEFT JOIN tr_bagian_supplier l ON l.id_bagian = COALESCE(s2.id, s4.id) AND l.id_company = $this->id_company
                LEFT JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
                LEFT JOIN tr_supplier d ON d.id = COALESCE(r1.id_supplier, l.id_supplier, r5.id_supplier, r6.id_supplier)
                LEFT JOIN tr_tax_amount e ON COALESCE (r1.d_document,
                    r2.d_keluar_pengadaan,
                    r3.d_keluar_qc,
                    r4.d_document,
                    r5.d_document,
                    r6.d_document)  BETWEEN e.d_start AND e.d_finish
                LEFT JOIN tr_type_makloon m ON m.id = COALESCE (r1.id_type_makloon, r5.id_type_makloon, s2.id_type_makloon_jasa)
                LEFT JOIN public.tm_user n ON n.username = a.e_approve AND n.id_company = a.id_company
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
                                /*SELECT $id AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                'staff_spj', u.e_name,
                                                'staff_spj_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_menu_approve a
                                INNER JOIN tr_level b ON b.i_level = a.i_level
                                LEFT JOIN tm_spj o ON o.id_referensi_makloon = $id
                                LEFT JOIN public.tm_user u ON u.username = a.e_approve AND u.f_status = 't' AND u.id_company = o.id_company
                                WHERE a.i_document = o.id AND a.i_menu = '$this->i_menu_spj'*/
                                SELECT $id AS id,
                                    jsonb_agg(
                                        json_build_object(
                                                'staff_spj', u.e_name,
                                                'staff_spj_signature',u.signature_image
                                            )
                                        ) data_json
                                FROM tm_order_makloon_barang_jadi a
                                LEFT JOIN tm_spj o ON o.id_referensi_makloon = $id and o.e_table_name = 'tm_order_makloon_barang_jadi'
                                LEFT JOIN tm_spb p ON p.id_referensi_makloon = $id AND p.tabel_reff_makloon = 'tm_order_makloon_barang_jadi'
                                LEFT JOIN public.tm_user u ON u.username = coalesce(o.e_approve, p.e_approve_keuangan) AND u.f_status = 't' AND u.id_company = coalesce(o.id_company, p.id_company)
                                WHERE a.id = $id
                        ) t
                        CROSS JOIN LATERAL jsonb_array_elements(t.data_json::jsonb) j(value)
                        GROUP BY id
                ) p ON p.id = a.id
                LEFT JOIN tr_type_makloon_base mb ON mb.id = r6.id_type_makloon
                LEFT JOIN tr_type_makloon xx ON xx.id = a.id_type_makloon
                WHERE
                    a.id = $id
        SQL;
        /* var_dump($sql);
        die(); */

        return $this->db->query($sql);
    }

    public function get_data_detail($id)
    {
        $sql = <<<SQL
                SELECT
                    b.*, coalesce(r61.i_product_jasa, c.i_product_base) as i_product_base, coalesce(r61.e_product_jasa_name,c.e_product_basename) as e_product_basename, f.e_color_name,
                    CASE
                        WHEN COUNT(e2.id) > 1 THEN e.e_size_name
                        ELSE ''
                    END AS e_size_name,
                    case when table_name = 'tm_keluar_makloon_qcset_new' then 'SET' else d.e_satuan_name end as e_satuan_name,
                    UPPER(x.elem->>'e_nama_jasa') AS e_nama_jasa
                FROM tm_order_makloon_barang_jadi a
                INNER JOIN tm_order_makloon_barang_jadi_item b ON b.id_document = a.id
                INNER JOIN tr_product_base c ON c.id = b.id_product_base
                INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                INNER JOIN tr_size e ON e.id = c.id_size
                INNER JOIN tr_color f ON f.i_color = c.i_color AND f.id_company = c.id_company
                LEFT JOIN tm_keluar_pengadaan r1 ON r1.id = a.id_document_ref AND a.table_name = 'tm_keluar_pengadaan'
                LEFT JOIN tm_keluar_qc r2 ON r2.id = a.id_document_ref AND a.table_name = 'tm_keluar_qc'
                LEFT JOIN tm_keluar_makloon_packing r3 ON r3.id = a.id_document_ref AND a.table_name = 'tm_keluar_makloon_packing'
                LEFT JOIN tm_sj_keluar_makloon_jasa r6 ON r6.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                LEFT JOIN tm_sj_keluar_makloon_jasa_item r61 ON r61.id_document = r6.id AND r61.id_product = b.id_product_base AND r61.e_table_name = 'tr_product_base'
                LEFT JOIN tr_bagian n ON n.i_bagian = COALESCE(r1.i_tujuan, r2.i_tujuan) AND n.id_company = COALESCE(r1.id_company_bagian, r2.id_company_tujuan)
                LEFT JOIN tr_supplier s ON s.id = r3.id_supplier
                LEFT JOIN tr_type_makloon m ON m.id = COALESCE(n.id_type_makloon_jasa, r3.id_type_makloon, n.id_type_makloon_jasa)
                LEFT JOIN LATERAL jsonb_array_elements(m.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = b.i_kode_jasa
                /* kondisi tampilkan nama ukuran jika produk punya lebih dari 1 jenis ukuran */
                LEFT JOIN tr_size e2 ON e2.id_company = a.id_company AND e2.f_status = 't'
                WHERE a.id = $id AND (
                                        CASE
                                            WHEN a.table_name = 'tm_sj_keluar_makloon_jasa' THEN
                                                r61.id IS NOT NULL
                                            ELSE TRUE
                                        END
                                    )
                GROUP BY b.id, coalesce(r61.i_product_jasa, c.i_product_base), coalesce(r61.e_product_jasa_name,c.e_product_basename), f.e_color_name, e.e_size_name, a.table_name, d.e_satuan_name, x.elem
                UNION ALL
                SELECT
                    b.*,
                    coalesce(ee.i_product_jasa, c.i_material) AS i_product_base,
                    coalesce(ee.e_product_jasa_name,c.e_material_name) AS e_product_basename,
                    '' AS e_color_name,
                    '' AS e_size_name,
                    d.e_satuan_name,
                    f.i_kode_jasa
                FROM tm_order_makloon_barang_jadi a
                INNER JOIN tm_order_makloon_barang_jadi_item b ON b.id_document = a.id
                INNER JOIN tr_material c ON c.id = b.id_product_base
                INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
                INNER JOIN tm_sj_keluar_makloon_jasa e ON e.id = a.id_document_ref AND a.table_name = 'tm_sj_keluar_makloon_jasa'
                INNER JOIN tm_sj_keluar_makloon_jasa_item ee ON ee.id_document = e.id AND ee.id_product = b.id_product_base AND ee.e_table_name = 'tr_material'
                INNER JOIN tr_type_makloon_base f ON f.id = e.id_type_makloon
                WHERE a.id = $id
                ORDER BY i_product_base, e_product_basename, e_color_name, e_size_name
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql);
    }


    public function runningnumber($thbl, $tahun)
    {
        $prefix = "OM";
        $sql = <<<SQL
                SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_order_makloon_barang_jadi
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
            WHERE x.id_document = tm_order_makloon_barang_jadi.id;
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

    public function generate_ulang($id)
    {
        require_once APPPATH . 'libraries/Generator_order_makloon.php';
        $generator = new Generator_order_makloon($this->id_company, null, null, 'sjkeluarfinishing');
        $generator->generate($id);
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

    public function regenerate($id_company, $d_from, $d_to) {}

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
                case 'tm_stb_material_cutting_new': {
                        $sql = "UPDATE tm_stb_material_cutting_new SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";
                        break;
                    }
                case 'tm_keluar_qc': {
                        $sql = "UPDATE tm_keluar_qc SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";
                        break;
                    }
                case 'tm_keluar_pengadaan': {
                        $sql = "UPDATE tm_keluar_pengadaan SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";
                        break;
                    }
                case 'tm_keluar_makloon_qcset_new': {
                        $sql = "UPDATE tm_keluar_makloon_qcset_new SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";
                        break;
                    }
                case 'tm_keluar_makloon_packing': {
                        $sql = "UPDATE tm_keluar_makloon_packing SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $result->id_document_ref";
                        break;
                    }

                case 'tm_sj_keluar_makloon_jasa': {
                        $id_document_ref = $result->id_document_ref;
                        $sql = "UPDATE tm_sj_keluar_makloon_jasa SET i_status = '$i_status', e_remark = e_remark||' '||'$remark' WHERE id = $id_document_ref";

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
            SELECT b.*, a.i_status
            FROM tm_spj a
            INNER JOIN public.company b ON b.id = a.id_company
            WHERE id_referensi_makloon = $id;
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
