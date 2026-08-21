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
                b.i_customer,
                b.e_customer_name,
                a.v_netto, 
                a.i_status, e.e_status_name, e.label_color,
                a.e_remark,
            case
                when a.d_update is not null then 'Di Perbaharui ' || to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS')
                else 'Di Input ' || to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS')
            end || ' Oleh ' ||  c.e_name as e_lastupdate,
            y.i_level,
            y.e_level_name,
            x2.e_departement_name,
            '$i_menu' as i_menu, 
            '$folder' as folder,
            '$dfrom' AS dfrom,
            '$dto' AS dto
            from tm_bon_konsinyasi a 
            inner join tr_customer b on a.id_customer = b.id
            inner join public.tm_user c on (a.id_company = c.id_company and a.username = c.username)
            /*left join tm_bon_konsinyasi_item d on (a.id = d.id_document)*/
            inner join tr_status_document e on a.i_status = e.i_status
            left join public.tr_menu_approve x on (a.i_approve_urutan = x.n_urut and x.i_menu = '$i_menu')
            left join public.tr_departement x2 on x.i_departement = x2.i_departement
            left join public.tr_level y on (x.i_level = y.i_level)
            inner join public.tm_user_customer_konsinyasi z on (a.id_customer = z.id_customer and a.id_company = z.id_company and z.username = '$this->username')
            where a.id_company = '$this->id_company' $and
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

        $datatables->edit('v_netto', fn($d) => 'Rp ' . custom_number_format($d['v_netto']));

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
        $sql = "
            select 
                a.id,
                a.i_document,
                a.d_document,
                a.id_customer,
                concat(b.i_customer, ' - ', b.e_customer_name) as e_customer_name,
                a.e_bon_code,
                a.e_remark,
                a.i_status,
                a.v_bruto,
                a.v_discount,
                a.v_dpp,
                a.v_ppn,
                a.v_netto
            from tm_bon_konsinyasi a
            inner join tr_customer b on a.id_customer = b.id
            where a.id = $id
        ";

        return $this->db->query($sql, FALSE);
    }

    public function getDetail($id)
    {
        $sql = "
            select
                b.id_product, 
                CONCAT(c.i_product_base, ' - ', c.e_product_basename, ' - ', c2.e_color_name, ' - ', c3.e_size_name) AS e_product_basename,
                b.id_price,
                CONCAT('Rp ', TO_CHAR(d.v_price, 'FM999G999G999G990'), ' - ', d2.i_price, ' (M : ', TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM d2.n_margin::text)), '%)') AS e_price_name, 
                b.v_price,
                e.n_ppn * f.f_plus_ppn::int as n_ppn,
                b.n_quantity,
                b.n_discount1,
                b.n_discount2,
                b.n_discount3,
                b.v_discount_rp,
                b.e_remark
            from tm_bon_konsinyasi a
            inner join tm_bon_konsinyasi_item b on (a.id = b.id_document)
            inner join tr_product_base c on (b.id_product = c.id)
            left join tr_color c2 on c.i_color = c2.i_color and c.id_company = c2.id_company
            left join tr_size c3 on c.id_size = c3.id
            inner join tr_product_price_konsinyasi d on (b.id_price = d.id)
            inner join tr_price_group_konsinyasi d2 on (d.id_price_group = d2.id)
            inner join tr_tax_amount e on (e.f_active = true and a.d_document
            between e.d_start and e.d_finish)
            inner join public.company f on (a.id_company = f.id)
            where a.id = $id
            order by b.n_urut asc
        ";

        return $this->db->query($sql);
    }

    public function simpan($id_customer, $d_document, $i_document, $e_bon_code, $e_remark)
    {
        $data = array(
            'username' => $this->username,
            'id_company' => $this->id_company,
            'd_document' => date('Y-m-d', strtotime($d_document)),
            'i_document' => $i_document,
            'id_customer' => $id_customer,
            'e_bon_code' => $e_bon_code,
            'e_remark' => $e_remark
        );
        $this->db->insert('tm_bon_konsinyasi', $data);
        return $this->db->insert_id();
    }

    public function simpan_item($id_header, $id_product, $n_quantity, $id_price, $v_price, $n_discount1, $n_discount2, $n_discount3, $v_discount_rp, $e_remark, $urut)
    {
        $data = array(
            'id_document'   => $id_header,
            'id_product'    => $id_product,
            'id_price'      => $id_price,
            'v_price'       => $v_price,
            'n_quantity'    => $n_quantity,
            'n_discount1'   => $n_discount1,
            'n_discount2'   => $n_discount2,
            'n_discount3'   => $n_discount3,
            'v_discount_rp' => $v_discount_rp,
            'e_remark'      => $e_remark,
            'n_urut'        => $urut
        );
        $this->db->insert('tm_bon_konsinyasi_item', $data);
    }


    public function update($id, $id_customer, $d_document, $e_bon_code, $e_remark)
    {
        $data = array(
            'd_document' => date('Y-m-d', strtotime($d_document)),
            'id_customer' => $id_customer,
            'e_bon_code' => $e_bon_code,
            'e_remark' => $e_remark,
            'd_update' => date('Y-m-d H:i:s')
        );
        $this->db->where('id', $id);
        $this->db->update('tm_bon_konsinyasi', $data);
    }

    public function deleteItem($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_bon_konsinyasi_item');
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_bon_konsinyasi a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_bon_konsinyasi');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_bon_konsinyasi', $data);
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
            FROM tm_bon_konsinyasi
            WHERE id_company = ?
            AND SUBSTRING(i_document, LENGTH(i_document) - 10, 4) = ?
        ";

        $query = $this->db->query($sql, [$this->id_company, $thbl]);
        $row = $query->row();

        $next_number = ($row && $row->max_no) ? ((int)$row->max_no + 1) : 1;
        $running = 'FB-' . $thbl . '-' . str_pad($next_number, 6, '0', STR_PAD_LEFT);

        return $running;
    }

    public function get_price($cari, $id_product, $id_customer, $d_document)
    {
        $d_document = date('Y-m-d', strtotime($d_document));
        
        $sql = "
            SELECT distinct on(b.id) a.id, CONCAT('Rp ', TO_CHAR(v_price, 'FM999G999G999G990'), ' - ', i_price, ' (M : ', TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM n_margin::text)), '%)') AS e_name, 
            v_price, c.n_ppn * d.f_plus_ppn::int as n_ppn
            from tr_product_price_konsinyasi a
            inner join tr_price_group_konsinyasi b on (a.id_price_group = b.id)
            inner join tr_tax_amount c on (c.f_active = true and '$d_document' between c.d_start and c.d_finish)
            inner join public.company d on (a.id_company = d.id)
            inner join tr_customer e on (b.id = ANY(e.id_price_group_konsinyasi::int[]) and e.id = $id_customer)
            where a.id_company = '27' and a.f_status = true and id_product = '$id_product' and '$d_document' >= d_berlaku
            and (i_price ilike '%$cari%' or e_price_name ilike '%$cari%')
            order by b.id, d_berlaku desc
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
            and a.id in (
                select distinct id_product
                from tr_product_price_konsinyasi
                where id_company = $this->id_company and f_status is true
            )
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
            SELECT i_document, to_char(d_document, 'dd FMMonth yyyy') as d_document,
            b.i_customer, b.e_customer_name, a.v_bruto, a.v_discount, a.v_dpp, a.v_ppn, a.v_netto, a.e_remark,
            d.e_status_name,  c.e_name, 
            to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS') as d_entry, to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS') as d_update
            from tm_bon_konsinyasi a 
            inner join tr_customer b on a.id_customer = b.id
            inner join public.tm_user c on a.id_company = c.id_company and a.username = c.username
            inner join tr_status_document d on a.i_status = d.i_status
            inner join public.tm_user_customer_konsinyasi e on (a.id_customer = e.id_customer and a.id_company = e.id_company and e.username = '$this->username')
            where a.id_company = '$this->id_company' $and   
            order by i_document asc
        ";
        
        $sql2 = "
            SELECT a.i_document, c.i_product_base, c.e_product_basename, concat(d2.i_price, ' - ', d2.e_price_name) as e_price, d2.n_margin, 
            b.n_quantity , b.v_price, b.n_discount1, b.v_discount1,  b.n_discount2, b.v_discount2, b.n_discount3, b.v_discount3, b.v_discount_rp, 
            b.v_bruto, b.v_discount_total, b.v_dpp , b.v_ppn , b.v_netto, b.e_remark 
            from tm_bon_konsinyasi a
            inner join tm_bon_konsinyasi_item b on (a.id = b.id_document)
            inner join tr_product_base c on (b.id_product = c.id)
            inner join tr_product_price_konsinyasi d on (b.id_price = d.id)
            inner join tr_price_group_konsinyasi d2 on (d.id_price_group = d2.id)
            inner join public.tm_user_customer_konsinyasi e on (a.id_customer = e.id_customer and a.id_company = e.id_company and e.username = '$this->username')
            where a.id_company = '$this->id_company' $and 
            order by a.i_document, c.i_product_base asc
        ";

        $data = [
            'sheet1' => $this->db->query($sql1),
            'sheet2' => $this->db->query($sql2)
        ];

        return $data;
    }

}