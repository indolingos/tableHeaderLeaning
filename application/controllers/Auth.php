<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function index()
	{
		cek_login();
		$data = array(
			'apps' => $this->db->query("SELECT * FROM public.tr_apps", FALSE)
		);
		$this->load->view('auth', $data);
	}

	public function set_company()
	{
		$company = explode('|', $this->input->post('company', TRUE));

		if ($company != '0') {
			$this->session->set_userdata('schema', $company[0]);
		} else {
			$this->session->set_userdata('schema', 'public');
		}
	}

	public function login()
	{
		$session_user_keys = [
	        'username','e_name','id_company','f_plus_ppn','i_apps','i_store','status',
	        'uri','printerhost','e_company_name','i_departement','e_departement_name',
	        'i_level','e_level_name','short','f_include_print'
	    ];
		$this->session->unset_userdata($session_user_keys);

		$username = $this->input->post('username');
		$e_pass_token = $this->input->post('e_pass_token');
		$username = $this->sanitize_input($username);
		$password = md5(md5($this->input->post('password')));
		$company  = explode('|', $this->input->post('company', TRUE));
		// $this->set_company();
		$this->session->set_userdata('schema', 'produksi');

		// var_dump($company);
		// die();
		// $this->db->select('a.username, a.e_name, b.name e_company_name, a.id_company, b.i_apps, a.i_store, a.i_status, a.e_printer_uri, a.e_printer_host');
		// $this->db->from('public.tm_user a');
		// $this->db->join('public.company b', 'a.id_company = b.id');
		// $this->db->where('a.f_status', 't');
		// $this->db->where('a.username', $username);
		// $this->db->where('a.e_password', $password);
		// $this->db->where('b.id', $company[1]);
		// $cek_user = $this->db->get();
		$cek_user = $this->db->query(
			"SELECT
				a.username,
				a.e_name,
				b.name e_company_name,
				a.id_company,
				b.i_apps,
				b.f_plus_ppn,
				b.f_jasa,
				a.i_store,
				a.i_status,
				a.e_printer_uri,
				a.e_printer_host,
				CASE WHEN a.i_departement_last IS NULL OR a.i_departement_last = '' THEN c.i_departement ELSE a.i_departement_last END as i_departement,
				CASE WHEN a.i_level_last IS NULL OR a.i_level_last = '' THEN c.i_level ELSE a.i_level_last END as i_level,
				CASE WHEN a.i_departement_last IS NULL OR a.i_departement_last = '' THEN d.e_departement_name ELSE ab.e_departement_name END,
				CASE WHEN a.i_level_last IS NULL OR a.i_level_last = '' THEN e.e_level_name ELSE ac.e_level_name END,
				b.short,
				a.f_include_print
			FROM
				public.tm_user a
			INNER JOIN public.company b ON
				(a.id_company = b.id)
			LEFT JOIN public.tr_departement ab ON
				(ab.i_departement = a.i_departement_last)
			LEFT JOIN public.tr_level ac ON
				(ac.i_level = a.i_level_last)
			INNER JOIN public.tm_user_deprole c ON
				(a.username = c.username)
			INNER JOIN public.tr_departement d ON
				(c.i_departement = d.i_departement)
			INNER JOIN public.tr_level e ON
				(c.i_level = e.i_level)
			WHERE
				a.f_status = 't'
				AND a.username = '$username'
				AND c.i_departement = d.i_departement
				AND c.username = '$username'
				AND (a.e_password = '$password' OR a.e_pass_token = '$e_pass_token')
				AND b.id = '$company[1]'
				AND c.id_company = '$company[1]'
				AND c.i_level = e.i_level
				AND a.f_status = 't'
				AND b.f_status = 't'
				AND c.f_status = 't'
				AND d.f_status = 't' limit 1;"
		);

		if ($cek_user->num_rows() > 0) {
			$datauser = $cek_user->row();
			$newdata = array(
				'username'  		=> $datauser->username,
				'e_name'   			=> $datauser->e_name,
				'id_company' 		=> $datauser->id_company,
				'f_plus_ppn' 		=> $datauser->f_plus_ppn,
				'f_jasa' 			=> $datauser->f_jasa,
				'i_apps' 			=> $datauser->i_apps,
				'i_store' 			=> $datauser->i_store,
				'status' 			=> $datauser->i_status,
				'uri' 				=> $datauser->e_printer_uri,
				'printerhost'		=> $datauser->e_printer_host,
				'e_company_name'	=> $datauser->e_company_name,
				'i_departement'		=> $datauser->i_departement,
				'e_departement_name'=> $datauser->e_departement_name,
				'i_level'			=> $datauser->i_level,
				'e_level_name'		=> $datauser->e_level_name,
				'short' 			=> $datauser->short,
				'f_include_print' 	=> $datauser->f_include_print
			);

			$this->session->set_userdata($newdata);
			cek_session();
			$this->Logger->write('Login');

			redirect(base_url('main'));
		} else {
			redirect('auth', 'refresh');
		}
	}

	public function logout()
	{
		cek_session();
		$this->Logger->write('Logout');

		$departement = $this->uri->segment(3);
		$level = $this->uri->segment(4);
		$id_company = $this->session->userdata('id_company');
		$username = $this->session->userdata('username');

		$this->db->query("UPDATE public.tm_user SET i_departement_last='$departement', i_level_last='$level' WHERE id_company='$id_company' AND username='$username'");

		$this->session->sess_destroy();
		redirect(base_url('auth'), 'refresh');
	}

	public function get_company()
	{
		$i_apps = $this->input->post('i_apps');
		// $data   = $this->db->query("SELECT * FROM company WHERE i_apps = '$i_apps' AND f_status = 't' ORDER BY name ASC", FALSE);
		$sql = <<<SQL
			SELECT a.id, lower(b.e_apps) e_apps, a.name
			FROM public.company a
			INNER JOIN tr_apps b ON b.i_apps = a.i_apps
			WHERE a.i_apps = '$i_apps' AND a.f_status = 't' ORDER BY name ASC
		SQL;
		$data = $this->db->query($sql, FALSE);

		if ($data->num_rows() > 0) {
			echo '<option value=""></option>';
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->e_apps . '|' . $row->id . '">' . strtoupper($row->name) . '</option>';
				// echo '<option value="produksi|'.$row->id.'">'.strtoupper($row->name).'</option>';
			}
		}
	}

	protected function sanitize_input($data)
	{
		// Remove spaces from the beginning and end
		$data = trim($data);
		// Remove backslashes
		$data = stripslashes($data);
		// Remove special characters
		$data = preg_replace('/[^A-Za-z0-9-_]/', '', $data);
		return $data;
	}

	public function get_company_select()
	{
		$filter = [];
		$q = replace_kutip($this->input->get('q'));
		// $data = $this->db->query("
		// 	SELECT a.id, lower(b.e_apps) e_apps, a.short||' ~ '||a.name AS name
		// 	FROM public.company a
		// 	INNER JOIN tr_apps b ON b.i_apps = a.i_apps
		// 	WHERE a.i_apps = '2' AND a.f_status = 't' AND (a.name ILIKE '%$q%' OR a.short ILIKE '%$q%')
		// 	ORDER BY name ASC
		// ");
		$data = $this->db->query("
			SELECT distinct a.id, lower(b.e_apps) e_apps, l1.name
			FROM public.company a
			INNER JOIN tr_apps b ON b.i_apps = a.i_apps
			left join public.tr_akses_rutin c on (c.f_status = true and c.isodow = EXTRACT(ISODOW FROM current_date) and current_time between c.d_on and c.d_off)
			left join public.tr_akses_memo d on (a.id = any(d.i_company) and d.f_status = true and now() between d.d_on and d.d_off )
			, lateral (select a.short||' ~ '||a.name AS name ) as l1
			WHERE a.i_apps = 2 AND a.f_status = true and (c.i_akses_rutin is not null or d.i_akses_memo is not null)
			AND (l1.name ILIKE '%$q%' OR a.short ILIKE '%$q%')
			ORDER BY 3 asc
		");
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $row) {
				$filter[] = array(
					'id'   => $row->e_apps . '|' . $row->id,
					'text' => strtoupper($row->name)
				);
			}
		} else {
			$filter[] = array(
				'id'   => null,
				'text' => "Tidak Ada Data"
			);
		}
		echo json_encode($filter);
	}

	/** akses halaman password protected */
	public function administrator()
	{
		$data = [
			'password' => 'Semangat2020'
		];
		$this->load->view('administrator_utility_page', $data);
	}

	public function akses_memo_submit()
	{
		$response = [
			'status' => false,
			'message' => 'Unknown Error',
			'data' => []
		];

		/** array params */
		$id_company = $this->input->post('id_company');
		if (empty($id_company)) {
			echo json_encode($response);
			return;		
		}

		/** clean input id_company 
		 * contoh input 'produksi|5'
		*/
		$_id_company = [];
		foreach ($id_company as $text) {
			$explode = explode('|', $text);
			$_id_company[] = $explode[1];
		}

		/** array to text postgresql */
		$id_company = '{'. join(',', $_id_company) . '}';

		$date_from = $this->input->post('date_from');
		$date_to = $this->input->post('date_to');
		$csrf = $this->security->get_csrf_hash();

		$this->load->model('M_administrator_utility');

		$this->M_administrator_utility->insert_akses_memo($id_company, $date_from, $date_to);

		$response['status'] = true;
		$response['message'] = 'Success';
		echo json_encode($response);
	}

}
