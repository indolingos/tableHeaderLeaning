<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;

class Mmaster extends CI_Model
{
    function data($i_menu, $folder, $dfrom, $dto, $id_marketplace, $filter_sps)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND l1.perubahan BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $and_marketplace = '';
        if ($id_marketplace != 0 || $id_marketplace != '0') {
            $and_marketplace = " AND a.id_marketplace = $id_marketplace";
        }

        $and_sps = '';
        if ($filter_sps != '0') {
            $and_sps = "AND (CASE WHEN a.id_customer_sps_license IS NULL THEN '2' ELSE '1' END) = '$filter_sps'";
        }

        $sql = "
            SELECT a.id,
            CASE
                WHEN a.id_customer_sps_license IS NULL THEN 'Non SPS'
                ELSE c.i_customer_sps_id
            END AS customer_sps,
            CASE
                WHEN c.e_customer_sps_name IS NULL THEN '-'
                ELSE c.e_customer_sps_name
            END AS e_customer_sps_name,
            concat(d.e_marketplace_name, ' - ', a.e_marketplace_name) AS marketplace,
            a.e_etalase_name,
            COUNT(e.id_customer_sps_het) AS total_produk,
            COUNT(e.id_status_het) filter  (where e.f_status_het_warn is false) AS total_sudah_het,
            COUNT(e.id_status_het) filter  (where e.f_status_het_warn is true) AS total_belum_het,
            TO_CHAR(COALESCE(a.d_customer_sps_screening_update, a.d_customer_sps_screening_entry ), 'DD-MM-YYYY HH24:MI') AS perubahan,
            a.f_customer_sps_screening_status,
            '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto
            FROM tr_customer_sps_screening a
            LEFT JOIN tm_customer_sps_license b ON a.id_customer_sps_license = b.id 
            LEFT JOIN tr_customer_sps c ON b.id_customer_sps = c.id 
            LEFT JOIN tr_marketplace d ON a.id_marketplace = d.id 
            LEFT JOIN (
                SELECT distinct on (a.id_customer_sps_screening, a.id_customer_sps_het) a.id_customer_sps_screening, a.id_customer_sps_het, a.id_status_het, b.f_status_het_warn, a.d_entry, a.d_update
                FROM tr_customer_sps_screening_item a
                INNER JOIN tr_status_het b on a.id_status_het = b.id
                WHERE a.f_cancel = FALSE
                order by a.id_customer_sps_screening, a.id_customer_sps_het, a.d_entry desc
            ) e ON a.id = e.id_customer_sps_screening
            , LATERAL ( 
                SELECT COALESCE(a.d_customer_sps_screening_update, a.d_customer_sps_screening_entry )::date AS perubahan
            ) AS l1
            WHERE a.id IS NOT null
            AND a.id_company = $idcompany
            $and
            $and_marketplace
            $and_sps
            GROUP BY 1,2,3,4,5
            ORDER BY 9 DESC
        ";

        $datatables->query($sql, FALSE);

        $datatables->edit('f_customer_sps_screening_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_customer_sps_screening_status'];
            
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
        $datatables->hide('dfrom');
        $datatables->hide('dto');

