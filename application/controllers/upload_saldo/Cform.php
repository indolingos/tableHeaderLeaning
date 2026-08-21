<?php
defined('BASEPATH') or exit('No direct script access allowed');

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

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '20309';

    public $FINISHING = '23';
    public $PENGESETAN = '08';
    public $PENGADAAN = '09';
    public $JAHIT = '10';
    public $PACKING = '12';
    public $CUTTING = '07';
    public $WARPING = '26';
    public $KNITTING = '29';
    public $GREY = '34';
    public $data_customer = null;
    public $data_supplier = null;
    public $data_coa = null;
    public $data_material = null;
    public $data_barang = null;
    public $data_panel = null;

    public $type_group_material = [
        '01', '02', '03', '07', '09', '19', '23', '26', '27', '29', '34', '35', '37', '38'
    ];

    public $type_group_tekstil = [
        '26', '27', '29', '34', '35', '37', '38'
    ];

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];

        $this->doc_qe = $data[0]['doc_qe'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');

        $this->init();
    }

    protected function init()
    {
        if ($this->data_customer == null) {
            $result = [];
            $query = $this->mmaster->get_customer();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_customer))])) {
                    $result[trim(strtoupper($row->i_customer))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_customer = $result;
            }
        }

        if ($this->data_supplier == null) {
            $result = [];
            $query = $this->mmaster->get_supplier();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_supplier))])) {
                    $result[trim(strtoupper($row->i_supplier))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_supplier = $result;
            }
        }

        if ($this->data_coa == null) {
            $result = [];
            $query = $this->mmaster->get_coa();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_coa))])) {
                    $result[trim(strtoupper($row->i_coa))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_coa = $result;
            }
        }

        if ($this->data_material == null) {
            $result = [];
            $query = $this->mmaster->get_list_material();
            foreach ($query->result() as $row) {
                if (!isset($result[trim(strtoupper($row->i_material))])) {
                    $result[trim(strtoupper($row->i_material))] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_material = $result;
            }
        }

        if ($this->data_barang == null) {
            $result = [];
            $query = $this->mmaster->get_list_barang();

            foreach ($query->result() as $row) {

                $base  = trim(strtoupper($row->i_product_base));
                $motif = trim(strtoupper($row->i_product_motif));
                $full  = normalize_text(trim(strtoupper($row->i_product_full)));

                // BASE
                if (!isset($result[$base])) {
                    $result[$base] = (array) $row;
                }

                // MOTIF
                if (!isset($result[$motif])) {
                    $result[$motif] = (array) $row;
                }

                // FULL
                if (!isset($result[$full])) {
                    $result[$full] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_barang = $result;
            }
        }

        if ($this->data_panel == null) {
            $result = [];
            $query = $this->mmaster->get_list_panel();

            foreach ($query->result() as $row) {

                $wip  = trim(strtoupper($row->i_product_wip));
                $panel  = trim(strtoupper($row->i_panel));
                $panel_marker = trim(strtoupper($row->i_panel_marker));

                // WIP
                if (!isset($result[$wip])) {
                    $result[$wip] = (array) $row;
                }

                // PANEL
                if (!isset($result[$panel])) {
                    $result[$panel] = (array) $row;
                }

                // PANEL MARKER
                if (!isset($result[$panel_marker])) {
                    $result[$panel_marker] = (array) $row;
                }
            }

            if (!empty($result)) {
                $this->data_panel = $result;
            }
        }
    }

    public function index()
    {
        /** custom all bagian */
        $all_bagian = [];
        $query = $this->mmaster->get_bagian();
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'i_bagian' => $row->i_bagian,
                'e_bagian_name' => $row->e_bagian_name,
            ];
        }

        $all_bagian[] = [
            'i_bagian' => 'UJ000',
            'e_bagian_name' => 'UNIT JAHIT (ALL)'
        ];

        usort($all_bagian, function ($a, $b) {
            return strcmp($a['i_bagian'], $b['i_bagian']);
        });

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'bagian'        => $all_bagian,
            'all_role'      => $this->mmaster->get_all_role()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        /** load template filter */
        $this->load->view('_template_filter_upload_saldo', $data);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function export_template()
    {
        $periode = _post('periode') ?? date('Ym');
        $id_supplier = _post('id_supplier');
        $id_customer = _post('id_customer');
        $i_type = _post('i_type');
        $i_bagian = _post('i_bagian');
        $laporan = _post('laporan');
        $filter_packing = _post('filter_packing');
        $filter_cutting = _post('filter_cutting');
        $nama_file = "";

        $spreadsheet = new Spreadsheet;
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        $conditional3 = new Conditional();
        $spreadsheet->getActiveSheet()->getStyle('B2')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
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
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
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
                    'vertical' => Alignment::VERTICAL_CENTER,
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
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]
        );
        $spreadsheet->getDefaultStyle()
            ->getFont()
            ->setName('Calibri')
            ->setSize(9);

        if ($laporan == 'upload_piutang') {
            foreach (range('B', 'D') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Template Upload Saldo Awal Piutang')
                ->setCellValue('A2', 'Cara Pengisian:')
                ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
                ->setCellValue('B4', '* Contoh jangan dihapus!')
                ->setCellValue('A5', 'Periode : ' . $periode)
            ;
            setFillColorByRange($spreadsheet, 'A4:A4');

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A7', 'No')
                ->setCellValue('B7', 'Kode Customer')
                ->setCellValue('C7', 'Nama Customer')
                ->setCellValue('D7', 'Nilai Saldo Awal Piutang');

            /** formatting cells */
            $spreadsheet->getActiveSheet()->getStyle("B7:C2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $spreadsheet->getActiveSheet()->getStyle("D7:D2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);


            /** kasih contoh */
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A8', '#')
                ->setCellValue('B8', 'C00001')
                ->setCellValue('C8', 'Nama Customer') // ini cuma contoh, nanti di excelnya diisi nama customer yang sesuai dengan kode customernya
                ->setCellValue('D8', '5000000');

            // tambah fill color A8:C8
            setFillColorByRange($spreadsheet, 'A8:D8');


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:D7');
            $periode = str_replace('-', '', $periode);
            $get_data_eksisting = $this->mmaster->get_piutang_eksisting($periode);
            if ($get_data_eksisting->num_rows() > 0) {
                $kolom = 9;
                $no = 1;
                foreach ($get_data_eksisting->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $kolom, $no)
                        ->setCellValue('B' . $kolom, $row->i_customer)
                        ->setCellValue('C' . $kolom, $row->e_customer_name)
                        ->setCellValue('D' . $kolom, $row->v_saldo_awal);
                    $kolom++;
                    $no++;
                }
            }

            /** sheet Customer sebagai referensi */
            $sheet = $spreadsheet;
            $sheet
                ->createSheet()
                ->setTitle("Customer");

            $sheet
                ->setActiveSheetIndex(1)
                ->setCellValue("A1", "No")
                ->setCellValue("B1", "Kode Customer")
                ->setCellValue("C1", "Nama Customer");

            foreach (range('A', 'C') as $columnID) {
                $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $query = $this->mmaster->get_customer();
            if ($query->num_rows() > 0) {
                $kolom = 2;
                foreach ($query->result() as $row) {
                    $sheet
                        ->setActiveSheetIndex(1)
                        ->setCellValue("A" . $kolom, $kolom - 1)
                        ->setCellValue("B" . $kolom, $row->i_customer)
                        ->setCellValue("C" . $kolom, $row->e_customer_name);

                    $kolom++;
                }

                $sheet->getActiveSheet()->getStyle("A2:C$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getActiveSheet()->getProtection()->setSheet(true);
                $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            }
            /** sheet brand */

            /** kembali ke sheet awal */
            $sheet->setActiveSheetIndex(0);
            $sheet->getActiveSheet()->setSelectedCell("A1");
            $nama_file = "Template_Piutang_" . $periode . ".xlsx";
        } elseif ($laporan == 'upload_hutang') {
            foreach (range('B', 'D') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Template Upload Saldo Awal Hutang')
                ->setCellValue('A2', 'Cara Pengisian:')
                ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
                ->setCellValue('B4', '* Contoh jangan dihapus!')
                ->setCellValue('A5', 'Periode : ' . $periode)
            ;
            setFillColorByRange($spreadsheet, 'A4:A4');

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A7', 'No')
                ->setCellValue('B7', 'Kode Supplier')
                ->setCellValue('C7', 'Nama Supplier')
                ->setCellValue('D7', 'Nilai Saldo Awal Hutang');

            /** formatting cells */
            $spreadsheet->getActiveSheet()->getStyle("B7:C2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $spreadsheet->getActiveSheet()->getStyle("D7:D2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);


            /** kasih contoh */
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A8', '#')
                ->setCellValue('B8', 'S00001')
                ->setCellValue('C8', 'Nama Supplier') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                ->setCellValue('D8', '5000000');

            // tambah fill color A8:C8
            setFillColorByRange($spreadsheet, 'A8:D8');


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:D7');
            $periode = str_replace('-', '', $periode);
            $get_data_eksisting = $this->mmaster->get_hutang_eksisting($periode);
            if ($get_data_eksisting->num_rows() > 0) {
                $kolom = 9;
                $no = 1;
                foreach ($get_data_eksisting->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $kolom, $no)
                        ->setCellValue('B' . $kolom, $row->i_supplier)
                        ->setCellValue('C' . $kolom, $row->e_supplier_name)
                        ->setCellValue('D' . $kolom, $row->v_saldo_awal);
                    $kolom++;
                    $no++;
                }
            }

            /** sheet Customer sebagai referensi */
            $sheet = $spreadsheet;
            $sheet
                ->createSheet()
                ->setTitle("Supplier");

            $sheet
                ->setActiveSheetIndex(1)
                ->setCellValue("A1", "No")
                ->setCellValue("B1", "Kode Supplier")
                ->setCellValue("C1", "Nama Supplier");

            foreach (range('A', 'C') as $columnID) {
                $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $query = $this->mmaster->get_supplier();
            if ($query->num_rows() > 0) {
                $kolom = 2;
                foreach ($query->result() as $row) {
                    $sheet
                        ->setActiveSheetIndex(1)
                        ->setCellValue("A" . $kolom, $kolom - 1)
                        ->setCellValue("B" . $kolom, $row->i_supplier)
                        ->setCellValue("C" . $kolom, $row->e_supplier_name);

                    $kolom++;
                }

                $sheet->getActiveSheet()->getStyle("A2:C$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getActiveSheet()->getProtection()->setSheet(true);
                $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            }
            /** sheet brand */

            /** kembali ke sheet awal */
            $sheet->setActiveSheetIndex(0);
            $sheet->getActiveSheet()->setSelectedCell("A1");
            $nama_file = "Template_Hutang_" . $periode . ".xlsx";
        } elseif ($laporan == 'upload_kas_bank') {
            foreach (range('B', 'D') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Template Upload Saldo Awal Kas Bank')
                ->setCellValue('A2', 'Cara Pengisian:')
                ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
                ->setCellValue('B4', '* Contoh jangan dihapus!')
                ->setCellValue('A5', 'Periode : ' . $periode)
            ;
            setFillColorByRange($spreadsheet, 'A4:A4');

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A7', 'No')
                ->setCellValue('B7', 'Kode CoA')
                ->setCellValue('C7', 'Nama CoA')
                ->setCellValue('D7', 'Nilai Saldo Awal Kas Bank');

            /** formatting cells */
            $spreadsheet->getActiveSheet()->getStyle("B7:C2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $spreadsheet->getActiveSheet()->getStyle("D7:D2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);


            /** kasih contoh */
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A8', '#')
                ->setCellValue('B8', '110-20013')
                ->setCellValue('C8', 'Bank BCA Cimahi') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                ->setCellValue('D8', '5000000');

            // tambah fill color A8:C8
            setFillColorByRange($spreadsheet, 'A8:D8');


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A7:D7');
            $periode = str_replace('-', '', $periode);
            $get_data_eksisting = $this->mmaster->get_kas_bank_eksisting($periode);
            if ($get_data_eksisting->num_rows() > 0) {
                $kolom = 9;
                $no = 1;
                foreach ($get_data_eksisting->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $kolom, $no)
                        ->setCellValue('B' . $kolom, $row->i_coa)
                        ->setCellValue('C' . $kolom, $row->e_coa_name)
                        ->setCellValue('D' . $kolom, $row->n_saldo_awal);
                    $kolom++;
                    $no++;
                }
            }

            /** sheet Customer sebagai referensi */
            $sheet = $spreadsheet;
            $sheet
                ->createSheet()
                ->setTitle("Master CoA");

            $sheet
                ->setActiveSheetIndex(1)
                ->setCellValue("A1", "No")
                ->setCellValue("B1", "Kode CoA")
                ->setCellValue("C1", "Nama CoA");

            foreach (range('A', 'C') as $columnID) {
                $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $query = $this->mmaster->get_coa();
            if ($query->num_rows() > 0) {
                $kolom = 2;
                foreach ($query->result() as $row) {
                    $sheet
                        ->setActiveSheetIndex(1)
                        ->setCellValue("A" . $kolom, $kolom - 1)
                        ->setCellValue("B" . $kolom, $row->i_coa)
                        ->setCellValue("C" . $kolom, $row->e_coa_name);

                    $kolom++;
                }

                $sheet->getActiveSheet()->getStyle("A2:C$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getActiveSheet()->getProtection()->setSheet(true);
                $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            }
            /** sheet brand */

            /** kembali ke sheet awal */
            $sheet->setActiveSheetIndex(0);
            $sheet->getActiveSheet()->setSelectedCell("A1");
            $nama_file = "Template_Kas_Bank_" . $periode . ".xlsx";
        } elseif ($laporan == 'upload_gudang') {
            foreach (range('B', 'D') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $gudang_name = $this->mmaster->get_detail_bagian($i_bagian, 'e_bagian_name');

            $type = $this->mmaster->get_detail_bagian($i_bagian, 'i_type');
            if ($type == $this->PENGADAAN) {
                $gudang_name .= ' (Aksesoris Jahit)';
            }

            if ($type == $this->FINISHING) {
                $gudang_name .= ' (Aksesoris Packing)';
            }

            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Template Upload Saldo Awal Gudang ' . $gudang_name)
                ->setCellValue('A2', 'Cara Pengisian:')
                ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
                ->setCellValue('B4', '* Contoh jangan dihapus!')
                ->setCellValue('A5', 'Periode : ' . $periode)
                ->setCellValue('A6', 'Gudang : ' . $i_bagian)
            ;
            setFillColorByRange($spreadsheet, 'A4:A4');

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            if ($type != '04') {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A8', 'No')
                    ->setCellValue('B8', 'Kode Material')
                    ->setCellValue('C8', 'Nama Material')
                    ->setCellValue('D8', 'Saldo Awal');

                /** formatting cells */
                $spreadsheet->getActiveSheet()->getStyle("B8:C2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $spreadsheet->getActiveSheet()->getStyle("D8:D2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);


                /** kasih contoh */
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A9', '#')
                    ->setCellValue('B9', 'MTM-00001')
                    ->setCellValue('C9', 'KAIN KERAS LEBIH DARI BESI') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                    ->setCellValue('D9', '79');

                // tambah fill color A8:C8
                setFillColorByRange($spreadsheet, 'A9:D9');


                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A8:D8');
                $periode = str_replace('-', '', $periode);
                $get_data_eksisting = $this->mmaster->get_gudang_eksisting($periode, $i_bagian, $type);
                if ($get_data_eksisting->num_rows() > 0) {
                    $kolom = 10;
                    $no = 1;
                    foreach ($get_data_eksisting->result() as $row) {
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $kolom, $no)
                            ->setCellValue('B' . $kolom, $row->i_material)
                            ->setCellValue('C' . $kolom, $row->e_material_name)
                            ->setCellValue('D' . $kolom, $row->n_saldo_awal);
                        $kolom++;
                        $no++;
                    }
                }

                /** sheet Customer sebagai referensi */
                $sheet = $spreadsheet;
                $sheet
                    ->createSheet()
                    ->setTitle("Master Material");

                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A1", "No")
                    ->setCellValue("B1", "Kode Material")
                    ->setCellValue("C1", "Nama Material")
                    ->setCellValue("D1", "Satuan");

                foreach (range('A', 'D') as $columnID) {
                    $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }


                $i_kode_group_barang = $this->mmaster->get_detail_bagian($i_bagian, 'i_kode_group_barang');
                $query = $this->mmaster->get_list_material($i_kode_group_barang, $type);
                if ($query->num_rows() > 0) {
                    $kolom = 2;
                    foreach ($query->result() as $row) {
                        $sheet
                            ->setActiveSheetIndex(1)
                            ->setCellValue("A" . $kolom, $kolom - 1)
                            ->setCellValue("B" . $kolom, $row->i_material)
                            ->setCellValue("C" . $kolom, $row->e_material_name)
                            ->setCellValue("D" . $kolom, $row->e_satuan_name);

                        $kolom++;
                    }

                    $sheet->getActiveSheet()->getStyle("A2:D$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                    $sheet->getActiveSheet()->getProtection()->setSheet(true);
                    $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
                }
                /** sheet brand */

                /** kembali ke sheet awal */
                $sheet->setActiveSheetIndex(0);
                $sheet->getActiveSheet()->setSelectedCell("A1");
            } else {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A8', 'No')
                    ->setCellValue('B8', 'Kode Barang')
                    ->setCellValue('C8', 'Nama Barang')
                    ->setCellValue('D8', 'Warna / Motif')
                    ->setCellValue('E8', 'Size')
                    ->setCellValue('F8', 'Saldo Awal Bagus')
                    ->setCellValue('G8', 'Saldo Awal Grade B');

                /** formatting cells */
                $spreadsheet->getActiveSheet()->getStyle("B8:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $spreadsheet->getActiveSheet()->getStyle("F8:G2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


                /** kasih contoh */
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A9', '#')
                    ->setCellValue('B9', 'BRG0001')
                    ->setCellValue('C9', 'GENDONGAN BAYI BESAR') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                    ->setCellValue('D9', 'HIJAU DAUN')
                    ->setCellValue('E9', 'ALL SIZE')
                    ->setCellValue('F9', '100')
                    ->setCellValue('G9', '50');

                // tambah fill color A8:C8
                setFillColorByRange($spreadsheet, 'A9:G9');


                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A8:G8');
                $periode = str_replace('-', '', $periode);
                $get_data_eksisting = $this->mmaster->get_gudang_eksisting($periode, $i_bagian, $type);
                if ($get_data_eksisting->num_rows() > 0) {
                    $kolom = 10;
                    $no = 1;
                    foreach ($get_data_eksisting->result() as $row) {
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $kolom, $no)
                            ->setCellValue('B' . $kolom, $row->i_product_base)
                            ->setCellValue('C' . $kolom, $row->e_product_basename)
                            ->setCellValue('D' . $kolom, $row->e_color_name)
                            ->setCellValue('E' . $kolom, $row->e_size_name)
                            ->setCellValue('F' . $kolom, $row->n_saldo_awal_bagus)
                            ->setCellValue('G' . $kolom, $row->n_saldo_awal_gradeb);
                        $kolom++;
                        $no++;
                    }
                }

                /** sheet Customer sebagai referensi */
                $sheet = $spreadsheet;
                $sheet
                    ->createSheet()
                    ->setTitle("Master Barang");

                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A1", "No")
                    ->setCellValue("B1", "Kode Barang")
                    ->setCellValue("C1", "Nama Barang")
                    ->setCellValue("D1", "Warna / Motif")
                    ->setCellValue("E1", "Size");

                foreach (range('A', 'E') as $columnID) {
                    $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }

                $i_kode_group_barang = $this->mmaster->get_detail_bagian($i_bagian, 'i_kode_group_barang');
                $query = $this->mmaster->get_list_barang($i_kode_group_barang);
                if ($query->num_rows() > 0) {
                    $kolom = 2;
                    foreach ($query->result() as $row) {
                        $sheet
                            ->setActiveSheetIndex(1)
                            ->setCellValue("A" . $kolom, $kolom - 1)
                            ->setCellValue("B" . $kolom, $row->i_product_base)
                            ->setCellValue("C" . $kolom, $row->e_product_basename)
                            ->setCellValue("D" . $kolom, $row->e_color_name)
                            ->setCellValue("E" . $kolom, $row->e_size_name);

                        $kolom++;
                    }

                    $sheet->getActiveSheet()->getStyle("A2:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                    $sheet->getActiveSheet()->getProtection()->setSheet(true);
                    $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
                }
                /** sheet brand */

                /** kembali ke sheet awal */
                $sheet->setActiveSheetIndex(0);
                $sheet->getActiveSheet()->setSelectedCell("A1");
            }

            $nama_file = "Template_" . str_replace(' ', '_', $gudang_name) . "_" . $periode . ".xlsx";
        } elseif ($laporan == 'upload_makloon') {
            foreach (range('B', 'D') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }
            $e_type_name = $this->mmaster->get_detail_type($i_type)->e_type_name;
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Template Upload Saldo Awal ' . $e_type_name)
                ->setCellValue('A2', 'Cara Pengisian:')
                ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
                ->setCellValue('B4', '* Contoh jangan dihapus!')
                ->setCellValue('A5', 'Periode : ' . $periode)
                ->setCellValue('A6', 'Type : ' . $i_type)
                ->setCellValue('A7', 'Supplier : ' . $id_supplier)
            ;
            setFillColorByRange($spreadsheet, 'A4:A4');

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A9', 'No')
                ->setCellValue('B9', 'Kode Barang')
                ->setCellValue('C9', 'Nama Barang')
                ->setCellValue('D9', 'Warna / Motif')
                ->setCellValue('E9', 'Size')
                ->setCellValue('F9', 'Saldo Awal');

            /** formatting cells */
            $spreadsheet->getActiveSheet()->getStyle("B9:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
            $spreadsheet->getActiveSheet()->getStyle("F9:F2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


            /** kasih contoh */
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A10', '#')
                ->setCellValue('B10', 'BRG0001')
                ->setCellValue('C10', 'GENDONGAN BAYI BESAR') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                ->setCellValue('D10', 'HIJAU DAUN')
                ->setCellValue('E10', 'ALL SIZE')
                ->setCellValue('F10', '100');

            // tambah fill color A8:C8
            setFillColorByRange($spreadsheet, 'A10:F10');


            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A9:F9');
            $periode = str_replace('-', '', $periode);
            $get_data_eksisting = $this->mmaster->get_makloon_eksisting($periode, $id_supplier, $i_type);
            if ($get_data_eksisting->num_rows() > 0) {
                $kolom = 11;
                $no = 1;
                foreach ($get_data_eksisting->result() as $row) {
                    $spreadsheet->setActiveSheetIndex(0)
                        ->setCellValue('A' . $kolom, $no)
                        ->setCellValue('B' . $kolom, $row->i_product_base)
                        ->setCellValue('C' . $kolom, $row->e_product_basename)
                        ->setCellValue('D' . $kolom, $row->e_color_name)
                        ->setCellValue('E' . $kolom, $row->e_size_name)
                        ->setCellValue('F' . $kolom, $row->n_saldo_awal);
                    $kolom++;
                    $no++;
                }
            }

            /** sheet barang sebagai referensi */
            $sheet = $spreadsheet;
            $sheet
                ->createSheet()
                ->setTitle("Master Barang");

            $sheet
                ->setActiveSheetIndex(1)
                ->setCellValue("A1", "No")
                ->setCellValue("B1", "Kode Barang")
                ->setCellValue("C1", "Nama Barang")
                ->setCellValue("D1", "Warna / Motif")
                ->setCellValue("E1", "Size");

            foreach (range('A', 'E') as $columnID) {
                $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }

            $query = $this->mmaster->get_list_barang();
            if ($query->num_rows() > 0) {
                $kolom = 2;
                foreach ($query->result() as $row) {
                    $sheet
                        ->setActiveSheetIndex(1)
                        ->setCellValue("A" . $kolom, $kolom - 1)
                        ->setCellValue("B" . $kolom, $row->i_product_base)
                        ->setCellValue("C" . $kolom, $row->e_product_basename)
                        ->setCellValue("D" . $kolom, $row->e_color_name)
                        ->setCellValue("E" . $kolom, $row->e_size_name);

                    $kolom++;
                }

                $sheet->getActiveSheet()->getStyle("A2:E$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $sheet->getActiveSheet()->getProtection()->setSheet(true);
                $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
            }
            /** sheet brand */

            /** kembali ke sheet awal */
            $sheet->setActiveSheetIndex(0);
            $sheet->getActiveSheet()->setSelectedCell("A1");

            $e_supplier_name = $this->mmaster->get_supplier_makloon('', $id_supplier)->row()->e_supplier_name ?? '';
            $nama_file = "Template_" . str_replace(' ', '_', $e_type_name) . "_" . str_replace(' ', '_', clean_filename_part($e_supplier_name)) . "_" . $periode . ".xlsx";
        } elseif ($laporan == 'upload_produksi') {

            foreach (range('B', 'D') as $columnID) {
                $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
            }
            $gudang_name = $this->mmaster->get_detail_bagian($i_bagian, 'e_bagian_name');
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A1', 'Template Upload Saldo Awal Gudang ' . $gudang_name)
                ->setCellValue('A2', 'Cara Pengisian:')
                ->setCellValue('A3', '* Format angka jika ada koma pakenya tanda titik (.) contoh: 123500.70')
                ->setCellValue('B4', '* Contoh jangan dihapus!')
                ->setCellValue('A5', 'Periode : ' . $periode)
                ->setCellValue('A6', 'Gudang : ' . $i_bagian)
            ;
            setFillColorByRange($spreadsheet, 'A4:A4');

            $spreadsheet->getActiveSheet()->mergeCells("A1:K1");
            $type = $this->mmaster->get_detail_bagian($i_bagian, 'i_type');

            if ($type == '08') {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A8', 'No')
                    ->setCellValue('B8', 'Kode Barang')
                    ->setCellValue('C8', 'Kode Panel')
                    ->setCellValue('D8', 'Marker')
                    ->setCellValue('E8', 'Saldo Awal');

                /** formatting cells */
                $spreadsheet->getActiveSheet()->getStyle("B8:D2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $spreadsheet->getActiveSheet()->getStyle("E8:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


                /** kasih contoh */
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A9', '#')
                    ->setCellValue('B9', 'BJA0001')
                    ->setCellValue('C9', 'BJA0001_KKB-001_LAPISAN TANGAN')
                    ->setCellValue('D9', 'MARKER A')
                    ->setCellValue('E9', '50');

                // tambah fill color A8:C8
                setFillColorByRange($spreadsheet, 'A9:E9');

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A8:E8');
                $periode = str_replace('-', '', $periode);
                $get_data_eksisting = $this->mmaster->get_produksi_eksisting($periode, $i_bagian, $type);
                if ($get_data_eksisting->num_rows() > 0) {
                    $kolom = 10;
                    $no = 1;
                    foreach ($get_data_eksisting->result() as $row) {
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $kolom, $no)
                            ->setCellValue('B' . $kolom, $row->i_product_wip)
                            ->setCellValue('C' . $kolom, $row->i_panel)
                            ->setCellValue('D' . $kolom, $row->e_marker_name)
                            ->setCellValue('E' . $kolom, $row->n_saldo_awal);
                        $kolom++;
                        $no++;
                    }
                }

                /** sheet Customer sebagai referensi */
                $sheet = $spreadsheet;
                $sheet
                    ->createSheet()
                    ->setTitle("Master Panel");

                $sheet->setActiveSheetIndex(1)
                    ->setCellValue('A1', 'No')
                    ->setCellValue('B1', 'Kode Barang')
                    ->setCellValue('C1', 'Nama Barang')
                    ->setCellValue('D1', 'Warna / Motif')
                    ->setCellValue('E1', 'Size')
                    ->setCellValue('F1', 'Kode Material')
                    ->setCellValue('G1', 'Nama Material')
                    ->setCellValue('H1', 'Bagian')
                    ->setCellValue('I1', 'Kode Panel')
                    ->setCellValue('J1', 'Marker');

                foreach (range('A', 'J') as $columnID) {
                    $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }

                $query = $this->mmaster->get_list_panel();
                if ($query->num_rows() > 0) {
                    $kolom = 2;
                    foreach ($query->result() as $row) {
                        $sheet
                            ->setActiveSheetIndex(1)
                            ->setCellValue("A" . $kolom, $kolom - 1)
                            ->setCellValue("B" . $kolom, $row->i_product_wip)
                            ->setCellValue("C" . $kolom, $row->e_product_wipname)
                            ->setCellValue("D" . $kolom, $row->e_color_name)
                            ->setCellValue("E" . $kolom, $row->e_size_name)
                            ->setCellValue("F" . $kolom, $row->i_material)
                            ->setCellValue("G" . $kolom, $row->e_material_name)
                            ->setCellValue("H" . $kolom, $row->bagian)
                            ->setCellValue("I" . $kolom, $row->i_panel)
                            ->setCellValue("J" . $kolom, $row->e_marker_name);

                        $kolom++;
                    }

                    $sheet->getActiveSheet()->getStyle("A2:J$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                    $sheet->getActiveSheet()->getProtection()->setSheet(true);
                    $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
                }
                /** sheet brand */

                /** kembali ke sheet awal */
                $sheet->setActiveSheetIndex(0);
                $sheet->getActiveSheet()->setSelectedCell("A1");
            } elseif (in_array($type, [$this->KNITTING, $this->WARPING, $this->GREY])) {

                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A8', 'No')
                    ->setCellValue('B8', 'Kode Material')
                    ->setCellValue('C8', 'Nama Material')
                    ->setCellValue('D8', 'Saldo Awal')
                    ->setCellValue('E8', 'Saldo Awal Roll');

                /** formatting cells */
                $spreadsheet->getActiveSheet()->getStyle("B8:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $spreadsheet->getActiveSheet()->getStyle("D8:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


                /** kasih contoh */
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A9', '#')
                    ->setCellValue('B9', 'TMK0055')
                    ->setCellValue('C9', 'KAIN SGT 1 DARK GREY') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                    ->setCellValue('D9', '100')
                    ->setCellValue('E9', '3');

                // tambah fill color A8:C8
                setFillColorByRange($spreadsheet, 'A9:E9');

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A8:E8');
                $periode = str_replace('-', '', $periode);
                $get_data_eksisting = $this->mmaster->get_produksi_eksisting($periode, $i_bagian, $type);

                if ($get_data_eksisting->num_rows() > 0) {
                    $kolom = 10;
                    $no = 1;
                    foreach ($get_data_eksisting->result() as $row) {
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $kolom, $no)
                            ->setCellValue('B' . $kolom, $row->i_material)
                            ->setCellValue('C' . $kolom, $row->e_material_name)
                            ->setCellValue('D' . $kolom, $row->n_saldo_awal)
                            ->setCellValue('E' . $kolom, $row->n_saldo_awal_roll);
                        $kolom++;
                        $no++;
                    }
                }

                /** sheet Customer sebagai referensi */
                $sheet = $spreadsheet;
                $sheet
                    ->createSheet()
                    ->setTitle("Master Barang");

                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A1", "No")
                    ->setCellValue("B1", "Kode Material")
                    ->setCellValue("C1", "Nama Material")
                    ->setCellValue("D1", "Satuan");

                foreach (range('A', 'D') as $columnID) {
                    $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }

                $query = $this->mmaster->get_list_barang(null, $type);
                if ($query->num_rows() > 0) {
                    $kolom = 2;
                    foreach ($query->result() as $row) {
                        $sheet
                            ->setActiveSheetIndex(1)
                            ->setCellValue("A" . $kolom, $kolom - 1)
                            ->setCellValue("B" . $kolom, $row->i_material)
                            ->setCellValue("C" . $kolom, $row->e_material_name)
                            ->setCellValue("D" . $kolom, $row->e_satuan_name);

                        $kolom++;
                    }

                    $sheet->getActiveSheet()->getStyle("A2:D$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                    $sheet->getActiveSheet()->getProtection()->setSheet(true);
                    $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
                }

                /** kembali ke sheet awal */
                $sheet->setActiveSheetIndex(0);
                $sheet->getActiveSheet()->setSelectedCell("A1");
            } else {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A8', 'No')
                    ->setCellValue('B8', 'Kode Barang')
                    ->setCellValue('C8', 'Nama Barang')
                    ->setCellValue('D8', 'Warna / Motif')
                    ->setCellValue('E8', 'Size')
                    ->setCellValue('F8', 'Saldo Awal Bagus')
                    ->setCellValue('G8', 'Saldo Awal Repair');

                /** formatting cells */
                $spreadsheet->getActiveSheet()->getStyle("B8:E2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                $spreadsheet->getActiveSheet()->getStyle("F8:G2000")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER);


                /** kasih contoh */
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue('A9', '#')
                    ->setCellValue('B9', 'BRG0001')
                    ->setCellValue('C9', 'GENDONGAN BAYI BESAR') // ini cuma contoh, nanti di excelnya diisi nama supplier yang sesuai dengan kode suppliernya
                    ->setCellValue('D9', 'HIJAU DAUN')
                    ->setCellValue('E9', 'ALL SIZE')
                    ->setCellValue('F9', '100')
                    ->setCellValue('G9', '50');

                // tambah fill color A8:C8
                setFillColorByRange($spreadsheet, 'A9:G9');


                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A8:G8');
                $periode = str_replace('-', '', $periode);
                $get_data_eksisting = $this->mmaster->get_produksi_eksisting($periode, $i_bagian, $type);
                if ($get_data_eksisting->num_rows() > 0) {
                    $kolom = 10;
                    $no = 1;
                    foreach ($get_data_eksisting->result() as $row) {
                        $spreadsheet->setActiveSheetIndex(0)
                            ->setCellValue('A' . $kolom, $no)
                            ->setCellValue('B' . $kolom, $row->i_product_base)
                            ->setCellValue('C' . $kolom, $row->e_product_basename)
                            ->setCellValue('D' . $kolom, $row->e_color_name)
                            ->setCellValue('E' . $kolom, $row->e_size_name)
                            ->setCellValue('F' . $kolom, $row->n_saldo_awal_bagus)
                            ->setCellValue('G' . $kolom, $row->n_saldo_awal_repair);
                        $kolom++;
                        $no++;
                    }
                }

                /** sheet Customer sebagai referensi */
                $sheet = $spreadsheet;
                $sheet
                    ->createSheet()
                    ->setTitle("Master Barang");

                $sheet
                    ->setActiveSheetIndex(1)
                    ->setCellValue("A1", "No")
                    ->setCellValue("B1", "Kode Barang")
                    ->setCellValue("C1", "Nama Barang")
                    ->setCellValue("D1", "Warna / Motif")
                    ->setCellValue("E1", "Size");

                foreach (range('A', 'E') as $columnID) {
                    $sheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }
                $query = $this->mmaster->get_list_barang();
                if ($query->num_rows() > 0) {
                    $kolom = 2;
                    foreach ($query->result() as $row) {
                        $sheet
                            ->setActiveSheetIndex(1)
                            ->setCellValue("A" . $kolom, $kolom - 1)
                            ->setCellValue("B" . $kolom, $row->i_product_base)
                            ->setCellValue("C" . $kolom, $row->e_product_basename)
                            ->setCellValue("D" . $kolom, $row->e_color_name)
                            ->setCellValue("E" . $kolom, $row->e_size_name);

                        $kolom++;
                    }

                    $sheet->getActiveSheet()->getStyle("A2:G$kolom")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                    $sheet->getActiveSheet()->getProtection()->setSheet(true);
                    $sheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
                }
                /** sheet brand */

                /** kembali ke sheet awal */
                $sheet->setActiveSheetIndex(0);
                $sheet->getActiveSheet()->setSelectedCell("A1");
            }

            $nama_file = "Template_" . str_replace(' ', '_', $gudang_name) . "_" . $periode . ".xlsx";
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Laporan tidak dikenali'
            ]);
            return;
        }
        $writer = new Xlsx($spreadsheet);
        $nama_file = preg_replace('/[^\w\s\-\(\)\.]/u', '', $nama_file);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();
        $response =  array(
            'file'      => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => true,
        );
        die(json_encode($response));
    }

    public function import()
    {
        ini_set('memory_limit', '-1');
        header('Content-Type: application/json');

        $tmpFilePath = $_FILES['file_upload']['tmp_name'] ?? null;
        $nameFile    = $_FILES['file_upload']['name'] ?? null;

        $uploaddir = "./import/";
        $periode   = _post('periode') ?? date('Ym');
        $key       = _post('key');
        $title     = _post('title');
        $i_menu    = _post('i_menu');
        $i_bagian  = _post('i_bagian');
        $id_supplier = _post('i_supplier');
        $i_type    = _post('i_type');
        if ($i_type == '' || $i_type == 'undefined') {
            $i_type = $this->mmaster->get_detail_bagian($i_bagian, 'i_type');
        }

        if (!$tmpFilePath) {
            echo json_encode([
                'status' => false,
                'message' => 'File tidak ditemukan'
            ]);
            return;
        }

        if (!is_dir($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }

        $uploadFile = $uploaddir . time() . '_' . $nameFile;

        if (!move_uploaded_file($tmpFilePath, $uploadFile)) {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal upload file'
            ]);
            return;
        }

        try {
            $spreadsheet = IOFactory::load($uploadFile);
            $sheet = $spreadsheet->getActiveSheet();

            $highestRow = $sheet->getHighestRow();

            $data_valid = [];
            $data_invalid = [];
            $duplicate_excel = [];

            /* =========================
            HANDLE KEY: upload_piutang
            ========================== */
            if ($key == 'upload_piutang') {

                $periode_template = $sheet->getCell('A5')->getValue();
                $periode_template = trim(str_replace('Periode : ', '', $periode_template));

                if ($periode_template != $periode) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Periode tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 9; $n <= $highestRow; $n++) {

                    $i_customer = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));

                    if ($i_customer == '') {
                        break;
                    }

                    $row = [
                        'i_customer'      => $i_customer,
                        'e_customer_name' => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                        'v_saldo_awal'    => (float) $sheet->getCell('D' . $n)->getValue(),
                        'errors'          => [],
                    ];

                    $is_valid = true;

                    /* VALIDASI CUSTOMER */
                    if (empty($row['i_customer']) || !isset($this->data_customer[$row['i_customer']])) {
                        $row['errors']['i_customer'] = 'Kode Customer tidak ditemukan di database / tidak aktif';
                        $is_valid = false;
                    }

                    /* DUPLIKAT DI EXCEL */
                    if (isset($duplicate_excel[$i_customer])) {
                        $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode customer yang sama di dalam excel';
                        $is_valid = false;
                    } else {
                        $duplicate_excel[$i_customer] = true;
                    }

                    /* MASUKKAN KE LIST */
                    if ($is_valid) {
                        $row['id_customer'] = $this->data_customer[trim(strtoupper($row['i_customer']))]['id'];
                        $data_valid[] = $row;
                    } else {
                        $data_invalid[] = $row;
                    }
                }
            } elseif ($key == 'upload_hutang') {

                $periode_template = $sheet->getCell('A5')->getValue();
                $periode_template = trim(str_replace('Periode : ', '', $periode_template));

                if ($periode_template != $periode) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Periode tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 9; $n <= $highestRow; $n++) {

                    $i_supplier = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));

                    if ($i_supplier == '') {
                        break;
                    }

                    $row = [
                        'i_supplier'      => $i_supplier,
                        'e_supplier_name' => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                        'v_saldo_awal'    => (float) $sheet->getCell('D' . $n)->getValue(),
                        'errors'          => [],
                    ];

                    $is_valid = true;

                    /* VALIDASI SUPPLIER */
                    if (empty($row['i_supplier']) || !isset($this->data_supplier[$row['i_supplier']])) {
                        $row['errors']['i_supplier'] = 'Kode Supplier tidak ditemukan di database / tidak aktif';
                        $is_valid = false;
                    }

                    /* DUPLIKAT DI EXCEL */
                    if (isset($duplicate_excel[$i_supplier])) {
                        $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode supplier yang sama di dalam excel';
                        $is_valid = false;
                    } else {
                        $duplicate_excel[$i_supplier] = true;
                    }

                    /* MASUKKAN KE LIST */
                    if ($is_valid) {
                        $row['id_supplier'] = $this->data_supplier[trim(strtoupper($row['i_supplier']))]['id'];
                        $data_valid[] = $row;
                    } else {
                        $data_invalid[] = $row;
                    }
                }

            } elseif ($key == 'upload_kas_bank') {

                $periode_template = $sheet->getCell('A5')->getValue();
                $periode_template = trim(str_replace('Periode : ', '', $periode_template));

                if ($periode_template != $periode) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Periode tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 9; $n <= $highestRow; $n++) {

                    $i_coa = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));

                    if ($i_coa == '') {
                        break;
                    }

                    $row = [
                        'i_coa'           => $i_coa,
                        'e_coa_name'      => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                        'v_saldo_awal'    => (float) $sheet->getCell('D' . $n)->getValue(),
                        'errors'          => [],
                    ];

                    $is_valid = true;

                    /* VALIDASI COA */
                    if (empty($row['i_coa']) || !isset($this->data_coa[$row['i_coa']])) {
                        $row['errors']['i_coa'] = 'Kode COA tidak ditemukan di database / tidak aktif';
                        $is_valid = false;
                    }

                    /* DUPLIKAT DI EXCEL */
                    if (isset($duplicate_excel[$i_coa])) {
                        $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode coa yang sama di dalam excel';
                        $is_valid = false;
                    } else {
                        $duplicate_excel[$i_coa] = true;
                    }

                    /* MASUKKAN KE LIST */
                    if ($is_valid) {
                        $data_valid[] = $row;
                    } else {
                        $data_invalid[] = $row;
                    }
                }
            } elseif ($key == 'upload_gudang') {
                $periode_template = $sheet->getCell('A5')->getValue();
                $periode_template = trim(str_replace('Periode : ', '', $periode_template));
                $bagian_template = $sheet->getCell('A6')->getValue();
                $bagian_template = trim(str_replace('Gudang : ', '', $bagian_template));

                if ($periode_template != $periode) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Periode tidak sesuai dengan template'
                    ]);
                    return;
                }

                if ($bagian_template != $i_bagian) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Bagian tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 10; $n <= $highestRow; $n++) {

                    if ($i_type != '04') {
                        $i_material = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));

                        if ($i_material == '') {
                            break;
                        }

                        $row = [
                            'i_material'      => $i_material,
                            'e_material_name' => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                            'n_saldo_awal'    => (float) $sheet->getCell('D' . $n)->getValue(),
                            'errors'          => [],
                        ];

                        $is_valid = true;

                        /* VALIDASI MATERIAL */
                        if (empty($row['i_material']) || !isset($this->data_material[$row['i_material']])) {
                            $row['errors']['i_material'] = 'Kode Material tidak ditemukan di database / tidak aktif';
                            $is_valid = false;
                        }

                        /* DUPLIKAT DI EXCEL */
                        if (isset($duplicate_excel[$i_material])) {
                            $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode material yang sama di dalam excel';
                            $is_valid = false;
                        } else {
                            $duplicate_excel[$i_material] = true;
                        }

                        /* MASUKKAN KE LIST */
                        if ($is_valid) {
                            $row['id_material'] = $this->data_material[trim(strtoupper($row['i_material']))]['id'];
                            $data_valid[] = $row;
                        } else {
                            $data_invalid[] = $row;
                        }
                    } else {
                        $i_product_base = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));
                        $e_color = strtoupper(trim($sheet->getCell('D' . $n)->getValue()));
                        $e_size = strtoupper(trim($sheet->getCell('E' . $n)->getValue()));
                        $i_product_motif = $i_product_base . '|' . $e_color;
                        $i_product_full = $i_product_base . '|' . $e_color . '|' . strtoupper($e_size);
                        $i_product_full = normalize_text($i_product_full);

                        if ($i_product_base == '' && $e_color == '' && $e_size == '') {
                            break;
                        }

                        $row = [
                            'i_product_full'        => $i_product_full,
                            'i_product_motif'       => $i_product_motif,
                            'i_product_base'        => $i_product_base,
                            'e_product_basename'    => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                            'e_color_name'          => $e_color,
                            'e_size_name'           => $e_size,
                            'n_saldo_awal_bagus'    => (float) $sheet->getCell('F' . $n)->getValue(),
                            'n_saldo_awal_gradeb'   => (float) $sheet->getCell('G' . $n)->getValue(),
                            'errors'                => [],
                        ];

                        $is_valid = true;

                        /* VALIDASI BARANG */

                        if (empty($i_product_base) || !isset($this->data_barang[$i_product_base])) {
                            $row['errors']['i_product_base'] = 'Kode Barang : ' . $i_product_base . ' tidak ditemukan di database / tidak aktif';
                            $is_valid = false;
                        }

                        if (empty($i_product_motif) || !isset($this->data_barang[$i_product_motif])) {
                            $row['errors']['i_product_motif'] = 'Warna / Motif : ' . $e_color . ' tidak ditemukan di database kode :' . $i_product_base;
                            $is_valid = false;
                        }

                        if (empty($i_product_full) || !isset($this->data_barang[$i_product_full])) {
                            $row['errors']['i_product_full'] = 'Size : ' . $e_size . ' tidak ditemukan di database kode : ' . $i_product_base . ' warna / motif : ' . $e_color;
                            $is_valid = false;
                        }

                        /* DUPLIKAT DI EXCEL */
                        if (isset($duplicate_excel[$i_product_full])) {
                            $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode, motif, size yang sama di dalam excel';
                            $is_valid = false;
                        } else {
                            $duplicate_excel[$i_product_full] = true;
                        }

                        /* MASUKKAN KE LIST */
                        if ($is_valid) {
                            $row['id_product_base'] = $this->data_barang[$i_product_full]['id'] ?? null;
                            $data_valid[] = $row;
                        } else {
                            $data_invalid[] = $row;
                        }
                    }
                }


            } elseif ($key == 'upload_makloon') {
                $periode_template = $sheet->getCell('A5')->getValue();
                $periode_template = trim(str_replace('Periode : ', '', $periode_template));
                $type_template = $sheet->getCell('A6')->getValue();
                $type_template = trim(str_replace('Type : ', '', $type_template));
                $supplier_template = $sheet->getCell('A7')->getValue();
                $supplier_template = trim(str_replace('Supplier : ', '', $supplier_template));

                if ($periode_template != $periode) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Periode tidak sesuai dengan template'
                    ]);
                    return;
                }

                if ($type_template != $i_type) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Type tidak sesuai dengan template'
                    ]);
                    return;
                }

                if ($supplier_template != $id_supplier) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Supplier tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 11; $n <= $highestRow; $n++) {
                    $i_product_base = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));
                    $e_color = strtoupper(trim($sheet->getCell('D' . $n)->getValue()));
                    $e_size = strtoupper(trim($sheet->getCell('E' . $n)->getValue()));
                    $i_product_motif = $i_product_base . '|' . $e_color;
                    $i_product_full = $i_product_base . '|' . $e_color . '|' . strtoupper($e_size);
                    $i_product_full = normalize_text($i_product_full);

                    if ($i_product_base == '' && $e_color == '' && $e_size == '') {
                        break;
                    }

                    $row = [
                        'i_product_full'        => $i_product_full,
                        'i_product_motif'       => $i_product_motif,
                        'i_product_base'        => $i_product_base,
                        'e_product_basename'    => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                        'e_color_name'          => $e_color,
                        'e_size_name'           => $e_size,
                        'n_saldo_awal'          => (float) $sheet->getCell('F' . $n)->getValue(),
                        'errors'                => [],
                    ];

                    $is_valid = true;

                    /* VALIDASI BARANG */

                    if (empty($i_product_base) || !isset($this->data_barang[$i_product_base])) {
                        $row['errors']['i_product_base'] = 'Kode Barang : ' . $i_product_base . ' tidak ditemukan di database / tidak aktif';
                        $is_valid = false;
                    }

                    if (empty($i_product_motif) || !isset($this->data_barang[$i_product_motif])) {
                        $row['errors']['i_product_motif'] = 'Warna / Motif : ' . $e_color . ' tidak ditemukan di database kode :' . $i_product_base;
                        $is_valid = false;
                    }

                    if (empty($i_product_full) || !isset($this->data_barang[$i_product_full])) {
                        $row['errors']['i_product_full'] = 'Size : ' . $e_size . ' tidak ditemukan di database kode : ' . $i_product_base . ' warna / motif : ' . $e_color;
                        $is_valid = false;
                    }

                    /* DUPLIKAT DI EXCEL */
                    if (isset($duplicate_excel[$i_product_full])) {
                        $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode, motif, size yang sama di dalam excel';
                        $is_valid = false;
                    } else {
                        $duplicate_excel[$i_product_full] = true;
                    }

                    /* MASUKKAN KE LIST */
                    if ($is_valid) {
                        $row['id_product_base'] = $this->data_barang[$i_product_full]['id'] ?? null;
                        $data_valid[] = $row;
                    } else {
                        $data_invalid[] = $row;
                    }
                }
            } elseif ($key == 'upload_produksi') {
                $periode_template = $sheet->getCell('A5')->getValue();
                $periode_template = trim(str_replace('Periode : ', '', $periode_template));
                $bagian_template = $sheet->getCell('A6')->getValue();
                $bagian_template = trim(str_replace('Gudang : ', '', $bagian_template));

                if ($periode_template != $periode) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Periode tidak sesuai dengan template'
                    ]);
                    return;
                }

                if ($bagian_template != $i_bagian) {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Bagian tidak sesuai dengan template'
                    ]);
                    return;
                }

                for ($n = 10; $n <= $highestRow; $n++) {

                    if ($i_type == '08') {
                        $i_product_wip = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));
                        $i_panel = strtoupper(trim($sheet->getCell('C' . $n)->getValue()));
                        $e_marker_name = strtoupper(trim($sheet->getCell('D' . $n)->getValue()));
                        $i_panel_marker = $i_panel . '_' . $e_marker_name;

                        if ($i_panel == '' && $e_marker_name == '') {
                            break;
                        }

                        $row = [
                            'i_product_wip'         => $i_product_wip,
                            'i_panel'               => $i_panel,
                            'i_panel_marker'        => $i_panel_marker,
                            'e_marker_name'         => $e_marker_name,
                            'n_saldo_awal'          => (float) $sheet->getCell('E' . $n)->getValue(),
                            'errors'                => [],
                        ];

                        $is_valid = true;

                        /* VALIDASI BARANG */

                        if (empty($i_product_wip) || !isset($this->data_panel[$i_product_wip])) {
                            $row['errors']['i_product_wip'] = 'Kode WIP : ' . $i_product_wip . ' tidak ditemukan di database / tidak aktif';
                            $is_valid = false;
                        }

                        if (empty($i_panel) || !isset($this->data_panel[$i_panel])) {
                            $row['errors']['i_panel'] = 'Kode Panel : ' . $i_panel . ' tidak ditemukan di database / tidak aktif';
                            $is_valid = false;
                        }

                        if (empty($i_panel_marker) || !isset($this->data_panel[$i_panel_marker])) {
                            $row['errors']['i_panel_marker'] = 'Marker : ' . $e_marker_name . ' tidak ditemukan di database';
                            $is_valid = false;
                        }

                        /* DUPLIKAT DI EXCEL */
                        if (isset($duplicate_excel[$i_panel_marker])) {
                            $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode, motif, size yang sama di dalam excel';
                            $is_valid = false;
                        } else {
                            $duplicate_excel[$i_panel_marker] = true;
                        }

                        /* MASUKKAN KE LIST */
                        if ($is_valid) {
                            $row['id_panel_item'] = $this->data_panel[$i_panel_marker]['id'] ?? null;
                            $data_valid[] = $row;
                        } else {
                            $data_invalid[] = $row;
                        }
                    } elseif (in_array($i_type, $this->type_group_tekstil)) {
                        /** grey ada kolom roll */
                        $i_material = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));

                        if ($i_material == '') {
                            break;
                        }

                        $row = [
                            'i_material'      => $i_material,
                            'e_material_name' => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                            'n_saldo_awal'    => (float) $sheet->getCell('D' . $n)->getValue(),
                            'n_saldo_awal_roll'    => (float) $sheet->getCell('E' . $n)->getValue(),
                            'errors'          => [],
                        ];

                        $is_valid = true;

                        /* VALIDASI MATERIAL */
                        if (empty($row['i_material']) || !isset($this->data_material[$row['i_material']])) {
                            $row['errors']['i_material'] = 'Kode Material tidak ditemukan di database / tidak aktif';
                            $is_valid = false;
                        }

                        /* DUPLIKAT DI EXCEL */
                        if (isset($duplicate_excel[$i_material])) {
                            $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode material yang sama di dalam excel';
                            $is_valid = false;
                        } else {
                            $duplicate_excel[$i_material] = true;
                        }

                        /* MASUKKAN KE LIST */
                        if ($is_valid) {
                            $row['id_material'] = $this->data_material[trim(strtoupper($row['i_material']))]['id'];
                            $data_valid[] = $row;
                        } else {
                            $data_invalid[] = $row;
                        }
                        /** grey ada kolom roll */
                    } else {
                        $i_product_base = strtoupper(trim($sheet->getCell('B' . $n)->getValue()));
                        $e_color = strtoupper(trim($sheet->getCell('D' . $n)->getValue()));
                        $e_size = strtoupper(trim($sheet->getCell('E' . $n)->getValue()));
                        $i_product_motif = $i_product_base . '|' . $e_color;
                        $i_product_full = $i_product_base . '|' . $e_color . '|' . strtoupper($e_size);
                        $i_product_full = normalize_text($i_product_full);

                        if ($i_product_base == '' && $e_color == '' && $e_size == '') {
                            break;
                        }

                        $row = [
                            'i_product_full'        => $i_product_full,
                            'i_product_motif'       => $i_product_motif,
                            'i_product_base'        => $i_product_base,
                            'e_product_basename'    => strtoupper(trim($sheet->getCell('C' . $n)->getValue())),
                            'e_color_name'          => $e_color,
                            'e_size_name'           => $e_size,
                            'n_saldo_awal_bagus'    => (float) $sheet->getCell('F' . $n)->getValue(),
                            'n_saldo_awal_repair'   => (float) $sheet->getCell('G' . $n)->getValue(),
                            'errors'                => [],
                        ];

                        $is_valid = true;

                        /* VALIDASI BARANG */

                        if (empty($i_product_base) || !isset($this->data_barang[$i_product_base])) {
                            $row['errors']['i_product_base'] = 'Kode Barang : ' . $i_product_base . ' tidak ditemukan di database / tidak aktif';
                            $is_valid = false;
                        }

                        if (empty($i_product_motif) || !isset($this->data_barang[$i_product_motif])) {
                            $row['errors']['i_product_motif'] = 'Warna / Motif : ' . $e_color . ' tidak ditemukan di database kode :' . $i_product_base;
                            $is_valid = false;
                        }

                        if (empty($i_product_full) || !isset($this->data_barang[$i_product_full])) {
                            $row['errors']['i_product_full'] = 'Size : ' . $e_size . ' tidak ditemukan di database kode : ' . $i_product_base . ' warna / motif : ' . $e_color;
                            $is_valid = false;
                        }

                        /* DUPLIKAT DI EXCEL */
                        if (isset($duplicate_excel[$i_product_full])) {
                            $row['errors']['duplicate_excel'] = 'Data duplikat di excel, pastikan tidak ada kode, motif, size yang sama di dalam excel';
                            $is_valid = false;
                        } else {
                            $duplicate_excel[$i_product_full] = true;
                        }

                        /* MASUKKAN KE LIST */
                        if ($is_valid) {
                            $row['id_product_base'] = $this->data_barang[$i_product_full]['id'] ?? null;
                            $data_valid[] = $row;
                        } else {
                            $data_invalid[] = $row;
                        }
                    }
                }
            } else {
                echo json_encode([
                    'status' => false,
                    'message' => 'Laporan tidak dikenali'
                ]);
                return;
            }

            /* =========================
            RESPONSE VIEW
            ========================== */

            $viewdata = [
                'folder'     => $this->global['folder'],
                'title'      => 'Review Import ' . $title,
                'title_list' => 'List ' . $this->global['title'],
                'params'     => $key,
                'periode'    => $periode,
                'i_bagian'   => $i_bagian,
                'id_supplier' => $id_supplier,
                'i_type'     => $i_type,
                'i_menu'     => $i_menu,
                'data'       => [
                    'valid'   => $data_valid,
                    'invalid' => $data_invalid
                ],
                'type_group_tekstil' => $this->type_group_tekstil
            ];

            /* cleanup file */
            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => true,
                'html'   => $this->load->view(
                    $this->global['folder'] . '/vformreview_import',
                    $viewdata,
                    true
                )
            ]);
            return;
        } catch (Exception $e) {

            if (file_exists($uploadFile)) {
                unlink($uploadFile);
            }

            echo json_encode([
                'status' => false,
                'message' => $e->getMessage()
            ]);
            return;
        }
    }

    public function simpan_upload()
    {
        $i_menu = _post('i_menu');

        $data = check_role($i_menu, 9);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }
        /** response */
        $response = [
            'status' => 'error',
            'message' => 'An Error Occured'
        ];

        $items = $this->input->post('items');
        if (empty($items)) {
            echo json_encode($response);
            return;
        }

        $this->db->trans_begin();

        $params = _post('params');
        $periode = _post('periode');
        $i_type = _post('i_type');
        $i_bagian = _post('i_bagian');
        $id_supplier = _post('id_supplier');
        if ($periode != '' && $periode != null) {
            $periode = str_replace('-', '', $periode);
        }

        if ($params == 'upload_piutang') {
            if ($items) {
                $this->mmaster->delete_saldo_piutang($periode);
            }
            foreach ($items as $item) {
                $id_customer = $item['id_customer'];
                $v_saldo_awal = $item['v_saldo_awal'];
                if ($v_saldo_awal != 0) {
                    $this->mmaster->insert_saldo_piutang($id_customer, $v_saldo_awal, $periode);
                }
            }
        } elseif ($params == 'upload_hutang') {
            if ($items) {
                $this->mmaster->delete_saldo_hutang($periode);
            }
            foreach ($items as $item) {
                $id_supplier = $item['id_supplier'];
                $v_saldo_awal = $item['v_saldo_awal'];
                if ($v_saldo_awal != 0) {
                    $this->mmaster->insert_saldo_hutang($id_supplier, $v_saldo_awal, $periode);
                }
            }
        } elseif ($params == 'upload_kas_bank') {
            if ($items) {
                $this->mmaster->delete_saldo_kas_bank($periode);
            }
            foreach ($items as $item) {
                $i_coa = $item['i_coa'];
                $v_saldo_awal = $item['v_saldo_awal'];
                if ($v_saldo_awal != 0) {
                    $this->mmaster->insert_saldo_kas_bank($i_coa, $v_saldo_awal, $periode);
                }
            }
        } elseif ($params == 'upload_gudang') {
            if ($items) {
                $this->mmaster->delete_saldo_gudang($periode, $i_bagian, $i_type);
            }
            foreach ($items as $item) {
                $id_product = $item['id_product'];
                $i_product = $item['i_product'];
                $n_saldo_awal = $item['n_saldo_awal'];
                $n_saldo_awal_gradeb = $item['n_saldo_awal_gradeb'] ?? 0;
                if ($n_saldo_awal != 0 || $n_saldo_awal_gradeb != 0) {
                    $this->mmaster->insert_saldo_gudang($id_product, $i_product, $n_saldo_awal, $periode, $i_bagian, $i_type, $n_saldo_awal_gradeb);
                }
            }
        } elseif ($params == 'upload_makloon') {
            if ($items) {
                $this->mmaster->delete_saldo_makloon($periode, $id_supplier, $i_type);
            }
            foreach ($items as $item) {
                $id_product = $item['id_product'];
                $n_saldo_awal = $item['n_saldo_awal'];
                if ($n_saldo_awal != 0) {
                    $this->mmaster->insert_saldo_makloon($id_product, $n_saldo_awal, $periode, $id_supplier, $i_type);
                }
            }
        } elseif ($params == 'upload_produksi') {
            if ($items) {
                $this->mmaster->delete_saldo_produksi($periode, $i_bagian, $i_type);
            }

            foreach ($items as $item) {
                $id_product = $item['id_product'];
                $i_product = $item['i_product'];
                $n_saldo_awal = $item['n_saldo_awal'];
                $n_saldo_awal_repair = $item['n_saldo_awal_repair'] ?? 0;
                $i_panel = null;
                if (@$item['i_panel'] != null) {
                    $i_panel = $item['i_panel'];
                }

                /** grey */
                $n_saldo_awal_roll = $item['n_saldo_awal_roll'] ?? 0;

                if ($n_saldo_awal != 0 || $n_saldo_awal_repair != 0 || $n_saldo_awal_roll != 0) {
                    $this->mmaster->insert_saldo_produksi($id_product, $i_product, $n_saldo_awal, $periode, $i_bagian, $i_type, $n_saldo_awal_repair, $n_saldo_awal_roll, $i_panel);
                }
            }
        } else {
            echo json_encode($response);
            return;
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $response['message'] = "Error model";
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Upload Master Brand, Company:' . $this->session->userdata('id_company'));

            $response['status'] = 'success';
            $response['message'] = "Data uploaded successfully!";
        }

        echo json_encode($response);
    }

    public function get_list_supplier()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all supplier */
        $all_supplier = [];
        $query = $this->mmaster->get_supplier_makloon($q);
        foreach ($query->result() as $row) {
            $all_supplier[] = [
                'id' => $row->id,
                'text' => $row->i_supplier . ' - ' . $row->e_supplier_name,
                'name' => $row->e_supplier_name
            ];
        }

        /* if ($query->num_rows() > 0) {
            $all_supplier[] = [
                'id' => 0,
                'text' => 'SEMUA SUPPLIER',
                'name' => 'SEMUA SUPPLIER'
            ];
        }

        usort($all_supplier, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        }); */

        if (count($all_supplier) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_supplier;
        }

        echo json_encode($response);
    }

    public function get_list_customer()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all customer */
        $all_customer = [];
        $query = $this->mmaster->get_customer($q);
        foreach ($query->result() as $row) {
            $all_customer[] = [
                'id' => $row->id,
                'text' => $row->i_customer . ' - ' . $row->e_customer_name,
                'name' => $row->e_customer_name
            ];
        }

        if ($query->num_rows() > 0) {
            $all_customer[] = [
                'id' => 0,
                'text' => 'SEMUA CUSTOMER',
                'name' => 'SEMUA CUSTOMER'
            ];
        }

        usort($all_customer, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        if (count($all_customer) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_customer;
        }

        echo json_encode($response);
    }

    public function get_list_type()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all type */
        $all_type = [];
        $query = $this->mmaster->get_type($q);
        foreach ($query->result() as $row) {
            $all_type[] = [
                'id' => $row->i_type,
                'text' => $row->i_type . ' - ' . $row->e_type_name,
                'name' => $row->e_type_name
            ];
        }

        /* if ($query->num_rows() > 0) {
            $all_type[] = [
                'id' => '00',
                'text' => 'SEMUA TIPE',
                'name' => 'SEMUA TIPE'
            ];
        }

        usort($all_type, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        }); */

        if (count($all_type) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_type;
        }

        echo json_encode($response);
    }

    public function get_list_bagian()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        // $i_type = $this->input->get('i_type');
        /** custom all bagian */
        $all_bagian = [];
        $query = $this->mmaster->get_bagian($q);
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'id' => $row->i_bagian,
                'text' => $row->i_bagian . ' - ' . $row->e_bagian_name,
                'name' => $row->e_type_name
            ];
        }

        /* if ($query->num_rows() > 0) {
            $all_bagian[] = [
                'id' => '00',
                'text' => 'SEMUA BAGIAN',
                'name' => 'SEMUA BAGIAN'
            ];
        } */

        usort($all_bagian, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        if (count($all_bagian) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_bagian;
        }

        echo json_encode($response);
    }

    public function get_list_bagian_gudang()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        $q = trim($q);
        /** custom all bagian */
        $all_bagian = [];
        $query = $this->mmaster->get_bagian_gudang($q);
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'id' => $row->i_bagian,
                'text' => $row->e_bagian_name,
                'name' => $row->e_type_name
            ];
        }

        /* if (@$all_bagian['id']['GDJD00'] == null) {
            $all_bagian[] = [
                'id' => 'GDJD00',
                'text' => 'GUDANG JADI (ALL)',
                'name' => 'GUDANG JADI'
            ];
        } */

        usort($all_bagian, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        if (count($all_bagian) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_bagian;
        }

        echo json_encode($response);
    }

    public function get_list_bagian_unit_jahit()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $list_bagian_unit_jahit = $this->mmaster->list_bagian_unit_jahit;
        if (count($list_bagian_unit_jahit) > 0) {
            $response['message'] = 'success';
            $response['data'] = $list_bagian_unit_jahit;
        }

        echo json_encode($response);
    }

    public function get_list_bagian_unit_jahit_eksternal()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $dfrom = strtoupper($this->input->get('dfrom'));
        $dfrom = date('Y-m-d', strtotime($dfrom));

        $dto = strtoupper($this->input->get('dto'));
        $dto = date('Y-m-d', strtotime($dto));

        $query = $this->mmaster->query_bagian_unit_jahit_eksternal($cari, $dfrom, $dto);
        foreach ($query->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => "$row->i_bagian - $row->e_bagian_name",
                'name'  => $row->name,
            );
        }

        if (count($filter) > 0) {
            // Add the new element to the first position
            array_unshift($filter, [
                'id'    => '0',
                'text'  => "Semua Eksternal",
                'name'  => '-',
            ]);
        }

        echo json_encode($filter);
    }

    public function get_list_bagian_unit_packing_eksternal()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $dfrom = strtoupper($this->input->get('dfrom'));
        $dfrom = date('Y-m-d', strtotime($dfrom));

        $dto = strtoupper($this->input->get('dto'));
        $dto = date('Y-m-d', strtotime($dto));

        $query = $this->mmaster->query_bagian_unit_packing_eksternal($cari, $dfrom, $dto);
        foreach ($query->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => "$row->i_bagian - $row->e_bagian_name",
                'name'  => $row->name,
            );
        }

        if (count($filter) > 0) {
            $all_filtered = [
                [
                    'id'    => '0',
                    'text'  => "Semua",
                    'name'  => '-',
                ],
                [
                    'id'    => '00',
                    'text'  => "Semua Internal",
                    'name'  => '-',
                ],
                [
                    'id'    => '000',
                    'text'  => "Semua Eksternal",
                    'name'  => '-',
                ],
            ];

            // Add the new element to the first position
            array_unshift($filter, ...$all_filtered);
        }

        echo json_encode($filter);
    }

    public function get_list_bagian_unit_cutting_eksternal()
    {
        $filter = [];
        $cari = strtoupper($this->input->get('q'));
        $dfrom = strtoupper($this->input->get('dfrom'));
        $dfrom = date('Y-m-d', strtotime($dfrom));

        $dto = strtoupper($this->input->get('dto'));
        $dto = date('Y-m-d', strtotime($dto));

        $query = $this->mmaster->query_bagian_unit_cutting_eksternal($cari, $dfrom, $dto);
        foreach ($query->result() as $row) {
            $filter[] = array(
                'id'    => $row->id,
                'text'  => "$row->i_bagian - $row->e_bagian_name",
                'name'  => $row->name,
            );
        }

        if (count($filter) > 0) {
            $all_filtered = [
                [
                    'id'    => '0',
                    'text'  => "Semua",
                    'name'  => '-',
                ],
                [
                    'id'    => '00',
                    'text'  => "Semua Internal",
                    'name'  => '-',
                ],
                [
                    'id'    => '000',
                    'text'  => "Semua Eksternal",
                    'name'  => '-',
                ],
            ];

            // Add the new element to the first position
            array_unshift($filter, ...$all_filtered);
        }

        echo json_encode($filter);
    }

    public function get_list_i_bagian($i_type = null)
    {
        return $this->mmaster->get_list_i_bagian($i_type);
    }

    public function get_list_bagian_import()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_bagian = [];
        $query = $this->mmaster->get_bagian_import($q);
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'id' => $row->i_bagian,
                'text' => $row->i_bagian . ' - ' . $row->e_bagian_name,
                'name' => $row->e_type_name
            ];
        }

        usort($all_bagian, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        if (count($all_bagian) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_bagian;
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */
