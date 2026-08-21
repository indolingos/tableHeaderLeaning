<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_makloon_keluar_grey';
    protected $table_detail = 'tm_makloon_keluar_grey_item';
    protected $E_NAMA_KELOMPOK_GREY = 'GREY';
    protected $E_NAMA_KELOMPOK_BENANG = 'BENANG';
    protected $I_KODE_GROUP_BARANG_RAW = 'GRB0001';
    protected $I_KODE_GROUP_BARANG_TEKSTIL = 'GRB0008';

    public $TIPE_GREY = '34';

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

        $cek = $this->db->query("SELECT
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
        }
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                a.id AS id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                n.e_nama_kategori,
                d.e_supplier_name,
                m.e_type_makloon_name,
                a.e_remark,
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
                a.i_bagian
            FROM $this->table_header a
            INNER JOIN tr_status_document b ON b.i_status = a.i_status
            INNER JOIN tr_bagian e ON e.i_bagian = a.i_bagian AND a.id_company = e.id_company
            LEFT JOIN tr_supplier d ON d.id = a.id_supplier
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
            LEFT JOIN tr_type_makloon m ON m.id = a.id_type_makloon
            INNER JOIN tr_kategori_jahit n ON n.id = a.id_kategori_jahit
            LEFT JOIN public.tm_menu g ON
                (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE
                a.i_status <> '5'
                AND a.id_company = '$this->id_company'
                $and
                $bagian
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id ASC ", FALSE
        );

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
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
            $data       = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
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
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                }
            }

            return $data;
        });
        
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
        return $datatables->generate();
    }

    /*----------  TYPE MAKLOON  ----------*/    

    public function type($i_menu)
    {
        // $this->db->select('b.id, e_type_makloon_name AS e_name')->distinct();
        // $this->db->from('tr_makloon_menu a');
        // $this->db->join('tr_type_makloon b','b.id = a.id_makloon AND a.id_company = b.id_company','inner');
        // $this->db->where('b.f_status', 't');
        // $this->db->where('a.id_company', $this->id_company);
        // $this->db->where('a.i_menu', $i_menu);
        // $this->db->order_by('e_type_makloon_name');
        // return $this->db->get();

        $sql = <<<SQL
            SELECT a.id, UPPER(b.e_type_makloon_name) AS e_name
            FROM tr_type_makloon a
            INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
            WHERE a.f_status = 't' AND a.id_company = $this->id_company
            ORDER BY 2 ASC
        SQL;
        
        return $this->db->query($sql);
    }

    /*----------  JENIS KELUAR  ----------*/    

    public function jenis()
    {
        return $this->db->order_by('e_nama_kategori','desc')->get_where('tr_kategori_jahit', ['f_status'=>'t']);
    }

    /*----------  BACA BAGIAN PEMBUAT  ----------*/    

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
                AND c.i_type = '$this->TIPE_GREY'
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

    public function partner($id_type_makloon, $cari)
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
                e.id = $id_type_makloon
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

    public function product_material($cari, $dfrom, $dto, $id_wip)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
        return $this->db->query("SELECT
                a.id,
                a.i_material,
                a.e_material_name,
                e.e_satuan_name
            FROM
                tr_material a
            /* INNER JOIN tr_product_wip_item c ON
                (c.id_material = a.id
                    AND c.id_product_wip = '$id_wip'
                    AND (c.f_cutting = 't'
                        OR c.f_print = 't'
                        OR c.f_bordir = 't'
                        OR c.f_quilting = 't'
                        OR c.bagian = 'BIS-BISAN')) */
            INNER JOIN tr_satuan e ON
                (e.i_satuan_code = a.i_satuan_code
                    AND a.id_company = e.id_company)
            WHERE (a.i_material ILIKE '%$cari%' OR a.e_material_name ILIKE '%$cari%') AND a.id_company = '$this->id_company'
            ORDER BY 2,3");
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
    public function runningnumber($thbl,$tahun,$i_bagian, $jenis)
    {
        $id_company = $this->session->userdata('id_company');
        
        $type = 'STB';
        if ($jenis == '2') {
            $type = 'SJ';
        }

        $sql = <<<SQL
                SELECT 
                    COALESCE (
                        MAX(CAST(SUBSTRING(i_document FROM '.*-([0-9]+)$') AS integer))
                        , 0
                    )::NUMERIC + 1 AS max	
                FROM $this->table_header a
                WHERE 
                    id_company = $id_company
                    AND i_bagian = '$i_bagian'
                    AND i_document ILIKE '$type%'
                    AND i_status <> '5'
                    AND to_char(d_document, 'YYMM') = '$thbl'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        $max = sprintf('%06d', $max);

        $kode_lokasi_pengirim = strtoupper($this->session->userdata('short'));
        if ($type == 'STB') {
            $sql = <<<SQL
                SELECT b.e_kode_lokasi 
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type 
                WHERE i_bagian = '$i_bagian' AND id_company = $id_company
            SQL;
            $query = $this->db->query($sql);
            $kode_lokasi_pengirim = $query->row()->e_kode_lokasi;
        }

        $generated = "$type-$kode_lokasi_pengirim-$thbl-$max";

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
    public function insert_header($id_company, $i_bagian, $i_document, $d_document, $d_estimate=null, $i_bagian_receive=null, $id_type_makloon, $id_supplier, $e_remark, $id_kategori_jahit=1)
    {
        $data = [
            'id_company' => $id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'd_estimate' => $d_estimate,
            'i_bagian_receive' => $i_bagian_receive,
            'id_type_makloon' => $id_type_makloon,
            'id_supplier' => $id_supplier,
            'e_remark' => $e_remark,
            'id_kategori_jahit' => $id_kategori_jahit,
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header($id, $id_company, $i_bagian, $i_document, $d_document, $d_estimate=null, $i_bagian_receive=null, $id_type_makloon=null, $id_supplier, $e_remark, $id_kategori_jahit=1)
    {
        // $data = [
        //     'id_company' => $id_company,
        //     'i_bagian' => $i_bagian,
        //     'i_document' => $i_document,
        //     'd_document' => $d_document,
        //     'd_estimate' => $d_estimate,
        //     'i_bagian_receive' => $i_bagian_receive,
        //     'id_type_makloon' => $id_type_makloon ?: null,
        //     'id_supplier' => $id_supplier,
        //     'e_remark' => $e_remark,
        //     'id_kategori_jahit' => $id_kategori_jahit,
        // ];

        // $this->db->where('id', $id);
        // $this->db->update($this->table_header, $data);


        $sql = <<<SQL
            UPDATE {$this->table_header}
            SET
                id_company = ?,
                i_bagian = ?,
                i_document = ?,
                d_document = ?,
                d_estimate = ?,
                i_bagian_receive = ?,
                id_type_makloon = ?,
                id_supplier = ?,
                e_remark = ?,
                id_kategori_jahit = ?
            WHERE id = ?
        SQL;

        $params = [
            (int) $id_company,
            $i_bagian ?: null,
            $i_document ?: null,
            $d_document ?: null,
            $d_estimate ?: null,
            $i_bagian_receive ?: null,
            $id_type_makloon ?: null,
            $id_supplier ?: null,
            $e_remark ?: null,
            $id_kategori_jahit ?: null,
            (int) $id,
        ];

        $this->db->query($sql, $params);
    }

    public function delete_detail($id) {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_detail);
    }

    public function insert_detail($id_document, $id_material_out, $n_quantity_out, $i_satuan_code_out, $id_material_in, $n_quantity_in, $i_satuan_code_in, $v_unit_price=null, $e_remark, $n_quantity_out_roll=0, $n_quantity_in_roll=0)
    {
        $data = [
            'id_document' => $id_document,
            'id_material_out' => $id_material_out,
            'n_quantity_out' => $n_quantity_out,
            'i_satuan_code_out' => $i_satuan_code_out,
            'id_material_in' => $id_material_in,
            'n_quantity_in' => $n_quantity_in,
            'n_quantity_in_sisa' => $n_quantity_in,
            'i_satuan_code_in' => $i_satuan_code_in,
            'v_unit_price' => $v_unit_price,
            'e_remark' => $e_remark,
            'n_quantity_out_roll' => $n_quantity_out_roll,
            'n_quantity_in_roll' => $n_quantity_in_roll,
        ];

        $this->db->insert($this->table_detail, $data);
    }
   

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/
    
    public function dataedit($id)
    {
        $sql = <<<SQL
            SELECT a.*, b.e_bagian_name, d.i_supplier, d.e_supplier_name, e.e_type_makloon_name
            FROM $this->table_header a
            LEFT JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_supplier d ON d.id = a.id_supplier
            LEFT JOIN tr_type_makloon e ON e.id = a.id_type_makloon
            WHERE a.id = '$id'
        SQL;

        return $this->db->query($sql);
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataedit_detail($id)
    {
        // $sql = <<<SQL
        //     SELECT b.*, 
        //         c1.i_material AS i_material_out, c1.e_material_name AS e_material_name_out, c2.e_satuan_name AS e_satuan_name_out,
        //         d1.i_material AS i_material_in, d1.e_material_name AS e_material_name_in, d2.e_satuan_name AS e_satuan_name_in
        //     FROM $this->table_header a
        //     INNER JOIN $this->table_detail b ON b.id_document = a.id
        //     INNER JOIN tr_material c1 ON c1.id = b.id_material_out
        //     INNER JOIN tr_satuan c2 ON c2.i_satuan_code = b.i_satuan_code_out AND c2.id_company = c1.id_company
        //     INNER JOIN tr_material d1 ON d1.id = b.id_material_in
        //     INNER JOIN tr_satuan d2 ON d2.i_satuan_code = b.i_satuan_code_in AND d2.id_company = d1.id_company
        //     WHERE a.id = $id
        // SQL;

        $sql = <<<SQL
            WITH CTE AS (
                SELECT id_company,
                    to_char(d_document, 'YYYYMM') AS periode,
                    '9999-01-01' AS jangka_awal,
                    '9999-01-31' AS jangka_akhir,
                    to_char(d_document, 'YYYY-MM-01') AS d_from,
                    d_document AS d_to,
                    i_bagian
                FROM $this->table_header WHERE id = $id
            )
            SELECT b.*, 
                c1.i_material AS i_material_out, c1.e_material_name AS e_material_name_out, c2.e_satuan_name AS e_satuan_name_out,
                d1.i_material AS i_material_in, d1.e_material_name AS e_material_name_in, d2.e_satuan_name AS e_satuan_name_in,
                COALESCE(x.n_saldo_akhir, 0) n_saldo_akhir
            FROM $this->table_header a
            INNER JOIN $this->table_detail b ON b.id_document = a.id
            INNER JOIN tr_material c1 ON c1.id = b.id_material_out
            INNER JOIN tr_satuan c2 ON c2.i_satuan_code = b.i_satuan_code_out AND c2.id_company = c1.id_company
            INNER JOIN tr_material d1 ON d1.id = b.id_material_in
            INNER JOIN tr_satuan d2 ON d2.i_satuan_code = b.i_satuan_code_in AND d2.id_company = d1.id_company
            LEFT JOIN f_mutasi_grey (
                (SELECT id_company FROM CTE),
                (SELECT periode FROM CTE),
                (SELECT jangka_awal::date FROM CTE),
                (SELECT jangka_akhir::date FROM CTE),
                (SELECT d_from::date FROM CTE),
                (SELECT d_to::date FROM CTE),
                (SELECT i_bagian FROM CTE)
            ) x ON x.id_material = b.id_material_out
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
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
        return $this->db->query("SELECT DISTINCT
            /* a.id,
            b.id, */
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
            s.e_remark AS e_size_remark
        FROM
            tm_sj_makloon_keluar_item a
        INNER JOIN tm_sj_makloon_keluar_masuk_item b ON
            (a.id_document = b.id_document
                AND a.id_keluar = b.id_keluar
                AND (a.id_material_keluar = b.id_material_keluar
                    OR (a.id_material_keluar IS NULL
                        AND b.id_material_keluar IS NULL) ))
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
        WHERE a.id_document = '$id' ORDER BY a.id_keluar/* , a.id, b.id */");
    }

    /*----------  UPDATE DATA  ----------*/   

    public function update($id, $idocument, $ddocument, $destimate, $ibagian, $ibagianreceive, $idtype, $idpartner, $eremark)
    {
        $data = array(
            // 'i_bagian'          => $ibagian,
            'd_document'        => $ddocument,
            'd_estimate'        => $destimate,
            'i_bagian_receive'  => $ibagianreceive,
            'id_type_makloon'   => $idtype,
            'id_supplier'       => $idpartner,
            'e_remark'          => $eremark,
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
    public function changestatus($id, $istatus)
    {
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
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->userdata('username'),
                        'd_approve' => date('Y-m-d'),
                    );
                    
                    /** otomatis membuat order makloon */
                    require_once APPPATH . 'libraries/Generator_order_makloon.php';
                    $generator = new Generator_order_makloon($this->id_company, null, null, $this->global['folder']);
                    $generator->generate_ref($id);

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
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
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

    public function get_list_material_grey_garment($q='', $in_out_type=null, $id_material_keluar=null)
    {
        $sql = <<<SQL
            SELECT a.id, i_material, e_material_name, a.i_satuan_code, e_satuan_name
            FROM tr_material a
            INNER JOIN tr_kelompok_barang b ON b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
            INNER JOIN tr_satuan s ON s.i_satuan_code = a.i_satuan_code AND s.id_company = a.id_company
            WHERE a.id_company = $this->id_company
                AND a.i_kode_group_barang = '$this->I_KODE_GROUP_BARANG_TEKSTIL'
                AND b.e_nama_kelompok ILIKE '$this->E_NAMA_KELOMPOK_GREY'
                AND a.f_bahan_mentah = 'f'
                AND (e_material_name ILIKE '%$q%' OR i_material ILIKE '%$q%')
            ORDER BY e_material_name ASC
        SQL;

        if ($in_out_type == 'in' && $id_material_keluar != null) {
            $sql = <<<SQL
                SELECT a.id, i_material, e_material_name, COALESCE(s.i_satuan_code, x.i_satuan_code) AS i_satuan_code, COALESCE(s.e_satuan_name, x.e_satuan_name) AS e_satuan_name
                FROM tr_material a
                INNER JOIN tr_kelompok_barang b ON b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = a.i_satuan_code_tekstil AND s.id_company = a.id_company
                CROSS JOIN (
                    SELECT a.i_satuan_code, b.e_satuan_name
                    FROM tr_material a
                    INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                    WHERE a.id = $id_material_keluar
                ) x
                WHERE a.id_company = $this->id_company
                    AND a.i_kode_group_barang = '$this->I_KODE_GROUP_BARANG_RAW'
                    AND (e_material_name ILIKE '%$q%' OR i_material ILIKE '%$q%')
                    AND a.id IN (
                        SELECT UNNEST(id_material_raw) FROM tr_material WHERE id = $id_material_keluar
                    )
                ORDER BY e_material_name ASC
            SQL;
        }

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

    public function get_stock($id_material, $d_document, $i_bagian)
    {
        /** ambil default parameter */
        $params = $this->helper_params_mutasi($d_document);

        $sql = <<<SQL
            SELECT * FROM f_mutasi_grey(
                    $this->id_company, 
                    '{$params['periode']}', 
                    '{$params['jangka_awal']}',
                    '{$params['jangka_akhir']}', 
                    '{$params['d_from']}', 
                    '{$params['d_to']}',
                    '$i_bagian',
                    '6',
                    $id_material
                )
        SQL;
        
        return $this->db->query($sql);
    }

    private function helper_params_mutasi($d_document=null) 
    {   
        if ($d_document == null) {
            $d_document = date('Y-m-d');
        }

        $d_document = formatYmd($d_document);
        $periode = date('Ym', strtotime($d_document));
        $d_from = date('Y-m-01', strtotime($d_document));
        $d_to = $d_document;
        $jangka_awal = '9999-01-01';
        $jangka_akhir = '9999-01-31';

        return [
            'd_from' => $d_from,
            'd_to' => $d_to,
            'jangka_awal' => $jangka_awal,
            'jangka_akhir' => $jangka_akhir,
            'periode' => $periode
        ];
    }   

}
/* End of file Mmaster.php */