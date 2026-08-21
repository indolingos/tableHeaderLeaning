<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{

    // public $FINISHING = '23';
    // public $PENGESETAN = '08';
    // public $PENGADAAN = '09';
    // public $JAHIT = '10';
    // public $PACKING = '12';
    // public $CUTTING = '07';

    public $list_bagian_unit_jahit;
    public $list_bagian_unit_packing;
    public $list_bagian_unit_cutting;
    public $list_bagian_unit_pengesetan;

    public function __construct()
    {
        parent::__construct();
        $this->get_list_bagian_unit_jahit();
        $this->get_list_bagian_unit_packing();
        $this->get_list_bagian_unit_cutting();
        $this->get_list_bagian_unit_pengesetan();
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

    public function get_supplier($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_supplier, a.e_supplier_name
                FROM tr_supplier a
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND (a.i_supplier ILIKE '%$q%' OR a.e_supplier_name ILIKE '%$q%')
                ORDER BY 2, 3 ASC;"
        );
    }

    public function get_type($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_type, a.e_type_name
                FROM tr_type a
                INNER JOIN tr_bagian b ON b.i_type = a.i_type
                WHERE b.id_company = '$this->id_company' AND a.f_status = TRUE
                AND a.i_type IN ('09','36','10','12','05','23')
                AND b.i_bagian IN (
                    SELECT
                        a.i_bagian
                    FROM
                        tr_departement_cover a
                    INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    WHERE
                        i_departement = '$this->i_departement'
                        AND a.id_company = '$this->id_company'
                        AND username = '$this->username'
                )
                -- AND b.f_stok = TRUE
                AND (a.i_type ILIKE '%$q%' OR a.e_type_name ILIKE '%$q%')
                ORDER BY 2, 3 ASC;"
        );
    }

    public function get_bagian($q = '', $i_type = '00')
    {
        $where_type = '';
        if ($i_type != '00' && strval($i_type) !== '') {
            $where_type = "AND b.i_type IN ('$i_type')";
        }
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, b.e_type_name
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND b.i_type NOT IN ('07') $where_type
                /*AND f_stok = TRUE*/
                AND a.i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->i_departement'
                        AND id_company = '$this->id_company'
                        AND username = '$this->username'
                )
                AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                ORDER BY 5, 2, 3 ASC;"
        );
    }

    public function get_bagian_import($q = '')
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, b.e_type_name
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND f_stok = TRUE
                AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                ORDER BY 5, 2, 3 ASC;"
        );
    }

    public function data($search, $offset, $limit, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $itype, $id_supplier, $i_status, $laporan, $no_limit = true, $filter_packing = null, $filter_cutting = null)
    {
        $where = '';
        $like = '';
        $and = '';
        $or = '';
        $paginate = '';
        if (strlen($limit) > 0 && $no_limit == true) {
            $paginate = "LIMIT $limit OFFSET $offset";
        }

        if ($laporan == 'exp_om_detail') {
            $sql = <<<SQL
                SELECT * FROM (
                    SELECT c.e_customer_name, d.e_bagian_name AS e_bagian_pembuat, e.e_bagian_name AS e_bagian_penerima,
                        a.i_document, b.d_document, b.i_referensi_om, b.d_referensi_om, f.i_sj, f.d_sj, f.i_nota, f.d_nota,
                        bc.i_product_jasa, bc.e_product_jasa_name, be.e_color_name, s.e_size_name, bc.n_quantity, COALESCE (f.n_realisasi,0) AS n_realisasi,
                        0 AS n_retur, bc.n_quantity - COALESCE (f.n_realisasi,0) AS n_sisa,
                        CASE
                            WHEN bc.n_quantity::int > 0 THEN
                                round((COALESCE (f.n_realisasi,0) / bc.n_quantity)*100,2)
                            ELSE 0
                        END AS p_realisasi
                    FROM tm_penerimaan_order a
                    INNER JOIN tm_spj b ON (b.id = a.id_document_reff)
                    INNER JOIN tm_spj_item bc ON (bc.id_document = b.id)
                    INNER JOIN tr_customer c ON (c.id = b.id_customer)
                    INNER JOIN tr_bagian d ON (d.id = a.id_bagian_pembuat)
                    INNER JOIN tr_bagian e ON (e.id = a.id_bagian_penerima)
                    LEFT JOIN tr_product_base bd ON (bd.id = bc.id_product AND bc.e_table_name = 'tr_product_base')
                    LEFT JOIN tr_color be ON (be.i_color = bd.i_color AND bd.id_company = be.id_company)
                    LEFT JOIN tr_size s ON (s.id = bd.id_size)
                    LEFT JOIN (
                        SELECT id_document_reff, id_product, e_table_name, string_agg(i_sj, ', ' ORDER BY a.d_sj, a.i_sj) AS i_sj,
                            string_agg(d_sj::varchar, ', ' ORDER BY a.d_sj, a.i_sj) AS d_sj,
                            string_agg(i_nota, ', ' ORDER BY a.d_nota, a.i_nota) AS i_nota,
                            string_agg(d_nota::varchar, ', ' ORDER BY a.d_nota, a.i_nota) AS d_nota,
                            sum(n_quantity) AS n_realisasi
                        FROM (
                            SELECT DISTINCT a.id_document_reff, b.id_product, b.n_quantity, b.e_table_name, a.i_document AS i_sj, a.d_document AS d_sj, c.i_nota, c.d_nota
                            FROM tm_sj a
                            INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                            LEFT JOIN (
                            SELECT a.id_document_reff, b.i_document AS i_nota, b.d_document AS d_nota
                                FROM tm_nota_penjualan_item a
                                INNER JOIN tm_nota_penjualan b ON (b.id = a.id_document)
                                WHERE b.i_status = '6' AND b.id_company = $this->id_company
                                ORDER BY a.id_document_reff
                            ) c ON (c.id_document_reff = b.id)
                            WHERE a.i_status = '6' AND a.e_table_name = 'tm_spj' AND a.id_company = $this->id_company
                        ) a
                        GROUP BY 1,2,3
                        ORDER BY 1,2,3
                    ) f ON (f.id_document_reff = bc.id_document AND bc.id_product = f.id_product AND f.e_table_name = bc.e_table_name)
                    WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN e.i_bagian = e.i_bagian
                                ELSE e.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN e.i_type = e.i_type
                                ELSE e.i_type = '$itype'
                            END
                        AND d.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi_om ILIKE '%$search%'
                OR a.i_product_jasa ILIKE '%$search%' OR a.e_product_jasa_name ILIKE '%$search%'
                OR a.e_bagian_penerima ILIKE '%$search%' OR a.e_bagian_pembuat ILIKE '%$search%')
                ORDER BY d_document $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_transaction_sj_detail') {
            $sql = <<<SQL
                SELECT DISTINCT * FROM (
                    WITH product AS (
                        SELECT a.id AS id_product_jasa, a.i_product_base as i_product_jasa, a.e_product_basename as e_product_jasa_name, c.e_color_name, d.e_size_name, e.e_satuan_name, 'tr_product_base' as e_table_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        UNION
                        SELECT a.id AS id_product_jasa, a.i_material as i_product_jasa, a.e_material_name as e_product_jasa_name, '' as e_color_name, '' as e_size_name, b.e_satuan_name, 'tr_material' as e_table_name
                        FROM tr_material a
                        LEFT JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                    )
                    SELECT
                        c.e_bagian_name as bagian_name, c2.e_bagian_name as bagian_tujuan, a.i_document, a.d_document, ni.i_document as i_faktur, ni.d_document as d_faktur, d.i_referensi_om, e.e_customer_name, b.i_product_jasa, b.e_product_jasa_name, p.e_color_name, p.e_size_name, p.e_satuan_name, b.n_quantity, a.e_remark, b.e_remark as e_remark_item, to_char(coalesce (a.d_update, a.d_entry), 'YYYY-MM-DD HH24:MI') as d_entry
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian and c.id_company = a.id_company
                    INNER JOIN tr_bagian c2 ON c2.id = a.id_bagian_realisasi
                    INNER JOIN tm_spj d ON d.id = a.id_document_reff
                    INNER JOIN product p ON p.id_product_jasa = b.id_product and p.e_table_name = b.e_table_name
                    INNER JOIN tr_customer e ON e.id = a.id_customer
                    LEFT JOIN (
                        SELECT ni.id_document_reff, coalesce(n.i_document_new, n.i_document) as i_document, n.d_document
                        FROM tm_nota_penjualan_item ni
                        INNER JOIN tm_nota_penjualan n ON n.id = ni.id_document
                        WHERE n.i_status = '6' AND n.id_company = $this->id_company
                    ) ni ON ni.id_document_reff = b.id
                    WHERE a.e_table_name = 'tm_spj'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c2.i_bagian = c2.i_bagian
                                ELSE c2.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c2.i_type = c2.i_type
                                ELSE c2.i_type = '$itype'
                            END
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        /* AND CASE
                            WHEN $7 = 0
                                THEN d.id_type_makloon = d.id_type_makloon
                                ELSE d.id_type_makloon = $7
                            END */
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi_om ILIKE '%$search%' OR a.i_faktur ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_product_jasa ILIKE '%$search%' OR a.e_product_jasa_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%' OR a.bagian_name ILIKE '%$search%')
                ORDER BY d_document $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_transaction_stb_kirim_detail') {
            $sql = <<<SQL
                SELECT DISTINCT * FROM (
                    WITH product AS (
                        SELECT a.id AS id_product_jasa, a.i_product_base as i_product_jasa, a.e_product_basename as e_product_jasa_name, c.e_color_name, d.e_size_name, e.e_satuan_name, 'tr_product_base' as e_table_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        UNION
                        SELECT a.id AS id_product_jasa, a.i_material as i_product_jasa, a.e_material_name as e_product_jasa_name, '' as e_color_name, '' as e_size_name, b.e_satuan_name, 'tr_material' as e_table_name
                        FROM tr_material a
                        LEFT JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                    )
                    SELECT
                        c.e_bagian_name as bagian_name, c2.e_bagian_name as bagian_tujuan, a.i_document, a.d_document, d.i_referensi_om, b.i_product_jasa, b.e_product_jasa_name, p.e_color_name, p.e_size_name, s.e_satuan_name, b.n_quantity, a.e_remark, a.d_entry
                    FROM tm_stb_keluar_makloon_jasa a
                    INNER JOIN tm_stb_keluar_makloon_jasa_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian_pembuat
                    INNER JOIN tr_bagian c2 ON c2.id = a.id_bagian_penerima
                    INNER JOIN tm_spj d ON d.id_referensi_makloon = a.id_document_om
                    INNER JOIN product p ON p.id_product_jasa = b.id_product and p.e_table_name = b.e_table_name
                    LEFT JOIN tr_satuan s ON s.id = b.id_satuan
                    WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c.i_bagian = c.i_bagian
                                ELSE c.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c.i_type = c.i_type
                                ELSE c.i_type = '$itype'
                            END
                        AND c.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        /* AND CASE
                            WHEN $7 = 0
                                THEN d.id_type_makloon = d.id_type_makloon
                                ELSE d.id_type_makloon = $7
                            END */
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi_om ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.i_product_jasa ILIKE '%$search%' OR a.e_product_jasa_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%' OR a.bagian_name ILIKE '%$search%')
                ORDER BY d_document $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_transaction_stb_terima_detail') {
            $sql = <<<SQL
                SELECT DISTINCT * FROM (
                    WITH product AS (
                        SELECT a.id AS id_product_jasa, a.i_product_base as i_product_jasa, a.e_product_basename as e_product_jasa_name, c.e_color_name, d.e_size_name, e.e_satuan_name, 'tr_product_base' as e_table_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        UNION
                        SELECT a.id AS id_product_jasa, a.i_material as i_product_jasa, a.e_material_name as e_product_jasa_name, '' as e_color_name, '' as e_size_name, b.e_satuan_name, 'tr_material' as e_table_name
                        FROM tr_material a
                        LEFT JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                    )
                    SELECT
                        c.e_bagian_name as bagian_name, c2.e_bagian_name as bagian_tujuan, a.i_document, a.d_document, d.i_referensi_om, b.i_product_jasa, b.e_product_jasa_name, p.e_color_name, p.e_size_name, s.e_satuan_name, b.n_quantity, a.e_remark, a.d_entry
                    FROM tm_stb_masuk_makloon_jasa a
                    INNER JOIN tm_stb_masuk_makloon_jasa_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.id = a.id_bagian_pembuat
                    INNER JOIN tr_bagian c2 ON c2.id = a.id_bagian_pengirim
                    INNER JOIN tm_spj d ON d.id_referensi_makloon = a.id_document_om
                    INNER JOIN product p ON p.id_product_jasa = b.id_product and p.e_table_name = b.e_table_name
                    LEFT JOIN tr_satuan s ON s.id = b.id_satuan
                    WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c.i_bagian = c.i_bagian
                                ELSE c.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c.i_type = c.i_type
                                ELSE c.i_type = '$itype'
                            END
                        AND c.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        /* AND CASE
                            WHEN $7 = 0
                                THEN d.id_type_makloon = d.id_type_makloon
                                ELSE d.id_type_makloon = $7
                            END */
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi_om ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.i_product_jasa ILIKE '%$search%' OR a.e_product_jasa_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%' OR a.bagian_name ILIKE '%$search%')
                ORDER BY d_document $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_transaction_ganda_campuran') {
            $sql = <<<SQL
                SELECT DISTINCT * FROM (
                    WITH product AS (
                        SELECT a.id AS id_product_jasa, a.i_product_base as i_product_jasa, a.e_product_basename as e_product_jasa_name, c.e_color_name, d.e_size_name, e.e_satuan_name, 'tr_product_base' as e_table_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        LEFT JOIN tr_size d ON d.id = a.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                        UNION
                        SELECT a.id AS id_product_jasa, a.i_material as i_product_jasa, a.e_material_name as e_product_jasa_name, '' as e_color_name, '' as e_size_name, b.e_satuan_name, 'tr_material' as e_table_name
                        FROM tr_material a
                        LEFT JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                    )
                    SELECT 'Terima SPJ Kirim' as jenis_transaksi, 'Masuk' as in_out, c1.e_bagian_name as bagian_name, a.i_document, a.d_document, c.i_referensi_om, c.i_referensi_sj, '' as nama_supplier, a.e_remark, d.e_customer_name, c2.e_bagian_name as bagian_tujuan, b.i_product_jasa, b.e_product_jasa_name, p.e_color_name, p.e_size_name, b.e_remark as e_remark_item, b.n_quantity, p.e_satuan_name
                    FROM tm_penerimaan_order a
                    INNER JOIN tm_penerimaan_order_item b ON b.id_document = a.id
                    INNER JOIN tm_spj c on c.id = a.id_document_reff
                    INNER JOIN tr_customer d on d.id = c.id_customer
                    INNER JOIN tr_bagian c1 on c1.id = a.id_bagian_pembuat
                    INNER JOIN tr_bagian c2 on c2.id = a.id_bagian_penerima
                    INNER JOIN product p ON p.id_product_jasa = b.id_product and p.e_table_name = b.e_table_name
                    WHERE a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c1.i_bagian = c1.i_bagian
                                ELSE c1.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c1.i_type = c1.i_type
                                ELSE c1.i_type = '$itype'
                            END
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                    union
                    SELECT 'STB Keluar' as jenis_transaksi, 'Keluar' as in_out, c1.e_bagian_name as bagian_name, aa.i_document, aa.d_document, c.i_referensi_om, c.i_referensi_sj, '' as nama_supplier, aa.e_remark, d.e_customer_name, c2.e_bagian_name as bagian_tujuan, aab.i_product_jasa, aab.e_product_jasa_name, p.e_color_name, p.e_size_name, aab.e_remark as e_remark_item, aab.n_quantity, p.e_satuan_name
                    FROM tm_stb_keluar_makloon_jasa aa
                    inner join tm_stb_keluar_makloon_jasa_item aab on aab.id_document = aa.id
                    inner join tm_penerimaan_order a on a.id_document_om = aa.id_document_om
                    INNER JOIN tm_spj c on c.id = a.id_document_reff
                    INNER JOIN tr_customer d on d.id = c.id_customer
                    INNER JOIN tr_bagian c1 on c1.id = aa.id_bagian_pembuat
                    INNER JOIN tr_bagian c2 on c2.id = aa.id_bagian_penerima
                    INNER JOIN product p ON p.id_product_jasa = aab.id_product and p.e_table_name = aab.e_table_name
                    WHERE aa.d_document BETWEEN '$dfrom' AND '$dto'
                        AND aa.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND aa.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c1.i_bagian = c1.i_bagian
                                ELSE c1.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c1.i_type = c1.i_type
                                ELSE c1.i_type = '$itype'
                            END
                        AND c1.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                    union
                    SELECT 'STB Masuk' as jenis_transaksi, 'Masuk' as in_out, c2.e_bagian_name as bagian_name, aa.i_document, aa.d_document, c.i_referensi_om, c.i_referensi_sj, '' as nama_supplier, aa.e_remark, d.e_customer_name, c1.e_bagian_name as bagian_tujuan, aab.i_product_jasa, aab.e_product_jasa_name, p.e_color_name, p.e_size_name, aab.e_remark as e_remark_item, aab.n_quantity, p.e_satuan_name
                    FROM tm_stb_masuk_makloon_jasa aa
                    inner join tm_stb_masuk_makloon_jasa_item aab on aab.id_document = aa.id
                    inner join tm_stb_keluar_makloon_jasa aaa on aaa.id = aa.id_document_reff
                    inner join tm_penerimaan_order a on a.id_document_om = aa.id_document_om
                    INNER JOIN tm_spj c on c.id = a.id_document_reff
                    INNER JOIN tr_customer d on d.id = c.id_customer
                    INNER JOIN tr_bagian c1 on c1.id = aa.id_bagian_pembuat
                    INNER JOIN tr_bagian c2 on c2.id = aa.id_bagian_pengirim
                    INNER JOIN product p ON p.id_product_jasa = aab.id_product and p.e_table_name = aab.e_table_name
                    WHERE aa.d_document BETWEEN '$dfrom' AND '$dto'
                        AND aa.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND aa.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c1.i_bagian = c1.i_bagian
                                ELSE c1.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c1.i_type = c1.i_type
                                ELSE c1.i_type = '$itype'
                            END
                        AND c1.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                    union
                    SELECT 'SJ Keluar' as jenis_transaksi, 'Keluar' as in_out, c1.e_bagian_name as bagian_name, aa.i_document, aa.d_document, c.i_referensi_om, c.i_referensi_sj, dd.e_supplier_name as nama_supplier, aa.e_remark, d.e_customer_name, c2.e_bagian_name as bagian_tujuan, aab.i_product_jasa, aab.e_product_jasa_name, p.e_color_name, p.e_size_name, aab.e_remark as e_remark_item, aab.n_quantity, p.e_satuan_name
                    FROM tm_sj_keluar_makloon_jasa aa
                    inner join tm_sj_keluar_makloon_jasa_item aab on aab.id_document = aa.id
                    inner join tm_penerimaan_order a on a.id_document_om = aa.id_document_om
                    INNER JOIN tm_spj c on c.id = a.id_document_reff
                    INNER JOIN tr_customer d on d.id = c.id_customer
                    INNER JOIN tr_supplier dd on dd.id = aa.id_supplier
                    INNER JOIN tr_bagian c1 on c1.id = aa.id_bagian_pembuat
                    INNER JOIN tr_bagian c2 on c2.id = aa.id_bagian_realisasi
                    INNER JOIN product p ON p.id_product_jasa = aab.id_product and p.e_table_name = aab.e_table_name
                    WHERE aa.d_document BETWEEN '$dfrom' AND '$dto'
                        AND aa.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND aa.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c1.i_bagian = c1.i_bagian
                                ELSE c1.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c1.i_type = c1.i_type
                                ELSE c1.i_type = '$itype'
                            END
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                    union
                    SELECT 'SJ Masuk' as jenis_transaksi, 'Masuk' as in_out, c1.e_bagian_name as bagian_name, aa.i_document, aa.d_document, c.i_referensi_om, c.i_referensi_sj, dd.e_supplier_name as nama_supplier, aa.e_remark, d.e_customer_name, c1.e_bagian_name as bagian_tujuan, aab.i_product_jasa, aab.e_product_jasa_name, p.e_color_name, p.e_size_name, aab.e_remark as e_remark_item, aab.n_quantity, p.e_satuan_name
                    FROM tm_sj_masuk_makloon_jasa aa
                    inner join tm_sj_masuk_makloon_jasa_item aab on aab.id_document = aa.id
                    inner join tm_sj_keluar_makloon_jasa aaa on aaa.id = aa.id_document_reff
                    inner join tm_penerimaan_order a on a.id_document_om = aa.id_document_om
                    INNER JOIN tm_spj c on c.id = a.id_document_reff
                    INNER JOIN tr_customer d on d.id = c.id_customer
                    INNER JOIN tr_supplier dd on dd.id = aa.id_supplier
                    INNER JOIN tr_bagian c1 on c1.id = aa.id_bagian_pembuat
                    INNER JOIN tr_bagian c2 on c2.id = aa.id_bagian_pengirim
                    INNER JOIN product p ON p.id_product_jasa = aab.id_product and p.e_table_name = aab.e_table_name
                    WHERE aa.d_document BETWEEN '$dfrom' AND '$dto'
                        AND aa.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND aa.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c1.i_bagian = c1.i_bagian
                                ELSE c1.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c1.i_type = c1.i_type
                                ELSE c1.i_type = '$itype'
                            END
                        AND c1.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                    union
                    SELECT
                        'SJ Kirim (Hasil Jasa)' as jenis_transaksi, 'Keluar' as in_out, c.e_bagian_name as bagian_name, a.i_document, a.d_document, d.i_referensi_om, d.i_referensi_sj, '' as nama_supplier, a.e_remark, e.e_customer_name, c2.e_bagian_name as bagian_tujuan, b.i_product_jasa, b.e_product_jasa_name, p.e_color_name, p.e_size_name, b.e_remark as e_remark_item, b.n_quantity, p.e_satuan_name
                    FROM tm_sj a
                    INNER JOIN tm_sj_item b ON b.id_document = a.id
                    INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian and c.id_company = a.id_company
                    INNER JOIN tr_bagian c2 ON c2.id = a.id_bagian_realisasi
                    INNER JOIN tm_spj d ON d.id = a.id_document_reff
                    INNER JOIN product p ON p.id_product_jasa = b.id_product and p.e_table_name = b.e_table_name
                    INNER JOIN tr_customer e ON e.id = a.id_customer
                    WHERE a.e_table_name = 'tm_spj'
                        AND a.d_document BETWEEN '$dfrom' AND '$dto'
                        AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        AND a.id_company = $this->id_company
                        AND CASE
                            WHEN '$ibagian' = '00'
                                THEN c.i_bagian = c.i_bagian
                                ELSE c.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN c.i_type = c.i_type
                                ELSE c.i_type = '$itype'
                            END
                        AND c2.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        /* AND CASE
                            WHEN $7 = 0
                                THEN d.id_type_makloon = d.id_type_makloon
                                ELSE d.id_type_makloon = $7
                            END */
                ) a
                WHERE (a.i_document ILIKE '%$search%' OR a.i_referensi_om ILIKE '%$search%'
                OR a.e_remark ILIKE '%$search%' OR a.e_remark_item ILIKE '%$search%'
                OR a.i_product_jasa ILIKE '%$search%' OR a.e_product_jasa_name ILIKE '%$search%'
                OR a.bagian_tujuan ILIKE '%$search%' OR a.bagian_name ILIKE '%$search%')
                ORDER BY d_document $paginate
            SQL;
            return $this->db->query($sql);
        } else if ($laporan == 'exp_omset_pergudang') {
            /* $sql = <<<SQL
                SELECT * FROM (
                    SELECT e_bagian_name, sum(n_qty_sj) AS n_qty_sj, sum(n_qty_nota) AS n_qty_nota, sum(v_dpp_sj) AS v_dpp_sj, sum(v_dpp_nota) AS v_dpp_nota, sum(v_netto_sj) AS v_netto_sj, sum(v_netto_nota) AS v_netto_nota
                    FROM (
                        SELECT a.id, ab.e_bagian_name, a.v_dpp AS v_dpp_sj, COALESCE(v_dpp_nota,0) AS v_dpp_nota, a.v_bersih AS v_netto_sj, COALESCE (v_netto_nota,0) AS v_netto_nota, sum(b.n_quantity) AS n_qty_sj, sum(COALESCE (n_qty_nota,0)) AS n_qty_nota
                        FROM tm_sj a
                        INNER JOIN tr_bagian ab ON (ab.id = a.id_bagian_realisasi)
                        INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                        LEFT JOIN (
                            SELECT b.id_document_reff, a.v_dpp AS v_dpp_nota, a.v_bersih AS v_netto_nota, b.n_quantity AS n_qty_nota
                            FROM tm_nota_penjualan a
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                            WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.f_jasa = TRUE
                            AND b.n_quantity > 0
                            ORDER BY 1
                        ) c ON (c.id_document_reff = b.id)
                        WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.f_jasa = TRUE AND a.e_table_name = 'tm_spj'
                        AND b.n_quantity > 0 AND CASE
                            WHEN '$ibagian' = '00'
                                THEN ab.i_bagian = ab.i_bagian
                                ELSE ab.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN ab.i_type = ab.i_type
                                ELSE ab.i_type = '$itype'
                            END
                        AND ab.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        GROUP BY 1,2,3,4,5,6
                    ) s
                    GROUP BY 1
                    ORDER BY 1
                ) a
                WHERE (a.e_bagian_name ILIKE '%$search%')
                ORDER BY a.e_bagian_name $paginate
            SQL; */

            $sql = <<<SQL
                WITH bagian_scope AS (
                    SELECT i_bagian
                    FROM tr_departement_cover
                    WHERE i_departement = '$this->i_departement'
                    AND id_company = '$this->id_company'
                    AND username = '$this->username'
                ), sj_item AS (
                    SELECT a.id_document, sum(a.n_quantity) AS n_quantity
                    FROM tm_sj_item a
                    INNER JOIN tm_sj b ON b.id = a.id_document
                    INNER JOIN tr_bagian ab ON ab.id = b.id_bagian_realisasi
                    WHERE a.id_company = '$this->id_company'
                    AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    AND b.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND b.f_jasa = TRUE
                    AND b.e_table_name = 'tm_spj'
                    AND a.n_quantity > 0
                    AND ab.i_bagian IN (SELECT i_bagian FROM bagian_scope)
                    GROUP BY a.id_document
                )
                SELECT
                    ab.e_bagian_name,
                    sum(a.v_dpp)                                     AS v_dpp_sj,
                    sum(a.v_dpp) FILTER (WHERE a.f_nota_created)      AS v_dpp_nota,
                    sum(a.v_bersih)                                   AS v_netto_sj,
                    sum(a.v_bersih) FILTER (WHERE a.f_nota_created)   AS v_netto_nota,
                    sum(b.n_quantity)                                 AS n_qty_sj,
                    sum(b.n_quantity) FILTER (WHERE a.f_nota_created) AS n_qty_nota
                FROM tm_sj a
                INNER JOIN tr_bagian ab ON ab.id = a.id_bagian_realisasi
                INNER JOIN sj_item b   ON b.id_document = a.id
                WHERE a.id_company = '$this->id_company'
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                AND a.f_jasa = TRUE
                AND a.e_table_name = 'tm_spj'
                AND b.n_quantity > 0
                AND ab.i_bagian IN (SELECT i_bagian FROM bagian_scope)
                AND ab.e_bagian_name ILIKE '%$search%'
                AND CASE
                    WHEN '$ibagian' = '00'
                        THEN ab.i_bagian = ab.i_bagian
                        ELSE ab.i_bagian = '$ibagian'
                    END
                AND CASE
                    WHEN '$itype' = '00'
                        THEN ab.i_type = ab.i_type
                        ELSE ab.i_type = '$itype'
                    END
                GROUP BY ab.e_bagian_name
                ORDER BY ab.e_bagian_name $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_omset_perpelanggan') {
            /* $sql = <<<SQL
                SELECT * FROM (
                    SELECT e_customer_name, sum(n_qty_spj) AS n_qty_spj, sum(n_qty_sj) AS n_qty_sj, sum(n_qty_nota) AS n_qty_nota, sum(v_dpp_spj) AS v_dpp_spj, sum(v_dpp_sj) AS v_dpp_sj, sum(v_dpp_nett) AS v_dpp_nett, sum(v_netto_spj) AS v_netto_spj, sum(v_netto_sj) AS v_netto_sj, sum(v_netto_nota) AS v_netto_nota
                    FROM (
                        SELECT ab.e_customer_name, sum(b.n_quantity) AS n_qty_spj, 0 AS n_qty_sj, 0 AS n_qty_nota, a.v_dpp AS v_dpp_spj, 0 AS v_dpp_sj, 0 AS v_dpp_nett, a.v_netto AS v_netto_spj, 0 AS v_netto_sj, 0 AS v_netto_nota
                        FROM tm_spj a
                        INNER JOIN tr_customer ab ON (ab.id = a.id_customer)
                        INNER JOIN tm_spj_item b ON (b.id_document = a.id)
                        WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                        GROUP BY 1, a.v_dpp, a.v_netto
                    UNION ALL
                        SELECT e_customer_name, 0 AS n_qty_spj, sum(n_qty_sj) AS n_qty_sj, sum(n_qty_nota) AS n_qty_nota, 0 AS v_dpp_spj, sum(v_dpp_sj) AS v_dpp_sj, sum(case when rn = 1 then v_dpp_nota else 0 end) AS v_dpp_nota, 0 AS v_netto_spj, sum(v_netto_sj) AS v_netto_sj, sum(case when rn = 1 then v_netto_nota else 0 end) AS v_netto_nota
                        FROM (
                            SELECT a.id, c.id AS id_nota, a.e_customer_name, a.v_dpp AS v_dpp_sj, COALESCE(v_dpp_nota,0) AS v_dpp_nota, a.v_bersih AS v_netto_sj, COALESCE (v_netto_nota,0) AS v_netto_nota, sum(b.n_quantity) AS n_qty_sj, sum(COALESCE (n_qty_nota,0)) AS n_qty_nota, row_number() over (partition by c.id order by c.id) as rn
                            FROM tm_sj a
                            INNER JOIN tr_bagian ab ON (ab.id = a.id_bagian_realisasi)
                            INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                            LEFT JOIN (
                                SELECT a.id, b.id_document_reff, a.v_dpp AS v_dpp_nota, a.v_bersih AS v_netto_nota, b.n_quantity AS n_qty_nota
                                FROM tm_nota_penjualan a
                                INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                                WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.f_jasa = TRUE
                                AND b.n_quantity > 0
                                ORDER BY 1
                            ) c ON (c.id_document_reff = b.id)
                            WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.f_jasa = TRUE AND a.e_table_name = 'tm_spj'
                            AND b.n_quantity > 0 AND CASE
                                WHEN '$ibagian' = '00'
                                    THEN ab.i_bagian = ab.i_bagian
                                    ELSE ab.i_bagian = '$ibagian'
                                END
                            AND CASE
                                WHEN '$itype' = '00'
                                    THEN ab.i_type = ab.i_type
                                    ELSE ab.i_type = '$itype'
                                END
                            AND ab.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                            )
                            GROUP BY 1,2,3,4,5,6,7
                        ) s
                        GROUP BY 1
                        ORDER BY 1
                    ) x
                    GROUP BY 1
                    ORDER BY 1
                ) a
                WHERE (a.e_customer_name ILIKE '%$search%')
                ORDER BY a.e_customer_name $paginate
            SQL; */
            // var_dump($sql);

            $sql = <<<SQL
                WITH bagian_scope AS (
                    SELECT i_bagian
                    FROM tr_departement_cover
                    WHERE i_departement = '$this->i_departement'
                    AND id_company = '$this->id_company'
                    AND username = '$this->username'
                ), sj_item AS (
                    SELECT a.id_document, sum(a.n_quantity) AS n_quantity
                    FROM tm_sj_item a
                    INNER JOIN tm_sj b ON b.id = a.id_document
                    INNER JOIN tr_bagian ab ON ab.id = b.id_bagian_realisasi
                    WHERE a.id_company = '$this->id_company'
                    AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    AND b.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND b.f_jasa = TRUE
                    AND b.e_table_name = 'tm_spj'
                    AND a.n_quantity > 0
                    AND ab.i_bagian IN (SELECT i_bagian FROM bagian_scope)
                    GROUP BY a.id_document
                )
                SELECT e_customer_name, sum(n_qty_spj) AS n_qty_spj, sum(n_qty_sj) AS n_qty_sj, sum(n_qty_nota) AS n_qty_nota, sum(v_dpp_spj) AS v_dpp_spj, sum(v_dpp_sj) AS v_dpp_sj, sum(v_dpp_nota) AS v_dpp_nett, sum(v_netto_spj) AS v_netto_spj, sum(v_netto_sj) AS v_netto_sj, sum(v_netto_nota) AS v_netto_nota
                FROM (
                    SELECT ab.e_customer_name, sum(b.n_quantity) AS n_qty_spj, 0 AS n_qty_sj, 0 AS n_qty_nota, a.v_dpp AS v_dpp_spj, 0 AS v_dpp_sj, 0 AS v_dpp_nota, a.v_netto AS v_netto_spj, 0 AS v_netto_sj, 0 AS v_netto_nota
                    FROM tm_spj a
                    INNER JOIN tr_customer ab ON (ab.id = a.id_customer)
                    INNER JOIN tm_spj_item b ON (b.id_document = a.id)
                    WHERE a.id_company = 25 AND a.d_document BETWEEN '2026-07-01' AND '2026-07-30'
                    AND a.i_status::TEXT = '6'
                    GROUP BY 1, a.v_dpp, a.v_netto
                    UNION ALL
                    SELECT
                        a.e_customer_name,
                        0 AS n_qty_spj,
                        sum(b.n_quantity)                                 AS n_qty_sj,
                        sum(b.n_quantity) FILTER (WHERE a.f_nota_created) AS n_qty_nota,
                        0 AS v_dpp_spj,
                        sum(a.v_dpp)                                     AS v_dpp_sj,
                        sum(a.v_dpp) FILTER (WHERE a.f_nota_created)      AS v_dpp_nota,
                        0 AS v_netto_spj,
                        sum(a.v_bersih)                                   AS v_netto_sj,
                        sum(a.v_bersih) FILTER (WHERE a.f_nota_created)   AS v_netto_nota
                    FROM tm_sj a
                    INNER JOIN tr_bagian ab ON ab.id = a.id_bagian_realisasi
                    INNER JOIN sj_item b   ON b.id_document = a.id
                    WHERE a.id_company = '$this->id_company'
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND a.f_jasa = TRUE
                    AND a.e_table_name = 'tm_spj'
                    AND b.n_quantity > 0
                    AND ab.i_bagian IN (SELECT i_bagian FROM bagian_scope)
                    AND CASE
                        WHEN '$ibagian' = '00'
                            THEN ab.i_bagian = ab.i_bagian
                            ELSE ab.i_bagian = '$ibagian'
                        END
                    AND CASE
                        WHEN '$itype' = '00'
                            THEN ab.i_type = ab.i_type
                            ELSE ab.i_type = '$itype'
                        END
                    GROUP BY 1
                    ORDER BY 1
                ) a
                WHERE (a.e_customer_name ILIKE '%$search%')
                GROUP BY 1
                ORDER BY 1 $paginate
            SQL;
            return $this->db->query($sql);
        } else if ($laporan == 'exp_omset_pergudang_perpelanggan') {
            /* $sql = <<<SQL
                SELECT * FROM (
                    SELECT e_bagian_name, e_customer_name, sum(n_qty_sj) AS n_qty_sj, sum(n_qty_nota) AS n_qty_nota, sum(v_dpp_sj) AS v_dpp_sj, sum(v_dpp_nota) AS v_dpp_nota, sum(v_netto_sj) AS v_netto_sj, sum(v_netto_nota) AS v_netto_nota
                    FROM (
                        SELECT a.id, ab.e_bagian_name, a.e_customer_name, a.v_dpp AS v_dpp_sj, COALESCE(v_dpp_nota,0) AS v_dpp_nota, a.v_bersih AS v_netto_sj, COALESCE (v_netto_nota,0) AS v_netto_nota, sum(b.n_quantity) AS n_qty_sj, sum(COALESCE (n_qty_nota,0)) AS n_qty_nota
                        FROM tm_sj a
                        INNER JOIN tr_bagian ab ON (ab.id = a.id_bagian_realisasi)
                        INNER JOIN tm_sj_item b ON (b.id_document = a.id)
                        LEFT JOIN (
                            SELECT b.id_document_reff, a.v_dpp AS v_dpp_nota, a.v_bersih AS v_netto_nota, b.n_quantity AS n_qty_nota
                            FROM tm_nota_penjualan a
                            INNER JOIN tm_nota_penjualan_item b ON (b.id_document = a.id)
                            WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.f_jasa = TRUE
                            AND b.n_quantity > 0
                            ORDER BY 1
                        ) c ON (c.id_document_reff = b.id)
                        WHERE a.id_company = $this->id_company AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status::TEXT = ANY (string_to_array('$i_status', ',')) AND a.f_jasa = TRUE AND a.e_table_name = 'tm_spj'
                        AND b.n_quantity > 0 AND CASE
                            WHEN '$ibagian' = '00'
                                THEN ab.i_bagian = ab.i_bagian
                                ELSE ab.i_bagian = '$ibagian'
                            END
                        AND CASE
                            WHEN '$itype' = '00'
                                THEN ab.i_type = ab.i_type
                                ELSE ab.i_type = '$itype'
                            END
                        AND ab.i_bagian IN (
                                            SELECT i_bagian
                                            FROM tr_departement_cover
                                            WHERE i_departement = '$this->i_departement'
                                                AND a.id_company = '$this->id_company'
                                                AND username = '$this->username'
                        )
                        GROUP BY 1,2,3,4,5,6,7
                    ) s
                    GROUP BY 1,2
                    ORDER BY 1,2
                ) a
                WHERE (a.e_bagian_name ILIKE '%$search%' OR a.e_customer_name ILIKE '%$search%')
                ORDER BY a.e_bagian_name, a.e_customer_name $paginate
            SQL; */

            $sql = <<<SQL
                WITH bagian_scope AS (
                    SELECT i_bagian
                    FROM tr_departement_cover
                    WHERE i_departement = '$this->i_departement'
                    AND id_company = '$this->id_company'
                    AND username = '$this->username'
                ), sj_item AS (
                    SELECT a.id_document, sum(a.n_quantity) AS n_quantity
                    FROM tm_sj_item a
                    INNER JOIN tm_sj b ON b.id = a.id_document
                    INNER JOIN tr_bagian ab ON ab.id = b.id_bagian_realisasi
                    WHERE a.id_company = '$this->id_company'
                    AND b.d_document BETWEEN '$dfrom' AND '$dto'
                    AND b.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                    AND b.f_jasa = TRUE
                    AND b.e_table_name = 'tm_spj'
                    AND a.n_quantity > 0
                    AND ab.i_bagian IN (SELECT i_bagian FROM bagian_scope)
                    GROUP BY a.id_document
                )
                SELECT
                    ab.e_bagian_name,
                    a.e_customer_name,
                    sum(a.v_dpp)                                     AS v_dpp_sj,
                    sum(a.v_dpp) FILTER (WHERE a.f_nota_created)      AS v_dpp_nota,
                    sum(a.v_bersih)                                   AS v_netto_sj,
                    sum(a.v_bersih) FILTER (WHERE a.f_nota_created)   AS v_netto_nota,
                    sum(b.n_quantity)                                 AS n_qty_sj,
                    sum(b.n_quantity) FILTER (WHERE a.f_nota_created) AS n_qty_nota
                FROM tm_sj a
                INNER JOIN tr_bagian ab ON ab.id = a.id_bagian_realisasi
                INNER JOIN sj_item b   ON b.id_document = a.id
                WHERE a.id_company = '$this->id_company'
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status::TEXT = ANY (string_to_array('$i_status', ','))
                AND a.f_jasa = TRUE
                AND a.e_table_name = 'tm_spj'
                AND b.n_quantity > 0
                AND ab.i_bagian IN (SELECT i_bagian FROM bagian_scope)
                AND (ab.e_bagian_name ILIKE '%$search%' OR a.e_customer_name ILIKE '%$search%')
                AND CASE
                    WHEN '$ibagian' = '00'
                        THEN ab.i_bagian = ab.i_bagian
                        ELSE ab.i_bagian = '$ibagian'
                    END
                AND CASE
                    WHEN '$itype' = '00'
                        THEN ab.i_type = ab.i_type
                        ELSE ab.i_type = '$itype'
                    END
                GROUP BY ab.e_bagian_name, a.e_customer_name
                ORDER BY ab.e_bagian_name, a.e_customer_name $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_mutasi_makloon') {
            $sql = <<<SQL
                SELECT * FROM (
                    SELECT a.id_supplier, ac.i_supplier, ac.e_supplier_name, ad.name as e_company_name, concat(coalesce(b.i_product_base, d.i_material), ab.i_kode_jasa) as i_product_jasa, concat(upper(ab.e_nama_jasa), ' ', coalesce(b.e_product_basename, d.e_material_name)) as e_product_jasa_name, c.e_color_name, s.e_size_name, n_saldo_awal, n_masuk_1, n_masuk_total, n_keluar_1, n_keluar_total, n_saldo_akhir, n_so as n_stockopname, (n_saldo_akhir - n_so) as n_selisih, a.id_product, a.e_table_name
                    FROM produksi.f_mutasi_jasa_makloon($this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', $id_supplier, '$i_status') a
                    INNER JOIN tr_type_makloon_base ab on ab.id = a.id_type_makloon_base
                    INNER JOIN tr_supplier ac ON ac.id = a.id_supplier
                    INNER JOIN public.company ad on ad.id = a.id_company
                    LEFT JOIN tr_product_base b on b.id = a.id_product and 'tr_product_base' = a.e_table_name
                    LEFT JOIN tr_color c ON (c.i_color = b.i_color AND c.id_company = b.id_company)
                    LEFT JOIN tr_size s ON (s.id = b.id_size)
                    LEFT JOIN tr_material d on d.id = a.id_product and 'tr_material' = a.e_table_name
                ) a
                WHERE (a.e_supplier_name ILIKE '%$search%' OR a.e_company_name ILIKE '%$search%' OR a.i_product_jasa ILIKE '%$search%' OR a.e_product_jasa_name ILIKE '%$search%' OR a.e_color_name ILIKE '%$search%' OR a.e_size_name ILIKE '%$search%')
                ORDER BY a.e_supplier_name, a.e_company_name $paginate
            SQL;

            return $this->db->query($sql);
        } else if ($laporan == 'exp_mutasi_internal') {
            $id_bagian = 0;
            if ($ibagian != null && $ibagian != '' && $ibagian != '00') {
                /** ambil ID Bagian */
                $query = $this->get_id_bagian_from_ibagian($ibagian);
                $id_bagian = @$query->row()->id ?? 0;
            }
            $sql = <<<SQL
                WITH CTE AS (
                    SELECT
                        b.i_bagian, b.e_bagian_name, e.name AS e_company_name,
                        CONCAT(COALESCE(c.i_product_base, d.i_material), f.i_kode_jasa) AS i_product_jasa,
                        CONCAT(UPPER(f.e_nama_jasa), ' ', COALESCE(c.e_product_basename, d.e_material_name)) AS e_product_jasa_name,
                        COALESCE(g.e_color_name, 'TIDAK ADA') AS e_color_name,
                        COALESCE(h.e_size_name, 'TIDAK ADA') AS e_size_name,
                        a.*, a.n_so AS n_stockopname
                    FROM produksi.f_mutasi_jasa_cabang($this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', $id_bagian, '$i_status') a
                    INNER JOIN tr_bagian b ON b.id = a.id_bagian
                    LEFT JOIN tr_product_base c ON c.id = a.id_product AND a.e_table_name = 'tr_product_base'
                    LEFT JOIN tr_material d ON d.id = a.id_product AND a.e_table_name = 'tr_material'
                    LEFT JOIN public.company e ON e.id = coalesce(c.id_company, d.id_company)
                    LEFT JOIN tr_type_makloon_base f ON f.id = a.id_type_makloon_base
                    LEFT JOIN tr_color g ON g.i_color = c.i_color AND g.id_company = c.id_company
                    LEFT JOIN tr_size h ON h.id = c.id_size
                )
                SELECT *
                FROM CTE
                WHERE (e_bagian_name ILIKE '%$search%' OR e_company_name ILIKE '%$search%' OR i_product_jasa ILIKE '%$search%' OR e_product_jasa_name ILIKE '%$search%' OR e_color_name ILIKE '%$search%' OR e_size_name ILIKE '%$search%')
                ORDER BY e_bagian_name, e_company_name, i_product_jasa, e_product_jasa_name, e_color_name $paginate
            SQL;

            return $this->db->query($sql);
        }
    }

    public function get_detail($id_product, $e_table_name, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan)
    {
        $sql = <<<SQL
            SELECT *
            FROM produksi.f_mutasi_jasa_makloon_kartu($this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', $id_supplier, '$i_status', 0, $id_product, '$e_table_name');
        SQL;
        return $this->db->query($sql);
    }

    public function get_detail_mutasi_internal($id_product, $e_table_name, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $i_bagian, $i_type, $id_supplier, $i_status, $laporan)
    {
        $id_bagian = 0;
        if ($i_bagian != null && $i_bagian != '' && $i_bagian != '00') {
            /** ambil ID Bagian */
            $query = $this->get_id_bagian_from_ibagian($i_bagian);
            $id_bagian = @$query->row()->id ?? 0;
        }

        $sql = <<<SQL
            SELECT *
            FROM produksi.f_mutasi_jasa_cabang_kartu($this->id_company, '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', $id_bagian, '$i_status', $i_type, $id_product, '$e_table_name');
        SQL;

        return $this->db->query($sql);
    }

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_list_product($id_company)
    {
        $sql = <<<SQL
            SELECT a.id AS id_product_base, b.id AS id_product_wip, a.i_product_base, a.e_product_basename, c.e_color_name, d.i_size, d.e_remark as e_size_remark
            FROM tr_product_base a
            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
            INNER JOIN tr_size d ON d.id = a.id_size
            WHERE a.id_company = $id_company
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_product_pengesetan($id_company)
    {
        $sql = <<<SQL
			SELECT
				b.id AS id_product_wip, a.id AS id_product_base,
				a.i_product_base, a.e_product_basename,
				c.e_color_name, d.e_size_name, trim(e.bagian) AS bagian,
				e.id AS id_panel_item,
				f.i_material
			FROM tr_product_base a
			INNER JOIN tr_product_wip b ON b.id_product_base = a.id
			INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
			INNER JOIN tr_size d ON d.id = a.id_size
			INNER JOIN tm_panel_item e ON e.id_product_wip = b.id
			INNER JOIN tr_material f on f.id = e.id_material
			WHERE a.id_company = $id_company AND e.f_status = TRUE
			ORDER BY i_product_base ASC, e_color_name ASC, e_size_name ASC, bagian ASC
		SQL;

        return $this->db->query($sql);
    }

    public function get_list_material($id_company, $i_bagian)
    {
        /** get i_kode_group_barang */
        $sql = <<<SQL
			SELECT b.i_kode_group_barang
			FROM tr_bagian a
			INNER JOIN tr_type b ON b.i_type = a.i_type
			WHERE i_bagian = '$i_bagian'
			AND id_company = $id_company
		SQL;
        $query = $this->db->query($sql);
        $i_kode_group_barang = $query->row()->i_kode_group_barang;

        $where_and = '';
        if ($i_kode_group_barang != null) {
            $where_and = "AND i_kode_group_barang = $i_kode_group_barang";
        }

        $sql = <<<SQL
			SELECT a.id, a.i_material, a.e_material_name
			FROM tr_material a
			WHERE a.id_company = $id_company $where_and
		SQL;

        return $this->db->query($sql);
    }

    public function get_row_bagian($id_company, $i_bagian, $return = null)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id_company = $id_company AND i_bagian = '$i_bagian'";
        $query = $this->db->query($sql);
        if ($return != null) {
            return $query->row()->$return ?? null;
        }

        return $query->row();
    }

    public function get_list_bagian_unit_jahit()
    {
        if ($this->list_bagian_unit_jahit != null) {
            return $this->list_bagian_unit_jahit;
        }

        $list_bagian_unit_jahit = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '10' AND f_status = 't' GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian_unit_jahit[] = $row->i_bagian;
        }
        /** custom bagian, all unit jahit */
        $list_bagian_unit_jahit[] = 'UJ000';

        $this->list_bagian_unit_jahit = $list_bagian_unit_jahit;

        return $this->list_bagian_unit_jahit;
    }

    public function get_list_bagian_unit_packing()
    {
        if ($this->list_bagian_unit_packing != null) {
            return $this->list_bagian_unit_packing;
        }

        $list_bagian_unit_packing = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '12' AND f_status = 't' GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian_unit_packing[] = $row->i_bagian;
        }
        /** custom bagian, all unit packing */
        $list_bagian_unit_packing[] = 'PACK00';

        $this->list_bagian_unit_packing = $list_bagian_unit_packing;

        return $this->list_bagian_unit_packing;
    }

    public function get_list_bagian_unit_cutting()
    {
        if ($this->list_bagian_unit_cutting != null) {
            return $this->list_bagian_unit_cutting;
        }

        $list_bagian_unit_cutting = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '07' AND f_status = 't' GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian_unit_cutting[] = $row->i_bagian;
        }
        /** custom bagian, all unit cutting */
        $list_bagian_unit_cutting[] = 'CUT00';

        $this->list_bagian_unit_cutting = $list_bagian_unit_cutting;

        return $this->list_bagian_unit_cutting;
    }

    public function get_list_bagian_unit_pengesetan()
    {
        if ($this->list_bagian_unit_pengesetan != null) {
            return $this->list_bagian_unit_pengesetan;
        }

        $list_bagian = [];

        $sql = "SELECT i_bagian FROM tr_bagian WHERE i_type = '08' AND f_status = 't' GROUP BY 1";
        $query = $this->db->query($sql);
        foreach ($query->result() as $row) {
            $list_bagian[] = $row->i_bagian;
        }

        $this->list_bagian_unit_pengesetan = $list_bagian;

        return $this->list_bagian_unit_pengesetan;
    }

    public function get_text_bagian($i_bagian, $id_company = null)
    {
        $text = '';

        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT * FROM tr_bagian WHERE i_bagian='$i_bagian' AND id_company = $id_company";
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $result = $query->row();
            $text = $result->e_bagian_name;
        }

        return $text;
    }

    public function get_lokasi($ibagian)
    {
        $sql = <<<SQL
            SELECT a.*, b.e_lokasi_name
            FROM tr_bagian a
            INNER JOIN tr_lokasi b ON b.i_lokasi = a.i_lokasi AND b.id_company = a.id_company
            WHERE a.i_bagian = '$ibagian'
        SQL;

        return $this->db->query($sql);
    }

    public function get_material($id_material)
    {
        $sql = "SELECT a.*, b.e_satuan_name FROM tr_material a
                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                WHERE a.id = $id_material";
        return $this->db->query($sql);
    }

    public function get_product($id_product_base = null, $id_product_wip = null)
    {
        $where_and = "AND b.id_product_base = $id_product_base";
        if ($id_product_wip != null) {
            $where_and = "AND b.id = $id_product_wip";
        }

        $sql = "SELECT a.i_product_base, a.e_product_basename,
                        b.i_product_wip, b.e_product_wipname,
                        c.e_color_name, d.e_size_name, e.e_satuan_name
                FROM tr_product_base a
                LEFT JOIN tr_product_wip b ON b.id_product_base = a.id
                LEFT JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                LEFT JOIN tr_size d ON d.id = a.id_size
                LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
                WHERE a.f_status = 't' $where_and";

        return $this->db->query($sql);
    }

    public function get_panel_item($id_panel_item = null, $id_product_wip = null)
    {
        if ($id_product_wip != null) {
            $sql = "SELECT
                    b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name,
                    a.*
                FROM tm_panel_item a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
                WHERE a.id_product_wip = $id_product_wip";
            return $this->db->query($sql);
        }

        $sql = "SELECT
                    b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name,
                    a.*
                FROM tm_panel_item a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
                WHERE a.id = $id_panel_item";
        return $this->db->query($sql);
    }

    public function get_list_i_bagian($i_type = null, $asArray = true)
    {
        if ($i_type == null) {
            $i_type = $this->CUTTING;
        }

        $sql = "SELECT DISTINCT i_bagian FROM tr_bagian WHERE f_status = 't' AND i_type = '$i_type'";
        $query = $this->db->query($sql);

        if ($asArray) {
            if ($query->num_rows() >= 1) {
                $array = [];
                foreach ($query->result() as $row) {
                    $array[] = $row->i_bagian;
                }

                return $array;
            }

            return [];
        } else {
            return $query;
        }
    }


    private function get_id_bagian_from_ibagian($ibagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->id_company;
        }

        $sql = "SELECT id FROM tr_bagian WHERE i_bagian='$ibagian' AND id_company=$id_company";
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
