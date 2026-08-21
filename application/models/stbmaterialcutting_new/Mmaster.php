<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_stb_material_cutting_new';
    protected $table_item = 'tm_stb_material_cutting_item_new';
    protected $table_header_old = 'tm_stb_material_cutting';
    protected $table_item_old = 'tm_stb_material_cutting_item';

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

        $sql_old = <<<SQL
            SELECT a.id AS NO, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                k0.short||' - '||g.e_bagian_name e_bagian_name, a.i_bagian, k.short||' - '||e.e_bagian_name e_bagian_name_receive, a.e_remark, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto, a.id_company AS id_company_pembuat,
                a.d_document AS document_ymd, '$this->table_header_old' AS tablename, 'old' as tipe_data, kk.id_closing,
                CASE
                    WHEN mm.id IS NOT NULL THEN true
                    ELSE false
                END AS is_om_valid,
                'f' AS f_printed, 1 AS n_print
            FROM
                tm_stb_material_cutting a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            INNER JOIN tr_bagian g ON (g.i_bagian = a.i_bagian AND a.id_company = g.id_company)
            LEFT JOIN tr_bagian e ON (e.i_bagian = a.i_bagian_receive AND a.id_company_receive = e.id_company)
            LEFT JOIN public.company k ON (k.id = e.id_company)
            LEFT JOIN public.company k0 ON k0.id = g.id_company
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
            ) kk ON (gg.id_closing_transaction = kk.id_closing_transaction and kk.i_periode = to_char(a.d_document, 'yyyymm'))
            LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_stb_material_cutting' AND mm.i_status = '6'
            WHERE a.i_status <> '5' 
            AND (a.id_company = $this->id_company OR (e.id_company = $this->id_company AND a.i_status = '6')) $and 
            AND (
                a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username'
                )
                OR e.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username'
                )
            ) 
        SQL;

        $sql = <<<SQL
        WITH CTE AS (
            SELECT a.id AS NO, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                k0.short||' - '||g.e_bagian_name e_bagian_name, a.i_bagian, k.short||' - '||e.e_bagian_name e_bagian_name_receive, a.e_remark, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto, a.id_company AS id_company_pembuat,
                a.d_document AS document_ymd, '$this->table_header' AS tablename, 'new' as tipe_data, kk.id_closing,
                CASE
                    WHEN mm.id IS NOT NULL THEN true
                    ELSE false
                END AS is_om_valid,
                a.f_printed, a.n_print
            FROM tm_stb_material_cutting_new a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            INNER JOIN tr_bagian g ON (g.i_bagian = a.i_bagian AND a.id_company = g.id_company)
            LEFT JOIN tr_bagian e ON (e.id = a.id_bagian_tujuan)
            LEFT JOIN public.company k ON (k.id = e.id_company)
            LEFT JOIN public.company k0 ON k0.id = g.id_company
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
            ) kk ON (gg.id_closing_transaction = kk.id_closing_transaction and kk.i_periode = to_char(a.d_document, 'yyyymm'))
            LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_stb_material_cutting_new' AND mm.i_status = '6'
            WHERE a.i_status <> '5'
            AND (a.id_company = $this->id_company OR (e.id_company = $this->id_company AND a.i_status = '6')) $and 
            AND (
                a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username'
                )
                OR e.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username'
                )
            )
            UNION ALL $sql_old
            ORDER BY 4 desc, 2 desc 
        ) 
        SELECT NO, id, i_document, d_document, e_bagian_name, i_bagian, e_bagian_name_receive, e_remark, e_status_name, label_color, i_status, i_level, e_level_name,
                i_menu, folder, dfrom, dto, id_company_pembuat, document_ymd, tablename, tipe_data, id_closing, is_om_valid, f_printed, n_print
        FROM CTE
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;

        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            /** cetak material dan pengesetan boleh tanpa approval OM - 20250806 */
            $is_om_valid = true;
            $id_closing = $data['id_closing'];
            $f_printed = $data['f_printed'];
            $n_print = $data['n_print'];
            $i_document = $data['i_document'];
            $i_status = $data['i_status'];

            $label = '';
            $text  = '';

            if ($id_closing === null) {
                $is_sj = (strpos(strtolower($i_document), 'sj') !== false) ? true : false;
                $printed = ($f_printed === 't');
            
                if ($is_sj) {
                    if ($is_om_valid) {
                        $label = 'danger';
                        $text  = 'Belum';
                        if ($printed) {
                            $label = 'info';
                            $text  = "Sudah {$n_print}X";  
                        }                      
                    } else {
                        $label = 'primary';
                        $text  =  '-' /*'Menunggu OM Final Approve'*/;
                    }
                } else {
                    if ($printed) {
                        $label = 'info';
                        $text  = "Sudah {$n_print}X";
                    } else {
                        $label = 'danger';
                        $text  = 'Belum';
                    }
                }
                // batal
                if ($i_status == '9' || $i_status == '4') {
                    $label = '';
                    $text = '';
                }
            } else {
                $label = 'inverse';
                $text  = 'Closing';
            }
            
            return "<span class=\"label label-{$label} label-rouded\">{$text}</span>";
            
        });

        $datatables->add('action', function ($data) {
            $id         = $data['id'];
            $i_status   = trim($data['i_status']);
            $i_level    = trim($data['i_level']);
            $i_bagian   = trim($data['i_bagian']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $id_company_pembuat = $data['id_company_pembuat'];
            $tablename  = $data['tablename'];
            $tipe_data  = $data['tipe_data'];
            $id_closing        = $data['id_closing'];
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            /** cetak material dan pengesetan boleh tanpa approval OM - 20250806 */
            $is_om_valid = true;
            $data       = '';

            $is_pembuat = ($id_company_pembuat == $this->id_company) ? true : false;

            if (check_role($i_menu, 2)) {
                if ($tipe_data == 'new') {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                } else {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view_old/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                }
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3) && $is_pembuat) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        if ($tipe_data == 'new') {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                        } else {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit_old/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                        }
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2' && $is_pembuat) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        if ($tipe_data == 'new') {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                        } else {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval_old/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                        }
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1') && $is_pembuat) {
                    if ($tipe_data == 'new') {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                    } else {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange_old(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 5) && ($i_status == '6') && $is_pembuat && $is_om_valid) {
                    if ($tipe_data == 'new') {
                        $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    } else {
                        $data .= "<a href=\"#\" title='Print STB' onclick='cetak_old(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 5) && ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '6') && $is_pembuat && $is_om_valid) {
                    if ($tipe_data == 'new') {
                        $data .= "<a href=\"#\" title='Checklist Sheet' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\", \"cetak_sheet\"); return false;'><i class='ti-printer text-primary fa-lg mr-3'></i></a>";
                    } else {
                        $data .= "<a href=\"#\" title='Checklist Sheet' onclick='cetak_old(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\", \"cetak_sheet_old\"); return false;'><i class='ti-printer text-primary fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 5) && ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '6') && $is_pembuat && $is_om_valid) {
                    if ($tablename == $this->table_header) {
                        $data .= "<a href=\"#\" title='Kartu Hasil Cutting' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\", \"cetak_khc\"); return false;'><i class='ti-printer text-success fa-lg mr-3'></i></a>";
                    }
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
        $datatables->hide('i_bagian');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_company_pembuat');
        $datatables->hide('document_ymd');
        $datatables->hide('tablename');
        $datatables->hide('tipe_data');
        $datatables->hide('id_closing');
        $datatables->hide('is_om_valid');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');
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

    public function bagian_receive()
    {
        return $this->db->query("SELECT id, i_bagian, e_bagian_name FROM tr_bagian WHERE id_company = '$this->id_company' AND i_bagian IN (
            SELECT i_bagian FROM tr_tujuan_menu WHERE id_company = '$this->id_company' AND i_menu = '$this->i_menu' ORDER BY id
            )");
    }

    public function bagian_receive_schedule()
    {
        return $this->db->query(
            "SELECT a.id, i_bagian||'|'||id_company AS i_bagian, e_bagian_name||' - '||name AS e_bagian_name
            FROM tr_bagian a
            JOIN public.company b ON (b.id = a.id_company)
            WHERE a.id IN (SELECT id_bagian FROM tr_tujuan_menu WHERE i_menu = '$this->i_menu' AND id_company = '$this->id_company')
            ORDER BY 3"
        );
    }

    public function getbag(/* $idmaterial, $idproductwip *//* $idtypemakloon */)
    {
        /* $sql = "SELECT a.id, e_bagian_name||' - '||name AS e_bagian_name
                    FROM tr_bagian a
                    JOIN public.company b ON (b.id = a.id_company)
                    WHERE a.id IN (SELECT id_bagian FROM tr_tujuan_menu WHERE i_menu = '$this->i_menu' AND id_company = '$this->id_company')
                    AND array[$idtypemakloon] && a.id_type_makloon
                    ORDER BY 2"; */
        $sql = "SELECT DISTINCT a.id, e_bagian_name||' - '||name AS e_bagian_name
                FROM tr_bagian a
                JOIN public.company b ON (b.id = a.id_company)
                INNER JOIN tr_type_makloon c ON (c.id = ANY(a.id_type_makloon))
                WHERE  c.f_cutting = TRUE AND c.f_status = TRUE AND a.f_status = TRUE 
                AND a.id IN (SELECT id_bagian FROM tr_tujuan_menu WHERE i_menu = '$this->i_menu' AND id_company = '$this->id_company')";

        return $this->db->query($sql);
    }

    public function getbagbyid($id)
    {
        return $this->db->query("SELECT a.id, a.i_bagian, b.id as id_company, e_bagian_name||' - '||name AS e_bagian_name
        FROM tr_bagian a
        JOIN public.company b ON (b.id = a.id_company)
        WHERE a.id = '$id'");
    }

    public function get_stock($id_material, $dfrom, $dto, $i_bagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        $query = $this->db->query("SELECT round(coalesce(n_saldo_akhir,0),3) as n_stock 
            FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$i_bagian','6','') 
            WHERE id_material = '$id_material'");
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return $this->db->query("SELECT 0 n_stock");
        }
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/
    public function runningnumber($thbl, $ibagian, $i_bagian_receive=null)
    {
        /** transaksi ke cutting pakai kode STB - 20250222 */
        $type = 'STB';
        
        if ($i_bagian_receive != null) {            
            /** transaksi ke cutting baca dari id kategori jahit */
            $sql = <<<SQL
                SELECT b.e_no_doc  
                FROM tr_bagian a
                INNER JOIN tr_kategori_jahit b ON b.id = a.id_kategori_jahit 
                WHERE a.id = $i_bagian_receive
            SQL;
            
            $query = $this->db->query($sql);

            if ($query->num_rows() > 0 && @$query->row()->e_no_doc != '') {
                $type = $query->row()->e_no_doc;
            }
        }

        $sql = <<<SQL
                SELECT 
                    COALESCE (
                        MAX(CAST(SUBSTRING(i_document FROM '.*-([0-9]+)$') AS integer))
                        , 0
                    )::NUMERIC + 1 AS max	
                FROM tm_stb_material_cutting_new a
                WHERE 
                    id_company = $this->id_company
                    AND i_bagian = '$ibagian'
                    AND i_document ILIKE '$type%'
                    AND i_status <> '5'
                    AND to_char(d_document, 'YYMM') = '$thbl'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        $max = sprintf('%06d', $max);

        $kode_lokasi_pengirim = strtoupper($this->session->userdata('short'));
        // if ($type == 'STB') {
            $sql = <<<SQL
                SELECT b.e_kode_lokasi 
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type 
                WHERE i_bagian = '$ibagian' AND id_company = $this->id_company
            SQL;
            $query = $this->db->query($sql);
            $kode_lokasi_pengirim = $query->row()->e_kode_lokasi;
        // }
        if ($type == 'SJ') {
            $kode_lokasi_pengirim = strtoupper($this->session->userdata('short')) . '-' . $kode_lokasi_pengirim;
        }

        $generated = "$type-$kode_lokasi_pengirim-$thbl-$max";

        return $generated;
    }

    public function simpan($i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark)
    {
        $data = array(
            'id_company' => $this->id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_bagian_tujuan' => $i_bagian_receive,
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_stb_material_cutting_new', $data);
        return $this->db->insert_id();
    }

    public function simpandetail($id_document, $id_fccutting_material_new, $n_quantity_fc, $n_quantity_kebutuhan, $n_quantity_hasil_gelar, $n_quantity, $e_remark, $n_quantity_gelaran, $barcode = [])
    {
        $data = array(
            'id_document' => $id_document,
            'id_fccutting_material_new' => $id_fccutting_material_new,
            'n_quantity_fc' => replace_coma($n_quantity_fc),
            'n_quantity_kebutuhan' => replace_coma($n_quantity_kebutuhan),
            'n_quantity_hasil_gelar' => replace_coma($n_quantity_hasil_gelar),
            'n_quantity' => replace_coma($n_quantity),
            'n_quantity_sisa' => replace_coma($n_quantity),
            'n_quantity_gelaran' => replace_coma($n_quantity_gelaran),
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_stb_material_cutting_item_new', $data);
        $id_item = $this->db->insert_id();

        if (!empty($barcode)) {
            foreach ($barcode as $bc) {
                $qty = replace_coma($bc['n_quantity_barcode']);
                if ($qty > 0) {
                    $this->db->insert('tm_stb_material_cutting_item_new_barcode', [
                        'id_item'        => $id_item,
                        'id_btb_barcode' => $bc['id'],
                        'n_qty_prod'     => $qty,
                    ]);
                }
            }
        }
    }

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit($id)
    {
        return $this->db->query(
            "SELECT a.*, b.e_bagian_name, c.i_bagian||'|'||c.id_company as i_bagian_receive, c.e_bagian_name||' - '||d.name e_bagian_receive_name, to_char(a.d_document, 'dd-mm-yyyy') AS date_document, string_agg(e.id_fccutting_material_new::varchar,',') AS id_referensi_fc 
            FROM tm_stb_material_cutting_new a
            INNER JOIN tm_stb_material_cutting_item_new e ON (e.id_document = a.id)
            LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            LEFT JOIN tr_bagian c ON (c.id = a.id_bagian_tujuan)
            LEFT JOIN public.company d ON (d.id = c.id_company)
            WHERE a.id = '$id'
            GROUP BY 1,b.e_bagian_name, c.i_bagian,c.id_company, c.e_bagian_name,d.name,a.d_document"
        );
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id, $i_bagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        return $this->db->query(
            "SELECT DISTINCT a.*, b.v_gelar, b.v_set, c.id_product_wip, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_remark AS e_size_remark,
            b.id_material, g.i_material, g.e_material_name, h.e_satuan_name, n_saldo_akhir, z.barcode, g.f_barcode_roll, coalesce(n_saldo_akhir,0) n_stock,
            za.id_marker, zb.e_marker_name 
            FROM tm_stb_material_cutting_item_new a
            INNER JOIN tm_fccutting_material_new b ON (b.id = a.id_fccutting_material_new)
            INNER JOIN tm_fccutting_detail_new c ON (c.id = b.id_fccutting_detail)
            INNER JOIN tr_product_wip d ON (d.id = c.id_product_wip)
            INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
            LEFT JOIN tr_size f ON (f.id = d.id_size)
            INNER JOIN tr_material g ON (g.id = b.id_material)
            INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
            LEFT JOIN (
                SELECT id_material, n_saldo_akhir 
                FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$i_bagian', '6', '')
            ) i ON (i.id_material = b.id_material)
            LEFT JOIN (
                SELECT a.id_item,
                    jsonb_agg(jsonb_build_object(
                        'id', a.id_btb_barcode,
                        'kodebarcode', convert_barcode_roll(a.id_btb_barcode), 
                        'i_material_barcode', b.i_material,
                        'n_qty_prod', b.n_qty_prod,
                        'e_satuan_name', c.e_satuan_name,
                        'sisa', (b.n_qty_prod - coalesce(x.qty_digunakan,0)),
                        'n_quantity_barcode', a.n_qty_prod
                    )) AS barcode
                FROM tm_stb_material_cutting_item_new_barcode a
                INNER JOIN tm_btb_barcode b ON a.id_btb_barcode = b.id
                LEFT JOIN tr_satuan c ON b.i_satuan_code_prod = c.i_satuan_code AND b.id_company = c.id_company
                left join f_stock_btb_barcode($this->id_company) x on x.id_barcode = b.id
                group by 1
            ) z ON (z.id_item = a.id)
            LEFT JOIN tr_polacutting_new za ON za.id_product_wip = 	c.id_product_wip AND za.id_material = b.id_material AND za.f_marker_utama = 't'
            LEFT JOIN tr_marker zb ON zb.id = za.id_marker
            WHERE a.id_document = '$id'
            ORDER BY a.id
        "
        );
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $i_document, $d_document, $i_bagian, $i_bagian_receive, $e_remark)
    {
        $data = array(
            'id_company' => $this->id_company,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_bagian_tujuan' => $i_bagian_receive,
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stb_material_cutting_new', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_stb_material_cutting_item_new');
    }

    public function deleteBarcode($id_item)
    {
        $this->db->where('id_item', $id_item);
        $this->db->delete('tm_stb_material_cutting_item_new_barcode');
    }

    public function cekStokMaterial($id)
    {
        $material = $this->db->query("
            select b.id_material, d.i_material, c.i_bagian, sum(a.n_quantity) as qty
            from tm_stb_material_cutting_item_new a
            inner join tm_fccutting_material_new b on a.id_fccutting_material_new = b.id
            inner join tm_stb_material_cutting_new c on a.id_document = c.id
            inner join tr_material d on b.id_material = d.id
            where a.id_document = $id
            group by 1,2,3
        ");

        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $result = true;
        $message = '';

        if ($material->num_rows() > 0) {
            foreach($material->result() as $data) {

                $qty = $data->qty;

                $cekstok = $this->db->query("
                    SELECT id_material, n_saldo_akhir FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$data->i_bagian', '6', '') WHERE id_material = '$data->id_material'
                ")->row();
    
                if ($qty > $cekstok->n_saldo_akhir) {
                    $result = false;
                    $message = "Kuantitas Material $data->i_material Melebihi Stok Tersedia.";
                    break;
                }
            }
        } else {
            $result = false;
            $message = "Item Tidak Ditemukan.";
        }

        $data = [
            'result' => $result,
            'message' => $message
        ];

        return $data;
    }

    public function cekStokBarcode($id)
    {
        $barcode = $this->db->query("
            select a.id_btb_barcode, sum(n_qty_prod) as total_qty_prod from tm_stb_material_cutting_item_new_barcode a
            inner join tm_stb_material_cutting_item_new b on a.id_item = b.id 
            where b.id_document = $id
            group by 1
        ");

        $result = true;
        $message = '';

        if ($barcode->num_rows() > 0) {
            foreach($barcode->result() as $data) {

                $qty = $data->total_qty_prod;

                $cekstok = $this->db->query("
                    select * from f_stock_btb_barcode($this->id_company) where id_barcode = $data->id_btb_barcode
                ")->row();
    
                if ($qty > $cekstok->qty_sisa) {
                    $result = false;
                    $message = "Kuantitas Barcode Material $cekstok->i_material Melebihi Stok Tersedia.";
                    break;
                }
            }
        }

        $data = [
            'result' => $result,
            'message' => $message
        ];

        return $data;
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_stb_material_cutting_new a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stb_material_cutting_new');", FALSE);
                $this->update_sisa($id);

                /** tujuan external maka buat order makloon barang jadi */
                /** khusus untuk cutting hanya berlaku jika bagian dari PKN ke JKN, cirinya kode dokumen pakai SJ */
                if ($this->is_company_tujuan_external($id) && $this->is_sj($id)) {
                    /** otomatis membuat order makloon */
                    require_once APPPATH . 'libraries/Generator_order_makloon.php';
                    $generator = new Generator_order_makloon($this->id_company, null, null, $this->global['folder']);
                    $generator->generate_ref($id);
                }

            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stb_material_cutting_new', $data);
    }

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function update_sisa($id)
    {
        $this->db->query(
            "UPDATE tm_fccutting_material_new a SET n_quantity_sisa = n_quantity_sisa - n_quantity_stb FROM (
                SELECT id_fccutting_material_new, n_quantity AS n_quantity_stb 
                FROM tm_stb_material_cutting_item_new WHERE id_document = '$id'
            ) b WHERE a.id = b.id_fccutting_material_new"
        );
    }

    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/
    function data_schedule($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);

        $datatables->query(
            "WITH CTE AS (
                SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
                (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
                string_agg(g.d_document::varchar,', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
                FROM tm_fccutting_material a
                INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
                INNER JOIN tr_material d ON (d.id = a.id_material)
                LEFT JOIN (
                    SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
                ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
                LEFT JOIN (
                    select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
                ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
                WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
                AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
                AND d.i_kode_group_barang = 'GRB0001' $and
                GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
                ORDER BY id_product_wip, e_color_name, i_material
            )
            SELECT no, id, i, i_periode, i_product_wip, e_product_wipname, id_product_wip, e_color_name, 
            id_material, i_material, e_material_name, e_satuan_name, n_fc_cutting, 
            n_quantity, qty, tanggal_schedule, dfrom, dto, folder, (select count(i) as jml from CTE) As jml, id_type_makloon from CTE 
            /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/
        "
        );

        $datatables->add('action', function ($data) {
            $i              = $data["i"];
            $jml            = $data["jml"];
            $folder         = $data['folder'];
            $dfrom          = $data['dfrom'];
            $dto            = $data['dto'];
            $i_periode      = $data['i_periode'];
            $id             = $data['id_product_wip'] . '|' . $data['id_material'];
            $id_material    = $data['id_material'];
            $id_product_wip = $data['id_product_wip'];
            $id_type_makloon = $data['id_type_makloon'];
            $data   = '';
            $data .= "<label class='custom-control custom-checkbox'> 
                <input type='checkbox' id='chk$i' name='chk$i' class='custom-control-input'>
                <span class='custom-control-indicator'></span>
                <span class='custom-control-description'></span>
                <input id='id_material$i' name='id_material$i' value='$id_material' type='hidden'>
                <input id='id_product_wip$i' name='id_product_wip$i' value='$id_product_wip' type='hidden'>
                <input id='id_type_makloon$i' name='id_type_makloon$i' value='$id_type_makloon' type='hidden'>
                <input id='id$i' name='id$i' value='$id' type='hidden'>
                <input id='i_periode$i' name='i_periode$i' value='$i_periode' type='hidden'>
                <input id='jml' name='jml' value='$jml' type='hidden'>";
            return $data;
        });
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('i_periode');
        $datatables->hide('id');
        $datatables->hide('n_fc_cutting');
        $datatables->hide('n_quantity');
        $datatables->hide('id_material');
        $datatables->hide('id_product_wip');
        $datatables->hide('id_type_makloon');
        return $datatables->generate();
    }

    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/


    public function dataeditdetail_schedule($id_material, $id_product_wip, $ibagian, $i_periode, $id)
    {
        return $this->db->query(
            "WITH CTE as (
                SELECT c.id, b.id_product_wip, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_remark as e_size_remark, b.n_fc_cutting, 
                c.id_material, g.i_material, g.e_material_name, h.e_satuan_name, c.n_quantity, c.v_gelar, c.v_set, g.f_barcode_roll
                FROM tm_fccutting_new a
                INNER JOIN tm_fccutting_detail_new b ON (b.id_forecast = a.id)
                INNER JOIN tm_fccutting_material_new c ON (c.id_fccutting_detail = b.id)
                INNER JOIN tr_product_wip d ON (d.id = b.id_product_wip)
                INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                LEFT JOIN tr_size f ON (f.id = d.id_size) 
                INNER JOIN tr_material g ON (g.id = c.id_material)
                INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
                WHERE c.id IN ($id)
                ORDER BY i_product_wip, e_color_name, i_material 
            ), pengurang as (
                SELECT b.id_fccutting_material_new, sum(b.n_quantity) AS n_quantity_stb
                FROM tm_stb_material_cutting_new a
                INNER JOIN tm_stb_material_cutting_item_new b ON (b.id_document = a.id)
                WHERE a.i_status in ('1', '2', '3', '6') 
                GROUP BY 1
            )
            SELECT id, a.i_product_wip, e_product_wipname, a.id_product_wip, e_color_name, e_size_remark, a, a.id_material, i_material, 
            e_material_name, e_satuan_name, qty, qty / v_gelar AS hasil_gelar, v_set, v_gelar, qty * v_set / v_gelar AS n_sisa_fc,
            a.f_barcode_roll
            FROM CTE a
            LEFT JOIN pengurang c on (c.id_fccutting_material_new = a.id), 
            LATERAL (select coalesce(n_quantity_stb,0) as n_quantity_stb) as l1,
            LATERAL (SELECT n_quantity - l1.n_quantity_stb as qty) l2
            WHERE n_quantity - l1.n_quantity_stb > 0
            ORDER BY i_product_wip ASC, id DESC;"
        );
    }


    function data_example($search, $offset, $limit)
    {
        $where = "";
        if (strlen($search) > 0) {
            $where = "WHERE (i_product_wip ILIKE '%$search%' OR e_product_wipname ILIKE '%$search%') ";
        }
        return $this->db->query(
            "WITH CTE AS (
                SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
                (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
                string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
                FROM tm_fccutting_material a
                INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
                INNER JOIN tr_material d ON (d.id = a.id_material)
                LEFT JOIN (
                    SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
                ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
                LEFT JOIN (
                    select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
                ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
                WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
                AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
                AND d.i_kode_group_barang = 'GRB0001'
                GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
                ORDER BY id_product_wip, e_color_name, i_material
            )
            SELECT id, i_product_wip, e_product_wipname, n_quantity from CTE $where
        "
        );
    }

    function data_example_limit($search, $offset, $limit)
    {
        $and = '';
        if (strlen($limit) > 0) {
            $and = "LIMIT $limit OFFSET $offset";
        }
        return $this->db->query(
            "WITH CTE AS (
                SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
                (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
                string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
                FROM tm_fccutting_material a
                INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
                INNER JOIN tr_material d ON (d.id = a.id_material)
                LEFT JOIN (
                    SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
                ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
                LEFT JOIN (
                    select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
                ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
                WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
                AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
                AND d.i_kode_group_barang = 'GRB0001'
                GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
                ORDER BY id_product_wip, e_color_name, i_material
            )
            SELECT id, i_product_wip, e_product_wipname, n_quantity from CTE WHERE (i_product_wip ILIKE '%$search%' OR e_product_wipname ILIKE '%$search%') 
            $and
        "
        );
    }

    public function schedule_detail($folder, $dfrom, $dto, $i_product_wip, $i_material)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $where_and = "";
        if ($i_product_wip) {
            $i_product_wip = to_pg_array($i_product_wip);
            $where_and = "AND a.id_product_wip IN ($i_product_wip)";
        }

        $like = "";
        if ($i_material) {
            $i_material = to_pg_array($i_material);
            $like = "AND a.id_material IN ($i_material)";
        }

        // $sql = "WITH CTE AS (
        //     SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
        //     a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
        //     (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
        //     string_agg(g.d_document::varchar,', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon,
        //     s.e_remark AS e_size_remark
        //     FROM tm_fccutting_material a
        //     INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
        //     INNER JOIN tr_material d ON (d.id = a.id_material)
        //     LEFT JOIN (
        //         SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
        //     ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
        //     LEFT JOIN (
        //         select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
        //             LATERAL (SELECT unnest(id_referensi) as item) l1 
        //             WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
        //             FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
        //             WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
        //             group by 1,2,3    
        //     ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))            
        //     INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
        //     LEFT JOIN tr_size s ON s.id = b.id_size
        //     WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
        //     AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
        //     AND d.i_kode_group_barang = 'GRB0001' $and $or $like
        //     GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon, s.e_remark
        //     ORDER BY id_product_wip, e_color_name, i_material
        // )
        // SELECT no, id, i, i_periode, i_product_wip, e_product_wipname, id_product_wip, e_color_name, 
        // id_material, i_material, e_material_name, e_satuan_name, n_fc_cutting, 
        // n_quantity, qty, tanggal_schedule, dfrom, dto, folder, (select count(i) as jml from CTE) As jml, id_type_makloon, e_size_remark from CTE 
        // /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/";

        // var_dump($sql);

        $sql = <<<SQL
            with CTE as (
                select 0 as no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname, a.id_product_wip, a.e_color_name, 
                a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, 
                a.n_quantity,  round(a.n_quantity * a.n_fc_cutting, 2) AS qty, string_agg(g.d_document::varchar, ', ') tanggal_schedule, '$dfrom' dfrom, '$dto' dto, '$folder' folder, 
                row_number() over ( order by a.id) as i, a.id, a.id_type_makloon, s.e_remark as e_size_remark , a.id_forecast , concat(ab.i_document, ' (', ab.i_periode, ')') as i_doc
                from tm_fccutting_material a
                inner join tm_fccutting ab on (ab.id = a.id_forecast)
                inner join tr_material d on (d.id = a.id_material)
                left join (
                    select
                        id_document,
                        id_product_wip,
                        d_schedule d_document
                    from tm_schedule_jahit_item_new 
                ) g on ( g.id_product_wip = a.id_product_wip and g.id_document = any(a.id_referensi))
                inner join tr_product_wip b on b.id = a.id_product_wip
                left join tr_size s on s.id = b.id_size
                where
                    ab.i_status = '6' and ab.id_company = '$this->id_company'
                    and d.i_kode_group_barang = 'GRB0001'
                    and ab.d_document between '$dfrom' and '$dto'
                group by 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, a.id, a.id_type_makloon, s.e_remark , a.id_forecast, ab.i_document, ab.i_periode 	
                order by id_product_wip, e_color_name, i_material 
            ), pengurang as (
                select
                    b.id_referensi,
                    a.id_product_wip,
                    a.id_material,
                    sum(a.n_quantity) as n_quantity_stb
                from tm_stb_material_cutting_item a
                inner join tm_stb_material_cutting b on (b.id = a.id_document)
                inner join cte c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and c.id_forecast = any(b.id_referensi))
                where i_status in ('1', '2', '3', '6') 
                group by 1, 2, 3
            )
            select no, id, i, i_periode, a.i_product_wip, e_product_wipname, a.id_product_wip, e_color_name, a.id_material, i_material, 
            e_material_name, e_satuan_name, n_fc_cutting, n_quantity, qty - l1.n_quantity_stb as qty, tanggal_schedule, dfrom, dto, folder, 
            (select count(i) as jml from CTE) as jml, id_type_makloon, e_size_remark, id_forecast, i_doc from CTE a
            left join pengurang c on (a.id_product_wip = c.id_product_wip and a.id_material = c.id_material and a.id_forecast = any(c.id_referensi))
            , lateral (select coalesce(n_quantity_stb,0) as n_quantity_stb) as l1 
            where qty - l1.n_quantity_stb > 0 $where_and            
        SQL;

        return $this->db->query($sql);
    }

    public function schedule_detail_material($dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        return $this->db->query("WITH CTE AS (
            SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
            a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
            (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
            string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
            FROM tm_fccutting_material a
            INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
            INNER JOIN tr_material d ON (d.id = a.id_material)
            LEFT JOIN (
                SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
            ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
            LEFT JOIN (
                select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
            ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
            WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
            AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
            AND d.i_kode_group_barang = 'GRB0001' $and
            GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
            ORDER BY id_product_wip, e_color_name, i_material
        )
        SELECT DISTINCT id_material, i_material, e_material_name from CTE
        /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/");
    }

    public function schedule_detail_wip($dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND ab.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        return $this->db->query("WITH CTE AS (
            SELECT 0 AS no, a.i_periode, a.i_product_wip, initcap(a.e_product_wipname) e_product_wipname,  a.id_product_wip, a.e_color_name, 
            a.id_material, a.i_material, initcap(a.e_material_name) e_material_name, initcap(a.e_satuan_name) e_satuan_name, a.n_fc_cutting, a.n_quantity, 
            (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE(h.n_quantity,0)) qty,
            string_agg(g.d_document::varchar,', ') tanggal_schedule, ROW_NUMBER() OVER (ORDER BY a.id) AS i, a.id, a.id_type_makloon
            FROM tm_fccutting_material a
            INNER JOIN tm_fccutting ab ON (ab.id = a.id_forecast)
            INNER JOIN tr_material d ON (d.id = a.id_material)
            LEFT JOIN (
                SELECT id_document, id_product_wip, d_schedule d_document FROM tm_schedule_jahit_item_new
            ) g ON ( g.id_product_wip = a.id_product_wip AND g.id_document = any(a.id_referensi))
            LEFT JOIN (
                select (select  array_agg(distinct l1.item) from tm_stb_material_cutting,
                    LATERAL (SELECT unnest(id_referensi) as item) l1 
                    WHERE id_company = '$this->id_company' and i_status IN ('1','2','3','6')) as id_referensi, id_product_wip, id_material, sum(n_quantity) as n_quantity
                    FROM tm_stb_material_cutting_item a, tm_stb_material_cutting b 
                    WHERE b.id = a.id_document AND i_status IN ('1','2','3','6')
                    group by 1,2,3    
            ) h ON ( h.id_product_wip = a.id_product_wip AND a.id_material = h.id_material AND a.id_forecast = ANY(h.id_referensi))
            WHERE ab.i_status = '6' AND ab.id_company = '$this->id_company'
            AND (round(a.n_quantity * a.n_fc_cutting, 2) - COALESCE (h.n_quantity,0)) > 0
            AND d.i_kode_group_barang = 'GRB0001' $and
            GROUP BY 12,2,3,4,5,6,7,8,9,10,11,12,a.id,h.n_quantity,a.id_type_makloon
            ORDER BY id_product_wip, e_color_name, i_material
        )
        SELECT DISTINCT i_product_wip, e_product_wipname||' - '||initcap(e_color_name) as e_product_wipname, id_product_wip from CTE 
        /*where i_product_wip = 'DGT7403' and i_material = 'KAI0267'*/");
    }

    public function dataedit_print($id)
    {
        return $this->db->query("SELECT a.*, b.e_bagian_name, a.id_bagian_tujuan, d.name AS e_company_receive_name,
                c.e_bagian_name AS e_bagian_receive_name, 
                to_char(a.d_document, 'dd-mm-yyyy') AS date_document,
                d.name AS e_company_receive_name,
                COALESCE(mm.i_document, ' - ') AS i_document_om
            FROM tm_stb_material_cutting_new a
            LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            LEFT JOIN tr_bagian c ON (c.id = a.id_bagian_tujuan)
            LEFT JOIN public.company d ON (d.id = c.id_company)
            LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_stb_material_cutting_new' AND mm.i_status = '6'
            WHERE a.id = '$id'");
    }

    public function dataeditdetail_print($id, $i_bagian)
    {
        return $this->db->query(
            "SELECT d.id AS id_product, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_size_name AS e_size_remark,
            m.i_material, m.e_material_name, a.n_quantity, b.v_gelar, s.e_satuan_name, a.e_remark
            FROM tm_stb_material_cutting_item_new a
            INNER JOIN tm_fccutting_material_new b ON (b.id = a.id_fccutting_material_new)
            INNER JOIN tm_fccutting_detail_new c ON (c.id = b.id_fccutting_detail)
            INNER JOIN tr_product_wip d ON (d.id = c.id_product_wip)
            INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
            INNER JOIN tr_size f ON (f.id = d.id_size)
            INNER JOIN tr_material m ON (m.id = b.id_material)
            INNER JOIN tr_satuan s ON (s.i_satuan_code = m.i_satuan_code AND m.id_company = s.id_company)
            WHERE a.id_document = $id
            ORDER BY 2, m.i_material"
        );
    }

    public function dataeditdetail_print_sheet($id, $i_bagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $sql = <<<SQL
            SELECT DISTINCT d.id AS id_product_wip, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_size_name AS e_size_remark,
            m.i_material, m.e_material_name, a.n_quantity, b.v_gelar, s.e_satuan_name, a.e_remark, p.i_panel, p.bagian, p.n_qty_penyusun, COALESCE(a.n_quantity_gelaran, 0) as gelaran
            FROM tm_stb_material_cutting_item_new a
            INNER JOIN tm_fccutting_material_new b ON (b.id = a.id_fccutting_material_new)
            INNER JOIN tm_fccutting_detail_new c ON (c.id = b.id_fccutting_detail)
            INNER JOIN tr_product_wip d ON (d.id = c.id_product_wip)
            INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
            INNER JOIN tr_size f ON (f.id = d.id_size)
            INNER JOIN tr_material m ON (m.id = b.id_material)
            INNER JOIN tr_satuan s ON (s.i_satuan_code = m.i_satuan_code AND m.id_company = s.id_company)
            LEFT JOIN tr_polacutting_new r ON r.id_product_wip = d.id AND r.id_material = m.id AND r.f_kain_utama = 't' and r.f_marker_utama = 't'
            LEFT JOIN tm_panel_item p ON p.id_product_wip = d.id AND p.id_material = m.id and p.id_marker = r.id_marker
            WHERE a.id_document = $id
            ORDER BY 2, m.i_material
            /* SELECT
                c.i_material,
                b.i_product_wip,
                c.e_material_name,
                cc.e_satuan_name,
                b.e_product_wipname,
                bb.e_color_name,
                b.i_satuan_code,
                s.e_remark AS e_size_remark,
                p.i_panel, p.bagian, p.n_qty_penyusun, COALESCE(r.v_gelar, 0) as gelaran,
                a.*
            FROM tm_stb_material_cutting_item a
            LEFT JOIN tr_material c ON (c.id = a.id_material) 
            LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
            LEFT JOIN tr_product_wip b ON (b.id = a.id_product_wip)
            LEFT JOIN tr_color bb ON (bb.i_color = b.i_color AND b.id_company = bb.id_company)
            LEFT JOIN (
                    SELECT id_material, n_saldo_akhir 
                    FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$i_bagian')                     
                ) ccc ON (ccc.id_material = a.id_material)
            LEFT JOIN tr_size s ON s.id = b.id_size
            LEFT JOIN tm_panel_item p ON p.id_product_wip = b.id AND p.id_material = c.id AND p.id_marker = 1
            LEFT JOIN tr_polacutting_new r ON r.id_product_wip = b.id AND r.id_material = c.id AND r.f_kain_utama = 't'
            WHERE id_document = '$id'
            AND (a.id_product_wip::varchar||a.id_material::varchar) IN (
                /** array string */
                SELECT id_product_wip::varchar||id_material::varchar
                FROM tm_stb_material_cutting_item 
                WHERE id_document = $id
            ) AND cardinality(id_type_makloon) > 0
            ORDER BY id_product_wip ASC, c.i_material */
        SQL;

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function get_kode_lokasi_bagian($i_bagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->id_company;
        }

        $sql = "SELECT e_kode_lokasi
                FROM tr_bagian tb
                INNER JOIN tr_type tt ON tt.i_type = tb.i_type AND tb.id_company = '$id_company'
                AND tb.i_bagian = '$i_bagian'";

        return $this->db->query($sql);
    }

    public function data_fccutting($i_menu, $folder, $dfrom, $dto, $i_tujuan = null, $id_referensi_fc = null)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);

        /* $where_and = '';
        if ($i_tujuan != null) {
            $id_type_makloon = $this->get_tujuan_makloon($i_tujuan);
            $where_and = "AND id_type_makloon && ARRAY[$id_type_makloon]";
        } */

        $where_like = '';
        if ($id_referensi_fc != null) {
            $where_like = "AND c.id NOT IN ($id_referensi_fc)";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH CTE as (
                SELECT row_number() over ( order by d.i_product_wip, e_color_name, i_material) as i, c.id, a.i_periode, concat(a.i_document, ' (', a.i_periode, ')') as i_doc, b.id_product_wip, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_remark as e_size_remark, b.n_fc_cutting, 
                    c.id_material, g.i_material, g.e_material_name, h.e_satuan_name, c.n_quantity, c.v_gelar, c.v_set, g.f_barcode_roll, string_agg(i.d_document::varchar, ', ') tanggal_schedule
                FROM tm_fccutting_new a
                INNER JOIN tm_fccutting_detail_new b ON (b.id_forecast = a.id)
                INNER JOIN tm_fccutting_material_new c ON (c.id_fccutting_detail = b.id)
                INNER JOIN tr_product_wip d ON (d.id = b.id_product_wip)
                INNER JOIN tr_product_base dd ON dd.id = d.id_product_base
                INNER JOIN tr_color e ON (e.i_color = dd.i_color AND dd.id_company = e.id_company)
                LEFT JOIN tr_size f ON (f.id = dd.id_size) 
                INNER JOIN tr_material g ON (g.id = c.id_material)
                INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
                left join (
                    select
                        id_document,
                        id_product_wip,
                        d_schedule d_document
                    from tm_schedule_jahit_item_new 
                ) i on (i.id_product_wip = b.id_product_wip and i.id_document = any(a.id_referensi))
                WHERE a.d_document BETWEEN '$dfrom' AND '$dto' AND a.id_company = $this->id_company AND a.i_status = '6' $where_like
                GROUP BY 2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,18
                ORDER BY i_product_wip, e_color_name, i_material 
            ), pengurang as (
                SELECT b.id_fccutting_material_new, sum(b.n_quantity) AS n_quantity_stb
                FROM tm_stb_material_cutting_new a
                INNER JOIN tm_stb_material_cutting_item_new b ON (b.id_document = a.id)
                WHERE a.i_status in ('1', '2', '3', '6') 
                GROUP BY 1
            )
            select a.id as no, '' as edit, a.id, i, i_doc, i_periode, a.i_product_wip, e_product_wipname, a.id_product_wip, e_color_name, e_size_remark, round(qty * a.v_set / a.v_gelar,0) as n_fc_cutting, a.id_material, i_material, 
            e_material_name, initcap(m.e_marker_name) e_marker_name, e_satuan_name, n_quantity, qty, a.v_gelar, a.v_set,  tanggal_schedule, qty / a.v_gelar AS hasil_gelar, round(qty * a.v_set / a.v_gelar,0) AS n_sisa_fc, a.f_barcode_roll,
            (select count(i) as jml from CTE) as jml, CASE WHEN p.id ISNULL THEN 'Forecast Cutting Tidak Sesuai Redaksi' ELSE 'Sesuai' END AS status
            from CTE a
            LEFT JOIN tr_polacutting_new p ON (p.id_product_wip = a.id_product_wip AND a.id_material = p.id_material AND p.v_gelar = a.v_gelar AND a.v_set = p.v_set AND p.f_marker_utama = TRUE AND p.f_status = TRUE)
            LEFT JOIN tr_marker m on (p.id_marker = m.id)
            left join pengurang c on (c.id_fccutting_material_new = a.id), 
            lateral (select coalesce(n_quantity_stb,0) as n_quantity_stb) as l1 ,
            LATERAL (SELECT n_quantity - l1.n_quantity_stb as qty) l2
            where qty > 0
            ORDER BY i_periode DESC, i_product_wip ASC, a.id DESC"
        );

        $datatables->edit('edit', function ($data) {
            $i              = $data["i"];
            $id             = $data["id"];
            $jml            = $data["jml"];
            $i_periode      = $data['i_periode'];
            $id_forecast    = $data['id'];
            $id_material    = $data['id_material'];
            $id_product_wip = $data['id_product_wip'];
            $hasil_gelar    = $data['hasil_gelar'];
            $v_set          = $data['v_set'];
            $v_gelar        = $data['v_gelar'];
            $status         = $data['status'];
            $f_barcode_roll = $data['f_barcode_roll'];

            // $id             = $id_product_wip . '|' . $id_material. '|' . $id_fc;
            // $id_type_makloon = $data['id_type_makloon'];
            $data   = '';
            if ($status == 'Sesuai') {
                $data .= "<label class='custom-control custom-checkbox'> 
                    <input type='checkbox' id='chk$i' name='chk$i' data-i='$i' data-id='$id' class='custom-control-input cekbok'>
                    <span class='custom-control-indicator'></span>
                    <span class='custom-control-description'></span>
                    <input id='id_material$i' name='id_material$i' value='$id_material' type='hidden'>
                    <input id='hasil_gelar$i' name='hasil_gelar$i' value='$hasil_gelar' type='hidden'>
                    <input id='v_gelar$i' name='v_gelar$i' value='$v_gelar' type='hidden'>
                    <input id='v_set$i' name='v_set$i' value='$v_set' type='hidden'>
                    <input id='id_product_wip$i' name='id_product_wip$i' value='$id_product_wip' type='hidden'>
                    <input id='id$i' name='id$i' value='$id' type='hidden'>
                    <input id='i_periode$i' name='i_periode$i' value='$i_periode' type='hidden'>
                    <input id='id_forecast$i' name='id_forecast$i' value='$id_forecast' type='hidden'>
                    <input id='f_barcode_roll$i' name='f_barcode_roll$i' value='$f_barcode_roll' type='hidden'>
                    <input id='jml' name='jml' value='$jml' type='hidden'>";
            }
            return $data;
        });

        $datatables->edit('e_marker_name', function ($data) {
            $e_marker_name = $data['e_marker_name'];
            $color = 'info';
            return '<span class="label label-' . $color . ' label-rouded">' . $e_marker_name . '</span>';
        });

        $datatables->edit('status', function ($data) {
            $status = $data['status'];
            $color = ($status == 'Sesuai') ? 'success' : 'danger';
            return '<span class="label label-' . $color . ' label-rouded">' . $status . '</span>';
        });

        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('i_periode');
        $datatables->hide('id');
        $datatables->hide('hasil_gelar');
        $datatables->hide('f_barcode_roll');
        // $datatables->hide('v_set');
        // $datatables->hide('v_gelar');
        $datatables->hide('n_sisa_fc');
        // $datatables->hide('n_fc_cutting');
        $datatables->hide('n_quantity');
        $datatables->hide('id_material');
        $datatables->hide('id_product_wip');
        // $datatables->hide('id_type_makloon');
        return $datatables->generate();
    }

    public function get_tujuan_makloon($bagian)
    {
        /** contoh format i_bagian CUT001|19 */
        $array_bagian = explode("|", urldecode($bagian));
        $i_bagian = $array_bagian[0];
        $id_company = $array_bagian[1];

        $sql = <<<SQL
            SELECT REPLACE(btrim(jsonb_agg(id_type_makloon)::TEXT, '[]'), '"', '') id_type_makloon FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $id_company
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return $query->row()->id_type_makloon;
        }

        return '';
    }

    public function get_v_gelar($id_product_wip, $id_material)
    {
        $sql = "SELECT * FROM tr_polacutting_new WHERE id_product_wip = $id_product_wip AND id_material = $id_material AND v_gelar > 0;";
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $this->db->query($sql)->row()->v_gelar;
        }

        return 0;
    }

    public function dataeditdetail_print_khc($id)
    {
        $sql = <<<SQL
                WITH CTE AS (
                    SELECT a.*, bg.e_bagian_name AS e_type_makloon_name, b.v_gelar, b.v_set, c.id_product_wip, d.i_product_wip, d.e_product_wipname, e.e_color_name, f.e_remark AS e_size_remark,
                        b.id_material, g.i_material, g.e_material_name, h.e_satuan_name, round(a.n_quantity_gelaran * b.v_set,2) AS n_quantity_product
                    FROM tm_stb_material_cutting_item_new a
                    INNER JOIN tm_stb_material_cutting_new ab ON (ab.id = a.id_document)
                    INNER JOIN tr_bagian bg ON (bg.id = ab.id_bagian_tujuan)
                    INNER JOIN tm_fccutting_material_new b ON (b.id = a.id_fccutting_material_new)
                    INNER JOIN tm_fccutting_detail_new c ON (c.id = b.id_fccutting_detail)
                    INNER JOIN tr_product_wip d ON (d.id = c.id_product_wip)
                    INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                    LEFT JOIN tr_size f ON (f.id = d.id_size)
                    INNER JOIN tr_material g ON (g.id = b.id_material)
                    INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
                    WHERE a.id_document = '$id'
                )
                SELECT DISTINCT e.d_document AS d_schedule_unit_jahit, 
                    TRIM(REPLACE (a.e_type_makloon_name, 'MAKLOON', '')) e_type_makloon_name,
                    j.n_quantity_gelaran_realisasi, j.n_quantity_realisasi, j.e_remark AS e_remark_realisasi,
                    a.*                    
                FROM CTE a
                LEFT JOIN tm_fccutting_material_new b ON b.id = a.id_fccutting_material_new
                LEFT JOIN tm_fccutting_detail_new c ON c.id = b.id_fccutting_detail
                LEFT JOIN tm_fccutting_new d ON d.id = c.id_forecast 
                LEFT JOIN tm_schedule_jahit e ON e.id = ANY(d.id_referensi)
                LEFT JOIN tr_polacutting_new f ON f.id_material = a.id_material 
                    AND f.id_product_wip = a.id_product_wip
                    AND f.v_gelar = a.v_gelar
                /* LEFT JOIN tr_type_makloon g ON g.id = ANY (f.id_type_makloon) */
                LEFT JOIN tm_masuk_material_cutting_item_new h ON h.id_document_referensi_item = a.id
                LEFT JOIN tm_schedule_cutting_item_new i ON i.id_masuk_material_cutting_item = h.id
                LEFT JOIN tm_realisasi_cutting_item j ON j.id_schedule_cutting_item = i.id
        SQL;

        return $this->db->query($sql);
    }

    public function is_company_tujuan_external($id)
    {
        $result = false;
        $sql = <<<SQL
            SELECT a.*, b.id_company AS id_company_tujuan
            FROM tm_stb_material_cutting_new a
            INNER JOIN tr_bagian b on b.id = a.id_bagian_tujuan
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if (
            $query->num_rows() > 0 &&
            ($query->row()->id_company != $query->row()->id_company_tujuan)
        ) {
            $result = true;
        }

        return $result;
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_stb_material_cutting_new SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }

    public function is_sj($id)
    {
        $sql = "SELECT * FROM tm_stb_material_cutting_new WHERE id = $id";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            if (strpos(strtolower(@$result->i_document), 'sj') !== false) {
                return true;
            }
        }

        return false;
    }

}
/* End of file Mmaster.php */
