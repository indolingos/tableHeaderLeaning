<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{

	function data($dberlaku = null, $i_menu, $folder, $f_active = 'f')
	{
		$datatables = new Datatables(new CodeigniterAdapter);
		$idcompany  = $this->session->userdata('id_company');
		$now = date('d-m-Y');

		$where_d_berlaku = '';
		if ($dberlaku != null) {
			$where_d_berlaku = "WHERE x.d_berlaku <= to_date('$dberlaku', 'dd-mm-yyyy') AND x.d_akhir_tmp >= to_date('$dberlaku', 'dd-mm-yyyy')";
		}

		$where_f_active = '';
		if ($f_active == 't') {
			$where_f_active = " AND a.d_akhir IS NULL";
		}

		$sql = <<<SQL
			SELECT DISTINCT x.no,
				x.d_akhir_tmp,
				x.id_hargabarang,
				x.id_product_base,
				x.i_product_base,
				x.e_product_basename,
				x.e_color_name,
				x.e_size_remark, x.e_satuan_name,
				x.i_harga, x.e_harga,
				x.e_jenis_name,
				round(x.v_price,2) as v_price,
				x.d_berlaku,
				x.d_akhir,
				x.i_menu,
				x.folder,
				x.tanggal_berlaku,
				x.id_company,
				x.i_level, 
				x.e_level_name,
				x.i_status, 
				x.e_status_name, 
				x.label_color,
				x.status
				FROM ( 
						SELECT 0 as no,
						case when a.d_akhir is not null then a.d_akhir 
							else '5000-01-01' 
						end as d_akhir_tmp, 
						a.id as id_hargabarang, 
						a.id_product_base, 
						c.i_product_base, 
						c.e_product_basename, 
						a.v_price, 
						a.d_berlaku, 
						a.d_akhir, 
						a.id_company, 
						d.e_color_name,
						s.e_remark AS e_size_remark,
						case when a.f_status = TRUE then 'Aktif' 
							else 'Tidak Aktif' 
						end as status,
						'$i_menu' as i_menu, 
						'$folder' as folder, 
						'$dberlaku' as tanggal_berlaku,
						f.i_level,
						l.e_level_name,
						a.i_status,
						e_status_name,
						label_color,
						e_jenis_name, 
						t.i_harga, 
						t.e_harga,
						su.e_satuan_name
						FROM tr_harga_jualbrgjd a 
						inner join tr_status_document h on (h.i_status = a.i_status)
						LEFT JOIN tr_product_base c on a.id_product_base = c.id  and a.id_company = c.id_company 
						LEFT JOIN tr_color d  on c.i_color = d.i_color  and c.id_company = d.id_company 
						left join tr_menu_approve f on (a.i_approve_urutan = f.n_urut and f.i_menu = '$i_menu')
						left join public.tr_level l on (f.i_level = l.i_level)
						LEFT JOIN tr_jenis_barang_keluar hh ON (hh.id = a.id_jenis_barang_keluar)
						LEFT JOIN tr_size s ON s.id = c.id_size
						LEFT JOIN tr_satuan su ON su.id = a.id_satuan and su.id_company = a.id_company
						LEFT JOIN tr_harga_kode t ON t.id = a.id_harga_kode
						WHERE a.id_company = '$idcompany' $where_f_active
					)
				AS x
			$where_d_berlaku
		SQL;

		$datatables->query($sql, FALSE);

		$datatables->edit(
			'status',
			function ($data) {
				$id             = trim($data['id_hargabarang']);
				$kode           = trim($data['id_product_base']);
				$folder         = $data['folder'];
				$id_menu        = $data['i_menu'];
				$status         = $data['status'];
				if ($status == 'Aktif') {
					$warna = 'success';
				} else {
					$warna = 'danger';
				}
				$data    = '';
				$combine = $id . '|' . $kode;
				if (check_role($id_menu, 3)) {
					$data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$combine\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
				} else {
					$data   .= "<span class=\"label label-$warna\">$status</span>";
				}
				return $data;
			}
		);

		$datatables->edit('e_status_name', function ($data) {
			$i_status = $data['i_status'];
			if ($i_status == '2') {
				$data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
			}
			return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
		});

		$datatables->edit('v_price', function ($data) {
			return "Rp. " . number_format($data['v_price'], 2, ".", ",");
		});

		$datatables->edit('d_berlaku', function ($data) {
			$d_berlaku = $data['d_berlaku'];
			if ($d_berlaku == '') {
				return '';
			} else {
				return date("d-m-Y", strtotime($d_berlaku));
			}
		});

		$datatables->edit('d_akhir', function ($data) {
			$d_akhir = $data['d_akhir'];
			if ($d_akhir == '') {
				return '';
			} else {
				return date("d-m-Y", strtotime($d_akhir));
			}
		});

		$datatables->add('action', function ($data) {
			$id         = $data['id_hargabarang'];
			$kodebrg    = trim($data['id_product_base']);
			$i_menu     = $data['i_menu'];
			$i_level = $data["i_level"];
			$i_status = $data["i_status"];
			$folder     = $data['folder'];
			$dberlaku   = $data['d_berlaku'];
			$dfrom      = $data['tanggal_berlaku'];

			$data = '';
			if (check_role($i_menu, 2)) {
				$data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$kodebrg/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
			}
			if (check_role($i_menu, 3)) {
				$data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/$kodebrg/$dberlaku/$dfrom/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
			}

			if (check_role($i_menu, 7) && $i_status == '2') {
				if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
					$data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$kodebrg/$dberlaku/$dfrom/\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3'></i></a>";
				}
			}

			return $data;
		});
		$datatables->hide('i_menu');
		$datatables->hide('folder');
		$datatables->hide('d_akhir_tmp');
		$datatables->hide('tanggal_berlaku');
		$datatables->hide('id_hargabarang');
		$datatables->hide('id_company');
		$datatables->hide('id_product_base');
		$datatables->hide('i_status');
		$datatables->hide('label_color');
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
		$datatables->hide('e_status_name');

		return $datatables->generate();
	}

	function data_export($f_active = false)
	{
		$where_and = '';

		if ($f_active == 'true') {
			$where_and .= " AND d_akhir IS NULL";
		}

		return $this->db->query("                              
			SELECT
				a.*,
				b.i_product_base,
				b.e_product_basename,
				b.i_kode_kelompok,
				d.e_nama_kelompok,
				b.i_type_code,
				e.e_type_name,
				c.e_color_name,
				cd.e_size_name,
				f.e_harga,
				e_jenis_name,
				g.e_satuan_name
			FROM
				tr_harga_jualbrgjd a 
				LEFT JOIN
					tr_product_base b 
					ON (a.id_product_base = b.id 
					and a.id_company = b.id_company) 
				LEFT JOIN
					tr_color c 
					ON (b.i_color = c.i_color 
					and b.id_company = c.id_company) 
				LEFT JOIN tr_size cd
					ON (cd.id = b.id_size)
				LEFT JOIN
					tr_kelompok_barang d 
					ON (b.i_kode_kelompok = d.i_kode_kelompok 
					and b.id_company = d.id_company) 
				LEFT JOIN
					tr_item_type e 
					ON (e.i_type_code = b.i_type_code
					and b.id_company = e.id_company) 
				LEFT JOIN
					tr_harga_kode f 
					ON (a.id_harga_kode = f.id 
					and b.id_company = e.id_company) 
				LEFT JOIN tr_jenis_barang_keluar h ON
					(h.id = a.id_jenis_barang_keluar)
				LEFT JOIN tr_satuan g ON
					(g.id = a.id_satuan and g.i_satuan_code = b.i_satuan_code)
			WHERE a.id_company = $this->id_company AND a.i_status NOT IN ('5') $where_and
			ORDER BY
				a.id_product_base
			", FALSE);
	}

	public function status($id, $iproduct)
	{
		$this->db->select('f_status');
		$this->db->from('tr_harga_jualbrgjd');
		$this->db->where('id', $id);
		$this->db->where('id_product_base', $iproduct);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row    = $query->row();
			$status = $row->f_status;
			if ($status == 't') {
				$stat = 'f';
			} else {
				$stat = 't';
			}
		}
		$data = array(
			'f_status' => $stat
		);
		$this->db->where('id', $id);
		$this->db->where('id_product_base', $iproduct);
		$this->db->update('tr_harga_jualbrgjd', $data);
	}

	public function kategoribarang($cari, $idcompany)
	{
		// $sql = <<<SQL
		// 	SELECT DISTINCT ON (a.e_nama_kelompok) *
		// 	FROM (
		// 			SELECT DISTINCT a.id, a.i_kode_kelompok, a.e_nama_kelompok
		// 			FROM tr_kelompok_barang a 
		// 			INNER JOIN tr_product_base b ON a.i_kode_kelompok = b.i_kode_kelompok AND a.id_company = b.id_company
		// 			WHERE a.id_company = '$idcompany'
		// 				AND ( a.i_kode_kelompok ILIKE '%$cari%'  OR a.e_nama_kelompok ILIKE '%$cari%')
		// 			UNION ALL
		// 			SELECT DISTINCT a.id, a.i_kode_kelompok, a.e_nama_kelompok
		// 			FROM tr_kelompok_barang a
		// 			INNER JOIN tr_material b ON b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
		// 			INNER JOIN tr_product_base c ON c.id_material_jual = b.id
		// 			WHERE a.id_company = '$idcompany' AND (a.i_kode_kelompok LIKE '%$cari%' OR a.e_nama_kelompok LIKE '%$cari%' )
		// 	) a
		// SQL;
		// var_dump($sql); die();

		$sql = <<<SQL
				SELECT DISTINCT a.id, a.i_kode_kelompok, a.e_nama_kelompok
				FROM tr_kelompok_barang a 
				INNER JOIN tr_product_base b ON a.i_kode_kelompok = b.i_kode_kelompok AND a.id_company = b.id_company
				WHERE a.id_company = '$idcompany'
					AND ( a.i_kode_kelompok ILIKE '%$cari%'  OR a.e_nama_kelompok ILIKE '%$cari%')
		SQL;

		return $this->db->query($sql, FALSE);
	}

	public function getjenisbarang($ikodekelompok, $idcompany)
	{
		$this->db->select("id, i_type_code, e_type_name");
		$this->db->from('tr_item_type');
		$this->db->where('id_company', $idcompany);
		if ($ikodekelompok != 'AKB') {
			$this->db->where('i_kode_kelompok', $ikodekelompok);
		}
		$this->db->order_by('i_type_code');
		return $this->db->get();
	}

	public function getproduct($ikodejenis, $idkodekelompok, $id_company = null)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		$where = '';
		if ($ikodejenis != 'AJB') {
			$where .= "AND c.id = '$ikodejenis'";
		}
		if ($idkodekelompok != 'AKB') {
			$where .= "AND d.id = '$idkodekelompok'";
		}

		// return $this->db->query("
		//                         SELECT DISTINCT
		//                            ax.id as id_product,
		//                            a.i_product_base,
		//                            a.e_product_basename,
		//                            e.id as id_color,
		//                            e.e_color_name,
		//                            a.i_kode_kelompok,
		//                            d.e_nama_kelompok,
		//                            a.i_type_code,
		//                            c.e_type_name 
		//                         FROM
		//                            tr_product_base a 
		//                            LEFT JOIN
		//                               tr_item_type c 
		//                               ON (a.i_type_code = c.i_type_code 
		//                               and a.id_company = c.id_company) 
		//                            LEFT JOIN
		//                               tr_kelompok_barang d 
		//                               ON (a.i_kode_kelompok = d.i_kode_kelompok 
		//                               and a.id_company = d.id_company) 
		//                            LEFT JOIN
		//                               tr_color e
		//                               ON (a.i_color = e.i_color 
		//                               and a.id_company = e.id_company)
		//                         FULL JOIN 
		//                               tr_harga_kode f ON (a.id_company = f.id_company)
		//                         WHERE
		//                            a.id_company = '" . $this->session->userdata('id_company') . "' 
		//                            AND a.id::text||f.id::text NOT IN 
		//                            (
		//                               SELECT
		//                            id_product_base::text||id_harga_kode::text
		//                               FROM
		//                            tr_harga_jualbrgjd 
		//                               WHERE
		//                            id_company = '" . $this->session->userdata('id_company') . "' 
		//                            )
		//                            AND a.f_status = 't' 
		//                            AND f.f_status = 't'
		//                            $where  
		//                            ORDER BY a.i_product_base
		//                       ", FALSE);

		$sql = <<<SQL
					SELECT
						DISTINCT a.id AS id_product,
						a.i_product_base,
						a.e_product_basename,
						e.id AS id_color,
						concat(e.e_color_name, ' - ', s.e_size_name) AS e_color_name,
						a.i_kode_kelompok,
						d.e_nama_kelompok,
						a.i_type_code,
						c.e_type_name
					FROM tr_product_base a
					LEFT JOIN tr_item_type c ON (a.i_type_code = c.i_type_code AND a.id_company = c.id_company)
					LEFT JOIN tr_kelompok_barang d ON (a.i_kode_kelompok = d.i_kode_kelompok AND a.id_company = d.id_company)
					LEFT JOIN tr_color e ON (a.i_color = e.i_color AND a.id_company = e.id_company)
					FULL JOIN tr_harga_kode f ON (a.id_company = f.id_company)
					LEFT JOIN tr_satuan su ON (su.i_satuan_code = a.i_satuan_code and su.id_company = a.id_company)
					LEFT JOIN tr_harga_jualbrgjd z ON (z.id_product_base = a.id AND z.id_harga_kode = f.id AND f.id_company = z.id_company AND z.f_status = TRUE AND z.i_status = '6' and su.id = z.id_satuan)
					LEFT JOIN tr_size s ON (s.id = a.id_size)
					WHERE a.id_company = $id_company AND z.id ISNULL
						/* AND a.id::TEXT || f.id::TEXT NOT IN (
															SELECT id_product_base::TEXT || id_harga_kode::TEXT
															FROM tr_harga_jualbrgjd
															WHERE id_company = $id_company AND f_status = 't' AND i_status = '6'
						) */
						AND a.f_status = 't' AND f.f_status = 't' $where
					UNION ALL	
					SELECT
						DISTINCT a.id AS id_product,
						a.i_product_base,
						a.e_product_basename,
						e.id AS id_color,
						e.e_color_name,
						a.i_kode_kelompok,
						d.e_nama_kelompok,
						a.i_type_code,
						c.e_type_name
					FROM tr_product_base a
					INNER JOIN tr_material m ON m.id = a.id_material_jual
					LEFT JOIN tr_item_type c ON (m.i_type_code = c.i_type_code AND m.id_company = c.id_company)
					LEFT JOIN tr_kelompok_barang d ON (m.i_kode_kelompok = d.i_kode_kelompok AND m.id_company = d.id_company)
					LEFT JOIN tr_color e ON (a.i_color = e.i_color AND m.id_company = e.id_company)
					FULL JOIN tr_harga_kode f ON (m.id_company = f.id_company)
					LEFT JOIN tr_satuan su ON (su.i_satuan_code = a.i_satuan_code and su.id_company = a.id_company)
					LEFT JOIN tr_harga_jualbrgjd z ON (z.id_product_base = a.id AND z.id_harga_kode = f.id AND f.id_company = z.id_company AND z.f_status = TRUE AND z.i_status = '6' and su.id = z.id_satuan)
					LEFT JOIN tr_size s ON (s.id = a.id_size)
					WHERE a.id_company = $id_company AND z.id ISNULL
						/* AND a.id::TEXT || f.id::TEXT NOT IN (
															SELECT id_product_base::TEXT || id_harga_kode::TEXT
															FROM tr_harga_jualbrgjd
															WHERE id_company = $id_company AND f_status = 't' AND i_status = '6'
						) */
						AND a.f_status = 't' AND f.f_status = 't' $where
		SQL;

		// var_dump($sql); die();

		return $this->db->query($sql);
	}

	public function getinput($ikodekelompok, $ikodejenis, $iproduct, $id_company = null)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		$where = '';
		$kodekelompok   = explode('|', $ikodekelompok);
		$idkodekelompok = $kodekelompok[0];
		if ($ikodejenis != 'AJB') {
			$where .= " AND c.id = '$ikodejenis'";
		}

		if ($idkodekelompok != 'AKB') {
			$where .= " AND d.id = '$idkodekelompok'";
		}
		if ($iproduct != 'BRG') {
			$where .= " AND a.id = '$iproduct'";
		}

		// return $this->db->query("                            
		//                         SELECT
		//                            a.id as id_product,
		//                            a.i_product_base,
		//                            a.e_product_basename,
		//                            e.id as id_color,
		//                            e.e_color_name,
		//                            a.i_kode_kelompok,
		//                            d.e_nama_kelompok,
		//                            a.i_type_code,
		//                            c.e_type_name,
		//                            f.id as id_harga_kode,
		//                            f.e_harga
		//                         FROM
		//                            tr_product_base a 
		//                            LEFT JOIN
		//                               tr_item_type c 
		//                               ON (a.i_type_code = c.i_type_code 
		//                               and a.id_company = c.id_company) 
		//                            LEFT JOIN
		//                               tr_kelompok_barang d 
		//                               ON (a.i_kode_kelompok = d.i_kode_kelompok 
		//                               and a.id_company = d.id_company) 
		//                            LEFT JOIN
		//                               tr_color e
		//                               ON (a.i_color = e.i_color 
		//                               and a.id_company = e.id_company)
		//                            FULL JOIN 
		//                               tr_harga_kode f ON (a.id_company = f.id_company)
		//                         WHERE
		//                            a.id_company = '" . $this->session->userdata('id_company') . "' 
		//                            AND a.id::text||f.id::text NOT IN 
		//                            (
		//                               SELECT
		//                            id_product_base::text||id_harga_kode::text
		//                               FROM
		//                            tr_harga_jualbrgjd 
		//                               WHERE
		//                            id_company = '" . $this->session->userdata('id_company') . "' 
		//                            )
		//                            AND a.f_status = 't' 
		//                            AND f.f_status = 't'
		//                            $where  
		//                            ORDER BY a.i_product_base, f.id ASC
		//                       ", FALSE);

		$sql = <<<SQL
					SELECT
						DISTINCT a.id AS id_product,
						a.i_product_base,
						a.e_product_basename,
						e.id AS id_color,
						e.e_color_name,
						a.i_kode_kelompok,
						d.e_nama_kelompok,
						a.i_type_code,
						c.e_type_name,
						f.id as id_harga_kode, 
						f.e_harga,
						g.id as id_satuan, 
						g.e_satuan_name
					FROM tr_product_base a
					LEFT JOIN tr_item_type c ON (a.i_type_code = c.i_type_code AND a.id_company = c.id_company)
					LEFT JOIN tr_kelompok_barang d ON (a.i_kode_kelompok = d.i_kode_kelompok AND a.id_company = d.id_company)
					LEFT JOIN tr_color e ON (a.i_color = e.i_color AND a.id_company = e.id_company)
					FULL JOIN tr_harga_kode f ON (a.id_company = f.id_company)
					LEFT JOIN tr_satuan g ON (a.i_satuan_code = g.i_satuan_code AND a.id_company = g.id_company)
					LEFT JOIN tr_harga_jualbrgjd z ON (z.id_product_base = a.id AND z.id_harga_kode = f.id AND f.id_company = z.id_company AND z.f_status = TRUE AND z.i_status = '6' AND g.id = z.id_satuan)
					WHERE a.id_company = $id_company AND z.id ISNULL
						/* AND a.id::TEXT || f.id::TEXT NOT IN (
															SELECT id_product_base::TEXT || id_harga_kode::TEXT
															FROM tr_harga_jualbrgjd
															WHERE id_company = $id_company AND f_status = 't' AND i_status = '6'
						) */
						AND a.f_status = 't' AND f.f_status = 't' $where
					UNION ALL	
					SELECT
						DISTINCT a.id AS id_product,
						a.i_product_base,
						a.e_product_basename,
						e.id AS id_color,
						e.e_color_name,
						a.i_kode_kelompok,
						d.e_nama_kelompok,
						a.i_type_code,
						c.e_type_name,
						f.id as id_harga_kode, 
						f.e_harga,
						g.id as id_satuan, 
						g.e_satuan_name
					FROM tr_product_base a
					INNER JOIN tr_material m ON m.id = a.id_material_jual
					LEFT JOIN tr_item_type c ON (m.i_type_code = c.i_type_code AND m.id_company = c.id_company)
					LEFT JOIN tr_kelompok_barang d ON (m.i_kode_kelompok = d.i_kode_kelompok AND m.id_company = d.id_company)
					LEFT JOIN tr_color e ON (a.i_color = e.i_color AND m.id_company = e.id_company)
					FULL JOIN tr_harga_kode f ON (m.id_company = f.id_company)
					LEFT JOIN tr_satuan g ON (a.i_satuan_code = g.i_satuan_code AND a.id_company = g.id_company)
					LEFT JOIN tr_harga_jualbrgjd z ON (z.id_product_base = a.id AND z.id_harga_kode = f.id AND f.id_company = z.id_company AND z.f_status = TRUE AND z.i_status = '6' AND g.id = z.id_satuan)
					WHERE a.id_company = $id_company AND z.id ISNULL
						/* AND a.id::TEXT || f.id::TEXT NOT IN (
															SELECT id_product_base::TEXT || id_harga_kode::TEXT
															FROM tr_harga_jualbrgjd
															WHERE id_company = $id_company AND f_status = 't' AND i_status = '6'
						) */
						AND a.f_status = 't' AND f.f_status = 't' $where
		SQL;

		return $this->db->query($sql);
	}

	public function getkodeharga($idcompany)
	{
		return $this->db->query("SELECT * FROM tr_harga_kode WHERE id_company = '$idcompany' ORDER BY e_harga", FALSE)->result();
	}

	public function insert($kodebrg, $harga, $dateberlaku, $ikodeharga, $id_jenis_barang_keluar, $id_satuan)
	{
		$idcompany  = $this->session->userdata('id_company');

		$data = array(
			'id_product_base'     	 => $kodebrg,
			'id_harga_kode'       	 => $ikodeharga,
			'v_price'             	 => $harga,
			'd_berlaku'           	 => $dateberlaku,
			'id_company'          	 => $idcompany,
			'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
			'id_satuan' 			 => $id_satuan,
			'd_entry'             	 => current_datetime(),
			'i_status'				 => '6'
		);
		$this->db->insert('tr_harga_jualbrgjd', $data);
	}

	function cek_data($ikodebrg, $id, $idcompany)
	{
		return $this->db->query("                              
                                SELECT
                                   a.*,
                                   to_char(a.d_berlaku, 'dd-mm-yyyy') as d_berlaku,
                                   b.i_product_base,
                                   b.e_product_basename,
                                   b.i_kode_kelompok,
                                   d.e_nama_kelompok,
                                   b.i_type_code,
                                   e.e_type_name,
                                   c.e_color_name,
                                   f.e_harga,
								   e_jenis_name,
								   g.e_satuan_name
                                FROM
                                   tr_harga_jualbrgjd a 
                                   LEFT JOIN
                                      tr_product_base b 
                                      ON (a.id_product_base = b.id 
                                      and a.id_company = b.id_company) 
                                   LEFT JOIN
                                      tr_color c 
                                      ON (b.i_color = c.i_color 
                                      and b.id_company = c.id_company) 
                                   LEFT JOIN
                                      tr_kelompok_barang d 
                                      ON (b.i_kode_kelompok = d.i_kode_kelompok 
                                      and b.id_company = d.id_company) 
                                   LEFT JOIN
                                      tr_item_type e 
                                      ON (e.i_type_code = b.i_type_code
                                      and b.id_company = e.id_company) 
                                   LEFT JOIN
                                      tr_harga_kode f 
                                      ON (a.id_harga_kode = f.id 
                                      and b.id_company = e.id_company) 
									LEFT JOIN tr_jenis_barang_keluar h ON
										(h.id = a.id_jenis_barang_keluar)
									LEFT JOIN tr_satuan g ON
										(g.id = a.id_satuan and g.i_satuan_code = b.i_satuan_code and g.id_company = b.id_company)
                                WHERE
                                   a.id_company = '$idcompany' 
                                   AND a.id_product_base = '$ikodebrg' 
                                   AND a.id = '$id' 
                                ORDER BY
                                   a.id_product_base
                              ", FALSE);
	}

	public function update($id, $kodebrg, $ikodeharga, $harga, $dateberlaku, $idcompany, $id_jenis_barang_keluar, $id_satuan)
	{

		$data = array(
			'id_product_base'     	=> $kodebrg,
			'id_harga_kode'       	=> $ikodeharga,
			'v_price'             	=> $harga,
			'd_berlaku'           	=> $dateberlaku,
			'i_status'           	=> '1',
			'd_update'            	=> current_datetime(),
			'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
			'id_satuan' => $id_satuan,
		);
		$this->db->where('id_product_base', $kodebrg);
		$this->db->where('id', $id);
		$this->db->where('id_company', $idcompany);
		$this->db->update('tr_harga_jualbrgjd', $data);
		return $id;
	}

	public function updatetglakhir($id, $kodebrg, $ikodeharga, $harga, $dateberlaku, $dateberlakusebelum, $idcompany, $id_jenis_barang_keluar, $id_satuan)
	{
		$dakhir   = date('Y-m-d', strtotime('-1 days', strtotime($dateberlaku))); //kurang tanggal sebanyak 1 hari

		$data = array(
			'id_product_base'     => $kodebrg,
			'id_harga_kode'       => $ikodeharga,
			'v_price'             => $harga,
			'd_berlaku'           => $dateberlaku,
			'id_company'          => $idcompany,
			'd_entry'             => current_datetime(),
			'id_jenis_barang_keluar' => $id_jenis_barang_keluar,
			'id_satuan' => $id_satuan,
		);
		$this->db->insert('tr_harga_jualbrgjd', $data);
		$id_new = $this->db->insert_id();

		$data2 = array(
			'd_akhir'       => $dakhir,
			'd_update'      => current_datetime(),
		);
		$this->db->where('id_product_base', $kodebrg);
		$this->db->where('d_berlaku', $dateberlakusebelum);
		$this->db->where('id', $id);
		$this->db->where('id_company', $idcompany);
		$this->db->update('tr_harga_jualbrgjd', $data2);
		return $id_new;
	}

	public function changestatus($id, $istatus)
	{
		$now = date('Y-m-d');
		if ($istatus == '3' || $istatus == '6') {
			$awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
        from tr_harga_jualbrgjd a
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
					);
				} else {
					$data = array(
						'i_approve_urutan'  => $awal->i_approve_urutan + 1,
					);
				}
				$this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
          ('$this->i_menu','$this->i_level','$id','$this->username','$now','tr_harga_jualbrgjd');", FALSE);
			}
		} else {
			$data = array(
				'i_status'  => $istatus,
			);
		}
		$this->db->where('id', $id);
		$this->db->update('tr_harga_jualbrgjd', $data);
	}

	public function estatus($istatus)
	{
		$this->db->select('e_status_name');
		$this->db->from('tr_status_document');
		$this->db->where('i_status', $istatus);
		return $this->db->get()->row()->e_status_name;
	}

	public function update_harga_produk($params = [])
	{
		$id_company = $params['id_company'];
		$id_product_base = $params['id_product_base'];
		$v_price = $params['v_price'];
		$d_berlaku = $params['d_berlaku'];
		$id_harga_kode = $params['id_harga_kode'];
		$id_satuan = $params['id_satuan'];

		$this->update_berlaku_produk($id_company, $id_product_base, $v_price, $d_berlaku, $id_harga_kode, $id_satuan);

		// TODO:: untuk template id dibuat dinamis
		$i_approve_urutan = 1;
		$i_status = 6;
		$id_jenis_barang_keluar = 1;

		$sql = <<<SQL
				INSERT INTO tr_harga_jualbrgjd (
					id_company, id_product_base, id_harga_kode, v_price, 
					d_berlaku,i_approve_urutan, i_status, id_jenis_barang_keluar, id_satuan
				)
				VALUES(
					$id_company, $id_product_base, $id_harga_kode, $v_price,
					'$d_berlaku', $i_approve_urutan, '$i_status', $id_jenis_barang_keluar, $id_satuan
				);	
		SQL;
		$this->db->query($sql);
	}

	public function update_berlaku_produk($id_company, $id_product_base, $v_price, $d_berlaku, $id_harga_kode = null, $id_satuan = null)
	{
		/** cek harga lama */
		$sql = <<<SQL
				SELECT * FROM tr_harga_jualbrgjd 
				WHERE id_company = $id_company AND id_product_base = $id_product_base and id_harga_kode = $id_harga_kode and id_satuan = $id_satuan
					AND (d_akhir IS NULL OR d_akhir >= now()::date) 
					ORDER BY d_akhir DESC LIMIT 1
		SQL;
		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			/** update harga produk lama */
			$exists = $query->row();
			$exists_id = $exists->id;

			$sql = <<<SQL
				UPDATE tr_harga_jualbrgjd SET d_akhir = (
					SELECT to_date('$d_berlaku', 'YYYY-MM-DD') - INTERVAL '1 day' AS d_akhir
				)
				WHERE id = $exists_id
			SQL;
			$this->db->query($sql);
		}
	}

	public function is_company_jasa()
	{
		$sql = <<<SQL
            SELECT e_jenis_company FROM public.company WHERE id = $this->id_company
        SQL;

		$query = $this->db->query($sql);
		if (@$query->num_rows() >= 1 && $query->row()->e_jenis_company == $this->COMPANY_JASA) {
			return true;
		}
		return false;
	}

	public function get_list_product($q = '')
	{
		$id_company = $this->id_company;

		$sql = <<<SQL
			SELECT
				a.id, a.i_product_base, a.e_product_basename,
				d.i_color,
				d.e_color_name,
				e.e_size_name,
				f.e_satuan_name
			FROM tr_product_base a
			INNER JOIN tr_color d ON d.i_color = a.i_color AND d.id_company = a.id_company
			LEFT JOIN tr_size e ON e.id = a.id_size AND e.f_status = 't'
			LEFT JOIN tr_satuan f ON f.i_satuan_code = a.i_satuan_code AND f.id_company = a.id_company
			WHERE a.id_company = '$id_company' AND a.f_status = 't' AND ( a.i_product_base ILIKE '%$q%'
			OR a.e_product_basename  ILIKE '%$q%'
			OR d.i_color ILIKE '%$q%'
			OR d.e_color_name ILIKE '%$q%'
			OR f.e_satuan_name ILIKE '%$q%'
			OR CONCAT(a.i_product_base, ' ', e_color_name, ' ', e.e_size_name, ' ') ILIKE '%$q%'
			OR CONCAT(a.i_product_base, ' ', e.e_size_name, ' ') ILIKE '%$q%')
			ORDER BY 2 ASC;
		SQL;

		return $this->db->query($sql);
	}

	public function get_list_product_makloon()
	{
		$where_and = '';
		if (!$this->is_company_jasa()) {
			$where_and = " AND a.id_company = $this->id_company ";
		}

		$sql = <<<SQL
                SELECT
                    a.i_product_base, a.e_product_basename,
                    d.i_color,
                    d.e_color_name,
                    e.e_size_name,
                    f.e_satuan_name
                FROM tr_product_base a
                INNER JOIN tr_color d ON d.i_color = a.i_color AND d.id_company = a.id_company
                LEFT JOIN tr_size e ON e.id = a.id_size
                LEFT JOIN tr_satuan f ON f.i_satuan_code = a.i_satuan_code AND f.id_company = a.id_company
                WHERE a.f_status = 't' $where_and
                ORDER BY 2 ASC
        SQL;

		return $this->db->query($sql);
	}

	public function get_list_harga_kode($id_company, $q = '')
	{
		$sql = <<<SQL
                SELECT id, i_harga, e_harga
                FROM tr_harga_kode 
                WHERE id_company = '$id_company'
                    AND f_status = 't'
                    AND (
                        i_harga ilike '%$q%' OR
                        e_harga ilike '%$q%'
                    )
                ORDER BY e_harga ASC
        SQL;

		return $this->db->query($sql);
	}

	public function get_list_jenis_barang_keluar()
	{
		$sql = <<<SQL
            SELECT id, e_jenis_name
            FROM tr_jenis_barang_keluar a
            ORDER BY 1, 2
        SQL;

		return $this->db->query($sql);
	}

	public function get_list_satuan($id_company, $q = '')
	{
		$sql = <<<SQL
            SELECT id, i_satuan_code, e_satuan_name
            FROM tr_satuan a
            WHERE a.id_company = '$id_company'
                    AND a.f_status = 't'
                    AND (
                        i_satuan_code ilike '%$q%' OR
                        e_satuan_name ilike '%$q%'
                    )
            ORDER BY e_satuan_name ASC
        SQL;

		return $this->db->query($sql);
	}

	public function get_data_harga_kode()
	{
		$sql = <<<SQL
                SELECT i_harga, e_harga, id
                FROM tr_harga_kode WHERE id_company = $this->id_company AND f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
		return $this->db->query($sql);
	}

	public function get_data_product()
	{
		$where_and = '';
		if (!$this->is_company_jasa()) {
			$where_and = " AND a.id_company = $this->id_company ";
		}

		$sql = <<<SQL
			SELECT a.id, i_product_base, e_product_basename, e_color_name, e_size_name, e_satuan_name
			FROM tr_product_base a
			INNER JOIN tr_color b on b.i_color = a.i_color AND b.id_company = a.id_company
			LEFT JOIN tr_size c on c.id = a.id_size AND c.f_status = 't'
			LEFT JOIN tr_satuan d on d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
			WHERE a.f_status = 't' $where_and
			ORDER BY 1, 2 ASC
		SQL;
		return $this->db->query($sql);
	}

	public function get_data_jenis_barang_keluar()
	{
		$sql = <<<SQL
            SELECT id, e_jenis_name
            FROM tr_jenis_barang_keluar a
            ORDER BY 1, 2
        SQL;

		return $this->db->query($sql);
	}

	public function get_data_satuan()
	{
		$sql = <<<SQL
            SELECT id, i_satuan_code, e_satuan_name
            FROM tr_satuan a
            WHERE a.id_company = '$this->id_company' AND a.f_status = 't'
            ORDER BY e_satuan_name ASC
        SQL;

		return $this->db->query($sql);
	}
}
/* End of file Mmaster.php */