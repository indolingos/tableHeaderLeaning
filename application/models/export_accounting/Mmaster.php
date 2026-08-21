<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function data($search, $offset, $limit, $date_from, $date_to, $laporan, $type, $i_status = '6', $no_limit = true, $i_bagian = null, $i_periode = null, $i_type_group = null)
    {
        $date_from      = formatYmd($date_from);
        $date_to        = formatYmd($date_to);

        $like = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        if ($laporan == 'exp_mutasi_internal_makloon') {
            $filter = ($type == 'internal') ? "AND a.id_type_makloon IS NULL" : "AND a.id_type_makloon IS NOT NULL";
            if (strlen($search) > 0) {
                $like = "AND (
                    c.i_material ILIKE '%$search%' OR 
                    f.i_material ILIKE '%$search%' OR
                    c.e_material_name ILIKE '%$search%' OR 
                    f.e_material_name ILIKE '%$search%' OR
                    a.i_document ILIKE '%$search%' OR
                    h.i_document ILIKE '%$search%' OR
                    i.e_bagian_name ILIKE '%$search%' OR
                    r.e_bagian_name ILIKE '%$search%'
                ) ";
            }
            return $this->db->query(
                "SELECT a.i_document AS i_document_masuk, a.d_document AS d_document_masuk, i.e_bagian_name AS e_bagian_pengirim, COALESCE (m.e_type_makloon_name,a.e_remark) AS e_jenis_makloon, 
                    COALESCE (s.e_supplier_name, 'INTERNAL') AS e_supplier_name,
                    c.i_material AS i_material_masuk, d.e_satuan_name AS e_satuan_masuk, c.e_material_name AS e_material_masuk, COALESCE (ab.n_quantity_keluar,0) AS n_quantity_masuk,
                    h.i_document AS i_document_keluar, h.d_document AS d_document_keluar, r.e_bagian_name AS e_bagian_penerima, f.i_material AS i_material_keluar, g.e_satuan_name AS e_satuan_keluar, f.e_material_name AS e_material_keluar, COALESCE (e.n_quantity,0) AS n_quantity_keluar
                FROM tm_keluar_makloon a
                LEFT JOIN tm_sj_makloon_keluar_masuk_item b ON (b.id_document = a.id)
                LEFT JOIN tm_sj_makloon_keluar_item ab ON (ab.id_document = b.id_document AND b.id_keluar = ab.id_keluar AND ab.id_material_keluar = b.id_material_keluar)
                LEFT JOIN tr_material c ON (c.id = b.id_material_keluar)
                LEFT JOIN tr_satuan d ON (d.i_satuan_code = c.i_satuan_code AND c.id_company = d.id_company)
                LEFT JOIN tm_masuk_makloon_item e ON (e.id_document_reff_item = b.id)
                LEFT JOIN tm_masuk_makloon h ON (h.id = e.id_document)
                LEFT JOIN tr_material f ON (f.id = e.id_material)
                LEFT JOIN tr_satuan g ON (g.i_satuan_code = f.i_satuan_code AND f.id_company = g.id_company)
                LEFT JOIN tr_bagian i ON (i.i_bagian = a.i_bagian AND a.id_company = i.id_company)
                LEFT JOIN tr_type_makloon m ON (m.id = a.id_type_makloon)
                LEFT JOIN tr_supplier s ON (s.id = a.id_supplier)
                LEFT JOIN tr_bagian r ON (r.i_bagian = a.i_bagian_receive AND a.id_company = r.id_company)
                WHERE a.id_company = $this->id_company AND a.i_status::int IN ($i_status) $filter
                AND a.d_document BETWEEN '$date_from' AND '$date_to' AND (COALESCE (ab.n_quantity_keluar,0) > 0 OR COALESCE (e.n_quantity,0) > 0) $like
                ORDER BY 2,1,b.id 
                $paginate;
            "
            );
        } else if ($laporan == 'exp_mutasi_hpp') {
            $default_periode = date('Ym');
            if (@$i_periode != null) {
                $default_periode = $i_periode;
            }

            $default_d_from = date('Y-m-01');
            if (@$date_from != null) {
                $default_d_from = $date_from;
            }

            $default_d_to = date('Y-m-d');
            if (@$date_to != null) {
                $default_d_to = $date_to;
            }

            $default_i_type_group = '';
            if (@$i_type_group != null) {
                $default_i_type_group = $i_type_group;
            }
            /** contoh format periode : '2026-01' */
            $sqlhpp_v3 = new Sqlhpp_v3($this->id_company, $default_i_type_group, $default_periode = null, $default_d_from, $default_d_to);

            /** data view */
            $sql_view = $sqlhpp_v3->sql_view();
            $sql = <<<SQL
                WITH CTA AS ($sql_view)
                SELECT * FROM CTA
                WHERE row_to_json(ctA)::text ILIKE '%$search%'
                $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_rekap_mutasi_hpp') {
            $default_d_from = date('Y-m-01');
            if (@$date_from != null) {
                $default_d_from = $date_from;
            }

            $default_d_to = date('Y-m-d');
            if (@$date_to != null) {
                $default_d_to = $date_to;
            }

            /** contoh format periode : '2026-01' */
            $sqlhpp_v3 = new Sqlhpp_v3($this->id_company, $default_i_type_group = null, $default_periode = null, $default_d_from, $default_d_to);

            /** data view */
            $sql_rekap = $sqlhpp_v3->sql_rekap_mutasi_hpp();
            $sql = <<<SQL
                SELECT i_product_base, e_product_basename, e_color_name, e_size_name, id_product,
                    sum(v_price_pengadaan) v_price_pengadaan, sum(v_price_pengadaan_acc) v_price_pengadaan_acc, sum(saldo_akhir_pengadaan) saldo_akhir_pengadaan,
                    sum(v_price_unit_jahit) v_price_unit_jahit, sum(saldo_akhir_unit_jahit) saldo_akhir_unit_jahit,
                    sum(v_price_finishing) v_price_finishing, sum(v_price_finishing_acc) v_price_finishing_acc,
                    sum(saldo_akhir_finishing) saldo_akhir_finishing, sum(v_price_unit_packing) v_price_unit_packing, sum(saldo_akhir_unit_packing) saldo_akhir_unit_packing,
                    sum(v_price_gudang_jadi) v_price_gudang_jadi, sum(saldo_akhir_gudang_jadi) saldo_akhir_gudang_jadi
                FROM ($sql_rekap) a
                INNER JOIN tr_product_base b ON b.id = a.id_product
                INNER JOIN tr_color c on c.i_color = b.i_color AND c.id_company = b.id_company
                INNER JOIN tr_size d ON d.id = b.id_size
                WHERE (
                    b.i_product_base ILIKE '%$search%'
                    OR b.e_product_basename ILIKE '%$search%'
                    OR c.e_color_name ILIKE '%$search%'
                )
                GROUP BY 1,2,3,4,5
                $paginate
            SQL;

            return $this->db->query($sql);
        } // end if

    }

    public function get_all_role()
    {
        $i_menu = $this->i_menu;
        $i_level = $this->session->userdata('i_level');
        $i_departement = $this->session->userdata('i_departement');
        $i_apps = $this->session->userdata('i_apps');

        $sql = <<<SQL
            select a.i_menu, a.e_menu, a.i_parent, a.n_urut, a.e_folder, 
            REPLACE(btrim(jsonb_agg(c.e_name)::TEXT, '[]'), '"', '') e_name
            from tm_menu a
            left join tm_user_role b on(a.i_menu = b.i_menu)
            left join tm_user_power c on(b.id_user_power = c.id)
            where b.i_level = '$i_level'
            and b.i_departement = '$i_departement'
            and a.i_parent = '$i_menu'
            and b.i_apps = '$i_apps'
            and a.f_status = 't'
            GROUP BY 1,2,3,4
        SQL;

        return $this->db->query($sql);
    }

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_list_bagian($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT i_bagian, e_bagian_name FROM tr_bagian WHERE f_status = 't' AND id_company = $id_company AND i_type IN ('01','02','03')";
        return $this->db->query($sql);
    }

    public function get_bagian($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, e_type_name
            FROM tr_bagian a
            LEFT JOIN tr_type b ON b.i_type = a.i_type
            WHERE id_company = '$this->id_company' AND a.f_status = TRUE
            AND (
                a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%'
            )
            AND i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                    AND username = '$this->username'
                    AND id_company = $this->id_company
            ) ORDER BY 2;"
        );
    }

    public function get_list_type_group($q = '')
    {
        $sql = <<<SQL
            SELECT DISTINCT a.i_group, string_agg(DISTINCT e_type_name, ', ') AS e_type_name, e_group_name
            FROM tr_type a
            INNER JOIN tr_bagian b ON b.i_type = a.i_type AND b.f_status = 't'
            WHERE a.e_kode_lokasi IS NOT NULL AND b.f_stok_gudang 
            AND (e_group_name ILIKE '%$q%' OR e_type_name ILIKE '%$q%')
            GROUP BY 1, 3
            ORDER BY 3 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_text_type_group_name($i_type_group)
    {
        $sql = <<<SQL
            SELECT * FROM tr_type WHERE i_group = '$i_type_group' LIMIT 1;
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return $query->row()->e_group_name;
        }
        return;
    }

    public function get_kartu_stock($i_type, $d_from, $d_to, $id_product_material_panel, $v_price, $n_discount = 0)
    {
        $sqlhpp_v3 = new Sqlhpp_v3();
        $sqlhpp_v3->id_company = $this->id_company;
        $sqlhpp_v3->i_type_group = $i_type;
        // $sqlhpp_v3->i_periode = date('Ym', strtotime($d_from));
        $sqlhpp_v3->d_from = $d_from;
        $sqlhpp_v3->d_to = $d_to;

        $sql = "";
        switch ($i_type) {
            case $this->I_TYPE_CUTTING: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price);
                    break;
                }

            case $this->I_TYPE_PENGADAAN:
            case $this->I_TYPE_UNIT_JAHIT:
            case $this->I_TYPE_FINISHING: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }
            case $this->I_TYPE_GUDANG_JADI: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $sql = $sqlhpp_v3->sql_view_detail($id_product_material_panel, $v_price, $n_discount);
                    break;
                }

            default:
                break;
        }

        return $this->db->query($sql);
    }

    public function hitung_hpp($i_type_group, $periode = null, $dfrom, $d_to)
    {
        // $default_periode = date('Ym');
        // if (@$periode != null) {
        //     $default_periode = $periode;            
        // }
        $default_d_from = date('Y-m-01');
        if (@$dfrom != null) {
            $default_d_from = formatYmd($dfrom);
        }

        $default_d_to = date('Y-m-d');
        if (@$d_to != null) {
            $default_d_to = formatYmd($d_to);
        }

        $default_i_type_group = '';
        if (@$i_type_group != null) {
            $default_i_type_group = $i_type_group;
        }

        /** jika d_from & d_to melewati 1 bulan makan iterasi setiap bulan */
        $this->iterateByMonth($default_d_from, $default_d_to, function ($result_d_from, $result_d_to) use ($default_i_type_group) {

            $sqlhpp_v3 = new Sqlhpp_v3($this->id_company, $default_i_type_group, null, $result_d_from, $result_d_to);
            $sql_mutasi = $sqlhpp_v3->sql_mutasi();
            /** refresh data mutasi */
            if ($sql_mutasi == '') {
                return false;
            }

            $this->db->query($sql_mutasi);
        });

        return true;
    }

    function iterateByMonth(string $d_from, string $d_to, callable $callback)
    {
        $start = new DateTime($d_from);
        $end   = new DateTime($d_to);

        // normalize end to include the last day
        $end->setTime(23, 59, 59);

        while ($start <= $end) {
            $monthStart = clone $start;
            $monthEnd   = (clone $start)->modify('last day of this month');

            if ($monthEnd > $end) {
                $monthEnd = clone $end;
            }

            // execute callback for this month range
            $callback(
                $monthStart->format('Y-m-d'),
                $monthEnd->format('Y-m-d')
            );

            // move to first day of next month
            $start = $monthEnd->modify('+1 day')->setTime(0, 0, 0);
        }
    }

    public function get_type_group_name($i_group)
    {
        $sql = <<<SQL
            SELECT e_group_name FROM tr_type WHERE i_group='$i_group' LIMIT 1
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return $query->row()->e_group_name;
        }
        return '';
    }
}
/* End of file Mmaster.php */


