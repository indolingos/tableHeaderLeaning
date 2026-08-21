<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder, $d_berlaku, $id_price_group)
    {
		$datatables = new Datatables(new CodeigniterAdapter);

        $where = "";
        if ($id_price_group != "0") {
            $where = " AND a.id_price_group = $id_price_group ";
        }
        
        $d_berlaku = date('Y-m-d', strtotime($d_berlaku));

        $sql = "
            SELECT a.id, CONCAT(b.i_price, ' - ', b.e_price_name, ' (Margin : ', b.n_margin, '%)') as i_price, c.i_product_base, c.e_product_basename, e.e_color_name, f.e_size_name, to_char(a.d_berlaku, 'dd FMMonth yyyy') as d_berlaku, 
            TO_CHAR(a.v_price, 'FM999,999,999,999') as v_price, TO_CHAR(a.v_price_counter, 'FM999,999,999,999') as v_price_counter, a.f_status,
            concat(to_char(a.d_entry , 'dd FMMonth yyyy HH24:MI')) as last_update, 
            a.id_price_group, concat(b.i_price, ' - ', b.e_price_name) as e_price_name, d_berlaku as d_valid_from,
            CASE
                WHEN a.f_status = TRUE THEN 'Aktif'
                ELSE 'Non Aktif'
            END AS status,
            '$i_menu' as i_menu, 
            '$folder' as folder
            from tr_product_price_konsinyasi a
            inner join tr_price_group_konsinyasi b on (a.id_price_group = b.id)
            inner join tr_product_base c on (a.id_product = c.id)
            inner join tm_user d on (a.id_company = d.id_company and a.username = d.username)
            left join tr_color e on c.i_color = e.i_color and c.id_company = e.id_company
            left join tr_size f on c.id_size = f.id
            where a.id_company = '$this->id_company' and a.d_berlaku >= '$d_berlaku' $where
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_status'];
            $status     = $data['status'];
            $i_price     = $data['i_price'];
            $i_product_base = $data['i_product_base'];
            $d_berlaku = $data['d_berlaku'];
            
            if ($f_status == 't') {
                $warna = 'success';
                $text_confirm = "Ingin Menonaktifkan <b>$i_price</b> Produk <b>$i_product_base</b> Berlaku <b>$d_berlaku</b>";
            } else {
                $warna = 'danger';
                $text_confirm = "Ingin Mengaktifkan <b>$i_price</b> Produk <b>$i_product_base</b> Berlaku <b>$d_berlaku</b>";
            }

            $data    = '';
            if (check_role($id_menu, 3)) {
                $data   .= "<a href=\"#\" title='Update Status' onclick='statusAlert(\"$id\",\"$text_confirm\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
            } else {
                $data   .= "<span class=\"label label-$warna\">$status</span>";
            }
            return $data;
        });

        $datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            
            $data   = '';
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='showHistory(\"$id\"); return false;'><i class='fa fa-history text-primary fa-lg ml-3'></i></a>";
            }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('status');
        $datatables->hide('id_price_group');
        $datatables->hide('e_price_name');
        $datatables->hide('d_valid_from');

        return $datatables->generate();
    }

    public function serverside_history($id)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        
        $sql = "
            SELECT row_number() OVER (ORDER BY x.id asc) AS id, b.i_price, c.i_product_base, c.e_product_basename,
            e.e_color_name, f.e_size_name, to_char(a.d_berlaku, 'dd FMMonth yyyy') as d_berlaku, 
            TO_CHAR(x.v_price, 'FM999,999,999,999') as v_price, TO_CHAR(x.v_price_counter, 'FM999,999,999,999') as v_price_counter, x.f_status, concat(to_char(x.d_entry , 'dd FMMonth yyyy HH24:MI:SS'), ' Oleh ', d.e_name) as last_update
            from tr_product_price_konsinyasi_log x
            inner join tr_product_price_konsinyasi a on (x.id_product_price_konsinyasi = a.id)
            inner join tr_price_group_konsinyasi b on (a.id_price_group = b.id)
            inner join tr_product_base c on (a.id_product = c.id)
            inner join tm_user d on (x.id_company = d.id_company and x.username = d.username)
            left join tr_color e on c.i_color = e.i_color and c.id_company = e.id_company
            left join tr_size f on c.id_size = f.id
            where x.id_product_price_konsinyasi = $id order by x.d_entry desc
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_status', function ($data) {
            $f_status   = $data['f_status'];
            
            if ($f_status == 't') {
                $warna = 'success';
                $status = 'Aktif';
            } else {
                $warna = 'danger';
                $status = 'Non Aktif';
            }

            $data    = "<span class=\"label label-$warna\">$status</span>";

            return $data;
        });

        return $datatables->generate();
    }

    public function getData($id)
    {
        return $this->db->query("
            select
                a.*,
                CONCAT(b.i_price, ' - ', b.e_price_name, ' (Margin : ', b.n_margin, '%)') AS e_price_group,
                CONCAT(c.i_product_base, ' - ', c.e_product_basename, ' - ', d.e_color_name) AS e_product_basename
            from tr_product_price_konsinyasi a
            inner join tr_price_group_konsinyasi b on a.id_price_group = b.id
            inner join tr_product_base c on a.id_product = c.id
            left join tr_color d on c.i_color = d.i_color and c.id_company = d.id_company
            where a.id = '$id'
        ", FALSE);
    }

    public function insert($id_price_group, $d_berlaku, $id_product, $v_price, $v_price_counter)
    {
        $this->db->query("
            INSERT INTO produksi.tr_product_price_konsinyasi(id_company, id_price_group, id_product, d_berlaku, username, v_price, v_price_counter, d_entry)
            VALUES('$this->id_company', $id_price_group, '$id_product', '$d_berlaku', '$this->username', $v_price, $v_price_counter, now())
            on conflict (id_company, id_price_group, id_product, d_berlaku) do update set 
            username = excluded.username, 
            v_price = excluded.v_price,
            v_price_counter = excluded.v_price_counter,
            d_entry = excluded.d_entry
        ");
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_product_price_konsinyasi');
        $this->db->where('id', $id);
        $query = $this->db->get();
        
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat
        );
        $this->db->where('id', $id);
        $this->db->update('tr_product_price_konsinyasi', $data);
    }

    public function getPriceGroup($cari)
    {
        $sql = "
            select id, CONCAT(i_price, ' - ', e_price_name, ' (Margin : ', n_margin, '%)') AS e_name
            from tr_price_group_konsinyasi
            where id_company = $this->id_company
            and f_status = true
            and (i_price ilike '%$cari%' or e_price_name ilike '%$cari%')
        ";

        return $this->db->query($sql);
    }

    public function getPriceGroupUnion($cari)
    {
        $sql = "
            with cte as (
                select id, CONCAT(i_price, ' - ', e_price_name, ' (Margin : ', n_margin, '%)') AS e_name
                from tr_price_group_konsinyasi
                where id_company = $this->id_company
                and f_status = true
                and (i_price ilike '%$cari%' or e_price_name ilike '%$cari%')
                UNION ALL
                select 0 as id, 'Semua Kode Harga' as e_name
            ) select * from cte order by 1 asc
        ";

        return $this->db->query($sql);
    }

    public function getProduct($cari)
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

    public function export($id_price_group)
    {
        $sql = "
            with base as (
                select distinct on (a.id_company, a.id_price_group, a.id_product) a.id_company, a.id_product, to_char(a.d_berlaku, 'dd-mm-yyyy') as d_berlaku, 
                a.v_price, a.v_price_counter, a.f_status, concat(to_char(a.d_entry , 'dd-mm-yyyy HH24:MI'), ' Oleh ', d.e_name) as last_update 
                from tr_product_price_konsinyasi a
                inner join tm_user d on (a.id_company = d.id_company and a.username = d.username)
                where a.id_company = '$this->id_company' and a.id_price_group = $id_price_group
                order by a.id_company, a.id_price_group, a.id_product, a.d_berlaku desc
            )
            select a.id_company, b.id as id_price_group, b.i_price, b.e_price_name, a.id as id_product_base,
            concat(a.e_product_basename, ' - ',  d.e_color_name, ' - ', e.e_size_name) as e_product_basename, c.d_berlaku, 
            coalesce(c.v_price,0) as v_price, coalesce(c.v_price_counter,0) as v_price_counter, coalesce(c.f_status,true) as f_status, last_update
            from tr_product_base a 
            inner join tr_price_group_konsinyasi b on (a.id_company = b.id_company)
            left join base c on (a.id_company = b.id_company and a.id = c.id_product)
            left join tr_color d on a.i_color = d.i_color and a.id_company = d.id_company
            left join tr_size e on a.id_size = e.id
            where a.id_company = '$this->id_company' and a.f_status = true and b.f_status = true and b.id = $id_price_group
            order by case when d_berlaku is not null then 1 else 2 end, a.e_product_basename asc
        ";

        return $this->db->query($sql);
    }

    public function upload($data) {
        if (empty($data)) return false;
        $this->db->trans_begin();
        try {
            $values = [];
            foreach ($data as $row) {
                $values[] = sprintf(
                    "(%s, %s, %s, %s, %s, %s, %s, %s, NOW())",
                    $this->db->escape($row['id_company']),
                    $this->db->escape($row['id_price_group']),
                    $this->db->escape($row['id_product']),
                    $this->db->escape($row['d_berlaku']),
                    $this->db->escape($row['f_status']),
                    $this->db->escape($row['username']),
                    $this->db->escape($row['v_price']),
                    $this->db->escape($row['v_price_counter'])
                );
            }
            $valuesStr = implode(",\n", $values);

            $this->db->query("
                INSERT INTO tr_product_price_konsinyasi (
                    id_company, id_price_group, id_product, d_berlaku, f_status, username, v_price, v_price_counter,  d_entry
                )
                VALUES $valuesStr
                ON CONFLICT (id_company, id_price_group, id_product, d_berlaku)
                DO UPDATE SET
                    v_price = EXCLUDED.v_price,
                    v_price_counter = EXCLUDED.v_price_counter,
                    f_status = EXCLUDED.f_status,
                    username = EXCLUDED.username,
                    d_entry = NOW();
            ");

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return false;
            }

            $this->db->trans_commit();
            return true;

        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Insert batch error: ' . $e->getMessage());
            return false;
        }
    }

}