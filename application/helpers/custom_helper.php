<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

function cek_session()
{
	$ci = &get_instance();

	$username = $ci->session->userdata('username');
	if ($username == '') {
		$ci->session->sess_destroy();
		if (is_ajax()) {
			echo json_encode(['status' => false, 'redirect' => base_url('auth')]);
			exit;
		}
		redirect(base_url('auth'));
	}

	$schema = $ci->session->userdata('schema');
	if ($schema == 'public') {
		$ci->session->sess_destroy();
		if (is_ajax()) {
			echo json_encode(['status' => false, 'redirect' => base_url('auth')]);
			exit;
		}
		redirect(base_url('auth'));
	}

	$id_company = $ci->session->userdata('id_company');
	$ci->load->model('M_custom');
	if ($ci->M_custom->check_akses_status($username, $id_company) == "f") {
		$ci->session->sess_destroy();
		if (is_ajax()) {
			echo json_encode(['status' => false, 'redirect' => base_url('auth')]);
			exit;
		}
		redirect(base_url('auth'));
	}
}


function is_ajax()
{
	return (
		!empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
		strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
	);
}

//-- check logged user
// function cek_session()
// {
// 	$ci = &get_instance();
// 	$username = $ci->session->userdata('username');
// 	if ($username == '') {
// 		$ci->session->sess_destroy();
// 		redirect(base_url('auth'));
// 	}
// 	$schema = $ci->session->userdata('schema');
// 	if ($schema == 'public') {
// 		$ci->session->sess_destroy();
// 		redirect(base_url('auth'));
// 	}
// }

function cek_login()
{
	$ci = &get_instance();
	$username = $ci->session->userdata('username');
	if ($username != '') {
		redirect(base_url('main'));
	}
}


if (!function_exists('check_role')) {
	function check_role($i_menu, $id)
	{
		$ci = get_instance();

		$ci->load->model('M_custom');
		$option = $ci->M_custom->cek_role($i_menu, $id);

		return $option;
	}
}

if (!function_exists('date_closing')) {
	function date_closing($folder)
	{
		$ci = get_instance();
		$id_company = $ci->session->userdata('id_company');
		$ci->load->model('M_custom');
		$option = $ci->M_custom->date_closing($folder, $id_company);

		return json_encode([
			'date_closing' => ($option->year_month_array) ? $option->year_month_array : [],
			'min_date' => ($option->min_date) ? $option->min_date : '',
			'min_date_m_y' => ($option->min_date_m_y) ? $option->min_date_m_y : '',
		]);
	}
}

if (!function_exists('check_role_folder')) {
	function check_role_folder($folder, $id)
	{
		$ci = get_instance();

		$ci->load->model('M_custom');
		$option = $ci->M_custom->check_role_folder($folder, $id);

		return $option;
	}
}


if (!function_exists('check_constant')) {
	function check_constant($constant)
	{

		$ci = get_instance();
		$id_company = $ci->session->userdata('id_company');
		$cek = $ci->db->query(
			"SELECT
                detail_constant
            FROM
                public.company a,
                public.constant b
            WHERE
                a.id = b.id_company
                AND id = '$id_company'
                AND constant = '$constant' "
		);
		if ($cek->num_rows() > 0) {
			return $cek->row()->detail_constant;
		} else {
			return '';
		}
	}
}

//-- current date time function
if (!function_exists('current_datetime')) {
	function current_datetime()
	{
		$ci = get_instance();
		$query   = $ci->db->query("SELECT current_timestamp as c");
		$row     = $query->row();
		$waktu   = $row->c;
		return $waktu;
	}
}

function encrypt_url($string)
{
	$output = false;
	$secret_key     = 'dialogue-group';
	$secret_iv      = 'group';
	$encrypt_method = 'aes-256-cbc';
	$key    = hash("sha256", $secret_key);
	$iv     = substr(hash("sha256", $secret_iv), 0, 16);
	$result = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
	$output = base64_encode($result);
	$output = str_replace('=', '', $output);
	return $output;
}
function decrypt_url($string)
{
	$output = false;
	$secret_key     = 'dialogue-group';
	$secret_iv      = 'group';
	$encrypt_method = 'aes-256-cbc';
	$key    = hash("sha256", $secret_key);
	$iv = substr(hash("sha256", $secret_iv), 0, 16);
	$output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
	return $output;
}

