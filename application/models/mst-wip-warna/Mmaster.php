<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder){
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        $datatables->query("
                            SELECT 
                                0 as no,
                                id, 
                                i_color, 
                                e_color_name, 
                                id_company,
                                case when f_status = TRUE then 'Aktif' else 'Tidak Aktif' end as status, 
                                '$i_menu' as i_menu, 
                                '$folder' as folder 
                            FROM 
                                tr_color
                            WHERE
                                id_company = '$idcompany'
                            ORDER BY
                                i_color,
                                e_color_name
                            ", FALSE);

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
            $id= trim($data['i_color']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;&nbsp;&nbsp;";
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
        $this->db->from('tr_color');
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
        $this->db->update('tr_color', $data);
    }

    public function cekkode($kode){
        $idcompany  = $this->session->userdata('id_company');

        return $this->db->query("SELECT i_color FROM tr_color WHERE i_color ='$kode' AND id_company = '$idcompany'", FALSE);
    }

    public function baca($id){
        $idcompany  = $this->session->userdata('id_company');

        return $this->db->query("SELECT * FROM tr_color WHERE i_color = '$id' AND id_company = '$idcompany'", FALSE);
    }

    public function insert($icolor, $ecolorname){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
              'i_color'        => $icolor,
              'e_color_name'   => $ecolorname,   
              'id_company'     => $idcompany,  
              'd_entry'        => current_datetime(),   
    );
    
    $this->db->insert('tr_color', $data);
    }

    public function update($id, $icolor, $ecolorname){
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id'             => $id,
            'i_color'        => $icolor,
            'e_color_name'   => $ecolorname,    
            'd_update'       => current_datetime(),   
    );

    $this->db->where('id', $id);
    $this->db->where('id_company', $idcompany);
    $this->db->update('tr_color', $data);
    }

    public function is_color_exists($ecolorname){
        $ecolorname = trim($ecolorname);
        $idcompany  = $this->session->userdata('id_company');
        $query = $this->db->query("SELECT TRIM(e_color_name) FROM tr_color WHERE e_color_name = '$ecolorname' AND id_company = '$idcompany'", FALSE);
        return ($query->num_rows() >= 1) ? true : false;
    }

    public function get_list_color($id_company, $q='')
    {
        $sql = <<<SQL
                SELECT id, i_color, e_color_name
                FROM tr_color 
                WHERE id_company = '$id_company'
                    AND f_status = 't'
                    AND (
                        i_color ilike '%$q%' OR
                        e_color_name ilike '%$q%'
                    )
                ORDER BY e_color_name ASC
        SQL;

        return $this->db->query($sql);
    }

	public function get_data_color()
    {
        $id_company  = $this->session->userdata('id_company');
        $sql = <<<SQL
                SELECT i_color, e_color_name, id
                FROM tr_color WHERE id_company = $id_company AND f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */