<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');
        
        $sql = "
            SELECT id, i_price , e_price_name, round(n_margin,2) as n_margin, f_status, 
            CASE
                WHEN f_status = TRUE THEN 'Aktif'
                ELSE 'Non Aktif'
            END AS status,
            to_char(d_entry , 'yyyy-mm-dd HH24:MI') as d_entry, to_char(d_update , 'yyyy-mm-dd HH24:MI') as d_update,
            '$i_menu' as i_menu, 
            '$folder' as folder
            FROM tr_price_group_konsinyasi 
            where id_company = '$idcompany'
            ORDER BY i_price asc
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_status'];
            $status     = $data['status'];
            $i_price     = $data['i_price'];
            
            if ($f_status == 't') {
                $warna = 'success';
                $text_confirm = "Ingin Menonaktifkan Kode Harga <b>$i_price</b>";
            } else {
                $warna = 'danger';
                $text_confirm = "Ingin Mengaktifkan Kode Harga <b>$i_price</b>";
            }

            $data    = '';
            if (check_role($id_menu, 3)) {
                $data   .= "<a href=\"#\" title='Update Status' onclick='statusAlert(\"$id\",\"$text_confirm\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
            } else {
                $data   .= "<span class=\"label label-$warna\">$status</span>";
            }
            return $data;
        });

        $datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            
            $data   = '';
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
            }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('status');

        return $datatables->generate();
    }

    public function getData($id)
    {
        return $this->db->query("
            SELECT a.* FROM tr_price_group_konsinyasi a
            where a.id = '$id'
        ", FALSE);
    }

    public function cek_price($i_price, $id = null)
    {
        $idcompany  = $this->session->userdata('id_company');
        
        $and = "";
        if ($id) {
            $and = " and id <> $id";
        }

        $sql = "SELECT * FROM tr_price_group_konsinyasi where upper(i_price) = '$i_price' and id_company = $idcompany $and";
        
        return $this->db->query($sql)->num_rows();
    }

    public function insert($i_price, $e_price_name, $n_margin)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_company' => $idcompany,
            'i_price' => $i_price,
            'e_price_name' => $e_price_name,
            'n_margin' => $n_margin
        );
        $this->db->insert('tr_price_group_konsinyasi', $data);
    }

    public function update($id, $i_price, $e_price_name, $n_margin)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'i_price' => $i_price,
            'e_price_name' => $e_price_name,
            'n_margin' => $n_margin,
            'd_update'   => date('Y-m-d H:i:s')
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tr_price_group_konsinyasi', $data);
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_price_group_konsinyasi');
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
            'f_status' => $stat,
            'd_update'   => date('Y-m-d H:i:s') 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_price_group_konsinyasi', $data);
    }

}