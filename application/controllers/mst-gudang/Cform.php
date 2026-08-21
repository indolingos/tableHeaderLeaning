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
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2010402';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->id_company = $this->session->userdata('id_company');
        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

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
        echo $this->mmaster->data($this->i_menu,$this->global['folder']);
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

    public function cekkode()
    {
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function cekpusat()
    {
        $id = $this->input->post('id');
        $data = $this->mmaster->cek_pusat($id);
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function group()
    {
        $data = $this->mmaster->get_group($this->input->post('kode',TRUE),$this->input->post('head',TRUE));
        if ($data!='') {
            echo json_encode($data);
        }else{
            echo json_encode(null);
        }
    }

    public function bagian()
    {
        $filter = [];
        //$lokasi = $this->input->get('lokasi');
            $data = $this->mmaster->get_bagian($this->input->get('q'));
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->head,  
                    'text' => $key->head,
                );
            }
            echo json_encode($filter);
    }

    public function jenis()
    {
        $filter = [];
        $head = $this->input->get('head');
            $data = $this->mmaster->get_jenisgudang($this->input->get('q'),$head);
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->i_type,  
                    'text' => $key->e_type_name,
                );
            }
            echo json_encode($filter);
    }

    public function kelompok()
    {
        $filter = [];
        if ($this->input->get('igroup')!='') {
            $data = $this->mmaster->get_kelompok($this->input->get('q'),$this->input->get('igroup'));
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->i_kode_kelompok,  
                    'text' => $key->e_nama_kelompok,
                );
            }
            echo json_encode($filter);
        }else{            
            echo json_encode($filter);
        }
    }

    public function area()
    {
        $filter = [];
        $data = $this->mmaster->get_area($this->input->get('q'));
        foreach($data->result() as $key){
            $filter[] = array(
                'id'   => $key->id,  
                'text' => $key->e_area,
            );
        }
        echo json_encode($filter);
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'lokasigudang'  => $this->mmaster->get_lokasigudang()->result(),
            'jahit'         => $this->db->get('tr_kategori_jahit'),
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $ikode     = $this->input->post('ikode', TRUE);
        $enama     = $this->input->post('enama', TRUE);
        $ilokasi   = $this->input->post('ilokasi', TRUE);
        $ijenis    = $this->input->post('ijenis', TRUE);
        $f_pameran    = $this->input->post('f_pameran', TRUE);
        $f_pusat    = $this->input->post('f_pusat', TRUE);
        $jenis_bagian    = $this->input->post('jenis_bagian', TRUE);
        $inter_exter    = $this->input->post('inter_exter', TRUE);

        if ($f_pameran == NULL) {
            $f_pameran = 'f';
        }

        if ($f_pusat == NULL) {
            $f_pusat = 'f';
        }
        
        if ($ikode != '' && $enama != '' && $ilokasi != '' && $ijenis != ''){
            $cekada = $this->mmaster->cek_kode($ikode);
            if($cekada->num_rows() > 0){
                $data = array(
                    'sukses' => false
                );
            }else{
                $this->db->trans_begin();
                $id = $this->mmaster->insert($ikode,$enama,$ilokasi,$ijenis,$jenis_bagian,$inter_exter,$f_pusat,$f_pameran);
                if ($this->input->post('ikelompok', TRUE) != NULL) {
                    foreach ($this->input->post('ikelompok', TRUE) as $key) {
                        $ikelompok = $key;
                        $this->mmaster->insertdetail($ikode,$ikelompok);
                    }
                } 
                if ($this->input->post('iarea', TRUE) != NULL) {
                    foreach ($this->input->post('iarea', TRUE) as $key) {
                        $iarea = $key;
                        $this->mmaster->insertdetailarea($id,$iarea);
                    }
                } 
                
                if($this->db->trans_status() === False){
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                    );
                }else{
                    $this->db->trans_commit();
                    $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$ikode);
                    $data = array(
                        'sukses'  => true,
                        'kode'    => $ikode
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

        $id     = $this->uri->segment(4);
        $kode   = $this->uri->segment(5);

        $data   = $this->mmaster->cek_data($id)->row();

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $data,
            'jenisgudang'   => $this->mmaster->get_jenis($data->i_type)->row_array(),
            'lokasigudang'  => $this->mmaster->get_lokasigudang()->result(),
            'detail'        => $this->mmaster->get_detailbagian($kode)->result(),
            'detailarea'    => $this->mmaster->get_detailbagianarea($id)->result(),
            'jahit'         => $this->db->get('tr_kategori_jahit'),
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
        $ikode     = $this->input->post('ikode', TRUE);
        $enama     = $this->input->post('enama', TRUE);       
        $ilokasi   = $this->input->post('ilokasi', TRUE);
        $ijenis    = $this->input->post('ijenis', TRUE);
        $f_pameran  = $this->input->post('f_pameran', TRUE);
        $f_pusat    = $this->input->post('f_pusat', TRUE);

        if ($f_pameran == null) {
            $f_pameran = 'f';
        }
        
        if ($f_pusat == null) {
            $is_pusat = $this->mmaster->is_pusat($ilokasi);
            $f_pusat = $is_pusat;
        }

        $jenis_bagian    = $this->input->post('jenis_bagian', TRUE);    
        $inter_exter    = $this->input->post('inter_exter', TRUE);
        $jml       = $this->input->post('jml', TRUE);    

        if ($id != '' && $ikode != '' && $enama != ''  && $ilokasi != '' && $ijenis != ''){
            $this->db->trans_begin();
            $this->mmaster->update($id,$ikode,$enama,$ilokasi,$ijenis,$jenis_bagian,$inter_exter,$f_pusat,$f_pameran);
            $this->mmaster->deletedetail($ikode);
            $this->mmaster->deletedetailarea($id);
            if ($this->input->post('ikelompok', TRUE) != NULL) {
                foreach ($this->input->post('ikelompok', TRUE) as $key) {
                    $ikelompok = $key;
                    $this->mmaster->insertdetail($ikode,$ikelompok);
                }
            }
            if ($this->input->post('iarea', TRUE) != NULL) {
                foreach ($this->input->post('iarea', TRUE) as $key) {
                    $iarea = $key;
                    $this->mmaster->insertdetailarea($id,$iarea);
                }
            }
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Update Data '.$this->global['title'].' Kode : '.$ikode);
                $data = array(
                    'sukses' => true,
                    'kode'   => $ikode
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function view()
    {

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id     = $this->uri->segment(4);
        $kode   = $this->uri->segment(5);

        $data   = $this->mmaster->cek_data($id)->row();

        $query = $this->db->query("SELECT a.*, c.e_departement_name, b.e_type_name, d.e_lokasi_name FROM tr_bagian a
        INNER JOIN tr_type b ON (a.i_type = b.i_type)
        INNER JOIN public.tr_departement c ON (c.i_departement = b.i_departement)
        INNER JOIN tr_lokasi d ON (d.i_lokasi = a.i_lokasi AND a.id_company = d.id_company) WHERE a.id = '$id' ");

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $data,
            'jenisgudang'   => $this->mmaster->get_jenis($data->i_type)->row_array(),
            'lokasigudang'  => $this->mmaster->get_lokasigudang()->result(),
            'detail'        => $this->mmaster->get_detailbagian($kode)->result(),
            'detailarea'    => $this->mmaster->get_detailbagianarea($id)->result(),
            'jahit'         => $this->db->get('tr_kategori_jahit'),
            'department'    => $this->db->get_where('public.tr_departement', ['f_status'=>'t']),
            'isi'           => $query->row(),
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
            ->setCellValue("A2", "Template Lokasi Bagian")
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
            'Kode Unit',
            'Nama Unit Kerja',
            'Lokasi',
            'Sub Bagian',
            'Jenis Gudang'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h3", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h3:" . $abjad[count($header)-1] . $h3);
        $sheet->getStyle("A$h3")->getFont()->setItalic(true);
        $sheet->getStyle("A$h3")->getFont()->setSize(9);

        $sheet->setCellValue("A$h4", "Informasi: Standar Kode terdiri dari 5 (lima) kombinasi huruf dan atau angka (Contoh : ABCDE atau GD101 atau 94231)");
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Ketentuan: Kolom Lokasi dan Sub Bagian diwajibkan copy paste dari sheet Lokasi dan Sub Bagian yang tersedia.");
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
        $sheet->setTitle('Template Sub Bagian');
        
        /* SET WIDTH */
        $widths = [5,15,30,25,25,25];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /* CONTOH */
        $x = 8;   
        $y = 48; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            'GDJD05',
            'GUDANG PUSAT',
            '00 ~ PUSAT',
            '04 ~ GUDANG JADI',
            'Gudang Pusat'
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

        /** FORMAT TANGGAL DI UBAH TEXT */
        $sheet->getStyle("$abjad[1]$x:$abjad[3]$y")
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        /** SHEET 2 LOKASI */
        $sheetLokasi = $spreadsheet->createSheet();
        $sheetLokasi->setTitle('Lokasi');

        /* TITLE */
        $sheetLokasi->setCellValue('A1', 'DAFTAR LOKASI');
        $sheetLokasi->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetLokasi->setCellValue('A3', 'LIST LOKASI');

        /* QUERY */
        $lokasi = $this->mmaster->get_lokasigudang()->result();

        /* DATA */
        $rowLokasi = 4;
        foreach ($lokasi as $r) {
            $sheetLokasi->setCellValueExplicit(
                "A$rowLokasi",
                $r->i_lokasi . ' ~ ' . $r->e_lokasi_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowLokasi++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowLokasi > 4) {

            $sheetLokasi->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowLokasi-1)
            );

            $sheetLokasi->getStyle("A4:A" . ($rowLokasi-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetLokasi->getStyle('A3:A3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetLokasi->getStyle('A3:A3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetLokasi->getColumnDimension('A')->setWidth(50);

        /** KUNCI */
        $protection = $sheetLokasi->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 LOKASI */

        /** SHEET 3 SUB BAGIAN */
        $sheetSubBagian = $spreadsheet->createSheet();
        $sheetSubBagian->setTitle('Sub Bagian');

        /* TITLE */
        $sheetSubBagian->setCellValue('A1', 'DAFTAR SUB BAGIAN');
        $sheetSubBagian->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetSubBagian->setCellValue('A3', 'LIST SUB BAGIAN');

        /* QUERY */
        $subBagian = $this->db->query("
            SELECT DISTINCT a.i_type, a.e_type_name FROM tr_type a
        ");

        /* DATA */
        $rowSubBagian = 4;
        foreach ($subBagian->result() as $r) {
            $sheetSubBagian->setCellValueExplicit(
                "A$rowSubBagian",
                $r->i_type . ' ~ ' . $r->e_type_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowSubBagian++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowSubBagian > 4) {

            $sheetSubBagian->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowSubBagian-1)
            );

            $sheetSubBagian->getStyle("A4:A" . ($rowSubBagian-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetSubBagian->getStyle('A3:A3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetSubBagian->getStyle('A3:A3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetSubBagian->getColumnDimension('A')->setWidth(40);

        /** KUNCI */
        $protection = $sheetSubBagian->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 3 SUB BAGIAN */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_SubBagian.xls";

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

        for ($row = 9; $row <= $highestRow; $row++) {

            $f_valid = 't';
        
            $i_kode       = trim($sheet->getCell("B$row")->getValue());
            $e_bagian_name  = trim($sheet->getCell("C$row")->getValue());
            $lokasi  = trim($sheet->getCell("D$row")->getValue());
            $subBagian  = trim($sheet->getCell("E$row")->getValue());
            $jenisGudang  = trim($sheet->getCell("F$row")->getValue());

            if ($i_kode == '' && $e_bagian_name == '' && $lokasi == '' && $subBagian == '') continue;
        
            /* ================= CHECK DUPLIKAT ================= */
            
            if ($i_kode != '') {

                $check = $this->db->query("
                    select 1
                    from tr_bagian
                    where i_bagian = ?
                    and id_company = ?
                ", [$i_kode, $this->id_company]);

                if ($check->num_rows() > 0) {
                    $f_valid = 'f';
                }
            } else {
                $f_valid = 'f';
            }

            if ($e_bagian_name == '') {
                $f_valid = 'f';
            }

            $i_lokasi = null;
            if ($lokasi != '') {

                $lokasis = explode(' ~ ', $lokasi);
                $i_lokasi = trim($lokasis[0] ?? '');
            } else {
                $f_valid = 'f';
            }

            $i_subBagian = null;
            if ($subBagian != '') {

                $subBagians = explode(' ~ ', $subBagian);
                $i_subBagian = trim($subBagians[0] ?? '');
            } else {
                $f_valid = 'f';
            }
        
            /* ================= SIMPAN KE ARRAY ================= */
        
            $data[] = [
                'row'           => $row,
                'i_kode'        => $i_kode,
                'e_bagian_name' => $e_bagian_name,
                'i_lokasi'      => $i_lokasi,
                'lokasi'        => $lokasi,
                'i_subBagian'   => $i_subBagian,
                'subBagian'     => $subBagian,
                'jenisGudang'   => $jenisGudang,
                'f_valid'       => $f_valid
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
        $i_kode       = $this->input->post('i_kode');
        $e_bagian_name  = $this->input->post('e_bagian_name');
        $i_lokasi  = $this->input->post('i_lokasi');
        $i_subBagian  = $this->input->post('i_subBagian');
        $jenisGudang  = $this->input->post('jenisGudang');
        
        $this->db->trans_begin();
    
        foreach ($i_kode as $i => $harga) {

            if ($f_valid[$i] != 't') continue;
    
            $insert = [
                'i_bagian'          => $i_kode[$i],
                'e_bagian_name'     => $e_bagian_name[$i],
                'i_lokasi'          => $i_lokasi[$i],
                'i_type'            => $i_subBagian[$i],
                'id_company'        => $this->id_company,
                'e_jenis_bagian'    => $jenisGudang[$i]
            ];
            $this->db->insert('tr_bagian', $insert);
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Sub Bagian Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Sub Bagian Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }
}

/* End of file Cform.php */