<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }
        $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_bbm_retur a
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
        /* if ($this->departement=='1') {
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
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company) ";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT NO,id,i_document,d_document,e_customer_name,i_referensi,e_remark,e_status_name,label_color,i_status,i_level,e_level_name,id_closing,i_menu,folder,dfrom,dto FROM(
                SELECT
                    DISTINCT 0 AS NO,
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    b.e_customer_name,
                    f.i_document AS i_referensi,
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
                    '$dto' AS dto
                FROM
                    tm_bbm_retur a
                INNER JOIN tr_customer b ON
                    (a.id_customer = b.id)
                INNER JOIN tr_status_document d ON
                    (d.i_status = a.i_status)
                INNER JOIN tm_retur_penjualan f ON
                    (f.id = a.id_referensi
                    AND a.id_company = f.id_company)
                LEFT JOIN public.tr_menu_approve e on 
                    (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l on 
                    (e.i_level = l.i_level)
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
                ORDER BY a.id DESC
            ) a
            order by CASE WHEN a.i_status='2' THEN 0 ELSE 1 END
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
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye fa-lg mr-3 text-success'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box fa-lg mr-3 text-primary'></i></a>";
                }

                if (check_role($i_menu, 5)  && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Cetak SPB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-print fa-lg mr-3 text-warning'></i></a>";
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg mr-3 text-danger'></i></a>";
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
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				LEFT JOIN tr_type c on (a.i_type = c.i_type)
				LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' 
				ORDER BY 4, 1, 3 ASC NULLS LAST
        ", false);
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 3) AS kode
            FROM tm_bbm_retur
            WHERE 
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'BBM';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_bbm_retur
            WHERE 
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND substring(i_document, 1, 3) = '$kode'
                AND substring(i_document, 5, 2) = substring('$thbl',1,2)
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

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_bbm_retur');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI AREA  ----------*/

    public function area($cari)
    {
        return $this->db->query(
            "SELECT
                DISTINCT
                a.id,
                i_area,
                a.e_area
            FROM
                tr_area a
            INNER JOIN tr_customer aa ON
                (aa.id_area = a.id)
            INNER JOIN tm_nota_penjualan b ON
                (b.id_customer = aa.id
                AND aa.id_company = b.id_company)
            WHERE
                b.i_status = '6'
                AND $this->company = ANY(a.id_company)
                AND (i_area ILIKE '%$cari%'
                OR a.e_area ILIKE '%$cari%')
                AND a.f_status = 't'
            ORDER BY
                3
            ",
            FALSE
        );
    }

    /*----------  CARI PELANGGAN  ----------*/

    public function customer($cari, $iarea)
    {
        return $this->db->query("
            SELECT
                DISTINCT
                a.id,
                i_customer,
                a.e_customer_name
            FROM
                tr_customer a
            INNER JOIN tm_retur_penjualan b ON
                (b.id_customer = a.id
                AND a.id_company = b.id_company)
            WHERE
                b.i_status = '6'
                AND a.id_company = $this->company
                AND a.id_area = $iarea
                AND b.f_status_bbm = 'f'
                AND (i_customer ILIKE '%$cari%'
                OR a.e_customer_name ILIKE '%$cari%')
                AND a.f_status = 't'
            ORDER BY
                3
            ", FALSE);
    }

    /*----------  CARI SALES  ----------*/

    public function sales($cari, $iarea, $icustomer, $ddocument)
    {
        if ($ddocument != '') {
            $periode = formatYm($ddocument);
        } else {
            $periode = date('Ym');
        }
        return $this->db->query(
            "SELECT
                DISTINCT
                a.id,
                i_sales,
                a.e_sales
            FROM
                tr_salesman a
            INNER JOIN tr_customer_salesman b on
                (a.id = b.id_salesman and a.id_company = b.id_company)
            WHERE
                b.f_status = 't'
                AND a.id_company = $this->company
                AND b.id_area = $iarea
                AND b.id_customer = $icustomer
                AND b.e_periode = '$periode'
                AND (i_sales ILIKE '%$cari%'
                OR a.e_sales ILIKE '%$cari%')
                AND a.f_status = 't'
            ORDER BY
                3
            ",
            FALSE
        );
    }

    /*----------  CARI REFERENSI  ----------*/

    public function referensi($cari, $icustomer)
    {
        return $this->db->query("
            SELECT
                DISTINCT a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document
            FROM
                tm_retur_penjualan a,
                tm_retur_penjualan_item b
            WHERE
                a.id = b.id_document 
                AND a.id_company = b.id_company
                AND id_customer = '$icustomer'
                AND i_status = '6'
                AND a.f_status_bbm = 'f'
                AND b.n_quantity_sisa > 0
                AND (a.i_document ILIKE '%$cari%')
                AND a.id_company = '$this->company'
            ORDER BY
                3,
                2
            ", FALSE);
    }

    /*----------  GET DETAIL BARANG JADI REFERENSI  ----------*/

    public function getheadref($id)
    {
        return $this->db->query("
            SELECT
                to_char(d_document,'dd-mm-yyyy') AS d_document
            FROM
                tm_retur_penjualan
            WHERE
                id_company = '$this->company'
                AND id = '$id'
            ", FALSE);
    }

    /*----------  GET DETAIL BARANG JADI REFERENSI  ----------*/

    public function getdetailref($id)
    {
        return $this->db->query(
            "SELECT
                b.i_product_base AS i_product,
                b.e_product_basename||' ~ '||c.e_color_name AS e_product,
                a.*
            FROM
                tm_retur_penjualan_item a
            INNER JOIN tr_product_base b ON
                (b.id = a.id_product
                AND a.id_company = b.id_company)
            INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            WHERE
                a.id_company = '$this->company'
                AND a.n_quantity_sisa > 0
                AND id_document = '$id'
            ORDER BY
                id_document
            ",
            FALSE
        );
    }

    /*----------  CARI BARANG DINOTA  ----------*/

    public function product($cari, $id)
    {
        return $this->db->query(
            "SELECT
                b.id_product AS id,
                c.i_product_base AS i_product,
                c.e_product_basename||' ~ '||cc.e_color_name AS e_product
            FROM
                tm_retur_penjualan_item a
            INNER JOIN tm_nota_penjualan_item b ON
                (b.id_document = a.id_referensi
                AND a.id_referensi_detail = b.id
                AND b.id_product = a.id_product )
            INNER JOIN tr_product_base c ON
                (c.id = b.id_product
                AND b.id_company = c.id_company)            
            INNER JOIN tr_color cc ON (cc.i_color = c.i_color AND c.id_company = cc.id_company)
            WHERE
                a.id_document = '$id'
                AND (c.i_product_base ILIKE '%$cari%'
                OR c.e_product_basename ILIKE '%$cari%')
            ",
            FALSE
        );
    }

    /*----------  CARI BARANG DINOTA  ----------*/

    public function getproduct($idproduct, $id)
    {
        return $this->db->query("
            SELECT
                b.v_price
            FROM
                tm_retur_penjualan_item a
            INNER JOIN tm_nota_penjualan_item b ON
                (b.id_document = a.id_referensi
                AND a.id_referensi_detail = b.id
                AND b.id_product = a.id_product )
            INNER JOIN tr_product_base c ON
                (c.id = b.id_product
                AND b.id_company = c.id_company)
            WHERE
                a.id_document = '$id'
                AND b.id_product = '$idproduct'
            ", FALSE);
    }

    /*----------  RUNNING ID  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_bbm_retur');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $idocument, $ireferensi, $ddocument, $ibagian, $idarea, $idcustomer, $idsales, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp)
    {
        $data = array(
            'id'                => $id,
            'id_company'        => $this->company,
            'i_document'        => $idocument,
            'id_referensi'      => $ireferensi,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_area'       => $idarea,
            'id_customer'       => $idcustomer,
            'id_sales'       => $idsales,
            'e_customer_name'   => $this->db->query("SELECT e_customer_name FROM tr_customer WHERE id = '$idcustomer' AND id_company = '$this->company' ")->row()->e_customer_name,
            /* 'v_diskon'          => $vdiskon,
            'v_kotor'           => $vkotor,
            'v_ppn'             => $vppn,
            'v_bersih'          => $vbersih,
            'v_dpp'             => $vdpp, */
            'e_remark'          => $eremarkh,
        );
        $this->db->insert('tm_bbm_retur', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $iddocument, $idproduct, $nquantity, $vprice, $ndiskon1, $ndiskon2, $ndiskon3, $vdiskon1, $vdiskon2, $vdiskon3, $vdiskonplus, $vtotaldiskon, $vtotal, $eremark, $nppn, $iddocumentdetail)
    {
        $data = array(
            'id_company'        => $this->company,
            'id_document'       => $id,
            'id_referensi'      => $iddocument,
            'id_product'        => $idproduct,
            'n_quantity'        => $nquantity,
            'n_quantity_sisa'   => $nquantity,
            'v_price'           => $vprice,
            'n_diskon1'         => $ndiskon1,
            'n_diskon2'         => $ndiskon2,
            'n_diskon3'         => $ndiskon3,
            /* 'v_diskon1'         => $vdiskon1,
            'v_diskon_tambahan' => $vdiskonplus,
            'v_diskon2'         => $vdiskon2,
            'v_diskon3'         => $vdiskon3,
            'v_diskon_total'    => $vtotaldiskon,
            'v_total'           => $vtotal, */
            'e_remark'          => $eremark,
            'n_ppn'             => $nppn,
            'id_referensi_detail' => $iddocumentdetail,
        );
        $this->db->insert('tm_bbm_retur_item', $data);
    }

    /*----------  UPDATE DATA ITEM TTB  ----------*/

    public function updatettb($iddocument, $idproductttb, $idproductbbm, $nquantity)
    {
        $data = array(
            'id_product1'        => $idproductbbm,
            'n_quantity1'        => $nquantity,
        );
        $this->db->where('id_document', $iddocument);
        $this->db->where('id_product', $idproductttb);
        $this->db->update('tm_retur_penjualan_item', $data);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.id_referensi,
                a.i_bagian,
                e_bagian_name,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                c.i_document AS i_referensi,
                to_char(c.d_document, 'dd-mm-yyyy') AS d_referensi,
                a.id_customer,
                a.id_area,
                a.id_sales,
                i_customer,
                e.e_customer_name,
                f.e_area,
                f.i_area,
                g.e_sales,
                g.i_sales,
                a.e_remark,
                a.i_status,
                a.v_bersih,
                a.v_diskon,
                a.v_dpp,
                a.v_ppn,
                a.v_kotor,
                a.e_remark_scan
            FROM
                tm_bbm_retur a
            INNER JOIN tr_bagian b ON
                (b.i_bagian = a.i_bagian
                AND a.id_company = b.id_company)
            INNER JOIN tm_retur_penjualan c ON
                (c.id = a.id_referensi)
            INNER JOIN tr_customer e ON
                (e.id = a.id_customer
                AND a.id_company = e.id_company)
            LEFT JOIN tr_area f ON
                (f.id = a.id_area)
            LEFT JOIN tr_salesman g ON
                (g.id = a.id_sales)
            WHERE
                a.id = $id
        ",
            FALSE
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id)
    {
        return $this->db->query(
            "SELECT
                DISTINCT a.*,
                d.id_product AS id_productttb,
                e.i_product_base AS i_productttb,
                e.e_product_basename||' ~ '||bc.e_color_name AS e_productttb,
                b.i_product_base AS i_product,
                b.e_product_basename||' ~ '||be.e_color_name AS e_product,
                d.n_quantity AS n_quantity_reff,
                d.n_quantity_sisa AS n_quantity_sisa_reff
            FROM
                tm_bbm_retur_item a
            INNER JOIN tr_product_base b ON
                (b.id = a.id_product
                AND a.id_company = b.id_company)
            INNER JOIN tr_color bc ON (bc.i_color = b.i_color AND b.id_company = bc.id_company)
            INNER JOIN tm_retur_penjualan_item d ON (
                d.id_document = a.id_referensi AND a.id_product = d.id_product1 and d.id = a.id_referensi_detail
            )
            INNER JOIN tr_product_base e ON (
                e.id = d.id_product AND d.id_company = e.id_company
            )
            INNER JOIN tr_color be ON (be.i_color = e.i_color AND e.id_company = be.id_company)
            WHERE
                a.id_document = $id
            ORDER BY
                a.id_referensi
        ",
            FALSE
        );
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_bbm_retur');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian <>', $ibagianold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_bbm_retur_item');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $idocument, $ireferensi, $ddocument, $ibagian, $idarea, $idcustomer, $idsales, $vdiskon, $vkotor, $vppn, $vbersih, $eremarkh, $vdpp)
    {
        $data = array(
            'id_company'        => $this->company,
            'i_document'        => $idocument,
            'id_referensi'      => $ireferensi,
            'd_document'        => $ddocument,
            'i_bagian'          => $ibagian,
            'id_area'       => $idarea,
            'id_customer'       => $idcustomer,
            'id_sales'       => $idsales,
            'e_customer_name'   => $this->db->query("SELECT e_customer_name FROM tr_customer WHERE id = '$idcustomer' AND id_company = '$this->company' ")->row()->e_customer_name,
            /* 'v_diskon'          => $vdiskon,
            'v_kotor'           => $vkotor,
            'v_ppn'             => $vppn,
            'v_bersih'          => $vbersih,
            'v_dpp'             => $vdpp, */
            'e_remark'          => $eremarkh,
            'd_update'          => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_bbm_retur', $data);
    }

    /*----------  UPDATE SISA NOTA  ----------*/

    public function updatesisa($id)
    {
        $query = $this->db->query("
            SELECT 
                id_product, 
                id_referensi,
                n_quantity,
                id_referensi_detail
            FROM tm_bbm_retur_item
            WHERE 
                id_document = '$id'
                AND id_company = '$this->company'
            ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                $nsisa = $this->db->query("
                    SELECT
                        n_quantity_sisa
                    FROM
                        tm_retur_penjualan_item
                    WHERE
                        id_document         = '$key->id_referensi'
                        AND id              = '$key->id_referensi_detail'
                        AND id_product1     = '$key->id_product'
                        AND id_company      = '$this->company'
                        AND n_quantity_sisa >= '$key->n_quantity'
                ", FALSE);

                if ($nsisa->num_rows() > 0) {
                    $this->db->query("
                        UPDATE
                            tm_retur_penjualan_item
                        SET
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE
                            id_document     = '$key->id_referensi'
                            AND id          = '$key->id_referensi_detail'
                            AND id_product1 = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                        ", FALSE);

                    $this->db->query("
                        UPDATE 
                            tm_retur_penjualan 
                        SET 
                            f_status_bbm = 't' 
                        WHERE 
                            id = '$key->id_referensi'
                    ", FALSE);
                } else {
                    die();
                }
            }
        }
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
        /* if ($istatus=='6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_bbm_retur', $data); */

        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_bbm_retur a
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
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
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
					 ('$this->i_menu','$this->level','$id','$this->username','$now','tm_bbm_retur');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_bbm_retur', $data);
    }

    public function running_number($tgl, $i_bagian)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_bbm_retur', null, null, null, null, null, 'BRB');
        return $running_number->generate();
    }

    /*----------  END RUBAH STATUS  ----------*/
}
/* End of file Mmaster.php */