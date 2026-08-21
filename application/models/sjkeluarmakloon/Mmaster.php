<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/
    
    function data($i_menu,$folder,$dfrom,$dto)
    {
        if ($dfrom!='' && $dto!='') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        }else{
            $and   = "";
        }

        /* $cek = $this->db->query("SELECT
                i_bagian
            FROM
                tm_keluar_makloon a
            WHERE
                i_status <> '5'
                AND id_company = '$this->id_company'
                $and
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->i_departement'
                        AND id_company = '$this->id_company'
                        AND username = '$this->username')

        ", FALSE);
        if ($this->i_departement=='1') {
            $bagian = "";
        }else{
            if ($cek->num_rows()>0) {                
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            }else{
                $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->i_departement'
                        AND id_company = '$this->id_company'
                        AND username = '$this->username')";
            }
        } */
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("WITH CTE AS (SELECT
                DISTINCT 0 AS NO,
                a.id AS id,
                e2.e_bagian_name as bagian_pembuat,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                to_char(a.d_estimate, 'dd-mm-yyyy') AS d_estimate,
                e_nama_kategori,
                d.e_supplier_name,
                e.e_bagian_name,
                e_status_name,
                label_color,
                a.i_status,
                l.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                a.i_bagian,
                CASE 
                    WHEN mm.id IS NOT NULL THEN TRUE
                    ELSE FALSE
                END AS is_om_valid,
                a.f_printed, a.n_print, a.n_revisi
            FROM
                tm_keluar_makloon a
            INNER JOIN tr_status_document b ON
                (b.i_status = a.i_status)
            INNER JOIN tr_bagian e ON
                (e.i_bagian = a.i_bagian_receive AND a.id_company = e.id_company)
            INNER JOIN tr_bagian e2 ON (e2.i_bagian = a.i_bagian AND a.id_company = e2.id_company)
            LEFT JOIN tr_supplier d ON
                (d.id = a.id_supplier)
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
            LEFT JOIN tr_kategori_jahit j on (j.id = a.id_kategori_jahit)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            LEFT JOIN tm_order_makloon_material mm ON mm.id_document_ref = a.id AND 'tm_keluar_makloon' = mm.table_name AND mm.i_status = '6'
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
            ORDER BY
                a.id ASC)
            SELECT NO, id, bagian_pembuat, i_document, d_document, d_estimate, e_nama_kategori, e_supplier_name, e_bagian_name, e_status_name,
                label_color, i_status, i_level, e_level_name, id_closing, i_menu, folder, dfrom, dto, i_bagian, is_om_valid, f_printed, n_print, n_revisi
            FROM CTE 
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
            ", FALSE
        );

        $datatables->edit('e_nama_kategori', function ($data) {
            $i_status = $data['e_nama_kategori'];
            if ($i_status == 'Internal') {
                $color = 'info';
            }else{
                $color = 'primary';
            }
            return '<span class="label label-'.$color.' label-rouded">' . $data['e_nama_kategori'] . '</span>';
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            $n_revisi = $data['n_revisi'];
            if ($i_status == '2') {
                /** tambah label revisi */
                $is_revisi = '';
                if ($n_revisi > 0) {
                    $is_revisi = ' Revisi';
                    /** 17 -> Revisi dokumen */
                    $data['label_color'] = $this->get_label_color('17');
                }
                $angka_revisi = ($n_revisi > 1) ? ' ke-'. $n_revisi : ' ';
                
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . $is_revisi . $angka_revisi;
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            /** cetak material dan pengesetan boleh tanpa approval OM - 20250806 */
            // $is_om_valid = true;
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
                        $text  = 'Menunggu OM Final Approve';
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
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $i_bagian   = $data['i_bagian'];
            $id_closing   = $data['id_closing'];
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            /** cetak material dan pengesetan boleh tanpa approval OM - 20250806 */
            // $is_om_valid = true;
            $is_sj = (strpos(strtolower($data['i_document']), "sj") !== false) ? true: false;
            $data       = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '17')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1) ) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status=='1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }
                
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    if ($is_sj) {
                        /** sementara tidak perlu menunggu approve OM */
                        if ($is_om_valid) {
                            $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                            $data .= "<a href=\"#\" title='Print Rincian STB' onclick='cetak_rincian(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-danger fa-lg mr-3'></i></a>";    
                        }
                    } else {
                        $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                        $data .= "<a href=\"#\" title='Print Rincian STB' onclick='cetak_rincian(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-danger fa-lg mr-3'></i></a>";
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
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_bagian');
        $datatables->hide('id_closing');
        $datatables->hide('is_om_valid');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');
        $datatables->hide('n_revisi');
        return $datatables->generate();
    }

    /*----------  TYPE MAKLOON  ----------*/    

    public function type($i_menu)
    {
        $this->db->select('a.id, e_type_makloon_name AS e_name')->distinct();
        $this->db->from('tr_type_makloon a');
        // $this->db->join('tr_type_makloon b','b.id = a.id_makloon AND a.id_company = b.id_company','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('a.id_company', $this->id_company);
        // $this->db->where('a.i_menu', $i_menu);
        $this->db->order_by('e_type_makloon_name');
        return $this->db->get();
    }

    /*----------  JENIS KELUAR  ----------*/    

    public function jenis()
    {
        return $this->db->order_by('id','desc')->get_where('tr_kategori_jahit', ['f_status'=>'t']);
    }

    /*----------  BACA BAGIAN PEMBUAT  ----------*/    

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('i_departement', $this->i_departement);
        $this->db->where('a.f_status', 't');
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->id_company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */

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

    /*----------  BACA PARTNER  ----------*/    

    public function partner($idtype,$cari)
    {
        return $this->db->query("SELECT
                DISTINCT b.id,
                b.e_supplier_name AS e_name
            FROM
                tr_supplier b 
            INNER JOIN tr_supplier_makloon c ON
                (c.i_supplier = b.i_supplier
                AND b.id_company = c.id_company)
            INNER JOIN tr_type_makloon e ON
                (e.i_type_makloon = c.i_type_makloon
                AND c.id_company = e.id_company)
            WHERE
                e.id = $idtype
                AND b.e_supplier_name ILIKE '%$cari%'
                AND b.id_company = '$this->id_company'
            ORDER BY
                2
        ", FALSE);
    }  

    /*----------  DETAIL PARTNER  ----------*/
    
    public function detailpartner($idsupplier)
    {
        return $this->db->query("SELECT i_type_pajak, n_diskon FROM tr_supplier WHERE id = $idsupplier ", FALSE);
    }  

    public function product_wip($cari, $dfrom, $dto)
    {
        // $dfrom = formatYmd($dfrom);
        // $dto = formatYmd($dto);
        // return $this->db->query("SELECT DISTINCT
        //         c.id,
        //         c.i_product_wip,
        //         c.e_product_wipname,
        //         d.e_color_name,
        //         s.e_remark AS e_size_remark
        //         /* sum(coalesce(b.n_quantity,0)) n_quantity */
        //     FROM
        //         tm_schedule_jahit a
        //     INNER JOIN tm_schedule_jahit_item_new b ON
        //         (b.id_document = a.id)
        //     LEFT JOIN tr_product_wip c ON
        //         (c.id = b.id_product_wip)
        //     LEFT JOIN tr_color d ON (d.i_color = c.i_color AND c.id_company = d.id_company)
        //     LEFT JOIN tr_size s ON s.id = c.id_size
        //     WHERE
        //         a.i_status = '6'
        //         -- AND a.d_document BETWEEN '$dfrom' AND '$dto'
        //         AND (c.i_product_wip ILIKE '%$cari%' OR c.e_product_wipname ILIKE '%$cari%')
        //         AND 
        //     ORDER BY 2,3
        //     /* GROUP BY
        //         1,2,3 */");
        return $this->db->query(
            "SELECT DISTINCT
                    c.id,
                    c.i_product_wip,
                    c.e_product_wipname,
                    d.e_color_name,
                    s.e_remark AS e_size_remark
                FROM tr_product_wip c
                INNER JOIN tr_product_base e ON e.id = c.id_product_base
                INNER JOIN tr_color d ON (d.i_color = e.i_color AND e.id_company = d.id_company)
                INNER JOIN tr_size s ON s.id = c.id_size
                WHERE c.id_company = '$this->id_company' AND e.f_hidden = 'f'
                    AND c.f_status = TRUE
                    AND (c.i_product_wip ILIKE '%$cari%' OR c.e_product_wipname ILIKE '%$cari%')
                ORDER BY 2,3"
        );
    }

    public function product_material($cari, $dfrom, $dto, $id_product_wip, $i_bagian, $f_jasa = null)
    {
        // $dfrom = formatYmd($dfrom);
        // $dto = formatYmd($dto);

        /* default parameter cek stok */
        $d_jangka_awal = '9999-01-01'; $d_jangka_akhir = '9999-01-31';
        $d_from = date('Y-m-01');
        $d_to = date('Y-m-d');
        $periode = date('Ym', strtotime($d_from));

        $where_f_jasa = '';
        if($f_jasa != null) {
            $where_f_jasa = "AND a.f_jasa = '$f_jasa'";
        }
        
        $sql = <<<SQL
            SELECT
                a.id,
                a.i_material,
                a.e_material_name,
                e.e_satuan_name,
                COALESCE(f.n_saldo_akhir, 0) n_saldo_akhir,
                a.f_barcode_roll
            FROM tr_material a            
            INNER JOIN tr_satuan e ON(e.i_satuan_code = a.i_satuan_code AND a.id_company = e.id_company)
            LEFT JOIN f_mutasi_material_git($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', '') f ON f.id_material = a.id
            WHERE (a.i_material ILIKE '%$cari%' OR a.e_material_name ILIKE '%$cari%') AND a.id_company = '$this->id_company' AND a.f_status = TRUE $where_f_jasa
            ORDER BY 2,3
        SQL;

        return $this->db->query($sql);
    }

    public function product($cari, $dfrom, $dto, $idtype)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
        return $this->db->query("SELECT
                d.id,
                d.i_material,
                d.e_material_name,
                e.e_satuan_name,
                round(sum(coalesce(b.n_quantity,0) * coalesce(c.n_quantity,0)),4) n_quantity
            FROM
                tm_schedule_jahit a
            INNER JOIN tm_schedule_jahit_item_new b ON
                (b.id_document = a.id)
            LEFT JOIN (
                SELECT a.id_product_wip, a.id_material, a.f_marker_utama, a.id_type_makloon,
                    case 
                        when COALESCE(c.v_panjang_bis,0) > 0 then ((1/a.v_set) * a.v_gelar) + 
                        (COALESCE (v_bisbisan,0)/COALESCE (v_panjang_bis,0)) 
                        else ((1/a.v_set) * a.v_gelar) 
                    end as n_quantity
                FROM tr_polacutting_new a
                left join tr_material_bisbisan c on (c.id = a.id_bisbisan and a.id_material = c.id_material)
                INNER JOIN tr_type_makloon b ON (b.id = ANY(a.id_type_makloon))
                WHERE id_type_makloon NOTNULL AND a.f_budgeting = 't' and a.f_status = 't'
            ) c ON
                (c.id_product_wip = b.id_product_wip /* AND '$idtype' = ANY(c.id_type_makloon)
                     AND (c.f_cutting = 't'
                        OR c.f_print = 't'
                        OR c.f_bordir = 't'
                        OR c.f_quilting = 't'
                        OR c.bagian = 'BIS-BISAN') */)
            LEFT JOIN tr_material d ON
                (d.id = c.id_material)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = d.i_satuan_code
                    AND d.id_company = e.id_company)
            WHERE
                a.i_status = '6'
                /* AND a.d_document BETWEEN '$dfrom' AND '$dto' */
                AND (d.i_material ILIKE '%$cari%' OR d.e_material_name ILIKE '%$cari%')
            GROUP BY
                1,2,3,4
            ORDER BY 3,2");
    }

    public function detail_product($id_material,$dfrom,$dto)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
        return $this->db->query("SELECT
                d.id,
                d.i_material,
                d.e_material_name,
                e.e_satuan_name,
                round(sum(b.n_quantity * c.n_quantity),4) n_quantity
            FROM
                tm_schedule_jahit a
            INNER JOIN tm_schedule_jahit_item_new b ON
                (b.id_document = a.id)
            LEFT JOIN tr_product_wip_item c ON
                (c.id_product_wip = b.id_product_wip
                    AND (c.f_cutting = 't'
                        OR c.f_print = 't'
                        OR c.f_bordir = 't'
                        OR c.f_quilting = 't'
                        OR c.bagian = 'BIS-BISAN'))
            LEFT JOIN tr_material d ON
                (d.id = c.id_material)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = d.i_satuan_code
                    AND d.id_company = e.id_company)
            WHERE
                a.i_status = '6'
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND d.id = '$id_material'
            GROUP BY
                1,2,3,4");
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/    
    public function running_number($date,$ibagian, $jenis)
    {
        $tanggal = date('Y-m-d', strtotime($date));
        $periode = date('ym', strtotime($tanggal));

        $id_company = $this->session->userdata('id_company');
        
        $type = 'STB';
        if ($jenis == '2') {
            $type = 'SJ';
        }

        $bagian_pembuat = $this->get_bagian($ibagian, $id_company);
        /** jika bagian pembuat eksternal dan tujuan masih sesama company */
        if (@$bagian_pembuat->id_kategori_jahit == 2) {
            $type = 'SJ';
        }

        /* kriteria per bagian */
        /*
        $sql = <<<SQL
                SELECT 
                    COALESCE (
                        MAX(CAST(SUBSTRING(i_document FROM '.*-([0-9]+)$') AS integer))
                        , 0
                    )::NUMERIC + 1 AS max	
                FROM tm_keluar_makloon a
                WHERE 
                    id_company = $id_company
                    AND i_bagian = '$ibagian'
                    AND i_document ILIKE '$type%'
                    AND i_status <> '5'
                    AND to_char(d_document, 'YYMM') = '$periode'
        SQL;
        */

        /* kriteria per tipe bagian */
        $sql = <<<SQL
                SELECT
                    COALESCE ( MAX(CAST(SUBSTRING(i_document FROM '.*-([0-9]+)$') AS integer)) ,
                    0 )::NUMERIC + 1 AS max
                FROM tm_keluar_makloon a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
                INNER JOIN tr_bagian c ON c.id_company = b.id_company AND c.i_type = b.i_type
                WHERE
                    a.id_company = $id_company
                    AND c.i_bagian = '$ibagian'
                    AND a.i_document ILIKE '$type%'
                    AND a.i_status <> '5'
                    AND to_char(a.d_document, 'YYMM') = '$periode'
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
                WHERE i_bagian = '$ibagian' AND id_company = $id_company
            SQL;
            $query = $this->db->query($sql);
            $kode_lokasi_pengirim = $query->row()->e_kode_lokasi;
        // }

        if ($type == 'SJ') {
            $kode_lokasi_pengirim = strtoupper($this->session->userdata('short')) . '-' . $kode_lokasi_pengirim;
        }

        $generated = "$type-$kode_lokasi_pengirim-$periode-$max";

        return $generated;
    }

    public function runningnumber_old($thbl,$tahun,$ibagian, $jenis)
    {
        $cek = $this->db->query("SELECT e_no_doc AS kode FROM tr_kategori_jahit WHERE id = '$jenis'");
        if ($cek->num_rows()>0) {
            $kode = $cek->row()->kode;
        }else{
            $kode = 'SJ';
        }
        if (strlen($kode)==2) {
            $query  = $this->db->query(
                "SELECT max(substring(i_document, 9, 4)) AS max
                FROM tm_keluar_makloon
                WHERE to_char (d_document, 'yymm') = '$thbl' AND i_status <> '5'
                AND i_bagian = '$ibagian' AND id_company = '$this->id_company'
                AND i_document ILIKE '%$kode%'"
            );
        }elseif(strlen($kode)==3) {
            $query  = $this->db->query(
                "SELECT max(substring(i_document, 10, 4)) AS max
                FROM tm_keluar_makloon
                WHERE to_char (d_document, 'yymm') = '$thbl' AND i_status <> '5'
                AND i_bagian = '$ibagian' AND id_company = '$this->id_company'
                AND i_document ILIKE '%$kode%'"
            );
        }        
        if ($query->num_rows() > 0){          
            foreach($query->result() as $row){
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number,"string");
            $n = strlen($number);        
            while($n < 4){            
                $number = "0".$number;
                $n = strlen($number);
            }
            $number = $kode."-".$thbl."-".$number;
            return $number;    
        }else{      
            $number = "0001";
            $nomer  = $kode."-".$thbl."-".$number;
            return $nomer;
        }
    }

    /*----------  CEK NO DOKUMEN  ----------*/
    
    public function cek_kode($kode,$ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_keluar_makloon');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI DATA REFERENSI  ----------*/
    
    public function datareferensi($cari,$idpartner)
    {
        return $this->db->query("            
            SELECT DISTINCT
                a.id,
                i_document
            FROM
                tm_memo_bb a
            INNER JOIN tm_memo_bb_item b ON
                (a.id = b.id_document)
            WHERE 
                id_partner = '$idpartner'
                AND e_partner_type = 'supplier'
                AND id_jenis = '1'
                AND i_status = '6'
                AND n_quantity_sisa > 0
                AND n_quantity_list_sisa > 0
                AND a.id_company = '$this->id_company'
            ORDER BY 2
        ", FALSE);
    }

    /*----------  REFERENSI HEADER  ----------*/
    
    public function ref($id)
    {
        return $this->db->query("            
            SELECT 
                to_char(d_document, 'dd-mm-yyyy') AS d_document
            FROM
                tm_memo_bb
            WHERE 
                id = $id
        ", FALSE);
    }

    /*----------  DETAIL DATA REFERENSI  ----------*/    

    public function detailreferensi($id,$tgl)
    {
        $idcompany = $this->id_company;
        $dberlaku  = date('Y-m-d', strtotime($tgl));
        $dakhir    = date('Y-m-d', strtotime('+1 year', strtotime($tgl))); /*tamabah tanggal sebanyak 1 tahun*/
        return $this->db->query("
            SELECT
                id_material,
                b.i_material,
                b.e_material_name,
                bb.e_satuan_name,
                n_quantity,
                n_quantity_sisa,
                id_material_list,
                c.i_material AS i_material_list,
                c.e_material_name AS e_material_list,
                cc.e_satuan_name AS e_satuan_list,
                n_quantity_list,
                n_quantity_list_sisa,
                y.v_unitprice,
                x.v_unitprice AS v_unitprice_list
            FROM
                tm_memo_bb_item a
            INNER JOIN tm_memo_bb aa ON
                (aa.id = a.id_document)
            INNER JOIN tr_material b ON
                (b.id = a.id_material)
            INNER JOIN tr_satuan bb ON
                (bb.i_satuan_code = b.i_satuan_code
                AND b.id_company = bb.id_company)
            INNER JOIN tr_material c ON
                (c.id = a.id_material_list)
            INNER JOIN tr_satuan cc ON
                (cc.i_satuan_code = c.i_satuan_code
                AND c.id_company = cc.id_company)
            INNER JOIN (
                SELECT
                    *
                FROM
                    (
                    SELECT
                        a.id_supplier,
                        /*a.id_type_makloon,*/
                        b.v_price_int AS v_unitprice,
                        b.id_product,
                        d_berlaku,
                        CASE
                            WHEN d_akhir ISNULL THEN '$dakhir'
                            ELSE d_akhir
                        END AS d_akhir
                    FROM
                        tr_harga_makloon_supplier a
                    INNER JOIN tr_harga_makloon_supplier_item b ON
                        (b.id_harga = a.id)
                    WHERE
                        a.f_status = 't'
                        AND a.id_company = '$idcompany' ) AS x
                WHERE
                    x.d_berlaku <= '$dberlaku'
                    AND x.d_akhir >= '$dberlaku' ) x ON
                (x.id_supplier = aa.id_partner 
                /*AND aa.id_type_makloon = x.id_type_makloon*/
                AND x.id_product = a.id_material_list)
            INNER JOIN (
                SELECT
                    *
                FROM
                    (
                    SELECT
                        a.id_supplier,
                        /*a.id_type_makloon,*/
                        b.v_price_int AS v_unitprice,
                        b.id_product,
                        d_berlaku,
                        CASE
                            WHEN d_akhir ISNULL THEN '$dakhir'
                            ELSE d_akhir
                        END AS d_akhir
                    FROM
                        tr_harga_makloon_supplier a
                    INNER JOIN tr_harga_makloon_supplier_item b ON
                        (b.id_harga = a.id)
                    WHERE
                        a.f_status = 't'
                        AND a.id_company = '$idcompany' ) AS y
                WHERE
                    y.d_berlaku <= '$dberlaku'
                    AND y.d_akhir >= '$dberlaku' ) y ON
                (y.id_supplier = aa.id_partner
                /*AND aa.id_type_makloon = y.id_type_makloon*/
                AND y.id_product = a.id_material)
            WHERE
                id_document = $id
            ORDER BY
                1,
                2
            ",
            FALSE
        );
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/    

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_makloon');
        return $this->db->get()->row()->id+1;
    }

    public function simpan($id,$idocument,$ddocument,$destimate,$ibagian,$ibagianreceive,$idtype,$idpartner,$eremark,$jenis, $f_jasa)
    {
        $data = array(
            'id'                => $id,
            'id_company'        => $this->id_company,
            'i_bagian'          => $ibagian,
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'd_estimate'        => $destimate,
            'i_bagian_receive'  => $ibagianreceive,
            'id_type_makloon'   => $idtype,
            'id_supplier'       => $idpartner,
            'e_remark'          => $eremark,
            'id_kategori_jahit' => $jenis,
            'f_jasa' => $f_jasa,
        );
        $this->db->insert('tm_keluar_makloon', $data);
    }

    public function simpandetail($id,$idmaterial,$nquantity,$idmateriallist1,$nquantitylist,$eremark, $id_wip)
    {
        if ($idmateriallist1=='' || $idmateriallist1==null) {
            $idmateriallist1 = $idmaterial;
        }
        if ($nquantitylist=='' || $nquantitylist==null) {
            $nquantitylist = $nquantity;
        }
        $data = array(
            'id_document'           => $id,
            'id_material'           => $idmaterial,
            'n_quantity'            => $nquantity,
            'n_quantity_sisa'       => $nquantity,
            'id_material_list'      => $idmateriallist1,
            'n_quantity_list'       => $nquantitylist,
            'n_quantity_list_sisa'  => $nquantitylist,
            'e_remark'              => $eremark,
            'id_product_wip'        => $id_wip,
        );
        $this->db->insert('tm_keluar_makloon_item', $data);
    }

    public function simpandetailkeluar($id, $id_keluar, $id_wip, $idmateriallist1, $nquantitylist, $eremark, $n_urutan=1, $barcode = [])
    {
        $data = array(
            'id_document'           => $id,
            'id_keluar'             => $id_keluar,
            'id_product'            => $id_wip,
            'id_material_keluar'    => $idmateriallist1,
            'n_quantity_keluar'     => $nquantitylist,
            'e_remark'              => $eremark,
            'n_urutan' => $n_urutan
        );
        $this->db->insert('tm_sj_makloon_keluar_item', $data);
        $id_item = $this->db->insert_id();

        // INSERT BARCODE BTB
        if (!empty($barcode)) {
            foreach ($barcode as $bc) {
                $qty = replace_coma($bc['n_quantity_barcode']);
                if ($qty > 0) {
                    $this->db->insert('tm_sj_makloon_keluar_item_barcode', [
                        'id_item'        => $id_item,
                        'id_btb_barcode' => $bc['id'],
                        'n_qty_prod'     => $qty,
                    ]);
                }
            }
        }
    }

    public function simpandetailmasuk($id, $id_keluar, $id_wip, $idmateriallist1, $idmateriallist2, $nquantitylist2, $nquantitylist2sisa, $id_material_bisbisan=null, $n_urutan=1)
    {
        $data = array(
            'id_document'           => $id,
            'id_keluar'             => $id_keluar,
            'id_product'            => $id_wip,
            'id_material_keluar'    => $idmateriallist1,
            'id_material_masuk'     => $idmateriallist2,
            'n_quantity_masuk'      => $nquantitylist2,
            'n_quantity_sisa'       => $nquantitylist2sisa,
            'n_urutan' => $n_urutan
        );

        if ($id_material_bisbisan != null) {
            $data['id_material_bisbisan'] = $id_material_bisbisan;
        }

        $this->db->insert('tm_sj_makloon_keluar_masuk_item', $data);
    }

    /* public function simpandetail($id,$idreff,$idmaterial,$nqty,$idmateriallist1,$nqtylist,$eremark,$vunitprice,$vunitpricelist)
    {
        $data = array(
            'id_company'            => $this->id_company,
            'id_document'           => $id,
            'id_material'           => $idmaterial,
            'id_document_reff'      => $idreff,
            'n_quantity'            => $nqty,
            'n_quantity_sisa'       => $nqty,
            'id_material_list'      => $idmateriallist1,
            'n_quantity_list'       => $nqtylist,
            'n_quantity_list_sisa'  => $nqtylist,
            'e_remark'              => $eremark,
            'v_unitprice'           => $vunitprice,
            'v_unitprice_list'      => $vunitpricelist,
        );
        $this->db->insert('tm_keluar_makloon_item', $data);
    } */

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/
    
    public function dataedit($id)
    {
        return $this->db->query("SELECT a.*, b.e_bagian_name, c.e_bagian_name e_bagian_receive_name, d.e_supplier_name, e.e_type_makloon_name, to_char(a.d_document, 'dd-mm-yyyy') AS date_document, to_char(a.d_estimate, 'dd-mm-yyyy') AS date_estimate,
            f.e_nama_kategori, mm.i_document AS i_document_om
            FROM tm_keluar_makloon a
            LEFT JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            LEFT JOIN tr_bagian c ON (c.i_bagian = a.i_bagian_receive AND a.id_company = c.id_company)
            LEFT JOIN tr_supplier d ON (d.id = a.id_supplier)
            LEFT JOIN tr_type_makloon e ON (e.id = a.id_type_makloon)
            LEFT JOIN tr_kategori_jahit f ON f.id = a.id_kategori_jahit
            LEFT JOIN tm_order_makloon_material mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_makloon' AND mm.i_status IN ('1', '2', '3', '6') 
            WHERE a.id = '$id'");
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        return $this->db->query("SELECT b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name, cc.e_satuan_name, d.i_material i_material_list, d.e_material_name e_material_name_list, dd.e_satuan_name e_satuan_name_list, a.* 
        FROM tm_keluar_makloon_item a
        LEFT JOIN tr_product_wip b ON (b.id = a.id_product_wip)
        LEFT JOIN tr_material c ON (c.id = a.id_material)
        LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
        LEFT JOIN tr_material d ON (d.id = a.id_material_list)
        LEFT JOIN tr_satuan dd ON (dd.i_satuan_code = d.i_satuan_code AND d.id_company = dd.id_company)
        WHERE id_document = '$id'
        ORDER BY b.i_product_wip, c.i_material, d.i_material");
    }

    public function datadetailprod($id)
    {
        return $this->db->query("SELECT DISTINCT a.id_product, b.i_product_wip, b.e_product_wipname FROM tm_sj_makloon_keluar_item a inner join tr_product_wip b ON (b.id = a.id_product) WHERE a.id_document = '$id' order by a.id_product DESC");
    }

    public function dataeditdetailkeluarmasuk($id)
    {
        // return $this->db->query("
        //     SELECT * FROM (
        //         SELECT b.id AS id_product, b.i_product_wip, b.e_product_wipname, d.e_color_name, c.i_material, c.e_material_name, cc.e_satuan_name, a.id_document, a.id_keluar, a.id_material_keluar as id_material, a.n_quantity_keluar AS n_quantity_keluar, 0 AS n_quantity_masuk, a.v_harga AS v_harga, 0 AS n_quantity_sisa, a.e_remark AS e_remark 
        //         FROM tm_sj_makloon_keluar_item a
        //         INNER JOIN tr_product_wip b ON (b.id = a.id_product)
        //         INNER JOIN tr_color d ON (d.i_color = b.i_color AND d.id_company = b.id_company)
        //         LEFT JOIN tr_material c ON (c.id = a.id_material_keluar)
        //         LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
        //         WHERE a.id_document = '$id'
        //         UNION ALL
        //         SELECT DISTINCT bb.id, bb.i_product_wip, bb.e_product_wipname, d.e_color_name, c.i_material, c.e_material_name, cc.e_satuan_name, a.id_document, a.id_keluar, a.id_material_masuk as id_material, 0 AS n_quantity_keluar, a.n_quantity_masuk AS n_quantity_masuk, 0 AS v_harga, a.n_quantity_sisa AS n_quantity_sisa, NULL AS e_remark
        //         FROM tm_sj_makloon_keluar_masuk_item a
        //         LEFT JOIN tm_sj_makloon_keluar_item b ON (b.id_keluar = a.id_keluar)
        //         INNER JOIN tr_product_wip bb ON (bb.id = b.id_product)
        //         INNER JOIN tr_color d ON (d.i_color = bb.i_color AND d.id_company = bb.id_company)
        //         LEFT JOIN tr_material c ON (c.id = a.id_material_masuk)
        //         LEFT JOIN tr_satuan cc ON (cc.i_satuan_code = c.i_satuan_code AND c.id_company = cc.id_company)
        //         WHERE a.id_document = '$id'
        //     ) AS x;
        // ");

        /* default parameter cek stok */
        $d_jangka_awal = '9999-01-01'; $d_jangka_akhir = '9999-01-31';
        $d_from = date('Y-m-01');
        $d_to = date('Y-m-d');
        $periode = date('Ym', strtotime($d_from));
        $i_bagian = $this->get_i_bagian($id);

        return $this->db->query("SELECT DISTINCT
            /* a.id,*/
            b.id, 
            a.id_document,
            a.id_keluar,
            a.id_product,
            bb.i_product_wip,
            bb.e_product_wipname,
            d.e_color_name,
            a.id_material_keluar,
            c.i_material as i_material_keluar,
            c.e_material_name as e_material_name_keluar,
            cc.e_satuan_name as e_satuan_name_keluar,
            a.n_quantity_keluar,
            a.v_harga,
            b.id_material_masuk,
            m.i_material as i_material_masuk,
            m.e_material_name as e_material_name_masuk,
            dd.e_satuan_name as e_satuan_name_masuk,
            b.n_quantity_masuk,
            a.e_remark,
            s.e_remark AS e_size_remark,
            COALESCE(f.n_saldo_akhir, 0) n_saldo_akhir,
            b.id_material_bisbisan,
            COALESCE(t.n_bisbisan, 0) n_bisbisan, 
            COALESCE(t.v_lebar_kain_awal, 0) v_lebar_kain_awal, 
            COALESCE(t.v_panjang_bis, 0) v_panjang_bis,
            p.e_jenis_potong,
            c.f_barcode_roll,
            z.barcode
        FROM
            tm_sj_makloon_keluar_item a
        INNER JOIN tm_sj_makloon_keluar_masuk_item b ON
            (a.id_document = b.id_document
                AND a.id_keluar = b.id_keluar
                AND (a.id_material_keluar = b.id_material_keluar
                    OR (a.id_material_keluar IS NULL
                        AND b.id_material_keluar IS NULL) ))
                AND b.n_urutan = a.n_urutan
        LEFT JOIN tr_product_wip bb ON
            (bb.id = a.id_product)
        LEFT JOIN tr_color d ON
            (d.i_color = bb.i_color
                AND d.id_company = bb.id_company)
        LEFT JOIN tr_material c ON
            (c.id = a.id_material_keluar)
        LEFT JOIN tr_satuan cc ON
            (cc.i_satuan_code = c.i_satuan_code
                AND c.id_company = cc.id_company)
        LEFT JOIN tr_material m ON
            (m.id = b.id_material_masuk)
        LEFT JOIN tr_satuan dd ON
            (dd.i_satuan_code = m.i_satuan_code
                AND m.id_company = dd.id_company)
        LEFT JOIN tr_size s ON s.id = bb.id_size
        LEFT JOIN f_mutasi_material_git($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$i_bagian', '6', '') f ON f.id_material = a.id_material_keluar
        LEFT JOIN tr_material_bisbisan t ON t.id = b.id_material_bisbisan
        LEFT JOIN tr_jenis_potong p ON p.id = t.id_jenis_potong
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
            FROM tm_sj_makloon_keluar_item_barcode a
            INNER JOIN tm_btb_barcode b ON a.id_btb_barcode = b.id
            LEFT JOIN tr_satuan c ON b.i_satuan_code_prod = c.i_satuan_code AND b.id_company = c.id_company
            LEFT JOIN f_stock_btb_barcode(27) x ON x.id_barcode = b.id
            GROUP BY 1
        ) z ON (z.id_item = a.id)
        WHERE a.id_document = '$id' ORDER BY a.id_keluar/* , a.id */, b.id");
    }

    public function dataeditdetailcetak($id)
    {        
        $sql = <<<SQL
            SELECT a.id, a.id_product, b.i_material AS i_material_keluar, 
                CASE
                    WHEN ROW_NUMBER() OVER (PARTITION BY a.id_product ORDER BY a.id) = 1 
                        THEN TRUE 
                    ELSE FALSE
                END AS show_as_product,
                b.e_material_name AS e_material_name_keluar, c.e_satuan_name AS e_satuan_name_keluar, a.n_quantity_keluar, a.e_remark,
                a.e_remark,e.i_product_base, e.e_product_basename, f.e_color_name, g.e_size_name
            FROM tm_sj_makloon_keluar_item a
            INNER JOIN tr_material b ON (b.id = a.id_material_keluar)
            INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
            INNER JOIN tr_product_wip d ON d.id = a.id_product 
            INNER JOIN tr_product_base e ON e.id = d.id_product_base 
            INNER JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company 
            INNER JOIN tr_size g ON g.id = e.id_size
            WHERE id_document = '$id' AND n_quantity_keluar > 0
            ORDER BY 1, 2, 3 ASC
        SQL;   
        
        // NEW
        $sql = <<<SQL
            SELECT
                b.i_material AS i_material_keluar,
                b.e_material_name AS e_material_name_keluar,
                c.e_satuan_name AS e_satuan_name_keluar,
                '' as e_remark,
                sum(a.n_quantity_keluar) AS n_quantity_keluar
            FROM
                tm_sj_makloon_keluar_item a
            INNER JOIN tr_material b ON
                (b.id = a.id_material_keluar)
            INNER JOIN tr_satuan c ON
                (c.i_satuan_code = b.i_satuan_code
                    AND b.id_company = c.id_company)
            INNER JOIN tr_product_wip d ON
                d.id = a.id_product
            INNER JOIN tr_product_base e ON
                e.id = d.id_product_base
            INNER JOIN tr_color f ON
                f.i_color = e.i_color
                AND f.id_company = e.id_company
            INNER JOIN tr_size g ON
                g.id = e.id_size
            WHERE
                id_document = '$id'
                AND n_quantity_keluar > 0
            GROUP BY 1,2,3
            ORDER BY
                1,
                2,
                3 ASC
        SQL;
        return $this->db->query($sql);
    }

    /*----------  UPDATE DATA  ----------*/   

    public function update($id, $idocument, $ddocument, $destimate, $ibagian, $ibagianreceive, $idtype, $idpartner, $eremark, $f_jasa)
    {
        $data = array(
            // 'i_bagian'          => $ibagian,
            'd_document'        => $ddocument,
            'd_estimate'        => $destimate,
            'i_bagian_receive'  => $ibagianreceive,
            'id_type_makloon'   => $idtype,
            'id_supplier'       => $idpartner,
            'e_remark'          => $eremark,
            'f_jasa'          => $f_jasa,
            'd_update'          => current_datetime(),
        );
        $this->db->where('id',$id);
        $this->db->update('tm_keluar_makloon', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (UPDATE)  ----------*/    

    public function deletekeluar($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_sj_makloon_keluar_item');
    }

    public function deletemasuk($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_sj_makloon_keluar_masuk_item');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/
    
    /* public function changestatus($id,$istatus)
    {
        if ($istatus=='6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_makloon', $data);
    } */

    public function cekStokMaterial($id)
    {
        $material = $this->db->query("
            select a.id_material_keluar as id_material, c.i_material, b.i_bagian, b.d_document, sum(a.n_quantity_keluar) as qty
            from tm_sj_makloon_keluar_item a
            inner join tm_keluar_makloon b on a.id_document = b.id
            inner join tr_material c on a.id_material_keluar = c.id
            where a.id_document = $id
            group by 1,2,3,4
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
                
                if ($data->d_document != null) {
                    $periode = date('Ym', strtotime($data->d_document));
                    $jangkaawal = date('Y-m-01', strtotime($data->d_document));
                    $today = date('Y-m-d', strtotime($data->d_document));
                }

                $cekstok = $this->db->query("
                    SELECT id_material, n_saldo_akhir FROM produksi.f_mutasi_material_git($this->id_company, '$periode', '9999-09-09', '9999-09-09', '$jangkaawal', '$today', '$data->i_bagian', '6', '') WHERE id_material = '$data->id_material'
                ")->row();

                $cekstok = $cekstok ? $cekstok : (object) ['n_saldo_akhir' => 0];
    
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
            select a.id_btb_barcode, sum(n_qty_prod) as total_qty_prod
            from tm_sj_makloon_keluar_item_barcode a
            inner join tm_sj_makloon_keluar_item b on a.id_item = b.id 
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

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_keluar_makloon a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_makloon');", FALSE);


                if ($this->is_company_tujuan_external($id)) {
                    /** otomatis membuat order makloon */
                    require_once APPPATH . 'libraries/Generator_order_makloon.php';
                    $generator = new Generator_order_makloon($this->id_company, null, null, $this->global['folder']);
                    $generator->generate_ref($id);

                    $generator->update_act_revisi($id);
                }
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_makloon', $data);
    }

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {

        /*----------  Cek ada data atau tidak  ----------*/
        
        $query = $this->db->query("
            SELECT 
                id_document_reff,
                id_material,
                id_material_list,
                n_quantity,
                n_quantity_list
            FROM 
                tm_keluar_makloon_item
            WHERE id_document = $id
        ", FALSE);

        /*----------  Jika Data Ada  ----------*/
        
        if ($query->num_rows()>0) {
            foreach ($query->result() as $key) {

                /*----------  Cek Sisa Di Item Tidak Kurang Dari Pemenuhan  ----------*/
                
                $ceksisa1 = $this->db->query("
                    SELECT 
                        n_quantity_sisa, n_quantity_list_sisa
                    FROM 
                        tm_memo_bb_item
                    WHERE 
                        id_document = $key->id_document_reff
                        AND id_material = $key->id_material
                        AND id_material_list = $key->id_material_list
                        AND n_quantity_sisa >= $key->n_quantity
                        AND n_quantity_list_sisa >= $key->n_quantity_list
                ", FALSE);
                if ($ceksisa1->num_rows()>0) {

                    /*----------  Update Sisa Di Packing  ----------*/
                    
                    $this->db->query("
                        UPDATE 
                            tm_memo_bb_item
                        SET 
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity,
                            n_quantity_list_sisa = n_quantity_list_sisa - $key->n_quantity_list
                        WHERE 
                            id_document = $key->id_document_reff
                            AND id_material = $key->id_material
                        AND id_material_list = $key->id_material_list
                        AND n_quantity_sisa >= $key->n_quantity
                        AND n_quantity_list_sisa >= $key->n_quantity_list
                    ", FALSE);
                }else{
                    die();
                }
            }
        }
    }

    /*----------  SIMPAN KE JURNAL  ----------*/

    public function simpanjurnal($id,$title)
    {
        $this->db->query("
            INSERT
                INTO
                tm_jurnal_dokumen (id_company,
                id_document,
                i_document,
                i_periode,
                id_material,
                id_product_wip,
                id_product_base,
                i_coa,
                e_coa,
                id_payment_type,
                v_price,
                n_quantity_material,
                n_quantity_wip,
                n_quantity_base,
                n_total,
                title)
            SELECT
                a.id_company,
                b.id_document,
                a.i_document,
                to_char(a.d_document, 'yyyymm') AS i_periode,
                b.id_material_list AS id_material,
                NULL AS id_product_wip,
                NULL AS id_product_base,
                '110-81000' AS i_coa,
                'BAHAN BAKU (BENANG/KAIN, QUILTING, EMBOSS)' AS e_coa,
                NULL AS id_payment_type,
                b.v_unitprice_list AS v_price,
                b.n_quantity_list AS n_quantity_material,
                NULL AS n_quatity_wip,
                NULL AS n_quatity_base,
                b.v_unitprice_list * b.n_quantity_list AS total,
                '$title' AS title
            FROM
                tm_keluar_makloon a
            INNER JOIN tm_keluar_makloon_item b ON
                (b.id_document = a.id)
            WHERE
                a.id = $id
        ", FALSE);
    }    

    public function get_list_material($id_product_wip=null, $q='')
    {
        $id_company = $this->session->userdata('id_company');

        $sql_c1 = '';

        $where_and_not = '';
        if ($id_product_wip != null and $id_product_wip != '') {

            /** redaksi */
            $sql_c1 = <<<SQL
            SELECT id, i_material, e_material_name, e_satuan_name, true AS is_redaksi FROM (
                    SELECT a.*, s.e_satuan_name 
                    FROM tr_material a
                    INNER JOIN tr_satuan s ON s.i_satuan_code = a.i_satuan_code AND s.id_company = a.id_company
                    WHERE a.id_company = '$id_company'
                        AND e_material_name ILIKE '%$q%'
                        /* AND a.id IN (
                                    SELECT id_material FROM tr_polacutting_new WHERE id_product_wip = '$id_product_wip'
                                ) */
                    ORDER BY e_material_name ASC
            ) c1
            UNION ALL
            SQL;

            $where_and_not = " AND a.id IN (
                                    SELECT id_material FROM tr_polacutting_new WHERE id_product_wip <> '$id_product_wip'
                                    )";
        }

        /** grouping result */
        $sql = <<<SQL
        $sql_c1
        SELECT id, i_material, e_material_name, e_satuan_name, false AS is_redaksi FROM (
                SELECT a.*, s.e_satuan_name 
                FROM tr_material a
                INNER JOIN tr_satuan s ON s.i_satuan_code = a.i_satuan_code AND s.id_company = a.id_company
                WHERE a.id_company = '$id_company'
                    AND e_material_name ILIKE '%$q%'
                    $where_and_not
                ORDER BY e_material_name ASC
        ) c2
        ORDER BY is_redaksi DESC
        SQL;

        return $this->db->query($sql);
    }

    public function get_kode_lokasi_bagian($i_bagian, $id_company=null) 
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

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    protected function get_bagian($i_bagian, $id_company)
    {
        if ($i_bagian != '' && $id_company != '') {
            $sql = "SELECT * FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'";
            return $this->db->query($sql)->row();
        }
        return null;
    }

    public function get_i_bagian($id) 
    {
        $sql = "SELECT i_bagian FROM tm_keluar_makloon WHERE id = '$id'";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return $query->row()->i_bagian;
        }

        return '';
    }

    public function dataeditdetailcetak_rincian($id)
    {        
        /* $sql = <<<SQL
            SELECT a.id, a.id_product, b.i_material AS i_material_keluar, 
                CASE
                    WHEN ROW_NUMBER() OVER (PARTITION BY a.id_product ORDER BY a.id) = 1 
                        THEN TRUE 
                    ELSE FALSE
                END AS show_as_product,
                b.e_material_name AS e_material_name_keluar, c.e_satuan_name AS e_satuan_name_keluar, a.n_quantity_keluar, a.e_remark,
                a.e_remark,e.i_product_base, e.e_product_basename, f.e_color_name, g.e_size_name,
                y.i_material AS i_material_masuk, y.e_material_name AS e_material_name_masuk, x.n_quantity_masuk, z.e_satuan_name AS e_satuan_name_masuk                
            FROM tm_sj_makloon_keluar_item a
            INNER JOIN tr_material b ON (b.id = a.id_material_keluar)
            INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
            INNER JOIN tr_product_wip d ON d.id = a.id_product
            INNER JOIN tr_product_base e ON e.id = d.id_product_base 
            INNER JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company 
            INNER JOIN tr_size g ON g.id = e.id_size
            INNER JOIN tm_sj_makloon_keluar_masuk_item x ON
                        (a.id_document = x.id_document
                            AND a.id_keluar = x.id_keluar
                            AND (a.id_material_keluar = x.id_material_keluar
                                OR (a.id_material_keluar IS NULL
                                    AND x.id_material_keluar IS NULL) ))
            INNER JOIN tr_material y ON y.id = x.id_material_masuk
            INNER JOIN tr_satuan z ON z.i_satuan_code = y.i_satuan_code AND z.id_company = y.id_company
            WHERE a.id_document = '$id' AND n_quantity_keluar > 0
            ORDER BY 1, 2, 3 ASC
        SQL; */

        //20250818 backup rincian output bisa kosong
        // $sql = <<<SQL
        //     SELECT DISTINCT
        //             CASE
        //             WHEN ROW_NUMBER() OVER (PARTITION BY a.id_product ORDER BY a.id) = 1 
        //                 THEN TRUE 
        //             ELSE FALSE
        //         END AS show_as_product,
        //         b.id, 
        //         a.id_document,
        //         a.id_keluar,
        //         a.id_product,
        //         bb.i_product_wip AS i_product_base,
        //         bb.e_product_wipname AS e_product_basename,
        //         d.e_color_name,
        //         a.id_material_keluar,
        //         c.i_material as i_material_keluar,
        //         c.e_material_name as e_material_name_keluar,
        //         cc.e_satuan_name as e_satuan_name_keluar,
        //         a.n_quantity_keluar,
        //         m.i_material as i_material_masuk,
        //         m.e_material_name as e_material_name_masuk,
        //         dd.e_satuan_name as e_satuan_name_masuk,
        //         b.n_quantity_masuk,
        //         a.e_remark,
        //         s.e_size_name
        //     FROM
        //         tm_sj_makloon_keluar_item a
        //     INNER JOIN tm_sj_makloon_keluar_masuk_item b ON
        //         (a.id_document = b.id_document
        //             AND a.id_keluar = b.id_keluar
        //             AND (a.id_material_keluar = b.id_material_keluar
        //                 OR (a.id_material_keluar IS NULL
        //                     AND b.id_material_keluar IS NULL) ))
        //     LEFT JOIN tr_product_wip bb ON
        //         (bb.id = a.id_product)
        //     LEFT JOIN tr_color d ON
        //         (d.i_color = bb.i_color
        //             AND d.id_company = bb.id_company)
        //     LEFT JOIN tr_material c ON
        //         (c.id = a.id_material_keluar)
        //     LEFT JOIN tr_satuan cc ON
        //         (cc.i_satuan_code = c.i_satuan_code
        //             AND c.id_company = cc.id_company)
        //     LEFT JOIN tr_material m ON
        //         (m.id = b.id_material_masuk)
        //     LEFT JOIN tr_satuan dd ON
        //         (dd.i_satuan_code = m.i_satuan_code
        //             AND m.id_company = dd.id_company)
        //     LEFT JOIN tr_size s ON s.id = bb.id_size
        //     WHERE a.id_document = '$id' ORDER BY a.id_keluar, b.id
        // SQL;

            
        /*$sql = <<<SQL
                SELECT DISTINCT
                    CASE
                    WHEN ROW_NUMBER() OVER (PARTITION BY a.id_product ORDER BY a.id) = 1 
                        THEN TRUE 
                    ELSE FALSE
                END AS show_as_product,
                b.id, 
                a.id_document,
                a.id_keluar,
                a.id_product,
                bb.i_product_wip AS i_product_base,
                bb.e_product_wipname AS e_product_basename,
                d.e_color_name,
                a.id_material_keluar,
                c.i_material as i_material_keluar,
                c.e_material_name as e_material_name_keluar,
                cc.e_satuan_name as e_satuan_name_keluar,
                a.n_quantity_keluar,
                m.i_material as i_material_masuk,
                m.e_material_name as e_material_name_masuk,
                dd.e_satuan_name as e_satuan_name_masuk,
                b.n_quantity_masuk,
                a.e_remark,
                s.e_size_name
            FROM
                tm_sj_makloon_keluar_item a
            INNER JOIN tm_sj_makloon_keluar_masuk_item b ON
                (a.id_document = b.id_document
                    AND a.id_keluar = b.id_keluar
                    AND a.id_material_keluar = b.id_material_keluar
                    AND a.n_urutan = b.n_urutan
                )
            LEFT JOIN tr_product_wip bb ON
                (bb.id = a.id_product)
            LEFT JOIN tr_color d ON
                (d.i_color = bb.i_color
                    AND d.id_company = bb.id_company)
            LEFT JOIN tr_material c ON
                (c.id = a.id_material_keluar)
            LEFT JOIN tr_satuan cc ON
                (cc.i_satuan_code = c.i_satuan_code
                    AND c.id_company = cc.id_company)
            LEFT JOIN tr_material m ON
                (m.id = b.id_material_masuk)
            LEFT JOIN tr_satuan dd ON
                (dd.i_satuan_code = m.i_satuan_code
                    AND m.id_company = dd.id_company)
            LEFT JOIN tr_size s ON s.id = bb.id_size
            WHERE a.id_document = '$id' ORDER BY a.id_keluar, b.id
        SQL;*/
        
        /* $sql = <<<SQL
            SELECT DISTINCT
                CASE
                    WHEN ROW_NUMBER() OVER (PARTITION BY a.id_product ORDER BY a.id) = 1 
                        THEN TRUE 
                    ELSE FALSE
                END AS show_as_product,
                b.id, 
                a.id_document,
                a.id_keluar,
                a.id_product,
                bb.i_product_wip AS i_product_base,
                bb.e_product_wipname as e_product_basename,
                d.e_color_name,
                a.id_material_keluar,
                c.i_material as i_material_keluar,
                c.e_material_name as e_material_name_keluar,
                cc.e_satuan_name as e_satuan_name_keluar,
                a.n_quantity_keluar,
                a.v_harga,
                b.id_material_masuk,
                m.i_material as i_material_masuk,
                m.e_material_name as e_material_name_masuk,
                dd.e_satuan_name as e_satuan_name_masuk,
                b.n_quantity_masuk,
                a.e_remark,
                s.e_remark AS e_size_name
            FROM
                tm_sj_makloon_keluar_item a
            INNER JOIN tm_sj_makloon_keluar_masuk_item b ON
                (a.id_document = b.id_document
                    AND a.id_keluar = b.id_keluar
                    AND (a.id_material_keluar = b.id_material_keluar
                        OR (a.id_material_keluar IS NULL
                            AND b.id_material_keluar IS NULL) ))
                    AND b.n_urutan = a.n_urutan
            LEFT JOIN tr_product_wip bb ON
                (bb.id = a.id_product)
            LEFT JOIN tr_color d ON
                (d.i_color = bb.i_color
                    AND d.id_company = bb.id_company)
            LEFT JOIN tr_material c ON
                (c.id = a.id_material_keluar)
            LEFT JOIN tr_satuan cc ON
                (cc.i_satuan_code = c.i_satuan_code
                    AND c.id_company = cc.id_company)
            LEFT JOIN tr_material m ON
                (m.id = b.id_material_masuk)
            LEFT JOIN tr_satuan dd ON
                (dd.i_satuan_code = m.i_satuan_code
                    AND m.id_company = dd.id_company)
            LEFT JOIN tr_size s ON s.id = bb.id_size
            LEFT JOIN tr_material_bisbisan t ON t.id = b.id_material_bisbisan
            LEFT JOIN tr_jenis_potong p ON p.id = t.id_jenis_potong
            WHERE a.id_document = '$id' 
            ORDER BY a.id_keluar, b.id
        SQL;

            
        $sql = <<<SQL
                SELECT
                    c.i_material AS i_material_keluar,
                    c.e_material_name AS e_material_name_keluar,
                    cc.e_satuan_name AS e_satuan_name_keluar,
                    m.i_material AS i_material_masuk,
                    m.e_material_name AS e_material_name_masuk,
                    dd.e_satuan_name AS e_satuan_name_masuk,
                    s.e_size_name,
                    string_agg(a.e_remark, ', ') AS e_remark,
                    sum(a.n_quantity_keluar) AS n_quantity_keluar,
                    sum(b.n_quantity_masuk) AS n_quantity_masuk
                FROM
                    tm_sj_makloon_keluar_item a
                INNER JOIN tm_sj_makloon_keluar_masuk_item b ON
                    (a.id_document = b.id_document
                        AND a.id_keluar = b.id_keluar
                        AND a.id_material_keluar = b.id_material_keluar
                        AND a.n_urutan = b.n_urutan )
                LEFT JOIN tr_product_wip bb ON
                    (bb.id = a.id_product)
                LEFT JOIN tr_color d ON
                    (d.i_color = bb.i_color
                        AND d.id_company = bb.id_company)
                LEFT JOIN tr_material c ON
                    (c.id = a.id_material_keluar)
                LEFT JOIN tr_satuan cc ON
                    (cc.i_satuan_code = c.i_satuan_code
                        AND c.id_company = cc.id_company)
                LEFT JOIN tr_material m ON
                    (m.id = b.id_material_masuk)
                LEFT JOIN tr_satuan dd ON
                    (dd.i_satuan_code = m.i_satuan_code
                        AND m.id_company = dd.id_company)
                LEFT JOIN tr_size s ON
                    s.id = bb.id_size
                WHERE
                    a.id_document = '$id'
                GROUP BY 1,2,3,4,5,6,7
                ORDER BY 1,2
        SQL; */

        /** 20250922 penomoran di halaman cetak berdasarkan material keluar, jadi nya set disini aja */
        $sql = <<<SQL
            SELECT DISTINCT
                CASE
                    WHEN ROW_NUMBER() OVER (PARTITION BY a.id_product ORDER BY a.id) = 1 
                        THEN TRUE 
                    ELSE FALSE
                END AS show_as_product,
                b.id, 
                a.id_document,
                a.id_keluar,
                a.id_product,
                bb.i_product_wip AS i_product_base,
                bb.e_product_wipname as e_product_basename,
                d.e_color_name,
                a.id_material_keluar,
                c.i_material as i_material_keluar,
                c.e_material_name as e_material_name_keluar,
                cc.e_satuan_name as e_satuan_name_keluar,
                a.n_quantity_keluar,
                a.v_harga,
                b.id_material_masuk,
                m.i_material as i_material_masuk,
                m.e_material_name as e_material_name_masuk,
                dd.e_satuan_name as e_satuan_name_masuk,
                b.n_quantity_masuk,
                a.e_remark,
                s.e_remark AS e_size_name,
                CASE WHEN a.id_material_keluar IS NULL THEN 't' ELSE 'f' END AS show_Number,
                ROW_NUMBER () over() AS no
            FROM
                tm_sj_makloon_keluar_item a
            INNER JOIN tm_sj_makloon_keluar_masuk_item b ON
                (a.id_document = b.id_document
                    AND a.id_keluar = b.id_keluar
                    AND (a.id_material_keluar = b.id_material_keluar
                        OR (a.id_material_keluar IS NULL
                            AND b.id_material_keluar IS NULL) ))
                    AND b.n_urutan = a.n_urutan
            LEFT JOIN tr_product_wip bb ON
                (bb.id = a.id_product)
            LEFT JOIN tr_color d ON
                (d.i_color = bb.i_color
                    AND d.id_company = bb.id_company)
            LEFT JOIN tr_material c ON
                (c.id = a.id_material_keluar)
            LEFT JOIN tr_satuan cc ON
                (cc.i_satuan_code = c.i_satuan_code
                    AND c.id_company = cc.id_company)
            LEFT JOIN tr_material m ON
                (m.id = b.id_material_masuk)
            LEFT JOIN tr_satuan dd ON
                (dd.i_satuan_code = m.i_satuan_code
                    AND m.id_company = dd.id_company)
            LEFT JOIN tr_size s ON s.id = bb.id_size
            LEFT JOIN tr_material_bisbisan t ON t.id = b.id_material_bisbisan
            LEFT JOIN tr_jenis_potong p ON p.id = t.id_jenis_potong
            WHERE a.id_document = '$id' 
            ORDER BY a.id_keluar, b.id
        SQL;

        return $this->db->query(<<<SQL
            WITH CTE AS (
                $sql
            )
            SELECT
                CASE 
                    WHEN id_material_keluar IS NOT NULL 
                        THEN ROW_NUMBER () over(PARTITION BY a.show_Number ORDER BY a.NO ASC )
                END AS rn,
                a.* 
            FROM CTE a
            ORDER BY a.NO ASC
            SQL
        );
    }

    public function is_company_tujuan_external($id)
    {
        $result = false;
        $sql = <<<SQL
            SELECT a.id_kategori_jahit
            FROM tm_keluar_makloon a
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if (
            $query->num_rows() > 0 &&
            ($query->row()->id_kategori_jahit == 2)
        ) {
            $result = true;
        }

        return $result;
    }

    public function get_id_type_bisbisan($id_company)
    {
        $sql = "SELECT id FROM tr_type_makloon WHERE id_company = $id_company AND e_type_makloon_name ilike '%BIS-BISAN%' AND f_status = 't' AND f_bis_bisan = 't'";
        $query = $this->db->query($sql);
        return $query->row()->id ?? 0;
    }

    public function get_jenis_potong($id_material)
    {
        $sql = <<<SQL
            SELECT b.id, a.e_jenis_potong, b.n_bisbisan, b.v_lebar_kain_awal, b.v_panjang_bis
            FROM tr_jenis_potong a
            LEFT JOIN tr_material_bisbisan b ON b.id_jenis_potong = a.id
            WHERE a.f_status = 't' AND id_material = $id_material
        SQL;
        return $this->db->query($sql);
    }

    public function get_material_bisbisan($id_jenis_potong, $id_material)
    {
        $sql = "SELECT * FROM tr_material_bisbisan WHERE id_jenis_potong = $id_jenis_potong AND id_material = $id_material AND f_status = 't'";
        return $this->db->query($sql);
    }

    public function is_id_type_makloon($id_type_makloon)
    {
        $sql = "SELECT * FROM tr_type_makloon WHERE id=$id_type_makloon AND f_bis_bisan='t'";
        return $this->db->query($sql);
    }

    public function get_list_material_bisbisan($q='', $id_material_keluar)
    {
        $sql = <<<SQL
                    SELECT a.id AS id_material_bisbisan, a.id_material, b.i_material, c.e_jenis_potong, a.n_bisbisan, a.v_lebar_kain_awal, a.v_panjang_bis	
                    FROM tr_material_bisbisan a
                    INNER JOIN tr_material b ON b.id = a.id_material
                    INNER JOIN tr_jenis_potong c ON c.id = a.id_jenis_potong 
                    WHERE a.id_company = $this->id_company 
                    AND COALESCE(a.v_panjang_bis, 0) > 0
                        AND (
                            b.i_material ILIKE '%$q%'
                            OR c.e_jenis_potong ILIKE '%$q%'
                            OR a.n_bisbisan::text ILIKE '%$q%'
                        )
                        AND b.id_parent = $id_material_keluar
                        AND a.f_status = 't'
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_material_child($q='', $id_material_keluar)
    {
        $sql = <<<SQL
                    SELECT
                        a.id, a.i_material, a.e_material_name
                    FROM tr_material a
                    WHERE a.id_parent = $id_material_keluar
                        AND a.f_status = 't'
                        AND (
                            a.i_material ILIKE '%$q%' OR a.e_material_name ILIKE '%$q%'
                        )
        SQL;
        return $this->db->query($sql);
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_keluar_makloon SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }

    public function get_label_color($i_status='1')
    {
        $sql = "SELECT label_color FROM tr_status_document WHERE i_status = '$i_status'";
        $query = $this->db->query($sql);
        return @$query->row()->label_color ?? 'info';
    }

}
/* End of file Mmaster.php */