function getTahun()
{
	$interval = new DateInterval('P1Y');

	$dateTime = new DateTime();
	$lastYear = $dateTime->sub($interval)->format('Y');

	$dateTime = new DateTime();
	$nextYear = $dateTime->add($interval)->format('Y');

	$dateTime = new DateTime();
	$thisYear = $dateTime->format('Y');

	//$data = $lastYear . ' ' . $thisYear . ' ' . $nextYear;
	$data = array();
	array_push($data, $lastYear, $thisYear, $nextYear);
	return $data;
}

function getBulan()
{
	$data = array(
		"01" => "Januari",
		"02" => "Februari",
		"03" => "Maret",
		"04" => "April",
		"05" => "Mei",
		"06" => "Juni",
		"07" => "Juli",
		"08" => "Agustus",
		"09" => "September",
		"10" => "Oktober",
		"11" => "November",
		"12" => "Desember",
	);
	return $data;
}

function removetext($input)
{
	$res = preg_replace("/[^0-9]/", "", $input);
	return $res;
}

function removeEmoji($text)
{

	$clean_text = "";

	// Match Emoticons
	$regexEmoticons = '/[\x{1F600}-\x{1F64F}]/u';
	$clean_text = preg_replace($regexEmoticons, '', $text);

	// Match Miscellaneous Symbols and Pictographs
	$regexSymbols = '/[\x{1F300}-\x{1F5FF}]/u';
	$clean_text = preg_replace($regexSymbols, '', $clean_text);

	// Match Transport And Map Symbols
	$regexTransport = '/[\x{1F680}-\x{1F6FF}]/u';
	$clean_text = preg_replace($regexTransport, '', $clean_text);

	// Match Miscellaneous Symbols
	$regexMisc = '/[\x{2600}-\x{26FF}]/u';
	$clean_text = preg_replace($regexMisc, '', $clean_text);

	// Match Dingbats
	$regexDingbats = '/[\x{2700}-\x{27BF}]/u';
	$clean_text = preg_replace($regexDingbats, '', $clean_text);

	return $clean_text;
}


function my_operator($a, $b, $char)
{
	switch ($char) {
		case '=':
			return $a = $b;
		case '*':
			return $a * $b;
		case '+':
			return $a + $b;
		case '/':
			return $a / $b;
		case '-':
			return $a - $b;
	}
}

function get_menu()
{
	$ci = get_instance();

	$ci->load->model('M_custom');
	$option = $ci->M_custom->get_menu();
	return $option;
}

function get_submenu($i_menu)
{
	$ci = get_instance();

	$ci->load->model('M_custom');
	$option = $ci->M_custom->get_submenu($i_menu);
	return $option;
}


function formatYmd($date)
{
	return date('Y-m-d', strtotime($date));
}

function formatperiode($date)
{
	return date('Ym', strtotime($date));
}

function formatperiodemy($date)
{
	return date('m-Y', strtotime($date));
}

function formatdmY($date)
{
	return date('d-m-Y', strtotime($date));
}

if (!function_exists('month')) {
	function month($a)
	{
		if ($a == '') $b = '';
		if ($a == '01') $b = 'Januari';
		if ($a == '02') $b = 'Februari';
		if ($a == '03') $b = 'Maret';
		if ($a == '04') $b = 'April';
		if ($a == '05') $b = 'Mei';
		if ($a == '06') $b = 'Juni';
		if ($a == '07') $b = 'Juli';
		if ($a == '08') $b = 'Agustus';
		if ($a == '09') $b = 'September';
		if ($a == '10') $b = 'Oktober';
		if ($a == '11') $b = 'November';
		if ($a == '12') $b = 'Desember';
		return $b;
	}
}

if (!function_exists('format_indo')) {
	function format_indo($date)
	{
		return date('d-m-Y', strtotime($date));
	}
}

