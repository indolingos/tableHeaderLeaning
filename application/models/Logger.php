<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Logger extends CI_Model {

    public function write($pesan)
    {
        $query   = $this->db->query("SELECT current_timestamp as c");
		$row     = $query->row();
		$waktu  = $row->c;
		$username = $this->session->userdata('username');
        if($username == null) {
			$username = 'crontab';
		}
		$id_company = $this->session->userdata('id_company');
		$schema = $this->session->userdata('schema');
		$ip_address = $_SERVER['REMOTE_ADDR'];
		$data = array(
			'user_id' => $username,
			'ip_address' => $ip_address,
			'waktu' => $waktu,
			'activity' => $pesan,
			'id_company' => $id_company
		);

		$this->db->insert('produksi.dgu_log', $data);
    }

	public function cek_data($id, $i_menu, $table, $id_column = 'id', $i_approve_urutan = 'i_approve_urutan') {
		return $this->db->query(
			"SELECT b.i_menu, b.i_level, a.$i_approve_urutan as i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut, b.i_level
			from $table a
			inner join tr_menu_approve b on (b.i_menu = '$i_menu' AND b.n_urut = a.$i_approve_urutan)
			where a.$id_column = '$id'
			group by 1,2,3"
		);
	}

	public function cek_data_mkt_approve($id, $i_menu, $table, $id_column = 'id', $i_approve_urutan = 'i_approve_urutan') {
		return $this->db->query(
			"SELECT b.i_menu, b.i_level, b.i_departement, a.$i_approve_urutan as i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut, b.i_level
			from $table a
			inner join tm_menu_approve b on (b.i_menu = '$i_menu' AND b.n_urut = a.$i_approve_urutan and b.e_database = 'tm_marketing_tool')
			where a.$id_column = '$id'
			group by 1,2,3,4"
		);
	}

}

/* End of file Logger.php */