        return $datatables->generate();
    }

    public function dataview($id, $dfrom, $dto)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));

        $sql = "SELECT a.id, c.e_name, TO_CHAR(a.d_entry, 'DD-MM-YYYY HH24:MI') AS d_entry,
        d.e_customer_sps_het_name,
        TO_CHAR(a.v_price_het, 'FM9,999,999,999') AS v_price_het,
        TO_CHAR(a.v_price_etalase, 'FM9,999,999,999') AS v_price_etalase,
        b.e_status_het_name, a.e_remark, a.e_path_bukti, z.e_path_read_server
        FROM tr_customer_sps_screening_item a
        LEFT JOIN tr_status_het b ON a.id_status_het = b.id 
        LEFT JOIN tm_user c ON a.username = c.username and c.id_company = $idcompany
        LEFT JOIN tr_customer_sps_het d ON a.id_customer_sps_het = d.id
        CROSS JOIN tr_link_apifile z
        WHERE a.id_customer_sps_screening = $id
        AND a.d_entry::date BETWEEN '$dfrom' AND '$dto'
        ORDER BY 3 DESC";

        $datatables->query($sql, FALSE);

        $datatables->edit('e_path_bukti', function ($data) {
            $e_path_bukti = $data['e_path_bukti'];
            $e_path_read_server = $data['e_path_read_server'];

            if ($e_path_bukti) {
                $data = "<a href='{$e_path_read_server}{$e_path_bukti}' target='_blank' title='Lihat Bukti File'><span><i class='ti-file ph-lg'></i> Preview</span></a>";
            } else {
                $data = "Tidak Ada Bukti";
            }

            return $data;
        });

        $datatables->hide('e_path_read_server');

        return $datatables->generate();
    }

    public function serverside_list_het()
    {
        $idcompany  = $this->session->userdata('id_company');

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "SELECT a.id, a.e_customer_sps_het_name, b.e_brand_name,
        c.e_nama_kelompok, d.e_type_name, e.e_style_name,
        TO_CHAR(a.v_customer_sps_het, 'FM9,999,999,999') AS v_customer_sps_het
        FROM tr_customer_sps_het a
        LEFT JOIN tr_brand b ON a.id_brand = b.id 
        LEFT JOIN tr_kelompok_barang c ON a.id_kelompok = c.id 
        LEFT JOIN tr_item_type d ON a.id_item_type = d.id 
        LEFT JOIN tr_style e ON a.id_style = e.id
        WHERE f_customer_sps_het_status = TRUE
        AND b.id_company = $idcompany";

        $datatables->query($sql);

        $datatables->edit('id', function ($data) {
            $id = $data['id'];
            $e_customer_sps_het_name = $data['e_customer_sps_het_name'];
            $v_customer_sps_het = $data['v_customer_sps_het'];

            $data = '
                    <div class="form-check text-center">
                        <label class="custom-control custom-control-inline">
                            <input type="checkbox" name="chk_' . $id . '" 
                            data-id='.$id.'
                            data-namahet="' . htmlspecialchars($e_customer_sps_het_name, ENT_QUOTES, 'UTF-8') . '"
                            data-hargahet='. $v_customer_sps_het.'
                            class="cekbok form-check-input single-checkbox">
                        </label>
                            <input name="id_' . $id . '" value="' . $id . '" type="hidden">
                            <input name="jml" value="1" type="hidden">
                    </div>
                    ';
    
            return $data;
        });
        
        return $datatables->generate();
    }

    public function getData($id)
    {
        $sql = "SELECT a.id, b.id as id_customer_sps_license, d.e_customer_sps_name,
                CONCAT(c.e_marketplace_name, ' - ', b.e_customer_sps_marketplace_name) AS text_customer_sps_license,
                a.id_marketplace, c.e_marketplace_name AS text_marketplace, a.e_marketplace_name, a.e_etalase_name,
                a.e_etalase_link, a.e_remark
                FROM tr_customer_sps_screening a
                LEFT JOIN tm_customer_sps_license b ON a.id_customer_sps_license = b.id 
                LEFT JOIN tr_marketplace c ON a.id_marketplace = c.id
                LEFT JOIN tr_customer_sps d ON b.id_customer_sps = d.id 
                WHERE a.id = $id";

        return $this->db->query($sql);
    }

    public function getDataItem($id)
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = "SELECT a.id as id_customer_sps_screening_item, a.id_customer_sps_het, d.e_customer_sps_het_name,
                c.e_name, TO_CHAR(a.d_entry, 'DD-MM-YYYY HH24:MI') AS d_entry, a.v_price_het,
                a.v_price_etalase, a.e_path_bukti, a.id_status_het, b.e_status_het_name, a.e_remark,
                a.e_path_bukti, a.username,  z.e_path_read_server
                FROM tr_customer_sps_screening_item a
                LEFT JOIN tr_status_het b ON a.id_status_het = b.id 
                LEFT JOIN tm_user c ON a.username = c.username and c.id_company = $idcompany
                LEFT JOIN tr_customer_sps_het d ON a.id_customer_sps_het = d.id
                CROSS JOIN tr_link_apifile z
                WHERE a.id_customer_sps_screening = $id
                AND a.f_cancel = false
                ORDER BY a.d_entry DESC
                LIMIT 30";

        return $this->db->query($sql);
    }

    public function get_customer_license($cari)
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = "SELECT a.i_customer_sps_id, a.e_customer_sps_name,
        json_agg(
            json_build_object(
                'id', b.id,
                'e_customer_sps_marketplace_name',  b.e_customer_sps_marketplace_name,
                'id_marketplace', c.id,
                'e_marketplace_name', c.e_marketplace_name
            ) 
            ORDER BY c.e_marketplace_name ASC
        ) AS marketplace
        FROM tr_customer_sps a
        INNER JOIN tm_customer_sps_license b ON b.id_customer_sps = a.id
        INNER JOIN tr_marketplace c ON b.id_marketplace = c.id
        WHERE b.id_company = $idcompany
        AND b.f_status = TRUE
        AND (a.i_customer_sps_id ILIKE '%$cari%' OR a.e_customer_sps_name ILIKE '%$cari%' OR b.e_customer_sps_marketplace_name ILIKE '%$cari%')
        GROUP BY 1,2";

        return $this->db->query($sql);
    }

    public function get_marketplace($cari)
    {
        $sql = "SELECT * FROM tr_marketplace WHERE f_marketplace_status = TRUE AND e_marketplace_name ILIKE '%$cari%'";

        return $this->db->query($sql);
    }

    public function get_status_het($cari)
    {
        $sql = "SELECT * FROM tr_status_het WHERE f_status_het_status = TRUE AND e_status_het_name ILIKE '%$cari%'";
        return $this->db->query($sql);
    }

    public function uploadDocument($key, $path_file)
    {
        $id_company = $this->session->userdata("id_company");

        $query = $this->db->query("select i_link, api_key, e_path_write from tr_link_apifile where f_status = true order by 1 desc limit 1")->row();
	
        $file_tmp = $_FILES["e_path_bukti"]["tmp_name"][$key];
        $file_original_name = $_FILES["e_path_bukti"]["name"][$key];
        $ext = pathinfo($file_original_name, PATHINFO_EXTENSION);
        
        $folder = 'SCREENING';
        $subfolder = date('Y');
        $subsubfolder = date('m');

        $milliseconds = round(microtime(true) * 1000);
	
        $filename_new = $id_company . '-SCREENINGHET-' . $milliseconds . '.' . $ext;
        $filename_path = $folder . '/' . $subfolder . '/' . $subsubfolder . '/' . $filename_new;

        $post_fields = [
            'api_key' => $query->api_key, 
            'folder' => $folder,
            'subfolder' => $subfolder,
            'subsubfolder' => $subsubfolder,
            'file' => new CURLFile($file_tmp, mime_content_type($file_tmp), $filename_new)
        ];

        if ($path_file) {
			$post_fields['remove_old_path'] = $path_file;
		}

        $url_server_b = $query->e_path_write;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url_server_b);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            $response = [
                'status' => true,
                'filename' => $filename_path
            ];
        } else {
            $response = [
                'status' => false,
                'filename' => null
            ];
        }

        return $response;
    }

    public function getDataExport($dfrom, $dto, $id_marketplace, $filter_sps)
    {
        $idcompany = $this->session->userdata("id_company");

        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));

        $and_marketplace = '';
        if ($id_marketplace != 0 || $id_marketplace != '0') {
            $and_marketplace = " AND a.id_marketplace = $id_marketplace";
        }

        $and_sps = '';
        if ($filter_sps != '0') {
            $and_sps = "AND (CASE WHEN a.id_customer_sps_license IS NULL THEN '2' ELSE '1' END) = '$filter_sps'";
        }

        $sql = "SELECT
        CASE
            WHEN a.id_customer_sps_license IS NULL THEN 'Non SPS'
            ELSE c.i_customer_sps_id
        END AS customer_sps,
        CASE
            WHEN c.e_customer_sps_name IS NULL THEN '-'
            ELSE c.e_customer_sps_name
        END AS e_customer_sps_name,
        d.id as id_marketplace, d.e_marketplace_name, a.e_marketplace_name AS nama_marketplace,
        a.e_etalase_name, a.e_etalase_link, a.e_remark,
        g.e_name,
        TO_CHAR(COALESCE(a.d_customer_sps_screening_update, a.d_customer_sps_screening_entry ), 'DD-MM-YYYY') AS perubahan,
        TO_CHAR(COALESCE(a.d_customer_sps_screening_update, a.d_customer_sps_screening_entry ), 'HH24:MI') AS jam_perubahan,
        f.e_customer_sps_het_name, e.v_price_het, e.v_price_etalase, h.e_status_het_name,
        e.e_remark AS e_remark_item,
        CASE
            WHEN (e.e_path_bukti = '' OR e.e_path_bukti IS NULL) THEN 'Tidak Ada Bukti'
            ELSE 'Terdapat Bukti'
        END AS bukti,
        i.e_sp_name, i.e_sp_note, i.d_customer_sps_sp,
        CASE 
            WHEN a.f_customer_sps_screening_status = TRUE THEN 'Aktif'
            ELSE 'Tidak Aktif'
        END AS status_screening
        FROM tr_customer_sps_screening a
        LEFT JOIN tm_customer_sps_license b ON a.id_customer_sps_license = b.id 
        LEFT JOIN tr_customer_sps c ON b.id_customer_sps = c.id
        LEFT JOIN tr_marketplace d ON a.id_marketplace = d.id
        LEFT JOIN tr_customer_sps_screening_item e ON a.id = e.id_customer_sps_screening
        LEFT JOIN tr_customer_sps_het f ON e.id_customer_sps_het = f.id
        LEFT JOIN tm_user g ON e.username = g.username and g.id_company = $idcompany
        LEFT JOIN tr_status_het h ON e.id_status_het = h.id
        LEFT JOIN (
            SELECT b.id_customer_sps, b.id_sp, c.e_sp_name, c.e_sp_note, b.d_customer_sps_sp, c.n_sp_urut, c.f_sp_status,
            ROW_NUMBER() OVER (PARTITION BY b.id_customer_sps ORDER BY c.n_sp_urut DESC) as rn
            FROM tr_customer_sps_sp b
            LEFT JOIN tr_sp c ON (b.id_sp = c.id AND b.d_customer_sps_sp_remove IS NULL AND b.f_customer_sps_sp_status = TRUE)
            WHERE c.f_sp_status = TRUE
        ) i ON i.id_customer_sps = c.id AND i.rn = 1
        , LATERAL ( 
            SELECT TO_CHAR(COALESCE(a.d_customer_sps_screening_update, a.d_customer_sps_screening_entry ), 'YYYY-MM-DD') AS perubahan
        ) AS l1
        WHERE a.id_company = $idcompany
        $and_marketplace
        $and_sps
        AND l1.perubahan BETWEEN '$dfrom' AND '$dto'";

        return $this->db->query($sql);
    }

    public function getDataExport2()
    {
        $idcompany = $this->session->userdata("id_company");

        $sql = "SELECT
                CASE
                    WHEN a.id_customer_sps_license IS NULL THEN 'Non SPS'
                    ELSE c.i_customer_sps_id
                END AS customer_sps,
                CASE
                    WHEN c.e_customer_sps_name IS NULL THEN '-'
                    ELSE c.e_customer_sps_name
                END AS e_customer_sps_name,
                a.id_marketplace, d.e_marketplace_name, a.e_marketplace_name AS nama_marketplace,
                a.e_etalase_name, a.e_remark, a.e_etalase_link,
                g.e_name,
                TO_CHAR(COALESCE(a.d_customer_sps_screening_update, a.d_customer_sps_screening_entry ), 'DD-MM-YYYY') AS perubahan,
                TO_CHAR(COALESCE(a.d_customer_sps_screening_update, a.d_customer_sps_screening_entry ), 'HH24:MI') AS jam_perubahan,
                f.e_customer_sps_het_name, e.v_price_het, e.v_price_etalase, h.e_status_het_name,
                e.e_remark AS e_remark_item,
                CASE
                    WHEN (e.e_path_bukti = '' OR e.e_path_bukti IS NULL) THEN 'Tidak Ada Bukti'
                    ELSE 'Terdapat Bukti'
                END AS bukti,
                i.e_sp_name, i.e_sp_note, i.d_customer_sps_sp,
                CASE 
                    WHEN a.f_customer_sps_screening_status = TRUE THEN 'Aktif'
                    ELSE 'Tidak Aktif'
                END AS status_screening
                FROM tr_customer_sps_screening a
                LEFT JOIN tm_customer_sps_license b ON a.id_customer_sps_license = b.id 
                LEFT JOIN tr_customer_sps c ON b.id_customer_sps = c.id
                LEFT JOIN tr_marketplace d ON a.id_marketplace = d.id
                LEFT JOIN (
                    SELECT *
                    FROM tr_customer_sps_screening_item x
                    WHERE x.f_cancel = FALSE
                    AND x.d_entry = (
                    SELECT MAX(d_entry) 
                    FROM tr_customer_sps_screening_item
                    WHERE id = x.id
                    AND id_customer_sps_het = x.id_customer_sps_het
                    AND f_cancel = FALSE
                    )
                ) e ON a.id = e.id_customer_sps_screening
                LEFT JOIN tr_customer_sps_het f ON e.id_customer_sps_het = f.id
                LEFT JOIN tm_user g ON e.username = g.username and g.id_company = $idcompany
                LEFT JOIN tr_status_het h ON e.id_status_het = h.id
                LEFT JOIN (
                    SELECT b.id_customer_sps, b.id_sp, c.e_sp_name, c.e_sp_note, b.d_customer_sps_sp, c.n_sp_urut, c.f_sp_status,
                    ROW_NUMBER() OVER (PARTITION BY b.id_customer_sps ORDER BY c.n_sp_urut DESC) as rn
                    FROM tr_customer_sps_sp b
                    LEFT JOIN tr_sp c ON (b.id_sp = c.id AND b.d_customer_sps_sp_remove IS NULL AND b.f_customer_sps_sp_status = TRUE)
                    WHERE c.f_sp_status = TRUE
                ) i ON i.id_customer_sps = c.id AND i.rn = 1
                WHERE a.id_company = $idcompany";

        return $this->db->query($sql);
    }

}