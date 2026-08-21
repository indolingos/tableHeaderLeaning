<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $id_area, $dfrom, $dto)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        
        $datatables->query("SELECT
                a.id as no,
                a.id as id,
                '[' || b.i_area || '] - ' || b.e_area AS e_area,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                to_char(a.d_receive, 'dd-mm-yyyy') as d_receive,
                v_jumlah AS v_jumlah,
                a.id_area,
                a.i_status,
                c.e_status_name,
                c.label_color,
                f.i_level,
                l.e_level_name,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder
            FROM tm_ttd_nota a 
            JOIN tr_area b ON (a.id_area = b.id) 
            JOIN tr_status_document c ON (a.i_status = c.i_status) 
            LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.id_company = '$this->id_company' and a.id_area = $id_area AND a.i_status <> '5'AND a.d_document BETWEEN to_date('$dfrom','dd-mm-yyyy') AND to_date('$dto','dd-mm-yyyy')
                AND b.i_area IN (SELECT i_area FROM public.tm_user_area WHERE id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY a.i_document asc
        ", false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_jumlah', function ($data) {
            return 'Rp.' . number_format($data['v_jumlah']);
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $id_area = $data['id_area'];
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $d_receive = $data['d_receive'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $id_closing = $data['id_closing'];
            $data = '';

            /*
            $data .= "<div class=\"text-center\"><div class=\"btn-group\">" .
                "<button type=\"button\" class=\"btn btn-block btn-outline-info btn-sm dropdown-toggle\" data-toggle=\"dropdown\">"
                . 'Aksi' .
                "</button><div class=\"dropdown-menu\" role=\"menu\">";
            */

            
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$id_area/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success ml-2 fa-lg'></i></a>";
                //$data .= "<a class=\"dropdown-item\" href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class=\"ti-eye text-success ml-2 fa-lg\"></i><span>" . 'Detail' . "</span></a>";
            }

            
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$id_area/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt ml-2 fa-lg'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$id_area/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary ml-2 fa-lg'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger ml-2 fa-lg'></i></a>";
                }

                if (check_role($i_menu, 5)) {
                    //$id = encrypt_url($id);
                    /*
                    if ($i_status == '6' or $i_status == '4') {
                        $data .= "<a href=\"#\" title='Cetak DT' onclick='cetak(\"$id\",\"t\"); return false;'><i class='ti-printer fa-lg ml-2 text-warning'></i></a>";
                        $data .= "<a href=\"#\" title='Cetak Kontrabon' onclick='cetak(\"$id\",\"f\"); return false;'><i class='ti-printer fa-lg ml-2 text-primary'></i></a>";
                    }
                    */
                }
    
                if (check_role($i_menu, 9) && $i_status == '6' && $d_receive == null) {
                    $data .= "<a href=\"#\" title='Receive' onclick='show(\"$folder/cform/receive/$id/$id_area/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary ml-2 fa-lg'></i></a>";
                }
                
            }
            //$data .= "</div></div></div>";
            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id');
        $datatables->hide('id_area');
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function area()
    {
        return $this->db->query(
            "SELECT id, i_area, e_area FROM tr_area ta 
            WHERE f_status = 't' 
            AND i_area IN (SELECT i_area FROM public.tm_user_area WHERE id_company = '$this->id_company' AND username = '$this->username')
            AND $this->id_company = ANY(ta.id_company)
            AND ta.id in (select id_area from tm_nota_penjualan where i_status='6' and id_company = $this->id_company and d_terima_faktur isnull)
            ORDER BY 2,3"
        );
    }
    
    /** Get Nota */
    public function get_nota($cari, $id_area, $periode, $awal_nota)
    {
        $dfrom = formatYMD('01-01-'.$periode);
        $dto = formatYMD('31-12-'.$periode);
        $where = '';
        if($awal_nota != null) {
            $where = " AND a.i_document >= '$awal_nota'";
        }
        $sql = <<<SQL
            SELECT
                coalesce(a.i_document_new, a.i_document) AS i_nota,
                a.id AS i_nota_id,
                a.d_document AS d_nota
            FROM tm_nota_penjualan a
            WHERE
                i_status = '6' 
                AND (coalesce(a.i_document_new, a.i_document) ILIKE '%$cari%')
                AND d_document BETWEEN '$dfrom' AND '$dto' 
                AND id_company = $this->id_company 
                AND id_area=$id_area                
                and a.f_ttd_nota = 'f'
                AND a.v_sisa = a.v_bersih
            ORDER BY 1 ASC
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function get_nota_x($id_area, $periode) {
        $dfrom = formatYMD('01-01-'.$periode);
        $dto = formatYMD('31-12-'.$periode);
    
        return $this->db->query(
            "SELECT id as i_nota_id, coalesce(i_document_new,i_document) as i_nota, to_char(d_document, 'dd-mm-yyyy') as d_nota 
                from tm_nota_penjualan where i_status = '6' 
                AND d_document BETWEEN '$dfrom' AND '$dto' 
                AND id_company = $this->id_company 
                AND id_area=$id_area
            order by 1 asc"
        );
    }

    public function get_detail_nota_render($id_area, $nota_satuan, $awal_nota, $akhir_nota, $f_filter)
    {
        $where = "";
        if($f_filter == 'true') {
            $nota_satuan = to_pg_string($nota_satuan);
            $where = "AND coalesce(a.i_document_new, a.i_document) IN ($nota_satuan)";
        } else {
            $where = "AND coalesce(a.i_document_new, a.i_document) BETWEEN '$awal_nota' AND '$akhir_nota'";
        }
        return $this->db->query("SELECT
                coalesce(a.i_document_new, a.i_document) i_nota,
                a.id i_nota_id,
                a.d_document d_nota,
                to_char(a.d_document, 'DD-MM-YYYY') AS date_nota,
                to_char(a.d_document+a.n_customer_toplength::int, 'DD-MM-YYYY') AS date_jtempo,
                '[' || b.i_customer || '] - ' || b.e_customer_name AS e_customer,
                '[' || c.i_area || '] - ' || c.e_area AS e_area,
                a.v_bersih v_nota_netto
            FROM
                tm_nota_penjualan a
            INNER JOIN tr_customer b ON
                (b.id = a.id_customer)
            INNER JOIN tr_area c ON
                (c.id = a.id_area)
            WHERE
                a.id_company = $this->id_company
                and a.id_area = $id_area
                and a.i_status='6'
                and a.f_ttd_nota='f' 
                and a.v_sisa = a.v_bersih
                $where
            ORDER BY 2 ASC
        ", FALSE);
    }

    /*----------  RUNNING ID  ----------*/

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    /** ketentuan nomor dokumen, reset per Area, per bulan */
    public function runningnumber($date, $ibagian, $id_area)
    {
        $prefix = 'TTD';
        $area = '00';

        /** kode area */
        $sql = "SELECT * FROM tr_area WHERE id = $id_area";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $result = $query->row();
            $area = $result->i_area;
        }

        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $periode = date('Y-m', strtotime($date));
        $ym = date('ym', strtotime($date));

        $sql = <<<SQL
            SELECT 
                COALESCE (
                            MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer))
                            , 0
                ) + 1 AS cnt
            FROM tm_ttd_nota a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
            INNER JOIN tr_type c ON	c.i_type = b.i_type
            INNER JOIN public.company d ON d.id = a.id_company
            WHERE a.id_company = $this->id_company 
                AND a.id_area = $id_area
                AND to_char(a.d_document, 'yyyy-mm') = '$periode'
                AND a.i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = (int) $query->row()->cnt;
        $max = sprintf('%04d', $result);       

        $generated = "$prefix-$area-$ym-$max";

        return $generated;
    }

    /** list nota dengan kode group bayar */
    public function nota($cari, $id_area)
    {
        $sql = <<<SQL
                WITH CTE AS (
                    SELECT id, i_kode_group_bayar 	
                    FROM tr_customer 
                    WHERE id_company = $this->id_company AND f_status = 't'
                        AND id_area = $id_area AND i_kode_group_bayar IS NOT NULL
                )
                SELECT
                    a.id,
                    COALESCE(a.i_document_new,a.i_document) AS i_document,
                    a.d_document,
                    c.i_customer,
                    '[ ' || c.i_customer || ' ] - ' || c.e_customer_name || COALESCE(' / '||c.i_kode_group_bayar, '')
                    AS e_customer_name
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN (
                            SELECT
                                DISTINCT id_area,
                                b.id_document
                            FROM tm_sj a
                            INNER JOIN tm_sj_item c ON (c.id_document = a.id)
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)
                    ) b ON (b.id_document = a.id)
                WHERE
                    a.i_status = '6'
                    AND a.id_company = $this->id_company
                    AND b.id_area = $id_area
                    AND (
                            COALESCE(a.i_document_new, a.i_document) ILIKE '%$cari%' 
                            OR c.e_customer_name ILIKE '%$cari%' 
                            OR c.i_customer ILIKE '%$cari%'
                            OR c.i_kode_group_bayar ILIKE '%$cari%'
                        )
                    AND NOT a.id IN (
                        SELECT id_document FROM tm_ttd_nota_item
                        WHERE id_document NOT IN (
                            SELECT b.id_document
                            FROM tm_ttd_nota a
                            INNER JOIN tm_ttd_nota_item b ON (b.id_document = a.id)
                            WHERE a.i_status <> '5' AND a.id_company = $this->id_company
                        )
                    )
                UNION ALL
                SELECT
                    a.id,
                    COALESCE(a.i_document_new,a.i_document) AS i_document,
                    a.d_document,
                    c.i_customer,
                    '[ ' || c.i_customer || ' ] - ' || c.e_customer_name || COALESCE(' / '||c.i_kode_group_bayar, '')
                    AS e_customer_name
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer c ON (c.id = a.id_customer)
                INNER JOIN (
                            SELECT
                                DISTINCT id_area,
                                b.id_document
                            FROM tm_sj a
                            INNER JOIN tm_sj_item c ON (c.id_document = a.id)
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)
                    ) b ON (b.id_document = a.id)
                WHERE
                    a.i_status = '6'
                    AND c.i_kode_group_bayar IN (
                        SELECT i_kode_group_bayar FROM CTE
                    )
                    AND a.id_company = $this->id_company
                    AND (
                            COALESCE(a.i_document_new, a.i_document) ILIKE '%$cari%' 
                            OR c.e_customer_name ILIKE '%$cari%' 
                            OR c.i_customer ILIKE '%$cari%'
                            OR c.i_kode_group_bayar ILIKE '%$cari%'
                        )
                    AND NOT a.id IN (
                        SELECT id_document FROM tm_ttd_nota_item
                        WHERE id_document NOT IN (
                            SELECT b.id_document
                            FROM tm_ttd_nota a
                            INNER JOIN tm_ttd_nota_item b ON (b.id_document = a.id)
                            WHERE a.i_status <> '5' AND a.id_company = $this->id_company
                        )
                    )

        SQL;

        $sql_distinct = "SELECT DISTINCT * FROM ($sql) a";

        return $this->db->query($sql_distinct);
    }
    
    public function get_list_document($id_company, $d_from, $d_to, $id_area, $cari)
    {
        /* $i_document_column = 'i_document';
        if ($this->id_company == '30') {
            $i_document_column = 'i_document_new';
        } */

        $sql = <<<SQL
            SELECT coalesce(a.i_document_new, a.i_document) AS i_document FROM tm_nota_penjualan a
            WHERE a.id_company = '$id_company'
            AND a.d_document::DATE BETWEEN '$d_from' AND '$d_to'
            AND a.i_status <> '5'
            AND coalesce(a.i_document_new, a.i_document) ILIKE '%$cari%'
            AND a.id_area='$id_area'
            ORDER BY coalesce(a.i_document_new, a.i_document) ASC
        SQL;

        return $this->db->query($sql);
    }

    

    /*----------  DETAIL BARANG  ----------*/

    public function detailnota($id)
    {
        return $this->db->query(
            "SELECT b.e_customer_name, d_document as d_nota, to_char(d_document, 'DD FMMonth YYYY') AS d_document, to_char(COALESCE (d_jatuh_tempo, (d_document + INTERVAL '1 day' * (a.n_customer_toplength::int + b.n_customer_toleransi))::date), 'DD FMMonth YYYY') AS d_jatuh_tempo, v_bersih, v_sisa 
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            WHERE a.id = '$id'"
        );
    }

    /*----------  SIMPAN DATA  ----------*/
    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_ttd_nota');
        return $this->db->get()->row()->id + 1;
    }

    public function create_header($id, $i_document, $ibagian, $id_area, $d_document, $v_jumlah, $fkontrabon='f')
    {
        $data = array(
            'id' => $id,
            'i_document' => $i_document,
            'i_bagian' => $ibagian,
            'id_company' => $this->id_company,
            'id_area' => $id_area,
            'd_document' => $d_document,
            'v_jumlah' => $v_jumlah
        );
        $this->db->insert('tm_ttd_nota', $data);
    }

    public function create_detail($id, $i_nota, $d_nota, $v_jumlah, $e_remark, $n_item_no)
    {
        $data = array(
            'id_document' => $id,
            'id_document_ref' => $i_nota,
            'v_jumlah' => $v_jumlah,
            'e_remark' => $e_remark,
            'n_item_no' => $n_item_no,
        );
        $this->db->insert('tm_ttd_nota_item', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        return $this->db->query(
            "SELECT DISTINCT a.*, to_char(a.d_document, 'dd-mm-yyyy') as d_document, b.e_bagian_name, c.e_area as e_area_name 
            FROM tm_ttd_nota a, tr_bagian b, tr_area c WHERE a.i_bagian = b.i_bagian AND b.id_company = a.id_company AND a.id_area = c.id 
                    AND a.id = '$id'
            "
        );
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id)
    {
        return $this->db->query(
            "SELECT DISTINCT a.*, 
                coalesce(b.i_document_new, b.i_document) AS i_document, c.i_customer, 
                c.e_customer_name AS e_customer, '[ ' || c.i_customer || ' ] - ' || c.e_customer_name AS e_customer_name, 
                e_city_name,
                b.d_document, 
                to_char(b.d_document, 'dd-mm-yyyy') as d_nota, 
                to_char(b.d_document, 'DD FMMonth YYYY') as d_nota_full, 
                to_char((COALESCE(d_receive, (b.d_document + INTERVAL '1 day' * c.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (b.n_customer_toplength::numeric))::date, 'dd-mm-yyyy') AS d_jatuh_tempo,
                to_char((COALESCE(d_receive, (b.d_document + INTERVAL '1 day' * c.n_customer_toleransi::NUMERIC)::date) + INTERVAL '1 day' * (b.n_customer_toplength::numeric))::date, 'DD FMMonth YYYY') AS d_jatuh_tempo_full,
                a.v_jumlah,
                b.v_meterai,
                b.v_bersih,
                b.v_dpp,
                b.v_ppn,
                b.i_pajak
            FROM tm_ttd_nota_item a
            INNER JOIN tm_nota_penjualan b ON (b.id = a.id_document_ref)
            INNER JOIN (
                SELECT DISTINCT a.id_document, c.d_receive
                FROM produksi.tm_nota_penjualan_item a
                INNER JOIN produksi.tm_sj_item b ON (b.id = a.id_document_reff)
                INNER JOIN produksi.tm_sj c ON (c.id = b.id_document)
            ) ab ON (ab.id_document = b.id)
            INNER JOIN tr_customer c ON (c.id = b.id_customer)
            LEFT JOIN tr_city d ON (d.id = c.id_city)
            WHERE a.id_document = '$id' ORDER BY n_item_no;"
        );
    }

    public function data_customer($id) {
        return $this->db->query(
            "SELECT DISTINCT c.e_customer_name, c.e_customer_address 
            FROM tm_ttd_nota_item a
            INNER JOIN tm_nota_penjualan b ON (b.id = a.id_document)
            INNER JOIN tr_customer c ON (c.id = b.id_customer)
            WHERE a.i_dt = '$id'"
        );        
    }

    public function update_header($id, $i_document, $ibagian, $id_area, $d_document, $v_jumlah)
    {
        $data = array(
            'v_jumlah' => $v_jumlah,
            'd_update' => current_datetime()
        );
        $this->db->where('id', $id);
        $this->db->update('tm_ttd_nota', $data);
    }

    public function delete($id)
    {
        $this->db->query("DELETE FROM tm_ttd_nota_item WHERE id_document = '$id'");
    }

    public function changestatus($id, $istatus)
    {
        $data = array(
            'i_status' => $istatus,
        );
        $awal = $this->db->query(
            "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_ttd_nota a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2")->row();
        if ($istatus == '3') {
            if ($awal->i_approve_urutan - 1 == 0) {
                $data = array(
                    'i_status' => $istatus,
                );
            } else {
                $data = array(
                    'i_approve_urutan' => $awal->i_approve_urutan - 1,
                );
            }
            $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
        } else if ($istatus == '6') {
            if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                $data = array(
                    'i_status' => $istatus,
                    'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    'e_approve' => $this->username,
                    'd_approve' => date('Y-m-d'),
                );
            } else {
                $data = array(
                    'i_approve_urutan' => $awal->i_approve_urutan + 1,
                );
            }
            $now = date('Y-m-d');
            $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_ttd_nota');", FALSE);
        } else if ($istatus == '5' || $istatus == '9') {
            $this->update_action_cancel($id);
        }
        $this->db->where('id', $id);
        $this->db->update('tm_ttd_nota', $data);
    }

    public function update_receive($id, $d_receive)
    {
        $data = array(
            'd_receive' => $d_receive,
            'd_entry_receive' => current_datetime()
        );
        $this->db->where('id', $id);
        $this->db->update('tm_ttd_nota', $data);
    }

    public function update_receive_detail($id_ttb_item, $id_nota, $f_receive)
    {
        $data = array(
            'f_receive' => $f_receive,
        );
        $this->db->where('id', $id_ttb_item);
        $this->db->update('tm_ttd_nota_item', $data);
    
        $data = array(
            'f_ttd_nota' => $f_receive,
        );
        $this->db->where('id', $id_nota);
        $this->db->update('tm_nota_penjualan', $data);
    }

    private function update_action_cancel($id)
    {
        $all_item = $this->dataeditdetail($id);

        foreach($all_item->result() as $item) {
            $id_nota = $item->id_document_ref;
            
            // update f_ttd_nota to false
            $id_nota = $item->id_nota;
            $sql = <<<SQL
                UPDATE tm_nota_penjualan SET f_ttd_nota = 'f' WHERE id = $id_nota;
            SQL;
            $this->db->query($sql);
        }
    }

}
/* End of file Mmaster.php */