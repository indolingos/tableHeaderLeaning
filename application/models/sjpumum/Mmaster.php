<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $dfrom, $dto)
    {
        $sql_in_bagian = "SELECT i_bagian
                            FROM tr_departement_cover
                            WHERE i_departement = '$this->i_departement'
                                AND username = '$this->username'
                                AND id_company = '$this->id_company'";

        $sql_cek = "SELECT i_bagian
                    FROM tm_dt
                    WHERE i_status <> '5'
                        AND d_dt BETWEEN to_date('$dfrom','dd-mm-yyyy') AND to_date('$dto','dd-mm-yyyy') AND i_company = '$this->id_company'
                        AND i_bagian IN ($sql_in_bagian)";

        $cek = $this->db->query($sql_cek, FALSE);

        $bagian = "";
        if ($this->i_departement != '1') {
            $bagian = "AND a.i_bagian IN ($sql_in_bagian)";
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            }  
        } 

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "SELECT DISTINCT
                    a.id AS id,
                    0 AS no,
                    a.i_sjp,
                    aa.e_area,
                    a.d_sjp,
                    a.d_sjp_receive,
                    CONCAT(c1.name, ' - ', a.e_sender) AS pengirim,
                    CONCAT(a.e_recipient_company, ' - ', a.e_recipient) AS penerima,
                    a.e_remark,
                    l.e_level_name,
                    a.i_status,
                    tsd.e_status_name,
                    a.n_print,
                    tsd.label_color,
                    f.i_level,
                    a.e_remark_notapprove,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto,
                    '$i_menu' as i_menu,
                    '$folder' AS folder,
                    u.e_name AS atasan,
                    a.username_approval
                FROM tm_sjp_umum a 
                INNER JOIN tr_area aa ON aa.id = a.id_area
                LEFT JOIN company c1 ON c1.id = a.id_sender_company          
                INNER JOIN tr_status_document tsd ON tsd.i_status = a.i_status
                LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l ON f.i_level = l.i_level
                LEFT JOIN public.tm_user u ON u.username = a.username_approval AND u.id_company = a.id_sender_company
                WHERE a.id_sender_company = '$this->id_company' 
                    AND a.i_status <> '5'
                    AND a.d_sjp BETWEEN to_date('$dfrom','dd-mm-yyyy') 
                    AND to_date('$dto','dd-mm-yyyy')
                and a.id_area in (select id_area from tm_user_area where username = '$this->username' and id_company = '$this->id_company')
                ORDER BY a.d_sjp DESC";
        
        // var_dump($sql); die();

        $datatables->query($sql, false);

        $datatables->edit('e_status_name', function ($data) {
            $e_remark_notapprove = $data['e_remark_notapprove'];
            $i_status = $data['i_status'];
            if ($i_status == '2') {                
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['atasan'];
            }

            /** check jika reject */
            if ($e_remark_notapprove != null) {
                return "<span class='label label-danger label-rounded'>Reject [$e_remark_notapprove]</span>";    
            }

            return '<span class="label label-' . $data['label_color'] . ' label-rounded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('n_print', function ($data) {
            $text = "Belum cetak";
            $color = "primary";

            $n_print = intval($data['n_print']);
            if ($n_print >= 1) {
                $text = "Sudah {$n_print}X";
                $color = "info";
            }

            return "<span class='label label-$color label-rounded'>$text</span>";
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $n_print = $data['n_print'];
            $d_sjp_receive = $data['d_sjp_receive'];
            $username_approval = $data['username_approval'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }

            if (check_role($i_menu, 3)) {
                if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '4') {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                }
            }

            if (check_role($i_menu, 7) && $i_status == '2' && $username_approval == $this->username) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
            }

            if (check_role($i_menu, 5)) {
                if ($i_status == '6') {
                    $id = encrypt_url($id);

                    if ($n_print <= 0) {
                        // cetak
                        $data .= "<a href=\"#\" title='Cetak' onclick='cetak(\"$id\"); return false;'><i class='ti-printer fa-lg mr-2 text-warning'></i></a>";
                    }

                    if ($d_sjp_receive == null or $d_sjp_receive == '') {
                        // terima
                        $data .= "<a href=\"#\" title='Terima' onclick='show(\"$folder/cform/receive/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-archive fa-lg mr-2 text-primary'></i></a>";
                    }
                    
                }
            }

            if (check_role($i_menu, 4) && ($i_status == '1')) {
                $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
            }
            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');     
        $datatables->hide('e_remark_notapprove');
        $datatables->hide('atasan');     
        $datatables->hide('username_approval');              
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
        $id_company = $this->session->userdata('id_company');
        $username = $this->session->userdata('username');

        $where_and = " AND tua.id_company = '$id_company' AND tua.username = '$username'";

        $sql = "SELECT ta.id, ta.i_area, ta.e_area 
                FROM tm_user_area tua
                INNER JOIN tr_area ta ON ta.i_area = tua.i_area
                WHERE ta.f_status = 't'
                $where_and";
        
        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function get_all_customer($q='', $id_area=null)
    {
        $id_company = $this->session->userdata('id_company');

        $where = " AND id_company = '$id_company'";

        if ($id_area != null) {
            $where .= " AND id_area = $id_area";
        }

        if ($q != '') {
            $where .= " AND e_customer_name ILIKE '%$q%'";
        }

        $sql = "SELECT * 
                FROM tr_customer tc  
                WHERE f_status = 't' $where";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function get_all_salesman($q='', $id_area=null, $id_customer=null)
    {
        $id_company = $this->session->userdata('id_company');

        $where = "WHERE ts.f_status = 't' AND tcs.id_company = '$id_company'";

        if ($q != '') {
            $where .= " AND ts.e_sales ILIKE '%$q%'";
        }
        
        if ($id_area != null) {
            $where .= " AND tcs.id_area = $id_area";
        }

        if ($id_customer != null) {
            $where .= " AND tcs.id_customer = '$id_customer'";
        }

        $sql = "SELECT ts.* 
                FROM tr_customer_salesman tcs 
                INNER JOIN tr_salesman ts ON ts.id = tcs.id_salesman
                $where";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function get_all_daftar_tagihan($q='', $id_area=null)
    {
        $id_company = $this->session->userdata('id_company');

        $where = "WHERE td.i_status = '6' AND td.i_company = '$id_company'";

        if ($q != '') {
            $where .= " AND i_dt_id ILIKE '%$q%'";
        }

        if ($id_area != null) {
            $where .= " AND i_area = $id_area";
        }

        $sql = "SELECT * 
                FROM tm_dt td
                $where";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function get_all_nota_penjualan($q='', $id_daftar_tagihan=null)
    {
        $id_company = $this->session->userdata('id_company');

        $where = "WHERE tnp.i_status = '6' AND tnp.id_company = '$id_company'";
        
        if ($q != '') {
            $where .= " AND tnp.i_document ILIKE '%$q%'";
        }

        if ($id_daftar_tagihan != null) {
            $where .= " AND tdi.i_dt = '$id_daftar_tagihan'";
        }

        $sql = "SELECT * 
                FROM tm_nota_penjualan tnp 
                INNER JOIN tm_dt_item tdi ON tdi.i_nota = tnp.id                
                $where";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian, $iarea, $id)
    {
        $area = $this->db->query("SELECT i_area FROM tr_area WHERE id = '$iarea' ")->row()->i_area;
        $cek = $this->db->query(
            "SELECT substring(i_dt_id, 1, 2) AS kode FROM tm_dt WHERE i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company' AND i_area = '$iarea' ORDER BY i_dt DESC LIMIT 1"
        );

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'DT';
        }
        if (strlen($id) > 0) {
            $query = $this->db->query(
                "SELECT max(substring(i_dt_id, 12, 4)) AS max FROM tm_dt WHERE to_char (d_dt, 'yyyy') = '$tahun' 
                AND i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company'
                AND i_dt_id ILIKE '%$kode%' AND i_dt <> '$id' "
            );
        } else {
            $query = $this->db->query(
                "SELECT max(substring(i_dt_id, 12, 4)) AS max FROM tm_dt WHERE to_char (d_dt, 'yyyy') = '$tahun' 
                AND i_status <> '5' AND i_bagian = '$ibagian' AND i_company = '$this->id_company'
                AND i_dt_id ILIKE '%$kode%'"
            );
        }
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 4) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $area . '-' . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $number = $kode . "-" . $area . '-' . $thbl . "-" . $number;
            return $number;
        }
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_dt');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function cek_kodeedit($kode, $kodeold, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_dt');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_keluar_pengadaan <>', $kodeold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI BARANG  ----------*/

    public function nota($cari, $i_area)
    {
        return $this->db->query(
            "SELECT a.id, a.i_document, a.d_document, c.i_customer, '[ ' || c.i_customer || ' ] - ' || c.e_customer_name AS e_customer_name
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer c ON (c.id = a.id_customer)
            INNER JOIN (SELECT DISTINCT id_area, b.id_document FROM tm_sj a
            INNER JOIN tm_sj_item c ON (c.id_document = a.id)
            INNER JOIN tm_nota_penjualan_item b ON (b.id_document_reff = c.id)) b ON (b.id_document = a.id)
            WHERE b.id_area = '$i_area' AND (a.i_document ILIKE '%$cari%' OR c.e_customer_name ILIKE '%$cari%' OR c.i_customer ILIKE '%$cari%')"
        );
    }

    /*----------  DETAIL BARANG  ----------*/

    public function detailnota($id)
    {
        return $this->db->query(
            "SELECT b.e_customer_name, d_document as d_nota, to_char(d_document, 'DD FMMonth YYYY') AS d_document, to_char(d_jatuh_tempo, 'DD FMMonth YYYY') AS d_jatuh_tempo, v_bersih, v_sisa 
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            WHERE a.id = '$id'"
        );
    }

    /*----------  SIMPAN DATA  ----------*/
    public function runningid()
    {
        $this->db->select('max(i_dt) AS id');
        $this->db->from('tm_dt');
        return $this->db->get()->row()->id + 1;
    }    
    
    public function insert_header($id_area, $i_sjp, $d_sjp, $e_sender, $id_sender_company, $e_recipient, $id_recipient_company=null, $e_remark, $e_recipient_company, $username_approval=null)
    {
        $data = [
            'id_area' => $id_area,
            'i_sjp' => $i_sjp,
            'd_sjp' => $d_sjp,
            'e_sender' => $e_sender,
            'id_sender_company' => $id_sender_company,
            'e_recipient' => $e_recipient,
            // 'id_recipient_company' => $id_recipient_company,
            'e_remark' => $e_remark,
            'e_recipient_company' => $e_recipient_company,
        ];

        if ($username_approval != null) {
             $data['username_approval'] = $username_approval;
        }

        $this->db->insert('tm_sjp_umum', $data);
    }   

    public function update_header($id, $id_area, $i_sjp, $d_sjp, $e_sender, $id_sender_company, $e_recipient, $id_recipient_company=null, $e_remark, $i_status, $e_recipient_company)
    {
        $data = [
            'id_area' => $id_area,
            'i_sjp' => $i_sjp,
            'd_sjp' => $d_sjp,
            'e_sender' => $e_sender,
            'id_sender_company' => $id_sender_company,
            'e_recipient' => $e_recipient,
            // 'id_recipient_company' => $id_recipient_company,
            'e_remark' => $e_remark,
            'e_recipient_company' => $e_recipient_company,
        ];

        /** update from reject */
        if ($i_status != null and $i_status == '4') {
            $data['i_status'] = '2'; // WAIT APPROVAL
            $data['d_notapprove'] = null;
            $data['e_remark_notapprove'] = null;
        }

        $this->db->where('id', $id);
        $this->db->update('tm_sjp_umum', $data);
    }

    public function insert_detail($id_sjp, $id_product=null, $n_qty, $e_uom, $e_remark, $i_product, $e_product)
    {
        $data = [
            'id_sjp' => $id_sjp,
            'n_qty' => $n_qty,
            'e_uom' => $e_uom,
            'e_remark' => $e_remark,
            'i_product' => $i_product,
            'e_product' => $e_product,
        ];

        $this->db->insert('tm_sjp_umum_item', $data);
    }

    public function delete_sjp_detail($id_sjp)
    {
        $this->db->where('id_sjp', $id_sjp);
        $this->db->delete('tm_sjp_umum_item');
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function get_data_edit_header($id)
    {
        $sql = <<<SQL
            SELECT a.*, a1.i_area, a1.e_area, c1.name AS e_sender_company
            FROM tm_sjp_umum a
            INNER JOIN tr_area a1 ON a1.id = a.id_area
            INNER JOIN public.company c1 ON c1.id = a.id_sender_company
            WHERE a.id = '$id'
        SQL;        

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function get_data_edit_detail($id)
    {
        $sql = <<<SQL
            SELECT a.*, p.i_product_base, p.e_product_basename, c.e_color_name
            FROM tm_sjp_umum_item a
            INNER JOIN tm_sjp_umum b ON b.id = a.id_sjp
            LEFT JOIN tr_product_base p ON p.id = a.id_product
            LEFT JOIN tr_color c ON c.i_color = p.i_color AND c.id_company = p.id_company
            WHERE b.id = '$id'
        SQL;

        return $this->db->query($sql);
    }


    public function delete($id)
    {
        $this->db->query("DELETE FROM tm_dt_item WHERE i_dt = '$id'");
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array(
                'i_status' => $istatus,
                // 'i_approve_urutan' => $awal->i_approve_urutan + 1,
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
     //        $sql_awal = "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
     //                    FROM tm_sjp_umum a
     //                    JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
     //                    WHERE a.id = '$id'
     //                    GROUP BY 1,2";
            
     //        // var_dump($sql_awal); die();

     //        $awal = $this->db->query($sql_awal)->row();
     //        if ($istatus == '3') {
     //            if ($awal->i_approve_urutan - 1 == 0) {
     //                $data = array(
     //                    'i_status' => $istatus,
     //                );
     //            } else {
     //                $data = array(
     //                    'i_approve_urutan' => $awal->i_approve_urutan - 1,
     //                );
     //            }
     //            $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
     //        } else if ($istatus == '6') {
     //            if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
     //                $data = array(
     //                    'i_status' => $istatus,
     //                    'i_approve_urutan' => $awal->i_approve_urutan + 1,
     //                    'e_approve' => $this->username,
     //                    'd_approve' => date('Y-m-d'),
     //                );
     //            } else {
     //                $data = array(
     //                    'i_approve_urutan' => $awal->i_approve_urutan + 1,
     //                );
     //            }
     //            $now = date('Y-m-d');
     //            $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					// ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sjp_umum');", FALSE);
     //        }
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_sjp_umum', $data);
    }

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_sjp_umum SET n_print = n_print + 1 WHERE id = $id");
    }

    public function generate_nomor_dokumen($id_area, $tanggal) {
        $id_company = $this->session->userdata('id_company');

        $tanggal = date('Y-m-d', strtotime($tanggal));
        $periode = date('ym', strtotime($tanggal));

        $kode = 'SJP';

        $sql = <<<SQL
            SELECT max(SPLIT_PART(i_sjp, '-', 3))::INT AS max
            FROM tm_sjp_umum a
            WHERE id_area = '$id_area'
            AND id_sender_company = '$id_company'
            AND to_char(d_sjp, 'yymm') = '$periode'
            AND i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->max;
        $next = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $next);

        return $generated;
    }

    public function validatesimilarproduct($product)
    {
        $sql = <<<SQL
            select i_product_base from tr_product_base
            where /* id_company = $this->id_company and */ (lower(i_product_base) = lower('$product') OR lower(e_product_basename) = lower('$product'))
            union
            select i_material from tr_material
            where /* id_company = $this->id_company and */ (lower(i_material) = lower('$product') OR lower(e_material_name) = lower('$product')) and i_kode_group_barang NOT IN ('GRB0006', 'GRB0007')
        SQL;
        return $this->db->query($sql);
    }

    public function validatesimilarproductwithsimilarity($product)
    {
        $sql = <<<SQL
            select i_product_base from tr_product_base
            where /* id_company = $this->id_company 
            and */ (similarity(lower(i_product_base), lower('$product')) >= 0.60 OR similarity(lower(e_product_basename), lower('$product')) >= 0.60 OR similarity(lower(i_product_base||' '||e_product_basename), lower('$product')) >= 0.60 OR similarity(lower(e_product_basename||' '||i_product_base), lower('$product')) >= 0.60)
            union
            select i_material from tr_material
            where /* id_company = $this->id_company 
            and */ (similarity(lower(i_material), lower('$product')) >= 0.60 OR similarity(lower(e_material_name), lower('$product')) >= 0.60 OR similarity(lower(i_material||' '||e_material_name), lower('$product')) >= 0.60 OR similarity(lower(e_material_name||' '||i_material), lower('$product')) >= 0.60) and i_kode_group_barang NOT IN ('GRB0006', 'GRB0007')
        SQL;
        return $this->db->query($sql);
    }

    public function get_company($id_company=null)
    {
        $where_and = '';
        if ($id_company != null) {
            $where_and .= " AND id = '$id_company'";
        }

        $sql = <<<SQL
        SELECT * FROM public.company 
        WHERE f_status = 't' AND i_apps = '2'
        $where_and
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_perusahaan_tujuan($q='')
    {
        $sender_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT a.* FROM public.company a
        WHERE a.f_status = 't' AND a.i_apps = '2'
            AND a.id <> '$sender_company'
            AND a.name ILIKE '%$q%'
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product($q='')
    {
        $sender_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT a.*, b.e_satuan_name, c.e_color_name 
        FROM produksi.tr_product_base a
        LEFT JOIN produksi.tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
        LEFT JOIN produksi.tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
        WHERE a.f_status = 't'
            AND a.id_company = '$sender_company'
            AND (a.i_product_base ILIKE '%$q%' OR a.e_product_basename ILIKE '%$q%')
        SQL;

        return $this->db->query($sql);
    }

    public function update_receive($id, $d_sjp_receive, $e_receive)
    {
        $data = [
            'd_sjp_receive' => $d_sjp_receive,
            'e_receive' => $e_receive
        ];

        $this->db->where('id', $id);
        $this->db->update('tm_sjp_umum', $data);
    }

    public function update_reject($id, $i_status='4', $d_notapprove, $e_remark_notapprove)
    {
        $data = [
            'i_status' => $i_status,
            'd_notapprove' => $d_notapprove,
            'e_remark_notapprove' => $e_remark_notapprove
        ];

        $this->db->where('id', $id);
        $this->db->update('tm_sjp_umum', $data);
    }

    public function get_list_company_sjp($q='')
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT c.name 
        FROM public.company c
        WHERE c.name ILIKE '%$q%'
        AND f_status = 't' AND c.id <> '$id_company'
        UNION ALL
        SELECT a.e_recipient_company AS name
        FROM tm_sjp_umum a
        WHERE a.e_recipient_company ILIKE '%$q%'
        AND i_status IN ('1', '2', '3', '5', '6')
        GROUP BY 1
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_satuan_sjp($q='')
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT upper(a.e_satuan_name) AS e_uom
        FROM tr_satuan a
        WHERE a.e_satuan_name ILIKE '%$q%'
        AND f_status = 't' and id_company = '$id_company'
        UNION ALL
        SELECT upper(a.e_uom)
        FROM tm_sjp_umum_item a
        INNER JOIN tm_sjp_umum b on b.id = a.id_sjp
        WHERE a.e_uom ILIKE '%$q%'
        AND b.i_status IN ('1', '2', '3', '5', '6')
        GROUP BY 1
        SQL;

        return $this->db->query($sql);
    }

    public function get_user()
    {
        $username = $this->session->userdata('username');
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT * 
        FROM public.tm_user 
        WHERE username = '$username' AND id_company = '$id_company'
        SQL;

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */
