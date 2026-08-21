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
                                b.e_area_cover_name,
                                c.e_sales,
                                to_char(a.d_start, 'dd-mm-yyyy') d_dstart,
                                to_char(a.d_finish, 'dd-mm-yyyy') d_finish,
                                a.id_company, $i_menu as i_menu, '$folder' as folder 
                            FROM
                                tr_salesman_area_cover a
                            INNER JOIN tr_area_cover b ON
                                (b.id = a.id_area_cover)
                            INNER JOIN tr_salesman c ON
                                (c.id = a.id_sales)
                            WHERE a.id_company = $idcompany
                            ORDER BY b.e_area_cover_name, e_sales", FALSE);
        
		$datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            }
            if(check_role($i_menu, 3)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
			return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id');
        $datatables->hide('id_company');

        return $datatables->generate();
	}

    public function status($id){
            $this->db->select('f_status');
            $this->db->from('tr_salesman_area_cover');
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
            $this->db->update('tr_salesman_area_cover', $data);
    }

	function cek_data($id){
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select('a.*, b.e_area_cover_name, c.e_sales');
        $this->db->from('tr_salesman_area_cover a');
        $this->db->join('tr_area_cover b', 'b.id = a.id_area_cover', 'inner');
        $this->db->join('tr_salesman c', 'c.id = a.id_sales', 'inner');
        $this->db->where('a.id', $id);
        $this->db->where('a.id_company', $idcompany);
        return $this->db->get();
    }

    public function get_area_cover()
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_area_cover a
            WHERE a.id_company = $idcompany and a.f_status = 't'
        SQL;
        return $this->db->query($sql);
    }

    public function get_salesman()
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_salesman a
            WHERE a.id_company = $idcompany and a.f_status = 't'
        SQL;
        return $this->db->query($sql);
    }

	public function insert($id, $idschemetype, $idsales, $dstart, $dfinish){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id'    => $id,
            'id_area_cover'   => $idschemetype,
            'id_sales'    => $idsales,  
            'd_start'    => $dstart,  
            'd_finish'    => $dfinish,  
            'id_company'    => $idcompany,  
            'd_entry'         => current_datetime(),        
        );
        
        $this->db->insert('tr_salesman_area_cover', $data);
    }

    public function update($id, $idschemetype, $idsales, $dstart, $dfinish){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_area_cover'   => $idschemetype,    
            'id_sales'   => $idsales,
            'd_start'    => $dstart,  
            'd_finish'    => $dfinish,  
            'id_company'    => $idcompany,       
            'd_update'       => current_datetime(), 
        );

        $this->db->where('id', $id);
        $this->db->update('tr_salesman_area_cover', $data);
    }

}

/* End of file Mmaster.php */