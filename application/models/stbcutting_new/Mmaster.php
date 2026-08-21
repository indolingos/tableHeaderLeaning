<?php
defined("BASEPATH") or exit("No direct script access allowed");

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_stb_cutting_new';
    protected $table_item = 'tm_stb_cutting_item_new';

    public function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != "" && $dto != "") {
            $dfrom = formatYmd($dfrom);
            $dto = formatYmd($dto);
            $and = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
        WITH CTE AS (
            SELECT DISTINCT a.id AS NO, 'new' AS jenis_dokumen, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                ab.i_realisasi, c.e_bagian_name AS i_bagian_tujuan,
                a.e_remark, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name, a.i_bagian, k.id_closing,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto,
                a.id_company,
                a.d_document AS document_ymd,
                '$this->table_header' AS tablename
            FROM tm_stb_cutting_new a
            LEFT JOIN (
                SELECT a.id_document, string_agg(DISTINCT c.i_document,', ' ORDER BY c.i_document) AS i_realisasi
                FROM tm_stb_cutting_item_new a
                INNER JOIN tm_realisasi_cutting_item b ON (b.id = a.id_realisasi_item)
                INNER JOIN tm_realisasi_cutting c ON (c.id = b.id_document)
                WHERE c.id_company = $this->id_company
                GROUP BY 1
                ORDER BY 1
            ) ab ON (ab.id_document = a.id)
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            INNER JOIN tr_bagian c ON (a.i_bagian_tujuan = c.i_bagian AND a.id_company_tujuan = c.id_company)
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            /*WHERE a.i_status <> '5'
            AND a.id_company = '$this->id_company'
            $and
            AND a.i_bagian IN (
                SELECT i_bagian FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                AND id_company = '$this->id_company'
                AND username = '$this->username'
            )*/
            WHERE a.i_status <> '5'
            $and
            AND ((a.id_company = '$this->id_company'
                AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover
                    WHERE i_departement = '$this->i_departement'
                    AND id_company = '$this->id_company'
                    AND username = '$this->username'
                )
            ) OR (a.id_company_tujuan = '$this->id_company' $and))

            UNION ALL

            SELECT DISTINCT 0 AS NO, 'old' AS jenis_dokumen, a.id AS id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                null AS i_realisasi, NULL AS i_bagian_tujuan,
                a.e_remark, e_status_name, label_color, a.i_status, l.i_level, l.e_level_name, a.i_bagian, k.id_closing,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto,
                a.id_company,
                a.d_document AS document_ymd,
                'tm_stb_cutting' AS tablename
            FROM
                tm_stb_cutting a
            INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
            LEFT JOIN public.tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status <> '5' AND a.id_company = '$this->id_company' $and
            AND a.i_bagian IN (SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')
            ORDER BY document_ymd DESC
        )
        SELECT
            NO, jenis_dokumen, id, i_document, d_document, i_realisasi, i_bagian_tujuan, e_remark, e_status_name, label_color,
            i_status, i_level, e_level_name, i_bagian, id_closing,
            i_menu, folder, dfrom, dto, id_company, document_ymd, tablename
        FROM CTE
        ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, document_ymd DESC
        SQL;

        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id         = $data['id'];
            $i_status   = trim($data['i_status']);
            $i_level    = trim($data['i_level']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $ibagian = $data['i_bagian'];
            $id_company = $data['id_company'];
            $d_document = $data['d_document'];
            $tablename = $data['tablename'];
            $jenis_dokumen = $data['jenis_dokumen'];
            $id_closing = $data['id_closing'];

            $data       = '';

            if (check_role($i_menu, 2)) {
                if ($tablename == $this->table_header && $jenis_dokumen == 'new') {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                } else {
                    $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view_old/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
                }
            }
            if ($this->id_company == $id_company && $id_closing == null) {
                if (check_role($i_menu, 3) && ($tablename == $this->table_header) && ($jenis_dokumen == 'new')) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2' && ($tablename == $this->table_header) && ($jenis_dokumen == 'new')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1') && ($tablename == $this->table_header) && ($jenis_dokumen == 'new')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }

                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    if ($tablename == $this->table_header && $jenis_dokumen == 'new') {
                        $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$ibagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    } else {
                        $data .= "<a href=\"#\" title='Print STB' onclick='cetak_old(\"$id\",\"$dfrom\",\"$dto\",\"$ibagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    if ($tablename == $this->table_header) {
                        $data .= "<a href=\"#\" title='Checklist Sheet' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$ibagian\", \"cetak_sheet\"); return false;'><i class='ti-printer text-primary fa-lg mr-3'></i></a>";
                    } else {
                        $data .= "<a href=\"#\" title='Checklist Sheet' onclick='cetak_old(\"$id\",\"$dfrom\",\"$dto\",\"$ibagian\", \"cetak_sheet_old\"); return false;'><i class='ti-printer text-primary fa-lg mr-3'></i></a>";
                    }
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('jenis_dokumen');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_status');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_bagian');
        $datatables->hide('id_company');
        $datatables->hide('document_ymd');
        $datatables->hide('tablename');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function data_referensi($dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = formatYmd($dfrom);
            $dto   = formatYmd($dto);
            $and   = "AND b.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "WITH cte AS (
                    SELECT a.id, b.i_document, g.id AS id_company_referensi, upper(g.short) AS company, -- COMPANY
                    a.id_product_wip, c.i_product_wip, c.e_product_wipname, -- PRODUCT WIP
                    e.e_color_name, s.e_size_name, -- COLOR DAN SIZE
                    round(a.n_quantity_product,2) AS n_quantity_product,
                    a.id_material, d.i_material, d.e_material_name, -- MATERIAL
                    f.e_satuan_name,
                    a.v_set, a.v_gelar,
                    a.n_quantity_realisasi,
                    a.n_quantity_gelaran_realisasi,
                    to_char(a.d_realisasi, 'DD-MM-YYYY HH24:MI') AS d_realisasi,
                    b.d_document,
                    a.e_remark,
                    ROW_NUMBER() OVER (ORDER BY a.id) AS i
                    FROM tm_realisasi_cutting_item a
                    INNER JOIN tm_realisasi_cutting b ON (b.id = a.id_document)
                    INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
                    INNER JOIN tr_material d ON (d.id = a.id_material)
                    INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
                    INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
                    INNER JOIN public.company g on (a.id_company_referensi = g.id)
                    LEFT JOIN tr_size s ON s.id = c.id_size
                    WHERE b.i_status = '6' $and
                    AND b.id_company = '$this->id_company'
                )
                SELECT DISTINCT a.id, a.id_company_referensi, a.company, a.i_document,-- COMPANY & ID
                a.id_product_wip, a.i_product_wip, a.e_product_wipname, a.e_color_name, a.e_size_name, a.n_quantity_product, -- PRODUCT
                a.id_material, a.i_material, a.e_material_name, a.e_satuan_name, a.v_set, a.v_gelar, -- MATERIAL
                a.n_quantity_realisasi, a.n_quantity_gelaran_realisasi, a.d_realisasi, a.e_remark, -- REALISASI
                CASE WHEN /*j.id*/  i.id ISNULL THEN 'Tidak Sesuai Redaksi' ELSE 'Sesuai' END AS status,
                a.i, k.id_closing, (select count(i) as jumlah from CTE) As jml
                FROM cte a
                LEFT JOIN (
                    select a.id_product_wip, a.id_material, a.n_hasil_gelar, a.n_panjang_gelar, a.f_status, b.id
                    from tm_panel_item a
                    inner join tr_polacutting_new b on (a.id_marker = b.id_marker AND a.id_product_wip = b.id_product_wip AND a.id_material = b.id_material AND a.n_hasil_gelar = b.v_set AND a.n_panjang_gelar = (b.v_gelar*100) AND b.f_marker_utama= TRUE AND b.f_status = TRUE)
                ) i on (a.id_product_wip = i.id_product_wip AND a.id_material = i.id_material AND a.v_set = i.n_hasil_gelar AND (a.v_gelar * 100) = i.n_panjang_gelar AND i.f_status = TRUE)
                /*LEFT JOIN tm_panel_item i ON (a.id_product_wip = i.id_product_wip AND a.id_material = i.id_material AND a.v_set = i.n_hasil_gelar AND (a.v_gelar * 100) = i.n_panjang_gelar AND i.f_status = TRUE)
                LEFT JOIN tr_polacutting_new j ON (i.id_marker = j.id_marker AND i.id_product_wip = j.id_product_wip AND i.id_material = j.id_material AND i.n_hasil_gelar = j.v_set AND i.n_panjang_gelar = (j.v_gelar*100) AND j.f_marker_utama= TRUE AND j.f_status = TRUE)*/
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.id NOT IN (
                    SELECT id_realisasi_item FROM tm_stb_cutting_item_new a
                    INNER JOIN tm_stb_cutting_new b ON a.id_document = b.id
                    WHERE b.i_status IN ('1', '2', '3', '6')
                )";

        $datatables->query($sql);

        $datatables->add('action', function ($data) {
            $i = $data["i"];
            $id = $data['id'];
            $id_company_referensi = $data['id_company_referensi'];
            $jml = $data['jml'];
            $id_closing = $data['id_closing'];

            $data   = '';
            if($id_closing == null) {
                $data .= "<label class='custom-control custom-checkbox'>
                    <input type='checkbox' id='chk$i' name='chk$i' class='custom-control-input listitem'>
                    <span class='custom-control-indicator'></span>
                    <span class='custom-control-description'></span>
                    <input id='id$i' name='id$i' value='$id' type='hidden'>
                    <input id='id_company_referensi$i' name='id_company_referensi$i' value='$id_company_referensi' type='hidden'>
                    <input id='jml' name='jml' value='$jml' type='hidden'>";
            }
            return $data;
        });

        $datatables->edit('status', function ($data) {
            $status = $data['status'];
            $color = ($status == 'Sesuai') ? 'success' : 'danger';
            return '<span class="label label-' . $color . ' label-rouded">' . $status . '</span>';
        });

        $datatables->hide('id_company_referensi');
        $datatables->hide('n_quantity_gelaran_realisasi');
        $datatables->hide('i');
        $datatables->hide('jml');
        $datatables->hide('id_material');
        $datatables->hide('id_product_wip');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement
            FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON (
                b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            )
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (
                d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement
            )
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement'
            AND username = '$this->username' AND a.id_company = '$this->id_company'
			ORDER BY 4, 3 ASC NULLS LAST");
    }

    public function bagian_tujuan($id_company)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id_company = $id_company AND i_type = '08'";

        return $this->db->query($sql);
    }

    public function runningnumber($thbl, $tahun)
    {
        $cek = $this->db->query(
            "SELECT  substring(i_document, 1, 3) AS kode
            FROM tm_stb_cutting
            WHERE i_status <> '5' AND id_company = '$this->id_company'
            ORDER BY id DESC"
        );
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = "STB";
        }
        $query = $this->db->query("SELECT max(substring(i_document, 10, 4)) AS max
            FROM tm_stb_cutting
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND id_company = '$this->id_company'
            AND substring(i_document, 1, 3) ILIKE '%$kode%'");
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

    public function data_detail($id)
    {
        $sql = "WITH cte AS (
                    SELECT a.id, g.id AS id_company_referensi, upper(g.short) AS company, -- COMPANY
                    a.id_product_wip, c.i_product_wip, c.e_product_wipname, -- PRODUCT WIP
                    e.e_color_name, h.e_size_name, -- COLOR DAN SIZE
                    round(a.n_quantity_product,2) AS n_quantity_product,
                    a.id_material, d.i_material, d.e_material_name, -- MATERIAL
                    f.e_satuan_name,
                    a.v_set, a.v_gelar,
                    a.n_quantity_realisasi,
                    a.n_quantity_gelaran_realisasi::NUMERIC(20, 5) n_quantity_gelaran_realisasi,
                    b.i_document,
                    to_char(a.d_realisasi, 'DD-MM-YYYY HH24:MI') AS d_realisasi,
                    a.e_remark, i.id AS id_panel_item, i.bagian AS bagian_panel,
                    i.n_qty_penyusun, (a.n_quantity_gelaran_realisasi * a.v_set * i.n_qty_penyusun)::NUMERIC(20, 5) AS qty_panel
                    FROM tm_realisasi_cutting_item a
                    INNER JOIN tm_realisasi_cutting b ON (b.id = a.id_document)
                    INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
                    INNER JOIN tr_material d ON (d.id = a.id_material)
                    INNER JOIN tr_color e ON (e.i_color = c.i_color AND c.id_company = e.id_company)
                    INNER JOIN tr_satuan f ON (f.i_satuan_code = d.i_satuan_code AND d.id_company = f.id_company)
                    INNER JOIN public.company g on (a.id_company_referensi = g.id)
                    LEFT JOIN tr_size h ON h.id = c.id_size
                    INNER JOIN tm_panel_item i ON (a.id_product_wip = i.id_product_wip AND a.id_material = i.id_material AND a.v_set = i.n_hasil_gelar AND (a.v_gelar * 100) = i.n_panjang_gelar AND i.f_status = TRUE)
                    INNER JOIN tr_polacutting_new j ON (i.id_product_wip = j.id_product_wip AND i.id_material = j.id_material AND i.n_hasil_gelar = j.v_set AND i.n_panjang_gelar = (j.v_gelar*100) AND i.id_marker = j.id_marker AND j.f_marker_utama= TRUE AND j.f_status = TRUE)
                    WHERE a.id IN ($id)
                ) SELECT DISTINCT a.id, a.id_company_referensi, a.company, -- COMPANY & ID
                a.id_product_wip, a.i_product_wip, a.e_product_wipname, a.e_color_name, a.e_size_name, a.n_quantity_product, -- PRODUCT
                a.id_material, a.i_material, a.e_material_name, a.e_satuan_name, a.v_set, a.v_gelar, -- MATERIAL
                a.i_document, a.n_quantity_realisasi, a.n_quantity_gelaran_realisasi, a.d_realisasi, a.e_remark, -- REALISASI
                a.id_panel_item, a.bagian_panel, a.n_qty_penyusun, round(qty_panel,2) AS qty_panel -- PANEL
                FROM cte a
                WHERE a.id NOT IN (
                    SELECT id_realisasi_item FROM tm_stb_cutting_item_new a
                    INNER JOIN tm_stb_cutting_new b ON a.id_document = b.id
                    WHERE b.i_status IN ('1', '2', '3', '6')
                )
                ORDER BY 16, 4, 10, 21";

        // var_dump($sql); die;
        return $this->db->query($sql);
    }

    public function runningid()
    {
        $this->db->select("max(id) AS id");
        $this->db->from("tm_stb_cutting_new");
        return $this->db->get()->row()->id + 1;
    }

    public function simpan_header($id, $i_document, $d_document, $i_bagian, $i_bagian_tujuan, $id_company_tujuan, $e_remark, $id_jenis_barang_keluar)
    {
        $data = array(
            'id' => $id,
            'id_company' => $this->id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'i_bagian_tujuan' => $i_bagian_tujuan,
            'id_company_tujuan' => $id_company_tujuan,
            'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
            'e_remark' => $e_remark
        );
        $this->db->insert('tm_stb_cutting_new', $data);
    }

    public function simpan_item($id, $id_realisasi_item, $id_panel_item, $n_quantity, $e_remark_item)
    {
        $data = array(
            'id_document' => $id,
            'id_realisasi_item' => $id_realisasi_item,
            'id_panel_item' => $id_panel_item,
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity,
            'e_remark' => $e_remark_item,
        );
        $this->db->insert('tm_stb_cutting_item_new', $data);
    }

    public function get_data_headers($id)
    {
        $sql = "SELECT a.*, b.e_bagian_name, d.name AS company_tujuan, c.e_bagian_name AS bagian_tujuan, e.e_jenis_name
                FROM tm_stb_cutting_new a
                INNER JOIN tr_bagian b ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company
                INNER JOIN tr_bagian c ON a.i_bagian_tujuan = c.i_bagian AND a.id_company_tujuan = c.id_company
                INNER JOIN public.company d ON a.id_company_tujuan = d.id
                INNER JOIN tr_jenis_barang_keluar e ON a.id_jenis_barang_keluar = e.id
                WHERE a.id = $id";

        return $this->db->query($sql);
    }

    public function get_data_headers_old($id)
    {
        $this->db->select('a.*, b.e_bagian_name, c.name, d.e_jenis_name');
        $this->db->from('tm_stb_cutting a');
        $this->db->join('tr_bagian b', 'b.i_bagian = a.i_bagian and a.id_company = b.id_company');
        $this->db->join('public.company c', 'c.id = a.id_company_tujuan');
        $this->db->join('tr_jenis_barang_keluar d', 'd.id = a.id_jenis_barang_keluar','left');
        $this->db->where('a.id', $id);
        return $this->db->get();
    }

    public function get_data_items($id)
    {
        $sql = "SELECT DISTINCT a.id AS id_item,
        c.id_product_wip, e.i_product_wip, e.e_product_wipname||' ~ '||f.e_color_name AS e_product_wipname, f.e_color_name, g.e_size_name, c.n_quantity_product, -- DETAIL PRODUCT
        a.id_realisasi_item, d.i_document, c.d_realisasi, c.n_quantity_realisasi, c.n_quantity_gelaran_realisasi, -- DETAIL REALISASI
        c.id_material, h.i_material, h.e_material_name, i.e_satuan_name, c.v_gelar, -- MATERIAL
        a.id_panel_item, (c.n_quantity_gelaran_realisasi * c.v_set * j.n_qty_penyusun) AS qty_panel,
        j.bagian AS bagian_panel, j.n_qty_penyusun, a.n_quantity, a.e_remark
        FROM tm_stb_cutting_item_new a
        INNER JOIN tm_stb_cutting_new b ON a.id_document = b.id
        INNER JOIN tm_realisasi_cutting_item c ON a.id_realisasi_item = c.id
        INNER JOIN tm_realisasi_cutting d ON c.id_document = d.id
        INNER JOIN tr_product_wip e ON c.id_product_wip = e.id
        INNER JOIN tr_color f ON e.i_color = f.i_color AND e.id_company = f.id_company
        INNER JOIN tr_size g ON e.id_size = g.id
        INNER JOIN tr_material h ON c.id_material = h.id
        INNER JOIN tr_satuan i ON (h.i_satuan_code = i.i_satuan_code AND h.id_company = i.id_company )
        INNER JOIN tm_panel_item j ON a.id_panel_item = j.id
        LEFT JOIN tr_polacutting_new k ON (j.id_product_wip = k.id_product_wip AND j.id_material = k.id_material AND j.n_hasil_gelar = k.v_set AND j.n_panjang_gelar = (k.v_gelar*100) AND j.id_marker = k.id_marker AND k.f_marker_utama= TRUE)
        WHERE a.id_document = $id
        ORDER BY 1 ASC";

        return $this->db->query($sql);
    }

    public function get_data_headers_print($id)
    {
        $sql = "SELECT a.*, b.e_bagian_name, c.name, d.e_jenis_name,
                a.d_document AS date_document,
                c.name AS e_bagian_receive_name, c.name AS e_company_receive_name
                FROM tm_stb_cutting_new a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
                INNER JOIN public.company c ON c.id = a.id_company_tujuan
                LEFT JOIN tr_jenis_barang_keluar d ON d.id = a.id_jenis_barang_keluar
                WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    public function get_data_items_view($id)
    {
        $sql = "SELECT a.*, b.n_qty_penyusun, b.i_panel, bagian, i_material, e_material_name, d.id_product_wip,
                    d.id_material, i_product_wip, e_product_wipname||' ~ '||e_color_name AS e_product_wipname, e_color_name,
                    d.n_quantity_gelaran_realisasi, s.e_satuan_name, ss.e_remark AS e_size_remark
                FROM tm_stb_cutting_item_new a
                INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                INNER JOIN tr_material c ON c.id = b.id_material
                INNER JOIN tm_realisasi_cutting_item d ON d.id = a.id_realisasi_item
                INNER JOIN tr_product_wip e ON e.id = d.id_product_wip
                INNER JOIN tr_color cc ON cc.i_color = e.i_color AND cc.id_company = e.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = e.i_satuan_code AND s.id_company = e.id_company
                LEFT JOIN tr_size ss ON ss.id = e.id_size
                WHERE a.id_document = '$id'
                order by a.id ASC";

        return $this->db->query($sql);
    }

    public function get_data_items_view_old($id)
    {
        $sql = "SELECT a.*, b.i_panel, bagian, i_material, e_material_name, d.id_product_wip,
                    d.id_material, i_product_wip, e_product_wipname, e_color_name,
                    d.n_jumlah_gelar AS quantity_schedule, s.e_satuan_name, ss.e_remark AS e_size_remark
                FROM tm_stb_cutting_item a
                INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                INNER JOIN tr_material c ON c.id = b.id_material
                INNER JOIN tm_schedule_cutting_item d ON d.id = a.id_schedule_item
                INNER JOIN tr_product_wip e ON e.id = d.id_product_wip
                INNER JOIN tr_color cc ON cc.i_color = e.i_color AND cc.id_company = e.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = e.i_satuan_code AND s.id_company = e.id_company
                LEFT JOIN tr_size ss ON ss.id = e.id_size
                WHERE a.id_document = '$id'
                order by a.id ASC";

        return $this->db->query($sql);
    }

    public function get_data_items_cetak($id, $is_sum=false)
    {
        $sql = "SELECT a.*, b.i_panel, bagian, i_material, e_material_name, d.id_product_wip,
                    d.id_material, i_product_wip, e_product_wipname||' ~ '||e_color_name||' ~ '||ss.e_remark AS e_product_wipname, e_color_name, n_qty_penyusun,
                    d.n_quantity_gelaran_realisasi, s.e_satuan_name, ss.e_remark AS e_size_remark
                FROM tm_stb_cutting_item_new a
                INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                INNER JOIN tr_material c ON c.id = b.id_material
                INNER JOIN tm_realisasi_cutting_item d ON d.id = a.id_realisasi_item
                INNER JOIN tr_product_wip e ON e.id = d.id_product_wip
                INNER JOIN tr_color cc ON cc.i_color = e.i_color AND cc.id_company = e.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = e.i_satuan_code AND s.id_company = e.id_company
                LEFT JOIN tr_size ss ON ss.id = e.id_size
                WHERE a.id_document = '$id'
                order by a.id ASC";

        if ($is_sum) {
            $sql = <<<SQL
                WITH CTE AS ($sql)
                /* SELECT DISTINCT i_product_wip AS i_material, n_quantity_gelaran_realisasi, e_product_wipname, e_material_name, 'SET' AS e_satuan_name, e_remark,
                    round(n_quantity / n_qty_penyusun,0) AS n_quantity
                FROM CTE */ /*GROUP BY 1,2,3,4,5*/
                SELECT DISTINCT i_material,n_quantity_gelaran_realisasi,e_product_wipname,e_material_name,e_satuan_name,e_remark, round(n_quantity,0) AS n_quantity FROM (
                    SELECT id_panel_item, i_panel, bagian, i_product_wip AS i_material,
                    n_quantity_gelaran_realisasi,
                    e_product_wipname,
                    e_material_name,
                    'SET' AS e_satuan_name,
                    e_remark,
                    sum(n_quantity / NULLIF(n_qty_penyusun, 0)) AS n_quantity
                    FROM
                    CTE
                    GROUP BY 1,2,3,4,5,6,7,8,9
                ) a
                ORDER BY 1, 3,4
            SQL;
        }

        return $this->db->query($sql);
    }

    public function get_data_items_cetak_new($id, $is_sum=false)
    {
        $sql = "SELECT a.*, b.i_panel, bagian, i_material, e_material_name, d.id_product_wip,
                    d.id_material, i_product_wip, e_product_wipname, e_color_name, n_qty_penyusun,
                    d.n_quantity_gelaran_realisasi, s.e_satuan_name, ss.e_remark AS e_size_remark
                FROM tm_stb_cutting_item_new a
                INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                INNER JOIN tr_material c ON c.id = b.id_material
                INNER JOIN tm_realisasi_cutting_item d ON d.id = a.id_realisasi_item
                INNER JOIN tr_product_wip e ON e.id = d.id_product_wip
                INNER JOIN tr_color cc ON cc.i_color = e.i_color AND cc.id_company = e.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = e.i_satuan_code AND s.id_company = e.id_company
                LEFT JOIN tr_size ss ON ss.id = e.id_size
                WHERE a.id_document = '$id'
                order by a.id ASC";

        if ($is_sum) {
            $sql = <<<SQL
                WITH CTE AS ($sql)
                SELECT DISTINCT i_product_wip AS i_material, e_product_wipname, e_material_name, 'SET' AS e_satuan_name, e_remark, n_quantity
                FROM CTE
            SQL;
        }

        return $this->db->query($sql);
    }

    public function update_header($id, $d_document, $i_bagian_tujuan, $id_jenis_barang_keluar, $e_remark)
    {
        $data = array(
            'd_document' => $d_document,
            'i_bagian_tujuan' => $i_bagian_tujuan,
            'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
            'e_remark' => $e_remark
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stb_cutting_new', $data);
    }

    public function update_item($id_item, $n_quantity, $e_remark_item)
    {
        $data = array(
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity,
            'e_remark' => $e_remark_item,
        );
        $this->db->where('id', $id_item);
        $this->db->update('tm_stb_cutting_item_new', $data);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_stb_cutting_new a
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
                        'e_approve' => $this->session->username,
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stb_cutting_new');", FALSE);
            }
        } else {
            $data = [
                "i_status" => $istatus,
            ];
        }
        $this->db->where("id", $id);
        $this->db->update("tm_stb_cutting_new", $data);
    }

    public function estatus($istatus)
    {
        $this->db->select("e_status_name");
        $this->db->from("tr_status_document");
        $this->db->where("i_status", $istatus);
        return $this->db->get()->row()->e_status_name;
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

    public function running_number($tgl, $i_bagian, $id_company_tujuan, $i_bagian_tujuan, $id_jenis_barang_keluar)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, $i_bagian_tujuan, $tgl, $this->table_header, null, null, $id_company_tujuan, null, null, null, $this->id_company, $this->i_menu, $id_jenis_barang_keluar);
        return $running_number->generate();
    }


    /** old function */
    public function get_data_headers_print_old($id)
    {
        $sql = "SELECT a.*, b.e_bagian_name, c.name, d.e_jenis_name,
                a.d_document AS date_document,
                c.name AS e_bagian_receive_name, c.name AS e_company_receive_name
                FROM tm_stb_cutting a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
                INNER JOIN public.company c ON c.id = a.id_company_tujuan
                LEFT JOIN tr_jenis_barang_keluar d ON d.id = a.id_jenis_barang_keluar
                WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    public function get_data_items_cetak_old($id, $is_sum=false)
    {
        $sql = "SELECT a.*, b.i_panel, bagian, i_material, e_material_name, d.id_product_wip,
                    d.id_material, i_product_wip, e_product_wipname, e_color_name, n_qty_penyusun,
                    d.n_jumlah_gelar AS quantity_schedule, s.e_satuan_name, ss.e_remark AS e_size_remark
                FROM tm_stb_cutting_item a
                INNER JOIN tm_panel_item b ON b.id = a.id_panel_item
                INNER JOIN tr_material c ON c.id = b.id_material
                INNER JOIN tm_schedule_cutting_item d ON d.id = a.id_schedule_item
                INNER JOIN tr_product_wip e ON e.id = d.id_product_wip
                INNER JOIN tr_color cc ON cc.i_color = e.i_color AND cc.id_company = e.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = e.i_satuan_code AND s.id_company = e.id_company
                LEFT JOIN tr_size ss ON ss.id = e.id_size
                WHERE a.id_document = '$id'
                order by a.id ASC";

        if ($is_sum) {
            $sql = <<<SQL
                WITH CTE AS ($sql)
                SELECT DISTINCT i_product_wip AS i_material, e_product_wipname, e_material_name, 'SET' AS e_satuan_name, e_remark, /* sum(n_quantity) AS */ round(n_quantity / n_qty_penyusun,0) AS n_quantity
                FROM CTE /* GROUP BY 1,2,3,4,5 */
            SQL;
        }

        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */
