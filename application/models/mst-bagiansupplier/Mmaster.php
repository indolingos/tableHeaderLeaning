<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    protected $table = 'tr_bagian_supplier';

	function data($i_menu, $folder){
		$datatables = new Datatables(new CodeigniterAdapter);
        $id_company  = $this->session->userdata('id_company');

        $sql = <<<SQL
        WITH CTE AS (
            SELECT 0 AS no, a.id, b.i_bagian, b.e_bagian_name, c.name, d.e_supplier_name, 
            string_agg(DISTINCT e.e_type_makloon_name, ',') e_type_makloon_name  
            FROM tr_bagian_supplier a
            INNER JOIN tr_bagian b ON b.id = a.id_bagian
            INNER JOIN public.company c ON c.id = b.id_company 
            INNER JOIN tr_supplier d ON d.id = a.id_supplier
            LEFT JOIN tr_type_makloon e ON e.id = any(b.id_type_makloon)
            WHERE a.id_company = $id_company --AND b.id_type_makloon IS NOT NULL 
            GROUP BY 1,2,3,4,5,6
            ORDER BY c.name ASC, b.i_bagian ASC
        )
        SELECT "no",  "name", id, e_bagian_name, i_bagian, REPLACE(e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name, e_supplier_name
        FROM CTE a
        SQL;

		$datatables->query($sql, fALSE);

        $datatables->add('action', function ($data) use ($i_menu, $folder) {
            $id = $data['id'];

            $action   = '';
            if(check_role($i_menu, 2)){
                $action .= "<a href=\"#\" style='margin-right: 4px;' title='Detail' onclick='show(\"$folder/cform/view/$id\",\"#main\"); return false;'><i class='ti-eye'></i></a>";
            }
            if(check_role($i_menu, 3)){
                $action .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
			return $action;
        });

        $datatables->hide('id');

        return $datatables->generate();
	}

    public function status($id){
        $this->db->select('f_status');
        $this->db->from('tr_bagian');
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
        $this->db->update('tr_bagian', $data);
    }

    public function insert($id_company, $id_bagian, $id_supplier){

        $data = array(
            'id_bagian' => $id_bagian,
            'id_supplier' => $id_supplier,
            'id_company' => $id_company,
        );
        $this->db->insert($this->table, $data);
    }   

    public function update($id, $id_company, $id_bagian, $id_supplier){
        $data = array(
            'id_bagian' => $id_bagian,
            'id_supplier' => $id_supplier,
            'id_company' => $id_company,
        );
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    public function get_list_company($id_company, $q='')
    {
        $sql = "SELECT * FROM public.company WHERE f_status='t' AND id <> $id_company AND length(short) > 1 AND (short ILIKE '%$q%' OR name ILIKE '%$q%') ORDER BY name ASC";
        return $this->db->query($sql);
    }

    public function get_list_bagian($id_company=null, $q='')
    {       
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    a.id,
                    aa.name AS e_company_name,
                    aa.short,
                    a.i_bagian,
                    a.e_bagian_name,
                    string_agg(DISTINCT c.e_type_makloon_name, ',') e_type_makloon_name
                FROM tr_bagian a
                INNER JOIN public.company aa ON aa.id = a.id_company
                LEFT JOIN tr_bagian_supplier b ON b.id_bagian = a.id
                LEFT JOIN tr_type_makloon c ON c.id = ANY (a.id_type_makloon)
                WHERE a.f_status = 't'
                    AND (a.id_type_makloon IS NOT NULL OR a.id_kategori_jahit = '2' OR a.i_type = '36')
                    AND (a.e_bagian_name ILIKE '%$q%' OR a.i_bagian ILIKE '%$q%' OR e_type_makloon_name ILIKE '%$q%' OR aa.short ILIKE '%$q%')
                GROUP BY 1,2,3,4,5		
                ORDER BY a.e_bagian_name ASC
            )
            SELECT id, e_company_name, i_bagian, e_bagian_name, REPLACE(e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name
            FROM CTE a
        SQL;
        
        return $this->db->query($sql);
    }

    public function get_list_supplier($id_company, $id_bagian, $q='')
    {
        $sql = <<<SQL
            SELECT a.id, a.i_supplier, a.e_supplier_name, COALESCE (b.id, 0) AS f_supplier
            FROM tr_supplier a
            LEFT JOIN tr_bagian_supplier b ON b.id_supplier = a.id AND b.id_bagian = $id_bagian
            WHERE a.id_company = $id_company
                AND (a.i_supplier ILIKE '%$q%' OR a.e_supplier_name ILIKE '%$q%')
        SQL;
        return $this->db->query($sql);
    }

    public function get_data($id)
    {
        $sql = <<<SQL
            WITH CTE AS (
                SELECT a.id, a.id_bagian, a.id_supplier, b.i_bagian, b.e_bagian_name, c.id AS id_company_tujuan, c.name, d.i_supplier, d.e_supplier_name,
                    string_agg (DISTINCT e.e_type_makloon_name, ',') e_type_makloon_name
                FROM tr_bagian_supplier a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian
                INNER JOIN public.company c ON c.id = b.id_company
                INNER JOIN tr_supplier d ON d.id = a.id_supplier
                LEFT JOIN tr_type_makloon e ON e.id = ANY(b.id_type_makloon) 
                WHERE a.id = $id
                GROUP BY 1,2,3,4,5,6,7,8,9
            )
            SELECT a.id, a.id_bagian, a.id_supplier, a.i_bagian, a.e_bagian_name, a.id_company_tujuan, a.name, a.i_supplier, a.e_supplier_name, REPLACE(a.e_type_makloon_name, 'MAKLOON', '') e_type_makloon_name
            FROM CTE a
        SQL;

        return $this->db->query($sql);
    }

}

/* End of file Mmaster.php */
