<?php
use Restserver\Libraries\REST_Controller;
defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
require APPPATH . 'helpers/custom_helper.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

class Api_prodnew extends REST_Controller
{

    public function __construct()
    {
        // Construct the parent class
        parent::__construct();

        // Set CORS headers
        $this->output->set_header('Access-Control-Allow-Origin: *');
        $this->output->set_header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
        $this->output->set_header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With');

        date_default_timezone_set('Asia/Jakarta');
        $this->api_key = "f8cc4d93-fa5f-4347-9ef2-047d8e61a552";
        $this->db = $this->load->database('default', TRUE);

        // Handle preflight requests
        $this->handleOptionsRequest();
    }

    // Method to handle OPTIONS requests
    private function handleOptionsRequest(){
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            $this->output->set_status_header(200)->_display();
            exit;
        }
    }

    public function index_get() {
        echo 'Forbidden';
    }
    
    //GET ALL NON USAGE TABLE UPLOAD RFID
    public function listUpload_post() {
        $api_key = $this->input->post("api_key");
        if ($api_key == $this->api_key) {
        
            $this->db->trans_begin();
            try {
                
                $i_akses_rfid = $this->input->post("i_akses_rfid");
                $cari = $this->input->post("cari");

                $data = $this->db->query("
                    SELECT id, e_name, to_char(COALESCE(d_update, d_entry), 'dd-mm-yyyy HH24:MI') as d_waktu FROM produksi.tr_rfid_upload_header 
                    WHERE f_usage = FALSE AND f_status = TRUE and i_akses_rfid  = '$i_akses_rfid' and e_name ilike '%$cari%'
                    ORDER by COALESCE(d_update, d_entry) desc
                ");
                
                if ($data->num_rows() > 0) {
                    $this->response([
                            'status' => TRUE,
                            'message' => "Data Ditemukan",
                            'data' => $data->result_array()
                    ], REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => "Data Tidak Ditemukan",
                        'data' => []
                    ], REST_Controller::HTTP_OK);
                }
                   
            } catch (Exception $e) {
                $this->db->trans_rollback();
                $this->response([
                    'status' => FALSE,
                    'message' => 'Database error: ' . $e->getMessage(),
                    'data' => []
                ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'API Key Tidak Valid',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
        
    }

    //GET Data Upload By ID 
    public function dataUpload_post() {
        $api_key = $this->input->post("api_key");
        if ($api_key == $this->api_key) {
        
            try {
                
                $i_akses_rfid = $this->input->post("i_akses_rfid");
                $id_upload = $this->input->post("id_upload");

                $baseData = $this->db->query("SELECT id, e_path FROM produksi.tr_rfid_upload_header WHERE f_usage = FALSE AND f_status = TRUE and i_akses_rfid  = '$i_akses_rfid' and id = $id_upload ");
                
                if ($baseData->num_rows() > 0) {

                    $row_baseData = $baseData->row();
                    $id = $row_baseData->id;
                    $path = $row_baseData->e_path;

                    if ($path != null) {
                        $file_path = './import/rfid/' . $path;

                        try {
                            $asValues = $this->processFile($file_path);

                            $response = $this->db->query("
                                with cte(i_rfid) as (
                                    values $asValues
                                )
                                select distinct a.i_rfid, l1.f_valid, b.id_product_base as id_base, b.id_product_wip as id_wip, /*b.id_material,*/
                                d.i_product_base as i_product , d.e_product_basename as e_name , e.e_color_name as e_color /*, f.i_material, f.e_material_name as e_material*/
                                from cte a
                                left join produksi.tr_rfid_mapping b on (a.i_rfid = b.i_rfid)
                                left join produksi.tr_product_base d on (b.id_product_base = d.id)
                                left join produksi.tr_color e on (d.i_color = e.i_color and d.id_company = e.id_company)
                                left join produksi.tr_material f on (b.id_material = f.id)
                                , lateral (select case when b.id_product_base is not null then true else false end as f_valid) as l1
                                order by 3 asc nulls last
                            "); 
                            $this->response([
                                'status' => TRUE,
                                'message' => "Data Ditemukan",
                                'data' => $response->result_array()
                            ], REST_Controller::HTTP_OK);
                        } catch (Exception $e) {
                            $this->response(['status' => false, 'message' => $e->getMessage(), 'data' => []], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
                        }
                    } else {
                        $response = $this->db->query("
                                SELECT distinct a.i_rfid, l1.f_valid, b.id_product_base as id_base, b.id_product_wip as id_wip, /*b.id_material,*/
                                d.i_product_base as i_product , d.e_product_basename as e_name , e.e_color_name as e_color /*, f.i_material, f.e_material_name as e_material*/
                                from produksi.tr_rfid_upload_item a
                                left join produksi.tr_rfid_mapping b on (a.i_rfid = b.i_rfid)
                                left join produksi.tr_product_base d on (b.id_product_base = d.id)
                                left join produksi.tr_color e on (d.i_color = e.i_color and d.id_company = e.id_company)
                                left join produksi.tr_material f on (b.id_material = f.id)
                                , lateral (select case when b.id_product_base is not null then true else false end as f_valid) as l1
                                where id_upload_header = $id_upload
                                order by 3 asc nulls last
                        "); 

                        $this->response([
                                'status' => TRUE,
                                'message' => "Data Ditemukan",
                                'data' => $response->result_array()
                            ], REST_Controller::HTTP_OK);
                    }
                    //echo $id. " " . $path;
                   
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => "ID Sudah Pernah Digunakan",
                        'data' => []
                    ], REST_Controller::HTTP_OK);
                }
                   
            } catch (Exception $e) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'Database error: ' . $e->getMessage(),
                    'data' => []
                ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'API Key Tidak Valid',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
        
    }

     //GET Data Upload By ID (RAK)
    public function dataUploadRak_post() {
        $api_key = $this->input->post("api_key");
        if ($api_key == $this->api_key) {
        
            try {
                
                $i_akses_rfid = $this->input->post("i_akses_rfid");
                $id_upload = $this->input->post("id_upload");
                $id_company = $this->input->post("id_company");
                $id_bagian = $this->input->post("id_bagian");

                $baseData = $this->db->query("SELECT id, e_path FROM produksi.tr_rfid_upload_header WHERE f_usage = FALSE AND f_status = TRUE and i_akses_rfid  = '$i_akses_rfid' and id = $id_upload ");
                
                if ($baseData->num_rows() > 0) {

                    $row_baseData = $baseData->row();
                    $id = $row_baseData->id;
                    $path = $row_baseData->e_path;

                    if ($path != null) {
                        $file_path = './import/rfid/' . $path;

                        try {
                            $asValues = $this->processFile($file_path);

                            $response = $this->db->query("
                                with raw_data as (
                                    SELECT 
                                        i_rfid, 
                                        ROW_NUMBER() OVER () AS rn
                                    FROM (
                                        VALUES $asValues
                                    ) AS t(i_rfid) 
                                ), raw_data_with_rack as (
                                    select a.rn, a.i_rfid, b.id as id_tingkat_rak, b.i_tingkat_rak_rfid
                                    from raw_data a
                                    left join produksi.tr_bagian_tingkat_rak b on (a.i_rfid = b.i_tingkat_rak_rfid)
                                    order by a.rn
                                ), rack_assignment AS (
                                    SELECT 
                                        rn,
                                        i_rfid,
                                        id_tingkat_rak,
                                        MAX(id_tingkat_rak) OVER (ORDER BY rn ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS assigned_rack_id
                                    FROM 
                                        raw_data_with_rack
                                )
                                select a.i_rfid, l1.f_valid, c.id_tingkat_rak, c.i_tingkat_rak_rfid, b.id_product_base as id_base, b.id_product_wip as id_wip, /* b.id_material, l1.e_notes, */
                                d.i_product_base as i_product , d.e_product_basename as e_name , e.e_color_name as e_color, /*f.i_material, f.e_material_name,*/
                                c.i_bagian, c.e_bagian_name, c.i_zona , c.e_zona_name , c.i_lorong, c.e_lorong_name, c.i_tingkat_rak , c.e_tingkat_rak_name
                                from rack_assignment a
                                left join produksi.tr_rfid_mapping b on (a.i_rfid = b.i_rfid)
                                left join produksi.vw_bagian c on (assigned_rack_id = c.id_tingkat_rak)
                                left join produksi.tr_product_base d on (b.id_product_base = d.id)
                                left join produksi.tr_color e on (d.i_color = e.i_color and d.id_company = e.id_company)
                                left join produksi.tr_material f on (b.id_material = f.id)
                                , lateral (
                                    select case 
                                        when assigned_rack_id IS NULL THEN false
                                        when a.id_tingkat_rak is not null then false 
                                        when b.id_product_base is not null then true
                                        else false 
                                    end as f_valid,
                                    case 
                                        when assigned_rack_id IS NULL THEN 'Data Rak Tidak Terdeteksi'
                                        when a.id_tingkat_rak is not null then 'Rak' 
                                        when b.id_product_base is not null then 'Produk'
                                        else 'Tidak Terdaftar di Rak Ataupun Produk'
                                    end as e_notes
                                ) as l1
                                order by rn
                            "); 
                            $this->response([
                                'status' => TRUE,
                                'message' => "Data Ditemukan",
                                'data' => $response->result_array()
                            ], REST_Controller::HTTP_OK);
                        } catch (Exception $e) {
                            $this->response(['status' => false, 'message' => $e->getMessage(), 'data' => []], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
                        }
                    } else {
                        $response = $this->db->query("
                                with raw_data as (
                                   select i_rfid, ROW_NUMBER() OVER (order by id) AS rn from produksi.tr_rfid_upload_item where id_upload_header = $id_upload
                                ), raw_data_with_rack as (
                                    select a.rn, a.i_rfid, b.id as id_tingkat_rak, b.i_tingkat_rak_rfid
                                    from raw_data a
                                    left join produksi.tr_bagian_tingkat_rak b on (a.i_rfid = b.i_tingkat_rak_rfid)
                                    order by a.rn
                                ), rack_assignment AS (
                                    SELECT 
                                        rn,
                                        i_rfid,
                                        id_tingkat_rak,
                                        MAX(id_tingkat_rak) OVER (ORDER BY rn ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS assigned_rack_id
                                    FROM 
                                        raw_data_with_rack
                                )
                                select a.i_rfid, l1.f_valid, c.id_tingkat_rak, c.i_tingkat_rak_rfid, b.id_product_base as id_base, b.id_product_wip as id_wip, /* b.id_material, l1.e_notes, */
                                d.i_product_base as i_product , d.e_product_basename as e_name , e.e_color_name as e_color, /*f.i_material, f.e_material_name,*/
                                c.i_bagian, c.e_bagian_name, c.i_zona , c.e_zona_name , c.i_lorong, c.e_lorong_name, c.i_tingkat_rak , c.e_tingkat_rak_name
                                from rack_assignment a
                                left join produksi.tr_rfid_mapping b on (a.i_rfid = b.i_rfid)
                                left join produksi.vw_bagian c on (assigned_rack_id = c.id_tingkat_rak)
                                left join produksi.tr_product_base d on (b.id_product_base = d.id)
                                left join produksi.tr_color e on (d.i_color = e.i_color and d.id_company = e.id_company)
                                left join produksi.tr_material f on (b.id_material = f.id)
                                , lateral (
                                    select case 
                                        when assigned_rack_id IS NULL THEN false
                                        when a.id_tingkat_rak is not null then false 
                                        when b.id_product_base is not null then true
                                        else false 
                                    end as f_valid,
                                    case 
                                        when assigned_rack_id IS NULL THEN 'Data Rak Tidak Terdeteksi'
                                        when a.id_tingkat_rak is not null then 'Rak' 
                                        when b.id_product_base is not null then 'Produk'
                                        else 'Tidak Terdaftar di Rak Ataupun Produk'
                                    end as e_notes
                                ) as l1
                                order by rn
                        "); 

                        $this->response([
                                'status' => TRUE,
                                'message' => "Data Ditemukan",
                                'data' => $response->result_array()
                            ], REST_Controller::HTTP_OK);
                    }
                    //echo $id. " " . $path;
                   
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => "ID Sudah Pernah Digunakan",
                        'data' => []
                    ], REST_Controller::HTTP_OK);
                }
                   
            } catch (Exception $e) {
                $this->response([
                    'status' => FALSE,
                    'message' => 'Database error: ' . $e->getMessage(),
                    'data' => []
                ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'API Key Tidak Valid',
                'data' => []
            ], REST_Controller::HTTP_OK);
        }
        
    }

     //UPDATE USAGE TABLE UPLOAD RFID
    public function updateUsageUpload_post() {
        $api_key = $this->input->post("api_key");
        if ($api_key == $this->api_key) {
            
            $this->db->trans_begin();
            try {
                $i_akses_rfid = $this->input->post("i_akses_rfid");
                $id_upload = $this->input->post("id_upload");

                // Execute the update query
                $this->db->query("UPDATE produksi.tr_rfid_upload_header SET f_usage = true, d_update = now() WHERE i_akses_rfid = '$i_akses_rfid' AND id = $id_upload");
                
                // Get the number of affected rows
                $affected_rows = $this->db->affected_rows();
                
                if ($affected_rows === 0) {
                    // No rows were updated
                    $this->db->trans_rollback();
                    $this->response([
                        'status' => false,
                        'message' => 'Tidak ada data yang diperbarui'
                    ], REST_Controller::HTTP_OK);    
                } else {
                    // Check if the transaction was successful
                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        $this->response([
                            'status' => false,
                            'message' => 'Kesalahan Fungsi Saat Menyimpan Data'
                        ], REST_Controller::HTTP_OK);    
                    } else {
                        $this->db->trans_commit();
                        $this->response([
                            'status' => true,
                            'message' => "Data Berhasil Diupdate"
                        ], REST_Controller::HTTP_OK);     
                    }
                }
                
            } catch (Exception $e) {
                $this->db->trans_rollback();
                $this->response([
                    'status' => FALSE,
                    'message' => 'Database error: ' . $e->getMessage()
                ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'API Key Tidak Valid'
            ], REST_Controller::HTTP_OK);
        }
    }

    


    private function processFile($file_path)
    {
        $file_ext = pathinfo($file_path, PATHINFO_EXTENSION);
        $data = [];

        if (!file_exists($file_path) || !is_readable($file_path)) {
            throw new Exception("File not found or unreadable!");
        }

        if ($file_ext == 'txt') {
            $file_content = file($file_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            if (empty($file_content)) {
                throw new Exception("TXT file is empty!");
            }

            foreach ($file_content as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $data[] = "('$line')";
                }
            }
        } else if (in_array($file_ext, ['xls', 'xlsx'])) {
            $spreadsheet = IOFactory::load($file_path);
            $worksheet = $spreadsheet->getActiveSheet();
            $rowCount = 0;

            foreach ($worksheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);

                foreach ($cellIterator as $cell) {
                    $cellValue = trim($cell->getValue());
                    if ($cell->getColumn() == 'A' && !empty($cellValue)) {
                        $data[] = "('$cellValue')";
                        $rowCount++;
                    }
                }
            }

            if ($rowCount == 0) {
                throw new Exception("Excel file is empty!");
            }
        } else {
            throw new Exception("Unsupported file type!");
        }

        return implode(', ', $data);
    }


}