<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            /* $and   = "AND to_date(f.periode, 'yyyymm') BETWEEN '$dfrom' AND '$dto'"; */
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }
        $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_budgeting_rp
            WHERE
                i_status <> '5'
                AND id_company = $this->company
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
            ", FALSE);
        if ($this->departement == '1') {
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
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company') ";
            }
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
                    SELECT
                        0 AS NO,
                        a.id,
                        a.i_document,
                        to_char(a.d_document, 'DD Month YYYY') AS d_document,
                        to_char(to_date(f.periode, 'yyyymm'), 'FMMonth YYYY') AS x,
                        f.i_document AS i_document_refr_fc,
                        ai.total,
                        a.e_remark,
                        c.i_document AS i_document_ref,
                        to_char(a.d_entry, 'dd-mm-yyyy HH24:MM') AS d_entry,
                        e_status_name,
                        label_color,
                        a.i_status,
                        l.i_level,
                        l.e_level_name,
                        k.id_closing,
                        '$i_menu' AS i_menu,
                        '$folder' AS folder,
                        '$dfrom' AS dfrom,
                        '$dto' AS dto
                    FROM tm_budgeting_rp a
                    INNER JOIN (
                                SELECT id_document, sum(n_budgeting * v_price) AS total
                                FROM tm_budgeting_rp_item
                                WHERE id_company = '$this->company'
                                GROUP BY 1 
                    ) ai ON (a.id = ai.id_document)
                    INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
                    INNER JOIN tm_budgeting c ON c.id = a.id_referensi 
                    INNER JOIN tm_forecast_produksi f ON f.id = c.id_referensi
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
                    LEFT JOIN public.tr_menu_approve e ON (a.i_approve_urutan = e.n_urut AND e.i_menu = '$i_menu')
                    LEFT JOIN public.tr_level l ON (e.i_level = l.i_level)
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    WHERE a.id_company = '$this->company' $and AND a.i_status <> '5'
                    AND a.i_bagian IN (SELECT
                                            i_bagian
                                        FROM
                                            tr_departement_cover
                                        WHERE
                                            i_departement = '$this->departement'
                                            AND username = '$this->username'
                                            AND id_company = '$this->company')
                    ORDER BY CASE WHEN a.i_status='2' THEN 0 ELSE 1 END, a.id DESC
        SQL;
        $datatables->query($sql, FALSE);

        $datatables->edit('total', function ($data) {
            return 'Rp. ' . formatRoundOrInt($data['total']);
        });


        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $i_level  = $data['i_level'];
            $id_closing  = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 6)) {
                $data     .= "<a href=\"" . base_url($folder . '/cform/export_excel/' . $id) . "\" title='Export'><i class='ti-download text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt '></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2')) {
                    if (($i_level == $this->session->userdata('i_level')) || $this->session->userdata('i_level') == 1) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }
            }

            // $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
            // if (check_role($i_menu, 4)  && ($i_status == '1')) {
            //     $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>";
            // }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function updateheader($i_budgeting)
    {
        //$idcompany  = $this->session->userdata('id_company');
        $data = array(
            'i_status_rp'                => '1',
            'i_approve_urutan_rp'           => '1',
            'd_update'           => date('Y-m-d H:i:s'),
        );
        $this->db->where('id', $i_budgeting);
        $this->db->update('tm_budgeting', $data);
    }

    public function updatedetail($id, $isupplier, $harga_adj, $harga_sup, $e_remark, $fppn, $nppn, $nminorder, $nquantity)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_supplier'    => $isupplier,
            'v_price'        => $harga_sup,
            'v_price_adj'    => $harga_sup,
            'f_ppn'    => $fppn,
            'n_ppn'    => $nppn,
            'n_min_order'    => $nminorder,
            'n_budgeting_final'    => $nquantity,
            'n_budgeting_sisa'    => $nquantity,
            'e_remark'       => $e_remark,
        );

        $this->db->where('id', $id);
        $this->db->update('tm_budgeting_rp_item', $data);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan as i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
                from tm_budgeting_rp a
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
                    );

                    /** update sisa ke budgeting quantity */
                    $sql = <<<SQL
                        UPDATE tm_budgeting_item_material SET n_budgeting_sisa = n_budgeting_sisa - n_budgeting_rp_item
                        FROM (
                                SELECT c.id AS id_budgeting_item_material, a.id, a.i_document, b.id_material, b.n_budgeting AS n_budgeting_rp_item 
                                FROM tm_budgeting_rp a
                                INNER JOIN tm_budgeting_rp_item b ON b.id_document = a.id
                                LEFT JOIN tm_budgeting_item_material c ON c.id_document = a.id_referensi 
                                    AND c.id_material = b.id_material
                                WHERE b.id_document = $id
                        ) x
                        WHERE tm_budgeting_item_material.id = x.id_budgeting_item_material
                    SQL;

                    $this->db->query($sql);
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_budgeting_rp');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_budgeting_rp', $data);
    }










































    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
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

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_pp');
        $this->db->from('tm_pp');
        $this->db->where('i_pp', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT 
                substring(i_pp, 1, 2) AS kode 
            FROM tm_pp 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'PP';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_pp, 9, 6)) AS max
            FROM
                tm_pp
            WHERE to_char (d_pp, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            AND substring(i_pp, 1, 2) = '$kode'
            AND substring(i_pp, 4, 2) = substring('$thbl',1,2)
        ", false);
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

    public function kelompok($cari, $ibagian)
    {
        $cari = str_replace("'", "", $cari);
        if ($this->session->userdata('i_departement') != '4') {
            $bagian = "AND i_bagian = '$ibagian'";
        } else {
            $bagian = "";
        }
        return $this->db->query("
            SELECT
                i_kode_kelompok,
                e_nama_kelompok
            FROM
                tr_kelompok_barang
            WHERE
                f_status = 't'
                AND i_kode_kelompok IN (
                SELECT
                    i_kode_kelompok
                FROM
                    tr_bagian_kelompokbarang
                WHERE
                    e_nama_kelompok ILIKE '%$cari%'
                    AND id_company = '" . $this->session->userdata('id_company') . "'
                    $bagian )
                AND id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY
                e_nama_kelompok
        ", FALSE);
    }

    public function jenis($cari, $ikelompok, $ibagian)
    {
        $jenis = "";
        if ($this->session->userdata('i_departement') != '4' || $this->session->userdata('i_departement') != '1') {
            if (($ikelompok != '' || $ikelompok != null) && $ikelompok != 'all') {
                $jenis = "AND i_kode_kelompok = '$ikelompok' ";
            } else {
                $jenis = "AND i_kode_kelompok IN 
                (SELECT
                    i_kode_kelompok
                FROM
                    tr_bagian_kelompokbarang
                WHERE
                    i_bagian = '$ibagian'
                    AND id_company = '" . $this->session->userdata('id_company') . "')";
            }
        }
        $cari = str_replace("'", "", $cari);
        return $this->db->query("
            SELECT
                DISTINCT i_type_code,
                e_type_name
            FROM
                tr_item_type
            WHERE
                e_type_name ILIKE '%$cari%'
                AND f_status = 't'
                AND id_company = '" . $this->session->userdata('id_company') . "'
                $jenis
            ORDER BY
                e_type_name
        ", FALSE);
    }

    public function supplier($cari, $i_material)
    {
        return $this->db->query("SELECT
            DISTINCT 
                a.id,
                a.i_supplier,
                a.e_supplier_name
            FROM
                tr_supplier a
            INNER JOIN tr_supplier_materialprice b ON (b.i_supplier = a.i_supplier and a.id_company = b.id_company)
            WHERE
                a.f_status = 't' and b.i_material = '$i_material' and b.i_status = '6'
                AND (a.e_supplier_name ILIKE '%$cari%'
                    OR a.i_supplier ILIKE '%$cari%')
                    AND a.id_company = '$this->id_company'
        ", FALSE);
    }

    public function budgeting($cari)
    {
        return $this->db->query("SELECT
                a.id, a.i_document, to_char(a.d_document, 'DD FMMonth YYYY') AS d_document, to_char(to_date(b.periode, 'yyyymm'), 'FMMonth YYYY') as periode
            FROM
                tm_budgeting a
            INNER JOIN tm_forecast_produksi b on (a.id_referensi = b.id)
            WHERE
                a.i_status = '6' and (a.i_status_rp is null or a.i_status_rp = '5' or a.i_status_rp = '4' or a.i_status_rp = '9')
                AND (a.i_document ILIKE '%$cari%')
                AND a.id_company = '$this->id_company'
        ", FALSE);
    }

    public function get_list_referensi($cari)
    {
        $sql = <<<SQL
                SELECT DISTINCT a.id, a.i_document, g.e_bagian_name, to_char(a.d_document, 'DD FMMonth YYYY') AS d_document, to_char(to_date(b.periode, 'yyyymm'), 'FMMonth YYYY') as periode
                FROM tm_budgeting a
                INNER JOIN tm_budgeting_item_material aa ON aa.id_document = a.id
                INNER JOIN tm_forecast_produksi b ON (a.id_referensi = b.id)
                INNER JOIN tr_bagian g on a.i_bagian = g.i_bagian and a.id_company = g.id_company
                LEFT JOIN tm_budgeting_rp c ON c.id_referensi = a.id
                LEFT JOIN (
                        SELECT a.id_document, sum(n_budgeting_sisa) sisa 
                        FROM tm_budgeting_rp_item a
                        INNER JOIN tm_budgeting_rp b ON b.id = a.id_document
                        WHERE a.id_company = $this->id_company AND b.i_status = '6'
                        GROUP BY 1
                ) d ON d.id_document = c.id
                WHERE a.i_status = '6'
                    AND (a.i_document ILIKE '%$cari%')
                    AND a.id_company = $this->id_company
                    AND (aa.n_budgeting_sisa > 0 OR d.id_document IS NULL)
                ORDER BY 2
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function material($cari, $ikategori, $ijenis, $ibagian)
    {
        $kategori = "";
        $jenis    = "";
        if ($this->session->userdata('i_departement') != '4' || $this->session->userdata('i_departement') != '1') {
            if (($ikategori != '' || $ikategori != null) && $ikategori != 'all') {
                $kategori = "AND i_kode_kelompok = '$ikategori' ";
            } else {
                $kategori = "AND i_kode_kelompok 
                IN (SELECT
                        i_kode_kelompok
                    FROM
                        tr_bagian_kelompokbarang
                    WHERE
                        i_bagian = '$ibagian'
                        AND id_company = '" . $this->session->userdata('id_company') . "')";
            }

            if (($ijenis != '' || $ijenis != null) && $ijenis != 'all') {
                $jenis = "AND i_type_code = '$ijenis' ";
            } else {
                $jenis = "AND i_type_code 
                IN (SELECT
                        i_type_code
                    FROM
                        tr_item_type
                    WHERE
                        f_status = 't'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND i_kode_kelompok IN 
                            (SELECT
                                i_kode_kelompok
                            FROM
                                tr_bagian_kelompokbarang
                            WHERE
                                i_bagian = '$ibagian'
                                AND id_company = '" . $this->session->userdata('id_company') . "'))";
            }
        }
        return $this->db->query("
            SELECT
                i_material,
                e_material_name,
                i_kode_kelompok,
                e_satuan_name,
                a.i_satuan_code
            FROM
                tr_material a,
                tr_satuan b
            WHERE
                a.i_satuan_code = b.i_satuan_code
                AND a.f_status = 't'
                AND (i_material ILIKE '%$cari%' 
                OR e_material_name ILIKE '%$cari%')
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.id_company = '" . $this->session->userdata('id_company') . "'
                $kategori
                $jenis
            ORDER BY
                i_material
        ", FALSE);
    }

    public function getmaterial($imaterial)
    {
        return $this->db->query("
            SELECT
                i_material,
                e_material_name,
                i_kode_kelompok,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN a.i_satuan_code
                    ELSE c.i_satuan_code_konversi
                END AS i_satuan_code,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                    ELSE d.e_satuan_name
                END AS e_satuan_name
            FROM
                tr_material a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_material_konversi c ON
                (c.id_material = a.id)
            LEFT JOIN tr_satuan d ON
                (d.i_satuan_code = c.i_satuan_code_konversi
                    AND c.id_company = d.id_company)
            WHERE
                a.i_satuan_code = b.i_satuan_code
                AND a.f_status = 't'
                AND c.f_default = 't'
                AND i_material = '$imaterial'
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.id_company = '" . $this->session->userdata('id_company') . "'
        ", FALSE);
    }

    public function materialbudget($cari, $ikategori, $ijenis, $ibagian, $dpp)
    {
        $iperiode = date('Ym', strtotime($dpp));
        $kategori = "";
        $jenis    = "";
        if ($this->session->userdata('i_departement') != '4' || $this->session->userdata('i_departement') != '1') {
            if (($ikategori != '' || $ikategori != null) && $ikategori != 'all') {
                $kategori = "AND i_kode_kelompok = '$ikategori' ";
            } else {
                $kategori = "AND i_kode_kelompok 
                IN (SELECT
                        i_kode_kelompok
                    FROM
                        tr_bagian_kelompokbarang
                    WHERE
                        i_bagian = '$ibagian'
                        AND id_company = '" . $this->session->userdata('id_company') . "')";
            }

            if (($ijenis != '' || $ijenis != null) && $ijenis != 'all') {
                $jenis = "AND i_type_code = '$ijenis' ";
            } else {
                $jenis = "AND i_type_code 
                IN (SELECT
                        i_type_code
                    FROM
                        tr_item_type
                    WHERE
                        f_status = 't'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND i_kode_kelompok IN 
                            (SELECT
                                i_kode_kelompok
                            FROM
                                tr_bagian_kelompokbarang
                            WHERE
                                i_bagian = '$ibagian'
                                AND id_company = '" . $this->session->userdata('id_company') . "'))";
            }
        }
        return $this->db->query("
            SELECT DISTINCT 
                i_material,
                e_material_name,
                i_kode_kelompok,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                    ELSE e.e_satuan_name
                END AS e_satuan_name,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                    ELSE c.i_satuan_code_konversi
                END AS i_satuan_code
            FROM
                tr_material a
            INNER JOIN 
                tm_budgeting_item_material c ON
                (a.id = c.id_material)
            INNER JOIN tm_budgeting d ON
                (d.id = c.id_document)
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
            WHERE
                to_char(d.d_document, 'YYYYmm') = '$iperiode'
                AND a.f_status = 't'
                AND (i_material ILIKE '%$cari%'
                    OR e_material_name ILIKE '%$cari%')
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.id_company = '" . $this->session->userdata('id_company') . "'
                AND d.i_status = '6'
                $kategori
                $jenis
            ORDER BY
                i_material
        ", FALSE);
    }

    /** Rubah 2021-11-24 */
    public function getmaterialbudgetold($imaterial, $dpp)
    {
        $iperiode = date('Ym', strtotime($dpp));
        return $this->db->query("SELECT DISTINCT 
                i_material,
                e_material_name,
                i_kode_kelompok,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                    ELSE e.e_satuan_name
                END AS e_satuan_name,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                    ELSE c.i_satuan_code_konversi
                END AS i_satuan_code,
                c.n_budgeting_sisa AS n_sisa
            FROM
                tr_material a
            INNER JOIN 
                tm_budgeting_item_material c ON
                (a.id = c.id_material)
            INNER JOIN tm_budgeting d ON
                (d.id = c.id_document)
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
            WHERE
                to_char(d.d_document, 'YYYYmm') = '$iperiode'
                AND a.f_status = 't'
                AND a.id_company = '$this->id_company'
                AND b.id_company = '$this->id_company'
                AND d.i_status = '6'
                AND i_material = '$imaterial'

            /* SELECT
                i_material,
                e_material_name,
                i_kode_kelompok,
                e_satuan_name,
                a.i_satuan_code,
                c.n_budgeting_sisa AS n_sisa
            FROM
                tr_material a,
                tr_satuan b,
                tm_budgeting_item_material c,
                tm_budgeting d
            WHERE
                a.i_satuan_code = b.i_satuan_code
                AND a.id = c.id_material
                AND c.id_document = d.id
                AND to_char(d.d_document, 'YYYYmm') = '$iperiode'
                AND a.f_status = 't'
                AND i_material = '$imaterial'
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.id_company = '" . $this->session->userdata('id_company') . "' */
        ", FALSE);
    }

    public function getmaterialbudget($i_budgeting)
    {
        return $this->db->query(
            "SELECT * , greatest(n_budgeting,n_min_order ) as n_adjusment,
            case when f_ppn = true then 'Include' else 'Exclude' end as inex,
            /*(harga_exclude + (harga_exclude * n_ppn)) AS harga_supplier,
                ((harga_exclude + (harga_exclude * n_ppn)) * n_budgeting)  AS sub_total, */
                round((harga_exclude + (harga_exclude * n_ppn)),2) AS harga_supplier,
                (round((harga_exclude + (harga_exclude * n_ppn)),2) * n_budgeting)  AS sub_total,
                round(CASE WHEN harga_exclude = 0 THEN NULL ELSE (harga_exclude + (harga_exclude * n_ppn)) * n_budgeting END) AS urutan
                from (
                    SELECT DISTINCT 
                        c.id,
                        a.i_material,
                        a.e_material_name,
                        a.i_kode_kelompok,
                        CASE
                            WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                            ELSE e.e_satuan_name
                        END AS e_satuan_name,
                        CASE
                            WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                            ELSE c.i_satuan_code_konversi
                        END AS i_satuan_code,
                        c.n_budgeting AS n_sisa,
                        c.e_remark,
                        c.id_supplier, Round(c.v_price) AS v_price, c.v_price_adj,
                        coalesce(g.id,null) AS id_supplier,
                        coalesce(g.i_supplier,'') AS kode_supplier,
                        coalesce(g.e_supplier_name,'') AS nama_supplier,
                        coalesce(h.n_order,0) as n_min_order,
                        coalesce(h.f_ppn,false) as f_ppn,
                        case when coalesce(h.f_ppn,false) = true then (select n_ppn from public.tr_tax_amount where current_date between d_start and d_finish)
                        else 0 end as n_ppn,
                        coalesce(h.v_price,0) as harga_exclude,
                        c.n_budgeting
                    FROM
                        tr_material a
                    INNER join tm_budgeting_item_material c on (a.id = c.id_material)
                    INNER JOIN tm_budgeting d on (d.id = c.id_document)
                    INNER JOIN tr_satuan b on (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
                    LEFT JOIN tr_satuan e ON (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
                    LEFT JOIN tr_supplier g ON (g.i_supplier = a.i_supplier AND a.id_company = g.id_company)
                    LEFT JOIN (
                        select id_company , i_supplier , i_material, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi from (
                            select DISTINCT ON (id_company , i_supplier , i_material, i_satuan_konversi) id from tr_supplier_materialprice where i_status='6' and f_status = true and (d_akhir is null or d_akhir >= current_date) and d_berlaku <= current_date
                                ORDER BY id_company , i_supplier , i_material, i_satuan_konversi, d_berlaku desc
                        ) as x
                        inner join tr_supplier_materialprice y on (x.id = y.id)      
                    ) as h ON (h.i_supplier = g.i_supplier AND g.id_company = h.id_company  and a.i_material = h.i_material and c.i_satuan_code_konversi = h.i_satuan_konversi)
                    WHERE d.id = '$i_budgeting'
                    AND c.n_budgeting > 0
            ) as x
            ORDER BY urutan desc NULLS first
        ",
            FALSE
        );
    }

    // public function get_list_referensi_detail($id_budgeting_rp)
    // {
    //     $sql = <<<SQL
    //             SELECT *, 
    //                 GREATEST(n_budgeting,n_min_order ) as n_adjusment,
    //                 CASE WHEN f_ppn = true THEN 'Include' ELSE 'Exclude' END AS inex,            
    //                 round(
    //                         (harga_exclude + (harga_exclude * n_ppn)),2
    //                 ) AS harga_supplier,
    //                 (round((harga_exclude + (harga_exclude * n_ppn)),2) * n_budgeting)  AS sub_total,
    //                 /*round(
    //                     CASE 
    //                         WHEN harga_exclude = 0 
    //                             THEN NULL 
    //                         ELSE (harga_exclude + (harga_exclude * n_ppn)) * n_budgeting 
    //                     END
    //                 , 2) AS urutan,*/
    //                 f_status_budgeting_rp
    //             FROM (
    //                     SELECT DISTINCT 
    //                         c.id,
    //                         a.i_material,
    //                         a.e_material_name,
    //                         a.i_kode_kelompok,
    //                         CASE
    //                             WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
    //                             ELSE e.e_satuan_name
    //                         END AS e_satuan_name,
    //                         CASE
    //                             WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
    //                             ELSE c.i_satuan_code_konversi
    //                         END AS i_satuan_code,
    //                         c.n_budgeting AS n_sisa,
    //                         c.e_remark,
    //                         c.id_supplier, Round(c.v_price) AS v_price, c.v_price_adj,
    //                         coalesce(g.id,null) AS id_supplier,
    //                         coalesce(g.i_supplier,'') AS kode_supplier,
    //                         coalesce(g.e_supplier_name,'') AS nama_supplier,
    //                         coalesce(h.n_order,0) as n_min_order,
    //                         coalesce(h.f_ppn,false) as f_ppn,
    //                         case when coalesce(h.f_ppn,false) = true then (select n_ppn from public.tr_tax_amount where current_date between d_start and d_finish)
    //                         else 0 end as n_ppn,
    //                         coalesce(h.v_price,0) as harga_exclude,
    //                         c.n_budgeting,	        
    //                         CASE 
    //                             WHEN i.id IS NOT NULL THEN 't' ELSE 'f'
    //                         END AS f_status_budgeting_rp	        
    //                     FROM tr_material a
    //                     INNER join tm_budgeting_item_material c on (a.id = c.id_material)
    //                     INNER JOIN tm_budgeting d on (d.id = c.id_document)
    //                     INNER JOIN tr_satuan b on (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
    //                     LEFT JOIN tr_satuan e ON (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
    //                     LEFT JOIN tr_supplier g ON (g.i_supplier = a.i_supplier AND a.id_company = g.id_company)
    //                     LEFT JOIN (
    //                                 SELECT id_company , i_supplier , i_material, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi 
    //                                 FROM (
    //                                         SELECT DISTINCT ON (id_company , i_supplier , i_material, i_satuan_konversi) id 
    //                                         FROM tr_supplier_materialprice 
    //                                         WHERE i_status='6' and f_status = true AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
    //                                         ORDER BY id_company , i_supplier , i_material, i_satuan_konversi, d_berlaku DESC
    //                                 ) AS x
    //                                 INNER JOIN tr_supplier_materialprice y on (x.id = y.id)      
    //                     ) as h ON (h.i_supplier = g.i_supplier AND g.id_company = h.id_company  and a.i_material = h.i_material and c.i_satuan_code_konversi = h.i_satuan_konversi)
    //                     LEFT JOIN (
    //                                 SELECT a.id, a.id_referensi, a.id_material, b.i_status
    //                                 FROM tm_budgeting_rp_item a
    //                                 INNER JOIN tm_budgeting_rp b ON b.id = a.id_document
    //                                 WHERE b.id_company = $this->id_company AND b.i_status NOT IN ('5', '9')
    //                     ) i ON i.id_referensi = d.id AND i.id_material = c.id_material
    //                     WHERE d.id = $id_budgeting_rp
    //                     AND c.n_budgeting > 0
    //             ) AS x
    //             WHERE f_status_budgeting_rp = 'f'
    //             ORDER BY sub_total desc NULLS first
    //     SQL;

    //     return $this->db->query($sql, FALSE);
    // }

    public function get_list_referensi_detail($id_budgeting_rp)
    {
        $sql = <<<SQL
                SELECT x.*, 
                    GREATEST(n_budgeting,n_min_order ) as n_adjusment,
                    CASE WHEN f_ppn = true THEN 'Include' ELSE 'Exclude' END AS inex,            
                    round(
                            (harga_exclude + (harga_exclude * n_ppn)),2
                    ) AS harga_supplier,
                    (round((harga_exclude + (harga_exclude * n_ppn)),2) * n_budgeting)  AS sub_total,
                    round(
                        CASE 
                            WHEN harga_exclude = 0 
                                THEN NULL 
                            ELSE (harga_exclude + (harga_exclude * n_ppn)) * n_budgeting 
                        END
                    , 2) AS urutan,
                    f_status_budgeting_rp
                FROM (
                        SELECT DISTINCT 
                            c.id,
                            a.i_material,
                            a.e_material_name,
                            a.i_kode_kelompok,
                            CASE
                                WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                                ELSE e.e_satuan_name
                            END AS e_satuan_name,
                            CASE
                                WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                                ELSE c.i_satuan_code_konversi
                            END AS i_satuan_code,
                            /** cek jika material adalah parent dari item tekstil */
                            CASE
                                WHEN c.n_quantity_benang > 0 THEN c.n_quantity_kain
                                    ELSE c.n_budgeting
                            END AS n_sisa,
                            /* c.n_budgeting AS n_sisa, */
                            c.e_remark,
                            c.id_supplier, Round(c.v_price) AS v_price, c.v_price_adj,
                            coalesce(g.id,null) AS id_supplier,
                            coalesce(g.i_supplier,'') AS kode_supplier,
                            coalesce(g.e_supplier_name,'') AS nama_supplier,
                            coalesce(h.n_order,0) as n_min_order,
                            coalesce(h.f_ppn,false) as f_ppn,
                            case when coalesce(h.f_ppn,false) = true then (select n_ppn from public.tr_tax_amount where current_date between d_start and d_finish)
                            else 0 end as n_ppn,
                            coalesce(h.v_price,0) as harga_exclude,
                            CASE
                                WHEN c.n_quantity_benang > 0 THEN c.n_quantity_kain
                                    ELSE c.n_budgeting
                            END AS n_budgeting,
                            /* c.n_budgeting, */
                            CASE 
                                WHEN i.id IS NOT NULL THEN 't' ELSE 'f'
                            END AS f_status_budgeting_rp	        
                        FROM tr_material a
                        INNER join tm_budgeting_item_material c on (a.id = c.id_material)
                        INNER JOIN tm_budgeting d on (d.id = c.id_document)
                        INNER JOIN tr_satuan b on (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
                        LEFT JOIN tr_satuan e ON (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
                        LEFT JOIN tr_supplier g ON (g.i_supplier = a.i_supplier AND a.id_company = g.id_company)
                        LEFT JOIN (
                                    SELECT id_company , i_supplier , i_material, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi 
                                    FROM (
                                            SELECT DISTINCT ON (id_company , i_supplier , i_material, i_satuan_konversi) id 
                                            FROM tr_supplier_materialprice 
                                            WHERE i_status='6' and f_status = true AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                                            ORDER BY id_company , i_supplier , i_material, i_satuan_konversi, d_berlaku DESC
                                    ) AS x
                                    INNER JOIN tr_supplier_materialprice y on (x.id = y.id)      
                        ) as h ON (h.i_supplier = g.i_supplier AND g.id_company = h.id_company  and a.i_material = h.i_material and c.i_satuan_code_konversi = h.i_satuan_konversi)
                        LEFT JOIN (
                                    SELECT a.id, a.id_referensi, a.id_material, b.i_status
                                    FROM tm_budgeting_rp_item a
                                    INNER JOIN tm_budgeting_rp b ON b.id = a.id_document
                                    WHERE b.id_company = $this->id_company AND b.i_status NOT IN ('5', '9')
                        ) i ON i.id_referensi = d.id AND i.id_material = c.id_material
                        WHERE d.id = $id_budgeting_rp
                        /* AND c.n_budgeting > 0 */
                        AND COALESCE(
                                CASE WHEN c.n_quantity_benang > 0 THEN c.n_quantity_kain ELSE c.n_budgeting END
                            , 0) > 0
                ) AS x
                INNER JOIN tr_material b ON b.i_material = x.i_material AND b.id_company = $this->id_company
                WHERE f_status_budgeting_rp = 'f' 
                ORDER BY b.i_kode_group_barang ASC, urutan desc NULLS first
        SQL;

        return $this->db->query($sql, FALSE);
    }


    public function getmaterialbudget_edit($id_budgeting_rp)
    {
        // $sql = <<<SQL
        //     SELECT * ,
        //         CASE 
        //         WHEN f_ppn = true 
        //             THEN 'Include' 
        //             ELSE 'Exclude' 
        //         END AS inex,
        //         (ROUND(harga_supplier, 0) * 
        //                 CASE 
        //                     WHEN n_adjusment = 0 THEN n_quantity_old
        //                     ELSE n_adjusment
        //                 END ) AS sub_total_edit
        //     FROM (
        //         SELECT DISTINCT c.id,
        //                     a.i_material,
        //                     a.e_material_name,
        //                     a.i_kode_kelompok,
        //                     CASE
        //                         WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
        //                         ELSE e.e_satuan_name
        //                     END AS e_satuan_name,
        //                     CASE
        //                         WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
        //                         ELSE c.i_satuan_code_konversi
        //                     END AS i_satuan_code,
        //                     c.n_budgeting AS n_quantity_old,
        //                     c.e_remark,
        //                     c.id_supplier,
        //                     ROUND(c.v_price, 0) AS v_price,
        //                     c.v_price_adj,
        //                     COALESCE(g.id, NULL) AS id_supplier,
        //                     COALESCE(g.i_supplier, '') AS kode_supplier,
        //                     COALESCE(g.e_supplier_name, '') AS nama_supplier,
        //                     COALESCE(c.n_min_order, 0) AS n_min_order,
        //                     COALESCE(c.f_ppn, FALSE) AS f_ppn,
        //                     c.n_ppn,
        //                     c.v_price AS harga_supplier,
        //                     c.n_budgeting_final AS n_adjusment
        //                 FROM tr_material a
        //                 INNER JOIN tm_budgeting_rp_item c ON (a.id = c.id_material)
        //                 INNER JOIN tm_budgeting_rp d ON (d.id = c.id_document)
        //                 INNER JOIN tr_satuan b ON (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
        //                 LEFT JOIN tr_satuan e ON (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
        //                 LEFT JOIN tr_supplier g ON (g.id = c.id_supplier)
        //                 WHERE d.id = $id_budgeting_rp /* AND c.n_budgeting_final > 0 */
        //     ) as x
        //     ORDER BY sub_total_edit desc NULLS first
        // SQL;
        $sql = <<<SQL
                SELECT *,
                    CASE
                        WHEN f_ppn = TRUE THEN 'Include'
                        ELSE 'Exclude'
                    END AS inex,
                    (ROUND(harga_supplier, 0) * 
                        CASE 
                            WHEN n_adjusment = 0 THEN n_quantity_old
                            ELSE n_adjusment
                        END 
                    ) AS sub_total_edit
                FROM (
                        SELECT DISTINCT c.id,
                            a.i_material,
                            a.e_material_name,
                            a.i_kode_kelompok,
                            CASE
                                WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                                ELSE e.e_satuan_name
                            END AS e_satuan_name,
                            CASE
                                WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                                ELSE c.i_satuan_code_konversi
                            END AS i_satuan_code,
                            c.n_budgeting AS n_quantity_old,
                            c.e_remark,
                            c.id_supplier,
                            ROUND(c.v_price, 0) v_price,
                            c.v_price_adj,
                            COALESCE(g.id, NULL) AS id_supplier,
                            COALESCE(g.i_supplier, '') AS kode_supplier,
                            COALESCE(g.e_supplier_name, '') AS nama_supplier,
                            COALESCE(c.n_min_order, 0) AS n_min_order,
                            COALESCE(c.f_ppn, FALSE) AS f_ppn,
                            c.n_ppn,
                            c.v_price AS harga_supplier,
                            c.n_budgeting_final AS n_adjusment
                        FROM tr_material a
                        INNER JOIN tm_budgeting_rp_item c ON (a.id = c.id_material)
                        INNER JOIN tm_budgeting_rp d ON (d.id = c.id_document)
                        INNER JOIN tr_satuan b ON (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
                        LEFT JOIN tr_satuan e ON (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
                        LEFT JOIN tr_supplier g ON (g.id = c.id_supplier)
                        WHERE d.id = $id_budgeting_rp /* AND c.n_budgeting_final > 0 */
                ) AS x
                ORDER BY sub_total_edit DESC NULLS FIRST	
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function datadetail($id_budgeting_rp)
    {
        $sql = <<<SQL
                SELECT *,
                    CASE
                        WHEN f_ppn = TRUE THEN 'Include'
                        ELSE 'Exclude'
                    END AS inex,
                    (ROUND(harga_supplier, 0) * 
                        CASE 
                            WHEN n_adjusment = 0 THEN n_quantity_old
                            ELSE n_adjusment
                        END 
                    ) AS sub_total_edit
                FROM (
                        SELECT DISTINCT c.id,
                            a.i_material,
                            a.e_material_name,
                            a.i_kode_kelompok,
                            CASE
                                WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                                ELSE e.e_satuan_name
                            END AS e_satuan_name,
                            CASE
                                WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                                ELSE c.i_satuan_code_konversi
                            END AS i_satuan_code,
                            c.n_budgeting AS n_quantity_old,
                            c.e_remark,
                            c.id_supplier,
                            ROUND(c.v_price, 0) v_price,
                            c.v_price_adj,
                            COALESCE(g.id, NULL) AS id_supplier,
                            COALESCE(g.i_supplier, '') AS kode_supplier,
                            COALESCE(g.e_supplier_name, '') AS nama_supplier,
                            COALESCE(c.n_min_order, 0) AS n_min_order,
                            COALESCE(c.f_ppn, FALSE) AS f_ppn,
                            c.n_ppn,
                            c.v_price AS harga_supplier,
                            c.n_budgeting_final AS n_adjusment
                        FROM tr_material a
                        INNER JOIN tm_budgeting_rp_item c ON (a.id = c.id_material)
                        INNER JOIN tm_budgeting_rp d ON (d.id = c.id_document)
                        INNER JOIN tr_satuan b ON (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
                        LEFT JOIN tr_satuan e ON (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
                        LEFT JOIN tr_supplier g ON (g.id = c.id_supplier)
                        WHERE d.id = $id_budgeting_rp /* AND c.n_budgeting_final > 0 */
                ) AS x
                ORDER BY sub_total_edit DESC NULLS FIRST	
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function getmaterialprice($i_supplier, $i_material, $d_document, $i_satuan)
    {
        $sql = <<<SQL
            SELECT id_company, i_supplier , i_material, y.v_price as harga_exclude, y.n_order, y.f_ppn, n_ppn, case when f_ppn = true then 'Include' else 'Exclude' end as inex, y.i_satuan_konversi,
            (y.v_price + (y.v_price * n_ppn)) AS harga_supplier 
            FROM (
                select y.*, 
                case when coalesce(f_ppn,false) = true then (
                        select n_ppn from public.tr_tax_amount where current_date between d_start and d_finish
                        )
                        else 0 end as n_ppn 
                from (
                    select DISTINCT ON (a.id_company , a.i_supplier , i_material) a.id 
                    from tr_supplier_materialprice a
                    INNER JOIN tr_supplier b ON (b.i_supplier = a.i_supplier AND a.id_company = b.id_company)
                    where i_status='6' and (d_akhir is null or d_akhir >= current_date) 
                        and d_berlaku <= current_date and a.f_status = true and a.id_company = '$this->company' 
                        and b.id = '$i_supplier' 
                        AND i_material = '$i_material'
                        AND a.i_satuan_konversi = '$i_satuan'
                    ORDER BY a.id_company , a.i_supplier , i_material, d_berlaku desc
                ) as x
                inner join tr_supplier_materialprice y on (x.id = y.id)
            ) as y
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_pp');
        return $this->db->get()->row()->id + 1;
    }

    // public function changestatus($id,$istatus)
    // {
    //     if ($istatus=='3' || $istatus== '6') {
    //         $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
    // from tm_pp a
    // inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
    // where a.id = '$id'
    // group by 1,2", FALSE)->row();
    //         if ($istatus == '3') {
    //         	if ($awal->i_approve_urutan - 1 == 0 ) {
    //         		$data = array(
    //                  'i_status'  => $istatus,
    //                 );
    //         	} else {
    //         		$data = array(
    //                  'i_approve_urutan'  => $awal->i_approve_urutan - 1,
    //                 );
    //         	}
    //         	$this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
    //         } else if ($istatus == '6'){
    //         	if ($awal->i_approve_urutan + 1 > $awal->n_urut ) {
    //                 $query = $this->db->query("SELECT f_budgeting, d_pp FROM tm_pp WHERE id = '$id' ", FALSE);
    //                 if ($query->num_rows()>0) {
    //                     $budgeting = $query->row()->f_budgeting;
    //                     $iperiode  = date('Ym', strtotime($query->row()->d_pp));
    //                     if ($budgeting=='t') {
    //                         $getitem = $this->db->query("SELECT i_material, n_quantity FROM tm_pp_item WHERE id_pp = '$id' ", FALSE);
    //                         if ($getitem->num_rows()>0) {
    //                             foreach ($getitem->result() as $key) {
    //                                 $this->db->query("UPDATE
    //                                     tm_budgeting_item_material x
    //                                 SET
    //                                     n_budgeting_sisa = n_budgeting_sisa - $key->n_quantity
    //                                 FROM
    //                                     tm_budgeting y,
    //                                     tr_material z
    //                                 WHERE
    //                                     y.id = x.id_document
    //                                     AND x.id_material = z.id
    //                                     AND to_char(y.d_document, 'YYYYmm') = '$iperiode'
    //                                     AND z.i_material = '$key->i_material' ", FALSE);
    //                             }
    //                         }
    //                     }
    //                 }
    //         		$data = array(
    //                  'i_status'  => $istatus,
    //                  'i_approve_urutan'  => $awal->i_approve_urutan + 1,
    //                     'e_approve' => $this->session->userdata('username'),
    //                     'd_approve' => date('Y-m-d'),
    //                 );
    //         	} else {
    //         		$data = array(
    //                  'i_approve_urutan'  => $awal->i_approve_urutan + 1,
    //                 );
    //         	}
    //             $now = date('Y-m-d');
    //         	$this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
    // 	('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_pp');", FALSE);
    //         }
    //     }
    //     /* if ($istatus=='6') {
    //         $query = $this->db->query("SELECT f_budgeting, d_pp FROM tm_pp WHERE id = '$id' ", FALSE);
    //         if ($query->num_rows()>0) {
    //             $budgeting = $query->row()->f_budgeting;
    //             $iperiode  = date('Ym', strtotime($query->row()->d_pp));
    //             if ($budgeting=='t') {
    //                 $getitem = $this->db->query("SELECT i_material, n_quantity FROM tm_pp_item WHERE id_pp = '$id' ", FALSE);
    //                 if ($getitem->num_rows()>0) {
    //                     foreach ($getitem->result() as $key) {
    //                         $this->db->query("UPDATE
    //                             tm_budgeting_item_material x
    //                         SET
    //                             n_budgeting_sisa = n_budgeting_sisa - $key->n_quantity
    //                         FROM
    //                             tm_budgeting y,
    //                             tr_material z
    //                         WHERE
    //                             y.id = x.id_document
    //                             AND x.id_material = z.id
    //                             AND to_char(y.d_document, 'YYYYmm') = '$iperiode'
    //                             AND z.i_material = '$key->i_material' ", FALSE);
    //                     }
    //                 }
    //             }
    //             $data = array(
    //                 'i_status'  => $istatus,
    //                 'e_approve' => $this->session->userdata('username'),
    //                 'd_approve' => date('Y-m-d'),
    //             );
    //         }else{
    //             $data = array(
    //                 'i_status'  => $istatus,
    //                 'e_approve' => $this->session->userdata('username'),
    //                 'd_approve' => date('Y-m-d'),
    //             );
    //         }
    //     } */else{
    //         $data = array(
    //             'i_status'  => $istatus,
    //         );
    //     }
    //     $this->db->where('id', $id);
    //     $this->db->update('tm_pp', $data);
    // }

    public function dataheader($id)
    {
        $sql = <<<SQL
            SELECT
                a.*,
                b.e_bagian_name,
                to_char(to_date(d.periode, 'yyyymm'), 'FMMonth YYYY') AS periode,
                ai.total
            FROM tm_budgeting_rp a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            INNER JOIN tm_budgeting c ON c.id = a.id_referensi
            INNER JOIN tm_forecast_produksi d ON d.id = c.id_referensi 
            INNER JOIN (
                            SELECT id_document, sum(n_budgeting * ROUND(v_price, 0)) AS total
                            FROM tm_budgeting_rp_item
                            WHERE id_company = '$this->company'
                            GROUP BY 1 
                ) ai ON a.id = ai.id_document
            WHERE  a.id = $id
        SQL;

        return $this->db->query($sql, FALSE);
    }

    // public function datadetail($id)
    // {
    //     $this->db->select('a.*, b.e_material_name, c.e_satuan_name, d.i_supplier, d.e_supplier_name');
    //     $this->db->from('tm_budgeting_item_material a');
    //     $this->db->join('tr_material b','b.i_material = a.i_material AND a.id_company = b.id_company','inner');
    //     $this->db->join('tr_satuan c','c.i_satuan_code = a.i_satuan_code AND a.id_company = c.id_company', 'inner');
    //     $this->db->join('tr_supplier d','d.id = a.id_supplier AND a.id_company = d.id_company', 'left');
    //     $this->db->where('a.id_document',$id);
    //     $this->db->order_by('b.e_material_name','ASC');
    //     return $this->db->get();
    // }

    // public function updateheader($id,$ibagian,$ipp,$dpp,$dbp,$remark)
    // {
    //     $data = array(
    //         'id'                => $id,
    //         'i_pp'              => $ipp,
    //         'd_pp'              => $dpp,
    //         'd_batas_pengiriman'=> $dbp,
    //         'i_bagian'          => $ibagian,
    //         'i_status'          => 1,
    //         'e_remark'          => $remark,
    //         'd_update'          => current_datetime(),
    //     );
    //     $this->db->where('id',$id);
    //     $this->db->update('tm_pp', $data);
    // }

    public function deletedetail($id)
    {
        $this->db->where('id_pp', $id);
        $this->db->delete('tm_pp_item');
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function insertheader($id_company, $i_bagian = null, $i_document, $date, $id_budgeting, $e_remark = '')
    {
        if ($i_bagian == null) {
            /** get default bagian PPIC */
            $i_bagian = $this->get_default_PPIC($id_company);
        }

        $username = $this->session->userdata('username');

        $data = [
            'id_company' => $id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $date,
            'id_referensi' => $id_budgeting,
            'e_remark' => $e_remark,
            'i_status' => 1,
            'e_username_created' => $username
        ];
        $this->db->insert('tm_budgeting_rp', $data);
    }

    public function insertdetail(
        $id_company,
        $id_document,
        $id_referensi,
        $id_material,
        $n_kebutuhan,
        $n_mutasi,
        $n_budgeting,
        $n_budgeting_sisa,
        $i_satuan_kode_konversi,
        $e_remark,
        $persen_up,
        $n_estimasi,
        $n_op_sisa,
        $id_supplier,
        $v_price,
        $v_price_adj,
        $n_budgeting_perhitungan,
        $n_acc_pelengkap,
        $f_ppn,
        $n_ppn,
        $n_min_order,
        $n_budgeting_final
    ) {
        $data = [
            'id_company' => $id_company,
            'id_document' => $id_document,
            'id_referensi' => $id_referensi,
            'id_material' => $id_material,
            'n_kebutuhan' => $n_kebutuhan,
            'n_mutasi' => $n_mutasi,
            'n_budgeting' => $n_budgeting,
            'n_budgeting_sisa' => $n_budgeting_sisa,
            'i_satuan_kode_konversi' => $i_satuan_kode_konversi,
            'e_remark' => $e_remark,
            'persen_up' => $persen_up,
            'n_estimasi' => $n_estimasi,
            'n_op_sisa' => $n_op_sisa,
            'id_supplier' => $id_supplier,
            'v_price' => $v_price,
            'v_price_adj' => $v_price_adj,
            'n_budgeting_perhitungan' => $n_budgeting_perhitungan,
            'n_acc_pelengkap' => $n_acc_pelengkap,
            'f_ppn' => $f_ppn,
            'n_ppn' => $n_ppn,
            'n_min_order' => $n_min_order,
            'n_budgeting_final' => $n_budgeting_final
        ];
        $this->db->insert('tm_budgeting_rp_item', $data);
    }

    public function insert_select($id_document, $id_item, $id_supplier, $harga_sup, $e_remark, $v_price_include = 0, $v_price_exclude = 0)
    {
        $sql = <<<SQL
                INSERT INTO produksi.tm_budgeting_rp_item (
                    id_company, id_document, id_referensi, id_material, n_kebutuhan, n_mutasi, n_budgeting, n_budgeting_sisa,
                    i_satuan_code_konversi, e_remark, persen_up, n_estimasi, n_op_sisa, id_supplier, v_price, v_price_adj, 
                    n_budgeting_perhitungan, n_acc_pelengkap, f_ppn, n_ppn, n_min_order, n_budgeting_final,
                    v_price_include, v_price_exclude
                )
                SELECT
                    a.id_company, $id_document, a.id_document, id_material, n_kebutuhan, n_mutasi, n_budgeting, n_budgeting_sisa,
                    i_satuan_code_konversi, '$e_remark', persen_up, n_estimasi, n_op_sisa, $id_supplier, $harga_sup, v_price_adj, 
                    n_budgeting_perhitungan, n_acc_pelengkap, f_ppn, n_ppn, n_min_order, n_budgeting_final,
                    $v_price_include, $v_price_exclude
                FROM tm_budgeting_item_material a
                INNER JOIN tm_budgeting b ON b.id = a.id_document
                WHERE a.id = $id_item
        SQL;

        return $this->db->query($sql);
    }

    public function generate_nomor_dokumen($tanggal, $i_bagian = 'PPIC')
    {
        $kode = 'BGTR';

        /** reformat tanggal dd-mm-yyyy ke yyyy-mm-dd */
        $_tanggal = date('Y-m-d', strtotime($tanggal));

        $id_company = $this->session->userdata('id_company');

        $e_periode = date('Y-m', strtotime($_tanggal));
        $where_tanggal = " AND to_char(d_document, 'yyyy-mm') = '$e_periode'";
        $periode = date('ym', strtotime($tanggal));

        $sql = <<<SQL
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
            FROM tm_budgeting_rp a
            WHERE /* i_bagian = '$i_bagian' AND */ id_company = '$id_company'
                $where_tanggal
                AND i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $count);

        return $generated;
    }

    public function get_default_PPIC($id_company)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id_company = $id_company AND i_type = '05' AND f_status = 't' ORDER BY 1 DESC LIMIT 1";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return $query->row()->i_bagian;
        }

        return '';
    }

    public function get_supplier_material_price($id_supplier, $i_material)
    {
        $sql = <<<SQL
            SELECT b.i_type_pajak, COALESCE(c.n_ppn, 11) n_ppn, a.* 
            FROM tr_supplier_materialprice a
            INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company 
            INNER JOIN public.tr_tax_amount c ON a.d_berlaku BETWEEN c.d_start AND c.d_finish 
            WHERE b.id = $id_supplier AND a.i_material = '$i_material' 
            ORDER BY a.d_berlaku DESC LIMIT 1;
        SQL;

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
