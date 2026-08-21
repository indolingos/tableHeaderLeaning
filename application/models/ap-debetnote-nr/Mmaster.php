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
			"SELECT no,id,i_dn_nr,d_document,id_supplier,e_supplier_name, e_coa_name, v_total,e_remark,i_status, i_level, e_level_name, e_status_name,id_company,i_bagian,label_color,id_closing,i_menu,folder,dfrom,dto FROM (
			SELECT
				a.id AS no,
				a.id,
				a.i_dn_nr,
				to_char(a.d_dn_nr, 'dd-mm-yyyy') as d_document,
				e.id AS id_supplier,
				concat(e.i_supplier, ' - ', e.e_supplier_name) as e_supplier_name,
				concat(coa.i_coa, ' - ', coa.e_coa_name) as e_coa_name,
				a.i_referensi,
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
			FROM
				tm_dn_nr a
			INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
			INNER JOIN tr_supplier e ON (a.i_supplier = e.i_supplier AND a.id_company = e.id_company)
			inner join tr_coa coa on (coa.id = a.id_coa)
			LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$i_menu')
			LEFT JOIN public.tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
			LEFT JOIN (
				SELECT b.id_closing, id_closing_transaction,
				a.i_periode, b.f_open_closing
				FROM tm_closing a
				INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
				WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
			) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_dn_nr, 'yyyymm'))
			WHERE
				a.i_status <> '5'
			AND
				a.id_company = '$idcompany'
				AND a.d_dn_nr between '$dfrom' and '$dto'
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
				a.i_dn_nr ASC
			) a
			ORDER By case when a.i_status = '2' then 1 else 2 end
		", FALSE);

		$datatables->edit('e_status_name', function ($data) {
			$i_status = $data['i_status'];
			if ($i_status == '2') {
				$data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
			}
			return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
		});

		$datatables->edit('v_total', function ($data) {
			return '<div class="text-right"> Rp. '.formatRoundOrInt($data['v_total']).'</div>';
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
			if($id_closing == null) {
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
				// if (check_role($i_menu, 5)  && ($i_status == '6')) {
    //                 $data .= "<a href=\"#\" title='Cetak' onclick='cetak(\"$id\", \"$idsupplier\"); return false;'><i class='ti-printer fa-lg mr-2 text-warning'></i></a>";
    //             }
			}
			return $data;
		});
		$datatables->hide('id');
		$datatables->hide('i_menu');
		$datatables->hide('i_status');
		$datatables->hide('folder');
		$datatables->hide('dfrom');
		$datatables->hide('dto');
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
		$datatables->hide('label_color');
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
		// $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
		// $this->db->from('tr_bagian a');
		// $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
		// $this->db->where('i_departement', $this->session->userdata('i_departement'));
		// $this->db->where('username', $this->session->userdata('username'));
		// $this->db->where('a.id_company', $this->idcompany);
		// $this->db->order_by('e_bagian_name');
		// return $this->db->get();

		return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement, aa.short, a.i_type, a.id_type_makloon
            FROM tr_bagian a
            INNER JOIN public.company aa ON aa.id = a.id_company
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
            AND a.i_type IN ('$this->I_TYPE_AP')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
	}

	public function cek_kode($kode, $ibagian)
	{
		$this->db->select('i_dn_nr');
		$this->db->from('tm_dn_nr');
		$this->db->where('i_dn_nr', $kode);
		$this->db->where('i_bagian', $ibagian);
		$this->db->where('id_company', $this->idcompany);
		$this->db->where_not_in('i_status', '5');
		return $this->db->get();
	}

	public function runningnumber($thbl, $tahun, $ibagian) {
		if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, $ibagian);
        }
	}

	public function supplier($cari)
	{
		// return $this->db->query("
		// 	SELECT DISTINCT a.* FROM tr_supplier a
		// 	WHERE a.id IN
		// 	(select distinct b.id from tm_notabtb tn INNER JOIN tr_supplier b ON b.i_supplier = tn.i_supplier  AND b.id_company = tn.id_company where tn.id_company ='$this->idcompany' and i_status='11' and v_sisa>0
		// 		union all
		// 		select distinct tn.id_supplier FROM tm_faktur_makloon_barang_jadi tn where tn.id_company ='$this->idcompany' and i_status='11' and v_sisa>0
		// 		union all
		// 		select distinct tn.id_supplier FROM tm_faktur_makloon_material tn where tn.id_company ='$this->idcompany' and i_status='11' and v_sisa>0
		// 		union all
		// 		select distinct tn.id_supplier FROM tm_faktur_makloon_panel tn where tn.id_company ='$this->idcompany' and i_status='11' and v_sisa>0
		// 	)
		// 	AND a.e_supplier_name ILIKE '%$cari%'
		// 	AND a.id_company = '$this->idcompany'
		// 	order by e_supplier_name", FALSE);

		return $this->db->query("
			SELECT a.id, a.i_supplier, a.e_supplier_name
			FROM tr_supplier a
			WHERE a.id_company = '$this->idcompany'
			AND (a.i_supplier ILIKE '%$cari%' or a.e_supplier_name ILIKE '%$cari%')
			AND (
			    EXISTS (
			        SELECT 1
			        FROM tm_notabtb tn
			        WHERE tn.i_supplier = a.i_supplier
			        AND tn.id_company = a.id_company
			        AND tn.i_status = '6'
			        AND tn.v_sisa > 0
			    )
			    OR EXISTS (
			        SELECT 1
			        FROM tm_faktur_makloon_barang_jadi tn
			        WHERE tn.id_supplier = a.id
			        AND tn.id_company = a.id_company
			        AND tn.i_status = '6'
			        AND tn.v_sisa > 0
			    )
			    OR EXISTS (
			        SELECT 1
			        FROM tm_faktur_makloon_material tn
			        WHERE tn.id_supplier = a.id
			        AND tn.id_company = a.id_company
			        AND tn.i_status = '6'
			        AND tn.v_sisa > 0
			    )
			    OR EXISTS (
			        SELECT 1
			        FROM tm_faktur_makloon_panel tn
			        WHERE tn.id_supplier = a.id
			        AND tn.id_company = a.id_company
			        AND tn.i_status = '6'
			        AND tn.v_sisa > 0
			    )
			)
			ORDER BY a.e_supplier_name;
		", FALSE);
	}

	public function coa($cari)
	{
		return $this->db->query(
			"SELECT a.id, a.i_coa, a.e_coa_name
			FROM tr_coa a
			WHERE (a.e_coa_name ILIKE '%$cari%' or a.i_coa ILIKE '%$cari%')
			AND f_dn_nr= true
			order by a.e_coa_name", FALSE);
	}

	public function runningid()
	{
		$this->db->select('max(id) AS id');
		$this->db->from('tm_dn_nr');
		return $this->db->get()->row()->id + 1;
	}

	public function insertheader($id, $i_dn_nr, $d_dn_nr, $ibagian, $isupplier, $id_coa, $ireferensi, $vtotal, $eremark, $dreferensi, $vgross, $vdisc)
	{
		$idcompany  = $this->session->userdata('id_company');

		$data = array(
			'id'                   => $id,
			'i_dn_nr'              => $i_dn_nr,
			'd_dn_nr'              => $d_dn_nr,
			'i_bagian'             => $ibagian,
			'i_supplier'           => $this->db->query("SELECT i_supplier FROM tr_supplier WHERE id = '$isupplier'")->row()->i_supplier,
			'id_coa'               => $id_coa,
			'i_referensi'          => $ireferensi,
			'd_referensi'          => $dreferensi,
			'v_total'              => $vtotal,
			'v_sisa'               => $vtotal,
			'e_remark'             => $eremark,
			'id_company'           => $idcompany,
			'i_status'             => '1',
			'v_gross'             => $vgross,
			'v_disc'             => $vdisc,
		);
		$this->db->insert('tm_dn_nr', $data);
	}

	public function cek_header($id, $idsupplier)
	{
		$this->db->select(
			"DISTINCT a.id,
				a.i_dn_nr AS i_document,
				a.d_dn_nr AS d_document,
				a.i_bagian,
				d.id id_supplier,
				d.i_supplier,
				d.e_supplier_name,
				a.id_coa,
				tc.i_coa,
				tc.e_coa_name,
				a.i_referensi,
				a.d_referensi,
				a.v_total,
				a.i_status,
				a.e_remark,
				a.v_gross,
				a.v_disc
			FROM
				tm_dn_nr a
			JOIN tr_supplier d
				ON (a.i_supplier = d.i_supplier AND a.id_company = d.id_company)
			JOIN tr_coa tc
				ON (tc.id = a.id_coa)
			WHERE
				a.id = '$id'
				AND d.id = '$idsupplier'
				AND a.id_company = '$this->idcompany'
			", FALSE);
		return $this->db->get();
	}

	public function updateheader($id, $d_dn_nr, $isupplier, $id_coa, $ireferensi, $vtotal, $eremark, $dreferensi, $vgross, $vdisc)
	{
		$dupdate = date("Y-m-d H:i:s");

		$data = array(
			'd_dn_nr'           => $d_dn_nr,
			'i_supplier'        => $this->db->query("SELECT i_supplier FROM tr_supplier WHERE id = '$isupplier'")->row()->i_supplier,
			'id_coa'            => $id_coa,
			'i_referensi'       => $ireferensi,
			'd_referensi'       => $dreferensi,
			'v_total'           => $vtotal,
			'v_sisa'            => $vtotal,
			'e_remark'          => $eremark,
			'd_update'          => $dupdate,
			'v_gross'          => $vgross,
			'v_disc'          => $vdisc,
		);
		$this->db->where('id', $id);
		$this->db->where('id_company', $this->idcompany);
		$this->db->update('tm_dn_nr', $data);
	}

	public function deletedetail($id)
	{
		$this->db->query("DELETE FROM tm_dn_nr_item WHERE id_dn_nr='$id'", false);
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
		$this->db->update('tm_dn_nr', $data);
	}

	public function cek_header_print($id)
	{
		$sql = <<<SQL
			SELECT
				DISTINCT a.id,
				a.i_dn_nr AS i_document,
				a.d_dn_nr AS d_document,
				a.i_bagian,
				a.i_supplier,
				d.e_supplier_name, d.e_supplier_address, d.e_supplier_city,
				a.i_referensi,
				a.v_total,
				a.i_status,
				a.e_remark,
				d.f_pkp,
				d.i_supplier,
				d.i_supplier_npwp
			FROM tm_dn_nr a
			INNER JOIN tr_supplier d ON (a.i_supplier = d.i_supplier AND a.id_company = d.id_company)
			WHERE a.id = $id
		SQL;
		return $this->db->query($sql, FALSE);
	}

	public function cek_detail_print($id)
	{
		$sql = <<<SQL
			SELECT a.id_company,
				a.id_dn_nr AS id_document,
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
			FROM tm_dn_nr_item a
			INNER JOIN tm_dn_nr b ON (a.id_dn_nr = b.id AND a.id_company = b.id_company)
			INNER JOIN tr_supplier e ON (b.i_supplier = e.i_supplier AND b.id_company = e.id_company)
			INNER JOIN tm_nota_retur_beli c ON (a.id_retur_beli = c.id AND e.id = c.id_supplier AND a.id_company = c.id_company)
			INNER JOIN tr_material d ON (a.i_material = d.i_material AND a.id_company = d.id_company)
			LEFT JOIN tm_nota_retur_beli_item f ON f.id_document = c.id AND f.id_material = d.id
			LEFT JOIN tm_retur_belibahanbaku_item g ON g.id_retur_beli = f.id_referensi AND g.i_material = d.i_material
			LEFT JOIN tm_btb_item h ON h.id_btb = g.id_btb AND h.i_material = g.i_material
			LEFT JOIN tm_opbb_item i ON i.id_op = h.id_op AND i.i_material = h.i_material
			LEFT JOIN tm_notabtb_item j ON j.id_btb = g.id_btb AND j.i_material = a.i_material AND g.id_company = a.id_company
			LEFT JOIN tm_notabtb k ON k.id = j.id_nota
			WHERE a.id_dn_nr = '$id'
		SQL;

		return $this->db->query($sql);
	}

}
/* End of file Mmaster.php */
