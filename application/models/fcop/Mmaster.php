<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
	function data($i_menu, $folder, $dfrom, $dto)
	{
		$id_company = $this->session->userdata('id_company');
		
		$datatables = new Datatables(new CodeigniterAdapter);
		$datatables->query(
			"WITH cte AS (
				SELECT 0 AS NO, 
					a.id, a.id_supplier, c.e_bagian_name, b.e_supplier_name, 
					bulan(to_date(a.periode, 'YYYYmm')) || ' ' || substring(a.periode,1,4) as periode, f_over_budget,
					substring(a.periode,1,4) as tahun, substring(a.periode,5,6) as bulan,a.i_status, 
					e_status_name, label_color,  a.i_bagian, 
               td.i_departement, td.e_departement_name,
					'$i_menu' as i_menu, '$folder' as folder, '$dfrom' AS dfrom, '$dto' AS dto, 
					e.i_level, l.e_level_name, 
					to_char(a.d_entry, 'YYYY-MM-DD HH24:MI:SS') AS d_entry, to_char(a.d_update, 'YYYY-MM-DD HH24:MI:SS') AS d_update
				from tm_forecast_op a
				inner join tr_supplier b on (a.id_supplier = b.id)
				inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
				inner join tr_status_document d on (a.i_status = d.i_status)
				left join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
				left join public.tr_level l on (e.i_level = l.i_level)
				LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)				
				where to_date(a.periode,'YYYYmm') between to_date('$dfrom','01-mm-yyyy') and to_date('$dto','01-mm-yyyy') and a.i_status <> '5' and a.id_company = '$id_company' 
				AND a.i_bagian IN (SELECT
					i_bagian
				FROM
					tr_departement_cover
				WHERE
					i_departement = '" . $this->session->userdata('i_departement') . "'
					AND i_level = '" . $this->session->userdata('i_level') . "'
					AND username = '" . $this->session->userdata('username') . "'
					AND id_company = '$id_company')
			)
			select NO, id, id_supplier, e_bagian_name, e_supplier_name, periode, 
				f_over_budget, tahun, bulan, coalesce(total, 0) as total, 
				d_entry, d_update, i_status, e_status_name, label_color, 
				i_bagian, i_menu, folder, dfrom, dto, i_level, e_level_name, 
				i_departement, e_departement_name from cte
			left join (
				select id_forecast, sum(n_quantity) as total from tm_forecast_op_item where id_company = '$id_company' and id_forecast in (select id from cte) group by 1
			) a on (cte.id = a.id_forecast)
			order by d_entry desc, d_update desc NULLS LAST, a.total desc NULLS LAST
        ", FALSE);

		$datatables->edit('e_status_name', function ($data) {
			$i_status = $data['i_status'];
         if ($i_status == '2') {
            $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
         }
         return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
			
        });

		$datatables->edit('f_over_budget', function ($data) {
            $f_over_budget = $data['f_over_budget'];
            if ($f_over_budget == 'f') {
                $label_color = 'success';
                $label_name = 'Budget';
            } else {
				$label_color = 'red';
                $label_name = 'Over Budget';
            }
            return '<span class="label label-' . $label_color . ' label-rouded">' . $label_name . '</span>';
        });

		$datatables->edit('d_entry', function ($data) {
			if ($data['d_entry'] != null) {
				return date('Y-m-d H:i', strtotime($data['d_entry']));
			}

			return '';
        });

		$datatables->edit('d_update', function ($data) {
			if ($data['d_update'] != null) {
				return date('Y-m-d H:i', strtotime($data['d_update']));
			}

			return '';
        });

		$datatables->add('action', function ($data) {
			$id       = $data['id'];
			$i_menu   = $data['i_menu'];
			$folder   = $data['folder'];
			$dfrom    = $data['dfrom'];
			$dto      = $data['dto'];
			$i_status = $data['i_status'];
			$i_bagian     = $data['i_bagian'];
			$id_supplier  = $data['id_supplier'];
			$tahun        = $data['tahun'];
			$bulan        = $data['bulan'];
			$periode = "$tahun-$bulan";
			$i_level      = $data['i_level'];
			$i_departement = $data['i_departement'];
			$data     = '';

			if (check_role($i_menu, 2)) {
				$data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$i_bagian/$id_supplier/$periode/$dfrom/$dto/$id\",\"#main\"); return false;'><i class='ti-eye text-success mr-3'></i></a>";
			}

			if (check_role($i_menu, 3)) {
				if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
					$data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$i_bagian/$id_supplier/$periode/$dfrom/$dto/$id\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3'></i></a>";
				}
			}
            
			if(check_role($i_menu, 2)){
                $data .= "<a href=\"".base_url($folder.'/cform/export_data/'.$i_bagian.'/'.$id_supplier.'/'.$periode.'/'.$dfrom.'/'.$dto.'/'.$id)."\" title='Export'><i class='ti-download text-success'></i></a>&nbsp;&nbsp;";
            }

			if (check_role($i_menu, 7) && $i_status == '2') {
			    if (($i_level == $this->i_level && $i_departement == $this->i_departement)  || 1 == $this->i_level) {
			        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$i_bagian/$id_supplier/$periode/$dfrom/$dto/$id\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3'></i></a>";
			    }
			}   

			if (check_role($i_menu, 4) && ($i_status=='1')) {
                	$data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-close text-danger'></i></a>";
            }

			return $data;
		});
		$datatables->hide('id');
		$datatables->hide('i_menu');
		$datatables->hide('folder');
		$datatables->hide('dfrom');
		$datatables->hide('dto');
		$datatables->hide('id_supplier');
		$datatables->hide('i_bagian');
		$datatables->hide('tahun');
		$datatables->hide('bulan');
		$datatables->hide('i_status');
		$datatables->hide('label_color');
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
      $datatables->hide('e_departement_name');
      $datatables->hide('i_departement');
		
		return $datatables->generate();
	}

	public function getpartner()
	{
		$this->db->select("i_unit_jahit, e_unitjahit_name from tr_unit_jahit order by e_unitjahit_name", false);
		return $this->db->get()->result();
	}

	public function cek_produk($idsupplier, $idproduct, $i_product)
	{		
		$id_company = $this->session->userdata('id_company');

		$sql = <<<SQL
			select a.id 
			from tr_supplier_product_price b 
			join tr_product_base a on b.id_product_base=a.id
			where b.i_supplier in (select i_supplier from tr_supplier where id=$idsupplier)
			and a.id = '$idproduct' 
			and a.i_product_base = '$i_product' 
			and a.id_company = $id_company
		SQL;

		return $this->db->query($sql);
	}

	public function cek_produk_warna($idsupplier, $i_product)
	{
		$id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
			SELECT DISTINCT 
				a.i_product_base, 
				a.e_product_basename, 
				b.e_color_name, 
				a.id, 
				s.e_remark AS e_size_remark
			FROM tr_supplier_product_price c 
			join tr_product_base a on c.id_product_base=a.id
			INNER JOIN tr_color b 
				ON (b.i_color = a.i_color AND b.id_company = a.id_company)
			INNER JOIN tr_size s 
				ON (a.id_size = s.id)
			where c.i_supplier in (select i_supplier from tr_supplier where id=$idsupplier)
				AND i_product_base = '$i_product' 
				AND a.id_company = '$id_company' 
				AND a.f_status = 't' 
				AND b.f_status = 't' 
			ORDER BY e_color_name ASC
		SQL;

		return $this->db->query($sql);
	}

	public function getpartnerbyid($partner)
	{
		$this->db->select("i_unit_jahit, e_unitjahit_name from tr_unit_jahit where i_unit_jahit = '$partner'", false);
		return $this->db->get()->row();
	}

	public function getbarang($ikodemaster)
	{
		$this->db->select("a.i_material, a.e_material_name
                        from tr_material a
                        join tm_kelompok_barang b on a.i_kode_kelompok = b.i_kode_kelompok
                        where 
                        a.i_kode_kelompok='KTB0004' or a.i_kode_kelompok='KTB0005'
                        order by a.i_material", false);
		return $this->db->get();
	}

	function cek_datadet($idcompany, $year, $month, $id_supplier=null)
	{
	
		$sql = <<<SQL
						SELECT DISTINCT
							c.id AS id_product_base,
							i_product_base,
							e_product_basename,
							d.e_color_name,
							e.e_nama_kelompok,
							f.e_type_name ,
							COALESCE(t.v_price, 0) AS v_price,
							0 AS n_quantity,
							0 AS n_quantity_sisa,
							'' AS e_remark,
							bb.e_brand_name,
							cc.e_style_name,
							c.id_class_product,
							h.e_nama_divisi,
							s.e_size_name,
							s.e_remark AS e_size_remark
						FROM tr_supplier_product_price t
						JOIN tr_product_base c on c.id = t.id_product_base and c.id_company = t.id_company
						JOIN tr_supplier ts on ts.i_supplier=t.i_supplier and ts.id_company = t.id_company and ts.id=$id_supplier
						INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
						INNER JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
						INNER JOIN tr_class_product g ON (g.id = c.id_class_product)
						INNER JOIN tr_brand bb ON (c.i_brand = bb.i_brand AND bb.id_company = c.id_company)
						INNER JOIN tr_style cc ON (cc.i_style = c.i_style AND c.id_company = cc.id_company)
						LEFT JOIN tr_item_type f ON (f.i_type_code = c.i_type_code AND c.id_company = f.id_company)
						LEFT JOIN tr_divisi_new h ON (h.id = e.id_divisi)
						LEFT JOIN tr_size s ON s.id = c.id_size
						WHERE t.id_company = '$idcompany' and c. f_status = true AND c.f_hidden = 'f'
								and t.d_akhir IS NULL and t.f_status='t'
						ORDER BY c.id_class_product asc
		SQL;

		return $this->db->query($sql, FALSE);
	}

	function cek_datadetail_warna($idcompany, $year, $month)
	{
		return $this->db->query("SELECT
				DISTINCT c.i_product_base,
				e_product_basename,
				e.e_nama_kelompok,
				f.e_type_name ,
				'' AS v_harga,
				0 AS n_quantity,
				0 AS n_quantity_sisa,
				'' AS e_remark,
				g.e_class_name,
				COALESCE(n_rata2, 0) AS n_rata2,
				bb.e_brand_name,
				cc.e_style_name,
				c.id_class_product,
				h.e_nama_divisi,
                s.e_size_name,
                s.e_remark AS e_size_remark
			FROM tr_supplier_product_price t
			JOIN tr_product_base c on c.id = t.id_product_base and c.id_company = t.id_company
			INNER JOIN tr_color d ON
				(c.i_color = d.i_color
					AND c.id_company = d.id_company)
			INNER JOIN tr_kelompok_barang e ON
				(e.i_kode_kelompok = c.i_kode_kelompok
					AND c.id_company = e.id_company)
			INNER JOIN tr_class_product g ON
				(g.id = c.id_class_product)
			INNER JOIN tr_brand bb ON
				(c.i_brand = bb.i_brand
					AND bb.id_company = c.id_company)
			INNER JOIN tr_style cc ON
				(cc.i_style = c.i_style
					AND c.id_company = cc.id_company)
			LEFT JOIN tr_item_type f ON
				(f.i_type_code = c.i_type_code
					AND c.id_company = f.id_company)
			LEFT JOIN tr_divisi_new h ON
				(h.id = e.id_divisi)
            LEFT JOIN tr_size s ON s.id = c.id_size
			WHERE
				t.id_company = '$idcompany'
				AND c. f_status = TRUE
			ORDER BY
				c.id_class_product ASC
        ");
	}

	function dataexport($idcompany, $idsupplier, $periode, $id, $iclass)
	{
		$periode = str_replace("-", "", $periode);
		$year  = substr($periode,0,4);
		$month = substr($periode,4,2);
		$and = ($id != '' || $id != null) ? "and a.id = '$id'" : "";
		$or = ($iclass != 'all') ? "and c.id_class_product = '$iclass'" : "";
		return $this->db->query(
			"select b.id_product as id_product_base, i_product_base, e_product_basename, b.v_harga, e_class_name,
			b.n_quantity, 0 AS n_rata2, b.n_quantity_sisa, b.e_remark, d.e_color_name, j.e_nama_kelompok, k.e_type_name, l.e_nama_divisi, 
            s.e_size_name, s.e_remark AS e_size_remark
            from tm_forecast_op a
			inner join tm_forecast_op_item b on (a.id = b.id_forecast)
			right join tr_product_base c on (b.id_product = c .id)
			right join tr_color d on (c.i_color = d.i_color and c.id_company = d.id_company)
            LEFT JOIN tr_size s ON s.id = c.id_size
			INNER JOIN tr_class_product e ON
			(e.id = c.id_class_product)	
			LEFT JOIN tr_kelompok_barang j ON (j.i_kode_kelompok = c.i_kode_kelompok AND j.id_company = '$this->id_company')
			LEFT JOIN tr_item_type k ON (k.i_type_code = c.i_type_code AND k.id_company = '$this->id_company')
			LEFT JOIN tr_divisi_new l ON (l.id = j.id_divisi)
			where a.id_company = '$idcompany' and a.id_supplier = '$idsupplier' and a.periode = '$periode' $and $or 
			order by c.id_class_product, i_product_base , d.e_color_name asc
        ", FALSE);
	}

	function runningnumber($yearmonth, $partner, $lokasi)
	{
		$bl = substr($yearmonth, 4, 2);
		$th = substr($yearmonth, 0, 4);
		$thn = substr($yearmonth, 2, 2);
		$area = 'MJ';
		// var_dump($bl);
		//var_dump($area);
		//$asal=$yearmonth;
		$asal = substr($yearmonth, 0, 4);
		$yearmonth = substr($yearmonth, 0, 4);
		//$yearmonth=substr($yearmonth,2,2).substr($yearmonth,4,2);
		// var_dump($yearmonth);
		// die;
		$this->db->select(" n_modul_no as max from tm_dgu_no 
                            where i_modul='SO'
                            and i_area='$area'
                            and e_periode='$asal' 
                            and substring(e_periode,1,4)='$th' for update", false);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$terakhir = $row->max;
			}
			$nopp  = $terakhir + 1;
			$this->db->query("update tm_dgu_no 
                            set n_modul_no=$nopp
                            where i_modul='SO'
                            and e_periode='$asal' 
                            and i_area='$area'
                            and substring(e_periode,1,4)='$th'", false);
			settype($nopp, "string");
			$a = strlen($nopp);

			//u/ 0
			while ($a < 5) {
				$nopp = "0" . $nopp;
				$a = strlen($nopp);
			}
			$nopp  = "SO-" . $lokasi . "-" . $thn . $bl . "-" . $nopp;
			return $nopp;
		} else {
			$nopp  = "00001";
			$nopp  = "SO-" . $lokasi . "-" . $thn . $bl . "-" . $nopp;
			$this->db->query(" insert into tm_dgu_no(i_modul, i_area, e_periode, n_modul_no) 
                             values ('SO','$area','$asal',1)");
			return $nopp;
		}
	}

	function cek_datadet_upload($dso, $kodewip, $icolor, $partner)
	{
		$interval = new DateInterval('P1M');

		$dateTime = new DateTime($dso);
		$bulan = $dateTime->format('m');
		$tahun = $dateTime->format('Y');
		$bulanlalu = $dateTime->sub($interval)->format('m');
		$tahunlalu = $dateTime->sub($interval)->format('Y');

		$datefrom = "01-" . $bulan . "-" . $tahun;
		$dateto = new DateTime($dso);
		$dateto = $dateto->format('t-m-Y');

		$dawal = $datefrom;
		$dakhir = $datefrom;
		$partner2 = 'xx';

		//var_dump($bulanlalu,$tahunlalu,$datefrom,$dateto,$bulan,$tahun,$partner, $dawal, $dakhir, $partner2);
		//die();

		$query = $this->db->query("
          select saldoawal, saldoakhir from f_mutasi_makloonjahit('$bulanlalu','$tahunlalu','$datefrom','$dateto','$bulan','$tahun','$partner', '$dawal', '$dakhir', '$partner2') 
          where kodewip='$kodewip' and icolor = '$icolor' order by kodewip, icolor;
        ", false);

		return $query;
	}
	
	public function simpan($id, $idcompany, $ibagian, $icustomer, $periode, $e_remark='', $f_over_budget='f')
	{
		$dentry = current_datetime();
		$data = array(
		    'id'           => $id,
		    'id_company'   => $idcompany,
		    'i_bagian'     => $ibagian,
		    'id_supplier'  => $icustomer,
		    'periode'      => $periode,
		    'd_entry'      => $dentry,
			'e_remark' => $e_remark,
			'f_over_budget' => $f_over_budget,
		);

		$this->db->insert('tm_forecast_op', $data);

	}

	public function simpandetail($idcompany, $id, $id_product, $v_harga, $qty, $e_remark, $rata)
	{
		$v_harga = (strlen($v_harga)>0) ? $v_harga : 0 ;
		$rata = (strlen($rata)>0) ? $rata : 0 ;
		$data = array(
			'id_company'      => $idcompany,
			'id_forecast'     => $id,
			'id_product'      => $id_product,
			'v_harga'         => $v_harga,
			'n_quantity'      => $qty,
			'n_quantity_sisa' => $qty,
			'e_remark'        => $e_remark,
			'rata2'           => $rata,
		);
		$this->db->insert('tm_forecast_op_item', $data);
	}

	public function deletedatadetail($id)
	{
		$this->db->query("DELETE FROM tm_forecast_op_item WHERE id_forecast = '$id'");
	}

	public function deletedetail($istokopname)
	{
		$this->db->query("DELETE FROM tt_stok_opname_makloonjahit_detail WHERE i_stok_opname_makloonjahit='$istokopname'");
	}

	public function insertdetail($istokopname, $iwip, $icolor, $saldoawal, $saldoakhir, $stokopname, $nitemno, $partner)
	{
		$data = array(
			'i_stok_opname_makloonjahit' => $istokopname,
			'i_product'           => $iwip,
			'i_color'             => $icolor,
			'grade'               => 'A',
			'v_stok_opname'       => $stokopname,
			'v_stok_awal'         => $saldoawal,
			'v_saldo_akhir'       => $saldoakhir,
			'f_status_approve'    => 'f',
			'n_item_no'           => $nitemno,
			'partner'             => $partner,
		);
		$this->db->insert('tt_stok_opname_makloonjahit_detail', $data);
	}

	public function updatedataheader($id, $ibagian, $icustomer, $periode, $e_remark){
		$dupdate = current_datetime(); 
		$data = array(
			'i_bagian' 		=> $ibagian,
			'id_supplier'	=> $icustomer,
			'periode' 		=> $periode,
			'd_update'		=> $dupdate,
			'i_status'		=> '1',
			'e_remark' => $e_remark
		);
		$this->db->where('id', $id);
		$this->db->update('tm_forecast_op', $data);
	}

	public function updatedatadetail($idproduct, $vprice, $nqty, $eremark, $id)
	{
		$data = array(
			'v_harga'			=> $vprice,
			'n_quantity'		=> $nqty,
			'n_quantity_sisa'	=> $nqty,
			'e_remark' 			=> $eremark,
		);
		$this->db->where('id_company', $this->id_company);
		$this->db->where('id_forecast', $id);
		$this->db->where('id_product', $idproduct);
		$this->db->update('tm_forecast_op_item', $data);
	}

	public function updateheader($ikodeso, $periode, $partner)
	{

		$data = array(
			'f_status_approve' => 't',
		);
		$this->db->where('i_stok_opname_makloonjahit', $ikodeso);
		$this->db->where('i_periode', $periode);
		$this->db->where('partner', $partner);
		$this->db->update('tt_stok_opname_makloonjahit', $data);
	}

	public function updatedetail($ikodeso, $partner)
	{

		$data = array(
			'f_status_approve'                 => 't',
		);
		$this->db->where('i_stok_opname_makloonjahit', $ikodeso);
		$this->db->where('partner', $partner);
		$this->db->update('tt_stok_opname_makloonjahit_detail', $data);
	}




	public function cek_datadetail($iso, $partner)
	{
		$this->db->select("b.i_product as kodewip, wi.e_namabrg as barangwip, co.e_color_name as ecolor,
    b.i_color as icolor, b.v_stok_awal as saldoawal, b.v_saldo_akhir as saldoakhir, b.v_stok_opname as so
    from tt_stok_opname_makloonjahit a
    JOIN tt_stok_opname_makloonjahit_detail b ON a.i_stok_opname_makloonjahit = b.i_stok_opname_makloonjahit   
    JOIN tm_barang_wip wi ON b.i_product = wi.i_kodebrg
    JOIN tr_color co ON b.i_color = co.i_color
    where a.i_stok_opname_makloonjahit = '$iso' and a.partner = '$partner'", false);
		return $this->db->get();
	}





	public function bagian()
	{
		return $this->db->query("
				SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
	}

	public function supplier($idcompany)
	{
		return $this->db->query("
				SELECT id, i_supplier, e_supplier_name from tr_supplier a where id_company = '$idcompany' and f_status = 't' 
					and i_supplier in (select distinct i_supplier from tr_supplier_product_price where id_company = '$idcompany')
				order by e_supplier_name
        ", false);
	}

	public function get_bagian($ibagian, $idcompany)
	{
		$this->db->select(" i_bagian, e_bagian_name from tr_bagian where i_bagian = '$ibagian' and id_company = '$idcompany' ", false);
		return $this->db->get();
	}

	public function get_supplier($idsupplier, $idcompany, $periode=null)
	{
		$tahun = date('Y');
		$bulan = date('m');
		if ($periode != null) {
			$_periode = explode('-', $periode);
			$tahun = $_periode[0];
			$bulan = $_periode[1];
		}

		$this->db->select("id, e_supplier_name , '$tahun' as tahun, '$bulan' as ibulan, bulan( ('$tahun'||'-'||'$bulan'||'-01')::date) as bulan from tr_supplier where id = '$idsupplier'", false);
		return $this->db->get();
	}

	public function dataheader($id)
	{
		return $this->db->query("SELECT * FROM tm_forecast_op a where id = '$id'", false);
	}

	public function datadetail($idcompany, $idsupplier, $periode, $id, $iclass)
	{
		$periode = str_replace("-", "", $periode);
		$year  = substr($periode,0,4);
		$month = substr($periode,4,2);
		$i_periode1 = date('Ym', strtotime('-1 month', strtotime($year.'-'.$month))); /** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode2 = date('Ym', strtotime('-2 month', strtotime($year.'-'.$month))); /** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode3 = date('Ym', strtotime('-3 month', strtotime($year.'-'.$month))); /** Penambahan Bulan Sebanyak 1 Bulan */
		$and = ($id != '' || $id != null) ? "and a.id = '$id'" : "";
		$or = ($iclass != 'all') ? "and c.id_class_product = '$iclass'" : "";
		return $this->db->query(
			"
			select b.id_product as id_product_base, i_product_base, e_product_basename, b.v_harga, e_class_name,
			b.n_quantity, 0 AS n_rata2, b.n_quantity_sisa, b.e_remark, d.e_color_name, s.e_size_name, s.e_remark AS e_size_remark
         from tm_forecast_op a
			inner join tm_forecast_op_item b on (a.id = b.id_forecast)
			right join tr_product_base c on (b.id_product = c .id)
            LEFT JOIN tr_size s ON s.id = c.id_size
			right join tr_color d on (c.i_color = d.i_color and c.id_company = d.id_company)
			INNER JOIN tr_class_product e ON
			(e.id = c.id_class_product)	
			where a.id_company = '$idcompany' and a.id_supplier = '$idsupplier' and a.periode = '$periode' $and $or 
			order by c.id_class_product
        ", FALSE);
	}

	/*----------  CARI BARANG  ----------*/

	public function product($cari)
	{
		return $this->db->query("            
            SELECT
                a.id,
                i_product_base,
                e_product_basename,
                e_color_name
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                AND a.id_company = b.id_company)
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$cari%' 
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY
                2 ASC
        ", FALSE);
	}

	public function runningid()
	{
		$this->db->select('max(id) AS id');
		$this->db->from('tm_forecast_op');
		return $this->db->get()->row()->id + 1;
	}

	public function hapusdetail($idcompany, $id)
	{
		return $this->db->query(" 
          delete from tm_forecast_op_item where id_forecast = '$id'
        ", FALSE);
	}


	public function changestatus($id,$istatus)
    {
    	$now = date('Y-m-d');
        if ($istatus=='3' || $istatus== '6') {
            $awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_forecast_op a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();

            if ($istatus == '3') {
            	if ($awal->i_approve_urutan - 1 == 0 ) {
            		$data = array(
	                    'i_status'  => $istatus,
                    );
            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
            	}
            	$this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6'){
            	if ($awal->i_approve_urutan + 1 > $awal->n_urut ) {
            		$data = array(
	                    'i_status'  => $istatus,
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
            	}
            	$this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_forecast_op');", FALSE);

				/** kondisi normal dan sudah approve GM, maka auto approve direksi */
				/*
				$is_document_approved_GM = false;
				if ($awal->i_approve_urutan + 1 == $awal->n_urut) {
					$is_document_approved_GM = true;
				}

				if ($is_document_approved_GM && !$this->is_document_overbudget($id)) {
					$data = array(
	                    'i_status'  => $istatus,
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
					$this->db->query("
						INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
						('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_forecast_op');", FALSE);
				}
				*/
				
				/** end kondisi **/

            }
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_forecast_op', $data);
    }
    
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status',$istatus);
        return $this->db->get()->row()->e_status_name;
    }
	
    function get_data_export($idcompany, $periode=null, $idsupplier=null)
	{
        $sql =
			"SELECT
            DISTINCT c.i_product_base,
            e_product_basename,
            e.e_nama_kelompok,
            f.e_type_name ,
            0 AS n_quantity,
            0 AS n_quantity_sisa,
            '' AS e_remark,
            bb.e_brand_name,
            cc.e_style_name,
            h.e_nama_divisi,
				COALESCE(i.v_price, 0) AS v_price
        FROM tr_supplier_product_price i 
        INNER JOIN tr_product_base c on c.id = i.id_product_base and c.id_company = i.id_company
        INNER JOIN tr_color d ON c.i_color = d.i_color AND c.id_company = d.id_company
        INNER JOIN tr_kelompok_barang e ON e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company
        INNER JOIN tr_brand bb ON c.i_brand = bb.i_brand AND bb.id_company = c.id_company
        INNER JOIN tr_style cc ON cc.i_style = c.i_style AND c.id_company = cc.id_company
        LEFT JOIN tr_item_type f ON f.i_type_code = c.i_type_code AND c.id_company = f.id_company
        LEFT JOIN tr_divisi_new h ON h.id = e.id_divisi
        INNER JOIN tr_supplier j ON j.i_supplier = i.i_supplier AND j.id_company = i.id_company and j.id=$idsupplier
        WHERE i.id_company = '$idcompany' AND c.f_status = TRUE AND c.f_hidden = 'f' 
            AND current_date BETWEEN d_berlaku AND coalesce(d_akhir, current_date)
            AND i.i_status <> '5' and i.f_status='t'
        ORDER BY 1 ASC";		

		return $this->db->query($sql);
	}

	public function get_list_product($idcompany, $idsupplier, $q='')
	{
		$sql = <<<SQL
						SELECT DISTINCT
							c.id,
							i_product_base,
							e_product_basename,
							d.e_color_name,
							e.e_nama_kelompok,
							f.e_type_name ,
							COALESCE(t.v_price, 0) AS v_price,
							0 AS n_quantity,
							0 AS n_quantity_sisa,
							'' AS e_remark,
							bb.e_brand_name,
							cc.e_style_name,
							c.id_class_product,
							h.e_nama_divisi,
							s.e_size_name,
							s.e_remark AS e_size_remark
						FROM tr_supplier_product_price t
						JOIN tr_product_base c on c.id = t.id_product_base and c.id_company = t.id_company
						JOIN tr_supplier ts on ts.i_supplier=t.i_supplier and ts.id_company = t.id_company and ts.id=$idsupplier
						INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
						INNER JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
						INNER JOIN tr_class_product g ON (g.id = c.id_class_product)
						INNER JOIN tr_brand bb ON (c.i_brand = bb.i_brand AND bb.id_company = c.id_company)
						INNER JOIN tr_style cc ON (cc.i_style = c.i_style AND c.id_company = cc.id_company)
						LEFT JOIN tr_item_type f ON (f.i_type_code = c.i_type_code AND c.id_company = f.id_company)
						LEFT JOIN tr_divisi_new h ON (h.id = e.id_divisi)
						LEFT JOIN tr_size s ON s.id = c.id_size
						WHERE t.id_company = '$idcompany' and c. f_status = true AND c.f_hidden = 'f'
								and t.d_akhir IS NULL and t.f_status='t'
						ORDER BY c.id_class_product asc
		SQL;

		return $this->db->query($sql, FALSE);
	}

	public function validasi_tambah_forecast($id_supplier, $periode, $i_bagian=null)
	{		
		/** forecast utama */
		$and_where = '';
		if ($i_bagian != null) {
			$and_where = "AND i_bagian = '$i_bagian'";
		}
		$sql = <<<SQL
			SELECT * FROM tm_forecast_op 
			WHERE id_supplier = $id_supplier 
			AND periode = '$periode' 
			AND i_status IN ('1', '2', '3', '6') $and_where
			AND f_over_budget = 'f'
		SQL;			
		
		$query = $this->db->query($sql);
		return $query->num_rows() == 0;
	}

	public function get_all_id_product_by_class($id_company=null, $asArray=false)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		if ((int) $i_kategori_produksi == 1) {
			$sql = $this->get_sql_class_reguler_product_id($id_company);
		}

		if ((int) $i_kategori_produksi == 2) {
			$sql = $this->get_sql_class_new_product_id($id_company);
		}

		if ((int) $i_kategori_produksi == 3) {
			$sql = $this->get_sql_class_stp_product_id($id_company);
		}

		$query = $this->db->query($sql);

		if ($asArray) {
			$result = [];
			foreach ($query->result() as $row) {
				$result[] = $row->id;
			}
			return $result;
		}

		return $query;
	}


	/** product reguler, atau class product 1 yg lebih dari 6 bulan / 180 hari */
	public function get_sql_class_reguler_product_id($id_company=null)
	{	
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		/* referensi dari tr_class_product */
		return <<<SQL
			SELECT DISTINCT id
			FROM tr_product_base 
			WHERE f_status = 't'
				AND id_company = $id_company
				AND id_class_product IN (2,3,4)
		SQL;
	}

	/** product new, dan tanggal daftar dalam rentang 6 bulan */
	public function get_sql_class_new_product_id($id_company=null)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		// return <<<SQL
		// 		SELECT id 
		// 		FROM tr_product_base WHERE id_company = $id_company 
		// 		AND id_class_product = 1
		// 		AND (
		// 			to_char(now(), 'YYYY-MM-DD')::date BETWEEN 
		// 				to_char(d_daftar, 'YYYY-MM-DD')::date AND to_char(d_daftar, 'YYYY-MM-DD')::date + INTERVAL '6 Months' 
		// 		)
		// SQL;

		/* referensi dari tr_class_product */
		return <<<SQL
			SELECT DISTINCT id
			FROM tr_product_base 
			WHERE f_status = 't'
				AND id_company = $id_company
				AND id_class_product IN (1)
		SQL;
	}

	public function get_sql_class_stp_product_id($id_company=null)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		// return <<<SQL
		// 		SELECT id 
		// 		FROM tr_product_base WHERE id_company = $id_company 
		// 		AND id_class_product IN (5)
		// SQL;

		/* referensi dari tr_class_product */
		return <<<SQL
			SELECT DISTINCT id
			FROM tr_product_base 
			WHERE f_status = 't'
				AND id_company = $id_company
				AND id_class_product IN (5)
		SQL;
	}

	public function get_list_barang_template_overbudget($id_company=null, $i_kategori_produksi)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		$where_and = '';
		switch ($i_kategori_produksi) {
			case $this->CLASS_PRODUCT_REGULER: {
				$where_and = "AND a.id_class_product IN (2,3,4)";
				break;
			}

			case $this->CLASS_PRODUCT_NEW: {
				$where_and = "AND a.id_class_product IN (1)";
				break;
			}

			case $this->CLASS_PRODUCT_STP: {
				$where_and = "AND a.id_class_product IN (5)";
				break;
			}

			default: break;
		}

        $sql = <<<SQL
			SELECT a.id, a.i_product_base, a.e_product_basename,
					a.i_color, c.e_color_name, a.id_company, a.i_satuan_code, b.e_satuan_name, s.e_size_name AS e_size_remark
			FROM tr_product_base a
			LEFT JOIN tr_satuan b ON a.i_satuan_code = b.i_satuan_code AND a.id_company = b.id_company
			LEFT JOIN tr_color c ON a.i_color = c.i_color AND a.id_company = c.id_company
			LEFT JOIN tr_size s ON s.id = a.id_size
			WHERE a.id_company = '$id_company' AND a.f_status = true AND a.i_kode_group_barang = 'GRB0003' AND a.f_hidden = 'f' $where_and
			ORDER BY 3 asc
		SQL;

        return $this->db->query($sql, false);
	}

	public function is_document_overbudget_reguler($id)
	{
		$sql = "SELECT * FROM tm_forecast_op WHERE id = $id AND f_over_budget = 't' AND i_kategori_produksi IN ($this->CLASS_PRODUCT_REGULER, $this->CLASS_PRODUCT_NEW)";
		$query = $this->db->query($sql);

		if ($query->num_rows() >= 1) {
			return true;
		}

		return false;
	}

	public function is_document_overbudget($id)
	{
		$sql = "SELECT * FROM tm_forecast_op WHERE id = $id AND f_over_budget = 't'";
		$query = $this->db->query($sql);

		if ($query->num_rows() >= 1) {
			return true;
		}

		return false;
	}

	public function get_i_type_code($e_type_name='MARKETING')
	{
		$sql = "SELECT i_type FROM tr_type WHERE e_type_name = '$e_type_name'";
		return $this->db->query($sql);
	}

}
/* End of file Mmaster.php */
