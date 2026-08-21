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
                tm_kn a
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
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT NO,id,i_document,d_document,e_customer_name,id_referensi,v_nilai,v_sisa,e_remark,e_status_name,label_color,i_status,id_closing,i_menu,folder,dfrom,dto FROM (
            SELECT
                DISTINCT 0 AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                b.e_customer_name,
                a.id_referensi,
                a.v_bersih AS v_nilai,
                a.v_sisa,
                a.e_remark,
                e_status_name,
                label_color,
                a.i_status,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_kn a
            INNER JOIN tr_customer b ON
                (a.id_customer = b.id)
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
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
                AND a.f_nota_retur = 'f'
                $and
                $bagian
            ORDER BY 
                a.id DESC
        ) a
        order by CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END
        ", FALSE);

        $datatables->edit('e_status_name', function ($data) {
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_nilai', function ($data) {
            return number_format($data['v_nilai']);
        });

        $datatables->edit('v_sisa', function ($data) {
            return number_format($data['v_sisa']);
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
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye '></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt '></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2')) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box'></i></a>&nbsp;&nbsp;&nbsp;";
                }

                if (check_role($i_menu, 5)  && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Cetak SPB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-print'></i></a>";
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close'></i></a>";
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
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get();
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $kode = 'KN';

        $query  = $this->db->query("
            SELECT
                MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS max
            FROM
                tm_kn
            WHERE 
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND to_char (d_document, 'yyyy') >= '$tahun'
                AND f_nota_retur = 'f'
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
        $this->db->from('tm_kn');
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
            WHERE a.id_company = $this->company
                AND (i_customer ILIKE '%$cari%'
                OR a.e_customer_name ILIKE '%$cari%')
                AND a.id_area = $iarea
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
                tm_bbm_retur a
            WHERE
                a.f_status_kn = 'f'
                AND id_customer = '$icustomer'
                AND i_status = '6'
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
                tm_bbm_retur
            WHERE
                id_company = '$this->company'
                AND id = '$id'
            ", FALSE);
    }

    /*----------  GET DETAIL BARANG JADI REFERENSI  ----------*/

    public function getdetailref($id)
    {
        return $this->db->query("
            SELECT
                b.i_product_base AS i_product,
                b.e_product_basename AS e_product,
                a.*
            FROM
                tm_bbm_retur_item a
            INNER JOIN tr_product_base b ON
                (b.id = a.id_product
                AND a.id_company = b.id_company)
            WHERE
                a.id_company = '$this->company'
                AND a.n_quantity_sisa > 0
                AND id_document = '$id'
            ORDER BY
                id_document
            ", FALSE);
    }

    /*----------  RUNNING ID  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_kn');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id_company, $i_document, $d_document, $i_bagian, $id_area, $id_customer, $id_sales, $e_referensi, $d_referensi, $f_masalah, $f_insentif, $v_kotor, $v_diskon, $v_bersih, $v_sisa, $e_remark)
    {
        $e_customer_name = $this->db->query("SELECT e_customer_name FROM tr_customer WHERE id = '$id_customer' AND id_company = '$this->company' ")->row()->e_customer_name;

        $id = $this->runningid();
        $data = array(
            'id'    => $id,
            'id_company' => $id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_area' => $id_area,
            'id_customer' => $id_customer,
            'id_sales' => $id_sales,
            'e_customer_name' => $e_customer_name,
            'text_referensi' => $e_referensi,
            // 'd_referensi' => $d_referensi,
            'f_masalah' => $f_masalah,
            'f_insentif' => $f_insentif,
            'v_kotor' => $v_kotor,
            'v_diskon' => $v_diskon,
            'v_bersih' => $v_bersih,
            'v_dpp' => $v_bersih,
            'v_sisa' => $v_sisa,
            'e_remark' => $e_remark,
            'f_nota_retur' => 'f'
        );
        $this->db->insert('tm_kn', $data);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query("
            SELECT
                a.id,
                a.id_referensi,
                a.i_bagian,
                e_bagian_name,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.text_referensi AS e_referensi,
                /* to_char(a.d_referensi, 'dd-mm-yyyy') */ '' AS d_referensi, 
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
                a.v_sisa,
                a.v_kotor,
                /* false as  */ a.f_masalah,
                /* false as  */ a.f_insentif
            FROM
                tm_kn a
            INNER JOIN tr_bagian b ON
                (b.i_bagian = a.i_bagian
                AND a.id_company = b.id_company)            
            INNER JOIN tr_customer e ON
                (e.id = a.id_customer
                AND a.id_company = e.id_company)
            LEFT JOIN tr_area f ON
                (f.id = a.id_area)
            LEFT JOIN tr_salesman g ON
                (g.id = a.id_sales)
            WHERE
                a.id = $id
        ", FALSE);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id)
    {
        return $this->db->query("
            SELECT
                DISTINCT a.*,
                b.i_product_base AS i_product,
                b.e_product_basename AS e_product,
                c.n_quantity_sisa AS n_quantity_reff
            FROM
                tm_kn_item a
            INNER JOIN tr_product_base b ON
                (b.id = a.id_product
                AND a.id_company = b.id_company)
            INNER JOIN tm_bbm_retur_item c ON
                (c.id_document = a.id_referensi 
                AND a.id_product = c.id_product
                AND c.id_company = a.id_company)
            WHERE
                a.id_document = $id
            ORDER BY
                a.id
        ", FALSE);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_kn');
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
        $this->db->delete('tm_kn_item');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $id_company, $i_document, $d_document, $i_bagian, $id_area, $id_customer, $id_sales, $e_referensi, $d_referensi, $f_masalah, $f_insentif, $v_kotor, $v_diskon, $v_bersih, $v_sisa, $e_remark)
    {
        $e_customer_name = $this->db->query("SELECT e_customer_name FROM tr_customer WHERE id = '$id_customer' AND id_company = '$this->company' ")->row()->e_customer_name;

        $data = array(
            'id_company' => $id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_area' => $id_area,
            'id_customer' => $id_customer,
            'id_sales' => $id_sales,
            'e_customer_name' => $e_customer_name,
            'text_referensi' => $e_referensi,
            /* 'd_referensi' => $d_referensi, */
            'f_masalah' => $f_masalah,
            'f_insentif' => $f_insentif,
            'v_kotor' => $v_kotor,
            'v_diskon' => $v_diskon,
            'v_bersih' => $v_bersih,
            'v_sisa' => $v_sisa,
            'e_remark' => $e_remark,
            'f_nota_retur' => 'f'
        );
        $this->db->where('id', $id);
        $this->db->update('tm_kn', $data);
    }

    /*----------  UPDATE SISA NOTA  ----------*/

    public function updatesisa($id)
    {
        $query = $this->db->query("
            SELECT 
                id_product, 
                id_referensi,
                n_quantity
            FROM 
                tm_kn_item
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
                        tm_bbm_retur_item
                    WHERE
                        id_document     = '$key->id_referensi'
                        AND id_product  = '$key->id_product'
                        AND id_company  = '$this->company'
                        AND n_quantity_sisa >= '$key->n_quantity'
                ", FALSE);

                if ($nsisa->num_rows() > 0) {
                    $this->db->query("
                        UPDATE
                            tm_bbm_retur_item
                        SET
                            n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                        WHERE
                            id_document     = '$key->id_referensi'
                            AND id_product  = '$key->id_product'
                            AND id_company  = '$this->company'
                            AND n_quantity_sisa >= '$key->n_quantity'
                        ", FALSE);

                    $this->db->query("
                        UPDATE 
                            tm_bbm_retur 
                        SET 
                            f_status_kn = 't' 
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
        $this->db->update('tm_kn', $data);
    }

    /*----------  END RUBAH STATUS  ----------*/
}
/* End of file Mmaster.php */