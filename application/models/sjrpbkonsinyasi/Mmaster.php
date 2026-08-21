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
            select
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd FMMonth yyyy') as d_document,
                d.e_bagian_name,
                b.i_customer,
                b.e_customer_name,
                concat(c.i_spg, ' - ', c.e_spg_name) as spg,
                case 
                    when a.d_receive is not null then to_char(a.d_receive , 'dd FMMonth yyyy')
                    else 'Belum Receive'
                end as d_receive,
                a.i_status, e.e_status_name, e.label_color,
                case
                    when a.d_update is not null then 'Di Perbaharui ' || to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS')
                    else 'Di Input ' || to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS')
                end as e_lastupdate,
                case
                    when z.id_bagian is not null and a.d_receive is null then true
                    else false
                end as f_receive,
                y.i_level,
                y.e_level_name,
                x2.e_departement_name,
                '$i_menu' as i_menu, 
                '$folder' as folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            from tm_sjrpb a
            inner join tr_customer b on a.id_customer = b.id 
            inner join tr_spg c on a.id_spg = c.id 
            inner join tr_bagian d on a.id_bagian = d.id
            inner join tr_status_document e on a.i_status = e.i_status
            left join public.tr_menu_approve x on (a.i_approve_urutan = x.n_urut and x.i_menu = '$i_menu')
            left join public.tr_departement x2 on x.i_departement = x2.i_departement
            left join public.tr_level y on (x.i_level = y.i_level)
            left join (
                select b.id as id_bagian, a.* from tr_departement_cover a
                inner join tr_bagian b on a.i_bagian = b.i_bagian and a.id_company = b.id_company
                where a.username = '$this->username'
                and a.id_company = $this->id_company
                and a.i_level = '$this->i_level'
                and a.f_status = true
            ) z on a.id_bagian = z.id_bagian
            left join public.tm_user_customer_konsinyasi z2 on (a.id_customer = z2.id_customer and a.id_company = z2.id_company and z2.username = '$this->username')
            where a.id_company = '$this->id_company' $and
            and (z.id_bagian is not null or z2.id_customer is not null)
            order by coalesce(a.d_update,a.d_entry) desc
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
                $data .= "<a href=\"#\" title='Terima Barang' onclick='show(\"$folder/cform/receive/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-package text-indigo fa-lg mr-2'></i></a>";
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
        $datatables->hide('f_receive');
        $datatables->hide('e_departement_name');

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
                a.id_spg,
                concat(d.i_spg, ' - ', d.e_spg_name) as e_spg_name,
                a.e_remark,
                a.i_status
            from tm_sjrpb a
            inner join tr_bagian b on a.id_bagian = b.id
            inner join tr_customer c on a.id_customer = c.id 
            inner join tr_spg d on a.id_spg = d.id
            where a.id = $id
        ";

        return $this->db->query($sql, FALSE);
    }

    public function getDetail($id)
    {
        $sql = "
            select
                a.id,
                a.id_product,
                CONCAT(b.i_product_base, ' - ', b.e_product_basename, ' - ', c.e_color_name, ' - ', e.e_size_name) AS e_product_basename,
                a.n_retur,
                a.id_alasan_retur,
                d.e_alasan_name,
                a.n_quantity_receive,
                a.e_remark
            from tm_sjrpb_item a 
            inner join tr_product_base b on a.id_product = b.id 
            left join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company 
            inner join tr_alasan_retur d on a.id_alasan_retur = d.id 
            left join tr_size e on b.id_size = e.id
            where a.id_document = $id
        ";

        return $this->db->query($sql);
    }

    public function simpan($id_bagian, $d_document, $i_document, $id_customer, $id_spg, $e_remark)
    {
        $data = array(
            'id_company' => $this->id_company,
            'id_bagian' => $id_bagian,
            'd_document' => date('Y-m-d', strtotime($d_document)),
            'i_document' => $i_document,
            'id_customer' => $id_customer,
            'id_spg' => $id_spg,
            'e_remark' => $e_remark
        );
        $this->db->insert('tm_sjrpb', $data);
        return $this->db->insert_id();
    }

    public function simpan_item($id_header, $id_product, $n_retur, $id_alasan_retur, $e_remark, $urut)
    {
        $data = array(
            'id_document'   => $id_header,
            'id_product'    => $id_product,
            'n_retur'       => $n_retur,
            'id_alasan_retur' => $id_alasan_retur,
            'e_remark'      => $e_remark,
            'n_urut'        => $urut
        );
        $this->db->insert('tm_sjrpb_item', $data);
    }


    public function update($id, $id_bagian, $d_document, $id_customer, $id_spg, $e_remark)
    {
        $data = array(
            'd_document' => date('Y-m-d', strtotime($d_document)),
            'id_customer' => $id_customer,
            'id_spg' => $id_spg,
            'id_bagian' => $id_bagian,
            'e_remark' => $e_remark,
            'd_update' => date('Y-m-d H:i:s')
        );
        $this->db->where('id', $id);
        $this->db->update('tm_sjrpb', $data);
    }

    public function deleteItem($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_sjrpb_item');
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_sjrpb a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sjrpb');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_sjrpb', $data);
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
            FROM tm_sjrpb
            WHERE id_company = ?
            AND SUBSTRING(i_document, 5, 4) = ?
        ";

        $query = $this->db->query($sql, [$this->id_company, $thbl]);
        $row = $query->row();

        $next_number = ($row && $row->max_no) ? ((int)$row->max_no + 1) : 1;
        $running = 'SBR-' . $thbl . '-' . str_pad($next_number, 6, '0', STR_PAD_LEFT);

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
            select a.id, CONCAT(a.i_product_base, ' - ', a.e_product_basename, ' - ', b.e_color_name, ' - ', c.e_size_name) AS e_name
            from tr_product_base a
            left join tr_color b on a.i_color = b.i_color and a.id_company = b.id_company
            left join tr_size c on a.id_size = c.id
            where a.id_company = $this->id_company
            and a.f_status = true
            and (a.i_product_base ilike '%$cari%' or a.e_product_basename ilike '%$cari%')
        ";

        return $this->db->query($sql);
    }

    public function get_alasan_retur($cari)
    {
        $sql = "
            select * from tr_alasan_retur
            where e_alasan_name ilike '%$cari%'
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
            select
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd FMMonth yyyy') as d_document,
                d.e_bagian_name,
                b.i_customer,
                b.e_customer_name,
                concat(c.i_spg, ' - ', c.e_spg_name) as spg,
                case 
                    when a.d_receive is not null then to_char(a.d_receive , 'dd FMMonth yyyy')
                    else 'Belum Receive'
                end as d_receive,
                a.username_receive,
                e.e_status_name,
                a.e_remark,
                case
                    when a.d_update is not null then 'Di Perbaharui ' || to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS')
                    else 'Di Input ' || to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS')
                end as e_lastupdate
            from tm_sjrpb a
            inner join tr_customer b on a.id_customer = b.id 
            inner join tr_spg c on a.id_spg = c.id 
            inner join tr_bagian d on a.id_bagian = d.id
            inner join tr_status_document e on a.i_status = e.i_status
            where a.id_company = '$this->id_company' $and
            order by coalesce(a.d_update,a.d_entry) desc
        ";
        
        $sql2 = "
            SELECT a.i_document, c.i_product_base, c.e_product_basename, n_retur, n_quantity_receive, d.e_alasan_name as e_alasan_retur, b.e_remark
            from tm_sjrpb_item b
            inner join tm_sjrpb a on a.id = b.id_document
            inner join tr_product_base c on b.id_product = c.id
            inner join tr_alasan_retur d on b.id_alasan_retur = d.id
            where a.id_company = '$this->id_company' $and
            order by i_document asc, n_urut asc
        ";

        $data = [
            'sheet1' => $this->db->query($sql1),
            'sheet2' => $this->db->query($sql2)
        ];

        return $data;
    }

}