if (!function_exists('format_bulan')) {
	function format_bulan($date)
	{
		return date('d', strtotime($date)) . ' ' . month(date('m', strtotime($date))) . ' ' . date('Y', strtotime($date));
	}
}

if (!function_exists('format_bulan_tahun')) {
	function format_bulan_tahun($date)
	{
		return month(date('m', strtotime($date))) . ' ' . date('Y', strtotime($date));
	}
}

if (!function_exists('format_ym')) {
	function format_ym($date)
	{
		return date('ym', strtotime($date));
	}
}

if (!function_exists('format_to_ym')) {
	function format_to_ym($date)
	{
		return date('ym', strtotime($date));
	}
}

if (!function_exists('format_Ym')) {
	function format_Ym($date)
	{
		return date('Ym', strtotime($date));
	}
}

if (!function_exists('formatYm')) {
	function formatYm($date)
	{
		return date('Ym', strtotime($date));
	}
}

if (!function_exists('format_Y')) {
	function format_Y($date)
	{
		return date('Y', strtotime($date));
	}
}

if (!function_exists('warna')) {
	function warna($angka)
	{
		if ($angka > 0) {
			return "table-success bold";
		} else if ($angka < 0) {
			return "table-danger red_bold";
		}
	}
}

function to_pg_array($set)
{
	settype($set, 'array'); // can be called with a scalar or array
	$result = array();
	foreach ($set as $t) {
		if (is_array($t)) {
			$result[] = to_pg_array($t);
		} else {
			$t = str_replace('"', '\\"', $t); // escape double quote
			if (!is_numeric($t)) // quote only non-numeric values
				$t = '"' . $t . '"';
			$result[] = $t;
		}
	}
	return implode(",", $result); // format
}
function array_to_string($set)
{
    settype($set, 'array'); // can be called with a scalar or array
    $result = array();
    foreach ($set as $t) {
        if (is_array($t)) {
            $result[] = to_pg_array($t);
        } else {
            $t = str_replace("'", "\\'", $t); // escape double quote
            if (!is_numeric($t)) // quote only non-numeric values
                $t = "'" . $t . "'";
            $result[] = $t;
        }
    }
    return implode(",", $result); // format
}

function to_pg_string($str)
{
	$array = explode(',', $str);
	$quoted = array_map(function ($item) {
		return "'" . trim($item) . "'";
	}, $array);
	$result = implode(', ', $quoted);
	return $result;
}


if (!function_exists('mbulan')) {
	function mbulan($a)
	{
		if ($a == '01') $b = 'Januari';
		if ($a == '02') $b = 'Februari';
		if ($a == '03') $b = 'Maret';
		if ($a == '04') $b = 'April';
		if ($a == '05') $b = 'Mei';
		if ($a == '06') $b = 'Juni';
		if ($a == '07') $b = 'Juli';
		if ($a == '08') $b = 'Agustus';
		if ($a == '09') $b = 'September';
		if ($a == '10') $b = 'Oktober';
		if ($a == '11') $b = 'Nopember';
		if ($a == '12') $b = 'Desember';
		return $b;
	}
}

function is_image($filepath)
{
	if (file_exists($filepath)) {
		$image_type = getimagesize($filepath);

		if (true == $image_type) {
			if (in_array($image_type[2], array(IMAGETYPE_GIF, IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_BMP))) {
				return true;
			}
		}
	}

	return false;
}

function isImageByExtension($filename)
{
	$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	$allowed = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
	return in_array($ext, $allowed);
}

function int_to_string($inputString)
{
	$array = explode(',', $inputString);

	// Menambahkan tanda petik tunggal di sekitar setiap elemen
	foreach ($array as &$value) {
		$value = "'$value'";
	}

	// Menggabungkan kembali array menjadi string dengan koma
	$outputString = implode(',', $array);
	return $outputString;
}


// function my_operator($a, $b, $char)
// {
// 	switch ($char) {
// 		case '=':
// 			return $a = $b;
// 		case '*':
// 			return $a * $b;
// 		case '+':
// 			return $a + $b;
// 		case '/':
// 			return $a / $b;
// 		case '-':
// 			return $a - $b;
// 	}
// }


