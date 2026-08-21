<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
	public function getbagian($search)
	{
		$this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
		$this->db->from('tr_bagian a');
		$this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
		$this->db->where('i_departement', $this->session->userdata('i_departement'));
		$this->db->where('i_level', $this->session->userdata('i_level'));
		$this->db->where('username', $this->session->userdata('username'));
		$this->db->where('b.id_company', $this->session->userdata('id_company'));
		$this->db->where('a.id_company', $this->session->userdata('id_company'));
		$this->db->where('a.i_type', '12');
		$this->db->like('lower(e_bagian_name)', strtolower($search), 'both');
		$this->db->order_by('e_bagian_name');

		$query = $this->db->get();
				
		return $query;
	}

	public function getkategori($search)
	{
		$id_company = $this->session->userdata('id_company');
		return $this->db->query("SELECT DISTINCT
            	a.i_kode_kelompok,
            	b.e_nama_kelompok
            FROM 
                tr_product_base a
            INNER JOIN 
            	tr_kelompok_barang b ON (a.i_kode_kelompok = b.i_kode_kelompok)
            WHERE
				a.id_company = '$id_company'
				AND b.e_nama_kelompok ILIKE '%$search%'
			ORDER BY 2");
	}

	public function getjenis($ikelompok,$search)
	{
		$id_company = $this->session->userdata('id_company');
		$where = '';
		if ($ikelompok == "null") {
			$where = " AND a.i_kode_kelompok IN (Select i_kode_kelompok from tr_product_base where id_company = '$id_company')";
		} else {
			$where = " AND a.i_kode_kelompok = '$ikelompok' ";
		}

		$this->db->select("a.i_type_code, a.e_type_name from tr_item_type a where a.id_company = '$id_company' and a.i_kode_group_barang = 'GRB0003' and e_type_name ilike '%$search%' $where ", false);
		return $this->db->get();
	}

	public function bacabagian($ibagian)
	{
		$this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
		$this->db->from('tr_bagian a');
		$this->db->where('a.id_company', $this->session->userdata('id_company'));
		$this->db->where('a.i_bagian', $ibagian);
		$this->db->order_by('e_bagian_name');
		return $this->db->get();
	}

	public function kategoribarang($ikelompok, $id_company)
	{

		if ($ikelompok != 'null') {
			$this->db->select("e_nama_kelompok from tr_kelompok_barang where i_kode_kelompok = '$ikelompok' and id_company = '$id_company' ", false);
		} else {
			$this->db->select("'Semua Kategori Barang' as e_nama_kelompok", false);
		}
		return $this->db->get();
	}

	public function jenisbarang($jnsbarang, $id_company)
	{
		if ($jnsbarang != 'null') {
			$this->db->select("e_type_name from tr_item_type where i_type_code = '$jnsbarang' and id_company = '$id_company' ", false);
		} else {
			$this->db->select("'Semua Barang' as e_type_name", false);
		}
		return $this->db->get();
	}

	function cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang)
	{
		$where = '';
		if ($jnsbarang != 'null') {
			$where .= "AND a.i_type_code = '$jnsbarang'";
		}

		$where2 = '';
		if ($ikelompok != 'null') {
			$where2 .= "AND (a.i_kode_kelompok = '$ikelompok')";
		}

		$this->db->select("
      x.*, a.i_product_wip, upper(a.e_product_basename) AS e_product_basename, case when e_jenis_bagian isnull then initcap(e_bagian_name) else initcap(e_bagian_name||' - '||coalesce(e_jenis_bagian,'')) end as e_bagian_name, initcap(b.e_color_name) AS e_color_name 
      from f_mutasi_packing('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x
      INNER JOIN tr_product_base a ON
        (a.id_company = x.id_company
          AND a.id = x.id_product_base)
      INNER JOIN tr_color b ON
        (a.id_company = b.id_company
          AND a.i_color = b.i_color)
      LEFT JOIN tr_bagian c ON (c.i_bagian = x.i_bagian AND x.id_company=c.id_company)
      WHERE x.id_company is not null
      $where $where2
      ORDER BY e_bagian_name, a.i_product_wip
    ", FALSE);
		return $this->db->get();
	}

	function get_data_20220624($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang)
	{
		$where = '';
		if ($jnsbarang != 'null') {
			$where = "AND a.i_type_code = '$jnsbarang'";
		}

		$where2 = '';
		if ($ikelompok != 'null') {
			$where2 = "AND (a.i_kode_kelompok = '$ikelompok')";
		}

		return $this->db->query("SELECT 
			array_to_json(array_agg(array[a.i_product_wip,a.e_product_basename,b.e_color_name, 
			n_saldo_awal::varchar, n_saldo_awal_total::varchar,
			n_masuk_1::varchar, n_masuk_2::varchar, n_masuk_total::varchar,			
			n_keluar_1::varchar, n_keluar_2::varchar, n_keluar_3::varchar, n_keluar_total::varchar,
			n_saldo_akhir::varchar, n_saldo_akhir_total::varchar,
			n_so::varchar, n_so_total::varchar,
			n_selisih::varchar, n_selisih_total::varchar
			])::varchar[]) data_json
			/* x.*, a.i_product_wip, upper(a.e_product_basename) AS e_product_basename, case when e_jenis_bagian isnull then initcap(e_bagian_name) else initcap(e_bagian_name||' - '||coalesce(e_jenis_bagian,'')) end as e_bagian_name, initcap(b.e_color_name) AS e_color_name */ 
      		FROM f_mutasi_packing('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian') x
			INNER JOIN tr_product_base a ON
				(a.id_company = x.id_company
				AND a.id = x.id_product_base)
			INNER JOIN tr_color b ON
				(a.id_company = b.id_company
				AND a.i_color = b.i_color)
			LEFT JOIN tr_bagian c ON (c.i_bagian = x.i_bagian AND x.id_company=c.id_company)
			WHERE x.id_company is not null
			$where $where2
			-- ORDER BY e_bagian_name, a.i_product_wip
    	", FALSE);
	}

	function get_data($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang, $i_status)
	{		
		$where = '';
		if ($jnsbarang != 'null') {
			$where = "AND a.i_type_code = '$jnsbarang'";
		}

		$where2 = '';
		if ($ikelompok != 'null') {
			$where2 = "AND (a.i_kode_kelompok = '$ikelompok')";
		}
		
		$sql = "SELECT a.i_product_wip,a.e_product_basename,b.e_color_name, d.e_class_name,
			n_saldo_awal, n_saldo_awal_repair, n_saldo_awal_total,
			n_masuk_1, n_masuk_2, n_masuk_3, n_masuk_4, n_masuk_total,			
			n_keluar_1, n_keluar_2, n_keluar_3, n_keluar_4, n_keluar_total,
			n_saldo_akhir AS n_saldo_akhir_bagus,
			a.id n_saldo_akhir_repair,
			n_saldo_akhir_total,
			n_so, 
			n_so_repair,
			n_so_total,
			n_selisih, 
			n_selisih_total,
            s.e_remark AS e_size_remark
			/* x.*, a.i_product_wip, upper(a.e_product_basename) AS e_product_basename, case when e_jenis_bagian isnull then initcap(e_bagian_name) else initcap(e_bagian_name||' - '||coalesce(e_jenis_bagian,'')) end as e_bagian_name, initcap(b.e_color_name) AS e_color_name */ 
      		FROM f_mutasi_packing_approval('$id_company', '$i_periode', '$d_jangka_awal', '$d_jangka_akhir', '$dfrom', '$dto', '$ibagian', '$i_status') x
			INNER JOIN tr_product_base a ON (
											/*a.id_company = x.id_company AND*/ a.id = x.id_product_base
									)
			INNER JOIN tr_color b ON (
										a.id_company = b.id_company AND a.i_color = b.i_color
									)
			INNER JOIN tr_class_product d ON (d.id = a.id_class_product)
			LEFT JOIN tr_bagian c ON (c.i_bagian = x.i_bagian AND x.id_company=c.id_company)
            LEFT JOIN tr_size s ON s.id = a.id_size
			WHERE x.id_company is not null
			$where $where2
			ORDER BY d.e_class_name, a.i_product_wip, a.e_product_basename, b.e_color_name";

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
		$sql_insert = 'INSERT INTO produksi.tm_mutasi_saldoawal_base_unitpacking (id_company, i_bagian, e_mutasi_periode, n_saldo_awal, id_product_base, n_saldo_awal_repair) ';
        $sql_conflict = 'ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_base) DO UPDATE SET n_saldo_awal=EXCLUDED.n_saldo_awal ;';

        $values = [];
        foreach ($dataUpload as $data) {            
            $n_saldo_awal = $data['n_saldo_awal'];
            $id_product = $data['id_product'];
			$n_saldo_awal_repair = 0;

            $value = "($id_company, '$i_bagian', '$e_mutasi_periode', $n_saldo_awal, $id_product, $n_saldo_awal_repair)";
            $values[] = $value;
        }

        $sql = $sql_insert;
        $sql .= "VALUES " . join(", ", $values);
        $sql .= $sql_conflict;

        return $this->db->query($sql);
	}

}
/* End of file Mmaster.php */