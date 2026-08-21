<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_stb_keluar_makloon_jasa';
    protected $table_item = 'tm_stb_keluar_makloon_jasa_item';

    function data($i_menu, $folder, $dfrom, $dto, $id_bagian)
    {
        $idcompany  = $this->id_company;

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
        } else {
            $dfrom = date('Y-m-01');
            $dto   = date('Y-m-d');
        }

        $bag = "";
        if ($id_bagian != '' && $id_bagian != 'all') {
            $bag = "AND aa.id_bagian_pembuat = '$id_bagian'";
        }

        $sql = <<<SQL
            WITH dept_cover AS (
                SELECT b.id
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b
                    ON b.i_bagian = a.i_bagian
                    AND a.id_company = b.id_company
                WHERE a.i_departement = '$this->i_departement'
                    AND a.id_company = '$this->id_company'
                    AND a.username = '$this->username'
            ), closing_data AS (
                SELECT
                    b.id_closing,
                    b.id_closing_transaction,
                    a.i_periode
                FROM tm_closing a
                INNER JOIN tm_closing_item b
                    ON b.id_closing = a.id
                WHERE a.id_company = $this->id_company
                    AND b.f_open_closing = false
            ), CTE AS (
                SELECT
                    DISTINCT
                    aa.id as no,
                    aa.id,
                    aa.i_document,
                    to_char(aa.d_document, 'dd-mm-yyyy') as d_document,
                    concat(e.e_bagian_name, ' (', e.i_bagian, ')') as e_bagian_pembuat,
                    concat(ee.e_bagian_name, ' (', ee.i_bagian, ')') as e_bagian_penerima,
                    b.i_referensi_om,
                    to_char(b.d_referensi_om, 'dd-mm-yyyy') as d_referensi_om,
                    b.i_referensi_sj,
                    concat(c.e_customer_name, ' (', c.i_customer, ')') as e_customer_name,
                    aa.e_remark,
                    e_status_name,
                    label_color,
                    l.i_level,
                    l.e_level_name,
                    td.i_departement,
                    td.e_departement_name,
                    aa.i_status,
                    k.id_closing
                FROM
                    tm_stb_keluar_makloon_jasa aa
                INNER JOIN tm_penerimaan_order a ON
                    (a.id_document_om = aa.id_document_om)
                INNER JOIN tm_spj b ON
                    (b.id = a.id_document_reff)
                INNER JOIN tr_customer c ON
                    (c.id = b.id_customer)
                inner join tr_type_makloon_base d on
                    (d.id = aa.id_type_makloon)
                inner join tr_bagian e on
                    (e.id = aa.id_bagian_pembuat)
                inner join tr_bagian ee on
                    (ee.id = aa.id_bagian_penerima)
                INNER JOIN tr_status_document st ON
                    (st.i_status = aa.i_status)
                LEFT JOIN public.tr_menu_approve f on
                    (aa.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
                LEFT JOIN public.tr_departement td on (f.i_departement = td.i_departement)
                LEFT JOIN public.tm_menu g ON (g.i_menu = '$i_menu')
                LEFT JOIN closing_data k ON g.id_closing_transaction = k.id_closing_transaction AND k.i_periode = EXTRACT(YEAR FROM aa.d_document)::text || LPAD(EXTRACT(MONTH FROM aa.d_document)::text, 2, '0')
                WHERE aa.i_status <> '5' and a.i_status = '6'
                    and aa.id_company = '$idcompany'
                    AND aa.d_document BETWEEN '$dfrom' AND '$dto'
                    AND EXISTS (
                        SELECT 1
                        FROM dept_cover dc
                        WHERE dc.id = aa.id_bagian_pembuat
                    )
                    AND EXISTS (
                        SELECT 1
                        FROM dept_cover dc
                        WHERE dc.id = aa.id_bagian_penerima
                    )
                    $bag
            )
            SELECT no, id, i_document, d_document, e_bagian_pembuat, e_bagian_penerima, i_referensi_om, d_referensi_om, i_referensi_sj,
                    e_customer_name, e_remark, e_status_name, label_color, i_level, e_level_name, i_departement, e_departement_name, i_status, id_closing
            FROM CTE
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $departemen = /* ($data['e_departement_name']==null) ? $data['e_bagian_pembuat'] : */ $data['e_departement_name'] ;
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name']. ' ' . $departemen;
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) use($i_menu, $folder, $dfrom, $dto, $id_bagian) {
            $id      = trim($data['id']);
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 5) && $i_status == '6') {
                    $data .= "<a href=\"#\" title='Print STB' onclick='printstb(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-info mr-3'></i></a>";
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$id_bagian\"); return false;'><i class='ti-close fa-lg text-danger mr-3'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('i_departement');
        $datatables->hide('e_departement_name');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    function dataom($i_menu, $folder, $dfrom, $dto, $id_bagian)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and b.d_referensi_om BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        require_once APPPATH . 'libraries/Referensi_om_jasa.php';
        $referensi = new Referensi_om_jasa($this->id_company, $dfrom, $dto);
        /** mengembalikan syntax SQL membawa
         *  id table tm_penerimaan_order,
         *  kolom persentase_document
         * */
        $sql_penerimaan_persen = $referensi->get_sql_penerimaan_order_spb();

        /** filter user cover */
        // $where_bagian_cover = "AND a.id_bagian_penerima IN (SELECT
        //         b.id
        //     FROM
        //         tr_departement_cover a
        //     INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
        //     WHERE
        //         i_departement = '" . $this->session->userdata('i_departement') . "'
        //         AND i_level = '" . $this->session->userdata('i_level') . "'
        //         AND a.id_company = '" . $this->session->userdata('id_company') . "'
        //         AND username = '" . $this->session->userdata('username') . "')";

        $sql = <<<SQL
            WITH CTE AS (
                $sql_penerimaan_persen
            ), dept_cover AS (
                SELECT b.id
                FROM tr_departement_cover a
                INNER JOIN tr_bagian b
                    ON b.i_bagian = a.i_bagian
                    AND a.id_company = b.id_company
                WHERE a.i_departement = '$this->i_departement'
                    AND a.id_company = '$this->id_company'
                    AND a.username = '$this->username'
            ), closing_data AS (
                SELECT
                    b.id_closing,
                    b.id_closing_transaction,
                    a.i_periode
                FROM tm_closing a
                INNER JOIN tm_closing_item b
                    ON b.id_closing = a.id
                WHERE a.id_company = $this->id_company
                    AND b.f_open_closing = false
            )
            SELECT
                DISTINCT
                a.id AS no,
                a.id,
                b.id as id_spj,
                a.id_document_om,
                a.e_table_name,
                concat(e.e_bagian_name, ' (', e.i_bagian, ')') as e_bagian_pembuat,
                b.i_referensi_om,
                to_char(b.d_referensi_om, 'dd-mm-yyyy') AS d_referensi_om,
                b.i_referensi_sj,
                a.e_remark,
                k.id_closing,
                string_agg(i_product,', ' ORDER BY i_product) AS i_product,
                STRING_AGG(DISTINCT
                    kode_fix, '|'
                    ORDER BY kode_fix ASC
                ) AS e_product_name,
                round(sum(COALESCE(l.n_quantity,0)),2) AS n_order, round(sum(COALESCE(l.n_realisasi,0)),2) AS n_kirim, round((sum(COALESCE(l.n_realisasi,0)) / sum(COALESCE(l.n_quantity,0))),2) AS n_realisasi
            FROM
                tm_penerimaan_order a
            INNER JOIN tm_spj b ON b.id = a.id_document_reff
            INNER JOIN tr_customer c ON
                (c.id = b.id_customer)
            inner join tr_bagian e on
                (e.id = a.id_bagian_pembuat)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            /* LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(b.d_referensi_om, 'yyyymm')) */
            LEFT JOIN closing_data k ON gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = EXTRACT(YEAR FROM a.d_receive)::text || LPAD(EXTRACT(MONTH FROM a.d_receive)::text, 2, '0')
            LEFT JOIN CTE l ON (l.id_document = a.id),
            LATERAL (
                SELECT concat('<span hidden>', l.i_product, '</span>',l.e_product_name, ' ~ <font color=red><b>SISA ORDER : ', round(l.n_quantity - COALESCE(l.n_realisasi, 0),2) || '</b></font>') AS kode_fix
            ) ee
            WHERE
                a.i_status = '6'
                AND a.id_company = '$this->id_company'
                AND exists (
                    SELECT 1
                    FROM dept_cover dc
                    WHERE dc.id = a.id_bagian_penerima
                )
                $where
                --AND COALESCE(l.persentase_document, 0) < 1
                AND (l.n_quantity - COALESCE(l.n_realisasi, 0)) > 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11
            ORDER BY
                5 DESC
        SQL;
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql, FALSE);

        $datatables->edit('i_product', function ($data) {
            $kode_material = preg_replace('/(.+?),(.+?),(.+?),(.+?),(.+?),/', '$1,$2,$3,$4,$5<br>', $data['i_product']);
            return '<span>' .str_replace(",", "<br>", $kode_material). '</span>';
        });

        $datatables->edit('e_product_name', function ($data) {
            $nama = str_replace("|", "<br>", $data['e_product_name']);
            return "<span>$nama</span>";
        });

        $datatables->edit('n_realisasi', function ($data) {
            $n_realisasi = number_format($data['n_realisasi'], 2) * 100;
            if($n_realisasi > 80 && $n_realisasi <= 100) {
                $color = 'success';
            } else if ($n_realisasi > 40 && $n_realisasi <= 80) {
                $color = 'warning';
            } else {
                $color = 'red';
            }
            $html = '<span class="label label-' . $color . ' label-rounded text-right">' . $n_realisasi . '%</span>';
            return $html;
        });

        $datatables->add('action', function ($data) use($i_menu, $folder, $dfrom, $dto, $id_bagian) {
            $id      = trim($data['id']);
            $id_spj      = trim($data['id_spj']);
            $id_document_om = trim($data['id_document_om']);
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambah/$id/$id_document_om/$dfrom/$dto/$id_bagian\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_spj');
        $datatables->hide('id_document_om');
        $datatables->hide('e_table_name');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function gudang()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
            AND a.i_type IN ('36','23','10','09','12')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function getdataom($id, $id_om)
    {
        return $this->db->query(
            "SELECT
                DISTINCT
                a.id,
                b.id as id_spj,
                a.id_document_om,
                a.id_bagian_pembuat,
                a.id_bagian_penerima,
                a.e_table_name,
                a.id_type_makloon,
                b.id_customer,
                concat(d.e_type_makloon_name, ' (', d.i_type_makloon, ')') as e_type_makloon_name,
                concat(c.e_customer_name, ' (', c.i_customer, ')') as e_customer_name,
                b.i_referensi_om,
                b.i_referensi_sj,
                to_char(b.d_referensi_om, 'dd-mm-yyyy') AS d_referensi_om,
                a.e_remark
            FROM
                tm_penerimaan_order a
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff)
            INNER JOIN tr_customer c ON
                (c.id = b.id_customer)
            inner join tr_type_makloon_base d on
                (d.id = a.id_type_makloon)
            WHERE
                a.id = '$id' AND a.id_document_om = '$id_om'
                AND a.i_status = '6'
        ", FALSE);
    }

    public function getdataomitem($id, $id_om)
    {
        return $this->db->query(
            "WITH sisa AS (
                SELECT
                    b.id, g.id_product, g.e_table_name, sum(g.n_quantity) AS n_quantity
                FROM tm_penerimaan_order_item  a
                INNER JOIN tm_penerimaan_order b ON b.id = a.id_document
                INNER JOIN tr_satuan c ON c.id = a.id_satuan
                INNER JOIN tm_spj d ON d.id_referensi_makloon = b.id_document_om AND d.e_table_name = b.e_table_name AND d.id = b.id_document_reff
                INNER JOIN tm_spj_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name
                INNER JOIN tm_sj f ON f.id_document_reff = d.id AND f.e_table_name = 'tm_spj' AND f.i_status IN ('1','2','3','6')
                INNER JOIN tm_sj_item g ON g.id_document = f.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name
                WHERE a.id_document = $id
                GROUP BY 1,2,3 ORDER BY 1,2
            )
            SELECT
                a.id,
                b.id as id_spj,
                a.id_document_om,
                ab.e_table_name,
                a.id_type_makloon,
                ab.id_product,
                ab.i_product_jasa,
                ab.e_product_jasa_name,
                ab.id_satuan,
                concat(c.e_satuan_name, ' (', c.i_satuan_code, ')') as e_satuan_name,
                999999 as n_stok, /* Tembak menembak dulu */
                ab.n_quantity,
                ab.n_quantity - coalesce(d.n_quantity, 0) as n_quantity_sisa,
                ab.e_table_name AS e_table_name_item,
                coalesce(pc.e_color_name, 'TIDAK ADA') AS e_color_name,
                coalesce(ps.e_size_name, 'TIDAK ADA') AS e_size_name
            FROM
                tm_penerimaan_order a
            inner join tm_penerimaan_order_item ab on
                (ab.id_document = a.id)
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff)
            inner join tr_satuan c on
                (c.id = ab.id_satuan)
            LEFT JOIN sisa d ON d.id = a.id AND d.id_product = ab.id_product AND d.e_table_name = ab.e_table_name
            LEFT JOIN tr_product_base pb ON pb.id = ab.id_product AND ab.e_table_name = 'tr_product_base'
            LEFT JOIN tr_color pc ON pc.i_color = pb.i_color AND pb.id_company = pc.id_company
            LEFT JOIN tr_size ps ON ps.id = pb.id_size
            WHERE
                a.id = '$id' AND a.id_document_om = '$id_om'
                AND a.i_status = '6' and ab.n_quantity - coalesce(d.n_quantity, 0) > 0
        ", FALSE);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_stb_keluar_makloon_jasa');
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian_pembuat', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_stb_keluar_makloon_jasa');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        /* $cek = $this->db->query("
            SELECT
                substring(i_document, 1, 3) AS kode
            FROM tm_stb_keluar_makloon_jasa
            WHERE i_status <> '5'
            AND id_bagian_pembuat = '$ibagian'
            AND id_company = '$this->id_company'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STB';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_stb_keluar_makloon_jasa
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND id_bagian_pembuat = '$ibagian'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 4) = substring('$thbl',1,4)
            AND id_company = '$this->id_company'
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
        } */
        $kode = 'STB';

        $sql = <<<SQL
            WITH CTE AS (
                SELECT i_type FROM tr_bagian WHERE id = $ibagian
            )
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
            FROM $this->table_header a
            INNER JOIN tr_bagian b ON b.id = a.id_bagian_pembuat
            WHERE b.i_type IN (SELECT i_type FROM CTE)
                AND a.id_company = $this->id_company
                AND to_char(d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_document LIKE '%$kode%';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        $kode_gudang = $this->get_kode_gudang($ibagian);

        return $kode . '-' . $kode_gudang . '-' . $thbl . '-' . sprintf('%06d', $count);
    }

    public function get_kode_gudang($id_bagian_pembuat)
    {
        $text = '-';

        $sql = <<<SQL
            SELECT e_kode_lokasi
            FROM tr_type a
            INNER JOIN tr_bagian b ON b.i_type = a.i_type
            WHERE b.id = $id_bagian_pembuat
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $text = $query->row()->e_kode_lokasi;
        }

        return $text;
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
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_stb_keluar_makloon_jasa a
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' and e_database = 'tm_stb_keluar_makloon_jasa'", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    /* $this->db->query(
                        "UPDATE tm_opbb_item a SET n_sisa = n_sisa - b.n_quantity FROM (
                            SELECT id_op, i_material, n_quantity, id_pp
                            FROM tm_btb_item
                            WHERE id_btb = '$id'
                        ) b WHERE a.id_op = b.id_op AND a.n_sisa >= b.n_quantity AND a.id_pp = b.id_pp AND a.i_material = b.i_material AND a.id_company = '$this->id_company'"
                    ); */
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d H:i:s'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stb_keluar_makloon_jasa');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stb_keluar_makloon_jasa', $data);
    }

    public function bagian($cari, $ibagian)
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' AND (a.i_bagian ilike '%$cari%' OR a.e_bagian_Name ilike '%$cari%') AND a.id <> $ibagian
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function type_makloon($cari)
    {
        return $this->db->query("SELECT id, i_type_makloon, concat(e_type_makloon_name, ' (', i_type_makloon, ')') as e_type_makloon_name FROM tr_type_makloon_base WHERE f_status = 't' and (i_type_makloon ilike '%$cari%' OR e_type_makloon_name ilike '%$cari%')
        ", false);
    }

    public function insertheader($id, $idocument, $ddocument, $idtypemakloon, $etablename, $ibagian, $remark, $idreferensiom, $igudang)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id'                => $id,
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'id_bagian_pembuat' => $igudang,
            'id_bagian_penerima'=> $ibagian,
            'id_type_makloon'   => $idtypemakloon,
            'id_document_om'    => $idreferensiom,
            'e_table_name'      => $etablename,
            'e_remark'          => $remark,
            'id_company'        => $idcompany,
            'd_entry'           => current_datetime(),
        );
        $this->db->insert('tm_stb_keluar_makloon_jasa', $data);
    }

    public function updateheader($id, $idocument, $ddocument, $idtypemakloon, $etablename, $ibagian, $remark, $idreferensiom, $igudang)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_document'        => $idocument,
            'd_document'        => $ddocument,
            'id_bagian_pembuat' => $igudang,
            'id_bagian_penerima'=> $ibagian,
            'id_type_makloon'   => $idtypemakloon,
            'id_document_om'    => $idreferensiom,
            'e_table_name'      => $etablename,
            'e_remark'          => $remark,
            'id_company'        => $idcompany,
            'd_update'          => current_datetime(),
            'i_status'          => '1',
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stb_keluar_makloon_jasa', $data);
    }

    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_stb_keluar_makloon_jasa_item');
    }

    public function insertdetail($id, $idproduct, $iproductjasa, $eproductjasa, $idsatuan, $nquantity, $note, $etablename)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_document'            => $id,
            'id_product'             => $idproduct,
            'i_product_jasa'         => $iproductjasa,
            'e_product_jasa_name'    => $eproductjasa,
            'id_satuan'    => $idsatuan,
            'n_quantity'        => $nquantity,
            'n_quantity_sisa'   => $nquantity,
            'e_remark'          => $note,
            'e_table_name'          => $etablename,
        );
        $this->db->insert('tm_stb_keluar_makloon_jasa_item', $data);
    }

    public function getdata($id)
    {
        return $this->db->query("
            SELECT
                DISTINCT
                aa.id,
                aa.i_document,
                to_char(aa.d_document, 'dd-mm-yyyy') as d_document,
                aa.i_status,
                b.id as id_spj,
                aa.id_document_om,
                aa.id_bagian_pembuat,
                aa.id_bagian_penerima,
                aa.e_table_name,
                aa.id_type_makloon,
                b.id_customer,
                concat(e.e_bagian_name, ' (', e.i_bagian, ')') as e_bagian_pembuat,
                concat(ee.e_bagian_name, ' (', ee.i_bagian, ')') as e_bagian_penerima,
                concat(d.e_type_makloon_name, ' (', d.i_type_makloon, ')') as e_type_makloon_name,
                concat(c.e_customer_name, ' (', c.i_customer, ')') as e_customer_name,
                b.i_referensi_om,
                b.i_referensi_sj,
                to_char(b.d_referensi_om, 'dd-mm-yyyy') AS d_referensi_om,
                aa.e_remark
            FROM
                tm_stb_keluar_makloon_jasa aa
            INNER JOIN tm_penerimaan_order a ON
                (a.id_document_om = aa.id_document_om)
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff)
            INNER JOIN tr_customer c ON
                (c.id = b.id_customer)
            inner join tr_type_makloon_base d on
                (d.id = aa.id_type_makloon)
            inner join tr_bagian e on
                (e.id = aa.id_bagian_pembuat)
            inner join tr_bagian ee on
                (ee.id = aa.id_bagian_penerima)
            WHERE
                aa.id = '$id'
                AND a.i_status = '6'
        ", FALSE);
    }

    public function getdataitem($id)
    {
        $data = $this->db->query("SELECT id_company, id_bagian_pembuat, id_type_makloon, d_document FROM tm_stb_keluar_makloon_jasa WHERE id = $id")->row();

        $idcompany = $data->id_company;
        $idcompany = $data->id_company;
        $periode = date('Ym', strtotime($data->d_document));
        $date_1 = date('Y-m-01', strtotime($data->d_document));
        /* $today = date('Y-m-d', strtotime($data->d_document));
        $jangkaawal = date('Y-m-01', strtotime($data->d_document));
        $jangkaakhir = date('Y-m-d', strtotime($data->d_document . "-1 days"));
        $periode = date('Ym', strtotime($data->d_document));

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        } */

        return $this->db->query(
            "WITH sisa AS (
                SELECT
                    b.id, g.id_product, g.e_table_name, sum(g.n_quantity) AS n_quantity
                FROM tm_stb_keluar_makloon_jasa_item a
                INNER JOIN tm_stb_keluar_makloon_jasa b ON b.id = a.id_document
                INNER JOIN tr_satuan c ON c.id = a.id_satuan
                INNER JOIN tm_spj d ON d.id_referensi_makloon = b.id_document_om AND d.e_table_name = b.e_table_name
                INNER JOIN tm_spj_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name
                INNER JOIN tm_sj f ON f.id_document_reff = d.id AND f.e_table_name = 'tm_spj' AND f.i_status IN ('1','2','3','6')
                INNER JOIN tm_sj_item g ON g.id_document = f.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name
                WHERE a.id_document <> $id
                GROUP BY 1,2,3 ORDER BY 1,2
            )
            SELECT
                aa.id,
                b.id as id_spj,
                aa.id_document_om,
                aab.e_table_name,
                aa.id_type_makloon,
                aab.id_product,
                aab.i_product_jasa,
                aab.e_product_jasa_name,
                aab.id_satuan,
                aab.e_remark,
                concat(c.e_satuan_name, ' (', c.i_satuan_code, ')') as e_satuan_name,
                z.n_saldo_akhir as n_stok, /* Tembak menembak dulu */
                ab.n_quantity as n_quantity_om,
                ab.n_quantity_sisa as n_quantity_om_sisa,
                aab.n_quantity,
                ab.n_quantity - COALESCE(f.n_quantity, 0) as n_quantity_sisa,
                coalesce(pc.e_color_name, 'TIDAK ADA') as e_color_name,
                coalesce(ps.e_size_name, 'TIDAK ADA') as e_size_name
            FROM
                tm_stb_keluar_makloon_jasa aa
            inner join tm_stb_keluar_makloon_jasa_item aab on
                (aab.id_document = aa.id)
            inner join tm_penerimaan_order a on
                (a.id_document_om = aa.id_document_om)
            inner join tm_penerimaan_order_item ab on
                (a.id = ab.id_document and ab.id_product = aab.id_product)
            INNER JOIN tm_spj b ON
                (b.id = a.id_document_reff)
            inner join tr_satuan c on
                (c.id = aab.id_satuan)
            LEFT JOIN sisa f ON f.id = aa.id AND f.id_product = aab.id_product AND f.e_table_name = aab.e_table_name
            LEFT JOIN f_mutasi_jasa_cabang(
                $data->id_company, '$periode', '9999-01-01', '9999-01-31', '$date_1', '$data->d_document', $data->id_bagian_pembuat, '6', $data->id_type_makloon
            ) z ON (z.id_product = aab.id_product and z.e_table_name = aab.e_table_name and z.id_company = aa.id_company and z.id_type_makloon_base = aa.id_type_makloon)
            LEFT JOIN tr_product_base pb ON pb.id = aab.id_product AND aab.e_table_name = 'tr_product_base'
            LEFT JOIN tr_color pc ON pc.i_color = pb.i_color AND pb.id_company = pc.id_company
            LEFT JOIN tr_size ps ON ps.id = pb.id_size
            WHERE
                aa.id = '$id'
                AND a.i_status = '6' AND ab.n_quantity - COALESCE(f.n_quantity, 0) > 0"
        );
    }

    public function cetak($id)
    {
        return $this->db->query(
            "SELECT a.id, a.i_btb, to_char(d_btb, 'dd-mm-yyyy') as d_btb, a.i_sj_supplier,  to_char(d_sj_supplier, 'dd-mm-yyyy') as d_sj_supplier  , e_supplier_name, b.i_op
            , c.e_bagian_name , d.e_lokasi_name, sum(e.n_toleransi) AS n_toleransi
            from tm_btb a
            inner join (
                select distinct a.id_btb, b.i_op as i_op from tm_btb_item a
                inner join tm_opbb b on (a.id_op = b.id and a.id_company = b.id_company)
                where id_btb = '$id'
            ) as b on (a.id = b.id_btb)
            inner join tr_bagian c on (c.i_bagian = a.i_bagian and a.id_company = c.id_company)
            inner join tr_lokasi d on (c.i_lokasi = d.i_lokasi and c.id_company = d.id_company)
            INNER JOIN tm_btb_item e ON (e.id_btb = a.id)
            where a.id = '$id'
            GROUP BY 1,2,4,4,5,6,7,8,9"
        );
    }

    public function cetak_item($id)
    {
        return $this->db->query(
            "
                select ROW_NUMBER() OVER(order by c.e_material_name) as no, a.i_material, c.e_material_name, b.e_satuan_name , a.n_quantity, a.n_toleransi from tm_btb_item a
                inner join tr_satuan b on (a.i_satuan_code = b.i_satuan_code and a.id_company = b.id_company)
                inner join tr_material c on (a.i_material = c.i_material and a.id_company = c.id_company)
                where a.id_btb = '$id'
            ",
            FALSE
        );
    }

    public function get_approve($idbtb)
    {
        return $this->db->query("SELECT DISTINCT
                e_approve ||', '|| to_char(d_approve, 'dd FMMonth YYYY') approve
            FROM
                tm_menu_approve
            WHERE
                i_menu = '$this->i_menu' AND i_document = '$idbtb' AND e_database = 'tm_stb_keluar_makloon_jasa'
            ORDER BY
                1 ASC
            ;
        ");
    }

    public function get_sisa($id)
    {
        return $this->db->query(
            "SELECT b.n_quantity, a.n_quantity as n_quantity_pemenuhan,
                b.n_quantity - COALESCE((
                    SELECT sum(n_quantity) FROM tm_btb aa, tm_btb_item bb
                    WHERE bb.id_btb = aa.id AND aa.i_status = '6'
                    AND bb.id_op = b.id_op AND b.i_material = bb.i_material
                    AND aa.id_company = '$this->id_company'
                ),0) AS n_quantity_sisa
            FROM tm_btb_item a
            INNER JOIN tm_opbb_item b ON (b.id_op = a.id_op AND a.i_material = b.i_material)
            WHERE a.id_btb = '$id';"
        );
    }

    public function get_sql_sum_quantity_stb_keluar($id_bagian, $id_keluar = null)
    {
        $where_id_keluar = "";
        if($id_keluar != null) {
            $where_id_keluar = " AND a.id not in ($id_keluar)";
        }

        $where_id_bagian = "";
        if($id_bagian != null) {
            $where_id_bagian = " AND a.id_bagian_penerima in ($id_bagian)";
        }

        $sql = <<<SQL
            SELECT a.id_document_om, b.id_product, sum(b.n_quantity) as n_quantity_kepake FROM tm_stb_keluar_makloon_jasa a
            INNER JOIN tm_stb_keluar_makloon_jasa_item b on b.id_document = a.id
            WHERE a.id_company = $this->id_company and a.i_status in ('1','2','3','6') $where_id_bagian $where_id_keluar
            group by 1,2
        SQL;

        return $sql;
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function cekStokProduct($id)
    {
        $data = $this->db->query("SELECT id_company, id_bagian_pembuat, id_type_makloon, d_document FROM tm_stb_keluar_makloon_jasa WHERE id = $id")->row();

        $idcompany = $data->id_company;
        $periode = date('Ym', strtotime($data->d_document));
        $date_1 = date('Y-m-01', strtotime($data->d_document));
        /* $today = date('Y-m-d', strtotime($data->d_document));
        $jangkaawal = date('Y-m-01', strtotime($data->d_document));
        $jangkaakhir = date('Y-m-d', strtotime($data->d_document . "-1 days"));
        $periode = date('Ym', strtotime($data->d_document));

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        } */

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            with cau as (
                SELECT a.id_product, a.n_quantity, a.i_product_jasa, a.e_product_jasa_name, c.n_saldo_akhir AS n_saldo_akhir_total
                FROM tm_stb_keluar_makloon_jasa_item a
                INNER JOIN tm_stb_keluar_makloon_jasa aa on aa.id = a.id_document
                LEFT JOIN f_mutasi_jasa_cabang(
                    $data->id_company, '$periode', '9999-01-01', '9999-01-31', '$date_1', '$data->d_document', $data->id_bagian_pembuat, '6', $data->id_type_makloon
                ) c ON (c.id_product = a.id_product and c.e_table_name = a.e_table_name and c.id_company = aa.id_company and c.id_type_makloon_base = aa.id_type_makloon)
                WHERE a.id_document = $id
            )
            select string_agg(concat(i_product_jasa, ' = ', n_saldo_akhir_total), ',') as i_product_jasa from cau a
            where a.n_quantity > n_saldo_akhir_total");

        /** JIKA QTY PRODUK JASA LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product_jasa != null) {
            return $list_product->row()->i_product_jasa;
        }

        return true;
    }

    public function get_stock_jasa($d_document, $id_type_makloon_base, $id_bagian_pembuat, $id_product, $e_table_name)
    {
        /** build param */
        $periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));

        $sql = <<<SQL
            SELECT a.*
            FROM f_mutasi_jasa_cabang(
                $this->id_company, '$periode', '9999-01-01', '9999-01-31', '$date_1', '$d_document', $id_bagian_pembuat, '6', $id_type_makloon_base, $id_product, '$e_table_name'
            ) a
        SQL;
        return $this->db->query($sql);
    }
}

/* End of file Mmaster.php */
