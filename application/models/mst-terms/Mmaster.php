<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');
        
        $sql = "select id, n_customer_sps_term_sort, e_customer_sps_term_name, f_customer_sps_term_status,
                    case
                        when f_customer_sps_term_status = true then 'Aktif'
                        else 'Non Aktif'
                    end as status,
                    '$i_menu' as i_menu, 
                    '$folder' as folder
                from tr_customer_sps_term
                where id_company = $idcompany";
            
		$datatables->query($sql, FALSE);

        $datatables->edit(
            'f_customer_sps_term_status',
            function ($data) {
                $id         = trim($data['id']);
                $folder     = $data['folder'];
                $id_menu    = $data['i_menu'];
                $f_status   = $data['f_customer_sps_term_status'];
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
            }
        );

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
            SELECT a.* FROM tr_customer_sps_term a
            where a.id = '$id'
        ", FALSE);
    }

    public function insert($snk, $norut)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'e_customer_sps_term_name' => $snk,
            'n_customer_sps_term_sort' => $norut,
            'id_company'               => $idcompany
        );
        $this->db->insert('tr_customer_sps_term', $data);
    }

    public function update($id, $norut, $snk)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'e_customer_sps_term_name' => $snk,
            'n_customer_sps_term_sort' => $norut
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tr_customer_sps_term', $data);
    }

    public function status($id)
    {
        $this->db->select('f_customer_sps_term_status');
        $this->db->from('tr_customer_sps_term');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_customer_sps_term_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_customer_sps_term_status' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_customer_sps_term', $data);
    }

}