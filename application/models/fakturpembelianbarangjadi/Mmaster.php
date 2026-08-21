<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    protected $table_header = 'tm_faktur_pembelian_barang_jadi';
    protected $table_item = 'tm_faktur_pembelian_barang_jadi_item';


    function data($i_menu, $folder, $dfrom, $dto, $search_product='')
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND a.d_nota_supplier BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT 
                ROW_NUMBER() OVER() AS NO,
                id, d_document, i_document, i_supplier, d_nota_supplier, i_nota_supplier, e_supplier_name, 
                v_netto, v_sisa, e_remark,
                i_status, e_status_name, label_color, i_level, e_level_name, id_closing
            FROM (
                SELECT DISTINCT a.id, to_char(a.d_document, 'dd-mm-yyyy') d_document,
                    a.i_document, 
                    b.i_supplier,
                    b.e_supplier_name,
                    a.i_nota_supplier,
                    to_char(a.d_nota_supplier, 'dd-mm-yyyy') d_nota_supplier,
                    a.v_netto, a.v_sisa,
                    a.e_remark,
                    a.i_status,
                    d.e_status_name,
                    d.label_color,
                    f.i_level,
                    l.e_level_name,
                    k.id_closing
                FROM tm_faktur_pembelian_barang_jadi a
                INNER JOIN tm_faktur_pembelian_barang_jadi_item aa ON aa.id_document = a.id
                INNER JOIN tr_product_base ab ON ab.id = aa.id_product
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                INNER JOIN tr_status_document d ON d.i_status = a.i_status
                INNER JOIN tr_departement_cover e ON e.i_bagian = a.i_bagian AND a.id_company = e.id_company
                LEFT JOIN tr_menu_approve f ON f.n_urut = a.i_approve_urutan AND f.i_menu = '$this->i_menu'
                LEFT JOIN public.tr_level l ON l.i_level = f.i_level
                LEFT JOIN public.tm_menu gg ON gg.i_menu = '$this->i_menu'
                LEFT JOIN (
                            SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                            FROM tm_closing a
                            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                            WHERE a.id_company = $this->id_company
                            AND b.f_open_closing = 'f'
                ) k ON gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm')
                WHERE a.i_status <> '5' AND a.id_company = $this->id_company
                    AND e.i_departement = '$this->i_departement' 
                    AND e.i_level = '$this->i_level' 
                    AND username = '$this->username' 
                    AND ab.i_product_base ILIKE '%$search_product%' 
                    $where
            ) as x
            order by case i_status when '2' then 1 else 2 end, d_nota_supplier asc
        SQL;
        // var_dump($sql); die();
        
        $datatables->query($sql, false);

        $datatables->edit('v_netto', function ($data) {
            return number_format($data['v_netto'],2);
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) use ($i_menu, $folder, $dfrom, $dto, $search_product) {
                $id      = trim($data['id']);
                $i_status = $data['i_status'];
                $i_level = $data['i_level'];
                $isupplier = $data['i_supplier'];
                $id_closing     = $data['id_closing'];
                $data    = '';

                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;";
                }
                if($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 3)) {
                        if ($i_status == '11' || $i_status == '12' || $i_status == '13') {
                            $data .= "<a href=\"#\" title='Edit No Pajak' onclick='show(\"$folder/cform/editpajak/$id/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 7) && $i_status == '2') {
                        if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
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
        $datatables->hide('i_document');
        $datatables->hide('d_document');
        $datatables->hide('i_supplier');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function data_referensi()
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    0 AS NO,
                    ROW_NUMBER() OVER (ORDER BY a.id, d.id) AS i,
                    a.id,
                    d.id AS id_op_distributor,
                    a.i_supplier,
                    c.e_supplier_name,
                    d.i_document AS i_document_op,
                    to_char(d.d_document, 'dd-mm-yyyy') AS d_document_op,
                    a.i_document AS i_document_ref,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document_ref,
                    a.i_sj_supplier,
                    to_char(a.d_sj_supplier, 'dd-mm-yyyy') AS d_sj_supplier,
                    k.id_closing
                FROM tm_btb_distributor a
                INNER JOIN tm_btb_distributor_item b ON b.id_document = a.id
                INNER JOIN tr_supplier c ON c.i_supplier = a.i_supplier AND c.id_company = a.id_company
                INNER JOIN tm_opbb_distributor d ON d.id = b.id_op_distributor
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT
                        b.id_closing,
                        id_closing_transaction,
                        a.i_periode,
                        b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
                LEFT JOIN (
                    SELECT DISTINCT a.id_document, a.id_btb_distributor 
                    FROM tm_faktur_pembelian_barang_jadi_item a 
                    INNER JOIN tm_faktur_pembelian_barang_jadi b ON b.id = a.id_document AND b.i_status NOT IN ('5', '9')
                    ORDER BY 1
                ) nn ON nn.id_btb_distributor = a.id
                WHERE a.i_status = '6'
                    AND d.i_status = '6'
                    AND a.id_company = $this->id_company
                    AND nn.id_btb_distributor IS NULL
                GROUP BY 1,3,4,5,6,7,8,9,10,11,12,13
                )
                SELECT
                    "no", i, id, id_op_distributor, i_supplier, e_supplier_name, i_document_ref, d_document_ref, i_document_op, d_document_op, i_sj_supplier, d_sj_supplier, id_closing, 
                    (SELECT count(i) AS jml FROM CTE) AS jml
                FROM CTE
        SQL;

        $datatables->query($sql);
        $datatables->add('action', function ($data) {
                $id = $data['id'];
                $jml = $data['jml'];
                $i = $data['i'];
                $i_supplier = $data['i_supplier'];
                $id_op_distributor = $data['id_op_distributor'];
                $id_closing = $data['id_closing'];
                $data = '';

                $data .= "
                <label class=\"custom-control custom-checkbox\">
                <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" class=\"custom-control-input\">
                <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                <input name=\"id" . $i . "\" value=\"" . $id . "\" type=\"hidden\">
                <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                <input name=\"id_op_distributor" . $i . "\" value=\"" . $id_op_distributor . "\" type=\"hidden\">
                <input name=\"i_supplier" . $i . "\" value=\"" . $i_supplier . "\" type=\"hidden\">";

                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('id_op_distributor');
        $datatables->hide('i');
        $datatables->hide('i_supplier');
        $datatables->hide('jml');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function data_referensi_edit($id, $id_btb)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    0 AS NO,
                    ROW_NUMBER() OVER (ORDER BY a.id, d.id) AS i,
                    a.id,
                    d.id AS id_op_distributor,
                    a.i_supplier,
                    c.e_supplier_name,
                    d.i_document AS i_document_op,
                    to_char(d.d_document, 'dd-mm-yyyy') AS d_document_op,
                    a.i_document AS i_document_ref,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document_ref,
                    a.i_sj_supplier,
                    to_char(a.d_sj_supplier, 'dd-mm-yyyy') AS d_sj_supplier,
                    k.id_closing
                FROM tm_btb_distributor a
                INNER JOIN tm_btb_distributor aa ON aa.i_supplier = a.i_supplier AND aa.d_sj_supplier = a.d_sj_supplier 
                /* INNER JOIN tm_faktur_pembelian_barang_jadi_item ab ON ab.id_btb_distributor = aa.id AND ab.id_document = $id */
                INNER JOIN tm_btb_distributor_item b ON b.id_document = a.id
                INNER JOIN tr_supplier c ON c.i_supplier = a.i_supplier AND c.id_company = a.id_company
                INNER JOIN tm_opbb_distributor d ON d.id = b.id_op_distributor
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT
                        b.id_closing,
                        id_closing_transaction,
                        a.i_periode,
                        b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = 5 AND b.f_open_closing = 'f' ) k ON
                    (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
                LEFT JOIN (
                    SELECT
                        DISTINCT a.id_document,
                        a.id_btb_distributor
                    FROM tm_faktur_pembelian_barang_jadi_item a
                    INNER JOIN tm_faktur_pembelian_barang_jadi b ON b.id = a.id_document AND b.i_status NOT IN ('5', '9')
                    AND a.id_btb_distributor NOT IN (
                        SELECT id_btb_distributor 
                        FROM tm_faktur_pembelian_barang_jadi_item 
                        WHERE id_document = $id
                    )
                    ORDER BY 1 
                ) nn ON nn.id_btb_distributor = a.id
                WHERE
                    a.i_status = '6'
                    AND d.i_status = '6'
                    AND a.id_company = $this->id_company
                    AND nn.id_btb_distributor IS NULL
                    AND a.id NOT IN ($id_btb)
                GROUP BY 	1, 	3,	4,	5,	6,	7,	8,	9,	10,	11,	12,	13 
                )
                SELECT
                    "no", i, id, id_op_distributor, i_supplier, e_supplier_name, i_document_ref, d_document_ref, i_document_op, d_document_op,
                    i_sj_supplier, d_sj_supplier, id_closing, (SELECT count(i) AS jml FROM CTE) AS jml
                FROM CTE
        SQL;

        $datatables->query($sql);
        $datatables->add('action', function ($data) {
                $id = $data['id'];
                $jml = $data['jml'];
                $i = $data['i'];
                $i_supplier = $data['i_supplier'];
                $id_op_distributor = $data['id_op_distributor'];
                $i_document_ref = $data['i_document_ref'];
                $id_closing = $data['id_closing'];
                $data = '';

                $data .= "
                <label class=\"custom-control custom-checkbox\">
                <input type=\"checkbox\" id=\"chk" . $i ."\" name=\"chk" . $i . "\" class=\"chk custom-control-input\">
                <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                <input name=\"id" . $i . "\" value=\"" . $id . "\" type=\"hidden\">
                <input name=\"i_document_ref" . $i . "\" value=\"" . $i_document_ref . "\" type=\"hidden\">
                <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                <input name=\"id_op_distributor" . $i . "\" value=\"" . $id_op_distributor . "\" type=\"hidden\">
                <input name=\"i_supplier" . $i . "\" value=\"" . $i_supplier . "\" type=\"hidden\">";

                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('id_op_distributor');
        $datatables->hide('i');
        $datatables->hide('i_supplier');
        $datatables->hide('jml');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function awalnexttransfer($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and d_op BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and = "and d_pp BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and = "";
        }

        $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_pp
            WHERE
                i_status <> '5'
                $and
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')
                AND id_company = '" . $this->session->userdata('id_company') . "'
        ", FALSE);
        if ($this->session->userdata('i_departement') == '4' || $this->session->userdata('i_departement') == '1' || $this->session->userdata('i_departement') == '2') {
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
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";
            }
        }

        /** filter user cover */
        $where_bagian_cover = "AND ff.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH faktur_pembelian AS (
                SELECT distinct aa.id, bb.id_btb, b.id_op, a.i_bagian, a.i_sj_supplier, b.i_material
                from tm_notabtb aa
                inner join tm_notabtb_item bb on (aa.id = bb.id_nota) 
                inner join tm_btb a on (a.id = bb.id_btb)
                INNER JOIN tm_btb_item b ON (b.id_btb = a.id and b.i_material = bb.i_material)
                INNER JOIN tr_supplier c ON (c.i_supplier = a.i_supplier AND a.id_company = c.id_company)
                WHERE aa.i_status IN ('1','2','3','6') AND a.id_company = $this->id_company
                ORDER BY 1,2
            )
            SELECT DISTINCT 0 AS no, 
            string_agg(distinct concat(btb.i_btb, ' - ', btb.d_btb::text), ', ') as i_btb,
            aa.i_document as i_nota,
            aa.d_document as d_nota,
            string_agg(distinct concat(a.i_document, ' - ', a.d_document::text), ', ') as i_sj,
            s.i_supplier,
            d.name AS e_supplier_name,
            a.e_remark, 
            aa.id as id_nota,
            string_agg(distinct btb.id::text, ', ') as id_btb,
            a.id as id_sj,
            e.id as id_op,
            k.id_closing,
            '$i_menu' AS i_menu,
            '$folder' AS folder,
            '$dfrom' AS dfrom,
            '$dto' AS dto     
            FROM tm_nota_penjualan aa
            inner join tm_nota_penjualan_item aac on (aac.id_document = aa.id)
            inner JOIN tm_sj_item ac ON (ac.id = aac.id_document_reff)
            inner join tm_sj a on (a.id = ac.id_document)
            inner JOIN tr_product_base bs ON (bs.id = ac.id_product)
            inner JOIN tm_spb ab ON (ab.id = a.id_document_reff)
            inner JOIN tr_customer_transfer b ON (b.id_customer = a.id_customer AND b.id_company = a.id_company)
            inner JOIN tr_supplier s ON (s.id = b.id_customer_from::int)
            inner JOIN public.company d ON (d.id = a.id_company)
            inner JOIN tm_opbb e ON (e.i_op = ab.i_referensi AND s.i_supplier = e.i_supplier AND e.id_company = b.id_company_from)
            inner JOIN tm_opbb_item f ON (COALESCE(f.i_material_supplier, f.i_material) = bs.i_product_base AND f.id_op = e.id)
            inner JOIN tm_btb_item be ON e.id = be.id_op AND f.i_material = be.i_material
            inner join tm_btb btb on (be.id_btb = btb.id and btb.i_sj_supplier = a.i_document)
            inner JOIN tm_pp_item ee ON (ee.id_pp = f.id_pp AND f.i_material = ee.i_material AND be.i_material = ee.i_material)
            inner JOIN tm_pp ff ON (ff.id = ee.id_pp)
            inner JOIN tr_bagian g ON (g.i_bagian = ff.i_bagian AND ff.id_company = g.id_company)
            LEFT JOIN faktur_pembelian dd ON (dd.id_op = e.id and dd.id_btb = btb.id AND g.i_bagian = dd.i_bagian AND a.i_document = dd.i_sj_supplier)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(aa.d_document, 'yyyymm'))
            WHERE a.f_transfer = FALSE AND b.id_company_from = $this->id_company AND a.i_status = '6' and aa.i_status = '6' and ab.i_status = '6' and e.i_status = '6' and btb.i_status = '6' and ff.i_status = '6' AND a.d_document >= '2025-10-01' AND dd.id ISNULL AND aa.f_jasa = 'f'
            $where $where_bagian_cover
            group by 3,4,6,7,8,9,11,12,13
        ", FALSE);

        $datatables->edit('i_btb', function ($data) {
            $nama = str_replace(",", "<br>", $data['i_btb']);
            return "<span>$nama</span>";
        });

        $datatables->edit('i_sj', function ($data) {
            $nama = str_replace(",", "<br>", $data['i_sj']);
            return "<span>$nama</span>";
        });

        $datatables->add('action', function ($data) {
            $id_nota      = trim($data['id_nota']);
            $id_sj      = trim($data['id_sj']);
            $id_btb      = trim($data['id_btb']);
            $id_op = trim($data['id_op']);
            $i_supplier = trim($data['i_supplier']);
            $i_menu  = $data['i_menu'];
            $folder  = $data['folder'];
            $dfrom   = $data['dfrom'];
            $dto     = $data['dto'];
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/proses2transfer/".encrypt_url($id_btb)."/$i_supplier/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });
        $datatables->hide('id_nota');
        $datatables->hide('id_sj');
        $datatables->hide('id_btb');
        $datatables->hide('id_op');
        $datatables->hide('i_supplier');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_closing');

        return $datatables->generate();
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
        $sql = <<<SQL
            SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement
            FROM tr_bagian a
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' 
                AND username = '$this->username' AND a.id_company = '$this->id_company'
                AND a.i_type IN ('$this->I_TYPE_AP')
            ORDER BY 4, 3 ASC NULLS LAST
            SQL;
        
        return $this->db->query($sql);
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, $ibagian);
        }
        $kode = 'AP';
        $query = $this->db->query(
            "SELECT max(substring(i_document, 9, 6)) AS max
            FROM $this->table_header
            WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = $this->id_company
                AND i_bagian = '$ibagian'
                AND substring(i_document, 1, 2) = '$kode'
        ", false);

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_notabtb');
        return $this->db->get()->row()->id + 1;
    }

    public function cek_sup($i_supplier)
    {
        $this->db->select('*');
        $this->db->from('tr_supplier');
        $this->db->where('id_company', $this->id_company);
        $this->db->where('i_supplier', $i_supplier);
        return $this->db->get();
    }

    function get_item2($i_supplier, $id_btb)
    {
        $and = "AND c.id_btb IN (" . $id_btb . ")";

        $sql = <<<SQL
                SELECT
                    a.id,
                    a.i_document,
                    a.d_document,
                    a.i_supplier,
                    a.i_sj_supplier,
                    c.id_document AS id_btb,
                    c.id_op_distributor,
                    ca.i_document AS i_document_ref,
                    d.id AS id_product,
                    d.i_product_base,
                    d.e_product_basename,
                    da.e_color_name, db.e_size_name, 
                    coalesce(z.n_quantity, c.n_quantity) as n_quantity,
                    coalesce(z.v_price, cb.v_price) as v_price,
                    c.i_satuan_code,
                    f.e_satuan_name,
                    b.f_pkp,
                    f.e_satuan_name,
                    ca.i_type_pajak AS f_ppn,
                    CASE
                        WHEN b.f_pkp = TRUE THEN t.n_tax
                        ELSE 0
                    END AS n_ppn,
                    t.pengali,
                    t.pembagi,
                    coalesce(z.v_total, 0) as v_total, 
                    coalesce(z.n_diskon_1, 0) as n_diskon_1, 
                    coalesce(z.v_diskon_1, 0) as v_diskon_1, 
                    coalesce(z.n_diskon_2, 0) as n_diskon_2, 
                    coalesce(z.v_diskon_2, 0) as v_diskon_2, 
                    coalesce(z.n_diskon_3, 0) as n_diskon_3, 
                    coalesce(z.v_diskon_3, 0) as v_diskon_3, 
                    coalesce(z.v_total_diskon, 0) as v_total_diskon, 
                    coalesce(z.v_dpp, 0) as v_dpp, 
                    coalesce(z.v_dpp_lain, 0) as v_dpp_lain, 
                    coalesce(z.v_ppn, 0) as v_ppn, 
                    coalesce(z.v_netto, 0) as v_netto
                FROM tm_btb_distributor  a
                INNER JOIN tr_supplier b ON a.i_supplier = b.i_supplier AND a.id_company = b.id_company
                INNER JOIN tm_btb_distributor_item c ON c.id_document = a.id
                INNER JOIN tr_product_base d ON d.id = c.id_product 
                INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company
                LEFT JOIN tr_size db ON db.id = d.id_size
                INNER JOIN tm_opbb_distributor ca ON ca.id = c.id_op_distributor AND ca.i_status = '6'
                INNER JOIN tm_opbb_distributor_item cb ON cb.id_document = ca.id 
                    AND cb.id_product = c.id_product
                INNER JOIN tr_satuan f ON f.i_satuan_code = d.i_satuan_code AND f.id_company = d.id_company
                LEFT JOIN tr_tax_amount t ON t.d_start <= ca.d_document AND t.d_finish >= ca.d_document
                LEFT JOIN (
                    select a.id_btb_distributor, a.id_product, a.n_quantity, a.v_price, a.v_total,a.n_diskon_1,a.v_diskon_1,a.n_diskon_2,a.v_diskon_2,a.n_diskon_3,a.v_diskon_3,a.v_total_diskon,a.v_dpp,a.v_dpp_lain,a.v_ppn,a.v_netto from tm_faktur_pembelian_barang_jadi_item a
                    inner join tm_faktur_pembelian_barang_jadi b on b.id = a.id_document
                    inner join tr_supplier c on c.id = b.id_supplier
                    where c.i_supplier = '$i_supplier' and b.i_status IN ('1','2','3','6')
                    AND b.id_company = $this->id_company
                    AND a.id_btb_distributor IN ($id_btb)
                 ) z on z.id_btb_distributor = a.id and z.id_product = c.id_product
                WHERE a.i_supplier = '$i_supplier'
                    AND a.i_status = '6'
                    AND a.id_company = $this->id_company
                    AND a.id IN ($id_btb)
                ORDER BY c.id 
        SQL;

        return $this->db->query($sql);
    }

    function get_btbitem_transfer($isupplier, $idbtb)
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
                DISTINCT 
                a.i_supplier,
                b.e_supplier_name,
                b.f_pkp,
                b.n_diskon,
                op.n_top,
                b.n_supplier_toplength AS sup_top,
                aab.i_pajak AS i_pajak_nota,
                aab.d_pajak AS d_pajak_nota,
                aab.i_document AS i_nota,
                to_char(aab.d_document,'dd-mm-yyyy') AS d_nota,
                aab.n_customer_toplength,
                to_char(coalesce(cc.d_receive, aab.d_document) + interval '1 day' * aab.n_customer_toplength::numeric, 'dd-mm-yyyy') as d_jatuh_tempo,
                to_char(max(d_btb),'dd-mm-yyyy') AS d_btb,
                to_char(max(d_sj_supplier),'dd-mm-yyyy') AS d_sj_supplier
                /*(a.id) a.*,
                b.e_supplier_name,
                b.f_pkp,
                b.n_diskon,
                op.n_top,
                b.n_supplier_toplength AS sup_top*/
            FROM
                tm_btb a
            JOIN tm_btb_item btb ON
                a.id = btb.id_btb
            JOIN tm_opbb op ON
                btb.id_op = op.id
            JOIN tr_supplier b ON
                a.i_supplier = b.i_supplier
                AND a.id_company = b.id_company
            inner JOIN tr_customer_transfer bb ON (bb.id_customer_from::int = b.id AND bb.id_company_from = a.id_company)
            inner JOIN tm_spb ab ON (ab.i_referensi = op.i_op and bb.id_customer = ab.id_customer)
            inner join tm_sj cc ON (cc.id_document_reff = ab.id)
            inner join tm_sj_item cd on cd.id_document = cc.id
            inner join tm_nota_penjualan_item aac on (aac.id_document_reff = cd.id)
            inner join tm_nota_penjualan aab on (aab.id = aac.id_document)
            WHERE
                a.i_supplier = '$isupplier'
                AND a.i_status = '6'
                AND aab.i_status = '6'
                AND a.f_faktur_created = 'f'
                AND btb.n_quantity_sisa > 0
                AND a.id_company = '$idcompany'
                AND btb.id_btb IN (" . $idbtb . ")
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12"
        );
    }

    function get_item2_transfer($isupplier, $ibtb)
    {
        $idcompany = $this->session->userdata('id_company');
        // $where = '';
        // if($iop != 'IOP'){
        //   $where .= "AND c.id_op = '$iop'";
        // }
        // $and='';
        // if($ibtb != 'IBTB'){
        //   $and .= "AND c.id_btb = '$ibtb'";
        // }
        // if($isj != 'ISJ'){
        //   $where .= "and a.i_sj_supplier = '$isj'";
        // }

        $and = "AND c.id_btb IN (" . $ibtb . ")";

        $sql = <<<SQL
                SELECT 
                    a.id,
                    a.i_btb,
                    a.d_btb,
                    a.i_supplier,
                    a.i_sj_supplier,
                    c.id_btb,
                    c.id_op,
                    ca.i_op,
                    aab.id as id_nota,
                    aab.i_document i_nota,
                    c.i_material,
                    d.e_material_name,
                    c.n_quantity,
                    c.v_price,
                    c.i_satuan_code,
                    f.e_satuan_name,
                    b.f_pkp,
                    c.n_quantity_eks,
                    c.i_satuan_code_eks,
                    g.e_satuan_name as satuaneks,
                    ca.i_type_pajak as f_ppn,
                    c.id_pp ,
                    c.n_toleransi,
                    CASE 
                        WHEN b.f_pkp = TRUE THEN t.n_tax
                        ELSE 0
                    END AS n_ppn,
                    t.pengali, t.pembagi,
                    aac.n_diskon1,
                    aac.n_diskon2,
                    aac.n_diskon3,
                    aac.v_diskon1,
                    aac.v_diskon2,
                    aac.v_diskon3
                FROM tm_btb a 
                INNER JOIN tr_supplier b ON (a.i_supplier = b.i_supplier AND a.id_company = b.id_company)
                INNER JOIN tm_btb_item c ON (a.id = c.id_btb)
                INNER JOIN tr_material d ON (c.i_material = d.i_material AND a.id_company = d.id_company)
                INNER JOIN tm_opbb ca ON (c.id_op = ca.id and ca.i_status = '6' and i_status_harga = '6')
                INNER JOIN tm_opbb_item cb ON (cb.id_op = ca.id and cb.i_material = d.i_material)
                INNER JOIN tr_satuan f ON (c.i_satuan_code = f.i_satuan_code AND c.id_company = f.id_company)
                INNER JOIN tr_satuan g ON (c.i_satuan_code_eks = g.i_satuan_code AND a.id_company = g.id_company)
                inner JOIN tr_customer_transfer bb ON (bb.id_customer_from::int = b.id AND bb.id_company_from = a.id_company)
                inner JOIN tm_spb ab ON (ab.i_referensi = ca.i_op and bb.id_customer = ab.id_customer)
                inner join tm_sj cc ON (cc.id_document_reff = ab.id)
                inner join tm_sj_item cd on cd.id_document = cc.id
                inner JOIN tr_product_base bs ON (bs.id = cd.id_product)
                inner join tm_nota_penjualan_item aac on (aac.id_document_reff = cd.id AND COALESCE(cb.i_material_supplier, cb.i_material) = bs.i_product_base)
                inner join tm_nota_penjualan aab on (aab.id = aac.id_document)
                LEFT JOIN tr_tax_amount t ON t.d_start <= ca.d_op AND t.d_finish >= ca.d_op
                WHERE a.i_supplier = '$isupplier' 
                AND a.i_status = '6' 
                and aab.i_status = '6'
                AND c.f_btb_faktur = 'f'
                AND a.id_company = '$idcompany' $and
                ORDER BY d.e_material_name ASC
        SQL;

        return $this->db->query($sql);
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

    function get_data_header($id)
    {
        $sql = <<<SQL
                SELECT
                    a.id, a.i_bagian, a.i_document, a.d_document, a.id_supplier, a.i_nota_supplier, a.d_nota_supplier, a.i_pajak, a.d_pajak,
                    a.d_jatuh_tempo, a.n_top, a.e_remark, a.i_status,
                    a.v_total, a.v_diskon, a.v_dpp, a.v_dpp_lain, a.v_ppn, 
                    a.v_netto, a.v_sisa, a.n_ppn_op,
                    b.i_supplier,
                    b.e_supplier_name,
                    b.f_pkp,
                    string_agg(DISTINCT  ab.i_document, ', ') i_document_ref, 
                    (
                        SELECT  jsonb_agg(json_build_object('id', id, 'name', i_document))
                        FROM (
                            SELECT DISTINCT a.id, a.i_document
                            FROM tm_btb_distributor a
                            INNER JOIN tm_faktur_pembelian_barang_jadi_item b ON b.id_btb_distributor = a.id
                            WHERE b.id_document = $id
                    ) a) AS data_json
                FROM $this->table_header a
                INNER JOIN $this->table_item aa ON aa.id_document = a.id
                INNER JOIN tm_btb_distributor ab ON ab.id = aa.id_btb_distributor 
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                WHERE a.id = $id
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24
        SQL;
        
        return $this->db->query($sql);

    }

    function get_data_ref($i_supplier, $id_btb)
    {
        $sql = <<<SQL
            SELECT
                DISTINCT a.i_supplier,
                d.e_supplier_name,
                d.f_pkp,
                cc.n_diskon_1, cc.v_diskon_1,
                cc.n_diskon_2, cc.v_diskon_2,
                cc.n_diskon_3, cc.v_diskon_3,
                c.n_top,
                d.n_supplier_toplength AS n_supplier_toplength,
                d.id AS id_supplier,
                to_char(max(a.d_document), 'dd-mm-yyyy') AS d_document,
                to_char(max(d_sj_supplier), 'dd-mm-yyyy') AS d_sj_supplier,
                string_agg(DISTINCT a.i_document, ', ') AS i_document_ref,
                (
                    SELECT jsonb_agg(json_build_object('id', a.id, 'name', a.i_document))
                    FROM tm_btb_distributor a WHERE a.id IN ($id_btb)
                ) AS data_json
            FROM tm_btb_distributor a
            INNER JOIN tm_btb_distributor_item b ON b.id_document = a.id
            INNER JOIN tm_opbb_distributor c ON c.id = b.id_op_distributor
            INNER JOIN tm_opbb_distributor_item cc ON cc.id_document = c.id AND cc.id_product = b.id_product
            INNER JOIN tr_supplier d ON d.i_supplier = a.i_supplier AND d.id_company = a.id_company
            WHERE a.i_supplier = '$i_supplier'
                AND a.i_status = '6' AND a.id_company = $this->id_company
                AND a.id IN ($id_btb)
            GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12                
        SQL;
        
        return $this->db->query($sql);
    }

    function get_date($id)
    {
        return $this->db->query(
            "SELECT to_char(max(d_btb),'dd-mm-yyyy') as d_btb FROM tm_btb WHERE id IN (SELECT id_btb FROM tm_notabtb_item WHERE id_nota = '$id' )"
        );
    }

    public function get_data_item($id)
    {
        $sql = <<<SQL
            SELECT a.*,
                e.i_document AS i_document_btb,
                e.d_document AS d_document_btb,
                b.i_product_base, b.e_product_basename, c.e_color_name, d.e_size_name,
                f.e_satuan_name
            FROM $this->table_item a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color c on c.i_color = b.i_color AND c.id_company = b.id_company
            INNER JOIN tr_size d ON d.id = b.id_size
            INNER JOIN tm_btb_distributor e ON e.id = a.id_btb_distributor
            INNER JOIN tr_satuan f ON f.i_satuan_code = b.i_satuan_code AND f.id_company = b.id_company
            WHERE a.id_document IN ($id)
            ORDER BY a.id ASC
        SQL;
        
        return $this->db->query($sql);
    }

    public function insert_header( 
        $id_company, $i_bagian, $i_document, $d_document, $i_nota_supplier, $i_pajak, $d_pajak, $d_jatuh_tempo, $id_supplier, $n_top, $e_remark,
        $v_total, $v_diskon, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto,
        $n_ppn_op=0, $d_nota_supplier
    ) {
        $data = [
            'id_company' => $id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_nota_supplier' => $i_nota_supplier,
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'd_jatuh_tempo' => $d_jatuh_tempo,
            'id_supplier' => $id_supplier,
            'n_top' => $n_top,
            'e_remark' => $e_remark,
            'v_total' => $v_total,
            'v_diskon' => $v_diskon,
            'v_dpp' => $v_dpp,
            'v_dpp_lain' => $v_dpp_lain,
            'v_ppn' => $v_ppn,
            'v_netto' => $v_netto,
            'v_sisa' => $v_netto,
            'n_ppn_op' => $n_ppn_op,
            'd_nota_supplier' => $d_nota_supplier
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header( 
        $id,
        $id_company, $i_bagian, $i_document, $d_document, $i_nota_supplier, $i_pajak, $d_pajak, $d_jatuh_tempo, $id_supplier, $n_top, $e_remark,
        $v_total, $v_diskon, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto,
        $n_ppn_op=0, $d_nota_supplier
    ) {
        $data = [
            'id_company' => $id_company,
            'i_bagian' => $i_bagian,
            // 'i_document' => $i_document,
            'd_document' => $d_document,
            'i_nota_supplier' => $i_nota_supplier,
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'd_jatuh_tempo' => $d_jatuh_tempo,
            'id_supplier' => $id_supplier,
            'n_top' => $n_top,
            'e_remark' => $e_remark,
            'v_total' => $v_total,
            'v_diskon' => $v_diskon,
            'v_dpp' => $v_dpp,
            'v_dpp_lain' => $v_dpp_lain,
            'v_ppn' => $v_ppn,
            'v_netto' => $v_netto,
            'v_sisa' => $v_netto,
            'n_ppn_op' => $n_ppn_op,
            'd_update' => 'now()',
            'd_nota_supplier' => $d_nota_supplier,
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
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
        if ($istatus == '3' || $istatus == '6') {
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_btb');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function check_update_harga_material_supplier($id)
    {
        //get all product price in document
        $sql = <<<SQL
            SELECT b.i_supplier, b.id_company, a.i_material, a.v_price_manual, c.i_satuan_code
            FROM tm_notabtb_item a
            INNER JOIN tm_notabtb b ON b.id = a.id_nota
            INNER JOIN (
                SELECT a.id, b.i_material, i_satuan_code
                FROM tm_btb a
                INNER JOIN tm_btb_item b ON b.id_btb = a.id
            ) c ON c.id = a.id_btb AND c.i_material = a.i_material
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
                if ($query->num_rows() <= 0) {
                    // insert new
                    $sql = <<<SQL
                        INSERT INTO produksi.tr_supplier_materialprice (
                            i_supplier, i_material, v_price, i_satuan_konversi, v_harga_konversi, n_order, d_berlaku, f_ppn, f_status, id_company, i_status, i_approve_urutan, i_material_supplier
                        )
                        VALUES(
                            '$row->i_supplier', '$row->i_material', $row->v_price_manual, '$row->i_satuan_code', $row->v_price_manual, 0, now()::date, 'f', 't', $row->id_company, '6', '2', ''
                        )
                    SQL;
                    $this->db->query($sql);
                    continue;
                }
                
                $return_id = $query->row()->id;
                // insert update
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

    public function insert_detail(    
        $id_document,    
        $id_btb, $id_op_distributor=null, $f_pkp, $id_product, $n_quantity, 
        $v_price, $v_price_manual, $v_total, $n_diskon_1, $v_diskon_1, $n_diskon_2, $v_diskon_2, $n_diskon_3, $v_diskon_3, $v_total_diskon, $v_dpp, $v_dpp_lain, $v_ppn, $v_netto
    )
    {
        $data = [
            'id_document' => $id_document,
            'id_btb_distributor' => $id_btb,
            'f_pkp' => $f_pkp,
            'id_product' => $id_product,
            'n_quantity' => $n_quantity,
            'v_price' => $v_price,
            'v_price_manual' => $v_price_manual,
            'v_total' => $v_total,
            'n_diskon_1' => $n_diskon_1,
            'v_diskon_1' => $v_diskon_1,
            'n_diskon_2' => $n_diskon_2,
            'v_diskon_2' => $v_diskon_2,
            'n_diskon_3' => $n_diskon_3,
            'v_diskon_3' => $v_diskon_3,
            'v_total_diskon' => $v_total_diskon,
            'v_dpp' => $v_dpp,
            'v_dpp_lain' => $v_dpp_lain,
            'v_ppn' => $v_ppn,
            'v_netto' => $v_netto,
        ];

        $this->db->insert($this->table_item, $data);
    }

    public function update($id, $i_bagian, $inota, $datenota, $ipajak, $isupplier, $vtotal, $vsisa, $datereceivefaktur, $datepajak, $vdiskonx, $eremark, $datejatuhtempo, $ifaktur, $vtotaldis, $vdiskontotal, $vdiskonsup, $vdiskon, $vtotaldpp, $vtotalppn, $vtotalbruto, $vtotalnet, $v_pembulatan, $d_faktur_supplier)
    {
        //$dupdate = date("Y-m-d H:i:s");
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'i_nota'            => $inota,
            'i_bagian' => $i_bagian,
            'd_nota'            => $datenota,
            'i_pajak'           => $ipajak,
            'i_supplier'        => $isupplier,
            //'f_pkp'           => $fpkp,
            //'i_payment_type'  => $ipaymenttype, 
            'v_dpp'             => $vtotaldpp,
            'v_ppn'             => $vtotalppn,
            'v_total'           => $vtotalnet,
            'v_sisa'            => $vtotalnet,
            'd_pajak'           => $datepajak,
            'd_terima_faktur'   => $datereceivefaktur,
            'd_jatuh_tempo'     => $datejatuhtempo,
            'e_remark'          => $eremark,
            'd_update'          => current_datetime(),
            'i_faktur_supplier' => $ifaktur,
            'd_faktur_supplier' => $d_faktur_supplier,
            /* 'v_sub_diskon'      => $vdiskon,
            'v_diskon_lain'     => $vdiskonsup,
            'v_total_diskon'    => $vdiskontotal, */
            'v_sub_diskon'      => $vdiskon,
            'v_diskon_lain'     => $vdiskonsup,
            'v_total_diskon'    => $vdiskontotal,
            'v_total_bruto'     => $vtotalbruto,
            'v_total_net'       => $vtotalnet,
            'v_pembulatan'      => $v_pembulatan,
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_notabtb', $data);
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

    public function get_ppn_op($id_btb)
    {
        // return $this->db->query("SELECT max(n_ppn) AS ppn_op FROM tm_opbb_item WHERE id_op IN (SELECT id_op FROM tm_btb_item WHERE id_btb IN ($idbtb));");
        $sql = <<<SQL
            WITH CTE AS (
                SELECT max(d_document) AS d_document
                FROM tm_opbb_distributor_item a
                INNER JOIN tm_opbb_distributor b ON b.id = a.id_document
                WHERE id_document IN (
                    SELECT DISTINCT id_op_distributor FROM tm_btb_distributor_item WHERE id_document IN ($id_btb)
                )
                LIMIT 1
            )
            SELECT a.*
            FROM public.tr_tax_amount a
            WHERE (SELECT d_document FROM CTE)
                BETWEEN d_start AND d_finish 
        SQL;
        
        return $this->db->query($sql);            
    }

    public function get_ppn_op_edit($idnota)
    {
        return $this->db->query("SELECT max(n_ppn) AS ppn_op FROM tm_opbb_item WHERE id_op IN (SELECT id_op FROM tm_notabtb_item WHERE id_nota = '$idnota');");
    }

    public function update_pajak($id, $ipajak, $dpajak)
    {
        $data = array(
            'i_pajak' => $ipajak,
            'd_pajak' => $dpajak,
        );
        
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function update_harga_manual($id_item, $v_harga_manual, $f_toleransi, $v_dpp, $v_ppn, $v_total, $n_diskon=0, $v_diskon=0)
    {        
        $v_harga_manual = str_replace(",", "", $v_harga_manual);
        $n_diskon = ($n_diskon =='') ? 0 : $n_diskon ;

        $data = [
            'v_price_manual' => $v_harga_manual,
            'f_toleransi' => $f_toleransi,
            'v_dpp' => $v_dpp,
            'v_ppn' => $v_ppn,
            'v_total' => $v_total,
            'n_diskon' => $n_diskon,
            'v_total_diskon' => $v_diskon,
        ];

        $this->db->where('id', $id_item);
        $this->db->update('tm_notabtb_item', $data);
    }

    public function get_list_harga($id_company, $i_supplier, $i_material, $i_satuan)
    {
        $sql = <<<SQL
                SELECT DISTINCT v_price
                FROM tr_supplier_materialprice WHERE id_company = $id_company
                AND i_supplier = '$i_supplier' AND i_material = '$i_material' AND i_satuan_konversi = '$i_satuan'
        SQL;
        return $this->db->query($sql);
    }

    public function update_harga_item_btb_opbb($id)
    {        
        /** update v_price */
        $sql = <<<SQL
            UPDATE tm_notabtb_item SET v_price=v_price_manual WHERE id_nota=$id
        SQL;

        /** update btb_item */
        $sql = <<<SQL
            UPDATE tm_btb_item a 
            SET v_price=v_price_manual
            FROM tm_notabtb_item x
            WHERE x.id_btb = a.id_btb AND x.i_material = a.i_material
                AND x.id_nota = $id
        SQL;
        $this->db->query($sql);

        /** update opbb_item */
        $sql = <<<SQL
            UPDATE tm_opbb_item a
            SET v_price = v_price_manual, 
                v_price_ppn = CASE 
                                WHEN n_ppn > 0 THEN 
                                    v_price_manual + ((v_price_manual * n_ppn) / 100) 
                                ELSE v_price_manual
                            END 
            FROM tm_notabtb_item x
            WHERE x.id_op = a.id_op AND x.i_material = a.i_material
                AND x.id_nota = $id
        SQL;
        $this->db->query($sql);

    }

    public function update_harga_item_opbb($id_op, $i_material, $v_price=0, $v_price_ppn=0)
    {
        /** update v_price */

        $sql = <<<SQL
            UPDATE tm_opbb_item SET v_price=$v_price, v_price_ppn=$v_price_ppn
            WHERE id_op = $id_op AND i_material='$i_material'
        SQL;        
        $this->db->query($sql);
    }

    public function delete_item($id)
    {
        $sql = <<<SQL
            DELETE FROM $this->table_item WHERE id_document = $id
        SQL;
        
        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */