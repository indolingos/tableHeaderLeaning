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
    public $i_menu = '2010406';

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

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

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

        $id_bagian = $this->input->post('id_bagian', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);
        
        if ($id_bagian != null && $id_supplier != null){
            $this->db->trans_begin();
            $this->mmaster->insert($this->id_company, $id_bagian, $id_supplier);                
            
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$id_bagian);
                $data = array(
                    'sukses'  => true,
                    'kode'    => $id_bagian
                );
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

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $this->mmaster->get_data($id)->row(),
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

        $id = $this->input->post('id', TRUE); 
        $id_bagian = $this->input->post('id_bagian', TRUE);
        $id_supplier = $this->input->post('id_supplier', TRUE);

        if ($id != null && $id_bagian != null && $id_supplier != null){
            $this->db->trans_begin();
            $this->mmaster->update($id, $this->id_company, $id_bagian, $id_supplier);                
            
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$id_bagian);
                $data = array(
                    'sukses'  => true,
                    'kode'    => $id_bagian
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

        $data = array(
            'folder' => $this->global['folder'],
            'title' => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data' => $this->mmaster->get_data($id)->row(),
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function get_list_company()
    {
        $response = [
            'id'   => null,
            'text' => "Tidak Ada Data",
        ];
        
        $q = str_replace("'", "", $this->input->get('q'));
        $query = $this->mmaster->get_list_company($this->id_company, $q);
        if ($query->num_rows() > 0) {
            $response = [];
            foreach ($query->result() as  $row) {
                $response[] = array(
                    'id'   => $row->id,
                    'text' => $row->name,
                );
            }
        } 
        echo json_encode($response);
    }

    public function get_list_bagian()
    {
        $response = [
            'id'   => null,
            'text' => "Tidak Ada Data",
        ];

        $id_company = $this->input->get('id_company_tujuan');
        $q = str_replace("'", "", $this->input->get('q'));

        $data = $this->mmaster->get_list_bagian($id_company=null, $q);
        if ($data->num_rows() > 0) {
            $response = [];
            foreach ($data->result() as  $row) {
                $response[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_bagian . ' / ' . $row->e_bagian_name . ' / ' . $row->e_type_makloon_name,
                    'name' => $row->e_company_name
                );
            }
        } 
        echo json_encode($response);
    }

    public function get_list_supplier()
    {
        $response = [
            'id'   => null,
            'text' => "Tidak Ada Data",
        ];
        
        $id_bagian = $this->input->get('id_bagian');
        $q = str_replace("'", "", $this->input->get('q'));

        if ($id_bagian == null) {
            $response['text'] = 'Pilih Bagian';
            echo json_encode([$response]); return;
        }

        $data   = $this->mmaster->get_list_supplier($this->id_company, $id_bagian, $q);
        if ($data->num_rows() > 0) {
            $response = [];
            foreach ($data->result() as  $row) {
                $response[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_supplier . ' - ' . $row->e_supplier_name,
                    'userdata' => $row
                );
            }
        }
        
        echo json_encode($response);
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
            ->setCellValue("A2", "Template Link Supplier")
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
            'Perusahaan / Kode / Bagian / Jenis makloon',
            'Supplier'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h4", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(9);

        $sheet->setCellValue("A$h5", "Informasi: Kolom Bagian & Supplier Diwajibkan Copy Paste Dari Sheet Bagian & Supplier yang tersedia");
        $sheet->mergeCells("A$h5:" . $abjad[count($header)-1] . $h5);
        $sheet->getStyle("A$h5")->getFont()->setItalic(true);
        $sheet->getStyle("A$h5")->getFont()->setSize(9);

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h3);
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
        $sheet->mergeCells($abjad[0] . $h3 . ":" . $abjad[count($header) - 1] . $h3);
        $sheet->setTitle('Template Link Supplier');
        
        /* SET WIDTH */
        $widths = [5,50,30];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /* CONTOH */
        $x = 8;   
        $y = 48; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        $contoh = [
            1,
            '188 ~ KDC145 / 145 - KDC /  JAHIT',
            '00000 ~ INTERNAL'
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

        
        /** SHEET 2 BAGIAN */
        $sheetBagian = $spreadsheet->createSheet();
        $sheetBagian->setTitle('Bagian');

        /* TITLE */
        $sheetBagian->setCellValue('A1', 'DAFTAR BAGIAN');
        $sheetBagian->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetBagian->setCellValue('A3', 'LIST BAGIAN');

        /* QUERY */
        $bagian = $this->mmaster->get_list_bagian($id_company=null, $q = '');

        /* DATA */
        $rowBagian = 4;
        foreach ($bagian->result() as $r) {
            $sheetBagian->setCellValueExplicit(
                "A$rowBagian",
                $r->id . ' ~ ' . $r->i_bagian . ' / ' . $r->e_bagian_name . ' / ' . $r->e_type_makloon_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowBagian++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowBagian > 4) {

            $sheetBagian->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowBagian-1)
            );

            $sheetBagian->getStyle("A4:A" . ($rowBagian-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetBagian->getStyle('A3:A3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetBagian->getStyle('A3:A3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetBagian->getColumnDimension('A')->setWidth(50);

        /** KUNCI */
        $protection = $sheetBagian->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 BAGIAN */


        /** SHEET 3 SUPPLIER */
        $sheetSupplier = $spreadsheet->createSheet();
        $sheetSupplier->setTitle('Supplier');

        /* TITLE */
        $sheetSupplier->setCellValue('A1', 'DAFTAR SUPPLIER');
        $sheetSupplier->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetSupplier->setCellValue('A3', 'LIST SUPPLIER');

        /* QUERY */
        $supplier = $this->db->query("
            select i_supplier, e_supplier_name from tr_supplier where id_company = $this->id_company and f_status is true order by 1 asc
        ");

        /* DATA */
        $rowSupplier = 4;
        foreach ($supplier->result() as $r) {
            $sheetSupplier->setCellValueExplicit(
                "A$rowSupplier",
                $r->i_supplier . ' ~ ' . $r->e_supplier_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowSupplier++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowSupplier > 4) {

            $sheetSupplier->duplicateStyle(
                $sharedStyle2,
                "A3:A" . ($rowSupplier-1)
            );

            $sheetSupplier->getStyle("A4:A" . ($rowSupplier-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetSupplier->getStyle('A3:A3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');

        $sheetSupplier->getStyle('A3:A3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetSupplier->getColumnDimension('A')->setWidth(40);

        /** KUNCI */
        $protection = $sheetSupplier->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 3 BAGIAN */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template_LinkSupplier.xls";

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
        
            $bagian     = trim($sheet->getCell("B$row")->getValue());
            $supplier   = trim($sheet->getCell("C$row")->getValue());

            if ($bagian == '' && $supplier == '') continue;
        
            /* ================= CHECK DUPLIKAT ================= */
            
            $id_bagian = null;
            if ($bagian != '') {

                $bagians = explode(' ~ ', $bagian);
                $id_bagian = trim($bagians[0] ?? '');
            }

            $id_supplier = null;
            if ($supplier != '') {
                $suppliers = explode(' ~ ', $supplier);
                $i_supplier = trim($suppliers[0] ?? '');
                if ($i_supplier) {
                    $id_supplier = $this->db->query("
                        select id from tr_supplier where i_supplier = '$i_supplier' and id_company = $this->id_company 
                    ")->row()->id;
                }
            }

            if ($id_bagian && $id_supplier) {
                $check = $this->db->query("
                    select 1
                    from tr_bagian_supplier
                    where id_bagian = ?
                    and id_supplier = ?
                    and id_company = ?
                ", [$id_bagian, $id_supplier, $this->id_company]);

                if ($check->num_rows() > 0) {
                    $f_valid = 'f';
                }
            } else {
                $f_valid = 'f';
            }
        
            /* ================= SIMPAN KE ARRAY ================= */
        
            $data[] = [
                'row'           => $row,
                'id_bagian'     => $id_bagian,
                'bagian'        => $bagian,
                'id_supplier'   => $id_supplier,
                'supplier'      => $supplier,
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
        $id_bagian      = $this->input->post('id_bagian');
        $id_supplier    = $this->input->post('id_supplier');
        
        $this->db->trans_begin();
    
        foreach ($id_bagian as $i => $harga) {

            if ($f_valid[$i] != 't') continue;
    
            $insert = [
                'id_bagian'     => $id_bagian[$i],
                'id_supplier'   => $id_supplier[$i],
                'id_company'    => $this->id_company,
            ];
    
            $this->db->insert('tr_bagian_supplier', $insert);
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Link Supplier Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Link Supplier Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }
}

/* End of file Cform.php */