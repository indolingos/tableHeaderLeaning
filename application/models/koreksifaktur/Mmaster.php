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

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND d_document BETWEEN '$dfrom' AND '$dto' 
                        AND a.i_status NOT IN ('5','9')";
        } else {
            $and   = "";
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
                0 AS NO,
                a.id,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_customer,
                b.e_customer_name,
                a.v_bersih,
                a.v_sisa,
                a.e_remark,
                a.i_koreksi_status,
                l.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                a.n_print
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
                (a.i_koreksi_status IS NOT NULL OR a.i_koreksi_status::int = 0)
                AND a.id_company = $this->company 
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company) 
                $and
            ORDER BY
                a.id DESC
        ",
            FALSE
        );

        $datatables->edit('i_koreksi_status', function ($data) {

            $i_status = $data['i_koreksi_status'];
            switch ($i_status) {
                case '0': {
                        $text = 'Wait Approval';
                        $label_color = 'primary';
                        break;
                    }

                case '1': {
                        $text = 'Koreksi';
                        $label_color = 'info';
                        break;
                    }

                default:
                    $text = 'Terkoreksi';
                    $label_color = 'success';
                    break;
            }

            return '<span class="label label-' . $label_color . ' label-rouded">' . $text . '</span>';
        });

        $datatables->edit('v_bersih', function ($data) {
            $data = "Rp. " . number_format($data['v_bersih']);
            return $data;
        });

        $datatables->edit('v_sisa', function ($data) {
            $data = "Rp. " . number_format($data['v_sisa']);
            return $data;
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_koreksi_status'];
            $id_customer = $data['id_customer'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $n_print = $data['n_print'];
            $i_koreksi_status = $data['i_koreksi_status'];
            $id_closing = $data['id_closing'];
            $data     = '';

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }

                // if (check_role($i_menu, 7) && ($i_status == '2')) {
                //     $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                // }

                // if (check_role($i_menu, 5)  && ($i_status == '6')) {
                //     $btn_cetak = "<a href=\"#\" title='Cetak Nota' onclick='cetak(\"$id\",\"y\",\"$id_customer\",); return false;'><i class='ti-printer mr-3 text-warning fa-lg'></i></a>";
                //     if ($n_print >= 1) {
                //         // $btn_cetak = "<a href=\"javascript:void(0)\" title='Sudah Cetak ".$n_print."x' class=\"disabled\"><i class='ti-printer mr-3 fa-lg' style='color: #999 !important'></i></a>";
                //         $btn_cetak = '';
                //     }
                //     $data .= $btn_cetak;
                // }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    // $data .= "<a href=\"#\" title='Batal Koreksi' onclick='batal_koreksi(\"$id\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                    $data .= "<a href=\"#\" title='Batal Faktur' onclick='batal_faktur(\"$id\",9); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }

                // approval edit
                if (check_role($i_menu, 7) & $i_koreksi_status == '0') {
                    $data .= "<a href=\"#\" title='Approve' onclick='approve_edit(\"$id\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                }

                // done edit
                if ($i_koreksi_status == '2') {
                    $data = "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_level');
        $datatables->hide('id_customer');
        $datatables->hide('e_level_name');
        $datatables->hide('n_print');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function get_referensi_faktur($id_company)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT 0 AS NO, 
                a.id,
                a.d_document,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                b.e_customer_name,
                a.v_bersih,
                a.e_remark,
                k.id_closing
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer b ON b.id = a.id_customer
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.id_company = '$id_company'
                AND a.i_status = '6'
                AND a.v_bersih = a.v_sisa
                AND (a.i_koreksi_status IS NULL OR COALESCE(a.i_koreksi_status::INT, 0) = 0)
        SQL;
        $datatables->query($sql);

        $datatables->edit('v_bersih', function ($data) {
            return number_format($data['v_bersih'], 2, ".", ",");
        });

        $datatables->add('action', function ($data) {
            $id = $data['id'];
            $id_closing = $data['id_closing'];
            $data = '';
            if ($id_closing == null) {
                $data .= "
                    <label class=\"custom-control custom-checkbox\">
                    <input type=\"checkbox\" id=\"chk$id\" name=\"chk[]" . $id . "\" class=\"custom-control-input\" data-value=\"$id\">
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>";
            }

            // <input type=\"checkbox\" id=\"chk$id\" name=\"chk[]" . $id . "\" class=\"custom-control-input\" data-value=\"$id\">
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_closing');
        // $datatables->hide('i');
        // $datatables->hide('jml');
        // $datatables->hide('id_customer');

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
                AND to_char (d_document, 'yyyy') >= '$tahun'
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
        $and   = " where id IN (" . $id_sj . ") and id_customer = '$id_customer' ";


        $this->db->select(" 
        id_customer, n_ppn, to_char(tgl, 'dd-mm-yyyy') as tgl, to_char(tgl, 'yyyymm') as periode, to_char(tgl, 'yyyy') as tahun, c.e_customer_name,  c.n_customer_toplength, c.f_pkp,
        x.v_kotor, x.v_diskon, x.v_ppn, x.v_dpp, x.v_bersih  from (
           select id_customer, n_ppn, max(d_document) as tgl, sum(v_kotor) as v_kotor, sum(v_diskon) as v_diskon , sum(v_ppn) as v_ppn, sum(v_dpp) as v_dpp, sum(v_bersih) as v_bersih from tm_sj $and group by id_customer, n_ppn
        ) as x 
        inner join tr_customer c on (x.id_customer = c.id) 
    ", FALSE);
        return $this->db->get();
    }


    function get_item2($idsj)
    {
        $where   = " AND id_document IN (" . $idsj . ")";
        $this->db->select(" 
        a.id,a.id_document, coalesce(b.i_document_new, b.i_document) AS i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, c.i_product_base, 
        c.e_product_basename,a.n_quantity, a.v_price, a.n_diskon1, a.v_diskon1, a.n_diskon2, a.v_diskon2,  a.n_diskon3, 
        a.v_diskon3,a.v_diskon_tambahan, a.v_diskon_total, a.v_total, a.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a 
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tr_product_base c on (a.id_product = c.id and a.id_company = c.id_company)
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        WHERE a.n_quantity > 0 $where order by b.id , c.e_product_basename 
      ", FALSE);
        return $this->db->get();
    }

    function get_head_edit($id)
    {
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select(" 
            a.id_company, a.id, coalesce(a.i_document_new, a.i_document) AS i_document, to_char(a.d_document, 'dd-mm-yyyy') as d_document, to_char(a.d_terima_faktur, 'dd-mm-yyyy') as d_terima_faktur, 
            a.n_customer_toplength, b.f_pkp, to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') as d_jatuh_tempo, a.i_pajak,  to_char(a.d_pajak, 'dd-mm-yyyy') as d_pajak,
            a.i_bagian, a.id_customer, a.e_customer_name, a.v_kotor, a.v_diskon, a.n_ppn, a.v_ppn, a.v_dpp, a.v_bersih, a.e_remark, a.i_status, c.e_bagian_name, coalesce(a.v_meterai,0) as v_meterai, coalesce(com.v_meterai_limit,0) as v_meterai_limit, com.f_plus_meterai,
            a.d_koreksi, a.e_koreksi_alasan
            from tm_nota_penjualan a
            inner join tr_customer b on (a.id_customer = b.id) 
            inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
            inner join public.company com ON (com.id = a.id_company)
            where a.id = '$id'
      ", FALSE);
        return $this->db->get();
    }

    function get_item_edit($id_nota)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select(" 
        a.id id_document_refferensi, a.id_document, coalesce(b.i_document_new, b.i_document) AS i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, coalesce(c.i_product_base, c2.i_material) as i_product_base, coalesce(c.e_product_basename,c2.e_material_name) as e_product_basename, a.n_quantity_sisa as n_quantity_sj, d.n_quantity,
        d.v_price, d.n_diskon1, d.v_diskon1, d.n_diskon2, d.v_diskon2,  d.n_diskon3, d.v_diskon3,
        d.v_diskon_tambahan, d.v_diskon_total, d.v_total, d.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a 
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tm_nota_penjualan_item d on (d.id_document_reff = a.id)
        left join tr_product_base c on (a.id_product = c.id and a.e_table_name = 'tr_product_base')
        left join tr_material c2 on (a.id_product = c2.id and a.e_table_name = 'tr_material')
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        where d.id_document = '$id_nota' and d.id_company = '$idcompany'
        order by b.id , coalesce(c.e_product_basename,c2.e_material_name)
      ", FALSE);
        return $this->db->get();
    }

    public function baca_header($id, $id_customer)
    {
        return $this->db->query("SELECT DISTINCT
                a.id,
                a.id_company,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                to_char(a.d_terima_faktur, 'dd-mm-yyyy') AS d_terima_faktur,
                to_char(a.d_jatuh_tempo, 'dd-mm-yyyy') AS d_jatuh_tempo,
                a.i_bagian,
                e.e_bagian_name,
                c.i_bagian AS ibagian_reff,
                ca.id_document_reff,
                coalesce(c.i_document_new, c.i_document) AS i_referensi_do,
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

    public function baca_detail_cetak_grouped($id)
    {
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
            JOIN tr_color co on c.i_color = co.i_color AND c.id_company = co.id_company
            LEFT JOIN tr_size ss ON ss.id = c.id_size
            where b.id = '$id' AND a.n_quantity > 0   
            GROUP BY 1,2,3,4
        SQL;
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

    public function insertheader($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih)
    {
        // otomatis generate i_faktur_komersial
        $i_faktur_komersial = $this->generate_faktur_komersial($this->company);

        $data = array(
            'id'                    => $id,
            'id_company'            => $this->company,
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
            'd_entry'               => current_datetime(),
            'i_faktur_komersial' => $i_faktur_komersial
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

    public function updatedetail(
        $id,
        $id_document_reff,
        $id_product,
        $nquantity,
        $vprice,
        $ndiskon1,
        $ndiskon2,
        $ndiskon3,
        $vdiskon1,
        $vdiskon2,
        $vdiskon3,
        $vdiskonplus,
        $vtotaldiskon,
        $vtotal,
        $eremark
    ) {
        $sql = <<<SQL
            UPDATE tm_nota_penjualan_item SET 
                n_quantity = $nquantity,
                v_price = $vprice,
                n_diskon1 = $ndiskon1,
                n_diskon2 = $ndiskon2,
                n_diskon3 = $ndiskon3,
                v_diskon_tambahan = $vdiskonplus,
                e_remark = '$eremark',
                f_koreksi = CASE WHEN (
                                n_quantity <> $nquantity OR
                                v_price <> $vprice OR
                                n_diskon1 <> $ndiskon1 OR
                                n_diskon2 <> $ndiskon2 OR
                                n_diskon3 <> $ndiskon3 OR
                                v_diskon_tambahan <> $vdiskonplus
                            ) THEN TRUE
                            ELSE FALSE
                            END
            WHERE id_document = $id AND id_product = $id_product AND id_document_reff = $id_document_reff
        SQL;

        $this->db->query($sql);

        // tidak bisa update returning, maka query manual untuk ambil last status f_koreksi
        $sql = "SELECT * FROM tm_nota_penjualan_item WHERE id_document = $id AND id_product = $id_product";
        $query = $this->db->query($sql);
        $f_koreksi = $query->row()->f_koreksi;

        if ($f_koreksi == 'f') {
            return;
        }

        // update harga saja di tm_sj_item, sisanya by trigger postgres
        $sql = <<<SQL
            UPDATE tm_sj_item SET 
                n_quantity = $nquantity,
                v_price = $vprice,
                n_diskon1 = $ndiskon1,
                n_diskon2 = $ndiskon2,
                n_diskon3 = $ndiskon3,
                v_diskon_tambahan = $vdiskonplus
            WHERE id = $id_document_reff
        SQL;
        $this->db->query($sql);

        $sql = <<<SQL
            SELECT b.id as id_sj, a.id_document_reff, b.f_jasa FROM tm_sj_item a
            INNER JOIN tm_sj b on b.id = a.id_document
            WHERE a.id = $id_document_reff
        SQL;
        $query = $this->db->query($sql)->row();
        $id_spb = $query->id_document_reff; // document reff SPB
        $f_jasa = $query->f_jasa;
        $id_sj = $query->id_sj;

        // update harga saja di tm_spb_item, sisanya by trigger postgres
        if ($f_jasa == 'f') {
            $sql = <<<SQL
                UPDATE tm_spb_item SET
                    n_quantity = $nquantity,    
                    n_deliver = $nquantity,    
                    n_quantity_sisa = 0,    
                    v_price = $vprice,
                    n_diskon1 = $ndiskon1,
                    n_diskon2 = $ndiskon2,
                    n_diskon3 = $ndiskon3,
                    v_diskon_tambahan = $vdiskonplus
                WHERE id_document = $id_spb AND id_product = $id_product
            SQL;
            $this->db->query($sql);
        } else {
            $sql = <<<SQL
                UPDATE tm_stb_masuk_makloon_jasa_item a SET
                    n_quantity = $nquantity
                FROM (
                    select a.id, b.id_document_generated, b.e_table_name_generated, a.id_product 
                    from tm_stb_masuk_makloon_jasa_item a
                    inner join tm_stb_masuk_makloon_jasa b on b.id = a.id_document
                    where b.id_document_generated = $id_sj
                    and b.e_table_name_generated = 'tm_sj'
                    and a.id_product = $id_product
                ) x
                WHERE x.id = a.id
            SQL;
            $this->db->query($sql);


            $sql = <<<SQL
                UPDATE tm_stb_keluar_makloon_jasa_item a SET
                    n_quantity = $nquantity
                FROM (
                    select a.id, b.id_document_generated, b.e_table_name_generated, a.id_product 
                    from tm_stb_keluar_makloon_jasa_item a
                    inner join tm_stb_keluar_makloon_jasa b on b.id = a.id_document
                    where b.id_document_generated = $id_sj
                    and b.e_table_name_generated = 'tm_sj'
                    and a.id_product = $id_product
                ) x
                WHERE x.id = a.id
            SQL;
            $this->db->query($sql);
        }

        // $data = array(
        //     'id_company'        => $this->company,
        //     'id_document'       => $id,
        //     'id_document_reff'  => $id_document_reff,
        //     'id_product'        => $id_product,
        //     'n_quantity'        => $nquantity,
        //     'v_price'           => $vprice,
        //     'n_diskon1'         => $ndiskon1,
        //     'n_diskon2'         => $ndiskon2,
        //     'n_diskon3'         => $ndiskon3,
        //     'v_diskon_tambahan' => $vdiskonplus,
        //     'e_remark'          => $eremark,
        // );

        // $this->db->where('id_document', $id);
        // $this->db->where('id_product', $id_product);
        // $this->db->update('tm_nota_penjualan_item', $data);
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

    public function updateheader_koreksi($id, $idocument, $ddocument, $ibagian, $id_customer, $e_customer_name, $f_pkp, $n_customer_toplength, $dreceivefaktur, $ipajak, $dpajak, $djatuhtempo, $eremark, $vkotor, $vdiskon, $vdpp, $vppn, $vbersih, $e_koreksi_alasan)
    {
        /** default date */
        if ($dreceivefaktur == '') {
            $dreceivefaktur = date('1970-01-01');
        }

        if ($djatuhtempo == '') {
            $djatuhtempo = date('1970-01-01');
        }

        $data = array(
            /*'i_document'            => $idocument,
            'd_document'            => $ddocument,
            'i_bagian'              => $ibagian,
            'id_customer'           => $id_customer,
            'e_customer_name'       => $e_customer_name,
            'd_terima_faktur'       => $dreceivefaktur,
            'n_customer_toplength'  => $n_customer_toplength,
            'd_jatuh_tempo'         => $djatuhtempo,
            'i_pajak'               => $ipajak,
            'd_pajak'               => $dpajak,
            'v_kotor'               => $vkotor,
            'v_diskon'              => $vdiskon,
            'v_dpp'                 => $vdpp,
            'v_ppn'                 => $vppn,
            'v_bersih'              => $vbersih,
            'v_sisa'                => $vbersih, */
            'e_remark'              => $eremark,
            'e_koreksi_alasan' => $e_koreksi_alasan,
            'd_koreksi' => current_datetime(),
            'i_koreksi_status' => '2',
            'f_printed' => 'f'
        );
        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data);

        /* Buka cetak SJ */
        $sql = <<<SQL
            UPDATE tm_sj a SET f_printed = 'f'
            FROM (
                SELECT c.id 
                FROM tm_nota_penjualan_item a
                INNER JOIN tm_sj_item b ON b.id = a.id_document_reff 
                INNER JOIN tm_sj c ON c.id = b.id_document 
                WHERE a.id_document = $id
                GROUP BY 1
            ) b 
            WHERE b.id = a.id
        SQL;
        $this->db->query($sql);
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
                "SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                FROM tm_nota_penjualan a
				INNER JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2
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
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sj');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }

        $this->db->where('id', $id);
        $this->db->update('tm_nota_penjualan', $data);
    }

    public function checkNota($id)
    {

        $sql = "
            select a.id as id_nota, string_agg(b.sumber || ' : ' || b.dokumen, ' | ') as i_alokasi from tm_nota_penjualan a
            inner join (
                select id_nota, sumber, string_agg(i_alokasi_id::text, ', ' order by i_alokasi_id) as dokumen from (
                    select
                        'Alokasi Piutang' as sumber,
                        b.i_alokasi_id,
                        a.id_nota
                    from tm_alokasi_piutang_item a
                    inner join tm_alokasi_piutang b on a.i_alokasi = b.i_alokasi
                    where b.i_status not in ('4','5','9')
                    and a.id_nota = $id
                    union all
                    select
                        'Alokasi Kas' as sumber,
                        b.i_alokasi_id,
                        a.id_nota
                    from tm_alokasi_kas_item a
                    inner join tm_alokasi_kas b on a.i_alokasi = b.i_alokasi
                    where b.i_status not in ('4','5','9')
                    and a.id_nota = $id
                    union all
                    select
                        'Alokasi Credit Note' as sumber,
                        b.i_document as i_alokasi_id,
                        a.id_referensi_nota as id_nota
                    from tm_alokasi_kn_item a
                    inner join tm_alokasi_kn b on a.id_document = b.id
                    where b.i_status not in ('4','5','9')
                    and a.id_referensi_nota = $id
                    union all
                    select
                        'Kontrabon' as sumber,
                        b.i_dt_id as i_alokasi_id,
                        a.i_nota as id_nota
                    from tm_dt_item a
                    inner join tm_dt b on a.i_dt = b.i_dt
                    where b.i_status not in ('4','5','9') and b.f_kontrabon = 't'
                    and a.i_nota = $id
                ) x
                group by 1,2
            ) b on a.id = b.id_nota
            where a.id = $id
            group by 1
            order by 1
        ";

        return $this->db->query($sql);
    }

    public function changestatus_koreksi($id, $istatus)
    {
        // batal faktur sampai ke SJ dan SPB
        if ($istatus == '9') {
            // batal nota
            $sql = "UPDATE tm_nota_penjualan SET i_status = '9' WHERE id = $id";
            $this->db->query($sql);

            // batal SJ
            $sql = <<<SQL
                UPDATE tm_sj a SET i_status = '9'
                FROM (
                    SELECT c.id 
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_sj_item b ON b.id = a.id_document_reff 
                    INNER JOIN tm_sj c ON c.id = b.id_document 
                    WHERE a.id_document = $id
                    GROUP BY 1
                ) b 
                WHERE b.id = a.id
            SQL;
            $this->db->query($sql);

            // batal SPB
            $sql = <<<SQL
                UPDATE tm_spb a SET i_status = '9'
                FROM (
                    SELECT d.id 
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_sj_item b ON b.id = a.id_document_reff 
                    INNER JOIN tm_sj c ON c.id = b.id_document AND c.f_jasa = 'f'
                    INNER JOIN tm_spb d ON d.id = c.id_document_reff 
                    WHERE a.id_document = $id
                    GROUP BY 1
                ) b
                WHERE b.id = a.id
            SQL;
            $this->db->query($sql);

            // Batal STB Masuk Jika Jasa
            $sql = <<<SQL
                UPDATE tm_stb_masuk_makloon_jasa a SET i_status = '9'
                FROM (
                    SELECT d.id 
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_sj_item b ON b.id = a.id_document_reff 
                    INNER JOIN tm_sj c ON c.id = b.id_document AND c.f_jasa = 't'
                    INNER JOIN tm_stb_masuk_makloon_jasa d ON d.id_document_generated = c.id AND d.e_table_name_generated = 'tm_sj' 
                    WHERE a.id_document = $id
                    GROUP BY 1
                ) b
                WHERE b.id = a.id
            SQL;
            $this->db->query($sql);

            // Batal STB Keluar Jika Jasa
            $sql = <<<SQL
                UPDATE tm_stb_keluar_makloon_jasa a SET i_status = '9'
                FROM (
                    SELECT d.id 
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_sj_item b ON b.id = a.id_document_reff 
                    INNER JOIN tm_sj c ON c.id = b.id_document AND c.f_jasa = 't'
                    INNER JOIN tm_stb_keluar_makloon_jasa d ON d.id_document_generated = c.id AND d.e_table_name_generated = 'tm_sj' 
                    WHERE a.id_document = $id
                    GROUP BY 1
                ) b
                WHERE b.id = a.id
            SQL;
            $this->db->query($sql);

            return true;
        }

        // jika batch id
        if (is_array($id)) {
            foreach ($id as $_id) {
                $query = $this->get_nomor_pajak($_id);
                if ($query->row()->i_pajak != null) {
                    $istatus = 0;
                }

                $data = array(
                    'i_koreksi_status'  => $istatus,
                );

                $this->db->where_in('id', $_id);
                $this->db->update('tm_nota_penjualan', $data);
            }
        } else {
            // jika sudah ada nomor pajak maka status = 0 wait approval
            $query = $this->get_nomor_pajak($id);
            if ($query->row()->i_pajak != null) {
                $istatus = 0;
            }

            $data = array(
                'i_koreksi_status'  => $istatus,
            );

            $this->db->where_in('id', $id);
            $this->db->update('tm_nota_penjualan', $data);
        }
    }

    public function approve_edit($id)
    {
        $data = array(
            'i_koreksi_status'  => '1',
        );

        $this->db->where_in('id', $id);
        $this->db->update('tm_nota_penjualan', $data);
    }

    public function get_nomor_pajak($id)
    {
        $sql = "SELECT i_pajak FROM tm_nota_penjualan WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_ppn($date)
    {
        return $this->db->query("SELECT n_tax FROM public.tr_tax_amount WHERE f_active = 't' AND '$date' BETWEEN d_start AND d_finish")->row()->n_tax;
    }

    public function generate_faktur_komersial($id_company = null)
    {
        /** result format FK-2402-04857, FK-2403-05394 */
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $prefix = 'FK';
        $year = date('Y');
        $sequence = 1;

        $sql = <<<SQL
            SELECT COALESCE (
                    MAX(SPLIT_PART(i_faktur_komersial, '-', 3)::INT)
                , 0)::INT  
                AS max
            FROM tm_nota_penjualan a
            WHERE id_company = '$id_company'
            AND to_char(d_document, 'YYYY') = '$year'
            AND i_status <> '5'
        SQL;

        $query = $this->db->query($sql);
        $max = $query->row()->max;
        if ($max != null) {
            $sequence = $max + 1;
        }

        $periode = date('ym');
        $sequence = sprintf('%05d', $sequence);

        return "$prefix-$periode-$sequence";
    }

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_nota_penjualan SET n_print = n_print + 1 WHERE id = $id");
    }

    public function product($id_customer, $q)
    {
        return $this->db->query("SELECT DISTINCT
                a.id,
                i_product_base,
                e_product_basename || ' - '|| e_color_name || ' ' || s.e_remark AS e_product_basename
            FROM
                tr_product_base a
            INNER JOIN tr_harga_jualbrgjd b ON (
                a.id = id_product_base  AND a.id_company = b.id_company 
                    AND id_jenis_barang_keluar = '1'
                    AND id_harga_kode = (
                        SELECT id_harga_kode FROM tr_customer WHERE id = '$id_customer'
                    )
                )
            INNER JOIN tr_color c ON
                (c.id_company = a.id_company AND a.i_color = c.i_color)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$q%' 
                OR e_product_basename ILIKE '%$q%')
                AND a.id_company = $this->company
            ORDER BY
                i_product_base
        ", FALSE);
    }

    public function getproduct($idproduct, $ddocument, $idcustomer, $id_jenis_barang_keluar = 1)
    {
        $dberlaku = date('Y-m-d', strtotime($ddocument));
        $dakhir = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        $periode = date('Ym', strtotime($ddocument));

        return $this->db->query("
            SELECT
                x.*,
                CASE
                    WHEN e.id IS NOT NULL THEN COALESCE(d.n_quantity_fc, 0)
                    ELSE 9999
                END AS fc
            FROM
                (
                SELECT
                    a.id_company,
                    a.id AS id_product,
                    a.i_product_base,
                    a.e_product_basename,
                    b.v_price,
                    b.d_berlaku,
                    CASE
                        WHEN d_akhir ISNULL THEN '$dakhir'
                        ELSE d_akhir
                    END AS d_akhir,
                    $idcustomer AS id_customer,
                    '$periode' AS periode
                FROM
                    tr_product_base a
                INNER JOIN tr_harga_jualbrgjd b ON
                    (a.id = id_product_base
                    AND a.id_company = b.id_company)
                WHERE
                    a.id_company = $this->company
                    AND a.id = '$idproduct'
                    AND id_harga_kode = (
                        SELECT id_harga_kode FROM tr_customer WHERE id = $idcustomer
                    )
                    AND id_jenis_barang_keluar = '$id_jenis_barang_keluar' ) AS x
            LEFT JOIN f_get_forecast_distributor($this->company,
                '$periode',$idcustomer) d ON
                (d.id_company = x.id_company
                AND d.periode = x.periode
                AND d.id_customer = x.id_customer
                AND d.id_product = x.id_product)
            LEFT JOIN tr_customer_transfer e ON
                (x.id_company = e.id_company
                AND x.id_customer = e.id_customer)
            WHERE
                x.d_berlaku <= '$dberlaku'
                AND x.d_akhir >= '$dberlaku'
            ", FALSE);
    }

    public function get_all_referensi_sj($id, $asArray = false)
    {
        $sql = "SELECT id_document_reff FROM tm_nota_penjualan_item WHERE id_document = $id";

        $query = $this->db->query($sql);

        if ($asArray) {
            $arr = [];
            foreach ($query->result() as $row) {
                $arr[] = $row->id_document_reff;
            }

            return $arr;
        }


        return $query;
    }

    public function delete_sj_item($id)
    {
        $sql = "DELETE FROM tm_sj_item WHERE id = $id";

        return $this->db->query($sql);
    }

    public function update_sj_item($id)
    {
        $sql = "UPDATE tm_sj_item set n_quantity = 0, n_quantity_sisa = 0 WHERE id = $id";

        return $this->db->query($sql);
    }

    public function get_item_sj($id)
    {
        $sql = "SELECT a.*, b.f_jasa FROM tm_sj_item a INNER JOIN tm_sj b on b.id = a.id_document WHERE a.id = $id";

        return $this->db->query($sql);
    }

    public function delete_spb_item($id, $id_product)
    {
        $sql = "DELETE FROM tm_spb_item WHERE id_document = $id AND id_product = $id_product";

        return $this->db->query($sql);
    }

    public function update_spb_item($id, $id_product)
    {
        $sql = "UPDATE tm_spb_item set n_quantity = 0, n_quantity_sisa = 0, n_deliver = 0 WHERE id_document = $id AND id_product = $id_product";

        return $this->db->query($sql);
    }

    public function update_stb_masuk_item($id, $id_product)
    {
        $sql = "UPDATE tm_stb_masuk_makloon_jasa_item set n_quantity = 0, n_quantity_sisa = 0 FROM (
            SELECT b.id_document_generated, a.id_product, a.e_table_name
            FROM tm_stb_masuk_makloon_jasa_item a
            JOIN tm_stb_masuk_makloon_jasa b ON a.id_document = b.id
            WHERE b.id_document_generated = $id AND b.e_table_name_generated = 'tm_sj' AND a.id_product = $id_product
        ) AS x WHERE a.id_document_generated = x.id_document_generated AND a.id_product = x.id_product AND a.e_table_name = x.e_table_name";

        return $this->db->query($sql);
    }

    public function update_stb_keluar_item($id, $id_product)
    {
        $sql = "UPDATE tm_stb_keluar_makloon_jasa_item set n_quantity = 0, n_quantity_sisa = 0 FROM (
            SELECT b.id_document_generated, a.id_product, a.e_table_name
            FROM tm_stb_keluar_makloon_jasa_item a
            JOIN tm_stb_keluar_makloon_jasa b ON a.id_document = b.id
            WHERE b.id_document_generated = $id AND b.e_table_name_generated = 'tm_sj' AND a.id_product = $id_product
        ) AS x WHERE a.id_document_generated = x.id_document_generated AND a.id_product = x.id_product AND a.e_table_name = x.e_table_name";

        return $this->db->query($sql);
    }

    public function delete_nota_penjualan_item($id, $id_sj_item)
    {
        $sql = "DELETE FROM tm_nota_penjualan_item WHERE id_document = $id AND id_document_reff = $id_sj_item";

        return $this->db->query($sql);
    }

    public function update_nota_penjualan_item($id, $id_sj_item)
    {
        $sql = "UPDATE tm_nota_penjualan_item set n_quantity = 0 WHERE id_document = $id AND id_document_reff = $id_sj_item";

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
