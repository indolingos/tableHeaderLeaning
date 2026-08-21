<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    protected $table = 'tm_group_bayar';

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
                SELECT 0 AS no,
                    a.id,
                    a.i_kode_group_bayar,
                    a.e_kode_group_bayar_name,
                    a.f_status,
                    '$i_menu' AS i_menu,
                    '$folder' AS folder 
                FROM $this->table a
                WHERE a.id_company = '$id_company'
                ORDER BY a.f_status desc
        SQL;
        $datatables->query($sql, false);

        $datatables->edit(
            'f_status',
            function ($data) {
                $id         = trim($data['id']);
                $folder     = $data['folder'];
                $id_menu    = $data['i_menu'];
                $status     = $data['f_status'];
                if ($status == 'Aktif') {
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
            $id             = trim($data['id']);
            $i_menu         = $data['i_menu'];
            $folder         = $data['folder'];            
            $data           = '';
            
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='fa-lg ti-eye text-success mr-2'></i></a>";
            }

            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
            }

            // if (check_role($i_menu, 5)) {
            //     $data .= "<a href=\"#\" title='Print SPB' onclick='cetak(\"$id\"); return false;'><i class='ti-printer text-warning fa-lg ml-2'></i></a>";
            // }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id');
        $datatables->hide('f_status');

        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_customer');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status == 't') {
                $stat = 'f';
            } else {
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat
        );
        $this->db->where('id', $id);
        $this->db->update('tr_customer', $data);
    }

    public function statuschange($id, $i_status)
    {
        if ($i_status == '1') {
            $data = array(
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
            $this->db->where('id', $id);
            $this->db->update('tr_customer', $data);
        } else {
            $data = array(
                'f_customer_new' => 'f'
            );
            $this->db->where('id', $id);
            $this->db->update('tr_customer', $data);
        }
    }

    public function cek_data($icustomer)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT
                                    a.*,
                                    b.e_type_industry_name,
                                    c.e_level_name,
                                    f.e_supplier_group_name,
                                    a.i_level,
                                    g.e_bank_name
                                FROM
                                    tr_customer a
                                    LEFT JOIN tr_type_industry b 
                                    ON (a.i_type_industry = b.i_type_industry and a.id_company = b.id_company)
                                    LEFT JOIN tr_level_perusahaan c
                                    ON (a.i_level = c.i_level and a.id_company = c.id_company)
                                    LEFT JOIN tr_supplier_group f
                                    ON (a.i_supplier_group = f.i_supplier_group and a.id_company = f.id_company)
                                    LEFT JOIN tr_bank g
                                    ON (a.i_bank = g.i_bank)
                                WHERE 
                                    a.i_customer = '$icustomer'
                                AND 
                                    a.id_company = '$idcompany'
                                ", FALSE);
    }

    public function bank()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT i_bank, e_bank_name FROM tr_bank WHERE f_status = 't' ORDER BY e_bank_name", FALSE)->result();
    }

    public function area()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT DISTINCT id as id_area, i_area, e_area FROM tr_area WHERE '$idcompany' = ANY(id_company) ORDER BY e_area", FALSE)->result();
    }

    public function get_group()
    {
        $idcompany  = $this->session->userdata('id_company');
        /* return $this->db->query("SELECT * FROM tr_supplier_group WHERE id_company = '$idcompany' AND e_supplier_group_name IN (SELECT e_supplier_group_name FROM tr_supplier_group WHERE e_supplier_group_name ilike '%Customer%' or e_supplier_group_name ilike '%Toko%' or e_supplier_group_name ilike '%Distributor%')", FALSE)->result(); */
        return $this->db->query("SELECT * FROM tr_supplier_group WHERE id_company = '$idcompany' AND f_status = TRUE AND f_status_cari = TRUE", FALSE)->result();
    }

    public function get_type_industry()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_type_industry');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function get_level_company()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_level_perusahaan');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function getpusat($isuppliergroup, $ilevelcompany)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT 
                                    i_customer as i_kepala_pusat, 
                                    e_customer_name as e_pusat, 
                                    i_level as level
                                FROM 
                                    tr_customer 
                                WHERE 
                                    f_status = 't'
                                    AND i_supplier_group = '$isuppliergroup'
                                    AND i_level = 'PLV00'
                                    AND id_company = '$idcompany'
                                ", FALSE);
    }

    public function getcity($iarea)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT 
                                    id,
                                    i_city,
                                    e_city_name
                                FROM 
                                    tr_city 
                                WHERE 
                                    f_status = 't'
                                AND     
                                    id_area = '$iarea'
                                ORDER BY 
                                    e_city_name
                                ", FALSE);
    }

    public function harga()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                    SELECT
                                       id,
                                       i_harga,
                                       e_harga 
                                    FROM
                                       tr_harga_kode 
                                    WHERE
                                       id_company = '$idcompany' AND f_status = 't'
                                    ORDER BY
                                       e_harga

                                ", FALSE)->result();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tr_customer');
        return $this->db->get()->row()->id + 1;
    }

    public function insert($id_company, $i_kode_group_bayar, $e_kode_group_bayar_name)
    {
        $data = array(
            'id_company' => $id_company,
            'i_kode_group_bayar' => $i_kode_group_bayar,
            'e_kode_group_bayar_name' => $e_kode_group_bayar_name
        );
        $this->db->insert($this->table, $data);
    }

    public function insert_validate($id_company, $i_kode_group_bayar, $e_kode_group_bayar_name)
    {   
        // validasi kode
        $sql = <<<SQL
                SELECT * FROM $this->table WHERE id_company = $id_company AND i_kode_group_bayar = '$i_kode_group_bayar'
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return false;
        }

        // validasi nama
        $sql = <<<SQL
                SELECT * FROM $this->table WHERE id_company = $id_company AND e_kode_group_bayar_name = '$e_kode_group_bayar_name'
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return false;
        }

        return true;
    }

    public function update_validate($id, $id_company, $i_kode_group_bayar, $e_kode_group_bayar_name)
    {   
        // validasi kode
        $sql = <<<SQL
                SELECT * FROM $this->table WHERE id_company = $id_company AND i_kode_group_bayar = '$i_kode_group_bayar' AND id <> $id
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return false;
        }

        // validasi nama
        $sql = <<<SQL
                SELECT * FROM $this->table WHERE id_company = $id_company AND e_kode_group_bayar_name = '$e_kode_group_bayar_name' AND id <> $id
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return false;
        }

        return true;
    }

    public function get_data($id)
    {
        $sql = <<<SQL
            SELECT * FROM $this->table WHERE id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function update($id, $id_company, $i_kode_group_bayar, $e_kode_group_bayar_name)
    {
        $data = array(
            'id_company' => $id_company,
            'i_kode_group_bayar' => $i_kode_group_bayar,
            'e_kode_group_bayar_name' => $e_kode_group_bayar_name
        );
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

}
/* End of file Mmaster.php */