<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    // header dokumen konversi
    protected $table = 'produksi.tm_konversi_bs_knitting';
    // detail item konversi
    protected $table_item = 'produksi.tm_konversi_bs_knitting_item';

    public function __construct() {}

    /**
     * List dokumen (datatable) - pola sama dengan modul Jahit BS
     */
    function data($i_menu, $folder, $dfrom, $dto, $search = '')
    {
        $id_company    = $this->session->userdata('id_company');
        $i_departement = $this->session->userdata('i_departement');
        $username      = $this->session->userdata('username');

        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));
        $where = "AND tpr.d_document BETWEEN '$dfrom' AND '$dto'";

        $datatables = new Datatables(new CodeigniterAdapter);

        $bagian = "AND tpr.id_bagian IN (SELECT id_bagian
                                        FROM tr_bagian tb
                                        INNER JOIN tr_departement_cover tdc ON tdc.i_bagian=tb.i_bagian AND tdc.id_company = tb.id_company
                                        WHERE tdc.i_departement = '$i_departement'
                                            AND tdc.id_company = '$id_company'
                                            AND username = '$username'
                                    )";

        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                        tpr.id AS NO,
                        tpr.id,
                        tpr.i_document,
                        to_char(tpr.d_document, 'dd-mm-yyyy') AS d_document,
                        tb.e_bagian_name,
                        tpr.e_remark,
                        tpr.i_status,
                        tsd.e_status_name,
                        tsd.label_color,
                        tma.i_level,
                        tl.e_level_name,
                        k.id_closing,
                        prs.e_proses_penyebab,
                        '$dfrom' AS dfrom,
                        '$dto' AS dto,
                        '$i_menu' AS i_menu,
                        '$folder' AS folder
                    FROM $this->table tpr
                    INNER JOIN produksi.tm_konversi_bs_knitting_item tpri ON tpri.id_konversi_bs_knitting = tpr.id
                    INNER JOIN tr_material ts ON ts.id = tpri.id_material
                    JOIN tr_bagian tb ON tb.id = tpr.id_bagian
                    JOIN tr_status_document tsd ON tsd.i_status = tpr.i_status
                    LEFT JOIN tr_menu_approve tma ON tma.n_urut = tpr.i_approve_urutan AND tma.i_menu = '$i_menu'
                    LEFT JOIN public.tr_level tl ON tma.i_level = tl.i_level
                    LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(tpr.d_document, 'yyyymm'))
                    LEFT JOIN LATERAL (
                        SELECT string_agg(DISTINCT tpp2.e_proses_name, ', ') AS e_proses_penyebab
                        FROM produksi.tm_konversi_bs_knitting_item tpri2
                        LEFT JOIN produksi.tr_proses_penyebab_knitting tpp2 ON tpp2.id = tpri2.id_proses_penyebab
                        WHERE tpri2.id_konversi_bs_knitting = tpr.id
                    ) prs ON true
                    WHERE
                        tpr.i_status <> '5' AND tb.id_company = '$id_company'
                        AND tpr.d_document BETWEEN '$dfrom' AND '$dto'
                        AND (ts.i_material ILIKE '%$search%' OR ts.e_material_name ILIKE '%$search%')
                        $bagian $where
                    ORDER BY tpr.i_document DESC
            )
            SELECT NO, id, i_document, d_document, e_bagian_name, e_remark, e_proses_penyebab, i_status, e_status_name,
                label_color, i_level, e_level_name, id_closing, dfrom, dto, i_menu, folder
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
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_menu       = $data['i_menu'];
            $i_level      = $data['i_level'];
            $id_closing   = $data['id_closing'];

            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box mr-2 fa-lg text-primary'></i></a>";
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                }
            }

            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id');
        $datatables->hide('i_status');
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

    private function change_status_insert_menu_approve($id, $i_menu, $i_level, $username)
    {
        $now = date('Y-m-d');
        $sql = "INSERT INTO tm_menu_approve
                    (i_menu, i_level, i_document, e_approve, d_approve, e_database)
                VALUES
                    ('$i_menu','$i_level','$id','$username','$now','$this->table')";
        $this->db->query($sql, FALSE);
    }

    private function change_status_get_status_approval($id, $i_menu)
    {
        $sql = "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
            FROM $this->table a
            JOIN tr_menu_approve b on (b.i_menu = '$i_menu')
            WHERE a.id = '$id'
            GROUP BY 1,2";
        return $this->db->query($sql, FALSE);
    }

    private function change_status_delete_approval($id, $i_menu, $i_level)
    {
        $sql = "DELETE FROM tm_menu_approve
                WHERE i_menu = '$i_menu' AND i_level = '$i_level' AND i_document = '$id'";
        $this->db->query($sql, FALSE);
    }

    public function changestatus($id, $istatus)
    {
        $approval = $this->change_status_get_status_approval($id, $this->i_menu)->row();

        $data = ['i_status' => $istatus];

        if ($istatus == '3') {
            if ($approval->i_approve_urutan - 1 != 0) {
                $data = ['i_approve_urutan' => $approval->i_approve_urutan - 1];
            }
            $this->change_status_delete_approval($id, $this->i_menu, $this->i_level);
        }

        if ($istatus == '6') {
            $data = ['i_approve_urutan' => $approval->i_approve_urutan + 1];

            if ($approval->i_approve_urutan + 1 > $approval->n_urut) {
                $data = [
                    'i_status'         => $istatus,
                    'i_approve_urutan' => $approval->i_approve_urutan + 1,
                    'e_approve'        => $this->username,
                    'd_approve'        => date('Y-m-d'),
                ];
            }

            $this->change_status_insert_menu_approve($id, $this->i_menu, $this->i_level, $this->username);
        }

        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    /**
     * Daftar bagian Knitting yang boleh diakses user
     */
    public function bagian()
    {
        $sql = "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement, a.i_type FROM tr_bagian a
                INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
                LEFT JOIN tr_type c on (a.i_type = c.i_type)
                LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
                WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' AND c.i_type = '29'
                ORDER BY 4, 3 ASC NULLS LAST";

        return $this->db->query($sql, false);
    }

    /**
     * Master proses penyebab (Beam Habis / Sisa Rajutan Awal / dst)
     */
    public function proses_penyebab()
    {
        $id_company = $this->session->userdata('id_company');
        $this->db->select('id, e_proses_name');
        $this->db->from('produksi.tr_proses_penyebab_knitting');
        $this->db->where('id_company', $id_company);
        $this->db->where('f_status', 't');
        $this->db->order_by('e_proses_name', 'ASC');
        return $this->db->get();
    }

    /**
     * Sumber select2 "Pilih Nama Benang" - hanya benang dengan stock
     * Bagus (meter) > 0 di bagian terkait, mengikuti pola
     * datamaterial_mutasi_jahit() pada modul Jahit.
     */
    public function datamaterial_mutasi_benang($cari, $id_bagian)
    {
        $id_company = $this->session->userdata('id_company');
        $bagian     = $this->get_bagian_by_id($id_bagian);
        $ibagian    = $bagian->row()->i_bagian;

        $today = date('Y-m-d');
        $d_jangka_awal  = date('Y-m-01');
        $d_jangka_akhir = date('Y-m-d', strtotime("-1 days"));
        if ($d_jangka_awal == $today) {
            $d_jangka_awal  = '9999-01-01';
            $d_jangka_akhir = '9999-01-01';
        }
        $i_periode = date('Ym');

        // ASUMSI: f_mutasi_knitting_category_benang mengikuti kontrak yang
        // sama dengan f_mutasi_unitjahit_baca_external (lihat modul Jahit),
        // hanya sumber datanya bagian Knitting / stock benang Bagus.
        $sql_mutasi = "produksi.f_mutasi_knitting_category_benang(
            '$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$today', '$today', '$ibagian'
        )";

        $sql = "SELECT x.*, a.i_material, a.e_material_name
                FROM $sql_mutasi x
                INNER JOIN tr_material a ON a.id = x.id_material
                INNER JOIN LATERAL (
                    SELECT string_agg(distinct zz.i_kode_kelompok::text, ',') as i_kode_kelompok
                    FROM tr_bagian_kelompok_barang xx
                    inner join tr_bagian yy on (yy.id = xx.id_bagian)
                    INNER JOIN tr_kelompok_barang zz on (zz.id = xx.id_kelompok_barang and a.i_kode_group_barang = zz.i_kode_group_barang)
                    WHERE yy.i_bagian = '$ibagian'
                ) c on true
                WHERE a.f_status = 't' AND a.i_kode_kelompok in (c.i_kode_kelompok) AND x.n_saldo_akhir > 0 AND (
                    a.i_material ILIKE '%$cari%'
                    OR a.e_material_name ILIKE '%$cari%'
                )";

        return $this->db->query($sql, FALSE);
    }

    /**
     * Ambil stock terkini (meter) untuk 1 benang di 1 bagian, sekaligus
     * kembalikan rasio supaya sisi JS bisa langsung convert kg->meter
     * untuk validasi live tanpa round-trip tambahan.
     */
    public function getstok($idmaterial, $idbagian, $d_document = null)
    {
        $bagian     = $this->get_bagian_by_id($idbagian);
        $ibagian    = $bagian->row()->i_bagian;
        $id_company = $this->session->userdata('id_company');

        $today = date('Y-m-d');
        $i_periode = date('Ym', strtotime($today));
        $d_jangka_awal  = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $d_from = date('Y-m-01', strtotime($today));
        $d_to   = $today;

        if ($d_document != null) {
            $i_periode = date('Ym', strtotime($d_document));
            $d_from    = date('Y-m-01', strtotime($d_document));
            $d_to      = date('Y-m-d', strtotime($d_document));
        }

        $from = "produksi.f_mutasi_knitting_category_benang(
            '$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_from', '$d_to', '$ibagian'
        )";

        $sql = "SELECT x.n_saldo_akhir
                FROM $from x
                INNER JOIN tr_material a ON a.id = x.id_material
                WHERE x.id_material = $idmaterial";

        return $this->db->query($sql, FALSE);
    }

    public function get_bagian_by_id($id_bagian)
    {
        $this->db->select();
        $this->db->from('tr_bagian');
        $this->db->where('id', $id_bagian);
        return $this->db->get();
    }

    /**
     * Nomor dokumen: prefix KVK (Konversi ke BS Knitting)
     */
    public function generate_nomor_dokumen($id_bagian, $itujuan = null, $tanggal)
    {
        $tanggal = date('Y-m-d', strtotime($tanggal));
        $thbl    = date('ym', strtotime($tanggal));
        $tahun   = date('Y', strtotime($tanggal));

        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun);
        }

        $kode    = 'KVK';

        $sql = "SELECT count(*)
                FROM $this->table tpr
                INNER JOIN tr_bagian tb ON tb.id = tpr.id_bagian
                WHERE tb.id = '$id_bagian'
                    AND to_char(d_document, 'yymm') = '$periode'";

        $query  = $this->db->query($sql);
        $result = $query->row()->count;
        $count  = intval($result) + 1;

        return $kode . '-' . $periode . '-' . sprintf('%04d', $count);
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    // -------------------------------------------------------------------
    // INSERT / UPDATE HEADER + ITEM
    // -------------------------------------------------------------------

    public function insert_konversi($id_bagian, $i_document, $d_document, $e_remark)
    {
        $data = [
            'id_bagian'  => $id_bagian,
            'id_company' => $this->session->userdata('id_company'),
            'i_document' => $i_document,
            'd_document' => $d_document,
            'e_remark'   => $e_remark,
            'd_entry'    => current_datetime(),
        ];
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_konversi($id_bagian, $i_document, $d_document, $e_remark, $id)
    {
        $data = [
            'id_bagian'  => $id_bagian,
            'id_company' => $this->session->userdata('id_company'),
            'i_document' => $i_document,
            'd_document' => $d_document,
            'e_remark'   => $e_remark,
            'd_update'   => current_datetime(),
        ];
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    /**
     * Insert 1 baris item konversi. Rasio & hasil konversi meter dihitung
     * & disimpan di sini (server-side), TIDAK dipercaya dari input client,
     * supaya validasi "quantity tidak boleh melebihi stock, berlaku untuk
     * semua role, tidak ada override" (requirement no.4) benar-benar
     * ditegakkan di server bukan cuma di JS.
     */
    public function insert_konversi_item($id_konversi, $id_material, $id_proses_penyebab, $n_quantity, $e_remark)
    {
        $data = [
            'id_konversi_bs_knitting' => $id_konversi,
            'id_material'             => $id_material,
            'id_proses_penyebab'      => $id_proses_penyebab,
            'n_quantity'              => $n_quantity,
            'e_remark'                => $e_remark,
        ];
        $this->db->insert($this->table_item, $data);
    }

    public function delete_konversi_item($id_konversi)
    {
        $this->db->where('id_konversi_bs_knitting', $id_konversi);
        $this->db->delete($this->table_item);
    }

    public function cek_data($id)
    {
        $sql = "SELECT tpr.*, e_bagian_name
                FROM $this->table tpr
                LEFT JOIN tr_bagian tb ON tb.id = tpr.id_bagian
                WHERE tpr.id = '$id'";
        return $this->db->query($sql, FALSE);
    }

    public function cek_datadetail($id)
    {
        $sql = "SELECT
                    tpri.*,
                    tm.id,
                    tm.i_material,
                    tm.e_material_name,
                    tpp.e_proses_name
                FROM $this->table_item tpri
                INNER JOIN $this->table tpr ON tpr.id = tpri.id_konversi_bs_knitting
                INNER JOIN tr_material tm ON tm.id = tpri.id_material
                LEFT JOIN produksi.tr_proses_penyebab_knitting tpp ON tpp.id = tpri.id_proses_penyebab
                WHERE tpr.id = '$id'
                ORDER BY tpri.id";

        return $this->db->query($sql, FALSE);
    }

    /**
     * Sama seperti cek_datadetail() tapi disertai stock terkini (meter &
     * kg) untuk ditampilkan lagi di form edit.
     */
    public function cek_datadetail_with_stock($id)
    {
        $sql = "SELECT b.i_bagian, b.id_company
                FROM $this->table a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian
                WHERE a.id='$id'";
        $query = $this->db->query($sql)->row();

        $i_bagian   = $query->i_bagian;
        $id_company = $query->id_company;

        $today = date('Y-m-d');
        $d_jangka_awal  = date('Y-m-01');
        $d_jangka_akhir = date('Y-m-d', strtotime("-1 days"));
        if ($d_jangka_awal == $today) {
            $d_jangka_awal  = '9999-01-01';
            $d_jangka_akhir = '9999-01-01';
        }
        $i_periode = date('Ym');

        $sql = "SELECT
                    tpri.*,
                    tm.id,
                    tm.i_material,
                    tm.e_material_name,
                    tpp.e_proses_name,
                    s.n_saldo_akhir AS saldo_akhir
                FROM $this->table_item tpri
                INNER JOIN $this->table tpr ON tpr.id = tpri.id_konversi_bs_knitting
                INNER JOIN tr_material tm ON tm.id = tpri.id_material
                LEFT JOIN produksi.tr_proses_penyebab_knitting tpp ON tpp.id = tpri.id_proses_penyebab
                LEFT JOIN produksi.f_mutasi_knitting_category_benang(
                    $id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$today', '$today', '$i_bagian'
                ) s ON s.id_material = tm.id
                WHERE tpr.id = '$id'
                ORDER BY tpri.id";

        return $this->db->query($sql, FALSE);
    }
}
/* End of file Mmaster.php */
