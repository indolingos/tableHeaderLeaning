<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');
        
        $sql = "SELECT id, i_customer_sps_id, e_customer_sps_name, e_customer_sps_owner, e_customer_sps_address, f_customer_sps_status,
                CASE
                    WHEN f_customer_sps_status = TRUE THEN 'Aktif'
                    ELSE 'Non Aktif'
                END AS status,
                '$i_menu' as i_menu, 
                '$folder' as folder
                FROM tr_customer_sps";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_customer_sps_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_customer_sps_status'];
            $status     = $data['status'];
            
            if ($f_status == 't') {
                $warna = 'success';
            } else {
                $warna = 'danger';
            }

            $data    = '';
            if (check_role($id_menu, 3)) {
                $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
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

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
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
            SELECT a.* FROM tr_customer_sps a
            where a.id = '$id'
        ", FALSE);
    }

    public function update($id, $e_customer_sps_latitude, $e_customer_sps_longitude, $i_customer_sps_id, $e_customer_sps_name, $e_customer_sps_owner, $e_customer_type, $e_customer_sps_email, $e_customer_sps_whatsapp, $e_customer_sps_phone, $e_customer_sps_address)
    {
        $data = array(
            'i_customer_sps_id' => $i_customer_sps_id,
            'e_customer_sps_name' => $e_customer_sps_name,
            'e_customer_sps_owner' => $e_customer_sps_owner,
            'e_customer_type' => $e_customer_type,
            'e_customer_sps_email' => $e_customer_sps_email,
            'e_customer_sps_whatsapp' => $e_customer_sps_whatsapp,
            'e_customer_sps_phone' => $e_customer_sps_phone,
            'e_customer_sps_address' => $e_customer_sps_address,
            'e_customer_sps_latitude' => $e_customer_sps_latitude,
            'e_customer_sps_longitude' => $e_customer_sps_longitude,
        );
        $this->db->where('id', $id);
        $this->db->update('tr_customer_sps', $data);
    }

    public function status($id)
    {
        $this->db->select('f_customer_sps_status');
        $this->db->from('tr_customer_sps');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_customer_sps_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_customer_sps_status' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_customer_sps', $data);
    }

}