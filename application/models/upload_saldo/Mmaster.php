<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{

    public $FINISHING = '23';
    // public $PENGESETAN = '08';
    public $PENGADAAN = '09';
    // public $JAHIT = '10';
    // public $PACKING = '12';
    // public $CUTTING = '07';

    public $list_bagian_unit_jahit;
    public $list_bagian_unit_packing;
    public $list_bagian_unit_cutting;
    public $list_bagian_unit_pengesetan;
    public $GUDANG_BAHAN_BAKU = '01';
    public $GUDANG_ACC_JAHIT = '02';
    public $GUDANG_ACC_PACKING = '03';
    public $GUDANG_JADI = '04';
    public $GUDANG_SPAREPART = '19';
    public $GUDANG_PERLENGKAPAN = '35';
    public $GUDANG_BENANG = '27';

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

    public function get_detail_bagian($i_bagian, $column_name = '')
    {
        $select = "*";

        if ($column_name == 'i_kode_group_barang') {
            $select = "COALESCE (b.i_kode_group_barang, '') i_kode_group_barang";
        }

        if ($column_name == 'i_type') {
            $select = "a.i_type";
        }

        if ($column_name == 'e_bagian_name') {
            $select = "a.e_bagian_name";
        }

        $sql = <<<SQL
                SELECT $select
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE id_company = $this->id_company AND i_bagian = '$i_bagian'
        SQL;

        if ($select != '*') {
            return $this->db->query($sql)->row()->$column_name ?? '';
        }

        return $this->db->query($sql)->row();
    }

    public function get_detail_type($i_type)
    {
        $sql = <<<SQL
                SELECT i_type, e_type_name
                FROM tr_type
                WHERE i_type = '$i_type'
            SQL;
        return $this->db->query($sql)->row();
    }

    public function get_bagian_gudang($q="")
    {
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, e_type_name
            FROM tr_bagian a
            LEFT JOIN tr_type b ON b.i_type = a.i_type
            WHERE id_company = '$this->id_company' AND a.f_status = TRUE
            AND a.i_type IN ('$this->GUDANG_BAHAN_BAKU', '$this->GUDANG_ACC_JAHIT', '$this->GUDANG_ACC_PACKING', '$this->GUDANG_JADI', '$this->GUDANG_SPAREPART', '$this->GUDANG_PERLENGKAPAN', '$this->GUDANG_BENANG', '$this->PENGADAAN', '$this->FINISHING')
            AND i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '$this->i_departement'
                    AND username = '$this->username'
                    AND id_company = $this->id_company
            )
            AND (i_bagian ILIKE '%$q%' OR e_bagian_name ILIKE '%$q%')
            ORDER BY 2;"
        );
    }

    public function get_supplier($q = '')
    {
        return $this->db->query(
            "SELECT a.id, a.i_supplier, a.e_supplier_name
                FROM tr_supplier a
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND (a.i_supplier ILIKE '%$q%' OR a.e_supplier_name ILIKE '%$q%')
                ORDER BY 2, 3 ASC;"
        );
    }

    public function get_supplier_makloon($q = '', $id_supplier = '')
    {
        $where_supplier = '';
        if (!empty($id_supplier)) {
            $where_supplier = "AND a.id = '$id_supplier'";
        }

        return $this->db->query(
            "SELECT a.id, i_supplier, e_supplier_name
            FROM tr_supplier a
            INNER JOIN tr_supplier_group b ON b.i_supplier_group = a.i_supplier_group AND b.id_company = a.id_company
            WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
            AND (a.i_supplier ILIKE '%$q%' OR a.e_supplier_name ILIKE '%$q%')
            AND b.f_makloon = 't'
            $where_supplier
            ORDER BY 2, 3 ASC;"
        );
    }

    public function get_customer($q = '')
    {
        return $this->db->query(
            "SELECT a.id, a.i_customer, a.e_customer_name
            FROM tr_customer a
            WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
            AND (a.i_customer ILIKE '%$q%' OR a.e_customer_name ILIKE '%$q%')
            ORDER BY 2, 3 ASC;"
        );
    }

    public function get_coa($q = '')
    {
        return $this->db->query(
            "SELECT b.i_coa, a.e_bank_name AS e_coa_name
            FROM tr_bank_coa a
            INNER JOIN tr_coa b ON (b.id = a.id_coa)
            WHERE a.id_company = $this->id_company AND current_date BETWEEN a.d_berlaku_awal AND a.d_berlaku_akhir AND a.f_status = TRUE
            AND (b.i_coa ILIKE '%$q%' OR a.e_bank_name ILIKE '%$q%')
            ORDER BY b.i_coa ASC;"
        );
    }

    public function get_type($q = '')
    {
        return $this->db->query(
            "SELECT distinct a.id, a.i_type, a.e_type_name
                FROM tr_type a
                INNER JOIN tr_bagian b ON b.i_type = a.i_type
                WHERE b.id_company = '$this->id_company' AND a.f_status = TRUE
                AND a.i_type IN (/* '09','36', */'10','12'/* ,'05','23' */)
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

    public function get_bagian($q = '')
    {
        /* $where_type = '';
        if ($i_type != '00' && strval($i_type) !== '') {
            $where_type = "AND b.i_type IN ('$i_type')";
        } */
        return $this->db->query(
            "SELECT a.id, i_bagian, e_bagian_name, f_stok, b.e_type_name
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type
                WHERE a.id_company = '$this->id_company' AND a.f_status = TRUE
                AND b.i_type IN ('08','09','10','12','23', '$this->WARPING', '$this->GREY', '$this->KNITTING')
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

    public function get_piutang_eksisting($periode)
    {
        return $this->db->query(
            "SELECT b.i_customer, b.e_customer_name, a.v_saldo_awal
            FROM tm_mutasi_saldoawal_piutang a
            INNER JOIN tr_customer b ON b.id = a.id_customer
            WHERE e_mutasi_periode = '$periode' AND a.id_company = '$this->id_company' ORDER BY i_customer ASC"
        );
    }

    public function delete_saldo_piutang($periode)
    {
        $this->db->query(
            "DELETE FROM tm_mutasi_saldoawal_piutang WHERE e_mutasi_periode = '$periode' AND id_company = '$this->id_company'"
        );
    }

    public function insert_saldo_piutang($id_customer, $v_saldo_awal, $periode)
    {
        $this->db->query(
            "INSERT INTO tm_mutasi_saldoawal_piutang (id_customer, v_saldo_awal, e_mutasi_periode, id_company)
            VALUES ('$id_customer', $v_saldo_awal, '$periode', '$this->id_company')"
        );
    }

    public function get_hutang_eksisting($periode)
    {
        return $this->db->query(
            "SELECT b.i_supplier, b.e_supplier_name, a.v_saldo_awal
            FROM tm_mutasi_saldoawal_hutang a
            INNER JOIN tr_supplier b ON b.id = a.id_supplier
            WHERE e_mutasi_periode = '$periode' AND a.id_company = '$this->id_company' ORDER BY i_supplier ASC"
        );
    }

    public function delete_saldo_hutang($periode)
    {
        $this->db->query(
            "DELETE FROM tm_mutasi_saldoawal_hutang WHERE e_mutasi_periode = '$periode' AND id_company = '$this->id_company'"
        );
    }

    public function insert_saldo_hutang($id_supplier, $v_saldo_awal, $periode)
    {
        $this->db->query(
            "INSERT INTO tm_mutasi_saldoawal_hutang (id_supplier, v_saldo_awal, e_mutasi_periode, id_company)
            VALUES ('$id_supplier', $v_saldo_awal, '$periode', '$this->id_company')"
        );
    }

    public function get_kas_bank_eksisting($periode)
    {
        return $this->db->query(
            "SELECT a.i_coa, b.e_bank_name AS e_coa_name, a.n_saldo_awal
            FROM tm_mutasi_saldoawal_coa a
            INNER JOIN tr_coa c ON (c.i_coa = a.i_coa)
            INNER JOIN tr_bank_coa b ON (b.id_coa = c.id AND a.id_company = b.id_company)
            WHERE b.id_company = '$this->id_company' AND b.f_status = TRUE AND a.e_mutasi_periode = '$periode' AND '$periode' BETWEEN to_char(b.d_berlaku_awal,'yyyymm') AND to_char(b.d_berlaku_akhir ,'yyyymm')
            ORDER BY a.i_coa ASC"
        );
    }

    public function delete_saldo_kas_bank($periode)
    {
        $this->db->query(
            "DELETE FROM tm_mutasi_saldoawal_coa WHERE e_mutasi_periode = '$periode' AND id_company = '$this->id_company'"
        );
    }

    public function insert_saldo_kas_bank($i_coa, $n_saldo_awal, $periode)
    {
        $cek = $this->db->query(
            "SELECT i_bagian FROM tr_bagian WHERE id_company = '$this->id_company' AND i_type = '13' LIMIT 1"
        );
        if ($cek->num_rows() > 0) {
            $row = $cek->row();
            $i_bagian = $row->i_bagian;
        } else {
            $i_bagian = $this->db->query(
                "INSERT INTO produksi.tr_bagian
                (i_bagian, e_bagian_name, i_type, i_lokasi, f_status, id_company, d_entry)
                VALUES('KADB01', 'KAS & BANK', '13', '00', true, $this->id_company, now())
                RETURNING i_bagian"
            );
            $i_bagian = $i_bagian->row()->i_bagian;
        }
        $this->db->query(
            "INSERT INTO tm_mutasi_saldoawal_coa (i_coa, n_saldo_awal, e_mutasi_periode, id_company, i_bagian)
            VALUES ('$i_coa', $n_saldo_awal, '$periode', '$this->id_company', '$i_bagian')"
        );
    }

    public function get_gudang_eksisting($periode, $i_bagian, $i_type)
    {
        if ($i_type != '04') {
            /** bagian selain gudang jadi masuk sini
             * untuk jenis Aksesoris jahit & packing bagian pengadaan dan finishing masuk sini juga
             */
            
            $where_i_kode_group_barang = "AND b.i_kode_group_barang='GRB0001'";
            if ($i_type == $this->PENGADAAN) {
                $where_i_kode_group_barang = "AND b.i_kode_group_barang='GRB0005'";
            } 
            if ($i_type == $this->FINISHING) {
                $where_i_kode_group_barang = "AND b.i_kode_group_barang='GRB004'";
            }

            return $this->db->query(
                "SELECT trim(b.i_material) AS i_material, trim(b.e_material_name) AS e_material_name, a.n_saldo_awal
                FROM tm_mutasi_saldoawal_base_material a
                INNER JOIN tr_material b ON (b.id = a.id_material)
                WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_bagian = '$i_bagian' $where_i_kode_group_barang
                ORDER BY 1 ASC"
            );
        } else {
            return $this->db->query(
                "SELECT trim(b.i_product_base) AS i_product_base, trim(b.e_product_basename) AS e_product_basename, trim(c.e_color_name) AS e_color_name, trim(d.e_size_name) AS e_size_name, a.n_saldo_awal AS n_saldo_awal_bagus, a.n_saldo_awal_gradeb
                FROM tm_mutasi_saldoawal_base_jadi a
                INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
                INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                LEFT JOIN tr_size d ON (d.id = b.id_size)
                WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_bagian = '$i_bagian'
                ORDER BY 1 ASC"
            );
        }
    }

    public function get_produksi_eksisting($periode, $i_bagian, $i_type)
    {
        if ($i_type == '08') {
            return $this->db->query(
                "SELECT a.id, b.i_product_wip, b.e_product_wipname, c.e_color_name, s.e_size_name, m.i_material, m.e_material_name, a.bagian, a.i_panel, r.e_marker_name, aa.n_saldo_awal
                FROM tm_mutasi_saldoawal_base_pengesettan aa
                INNER JOIN tm_panel_item a ON (a.id = aa.id_panel_item)
                INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip)
                INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                INNER JOIN tr_material m ON (m.id = a.id_material)
                INNER JOIN tr_size s ON (s.id = b.id_size)
                INNER JOIN tr_marker r ON (r.id = a.id_marker)
                WHERE b.id_company = $this->id_company AND aa.e_mutasi_periode = '$periode' AND a.f_status = TRUE AND aa.i_bagian = '$i_bagian'
                ORDER BY 2,3,4,5,6,7,9"
            );
        } elseif ($i_type == '09') {
            return $this->db->query(
                "SELECT trim(b.i_product_wip) AS i_product_base, trim(b.e_product_wipname) AS e_product_basename, trim(c.e_color_name) AS e_color_name, trim(d.e_size_name) AS e_size_name, a.n_saldo_awal AS n_saldo_awal_bagus, 0 AS n_saldo_awal_repair
                FROM tm_mutasi_saldoawal_base_pengadaan a
                INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip)
                INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                LEFT JOIN tr_size d ON (d.id = b.id_size)
                WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_bagian = '$i_bagian'
                ORDER BY 1 ASC"
            );
        } elseif ($i_type == '10') {
            return $this->db->query(
                "SELECT trim(b.i_product_base) AS i_product_base, trim(b.e_product_basename) AS e_product_basename, trim(c.e_color_name) AS e_color_name, trim(d.e_size_name) AS e_size_name, a.n_saldo_awal AS n_saldo_awal_bagus, a.n_saldo_awal_repair
                FROM tm_mutasi_saldoawal_base_unitpacking a
                INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
                INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                LEFT JOIN tr_size d ON (d.id = b.id_size)
                WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_bagian = '$i_bagian'
                ORDER BY 1 ASC"
            );
        } elseif ($i_type == '23') {
            return $this->db->query(
                "SELECT trim(b.i_product_wip) AS i_product_base, trim(b.e_product_wipname) AS e_product_basename, trim(c.e_color_name) AS e_color_name, trim(d.e_size_name) AS e_size_name, a.n_saldo_awal AS n_saldo_awal_bagus, a.n_saldo_awal_repair
                FROM tm_mutasi_saldoawal_base_wip a
                INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip)
                INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                LEFT JOIN tr_size d ON (d.id = b.id_size)
                WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_bagian = '$i_bagian'
                ORDER BY 1 ASC"
            );
        } elseif ($i_type == '12') {
            return $this->db->query(
                "SELECT trim(b.i_product_wip) AS i_product_base, trim(b.e_product_basename) AS e_product_basename, trim(c.e_color_name) AS e_color_name, trim(d.e_size_name) AS e_size_name, a.n_saldo_awal AS n_saldo_awal_bagus, a.n_saldo_awal_repair
                FROM tm_mutasi_saldoawal_base_unitpacking a
                INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
                INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
                LEFT JOIN tr_size d ON (d.id = b.id_size)
                WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_bagian = '$i_bagian'
                ORDER BY 1 ASC"
            );
        } elseif (in_array($i_type, [$this->WARPING, $this->GREY, $this->KNITTING])) {
            return $this->db->query(
                "SELECT trim(b.i_material) AS i_material, trim(b.e_material_name) AS e_material_name, 
                    '' AS e_color_name, '' AS e_size_name,
                    a.n_saldo_awal, 0 AS n_saldo_awal_roll
                FROM tm_mutasi_saldoawal_base_material a
                INNER JOIN tr_material b ON (b.id = a.id_material)
                WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_bagian = '$i_bagian'
                ORDER BY 1 ASC"
            );
        }
    }

    public function get_makloon_eksisting($periode, $id_supplier, $i_type)
    {
        return $this->db->query(
            "SELECT b.i_product_base, b.e_product_basename, c.e_color_name, s.e_size_name, a.n_saldo_awal
            FROM tm_mutasi_saldoawal_external a
            INNER JOIN tr_product_base b ON (b.id = a.id_product)
            INNER JOIN tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
            INNER JOIN tr_size s ON (s.id = b.id_size)
            WHERE a.id_company = '$this->id_company' AND a.e_mutasi_periode = '$periode' AND a.i_type = '$i_type' AND a.id_supplier = '$id_supplier'
            ORDER BY 1,2,3,4 ASC"
        );
    }

    public function delete_saldo_gudang($periode, $i_bagian, $i_type)
    {
        if ($i_type != '04') {
            $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_material WHERE e_mutasi_periode = '$periode' AND id_company = '$this->id_company' AND i_bagian = '$i_bagian'"
            );
        } else {
            $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_jadi WHERE e_mutasi_periode = '$periode' AND id_company = '$this->id_company' AND i_bagian = '$i_bagian'"
            );
        }
    }

    public function delete_saldo_produksi($periode, $i_bagian, $i_type)
    {
        if ($i_type == '08') {
            return $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_pengesettan WHERE id_company = $this->id_company AND e_mutasi_periode = '$periode' AND i_bagian = '$i_bagian'"
            );
        } elseif ($i_type == '09') {
            return $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_pengadaan WHERE id_company = '$this->id_company' AND e_mutasi_periode = '$periode' AND i_bagian = '$i_bagian'"
            );
        } elseif ($i_type == '10') {
            return $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_unitjahit WHERE id_company = '$this->id_company' AND e_mutasi_periode = '$periode' AND i_bagian = '$i_bagian'"
            );
        } elseif ($i_type == '23') {
            return $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_wip WHERE id_company = '$this->id_company' AND e_mutasi_periode = '$periode' AND i_bagian = '$i_bagian'"
            );
        } elseif ($i_type == '12') {
            return $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_unitpacking WHERE id_company = '$this->id_company' AND e_mutasi_periode = '$periode' AND i_bagian = '$i_bagian'"
            );
        } else if ($i_type == '34') {
            return $this->db->query(
                "DELETE FROM tm_mutasi_saldoawal_base_material WHERE id_company = '$this->id_company' AND e_mutasi_periode = '$periode' AND i_bagian = '$i_bagian'"
            );
        }
    }

    public function delete_saldo_makloon($periode, $id_supplier, $i_type)
    {
        $this->db->query(
            "DELETE FROM tm_mutasi_saldoawal_external WHERE e_mutasi_periode = '$periode' AND id_company = '$this->id_company' AND id_supplier = '$id_supplier' AND i_type = '$i_type'"
        );
    }

    public function insert_saldo_makloon($id_product, $n_saldo_awal, $periode, $id_supplier, $i_type)
    {
        $this->db->query(
            "INSERT INTO tm_mutasi_saldoawal_external (id_product, n_saldo_awal, e_mutasi_periode, id_company, id_supplier, i_type)
            VALUES ('$id_product', $n_saldo_awal, '$periode', '$this->id_company', '$id_supplier', '$i_type')"
        );
    }

    public function insert_saldo_gudang($id_product, $i_product, $n_saldo_awal, $periode, $i_bagian, $i_type, $n_saldo_awal_gradeb = 0)
    {
        if ($i_type != '04') {
            $this->db->query(
                "INSERT INTO tm_mutasi_saldoawal_base_material (i_material, id_material, n_saldo_awal, e_mutasi_periode, id_company, i_bagian)
                VALUES ('$i_product', '$id_product', $n_saldo_awal, '$periode', '$this->id_company', '$i_bagian')"
            );
        } else {
            $this->db->query(
                "INSERT INTO tm_mutasi_saldoawal_base_jadi (id_product_base, i_product_base, n_saldo_awal, n_saldo_awal_gradeb, e_mutasi_periode, id_company, i_bagian)
                VALUES ('$id_product', '$i_product', $n_saldo_awal, $n_saldo_awal_gradeb, '$periode', '$this->id_company', '$i_bagian')"
            );
        }
    }

    public function insert_saldo_produksi($id_product, $i_product, $n_saldo_awal, $periode, $i_bagian, $i_type, $n_saldo_awal_repair = 0, $n_saldo_awal_roll=0, $i_panel=null)
    {
        $id_product_wip = $this->db->query(
            "SELECT id FROM tr_product_wip WHERE id_product_base = '$id_product'"
        )->row()->id ?? null;
        if ($i_type == '08') {
            return $this->db->query(
                "INSERT INTO produksi.tm_mutasi_saldoawal_base_pengesettan
                (id_company, i_bagian, e_mutasi_periode, i_product_wip, id_panel_item, n_saldo_awal, i_panel)
                VALUES($this->id_company, '$i_bagian', '$periode', '$i_product', '$id_product', $n_saldo_awal, '$i_panel');"
            );
        } elseif ($i_type == '09') {
            return $this->db->query(
                "INSERT INTO produksi.tm_mutasi_saldoawal_base_pengadaan
                (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip)
                VALUES($this->id_company, '$i_bagian', '$periode', '$i_product', $n_saldo_awal, '$id_product_wip');"
            );
        } elseif ($i_type == '10') {
            return $this->db->query(
                "INSERT INTO produksi.tm_mutasi_saldoawal_base_unitjahit
                (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)
                VALUES($this->id_company, '$i_bagian', '$periode', '$i_product', $n_saldo_awal, '$id_product_wip', $n_saldo_awal_repair);"
            );
        } elseif ($i_type == '23') {
            return $this->db->query(
                "INSERT INTO produksi.tm_mutasi_saldoawal_base_wip
                (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)
                VALUES($this->id_company, '$i_bagian', '$periode', '$i_product', $n_saldo_awal, '$id_product_wip', $n_saldo_awal_repair);"
            );
        } elseif ($i_type == '12') {
            return $this->db->query(
                "INSERT INTO produksi.tm_mutasi_saldoawal_base_unitpacking
                (id_company, i_bagian, e_mutasi_periode, n_saldo_awal, id_product_base, n_saldo_awal_repair)
                VALUES($this->id_company, '$i_bagian', '$periode', $n_saldo_awal, '$id_product', $n_saldo_awal_repair);"
            );
        } else if (in_array($i_type, $this->type_group_tekstil)) {
            return $this->db->query(
                "INSERT INTO produksi.tm_mutasi_saldoawal_base_material
                (id_company, i_bagian, e_mutasi_periode, n_saldo_awal, id_material, i_material, n_saldo_awal_roll)
                VALUES($this->id_company, '$i_bagian', '$periode', $n_saldo_awal, '$id_product', '$i_product', $n_saldo_awal_roll);"
            );
        }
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

    public function get_list_material($i_kode_group_barang = null, $type=null)
    {
        $where_and = '';
        if ($i_kode_group_barang != null) {
            $where_and = "AND a.i_kode_group_barang = '$i_kode_group_barang'";
        }
        
        /** material untuk aksesoris jahit & aksesoris packing 
         * dari bagian pengadaan dan finishing */
        if ($type == $this->PENGADAAN) {
            $where_and = "AND a.i_kode_group_barang = 'GRB0005'";
        } 
        if ($type == $this->FINISHING) {
            $where_and = "AND a.i_kode_group_barang = 'GRB0004'";
        } 

        $sql = <<<SQL
			SELECT a.id, a.i_material, a.e_material_name, b.e_satuan_name
			FROM tr_material a INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
			WHERE a.id_company = $this->id_company $where_and
		SQL;

        return $this->db->query($sql);
    }

    public function get_list_barang($i_kode_group_barang = null, $type=null)
    {   
        $where_and = '';
        if ($i_kode_group_barang != null) {
            $where_and = "AND a.i_kode_group_barang = '$i_kode_group_barang'";
        }

        $sql = <<<SQL
			SELECT a.id, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_size_name, concat(a.i_product_base,'|', c.e_color_name) AS i_product_motif, trim(concat(a.i_product_base, '|', c.e_color_name, '|', UPPER(d.e_size_name))) AS i_product_full
			FROM tr_product_base a
			INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
			INNER JOIN tr_size d ON d.id = a.id_size
			WHERE a.id_company = $this->id_company $where_and ORDER BY 2,3,4,5 ASC
		SQL;        

        if ($type !== null && in_array($type, $this->type_group_material)) {
            $sql = <<<SQL
                SELECT a.id, a.i_material, a.e_material_name, '-' AS e_color_name, '-' AS e_size_name, concat(a.i_material,'|', a.e_material_name) AS i_product_motif, trim(concat(a.i_material, '|', a.e_material_name)) AS i_product_full,
                    b.e_satuan_name
                FROM tr_material a
                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                WHERE a.id_company = $this->id_company
                ORDER BY 2 ASC
            SQL;
        }

        return $this->db->query($sql);
    }

    public function get_list_panel()
    {
        return $this->db->query(
            "SELECT b.i_product_wip, b.e_product_wipname, co.e_color_name, d.e_size_name, c.i_material, c.e_material_name, r.e_marker_name, concat(a.i_panel, '_', r.e_marker_name) AS i_panel_marker, a.*
            FROM tm_panel_item a
            INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
            INNER JOIN tr_color co ON co.i_color = b.i_color AND co.id_company = b.id_company
            LEFT JOIN tr_size d ON d.id = b.id_size
            INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
            LEFT JOIN tr_marker r ON r.id = a.id_marker
            WHERE b.id_company = $this->id_company AND a.f_status = TRUE
            ORDER BY b.i_product_wip ASC, c.i_material ASC, r.e_marker_name ASC");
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
                    b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name, r.e_marker_name,
                    a.*
                FROM tm_panel_item a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
                LEFT JOIN tr_marker r ON r.id = a.id_marker
                WHERE a.id_product_wip = $id_product_wip";
            return $this->db->query($sql);
        }

        $sql = "SELECT
                    b.i_product_wip, b.e_product_wipname, c.i_material, c.e_material_name, r.e_marker_name,
                    a.*
                FROM tm_panel_item a
                INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                INNER JOIN tr_material c ON c.id = a.id_material AND c.id_company = b.id_company
                LEFT JOIN tr_marker r ON r.id = a.id_marker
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
