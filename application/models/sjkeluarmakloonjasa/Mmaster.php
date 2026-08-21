<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    protected $table_header = 'tm_sj_keluar_makloon_jasa';
    protected $table_item = 'tm_sj_keluar_makloon_jasa_item';

    public $TIPE_GUDANG_JASA = '36';

    public $company_short = null;

    public function __construct()
    {
        $this->init();
    }

    public function init()
    {
        // company short
        $this->set_company_short();
    }

    public function set_company_short()
    {
        $sql = <<<SQL
            SELECT short FROM public.company WHERE id = $this->id_company
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            $this->company_short = $result->short;
        }
    }

    public function get_company_short()
    {
        if ($this->company_short == null) {
            $this->set_company_short();
        }
        return $this->company_short;
    }

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->id_company;

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
        } else {
            $dfrom = date('Y-m-01');
            $dto   = date('Y-m-d');
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("WITH cte AS (
                SELECT
                    DISTINCT
                    a.id AS no,
                    a.id,
                    a.i_document,
                    a.d_document,
                    c.e_bagian_name,
                    cc.e_bagian_name AS e_bagian_realisasi,
                    concat(d.e_supplier_name, ' (' , d.i_supplier, ')') AS supplier,
                    j.i_referensi_om,
                    j.d_referensi_om,
                    j.i_referensi_sj,
                    concat (r.e_customer_name, ' (' , r.i_customer , ')') AS pelanggan,
                    a.e_remark,
                    coalesce(to_char(a.d_approve, 'dd-mm-yyyy HH24:MI:SS'), '') as d_approve_sj,
                    a.i_status,
                    e_status_name,
                    a.id_company,
                    label_color,
                    g.i_level,
                    l.e_level_name,
                    p.e_departement_name,
                    k.id_closing,
                    CASE
                        WHEN mm.id IS NOT NULL THEN TRUE
                        ELSE FALSE
                    END AS is_om_valid,
                    a.f_printed, a.n_print
                FROM $this->table_header a
                INNER JOIN $this->table_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.id = a.id_bagian_pembuat
                INNER JOIN tr_supplier d ON d.id = a.id_supplier
                INNER JOIN tm_penerimaan_order e ON e.id_document_om = a.id_document_om
                INNER JOIN tm_spj j ON j.id = e.id_document_reff
                INNER JOIN tr_customer r ON r.id = j.id_customer
                LEFT JOIN tr_status_document h ON h.i_status = a.i_status
                LEFT JOIN tr_menu_approve g ON (a.i_approve_urutan = g.n_urut AND g.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l ON (g.i_level = l.i_level)
                LEFT JOIN public.tr_departement p on (p.i_departement = g.i_departement)
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND 'tm_sj_keluar_makloon_jasa' = mm.table_name AND mm.i_status = '6'
                LEFT JOIN tr_bagian cc ON cc.id = a.id_bagian_realisasi
                WHERE a.i_status <> '5'
                    AND a.id_company = '$idcompany'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.id_bagian_realisasi IN (
                        SELECT
                            b.id
                        FROM
                            tr_departement_cover a
                        INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                        WHERE
                            i_departement = '$this->i_departement'
                            AND username = '$this->username'
                            AND a.id_company = $this->id_company
                    )
                ORDER BY a.id DESC
            )
            SELECT
                no, id, i_document, d_document, e_bagian_name, e_bagian_realisasi, supplier, i_referensi_om, d_referensi_om, i_referensi_sj,
                pelanggan, e_remark, d_approve_sj, i_status, e_status_name, id_company, label_color, i_level, e_level_name, e_departement_name,
                id_closing, is_om_valid, f_printed, n_print
            FROM cte
            ORDER BY CASE WHEN i_status='2' THEN 0 ELSE 1 END, id DESC
        ", FALSE);

        /* $datatables->edit('e_status_name', function ($data) {
            return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status_name'].'</span>';
        }); */

        $datatables->edit('d_document', function ($data) {
            return date('d-m-Y', strtotime($data['d_document']));
        });

        $datatables->edit('d_referensi_om', function ($data) {
            return date('d-m-Y', strtotime($data['d_referensi_om']));
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $departemen = ($data['e_departement_name'] == null) ? $data['e_bagian_name'] : $data['e_departement_name'];
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $departemen;
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            $id_closing = $data['id_closing'];
            $f_printed = $data['f_printed'];
            $n_print = $data['n_print'];
            $i_document = $data['i_document'];
            $i_status = $data['i_status'];

            $label = '';
            $text  = '';

            if ($id_closing === null) {
                $printed = ($f_printed == 't');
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

        $datatables->add('action', function ($data) use ($i_menu, $folder, $dfrom, $dto) {
            $id      = trim($data['id']);
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];
            $id_closing     = $data['id_closing'];
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 5) && $i_status == '6' && $is_om_valid) {
                    $data .= "<a href=\"#\" title='Print SJ' onclick='printsj(\"$id\",\"#main\"); return false;'><i class='ti-printer fa-lg text-info mr-3'></i></a>";
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger mr-3'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('id_company');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('id_closing');
        $datatables->hide('is_om_valid');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');

        return $datatables->generate();
    }

    function dataom($i_menu, $folder, $dfrom, $dto)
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
        $where_bagian_cover = "AND a.id_bagian_penerima IN (SELECT
                b.id
            FROM
                tr_departement_cover a
            INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
            WHERE
                i_departement = '" . $this->session->userdata('i_departement') . "'
                AND i_level = '" . $this->session->userdata('i_level') . "'
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                DISTINCT
                0 AS no,
                a.id,
                b.id as id_spj,
                a.id_document_om,
                a.e_table_name,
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
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(b.d_referensi_om, 'yyyymm'))
            LEFT JOIN (
                $sql_penerimaan_persen
            ) l ON (l.id_document = a.id),
            LATERAL (
                SELECT concat('<span hidden>', l.i_product, '</span>',l.e_product_name, ' ~ <font color=red><b>SISA ORDER : ', round(l.n_quantity - COALESCE(l.n_realisasi, 0),2) || '</b></font>') AS kode_fix
            ) ee
            WHERE
                a.i_status = '6'
                AND a.id_company = '$this->id_company'
                $where $where_bagian_cover
                --AND COALESCE(l.persentase_document, 0) < 1
                AND (l.n_quantity - COALESCE(l.n_realisasi, 0)) > 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10
            ORDER BY
                5 DESC
        ",
            FALSE
        );

        $datatables->edit('i_product', function ($data) {
            $kode_material = preg_replace('/(.+?),(.+?),(.+?),(.+?),(.+?),/', '$1,$2,$3,$4,$5<br>', $data['i_product']);
            return '<span>' . str_replace(",", "<br>", $kode_material) . '</span>';
        });

        $datatables->edit('e_product_name', function ($data) {
            $nama = str_replace("|", "<br>", $data['e_product_name']);
            return "<span>$nama</span>";
        });

        $datatables->edit('n_realisasi', function ($data) {
            $n_realisasi = number_format($data['n_realisasi'], 2) * 100;
            if ($n_realisasi > 80 && $n_realisasi <= 100) {
                $color = 'success';
            } else if ($n_realisasi > 40 && $n_realisasi <= 80) {
                $color = 'warning';
            } else {
                $color = 'red';
            }
            $html = '<span class="label label-' . $color . ' label-rounded text-right">' . $n_realisasi . '%</span>';
            return $html;
        });

        $datatables->add('action', function ($data) use ($i_menu, $folder, $dfrom, $dto) {
            $id      = trim($data['id']);
            $id_spj      = trim($data['id_spj']);
            $id_document_om = trim($data['id_document_om']);
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/tambah/$id/$id_document_om/$dfrom/$dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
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
                AND c.i_type = '$this->TIPE_GUDANG_JASA'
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
                a.id_bagian_penerima,
                a.e_table_name,
                a.id_type_makloon,
                d.i_type_makloon,
                d.e_type_makloon_name,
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
        ",
            FALSE
        );
    }

    public function getdataomitem($id, $id_om)
    {
        $sql = <<<SQL
            WITH sisa AS (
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
            ),
            product_material AS (
                SELECT a.id, 'tr_product_base' AS e_table_name, b.e_color_name, e_size_name
                FROM tr_product_base a
                INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
                INNER JOIN tr_size c ON c.id = a.id_size
                WHERE a.f_status = 't'
                UNION ALL
                SELECT a.id, 'tr_material' AS e_table_name, '' AS e_color_name, '' AS e_size_name
                FROM tr_material a
                WHERE a.f_status = 't'
                ORDER BY 1
            )
            SELECT
                a.id,
                b.id as id_spj,
                a.id_document_om,
                a.e_table_name,
                a.id_type_makloon,
                ab.id_product,
                ab.i_product_jasa,
                ab.e_product_jasa_name,
                ab.id_satuan,
                concat(c.e_satuan_name, ' (', c.i_satuan_code, ')') as e_satuan_name,
                ab.n_quantity,
                (ab.n_quantity - coalesce(d.n_quantity, 0)) AS n_quantity_sisa,
                ab.e_table_name AS e_table_name_item,
                pm.e_color_name, pm.e_size_name
            FROM tm_penerimaan_order a
            inner join tm_penerimaan_order_item ab on (ab.id_document = a.id)
            INNER JOIN tm_spj b ON  (b.id = a.id_document_reff)
            inner join tr_satuan c on (c.id = ab.id_satuan)
            LEFT JOIN sisa d ON d.id = a.id AND d.id_product = ab.id_product AND d.e_table_name = ab.e_table_name
            LEFT JOIN product_material pm ON pm.id = ab.id_product AND pm.e_table_name = ab.e_table_name
            WHERE a.id = '$id' AND a.id_document_om = '$id_om' AND a.i_status = '6'
                AND (ab.n_quantity - coalesce(d.n_quantity, 0)) > 0
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function cek_kode($kode, $id_bagian_pembuat)
    {
        $this->db->select('i_document');
        $this->db->from('$this->table_header');
        $this->db->where('i_document', $kode);
        $this->db->where('id_bagian_pembuat', $id_bagian_pembuat);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from($this->table_header);
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $id_bagian_pembuat)
    {
        $kode = 'SJ';

        $sql = <<<SQL
            WITH CTE AS (
                SELECT i_type FROM tr_bagian WHERE id = $id_bagian_pembuat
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

        $kode_gudang = $this->get_kode_gudang($id_bagian_pembuat);

        return $kode . '-' . $this->company_short . '-' . $kode_gudang . '-' . $thbl . '-' . sprintf('%06d', $count);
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
				from $this->table_header a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status' => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {

                    /** generate STB kirim gudang realisasi ke gudang jasa, mengembalikan nilai id dokumen */
                    $id_stb_keluar = $this->generate_stb_keluar_gudang_realisasi($id);

                    /** generate STB masuk gudang jasa dari gudang realisasi  */
                    $this->generate_stb_masuk_gudang_jasa($id_stb_keluar, $id);

                    /** generate OM saat final approve */
                    require_once APPPATH . 'libraries/Generator_order_makloon.php';
                    $generator = new Generator_order_makloon($this->id_company, null, null, $this->global['folder']);
                    $generator->generate_ref($id);

                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d H:i:s'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now', '$this->table_header');", FALSE);
            }
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function bagian($cari, $id_bagian_pembuat)
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function satuan()
    {
        return $this->db->order_by('e_satuan_name', 'ASC')->where('f_status', 't')->where('id_company', $this->session->userdata('id_company'))->get('tr_satuan');
    }

    public function insertheader($i_document, $d_document, $id_type_makloon, $e_table_name, $id_bagian_pembuat, $e_remark, $id_document_om, $id_supplier, $id_bagian_realisasi)
    {
        $data = array(
            'id_company' => $this->id_company,
            'id_bagian_pembuat' => $id_bagian_pembuat,
            'id_type_makloon' => $id_type_makloon,
            'id_document_om' => $id_document_om,
            'id_supplier' => $id_supplier,
            'e_table_name' => $e_table_name,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'e_remark' => $e_remark,
            'd_entry' => current_datetime(),
            'id_bagian_penerima' => $id_bagian_pembuat,
            'id_bagian_realisasi' => $id_bagian_realisasi
        );
        $this->db->insert($this->table_header, $data);
    }

    public function updateheader($id, $i_document, $d_document, $id_type_makloon, $e_table_name, $id_bagian_pembuat, $e_remark, $id_document_om, $id_supplier)
    {
        $data = array(
            'id_company' => $this->id_company,
            'id_bagian_pembuat' => $id_bagian_pembuat,
            'id_type_makloon' => $id_type_makloon,
            'id_document_om' => $id_document_om,
            'id_supplier' => $id_supplier,
            'e_table_name' => $e_table_name,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'e_remark' => $e_remark,
            'd_update' => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }


    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_item);
    }

    public function insertdetail($id_document, $id_product, $i_product_jasa, $e_product_jasa_name, $id_satuan, $n_quantity, $n_quantity_sisa, $e_remark = '', $e_table_name)
    {
        $data = array(
            'id_document' => $id_document,
            'id_product' => $id_product,
            'i_product_jasa' => $i_product_jasa,
            'e_product_jasa_name' => $e_product_jasa_name,
            'id_satuan' => $id_satuan,
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity_sisa,
            'e_remark' => $e_remark,
            'e_table_name' => $e_table_name
        );
        $this->db->insert($this->table_item, $data);
    }

    public function getdata($id)
    {
        $sql = <<<SQL
            SELECT a.*,
                c.i_bagian,
                c.e_bagian_name,
                d.e_supplier_name,
                d.i_supplier,
                j.i_referensi_om,
                j.d_referensi_om,
                j.i_referensi_sj,
                r.e_customer_name,
                r.i_customer,
                s.i_type_makloon, s.e_type_makloon_name, s.i_kode_jasa, s.e_nama_jasa,
                cc.i_bagian AS i_bagian_realisasi,
                cc.e_bagian_name AS e_bagian_name_realisasi,
                ss.id AS id_type_makloon_om
            FROM $this->table_header a
            INNER JOIN tr_bagian c ON c.id = a.id_bagian_pembuat
            INNER JOIN tr_supplier d ON d.id = a.id_supplier
            INNER JOIN tm_penerimaan_order e ON e.id_document_om = a.id_document_om
            INNER JOIN tm_spj j ON j.id = e.id_document_reff
            INNER JOIN tr_customer r ON r.id = j.id_customer
            INNER JOIN tr_type_makloon_base s ON s.id = a.id_type_makloon
            INNER JOIN tr_type_makloon_base ss ON ss.id = j.id_type_makloon
            LEFT JOIN tr_bagian cc ON cc.id = a.id_bagian_realisasi
            WHERE a.id = $id
        SQL;
        return $this->db->query($sql);
    }

    public function getdataitem($id)
    {
        $sql = <<<SQL
            WITH sisa AS (
                SELECT
                    b.id, g.id_product, g.e_table_name, sum(g.n_quantity) AS n_quantity
                FROM $this->table_item a
                INNER JOIN $this->table_header b ON b.id = a.id_document
                INNER JOIN tr_satuan c ON c.id = a.id_satuan
                /*INNER JOIN tm_spj d ON d.id_referensi_makloon = b.id_document_om AND d.e_table_name = b.e_table_name
                INNER JOIN tm_spj_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name*/
                INNER JOIN tm_penerimaan_order d ON d.id_document_om = b.id_document_om AND d.e_table_name = b.e_table_name AND d.i_status = '6'
                INNER JOIN tm_penerimaan_order_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name
                INNER JOIN tm_sj f ON f.id_document_reff = d.id AND f.e_table_name = 'tm_spj' AND f.i_status IN ('1','2','3','6')
                INNER JOIN tm_sj_item g ON g.id_document = f.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name
                WHERE a.id_document = $id
                GROUP BY 1,2,3 ORDER BY 1,2
            ), harga AS (
                SELECT id_company, id_product_base, id_supplier, e_table_name, id_type_makloon, d_berlaku, COALESCE(d_akhir,'9999-09-09') AS d_akhir, v_price
                FROM tr_makloon_wip
                WHERE id_company = $this->id_company AND i_status = '6'
            )
            SELECT DISTINCT
                a.*,
                c.e_satuan_name,
                e.n_quantity AS n_quantity_order,
                (e.n_quantity - COALESCE(f.n_quantity, 0)) AS n_quantity_sisa,
                CASE WHEN w.v_price IS NOT NULL THEN 'Tersedia' ELSE 'Belum Tersedia' END AS e_status_harga
            FROM $this->table_item a
            INNER JOIN $this->table_header b ON b.id = a.id_document
            INNER JOIN tr_satuan c ON c.id = a.id_satuan
            /* INNER JOIN tm_spj d ON d.id_referensi_makloon = b.id_document_om AND d.e_table_name = b.e_table_name AND d.i_status = '6'
            INNER JOIN tm_spj_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name */
            INNER JOIN tm_penerimaan_order d ON d.id_document_om = b.id_document_om AND d.e_table_name = b.e_table_name AND d.i_status = '6'
            INNER JOIN tm_penerimaan_order_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name
            INNER JOIN tr_type_makloon m ON m.id_type_makloon_base = b.id_type_makloon AND b.id_company = m.id_company and m.f_status = 't'
            LEFT JOIN sisa f ON f.id = b.id AND f.id_product = a.id_product AND f.e_table_name = a.e_table_name
            LEFT JOIN harga w ON (w.id_product_base = a.id_product AND a.e_table_name = w.e_table_name AND b.id_supplier = w.id_supplier AND w.id_type_makloon = m.id AND b.d_document BETWEEN w.d_berlaku AND w.d_akhir AND w.id_company = b.id_company)
            WHERE a.id_document = $id
            ORDER BY a.id
        SQL;

        /* var_dump($sql);
        exit(); */

        return $this->db->query($sql);
    }

    public function cetak_btb($idbtb)
    {
        return $this->db->query(
            "SELECT a.id, a.i_btb, to_char(d_btb, 'dd-mm-yyyy') as d_btb, a.i_sj_supplier,  to_char(d_sj_supplier, 'dd-mm-yyyy') as d_sj_supplier  , e_supplier_name, b.i_op
            , c.e_bagian_name , d.e_lokasi_name, sum(e.n_toleransi) AS n_toleransi
            from tm_btb a
            inner join (
                select distinct a.id_btb, b.i_op as i_op from tm_btb_item a
                inner join tm_opbb b on (a.id_op = b.id and a.id_company = b.id_company)
                where id_btb = '$idbtb'
            ) as b on (a.id = b.id_btb)
            inner join tr_bagian c on (c.i_bagian = a.i_bagian and a.id_company = c.id_company)
            inner join tr_lokasi d on (c.i_lokasi = d.i_lokasi and c.id_company = d.id_company)
            INNER JOIN tm_btb_item e ON (e.id_btb = a.id)
            where a.id = '$idbtb'
            GROUP BY 1,2,4,4,5,6,7,8,9"
        );
    }

    public function cetak_item_btb($idbtb)
    {
        return $this->db->query(
            "
                select ROW_NUMBER() OVER(order by c.e_material_name) as no, a.i_material, c.e_material_name, b.e_satuan_name , a.n_quantity, a.n_toleransi from tm_btb_item a
                inner join tr_satuan b on (a.i_satuan_code = b.i_satuan_code and a.id_company = b.id_company)
                inner join tr_material c on (a.i_material = c.i_material and a.id_company = c.id_company)
                where a.id_btb = '$idbtb'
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
                i_menu = '$this->i_menu' AND i_document = '$idbtb' AND e_database = '$this->table_header'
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

    public function get_list_supplier($q = '', $id_company)
    {
        $sql = <<<SQL
            SELECT id, i_supplier, e_supplier_name FROM tr_supplier WHERE id_company=$id_company AND (i_supplier ILIKE '%$q%' OR e_supplier_name ILIKE '%$q%') AND f_status='t'
        SQL;
        return $this->db->query($sql);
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

    public function get_list_type_makloon_base($q = '')
    {
        $sql = <<<SQL
            SELECT id, i_type_makloon, e_type_makloon_name, i_kode_jasa, e_nama_jasa
            FROM tr_type_makloon_base
            WHERE f_status = 't' AND (
                i_type_makloon ILIKE '%$q%'
                OR e_type_makloon_name ILIKE '%$q%'
                OR i_kode_jasa ILIKE '%$q%'
                OR e_nama_jasa ILIKE '%$q%'
            )
        SQL;
        return $this->db->query($sql);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }


    public function get_list_bagian_realisasi($q = '')
    {
        $sql = <<<SQL
            SELECT id, i_bagian, e_bagian_name
            FROM tr_bagian
            WHERE id_company = $this->id_company
            AND f_status = 't' AND (i_bagian ILIKE '%$q%' OR e_bagian_name ILIKE '%$q%')
            AND i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement' AND username = '$this->username' AND id_company = $this->id_company
            )
            /* AND id_type_makloon_jasa IS NOT NULL */
            ORDER BY i_bagian
        SQL;
        return $this->db->query($sql);
    }

    public function get_stock_jasa($d_document, $id_type_makloon_base, $id_bagian_realisasi, $id_product, $e_table_name)
    {
        /** build param */
        $periode = date('Ym', strtotime($d_document));
        $date_1 = date('Y-m-01', strtotime($d_document));

        $sql = <<<SQL
            SELECT a.*
            FROM f_mutasi_jasa_cabang(
                $this->id_company, '$periode', '9999-01-01', '9999-01-31', '$date_1', '$d_document', $id_bagian_realisasi, '6', $id_type_makloon_base, $id_product, '$e_table_name'
            ) a
        SQL;
        return $this->db->query($sql);
    }

    public function get_status_harga($d_document, $id_type_makloon_base, $id_supplier, $id_product, $e_table_name)
    {
        /** build param */
        $sql = <<<SQL
            SELECT v_price
            FROM tr_makloon_wip a
            INNER JOIN tr_type_makloon b ON (b.id = a.id_type_makloon AND b.id_company = a.id_company)
            WHERE '$d_document' BETWEEN d_berlaku AND coalesce(d_akhir,'9999-12-31')
            AND b.id_type_makloon_base = $id_type_makloon_base AND id_supplier = $id_supplier
            AND id_product_base = $id_product AND a.id_company = $this->id_company
            AND i_status = '6' AND e_table_name = '$e_table_name'
        SQL;
        // var_dump($sql);
        return $this->db->query($sql);
    }

    /** generate STB kirim gudang realisasi ke gudang jasa  */
    public function generate_stb_keluar_gudang_realisasi($id)
    {
        /** current data */
        $sql = <<<SQL
            SELECT a.i_document, e_table_name
            FROM tm_sj_keluar_makloon_jasa a
            WHERE a.id=$id
        SQL;
        $query = $this->db->query($sql);
        $i_document_sj = $query->row()->i_document;
        $table_makloon = $query->row()->e_table_name;

        $i_document = $this->runningnumber_stb_keluar(date('ym'), date('Y'), $id_sj = $id);
        $sql = <<<SQL
            SELECT setval('produksi.tm_stb_keluar_makloon_jasa_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_stb_keluar_makloon_jasa), 1), false);
            WITH insert_header AS (
                INSERT INTO produksi.tm_stb_keluar_makloon_jasa (
                    id_company, id_bagian_pembuat, id_bagian_penerima, id_type_makloon, id_document_om, e_table_name, i_document, d_document, i_status, e_approve, d_approve, e_remark, d_entry, i_approve_urutan,
                    id_document_generated, e_table_name_generated
                )
                SELECT a.id_company, id_bagian_realisasi, b.id AS id_bagian_pembuat, COALESCE(e.id, 0) AS id_type_makloon, a.id_document_om, a.e_table_name, '$i_document', a.d_document, '6', a.e_approve, now(), 'Generated by system (SJ Keluar Makloon Jasa $i_document_sj)',  NOW(), a.i_approve_urutan,
                    $id, 'tm_sj_keluar_makloon_jasa'
                FROM tm_sj_keluar_makloon_jasa a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian_pembuat
                INNER JOIN $table_makloon c ON c.id = a.id_document_om
                INNER JOIN tr_type_makloon d ON d.id = c.id_type_makloon
                INNER JOIN tr_type_makloon_base e ON e.id = d.id_type_makloon_base
                WHERE a.id = $id AND id_bagian_realisasi NOTNULL
                RETURNING id
            ),
            insert_item AS (
                INSERT INTO produksi.tm_stb_keluar_makloon_jasa_item (
                    id_document, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, e_table_name
                )
                SELECT DISTINCT (SELECT id FROM insert_header) AS id, a.id_product, a.i_product_jasa, a.e_product_jasa_name, d.id_satuan, a.n_quantity, a.n_quantity, a.e_remark, a.e_table_name
                FROM tm_sj_keluar_makloon_jasa_item a
                INNER JOIN tm_sj_keluar_makloon_jasa b ON b.id = a.id_document
                INNER JOIN tm_spj c ON c.id_referensi_makloon = b.id_document_om AND c.e_table_name = b.e_table_name
                INNER JOIN tm_spj_item d ON d.id_document = c.id AND d.id_product = a.id_product
                WHERE a.id_document = '$id'
            )
            SELECT id AS id_document FROM insert_header;
        SQL;

        $query = $this->db->query($sql);
        /* harus mengembalikan nilai, jika tidak maka error */
        return $query->row()->id_document;
    }

    /** generate STB masuk gudang jasa dari gudang realisasi  */
    public function generate_stb_masuk_gudang_jasa($id_stb_keluar, $id_sj_keluar)
    {
        /** current data */
        $sql = <<<SQL
            SELECT a.i_document
            FROM tm_sj_keluar_makloon_jasa a
            WHERE a.id=$id_sj_keluar
        SQL;
        $query = $this->db->query($sql);
        $i_document_sj = $query->row()->i_document;

        $i_document = $this->runningnumber_stb_masuk(date('ym'), date('Y'), $id_stb_keluar);
        $sql = <<<SQL
            SELECT setval('produksi.tm_stb_masuk_makloon_jasa_id_seq', COALESCE(( SELECT MAX(id)+ 1 FROM produksi.tm_stb_masuk_makloon_jasa), 1), FALSE);
            WITH insert_header AS (
                INSERT INTO produksi.tm_stb_masuk_makloon_jasa (
                    id_company, id_bagian_pembuat, id_bagian_pengirim, id_type_makloon, id_document_om, e_table_name, i_document, d_document, id_document_reff, i_status, e_approve, d_approve, e_remark, d_entry, i_approve_urutan,
                    id_document_generated, e_table_name_generated
                )
                SELECT
                    id_company, id_bagian_penerima, id_bagian_pembuat, id_type_makloon, id_document_om, e_table_name, '$i_document', d_document, $id_stb_keluar, '6', e_approve, d_approve, 'Generated by system (SJ keluar makloon $i_document_sj)',  NOW(), i_approve_urutan,
                    $id_sj_keluar, 'tm_sj_keluar_makloon_jasa'
                FROM tm_stb_keluar_makloon_jasa WHERE id = $id_stb_keluar
                RETURNING id
            )
            INSERT INTO produksi.tm_stb_masuk_makloon_jasa_item (
                id_document, id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, e_remark, e_table_name
            )
            SELECT
                (SELECT id FROM insert_header), id_product, i_product_jasa, e_product_jasa_name, id_satuan, n_quantity, n_quantity_sisa, a.e_remark, a.e_table_name
            FROM tm_stb_keluar_makloon_jasa_item a
            INNER JOIN tm_stb_keluar_makloon_jasa b ON b.id = a.id_document
            WHERE b.id = $id_stb_keluar
        SQL;

        $this->db->query($sql);
    }

    private function runningnumber_stb_keluar($thbl, $tahun, $id_sj = null)
    {
        $kode = 'STB';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            /** sisipkan kode gudang */
            if ($id_sj != null) {
                $kode_gudang = $this->get_kode_gudang_stb_keluar_from_sj_hasil_makloon($id_sj);
                $kode .= "-$kode_gudang";
            }

            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                /* WHERE to_char (d_document, 'yyyy') = '$tahun' --AND d_document >= '2025-08-01' */
                WHERE to_char(d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_stb_keluar_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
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
            while ($n < 6) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    private function runningnumber_stb_masuk($thbl, $tahun, $id_stb_keluar = null)
    {
        $kode = 'STB';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            /** sisipkan kode gudang */
            if ($id_stb_keluar != null) {
                $kode_gudang = $this->get_kode_gudang_stb_masuk_from_stb_keluar($id_stb_keluar);
                $kode .= "-$kode_gudang";
            }

            $sql = $this->db->query("SELECT max(right(i_document, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                /* WHERE to_char (d_document, 'yyyy') = '$tahun' --AND d_document >= '2025-08-01' */
                WHERE to_char(d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 6)) AS max
                FROM tm_stb_masuk_makloon_jasa
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function get_kode_gudang_stb_masuk_from_stb_keluar($id_stb_keluar)
    {
        $kode_lokasi = '00';

        $sql = <<<SQL
            SELECT c.e_kode_lokasi
            FROM tm_stb_keluar_makloon_jasa a
            INNER JOIN tr_bagian b ON b.id = a.id_bagian_penerima
            INNER JOIN tr_type c ON c.i_type = b.i_type
            WHERE a.id = $id_stb_keluar
        SQL;
        $query = $this->db->query($sql);
        if (@$query->row()->e_kode_lokasi != '') {
            return $query->row()->e_kode_lokasi;
        }

        return $kode_lokasi;
    }

    public function get_kode_gudang_stb_keluar_from_sj_hasil_makloon($id_sj)
    {
        $kode_lokasi = '00';

        $sql = <<<SQL
            SELECT c.e_kode_lokasi
            FROM tm_sj_keluar_makloon_jasa a
            INNER JOIN tr_bagian b ON b.id = a.id_bagian_realisasi
            INNER JOIN tr_type c ON c.i_type = b.i_type
            WHERE a.id = $id_sj
        SQL;
        $query = $this->db->query($sql);
        if (@$query->row()->e_kode_lokasi != '') {
            return $query->row()->e_kode_lokasi;
        }

        return $kode_lokasi;
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE $this->table_header SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }


    public function refresh_generate_stb_keluar_masuk()
    {
        $result_array = [];

        $sql = <<<SQL
            SELECT a.id, a.e_remark,
                regexp_replace(a.e_remark, '\D', '', 'g')::int AS id_sj_keluar_makloon_jasa
            FROM tm_stb_keluar_makloon_jasa a
            LEFT JOIN tm_stb_keluar_makloon_jasa_item b ON b.id_document = a.id
            WHERE a.i_status = '6'
            GROUP BY 1
            HAVING count(b.id_document) <= 0
            ORDER BY 1 DESC
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            foreach ($query->result() as $row) {
                /** batalkan STB Keluar */
                $sql = <<<SQL
                    UPDATE tm_stb_keluar_makloon_jasa SET i_status = '5' WHERE id = $row->id
                SQL;
                $this->db->query($sql);

                $id = $row->id_sj_keluar_makloon_jasa;
                /** generate STB kirim gudang realisasi ke gudang jasa, mengembalikan nilai id dokumen */
                $new_id_stb_keluar = $this->generate_stb_keluar_gudang_realisasi($id);
                // /** generate STB masuk gudang jasa dari gudang realisasi  */
                // $this->generate_stb_masuk_gudang_jasa($new_id_stb_keluar, $id);

                /* update STB masuk nya */
                $sql = <<<SQL
                    UPDATE tm_stb_masuk_makloon_jasa SET id_document_reff=$new_id_stb_keluar WHERE id_document_reff=$row->id
                SQL;
                $this->db->query($sql);

                $result_array[] = ['new ID STB Keluar' => $new_id_stb_keluar];
            }
        }

        return $result_array;
    }

    public function validasi_stok($id)
    {
        $is_valid = true;

        $sql = <<<SQL
            WITH CTE_ITEM AS (
                SELECT b.id_company, b.id, b.i_document, b.d_document, j.id_type_makloon AS id_type_makloon_base,
                    b.id_bagian_realisasi, a.id_product, a.n_quantity, a.e_table_name
                FROM tm_sj_keluar_makloon_jasa_item a
                INNER JOIN tm_sj_keluar_makloon_jasa b ON b.id = a.id_document
                INNER JOIN tm_penerimaan_order e ON e.id_document_om = b.id_document_om
                INNER JOIN tm_spj j ON j.id = e.id_document_reff
                WHERE b.id = $id
            )
            ,
            CTE_HEADER AS (
                SELECT DISTINCT a.id, a.id_company, a.i_document, a.d_document, a.id_type_makloon_base, a.id_bagian_realisasi,
                    to_char(a.d_document, 'YYYY-MM-01') AS d_from,
                    a.d_document AS d_to,
                    to_char(a.d_document, 'YYYYMM') AS periode
                FROM CTE_ITEM a
            )
            ,
            QUERY AS (
                SELECT
                    a.id_bagian_realisasi,
                    a.id_product, a.id_type_makloon_base, a.n_quantity,
                    COALESCE(b.n_saldo_akhir, 0) n_saldo_akhir,
                    (COALESCE(b.n_saldo_akhir, 0) - a.n_quantity) AS n_sisa
                FROM CTE_ITEM a
                LEFT JOIN f_mutasi_jasa_cabang(
                    (SELECT id_company FROM CTE_HEADER),
                    (SELECT periode FROM CTE_HEADER),
                    '9999-01-01',
                    '9999-01-31',
                    (SELECT d_from::date FROM CTE_HEADER),
                    (SELECT d_to::date FROM CTE_HEADER),
                    (SELECT id_bagian_realisasi FROM CTE_HEADER),
                    '6',
                    (SELECT id_type_makloon_base FROM CTE_HEADER)
                ) b ON b.id_product = a.id_product AND b.e_table_name = a.e_table_name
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

    public function get_list_stock($id_bagian_realisasi, $id_type_makloon_base, $d_document)
    {
        $periode = date('Ym', strtotime($d_document));
        $d_from = date('Y-m-01', strtotime($d_document));
        $d_to = date('Y-m-d', strtotime($d_document));

        $sql = <<<SQL
            SELECT id_product, n_saldo_akhir
            FROM f_mutasi_jasa_cabang(
                    ($this->id_company),
                    ('$periode'),
                    '9999-01-01',
                    '9999-01-31',
                    ('$d_from'),
                    ('$d_to'),
                    ($id_bagian_realisasi),
                    '6',
                    ($id_type_makloon_base)
            )
        SQL;

        return $this->db->query($sql);
    }

}

/* End of file Mmaster.php */
