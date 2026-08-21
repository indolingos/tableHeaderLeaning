<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    /*----------  LIST DATA SJP  ----------*/

    public function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $cek = $this->db->query(
            "
            SELECT
                id_bagian
            FROM
                tm_sjp a
            WHERE
                i_status <> '5'
                $and
                AND id_bagian IN (
                    SELECT
                        b.id
                    FROM
                        tr_departement_cover a 
                    inner join tr_bagian b on
                        (b.i_bagian = a.i_bagian and b.id_company = a.id_company)
                    WHERE
                        a.i_departement = '$this->departement'
                        AND a.username = '$this->username'
                        AND a.id_company = '$this->company')",
            FALSE
        );

        if ($this->departement == '1') {
            $bagian = "";
        } else {
            // if ($cek->num_rows() > 0) {
            //     $id_bagian = $cek->row()->id_bagian;
            //     $bagian = "AND a.id_bagian = '$id_bagian' ";
            // } else {
            //     $bagian = "AND a.id_bagian IN (
            //         SELECT
            //             b.id
            //         FROM
            //             tr_departement_cover a
            //         inner join tr_bagian b on
            //             (b.i_bagian = a.i_bagian and b.id_company = a.id_company)
            //         WHERE
            //             a.i_departement = '$this->departement'
            //             AND a.username = '$this->username'
            //             AND a.id_company = '$this->company')";
            // }

            /* kondisi cover bagian pengirim & penerima */
            $bagian = <<<SQL
                    AND ( 
                            ( /* pengirim */
                                a.id_bagian IN (
                                                    SELECT b.id
                                                    FROM tr_departement_cover a
                                                    inner join tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                                                    WHERE a.i_departement = '$this->departement'
                                                        AND a.username = '$this->username'
                                                        AND a.id_company = '$this->company'
                                )
                            )
                            OR 
                            ( /* penerima */
                                ba.id_bagian IN (
                                                    SELECT b.id
                                                    FROM tr_departement_cover a
                                                    inner join tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                                                    WHERE a.i_departement = '$this->departement'
                                                        AND a.username = '$this->username'
                                                        AND a.id_company = '$this->company'
                                )
                            )
                        )
            SQL;
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        /* normal query */
        /*
        $datatables->query(
            "SELECT DISTINCT
                0 AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_area,
                b.e_area,
                a.id_document_reff,
                ba.i_document AS document_referensi,
                ba.d_document AS tgl_document_referensi,
                a.e_remark,
                to_char(a.d_receive, 'dd-mm-yyyy') AS d_receive,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                a.i_status,
                a.n_print,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_sjp a
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            LEFT JOIN tm_spmb ba ON
                (a.id_document_reff = ba.id AND 
                ba.id_company = a.id_company)
            LEFT JOIN tr_area b ON
                (b.id = a.id_area)
            LEFT JOIN public.tr_menu_approve e on 
                (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on 
                (e.i_level = l.i_level)
            WHERE
                a.i_status <> '5'
                AND a.id_company = '$this->company'
                $and
                $bagian",
            FALSE
        );
        */

        // SUPPORT RFID,  query pengirim & penerima beda status
        $sql = <<<SQL
                SELECT NO,id,i_document,d_document,id_area,e_area,id_document_reff,document_referensi,tgl_document_referensi,e_remark,i_status,e_status_name,label_color,i_level,e_level_name,d_receive,i_status_receive,e_status_name_receive,label_color_receive,i_level_receive,e_level_name_receive,n_print,id_closing,i_menu,folder,dfrom,dto,pengirim,penerima FROM (
                    SELECT
                        DISTINCT 0 AS NO,
                        a.id,
                        a.i_document,
                        to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                        a.id_area,
                        b.e_area,
                        a.id_document_reff,
                        ba.i_document AS document_referensi,
                        ba.d_document AS tgl_document_referensi,
                        a.e_remark,
                        a.i_status,
                        d.e_status_name,
                        d.label_color,
                        l.i_level,
                        l.e_level_name,
                        to_char(a.d_receive, 'dd-mm-yyyy') AS d_receive,
                        a.i_status_receive,
                        d2.e_status_name AS e_status_name_receive,
                        d2.label_color AS label_color_receive,
                        l2.i_level AS i_level_receive,
                        l2.e_level_name AS e_level_name_receive,
                        a.n_print,
                        k.id_closing,
                        '$i_menu' AS i_menu,
                        '$folder' AS folder,
                        '$dfrom' AS dfrom,
                        '$dto' AS dto,
                        ab.i_bagian AS pengirim,
                        bb.i_bagian AS penerima
                    FROM tm_sjp a
                    INNER JOIN tr_bagian ab ON ab.id = a.id_bagian 
                    INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
                    LEFT JOIN tm_spmb ba ON (a.id_document_reff = ba.id  AND ba.id_company = a.id_company)
                    LEFT JOIN tr_bagian bb ON bb.id = ba.id_bagian 
                    LEFT JOIN tr_area b ON (b.id = a.id_area)
                    LEFT JOIN public.tr_menu_approve e ON (a.i_approve_urutan = e.n_urut AND e.i_menu = '$i_menu')
                    LEFT JOIN public.tr_level l ON (e.i_level = l.i_level)
                    LEFT JOIN tr_status_document d2 ON d2.i_status = a.i_status_receive
                    LEFT JOIN public.tr_menu_approve e2 ON a.i_approve_urutan_receive = e.n_urut AND e.i_menu = '$i_menu'
                    LEFT JOIN public.tr_level l2 ON e.i_level = l2.i_level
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
                        AND a.id_company = '$this->company' $and $bagian
                    ORDER BY a.id DESC
                ) a
                order by CASE WHEN a.i_status='2' THEN 0 ELSE 1 END
        SQL;
        // var_dump($sql); die();
        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] .' Gudang Jadi Pusat';
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('e_status_name_receive', function ($data) {
            $color = 'danger';
            $status_name = 'Belum Terima';
            $i_status_receive = $data['i_status_receive'];
            $d_receive = $data['d_receive'];

            if ($d_receive != '' && $d_receive != null) {
                $color = $data['label_color_receive'];
                $status_name = 'Receive';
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

        $datatables->add(
            'action',
            function ($data) {
                $id            = trim($data['id']);
                $id_area   = trim($data['id_area']);
                $i_status      = trim($data['i_status']);
                $dfrom         = trim($data['dfrom']);
                $dto           = trim($data['dto']);
                $i_menu        = $data['i_menu'];
                $folder        = trim($data['folder']);
                $i_level       = $data['i_level'];
                $d_document    = $data['d_document'];
                $d_receive = $data['d_receive'];
                $n_print = $data['n_print'];
                $i_status_receive = trim($data['i_status_receive']);
                $i_level_receive = $data['i_level_receive'];                
                $id_closing = $data['id_closing'];                
                $data = '';

                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$d_document/$dfrom/$dto/$id_area\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-2'></i></a>";
                }
                if($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$d_document/$dfrom/$dto/id_area\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                        }
                    }
                    if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                        if ($i_level == $this->i_level || 1 == $this->i_level) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$d_document/$dfrom/$dto/$id_area\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-2'></i></a>";
                        }
                    }
                    if (check_role($i_menu, 5)) {
                        if ($i_status == '6' && $n_print < 2) {
                            $data .= "<a href=\"#\" title='Print SJP' onclick='cetak($id,\"y\"); return false;'><i class='ti-printer fa-lg mr-2 text-warning'></i></a>";
                        }
                    }
                    if (check_role($i_menu, 4) && ($i_status == '1')) {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-2'></i></a>";
                    }
    
                    // receive
                    if (is_rfid()) {
                        // if (check_role($i_menu, 2) && $i_status == '6' and $d_receive == null) {
                        if (check_role($i_menu, 3) && $i_status == '6' and $i_status_receive == null) {
                            $data .= "<a href=\"#\" title='Terima Barang RFID' onclick='show(\"$folder/cform/receive/$id/$d_document/$dfrom/$dto/$id_area\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
                        }
    
                        // receive approve
                        if (check_role($i_menu, 7) && $i_status_receive == '16' ) {
                            if ($i_level_receive == $this->i_level || 1 == $this->i_level) {
                                $data .= "<a href=\"#\" title='Approve Terima Barang RFID' onclick='show(\"$folder/cform/approval_receive/$id/$d_document/$dfrom/$dto/$id_area\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-2'></i></a>";
                            }
                        }
    
                    } else {                    
                        if (check_role($i_menu, 2) && $i_status == '6' and $d_receive == null) {                    
                            $data .= "<a href=\"#\" title='Terima Barang Non RFID' onclick='show(\"$folder/cform/receive/$id/$d_document/$dfrom/$dto/$id_area\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
                        }
                    }
                }

                return $data;
            }
        );
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('id');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_area');
        $datatables->hide('id_document_reff');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_status_receive');
        $datatables->hide('i_level_receive');
        $datatables->hide('e_level_name_receive');
        $datatables->hide('label_color_receive');
        $datatables->hide('pengirim');
        $datatables->hide('penerima');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function awalnext($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->session->userdata('id_company');
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("
            WITH CTE as (
                SELECT 0 AS NO, ROW_NUMBER() OVER (ORDER BY a.id) AS i,
                a.id, to_char(a.d_document, 'dd-mm-yyyy') as d_spmb,
                a.i_document as i_spmb, a.id_area, c.e_area, e.id_closing,
                sum(b.n_acc) as total_pesan,
                sum(b.n_acc - COALESCE(f.n_quantity_receive,f.n_quantity,0)) as total_sisa
                FROM tm_spmb a 
                INNER JOIN tm_spmb_item b ON a.id = b.id_document
                INNER JOIN tr_area c on c.id = a.id_area
                LEFT JOIN public.tm_menu d ON (d.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) e ON (d.id_closing_transaction = e.id_closing_transaction and e.i_periode = to_char(a.d_document, 'yyyymm'))
                LEFT JOIN (
                    SELECT a.id_document_reff, id_product, sum(n_quantity) AS n_quantity, sum(n_quantity_receive) AS n_quantity_receive
                    FROM tm_sjp_item a
                    INNER JOIN tm_sjp b ON a.id_document = b.id
                    WHERE b.i_status IN ('1', '2', '3', '6')
                    GROUP BY 1,2
                ) f ON (b.id_document = f.id_document_reff AND b.id_product = f.id_product)
                WHERE a.i_status IN ('6')
                AND a.id_company = '$idcompany'
                AND a.d_realisasi IS NOT NULL
                group by 1,3,4,5,6,7,8
                ORDER BY a.id_area, a.d_document DESC
            )
            select no, i, id, d_spmb, i_spmb, id_area, e_area, total_pesan, total_sisa, id_closing,
            '$i_menu' AS i_menu,
            '$folder' AS folder, 
            '$dfrom' as dfrom,
            '$dto' as dto,
            ( SELECT count(id) AS jml FROM CTE) AS jml
            FROM CTE
            WHERE total_sisa > 0
            ", false
        );

        $datatables->add(
            'action',
            function ($data) {
                $id = $data['id'];
                $jml      = $data['jml'];
                $i = $data['i'];
                $i_menu = $data['i_menu'];
                $folder = $data['folder'];
                $dfrom = $data['dfrom'];
                $dto = $data['dto'];
                $iarea = $data['id_area'];
                $id_closing = $data['id_closing'];
                $data = '';
                // $data .= "
                // <label class=\"custom-control custom-checkbox\">
                // <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" data-i=\"$i\" data-id=\"$id\" data-iarea=\"$iarea\" class=\"custom-control-input cekbok\">
                // <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                // <input name=\"id" . $i . "\" value=\"" . $id . "\" type=\"hidden\">
                // <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                // <input name=\"iarea" . $i . "\" value=\"" . $iarea . "\" type=\"hidden\">";
                //$data .= "<a href=\"#\" title='Edit' onclick='callswal(\"$id\",\"$isupplier\",\"$iop\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;";
                if (check_role($i_menu, 1) && $id_closing == null) {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambah/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
                }

                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('i');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_area');
        $datatables->hide('jml');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function get_spmb($id)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.id_bagian,
                b.i_bagian,
                e_bagian_name,
                i_document,
                to_char(d_document, 'dd-mm-yyyy') AS d_document,
                a.id_area,
                e_area,
                i_area,
                e_remark,
                i_status,
                a.f_retur,
                a.i_approve_urutan
            FROM
                tm_spmb a
            INNER JOIN tr_bagian b ON
                (b.id = a.id_bagian)
            INNER JOIN tr_area d ON
                (d.id = a.id_area)
            WHERE
                a.id = $id
        ", FALSE);
    }

    public function get_stok_data($bagian, $id)
    {
        $i_periode = date('Ym');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-t');
        $bagian = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id_company = '$this->id_company' AND id = $bagian")->row()->i_bagian;

        $sql = "SELECT DISTINCT a.*, b.i_product_base, b.e_product_basename, to_char(c.d_document, 'yyyymm'),
        e_satuan_name, e_color_name, f.e_remark AS e_size_remark,
        sum(a.n_deliver - coalesce(x.n_quantity, x.n_quantity_receive, 0)) AS sisa_deliver,
        coalesce(g.n_saldo_akhir, 0) n_saldo_akhir
        FROM tm_spmb_item a
        INNER JOIN tr_product_base b ON (b.id = a.id_product)
        INNER JOIN tm_spmb c ON (a.id_document = c.id)
        INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
        INNER JOIN tr_color e ON (e.i_color = b.i_color AND e.id_company = b.id_company)
        LEFT JOIN tr_size f ON f.id = b.id_size
        LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$bagian') g ON (g.id_product_base = a.id_product AND c.id_company = g.id_company)
        LEFT JOIN (
            SELECT a.id_document_reff, id_product, sum(n_quantity) AS n_quantity, sum(n_quantity_receive) AS n_quantity_receive
            FROM tm_sjp_item a
            INNER JOIN tm_sjp b ON a.id_document = b.id
            WHERE b.i_status IN ('1', '2', '3', '6')
            GROUP BY 1,2
        ) x ON (a.id_document = x.id_document_reff AND a.id_product = x.id_product)
        WHERE a.id_document = '$id'
        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,19
        ORDER BY a.id";

        return $this->db->query($sql, FALSE);
    }

    public function get_spmb_detail($id)
    {
        $i_periode = date('Ym');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-t');

        $ibagianpusat = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id_company = '$this->id_company' AND i_type = '04' AND f_pusat = 't'", FALSE)->row()->i_bagian;
        $ibagiancabang = $this->db->query("SELECT a.i_bagian FROM tr_bagian a inner join tm_spmb b on b.id_bagian = a.id WHERE a.id_company = '$this->id_company' AND a.i_type = '04' AND b.id = '$id'", FALSE)->row()->i_bagian;
        
        $sql = "SELECT DISTINCT a.*, b.i_product_base, b.e_product_basename, to_char(c.d_document, 'yyyymm'),
        e_satuan_name, e_color_name, f.e_remark AS e_size_remark,
        sum(a.n_acc - coalesce(x.n_quantity, x.n_quantity_receive, 0)) AS sisa_deliver,
        coalesce(g.n_saldo_akhir, 0) n_saldo_akhir,
        coalesce(h.n_saldo_akhir, 0) n_saldo_akhir_cabang
        FROM tm_spmb_item a
        INNER JOIN tr_product_base b ON (b.id = a.id_product)
        INNER JOIN tm_spmb c ON (a.id_document = c.id)
        INNER JOIN tr_satuan d ON (d.i_satuan_code = b.i_satuan_code AND b.id_company = d.id_company)
        INNER JOIN tr_color e ON (e.i_color = b.i_color AND e.id_company = b.id_company)
        LEFT JOIN tr_size f ON f.id = b.id_size
        LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagianpusat') g ON (g.id_product_base = a.id_product AND c.id_company = g.id_company)
        LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagiancabang') h ON (h.id_product_base = a.id_product AND c.id_company = h.id_company)
        LEFT JOIN (
            SELECT a.id_document_reff, id_product, sum(n_quantity) AS n_quantity, sum(n_quantity_receive) AS n_quantity_receive
            FROM tm_sjp_item a
            INNER JOIN tm_sjp b ON a.id_document = b.id
            WHERE b.i_status IN ('1', '2', '3', '6')
            GROUP BY 1,2
        ) x ON (a.id_document = x.id_document_reff AND a.id_product = x.id_product)
        WHERE a.id_document = '$id'
        GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,19,20,d.e_satuan_name, g.n_saldo_akhir, h.n_saldo_akhir
        ORDER BY a.id";

        return $this->db->query($sql, FALSE);
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.i_type = '04' AND f_pusat = 't'
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NO DOKUMEN BERDASARKAN TANGGAL DAN BAGIAN PEMBUAT  ----------*/
    /** gabung semua bagian gudang, hapus kondisi where bagian */
    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query(
            "SELECT 
                substring(i_document, 1, 3) AS kode 
            FROM tm_sjp
            WHERE i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND id_company = '$this->company'
            ORDER BY id DESC"
        );
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJP';
        }
        $query = $this->db->query(
            "SELECT
                max(substring(i_document, 10, 4)) AS max
            FROM
                tm_sjp
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                /* AND i_bagian = '$ibagian' */
                AND substring(i_document, 1, 3) = '$kode'
                AND substring(i_document, 5, 2) = substring('$thbl', 1, 2)
                AND id_company = '$this->company'",
            FALSE
        );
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

    /*----------  CEK DOKUMENT SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_sjp');
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI AREA BERDASARKAN JENIS SPMB  ----------*/

    public function area($cari)
    {
        return $this->db->query("SELECT
                DISTINCT a.id,
                a.i_area,
                a.e_area
            FROM
                tr_area a
            JOIN tm_spmb b ON 
                (b.id_area = a.id)
            JOIN tm_spmb_item c ON
                (c.id_document = b.id)
            WHERE
                a.f_status = 't'
                AND b.i_status = '6'
                AND b.id_company = $this->company
                AND (i_area LIKE '%$cari%' 
                    OR e_area ILIKE '%$cari%')
                AND c.n_sisa > 0
            ORDER BY id
            ", FALSE);
    }

    /*----------  RUNNING ID SJP  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_sjp');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $isjp, $datedocument, $ibagian, $ireferensi, $idarea, $eremark, $totalharga)
    {
        $data = array(
            'id'                    => $id,
            'id_company'            => $this->company,
            'i_document'            => $isjp,
            'd_document'            => $datedocument,
            'id_bagian'             => $ibagian,
            'id_document_reff'      => $ireferensi,
            'id_area'               => $idarea,
            'e_remark'              => $eremark,
            'v_total_harga'         => $totalharga,
        );
        $this->db->insert('tm_sjp', $data);
    }

    /*----------  SIMPAN DARA ITEM  ----------*/

    public function insertdetail($id, $ireferensi, $iproduct, $ndeliver, $vprice, $jumlah, $eremark)
    {
        $data = array(
            'id_company'            => $this->company,
            'id_document'           => $id,
            'id_document_reff'      => $ireferensi,
            'id_product'            => $iproduct,
            'n_quantity'            => $ndeliver,
            'v_price'               => $vprice,
            'v_total'               => $jumlah,
            'e_remark'              => $eremark,
        );
        $this->db->insert('tm_sjp_item', $data);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_sjp');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian <>', $ibagianold);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  BACA EDIT HEADER  ----------*/

    public function baca_header($id)
    {
        return $this->db->query("SELECT
                a.id,
                a.id_company,
                a.i_document,
                to_char(a.d_document, 'dd FMMonth yyyy') AS d_document,
                a.id_bagian,
                e.i_bagian,
                e.e_bagian_name,
                c.id_bagian AS idbagian_reff,
                g.i_bagian AS ibagian_reff,
                g.e_bagian_name AS ebagian_reff,
                a.id_document_reff,
                c.i_document AS i_referensi,
                to_char(c.d_document, 'dd-mm-yyyy') AS d_referensi,
                a.id_area,
                i_area,
                f.e_area,
                a.i_status,
                d.e_status_name,
                a.e_remark,
                a.v_total_harga,
                a.v_total_harga_receive,
                h.name AS e_company_reff,
                a.e_remark_scan,
                i.e_name
            FROM
                tm_sjp a
            INNER JOIN tr_area f ON
                a.id_area = f.id
            INNER JOIN tm_spmb c ON
                a.id_document_reff = c.id
                AND a.id_company = c.id_company
            INNER JOIN tr_status_document d ON
                d.i_status = a.i_status
            INNER JOIN tr_bagian e ON
                e.id = a.id_bagian
            INNER JOIN tr_bagian g ON
                g.id = c.id_bagian
            INNER JOIN public.company h ON h.id = g.id_company
            LEFT JOIN public.tm_user i ON i.username = a.e_approve and i.id_company = a.id_company
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    /*----------  BACA EDIT DETAIL  ----------*/

    public function baca_detail($id,$d_document=null)
    {
        if ($d_document!=null || $d_document!='') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)).'-01';
            $dto = date('Y-m-t', strtotime($d_document));
        }else{
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }
        $ibagianpusat = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id_company = '$this->id_company' AND i_type = '04' AND f_pusat = 't'", FALSE)->row()->i_bagian;

        /* $sql = "SELECT * FROM (SELECT
                    DISTINCT ON
                    (a.id_product) b.id,
                    a.id as iditem,
                    b.id_company,
                    b.i_document,
                    b.id_document_reff,
                    a.id_product,
                    c.i_product_base,
                    c.e_product_basename,
                    e_satuan_name,
                    d.n_deliver AS nquantity_permintaan,
                    d.n_sisa AS nquantity_pemenuhan,
                    a.n_quantity,
                    a.n_quantity_receive,
                    d.v_price,
                    a.e_remark,
                    -- f.saldo_akhir
                    COALESCE(f.n_saldo_akhir, 0) n_saldo_akhir,
                    cc.e_color_name,
                    ss.e_remark AS e_size_remark,
                    d.id AS id_spmb_item
                FROM
                    tm_sjp_item a
                JOIN tm_sjp b ON
                    b.id = a.id_document
                JOIN tr_product_base c ON
                    a.id_product = c.id
                JOIN tr_satuan s ON
                    s.i_satuan_code = c.i_satuan_code
                    AND c.id_company = s.id_company
                JOIN tm_spmb_item d ON
                    (b.id_document_reff = d.id_document)
                    AND (d.id_product = a.id_product)
                JOIN tm_spmb e ON (e.id = d.id_document)
                LEFT JOIN f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagianpusat') f ON 
                    (f.id_product_base = c.id AND c.id_company = f.id_company) 
                LEFT JOIN tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
                LEFT JOIN tr_size ss ON ss.id = c.id_size
                WHERE a.n_quantity > 0 AND
                    b.id = '$id') a
                ORDER BY id_spmb_item";*/
    
        $sql = "SELECT * FROM (
            SELECT DISTINCT ON (a.id_product) 
                b.id, a.id as iditem, b.id_company, b.i_document, b.id_document_reff,
                a.id_product, c.i_product_base, c.e_product_basename, e_satuan_name,
                e.n_acc AS nquantity_permintaan, e.n_sisa AS nquantity_pemenuhan,
                a.n_quantity, a.n_quantity_receive, e.v_price, a.e_remark,
                COALESCE(g.n_saldo_akhir, 0) n_saldo_akhir, h.e_color_name,
                i.e_remark AS e_size_remark, e.id AS id_spmb_item,
                sum(e.n_acc - COALESCE(x.n_quantity, x.n_quantity_receive, 0)) AS sisa_deliver
            FROM tm_sjp_item a
            INNER JOIN tm_sjp b ON b.id = a.id_document
            INNER JOIN tr_product_base c  ON a.id_product = c.id
            INNER JOIN tr_satuan d ON (d.i_satuan_code = c.i_satuan_code AND c.id_company = d.id_company)
            INNER JOIN tm_spmb_item e ON (b.id_document_reff = e.id_document) AND (e.id_product = a.id_product)
            INNER JOIN tm_spmb f ON (f.id = e.id_document)
            LEFT JOIN f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagianpusat') g ON (g.id_product_base = c.id AND c.id_company = g.id_company)
            LEFT JOIN tr_color h ON (h.i_color = c.i_color AND h.id_company = c.id_company)
            LEFT JOIN tr_size i ON i.id = c.id_size
            LEFT JOIN (
                SELECT a.id_document_reff, id_product, sum(n_quantity) AS n_quantity, sum(n_quantity_receive) as n_quantity_receive
                FROM tm_sjp_item a 
                INNER JOIN tm_sjp b ON a.id_document = b.id 
                WHERE b.i_status IN ('1', '2', '3', '6')
                AND b.id <> '$id'
                GROUP BY 1,2
            ) x ON (x.id_document_reff = a.id_document_reff AND a.id_product = x.id_product)
            WHERE a.n_quantity > 0
            AND b.id = '$id'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,16,17,18,19
        ) a 
        ORDER BY id_spmb_item";

        return $this->db->query($sql, FALSE);
    }

    public function baca_detail_grouped($id,$d_document=null)
    {
        if ($d_document!=null || $d_document!='') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)).'-01';
            $dto = date('Y-m-t', strtotime($d_document));
        }else{
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        $ibagianpusat = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id_company = '$this->id_company' AND i_type = '04' AND f_pusat = 't'", FALSE)->row()->i_bagian;

        $sql = <<<SQL
                SELECT
                    b.id_company,
                    b.i_document,
                    b.id_document_reff,
                    c.i_product_base,
                    c.e_product_basename,
                    e_satuan_name,
                    d.v_price,
                    COALESCE(f.n_saldo_akhir, 0) saldo_akhir,
                    SUM(a.n_quantity) AS n_quantity,
                    STRING_AGG(CASE WHEN a.e_remark <> '' THEN a.e_remark END, ', ') AS e_remark,
                    STRING_AGG(concat(a.n_quantity, ' ', r.e_color_name), ', ') AS e_color_name
                FROM tm_sjp_item a
                INNER JOIN tm_sjp b ON b.id = a.id_document
                INNER JOIN tr_product_base c ON a.id_product = c.id
                INNER JOIN tr_satuan s ON s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company
                INNER JOIN tm_spmb_item d ON (b.id_document_reff = d.id_document) AND (d.id_product = a.id_product)
                INNER JOIN tm_spmb e ON (e.id = d.id_document)
                LEFT JOIN f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$ibagianpusat') f 
                    ON (f.id_product_base = c.id AND c.id_company = f.id_company) 
                LEFT JOIN tr_color r ON r.i_color = c.i_color AND r.id_company = c.id_company
                WHERE b.id = '$id'
                GROUP BY 1,2,3,4,5,6,7,8
        SQL;

        return $this->db->query($sql, FALSE);
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $isjp, $datedocument, $ibagian, $ireferensi, $idarea, $eremark, $totalharga)
    {
        $data = array(
            'id_company'            => $this->company,
            'i_document'            => $isjp,
            'd_document'            => $datedocument,
            'id_bagian'              => $ibagian,
            'id_document_reff'      => $ireferensi,
            'id_area'               => $idarea,
            'e_remark'              => $eremark,
            'v_total_harga'         => $totalharga,
            'd_update'              => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_sjp', $data);
    }

    /*----------  DELETE DETAIL SAAT UPDATE  ----------*/

    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_sjp_item');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function cekStokProductMaterial($id)
    {
        $getData = $this->db->query("
            SELECT b.i_bagian, a.id_jenis_barang_keluar, d_document
            FROM tm_sjp a
            INNER JOIN tr_bagian b ON a.id_bagian = b.id
            WHERE a.id = $id
        ")->row();

        $ibagian = $getData->i_bagian;
        $jenis_barang = $getData->id_jenis_barang_keluar;
        $d_document = $getData->d_document;

        $idcompany = $this->session->userdata('id_company');
        $today = $d_document;
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        /* if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        } */

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            SELECT a.id_product as id_product_base, a.n_quantity, b.i_product_base
            FROM tm_sjp_item a
            INNER JOIN tr_product_base b ON a.id_product =  b.id
            WHERE a.id_document = $id")->result();

        foreach($list_product as $product) {

            /** AMBIL SALDO AKHIR PRODUCT */
            $cek_saldo_product = $this->db->query("
                SELECT CASE WHEN $jenis_barang = 1 THEN n_saldo_akhir ELSE n_saldo_akhir_gradeb END AS n_saldo_akhir 
                FROM produksi.f_mutasi_stock_gudang_jadi_git($idcompany, '$periode', '9999-09-09', '9999-09-09', '$jangkaawal', '$today', '$ibagian')
                WHERE id_product_base = '$product->id_product_base'
            ")->row();

            /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($product->n_quantity > $cek_saldo_product->n_saldo_akhir) {
                return $product->i_product_base;
            } 
        }

        return true;
    }

    public function cekStokSisa($id)
    {
        $list_product = $this->db->query("
            SELECT a.id_product as id_product_base, a.n_quantity, b.i_product_base, a.id_document_reff
            FROM tm_sjp_item a
            INNER JOIN tr_product_base b ON a.id_product =  b.id
            WHERE a.id_document = $id")->result();

        foreach($list_product as $product) {

            /** AMBIL SISA PRODUCT */
            $cek_sisa = $this->db->query("
                SELECT a.id_document_reff, a.id_product, sum(c.n_acc - COALESCE(a.n_quantity,0)) AS n_quantity
                FROM tm_sjp_item a 
                INNER JOIN tm_sjp b ON a.id_document = b.id 
                INNER JOIN tm_spmb_item c ON (a.id_document_reff = c.id_document AND a.id_product = c.id_product)
                WHERE b.i_status IN ('1', '2', '3', '6')
                AND c.id_document = $product->id_document_reff
                AND a.id_document <> $id
                AND a.id_product = '$product->id_product_base'
                GROUP BY 1,2
            ");

            // JIKA TERDAPAT DATA DIDOKUMEN LAIN CEK APAKAH MELEBIHI QUANTITY SISA
            if ($cek_sisa->num_rows() > 0) {

                $sisa = $cek_sisa->row();
                /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
                if ($product->n_quantity > $sisa->n_quantity) {
                    return $product->i_product_base;
                } 
            }
        }

        return true;
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_sjp a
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
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {

                    /** support RFID, update sisa dinonaktifkan */
                    if (!$this->M_custom->is_rfid()) {
                        $this->updatesisa($id);

                        /** update status receive */
                        $this->update_status_receive($id, $istatus);
                    }
                    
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
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sjp');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }

        $this->db->where('id', $id);
        $this->db->update('tm_sjp', $data);
    }

    public function changestatus_receive($id, $istatus)
    {
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan_receive, coalesce(max(b.n_urut),1) as n_urut from tm_sjp a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();

            if ($istatus == '3') {
                if ($awal->i_approve_urutan_receive - 1 == 0) {
                    $data = array(
                        'i_status_receive'  => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan_receive'  => $awal->i_approve_urutan_receive - 1,
                    );
                }
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan_receive + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status_receive'  => $istatus,
                        'i_approve_urutan_receive'  => $awal->i_approve_urutan_receive + 1,                        
                        'd_receive' => $now,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan_receive'  => $awal->i_approve_urutan_receive + 1,
                    );
                }
                $this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sjp');", FALSE);
            }
        } else {
            $data = array(
                'i_status_receive'  => $istatus,
            );
        }

        $this->db->where('id', $id);
        $this->db->update('tm_sjp', $data);
    }

    /*----------  END UPDATE STATUS DOKUMEN  ----------*/

    /*----------  UPDATE SISA  ----------*/

    public function updatesisa($id)
    {
        $query = $this->db->query("
            SELECT 
                id_document, 
                id_product, 
                n_quantity, 
                n_quantity_receive, 
                id_document_reff
            FROM 
                tm_sjp_item
            WHERE 
                id_document = '$id' 
            ", FALSE);
        
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                $nsisa = $this->db->query("
                    SELECT
                        n_sisa
                    FROM
                        tm_spmb_item
                    WHERE
                        id_document     = '$key->id_document_reff'
                        AND id_product  = '$key->id_product'
                        AND id_company  = '$this->company'
                        AND n_sisa >= '$key->n_quantity'
                ", FALSE);

                if ($nsisa->num_rows() > 0) {
                    $this->db->query("
                    UPDATE
                        tm_spmb_item
                    SET
                        n_sisa = n_sisa - $key->n_quantity
                    WHERE
                        id_document     = '$key->id_document_reff'
                        AND id_product  = '$key->id_product'
                        AND id_company  = '$this->company'
                        AND n_sisa >= '$key->n_quantity'
                    ", FALSE);
                } else {
                    die();
                }
            }
        }
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function updatestatus($id)
    {
        $data = array(
            'i_status'  => '6',
            'e_approve' => $this->username,
            'd_approve' => date('Y-m-d'),
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $this->company);
        $this->db->update('tm_sjp', $data);
    }

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint($id)
    {
        $this->db->query("
            UPDATE tm_sjp SET n_print = n_print + 1 WHERE id = $id
        ", FALSE);
    }

    public function verifikasi_barcode($id, $id_reff=null)
    {
        $sql = "SELECT b.*, a.id_product_base, a.id_product_wip
                FROM tr_proses a
                INNER JOIN tr_proses_detail b ON b.id = a.id
                INNER JOIN (
                    SELECT a.id, b.id, b.id_barcodes, i_status
                    FROM tm_masuk_gudang_jadi_item b
                    INNER JOIN tm_masuk_gudang_jadi a ON a.id = b.id_document 
                    WHERE 
                        a.i_status = '6'
                        AND id_barcodes IS NOT NULL
                        AND '$id' = ANY(id_barcodes)
                ) g ON b.id = ANY(id_barcodes)
                WHERE b.id='$id'";

        return $this->db->query($sql); 
    }

    public function get_status_document_reference($id_reff) 
    {
        $sql = "SELECT a.id, a.i_document, a.i_status
                FROM tm_sjp a
                INNER JOIN tm_sjp_item b ON b.id_document = a.id
                WHERE a.id_document_reff = '$id_reff'
                    AND i_status NOT IN ('5', '9')";

        return $this->db->query($sql);
    }

    public function receive_save($id, $d_receive, $data_item, $totalhargareceive)
    {
        $data = [
            'i_status_receive' => '6',
            'd_receive' => $d_receive,
            'v_total_harga_receive' => $totalhargareceive,
            'd_update' => 'NOW()',
        ];       
        $this->db->where('id', $id);
        $this->db->update('tm_sjp', $data);
        
        foreach ($data_item as $row) {
            $dataitem = [
                'n_quantity_receive' => $row->nquantityreceive,
            ];
            $this->db->where('id', $row->id_item);
            $this->db->where('id_document', $row->id);
            $this->db->update('tm_sjp_item', $dataitem);

            
            // AMBIL VALUE N DELIVER SAAT INI
            $n_deliver = $this->db->query("
                SELECT coalesce(n_deliver,0) as n_deliver FROM tm_spmb_item WHERE id = $row->id_spmb_item
            ")->row()->n_deliver;

            // UPDATE N DELIVER SPMB
            $new_n_deliver = $n_deliver + $row->nquantityreceive;

            $dataitem = [
                'n_deliver' => $new_n_deliver,
            ];
            $this->db->where('id', $row->id_spmb_item);
            $this->db->update('tm_spmb_item', $dataitem);
        }

    }

    public function receive_save_rfid($id, $d_receive, $data_item, $totalhargareceive)
    {
        $data = [
            // 'd_receive' => $d_receive, // tanggal diisi ketika sudah approve terima barang
            'v_total_harga_receive' => $totalhargareceive,
            'd_update' => 'NOW()',            
            'i_status_receive' => 15, // set ke wait for scan
        ];       
        $this->db->where('id', $id);
        $this->db->update('tm_sjp', $data);
        
        foreach ($data_item as $row) {
            $dataitem = [
                'n_quantity_receive' => $row->nquantityreceive,
            ];
            $this->db->where('id', $row->id_item);
            $this->db->where('id_document', $row->id);
            $this->db->update('tm_sjp_item', $dataitem);
        }
    }

    public function get_company()
    {
        $sql = "SELECT * FROM public.company WHERE id = $this->id_company";
        return $this->db->query($sql);
    }

    public function get_customer($id)
    {
        $sql = "SELECT * FROM tr_customer WHERE id = $id";
        return $this->db->query($sql);
    }

    public function running_number($tgl, $id_bagian) {        
        $tanggal = date('Y-m-d', strtotime($tgl));
        $periode = date('ym', strtotime($tanggal));

        /** tentukan prefix berdasarkan bagian yang dituju */
        $kode = 'SJP';

        $sql = <<<SQL
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM tm_sjp
                    WHERE id_bagian = '$id_bagian'
                    AND id_company = $this->id_company
                    AND to_char(d_document, 'yymm') = '$periode'
                    AND i_status <> '5'
                    AND i_document LIKE '%$kode%';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        $kode_lokasi = $this->session->userdata('short');
        $generated = $kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);

        return $generated;
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function update_status_receive($id, $i_status)
    {
        $data = [
            'i_status_receive' => $i_status
        ];
        $this->db->where('id', $id);
        $this->db->update('tm_sjp', $data);
    }

}
/* End of file Mmaster.php */