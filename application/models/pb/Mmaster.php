<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA pb  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto, $estatus)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        $encrypted_estatus = encrypt_url($estatus);
        $where = '';
        if ($estatus != '' || $estatus != null) {
            $where = "AND CASE WHEN a.i_status = '2' THEN e_status_name || ' ' || l.e_level_name || ' ' || td.e_departement_name = '$estatus' ELSE e_status_name = '$estatus' END";
        }
        $datatables = new Datatables(new CodeigniterAdapter);

        /** normal query */
        /*
        $datatables->query("SELECT
                ROW_NUMBER() OVER () AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                e_remark,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                a.i_status,
                a.i_approve_urutan,
                to_char(a.d_receive, 'dd-mm-yyyy') AS d_receive,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$encrypted_estatus' as e_status,
                a.n_print
            FROM
                tm_pb a
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            INNER JOIN tr_bagian c on
                (c.id = a.id_bagian)
            LEFT JOIN public.tr_menu_approve e on 
                (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
            LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
            WHERE
                a.i_status <> '5'
                AND a.id_company = $this->company
                AND d_document BETWEEN '$dfrom' AND '$dto'
                AND c.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
                AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')
                $where
            ORDER BY a.id desc
        ", FALSE);
        */

        /* query support RFID */
        $sql = <<<SQL
                    SELECT
                        ROW_NUMBER() OVER () AS NO,
                        a.id,
                        a.i_document,
                        to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                        a.e_remark,
                        d.e_status_name,
                        d.label_color,
                        l.i_level,
                        l.e_level_name,
                        td.i_departement,
                        td.e_departement_name,
                        a.i_status,
                        a.i_approve_urutan,
                        to_char(a.d_receive, 'dd-mm-yyyy') AS d_receive,
                        d2.e_status_name AS e_status_name_receive,
                        d2.label_color AS label_color_receive,
                        l2.i_level AS i_level_receive,
                        l2.e_level_name AS e_level_name_receive,
                        a.i_status_receive,
                        a.i_approve_urutan_receive,
                        k.id_closing,
                        '$i_menu' AS i_menu,
                        '$folder' AS folder,
                        '$dfrom' AS dfrom,
                        '$dto' AS dto,
                        '$encrypted_estatus' as e_status,
                        a.n_print
                    FROM tm_pb a
                    INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
                    LEFT JOIN tr_status_document d2 ON d2.i_status = a.i_status_receive
                    INNER JOIN tr_bagian c ON (c.id = a.id_bagian)
                    INNER JOIN tr_bagian c2 ON c2.id = a.id_bagian_receive
                    LEFT JOIN public.tr_menu_approve e ON (a.i_approve_urutan = e.n_urut AND e.i_menu = '$i_menu')
                    LEFT JOIN public.tr_menu_approve e2 ON e2.n_urut = a.i_approve_urutan_receive AND e2.i_menu = '$i_menu'
                    LEFT JOIN public.tr_level l ON (e.i_level = l.i_level)
                    LEFT JOIN public.tr_level l2 ON l2.i_level = e2.i_level
                    LEFT JOIN public.tr_departement td ON (e.i_departement = td.i_departement)
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    WHERE a.i_status <> '5'
                        AND a.id_company = $this->company
                        AND d_document BETWEEN '$dfrom' AND '$dto'
                        AND (
                                (/** pengirim */
                                    c.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE
                                                i_departement = '$this->departement'
                                                AND username = '$this->username'
                                                AND id_company = $this->company
                                        )
                                )
                                OR
                                (/** penerima */
                                    c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE
                                                i_departement = '$this->departement'
                                                AND username = '$this->username'
                                                AND id_company = $this->company
                                        )
                                )
                        )
                        AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')
                        $where
                    ORDER BY a.id desc
        SQL;
        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('e_status_name_receive', function ($data) {
            $color = 'danger';
            $status_name = 'Belum Terima';
            $i_status_receive = $data['i_status_receive'];

            if ($i_status_receive != '' && $i_status_receive != null) {
                $color = $data['label_color_receive'];
                $status_name = $data['e_status_name_receive'];
            }

            return '<span class="label label-' . $color .' label-rouded">' . $status_name . '</span>';
        });

        $datatables->edit(
            'n_print',
            function ($data) {
                if ($data['n_print'] > 0) {
                    $status = 'Sudah ' . $data['n_print'] . ' x';
                    $warna  = 'info';
                } else {
                    $status = 'Belum';
                    $warna  = 'danger';
                }
                return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
            }
        );

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $ddocument = $data['d_document'];
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $i_status_receive = $data['i_status_receive'];
            $estatus = $data['e_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $d_receive = $data['d_receive'];
            $i_level_receive = $data['i_level_receive'];
            $id_closing = $data['id_closing'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->level && $i_departement == $this->departement) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 5)) {
                    if ($i_status == '6') {
                        $data .= "<a href=\"#\" title='Print pb' onclick='cetak(\"$id\",\"$ddocument\",\"$estatus\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$estatus\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }
    
                // receive
                if (is_rfid()) {                
                    if (check_role($i_menu, 2) && $i_status == '6' and $i_status_receive == null) {
                        $data .= "<a href=\"#\" title='Terima Barang' onclick='show(\"$folder/cform/receive/$id/$ddocument/$dfrom/$dto/$estatus\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
                    }
    
                    // receive approve
                    if (check_role($i_menu, 7) && $i_status_receive == '16') {
                        if (($i_level == $this->level && $i_departement == $this->departement) || 1 == $this->level) {
                            $data .= "<a href=\"#\" title='Approve Terima barang' onclick='show(\"$folder/cform/approval_receive/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                        }
                    }
                } else {
                    if ($i_status == '6' and $d_receive == null) {
                        $data .= "<a href=\"#\" title='Terima Barang' onclick='show(\"$folder/cform/receive/$id/$ddocument/$dfrom/$dto/$estatus\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
                    }
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('e_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('i_approve_urutan');
        $datatables->hide('i_status_receive');
        $datatables->hide('label_color_receive');
        $datatables->hide('i_level_receive');
        $datatables->hide('e_level_name_receive');
        $datatables->hide('i_approve_urutan_receive');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function getStatus($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        return $this->db->query("SELECT DISTINCT
        CASE WHEN a.i_status = '2' THEN
            e_status_name || ' ' || l.e_level_name || ' ' || td.e_departement_name
        ELSE
            e_status_name
        END as e_status_name
        FROM
            tm_pb a
        INNER JOIN tr_bagian b ON
            (a.id_bagian = b.id)
        INNER JOIN tr_status_document d ON
            (d.i_status = a.i_status)
        LEFT JOIN public.tr_menu_approve e on 
            (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
        LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
        LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
        WHERE
            a.i_status <> '5'
            AND a.id_company = $this->company
            AND d_document BETWEEN '$dfrom' AND '$dto'
            AND b.i_bagian IN (SELECT
                    i_bagian
                FROM
                    tr_departement_cover
                WHERE
                    i_departement = '$this->departement'
                    AND username = '$this->username'
                    AND id_company = $this->company)
            AND a.id_area in (select id_area from public.tm_user_area where id_company = '$this->company' and username = '$this->username')");
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				LEFT JOIN tr_type c on (a.i_type = c.i_type)
				LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username'
                AND a.id_company = '$this->company' AND c.i_type = '04' AND COALESCE(f_pusat, false) = false /*AND f_pusat <> 't'*/
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $kode = 'SJPR';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 4)) AS max 
                FROM tm_pb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_bagian = '$ibagian'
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
            while ($n < 4) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_pb');
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DATA MASTER AREA  ----------*/

    public function area($q, $id_bagian)
    {
        return $this->db->query("
            SELECT a.id, a.i_area, e_area from tr_area a
            inner join tr_bagian_area ab ON ab.id_area = a.id
            inner join public.tm_user_area b on (b.id_company = any(a.id_company) and a.i_area = b.i_area)
            where f_status = 't' and b.id_company = '$this->id_company' and b.username = '$this->username' AND e_area ilike '%$q%' AND ab.id_bagian = '$id_bagian'
            ORDER BY 2
        ", FALSE);
    }

    /*----------  BACA BARANG JADI  ----------*/

    public function product($cari, $ibagian)
    {
        return $this->db->query("SELECT DISTINCT
                a.id,
                i_product_base,
                /*e_product_basename || ' - '|| e_color_name || ' ' || s.e_remark AS e_product_basename*/
                CONCAT(e_product_basename, ' - ', e_color_name, ' ', s.e_remark) AS e_product_basename
            FROM
                tr_product_base a
            INNER JOIN tr_harga_jualbrgjd b ON 
                (a.id = id_product_base 
                AND a.id_company = b.id_company)
            INNER JOIN tr_color c ON
                (c.id_company = a.id_company AND a.i_color = c.i_color)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$cari%' 
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = $this->company
            ORDER BY i_product_base
        ", FALSE);
    }

    /*----------  GET DETAIL BARANG JADI  ----------*/

    public function getproduct($idproduct,$ddocument,$ibagian)
    {
        $dberlaku = date('Y-m-d', strtotime($ddocument));
        $dakhir = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        $periode = date('Ym', strtotime($ddocument));
        $i_periode = date('Ym');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-t');

        $ibagiancabang = $this->db->query("SELECT a.i_bagian FROM tr_bagian a WHERE a.id_company = '$this->id_company' AND a.i_type = '04' AND a.id='$ibagian'", FALSE)->row()->i_bagian;

        return $this->db->query(
            "SELECT
                x.*
            FROM
                (
                SELECT
                    a.id_company,
                    a.id AS id_product,
                    a.i_product_base,
                    a.e_product_basename,
                    b.v_price,
                    b.d_berlaku,
                    coalesce(g.n_saldo_akhir,0) n_saldo_akhir,
                    CASE
                        WHEN d_akhir ISNULL THEN '$dakhir'
                        ELSE d_akhir
                    END AS d_akhir,
                    '$periode' AS periode
                FROM
                    tr_product_base a
                INNER JOIN tr_harga_jualbrgjd b ON
                    (a.id = id_product_base
                    AND a.id_company = b.id_company)
                LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagiancabang') g ON 
                    (g.id_product_base = a.id AND a.id_company = g.id_company) 
                WHERE
                    a.id_company = $this->company
                    AND a.id = '$idproduct' ) AS x
            WHERE
                x.d_berlaku <= '$dberlaku'
                AND x.d_akhir >= '$dberlaku'
            ", FALSE);
    }

    /*----------  RUNNING ID pbD  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_pb');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  NOT RUNNING ID pbD  ----------*/

    public function notrunningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_pb');
        return $this->db->get()->row()->id;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $idocument, $ddocument, $ibagian, $idarea, $eremarkh, $id_bagian_receive)
    {
        $data = array(
            'id'                => $id,
            'id_company'        => $this->company,
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'id_bagian'          => $ibagian,
            'id_area'           => $idarea,
            'e_remark'          => $eremarkh,
            'd_entry'           => current_datetime(),
            'id_bagian_receive' => $id_bagian_receive
        );
        $this->db->insert('produksi.tm_pb', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $idproduct, $nquantity, $nquantityacc, $vprice, $eremark, $id_area)
    {
        $data = array(
            'id_company' => $this->company,
            'id_document' => $id,
            'id_product' => $idproduct,
            'n_retur' => $nquantity,
            'n_acc' => $nquantityacc,
            'v_price' => $vprice,
            'e_remark' => $eremark,
            'id_area'  => $id_area
        );
        $this->db->insert('produksi.tm_pb_item', $data);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.id_bagian,
                b.i_bagian,
                b.e_bagian_name,
                i_document,
                to_char(d_document, 'dd-mm-yyyy') AS d_document,
                a.id_area,
                e_area,
                i_area,
                e_remark,
                i_status,
                a.id_bagian_receive,
                c.e_bagian_name as e_bagian_name_receive,
                a.i_approve_urutan,
                a.e_remark_scan
            FROM
                tm_pb a
            INNER JOIN tr_bagian b ON
                (b.id = a.id_bagian)
            INNER JOIN tr_area d ON
                (d.id = a.id_area)
            INNER JOIN tr_bagian c ON
                (c.id = a.id_bagian_receive)
            WHERE
                a.id = $id
        ", FALSE);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id)
    {
        $i_periode = date('Ym');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-t');

        $ibagianpusat = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id_company = '$this->id_company' AND i_type = '04' AND f_pusat = 't'", FALSE)->row()->i_bagian;
        $ibagiancabang = $this->db->query("SELECT a.i_bagian FROM tr_bagian a inner join tm_pb b on b.id_bagian = a.id WHERE a.id_company = '$this->id_company' AND a.i_type = '04' AND b.id = '$id'", FALSE)->row()->i_bagian;
        
        return $this->db->query(
            "SELECT DISTINCT
                a.*,
                b.i_product_base,
                b.e_product_basename,
                to_char(c.d_document, 'yyyymm'),
                e_satuan_name,
                e_color_name,
                ss.e_remark AS e_size_remark,
                coalesce(f.n_saldo_akhir, 0) n_saldo_akhir,
                coalesce(g.n_saldo_akhir, 0) n_saldo_akhir_cabang
            FROM
                tm_pb_item a 
                INNER JOIN
                    tr_product_base b 
                    ON (b.id = a.id_product) 
                INNER JOIN
                    tr_satuan s 
                    ON (s.i_satuan_code = b.i_satuan_code 
                    AND b.id_company = s.id_company) 
                INNER JOIN
                    tm_pb c 
                    ON (a.id_document = c.id) 
                INNER JOIN
                    tr_color t 
                    ON (t.i_color = b.i_color 
                    AND t.id_company = b.id_company) 
                LEFT JOIN tr_size ss ON ss.id = b.id_size
                LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagianpusat') f ON (f.id_product_base = a.id_product AND c.id_company = f.id_company) 
                LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagiancabang') g ON (g.id_product_base = a.id_product AND c.id_company = g.id_company) 
            WHERE
                a.id_document = '$id'
            ORDER BY
                a.id
        ", FALSE);
    }

    public function edititem_grouped($id)
    {
        /* result grouped by product */
        $sql = <<<SQL
                SELECT DISTINCT
                    b.i_product_base,
                    b.e_product_basename,
                    to_char(c.d_document, 'yyyymm'),
                    a.n_acc AS fc,
                    e_satuan_name,                        
                    a.v_price,
                    sum(a.n_quantity) AS n_quantity,
                    STRING_AGG(initcap(trim(lower(co.e_color_name))), ', ') AS e_remark
                FROM
                    tm_pb_item a
                INNER JOIN tr_product_base b ON	(b.id = a.id_product)
                INNER JOIN tr_color co ON (b.i_color = co.i_color AND b.id_company = co.id_company)
                INNER JOIN tr_satuan s ON (s.i_satuan_code = b.i_satuan_code AND b.id_company = s.id_company)
                INNER JOIN tm_pb c ON (a.id_document = c.id)
                LEFT JOIN tr_size ss ON ss.id = b.id_size
                WHERE a.id_document = $id
                GROUP BY 1, 2, 3, 4, 5, 6, 7
                ORDER BY 1
        SQL;
        return $this->db->query($sql);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_pb');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian <>', $ibagianold);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_pb_item');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $idocument, $ddocument, $ibagian, $idarea, $eremarkh, $id_bagian_receive)
    {
        $data = array(
            'i_document' => $idocument,
            'd_document' => $ddocument,
            'id_bagian' => $ibagian,
            'id_area' => $idarea,
            'e_remark' => $eremarkh,
            'd_update' => current_datetime(),
            'id_bagian_receive' => $id_bagian_receive
        );
        $this->db->where('id', $id);
        $this->db->update('tm_pb', $data);
    }

    /*----------  RUBAH STATUS  ----------*/

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus, $n_acc)
    {
        $now = date('Y-m-d');
        $awal = $this->db->query("
                SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut, coalesce(min(b.n_urut),1) as n_urut_min from tm_pb a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2", FALSE)->row();
        if ($istatus == '3' || $istatus == '6') {
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status' => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                $data = array(
                    'i_status' => $istatus,
                    'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    'e_approve' => $this->username,
                    'd_approve' => $now,
                );

                foreach($n_acc as $row) {
                    $item = [
                        'n_acc'       => $row['nacc']
                    ];
                    $this->db->where('id', $row['id_item']);
                    $this->db->where('id_document', $row['id']);
                    $this->db->update('tm_pb_item', $item);
                }
                $this->db->query("
                    INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                        ('$this->i_menu','$this->level','$id','$this->username','$now','tm_pb');", FALSE);
            }
        } else if ($istatus == '2') {
            $data = array(
                'i_status' => $istatus,
                'i_approve_urutan' => $awal->i_approve_urutan,
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_pb', $data);
    }

    public function changestatus_receive($id, $istatus)
    {
        $now = date('Y-m-d');
        $awal = $this->db->query("
                SELECT b.i_menu , a.i_approve_urutan_receive, coalesce(max(b.n_urut),1) as n_urut, coalesce(min(b.n_urut),1) as n_urut_min from tm_pb a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2", FALSE)->row();
        if ($istatus == '3' || $istatus == '6') {
            if ($istatus == '3') {
                if ($awal->i_approve_urutan_receive - 1 == 0) {
                    $data = array(
                        'i_status_receive' => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan_receive' => $awal->i_approve_urutan_receive - 1,
                    );
                }
                // $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                $data = array(
                    'i_status_receive' => $istatus,
                    'i_approve_urutan_receive' => $awal->i_approve_urutan_receive + 1,                    
                    'd_receive' => $now
                );
                // $this->db->query("
                //     INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                //         ('$this->i_menu','$this->level','$id','$this->username','$now','tm_pb');", FALSE);
            }
        } else if ($istatus == '2') {
            $data = array(
                'i_status_receive' => $istatus,
                'i_approve_urutan_receive' => $awal->i_approve_urutan_receive,
            );
        } else {
            $data = array(
                'i_status_receive' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_pb', $data);
    }

    /*----------  END RUBAH STATUS  ----------*/

    /*----------  GET DATA HEADER DISTIBUTOR  ----------*/

    public function dataheader($idcustomer)
    {
        return $this->db->query(
            "SELECT
                e_customer_name,
                id_harga_kode,
                i_harga,
                e_harga,
                v_customer_discount,
                v_customer_discount2,
                v_customer_discount3,
                id_area
            FROM
                tr_customer a,
                tr_harga_kode b
            WHERE
                b.id = a.id_harga_kode
                AND a.id_company = b.id_company
                AND a.f_status = 't'
                AND b.f_status = 't'
                AND a.id = $idcustomer
        ", FALSE);
    }

    /*----------  CEK pb REFERENSI SUDAH ADA  ----------*/

    public function cekpb($iopref, $idcustomer)
    {
        return $this->db->query("select i_referensi from tm_pb where i_referensi = '$iopref' and id_company = $this->company and i_status in ('1','2','3', '6')", FALSE);
    }
    
    /*----------  BACA HISTORY PENJUALAN 6 BULAN KE BELAKANG  ----------*/

    public function history($ddocument, $idcustomer)
    {
        $periode1 = date('Ym', strtotime('-1 month', strtotime($ddocument)));
        $periode2 = date('Ym', strtotime('-2 month', strtotime($ddocument)));
        $periode3 = date('Ym', strtotime('-3 month', strtotime($ddocument)));
        $periode4 = date('Ym', strtotime('-4 month', strtotime($ddocument)));
        $periode5 = date('Ym', strtotime('-5 month', strtotime($ddocument)));
        $periode6 = date('Ym', strtotime('-6 month', strtotime($ddocument)));
        return $this->db->query("
            SELECT
                sum(v_total1) AS v_total1,
                sum(v_total2) AS v_total2,
                sum(v_total3) AS v_total3,
                sum(v_total4) AS v_total4,
                sum(v_total5) AS v_total5,
                sum(v_total6) AS v_total6
            FROM(
                SELECT
                    sum(v_bersih) AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode1'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    sum(v_bersih) AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode2'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    sum(v_bersih) AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode3'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    sum(v_bersih) AS v_total4,
                    0 AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode4'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    sum(v_bersih) AS v_total5,
                    0 AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode5'
                    AND id_customer = '$idcustomer'
                UNION ALL
                SELECT
                    0 AS v_total1,
                    0 AS v_total2,
                    0 AS v_total3,
                    0 AS v_total4,
                    0 AS v_total5,
                    sum(v_bersih) AS v_total6
                FROM
                    tm_nota_penjualan
                WHERE
                    id_company = '$this->company'
                    AND i_status = '6'
                    AND to_char(d_document, 'yyyymm') = '$periode6'
                    AND id_customer = '$idcustomer'
            ) AS x
        ", FALSE);
    }

    /*----------  BACA SISA PIUTANG CUSTOMER  ----------*/

    public function piutang($idcustomer)
    {
        return $this->db->query("
            SELECT
                coalesce(sum(v_sisa),0) AS piutang
            FROM
                tm_nota_penjualan
            WHERE
                id_company = '$this->company'
                AND i_status = '6'
                AND id_customer = '$idcustomer'
                AND v_sisa > 0
        ", FALSE)->row()->piutang;
    }

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint($id)
    {
        $this->db->query("
            UPDATE tm_pb SET n_print = n_print + 1 WHERE id = $id
        ", FALSE);
    }

    public function get_ppn($date)
    {
        return $this->db->query("SELECT n_tax FROM public.tr_tax_amount WHERE f_active = 't' AND '$date' BETWEEN d_start AND d_finish")->row()->n_tax;
    }

    public function receive_save($id, $d_receive, $data_item)
    {
        $data = [
            'd_receive' => $d_receive,
            'd_update' => 'NOW()',
            'i_status_receive' => 6
        ];       
        $this->db->where('id', $id);
        $this->db->update('tm_pb', $data);
        
        foreach ($data_item as $row) {
            $dataitem = [
                'n_receive' => $row->nquantityreceive,
            ];
            $this->db->where('id', $row->id_item);
            $this->db->where('id_document', $row->id);
            $this->db->update('tm_pb_item', $dataitem);
        }

    }

    public function receive_save_rfid($id, $d_receive, $data_item)
    {
        $data = [
            // 'd_receive' => $d_receive, // tanggal diisi jika sudah approve
            'd_update' => 'NOW()',
            'i_status_receive' => 15 // wait for scan
        ];       
        $this->db->where('id', $id);
        $this->db->update('tm_pb', $data);
        
        foreach ($data_item as $row) {
            $dataitem = [
                'n_receive' => $row->nquantityreceive,
            ];
            $this->db->where('id', $row->id_item);
            $this->db->where('id_document', $row->id);
            $this->db->update('tm_pb_item', $dataitem);
        }

    }
}
/* End of file Mmaster.php */
