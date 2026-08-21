<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->company     = $this->session->id_company;
        $this->departement = $this->session->i_departement;
        $this->username    = $this->session->username;
        $this->level       = $this->session->i_level;
    }

    public function data($folder, $i_menu, $dfrom, $dto, $i_supplier_group='')
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        if ($i_supplier_group != '') {
            $and .= " AND i_supplier_group = '$i_supplier_group'";
        }
        /* $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_nota_penjualan
            WHERE
                i_status <> '5'
                AND id_company = $this->company
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
            ", FALSE);
        if ($this->departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company) ";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT DISTINCT 
                ROW_NUMBER() OVER () AS NO,
                a.id,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_customer,
                b.e_customer_name,
                a.e_remark,
                a.v_bersih,
                a.v_sisa,
                a.v_meterai,
                a.v_meterai_sisa,
                a.i_status,
                d.e_status_name,
                d.label_color,
                l.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                a.n_print,
                a.f_printed
            FROM
                tm_nota_penjualan a 
            JOIN tr_customer b ON (
                a.id_customer = b.id AND a.id_company = b.id_company
            )
            JOIN tr_status_document d ON (a.i_status = d.i_status)
            LEFT JOIN public.tr_menu_approve e on (
                a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu'
            )
            LEFT JOIN public.tr_level l on 
                (e.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE
                a.i_status <> '5'
                AND a.id_company = $this->company 
                $and 
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
            ORDER BY i_document DESC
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

        $datatables->edit('v_bersih', function ($data) {
            $data = "Rp. " . number_format($data['v_bersih']);
            return $data;
        });

        $datatables->edit('v_sisa', function ($data) {
            $data = "Rp. " . number_format($data['v_sisa']);
            return $data;
        });

        $datatables->edit('v_meterai', function ($data) {
            $data = "Rp. " . number_format($data['v_meterai']);
            return $data;
        });

        $datatables->edit('v_meterai_sisa', function ($data) {
            $data = "Rp. " . number_format($data['v_meterai_sisa']);
            return $data;
        });

        $datatables->add('action', function ($data) use($i_supplier_group) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $id_customer = $data['id_customer'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $n_print = $data['n_print'];
            $f_printed = $data['f_printed'];
            $d_document = $data['d_document'];
            $id_closing = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 7) && ($i_status == '2')) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_supplier_group/\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                }
    
                if (check_role($i_menu, 5)  && ($i_status == '6')) {
                    $btn_cetak = "<a href=\"#\" title='Cetak Nota' onclick='cetak(\"$id\",\"y\",\"$id_customer\",\"$d_document\"); return false;'><i class='ti-printer mr-3 text-warning fa-lg'></i></a>";
                    if ($f_printed == 't') {
                        // $btn_cetak = "<a href=\"javascript:void(0)\" title='Sudah Cetak ".$n_print."x' class=\"disabled\"><i class='ti-printer mr-3 fa-lg' style='color: #999 !important'></i></a>";
                        $btn_cetak = '';
                    }
                    $data .= $btn_cetak;
                }
    
                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('id_customer');
        $datatables->hide('e_level_name');
        // $datatables->hide('n_print');
        $datatables->hide('f_printed');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function awalnext()
    {
        $idcompany  = $this->session->userdata('id_company');
        $datatables = new Datatables(new CodeigniterAdapter);

        /* PERBAIKAN QUERY LAMA 20250210 */
        /* $datatables->query(
            "WITH CTE AS (
            select 
                a.id as no,
                ROW_NUMBER() OVER (ORDER BY a.id) as i,
                a.id_company,
                a.id_customer, 
                a.id,
                e.e_customer_name,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_sj,
                k.id_closing,
                ARRAY[b.i_document::text, to_char(b.d_document, 'dd-mm-yyyy')::text] as i_spb
            from 
                tm_sj a
                left join tm_spb b
                    on (a.id_document_reff = b.id
                    and a.id_company = b.id_company )
                inner join tr_customer e
                    on (a.id_customer = e.id
                    and a.id_company = e.id_company)
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            where 
                a.id_company = '$idcompany'
                and a.i_status = '6' AND a.id NOT IN (
                    select distinct c.id_document 
                    from tm_nota_penjualan_item a 
                    inner join tm_nota_penjualan b on (b.id = a.id_document) 
                    inner join tm_sj_item c on (c.id = a.id_document_reff)
                    where b.i_status IN ('1','2','3','6')
                )
                and a.f_nota_created =  FALSE
            )
            select 
                no,
                i,
                id,
                id_customer,
                e_customer_name,
                i_document,
                d_sj,
                id_closing,
                i_spb[1] as i_spb,
                i_spb[2] as d_spb,
                (
                    select 
                        count(i) as jml
                    from 
                        CTE
                ) as jml
            from 
                CTE
            order by 
                d_sj,
                i_document,
                e_customer_name
        ",
            FALSE
        ); */

        $datatables->query(
            "WITH tm_closing_data AS (
                SELECT 
                    b.id_closing, 
                    b.id_closing_transaction,
                    a.i_periode, 
                    b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b 
                    ON b.id_closing = a.id
                WHERE a.id_company = '$idcompany' 
                    AND b.f_open_closing = FALSE
            ),
            excluded_documents AS (
                SELECT DISTINCT c.id_document
                FROM tm_nota_penjualan_item a 
                INNER JOIN tm_nota_penjualan b 
                    ON b.id = a.id_document 
                INNER JOIN tm_sj_item c 
                    ON c.id = a.id_document_reff
                WHERE b.i_status IN ('1','2','3','6') 
                    AND b.id_company = '$idcompany'
            ),
            CTE AS (
                SELECT 
                    a.id AS no,
                    ROW_NUMBER() OVER (ORDER BY a.d_document, a.i_document, e.e_customer_name) AS i,
                    a.id_company,
                    a.id_customer, 
                    a.id,
                    e.e_customer_name,
                    coalesce(a.i_document_new,a.i_document) AS i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_sj,
                    k.id_closing,
                    ARRAY[b.i_document::TEXT, to_char(b.d_document, 'dd-mm-yyyy')::TEXT] AS i_spb
                FROM tm_sj a
                INNER JOIN tr_customer e 
                    ON a.id_customer = e.id 
                    AND a.id_company = e.id_company
                LEFT JOIN tm_spb b 
                    ON a.id_document_reff = b.id 
                    AND a.id_company = b.id_company
                LEFT JOIN public.tm_menu gg 
                    ON gg.i_menu = '$this->i_menu'
                LEFT JOIN tm_closing_data k 
                    ON gg.id_closing_transaction = k.id_closing_transaction 
                    AND k.i_periode = to_char(a.d_document, 'yyyymm')
                WHERE a.id_company = '$idcompany'
                    AND a.i_status = '6' 
                    AND a.f_nota_created = FALSE
                    AND NOT EXISTS (
                        SELECT 1 FROM excluded_documents ed WHERE ed.id_document = a.id
                    )
            )
            SELECT 
                no,
                i,
                id,
                id_customer,
                e_customer_name,
                i_document,
                d_sj,
                id_closing,
                i_spb[1] AS i_spb,
                i_spb[2] AS d_spb,
                (SELECT COUNT(*) FROM CTE) AS jml
            FROM CTE
            ORDER BY d_sj, i_document, e_customer_name"
        );

        //   $datatables->query("
        //                     WITH CTE AS (
        //                       select distinct on (id)
        //                          a.id NO,
        //                                ROW_NUMBER() OVER (ORDER BY a.id) AS i,
        //                                a.id_company, a.id_customer, a.id, b.e_customer_name, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') as d_sj,
        //                       case 
        //                           when e.id is not null then ARRAY[e.i_document::text, to_char(e.d_document, 'dd-mm-yyyy')::text]
        //                           when f.id is not null then ARRAY[f.i_document::text, to_char(f.d_document, 'dd-mm-yyyy')::text]
        //                           when g.id is not null then ARRAY[g.i_document::text, to_char(g.d_document, 'dd-mm-yyyy')::text]
        //                       end as i_spb, c.e_type_name 
        //                       from tm_sj a
        //                       inner join tr_customer b on (a.id_customer = b.id) 
        //                       inner join tr_type_spb c on (a.id_type_spb = c.id)
        //                       left join tm_spb e on (a.id_document_reff = e.id and a.id_type_spb = e.id_type_spb)
        //                       left join tm_spb_ds f on (a.id_document_reff = f.id and a.id_type_spb = f.id_type_spb)
        //                       left join tm_spb_distributor g on (a.id_document_reff = g.id and a.id_type_spb = g.id_type_spb)
        //                       where
        //                       a.id_company = '$idcompany' and a.i_status = '6' and a.f_nota_created = FALSE
        //                     )
        //                     select no, i, id, id_customer, e_customer_name, i_document, d_sj, i_spb[1] as i_spb, i_spb[2] as d_spb, e_type_name, ( SELECT count(i) AS jml FROM CTE) AS jml FROM CTE
        //                     order by e_customer_name, d_sj
        //                       ", false);


        $datatables->add('action', function ($data) {
            $id  = $data['id'];
            $jml      = $data['jml'];
            $i      = $data['i'];
            $id_customer      = $data['id_customer'];
            $id_closing      = $data['id_closing'];
            $data    = '';
            if($id_closing == null) {
                $data  .= "
                    <label class=\"custom-control custom-checkbox\">
                    <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" class=\"custom-control-input\">
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                    <input name=\"id" . $i . "\" value=\"" . $id . "\" type=\"hidden\">
                    <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                    <input name=\"id_customer" . $i . "\" value=\"" . $id_customer . "\" type=\"hidden\">";
                //$data .= "<a href=\"#\" title='Edit' onclick='callswal(\"$id\",\"$isupplier\",\"$iop\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;";
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('id_customer');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 2) AS kode
            FROM tm_nota_penjualan
            WHERE 
                i_status <> '5'
                --AND i_bagian = '$ibagian'
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'FP';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 9, 6)) AS max
            FROM
                tm_nota_penjualan
            WHERE 
                i_status <> '5'
                --AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND substring(i_document, 1, 2) = '$kode'
                AND substring(i_document, 4, 2) = substring('$thbl',1,2)
                AND to_char (d_document, 'yyyy') = '$tahun'
            ", FALSE);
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
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' 
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    function get_customer($id_sj, $id_customer)
    {
        $where  = " where a.id IN (" . $id_sj . ") and a.id_customer = '$id_customer' ";
        $this->db->select("
            id_salesman, e_sales, x.id_area, e_area, id_customer, n_ppn, to_char(tgl, 'dd-mm-yyyy') AS tgl, to_char(tgl, 'yyyymm') AS periode, to_char(tgl, 'yyyy') AS tahun, c.e_customer_name, c.n_customer_toplength, c.f_pkp, x.v_kotor, x.v_diskon, x.v_ppn, x.v_dpp, x.v_bersih
            FROM(
                SELECT a.id_customer, b.id_salesman, c.e_sales, b.id_area, d.e_area, b.n_ppn, max(a.d_document) AS tgl, sum(v_kotor) AS v_kotor, sum(v_diskon) AS v_diskon, sum(a.v_ppn) AS v_ppn, sum(a.v_dpp) AS v_dpp, sum(v_bersih) AS v_bersih
                FROM tm_sj a
                INNER JOIN tm_spb b ON (b.id = a.id_document_reff)
                INNER JOIN tr_salesman c ON (c.id = b.id_salesman)
                INNER JOIN tr_area d ON (d.id = b.id_area)
                $where
                GROUP BY 1,2,3,4,5,6
            ) AS x
            INNER JOIN tr_customer c ON (x.id_customer = c.id)");
        return $this->db->get();
    }


    function get_item2($idsj)
    {
        $where   = " AND id_document IN (" . $idsj . ")";
        $this->db->select(" 
        a.id,a.id_document, coalesce(b.i_document_new,b.i_document) as i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, c.i_product_base, 
        c.e_product_basename,a.n_quantity, a.v_price, a.n_diskon1, a.v_diskon1, a.n_diskon2, a.v_diskon2,  a.n_diskon3, 
        a.v_diskon3,a.v_diskon_tambahan, a.v_diskon_total, a.v_total, a.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a 
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tr_product_base c on (a.id_product = c.id and a.id_company = c.id_company)
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        WHERE a.n_quantity > 0 $where 
        order by b.id , c.i_product_base 
      ", FALSE);
        return $this->db->get();
    }

    function get_head_edit($id)
    {
        $this->db->select(" 
            a.id_company, a.id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') as d_document, to_char(a.d_terima_faktur, 'dd-mm-yyyy') as d_terima_faktur, 
            a.n_customer_toplength, b.f_pkp, to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') as d_jatuh_tempo, a.i_pajak,  to_char(a.d_pajak, 'dd-mm-yyyy') as d_pajak,
            a.i_bagian, a.id_customer, a.e_customer_name, a.v_kotor, a.v_diskon, a.n_ppn, a.v_ppn, COALESCE(a.v_dpp_new, a.v_dpp) v_dpp, a.v_bersih, a.e_remark, a.i_status, c.e_bagian_name, 
            coalesce(a.v_meterai,0) as v_meterai, 
            coalesce(com.v_meterai_limit,0) as v_meterai_limit, 
            com.f_plus_meterai, 
            b.f_meterai, e_area, e_sales
            from tm_nota_penjualan a
            inner join tr_customer b on (a.id_customer = b.id) 
            inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
            inner join public.company com ON (com.id = a.id_company)
            left join tr_salesman s on (s.id = a.id_salesman)
            left join tr_area ar on (ar.id = a.id_area)
            where a.id = '$id'
      ", FALSE);
        return $this->db->get();
    }

    function get_item_edit($id_nota)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select(" 
        a.id id_document_refferensi, a.id_document, b.i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, c.i_product_base, c.e_product_basename,
        a.n_quantity as n_quantity_sj, d.n_quantity,
        d.v_price, d.n_diskon1, d.v_diskon1, d.n_diskon2, d.v_diskon2,  d.n_diskon3, d.v_diskon3,
        d.v_diskon_tambahan, d.v_diskon_total, d.v_total, d.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a 
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tr_product_base c on (a.id_product = c.id and a.id_company = c.id_company)
        inner join tm_nota_penjualan_item d on (d.id_document_reff = a.id)
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        where d.id_document = '$id_nota' and d.id_company = '$idcompany'
        order by b.id , c.e_product_basename
      ", FALSE);
        return $this->db->get();
    }

    public function baca_header($id, $id_customer)
    {
        return $this->db->query("SELECT DISTINCT
                a.id,
                a.id_company,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                to_char(a.d_terima_faktur, 'dd-mm-yyyy') AS d_terima_faktur,
                to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') AS d_jatuh_tempo,
                a.i_bagian,
                e.e_bagian_name,
                c.i_bagian AS ibagian_reff,
                ca.id_document_reff,
                c.i_document AS i_referensi_do,
                to_char(c.d_document, 'dd-mm-yyyy') AS d_referensi,
                a.id_customer,
                i_customer,
                b.e_customer_name,                    
                e_city_name,e_customer_address,
                a.i_status,
                d.e_status_name,
                a.e_remark,
                a.n_customer_toplength,
                coalesce(a.v_diskon,0) as v_diskon,
                coalesce(a.v_kotor,0) as v_kotor,
                coalesce(a.v_ppn,0) as v_ppn,
                coalesce(a.v_bersih,0) as v_bersih,
                coalesce(a.v_dpp,0) as v_dpp,
                f.e_jenis_spb,
                f.id as id_spb,
                f.n_ppn,
                id_jenis_barang_keluar,
                f.i_document as i_referensi_op,
                coalesce(a.v_meterai,0) as v_meterai,
                coalesce(a.v_meterai_sisa,0) as v_meterai_sisa,
                com.name,
                coalesce(com.v_meterai,0) as v_meterai_root,
                coalesce(com.v_meterai_limit,0) as v_meterai_limit,
                com.f_plus_meterai,
                com.logo
            FROM
                tm_nota_penjualan a
            INNER JOIN tm_nota_penjualan_item ab ON
                ab.id_document = a.id
            INNER JOIN tm_sj_item ca ON
                ca.id = ab.id_document_reff
            INNER JOIN tr_customer b ON
                a.id_customer = b.id
                AND a.id_company = b.id_company
            INNER JOIN tm_sj c ON
                ca.id_document = c.id
                AND a.id_company = c.id_company
            INNER JOIN tm_spb f ON
                f.id = c.id_document_reff
            INNER JOIN tr_status_document d ON
                d.i_status = a.i_status
            INNER JOIN tr_bagian e ON
                e.i_bagian = a.i_bagian
                AND a.id_company = e.id_company
            INNER JOIN tr_city h ON 
                (h.id = b.id_city)
            INNER JOIN public.company com ON 
                (com.id = a.id_company)
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    public function baca_header_cetak_grouped($id)
    {
        $cte = <<<SQL
            SELECT DISTINCT
                a.id,
                a.id_company,
                coalesce(a.i_document_new,a.i_document) as i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                to_char(a.d_terima_faktur, 'dd-mm-yyyy') AS d_terima_faktur,
                to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') AS d_jatuh_tempo,
                a.i_bagian,
                e.e_bagian_name,
                c.i_bagian AS ibagian_reff,
                ca.id_document_reff,
                coalesce(c.i_document_new,c.i_document) AS i_referensi_do,
                to_char(c.d_document, 'dd-mm-yyyy') AS d_referensi,
                a.id_customer,
                i_customer,
                b.e_customer_name,                    
                e_city_name,e_customer_address,
                a.i_status,
                d.e_status_name,
                a.e_remark,
                b.n_customer_toplength,
                b.i_customer_npwp,
                coalesce(a.v_diskon,0) as v_diskon,
                coalesce(a.v_kotor,0) as v_kotor,
                coalesce(a.v_ppn,0) as v_ppn,
                coalesce(a.v_bersih,0) as v_bersih,
                coalesce(a.v_dpp_new, a.v_dpp) as v_dpp_new,
                a.v_dpp,
                f.e_jenis_spb,
                f.id as id_spb,
                f.n_ppn,
                f.id_jenis_barang_keluar,
                f.i_document as i_referensi_op,
                coalesce(a.v_meterai,0) as v_meterai,
                coalesce(a.v_meterai_sisa,0) as v_meterai_sisa,
                com.name,
                coalesce(com.v_meterai,0) as v_meterai_root,
                coalesce(com.v_meterai_limit,0) as v_meterai_limit,
                com.f_plus_meterai,
                com.logo,
                f1.i_sales,
                b.f_meterai
            FROM
                tm_nota_penjualan a
            INNER JOIN tm_nota_penjualan_item ab ON ab.id_document = a.id
            INNER JOIN tm_sj_item ca ON ca.id = ab.id_document_reff
            INNER JOIN tr_customer b ON a.id_customer = b.id AND a.id_company = b.id_company
            INNER JOIN tm_sj c ON ca.id_document = c.id AND a.id_company = c.id_company
            INNER JOIN tm_spb f ON f.id = c.id_document_reff
            INNER JOIN tr_salesman f1 ON f1.id = f.id_salesman
            INNER JOIN tr_status_document d ON d.i_status = a.i_status
            INNER JOIN tr_bagian e ON e.i_bagian = a.i_bagian AND a.id_company = e.id_company
            LEFT JOIN tr_city h ON h.id = b.id_city
            INNER JOIN public.company com ON com.id = a.id_company
            WHERE a.id = '$id'
        SQL;

        $sql = <<<SQL
            WITH CTE AS ($cte)
            SELECT i_document, d_document, i_customer, e_customer_name, e_city_name, e_customer_address, i_customer_npwp, name, logo, 
                d_jatuh_tempo,
                v_diskon, v_kotor, v_ppn, v_bersih, v_dpp, v_dpp_new, v_meterai, n_ppn,
                n_customer_toplength, i_sales,
                v_meterai, v_meterai_limit, f_plus_meterai, f_meterai,
                string_agg(i_referensi_do, ', ') i_referensi_do,
                string_agg(i_referensi_op, ', ') i_referensi_op 
            FROM CTE
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19, 20,21,22,23, 24
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function baca_detail_cetak($id)
    {
        return $this->db->query("
            SELECT
                a.*,
                b.*,
                c.i_product_base,
                c.e_product_basename,
                co.e_color_name,
                c.i_satuan_code,
                ss.e_remark AS e_size_remark
            FROM
                tm_nota_penjualan_item a
            JOIN tm_nota_penjualan b on b.id = a.id_document
            JOIN tr_product_base c on a.id_product = c.id
            JOIN tr_satuan s on s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
            JOIN tr_color co on c.i_color = co.i_color AND c.id_company = co.id_company
            LEFT JOIN tr_size ss ON ss.id = c.id_size
            where b.id = '$id' AND a.n_quantity > 0   
        ", FALSE);
    }

    public function baca_detail_cetak_grouped($id, $d_document)
    {
        $excluded_ids = [78288, 78289, 78395, 78422, 6811];
        if (formatYmd($d_document) < periode_perubahan_hitungan() && !in_array($id, $excluded_ids)) {
            $sql = <<<SQL
                SELECT
                    c.i_product_base,
                    c.e_product_basename,
                    c.i_satuan_code,
                    a.v_price,
                    SUM(a.n_quantity) AS n_quantity,
                    SUM(a.v_total) AS v_total
                FROM
                    tm_nota_penjualan_item a
                JOIN tm_nota_penjualan b on b.id = a.id_document
                JOIN tr_product_base c on a.id_product = c.id
                JOIN tr_satuan s on s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
                where b.id = '$id' AND a.n_quantity > 0   
                GROUP BY 1,2,3,4
            SQL;
        } else {
            $sql = <<<SQL
                SELECT i_product_base, e_product_basename, i_satuan_code, v_price, n_quantity, v_gross AS v_total FROM f_perhitungan_nota_item(0, '$id') ORDER BY 1
            SQL;
        }
        return $this->db->query($sql, FALSE);
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/
    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_nota_penjualan');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  GET ID DOKUMEN  ----------*/
    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_nota_penjualan');
        return $this->db->get()->row()->id + 1;
    }

    public function running_number_new($ddocument, $id_area)
    {
        $tahun = format_Y($ddocument);
        $thbl = format_ym($ddocument);
        $kode_area = $this->db->query("SELECT i_area FROM tr_area WHERE id = '$id_area'")->row()->i_area;
        $kode = 'FP';
        $query = $this->db->query(
            "SELECT max(right(i_document_new, 5))
            FROM tm_nota_penjualan
            WHERE 
                i_status <> '5'
                AND id_company = $this->company
                AND to_char (d_document, 'yyyy') = '$tahun'
                AND id_area = '$id_area' "
        );
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 5) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $kode_area . $number;
            return $number;
        } else {
            $number = "00001";
            $nomer  = $kode . "-" . $thbl . "-" . $kode_area . $number;
            return $nomer;
        }
    }

    public function insertheader($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih, $id_area, $id_salesman)
    {
        // otomatis generate i_faktur_komersial        
        $i_faktur_komersial = $this->generate_faktur_komersial($this->company, format_Y($ddocument));
        $idocument = $this->runningnumber(format_ym($ddocument), format_Y($ddocument), $ibagian);
        $runnimg_number_new = (get_flag_number() == 't') ? $this->running_number_new($ddocument, $id_area) : null;

        $data = array(
            'id'                    => $id,
            'id_company'            => $this->company,
            'i_document'            => $idocument,
            'i_document_new'        => $runnimg_number_new,
            'd_document'            => $ddocument,
            'i_bagian'              => $ibagian,
            'id_customer'           => $id_customer,
            'e_customer_name'       => $e_customer_name,
            'd_terima_faktur'       => $dreceivefaktur,
            'n_customer_toplength'  => $n_customer_toplength,
            'd_jatuh_tempo'         => $djatuhtempo,
            'i_pajak'               => $ipajak,
            'd_pajak'               => $dpajak,
            /* 'v_kotor'               => $vkotor,
            'v_diskon'              => $vdiskon,
            'v_dpp'                 => $vdpp,
            'v_ppn'                 => $vppn,
            'v_bersih'              => $vbersih,
            'v_sisa'                => $vbersih, */
            'e_remark'              => $eremark,
            'd_entry'               => current_datetime(),
            'i_faktur_komersial'    => $i_faktur_komersial,
            'id_area'               => $id_area,
            'id_salesman'           => $id_salesman
        );
        $this->db->insert('tm_nota_penjualan', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/
    public function insertdetail($id, $id_document, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark)
    {
        $data = array(
            'id_company'        => $this->company,
            'id_document'       => $id,
            'id_document_reff'  => $id_document,
            'id_product'        => $idproduct,
            'n_quantity'        => $nquantity,
            'v_price'           => $vprice,
            'n_diskon1'         => $ndiskon1,
            'n_diskon2'         => $ndiskon2,
            'n_diskon3'         => $ndiskon3,
            /* 'v_diskon1'         => $vdiskon1,
            'v_diskon2'         => $vdiskon2,
            'v_diskon3'         => $vdiskon3, */
            'v_diskon_tambahan' => $vdiskonplus,
            /* 'v_diskon_total'    => $vtotaldiskon, */
            /* 'v_total'           => $vtotal, */
            'e_remark'          => $eremark,
        );
        $this->db->insert('tm_nota_penjualan_item', $data);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/
    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_nota_penjualan');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian <>', $ibagianold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function updateheader($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih)
    {

        $data = array(
            'i_document'            => $idocument,
            'd_document'            => $ddocument,
            'i_bagian'              => $ibagian,
            'id_customer'           => $id_customer,
            'e_customer_name'       => $e_customer_name,
            'd_terima_faktur'       => $dreceivefaktur,
            'n_customer_toplength'  => $n_customer_toplength,
            'd_jatuh_tempo'         => $djatuhtempo,
            'i_pajak'               => $ipajak,
            'd_pajak'               => $dpajak,
            /* 'v_kotor'               => $vkotor,
            'v_diskon'              => $vdiskon,
            'v_dpp'                 => $vdpp,
            'v_ppn'                 => $vppn,
            'v_bersih'              => $vbersih,
            'v_sisa'                => $vbersih, */
            'e_remark'              => $eremark,
            'd_update'              => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data);
    }

    public function updateheader_meterai($id)
    {
        // get updated data, harus dijalankan setelah transaction commit
        $sql = "SELECT * FROM tm_nota_penjualan WHERE id=$id";
        $header = $this->db->query($sql)->row();

        // tentukan nilai meterai dari 3 kondisi
        $is_company_meterai = $this->get_company()->f_plus_meterai;

        $company_meterai_limit = $this->get_company()->v_meterai_limit;
        $is_over_limit = ((float) $header->v_kotor > (float) $company_meterai_limit) ? TRUE : FALSE;

        $is_customer_meterai = $this->get_customer_by_id($header->id_customer)->f_meterai;

        if ($is_company_meterai == 't' and $is_over_limit and $is_customer_meterai == 't') {
            $v_meterai = $header->v_meterai;

            // update data
            // $sql = "UPDATE tm_nota_penjualan SET v_meterai = $v_meterai, v_meterai_sisa = v_meterai WHERE id = $id";
            // $this->db->query($sql);

            /** dilakukan di trigger database */
        }
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/
    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_nota_penjualan_item');
    }

    /* ----------------------- GET NAMA STATUS ----------------*/
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {

        /* if ($istatus == '6') {
            $this->db->query("update tm_sj set f_nota_created = 't' where id in (select id_document_reff from tm_nota_penjualan_item where id_document = '$id')", false);

            $this->db->query("update tm_sj_item set n_quantity_sisa = 0 where id_document in (select distinct(id_document_reff) from tm_nota_penjualan_item where id_document = '$id')", false);
        }

        if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data); */
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query(
                "SELECT b.i_menu , to_char(a.d_document,'yyyy') as tahun, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                FROM tm_nota_penjualan a
				INNER JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2,3
            ",
                FALSE
            )->row();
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
                $this->db->query("DELETE from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $this->db->query(
                        "UPDATE tm_sj SET f_nota_created = 't' WHERE id IN (
                            SELECT DISTINCT id_document FROM tm_sj_item WHERE id IN (
                                SELECT id_document_reff FROM tm_nota_penjualan_item WHERE id_document = '$id'
                            )
                        )",
                        false
                    );
                    $this->db->query(
                        "UPDATE tm_sj_item SET n_quantity_sisa = 0 WHERE id in (
                            SELECT id_document_reff FROM tm_nota_penjualan_item WHERE id_document = '$id'
                        )",
                        false
                    );

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => $now,
                        /* 'i_faktur_komersial' => $i_faktur_komersial */
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_nota_penjualan');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data);
    }

    public function get_ppn($date)
    {
        return $this->db->query("SELECT n_tax FROM public.tr_tax_amount WHERE f_active = 't' AND '$date' BETWEEN d_start AND d_finish")->row()->n_tax;
    }

    public function generate_faktur_komersial($id_company = null, $tahun = null)
    {
        /** result format FK-2402-04857, FK-2403-05394 */
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $prefix = 'FK';
        $year = ($tahun == null) ? date('Y') : $tahun;
        $sequence = 1;

        $sql = <<<SQL
            SELECT COALESCE (
                    MAX(SPLIT_PART(i_faktur_komersial, '-', 3)::INT)
                , 0)::INT  
                AS max
            FROM tm_nota_penjualan a
            WHERE id_company = '$id_company'
            AND to_char(d_document, 'YYYY') = '$year'
            AND i_status = '6'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        if ($max != null) {
            $sequence = $max + 1;
        }

        $periode = date('ym');
        $sequence = sprintf('%06d', $sequence);

        return "$prefix-$periode-$sequence";
    }

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_nota_penjualan SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id");
    }

    public function get_company()
    {
        $sql = "SELECT * FROM public.company WHERE id='" . $this->id_company . "'";
        return $this->db->query($sql)->row();
    }

    public function get_customer_by_id($id)
    {
        $sql = "SELECT * FROM tr_customer WHERE id=$id";
        return $this->db->query($sql)->row();
    }

    public function get_list_supplier_group($id_company=null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_supplier_group, e_supplier_group_name FROM tr_supplier_group WHERE f_status_cari = 't' AND id_company = $id_company";
        return $this->db->query($sql);    
    }

    public function get_current_tax($date)
    {
        $sql = "SELECT * FROM tr_tax_amount WHERE '$date' BETWEEN d_start AND d_finish";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) { 
            return $query->row();
        }
        return null;
    }

}
/* End of file Mmaster.php */