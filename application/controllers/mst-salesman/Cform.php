<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010302';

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
        $this->id_company   = $this->session->id_company;

        $this->load->model($this->global['folder'].'/mmaster');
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

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function status()
    {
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

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],               
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE)/* , $this->input->post('area',TRUE) */);
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function cekkodeedit()
    {
        $data = $this->mmaster->cek_kode_edit($this->input->post('kode',TRUE), $this->input->post('kode_old',TRUE)/* , $this->input->post('area',TRUE) */);
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function area(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->area($cari);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->id,  
                'text' => $key->e_area,
            );
        }          
        echo json_encode($filter);
    }

    public function role(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->role($cari);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->i_role,  
                'text' => $key->e_role_name,
            );
        }          
        echo json_encode($filter);
    }

    public function salesman_upline(){
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $id = $this->input->get('id');
        $data = $this->mmaster->salesman_upline($cari, $id);
        foreach($data->result() as  $key){
                $filter[] = array(
                'id'   => $key->id,  
                'text' => $key->e_sales . ' - [' . $key->e_role_name . ']',
            );
        }          
        echo json_encode($filter);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $isales    = $this->input->post('isales', TRUE);
        $esales    = $this->input->post('esales', TRUE); 
        $iarea     = $this->input->post('iarea', TRUE);
        $irole     = $this->input->post('irole', TRUE);
        $isalesman_upline     = $this->input->post('isalesman_upline', TRUE);
        $ekota     = $this->input->post('ekota', TRUE); 
        $etelepon  = $this->input->post('etelepon', TRUE); 
        $ealamat   = $this->input->post('ealamat', TRUE);
        $ekodepos  = $this->input->post('ekodepos', TRUE);           
        $id        = $this->mmaster->runningid();

        if ($isales != '' && $esales != ''){
            $cekada = $this->mmaster->cek_data($id);
            if($cekada->num_rows() > 0){
                $data = array(
                    'sukses' => false
                );
            }else{
                $this->db->trans_begin();
                $this->mmaster->insert($id, $isales, $esales, $iarea, $irole, $isalesman_upline, $ekota, $ealamat, $ekodepos, $etelepon);
                if($this->db->trans_status() === False){
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                    );
                }else{
                    $this->db->trans_commit();
                    $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$isales);
                    $data = array(
                        'sukses'  => true,
                        'kode'    => $isales
                    );
                }
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->cek_datas($id)->row(),

        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id        = $this->input->post('id', TRUE);
        $isales    = $this->input->post('isales', TRUE);
        $esales    = $this->input->post('esales', TRUE); 
        $iarea     = $this->input->post('iarea', TRUE);
        $irole     = $this->input->post('irole', TRUE);
        $isalesman_upline  = $this->input->post('isalesman_upline', TRUE);
        $ekota     = $this->input->post('ekota', TRUE); 
        $etelepon  = $this->input->post('etelepon', TRUE); 
        $ealamat   = $this->input->post('ealamat', TRUE);
        $ekodepos  = $this->input->post('ekodepos', TRUE);

        if ($id != '' && $isales != '' && $esales != ''){            
            $this->db->trans_begin();       
            $this->mmaster->update($id, $isales, $esales, $iarea, $irole, $isalesman_upline, $ekota, $ealamat, $ekodepos, $etelepon);
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$isales);
                $data = array(
                    'sukses' => true,
                    'kode'   => $isales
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

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->cek_datas($id)->row()
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }
    
    public function export()
    {
        $cabang = $this->db->get_where('public.company', ['id' => $this->id_company])->row()->name;

        /** Style And Create New Spreedsheet */
        $spreadsheet = new Spreadsheet();
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'size' => 16
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => false,
                    'italic' => false,
                    'size' => 11
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]
        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name' => 'Arial',
                    'bold' => true,
                    'italic' => false,
                    'size' => 11,
                ],
                'borders' => [
                    'top' => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left' => ['borderStyle' => Border::BORDER_THIN],
                    'right' => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        /** Start Sheet */
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setShowGridlines(false);
        $sheet = $spreadsheet->getActiveSheet();

        $abjad = range('A', 'Z');

        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A1", $cabang)
            ->setCellValue("A2", "Template Salesman")
            ->setCellValue("A3", "");

        $h1 = 1;
        $h2 = 2;
        $h3 = 3;
        $h4 = 4;
        $h5 = 5;
        $h6 = 6;
        $h7 = 7;
        
        $header = [
            'No',
            'Kode Sales',
            'Nama Sales',
            'Area',
            'Role',
            'Salesman Upline',
            'Kota',
            'Alamat'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h3", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h3:" . $abjad[count($header)-1] . $h3);
        $sheet->getStyle("A$h3")->getFont()->setItalic(true);
        $sheet->getStyle("A$h3")->getFont()->setSize(9);

        $sheet->setCellValue("A$h4", "Informasi: Kolom Area diwajibkan copy paste dari sheet Area yang tersedia.");
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Ketentuan : Kolom Upline di isi oleh Kode Sales yang dipilih sebagai upline.");
        $sheet->mergeCells("A$h5:" . $abjad[count($header)-1] . $h5);
        $sheet->getStyle("A$h5")->getFont()->setItalic(true);
        $sheet->getStyle("A$h5")->getFont()->setSize(9);

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->duplicateStyle($sharedStyle3, $abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7);
        $sheet->getStyle($abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FF92D050');

        /* SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $sheet->setCellValue($abjad[$i] . $h7, $header[$i]);
        }
        $sheet->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $sheet->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->setTitle('Template Salesman');
        
        /* SET WIDTH */
        $widths = [5,15,25,25,22,17,15,30];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /** LIST DATA VALIDATION ROLE */
        $role = $this->db->query("select * from tr_salesman_role WHERE f_status = 't' ORDER BY i_role ASC");
        $listRole = [];
        foreach ($role->result() as $r) {
            $listRole[] = $r->i_role . ' ~ ' . str_replace(',', ' ', $r->e_role_name);
        }
        /** LIST DATA VALIDATION ROLE */

        /* CONTOH */
        $x = 8;   
        $y = 48; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            '00',
            'Ramon Tanque (Contoh)',
            '34 ~ JAWA BARAT',
            $listRole[0] ?? '',
            '01',
            'Bandung',
            'Jl. Industri I No.1, Kota Cimahi, Jawa Barat 40234'
        ];

        foreach ($contoh as $i => $val) {
            $sheet->setCellValue($abjad[$i] . $x, $val);
        }

        /* STYLE ISI */
        $sheet->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);

        /** CONTOH WARNA KUNING */
        $sheet->getStyle($abjad[0] . $x . ":" . $abjad[count($header) - 1] . $x)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        /** FORMAT DI UBAH TEXT */
        $sheet->getStyle($abjad[1] . $x . ":" . $abjad[count($header) - 1] . $y)
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        /** DATA VALIDATION KOLOM JENIS ROLE */ 
        $formulaRole = '"' . implode(',', $listRole) . '"';
        
        $validation = $sheet->getCell("$abjad[4]$x")->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Salah');
        $validation->setError('Harus pilih dari daftar.');
        $validation->setPromptTitle('Pilih Role');
        $validation->setPrompt('Silakan pilih dari dropdown.');
        $validation->setFormula1($formulaRole);

        for ($i = $x; $i <= $y; $i++) {
            $sheet->getCell("$abjad[4]$i")->setDataValidation(clone $validation);
        }
        /** DATA VALIDATION KOLOM JENIS ROLE */

        /** SHEET 2 AREA */
        $sheetArea = $spreadsheet->createSheet();
        $sheetArea->setTitle('Area');

        /* TITLE */
        $sheetArea->setCellValue('A1', 'DAFTAR AREA');
        $sheetArea->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetArea->setCellValue('A3', 'LIST AREA');

        /* QUERY */
        $area = $this->db->query("
            select concat(id, ' ~ ', e_area) as e_area from tr_area where $this->id_company = any(id_company) and f_status is true
        ");

        /* DATA */
        $rowArea = 4;
        foreach ($area->result() as $r) {
            $sheetArea->setCellValueExplicit(
                "A$rowArea",
                $r->e_area,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowArea++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowArea > 4) {

            $sheetArea->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowArea-1)
            );

            $sheetArea->getStyle("A4:A" . ($rowArea-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetArea->getStyle('A3:A3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetArea->getStyle('A3:A3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetArea->getColumnDimension('A')->setWidth(50);

        /** KUNCI */
        $protection = $sheetArea->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 AREA */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_Salesman.xls";

        $writer = new Xls($spreadsheet);
        header('Content-Type: application/vnd.ms-excel');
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

        // TAMPUNG SALES KE ARRAY
        $list_sales = [];
        for ($row = 9; $row <= $highestRow; $row++) {

            $i_sales = trim($sheet->getCell("B$row")->getFormattedValue());
            $e_sales = trim($sheet->getCell("C$row")->getFormattedValue());

            if ($i_sales != '' && $e_sales != '') {
                $list_sales[$i_sales] = $e_sales;
            }
        }

        for ($row = 9; $row <= $highestRow; $row++) {

            $f_valid = 't';
            $keterangan = 'Valid';
        
            $i_sales            = trim($sheet->getCell("B$row")->getValue());
            $e_sales            = trim($sheet->getCell("C$row")->getValue());
            $area               = trim($sheet->getCell("D$row")->getValue());
            $role               = trim($sheet->getCell("E$row")->getValue());
            $upline             = trim($sheet->getCell("F$row")->getValue());
            $kota               = trim($sheet->getCell("G$row")->getValue());
            $alamat             = trim($sheet->getCell("H$row")->getValue());

            if ($i_sales == '' && $e_sales == '' && $area == '' && $role == '') continue;
        
            /* ================= CHECK DUPLIKAT ================= */
            
            if ($i_sales != '') {

                $check = $this->db->query("
                    select 1
                    from tr_salesman
                    where i_sales = ?
                    and id_company = ?
                ", [$i_sales, $this->id_company]);

                if ($check->num_rows() > 0) {
                    $f_valid = 'f';
                    $keterangan = 'Kode Sudah Terdafar';
                }
            } else {
                $f_valid = 'f';
                $keterangan = 'Kode Tidak Ditemukan';
            }

            /** VALIDASI NAMA SALES */
            if ($e_sales == '') {
                $f_valid = 'f';
                $keterangan = 'Nama Sales Tidak Ditemukan';
            }

            /** VALIDASI AREA */
            $id_area = null;
            if ($area != '') {

                $areas = explode(' ~ ', $area);
                $id_area = trim($areas[0] ?? '');
                
                // CEK ADA AREA NYA ATAU ENGGAK DI DATABASE
                $cekArea = $this->db->query("
                    select 1 
                    from tr_area 
                    where id = ? 
                    and ? = any(id_company)
                ", [$id_area, $this->id_company]);
                
                if ($cekArea->num_rows() <= 0) {
                    $f_valid = 'f';
                    $keterangan = 'Area Tidak Sesuai';
                }
            } else {
                $f_valid = 'f';
                $keterangan = 'Area Tidak Ditemukan';
            }

            /** VALIDASI ROLE */
            $i_role = null;
            if ($role != '') {

                $roles = explode(' ~ ', $role);
                $i_role = trim($roles[0] ?? '');
                
                // CEK ADA ROLE NYA ATAU ENGGAK DI DATABASE
                $cekRole = $this->db->query("
                    select 1 
                    from tr_salesman_role 
                    where i_role = ?
                ", [$i_role]);
                
                if ($cekRole->num_rows() <= 0) {
                    $f_valid = 'f';
                    $keterangan = 'Role Tidak Sesuai';
                }
            } else {
                $f_valid = 'f';
                $keterangan = 'Role Tidak Ditemukan';
            }

            /** CHECK UPLINE */
            $e_upline_name = '';
            if ($upline != '') {

                $checkUpline = $this->db->query("
                    select i_sales, e_sales 
                    from tr_salesman 
                    where i_sales = ?
                    and id_company = ?
                ", [$upline, $this->id_company]);

                if ($checkUpline->num_rows() <= 0) {

                    /** CEK DI EXCEL DATA EXCEL YANG DI TAMPUNG KE ARRAY */
                    if (isset($list_sales[$upline])) {
                        $e_upline_name = $upline.' - '.$list_sales[$upline];
                    } else {
                        $f_valid = 'f';
                        $keterangan = 'Kode Sales Upline Tidak Ditemukan';
                    }
                } else {
                    $e_upline = $checkUpline->row()->e_sales;
                    $e_upline_name = $upline.' - '.$e_upline;
                }
            }
        
            /* ================= SIMPAN KE ARRAY ================= */
        
            $data[] = [
                'row'           => $row,
                'i_sales'       => $i_sales,
                'e_sales'       => $e_sales,
                'area'          => $area,
                'id_area'       => $id_area,
                'role'          => $role,
                'i_role'        => $i_role,
                'upline'        => $upline,
                'e_upline_name' => $e_upline_name,
                'kota'          => $kota,
                'alamat'        => $alamat,
                'f_valid'       => $f_valid,
                'keterangan'    => $keterangan
            ];
        }

        $viewdata = [
            'folder'        => $this->global['folder'],
            'title'         => 'Review Import',
            'title_list'    => 'List ' . $this->global['title'],
            'rows'          => $data
        ];

        if (file_exists($uploadFile)) {
            unlink($uploadFile);
        }
    
        echo $this->load->view(
            $this->global['folder'].'/vformreviewexport',
            $viewdata,
            true
        );
    }

    public function actUpload()
    {
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $f_valid        = $this->input->post('f_valid');
        $i_sales        = $this->input->post('i_sales');
        $e_sales        = $this->input->post('e_sales');
        $id_area        = $this->input->post('id_area');
        $i_role         = $this->input->post('i_role');
        $upline         = $this->input->post('upline');
        $kota           = $this->input->post('kota');
        $alamat         = $this->input->post('alamat');
        
        $this->db->trans_begin();
    
        foreach ($i_sales as $i => $kode) {

            if ($f_valid[$i] != 't') continue;

            $id_salesman_upline = null;

            if (!empty($upline[$i])) {
                $id_upline_db = $this->db->query("select id from tr_salesman where i_sales = '$upline[$i]' and id_company = $this->id_company");
                if ($id_upline_db->num_rows() > 0) {
                    $id_salesman_upline = $id_upline_db->row()->id;
                }
            }
    
            $insert = [
                'i_sales'       => $kode,
                'e_sales'       => $e_sales[$i],
                'id_area'       => $id_area[$i],
                'i_role'        => $i_role[$i],
                'id_salesman_upline' => $id_salesman_upline,
                'e_kota'        => $kota[$i],
                'e_alamat'      => $alamat[$i],
                'id_company'    => $this->id_company,
                'd_entry'       => 'now()'
            ];
            $this->db->insert('tr_salesman', $insert);
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Salesman Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Salesman Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }
}

/* End of file Cform.php */