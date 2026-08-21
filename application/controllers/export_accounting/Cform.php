<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21207';

    public $I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU = '01';
    public $I_TYPE_GUDANG_JADI = '04';
    public $I_TYPE_CUTTING = '07';
    public $I_TYPE_PENGESETAN = '08';
    public $I_TYPE_PENGADAAN = '09';
    public $I_TYPE_UNIT_JAHIT = '10';
    public $I_TYPE_UNIT_PACKING = '12';
    public $I_TYPE_GUDANG_SPAREPART = '19';
    public $I_TYPE_FINISHING = '23';
    public $I_TYPE_GUDANG_JASA = '36';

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
        $this->short = $this->session->userdata('short');
        $this->e_company_name = $this->session->userdata('e_company_name');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];

        $this->doc_qe = $data[0]['doc_qe'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'] . '/mmaster');
    }


    public function index()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Export All " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'all_role'      => $this->mmaster->get_all_role(),
            'list_bagian'   => $this->mmaster->get_list_bagian()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        $this->load->view('_template_filter_export', $data);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function export_laporan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->post('date_from'));
        $date_to = formatYmd($this->input->post('date_to'));
        $i_status = decrypt_url($this->input->post('i_status'));
        $laporan = $this->input->post('laporan');
        $type = $this->input->post('type');
        $nama_file = "";
        $ada_data = true;
        $i_bagian = $this->input->post('i_bagian');
        $i_type_group = $this->input->post('i_type_group');
        $periode = $this->input->post('periode');
        /** End Parameter */

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'size'   => 26
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => false,
                    'italic' => false,
                    'size'   => 11
                ],
                'borders' => [
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['rgb' => warna_rgb()],
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        // $abjad  = range('A', 'Z');
        $abjad = [];
        foreach (excelColumnRange('A', 'ZZ') as $row) {
            $abjad[] = $row;
        }
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $empat = 4;
        $lima = 5;
        if ($laporan == 'exp_mutasi_internal_makloon') {
            $loop = ['internal', 'makloon'];
            foreach ($loop as $key => $type) {
                $index = 0;
                $title = 'Laporan Proses Internal';
                if ($type == 'makloon') {
                    $index = 1;
                    $spreadsheet->createSheet();
                    $title = 'Laporan Proses Makloon';
                }
                $spreadsheet->setActiveSheetIndex($index);
                $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
                $spreadsheet->getActiveSheet()->setTitle($title);
                $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);
                $spreadsheet->getActiveSheet()->mergeCells("A1:Q1");
                $spreadsheet->getActiveSheet()->mergeCells("A2:Q2");
                $spreadsheet->getActiveSheet()->mergeCells("A3:Q3");
                $h = 5;
                $hh = 6;
                $hhh = 7;
                $spreadsheet->setActiveSheetIndex($index)
                    ->setCellValue('A1', $title)
                    ->setCellValue('A2', check_constant('NmPerusahaan'))
                    ->setCellValue('A3', "$date_from s/d $date_to")
                    ->setCellValue('A' . $h, 'No')
                    ->setCellValue('B' . $h, 'Nomor Dokumen')
                    ->setCellValue('C' . $h, 'Tanggal Dokumen')
                    ->setCellValue('D' . $h, 'Pengirim')
                    ->setCellValue('E' . $h, 'Jenis Makloon')
                    ->setCellValue('F' . $h, 'Supplier')
                    ->setCellValue('G' . $h, 'Masuk')
                    ->setCellValue('K' . $h, 'Nomor Dokumen')
                    ->setCellValue('L' . $h, 'Tanggal Dokumen')
                    ->setCellValue('M' . $h, 'Peneriam')
                    ->setCellValue('N' . $h, 'Keluar')
                    ->setCellValue('G' . $hh, 'Kode Material')
                    ->setCellValue('H' . $hh, 'Satuan')
                    ->setCellValue('I' . $hh, 'Nama Material')
                    ->setCellValue('J' . $hh, 'Qty')
                    ->setCellValue('N' . $hh, 'Kode Material')
                    ->setCellValue('O' . $hh, 'Satuan')
                    ->setCellValue('P' . $hh, 'Nama Material')
                    ->setCellValue('Q' . $hh, 'Qty');
                $spreadsheet->getActiveSheet()->mergeCells("A$h:A$hh");
                $spreadsheet->getActiveSheet()->mergeCells("B$h:B$hh");
                $spreadsheet->getActiveSheet()->mergeCells("C$h:C$hh");
                $spreadsheet->getActiveSheet()->mergeCells("D$h:D$hh");
                $spreadsheet->getActiveSheet()->mergeCells("E$h:E$hh");
                $spreadsheet->getActiveSheet()->mergeCells("F$h:F$hh");
                $spreadsheet->getActiveSheet()->mergeCells("K$h:K$hh");
                $spreadsheet->getActiveSheet()->mergeCells("L$h:L$hh");
                $spreadsheet->getActiveSheet()->mergeCells("M$h:M$hh");
                $spreadsheet->getActiveSheet()->mergeCells("G$h:J$h");
                $spreadsheet->getActiveSheet()->mergeCells("N$h:Q$h");

                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, 'A1:Q4');
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A$h:Q$hh");
                $spreadsheet->getActiveSheet()->freezePane("C$hhh");
                $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $laporan, $type, $i_status, false, '');
                if ($query->num_rows() > 0) {
                    $i = 7;
                    $x = 7;
                    $nomor = 1;
                    foreach ($query->result() as $row) {
                        $spreadsheet->setActiveSheetIndex($index)
                            ->setCellValue('A' . $i, $nomor)
                            ->setCellValue('B' . $i, $row->i_document_masuk)
                            ->setCellValue('C' . $i, ($row->d_document_masuk) ? Date::PHPToExcel($row->d_document_masuk) : '')
                            ->setCellValue('D' . $i, $row->e_bagian_pengirim)
                            ->setCellValue('E' . $i, $row->e_jenis_makloon)
                            ->setCellValue('F' . $i, $row->e_supplier_name)
                            ->setCellValue('G' . $i, $row->i_material_masuk)
                            ->setCellValue('H' . $i, $row->e_satuan_masuk)
                            ->setCellValue('I' . $i, $row->e_material_masuk)
                            ->setCellValue('J' . $i, $row->n_quantity_masuk)
                            ->setCellValue('K' . $i, $row->i_document_keluar)
                            ->setCellValue('L' . $i, ($row->d_document_keluar) ? Date::PHPToExcel($row->d_document_keluar) : '')
                            ->setCellValue('M' . $i, $row->e_bagian_penerima)
                            ->setCellValue('N' . $i, $row->i_material_keluar)
                            ->setCellValue('O' . $i, $row->e_satuan_keluar)
                            ->setCellValue('P' . $i, $row->e_material_keluar)
                            ->setCellValue('Q' . $i, $row->n_quantity_keluar);
                        $i++;
                        $nomor++;
                    }
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, 'A' . $x . ':Q' . ($i - 1));
                    $spreadsheet->getActiveSheet()
                        ->getStyle('C' . $x . ':C' . $i)
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                    $spreadsheet->getActiveSheet()
                        ->getStyle('L' . $x . ':L' . $i)
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                }/*  else {
                    $ada_data = false;
                } */
                /** End Sheet */
            }
            $nama_file = $this->short . '_Laporan_Proses_Internal_dan_Makloon_' . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_mutasi_hpp') {
            /** judul spreadsheet */
            $e_group_name = $this->mmaster->get_type_group_name($i_type_group);

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MUTASI HPP - $e_group_name")
                ->setCellValue("A3", "Periode : " . format_bulan($date_from) . " s/d " . format_bulan($date_to));
            $spreadsheet->getActiveSheet()->setTitle('mutasi_hpp');

            $query = $this->mmaster->data($search = '', $offset = '0', $limit = '0', $date_from, $date_to, $laporan, $type, $i_status, false, '', $periode, $i_type_group);
            $h = 5;

            /** default parameter excel */
            $params = [
                'spreadsheet' => $spreadsheet,
                'query' => $query,
                'sharedStyle' => [
                    'sharedStyle1' => $sharedStyle1,
                    'sharedStyle2' => $sharedStyle2,
                    'sharedStyle3' => $sharedStyle3,
                ],
                'helper' => [
                    'abjad' => $abjad,
                    'satu' => $satu,
                    'dua' => $dua,
                    'tiga' => $tiga,
                    'empat' => $empat,
                    'lima' => $lima,
                    'h' => $h
                ]
            ];

            switch ($i_type_group) {
                case $this->I_TYPE_CUTTING:
                    $this->export_excel_mutasi_hpp_cutting($params);
                    break;

                case $this->I_TYPE_PENGESETAN:
                    $this->export_excel_mutasi_hpp_pengesetan($params);
                    break;

                case $this->I_TYPE_PENGADAAN:
                    $this->export_excel_mutasi_hpp_pengadaan($params);
                    break;

                case $this->I_TYPE_UNIT_JAHIT:
                    $this->export_excel_mutasi_hpp_unit_jahit($params);
                    break;
                    break;

                case $this->I_TYPE_FINISHING:
                    $this->export_excel_mutasi_hpp_finishing($params);
                    break;

                case $this->I_TYPE_UNIT_PACKING:
                    $this->export_excel_mutasi_hpp_unit_packing($params);
                    break;

                case $this->I_TYPE_GUDANG_JADI:
                    $this->export_excel_mutasi_hpp_gudang_jadi($params);
                    break;
                    break;

                case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU:
                    $this->export_excel_mutasi_hpp_gudang_bahan_baku_pembantu($params);
                    break;
                    break;

                default:
                    break;
            }


            /** End Sheet */
            $suffix = date('Ymd_his');
            $nama_file = "mutasi_hpp_" . $e_group_name . "_" . $suffix . ".xlsx";
        }
        /** End if */

        $writer = new Xls($spreadsheet);

        if ($laporan == 'exp_mutasi_hpp') {
            $writer = new Xlsx($spreadsheet);
        }

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();
        $response =  array(
            'file'      => "data:application/vnd.ms-excel;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => $ada_data,
        );
        die(json_encode($response));
    }

    private function export_excel_mutasi_hpp_cutting($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];


        $header = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Satuan',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Masuk Dari Gudang Qty',
            'Masuk Dari Gudang Rp',
            'Keluar Pengesetan Qty',
            'Keluar Pengesetan Rp',
            'Keluar Retur Gudang Qty',
            'Keluar Retur Gudang Rp',
            'Sakhir Qty',
            'Sakhir Rp',
        ];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $v_sawal_hpp = $this->get_v_hpp($row->n_discount, $row->sawal, $row->v_price);
                $v_masuk_hpp = $this->get_v_hpp($row->n_discount, $row->masuk, $row->v_price);
                $v_stb_hpp = $this->get_v_hpp($row->n_discount, $row->stb, $row->v_price);
                $v_k_retur_hpp = $this->get_v_hpp($row->n_discount, $row->k_retur, $row->v_price);
                $v_sahir_hpp = $this->get_v_hpp($row->n_discount, $row->sahir, $row->v_price);

                $isi = [
                    $no,
                    $row->i_material,
                    $row->e_material_name,
                    $row->e_satuan_name,
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    $v_sawal_hpp,
                    $row->masuk,
                    $v_masuk_hpp,
                    $row->stb,
                    $v_stb_hpp,
                    $row->k_retur,
                    $v_k_retur_hpp,
                    $row->sahir,
                    $v_sahir_hpp
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[5] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
        $spreadsheet->getActiveSheet()
            ->getStyle($abjad[0] . $y . ':' . $abjad[count($header) - 1] . $y)
            ->getNumberFormat()
            ->setFormatCode('0.0000');

        $columns_rupiah = [4, 7, 9, 11, 13, 15];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        $sheet->getStyle($abjad[5] . $x . ":" . $abjad[5] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_excel_mutasi_hpp_pengesetan($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];


        $header = [
            'No',
            'Nama Panel',
            'Bagian Panel',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Masuk Dari Cutting Qty',
            'Masuk Dari Cutting Rp',
            'Masuk Dari Cutting Pabrikan Qty',
            'Masuk Dari Cutting Pabrikan Rp',
            'Masuk Dari Retur Pengadaan Qty',
            'Masuk Dari Retur Pengadaan Rp',
            'Masuk Dari Makloon Pengesetan Qty',
            'Masuk Dari Makloon Pengesetan Rp',
            'Keluar Pengadaaan Pabrikan Qty',
            'Keluar Pengadaaan Pabrikan Rp',
            'Keluar Makloon Qty',
            'Keluar Makloon Rp',
            'Adjustment Qty',
            'Adjustment Rp',
            'Sakhir Qty',
            'Sakhir Rp',
        ];

        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $isi = [
                    $no,
                    $row->i_panel,
                    $row->bagian,
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    ($row->sawal * $row->v_price),
                    $row->masuk1,
                    $row->masuk1 * $row->v_price,
                    $row->masuk2,
                    ($row->masuk2 * $row->v_price),
                    $row->masuk3,
                    $row->masuk3 * $row->v_price,
                    $row->masuk4,
                    ($row->masuk4 * $row->v_price),
                    $row->keluar1,
                    $row->keluar1 * $row->v_price,
                    $row->keluar2,
                    ($row->keluar2 * $row->v_price),
                    $row->adjustment,
                    abs($row->adjustment) * $row->v_price,
                    $row->sahir,
                    ($row->sahir * $row->v_price)
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[4] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $columns_rupiah = [3, 6, 8, 12, 14, 16, 18, 20, 22];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        $sheet->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_excel_mutasi_hpp_pengadaan($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];


        $header = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Masuk Pengadaan Qty',
            'Masuk Pengadaan Rp',
            'Retur Masuk Pengadaan Qty',
            'Retur Masuk Pengadaan Rp',
            'Keluar Pengadaan Qty',
            'Keluar Pengadaan Rp',
            'Keluar Pengadaan (Acc) Rp',
            'Retur Keluar Pengadaan Qty',
            'Retur Keluar Pengadaan Rp',
            'Keluar Pengadaan Packing Qty',
            'Keluar Pengadaan Packing Rp',
            'Adjustment Jadi Qty',
            'Adjustment Jadi Rp',
            'Sakhir Qty',
            'Sakhir Rp',
        ];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $v_sawal_hpp = $this->get_v_hpp($row->n_discount, $row->sawal, $row->v_price);
                $v_masuk_pengadaan_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_pengadaan, $row->v_price);
                $v_retur_masuk_pengadaan_hpp = $this->get_v_hpp($row->n_discount, $row->retur_masuk_pengadaan, $row->v_price);
                $v_keluar_pengadaan_hpp = $this->get_v_hpp($row->n_discount, $row->keluar_pengadaan, $row->v_price);
                $v_retur_keluar_pengadaan_hpp = $this->get_v_hpp($row->n_discount, $row->retur_keluar_pengadaan, $row->v_price);
                $v_keluar_pengadaan_packing_hpp = $this->get_v_hpp($row->n_discount, $row->keluar_pengadaan_packing, $row->v_price);
                $v_adjustment_jadi_hpp = $this->get_v_hpp($row->n_discount, abs($row->adjustment_jadi), $row->v_price);
                $v_sahir_hpp = $this->get_v_hpp($row->n_discount, $row->sahir, $row->v_price);

                $isi = [
                    $no,
                    $row->i_product_base,
                    "$row->e_product_basename - $row->e_color_name - $row->e_size_name",
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    $v_sawal_hpp,
                    $row->masuk_pengadaan,
                    $v_masuk_pengadaan_hpp,
                    $row->retur_masuk_pengadaan,
                    $v_retur_masuk_pengadaan_hpp,
                    $row->keluar_pengadaan,
                    $v_keluar_pengadaan_hpp,
                    $row->v_keluar_pengadaan_acc,
                    $row->retur_keluar_pengadaan,
                    $v_retur_keluar_pengadaan_hpp,
                    $row->keluar_pengadaan_packing,
                    $v_keluar_pengadaan_packing_hpp,
                    $row->adjustment_jadi,
                    $v_adjustment_jadi_hpp,
                    $row->sahir,
                    $v_sahir_hpp
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[4] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $columns_rupiah = [3, 6, 8, 10, 12, 13, 15, 17, 19, 21];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }

        $sheet->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_excel_mutasi_hpp_unit_jahit($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];

        $header = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Masuk Dari Pengadaan Qty',
            'Masuk Dari Pengadaan Rp',
            'Masuk Dari Pengadaan Retur Qty',
            'Masuk Dari Pengadaan Retur Rp',
            'Masuk Retur Finishing Qty',
            'Masuk Retur Finishing Rp',
            'Keluar Kirim Finishing Qty',
            'Keluar Kirim Finishing Rp',
            'Keluar Kirim Finishing Retur Qty',
            'Keluar Kirim Finishing Retur Rp',
            'Keluar Retur Pengadaan Qty',
            'Keluar Retur Pengadaan Rp',
            'Adjustment Qty',
            'Adjustment Rp',
            'Sakhir Qty',
            'Sakhir Rp',
        ];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $v_sawal_hpp = $this->get_v_hpp($row->n_discount, $row->sawal, $row->v_price);
                $v_masuk_unit_jahit_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_unit_jahit, $row->v_price);
                $v_retur_dari_pengadaan_hpp = $this->get_v_hpp($row->n_discount, $row->retur_dari_pengadaan, $row->v_price);
                $v_retur_dari_finishing_hpp = $this->get_v_hpp($row->n_discount, $row->retur_dari_finishing, $row->v_price);
                $v_keluar_unit_jahit_hpp = $this->get_v_hpp($row->n_discount, $row->keluar_unit_jahit, $row->v_price);
                $v_retur_wip_hpp = $this->get_v_hpp($row->n_discount, $row->retur_wip, $row->v_price);
                $v_retur_pengadaan_hpp = $this->get_v_hpp($row->n_discount, $row->retur_pengadaan, $row->v_price);
                $v_adjustment_hpp = $this->get_v_hpp($row->n_discount, $row->adjustment, $row->v_price);
                $v_sahir_hpp = $this->get_v_hpp($row->n_discount, $row->sahir, $row->v_price);

                $isi = [
                    $no,
                    $row->i_product_base,
                    "$row->e_product_basename - $row->e_color_name - $row->e_size_name",
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    $v_sawal_hpp,
                    $row->masuk_unit_jahit,
                    $v_masuk_unit_jahit_hpp,
                    $row->retur_dari_pengadaan,
                    $v_retur_dari_pengadaan_hpp,
                    $row->retur_dari_finishing,
                    $v_retur_dari_finishing_hpp,
                    $row->keluar_unit_jahit,
                    $v_keluar_unit_jahit_hpp,
                    $row->retur_wip,
                    $v_retur_wip_hpp,
                    $row->retur_pengadaan,
                    $v_retur_pengadaan_hpp,
                    $row->adjustment,
                    $v_adjustment_hpp,
                    $row->sahir,
                    $v_sahir_hpp
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[4] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $columns_rupiah = [3, 6, 8, 10, 12, 14, 16, 18, 20, 22];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }

        $sheet->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_excel_mutasi_hpp_finishing($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];


        $header = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Masuk Dari Jahit Qty',
            'Masuk Dari Jahit Rp',
            'Masuk Dari Packing (Retur) Qty',
            'Masuk Dari Packing (Retur) Rp',
            'Masuk Dari Makloon Qty',
            'Masuk Dari Makloon Rp',
            'Keluar Packing Qty',
            'Keluar Packing Rp',
            'Keluar Packing (Acc) Rp',
            'Keluar Retur Jahit Qty',
            'Keluar Retur Jahit Rp',
            'Keluar Makloon Qty',
            'Keluar Makloon Rp',
            'Sakhir Qty',
            'Sakhir Rp',
        ];

        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $v_sawal_hpp = $this->get_v_hpp($row->n_discount, $row->sawal, $row->v_price);
                $v_masuk1 = $this->get_v_hpp($row->n_discount, $row->masuk1, $row->v_price);
                $v_masuk2 = $this->get_v_hpp($row->n_discount, $row->masuk2, $row->v_price);
                $v_masuk3 = $this->get_v_hpp($row->n_discount, $row->masuk3, $row->v_price);
                $v_keluar1 = $this->get_v_hpp($row->n_discount, $row->keluar1, $row->v_price);
                $v_keluar2 = $this->get_v_hpp($row->n_discount, $row->keluar2, $row->v_price);
                $v_keluar3 = $this->get_v_hpp($row->n_discount, $row->keluar3, $row->v_price);
                $v_sahir_hpp = $this->get_v_hpp($row->n_discount, $row->sahir, $row->v_price);

                $isi = [
                    $no,
                    $row->i_product_base,
                    $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_name,
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    $v_sawal_hpp,
                    $row->masuk1,
                    $v_masuk1,
                    $row->masuk2,
                    $v_masuk2,
                    $row->masuk3,
                    $v_masuk3,
                    $row->keluar1,
                    $v_keluar1,
                    $row->v_keluar_qc_acc,
                    $row->keluar2,
                    $v_keluar2,
                    $row->keluar3,
                    $v_keluar3,
                    $row->sahir,
                    $v_sahir_hpp
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[4] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $columns_rupiah = [3, 6, 8, 10, 12, 14, 15, 17, 19, 21, 23];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        $sheet->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_excel_mutasi_hpp_unit_packing($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];


        $header = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Dari Finishing Bagus Qty',
            'Dari Finishing Bagus Rp',
            'Dari Finishing Perbaikan Qty',
            'Dari Finishing Perbaikan Rp',
            'Dari Pengadaan Qty',
            'Dari Pengadaan Rp',
            'Dari Pengadaan Perbaikan Qty',
            'Dari Pengadaan Perbaikan Rp',
            'Retur Gd Jadi Qty',
            'Retur Gd Jadi Rp',
            'Dari Makloon Qty',
            'Dari Makloon Rp',
            'Konversi Repair Qty',
            'Konversi Repair Rp',
            'Ke Gd Jadi Qty',
            'Ke Gd Jadi Rp',
            'Ke Gd Jadi Perbaikan Qty',
            'Ke Gd Jadi Perbaikan Rp',
            'Retur Finishing Bagus Qty',
            'Retur Finishing Bagus Rp',
            'Retur Finishing Perbaikan Qty',
            'Retur Finishing Perbaikan Rp',
            'Ke Makloon Qty',
            'Ke Makloon Rp',
            'Konversi Bagus Qty',
            'Konversi Bagus Rp',
            'Adjustment Qty',
            'Adjustment Rp',
            'Sakhir Qty',
            'Sakhir Rp',
        ];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $v_sawal_hpp = $this->get_v_hpp($row->n_discount, $row->sawal, $row->v_price);
                $v_masuk1 = $this->get_v_hpp($row->n_discount, $row->masuk1, $row->v_price);
                $v_masuk1_perbaikan = $this->get_v_hpp($row->n_discount, $row->masuk1_perbaikan, $row->v_price);
                $v_masuk2 = $this->get_v_hpp($row->n_discount, $row->masuk2, $row->v_price);
                $v_masuk2_perbaikan = $this->get_v_hpp($row->n_discount, $row->masuk2_perbaikan, $row->v_price);
                $v_masuk3 = $this->get_v_hpp($row->n_discount, $row->masuk3, $row->v_price);
                $v_masuk4 = $this->get_v_hpp($row->n_discount, $row->masuk4, $row->v_price);
                $v_masuk5 = $this->get_v_hpp($row->n_discount, $row->masuk5, $row->v_price);
                $v_keluar1 = $this->get_v_hpp($row->n_discount, $row->keluar1, $row->v_price);
                $v_keluar1_perbaikan = $this->get_v_hpp($row->n_discount, $row->keluar1_perbaikan, $row->v_price);
                $v_keluar2 = $this->get_v_hpp($row->n_discount, $row->keluar2, $row->v_price);
                $v_keluar2_perbaikan = $this->get_v_hpp($row->n_discount, $row->keluar2_perbaikan, $row->v_price);
                $v_keluar3 = $this->get_v_hpp($row->n_discount, $row->keluar3, $row->v_price);
                $v_keluar4 = $this->get_v_hpp($row->n_discount, $row->keluar4, $row->v_price);
                $v_adjustment = $this->get_v_hpp($row->n_discount, $row->adjustment, $row->v_price);
                $v_sahir_hpp = $this->get_v_hpp($row->n_discount, $row->sahir, $row->v_price);

                $isi = [
                    $no,
                    $row->i_product_base,
                    "$row->e_product_basename - $row->e_color_name - $row->e_size_name",
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    $v_sawal_hpp,
                    $row->masuk1,
                    $v_masuk1,
                    $row->masuk1_perbaikan,
                    $v_masuk1_perbaikan,
                    $row->masuk2,
                    $v_masuk2,
                    $row->masuk2_perbaikan,
                    $v_masuk2_perbaikan,
                    $row->masuk3,
                    $v_masuk3,
                    $row->masuk4,
                    $v_masuk4,
                    $row->masuk5,
                    $v_masuk5,
                    $row->keluar1,
                    $v_keluar1,
                    $row->keluar1_perbaikan,
                    $v_keluar1_perbaikan,
                    $row->keluar2,
                    $v_keluar2,
                    $row->keluar2_perbaikan,
                    $v_keluar2_perbaikan,
                    $row->keluar3,
                    $v_keluar3,
                    $row->keluar4,
                    $v_keluar4,
                    $row->adjustment,
                    $v_adjustment,
                    $row->sahir,
                    $v_sahir_hpp
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[4] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $columns_rupiah = [3, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36, 38];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }

        $sheet->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_excel_mutasi_hpp_gudang_jadi($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];


        $header = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Warna/Motif',
            'Size',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Masuk Dari Packing Qty',
            'Masuk Dari Packing Rp',
            'Masuk Dari Finishing Qty',
            'Masuk Dari Finishing Rp',
            'Masuk Retur Toko/Distributor Qty',
            'Masuk Retur Toko/Distributor Pengadaan Rp',
            'Masuk Dari Pembelian Qty',
            'Masuk Dari Pembelian Rp',
            'Masuk Retur Dari Cabang Qty',
            'Masuk Retur Dari Cabang Rp',
            'Masuk Konversi Stock Qty',
            'Masuk Konversi Stock Rp',
            'Keluar Ke pelanggan Qty',
            'Keluar Ke pelanggan Rp',
            'Keluar Retur Packing Qty',
            'Keluar Retur Packing Rp',
            'Keluar Retur Supplier Qty',
            'Keluar Retur Supplier Rp',
            'Keluar Ke Cabang Qty',
            'Keluar Ke Cabang Rp',
            'Keluar Konversi Stock Qty',
            'Keluar Konversi Stock Rp',
            'Adjustment Qty',
            'Adjustment Rp',
            'Sakhir Qty',
            'Sakhir Rp'
        ];

        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $v_sawal_hpp = $this->get_v_hpp($row->n_discount, $row->sawal, $row->v_price);
                $v_masuk_gudang_jadi_packing_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_gudang_jadi_packing, $row->v_price);
                $v_masuk_gudang_jadi_finishing_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_gudang_jadi_finishing, $row->v_price);
                $v_bbm_retur_hpp = $this->get_v_hpp($row->n_discount, $row->bbm_retur, $row->v_price);
                $v_btb_distributor_hpp = $this->get_v_hpp($row->n_discount, $row->btb_distributor, $row->v_price);
                $v_pb_hpp = $this->get_v_hpp($row->n_discount, $row->pb, $row->v_price);
                $v_konversi_stock_in_hpp = $this->get_v_hpp($row->n_discount, $row->konversi_stock_in, $row->v_price);
                $v_sj_hpp = $this->get_v_hpp($row->n_discount, $row->sj, $row->v_price);
                $v_retur_gudang_jadi_hpp = $this->get_v_hpp($row->n_discount, $row->retur_gudang_jadi, $row->v_price);
                $v_retur_pembelian_hpp = $this->get_v_hpp($row->n_discount, $row->retur_pembelian, $row->v_price);
                $v_sjp_hpp = $this->get_v_hpp($row->n_discount, $row->sjp, $row->v_price);
                $v_konversi_stock_out_hpp = $this->get_v_hpp($row->n_discount, $row->konversi_stock_out, $row->v_price);
                $v_adjustment_hpp = $this->get_v_hpp($row->n_discount, $row->adjustment, $row->v_price);
                $v_sahir_hpp = $this->get_v_hpp($row->n_discount, $row->sahir, $row->v_price);

                $isi = [
                    $no,
                    $row->i_product_base,
                    $row->e_product_basename,
                    $row->e_color_name,
                    $row->e_size_name,
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    $v_sawal_hpp,
                    $row->masuk_gudang_jadi_packing,
                    $v_masuk_gudang_jadi_packing_hpp,
                    $row->masuk_gudang_jadi_finishing,
                    $v_masuk_gudang_jadi_finishing_hpp,
                    $row->bbm_retur,
                    $v_bbm_retur_hpp,
                    $row->btb_distributor,
                    $v_btb_distributor_hpp,
                    $row->pb,
                    $v_pb_hpp,
                    $row->konversi_stock_in,
                    $v_konversi_stock_in_hpp,
                    $row->sj,
                    $v_sj_hpp,
                    $row->retur_gudang_jadi,
                    $v_retur_gudang_jadi_hpp,
                    $row->retur_pembelian,
                    $v_retur_pembelian_hpp,
                    $row->sjp,
                    $v_sjp_hpp,
                    $row->konversi_stock_out,
                    $v_konversi_stock_out_hpp,
                    $row->adjustment,
                    $v_adjustment_hpp,
                    $row->sahir,
                    $v_sahir_hpp
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[6] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $columns_rupiah = [5, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 34];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }
        $sheet->getStyle($abjad[6] . $x . ":" . $abjad[6] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    private function export_excel_mutasi_hpp_gudang_bahan_baku_pembantu($params)
    {
        $spreadsheet = @$params['spreadsheet'];
        $query = @$params['query'];
        $sharedStyle1 = @$params['sharedStyle']['sharedStyle1'];
        $sharedStyle2 = @$params['sharedStyle']['sharedStyle2'];
        $sharedStyle3 = @$params['sharedStyle']['sharedStyle3'];
        $abjad = @$params['helper']['abjad'];
        $satu = @$params['helper']['satu'];
        $dua = @$params['helper']['dua'];
        $tiga = @$params['helper']['tiga'];
        $empat = @$params['helper']['empat'];
        $lima = @$params['helper']['lima'];
        $h = @$params['helper']['h'];


        $header = [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Harga',
            'Diskon (%)',
            'Sawal qty',
            'Sawal Rp',
            'Masuk Pembelian Qty',
            'Masuk Pembelian Rp',
            'Masuk Makloon Qty',
            'Masuk Makloon Rp',
            'Masuk Proses Internal Qty',
            'Masuk Proses Internal Rp',
            'Masuk Gudang Lain Qty',
            'Masuk Gudang Lain Rp',
            'Masuk Retur Penjualan Qty',
            'Masuk Retur Penjualan Rp',
            'Masuk Gudang Tekstil Qty',
            'Masuk Gudang Tekstil Rp',
            'Masuk Retur Pengadaan/Finishing Qty',
            'Masuk Retur Pengadaan/Finishing Rp',
            'Masuk Cutting Qty',
            'Masuk Cutting Rp',
            'Masuk Konversi Barcode Qty',
            'Masuk Konversi Barcode Rp',
            'Keluar Retur Supplier Qty',
            'Keluar Retur Supplier Rp',
            'Keluar Makloon Qty',
            'Keluar Makloon Rp',
            'Keluar Proses Internal Qty',
            'Keluar Proses Internal Rp',
            'Keluar Gudang Lain Qty',
            'Keluar Gudang Lain Rp',
            'Keluar Pelanggan Qty',
            'Keluar Pelanggan Rp',
            'Keluar Cutting Qty',
            'Keluar Cutting Rp',
            'Keluar Konversi Barcode Qty',
            'Keluar Konversi Barcode Rp',
            'Keluar Penggunaan Material Qty',
            'Keluar Penggunaan Material Rp',
            'Adjustment Qty',
            'Adjustment Rp',
            'Sakhir Qty',
            'Sakhir Rp'
        ];

        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no++;

                $v_sawal_hpp = $this->get_v_hpp($row->n_discount, $row->sawal, $row->v_price);

                $v_pembelian_hpp = $this->get_v_hpp($row->n_discount, $row->pembelian, $row->v_price);
                $v_masuk_makloon_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_makloon, $row->v_price);
                $v_masuk_proses_internal_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_proses_internal, $row->v_price);
                $v_masuk_material_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_material, $row->v_price);
                $v_bbm_retur_hpp = $this->get_v_hpp($row->n_discount, $row->bbm_retur, $row->v_price);
                $v_penerimaan_grey_hpp = $this->get_v_hpp($row->n_discount, $row->penerimaan_grey, $row->v_price);
                $v_retur_gudang_hpp = $this->get_v_hpp($row->n_discount, $row->retur_gudang, $row->v_price);
                $v_masuk_konversi_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_konversi, $row->v_price);
                $v_masuk_cutting_hpp = $this->get_v_hpp($row->n_discount, $row->masuk_cutting, $row->v_price);
                $v_retur_supplier_hpp = $this->get_v_hpp($row->n_discount, $row->retur_supplier, $row->v_price);
                $v_keluar_makloon_hpp = $this->get_v_hpp($row->n_discount, $row->keluar_makloon, $row->v_price);
                $v_keluar_internal_proses_hpp = $this->get_v_hpp($row->n_discount, $row->keluar_internal_proses, $row->v_price);
                $v_stb_material_hpp = $this->get_v_hpp($row->n_discount, $row->stb_material, $row->v_price);
                $v_stb_material_cutting_hpp = $this->get_v_hpp($row->n_discount, $row->stb_material_cutting, $row->v_price);
                $v_sj_hpp = $this->get_v_hpp($row->n_discount, $row->sj, $row->v_price);
                $v_keluar_konversi_hpp = $this->get_v_hpp($row->n_discount, $row->keluar_konversi, $row->v_price);
                $v_stb_sparepart_hpp = $this->get_v_hpp($row->n_discount, $row->stb_sparepart, $row->v_price);
                $v_adjustment_hpp = $this->get_v_hpp($row->n_discount, $row->adjustment, $row->v_price);

                $v_sahir_hpp = $this->get_v_hpp($row->n_discount, $row->sahir, $row->v_price);

                $isi = [
                    $no,
                    $row->i_material,
                    $row->e_material_name,
                    $row->v_price,
                    $row->n_discount,
                    $row->sawal,
                    $v_sawal_hpp,
                    $row->pembelian,
                    $v_pembelian_hpp,
                    $row->masuk_makloon,
                    $v_masuk_makloon_hpp,
                    $row->masuk_proses_internal,
                    $v_masuk_proses_internal_hpp,
                    $row->masuk_material,
                    $v_masuk_material_hpp,
                    $row->bbm_retur,
                    $v_bbm_retur_hpp,
                    $row->penerimaan_grey,
                    $v_penerimaan_grey_hpp,
                    $row->retur_gudang,
                    $v_retur_gudang_hpp,
                    $row->masuk_konversi,
                    $v_masuk_konversi_hpp,
                    $row->masuk_cutting,
                    $v_masuk_cutting_hpp,
                    $row->retur_supplier,
                    $v_retur_supplier_hpp,
                    $row->keluar_makloon,
                    $v_keluar_makloon_hpp,
                    $row->keluar_internal_proses,
                    $v_keluar_internal_proses_hpp,
                    $row->stb_material,
                    $v_stb_material_hpp,
                    $row->sj,
                    $v_sj_hpp,
                    $row->stb_material_cutting,
                    $v_stb_material_cutting_hpp,
                    $row->keluar_konversi,
                    $v_keluar_konversi_hpp,
                    $row->stb_sparepart,
                    $v_stb_sparepart_hpp,
                    $row->adjustment,
                    $v_adjustment_hpp,
                    $row->sahir,
                    $v_sahir_hpp
                ];
                for ($i = 0; $i < count($isi); $i++) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                }
                $j++;
            }
        }

        $y = $j;
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $y . ":" . $abjad[4] . $y);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $y, "Saldo Akhir");
        for ($t = 3; $t < count($header); $t++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$t] . $y, "=sum(" . $abjad[$t] . $x . ":" . $abjad[$t] . ($y - 1) . ")");
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $y . ":" . $abjad[count($header) - 1] . $y)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        // $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] .  $y . ":" . $abjad[count($header) - 1] .  $y)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);

        $columns_rupiah = [3, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36, 38, 40, 42, 44];
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($columns_rupiah as $index) {
            $cellRange = $abjad[$index] . $x . ":" . $abjad[$index] . $j;
            $sheet->getStyle($cellRange)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
        }

        $sheet->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
    }

    public function view_laporan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->get('date_from'));
        $date_to = formatYmd($this->input->get('date_to'));
        $title = replace_space($this->input->get('title'));
        $laporan = $this->input->get('laporan');
        $i_status = $this->input->get('i_status');
        $i_bagian = $this->input->get('i_bagian');
        $i_periode = $this->input->get('periode');
        $i_type_group = $this->input->get('i_type_group');
        $response =  array(
            'folder' => $this->global['folder'],
            'laporan' => $laporan,
            'title' => $title,
            'd_from' => $date_from,
            'd_to' => $date_to,
            'i_bagian' => $i_bagian,
            'i_status' => $i_status,
            'i_periode' => $i_periode,
            'i_type_group' => $i_type_group
        );
        $this->load->view($this->global['folder'] . '/vform_laporan', $response);
    }

    public function data()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $i_status = decrypt_url($this->input->get('i_status'));
        $laporan = $this->input->get('laporan');
        $type = $this->input->get('type');
        $i_bagian = $this->input->get('i_bagian');
        $i_periode = $this->input->get('i_periode');
        $i_type_group = $this->input->get('i_type_group');
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $laporan, $type, $i_status, false, $i_bagian, $i_periode, $i_type_group)->num_rows();
        $query_all = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $laporan, $type, $i_status, false, $i_bagian, $i_periode, $i_type_group);
        $query  = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $laporan, $type, $i_status, true, $i_bagian, $i_periode, $i_type_group);
        $detail = [];
        if ($query->num_rows() > 0) {
            $no = 0;
            if ($laporan == 'exp_mutasi_internal_makloon') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                => $no,
                        'i_document_masuk'  => $key->i_document_masuk,
                        'd_document_masuk'  => $key->d_document_masuk,
                        'e_bagian_pengirim'  => $key->e_bagian_pengirim,
                        'e_jenis_makloon'  => $key->e_jenis_makloon,
                        'e_supplier_name'  => $key->e_supplier_name,
                        'i_material_masuk'  => $key->i_material_masuk,
                        'e_satuan_masuk'  => $key->e_satuan_masuk,
                        'e_material_masuk'  => $key->e_material_masuk,
                        'n_quantity_masuk'  => $key->n_quantity_masuk,
                        'i_document_keluar'  => $key->i_document_keluar,
                        'd_document_keluar'  => $key->d_document_keluar,
                        'e_bagian_penerima'  => $key->e_bagian_penerima,
                        'i_material_keluar'  => $key->i_material_keluar,
                        'e_satuan_keluar'  => $key->e_satuan_keluar,
                        'e_material_keluar'  => $key->e_material_keluar,
                        'n_quantity_keluar'  => $key->n_quantity_keluar,
                    );
                }
            } else if ($laporan == 'exp_mutasi_hpp') {
                $detail = [];
                switch ($i_type_group) {
                    case $this->I_TYPE_CUTTING:
                        $detail = $this->data_view_mutasi_hpp_cutting($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    case $this->I_TYPE_PENGESETAN:
                        $detail = $this->data_view_mutasi_hpp_pengesetan($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    case $this->I_TYPE_PENGADAAN:
                        $detail = $this->data_view_mutasi_hpp_pengadaan($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    case $this->I_TYPE_UNIT_JAHIT:
                        $detail = $this->data_view_mutasi_hpp_unit_jahit($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    case $this->I_TYPE_FINISHING:
                        $detail = $this->data_view_mutasi_hpp_finishing($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    case $this->I_TYPE_UNIT_PACKING:
                        $detail = $this->data_view_mutasi_hpp_unit_packing($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    case $this->I_TYPE_GUDANG_JADI:
                        $detail = $this->data_view_mutasi_hpp_gudang_jadi($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    case $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU:
                        $detail = $this->data_view_mutasi_hpp_gudang_bahan_baku_pembantu($query_all, $query, $i_type_group, $date_from, $date_to);
                        break;

                    default:
                        break;
                }
            } else if ($laporan == 'exp_rekap_mutasi_hpp') {
                $detail = [];
                $no = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $params = [
                        'id_product' => $key->id_product,
                        'i_product_base' => $key->i_product_base,
                        'd_from' => date('Y-m-d', strtotime($date_from)),
                        'd_to' => date('Y-m-t', strtotime($date_to)),
                    ];
                    $params = json_encode($params);

                    $html = <<<HTML
                        <span>$key->i_product_base <a href='javascript:void(0)' class='p-1 no-underline' title='Detail'><i class='ti-search ms-1'></i></a></span>
                    HTML;

                    $detail[] = array(
                        'id' => $no,
                        'id_product' => $key->id_product,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename . ' - ' . $key->e_color_name . ' - ' . $key->e_size_name,
                        'row_type' => 'group',
                        'e_group' => 'BAHAN BAKU',
                        'v_price_cutting' => 0,
                        'saldo_akhir_cutting' => 0,
                        'v_price_pengesetan' => 0,
                        'saldo_akhir_pengesetan' => 0,
                        'v_price_pengadaan' => formatRoundOrInt($key->v_price_pengadaan),
                        'v_price_pengadaan_acc' => 0,
                        'saldo_akhir_pengadaan' => formatRoundOrInt($key->saldo_akhir_pengadaan),
                        'v_price_unit_jahit' => formatRoundOrInt($key->v_price_pengadaan),
                        'saldo_akhir_unit_jahit' => formatRoundOrInt($key->saldo_akhir_unit_jahit),
                        'v_price_finishing' => formatRoundOrInt($key->v_price_pengadaan),
                        'v_price_finishing_acc' => 0,
                        'saldo_akhir_finishing' => formatRoundOrInt($key->saldo_akhir_finishing),
                        'v_price_unit_packing' => formatRoundOrInt($key->v_price_pengadaan),
                        'saldo_akhir_unit_packing' => formatRoundOrInt($key->saldo_akhir_unit_packing),
                        'v_price_gudang_jadi' => formatRoundOrInt($key->v_price_pengadaan),
                        'saldo_akhir_gudang_jadi' => formatRoundOrInt($key->saldo_akhir_gudang_jadi),
                    );

                    // extra row => ACC JAHIT
                    $detail[] = [
                        'id' => '#',
                        'id_product' => '-',
                        'i_product_base' => '-',
                        'e_product_basename' => '-',
                        'row_type' => 'group',
                        'e_group' => 'AKSESORIS JAHIT',
                        'v_price_pengadaan' => formatRoundOrInt($key->v_price_pengadaan_acc)
                    ];

                    // extra row 2 ACC PACKING
                    $detail[] = [
                        'id' => '#',
                        'id_product' => '-',
                        'i_product_base' => '-',
                        'e_product_basename' => '-',
                        'row_type' => 'group',
                        'e_group' => 'AKSESORIS PACKING',
                        'v_price_finishing' => formatRoundOrInt($key->v_price_finishing_acc)
                    ];

                    // extra row 3 SubTotal
                    $detail[] = [
                        'id' => '#',
                        'id_product' => '-',
                        'i_product_base' => '-',
                        'e_product_basename' => '-',
                        'row_type' => 'subtotal',
                        'e_group' => 'SUBTOTAL',
                    ];
                }
            } // end if            
        }

        $data = array(
            'total' => $rows,
            'totalNotFiltered' => $rows,
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function cetak()
    {
        $laporan = $this->uri->segment(4);
        $d_from = $this->uri->segment(5);
        $d_to = $this->uri->segment(6);
        $i_area = $this->uri->segment(7);

        if ($laporan == 'exp_ikhp') {
            $company = $this->mmaster->get_company($this->id_company);
            $area = $this->mmaster->get_area_by_id($i_area);

            $query = $this->mmaster->data('', null, null, $d_from, $d_to, null, null, $i_area, $laporan, null, '6', false);
            $no = 0;
            $detail = [];
            foreach ($query->result() as $key) {
                $no++;
                $detail[] = array(
                    'no'                => $no,
                    'd_dt'              => $key->d_dt,
                    'tanggal'           => $key->tanggal,
                    'kode'              => $key->kode,
                    'i_dt_id'           => $key->i_dt_id,
                    'e_remark'          => $key->e_remark,
                    'i_coa_area'        => $key->i_coa_area,
                    'debet_tunai'       => "<span class='text-right'>" . number_format($key->debet_tunai) . "</span>",
                    'debet_giro'        => "<span class='text-right'>" . number_format($key->debet_giro) . "</span>",
                    'credit_tunai'      => "<span class='text-right'>" . number_format($key->credit_tunai) . "</span>",
                    'credit_giro'       => "<span class='text-right'>" . number_format($key->credit_giro) . "</span>",
                    'saldo_akhir_tunai' => "<span class='text-right'>" . number_format($key->saldo_akhir_tunai) . "</span>",
                    'saldo_akhir_giro'  => "<span class='text-right'>" . number_format($key->saldo_akhir_giro) . "</span>",
                );
            }

            $data = [
                'company' => $company->row(),
                'area' => $area->row(),
                'd_from' => $d_from,
                'd_to' => $d_to,
                'detail' => $detail
            ];
            return $this->load->view($this->global['folder'] . '/vform_print_exp_ikhp', $data);
        }


        $this->load->view($this->global['folder'] . '/vform_error');
    }

    public function get_list_bagian()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_bagian = [];
        $query = $this->mmaster->get_bagian($q);
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'id' => $row->i_bagian,
                'text' => $row->e_bagian_name,
                'name' => $row->e_type_name
            ];
        }

        $all_bagian[] = [
            'id' => 'GDJD00',
            'text' => 'GUDANG JADI (ALL)',
            'name' => 'GUDANG JADI'
        ];

        usort($all_bagian, function ($a, $b) {
            return strcmp($a['id'], $b['id']);
        });

        if (count($all_bagian) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_bagian;
        }

        echo json_encode($response);
    }

    public function get_list_type_group()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        $query = $this->mmaster->get_list_type_group($q);
        foreach ($query->result() as $row) {
            $all_bagian[] = [
                'id' => $row->i_group,
                'text' => $row->e_type_name,
                'name' => $row->e_group_name
            ];
        }

        if (count($all_bagian) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_bagian;
        }

        echo json_encode($response);
    }

    private function get_v_hpp($n_discount = 0, $qty = 0, $v_price = 0)
    {
        if ((float) $v_price == 0) {
            return 0;
        }

        if ((float) $qty == 0) {
            return 0;
        }

        $v_bruto = (float) $qty * (float) $v_price;
        $v_discount = 0;
        if ((float) $n_discount > 0) {
            $v_discount = $v_bruto * $n_discount / 100;
        }

        $v_hpp = $v_bruto - $v_discount;
        return $v_hpp;
    }

    private function data_view_mutasi_hpp_cutting($query_all, $query, $i_type_group, $date_from, $date_to)
    {
        /** grand total */       
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_masuk = 0;
        $grand_v_masuk = 0;
        $grand_stb = 0;
        $grand_v_stb = 0;
        $grand_k_retur = 0;
        $grand_v_k_retur = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        /** grand total */

        foreach ($query_all->result() as $key) {
            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk_hpp = $this->get_v_hpp($key->n_discount, $key->masuk, $key->v_price);
            $v_stb_hpp = $this->get_v_hpp($key->n_discount, $key->stb, $key->v_price);
            $v_k_retur_hpp = $this->get_v_hpp($key->n_discount, $key->k_retur, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);
                
            $grand_sawal += (float) ($key->sawal);
            $grand_v_sawal += (float) ($v_sawal_hpp);
            $grand_masuk += (float) ($key->masuk);
            $grand_v_masuk += (float) ($v_masuk_hpp);
            $grand_stb += (float) ($key->stb);
            $grand_v_stb += (float) ($v_stb_hpp);
            $grand_k_retur += (float) ($key->k_retur);
            $grand_v_k_retur += (float) ($v_k_retur_hpp);
            $grand_sahir += (float) ($key->sahir);
            $grand_v_sahir += (float) ($v_sahir_hpp);
        }

        /** total per page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_masuk = 0;
        $total_v_masuk = 0;
        $total_stb = 0;
        $total_v_stb = 0;
        $total_k_retur = 0;
        $total_v_k_retur = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** total per page */


        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_material' => $key->id_material,
                'i_material' => $key->i_material,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price,
                'n_discount' => $key->n_discount
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk_hpp = $this->get_v_hpp($key->n_discount, $key->masuk, $key->v_price);
            $v_stb_hpp = $this->get_v_hpp($key->n_discount, $key->stb, $key->v_price);
            $v_k_retur_hpp = $this->get_v_hpp($key->n_discount, $key->k_retur, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $__detail = array(
                'id' => $no,
                'id_material' => $key->id_material,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => formatRoundOrInt($key->n_discount, 2),
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($v_sawal_hpp, 2),
                'masuk' => formatRoundOrInt($key->masuk, 2),
                'v_masuk' => formatRoundOrInt($v_masuk_hpp, 2),
                'stb' => formatRoundOrInt($key->stb, 2),
                'v_stb' => formatRoundOrInt($v_stb_hpp, 2),
                'k_retur' => formatRoundOrInt($key->k_retur, 2),
                'v_k_retur' => formatRoundOrInt($v_k_retur_hpp, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($v_sahir_hpp, 2)
            );

            $detail[] = $__detail;

            $total_sawal += (float) $__detail['sawal'];
            $total_v_sawal += (float) $__detail['v_sawal'];
            $total_masuk += (float) $__detail['masuk'];
            $total_v_masuk += (float) $__detail['v_masuk'];
            $total_stb += (float) $__detail['stb'];
            $total_v_stb += (float) $__detail['v_stb'];
            $total_k_retur += (float) $__detail['k_retur'];
            $total_v_k_retur += (float) $__detail['v_k_retur'];
            $total_sahir += (float) $__detail['sahir'];
            $total_v_sahir += (float) $__detail['v_sahir'];
        }

        $extra_row = [];
        $extra_row[] = [
            'id' => '#',
            'i_material' => 'Total Per Page',
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'masuk' => formatRoundOrInt($total_masuk, 2),
            'v_masuk' => formatRoundOrInt($total_v_masuk, 2),
            'stb' => formatRoundOrInt($total_stb, 2),
            'v_stb' => formatRoundOrInt($total_v_stb, 2),
            'k_retur' => formatRoundOrInt($total_k_retur, 2),
            'v_k_retur' => formatRoundOrInt($total_v_k_retur, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            'id' => '#',
            'i_material' => 'Grand Total',
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'masuk' => formatRoundOrInt($grand_masuk, 2),
            'v_masuk' => formatRoundOrInt($grand_v_masuk, 2),
            'stb' => formatRoundOrInt($grand_stb, 2),
            'v_stb' => formatRoundOrInt($grand_v_stb, 2),
            'k_retur' => formatRoundOrInt($grand_k_retur, 2),
            'v_k_retur' => formatRoundOrInt($grand_v_k_retur, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function data_view_mutasi_hpp_pengesetan($query_all, $query, $i_type_group, $date_from, $date_to)
    {   
        /** grand total */
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_masuk1 = 0;
        $grand_v_masuk1 = 0;
        $grand_masuk2 = 0;
        $grand_v_masuk2 = 0;
        $grand_masuk3 = 0;
        $grand_v_masuk3 = 0;
        $grand_masuk4 = 0;
        $grand_v_masuk4 = 0;
        $grand_keluar1 = 0;
        $grand_v_keluar1 = 0;
        $grand_keluar2 = 0;
        $grand_v_keluar2 = 0;
        $grand_adjustment = 0;
        $grand_v_adjustment = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        /** grand total */

        foreach ($query_all->result() as $key) {            
            $grand_sawal += (float) $key->sawal;
            $grand_v_sawal += (float) ($key->sawal * $key->v_price);
            $grand_masuk1 += (float) $key->masuk1;
            $grand_v_masuk1 += (float) ($key->masuk1 * $key->v_price);
            $grand_masuk2 += (float) $key->masuk2;
            $grand_v_masuk2 += (float) ($key->masuk2 * $key->v_price);
            $grand_masuk3 += (float) $key->masuk3;
            $grand_v_masuk3 += (float) ($key->masuk3 * $key->v_price);
            $grand_masuk4 += (float) $key->masuk4;
            $grand_v_masuk4 += (float) ($key->masuk4 * $key->v_price);
            $grand_keluar1 += (float) $key->keluar1;
            $grand_v_keluar1 += (float) ($key->keluar1 * $key->v_price);
            $grand_keluar2 += (float) $key->keluar2;
            $grand_v_keluar2 += (float) ($key->keluar2 * $key->v_price);
            $grand_adjustment += (float) $key->adjustment;
            $grand_v_adjustment += (float) (abs($key->adjustment) * $key->v_price);
            $grand_sahir += (float) $key->sahir;
            $grand_v_sahir += (float) ($key->sahir * $key->v_price);
        }

        /** total per page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_masuk1 = 0;
        $total_v_masuk1 = 0;
        $total_masuk2 = 0;
        $total_v_masuk2 = 0;
        $total_masuk3 = 0;
        $total_v_masuk3 = 0;
        $total_masuk4 = 0;
        $total_v_masuk4 = 0;
        $total_keluar1 = 0;
        $total_v_keluar1 = 0;
        $total_keluar2 = 0;
        $total_v_keluar2 = 0;
        $total_adjustment = 0;
        $total_v_adjustment = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** total per page */

        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_material' => $key->id_panel_item,
                'i_panel' => $key->i_panel,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_panel <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;
            $__detail = array(
                'id' => $no,
                'id_panel_item' => $key->id_panel_item,
                'i_panel' => $html,
                'bagian' => $key->bagian,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => formatRoundOrInt($key->n_discount, 2),
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($key->sawal * $key->v_price, 2),
                'masuk1' => formatRoundOrInt($key->masuk1, 2),
                'v_masuk1' => formatRoundOrInt($key->masuk1 * $key->v_price, 2),
                'masuk2' => formatRoundOrInt($key->masuk2, 2),
                'v_masuk2' => formatRoundOrInt($key->masuk2 * $key->v_price, 2),
                'masuk3' => formatRoundOrInt($key->masuk3, 2),
                'v_masuk3' => formatRoundOrInt($key->masuk3 * $key->v_price, 2),
                'masuk4' => formatRoundOrInt($key->masuk4, 2),
                'v_masuk4' => formatRoundOrInt($key->masuk4 * $key->v_price, 2),
                'keluar1' => formatRoundOrInt($key->keluar1, 2),
                'v_keluar1' => formatRoundOrInt($key->keluar1 * $key->v_price, 2),
                'keluar2' => formatRoundOrInt($key->keluar2, 2),
                'v_keluar2' => formatRoundOrInt($key->keluar2 * $key->v_price, 2),
                'adjustment' => formatRoundOrInt($key->adjustment, 2),
                'v_adjustment' => formatRoundOrInt(abs($key->adjustment) * $key->v_price, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($key->sahir * $key->v_price, 2)
            );
            $detail[] = $__detail;

            $total_sawal += (float) $__detail['sawal'];
            $total_v_sawal += (float) $__detail['v_sawal'];
            $total_masuk1 += (float) $__detail['masuk1'];
            $total_v_masuk1 += (float) $__detail['v_masuk1'];
            $total_masuk2 += (float) $__detail['masuk2'];
            $total_v_masuk2 += (float) $__detail['v_masuk2'];
            $total_masuk3 += (float) $__detail['masuk3'];
            $total_v_masuk3 += (float) $__detail['v_masuk3'];
            $total_masuk4 += (float) $__detail['masuk4'];
            $total_v_masuk4 += (float) $__detail['v_masuk4'];
            $total_keluar1 += (float) $__detail['keluar1'];
            $total_v_keluar1 += (float) $__detail['v_keluar1'];
            $total_keluar2 += (float) $__detail['keluar2'];
            $total_v_keluar2 += (float) $__detail['v_keluar2'];
            $total_adjustment += (float) $__detail['adjustment'];
            $total_v_adjustment += (float) $__detail['v_adjustment'];
            $total_sahir += (float) $__detail['sahir'];
            $total_v_sahir += (float) $__detail['v_sahir'];
        }

        $extra_row = [];
        $extra_row[] = [
            'id' => '#',
            'i_panel' => 'Total Per Page',
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'masuk1' => formatRoundOrInt($total_masuk1, 2),
            'v_masuk1' => formatRoundOrInt($total_v_masuk1, 2),
            'masuk2' => formatRoundOrInt($total_masuk2, 2),
            'v_masuk2' => formatRoundOrInt($total_v_masuk2, 2),
            'masuk3' => formatRoundOrInt($total_masuk3, 2),
            'v_masuk3' => formatRoundOrInt($total_v_masuk3, 2),
            'masuk4' => formatRoundOrInt($total_masuk4, 2),
            'v_masuk4' => formatRoundOrInt($total_v_masuk4, 2),
            'keluar1' => formatRoundOrInt($total_keluar1, 2),
            'v_keluar1' => formatRoundOrInt($total_v_keluar1, 2),
            'keluar2' => formatRoundOrInt($total_keluar2, 2),
            'v_keluar2' => formatRoundOrInt($total_v_keluar2, 2),
            'adjustment' => formatRoundOrInt($total_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($total_v_adjustment, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            'id' => '#',
            'i_panel' => 'Grand Total',
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'masuk1' => formatRoundOrInt($grand_masuk1, 2),
            'v_masuk1' => formatRoundOrInt($grand_v_masuk1, 2),
            'masuk2' => formatRoundOrInt($grand_masuk2, 2),
            'v_masuk2' => formatRoundOrInt($grand_v_masuk2, 2),
            'masuk3' => formatRoundOrInt($grand_masuk3, 2),
            'v_masuk3' => formatRoundOrInt($grand_v_masuk3, 2),
            'masuk4' => formatRoundOrInt($grand_masuk4, 2),
            'v_masuk4' => formatRoundOrInt($grand_v_masuk4, 2),
            'keluar1' => formatRoundOrInt($grand_keluar1, 2),
            'v_keluar1' => formatRoundOrInt($grand_v_keluar1, 2),
            'keluar2' => formatRoundOrInt($grand_keluar2, 2),
            'v_keluar2' => formatRoundOrInt($grand_v_keluar2, 2),
            'adjustment' => formatRoundOrInt($grand_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($grand_v_adjustment, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function data_view_mutasi_hpp_pengadaan($query_all, $query, $i_type_group, $date_from, $date_to)
    {
        /** grand total */        
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_masuk_pengadaan = 0;
        $grand_v_masuk_pengadaan_hpp = 0;
        $grand_retur_masuk_pengadaan = 0;
        $grand_v_retur_masuk_pengadaan_hpp = 0;
        $grand_keluar_pengadaan = 0;
        $grand_v_keluar_pengadaan_hpp = 0;
        $grand_v_keluar_pengadaan_acc_hpp = 0;
        $grand_retur_keluar_pengadaan = 0;
        $grand_v_retur_keluar_pengadaan_hpp = 0;
        $grand_keluar_pengadaan_packing = 0;
        $grand_v_keluar_pengadaan_packing_hpp = 0;
        $grand_adjustment_jadi = 0;
        $grand_v_adjustment_jadi_hpp = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        /** grand total */
        foreach ($query_all->result() as $key) {
            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_pengadaan, $key->v_price);
            $v_retur_masuk_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_masuk_pengadaan, $key->v_price);
            $v_keluar_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_pengadaan, $key->v_price);            
            $v_retur_keluar_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_keluar_pengadaan, $key->v_price);
            $v_keluar_pengadaan_packing_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_pengadaan_packing, $key->v_price);
            $v_adjustment_jadi_hpp = $this->get_v_hpp($key->n_discount, $key->adjustment_jadi, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);            
                
            $grand_sawal += (float) $key->sawal;
            $grand_v_sawal += (float) ($v_sawal_hpp);
            $grand_masuk_pengadaan += (float) $key->masuk_pengadaan;
            $grand_v_masuk_pengadaan_hpp += (float) ($v_masuk_pengadaan_hpp);
            $grand_retur_masuk_pengadaan += (float) $key->retur_masuk_pengadaan;
            $grand_v_retur_masuk_pengadaan_hpp += (float) ($v_retur_masuk_pengadaan_hpp);
            $grand_keluar_pengadaan += (float) $key->keluar_pengadaan;
            $grand_v_keluar_pengadaan_hpp += (float) ($v_keluar_pengadaan_hpp);
            $grand_v_keluar_pengadaan_acc_hpp += (float) ($key->v_keluar_pengadaan_acc);
            $grand_retur_keluar_pengadaan += (float) $key->retur_keluar_pengadaan;
            $grand_v_retur_keluar_pengadaan_hpp += (float) ($v_retur_keluar_pengadaan_hpp);
            $grand_keluar_pengadaan_packing += (float) $key->keluar_pengadaan_packing;
            $grand_v_keluar_pengadaan_packing_hpp += (float) ($v_keluar_pengadaan_packing_hpp);
            $grand_adjustment_jadi += (float) $key->adjustment_jadi;
            $grand_v_adjustment_jadi_hpp += (float) ($v_adjustment_jadi_hpp);
            $grand_sahir += (float) $key->sahir;
            $grand_v_sahir += (float) ($v_sahir_hpp);
        }

        /** total per page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_masuk_pengadaan = 0;
        $total_v_masuk_pengadaan_hpp = 0;
        $total_retur_masuk_pengadaan = 0;
        $total_v_retur_masuk_pengadaan_hpp = 0;
        $total_keluar_pengadaan = 0;
        $total_v_keluar_pengadaan_hpp = 0;
        $total_v_keluar_pengadaan_acc_hpp = 0;
        $total_retur_keluar_pengadaan = 0;
        $total_v_retur_keluar_pengadaan_hpp = 0;
        $total_keluar_pengadaan_packing = 0;
        $total_v_keluar_pengadaan_packing_hpp = 0;
        $total_adjustment_jadi = 0;
        $total_v_adjustment_jadi_hpp = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** total per page */

        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_product' => $key->id_product,
                'i_product_base' => $key->i_product_base,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price,
                'n_discount' => $key->n_discount
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_base <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_pengadaan, $key->v_price);
            $v_retur_masuk_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_masuk_pengadaan, $key->v_price);
            $v_keluar_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_pengadaan, $key->v_price);
            /* $v_keluar_pengadaan_acc_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_pengadaan, $key->v_price); */
            $v_retur_keluar_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_keluar_pengadaan, $key->v_price);
            $v_keluar_pengadaan_packing_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_pengadaan_packing, $key->v_price);
            $v_adjustment_jadi_hpp = $this->get_v_hpp($key->n_discount, $key->adjustment_jadi, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $__detail = array(
                'id' => $no,
                'id_product' => $key->id_product,
                'i_product_base' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => formatRoundOrInt($key->n_discount, 2),
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($v_sawal_hpp, 2),
                'masuk_pengadaan' => formatRoundOrInt($key->masuk_pengadaan, 2),
                'v_masuk_pengadaan_hpp' => formatRoundOrInt($v_masuk_pengadaan_hpp, 2),
                'retur_masuk_pengadaan' => formatRoundOrInt($key->retur_masuk_pengadaan, 2),
                'v_retur_masuk_pengadaan_hpp' => formatRoundOrInt($v_retur_masuk_pengadaan_hpp, 2),
                'keluar_pengadaan' => formatRoundOrInt($key->keluar_pengadaan, 2),
                'v_keluar_pengadaan_hpp' => formatRoundOrInt($v_keluar_pengadaan_hpp, 2),
                'v_keluar_pengadaan_acc_hpp' => formatRoundOrInt($key->v_keluar_pengadaan_acc, 2),
                'retur_keluar_pengadaan' => formatRoundOrInt($key->retur_keluar_pengadaan, 2),
                'v_retur_keluar_pengadaan_hpp' => formatRoundOrInt($v_retur_keluar_pengadaan_hpp, 2),
                'keluar_pengadaan_packing' => formatRoundOrInt($key->keluar_pengadaan_packing, 2),
                'v_keluar_pengadaan_packing_hpp' => formatRoundOrInt($v_keluar_pengadaan_packing_hpp, 2),
                'adjustment_jadi' => formatRoundOrInt($key->adjustment_jadi, 2),
                'v_adjustment_jadi_hpp' => formatRoundOrInt($v_adjustment_jadi_hpp, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($v_sahir_hpp, 2)
            );

            $detail[] = $__detail;
            
            $total_sawal += (float) $key->sawal;
            $total_v_sawal += (float) ($v_sawal_hpp);
            $total_masuk_pengadaan += (float) $key->masuk_pengadaan;
            $total_v_masuk_pengadaan_hpp += (float) ($v_masuk_pengadaan_hpp);
            $total_retur_masuk_pengadaan += (float) $key->retur_masuk_pengadaan;
            $total_v_retur_masuk_pengadaan_hpp += (float) ($v_retur_masuk_pengadaan_hpp);
            $total_keluar_pengadaan += (float) $key->keluar_pengadaan;
            $total_v_keluar_pengadaan_hpp += (float) ($v_keluar_pengadaan_hpp);
            $total_v_keluar_pengadaan_acc_hpp += (float) ($key->v_keluar_pengadaan_acc);
            $total_retur_keluar_pengadaan += (float) $key->retur_keluar_pengadaan;
            $total_v_retur_keluar_pengadaan_hpp += (float) ($v_retur_keluar_pengadaan_hpp);
            $total_keluar_pengadaan_packing += (float) $key->keluar_pengadaan_packing;
            $total_v_keluar_pengadaan_packing_hpp += (float) ($v_keluar_pengadaan_packing_hpp);
            $total_adjustment_jadi += (float) $key->adjustment_jadi;
            $total_v_adjustment_jadi_hpp += (float) ($v_adjustment_jadi_hpp);
            $total_sahir += (float) $key->sahir;
            $total_v_sahir += (float) ($v_sahir_hpp);            
        }

        $extra_row = [];
        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Total Per Page',
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'masuk_pengadaan' => formatRoundOrInt($total_masuk_pengadaan, 2),
            'v_masuk_pengadaan_hpp' => formatRoundOrInt($total_v_masuk_pengadaan_hpp, 2),
            'retur_masuk_pengadaan' => formatRoundOrInt($total_retur_masuk_pengadaan, 2),
            'v_retur_masuk_pengadaan_hpp' => formatRoundOrInt($total_v_retur_masuk_pengadaan_hpp, 2),
            'keluar_pengadaan' => formatRoundOrInt($total_keluar_pengadaan, 2),
            'v_keluar_pengadaan_hpp' => formatRoundOrInt($total_v_keluar_pengadaan_hpp, 2),
            'v_keluar_pengadaan_acc_hpp' => formatRoundOrInt($total_v_keluar_pengadaan_acc_hpp, 2),
            'retur_keluar_pengadaan' => formatRoundOrInt($total_retur_keluar_pengadaan, 2),
            'v_retur_keluar_pengadaan_hpp' => formatRoundOrInt($total_v_retur_keluar_pengadaan_hpp, 2),
            'keluar_pengadaan_packing' => formatRoundOrInt($total_keluar_pengadaan_packing, 2),
            'v_keluar_pengadaan_packing_hpp' => formatRoundOrInt($total_v_keluar_pengadaan_packing_hpp, 2),
            'adjustment_jadi' => formatRoundOrInt($total_adjustment_jadi, 2),
            'v_adjustment_jadi_hpp' => formatRoundOrInt($total_v_adjustment_jadi_hpp, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Grand Total',
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'masuk_pengadaan' => formatRoundOrInt($grand_masuk_pengadaan, 2),
            'v_masuk_pengadaan_hpp' => formatRoundOrInt($grand_v_masuk_pengadaan_hpp, 2),
            'retur_masuk_pengadaan' => formatRoundOrInt($grand_retur_masuk_pengadaan, 2),
            'v_retur_masuk_pengadaan_hpp' => formatRoundOrInt($grand_v_retur_masuk_pengadaan_hpp, 2),
            'keluar_pengadaan' => formatRoundOrInt($grand_keluar_pengadaan, 2),
            'v_keluar_pengadaan_hpp' => formatRoundOrInt($grand_v_keluar_pengadaan_hpp, 2),
            'v_keluar_pengadaan_acc_hpp' => formatRoundOrInt($grand_v_keluar_pengadaan_acc_hpp, 2),
            'retur_keluar_pengadaan' => formatRoundOrInt($grand_retur_keluar_pengadaan, 2),
            'v_retur_keluar_pengadaan_hpp' => formatRoundOrInt($grand_v_retur_keluar_pengadaan_hpp, 2),
            'keluar_pengadaan_packing' => formatRoundOrInt($grand_keluar_pengadaan_packing, 2),
            'v_keluar_pengadaan_packing_hpp' => formatRoundOrInt($grand_v_keluar_pengadaan_packing_hpp, 2),
            'adjustment_jadi' => formatRoundOrInt($grand_adjustment_jadi, 2),
            'v_adjustment_jadi_hpp' => formatRoundOrInt($grand_v_adjustment_jadi_hpp, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function data_view_mutasi_hpp_unit_jahit($query_all, $query, $i_type_group, $date_from, $date_to)
    {
        /** grand total */
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_masuk_unit_jahit = 0;
        $grand_v_masuk_unit_jahit_hpp = 0;
        $grand_retur_dari_pengadaan = 0;
        $grand_v_retur_dari_pengadaan_hpp = 0;
        $grand_retur_dari_finishing = 0;
        $grand_v_retur_dari_finishing_hpp = 0;
        $grand_keluar_unit_jahit = 0;
        $grand_v_keluar_unit_jahit_hpp = 0;
        $grand_retur_wip = 0;
        $grand_v_retur_wip_hpp = 0;
        $grand_retur_pengadaan = 0;
        $grand_v_retur_pengadaan_hpp = 0;
        $grand_adjustment = 0;
        $grand_v_adjustment = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        /** grand total */
        foreach ($query_all->result() as $key) {
            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk_unit_jahit_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_unit_jahit, $key->v_price);
            $v_retur_dari_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_dari_pengadaan, $key->v_price);
            $v_retur_dari_finishing_hpp = $this->get_v_hpp($key->n_discount, $key->retur_dari_finishing, $key->v_price);
            $v_keluar_unit_jahit_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_unit_jahit, $key->v_price);
            $v_retur_wip_hpp = $this->get_v_hpp($key->n_discount, $key->retur_wip, $key->v_price);
            $v_retur_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_pengadaan, $key->v_price);
            $v_adjustment = $this->get_v_hpp($key->n_discount, $key->adjustment, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);
            
            $grand_sawal += (float) $key->sawal;
            $grand_v_sawal += (float) ($v_sawal_hpp);
            $grand_masuk_unit_jahit += (float) $key->masuk_unit_jahit;
            $grand_v_masuk_unit_jahit_hpp += (float) ($v_masuk_unit_jahit_hpp);
            $grand_retur_dari_pengadaan += (float) $key->retur_dari_pengadaan;
            $grand_v_retur_dari_pengadaan_hpp += (float) ($v_retur_dari_pengadaan_hpp);
            $grand_retur_dari_finishing += (float) $key->retur_dari_finishing;
            $grand_v_retur_dari_finishing_hpp += (float) ($v_retur_dari_finishing_hpp);
            $grand_keluar_unit_jahit += (float) $key->keluar_unit_jahit;
            $grand_v_keluar_unit_jahit_hpp += (float) ($v_keluar_unit_jahit_hpp);
            $grand_retur_wip += (float) $key->retur_wip;
            $grand_v_retur_wip_hpp += (float) ($v_retur_wip_hpp);
            $grand_retur_pengadaan += (float) $key->retur_pengadaan;
            $grand_v_retur_pengadaan_hpp += (float) ($v_retur_pengadaan_hpp);
            $grand_adjustment += (float) $key->adjustment;
            $grand_v_adjustment += (float) ($v_adjustment);
            $grand_sahir += (float) $key->sahir;
            $grand_v_sahir += (float) ($v_sahir_hpp);
        }

        /** total per page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_masuk_unit_jahit = 0;
        $total_v_masuk_unit_jahit_hpp = 0;
        $total_retur_dari_pengadaan = 0;
        $total_v_retur_dari_pengadaan_hpp = 0;
        $total_retur_dari_finishing = 0;
        $total_v_retur_dari_finishing_hpp = 0;
        $total_keluar_unit_jahit = 0;
        $total_v_keluar_unit_jahit_hpp = 0;
        $total_retur_wip = 0;
        $total_v_retur_wip_hpp = 0;
        $total_retur_pengadaan = 0;
        $total_v_retur_pengadaan_hpp = 0;
        $total_adjustment = 0;
        $total_v_adjustment = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** total per page */

        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_product' => $key->id_product,
                'i_product_base' => $key->i_product_base,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price,
                'n_discount' => $key->n_discount
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_base <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk_unit_jahit_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_unit_jahit, $key->v_price);
            $v_retur_dari_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_dari_pengadaan, $key->v_price);
            $v_retur_dari_finishing_hpp = $this->get_v_hpp($key->n_discount, $key->retur_dari_finishing, $key->v_price);
            $v_keluar_unit_jahit_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_unit_jahit, $key->v_price);
            $v_retur_wip_hpp = $this->get_v_hpp($key->n_discount, $key->retur_wip, $key->v_price);
            $v_retur_pengadaan_hpp = $this->get_v_hpp($key->n_discount, $key->retur_pengadaan, $key->v_price);
            $v_adjustment = $this->get_v_hpp($key->n_discount, $key->adjustment, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $__detail = array(
                'id' => $no,
                'id_product' => $key->id_product,
                'i_product_base' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => formatRoundOrInt($key->n_discount, 2),
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($v_sawal_hpp, 2),
                'masuk_unit_jahit' => formatRoundOrInt($key->masuk_unit_jahit, 2),
                'v_masuk_unit_jahit_hpp' => formatRoundOrInt($v_masuk_unit_jahit_hpp, 2),
                'retur_dari_pengadaan' => formatRoundOrInt($key->retur_dari_pengadaan, 2),
                'v_retur_dari_pengadaan_hpp' => formatRoundOrInt($v_retur_dari_pengadaan_hpp, 2),
                'retur_dari_finishing' => formatRoundOrInt($key->retur_dari_finishing, 2),
                'v_retur_dari_finishing_hpp' => formatRoundOrInt($v_retur_dari_finishing_hpp, 2),
                'keluar_unit_jahit' => formatRoundOrInt($key->keluar_unit_jahit, 2),
                'v_keluar_unit_jahit_hpp' => formatRoundOrInt($v_keluar_unit_jahit_hpp, 2),
                'retur_wip' => formatRoundOrInt($key->retur_wip, 2),
                'v_retur_wip_hpp' => formatRoundOrInt($v_retur_wip_hpp, 2),
                'retur_pengadaan' => formatRoundOrInt($key->retur_pengadaan, 2),
                'v_retur_pengadaan_hpp' => formatRoundOrInt($v_retur_pengadaan_hpp, 2),
                'adjustment' => formatRoundOrInt($key->adjustment, 2),
                'v_adjustment' => formatRoundOrInt($v_adjustment, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($v_sahir_hpp, 2)
            );

            $detail[] = $__detail;

            $total_sawal += (float) $__detail['sawal'];
            $total_v_sawal += (float) $__detail['v_sawal'];
            $total_masuk_unit_jahit += (float) $__detail['masuk_unit_jahit'];
            $total_v_masuk_unit_jahit_hpp += (float) $__detail['v_masuk_unit_jahit_hpp'];
            $total_retur_dari_pengadaan += (float) $__detail['retur_dari_pengadaan'];
            $total_v_retur_dari_pengadaan_hpp += (float) $__detail['v_retur_dari_pengadaan_hpp'];
            $total_retur_dari_finishing += (float) $__detail['retur_dari_finishing'];
            $total_v_retur_dari_finishing_hpp += (float) $__detail['v_retur_dari_finishing_hpp'];
            $total_keluar_unit_jahit += (float) $__detail['keluar_unit_jahit'];
            $total_v_keluar_unit_jahit_hpp += (float) $__detail['v_keluar_unit_jahit_hpp'];
            $total_retur_wip += (float) $__detail['retur_wip'];
            $total_v_retur_wip_hpp += (float) $__detail['v_retur_wip_hpp'];
            $total_retur_pengadaan += (float) $__detail['retur_pengadaan'];
            $total_v_retur_pengadaan_hpp += (float) $__detail['v_retur_pengadaan_hpp'];
            $total_adjustment += (float) $__detail['adjustment'];
            $total_v_adjustment += (float) $__detail['v_adjustment'];
            $total_sahir += (float) $__detail['sahir'];
            $total_v_sahir += (float) $__detail['v_sahir'];
        }

        $extra_row = [];
        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Total Per Page',
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'masuk_unit_jahit' => formatRoundOrInt($total_masuk_unit_jahit, 2),
            'v_masuk_unit_jahit_hpp' => formatRoundOrInt($total_v_masuk_unit_jahit_hpp, 2),
            'retur_dari_pengadaan' => formatRoundOrInt($total_retur_dari_pengadaan, 2),
            'v_retur_dari_pengadaan_hpp' => formatRoundOrInt($total_v_retur_dari_pengadaan_hpp, 2),
            'retur_dari_finishing' => formatRoundOrInt($total_retur_dari_finishing, 2),
            'v_retur_dari_finishing_hpp' => formatRoundOrInt($total_v_retur_dari_finishing_hpp, 2),
            'keluar_unit_jahit' => formatRoundOrInt($total_keluar_unit_jahit, 2),
            'v_keluar_unit_jahit_hpp' => formatRoundOrInt($total_v_keluar_unit_jahit_hpp, 2),
            'retur_wip' => formatRoundOrInt($total_retur_wip, 2),
            'v_retur_wip_hpp' => formatRoundOrInt($total_v_retur_wip_hpp, 2),
            'retur_pengadaan' => formatRoundOrInt($total_retur_pengadaan, 2),
            'v_retur_pengadaan_hpp' => formatRoundOrInt($total_v_retur_pengadaan_hpp, 2),
            'adjustment' => formatRoundOrInt($total_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($total_v_adjustment, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Grand Total',
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'masuk_unit_jahit' => formatRoundOrInt($grand_masuk_unit_jahit, 2),
            'v_masuk_unit_jahit_hpp' => formatRoundOrInt($grand_v_masuk_unit_jahit_hpp, 2),
            'retur_dari_pengadaan' => formatRoundOrInt($grand_retur_dari_pengadaan, 2),
            'v_retur_dari_pengadaan_hpp' => formatRoundOrInt($grand_v_retur_dari_pengadaan_hpp, 2),
            'retur_dari_finishing' => formatRoundOrInt($grand_retur_dari_finishing, 2),
            'v_retur_dari_finishing_hpp' => formatRoundOrInt($grand_v_retur_dari_finishing_hpp, 2),
            'keluar_unit_jahit' => formatRoundOrInt($grand_keluar_unit_jahit, 2),
            'v_keluar_unit_jahit_hpp' => formatRoundOrInt($grand_v_keluar_unit_jahit_hpp, 2),
            'retur_wip' => formatRoundOrInt($grand_retur_wip, 2),
            'v_retur_wip_hpp' => formatRoundOrInt($grand_v_retur_wip_hpp, 2),
            'retur_pengadaan' => formatRoundOrInt($grand_retur_pengadaan, 2),
            'v_retur_pengadaan_hpp' => formatRoundOrInt($grand_v_retur_pengadaan_hpp, 2),
            'adjustment' => formatRoundOrInt($grand_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($grand_v_adjustment, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function data_view_mutasi_hpp_finishing($query_all, $query, $i_type_group, $date_from, $date_to)
    {
        /** grand total  */
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_masuk1 = 0;
        $grand_v_masuk1 = 0;
        $grand_masuk2 = 0;
        $grand_v_masuk2 = 0;
        $grand_masuk3 = 0;
        $grand_v_masuk3 = 0;
        $grand_keluar1 = 0;
        $grand_v_keluar1 = 0;
        $grand_v_keluar_qc_acc = 0;
        $grand_keluar2 = 0;
        $grand_v_keluar2 = 0;
        $grand_keluar3 = 0;
        $grand_v_keluar3 = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        
        /** grand total */
        foreach ($query_all->result() as $key) {

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk1 = $this->get_v_hpp($key->n_discount, $key->masuk1, $key->v_price);
            $v_masuk2 = $this->get_v_hpp($key->n_discount, $key->masuk2, $key->v_price);
            $v_masuk3 = $this->get_v_hpp($key->n_discount, $key->masuk3, $key->v_price);
            $v_keluar1 = $this->get_v_hpp($key->n_discount, $key->keluar1, $key->v_price);
            $v_keluar2 = $this->get_v_hpp($key->n_discount, $key->keluar2, $key->v_price);
            $v_keluar3 = $this->get_v_hpp($key->n_discount, $key->keluar3, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);
            
                $grand_sawal += (float) $key->sawal;
                $grand_v_sawal += (float) ($v_sawal_hpp);
                $grand_masuk1 += (float) $key->masuk1;
                $grand_v_masuk1 += (float) ($v_masuk1);
                $grand_masuk2 += (float) $key->masuk2;
                $grand_v_masuk2 += (float) ($v_masuk2);
                $grand_masuk3 += (float) $key->masuk3;
                $grand_v_masuk3 += (float) ($v_masuk3);
                $grand_keluar1 += (float) $key->keluar1;
                $grand_v_keluar1 += (float) ($v_keluar1);
                $grand_v_keluar_qc_acc += (float) ($key->v_keluar_qc_acc);
                $grand_keluar2 += (float) $key->keluar2;
                $grand_v_keluar2 += (float) ($v_keluar2);
                $grand_keluar3 += (float) $key->keluar3;
                $grand_v_keluar3 += (float) ($v_keluar3);
                $grand_sahir += (float) $key->sahir;
                $grand_v_sahir += (float) ($v_sahir_hpp);
        }

        /** total per page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_masuk1 = 0;
        $total_v_masuk1 = 0;
        $total_masuk2 = 0;
        $total_v_masuk2 = 0;
        $total_masuk3 = 0;
        $total_v_masuk3 = 0;
        $total_keluar1 = 0;
        $total_v_keluar1 = 0;
        $total_v_keluar_qc_acc = 0;
        $total_keluar2 = 0;
        $total_v_keluar2 = 0;
        $total_keluar3 = 0;
        $total_v_keluar3 = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** total per page */

        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_product' => $key->id_product,
                'i_product_base' => $key->i_product_base,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price,
                'n_discount' => $key->n_discount
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_base <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk1 = $this->get_v_hpp($key->n_discount, $key->masuk1, $key->v_price);
            $v_masuk2 = $this->get_v_hpp($key->n_discount, $key->masuk2, $key->v_price);
            $v_masuk3 = $this->get_v_hpp($key->n_discount, $key->masuk3, $key->v_price);
            $v_keluar1 = $this->get_v_hpp($key->n_discount, $key->keluar1, $key->v_price);
            $v_keluar2 = $this->get_v_hpp($key->n_discount, $key->keluar2, $key->v_price);
            $v_keluar3 = $this->get_v_hpp($key->n_discount, $key->keluar3, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $__detail = array(
                'id' => "$no",
                'id_product' => $key->id_product,
                'i_product_base' => $html,
                'e_product_basename' => $key->e_product_basename . ' - ' . $key->e_color_name . ' - ' . $key->e_size_name,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => formatRoundOrInt($key->n_discount, 2),
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($v_sawal_hpp, 2),
                'masuk1' => formatRoundOrInt($key->masuk1, 2),
                'v_masuk1' => formatRoundOrInt($v_masuk1, 2),
                'masuk2' => formatRoundOrInt($key->masuk2, 2),
                'v_masuk2' => formatRoundOrInt($v_masuk2, 2),
                'masuk3' => formatRoundOrInt($key->masuk3, 2),
                'v_masuk3' => formatRoundOrInt($v_masuk3, 2),
                'keluar1' => formatRoundOrInt($key->keluar1, 2),
                'v_keluar1' => formatRoundOrInt($v_keluar1, 2),
                'v_keluar_qc_acc' => formatRoundOrInt($key->v_keluar_qc_acc),
                'keluar2' => formatRoundOrInt($key->keluar2, 2),
                'v_keluar2' => formatRoundOrInt($v_keluar2, 2),
                'keluar3' => formatRoundOrInt($key->keluar3, 2),
                'v_keluar3' => formatRoundOrInt($v_keluar3, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($v_sahir_hpp, 2)
            );
            $detail[] = $__detail;

            $total_sawal += (float) $__detail['sawal'];
            $total_v_sawal += (float) $__detail['v_sawal'];
            $total_masuk1 += (float) $__detail['masuk1'];
            $total_v_masuk1 += (float) $__detail['v_masuk1'];
            $total_masuk2 += (float) $__detail['masuk2'];
            $total_v_masuk2 += (float) $__detail['v_masuk2'];
            $total_masuk3 += (float) $__detail['masuk3'];
            $total_v_masuk3 += (float) $__detail['v_masuk3'];
            $total_keluar1 += (float) $__detail['keluar1'];
            $total_v_keluar1 += (float) $__detail['v_keluar1'];
            $total_v_keluar_qc_acc += (float) $__detail['v_keluar_qc_acc'];
            $total_keluar2 += (float) $__detail['keluar2'];
            $total_v_keluar2 += (float) $__detail['v_keluar2'];
            $total_keluar3 += (float) $__detail['keluar3'];
            $total_v_keluar3 += (float) $__detail['v_keluar3'];
            $total_sahir += (float) $__detail['sahir'];
            $total_v_sahir += (float) $__detail['v_sahir'];
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Total Per Page',
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'masuk1' => formatRoundOrInt($total_masuk1, 2),
            'v_masuk1' => formatRoundOrInt($total_v_masuk1, 2),
            'masuk2' => formatRoundOrInt($total_masuk2, 2),
            'v_masuk2' => formatRoundOrInt($total_v_masuk2, 2),
            'masuk3' => formatRoundOrInt($total_masuk3, 2),
            'v_masuk3' => formatRoundOrInt($total_v_masuk3, 2),
            'keluar1' => formatRoundOrInt($total_keluar1, 2),
            'v_keluar1' => formatRoundOrInt($total_v_keluar1, 2),
            'v_keluar_qc_acc' => formatRoundOrInt($total_v_keluar_qc_acc, 2),
            'keluar2' => formatRoundOrInt($total_keluar2, 2),
            'v_keluar2' => formatRoundOrInt($total_v_keluar2, 2),
            'keluar3' => formatRoundOrInt($total_keluar3, 2),
            'v_keluar3' => formatRoundOrInt($total_v_keluar3, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Grand Total',
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'masuk1' => formatRoundOrInt($grand_masuk1, 2),
            'v_masuk1' => formatRoundOrInt($grand_v_masuk1, 2),
            'masuk2' => formatRoundOrInt($grand_masuk2, 2),
            'v_masuk2' => formatRoundOrInt($grand_v_masuk2, 2),
            'masuk3' => formatRoundOrInt($grand_masuk3, 2),
            'v_masuk3' => formatRoundOrInt($grand_v_masuk3, 2),
            'keluar1' => formatRoundOrInt($grand_keluar1, 2),
            'v_keluar1' => formatRoundOrInt($grand_v_keluar1, 2),
            'v_keluar_qc_acc' => formatRoundOrInt($grand_v_keluar_qc_acc, 2),
            'keluar2' => formatRoundOrInt($grand_keluar2, 2),
            'v_keluar2' => formatRoundOrInt($grand_v_keluar2, 2),
            'keluar3' => formatRoundOrInt($grand_keluar3, 2),
            'v_keluar3' => formatRoundOrInt($grand_v_keluar3, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function data_view_mutasi_hpp_unit_packing($query_all, $query, $i_type_group, $date_from, $date_to)
    {
        /** grand total  */
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_masuk1 = 0;
        $grand_v_masuk1 = 0;
        $grand_masuk1_perbaikan = 0;
        $grand_v_masuk1_perbaikan = 0;
        $grand_masuk2 = 0;
        $grand_v_masuk2 = 0;
        $grand_masuk2_perbaikan = 0;
        $grand_v_masuk2_perbaikan = 0;
        $grand_masuk3 = 0;
        $grand_v_masuk3 = 0;
        $grand_masuk4 = 0;
        $grand_v_masuk4 = 0;
        $grand_masuk5 = 0;
        $grand_v_masuk5 = 0;
        $grand_keluar1 = 0;
        $grand_v_keluar1 = 0;
        $grand_keluar1_perbaikan = 0;
        $grand_v_keluar1_perbaikan = 0;
        $grand_keluar2 = 0;
        $grand_v_keluar2 = 0;
        $grand_keluar2_perbaikan = 0;
        $grand_v_keluar2_perbaikan = 0;
        $grand_keluar3 = 0;
        $grand_v_keluar3 = 0;
        $grand_keluar4 = 0;
        $grand_v_keluar4 = 0;
        $grand_adjustment = 0;
        $grand_v_adjustment = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        /** grand total */
        foreach ($query_all->result() as $key) {
            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk1 = $this->get_v_hpp($key->n_discount, $key->masuk1, $key->v_price);
            $v_masuk1_perbaikan = $this->get_v_hpp($key->n_discount, $key->masuk1_perbaikan, $key->v_price);
            $v_masuk2 = $this->get_v_hpp($key->n_discount, $key->masuk2, $key->v_price);
            $v_masuk2_perbaikan = $this->get_v_hpp($key->n_discount, $key->masuk2_perbaikan, $key->v_price);
            $v_masuk3 = $this->get_v_hpp($key->n_discount, $key->masuk3, $key->v_price);
            $v_masuk4 = $this->get_v_hpp($key->n_discount, $key->masuk4, $key->v_price);
            $v_masuk5 = $this->get_v_hpp($key->n_discount, $key->masuk5, $key->v_price);
            $v_keluar1 = $this->get_v_hpp($key->n_discount, $key->keluar1, $key->v_price);
            $v_keluar1_perbaikan = $this->get_v_hpp($key->n_discount, $key->keluar1_perbaikan, $key->v_price);
            $v_keluar2 = $this->get_v_hpp($key->n_discount, $key->keluar2, $key->v_price);
            $v_keluar2_perbaikan = $this->get_v_hpp($key->n_discount, $key->keluar2_perbaikan, $key->v_price);
            $v_keluar3 = $this->get_v_hpp($key->n_discount, $key->keluar3, $key->v_price);
            $v_keluar4 = $this->get_v_hpp($key->n_discount, $key->keluar4, $key->v_price);
            $v_adjustment = $this->get_v_hpp($key->n_discount, $key->adjustment, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            
            $grand_sawal += (float) $key->sawal;
            $grand_v_sawal += (float) ($v_sawal_hpp);
            $grand_masuk1 += (float) $key->masuk1;
            $grand_v_masuk1 += (float) ($v_masuk1);
            $grand_masuk1_perbaikan += (float) $key->masuk1_perbaikan;
            $grand_v_masuk1_perbaikan += (float) ($v_masuk1_perbaikan);
            $grand_masuk2 += (float) $key->masuk2;
            $grand_v_masuk2 += (float) ($v_masuk2);
            $grand_masuk2_perbaikan += (float) $key->masuk2_perbaikan;
            $grand_v_masuk2_perbaikan += (float) ($v_masuk2_perbaikan);
            $grand_masuk3 += (float) $key->masuk3;
            $grand_v_masuk3 += (float) ($v_masuk3);
            $grand_masuk4 += (float) $key->masuk4;
            $grand_v_masuk4 += (float) ($v_masuk4);
            $grand_masuk5 += (float) $key->masuk5;
            $grand_v_masuk5 += (float) ($v_masuk5);
            $grand_keluar1 += (float) $key->keluar1;
            $grand_v_keluar1 += (float) ($v_keluar1);
            $grand_keluar1_perbaikan += (float) $key->keluar1_perbaikan;
            $grand_v_keluar1_perbaikan += (float) ($v_keluar1_perbaikan);
            $grand_keluar2 += (float) $key->keluar2;
            $grand_v_keluar2 += (float) ($v_keluar2);
            $grand_keluar2_perbaikan += (float) $key->keluar2_perbaikan;
            $grand_v_keluar2_perbaikan += (float) ($v_keluar2_perbaikan);
            $grand_keluar3 += (float) $key->keluar3;
            $grand_v_keluar3 += (float) ($v_keluar3);
            $grand_keluar4 += (float) $key->keluar4;
            $grand_v_keluar4 += (float) ($v_keluar4);
            $grand_adjustment += (float) $key->adjustment;
            $grand_v_adjustment += (float) ($v_adjustment);
            $grand_sahir += (float) $key->sahir;
            $grand_v_sahir += (float) ($v_sahir_hpp);
        }

        /** total per page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_masuk1 = 0;
        $total_v_masuk1 = 0;
        $total_masuk1_perbaikan = 0;
        $total_v_masuk1_perbaikan = 0;
        $total_masuk2 = 0;
        $total_v_masuk2 = 0;
        $total_masuk2_perbaikan = 0;
        $total_v_masuk2_perbaikan = 0;
        $total_masuk3 = 0;
        $total_v_masuk3 = 0;
        $total_masuk4 = 0;
        $total_v_masuk4 = 0;
        $total_masuk5 = 0;
        $total_v_masuk5 = 0;
        $total_keluar1 = 0;
        $total_v_keluar1 = 0;
        $total_keluar1_perbaikan = 0;
        $total_v_keluar1_perbaikan = 0;
        $total_keluar2 = 0;
        $total_v_keluar2 = 0;
        $total_keluar2_perbaikan = 0;
        $total_v_keluar2_perbaikan = 0;
        $total_keluar3 = 0;
        $total_v_keluar3 = 0;
        $total_keluar4 = 0;
        $total_v_keluar4 = 0;
        $total_adjustment = 0;
        $total_v_adjustment = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** total per page */

        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_product' => $key->id_product,
                'i_product_base' => $key->i_product_base,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price,
                'n_discount' => $key->n_discount
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_base <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk1 = $this->get_v_hpp($key->n_discount, $key->masuk1, $key->v_price);
            $v_masuk1_perbaikan = $this->get_v_hpp($key->n_discount, $key->masuk1_perbaikan, $key->v_price);
            $v_masuk2 = $this->get_v_hpp($key->n_discount, $key->masuk2, $key->v_price);
            $v_masuk2_perbaikan = $this->get_v_hpp($key->n_discount, $key->masuk2_perbaikan, $key->v_price);
            $v_masuk3 = $this->get_v_hpp($key->n_discount, $key->masuk3, $key->v_price);
            $v_masuk4 = $this->get_v_hpp($key->n_discount, $key->masuk4, $key->v_price);
            $v_masuk5 = $this->get_v_hpp($key->n_discount, $key->masuk5, $key->v_price);
            $v_keluar1 = $this->get_v_hpp($key->n_discount, $key->keluar1, $key->v_price);
            $v_keluar1_perbaikan = $this->get_v_hpp($key->n_discount, $key->keluar1_perbaikan, $key->v_price);
            $v_keluar2 = $this->get_v_hpp($key->n_discount, $key->keluar2, $key->v_price);
            $v_keluar2_perbaikan = $this->get_v_hpp($key->n_discount, $key->keluar2_perbaikan, $key->v_price);
            $v_keluar3 = $this->get_v_hpp($key->n_discount, $key->keluar3, $key->v_price);
            $v_keluar4 = $this->get_v_hpp($key->n_discount, $key->keluar4, $key->v_price);
            $v_adjustment = $this->get_v_hpp($key->n_discount, $key->adjustment, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $__detail = array(
                'id' => $no,
                'id_product' => $key->id_product,
                'i_product_base' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => formatRoundOrInt($key->n_discount, 2),
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($v_sawal_hpp, 2),
                'masuk1' => formatRoundOrInt($key->masuk1, 2),
                'v_masuk1' => formatRoundOrInt($v_masuk1, 2),
                'masuk1_perbaikan' => formatRoundOrInt($key->masuk1_perbaikan, 2),
                'v_masuk1_perbaikan' => formatRoundOrInt($v_masuk1_perbaikan, 2),
                'masuk2' => formatRoundOrInt($key->masuk2, 2),
                'v_masuk2' => formatRoundOrInt($v_masuk2, 2),
                'masuk2_perbaikan' => formatRoundOrInt($key->masuk2_perbaikan, 2),
                'v_masuk2_perbaikan' => formatRoundOrInt($v_masuk2_perbaikan, 2),
                'masuk3' => formatRoundOrInt($key->masuk3, 2),
                'v_masuk3' => formatRoundOrInt($v_masuk3, 2),
                'masuk4' => formatRoundOrInt($key->masuk4, 2),
                'v_masuk4' => formatRoundOrInt($v_masuk4, 2),
                'masuk5' => formatRoundOrInt($key->masuk5, 2),
                'v_masuk5' => formatRoundOrInt($v_masuk5, 2),
                'keluar1' => formatRoundOrInt($key->keluar1, 2),
                'v_keluar1' => formatRoundOrInt($v_keluar1, 2),
                'keluar1_perbaikan' => formatRoundOrInt($key->keluar1_perbaikan, 2),
                'v_keluar1_perbaikan' => formatRoundOrInt($v_keluar1_perbaikan, 2),
                'keluar2' => formatRoundOrInt($key->keluar2, 2),
                'v_keluar2' => formatRoundOrInt($v_keluar2, 2),
                'keluar2_perbaikan' => formatRoundOrInt($key->keluar2_perbaikan, 2),
                'v_keluar2_perbaikan' => formatRoundOrInt($v_keluar2_perbaikan, 2),
                'keluar3' => formatRoundOrInt($key->keluar3, 2),
                'v_keluar3' => formatRoundOrInt($v_keluar3, 2),
                'keluar4' => formatRoundOrInt($key->keluar4, 2),
                'v_keluar4' => formatRoundOrInt($v_keluar4, 2),
                'adjustment' => formatRoundOrInt($key->adjustment, 2),
                'v_adjustment' => formatRoundOrInt($v_adjustment, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($v_sahir_hpp, 2)
            );
            $detail[] = $__detail;

            $total_sawal += (float) $__detail['sawal'];
            $total_v_sawal += (float) $__detail['v_sawal'];
            $total_masuk1 += (float) $__detail['masuk1'];
            $total_v_masuk1 += (float) $__detail['v_masuk1'];
            $total_masuk1_perbaikan += (float) $__detail['masuk1_perbaikan'];
            $total_v_masuk1_perbaikan += (float) $__detail['v_masuk1_perbaikan'];
            $total_masuk2 += (float) $__detail['masuk2'];
            $total_v_masuk2 += (float) $__detail['v_masuk2'];
            $total_masuk2_perbaikan += (float) $__detail['masuk2_perbaikan'];
            $total_v_masuk2_perbaikan += (float) $__detail['v_masuk2_perbaikan'];
            $total_masuk3 += (float) $__detail['masuk3'];
            $total_v_masuk3 += (float) $__detail['v_masuk3'];
            $total_masuk4 += (float) $__detail['masuk4'];
            $total_v_masuk4 += (float) $__detail['v_masuk4'];
            $total_masuk5 += (float) $__detail['masuk5'];
            $total_v_masuk5 += (float) $__detail['v_masuk5'];
            $total_keluar1 += (float) $__detail['keluar1'];
            $total_v_keluar1 += (float) $__detail['v_keluar1'];
            $total_keluar1_perbaikan += (float) $__detail['keluar1_perbaikan'];
            $total_v_keluar1_perbaikan += (float) $__detail['v_keluar1_perbaikan'];
            $total_keluar2 += (float) $__detail['keluar2'];
            $total_v_keluar2 += (float) $__detail['v_keluar2'];
            $total_keluar2_perbaikan += (float) $__detail['keluar2_perbaikan'];
            $total_v_keluar2_perbaikan += (float) $__detail['v_keluar2_perbaikan'];
            $total_keluar3 += (float) $__detail['keluar3'];
            $total_v_keluar3 += (float) $__detail['v_keluar3'];
            $total_keluar4 += (float) $__detail['keluar4'];
            $total_v_keluar4 += (float) $__detail['v_keluar4'];
            $total_adjustment += (float) $__detail['adjustment'];
            $total_v_adjustment += (float) $__detail['v_adjustment'];
            $total_sahir += (float) $__detail['sahir'];
            $total_v_sahir += (float) $__detail['v_sahir'];
        }

        // total per page
        $extra_row = [];
        $extra_row[] = [
            "id" => "#",
            "i_product_base" => "Total Per Page",
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'masuk1' => formatRoundOrInt($total_masuk1, 2),
            'v_masuk1' => formatRoundOrInt($total_v_masuk1, 2),
            'masuk1_perbaikan' => formatRoundOrInt($total_masuk1_perbaikan, 2),
            'v_masuk1_perbaikan' => formatRoundOrInt($total_v_masuk1_perbaikan, 2),
            'masuk2' => formatRoundOrInt($total_masuk2, 2),
            'v_masuk2' => formatRoundOrInt($total_v_masuk2, 2),
            'masuk2_perbaikan' => formatRoundOrInt($total_masuk2_perbaikan, 2),
            'v_masuk2_perbaikan' => formatRoundOrInt($total_v_masuk2_perbaikan, 2),
            'masuk3' => formatRoundOrInt($total_masuk3, 2),
            'v_masuk3' => formatRoundOrInt($total_v_masuk3, 2),
            'masuk4' => formatRoundOrInt($total_masuk4, 2),
            'v_masuk4' => formatRoundOrInt($total_v_masuk4, 2),
            'masuk5' => formatRoundOrInt($total_masuk5, 2),
            'v_masuk5' => formatRoundOrInt($total_v_masuk5, 2),
            'keluar1' => formatRoundOrInt($total_keluar1, 2),
            'v_keluar1' => formatRoundOrInt($total_v_keluar1, 2),
            'keluar1_perbaikan' => formatRoundOrInt($total_keluar1_perbaikan, 2),
            'v_keluar1_perbaikan' => formatRoundOrInt($total_v_keluar1_perbaikan, 2),
            'keluar2' => formatRoundOrInt($total_keluar2, 2),
            'v_keluar2' => formatRoundOrInt($total_v_keluar2, 2),
            'keluar2_perbaikan' => formatRoundOrInt($total_keluar2_perbaikan, 2),
            'v_keluar2_perbaikan' => formatRoundOrInt($total_v_keluar2_perbaikan, 2),
            'keluar3' => formatRoundOrInt($total_keluar3, 2),
            'v_keluar3' => formatRoundOrInt($total_v_keluar3, 2),
            'keluar4' => formatRoundOrInt($total_keluar4, 2),
            'v_keluar4' => formatRoundOrInt($total_v_keluar4, 2),
            'adjustment' => formatRoundOrInt($total_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($total_v_adjustment, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            "id" => "#",
            "i_product_base" => "Grand Total",
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'masuk1' => formatRoundOrInt($grand_masuk1, 2),
            'v_masuk1' => formatRoundOrInt($grand_v_masuk1, 2),
            'masuk1_perbaikan' => formatRoundOrInt($grand_masuk1_perbaikan, 2),
            'v_masuk1_perbaikan' => formatRoundOrInt($grand_v_masuk1_perbaikan, 2),
            'masuk2' => formatRoundOrInt($grand_masuk2, 2),
            'v_masuk2' => formatRoundOrInt($grand_v_masuk2, 2),
            'masuk2_perbaikan' => formatRoundOrInt($grand_masuk2_perbaikan, 2),
            'v_masuk2_perbaikan' => formatRoundOrInt($grand_v_masuk2_perbaikan, 2),
            'masuk3' => formatRoundOrInt($grand_masuk3, 2),
            'v_masuk3' => formatRoundOrInt($grand_v_masuk3, 2),
            'masuk4' => formatRoundOrInt($grand_masuk4, 2),
            'v_masuk4' => formatRoundOrInt($grand_v_masuk4, 2),
            'masuk5' => formatRoundOrInt($grand_masuk5, 2),
            'v_masuk5' => formatRoundOrInt($grand_v_masuk5, 2),
            'keluar1' => formatRoundOrInt($grand_keluar1, 2),
            'v_keluar1' => formatRoundOrInt($grand_v_keluar1, 2),
            'keluar1_perbaikan' => formatRoundOrInt($grand_keluar1_perbaikan, 2),
            'v_keluar1_perbaikan' => formatRoundOrInt($grand_v_keluar1_perbaikan, 2),
            'keluar2' => formatRoundOrInt($grand_keluar2, 2),
            'v_keluar2' => formatRoundOrInt($grand_v_keluar2, 2),
            'keluar2_perbaikan' => formatRoundOrInt($grand_keluar2_perbaikan, 2),
            'v_keluar2_perbaikan' => formatRoundOrInt($grand_v_keluar2_perbaikan, 2),
            'keluar3' => formatRoundOrInt($grand_keluar3, 2),
            'v_keluar3' => formatRoundOrInt($grand_v_keluar3, 2),
            'keluar4' => formatRoundOrInt($grand_keluar4, 2),
            'v_keluar4' => formatRoundOrInt($grand_v_keluar4, 2),
            'adjustment' => formatRoundOrInt($grand_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($grand_v_adjustment, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    private function data_view_mutasi_hpp_gudang_jadi($query_all, $query, $i_type_group, $date_from, $date_to)
    {
        /** grand total */
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_masuk_gudang_jadi_packing = 0;
        $grand_v_masuk_gudang_jadi_packing_hpp = 0;
        $grand_masuk_gudang_jadi_finishing = 0;
        $grand_v_masuk_gudang_jadi_finishing_hpp = 0;
        $grand_bbm_retur = 0;
        $grand_v_bbm_retur_hpp = 0;
        $grand_btb_distributor = 0;
        $grand_v_btb_distributor_hpp = 0;
        $grand_pb = 0;
        $grand_v_pb_hpp = 0;
        $grand_konversi_stock_in = 0;
        $grand_v_konversi_stock_in_hpp = 0;
        $grand_sj = 0;
        $grand_v_sj_hpp = 0;
        $grand_retur_gudang_jadi = 0;
        $grand_v_retur_gudang_jadi_hpp = 0;
        $grand_retur_pembelian = 0;
        $grand_v_retur_pembelian_hpp = 0;
        $grand_sjp = 0;
        $grand_v_sjp_hpp = 0;
        $grand_konversi_stock_out = 0;
        $grand_v_konversi_stock_out_hpp = 0;
        $grand_adjustment = 0;
        $grand_v_adjustment = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        /** grand total */
        foreach ($query_all->result() as $key) {
            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_masuk_gudang_jadi_packing_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_gudang_jadi_packing, $key->v_price);
            $v_masuk_gudang_jadi_finishing_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_gudang_jadi_finishing, $key->v_price);
            $v_bbm_retur_hpp = $this->get_v_hpp($key->n_discount, $key->bbm_retur, $key->v_price);
            $v_btb_distributor_hpp = $this->get_v_hpp($key->n_discount, $key->btb_distributor, $key->v_price);
            $v_pb_hpp = $this->get_v_hpp($key->n_discount, $key->pb, $key->v_price);
            $v_konversi_stock_in_hpp = $this->get_v_hpp($key->n_discount, $key->konversi_stock_in, $key->v_price);
            $v_sj_hpp = $this->get_v_hpp($key->n_discount, $key->sj, $key->v_price);
            $v_retur_gudang_jadi_hpp = $this->get_v_hpp($key->n_discount, $key->retur_gudang_jadi, $key->v_price);
            $v_retur_pembelian_hpp = $this->get_v_hpp($key->n_discount, $key->retur_pembelian, $key->v_price);
            $v_sjp_hpp = $this->get_v_hpp($key->n_discount, $key->sjp, $key->v_price);
            $v_konversi_stock_out_hpp = $this->get_v_hpp($key->n_discount, $key->konversi_stock_out, $key->v_price);
            $v_adjustment_hpp = $this->get_v_hpp($key->n_discount, abs($key->adjustment), $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

           
            $grand_sawal += (float) $key->sawal;
            $grand_v_sawal += (float) ($v_sawal_hpp);
            $grand_masuk_gudang_jadi_packing += (float) $key->masuk_gudang_jadi_packing;
            $grand_v_masuk_gudang_jadi_packing_hpp += (float) ($v_masuk_gudang_jadi_packing_hpp);
            $grand_masuk_gudang_jadi_finishing += (float) $key->masuk_gudang_jadi_finishing;
            $grand_v_masuk_gudang_jadi_finishing_hpp += (float) ($v_masuk_gudang_jadi_finishing_hpp);
            $grand_bbm_retur += (float) $key->bbm_retur;
            $grand_v_bbm_retur_hpp += (float) ($v_bbm_retur_hpp);
            $grand_btb_distributor += (float) $key->btb_distributor;
            $grand_v_btb_distributor_hpp += (float) ($v_btb_distributor_hpp);
            $grand_pb += (float) $key->pb;
            $grand_v_pb_hpp += (float) ($v_pb_hpp);
            $grand_konversi_stock_in += (float) $key->konversi_stock_in;
            $grand_v_konversi_stock_in_hpp += (float) ($v_konversi_stock_in_hpp);
            $grand_sj += (float) $key->sj;
            $grand_v_sj_hpp += (float) ($v_sj_hpp);
            $grand_retur_gudang_jadi += (float) $key->retur_gudang_jadi;
            $grand_v_retur_gudang_jadi_hpp += (float) ($v_retur_gudang_jadi_hpp);
            $grand_retur_pembelian += (float) $key->retur_pembelian;
            $grand_v_retur_pembelian_hpp += (float) ($v_retur_pembelian_hpp);
            $grand_sjp += (float) $key->sjp;
            $grand_v_sjp_hpp += (float) ($v_sjp_hpp);
            $grand_konversi_stock_out += (float) $key->konversi_stock_out;
            $grand_v_konversi_stock_out_hpp += (float) ($v_konversi_stock_out_hpp);
            $grand_adjustment += (float) $key->adjustment;
            $grand_v_adjustment += (float) ($v_adjustment_hpp);
            $grand_sahir += (float) $key->sahir;
            $grand_v_sahir += (float) ($v_sahir_hpp);
        }

        /** total per page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_masuk_gudang_jadi_packing = 0;
        $total_v_masuk_gudang_jadi_packing_hpp = 0;
        $total_masuk_gudang_jadi_finishing = 0;
        $total_v_masuk_gudang_jadi_finishing_hpp = 0;
        $total_bbm_retur = 0;
        $total_v_bbm_retur_hpp = 0;
        $total_btb_distributor = 0;
        $total_v_btb_distributor_hpp = 0;
        $total_pb = 0;
        $total_v_pb_hpp = 0;
        $total_konversi_stock_in = 0;
        $total_v_konversi_stock_in_hpp = 0;
        $total_sj = 0;
        $total_v_sj_hpp = 0;
        $total_retur_gudang_jadi = 0;
        $total_v_retur_gudang_jadi_hpp = 0;
        $total_retur_pembelian = 0;
        $total_v_retur_pembelian_hpp = 0;
        $total_sjp = 0;
        $total_v_sjp_hpp = 0;
        $total_konversi_stock_out = 0;
        $total_v_konversi_stock_out_hpp = 0;
        $total_adjustment = 0;
        $total_v_adjustment = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** total per page */

        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_product' => $key->id_product,
                'i_product_base' => $key->i_product_base,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price,
                'n_discount' => $key->n_discount
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_product_base <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);

            $v_masuk_gudang_jadi_packing_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_gudang_jadi_packing, $key->v_price);
            $v_masuk_gudang_jadi_finishing_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_gudang_jadi_finishing, $key->v_price);
            $v_bbm_retur_hpp = $this->get_v_hpp($key->n_discount, $key->bbm_retur, $key->v_price);
            $v_btb_distributor_hpp = $this->get_v_hpp($key->n_discount, $key->btb_distributor, $key->v_price);
            $v_pb_hpp = $this->get_v_hpp($key->n_discount, $key->pb, $key->v_price);
            $v_konversi_stock_in_hpp = $this->get_v_hpp($key->n_discount, $key->konversi_stock_in, $key->v_price);
            $v_sj_hpp = $this->get_v_hpp($key->n_discount, $key->sj, $key->v_price);
            $v_retur_gudang_jadi_hpp = $this->get_v_hpp($key->n_discount, $key->retur_gudang_jadi, $key->v_price);
            $v_retur_pembelian_hpp = $this->get_v_hpp($key->n_discount, $key->retur_pembelian, $key->v_price);
            $v_sjp_hpp = $this->get_v_hpp($key->n_discount, $key->sjp, $key->v_price);
            $v_konversi_stock_out_hpp = $this->get_v_hpp($key->n_discount, $key->konversi_stock_out, $key->v_price);
            $v_adjustment_hpp = $this->get_v_hpp($key->n_discount, abs($key->adjustment), $key->v_price);

            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $__detail = array(
                'id' => $no,
                'id_product' => $key->id_product,
                'i_product_base' => $html,
                'e_product_basename' => $key->e_product_basename,
                'e_color_name' => $key->e_color_name,
                'e_size_name' => $key->e_size_name,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => formatRoundOrInt($key->n_discount, 2),
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($v_sawal_hpp, 2),
                'masuk_gudang_jadi_packing' => formatRoundOrInt($key->masuk_gudang_jadi_packing, 2),
                'v_masuk_gudang_jadi_packing_hpp' => formatRoundOrInt($v_masuk_gudang_jadi_packing_hpp, 2),
                'masuk_gudang_jadi_finishing' => formatRoundOrInt($key->masuk_gudang_jadi_finishing, 2),
                'v_masuk_gudang_jadi_finishing_hpp' => formatRoundOrInt($v_masuk_gudang_jadi_finishing_hpp, 2),
                'bbm_retur' => formatRoundOrInt($key->bbm_retur, 2),
                'v_bbm_retur_hpp' => formatRoundOrInt($v_bbm_retur_hpp, 2),
                'btb_distributor' => formatRoundOrInt($key->btb_distributor, 2),
                'v_btb_distributor_hpp' => formatRoundOrInt($v_btb_distributor_hpp, 2),
                'pb' => formatRoundOrInt($key->pb, 2),
                'v_pb_hpp' => formatRoundOrInt($v_pb_hpp, 2),
                'konversi_stock_in' => formatRoundOrInt($key->konversi_stock_in, 2),
                'v_konversi_stock_in_hpp' => formatRoundOrInt($v_konversi_stock_in_hpp, 2),
                'sj' => formatRoundOrInt($key->sj, 2),
                'v_sj_hpp' => formatRoundOrInt($v_sj_hpp, 2),
                'retur_gudang_jadi' => formatRoundOrInt($key->retur_gudang_jadi, 2),
                'v_retur_gudang_jadi_hpp' => formatRoundOrInt($v_retur_gudang_jadi_hpp, 2),
                'retur_pembelian' => formatRoundOrInt($key->retur_pembelian, 2),
                'v_retur_pembelian_hpp' => formatRoundOrInt($v_retur_pembelian_hpp, 2),
                'sjp' => formatRoundOrInt($key->sjp, 2),
                'v_sjp_hpp' => formatRoundOrInt($v_sjp_hpp, 2),
                'konversi_stock_out' => formatRoundOrInt($key->konversi_stock_out, 2),
                'v_konversi_stock_out_hpp' => formatRoundOrInt($v_konversi_stock_out_hpp, 2),
                'adjustment' => formatRoundOrInt($key->adjustment, 2),
                'v_adjustment' => formatRoundOrInt($v_adjustment_hpp, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($v_sahir_hpp, 2)
            );

            $detail[] = $__detail;

            $total_sawal += (float) $__detail['sawal'];
            $total_v_sawal += (float) $__detail['v_sawal'];
            $total_masuk_gudang_jadi_packing += (float) $__detail['masuk_gudang_jadi_packing'];
            $total_v_masuk_gudang_jadi_packing_hpp += (float) $__detail['v_masuk_gudang_jadi_packing_hpp'];
            $total_masuk_gudang_jadi_finishing += (float) $__detail['masuk_gudang_jadi_finishing'];
            $total_v_masuk_gudang_jadi_finishing_hpp += (float) $__detail['v_masuk_gudang_jadi_finishing_hpp'];
            $total_bbm_retur += (float) $__detail['bbm_retur'];
            $total_v_bbm_retur_hpp += (float) $__detail['v_bbm_retur_hpp'];
            $total_btb_distributor += (float) $__detail['btb_distributor'];
            $total_v_btb_distributor_hpp += (float) $__detail['v_btb_distributor_hpp'];
            $total_pb += (float) $__detail['pb'];
            $total_v_pb_hpp += (float) $__detail['v_pb_hpp'];
            $total_konversi_stock_in += (float) $__detail['konversi_stock_in'];
            $total_v_konversi_stock_in_hpp += (float) $__detail['v_konversi_stock_in_hpp'];
            $total_sj += (float) $__detail['sj'];
            $total_v_sj_hpp += (float) $__detail['v_sj_hpp'];
            $total_retur_gudang_jadi += (float) $__detail['retur_gudang_jadi'];
            $total_v_retur_gudang_jadi_hpp += (float) $__detail['v_retur_gudang_jadi_hpp'];
            $total_retur_pembelian += (float) $__detail['retur_pembelian'];
            $total_v_retur_pembelian_hpp += (float) $__detail['v_retur_pembelian_hpp'];
            $total_sjp += (float) $__detail['sjp'];
            $total_v_sjp_hpp += (float) $__detail['v_sjp_hpp'];
            $total_konversi_stock_out += (float) $__detail['konversi_stock_out'];
            $total_v_konversi_stock_out_hpp += (float) $__detail['v_konversi_stock_out_hpp'];
            $total_adjustment += (float) $__detail['adjustment'];
            $total_v_adjustment += (float) $__detail['v_adjustment'];
            $total_sahir += (float) $__detail['sahir'];
            $total_v_sahir += (float) $__detail['v_sahir'];
        }

        $extra_row = [];
        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Total Per Page',
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'masuk_gudang_jadi_packing' => formatRoundOrInt($total_masuk_gudang_jadi_packing, 2),
            'v_masuk_gudang_jadi_packing_hpp' => formatRoundOrInt($total_v_masuk_gudang_jadi_packing_hpp, 2),
            'masuk_gudang_jadi_finishing' => formatRoundOrInt($total_masuk_gudang_jadi_finishing, 2),
            'v_masuk_gudang_jadi_finishing_hpp' => formatRoundOrInt($total_v_masuk_gudang_jadi_finishing_hpp, 2),
            'bbm_retur' => formatRoundOrInt($total_bbm_retur, 2),
            'v_bbm_retur_hpp' => formatRoundOrInt($total_v_bbm_retur_hpp, 2),
            'btb_distributor' => formatRoundOrInt($total_btb_distributor, 2),
            'v_btb_distributor_hpp' => formatRoundOrInt($total_v_btb_distributor_hpp, 2),
            'pb' => formatRoundOrInt($total_pb, 2),
            'v_pb_hpp' => formatRoundOrInt($total_v_pb_hpp, 2),
            'konversi_stock_in' => formatRoundOrInt($total_konversi_stock_in, 2),
            'v_konversi_stock_in_hpp' => formatRoundOrInt($total_v_konversi_stock_in_hpp, 2),
            'sj' => formatRoundOrInt($total_sj, 2),
            'v_sj_hpp' => formatRoundOrInt($total_v_sj_hpp, 2),
            'retur_gudang_jadi' => formatRoundOrInt($total_retur_gudang_jadi, 2),
            'v_retur_gudang_jadi_hpp' => formatRoundOrInt($total_v_retur_gudang_jadi_hpp, 2),
            'retur_pembelian' => formatRoundOrInt($total_retur_pembelian, 2),
            'v_retur_pembelian_hpp' => formatRoundOrInt($total_v_retur_pembelian_hpp, 2),
            'sjp' => formatRoundOrInt($total_sjp, 2),
            'v_sjp_hpp' => formatRoundOrInt($total_v_sjp_hpp, 2),
            'konversi_stock_out' => formatRoundOrInt($total_konversi_stock_out, 2),
            'v_konversi_stock_out_hpp' => formatRoundOrInt($total_v_konversi_stock_out_hpp, 2),
            'adjustment' => formatRoundOrInt($total_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($total_v_adjustment, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            'id' => '#',
            'i_product_base' => 'Grand Total',
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'masuk_gudang_jadi_packing' => formatRoundOrInt($grand_masuk_gudang_jadi_packing, 2),
            'v_masuk_gudang_jadi_packing_hpp' => formatRoundOrInt($grand_v_masuk_gudang_jadi_packing_hpp, 2),
            'masuk_gudang_jadi_finishing' => formatRoundOrInt($grand_masuk_gudang_jadi_finishing, 2),
            'v_masuk_gudang_jadi_finishing_hpp' => formatRoundOrInt($grand_v_masuk_gudang_jadi_finishing_hpp, 2),
            'bbm_retur' => formatRoundOrInt($grand_bbm_retur, 2),
            'v_bbm_retur_hpp' => formatRoundOrInt($grand_v_bbm_retur_hpp, 2),
            'btb_distributor' => formatRoundOrInt($grand_btb_distributor, 2),
            'v_btb_distributor_hpp' => formatRoundOrInt($grand_v_btb_distributor_hpp, 2),
            'pb' => formatRoundOrInt($grand_pb, 2),
            'v_pb_hpp' => formatRoundOrInt($grand_v_pb_hpp, 2),
            'konversi_stock_in' => formatRoundOrInt($grand_konversi_stock_in, 2),
            'v_konversi_stock_in_hpp' => formatRoundOrInt($grand_v_konversi_stock_in_hpp, 2),
            'sj' => formatRoundOrInt($grand_sj, 2),
            'v_sj_hpp' => formatRoundOrInt($grand_v_sj_hpp, 2),
            'retur_gudang_jadi' => formatRoundOrInt($grand_retur_gudang_jadi, 2),
            'v_retur_gudang_jadi_hpp' => formatRoundOrInt($grand_v_retur_gudang_jadi_hpp, 2),
            'retur_pembelian' => formatRoundOrInt($grand_retur_pembelian, 2),
            'v_retur_pembelian_hpp' => formatRoundOrInt($grand_v_retur_pembelian_hpp, 2),
            'sjp' => formatRoundOrInt($grand_sjp, 2),
            'v_sjp_hpp' => formatRoundOrInt($grand_v_sjp_hpp, 2),
            'konversi_stock_out' => formatRoundOrInt($grand_konversi_stock_out, 2),
            'v_konversi_stock_out_hpp' => formatRoundOrInt($grand_v_konversi_stock_out_hpp, 2),
            'adjustment' => formatRoundOrInt($grand_adjustment, 2),
            'v_adjustment' => formatRoundOrInt($grand_v_adjustment, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        };

        return $detail;
    }

    private function data_view_mutasi_hpp_gudang_bahan_baku_pembantu($query_all, $query, $i_type_group, $date_from, $date_to)
    {
        /** grand total */
        $grand_sawal = 0;
        $grand_v_sawal = 0;
        $grand_pembelian = 0;
        $grand_v_pembelian_hpp = 0;
        $grand_masuk_makloon = 0;
        $grand_v_masuk_makloon_hpp = 0;
        $grand_masuk_proses_internal = 0;
        $grand_v_masuk_proses_internal_hpp = 0;
        $grand_masuk_material = 0;
        $grand_v_masuk_material_hpp = 0;
        $grand_bbm_retur = 0;
        $grand_v_bbm_retur_hpp = 0;
        $grand_penerimaan_grey = 0;
        $grand_v_penerimaan_grey_hpp = 0;
        $grand_retur_gudang = 0;
        $grand_v_retur_gudang_hpp = 0;
        $grand_masuk_konversi = 0;
        $grand_v_masuk_konversi_hpp = 0;
        $grand_masuk_cutting = 0;
        $grand_v_masuk_cutting_hpp = 0;
        $grand_retur_supplier = 0;
        $grand_v_retur_supplier_hpp = 0;
        $grand_keluar_makloon = 0;
        $grand_v_keluar_makloon_hpp = 0;
        $grand_keluar_internal_proses = 0;
        $grand_v_keluar_internal_proses_hpp = 0;
        $grand_stb_material = 0;
        $grand_v_stb_material_hpp = 0;
        $grand_stb_material_cutting = 0;
        $grand_v_stb_material_cutting_hpp = 0;
        $grand_sj = 0;
        $grand_v_sj_hpp = 0;
        $grand_keluar_konversi = 0;
        $grand_v_keluar_konversi_hpp = 0;
        $grand_stb_sparepart = 0;
        $grand_v_stb_sparepart_hpp = 0;
        $grand_adjustment = 0;
        $grand_v_adjustment_hpp = 0;
        $grand_sahir = 0;
        $grand_v_sahir = 0;
        /** grand total */

        foreach ($query_all->result() as $key) {

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);
            $v_pembelian_hpp = $this->get_v_hpp($key->n_discount, $key->pembelian, $key->v_price);
            $v_masuk_makloon_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_makloon, $key->v_price);
            $v_masuk_proses_internal_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_proses_internal, $key->v_price);
            $v_masuk_material_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_material, $key->v_price);
            $v_bbm_retur_hpp = $this->get_v_hpp($key->n_discount, $key->bbm_retur, $key->v_price);
            $v_penerimaan_grey_hpp = $this->get_v_hpp($key->n_discount, $key->penerimaan_grey, $key->v_price);
            $v_retur_gudang_hpp = $this->get_v_hpp($key->n_discount, $key->retur_gudang, $key->v_price);
            $v_masuk_konversi_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_konversi, $key->v_price);
            $v_masuk_cutting_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_cutting, $key->v_price);
            $v_retur_supplier_hpp = $this->get_v_hpp($key->n_discount, $key->retur_supplier, $key->v_price);
            $v_keluar_makloon_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_makloon, $key->v_price);
            $v_keluar_internal_proses_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_internal_proses, $key->v_price);
            $v_stb_material_hpp = $this->get_v_hpp($key->n_discount, $key->stb_material, $key->v_price);
            $v_stb_material_cutting_hpp = $this->get_v_hpp($key->n_discount, $key->stb_material_cutting, $key->v_price);
            $v_sj_hpp = $this->get_v_hpp($key->n_discount, $key->sj, $key->v_price);
            $v_keluar_konversi_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_konversi, $key->v_price);
            $v_stb_sparepart_hpp = $this->get_v_hpp($key->n_discount, $key->stb_sparepart, $key->v_price);
            $v_adjustment_hpp = $this->get_v_hpp($key->n_discount, $key->adjustment, $key->v_price);
            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $grand_sawal += (float) ($key->sawal);
            $grand_v_sawal += (float) ($v_sawal_hpp);
            $grand_pembelian += (float) ($key->pembelian);
            $grand_v_pembelian_hpp += (float) ($v_pembelian_hpp);
            $grand_masuk_makloon += (float) ($key->masuk_makloon);
            $grand_v_masuk_makloon_hpp += (float) ($v_masuk_makloon_hpp);
            $grand_masuk_proses_internal += (float) ($key->masuk_proses_internal);
            $grand_v_masuk_proses_internal_hpp += (float) ($v_masuk_proses_internal_hpp);
            $grand_masuk_material += (float) ($key->masuk_material);
            $grand_v_masuk_material_hpp += (float) ($v_masuk_material_hpp);
            $grand_bbm_retur += (float) ($key->bbm_retur);
            $grand_v_bbm_retur_hpp += (float) ($v_bbm_retur_hpp);
            $grand_penerimaan_grey += (float) ($key->penerimaan_grey);
            $grand_v_penerimaan_grey_hpp += (float) ($v_penerimaan_grey_hpp);
            $grand_retur_gudang += (float) ($key->retur_gudang);
            $grand_v_retur_gudang_hpp += (float) ($v_retur_gudang_hpp);
            $grand_masuk_konversi += (float) ($key->masuk_konversi);
            $grand_v_masuk_konversi_hpp += (float) ($v_masuk_konversi_hpp);
            $grand_masuk_cutting += (float) ($key->masuk_cutting);
            $grand_v_masuk_cutting_hpp += (float) ($v_masuk_cutting_hpp);
            $grand_retur_supplier += (float) ($key->retur_supplier);
            $grand_v_retur_supplier_hpp += (float) ($v_retur_supplier_hpp);
            $grand_keluar_makloon += (float) ($key->keluar_makloon);
            $grand_v_keluar_makloon_hpp += (float) ($v_keluar_makloon_hpp);
            $grand_keluar_internal_proses += (float) ($key->keluar_internal_proses);
            $grand_v_keluar_internal_proses_hpp += (float) ($v_keluar_internal_proses_hpp);
            $grand_stb_material += (float) ($key->stb_material);
            $grand_v_stb_material_hpp += (float) ($v_stb_material_hpp);
            $grand_stb_material_cutting += (float) ($key->stb_material_cutting);
            $grand_v_stb_material_cutting_hpp += (float) ($v_stb_material_cutting_hpp);
            $grand_sj += (float) ($key->sj);
            $grand_v_sj_hpp += (float) ($v_sj_hpp);
            $grand_keluar_konversi += (float) ($key->keluar_konversi);
            $grand_v_keluar_konversi_hpp += (float) ($v_keluar_konversi_hpp);
            $grand_stb_sparepart += (float) ($key->stb_sparepart);
            $grand_v_stb_sparepart_hpp += (float) ($v_stb_sparepart_hpp);
            $grand_adjustment += (float) ($key->adjustment);
            $grand_v_adjustment_hpp += (float) ($v_adjustment_hpp);
            $grand_sahir += (float) ($key->sahir);
            $grand_v_sahir += (float) ($v_sahir_hpp);
        }

        /** Total Per Page */
        $total_sawal = 0;
        $total_v_sawal = 0;
        $total_pembelian = 0;
        $total_v_pembelian_hpp = 0;
        $total_masuk_makloon = 0;
        $total_v_masuk_makloon_hpp = 0;
        $total_masuk_proses_internal = 0;
        $total_v_masuk_proses_internal_hpp = 0;
        $total_masuk_material = 0;
        $total_v_masuk_material_hpp = 0;
        $total_bbm_retur = 0;
        $total_v_bbm_retur_hpp = 0;
        $total_penerimaan_grey = 0;
        $total_v_penerimaan_grey_hpp = 0;
        $total_retur_gudang = 0;
        $total_v_retur_gudang_hpp = 0;
        $total_masuk_konversi = 0;
        $total_v_masuk_konversi_hpp = 0;
        $total_masuk_cutting = 0;
        $total_v_masuk_cutting_hpp = 0;
        $total_retur_supplier = 0;
        $total_v_retur_supplier_hpp = 0;
        $total_keluar_makloon = 0;
        $total_v_keluar_makloon_hpp = 0;
        $total_keluar_internal_proses = 0;
        $total_v_keluar_internal_proses_hpp = 0;
        $total_stb_material = 0;
        $total_v_stb_material_hpp = 0;
        $total_stb_material_cutting = 0;
        $total_v_stb_material_cutting_hpp = 0;
        $total_sj = 0;
        $total_v_sj_hpp = 0;
        $total_keluar_konversi = 0;
        $total_v_keluar_konversi_hpp = 0;
        $total_stb_sparepart = 0;
        $total_v_stb_sparepart_hpp = 0;
        $total_adjustment = 0;
        $total_v_adjustment_hpp = 0;
        $total_sahir = 0;
        $total_v_sahir = 0;
        /** Total Per Page */

        $detail = [];
        $no = 0;
        foreach ($query->result() as $key) {
            $no++;

            $params = [
                'id_material' => $key->id_material,
                'i_material' => $key->i_material,
                'd_from' => date('Y-m-d', strtotime($date_from)),
                'd_to' => date('Y-m-t', strtotime($date_to)),
                'i_type' => $i_type_group,
                'v_price' => $key->v_price,
                'n_discount' => $key->n_discount
            ];
            $params = json_encode($params);

            $html = <<<HTML
                <span>$key->i_material <a href='javascript:void(0)' class='p-1 no-underline' onclick='show_detail($params); return false;' title='Detail'><i class='ti-search ms-1'></i></a></span>
            HTML;

            $v_sawal_hpp = $this->get_v_hpp($key->n_discount, $key->sawal, $key->v_price);

            $v_pembelian_hpp = $this->get_v_hpp($key->n_discount, $key->pembelian, $key->v_price);
            $v_masuk_makloon_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_makloon, $key->v_price);
            $v_masuk_proses_internal_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_proses_internal, $key->v_price);
            $v_masuk_material_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_material, $key->v_price);
            $v_bbm_retur_hpp = $this->get_v_hpp($key->n_discount, $key->bbm_retur, $key->v_price);
            $v_penerimaan_grey_hpp = $this->get_v_hpp($key->n_discount, $key->penerimaan_grey, $key->v_price);
            $v_retur_gudang_hpp = $this->get_v_hpp($key->n_discount, $key->retur_gudang, $key->v_price);
            $v_masuk_konversi_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_konversi, $key->v_price);
            $v_masuk_cutting_hpp = $this->get_v_hpp($key->n_discount, $key->masuk_cutting, $key->v_price);
            $v_retur_supplier_hpp = $this->get_v_hpp($key->n_discount, $key->retur_supplier, $key->v_price);
            $v_keluar_makloon_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_makloon, $key->v_price);
            $v_keluar_internal_proses_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_internal_proses, $key->v_price);
            $v_stb_material_hpp = $this->get_v_hpp($key->n_discount, $key->stb_material, $key->v_price);
            $v_stb_material_cutting_hpp = $this->get_v_hpp($key->n_discount, $key->stb_material_cutting, $key->v_price);
            $v_sj_hpp = $this->get_v_hpp($key->n_discount, $key->sj, $key->v_price);
            $v_keluar_konversi_hpp = $this->get_v_hpp($key->n_discount, $key->keluar_konversi, $key->v_price);
            $v_stb_sparepart_hpp = $this->get_v_hpp($key->n_discount, $key->stb_sparepart, $key->v_price);
            $v_adjustment_hpp = $this->get_v_hpp($key->n_discount, $key->adjustment, $key->v_price);

            $v_sahir_hpp = $this->get_v_hpp($key->n_discount, $key->sahir, $key->v_price);

            $__detail = array(
                'id' => $no,
                'id_material' => $key->id_material,
                'i_material' => $html,
                'e_material_name' => $key->e_material_name,
                'e_satuan_name' => $key->e_satuan_name,
                'v_price' => formatRoundOrInt($key->v_price, 2),
                'n_discount' => $key->n_discount,
                'sawal' => formatRoundOrInt($key->sawal, 2),
                'v_sawal' => formatRoundOrInt($v_sawal_hpp, 2),
                'pembelian' => formatRoundOrInt($key->pembelian, 2),
                'v_pembelian_hpp' => formatRoundOrInt($v_pembelian_hpp, 2),
                'masuk_makloon' => formatRoundOrInt($key->masuk_makloon, 2),
                'v_masuk_makloon_hpp' => formatRoundOrInt($v_masuk_makloon_hpp, 2),
                'masuk_proses_internal' => formatRoundOrInt($key->masuk_proses_internal, 2),
                'v_masuk_proses_internal_hpp' => formatRoundOrInt($v_masuk_proses_internal_hpp, 2),
                'masuk_material' => formatRoundOrInt($key->masuk_material, 2),
                'v_masuk_material_hpp' => formatRoundOrInt($v_masuk_material_hpp, 2),
                'bbm_retur' => formatRoundOrInt($key->bbm_retur, 2),
                'v_bbm_retur_hpp' => formatRoundOrInt($v_bbm_retur_hpp, 2),
                'penerimaan_grey' => formatRoundOrInt($key->penerimaan_grey, 2),
                'v_penerimaan_grey_hpp' => formatRoundOrInt($v_penerimaan_grey_hpp, 2),
                'retur_gudang' => formatRoundOrInt($key->retur_gudang, 2),
                'v_retur_gudang_hpp' => formatRoundOrInt($v_retur_gudang_hpp, 2),
                'masuk_konversi' => formatRoundOrInt($key->masuk_konversi, 2),
                'v_masuk_konversi_hpp' => formatRoundOrInt($v_masuk_konversi_hpp, 2),
                'masuk_cutting' => formatRoundOrInt($key->masuk_cutting, 2),
                'v_masuk_cutting_hpp' => formatRoundOrInt($v_masuk_cutting_hpp, 2),
                'retur_supplier' => formatRoundOrInt($key->retur_supplier, 2),
                'v_retur_supplier_hpp' => formatRoundOrInt($v_retur_supplier_hpp, 2),
                'keluar_makloon' => formatRoundOrInt($key->keluar_makloon, 2),
                'v_keluar_makloon_hpp' => formatRoundOrInt($v_keluar_makloon_hpp, 2),
                'keluar_internal_proses' => formatRoundOrInt($key->keluar_internal_proses, 2),
                'v_keluar_internal_proses_hpp' => formatRoundOrInt($v_keluar_internal_proses_hpp, 2),
                'stb_material' => formatRoundOrInt($key->stb_material, 2),
                'v_stb_material_hpp' => formatRoundOrInt($v_stb_material_hpp, 2),
                'stb_material_cutting' => formatRoundOrInt($key->stb_material_cutting, 2),
                'v_stb_material_cutting_hpp' => formatRoundOrInt($v_stb_material_cutting_hpp, 2),
                'sj' => formatRoundOrInt($key->sj, 2),
                'v_sj_hpp' => formatRoundOrInt($v_sj_hpp, 2),
                'keluar_konversi' => formatRoundOrInt($key->keluar_konversi, 2),
                'v_keluar_konversi_hpp' => formatRoundOrInt($v_keluar_konversi_hpp, 2),
                'stb_sparepart' => formatRoundOrInt($key->stb_sparepart, 2),
                'v_stb_sparepart_hpp' => formatRoundOrInt($v_stb_sparepart_hpp, 2),
                'adjustment' => formatRoundOrInt($key->adjustment, 2),
                'v_adjustment_hpp' => formatRoundOrInt($v_adjustment_hpp, 2),
                'sahir' => formatRoundOrInt($key->sahir, 2),
                'v_sahir' => formatRoundOrInt($v_sahir_hpp, 2)
            );

            $detail[] = $__detail;

            $total_sawal += (float) $__detail['sawal'];
            $total_v_sawal += (float) $__detail['v_sawal'];
            $total_pembelian += (float) $__detail['pembelian'];
            $total_v_pembelian_hpp += (float) $__detail['v_pembelian_hpp'];
            $total_masuk_makloon += (float) $__detail['masuk_makloon'];
            $total_v_masuk_makloon_hpp += (float) $__detail['v_masuk_makloon_hpp'];
            $total_masuk_proses_internal += (float) $__detail['masuk_proses_internal'];
            $total_v_masuk_proses_internal_hpp += (float) $__detail['v_masuk_proses_internal_hpp'];
            $total_masuk_material += (float) $__detail['masuk_material'];
            $total_v_masuk_material_hpp += (float) $__detail['v_masuk_material_hpp'];
            $total_bbm_retur += (float) $__detail['bbm_retur'];
            $total_v_bbm_retur_hpp += (float) $__detail['v_bbm_retur_hpp'];
            $total_penerimaan_grey += (float) $__detail['penerimaan_grey'];
            $total_v_penerimaan_grey_hpp += (float) $__detail['v_penerimaan_grey_hpp'];
            $total_retur_gudang += (float) $__detail['retur_gudang'];
            $total_v_retur_gudang_hpp += (float) $__detail['v_retur_gudang_hpp'];
            $total_masuk_konversi += (float) $__detail['masuk_konversi'];
            $total_v_masuk_konversi_hpp += (float) $__detail['v_masuk_konversi_hpp'];
            $total_masuk_cutting += (float) $__detail['masuk_cutting'];
            $total_v_masuk_cutting_hpp += (float) $__detail['v_masuk_cutting_hpp'];
            $total_retur_supplier += (float) $__detail['retur_supplier'];
            $total_v_retur_supplier_hpp += (float) $__detail['v_retur_supplier_hpp'];
            $total_keluar_makloon += (float) $__detail['keluar_makloon'];
            $total_v_keluar_makloon_hpp += (float) $__detail['v_keluar_makloon_hpp'];
            $total_keluar_internal_proses += (float) $__detail['keluar_internal_proses'];
            $total_v_keluar_internal_proses_hpp += (float) $__detail['v_keluar_internal_proses_hpp'];
            $total_stb_material += (float) $__detail['stb_material'];
            $total_v_stb_material_hpp += (float) $__detail['v_stb_material_hpp'];
            $total_stb_material_cutting += (float) $__detail['stb_material_cutting'];
            $total_v_stb_material_cutting_hpp += (float) $__detail['v_stb_material_cutting_hpp'];
            $total_sj += (float) $__detail['sj'];
            $total_v_sj_hpp += (float) $__detail['v_sj_hpp'];
            $total_keluar_konversi += (float) $__detail['keluar_konversi'];
            $total_v_keluar_konversi_hpp += (float) $__detail['v_keluar_konversi_hpp'];
            $total_stb_sparepart += (float) $__detail['stb_sparepart'];
            $total_v_stb_sparepart_hpp += (float) $__detail['v_stb_sparepart_hpp'];
            $total_adjustment += (float) $__detail['adjustment'];
            $total_v_adjustment_hpp += (float) $__detail['v_adjustment_hpp'];
            $total_sahir += (float) $__detail['sahir'];
            $total_v_sahir += (float) $__detail['v_sahir'];
        }

        $extra_row = [];
        $extra_row[] = [
            'id' => '#',
            'i_material' => 'Total Per Page',
            'sawal' => formatRoundOrInt($total_sawal, 2),
            'v_sawal' => formatRoundOrInt($total_v_sawal, 2),
            'pembelian' => formatRoundOrInt($total_pembelian, 2),
            'v_pembelian_hpp' => formatRoundOrInt($total_v_pembelian_hpp, 2),
            'masuk_makloon' => formatRoundOrInt($total_masuk_makloon, 2),
            'v_masuk_makloon_hpp' => formatRoundOrInt($total_v_masuk_makloon_hpp, 2),
            'masuk_proses_internal' => formatRoundOrInt($total_masuk_proses_internal, 2),
            'v_masuk_proses_internal_hpp' => formatRoundOrInt($total_v_masuk_proses_internal_hpp, 2),
            'masuk_material' => formatRoundOrInt($total_masuk_material, 2),
            'v_masuk_material_hpp' => formatRoundOrInt($total_v_masuk_material_hpp, 2),
            'bbm_retur' => formatRoundOrInt($total_bbm_retur, 2),
            'v_bbm_retur_hpp' => formatRoundOrInt($total_v_bbm_retur_hpp, 2),
            'penerimaan_grey' => formatRoundOrInt($total_penerimaan_grey, 2),
            'v_penerimaan_grey_hpp' => formatRoundOrInt($total_v_penerimaan_grey_hpp, 2),
            'retur_gudang' => formatRoundOrInt($total_retur_gudang, 2),
            'v_retur_gudang_hpp' => formatRoundOrInt($total_v_retur_gudang_hpp, 2),
            'masuk_konversi' => formatRoundOrInt($total_masuk_konversi, 2),
            'v_masuk_konversi_hpp' => formatRoundOrInt($total_v_masuk_konversi_hpp, 2),
            'masuk_cutting' => formatRoundOrInt($total_masuk_cutting, 2),
            'v_masuk_cutting_hpp' => formatRoundOrInt($total_v_masuk_cutting_hpp, 2),
            'retur_supplier' => formatRoundOrInt($total_retur_supplier, 2),
            'v_retur_supplier_hpp' => formatRoundOrInt($total_v_retur_supplier_hpp, 2),
            'keluar_makloon' => formatRoundOrInt($total_keluar_makloon, 2),
            'v_keluar_makloon_hpp' => formatRoundOrInt($total_v_keluar_makloon_hpp, 2),
            'keluar_internal_proses' => formatRoundOrInt($total_keluar_internal_proses, 2),
            'v_keluar_internal_proses_hpp' => formatRoundOrInt($total_v_keluar_internal_proses_hpp, 2),
            'stb_material' => formatRoundOrInt($total_stb_material, 2),
            'v_stb_material_hpp' => formatRoundOrInt($total_v_stb_material_hpp, 2),
            'stb_material_cutting' => formatRoundOrInt($total_stb_material_cutting, 2),
            'v_stb_material_cutting_hpp' => formatRoundOrInt($total_v_stb_material_cutting_hpp, 2),
            'sj' => formatRoundOrInt($total_sj, 2),
            'v_sj_hpp' => formatRoundOrInt($total_v_sj_hpp, 2),
            'keluar_konversi' => formatRoundOrInt($total_keluar_konversi, 2),
            'v_keluar_konversi_hpp' => formatRoundOrInt($total_v_keluar_konversi_hpp, 2),
            'stb_sparepart' => formatRoundOrInt($total_stb_sparepart, 2),
            'v_stb_sparepart_hpp' => formatRoundOrInt($total_v_stb_sparepart_hpp, 2),
            'adjustment' => formatRoundOrInt($total_adjustment, 2),
            'v_adjustment_hpp' => formatRoundOrInt($total_v_adjustment_hpp, 2),
            'sahir' => formatRoundOrInt($total_sahir, 2),
            'v_sahir' => formatRoundOrInt($total_v_sahir, 2),
        ];

        $extra_row[] = [
            'id' => '#',
            'i_material' => 'Grand Total',
            'sawal' => formatRoundOrInt($grand_sawal, 2),
            'v_sawal' => formatRoundOrInt($grand_v_sawal, 2),
            'pembelian' => formatRoundOrInt($grand_pembelian, 2),
            'v_pembelian_hpp' => formatRoundOrInt($grand_v_pembelian_hpp, 2),
            'masuk_makloon' => formatRoundOrInt($grand_masuk_makloon, 2),
            'v_masuk_makloon_hpp' => formatRoundOrInt($grand_v_masuk_makloon_hpp, 2),
            'masuk_proses_internal' => formatRoundOrInt($grand_masuk_proses_internal, 2),
            'v_masuk_proses_internal_hpp' => formatRoundOrInt($grand_v_masuk_proses_internal_hpp, 2),
            'masuk_material' => formatRoundOrInt($grand_masuk_material, 2),
            'v_masuk_material_hpp' => formatRoundOrInt($grand_v_masuk_material_hpp, 2),
            'bbm_retur' => formatRoundOrInt($grand_bbm_retur, 2),
            'v_bbm_retur_hpp' => formatRoundOrInt($grand_v_bbm_retur_hpp, 2),
            'penerimaan_grey' => formatRoundOrInt($grand_penerimaan_grey, 2),
            'v_penerimaan_grey_hpp' => formatRoundOrInt($grand_v_penerimaan_grey_hpp, 2),
            'retur_gudang' => formatRoundOrInt($grand_retur_gudang, 2),
            'v_retur_gudang_hpp' => formatRoundOrInt($grand_v_retur_gudang_hpp, 2),
            'masuk_konversi' => formatRoundOrInt($grand_masuk_konversi, 2),
            'v_masuk_konversi_hpp' => formatRoundOrInt($grand_v_masuk_konversi_hpp, 2),
            'masuk_cutting' => formatRoundOrInt($grand_masuk_cutting, 2),
            'v_masuk_cutting_hpp' => formatRoundOrInt($grand_v_masuk_cutting_hpp, 2),
            'retur_supplier' => formatRoundOrInt($grand_retur_supplier, 2),
            'v_retur_supplier_hpp' => formatRoundOrInt($grand_v_retur_supplier_hpp, 2),
            'keluar_makloon' => formatRoundOrInt($grand_keluar_makloon, 2),
            'v_keluar_makloon_hpp' => formatRoundOrInt($grand_v_keluar_makloon_hpp, 2),
            'keluar_internal_proses' => formatRoundOrInt($grand_keluar_internal_proses, 2),
            'v_keluar_internal_proses_hpp' => formatRoundOrInt($grand_v_keluar_internal_proses_hpp, 2),
            'stb_material' => formatRoundOrInt($grand_stb_material, 2),
            'v_stb_material_hpp' => formatRoundOrInt($grand_v_stb_material_hpp, 2),
            'stb_material_cutting' => formatRoundOrInt($grand_stb_material_cutting, 2),
            'v_stb_material_cutting_hpp' => formatRoundOrInt($grand_v_stb_material_cutting_hpp, 2),
            'sj' => formatRoundOrInt($grand_sj, 2),
            'v_sj_hpp' => formatRoundOrInt($grand_v_sj_hpp, 2),
            'keluar_konversi' => formatRoundOrInt($grand_keluar_konversi, 2),
            'v_keluar_konversi_hpp' => formatRoundOrInt($grand_v_keluar_konversi_hpp, 2),
            'stb_sparepart' => formatRoundOrInt($grand_stb_sparepart, 2),
            'v_stb_sparepart_hpp' => formatRoundOrInt($grand_v_stb_sparepart_hpp, 2),
            'adjustment' => formatRoundOrInt($grand_adjustment, 2),
            'v_adjustment_hpp' => formatRoundOrInt($grand_v_adjustment_hpp, 2),
            'sahir' => formatRoundOrInt($grand_sahir, 2),
            'v_sahir' => formatRoundOrInt($grand_v_sahir, 2),
        ];

        foreach ($extra_row as $row) {
            array_unshift($detail, $row);
        }

        return $detail;
    }

    public function kartu_stock()
    {
        $id_material = $this->input->post('id_material');
        $id_product = $this->input->post('id_product');
        $d_from = $this->input->post('d_from');
        $d_to = $this->input->post('d_to');
        $i_type = $this->input->post('i_type');
        $v_price = $this->input->post('v_price');
        $n_discount = $this->input->post('n_discount');
        $is_download = $this->input->post('is_download');

        $text_bagian = $this->mmaster->get_text_type_group_name($i_type);
        $title = 'Kartu Stock - ' . ucwords($text_bagian);

        $query = null;
        switch (true) {
            case $i_type == $this->I_TYPE_CUTTING:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_material, $v_price, $n_discount);
                break;

            case $i_type == $this->I_TYPE_PENGESETAN:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_material, $v_price);
                break;

            case $i_type == $this->I_TYPE_PENGADAAN:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_product, $v_price);
                break;

            case $i_type == $this->I_TYPE_UNIT_JAHIT:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_product, $v_price);
                break;

            case $i_type == $this->I_TYPE_FINISHING:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_product, $v_price);
                break;

            case $i_type == $this->I_TYPE_UNIT_PACKING:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_product, $v_price);
                break;

            case $i_type == $this->I_TYPE_GUDANG_JADI:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_product, $v_price);
                break;

            case $i_type == $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU:
                $query = $this->mmaster->get_kartu_stock($i_type, $d_from, $d_to, $id_material, $v_price);
                break;

            default:
                break;
        }

        $product = null;
        $detail = [];
        if ($query != null) {
            $detail = $query->result();
            $product = @$detail[0];
        }

        $data = [
            'title' => $title,
            'd_from' => $d_from,
            'd_to' => $d_to,
            'product' => $product,
            'detail' => $detail
        ];

        if ((int) @$is_download == 1) {
            $new_params = $data;
            $new_params['i_type'] = $i_type;
            return $this->export_kartu_stock($new_params);
        }

        echo json_encode($data);
    }

    public function hitung_hpp()
    {
        $response = [
            'status' => false,
            'message' => 'Unknown error',
            'data' => []
        ];

        $i_type_group = $this->input->post('i_type_group');
        // $periode = $this->input->post('periode');
        $d_from = $this->input->post('d_from');
        $d_from = formatYmd($d_from);
        $d_to = $this->input->post('d_to');
        $d_to = formatYmd($d_to);

        if ($i_type_group == null || $d_from == null || $d_to == null) {
            $response['message'] = 'Parameter error';
            echo json_encode($response);
            return;
        }

        $response['status'] = true;
        $response['message'] = 'Tidak ada data!';

        // $periode = str_replace("-", "", $periode);
        $hitung_hpp = $this->mmaster->hitung_hpp($i_type_group, null, $d_from, $d_to);
        if ($hitung_hpp) {
            $response['message'] = 'Success';
        }

        echo json_encode($response);
    }

    public function export_kartu_stock($params)
    {
        ini_set('memory_limit', -1);
        set_time_limit(300);

        $title = @$params['title'];
        $d_from = @$params['d_from'];
        $d_to = @$params['d_to'];
        $product = @$params['product'];
        $detail = @$params['detail'];
        $i_type = @$params['i_type'];

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'size'   => 26
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => false,
                    'italic' => false,
                    'size'   => 11
                ],
                'borders' => [
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['rgb' => warna_rgb()],
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        // $abjad  = range('A', 'Z');
        $abjad = [];
        foreach (excelColumnRange('A', 'ZZ') as $row) {
            $abjad[] = $row;
        }
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $empat = 4;
        $lima = 5;

        $param_excel = [
            'abjad' => $abjad,
            'satu' => $satu,
            'dua' => $dua,
            'tiga' => $tiga,
            'empat' => $empat,
            'lima' => $lima,
            'sharedStyle1' => $sharedStyle1,
            'sharedStyle2' => $sharedStyle2,
            'sharedStyle3' => $sharedStyle3
        ];

        switch (true) {
            case $i_type == $this->I_TYPE_CUTTING: {
                    $nama_file = $this->export_kartu_stock_hpp_cutting($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            case $i_type == $this->I_TYPE_PENGESETAN: {
                    $nama_file = $this->export_kartu_stock_hpp_pengesetan($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            case $i_type == $this->I_TYPE_PENGADAAN: {
                    $nama_file = $this->export_kartu_stock_hpp_pengadaan($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            case $i_type == $this->I_TYPE_UNIT_JAHIT: {
                    $nama_file = $this->export_kartu_stock_hpp_unit_jahit($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            case $i_type == $this->I_TYPE_FINISHING: {
                    $nama_file = $this->export_kartu_stock_hpp_finishing($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            case $i_type == $this->I_TYPE_UNIT_PACKING: {
                    $nama_file = $this->export_kartu_stock_hpp_unit_packing($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            case $i_type == $this->I_TYPE_GUDANG_JADI: {
                    $nama_file = $this->export_kartu_stock_hpp_gudang_jadi($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            case $i_type == $this->I_TYPE_GUDANG_BAHAN_BAKU_PEMBANTU: {
                    $nama_file = $this->export_kartu_stock_hpp_gudang_bahan_baku_pembantu($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail);
                    break;
                }

            default:
                break;
        }

        $writer = new Xls($spreadsheet);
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

    private function export_kartu_stock_hpp_cutting($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->i_material;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP CUTTING - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Cutting_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    private function export_kartu_stock_hpp_pengesetan($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->bagian;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP PENGESETAN - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Pengesetan_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    private function export_kartu_stock_hpp_pengadaan($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->i_product_base;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP PENGADAAN - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Pengadaan_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    private function export_kartu_stock_hpp_unit_jahit($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->i_product_base;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP UNIT JAHIT - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Unit_Jahit_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    private function export_kartu_stock_hpp_finishing($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->i_product_base;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP FINISHING - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Finishing_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    private function export_kartu_stock_hpp_unit_packing($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->i_product_base;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP PACKING - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Packing_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    private function export_kartu_stock_hpp_gudang_jadi($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->i_product_base;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP GUDANG JADI - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Gudang_jadi_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }

    private function export_kartu_stock_hpp_gudang_bahan_baku_pembantu($spreadsheet, $param_excel, $d_from, $d_to, $product, $detail)
    {
        ini_set('max_execution_time', 300);

        /** param excel */
        $abjad = $param_excel['abjad'];
        $satu = $param_excel['satu'];
        $dua = $param_excel['dua'];
        $tiga = $param_excel['tiga'];
        $empat = $param_excel['empat'];
        $lima = $param_excel['lima'];
        $sharedStyle1 = $param_excel['sharedStyle1'];
        $sharedStyle2 = $param_excel['sharedStyle2'];
        $sharedStyle3 = $param_excel['sharedStyle3'];

        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $product_name = $product->i_material;
        $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
            ->setCellValue("A2", "KARTU STOK MUTASI HPP GUDANG BAHAN BAKU PEMBANTU - KODE : $product_name")
            ->setCellValue("A3", "Periode : $d_from s/d $d_to");
        $spreadsheet->getActiveSheet()->setTitle('sheet1');

        $header = [
            "Tanggal",
            "Nomor Dokumen",
            "Keterangan",
            "Harga",
            "Diskon (%)",
            "Qty In",
            "Qty Out",
            "Saldo (Rp)",
        ];

        $h = 5;
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
        }
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
        $j = 6;
        $x = 6;
        $no = 0;

        /** variable untuk rekap */
        $n_qty_akhir = 0;
        $v_saldo_akhir = 0;

        foreach ($detail as $row) {
            $row = (object) $row;
            $no++;

            $v_bruto = $row->v_price * $row->n_qty;
            $v_discount = 0;
            if ($row->n_discount > 0) {
                $v_discount = $v_bruto * $row->n_discount / 100;
            }

            $v_hpp = $v_bruto - $v_discount;

            $qty_in = 0;
            $qty_out = 0;
            $v_saldo_in = 0;
            $v_saldo_out = 0;
            if (strtolower($row->e_label) == 'saldo masuk' || strtolower($row->e_transaksi_name) == 'saldo awal') {
                $qty_in = $row->n_qty;
                $v_saldo_in = $v_hpp;
            }

            if (strtolower($row->e_label) == 'saldo keluar') {
                $qty_out = $row->n_qty;
                $v_saldo_out = $v_hpp;
            }

            $isi = [
                date('Y-m-d H:i:s', strtotime($row->d_entry)),
                $row->i_document,
                $row->e_transaksi_name,
                $row->v_price,
                $row->n_discount,
                $qty_in,
                $qty_out,
                $v_hpp
            ];

            for ($i = 0; $i < count($isi); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            }
            $j++;

            $n_qty_akhir += ($qty_in - $qty_out);
            $v_saldo_akhir += ($v_saldo_in - $v_saldo_out);
        }

        /** saldo akhir */
        $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[4] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, 'Saldo Akhir');
        $spreadsheet->getActiveSheet()->mergeCells($abjad[5] . $j . ":" . $abjad[6] . $j);
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[5] . $j, $n_qty_akhir); // qty in - qty out
        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[7] . $j, $v_saldo_akhir); // saldo
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);


        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);

        $nama_file = "Mutasi_HPP_Kartu_Stok_Gudang_Bahan_Baku_Pembantu_" . $product_name . '_' . $d_from . "_" . $d_to . ".xlsx";
        return $nama_file;
    }
}
/* End of file Cform.php */