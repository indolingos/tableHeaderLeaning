<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

	public $table_header = 'tm_bapb_sjp';
	public $table_item = 'tm_bapb_sjp_item';
	public $table_item_ekspedisi = 'tm_bapb_sjp_item_ekspedisi';
	public $I_TYPE_GUDANG_JADI = '04';
	public $KODE_DOKUMEN = 'BAPBSJP';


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
				c.e_area,
				a.v_total,
				a.e_sopir_name,
				a.e_nomor_polisi,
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
			FROM $this->table_header a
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

	public function insertheader($id_company, $i_bagian, $i_document, $d_document, $id_area, $id_shipment_list, $id_shipment_list_via, $e_sopir_name, $e_nomor_polisi,  $e_remark, $n_bal, $v_total)
	{
		$data = [
			'id_company' => $id_company,
			'i_bagian' => $i_bagian,
			'i_document' => $i_document,
			'd_document' => $d_document,
			'id_area' => $id_area,
			'id_shipment_list' => $id_shipment_list,
			'id_shipment_list_via' => $id_shipment_list_via,
			'e_sopir_name' => $e_sopir_name,
			'e_nomor_polisi' => $e_nomor_polisi,
			'e_remark' => $e_remark,
			'n_bal' => $n_bal,
			'v_total' => $v_total
		];
		$this->db->insert($this->table_header, $data);
	}

	public function insert_item_sjp($id_document, $id_document_ref, $id_bagian_terima, $v_total, $e_remark, $n_item_no)
	{
		$data = [
			'id_document' => $id_document,
			'id_document_ref' => $id_document_ref,
			'id_bagian_terima' => $id_bagian_terima,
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
			SELECT a.id,a.id_company,a.i_bagian,a.i_document,a.d_document,a.id_shipment_list
				, a. id_shipment_list_via,a.id_area,a.e_nomor_polisi,a.e_sopir_name,a.v_total
				, a.e_remark, a.d_entry, a.d_update,a.n_bal,a.n_print,a.i_status,a.i_approve_urutan,a.e_approve,a.d_approve
				, d.e_bagian_name, c.i_area, c.e_area, e.e_shipment_list_name, f.e_shipment_list_via_name
				, string_agg(g.i_document, ', ') as i_sj
			FROM $this->table_item b
			INNER JOIN $this->table_header a ON a.id = b.id_document
			INNER JOIN tr_area c ON c.id = a.id_area
			INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian AND d.id_company = a.id_company
			INNER JOIN tr_shipment_list e ON e.id = a.id_shipment_list
			INNER JOIN tr_shipment_list_via f ON f.id = a.id_shipment_list_via
			INNER JOIN tm_sjp g ON g.id = b.id_document_ref
			WHERE a.id = $id
			GROUP BY a.id,a.id_company,a.i_bagian,a.i_document,a.d_document,a.id_shipment_list
				, a. id_shipment_list_via,a.id_area,a.e_nomor_polisi,a.e_sopir_name,a.v_total
				, a.e_remark, a.d_entry, a.d_update,a.n_bal,a.n_print,a.i_status,a.i_approve_urutan,a.e_approve,a.d_approve
				, d.e_bagian_name, c.i_area, c.e_area, e.e_shipment_list_name, f.e_shipment_list_via_name
		SQL;
		return $this->db->query($sql, FALSE);
	}

	public function data_detail($id)
	{
		$sql = <<<SQL
			SELECT a.*, b.i_document, b.d_document, c.e_bagian_name AS e_bagian_name_terima 
			FROM $this->table_item a
			INNER JOIN tm_sjp b ON b.id = a.id_document_ref
			INNER JOIN tr_bagian c ON c.id = a.id_bagian_terima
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

	public function updateheader($id, $id_company, $i_bagian, $i_document, $d_document, $id_area, $id_shipment_list, $id_shipment_list_via, $e_sopir_name, $e_nomor_polisi, $e_remark, $v_total)
	{
		$data = [
			'id_company' => $id_company,
			'i_bagian' => $i_bagian,
			'i_document' => $i_document,
			'd_document' => $d_document,
			'id_area' => $id_area,
			'id_shipment_list' => $id_shipment_list,
			'id_shipment_list_via' => $id_shipment_list_via,
			'e_sopir_name' => $e_sopir_name,
			'e_nomor_polisi' => $e_nomor_polisi,
			'e_remark' => $e_remark,
			'v_total' => $v_total,
			'd_update' => 'now()'
		];
		$this->db->where('id', $id);
		$this->db->update($this->table_header, $data);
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

	public function get_list_shipment_list_via($q = '')
	{
		$sql = <<<SQL
			SELECT a.id, i_shipment_list_via, e_shipment_list_via_name 
			FROM tr_shipment_list_via a
			WHERE a.f_status = 't'
			AND (i_shipment_list_via ILIKE '%$q%' OR e_shipment_list_via_name ILIKE '$q')
			ORDER BY 3 ASC
		SQL;
		return $this->db->query($sql);
	}

	public function get_list_document_ref($q = '', $id_area)
	{
		$sql = <<<SQL
			SELECT a.*, to_char(a.d_document, 'dd-MM-YYYY') AS d_document_dmy, b.id_bagian AS id_bagian_terima, c.e_bagian_name AS e_bagian_name_terima
			FROM tm_sjp a
			INNER JOIN tm_spmb b ON b.id = a.id_document_reff
			INNER JOIN tr_bagian c ON c.id = b.id_bagian 
			WHERE a.i_status = '6' AND b.i_status = '6'
				AND a.id_area = $id_area
				AND a.id_company = $this->id_company
				AND (a.i_document ILIKE '%%')
			ORDER BY a.d_document DESC, 1 DESC LIMIT 1000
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

	public function delete_item_sjp($id_document)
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