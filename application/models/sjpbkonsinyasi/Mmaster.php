<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

		$datatables = new Datatables(new CodeigniterAdapter);
        
        $sql = "
            select a.id, c.e_bagian_name, a.i_document, to_char(a.d_document, 'dd FMMonth yyyy') as d_document,
            d.i_customer, d.e_customer_name, b.i_document as i_document_order, e_status_name,
            case 
                when a.d_receive is not null then to_char(a.d_receive , 'dd FMMonth yyyy')
                else 'Belum Receive'
            end as d_receive,
            case
                when a.d_update is not null then 'Di Perbaharui ' || to_char(a.d_update , 'dd-mm-yyyy HH24:MI')
                else 'Di Input ' || to_char(a.d_entry , 'dd-mm-yyyy HH24:MI')
            end as e_lastupdate,
            case when a.d_receive is null and a.f_print = false then true else false end as f_edit,
            case when a.d_receive is null and a.f_status = true then true else false end as f_receive, a.f_print, a.id_bagian, a.id_order,
            a.i_status,
            label_color,
            y.i_level,
            y.e_level_name,
            '$i_menu' as i_menu, 
            '$folder' as folder,
            '$dfrom' AS dfrom,
            '$dto' AS dto
            from tm_sjpb a
            inner join tm_order_konsinyasi b on a.id_order = b.id
            left join tr_bagian c on a.id_bagian = c.id
            inner join tr_customer d on a.id_customer = d.id
            inner join tr_status_document e on a.i_status = e.i_status
            left join public.tr_menu_approve x on (a.i_approve_urutan = x.n_urut and x.i_menu = '$i_menu')
            left join public.tr_level y on (x.i_level = y.i_level)
            where a.id_company = '$this->id_company' $and
            order by coalesce(a.d_update,a.d_entry) desc
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom  = $data['dfrom'];
            $dto    = $data['dto'];
            $f_receive    = $data['f_receive'];

            $data   = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                }
            }

            if (check_role($i_menu, 4) && ($i_status == '1')) {
                $data .= "<a href=\"#\" title='Batal' onclick='statuschange_khusus(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
            }

            if (check_role($i_menu, 7) && $i_status == '2') {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
            }

            // receive
            if ($i_status == '6' && $f_receive == 't') {
                $data .= "<a href=\"#\" title='Terima Barang' onclick='show(\"$folder/cform/receive/$id/$dfrom/$dto\",\"#main\");; return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
            }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('f_edit');
        $datatables->hide('f_receive');
        $datatables->hide('f_print');
        $datatables->hide('id_bagian');
        $datatables->hide('id_order');

        return $datatables->generate();
    }

    public function getData($id)
    {
        $sql = "
            select 
                a.id,
                a.i_document,
                a.id_bagian,
                concat(b.i_bagian, ' - ', b.e_bagian_name) as e_bagian_name,
                a.d_document,
                a.id_customer,
                concat(c.i_customer, ' - ', c.e_customer_name) as e_customer_name,
                a.id_order,
                d.i_document as i_document_order,
                a.e_remark,
                a.i_status,
                to_char(d.d_document, 'dd-mm-yyyy') as d_order_konsinyasi
            from tm_sjpb a
            inner join tr_bagian b on a.id_bagian = b.id
            inner join tr_customer c on a.id_customer = c.id 
            inner join tm_order_konsinyasi d on a.id_order = d.id
            where a.id = $id
        ";

        return $this->db->query($sql, FALSE);
    }

    public function getDetail($id)
    {
        $d_jangka_awal = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        $periode = date('Ym', strtotime($dfrom));
        
        $sql = "
            select
                a.id,
                a.id_product,
                concat(e.i_product_base, ' - ', e.e_product_basename, ' - ', f.e_color_name) as e_product_basename,
                (c.n_order - coalesce(d.n_quantity_use,0)) as n_order,
                z.sahir as n_stok,
                a.n_quantity,
                a.e_remark
            from tm_sjpb_item a
            inner join tm_sjpb b on a.id_document = b.id 
            inner join (
                select a.id as id_order_konsinyasi, b.id_product, b.n_order from tm_order_konsinyasi a
                inner join tm_order_konsinyasi_item b on a.id = b.id_order_konsinyasi
                where a.id_company = $this->id_company
            ) c on b.id_order = c.id_order_konsinyasi and a.id_product = c.id_product
            left join (
                select b.id_order, a.id_product, sum(a.n_quantity) as n_quantity_use
                from tm_sjpb_item a
                inner join tm_sjpb b on a.id_document = b.id
                where b.i_status = '6'
                and b.id <> $id
                group by 1,2
            ) d on b.id_order = d.id_order and a.id_product = d.id_product
            inner join tr_product_base e on a.id_product = e.id
            left join tr_color f on e.i_color = f.i_color and e.id_company = f.id_company
            left join (
                select * from f_mutasi_konsinyasi($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', null, '6')
            ) z on a.id_product = z.id_product_base
            where a.id_document = $id
        ";

        return $this->db->query($sql);
    }

    public function getDetailView($id)
    {
        $d_jangka_awal = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        $periode = date('Ym', strtotime($dfrom));

        $sql = "
            select
                a.id,
                a.id_product,
                concat(e.i_product_base, ' - ', e.e_product_basename, ' - ', f.e_color_name) as e_product_basename,
                c.n_order,
                z.sahir as n_stok,
                a.n_quantity,
                coalesce(a.n_quantity_receive,0) as n_quantity_receive,
                a.e_remark
            from tm_sjpb_item a
            inner join tm_sjpb b on a.id_document = b.id 
            inner join (
                select a.id as id_order_konsinyasi, b.id_product, b.n_order from tm_order_konsinyasi a
                inner join tm_order_konsinyasi_item b on a.id = b.id_order_konsinyasi
                where a.id_company = $this->id_company
            ) c on b.id_order = c.id_order_konsinyasi and a.id_product = c.id_product
            left join (
                select b.id_order, a.id_product, sum(a.n_quantity) as n_quantity_use
                from tm_sjpb_item a
                inner join tm_sjpb b on a.id_document = b.id
                where b.i_status = '6'
                and b.id <> $id
                group by 1,2
            ) d on b.id_order = d.id_order and a.id_product = d.id_product
            inner join tr_product_base e on a.id_product = e.id
            left join tr_color f on e.i_color = f.i_color and e.id_company = f.id_company
            left join (
                select * from f_mutasi_konsinyasi($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', null, '6')
            ) z on a.id_product = z.id_product_base
            where a.id_document = $id
        ";

        return $this->db->query($sql);
    }

    public function simpan($id_bagian, $d_document, $i_document, $id_customer, $id_order, $e_remark)
    {
        $data = array(
            'id_company' => $this->id_company,
            'id_bagian' => $id_bagian,
            'd_document' => date('Y-m-d', strtotime($d_document)),
            'i_document' => $i_document,
            'id_order' => $id_order,
            'id_customer' => $id_customer,
            'e_remark' => $e_remark
        );
        $this->db->insert('tm_sjpb', $data);
        return $this->db->insert_id();
    }

    public function simpan_item($id_header, $id_product, $n_quantity, $e_remark)
    {
        $data = array(
            'id_document'   => $id_header,
            'id_product'    => $id_product,
            'n_quantity'    => $n_quantity,
            'e_remark'      => $e_remark,
        );
        $this->db->insert('tm_sjpb_item', $data);
    }


    public function update($id, $id_customer, $id_order, $e_remark)
    {
        $data = array(
            'id_order' => $id_order,
            'id_customer' => $id_customer,
            'e_remark' => $e_remark,
            'd_update' => date('Y-m-d H:i:s')
        );
        $this->db->where('id', $id);
        $this->db->update('tm_sjpb', $data);
    }

    public function deleteItem($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_sjpb_item');
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_sjpb a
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
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sjpb');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_sjpb', $data);
    }

    public function checkSisaOrder($id_item, $id_order)
    {
        $item = $this->db->query("
            select a.id_product, a.n_quantity, b.i_product_base
            from tm_sjpb_item a
            inner join tr_product_base b on a.id_product = b.id
            where a.id = $id_item
        ")->row();

        $id_product = $item->id_product;
        $n_quantity = $item->n_quantity;
        $i_product_base = $item->i_product_base;


        $order = $this->db->query("
            select (a.n_order - coalesce(b.n_quantity_use,0)) as n_sisa from tm_order_konsinyasi_item a
            left join (
                select a.id_order, b.id_product, sum(b.n_quantity) as n_quantity_use from tm_sjpb a
                inner join tm_sjpb_item b on a.id = b.id_document
                where a.id_order = $id_order
                and a.i_status = '6'
                group by 1,2
            ) b on a.id_order_konsinyasi = b.id_order and a.id_product = b.id_product
            where a.id_product = $id_product
            and a.id_order_konsinyasi = $id_order
        ")->row();

        if ($n_quantity > $order->n_sisa) {
            $response = [
                'status' => false,
                'message' => "Kuantitas Product $i_product_base $n_quantity Melebihi Sisa Yang Tersedia $order->n_sisa."
            ];
        } else {
            $response = [
                'status' => true,
                'message' => null
            ];
        }

        return $response;
    }

    public function running_number($id_bagian, $d_document) {
        $thbl = date('ym', strtotime($d_document));
        $tahun = date('Y', strtotime($d_document));
        if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, $id_bagian);
        }

        $sql = "
        SELECT 
            MAX(CAST(SUBSTRING(i_document, LENGTH(i_document) - 5, 6) AS INTEGER)) AS max_no
        FROM tm_sjpb
        WHERE id_company = ? AND SUBSTRING(i_document, LENGTH(i_document) - 10, 4) = ? and id_bagian = ?
        ";

        $query = $this->db->query($sql, [$this->id_company, $thbl, $id_bagian]);
        $row = $query->row();

        $next_number = ($row && $row->max_no) ? ((int)$row->max_no + 1) : 1;
        $running = 'SB-' . $thbl . '-' . str_pad($next_number, 6, '0', STR_PAD_LEFT);

        return $running;
    }

    public function get_bagian($cari)
    {
        $sql = "
            select a.id, a.i_bagian, a.e_bagian_name
            from tr_bagian a
            inner join tr_departement_cover b on (a.i_bagian = b.i_bagian and a.id_company = b.id_company and b.f_status = true and b.i_level = '$this->i_level')
            where a.id_company = $this->id_company
            and a.f_konsinyasi = true
            and a.f_status = true
            and (a.i_bagian ilike '%$cari%' or a.e_bagian_name ilike '%$cari%')
            and b.username = '$this->username'
        ";

        return $this->db->query($sql); 
    }

    public function get_customer($cari)
    {
        $sql = "
            select id, i_customer, e_customer_name
            from tr_customer
            where id_company = $this->id_company
            and f_status = true
            and f_customer_konsinyasi = true
            and (i_customer ilike '%$cari%' or e_customer_name ilike '%$cari%')
        ";

        return $this->db->query($sql);
    }

    public function get_order($cari, $id_customer)
    {
        // JIKA MASIH ADA SISA, NOMOR ORDER MASIH MUNCUL
        $sql = "
            with cte as (
                select a.id, a.i_document, a.d_document, (b.n_order - COALESCE(c.n_quantity_use, 0)) as n_sisa  
                from tm_order_konsinyasi a
                inner join tm_order_konsinyasi_item b on a.id = b.id_order_konsinyasi
                left join (
                    select a.id_order, b.id_product, sum(b.n_quantity) as n_quantity_use
                    from tm_sjpb a
                    inner join tm_sjpb_item b on a.id = b.id_document
                    where a.id_company = $this->id_company
                    and a.i_status = '6'
                    group by 1,2
                ) c on b.id_order_konsinyasi = c.id_order and b.id_product = c.id_product
                where a.id_company = $this->id_company
                and a.id_customer = '$id_customer'
                and a.i_status = '6'
                and a.i_document ilike '%$cari%'
            ) select distinct id, i_document, d_document from cte where n_sisa > 0
        ";

        return $this->db->query($sql);
    }

    public function getDataOrder($id_order)
    {
        $d_jangka_awal = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        $periode = date('Ym', strtotime($dfrom));

        $sql = "
            with cte as (
                select
                    a.id_product,
                    (a.n_order - coalesce(x.n_quantity_use,0)) as n_order,
                    coalesce(z.sahir,0) as n_stok,
                    CONCAT(b.i_product_base, ' - ', b.e_product_basename, ' - ', c.e_color_name) AS e_product_basename
                from tm_order_konsinyasi_item a
                inner join tr_product_base b on a.id_product = b.id
                left join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company
                left join (
                    select b.id_order, a.id_product, sum(a.n_quantity) as n_quantity_use
                    from tm_sjpb_item a
                    inner join tm_sjpb b on a.id_document = b.id
                    where b.i_status = '6'
                    group by 1,2
                ) x on x.id_order = a.id_order_konsinyasi and a.id_product = x.id_product
                left join (
                    select * from f_mutasi_konsinyasi($this->id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', null, '6')
                ) z on a.id_product = z.id_product_base
                where a.id_order_konsinyasi = $id_order
            ) select * from cte where n_order > 0
        ";

        return $this->db->query($sql);
    }

    public function export($dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $sql1 = "
            select a.id, c.e_bagian_name, a.i_document, to_char(a.d_document, 'dd FMMonth yyyy') as d_document,
            d.i_customer, d.e_customer_name, b.i_document as i_document_order, e_status_name, a.e_remark,
            case 
                when a.d_receive is not null then to_char(a.d_receive , 'dd FMMonth yyyy')
                else 'Belum Receive'
            end as d_receive,
            'Di Input ' || to_char(a.d_entry , 'dd-mm-yyyy HH24:MI') as entry,
            'Di Perbaharui ' || to_char(a.d_update , 'dd-mm-yyyy HH24:MI') as updated
            from tm_sjpb a
            inner join tm_order_konsinyasi b on a.id_order = b.id
            left join tr_bagian c on a.id_bagian = c.id
            inner join tr_customer d on a.id_customer = d.id
            inner join tr_status_document e on a.i_status = e.i_status
            where a.id_company = '$this->id_company' $and
            order by coalesce(a.d_update,a.d_entry) desc
        ";
        
        $sql2 = "
            SELECT a.i_document, d.e_bagian_name, c.i_product_base, c.e_product_basename, b.n_quantity, b.n_quantity_receive, b.e_remark
            from tm_sjpb a
            inner join tm_sjpb_item b on (a.id = b.id_document)
            inner join tr_product_base c on b.id_product = c.id
            inner join tr_bagian d on a.id_bagian =  d.id
            where a.id_company = '$this->id_company' $and
            order by a.i_document, b.id_product asc
        ";

        $data = [
            'sheet1' => $this->db->query($sql1),
            'sheet2' => $this->db->query($sql2)
        ];

        return $data;
    }

}