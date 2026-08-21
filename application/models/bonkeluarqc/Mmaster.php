<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $id_company  = $this->session->userdata('id_company');

        $where = "";
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND d_keluar_qc BETWEEN '$dfrom' AND '$dto' ";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $session_i_departement = $this->session->userdata('i_departement');
        $session_id_company = $this->session->userdata('id_company');
        $session_username = $this->session->userdata('username');
        $TYPE_WIP = '23';
        $sql = "WITH CTE AS ( SELECT DISTINCT a.id AS no,
                    a.id,
                    a.i_keluar_qc,
                    to_char(a.d_keluar_qc, 'dd-mm-yyyy') as d_keluar_qc,
                    a.i_tujuan,
                    ab.e_bagian_name,
                    concat(b.e_bagian_name, ' - ', c2.name) e_bagian_tujuan,
                    cc.e_jenis_name,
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
                    '$folder' AS folder,
                    CASE
                        WHEN mm.id IS NOT NULL THEN TRUE
                        ELSE FALSE
                    END AS is_om_valid,
                    a.f_printed, a.n_print
        FROM tm_keluar_qc a
        JOIN tr_bagian b ON (
                a.i_tujuan = b.i_bagian AND a.id_company_tujuan = b.id_company
            )
        JOIN tr_bagian ab ON (
                ab.i_bagian = a.i_bagian AND a.id_company = ab.id_company AND ab.i_type = '$TYPE_WIP'
            )
        JOIN tr_status_document c ON a.i_status = c.i_status
        JOIN tr_jenis_barang_keluar cc ON cc.id = a.id_jenis_barang_keluar
        LEFT JOIN tr_menu_approve f ON (
                a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu'
            )
        LEFT JOIN public.tr_level l ON f.i_level = l.i_level
        LEFT JOIN public.company c2 ON c2.id = a.id_company_tujuan
        LEFT JOIN public.tm_menu gg ON
            (gg.i_menu = '$i_menu')
        LEFT JOIN (
            SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
            FROM tm_closing a
            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
            WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
        ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_keluar_qc, 'yyyymm'))
        LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND 'tm_keluar_qc' = mm.table_name AND mm.i_status = '6'
        WHERE a.id_company = '$id_company'
        AND a.i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$session_i_departement'
                    AND id_company = '$session_id_company'
                    AND username = '$session_username'
            )
        AND a.i_status <> '5' $where
        ORDER BY a.id DESC
        )
        SELECT no, id, i_keluar_qc, d_keluar_qc, i_tujuan, e_bagian_name, e_bagian_tujuan, e_jenis_name, e_remark, id_company, i_status, e_status_name,
            i_bagian, label_color, i_level, e_level_name, id_closing, dfrom, dto, i_menu, folder, is_om_valid, f_printed, n_print
        FROM CTE
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        ";

        // var_dump($sql); die();

        $datatables->query($sql, false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            $id_closing = $data['id_closing'];
            $f_printed = $data['f_printed'];
            $n_print = $data['n_print'];
            $i_document = $data['i_keluar_qc'];
            $i_status = $data['i_status'];

            $label = '';
            $text  = '';

            if ($id_closing === null) {
                $is_sj = (strpos(strtolower($i_document), 'sj') !== false) ? true : false;
                $printed = ($f_printed == 't');

                if ($is_sj) {
                    if ($is_om_valid) {
                        $label = 'danger';
                        $text  = 'Belum';
                        if ($printed) {
                            $label = 'info';
                            $text  = "Sudah {$n_print}X";
                        }
                    } else {
                        $label = 'primary';
                        $text  = 'Menunggu OM Final Approve';
                    }
                } else {
                    if ($printed) {
                        $label = 'info';
                        $text  = "Sudah {$n_print}X";
                    } else {
                        $label = 'danger';
                        $text  = 'Belum';
                    }
                }
                // batal
                if ($i_status == '9' || $i_status == '4') {
                    $label = '';
                    $text = '';
                }
            } else {
                $label = 'inverse';
                $text  = 'Closing';
            }

            return "<span class=\"label label-{$label} label-rouded\">{$text}</span>";
        });

        $datatables->add('action', function ($data) {
            $id           = trim($data['id']);
            $ibagian      = $data['i_bagian'];
            $i_status     = trim($data['i_status']);
            $itujuan      = trim($data['i_tujuan']);
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_menu       = $data['i_menu'];
            $i_level      = $data['i_level'];
            $id_closing      = $data['id_closing'];
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            $i_document = $data['i_keluar_qc'];

            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg mr-2 text-success'></i></a>";
            }
            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15' || $i_status == '17')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-check-box fa-lg mr-2 text-primary'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                }
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $is_sj = (strpos(strtolower($i_document), "sj") !== false) ? true : false;
                    if ($is_sj) {
                        if ($is_om_valid) {
                            $data .= "<a href=\"" . base_url($folder . '/cform/cetak_sheet/' . encrypt_url($id)) . "\" title='Checklist Sheet' target='_blank'><i class='ti-printer text-warning mr-2 fa-lg'></i></a>";
                            $data .= "<a href=\"#\" title='Cetak STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$ibagian\"); return false;'><i class='ti-printer text-primary fa-lg mr-2'></i></a>";
                        }
                    } else {
                        $data .= "<a href=\"" . base_url($folder . '/cform/cetak_sheet/' . encrypt_url($id)) . "\" title='Checklist Sheet' target='_blank'><i class='ti-printer text-warning mr-2 fa-lg'></i></a>";
                        $data .= "<a href=\"#\" title='Cetak STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$ibagian\"); return false;'><i class='ti-printer text-primary fa-lg mr-2'></i></a>";
                    }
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
        $datatables->hide('is_om_valid');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');

        return $datatables->generate();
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
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement, a.id_type_makloon
            FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
            AND a.i_type IN ('$this->I_TYPE_FINISHING')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_keluar_qc');
        $this->db->from('tm_keluar_qc');
        $this->db->where('i_keluar_qc', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function jeniskeluar()
    {
        return $this->db->get("tr_jenis_barang_keluar");
    }

    public function generate_nomor_dokumen($bagian, $tujuan, $tanggal)
    {
        $tanggal = date('Y-m-d', strtotime($tanggal));
        $periode = date('ym', strtotime($tanggal));

        $id_company = $this->id_company;

        $array_tujuan = explode('|', $tujuan);
        $id_company_tujuan = $array_tujuan[0];
        $i_bagian_tujuan = $array_tujuan[1];

        $kode = 'STB';
        $where = "AND id_company_tujuan = '$id_company_tujuan'";

        $bagian_tujuan = $this->get_bagian($i_bagian_tujuan, $id_company_tujuan);
        if ($id_company_tujuan != $id_company or $bagian_tujuan->id_kategori_jahit == 2) {
            $kode = 'SJ';
            $where = "AND NOT id_company_tujuan = '$id_company'";
        }

        $sql = "SELECT MAX(CAST(SUBSTRING(i_keluar_qc FROM '-([0-9]+)$') AS integer)) AS count
                    FROM tm_keluar_qc tkq
                    WHERE i_bagian = '$bagian'
                    AND id_company = $this->id_company
                    AND to_char(d_keluar_qc, 'yymm') = '$periode'
                    AND i_status <> '5'
                    AND i_keluar_qc LIKE '%$kode%'";

        // var_dump($sql); die();

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $count);

        return $generated;
    }

    public function runningnumber($thbl, $tahun, $ibagian, $itujuan)
    {
        //var_dump($thbl);
        $id_company = $this->id_company;
        $cek = $this->db->query("
        SELECT
            a.i_bagian,
            b.e_no_doc as kode
        FROM
            tr_tujuan_menu a
        INNER JOIN
            tr_kategori_jahit b
            ON (b.id = a.id_kategori)
        WHERE
            id_company = '$id_company'
            AND a.i_menu = '$this->i_menu'
            AND i_bagian = '$itujuan'
        ");

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STB';
        }
        $count = strlen($kode);
        $start = $count + 2;
        $sub   = $count + 7;
        $query  = $this->db->query("
            SELECT
                max(substring(i_keluar_qc, $sub, 6)) AS max
            FROM
                tm_keluar_qc
            WHERE to_char (d_keluar_qc, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND i_tujuan = '$itujuan'
            AND id_company = '$id_company'
            AND substring(i_keluar_qc, 1, $count) = '$kode'
            AND substring(i_keluar_qc, $start, 2) = substring('$thbl', 1, 2)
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_qc');
        return $this->db->get()->row()->id + 1;
    }

    public function runningiditem()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_qc_item');
        return $this->db->get()->row()->id;
    }

    public function tujuan($i_menu, $idcompany)
    {
        /** cek
         *
        $sql = "SELECT b.name, a.id, a.i_bagian, a.id_company, a.e_bagian_name
        FROM tr_bagian a
        INNER JOIN public.company b ON (b.id = a.id_company)
        WHERE a.f_status = 't' AND a.i_type = '12' AND b.f_status = 't' AND b.i_apps = '2'
        AND (
        SELECT array_agg(id) FROM tr_type_makloon
        WHERE e_type_makloon_name ILIKE '%makloon packing%'
        ) && a.id_type_makloon
        ORDER BY 1,5";
         *
         */

        /** query tujuan menu current company semua bagian */
        $sql_company_internal = "SELECT
                        c.name,
                        a.*,
                        b.e_bagian_name
                    FROM
                        tr_tujuan_menu a
                    JOIN tr_bagian b ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company
                    JOIN public.company c ON c.id = a.id_company
                    WHERE
                        a.i_menu = '$i_menu'
                        AND a.id_company = '$idcompany'
                ";

        /** query tujuan menu external company bagian packing only */
        $PACKING = 12;
        $JAHIT_JAB = 10;
        $sql_company_external = "SELECT
                        c.name,
                        a.*,
                        b.e_bagian_name
                    FROM
                        tr_tujuan_menu a
                    JOIN tr_bagian b ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company AND f_status = 't'
                    JOIN public.company c ON c.id = a.id_company
                    WHERE
                        a.i_menu = '$i_menu'
                        AND NOT a.id_company = '$idcompany'
                        AND (b.i_type = '$PACKING' OR b.i_type = '$JAHIT_JAB')
                        AND (
                                SELECT array_agg(id)
                                FROM tr_type_makloon
                                WHERE f_packing = 't'
                            ) && b.id_type_makloon";


        // TODO: Testing kirim ke JKN
        $JAHIT = 10;
        $sql_testing_JKN = "SELECT
                                c.name,
                                a.*,
                                b.e_bagian_name
                            FROM
                                tr_tujuan_menu a
                            JOIN tr_bagian b ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company AND f_status = 't'
                            JOIN public.company c ON c.id = a.id_company
                            WHERE
                                a.i_menu = '$i_menu'
                                AND a.id_company = '21'
                                AND b.i_type = '$JAHIT'";
        // TODO: Testing kirim ke JKN

        $sql = "WITH CTE AS ($sql_company_internal UNION $sql_company_external UNION $sql_testing_JKN) SELECT * FROM CTE ORDER BY CASE WHEN id_company = $idcompany THEN 1 END ASC, name";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function tujuan_by_type()
    {
        $sql = <<<SQL
            SELECT a.id_company, b.name, a.i_bagian, a.e_bagian_name
            FROM tr_bagian a
            INNER JOIN public.company b ON b.id = a.id_company
            WHERE a.i_type IN ('$this->I_TYPE_PACKING', '$this->I_TYPE_GUDANG_JADI')
                AND a.f_status = 't' AND a.f_hidden = FALSE
            ORDER BY CASE WHEN id_company = $this->id_company THEN 1 END ASC, name;
        SQL;

        return $this->db->query($sql);
    }

    public function dataproduct($cari)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                    SELECT
                                        a.id,
                                        a.i_product_base,
                                        a.e_product_basename,
                                        a.i_color,
                                        b.e_color_name,
                                        s.e_size_name AS e_size_remark
                                    FROM tr_product_base a
                                    INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    LEFT JOIN tr_size s ON s.id = a.id_size
                                    WHERE
                                        a.id_company = '$idcompany' AND a.f_status = TRUE
                                        AND a.f_hidden = 'f'
                                    AND
                                        (upper(a.i_product_base) LIKE '%$cari%'
                                        OR upper(a.e_product_basename) LIKE '%$cari%')
                                ", FALSE);
    }

    /*----------  CARI REMARK  ----------*/

    public function marker($cari, $id_product_wip)
    {
        $idcompany = $this->session->userdata("id_company");

        $sql = "SELECT DISTINCT a.id_marker, b.e_marker_name
                FROM tr_polacutting_new a
                INNER JOIN tr_marker b ON (b.id = a.id_marker)
                INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
                INNER JOIN tr_product_base d ON (d.id = c.id_product_base)
                WHERE a.id_company = '$idcompany'
                    AND a.f_status = 't'
                    AND d.id = '$id_product_wip'
                    AND b.e_marker_name ILIKE '%$cari%'";

        return $this->db->query($sql, false);
    }

    public function getproduct($eproduct)
    {
        return $this->db->query("SELECT
                a.id as id_product,
                a.i_product_base,
                a.e_product_basename,
                b.id as id_color,
                a.i_color,
                b.e_color_name,
                s.e_size_name AS e_size_remark
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color AND a.id_company = b.id_company)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.id_company = '$this->id_company' AND a.f_status = TRUE
            AND
                a.id = '$eproduct'", FALSE);
    }

    public function getproduct_bundling($eproduct, $ibagian, $dbonk)
    {
        $idcompany = $this->session->userdata("id_company");
        $periode = date('Ym');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        if ($dbonk) {
            $periode = formatYm($dbonk);
            $dfrom = date('Y-m-01', strtotime($dbonk));
            $dto = date('Y-m-d', strtotime($dbonk));
        }

        return $this->db->query("SELECT
                ab.id as id_product,
                ab.i_product_base,
                ab.e_product_basename,
                b.id as id_color,
                ab.i_color,
                b.e_color_name,
                s.e_size_name AS e_size_remark,
                a.n_qty,
                f.n_saldo_akhir AS n_qty_stock_penyusun,
                f.n_saldo_akhir_repair AS n_qty_stock_penyusun_repair
            FROM tr_product_bundling_item a
            INNER JOIN tr_product_bundling aa ON (aa.id = a.id_product_bundling)
            INNER JOIN tr_product_base ab on (ab.id = a.id_product_base and ab.id_company = $idcompany)
            INNER JOIN tr_color b ON (b.i_color = ab.i_color AND ab.id_company = b.id_company)
            LEFT JOIN tr_size s ON s.id = ab.id_size
            LEFT JOIN produksi.f_mutasi_wip(
                $idcompany, '$periode', '9999-09-09', '9999-09-09', '$dfrom', '$dto', '$ibagian'
            ) f ON (f.id_product_base = a.id_product_base)
            WHERE aa.id_product_base= '$eproduct' AND aa.f_status = TRUE;", FALSE);
    }

    public function getproduct_material($eproduct, $emarker, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        // if ($this->id_company == '12' or $this->id_company == '6') {
        //     $bagian = 'PL001';
        // } else {
        //     $bagian = 'AKP001';
        // }

        /** ambil semua stok dari bagian ber-tipe aksesoris packing (03) */
        /* $allBagianAksPacking = $this->get_all_bagian_by_type($this->id_company, '03');

        $templates = [];
        foreach ($allBagianAksPacking->result() as $aksPacking) {
            $templates[] = <<<SQL
            SELECT
                e.id,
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
                ($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$aksPacking->i_bagian')
            ) s ON (s.id_material = e.id)
            WHERE
                a.id_company = '$this->id_company'
                AND ( e.i_kode_group_barang = 'GRB0004' OR (d.f_jahit = 't' AND d.f_packing = 't'))
                AND a.id = '$eproduct' and d.id_marker = '$emarker'
            SQL;
        }

        $join_template = join(" UNION ALL ", $templates);

        $sql = <<<SQL
        WITH CTE AS ($join_template)
        SELECT id, i_material, e_material_name, e_satuan_name, n_kebutuhan, sum(n_stock) AS n_stock
        FROM CTE
        GROUP BY 1, 2, 3, 4, 5
        SQL; */

        $sql = <<<SQL
        WITH CTE AS (
            SELECT
                e.id,
                e.i_material,
                e.e_material_name,
                f.e_satuan_name,
                round(1 / d.v_set * d.v_gelar,4) AS n_kebutuhan,
                coalesce(s.n_saldo_akhir,0) AS n_stock
            FROM tr_product_base a
            INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
            INNER JOIN tr_product_wip c ON c.id_product_base = a.id
            INNER JOIN tr_polacutting_new d ON (d.id_product_wip = c.id)
            INNER JOIN tr_material e ON (e.id = d.id_material)
            INNER JOIN tr_satuan f ON (f.i_satuan_code = e.i_satuan_code AND e.id_company = f.id_company)
            LEFT JOIN (
                SELECT id_material, n_saldo_akhir FROM f_mutasi_material_finishing
                ($this->id_company, '$periode', '9999-09-09', '9999-09-09', '$jangkaawal', '$today', '$ibagian')
            ) s ON (s.id_material = e.id)
            WHERE
                c.id_company = '$this->id_company'
                AND d.f_packing = 't'
                AND a.id = '$eproduct' and d.id_marker = '$emarker'
        )
        SELECT id, i_material, e_material_name, e_satuan_name, n_kebutuhan, sum(n_stock) AS n_stock
        FROM CTE
        GROUP BY 1, 2, 3, 4, 5
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function getproduct_material_old($eproduct, $emarker)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        if ($this->id_company == '12' or $this->id_company == '6') {
            $bagian = 'PL001';
        } else {
            $bagian = 'AKP001';
        }

        return $this->db->query("SELECT
                e.id,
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
                ($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$bagian', '6', '')
            ) s ON (s.id_material = e.id)
            WHERE
                a.id_company = '$this->id_company'
                /* AND ( e.i_kode_group_barang = 'GRB0004' OR (d.f_jahit = 't' AND d.f_packing = 't')) */
                AND d.f_packing = 't'
                AND a.id = '$eproduct' and d.id_marker = '$emarker'", FALSE);
    }

    public function getstok($idproduct, $ibagian)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        if (date('Y-m-01') == date('Y-m-d')) {
            $jangkaawal = '9999-09-09';
            $jangkaakhir = '9999-09-09';
        } else {
            $jangkaawal = date('Y-m-01');
            $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        }

        $jangkaawal = '9999-09-09';
        $jangkaakhir = '9999-09-09';
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        $periode = date('Ym');

        $sql = "SELECT DISTINCT a.id,
                    /* CASE
                    WHEN c.saldo_akhir IS NULL THEN 0
                    WHEN c.saldo_akhir < 0 THEN 0 ELSE c.saldo_akhir
                    END AS saldo_akhir, */
                    coalesce(CASE
                        WHEN c.n_saldo_akhir IS NULL THEN 0
                        WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
                    END,0) AS saldo_akhir,
                    CASE
                        WHEN c.n_saldo_akhir_repair IS NULL THEN 0
                        WHEN c.n_saldo_akhir_repair < 0 THEN 0 ELSE c.n_saldo_akhir_repair
                    END AS saldo_akhir_repair
                FROM tr_product_base a
                INNER JOIN tr_color b ON (
                                        a.i_color = b.i_color AND a.id_company = b.id_company
                                        )
                LEFT JOIN (
                            SELECT * FROM produksi.f_mutasi_wip(
                                                        $idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$dto', '$ibagian'
                                                        )
                        ) c ON (
                                c.id_product_base = a.id AND c.id_company = '$idcompany'
                                )
                WHERE a.id = '$idproduct'
                    AND a.id_company = '$idcompany'
                    AND a.f_status = 't'
                    AND b.f_status = 't'
                ORDER BY a.id ASC";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    /**
     *  Menggabungkan semua jumlah stok berdasarkan tipe bagian
     *  tidak hanya bagian yang jadi parameter saja
     *
     */
    public function getstok_by_tipe_bagian($idproduct, $ibagian)
    {
        $idcompany = $this->session->userdata('id_company');

        $results = [];

        /** ambil semua bagian lainnya yang setipe dari $ibagian */
        $sql = <<<SQL
        SELECT b2.* FROM tr_bagian b1
        INNER JOIN tr_bagian b2 ON b2.i_type = b1.i_type AND b2.id_company = b1.id_company
            AND b2.f_status = 't'
        WHERE b1.i_bagian = '$ibagian' AND b1.id_company = '$idcompany'
        SQL;

        $query = $this->db->query($sql);
        foreach ($query->result() as $bagian) {
            $results[] = $this->getstok($idproduct, $bagian->i_bagian);
        }

        $saldo_akhir = 0;
        $saldo_akhir_repair = 0;

        foreach ($results as $result) {
            $saldo_akhir += $result->row()->saldo_akhir;
            $saldo_akhir_repair += $result->row()->saldo_akhir_repair;
        }

        return [
            'id' => $idproduct,
            'saldo_akhir' => $saldo_akhir,
            'saldo_akhir_repair' => $saldo_akhir_repair
        ];
    }

    public function insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark, $id_company_tujuan, $id_type_makloon = null)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_company'        => $idcompany,
            'id'                => $id,
            'i_keluar_qc'       => $ibonk,
            'd_keluar_qc'       => $datebonk,
            'i_bagian'          => $ibagian,
            'i_tujuan'          => $itujuan,
            'e_remark'          => $eremark,
            'd_entry'           => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'id_company_tujuan' => $id_company_tujuan
        );
        if ($id_type_makloon != null) {
            $data['id_type_makloon'] = $id_type_makloon;
        }
        $this->db->insert('tm_keluar_qc', $data);
    }

    public function insertdetail($id, $iproduct, $imarker, $icolor, $nqtyproduct, $edesc, $i_kode_jasa = null)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_keluar_qc'      => $id,
            'id_product'        => $iproduct,
            'id_marker'        => $imarker,
            'id_color'          => $icolor,
            'n_quantity_product' => $nqtyproduct,
            'n_sisa'            => $nqtyproduct,
            'id_company'        => $idcompany,
            'e_remark'          => $edesc,
        );
        if ($i_kode_jasa != null) {
            $data['i_kode_jasa'] = $i_kode_jasa;
        };
        $this->db->insert('tm_keluar_qc_item', $data);
    }

    public function insertbundling($id, $iditem, $iproduct, $nqtyproduct)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_keluar_qc' => $id,
            'id_keluar_qc_item'      => $iditem,
            'id_product'        => $iproduct,
            'n_quantity_bundling' => $nqtyproduct,
            'id_company'        => $idcompany,
            'n_quantity_bundling_kirim' => $nqtyproduct,
        );
        $this->db->insert('tm_keluar_qc_bundling', $data);
    }

    public function cek_data($id, $idcompany)
    {
        $sql = "SELECT a.id,
                    a.i_keluar_qc,
                    to_char(a.d_keluar_qc, 'dd-mm-yyyy') as d_keluar_qc,
                    a.i_bagian,
                    a.i_tujuan,
                    a.i_status,
                    a.e_remark,
                    a.id_jenis_barang_keluar,
                    e_jenis_name,
                    a.id_company_tujuan,
                    a.e_remark_scan,
                    bb.e_bagian_name AS e_bagian_name_tujuan,
                    c.short AS i_tujuan_short,
                    d.id AS id_type_makloon, REPLACE(d.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name
                FROM tm_keluar_qc a
                INNER JOIN tr_jenis_barang_keluar b ON (b.id = a.id_jenis_barang_keluar)
                INNER JOIN tr_bagian bb ON bb.i_bagian = a.i_tujuan AND bb.id_company = a.id_company_tujuan
                INNER JOIN public.company c ON c.id = bb.id_company
                LEFT JOIN tr_type_makloon d ON d.id = a.id_type_makloon
                WHERE a.id = '$id' AND a.id_company = '$idcompany'";

        return $this->db->query($sql, FALSE);
    }

    public function cek_data_print($id, $idcompany)
    {
        $sql = "SELECT a.id,
                    a.i_keluar_qc AS i_document,
                    to_char(a.d_keluar_qc, 'dd-mm-yyyy') as date_document,
                    a.i_bagian,
                    a.i_tujuan,
                    a.i_status,
                    a.e_remark,
                    a.id_jenis_barang_keluar,
                    e_jenis_name,
                    a.id_company_tujuan,
                    tb.e_bagian_name,
                    tb2.e_bagian_name AS e_bagian_receive_name,
                    c2.name AS e_company_receive_name,
                    a.id show_as_product,
                    mm.i_document AS i_document_om
                FROM tm_keluar_qc a
                INNER JOIN tr_jenis_barang_keluar b ON (b.id = a.id_jenis_barang_keluar)
                INNER JOIN tr_bagian tb ON tb.i_bagian = a.i_bagian AND tb.id_company = a.id_company
                INNER JOIN tr_bagian tb2 ON tb2.i_bagian = a.i_tujuan AND tb2.id_company = a.id_company_tujuan
                INNER JOIN public.company c2 ON c2.id = a.id_company_tujuan
                LEFT  JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND mm.table_name = 'tm_keluar_qc' AND mm.i_status = '6'
                WHERE a.id = '$id' AND a.id_company = '$idcompany'";

        return $this->db->query($sql, FALSE);
    }

    public function cek_data_detail_print($id, $id_company = null)
    {
        $sql = "SELECT tkqi.id, 0 AS id_bundling, tpb.i_product_base i_product_wip,
                    concat(tpb.e_product_basename, ' - ', tc.e_color_name, ' ', ss.e_remark) AS e_product_basename,
                    tpb.i_satuan_code, tkqi.e_remark,
                    tkqi.n_quantity_product AS n_quantity, 'M' AS status, c.count AS count_bundling,
                    e_satuan_name
                FROM tm_keluar_qc tkq
                INNER JOIN tm_keluar_qc_item tkqi ON tkqi.id_keluar_qc = tkq.id
                INNER JOIN tr_product_base tpb ON tpb.id = tkqi.id_product
                INNER JOIN tr_color tc ON tc.id = tkqi.id_color
                LEFT JOIN (
                                        SELECT id_keluar_qc_item, count(id)
                                        FROM tm_keluar_qc_bundling tkqb
                                        GROUP BY id_keluar_qc_item
                            ) c ON c.id_keluar_qc_item = tkqi.id
                LEFT JOIN tr_satuan s ON s.i_satuan_code = tpb.i_satuan_code AND s.id_company = tpb.id_company
                LEFT JOIN tr_size ss ON ss.id = tpb.id_size
                WHERE tkq.id = '$id'
                UNION ALL
                SELECT tkqi.id, tkqb.id AS id_bundling, tpb.i_product_base i_product_wip,
                    concat(tpb.e_product_basename, ' - ', tc.e_color_name, ' ', ss.e_remark) AS e_product_basename,
                    tpb.i_satuan_code, tkqb.e_remark,
                    tkqb.n_quantity_bundling AS n_quantity, 'B' AS status, 0 AS count_bundling,
                    e_satuan_name
                FROM tm_keluar_qc_bundling tkqb
                INNER JOIN tm_keluar_qc_item tkqi ON tkqi.id = tkqb.id_keluar_qc_item
                INNER JOIN tr_product_base tpb ON tpb.id = tkqb.id_product
                INNER JOIN tr_color tc ON tc.i_color = tpb.i_color  AND tc.id_company = tpb.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = tpb.i_satuan_code AND s.id_company = tpb.id_company
                LEFT JOIN tr_size ss ON ss.id = tpb.id_size
                WHERE tkqb.id_keluar_qc = '$id'
                ORDER BY id ASC, id_bundling ASC";

        return $this->db->query($sql, FALSE);
    }

    public function cek_datadetail($id, $idcompany, $ibagian)
    {
        $today = date('Y-m-d');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        if ($this->id_company == '12' or $this->id_company == '6') {
            $bagian = 'PL001';
        } else {
            $bagian = 'AKP001';
        }
        /** 20220910 Alghi */
        /* return $this->db->query(
            "SELECT
                a.id_keluar_qc,
                a.id_product,
                b.i_product_base,
                b.e_product_basename,
                a.id_color,
                c.i_color,
                c.e_color_name,
                e.saldo_akhir,
                e.saldo_akhir_repair,
                a.n_quantity_product,
                a.e_remark
            FROM
                tm_keluar_qc_item a
                JOIN
                    tm_keluar_qc d
                    ON a.id_keluar_qc = d.id
                JOIN
                    tr_product_base b
                    ON a.id_product = b.id
                    AND d.id_company = b.id_company
                JOIN
                    tr_color c
                    ON a.id_color = c.id
                    AND d.id_company = c.id_company
                JOIN
                    (SELECT DISTINCT
                    a.id,
                    CASE
                    WHEN c.n_saldo_akhir IS NULL THEN 0
                    WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
                    END AS saldo_akhir,
                    CASE
                    WHEN c.n_saldo_akhir_repair IS NULL THEN 0
                    WHEN c.n_saldo_akhir_repair < 0 THEN 0 ELSE c.n_saldo_akhir_repair
                    END AS saldo_akhir_repair
                FROM
                    tr_product_base a
                INNER JOIN tr_color b ON
                    (a.i_color = b.i_color
                    AND a.id_company = b.id_company)
                LEFT JOIN (SELECT * FROM produksi.f_mutasi_wip($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) c ON
                    (c.id_product_base = a.id AND c.id_company = '$idcompany')
                WHERE
                    a.id_company = '$idcompany'
                    AND a.f_status = 't'
                    AND b.f_status = 't') e
                    ON e.id = a.id_product
            WHERE
                a.id_keluar_qc = '$id'
                AND d.id_company = '$idcompany'
            ", FALSE); */
        return $this->db->query(
            "WITH CTE AS (
                SELECT id_company,
                        to_char(d_keluar_qc, 'YYYYMM') AS periode,
                        '9999-01-01' AS jangka_awal,
                        '9999-01-31' AS jangka_akhir,
                        to_char(d_keluar_qc, 'YYYY-MM-01') AS d_from,
                        d_keluar_qc AS d_to,
                        i_bagian
                FROM tm_keluar_qc WHERE id = $id
            )
            SELECT DISTINCT
                    a.id,
                    a.id_keluar_qc,
                    a.id_product,
                    b.i_product_base,
                    b.e_product_basename,
                    a.id_color,
                    c.i_color,
                    c.e_color_name,
                    e.saldo_akhir,
                    e.saldo_akhir_repair,
                    a.n_quantity_product,
                    a.e_remark,
                    h.id id_material,
                    i_material,
                    e_material_name,
                    e_satuan_name,
                    round(1 / v_set * v_gelar,4) AS n_kebutuhan,
                    COALESCE (n_saldo_akhir,0) n_saldo_akhir,
                    n_quantity_product * (1 / v_set * v_gelar) AS n_kebutuhan_material,
                    coalesce(g.id_marker,a.id_marker) AS id_marker, k.e_marker_name, s.e_size_name AS e_size_remark,
                    CASE WHEN pb.id_product_base IS NULL THEN false ELSE true END as is_product_bundling,
                    a.i_kode_jasa, x.elem->>'e_nama_jasa' AS e_nama_jasa/* ,
                    l.id AS id_bundling,
                    l.id_keluar_qc_item,
                    l.id_product as id_product_bundling,
                    m.i_product_base AS i_product_base_bundling,
                    m.e_product_basename AS e_product_basename_bundling,
                    n.e_color_name AS e_color_name_bundling,
                    l.n_quantity_bundling,
                    l.e_remark as e_remark_bundling */
                FROM
                    tm_keluar_qc_item a
                INNER JOIN tm_keluar_qc d ON (a.id_keluar_qc = d.id)
                INNER JOIN tr_product_base b ON (
                    a.id_product = b.id
                    AND d.id_company = b.id_company
                )
                INNER JOIN tr_color c ON (
                    a.id_color = c.id
                    AND d.id_company = c.id_company
                )
                INNER JOIN (
                    SELECT DISTINCT a.id,
                        CASE WHEN c.n_saldo_akhir IS NULL THEN 0
                            WHEN c.n_saldo_akhir < 0 THEN 0
                            ELSE c.n_saldo_akhir
                        END AS saldo_akhir,
                        CASE WHEN c.n_saldo_akhir_repair IS NULL THEN 0
                            WHEN c.n_saldo_akhir_repair < 0 THEN 0
                            ELSE c.n_saldo_akhir_repair
                        END AS saldo_akhir_repair
                    FROM tr_product_base a
                    INNER JOIN tr_color b ON (a.i_color = b.i_color AND a.id_company = b.id_company)
                    LEFT JOIN (
                        SELECT *
                        FROM produksi.f_mutasi_wip(
                            		(SELECT id_company FROM CTE),
                                    (SELECT periode FROM CTE),
                                    (SELECT jangka_awal::date FROM CTE),
                                    (SELECT jangka_akhir::date FROM CTE),
                                    (SELECT d_from::date FROM CTE),
                                    (SELECT d_to::date FROM CTE),
                                    (SELECT i_bagian FROM CTE)
                            )
                        ) c ON (c.id_product_base = a.id AND c.id_company = '$this->id_company'
                    )
                    WHERE
                        a.id_company = '$this->id_company'
                        AND a.f_status = 't'
                        AND b.f_status = 't') e ON (e.id = a.id_product)
                INNER JOIN tr_product_wip f ON (f.id_product_base = b.id /* f.i_product_wip = b.i_product_wip AND b.i_color = f.i_color AND f.id_company = b.id_company */)
                LEFT JOIN tr_polacutting_new g ON (g.id_product_wip = f.id and g.id_company = f.id_company and g.id_company = a.id_company and g.id_marker = a.id_marker AND g.f_packing = 't')
                LEFT JOIN tr_material h ON (h.id = g.id_material)
                LEFT JOIN tr_satuan i ON (i.i_satuan_code = h.i_satuan_code AND h.id_company = i.id_company)
                LEFT JOIN f_mutasi_material_finishing(
                    (SELECT id_company FROM CTE),
                    (SELECT periode FROM CTE),
                    (SELECT jangka_awal::date FROM CTE),
                    (SELECT jangka_akhir::date FROM CTE),
                    (SELECT d_from::date FROM CTE),
                    (SELECT d_to::date FROM CTE),
                    (SELECT i_bagian FROM CTE)
                ) j ON (j.id_material = h.id)
                LEFT join tr_marker k ON (k.id = coalesce(g.id_marker,a.id_marker))
                /* inner join tm_keluar_qc_bundling l ON (l.id_keluar_qc_item = a.id)
                inner join tr_product_base m ON (m.id = l.id_product and m.id_company = l.id_company)
                inner join tr_color n ON (n.id = a.id_color and l.id_company = n.id_company) */
                LEFT JOIN tr_size s ON s.id = b.id_size
                LEFT JOIN tr_product_bundling pb ON pb.id_product_base = a.id_product
                LEFT JOIN tr_bagian t ON t.i_bagian = d.i_tujuan AND t.id_company = d.id_company_tujuan
                LEFT JOIN tr_type_makloon u ON u.id = t.id_type_makloon_jasa
                LEFT JOIN LATERAL jsonb_array_elements(u.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = a.i_kode_jasa
                WHERE
                    a.id_keluar_qc = '$id'
                    AND d.id_company = '$this->id_company'
                ORDER BY a.id_product/* , l.id_product */"
        );
    }

    public function view_datadetail($id, $idcompany)
    {
        // return $this->db->query("SELECT
        //         a.id,
        //         a.id_keluar_qc,
        //         a.id_product,
        //         b.i_product_base,
        //         b.e_product_basename,
        //         a.id_color,
        //         c.i_color,
        //         c.e_color_name,
        //         a.n_quantity_product,
        //         a.e_remark,
        //         i_material,
        //         e_material_name,
        //         e_satuan_name,
        //         round(1 / v_set * v_gelar,4) AS n_kebutuhan,
        //         n_quantity_product * round(1 / v_set * v_gelar,4) AS n_kebutuhan_material,
        //         f.id_marker, i.e_marker_name
        //     FROM
        //         tm_keluar_qc_item a
        //     JOIN tm_keluar_qc d ON (a.id_keluar_qc = d.id)
        //     JOIN tr_product_base b ON (
        //         a.id_product = b.id AND d.id_company = b.id_company
        //     )
        //     JOIN tr_color c ON (
        //         a.id_color = c.id AND d.id_company = c.id_company
        //     )
        //     JOIN tr_product_wip e ON (
        //         e.i_product_wip = b.i_product_wip AND b.i_color = e.i_color AND e.id_company = b.id_company
        //     )
        //     JOIN tr_polacutting_new f ON (f.id_product_wip = e.id and f.id_company = e.id_company and f.id_company = a.id_company and f.id_marker = a.id_marker)
        //     JOIN tr_material g ON (g.id = f.id_material)
        //     JOIN tr_satuan h ON (
        //         h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company
        //     )
        //     inner join tr_marker i ON (i.id = f.id_marker)
        //     WHERE
        //         a.id_keluar_qc = '$id'
        //         AND d.id_company = '$idcompany'
        //         AND g.i_kode_group_barang = 'GRB0004' OR (f.f_jahit = 't' AND f.f_packing = 't')
        //     ORDER BY id_product
        // ", FALSE);

        $cek_status = $this->db->query("SELECT i_status FROM tm_keluar_qc WHERE id = $id")->row();

        $left_join = "";
        $n_kebutuhan = "";
        $n_kebutuhan_material = "";
        if ($cek_status->i_status == '6') {
            $n_kebutuhan = <<<SQL
                f.n_qty / nullif(n_quantity_product,0)
            SQL;
            $n_kebutuhan_material = <<<SQL
                f.n_qty
            SQL;
            $left_join = <<<SQL
                LEFT JOIN tm_keluar_qc_material f ON (f.id_product_base = b.id and f.id_company = b.id_company and f.id_company = d.id_company and f.id_keluar_qc = d.id)
            SQL;
        } else {
            $n_kebutuhan = <<<SQL
                round(1 / nullif(v_set,0) * v_gelar,4)
            SQL;
            $n_kebutuhan_material = <<<SQL
                n_quantity_product * round(1 / nullif(v_set,0) * v_gelar,4)
            SQL;
            $left_join = <<<SQL
                LEFT JOIN tr_polacutting_new f ON (f.id_product_wip = e.id and f.id_company = e.id_company and f.id_company = a.id_company and f.id_marker = a.id_marker  AND f.f_packing = 't')
            SQL;
        }

        $sql = "SELECT DISTINCT
            a.id,
            a.id_keluar_qc,
            a.id_product,
            b.i_product_base,
            b.e_product_basename,
            a.id_color,
            c.i_color,
            c.e_color_name,
            a.n_quantity_product,
            a.e_remark,
            i_material,
            e_material_name,
            e_satuan_name,
            $n_kebutuhan AS n_kebutuhan,
            $n_kebutuhan_material AS n_kebutuhan_material,
            a.id_marker, i.e_marker_name, s.e_size_name AS e_size_remark,
            a.i_kode_jasa, x.elem->>'e_nama_jasa' AS e_nama_jasa/* ,
            j.id AS id_bundling,
            j.id_keluar_qc_item,
            j.id_product as id_product_bundling,
            k.i_product_base AS i_product_base_bundling,
            k.e_product_basename AS e_product_basename_bundling,
            l.e_color_name AS e_color_name_bundling,
            j.n_quantity_bundling,
            j.e_remark as e_remark_bundling */
        FROM
            tm_keluar_qc_item a
        JOIN tm_keluar_qc d ON (a.id_keluar_qc = d.id)
        JOIN tr_product_base b ON (
            a.id_product = b.id AND d.id_company = b.id_company
        )
        JOIN tr_color c ON (
            a.id_color = c.id AND d.id_company = c.id_company
        )
        /* JOIN tm_keluar_qc_bundling j ON (a.id = j.id_keluar_qc_item)
        JOIN tr_product_base k ON (
            j.id_product = k.id AND j.id_company = k.id_company
        )
        JOIN tr_color l ON (
            a.id_color = l.id AND j.id_company = l.id_company
        ) */
        JOIN tr_product_wip e ON (
            e.id_product_base = b.id
            /* e.i_product_wip = b.i_product_wip AND b.i_color = e.i_color AND e.id_company = b.id_company */
        )
        $left_join
        LEFT JOIN tr_material g ON (g.id = f.id_material)
        LEFT JOIN tr_satuan h ON (
            h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company
        )
        LEFT join tr_marker i ON (i.id = a.id_marker)
        LEFT JOIN tr_size s ON s.id = b.id_size
        LEFT JOIN tr_bagian t ON t.i_bagian = d.i_tujuan AND t.id_company = d.id_company_tujuan
        LEFT JOIN tr_type_makloon u ON u.id = t.id_type_makloon_jasa
        LEFT JOIN LATERAL jsonb_array_elements(u.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = a.i_kode_jasa
        WHERE
            a.id_keluar_qc = '$id'
            AND d.id_company = '$idcompany'
            /* AND f.f_packing = 't' */
        ORDER BY a.id_product/* , j.id_product */";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function view_databundling($id, $company)
    {
        $sql = "WITH cte AS (
                    SELECT a.id_product_base, b.id_product_base AS id_product_base_header, a.n_qty
                    FROM tr_product_bundling_item a
                    INNER JOIN tr_product_bundling b ON (b.id = a.id_product_bundling)
                ), parameter AS (
                    SELECT id_company,
                        to_char(d_keluar_qc, 'YYYYMM') AS periode,
                        '9999-01-01' AS jangka_awal,
                        '9999-01-31' AS jangka_akhir,
                        to_char(d_keluar_qc, 'YYYY-MM-01') AS d_from,
                        d_keluar_qc AS d_to,
                        i_bagian
                    FROM tm_keluar_qc WHERE id = $id
                )
                SELECT distinct j.*, k.i_product_base, k.e_product_basename, l.e_color_name, s.e_size_name AS e_size_remark, CASE WHEN pb.id_product_base IS NULL THEN 0 ELSE pb.n_qty END as n_qty_bundling_master, CASE
                    WHEN aa.id_jenis_barang_keluar = 2 THEN n_saldo_akhir_repair
                    ELSE n_saldo_akhir
                END AS n_qty_stock_penyusun
                FROM tm_keluar_qc_bundling j
                INNER JOIN tm_keluar_qc_item a ON (a.id = j.id_keluar_qc_item)
                INNER JOIN tm_keluar_qc aa ON (aa.id = a.id_keluar_qc)
                JOIN tr_product_base k ON (
                                            j.id_product = k.id AND j.id_company = k.id_company
                                        )
                JOIN tr_color l ON (
                                    k.i_color = l.i_color AND j.id_company = l.id_company
                                )
                LEFT JOIN tr_size s ON s.id = k.id_size
                LEFT JOIN cte pb ON pb.id_product_base = j.id_product AND pb.id_product_base_header = a.id_product
                left join produksi.f_mutasi_wip(
                    (SELECT id_company FROM parameter),
                    (SELECT periode FROM parameter),
                    (SELECT jangka_awal::date FROM parameter),
                    (SELECT jangka_akhir::date FROM parameter),
                    (SELECT d_from::date FROM parameter),
                    (SELECT d_to::date FROM parameter),
                    (SELECT i_bagian FROM parameter)
                ) ss on (j.id_product = ss.id_product_base)
                WHERE a.id_keluar_qc = '$id'
                    AND j.id_company = '$company'
                ORDER BY j.id_product";

        return $this->db->query($sql, FALSE);
    }

    public function updateheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $id_company_tujuan, $ijenis, $eremark, $id_type_makloon = null)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'i_keluar_qc'       => $ibonk,
            'd_keluar_qc'       => $datebonk,
            'i_bagian'          => $ibagian,
            'i_tujuan'          => $itujuan,
            'id_company_tujuan' => $id_company_tujuan,
            'e_remark'          => $eremark,
            'd_update'          => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'id_type_makloon' => $id_type_makloon
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_keluar_qc', $data);
    }

    public function deletedetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('id_keluar_qc', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_keluar_qc_item');
    }

    public function deletebundling($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('id_keluar_qc', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_keluar_qc_bundling');
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    public function jenis_barang($itujuan)
    {
        /* $type = $this->db->query("SELECT i_type FROM tr_bagian WHERE i_bagian = '$itujuan' AND id_company = '$this->id_company' ")->row()->i_type;
        if ($type=='04') {
            return $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id <> '1' ");
        }else{
            return $this->db->query("SELECT * FROM tr_jenis_barang_keluar WHERE id = '1' ");
        } */
        $tujuan = explode('|', $itujuan);
        $tujuan_company = $tujuan[0];
        $tujuan_bagian = $tujuan[1];

        // $sql = "SELECT * FROM tr_jenis_barang_keluar
        //         WHERE id IN (
        //             SELECT UNNEST(id_jenis_barang_keluar)
        //             FROM tr_tujuan_menu
        //             WHERE i_menu = '$this->i_menu'
        //             AND id_company = '$tujuan_company'
        //             AND i_bagian = '$tujuan_bagian'
        //         ) ORDER BY id";

        /* 20250827
        Jenis barang keluar berdasarkan tipe bagian, tipe packing 3 macam. tipe gudang jadi ditambah grade B.
        */
        $sql = <<<SQL
            SELECT *
            FROM tr_jenis_barang_keluar a
                WHERE id IN (
                    SELECT UNNEST(a_id_jenis_barang_keluar)
                    FROM tr_type a
                    INNER JOIN tr_bagian b ON b.i_type = a.i_type
                    AND b.id_company = '$tujuan_company'
                    AND b.i_bagian = '$tujuan_bagian'
                ) ORDER BY e_jenis_name;
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus_20211216($id, $istatus)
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
        $this->db->update('tm_keluar_qc', $data);
    }

    public function cekStokProductMaterial($id)
    {
        $getData = $this->db->query("SELECT i_bagian, id_jenis_barang_keluar FROM tm_keluar_qc WHERE id = $id")->row();
        $ibagian = $getData->i_bagian;
        $jenis_barang = $getData->id_jenis_barang_keluar;

        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        }

        /** override parameter fungsi, kalo pake -1 days tidak sama dengan laporan mutasi */
        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-31';
        $d_from = date('Y-m-01', strtotime($today));
        $d_to = date('Y-m-d', strtotime($today));

        /** CEK SALDO PRODUCT */
        /* BACKUP: 20260709 Alghi */
        /* $list_product = $this->db->query(
            "WITH CTE AS (
                SELECT id_company,
                    to_char(d_keluar_qc, 'YYYYMM') AS periode,
                    '9999-01-01' AS jangka_awal,
                    '9999-01-31' AS jangka_akhir,
                    to_char(d_keluar_qc, 'YYYY-MM-01') AS d_from,
                    d_keluar_qc AS d_to,
                    i_bagian
                FROM tm_keluar_qc WHERE id = $id
            ),
            cau as (
                select aa.i_bagian, aa.id_jenis_barang_keluar, a.id_product as id_product_base, b.i_product_base, a.n_quantity_product, CASE
                    WHEN aa.id_jenis_barang_keluar = 1 THEN n_saldo_akhir
                    ELSE n_saldo_akhir_repair
                END AS n_saldo_akhir_total
                FROM tm_keluar_qc_item a
                inner join tm_keluar_qc aa on aa.id = a.id_keluar_qc
                INNER JOIN tr_product_base b ON a.id_product =  b.id
                left join produksi.f_mutasi_wip(
                    		(SELECT id_company FROM CTE),
                            (SELECT periode FROM CTE),
                            (SELECT jangka_awal::date FROM CTE),
                            (SELECT jangka_akhir::date FROM CTE),
                            (SELECT d_from::date FROM CTE),
                            (SELECT d_to::date FROM CTE),
                            (SELECT i_bagian FROM CTE)
                ) c on (a.id_product = c.id_product_base)
                WHERE a.id_keluar_qc = $id  AND a.id_product NOT IN (SELECT id_product_base FROM tr_product_bundling WHERE f_status = TRUE AND id_company = $idcompany)
                UNION ALL
                select aa.i_bagian, aa.id_jenis_barang_keluar, a.id_product as id_product_base, b.i_product_base, a.n_quantity_bundling, CASE
                    WHEN aa.id_jenis_barang_keluar = 1 THEN n_saldo_akhir
                    ELSE n_saldo_akhir_repair
                END AS n_saldo_akhir_total
                FROM tm_keluar_qc_bundling a
                inner join tm_keluar_qc aa on aa.id = a.id_keluar_qc
                INNER JOIN tr_product_base b ON a.id_product =  b.id
                left join produksi.f_mutasi_wip(
                    (SELECT id_company FROM CTE),
                    (SELECT periode FROM CTE),
                    (SELECT jangka_awal::date FROM CTE),
                    (SELECT jangka_akhir::date FROM CTE),
                    (SELECT d_from::date FROM CTE),
                    (SELECT d_to::date FROM CTE),
                    (SELECT i_bagian FROM CTE)
                ) c on (a.id_product = c.id_product_base)
                WHERE a.id_keluar_qc = $id
            )
            select string_agg(i_product_base, ',') as i_product_base from cau a
            where a.n_quantity_product > n_saldo_akhir_total"); */
        $list_product = $this->db->query(
            "WITH cte AS (
                SELECT id_company,
                    to_char(d_keluar_qc, 'YYYYMM') AS periode,
                    '9999-01-01' AS jangka_awal,
                    '9999-01-31' AS jangka_akhir,
                    to_char(d_keluar_qc, 'YYYY-MM-01') AS d_from,
                    d_keluar_qc AS d_to,
                    i_bagian
                FROM tm_keluar_qc WHERE id = $id
            ),
            wip AS MATERIALIZED (
                SELECT * FROM produksi.f_mutasi_wip(
                    (SELECT id_company FROM cte),
                    (SELECT periode FROM cte),
                    (SELECT jangka_awal::date FROM cte),
                    (SELECT jangka_akhir::date FROM cte),
                    (SELECT d_from::date FROM cte),
                    (SELECT d_to::date FROM cte),
                    (SELECT i_bagian FROM cte)
                )
            ),
            cau AS (
                SELECT i_bagian, id_jenis_barang_keluar, id_product_base, i_product_base,
                    sum(n_quantity_product) AS n_quantity_product, n_saldo_akhir_total
                FROM (
                    SELECT aa.i_bagian, aa.id_jenis_barang_keluar, a.id_product AS id_product_base,
                        b.i_product_base, a.n_quantity_product,
                        CASE WHEN aa.id_jenis_barang_keluar = 1 THEN n_saldo_akhir ELSE n_saldo_akhir_repair END AS n_saldo_akhir_total
                    FROM tm_keluar_qc_item a
                    INNER JOIN tm_keluar_qc aa ON aa.id = a.id_keluar_qc
                    INNER JOIN tr_product_base b ON a.id_product = b.id
                    LEFT JOIN wip c ON a.id_product = c.id_product_base
                    WHERE a.id_keluar_qc = $id
                    AND NOT EXISTS (
                        SELECT 1 FROM tr_product_bundling pb
                        WHERE pb.id_product_base = a.id_product
                            AND pb.f_status = TRUE
                            AND pb.id_company = $idcompany
                    )
                    UNION ALL
                    SELECT aa.i_bagian, aa.id_jenis_barang_keluar, a.id_product AS id_product_base,
                        b.i_product_base, a.n_quantity_bundling,
                        CASE WHEN aa.id_jenis_barang_keluar = 1 THEN n_saldo_akhir ELSE n_saldo_akhir_repair END AS n_saldo_akhir_total
                    FROM tm_keluar_qc_bundling a
                    INNER JOIN tm_keluar_qc aa ON aa.id = a.id_keluar_qc
                    INNER JOIN tr_product_base b ON a.id_product = b.id
                    LEFT JOIN wip c ON a.id_product = c.id_product_base
                    WHERE a.id_keluar_qc = $id
                ) foo
                GROUP BY 1,2,3,4,6
            )
            select string_agg(i_product_base, ',') as i_product_base from cau a
            where a.n_quantity_product > n_saldo_akhir_total"
        );

        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product_base != null) {
            return $list_product->row()->i_product_base;
        }

        /** CEK SALDO MATERIAL*/
        $list_material = $this->db->query("
            WITH CTE AS (
                SELECT id_company,
                    to_char(d_keluar_qc, 'YYYYMM') AS periode,
                    '9999-01-01' AS jangka_awal,
                    '9999-01-31' AS jangka_akhir,
                    to_char(d_keluar_qc, 'YYYY-MM-01') AS d_from,
                    d_keluar_qc AS d_to,
                    i_bagian
                FROM tm_keluar_qc WHERE id = $id
            ),
            cau_material as (
                SELECT g.id AS id_material, i_material,
                coalesce(n_saldo_akhir, 0) n_saldo_akhir,
                sum(n_quantity_product * round(1 / v_set * v_gelar,4)) AS n_kebutuhan_material
                FROM tm_keluar_qc_item a
                INNER JOIN tm_keluar_qc d ON (a.id_keluar_qc = d.id)
                INNER JOIN tr_product_base b ON (a.id_product = b.id AND d.id_company = b.id_company)
                INNER JOIN tr_color c ON (a.id_color = c.id AND d.id_company = c.id_company)
                INNER JOIN tr_product_wip e ON (e.id_product_base = b.id)
                INNER JOIN tr_polacutting_new f ON (f.id_product_wip = e.id and f.id_company = e.id_company and f.id_company = a.id_company and f.id_marker = a.id_marker)
                INNER JOIN tr_material g ON (g.id = f.id_material)
                INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
                INNER JOIN tr_marker i ON (i.id = f.id_marker)
                LEFT JOIN tr_size s ON s.id = b.id_size
                left join produksi.f_mutasi_material_finishing(
                    (SELECT id_company FROM CTE),
                    (SELECT periode FROM CTE),
                    (SELECT jangka_awal::date FROM CTE),
                    (SELECT jangka_akhir::date FROM CTE),
                    (SELECT d_from::date FROM CTE),
                    (SELECT d_to::date FROM CTE),
                    (SELECT i_bagian FROM CTE)
                ) t on (t.id_material = g.id)
                WHERE a.id_keluar_qc = '$id'
                AND d.id_company = '$idcompany'
                AND f.f_packing = 't'
                GROUP BY 1,2,3
            )
            select string_agg(i_material, ',') as i_material from cau_material a
            where a.n_kebutuhan_material > n_saldo_akhir
        ");

        /** JIKA QTY MATERIAL LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_material->num_rows() > 0 && $list_material->row()->i_material != null) {
            return $list_material->row()->i_material;
        }

        return true;
    }

    public function cekStokProductMaterial_20250517($id)
    {
        $getData = $this->db->query("SELECT i_bagian, id_jenis_barang_keluar FROM tm_keluar_qc WHERE id = $id")->row();
        $ibagian = $getData->i_bagian;
        $jenis_barang = $getData->id_jenis_barang_keluar;

        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        }

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            SELECT a.id_product as id_product_base, a.n_quantity_product, b.i_product_base
            FROM tm_keluar_qc_item a
            INNER JOIN tr_product_base b ON a.id_product =  b.id
            WHERE a.id_keluar_qc = $id")->result();

        foreach ($list_product as $product) {

            /** AMBIL SALDO AKHIR PRODUCT */
            $cek_saldo_product = $this->db->query("
                SELECT
                CASE
                    WHEN $jenis_barang = 1 THEN n_saldo_akhir
                    ELSE n_saldo_akhir_repair
                END AS n_saldo_akhir_total
                FROM produksi.f_mutasi_wip($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                WHERE id_product_base = '$product->id_product_base'
            ")->row();

            /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            /* if ($product->n_quantity_product > $cek_saldo_product->n_saldo_akhir_total) {
                return $product->i_product_base;
            }  */
        }

        /** CEK SALDO MATERIAL*/
        $list_material = $this->db->query("
            SELECT g.id AS id_material, i_material,
            sum(n_quantity_product * round(1 / v_set * v_gelar,4)) AS n_kebutuhan_material
            FROM tm_keluar_qc_item a
            INNER JOIN tm_keluar_qc d ON (a.id_keluar_qc = d.id)
            INNER JOIN tr_product_base b ON (a.id_product = b.id AND d.id_company = b.id_company)
            INNER JOIN tr_color c ON (a.id_color = c.id AND d.id_company = c.id_company)
            INNER JOIN tr_product_wip e ON (e.id_product_base = b.id)
            INNER JOIN tr_polacutting_new f ON (f.id_product_wip = e.id and f.id_company = e.id_company and f.id_company = a.id_company and f.id_marker = a.id_marker)
            INNER JOIN tr_material g ON (g.id = f.id_material)
            INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
            INNER JOIN tr_marker i ON (i.id = f.id_marker)
            LEFT JOIN tr_size s ON s.id = b.id_size
            WHERE a.id_keluar_qc = '$id'
            AND d.id_company = '$idcompany'
            AND f.f_packing = 't'
            GROUP BY 1,2
        ")->result();

        foreach ($list_material as $material) {
            $cek_saldo_material = $this->db->query("
                SELECT n_saldo_akhir FROM produksi.f_mutasi_material_finishing($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                WHERE id_material = '$material->id_material'
            ")->row();

            /** JIKA QTY MATERIAL LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($material->n_kebutuhan_material > $cek_saldo_material->n_saldo_akhir) {
                return $material->i_material;
            }
        }

        return true;
    }

    public function changestatus($id, $istatus)
    {
        $idcompany = $this->session->userdata('id_company');

        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu,
                    a.i_approve_urutan,
                    coalesce(max(b.n_urut),1) as n_urut
				FROM tm_keluar_qc a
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
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );

                    $this->db->query("DELETE FROM produksi.tm_keluar_qc_material WHERE id_keluar_qc = '$id'");

                    /** INSERT KE TM PENGADAAN MATERIAL */
                    $this->db->query("
                        INSERT INTO produksi.tm_keluar_qc_material(id_company,id_keluar_qc,id_product_base,id_material,id_satuan,n_qty)
                        SELECT '$idcompany' as idcompany, a.id_keluar_qc, b.id AS id_product_base, g.id AS id_material, h.id AS id_satuan,
                        n_quantity_product * round(1 / v_set * v_gelar,4) AS n_kebutuhan_material
                        FROM tm_keluar_qc_item a
                        INNER JOIN tm_keluar_qc d ON (a.id_keluar_qc = d.id)
                        INNER JOIN tr_product_base b ON (a.id_product = b.id AND d.id_company = b.id_company)
                        INNER JOIN tr_color c ON (a.id_color = c.id AND d.id_company = c.id_company)
                        INNER JOIN tr_product_wip e ON (e.id_product_base = b.id)
                        INNER JOIN tr_polacutting_new f ON (f.id_product_wip = e.id and f.id_company = e.id_company and f.id_company = a.id_company and f.id_marker = a.id_marker)
                        INNER JOIN tr_material g ON (g.id = f.id_material)
                        INNER JOIN tr_satuan h ON (h.i_satuan_code = g.i_satuan_code AND g.id_company = h.id_company)
                        INNER JOIN tr_marker i ON (i.id = f.id_marker)
                        LEFT JOIN tr_size s ON s.id = b.id_size
                        WHERE a.id_keluar_qc = '$id'
                        AND d.id_company = '$idcompany'
                        AND f.f_packing = 't'
                    ");

                    /** UPDATE RFID SESUAI COMPANY TUJUAN */
                    $getRfid = $this->db->query("SELECT * FROM tm_document_rfid WHERE id_document = $id AND e_table = 'tm_keluar_qc'")->result();
                    // $tujuan = $this->db->query("SELECT id_company_tujuan FROM tm_keluar_qc WHERE id = $id")->row();
                    $tujuan = $this->db->query("SELECT a.id_company_tujuan, b.f_rfid
                                                FROM tm_keluar_qc a
                                                LEFT JOIN public.company b ON a.id_company_tujuan = b.id
                                                WHERE a.id = $id")->row();

                    if ($getRfid && $tujuan) {
                        if ($tujuan->f_rfid == 't') {
                            foreach ($getRfid as $rfid) {
                                $this->db->query("UPDATE tr_rfid_mapping_item SET id_company_produksi = ? WHERE i_rfid = ?", [$tujuan->id_company_tujuan, $rfid->i_rfid]);
                            }
                        }
                    }

                    /* jika company tujuan adalah eksternal, maka generate auto penerimaan packing di company tujuan */
                    if ($this->is_company_tujuan_external($id)) {
                        // $this->generate_penerimaan_packing($id);

                        /** tujuan external maka buat order makloon barang jadi */
                        /** otomatis membuat order makloon */
                        require_once APPPATH . 'libraries/Generator_order_makloon.php';
                        $generator = new Generator_order_makloon($this->id_company, null, null, $this->global['folder']);
                        $generator->generate_ref($id);
                    }
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_qc');", FALSE);
                // $this->generate_memo($id);

                /** generate tr_proses */
                // $this->generate_tr_proses($id);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_qc', $data);
    }

    // public function runningnumber_memo($ibagian, $id_company=null)
    // {
    //     if ($id_company == null) {
    //         $id_company = $this->id_company;
    //     }

    //     $thbl = date('ym');
    //     $kode = "MM";
    //     $sql = "SELECT
    //                 max(substring(i_document, 9, 4)) AS max
    //             FROM
    //                 tm_memo_permintaan
    //             WHERE to_char (d_document, 'yymm') = '$thbl'
    //             AND i_status <> '5'
    //             AND i_bagian = '$ibagian'
    //             AND substring(i_document, 1, 2) = '$kode'
    //             AND substring(i_document, 4, 2) = substring('$thbl',1,2)
    //             AND id_company = '$id_company'";

    //     // var_dump($sql); die();

    //     $query = $this->db->query($sql);

    //     if ($query->num_rows() > 0) {
    //         foreach ($query->result() as $row) {
    //             $no = $row->max;
    //         }
    //         $number = $no + 1;
    //         settype($number, "string");
    //         $n = strlen($number);
    //         while ($n < 4) {
    //             $number = "0" . $number;
    //             $n = strlen($number);
    //         }
    //         $number = $kode . "-" . $thbl . "-" . $number;
    //         return $number;
    //     } else {
    //         $number = "0001";
    //         $nomer  = $kode . "-" . $thbl . "-" . $number;
    //         return $nomer;
    //     }
    // }

    public function runningnumber_memo($i_tujuan)
    {
        $prefix = 'MM';

        $sql = "SELECT count(*) FROM tm_memo_permintaan tmp
                    WHERE i_tujuan = '$i_tujuan'
                    AND to_char(d_document, 'yyyy-mm') = to_char(now(), 'yyyy-mm')
                    AND i_status <> '5'";

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $prefix . '-' . date('ym') . '-' . sprintf('%04d', $count);

        return $generated;
    }

    public function get_data_detail($id, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        if ($this->id_company == '12' or $this->id_company == '6') {
            $bagian = 'PL001';
        } else {
            $bagian = 'AKP001';
        }
        $sql = "WITH CTE AS (
                    SELECT id_company,
                        to_char(d_keluar_qc, 'YYYYMM') AS periode,
                        '9999-01-01' AS jangka_awal,
                        '9999-01-31' AS jangka_akhir,
                        to_char(d_keluar_qc, 'YYYY-MM-01') AS d_from,
                        d_keluar_qc AS d_to,
                        i_bagian
                    FROM tm_keluar_qc WHERE id = $id
                )
                SELECT
                    a.id_keluar_qc,
                    f.id id_product,
                    b.i_product_base,
                    b.e_product_basename,
                    a.id_color,
                    c.i_color,
                    c.e_color_name,
                    e.saldo_akhir,
                    e.saldo_akhir_repair,
                    a.n_quantity_product,
                    a.e_remark,
                    h.id id_material,
                    i_material,
                    e_material_name,
                    e_satuan_name,
                    round(1 / nullif(v_set,0) * v_gelar,4) AS n_kebutuhan,
                    COALESCE (n_saldo_akhir,0) n_saldo_akhir,
                    n_quantity_product * (1 / nullif(v_set,0) * v_gelar) AS n_kebutuhan_material
                FROM tm_keluar_qc_item a
                INNER JOIN tm_keluar_qc d ON (a.id_keluar_qc = d.id)
                INNER JOIN tr_product_base b ON (
                                                a.id_product = b.id AND d.id_company = b.id_company
                                            )
                INNER JOIN tr_color c ON (
                                            a.id_color = c.id AND d.id_company = c.id_company
                                        )
                INNER JOIN (
                            SELECT DISTINCT a.id,
                                CASE WHEN c.n_saldo_akhir IS NULL THEN 0
                                    WHEN c.n_saldo_akhir < 0 THEN 0
                                    ELSE c.n_saldo_akhir
                                END AS saldo_akhir,
                                CASE WHEN c.n_saldo_akhir_repair IS NULL THEN 0
                                    WHEN c.n_saldo_akhir_repair < 0 THEN 0
                                    ELSE c.n_saldo_akhir_repair
                                END AS saldo_akhir_repair
                            FROM tr_product_base a
                            INNER JOIN tr_color b ON (
                                                        a.i_color = b.i_color AND a.id_company = b.id_company
                                                    )
                            LEFT JOIN (
                                        SELECT *
                                        FROM produksi.f_mutasi_wip(
                                            (SELECT id_company FROM CTE),
                                            (SELECT periode FROM CTE),
                                            (SELECT jangka_awal::date FROM CTE),
                                            (SELECT jangka_akhir::date FROM CTE),
                                            (SELECT d_from::date FROM CTE),
                                            (SELECT d_to::date FROM CTE),
                                            (SELECT i_bagian FROM CTE)
                                        )
                                    ) c ON (
                                            c.id_product_base = a.id AND c.id_company = '$this->id_company'
                                        )
                            WHERE a.id_company = '$this->id_company'
                                AND a.f_status = 't'
                                AND b.f_status = 't'
                        ) e ON (e.id = a.id_product)
                INNER JOIN tr_product_wip f ON (f.i_product_wip = b.i_product_wip AND b.i_color = f.i_color AND f.id_company = b.id_company)
                INNER JOIN tr_polacutting_new g ON (g.id_product_wip = f.id and g.id_marker = a.id_marker)
                INNER JOIN tr_material h ON (h.id = g.id_material)
                INNER JOIN tr_satuan i ON (
                    i.i_satuan_code = h.i_satuan_code AND h.id_company = i.id_company
                )
                LEFT JOIN f_mutasi_material_finishing(
                    (SELECT id_company FROM CTE),
                    (SELECT periode FROM CTE),
                    (SELECT jangka_awal::date FROM CTE),
                    (SELECT jangka_akhir::date FROM CTE),
                    (SELECT d_from::date FROM CTE),
                    (SELECT d_to::date FROM CTE),
                    (SELECT i_bagian FROM CTE)
                ) j ON (j.id_material = h.id)
                WHERE
                    a.id_keluar_qc = '$id'
                    AND h.i_kode_group_barang = 'GRB0004'
                    AND d.id_company = '$this->id_company'
                ORDER BY a.id_product";

        // die($sql);

        return $this->db->query($sql);
    }

    public function generate_memo($id)
    {
        $id_reff = $id;

        $this->db->select("i_tujuan, i_bagian, id, id_company, id_company_tujuan");
        $this->db->where("id", $id);

        $query = $this->db->get("tm_keluar_qc")->row();

        $id_keluar_qc = $query->id;
        $i_bagian = $query->i_bagian;
        $i_tujuan = $query->i_tujuan;
        $id_company = $query->id_company;
        $id_company_tujuan = $query->id_company_tujuan;

        $this->db->select('max(id) AS id');
        $this->db->from('tm_memo_permintaan');
        $id = $this->db->get()->row()->id + 1;

        // table tr_bagian
        $this->db->select('id')
            ->where(['i_bagian' => $i_tujuan, 'id_company' => $id_company_tujuan]);
        $query_bagian = $this->db->get("tr_bagian")->row();

        $i_document = $this->runningnumber_memo($query_bagian->id);

        /** set pembuat sebagai memo sebagai PACKING dari sebelumnya WIP
         * berdasarakan tujuan  */
        $get_bagian_packing = $this->get_bagian_packing($id_company_tujuan);
        if ($get_bagian_packing != null) {
            $i_bagian = $get_bagian_packing->i_bagian;
            $id_company_tujuan = $get_bagian_packing->id_company;
        }

        $eremark = "Memo dari STB WIP " . $this->get_company($id_company)->name;

        $data_header = array(
            'id' => $id,
            'id_company' => $id_company_tujuan,
            'i_document' => $i_document,
            'd_document' => date('Y-m-d'),
            'd_kirim' => date('Y-m-d'),
            'i_bagian' => $i_bagian,
            'id_type_penerima' => 3,
            'i_status' => 6,
            'e_approve' => "SYSTEM",
            'd_approve' => date('Y-m-d'),
            'e_remark' => $eremark,
            'i_tujuan' => $query_bagian->id,
            /** id_company penerima masih sama dengan bagian pembuat */
            'id_company_penerima' => $this->id_company,
            'id_reff' => $id_reff
        );

        $this->db->insert("tm_memo_permintaan", $data_header);

        $query = $this->get_data_detail($id_keluar_qc, $i_bagian);

        // var_dump($id_keluar_qc, $i_bagian);die();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {

                $kebutuhan_material = intval($key->n_kebutuhan_material);
                $saldo_akhir = intval($key->n_saldo_akhir);

                if ($kebutuhan_material > $saldo_akhir) {
                    die('Cek kebutuhan material');
                } else {
                    $data_detail = array(
                        "id_document" => $id,
                        "id_product" => $key->id_product,
                        "id_material" => $key->id_material,
                        "n_quantity" => $key->n_kebutuhan_material,
                        "n_quantity_sisa" => $key->n_kebutuhan_material,
                        "e_remark" => "Generate $eremark",
                        "n_quantity_product" => $key->n_quantity_product
                    );
                    $this->db->insert("tm_memo_permintaan_item", $data_detail);
                }
            }
        }
    }

    private function get_bagian_packing($id_company_tujuan = null)
    {
        if ($id_company_tujuan == null) {
            $id_company_tujuan = $this->id_company;
        }

        $TYPE_PACKING = '12';

        $sql = "SELECT *
                FROM tr_bagian
                WHERE i_type = '$TYPE_PACKING'
                    AND f_status = 't'
                    AND id_company = '$id_company_tujuan'";

        $query = $this->db->query($sql);

        return $query->row();
    }

    private function get_company($id)
    {
        $sql = "SELECT *
                FROM public.company
                WHERE id='$id'";

        $query = $this->db->query($sql);

        return $query->row();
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

    private function getProductWIP($id_product_base)
    {
        $sql = "SELECT * FROM produksi.tr_product_base b
                INNER JOIN produksi.tr_product_wip w ON w.i_product_wip = b.i_product_wip
                    AND w.i_color = b.i_color_wip
                    AND w.id_company = b.id_company
                WHERE b.id = '$id_product_base'";
        return $this->db->query($sql);
    }

    public function generate_tr_proses($id)
    {
        $sql = "SELECT * FROM produksi.tm_keluar_qc where id='$id'";
        $query = $this->db->query($sql);
        if ($query->row() == null) {
            return;
        }

        /** get all item */
        $sql = "SELECT * FROM produksi.tm_keluar_qc_item WHERE id_keluar_qc='$id'";
        $query = $this->db->query($sql);

        foreach ($query->result() as $row) {

            /** get product base & wip */
            $id_product_base = $row->id_product;

            $productWIP = $this->getProductWIP($id_product_base);
            $id_product_wip = $productWIP->row()->id;

            if ($id_product_wip == null) continue;

            $length = $row->n_quantity_product;
            if ($length <= 0) continue;

            for ($i = 0; $i < $length; $i++) {
                /** insert header */
                $sql = "SELECT MAX(id::NUMERIC) +1 AS id FROM produksi.tr_proses";
                $query = $this->db->query($sql);
                $next_id = $query->row()->id;

                $data = [
                    'id' => $next_id,
                    'id_product_base' => $id_product_base,
                    'id_product_wip' => $id_product_wip
                ];
                $this->db->insert('produksi.tr_proses', $data);

                /** insert detail */
                $id_document = $id;
                $e_table = 'tm_keluar_qc';
                $e_function = 'my_func()';

                $data = [
                    'id' => $next_id,
                    'id_document' => $id_document,
                    'e_table' => $e_table,
                    'e_function' => $e_function
                ];

                $this->db->insert('produksi.tr_proses_detail', $data);
            }
        }
    }

    public function test()
    {
        echo 'test';
    }

    public function get_all_bagian_by_type($id_company = null, $i_type)
    {
        if ($id_company == null) {
            $id_company  = $this->session->userdata('id_company');
        }

        $sql = <<<SQL
        SELECT * FROM tr_bagian WHERE id_company = '$id_company' AND i_type = '$i_type' AND f_status = 't'
        SQL;

        return $this->db->query($sql);
    }

    public function get_print($id)
    {
        return $this->db->query(
            "SELECT *, jml FROM (
                SELECT DISTINCT  c.id, c.i_product_wip, upper(trim(c.e_product_wipname)) e_product_wipname,
                    upper(trim(d.e_color_name)) e_color_name, a.n_quantity_product, b.i_keluar_qc,
                    ab.e_bagian_name, f.i_material, upper(trim(f.e_material_name)) e_material_name, /* upper(trim(f.e_bagian)) bagian, */ round(1 / nullif(f.v_set,0) * f.v_gelar,4) AS n_qty_penyusun, b.d_keluar_qc, 'polacutting' AS grup, f.e_satuan_name, b.id_company, a.id_keluar_qc
                FROM tm_keluar_qc_item a
                INNER JOIN tm_keluar_qc b ON (b.id = a.id_keluar_qc)
                INNER JOIN tr_bagian ab ON (ab.i_bagian = b.i_tujuan AND b.id_company_tujuan = ab.id_company)
                INNER JOIN tr_product_wip c ON (c.id_product_base = a.id_product)
                INNER JOIN tr_color d ON (d.i_color = c.i_color AND c.id_company = d.id_company)
                LEFT JOIN (
                    SELECT id_product_wip, b.i_material, b.e_material_name, a.e_bagian, a.v_gelar, a.v_set, a.id_company, b.i_satuan_code, c.e_satuan_name FROM tr_polacutting_new a
                    INNER JOIN tr_material b ON (b.id = a.id_material)
                    INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company)
                    WHERE b.i_kode_group_barang = 'GRB0004'
                ) f ON (f.id_product_wip = c.id AND f.id_company = a.id_company)
                WHERE a.id_keluar_qc = '$id'
                ORDER BY 1,2,9,11
            ) AS x
            INNER JOIN (
                SELECT sum(jml) AS jml, id_product_wip FROM (
                    SELECT count(id_material) jml, id_product_wip FROM (SELECT id_material, id_product_wip FROM tr_polacutting_new a INNER JOIN tr_material b ON (b.id = a.id_material) WHERE b.i_kode_group_barang = 'GRB0004') a GROUP BY id_product_wip
                ) x GROUP BY x.id_product_wip
            ) e ON (e.id_product_wip = x.id)
            WHERE x.id_keluar_qc = '$id'
            ;"
        );
    }

    public function get_bagian($i_bagian, $id_company)
    {
        $sql = "SELECT * FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'";
        return $this->db->query($sql)->row();
    }

    /* public function running_number($tgl, $i_bagian, $tujuan) {
        require_once APPPATH . 'libraries/Running_number.php';
        $running_number = new Running_number($i_bagian, $tujuan, $tgl, 'tm_keluar_qc', 'd_keluar_qc', 'i_keluar_qc');
        return $running_number->generate();
    } */

    public function running_number($tgl, $i_bagian, $tujuan)
    {
        // require_once APPPATH . 'libraries/Running_number.php';

        // $running_number = new Running_number($i_bagian, $tujuan, $tgl, 'tm_keluar_qc', 'd_keluar_qc', 'i_keluar_qc');
        // return $running_number->generate();

        /** gabung 2 table, STB Finishing & SJ Keluar makloon finishing */

        $tanggal = date('Y-m-d', strtotime($tgl));
        $periode = date('ym', strtotime($tanggal));

        $arr_tujuan = explode('|', $tujuan);
        $id_company_tujuan = $arr_tujuan[0];
        $i_bagian_tujuan = @$arr_tujuan[1];

        /** tentukan prefix berdasarkan bagian yang dituju */
        $kode = 'STB';

        if (empty($i_bagian_tujuan)) {
            $i_bagian_tujuan_data = null;
        } else {
            $i_bagian_tujuan_data = $this->get_bagian($i_bagian_tujuan, $id_company_tujuan);
        }

        if ($id_company_tujuan != $this->id_company || ($i_bagian_tujuan_data && $i_bagian_tujuan_data->id_kategori_jahit == '2')) {
            $kode = 'SJ';
        }
        // baca dari 2 table, STB finishing dan SJ keluar makloon finishing
        $sql = <<<SQL
                WITH CTE AS (SELECT i_type FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company)
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM (
                    SELECT i_document
                    FROM tm_keluar_makloon_packing a
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    WHERE b.i_type IN (SELECT i_type FROM CTE)
                        AND a.id_company = $this->id_company
                        AND to_char(a.d_document, 'yymm') = '$periode'
                            AND a.i_status <> '5'
                            AND a.i_document LIKE '%$kode%'
                    UNION ALL
                    SELECT i_keluar_qc AS i_document
                    FROM tm_keluar_qc a
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    WHERE b.i_type IN (SELECT i_type FROM CTE)
                        AND a.id_company = $this->id_company
                        AND to_char(a.d_keluar_qc, 'yymm') = '$periode'
                        AND a.i_status <> '5'
                        AND a.i_keluar_qc LIKE '%$kode%'
                ) x;
        SQL;

        // var_dump($sql); die();

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        $kode_lokasi = $this->session->userdata('short');
        // if ($kode == 'STB') {
        $sql = <<<SQL
                SELECT b.e_kode_lokasi
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
            SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $kode_lokasi = $query->row()->e_kode_lokasi;
        } else {
            $kode_lokasi = '000';
        }
        // }

        if ($kode == 'SJ') {
            $kode_lokasi = $this->session->userdata('short') . '-' . $kode_lokasi;
        }

        $generated = $kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);

        return $generated;
    }

    public function running_number_bonmasukunitpacking($tgl, $i_bagian, $id_company)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_masuk_unit_packing', null, null, null, null, null, null, $id_company);
        return $running_number->generate();
    }

    public function is_rfid($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT * FROM public.company WHERE id = $id_company";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return @$query->row()->f_rfid == 't' ? true : false;
        }

        return false;
    }

    public function is_company_tujuan_external($id)
    {
        $sql = <<<SQL
            SELECT a.id, a.id_company, a.id_company_tujuan, b.id_kategori_jahit
            FROM tm_keluar_qc a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_tujuan
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $result = $query->row();

            if ($result->id_kategori_jahit == 2) {
                return true;
            }

            if ($result->id_company != $result->id_company_tujuan) {
                return true;
            }
        }

        return false;

        /* $result = false;
        $sql = <<<SQL
            SELECT * FROM tm_keluar_qc WHERE id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0 && ($query->row()->id_company != $query->row()->id_company_tujuan)) {
            $result = true;
        }

        return $result; */
    }

    private function generate_penerimaan_packing($id_ref)
    {
        $restart_id = $this->db->query("SELECT max(id)+1 AS restart_id FROM tm_masuk_unit_packing")->row()->restart_id;
        $header = $this->db->query("SELECT * FROM tm_keluar_qc WHERE id = '$id_ref'")->row();

        /** running number penerimaan packing */
        // $no_dokumen = $this->running_number($header->d_keluar_qc, $header->i_bagian, "$header->id_company_tujuan|$header->i_tujuan");
        $no_dokumen = $this->running_number_bonmasukunitpacking($header->d_keluar_qc, $header->i_tujuan, $header->id_company_tujuan);
        // var_dump($header->d_keluar_qc, $header->i_tujuan, $no_dokumen, $header->id_company_tujuan); die();

        $sql = <<<SQL
                /** restart serial */
                ALTER SEQUENCE tm_masuk_unit_packing_id_seq RESTART $restart_id;
                /** insert header */
                INSERT INTO produksi.tm_masuk_unit_packing (
                    id_company, i_document, d_document, i_bagian, id_bagian_pengirim, id_document_reff, i_status,
                    e_approve, d_approve, d_entry, e_remark, i_approve_urutan, id_jenis_barang_keluar
                )
                SELECT id_company_tujuan, '$no_dokumen' AS i_document, d_keluar_qc, i_tujuan, b.id AS id_bagian_pengirim, a.id, '6' AS i_status,
                    e_approve, d_approve, now() AS d_entry, 'Generate Dari STB Finishing' AS e_remark, i_approve_urutan, id_jenis_barang_keluar
                FROM tm_keluar_qc a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                WHERE a.id = $id_ref AND a.id_company <> a.id_company_tujuan;
                /** insert item */
                INSERT INTO produksi.tm_masuk_unit_packing_item (
                    id_company, id_document, id_document_reff, id_product_base, n_quantity, n_quantity_sisa, e_remark, n_quantity_reff
                )
                SELECT b.id_company, b.id, a.id AS id_document_reff, a.id_product, a.n_quantity_product, n_sisa, a.e_remark, a.n_quantity_product
                FROM tm_keluar_qc_item a
                INNER JOIN tm_masuk_unit_packing b ON (b.id_document_reff = a.id_keluar_qc)
                WHERE a.id_keluar_qc = $id_ref;
        SQL;
        $this->db->query($sql);
    }

    public function get_list_kode_jasa($id_company_tujuan, $i_bagian_tujuan, $id_product_wip = null, $q = '')
    {
        $sql = <<<SQL
                SELECT
                    x.e_nama_jasa, x.i_Kode_jasa
                FROM tr_type_makloon a
                INNER JOIN tr_bagian b ON b.id_type_makloon_jasa = a.id,
                    jsonb_to_recordset(a.b_tipe_jasa) AS x (e_nama_jasa text, i_kode_jasa text)
                WHERE b.id_company = $id_company_tujuan AND b.i_bagian = '$i_bagian_tujuan'
                    AND (e_nama_jasa::TEXT ILIKE '%$q%' OR i_kode_jasa::TEXT ILIKE '%$q%')
        SQL;

        return $this->db->query($sql);
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_keluar_qc SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }

    public function get_list_tujuan($id_jenis, $q = '')
    {
        /* overriding rules
        untuk jenis bagus & sample, tujuan nya hanya tipe packing.
        selain itu tipe gudang
        */

        /* id_jenis == '1' || $id_jenis == '4' */
        $where_and = "AND b.i_type = '" . $this->I_TYPE_PACKING . "'";
        if ($id_jenis == '3') {
            $where_and = "AND b.i_type = '" . $this->I_TYPE_GUDANG_JADI . "'";
        }

        $sql = <<<SQL
            SELECT a.id, a.i_bagian, a.e_bagian_name, c.name, a.id_company
            FROM tr_bagian a
            INNER JOIN tr_type b ON b.i_type = a.i_type
            INNER JOIN public.company c ON c.id = a.id_company
            WHERE a.id_company = c.id AND a.f_status = 't' AND a.f_hidden = FALSE
                AND '$id_jenis' = ANY(b.a_id_jenis_barang_keluar)
                AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                $where_and
            ORDER BY CASE WHEN a.id_company = $this->id_company THEN 0 ELSE 1 END, name ASC, e_bagian_name ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_tujuan_jasa($id_jenis, $q = '')
    {
        /* overriding rules
        untuk jenis bagus & sample, tujuan nya hanya tipe packing.
        selain itu tipe gudang
        */

        /* id_jenis == '1' || $id_jenis == '4' */
        $where_and = "AND b.i_type = '" . $this->I_TYPE_PACKING . "'";
        if (($id_jenis <> '1') && ($id_jenis <> '4') && ($id_jenis <> '2')) {
            $where_and = "AND a.f_pusat = TRUE AND b.i_type = '" . $this->I_TYPE_GUDANG_JADI . "'";
        }

        $sql = <<<SQL
            WITH CTE AS (
                SELECT a.id, a.i_bagian, a.e_bagian_name, c.name, a.id_company, c.short
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                INNER JOIN public.company c ON c.id = a.id_company
                WHERE a.id_company = $this->id_company AND a.f_status = 't' AND a.f_hidden = FALSE
                    AND '$id_jenis' = ANY(b.a_id_jenis_barang_keluar)
                    AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                    $where_and
                UNION ALL
                SELECT a.id, a.i_bagian, a.e_bagian_name, c.name, a.id_company, c.short
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                INNER JOIN public.company c ON c.id = a.id_company
                WHERE a.id_company <> $this->id_company AND a.f_status = 't' AND a.f_hidden = FALSE
                    AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                    AND a.i_type IN ('$this->I_TYPE_GUDANG_JASA','$this->I_TYPE_PACKING')
            )
            SELECT * FROM CTE a
            ORDER BY CASE WHEN a.id_company = $this->id_company THEN 0 ELSE 1 END, name ASC, e_bagian_name ASC
        SQL;
        // var_dump($sql); die();
        return $this->db->query($sql);
    }

    public function get_list_id_type_makloon_by_bagian($q = '', $i_bagian)
    {
        $sql = <<<SQL
            SELECT a.id, REPLACE(a.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name
            FROM tr_type_makloon a
            WHERE a.id IN (
                        SELECT UNNEST(a.id_type_makloon) AS id_type_makloon
                        FROM tr_bagian a
                        WHERE a.id_company = $this->id_company
                            AND a.i_bagian = '$i_bagian'
                            AND a.f_status = 't'
            )
            AND e_type_makloon_name ILIKE '%$q%'
        SQL;
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
