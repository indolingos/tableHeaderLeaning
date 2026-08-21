<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	function data($i_menu, $folder){
		$datatables = new Datatables(new CodeigniterAdapter);
		$datatables->query("
            SELECT
                0 AS no,
                id,
                short, 
                name, 
                CASE 
                    WHEN f_status = TRUE 
                    THEN 'Aktif' 
                    ELSE 'Tidak Aktif' 
                END AS status, 
                $i_menu AS i_menu, 
                '$folder' AS folder 
            FROM public.company
            WHERE id = $this->id_company",
            FALSE);
        $datatables->edit('status',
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
                $data      = '';
                /* if(check_role($id_menu, 3)){
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                }else{ */
                    $data   .= "<span class=\"label label-$warna\">$status</span>";
                /* } */
                return $data;
            }
        );

		$datatables->add('action', function ($data) {
            $icompany  = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data   = '';
            if(check_role($i_menu, 3)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$icompany/\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
			return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');

        return $datatables->generate();
	}

    public function status($id){
        $this->db->select('f_status');
        $this->db->from('public.company');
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
        $this->db->update('public.company', $data);
    }

	public function cek_data($id){
        $this->db->select('*');
        $this->db->from('public.company');
        $this->db->where('id', $id);

        return $this->db->get();
    }
    
    public function runningid(){
        $this->db->select('max(id) as id');
        $this->db->from('public.company');
        return $this->db->get()->row()->id + 1;
    }

    public function get_user(){
        $this->db->select('*');
        $this->db->from('tm_user');
        return $this->db->get();
    }

    public function get_jenis_pph(){
        $this->db->select('*');
        $this->db->from('produksi.tr_jenis_pph');
        return $this->db->get();
    }

    public function insert($id, $short, $ecompany, $ecompanyaddress, $ntarif, $idjenispph){
        $data = array(
            'id'       => $id,
            'short'  => $short,                  
            'name'  => $ecompany,                  
            'e_company_address'  => $ecompanyaddress,     
            'n_tarif'  => $ntarif,                  
            'id_jenis_pph'  => $idjenispph,                  
        );

        $this->db->insert('public.company', $data);
    }

    public function update($id, $short, $ecompany, $ecompanyaddress, $ntarif, $idjenispph){
        $data = array(
            'id'       => $id,
            'short'  => $short,                  
            'name'  => $ecompany,
            'e_company_address'  => $ecompanyaddress,                  
            'n_tarif'  => $ntarif,                  
            'id_jenis_pph'  => $idjenispph,                  
        );

        $this->db->where('id', $id);
        $this->db->update('public.company', $data);
    }

    public function get_company($id=null)
    {
        $this->db->select('*');
        $this->db->from('public.company');

        if ($id != null) {
            $this->db->where('id', $id);
        }

        return $this->db->get();
    }

    public function update_company($icompany, $ecompanyaddress, $ntarif, $id_jenis_pph, $e_jenis_company,
            $f_jasa, $f_plus_ppn, $f_stock_gudang_jadi, $f_hitungan_jahit, $f_rfid, $f_plus_meterai,
            $v_meterai_limit, $v_meterai
    )
    {
        $data = array(
            'e_company_address'  => $ecompanyaddress,                  
            'n_tarif'  => $ntarif,                  
            'id_jenis_pph'  => $id_jenis_pph,
            'e_jenis_company'  => $e_jenis_company,
            'f_jasa'  => $f_jasa,
            'f_plus_ppn'  => $f_plus_ppn,
            'f_stock_gudang_jadi'  => $f_stock_gudang_jadi,
            'f_hitungan_jahit'  => $f_hitungan_jahit,
            'f_rfid'  => $f_rfid,
            'f_plus_meterai'  => $f_plus_meterai,
            'v_meterai_limit'  => $v_meterai_limit,
            'v_meterai'  => $v_meterai
        );

        $this->db->where('id', $icompany);
        $this->db->update('public.company', $data);
    }

    public function update_e_path_stempel($id, $data_update)
    {
        if (empty($data_update)) {
            return;
        }
        $e_path_stempel = @$data_update['e_path_stempel'];

        $data = array(
              'e_path_stempel' => $e_path_stempel,
        );
        $this->db->where('id', $id);
        $this->db->update('public.company', $data);
    }

    public function update_e_path_kop_surat($id, $data_update)
    {
        if (empty($data_update)) {
            return;
        }
        $e_path_kop_surat = @$data_update['e_path_kop_surat'];

        $data = array(
              'e_path_kop_surat' => $e_path_kop_surat,
        );
        $this->db->where('id', $id);
        $this->db->update('public.company', $data);
    }

    public function get_list_key_constant()
    {
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT ON (constant) constant, alias 
                FROM public.constant
                ORDER BY 1, 2 ASC NULLS LAST 
            )
            SELECT a.*, b.detail_constant 
            FROM CTE a
            LEFT JOIN constant b ON b.constant = a.constant AND b.id_company = $this->id_company
            ORDER BY 1 ASC
        SQL;
        
        return $this->db->query($sql);
    }

    public function update_constant($items)
    {
        if (empty($items)) {
            return;
        }

        $sql_update = '';
        foreach ($items as $key => $value) {
            $value = str_replace("'", "", $value);
            $sql_update .= <<<SQL
                INSERT INTO public.constant (constant, detail_constant, id_company)
                VALUES ('$key', '$value', $this->id_company)
                ON CONFLICT (constant, id_company) DO UPDATE SET detail_constant = EXCLUDED.detail_constant;
            SQL . PHP_EOL;            
        }

        if ($sql_update != '') {
            $this->db->query($sql_update);
        }
    }

}
/* End of file Mmaster.php */