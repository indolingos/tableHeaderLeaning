<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

	public $table_header = 'tm_bapb';
	public $table_item = 'tm_bapb_item';
	public $table_item_ekspedisi = 'tm_bapb_item_ekspedisi';
	public $I_TYPE_GUDANG_JADI = '04';
	public $KODE_DOKUMEN = 'BAPB';


	function data($i_menu, $folder, $dfrom, $dto)
	{
		$dfrom = formatYmd($dfrom);
		$dto = formatYmd($dto);

		$datatables = new Datatables(new CodeigniterAdapter);
		$sql = <<<SQL
			SELECT
				0 AS no,
				a.id,
				a.d_document,
				a.i_document,
				b.i_customer || ' - ' || b.e_customer_name AS e_customer_name,
				c.i_area || ' - ' || c.e_area AS e_area,
				a.v_total,
				a.e_remark,
				a.i_status,
				e_status_name,
				a.n_print,
				a.id_company,
				a.i_bagian,
				label_color,
				k.id_closing,
				'$i_menu' AS i_menu,
				'$folder' AS folder,
				'$dfrom' AS dfrom,
				'$dto' AS dto
			FROM tm_bapb a
			INNER JOIN tr_customer b ON b.id = a.id_customer
			INNER JOIN tr_area c ON c.id = a.id_area
			INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
			LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
			LEFT JOIN (
				SELECT
					b.id_closing,
					id_closing_transaction,
					a.i_periode,
					b.f_open_closing
				FROM tm_closing a
				INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
				WHERE a.id_company = $this->id_company
					AND b.f_open_closing = 'f' ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
			WHERE a.i_status <> '5'
				AND a.id_company = $this->id_company
				AND a.d_document BETWEEN '$dfrom' AND '$dto'
				AND a.i_bagian IN (
									SELECT i_bagian
									FROM tr_departement_cover
									WHERE i_departement = '$this->i_departement'
										AND username = '$this->username'
										AND id_company = $this->id_company
				)
			ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.d_document DESC
		SQL;
		$datatables->query($sql, FALSE);

		$datatables->edit('d_document', function ($data) {
			return date('d-m-Y', strtotime($data['d_document']));
		});

		$datatables->edit('e_status_name', function ($data) {
			return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
		});

		$datatables->edit('n_print', function ($data) {
			if ($data['n_print'] > 0) {
				$status = 'Sudah ' . $data['n_print'] . ' x';
				$warna  = 'info';
			} else {
				$status = 'Belum';
				$warna  = 'danger';
			}
			return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
		});

		$datatables->edit('v_total', function ($data) {
			return '<div class="text-right">' . formatRoundOrInt($data['v_total']) . '</div>';
		});

		$datatables->add('action', function ($data) {
			$id         = trim($data['id']);
			$i_menu     = $data['i_menu'];
			$i_status   = $data['i_status'];
			$folder     = $data['folder'];
			$dfrom      = $data['dfrom'];
			$dto        = $data['dto'];
			$id_closing        = $data['id_closing'];
			$data       = '';

			if (check_role($i_menu, 2)) {
				$data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$dfrom/$dto/$id/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;&nbsp;";
			}
			if ($id_closing == null) {
				if (check_role($i_menu, 3)) {
					if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
						$data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$dfrom/$dto/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;&nbsp;";
					}
				}
				if (check_role($i_menu, 7)) {
					if ($i_status == '2') {
						$data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$dfrom/$dto/$id/\",\"#main\"); return false;'><i class='ti-check-box'></i></a>&nbsp;&nbsp;&nbsp;";
					}
				}
				if (check_role($i_menu, 4) && ($i_status == '1')) {
					$data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close'></i></a>";
				}
				if (check_role($i_menu, 5)  && ($i_status == '6')) {
					$data .= "<a href=\"#\" title='Cetak' onclick='cetak(\"$id\"); return false;'><i class='ti-printer fa-lg mr-2 text-warning'></i></a>";
				}
			}
			return $data;
		});
		$datatables->hide('id');
		$datatables->hide('i_menu');
		$datatables->hide('i_status');
		$datatables->hide('folder');
		$datatables->hide('dfrom');
		$datatables->hide('dto');
		$datatables->hide('label_color');
		$datatables->hide('id');
		$datatables->hide('i_bagian');
		$datatables->hide('id');
		$datatables->hide('id_company');
		$datatables->hide('id_closing');

		return $datatables->generate();
	}

	public function bagian()
	{
		$this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
		$this->db->from('tr_bagian a');
		$this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
		$this->db->where('i_departement', $this->session->userdata('i_departement'));
		$this->db->where('username', $this->session->userdata('username'));
		$this->db->where('a.id_company', $this->id_company);
		$this->db->where('a.i_type', $this->I_TYPE_GUDANG_JADI);
		$this->db->order_by('e_bagian_name');
		return $this->db->get();
	}

	public function cek_kode($kode, $ibagian)
	{
		$this->db->select('i_dn_ap_retur_beli');
		$this->db->from('tm_dn_ap_retur_beli');
		$this->db->where('i_dn_ap_retur_beli', $kode);
		$this->db->where('i_bagian', $ibagian);
		$this->db->where('id_company', $this->idcompany);
		$this->db->where_not_in('i_status', '5');
		return $this->db->get();
	}

	public function runningnumber($d_document, $i_bagian, $i_area)
	{
		$kode = $this->KODE_DOKUMEN;
		$periode = date('ym', strtotime($d_document));
		$tahun = date('Y', strtotime($d_document));
		if ($periode >= get_date_cutoff_running_number()) {
			return $this->M_custom->running_number($this->i_menu, $periode, $tahun, $i_bagian, $i_area);
		}

		/** by tipe bagian */
		$sql = <<<SQL
			WITH CTE AS (
				SELECT i_type FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
			)
			SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS number_doc
			FROM $this->table_header a
			INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
			WHERE b.i_type IN (SELECT i_type FROM CTE)
				AND a.id_company = $this->id_company
				AND to_char(d_document, 'yymm') = '$periode'
				AND i_status <> '5'
				AND i_document LIKE '%$kode%';
		SQL;

		$query = $this->db->query($sql);
		$number_doc = $query->row()->number_doc;
		$number_doc = intval($number_doc) + 1;

		return $kode . '-' . $periode . '-' . sprintf('%06d', $number_doc);
	}

	public function running_number($d_document, $i_bagian, $i_area)
	{
		$periode = date('ym', strtotime($d_document));
		$tahun = date('Y', strtotime($d_document));
		if ($periode >= get_date_cutoff_running_number()) {
			return $this->M_custom->running_number($this->i_menu, $periode, $tahun, $i_bagian, $i_area);
		}

		require_once APPPATH . 'libraries/Running_number.php';

		$running_number = new Running_number($i_bagian, null, $d_document, $this->table_header, null, null, null, null, null, 'BPB');
		return $running_number->generate();
	}

	public function supplier($cari)
	{
		return $this->db->query(
			"SELECT DISTINCT a.* /*, b.id as id_nota_retur*/
			FROM tr_supplier a
			JOIN tm_nota_retur_beli b  ON (a.id = b.id_supplier AND a.id_company = b.id_company)
			WHERE b.id NOT IN 
					(SELECT id_retur_beli FROM tm_dn_ap_retur_beli_item)
			AND b.i_status = '6' AND a.e_supplier_name ILIKE '%$cari%'
			AND a.id_company = '$this->idcompany'
			",
			FALSE
		);
	}

	public function getreferensi($isupplier)
	{
		return $this->db->query(
			"SELECT a.id, a.i_document, to_char(a.d_document, 'dd-mm-yyyy') as d_document 
			FROM tm_nota_retur_beli a
			JOIN tr_supplier b ON (a.id_supplier = b.id AND a.id_company = b.id_company)
			WHERE a.id NOT IN (
				SELECT id_retur_beli FROM tm_dn_ap_retur_beli_item
			)  
			AND a.i_status = '6' 
			AND a.id_supplier = '$isupplier'
			AND a.id_company = '$this->idcompany'
		",
			FALSE
		);
	}

	public function getdetailreff($ireferensi, $isupplier)
	{
		$in_str = "'" . implode("', '", $ireferensi) . "'";
		$and   = "AND a.id_document IN (" . $in_str . ")";
		return $this->db->query(
			"SELECT a.id_document, b.i_document, a.id_material, c.i_material, c.e_material_name, a.n_retur, a.v_price 
			FROM tm_nota_retur_beli_item a
			JOIN tm_nota_retur_beli b ON (a.id_document = b.id AND a.id_company = b.id_company)
			JOIN tr_material c ON (a.id_material = c.id AND a.id_company =  c.id_company)
			WHERE b.id_supplier = '$isupplier'
			AND a.id_company = '$this->idcompany'
			$and",
			FALSE
		);
	}

	public function runningid()
	{
		$this->db->select('max(id) AS id');
		$this->db->from('tm_dn_ap_retur_beli');
		return $this->db->get()->row()->id + 1;
	}

	public function insertheader($id_company, $i_bagian, $i_document, $d_document, $id_area, $id_customer, $id_shipment_list, $n_bal, $e_remark, $v_total)
	{
		$data = [
			'id_company' => $id_company,
			'i_bagian' => $i_bagian,
			'i_document' => $i_document,
			'd_document' => $d_document,
			'id_area' => $id_area,
			'id_customer' => $id_customer,
			'id_shipment_list' => $id_shipment_list,
			'n_bal' => $n_bal,
			'e_remark' => $e_remark,
			'v_total' => $v_total
		];
		$this->db->insert($this->table_header, $data);
	}

	public function insert_item_do($id_document, $id_document_ref, $v_total, $e_remark, $n_item_no)
	{
		$data = [
			'id_document' => $id_document,
			'id_document_ref' => $id_document_ref,
			'v_total' => $v_total,
			'e_remark' => $e_remark,
			'n_item_no' => $n_item_no,
		];
		$this->db->insert($this->table_item, $data);
	}

	public function insert_item_ekspedisi($id_document, $id_shipment_list_ekspedisi, $e_remark, $n_item_no)
	{
		$data = [
			'id_document' => $id_document,
			'id_shipment_list_ekspedisi' => $id_shipment_list_ekspedisi,
			'e_remark' => $e_remark,
			'n_item_no' => $n_item_no,
		];
		$this->db->insert($this->table_item_ekspedisi, $data);
	}

	public function data_header($id)
	{
		$sql = <<<SQL
			SELECT a.*, d.e_bagian_name, b.i_customer, b.e_customer_name, b.e_customer_address, f.e_city_name, c.i_area, c.e_area, e.e_shipment_list_name
			FROM $this->table_header a
			INNER JOIN tr_customer b ON b.id = a.id_customer
			INNER JOIN tr_area c ON c.id = a.id_area
			INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
			INNER JOIN tr_shipment_list e ON e.id = a.id_shipment_list
			LEFT JOIN tr_city f ON f.id = b.id_city
			WHERE a.id = $id
		SQL;

		return $this->db->query($sql, FALSE);
	}

	public function data_detail($id)
	{
		$sql = <<<SQL
			SELECT a.*, b.i_document, b.d_document 
			FROM $this->table_item a
			INNER JOIN tm_sj b ON b.id = a.id_document_ref
			WHERE a.id_document = $id
			ORDER BY 1 ASC
		SQL;
		return $this->db->query($sql);
	}

	public function data_detail_ekspedisi($id)
	{
		$sql = <<<SQL
			SELECT a.*, b.i_sl_ekspedisi, b.e_sl_ekspedisi, b.e_sl_ekspedisi_address
			FROM $this->table_item_ekspedisi a
			INNER JOIN tr_sl_ekspedisi b ON b.id = a.id_shipment_list_ekspedisi
			WHERE a.id_document = $id
			ORDER BY 1 ASC
		SQL;
		return $this->db->query($sql);
	}

	public function updateheader($id, $id_company, $i_bagian, $i_document, $d_document, $id_area, $id_customer, $id_shipment_list, $n_bal, $e_remark, $v_total)
	{
		$data = [
			'id_company' => $id_company,
			'i_bagian' => $i_bagian,
			'i_document' => $i_document,
			'd_document' => $d_document,
			'id_area' => $id_area,
			'id_customer' => $id_customer,
			'id_shipment_list' => $id_shipment_list,
			'n_bal' => $n_bal,
			'e_remark' => $e_remark,
			'v_total' => $v_total,
			'd_update' => 'now()'
		];
		$this->db->where('id', $id);
		$this->db->update($this->table_header, $data);
	}

	public function deletedetail($id)
	{
		$this->db->query("DELETE FROM tm_dn_ap_retur_beli_item WHERE id_dn_ap_retur_beli='$id'", false);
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
		if ($istatus == '6') {
			$data = array(
				'i_status'  => $istatus,
				'e_approve' => $this->session->userdata('username'),
				'd_approve' => date('Y-m-d'),
			);
		} else {
			$data = array(
				'i_status' => $istatus,
			);
		}
		$this->db->where('id', $id);
		$this->db->update($this->table_header, $data);
	}

	public function cek_header_print($id)
	{
		$sql = <<<SQL
			SELECT
				DISTINCT a.id,
				a.i_dn_ap_retur_beli AS i_document,
				a.d_dn_ap_retur_beli AS d_document,
				a.i_bagian, j.i_pajak AS i_faktur_pajak,
				c.id_supplier,
				d.e_supplier_name, d.e_supplier_address, d.e_supplier_city,
				b.id_retur_beli AS id_document_reff,
				c.i_document AS i_document_reff,
				to_char(c.d_document, 'dd-mm-yyyy') AS d_document_reff,
				a.v_total,
				0 AS v_diskon, 
				COALESCE(a.v_total_dpp, a.v_total) v_total_dpp,
				COALESCE(l1.v_total_ppn, 0) v_total_ppn,
				a.i_status,
				a.e_remark,
				d.f_pkp,
				d.i_supplier,
				d.i_supplier_npwp,
				j.d_pajak AS d_faktur_pajak,
				sum((h.v_price_ppn - h.v_price) * b.n_quantity) AS v_total_ppn_op,
				sum(h.v_price * b.n_quantity) AS v_total_dpp_op
			FROM tm_dn_ap_retur_beli a
			INNER JOIN tm_dn_ap_retur_beli_item b ON (a.id = b.id_dn_ap_retur_beli AND a.id_company = b.id_company)
			INNER JOIN tr_material m ON m.i_material = b.i_material AND m.id_company = b.id_company 
			INNER JOIN tr_supplier d ON (a.i_supplier = d.i_supplier AND a.id_company = d.id_company)
			INNER JOIN tm_nota_retur_beli c ON (b.id_retur_beli = c.id AND d.id = c.id_supplier AND a.id_company = c.id_company)
			LEFT JOIN tm_nota_retur_beli_item e ON e.id_document = c.id AND e.id_material = m.id
			LEFT JOIN tm_retur_belibahanbaku_item f ON f.id_retur_beli = e.id_referensi AND f.i_material = m.i_material 
			LEFT JOIN tm_btb_item g ON g.id_btb = f.id_btb AND g.i_material = f.i_material 
			LEFT JOIN tm_opbb_item h ON h.id_op = g.id_op AND h.i_material = g.i_material
			LEFT JOIN tm_notabtb_item i ON i.id_btb = g.id_btb
			LEFT JOIN tm_notabtb j ON j.id = i.id_nota
			LEFT JOIN public.tr_tax_amount k ON j.d_nota BETWEEN k.d_start AND k.d_finish,
			LATERAL (
					SELECT
						CASE WHEN d.f_pkp = 't' THEN 
							(COALESCE(a.v_total_dpp, a.v_total) * k.n_tax)/ 100 
							ELSE 0
						END AS v_total_ppn 
			) l1
			WHERE a.id = $id
			GROUP BY 1,2,3,4,5,6,7,8,9,10,
			11,12,13,14,15,16,17,18,19,20,
			21,22
		SQL;
		return $this->db->query($sql, FALSE);
	}

	public function cek_detail_print($id)
	{
		$sql = <<<SQL
			SELECT a.id_company, 
				a.id_dn_ap_retur_beli AS id_document, 
				a.id_retur_beli as id_document_reff, 
				c.i_document as i_document_ref, 
				d.id AS id_material, 
				d.i_material, 
				d.e_material_name,
				a.n_quantity, 
				COALESCE(j.v_price_manual, a.v_price) AS v_price,
				COALESCE((j.v_price_manual * a.n_quantity), a.v_price_total) AS v_price_total,
				COALESCE((j.v_price_manual * a.n_quantity), a.v_dpp) AS v_dpp,
				COALESCE(j.v_ppn, a.v_ppn) v_ppn,
				0 AS n_diskon1,
				0 AS n_diskon2,
				0 AS n_diskon3,
				g.i_satuan_code
			FROM tm_dn_ap_retur_beli_item a 
			INNER JOIN tm_dn_ap_retur_beli b ON (a.id_dn_ap_retur_beli = b.id AND a.id_company = b.id_company)
			INNER JOIN tr_supplier e ON (b.i_supplier = e.i_supplier AND b.id_company = e.id_company)
			INNER JOIN tm_nota_retur_beli c ON (a.id_retur_beli = c.id AND e.id = c.id_supplier AND a.id_company = c.id_company)
			INNER JOIN tr_material d ON (a.i_material = d.i_material AND a.id_company = d.id_company)
			LEFT JOIN tm_nota_retur_beli_item f ON f.id_document = c.id AND f.id_material = d.id
			LEFT JOIN tm_retur_belibahanbaku_item g ON g.id_retur_beli = f.id_referensi AND g.i_material = d.i_material 
			LEFT JOIN tm_btb_item h ON h.id_btb = g.id_btb AND h.i_material = g.i_material 
			LEFT JOIN tm_opbb_item i ON i.id_op = h.id_op AND i.i_material = h.i_material
			LEFT JOIN tm_notabtb_item j ON j.id_btb = g.id_btb AND j.i_material = a.i_material AND g.id_company = a.id_company
			LEFT JOIN tm_notabtb k ON k.id = j.id_nota
			WHERE a.id_dn_ap_retur_beli = '$id'
		SQL;

		return $this->db->query($sql);
	}

	public function get_list_area($q = '')
	{
		$sql = <<<SQL
			SELECT id, a.i_area, e_area
			FROM tr_area a
			INNER JOIN public.tm_user_area b on (b.id_company = any(a.id_company) and a.i_area = b.i_area)
			WHERE f_status = 't' and b.id_company = '$this->id_company' and b.username = '$this->username' 
			AND (a.e_area ILIKE '%$q%' OR a.i_area ILIKE '%$q%')
			ORDER BY CASE WHEN e_area = 'PUSAT' THEN 0 ELSE 1 END, 3 ASC
		SQL;
		return $this->db->query($sql);
	}

	public function get_list_customer($q = '', $id_area)
	{
		$sql = <<<SQL
			SELECT a.id, i_customer, e_customer_name FROM tr_customer a
			INNER JOIN tr_type_industry b on (b.i_type_industry = a.i_type_industry AND a.id_company = b.id_company)
			where a.id_company = $this->id_company AND (i_customer ILIKE '%$q%' OR e_customer_name ILIKE '%$q%')
			AND a.f_status = 't' and a.id_area  = '$id_area'
			ORDER by e_customer_name ASC
		SQL;
		return $this->db->query($sql);
	}

	public function get_list_shipment_list($q = '')
	{
		$sql = <<<SQL
			SELECT a.id, i_shipment_list, e_shipment_list_name 
			FROM tr_shipment_list a
			WHERE a.f_status = 't'
			AND (i_shipment_list ILIKE '%$q%' OR e_shipment_list_name ILIKE '$q')
			ORDER BY CASE WHEN f_default = 't' THEN 0 ELSE 1 END, 3 ASC
		SQL;
		return $this->db->query($sql);
	}

	public function get_list_document_ref($q = '', $id_customer)
	{
		$sql = <<<SQL
			SELECT *, to_char(d_document, 'dd-MM-YYYY') AS d_document_dmy FROM tm_sj 
			WHERE i_status = '6' 
				AND id_customer = $id_customer
				AND (i_document ILIKE '%$q%')
				ORDER BY d_document DESC, 1 DESC
				LIMIT 1000
		SQL;
		return $this->db->query($sql);
	}

	public function get_list_shipment_list_ekspedisi($q = '')
	{
		$sql = <<<SQL
			SELECT *,
				i_sl_ekspedisi||' - '||e_sl_ekspedisi||' - '||
				CASE 
					WHEN length (e_sl_ekspedisi_address) > 20 THEN 
						LEFT(e_sl_ekspedisi_address, 20)||'..'
					ELSE e_sl_ekspedisi_address			
				END AS text_ekspedisi
			FROM tr_sl_ekspedisi 
			WHERE f_sl_ekspedisi_active = 't' and id_company = $this->id_company
				AND (i_sl_ekspedisi ILIKE '%$q%'
					OR e_sl_ekspedisi ILIKE '%$q%'
					OR e_sl_ekspedisi_address ILIKE '%$q%'
				)
		SQL;
		return $this->db->query($sql);
	}

	public function delete_item_do($id_document)
	{
		$sql = <<<SQL
			DELETE FROM $this->table_item WHERE id_document = $id_document
		SQL;
		return $this->db->query($sql);
	}

	public function delete_item_ekspedisi($id_document)
	{
		$sql = <<<SQL
			DELETE FROM $this->table_item_ekspedisi WHERE id_document = $id_document
		SQL;
		return $this->db->query($sql);
	}

	public function get_company()
	{
		$sql = <<<SQL
			SELECT * FROM public.company WHERE id = $this->id_company
		SQL;
		return $this->db->query($sql);
	}

	public function updateprint($id)
	{
		$this->db->query("UPDATE $this->table_header SET n_print = n_print + 1 WHERE id = $id");
	}
}
/* End of file Mmaster.php */