function capitalize($text)
{
	return ucwords(strtolower($text));
}

function upper($text)
{
	return strtoupper($text);
}

function lower($text)
{
	return strtolower($text);
}


function excelColumnRange($lower, $upper)
{
	++$upper;
	for ($i = $lower; $i !== $upper; ++$i) {
		yield $i;
	}
}

if (!function_exists('replace_kutip')) {
	function replace_kutip($str)
	{
		return str_replace("'", "", $str);
	}
}

if (!function_exists('replace_coma')) {
	function replace_coma($str)
	{
		return str_replace(",", "", $str);
	}
}

if (!function_exists('replace_space')) {
	function replace_space($str)
	{
		return str_replace("%20", " ", $str);
	}
}

function v_js()
{
	return date('YmdHis');
}

function penyebut($nilai)
{
	$nilai = abs($nilai);
	$huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
	$temp = "";

	if ($nilai < 12) {
		$temp = " " . $huruf[$nilai];
	} else if ($nilai < 20) {
		$temp = penyebut($nilai - 10) . " belas";
	} else if ($nilai < 100) {
		$temp = penyebut(floor($nilai / 10)) . " puluh" . penyebut($nilai % 10);
	} else if ($nilai < 200) {
		$temp = " seratus" . penyebut($nilai - 100);
	} else if ($nilai < 1000) {
		$temp = penyebut(floor($nilai / 100)) . " ratus" . penyebut($nilai % 100);
	} else if ($nilai < 2000) {
		$temp = " seribu" . penyebut($nilai - 1000);
	} else if ($nilai < 1000000) {
		$temp = penyebut(floor($nilai / 1000)) . " ribu" . penyebut($nilai % 1000);
	} else if ($nilai < 1000000000) {
		$temp = penyebut(floor($nilai / 1000000)) . " juta" . penyebut($nilai % 1000000);
	} else if ($nilai < 1000000000000) {
		$temp = penyebut(floor($nilai / 1000000000)) . " milyar" . penyebut(fmod($nilai, 1000000000));
	} else if ($nilai < 1000000000000000) {
		$temp = penyebut(floor($nilai / 1000000000000)) . " trilyun" . penyebut(fmod($nilai, 1000000000000));
	}

	return $temp;
}

function penyebutDecimal($nilai)
{
	$nilai = number_format($nilai, 2, '.', '');
	$parts = explode('.', $nilai);
	$integerPart = penyebut($parts[0]);

	if ($parts[1] == '00') {
		return trim($integerPart);
	} else {
		$decimalPart = penyebut($parts[1]);
		return trim($integerPart) . " Koma " . trim($decimalPart);
	}
}

function terbilang($nilai)
{
	if ($nilai < 0) {
		$hasil = "minus " . trim(penyebut($nilai));
	} else {
		$hasil = trim(penyebut($nilai));
	}
	return $hasil;
}

function angkaRomawi($angka)
{
	$angka = intval($angka);
	$result = '';

	$array = [
		'M' => 1000,
		'CM' => 900,
		'D' => 500,
		'CD' => 400,
		'C' => 100,
		'XC' => 90,
		'L' => 50,
		'XL' => 40,
		'X' => 10,
		'IX' => 9,
		'V' => 5,
		'IV' => 4,
		'I' => 1
	];

	foreach ($array as $roman => $value) {
		$matches = intval($angka / $value);

		$result .= str_repeat($roman, $matches);

		$angka = $angka % $value;
	}

	return $result;
}

