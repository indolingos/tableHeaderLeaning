<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto, $search = '')
    {
        $id_company  = $this->session->userdata('id_company');
        $i_departement = $this->session->userdata('i_departement');
        $username = $this->session->userdata('username');

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);

        $cek = $this->db->query("
                SELECT
                    i_bagian
                FROM
                    tm_stbjahit_retur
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

        $sql = <<<SQL
        WITH CTE AS (
            SELECT DISTINCT
                a.id as no,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.i_tujuan,
                b.e_bagian_name||' - '||bb.name as e_bagian_name,
                a.e_remark,
                a.id_company,
                a.i_status,
                c.e_status_name,
                a.i_bagian,
                c.label_color,
                f.i_level,
                l.e_level_name,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder
            FROM tm_stbjahit_retur a 
            INNER JOIN tm_stbjahit_retur_item a1 ON a1.id_document = a.id
            INNER JOIN tr_product_base a2 ON a2.id = a1.id_product
            JOIN tr_bagian b  ON (a.i_tujuan = b.i_bagian AND b.id_company = a.id_bagian_company)
            JOIN public.company bb ON (bb.id = b.id_company)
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
                a.id_company = '$id_company' AND a.i_status <> '5'
                $where
                AND a.i_bagian IN (
                        SELECT i_bagian FROM tr_departement_cover
                        WHERE i_departement = '$i_departement'
                        AND id_company = '$id_company' AND username = '$username'
                        )
                        AND (a2.i_product_base ILIKE '%$search%' OR a2.e_product_basename ILIKE '%$search%')
            ORDER BY a.i_document asc
        )
        SELECT no, id, i_document, d_document, i_tujuan, e_bagian_name, e_remark, id_company, i_status, e_status_name, i_bagian,
            label_color, i_level, e_level_name, id_closing, dfrom,
            dto, i_menu, folder
            FROM CTE
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;
        $datatables->query($sql, false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id           = trim($data['id']);
            $i_status     = trim($data['i_status']);
            $itujuan      = trim($data['i_tujuan']);
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_menu       = $data['i_menu'];
            $i_level      = $data['i_level'];
            $i_bagian = $data['i_bagian'];
            $id_closing = $data['id_closing'];

            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }
            if ($id_closing == null) {
                /* if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) { */
                if (check_role($i_menu, 3) && $i_status != '5' && $i_status != '6' && $i_status != '9' && $i_status != '16') {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
                }
                // }
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$i_bagian\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }
                // if (check_role($i_menu, 4) && ($i_status=='1')) {
                //     $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>";
                // }

                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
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

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_stbjahit_retur a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    // $this->approvalAction($id);
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );

                    $getRfid = $this->db->query("SELECT * FROM tm_document_rfid WHERE id_document = $id AND e_table = 'tm_stbjahit_retur'")->result();
                    $tujuan = $this->db->query("SELECT a.id_bagian_company, b.f_rfid
                                                FROM tm_stbjahit_retur a
                                                LEFT JOIN public.company b ON a.id_company = b.id 
                                                WHERE a.id = $id")->row();

                    if ($getRfid && $tujuan) {
                        if ($tujuan->f_rfid == 't') {
                            foreach ($getRfid as $rfid) {
                                $this->db->query("UPDATE tr_rfid_mapping_item SET id_company_produksi = ? WHERE i_rfid = ?", [$tujuan->id_bagian_company, $rfid->i_rfid]);
                            }
                        }
                    }
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stbjahit_retur');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stbjahit_retur', $data);
    }

    public function approvalAction($id)
    {
        $query = $this->db->query(
            "SELECT
                c.id id_product_wip,
                id_product,
                id_reference,
                n_quantity,
                a.id_company
            FROM
                tm_stbjahit_retur_item a
            INNER JOIN tr_product_base b ON (b.id = a.id_product)
            INNER JOIN tr_product_wip c ON (c.i_product_wip = b.i_product_wip AND b.i_color = c.i_color AND c.id_company = b.id_company)                   
            WHERE 
                id_document = '$id' ",
            false
        );
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                $nsisa = $this->db->query(
                    "SELECT
                        qty_sisa_bs
                    FROM
                        tm_masuk_unitjahit_item
                    WHERE
                        id_document = '$key->id_reference'
                        AND id_product_wip = '$key->id_product_wip'
                        AND id_company = '$this->id_company'
                        AND qty_sisa_bs >= '$key->n_quantity'",
                    false
                );

                if ($nsisa->num_rows() > 0) {
                    $this->db->query(
                        "UPDATE
                            tm_masuk_unitjahit_item
                        SET
                            qty_sisa_bs = (qty_sisa_bs) - ($key->n_quantity)
                        WHERE
                            id_document = '$key->id_reference'
                            AND id_product_wip = '$key->id_product_wip'
                            AND id_company = '$this->id_company'
                            AND qty_sisa_bs >= '$key->n_quantity'",
                        false
                    );
                } else {
                    $this->db->query(
                        "UPDATE
                            tm_stbjahit_retur_item
                        SET
                            n_quantity = 0,
                            n_sisa = 0
                        WHERE
                            id_product = '$key->id_product'
                            AND id_document = '$id'",
                        false
                    );
                }
            }
        }
    }

    public function changestatus_20211213($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stbjahit_retur', $data);
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
      $this->db->from('tr_bagian a');
      $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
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
            AND a.i_type IN ('10')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_stbjahit_retur');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $query = $this->db->query("SELECT b.e_no_doc_retur, b.e_no_doc FROM tr_bagian a 
            INNER JOIN tr_kategori_jahit b ON (b.id = a.id_kategori_jahit) 
            WHERE id_company = '$this->id_company' AND a.i_bagian = '$ibagian'");
        if ($query->num_rows() > 0) {
            $kode = $query->row()->e_no_doc_retur;
        } else {
            $kode = 'SJ';
        }
        // var_dump($kode);
        if (strlen($kode) == 4) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 11, 4)) AS max 
                FROM tm_stbjahit_retur
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 10, 4)) AS max 
                FROM tm_stbjahit_retur
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 9, 4)) AS max 
                FROM tm_stbjahit_retur
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_stbjahit_retur');
        return $this->db->get()->row()->id + 1;
    }

    public function tujuan($i_menu, $idcompany)
    {
        /* return $this->db->query(" 
                                SELECT 
                                    a.*,
                                    b.e_bagian_name 
                                FROM 
                                    tr_tujuan_menu a
                                JOIN tr_bagian b 
                                ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company
                                WHERE
                                  a.i_menu = '$i_menu'
                                  AND a.id_company = '$idcompany'"); */
        return $this->db->query("SELECT a.id_company, a.id, a.i_bagian, a.e_bagian_name, b.name
        FROM tr_bagian a
        INNER JOIN public.company b ON (b.id = a.id_company)
        WHERE a.f_status = 't' AND b.f_status = 't' AND i_type = '09' AND a.id_company = '$idcompany'
        ORDER BY a.id_company, a.e_bagian_name ASC");
    }

    public function get_bagian_tujuan($ibagian, $cari = '')
    {
        $id_company = $this->session->userdata('id_company');

        $where_and = " AND a.id_company = '$id_company'";

        $bagian = $this->get_bagian_by_ibagian($ibagian, $id_company);

        if ($bagian->row()->id_type_makloon != null) {
            $where_and = "";
        }

        $sql = "SELECT 
                    a.id, 
                    a.i_bagian,
                    a.e_bagian_name,
                    b.name
                FROM tr_bagian a
                INNER JOIN public.company b ON (b.id = a.id_company)
                WHERE a.f_status = 't' 
                    AND b.f_status = 't' 
                    AND a.i_type = '09'
                    $where_and 
                    AND a.e_bagian_name ILIKE '%$cari%'
                ORDER BY a.id_company, a.e_bagian_name ASC";

        return $this->db->query($sql);
    }

    public function dataproduct($id_bagian_tujuan, $cari = '')
    {
        $idcompany  = $this->session->userdata('id_company');

        if ($id_bagian_tujuan != null) {
            $bagian = $this->get_bagian_by_id($id_bagian_tujuan);
            $idcompany = $bagian->row()->id_company;
        }

        $sql = "SELECT  
                    a.id,
                    a.i_product_base,
                    a.e_product_basename,                    
                    a.i_color,
                    b.id AS id_color,
                    b.e_color_name,
                    s.e_remark AS e_size_remark
                FROM tr_product_base a
                INNER JOIN tr_color b ON b.i_color = a.i_color AND a.id_company = b.id_company
                LEFT JOIN tr_size s ON s.id = a.id_size
                WHERE a.id_company = '$idcompany' AND a.f_hidden = 'f'
                    AND (a.i_product_base ILIKE '%$cari%' OR a.e_product_basename ILIKE '%$cari%')
                ORDER BY a.e_product_basename ASC LIMIT 100";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    public function marker($cari, $id_product_base)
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
            /* a.id_company = '$idcompany'
            AND */ a.f_status = 't'
            AND
            d.id = '$id_product_base' 
            AND b.e_marker_name ILIKE '%$cari%';", false);
    }

    public function getproduct($eproduct)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("            
                                    SELECT 
                                        a.id as id_product, 
                                        a.i_product_base,
                                        a.e_product_basename,
                                        b.id as id_color,
                                        a.i_color,
                                        b.e_color_name
                                    FROM
                                        tr_product_base a
                                    INNER JOIN tr_color b ON
                                        (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    WHERE
                                        a.id_company = '$idcompany'
                                    AND 
                                        a.id = '$eproduct'
        ", FALSE);
    }

    public function getproductmaterial($eproduct)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("SELECT DISTINCT
                a.id id_product_base,
                a.i_product_base,
                a.e_product_basename,                    
                a.i_color,
                e.id id_material,
                e.i_material,
                e.e_material_name,
                f.e_satuan_name,
                b.id AS id_color,
                b.e_color_name,
                ss.e_remark AS e_size_remark,
                d.id_marker, k.e_marker_name,
                d.v_gelar, d.v_set,
                round(1 / d.v_set * d.v_gelar,4) AS n_kebutuhan,
                coalesce(s.n_saldo_akhir,0) AS n_stock
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
            INNER JOIN tr_product_wip c ON
                (c.id_product_base = a.id)
            LEFT JOIN tr_polacutting_new d ON
                (d.id_product_wip = c.id and f_jahit = 't')
            LEFT JOIN tr_material e ON
                (e.id = d.id_material)
            LEFT JOIN tr_satuan f ON
                (f.i_satuan_code = e.i_satuan_code
                    AND e.id_company = f.id_company)
            LEFT JOIN (
                SELECT id_material, n_saldo_akhir FROM f_mutasi_material
                ($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', 'AKS01', '6', '') 
            ) s ON (s.id_material = e.id)
            LEFT join tr_marker k ON (k.id = d.id_marker)
            LEFT JOIN tr_size ss ON ss.id = a.id_size
            WHERE
                /* a.id_company = '$this->id_company'
                AND */ /* e.i_kode_group_barang = 'GRB0005'
                AND */ a.id = '$eproduct'", FALSE);
    }

    public function insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $eremark)
    {
        // $split = explode("|", $itujuan);
        // $id_company_tujuan = $split[0];
        // $itujuan = $split[1];

        $ibonk = $this->running_number($datebonk, $ibagian, $itujuan);

        $q_bagian = $this->get_bagian_by_id($itujuan)->row();
        $id_company_tujuan = $q_bagian->id_company;
        $itujuan = $q_bagian->i_bagian;

        $idcompany = $this->session->userdata('id_company');
        $thbl  = format_ym($datebonk);
        $tahun = format_Y($datebonk);
        // $ibonk = $this->runningnumber($thbl, $tahun, $ibagian);
        $data = array(
            'id_company'        => $idcompany,
            'id'                => $id,
            'i_document'        => $ibonk,
            'd_document'        => $datebonk,
            'i_bagian'          => $ibagian,
            'i_tujuan'          => $itujuan,
            'id_bagian_company' => $id_company_tujuan,
            'e_remark'          => $eremark,
            'd_entry'           => current_datetime(),
        );
        $this->db->insert('tm_stbjahit_retur', $data);
    }

    public function insertdetail($id, $iproduct, $imarker, $icolor, $nqtyproduct, $edesc, $e_bagian, $reject, $det_reject, $id_reff, $nqtyawal)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_document'   => $id,
            'id_product'    => $iproduct,
            'id_marker'    => $imarker,
            'id_color'      => $icolor,
            'n_quantity'    => $nqtyproduct,
            'n_sisa'        => $nqtyproduct,
            'id_company'    => $idcompany,
            'e_remark'      => $edesc,
            'bagian'        => $e_bagian,
            'id_reject'     => $reject,
            'detail_reject' => $det_reject,
            'id_reference'  => $id_reff,
            'n_qty_awal'    => $nqtyawal,
        );
        $this->db->insert('tm_stbjahit_retur_item', $data);
    }

    public function insert_item_detail($id_document, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $v_gelar, $v_set)
    {
        $data = array(
            'id_document' => $id_document,
            'id_product' => $id_product,
            'id_material' => $id_material,
            'n_quantity_rusak' => $n_quantity_rusak,
            'n_quantity_bagus' => $n_quantity_bagus,
            'v_gelar' => $v_gelar,
            'v_set' => $v_set,
        );
        $this->db->insert('tm_stbjahit_retur_item_detail', $data);
    }

    public function cek_data($id, $idcompany)
    {
        return $this->db->query(
            "SELECT
                a.*,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document
            FROM
                tm_stbjahit_retur a
            WHERE                                        
                a.id = '$id'
            AND
                a.id_company = '$idcompany' 
        ",
            FALSE
        );
    }

    public function cek_datadetail($id, $idcompany, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        $idbagian = $this->db->query("SELECT id FROM tr_bagian WHERE id_company = $idcompany AND i_bagian = '$ibagian'")->row()->id;
        // $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.*,
                b.i_product_base,
                b.e_product_basename,
                c.i_color,
                c.e_color_name,
                m.id id_material,
                m.i_material,
                m.e_material_name,
                t.e_satuan_name,
                a.n_quantity as n_quantity_product,
                e_reject_name,
                s.e_remark AS e_size_remark,
                a.id_marker, k.e_marker_name,
                i.n_quantity_rusak, 
                i.n_quantity_bagus,
                i.v_gelar, i.v_set,
                n_quantity * round(1 / i.v_set * i.v_gelar,4) AS n_quantity_total,
                round(1 / i.v_set * i.v_gelar,4) AS n_kebutuhan,
                CASE
                    WHEN cc.n_saldo_akhir IS NULL THEN 0
                    WHEN cc.n_saldo_akhir < 0 THEN 0 ELSE cc.n_saldo_akhir
                END AS saldo_akhir
            FROM
                tm_stbjahit_retur_item a 
            JOIN
                tm_stbjahit_retur d 
                ON a.id_document = d.id 
            JOIN
                tr_product_base b 
                ON a.id_product = b.id 
                /* AND d.id_company = b.id_company  */
            JOIN
                tr_color c 
                ON c.i_color = b.i_color
                AND b.id_company = c.id_company 
            LEFT JOIN tm_stbjahit_retur_item_detail i ON (
                i.id_document = a.id_document AND a.id_product = i.id_product
            )
            LEFT JOIN tr_material m ON (m.id = i.id_material)
            LEFT JOIN tr_satuan t ON (
                t.i_satuan_code = b.i_satuan_code AND b.id_company = t.id_company
            )
            /* LEFT JOIN tr_product_wip w ON (
                w.id_product_base = b.id
            )
            LEFT JOIN tr_polacutting_new p ON (
                p.id_product_wip = w.id AND m.id = p.id_material and p.id_marker = a.id_marker and f_jahit = 't'
            ) */
            LEFT JOIN (
                SELECT * FROM produksi.f_mutasi_jahit_bs(
                    $idcompany, $idbagian, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today'
                )
            ) cc ON cc.id_product_base = b.id AND cc.id_bagian = $idbagian
            LEFT join tr_marker k ON (k.id = a.id_marker)
            LEFT JOIN tr_reject e ON (e.id = a.id_reject)
            LEFT JOIN tr_size s ON s.id = b.id_size
            WHERE
                a.id_document = '$id' 
            ", FALSE);
    }

    public function updateheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $eremark)
    {
        // $split = explode("|", $itujuan);
        // $id_company_tujuan = $split[0];
        // $itujuan = $split[1];

        $q_bagian = $this->get_bagian_by_id($itujuan)->row();
        $id_company_tujuan = $q_bagian->id_company;
        $itujuan = $q_bagian->i_bagian;

        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'i_document'        => $ibonk,
            'd_document'        => $datebonk,
            'i_bagian'          => $ibagian,
            'i_tujuan'          => $itujuan,
            'id_bagian_company' => $id_company_tujuan,
            'e_remark'          => $eremark,
            'i_status'          => '1',
            'd_update'          => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_stbjahit_retur', $data);
    }

    public function deletedetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('id_document', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_stbjahit_retur_item');
        $this->db->query("DELETE FROM tm_stbjahit_retur_item_detail WHERE id_document='$id'");
    }

    public function getdataitem($ibagian, $dfrom, $dto)
    {
        $sql = "SELECT
                    a.id_document,
                    'No Reff. '||i_document||', Tgl. '||to_char(d_document,'DD FMMonth, YYYY') reff,
                    b.e_remark||' - '||a.e_remark e_remark,
                    e.id id_product_wip,
                    e.i_product_base i_product_wip,
                    e.e_product_basename e_product_wipname,
                    d.id AS id_color,
                    d.e_color_name,
                    sum(qty_sisa_bs) AS qty_sisa
                FROM
                    tm_masuk_unitjahit_item a
                INNER JOIN tm_masuk_unitjahit b ON
                    (b.id = a.id_document)
                INNER JOIN tr_product_wip c ON
                    (c.id = a.id_product_wip)
                INNER JOIN tr_product_base e ON
                    (e.i_product_wip = c.i_product_wip 
                    AND c.i_color = e.i_color AND e.id_company = c.id_company)
                INNER JOIN tr_color d ON
                    (d.i_color = e.i_color
                        AND e.id_company = d.id_company)
                WHERE
                    b.i_status = '6'
                    AND b.d_document BETWEEN '$dfrom' AND '$dto' 
                    AND a.qty_sisa_bs > 0 and b.i_bagian = '$ibagian'
                GROUP BY 1,2,3,4,5,6,7";

        // var_dump($sql); 

        return $this->db->query($sql);
    }

    public function get_bagian_by_id($id_bagian)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id = '$id_bagian'";

        return $this->db->query($sql);
    }

    public function get_bagian_by_ibagian($i_bagian, $id_company)
    {
        $sql = "SELECT * FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'";

        return $this->db->query($sql);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function get_kode_lokasi_bagian($i_bagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->id_company;
        }

        $sql = "SELECT e_kode_lokasi
                FROM tr_bagian tb
                INNER JOIN tr_type tt ON tt.i_type = tb.i_type AND tb.id_company = '$id_company'
                AND tb.i_bagian = '$i_bagian'";

        return $this->db->query($sql);
    }

    public function cek_data_print($id, $idcompany)
    {
        $sql = "SELECT a.*, to_char(a.d_document, 'dd-mm-yyyy') as date_document,
                    b.e_bagian_name,
                    b2.e_bagian_name AS e_bagian_receive_name,
                    c.name AS e_company_receive_name
                FROM tm_stbjahit_retur a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian and b.id_company = a.id_company
                INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_tujuan and b2.id_company = a.id_bagian_company
                INNER JOIN public.company c ON c.id = b2.id_company
                WHERE a.id = '$id'
                AND a.id_company = '$idcompany'";

        // var_dump($sql); die();
        return $this->db->query($sql);
    }

    public function cek_datadetail_print($id, $idcompany)
    {
        return $this->db->query("SELECT
                a.*,
                b.i_product_base,
                b.e_product_basename,
                c.i_color,
                c.e_color_name,
                a.n_quantity as n_quantity_product,
                e_reject_name,
                e_satuan_name,
                ss.e_remark AS e_size_remark
            FROM
                tm_stbjahit_retur_item a 
            JOIN
                tm_stbjahit_retur d 
                ON a.id_document = d.id 
            JOIN
                tr_product_base b 
                ON a.id_product = b.id 
                /* AND d.id_company = b.id_company  */
            JOIN
                tr_color c 
                ON c.i_color = b.i_color
                AND b.id_company = c.id_company 
            LEFT JOIN tr_reject e ON (e.id = a.id_reject)
            LEFT JOIN tr_satuan s ON s.i_satuan_code = b.i_satuan_code AND s.id_company = b.id_company
            LEFT JOIN tr_size ss ON ss.id = b.id_size
            WHERE
                a.id_document = '$id' 
            ", FALSE);
    }

    public function getstok($idproduct, $idbagian, $tanggal = null)
    {
        $idcompany = $this->session->userdata('id_company');

        /* if($tanggal==null){
            $today = date('Y-m-d');
        } */

        $tanggal = ($tanggal == null) ? date('Y-m-d') : $tanggal;


        $dfrom = date('Y-m-01', strtotime($tanggal));
        $dto = formatYmd($tanggal);
        $periode = formatYm($tanggal);
        /* $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-01';
        }

        $periode = date('Ym'); */

        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-01';

        $sql = "SELECT DISTINCT 
                    a.id,
                    a.i_product_base,
                    CASE
                        WHEN c.n_saldo_akhir IS NULL THEN 0
                        WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
                    END AS saldo_akhir
                FROM tr_product_base a
                INNER JOIN tr_color b ON a.i_color = b.i_color AND a.id_company = b.id_company
                LEFT JOIN (
                    SELECT * FROM produksi.f_mutasi_jahit_bs(
                        $idcompany, $idbagian, '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$dto'
                        )
                    ) c ON c.id_product_base = a.id AND c.id_bagian = $idbagian
                WHERE a.id = $idproduct 
                    AND a.f_status = 't'
                    AND b.f_status = 't'
                ORDER BY a.i_product_base ASC";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    public function running_number($tgl, $i_bagian, $id_tujuan)
    {
        $id_tujuan = ($id_tujuan =='') ? 0 : $id_tujuan ;
        $tanggal = date('Y-m-d', strtotime($tgl));
        $periode = date('ym', strtotime($tanggal));

        $id_company = $this->session->userdata('id_company');

        $query_tujuan = $this->get_bagian_by_id($id_tujuan);
        $bagian_tujuan = $query_tujuan->row();

        $query_pembuat = $this->get_bagian_by_ibagian($i_bagian, $id_company);
        $bagian_pembuat = $query_pembuat->row();

        /** tentukan prefix berdasarkan bagian yang dituju */
        $kode = 'STBR';

        if (($id_company != @$bagian_tujuan->id_company)
            or
            $bagian_pembuat->id_kategori_jahit == 2
        ) {
            $kode = 'SJP';
        }

        $sql = <<<SQL
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM tm_stbjahit_retur
                    WHERE i_bagian = '$i_bagian'
                    AND id_company = $id_company
                    AND to_char(d_document, 'yymm') = '$periode'
                    AND i_status <> '5'
                    AND i_document LIKE '%$kode%';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        $kode_lokasi = $this->session->userdata('short');
        if ($kode == 'STBR') {
            $sql = <<<SQL
                SELECT b.e_kode_lokasi 
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type 
                WHERE i_bagian = '$i_bagian' AND id_company = $id_company
            SQL;

            $query = $this->db->query($sql);
            if ($query->num_rows() >= 1) {
                $kode_lokasi = $query->row()->e_kode_lokasi;
            } else {
                $kode_lokasi = '000';
            }
        }

        return $kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);
    }

    public function validasi_stok($id)
    {
        $is_valid = true;
        
        $sql = <<<SQL
            WITH CTE_ITEM AS (
                    SELECT b.id_company, b.id, b.i_document, b.d_document, b.i_bagian,
                        a.id_product, a.id_marker, a.n_quantity
                    FROM tm_stbjahit_retur_item a
                    INNER JOIN tm_stbjahit_retur b ON b.id = a.id_document
                    WHERE b.id = $id
                ),
                CTE_HEADER AS (
                    SELECT DISTINCT a.id, a.id_company, a.i_document, a.d_document, a.i_bagian, 
                        to_char(a.d_document, 'YYYY-MM-01') AS d_from,
                        a.d_document AS d_to,
                        b.id AS id_bagian
                    FROM CTE_ITEM a
                    LEFT JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                ),
                QUERY AS (
                    SELECT 
                        a.id_product, a.n_quantity,
                        COALESCE(b.n_saldo_akhir, 0) n_saldo_akhir, 
                        (COALESCE(b.n_saldo_akhir, 0) - a.n_quantity) AS n_sisa
                    FROM CTE_ITEM a
                    LEFT JOIN f_mutasi_jahit_bs(
                        (SELECT id_company FROM CTE_HEADER),
                        (SELECT id_bagian FROM CTE_HEADER),
                        (SELECT to_char(d_document, 'YYYYMM')),
                        '9999-01-01',
                        '9999-01-31',
                        (SELECT d_from::date FROM CTE_HEADER),
                        (SELECT d_to::date FROM CTE_HEADER)
                    ) b ON b.id_product_base = a.id_product
                )
                SELECT sum(
                        CASE 
                            WHEN n_sisa < 0 THEN 1
                            ELSE 0
                        END 
                    ) AS is_has_minus
                FROM QUERY
        SQL;
        
        $query = $this->db->query($sql);
        if ($query->row()->is_has_minus > 0) {
            $is_valid = false;
        }
        
        return $is_valid;
    }

}
/* End of file Mmaster.php */