<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->company     = $this->session->id_company;
        $this->departement = $this->session->i_departement;
        $this->username    = $this->session->username;
        $this->level       = $this->session->i_level;
    }

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND COALESCE(a.d_koreksi,a.d_document) BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT NO,id,i_bagian,i_document,d_document,id_customer,e_customer_name,d_koreksi,e_koreksi_alasan,i_status,i_koreksi_status,i_level,e_level_name,id_closing,i_menu,e_status_name, label_color,folder,dfrom,dto FROM (
            SELECT 
                row_number() over() AS NO,
                a.id,
                a.i_bagian,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_customer,
                b.e_customer_name,
                a.d_koreksi,
                a.e_koreksi_alasan,
                a.i_koreksi_status,
                a.i_status,
                l.i_level,
                l.e_level_name,
                k.id_closing,
                d.e_status_name,
                d.label_color,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_sj a 
            JOIN tr_customer b ON (
                a.id_customer = b.id AND a.id_company = b.id_company
            )
            JOIN tr_status_document d ON (a.i_koreksi_status = d.i_status)
            LEFT JOIN public.tr_menu_approve e on (
                a.i_approve_urutan_koreksi = e.n_urut and e.i_menu = '$i_menu'
            )
            LEFT JOIN public.tr_level l on 
                (e.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE
                (a.i_koreksi_status IS NOT NULL OR a.i_koreksi_status::int = 0)
                AND a.id_company = $this->company 
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company) 
                $and
            ORDER BY
                a.id DESC
        ) a
        -- order by case when a.i_status = '2' then 1 else 2 end
        ",
            FALSE
        );

        $datatables->edit('i_koreksi_status', function ($data) {
            $i_status = $data['i_koreksi_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status_koreksi = $data['i_koreksi_status'];
            $i_status = $data['i_status'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing = $data['id_closing'];
            $i_bagian = $data['i_bagian'];
            $i_level = $data['i_level'];
            $d_document = $data['d_document'];
            $data     = '';

            $data = "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_bagian/$d_document\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status_koreksi == '1' || $i_status_koreksi == '2' || $i_status_koreksi == '17') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_bagian/$d_document\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 4)  && ($i_status_koreksi == '1' || $i_status_koreksi == '17')) {
                    // $data .= "<a href=\"#\" title='Batal Koreksi' onclick='batal_koreksi(\"$id\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                    $data .= "<a href=\"#\" title='Batal SJ' onclick='batal_document(\"$id\",9); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }

                // approval edit
                if (check_role($i_menu, 7) && ($i_status_koreksi == '2' || $i_status_koreksi == '16')) {
                    if ($i_level == $this->i_level || 1 == $this->i_level) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_bagian/$d_document\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-2'></i></a>";
                    }
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_level');
        $datatables->hide('i_status');
        $datatables->hide('id_customer');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        $datatables->hide('e_status_name');
        $datatables->hide('i_bagian');
        $datatables->hide('label_color');
        return $datatables->generate();
    }

    public function get_referensi($id_company)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT rOW_NUMBER () over() AS NO, 
                a.id,
                a.d_document,
                coalesce(a.i_document_new, a.i_document) AS i_document,
                ab.i_document AS i_spb,
                ab.i_referensi AS i_op,
                b.e_customer_name,
                k.id_closing
            FROM tm_sj a
            LEFT JOIN tm_spb ab ON (ab.id = a.id_document_reff AND a.e_table_name = 'tm_spb')
            INNER JOIN tr_customer b ON b.id = a.id_customer
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.id_company = '$id_company' AND a.i_status = '6'
                AND a.d_document >= date_trunc('month', current_date - INTERVAL '1 month')::date 
                AND (a.id NOT IN (
                        SELECT DISTINCT c.id_document 
                        FROM tm_nota_penjualan a
                        INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                        INNER JOIN tm_sj_item c ON (c.id = b.id_document_reff)
                        WHERE a.id_company = $id_company AND a.i_status IN ('1','2','3','6')
                        AND a.d_document >= date_trunc('month', current_date - INTERVAL '1 month')::date 
                    )
                    AND 
                    a.id NOT IN (                        
                        SELECT c.id_sj
                        FROM tm_sl a
                        INNER JOIN tm_sl_item c ON (c.id_sl = a.id)
                        WHERE a.id_company = $id_company AND a.i_status IN ('1','2','3','6')
                        AND a.d_sl >= date_trunc('month', current_date - INTERVAL '1 month')::date 
                    )
                )
                AND (a.i_koreksi_status IS NULL OR COALESCE(a.i_koreksi_status::INT, 0) = 0)
                ORDER BY a.d_document desc, a.id DESC
        SQL;
        $datatables->query($sql);

        $datatables->add('action', function ($data) {
            $id = $data['id'];
            $id_closing = $data['id_closing'];
            $data = '';
            if ($id_closing == null) {
                $data .= "
                    <label class=\"custom-control custom-checkbox\">
                    <input type=\"checkbox\" id=\"chk$id\" name=\"chk[]" . $id . "\" class=\"custom-control-input\" data-value=\"$id\">
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>";
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 2) AS kode
            FROM tm_nota_penjualan
            WHERE 
                i_status <> '5'
                --AND i_bagian = '$ibagian'
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'FP';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 9, 6)) AS max
            FROM
                tm_nota_penjualan
            WHERE 
                i_status <> '5'
                --AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND substring(i_document, 1, 2) = '$kode'
                AND substring(i_document, 4, 2) = substring('$thbl',1,2)
                AND to_char (d_document, 'yyyy') >= '$tahun'
            ", FALSE);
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

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' 
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    function get_customer($id_sj, $id_customer)
    {
        $and   = " where id IN (" . $id_sj . ") and id_customer = '$id_customer' ";


        $this->db->select(" 
        id_customer, n_ppn, to_char(tgl, 'dd-mm-yyyy') as tgl, to_char(tgl, 'yyyymm') as periode, to_char(tgl, 'yyyy') as tahun, c.e_customer_name,  c.n_customer_toplength, c.f_pkp,
        x.v_kotor, x.v_diskon, x.v_ppn, x.v_dpp, x.v_bersih  from (
           select id_customer, n_ppn, max(d_document) as tgl, sum(v_kotor) as v_kotor, sum(v_diskon) as v_diskon , sum(v_ppn) as v_ppn, sum(v_dpp) as v_dpp, sum(v_bersih) as v_bersih from tm_sj $and group by id_customer, n_ppn
        ) as x 
        inner join tr_customer c on (x.id_customer = c.id) 
    ", FALSE);
        return $this->db->get();
    }


    function get_item2($idsj)
    {
        $where   = " AND id_document IN (" . $idsj . ")";
        $this->db->select(" 
        a.id,a.id_document, coalesce(b.i_document_new, b.i_document) AS i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, c.i_product_base, 
        c.e_product_basename,a.n_quantity, a.v_price, a.n_diskon1, a.v_diskon1, a.n_diskon2, a.v_diskon2,  a.n_diskon3, 
        a.v_diskon3,a.v_diskon_tambahan, a.v_diskon_total, a.v_total, a.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a 
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tr_product_base c on (a.id_product = c.id and a.id_company = c.id_company)
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        WHERE a.n_quantity > 0 $where order by b.id , c.e_product_basename 
      ", FALSE);
        return $this->db->get();
    }

    public function get_head_edit($id)
    {
        $this->db->select("a.i_koreksi_status AS i_status, a.id_company, a.id, coalesce(a.i_document_new, a.i_document) AS i_document, to_char(a.d_document, 'dd-mm-yyyy') as d_document,
            a.i_bagian, a.id_customer, a.e_customer_name, a.e_remark, c.e_bagian_name, 
            a.d_koreksi, a.e_koreksi_alasan, concat(s.i_document,case when length(s.i_referensi) > 1 then '/' else '' end,s.i_referensi) AS i_referensi, to_char(s.d_document, 'dd-mm-yyyy') AS d_referensi,
            r.e_area, t.e_city_name, a.e_remark_scan, s.f_jasa
            from tm_sj a
            inner join tr_customer b on (a.id_customer = b.id) 
            inner join tr_area r on (r.id = b.id_area)
            left join tr_city t on (t.id = b.id_city)
            inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
            inner join public.company com ON (com.id = a.id_company)
            inner join tm_spb s on (s.id = a.id_document_reff AND a.e_table_name = 'tm_spb')
            where a.id = '$id'
      ", FALSE);
        return $this->db->get();
    }

    function get_item_edit($id_nota)
    {
        $this->db->select(" 
        a.id id_document_refferensi, a.id_document, coalesce(b.i_document_new, b.i_document) AS i_document, to_char(b.d_document, 'dd-mm-yyyy') as d_document, a.id_product, c.i_product_base, c.e_product_basename,
        a.n_quantity_sisa as n_quantity_sj, d.n_quantity,
        d.v_price, d.n_diskon1, d.v_diskon1, d.n_diskon2, d.v_diskon2,  d.n_diskon3, d.v_diskon3,
        d.v_diskon_tambahan, d.v_diskon_total, d.v_total, d.e_remark, cc.e_color_name, s.e_remark AS e_size_remark
        from tm_sj_item a 
        inner join tm_sj b on (a.id_document = b.id and a.id_company = b.id_company)
        inner join tr_product_base c on (a.id_product = c.id and a.id_company = c.id_company)
        inner join tm_nota_penjualan_item d on (d.id_document_reff = a.id)
        left join tr_color cc ON cc.i_color = c.i_color AND cc.id_company = c.id_company
        left join tr_size s ON s.id = c.id_size
        where d.id_document = '$id_nota'
        order by b.id , c.e_product_basename
      ", FALSE);
        return $this->db->get();
    }

    public function get_item_edit_new($id, $i_bagian, $d_document = null)
    {
        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        return $this->db->query(
            "SELECT c.id_product, e.i_product_base, e.e_product_basename, cc.e_color_name, s.e_size_name, c.n_quantity AS nquantity_permintaan, d.*, 
            /* f.saldo_akhir */
            c.n_quantity /* - coalesce(d.n_quantity,0) */ AS nquantity_pemenuhan,
            COALESCE(CASE WHEN a.id_jenis_barang_keluar = '1' THEN f.n_saldo_akhir ELSE f.n_saldo_akhir_gradeb END, 0) AS saldo_akhir,
            b.f_jasa
            FROM tm_sj a
            INNER JOIN tm_spb b ON (b.id = a.id_document_reff)
            INNER JOIN tm_spb_item c ON (c.id_document = b.id)
            INNER JOIN tm_sj_item d ON (d.id_document_reff = c.id_document AND c.id_product = d.id_product)
            INNER JOIN tr_product_base e ON (e.id = c.id_product)
            INNER JOIN tr_color cc ON (cc.i_color = e.i_color AND e.id_company = cc.id_company)
            LEFT JOIN tr_size s ON (s.id = e.id_size)
            LEFT JOIN f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','$i_bagian') f ON (f.id_product_base = c.id_product) 
            WHERE a.id = $id 
            ORDER BY c.id"
        );
    }

    public function updatedetail($id_item, $nquantity, $eremark)
    {
        $data = [
            'n_quantity'        => $nquantity,
            'n_quantity_sisa'   => $nquantity,
            'e_remark'          => $eremark,
        ];

        $this->db->where('id', $id_item);
        $this->db->update('tm_sj_item', $data);
    }

    public function updateheader($id, $e_koreksi_alasan)
    {

        $data = array(
            'e_koreksi_alasan' => $e_koreksi_alasan,
            'd_koreksi' => current_datetime(),
            'i_koreksi_status' => '1',
        );
        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data);
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/
    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_nota_penjualan_item');
    }

    /* ----------------------- GET NAMA STATUS ----------------*/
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
            $awal = $this->db->query(
                "SELECT b.i_menu , a.i_approve_urutan_koreksi AS i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                FROM tm_sj a
				INNER JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2")->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_koreksi_status'  => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan_koreksi'  => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("DELETE from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $this->db->query(
                        "UPDATE tm_spb_item a SET n_quantity_sisa = a.n_quantity - b.n_realisasi, n_deliver = b.n_realisasi FROM (
                            SELECT b.id, a.n_quantity AS n_realisasi
                            FROM tm_sj_item a 
                            INNER JOIN tm_spb_item b ON (b.id_document = a.id_document_reff AND a.id_product = b.id_product)
                            WHERE a.id_document = '$id'
                        ) b WHERE a.id = b.id"
                    );
                    $data = array(
                        'i_status'  => $istatus,
                        'i_koreksi_status'  => $istatus,
                        'i_approve_urutan_koreksi'  => $awal->i_approve_urutan + 1,
                        'e_approve_koreksi' => $this->username,
                        'd_approve_koreksi' => current_datetime(),
                        'f_printed' => 'f'
                    );
                } else {
                    $data = array(
                        'i_approve_urutan_koreksi'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) 
                VALUES ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sj');", FALSE);
            }
        } else {
            $data = array(
                'i_koreksi_status'  => $istatus,
            );
        }

        $this->db->where('id', $id);
        $this->db->update('tm_sj', $data);
    }

    public function changestatus_koreksi($id, $istatus)
    {
        // batal faktur sampai ke SJ dan SPB
        if ($istatus == '9') {
            // batal nota
            $sql = "UPDATE tm_sj SET i_status = '9', i_koreksi_status = '9', d_koreksi = current_date, e_koreksi_alasan = 'Batal SJ' WHERE id = $id";
            $this->db->query($sql);

            // batal SPB
            $sql = <<<SQL
                UPDATE tm_spb a SET i_status = '9' WHERE id IN (SELECT id_document_reff FROM tm_sj WHERE id = '$id')
            SQL;
            $this->db->query($sql);

            return true;
        }

        // jika batch id
        if (is_array($id)) {
            foreach ($id as $_id) {
                $data = array(
                    'i_status'  => $istatus,
                    'i_koreksi_status'  => $istatus,
                );
                $this->db->where_in('id', $_id);
                $this->db->update('tm_sj', $data);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
                'i_koreksi_status'  => $istatus,
            );

            $this->db->where_in('id', $id);
            $this->db->update('tm_sj', $data);
        }
    }

    public function approve_edit($id)
    {
        $data = array(
            'i_koreksi_status'  => '1',
        );

        $this->db->where_in('id', $id);
        $this->db->update('tm_sj', $data);
    }

    public function is_document_has_item_jasa($id)
    {
        $sql = <<<SQL
            SELECT b.f_jasa
            FROM tm_sj a
            INNER JOIN tm_spb b ON b.id = a.id_document_reff AND a.e_table_name = 'tm_spb'
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0 && @$query->row()->f_jasa == 't') {
            return true;
        }

        return false;
    }

    public function cekStokProduct($id, $check_order = false)
    {
        $row = $this->db->query("SELECT d_document, i_bagian, id_jenis_barang_keluar FROM tm_sj WHERE id = '$id'")->row();
        $d_document = $row->d_document;
        $i_bagian = $row->i_bagian;
        $id_jenis_barang_keluar = $row->id_jenis_barang_keluar;
        /** build param */
        $periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));
        $date_2 = date('Y-m-d');

        if ($check_order == false) {
            /** CEK STOK */
            $list_product = $this->db->query(
                "WITH cek_saldo as (
                    SELECT b.i_product_base, sum(n_quantity) AS n_quantity, sum(coalesce(s.n_saldo_akhir,0)) AS n_quantity_stok
                    FROM tm_sj_item a
                    INNER JOIN tr_product_base b ON a.id_product =  b.id
                    LEFT JOIN produksi.f_mutasi_stock_gudang_jadi_git($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$date_1', '$date_2', '$i_bagian') c ON (c.id_product_base = b.id),
                    LATERAL (
                        SELECT CASE WHEN '$id_jenis_barang_keluar' = 1 THEN n_saldo_akhir
                            ELSE n_saldo_akhir_gradeb
                        END AS n_saldo_akhir
                    ) s
                    WHERE a.id_document = $id
                    GROUP BY 1
                )
                SELECT string_agg(i_product_base, ', ') as i_product 
                FROM cek_saldo
                where n_quantity > n_quantity_stok"
            );
        } else {
            /** CEK ORDER */
            $list_product = $this->db->query(
                "WITH cek_saldo as (
                    SELECT c.i_product_base, sum(a.n_quantity) AS n_quantity, sum(b.n_quantity) AS n_quantity_order
                    FROM tm_sj_item a 
                    INNER JOIN tm_spb_item b ON (b.id_document = a.id_document_reff AND a.id_product = b.id_product)
                    INNER JOIN tr_product_base c ON (c.id = a.id_product)
                    WHERE a.id_document = '$id'
                    GROUP BY 1
                )
                SELECT string_agg(i_product_base, ', ') as i_product 
                FROM cek_saldo
                where n_quantity > n_quantity_order"
            );
        }
        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product != null) {
            return $list_product->row()->i_product;
        }
        return true;
    }
}
/* End of file Mmaster.php */
