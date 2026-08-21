<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model{

    protected $table_header = 'tm_debet_nota';
    protected $table_item = 'tm_debet_nota_item';
    
    function data($i_menu, $folder, $dfrom, $dto, $search_product='')
    {
        $idcompany  = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
                SELECT ROW_NUMBER() OVER() AS no, id, i_document, d_document, i_status, id_company, v_jumlah, e_status_name, label_color, i_level, e_level_name, k.id_closing,
                    '$i_menu' i_menu, 
                    '$folder' folder, 
                    '$dfrom' dfrom, 
                    '$dto' dto
                FROM (
                        SELECT DISTINCT a.id, a.i_document, a.d_document, a.i_status, a.id_company,
                                d.e_status_name, d.label_color, l.i_level, l.e_level_name, f.i_menu, sum(b.v_jumlah) as v_jumlah
                        FROM tm_debet_nota a
                        INNER JOIN tm_debet_nota_item b ON b.id_debet = a.id
                        JOIN tr_status_document d ON (a.i_status = d.i_status)
                        join tr_bagian ee on (ee.id_company = a.id_company and ee.id = a.id_bagian)
                        JOIN tr_departement_cover e ON (e.i_bagian = ee.i_bagian AND ee.id_company = e.id_company)
                        LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
                        LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
                        WHERE a.i_status <> '5'
                            AND a.id_company = '$idcompany'
                            AND e.i_departement = '$this->i_departement'
                            AND e.i_level = '$this->i_level'
                            AND username = '$this->username'
                            $where
                        group by 1,2,3,4,5,6,7,8,9,10
                ) as a
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                order by case i_status when '2' then 1 else 2 end, d_document asc
        SQL;

        $datatables->query($sql,false);

        $datatables->edit('v_jumlah', function ($data) {
            return number_format($data['v_jumlah'],2);
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add(
            'action',
            function ($data) use ($search_product) {
                $id      = trim($data['id']);
                $i_menu  = $data['i_menu'];
                $i_status = $data['i_status'];
                $i_level = $data['i_level'];
                $folder  = $data['folder'];
                $dfrom   = $data['dfrom'];
                $dto     = $data['dto'];
                $id_closing     = $data['id_closing'];
                $data    = '';

                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/index_ref_view/$id/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;";
                }
                if($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/index_ref_edit/$id/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 7) && $i_status == '2') {
                        if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/index_ref_approve/$id/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 4) && ($i_status == '1')) {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$search_product\"); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                    }
                }
                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('id_company');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }


    public function bagian()
    {
        $sql = <<<SQL
            SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
            ORDER BY 4, 3 ASC NULLS LAST
        SQL; 
        return $this->db->query($sql, false);
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tm_debet_nota');
        return $this->db->get()->row()->id + 1;
    }

    public function list_referensi_data($id_company, $d_from, $d_to)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            select ROW_NUMBER() OVER() AS NO, a.i_rv_item, b.i_rv_id, b.d_rv, c.e_area, a.e_remark, a.v_rv_saldo as v_rv, k.id_closing
            from tm_rv_item a
            inner join tm_rv b on b.i_rv = a.i_rv
            inner join tr_area c on c.id = b.i_area and b.i_company = any(c.id_company)
            INNER JOIN tr_coa g ON (g.id = a.i_coa AND g.f_debet_nota = 't')
            LEFT JOIN tr_rv_refference_type f ON (f.i_rv_refference_type = a.i_rv_refference_type)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(b.d_rv, 'yyyymm'))
            where b.i_company = $id_company 
            -- and b.d_rv between '$d_from' and '$d_to'
            and i_status = '6' 
            and a.v_rv_saldo > 0 
            and a.v_rv_saldo <= 1000 
            and a.i_rv_item not in (
                select id_rv_item 
                from tm_debet_nota_item a
                inner join tm_debet_nota b on b.id = a.id_debet
                where b.id_company = $id_company and b.i_status in ('1', '2', '3', '6')
            )
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('d_rv', function($row) {
            return date('d-m-Y', strtotime($row['d_rv']));
        });
        
        $datatables->add('action', function ($row) {
            $no = $row['no'];
            $i_rv_item = $row['i_rv_item'];
            $v_rv = $row['v_rv'];
            $id_closing = $row['id_closing'];
            
            $data = '';
            if($id_closing == null) {
                $data = <<<HTML
                    <label class="custom-control custom-checkbox">
                    <input type="checkbox" id="cb_$no" name="items[$no][chk]" class="custom-control-input">
                    <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                    <input name="items[$no][i_rv_item]" value="$i_rv_item" type="hidden">
                    <input name="items[$no][v_rv]" value="$v_rv" type="hidden">
                HTML;
            }

            return $data;
        });

        $datatables->hide('i_rv_item');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function list_referensi_data_edit($id_company, $id, $d_from, $d_to)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            select row_number() over() as no, i_rv_item, i_rv_id, d_rv, e_area, e_remark, v_rv, id_debet_nota, k.id_closing from (
                select
                    a.i_rv_item,
                    b.i_rv_id,
                    b.d_rv,
                    c.e_area,
                    a.v_rv_saldo as v_rv,
                    a.e_remark,
                    h.id as id_debet_nota
                from
                    tm_rv_item a
                inner join tm_rv b on
                    b.i_rv = a.i_rv
                inner join tr_area c on
                    c.id = b.i_area
                    and b.i_company = any(c.id_company)
                inner join tr_coa g on
                    (g.id = a.i_coa
                        and g.f_debet_nota = 't')
                left join tr_rv_refference_type f on
                    (f.i_rv_refference_type = a.i_rv_refference_type)
                left join tm_debet_nota_item h on
                    (h.id_rv_item = a.i_rv_item
                        and h.id_debet = $id)
                where
                    b.i_company = $id_company
                    -- and b.d_rv between '$d_from' and '$d_to'
                    and i_status = '6'
                    and a.v_rv_saldo > 0 
                    and a.v_rv_saldo <= 1000
                    and a.i_rv_item not in (
                    select
                        id_rv_item
                    from
                        tm_debet_nota_item a
                    inner join tm_debet_nota b on
                        b.id = a.id_debet
                    where
                        b.id_company = $id_company
                        and b.i_status in ('1', '2', '3', '6')
                            and b.id <> $id )
                union
                select
                    aa.i_rv_item,
                    b.i_rv_id,
                    b.d_rv,
                    c.e_area,
                    aa.v_rv_saldo as v_rv,
                    aa.e_remark,
                    a.id as id_debet_nota
                from
                    tm_debet_nota_item a
                inner join tm_rv_item aa on
                    aa.i_rv_item = a.id_rv_item
                inner join tm_rv b on
                    b.i_rv = aa.i_rv
                inner join tr_area c on
                    c.id = b.i_area
                    and b.i_company = any(c.id_company)
                inner join tr_coa g on
                    (g.id = aa.i_coa
                        and g.f_debet_nota = 't')
                left join tr_rv_refference_type f on
                    (f.i_rv_refference_type = aa.i_rv_refference_type)
                where
                    b.i_company = $id_company
                    and a.id_debet = $id
            ) a
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_rv, 'yyyymm'))
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('d_rv', function($row) {
            return date('d-m-Y', strtotime($row['d_rv']));
        });
        
        $datatables->add('action', function ($row) {
            $no = $row['no'];
            $i_rv_item = $row['i_rv_item'];
            $v_rv = $row['v_rv'];
            $id_debet_nota = $row['id_debet_nota'];
            $id_closing = $row['id_closing'];
            $checked = '';
            if($id_debet_nota != null) {
                $checked = 'checked';
            }
            $data ='';
            if($id_closing == null) {
                $data = <<<HTML
                    <label class="custom-control custom-checkbox">
                    <input type="checkbox" id="cb_$no" name="items[$no][chk]" $checked class="custom-control-input">
                    <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                    <input name="items[$no][i_rv_item]" value="$i_rv_item" type="hidden">
                    <input name="items[$no][v_rv]" value="$v_rv" type="hidden">
                HTML;
            }

            return $data;
        });

        $datatables->hide('i_rv_item');
        $datatables->hide('id_debet_nota');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function list_referensi_data_view($id_company, $id, $d_from, $d_to)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            select
                ROW_NUMBER() OVER() AS NO,
                aa.i_rv_item,
                b.i_rv_id,
                b.d_rv,
                c.e_area,
                aa.e_remark,
                a.v_jumlah as v_rv,
                a.id as id_debet_nota,
                k.id_closing
            from
                tm_debet_nota_item a
            inner join tm_rv_item aa on
                aa.i_rv_item = a.id_rv_item
            inner join tm_rv b on
                b.i_rv = aa.i_rv
            inner join tr_area c on
                c.id = b.i_area
                and b.i_company = any(c.id_company)
            inner join tr_coa g on
                (g.id = aa.i_coa
                    and g.f_debet_nota = 't')
            left join tr_rv_refference_type f on
                (f.i_rv_refference_type = aa.i_rv_refference_type)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(b.d_rv, 'yyyymm'))
            where
                b.i_company = $id_company
                and a.id_debet = $id
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('d_rv', function($row) {
            return date('d-m-Y', strtotime($row['d_rv']));
        });
        
        // $datatables->add('action', function ($row) {
        //     $no = $row['no'];
        //     $i_rv_item = $row['i_rv_item'];
        //     $v_rv = $row['v_rv'];
        //     $id_debet_nota = $row['id_debet_nota'];
        //     $checked = '';
        //     if($id_debet_nota != null) {
        //         $checked = 'checked';
        //     }
            
        //     $row = <<<HTML
        //         <label class="custom-control custom-checkbox">
        //         <input type="checkbox" id="cb_$no" name="items[$no][chk]" $checked class="custom-control-input">
        //         <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
        //         <input name="items[$no][i_rv_item]" value="$i_rv_item" type="hidden">
        //         <input name="items[$no][v_rv]" value="$v_rv" type="hidden">
        //     HTML;

        //     return $row;
        // });

        $datatables->hide('i_rv_item');
        $datatables->hide('id_debet_nota');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function generate_nomor_dokumen($date) 
    {
        $prefix = 'FP';

        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $e_periode = date('Y-m', strtotime($date));
        $where_tanggal = " AND to_char(a.d_document, 'yyyy-mm') = '$e_periode'";
        $ym = date('ym', strtotime($date));

        $sql = <<<SQL
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS cnt
            FROM $this->table_header a
            INNER JOIN public.company d ON d.id = a.id_company
            WHERE a.id_company = '$this->id_company'
                $where_tanggal
                AND a.i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = (int) $query->row()->cnt +1;
        $max = sprintf('%06d', $result);

        return "$prefix-$ym-$max";
    }

    public function insert_header($id, $i_document, $d_document, $id_company
    )
    {
        $id_bagian = $this->db->query("SELECT id FROM tr_bagian where id_company = $id_company and i_type = '14' and f_status = 't'")->row()->id;
        $data = [
            'id'         => $id,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_company' => $id_company,
            'id_bagian' => $id_bagian, // AR
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header(
        $id, $i_document, $d_document, $id_company
    )
    {
        $data = [
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_company' => $id_company,
            'i_status' => '1',
            'd_update' => date("Y-m-d H:i:s"),
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function delete_detail($id) 
    {
        $this->db->where('id_debet', $id);
        $this->db->delete($this->table_item);
    }

    public function insert_detail(
        $insert_id, $id_document_ref, $v_rv, $n_item_no
    ) {      

        $data = [
            'id_debet' => $insert_id,
            'id_rv_item' => $id_document_ref,
            'v_jumlah' => $v_rv,
            'n_item_no' => $n_item_no,
        ];

        $this->db->insert($this->table_item, $data);

    }

    public function update_rv_item($id)
    {
        $sql = <<<SQL
            with select_nota_debet as (
                SELECT id_rv_item FROM tm_debet_nota_item where id_debet = $id
            )
            UPDATE tm_rv_item SET v_rv_saldo = 0 WHERE i_rv_item IN (select id_rv_item from select_nota_debet)
        SQL;
        $this->db->query($sql);
    }

    public function data_header($id)
    {
        $sql = <<<SQL
            SELECT a.*
            FROM $this->table_header a
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function data_detail($id)
    {
        $sql = <<<SQL
            SELECT b.*, COALESCE(j1.i_document, j2.i_document, j3.i_document) AS i_document_ref,
                c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON b.id_document = a.id
            LEFT JOIN tm_masuk_qc j1 ON j1.id = b.id_document_ref AND b.table_name = 'tm_masuk_qc'
            LEFT JOIN tm_masuk_makloon_packing j2 ON j2.id = b.id_document_ref AND b.table_name = 'tm_masuk_makloon_packing'
            LEFT JOIN tm_masuk_gudang_jadi j3 ON j3.id = b.id_document_ref AND b.table_name = 'tm_masuk_gudang_jadi'
            INNER JOIN tr_product_base c ON c.id = b.id_product_base
            INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
            INNER JOIN tr_size e ON e.id = c.id_size
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '9' || $istatus == '5') {
            // action batal atau hapus
            $this->db->where('id', $id);
            $this->db->update($this->table_header, ['i_status' => $istatus]);
        } else {
            if ($istatus == '3' || $istatus == '11') {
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
                } else if ($istatus == '11') {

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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_notabtb');", FALSE);
                }
            } else {
                $data = array(
                    'i_status'  => $istatus,
                );
            }
            $this->db->where('id', $id);
            $this->db->update($this->table_header, $data);

            // last status = nunggu bayar
            if (@$data['i_status'] == '6') {
                $this->update_rv_item($id);
            }
        }
    }
}

/* End of file Mmaster.php */


