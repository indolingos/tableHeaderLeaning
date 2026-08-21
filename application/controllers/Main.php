<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {

	
	public function __construct()
	{
		parent::__construct();
		cek_session();
		$this->load->model('m_custom');
	}
	
	public function index()
	{
		$id_company 	= $this->session->userdata('id_company');
		$i_level 	    = $this->session->userdata('i_level');
		$username 		= $this->session->userdata('username');
		$i_departement  = $this->session->userdata('i_departement');
    	$query   		= $this->db->query("SELECT current_timestamp as c");
		$row     		= $query->row();
		$today  		= $row->c;
		$year 			= date('Y').'-01-01';
		$data_holiday 	= $this->db->query("SELECT d_holiday FROM tr_holiday WHERE d_holiday >= '$year' ", FALSE)->result();
		$holiday 		= [];		
		foreach ($data_holiday as $key) {
			$holiday[] = date("d/m/Y", strtotime($key->d_holiday) );
		}
		$data_periode 	= $this->db->query("SELECT date(substring(i_periode, 1,4)||'-'|| substring(i_periode, 5,2) ||'-01') AS i_periode FROM tm_periode WHERE id_company = '$id_company'", FALSE)->row();

		if ($data_periode == '') {
			$data_periode = '2021-01-01';
		} else {
			$data_periode = $data_periode->i_periode;
		}

		// $sql_company = <<<SQL
		// 	SELECT b.id, b.short||' ~ '||b.name as name
		// 	FROM public.tm_user a
		// 	INNER JOIN public.company b ON (b.id = a.id_company)
		// 	WHERE a.username = '$username' AND b.f_status = TRUE AND a.f_status = TRUE AND b.i_apps = '2'
		// 	ORDER BY 2
		// SQL;

		$sql_company = <<<SQL
			SELECT b.id, b.short||' ~ '||b.name as name
			FROM public.tm_user a
			INNER JOIN public.company b ON (b.id = a.id_company)
			left join public.tr_akses_rutin c on (c.f_status = true and c.isodow = EXTRACT(ISODOW FROM current_date) and current_time between c.d_on and c.d_off)
			left join public.tr_akses_memo d on (b.id = any(d.i_company) and d.f_status = true and now() between d.d_on and d.d_off )
			WHERE a.username = '$username' AND b.f_status = TRUE AND a.f_status = TRUE AND b.i_apps = 2
			and (c.i_akses_rutin is not null or d.i_akses_memo is not null)
			ORDER BY 2
		SQL;
		
		$data = array(
			'nama_company' 		=> $this->db->query("SELECT name FROM public.company WHERE id = '$id_company' AND f_status = 't' ", FALSE)->row()->name,
			'menu'				=> [], //$this->menu('0', $h=""),
			'departement' 		=> $this->db->query("SELECT * FROM public.tr_departement WHERE f_status = 't' ORDER BY e_departement_name ASC", FALSE)->result(),
			'departement_user' 	=> $this->db->query("SELECT e_departement_name FROM public.tm_user_deprole a, public.tr_departement b WHERE a.i_departement = b.i_departement AND a.username = '$username' AND a.id_company = '$id_company' AND a.f_status = 't' AND b.f_status = 't' GROUP BY b.e_departement_name", FALSE),
			'level' 			=> $this->db->query("SELECT * FROM public.tr_level WHERE f_status = 't' ORDER BY e_level_name ASC ", FALSE)->result(),
			'level_user' 		=> $this->db->query("SELECT b.e_level_name FROM public.tm_user_deprole a, public.tr_level b WHERE a.i_level = b.i_level AND a.username = '$username' AND a.id_company = '$id_company' AND a.i_departement = '$i_departement' AND a.f_status = 't' AND b.f_status = 't' GROUP BY b.e_level_name", FALSE),
			'today' 			=> substr($today, 0, 19),
			'holiday' 			=> $holiday,
			'header'			=> $this->db->query("SELECT * FROM public.tm_menu WHERE e_folder = '#' "),
			'cls'				=> $data_periode,
			'notif' 			=> $this->m_custom->get_notif($id_company,$i_level,$username,$i_departement),
			'notif_referensi'	=> $this->m_custom->get_notif_referensi($id_company,$i_level,$username,$i_departement),
			'company'			=> $this->db->query($sql_company)->result(),
		);
		$this->load->view('main', $data);
	}

	
	// 										) as x	
	private function menu($parent=0,$hasil)
	{
		$i_level   		= $this->session->userdata('i_level');
		$i_departement 	= $this->session->userdata('i_departement');
		$i_apps 		= $this->session->userdata('i_apps');

		$w = $this->db->query("
			SELECT
				a.i_menu,
				a.e_menu,
				a.e_folder,
				a.i_parent,
				a.n_urut,
				icon
			FROM
				tm_menu a
				LEFT JOIN tm_user_role b ON
				(a.i_menu = b.i_menu)
				LEFT JOIN tm_user_power c ON
				(b.id_user_power = c.id)
			WHERE
				c.id = '2'
				AND b.i_level = '$i_level'
				AND b.i_departement = '$i_departement'
				AND a.i_parent = '$parent'
				AND b.i_apps = '$i_apps'
				AND a.f_status = 't'
			ORDER BY
				a.n_urut
			", FALSE);

		if($parent == 0){
			$hasil .= '<ul class="nav" id="side-menu">';
			$hasil .= '  <li class="user-pro">
			<a href="#" onclick="return false;" class="waves-effect"><img src="'.base_url().'assets/images/admin.jpg" alt="user-img" class="img-circle"> <span class="hide-menu">'.$this->session->e_name.'</span>
			</a>
			</li>';
			$hasil .= '<li> <a href="'.base_url().'" class="waves-effect link-last"><i class="icon-speedometer fa-fw"></i> <span class="hide-menu">Dashboard</span></a></li>';
		}

		if(($w->num_rows())>0)
		{
			if($parent != 0){
				$s=strval($parent);
				if(strlen($s)==3){
					$hasil .= '<ul class="nav nav-second-level">';
				}elseif(strlen($s)==5){
					$hasil .= '<ul class="nav nav-third-level">';
				}else{
					$hasil .= '<ul class="nav nav-fourth-level">';
				}
			}
		}

		foreach($w->result() as $h)
		{
			$cek_row = $this->db->query("
				SELECT DISTINCT
					a.i_menu,
					a.e_menu,
					a.e_folder,
					a.i_parent,
					a.n_urut,
					icon
				FROM
					tm_menu a
					LEFT JOIN tm_user_role b ON
					(a.i_menu = b.i_menu)
					LEFT JOIN tm_user_power c ON
					(b.id_user_power = c.id)
				WHERE
					c.id = '2'
					AND b.i_level = '$i_level'
					AND a.i_parent = '$h->i_menu'
					AND b.i_apps = '$i_apps'
					AND a.f_status = 't'
				ORDER BY
					a.n_urut
				", FALSE);

			if($cek_row->num_rows() > 0){
				/*$x = $cek_row->num_rows();*/
				if($parent == 0){
					$hasil .= '<li><a href="javascript:void(0);" class="waves-effect"><i class="'.$h->icon.' fa-fw text-info"></i>&nbsp;<span class="hide-menu text-info">'.$h->e_menu.'<span class="fa arrow"></span></span></a>';
				}else{
					if ($h->e_folder == '#') {
						$hasil .= '<li><a href="javascript:void(0);" class="waves-effect"><span class="hide-menu ml-1 text-success">'.$h->e_menu.'<span class="fa arrow"></span></span></a>';
					} else {
						$hasil .= '<li class="link-last">'.$this->pquery->link_to_remote('<span class="ml-2"><i>'.$h->e_menu.'</i></span>',array('url'=>base_url().$h->e_folder.'/cform','update'=>'#main'));
					}
				}
			}else{
				if($h->e_folder != '#'){
					$hasil .= '<li class="link-last">'.$this->pquery->link_to_remote('<span class="ml-2"><i>'.$h->e_menu.'</i></span>',array('url'=>base_url().$h->e_folder.'/cform','update'=>'#main'));
				}else{
					$hasil .= '<li><a href = "#" onclick="return false"><span class="ml-2 text-danger"><i>'.$h->e_menu.'</i></span></a>';
				}
			}
			$hasil  = $this->menu($h->i_menu,$hasil);
			$hasil .= "</li>";
		}

		if($parent == 0){
			$hasil .= '<li><a href="'.base_url().'auth/logout" class="waves-effect text-info"><i class="icon-logout fa-fw"></i>&nbsp;<span class="hide-menu">Log out</span></a></li>';
			$hasil .= "</ul>";
		}

		if(($w->num_rows)>0)
		{
			if($parent != 0){
				$hasil .= "</ul>";
			}
		}

		return $hasil;
	}

	// public function get_level()
	// {
	// 	$i_departement 	= $this->input->post('i_departement');
	// 	$id_company 	= $this->session->userdata('id_company');
	// 	$username 		= $this->session->userdata('username');

	// 	$this->session->set_userdata('i_departement', $i_departement);
	// 	$this->session->unset_userdata('i_level');

	// 	$data = $this->db->query("
	// 		SELECT
	// 		    a.i_level,
	// 		    b.e_level_name
	// 		FROM
	// 		    tm_user_deprole a,
	// 		    tr_level b
	// 		WHERE
	// 		    a.i_level = b.i_level
	// 		    AND a.f_status = 't'
	// 		    AND b.f_status = 't'
	// 		    AND a.id_company = '$id_company'
	// 		    AND a.username = '$username'
	// 		    AND a.i_departement = '$i_departement'
	// 		ORDER BY b.e_level_name
	// 	", FALSE);

	// 	if($data->num_rows() > 0){
	// 		echo '<option style="display: none;">Pilih</option>';
	// 		foreach ($data->result() as $row) {
	// 			echo '<option value="'.$row->i_level.'">'.$row->e_level_name.'</option>';
	// 		}
	// 	}
	// }
	public function get_level() {
		$i_departement = $this->input->post('i_departement');
		$id_company    = $this->session->userdata('id_company');
		$username      = $this->session->userdata('username');

		$this->session->set_userdata('i_departement', $i_departement);
		$this->session->unset_userdata('i_level');

		$data = $this->db->query("
			SELECT a.i_level, b.e_level_name
			FROM tm_user_deprole a, tr_level b
			WHERE a.i_level = b.i_level
			  AND a.f_status = 't'
			  AND b.f_status = 't'
			  AND a.id_company = '$id_company'
			  AND a.username = '$username'
			  AND a.i_departement = '$i_departement'
			ORDER BY b.e_level_name
		", false);

		$html = '';
		if ($data->num_rows() > 0) {
			$html .= '<option style="display: none;">Pilih</option>';
			foreach ($data->result() as $row) {
				$html .= '<option value="'.$row->i_level.'">'.$row->e_level_name.'</option>';
			}
		}

		echo json_encode([
			'status' => true,
			'html'   => $html
		]);
	}


	public function get_departemen()
	{
		$id_company 	= $this->input->post('id_company');
		$username 		= $this->session->userdata('username');

		$row = $this->db->query("SELECT * FROM public.company WHERE id = '$id_company' ")->row();
		$newdata = array(
			'id_company' 		=> $id_company,
			'f_plus_ppn' 		=> $row->f_plus_ppn,
			'f_jasa' 			=> $row->f_jasa,
			'e_company_name'	=> $row->name,
			'short' 			=> $row->short
		);
		$this->session->set_userdata($newdata);
		$this->session->unset_userdata('i_departement');

		$data = $this->db->query(
			"SELECT b.i_departement, b.e_departement_name FROM public.tm_user_deprole a, public.tr_departement b WHERE a.i_departement = b.i_departement AND a.username = '$username' AND a.id_company = '$id_company' AND a.f_status = 't' AND b.f_status = 't' GROUP BY 1,2"
		);

		if($data->num_rows() > 0){
			echo '<option style="display: none;">Pilih</option>';
			foreach ($data->result() as $row) {
				echo '<option value="'.$row->i_departement.'">'.$row->e_departement_name.'</option>';
			}
		}
	}


	public function set_level()
	{
		$i_level 	= $this->input->post('i_level');
		$this->session->set_userdata('i_level', $i_level);
		/*$i_depart 	= $this->session->userdata('i_departement');
		$i_user 	= $this->session->userdata('username');
		$idcompany  = $this->session->userdata('id_company');
		$this->db->select('c.i_kode_lokasi, c.i_kode_master, c.i_kode_jenis, c.i_supplier_group, c.i_kode_kelompok, i_type_makloon');
		$this->db->from('public.tm_user a');
		$this->db->join('public.company b', 'a.id_company = b.id');
		$this->db->join('public.tm_user_deprole c', 'a.username = c.username and b.id = c.id_company');
		$this->db->where('c.username', $i_user);
		$this->db->where('c.i_level',$i_level);
		$this->db->where('c.id_company',$idcompany);
		$this->db->where('c.i_departement', $i_depart);
		$bebas = $this->db->get()->row();
		$cek_user 		= $bebas->i_kode_lokasi;
		$jenis 			= $bebas->i_kode_jenis;
		$kelompok 		= $bebas->i_kode_kelompok;
		$typemakloon 	= $bebas->i_type_makloon;
		$suppliergroup 	= $bebas->i_supplier_group;
		$gudang 		= $bebas->i_kode_master;

		$username = $this->session->userdata('username');
		$this->session->set_userdata('i_level', $i_level);
		$this->session->set_userdata('i_lokasi', $cek_user);
		$this->session->set_userdata('jenis_gudang', $jenis);
		$this->session->set_userdata('gudang', $gudang);
		$this->session->set_userdata('kelompok_barang', $kelompok);
		$this->session->set_userdata('type_makloon', $typemakloon);
		$this->session->set_userdata('group_supplier', $suppliergroup);*/
	}

	public function data_wip()
	{
		echo $this->m_custom->mutasi_wip();
	}

	public function data_material()
	{
		echo $this->m_custom->mutasi_material();
	}

	public function get_max_date_transaksi()
    {
        $tanggal = "";
		$d_refference = ($this->input->post('d_refference', TRUE) != null) ? formatYmd($this->input->post('d_refference', TRUE)) : null;
		$attributes = ($this->input->post('attributes', TRUE) != null) ? $this->input->post('attributes', TRUE) : [];
		$isValid = count(array_filter($attributes, fn($x) => trim($x) !== '')) === count($attributes);
        if (/* ($this->input->post('i_bagian', TRUE) != '' || $this->input->post('i_area', TRUE) != '') && */ ($isValid)) {
            $tanggal = $this->m_custom->get_max_date_transaksi($this->input->post('i_menu', TRUE), $this->input->post('e_folder', TRUE), $this->input->post('i_bagian', TRUE), $this->input->post('i_area', TRUE), $d_refference, $attributes);
        }
        echo json_encode($tanggal);
    }

	// DARI CUSTOM.MIN.JS AJAX KESINI !!
    public function countFaQ()
    {
        $page = $this->input->post('page');
        $parts = explode('/', $page);
        $folder  = $parts[0];

        $i_menu = $this->db->query("select i_menu from public.tm_menu where e_folder = '$folder'")->row()->i_menu;
        
        if (!$i_menu) {
            echo json_encode([]);
            return;
        }
        
        $faq = $this->db->query("
            select count(*) as total from tr_faq a
            inner join tr_faq_item b on a.id = b.id_document
            where b.i_menu = '$i_menu'
        ")->row();
        
        echo json_encode([
			'total' => $faq->total,
			'i_menu' => $i_menu
		]);
    }

	public function viewFaQ()
	{
		$i_menu = $this->input->get('i_menu');
		$e_menu = $this->db->query("select initcap(e_menu) as e_menu from public.tm_menu where i_menu = '$i_menu'")->row()->e_menu;

		$data = [
			'i_menu' => $i_menu,
			'e_menu' => $e_menu
		];

		$this->load->view('faq/index', $data);
	}

	public function getKeyword()
	{
		$filter = [];
		$cari =  $this->input->get('q');

		$data = $this->db->query("
			with cte as (
				select distinct unnest(e_keyword) as keyword from tr_faq tf where f_status is true
			) select * from cte where keyword ilike '%$cari%'
		");

		foreach ($data->result() as $row) {
			$filter[] = array(
				'id'   => $row->keyword,
				'text' => $row->keyword
			);
		}
		echo json_encode($filter);
	}

	public function get_faq_list()
	{
		$keyword = $this->input->post('keyword');
		$selectkeyword = $this->input->post('selectkeyword'); 
		$i_menu = $this->input->post('i_menu');

		$sql = "
			SELECT
				a.id,
				a.e_question,
				a.e_answer,
				array_to_string(e_keyword, ', ') as keyword,
				NULLIF(
					jsonb_agg(
						jsonb_build_object(
							'link', c.link,
							'info', c.e_path_info
						)
					) FILTER (WHERE c.link IS NOT NULL),
					'[]'::jsonb
				) AS dokumen
			FROM produksi.tr_faq a
			INNER JOIN tr_faq_item b ON a.id = b.id_document
			LEFT JOIN (
				SELECT y.id_document, concat(z.e_path_read_server, y.e_path_file) as link, y.e_path_info
				FROM tr_faq_file y
				CROSS JOIN tr_link_apifile z
			) AS c ON c.id_document = a.id
			WHERE b.i_menu = '$i_menu'
		";

		if (!empty($selectkeyword)) {
			$conditions = [];
			foreach ($selectkeyword as $sk) {
				$sk = $this->db->escape_like_str($sk);
				$conditions[] = "('$sk' = any(e_keyword))";
			}

			$sql .= " AND (" . implode(" OR ", $conditions) . ") ";
		}

		
		
		if ($keyword != "") {
			$sql .= " AND (
				a.e_question ILIKE '%$keyword%' OR
				a.e_answer ILIKE '%$keyword%' OR
				array_to_string(e_keyword, ', ') ILIKE '%$keyword%'
			) ";
		}
		
		$sql .= "GROUP BY 1,2,3 ORDER BY 1 ASC ";

		$data = $this->db->query($sql)->result();

		echo json_encode($data);
	}
}
