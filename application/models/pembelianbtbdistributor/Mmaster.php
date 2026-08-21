<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    public $table_header = 'tm_btb_distributor';
    public $table_item = 'tm_btb_distributor_item';

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->id_company;

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
        } else {
            $dfrom = date('Y-m-01');
            $dto   = date('Y-m-d');
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    DISTINCT
                    0 AS no,
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    c.i_document AS i_document_ref,
                    to_char(c.d_document, 'dd-mm-yyyy') AS d_document_ref,
                    s.e_supplier_name,
                    a.i_sj_supplier,
                    a.e_remark,
                    a.i_status,
                    e_status_name,
                    label_color,
                    g.i_level,
                    l.e_level_name,
                    p.e_departement_name,
                    k.id_closing,
                    ab.e_bagian_name
                FROM $this->table_header a
                INNER JOIN tr_bagian ab ON ab.i_bagian = a.i_bagian AND ab.id_company = a.id_company
                INNER JOIN $this->table_item b ON (b.id_document = a.id)
                INNER JOIN tm_opbb_distributor_item d ON (d.id_document = b.id_op_distributor AND d.id_product = b.id_product)
                INNER JOIN tm_opbb_distributor c ON c.id = d.id_document
                INNER JOIN tr_status_document f ON (f.i_status = a.i_status)
                LEFT JOIN tr_menu_approve g ON (a.i_approve_urutan = g.n_urut AND g.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l ON (g.i_level = l.i_level)
                LEFT join public.tr_departement p on (p.i_departement = g.i_departement)
                LEFT JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company
                LEFT JOIN public.tm_menu gg ON gg.i_menu = '$i_menu'
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.i_status <> '5'
                    AND a.id_company = '$idcompany'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'                        
                                            AND id_company = $this->id_company
                                            AND username = '$this->username'
                                            )
                ORDER BY a.id DESC
            )
            SELECT "no", id, i_document, d_document, i_document_ref, d_document_ref, e_supplier_name, i_sj_supplier, e_remark, i_status, e_status_name, label_color, i_level, e_level_name, e_departement_name, id_closing, e_bagian_name
            FROM CTE a
            ORDER by CASE WHEN i_status='2' THEN 0 ELSE 1 END, id desc
        SQL;
        
        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $departemen = ($data['e_departement_name']==null) ? $data['e_bagian_name'] : $data['e_departement_name'] ;
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name']. ' ' . $departemen;
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) use ($folder, $i_menu, $dfrom, $dto) {
            $id = trim($data['id']);
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];            
            $id_closing = $data['id_closing'];            
            
            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 5) && $i_status == '6') {                    
                    $data .= "<a href=\"#\" title='Print BTB' onclick='printnonharga(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-success mr-3'></i></a>";
                }

                if (check_role($i_menu, 5) && $i_status != '9') {
                    $data .= "<a href=\"#\" title='Print STB' onclick='printstb(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-info mr-3'></i></a>";
                }
    
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }
    
                // if (check_role($i_menu, 3) && ($i_status != '1' && $i_status != '7' && $i_status != '9')) {
                //     $data .= "<a href=\"#\" title='Edit SJ Supplier' onclick='show(\"$folder/cform/edit_sj/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg text-primary mr-3'></i></a>";
                // }
                                
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger mr-3'></i></a>";
                }

            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('id_closing');
        $datatables->hide('e_bagian_name');

        return $datatables->generate();
    }

    function dataop($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        /** filter user cover */
        $where_bagian_cover = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            WITH CTE AS (
                    SELECT
                        DISTINCT 0 AS NO,
                        a.id,
                        a.i_document,
                        to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                        s.e_supplier_name,
                        STRING_AGG(DISTINCT 
                            c.i_product_base, ', ' ORDER BY i_product_base ASC
                        ) AS i_product_base,
                        STRING_AGG(
                            DISTINCT ''||concat(c.e_product_basename, ' - ', ca.e_color_name, ' - ', cb.e_size_name)|| ' ~ Sisa OP : ' || n_quantity - COALESCE(qty_btb, 0) || '', '| ' ORDER BY ''||concat(c.e_product_basename, ' - ', ca.e_color_name, ' - ', cb.e_size_name)|| ' ~ Sisa OP : ' || n_quantity - COALESCE(qty_btb, 0) || '' ASC 
                        ) AS e_product_basename,
                        sum(n_quantity) AS qty,
                        sum(n_quantity-COALESCE(qty_btb, 0)) AS sisa,
                        a.e_remark,
                        k.id_closing
                    FROM tm_opbb_distributor a
                    INNER JOIN tm_opbb_distributor_item b ON (b.id_document = a.id)	
                    INNER JOIN tr_product_base c ON c.id = b.id_product	
                    INNER JOIN tr_color ca ON ca.i_color = c.i_color AND ca.id_company = c.id_company
                    INNER JOIN tr_size cb ON cb.id = c.id_size 
                    INNER JOIN tr_bagian ad ON ad.i_bagian = a.i_bagian AND ad.id_company = a.id_company
                    LEFT JOIN (
                        SELECT
                            id_op_distributor,
                            id_product,
                            sum(n_quantity)AS qty_btb
                        FROM tm_btb_distributor_item a
                        INNER JOIN tm_btb_distributor b ON a.id_document = b.id
                        WHERE b.id_company = $this->id_company AND b.i_status IN ('1', '2', '3', '6')
                        GROUP BY 1, 2			
                    ) d ON (d.id_product = b.id_product AND d.id_op_distributor = b.id_document)	
                    LEFT JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company	
                    LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')	
                    LEFT JOIN (
                        SELECT
                            b.id_closing,
                            id_closing_transaction,
                            a.i_periode,
                            b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))	
                    WHERE
                        a.i_status = '6'
                        AND (b.n_quantity - COALESCE(qty_btb, 0)) > 0
                        AND a.id_company = $this->id_company
                        /* AND a.d_deliv::date > now()::date */ /** batas pemenuhan */
                        $where $where_bagian_cover
                    GROUP BY 2,3,4,5,6,a.e_remark, s.e_supplier_name,k.id_closing
                    ORDER BY 3 DESC
        )
        SELECT 
            NO, id, id_spmb, i_document, d_document, e_supplier_name, i_product_base, e_product_basename, qty, sisa, e_remark, id_closing
        FROM CTE
        WHERE sisa > 0
        SQL;
        
        $datatables->query($sql, FALSE);

        // $datatables->edit('i_material_supplier', function ($data) {
        //     $kode_material = preg_replace('/(.+?),(.+?),(.+?),(.+?),(.+?),/', '$1,$2,$3,$4,$5<br>', $data['i_material_supplier']);
        //     return '<span>' .str_replace(",", "<br>", $kode_material). '</span>';
        // });

        $datatables->edit('e_product_basename', function ($data) {
            $nama = str_replace("|", "<br>", $data['e_product_basename']);
            return "<span>$nama</span>";
        });

        $datatables->add('action', function ($data) use ($folder, $i_menu, $dfrom, $dto) {
            $id = trim($data['id']);
            $id_closing = $data['id_closing'];
            $data = '';
            if (check_role($i_menu, 1) && $id_closing == null) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambah/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    function dataop_distributor($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        /** filter user cover */
        $where_bagian_cover = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    DISTINCT 0 AS NO,
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    ad.e_bagian_name,
                    s.e_supplier_name,		
                    a.e_remark,
                    to_char(a.d_batas_pemenuhan, 'dd-mm-yyyy') AS d_batas_pemenuhan,
                    k.id_closing,
                    sum(b.n_quantity) AS quantity,
                    sum(b.n_quantity - COALESCE(d.qty_btb, 0)) AS quantity_sisa
                FROM tm_opbb_distributor a
                INNER JOIN tm_opbb_distributor_item b ON (b.id_document = a.id)	
                INNER JOIN tr_product_base c ON c.id = b.id_product	
                INNER JOIN tr_color ca ON ca.i_color = c.i_color AND ca.id_company = c.id_company
                INNER JOIN tr_size cb ON cb.id = c.id_size 
                INNER JOIN tr_bagian ad ON ad.i_bagian = a.i_bagian AND ad.id_company = a.id_company
                LEFT JOIN (	
                    SELECT
                        id_op_distributor,
                        id_product,
                        sum(n_quantity) AS qty_btb
                    FROM produksi.tm_btb_distributor_item a
                    INNER JOIN tm_btb_distributor b ON a.id_document = b.id
                    WHERE b.id_company = $this->id_company AND b.i_status IN ('1', '2', '3', '6')
                    GROUP BY 1, 2	
                ) d ON (d.id_product = b.id_product AND d.id_op_distributor = b.id_document)	
                LEFT JOIN tr_supplier s ON s.i_supplier = a.i_supplier AND s.id_company = a.id_company	
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')	
                LEFT JOIN (
                    SELECT
                        b.id_closing,
                        id_closing_transaction,
                        a.i_periode,
                        b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))	
            WHERE
                        a.i_status = '6'
                        AND (b.n_quantity - COALESCE(qty_btb, 0)) > 0
                        AND a.id_company = $this->id_company
                        /* AND a.d_deliv::date > now()::date */ /** batas pemenuhan */
                        $where $where_bagian_cover
                    GROUP BY 1,2,3,4,5,6,7,8,9
                    ORDER BY 4 DESC
            )
            SELECT 
                NO, id, i_document, d_document, e_supplier_name, e_remark, d_batas_pemenuhan, quantity, quantity_sisa, id_closing
            FROM CTE
            WHERE quantity_sisa > 0
        SQL;
        
        $datatables->query($sql, FALSE);

        $datatables->add('action', function ($data) use ($folder, $i_menu, $dfrom, $dto) {
            $id = trim($data['id']);
            $id_closing = $data['id_closing'];
            $data = '';
            if (check_role($i_menu, 1) && $id_closing == null) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambah/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    function dataoptransfer($i_menu, $folder, $dfrom, $dto, $fwarna)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $where_warna = "";
        if($fwarna == 't') {
            $where_warna = "AND g.f_warna = 't'";
        } else {
            $where_warna = "AND g.f_warna = 'f'";
        }

        /** filter user cover */
        $where_bagian_cover = "AND g.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH cte AS (
                SELECT 
                    a.id, 
                    a.d_document , 
                    a.i_document,
                    e.i_referensi,
                    a.id_customer,
                    c.name as e_supplier, 
                    a.e_remark,
                    d.i_product_base,
                    g.id_company_from,
                    SUM(b.n_quantity) AS n_order
                FROM produksi.tm_sj a
                INNER JOIN produksi.tm_sj_item b ON a.id = b.id_document
                INNER JOIN public.company c ON a.id_company = c.id
                INNER JOIN produksi.tr_product_base d ON b.id_product = d.id
                INNER JOIN produksi.tm_spb e ON a.id_document_reff = e.id
                inner join produksi.tr_customer f on f.id = a.id_customer
                inner join produksi.tr_customer_transfer g on g.id_company_from = $this->id_company and g.id_customer = a.id_customer
                WHERE g.id_company_from = $this->id_company $where_warna
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,8,9
            )
            SELECT id, id_customer, i_document, to_char(d_document, 'DD-MM-YYYY') AS d_document, i_referensi, id_op, e_supplier, e_remark, n_kirim, k.id_closing, LEAST(
                    n_kirim,
                    GREATEST(
                        n_sisa_order - 
                        COALESCE(
                            SUM(n_kirim) OVER (
                                PARTITION BY i_referensi
                                ORDER BY i_referensi, d_document, i_document
                                ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                            ),
                            0
                        ),
                        0
                    )
                ) AS n_sisa_order, produk_produksi, produk_dist 
            FROM (
                SELECT a.id, a.id_customer, a.i_document, a.d_document, a.i_referensi, e.id as id_op, a.e_supplier, a.e_remark, sum(a.n_order) AS n_kirim, n_order_sisa, greatest(sum(COALESCE (n_order_sisa,0)),0) AS n_sisa_order, count(a.n_order) AS produk_produksi, count(b.*) AS produk_dist
                FROM cte a
                LEFT JOIN (SELECT DISTINCT i_product_base, id_company FROM tr_product_base) b ON b.i_product_base = a.i_product_base AND b.id_company = a.id_company_from
                LEFT JOIN (
                    SELECT a.id, a.id_company, a.i_document, a.i_supplier, sum(b.n_quantity) - sum(COALESCE (e.n_deliver,0)) AS n_order_sisa
                    FROM tm_opbb_distributor a
                    INNER JOIN tm_opbb_distributor_item b ON (b.id_document = a.id) 
                    LEFT JOIN (	
                        SELECT b.id_op_distributor, c.i_document, a.id_company, a.i_supplier, b.id_product, sum(b.n_quantity) AS n_deliver
                        FROM tm_btb_distributor a
                        INNER JOIN tm_btb_distributor_item b ON (b.id_document = a.id)
                        INNER JOIN tm_opbb_distributor c ON (c.id = b.id_op_distributor)
                        WHERE a.i_status in('1','2','3','6') AND a.id_company = $this->id_company AND to_char(c.d_document, 'yyyymm') >= to_char((current_date - INTERVAL '1 month')::date, 'yyyymm')
                        GROUP BY 1,2,3,4,5
                        ORDER BY 1,3,4,5
                    ) e ON (e.id_op_distributor = a.id AND a.id_company = e.id_company AND e.i_supplier = a.i_supplier AND b.id_product = e.id_product)
                    WHERE a.id_company = $this->id_company AND a.i_status in('1','2','3','6') AND to_char(a.d_document, 'yyyymm') >= to_char((current_date - INTERVAL '1 month')::date, 'yyyymm')
                    GROUP BY 1,2,3,4
                ) e ON (e.i_document = a.i_referensi AND e.id_company = a.id_company_from)
                WHERE a.id_company_from = $this->id_company $where
                AND NOT EXISTS (SELECT btb.i_sj_supplier FROM tm_btb_distributor btb inner join tm_btb_distributor_item btbi on btbi.id_document = btb.id WHERE btb.i_sj_supplier = a.i_document and btb.i_status in('1','2','3','6') and btb.id_company = $this->id_company)
                GROUP BY 1,2,3,4,5,6,7,8,n_order_sisa   
            ) x 
            LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT
                    b.id_closing,
                    id_closing_transaction,
                    a.i_periode,
                    b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(x.d_document, 'yyyymm'))
            ORDER BY i_referensi, d_document, i_document
        ", FALSE);

        $datatables->add('action', function ($data) use($folder, $dfrom, $dto, $fwarna) {
            $id              = trim($data['id']);
            $id_op              = trim($data['id_op']);
            $id_customer     = trim($data['id_customer']);
            $produk_produksi = $data['produk_produksi'];
            $produk_dist     = $data['produk_dist'];
            $i_referensi_op     = $data['i_referensi'];
            $i_document_sj     = $data['i_document'];
            $n_kirim         = $data['n_kirim'];
            $n_sisa_order    = $data['n_sisa_order'];
            $id_closing      = $data['id_closing'];
            // buat wrapper div
            $html  = "<div class='action-cell'>";
            $html .= "<a href=\"#\" title='Detail' onclick='showModal(\"$folder\",$id,$id_customer,\"$fwarna\"); return false;'>
                        <i class='fa-lg ti-eye text-success mr-2'></i>
                    </a>";

            if (check_role($this->i_menu, 1) && $id_closing == null) {
                if ($produk_produksi == $produk_dist && $i_referensi_op != '' && $n_kirim <= $n_sisa_order) {
                    $html .= <<<HTML
                    <label class="custom-control custom-checkbox mb-0 mr-0">
                        <input type="checkbox" name="items[$id][chk]" id="chk$id" data-id="$id" data-id_customer="$id_customer" 
                            class="custom-control-input cekbok">
                        <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                        <input name="items[$id][id_sj]" value="$id" type="hidden">
                        <input name="items[$id][id_op]" value="$id_op" type="hidden">
                        <input name="items[$id][id_customer]" value="$id_customer" type="hidden">
                        <input name="items[$id][i_referensi_op]" value="$i_referensi_op" type="hidden">
                        <input name="items[$id][i_document_sj]" value="$i_document_sj" type="hidden">
                        <input name="items[$id][f_warna]" value="$fwarna" type="hidden">
                    </label>
                    </div>
                    HTML;
                }
            }

            $html .= "</div>";
            return $html;
        });
        $datatables->hide('id');
        $datatables->hide('id_op');
        $datatables->hide('produk_produksi');
        $datatables->hide('produk_dist');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function gudang()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name');
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata("id_company"));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */

        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement, a.f_pusat, r.e_area AS e_area_name FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            LEFT JOIN tr_lokasi s ON (s.i_lokasi = a.i_lokasi AND a.id_company = s.id_company)
            LEFT JOIN tr_area r ON (r.id = s.id_area)
			WHERE a.f_status = 't' AND a.f_pusat = TRUE AND a.i_type = '04' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST LIMIT 1
        ", false);
    }

    public function getdataop($id)
    {
        $sql = <<<SQL
            SELECT DISTINCT 
                a.id,
                a.i_document,
                b.id_spmb,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                COALESCE(c.i_document, c2.i_document) AS i_document_ref,
                to_char(COALESCE(c.d_document, c2.d_document), 'dd-mm-yyyy') AS d_document_ref,
                a.i_supplier,
                e.e_supplier_name,
                d.i_bagian,
                f.e_area,
                a.e_remark AS e_remark_op
            FROM tm_opbb_distributor a
            INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
            LEFT JOIN tm_spmb c ON c.id = b.id_spmb
            LEFT JOIN tm_spb c2 ON c2.id = b.id_spb
            LEFT JOIN tr_bagian c3 ON c3.i_bagian = c2.i_bagian AND c3.id_company = c2.id_company
            INNER JOIN tr_bagian d ON d.id = COALESCE(c.id_bagian, c3.id)
            LEFT JOIN tr_lokasi s ON (s.i_lokasi = d.i_lokasi AND d.id_company = s.id_company)
            INNER JOIN tr_supplier e ON e.i_supplier = a.i_supplier	AND e.id_company = a.id_company
            LEFT JOIN tr_area f ON f.id = COALESCE(s.id_area, c.id_area, c2.id_area)
            WHERE a.id = $id AND a.i_status = '6'
        SQL;
        
        return $this->db->query($sql);
    }

    public function getdataopitem($id)
    {
        $sql = <<<SQL
            SELECT
                c.e_bagian_name,
                b.id_product,
                d.i_product_base,
                d.e_product_basename,
                da.e_color_name,
                db.e_size_name,
                concat (d.e_product_basename, ' - ', da.e_color_name, ' - ', db.e_size_name) AS e_product,
                (b.n_quantity - COALESCE (g.n_quantity, 0)) AS n_sisa,
                v_price,
                b.i_satuan_code,
                e.e_satuan_name
            FROM tm_opbb_distributor a
            INNER JOIN tm_opbb_distributor_item b ON (b.id_document = a.id)
            INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
            INNER JOIN tr_product_base d ON d.id = b.id_product 
            INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company 
            INNER JOIN tr_size db ON db.id = d.id_size 
            LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company 
            LEFT JOIN (
                SELECT
                    b.id_op_distributor,
                    b.id_product,
                    a.id_company,
                    sum(b.n_quantity) AS n_quantity
                FROM tm_btb_distributor a
                INNER JOIN tm_btb_distributor_item b ON (b.id_document = a.id)
                WHERE a.i_status IN ('1', '2', '3', '6') AND a.id_company = $this->id_company
                GROUP BY 1, 2, 3
                ORDER BY 1
            ) g ON (g.id_op_distributor = b.id_document 
                    AND g.id_product = b.id_product
            )	 
            WHERE a.id = $id
                AND a.i_status = '6'
                AND (b.n_quantity - COALESCE (g.n_quantity, 0)) > 0
            ORDER BY b.id ASC
        SQL;
        return $this->db->query($sql);
    }   

    public function get_data_sj($id, $id_customer)
    {
        $sql = "SELECT d.i_bagian || ' - ' || d.e_bagian_name as e_bagian_name, a.id, a.i_document, a.d_document, b.i_referensi, bb.i_supplier, c.name AS supplier, a.e_remark -- VIEW SJ
                FROM produksi.tm_sj a
                INNER JOIN produksi.tm_spb b ON a.id_document_reff = b.id
                INNER JOIN public.company c ON a.id_company = c.id
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian and d.id_company = a.id_company
                LEFT JOIN produksi.tm_opbb_distributor bb ON (b.i_referensi = bb.i_document AND bb.id_company = $this->id_company)
                WHERE a.id IN ($id);
                ";
        return $this->db->query($sql);
    }

    public function get_data_sj_detail($id, $id_customer, $f_warna)
    {
        $where_e_color= '';
        $where_warna= '';
        if($f_warna == 't') {
            $where_e_color = "AND cf.e_color_name = c.e_color_name";
            $where_warna = "AND g.f_warna = 't'";
        } else {
            $where_warna = "AND g.f_warna = 'f'";
        }
        $sql = "SELECT produksi.id_opbb_distributor, b.id as id_product_opbb, b.e_product_basename, b.i_product_base, c.e_color_name, produksi.i_satuan_code, produksi.n_quantity, produksi.v_price, /*produksi.n_diskon1, produksi.n_diskon2, produksi.n_diskon3,*/ produksi.e_remark
        FROM (
            SELECT cc.id as id_opbb_distributor, g.id_company_from, b.i_product_base, b.e_product_basename, a.v_price, a.n_diskon1, a.n_diskon2, a.n_diskon3, ce.id as id_product_opbb, e.i_satuan_code, string_agg(concat(a.n_quantity,' ',c.e_color_name), ', ') as e_remark,
            sum(a.n_quantity) as n_quantity                
            FROM produksi.tm_sj_item a
            inner join produksi.tm_sj ab on ab.id = a.id_document
            INNER JOIN produksi.tm_spb bb ON ab.id_document_reff = bb.id
            inner join produksi.tr_customer f on f.id = ab.id_customer
            INNER JOIN produksi.tr_product_base b ON a.id_product = b.id
            INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            inner join produksi.tr_customer_transfer g on g.id_company_from = $this->id_company and g.id_customer = ab.id_customer
            inner JOIN tm_opbb_distributor cc ON (bb.i_referensi = cc.i_document AND cc.id_company = g.id_company_from)
            inner join produksi.tr_product_base ce on ce.i_product_base = b.i_product_base and ce.id_company = cc.id_company
            INNER JOIN produksi.tr_color cf ON (cf.i_color = ce.i_color AND ce.id_company = cf.id_company $where_e_color)
            inner join tm_opbb_distributor_item cd on cd.id_document = cc.id and cd.id_product = ce.id
            LEFT JOIN tr_satuan e ON e.i_satuan_code = ce.i_satuan_code AND e.id_company = ce.id_company 
            WHERE a.n_quantity > 0 AND a.id_document = $id $where_warna
            group by 1,2,3,4,5,6,7,8,9,10
        ) AS produksi
        LEFT JOIN tr_product_base b ON b.id = produksi.id_product_opbb AND b.id_company = produksi.id_company_from
        left join tr_color c on c.i_color = b.i_color and c.id_company = b.id_company";

        return $this->db->query($sql);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_btb_distributor');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function cek_kode_opbb($id_op)
    {
        $this->db->distinct();
        $this->db->select('a.id_op_distributor');
        $this->db->from('tm_btb_distributor_item a');
        $this->db->join('tm_btb_distributor b', 'b.id = a.id_document', 'inner');
        $this->db->where('a.id_op_distributor', $id_op);
        $this->db->where('b.id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('b.i_status', '5');
        return $this->db->get();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_btb_distributor');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun);
        }
        $kode = 'BTB';
        $query  = $this->db->query("
            SELECT
                max(right(i_document, 6)) AS max
            FROM
                tm_btb_distributor
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND substring(i_document, 1, 3) = '$kode'
            AND id_company = '$this->id_company'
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
        }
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_btb_distributor');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function bagian($cari, $ibagian)
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
        /* return $this->db->query("
            SELECT
                *
            FROM
                tr_bagian
            WHERE
                e_bagian_name ILIKE '%$cari%'
                AND i_type IN (
                SELECT
                    i_type
                FROM
                    tr_bagian
                WHERE
                    i_bagian = '$ibagian')
                AND id_company = '$this->id_company'
                AND id_company = '" . $this->session->userdata('id_company') . "'
        ", FALSE); */
    }

    public function satuan()
    {
        return $this->db->order_by('e_satuan_name', 'ASC')->where('f_status', 't')->where('id_company', $this->session->userdata('id_company'))->get('tr_satuan');
    }

    public function insert_header($i_bagian, $i_document, $d_document, $i_sj_supplier, $d_sj_supplier, $i_supplier, $e_remark, $id = null)
    {
        $data = array(
            'id_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_sj_supplier' => $i_sj_supplier,
            'd_sj_supplier' => $d_sj_supplier,
            'i_supplier' => $i_supplier,
            'e_remark' => $e_remark,
        );

        if($id != null) {
            $data['id'] = $id;
        }
        
        $this->db->insert($this->table_header, $data);
    }

    public function update_header($id, $i_bagian, $i_document, $d_document, $i_sj_supplier, $d_sj_supplier, $i_supplier, $e_remark)
    {
        $data = array(
            'id_company' => $this->id_company,
            // 'i_bagian' => $i_bagian,
            // 'i_document' => $i_document,
            'd_document' => $d_document,
            'i_sj_supplier' => $i_sj_supplier,
            'd_sj_supplier' => $d_sj_supplier,
            'i_supplier' => $i_supplier,
            'e_remark' => $e_remark,
            'd_update' => 'now()'
        );
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function update_sj($id, $isj, $dsj)
    {
        $data = array(
            'i_sj_supplier'     => $isj,
            'd_sj_supplier'     => $dsj,
        );
        $this->db->where('id', $id);
        $this->db->update('tm_btb', $data);
    }

    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_item);
    }

    public function insert_detail($id, $id_op_distributor, $id_spmb=null, $id_product, $i_satuan_code, $n_quantity, $e_remark, $id_spb=null)
    {
        $data = [
            'id_document' => $id,
            'id_op_distributor' => $id_op_distributor,            
            'id_product' => $id_product,
            'i_satuan_code' => $i_satuan_code,
            'n_quantity' => $n_quantity,
            'e_remark' => $e_remark
        ];

        if ((int) $id_spmb > 0) {
            $data['id_spmb'] = $id_spmb;
        }

        if ((int) $id_spb > 0) {
            $data['id_spb'] = $id_spb;
        }

        $this->db->insert($this->table_item, $data);

        $this->db->query("UPDATE tm_opbb_distributor_item SET n_quantity_sisa = n_quantity_sisa - $n_quantity WHERE id = '$id_op_distributor' AND id_product = '$id_product' ");
    }

    public function getdata($id)
    {
        $sql = <<<SQL
            SELECT
                DISTINCT a.id,
                a.i_document,
                a.d_document,
                a.i_supplier,
                g.e_supplier_name,
                a.i_sj_supplier,
                a.d_sj_supplier,
                a.e_remark,
                d.i_document AS i_document_ref,
                d.d_document AS d_document_ref,
                e.i_document AS i_document_spmb,
                e.d_document AS d_document_spmb,
                e2.i_document AS i_document_spb,
                e2.d_document AS d_document_spb,
                c.id_document AS id_op,
                a.i_status,
                a.i_bagian,
                f.e_bagian_name,
                h.e_area,
                d.e_remark AS e_remark_op
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON b.id_document = a.id
            INNER JOIN tm_opbb_distributor_item c ON c.id_document = b.id_op_distributor AND c.id_product = b.id_product
            INNER JOIN tm_opbb_distributor d ON d.id = c.id_document
            LEFT JOIN tm_spmb e ON e.id = c.id_spmb
            LEFT JOIN tm_spb e2 ON e2.id = c.id_spb
            INNER JOIN tr_bagian f ON f.i_bagian = a.i_bagian AND f.id_company = a.id_company
            INNER JOIN tr_supplier g ON g.i_supplier = a.i_supplier AND g.id_company = a.id_company
            INNER JOIN tr_area h ON h.id = COALESCE(e.id_area, e2.id_area)
            WHERE a.id = $id
        SQL;
        
        return $this->db->query($sql, FALSE);
    }

    public function getdataitem_new($id)
    {
        $sql = "
            select
                e_bagian_name,
                a.i_material,
                e_material_name,
                (sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) as n_sisa,
                a.v_price,
                a.id_pp,
                a.i_satuan_code,
                c.e_satuan_name,
                a.e_operator,
                a.n_faktor,
                a.i_satuan_code_konversi as i_satuan_produksi,
                x.e_satuan_name as e_satuan_produksi,
                a.n_toleransi as toleransi,
                CAST((sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) + ((sum(COALESCE (f.n_quantity,0)) - COALESCE (g.n_quantity,0)) * c.n_toleransi / 100) AS decimal(10, 2)) AS maximum,
                b.f_barcode_roll,
                sum(coalesce(f.n_quantity,0)) qty_op,
                n_quantity_eks,
                a.n_quantity,
                a.i_satuan_code_eks,
                a.e_remark,
                z.barcode
            FROM tm_btb_item a
            INNER JOIN tr_material b ON (b.i_material = a.i_material AND a.id_company = b.id_company)
            INNER JOIN tr_satuan c ON (c.i_satuan_code = a.i_satuan_code AND a.id_company = c.id_company)
            INNER JOIN tm_opbb_item f ON 
                (
                    (f.id_op = a.id_op AND a.i_material = f.i_material AND a.id_company = f.id_company) and 
                    (a.id_pp = f.id_pp or a.id_pp isnull)
                )
            INNER JOIN tm_opbb d ON (d.id = f.id_op)
            INNER JOIN tr_bagian e ON (e.i_bagian = d.i_bagian AND d.id_company = e.id_company)            
            LEFT JOIN (
                SELECT b.id_pp, b.id_op, b.i_material, b.id_company, sum(b.n_quantity) AS n_quantity
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id)
                WHERE a.i_status IN ('1', '2', '3', '6') AND a.id <> '$id' AND a.id_company = '27'
                GROUP BY 1,2,3,4
            ) g ON (g.id_pp = f.id_pp AND g.id_op = f.id_op AND f.i_material = g.i_material AND g.id_company = f.id_company)
            LEFT JOIN tr_satuan x ON (x.i_satuan_code = a.i_satuan_code_konversi AND a.id_company = x.id_company)
            left join (
                select a.id_btb, a.i_material,
                    jsonb_agg(jsonb_build_object(
                        'e_satuan_btb_barcode', b.e_satuan_name, 
                        'e_satuan_produksi_barcode', c.e_satuan_name, 
                        'i_satuan_barcode', a.i_satuan_code_barcode, 
                        'i_satuan_btb_barcode', a.i_satuan_code_btb, 
                        'i_satuan_produksi_barcode', a.i_satuan_code_prod, 
                        'i_satuan_text', concat(a.i_satuan_code_barcode, ' - ', d.e_satuan_name),
                        'kode_barcode', convert_barcode_roll(a.id), 
                        'qty_btb', a.n_qty_btb,
                        'qty_produksi', a.n_qty_prod
                    )) AS barcode
                from tm_btb_barcode a
                inner join tr_satuan b on a.i_satuan_code_btb = b.i_satuan_code and a.id_company = b.id_company
                inner join tr_satuan c on a.i_satuan_code_prod = c.i_satuan_code and a.id_company = c.id_company
                inner join tr_satuan d on a.i_satuan_code_barcode = d.i_satuan_code and a.id_company = d.id_company
                group by 1,2
            ) z on (z.i_material = a.i_material and z.id_btb = '$id')
            WHERE a.id_btb = '$id'
            GROUP BY 1,2,3,g.n_quantity,5,6,7,8,9,10,11,12,13,c.n_toleransi,15,17,18,19,20,21
            order by e_material_name
        ";
        
        return $this->db->query($sql);
    }

    public function getdataitem($id)
    {
        /*$sql = <<<SQL
            WITH CTE_SISA AS (
                SELECT
                    b.id AS id_op_distributor,
                    b.id_product,
                    b.id_spmb,
                    b.id_spb,
                    (b.n_quantity - COALESCE (g.n_quantity, 0)) AS n_sisa
                FROM tm_opbb_distributor a
                INNER JOIN tm_opbb_distributor_item b ON (b.id_document = a.id)
                INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_product_base d ON d.id = b.id_product 
                INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company 
                INNER JOIN tr_size db ON db.id = d.id_size 
                LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company 
                LEFT JOIN (
                    SELECT
                        b.id_op_distributor,
                        b.id_spmb,
                        b.id_spb,
                        b.id_product,
                        a.id_company,
                        sum(b.n_quantity) AS n_quantity
                    FROM tm_btb_distributor a
                    INNER JOIN tm_btb_distributor_item b ON (b.id_document = a.id)
                    WHERE a.i_status IN ('1', '2', '3', '6') AND b.id_document <> '$id' AND a.id_company = $this->id_company
                    GROUP BY 1, 2, 3, 4, 5
                ) g ON (g.id_op_distributor = b.id_document AND g.id_product = b.id_product)
                LEFT JOIN $this->table_item h ON h.id_op_distributor = b.id_document AND b.id_product = h.id_product
                WHERE h.id_document = $id
                    AND a.i_status = '6'
                    AND (b.n_quantity - COALESCE (g.n_quantity, 0)) > 0
                ORDER BY b.id DESC
            )
            SELECT a.*, 
                c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name, f.e_satuan_name,
                b.n_quantity - COALESCE(g.n_quantity,0) AS n_sisa
            FROM $this->table_item a
            INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id_op_distributor AND b.id_product = a.id_product
            INNER JOIN tr_product_base c ON c.id = a.id_product
            INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
            INNER JOIN tr_size e ON e.id = c.id_size
            INNER JOIN tr_satuan f ON f.i_satuan_code = c.i_satuan_code AND f.id_company = c.id_company
            LEFT JOIN CTE_SISA g ON g.id_op_distributor = a.id_op_distributor AND g.id_product = a.id_product
            WHERE a.id_document = $id
            ORDER BY a.id ASC
        SQL;*/

        $sql = <<<SQL
            WITH CTE_SISA AS (
                SELECT
                    b.id_op_distributor,
                    b.id_spmb,
                    b.id_spb,
                    b.id_product,
                    a.id_company,
                    sum(b.n_quantity) AS n_quantity
                FROM tm_btb_distributor a
                INNER JOIN tm_btb_distributor_item b ON (b.id_document = a.id)
                WHERE a.i_status IN ('1', '2', '3', '6') AND b.id_document <> '$id' AND a.id_company = $this->id_company
                GROUP BY 1, 2, 3, 4, 5 
            )
            SELECT a.*, 
                c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name, f.e_satuan_name,
                b.n_quantity - COALESCE(g.n_quantity,0) AS n_sisa
            FROM $this->table_item a
            INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id_op_distributor AND b.id_product = a.id_product
            INNER JOIN tr_product_base c ON c.id = a.id_product
            INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
            INNER JOIN tr_size e ON e.id = c.id_size
            INNER JOIN tr_satuan f ON f.i_satuan_code = c.i_satuan_code AND f.id_company = c.id_company
            LEFT JOIN CTE_SISA g ON g.id_op_distributor = a.id_op_distributor AND g.id_product = a.id_product
            WHERE a.id_document = $id
            ORDER BY a.id ASC
        SQL;

        // var_dump($sql);
        
        return $this->db->query($sql);
    }

    public function cetak_btb($idbtb)
    {
        return $this->db->query(
            "SELECT a.id, a.i_btb, to_char(d_btb, 'dd-mm-yyyy') as d_btb, a.i_sj_supplier,  to_char(d_sj_supplier, 'dd-mm-yyyy') as d_sj_supplier  , e_supplier_name, b.i_op
            , c.e_bagian_name , d.e_lokasi_name, sum(e.n_toleransi) AS n_toleransi 
            from tm_btb a 
            inner join (
                select distinct a.id_btb, b.i_op as i_op from tm_btb_item a
                inner join tm_opbb b on (a.id_op = b.id and a.id_company = b.id_company)
                where id_btb = '$idbtb'
            ) as b on (a.id = b.id_btb)
            inner join tr_bagian c on (c.i_bagian = a.i_bagian and a.id_company = c.id_company)
            inner join tr_lokasi d on (c.i_lokasi = d.i_lokasi and c.id_company = d.id_company)
            INNER JOIN tm_btb_item e ON (e.id_btb = a.id)
            where a.id = '$idbtb'
            GROUP BY 1,2,4,4,5,6,7,8,9"
        );
    }

    public function cetak_item_btb($idbtb)
    {
        return $this->db->query(
            "
                select ROW_NUMBER() OVER(order by c.e_material_name) as no, a.i_material, c.e_material_name, b.e_satuan_name , a.n_quantity, a.n_toleransi from tm_btb_item a 
                inner join tr_satuan b on (a.i_satuan_code = b.i_satuan_code and a.id_company = b.id_company)
                inner join tr_material c on (a.i_material = c.i_material and a.id_company = c.id_company)
                where a.id_btb = '$idbtb'
            ",
            FALSE
        );
    }

    public function get_approve($idbtb)
    {
        return $this->db->query("SELECT DISTINCT
                e_approve ||', '|| to_char(d_approve, 'dd FMMonth YYYY') approve
            FROM
                tm_menu_approve
            WHERE
                i_menu = '$this->i_menu' AND i_document = '$idbtb' AND e_database = 'tm_btb'
            ORDER BY
                1 ASC
            ;
        ");
    }

    public function get_sisa($id)
    {
        return $this->db->query(
            "SELECT b.n_quantity, a.n_quantity as n_quantity_pemenuhan, 
                b.n_quantity - COALESCE((
                    SELECT sum(n_quantity) FROM tm_btb aa, tm_btb_item bb 
                    WHERE bb.id_btb = aa.id AND aa.i_status = '6' 
                    AND bb.id_op = b.id_op AND b.i_material = bb.i_material
                    AND aa.id_company = '$this->id_company'
                ),0) AS n_quantity_sisa 
            FROM tm_btb_item a
            INNER JOIN tm_opbb_item b ON (b.id_op = a.id_op AND a.i_material = b.i_material)
            WHERE a.id_btb = '$id';"
        );
    }

    public function statusPrint($id)
    {
        $this->db->select('f_cetak_btb_barcode');
        $this->db->from('tm_btb');
        $this->db->where('id', $id);

        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = @$row->f_cetak_btb_barcode;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }

        $data = array(
            'f_cetak_btb_barcode' => $stat 
        );

        $this->db->where('id', $id);
        $this->db->update('tm_btb', $data);
    }
}

/* End of file Mmaster.php */
