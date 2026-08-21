<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $id_company = $this->session->userdata('id_company');

        $sql_bagian = "SELECT i_bagian
                        FROM tr_departement_cover
                        WHERE i_departement = '" . $this->session->userdata('i_departement') . "'
                            AND username = '" . $this->session->userdata('username') . "'
                            AND id_company = '$id_company'";

        $sql = "SELECT i_bagian
                FROM tm_stockopname_jahit_bs a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian
                WHERE
                    i_status <> '5'
                    AND d_document BETWEEN to_date('$dfrom','01-mm-yyyy') AND to_date('$dto','01-mm-yyyy') AND id_company = '$id_company'
                    AND i_bagian IN ($sql_bagian)";

        $cek = $this->db->query($sql, FALSE);
        
        if ($this->session->userdata('i_departement') == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN ($sql_bagian)";
            }
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "SELECT
                    0 AS NO,
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    a.i_periode,
                    b.e_bagian_name,
                    a.e_remark,
                    c.e_status_name,
                    b.i_bagian,
                    a.i_status,
                    c.label_color,
                    f.i_level,
                    l.e_level_name,
                    k.id_closing
                FROM tm_stockopname_jahit_bs a 
                INNER JOIN tr_status_document c ON c.i_status = a.i_status
                INNER JOIN tr_bagian b ON b.id = a.id_bagian
                INNER JOIN public.company cc ON cc.id = b.id_company           
                LEFT JOIN tr_menu_approve f ON a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu'
                LEFT JOIN public.tr_level l ON f.i_level = l.i_level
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
                    a.d_document between to_date('$dfrom', 'dd-mm-yyyy') AND to_date('$dto', 'dd-mm-yyyy') 
                    AND b.id_company = '$id_company'
                    AND a.i_status <> '5' 
                    $bagian 
                ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.d_document DESC, a.i_document DESC";

        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) use($i_menu, $folder, $dfrom, $dto) {
            $id        = trim($data['id']);
            $i_status  = $data['i_status'];
            $id_closing  = $data['id_closing'];
            $data      = '';

            if (check_role($i_menu, 2)) {
                $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-2'></i></a>";
            }

            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 7)) {
                    if ($i_status == '2') {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_bagian');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_stockopname_jahit_bs');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $id_bagian)
    {
        $sql = "SELECT 
                    substring(i_document, 1, 2) AS kode 
                FROM tm_stockopname_jahit_bs
                WHERE i_status <> '5'
                AND id_bagian = '$id_bagian'
                ORDER BY id DESC";

        $cek = $this->db->query($sql);

        $kode = 'SO';
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        }

        $sql = "SELECT max(substring(i_document, 9, 4)) AS max
                FROM tm_stockopname_jahit_bs a
                WHERE to_char (d_document, 'yyyy') >= '$tahun'
                AND i_status <> '5'
                AND substring(i_document, 1, 2) = '$kode'
                AND substring(i_document, 4, 2) = substring('$thbl',1,2)
                AND id_bagian = '$id_bagian'";

        $query  = $this->db->query($sql, false);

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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function bagian()
    {
        /*
        $this->db->select('a.id, a.i_bagian, e_bagian_name');
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get();
        */

        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement 
        FROM tr_bagian a 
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
        $this->db->from('tm_stockopname_jahit_bs');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function get_bagian($ibagian, $idcompany, $id_bagian=null)
    {
        $where = " WHERE i_bagian = '$ibagian' AND id_company = '$idcompany'";

        if ($id_bagian != null) {
            $where = "WHERE id = '$id_bagian'";
        }

        $sql = "SELECT * 
                FROM tr_bagian 
                $where";

        return $this->db->query($sql, FALSE);
    }

    public function dataheader($idcompany, $i_document, $ibagian)
    {
        return $this->db->query("
                                  SELECT
                                      id 
                                  FROM
                                     tm_stockopname_jahit_bs 
                                  WHERE
                                    id_company = '$idcompany' 
                                    AND i_bagian = '$ibagian' 
                                    AND i_document = '$i_document'
                                ", FALSE);
    }

    public function datadetail($idcompany, $ddocument, $ibagian)
    {
        $ddocument      = DateTime::createFromFormat('d-m-Y', $ddocument);
        $id_company     = $this->session->userdata('id_company');
        $i_periode      = $ddocument->format('Ym');
        $d_jangka_awal  = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $dfrom          = $ddocument->format('Y-m-01');
        $dto            = $ddocument->format('Y-m-d');

        /** Backup 20220518 */
        /* return $this->db->query("             
                                    SELECT
                                       x.id_company,
                                       x.i_product_wip,
                                       a.id,
                                       a.e_product_wipname,
                                       b.id as id_color,
                                       b.e_color_name,
                                       0 as n_quantity,
                                       '' as e_remark 
                                    FROM
                                       f_mutasi_saldoawal_unitjahit('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x 
                                       INNER JOIN
                                          tr_product_wip a 
                                          ON (a.id_company = x.id_company 
                                          AND a.i_product_wip = x.i_product_wip)                                        
                                       INNER JOIN
                                          tr_color b 
                                          ON (a.id_company = b.id_company 
                                          AND b.i_color = x.i_color
                                          AND a.i_color = b.i_color)
                                  ", FALSE); */

        $sql = "SELECT x.id_company,
                    cc.name as e_company_name,
                    c.i_product_wip,
                    c.id,
                    c.e_product_wipname,
                    b.id AS id_color,
                    b.e_color_name,
                    0 AS n_quantity,
                    0 qty_repair,
                    0 qty_bagus,
                    '' AS e_remark
                FROM f_mutasi_unitjahit('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x 
                INNER JOIN tr_product_base a ON a.id = x.id_product_base
                INNER JOIN tr_product_wip c ON (c.i_product_wip = a.i_product_wip AND a.id_company = c.id_company AND c.i_color = a.i_color)
                INNER JOIN tr_color b ON (b.id_company = c.id_company AND c.i_color = b.i_color)
                inner join public.company cc ON (cc.id = c.id_company)
                ORDER BY 2";

        // var_dump($sql); die();        

        return $this->db->query($sql, FALSE);
    }

    /*----------  CARI BARANG  ----------*/
    public function barang($cari, $ibagian, $ddocument)
    {

        $ddocument      = DateTime::createFromFormat('d-m-Y', $ddocument);
        $id_company     = $this->session->userdata('id_company');
        $i_periode      = $ddocument->format('Ym');
        $d_jangka_awal  = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $dfrom          = $ddocument->format('Y-m-01');
        $dto            = $ddocument->format('Y-m-d');
        /** Backup 20220518 */
        /* return $this->db->query("            
                                    SELECT
                                       x.id_company,
                                       x.i_product_wip,
                                       a.id,
                                       a.e_product_wipname,
                                       b.id as id_color,
                                       b.e_color_name 
                                    FROM
                                       f_mutasi_saldoawal_unitjahit_new('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x 

                                       INNER JOIN
                                          tr_product_wip a 
                                          ON (a.id_company = x.id_company 
                                          AND a.i_product_wip = x.i_product_wip)                                        
                                       INNER JOIN
                                          tr_color b 
                                          ON (a.id_company = b.id_company 
                                          AND b.i_color = x.i_color
                                          AND a.i_color = b.i_color)
                                  ", FALSE); */
        $bagian = $this->db->query("SELECT id, i_bagian FROM tr_bagian WHERE i_bagian = '$ibagian' AND id_company='$id_company' AND id_type_makloon <@ (SELECT array_agg(id) FROM tr_type_makloon WHERE f_jahit = 't')");
        $where = '';
        if($bagian->num_rows() > 0) {
            $where = '';
        } else {
            $where = "WHERE x.id_company = '$id_company'";
        }
        return $this->db->query("SELECT
                x.id_company,
                cc.name as e_company_name,
                c.i_product_wip,
                c.id,
                c.e_product_wipname,
                b.id AS id_color,
                b.e_color_name,
                0 qty_repair,
                0 qty_bagus
            FROM
                f_mutasi_unitjahit('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x 
            INNER JOIN tr_product_base a ON
                (a.id = x.id_product_base)
            INNER JOIN tr_product_wip c ON (c.i_product_wip = a.i_product_wip AND a.id_company = c.id_company AND c.i_color = a.i_color)
            INNER JOIN tr_color b ON (b.id_company = c.id_company AND c.i_color = b.i_color)
            inner join public.company cc ON (cc.id = c.id_company)
            $where
            ORDER BY 2
        ", FALSE);
    }

    public function barangall($cari,$ibagian)
    {
        $id_company     = $this->session->userdata('id_company');
        $bagian = $this->db->query("SELECT id, i_bagian FROM tr_bagian WHERE i_bagian = '$ibagian' AND id_company='$id_company' AND id_type_makloon <@ (SELECT array_agg(id) FROM tr_type_makloon WHERE f_jahit = 't')");
        $where = '';
        if($bagian->num_rows() > 0) {
            $where = '';
        } else {
            $where = "AND a.id_company = '$id_company'";
        }
        return $this->db->query("SELECT
                c.i_product_wip,
                c.id,
                cc.name as e_company_name,
                c.e_product_wipname,
                b.id AS id_color,
                b.e_color_name
            FROM tr_product_base a 
            INNER JOIN tr_product_wip c ON (c.i_product_wip = a.i_product_wip AND c.id_company = a.id_company AND c.i_color = a.i_color)
            INNER JOIN tr_color b ON (b.id_company = a.id_company AND c.i_color = b.i_color)
            inner join public.company cc ON (cc.id = c.id_company)
            WHERE a.f_hidden = 'f' AND 
                (c.i_product_wip ilike '%$cari%' OR c.e_product_wipname ilike '%$cari%' OR b.e_color_name ilike '%$cari%')
                $where
            ORDER BY 2
        ", FALSE);
    }

    public function barangall_bs($cari,$ibagian)
    {
        $id_company     = $this->session->userdata('id_company');
        $bagian = $this->db->query("SELECT id, i_bagian FROM tr_bagian WHERE i_bagian = '$ibagian' AND id_company='$id_company' AND id_type_makloon <@ (SELECT array_agg(id) FROM tr_type_makloon WHERE f_jahit = 't')");
        $where = '';
        if($bagian->num_rows() > 0) {
            $where = '';
        } else {
            $where = "AND a.id_company = '$id_company'";
        }

        $sql = "SELECT
                    a.i_product_base,
                    a.id,
                    a.e_product_basename,
                    b.e_color_name
                FROM tr_product_base a 
                INNER JOIN tr_color b ON (b.id_company = a.id_company AND b.i_color = a.i_color)
                WHERE a.f_hidden = 'f' AND
                    a.i_kode_group_barang = 'GRB0003' AND
                    (a.e_product_basename ilike '%$cari%' OR a.i_product_base ilike '%$cari%' OR b.e_color_name ilike '%$cari%')
                    $where
                ORDER BY 2";

        return $this->db->query($sql, FALSE);
    }


    public function simpan($id_bagian, $i_document, $d_document, $i_periode, $e_remark)
    {
        $data = array(
            'id_bagian'   => $id_bagian,
            'i_document'   => $i_document,
            'd_document'   => $d_document,
            'i_periode'    => $i_periode,
            'e_remark'     => $e_remark,
        );
        $this->db->insert('tm_stockopname_jahit_bs', $data);
    }

    public function simpandetail($id_so_jahit_bs, $id_product_base, $qty, $eremark)
    {
        $data = array(
            'id_so_jahit_bs' => $id_so_jahit_bs,
            'id_product_base' => $id_product_base,
            'n_quantity' => $qty,
            'e_remark' => $eremark,
        );
        $this->db->insert('tm_stockopname_jahit_bs_item', $data);
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    /*
    public function changestatus($id, $istatus){

        $dreceive = '';
        $dreceive = date('Y-m-d');
        $iapprove = $this->session->userdata('username');
        if ($istatus=='6') {
            $data = array(
                            'i_status'  => $istatus,
                            'e_approve' => $iapprove,
                            'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                            'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->update('tm_stockopname_jahit_bs', $data);
    } 
    */


    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_stockopname_jahit_bs a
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
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->userdata('username'),
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stockopname_jahit_bs');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stockopname_jahit_bs', $data);
    }

    public function dataheader_edit($id)
    {
        $sql = "SELECT
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                    a.e_remark,
                    a.i_status,
                    a.id_bagian,
                    b.i_bagian,
                    b.e_bagian_name 
                FROM tm_stockopname_jahit_bs a 
                INNER JOIN tr_bagian b ON b.id = a.id_bagian 
                WHERE a.id = '$id'";

        // var_dump($sql); die();
        
        return $this->db->query($sql, FALSE);
    }

    public function datadetail_edit($id)
    {
        $sql = "SELECT
                    a.id,
                    a.id_product_base,
                    b.i_product_base,
                    b.e_product_basename,
                    c.e_color_name,
                    a.n_quantity,
                    a.e_remark,
                    s.e_remark AS e_size_remark
                FROM tm_stockopname_jahit_bs_item a 
                INNER JOIN tr_product_base b ON b.id = a.id_product_base                
                INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
                LEFT JOIN tr_size s ON s.id = b.id_size
                WHERE a.id_so_jahit_bs = '$id'";

        // var_dump($sql); die();
        
        return $this->db->query($sql, FALSE);
    }

    public function updateheader($id, $eremarkh)
    {
        $data = array(
            'e_remark' => $eremarkh,
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stockopname_jahit_bs', $data);
    }

    public function hapusdetail($id)
    {
        $sql = "DELETE FROM tm_stockopname_jahit_bs_item
                WHERE id_so_jahit_bs = '$id'";

        $this->db->query($sql, FALSE);
    }

    public function get_export_so($ibagian, $ddocument)
    {
        $ddocument      = DateTime::createFromFormat('d-m-Y', $ddocument);
        $id_company     = $this->session->userdata('id_company');
        $i_periode      = $ddocument->format('Ym');
        $d_jangka_awal  = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $dfrom          = $ddocument->format('Y-m-01');
        $dto            = $ddocument->format('Y-m-d');

        return $this->db->query("SELECT
                x.id_company,
                cc.name as e_company_name,
                c.i_product_wip i_product_base,
                c.id,
                c.e_product_wipname e_product_basename,
                b.id AS id_color,
                b.e_color_name,
                0 AS n_quantity,
                0 qty_repair,
                0 qty_bagus,
                '' AS e_remark
            FROM
                f_mutasi_unitjahit('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x 
            INNER JOIN tr_product_base a ON
                (a.id = x.id_product_base)
            INNER JOIN tr_product_wip c ON (c.i_product_wip = a.i_product_wip AND a.id_company = c.id_company AND c.i_color = a.i_color)
            INNER JOIN tr_color b ON (b.id_company = c.id_company AND c.i_color = b.i_color)
            inner join public.company cc ON (cc.id = c.id_company)
            ORDER BY 2
        ", FALSE);
    }

    public function get_all_product_bs($id_bagian, $ddocument=null)
    {
        /** using ID instead of i_bagian */
        // $bagian = $this->get_bagian($ibagian, $this->session->userdata('id_company'), null);
        
        // $id_bagian = $bagian->row()->id;

        $id_company = $this->session->userdata('id_company');

        $today = date('Y-m-d');     

        $e_mutasi_periode = date('Ym');

        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-01';
        }
        
        $sql_mutasi = "SELECT * FROM f_mutasi_jahit_bs(
                    $id_company, $id_bagian, '$e_mutasi_periode', '$jangkaawal', '$jangkaakhir', '$today', '$today'
                )";
        
        $sql = "SELECT bb.e_bagian_name, cc.name, x.id_product_base, b.i_product_base, b.e_product_basename, c.e_color_name, s.e_remark AS e_size_remark
                FROM ($sql_mutasi) x
                INNER JOIN tr_bagian bb ON bb.id = x.id_bagian
                INNER JOIN tr_product_base b ON b.id = x.id_product_base
                INNER JOIN public.company cc ON cc.id = b.id_company
                INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
                LEFT JOIN tr_size s ON s.id = b.id_size
                WHERE x.id_bagian = '$id_bagian'
                ORDER BY cc.name ASC, b.i_product_base ASC, b.e_product_basename ASC";

        // var_dump($sql); die();

        return $this->db->query($sql);

    }
}
/* End of file Mmaster.php */