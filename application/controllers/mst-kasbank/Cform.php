<?php
defined('BASEPATH') or exit('No direct script access allowed');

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

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010101';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->id_company = $this->session->id_company;

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'i_menu'    => $this->i_menu
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformlist', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu, $this->global['folder']);
    }

    public function status()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id == '') {
            $id = $this->uri->segment(4);
        }
        if ($id != '') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if (($this->db->trans_status() === False)) {
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status ' . $this->global['title'] . ' Id : ' . $id);
                echo json_encode($data);
            }
        }
    }

    public function get_CoA()
    {
        $filter = [];
        $cari = replace_kutip(_get('q'));
        $id_kas_type = replace_kutip(_get('id_kas_type'));
        $data = $this->mmaster->get_CoA($cari,$id_kas_type);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'    => $key->id,
                'text'  => $key->e_coa,
                'data'  => $key,
            );
        }
        echo json_encode($filter);
    }

    public function jeniskas()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $data = $this->mmaster->jeniskas($cari);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'    => $key->i_kas_type,
                'text'  => $key->e_kas_type_name
            );
        }
        echo json_encode($filter);
    }

    public function cekkode()
    {
        $kode = $this->input->post('kode');
        $query = $this->mmaster->cekkode($kode);
        if ($query->num_rows() > 0) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'type'          => $this->db->get_where('tr_kas_type', ['f_status' => 't'])->result(),
            'jenis'         => $this->db->get('tr_jenis_bank')->result(),
            'area'          => $this->mmaster->get_area(),
        );

        $this->Logger->write('Membuka Menu Tambah ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformadd', $data);
    }

    public function coa()
    {
        $filter = [];
        $cari   = strtoupper(_get('q'));
        $id_kas_type   = _get('id_kas_type');
        $data   = $this->mmaster->coa($cari, $id_kas_type);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_coa,
                'text' => $key->i_coa . " - " . $key->e_coa_name,
            );
        }
        echo json_encode($filter);
    }

    public function jenisbank()
    {
        $filter = [];
        $cari   = strtoupper($this->input->get('q'));
        $data   = $this->mmaster->jenisbank($cari);
        foreach ($data->result() as $key) {
            $filter[] = array(
                'id'   => $key->i_bank,
                'text' => $key->i_bank . " - " . $key->e_bank_name,
            );
        }
        echo json_encode($filter);
    }

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $this->form_validation->set_rules('id_coa', 'id_coa', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('i_bank', 'i_bank', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('e_bank_name', 'e_bank_name', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('id_kas_type', 'id_kas_type', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('id_area', 'id_area', 'trim|required|min_length[0]');
        $i_bank = _post('i_bank');
        if ($this->form_validation->run() == false) {
            $data = array(
                'sukses' => false,
                'kode' => 'Data ada yang kosong!',
            );
        } else {
            $this->db->trans_begin();
            $this->mmaster->insert();
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_bank,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses'    => true,
                    'kode'      => $i_bank
                );
                $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Kode : ' . $i_bank);
            }
        }
        $this->load->view('pesan', $data);
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $id = $this->uri->segment('4');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'data'          => $this->mmaster->get_data($id)->row(),
            'type'          => $this->db->get_where('tr_kas_type', ['f_status' => 't'])->result(),
            'jenis'         => $this->db->get('tr_jenis_bank')->result(),
            'area'          => $this->mmaster->get_area(),        
        );

        $this->Logger->write('Membuka Menu Edit ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformedit', $data);
    }

    public function update()
    {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        $this->form_validation->set_rules('id', 'id', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('id_coa', 'id_coa', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('i_bank', 'i_bank', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('e_bank_name', 'e_bank_name', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('id_kas_type', 'id_kas_type', 'trim|required|min_length[0]');
        $this->form_validation->set_rules('id_area', 'id_area', 'trim|required|min_length[0]');
        $i_bank = _post('i_bank');
        $id = _post('id');
        if ($this->form_validation->run() == false) {
            $data = array(
                'sukses' => false,
                'kode' => 'Data ada yang kosong!',
            );
        } else {
            $this->db->trans_begin();
            $this->mmaster->update($id);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => true,
                    'kode' => $i_bank,
                );
            } else {
                $this->db->trans_commit();
                $data = array(
                    'sukses'    => true,
                    'kode'      => $i_bank
                );
                $this->Logger->write('Update Data ' . $this->global['title'] . ' Kode : ' . $i_bank);
            }
        }
        $this->load->view('pesan', $data);
    }


    public function view()
    {

        $id = $this->uri->segment('4');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'data'          => $this->mmaster->get_data($id)->row(),
            'type'          => $this->db->get_where('tr_kas_type', ['f_status' => 't'])->result(),
            'jenis'         => $this->db->get('tr_jenis_bank')->result(),
            'area'          => $this->mmaster->get_area(),        
        );

        $this->Logger->write('Membuka Menu View ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/vformview', $data);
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
            ->setCellValue("A2", "TEMPLATE KAS/BANK")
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
            'Jenis Kas/Bank',
            'CoA',
            'Nama Kas/Bank',
            'Jenis Bank',
            'Nomor Rekening',
            'Nama Pemilik Rekening',
            'Plafon',
            'Area',
            'Tgl Mulai Berlaku',
            'Tgl Akhir Berlaku'
        ];

        /** STYLE KETERANGAN */
        $sheet->setCellValue("A$h4", "Keterangan: Baris berwarna KUNING adalah contoh pengisian, Lanjukan Pengisian Data Dibaris Kedua dst.");
        $sheet->mergeCells("A$h4:" . $abjad[count($header)-1] . $h4);
        $sheet->getStyle("A$h4")->getFont()->setBold(true);
        $sheet->getStyle("A$h4")->getFont()->setItalic(true);
        $sheet->getStyle("A$h4")->getFont()->setSize(11);

        $sheet->setCellValue("A$h5", "Informasi: Kolom Area Diwajibkan Copy Paste Dari Sheet Area yang tersedia");
        $sheet->mergeCells("A$h5:" . $abjad[count($header)-1] . $h5);
        $sheet->getStyle("A$h5")->getFont()->setBold(true);
        $sheet->getStyle("A$h5")->getFont()->setItalic(true);
        $sheet->getStyle("A$h5")->getFont()->setSize(11);
        

        /* STYLE HEADER */
        $sheet->duplicateStyle($sharedTitle, $abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h3);
        $sheet->duplicateStyle($sharedStyle3, $abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7);
        $sheet->getStyle($abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FF92D050');

        $sheet->setAutoFilter($abjad[0] . $h7 . ":" . $abjad[count($header) - 1] . $h7);

        /* SET HEADER */
        for ($i = 0; $i < count($header); $i++) {
            $sheet->setCellValue($abjad[$i] . $h7, $header[$i]);
        }
        $sheet->mergeCells($abjad[0] . $h1 . ":" . $abjad[count($header) - 1] . $h1);
        $sheet->mergeCells($abjad[0] . $h2 . ":" . $abjad[count($header) - 1] . $h2);
        $sheet->mergeCells($abjad[0] . $h3 . ":" . $abjad[count($header) - 1] . $h3);
        $sheet->setTitle('TEMPLATE');

        /* SET WIDTH */
        $widths = [5,15,15,20,15,20,30,15,20,15,15];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($abjad[$i])->setWidth($w);
        }

        /** LIST DATA VALIDATION KASBANK */
        $kasBank = $this->db->query("select concat(id, ' - ', e_kas_type_name) as jenis_kasbank from tr_kas_type where f_status is true");
        $listKasBank = [];
        foreach ($kasBank->result() as $r) {
            $listKasBank[] = str_replace(',', ' ', $r->jenis_kasbank);
        }
        /** LIST DATA VALIDATION KASBANK */

        /** LIST DATA VALIDATION JENIS BANK PRK/NON PRK */ 
        $jenisBank = $this->db->query("select e_jenis_name from tr_jenis_bank");
        $listJenisBank = [];
        foreach ($jenisBank->result() as $r) {
            $listJenisBank[] = str_replace(',', ' ', $r->e_jenis_name);
        }
        /** LIST DATA VALIDATION JENIS BANK PRK/NON PRK */ 


        /* CONTOH */
        $x = 8;   
        $y = 38; // BATAS BARIS YANG DI SIAPKAN UNTUK DI ISI USER

        /* ================= CONTOH BARIS ================= */

        $contoh = [
            1,
            $listKasBank[0] ?? '',
            '110-11000',
            'Kas Besar',
            $listJenisBank[0] ?? '',
            '1234567890',
            'PT/CV XXXXXXXXXXX',
            99999,
            '34 - JAWA BARAT',
            date('d-m-Y'),
            '09-09-9999'
        ];

        foreach ($contoh as $i => $val) {
            $sheet->setCellValue($abjad[$i] . $x, $val);
        }

        /** STYLE ISI */
        $sheet->duplicateStyle(
            $sharedStyle2,
            $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y
        );

        /** CONTOH WARNA KUNING */
        $sheet->getStyle($abjad[0] . $x . ":" . $abjad[count($header) - 1] . $x)
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');
        
        /** DATA VALIDATION KOLOM JENIS KAS/BANK */ 
        $formulaKasBank = '"' . implode(',', $listKasBank) . '"';
        
        $validation = $sheet->getCell("$abjad[1]$x")->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Salah');
        $validation->setError('Harus pilih dari daftar.');
        $validation->setPromptTitle('Pilih Jenis Kas/Bank');
        $validation->setPrompt('Silakan pilih dari dropdown.');
        $validation->setFormula1($formulaKasBank);

        for ($i = $x; $i <= $y; $i++) {
            $sheet->getCell("$abjad[1]$i")->setDataValidation(clone $validation);
        }
        /** DATA VALIDATION KOLOM JENIS KAS/BANK */ 

        /** DATA VALIDATION KOLOM JENIS BANK PRK/NON PRK */ 
        $formulaJenisBank = '"' . implode(',', $listJenisBank) . '"';
        
        $validation = $sheet->getCell("$abjad[4]$x")->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Input Salah');
        $validation->setError('Harus pilih dari daftar.');
        $validation->setPromptTitle('Pilih Jenis Bank');
        $validation->setPrompt('Silakan pilih dari dropdown.');
        $validation->setFormula1($formulaJenisBank);

        for ($i = $x; $i <= $y; $i++) {
            $sheet->getCell("$abjad[4]$i")->setDataValidation(clone $validation);
        }
        /** DATA VALIDATION KOLOM JENIS BANK PRK/NON PRK */ 

        /** FORMAT HARGA PLAFON */
        $format_rp = 'Rp #,##0';
        $sheet->getStyle("$abjad[7]$x:$abjad[7]$y")
              ->getNumberFormat()->setFormatCode($format_rp);

        /** FORMAT TANGGAL DI UBAH TEXT AGAR KETIKA MENGETIK 01-01-2026 TIDAK JADI 1/1/2026 */
        $sheet->getStyle("$abjad[9]$x:$abjad[10]$y")
            ->getNumberFormat()
            ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);


        /** SHEET 2 AREA */
        $sheetArea = $spreadsheet->createSheet();
        $sheetArea->setTitle('AREA');

        /* TITLE */
        $sheetArea->setCellValue('A1', 'DAFTAR AREA');
        $sheetArea->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetArea->setCellValue('A3', 'List Area');

        /* QUERY */
        $area = $this->db->query("
            select i_area, concat(id, ' - ', e_area) as e_area
            from tr_area
            where {$this->id_company} = any(id_company)
            and f_status is true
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
        $sheetArea->getColumnDimension('A')->setWidth(35);

        /** KUNCI */
        $protection = $sheetArea->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 AREA */

        /** SHEET 3 COA */
        $sheetCoa = $spreadsheet->createSheet();
        $sheetCoa->setTitle('COA');

        /* TITLE */
        $sheetCoa->setCellValue('A1', 'DAFTAR COA');
        $sheetCoa->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        /* HEADER */
        $sheetCoa->setCellValue('A3', 'Coa');
        $sheetCoa->setCellValue('B3', 'Kode Kas/Bank');
        $sheetCoa->setCellValue('C3', 'Nama Kas/Bank');

        /* QUERY */
        $coa = $this->db->query("
            select 
                i_coa as coa,
                concat(left(i_coa,3),right(i_coa,3)) AS kode_kasbank,
                e_coa_name
            from tr_coa
            where f_status is true
            and id_kas_type is not null
        ");

        /* DATA */
        $rowCoa = 4;
        foreach ($coa->result() as $r) {
            $sheetCoa->setCellValueExplicit(
                "A$rowCoa",
                $r->coa,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetCoa->setCellValueExplicit(
                "B$rowCoa",
                $r->kode_kasbank,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $sheetCoa->setCellValueExplicit(
                "C$rowCoa",
                $r->e_coa_name,
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $rowCoa++;
        }

        /* FORMAT TEXT RANGE */
        if ($rowCoa > 4) {

            $sheetCoa->duplicateStyle(
                $sharedStyle2,
                "A3:C" . ($rowArea-1)
            );

            $sheetCoa->getStyle("A4:C" . ($rowCoa-1))
                ->getNumberFormat()
                ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
        }

        $sheetCoa->getStyle('A3:C3')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('FFFFFF99');
        $sheetCoa->getStyle('A3:C3')->getFont()->setBold(true);

        /* WIDTH */
        $sheetCoa->getColumnDimension('A')->setWidth(30);
        $sheetCoa->getColumnDimension('B')->setWidth(15);
        $sheetCoa->getColumnDimension('C')->setWidth(30);

        /** KUNCI */
        $protection = $sheetCoa->getProtection();
        $protection->setSheet(true);
        $protection->setPassword('THEPASSWORD');
        /** END SHEET 2 AREA */

        $spreadsheet->setActiveSheetIndex(0);

        $nama_file = "Template-KasBank.xls";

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
        
            $jeniskasbank = trim($sheet->getCell("B$row")->getValue());
            $coa          = trim($sheet->getCell("C$row")->getValue());
            $namakasbank  = trim($sheet->getCell("D$row")->getValue());
            $jenisbank    = trim($sheet->getCell("E$row")->getValue());
            $norek        = trim($sheet->getCell("F$row")->getValue());
            $nama_rekening= trim($sheet->getCell("G$row")->getValue());
            $plafon       = trim($sheet->getCell("H$row")->getValue());
            $area         = trim($sheet->getCell("I$row")->getValue());
            $tgl_berlaku  = trim($sheet->getCell("J$row")->getValue());
            $tgl_akhir    = trim($sheet->getCell("K$row")->getValue());
            
            $jenis_kasbank_exp = explode(' - ', $jeniskasbank);
            $id_kas_type = trim($jenis_kasbank_exp[0] ?? '');

            if ($coa == '' && $area == '') continue;
        
            /* ================= COA ================= */
            $id_coa = null;
            $i_bank = null;

            $i_coa = trim($coa);

            if ($i_coa != '') {

                $coas = $this->db->query("
                    select id, concat(left(i_coa,3),right(i_coa,3)) AS kode_kasbank
                    from tr_coa
                    where i_coa = ?
                ", [$i_coa]);

                if ($coas->num_rows() > 0) {
                    $coak   = $coas->row();
                    $id_coa = $coak->id;
                    $i_bank = $coak->kode_kasbank;
                } else {
                    $f_valid = 'f';
                }

            } else {
                $f_valid = 'f';
            }
        
            /* ================= JENIS BANK ================= */
        
            $i_jenis = null;
        
            if ($jenisbank != '') {
                $qjenis = $this->db->query(
                    "select i_jenis from tr_jenis_bank where e_jenis_name = ?",
                    [$jenisbank]
                );
        
                if ($qjenis->num_rows() > 0) {
                    $i_jenis = $qjenis->row()->i_jenis;
                }
            }
        
            /* ================= AREA ================= */
        
            $id_area = null;
        
            if ($area != '') {
                $areas = explode(' - ', $area);
                $id_area = trim($areas[0] ?? '');
                $area = trim($areas[1] ?? '');
        
                $cekArea = $this->db->query(
                    "select id from tr_area where id = ?",
                    [$id_area]
                );
        
                if ($cekArea->num_rows() == 0) {
                    $f_valid = 'f';
                }
            } else {
                $f_valid = 'f';
            }
        
            /* ================= VALIDASI TANGGAL ================= */
        
            $d_berlaku = null;
            $d_akhir   = null;
        
            $tglberlaku = DateTime::createFromFormat('d-m-Y', $tgl_berlaku);
            if ($tglberlaku && $tglberlaku->format('d-m-Y') === $tgl_berlaku) {
                $d_berlaku = $tglberlaku->format('Y-m-d');
            } else {
                $f_valid = 'f';
            }
        
            $tglakhir = DateTime::createFromFormat('d-m-Y', $tgl_akhir);
            if ($tglakhir && $tglakhir->format('d-m-Y') === $tgl_akhir) {
                $d_akhir = $tglakhir->format('Y-m-d');
            } else {
                $f_valid = 'f';
            }
        
            /* ================= SIMPAN KE ARRAY ================= */
        
            $data[] = [
                'row'            => $row,
                'id_kas_type'    => $id_kas_type,
                'jeniskasbank'   => $jeniskasbank,
                'coa'            => $coa,
                'id_coa'         => $id_coa,
                'i_bank'         => $i_bank,
                'i_jenis'        => $i_jenis,
                'jenisbank'      => $jenisbank,
                'id_area'        => $id_area,
                'area'           => $area,
                'namakasbank'    => $namakasbank,
                'norek'          => $norek,
                'nama_rekening'  => $nama_rekening,
                'plafon'         => $plafon,
                'd_berlaku'      => $d_berlaku,
                'd_akhir'        => $d_akhir,
                'f_valid'        => $f_valid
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
        $id_kas_type    = $this->input->post('id_kas_type');
        $id_coa         = $this->input->post('id_coa');
        $i_bank         = $this->input->post('i_bank');
        $namakasbank    = $this->input->post('namakasbank');
        $i_jenis        = $this->input->post('i_jenis');
        $norek          = $this->input->post('norek');
        $nama_rekening  = $this->input->post('nama_rekening');
        $plafon         = $this->input->post('plafon');
        $id_area        = $this->input->post('id_area');
        $d_berlaku      = $this->input->post('d_berlaku');
        $d_akhir        = $this->input->post('d_akhir');
        
        $this->db->trans_begin();
    
        foreach ($id_coa as $i => $coa) {

            if ($f_valid[$i] != 't') continue;

            $check = $this->db->where([
                'id_company'   => $this->id_company,
                'id_area'      => $id_area[$i],
                'id_coa'       => $id_coa[$i],
                'id_kas_type'  => $id_kas_type[$i],
                'i_bank'       => $i_bank[$i],
                'i_jenis_bank' => $i_jenis[$i],
            ])->get('produksi.tr_bank_coa');

            if ($check->num_rows() > 0) {
                continue;
            }
    
            $insert = [
                'id_company'        => $this->id_company,
                'id_kas_type'       => $id_kas_type[$i],
                'id_coa'            => $id_coa[$i],
                'id_area'           => $id_area[$i],
                'i_bank'            => $i_bank[$i],
                'e_bank_name'       => $namakasbank[$i],
                'i_jenis_bank'      => $i_jenis[$i],
                'e_nomor_rekening'  => $norek[$i],
                'e_nama_rekening'   => $nama_rekening[$i],
                'd_berlaku_awal'    => $d_berlaku[$i],
                'd_berlaku_akhir'   => $d_akhir[$i],
                'v_plafond'         => $plafon[$i] ?: 0,
            ];
    
            $this->db->insert('produksi.tr_bank_coa', $insert);
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data Kas/Bank Gagal Disimpan :('
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data Kas/Bank Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }
}
/* End of file Cform.php */