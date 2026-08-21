<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
	public $idcompany;

	function __construct()
	{
		parent::__construct();
		$this->idcompany = $this->session->id_company;
	}

	function data($i_menu, $folder, $dfrom, $dto)
	{
		$datatables = new Datatables(new CodeigniterAdapter);
		$idcompany  = $this->session->userdata('id_company');
		$i_departement = $this->session->userdata('i_departement');
		$username = $this->session->userdata('username');

		$dfrom = formatYmd($dfrom);
		$dto = formatYmd($dto);

		$datatables = new Datatables(new CodeigniterAdapter);
		$datatables->query(
			"SELECT no,id,i_ap_cn,d_document,id_supplier,e_supplier_name,v_total,e_remark,i_status, i_level, e_level_name, e_status_name,id_company,i_bagian,label_color,id_closing,i_menu,folder,dfrom,dto FROM (
			SELECT a.id AS no,
				a.id,
				a.i_ap_cn,
				to_char(a.d_ap_cn, 'dd-mm-yyyy') as d_document,
				e.id AS id_supplier,
				e.e_supplier_name,
				a.v_total,
				a.e_remark,
				a.i_status,
				e_status_name,
				a.id_company,
				a.i_bagian,
                f.i_level,
                l.e_level_name,
				label_color,
				k.id_closing,
				'$i_menu' AS i_menu,
				'$folder' AS folder,
				'$dfrom' AS dfrom,
				'$dto' AS dto
			FROM tm_ap_cn a
			INNER JOIN tr_status_document d ON (d.i_status = a.i_status) 
			INNER JOIN tr_supplier e ON (a.i_supplier = e.i_supplier AND a.id_company = e.id_company)
			LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$i_menu')			
            LEFT JOIN public.tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
			LEFT JOIN (
				SELECT b.id_closing, id_closing_transaction,
				a.i_periode, b.f_open_closing
				FROM tm_closing a
				INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
				WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
			) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_ap_cn, 'yyyymm'))
			WHERE
				a.i_status <> '5' 
			AND
				a.id_company = '$idcompany' 
				AND a.d_ap_cn between '$dfrom' and '$dto'
				AND a.i_bagian IN (
					SELECT
						i_bagian
					FROM
						tr_departement_cover
					WHERE
						i_departement = '$i_departement'
						AND username = '$username'
						AND id_company = '$idcompany'
				)
			ORDER BY
				a.i_ap_cn ASC
			) a
			ORDER By case when a.i_status = '2' then 1 else 2 end
		",
			FALSE
		);

		$datatables->edit('e_status_name', function ($data) {
			$i_status = $data['i_status'];
			if ($i_status == '2') {
				$data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
			}
			return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
		});

		$datatables->edit('v_total', function ($data) {
			return '<div class="text-right">' . formatRoundOrInt($data['v_total']) . '</div>';
		});

		$datatables->add('action', function ($data) {
			$id         = trim($data['id']);
			$idsupplier = $data['id_supplier'];
			$i_menu     = $data['i_menu'];
			$i_status   = $data['i_status'];
			$folder     = $data['folder'];
			$dfrom      = $data['dfrom'];
			$dto        = $data['dto'];
			$id_closing        = $data['id_closing'];
			$data       = '';

			if (check_role($i_menu, 2)) {
				$data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$dfrom/$dto/$id/$idsupplier/\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-2x'></i></a>";
			}
			if ($id_closing == null) {
				if (check_role($i_menu, 3)) {
					if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
						$data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$dfrom/$dto/$id/$idsupplier/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x mr-3'></i></a>";
					}
				}
				if (check_role($i_menu, 7)) {
					if ($i_status == '2') {
						$data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$dfrom/$dto/$id/$idsupplier/\",\"#main\"); return false;'><i class='ti-check-box fa-2x text-primary mr-3'></i></a>";
					}
				}
				if (check_role($i_menu, 4) && ($i_status == '1')) {
					$data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-2x text-danger mr-3'></i></a>";
				}
				/* if (check_role($i_menu, 5)  && ($i_status == '6')) {
					$data .= "<a href=\"#\" title='Cetak' onclick='cetak(\"$id\", \"$idsupplier\"); return false;'><i class='ti-printer fa-2x mr-3 text-inverse'></i></a>";
				} */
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
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
		$datatables->hide('id');
		$datatables->hide('i_bagian');
		$datatables->hide('id');
		$datatables->hide('id_supplier');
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
		$this->db->where('a.id_company', $this->idcompany);
		$this->db->where('a.i_type', '15');
		$this->db->order_by('e_bagian_name');
		return $this->db->get();
	}

	public function cek_kode($kode, $ibagian)
	{
		$this->db->select('i_ap_cn');
		$this->db->from('tm_ap_cn');
		$this->db->where('i_ap_cn', $kode);
		$this->db->where('i_bagian', $ibagian);
		$this->db->where('id_company', $this->idcompany);
		$this->db->where_not_in('i_status', '5');
		return $this->db->get();
	}

	public function runningnumber($thbl, $tahun, $ibagian)
	{
		if ($thbl >= get_date_cutoff_running_number()) {
			return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, $ibagian);
		}
		$cek = $this->db->query(
			"SELECT 
                substring(i_ap_cn, 1, 4) AS kode 
            FROM tm_ap_cn 
            WHERE i_status <> '5'
            AND id_company = '$this->idcompany'
            ORDER BY id DESC"
		);
		if ($cek->num_rows() > 0) {
			$kode = $cek->row()->kode;
		} else {
			$kode = 'APCN';
		}
		$query  = $this->db->query(
			"SELECT
                max(substring(i_ap_cn, 11, 6)) AS max
            FROM
                tm_ap_cn
            WHERE to_char (d_ap_cn, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND id_company = '$this->idcompany'
            AND substring(i_ap_cn, 1, 4) = '$kode'
            AND substring(i_ap_cn, 6, 4) = '$thbl'
        ",
			false
		);
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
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
			$nomer  = $kode . "-" . $thbl . "-" . $number;
			return $nomer;
		}
	}

	public function supplier($cari)
	{
		return $this->db->query(
			"SELECT DISTINCT a.* 
			FROM tr_supplier a
			WHERE a.id IN (
				select distinct b.id from tm_notabtb tn INNER JOIN tr_supplier b ON b.i_supplier = tn.i_supplier  AND b.id_company = tn.id_company where tn.id_company = $this->id_company and i_status='11' and v_sisa>0
				union all
				select distinct tn.id_supplier FROM tm_faktur_makloon_barang_jadi tn where tn.id_company =$this->id_company and i_status='11' and v_sisa>0
				union all
				select distinct tn.id_supplier FROM tm_faktur_makloon_material tn where tn.id_company =$this->id_company and i_status='11' and v_sisa>0
				union all
				select distinct tn.id_supplier FROM tm_faktur_makloon_panel tn where tn.id_company =$this->id_company and i_status='11' and v_sisa>0
			) AND (a.e_supplier_name ILIKE '%$cari%' OR a.i_supplier ILIKE '%$cari%')
			AND a.id_company = '$this->idcompany'
			order by e_supplier_name",
			FALSE
		);
	}

	public function coa($cari = null)
	{
		return $this->db->query(
			"SELECT a.id, a.i_coa, a.e_coa_name
			FROM tr_coa a
			WHERE (a.e_coa_name ILIKE '%$cari%' or a.i_coa ILIKE '%$cari%')
			AND f_ap_cn='t'
			order by a.e_coa_name, a.i_coa",
			FALSE
		);
	}

	public function runningid()
	{
		$this->db->select('max(id) AS id');
		$this->db->from('tm_ap_cn');
		return $this->db->get()->row()->id + 1;
	}

	public function insertheader($id, $i_ap_cn, $d_ap_cn, $ibagian, $isupplier, $id_coa, $ireferensi, $vtotal, $eremark)
	{
		$idcompany  = $this->session->userdata('id_company');

		$number = $this->runningnumber(date('ym', strtotime($d_ap_cn)), date('Y', strtotime($d_ap_cn)), $ibagian);

		$data = array(
			'id'                   => $id,
			'i_ap_cn'              => $number,
			'd_ap_cn'              => $d_ap_cn,
			'i_bagian'             => $ibagian,
			'i_supplier'           => $this->db->query("SELECT i_supplier FROM tr_supplier WHERE id = '$isupplier'")->row()->i_supplier,
			'id_coa'               => $id_coa,
			'i_referensi'          => $ireferensi,
			'v_total'              => $vtotal,
			'v_sisa'               => $vtotal,
			'e_remark'             => $eremark,
			'id_company'           => $idcompany,
			'd_entry'              => current_datetime(),
		);
		$this->db->insert('tm_ap_cn', $data);

		return $number;
	}

	public function cek_header($id, $idsupplier)
	{
		$this->db->select(
			"DISTINCT a.id,
				a.i_ap_cn AS i_document,
				a.d_ap_cn AS d_document,
				a.i_bagian,
				d.id id_supplier,
				d.e_supplier_name,
				a.id_coa,
				tc.i_coa,
				tc.e_coa_name,
				a.i_referensi,
				a.v_total,
				a.i_status,
				a.e_remark
			FROM 
				tm_ap_cn a
			JOIN tr_supplier d
				ON (a.i_supplier = d.i_supplier AND a.id_company = d.id_company)
			JOIN tr_coa tc
				ON (tc.id = a.id_coa)
			WHERE
				a.id = '$id' 
				AND d.id = '$idsupplier' 
				AND a.id_company = '$this->idcompany'
			",
			FALSE
		);
		return $this->db->get();
	}

	public function updateheader($id, $i_ap_cn, $d_ap_cn, $ibagian, $isupplier, $id_coa, $ireferensi, $vtotal, $eremark)
	{
		$data = array(
			'd_ap_cn'              => $d_ap_cn,
			'i_bagian'             => $ibagian,
			'i_supplier'           => $this->db->query("SELECT i_supplier FROM tr_supplier WHERE id = '$isupplier'")->row()->i_supplier,
			'id_coa'               => $id_coa,
			'i_referensi'          => $ireferensi,
			'v_total'              => $vtotal,
			'v_sisa'               => $vtotal,
			'e_remark'             => $eremark,
			'i_status'             => '1',
			'd_update'             => current_datetime(),
		);
		$this->db->where('id', $id);
		$this->db->update('tm_ap_cn', $data);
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
		$this->db->update('tm_ap_cn', $data);
	}

	public function cek_header_print($id)
	{
		$sql = <<<SQL
			SELECT
				DISTINCT a.id,
				a.i_ap_cn AS i_document,
				a.d_ap_cn AS d_document,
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
			FROM tm_ap_cn a
			INNER JOIN tm_ap_cn_item b ON (a.id = b.id_ap_cn AND a.id_company = b.id_company)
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
				a.id_ap_cn AS id_document, 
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
			FROM tm_ap_cn_item a 
			INNER JOIN tm_ap_cn b ON (a.id_ap_cn = b.id AND a.id_company = b.id_company)
			INNER JOIN tr_supplier e ON (b.i_supplier = e.i_supplier AND b.id_company = e.id_company)
			INNER JOIN tm_nota_retur_beli c ON (a.id_retur_beli = c.id AND e.id = c.id_supplier AND a.id_company = c.id_company)
			INNER JOIN tr_material d ON (a.i_material = d.i_material AND a.id_company = d.id_company)
			LEFT JOIN tm_nota_retur_beli_item f ON f.id_document = c.id AND f.id_material = d.id
			LEFT JOIN tm_retur_belibahanbaku_item g ON g.id_retur_beli = f.id_referensi AND g.i_material = d.i_material 
			LEFT JOIN tm_btb_item h ON h.id_btb = g.id_btb AND h.i_material = g.i_material 
			LEFT JOIN tm_opbb_item i ON i.id_op = h.id_op AND i.i_material = h.i_material
			LEFT JOIN tm_notabtb_item j ON j.id_btb = g.id_btb AND j.i_material = a.i_material AND g.id_company = a.id_company
			LEFT JOIN tm_notabtb k ON k.id = j.id_nota
			WHERE a.id_ap_cn = '$id'
		SQL;

		return $this->db->query($sql);
	}
}
/* End of file Mmaster.php */