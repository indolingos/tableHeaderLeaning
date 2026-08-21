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
            select a.id, a.i_document, a.d_document, b.i_customer, b.e_customer_name,
            concat(c.i_spg, ' - ', c.e_spg_name) as spg, a.e_remark, a.i_status, e_status_name,
            to_char(a.d_update, 'DD-MM-YYYY HH24:MI') as last_update,
            label_color,
            y.i_level,
            y.e_level_name,
            z.e_departement_name,
            '$i_menu' as i_menu, 
            '$folder' as folder,
            '$dfrom' AS dfrom,
            '$dto' AS dto
            from tm_order_konsinyasi a
            inner join tr_customer b on a.id_customer = b.id 
            inner join tr_spg c on a.id_spg = c.id
            inner join tr_status_document d on a.i_status = d.i_status
            left join public.tr_menu_approve x on (a.i_approve_urutan = x.n_urut and x.i_menu = '$i_menu')
            left join public.tr_level y on (x.i_level = y.i_level)
            left join public.tr_departement z on x.i_departement = z.i_departement
            left join public.tm_user_customer_konsinyasi e on a.id_customer = e.id_customer and a.id_company = e.id_company
            where a.id_company = $this->id_company
            and e.username = '$this->username'
            $and
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];

            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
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
        $datatables->hide('e_departement_name');

        return $datatables->generate();
    }

    public function getData($id)
    {
        return $this->db->query("
            select a.*, b.i_customer, b.e_customer_name,
            c.i_spg, c.e_spg_name
            from tm_order_konsinyasi a
            inner join tr_customer b on a.id_customer = b.id 
            inner join tr_spg c on a.id_spg = c.id
            where a.id = $id
        ", FALSE);
    }

    public function getDetail($id)
    {
        return $this->db->query("
            select
                a.id_product,
                CONCAT(b.i_product_base, ' - ', b.e_product_basename, ' - ', c.e_color_name) AS e_product_basename,
                a.n_order,
                a.n_stok,
                a.e_remark as e_remark_item
            from tm_order_konsinyasi_item a
            inner join tr_product_base b on a.id_product = b.id
            left join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company
            where a.id_order_konsinyasi = $id
        ");
    }

    public function simpan($d_document, $id_spg, $id_customer, $e_remark, $i_document)
    {
        $data = array(
            'id_company' => $this->id_company,
            'id_spg' => $id_spg,
            'id_customer' => $id_customer,
            'i_document' => $i_document,
            'd_document' => date('Y-m-d', strtotime($d_document)),
            'e_remark' => $e_remark
        );
        $this->db->insert('tm_order_konsinyasi', $data);
        return $this->db->insert_id();
    }

    public function simpan_item($id_header, $id_product, $n_order, $n_stok, $e_remark, $n_urut)
    {
        $data = array(
            'id_order_konsinyasi' => $id_header,
            'id_product'          => $id_product,
            'n_order'             => $n_order,
            'n_stok'              => $n_stok,
            'e_remark'            => $e_remark,
            'n_urut'              => $n_urut
        );
        $this->db->insert('tm_order_konsinyasi_item', $data);
    }


    public function update($id, $id_spg, $id_customer, $e_remark)
    {
        $data = array(
            'id_spg' => $id_spg,
            'id_customer' => $id_customer,
            'e_remark' => $e_remark,
            'd_update' => date('Y-m-d H:i:s')
        );
        $this->db->where('id', $id);
        $this->db->update('tm_order_konsinyasi', $data);
    }

    public function deleteItem($id)
    {
        $this->db->where('id_order_konsinyasi', $id);
        $this->db->delete('tm_order_konsinyasi_item');
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_order_konsinyasi a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_order_konsinyasi');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_order_konsinyasi', $data);
    }

    public function running_number($d_document) {
        $thbl = date('ym', strtotime($d_document));
        $tahun = date('Y', strtotime($d_document));
        if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun);
        }

        $sql = "
            SELECT 
                MAX(CAST(SUBSTRING(i_document, LENGTH(i_document) - 5, 6) AS INTEGER)) AS max_no
            FROM tm_order_konsinyasi
            WHERE id_company = ?
            AND SUBSTRING(i_document, 5, 4) = ?
        ";

        $query = $this->db->query($sql, [$this->id_company, $thbl]);
        $row = $query->row();

        $next_number = ($row && $row->max_no) ? ((int)$row->max_no + 1) : 1;
        $running = 'OPB-' . $thbl . '-' . str_pad($next_number, 6, '0', STR_PAD_LEFT);

        return $running;
    }

    public function get_spg($cari)
    {
        $sql = "
            select a.id, a.i_spg, a.e_spg_name
            from tr_spg a
            inner join public.tm_user_spg b on a.id = b.id_spg and a.id_company = b.id_company
            where a.id_company = $this->id_company
            and b.username = '$this->username'
            and a.f_status = true
            and (a.i_spg ilike '%$cari%' or a.e_spg_name ilike '%$cari%')
        ";

        return $this->db->query($sql);
    }

    public function get_product($cari)
    {
        $sql = "
            select a.id, CONCAT(a.i_product_base, ' - ', a.e_product_basename, ' - ', b.e_color_name) AS e_name
            from tr_product_base a
            left join tr_color b on a.i_color = b.i_color and a.id_company = b.id_company
            where a.id_company = $this->id_company
            and a.f_status = true
            and (a.i_product_base ilike '%$cari%' or a.e_product_basename ilike '%$cari%')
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
            select a.id, a.i_document, a.d_document, b.i_customer, b.e_customer_name,
            concat(c.i_spg, ' - ', c.e_spg_name) as spg, a.e_remark, a.i_status, e_status_name,
            to_char(a.d_update, 'DD-MM-YYYY HH24:MI') as last_update
            from tm_order_konsinyasi a
            inner join tr_customer b on a.id_customer = b.id 
            inner join tr_spg c on a.id_spg = c.id
            inner join tr_status_document d on a.i_status = d.i_status
            left join public.tm_user_customer_konsinyasi e on a.id_customer = e.id_customer and a.id_company = e.id_company
            where a.id_company = $this->id_company
            and e.username = '$this->username'
            $and
        ";

        $sql2 = "
            SELECT b.i_document, c.i_product_base, c.e_product_basename, a.n_order, a.n_stok, a.e_remark
            from tm_order_konsinyasi_item a
            inner join tm_order_konsinyasi b on a.id_order_konsinyasi = b.id
            inner join tr_product_base c on a.id_product = c.id
            left join public.tm_user_customer_konsinyasi d on b.id_customer = d.id_customer and b.id_company = d.id_company
            where b.id_company = '$this->id_company' and b.d_document between '$dfrom' and '$dto' 
            and d.username = '$this->username'
            order by i_document asc, n_urut asc
        ";

        $data = [
            'sheet1' => $this->db->query($sql1),
            'sheet2' => $this->db->query($sql2)
        ];

        return $data;
    }

}