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
                a.i_status, e_status_name, label_color,
                case when a.d_transfer is not null and a.id_spb is not null then 'Sudah Transfer' else 'Belum Transfer' end as d_transfer,
                case when a.d_transfer is null and a.i_status = '6' then true else false end as f_transfer,
                coalesce(c.i_document, '') as i_spb, string_agg(distinct g.i_document, '<br>') as i_document_bon,
                a.e_remark,
                case
                    when a.d_update is not null then 'Di Perbaharui ' || to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS')
                    else 'Di Input ' || to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS')
                end as e_lastupdate,
                y.i_level,
                y.e_level_name,
                x2.e_departement_name,
                '$i_menu' as i_menu, 
                '$folder' as folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            from tm_spb_konsinyasi a
            inner join tr_customer b on a.id_customer = b.id
            left join tm_spb c on a.id_spb = c.id
            inner join tr_status_document d on a.i_status = d.i_status
            inner join tm_spb_konsinyasi_item e on a.id = e.id_document
            inner join tm_bon_konsinyasi_item f on e.id_bon_item = f.id 
            inner join tm_bon_konsinyasi g on f.id_document = g.id
            left join public.tr_menu_approve x on (a.i_approve_urutan = x.n_urut and x.i_menu = '$this->i_menu')
            left join public.tr_departement x2 on x.i_departement = x2.i_departement
            left join public.tr_level y on (x.i_level = y.i_level)
            where a.id_company = '$this->id_company' $and
            group by 1,4,5,8,9,12,16,18
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];;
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
            $f_transfer = $data['f_transfer'];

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

            if (($f_transfer == 't')) {
                $data .= "<a href=\"#\" title='Transfer' onclick='transferSPB(\"$folder\",\"$id\"); return false;'><i class='ti-control-shuffle text-primary fa-lg mr-3'></i></a>";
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
        $datatables->hide('e_remark');
        $datatables->hide('i_spb');
        $datatables->hide('f_transfer');
        $datatables->hide('e_departement_name');

        return $datatables->generate();
    }

    function data_list($dfrom, $dto)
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
                select 
                    a.id as id_bon_konsinyasi,
                    a.i_document,
                    to_char(a.d_document, 'dd FMMonth yyyy') as d_document,
                    c.i_customer,
                    c.e_customer_name,
                    a.v_netto,
                    a.e_remark,
                    COUNT(DISTINCT b.id) AS total_item,
                    COUNT(d.id) FILTER (WHERE e.id IS NOT NULL) AS sudah_generate,
                    COUNT(DISTINCT b.id) - COUNT(d.id) FILTER (WHERE e.id IS NOT NULL) AS belum_generate,
                    ROW_NUMBER() OVER (ORDER BY a.id) AS i
                from tm_bon_konsinyasi a
                inner join tm_bon_konsinyasi_item b on a.id = b.id_document
                inner join tr_customer c on a.id_customer = c.id 
                left join tm_spb_konsinyasi_item d on b.id = d.id_bon_item
                left join tm_spb_konsinyasi e on d.id_document = e.id and e.i_status IN ('1', '2', '3', '6')
                where a.id_company = $this->id_company $and
                and a.i_status = '6'
                and a.f_status = true
                group by 1,2,3,4,5,6,7
            ) select id_bon_konsinyasi, i_document, d_document, i_customer, e_customer_name, v_netto, e_remark,
            total_item, sudah_generate, belum_generate, i, (select count(id_bon_konsinyasi) as jumlah from cte) As jumlah
            from cte
            where belum_generate > 0
        ";

        $datatables->query($sql);

        $datatables->edit('v_netto', fn($d) => 'Rp ' . custom_number_format($d['v_netto']));

        $datatables->add('action', function ($data) {
            $id_bon_konsinyasi       = $data["id_bon_konsinyasi"];
            $i              = $data["i"];
            $jumlah         = $data["jumlah"];

            $data   = '';
            $data .= "<label class='custom-control custom-checkbox'> 
                <input type='checkbox' id='chk$i' name='chk$i' class='custom-control-input'>
                <span class='custom-control-indicator'></span>
                <span class='custom-control-description'></span>
                <input id='id_bon_konsinyasi$i' name='id_bon_konsinyasi$i' value='$id_bon_konsinyasi' type='hidden'>
                <input id='jumlah' name='jumlah' value='$jumlah' type='hidden'>";
            return $data;
        });

        $datatables->hide('i');
        $datatables->hide('jumlah');
        
        return $datatables->generate();
    }

    public function getData($id)
    {
        $sql = "
            select 
                a.id,
                a.i_status,
                a.i_document,
                to_char(a.d_document, 'dd FMMonth yyyy') as d_document,
                b.i_customer,
                b.e_customer_name,
                a.e_remark,
                a.v_bruto,
                a.v_discount,
                a.v_dpp,
                a.v_ppn,
                a.v_netto, 
                string_agg(distinct e.i_document, ', ') as i_document_bon
            from tm_spb_konsinyasi a
            inner join tr_customer b on a.id_customer = b.id 
            inner join tm_spb_konsinyasi_item c on a.id = c.id_document 
            inner join tm_bon_konsinyasi_item d on c.id_bon_item = d.id
            inner join tm_bon_konsinyasi e on d.id_document = e.id
            where a.id = $id
            group by 1,2,3,4,5,6,7,8,9,10
        ";

        return $this->db->query($sql, FALSE);
    }

    public function getDetail($id)
    {
        $sql = "
            select
                concat(c.i_product_base, ' - ',  c.e_product_basename, ' - ', d.e_color_name) as e_product_basename,
                b.v_price,
                b.n_discount1,
                b.n_discount2,
                b.n_discount3,
                string_agg(b.e_remark::text, ', ') as e_remark,
                sum(b.n_quantity) as n_quantity,
                sum(v_discount_rp) as v_discount_rp
            from tm_spb_konsinyasi a
            inner join tm_spb_konsinyasi_item b on a.id = b.id_document
            inner join tr_product_base c on b.id_product = c.id 
            left join tr_color d on c.i_color = d.i_color and c.id_company = d.id_company
            left join tr_size e on c.id_size = e.id
            where a.id = $id
            group by 1,2,3,4,5
        ";

        return $this->db->query($sql);
    }


    public function update($id, $e_remark)
    {
        $data = array(
            'e_remark' => $e_remark,
            'd_update' => date('Y-m-d H:i:s')
        );
        $this->db->where('id', $id);
        $this->db->update('tm_spb_konsinyasi', $data);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_spb_konsinyasi a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_spb_konsinyasi');", FALSE);           
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_spb_konsinyasi', $data);
    }

    public function checkBonItem($id_bon_item)
    {
        $sql = "
            select a.*, b.i_document, d.i_product_base, e.i_document as i_document_bon
            from tm_spb_konsinyasi_item a
            inner join tm_spb_konsinyasi b on a.id_document = b.id
            inner join tm_bon_konsinyasi_item c on a.id_bon_item = c.id 
            inner join tr_product_base d on c.id_product = d.id
            inner join tm_bon_konsinyasi e on c.id_document = e.id
            where a.id_bon_item = $id_bon_item
            and b.i_status = '6'
        ";

        return $this->db->query($sql);
    }

    public function get_last_running($thbl) {

        $sql = "
            SELECT 
                MAX(CAST(SUBSTRING(i_document, LENGTH(i_document) - 5, 6) AS INTEGER)) AS max_no
            FROM tm_spb_konsinyasi
            WHERE id_company = ? AND SUBSTRING(i_document, LENGTH(i_document) - 14, 4) = ?
        ";

        return $this->db->query($sql, [$this->id_company, $thbl])->row()->max_no;
    }

    public function dataInsertHeaderSPB($id)
    {
        $sql = "
            select
                l1.i_bagian,
                a.id_customer,
                b.id_harga_kode,
                b.id_area,
                l2.id_salesman,
                a.e_remark,
                l3.n_tax as n_ppn
            from tm_spb_konsinyasi a
            inner join tr_customer b on a.id_customer = b.id
            left join lateral (
                select i_bagian from tr_bagian where id_company = $this->id_company and i_type = '24' and f_status = true and f_konsinyasi = true limit 1
            ) l1 on true
            left join lateral (
                select id as id_salesman from tr_salesman where id_company = $this->id_company and f_status = true and f_default = true order by id asc limit 1
            ) l2 on true
            left join lateral (
                SELECT n_tax FROM public.tr_tax_amount WHERE f_active = 't' AND current_date BETWEEN d_start AND d_finish
            ) l3 on true
            where a.id = $id
        ";

        return $this->db->query($sql);
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_spb');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $i_bagian, $idcustomer)
    {
        if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, $i_bagian);
        }
        $kode = 'SPB';
        
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max 
                FROM tm_spb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$i_bagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_spb
                WHERE to_char (d_document, 'yyyy') = '$tahun' AND d_document >= '2025-08-01'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max 
                FROM tm_spb
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$i_bagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
                $no = $row->max;
            }
            $number = (int) $no + 1;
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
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
            SELECT a.i_document, to_char(a.d_document, 'dd FMMonth yyyy') as d_document, b.i_customer, b.e_customer_name,
            a.v_bruto, a.v_discount, a.v_dpp, a.v_ppn, a.v_netto, 
            string_agg(distinct h.i_document, ', ') as i_document_bon, a.e_remark, 
            case when a.f_status = true then 'Active' else 'Inactive' end as f_status,
            case when a.d_transfer is not null then to_char(a.d_transfer, 'dd FMMonth yyyy') else 'Belum Transfer' end as d_transfer,
            to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI:SS') as d_entry, to_char(a.d_update , 'dd FMMonth yyyy HH24:MI:SS') as d_update
            from tm_spb_konsinyasi a
            inner join tr_customer b on (a.id_customer = b.id)
            inner join tm_spb_konsinyasi_item f on (a.id = f.id_document)
            inner join tm_bon_konsinyasi_item g on (f.id_bon_item = g.id)
            inner join tm_bon_konsinyasi h on (g.id_document = h.id)
            where a.id_company = '$this->id_company' $and
            group by 1,2,3,4,5,6,7,8,9,11, a.f_status, a.d_transfer , a.d_entry, a.d_update
            order by 1 asc
        ";
        
        $sql2 = "
            with cte as (
                SELECT a.id, a.i_document, c.i_product_base, c.e_product_basename, b.v_price, e.n_ppn * d.f_plus_ppn::int as n_ppn,
                b.n_discount1 , b.n_discount2, b.n_discount3, b.e_remark, sum(b.n_quantity) as n_quantity, sum(v_discount_rp) as v_discount_rp
                from tm_spb_konsinyasi a
                inner join tm_spb_konsinyasi_item b on (a.id = b.id_document)
                inner join tr_product_base c on (b.id_product = c.id)
                inner join public.company d on (a.id_company = d.id)
                inner join tr_tax_amount e on (a.d_document between e.d_start and e.d_finish and d.f_status = true)
                where a.id_company = '$this->id_company' $and
                group by 1,2,3,4,5,6,7,8,9,10
                order by a.id
            )
            select a.i_document, i_product_base, e_product_basename, n_quantity, v_price, n_discount1, v_discount1, n_discount2, v_discount2, n_discount3, v_discount3, v_discount_rp,
            v_bruto, f.v_discount_total, g.v_dpp, h.v_ppn, round(g.v_dpp + h.v_ppn,2) as v_netto, e_remark from cte a 
            ,LATERAL (SELECT round(a.v_price * a.n_quantity,2) AS v_bruto) b
            ,LATERAL (SELECT round(b.v_bruto * (COALESCE (a.n_discount1,0)/100),2) AS v_discount1) c
            ,LATERAL (SELECT round((b.v_bruto - c.v_discount1) * (COALESCE (a.n_discount2,0)/100),2) AS v_discount2) d
            ,LATERAL (SELECT round((b.v_bruto - c.v_discount1 - d.v_discount2) * (COALESCE (a.n_discount3,0)/100),2) AS v_discount3) e
            ,LATERAL (SELECT round(c.v_discount1 + d.v_discount2 + e.v_discount3 + a.v_discount_rp,2) AS v_discount_total) f
            ,LATERAL (SELECT round(b.v_bruto - f.v_discount_total,2) AS v_dpp) g
            ,LATERAL (SELECT round(g.v_dpp * a.n_ppn,2) AS v_ppn) h
            order by a.i_document, i_product_base
        ";

        $data = [
            'sheet1' => $this->db->query($sql1),
            'sheet2' => $this->db->query($sql2)
        ];

        return $data;
    }

}