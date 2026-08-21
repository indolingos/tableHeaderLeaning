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
            SELECT a.id, a.e_customer_sps_het_name, b.e_brand_name,
            c.e_nama_kelompok, d.e_type_name, e.e_style_name,
            TO_CHAR(a.v_customer_sps_het, 'FM9,999,999,999') AS v_customer_sps_het,
            TO_CHAR(COALESCE(a.d_customer_sps_het_update, a.d_customer_sps_het_entry), 'DD-MM-YYYY HH24:MI') AS waktu,
            a.f_customer_sps_het_status,
            '$i_menu' as i_menu, 
            '$folder' as folder
            FROM tr_customer_sps_het a
            LEFT JOIN tr_brand b ON a.id_brand = b.id 
            LEFT JOIN tr_kelompok_barang c ON a.id_kelompok = c.id 
            LEFT JOIN tr_item_type d ON a.id_item_type = d.id 
            LEFT JOIN tr_style e ON a.id_style = e.id
            WHERE a.id_company = $idcompany
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_customer_sps_het_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_customer_sps_het_status'];
            
            if ($f_status == 't') {
                $status = 'Aktif';
                $warna = 'success';
            } else {
                $warna = 'danger';
                $status = 'Non Aktif';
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

            $data = "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');

        return $datatables->generate();
    }

    public function insert($data)
    {
        $idcompany  = $this->session->userdata('id_company');
        $username  = $this->session->userdata('username');

        foreach($data as $item) {

            $id = $item[0];
            $e_customer_sps_het_name = $item[1];
            $brand = explode(' - ', $item[2]);
            $kategori = explode(' - ', $item[3]);
            $sub = explode(' - ', $item[4]);
            $series = explode(' - ', $item[5]);
            $new_price = $item[6];
            $old_price = $item[7];

            $id_brand = $brand[0];
            $id_kategori = $kategori[0];
            $id_sub_kategori = $sub[0];
            $id_series = $series[0];

            if ($id) {
                $update = array(
                    'e_customer_sps_het_name' => $e_customer_sps_het_name,
                    'id_brand' => $id_brand,
                    'id_kelompok' => $id_kategori,
                    'id_item_type' => $id_sub_kategori,
                    'id_style' => $id_series,
                    'v_customer_sps_het' => $new_price,
                    'd_customer_sps_het_update' => date('Y-m-d H:i:s')
                );
                $this->db->where('id', $id);
                $this->db->update('tr_customer_sps_het', $update);

                if ($old_price != $new_price) {
                    $insert_item = array(
                        'id_customer_sps_het' => $id,
                        'username' => $username,
                        'v_customer_sps_het' => $old_price,
                        'd_customer_sps_het_end' => date('Y-m-d H:i:s'),
                        'id_company' => $idcompany
                    );
                    $this->db->insert('th_customer_sps_het', $insert_item);
                }
                
            } else {
                $insert = array(
                    'e_customer_sps_het_name' => $e_customer_sps_het_name,
                    'id_brand' => $id_brand,
                    'id_kelompok' => $id_kategori,
                    'id_item_type' => $id_sub_kategori,
                    'id_style' => $id_series,
                    'v_customer_sps_het' => $new_price,
                    'id_company' => $idcompany
                );
                $this->db->insert('tr_customer_sps_het', $insert);
            }
        }
    }

    public function getDataHET($id_company)
    {
        $sql = "SELECT a.id, a.e_customer_sps_het_name, a.v_customer_sps_het,
                CASE 
                    WHEN a.id_brand IS NOT NULL THEN CONCAT(b.id, ' - ', b.e_brand_name)
                    ELSE NULL
                END AS brand,
                CASE 
                    WHEN a.id_kelompok IS NOT NULL THEN CONCAT(c.id, ' - ', c.e_nama_kelompok)
                    ELSE NULL
                END AS kategori,
                CASE 
                    WHEN a.id_item_type IS NOT NULL THEN CONCAT(d.id, ' - ', d.e_type_name, ' - ', c.id)
                    ELSE NULL
                END AS sub,
                CASE 
                    WHEN a.id_style IS NOT NULL THEN CONCAT(e.id, ' - ', e.e_style_name, ' - ', e.id_brand)
                    ELSE NULL
                END AS series
                FROM tr_customer_sps_het a
                LEFT JOIN tr_brand b ON a.id_brand = b.id 
                LEFT JOIN tr_kelompok_barang c ON a.id_kelompok = c.id 
                LEFT JOIN tr_item_type d ON a.id_item_type = d.id 
                LEFT JOIN tr_style e ON a.id_style = e.id
                WHERE a.id_company = $id_company
                ORDER BY 2 ASC";

        return $this->db->query($sql);
    }

    public function getBrand($id_company)
    {
        $sql = "SELECT CONCAT(id, ' - ', e_brand_name) AS brand FROM tr_brand a WHERE f_status = TRUE AND id_company = '$id_company'";

        return $this->db->query($sql);
    }

    public function getKategori($id_company)
    {
        $sql = "SELECT CONCAT(id, ' - ', e_nama_kelompok) AS kategori FROM tr_kelompok_barang WHERE f_status = TRUE AND id_company = '$id_company'";

        return $this->db->query($sql);
    }

    public function getSub($id_company)
    {
        $sql = "SELECT CONCAT(a.id, ' - ' , a.e_type_name, ' - ', b.id) AS sub
        FROM tr_item_type a
        INNER JOIN tr_kelompok_barang b on a.i_kode_kelompok = b.i_kode_kelompok AND a.id_company = b.id_company
        WHERE a.f_status = TRUE AND a.id_company = '$id_company'";

        return $this->db->query($sql);
    }

    public function getSeries($id_company)
    {
        $sql = "SELECT CONCAT(id, ' - ', e_style_name, ' - ', id_brand) AS series FROM tr_style WHERE f_status = TRUE AND id_company = '$id_company'";

        return $this->db->query($sql);
    }

    public function getView($id)
    {
        $sql = "SELECT a.id, a.e_customer_sps_het_name, b.e_brand_name,
        c.e_nama_kelompok, d.e_type_name, e.e_style_name, a.v_customer_sps_het,
        CASE 
            WHEN COUNT(f.*) = 0 THEN NULL
            ELSE json_agg(
                json_build_object(
                    'user', concat(g.username, ' (', g.e_name, ')'),
                    'harga_sebelumnya', f.v_customer_sps_het,
                    'waktu', TO_CHAR(f.d_customer_sps_het_end, 'DD-MM-YYYY HH24:MI')
                ) 
                ORDER BY f.d_customer_sps_het_end DESC
            )
        END AS detail
        FROM tr_customer_sps_het a
        LEFT JOIN tr_brand b ON a.id_brand = b.id 
        LEFT JOIN tr_kelompok_barang c ON a.id_kelompok = c.id 
        LEFT JOIN tr_item_type d ON a.id_item_type = d.id 
        LEFT JOIN tr_style e ON a.id_style = e.id
        LEFT JOIN th_customer_sps_het f ON a.id = f.id_customer_sps_het 
        LEFT JOIN tm_user g ON f.username = g.username AND f.id_company = g.id_company  
        WHERE a.id = $id
        GROUP BY 1,2,3,4,5,6";

        return $this->db->query($sql);
    }

}