class Sqlhpp_v3 extends Mmaster
{
    public $id_company = null;
    public $i_type_group = null;

    /** default parameter */
    public $i_periode = null;
    public $d_from = null;
    public $d_to = null;

    /** string */
    public $bagian_internal_jahit = null;
    public $bagian_eksternal_jahit = null;

    public $tm_mutasi_saldo_awal_material = 'tm_mutasi_saldo_awal_hpp_material';
    public $tm_mutasi_saldo_awal_panel = 'tm_mutasi_saldo_awal_hpp_panel';
    public $tm_mutasi_saldo_awal_product = 'tm_mutasi_saldo_awal_hpp_product';
    public $tm_mutasi_saldo_awal_aksesoris = 'tm_mutasi_saldo_awal_hpp_aksesoris';


    public function __construct($id_company = null, $i_type_group = null, $i_periode = null, $d_from = null, $d_to = null)
    {
        if ($id_company != null) {
            $this->id_company = $id_company;
        }

        if ($i_type_group != null) {
            $this->i_type_group = $i_type_group;
        }

        if ($d_from != null) {
            $this->d_from = $d_from;
        }

        if ($d_to != null) {
            $this->d_to = $d_to;
        }

        if ($i_periode != null) {
            if (strpos($i_periode, '-') !== false) {
                $i_periode = str_replace('-', '', $i_periode);
            }
            $this->i_periode = $i_periode;
        }

        // $this->init();
    }

    public function init()
    {
        if (
            $this->id_company == null
            || $this->i_type_group == null
            /* || $this->i_periode == null */
            || $this->d_from == null
            || $this->d_to == null
        ) {
            var_dump('Error Parameter');
            die();
        }

        /** init periode */
        $this->i_periode = date('Ym', strtotime($this->d_from));

        /** bagian internal jahit */
        if ($this->bagian_internal_jahit == null) {
            $sql = <<<SQL
                SELECT i_bagian FROM tr_bagian WHERE id_company = $this->id_company AND id_kategori_jahit = '1' AND f_status = 't' AND i_type = '10' AND f_stok = 't'
            SQL;
            $query = $this->db->query($sql);
            if ($query->num_rows() >= 1) {
                $_array = [];
                foreach ($query->result() as $row) {
                    $_array[] = $row->i_bagian;
                }

                $this->bagian_internal_jahit = "'" . join("','", $_array) . "'";
            }
        }

        /** bagian eksternal jahit */
        if ($this->bagian_eksternal_jahit == null) {
            $sql = <<<SQL
                SELECT i_bagian FROM tr_bagian WHERE id_company = $this->id_company AND id_kategori_jahit = '2' AND f_status = 't' AND i_type = '10' AND f_stok = 't'
            SQL;
            $query = $this->db->query($sql);
            if ($query->num_rows() >= 1) {
                $_array = [];
                foreach ($query->result() as $row) {
                    $_array[] = $row->i_bagian;
                }

                $this->bagian_eksternal_jahit = "'" . join("','", $_array) . "'";
            }
        }
    }

    public function sql_mutasi()
    {
        $this->init();

        $sql = '';

        switch ($this->i_type_group) {
            case $this->I_TYPE_CUTTING: {
                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_cutting.php';
                    $sql = sql_mutasi_cutting($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '07');
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_pengesetan.php';
                    $sql = sql_mutasi_pengesetan($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '08');
                    break;
                }

            case $this->I_TYPE_PENGADAAN: {
                    /** eksekusi akesoris */
                    $__sql = $this->sql_mutasi_pengadaan_material();
                    $this->db->query($__sql);

                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_pengadaan.php';
                    $sql = sql_mutasi_pengadaan($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '09');
                    break;
                }

            case $this->I_TYPE_UNIT_JAHIT: {
                    $bagian_internal_jahit = $this->bagian_internal_jahit;
                    $bagian_eksternal_jahit = $this->bagian_eksternal_jahit;
                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_unit_jahit.php';
                    $sql = sql_mutasi_unit_jahit($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '10', $bagian_internal_jahit, $bagian_eksternal_jahit);
                    break;
                }

            case $this->I_TYPE_FINISHING: {
                    $__sql = $this->sql_mutasi_finishing_material();
                    $this->db->query($__sql);

                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_finishing.php';
                    $sql = sql_mutasi_finishing($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '23');
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_unit_packing.php';
                    $sql = sql_mutasi_unit_packing($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '12');
                    break;
                }

            case $this->I_TYPE_GUDANG_JADI: {
                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_gudang_jadi.php';
                    $sql = sql_mutasi_gudang_jadi($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '04');
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    require_once APPPATH . 'models/' . $this->global['folder'] . '/sql_mutasi_gudang_bahan_baku_pembantu.php';
                    $sql = sql_mutasi_gudang_bahan_baku_pembantu($this->id_company, $this->i_periode, $this->d_from, $this->d_to, '01');
                    break;
                }

            default:
                break;
        }

        return $sql;
    }

    public function sql_view()
    {
        $sql = '';

        switch ($this->i_type_group) {
            case $this->I_TYPE_CUTTING: {
                    $sql = $this->sql_view_cutting();
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    $sql = $this->sql_view_pengesetan();
                    break;
                }

            case $this->I_TYPE_PENGADAAN: {
                    $sql = $this->sql_view_pengadaan();
                    break;
                }

            case $this->I_TYPE_UNIT_JAHIT: {
                    $sql = $this->sql_view_unit_jahit();
                    break;
                }

            case $this->I_TYPE_FINISHING: {
                    $sql = $this->sql_view_finishing();
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    $sql = $this->sql_view_unit_packing();
                    break;
                }

            case $this->I_TYPE_GUDANG_JADI: {
                    $sql = $this->sql_view_gudang_jadi();
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $sql = $this->sql_view_gudang_bahan_baku_pembantu();
                }

            default:
                break;
        }

        return $sql;
    }

    public function sql_view_detail($id_material_panel_product, $v_price, $n_discount = 0)
    {
        $sql = '';

        switch ($this->i_type_group) {
            case $this->I_TYPE_CUTTING: {
                    $sql = $this->sql_view_detail_cutting($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_PENGESETAN: {
                    $sql = $this->sql_view_detail_pengesetan($id_material_panel_product, $v_price);
                    break;
                }

            case $this->I_TYPE_PENGADAAN: {
                    $sql = $this->sql_view_detail_pengadaan($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_UNIT_JAHIT: {
                    $sql = $this->sql_view_detail_unit_jahit($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_FINISHING: {
                    $sql = $this->sql_view_detail_finishing($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_UNIT_PACKING: {
                    $sql = $this->sql_view_detail_unit_packing($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_GUDANG_JADI: {
                    $sql = $this->sql_view_detail_gudang_jadi($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $sql = $this->sql_view_detail_gudang_bahan_baku_pembantu($id_material_panel_product, $v_price, $n_discount);
                    break;
                }

            default:
                break;
        }

        return $sql;
    }

    private function sql_mutasi_cutting()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                SELECT id_company, 0 AS id_document, '$this->tm_mutasi_saldo_awal_material' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_material AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc
                FROM $this->tm_mutasi_saldo_awal_material 
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                SELECT a.id_company_referensi AS id_company, a.id AS id_document, 
                'tm_masuk_material_cutting_new' AS e_table_name, 'Masuk Dari Gudang Pabrikan' AS e_transaksi_name, 
                false AS f_out, (a.d_document::date + coalesce(a.d_update,a.d_entry)::time) AS d_entry, 
                b.id_material AS id_product_master, sum(bb.n_quantity) AS n_qty, v_price, n_discount as n_disc
                FROM tm_masuk_material_cutting_new a
                inner join produksi.tm_masuk_material_cutting_item_new bb on (a.id = bb.id_document)
                INNER JOIN tm_mutasi_hpp_material b ON (a.id_document_referensi = b.id_document and b.e_table_name = 'tm_stb_material_cutting_new')
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company_referensi = $this->id_company  
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6' AND c.i_type in ('07')
                GROUP BY 1,2,3,4,5,6,7, 9, 10
                UNION ALL
                SELECT id_company, id_document, 'tm_stb_cutting_new' AS e_table_name, 'STB/SJ ke Pengesetan Pabrikan' AS e_transaksi_name, 
                    true AS f_out, a.d_entry, a.id_material AS id_product_master, sum(n_quantity_realisasi) AS n_qty, null AS v_price, null AS n_disc 
                FROM (
                    SELECT DISTINCT ON (d.id) id_company_tujuan AS id_company, a.d_document, a.id AS id_document, 
                    (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, d.id_material, d.n_quantity_realisasi
                    FROM tm_stb_cutting_new a
                    INNER JOIN tm_stb_cutting_item_new b ON (a.id = b.id_document)
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tm_realisasi_cutting_item d ON (b.id_realisasi_item = d.id)
                    WHERE (a.id_company = $this->id_company /* or a.id_company_tujuan = $this->id_company */)
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND  a.i_status = '6' AND c.i_type in ('07')
                ) AS a
                GROUP BY 1,2,3,4,5,6,7
                UNION ALL 
                SELECT id_company_tujuan AS id_company, a.id AS id_document, 'tm_cutting_retur' AS e_table_name, 'Retur ke Gudang Pabrikan' AS e_transaksi_name, 
                    true AS f_out, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, b.id_material, sum(n_quantity_retur) AS n_qty, null AS v_price, null AS n_disc
                FROM tm_cutting_retur a
                INNER JOIN tm_cutting_retur_item b ON (a.id = b.id_document)
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE (a.id_company = $this->id_company /* or a.id_company_tujuan = $this->id_company */)
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6' AND c.i_type in ('07')
                GROUP BY 1,2,3,4,5,6,7
            )
            ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                    ROW_NUMBER() OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC       
                    ) AS fifo_rank,
                    COALESCE(SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                        ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                    ), 0) AS cum_start,
                    SUM(n_qty) OVER (
                        PARTITION BY id_product_master 
                        ORDER BY CASE WHEN e_table_name = '$this->tm_mutasi_saldo_awal_material' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ) AS cum_end
                FROM mutasi WHERE f_out = false
            )
            , stock_out AS (
                SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end
                FROM mutasi 
                WHERE f_out = true
            )
            , allocation AS (
                /*
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    CASE 
                        WHEN o.id_product_master IS NOT NULL THEN
                            /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                            LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                        ELSE 0 
                    END AS n_qty_allocated
                FROM stock_in i
                LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
                */
                SELECT 
                    i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                    i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                    LEAST(
                        i.n_qty,
                        LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)
                    ) AS n_qty_allocated
                FROM stock_in i
                JOIN stock_out o ON i.id_product_master = o.id_product_master
                AND LEAST(i.cum_end, o.cum_end) > GREATEST(i.cum_start, o.cum_start)
            )
            , delete_hpp AS (
                DELETE FROM produksi.tm_mutasi_hpp_material
                WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
                RETURNING 1
            )
            , insert_hpp AS (
                INSERT INTO produksi.tm_mutasi_hpp_material(id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty)
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
                e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty 
                FROM stock_in
                UNION ALL
                SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
                d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated 
                FROM allocation WHERE n_qty_allocated > 0
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                RETURNING 2
            )
            , delete_next_saldo AS (
                DELETE FROM $this->tm_mutasi_saldo_awal_material WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                    AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
                returning 3
            )
            , insert_next_saldo AS (
                INSERT INTO produksi.$this->tm_mutasi_saldo_awal_material( id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal)
                SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
                (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
                v_price, n_disc, sahir
                FROM (
                    SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir
                    FROM allocation
                    GROUP BY id_company, id_product_master, d_entry, v_price, n_disc
                    ORDER BY id_company, id_product_master, fifo_rank_final
                ) AS x , 
                lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
                WHERE sahir > 0
                returning 4
            )
            SELECT * FROM delete_hpp
            UNION ALL
            SELECT * FROM insert_hpp
            UNION ALL
            SELECT * FROM delete_next_saldo
            UNION ALL
            SELECT * FROM insert_next_saldo
            ORDER BY 1 asc
        SQL;

        return $sql;
    }

    private function sql_view_cutting()
    {
        $sql_new = <<<SQL
            with cte as (
                SELECT a.id_material, v_price, n_discount, sawal, masuk, stb, k_retur
                FROM (
                        SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material_cutting_new'),0) AS masuk,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_cutting_new'),0) AS stb,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_cutting_retur'),0) AS k_retur
                        FROM produksi.tm_mutasi_hpp_material
                        WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_material, v_price, n_discount
                        ORDER BY d_entry ASC
                ) AS a
                UNION ALL
                SELECT a.id_material, v_price, n_discount, sawal + masuk - (stb + k_retur) AS sawal,
                0 AS masuk, 0 AS stb, 0 AS k_retur
                FROM (
                        SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material'),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material_cutting_new'),0) AS masuk,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_cutting_new'),0) AS stb,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_cutting_retur'),0) AS k_retur
                        FROM produksi.tm_mutasi_hpp_material
                        WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                        GROUP by id_material, v_price, n_discount
                        ORDER BY d_entry ASC
                ) AS a
            ) SELECT a.id_material, b.i_material, b.e_material_name, c.e_satuan_name, v_price, n_discount,
            sum(sawal) as sawal, sum(masuk) as masuk, sum(stb) as stb, sum(k_retur) as k_retur,
            sum(sawal) + sum(masuk) - (sum(stb) + sum(k_retur)) AS sahir  
            FROM cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            GROUP BY 1,2,3,4,5,6
            ORDER BY b.i_material ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_cutting($id_material, $v_price, $n_discount = 0)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    select id_material, v_price, n_discount, 'tm_mutasi_saldo_awal_hpp_material' as e_table_name, 0 as id_document,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    from tm_mutasi_hpp_material
                    where id_company = $this->id_company and i_type = '$this->i_type_group'
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND id_material = $id_material AND v_price = $v_price AND n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_material, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_material, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_material
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_material = $id_material AND v_price = $v_price AND n_discount = $n_discount
            ) select  a.id_material, a.id_document, a.e_table_name, b.i_material, b.e_material_name, c.e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document) as i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(g.e_folder, '') AS e_folder
            from cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_stb_cutting_new d ON a.e_table_name = 'tm_stb_cutting_new' AND d.id = a.id_document
            LEFT JOIN tm_masuk_material_cutting_new e ON a.e_table_name = 'tm_masuk_material_cutting_new' AND e.id = a.id_document
            LEFT JOIN tm_cutting_retur f ON a.e_table_name = 'tm_cutting_retur' AND f.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't'
                AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC
            ) g ON g.e_database = a.e_table_name
            order by d_entry asc
        SQL;

        return $sql_new;
    }

    private function sql_view_pengesetan()
    {
        $sql_new = <<<SQL
            with cte as (
                select a.id_panel_item, v_price, n_discount, sawal,
                masuk1, masuk2, masuk3, masuk4, keluar1, keluar2, (adjustment_in - adjustment_out) adjustment, d_entry from (
                    select id_panel_item, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_mutasi_saldo_awal_hpp_panel' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) as sawal,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new2'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_retur_pengadaan'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_makloonqcset'),0) as masuk4,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_qcset'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_makloon_qcset_new'),0) as keluar2,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 'f' ), 0) AS adjustment_in,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 't' ), 0) AS adjustment_out
                    FROM produksi.tm_mutasi_hpp_panel
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_panel_item, v_price, n_discount
                ) as a
                UNION ALL
                SELECT a.id_panel_item, v_price, n_discount, sawal + (masuk1 + masuk2 + masuk3 + masuk4) - (keluar1 + keluar2) AS sawal,
                0 AS masuk1, 0 AS masuk2,0 AS  masuk3, 0 AS masuk4, 0 AS keluar1, 0 AS keluar2, 0 AS adjustment, d_entry
                FROM (
                    SELECT id_panel_item, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_mutasi_saldo_awal_hpp_panel'),0) as sawal,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_qcset_new2'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_retur_pengadaan'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_masuk_makloonqcset'),0) as masuk4,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_qcset'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where e_table_name = 'tm_keluar_makloon_qcset_new'),0) as keluar2,
                    0 as adjustment
                    FROM produksi.tm_mutasi_hpp_panel
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group' 
                    AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                    GROUP by id_panel_item, v_price, n_discount
                    ORDER BY d_entry ASC
                ) AS a
            ) select a.id_panel_item, b.bagian, b.i_panel, null as e_satuan_name, coalesce(v_price,0) as v_price, coalesce(n_discount,0) as n_discount,
            sum(sawal) as sawal,
            sum(masuk1) as masuk1, sum(masuk2) as masuk2, sum(masuk3) as masuk3,
            sum(masuk4) as masuk4, sum(keluar1) as keluar1, sum(keluar2) as keluar2,
            sum(adjustment) as adjustment,
            sum(sawal) + (sum(masuk1) + sum(masuk2) + sum(masuk3) + sum(masuk4)) - (sum(keluar1) + sum(keluar2)) + sum(adjustment) as sahir
            from cte a
            inner join tm_panel_item b on (a.id_panel_item = b.id)
            group by 1,2,3,4,5,6/* ,a.d_entry */
            order by b.i_panel /* , a.d_entry */ asc
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_pengesetan($id_material, $v_price)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    select a.id_panel_item, 'tm_mutasi_saldo_awal_hpp_panel' as e_table_name, a.v_price, a.n_discount, 0 as id_document,
                    coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_panel a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group'
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    and a.id_panel_item = $id_material and a.v_price = $v_price and a.n_discount = 0
                    group by 1,2,3,4
                ) select id_panel_item, v_price, n_discount,id_document, e_table_name,
                'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_panel_item, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_panel
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_panel_item = $id_material AND v_price = $v_price AND n_discount = 0
            ) select a.id_panel_item, a.id_document, a.e_table_name, b.bagian, b.i_panel, null as e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document) as i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(m.e_folder, '') AS e_folder
            from cte a
            inner join tm_panel_item b on (a.id_panel_item = b.id)
            LEFT JOIN tm_masuk_qcset_new d ON a.e_table_name = 'tm_masuk_qcset_new' AND d.id = a.id_document
            LEFT JOIN tm_masuk_qcset_new2 e ON a.e_table_name = 'tm_masuk_qcset_new2' AND e.id = a.id_document
            LEFT JOIN tm_masuk_retur_pengadaan f ON a.e_table_name = 'tm_masuk_retur_pengadaan' AND f.id = a.id_document
            LEFT JOIN tm_masuk_makloonqcset g ON a.e_table_name = 'tm_masuk_makloonqcset' AND g.id = a.id_document
            LEFT JOIN tm_keluar_qcset h ON a.e_table_name = 'tm_keluar_qcset' AND h.id = a.id_document
            LEFT JOIN tm_keluar_makloon_qcset_new i ON a.e_table_name = 'tm_keluar_makloon_qcset_new' AND i.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) m ON m.e_database = a.e_table_name
            order by d_entry asc
        SQL;

        return $sql_new;
    }

    private function sql_mutasi_pengadaan_material()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (     
                /* saldo awal */           
                SELECT id_company, 0 AS id_document, 'tm_mutasi_saldo_awal_hpp_aksesoris' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                    false AS f_out, d_entry, id_material AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc, id_product_base
                FROM $this->tm_mutasi_saldo_awal_aksesoris
                WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                UNION ALL
                /** transaksi masuk */
                SELECT id_company, id_document, 'tm_masuk_material' AS e_table_name, 'Penerimaan Dari Gudang ACC Jahit' AS e_transaksi_name, 
                    false AS f_out, a.d_entry, a.id_material AS id_product_master, n_qty, coalesce(v_price, 0) AS v_price, 0 AS n_disc, id_product_base
                FROM (
                    SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                        b.id_material, COALESCE(m2.v_price, m.v_price) v_price, bc.id_product_base, sum(b.n_quantity) AS n_qty
                    FROM tm_masuk_material a
                    INNER JOIN tm_masuk_material_item b ON a.id = b.id_document
                    INNER JOIN tm_stb_material_item ba ON ba.id = b.id_item_stb
                    INNER JOIN tm_memo_permintaan_item bb ON bb.id = ba.id_referensi_item
                    INNER JOIN tr_product_wip bc ON bc.id = bb.id_product
                    INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                    INNER JOIN tr_type cc on cc.i_type = c.i_type
                    LEFT JOIN tm_mutasi_hpp_material m ON m.id_document = a.id_document_referensi
                        AND m.e_table_name = 'tm_stb_material' AND m.id_material = b.id_material
                    LEFT JOIN tm_mutasi_hpp_material m2 ON m2.id_document = a.id_document_referensi
                        AND m2.e_table_name = 'tm_stb_material' AND m2.id_material = b.id_material
                    WHERE a.id_company = $this->id_company
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status = '6'
                        AND cc.i_group = '$this->i_type_group'
                    GROUP BY 1,2,3,4,5,6,7
                ) AS a
                /** transaksi masuk */
                UNION ALL
                /** transaksi keluar */
                SELECT a.id_company AS id_company, a.id AS id_document, 'tm_keluar_pengadaan' AS e_table_name, 'STB Pengadaan' AS e_transaksi_name, 
                    true AS f_out, (d_keluar_pengadaan::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                    bc.id_material, sum(n_qty) AS n_qty, null AS v_price, null AS n_disc, bb.id_product_base
                FROM tm_keluar_pengadaan a
                INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                INNER JOIN tm_keluar_pengadaan_material bc ON bc.id_keluar_pengadaan = a.id AND bc.id_product_wip = b.id_product_wip
                INNER JOIN tr_product_wip bb ON bb.id = b.id_product_wip
                INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                WHERE a.id_company = $this->id_company
                    AND a.d_keluar_pengadaan BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                GROUP BY 1,2,3,4,5,6,7,11
        )
        ,stock_in AS (
                SELECT  id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry,  id_product_master, n_qty, v_price,  n_disc,
                        ROW_NUMBER() OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                ) AS fifo_rank,
                COALESCE(SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                    ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                ), 0) AS cum_start,
                SUM(n_qty) OVER (
                    PARTITION BY id_product_master 
                    ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry asc, id_document ASC
                ) AS cum_end,
                id_product_base
            FROM mutasi WHERE f_out = false
        )
        , stock_out AS (
            SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master,
                COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end,
                id_product_base
            FROM mutasi 
            WHERE f_out = true
        )
        , allocation AS (
            SELECT 
                i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price,  n_disc, n_qty AS n_qty_in,
                i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                CASE 
                    WHEN o.id_product_master IS NOT NULL THEN
                        /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                        LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                    ELSE 0 
                END AS n_qty_allocated,
                i.id_product_base
            FROM stock_in i
            LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master 
                AND i.id_product_base = o.id_product_base
                AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start
        )
        , delete_hpp AS (
            DELETE FROM produksi.tm_mutasi_hpp_aksesoris
            WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode'
            RETURNING 1
        )
        , insert_hpp AS (
            INSERT INTO produksi.tm_mutasi_hpp_aksesoris(
                id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty, id_product_base
            )
            SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, 
            e_transaksi_name, f_out, d_entry, id_product_master, v_price, n_disc, n_qty, id_product_base 
            FROM stock_in
            UNION ALL
            SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, true AS f_out, 
            d_entry_out, id_product_master, v_price, n_disc, sum(n_qty_allocated) AS n_qty_allocated, id_product_base 
            FROM allocation WHERE n_qty_allocated > 0
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11, id_product_base
            RETURNING 2
        )
        , delete_next_saldo AS (
            DELETE FROM tm_mutasi_saldo_awal_hpp_aksesoris WHERE id_company = $this->id_company AND i_type = '$this->i_type_group'
                AND i_periode = to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM')
            returning 3
        )
        , insert_next_saldo AS (
            INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_aksesoris(
                id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal, id_product_base
            )
            SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master, 
            (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * interval '1 millisecond')) AS d_entry_new ,
            v_price, n_disc, sahir, id_product_base
            FROM (
                SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir, id_product_base
                FROM allocation
                GROUP BY id_company, id_product_master, d_entry, v_price, n_disc, id_product_base
                ORDER BY id_company, id_product_master, fifo_rank_final
            ) AS x , 
            lateral (SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + interval '1 month','YYYYMM') AS next_periode) AS l1
            WHERE sahir > 0
            returning 4
        )
        SELECT * FROM delete_hpp
        UNION ALL
        SELECT * FROM insert_hpp
        UNION ALL
        SELECT * FROM delete_next_saldo
        UNION ALL
        SELECT * FROM insert_next_saldo
        ORDER BY 1 asc
        SQL;

        return $sql;
    }

    private function sql_view_pengadaan()
    {
        $sql_new = <<<SQL
            with cte as (	
                SELECT a.id_product, v_price, n_discount, 
                    sawal, masuk_pengadaan, retur_masuk_pengadaan,
                    keluar_pengadaan, retur_keluar_pengadaan, keluar_pengadaan_packing,
                    adjustment_jadi,
                    v_keluar_pengadaan_acc,
                    d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_masuk_pengadaan'),0) AS masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_masuk_pengadaan'),0) AS retur_masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_keluar_pengadaan'),0) AS retur_keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan_packing'),0) AS keluar_pengadaan_packing,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_adjustment_jadi'),0) AS adjustment_jadi,
                        coalesce(SUM(v_keluar_pengadaan_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS v_keluar_pengadaan_acc
                        FROM produksi.tm_mutasi_hpp_product a
                        /** langsung ambil harga acc per ID Dokumen, per ID Product */
                        LEFT JOIN (
                            SELECT id_document, e_table_name, id_product_base, 
                                sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_pengadaan_acc                                
                            FROM produksi.tm_mutasi_hpp_aksesoris 
                            WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                            AND f_out = 't'
                            GROUP BY 1, 2,3
                        ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                        WHERE id_company = $this->id_company
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_product, v_price, n_discount
                ) AS a
                union all
                SELECT a.id_product, v_price, n_discount, 
                    ((sawal + masuk_pengadaan + retur_masuk_pengadaan) - (keluar_pengadaan + retur_keluar_pengadaan + keluar_pengadaan_packing) + adjustment_jadi) AS sawal,
                    0 as masuk_pengadaan, 0 as retur_masuk_pengadaan,
                    0 as keluar_pengadaan, 0 as retur_keluar_pengadaan, 0 as keluar_pengadaan_packing,
                    0 as adjustment_jadi,
                    0 as v_keluar_pengadaan_acc,
                    d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_masuk_pengadaan'),0) AS masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_masuk_pengadaan'),0) AS retur_masuk_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_retur_keluar_pengadaan'),0) AS retur_keluar_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan_packing'),0) AS keluar_pengadaan_packing,
                        coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_adjustment_jadi'),0) AS adjustment_jadi,
                        coalesce(SUM(v_keluar_pengadaan_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_pengadaan'),0) AS v_keluar_pengadaan_acc
                        FROM produksi.tm_mutasi_hpp_product a
                        /** langsung ambil harga acc per ID Dokumen, per ID Product */
                        LEFT JOIN (
                            SELECT id_document, e_table_name, id_product_base, 
                                sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_pengadaan_acc                                
                            FROM produksi.tm_mutasi_hpp_aksesoris 
                            WHERE id_company = $this->id_company 
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                            AND f_out = 't'
                            GROUP BY 1, 2,3
                        ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                        GROUP by id_product, v_price, n_discount
                ) AS a
            ) select a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount, 
            sum(sawal) as sawal, sum(masuk_pengadaan) as masuk_pengadaan, sum(retur_masuk_pengadaan) as retur_masuk_pengadaan,
            sum(keluar_pengadaan) as keluar_pengadaan, sum(retur_keluar_pengadaan) as retur_keluar_pengadaan,
            sum(keluar_pengadaan_packing) as keluar_pengadaan_packing,
            sum(adjustment_jadi) as adjustment_jadi,
            ((sum(sawal) + sum(masuk_pengadaan) + sum(retur_masuk_pengadaan)) -
            (sum(keluar_pengadaan) + sum(retur_keluar_pengadaan) + sum(keluar_pengadaan_packing)) + sum(adjustment_jadi)) AS sahir,
            sum(v_keluar_pengadaan_acc) as v_keluar_pengadaan_acc
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8/* ,a.d_entry */
            ORDER BY b.i_product_base /* , a.d_entry */ ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_pengadaan($id_product, $v_price, $n_discount = 0)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT a.id_product,a.v_price, a.n_discount,
                    0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                    coalesce(SUM(a.n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    AND a.d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry, 'Saldo Awal' as e_transaksi_name, saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name,
            COALESCE(d.i_document, e.i_document, f.i_keluar_pengadaan, g.i_retur, h.i_keluar_pengadaan) AS i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(i.e_folder, '') AS e_folder 
            from cte a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_pengadaan d ON a.e_table_name = 'tm_masuk_pengadaan' AND d.id = a.id_document
            LEFT JOIN tm_retur_masuk_pengadaan e ON a.e_table_name = 'tm_retur_masuk_pengadaan' AND e.id = a.id_document
            LEFT JOIN tm_keluar_pengadaan f ON a.e_table_name = 'tm_keluar_pengadaan' AND f.id = a.id_document
            LEFT JOIN tm_retur_keluar_pengadaan g ON a.e_table_name = 'tm_retur_keluar_pengadaan' AND g.id = a.id_document
            LEFT JOIN tm_keluar_pengadaan_packing h ON a.e_table_name = 'tm_keluar_pengadaan_packing' AND h.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) i ON i.e_database = a.e_table_name
        SQL;

        return $sql_new;
    }

    private function sql_view_pengadaan_acc()
    {
        $sql = <<<SQL
            with cte as (	
                SELECT a.id_product_base, id_material, v_price, n_discount, 
                    sawal, masuk_pengadaan, keluar_pengadaan, 
                    d_entry
                FROM (
                        SELECT id_product_base, id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' AND to_char(d_entry, 'yyyymm') = to_char('2026-03-01'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material'),0) AS masuk_pengadaan,            
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan
                        FROM produksi.tm_mutasi_hpp_aksesoris
                        WHERE id_company = $this->id_company
                            AND i_type = '$this->i_type_group' 
                            AND d_entry::date BETWEEN '$this->dfrom' AND '$this->dto'
                        GROUP by id_product_base, id_material, v_price, n_discount
                ) AS a
                union all
                SELECT a.id_product_base, id_material, v_price, n_discount, 
                    (sawal + masuk_pengadaan) - (keluar_pengadaan) AS sawal,
                    0 as masuk_pengadaan, 0 as keluar_pengadaan,
                    d_entry
                FROM (
                        SELECT id_product_base, id_material, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' AND to_char(d_entry, 'yyyymm') = to_char('$this->dfrom'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_pengadaan'),0) AS masuk_pengadaan,            
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_pengadaan'),0) AS keluar_pengadaan
                        FROM produksi.tm_mutasi_hpp_aksesoris
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                        GROUP by id_product_base, id_material, v_price, n_discount
                ) AS a
            ) 
            select a.id_product_base, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, 
                id_material, i_material, e_material_name,
                v_price, n_discount, 
            sum(sawal) as sawal, sum(masuk_pengadaan) as masuk_pengadaan,
            sum(keluar_pengadaan) as keluar_pengadaan,
            (sum(sawal) + sum(masuk_pengadaan)) - sum(keluar_pengadaan) AS sahir 
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_material d ON d.id = a.id_material
            group by 1,2,3,4,5,6,7,8,9,10,11/* ,a.d_entry */
            ORDER BY b.i_product_base /* , a.d_entry */ ASC
        SQL;

        return $this->db->query($sql);
    }

    private function sql_view_unit_jahit()
    {
        $sql_new = <<<SQL
            with cte as (
                SELECT a.id_product, v_price, n_discount, 
                    sawal, masuk_unit_jahit, retur_dari_pengadaan, retur_dari_finishing, keluar_unit_jahit, retur_wip, retur_pengadaan,
                    (adjustment_in - adjustment_out) adjustment, d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitjahit'),0) AS masuk_unit_jahit,
                        coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Masuk Dari Pengadaan Retur'),0) AS retur_dari_pengadaan,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_jahit'),0) AS retur_dari_finishing,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_jahit'),0) AS keluar_unit_jahit,
                        coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Retur Ke WIP'),0) AS retur_wip,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stbjahit_retur'),0) AS retur_pengadaan,
                        coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 'f' ), 0) AS adjustment_in,
                        coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 't' ), 0) AS adjustment_out
                        FROM produksi.tm_mutasi_hpp_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group'
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by 1,2,3
                ) AS a
                UNION ALL
                SELECT a.id_product, v_price, n_discount, 
                    (sawal + masuk_unit_jahit + retur_dari_pengadaan + retur_dari_finishing) - (keluar_unit_jahit + retur_wip + retur_pengadaan) as sawal,
                    0 as masuk_unit_jahit, 0 as retur_dari_pengadaan, 0 as retur_dari_finishing, 
                    0 as keluar_unit_jahit, 0 as retur_wip, 0 as retur_pengadaan, 0 AS adjustment, d_entry
                FROM (
                    SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitjahit'),0) AS masuk_unit_jahit,
                    coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Masuk Dari Pengadaan Retur'),0) AS retur_dari_pengadaan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_jahit'),0) AS retur_dari_finishing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_jahit'),0) AS keluar_unit_jahit,
                    coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Retur Ke WIP'),0) AS retur_wip,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stbjahit_retur'),0) AS retur_pengadaan,
                    0 as adjustment
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                    GROUP by 1,2,3
                ) AS a
            )
            select a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount,
            sum(sawal) as sawal, sum(masuk_unit_jahit) as masuk_unit_jahit, 
            sum(retur_dari_pengadaan) as retur_dari_pengadaan,
            sum(retur_dari_finishing) as retur_dari_finishing,
            sum(keluar_unit_jahit) as keluar_unit_jahit, 
            sum(retur_wip) as retur_wip,
            sum(retur_pengadaan) as retur_pengadaan,
            sum(adjustment) as adjustment,
            (sum(sawal) + sum(masuk_unit_jahit) + sum(retur_dari_pengadaan) + sum(retur_dari_finishing))
                - (sum(keluar_unit_jahit) + sum(retur_wip) + sum(retur_pengadaan))
                + sum(adjustment) AS sahir 
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8/* ,a.d_entry */
            ORDER BY b.i_product_base /* , a.d_entry */ ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_unit_jahit($id_product, $v_price, $n_discount = 0)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_product, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select
            a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name, COALESCE(d.i_document, e.i_document, f.i_keluar_jahit, g.i_document) AS i_document,
            a.e_label, a.d_entry, a.n_qty, COALESCE(i.e_folder, '') AS e_folder 
            from cte a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_unitjahit d ON a.e_table_name = 'tm_masuk_unitjahit' AND d.id = a.id_document
            LEFT JOIN tm_masuk_retur_jahit e ON a.e_table_name = 'tm_masuk_retur_jahit' AND e.id = a.id_document
            LEFT JOIN tm_keluar_jahit f ON a.e_table_name = 'tm_keluar_jahit' AND f.id = a.id_document
            LEFT JOIN tm_stbjahit_retur g ON a.e_table_name = 'tm_stbjahit_retur' AND g.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) i ON i.e_database = a.e_table_name
            ORDER BY a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_mutasi_finishing_material()
    {
        // KONVESI KE AWAL BULAN DAN AKHIR BULAN
        $dfrom = date('Y-m-01', strtotime($this->d_from));
        $dto   = date('Y-m-t',  strtotime($this->d_to));

        $sql = <<<SQL
            WITH mutasi AS (
                    SELECT
                        id_company, 0 AS id_document, 'tm_mutasi_saldo_awal_hpp_product' AS e_table_name, 'Saldo Awal' AS e_transaksi_name,
                        FALSE AS f_out, d_entry, id_material AS id_product_master, n_saldo_awal AS n_qty, v_price, 0 AS n_disc, id_product_base
                    FROM $this->tm_mutasi_saldo_awal_aksesoris
                    WHERE id_company = $this->id_company AND i_periode = '$this->i_periode' AND i_type = '$this->i_type_group'
                    /** saldo awal */
                    UNION ALL 
                    /* MASUK */
                    SELECT id_company, id_document, 'tm_masuk_material' AS e_table_name, 'Penerimaan Dari Gudang ACC Jahit' AS e_transaksi_name,
                        false AS f_out, a.d_entry, a.id_material, n_qty, coalesce(v_price, 0) AS v_price, 0 AS n_disc, id_product_base
                    FROM (
                            SELECT a.id_company, a.d_document, a.id AS id_document, (d_document::date + coalesce(a.d_update, a.d_entry)::time) AS d_entry, 
                                b.id_material, COALESCE(m2.v_price, m.v_price) v_price, bc.id_product_base, sum(b.n_quantity) AS n_qty
                            FROM tm_masuk_material a
                            INNER JOIN tm_masuk_material_item b ON a.id = b.id_document
                            INNER JOIN tm_stb_material_item ba ON ba.id = b.id_item_stb
                            INNER JOIN tm_memo_permintaan_item bb ON bb.id = ba.id_referensi_item
                            INNER JOIN tr_product_wip bc ON bc.id = bb.id_product
                            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                            INNER JOIN tr_type cc on cc.i_type = c.i_type
                            LEFT JOIN tm_mutasi_hpp_aksesoris m ON m.id_document = a.id_document_referensi 
                                AND m.e_table_name = 'tm_stb_material' AND m.id_material = b.id_material            	
                            LEFT JOIN tm_mutasi_hpp_material m2 ON m2.id_document = a.id_document_referensi 
                                AND m2.e_table_name = 'tm_stb_material' AND m2.id_material = b.id_material
                            WHERE a.id_company = $this->id_company
                                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status = '6'
                                AND cc.i_group = '$this->i_type_group'
                            GROUP BY 1,2,3,4,5,6,7
                    ) AS a
                    /* END MASUK */
                    UNION ALL
                    /* KELUAR */
                    SELECT 
                        id_company, id_document, 'tm_keluar_qc' AS e_table_name, 'STB Finishing' AS e_transaksi_name,
                        TRUE AS f_out, a.d_entry, 
                        a.id_material, sum(n_qty) AS n_qty, NULL AS v_price, NULL AS n_disc, id_product AS id_product_base
                    FROM ( 
                            SELECT
                                a.id_company AS id_company,a.d_keluar_qc AS d_document, a.id AS id_document,
                                (a.d_keluar_qc::date + COALESCE(a.d_update, a.d_entry)::time) AS d_entry, b.id_product,
                                bc.n_qty, bc.id_material
                            FROM tm_keluar_qc a
                            INNER JOIN tm_keluar_qc_item b ON (a.id = b.id_keluar_qc)					
                            INNER JOIN tm_keluar_qc_material bc ON bc.id_keluar_qc = a.id AND bc.id_product_base = b.id_product
                            INNER JOIN tr_bagian c ON (a.id_company = c.id_company AND a.i_bagian = c.i_bagian)
                            WHERE a.id_company = $this->id_company
                                AND a.d_keluar_qc BETWEEN '$dfrom' AND '$dto'
                                AND a.i_status = '6'
                                AND c.i_type = '$this->i_type_group' 
                        ) AS a
                    GROUP BY 1, 2, 3, 4, 5, 6, 7, 11 
                    /* END KELUAR */
                )
                , stock_in AS (
                    SELECT id_company, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_product_master, n_qty, v_price, n_disc, 
                        ROW_NUMBER() OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry ASC, id_document ASC 
                        ) AS fifo_rank,
                        COALESCE(SUM(n_qty) OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry ASC, id_document ASC 
                            ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING )
                        , 0) AS cum_start,
                        SUM(n_qty) OVER (
                            PARTITION BY id_product_master 
                            ORDER BY CASE WHEN e_table_name = 'tm_mutasi_saldo_awal_hpp_aksesoris' THEN 1 ELSE 2 END ASC, d_entry ASC, id_document ASC 
                        ) AS cum_end,
                        id_product_base
                    FROM mutasi WHERE f_out = FALSE 
                )
                , stock_out AS (
                    SELECT id_document, e_table_name, e_transaksi_name, d_entry, id_product_master, 
                    COALESCE(SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING), 0) AS cum_start,
                    SUM(n_qty) OVER (PARTITION BY id_product_master ORDER BY d_entry, id_document) AS cum_end,
                    id_product_base
                    FROM mutasi 
                    WHERE f_out = TRUE 
                )
                , allocation AS (
                    SELECT
                        i.id_company, i.id_document, i.e_table_name, i.e_transaksi_name, i.d_entry, i.id_product_master, v_price, n_disc, n_qty AS n_qty_in, 
                        i.fifo_rank, o.id_document AS id_document_out, o.e_table_name AS e_table_name_out, o.e_transaksi_name AS e_transaksi_name_out, o.d_entry AS d_entry_out, 
                        CASE
                            WHEN o.id_product_master IS NOT NULL THEN 
                                /* (LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)) */
                                LEAST(i.n_qty, GREATEST(0,LEAST(i.cum_end, o.cum_end) - GREATEST(i.cum_start, o.cum_start)))
                            ELSE 0
                        END AS n_qty_allocated,
                        i.id_product_base
                    FROM stock_in i
                    LEFT JOIN stock_out o ON i.id_product_master = o.id_product_master 
                        AND i.id_product_base = o.id_product_base
                        AND i.cum_start < o.cum_end AND i.cum_end > o.cum_start 
                )
                , delete_hpp AS (
                    DELETE FROM produksi.tm_mutasi_hpp_aksesoris 
                    WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = '$this->i_periode' 
                    RETURNING 1 
                )
                , insert_hpp AS (
                    INSERT INTO produksi.tm_mutasi_hpp_aksesoris(
                        id_company, i_type, i_periode, id_document, e_table_name, e_transaksi_name, f_out, d_entry, id_material, v_price, n_discount, n_qty, id_product_base
                    )
                    SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry, 'yyyymm') AS i_periode, id_document, e_table_name, e_transaksi_name,
                        f_out, d_entry, id_product_master, v_price, n_disc, n_qty, id_product_base
                    FROM stock_in
                    UNION ALL
                    SELECT id_company, '$this->i_type_group' AS i_type, to_char(d_entry_out, 'yyyymm') AS i_periode, id_document_out, e_table_name_out, e_transaksi_name_out, 
                        TRUE AS f_out, d_entry_out, id_product_master, v_price, n_disc, 
                        sum(n_qty_allocated) AS n_qty_allocated, id_product_base
                    FROM allocation
                    WHERE n_qty_allocated > 0
                    GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, id_product_base
                    RETURNING 2
                )
                , delete_next_saldo AS (
                    DELETE FROM tm_mutasi_saldo_awal_hpp_aksesoris
                    WHERE id_company = $this->id_company AND i_type = '$this->i_type_group' AND i_periode = to_char(to_date('$this->i_periode',
                        'YYYYMM') + INTERVAL '1 month',
                        'YYYYMM') RETURNING 3 
                )
                , insert_next_saldo AS (
                    INSERT INTO produksi.tm_mutasi_saldo_awal_hpp_aksesoris(
                        id_company, i_type, i_periode, id_material, d_entry, v_price, n_discount, n_saldo_awal, id_product_base
                    )
                    SELECT id_company, '$this->i_type_group', l1.next_periode, id_product_master,
                        (to_timestamp( l1.next_periode || '01', 'YYYYMMDD')::timestamp + (ROW_NUMBER() OVER (PARTITION BY id_product_master ORDER BY fifo_rank_final ASC) * INTERVAL '1 millisecond')) AS d_entry_new ,
                        v_price, n_disc, sahir, id_product_base
                    FROM (
                            SELECT id_company, id_product_master, MAX(fifo_rank) AS fifo_rank_final, v_price, n_disc, MAX(n_qty_in) - COALESCE(SUM(n_qty_allocated), 0) AS sahir, id_product_base
                            FROM allocation
                            GROUP BY id_company, id_product_master, d_entry, v_price, n_disc, id_product_base
                            ORDER BY id_company, id_product_master, fifo_rank_final 
                        ) AS x ,
                        LATERAL (
                            SELECT to_char(to_date('$this->i_periode', 'YYYYMM') + INTERVAL '1 month', 'YYYYMM') AS next_periode) AS l1
                        WHERE sahir > 0 
                    RETURNING 4
                )
                SELECT * FROM delete_hpp
                UNION ALL
                SELECT * FROM insert_hpp
                UNION ALL
                SELECT * FROM delete_next_saldo
                UNION ALL
                SELECT * FROM insert_next_saldo
                ORDER BY 1 ASC
        SQL;

        return $sql;
    }

    private function sql_view_finishing()
    {
        $sql_new = <<<SQL
            with cte as (
                select
                    a.id_product, v_price, n_discount,
                    sawal, masuk1, masuk2, masuk3,
                    keluar1, keluar2, keluar3, 
                    adjustment_jadi,
                    v_keluar_qc_acc,
                    d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) as sawal,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_qc'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_retur_wip'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_makloon_packing'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_qc'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_retur_keluar_wip'),0) as keluar2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_makloon_packing'),0) as keluar3,
                    coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_adjustment_jadi'),0) AS adjustment_jadi,
                    coalesce(SUM(v_keluar_qc_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_qc'),0) AS v_keluar_qc_acc
                    FROM produksi.tm_mutasi_hpp_product a
                    /** langsung ambil harga acc per ID Dokumen, per ID Product */
                    LEFT JOIN (
                        SELECT id_document, e_table_name, id_product_base, 
                            sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_qc_acc
                        FROM produksi.tm_mutasi_hpp_aksesoris 
                        WHERE id_company = $this->id_company 
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        AND f_out = 't'
                        GROUP BY 1, 2,3
                    ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_product, v_price, n_discount
                ) as a
                union all
                select a.id_product, v_price, n_discount, (sawal + (masuk1 + masuk2 + masuk3)) - (keluar1 + keluar2 + keluar3) as sawal,
                0 as masuk1, 0 as masuk2, 0 as masuk3, 0 as keluar1, 0 as keluar2, 0 as keluar3, 
                0 as adjustment_jadi,
                0 as v_keluar_qc, d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) as sawal,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_qc'),0) as masuk1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_retur_wip'),0) as masuk2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_masuk_makloon_packing'),0) as masuk3,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_qc'),0) as keluar1,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_retur_keluar_wip'),0) as keluar2,
                    coalesce(SUM(n_qty) filter (where a.e_table_name = 'tm_keluar_makloon_packing'),0) as keluar3,
                    coalesce(SUM(n_qty) FILTER (WHERE a.e_table_name = 'tm_adjustment_jadi'),0) AS adjustment_jadi,
                    coalesce(SUM(v_keluar_qc_acc) FILTER (WHERE a.e_table_name = 'tm_keluar_qc'),0) AS v_keluar_qc_acc
                    FROM produksi.tm_mutasi_hpp_product a
                    /** langsung ambil harga acc per ID Dokumen, per ID Product */
                    LEFT JOIN (
                        SELECT id_document, e_table_name, id_product_base, 
                            sum((v_price * n_qty) - ((v_price * n_qty) * n_discount)/100) AS v_keluar_qc_acc
                        FROM produksi.tm_mutasi_hpp_aksesoris 
                        WHERE id_company = $this->id_company 
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        AND f_out = 't'
                        GROUP BY 1, 2,3
                    ) b ON b.id_document = a.id_document AND b.e_table_name = a.e_table_name AND b.id_product_base = a.id_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                    GROUP by id_product, v_price, n_discount
                ) as a
            ) select a.id_product, b.i_product_base, b.e_product_basename, d.e_color_name,  e.e_size_name,
            c.e_satuan_name, v_price, n_discount, sum(sawal) as sawal,
            sum(masuk1) as masuk1, sum(masuk2) as masuk2, sum(masuk3) as masuk3,
            sum(keluar1) as keluar1, sum(keluar2) as keluar2, sum(keluar3) as keluar3,
            sum(adjustment_jadi) as adjustment_jadi,
            ((sum(sawal) + sum(masuk1) + sum(masuk2) + sum(masuk3)) - (sum(keluar1) + sum(keluar2) + sum(keluar3))) + sum(adjustment_jadi) as sahir,
            sum(v_keluar_qc_acc) as v_keluar_qc_acc
            from cte a
            inner join tr_product_base b on (a.id_product = b.id)
            inner join tr_satuan c on (b.id_company = c.id_company and b.i_satuan_code = c.i_satuan_code)
            left join tr_color d on b.i_color = d.i_color and b.id_company = d.id_company
            left join tr_size e on b.id_size = e.id
            group by 1,2,3,4,5,6,7,8/* ,a.d_entry */
            order by b.i_product_base /* , a.d_entry */ asc
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_finishing($id_product, $v_price, $n_discount = 0)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    select id_product, v_price, n_discount, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name, 0 as id_document,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    from tm_mutasi_hpp_product
                    where id_company = $this->id_company and i_type = '$this->i_type_group'
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, b2.e_color_name, b3.e_size_name, c.e_satuan_name, a.v_price, a.n_discount,
            a.e_transaksi_name, 
            coalesce(d.i_document, e.i_document, f.i_document, g.i_keluar_qc, h.i_document, i.i_document) as i_document,
            a.e_label, a.d_entry, a.n_qty,
            COALESCE(j.e_folder, '') AS e_folder 
            from cte a
            inner join tr_product_base b on (a.id_product = b.id)
            left join tr_color b2 on b.i_color = b2.i_color and b.id_company = b2.id_company
            left join tr_size b3 on b.id_size = b3.id
            inner join tr_satuan c on (b.id_company = c.id_company and b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_masuk_qc d ON a.e_table_name = 'tm_masuk_qc' AND d.id = a.id_document
            LEFT JOIN tm_masuk_retur_wip e ON a.e_table_name = 'tm_masuk_retur_wip' AND e.id = a.id_document
            LEFT JOIN tm_masuk_makloon_packing f ON a.e_table_name = 'tm_masuk_makloon_packing' AND f.id = a.id_document
            LEFT JOIN tm_keluar_qc g ON a.e_table_name = 'tm_keluar_qc' AND g.id = a.id_document
            LEFT JOIN tm_retur_keluar_wip h ON a.e_table_name = 'tm_retur_keluar_wip' AND h.id = a.id_document
            LEFT JOIN tm_keluar_makloon_packing i ON a.e_table_name = 'tm_keluar_makloon_packing' AND i.id = a.id_document
            LEFT JOIN (
                    SELECT DISTINCT ON (e_database) e_database, e_folder
                    FROM tm_menu
                    WHERE f_status = 't' 
                        AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                        ORDER BY 1, 2 ASC
            ) j ON j.e_database = a.e_table_name
            order by d_entry asc
        SQL;

        return $sql_new;
    }

    private function sql_view_unit_packing()
    {
        $sql_new = <<<SQL
            with cte as (
                SELECT a.id_product, v_price, n_discount, sawal, 
                    masuk1, masuk1_perbaikan, masuk2, masuk2_perbaikan, masuk3, masuk4, masuk5,
                    keluar1, keluar1_perbaikan, keluar2, keluar2_perbaikan, keluar3, keluar4,
                    (adjustment_in - adjustment_out) adjustment, d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unit_packing'),0) AS masuk1,
                        coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Masuk Dari Finishing Perbaikan'),0) AS masuk1_perbaikan,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitpengadaan'),0) AS masuk2,
                        coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Masuk Dari Pengadaan Perbaikan'),0) AS masuk2_perbaikan,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_wip'),0) AS masuk3,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon_packing'),0) AS masuk4,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_repair_bagus'),0) AS masuk5,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_qc'),0) AS keluar1,
                        coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Keluar Ke Gudang Jadi Perbaikan'),0) AS keluar1_perbaikan,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS keluar2,
                        coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Keluar Retur Finishing Perbaikan'),0) AS keluar2_perbaikan,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon_packing'),0) AS keluar3,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_repair_bagus' AND f_out = 't'),0) AS keluar4,
                        coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 'f' ), 0) AS adjustment_in,
                        coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 't' ), 0) AS adjustment_out
                        FROM produksi.tm_mutasi_hpp_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_product, v_price, n_discount
                ) AS a
                union all
                select a.id_product, v_price, n_discount,
                (sawal + masuk1 + masuk1_perbaikan + masuk2 + masuk2_perbaikan + masuk3 + masuk4 + masuk5) 
                    - (keluar1 + keluar1_perbaikan + keluar2 + keluar2_perbaikan + keluar3 + keluar4) as sawal,
                0 as masuk1, 0 as masuk1_perbaikan, 
                0 as masuk2, 0 as masuk2_perbaikan,
                0 as masuk3, 0 as masuk4, 0 as masuk5,
                0 as keluar1, 0 as keluar1_perbaikan, 
                0 as keluar2, 0 as keluar2_perbaikan, 
                0 as keluar3, 0 as keluar4,
                0 as adjustment,
                d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unit_packing'),0) AS masuk1,
                    coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Masuk Dari Finishing Perbaikan'),0) AS masuk1_perbaikan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_unitpengadaan'),0) AS masuk2,
                    coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Masuk Dari Pengadaan Perbaikan'),0) AS masuk2_perbaikan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_wip'),0) AS masuk3,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon_packing'),0) AS masuk4,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_repair_bagus'),0) AS masuk5,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_qc'),0) AS keluar1,
                    coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Keluar Ke Gudang Jadi Perbaikan'),0) AS keluar1_perbaikan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS keluar2,
                    coalesce(SUM(n_qty) FILTER (WHERE e_transaksi_name = 'Keluar Retur Finishing Perbaikan'),0) AS keluar2_perbaikan,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon_packing'),0) AS keluar3,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_repair_bagus' AND f_out = 't'),0) AS keluar4
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                    GROUP by id_product, v_price, n_discount
                ) as a
            ) select a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, bc.e_size_name, v_price, n_discount,
            sum(sawal) as sawal, 
            sum(masuk1) as masuk1, sum(masuk1_perbaikan) as masuk1_perbaikan, 
            sum(masuk2) as masuk2, sum(masuk2_perbaikan) as masuk2_perbaikan, 
            sum(masuk3) as masuk3, 
            sum(masuk4) as masuk4,
            sum(masuk5) as masuk5,
            sum(keluar1) as keluar1, sum(keluar1_perbaikan) as keluar1_perbaikan,
            sum(keluar2) as keluar2, sum(keluar2_perbaikan) as keluar2_perbaikan, 
            sum(keluar3) as keluar3,
            sum(keluar4) as keluar4,
            sum(adjustment) as adjustment,
            (sum(sawal) +sum(masuk1) +sum(masuk1_perbaikan) +sum(masuk2) +sum(masuk2_perbaikan) +sum(masuk3) +sum(masuk4) +sum(masuk5)) 
                - (sum(keluar1) +sum(keluar1_perbaikan) +sum(keluar2) +sum(keluar2_perbaikan) +sum(keluar3) +sum(keluar4)) 
                + sum(adjustment)
                as sahir
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_size bc ON bc.id = b.id_size
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8/* ,a.d_entry */
            ORDER BY b.i_product_base /* , a.d_entry */ ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_unit_packing($id_product, $v_price, $n_discount = 0)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_product, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3,4
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name,
            COALESCE(d.i_document, e.i_document, f.i_document, g.i_document, h.i_keluar_qc, i.i_document, j.i_document) AS i_document,
            a.e_label, a.d_entry, a.n_qty,  COALESCE(ii.e_folder, '') AS e_folder 
            from cte a
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            INNER JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_unit_packing d ON a.e_table_name = 'tm_masuk_unit_packing' AND d.id = a.id_document
            LEFT JOIN tm_masuk_unitpengadaan e ON a.e_table_name = 'tm_masuk_unitpengadaan' AND e.id = a.id_document
            LEFT JOIN tm_masuk_retur_wip f ON a.e_table_name = 'tm_masuk_retur_wip' AND f.id = a.id_document
            LEFT JOIN tm_masuk_makloon_packing g ON a.e_table_name = 'tm_masuk_makloon_packing' AND g.id = a.id_document
            LEFT JOIN tm_keluar_qc h ON a.e_table_name = 'tm_keluar_qc' AND h.id = a.id_document
            LEFT JOIN tm_retur_produksi_gdjd i ON a.e_table_name = 'tm_retur_produksi_gdjd' AND i.id = a.id_document
            LEFT JOIN tm_keluar_makloon_packing j ON a.e_table_name = 'tm_keluar_makloon_packing' AND j.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) ii ON ii.e_database = a.e_table_name
        SQL;

        return $sql_new;
    }

    private function sql_view_gudang_jadi()
    {
        $sql_new = <<<SQL
            with cte as (
                SELECT 
                    a.id_product,
                    v_price,
                    n_discount, 
                    sawal,
                    masuk_gudang_jadi_packing,
                    masuk_gudang_jadi_finishing,
                    bbm_retur,
                    btb_distributor,
                    pb,
                    konversi_stock_in,
                    sj,
                    retur_gudang_jadi,
                    retur_pembelian,
                    sjp,
                    konversi_stock_out,
                    (adjustment_in - adjustment_out) adjustment,
                    d_entry
                FROM (
                        SELECT id_product, v_price, n_discount, min(d_entry) AS d_entry,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Packing'), 0) AS masuk_gudang_jadi_packing,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Finishing'), 0) AS masuk_gudang_jadi_finishing,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur'),0) AS bbm_retur,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb_distributor'),0) AS btb_distributor,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_pb'),0) AS pb,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 'f'),0) AS konversi_stock_in,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj'),0) AS sj,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS retur_gudang_jadi,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_pembelian_distributor'),0) AS retur_pembelian,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sjp'),0) AS sjp,
                        coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 't'),0) AS konversi_stock_out,
                        coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 'f' ), 0) AS adjustment_in,
                        coalesce(SUM(n_qty) filter (where e_table_name = 'tm_adjustment' AND f_out = 't' ), 0) AS adjustment_out
                        FROM produksi.tm_mutasi_hpp_product
                        WHERE id_company = $this->id_company
                        AND i_type = '$this->i_type_group' 
                        AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                        GROUP by id_product, v_price, n_discount
                ) AS a
                union all
                select
                    a.id_product,
                    v_price,
                    n_discount,
                    (sawal + masuk_gudang_jadi_packing + masuk_gudang_jadi_finishing + bbm_retur + btb_distributor + pb + konversi_stock_in) 
                    - (sj + retur_gudang_jadi + retur_pembelian + sjp + konversi_stock_out) AS sawal,
                    0 as masuk_gudang_jadi_packing,
                    0 as masuk_gudang_jadi_finishing,
                    0 as bbm_retur,
                    0 as btb_distributor,
                    0 as pb,
                    0 as konversi_stock_in,
                    0 as sj,
                    0 as retur_gudang_jadi,
                    0 as retur_pembelian,
                    0 as sjp,
                    0 as konversi_stock_out,
                    0 as adjustment,
                    d_entry
                from (
                    select id_product, v_price, n_discount, min(d_entry) as d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_product'),0) AS sawal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Packing'), 0) AS masuk_gudang_jadi_packing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_gudang_jadi' AND e_transaksi_name = 'Terima Dari Finishing'), 0) AS masuk_gudang_jadi_finishing,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur'),0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb_distributor'),0) AS btb_distributor,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_pb'),0) AS pb,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 'f'),0) AS konversi_stock_in,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj'),0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_produksi_gdjd'),0) AS retur_gudang_jadi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_pembelian_distributor'),0) AS retur_pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sjp'),0) AS sjp,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konversi_stock' AND f_out = 't'),0) AS konversi_stock_out
                    FROM produksi.tm_mutasi_hpp_product
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                    GROUP by id_product, v_price, n_discount
                ) as a
            ) select
                a.id_product, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, COALESCE(bc.e_size_name, '-') e_size_name, v_price, n_discount,
                sum(sawal) as sawal,
                sum(masuk_gudang_jadi_packing) as masuk_gudang_jadi_packing,
                sum(masuk_gudang_jadi_finishing) as masuk_gudang_jadi_finishing,
                sum(bbm_retur) as bbm_retur,
                sum(btb_distributor) as btb_distributor,
                sum(pb) as pb,
                sum(konversi_stock_in) as konversi_stock_in,
                sum(sj) as sj,
                sum(retur_gudang_jadi) as retur_gudang_jadi,
                sum(retur_pembelian) as retur_pembelian,
                sum(sjp) as sjp,
                sum(konversi_stock_out) as konversi_stock_out,
                sum(adjustment) as adjustment,
                (sum(sawal) + sum(masuk_gudang_jadi_packing) + sum(masuk_gudang_jadi_finishing) + sum(bbm_retur) + sum(btb_distributor) + sum(pb) + sum(konversi_stock_in)) 
                - (sum(sj) + sum(retur_gudang_jadi) + sum(retur_pembelian) + sum(sjp) + sum(konversi_stock_out))
                + sum(adjustment) AS sahir 
            from cte a
            INNER JOIN tr_product_base b ON b.id = a.id_product
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            LEFT JOIN tr_size bc ON bc.id = b.id_size
            LEFT JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6,7,8/* ,a.d_entry */
            ORDER BY b.i_product_base /* , a.d_entry */ ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_gudang_jadi($id_product, $v_price, $n_discount = 0)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_product, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_product' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_product a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_product = $id_product AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3
                ) select id_product, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_product, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_product
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_product = $id_product AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_product, a.id_document, a.e_table_name, b.i_product_base, b.e_product_basename, c.e_satuan_name, bb.e_color_name, cc.e_size_name,
            a.v_price, a.n_discount, a.e_transaksi_name, 
            COALESCE(d.i_document, e.i_document, f.i_document, g.i_document, h.i_document, i.i_document, j.i_document, k.i_document, l.i_document) AS i_document,
            a.e_label, a.d_entry, a.n_qty, COALESCE(m.e_folder, '') AS e_folder
            from cte a 
            INNER JOIN tr_product_base b ON (a.id_product = b.id)
            INNER JOIN tr_color bb ON bb.i_color = b.i_color AND bb.id_company = b.id_company
            LEFT JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tr_size cc ON cc.id = b.id_size
            LEFT JOIN tm_masuk_gudang_jadi d ON a.e_table_name = 'tm_masuk_gudang_jadi' AND d.id = a.id_document
            LEFT JOIN tm_bbm_retur e ON a.e_table_name = 'tm_bbm_retur' AND e.id = a.id_document
            LEFT JOIN tm_btb_distributor f ON a.e_table_name = 'tm_btb_distributor' AND f.id = a.id_document
            LEFT JOIN tm_pb g ON a.e_table_name = 'tm_pb' AND g.id = a.id_document
            LEFT JOIN tm_konversi_stock h ON a.e_table_name = 'tm_konversi_stock' AND h.id = a.id_document
            LEFT JOIN tm_sj i ON a.e_table_name = 'tm_sj' AND i.id = a.id_document
            LEFT JOIN tm_retur_produksi_gdjd j ON a.e_table_name = 'tm_retur_produksi_gdjd' AND j.id = a.id_document
            LEFT JOIN tm_retur_pembelian_distributor k ON a.e_table_name = 'tm_retur_pembelian_distributor' AND k.id = a.id_document
            LEFT JOIN tm_sjp l ON a.e_table_name = 'tm_sjp' AND l.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) m ON m.e_database = a.e_table_name
            ORDER BY a.d_entry ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_gudang_bahan_baku_pembantu()
    {
        $sql_new = <<<SQL
            with cte as (
                SELECT
                    a.id_material, v_price, n_discount, 
                    sawal, 
                    pembelian,
                    masuk_makloon,
                    masuk_proses_internal,
                    masuk_material,
                    bbm_retur,
                    penerimaan_grey,
                    retur_gudang,
                    masuk_konversi,
                    masuk_cutting,
                    retur_supplier,
                    keluar_makloon,
                    keluar_internal_proses,
                    stb_material,
                    sj,
                    stb_material_cutting,
                    keluar_konversi,
                    stb_sparepart,
                    adjustment,
                    d_entry
                FROM (
                    SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material' AND to_char(d_entry, 'yyyymm') = to_char('$this->d_from'::date, 'yyyymm')),0) AS sawal,
                    /** masuk */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb'), 0) AS pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK MAKLOON'), 0) AS masuk_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK PROSES INTERNAL') ,0) AS masuk_proses_internal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material') ,0) AS masuk_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur') ,0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_penerimaan_dari_grey') ,0) AS penerimaan_grey,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_gudang') ,0) AS retur_gudang,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 'f') ,0) AS masuk_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_terima_retur_cutting') ,0) AS masuk_cutting,
                    /** keluar */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_belibahanbaku') ,0) AS retur_supplier,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR MAKLOON') ,0) AS keluar_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR INTERNAL PROSES') ,0) AS keluar_internal_proses,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material') ,0) AS stb_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj') ,0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material_cutting_new') ,0) AS stb_material_cutting,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 't') ,0) AS keluar_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_sparepart') ,0) AS stb_sparepart,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_adjustment_material') ,0) AS adjustment
                    FROM produksi.tm_mutasi_hpp_material
                    WHERE id_company = $this->id_company 
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                    GROUP by id_material, v_price, n_discount
                ) AS a
                union all
                SELECT
                    a.id_material, v_price, n_discount, 
                    (sawal + (pembelian + masuk_makloon + masuk_proses_internal + masuk_material + bbm_retur + penerimaan_grey + retur_gudang + masuk_konversi + masuk_cutting) 
                    - (retur_supplier + keluar_makloon + keluar_internal_proses + stb_material + stb_material_cutting + sj + keluar_konversi + stb_sparepart)) + adjustment
                    AS sahir,  
                    0 as pembelian,
                    0 as masuk_makloon,
                    0 as masuk_proses_internal,
                    0 as masuk_material,
                    0 as bbm_retur,
                    0 as penerimaan_grey,
                    0 as retur_gudang,
                    0 as masuk_konversi,
                    0 as masuk_cutting,
                    0 as retur_supplier,
                    0 as keluar_makloon,
                    0 as keluar_internal_proses,
                    0 as stb_material,
                    0 as stb_material_cutting,
                    0 as sj,
                    0 as keluar_konversi,
                    0 as stb_sparepart,
                    0 as adjustment,
                    d_entry
                FROM (
                    SELECT id_material, v_price, n_discount, min(d_entry) AS d_entry,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_mutasi_saldo_awal_hpp_material'),0) AS sawal,
                    /** masuk */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_btb'), 0) AS pembelian,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK MAKLOON'), 0) AS masuk_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_makloon' AND e_transaksi_name = 'MASUK PROSES INTERNAL') ,0) AS masuk_proses_internal,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_material') ,0) AS masuk_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_bbm_retur') ,0) AS bbm_retur,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_penerimaan_dari_grey') ,0) AS penerimaan_grey,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_masuk_retur_gudang') ,0) AS retur_gudang,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 'f') ,0) AS masuk_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_terima_retur_cutting') ,0) AS masuk_cutting,
                    /** keluar */
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_retur_belibahanbaku') ,0) AS retur_supplier,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR MAKLOON') ,0) AS keluar_makloon,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_keluar_makloon' AND e_transaksi_name = 'KELUAR INTERNAL PROSES') ,0) AS keluar_internal_proses,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material') ,0) AS stb_material,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_sj') ,0) AS sj,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_material_cutting_new') ,0) AS stb_material_cutting,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_konv_barcode_material' AND f_out = 't') ,0) AS keluar_konversi,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_stb_sparepart') ,0) AS stb_sparepart,
                    coalesce(SUM(n_qty) FILTER (WHERE e_table_name = 'tm_adjustment_material') ,0) AS adjustment
                    FROM produksi.tm_mutasi_hpp_material
                    WHERE id_company = $this->id_company
                    AND i_type = '$this->i_type_group'
                    AND d_entry::date between date_trunc('month', '$this->d_from'::date) AND ('$this->d_from'::date - INTERVAL '1 day')::date
                    GROUP by id_material, v_price, n_discount
                ) AS a
            ) select a.id_material, b.i_material, b.e_material_name, c.e_satuan_name, v_price, n_discount,
                sum(sawal) as sawal, 
                sum(pembelian) as pembelian,
                sum(masuk_makloon) as masuk_makloon,
                sum(masuk_proses_internal) as masuk_proses_internal,
                sum(masuk_material) as masuk_material,
                sum(bbm_retur) as bbm_retur,
                sum(penerimaan_grey) as penerimaan_grey,
                sum(retur_gudang) as retur_gudang,
                sum(masuk_konversi) as masuk_konversi,
                sum(masuk_cutting) as masuk_cutting,
                sum(retur_supplier) as retur_supplier,
                sum(keluar_makloon) as keluar_makloon,
                sum(keluar_internal_proses) as keluar_internal_proses,
                sum(stb_material) as stb_material,
                sum(sj) as sj,
                sum(stb_material_cutting) as stb_material_cutting,
                sum(keluar_konversi) as keluar_konversi,
                sum(stb_sparepart) as stb_sparepart,
                sum(adjustment) as adjustment,
                (sum(sawal) + (sum(pembelian) + sum(masuk_makloon) + sum(masuk_proses_internal) + sum(masuk_material) + sum(bbm_retur) + sum(penerimaan_grey) + sum(retur_gudang) + sum(masuk_konversi) + sum(masuk_cutting)) 
                - (sum(retur_supplier) + sum(keluar_makloon) + sum(keluar_internal_proses) + sum(stb_material) + sum(stb_material_cutting) + sum(sj) + sum(keluar_konversi) + sum(stb_sparepart))) + sum(adjustment)
                as sahir
            from cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            group by 1,2,3,4,5,6/* ,a.d_entry */
            ORDER BY b.i_material /* , a.d_entry */ ASC
        SQL;

        return $sql_new;
    }

    private function sql_view_detail_gudang_bahan_baku_pembantu($id_material, $v_price, $n_discount = 0)
    {
        $sql_new = <<<SQL
            with cte as (
                with cte2 as (
                    SELECT 
                        a.id_material, a.v_price, a.n_discount, 0 as id_document, 'tm_mutasi_saldo_awal_hpp_material' as e_table_name,
                        coalesce(SUM(n_qty) FILTER (WHERE id_document = 0),0) AS saldo_awal
                    FROM produksi.tm_mutasi_hpp_material a
                    WHERE a.id_company = $this->id_company 
                    AND a.i_type = '$this->i_type_group' 
                    and d_entry::date >= date_trunc('month', '$this->d_from'::date)
                    AND d_entry::date < GREATEST('$this->d_from'::date, date_trunc('month', '$this->d_from'::date) + INTERVAL '1 day')
                    AND a.id_material = $id_material AND a.v_price = $v_price AND a.n_discount = $n_discount
                    group by 1,2,3
                ) select id_material, v_price, n_discount, id_document, e_table_name, 'Stok Awal Bulan' as e_label,
                '$this->d_from'::date as d_entry,
                'Saldo Awal' as e_transaksi_name,
                saldo_awal as n_qty
                from cte2
                union all
                select id_material, v_price, n_discount, id_document, e_table_name,
                CASE
                    WHEN id_document = 0 THEN 'Stok Awal Bulan'
                    WHEN f_out = false THEN 'Saldo Masuk'
                    WHEN f_out = true THEN 'Saldo Keluar'
                    ELSE 'Unknown'
                END AS e_label,
                d_entry,
                e_transaksi_name,
                n_qty
                from tm_mutasi_hpp_material
                where id_company = $this->id_company and i_type = '$this->i_type_group'
                and d_entry::date BETWEEN '$this->d_from' AND '$this->d_to'
                and id_document <> 0
                AND id_material = $id_material AND v_price = $v_price AND n_discount = $n_discount
            ) select a.id_material, a.id_document, a.e_table_name, b.i_material, b.e_material_name, c.e_satuan_name,
            a.v_price, a.n_discount, a.e_transaksi_name, 
            COALESCE(cc.i_btb, d.i_document, e.i_document, f.i_document, g.i_document, h.i_document, i.i_document, j.i_document, k.i_retur_beli, l.i_document, m.i_document, n.i_document, o.i_document, p.i_document, r.i_adjustment) AS i_document,
            a. e_label,
            a.d_entry,
            a.n_qty,
            COALESCE(q.e_folder, '') AS e_folder
            from cte a
            INNER JOIN tr_material b ON (a.id_material = b.id)            
            INNER JOIN tr_satuan c ON (b.id_company = c.id_company AND b.i_satuan_code = c.i_satuan_code)
            LEFT JOIN tm_btb cc ON a.e_table_name = 'tm_btb' AND cc.id = a.id_document
            LEFT JOIN tm_masuk_makloon d ON a.e_table_name = 'tm_masuk_makloon' AND d.id = a.id_document
            LEFT JOIN tm_masuk_material e ON a.e_table_name = 'tm_masuk_material' AND e.id = a.id_document
            LEFT JOIN tm_bbm_retur f ON a.e_table_name = 'tm_bbm_retur' AND f.id = a.id_document
            LEFT JOIN tm_penerimaan_dari_grey g ON a.e_table_name = 'tm_penerimaan_dari_grey' AND g.id = a.id_document
            LEFT JOIN tm_masuk_retur_gudang h ON a.e_table_name = 'tm_masuk_retur_gudang' AND h.id = a.id_document
            LEFT JOIN tm_konv_barcode_material i ON a.e_table_name = 'tm_konv_barcode_material' AND i.id = a.id_document
            LEFT JOIN tm_terima_retur_cutting j ON a.e_table_name = 'tm_terima_retur_cutting' AND j.id = a.id_document
            LEFT JOIN tm_retur_belibahanbaku k ON a.e_table_name = 'tm_retur_belibahanbaku' AND k.id = a.id_document
            LEFT JOIN tm_keluar_makloon l ON a.e_table_name = 'tm_keluar_makloon' AND l.id = a.id_document
            LEFT JOIN tm_stb_material m ON a.e_table_name = 'tm_stb_material' AND m.id = a.id_document
            LEFT JOIN tm_stb_material_cutting_new n ON a.e_table_name = 'tm_stb_material_cutting_new' AND n.id = a.id_document
            LEFT JOIN tm_sj o ON a.e_table_name = 'tm_sj' AND o.id = a.id_document
            LEFT JOIN tm_stb_sparepart p ON a.e_table_name = 'tm_stb_sparepart' AND p.id = a.id_document
            LEFT JOIN tm_adjustment_material r ON a.e_table_name = 'tm_adjustment_material' AND r.id = a.id_document
            LEFT JOIN (
                SELECT DISTINCT ON
                    (e_database) e_database, e_folder
                FROM tm_menu
                WHERE f_status = 't' AND (e_folder IS NOT NULL AND e_database IS NOT NULL )
                ORDER BY 1, 2 ASC 
            ) q ON q.e_database = a.e_table_name
            ORDER BY a.d_entry ASC
        SQL;

        return $sql_new;
    }

    public function sql_rekap_mutasi_hpp()
    {
        $sql_cutting = $this->sql_view_cutting();
        $sql_pengesetan = $this->sql_view_pengesetan();

        $this->i_type_group = $this->I_TYPE_PENGADAAN;
        $sql_pengadaan = $this->sql_view_pengadaan();

        $this->i_type_group = $this->I_TYPE_UNIT_JAHIT;
        $sql_unit_jahit = $this->sql_view_unit_jahit();

        $this->i_type_group = $this->I_TYPE_FINISHING;
        $sql_finishing = $this->sql_view_finishing();

        $this->i_type_group = $this->I_TYPE_UNIT_PACKING;
        $sql_unit_packing = $this->sql_view_unit_packing();

        $this->i_type_group = $this->I_TYPE_GUDANG_JADI;
        $sql_gudang_jadi = $this->sql_view_gudang_jadi();
        $sql = <<<SQL
            SELECT id_product, v_price AS v_price_pengadaan, v_keluar_pengadaan_acc AS v_price_pengadaan_acc, sahir AS saldo_akhir_pengadaan,   
                0 AS v_price_unit_jahit, 0 AS saldo_akhir_unit_jahit, 0 AS v_price_finishing, 0 AS v_price_finishing_acc, 0 AS saldo_akhir_finishing, 0 AS v_price_unit_packing, 0 AS saldo_akhir_unit_packing, 
                0 AS v_price_gudang_jadi, 0 AS saldo_akhir_gudang_jadi
            FROM ($sql_pengadaan) x
            UNION ALL
            SELECT id_product, 0 AS v_price_pengadaan, 0 AS v_price_pengadaan_acc, 0 AS saldo_akhir_pengadaan,
                v_price AS v_price_unit_jahit, sahir AS saldo_akhir_unit_jahit, 0 AS v_price_finishing, 0 AS v_price_finishing_acc, 0 AS saldo_akhir_finishing, 0 AS v_price_unit_packing, 0 AS saldo_akhir_unit_packing, 
                0 AS v_price_gudang_jadi, 0 AS saldo_akhir_gudang_jadi
            FROM ($sql_unit_jahit) x
            UNION ALL
            SELECT id_product, 0 AS v_price_pengadaan, 0 AS v_price_pengadaan_acc, 0 AS saldo_akhir_pengadaan,   
                0 AS v_price_unit_jahit, 0 AS saldo_akhir_unit_jahit, v_price AS v_price_finishing, v_keluar_qc_acc AS v_price_finishing_acc, sahir AS saldo_akhir_finishing, 0 AS v_price_unit_packing, 0 AS saldo_akhir_unit_packing,
                0 AS v_price_gudang_jadi, 0 AS saldo_akhir_gudang_jadi
            FROM ($sql_finishing) x
            UNION ALL
            SELECT id_product, 0 AS v_price_pengadaan, 0 AS v_price_pengadaan_acc, 0 AS saldo_akhir_pengadaan,
                0 AS v_price_unit_jahit, 0 AS saldo_akhir_unit_jahit, 0 AS v_price_finishing, 0 AS v_price_finishing_acc, 0 AS saldo_akhir_finishing, v_price AS v_price_unit_packing, sahir AS saldo_akhir_unit_packing,
                0 AS v_price_gudang_jadi, 0 AS saldo_akhir_gudang_jadi
            FROM ($sql_unit_packing) x
            UNION ALL
            SELECT id_product, 0 AS v_price_pengadaan, 0 AS v_price_pengadaan_acc, 0 AS saldo_akhir_pengadaan,
                0 AS v_price_unit_jahit, 0 AS saldo_akhir_unit_jahit, 0 AS v_price_finishing, 0 AS v_price_finishing_acc, 0 AS saldo_akhir_finishing, 0 AS v_price_unit_packing, 0 AS saldo_akhir_unit_packing,
                v_price AS v_price_gudang_jadi, sahir AS saldo_akhir_gudang_jadi
            FROM ($sql_gudang_jadi) x
        SQL;
        return $sql;
    }
} 
/* End of file Sqlhpp_v3 */

/* 
*
******** Model Class Mmaster diatas coy!
*
*/