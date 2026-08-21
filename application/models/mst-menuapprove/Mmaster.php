<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    public function menu($id_menu = null)
    {
        $where = '';
        if($id_menu != null) {
            $where = "WHERE i_menu <> '$id_menu'";
        }
        return $this->db->query("SELECT DISTINCT i_menu, e_menu
            FROM public.tm_menu a
            WHERE a.f_status = 't' AND a.i_menu <> '$this->i_menu' AND e_folder <> '#' AND a.i_menu not in (SELECT i_menu FROM public.tr_menu_approve $where)
            ORDER BY 2 ASC
        ", false);
    }

    public function datalevel($cari){
        return $this->db->query("SELECT  
                a.i_level,
                a.e_level_name
            FROM
            tr_level a
            WHERE a.f_status = 't'
            AND (upper(a.i_level) LIKE '%$cari%'
                OR upper(a.e_level_name) LIKE '%$cari%') 
            ORDER BY 2 ASC", FALSE);
    }

    public function datadepartement($cari){
        return $this->db->query("SELECT  
                a.i_departement,
                a.e_departement_name
            FROM
            tr_departement a
            WHERE a.f_status = 't'
            AND (upper(a.i_departement) LIKE '%$cari%'
                OR upper(a.e_departement_name) LIKE '%$cari%') 
            ORDER BY 2 ASC", FALSE);
    }

    public function insert($i_menu, $i_level, $n_urut, $i_departement){	
        $data = array(
                        'i_menu'        => $i_menu,
                        'i_level'       => $i_level,
                        'n_urut'        => $n_urut,
                        'i_departement' => $i_departement,
        );
        $this->db->insert('public.tr_menu_approve', $data);
    }

    public function delete_by_menu($id){
        $this->db->where('i_menu',$id);
        $this->db->delete('public.tr_menu_approve');
    }

	public function data($i_menu,$folder){
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                ROW_NUMBER() over() AS NO,
                a.i_menu,
                a.i_level,
                a.i_departement,
                b.e_menu,
                l.e_level_name,
                a.n_urut,
                c.e_departement_name,
                '$i_menu' AS i_menu_current_folder,
                '$folder' AS folder
            FROM
                public.tr_menu_approve a
            INNER JOIN public.tm_menu b ON (b.i_menu = a.i_menu)
            INNER JOIN public.tr_level l ON (a.i_level = l.i_level)
            LEFT JOIN tr_departement c on (c.i_departement = a.i_departement)
            ORDER BY
                b.e_menu, a.n_urut ASC 
        ", FALSE);
        
        $datatables->edit('e_menu', function ($data) {
            $i_menu_current_folder  = $data['i_menu_current_folder'];
            $i_menu  = $data['i_menu'];
            $e_menu  = $data['e_menu'];
            $i_level = $data['i_level'];
            $folder  = $data['folder'];
            $data    = "<div class='d-flex justify-content-between'><strong>$e_menu</strong>";
            if(check_role($i_menu_current_folder, 2)){
                $data .= "<div><a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$i_menu\",\"#main\"); return false;' class='bg-white btn-rounded p-2'><i class='ti-eye h4 text-success font-weight-bold'></i></a>&nbsp;&nbsp;&nbsp;";
            }
            if (check_role($i_menu_current_folder, 3)) {
                $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$i_menu\",\"#main\"); return false;' class='bg-white btn-rounded p-2'><i class='ti-pencil-alt h4 text-indigo font-weight-bold'></i></a>&nbsp;&nbsp;&nbsp;</div></div>";
            }
            return $data;
        });
        $datatables->hide('i_menu_current_folder');
        $datatables->hide('i_menu');
        $datatables->hide('i_departement');
		$datatables->hide('i_level');
        $datatables->hide('folder');
        
        return $datatables->generate();
    }

    public function get_data_by($id)
    {
        $sql = <<<SQL
            SELECT a.i_menu, json_agg(json_build_object('i_menu', a.i_menu, 'i_level', a.i_level, 'n_urut', a.n_urut, 'i_departement', a.i_departement, 'e_menu', b.e_menu, 'e_level_name', c.e_level_name, 'e_departement_name', d.e_departement_name) order by a.n_urut) as menu_approve_detail FROM tr_menu_approve a
            inner join public.tm_menu b on b.i_menu = a.i_menu
            inner join tr_level c on c.i_level = a.i_level
            left join tr_departement d on d.i_departement = a.i_departement
            where a.i_menu = '$id'
            group by 1
        SQL;

        return $this->db->query($sql);
    }
}

/* End of file Mmaster.php */