<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        $datatables = new Datatables(new CodeigniterAdapter);
        /* optimasi query */
        $sql = <<<SQL
        SELECT no,id,id_spj,i_document,d_document,e_bagian_name,e_customer_name,i_referensi,d_referensi,i_referensi_om,d_referensi_om,e_type_makloon_name,e_status_name,label_color,i_level,e_level_name,i_departement,e_departement_name,i_status,id_closing,n_print,f_printed,d_update,i_menu,folder,dfrom,dto
        FROM (
            SELECT DISTINCT a.id as no, a.id, ab.id AS id_spj, a.i_document, a.d_document, bg.e_bagian_name, a.e_customer_name, ab.i_document AS i_referensi, ab.d_document AS d_referensi,
                concat(ab.i_referensi_om,'/',ab.i_referensi_sj) AS i_referensi_om, ab.d_referensi_om,
                upper(c.e_type_makloon_name) AS e_type_makloon_name, s.e_status_name, s.label_color,
                l.i_level, l.e_level_name, td.i_departement, td.e_departement_name, a.i_status, k.id_closing, a.n_print, a.f_printed,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom, '$dto' AS dto, to_char(coalesce(a.d_update, a.d_entry), 'YYYY-MM-DD HH24:MI') AS d_update
            FROM tm_sj a
            INNER JOIN tr_bagian bg ON (bg.id = a.id_bagian_realisasi)
            INNER JOIN tm_spj ab ON (ab.id = a.id_document_reff AND a.e_table_name = 'tm_spj')
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            INNER JOIN tr_type_makloon_base c ON (c.id = ab.id_type_makloon)
            INNER JOIN tr_status_document s ON (s.i_status = a.i_status)
            LEFT JOIN public.tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
            LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
            LEFT JOIN public.tm_menu g ON (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = '$this->id_company' and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status <> '5' AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.id_bagian_realisasi IN (
                SELECT b.id
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                WHERE a.i_departement = '$this->departement' AND a.username = '$this->username' AND a.id_company = '$this->id_company'
            )
        ) a
        ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC
        SQL;
        $datatables->query($sql, FALSE);
        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('n_print', function ($data) {
            if ($data['n_print'] > 0) {
                $status = 'Sudah ' . $data['n_print'] . ' x';
                $warna  = 'info';
            } else {
                $status = 'Belum';
                $warna  = 'danger';
            }
            return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
        });

        $datatables->edit('e_type_makloon_name', function ($data) {
            return '<span class="label label-inverse font-weight-semibold" style="border-radius: 4px;">' . $data['e_type_makloon_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $id_spj = trim($data['id_spj']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing = $data['id_closing'];
            $f_printed     = $data['f_printed'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$id_spj/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success fa-2x mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$id_spj/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if ($i_level == $this->level || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$id_spj/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-2x mr-3'></i></a>";
                    }
                }


                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange_khusus(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-close text-danger fa-2x mr-3'></i></a>";
                }

                if (check_role($i_menu, 5)) {
                    if ($i_status == '6' && $f_printed == 'f') {
                        $data .= "<a href=\"#\" title='Print SJ' class='text-inverse' onclick='cetak($id); return false;'><i class='ti-printer fa-2x mr-3'></i></a>";
                        $data .= "<a href=\"#\" title='Print SJ dengan Copy' class='text-warning' onclick='cetak_copy($id); return false;'><i class='ti-printer fa-2x mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 8) && ($i_status == '6') && ($f_printed == 't')) {
                    $data .= "<a href=\"#\" title='Cetak Ulang' onclick='cetak_ulang(\"$id\"); return false;'><i class='ti-reload mr-3 text-danger fa-2x mr-3'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_spj');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('id_closing');
        $datatables->hide('f_printed');
        return $datatables->generate();
    }

    /*----------  DAFTAR DATA TRANSFER OP  ----------*/

    public function data_referensi($folder, $i_menu, $dfrom, $dto, $icustomer)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));

        if ($icustomer != 'ALL') {
            $where = "AND b.id = '$icustomer'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT a.id AS no, a.id, a.i_document, a.d_document, a.i_referensi_om, a.i_referensi_sj, a.d_referensi_om, upper(c.e_type_makloon_name) AS e_type_makloon_name, b.e_customer_name, string_agg(i_product,', ' ORDER BY i_product) AS i_product,
            STRING_AGG(DISTINCT
                kode_fix, '|'
                ORDER BY kode_fix ASC
            ) AS e_product_name,
            sum(COALESCE(d.n_quantity,0)) AS n_order, sum(COALESCE(d.n_realisasi,0)) AS n_kirim, round((sum(COALESCE(d.n_realisasi,0)) / sum(COALESCE(d.n_quantity,0)))*100,2) AS n_realisasi, '$dfrom' AS dfrom, '$dto' AS dto, '$folder' AS folder
            FROM tm_spj a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            INNER JOIN tr_type_makloon_base c ON (c.id = a.id_type_makloon)
            INNER JOIN tm_penerimaan_order aa ON (aa.id_document_reff = a.id)
            INNER JOIN (
                SELECT a.id_document, a.i_product_jasa AS i_product,
                CASE WHEN a.e_table_name  = 'tr_product_base' THEN concat(a.e_product_jasa_name, ' ~ ', c.e_color_name, ' ~ ', d.e_size_name) ELSE a.e_product_jasa_name END AS e_product_name, COALESCE(a.n_quantity,0) AS n_quantity, sum(COALESCE(b.n_quantity_sj,0)) AS n_realisasi
                FROM tm_spj_item a
                INNER JOIN tm_spj bb on bb.id = a.id_document
                /* INNER JOIN (
                    SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                    FROM tm_order_makloon_barang_jadi_item a
                    INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                    INNER JOIN tr_supplier c on c.id = b.id_supplier
                    WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                    UNION
                    SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                    FROM tm_order_makloon_material_item a
                    INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                    INNER JOIN tr_supplier c on c.id = b.id_supplier
                    WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                    ORDER BY 1,2,3
                ) z ON (z.id_document = bb.id_referensi_makloon AND a.id_product = z.id_product AND z.e_table_name = bb.e_table_name and z.e_table_name_item = a.e_table_name) */
                LEFT JOIN tr_product_base ab ON (ab.id = a.id_product AND a.e_table_name = 'tr_product_base')
                LEFT JOIN tr_color c ON (c.i_color = ab.i_color AND ab.id_company = c.id_company)
                LEFT JOIN tr_size d ON (d.id = ab.id_size)
                LEFT JOIN (
                    SELECT b.id_document_reff, b.id_product, sum(b.n_quantity) AS n_quantity_sj
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                    WHERE a.i_status IN ('1','2','3','6') AND a.id_company = '$this->id_company'
                    GROUP BY 1,2
                    ORDER BY 1,2
                ) b	ON (b.id_document_reff = a.id_document AND a.id_product = b.id_product)
                GROUP BY 1,2,3,4
                ORDER BY 1,2,3
            ) d ON (d.id_document = a.id),
            LATERAL (
                SELECT concat('<span hidden>', d.i_product, '</span>',d.e_product_name, ' ~ <font color=red><b>SISA ORDER : ', d.n_quantity - COALESCE(d.n_realisasi, 0) || '</b></font>') AS kode_fix
            ) e
            WHERE a.id_company = '$this->id_company' AND a.i_status = '6' AND (d.n_quantity - COALESCE(d.n_realisasi, 0)) > 0
            AND aa.id_bagian_penerima IN (
                SELECT b.id
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                WHERE i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = $this->id_company
            )
            $where
            GROUP BY 1,2,3,4,5,6,7,8,9
            ORDER BY a.d_document, a.i_document
        "
        );

        $datatables->edit('i_product', function ($data) {
            $kode_material = preg_replace('/(.+?),(.+?),(.+?),(.+?),(.+?),/', '$1,$2,$3,$4,$5<br>', $data['i_product']);
            return '<span>' . str_replace(",", "<br>", $kode_material) . '</span>';
        });

        $datatables->edit('e_product_name', function ($data) {
            $nama = str_replace("|", "<br>", $data['e_product_name']);
            return "<span>$nama</span>";
        });

        $datatables->edit('e_type_makloon_name', function ($data) {
            return '<span class="label label-inverse font-weight-semibold" style="border-radius: 4px;">' . $data['e_type_makloon_name'] . '</span>';
        });

        $datatables->edit('n_realisasi', function ($data) {
            $n_realisasi = $data['n_realisasi'];
            if ($n_realisasi > '0' && $n_realisasi < '50') {
                $warna  = 'warning';
            } else if ($n_realisasi >= '50') {
                $warna  = 'success';
            } else {
                $warna  = 'danger';
            }
            return '<span class="label label-' . $warna . ' label-rouded">' . $n_realisasi . ' %</span>';
        });

        $datatables->add('action', function ($data) {
            $id     = $data["id"];
            $dfrom  = $data['dfrom'];
            $dto    = $data['dto'];
            $folder = $data['folder'];
            $n_realisasi = $data['n_realisasi'];
            $data = '';
            if ($n_realisasi > 0) {
                $data   .= '<a href="#" title="Detail" onclick="Show_Modal(' . $id . ');"><i class="ti-eye text-success fa-2x mr-3"></i></a>';
            }
            $data .= "<a href=\"#\" title='proses' onclick='show(\"$folder/cform/proses/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box text-info fa-2x'></i></a>";
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('folder');
        return $datatables->generate();
    }
    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement
            FROM tr_bagian a
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND a.f_pusat = 't' AND a.i_type = '36' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company'
            ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }


    public function get_data_header_spj($id)
    {
        return $this->db->query(
            "SELECT d.e_customer_name, a.i_document, a.d_document, coalesce(a.i_referensi_om,'-') AS i_document_om,  coalesce(a.i_referensi_sj,'-') AS i_document_sj, a.d_referensi_om AS d_document_om
            FROM tm_spj a
            INNER JOIN tr_customer d ON (d.id = a.id_customer)
            WHERE a.id = '$id'"
        );
    }

    public function get_data_detail_spj($id)
    {
        return $this->db->query(
            "SELECT d.i_document, d.d_document, a.n_quantity, a.i_product_jasa, a.e_product_jasa_name, COALESCE(c.e_color_name,'-') AS e_color_name, COALESCE (s.e_size_name,'-') AS e_size_name, e.e_status_name, e.label_color
            FROM tm_sj_item a
            INNER JOIN tm_sj d ON (d.id = a.id_document)
            INNER JOIN tr_status_document e ON (e.i_status = d.i_status)
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            WHERE a.id_document_reff = '$id' AND d.e_table_name = 'tm_spj' AND d.i_status IN ('1','2','3','6')
            ORDER BY 2, 1, a.id"
        );
    }

    public function get_data_head($id)
    {
        return $this->db->query(
            "SELECT a.*, b.e_bagian_name, c.e_type_makloon_name, r.e_customer_name
            FROM tm_spj a
            INNER JOIN tr_bagian b ON (b.id = a.id_bagian)
            INNER JOIN tr_type_makloon_base c ON (c.id = a.id_type_makloon)
            INNER JOIN tr_customer r ON (r.id = a.id_customer)
            WHERE a.id = '$id'"
        );
    }

    public function get_data_item($id)
    {
        return $this->db->query(
            "SELECT a.*, a.n_quantity - coalesce(bb.n_quantity_sj,0) AS n_quantity_sisa, coalesce(c.e_color_name,' - ') AS e_color_name, coalesce(s.e_size_name,' - ') AS e_size_remark,
            0 AS n_quantity_stock, 0 AS n_quantity_realisasi
            FROM tm_spj_item a
            INNER JOIN tm_spj ab on ab.id = a.id_document
            INNER JOIN (
                SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                FROM tm_order_makloon_barang_jadi_item a
                INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                UNION
                SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                FROM tm_order_makloon_material_item a
                INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                ORDER BY 1,2,3
            ) z ON (z.id_document = ab.id_referensi_makloon AND a.id_product = z.id_product AND z.e_table_name = ab.e_table_name and z.e_table_name_item = a.e_table_name)
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            LEFT JOIN (
                SELECT b.id_document_reff, b.id_product, b.e_table_name, sum(b.n_quantity) AS n_quantity_sj
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                WHERE a.i_status IN ('1','2','3','6') AND a.id_document_reff = '$id' AND a.e_table_name = 'tm_spj'
                GROUP BY 1,2,3
                ORDER BY 1,2,3
            ) bb ON (bb.id_document_reff = a.id_document AND a.id_product = bb.id_product AND bb.e_table_name = a.e_table_name)
            WHERE a.id_document = '$id' AND a.n_quantity - coalesce(bb.n_quantity_sj,0) > 0 ORDER BY id"
        );
    }
    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function running_number()
    {
        $thbl = date('ym');
        $tahun = date('Y');
        $kode = 'SJ';
        $sql = $this->db->query(
            "SELECT max(right(i_document, 6)) AS max
                FROM tm_sj
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'"
        );
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 6) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*----------  RUNNING ID SPBD  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_sj');
        return $this->db->get()->row()->id + 1;
    }

    public function create_header($id_spj, $id, $idocument, $i_bagian, $e_remark, $id_bagian_realisasi)
    {
        $i_bagian = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id_company = $this->id_company AND f_status = TRUE AND i_type = '36' ORDER BY id LIMIT 1")->row()->i_bagian;
        $this->db->query(
            "INSERT INTO produksi.tm_sj
            (id, id_company, i_document, d_document, i_bagian, id_document_reff, id_customer, e_customer_name, n_customer_toplength, id_area, n_ppn, e_remark, d_entry, f_jasa, e_table_name, id_bagian_realisasi, id_harga_kode)
            SELECT '$id' AS id, a.id_company AS id_company, '$idocument' AS i_document, current_date AS d_document, '$i_bagian' AS i_bagian, a.id AS id_document_reff, a.id_customer, b.e_customer_name, b.n_customer_toplength, b.id_area, a.n_ppn, '$e_remark' AS e_remark, now(), TRUE, 'tm_spj', '$id_bagian_realisasi', b.id_harga_kode
            FROM tm_spj a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            WHERE a.id = '$id_spj';"
        );
    }

    public function create_item($id, $id_spj_item, $n_quantity, $e_remark_item)
    {
        $this->db->query(
            "INSERT INTO produksi.tm_sj_item
            (id_company, id_document, id_document_reff, id_product, n_quantity, n_quantity_sisa, v_price, n_diskon1, n_diskon2, n_diskon3, n_diskon4, e_remark, e_table_name, i_product_jasa, e_product_jasa_name)
            SELECT '$this->id_company' AS id_company, '$id' AS id_document, a.id_document AS id_document_reff, a.id_product, '$n_quantity'::numeric AS n_quantity, '$n_quantity'::numeric AS n_quantity_sisa, v_price, n_diskon1, n_diskon2, n_diskon3, n_diskon4, '$e_remark_item' AS e_remark, a.e_table_name, i_product_jasa, e_product_jasa_name
            FROM tm_spj_item a
            INNER JOIN tm_spj ab on ab.id = a.id_document
            INNER JOIN (
                SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                FROM tm_order_makloon_barang_jadi_item a
                INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                UNION
                SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                FROM tm_order_makloon_material_item a
                INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                ORDER BY 1,2,3
            ) z ON (z.id_document = ab.id_referensi_makloon AND a.id_product = z.id_product AND z.e_table_name = ab.e_table_name and z.e_table_name_item = a.e_table_name)
            WHERE a.id = '$id_spj_item'"
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function get_data_edit_header($id)
    {
        return $this->db->query(
            "SELECT a.*, ab.i_document as i_document_spj, ab.d_document as d_document_spj, ab.i_referensi_om, ab.d_referensi_om, ab.i_referensi_sj, b.e_bagian_name, bb.e_bagian_name AS e_bagian_realisasi_name, c.e_type_makloon_name, r.e_customer_name, r.e_customer_address, e_city_name, e_area
            FROM tm_sj a
            INNER JOIN tm_spj ab ON (ab.id = a.id_document_reff AND a.e_table_name = 'tm_spj')
            INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            LEFT JOIN tr_bagian bb ON (bb.id = a.id_bagian_realisasi)
            INNER JOIN tr_type_makloon_base c ON (c.id = ab.id_type_makloon)
            INNER JOIN tr_customer r ON (r.id = a.id_customer)
            LEFT JOIN tr_area ar ON (ar.id = r.id_area)
            LEFT JOIN tr_city y ON (y.id = r.id_city)
            WHERE a.id = '$id'"
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function get_data_edit_item($id, $id_spj)
    {
        $row = $this->db->query("SELECT d_document, coalesce(id_bagian_realisasi,0) AS id_bagian_realisasi FROM tm_sj WHERE id = '$id'")->row();
        $d_document = $row->d_document;
        $id_bagian_realisasi = $row->id_bagian_realisasi;
        /** build param */
        $periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));
        /** ada data double */
        // return $this->db->query(
        //     "SELECT a.*, bb.id_item, coalesce(c.e_color_name,' - ') AS e_color_name, coalesce(s.e_size_name,' - ') AS e_size_remark,
        //     coalesce(bbb.n_saldo_akhir,0) AS n_quantity_stock, n_quantity_sj AS n_quantity_realisasi, bb.e_remark,
        //     a.n_quantity - coalesce(n_quantity_kirim,0) AS n_quantity_sisa
        //     FROM tm_spj_item a
        //     INNER JOIN tm_spj ab ON (ab.id = a.id_document)
        //     LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
        //     LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
        //     LEFT JOIN tr_size s ON (s.id = b.id_size)
        //     LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
        //     LEFT JOIN f_mutasi_jasa_cabang ($this->id_company, '$periode','9999-01-01', '9999-01-31', '$date_1', '$d_document', $id_bagian_realisasi, '6') bbb ON (bbb.id_product = a.id_product AND a.e_table_name = bbb.e_table_name  AND ab.id_type_makloon = bbb.id_type_makloon_base)
        //     INNER JOIN (
        //         SELECT b.id AS id_item, b.id_document_reff, b.id_product, b.e_table_name, b.e_remark, b.n_quantity AS n_quantity_sj
        //         FROM tm_sj a
        //         INNER JOIN tm_sj_item b ON (b.id_document = a.id)
        //         WHERE a.id = '$id' AND a.e_table_name = 'tm_spj'
        //         ORDER BY 1,2,3
        //     ) bb ON (bb.id_document_reff = a.id_document AND a.id_product = bb.id_product AND bb.e_table_name = a.e_table_name)
        //     LEFT JOIN (
        //         SELECT b.id AS id_item, b.id_document_reff, b.id_product, b.e_table_name, b.e_remark, coalesce(b.n_quantity,0) AS n_quantity_kirim
        //         FROM tm_sj a
        //         INNER JOIN tm_sj_item b ON (b.id_document = a.id)
        //         WHERE a.id <> '$id' AND a.e_table_name = 'tm_spj' AND a.i_status NOT IN ('5','4','9')
        //         ORDER BY 1,2,3
        //     ) bc ON (bc.id_document_reff = a.id_document AND a.id_product = bc.id_product AND bc.e_table_name = a.e_table_name)
        //     WHERE id_document = '$id_spj' ORDER BY id"
        // );

        $sql = <<<SQL
        WITH CTE AS (
            SELECT
                a.id, a.id_document, a.id_product, a.e_table_name, a.i_product_jasa, a.e_product_jasa_name, a.id_satuan, a.n_quantity, /* a.n_quantity_sisa, a.e_remark, */
                a.v_price, a.v_total,
                a.n_diskon1, a.n_diskon2, a.n_diskon3, a.n_diskon4, a.v_diskon1, a.v_diskon2, a.v_diskon3, a.v_diskon4, a.v_diskon_tambahan, a.v_diskon_total, a.v_dpp, a.v_dpp_lain, a.v_ppn,
                a.v_netto,
                bb.id_item, coalesce(c.e_color_name,' - ') AS e_color_name, coalesce(s.e_size_name,' - ') AS e_size_remark,
                coalesce(bbb.n_saldo_akhir,0) AS n_quantity_stock, n_quantity_sj AS n_quantity_realisasi, bb.e_remark,
            a.n_quantity - coalesce(bc.n_quantity_kirim,0) AS n_quantity_sisa
            FROM tm_spj_item a
            INNER JOIN tm_spj ab ON (ab.id = a.id_document)
            INNER JOIN (
                SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                FROM tm_order_makloon_barang_jadi_item a
                INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                UNION
                SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                FROM tm_order_makloon_material_item a
                INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                ORDER BY 1,2,3
            ) z ON (z.id_document = ab.id_referensi_makloon AND a.id_product = z.id_product AND z.e_table_name = ab.e_table_name and z.e_table_name_item = a.e_table_name)
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON (s.id = b.id_size)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            LEFT JOIN f_mutasi_jasa_cabang ($this->id_company, '$periode','9999-01-01', '9999-01-31', '$date_1', '$d_document', $id_bagian_realisasi, '6') bbb ON (bbb.id_product = z.id_product AND a.e_table_name = bbb.e_table_name  AND ab.id_type_makloon = bbb.id_type_makloon_base)
            INNER JOIN (
                SELECT b.id AS id_item, b.id_document_reff, b.id_product, b.e_table_name, b.e_remark, b.n_quantity AS n_quantity_sj
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                WHERE a.id = '$id' AND a.e_table_name = 'tm_spj'
                ORDER BY 1,2,3
            ) bb ON (bb.id_document_reff = a.id_document AND a.id_product = bb.id_product AND bb.e_table_name = a.e_table_name)
            LEFT JOIN (
                SELECT b.id_document_reff, b.id_product, b.e_table_name, sum(coalesce(b.n_quantity,0)) AS n_quantity_kirim
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                WHERE a.id <> '$id' AND a.e_table_name = 'tm_spj' AND a.i_status NOT IN ('5','4','9')
                GROUP BY 1,2,3
                ORDER BY 1,2,3
            ) bc ON (bc.id_document_reff = a.id_document AND a.id_product = bc.id_product AND bc.e_table_name = a.e_table_name)
            WHERE a.id_document = '$id_spj' ORDER BY id
        )
        SELECT
            id, id_document, id_product, e_table_name, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, v_price, v_total,
            n_diskon1, n_diskon2, n_diskon3, n_diskon4, v_diskon1, v_diskon2, v_diskon3, v_diskon4, v_diskon_tambahan, v_diskon_total, v_dpp, v_dpp_lain, v_ppn, v_netto,
            id_item, e_color_name, e_size_remark, n_quantity_stock, n_quantity_realisasi, e_remark,
            sum(n_quantity_sisa) n_quantity_sisa
        FROM CTE
        GROUP BY 1,2,3,4,5,6,7,8,9,10,
        11,12,13,14,15,16,17,18,19,20,
        21,22,23,24,25,26,27,28,29,30,
        31,32
        SQL;

        return $this->db->query($sql);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function get_data_cetak_item($id)
    {
        return $this->db->query(
            "SELECT a.i_product_jasa, a.e_product_jasa_name, sum(a.n_quantity) AS n_quantity,
            string_agg(CASE WHEN c.e_color_name IS NOT NULL THEN concat(a.n_quantity::varchar, ' ',COALESCE(c.e_color_name,'')) ELSE ' - ' END,', ') AS e_color_name,
            string_agg(a.e_remark, ', ') AS e_remark
            FROM tm_sj_item a
            LEFT JOIN tr_product_base b ON (b.id = a.id_product AND a.e_table_name = 'tr_product_base')
            LEFT JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            LEFT JOIN tr_material m ON (m.id = a.id_product AND a.e_table_name = 'tr_material')
            WHERE id_document = '$id'
            GROUP BY 1,2
            ORDER BY 1"
        );
    }

    public function update_header($id, $e_remark)
    {
        $data = array(
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data);
    }

    public function update_item($id_sj_item, $n_quantity, $e_remark_item)
    {
        $data = array(
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity,
            'e_remark' => $e_remark_item,
        );
        $this->db->where('id', $id_sj_item);
        $this->db->update('tm_sj_item', $data);
    }

    public function delete_item($id_sj_item)
    {
        $this->db->where('id', $id_sj_item);
        $this->db->delete('tm_sj_item');
    }

    public function cekStokProduct($id, $check_order = false)
    {
        $row = $this->db->query("SELECT d_document, coalesce(id_bagian_realisasi,0) AS id_bagian_realisasi FROM tm_sj WHERE id = '$id'")->row();
        $d_document = $row->d_document;
        $id_bagian_realisasi = $row->id_bagian_realisasi;
        /** build param */
        $periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));

        if ($check_order == false) {

            /** CEK SALDO PRODUCT */
            $list_product = $this->db->query(
                "WITH cek_saldo as (
                    SELECT i_product_jasa, sum(n_quantity) AS n_quantity, sum(coalesce(b.n_saldo_akhir,0)) AS n_quantity_stok
                    FROM tm_sj_item a
                    INNER JOIN tm_sj ab ON (ab.id = a.id_document AND ab.e_table_name = 'tm_spj')
                    INNER JOIN tm_spj abc ON (abc.id = ab.id_document_reff)
                    LEFT JOIN f_mutasi_jasa_cabang ($this->id_company, '$periode','9999-01-01', '9999-01-31', '$date_1', '$d_document', $id_bagian_realisasi, '6') b ON (b.id_product = a.id_product AND a.e_table_name = b.e_table_name  AND abc.id_type_makloon = b.id_type_makloon_base)
                    WHERE a.id_document = '$id'
                    GROUP BY 1
                )
                SELECT string_agg(i_product_jasa, ', ') as i_product
                FROM cek_saldo
                where n_quantity > n_quantity_stok"
            );
        } else {

            /** CEK ORDER */
            $list_product = $this->db->query(
                "WITH CTE AS (
                    SELECT a.i_product_jasa AS i_product, n_quantity_sj AS n_quantity_realisasi, a.n_quantity - coalesce(bc.n_quantity_kirim,0) AS n_quantity_sisa
                    FROM tm_spj_item a
                    INNER JOIN tm_spj ab ON (ab.id = a.id_document)
                    INNER JOIN (
                        SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                        FROM tm_order_makloon_barang_jadi_item a
                        INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                        INNER JOIN tr_supplier c on c.id = b.id_supplier
                        WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                        UNION
                        SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                        FROM tm_order_makloon_material_item a
                        INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                        INNER JOIN tr_supplier c on c.id = b.id_supplier
                        WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                        ORDER BY 1,2,3
                    ) z ON (z.id_document = ab.id_referensi_makloon AND a.id_product = z.id_product AND z.e_table_name = ab.e_table_name and z.e_table_name_item = a.e_table_name)
                    INNER JOIN (
                        SELECT b.id AS id_item, b.id_document_reff, b.id_product, b.e_table_name, b.e_remark, b.n_quantity AS n_quantity_sj
                        FROM tm_sj a
                        INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                        WHERE a.id = '$id' AND a.e_table_name = 'tm_spj'
                        ORDER BY 1,2,3
                    ) bb ON (bb.id_document_reff = a.id_document AND a.id_product = bb.id_product AND bb.e_table_name = a.e_table_name)
                    LEFT JOIN (
                        SELECT b.id_document_reff, b.id_product, b.e_table_name, sum(coalesce(b.n_quantity,0)) AS n_quantity_kirim
                        FROM tm_sj a
                        INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                        WHERE a.id <> '$id' AND a.e_table_name = 'tm_spj' AND a.i_status NOT IN ('5','4','9')
                        GROUP BY 1,2,3
                        ORDER BY 1,2,3
                    ) bc ON (bc.id_document_reff = a.id_document AND a.id_product = bc.id_product AND bc.e_table_name = a.e_table_name)
                    WHERE a.id_document IN (SELECT id_document_reff FROM tm_sj WHERE id = '$id')
                )
                SELECT * FROM CTE WHERE n_quantity_realisasi > n_quantity_sisa"
            );
        }

        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product != null) {
            return $list_product->row()->i_product;
        }

        return true;
    }

    public function edititem_grouped($id, $ddocument)
    {
        /* result grouped by product */

        if (formatYmd($ddocument) < periode_perubahan_hitungan() && $id <> '9849') {
            $sql = <<<SQL
                SELECT DISTINCT
                    b.i_product_base,
                    b.e_product_basename,
                    c.id_customer,
                    e_satuan_name,
                    a.v_price,
                    sum(a.n_quantity) AS n_quantity,
                    sum(a.v_diskon_total) AS v_diskon_total,
                    sum(a.v_total) AS v_total,
                    STRING_AGG(a.n_quantity||' '||initcap(trim(lower(co.e_color_name))), ', ') AS e_remark
                FROM
                    tm_spj_item a
                INNER JOIN tm_spj ab on ab.id = a.id_document
                INNER JOIN (
                    SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                    FROM tm_order_makloon_barang_jadi_item a
                    INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                    INNER JOIN tr_supplier c on c.id = b.id_supplier
                    WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                    UNION
                    SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                    FROM tm_order_makloon_material_item a
                    INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                    INNER JOIN tr_supplier c on c.id = b.id_supplier
                    WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                    ORDER BY 1,2,3
                ) z ON (z.id_document = ab.id_referensi_makloon AND a.id_product = z.id_product AND z.e_table_name = ab.e_table_name and z.e_table_name_item = a.e_table_name)
                INNER JOIN tr_product_base b ON	(b.id = a.id_product)
                INNER JOIN tr_color co ON (b.i_color = co.i_color AND b.id_company = co.id_company)
                INNER JOIN tr_satuan s ON (s.i_satuan_code = b.i_satuan_code AND b.id_company = s.id_company)
                INNER JOIN tm_spj c ON (a.id_document = c.id)
                LEFT JOIN tr_customer_transfer e ON (a.id_company = e.id_company AND c.id_customer = e.id_customer)
                LEFT JOIN tr_size ss ON ss.id = b.id_size
                WHERE a.id_document = $id AND a.n_quantity > 0
                GROUP BY 1, 2, 3, 4, 5
                ORDER BY 1
            SQL;
        } else {
            $sql = <<<SQL
                SELECT *, i_satuan_code AS e_satuan_name, v_discount_total AS v_diskon_total, v_gross AS v_total FROM f_perhitungan_spb_item(0, '$id') WHERE n_quantity > 0 ORDER BY 1;
            SQL;
        }
        return $this->db->query($sql);
    }

    /*----------  RUBAH STATUS  ----------*/

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_sj a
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

                    /** generate STB kirim gudang realisasi ke gudang jasa, mengembalikan nilai id dokumen */
                    $id_stb_keluar = $this->generate_stb_keluar_gudang_realisasi($id);

                    /** generate STB masuk gudang jasa dari gudang realisasi  */
                    $this->generate_stb_masuk_gudang_jasa($id_stb_keluar, $id);

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->username,
                        'd_approve' => date('Y-m-d H:i:s'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sj');", FALSE);
            }
        } else {
            $data = [
                "i_status" => $istatus,
            ];
        }
        $this->db->where("id", $id);
        $this->db->update("tm_sj", $data);
    }

    /*----------  END RUBAH STATUS  ----------*/


    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_sj SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id", FALSE);
    }

    public function get_ppn($date)
    {
        return $this->db->query("SELECT n_tax FROM public.tr_tax_amount WHERE f_active = 't' AND '$date' BETWEEN d_start AND d_finish")->row()->n_tax;
    }

    public function cetak_ulang($id)
    {
        $this->db->query("UPDATE tm_sj SET f_printed = false WHERE id = '$id';");
    }

    public function get_list_bagian_realisasi($q = '')
    {
        $sql = <<<SQL
            SELECT id, i_bagian, e_bagian_name
            FROM tr_bagian
            WHERE id_company=$this->id_company
            AND f_status = 't' AND (i_bagian ILIKE '%$q%' OR e_bagian_name ILIKE '%$q%')
            AND id_kategori_jahit = '1' AND f_realisasi = TRUE
            AND i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$this->departement' AND username = '$this->username' AND id_company = $this->id_company
            )
            ORDER BY i_bagian
        SQL;
        return $this->db->query($sql);
    }


    public function get_stock_by_gudang($id_spj, $id_bagian_realisasi, $d_document, $id_product)
    {
        $d_document = date('Y-m-d');
        /** build param */
        $periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));

        $sql = <<<SQL
            SELECT a.id_product, sum(coalesce(b.n_saldo_akhir,0)) AS n_saldo_akhir
            FROM tm_spj_item a
            INNER JOIN tm_spj ab ON (ab.id = a.id_document)
            INNER JOIN (
                SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                FROM tm_order_makloon_barang_jadi_item a
                INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                UNION
                SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                FROM tm_order_makloon_material_item a
                INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                INNER JOIN tr_supplier c on c.id = b.id_supplier
                WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                ORDER BY 1,2,3
            ) z ON (z.id_document = ab.id_referensi_makloon AND a.id_product = z.id_product AND z.e_table_name = ab.e_table_name and z.e_table_name_item = a.e_table_name)
            LEFT JOIN f_mutasi_jasa_cabang ($this->id_company, '$periode','9999-01-01', '9999-01-31', '$date_1', '$d_document', $id_bagian_realisasi, '6') b ON (b.id_product = z.id_product AND a.e_table_name = b.e_table_name  AND ab.id_type_makloon = b.id_type_makloon_base)
            WHERE z.id_product IN ($id_product) AND a.id_document = '$id_spj'
            GROUP BY 1
        SQL;
        return $this->db->query($sql)->result();
    }


    /** generate STB kirim gudang realisasi ke gudang jasa  */
    public function generate_stb_keluar_gudang_realisasi($id)
    {
        /** current data */
        $sql = <<<SQL
            SELECT a.i_document
            FROM tm_sj a
            WHERE a.id=$id
        SQL;
        $query = $this->db->query($sql);
        $i_document_sj = $query->row()->i_document;

        $i_document = $this->runningnumber_stb_keluar(date('ym'), date('Y'), $id_sj = $id);
        $sql = <<<SQL
            SELECT setval('produksi.tm_stb_keluar_makloon_jasa_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_stb_keluar_makloon_jasa), 1), false);
            WITH insert_header AS (
                INSERT INTO produksi.tm_stb_keluar_makloon_jasa (
                    id_company, id_bagian_pembuat, id_bagian_penerima, id_type_makloon, id_document_om, e_table_name, i_document, d_document, i_status, e_approve, d_approve, e_remark, d_entry, i_approve_urutan,
                    id_document_generated, e_table_name_generated
                )
                SELECT a.id_company, id_bagian_realisasi, b.id AS id_bagian_pembuat, c.id_type_makloon, c.id_referensi_makloon AS id_document_om, c.e_table_name, '$i_document', a.d_document, '6', a.e_approve, now(), 'Generated by system (SJ Kirim Hasil Jasa $i_document_sj)',  NOW(), a.i_approve_urutan,
                    $id, 'tm_sj'
                FROM tm_sj a
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                INNER JOIN tm_spj c ON (c.id = a.id_document_reff AND a.e_table_name = 'tm_spj')
                WHERE a.id = $id AND id_bagian_realisasi NOTNULL
                RETURNING id
            ),
            insert_item AS (
                INSERT INTO produksi.tm_stb_keluar_makloon_jasa_item (
                    id_document, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, e_table_name
                )
                SELECT (SELECT id FROM insert_header) AS id, a.id_product, a.i_product_jasa, a.e_product_jasa_name, b.id_satuan, a.n_quantity, a.n_quantity, a.e_remark, a.e_table_name
                FROM tm_sj_item a
                INNER JOIN tm_spj_item b ON (b.id_document = a.id_document_reff AND a.e_table_name = b.e_table_name AND b.id_product = a.id_product)
                INNER JOIN tm_spj ab ON (ab.id = b.id_document)
                INNER JOIN (
                    SELECT a.id_product_base as id_product, a.id_document, 'tm_order_makloon_barang_jadi' as e_table_name, 'tr_product_base' as e_table_name_item
                    FROM tm_order_makloon_barang_jadi_item a
                    INNER JOIN tm_order_makloon_barang_jadi b on b.id = a.id_document
                    INNER JOIN tr_supplier c on c.id = b.id_supplier
                    WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                    UNION
                    SELECT a.id_material as id_product, a.id_document, 'tm_order_makloon_material' as e_table_name, 'tr_material' as e_table_name_item
                    FROM tm_order_makloon_material_item a
                    INNER JOIN tm_order_makloon_material b on b.id = a.id_document
                    INNER JOIN tr_supplier c on c.id = b.id_supplier
                    WHERE b.i_status = '6' and c.id_company_erp = '$this->id_company'
                    ORDER BY 1,2,3
                ) z ON (z.id_document = ab.id_referensi_makloon AND b.id_product = z.id_product AND z.e_table_name = ab.e_table_name and z.e_table_name_item = b.e_table_name)
                WHERE a.id_document = '$id'
            )
            SELECT id AS id_document FROM insert_header;
        SQL;

        $query = $this->db->query($sql);
        /* harus mengembalikan nilai, jika tidak maka error */
        return $query->row()->id_document;
    }

    /** generate STB masuk gudang jasa dari gudang realisasi  */
    public function generate_stb_masuk_gudang_jasa($id_stb_keluar, $id_sj_keluar)
    {
        /** current data */
        $sql = <<<SQL
            SELECT a.i_document
            FROM tm_sj a
            WHERE a.id=$id_sj_keluar
        SQL;
        $query = $this->db->query($sql);
        $i_document_sj = $query->row()->i_document;

        $i_document = $this->runningnumber_stb_masuk(date('ym'), date('Y'), $id_stb_keluar);
        $sql = <<<SQL
            SELECT setval('produksi.tm_stb_masuk_makloon_jasa_id_seq', COALESCE(( SELECT MAX(id)+ 1 FROM produksi.tm_stb_masuk_makloon_jasa), 1), FALSE);
            WITH insert_header AS (
                INSERT INTO produksi.tm_stb_masuk_makloon_jasa (
                    id_company, id_bagian_pembuat, id_bagian_pengirim, id_type_makloon, id_document_om, e_table_name, i_document, d_document, id_document_reff, i_status, e_approve, d_approve, e_remark, d_entry, i_approve_urutan,
                    id_document_generated, e_table_name_generated
                )
                SELECT
                    id_company, id_bagian_penerima, id_bagian_pembuat, id_type_makloon, id_document_om, e_table_name, '$i_document', d_document, $id_stb_keluar, '6', e_approve, d_approve, 'Generated by system (SJ Kirim Hasil Jasa $i_document_sj)',  NOW(), i_approve_urutan,
                    $id_sj_keluar, 'tm_sj'
                FROM tm_stb_keluar_makloon_jasa WHERE id = $id_stb_keluar
                RETURNING id
            )
            INSERT INTO produksi.tm_stb_masuk_makloon_jasa_item (
                id_document, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, e_table_name
            )
            SELECT
                (SELECT id FROM insert_header), id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, a.e_remark, a.e_table_name
            FROM tm_stb_keluar_makloon_jasa_item a
            INNER JOIN tm_stb_keluar_makloon_jasa b ON b.id = a.id_document
            WHERE b.id = $id_stb_keluar
        SQL;

        $this->db->query($sql);
    }

    private function runningnumber_stb_keluar($thbl, $tahun, $id_sj = null)
    {
        $kode = 'STB';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            /** sisipkan kode gudang */
            if ($id_sj != null) {
                $kode_gudang = $this->get_kode_gudang_stb_keluar_from_sj_hasil_jasa($id_sj);
                $kode .= "-$kode_gudang";
            }

            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yyyy') = '$tahun' --AND d_document >= '2025-08-01'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 6) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    private function runningnumber_stb_masuk($thbl, $tahun, $id_stb_keluar = null)
    {
        $kode = 'STB';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            /** sisipkan kode gudang */
            if ($id_stb_keluar != null) {
                $kode_gudang = $this->get_kode_gudang_stb_masuk_from_stb_keluar($id_stb_keluar);
                $kode .= "-$kode_gudang";
            }

            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yyyy') = '$tahun' --AND d_document >= '2025-08-01'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $no = $row->max;
            }
            $number = (int) $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 6) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function get_kode_gudang_stb_masuk_from_stb_keluar($id_stb_keluar)
    {
        $kode_lokasi = '00';

        $sql = <<<SQL
            SELECT c.e_kode_lokasi
            FROM tm_stb_keluar_makloon_jasa a
            INNER JOIN tr_bagian b ON b.id = a.id_bagian_penerima
            INNER JOIN tr_type c ON c.i_type = b.i_type
            WHERE a.id = $id_stb_keluar
        SQL;
        $query = $this->db->query($sql);
        if (@$query->row()->e_kode_lokasi != '') {
            return $query->row()->e_kode_lokasi;
        }

        return $kode_lokasi;
    }

    public function get_kode_gudang_stb_keluar_from_sj_hasil_jasa($id_sj)
    {
        $kode_lokasi = '00';

        $sql = <<<SQL
            SELECT c.e_kode_lokasi
            FROM tm_sj a
            INNER JOIN tr_bagian b ON b.id = a.id_bagian_realisasi
            INNER JOIN tr_type c ON c.i_type = b.i_type
            WHERE a.id = $id_sj
        SQL;
        $query = $this->db->query($sql);
        if (@$query->row()->e_kode_lokasi != '') {
            return $query->row()->e_kode_lokasi;
        }

        return $kode_lokasi;
    }
}
/* End of file Mmaster.php */
