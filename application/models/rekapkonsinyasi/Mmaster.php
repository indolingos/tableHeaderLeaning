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
                concat(count(b.id), ' Dok') as jml_order,
                a.e_remark,
                a.i_status, e_status_name, label_color,
                case
                    when a.d_update is not null then 'Di Perbaharui ' || to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS')
                    else 'Di Input ' || to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS')
                end as e_lastupdate,
                min(c.d_document) as d_min_order, max(c.d_document) as d_max_order,
                y.i_level,
                y.e_level_name,
                '$i_menu' as i_menu, 
                '$folder' as folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            from tm_rekap_konsinyasi a
            inner join tm_rekap_konsinyasi_item b on a.id = b.id_rekap_konsinyasi
            inner join tm_order_konsinyasi c on b.id_order_konsinyasi = c.id
            left join tr_status_document d on (a.i_status = d.i_status)
            left join public.tr_menu_approve x on (a.i_approve_urutan = x.n_urut and x.i_menu = '$this->i_menu')
            left join public.tr_level y on (x.i_level = y.i_level)
            where a.id_company  = '$this->id_company' $and
            group by 1,7,8,12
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
            $d_min_order = $data['d_min_order'];
            $d_max_order = $data['d_max_order'];

            $data   = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/list_edit/$id/$dfrom/$dto/$d_min_order/$d_max_order\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                }
            }

            if (check_role($i_menu, 4) && ($i_status == '1')) {
                $data .= "<a href=\"#\" title='Batal' onclick='statuschange_khusus(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
            }

            if (($i_status == '1')) {
                $data .= "<a href=\"#\" title='Send' onclick='statuschange_khusus(\"$folder\",\"$id\",\"2\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-arrow-circle-right text-primary fa-lg mr-3'></i></a>";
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
        $datatables->hide('d_min_order');
        $datatables->hide('d_max_order');

        return $datatables->generate();
    }

    function data_list($dfrom, $dto, $list_order = [])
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
            with cte as (
                SELECT 
                    a.id as id_order,
                    a.i_document,
                    to_char(a.d_document, 'dd FMMonth yyyy') as d_document,
                    b.i_customer,
                    b.e_customer_name,
                    concat(c.i_spg, ' - ', c.e_spg_name) as spg,
                    case
                        when d.id_order_konsinyasi is not null then 'Sudah Pernah Di Input'
                        else 'Tersedia'
                    end as status_dokumen,
                    a.e_remark,
                    ROW_NUMBER() OVER (ORDER BY a.id) AS i
                from tm_order_konsinyasi a
                inner join tr_customer b on (a.id_customer = b.id)
                inner join tr_spg c on a.id_spg = c.id
                left join (
                    select distinct a.id_order_konsinyasi from tm_rekap_konsinyasi_item a
                    inner join tm_rekap_konsinyasi b on a.id_rekap_konsinyasi = b.id
                    where b.id_company = $this->id_company and b.i_status not in ('4','5','6','7')
                ) d on a.id = d.id_order_konsinyasi
                where a.i_status = '6' $and
                and a.id not in (
                    select a.id_order_konsinyasi from tm_rekap_konsinyasi_item a
                    inner join tm_rekap_konsinyasi b on a.id_rekap_konsinyasi = b.id
                    where b.id_company = $this->id_company and b.i_status = '6'
                )
                order by d_document, coalesce(a.d_update,a.d_entry) asc
            ) select i, id_order, i_document, d_document, i_customer, e_customer_name, spg, status_dokumen, e_remark,
            (select count(id_order) as jumlah from cte) As jumlah from cte
        ";
        
        $datatables->query($sql);

        $datatables->add('action', function ($data) use ($list_order) {
            $id_order       = $data["id_order"];
            $i              = $data["i"];
            $jumlah         = $data["jumlah"];
            $i_document     = $data['i_document'];

            $checked = in_array($id_order, $list_order) ? "checked" : "";

            $data   = '';
            $data .= "<label class='custom-control custom-checkbox'> 
                <input type='checkbox' id='chk$i' name='chk$i' class='custom-control-input' $checked>
                <span class='custom-control-indicator'></span>
                <span class='custom-control-description'></span>
                <input id='id_order$i' name='id_order$i' value='$id_order' type='hidden'>
                <input id='i_document$i' name='i_document$i' value='$i_document' type='hidden'>
                <input id='jumlah' name='jumlah' value='$jumlah' type='hidden'>";
            return $data;
        });

        $datatables->hide('id_order');
        $datatables->hide('jumlah');
        
        return $datatables->generate();
    }

    public function getData($id)
    {
        $sql = "
            select string_agg(c.i_document, ', ') as i_document, a.d_document, a.e_remark from tm_rekap_konsinyasi a
            inner join tm_rekap_konsinyasi_item b on a.id = b.id_rekap_konsinyasi
            inner join tm_order_konsinyasi c on b.id_order_konsinyasi = c.id
            where a.id = $id
            group by 2,3
        ";

        return $this->db->query($sql);
    }

    public function getDataDetail($id)
    {
        $sql = "
            select c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name, sum(b.n_order) as n_order
            from tm_rekap_konsinyasi_item a
            inner join tm_order_konsinyasi_item b on a.id_order_konsinyasi = b.id_order_konsinyasi
            inner join tr_product_base c on b.id_product = c.id 
            left join tr_color d on c.i_color = d.i_color and c.id_company = d.id_company
            left join tr_size e on c.id_size = e.id
            where a.id_rekap_konsinyasi = $id
            group by 1,2,3,4
            order by 1 asc
        ";

        return $this->db->query($sql);
    }

    public function listDetail($id_order)
    {

        $sql = "
            select b.i_product_base, b.e_product_basename, c.e_color_name, d.e_size_name,
            sum(a.n_order) as n_order
            from tm_order_konsinyasi_item a
            inner join tr_product_base b on a.id_product = b.id
            left join tr_color c on b.i_color = c.i_color and b.id_company = c.id_company 
            left join tr_size d on b.id_size = d.id
            where a.id_order_konsinyasi in ($id_order)
            group by 1,2,3,4
        ";

        return $this->db->query($sql);
    }

    public function list_order($id)
    {
        $sql = "
            select id_order_konsinyasi from tm_rekap_konsinyasi_item where id_rekap_konsinyasi = $id
        ";

        return $this->db->query($sql);
    }

    public function checkOrder($id_order)
    {
        $sql = "select a.*,  b.i_document as i_document_rekap, c.i_document as i_document_order
        from tm_rekap_konsinyasi_item a
        inner join tm_rekap_konsinyasi b on a.id_rekap_konsinyasi = b.id
        inner join tm_order_konsinyasi c on a.id_order_konsinyasi = c.id
        where id_order_konsinyasi = $id_order
        and b.i_status = '6'";

        return $this->db->query($sql);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_rekap_konsinyasi a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_rekap_konsinyasi');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_rekap_konsinyasi', $data);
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
            FROM tm_rekap_konsinyasi
            WHERE id_company = ?
            AND SUBSTRING(i_document, 4, 4) = ?
        ";

        $query = $this->db->query($sql, [$this->id_company, $thbl]);
        $row = $query->row();

        $next_number = ($row && $row->max_no) ? ((int)$row->max_no + 1) : 1;
        $running = 'RK-' . $thbl . '-' . str_pad($next_number, 6, '0', STR_PAD_LEFT);

        return $running;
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

        $sql = "
            SELECT a.id, a.i_document, to_char(a.d_document, 'dd FMMonth yyyy') as d_document, a.e_remark, c.i_document as i_document_order,
            d.e_status_name,
            to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS') as d_entry, to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS') as d_update
            from tm_rekap_konsinyasi a
            inner join tm_rekap_konsinyasi_item b on (a.id = b.id_rekap_konsinyasi)
            inner join tm_order_konsinyasi c on (b.id_order_konsinyasi = c.id)
            inner join tr_status_document d on a.i_status = d.i_status 
            where a.id_company  = '$this->id_company' $and
            order by a.d_document, a.i_document asc
        ";

        return $this->db->query($sql);
    }

}