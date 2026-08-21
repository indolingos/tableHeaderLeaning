<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    function data($i_menu, $folder, $dfrom, $dto, $search_product = '')
    {
        $idcompany  = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND a.d_faktur_supplier BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT no, id, i_nota, d_nota, d_faktur_supplier, i_faktur_supplier, d_terima_faktur, i_supplier, e_supplier_name , i_sj_supplier, i_pajak, v_total, e_remark,
            i_status, id_company, e_status_name, v_sisa, label_color, i_level, e_level_name, i_menu, folder, dfrom, dto, id_closing
            from (
              SELECT distinct
                  0 AS NO,
                  a.id,
                  a.i_nota,
                  to_char(a.d_nota, 'dd-mm-yyyy') as d_nota,
                  to_char(a.d_faktur_supplier, 'dd-mm-yyyy') as d_faktur_supplier,
                  to_char(a.d_terima_faktur, 'dd-mm-yyyy') as d_terima_faktur,
                  a.i_supplier,
                  a.e_supplier_name,
                  (SELECT string_agg(distinct bt.i_sj_supplier, ', ') FROM tm_notabtb nb INNER JOIN tm_notabtb_item nbi ON (nb.id = nbi.id_nota) INNER JOIN tm_btb bt ON (bt.id = nbi.id_btb) WHERE nb.id = a.id GROUP BY nb.id) as i_sj_supplier,
                  a.i_pajak,
                  a.i_faktur_supplier,
                  a.v_total,
                  a.v_sisa,
                  a.e_remark,
                  a.i_status,
                  a.id_company,
                  e_status_name,
                  d.label_color,
                  f.i_level,
  			      l.e_level_name,
                  k.id_closing,
                  '$i_menu' AS i_menu,
                  '$folder' AS folder,
                  '$dfrom' AS dfrom,
                  '$dto' AS dto
              FROM
                  tm_notabtb a
                  JOIN
                  tr_supplier b
                  ON (a.i_supplier = b.i_supplier AND a.id_company = b.id_company)
                  JOIN
                  tm_notabtb_item c
                  ON (a.id = c.id_nota )
                  JOIN
                  tr_status_document d
                  ON (a.i_status = d.i_status)
                  JOIN tr_departement_cover e
                  ON (e.i_bagian = a.i_bagian AND a.id_company = e.id_company)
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
                    WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
                  ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_faktur_supplier, 'yyyymm'))
                  WHERE
                  a.i_status <> '5'
                  AND
                  a.id_company = '$idcompany'
                  AND
                  e.i_departement = '$this->i_departement'
                  AND
                  e.i_level = '$this->i_level'
                  AND
                  username = '$this->username'
                  AND c.i_material ILIKE '%$search_product%'
                  $where
            ) as x
            order by case i_status when '2' then 1 else 2 end, d_nota asc
                ",
            false
        );

        $datatables->edit('v_total', function ($data) {
            $total = formatRoundOrInt($data['v_total'], 2);
            $html = <<<HTML
                <div class="text-right">$total</div>
            HTML;
            return $html;
        });

        $datatables->edit('i_sj_supplier', function ($data) {
            $full = $data['i_sj_supplier'];
            $max  = 16;

            if (strlen($full) <= $max) {
                return $full;
            }

            $short = substr($full, 0, $max) . '...';

            return '
                <span class="text-short">' . $short . '</span>
                <span class="text-full d-none">' . $full . '</span>
                <a href="javascript:void(0)" class="btn-toggle text-primary"><b><i class="fa-2x fa fa-eye"></i></b></a>
            ';
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_sisa', function ($data) {
            if ($data['i_status'] == '6') {
                if ((float) $data['v_sisa'] > 0) {
                    return '<span class="label label-primary label-rouded">Nunggu Bayar</span>';
                }
                return '<span class="label label-success label-rouded">Lunas</span>';
            }
            return '-';
        });

        $datatables->add(
            'action',
            function ($data) use ($search_product) {
                $id      = trim($data['id']);
                $i_menu  = $data['i_menu'];
                $i_status = $data['i_status'];
                $i_level = $data['i_level'];
                $isupplier = $data['i_supplier'];
                $folder  = $data['folder'];
                $dfrom   = $data['dfrom'];
                $dto     = $data['dto'];
                $id_closing     = $data['id_closing'];
                $data    = '';

                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;";
                }
                if ($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 3)) {
                        if ($i_status == '6' || $i_status == '11' || $i_status == '12' || $i_status == '13') {
                            $data .= "<a href=\"#\" title='Edit No Pajak' onclick='show(\"$folder/cform/editpajak/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 7) && $i_status == '2') {
                        if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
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
        $datatables->hide('i_supplier');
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
        $datatables->hide('i_nota');
        $datatables->hide('d_nota');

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
                    ROW_NUMBER() OVER (ORDER BY a.id, btb.id) AS i,
                    a.id,
                    btb.id as btb,
                    a.i_supplier,
                    b.e_supplier_name,
                    a.i_op,
                    to_char(a.d_op, 'dd-mm-yyyy') as d_op,
                    btb.i_btb,
                    to_char(btb.d_btb, 'dd-mm-yyyy') as d_btb,
                    btb.i_sj_supplier,
                    to_char(btb.d_sj_supplier, 'dd-mm-yyyy') as d_sj_sup,
                    k.id_closing
                FROM tm_opbb a
                JOIN tm_opbb_item op ON a.id = op.id_op
                JOIN tr_supplier b ON a.i_supplier = b.i_supplier and a.id_company = b.id_company
                JOIN tm_btb_item be ON a.id = be.id_op
                join tm_btb btb on (be.id_btb = btb.id)
                LEFT JOIN public.tm_menu gg ON
                  (gg.i_menu = '$this->i_menu')
                  LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
                  ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_op, 'yyyymm'))
                WHERE
                    a.i_status = '6' and btb.i_status = '6'
                AND op.f_op_faktur = 'f'
                AND be.f_btb_faktur = 'f'
                AND a.id_company = '$idcompany'
                group by btb.id, a.id, a.i_supplier, b.e_supplier_name, a.i_op, a.d_op, btb.i_btb, btb.d_btb, btb.i_sj_supplier, k.id_closing
                ORDER BY a.i_supplier, a.d_op, btb.d_btb DESC
            )
            select no, i, id, btb, i_supplier, e_supplier_name, i_op, d_op, i_btb, d_btb,  i_sj_supplier, d_sj_sup, id_closing, ( SELECT count(i) AS jml FROM CTE) AS jml
            FROM CTE"
        );

        $datatables->add(
            'action',
            function ($data) {
                $id = $data['id'];
                $jml      = $data['jml'];
                $i = $data['i'];
                $isupplier = $data['i_supplier'];
                $btb = $data['btb'];
                $id_closing = $data['id_closing'];
                $data = '';
                // if($id_closing == null) {
                $data .= "
                    <label class=\"custom-control custom-checkbox\">
                    <input type=\"checkbox\" id=\"chk\" name=\"chk" . $i . "\" class=\"custom-control-input\">
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                    <input name=\"id" . $i . "\" value=\"" . $id . "\" type=\"hidden\">
                    <input name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                    <input name=\"btb" . $i . "\" value=\"" . $btb . "\" type=\"hidden\">
                    <input name=\"isupplier" . $i . "\" value=\"" . $isupplier . "\" type=\"hidden\">";
                //$data .= "<a href=\"#\" title='Edit' onclick='callswal(\"$id\",\"$isupplier\",\"$iop\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;";
                // }

                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('btb');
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
        ",
            FALSE
        );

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
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/proses2transfer/" . encrypt_url($id_btb) . "/$i_supplier/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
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
        // $cek = $this->db->query(
        //     "
        //     SELECT
        //         substring(i_nota, 1, 2) AS kode
        //     FROM tm_notabtb
        //     WHERE i_status <> '5'
        //     AND id_company = '" . $this->session->userdata("id_company") . "' and i_bagian = '$ibagian'
        //     ORDER BY id DESC"
        // );
        // if ($cek->num_rows() > 0) {
        //     $kode = $cek->row()->kode;
        // } else {
        // }
        $kode = 'FP';
        $query = $this->db->query(
            "
            SELECT
                max(substring(i_nota, 9, 6)) AS max
            FROM
                tm_notabtb
            WHERE to_char (d_nota, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND id_company = '" . $this->session->userdata("id_company") . "'
            AND i_bagian = '$ibagian'
            AND substring(i_nota, 1, 2) = '$kode'
        ",
            false
        );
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

    public function cek_sup($isupplier)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_supplier');
        $this->db->where('id_company', $idcompany);
        $this->db->where('i_supplier', $isupplier);
        return $this->db->get();
    }

    function get_btbitem($isupplier, $idbtb)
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
            WHERE
                a.i_supplier = '$isupplier'
                AND a.i_status = '6'
                AND a.f_faktur_created = 'f'
                AND btb.n_quantity_sisa > 0
                AND a.id_company = '$idcompany'
                AND btb.id_btb IN (" . $idbtb . ")
            GROUP BY 1,2,3,4,5,6"
        );
    }

    function get_item2($isupplier, $ibtb)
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
                    t.pengali, t.pembagi
                FROM tm_btb a
                INNER JOIN tr_supplier b ON (a.i_supplier = b.i_supplier AND a.id_company = b.id_company)
                INNER JOIN tm_btb_item c ON (a.id = c.id_btb)
                INNER JOIN tr_material d ON (c.i_material = d.i_material AND a.id_company = d.id_company)
                INNER JOIN tm_opbb ca ON (c.id_op = ca.id and ca.i_status = '6' and i_status_harga = '6')
                INNER JOIN tr_satuan f ON (c.i_satuan_code = f.i_satuan_code AND c.id_company = f.id_company)
                INNER JOIN tr_satuan g ON (c.i_satuan_code_eks = g.i_satuan_code AND a.id_company = g.id_company)
                LEFT JOIN tr_tax_amount t ON t.d_start <= ca.d_op AND t.d_finish >= ca.d_op
                WHERE a.i_supplier = '$isupplier'
                AND a.i_status = '6'
                AND c.f_btb_faktur = 'f'
                AND a.id_company = '$idcompany' $and
                ORDER BY d.e_material_name ASC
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

    function cek_data($id)
    {
        // $idcompany = $this->session->userdata('id_company');
        // $this->db->select("a.*, b.e_supplier_name, b.f_pkp, b.n_supplier_toplength as sup_top, b.n_diskon");
        // $this->db->from("tm_notabtb a");
        // $this->db->join("tr_supplier b", "a.i_supplier = b.i_supplier and a.id_company = b.id_company");
        // $this->db->where("a.id_company", $idcompany);
        // $this->db->where("a.id", $id);
        // return $this->db->get();

        $sql = <<<SQL
            SELECT DISTINCT a.*, b.e_supplier_name, b.f_pkp, b.n_supplier_toplength as sup_top, b.n_diskon, d.d_sj_supplier
            FROM tm_notabtb a
            INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company
            INNER JOIN tm_notabtb_item c ON c.id_nota = a.id
            INNER JOIN tm_btb d ON d.id = c.id_btb
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    function get_date($id)
    {
        return $this->db->query(
            "SELECT to_char(max(d_btb),'dd-mm-yyyy') as d_btb FROM tm_btb WHERE id IN (SELECT id_btb FROM tm_notabtb_item WHERE id_nota = '$id' )"
        );
    }

    function get_item($inota, $isupplier)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select(
            "(select a.i_sj from duta_prod.tm_notabtb_item a, duta_prod.tm_notabtb b where a.i_nota=b.i_nota and b.i_nota='$inota' and b.f_nota_cancel='f' and a.i_sj=x.i_sj) as sjnota,
                x.*
            from
            (select a.*, b.e_supplier_name, b.i_jenis_pembelian, c.i_material, d.e_material_name, c.n_qty, c.v_unit_price, d.i_satuan_code, e.e_satuan, f.v_price
            from duta_prod.tr_supplier b, duta_prod.tm_sj_pembelian a
            join duta_prod.tm_sj_pembelian_detail c on c.i_sj=a.i_sj
            join duta_prod.tr_material d on c.i_material=d.i_material
            join duta_prod.tr_satuan e on e.i_satuan_code = d.i_satuan_code
            join duta_prod.tr_supplier_materialprice f on d.i_material = f.i_material
            where a.i_supplier=b.i_supplier and a.f_sj_cancel='f' and a.i_supplier='$isupplier'
            and a.i_makloon_type='0'
            order by a.i_sj ) as x",
            false
        );
        $data = $this->db->get();
        return $data;
    }

    function get_itemm($inota, $isupplier)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->select(
            "DISTINCT
                    b.*,
                    a.i_supplier,
                    b.v_pembulatan as v_pembulatan_item,
                    c.f_pkp,
                    e.e_material_name,
                    e.i_satuan_code,
                    h.e_satuan_name,
                    b.n_quantity_btb AS n_quantity_eks /*f.n_quantity_eks*/,
                    f.i_satuan_code_eks,
                    h.e_satuan_name as satuaneks,
                    d.i_btb,
                    ca.i_type_pajak as f_ppn,
                    CASE
                        WHEN b.f_pkp = TRUE THEN t.n_tax
                        ELSE 0
                    END AS n_ppn,
                    t.pengali, t.pembagi
                FROM
                    tm_notabtb a
                    INNER JOIN tm_notabtb_item b on a.id = b.id_nota
                    LEFT JOIN tr_supplier c on a.i_supplier = c.i_supplier and a.id_company = c.id_company
                    LEFT JOIN tm_btb d on b.id_btb = d.id
                    LEFT JOIN tm_btb_item f
                        on ((b.id_btb = f.id_btb and f.i_material=b.i_material and a.id_company = f.id_company) and (b.id_pp = f.id_pp or b.id_pp isnull))
                    LEFT JOIN
                        tr_material e
                        on b.i_material = e.i_material and a.id_company = e.id_company
                    LEFT JOIN
                        tr_satuan g
                        on g.i_satuan_code = e.i_satuan_code and a.id_company = g.id_company
                    LEFT JOIN
                        tr_satuan h
                        on h.i_satuan_code = f.i_satuan_code_eks and a.id_company = h.id_company
                    LEFT JOIN
                        tm_opbb ca
                        on (f.id_op = ca.id and f.id_company = ca.id_company)
                    LEFT JOIN public.tr_tax_amount t ON t.d_start <= ca.d_op AND t.d_finish >= ca.d_op
                WHERE
                    a.id = '$inota'
                    /* and a.i_supplier = '$isupplier' */
                    and a.id_company = '$idcompany'
                ORDER BY e.e_material_name ASC",
            false
        );
        return $this->db->get();
    }

    public function insert(
        $id,
        $inota,
        $datenota,
        $ipajak,
        $datepajak,
        $isupplier,
        $datereceivefaktur,
        $vdiskonx,
        $vtotaldpp,
        $vtotalppn,
        $vtotal,
        $eremark,
        $datefsupp,
        $vtotaldis,
        $vtotalbruto,
        $vtotalnet,
        $ibagian,
        $ntop,
        $isuppliername,
        $vsisa,
        $datejatuhtempo,
        $ifaktur,
        $vdiskontotal = 0,
        $vdiskonsup = 0,
        $vdiskon = 0,
        $v_pembulatan = 0
    ) {
        // $dentry = date("Y-m-d H:i:s");
        $idcompany  = $this->session->userdata('id_company');

        if ($datefsupp == null || $datefsupp == '') {
            $datefsupp = $datenota;
        }


        $data = array(
            'id'                => $id,
            'i_nota'            => $inota,
            'd_nota'            => $datenota,
            'i_bagian'          => $ibagian,
            'i_pajak'           => $ipajak,
            'd_pajak'           => $datepajak,
            'i_supplier'        => $isupplier,
            'e_supplier_name'   => $isuppliername,
            'd_terima_faktur'   => $datereceivefaktur,
            //'i_payment_type'    => $ipaymenttype,
            'v_dpp'             => $vtotaldpp,
            'v_ppn'             => $vtotalppn,
            'v_total'           => $vtotalnet,
            'v_sisa'            => $vtotalnet,
            'e_remark'          => $eremark,
            'i_status'          => '1',
            'd_faktur_supplier' => $datefsupp,
            'v_sub_diskon'      => $vdiskon,
            'v_diskon_lain'     => $vdiskonsup,
            'v_total_diskon'    => $vdiskontotal,
            'v_total_bruto'     => $vtotalbruto,
            'v_total_net'       => $vtotalnet,
            'v_pembulatan'      => $v_pembulatan,
            'n_top'             => $ntop,
            'd_jatuh_tempo'     => $datejatuhtempo,
            'id_company'        => $idcompany,
            'd_entry'           => current_datetime(),
            'i_faktur_supplier' => $ifaktur,
        );
        //v_diskon_lain numeric(10,0),

        $this->db->insert('tm_notabtb', $data);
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
                WITH a AS (SELECT id_op, id_btb, i_material FROM tm_notabtb_item WHERE id_nota = '$id')
                UPDATE tm_opbb_item SET f_op_faktur = 'f' WHERE id_op IN (SELECT id_op FROM a) AND i_material IN (SELECT i_material FROM a);
                WITH a AS (SELECT id_op, id_btb, i_material FROM tm_notabtb_item WHERE id_nota = '$id')
                UPDATE tm_btb_item SET f_btb_faktur = 'f' WHERE id_btb IN (SELECT id_btb FROM a) AND i_material IN (SELECT i_material FROM a);
                update tm_notabtb set i_status = '$istatus' where id = $id;
            ");
        } else {
            if ($istatus == '3' || $istatus == '6') {
                $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_notabtb a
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
                        $query = $this->db->query("SELECT
                            DISTINCT jenis_pembelian, a.id
                        FROM
                            tm_opbb a
                        INNER JOIN tm_notabtb_item b ON
                            (b.id_op = a.id
                            AND a.id_company = b.id_company)
                        WHERE
                            b.id_nota = '$id'
                    ", FALSE)->row();
                        $jenis = $query->jenis_pembelian;
                        $id_op = $query->id;
                        if ($jenis == 'cash') {
                            $data = array(
                                'i_status'  => $istatus,
                                'i_status'       => '6',
                                'v_sisa'         => '0',
                                'f_status_lunas' => 't',
                                'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                                'e_approve' => $this->username,
                                'd_approve' => date('Y-m-d'),
                            );
                        } else {
                            $data = array(
                                'i_status'  => $istatus,
                                'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                                'e_approve' => $this->username,
                                'd_approve' => date('Y-m-d'),
                            );
                        }
                        //$this->db->query("UPDATE tm_opbb SET f_op_faktur = 't' WHERE id = '$id_op'");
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
            $this->db->update('tm_notabtb', $data);

            // last status = nunggu bayar
            if (@$data['i_status'] == '6') {
                /** dikomen per 20250716 - update select harga faktur dan harga OP */
                // $this->check_update_harga_material_supplier($id);

                /** yg menjadi acuan adalah harga faktur/vprice_manual, jika vprice_manual tidak sama maka
                 * update harga di btb_item dan opbb_item
                 */

                /** komen 20260421, mau dibahas lebih lanjut dengan accounting */
                // $this->mmaster->update_harga_item_btb_opbb($id);
            }
        }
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

    public function insertdetail($id, $isj, $dsj, $idbtb, $idiop, $imaterial, $nquantity, $vprice, $vprice_manual, $vdpp, $vppn, $vtotalsem, $itipe, $fpkp, $idpp, $f_toleransi, $nquantitybtb, $toleransi, $v_pembulatan_item, $n_diskon = 0, $v_diskon = 0, $n_diskon_2 = 0, $v_diskon_2 = 0, $n_diskon_3 = 0, $v_diskon_3 = 0, $vdiskontotal = 0)
    {
        //$dentry = date("Y-m-d");
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_nota' => $id,
            // 'i_sj'          => $isj,
            // 'd_sj'          => $dsj,
            'id_btb'        => $idbtb,
            'id_op'         => $idiop,
            'i_material'    => $imaterial,
            'n_quantity'    => $nquantity,
            'n_sisa'        => $nquantity,
            //'i_satuan_code' => $isatuan,
            'v_price'       => $vprice,
            'v_price_manual' => $vprice_manual,
            'v_dpp'         => $vdpp,
            'v_ppn'         => $vppn,
            'v_total'       => $vtotalsem,
            'v_pembulatan'  => $v_pembulatan_item,
            'i_type_pajak'  => $itipe,
            'f_pkp'         => $fpkp,
            'id_company'    => $idcompany,
            'id_pp'         => $idpp,
            'd_entry'       => current_datetime(),
            'f_toleransi'   => $f_toleransi,
            'n_toleransi'   => $toleransi,
            'n_quantity_btb' => $nquantitybtb,
            'n_diskon' => $n_diskon,
            'v_diskon' => $v_diskon,
            'n_diskon2' => $n_diskon_2,
            'v_diskon2' => $v_diskon_2,
            'n_diskon3' => $n_diskon_3,
            'v_diskon3' => $v_diskon_3,
            'v_total_diskon' => $vdiskontotal
        );
        // i_type_pajak character(1),
        // f_pkp boolean,
        // n_diskon numeric(10,0),
        // v_total_diskon numeric(10,0),
        // v_total_bruto numeric(10,2),
        // v_total_net numeric(10,2),
        // e_remark text,
        $this->db->insert('tm_notabtb_item', $data);
    }

    public function update($id, $i_bagian, $inota, $datenota, $ipajak, $isupplier, $vtotal, $vsisa, $datereceivefaktur, $datepajak, $vdiskonx, $eremark, $datejatuhtempo, $ifaktur, $vtotaldis, $vdiskontotal, $vdiskonsup, $vdiskon, $vtotaldpp, $vtotalppn, $vtotalbruto, $vtotalnet, $v_pembulatan, $d_faktur_supplier)
    {
        //$dupdate = date("Y-m-d H:i:s");
        $idcompany  = $this->session->userdata('id_company');

        if ($d_faktur_supplier == null || $d_faktur_supplier == '') {
            $d_faktur_supplier = $datenota;
        }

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

    public function update_harga_manual($id_item, $v_harga_manual, $f_toleransi, $v_dpp, $v_ppn, $v_total, $n_diskon = 0, $v_diskon = 0)
    {
        $v_harga_manual = str_replace(",", "", $v_harga_manual);
        $n_diskon = ($n_diskon == '') ? 0 : $n_diskon;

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
            AND i_supplier = '$i_supplier' AND i_material = '$i_material' AND i_satuan_konversi = '$i_satuan' AND i_status = '6'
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

    public function update_harga_item_opbb($id_op, $i_material, $v_price = 0, $v_price_ppn = 0)
    {
        /** update v_price */

        $sql = <<<SQL
            UPDATE tm_opbb_item SET v_price=$v_price, v_price_ppn=$v_price_ppn
            WHERE id_op = $id_op AND i_material='$i_material'
        SQL;
        $this->db->query($sql);
    }

    public function get_list_supplier()
    {
        $sql = <<<SQL
                SELECT i_supplier, e_supplier_name, f_pkp, i_type_pajak, n_supplier_toplength, jenis_pembelian
                FROM tr_supplier WHERE id_company = $this->id_company AND f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_material()
    {
        $sql = <<<SQL
                SELECT i_material, e_material_name, i_satuan_code
                FROM tr_material WHERE id_company = $this->id_company AND f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_bagian_gudang()
    {
        $sql = <<<SQL
                SELECT i_bagian, e_bagian_name, c.e_type_name, b.e_lokasi_name
                FROM tr_bagian a
                LEFT JOIN tr_lokasi b ON b.i_lokasi = a.i_lokasi AND b.id_company = a.id_company
                LEFT JOIN tr_type c ON c.i_type = a.i_type
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
                    AND c.i_kode_group_barang IN ('GRB0001', 'GRB0004', 'GRB0005', 'GRB0006', 'GRB0007')
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function default_i_bagian_upload()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_AP' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function default_i_bagian_pembelian()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_PEMBELIAN' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function default_i_bagian_ap()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_AP' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function simpan_upload($params = [])
    {
        $keys_data_upload = array_keys($params[0]);
        $keys_data_upload = join(",", $keys_data_upload);

        $values_data_upload = [];
        foreach ($params as $key => $param) {
            $__value = "('" . join("','", array_values($param)) . "')";
            $values_data_upload[] = $__value;
        }
        $values_data_upload = join(",", $values_data_upload);

        $sql_alter_sequence = <<<SQL
            SELECT setval('produksi.tm_pp_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_pp), 1), false);
            SELECT setval('produksi.tm_opbb_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_opbb), 1), false);
            SELECT setval('produksi.tm_btb_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_btb), 1), false);
            SELECT setval('produksi.tm_notabtb_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_notabtb), 1), false);
        SQL;
        $this->db->query($sql_alter_sequence);

        $sql_data_upload = <<<SQL
            WITH DATA_UPLOAD ($keys_data_upload) AS (VALUES $values_data_upload)
            , INSERT_PP AS (
                INSERT INTO tm_pp(
                    i_pp,d_pp,d_batas_pengiriman,i_bagian,i_status,e_approve,d_approve,e_remark,d_entry,id_company,f_budgeting,i_approve_urutan
                )
                SELECT
                    concat(
                            l1.updated,
                            LPAD(
                                (ROW_NUMBER() OVER(PARTITION BY to_char(d_faktur_supplier::date, 'YYYY') ORDER BY d_faktur_supplier) + l0.max)::TEXT
                                , 6, '0'
                            )
                        ) AS i_pp, d_faktur_supplier::date AS d_pp, d_faktur_supplier::date + INTERVAL '30 days' AS d_batas_pengiriman,
                    i_bagian_gudang AS i_bagian, '6' AS i_status, 'generated' AS e_approve, now() AS d_approve,
                    concat(i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang) AS e_remark,
                    now() AS d_entry, $this->id_company AS id_company, FALSE AS f_budgeting,
                    1 AS i_approve_urutan
                FROM (
                        SELECT DISTINCT ON (i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang) *
                        FROM DATA_UPLOAD
                ) a,
                LATERAL (
                    SELECT COALESCE(NULLIF(max(substring(i_pp, 9, 6)), '')::Int4, 0) AS max
                    FROM tm_pp
                    WHERE to_char (d_pp, 'YYYY') >= to_char(a.d_faktur_supplier::date, 'YYYY')
                    AND i_status <> '5'
                    AND i_bagian = a.i_bagian_gudang
                    AND id_company = $this->id_company
                    AND substring(i_pp, 1, 2) = 'PP'
                    AND substring(i_pp, 4, 2) = substring((to_char(a.d_faktur_supplier::date, 'YY')||to_char(a.d_faktur_supplier::date, 'MM')),1,2)
                ) AS l0,
                LATERAL (
                        SELECT (
                            concat('PP-', to_char(d_faktur_supplier::date, 'YYMM'), '-')
                        ) updated
                    ) AS l1
                ORDER BY i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang, d_faktur_supplier ASC
                RETURNING *
            )
            , INSERT_PP_ITEM AS (
                INSERT INTO tm_pp_item (
                    id_pp, i_pp, i_material, i_satuan_code, i_kode_kelompok, n_quantity, n_sisa,
                    e_remark, id_company, id_supplier, v_price, v_price_adj, v_price_include, v_price_exclude
                )
                SELECT DISTINCT ON (i_faktur_supplier, a.i_supplier, i_sj_supplier, i_bagian_gudang, i_material)
                    d.id AS id_pp, d.i_pp AS i_pp, a.i_material, a.i_satuan_code, b.i_kode_kelompok, n_quantity::numeric, n_quantity::numeric AS n_sisa,
                    'generated' AS e_remark, $this->id_company AS id_company, c.id AS id_supplier, a.v_price::numeric, 0 AS v_price_adj,
                    0 AS v_price_include, 0 AS v_price_exclude
                FROM DATA_UPLOAD a
                LEFT JOIN tr_material b ON b.i_material = a.i_material AND b.id_company = $this->id_company
                LEFT JOIN tr_supplier c ON c.i_supplier = a.i_supplier AND c.id_company = $this->id_company
                INNER JOIN INSERT_PP d ON d.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                RETURNING *
            )
            ,INSERT_OP AS (
                INSERT INTO	produksi.tm_opbb (
                    i_op, d_op, i_bagian, i_supplier, n_top, n_diskon, i_type_pajak, i_status_op, i_status,
                    e_approve, d_approve, d_deliv, d_expired, e_remark, f_op_faktur, f_op_close,
                    d_entry, f_pkp, e_supplier_name, id_company, jenis_pembelian, n_print,
                    e_created, i_approve_urutan, i_approve_urutan_harga, i_status_harga
                )
                SELECT
                    concat(
                        l1.updated,
                        LPAD(
                            (ROW_NUMBER() OVER(PARTITION BY to_char(d_faktur_supplier::date, 'YYYY') ORDER BY d_faktur_supplier) + l0.max)::TEXT
                            , 6, '0'
                        )
                    ) AS i_pp , d_faktur_supplier::date AS d_op, i_bagian_pembelian AS i_bagian, i_supplier, n_supplier_toplength AS n_top,
                    0 AS n_diskon, i_type_pajak, 3 i_status_op,	'6' AS i_status,
                    'generated' AS e_approve, now() AS d_approve, NULL::date d_deliv,
                    d_faktur_supplier::date + INTERVAL '30 days' AS d_expired,
                    concat(i_faktur_supplier, i_supplier, a.i_sj_supplier, i_bagian_gudang) AS e_remark,
                    TRUE AS f_op_faktur, TRUE AS f_op_close,
                    now() AS d_entry, f_pkp::bool, e_supplier_name, $this->id_company AS id_company,
                    jenis_pembelian, 0 AS n_print,
                    'generated' AS e_created, 1 AS i_approve_urutan, 1 AS i_approve_urutan_harga,
                    6 AS i_status_harga
                FROM (
                    SELECT DISTINCT ON (i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang) *
                    FROM DATA_UPLOAD
                ) a,
                LATERAL (
                        SELECT COALESCE(NULLIF(max(substring(i_op, 9, 6)), '')::Int4, 0) AS max
                        FROM tm_opbb
                        WHERE to_char (d_op, 'YYYY') >= to_char(a.d_faktur_supplier::date, 'YYYY')
                        AND id_company = $this->id_company
                        AND substring(i_op, 1, 2) = 'OP'
                        AND substring(i_op, 4, 2) = substring((to_char(a.d_faktur_supplier::date, 'YY')||to_char(a.d_faktur_supplier::date, 'MM')),1,2)
                ) AS l0,
                LATERAL (
                        SELECT (
                            concat('OP-', to_char(d_faktur_supplier::date, 'YYMM'), '-')
                        ) updated
                ) AS l1
                ORDER BY i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang, d_faktur_supplier ASC
                RETURNING *
            )
            , INSERT_OP_ITEM AS (
                INSERT INTO produksi.tm_opbb_item (
                    id_op,	id_pp,	i_material,	n_quantity,	n_sisa,	v_price, e_remark,
                    f_btb_complete,	f_op_faktur, id_company, v_price_temporary, n_min_order,
                    v_price_default, i_satuan_code,	v_price_ppn, n_ppn, i_material_supplier,
                    i_satuan_code_beli
                )
                SELECT DISTINCT ON (i_faktur_supplier, a.i_supplier, i_sj_supplier, i_bagian_gudang, i_material)
                    d.id AS id_op, e.id AS id_pp, a.i_material, a.n_quantity::numeric, 0 AS n_sisa, a.v_price::numeric,
                    'generated' AS e_remark,
                    TRUE AS f_btb_complete,	TRUE f_op_faktur, $this->id_company AS id_company, 0 AS v_price_temporary, 0 AS n_min_order,
                    0 AS v_price_default, a.i_satuan_code, a.v_price::numeric AS v_price_ppn,
                    CASE WHEN a.f_pkp = 't' THEN b.n_tax
                        ELSE 0
                    END AS n_ppn,
                    NULL AS i_material_supplier, a.i_satuan_code AS i_satuan_code_beli
                FROM DATA_UPLOAD a
                LEFT JOIN tr_tax_amount b ON a.d_faktur_supplier::date BETWEEN b.d_start AND b.d_finish
                INNER JOIN INSERT_OP d ON d.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                INNER JOIN INSERT_PP e ON e.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                INNER JOIN INSERT_PP_ITEM f ON f.id_pp = e.id AND f.i_material = a.i_material
                RETURNING *
            )
            , INSERT_BTB AS (
                INSERT INTO tm_btb (
                        i_btb, d_btb, i_sj_supplier, d_sj_supplier, i_supplier, i_bagian, i_status, e_approve, d_approve,
                        e_remark,
                        f_faktur_created, f_status_lunas,
                        d_entry,
                        e_supplier_name, bagian_pembuat, id_company, i_approve_urutan, f_cetak_btb_barcode
                )
                SELECT
                    concat(
                        l1.updated,
                        LPAD(
                            (ROW_NUMBER() OVER(PARTITION BY to_char(d_faktur_supplier::date, 'YYYY') ORDER BY d_faktur_supplier) + l0.max)::TEXT
                            , 6, '0'
                        )
                    ) AS i_btb, d_faktur_supplier::date d_btb, i_sj_supplier, d_faktur_supplier::date AS d_d_sj_supplier, a.i_supplier, i_bagian_gudang AS i_bagian,
                    '6' AS i_status, 'generated' AS e_approve, now() AS d_approve,
                    concat(i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang) AS e_remark,
                    TRUE AS f_faktur_created, FALSE AS f_status_lunas,
                    now() AS d_entry,
                    e_supplier_name, i_bagian_gudang AS bagian_pembuat, $this->id_company AS id_company,
                    1 AS i_approve_urutan, FALSE f_cetak_btb_barcode
                FROM (
                    SELECT DISTINCT ON (i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang) *
                    FROM DATA_UPLOAD
                ) a,
                LATERAL (
                        SELECT COALESCE(NULLIF(max(substring(i_btb, 10, 6)), '')::Int4, 0) AS max
                        FROM tm_btb
                        WHERE to_char (d_btb, 'YYYY') >= to_char(a.d_faktur_supplier::date, 'YYYY')
                        AND i_status <> '5'
                        AND substring(i_btb, 1, 3) = 'BTB'
                        AND substring(i_btb, 5, 2) = substring((to_char(a.d_faktur_supplier::date, 'YY')||to_char(a.d_faktur_supplier::date, 'MM')),1,2)
                        AND id_company = $this->id_company
                ) AS l0,
                LATERAL (
                        SELECT (
                            concat('BTB-', to_char(d_faktur_supplier::date, 'YYMM'), '-')
                        ) updated
                ) AS l1
                ORDER BY i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian_gudang, d_faktur_supplier ASC
                RETURNING *
            )
            , INSERT_BTB_ITEM AS (
                INSERT INTO produksi.tm_btb_item (
                    id_btb, id_op, i_material, i_satuan_code_eks, n_quantity_eks,
                    i_satuan_code, n_quantity, n_quantity_sisa,
                    f_btb_faktur, id_company, n_retur_sisa, n_retur, id_pp,
                    e_remark, n_toleransi, e_operator, n_faktor, i_satuan_code_konversi
                )
                SELECT DISTINCT ON (i_faktur_supplier, a.i_supplier, a.i_sj_supplier, i_bagian_gudang, i_material)
                    c.id AS id_btb, d.id AS id_op, a.i_material, a.i_satuan_code AS i_satuan_code_eks, a.n_quantity::numeric AS n_quantity_eks,
                    a.i_satuan_code, n_quantity::numeric, 0 AS n_quantity_sisa,
                    TRUE f_btb_faktur, $this->id_company AS id_company, 0 n_retur_sisa, 0 n_retur,
                    e.id AS id_pp,
                    'generated' AS e_remark, 0 AS n_toleransi, e_operator, n_faktor, i_satuan_code_konversi
                FROM DATA_UPLOAD a
                INNER JOIN tr_material b ON b.i_material = a.i_material AND b.id_company = $this->id_company
                INNER JOIN INSERT_BTB c ON c.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                INNER JOIN INSERT_OP d ON d.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                INNER JOIN INSERT_PP e ON e.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                LEFT JOIN tr_material_konversi f ON (f.id_material = b.id
                    AND f.id_company = b.id_company
                    AND CASE
                            WHEN a.i_satuan_code = b.i_satuan_code
                                THEN f.i_satuan_code_konversi is not null
                            ELSE f.f_default = true
                        END
                    AND f.i_satuan_code_konversi = COALESCE (a.i_satuan_code, b.i_satuan_code)
                )
                RETURNING *
            )
            , INSERT_NOTA AS (
                INSERT INTO tm_notabtb (
                    i_nota, d_nota, i_pajak, d_pajak, i_bagian, i_supplier, e_supplier_name, n_top, i_status,
                    e_approve, d_approve, d_faktur_supplier, d_terima_faktur,
                    v_dpp, v_ppn, v_sub_diskon, v_diskon_lain, v_total_diskon, v_total_bruto, v_total_net, v_total, v_sisa,
                    e_remark, f_status_lunas, d_entry, d_jatuh_tempo,
                    id_company, i_faktur_supplier, i_approve_urutan, v_pembulatan
                )
                SELECT
                    concat(
                            l1.updated,
                            LPAD(
                                (ROW_NUMBER() OVER(PARTITION BY to_char(d_faktur_supplier::date, 'YYYY-MM') ORDER BY d_faktur_supplier) + l0.max)::TEXT
                                , 6, '0'
                            )
                    ) i_nota , d_faktur_supplier::date AS d_nota, i_pajak, NULLIF(d_pajak, '')::date, i_bagian_ap AS i_bagian, i_supplier, e_supplier_name, n_supplier_toplength,
                    '6' AS i_status,
                    'generated' AS e_approve, now() AS d_approve, d_faktur_supplier::date, d_terima_faktur::date,
                    v_dpp::numeric, v_ppn::numeric, 0 AS v_sub_diskon, 0 as v_diskon_lain, v_discount::numeric AS v_total_diskon,
                    v_bruto::numeric, v_netto::numeric, v_netto::NUMERIC AS v_total, v_netto::NUMERIC v_sisa,
                    concat(i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian) AS e_remark,
                    FALSE AS f_status_lunas, now() AS d_entry, NULLIF(d_jatuh_tempo, '')::date,
                    $this->id_company AS id_company, i_faktur_supplier, 1 AS i_approve_urutan, 0 AS v_pembulatan
                FROM (
                    SELECT DISTINCT ON (i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian) *
                    FROM DATA_UPLOAD
                )a,
                LATERAL (
                        SELECT COALESCE(NULLIF(max(substring(i_nota, 9, 6)), '')::Int4, 0) AS max
                        FROM tm_notabtb
                        WHERE to_char (d_nota, 'YYMM') >= to_char(a.d_faktur_supplier::date, 'YYMM')
                        AND i_status <> '5'
                        AND id_company = $this->id_company
                        AND i_bagian = i_bagian_ap
                        AND substring(i_nota, 1, 2) = 'FP'
                ) AS l0,
                LATERAL (
                        SELECT (
                            concat('FP-', to_char(d_faktur_supplier::date, 'YYMM'), '-')
                        ) updated
                ) AS l1
                ORDER BY i_faktur_supplier, i_supplier, i_sj_supplier, i_bagian, d_faktur_supplier ASC
                RETURNING *
            )
            , INSERT_NOTA_ITEM AS (
                INSERT INTO produksi.tm_notabtb_item (
                        id_nota, id_op, id_btb, i_type_pajak, f_pkp, i_material, n_quantity,
                        v_price, n_diskon, v_dpp, v_ppn, v_total_diskon, v_total_bruto, v_total_net, v_total,
                        e_remark, d_entry, id_company,
                        n_retur, n_sisa, id_pp, f_toleransi, n_toleransi, n_quantity_btb,
                        v_price_manual, v_pembulatan, n_diskon2, n_diskon3, v_diskon, v_diskon2, v_diskon3
                )
                SELECT DISTINCT ON (a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, i_bagian_gudang, i_material)
                        bb.id AS id_nota, d.id AS id_op, c.id id_btb, a.i_type_pajak, a.f_pkp::bool, a.i_material, n_quantity::numeric,
                        v_price::numeric, 0 AS n_diskon, a.v_dpp::numeric, a.v_ppn::numeric,
                        a.v_discount::numeric AS v_total_diskon,
                        (v_price::numeric * n_quantity::numeric) v_total_bruto,
                        (a.v_dpp::numeric + a.v_ppn::numeric) v_total_net,
                        (a.v_dpp::numeric + a.v_ppn::numeric) v_total,
                        'generated' AS e_remark, now() AS d_entry, $this->id_company AS id_company,
                        0 AS n_retur, 0 AS n_sisa, e.id AS id_pp, FALSE AS f_toleransi, n_toleransi::numeric, a.n_quantity::numeric AS n_quantity_btb,
                        a.v_price::numeric AS v_price_manual, v_pembulatan, 0 AS n_diskon2, 0 AS n_diskon3, 0 AS v_diskon, 0 AS v_diskon2, 0 AS v_diskon3
                FROM DATA_UPLOAD a
                INNER JOIN tr_material b ON b.i_material = a.i_material AND b.id_company = $this->id_company
                INNER JOIN INSERT_NOTA bb ON bb.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian)
                INNER JOIN INSERT_BTB c ON c.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                INNER JOIN INSERT_OP d ON d.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                INNER JOIN INSERT_PP e ON e.e_remark = concat(a.i_faktur_supplier, a.i_supplier, a.i_sj_supplier, a.i_bagian_gudang)
                RETURNING *
            )
            SELECT DISTINCT id_nota FROM INSERT_NOTA_ITEM;
            /*
            , UPDATE_HEADER_NOTA AS (
                UPDATE tm_notabtb
                    SET v_total_bruto = x.v_total_bruto, v_dpp = x.v_dpp, v_total_diskon = x.v_total_diskon,
                    v_total_net = x.v_total_net,
                    v_sisa = x.v_total_net,
                    v_total = x.v_total_net
                FROM (
                    SELECT id_nota,
                        sum(v_total_bruto) v_total_bruto,
                        sum(v_dpp) v_dpp,
                        sum(v_total_diskon) v_total_diskon,
                        sum(v_total_net) v_total_net,
                        sum(v_total) v_total
                    FROM INSERT_NOTA_ITEM
                    GROUP BY 1
                ) x
                WHERE x.id_nota = tm_notabtb.id
                RETURNING *
            )
            SELECT * FROM UPDATE_HEADER_NOTA;
            */
        SQL;

        /* EKSEKUSI & Update Header Nota*/
        $query = $this->db->query($sql_data_upload);
        $id_nota = [];
        foreach ($query->result() as $row) {
            $id_nota[] = $row->id_nota;
        }

        if (!empty($id_nota)) {
            $id_nota = join(",", $id_nota);
            $sql_update_header_nota = <<<SQL
                    UPDATE tm_notabtb
                        SET v_total_bruto = x.v_total_bruto, v_dpp = x.v_dpp, v_total_diskon = x.v_total_diskon,
                        v_total_net = x.v_total_net,
                        v_sisa = x.v_total_net,
                        v_total = x.v_total_net
                    FROM (
                        SELECT id_nota,
                            sum(v_total_bruto) v_total_bruto,
                            sum(v_dpp) v_dpp,
                            sum(v_total_diskon) v_total_diskon,
                            sum(v_total_net) v_total_net,
                            sum(v_total) v_total
                        FROM tm_notabtb_item
                        WHERE id_nota IN ($id_nota)
                        GROUP BY 1
                    ) x
                    WHERE x.id_nota = tm_notabtb.id
                    RETURNING *
            SQL;
            $this->db->query($sql_update_header_nota);
        }
    }


    public function data_duplicate_check($params = [])
    {
        $_data_upload = [];
        foreach ($params as $param) {
            $string_json = json_encode($param);
            $_sql = "('{$param['i_faktur_supplier']}', '{$param['i_sj_supplier']}', '{$param['i_supplier']}', '{$param['i_bagian']}', '{$param['i_material']}', '{$string_json}')";
            $_data_upload[] = $_sql;
        }
        $_data_upload = join(",", $_data_upload);

        $sql = <<<SQL
            WITH CTE (i_faktur_supplier, i_sj_supplier, i_supplier, i_bagian, i_material, string_json)
            AS (
                VALUES $_data_upload
            )
            , QUERY AS (
            SELECT h.i_faktur_supplier, f.i_sj_supplier, h.i_supplier, h.i_bagian, g.i_material, h.id
            FROM tm_pp a
            INNER JOIN tm_pp_item b ON b.id_pp = a.id
            INNER JOIN tm_opbb_item c ON c.id_pp = b.id_pp AND c.i_material = b.i_material
            INNER JOIN tm_opbb d ON d.id = c.id_op AND d.i_status NOT IN ('5', '9') AND d.id_company = a.id_company
            INNER JOIN tm_btb_item e ON e.id_op = c.id_op AND e.i_material = c.i_material AND e.id_pp = b.id_pp
            INNER JOIN tm_btb f ON f.id = e.id_btb AND f.i_status NOT IN ('5', '9') AND f.id_company = d.id_company
            INNER JOIN tm_notabtb_item g ON g.id_btb = e.id_btb AND g.i_material = e.i_material AND g.id_op = c.id_op AND g.i_material = c.i_material
            INNER JOIN tm_notabtb h ON h.id = g.id_nota AND h.i_status NOT IN ('5', '9') AND h.id_company = f.id_company
            WHERE a.i_status NOT IN ('5', '9') AND a.id_company = $this->id_company
            ORDER BY h.d_nota DESC
        )
        SELECT DISTINCT ON (i_faktur_supplier, i_sj_supplier, i_supplier, i_bagian, i_material)
            a.*, b.id
        FROM CTE a
        LEFT JOIN QUERY b ON b.i_faktur_supplier = a.i_faktur_supplier
            AND b.i_sj_supplier = a.i_sj_supplier
            AND b.i_supplier = a.i_supplier
            AND b.i_bagian = a.i_bagian
            AND b.i_material = a.i_material
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_satuan()
    {
        $sql = <<<SQL
            SELECT i_satuan_code, e_satuan_name FROM tr_satuan WHERE id_company = $this->id_company AND f_status = 't' ORDER BY 1 ASC
        SQL;

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
