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
                                a.i_area_cover,
                                a.e_area_cover_name,
                                a.id_company,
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
                                tr_area_cover a
                            WHERE a.id_company = $idcompany
                            ORDER BY a.e_area_cover_name", FALSE);
        
        $datatables->edit(
        'status', 
                function ($data) {
                    $id         = trim($data['id']);
                    $folder     = $data['folder'];
                    $id_menu    = $data['i_menu'];
                    $status     = $data['status'];
                    if ($status=='Aktif') {
                        $warna = 'success';
                    }else{
                        $warna = 'danger';
                    }
                    $data    = '';
                    if(check_role($id_menu, 3)){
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
            $this->db->from('tr_area_cover');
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
            $this->db->update('tr_area_cover', $data);
    }

    function cekkode($iareacover){
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select('*');
        $this->db->from('tr_area_cover');
        $this->db->where('i_area_cover', $iareacover);
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    function cekkodeedit($iareacoverold, $iareacover){
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select('*');
        $this->db->from('tr_area_cover');
        $this->db->where('i_area_cover <>', $iareacoverold);
        $this->db->where('i_area_cover', $iareacover);
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function area($cari)
    {
        $idcompany  = $this->session->userdata('id_company');

        return $this->db->query(
            "SELECT
                DISTINCT
                a.id,
                i_area,
                a.e_area
            FROM
                tr_area a
            WHERE
                $idcompany = ANY(a.id_company)
                AND (i_area ILIKE '%$cari%'
                OR a.e_area ILIKE '%$cari%')
                AND a.f_status = 't'
            ORDER BY
                3
            ",
            FALSE
        );
    }

    public function city($cari, $iarea)
    {
        return $this->db->query(
            "SELECT
                DISTINCT
                a.id,
                i_city,
                a.e_city_name
            FROM
                tr_city a
            WHERE
                a.id_area = $iarea
                AND (i_city ILIKE '%$cari%'
                OR a.e_city_name ILIKE '%$cari%')
                AND a.f_status = 't'
            ORDER BY
                3
            ",
            FALSE
        );
    }

	function cek_data($id){
        $idcompany  = $this->session->userdata('id_company');

        $this->db->select('a.*');
        $this->db->from('tr_area_cover a');
        $this->db->where('a.id', $id);
        $this->db->where('a.id_company', $idcompany);
        return $this->db->get();
    }

    public function cek_datadetail($id){
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query(
            "SELECT 
                a.id_area_cover,
                a.id_area,
                concat(c.e_area, ' (', c.i_area, ')') as e_area,
                jsonb_agg(distinct
                    jsonb_build_object('id_city', a.id_city, 'e_city', concat(d.e_city_name, ' (', d.i_city, ')'))
                ) as city
            from
                tr_area_cover_item a
            inner join tr_area_cover b on
                b.id = a.id_area_cover
            inner join tr_area c on
                c.id = a.id_area
            inner join tr_city d on
                d.id = a.id_city
                and d.id_area = c.id
            where
                a.id_area_cover = '$id'
                and b.id_company = '$idcompany'
            group by 1,2,3
            order by e_area");
    }

    public function get_area()
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_area WHERE '$idcompany' = ANY(id_company)
        SQL;
        return $this->db->query($sql);
    }

    public function get_city($iarea)
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_city WHERE id_area = $iarea
        SQL;
        return $this->db->query($sql);
    }

	public function insert($id, $iareacover, $eareacover){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id'    => $id,
            'i_area_cover'   => $iareacover,
            'e_area_cover_name'    => $eareacover,
            'id_company'    => $idcompany,  
            'd_entry'         => current_datetime(),        
        );
        
        $this->db->insert('tr_area_cover', $data);
    }

    public function deletedetail($id)
    {
        $this->db->where('id_area_cover', $id);
        $this->db->delete('tr_area_cover_item');
    }

    public function insertdetail($id,$iarea,$icity)
    {
        $data = array(
            'id_area_cover'    => $id,
            'id_area'   => $iarea,
            'id_city'   => $icity,
        );
        
        $this->db->insert('tr_area_cover_item', $data);
    }

    public function update($id, $iareacover, $eareacover){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_area_cover'   => $iareacover,    
            'e_area_cover_name'   => $eareacover,
            'id_company'    => $idcompany,       
            'd_update'       => current_datetime(), 
        );

        $this->db->where('id', $id);
        $this->db->update('tr_area_cover', $data);
    }

}

/* End of file Mmaster.php */