<?php
use Restserver\Libraries\REST_Controller;

defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Qrcode extends REST_Controller
{

    public function __construct()
    {
        // Construct the parent class
        parent::__construct();
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        date_default_timezone_set('Asia/Jakarta');
        /* $this->load->library('upload');
        $this->load->database('rest_database_group', TRUE); */
    }

    public function index_get()
    {
        echo 'hello world';
    }

    public function create_get($params=[])
    {
        $response = [
            'status' => false,
            'message' => 'Qr Code gagal dibuat',
            'data' => []
        ];

        /**@params */
        $type = $this->input->get('type');
        $location = $this->input->get('location');
        $description = $this->input->get('description');
        $value = $this->input->get('value');
        $download = $this->input->get('download');

        if ($type == null || $location == null || $description == null || $value == null) {
            $response['message'] = 'Parameter tidak lengkap';
            $this->response($response, REST_Controller::HTTP_OK);
            return;

        }
        
        $options = [
            'download' => $download
        ];

        $image = $this->generateQrImage($type, $location, $description, $value, $options);
        $data = [
            'type' => $type,
            'location' => $location,
            'description' => $description,
            'value' => $value,
            'image' => $image
        ];

        $response['message'] = 'success';
        $response['data'] = $data;

        $this->response($response, REST_Controller::HTTP_OK);
    }

    private function generateQrImage($type, $location, $description, $value, $options=[])
    {
        require APPPATH . 'third_party/QR_Codes_Generator/generator.php';
        /** function from generator.php */       
        
        if ((@$options['download'] != null) and ($options['download'] == 1)) {
            qrCodeImageGenerator($type, $location, $description, $value);
        } 
        
        $image = qrCodeImageGeneratorText($type, $location, $description, $value);

        return $image;
    }
        
    public function import_get()
    {
        $datas = [
            // ['id' => '1', 'e_lokasi' => 'LG 1', 'e_deskripsi' => 'Pusat', 'value' => '/A==', 'f_checkin_security' => 'true'],
            // ['id' => '2', 'e_lokasi' => 'Gedung A', 'e_deskripsi' => 'Lantai 3', 'value' => '/w==', 'f_checkin_security' => 'false'],
            // ['id' => '3', 'e_lokasi' => 'Gedung C', 'e_deskripsi' => 'Lantai 2', 'value' => '/g==', 'f_checkin_security' => 'false'],
            // ['id' => '4', 'e_lokasi' => 'Gedung D', 'e_deskripsi' => 'Ruang Warping HUT Lantai 1', 'value' => '+Q==', 'f_checkin_security' => 'false'],
            // ['id' => '5', 'e_lokasi' => 'Ruang PRS / Rabat', 'e_deskripsi' => 'Lantai 2', 'value' => '+A==', 'f_checkin_security' => 'false'],
            // ['id' => '6', 'e_lokasi' => 'Gedung B (Gedung Baru)', 'e_deskripsi' => 'Lantai 4', 'value' => '+w==', 'f_checkin_security' => 'false'],
            // ['id' => '7', 'e_lokasi' => 'Area Parkir Motor', 'e_deskripsi' => 'Lantai 3', 'value' => '+g==', 'f_checkin_security' => 'false'],
            // ['id' => '8', 'e_lokasi' => 'LG2', 'e_deskripsi' => '', 'value' => '9Q==', 'f_checkin_security' => 'true'],
            // ['id' => '9', 'e_lokasi' => 'LG3', 'e_deskripsi' => '', 'value' => '9A==', 'f_checkin_security' => 'true'],
            // ['id' => '10', 'e_lokasi' => 'Moh toha', 'e_deskripsi' => '', 'value' => '/PE=', 'f_checkin_security' => 'true'],
            // ['id' => '11', 'e_lokasi' => 'Cijerah', 'e_deskripsi' => '', 'value' => '/PA=', 'f_checkin_security' => 'true'],
            // ['id' => '12', 'e_lokasi' => 'Kedungreja', 'e_deskripsi' => '', 'value' => '/PM=', 'f_checkin_security' => 'true'],
            // ['id' => '13', 'e_lokasi' => 'DS rajut', 'e_deskripsi' => '', 'value' => '/PI=', 'f_checkin_security' => 'true'],
            // ['id' => '14', 'e_lokasi' => 'Pal', 'e_deskripsi' => '', 'value' => '/PU=', 'f_checkin_security' => 'true'],
            // ['id' => '15', 'e_lokasi' => 'Ciklapa', 'e_deskripsi' => '', 'value' => '/PQ=', 'f_checkin_security' => 'true'],
            // ['id' => '16', 'e_lokasi' => 'Gelatik', 'e_deskripsi' => '', 'value' => '/Pc=', 'f_checkin_security' => 'true'],
            // ['id' => '17', 'e_lokasi' => 'Eevi', 'e_deskripsi' => '', 'value' => '/PY=', 'f_checkin_security' => 'true'],
            // ['id' => '18', 'e_lokasi' => 'Langen 1', 'e_deskripsi' => 'jkn, wkm, pkn', 'value' => '/Pk=', 'f_checkin_security' => 'true'],
            // ['id' => '19', 'e_lokasi' => 'Langen 2', 'e_deskripsi' => 'bln, duta', 'value' => '/Pg=', 'f_checkin_security' => 'true'],
            // ['id' => '20', 'e_lokasi' => 'AAG', 'e_deskripsi' => 'Gudang Hipseat AAG_Lantai II', 'value' => '//E=', 'f_checkin_security' => 'false'],
            // ['id' => '21', 'e_lokasi' => 'AG', 'e_deskripsi' => 'Ruang Kantor AG', 'value' => '//A=', 'f_checkin_security' => 'false'],
            // ['id' => '22', 'e_lokasi' => 'TIRAI', 'e_deskripsi' => 'Ruang Meeting TRN', 'value' => '//M=', 'f_checkin_security' => 'false'],
            // ['id' => '23', 'e_lokasi' => 'DUTA', 'e_deskripsi' => 'Gudang Jadi DSG', 'value' => '//I=', 'f_checkin_security' => 'false'],
            // ['id' => '24', 'e_lokasi' => 'DGU', 'e_deskripsi' => 'Gudang DGU', 'value' => '//U=', 'f_checkin_security' => 'false'],
            // ['id' => '25', 'e_lokasi' => 'MESS LG2', 'e_deskripsi' => '', 'value' => '//Q=', 'f_checkin_security' => 'false'],
            // ['id' => '26', 'e_lokasi' => 'Area Parkir', 'e_deskripsi' => '', 'value' => '//c=', 'f_checkin_security' => 'false'],
            // ['id' => '27', 'e_lokasi' => 'Area Gudang_Lantai 1', 'e_deskripsi' => '', 'value' => '//Y=', 'f_checkin_security' => 'false'],
            // ['id' => '28', 'e_lokasi' => 'Area Gudang_Lantai 2', 'e_deskripsi' => '', 'value' => '//k=', 'f_checkin_security' => 'false'],
            // ['id' => '29', 'e_lokasi' => 'Ruang Kantor SAB', 'e_deskripsi' => 'Lantai 2', 'value' => '//g=', 'f_checkin_security' => 'false'],
            // ['id' => '30', 'e_lokasi' => 'Ruang Kantor DMS', 'e_deskripsi' => 'Lantai 2', 'value' => '/vE=', 'f_checkin_security' => 'false'],
            // ['id' => '31', 'e_lokasi' => 'Area Mess', 'e_deskripsi' => 'Moh. Toha', 'value' => '/vA=', 'f_checkin_security' => 'false'],
            // ['id' => '32', 'e_lokasi' => 'Area Parkir', 'e_deskripsi' => '', 'value' => '/vM=', 'f_checkin_security' => 'false'],
            // ['id' => '33', 'e_lokasi' => 'Area Mesin', 'e_deskripsi' => 'TPN', 'value' => '/vI=', 'f_checkin_security' => 'false'],
            // ['id' => '34', 'e_lokasi' => 'Area Gudang Finish', 'e_deskripsi' => 'TPN', 'value' => '/vU=', 'f_checkin_security' => 'false'],
            // ['id' => '35', 'e_lokasi' => 'Area Gudang Benang', 'e_deskripsi' => 'TPN', 'value' => '/vQ=', 'f_checkin_security' => 'false'],
            // ['id' => '36', 'e_lokasi' => 'Area Belakang', 'e_deskripsi' => '', 'value' => '/vc=', 'f_checkin_security' => 'false'],
            // ['id' => '37', 'e_lokasi' => 'Area Lantai II', 'e_deskripsi' => '', 'value' => '/vY=', 'f_checkin_security' => 'false'],
            // ['id' => '38', 'e_lokasi' => 'Lantai 4', 'e_deskripsi' => '', 'value' => '/vk=', 'f_checkin_security' => 'false'],
            // ['id' => '39', 'e_lokasi' => 'Gudang DPP', 'e_deskripsi' => 'Lantai 2', 'value' => '/vg=', 'f_checkin_security' => 'false'],
            // ['id' => '40', 'e_lokasi' => 'Gudang BLN', 'e_deskripsi' => 'Lantai 1', 'value' => '+fE=', 'f_checkin_security' => 'false'],
            // ['id' => '41', 'e_lokasi' => 'Gudang DPP', 'e_deskripsi' => 'Lantai 1', 'value' => '+fA=', 'f_checkin_security' => 'false'],
            // ['id' => '42', 'e_lokasi' => 'Gudang DSG', 'e_deskripsi' => 'Lantai 1', 'value' => '+fM=', 'f_checkin_security' => 'false'],
            // ['id' => '43', 'e_lokasi' => 'Mushola Belakang', 'e_deskripsi' => '', 'value' => '+fI=', 'f_checkin_security' => 'false'],
            // ['id' => '44',  'e_lokasi' => 'BCL Parkiran mobil', 'e_deskripsi' => '', 'value' => '+fU=', 'f_checkin_security' => 'false'], 
            // ['id' => '45',  'e_lokasi' => 'belakang tirai produksi', 'e_deskripsi' => '', 'value' => '+fQ=', 'f_checkin_security' => 'false'], 
            // ['id' => '46',  'e_lokasi' => 'Torent Lapangan', 'e_deskripsi' => '', 'value' => '+fc=', 'f_checkin_security' => 'false'], 
            // ['id' => '47',  'e_lokasi' => 'Accessoris tirai', 'e_deskripsi' => '', 'value' => '+fY=', 'f_checkin_security' => 'false'], 
            // ['id' => '48',  'e_lokasi' => 'HUT', 'e_deskripsi' => '', 'value' => '+fk=', 'f_checkin_security' => 'false'], 
            // ['id' => '49',  'e_lokasi' => 'Gerbang Putih', 'e_deskripsi' => '', 'value' => '+fg=', 'f_checkin_security' => 'false'], 
            // ['id' => '50',  'e_lokasi' => 'Gazebo', 'e_deskripsi' => '', 'value' => '+PE=', 'f_checkin_security' => 'false'], 
            // ['id' => '51',  'e_lokasi' => 'R. Improvement', 'e_deskripsi' => '', 'value' => '+PA=', 'f_checkin_security' => 'false'], 
            // ['id' => '52',  'e_lokasi' => 'BM mess', 'e_deskripsi' => '', 'value' => '+PM=', 'f_checkin_security' => 'false'], 
            // ['id' => '53',  'e_lokasi' => 'SAB lt 2', 'e_deskripsi' => '', 'value' => '+PI=', 'f_checkin_security' => 'false'],             
            // ['id' => '54',  'e_lokasi' => 'produksi HUT (ex.cv kkn)', 'e_deskripsi' => '', 'value' => '+PU=', 'f_checkin_security' => 'false'], 
            
            // ['id' => '55',  'e_lokasi' => 'Kantor lt 1', 'e_deskripsi' => '', 'value' => '+PQ=', 'f_checkin_security' => 'false'], 
            // ['id' => '56',  'e_lokasi' => 'Mesin Laser', 'e_deskripsi' => '', 'value' => '+Pc=', 'f_checkin_security' => 'false'], 
            // ['id' => '57',  'e_lokasi' => 'Mesin Vakum', 'e_deskripsi' => '', 'value' => '+PY=', 'f_checkin_security' => 'false'], 
            // ['id' => '58',  'e_lokasi' => 'JAB lt 2', 'e_deskripsi' => '', 'value' => '+Pk=', 'f_checkin_security' => 'false'], 
            // ['id' => '59',  'e_lokasi' => 'Kantor Imma', 'e_deskripsi' => '', 'value' => '+Pg=', 'f_checkin_security' => 'false'], 
            // ['id' => '60',  'e_lokasi' => 'KM bawah', 'e_deskripsi' => '', 'value' => '+/E=', 'f_checkin_security' => 'false'], 

            // ['id' => '61',  'e_lokasi' => 'Kantor lt 1', 'e_deskripsi' => '', 'value' => '+/A=', 'f_checkin_security' => 'false'], 
            // ['id' => '62',  'e_lokasi' => 'Cutting', 'e_deskripsi' => '', 'value' => '+/M=', 'f_checkin_security' => 'false'], 
            // ['id' => '63',  'e_lokasi' => 'Jahitan lt 2', 'e_deskripsi' => '', 'value' => '+/I=', 'f_checkin_security' => 'false'], 
            // ['id' => '64',  'e_lokasi' => 'Kantor Rnd', 'e_deskripsi' => '', 'value' => '+/U=', 'f_checkin_security' => 'false'], 
            // ['id' => '65',  'e_lokasi' => 'KM bawah', 'e_deskripsi' => '', 'value' => '+/Q=', 'f_checkin_security' => 'false'], 

            // ['id' => '66',  'e_lokasi' => 'Jahitan depan', 'e_deskripsi' => '', 'value' => '+/c=', 'f_checkin_security' => 'false'], 
            // ['id' => '67',  'e_lokasi' => 'Kantor', 'e_deskripsi' => '', 'value' => '+/Y=', 'f_checkin_security' => 'false'], 
            // ['id' => '68',  'e_lokasi' => 'Produksi Rajut', 'e_deskripsi' => '', 'value' => '+/k=', 'f_checkin_security' => 'false'], 
            // ['id' => '69',  'e_lokasi' => 'Jahitan belakang', 'e_deskripsi' => '', 'value' => '+/g=', 'f_checkin_security' => 'false'], 
            // ['id' => '70',  'e_lokasi' => 'Lt 2', 'e_deskripsi' => '', 'value' => '+vE=', 'f_checkin_security' => 'false'], 
           
            // ['id' => '71',  'e_lokasi' => 'Bahan baku JAB', 'e_deskripsi' => '', 'value' => '+vA=', 'f_checkin_security' => 'false'], 
            // ['id' => '72',  'e_lokasi' => 'KM Belakang', 'e_deskripsi' => '', 'value' => '+vM=', 'f_checkin_security' => 'false'], 
            // ['id' => '73',  'e_lokasi' => 'Jahitan Tirai', 'e_deskripsi' => '', 'value' => '+vI=', 'f_checkin_security' => 'false'], 
            // ['id' => '74',  'e_lokasi' => 'Jahitan Kelambu', 'e_deskripsi' => '', 'value' => '+vU=', 'f_checkin_security' => 'false'], 
            // ['id' => '75',  'e_lokasi' => 'Pengesetan KDC', 'e_deskripsi' => '', 'value' => '+vQ=', 'f_checkin_security' => 'false'], 
            // ['id' => '76',  'e_lokasi' => 'Kantor Bawah', 'e_deskripsi' => '', 'value' => '+vc=', 'f_checkin_security' => 'false'], 
            
            // ['id' => '77',  'e_lokasi' => 'Samping pintu ACC', 'e_deskripsi' => '', 'value' => '+vY=', 'f_checkin_security' => 'false'], 
            // ['id' => '78',  'e_lokasi' => 'Pintu masuk SM', 'e_deskripsi' => '', 'value' => '+vk=', 'f_checkin_security' => 'false'], 
            // ['id' => '79',  'e_lokasi' => 'Pengisian atas', 'e_deskripsi' => '', 'value' => '+vg=', 'f_checkin_security' => 'false'], 
            // ['id' => '80',  'e_lokasi' => 'KM atas', 'e_deskripsi' => '', 'value' => '9fE=', 'f_checkin_security' => 'false'], 
            // ['id' => '81',  'e_lokasi' => 'KM Bawah', 'e_deskripsi' => '', 'value' => '9fA=', 'f_checkin_security' => 'false'], 
            // ['id' => '82',  'e_lokasi' => 'Gazebo', 'e_deskripsi' => '', 'value' => '9fM=', 'f_checkin_security' => 'false'], 
            // ['id' => '83',  'e_lokasi' => 'Gedung baru', 'e_deskripsi' => '', 'value' => '9fI=', 'f_checkin_security' => 'false'], 
            // ['id' => '84',  'e_lokasi' => 'Kantor cv kkn', 'e_deskripsi' => '', 'value' => '9fU=', 'f_checkin_security' => 'false'], 
            // ['id' => '85',  'e_lokasi' => 'Rumah joglo', 'e_deskripsi' => '', 'value' => '9fQ=', 'f_checkin_security' => 'false']

            // ['id' => '86',  'e_lokasi' => 'Bulog', 'e_deskripsi' => '', 'value' => '9fc=', 'f_checkin_security' => 'true'], 
            // ['id' => '87',  'e_lokasi' => 'Tamtama', 'e_deskripsi' => '', 'value' => '9fY=', 'f_checkin_security' => 'true'], 
            // ['id' => '88',  'e_lokasi' => 'Sifo', 'e_deskripsi' => '', 'value' => '9fk=', 'f_checkin_security' => 'true'], 
            // ['id' => '89',  'e_lokasi' => 'Wringin', 'e_deskripsi' => '', 'value' => '9fg=', 'f_checkin_security' => 'true'], 
            // ['id' => '90',  'e_lokasi' => 'Kenil', 'e_deskripsi' => '', 'value' => '9PE=', 'f_checkin_security' => 'true'], 
            // ['id' => '91',  'e_lokasi' => 'AMP Kaliwungu', 'e_deskripsi' => '', 'value' => '9PA=', 'f_checkin_security' => 'true'], 
            // ['id' => '92',  'e_lokasi' => 'Prima', 'e_deskripsi' => '', 'value' => '9PM=', 'f_checkin_security' => 'true'], 
            
            // ['id' => '94',  'e_lokasi' => 'GOR Wanareja', 'e_deskripsi' => '', 'value' => '9PU=', 'f_checkin_security' => 'true'], 
            // ['id' => '93',  'e_lokasi' => 'Banjar 3', 'e_deskripsi' => '', 'value' => '9PI=', 'f_checkin_security' => 'true'], 

            // ['id' => '95',  'e_lokasi' => 'Kantor HRGA BLN-Duta', 'e_deskripsi' => '', 'value' => '9PQ=', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '96',  'e_lokasi' => 'Pengadaan BLN', 'e_deskripsi' => '', 'value' => '9Pc=', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '97',  'e_lokasi' => 'Pengesetan BLN', 'e_deskripsi' => '', 'value' => '9PY=', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '98',  'e_lokasi' => 'Accecories BLN', 'e_deskripsi' => '', 'value' => '9Pk=', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '99',  'e_lokasi' => 'Kantor Staf BLN', 'e_deskripsi' => '', 'value' => '9Pg=', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '100',  'e_lokasi' => 'Cutting Dakron & Cutting Manual BLN', 'e_deskripsi' => '', 'value' => '/PGw', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '101',  'e_lokasi' => 'Auto Cutter BLN-Duta', 'e_deskripsi' => '', 'value' => '/PGx', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '102',  'e_lokasi' => 'Gudang kain Duta', 'e_deskripsi' => '', 'value' => '/PGy', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '103',  'e_lokasi' => 'Cutting Manual Duta', 'e_deskripsi' => '', 'value' => '/PGz', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '104',  'e_lokasi' => 'Kantor Teknisi', 'e_deskripsi' => '', 'value' => '/PG0', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '105',  'e_lokasi' => 'Kantor Staf Duta', 'e_deskripsi' => '', 'value' => '/PG1', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '106',  'e_lokasi' => 'Pengesetan Duta', 'e_deskripsi' => '', 'value' => '/PG2', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '107',  'e_lokasi' => 'Pengadaan Duta', 'e_deskripsi' => '', 'value' => '/PG3', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '108',  'e_lokasi' => 'Cutting Dakron Duta', 'e_deskripsi' => '', 'value' => '/PG4', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 
            // ['id' => '109',  'e_lokasi' => 'Accecories Duta', 'e_deskripsi' => '', 'value' => '/PG5', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'], 

            // ['id' => '122', 'e_lokasi' => 'AREA GERBANG SAMPING', 'e_deskripsi' => '', 'value' => '/POy', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            // ['id' => '121', 'e_lokasi' => 'AREA GERBANG DEPAN', 'e_deskripsi' => '', 'value' => '/POx', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            // ['id' => '120', 'e_lokasi' => 'PRODUKSI BAWAH', 'e_deskripsi' => '', 'value' => '/POw', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            // ['id' => '119', 'e_lokasi' => 'AREA QC ATAS', 'e_deskripsi' => '', 'value' => '/PC5', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            // ['id' => '118', 'e_lokasi' => 'AREA BAHAN BAKU ATAS', 'e_deskripsi' => '', 'value' => '/PC4', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            
            ['id' => '117', 'e_lokasi' => 'GUDANG', 'e_deskripsi' => '', 'value' => '/PC3', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            ['id' => '116', 'e_lokasi' => 'MES PKN', 'e_deskripsi' => '', 'value' => '/PC2', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            ['id' => '115', 'e_lokasi' => 'PRODUKSI WKM', 'e_deskripsi' => '', 'value' => '/PC1', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            ['id' => '114', 'e_lokasi' => 'PRODUKSI PKN', 'e_deskripsi' => '', 'value' => '/PC0', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            ['id' => '113', 'e_lokasi' => 'PRODUKSI ATAS', 'e_deskripsi' => '', 'value' => '/PCz', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            ['id' => '112', 'e_lokasi' => 'PRODUKSI HIPSEAT', 'e_deskripsi' => '', 'value' => '/PCy', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            ['id' => '111', 'e_lokasi' => 'AREA BAHAN BAKU', 'e_deskripsi' => '', 'value' => '/PCx', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],
            ['id' => '110', 'e_lokasi' => 'PRODUKSI VEE N MEE', 'e_deskripsi' => '', 'value' => '/PCw', 'f_checkin_security' => 'FALSE', 'f_checkin_point' => 'TRUE'],


        ];

        // $data = $datas[0];
        require APPPATH . 'third_party/QR_Codes_Generator/templates.php';

        die();

        // foreach ($datas as $data) {

           
            
                        
        //     // $this->generateQrImage($type, $location, $description, $value, $options);

        //     // $params = "type=$type&location=$location&description=$description&value=$value&download=1";
        //     // $location_redirect = "http://192.168.10.246/dialogue-group/api/qrcode/create?$params";
            
        //     // header("Location: $location_redirect");
        //     // echo($location_redirect) . '<br/>';
        // }       

    }

}
