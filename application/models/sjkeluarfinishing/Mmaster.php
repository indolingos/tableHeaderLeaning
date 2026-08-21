<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    /*----------  DAFTAR SJ MAKLOON  ----------=*/

    function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        /* $cek = $this->db->query("SELECT i_bagian FROM tm_keluar_makloon_packing WHERE i_status <> '5' AND id_company = '$this->id_company' $and AND i_bagian IN (
            SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')", FALSE);
        if ($this->i_departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')";
            }
        } */
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                ROW_NUMBER() OVER() AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                e_nama_kategori,
                e_type_makloon_name,
                b.e_supplier_name,
                a.e_remark,
                e_status_name,
                label_color,
                a.i_bagian,
                a.i_status,
                f.i_level,
			    l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                CASE 
                    WHEN mm.id IS NOT NULL THEN TRUE
                    ELSE FALSE
                END AS is_om_valid,
                a.f_printed, a.n_print
            FROM
                tm_keluar_makloon_packing a
            INNER JOIN tr_supplier b ON
                (b.id = a.id_supplier)
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            INNER JOIN tr_kategori_jahit c ON 
                (c.id = a.id_kategori_jahit)
            INNER JOIN tr_type_makloon e ON 
                (e.id = a.id_type_makloon)
            INNER JOIN tr_bagian ab ON
                (ab.i_bagian = a.i_bagian AND ab.id_company = $this->id_company AND ab.i_type = '23')
            LEFT JOIN tr_menu_approve f ON
                (a.i_approve_urutan = f.n_urut
                AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON
                (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND 'tm_keluar_makloon_packing' = mm.table_name AND mm.i_status = '6'
            WHERE
                a.i_status <> '5'
                AND a.id_company = '$this->id_company'
                $and
                AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username'
                )
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END,
                a.id
        ", FALSE);

        // $datatables->edit('i_status', function ($data) {
        //     $i_status = $data['i_status'];
        //     if ($i_status == '2') {
        //         $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
        //     }
        //     return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        // });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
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
            $id       = $data['id'];
            $i_status = trim($data['i_status']);
            $i_bagian = trim($data['i_bagian']);
            $i_level  = $data['i_level'];
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            $i_document = $data['i_document'];
            $data     = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3) && $i_status != '5' && $i_status != '6' && $i_status != '9' && $i_status != '16') {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                }
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status!='4' && $i_status!='6' && $i_status!='9' && $i_status!='2' && $i_status != '16')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger mr-3'></i></a>";
                }

                /** tambahan kondisi cetak
                 * 
                 * periksa dokumen OM sudah final approve
                 */
    
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $is_sj = (strpos(strtolower($i_document), "sj") !== false) ? true : false;
                    if ($is_sj) {
                        if ($is_om_valid) {
                            $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg'></i></a>";
                        }
                    } else {
                        $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg'></i></a>";
                    }
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        // $datatables->hide('e_status_name');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_bagian');
        $datatables->hide('i_level');
        $datatables->hide('i_status');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        $datatables->hide('is_om_valid');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');
        return $datatables->generate();
    }

    /*----------  DATA BAGIAN PEMBUAT DOKUMENT  ----------*/

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));        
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

    /*----------  DATA TYPE MAKLOON SESUAI MENU  ----------*/

    public function typemakloon($i_menu)
    {
        /* $this->db->select('b.id, b.e_type_makloon_name');
        $this->db->from('tr_makloon_menu a');
        $this->db->join('tr_type_makloon b', 'b.id = a.id_makloon AND a.id_company = b.id_company', 'inner');
        $this->db->where('i_menu', $i_menu);
        $this->db->where('b.f_status', 't');
        $this->db->where('a.id_company', $this->session->userdata('id_company')); */
        return $this->db->query("SELECT id, e_type_makloon_name FROM tr_type_makloon WHERE f_status = TRUE  AND id_company = '$this->id_company' ");
    }

    /*----------  CEK KODE  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_keluar_makloon_packing');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  RUNNING NO DOK  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian, $itujuan)
    {
        $kode = $this->db->query("SELECT e_no_doc FROM tr_kategori_jahit WHERE id = '$itujuan'")->row()->e_no_doc;
        if (strlen($kode) == '3') {
            $query  = $this->db->query("SELECT max(substring(i_document, 10, 6)) AS max 
                FROM tm_keluar_makloon_packing
                WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND substring(i_document, 1, 3) = '$kode'
                AND substring(i_document, 5, 2) = substring('$thbl',1,2)
            ", false);
        } elseif (strlen($kode) == '2') {
            $query  = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max 
                FROM tm_keluar_makloon_packing
                WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND substring(i_document, 1, 2) = '$kode'
                AND substring(i_document, 4, 2) = substring('$thbl',1,2)
            ", false);
        }
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
        /* $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 2) AS kode 
            FROM tm_keluar_makloon_packing 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJ';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 9, 6)) AS max
            FROM
                tm_keluar_makloon_packing
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            AND substring(i_document, 1, 2) = '$kode'
            AND substring(i_document, 4, 2) = substring('$thbl',1,2)
        ", false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        } */
    }

    /*----------  BACA PARTNER (SUPPLIER)  ----------*/

    public function partner($cari, $idtype, $itujuan)
    {
        return $this->db->query("SELECT
                DISTINCT b.id,
                b.e_supplier_name
            FROM
                tr_supplier_makloon a
            INNER JOIN tr_supplier b ON
                (b.i_supplier = a.i_supplier
                AND a.id_company = b.id_company)
            INNER JOIN tr_type_makloon c ON
                (c.i_type_makloon = a.i_type_makloon
                AND a.id_company = c.id_company)
            WHERE
                c.id = '$idtype'
                AND b.id_kategori_jahit = '$itujuan'
                AND b.f_status = 't'
                AND (e_supplier_name ILIKE '%$cari%')
                AND a.id_company = '$this->id_company'
            ORDER BY
                b.e_supplier_name
        ", FALSE);
    }

    /*----------  CARI BARANG  ----------*/

    public function product($cari, $idtype, $idsupplier, $ddocument)
    {
        return $this->db->query("SELECT
                a.id AS id_product,
                i_product_base AS i_product,
                e_product_basename AS e_product,
                e_color_name,
                s.e_remark AS e_size_remark
            FROM tr_product_base a
            INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE a.f_status = 't' AND a.f_hidden = 'f'
                AND (i_product_base ILIKE '%$cari%' 
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = '$this->id_company'
            ORDER BY
                2 ASC", FALSE);
    }
    /* return $this->db->query(" SELECT
            z.id_product,
            z.i_product,
            z.e_product,
            z.v_price_int AS v_price,
            z.e_color_name
        FROM
            (
            SELECT
                a.id_supplier,
                b.id_product,
                b.i_product,
                c.e_product,
                b.v_price_int,
                d_berlaku,
                a.id_type_makloon,
                a.id_company,
                c.e_color_name,
                CASE
                    WHEN d_akhir IS NOT NULL THEN d_akhir
                    ELSE '5000-01-01'
                END AS d_akhir_tmp
            FROM
                tr_harga_makloon_supplier a
            INNER JOIN tr_harga_makloon_supplier_item b ON
                (a.id = b.id_harga
                AND a.id_company = b.id_company)
            INNER JOIN (
                SELECT
                    a.id AS id_product,
                    a.i_product_base AS i_product,
                    a.e_product_basename AS e_product,
                    a.i_type_code AS i_type_code,
                    a.id_company,
                    b.e_color_name
                FROM
                    tr_product_base a
                INNER JOIN tr_color b ON
                    (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
                WHERE
                    a.id_company = '".$this->session->userdata('id_company')."'
                    AND a.f_status = 't') c ON
                (b.id_product = c.id_product
                AND b.i_product = c.i_product
                AND b.id_company = c.id_company)
            INNER JOIN tr_supplier g ON
                (a.id_supplier = g.id
                AND a.id_company = g.id_company)
            WHERE
                a.id_company = '".$this->session->userdata('id_company')."' ) AS z
        WHERE
            z.d_berlaku <= to_date('$ddocument', 'dd-mm-yyyy')
            AND z.d_akhir_tmp >= to_date('$ddocument', 'dd-mm-yyyy')
            AND z.id_type_makloon = '$idtype'
            AND z.id_supplier = '$idsupplier'
            AND z.id_company = '".$this->session->userdata('id_company')."'
            AND (z.i_product ILIKE '%$cari%' OR z.e_product ILIKE '%$cari%')
        ORDER BY
            z.i_product
    ", FALSE);
    } */

    public function price($id, $idtype, $idsupplier, $ddocument, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("SELECT
                a.id AS id_product,
                i_product_base AS i_product,
                e_product_basename AS e_product,
                e_color_name,
                coalesce(n_saldo_akhir,0) n_saldo_akhir
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                AND a.id_company = b.id_company)
            LEFT JOIN (SELECT * FROM produksi.f_mutasi_wip($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) e ON
                (e.id_product_base = a.id AND e.id_company = a.id_company)
            WHERE
                a.f_status = 't'
                AND a.id = '$id'
                AND a.id_company = '$this->id_company'
            ORDER BY
                2 ASC", FALSE);
        /* $idcompany = $this->session->userdata('id_company');
        return $this->db->query("            
                                     SELECT
                                        z.id_product,
                                        z.i_product,
                                        z.e_product,
                                        z.v_price_int AS v_price,
                                        z.e_color_name
                                    FROM
                                        (
                                        SELECT
                                            a.id_supplier,
                                            b.id_product,
                                            b.i_product,
                                            c.e_product,
                                            b.v_price_int,
                                            d_berlaku,
                                            a.id_type_makloon,
                                            a.id_company,
                                            c.e_color_name,
                                            CASE
                                                WHEN d_akhir IS NOT NULL THEN d_akhir
                                                ELSE '5000-01-01'
                                            END AS d_akhir_tmp
                                        FROM
                                            tr_harga_makloon_supplier a
                                        INNER JOIN tr_harga_makloon_supplier_item b ON
                                            (a.id = b.id_harga
                                            AND a.id_company = b.id_company)
                                        INNER JOIN (
                                            SELECT
                                                a.id AS id_product,
                                                a.i_product_base AS i_product,
                                                a.e_product_basename AS e_product,
                                                a.i_type_code AS i_type_code,
                                                a.id_company,
                                                b.e_color_name
                                            FROM
                                                tr_product_base a
                                            INNER JOIN tr_color b ON
                                                (b.i_color = a.i_color
                                                AND a.id_company = b.id_company)
                                            WHERE
                                                a.id_company = '$idcompany'
                                                AND a.f_status = 't') c ON
                                            (b.id_product = c.id_product
                                            AND b.i_product = c.i_product
                                            AND b.id_company = c.id_company)
                                        INNER JOIN tr_supplier g ON
                                            (a.id_supplier = g.id
                                            AND a.id_company = g.id_company)
                                        WHERE
                                            a.id_company = '$idcompany' ) AS z
                                    WHERE
                                        z.d_berlaku <= to_date('$ddocument', 'dd-mm-yyyy')
                                        AND z.d_akhir_tmp >= to_date('$ddocument', 'dd-mm-yyyy')
                                        AND z.id_type_makloon = '$idtype'
                                        AND z.id_supplier = '$idsupplier'
                                        AND z.id_company = '$idcompany'
                                        AND z.id_product = '$id'
                                    ORDER BY
                                        z.i_product
                                ", FALSE); */
    }

    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_makloon_packing');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, /* $iforecast, $dforecast, */ $eremarkh, $itujuan)
    {
        $data = array(
            'id'                => $id,
            'id_company'        => $this->session->userdata('id_company'),
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_type_makloon'   => $itype,
            'id_supplier'       => $ipartner,
            /* 'i_forecast'      => $iforecast,
            'd_forecast'      => $dforecast, */
            'e_remark'          => $eremarkh,
            'd_entry'           => current_datetime(),
            'id_kategori_jahit' => $itujuan
        );
        $this->db->insert('tm_keluar_makloon_packing', $data);
    }

    public function simpandetail($id, $idproduct, $nquantity, $eremark, $vprice, $i_kode_jasa=null)
    {
        $data = array(
            'id_company'      => $this->session->userdata('id_company'),
            'id_document'     => $id,
            'id_product_base' => $idproduct,
            'n_quantity'      => $nquantity,
            'n_quantity_sisa' => $nquantity,
            /* 'v_price'         => $vprice, */
            'e_remark'        => $eremark,
        );

        if ($i_kode_jasa != null) {
            $data['i_kode_jasa'] = $i_kode_jasa;
        }

        $this->db->insert('tm_keluar_makloon_packing_item', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        return $this->db->query("SELECT
                a.*,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                c.e_supplier_name,
                e_type_makloon_name,
                e_nama_kategori,
                b.e_bagian_name,
	            f.i_document AS i_document_om
            FROM
                tm_keluar_makloon_packing a
            INNER JOIN tr_bagian b ON
                (b.i_bagian = a.i_bagian
                AND a.id_company = b.id_company)
            INNER JOIN tr_supplier c ON
                (c.id = a.id_supplier)
            INNER JOIN tr_type_makloon d ON
                (d.id = a.id_type_makloon)
            INNER JOIN tr_kategori_jahit e ON
                (e.id = a.id_kategori_jahit)
            LEFT JOIN tm_order_makloon_barang_jadi f ON f.id_document_ref = a.id AND f.table_name = 'tm_keluar_makloon_packing'
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("SELECT
                a.id_product_base,
                i_product_base,
                e_product_basename,
                e_color_name,
                n_quantity,
                a.e_remark,
                coalesce(n_saldo_akhir,0) n_saldo_akhir,
                s.e_remark AS e_size_remark,
                a.i_kode_jasa, x.elem->>'e_nama_jasa' AS e_nama_jasa
            FROM
                tm_keluar_makloon_packing_item a
            INNER JOIN tr_product_base b ON
                (b.id = a.id_product_base)
            INNER JOIN tr_color c ON
                (c.i_color = b.i_color
                AND b.id_company = c.id_company)
            LEFT JOIN (SELECT * FROM produksi.f_mutasi_wip($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) e ON
                (e.id_product_base = b.id AND e.id_company = b.id_company)
            LEFT JOIN tr_size s ON s.id = b.id_size
            INNER JOIN tm_keluar_makloon_packing aa ON aa.id = a.id_document
            LEFT JOIN tr_supplier t ON t.id = aa.id_supplier
            LEFT JOIN tr_type_makloon u ON u.id = aa.id_type_makloon
            LEFT JOIN LATERAL jsonb_array_elements(u.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = a.i_kode_jasa
            WHERE
                a.id_document = '$id'
            ORDER BY
                a.id ASC
        ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataprintdetail($id)
    {
        return $this->db->query("SELECT
                a.id_product_base,
                i_product_base,
                e_product_basename,
                e_color_name,
                n_quantity,
                a.e_remark,
                s.e_remark AS e_size_remark,
                x.e_satuan_name
            FROM
                tm_keluar_makloon_packing_item a
            INNER JOIN tr_product_base b ON
                (b.id = a.id_product_base)
            INNER JOIN tr_color c ON
                (c.i_color = b.i_color
                AND b.id_company = c.id_company)
            LEFT JOIN tr_size s ON s.id = b.id_size
            LEFT JOIN tr_satuan x ON (x.i_satuan_code = b.i_satuan_code AND b.id_company = x.id_company)
            WHERE
                a.id_document = '$id'
            ORDER BY
                a.id ASC
        ", FALSE);
    }

    /*----------  UPDATE DATA  ----------*/

    public function update($id, $idocument, $ddocument, $ibagian, $itype, $ipartner, /* $iforecast, $dforecast,  */ $eremarkh, $itujuan)
    {
        $data = array(
            'id_company'        => $this->session->userdata('id_company'),
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_type_makloon'   => $itype,
            'id_supplier'       => $ipartner,
            /* 'i_forecast'      => $iforecast,
            'd_forecast'      => $dforecast, */
            'e_remark'          => $eremarkh,
            'i_status'          => '1',
            'd_update'          => current_datetime(),
            'id_kategori_jahit' => $itujuan
        );
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_makloon_packing', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (ON UPDATE)  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_keluar_makloon_packing_item');
    }

    public function cekStokProductMaterial($id)
    {
        $ibagian = $this->db->query("SELECT i_bagian FROM tm_keluar_makloon_packing WHERE id = $id")->row()->i_bagian;

        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        }

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            SELECT a.id_product_base, a.n_quantity, b.i_product_base
            FROM tm_keluar_makloon_packing_item a
            INNER JOIN tr_product_base b ON a.id_product_base =  b.id
            WHERE a.id_document = $id
        ")->result();

        foreach($list_product as $product) {

            /** AMBIL SALDO AKHIR PRODUCT */
            $cek_saldo_product = $this->db->query("
                SELECT n_saldo_akhir FROM produksi.f_mutasi_wip($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                WHERE id_product_base = '$product->id_product_base'
            ")->row();

            /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($product->n_quantity > $cek_saldo_product->n_saldo_akhir) {
                return $product->i_product_base;
            } 
        }

        return true;
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus($id, $istatus)
    {
        /* if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_makloon_packing', $data); */

        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from tm_keluar_makloon_packing a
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_makloon_packing');", FALSE);

                if ($this->is_tujuan_external($id)) {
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
        $this->db->update('tm_keluar_makloon_packing', $data);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function running_number($tgl, $i_bagian, $itujuan)
    {
        $tanggal = date('Y-m-d', strtotime($tgl));
        $periode = date('ym', strtotime($tanggal));

        /** tentukan prefix berdasarkan bagian yang dituju */
        $kode = 'STB';

        if ($itujuan == 2) {
            $kode = 'SJ';
        }

        // $sql = <<<SQL
        //         WITH CTE AS (
        //             SELECT i_type FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
        //         )
        //         SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
        //         FROM tm_keluar_makloon_packing a
        //         INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
        //             WHERE b.i_type IN (SELECT i_type FROM CTE)
        //             AND a.id_company = $this->id_company
        //             AND to_char(a.d_document, 'yymm') = '$periode'
        //             AND a.i_status <> '5'
        //             AND a.i_document LIKE '%$kode%';
        // SQL;

        // baca dari 2 table, STB finishing dan SJ keluar makloon finishing
        $sql = <<<SQL
                WITH CTE AS (SELECT i_type FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company)
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM (
                    SELECT i_document
                    FROM tm_keluar_makloon_packing a
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    WHERE b.i_type IN (SELECT i_type FROM CTE)
                        AND a.id_company = $this->id_company
                        AND to_char(a.d_document, 'yymm') = '$periode'
                            AND a.i_status <> '5'
                            AND a.i_document LIKE '%$kode%'
                    UNION ALL
                    SELECT i_keluar_qc AS i_document
                    FROM tm_keluar_qc a
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    WHERE b.i_type IN (SELECT i_type FROM CTE)
                        AND a.id_company = $this->id_company
                        AND to_char(a.d_keluar_qc, 'yymm') = '$periode' 
                        AND a.i_status <> '5'
                        AND a.i_keluar_qc LIKE '%$kode%' 
                ) x;
        SQL;

        // var_dump($sql); die();

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        $kode_lokasi = $this->session->userdata('short');
        // if ($kode == 'STB') {
            $sql = <<<SQL
                SELECT b.e_kode_lokasi 
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type 
                WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
            SQL;
            $query = $this->db->query($sql);
            if ($query->num_rows() >= 1) {
                $kode_lokasi = $query->row()->e_kode_lokasi;
            } else {
                $kode_lokasi = '000';
            }
        // }

        if ($kode == 'SJ') {
            $kode_lokasi = $this->session->userdata('short') . '-' . $kode_lokasi;
        }

        $generated = $kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);

        return $generated;
    }

    public function get_list_kode_jasa($id_company_tujuan=null, $i_bagian_tujuan=null, $id_product_wip=null, $q='', $itype=null, $ipartner=null)
    {        
        if ($itype != null && $ipartner != null) {
            $sql = <<<SQL
                    SELECT x.e_nama_jasa, x.i_Kode_jasa
                    FROM tr_type_makloon a 
                    INNER JOIN tr_supplier b ON b.id_company = a.id_company,
                    jsonb_to_recordset(a.b_tipe_jasa) AS x (e_nama_jasa text, i_kode_jasa text)
                    WHERE a.id_company = $this->id_company AND a.id = $itype AND b.id = $ipartner
                        AND (e_nama_jasa::TEXT ILIKE '%$q%' OR i_kode_jasa::TEXT ILIKE '%$q%')
            SQL;
            return $this->db->query($sql);
        }

        $sql = <<<SQL
                SELECT 
                    x.e_nama_jasa, x.i_Kode_jasa
                FROM tr_type_makloon a
                INNER JOIN tr_bagian b ON b.id_type_makloon_jasa = a.id,
                    jsonb_to_recordset(a.b_tipe_jasa) AS x (e_nama_jasa text, i_kode_jasa text)
                WHERE b.id_company = $id_company_tujuan AND b.i_bagian = '$i_bagian_tujuan'
                    AND (e_nama_jasa::TEXT ILIKE '%$q%' OR i_kode_jasa::TEXT ILIKE '%$q%')
        SQL;

        return $this->db->query($sql);
    }

    public function is_tujuan_external($id)
    {
        $sql = <<<SQL
            SELECT * FROM tm_keluar_makloon_packing WHERE id=$id
        SQL;
        $query = $this->db->query($sql);

        if ($query->num_rows() >= 1) {
            $result = $query->row();
            if (@$result->id_kategori_jahit == '2') {
                return true;
            }
        }

        return false;
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_keluar_makloon_packing SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }

}
/* End of file Mmaster.php */