function getBrowser()
{
	$u_agent = $_SERVER['HTTP_USER_AGENT'];
	$bname = 'Unknown';
	$platform = 'Unknown';
	$version = "";

	//First get the platform?
	if (preg_match('/linux/i', $u_agent)) {
		$platform = 'linux';
	} elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
		$platform = 'mac';
	} elseif (preg_match('/windows|win32/i', $u_agent)) {
		$platform = 'windows';
	}

	// Next get the name of the useragent yes seperately and for good reason
	if (preg_match('/MSIE/i', $u_agent) && !preg_match('/Opera/i', $u_agent)) {
		$bname = 'Internet Explorer';
		$ub = "MSIE";
	} elseif (preg_match('/Firefox/i', $u_agent)) {
		$bname = 'Mozilla Firefox';
		$ub = "Firefox";
	} elseif (preg_match('/OPR/i', $u_agent)) {
		$bname = 'Opera';
		$ub = "Opera";
	} elseif (preg_match('/Chrome/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
		$bname = 'Google Chrome';
		$ub = "Chrome";
	} elseif (preg_match('/Safari/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
		$bname = 'Apple Safari';
		$ub = "Safari";
	} elseif (preg_match('/Netscape/i', $u_agent)) {
		$bname = 'Netscape';
		$ub = "Netscape";
	} elseif (preg_match('/Edge/i', $u_agent)) {
		$bname = 'Edge';
		$ub = "Edge";
	} elseif (preg_match('/Trident/i', $u_agent)) {
		$bname = 'Internet Explorer';
		$ub = "MSIE";
	}

	// finally get the correct version number
	$known = array('Version', $ub, 'other');
	$pattern = '#(?<browser>' . join('|', $known) .	')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
	if (!preg_match_all($pattern, $u_agent, $matches)) {
		// we have no matching number just continue
	}
	// see how many we have
	$i = count($matches['browser']);
	if ($i != 1) {
		//we will have two since we are not using 'other' argument yet
		//see if version is before or after the name
		if (strripos($u_agent, "Version") < strripos($u_agent, $ub)) {
			$version = $matches['version'][0];
		} else {
			$version = $matches['version'][1];
		}
	} else {
		$version = $matches['version'][0];
	}

	// check if we have a number
	if ($version == null || $version == "") {
		$version = "?";
	}

	return [
		'userAgent' => $u_agent,
		'name'      => $bname,
		'version'   => $version,
		'platform'  => $platform,
		'pattern'    => $pattern
	];
}

function warna_rgb()
{
	return 'CEE7FF';
}

if (!function_exists('get_periode_aktif')) {
	function get_periode_aktif()
	{
		$default_periode = date('Ym');

		$ci = get_instance();
		$id_company = $ci->session->userdata('id_company');
		$query = $ci->db->query("SELECT i_periode FROM tm_periode WHERE id_company = '$id_company' ORDER BY i_periode DESC LIMIT 1");
		if ($query->num_rows() > 0) {
			$default_periode = $query->row()->i_periode;
		}

		return $default_periode;
	}
}


if (!function_exists('get_flag_number')) {
	function get_flag_number()
	{
		$default = null;

		$ci = get_instance();
		$id_company = $ci->session->userdata('id_company');
		$query = $ci->db->query("SELECT f_running_number_area FROM public.company WHERE id = '$id_company'");
		if ($query->num_rows() > 0) {
			$default = $query->row()->f_running_number_area;
		}

		return $default;
	}
}

if (!function_exists('get_flag_number')) {
	function get_flag_number()
	{
		$default = null;

		$ci = get_instance();
		$id_company = $ci->session->userdata('id_company');
		$query = $ci->db->query("SELECT f_running_number_area FROM public.company WHERE id = '$id_company'");
		if ($query->num_rows() > 0) {
			$default = $query->row()->f_running_number_area;
		}

		return $default;
	}
}


if (!function_exists('e_running_number_type')) {
	function e_running_number_type()
	{
		$default = null;

		$ci = get_instance();
		$id_company = $ci->session->userdata('id_company');
		$query = $ci->db->query("SELECT e_running_number_type FROM public.company WHERE id = '$id_company'");
		if ($query->num_rows() > 0) {
			$default = $query->row()->e_running_number_type;
		}
		return $default;
	}
}



function _post($name)
{
	$ci = get_instance();
	return $ci->input->post($name);
}

function _get($name)
{
	$ci = get_instance();
	return $ci->input->get($name);
}

function _uri($number)
{
	$ci = get_instance();
	return $ci->uri->segment($number);
}

function formatRoundOrInt($number, $digit = 4)
{
	// Check if the number has decimal places
	if (is_numeric($number) && floor($number) != $number) {
		// If it has decimals, round it up to 4 decimal places
		return rtrim(rtrim(number_format($number, $digit, '.', ','), '0'), '.');
	} else {
		// If it's an integer, return it as is (without decimal places)
		return number_format($number, 0, '.', ',');
	}
}

function periode_perubahan_hitungan()
{
	return date('2024-11-01');
}

if (!function_exists('is_rfid')) {
	function is_rfid()
	{
		$ci = get_instance();

		$ci->load->model('M_custom');
		return $ci->M_custom->is_rfid();
	}
}

if (!function_exists('periode_format')) {
	function periode_format($periode = '')
	{
		if ($periode == '') {
			return;
		}

		// check delimiter '-'
		$periode = str_replace("-", "", $periode);
		$tahun = substr($periode, 0, 4);
		$bulan = substr($periode, 4, 2);

		$bulan = getBulan()[$bulan];
		return $bulan . " " . $tahun;
	}
}
function smart_wordwrap($string, $width = 75, $break = "\n")
{
	// split on problem words over the line length
	$pattern = sprintf('/([^ ]{%d,})/', $width);
	$output = '';
	$words = preg_split($pattern, $string, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);

	foreach ($words as $word) {
		if (false !== strpos($word, ' ')) {
			// normal behaviour, rebuild the string
			$output .= $word;
		} else {
			// work out how many characters would be on the current line
			$wrapped = explode($break, wordwrap($output, $width, $break));
			$count = $width - (strlen(end($wrapped)) % $width);

			// fill the current line and add a break
			$output .= substr($word, 0, $count) . $break;

			// wrap any remaining characters from the problem word
			$output .= wordwrap(substr($word, $count), $width, $break, true);
		}
	}

	// wrap the final output
	return wordwrap($output, $width, $break);
}

function formatNumber($number)
{
	// Format angka dengan 10 desimal untuk memastikan semua angka ter-cover
	$formatted = number_format($number, 4, '.', '');
	// Hapus nol di belakang koma
	$trimmed = rtrim(rtrim($formatted, '0'), '.');
	return $trimmed;
}

if (!function_exists('get_date_cutoff_cutting')) {
	function get_date_cutoff_cutting()
	{
		return date('Y-m-d', strtotime('2025-03-01'));
	}
}

if (!function_exists('is_company_jasa')) {
	function is_company_jasa()
	{
		$ci = get_instance();

		$id_company = $ci->session->userdata('id_company');
		$sql = <<<SQL
			SELECT f_jasa FROM public.company WHERE id = '$id_company'
		SQL;
		$query = $ci->db->query($sql);
		if ($query->num_rows() > 0 && $query->row()->f_jasa == 't') {
			return true;
		}

		return false;
	}
}

if (!function_exists('safe_growth')) {
	/**
	 * Hitung persentase growth dengan aman (tanpa simbol %)
	 *
	 * @param float|int $current      Nilai tahun sekarang
	 * @param float|int $previous     Nilai tahun sebelumnya
	 * @param string    $zero_message Pesan jika previous = 0 ∞
	 * @return string|float           Hasil growth (angka saja)
	 */
	function safe_growth($current, $previous, $zero_message = '0')
	{
		$current = (float) $current;
		$previous = (float) $previous;

		if ($previous == 0.0) {
			if ($current == 0.0) {
				return 0; // tidak ada perubahan
			}
			return $zero_message; // pertumbuhan tak terhingga
		}

		$growth = (($current / $previous) - 1) * 100;
		return round($growth, 2); // angka decimal, tanpa simbol %
	}
}


if (!function_exists('get_all_role_laporan')) {
	function get_all_role_laporan($i_menu)
	{
		$ci = get_instance();
		$ci->load->model('M_custom');
		return $ci->M_custom->get_all_role_laporan($i_menu);
	}
}

function get_date_cutoff_running_number()
{
	return date('ym', strtotime('2026-01-01'));
}


function i_status_in()
{
	return "'1','2','3','6'";
}



function set_filter_date_from($dfrom)
{
	$ci = &get_instance();
	if (strlen($dfrom) <= 0) {
		$dfrom = decrypt_url($ci->uri->segment(3));
		if (strlen($dfrom) <= 0) {
			$dfrom = awalbulan();
		}
	}

	$dayOfWeek = date('w', strtotime($dfrom));
	// if ($dayOfWeek == 0) {
	// 	$dfrom = date('Y-m-d', strtotime($dfrom . ' +1 day'));
	// }
	return formatdmY($dfrom);
}

function set_filter_date_to($dto)
{
	$ci = &get_instance();
	if (strlen($dto) <= 0) {
		$dto = decrypt_url($ci->uri->segment(4));
		if (strlen($dto) <= 0) {
			$dto = hariini();
		}
	}
	return formatdmY($dto);
}

function hariini()
{
	return date('d-m-Y');
}

function awalbulan()
{
	return date('01-m-Y');
}

if (!function_exists('get_date_cutoff_nomor_dokumen_sj_masuk_makloon')) {
	function get_date_cutoff_nomor_dokumen_sj_masuk_makloon()
	{
		return date('Y-m-d', strtotime('2026-04-05'));
	}
}

function setFillColorByRange($obj, $range, $rgb = [245, 244, 184])
{
	// resolve ke Worksheet
	if ($obj instanceof Spreadsheet) {
		$sheet = $obj->getActiveSheet();
	} elseif ($obj instanceof Worksheet) {
		$sheet = $obj;
	} else {
		throw new Exception('Parameter harus Spreadsheet atau Worksheet');
	}

	// validasi RGB
	if (count($rgb) !== 3) {
		throw new Exception('RGB harus array [R,G,B]');
	}

	$hex = sprintf(
		'%02X%02X%02X',
		max(0, min(255, $rgb[0])),
		max(0, min(255, $rgb[1])),
		max(0, min(255, $rgb[2]))
	);

	// apply style
	$sheet->getStyle($range)->applyFromArray([
		'fill' => [
			'fillType' => Fill::FILL_SOLID,
			'startColor' => [
				'rgb' => $hex,
			],
		],
	]);
}


function clean_filename_part($text)
{
	// normalize ke ASCII
	$text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);

	// lowercase
	$text = strtolower($text);

	// ganti non alphanumeric jadi _
	$text = preg_replace('/[^a-z0-9]/', '_', $text);

	// rapihin underscore
	$text = preg_replace('/_+/', '_', $text);

	return trim($text, '_');
}

