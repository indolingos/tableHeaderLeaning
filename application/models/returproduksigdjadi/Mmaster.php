<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto = date('Y-m-d', strtotime($dto));
            $where = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);
        $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_retur_produksi_gdjd
            WHERE
                i_status <> '5'
                AND id_company = '" . $this->session->userdata('id_company') . "'
                $where
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')

        ", FALSE);
        if ($this->session->userdata('i_departement') == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";
            }
        }
        $datatables->query("SELECT
                0 as no,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.i_tujuan,
                b.e_bagian_name pembuat,
                CASE WHEN bc.id_company <> a.id_company THEN bc.e_bagian_name ELSE bd.e_bagian_name END AS e_bagian_name,
                a.e_remark,
                a.id_company,
                a.i_status,
                c.e_status_name,
                a.i_bagian,
                c.label_color,
                f.i_level,
                l.e_level_name,
                a.f_print,
                a.n_print,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder
            FROM tm_retur_produksi_gdjd a 
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                left JOIN tr_bagian bc ON bc.id = a.id_bagian_tujuan
                left JOIN tr_bagian bd ON bd.i_bagian = a.i_tujuan AND a.id_company = bd.id_company
                JOIN
                tr_status_document c 
                ON (a.i_status = c.i_status)                       
            LEFT JOIN tr_menu_approve f ON
                (a.i_approve_urutan = f.n_urut
                AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON
                (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE 
                a.id_company = '$idcompany'
                AND
                a.i_status <> '5' AND b.i_type = '04'
            $where
            AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')
            ORDER BY
                a.i_document asc", false);
        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('n_print', function ($data) {
                if ($data['n_print'] > 0) {
                    $status = 'Sudah ' . $data['n_print'] . ' x';
                    $warna  = 'info';
                } else {
                    $status = 'Belum';
                    $warna  = 'danger';
                }
                return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
            }
        );

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $i_status = trim($data['i_status']);
            $itujuan = trim($data['i_tujuan']);
            $folder = $data['folder'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_menu = $data['i_menu'];
            $i_level = $data['i_level'];
            $f_print = $data['f_print'];
            $n_print = $data['n_print'];
            $id_closing = $data['id_closing'];

            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg mr-3 text-primary'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }
    
                if (check_role($i_menu, 5) && ($i_status == '6') && ($f_print == 'f')) {
                    $data .= "<a href=\"#\" title='Cetak' onclick='cetak(\"$id\"); return false;'><i class='ti-printer mr-3 text-warning fa-lg'></i></a>";
                }
    
                /** user power rollback 8 */
                if (check_role($i_menu, 8) && ($i_status == '6') && ($f_print == 't')) {
                    $data .= "<a href=\"#\" title='Cetak Ulang' onclick='cetak_ulang(\"$id\"); return false;'><i class='ti-reload mr-3 text-info fa-lg'></i></a>";
                }
            }

            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_company');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_bagian');
        $datatables->hide('i_tujuan');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('f_print');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }
    public function changestatus_20211218($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array('i_status' => $istatus, 'e_approve' => $this->session->userdata('username'), 'd_approve' => date('Y-m-d'),);
        } else {
            $data = array('i_status' => $istatus,);
        }
        $this->db->where('id', $id);
        $this->db->update('tm_retur_produksi_gdjd', $data);
    }
    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_retur_produksi_gdjd a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array('i_status' => $istatus,);
                } else {
                    $data = array('i_approve_urutan' => $awal->i_approve_urutan - 1,);
                }
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array('i_status' => $istatus, 'i_approve_urutan' => $awal->i_approve_urutan + 1, 'e_approve' => $this->username, 'd_approve' => date('Y-m-d'),);

                    $getRfid = $this->db->query("SELECT * FROM tm_document_rfid WHERE id_document = $id AND e_table = 'tm_retur_produksi_gdjd'")->result();
                    $tujuan = $this->db->query("SELECT b.id_company, c.f_rfid FROM tm_retur_produksi_gdjd a
                                                INNER JOIN tr_bagian b ON a.id_bagian_tujuan = b.id
                                                LEFT JOIN public.company c ON b.id_company = c.id 
                                                WHERE a.id = $id")->row();
                    
                    if ($getRfid && $tujuan) {
                        if ($tujuan->f_rfid == 't') {
                            foreach ($getRfid as $rfid) {
                                $this->db->query("UPDATE tr_rfid_mapping_item SET id_company_produksi = ? WHERE i_rfid = ?", [$tujuan->id_company, $rfid->i_rfid]);
                            }                        
                        }
                    }
                } else {
                    $data = array('i_approve_urutan' => $awal->i_approve_urutan + 1,);
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_retur_produksi_gdjd');", FALSE);
            }
        } else {
            $data = array('i_status' => $istatus,);
        }
        $this->db->where('id', $id);
        $this->db->update('tm_retur_produksi_gdjd', $data);
    }
    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }
    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_retur_produksi_gdjd');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }
    public function runningnumber($thbl, $tahun, $ibagian)
    {
        //var_dump($thbl);
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 4) AS kode 
            FROM tm_retur_produksi_gdjd 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata("id_company") . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STBR';
        }
        $query = $this->db->query("
            SELECT
                max(substring(i_document, 11, 4)) AS max
            FROM
                tm_retur_produksi_gdjd
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND substring(i_document, 1, 4) = '$kode'
            AND substring(i_document, 6, 2) = substring('$thbl',1,2)
            AND id_company = '" . $this->session->userdata("id_company") . "'
        ", false);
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
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }
    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_retur_produksi_gdjd');
        return $this->db->get()->row()->id + 1;
    }
    public function tujuan($i_menu, $idcompany)
    {
        return $this->db->query(" 
                                SELECT 
                                    a.*,
                                    b.e_bagian_name 
                                FROM 
                                    tr_tujuan_menu a
                                JOIN tr_bagian b 
                                ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company
                                WHERE
                                  a.i_menu = '$i_menu'
                                  AND a.id_company = '$idcompany'");
    }
    public function dataproduct($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("    
                                    SELECT  
                                        a.id,
                                        a.i_product_base,
                                        a.e_product_basename,
                                        a.i_color,
                                        b.e_color_name,
                                        s.e_remark AS e_size_remark
                                    FROM
                                        tr_product_base a
                                    INNER JOIN tr_color b ON
                                        (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    LEFT JOIN tr_size s ON s.id = a.id_size
                                    WHERE a.id_company = '$idcompany' AND a.f_status = 't' AND a.f_hidden = 'f'
                                        AND (upper(a.i_product_base) LIKE '%$cari%' OR upper(a.e_product_basename) LIKE '%$cari%') ORDER BY 2,3,5 ", FALSE);
    }

    /*----------  CARI REMARK  ----------*/

    /* public function marker($cari, $id_product_wip)
    {
        $idcompany = $this->session->userdata("id_company");
        return $this->db->query("SELECT
            DISTINCT a.id_marker,
            b.e_marker_name
        FROM
            tr_polacutting_new a
        INNER JOIN tr_marker b ON
            (b.id = a.id_marker)
        INNER JOIN tr_product_wip c ON 
            (c.id = a.id_product_wip)
        INNER JOIN tr_product_base d ON 
            (d.i_product_wip = c.i_product_wip)
        WHERE
            a.id_company = '$idcompany'
            AND a.f_status = 't'
            AND
            d.id = '$id_product_wip' 
            AND b.e_marker_name ILIKE '%$cari%';", false);
    } */

    public function getproduct($eproduct, $ibagian)
    {
        $today = date('Y-m-d');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        $periode = date('Ym');
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT distinct 
                a.id as id_product, 
                a.i_product_base,
                a.e_product_basename,
                b.id as id_color,
                a.i_color,
                b.e_color_name,
                coalesce(s.n_saldo_akhir,0) n_saldo_akhir,
                d.id_marker,
                d.e_marker_name,
                ss.e_remark AS e_size_remark
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color AND a.id_company = b.id_company)
            LEFT JOIN (
                SELECT id_product_base, n_saldo_akhir AS n_saldo_akhir FROM f_mutasi_stock_gudang_jadi_git
                ($this->id_company, '$periode', '9999-09-09', '9999-09-09', '$dfrom', '$today', '$ibagian') 
            ) s ON (s.id_product_base = a.id)
            INNER JOIN tr_product_wip c ON (c.i_product_wip = a.i_product_wip AND c.id_company = a.id_company)
            LEFT JOIN (
                SELECT ad.*, bd.e_marker_name FROM tr_polacutting_new ad left JOIN tr_marker bd ON (bd.id = ad.id_marker)
                WHERE ad.f_marker_utama = true AND ad.id_company = $this->id_company
                ORDER BY ad.id_product_wip
            ) d ON (d.id_product_wip = c.id AND d.id_company = c.id_company)
            LEFT JOIN tr_size ss ON ss.id = a.id_size
            WHERE
                a.id_company = '$idcompany'
            AND 
                a.id = '$eproduct'
        ", FALSE);
    }
    function insertheader($id, $iretur, $ibagian, $dateretur, $itujuan, $eremarkh, $id_bagian_tujuan=null)
    {
        $idcompany = $this->session->userdata('id_company');

        if ($id_bagian_tujuan == null) {
            $query = $this->get_bagian_by_ibagian($itujuan, $idcompany);
            $id_bagian_tujuan = $query->row()->id;
        }

        $data = [
            'id' => $id,
            'id_company' => $idcompany,
            'i_document' => $iretur,
            'd_document' => $dateretur,
            'i_bagian' => $ibagian,
            'i_tujuan' => $itujuan,
            'e_remark' => $eremarkh,
            'i_status' => '1', 
            'd_entry' => current_datetime(),
            'id_bagian_tujuan' => $id_bagian_tujuan
        ];

        $this->db->set($data);
        $this->db->insert('tm_retur_produksi_gdjd');
    }
    function insertdetail($id, $iproduct, /* $imarker, */ $icolor, $nqtyproduct, $edesc)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->set(array('id_document' => $id, 'id_product' => $iproduct, /* 'id_marker' => $imarker, */ 'n_quantity' => $nqtyproduct, 'n_sisa_retur' => $nqtyproduct, 'id_company' => $idcompany, 'e_remark' => $edesc,));
        $this->db->insert('tm_retur_produksi_gdjd_item');
    }
    function cek_data($id, $idcompany)
    {
        $this->db->select(" 
                           a.id,
                           a.i_document as i_retur,
                           to_char(a.d_document, 'dd-mm-yyyy') as d_retur,
                           a.i_bagian,
                           a.i_tujuan,
                           a.e_remark,
                           a.i_status,
                           b.e_bagian_name,
                           b2.e_bagian_name as e_bagian_name_receive,
                           a.e_remark_scan,
                           a.id_bagian_tujuan
                        FROM tm_retur_produksi_gdjd a 
                        INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                        LEFT JOIN tr_bagian b2 on b2.id = a.id_bagian_tujuan
                        WHERE a.id = '$id'
                        ORDER BY d_document asc", false);
        return $this->db->get();
    }
    public function dataeditdetail($id)
    {
        $dto = date('Y-m-d');
        $dfrom = date('Y-m-01');
        // $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        $idcompany = $this->session->userdata('id_company');
        /* return $this->db->query("SELECT
                a.id_document as i_retur,
                a.id_product,
                b.i_product_base,
                b.e_product_basename,
                c.id as id_color,
                b.i_color,
                c.e_color_name,
                a.n_quantity,
                a.e_remark,
                coalesce(s.n_saldo_akhir,0) n_saldo_akhir
            FROM
                tm_retur_produksi_gdjd_item a 
            JOIN
                tm_retur_produksi_gdjd d ON a.id_document = d.id 
            JOIN
                tr_product_base b ON (
                    a.id_product = b.id 
                    AND d.id_company = b.id_company 
            )
            JOIN
                tr_color c ON (
                    b.i_color = c.i_color 
                    AND d.id_company = c.id_company 
            )
            LEFT JOIN (
                SELECT id_product_base, n_saldo_akhir + n_saldo_akhir_repair + n_saldo_akhir_gradeb AS n_saldo_akhir 
                FROM f_mutasi_stock_gudang_jadi($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', 'AKP001') 
            ) s ON (s.id_product_base = a.id_product)
            WHERE
                a.id_document = '$id' 
                AND d.id_company = '$idcompany'
        ", FALSE); */
        $i_bagian = $this->db->query("select i_bagian from tm_retur_produksi_gdjd where id = '$id'")->row()->i_bagian;
        return $this->db->query(
            "SELECT
                a.id_document AS i_retur, a.id_product, b.i_product_base, b.e_product_basename,
                c.id AS id_color, b.i_color, c.e_color_name, a.n_quantity, a.e_remark,
                COALESCE(s.n_saldo_akhir, 0) n_saldo_akhir, i.id_material, i.n_quantity_rusak, 
                i.n_quantity_bagus, m.i_material, m.e_material_name, t.e_satuan_name,                
	            round(1 / i.v_set * i.v_gelar,4) AS n_kebutuhan,
	            n_quantity * round(1 / i.v_set * i.v_gelar,4) AS n_quantity_total,
                p.id_marker, k.e_marker_name, ss.e_remark AS e_size_remark
            FROM
                tm_retur_produksi_gdjd_item a
            JOIN tm_retur_produksi_gdjd d ON a.id_document = d.id
            JOIN tr_product_base b ON ( 
                a.id_product = b.id AND d.id_company = b.id_company 
            )
            JOIN tr_color c ON ( 
                b.i_color = c.i_color AND d.id_company = c.id_company 
            )
            left JOIN tm_retur_produksi_gdjd_item_detail i ON (
                i.id_document = a.id_document AND a.id_product = i.id_product
            )
            left JOIN tr_material m ON (m.id = i.id_material)
            INNER JOIN tr_satuan t ON (
                t.i_satuan_code = b.i_satuan_code AND b.id_company = t.id_company
            )
            INNER JOIN tr_product_wip w ON (
                w.i_product_wip = b.i_product_wip AND b.i_color = w.i_color AND w.id_company = b.id_company
            )
            left JOIN tr_polacutting_new p ON (
                p.id_product_wip = w.id AND m.id = p.id_material
            )
            LEFT JOIN (
                SELECT id_product_base, n_saldo_akhir + n_saldo_akhir_gradeb AS n_saldo_akhir
                FROM f_mutasi_stock_gudang_jadi_git($this->id_company, '$periode', '9999-09-09', '9999-09-09', '$dfrom', '$dto', '$i_bagian')
            ) s ON (s.id_product_base = a.id_product)
            left join tr_marker k ON (k.id = p.id_marker)
            LEFT JOIN tr_size ss ON ss.id = b.id_size
            WHERE
                a.id_document = '$id'
                AND d.id_company = '$this->id_company'
            ORDER BY a.id_product;
            "
        );
    }
    function updateheader($id, $iretur, $dateretur, $ibagian, $id_tujuan, $eremarkh)
    {
        $query = $this->get_bagian_by_id($id_tujuan);
        $i_tujuan = $query->row()->i_bagian;        

        $idcompany = $this->session->userdata('id_company');
        $dentry = date("Y-m-d");
        $this->db->set(array('i_document' => $iretur, 'd_document' => $dateretur, 'i_bagian' => $ibagian, 'i_tujuan' => $i_tujuan, 'e_remark' => $eremarkh, 'd_update' => current_datetime(), 'id_bagian_tujuan' => $id_tujuan));
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_retur_produksi_gdjd');
    }

    function deletedetail($id)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->query("DELETE FROM tm_retur_produksi_gdjd_item WHERE id_document='$id' AND id_company = '$idcompany'");
        $this->db->query("DELETE FROM tm_retur_produksi_gdjd_item_detail WHERE id_document='$id'");
    }

    public function getproduct_material($eproduct)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("SELECT DISTINCT
                a.id id_product_base,
                e.id id_material,
                e.i_material,
                e.e_material_name,
                f.e_satuan_name,
                round(1 / d.v_set * d.v_gelar,4) AS n_kebutuhan,
                coalesce(s.n_saldo_akhir,0) AS n_stock
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
            INNER JOIN tr_product_wip c ON
                (c.i_product_wip = a.i_product_wip
                    AND a.i_color = c.i_color
                    AND c.id_company = a.id_company)
            INNER JOIN tr_polacutting_new d ON
                (d.id_product_wip = c.id)
            INNER JOIN tr_material e ON
                (e.id = d.id_material)
            INNER JOIN tr_satuan f ON
                (f.i_satuan_code = e.i_satuan_code
                    AND e.id_company = f.id_company)
            LEFT JOIN (
                SELECT id_material, n_saldo_akhir FROM f_mutasi_material
                ($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', 'AKP001', '6', '') 
            ) s ON (s.id_material = e.id)
            WHERE
                a.id_company = '$this->id_company'
                AND e.i_kode_group_barang = 'GRB0004'
                AND a.id = '$eproduct'", FALSE);
    }

    // public function insert_item_detail($id_document, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus)
    // {
    //     $data = array(
    //         'id_document' => $id_document,
    //         'id_product' => $id_product,
    //         'id_material' => $id_material,
    //         'n_quantity_rusak' => $n_quantity_rusak,
    //         'n_quantity_bagus' => $n_quantity_bagus,
    //     );
    //     $this->db->insert('tm_retur_produksi_gdjd_item_detail', $data);
    // }

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id='$id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function updateprint($id)
    {
        $sql = <<<SQL
            UPDATE tm_retur_produksi_gdjd SET f_print = TRUE, n_print=n_print +1 WHERE id=$id
        SQL;
        $this->db->query($sql);
    }

    public function cetak_ulang($id)
    {
        $sql = "UPDATE tm_retur_produksi_gdjd SET f_print = FALSE WHERE id=$id";
        $this->db->query($sql);
    }

    public function running_number($tgl, $i_bagian, $id_company_tujuan=0) {
        if ($id_company_tujuan == 0) {
            $id_company_tujuan = $this->session->userdata('id_company');
        }

        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_retur_produksi_gdjd', null, null, $id_company_tujuan, null, true, null);
        return $running_number->generate();
    }

    public function get_bagian_by_ibagian($i_bagian, $id_company)
    {
        $sql = "SELECT * FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'";

        return $this->db->query($sql);
    }

    public function get_list_tujuan($q='', $id_company)
    {
        $sql = <<<SQL
                    SELECT a.id, a.e_bagian_name, b.name, b.short, b.id AS id_company
                    FROM (
                        SELECT id, e_bagian_name, id_company 
                        FROM tr_bagian 
                        WHERE i_type = '12'
                            AND id_company != $id_company
                            AND f_status = 't'
                            AND id_type_makloon IS NOT NULL
                        UNION ALL 
                        SELECT id, e_bagian_name, id_company 
                        FROM tr_bagian 
                        WHERE i_type = '12' 
                            AND id_company = $id_company
                            AND f_status = 't'
                    ) a
                    INNER JOIN public.company b ON b.id = a.id_company
                    WHERE a.e_bagian_name ILIKE '%$q%' OR b.name ILIKE '%$q%'
                    ORDER BY CASE WHEN id_company = $id_company THEN 0 ELSE 1 END ASC, 2 ASC 
        SQL;

        return $this->db->query($sql);
    }

    public function get_bagian_by_id($id_bagian)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id='$id_bagian'";

        return $this->db->query($sql);
    }

    public function validasi_stok($id)
    {
        $is_valid = true;
        
        $sql = <<<SQL
            WITH CTE_ITEM AS (
                    SELECT b.id_company, b.id, b.i_document, b.d_document, b.i_bagian, b.id_jenis_barang_keluar,
                        a.id_Product, a.n_quantity, a.id_marker
                    FROM tm_retur_produksi_gdjd_item a
                    INNER JOIN tm_retur_produksi_gdjd b ON b.id = a.id_document
                    WHERE b.id = $id 
            ),
            CTE_HEADER AS (
                    SELECT
                        DISTINCT id,
                        id_company,
                        i_document,
                        d_document,
                        i_bagian,
                        id_jenis_barang_keluar,
                        to_char(d_document, 'YYYY-MM-01') AS d_from,
                        d_document AS d_to
                    FROM CTE_ITEM 
            ), 
            QUERY AS (
                    SELECT
                        id_product,	
                        a.n_quantity,
                        COALESCE(b.n_saldo_akhir, 0) n_saldo_akhir,
                        (COALESCE(b.n_saldo_akhir, 0) - a.n_quantity) AS n_sisa
                    FROM CTE_ITEM a
                    LEFT JOIN f_mutasi_stock_gudang_jadi_git( 
                            ( SELECT id_company FROM CTE_HEADER),
                            ( SELECT to_char(d_document, 'YYYYMM')),
                            '9999-01-01',
                            '9999-01-31',
                            ( SELECT d_from::date FROM CTE_HEADER),
                            ( SELECT d_to::date FROM CTE_HEADER),
                            ( SELECT i_bagian FROM CTE_HEADER) 	
                        ) b ON b.id_product_base = a.id_product
            )
            SELECT
                sum( CASE WHEN n_sisa < 0 THEN 1 ELSE 0 END ) AS is_has_minus
            FROM QUERY
        SQL;
        // var_dump($sql); die();
        $query = $this->db->query($sql);
        if ($query->row()->is_has_minus > 0) {
            $is_valid = false;
        }
        
        return $is_valid;
    }


}
/* End of file Mmaster.php */
