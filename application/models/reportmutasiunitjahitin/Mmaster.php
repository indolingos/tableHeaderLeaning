<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
	public function getbagian($search, $group_company=false)
	{
		// $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
		// $this->db->from('tr_bagian a');
		// $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
		// $this->db->where('i_departement', $this->session->userdata('i_departement'));
		// $this->db->where('i_level', $this->session->userdata('i_level'));
		// $this->db->where('username', $this->session->userdata('username'));
		// $this->db->where('b.id_company', $this->session->userdata('id_company'));
		// $this->db->where('a.id_company', $this->session->userdata('id_company'));
		// $this->db->where('a.i_type', '10');
		// $this->db->like('lower(e_bagian_name)', strtolower($search), 'both');
		// $this->db->order_by('e_bagian_name');
		// $this->db->get();

		$id_company = $this->session->userdata('id_company');
		$i_level = $this->session->userdata('i_level');
		$username = $this->session->userdata('username');
		$i_departement = $this->session->userdata('i_departement');

		$sql_internal = "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, c.name, a.id_company
							FROM tr_bagian a
							INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
							INNER JOIN public.company c ON c.id = a.id_company
							WHERE i_departement = '$i_departement'
							AND i_level = '$i_level'
							AND username = '$username'
							AND a.id_company = '$id_company'
							AND a.f_status = 't'
							AND a.i_type = '10'
							AND  lower(e_bagian_name) LIKE '%$search%' ESCAPE '!'";

		// var_dump($sql); die();

		$sql_external = "SELECT DISTINCT a.id, a.i_bagian, a.e_bagian_name, c.name, a.id_company
							FROM tr_bagian a
							INNER JOIN tr_departement_cover b ON (b.i_bagian = a.i_bagian AND b.id_company = a.id_company )
							INNER JOIN (
										SELECT id, UNNEST (id_type_makloon) id_type_makloon 
										FROM tr_bagian
										) d ON d.id = a.id
							INNER JOIN public.company c ON c.id = a.id_company 
							WHERE i_departement = '$i_departement'
								AND i_level = '$i_level'
								AND username = '$username'
								AND a.id_company != '$id_company'
								AND a.f_status = 't'
								AND a.i_type = '10'
								AND lower(e_bagian_name) LIKE '%$search%' ESCAPE '!'
								AND d.id_type_makloon IN (
										SELECT id FROM tr_type_makloon ttm WHERE f_jahit = 't'
								)";

		$sql = "$sql_internal UNION ALL $sql_external";

		// var_dump($sql); die();

		if ($group_company) {
			$sql = "SELECT a.name, a.id_company FROM ($sql) a GROUP BY 1, 2";
			return $this->db->query($sql);
		}

		return $this->db->query($sql);
	}

	public function getkategori($search)
	{
		$id_company = $this->session->userdata('id_company');
		// return $this->db->query("SELECT DISTINCT
		// 		a.i_kode_kelompok,
		// 		b.e_nama_kelompok
        //     FROM 
        //         tr_product_base a
        //     INNER JOIN 
		// 		tr_kelompok_barang b ON (a.i_kode_kelompok = b.i_kode_kelompok)
        //     WHERE
		// 		a.id_company = '$id_company'
		// 		AND b.e_nama_kelompok ILIKE '%$search%'
		// 	ORDER BY 2");

		$sql = "SELECT * 
				FROM tr_kelompok_barang
				WHERE id_company = '$id_company'
					AND e_nama_kelompok ILIKE '%$search%'";

		return $this->db->query($sql);
	}

	public function getjenis($ikelompok, $search)
	{
		$id_company = $this->session->userdata('id_company');
		$where = '';
		if ($ikelompok == "null" || $ikelompok == "") {
			$where = " AND a.i_kode_kelompok IN (Select i_kode_kelompok from tr_product_base where id_company = '$id_company')";
		} else {
			$where = " AND a.i_kode_kelompok = '$ikelompok' ";
		}

		$this->db->select("a.i_type_code, a.e_type_name from tr_item_type a where a.id_company = '$id_company' and a.i_kode_group_barang = 'GRB0003' and e_type_name ilike '%$search%' $where ", false);
		return $this->db->get();
	}

	public function bacabagian($ibagian, $id_company=null)
	{
		$this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
		$this->db->from('tr_bagian a');
		
		$this->db->where('a.i_bagian', $ibagian);
		
		if ($id_company != null) {
			$this->db->where('a.id_company', $id_company);
		} else {
			$this->db->where('a.id_company', $this->session->userdata('id_company'));
		}
		
		$this->db->order_by('e_bagian_name');
		return $this->db->get();
	}

	public function get_bagian_by_id($id_bagian)
	{
		$sql = "SELECT * FROM tr_bagian WHERE id = '$id_bagian'";

		return $this->db->query($sql);
	}

	public function kategoribarang($ikelompok, $id_company)
	{

		if ($ikelompok != 'KTB') {
			$this->db->select("e_nama_kelompok from tr_kelompok_barang where i_kode_kelompok = '$ikelompok' and id_company = '$id_company' ", false);
		} else {
			$this->db->select("'Semua Kategori Barang' as e_nama_kelompok", false);
		}
		return $this->db->get();
	}

	public function jenisbarang($jnsbarang, $id_company)
	{
		if ($jnsbarang != 'JNB') {
			$this->db->select("e_type_name from tr_item_type where i_type_code = '$jnsbarang' and id_company = '$id_company' ", false);
		} else {
			$this->db->select("'Semua Barang' as e_type_name", false);
		}
		return $this->db->get();
	}

	function cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang, $i_product)
	{
		$where = '';
		if ($jnsbarang != 'null' && $jnsbarang != '') {
			$where = "AND a.i_type_code = '$jnsbarang'";
		}

		$where2 = '';
		if ($ikelompok != 'null' && $ikelompok != '') {
			$where2 = "AND (a.i_kode_kelompok = '$ikelompok')";
		}

		$where3 = '';
		if ($i_product != 'null' && $i_product != '') {
			$where3 = "AND (a.id = '$i_product')";
		}

		$from = "f_mutasi_unitjahit_baca_external(
			'$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian'
		)";
		// $from = "f_mutasi_unitjahit('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian')";
		/** baca external */
		// if ($id_company != $this->session->userdata('id_company')) {
		// 	$id_company_tujuan = $this->session->userdata('id_company');
		// 	$from = "f_mutasi_unitjahit_baca_external(
		// 				'$id_company_tujuan', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$id_company'
		// 			)";
		// }

		$sql = "SELECT x.*, a.i_product_wip, upper(a.e_product_basename) AS e_product_basename, e_class_name,
					case when e_jenis_bagian isnull then upper(e_bagian_name) else upper(e_bagian_name||' - '||coalesce(e_jenis_bagian,'')) end as e_bagian_name, 
					upper(b.e_color_name) AS e_color_name,
					upper(d.e_nama_kelompok) AS e_nama_kelompok,
					upper(xx.e_brand_name) AS e_brand_name,
					upper(e.e_type_name) AS e_type_name,
                    upper(s.e_remark) AS e_size_remark
				FROM $from x
				INNER JOIN tr_product_base a ON (/* a.id_company = x.id_company AND */ a.id = x.id_product_base)
				INNER JOIN tr_color b ON (a.id_company = b.id_company AND a.i_color = b.i_color)
				INNER JOIN tr_kelompok_barang d ON (d.i_kode_kelompok = a.i_kode_kelompok AND a.id_company = d.id_company)
				INNER JOIN tr_item_type e ON (e.i_type_code = a.i_type_code AND a.id_company = e.id_company)
				INNER JOIN tr_brand xx ON (xx.i_brand = a.i_brand AND a.id_company = xx.id_company)
				INNER JOIN tr_class_product cc ON (cc.id = a.id_class_product)
				LEFT JOIN tr_bagian c ON (c.i_bagian = x.i_bagian AND x.id_company=c.id_company)
                LEFT JOIN tr_size s ON s.id = a.id_size
				WHERE x.id_company is not null
				$where $where2 $where3
				ORDER BY e_class_name, a.i_product_wip, e_product_basename, e_color_name, id_company, e_bagian_name";

		// var_dump($sql); die();

		return $this->db->query($sql);
	}

	public function get_product($i_kategori, $i_sub_kategori, $search)
	{
		$kategori = '';
		if ($i_kategori !== 'null' && $i_kategori !== '') {
			$kategori = "AND (a.i_kode_kelompok = '$i_kategori')";
		}
		$sub_kategori = '';
		if ($i_sub_kategori !== 'null' && $i_sub_kategori !== '') {
			$sub_kategori = "AND (a.i_type_code = '$i_sub_kategori')";
		}

		return $this->db->query("SELECT a.id, a.i_product_base i_product, a.e_product_basename||' - '||e_color_name e_product_name
            FROM 
                tr_product_base a
			INNER JOIN tr_color c ON (
				c.i_color = a.i_color AND a.id_company = c.id_company
			)
            WHERE
				a.id_company = '$this->id_company'
				AND (
					a.e_product_basename ILIKE '%$search%' OR 
					i_product_base ILIKE '%$search%' OR 
					e_color_name ILIKE '%$search%'
				)
				$kategori
				$sub_kategori
			ORDER BY 2, 3");
	}

	public function tujuan($i_menu=null, $idcompany=null, $operator=null, $asSql=false){
        $where_and = '';

        if ($idcompany != null) {
            $_operator = $operator ?? '=';
            $where_and = " AND a.id_company $_operator '$idcompany'";
        }

        if (@$operator == '<>') {
            $where_and .= " AND (
                                SELECT array_agg(id) FROM tr_type_makloon 
                                WHERE f_jahit = 't'
                            ) @> a.id_type_makloon";
        }

        $sql = "SELECT b.name, a.id, a.i_bagian, a.id_company, a.e_bagian_name 
                    FROM tr_bagian a
                    INNER JOIN public.company b ON (b.id = a.id_company)
                    WHERE a.f_status = 't' AND a.i_type = '10' AND b.f_status = 't' AND b.i_apps = '2'                    
                    $where_and";

        if ($asSql) {
            return $sql;
        }

        return $this->db->query($sql);
    }

    private function isBagianTypeMakloon($ibagian)
    {
        $id_company = $this->session->userdata('id_company');

        $sql = "SELECT id_type_makloon FROM tr_bagian WHERE i_bagian='$ibagian' AND id_company='$id_company'";

        $result = $this->db->query($sql)->row()->id_type_makloon;

        return  $result != null and $result != '';
    }

    public function tujuan_by_bagian($ibagian, $q)
    {
        // $isBagianTypeMakloon = $this->isBagianTypeMakloon(($ibagian));  

        $id_company = $this->session->userdata('id_company');
        // if (!$isBagianTypeMakloon) {
        //     return $this->tujuan(null, $id_company, null);
        // }

        $sql_internal = $this->tujuan(null, $id_company, null, true);

        $sql_external = $this->tujuan(null, $id_company, '<>', true);

        $sql = "$sql_internal UNION ALL $sql_external ORDER BY e_bagian_name ASC";

        // var_dump($sql); die();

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

	public function upload_template($dataUpload, $id_company, $i_bagian, $e_mutasi_periode)
	{
		$sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_unitjahit (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)';
        $sql_conflict = 'ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal, n_saldo_awal_repair=EXCLUDED.n_saldo_awal_repair ;';

        $values = [];
        foreach ($dataUpload as $data) {
            $i_product_base = $data['i_product_base'];
            $n_saldo_awal = $data['n_saldo_awal'];
            $id_product = $data['id_product'];
			$n_saldo_awal_repair = 0;
			if ($data['n_saldo_awal_repair'] != '') {
				$n_saldo_awal_repair = $data['n_saldo_awal_repair'];
			} 

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', '$i_product_base', $n_saldo_awal, $id_product, $n_saldo_awal_repair)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;


        return $this->db->query($sql);
	}

}
/* End of file Mmaster.php */