function normalize_text($text)
{
    $text = trim($text);

    // samakan semua jenis dash jadi -
    $text = str_replace([
        '–', // en dash
        '—', // em dash
        '−', // minus unicode
    ], '-', $text);

    // uppercase
    $text = strtoupper($text);

    return $text;
}

if (!function_exists('format_waktu')) {
    function format_waktu($datetime)
    {
        if (empty($datetime)) {
            return '-';
        }

        $time = strtotime($datetime);
        $diff = time() - $time;

        // Format jam
        $jam = date('H:i', $time);

        // Kurang dari 1 menit
        if ($diff < 60) {
            return 'Baru saja';
        }

        // Menit
        if ($diff < 3600) {
            $menit = floor($diff / 60);
            return $menit . ' menit yang lalu';
        }

        // Jam
        if ($diff < 86400) {
            $jam_lalu = floor($diff / 3600);
            return $jam_lalu . ' jam yang lalu';
        }

        // Hari
        if ($diff < 604800) {
            $hari = floor($diff / 86400);

            if ($hari == 1) {
                return 'Kemarin';
            }

            return $hari . ' hari yang lalu';
        }

        // Minggu
        if ($diff < 2592000) {
            $minggu = floor($diff / 604800);
            return $minggu . ' minggu yang lalu';
        }

        // Bulan
        if ($diff < 31536000) {
            $bulan = floor($diff / 2592000);
            return $bulan . ' bulan yang lalu';
        }

        // Tahun
        $tahun = floor($diff / 31536000);
        return $tahun . ' tahun yang lalu';
    }
}
