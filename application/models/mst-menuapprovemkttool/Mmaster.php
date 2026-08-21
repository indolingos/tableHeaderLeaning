<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    public function mkt_jenis($id_mkt_jenis = null)
    {
        $where = '';
        if($id_mkt_jenis != null) {
            $where = "WHERE id_mkt_jenis <> '$id_mkt_jenis'";
        }
        return $this->db->query("SELECT DISTINCT id, i_mkt_jenis, e_mkt_name
            FROM produksi.tr_marketing_tools_jenis a
            WHERE a.id not in (SELECT id_mkt_jenis FROM produksi.tr_menu_approve_mkt_tool $where)
            ORDER BY 2 ASC
        ", false);
    }

    public function datalevel($cari){
        return $this->db->query("SELECT  
                b.n_urut,
                a.i_level,
                concat(a.e_level_name, coalesce(' - '||c.e_departement_name, '')) as e_level_name
            FROM
            tr_level a
            inner join public.tr_menu_approve b on (b.i_level = a.i_level)
            left join public.tr_departement c on (c.i_departement = b.i_departement)
            WHERE a.f_status = 't' and b.i_menu = '21105'
            AND (upper(a.i_level) LIKE '%$cari%'
                OR upper(a.e_level_name) LIKE '%$cari%'
                OR upper(c.e_departement_name) LIKE '%$cari%') 
            ORDER BY 2 ASC", FALSE);
    }

    public function datamkttype($cari, $id_mkt_jenis) {
        $table = '';
        switch($id_mkt_jenis) {
            case 1:
                $table = "tr_marketing_tools_loyal_type";
                break;
            case 2:
                $table = "tr_marketing_tools_promo_type";
                break;
            case 3:
                $table = "tr_marketing_tools_type";
                break;
            default:
                break;
        }
        $sql = <<<SQL
            SELECT  
                a.id,
                a.i_mkt_type,
                a.e_mkt_name
            FROM
            $table a
            WHERE (upper(a.i_mkt_type) LIKE '%$cari%'
                OR upper(a.e_mkt_name) LIKE '%$cari%') 
            ORDER BY 1 ASC
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('produksi.tr_menu_approve_mkt_tool');
        return $this->db->get()->row()->id + 1;
    }

    public function delete($id_mkt_jenis)
    {
        $this->db->where('id_mkt_jenis', $id_mkt_jenis);
        $this->db->delete('produksi.tr_menu_approve_mkt_tool');
    }

    public function insert($id, $id_mkt_jenis, $imkttype, $nurut, $fkondisi, $nkondisi, $ekondisi){	
        $data = array(
            'id'                    => $id,
            'id_mkt_jenis'          => $id_mkt_jenis,
            'id_mkt_item_type'      => $imkttype,
            'n_urut'               => $nurut,
            'f_mkt_condition'       => $fkondisi,
            'n_mkt_condition'       => $nkondisi,
            'e_mkt_operator'        => $ekondisi,
        );
        $this->db->insert('produksi.tr_menu_approve_mkt_tool', $data);
    }

    /* public function update($id, $id_mkt_jenis, $imkttype, $nurut, $fkondisi, $nkondisi, $ekondisi){	
        $data = array(
            'id_mkt_jenis'          => $id_mkt_jenis,
            'id_mkt_item_type'      => $imkttype,
            'n_urut'               => $nurut,
            'f_mkt_condition'       => $fkondisi,
            'n_mkt_condition'       => $nkondisi,
            'e_mkt_operator'        => $ekondisi,
        );
        $this->db->where('id', $id);
        $this->db->update('produksi.tr_menu_approve_mkt_tool', $data);
    }

    public function delete($values)
    {
        $sql = <<<SQL
            with cte(id) as (
                VALUES
                $values
            )
            delete from produksi.tr_menu_approve_mkt_tool where id not in (select id from cte)
        SQL;
        $this->db->query($sql);
    } */

    public function delete_by_menu($id){
        $this->db->where('id',$id);
        $this->db->delete('produksi.tr_menu_approve_mkt_tool');
    }

	public function data($i_menu,$folder){
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                0 AS NO,
                a.id_mkt_jenis,
                a.id_mkt_item_type,
                b.e_mkt_name as e_mkt_jenis,
                case 
                    when a.id_mkt_jenis = 1 then concat(e.i_mkt_type, ' - ', e.e_mkt_name)
                    when a.id_mkt_jenis = 2 then concat(d.i_mkt_type, ' - ', d.e_mkt_name)
                    else concat(c.i_mkt_type, ' - ', c.e_mkt_name)
                end as e_mkt_type_name,
                string_agg(concat(l.e_level_name, coalesce('-'||dep.e_departement_name, '')), ' -> ' order by al.n_urut ASC) as e_level_name,
                a.f_mkt_condition,
                case when a.f_mkt_condition is true then concat(a.e_mkt_operator, a.n_mkt_condition) else '' end as e_mkt_condition
            FROM
                produksi.tr_menu_approve_mkt_tool a
            INNER JOIN produksi.tr_marketing_tools_jenis b ON (b.id = a.id_mkt_jenis)
            INNER JOIN public.tr_menu_approve al ON (al.n_urut = ANY(a.n_urut) and al.i_menu = '21105')
            INNER JOIN public.tr_level l ON (l.i_level = al.i_level)
            left join public.tr_departement dep ON (dep.i_departement = al.i_departement)
            LEFT JOIN produksi.tr_marketing_tools_type c ON (c.id = a.id_mkt_item_type)
            LEFT JOIN produksi.tr_marketing_tools_promo_type d ON (d.id = a.id_mkt_item_type)
            LEFT JOIN produksi.tr_marketing_tools_loyal_type e ON (e.id = a.id_mkt_item_type)
            GROUP by 1,2,3,4,5,7,8
            ORDER BY
                b.e_mkt_name ASC 
        ", FALSE);
        
        $datatables->edit('e_mkt_jenis', function ($data) use($i_menu, $folder) {
            $id_mkt_jenis  = $data['id_mkt_jenis'];
            $e_mkt_jenis  = $data['e_mkt_jenis'];
            $data    = "<div class='d-flex justify-content-between'><strong>$e_mkt_jenis</strong>";
            if(check_role($i_menu, 2)){
                $data .= "<div><a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id_mkt_jenis\",\"#main\"); return false;' class='bg-white btn-rounded p-2'><i class='ti-eye h4 text-success font-weight-bold'></i></a>&nbsp;&nbsp;&nbsp;";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id_mkt_jenis\",\"#main\"); return false;' class='bg-white btn-rounded p-2'><i class='ti-pencil-alt h4 text-indigo font-weight-bold'></i></a>&nbsp;&nbsp;&nbsp;</div></div>";
            }
            return $data;
        });

        $datatables->edit('f_mkt_condition', function ($data) {
                $f_mkt_condition     = $data['f_mkt_condition'];
                if ($f_mkt_condition == 't') {
                    $warna = 'success';
                    $label = 'Ada';
                } else {
                    $warna = 'red';
                    $label = 'Tidak ada';
                }
                $data   = "<span class=\"label label-$warna\">$label</span>";
                return $data;
            }
        );

        $datatables->hide('id_mkt_jenis');
        $datatables->hide('id_mkt_item_type');
        
        return $datatables->generate();
    }

    public function get_data_by($id)
    {
        $sql = <<<SQL
            with cte as (
                select 
                    a.id_mkt_jenis, 
                    a.id, 
                    a.id_mkt_item_type, 
                    a.f_mkt_condition, 
                    a.n_mkt_condition, 
                    a.e_mkt_operator, 
                    concat(b.i_mkt_jenis, coalesce(' - '||b.e_mkt_name, '')) as e_mkt_name, 
                    case 
                        when a.id_mkt_jenis = 1 then concat(e.i_mkt_type, ' - ', e.e_mkt_name)
                        when a.id_mkt_jenis = 2 then concat(d.i_mkt_type, ' - ', d.e_mkt_name)
                        else concat(c.i_mkt_type, ' - ', c.e_mkt_name)
                    end as e_mkt_type_name,
                    json_agg(json_build_object('n_urut', al.n_urut, 'e_level_name', concat(l.e_level_name, coalesce(' - '||dep.e_departement_name, ''))) order by al.n_urut) as level_urut
                FROM produksi.tr_menu_approve_mkt_tool a
                INNER JOIN produksi.tr_marketing_tools_jenis b ON (b.id = a.id_mkt_jenis)
                INNER JOIN public.tr_menu_approve al ON (al.n_urut = ANY(a.n_urut) and al.i_menu = '21105')
                INNER JOIN public.tr_level l ON (l.i_level = al.i_level)
                left join public.tr_departement dep ON (dep.i_departement = al.i_departement)
                LEFT JOIN produksi.tr_marketing_tools_type c ON (c.id = a.id_mkt_item_type)
                LEFT JOIN produksi.tr_marketing_tools_promo_type d ON (d.id = a.id_mkt_item_type)
                LEFT JOIN produksi.tr_marketing_tools_loyal_type e ON (e.id = a.id_mkt_item_type)
                where a.id_mkt_jenis = '$id'
                group by 1,2,3,4,5,6,7,8
            )
            SELECT a.id_mkt_jenis, json_agg(json_build_object('id', a.id, 'id_mkt_jenis', a.id_mkt_jenis, 'id_mkt_item_type', a.id_mkt_item_type, 'f_mkt_condition', a.f_mkt_condition, 'n_mkt_condition', a.n_mkt_condition, 'e_mkt_operator', a.e_mkt_operator, 'e_mkt_jenis_name', a.e_mkt_name, 'e_mkt_type_name', a.e_mkt_type_name, 'level_urut', a.level_urut)) as menu_approve_detail
            from cte a
            group by 1
        SQL;

        return $this->db->query($sql);
    }
}

/* End of file Mmaster.php */