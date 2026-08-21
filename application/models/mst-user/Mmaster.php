<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	function data($i_menu,$idcompany,$folder){
		$datatables = new Datatables(new CodeigniterAdapter);
        if ($this->session->userdata('i_departement')=='1') {
            $and = "";
        }else{
            $and = "AND username = '".$this->session->userdata('username')."' ";
        }
        $datatables->query("
            SELECT
                0 AS no,
                username,
                e_name,
                CASE
                    WHEN f_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status,
                $i_menu AS i_menu ,
                '$folder' AS folder
            FROM
                public.tm_user
            WHERE
                id_company = '$idcompany'
                $and
        ",FALSE);

        $datatables->edit(
            'status',
            function ($data) {
                $id         = trim($data['username']);
                $folder     = $data['folder'];
                $id_menu    = $data['i_menu'];
                $status     = $data['status'];
                if ($status=='Aktif') {
                    $warna = 'success';
                }else{
                    $warna = 'danger';
                }
                $data    = '';
                if(check_role($id_menu, 3) && $this->session->userdata('i_departement')=='1'){
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                }else{
                    $data   .= "<span class=\"label label-$warna\">$status</span>";
                }
                return $data;
            }
        );

		$datatables->add('action', function ($data) {
            $iuser      = trim($data['username']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $data       = '';
            /*if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$iuser/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            }*/
            if(check_role($i_menu, 3)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$iuser/\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
			return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        return $datatables->generate();
	}

    public function cek_kode($kode){
        $this->db->select('*');
        $this->db->from('public.tm_user');
        $this->db->where('LOWER(username)', strtolower($kode));
        $this->db->where('id_company', $this->session->userdata('id_company'));
        return $this->db->get();
    }

    public function status($id){
        $this->db->select('f_status');
        $this->db->from('public.tm_user');
        $this->db->where('username', $id);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat
        );
        $this->db->where('username', $id);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->update('public.tm_user', $data);
    }

	public function cek_data($iuserold, $idcompany){
        // $this->db->select('a.*, d.i_level, d.e_level_name');
        // $this->db->from('public.tm_user as a');
        // $this->db->join('public.tm_user_deprole as c', 'c.id_company = a.id_company and c.username=a.username', 'left');
        // $this->db->join('public.tr_level as d', 'd.i_level = c.i_level', 'left');
        // $this->db->where('a.username', $iuserold);
        // $this->db->where('a.id_company', $idcompany);

        // return $this->db->get();
        return $this->db->query("SELECT a.*, a2.e_name AS e_name_atasan, d.i_level, d.e_level_name, e.iuser_area, e.e_area, ee.iuser_area_kas, ee.e_area_kas, f.id_salesman, f.e_sales, g.i_rv_type, g.e_rv_type_name, h.i_pv_type, h.e_pv_type_name
        FROM public.tm_user AS a
        LEFT JOIN public.tm_user_deprole AS c ON
            (c.id_company = a.id_company AND c.username = a.username)
        LEFT JOIN public.tr_level AS d ON
            (d.i_level = c.i_level)
        LEFT JOIN (
            SELECT ea.id_company, ea.username, jsonb_agg(ea.i_area || '|' || ea.id_area) AS iuser_area, jsonb_agg(eb.e_area) AS e_area
            FROM public.tm_user_area ea
            INNER JOIN tr_area eb ON
                (eb.id = ea.id_area AND eb.i_area = ea.i_area AND ea.id_company = ANY(eb.id_company))
            GROUP BY 1,2
        ) e ON
            (e.id_company = a.id_company AND e.username = a.username)
        LEFT JOIN (
            SELECT ea.id_company, ea.username, jsonb_agg(ea.id_area) AS iuser_area_kas, jsonb_agg(eb.e_area) AS e_area_kas
            FROM public.tm_user_area_kas ea
            INNER JOIN tr_area eb ON
                (eb.id = ea.id_area AND ea.id_company = ANY(eb.id_company))
            GROUP BY 1,2
        ) ee ON
            (ee.id_company = a.id_company AND ee.username = a.username)
        LEFT JOIN (
            SELECT fa.id_company, fa.username, jsonb_agg(fa.id_salesman) AS id_salesman, jsonb_agg(fb.e_sales) AS e_sales
            FROM public.tm_user_salesman fa
            INNER JOIN tr_salesman fb ON
                (fb.id = fa.id_salesman AND fa.id_company = fb.id_company)
            GROUP BY 1,2
        ) f ON
            (f.id_company = a.id_company AND f.username = a.username)
        LEFT JOIN (
            SELECT ga.i_company, ga.username, jsonb_agg(ga.i_rv_type) AS i_rv_type, jsonb_agg(gb.e_rv_type_name) AS e_rv_type_name
            FROM public.tm_user_kas_rv ga
            INNER JOIN public.tr_rv_type gb ON
                (gb.i_rv_type = ga.i_rv_type AND ga.i_company = gb.i_company)
            GROUP BY 1,2
        ) g ON
            (g.i_company = a.id_company AND g.username = a.username)
        LEFT JOIN (
            SELECT ha.i_company, ha.username, jsonb_agg(ha.i_pv_type) AS i_pv_type, jsonb_agg(hb.e_pv_type_name) AS e_pv_type_name
            FROM public.tm_user_kas_pv ha
            INNER JOIN public.tr_pv_type hb ON
                (hb.i_pv_type = ha.i_pv_type AND ha.i_company = hb.i_company)
            GROUP BY 1,2
        ) h ON
            (h.i_company = a.id_company AND h.username = a.username)
        LEFT JOIN public.tm_user a2 ON a2.username = a.username_atasan AND a2.id_company = a.id_company
        WHERE a.username = '$iuserold' AND a.id_company = '$idcompany'
        ");
    }

    public function bacadept(){
        $this->db->select(" * from public.tr_departement where f_status = 't' ",false);
        return $this->db->get();
    }

    public function bacalevel(){
        $this->db->select(" * from public.tr_level where f_status = 't' ",false);
        return $this->db->get();
    }

    public function bacauserarea()
    {
        $id_company = $this->session->userdata('id_company');
        $this->db->select(" * from tr_area WHERE '$id_company' = any(id_company)", false);
        return $this->db->get();
    }

    public function bacausersalesman()
    {
        $id_company = $this->session->userdata('id_company');
        $this->db->select(" * from tr_salesman WHERE id_company = '$id_company'", false);
        return $this->db->get();
    }

    public function bacauserkasrv()
    {
        $id_company = $this->session->userdata('id_company');
        $this->db->select(" * from tr_rv_type WHERE i_company = '$id_company'", false);
        return $this->db->get();
    }

    public function bacauserkaspv()
    {
        $id_company = $this->session->userdata('id_company');
        $this->db->select(" * from tr_pv_type WHERE i_company = '$id_company'", false);
        return $this->db->get();
    }

    public function get_user($id_company=null, $i_user=null){
        $this->db->select('*');
        $this->db->from('tm_user');

        if ($id_company != null && $i_user != null) {
            $this->db->where('username', $i_user);
            $this->db->where('id_company', $id_company);
        }

        return $this->db->get();
    }

	public function insert($idcompany, $iuser, $eusername, $password, $username_atasan=null){
        $data = array(
            'id_company' => $idcompany,
            'username'   => $iuser,
            'e_password' => $password,
            'e_name'     => $eusername,
            'createdat'  => current_datetime(),
        );

        if ($username_atasan != null) {
            $data['username_atasan'] = $username_atasan;
        }

        $this->db->insert('public.tm_user', $data);
    }

    public function insertdeproll($idcompany, $departement, $Level, $iuser){
        $data = array(
            'id_company'     => $idcompany,
            'username'       => $iuser,
            'i_departement'  => $departement,
            'i_level'        => $Level,
            'i_apps'         => '2'
        );

        $this->db->insert('public.tm_user_deprole', $data);
    }

    public function insertuserarea($idcompany, $eusername, $i_area, $id_area)
    {
        $data = [
            'id_company' => $idcompany,
            'username' => $eusername,
            'i_area' => $i_area,
            'id_area' => $id_area
        ];

        $this->db->insert('public.tm_user_area', $data);
    }

    public function insertuserareakas($idcompany, $eusername, $id_area)
    {
        $data = [
            'id_company' => $idcompany,
            'username' => $eusername,
            'id_area' => $id_area
        ];

        $this->db->insert('public.tm_user_area_kas', $data);
    }

    public function insertusersalesman($idcompany, $eusername, $id_salesman)
    {
        $data = [
            'id_company' => $idcompany,
            'username' => $eusername,
            'id_salesman' => $id_salesman
        ];

        $this->db->insert('public.tm_user_salesman', $data);
    }

    public function insertuserkasrv($idcompany, $eusername, $i_rv_type)
    {
        $data = [
            'i_company' => $idcompany,
            'username' => $eusername,
            'i_rv_type' => $i_rv_type
        ];

        $this->db->insert('public.tm_user_kas_rv', $data);
    }

    public function insertuserkaspv($idcompany, $eusername, $i_pv_type)
    {
        $data = [
            'i_company' => $idcompany,
            'username' => $eusername,
            'i_pv_type' => $i_pv_type
        ];

        $this->db->insert('public.tm_user_kas_pv', $data);
    }

    public function delete_user_area($idcompany, $iuserold)
    {
        $this->db->where('id_company', $idcompany);
        $this->db->where('username', $iuserold);
        $this->db->delete('public.tm_user_area');
    }
    public function delete_user_area_kas($idcompany, $iuserold)
    {
        $this->db->where('id_company', $idcompany);
        $this->db->where('username', $iuserold);
        $this->db->delete('public.tm_user_area_kas');
    }
    public function delete_user_salesman($idcompany, $iuserold)
    {
        $this->db->where('id_company', $idcompany);
        $this->db->where('username', $iuserold);
        $this->db->delete('public.tm_user_salesman');
    }
    public function delete_user_kas_rv($idcompany, $iuserold)
    {
        $this->db->where('i_company', $idcompany);
        $this->db->where('username', $iuserold);
        $this->db->delete('public.tm_user_kas_rv');
    }
    public function delete_user_kas_pv($idcompany, $iuserold)
    {
        $this->db->where('i_company', $idcompany);
        $this->db->where('username', $iuserold);
        $this->db->delete('public.tm_user_kas_pv');
    }
    public function update($iuser, $eusername, $idcompany, $iuserold, $username_atasan=null){
        $data = array(
            'username'   => $iuser,
            'e_name'     => $eusername,
            'modifiedat' => current_datetime(),
        );

        if ($username_atasan != null) {
            $data['username_atasan'] = $username_atasan;
        }

        $this->db->where('username', $iuserold);
        $this->db->where('id_company', $idcompany);
        $this->db->update('public.tm_user', $data);
    }

    public function updatepass($idcompany, $passwordbaru, $iuserold){
        $data = array(
              'e_password' => $passwordbaru,
        );
        $this->db->where('username', $iuserold);
        $this->db->where('id_company', $idcompany);
        $this->db->update('public.tm_user', $data);
    }

    public function get_list_user($q='', $i_user)
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT *
        FROM public.tm_user
        WHERE e_name ILIKE '%$q%' AND id_company = '$id_company'
            AND username <> '$i_user'
        SQL;

        return $this->db->query($sql);
    }

    public function update_password($idcompany, $iuser, $password)
    {
        $data = array(
              'e_password' => $password,
        );
        $this->db->where('username', $iuser);
        $this->db->where('id_company', $idcompany);
        $this->db->update('public.tm_user', $data);
    }

    public function validate_old_password($id_company, $iuser, $password_old)
    {
        $password_old = md5(md5($password_old));

        $sql = <<<SQL
            SELECT * FROM public.tm_user WHERE id_company = '$id_company' AND username = '$iuser' AND e_password = '$password_old'
        SQL;

        return $this->db->query($sql)->num_rows() == 1;
    }

    public function update_signature($id_company, $iuser, $data_update)
    {
        if (empty($data_update)) {
            return;
        }
        $signature = @$data_update['signature_image'];

        $data = array(
              'signature_image' => $signature,
        );
        $this->db->where('username', $iuser);
        $this->db->where('id_company', $id_company);
        $this->db->update('public.tm_user', $data);
    }

}
/* End of file Mmaster.php */
