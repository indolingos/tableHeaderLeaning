<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dom\Text;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010206';

    public $data_material = null;
    public $data_jenis_potong = null;

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'].'/mmaster');
        $this->init();
    }

    protected function init()
    {
        if ($this->data_material == null) {
            $result = [];
            $query = $this->mmaster->get_data_material();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_material))])) {
                    $result[trim(strtoupper($row->i_material))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_material = $result;
            }
        }

        if ($this->data_jenis_potong == null) {
            $result = [];
            $query = $this->mmaster->get_data_jenis_potong();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->e_jenis_potong))])) {
                    $result[trim(strtoupper($row->e_jenis_potong))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_jenis_potong = $result;
            }
        }
    }


    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    function data(){
		echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function status(){
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id=='') {
            $id = $this->uri->segment(4);
        }
        if ($id!='') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if(($this->db->trans_status()=== False)){
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status '.$this->global['title'].' Id : '.$id);
                echo json_encode($data);
            }
        }
    }

    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "Tambah ".$this->global['title'],
            'title_list'        => 'List '.$this->global['title'],
            'bisbisan_ukuran'   => $this->mmaster->get_ukuran()->result() ,
            'material'          => $this->mmaster->bacamaterial()

        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $ikodeukuran      = $this->input->post('ikodeukuran', TRUE);
        $enamaukuran      = $this->input->post('enamaukuran', TRUE);
        $imaterial        = $this->input->post('imaterial', TRUE);
        $dbuat            = $this->input->post('dbuat', TRUE);
        $dberlaku         = $this->input->post('dberlaku', TRUE);
        $eremark          = $this->input->post('eremark', TRUE);

        if($dbuat!=''){
            $tmp=explode("-",$dbuat);
            $th=$tmp[2];
            $bl=$tmp[1];
            $hr=$tmp[0];
            $dbuat=$th."-".$bl."-".$hr;
        }

        if($dberlaku!=''){
            $tmp=explode("-",$dberlaku);
            $th=$tmp[2];
            $bl=$tmp[1];
            $hr=$tmp[0];
            $dberlaku=$th."-".$bl."-".$hr;
        }

        if ($ikodeukuran != '' && $enamaukuran != '' && $imaterial != '' && $dbuat != '' && $dberlaku != ''){
                $cekada = $this->mmaster->cek_data($ikodeukuran);
                if($cekada->num_rows() > 0){
                    $data = array(
                        'sukses' => false
                    );
                }else{
                    $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$ikodeukuran);
                    $this->mmaster->insert($ikodeukuran, $enamaukuran, $imaterial, $dbuat, $dberlaku, $eremark);
                    $data = array(
                        'sukses'    => true,
                        'kode'      => $ikodeukuran
                    );
                }
        }else{
                $data = array(
                    'sukses' => false,
                );
        }
        $this->load->view('pesan', $data);
    }

    public function edit(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id         = $this->uri->segment(4);
        $igroupbrg  = $this->uri->segment(5);
        $ikategori  = $this->uri->segment(6);
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'folder'            => $this->global['folder'],
            'title'             => "Edit ".$this->global['title'],
            'title_list'        => 'List '.$this->global['title'],
            'data'              => $this->mmaster->cek_data($id, $idcompany)->row(),
            'detail'            => $this->mmaster->cek_data_detail($id, $idcompany),
            'bisbisan'          => $this->mmaster->cek_data_detail_bisbisan($id, $idcompany),
            'all_material_bisbisan' => $this->mmaster->get_all_material_bisbisan($id)
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function get_jenis_potong(){
        $filter = [];
        //$idcompany = $this->session->userdata('id_company');
        $cari      = str_replace("'", "", $this->input->get('q'));
        $data      = $this->mmaster->get_jenis_potong($cari);
        if ($data->num_rows()>0) {
            foreach($data->result() as $row){
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->e_jenis_potong,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

        /** Get Jenis Potong Detail */
    public function get_jenis_potong_detail()
    {
        header("Content-Type: application/json", true);
        $id = $this->input->post('id', TRUE);
        $query  = array(
            'data' => $this->mmaster->get_jenis_potong_detail($id)->row()
        );
        echo json_encode($query);
    }

    public function delete()
    {
        $data = check_role($this->i_menu, 4);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ikodeukuran = $this->input->post('i_kodeukuran', true);

        $this->db->trans_begin();
        $data = $this->mmaster->cancel($ikodeukuran);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        }else {
            $this->db->trans_commit();
            $this->Logger->write('Cancel Ukuran Bis-bisan ' . $ikodeukuran);
            echo json_encode($data);
        }
    }

    public function update(){

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id                 = $this->input->post('id', TRUE);
        $ikodebrg           = $this->input->post('ikodebrg', TRUE);
        // $ikelompok          = $this->input->post('ikategori', TRUE);
        // $ijenisbrg          = $this->input->post('ijenisbrg', TRUE);
        // $isatuan            = $this->input->post('isatuan', TRUE);
        $enamabrg           = $this->input->post('enamabrg', TRUE);
        // $edeskripsi         = $this->input->post('edeskripsi', TRUE);
        // $isupplier          = $this->input->post('isupplier', TRUE);
        // $igroupbrg          = $this->input->post('igroupbrg', TRUE);
        // $npanjang           = $this->input->post('npanjang', TRUE);
        // $nlebar             = $this->input->post('nlebar', TRUE);
        // $ntinggi            = $this->input->post('ntinggi', TRUE);
        // $nberat             = $this->input->post('nberat', TRUE);
        // $isatuanberat       = $this->input->post('isatuanberat', TRUE);
        // $isatuanukuran      = $this->input->post('isatuanukuran', TRUE);
        // $ibrand             = $this->input->post('ibrand', TRUE);
        // $istyle             = $this->input->post('istyle', TRUE);
        // $istatusproduksi    = $this->input->post('istatusproduksi', TRUE);
        // $idivisi           = $this->input->post('idivisi', TRUE);
        // $dregister          = $this->input->post('dregister', TRUE);
        // if($dregister){
        //          $tmp   = explode('-', $dregister);
        //          $day   = $tmp[0];
        //          $month = $tmp[1];
        //          $year  = $tmp[2];
        //          $dateregister = $year.'-'.$month.'-'.$day;
        // }
        // if($npanjang == '' || $nlebar == '' ||  $ntinggi == '' ||  $nberat == ''){
        //     $npanjang       = 0;
        //     $nlebar         = 0;
        //     $ntinggi        = 0;
        //     $nberat         = 0;
        // }

        // if($istatusproduksi == ''){
        //     $istatusproduksi = null;
        // }

        // if($ibrand == ''){
        //     $ibrand = null;
        // }

        // if($istyle == ''){
        //     $istyle = null;
        // }

        // if($isupplier == ''){
        //     $isupplier = null;
        // }

        // $id_parent = $this->input->post('id_parent');
        $all_id_material_bisbisan = $this->input->post('all_id_material_bisbisan');

        if ($id != ''){
            $this->db->trans_begin();
            $this->mmaster->update($id, $ikodebrg, $enamabrg);

            if ($all_id_material_bisbisan != null) {
                $this->mmaster->update_child($id, $all_id_material_bisbisan);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$ikodebrg);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $ikodebrg
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);
    }


    public function view(){

        $id         = $this->uri->segment(4);
        $ikodeukuran    = $this->uri->segment('4');
        $idcompany      = $this->session->userdata('id_company');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $this->mmaster->cek_data($ikodeukuran,$idcompany)->row(),
            'detail'            => $this->mmaster->cek_data_detail($id, $idcompany),
            'bisbisan'          => $this->mmaster->cek_data_detail_bisbisan($id, $idcompany),
            'all_material_bisbisan' => $this->mmaster->get_all_material_bisbisan($id)
        );
        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function get_list_kain_utama()
    {
        $filter = [];
        $q = $this->input->get('q');
        $id_company  = $this->session->userdata('id_company');
        $query = $this->mmaster->get_list_kain_utama($q, $id_company);
        if ($query->num_rows()>0) {
            foreach($query->result() as $row){
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => "$row->i_material - $row->e_material_name",
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function get_list_bisbisan()
    {
        $filter = [];
        $q = $this->input->get('q');
        $id_company  = $this->session->userdata('id_company');
        $query = $this->mmaster->get_list_bisbisan($q, $id_company);
        if ($query->num_rows()>0) {
            foreach($query->result() as $row){
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => "$row->i_material - $row->e_material_name",
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data",
            );
        }
        echo json_encode($filter);
    }

    public function download_template()
    {
        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN],
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );


        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'  => 'Calibri',
                    'bold'  => false,
                    'italic' => false,
                    'size'  => 10
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);
        foreach (range('B', 'K') as $columnID) {
            $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Template Upload Master Ukuran Bis-bisan')
            ->setCellValue('A2', 'Cara Pengisian: ')
            ->setCellValue('A3', '* Format angka tanpa tanda titik (.) / koma (,) contoh: 123500');

        $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A7', 'No')
            ->setCellValue('B7', 'Kode Material')
            ->setCellValue('C7', 'Nama Jenis Potong')
            ->setCellValue('D7', 'Ukuran Bisbisan')
            ->setCellValue('E7', 'Lebar Kain')
            ->setCellValue('F7', '% Hilang Lebar Kain')
            ->setCellValue('G7', 'Lebar Kain Jadi')
            ->setCellValue('H7', 'Jumlah Roll')
            ->setCellValue('I7', '% Tambah Panjang Kain')
            ->setCellValue('J7', 'Panjang Bisbisan')
            ->setCellValue('K7', 'Panjang Bisbisan per 1m');

        /** formatting cells */
        $spreadsheet->getActiveSheet()->getStyle("A8:C999")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
        $spreadsheet->getActiveSheet()->getStyle("D8:K999")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);


        /** kasih contoh */
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A8', '')
            ->setCellValue('B8', 'JKK1316')
            ->setCellValue('C8', 'Serong')
            ->setCellValue('D8', '2.2')
            ->setCellValue('E8', '140')
            ->setCellValue('F8', '32')
            ->setCellValue('G8', '95.2')
            ->setCellValue('H8', '43.27272727')
            ->setCellValue('I8', '44')
            ->setCellValue('J8', '1.44')
            ->setCellValue('K8', '62.31272727');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A9', '')
            ->setCellValue('B9', 'COB63131')
            ->setCellValue('C9', 'Lurus')
            ->setCellValue('D9', '2')
            ->setCellValue('E9', '140')
            ->setCellValue('F9', '0')
            ->setCellValue('G9', '140')
            ->setCellValue('H9', '70')
            ->setCellValue('I9', '0')
            ->setCellValue('J9', '1')
            ->setCellValue('K9', '70');

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:K7');

        $jenis_potong_agg = $this->mmaster->get_jenis_potong_agg();

        $validation = $spreadsheet->getActiveSheet()->getCell('C8')->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowDropDown(true);
        $validation->setFormula1('"'.$jenis_potong_agg.'"');

        $spreadsheet->getActiveSheet()->setDataValidation('C8:C999', $validation);

        $spreadsheet->getActiveSheet()->getStyle('F8:K999')
            ->getProtection()
            ->setLocked(Protection::PROTECTION_PROTECTED);


        // ================= PROTECT SHEET =================
        $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');

        // Unlock kolom A sampai E
        $spreadsheet->getActiveSheet()->getStyle('A8:E999')
            ->getProtection()
            ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);

        /** sheet material sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Material");

        $sheet
            ->setActiveSheetIndex(1)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Kode Material")
            ->setCellValue("C1", "Nama Material");

        foreach (range('A', 'C') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_material($this->session->userdata('id_company'));
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A" . $kolom, $kolom -1)
                    ->setCellValue("B" . $kolom, $row->i_material)
                    ->setCellValue("C" . $kolom, $row->e_material_name);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet material */

        /** sheet jenis potong sebagai referensi */
        $sheet = $spreadsheet;
        $sheet
            ->createSheet()
            ->setTitle("Jenis Potong");

        $sheet
            ->setActiveSheetIndex(2)
            ->setCellValue("A1", "No")
            ->setCellValue("B1", "Nama Jenis Potong")
            ->setCellValue("C1", "% Hilang Lebar")
            ->setCellValue("D1", "% Tambah Panjang");

        foreach (range('A', 'D') as $columnID) {
            $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $query = $this->mmaster->get_list_jenis_potong($this->session->userdata('id_company'));
        if ($query->num_rows() > 0) {
            $kolom = 2;
            foreach ($query->result() as $row) {
                $sheet
                    ->setActiveSheetIndex(2)
                    ->setCellValue("A" . $kolom, $kolom -1)
                    ->setCellValue("B" . $kolom, $row->e_jenis_potong)
                    ->setCellValue("C" . $kolom, $row->n_hilang_lebar)
                    ->setCellValue("D" . $kolom, $row->n_tambah_panjang);

                $kolom++;
            }

            $sheet->getActiveSheet()->getProtection()->setSheet(true);
            $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        }
        /** sheet jenis potong */

        /** kembali ke sheet awal */
        $sheet->setActiveSheetIndex(0);
        $sheet->getActiveSheet()->setSelectedCell("A1");

        for ($row = 8; $row <= 999; $row++) {
            // Luas = Panjang × Lebar
            $sheet->getActiveSheet()->setCellValue('F'.$row, "=IF(AND(ISBLANK(D$row),ISBLANK(E$row)),\"\",VLOOKUP(\$C$row,'Jenis Potong'!\$B\$2:\$D\$50,2,FALSE))");

            $sheet->getActiveSheet()->setCellValue('G'.$row, "=IF(AND(ISBLANK(D$row),ISBLANK(E$row)),\"\",IF(F$row=0,E$row,(E$row-(E$row*F$row/50))))");
            $sheet->getActiveSheet()->setCellValue('H'.$row, "=IF(AND(ISBLANK(D$row),ISBLANK(G$row)),\"\",G$row/D$row)");

            $sheet->getActiveSheet()->setCellValue('I'.$row, "=IF(AND(ISBLANK(D$row),ISBLANK(E$row)),\"\",VLOOKUP(\$C$row,'Jenis Potong'!\$B\$2:\$D\$50,3,FALSE))");

            $sheet->getActiveSheet()->setCellValue('J'.$row, "=IF(AND(ISBLANK(D$row),ISBLANK(E$row)),\"\",IF(I$row=0,1,(1+(1*I$row/50))))");
            $sheet->getActiveSheet()->setCellValue('K'.$row, "=IF(AND(ISBLANK(D$row),ISBLANK(E$row)),\"\",J$row/H$row)");
        }

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Template_ukuran_bisbisan.xlsx";
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();

        $data = array(
            'file' => "data:application/vnd.ms-excel;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
        );

        $response['status'] = 'success';
        $response['data'] = $data;

        die(json_encode($response));
    }

    public function import()
    {
        $tmpFilePath = $_FILES['uploadFile']['tmp_name'];
        $nameFile = $_FILES['uploadFile']['name'];
        $uploaddir = "./export/";

        // buat folder jika belum ada
        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        $uploadFile = $uploaddir . $nameFile;
        if (!move_uploaded_file($tmpFilePath, $uploadFile)) {
            echo json_encode(['status' => false, 'message' => 'Gagal upload file']);
            return;
        }

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($uploadFile);
        $sheet = $spreadsheet->getActiveSheet();
        $data = [];

        // baris data mulai dari baris ke-9 (karena 1-8 judul, header, contoh dll)
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        $data_valid = [];
        $data_invalid = [];
        $duplicate_excel = [];
        for ($n = 10; $n <= $highestRow; $n++) {
            $_data = [
                'i_material' => strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getFormattedValue()),
                'e_jenis_potong' => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getFormattedValue()),
                'n_bisbisan' => strtoupper($spreadsheet->getActiveSheet()->getCell('D' . $n)->getFormattedValue()),
                'v_lebar_kain_awal' => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getFormattedValue()),
                'n_hilang_lebar' => strtoupper($spreadsheet->getActiveSheet()->getCell('F' . $n)->getFormattedValue()),
                'v_lebar_kain_akhir' => strtoupper($spreadsheet->getActiveSheet()->getCell('G' . $n)->getFormattedValue()),
                'v_jumlah_roll' => strtoupper($spreadsheet->getActiveSheet()->getCell('H' . $n)->getFormattedValue()),
                'n_tambah_panjang' => strtoupper($spreadsheet->getActiveSheet()->getCell('I' . $n)->getFormattedValue()),
                'n_panjang_bis' => strtoupper($spreadsheet->getActiveSheet()->getCell('J' . $n)->getFormattedValue()),
                'v_panjang_bis' => strtoupper($spreadsheet->getActiveSheet()->getCell('K' . $n)->getFormattedValue()),
            ];

            if ($_data['i_material'] == '') {
                break;
            }

            $is_item_valid = true;
            /** cek material */
            if ($_data['i_material'] == null || !array_key_exists(trim(strtoupper($_data['i_material'])), $this->data_material)) {
                $_data['errors'] = 'i_material';
                $is_item_valid = false;
            }

            /** cek jenis_potong */
            if ($_data['e_jenis_potong'] == null || !array_key_exists(trim(strtoupper($_data['e_jenis_potong'])), $this->data_jenis_potong)) {
                $_data['errors'] = 'e_jenis_potong';
                $is_item_valid = false;
            }

            /** CHECK DATA DUPLIKAT DI EXCELNYA */
            $key = $_data['i_material'] . '|' . $_data['e_jenis_potong'] . '|' . $_data['n_bisbisan'] . '|' . $_data['n_panjang_bis'] . '|' . $_data['v_panjang_bis'];
            if (isset($duplicate_excel[$key])) {
                $_data['errors'] = 'duplicate';
                $is_item_valid = false;
            } else {
                $duplicate_excel[$key] = true;
            }

            if ($is_item_valid) {
                $data_valid[] = $_data;
            } else {
                $data_invalid[] = $_data;
            }
        }

        /* $count_before = count($data_valid) + count($data_invalid);

        $data_valid = $this->remove_duplicate($data_valid);
        $data_invalid = $this->remove_duplicate($data_invalid);

        $count_after = count($data_valid) + count($data_invalid); */

        $viewdata = [
            'folder' => $this->global['folder'],
            'title' => 'Review Import',
            'title_list' => 'List ' . $this->global['title'],
            'data' => [
                'valid' => $data_valid,
                'invalid' => $data_invalid,
                /* 'count_before' => $count_before,
                'count_after' => $count_after */
            ]
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }

        echo $this->load->view(
            $this->global['folder'].'/vformreview_import',
            $viewdata,
            true
        );
    }

    public function simpan_upload()
    {
        $data = check_role($this->i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $data_valid = [];
        $data_invalid = [];
        $items = $this->input->post('items');
        foreach ($items as $n => $item) {
            $_data = [
                'id_company' => $this->session->userdata('id_company'),
                'i_material' => strtoupper($item['i_material']),
                'e_jenis_potong' => strtoupper($item['e_jenis_potong']),
                'n_bisbisan' => $item['n_bisbisan'],
                'v_lebar_kain_awal' => $item['v_lebar_kain_awal'],
                'n_hilang_lebar' => $item['n_hilang_lebar'],
                'v_lebar_kain_akhir' => $item['v_lebar_kain_akhir'],
                'v_jumlah_roll' => $item['v_jumlah_roll'],
                'n_tambah_panjang' => $item['n_tambah_panjang'],
                'n_panjang_bis' => $item['n_panjang_bis'],
                'v_panjang_bis' => $item['v_panjang_bis']
            ];
            $data_valid[] = $_data;
        }

        if (!empty($data_valid)) {
            $this->db->trans_begin();
            $this->mmaster->simpan_upload($data_valid);
            $this->mmaster->restart_sequence();

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $response['message'] = "Error model";
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Upload Ukuran Bisbisan, Company:' . $this->session->userdata('id_company'));

                $response['status'] = 'success';
                $response['message'] = "Data uploaded successfully!";
                $response['data'] = [
                    'data_valid' => $data_valid,
                    'data_invalid' => $data_invalid
                ];
            }
        } else {
            $response['status'] = 'false';
            $response['message'] = "Data Invalid!";
            $response['data'] = [
                'data_invalid' => $data_invalid
            ];
        }

        echo json_encode($response);
    }

    private function remove_duplicate($data)
    {
        $grouped = [];

        foreach ($data as $row) {

            $key = json_encode([
                $row['i_material'],
                $row['e_jenis_potong'],
                $row['n_bisbisan'],
                $row['n_panjang_bis'],
                $row['v_panjang_bis'],
            ]);

            if (!isset($grouped[$key])) {
                // pertama kali ketemu → simpan semua data
                $grouped[$key] = $row;
                // $grouped[$key]['n_quantity'] = (int) $row['n_quantity'];
            } /* else {
                // kalau sudah ada → tambah quantity
                // $grouped[$key]['n_quantity'] += (int) $row['n_quantity'];
            } */
        }

        // reset index numeric
        $result = array_values($grouped);

        return $result;
    }

}

/* End of file Cform.php */
