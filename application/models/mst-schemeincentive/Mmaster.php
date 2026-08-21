<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	function data($i_menu, $folder){
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

		$datatables->query("SELECT
                                row_number() over() as nomor,
                                a.id,
                                b.e_scheme_type_name,
                                a.e_scheme_name,
                                to_char(a.d_from, 'dd-mm-yyyy') d_dfrom,
                                to_char(a.d_to, 'dd-mm-yyyy') d_to,
                                a.id_company,
                                LEAD(d_from) OVER (
                                    PARTITION BY a.id_scheme_type, a.id_company ORDER BY d_from asc
                                ) AS next_d_from,
                                case
                                    when
                                        a.f_status = TRUE 
                                    then
                                        'Aktif' 
                                    else
                                        'Tidak Aktif' 
                                end
                                as status, $i_menu as i_menu, '$folder' as folder 
                            FROM
                                tr_scheme_incentive a
                            INNER JOIN tr_scheme_type b ON
                                (b.id = a.id_scheme_type)
                            WHERE a.id_company = $idcompany
                            ORDER BY a.e_scheme_name", FALSE);
        
        $datatables->edit(
        'status', 
                function ($data) {
                    $id         = trim($data['id']);
                    $folder     = $data['folder'];
                    $id_menu    = $data['i_menu'];
                    $status     = $data['status'];
                    $next_d_from = $data['next_d_from'];
                    if ($status=='Aktif') {
                        $warna = 'success';
                    }else{
                        $warna = 'danger';
                    }
                    $data    = '';
                    if(check_role($id_menu, 3) && ($next_d_from == '' || $next_d_from == null)){
                        $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                    }else{
                        $data   .= "<span class=\"label label-$warna\">$status</span>";
                    }
                    return $data;
                }
        );

		$datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $next_d_from = $data['next_d_from'];
            $data = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            }
            if(check_role($i_menu, 3) && ($next_d_from == '' || $next_d_from == null)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
			return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id');
        $datatables->hide('next_d_from');
        $datatables->hide('id_company');

        return $datatables->generate();
	}

    public function status($id){
            $this->db->select('f_status');
            $this->db->from('tr_scheme_incentive');
            $this->db->where('id', $id);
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
            $this->db->where('id', $id);
            $this->db->update('tr_scheme_incentive', $data);
    }

    public function gettanggalawal($idschemetype){
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select('max(to_char(d_from,\'MM-DD-YYYY\')) as d_to, to_char(current_date,\'MM-DD-YYYY\') as d_current');
        $this->db->from('tr_scheme_incentive');
        $this->db->where('id_scheme_type', $idschemetype);
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

	function cek_data($id){
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select('a.*, b.e_scheme_type_name');
        $this->db->from('tr_scheme_incentive a');
        $this->db->join('tr_scheme_type b', 'b.id = a.id_scheme_type', 'inner');
        $this->db->where('a.id', $id);
        $this->db->where('a.id_company', $idcompany);
        return $this->db->get();
    }

    public function cek_datadetail($id){
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select('a.*');
        $this->db->from('tr_scheme_incentive_item a');
        $this->db->join('tr_scheme_incentive b', 'b.id = a.id_scheme_incentive', 'inner');
        $this->db->where('a.id_scheme_incentive', $id);
        $this->db->where('b.id_company', $idcompany);
        return $this->db->get();
    }

    public function get_scheme_type()
    {
        $sql = <<<SQL
            SELECT * FROM tr_scheme_type
        SQL;
        return $this->db->query($sql);
    }

	public function insert($id, $idschemetype, $escheme, $dfrom, $dto){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id'    => $id,
            'id_scheme_type'   => $idschemetype,
            'e_scheme_name'    => $escheme,  
            'd_from'    => $dfrom,  
            'd_to'    => $dto,  
            'id_company'    => $idcompany,  
            'd_entry'         => current_datetime(),        
        );
        
        $this->db->insert('tr_scheme_incentive', $data);

        $this->db->query(
            "UPDATE tr_scheme_incentive a SET d_to = coalesce(b.next_d_from,'9999-09-09'::date)
            FROM (
                select id, id_company, id_scheme_type, d_from, d_to , 
                (LEAD(d_from) OVER (
                    PARTITION BY id_company, id_scheme_type ORDER BY d_from asc
                ) - interval '1 days')::date AS next_d_from
                from tr_scheme_incentive 
                WHERE id_scheme_type = $idschemetype AND f_status = TRUE
                ORDER BY id_company, id_scheme_type, d_from    
            ) b WHERE b.id = a.id"
        );
    }

    public function deletedetail($id)
    {
        $this->db->where('id_scheme_incentive', $id);
        $this->db->delete('tr_scheme_incentive_item');
    }

    public function insertdetail($id,$n_min1,$n_max1,$n_min2,$n_max2,$v_incentive,$n_pengurang,$f_gugur)
    {
        $data = array(
            'id_scheme_incentive'    => $id,
            'n_min1'   => $n_min1,
            'n_max1'   => $n_max1,
            'n_min2'   => $n_min2,
            'n_max2'   => $n_max2,
            'v_incentive'   => $v_incentive,
            'n_pengurang'   => $n_pengurang,
            'f_gugur'   => $f_gugur,  
        );
        
        $this->db->insert('tr_scheme_incentive_item', $data);
    }

    public function update($id, $idschemetype, $escheme, $dfrom, $dto){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_scheme_type'   => $idschemetype,    
            'e_scheme_name'   => $escheme,
            'd_from'    => $dfrom,  
            'd_to'    => $dto,  
            'id_company'    => $idcompany,       
            'd_update'       => current_datetime(), 
        );

        $this->db->where('id', $id);
        $this->db->update('tr_scheme_incentive', $data);

        $this->db->query(
            "UPDATE tr_scheme_incentive a SET d_to = coalesce(b.next_d_from,'9999-09-09'::date)
            FROM (
                select id, id_company, id_scheme_type, d_from, d_to , 
                (LEAD(d_from) OVER (
                    PARTITION BY id_company, id_scheme_type ORDER BY d_from asc
                ) - interval '1 days')::date AS next_d_from
                from tr_scheme_incentive 
                WHERE id_scheme_type = $idschemetype AND f_status = TRUE
                ORDER BY id_company, id_scheme_type, d_from    
            ) b WHERE b.id = a.id"
        );
    }

}

/* End of file Mmaster.php */