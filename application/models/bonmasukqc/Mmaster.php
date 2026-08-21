<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    public $I_TYPE_WIP = 23;

    function data($i_menu, $i_menu1, $folder, $folder1, $dfrom, $dto)
    {
        $i_departement = $this->session->userdata('i_departement');
        $id_company = $this->session->userdata('id_company');
        $username = $this->session->userdata('username');

        $where = "";
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        }

        $sql_in_bagian = "SELECT i_bagian
                            FROM tr_departement_cover
                            WHERE i_departement = '$i_departement'
                                AND id_company = '$id_company'
                                AND username = '$username'";

        $sql = "SELECT i_bagian
                FROM tm_masuk_qc a
                WHERE i_status <> '5' AND id_company = '$id_company'
                    $where
                    AND i_bagian IN ($sql_in_bagian)";

        $cek = $this->db->query($sql, FALSE);

        // if (($i_departement == '4') or ($i_departement =='1')) {
        //     $bagian = "";
        // }else{
        //     if ($cek->num_rows()>0) {                
        //         $i_bagian = $cek->row()->i_bagian;
        //         $bagian = "AND a.i_bagian = '$i_bagian' ";
        //     }else{
        //         $bagian = "AND a.i_bagian IN ($sql_in_bagian)";
        //     }
        // }


        /** refactor */
        /*$bagian = "";
        if (($i_departement != '4') and ($i_departement != '1')) {
            $bagian = "AND a.i_bagian IN ($sql_in_bagian)";

            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian'"; 
            }
        }*/

        $bagian = "AND a.i_bagian IN ($sql_in_bagian)";


        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH CTE AS (SELECT
                a.id as no,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.i_bagian_pengirim,
                a.i_bagian,
                b.e_bagian_name||' - '||bb.name as e_bagian_name,
                c.i_keluar_jahit as i_referensi,
                g.e_jenis_name as jenis,
                a.i_status,
                a.e_remark,
                x.status_generate,
                d.e_status_name,
                d.label_color,
                f.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_masuk_qc a
            INNER JOIN tm_keluar_jahit c
                ON (a.id_reff = c.id)
            INNER JOIN tr_bagian b
                ON (c.i_bagian = b.i_bagian AND c.id_company = b.id_company)
            INNER JOIN public.company bb ON (bb.id = b.id_company)
            INNER JOIN tr_status_document d
                ON (a.i_status = d.i_status)                    
            LEFT JOIN tr_menu_approve f ON
                (a.i_approve_urutan = f.n_urut
                AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON
                (f.i_level = l.i_level)
            LEFT JOIN tr_jenis_barang_keluar g ON
                (g.id = a.id_jenis_barang_keluar)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            LEFT JOIN (
                SELECT
                    id_document,
                    CASE
                        WHEN COUNT(*) FILTER (WHERE n_quantity_memo = 0) = COUNT(*) THEN 'Belum Generate'
                        WHEN COUNT(*) FILTER (WHERE n_quantity_memo = n_quantity) = COUNT(*) THEN 'Sudah Generate'
                        ELSE 'Sebagian Sudah Generate'
                    END AS status_generate
                FROM tm_masuk_qc_item
                GROUP BY id_document
            ) x ON x.id_document = a.id
            WHERE
                a.i_status <> '5'
            AND 
                a.id_company = '$id_company'
            $where
            $bagian
            UNION ALL
            SELECT
                0 as no,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.i_bagian_pengirim,
                a.i_bagian,
                d.e_bagian_name,
                b.i_document as i_referensi,
                '' as jenis,
                a.i_status,
                a.e_remark, 
                '' as status_generate,
                c.e_status_name,
                c.label_color, 
                f.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu1' as i_menu,
                '$folder1' as folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_masuk_packing_fgudang a   
            JOIN
                tm_keluar_produksibp b
                ON b.id = a.id_reff AND a.id_company = b.id_company                                    
            JOIN
                tr_status_document c 
                ON (c.i_status = a.i_status) 
            JOIN
                tr_bagian d 
                ON (a.i_bagian_pengirim = d.i_bagian AND a.id_company = d.id_company)                     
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
            WHERE
                a.id_company = '$id_company' 
                AND a.i_status <> '5'
                $where
                $bagian
            )
            SELECT no, id, i_document, d_document, i_bagian_pengirim, i_bagian, e_bagian_name, i_referensi, jenis, i_status,
                e_remark, status_generate, e_status_name, label_color, i_level, e_level_name, id_closing,
                i_menu, folder, dfrom, dto 
            FROM CTE 
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
            ",
            FALSE
        );

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id            = trim($data['id']);
            $ibagian       = trim($data['i_bagian']);
            $i_status      = trim($data['i_status']);
            $dfrom         = trim($data['dfrom']);
            $dto           = trim($data['dto']);
            $i_level       = $data['i_level'];
            $i_menu        = $data['i_menu'];
            $folder        = $data['folder'];
            $id_closing        = $data['id_closing'];
            $status_generate = $data['status_generate'];
            $data          = '';
            $data         .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$ibagian/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-2'></i></a>";
            if ($id_closing == null) {
                if (check_role($i_menu, 3) && $i_status != '5' && $i_status != '6' && $i_status != '9') {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$ibagian/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                }
                if (check_role($i_menu, 7) && $i_status == '2' || $i_status == '16') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$ibagian/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-2'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status != '4' && $i_status != '6' && $i_status != '9' && $i_status != '2')) {
                    $data .= "<a href=\"#\" title='Cancel' onclick='changestatus(\"$folder\",\"$id\",\"9\"); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                }

                if ($i_status == '6' && $status_generate != 'Sudah Generate') {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/generate/$id/$ibagian/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-view-grid fa-lg text-primary mr-2'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('i_bagian');
        $datatables->hide('i_bagian_pengirim');
        $datatables->hide('id');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function bagianpembuat($id = null)
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name');
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        $where_and = '';
        if ($id != null) {
            $where_and = " AND a.id=$id";
        }

        $sql = "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement 
                FROM tr_bagian a 
                INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
                LEFT JOIN tr_type c on (a.i_type = c.i_type)
                LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
                WHERE a.f_status = 't' 
                    AND b.i_departement = '$this->i_departement' 
                    AND username = '$this->username' 
                    AND a.id_company = '$this->id_company' $where_and 
                ORDER BY 4, 3 ASC NULLS LAST";

        return $this->db->query($sql, false);
    }

    public function bagianpengirim($cari, $i_bagian)
    {
        $cari = str_replace("'", "", $cari);
        /* return $this->db->query(
            "SELECT DISTINCT
                a.i_bagian,
                b.e_bagian_name
            FROM
                tr_tujuan_menu a
                JOIN tr_bagian b 
                ON (b.i_bagian = a.i_bagian AND b.id_company = a.id_company)
            WHERE
                a.id_company = '$this->idcompany'
                AND (a.i_bagian ILIKE '%$cari%'
                OR b.e_bagian_name ILIKE '%$cari%')
            ORDER BY
                b.e_bagian_name
        ", FALSE); */

        /** using id_bagian */
        /*        
        $sql = "SELECT DISTINCT b.id,
                        b.i_bagian,
                        b.id_company,
                        b.e_bagian_name,
                        c.name AS company_name
                    FROM tm_keluar_jahit a
                    INNER JOIN tm_keluar_jahit_item ab ON	(ab.id_keluar_jahit = a.id)
                    INNER JOIN tr_bagian b ON	(b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_tujuan AND b2.id_company = a.id_company_bagian 
                    INNER JOIN public.company c ON	(c.id = b.id_company)
                    WHERE b2.id = '$id_bagian'
                        AND (b.i_bagian ILIKE '%%'
                            OR b.e_bagian_name ILIKE '%%')
                        AND a.i_status = '6'
                        AND ab.n_quantity_product <> 0
                        AND ab.n_sisa <> 0";   
        */

        /** using i_bagian */
        $sql = "SELECT DISTINCT b.id,
                        b.i_bagian,
                        b.id_company,
                        b.e_bagian_name,
                        c.name AS company_name
                    FROM tm_keluar_jahit a
                    INNER JOIN tm_keluar_jahit_item ab ON	(ab.id_keluar_jahit = a.id)
                    INNER JOIN tr_bagian b ON	(b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_tujuan AND b2.id_company = a.id_company_bagian 
                    INNER JOIN public.company c ON	(c.id = b.id_company)
                    WHERE b2.i_bagian = '$i_bagian' and b2.id_company = '$this->id_company'
                        AND (b.i_bagian ILIKE '%$cari%'
                            OR b.e_bagian_name ILIKE '%$cari%')
                        AND a.i_status = '6'
                        AND ab.n_quantity_product <> 0
                        AND ab.n_sisa <> 0";
        // var_dump($sql);

        /* $sql = "
            SELECT distinct id, i_bagian, id_company, e_bagian_name,company_name from (
             select a.id, i_bagian, a.id_company, e_bagian_name, upper(b.name) AS company_name from tr_bagian a 
               INNER JOIN public.company b on (b.id = a.id_company)
               where a.i_type = '10' and a.id_company = '$this->id_company' and a.f_status = true
               union all
               select a.id, i_bagian, a.id_company, e_bagian_name, upper(b.name) AS company_name from tr_bagian a 
               INNER JOIN public.company b on (b.id = a.id_company)
               where a.i_type = '10' and a.id_type_makloon is not null and a.f_status = true
           ) as x
            where e_bagian_name ilike '%$cari%' or company_name ilike '%$cari%'
           order by 5,2 asc
        "; */

        return $this->db->query($sql);
    }

    public function referensi($cari, $iasal, $ibagian_wip)
    {
        $split = explode('|', $iasal);
        $id_company = $split[1];
        $i_bagian = $split[0];
        $cari = str_replace("'", "", $cari);

        $sql = "SELECT DISTINCT
                    a.id,
                    a.i_keluar_jahit as i_document,
                    to_char(a.d_keluar_jahit, 'dd-mm-yyyy') AS d_document,
                    c.e_jenis_name, a.e_remark, 
                    COALESCE(string_agg(DISTINCT b.i_document_om, ', '), '') AS i_document_om
                FROM tm_keluar_jahit a
                LEFT JOIN tm_keluar_jahit_item b ON (a.id = b.id_keluar_jahit)
                LEFT JOIN tr_jenis_barang_keluar c ON (c.id = a.id_jenis_barang_keluar)
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_tujuan AND d.id_company = a.id_company_bagian AND d.i_type = '$this->I_TYPE_WIP'
                WHERE a.i_bagian = '$i_bagian' /*and a.i_tujuan = '$ibagian_wip' */
                    AND a.i_status = '6'
                    AND a.id_company = '$id_company'
                    AND a.id_company_bagian = $this->id_company
                    /*AND b.n_quantity_product <> 0 AND b.n_sisa <> 0*/
                    AND (a.i_keluar_jahit ILIKE '%$cari%' or a.e_remark ILIKE '%$cari%')
                    and a.id not in (select id_reff from tm_masuk_qc where i_status IN ('1','2','3','6'))
                GROUP BY 1,2,3,4
                ORDER BY i_document, d_document";

        /* $sql = "
            WITH cte as (
                SELECT distinct a.id, a.i_keluar_jahit as i_document, to_char(a.d_keluar_jahit, 'dd-mm-yyyy') AS d_document, c.e_jenis_name, a.e_remark, d_keluar_jahit
                FROM tm_keluar_jahit a
                INNER JOIN tm_keluar_jahit_item b ON (a.id = b.id_keluar_jahit)
                INNER JOIN tr_jenis_barang_keluar c ON (c.id = a.id_jenis_barang_keluar)
                inner join tr_bagian d on (a.i_tujuan = d.i_bagian and a.id_company_bagian = d.id_company)
                left join tm_masuk_qc e on (a.id = e.id_reff and e.i_status IN ('1','2','3','6'))
                left join tm_masuk_qc_item f on (e.id = f.id_document and b.id_product = f.id_product)
                where case when cardinality(d.id_brand_cover) is not null then d.i_type = '23' else d.i_bagian = '$i_bagian' end 
                and d.id_company = $this->id_company and a.i_status = '6' and f.id_product is null
                AND (a.i_keluar_jahit ILIKE '%$cari%' or a.e_remark ILIKE '%$cari%')
            )
            select * from cte 
            order by case when d_keluar_jahit >= (current_date - interval '1 month')::date then 1 else 2 end, d_keluar_jahit asc, i_document 
        "; */

        return $this->db->query($sql, FALSE);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_qc');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function getdataheader($idreff, $ipengirim)
    {
        return $this->db->query(
            "SELECT
                to_char(d_keluar_jahit, 'dd-mm-yyyy') as d_document,
                id_jenis_barang_keluar
            FROM 
                tm_keluar_jahit
            WHERE
                id = '$idreff'
                /* AND i_bagian = '$ipengirim'
                AND id_company = '$this->idcompany' */
            ",
            FALSE
        );
    }

    public function getdataitem($idreff, $ipengirim, $ibagian)
    {
        return $this->db->query(
            "SELECT DISTINCT b.id, a.id_product, c.i_product_base, c.e_product_basename, a.n_quantity_product, a.n_sisa, a.id_color, c.i_color,  e.e_color_name, s.e_remark AS e_size_remark, a.no_urut_unity
            FROM tm_keluar_jahit_item a
            JOIN tm_keluar_jahit b ON (a.id_keluar_jahit = b.id)
            JOIN tr_product_base c ON (a.id_product = c.id)
            JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
            LEFT JOIN tr_size s ON s.id = c.id_size
            WHERE
                b.id = '$idreff' 
                AND a.id_keluar_jahit = '$idreff'
                /* AND b.id_company = '$this->idcompany'
                AND b.i_bagian = '$ipengirim' */
                AND a.n_quantity_product <> 0
                AND a.n_sisa <> 0
                ORDER BY a.no_urut_unity ASC, i_product_base ASC 
            ",
            FALSE
        );

        /* return $this->db->query("
            SELECT a.id_keluar_jahit as id, a.id_product, d.i_product_base, d.e_product_basename, a.n_quantity_product, a.n_sisa, a.id_color, d.i_color,  e.e_color_name, f.e_remark AS e_size_remark
            from tm_keluar_jahit_item a 
            left join tm_masuk_qc b on (a.id_keluar_jahit = b.id_reff and b.i_status IN ('1','2','3','6'))
            left join tm_masuk_qc_item c on (c.id_document = b.id and a.id_product = c.id_product)
            inner JOIN tr_product_base d ON (a.id_product = d.id)
            inner JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
            LEFT JOIN tr_size f ON f.id = d.id_size
            inner join tr_bagian g on (g.i_bagian = '$ibagian' and g.id_company = '$this->id_company')
            where id_keluar_jahit = $idreff and case when cardinality(g.id_brand_cover) is not null then d.i_brand = any(g.id_brand_cover) else id_keluar_jahit is not null end 
            AND a.n_quantity_product <> 0 AND a.n_sisa <> 0 and c.id_product is null
        ", FALSE); */
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_qc');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
    //    $cek = $this->db->query("
    //         SELECT 
    //             substring(i_document, 1, 3) AS kode 
    //         FROM tm_masuk_qc
    //         WHERE i_status <> '5'
    //         AND i_bagian = '$ibagian'
    //         AND id_company = '".$this->session->userdata("id_company")."'
    //         ORDER BY id DESC");
    //     if ($cek->num_rows()>0) {
    //         $kode = $cek->row()->kode;
    //     }else{
    //         $kode = 'BBM';
    //     }

        /** override kode */
        $kode = 'BBM';

        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 4)) AS max
            FROM
                tm_masuk_qc
            WHERE to_char (d_document, 'yymm') >= '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND substring(i_document, 1, 3) ILIKE '%$kode%'
            /* AND substring(i_document, 5, 4) = '$thbl' */
            AND id_company = '" . $this->session->userdata("id_company") . "'
        ", false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 4) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    function insertheader($id, $ibonm, $datebonm, $ikodemaster, $iasal, $ireff, $eremark, $jref, $i_sj_supplier = null, $i_document_om = null)
    {
        $split = explode('|', $iasal);
        $iasal = $split[0];

        /** cek ulang nomor dokumen kosong */
        if ($ibonm == '') {
            $ibonm = $this->running_number($datebonm, $ikodemaster, $i_document_ref = null);
        }

        $data = array(
            'id'                 => $id,
            'id_company'         => $this->idcompany,
            'i_document'         => $ibonm,
            'd_document'         => $datebonm,
            'i_bagian'           => $ikodemaster,
            'i_bagian_pengirim'  => $iasal,
            'id_reff'            => $ireff,
            'e_remark'           => $eremark,
            'd_entry'            => current_datetime(),
            'id_jenis_barang_keluar'    => $jref,
        );

        if ($i_sj_supplier != null) {
            $data['i_sj_supplier'] = $i_sj_supplier;
        }

        if ($i_document_om !=  null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->insert('tm_masuk_qc', $data);
    }

    function insertdetail($id, $ireff, $ibonm, $idproduct, $idcolor, $nquantity, $nquantitymasuk, $edesc)
    {
        $data = array(
            'id_company'     => $this->idcompany,
            'id_document'    => $id,
            'id_reff'        => $ireff,
            'id_product'     => $idproduct,
            'id_color'       => $idcolor,
            'n_quantity'     => $nquantitymasuk,
            'n_sisa'         => $nquantitymasuk,
            'e_remark'       => $edesc,
        );
        $this->db->insert('tm_masuk_qc_item', $data);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_masuk_qc a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $query = $this->db->query("SELECT id_document, id_product, n_quantity, id_reff
                        FROM tm_masuk_qc_item
                        WHERE id_document = '$id' ", FALSE);
                    if ($query->num_rows() > 0) {

                        /** test RFID, tidak update sisa  */
                        if (!$this->is_rfid()) {

                            foreach ($query->result() as $key) {
                                $nsisa =  $this->db->query("SELECT
                                        n_sisa
                                    FROM
                                        tm_keluar_jahit_item                       
                                    WHERE
                                        id_keluar_jahit = '$key->id_reff'
                                        AND id_product = '$key->id_product'
                                        /* -- AND id_company = '$this->id_company' */
                                        AND n_sisa >= '$key->n_quantity'
                                ", FALSE);

                                if ($nsisa->num_rows() > 0) {
                                    $this->db->query("UPDATE
                                            tm_keluar_jahit_item
                                        SET
                                            n_quantity_product = $key->n_quantity,
                                            n_sisa = 0
                                        WHERE
                                            id_keluar_jahit = '$key->id_reff'
                                            AND id_product = '$key->id_product'
                                            /* -- AND id_company = '$this->id_company' */
                                            AND n_sisa >= '$key->n_quantity'
                                    ", FALSE);
                                } else {
                                    die();
                                }
                            }
                        }

                        /** update sisa OM */
                        $this->update_sisa_by_document_om($id, $this->id_company);
                    }

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'i_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_masuk_qc');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_qc', $data);
    }

    public function changestatus_20211216($id, $istatus)
    {
        $iapprove = $this->session->userdata('username');
        if ($istatus == '6') {
            $query = $this->db->query("
                SELECT id_document, id_product, n_quantity, id_reff
                FROM tm_masuk_qc_item
                WHERE id_document = '$id' ", FALSE);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key) {
                    $nsisa =  $this->db->query("
                        SELECT
                            n_sisa
                        FROM
                            tm_keluar_jahit_item                       
                        WHERE
                            id_keluar_jahit = '$key->id_reff'
                            AND id_product = '$key->id_product'
                            AND id_company = '" . $this->session->userdata('id_company') . "'
                            AND n_sisa >= '$key->n_quantity'
                    ", FALSE);

                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                            UPDATE
                                tm_keluar_jahit_item
                            SET
                                n_sisa = n_sisa - $key->n_quantity
                            WHERE
                                id_keluar_jahit = '$key->id_reff'
                                AND id_product = '$key->id_product'
                                AND id_company = '" . $this->session->userdata('id_company') . "'
                                AND n_sisa >= '$key->n_quantity'
                        ", FALSE);
                    } else {
                        die();
                    }
                }
            }
            $data = array(
                'i_status'  => $istatus,
                'i_approve' => $iapprove,
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->where('id_company', $this->idcompany);
        $this->db->update('tm_masuk_qc', $data);
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function cek_data($id, $ibagian)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_reff,
                d.i_keluar_jahit as i_reff,
                to_char(d.d_keluar_jahit, 'dd-mm-yyyy') as d_reff,
                a.i_bagian,
                b.e_bagian_name,
                d.i_bagian||'|'||d.id_company as i_bagian_pengirim,
                c.e_bagian_name as e_bagian_pengirim,
                a.e_remark,
                a.i_status,
                a.id_jenis_barang_keluar,
                a.e_remark_scan,
                a.i_sj_supplier,
                a.i_document_om
            FROM
                tm_masuk_qc a 
            INNER JOIN
                tm_keluar_jahit d 
                ON (a.id_reff = d.id) 
            INNER JOIN tr_bagian b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company) 
            INNER join tr_bagian c ON (a.i_bagian_pengirim = c.i_bagian AND d.id_company = c.id_company)
            WHERE 
            a.id  = '$id'
            AND a.i_bagian = '$ibagian'
            AND a.id_company = '$this->idcompany'
        ",
            FALSE
        );
    }

    public function cek_datadetail($id, $ibagian)
    {
        return $this->db->query(
            "SELECT
                a.id, 
                a.id_document,
                a.id_product,
                c.i_product_base,
                c.e_product_basename,
                a.n_quantity as n_quantity_masuk,
                f.n_quantity_product as n_quantity_jahit,
                f.n_sisa,
                c.i_color,
                a.id_color,
                e.e_color_name,
                a.e_remark,
                g.id_jenis_barang_keluar,
                s.e_remark AS e_size_remark,
                a.n_quantity_memo,
                string_agg(x.i_document, ', ') as dokumen_memo
            FROM tm_masuk_qc_item a 
            INNER join tm_masuk_qc b ON (a.id_document = b.id) 
            INNER join tm_keluar_jahit_item f ON (a.id_reff = f.id_keluar_jahit AND f.id_product = a.id_product) 
            inner join tm_keluar_jahit g on (f.id_keluar_jahit = g.id)
            INNER JOIN tr_product_base c ON (a.id_product = c.id)
            INNER join tr_color e ON (c.i_color = e.i_color AND c.id_company = e.id_company) 
            LEFT JOIN tr_size s ON s.id = c.id_size
            left join (
                select distinct a.i_document, a.id_masuk_qc, c.id_product_base
                from tm_memo_permintaan a
                inner join tm_memo_permintaan_item b on a.id = b.id_document
                inner join tr_product_wip c on b.id_product = c.id
            ) x on (a.id_document = x.id_masuk_qc and a.id_product = x.id_product_base)
            WHERE a.id_document = '$id'
            AND b.id = '$id'
            group by 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15
                /* AND b.i_bagian = '$ibagian'
                AND b.id_company = '$this->idcompany' */
        ",
            FALSE
        );
    }

    public function updateheader($id, $ikodemaster, $ibonm, $datebonm, $eremark, $iasal, $ireff, $jref, $i_sj_supplier = null, $i_document_om = null)
    {
        $split = explode('|', $iasal);
        $iasal = $split[0];
        $data = array(
            /* 'i_document'          => $ibonm, */
            'i_bagian'            => $ikodemaster,
            'd_document'          => $datebonm,
            'i_bagian_pengirim'   => $iasal,
            'id_reff'             => $ireff,
            'e_remark'            => $eremark,
            'd_update'            => current_datetime(),
            'id_jenis_barang_keluar'     => $jref,
        );

        if ($i_sj_supplier != null) {
            $data['i_sj_supplier'] = $i_sj_supplier;
        }

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->where('id', $id);
        $this->db->update('tm_masuk_qc', $data);
    }

    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_masuk_qc_item');
    }

    // public function updatedetail($id, $idproduct, $nquantity, $idcolor, $edesc)
    // {
    //     $data = array(
    //                   'n_quantity'  => $nquantity,
    //                   'n_sisa'      => $nquantity,
    //                   'e_remark'    => $edesc,
    //     );

    //     $this->db->where('id_document', $id);
    //     $this->db->where('id_product', $idproduct);
    //     $this->db->where('id_color', $idcolor);
    //     $this->db->where('id_company', $this->idcompany);
    //     $this->db->update('tm_masuk_qc_item', $data);
    // }

    public function running_number($tgl, $i_bagian, $i_document_ref = null)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_masuk_qc', null, null, null, null, null, null, null, null, null, true, $i_document_ref);
        return $running_number->generate();
    }

    public function is_rfid($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT * FROM public.company WHERE id = $id_company";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return @$query->row()->f_rfid == 't' ? true : false;
        }

        return false;
    }

    public function getMarker($cari, $id_product_wip)
    {
        $idcompany = $this->session->userdata("id_company");

        return $this->db->query("SELECT
            DISTINCT a.id_marker,
            b.e_marker_name
        FROM
            tr_polacutting_new a
        INNER JOIN tr_marker b ON
            (b.id = a.id_marker)
        WHERE
            a.id_company = '$idcompany'
            AND a.f_status = 't'
            AND
            id_product_wip = '$id_product_wip' 
            AND b.e_marker_name ILIKE '%$cari%';", false);
    }

    public function saveMemo($id_masuk_qc, $i_keluar_jahit, $ibagian, $idproduct, $qty_generate, $id_marker)
    {
        $tanggal = date('Y-m-d');
        $idcompany = $this->session->userdata("id_company");

        $i_document = $this->running_number_memo($tanggal, $ibagian);
        $i_tujuan = $this->getTujuanMemo($idcompany);

        $id = $this->runningid_memo();

        $header = [
            'id' => $id,
            'id_company' => $idcompany,
            'i_document' => $i_document,
            'd_document' => $tanggal,
            'i_bagian'   => $ibagian,
            'id_type_penerima' => 3, // Packing
            'i_status'   => 6,
            'e_approve'  => 'SYSTEM',
            'd_approve'  => $tanggal,
            'e_remark'   => 'GENERATE MEMO DARI FINISHING (' . $i_keluar_jahit . ')',
            'd_kirim'    => $tanggal,
            'i_tujuan'   => $i_tujuan,
            'id_company_penerima' => $idcompany,
            'id_masuk_qc' => $id_masuk_qc
        ];
        $this->db->insert('tm_memo_permintaan', $header);

        $marker_index = 0;
        $insert_memo = 0;
        $product_gagal = []; // Buat nampung id product yang gada materialnya

        foreach ($idproduct as $index => $id_product) {
            $generate = (int)$qty_generate[$index];

            // Skip produk dengan qty = 0
            if ($generate <= 0) {
                continue;
            }

            $idmarker = (int)$id_marker[$marker_index];
            $marker_index++;

            $material = $this->getMaterialMemo($id_product, $idmarker, $generate);

            if ($material->num_rows() > 0) {
                foreach ($material->result() as $mat) {
                    $item = [
                        'id_document' => $id,
                        'id_product' => $mat->id_product_wip,
                        'id_material' => $mat->id_material,
                        'n_quantity'  => $mat->n_kebutuhan,
                        'n_quantity_sisa' => $mat->n_kebutuhan,
                        'e_remark' => 'GENERATE MEMO DARI FINISHING (' . $i_keluar_jahit . ')',
                        'id_marker' => $idmarker,
                        'n_quantity_product' => $generate
                    ];
                    $this->db->insert('tm_memo_permintaan_item', $item);
                    $insert_memo++;
                }
            } else {
                $product_gagal[] = $id_product; // simpan id_product ke array kalo materialnya gada
            }
        }

        if ($insert_memo == 0) {
            $i_document = null;
            $this->db->delete('tm_memo_permintaan', ['id' => $id]);
        }

        $return = [
            'i_document' => $i_document,
            'insert_memo' => $insert_memo,
            'product_gagal' => $product_gagal
        ];

        return $return;
    }

    public function runningid_memo()
    {
        $sql = "select max(id)  + 1 AS id from tm_memo_permintaan";

        return $this->db->query($sql)->row()->id;
    }

    public function running_number_memo($date, $ibagian)
    {
        $tanggal = date('Y-m-d', strtotime($date));
        $periode = date('ym', strtotime($tanggal));

        $id_company = $this->session->userdata('id_company');

        $type = 'MM';

        $sql = <<<SQL
                SELECT 
                    COALESCE (
                        MAX(CAST(SUBSTRING(i_document FROM '.*-([0-9]+)$') AS integer))
                        , 0
                    )::NUMERIC + 1 AS max	
                FROM tm_memo_permintaan a
                WHERE 
                    id_company = $id_company
                    AND i_bagian = '$ibagian'
                    AND i_document ILIKE '$type%'
                    AND i_status <> '5'
                    AND to_char(d_document, 'YYMM') = '$periode'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        $max = sprintf('%04d', $max);

        return "$type-$periode-$max";
    }

    public function getTujuanMemo($idcompany)
    {
        return $this->db->query("
            SELECT a.id
            FROM tr_bagian a
            LEFT JOIN public.company b ON (b.id = a.id_company)
            WHERE a.id_company = '$idcompany' AND a.f_status = 't'
            AND b.f_status = 't' AND b.i_apps = '2'
            AND a.e_bagian_name ILIKE '%finishing%'
            order by a.id
            LIMIT 1
        ")->row()->id;
    }

    public function getMaterialMemo($idproduct, $idmarker, $generate)
    {
        $id_product_wip = $this->db->query("
            select id from tr_product_wip where id_company = $this->id_company and id_product_base = $idproduct
        ")->row()->id;

        $sql = "
            SELECT DISTINCT a.id_product_wip, a.id_material, ROUND($generate / NULLIF(a.v_set,0) * a.v_gelar, 3) as n_kebutuhan
            FROM tr_polacutting_new a
            INNER JOIN tr_material b ON b.id = a.id_material
            WHERE id_product_wip IN ($id_product_wip)
            AND a.f_status =  TRUE
            AND a.f_packing = TRUE
            AND a.id_marker = $idmarker
        ";

        return $this->db->query($sql);
    }

    public function get_bagian($q = '')
    {
        return $this->db->query(
            "SELECT id, short, upper(name) AS e_company_name
            FROM public.company 
            WHERE f_unity = TRUE AND (short ILIKE '%$q%' OR name ILIKE '%$q%')
            ORDER BY 2"
        );
    }

    public function update_sisa_by_document_om($id, $id_company)
    {
        /** cek dokumen OM */
        $sql = "SELECT i_document_om FROM tm_masuk_qc WHERE id=$id";
        $query = $this->db->query($sql);

        if ($query->num_rows() >= 1 && @$query->row()->i_document_om != '') {
            $i_document_om = $query->row()->i_document_om;

            /** konvert i_dokumen_om ke array */
            $array = explode(',', $i_document_om);
            foreach ($array as $i) {
                /** sanitize input */
                $i = trim($i);
                /** cek ke OM barang jadi */
                $sql = "SELECT * FROM tm_order_makloon_barang_jadi WHERE i_document = '$i' AND id_company=$id_company AND i_status = '6'";
                $query = $this->db->query($sql);
                if ($query->num_rows() >= 1) {
                    /** sebelum update check hasil dari sisa, jika minus return error */
                    $sql = <<<SQL
                        SELECT (a.n_quantity_sisa - x.n_quantity) AS n_quantity_sisa  
                        FROM tm_order_makloon_barang_jadi_item a
                        INNER JOIN  (
                            SELECT d.id, b.id_product AS id_product_base, b.n_quantity 
                            FROM tm_masuk_qc a
                            INNER JOIN tm_masuk_qc_item b ON b.id_document = a.id
                            INNER JOIN tm_order_makloon_barang_jadi c ON c.i_document = a.i_document_om AND c.id_company = a.id_company AND c.i_status = '6'
                            INNER JOIN tm_order_makloon_barang_jadi_item d ON d.id_document = c.id AND d.id_product_base = b.id_product
                            WHERE a.id = $id AND a.i_document_om = '$i_document_om' AND a.i_status NOT IN ('5', '9') AND b.id_company = $id_company
                        ) x ON x.id = a.id
                    SQL;
                    $query = $this->db->query($sql);
                    foreach (@$query->result() as $row) {
                        if ((int) $row->n_quantity_sisa < 0) {
                            // break the process
                            $data = [
                                'error' => [
                                    'message' => 'Sisa OM kurang dari quantity pemenuhan (Minus)!'
                                ]
                            ];
                            echo json_encode($data);
                            die();
                        }
                    }

                    /** update quantity sisa */
                    $sql = <<<SQL
                        UPDATE tm_order_makloon_barang_jadi_item a
                        SET n_quantity_sisa = n_quantity_sisa - x.n_quantity
                        FROM ( 
                            SELECT d.id, b.id_product AS id_product_base, b.n_quantity 
                            FROM tm_masuk_qc a
                            INNER JOIN tm_masuk_qc_item b ON b.id_document = a.id
                            INNER JOIN tm_order_makloon_barang_jadi c ON c.i_document = a.i_document_om AND c.id_company = a.id_company AND c.i_status = '6'
                            INNER JOIN tm_order_makloon_barang_jadi_item d ON d.id_document = c.id AND d.id_product_base = b.id_product
                            WHERE a.id = $id AND a.i_document_om = '$i_document_om' AND a.i_status NOT IN ('5', '9') AND b.id_company = $id_company
                        ) x
                        WHERE x.id = a.id
                    SQL;
                    $this->db->query($sql);
                }
            }
        }
    }

    public function data_referensi($id_company, $dfrom, $dto, $i_menu)
    {
        // $sql_joined = null;
        // $query = $this->db->get_where("produksi.tr_link_db", ['f_status' => 'true', 'id_company_tujuan' => $id_company]);

        // if ($query->num_rows() > 0) {
        //     $all_sql = [];
        //     foreach ($query->result() as $key) {
        //         $sql = <<<SQL
        //             SELECT * FROM produksi.dblink(
        //                     'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
        //                     $$
        //                     select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj, regexp_replace(c.i_product_supplier, 'JH$', '') AS i_product,
        //                     replace(b.e_product_name, 'JASA JAHIT ', '') as e_product_name, 
        //                     replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
        //                     from tm_sj a 
        //                     inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
        //                     inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
        //                     inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
        //                     LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
        //                     WHERE a.d_sj BETWEEN '$dfrom' AND '$dto'
        //                         AND a.i_sj_type = '02' AND b.n_deliver > 0
        //                         AND a.i_customer_id = '$key->id_company_from' AND a.i_company = '$key->id_company_unity' 
        //                         AND (
        //                             b.i_product like '%J' OR b.i_product like '%N' 
        //                             OR b.i_product LIKE '%DOT' 
        //                             OR b.i_product LIKE '%JP' 
        //                             OR b.i_product LIKE '%JPE' 
        //                             OR b.i_product LIKE '%PJ'
        //                             OR b.i_product LIKE '%BT'
        //                             OR b.i_product LIKE '%BK'
        //                             OR b.i_product LIKE '%BB'
        //                             OR b.i_product LIKE '%EB'
        //                             OR b.i_product LIKE '%HJ'
        //                             OR b.i_product LIKE '%JH'
        //                             OR b.i_product LIKE '%JD'
        //                             OR b.i_product LIKE '%PD'
        //                             OR b.i_product LIKE '%PB'
        //                             OR b.i_product LIKE '%JP'
        //                             OR b.i_product LIKE '%JA'
        //                         )                            
        //                     ORDER BY a.d_sj DESC, ndata_refere_item_no ASC
        //                     $$
        //                 ) AS get_data (
        //                     i_company int,
        //                     i_store varchar(10),
        //                     i_customer_id int,
        //                     i_sj varchar(50),
        //                     d_sj date,
        //                     i_product varchar(50),
        //                     e_product_name text,
        //                     e_product_motifname varchar(30),
        //                     d_sj_entry timestamp WITHOUT time ZONE,
        //                     n_deliver NUMERIC,
        //                     n_item_no int,
        //                     i_spb_po varchar
        //                 )
        //         SQL;

        //         $all_sql[] = $sql;
        //     }

        //     $sql_joined = join(" UNION ALL ", $all_sql);
        // }

        // var_dump($sql_joined); die();
        // if ($sql_joined == null) {
        //     return null;
        // }

        $link_db = null;
        $sql = <<<SQL
            SELECT
                url_db, db_port, user_postgre, password_postgre, db_name,
                string_agg(DISTINCT id_company_unity::text, ',') AS id_company_unity,
                string_agg(DISTINCT id_company_from::text, ',') AS id_company_from
            FROM "produksi"."tr_link_db" WHERE "f_status" = 'true' 
                AND "id_company_tujuan" = $id_company
                AND db_name = '$this->DB_UNITY'
            GROUP BY 1,2,3,4,5
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $link_db = $query->row();
        }

        if ($link_db == null) {
            return null;
        }

        $sql_joined = <<<SQL
            SELECT * FROM produksi.dblink(
                    'host=$link_db->url_db port=$link_db->db_port user=$link_db->user_postgre password=$link_db->password_postgre dbname=$link_db->db_name',
                    $$
                    select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj, regexp_replace(c.i_product_supplier, 'JH$', '') AS i_product,
                    replace(b.e_product_name, 'JASA JAHIT ', '') as e_product_name, 
                    replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, s.e_size_name, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
                    from tm_sj a 
                    inner join tm_sj_item b on b.i_company=a.i_company and b.i_sj_type=a.i_sj_type and b.i_area=a.i_area and b.i_sj=a.i_sj
                    inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                    inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true and d.i_size = b.i_size)
                    LEFT JOIN tr_size s ON (s.i_size = d.i_size)
                    LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                    WHERE a.d_sj BETWEEN '$dfrom' AND '$dto' AND a.f_sj_cancel = FALSE
                        AND a.i_sj_type = '02' AND b.n_deliver > 0
                        AND a.i_customer_id IN ($link_db->id_company_from) AND a.i_company IN ($link_db->id_company_unity) 
                        AND (
                            b.i_product like '%J' OR b.i_product like '%N' 
                            OR b.i_product LIKE '%DOT' 
                            OR b.i_product LIKE '%JP' 
                            OR b.i_product LIKE '%JPE' 
                            OR b.i_product LIKE '%PJ'
                            OR b.i_product LIKE '%BT'
                            OR b.i_product LIKE '%BK'
                            OR b.i_product LIKE '%BB'
                            OR b.i_product LIKE '%EB'
                            OR b.i_product LIKE '%HJ'
                            OR b.i_product LIKE '%JH'
                            OR b.i_product LIKE '%JD'
                            /* OR b.i_product LIKE '%PD' */
                            OR b.i_product LIKE '%PB'
                            OR b.i_product LIKE '%JP'
                            OR b.i_product LIKE '%JA'
                            OR (
                                (b.i_product like '%BR' OR b.i_product like '%PT')
                                    AND e.i_spb_po ILIKE '%WIP%'                            
                            )
                        )
                    ORDER BY a.d_sj DESC, n_item_no ASC
                    $$
                ) AS get_data (
                    i_company int,
                    i_store varchar(10),
                    i_customer_id int,
                    i_sj varchar(50),
                    d_sj date,
                    i_product varchar(50),
                    e_product_name text,
                    e_product_motifname varchar(30),
                    e_size_name varchar(30),
                    d_sj_entry timestamp WITHOUT time ZONE,
                    n_deliver NUMERIC,
                    n_item_no int,
                    i_spb_po varchar
                )
        SQL;

        // var_dump($sql_joined); die();

        $sql = <<<SQL
            WITH CTE AS ($sql_joined),
            CTB AS (
                SELECT DISTINCT ON (a.i_spb_po, a.i_sj, a.n_item_no)
                    a.*,
                    d.e_bagian_name,
                    f."name",
                    d.id AS id_bagian_pengirim,
                    g.id,
                    b.id AS id_om,
                    c.id AS id_document_ref,
                    c.i_keluar_pengadaan AS i_document_ref,
                    g.id AS id_product_base, 
                    a.i_product AS i_product_erp,
                    a.e_product_name AS e_product_name_erp,
                    g.e_color_name,
                    /* g.e_size_name,*/
                    g.id_color AS id_color
                FROM CTE a
                INNER JOIN tm_order_makloon_barang_jadi b ON b.i_document = a.i_spb_po AND b.id_company = $id_company
                INNER JOIN tm_order_makloon_barang_jadi_item bb ON bb.id_document = b.id
                INNER JOIN tm_keluar_pengadaan c ON c.id = b.id_document_ref AND b.table_name = 'tm_keluar_pengadaan'
                INNER JOIN tr_bagian d ON d.id_company_unity = a.i_company AND d.i_store_unity = a.i_store AND d.i_type = '10' /* AND d.id_type_makloon_jasa = b.id_type_makloon */
                INNER JOIN tr_type_makloon e ON e.id = ANY(d.id_type_makloon) AND e.f_jahit = 't'
                INNER JOIN public.company f ON f.id = d.id_company
                LEFT JOIN (
                        SELECT a.id, a.i_product_base, a.e_product_basename, b.id AS id_color, b.e_color_name, c.e_size_name
                        FROM tr_product_base a
                        INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company AND b.f_status = 't'
                        INNER JOIN tr_size c ON c.id = a.id_size
                        WHERE a.id_company = $id_company AND a.f_status = 't'
                ) g ON g.i_product_base = trim(a.i_product) AND trim(g.e_color_name) = trim(a.e_product_motifname) AND upper(trim(g.e_size_name)) = upper(trim(a.e_size_name))
                WHERE b.i_status = '6' AND b.id_company = $id_company
                ORDER BY i_spb_po, i_sj, n_item_no ASC 
            ),
            CTC AS (
                SELECT 
                    i_company, i_store, i_customer_id, i_sj, d_sj,
                    i_product, e_product_name, e_product_motifname,
                    d_sj_entry, n_deliver, n_item_no,
                    i_spb_po, e_bagian_name, "name",
                    id_bagian_pengirim, id, id_om,
                    id_document_ref, i_document_ref,
                    id_product_base, i_product_erp, e_product_name_erp, e_color_name, e_size_name, id_color
                FROM CTB
                UNION ALL 	
                SELECT 
                    a.id_company AS i_company, NULL AS i_store, NULL AS i_customer_id, a.i_document AS i_sj, a.d_document AS d_sj,
                    d.i_product_base AS i_product, d.e_product_basename AS e_product_name, e.e_color_name AS e_product_motifname,
                    a.d_entry AS d_sj_entry, aa.n_quantity AS n_deliver, aa.id AS n_item_no,
                    c.i_referensi_om AS i_spb_po, b.e_bagian_name, bb."name",
                    b.id AS id_bagian_pengirim, 0 AS id, c.id_referensi_makloon AS id_om,
                    /* c.id AS id_document_ref, c.i_document AS i_document_ref, */
                    a.id AS id_document_ref, a.i_document AS i_document_ref,
                    aa.id_product AS id_product_base, d.i_product_base AS i_product, d.e_product_basename AS e_product_name, e.e_color_name, e_size_name, e.id AS id_color
                FROM tm_sj a
                INNER JOIN tm_sj_item aa ON aa.id_document = a.id
                /* INNER JOIN tr_bagian b ON b.id = a.id_bagian_realisasi */
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                INNER JOIN public.company bb ON bb.id = b.id_company
                INNER JOIN tm_spj c ON c.id = a.id_document_reff AND a.e_table_name = 'tm_spj'
                INNER JOIN tm_order_makloon_barang_jadi cc ON cc.id = c.id_referensi_makloon
                INNER JOIN tm_order_makloon_barang_jadi_item dd on dd.id_document = cc.id and dd.id_product_base = aa.id_product
                INNER JOIN tr_product_base d ON d.id = aa.id_product AND aa.e_table_name = 'tr_product_base'
                INNER JOIN tr_color e ON e.i_color = d.i_color AND e.id_company = d.id_company 
                INNER JOIN tr_size f ON f.id = d.id_size 
                INNER JOIN tr_customer g ON g.id = a.id_customer AND g.id_company_customer = $this->id_company
                WHERE a.e_table_name = 'tm_spj' 
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    AND (
                            aa.i_product_jasa like '%J' OR aa.i_product_jasa like '%N' 
                            OR aa.i_product_jasa LIKE '%DOT' 
                            OR aa.i_product_jasa LIKE '%JP' 
                            OR aa.i_product_jasa LIKE '%JPE' 
                            OR aa.i_product_jasa LIKE '%PJ'
                            OR aa.i_product_jasa LIKE '%BT'
                            OR aa.i_product_jasa LIKE '%BK'
                            OR aa.i_product_jasa LIKE '%BB'
                            OR aa.i_product_jasa LIKE '%EB'
                            OR aa.i_product_jasa LIKE '%HJ'
                            OR aa.i_product_jasa LIKE '%JH'
                            OR aa.i_product_jasa LIKE '%JD'
                            /* OR aa.i_product_jasa LIKE '%PD' */
                            OR aa.i_product_jasa LIKE '%PB'
                            OR aa.i_product_jasa LIKE '%JP'
                            OR aa.i_product_jasa LIKE '%JA'
                            OR (
                                (aa.i_product_jasa LIKE '%BR' OR aa.i_product_jasa LIKE '%PT')
                                    AND c.i_referensi_om ILIKE '%WIP%'
                            )
                        )
                ORDER BY 1 DESC 	
            )
            SELECT 
                ROW_NUMBER() OVER() AS NO,
                i_sj,
                d_sj,
                i_spb_po,
                i_document_ref,
                concat (e_bagian_name, ' - ', name) AS e_supplier_name,
                a.id_bagian_pengirim,
                id_om,
                id_document_ref,
                json_agg(a ORDER BY n_item_no ASC) AS data_json,
                c.id_closing
            FROM CTC a
            LEFT JOIN (
                SELECT 
                    a.id AS id_masuk_qc, 
                    b.id AS id_keluar_jahit,
                    a.i_document, 
                    a.i_document_om, 
                    b.i_keluar_jahit		
                FROM tm_masuk_qc a
                INNER JOIN tm_keluar_jahit b ON b.id = a.id_reff
                WHERE a.i_status IN ('1', '2', '3', '6') AND b.i_status = '6'
                    AND b.id_company_bagian = a.id_company
                    AND a.id_company = $id_company	
                    ORDER BY a.id DESC, b.id DESC
            ) b ON b.i_document_om = a.i_spb_po AND b.i_keluar_jahit = a.i_sj
            LEFT JOIN (
                SELECT b.id_closing, b.id_closing_transaction, a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                INNER JOIN tm_menu c ON c.id_closing_transaction = b.id_closing_transaction 
                WHERE c.i_menu = '$this->i_menu' AND a.id_company = $id_company AND b.f_open_closing = 'f'
            ) c ON c.i_periode = to_char(a.d_sj, 'yyyymm')
            WHERE 
                b.id_masuk_qc IS NULL AND 
                b.id_keluar_jahit IS NULL 
            GROUP BY 2,	3, 4, 5, 6, 7, 8, 9, 11
        SQL;

        // var_dump($sql);

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);

        $datatables->add('action', function ($data) use ($dfrom, $dto) {
            $no = $data['no'];
            $id_bagian_pengirim = $data['id_bagian_pengirim'];
            $id_document_ref = $data['id_document_ref'];
            $i_document_ref = $data['i_document_ref'];
            $json = $data['data_json'];
            $json_value = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');
            $id_closing = $data['id_closing'];
            $action = <<<HTML
                <label class="custom-control custom-checkbox d-none">
                        <input type="checkbox" id="chk_$no" name="items[$no][chk]">
                        <input type="hidden" id="dfrom_$no" name="items[$no][dfrom]" value="$dfrom">
                        <input type="hidden" id="dto_$no" name="items[$no][dto]" value="$dto">
                        <input type="hidden" id="id_bagian_pengirim_$no" name="items[$no][id_bagian_pengirim]" value="$id_bagian_pengirim">
                        <input type="hidden" id="id_document_ref_$no" name="items[$no][id_document_ref]" value="$id_document_ref">
                        <input type="hidden" id="i_document_ref_$no" name="items[$no][i_document_ref]" value="$i_document_ref">
                        <input type="hidden" id="data_json_$no" name="items[$no][data_json]" value='$json_value'>
                </label>
                <a href="javascript:void(0)" class="submit-form" onclick="submitForm($no)">
                    <i class='fa-lg ti-new-window'></i>
                </a>
            HTML;
            if ($id_closing != null) {
                $action = <<<HTML
                    <span class="label label-inverse label-rouded">Closing</span>
                HTML;
            }
            return $action;
        });

        $datatables->hide('id_om');
        $datatables->hide('id_document_ref');
        // $datatables->hide('i_document_ref');
        $datatables->hide('id_bagian_pengirim');
        $datatables->hide('data_json');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function query_bagian($id)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_last_surat_jalan_id($i_sj, $id_company)
    {
        $sql = <<<SQL
            SELECT id FROM tm_keluar_jahit WHERE i_keluar_jahit = $i_sj AND id_company = $id_company AND id_company_bagian = $this->id_company
        SQL;

        $query = $this->db->query($sql);
        if (@$query->row()->id != null) {
            return $query->row()->id;
        }

        return null;
    }
}
/* End of file Mmaster.php */