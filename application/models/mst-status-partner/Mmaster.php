<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    protected $table_header = 'tr_customer_status';

    
	function data()
    {
		$datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT id, i_customer_status, e_customer_status_name, f_status FROM $this->table_header ORDER BY 1 DESC
        SQL;

		$datatables->query($sql, fALSE);
        $i_menu = $this->i_menu;
        $folder = $this->global['folder'];
        $datatables->edit('f_status', function ($data) use($i_menu, $folder) {            
                $warna = 'danger';
                $text = 'Tidak Aktif';
                if ($data['f_status']=='t') {
                    $warna = 'success';
                    $text = 'Aktif';
                }
                
                $action = "<span class=\"label label-$warna\">$text</span>";
                if(check_role($i_menu, 3)){
                    $action = "<a title='Update Status' return false;'><span class=\"label label-$warna\">$text</span></a>";
                    $action = <<<HTML
                        <a href="javascript:void(0)" title="Update Status" onclick="status({$data['id']}, '{$folder}'); return false;"><span class="label label-{$warna}">$text</span></a>
                    HTML;                    
                }
                return $action;
            }
        );

        $datatables->add('action', function ($data) use($i_menu, $folder) {
            $action = '';
            /* if(check_role($i_menu, 2)){
                $action .= "<a href=\"javascript:void(0)\" title='Detail' onclick='show(\"$folder/cform/view/{$data['id']}\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            } */
            if(check_role($i_menu, 3)){
                $action .= "<a href=\"javascript:void(0)\" title='Edit' onclick='show(\"$folder/cform/edit/{$data['id']}\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x'></i></a>";
            }
			return $action;
        });
        

        return $datatables->generate();
	}

    public function toggle_status($id){
        $sql = <<<SQL
            UPDATE $this->table_header SET f_status = NOT f_status WHERE id = $id
        SQL;
        
        return $this->db->query($sql);
    }

    public function get_header($id){
        $sql = <<<SQL
            SELECT * FROM $this->table_header WHERE id = $id
        SQL;
        
        return $this->db->query($sql);
    }

    public function insert($i_customer_status, $e_customer_status_name){
        $data = array(            
            'id_company' => $this->id_company,
            'i_customer_status' => $i_customer_status,
            'e_customer_status_name' => $e_customer_status_name,
        );
        $this->db->insert($this->table_header, $data);
    }

    public function update($id, $i_customer_status, $e_customer_status_name){
        $data = array(            
            'i_customer_status' => $i_customer_status,
            'e_customer_status_name' => $e_customer_status_name,
        );
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }  

    public function is_data_exists($column_name, $value, $except_id=null)
    {
        $where_and = '';
        if ($except_id != null) {
            $where_and .= " AND id <> $except_id";
        }

        $sql = <<<SQL
            SELECT id FROM $this->table_header WHERE $column_name = '$value' $where_and
        SQL;
        
        $query = $this->db->query($sql);

        return $query->num_rows() >= 1 ? true : false;
    }
}

/* End of file Mmaster.php */