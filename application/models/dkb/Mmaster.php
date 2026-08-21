<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND a.d_nota BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT tgl,id,pembuat,d_sl,i_sl,i_periode,e_area,v_sl,e_sopir_name,i_kendaraan,e_status_name,n_print,i_status,label_color,i_level,e_level_name,id_closing,i_menu,folder,dfrom,dto FROM (
            SELECT distinct
                a.d_sl as tgl,
                a.id,
                x.e_bagian_name AS pembuat,
                a.d_sl,
                a.i_sl,
                to_char(a.d_sl, 'YYYYMM') as i_periode,
                b.e_area,
                a.v_sl AS v_sl,
                initcap(a.e_sopir_name) AS e_sopir_name,
                a.i_kendaraan,
                e_status_name,
                a.n_print,
                a.i_status,
                dd.label_color,
                l.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto 
            FROM
                tm_sl a
            INNER JOIN tr_area b ON
                (b.id = a.id_area)
            INNER JOIN tm_user_area c ON 
                (c.id_area = a.id_area)
            inner join tm_sl_item d on (d.id_sl=a.id)
            inner join tm_sj e on (e.id=d.id_sj)
            inner join tm_spb f on (f.id=e.id_document_reff)
            inner join tm_user us on (us.username=c.username)
            JOIN tr_status_document dd ON (a.i_status = dd.i_status)
            LEFT JOIN tr_menu_approve ff ON (a.i_approve_urutan = ff.n_urut AND ff.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (ff.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_sl, 'yyyymm'))
            INNER JOIN tr_bagian x ON a.i_bagian = x.i_bagian AND a.id_company = x.id_company
            WHERE
                c.username = '$this->username'
                AND a.id_company = '$this->id_company'
                AND a.d_sl BETWEEN '$dfrom' AND '$dto' AND a.i_status <> '5'
            ORDER BY
                1 DESC
        ) a
        order by CASE WHEN a.i_status='2' THEN 0 ELSE 1 END
                ",
            false
        );

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rounded">' . $data['e_status_name'] . '</span>';
        });

        // $datatables->edit(
        //     'n_print',
        //     function ($data) {
        //         if ($data['n_print'] > 0) {
        //             $status = 'Sudah ' . $data['n_print'] . ' x';
        //             $warna  = 'info';
        //         } else {
        //             $status = 'Belum';
        //             $warna  = 'danger';
        //         }
        //         return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
        //     }
        // );

        $datatables->add(
            'action',
            function ($data) {
                $id      = trim($data['id']);
                $i_menu  = $data['i_menu'];
                $n_print  = $data['n_print'];
                $i_status = $data['i_status'];
                $i_level = $data['i_level'];
                $folder  = $data['folder'];
                $dfrom   = $data['dfrom'];
                $dto     = $data['dto'];
                $id_closing     = $data['id_closing'];
                $data    = '';

                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;";
                }
                if($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 7) && $i_status == '2') {
                        if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                        }
                    }
    
                    if (check_role($i_menu, 5)) {
                        if ($i_status == '6' /* && $n_print < 2 */) {
                            $data .= "<a href=\"#\" title='Print DKB' onclick='cetak(\"$id\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                        }
                    }
    
                    if (check_role($i_menu, 4) && ($i_status == '1')) {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                    }
                }
                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('n_print');
        $datatables->hide('i_periode');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function awalnext()
    {
        $idcompany  = $this->session->userdata('id_company');
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH CTE as (
                    SELECT
                    0 AS NO,
                    ROW_NUMBER() OVER (ORDER BY a.id) AS i,
                    a.id,
                    a.id_area,
                    c.i_area,
                    c.e_area,
                    a.id_customer,
                    b.i_customer,
                    b.e_customer_name,
                    coalesce(a.i_document_new,a.i_document) as i_sj,
                    to_char(a.d_document, 'dd-mm-yyyy') as d_sj,
                    ab.i_document as i_spb,
                    to_char(ab.d_document, 'dd-mm-yyyy') as d_spb,
                    k.id_closing
                    FROM tm_sj a 
                --  JOIN tm_sj_item op ON a.id = op.id_document
                    join tm_spb ab on ab.id = a.id_document_reff
                    JOIN tr_customer b ON a.id_customer = b.id and a.id_company = b.id_company
                    join tr_area c on c.id = a.id_area
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$this->i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    WHERE
                        a.i_status = '6' AND a.f_dkb = 'f'
                    AND a.id_company = '$idcompany'
                    ORDER BY a.id_customer, a.d_document DESC
                )
                select no, i, id, id_area, i_area, e_area, id_customer, i_customer, e_customer_name, i_sj, d_sj, i_spb, d_spb, id_closing, ( SELECT count(id) AS jml FROM CTE) AS jml
                FROM CTE
                          ",
            false
        );

        $datatables->add(
            'action',
            function ($data) {
                $id = $data['id'];
                $jml      = $data['jml'];
                $i = $data['i'];
                $icustomer = $data['id_customer'];
                $iarea = $data['id_area'];
                $id_closing = $data['id_closing'];
                $data = '';
                if($id_closing == null) {
                    $data .= "
                    <label class=\"custom-control custom-checkbox\">
                    <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" data-i=\"$i\" data-id=\"$id\" data-iarea=\"$iarea\" class=\"custom-control-input cekbok\">
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                    <input name=\"id" . $i . "\" value=\"" . $id . "\" type=\"hidden\">
                    <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                    <input name=\"icustomer" . $i . "\" value=\"" . $icustomer . "\" type=\"hidden\">
                    <input name=\"iarea" . $i . "\" value=\"" . $iarea . "\" type=\"hidden\">";
                    //$data .= "<a href=\"#\" title='Edit' onclick='callswal(\"$id\",\"$isupplier\",\"$iop\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;";
                }

                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('i');
        $datatables->hide('id_customer');
        $datatables->hide('id_area');
        $datatables->hide('jml');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function ekspedisi($q, $iarea)
    {
        return $this->db->query("SELECT a.* FROM tr_sl_ekspedisi a INNER JOIN tr_sl_ekspedisi_item b ON b.id_sl_ekspedisi = a.id WHERE b.id_area = '$iarea' AND a.e_sl_ekspedisi ILIKE '%$q%'");
    }

    public function bacasupplier($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query(
            "
                              SELECT 
                                distinct a.i_supplier,
                                c.e_supplier_name
                              FROM
                                 tm_btb a 
                                 JOIN
                                    tm_btb_item b 
                                    ON (a.id = b.id) 
                                 JOIN
                                    tr_supplier c 
                                    ON (a.i_supplier = c.i_supplier and a.id_company = c.id_company) 
                              WHERE
                                 a.f_faktur_created = 'f' 
                                 AND a.f_status_lunas = 'f'
                                 AND a.i_status = '6'
                                 AND a.id_company = '$idcompany'
                                 AND 
                                  (
                                     upper(a.i_supplier) like '%$cari%' 
                                     or upper(c.e_supplier_name) like '%$cari%'
                                  )
                              ORDER BY
                                    a.i_supplier",
            false
        );
    }

    public function getiop($isupplier, $cari)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select(
            "
                          DISTINCT
                             c.i_op, a.id_op 
                          FROM
                             tm_btb_item a 
                             JOIN
                                tm_btb b 
                                ON (a.id = b.id) 
                             JOIN
                                tm_opbb c 
                                ON (a.id_op = c.id) 
                          WHERE
                             b.i_supplier = '$isupplier' 
                             AND b.i_status = '6' 
                             AND b.f_status_lunas = 'f' 
                             AND f_faktur_created = 'f' 
                             AND b.id_company = '$idcompany'
                             AND 
                             (
                                upper(c.i_op) like '%$cari%' 
                             )
                          ORDER BY
                             i_op",
            FALSE
        );
        return $this->db->get();
    }

    public function getibtb($id, $isupplier, $iop, $cari)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select(
            " 
                          DISTINCT
                             a.i_btb,
                             a.id 
                          FROM
                             tm_btb a 
                             JOIN
                                tm_btb_item b 
                                ON (a.id = b.id_btb) 
                          WHERE
                             a.i_supplier = '$isupplier' 
                             AND a.i_status = '6' 
                             AND f_faktur_created = 'f' 
                             AND a.f_status_lunas = 'f' 
                             AND b.id_op = '$id' 
                             AND a.id_company = '$idcompany'
                             AND 
                                  (
                                     upper(a.i_btb) like '%$cari%' 
                                  )
                          ORDER BY
                             a.i_btb",
            FALSE
        );
        return $this->db->get();
    }

    public function ibtb()
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select(
            "
                          DISTINCT
                             a.i_btb, a.id 
                          FROM
                             tm_btb a 
                             JOIN 
                                tm_btb_item b 
                                ON (a.id = b.id) 
                          WHERE
                             
                             AND a.i_status = '6' 
                             AND f_faktur_created = 'f' 
                             AND a.f_status_lunas = 'f'
                             AND a.id_company = '$idcompany'
                               
                          ORDER BY
                             a.i_btb",
            FALSE
        );
        return $this->db->get();
    }

    public function getidoksup($isupplier, $iop, $ibtb)
    {
        $idcompany = $this->session->userdata('id_company');
        $where = '';
        if ($iop != 'IOP') {
            $where .= "AND b.id_op = '$iop'";
        }
        $and = '';
        if ($ibtb != 'IBTB') {
            $and .= " AND a.id = '$ibtb'";
        }

        $this->db->select(
            "
                             a.i_sj_supplier 
                          FROM
                             tm_btb a 
                             JOIN
                                tm_btb_item b 
                                ON a.id = b.id 
                          WHERE
                             a.i_supplier = '$isupplier' 
                             AND a.i_status = '6' 
                             AND a.f_status_lunas = 'f' 
                             AND f_faktur_created = 'f' 
                             AND a.id_company = '$idcompany'
                          $where $and
                          ORDER BY
                             a.i_btb",
            FALSE
        );
        return $this->db->get();
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name');
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian and a.id_company = b.id_company', 'inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('i_level', $this->session->userdata('i_level'));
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

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        /* $cek = $this->db->query(
            "
            SELECT 
                substring(i_sl, 1, 3) AS kode 
            FROM tm_sl 
            WHERE i_status <> '5'
            AND id_company = '" . $this->session->userdata("id_company") . "' and i_bagian = '$ibagian'
            ORDER BY id DESC"
        );
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else { */
        $kode = 'DKB';
        /* } */
        $query = $this->db->query(
            "
            SELECT
                max(substring(i_sl, 10, 6)) AS max
            FROM
                tm_sl
            WHERE to_char (d_sl, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND id_company = '" . $this->session->userdata("id_company") . "'
            and i_bagian = '$ibagian'
            AND substring(i_sl, 1, 3) = '$kode'
        ",
            false
        );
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

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_sl');
        return $this->db->get()->row()->id + 1;
    }

    public function get_kirim_via()
    {
        return $this->db->query("SELECT * from tr_sl_via WHERE f_sl_via_aktif = 't'");
    }

    public function get_kirim_ke()
    {
        return $this->db->query("SELECT * from tr_sl_kirim WHERE f_sl_kirim_aktif = 't'");
    }

    public function cek_area($iarea)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_area');
        $this->db->where("$idcompany = ANY(id_company)");
        $this->db->where('id', $iarea);
        return $this->db->get();
    }

    function get_sjitem($iarea, $id)
    {
        $idcompany = $this->session->userdata('id_company');
        /* $this->db->select(
            "    DISTINCT ON (a.id)
                             a.*,
                             b.e_supplier_name,
                             b.f_pkp,
                             b.n_diskon,
                             op.n_top,
                             b.n_supplier_toplength as sup_top 
                          FROM
                             tm_btb a 
                          JOIN
                             tm_btb_item btb
                          ON a.id = btb.id_btb
                          JOIN
                              tm_opbb op 
                          ON btb.id_op = op.id
                          JOIN
                             tr_supplier b 
                          ON a.i_supplier = b.i_supplier and a.id_company = b.id_company
                          WHERE
                             a.i_supplier = '$isupplier' 
                          AND
                             a.i_status = '6'
                          AND
                             a.f_faktur_created = 'f'
                          AND
                             btb.n_quantity_sisa > 0
                          AND 
                             a.id_company = '$idcompany'
                          ORDER BY
                             a.id",
            FALSE
        );
        return $this->db->get(); */
        return $this->db->query(
            "SELECT
            a.id,
            coalesce(a.i_document_new,a.i_document) as i_sj,
            a.d_document as d_sj,
            b.v_discount,
            b.n_ppn,
            '[ ' || c.i_customer || ' ] - ' || c.e_customer_name AS e_customer_name,
            sum(a.v_bersih) as total
        FROM
            tm_sj a
        INNER JOIN tm_spb b ON
            (b.id = a.id_document_reff)
        INNER JOIN tr_customer c ON
            (c.id = a.id_customer)
        WHERE
            a.id IN (".$id.")
        GROUP BY
            1,2,3,4,5,6"
        );
    }

    function get_item2($iarea, $id)
    {
        $idcompany = $this->session->userdata('id_company');
        // $where = '';
        // if($iop != 'IOP'){
        //   $where .= "AND c.id_op = '$iop'";
        // }
        // $and='';
        // if($id != 'IBTB'){
        //   $and .= "AND c.id_btb = '$id'";
        // }
        // if($isj != 'ISJ'){
        //   $where .= "and a.i_sj_supplier = '$isj'";
        // }

        $and = "AND c.id_btb IN (" . $id . ")";
        $this->db->select(
            "    
                                a.id,
                                a.i_btb,
                                a.d_btb,
                                a.i_supplier,
                                a.i_sj_supplier,
                                c.id_btb,
                                c.id_op,
                                ca.i_op,
                                c.i_material,
                                d.e_material_name,
                                c.n_quantity,
                                e.v_price,
                                d.i_satuan_code,
                                f.e_satuan_name,
                                b.f_pkp,
                                c.n_quantity_eks,
                                c.i_satuan_code_eks,
                                g.e_satuan_name as satuaneks,
                                ca.i_type_pajak as f_ppn,
                                c.id_pp ,
                                c.n_toleransi,
                                COALESCE (e.n_ppn,0) AS n_ppn
                            FROM
                                tm_btb a 
                            JOIN
                                tr_supplier b 
                                ON (a.i_supplier = b.i_supplier AND a.id_company = b.id_company) 
                            JOIN
                                tm_btb_item c 
                                ON (a.id = c.id_btb)                             
                            JOIN
                                tr_material d 
                                ON (c.i_material = d.i_material AND a.id_company = d.id_company) 
                            LEFT JOIN
                                tm_opbb_item e 
                                ON ((c.id_op = e.id_op AND c.i_material = e.i_material AND a.id_company = e.id_company) AND (c.id_pp = e.id_pp or c.id_pp isnull))
                            JOIN
                                tm_opbb ca 
                                ON (e.id_op = ca.id and ca.i_status = '6' and i_status_harga = '6') 
                            JOIN
                                tr_satuan f 
                                ON (c.i_satuan_code = f.i_satuan_code AND c.id_company = f.id_company) 
                            JOIN
                                tr_satuan g 
                                ON (c.i_satuan_code_eks = g.i_satuan_code AND a.id_company = g.id_company)                              
                            WHERE
                                a.i_supplier = '$iarea' 
                            AND
                                a.i_status = '6'
                            AND 
                                c.f_btb_faktur = 'f'
                            AND 
                                a.id_company = '$idcompany'
                            $and
                            ORDER BY d.e_material_name ASC",
            FALSE
        );
        return $this->db->get();
    }

    public function cek_kode($kode)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select('i_nota');
        $this->db->from('tm_notabtb');
        $this->db->where('id_company', $idcompany);
        $this->db->where('i_nota', $kode);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    function cek_data($id)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select("a.*, b.i_area, b.e_area, c.e_sl_via_name, d.e_sl_kirim_name");
        $this->db->from("tm_sl a");
        $this->db->join("tr_area b", "a.id_area = b.id");
        $this->db->join("tr_sl_via c", "a.id_sl_via = c.id");
        $this->db->join("tr_sl_kirim d", "a.id_sl_kirim = d.id");
        $this->db->where("a.id_company", $idcompany);
        $this->db->where("a.id", $id);
        return $this->db->get();
    }

    function get_item($id)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query(
            "SELECT a.*, coalesce(b.i_document_new, b.i_document) as i_sj, to_char(b.d_document, 'dd-mm-yyyy') as d_sj_formatted, substring(bb.i_document,5,15) as i_spb, to_char(bb.d_document, 'dd-mm-yyyy') as d_spb, c.i_customer, c.e_customer_name as e_customer_name_aja, d.e_city_name, '[ ' || c.i_customer || ' ] - ' || c.e_customer_name AS e_customer_name FROM tm_sl_item a
             INNER JOIN tm_sj b on a.id_sj = b.id
             INNER JOIN tm_spb bb on bb.id = b.id_document_reff
             INNER JOIN tr_customer c on b.id_customer = c.id
             LEFT JOIN tr_city d on d.id = c.id_city
             WHERE a.id_sl = '$id'
            ",
            false
        );
    }

    function get_itemm($id)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query(
            "SELECT a.*, b.i_sl_ekspedisi||' - '||b.e_sl_ekspedisi||' ['||b.e_sl_ekspedisi_address||']' as e_ekspedisi_name FROM tm_sl_ekspedisi_item a
             INNER JOIN tr_sl_ekspedisi b on b.id = a.id_sl_ekspedisi
             WHERE a.id_sl = '$id'
            "
        );
    }

    public function insert($id, $i_sl, $date_sl, $i_sl_via, $i_sl_kirim, $e_sopir_name, $i_kendaraan, $i_area, $v_grandtotal, $i_bagian, $n_bal) {
        // $dentry = date("Y-m-d H:i:s");
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id' => $id,
            'i_sl' => $i_sl,
            'd_sl' => $date_sl,
            'id_sl_via' => $i_sl_via,
            'id_sl_kirim' => $i_sl_kirim,
            'e_sopir_name' => $e_sopir_name,
            'i_kendaraan' => $i_kendaraan,
            'id_area' => $i_area,
            'id_company' => $idcompany,
            'v_sl' => $v_grandtotal,
            'i_bagian' => $i_bagian,
            'n_bal' => $n_bal,
            'd_entry' => 'now()'
        );
        //v_diskon_lain numeric(10,0),

        $this->db->insert('tm_sl', $data);
    }

    public function send($kode)
    {
        $data = array(
            'i_status' => '11'
        );

        $this->db->where('id', $kode);
        $this->db->update('tm_notabtb', $data);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '9' || $istatus == '5') {
            $query = $this->db->query("
                update tm_sl set i_status = '$istatus' where id = $id;
            ");
            $id_sj = $this->db->query("
                select string_agg(id_sj::text, ',') as id_sj from tm_sl_item where id_sl = $id 
            ")->row()->id_sj;

            $this->db->query("UPDATE tm_sj SET f_dkb = 'f' WHERE id IN ($id_sj)");
        } else {
            if ($istatus == '3' || $istatus == '6') {
                $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from tm_sl a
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_sl');", FALSE);
                    $id_sj = $this->db->query("SELECT string_agg(id_sj::text, ',') as id_sj FROM tm_sl_item WHERE id_sl = '$id'")->row()->id_sj;
                    $this->db->query("UPDATE tm_sj SET f_dkb = 't' WHERE id IN ($id_sj)");
                }
            } else {
                $data = array(
                    'i_status'  => $istatus,
                );
            }
            $this->db->where('id', $id);
            $this->db->update('tm_sl', $data);

            // last status = nunggu bayar
            if (@$data['i_status'] == '11') {
                $this->check_update_harga_material_supplier($id);
            }
        }
    }

    public function check_update_harga_material_supplier($id)
    {
        //get all product price in document
        $sql = <<<SQL
            SELECT b.i_supplier, b.id_company, a.i_material, a.v_price_manual 
            FROM tm_notabtb_item a
            INNER JOIN tm_notabtb b ON b.id = a.id_nota
            WHERE id_nota = $id AND a.v_price_manual <> a.v_price
        SQL;

        $all_item = $this->db->query($sql);

        foreach (@$all_item->result() as $row) {
            try {
                // set tanggal akhir berlaku harga produk untuk item tertentu,
                // kemudian buat item baru 
                $sql = <<<SQL
                    WITH CTE AS (
                        UPDATE tr_supplier_materialprice a SET d_akhir = now()::date
                        FROM (
                            SELECT * FROM tr_supplier_materialprice 
                            WHERE i_supplier = '$row->i_supplier' 
                                AND id_company = $row->id_company
                                AND i_material = '$row->i_material'
                                AND f_status = 't'
                            ORDER BY 1 DESC LIMIT 1
                        ) b
                        WHERE b.id = a.id
                        RETURNING a.id
                    )
                    SELECT id FROM CTE        
                SQL;
                $query = $this->db->query($sql);
                $return_id = $query->row()->id;

                $sql = <<<SQL
                    INSERT INTO produksi.tr_supplier_materialprice (
                        i_supplier, i_material, v_price, i_satuan_konversi, v_harga_konversi, n_order, d_berlaku, f_ppn, f_status, id_company, i_status, i_approve_urutan, i_material_supplier
                    )
                    SELECT i_supplier, i_material, $row->v_price_manual, i_satuan_konversi, v_harga_konversi, n_order, now()::date, f_ppn, f_status, id_company, i_status, i_approve_urutan, i_material_supplier
                    FROM tr_supplier_materialprice
                    WHERE id = $return_id
                    ON CONFLICT (id_company, i_supplier, i_material, d_berlaku, i_satuan_konversi) 
                    DO UPDATE SET d_akhir = NULL      
                SQL;
                $this->db->query($sql);
                
            } catch (\Throwable $th) {
                $this->db->error(); 
                die();
            }
        }

    }

    public function changestatus_20211203($id, $istatus)
    {
        if ($istatus == '5') {
            $this->db->query(
                "UPDATE 
                    tm_btb_item 
                SET 
                    f_btb_faktur = 'f' 
                WHERE 
                    id_btb in (select id_btb from tm_notabtb_item where id_nota= '$id')",
                false
            );
        }

        if ($istatus == '11') {
            $jenis = $this->db->query("
                SELECT
                    DISTINCT jenis_pembelian
                FROM
                    tm_opbb a
                INNER JOIN tm_notabtb_item b ON
                    (b.id_op = a.id
                    AND a.id_company = b.id_company)
                WHERE
                    b.id_nota = '$id'
            ", FALSE)->row()->jenis_pembelian;
            if ($jenis == 'cash') {
                $data = array(
                    'i_status'       => '12',
                    'v_sisa'         => '0',
                    'f_status_lunas' => 't'
                );
            } else {
                $data = array(
                    'i_status' => $istatus
                );
            }
        } else {
            $data = array(
                'i_status' => $istatus
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_notabtb', $data);
    }

    public function updatestatus($idbtb, $idiop, $imaterial, $idpp)
    {
        $data = array(
            'f_btb_faktur' => 't'
        );
        $this->db->where('id_btb', $idbtb);
        $this->db->where('id_op', $idiop);
        $this->db->where('id_pp', $idpp);
        $this->db->where('i_material', $imaterial);
        $this->db->update('tm_btb_item', $data);
    }

    public function updatestatusop($idiop, $imaterial)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'f_op_faktur' => 't',
        );
        $this->db->where('id_op', $idiop);
        $this->db->where('i_material', $imaterial);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_opbb_item', $data);
    }

    public function deletedetail($id)
    {
        $this->db->query("DELETE FROM tm_sl_item WHERE id_sl = '$id'");
    }

    public function deletedetailekspedisi($id)
    {
        $this->db->query("DELETE FROM tm_sl_ekspedisi_item WHERE id_sl = '$id'");
    }

    public function insertdetail($id, $idsj, $d_sl, $d_sj, $v_jumlah, $e_remark, $i)
    {
        //$dentry = date("Y-m-d");
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_sl' => $id,
            'id_sj' => $idsj,
            'd_sl' => $d_sl,
            'd_sj' => $d_sj,
            'v_jumlah' => $v_jumlah,
            'e_remark' => $e_remark,
            'n_item_no' => $i,
        );
        $this->db->insert('tm_sl_item', $data);
    }

    public function insertdetailekspedisi($id, $idekspedisi, $e_remark, $i)
    {
        //$dentry = date("Y-m-d");
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_sl' => $id,
            'id_sl_ekspedisi' => $idekspedisi,
            'e_remark' => $e_remark,
            'n_item_no' => $i,
        );
        $this->db->insert('tm_sl_ekspedisi_item', $data);
    }

    public function update($id, $i_sl, $date_sl, $i_sl_via, $i_sl_kirim, $e_sopir_name, $i_kendaraan, $i_area, $v_grandtotal, $i_bagian, $n_bal)
    {
        //$dupdate = date("Y-m-d H:i:s");
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'i_sl' => $i_sl,
            'd_sl' => $date_sl,
            'id_sl_via' => $i_sl_via,
            'id_sl_kirim' => $i_sl_kirim,
            'n_bal' => $n_bal,
            'e_sopir_name' => $e_sopir_name,
            'i_kendaraan' => $i_kendaraan,
            'id_area' => $i_area,
            'id_company' => $idcompany,
            'v_sl' => $v_grandtotal,
            'i_bagian' => $i_bagian,
            'd_entry' => 'now()'
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_sl', $data);
    }

    public function update1($inota, $isj, $vtotsj, $inoitem)
    {
        $dupdate = date("Y-m-d H:i:s");
        $data = array(
            'i_nota'    => $inota,
            'i_sj'      => $isj,
            'v_tot_sj'  => $vtotsj,
            'i_no_item' => $inoitem,
            'd_update'  => $dupdate,
        );
        $this->db->where('i_nota', $inota);
        $this->db->update('tm_notabtb_item', $data);
    }

    public function sendd($inota)
    {
        $data = array(
            'e_status_dokumen' => 'HP02'
        );

        $this->db->where('i_nota', $inota);
        $this->db->update('tm_notabtb', $data);
    }

    function deletenotasj($inota)
    {
        //update f_faktur_created sj
        $this->db->where('i_nota', $inota);
        $query = $this->db->get('tm_notabtb_item');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $isj = trim($row->i_sj);
                //var_dump($isj);
                $this->db->set('f_faktur_created', 'f');
                $this->db->where('i_sj', $isj);
                $this->db->update('tm_sj_pembelian');
            }
        }
        //update tm_notabtb
        $qdelete = $this->db->where('i_nota', $inota)->delete("tm_notabtb_item");
        // $qupdate = $this->db->update('tm_notabtb');
        return $qdelete;
    }

    public function cancel($inota)
    {
        $this->db->set(
            array(
                'e_status_dokumen' => 'HP04',
                'f_nota_cancel' => 't'
            )
        );
        $this->db->where('i_nota', $inota);
        return $this->db->update('tm_notabtb');
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function get_ppn_op($idbtb)
    {
        return $this->db->query("SELECT max(n_ppn) AS ppn_op FROM tm_opbb_item WHERE id_op IN (SELECT id_op FROM tm_btb_item WHERE id_btb IN ($idbtb));");
    }

    public function get_ppn_op_edit($idnota)
    {
        return $this->db->query("SELECT max(n_ppn) AS ppn_op FROM tm_opbb_item WHERE id_op IN (SELECT id_op FROM tm_notabtb_item WHERE id_nota = '$idnota');");
    }

    public function update_pajak($id, $ipajak, $dpajak)
    {
        $data = array(
            'i_pajak'           => $ipajak,
            'd_pajak'           => $dpajak,
        );
        $this->db->where('id', $id);
        $this->db->update('tm_notabtb', $data);
    }

    public function updateprint($id)
    {
        $this->db->query("UPDATE tm_sl SET n_print = n_print + 1 WHERE id = $id");
    }
}
/* End of file Mmaster.php */