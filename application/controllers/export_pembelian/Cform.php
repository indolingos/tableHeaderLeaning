<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21201';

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
    }


    public function index()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Export All " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'supplier'      => $this->db->order_by('e_supplier_name', 'ASC')->get_where("tr_supplier", ['f_status' => 't', 'id_company' => $this->id_company]),
            'all_role' => $this->mmaster->get_all_role()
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
        $i_supplier = $this->input->post('i_supplier');
        $laporan = $this->input->post('laporan');
        $check = $this->input->post('check');
        $i_status = decrypt_url($this->input->post('check'));
        $nama_file = "";
        $ada_data = true;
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
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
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
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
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
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    // 'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        $abjad = [];
        foreach (excelColumnRange('A', 'ZZ') as $row) {
            $abjad[] = $row;
        }
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $empat = 4;
        $lima = 5;
        if ($laporan == 'exp_pembelian') {
            /** Start Sheet Credit */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN")
                ->setCellValue("A3", "Jenis Pembelian : Credit")
                ->setCellValue("A4", "Kategori Pembelian : Pembelian Bahan Baku/Pembantu")
                ->setCellValue("A5", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Pembelian Credit');
            $h = 7;
            $header = ['#', 'KODE SUPPLIER', 'SUPPLIER', 'NO SJ', 'TGL SJ', 'NO FAKTUR', 'TGL FAKTUR', 'KODE BARANG', 'LIST BARANG', 'KATEGORI', 'SUB KATEGORI', 'COA', 'HARGA EXCLUDE (RP)', 'QTY', 'SATUAN', 'HARGA EXCLUDE KONVERSI (RP)', 'QTY KONVERSI', 'SATUAN KONVERSI', 'TOTAL', 'DISKON', 'DPP', 'PPN', 'SUBTOTAL HUTANG DAGANG', 'BAHAN BAKU', 'BAHAN PEMBANTU', 'BARANG WIP', 'BARANG JADI', 'BIAYA LAINNYA', 'STATUS PKP'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $empat . ":" . $abjad[count($header) - 1] . $empat);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $lima . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 8;
            $x = 8;
            $xx = 0;
            $no = 0;
            $sj = "";

            $credit = $this->mmaster->get_laporan_pembelian_credit($date_from, $date_to, $check, $i_supplier, $i_status);
            if ($credit->num_rows() > 0) {
                foreach ($credit->result() as $row) {
                    $bahanbaku = 0;
                    if ($row->i_coa == '510-10100') {
                        $bahanbaku = $row->dpp + $row->ppn;
                    }
                    $bahanpembantu = 0;
                    if ($row->i_coa == '510-10200') {
                        $bahanpembantu = $row->dpp + $row->ppn;
                    }
                    $wip = 0;
                    if ($row->i_coa == '510-10400') {
                        $wip = $row->dpp + $row->ppn;
                    }
                    $bj = 0;
                    if ($row->i_coa == '510-10300') {
                        $bj = $row->dpp + $row->ppn;
                    }
                    $no++;
                    $isi = [
                        $no,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_sj_supplier,
                        Date::PHPToExcel($row->d_sj_supplier),
                        $row->i_faktur_supplier,
                        Date::PHPToExcel($row->d_faktur_supplier),
                        $row->i_material,
                        $row->e_material_name,
                        $row->e_nama_kelompok,
                        $row->e_type_name,
                        $row->i_coa,
                        $row->v_price,
                        $row->n_quantity,
                        $row->e_satuan_name,
                        $row->v_price_konversi,
                        $row->n_quantity_konversi,
                        $row->e_satuan_name_konversi,
                        $row->total,
                        $row->discount,
                        $row->dpp,
                        $row->ppn,
                        $row->hutang_dagang,
                        $bahanbaku,
                        $bahanpembantu,
                        $wip,
                        $bj,
                        '',
                        $row->status_pkp,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    if ($sj == $row->i_supplier . $row->i_sj_supplier) {
                        $xx++;
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[22] . ($j - $xx) . ":" . $abjad[22] . $j);
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[22] . ($j - $xx), "=SUM(" . $abjad[20] . ($j - $xx) . ":" . $abjad[21] . ($j) . ")");
                    } else {
                        $xx = 0;
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[22] . $j, "=SUM(" . $abjad[20] . $j . ":" . $abjad[21] . $j . ")");
                    }
                    $sj = $row->i_supplier . $row->i_sj_supplier;
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[10] . $j);
            if ($credit->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[13] . $j, "=SUM(" . $abjad[13] . $x . ":" . $abjad[13] . $y . ")")
                    ->setCellValue($abjad[16] . $j, "=SUM(" . $abjad[16] . $x . ":" . $abjad[16] . $y . ")")
                    ->setCellValue($abjad[18] . $j, "=SUM(" . $abjad[18] . $x . ":" . $abjad[18] . $y . ")")
                    ->setCellValue($abjad[19] . $j, "=SUM(" . $abjad[19] . $x . ":" . $abjad[19] . $y . ")")
                    ->setCellValue($abjad[20] . $j, "=SUM(" . $abjad[20] . $x . ":" . $abjad[20] . $y . ")")
                    ->setCellValue($abjad[21] . $j, "=SUM(" . $abjad[21] . $x . ":" . $abjad[21] . $y . ")")
                    ->setCellValue($abjad[22] . $j, "=SUM(" . $abjad[22] . $x . ":" . $abjad[22] . $y . ")")
                    ->setCellValue($abjad[23] . $j, "=SUM(" . $abjad[23] . $x . ":" . $abjad[23] . $y . ")")
                    ->setCellValue($abjad[24] . $j, "=SUM(" . $abjad[24] . $x . ":" . $abjad[24] . $y . ")")
                    ->setCellValue($abjad[25] . $j, "=SUM(" . $abjad[25] . $x . ":" . $abjad[25] . $y . ")")
                    ->setCellValue($abjad[26] . $j, "=SUM(" . $abjad[26] . $x . ":" . $abjad[26] . $y . ")")
                    ->setCellValue($abjad[27] . $j, "=SUM(" . $abjad[27] . $x . ":" . $abjad[27] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[12] . $x . ":" . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[15] . $x . ":" . $abjad[15] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[18] . $x . ":" . $abjad[27] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet Credit */

            /** Start Sheet Cash */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN")
                ->setCellValue("A3", "Jenis Pembelian : Cash")
                ->setCellValue("A4", "Kategori Pembelian : Pembelian Bahan Baku/Pembantu")
                ->setCellValue("A5", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Pembelian Cash');
            $h = 7;
            $header = ['#', 'KODE SUPPLIER', 'SUPPLIER', 'NO SJ', 'TGL SJ', 'NO FAKTUR', 'TGL FAKTUR', 'KODE BARANG', 'LIST BARANG', 'KATEGORI', 'SUB KATEGORI', 'COA', 'HARGA EXCLUDE (RP)', 'QTY', 'SATUAN', 'HARGA EXCLUDE KONVERSI (RP)', 'QTY KONVERSI', 'SATUAN KONVERSI', 'TOTAL', 'DISKON', 'DPP', 'PPN', 'SUBTOTAL HUTANG DAGANG', 'BAHAN BAKU', 'BAHAN PEMBANTU', 'BARANG WIP', 'BARANG JADI', 'BIAYA LAINNYA', 'STATUS PKP'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $empat . ":" . $abjad[count($header) - 1] . $empat);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $lima . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 8;
            $x = 8;
            $xx = 0;
            $no = 0;
            $sj = "";
            $cash = $this->mmaster->get_laporan_pembelian_cash($date_from, $date_to, $check, $i_supplier, $i_status);
            if ($cash->num_rows() > 0) {
                foreach ($cash->result() as $row) {
                    $bahanbaku = 0;
                    if ($row->i_coa == '510-10100') {
                        $bahanbaku = $row->dpp + $row->ppn;
                    }
                    $bahanpembantu = 0;
                    if ($row->i_coa == '510-10200') {
                        $bahanpembantu = $row->dpp + $row->ppn;
                    }
                    $wip = 0;
                    if ($row->i_coa == '510-10400') {
                        $wip = $row->dpp + $row->ppn;
                    }
                    $bj = 0;
                    if ($row->i_coa == '510-10300') {
                        $bj = $row->dpp + $row->ppn;
                    }
                    $no++;
                    $isi = [
                        $no,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_sj_supplier,
                        Date::PHPToExcel($row->d_sj_supplier),
                        $row->i_faktur_supplier,
                        Date::PHPToExcel($row->d_faktur_supplier),
                        $row->i_material,
                        $row->e_material_name,
                        $row->e_nama_kelompok,
                        $row->e_type_name,
                        $row->i_coa,
                        $row->v_price,
                        $row->n_quantity,
                        $row->e_satuan_name,
                        $row->v_price_konversi,
                        $row->n_quantity_konversi,
                        $row->e_satuan_name_konversi,
                        $row->total,
                        $row->discount,
                        $row->dpp,
                        $row->ppn,
                        $row->hutang_dagang,
                        $bahanbaku,
                        $bahanpembantu,
                        $wip,
                        $bj,
                        '',
                        $row->status_pkp,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    if ($sj == $row->i_supplier . $row->i_sj_supplier) {
                        $xx++;
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[22] . ($j - $xx) . ":" . $abjad[22] . $j);
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[22] . ($j - $xx), "=SUM(" . $abjad[20] . ($j - $xx) . ":" . $abjad[21] . ($j) . ")");
                    } else {
                        $xx = 0;
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[22] . $j, "=SUM(" . $abjad[20] . $j . ":" . $abjad[21] . $j . ")");
                    }
                    $sj = $row->i_supplier . $row->i_sj_supplier;
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[10] . $j);
            if ($cash->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[13] . $j, "=SUM(" . $abjad[13] . $x . ":" . $abjad[13] . $y . ")")
                    ->setCellValue($abjad[16] . $j, "=SUM(" . $abjad[16] . $x . ":" . $abjad[16] . $y . ")")
                    ->setCellValue($abjad[18] . $j, "=SUM(" . $abjad[18] . $x . ":" . $abjad[18] . $y . ")")
                    ->setCellValue($abjad[19] . $j, "=SUM(" . $abjad[19] . $x . ":" . $abjad[19] . $y . ")")
                    ->setCellValue($abjad[20] . $j, "=SUM(" . $abjad[20] . $x . ":" . $abjad[20] . $y . ")")
                    ->setCellValue($abjad[21] . $j, "=SUM(" . $abjad[21] . $x . ":" . $abjad[21] . $y . ")")
                    ->setCellValue($abjad[22] . $j, "=SUM(" . $abjad[22] . $x . ":" . $abjad[22] . $y . ")")
                    ->setCellValue($abjad[23] . $j, "=SUM(" . $abjad[23] . $x . ":" . $abjad[23] . $y . ")")
                    ->setCellValue($abjad[24] . $j, "=SUM(" . $abjad[24] . $x . ":" . $abjad[24] . $y . ")")
                    ->setCellValue($abjad[25] . $j, "=SUM(" . $abjad[25] . $x . ":" . $abjad[25] . $y . ")")
                    ->setCellValue($abjad[26] . $j, "=SUM(" . $abjad[26] . $x . ":" . $abjad[26] . $y . ")")
                    ->setCellValue($abjad[27] . $j, "=SUM(" . $abjad[27] . $x . ":" . $abjad[27] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[12] . $x . ":" . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[15] . $x . ":" . $abjad[15] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[18] . $x . ":" . $abjad[27] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->setActiveSheetIndex(0);
            if ($credit->num_rows() <= 0 && $cash->num_rows() <= 0) {
                $ada_data = false;
            }
            /** End Sheet Cash */
            $nama_file = "Laporan_Pembelian_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_kartu') {
            $h = 6;
            // $header = ['Tanggal Faktur', 'Tanggal SJ', 'Uraian', 'No. Faktur/SJ', 'Saldo Awal', 'Pelunasan', 'D/N', 'Pembulatan', 'Pembelian', 'C/N', 'Pembulatan', 'Saldo Akhir'];
            $header = ['Tgl. Nota', 'No. Nota', 'Saldo Awal', 'Pelunasan', 'D/N', 'Pembulatan', 'Pembelian', 'C/N', 'Pembulatan', 'Alokasi PPh', 'Saldo Akhir'];
            $get_supplier = $this->mmaster->get_supplier_kartu_hutang($date_from, $date_to, $i_supplier, $i_status);
            if ($get_supplier->num_rows() > 0) {
                $index = 0;
                foreach ($get_supplier->result() as $key) {
                    $spreadsheet->createSheet();
                    $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
                    $spreadsheet->setActiveSheetIndex($index)
                        ->setCellValue("A$satu", "KARTU HUTANG")
                        ->setCellValue("A$empat", "Nama Supplier : $key->e_supplier_name")
                        ->setCellValue("H$empat", "Masa Pembayaran : 1 Bulan");
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedTitle, $abjad[0] . $satu);
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $empat . ":" . $abjad[4] . $empat);
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[7] . $empat . ":" . $abjad[10] . $empat);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $empat . ":" . $abjad[4] . $empat);
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[7] . $empat . ":" . $abjad[10] . $empat);
                    $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $empat . ":" . $abjad[2] . $empat)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                    $spreadsheet->getActiveSheet()->getStyle($abjad[7] . $empat . ":" . $abjad[10] . $empat)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');

                    /** max panjang nama sheet 31 chars */
                    $sheetname = substr($key->e_supplier_name, 0, 31);
                    $spreadsheet->getActiveSheet()->setTitle($sheetname);
                    $j = 8;
                    for ($i = 0; $i < count($header); $i++) {
                        $spreadsheet->setActiveSheetIndex($index)->setCellValue($abjad[$i] . $h, $header[$i]);
                    }
                    $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
                    $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');

                    $j = 7;
                    $x = 7;
                    $no = 0;
                    $query2 = $this->mmaster->get_kartu_hutang($date_from, $date_to, $key->i_supplier, $check);
                    if ($query2->num_rows() > 0) {
                        foreach ($query2->result() as $row) {
                            $no++;
                            /* $isi = [
                                Date::PHPToExcel($row->d_faktur_supplier), Date::PHPToExcel($row->d_sj_supplier), $row->e_material_name, $row->faktur_sj,
                                '','','','',$row->v_total
                            ]; */
                            $isi = [
                                Date::PHPToExcel($row->d_faktur_supplier),
                                $row->i_faktur_supplier,
                                $row->v_saldo_awal,
                                $row->v_alokasi,
                                $row->v_retur,
                                '',
                                @$row->v_pembelian_all ?? 0,
                                '',
                                '',
                                $row->v_alokasi_pph,
                                $row->belance
                            ];
                            for ($i = 0; $i < count($isi); $i++) {
                                $spreadsheet->setActiveSheetIndex($index)->setCellValue($abjad[$i] . $j, $isi[$i]);
                            }
                            $j++;
                        }
                    }
                    $y = $j - 1;
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
                    $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[1] . $j);
                    $spreadsheet->setActiveSheetIndex($index)->setCellValue($abjad[0] . $j, "TOTAL")
                        ->setCellValue($abjad[2] . $j, "=SUM(" . $abjad[2] . $x . ":" . $abjad[2] . $y . ")")
                        ->setCellValue($abjad[3] . $j, "=SUM(" . $abjad[3] . $x . ":" . $abjad[3] . $y . ")")
                        ->setCellValue($abjad[4] . $j, "=SUM(" . $abjad[4] . $x . ":" . $abjad[4] . $y . ")")
                        ->setCellValue($abjad[5] . $j, "=SUM(" . $abjad[5] . $x . ":" . $abjad[5] . $y . ")")
                        ->setCellValue($abjad[6] . $j, "=SUM(" . $abjad[6] . $x . ":" . $abjad[6] . $y . ")")
                        ->setCellValue($abjad[7] . $j, "=SUM(" . $abjad[7] . $x . ":" . $abjad[7] . $y . ")")
                        ->setCellValue($abjad[8] . $j, "=SUM(" . $abjad[8] . $x . ":" . $abjad[8] . $y . ")")
                        ->setCellValue($abjad[9] . $j, "=SUM(" . $abjad[9] . $x . ":" . $abjad[9] . $y . ")")
                        ->setCellValue($abjad[10] . $j, "=" . $abjad[10] . ($j - 1));
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    $spreadsheet->getActiveSheet()->getStyle($abjad[2] . $x . ":" . $abjad[10] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                    $index++;
                }
            } else {
                $ada_data = false;
            }
            $nama_file = "Kartu_Hutang_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_opname') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OPNAME HUTANG DAGANG")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Opname Hutang Dagang');

            $query3 = $this->mmaster->get_laporan_opname_hutang($date_from, $date_to, $check, $i_status);
            $h = 5;
            $header = ['#', 'NO FAKTUR', 'TGL FAKTUR', 'T.O.P', 'TGL JT. TEMPO', 'NOMOR SJ', 'KODE SUPPLIER', 'SUPPLIER', 'JENIS', 'TOTAL (RP.)'];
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

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $grandtotal = 0;
            if ($query3->num_rows() > 0) {
                foreach ($query3->result() as $row) {
                    $no++;
                    if ($supplier != '') {
                        if ($supplier != $row->e_supplier_name) {
                            $no = 1;

                            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
                            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, $supplier)->setCellValue($abjad[count($header) - 2] . $j, "TOTAL")->setCellValue($abjad[count($header) - 1] . $j, $total);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);

                            $total = 0;
                            $j = $j + 1;
                        }
                    }
                    $isi = [
                        $no,
                        $row->i_faktur_supplier,
                        Date::PHPToExcel($row->d_faktur_supplier),
                        $row->n_top,
                        Date::PHPToExcel($row->d_jatuh_tempo),
                        $row->i_sj_supplier,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->e_supplier_group_name,
                        $row->v_sisa
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_TEXT);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[2] . $j . ":" . $abjad[2] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $j . ":" . $abjad[4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        // $spreadsheet->getActiveSheet()->getStyle($abjad[9] . $j . ":" . $abjad[9] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                    }
                    $supplier = $row->e_supplier_name;
                    $total += $row->v_sisa;
                    $grandtotal += $row->v_sisa;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, $supplier)->setCellValue($abjad[count($header) - 2] . $j, "TOTAL")->setCellValue($abjad[count($header) - 1] . $j, $total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . ($j + 1) . ":" . $abjad[count($header) - 2] . ($j + 1));
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . ($j + 1), "GRAND TOTAL")->setCellValue($abjad[count($header) - 1] . ($j + 1), $grandtotal);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . ($j + 1) . ":" . $abjad[count($header) - 1] . ($j + 1));
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . ($j + 1))->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . ($j + 1) . ":" . $abjad[count($header) - 1] . ($j + 1))->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . ($j + 1) . ":" . $abjad[count($header) - 1] . ($j + 1))->getAlignment()->setWrapText(true);
            /** End Sheet */
            $nama_file = "Opname_Hutang_Dagang_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_rekapitulasi') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "REKAPITULASI HUTANG DAGANG")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Rekapitulasi Hutang Dagang');
            $header = ['#', 'KODE SUPPLIER', 'SUPPLIER', 'SALDO AWAL', 'PEMBELIAN', 'PEMBELIAN LAIN-LAIN', 'PEMBELIAN MAKLOON', 'RETUR', 'PELUNASAN A/P', 'C/N', 'PEMBULATAN', 'ALOKASI PPH', 'SALDO AKHIR'];
            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query4 = $this->mmaster->get_rekapitulasi($date_from, $date_to, $check, $i_supplier, $i_status);
            if ($query4->num_rows() > 0) {
                foreach ($query4->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->saldo_awal,
                        $row->pembelian,
                        $row->pembelian_lain,
                        $row->pembelian_makloon,
                        $row->retur,
                        $row->pelunasan,
                        $row->cn,
                        $row->pembulatan,
                        $row->alokasi_pph,
                        $row->saldo_akhir
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[2] . $j);
            if ($query4->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL")
                    ->setCellValue($abjad[3] . $j, "=SUM(" . $abjad[3] . $x . ":" . $abjad[3] . $y . ")")
                    ->setCellValue($abjad[4] . $j, "=SUM(" . $abjad[4] . $x . ":" . $abjad[4] . $y . ")")
                    ->setCellValue($abjad[5] . $j, "=SUM(" . $abjad[5] . $x . ":" . $abjad[5] . $y . ")")
                    ->setCellValue($abjad[6] . $j, "=SUM(" . $abjad[6] . $x . ":" . $abjad[6] . $y . ")")
                    ->setCellValue($abjad[7] . $j, "=SUM(" . $abjad[7] . $x . ":" . $abjad[7] . $y . ")")
                    ->setCellValue($abjad[8] . $j, "=SUM(" . $abjad[8] . $x . ":" . $abjad[8] . $y . ")")
                    ->setCellValue($abjad[9] . $j, "=SUM(" . $abjad[9] . $x . ":" . $abjad[9] . $y . ")")
                    ->setCellValue($abjad[10] . $j, "=SUM(" . $abjad[10] . $x . ":" . $abjad[10] . $y . ")")
                    ->setCellValue($abjad[11] . $j, "=SUM(" . $abjad[11] . $x . ":" . $abjad[11] . $y . ")")
                    ->setCellValue($abjad[12] . $j, "=SUM(" . $abjad[12] . $x . ":" . $abjad[12] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $x . ":" . $abjad[12] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            /** End Sheet */
            $nama_file = "Rekapitulasi_Hutang_Dagang_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_buku') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "REKAPITULASI BUKU PEMBELIAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Rekapitulasi Buku Pembelian');
            $header = ['#', 'SUPPLIER', 'COA', 'AP', 'DPP', 'PPN', 'RETUR', 'PPH 21', 'PPH 23', 'SKB', 'TOTAL HUTANG DAGANG'];
            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query4 = $this->mmaster->get_rekapitulasi_buku($date_from, $date_to, $check, $i_status);
            if ($query4->num_rows() > 0) {
                foreach ($query4->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->e_supplier_name,
                        $row->coa,
                        $row->ap,
                        $row->dpp,
                        $row->ppn,
                        $row->retur,
                        $row->pph21,
                        $row->pph23,
                        $row->skb,
                        $row->total_hutang
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[2] . $j);
            if ($query4->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL")
                    ->setCellValue($abjad[3] . $j, "=SUM(" . $abjad[3] . $x . ":" . $abjad[3] . $y . ")")
                    ->setCellValue($abjad[4] . $j, "=SUM(" . $abjad[4] . $x . ":" . $abjad[4] . $y . ")")
                    ->setCellValue($abjad[5] . $j, "=SUM(" . $abjad[5] . $x . ":" . $abjad[5] . $y . ")")
                    ->setCellValue($abjad[6] . $j, "=SUM(" . $abjad[6] . $x . ":" . $abjad[6] . $y . ")")
                    ->setCellValue($abjad[7] . $j, "=SUM(" . $abjad[7] . $x . ":" . $abjad[7] . $y . ")")
                    ->setCellValue($abjad[8] . $j, "=SUM(" . $abjad[8] . $x . ":" . $abjad[8] . $y . ")")
                    ->setCellValue($abjad[9] . $j, "=SUM(" . $abjad[9] . $x . ":" . $abjad[9] . $y . ")")
                    ->setCellValue($abjad[10] . $j, "=SUM(" . $abjad[10] . $x . ":" . $abjad[10] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet */
            $nama_file = "Rekapitulasi_Buku_Pembelian_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_opvsbtb') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OP VS BTB")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan OP vs BTB');
            $header = [
                '#',
                'TGL. PP',
                'NO. PP',
                'TGL. OP',
                'NO. OP',
                'TGL. SJ SUPPLIER',
                'NO. SJ SUPPLIER',
                'TGL. BTB',
                'NO. BTB',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'KETERANGAN',
                'KODE BARANG DAN MATERIAL',
                'NAMA BARANG DAN MATERIAL',
                'GROUP BARANG',
                'SATUAN',
                'QTY OP',
                'QTY BTB/SJ',
                'SISA OP - SJ',
                'TOLERANSI',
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

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $total_sj = 0;
            $total_sisa = 0;
            $total_toleransi = 0;
            $total_n_quantity = 0;
            $total_n_quantity_sj = 0;
            $total_n_quantity_sisa = 0;
            $total_n_toleransi = 0;
            $query5 = $this->mmaster->get_op_vs_btb($date_from, $date_to, $i_supplier, $i_status);
            if ($query5->num_rows() > 0) {
                foreach ($query5->result() as $row) {
                    $no++;
                    $total_n_quantity += $row->n_quantity;
                    $total_n_quantity_sj += $row->n_quantity_sj;
                    $total_n_quantity_sisa += $row->n_quantity_sisa;
                    $total_n_toleransi += $row->n_toleransi;
                    if ($supplier != '') {
                        if ($supplier != $row->e_supplier_name) {
                            $no = 1;

                            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 6] . $j);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($abjad[0] . $j, $supplier)
                                ->setCellValue($abjad[count($header) - 5] . $j, "TOTAL")
                                ->setCellValue($abjad[count($header) - 4] . $j, $total)
                                ->setCellValue($abjad[count($header) - 3] . $j, $total_sj)
                                ->setCellValue($abjad[count($header) - 2] . $j, $total_sisa)
                                ->setCellValue($abjad[count($header) - 1] . $j, $total_toleransi);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                            $total = 0;
                            $total_sj = 0;
                            $total_sisa = 0;
                            $total_toleransi = 0;
                            $j = $j + 1;
                        }
                    }
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_pp),
                        $row->i_pp,
                        Date::PHPToExcel($row->d_op),
                        $row->i_op,
                        $row->d_sj_supplier,
                        $row->i_sj_supplier,
                        $row->d_btb,
                        $row->i_btb,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->e_remark,
                        $row->i_material,
                        $row->e_material_name,
                        $row->e_nama_group_barang,
                        $row->e_satuan_name,
                        $row->n_quantity,
                        $row->n_quantity_sj,
                        $row->n_quantity_sisa,
                        $row->n_toleransi,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $j . ":" . $abjad[3] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total += $row->n_quantity;
                    $total_sj += $row->n_quantity_sj;
                    $total_sisa += $row->n_quantity_sisa;
                    $total_toleransi += $row->n_toleransi;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 6] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 5] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 4] . $j, $total)
                ->setCellValue($abjad[count($header) - 3] . $j, $total_sj)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_sisa)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_toleransi);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 6] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 4] . $j, $total_n_quantity)
                ->setCellValue($abjad[count($header) - 3] . $j, $total_n_quantity_sj)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_n_quantity_sisa)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_n_toleransi);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Laporan_OP_vs_BTB_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_omvsbtm') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OM VS BTM")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan OM vs BTM');
            $header = [
                '#',
                'TGL. OM',
                'NO. OM',
                'TGL. BTM',
                'NO. BTM',
                'TGL. SJ SUPPLIER',
                'NO. SJ SUPPLIER',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'KODE BARANG DAN MATERIAL',
                'NAMA BARANG DAN MATERIAL',
                'WARNA / MOTIF',
                'SIZE',
                'GROUP BARANG',
                'SATUAN',
                'HARGA',
                'QTY OM',
                'QTY BTM',
                'SISA OM'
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

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total_om = 0;
            $total_btm = 0;
            $total_sisa = 0;
            $total_qty_om = 0;
            $total_qty_btm = 0;
            $total_qty_sisa = 0;

            $query = $this->mmaster->get_om_vs_btm($date_from, $date_to, $i_supplier, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $total_qty_om += $row->qty_om;
                    $total_qty_btm += $row->qty_btm;
                    $total_qty_sisa += $row->sisa_om;

                    if ($supplier != '') {
                        if ($supplier != $row->e_supplier_name) {
                            $no = 1;

                            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 6] . $j);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($abjad[0] . $j, $supplier)
                                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                                ->setCellValue($abjad[count($header) - 3] . $j, $total_om)
                                ->setCellValue($abjad[count($header) - 2] . $j, $total_btm)
                                ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                            $total_om = 0;
                            $total_btm = 0;
                            $total_sisa = 0;
                            $j = $j + 1;
                        }
                    }
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_document_om),
                        $row->i_document_om,
                        $row->d_document_btm,
                        $row->i_document_btm,
                        $row->d_document_sj,
                        $row->i_document_sj,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->e_color_name,
                        $row->e_size_name,
                        $row->e_nama_group_barang,
                        $row->e_satuan_name,
                        $row->v_price_manual,
                        $row->qty_om,
                        $row->qty_btm,
                        $row->sisa_om,
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total_om += $row->qty_om;
                    $total_btm += $row->qty_btm;
                    $total_sisa += $row->sisa_om;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->getStyle($abjad[16] . $x . ":" . $abjad[18] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $total_om)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_btm)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 6] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 3] . $j, $total_qty_om)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_qty_btm)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_qty_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Laporan_OM_vs_BTM_" . $date_from . "_" . $date_to . ".xls";
        } /* elseif ($laporan == 'exp_budgeting_realisasi') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "BUDGETING VS REALISASI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Budgeting vs Realisasi');
            $header = ['#', 'KODE MATERIAL', 'NAMA MATERIAL', 'SATUAN', 'QTY BUDGETING', 'RP BUDGETING', 'QTY REALISASI', 'RP REALISASI'];
            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query6 = $this->mmaster->get_budgeting_realisasi($date_from, $date_to);
            if ($query6->num_rows() > 0) {
                foreach ($query6->result() as $row) {
                    $no++;
                    $isi = [
                        $no, $row->i_material, $row->e_material_name, $row->e_satuan_name, $row->n_budgeting_qty, $row->n_budgeting_rp, $row->n_realisasi_qty, $row->n_realisasi_rp
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[3] . $j);
            if ($query6->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL")
                    ->setCellValue($abjad[4] . $j, "=SUM(" . $abjad[4] . $x . ":" . $abjad[4] . $y . ")")
                    ->setCellValue($abjad[5] . $j, "=SUM(" . $abjad[5] . $x . ":" . $abjad[5] . $y . ")")
                    ->setCellValue($abjad[6] . $j, "=SUM(" . $abjad[6] . $x . ":" . $abjad[6] . $y . ")")
                    ->setCellValue($abjad[7] . $j, "=SUM(" . $abjad[7] . $x . ":" . $abjad[7] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $x . ":" . $abjad[5] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[7] . $x . ":" . $abjad[7] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $nama_file = "Budgeting_vs_Realisasi_" . $date_from . "_" . $date_to . ".xls";
        } */ elseif ($laporan == 'exp_btb_faktur') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN BTB VS FAKTUR")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan BTB vs FAKTUR');
            $header = [
                '#',
                'TGL. OP',
                'NO. OP',
                'TGL. BTB',
                'NO. BTB',
                'SJ SUPPLIER',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'TGL. NOTA',
                'NO. NOTA',
                'KODE BARANG DAN MATERIAL',
                'NAMA BARANG DAN MATERIAL',
                'GROUP BARANG',
                'SATUAN',
                'QTY BTB',
                'QTY FAKTUR',
                'HARGA',
                'DPP',
                'PPN',
                'TOTAL'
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

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total_btb = 0;
            $total_faktur = 0;
            $total_qty_btb = 0;
            $total_qty_faktur = 0;
            $grand_v_price = 0;
            $grand_v_dpp = 0;
            $grand_v_ppn = 0;
            $grand_v_total = 0;
            $total_v_price = 0;
            $total_v_dpp = 0;
            $total_v_ppn = 0;
            $total_v_total = 0;
            $query7 = $this->mmaster->get_btb_vs_faktur($date_from, $date_to, $i_supplier, $i_status);
            if ($query7->num_rows() > 0) {
                foreach ($query7->result() as $row) {
                    $no++;
                    $total_qty_btb += $row->n_quantity_btb;
                    $total_qty_faktur += $row->n_quantity_nota;
                    $total_v_price += $row->v_price;
                    $total_v_dpp += $row->v_dpp;
                    $total_v_ppn += $row->v_ppn;
                    $total_v_total += $row->v_total;
                    if ($supplier != '') {
                        if ($supplier != $row->e_supplier_name) {
                            $no = 1;

                            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 8] . $j);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($abjad[0] . $j, $supplier)
                                ->setCellValue($abjad[count($header) - 7] . $j, "TOTAL")
                                ->setCellValue($abjad[count($header) - 6] . $j, $total_btb)
                                ->setCellValue($abjad[count($header) - 5] . $j, $total_faktur)
                                ->setCellValue($abjad[count($header) - 4] . $j, $grand_v_price)
                                ->setCellValue($abjad[count($header) - 3] . $j, $grand_v_dpp)
                                ->setCellValue($abjad[count($header) - 2] . $j, $grand_v_ppn)
                                ->setCellValue($abjad[count($header) - 1] . $j, $grand_v_total);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                            $total_btb = 0;
                            $total_faktur = 0;
                            $grand_v_price = 0;
                            $grand_v_dpp = 0;
                            $grand_v_ppn = 0;
                            $grand_v_total = 0;
                            $j = $j + 1;
                        }
                    }

                    if ($row->d_op == '' || $row->d_op == null) {
                        $row->d_op = '';
                    } else {
                        $row->d_op = Date::PHPToExcel($row->d_op);
                    }

                    if ($row->d_btb == '' || $row->d_btb == null) {
                        $row->d_btb = '';
                    } else {
                        $row->d_btb = Date::PHPToExcel($row->d_btb);
                    }

                    if ($row->d_nota == '' || $row->d_nota == null) {
                        $row->d_nota = '';
                    } else {
                        $row->d_nota = Date::PHPToExcel($row->d_nota);
                    }
                    $isi = [
                        $no,
                        $row->d_op,
                        $row->i_op,
                        $row->d_btb,
                        trim($row->i_btb),
                        trim($row->i_sj_supplier),
                        trim($row->i_supplier),
                        trim($row->e_supplier_name),
                        $row->d_nota,
                        trim($row->i_nota),
                        trim($row->i_material),
                        upper(trim($row->e_material_name)),
                        upper($row->e_nama_group_barang),
                        trim($row->e_satuan_name),
                        $row->n_quantity_btb,
                        $row->n_quantity_nota,
                        $row->v_price,
                        $row->v_dpp,
                        $row->v_ppn,
                        $row->v_total
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[3] . $j . ":" . $abjad[3] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[8] . $j . ":" . $abjad[8] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total_btb += $row->n_quantity_btb;
                    $total_faktur += $row->n_quantity_nota;
                    $grand_v_price += $row->v_price;
                    $grand_v_dpp += $row->v_dpp;
                    $grand_v_ppn += $row->v_ppn;
                    $grand_v_total += $row->v_total;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 7] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 6] . $j, $total_btb)
                ->setCellValue($abjad[count($header) - 5] . $j, $total_faktur)
                ->setCellValue($abjad[count($header) - 4] . $j, $grand_v_price)
                ->setCellValue($abjad[count($header) - 3] . $j, $grand_v_dpp)
                ->setCellValue($abjad[count($header) - 2] . $j, $grand_v_ppn)
                ->setCellValue($abjad[count($header) - 5] . $j, $grand_v_total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 6] . $j, $total_qty_btb)
                ->setCellValue($abjad[count($header) - 5] . $j, $total_qty_faktur)
                ->setCellValue($abjad[count($header) - 4] . $j, $total_v_price)
                ->setCellValue($abjad[count($header) - 3] . $j, $total_v_dpp)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_v_ppn)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_v_total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Laporan_BTB_vs_FAKTUR_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_rekap_supplier') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "REKAP PEMBELIAN PER SUPPLIER")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Rekap Pembelian Persupplier');
            $header = [
                '#',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'JENIS',
                'DPP',
                'PPN',
                'TOTAL'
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

            $group = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $v_dpp = 0;
            $v_ppn = 0;
            $grand_total = 0;
            $query7 = $this->mmaster->get_rekap_persupplier($date_from, $date_to, $i_status);
            if ($query7->num_rows() > 0) {
                foreach ($query7->result() as $row) {
                    $no++;
                    $grand_total += $row->v_total;
                    if ($group != '') {
                        if ($group != $row->e_supplier_group_name) {
                            $no = 1;

                            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($abjad[0] . $j, $group)
                                ->setCellValue($abjad[count($header) - 2] . $j, "TOTAL")
                                ->setCellValue($abjad[count($header) - 1] . $j, $total);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                            $total = 0;
                            $j = $j + 1;
                        }
                    }
                    $isi = [
                        $no,
                        trim($row->i_supplier),
                        trim($row->e_supplier_name),
                        trim($row->e_supplier_group_name),
                        $row->v_dpp,
                        $row->v_ppn,
                        $row->v_total
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $group = $row->e_supplier_group_name;
                    $total += $row->v_total;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $group)
                ->setCellValue($abjad[count($header) - 2] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 1] . $j, $total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 2] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 1] . $j, $grand_total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 3] . $x . ":" . $abjad[count($header) - 3] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Rekap_Pembelian_PerSupplier_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_btb_dan_faktur') {
            /** Start Sheet BTB */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BTB")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Pembelian BTB');
            $h = 5;
            $header = ['#', 'TGL. BTB', 'NO. BTB', 'NO SJ SUPPLIER', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE BARANG DAN MATERIAL', 'NAMA BARANG DAN MATERIAL', 'GROUP BARANG', 'SATUAN', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_btb = $this->mmaster->get_btb($date_from, $date_to, $i_supplier, $i_status);
            if ($query_btb->num_rows() > 0) {
                foreach ($query_btb->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_btb),
                        $row->i_btb,
                        trim($row->i_sj_supplier),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper($row->e_nama_group_barang),
                        upper(trim($row->e_satuan_name)),
                        $row->n_quantity,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_btb->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet BTB */

            /** Start Sheet Faktur */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN FAKTUR")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Pembelian Faktur');
            $h = 5;
            $header = ['#', 'TGL. NOTA', 'NO. NOTA', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE BARANG DAN MATERIAL', 'NAMA BARANG DAN MATERIAL', 'GROUP BARANG', 'SATUAN', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_faktur = $this->mmaster->get_faktur($date_from, $date_to, $i_supplier, $i_status);
            if ($query_faktur->num_rows() > 0) {
                foreach ($query_faktur->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_nota),
                        $row->i_nota,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        trim($row->i_material),
                        upper(trim($row->e_material_name)),
                        upper($row->e_nama_group_barang),
                        upper(trim($row->e_satuan_name)),
                        $row->n_quantity,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_faktur->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            if ($query_btb->num_rows() <= 0 && $query_faktur->num_rows() <= 0) {
                $ada_data = false;
            }
            /** End Sheet Faktur */
            $nama_file = "Laporan_BTB_dan_Faktur_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_per_kategori') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "REKAP PEMBELIAN PER KATEGORI")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Rekap Pembelian PerKategori');
            $header = [
                '#',
                'KODE MATERIAL',
                'NAMA MATERIAL',
                'SATUAN',
                'KATEGORI BARANG',
                'SUB KATEGORI BARANG',
                'QTY',
                'HARGA'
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

            $group = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $grand_total = 0;
            $query8 = $this->mmaster->get_kategori($date_from, $date_to, $i_supplier, $i_status);
            if ($query8->num_rows() > 0) {
                foreach ($query8->result() as $row) {
                    $no++;
                    $grand_total += $row->n_quantity;
                    if ($group != '') {
                        if ($group != $row->e_nama_group_barang) {
                            $no = 1;

                            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($abjad[0] . $j, $group)
                                ->setCellValue($abjad[count($header) - 3] . $j, "TOTAL")
                                ->setCellValue($abjad[count($header) - 2] . $j, $total);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                            $total = 0;
                            $j = $j + 1;
                        }
                    }
                    $isi = [
                        $no,
                        trim($row->i_material),
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        upper(trim($row->e_nama_group_barang)),
                        upper(trim($row->e_nama_kelompok)),
                        $row->n_quantity,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $group = $row->e_nama_group_barang;
                    $total += $row->n_quantity;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $group)
                ->setCellValue($abjad[count($header) - 3] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 2] . $j, $total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 2] . $j, $grand_total);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Rekap_Pembelian_PerKategori_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_pp') {
            /** Start Sheet PP */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN PP")
                ->setCellValue("A3", "Periode : " . format_bulan($date_from) . " s/d " . format_bulan($date_to));
            $spreadsheet->getActiveSheet()->setTitle('Laporan Pembelian PP');
            $h = 5;
            $header = ['#', 'TGL. PP', 'NO. PP', 'BAGIAN', 'KODE MATERIAL', 'NAMA MATERIAL', 'SATUAN', 'QTY PP', 'QTY OP', 'QTY SISA PP BELUM OP'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_pp = $this->mmaster->get_pp($date_from, $date_to, $i_status);
            if ($query_pp->num_rows() > 0) {
                foreach ($query_pp->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_pp),
                        $row->i_pp,
                        $row->e_bagian_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_quantity,
                        ($row->n_quantity - $row->n_sisa),
                        $row->n_sisa
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            if ($query_pp->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)
                    ->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 3] . $j, "=SUM(" . $abjad[count($header) - 3] . $x . ":" . $abjad[count($header) - 3] . $y . ")")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet PP */
            $nama_file = "Laporan_PP_belum_OP_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_obpp') {
            /* start over budget */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OB / PP (OVER BUDGET)")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('OVER BUDGET');
            $header = [
                '#',
                'TGL. PP',
                'NO. PP',
                'GROUP BARANG',
                'KODE MATERIAL',
                'NAMA MATERIAL',
                'SATUAN',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'QTY PP',
                'QTY OP',
                'SISA PP'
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

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $total_sj = 0;
            $total_sisa = 0;
            $total_toleransi = 0;
            $total_n_quantity = 0;
            $total_n_quantity_sj = 0;
            $total_n_quantity_sisa = 0;
            $query_pp_ob = $this->mmaster->get_pp_ob($date_from, $date_to, $i_supplier, 'ob', $i_status);
            if ($query_pp_ob->num_rows() > 0) {
                foreach ($query_pp_ob->result() as $row) {
                    $no++;
                    $total_n_quantity += $row->n_quantity;
                    $total_n_quantity_sj += $row->n_quantity_sj;
                    $total_n_quantity_sisa += $row->n_quantity_sisa;
                    // if ($supplier != '') {
                    //     if ($supplier != $row->e_supplier_name) {
                    //         $no = 1;

                    //         $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
                    //         $spreadsheet->setActiveSheetIndex(0)
                    //             ->setCellValue($abjad[0] . $j, $supplier)
                    //             ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                    //             ->setCellValue($abjad[count($header) - 3] . $j, $total)
                    //             ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_toleransi);
                    //         $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                    //         $total = 0;
                    //         $total_sj = 0;
                    //         $total_sisa = 0;
                    //         $total_toleransi = 0;
                    //         $j = $j + 1;
                    //     }
                    // }
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_pp),
                        $row->i_pp,
                        $row->e_nama_group_barang,
                        $row->i_material,
                        $row->e_material_name,
                        $row->e_satuan_name,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_quantity,
                        $row->n_quantity_sj,
                        $row->n_quantity_sisa
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total += $row->n_quantity;
                    $total_sj += $row->n_quantity_sj;
                    $total_sisa += $row->n_quantity_sisa;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $total)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 3] . $j, $total_n_quantity)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_n_quantity_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_n_quantity_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /* end over budget */

            /* start bukan over budget */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OB / PP (BUKAN OVER BUDGET)")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('BUKAN OVER BUDGET');
            $header = [
                '#',
                'TGL. PP',
                'NO. PP',
                'GROUP BARANG',
                'KODE MATERIAL',
                'NAMA MATERIAL',
                'SATUAN',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'QTY PP',
                'QTY OP',
                'SISA PP'
            ];
            $h = 5;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $total_sj = 0;
            $total_sisa = 0;
            $total_toleransi = 0;
            $total_n_quantity = 0;
            $total_n_quantity_sj = 0;
            $total_n_quantity_sisa = 0;
            $query_pp_ob = $this->mmaster->get_pp_ob($date_from, $date_to, $i_supplier, 'notob', $i_status);
            if ($query_pp_ob->num_rows() > 0) {
                foreach ($query_pp_ob->result() as $row) {
                    $no++;
                    $total_n_quantity += $row->n_quantity;
                    $total_n_quantity_sj += $row->n_quantity_sj;
                    $total_n_quantity_sisa += $row->n_quantity_sisa;
                    // if ($supplier != '') {
                    //     if ($supplier != $row->e_supplier_name) {
                    //         $no = 1;

                    //         $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
                    //         $spreadsheet->setActiveSheetIndex(1)
                    //             ->setCellValue($abjad[0] . $j, $supplier)
                    //             ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                    //             ->setCellValue($abjad[count($header) - 3] . $j, $total)
                    //             ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_toleransi);
                    //         $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                    //         $total = 0;
                    //         $total_sj = 0;
                    //         $total_sisa = 0;
                    //         $total_toleransi = 0;
                    //         $j = $j + 1;
                    //     }
                    // }
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_pp),
                        $row->i_pp,
                        $row->e_nama_group_barang,
                        $row->i_material,
                        $row->e_material_name,
                        $row->e_satuan_name,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_quantity,
                        $row->n_quantity_sj,
                        $row->n_quantity_sisa
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total += $row->n_quantity;
                    $total_sj += $row->n_quantity_sj;
                    $total_sisa += $row->n_quantity_sisa;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $total)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 3] . $j, $total_n_quantity)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_n_quantity_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_n_quantity_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /* end bukan over budget */

            /** End Sheet */
            $nama_file = "Laporan_OB_PP_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_op_faktur') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OP VS FAKTUR")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan OP vs FAKTUR');
            $header = [
                '#',
                'TGL. OP',
                'NO. OP',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'TGL. NOTA',
                'NO. NOTA',
                'KODE MATERIAL',
                'NAMA MATERIAL',
                'SATUAN',
                'QTY OP',
                'QTY FAKUTR'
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

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total_op = 0;
            $total_faktur = 0;
            $total_qty_op = 0;
            $total_qty_faktur = 0;
            $query7 = $this->mmaster->get_op_vs_faktur($date_from, $date_to, $i_supplier, $i_status);
            if ($query7->num_rows() > 0) {
                foreach ($query7->result() as $row) {
                    $no++;
                    $total_qty_op += $row->n_quantity_op;
                    $total_qty_faktur += $row->n_quantity_faktur;
                    if ($supplier != '') {
                        if ($supplier != $row->e_supplier_name) {
                            $no = 1;

                            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
                            $spreadsheet->setActiveSheetIndex(0)
                                ->setCellValue($abjad[0] . $j, $supplier)
                                ->setCellValue($abjad[count($header) - 3] . $j, "TOTAL")
                                ->setCellValue($abjad[count($header) - 2] . $j, $total_op)
                                ->setCellValue($abjad[count($header) - 1] . $j, $total_faktur);
                            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                            $total_op = 0;
                            $total_faktur = 0;
                            $j = $j + 1;
                        }
                    }

                    if ($row->d_op == '' || $row->d_op == null) {
                        $row->d_op = '';
                    } else {
                        $row->d_op = Date::PHPToExcel($row->d_op);
                    }

                    if ($row->d_nota == '' || $row->d_nota == null) {
                        $row->d_nota = '';
                    } else {
                        $row->d_nota = Date::PHPToExcel($row->d_nota);
                    }
                    $isi = [
                        $no,
                        $row->d_op,
                        trim($row->i_op),
                        trim($row->i_supplier),
                        trim($row->e_supplier_name),
                        $row->d_nota,
                        trim($row->i_nota),
                        trim($row->i_material),
                        upper(trim($row->e_material_name)),
                        trim($row->e_satuan_name),
                        $row->n_quantity_op,
                        $row->n_quantity_faktur
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[5] . $j . ":" . $abjad[5] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total_op += $row->n_quantity_op;
                    $total_faktur += $row->n_quantity_faktur;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 3] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 2] . $j, $total_op)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_faktur);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 2] . $j, $total_qty_op)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_qty_faktur);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /** End Sheet */
            $nama_file = "Laporan_OP_vs_FAKTUR_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_btb') {
            /** Start Sheet BTB Per Supplier */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BTB PER SUPPLIER")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan BTB Per Supplier');
            $h = 5;
            $header = ['#', 'KODE BAGIAN', 'NAMA BAGIAN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_btb = $this->mmaster->get_btb_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_supplier', $i_status);
            if ($query_btb->num_rows() > 0) {
                foreach ($query_btb->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        upper(trim($row->i_bagian)),
                        upper(trim($row->e_bagian_name)),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_quantity,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_btb->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet BTB Per Supplier */

            /** Start Sheet BTB Per Item */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BTB PER ITEM")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan BTB Per Item');
            $h = 5;
            $header = ['#', 'TGL. BTB', 'NO. BTB', 'KODE BAGIAN', 'NAMA BAGIAN', 'NO SJ SUPPLIER', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE MATERIAL', 'NAMA MATERIAL', 'SATUAN', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_btb = $this->mmaster->get_btb_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_item', $i_status);
            if ($query_btb->num_rows() > 0) {
                foreach ($query_btb->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_btb),
                        $row->i_btb,
                        upper(trim($row->i_bagian)),
                        upper(trim($row->e_bagian_name)),
                        trim($row->i_sj_supplier),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_quantity_btb,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_btb->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet BTB Per Item */
            $nama_file = "Laporan_BTB_Persupplier_dan_Peritem" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_op') {
            /** Start Sheet OP Per Supplier */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN OP PER SUPPLIER")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan OP Per Supplier');
            $h = 5;
            $header = ['#', 'KODE BAGIAN', 'NAMA BAGIAN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_op = $this->mmaster->get_op_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_supplier', $i_status);
            if ($query_op->num_rows() > 0) {
                foreach ($query_op->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        upper(trim($row->i_bagian)),
                        upper(trim($row->e_bagian_name)),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_quantity_op,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_op->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet OP Per Supplier */

            /** Start Sheet OP Per Item */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN OP PER ITEM")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan OP Per Item');
            $h = 5;
            $header = ['#', 'TGL. OP', 'NO. OP', 'KODE BAGIAN', 'NAMA BAGIAN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE MATERIAL', 'NAMA MATERIAL', 'SATUAN', 'QTY', 'HARGA', 'TOTAL', 'KETERANGAN'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_op = $this->mmaster->get_op_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_item', $i_status);
            if ($query_op->num_rows() > 0) {
                foreach ($query_op->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_op),
                        $row->i_op,
                        upper(trim($row->i_bagian)),
                        upper(trim($row->e_bagian_name)),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_quantity,
                        $row->v_price,
                        $row->total,
                        $row->e_remark
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
            if ($query_op->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 4] . $j, "=SUM(" . $abjad[count($header) - 4] . $x . ":" . $abjad[count($header) - 4] . $y . ")")
                    ->setCellValue($abjad[count($header) - 3] . $j, "=SUM(" . $abjad[count($header) - 3] . $x . ":" . $abjad[count($header) - 3] . $y . ")")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet OP Per Item */
            $nama_file = "Laporan_OP_Persupplier_dan_Peritem" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_budgeting_realisasi') {
            /** Start Sheet Budgeting VS Realisasi Per Supplier */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BUDGETING VS REALISASI PER SUPPLIER")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Per Supplier');
            $h = 5;
            $header = ['#', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'BUDGETING QTY', 'BUDGETING RP', 'REALISASI QTY', 'REALISASI RP', 'REALISASI %'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_budgeting_realisasi = $this->mmaster->get_budgeting_realisasi_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_supplier', $i_status);
            if ($query_budgeting_realisasi->num_rows() > 0) {
                foreach ($query_budgeting_realisasi->result() as $row) {
                    $no++;
                    $persen = $row->n_realisasi_qty / $row->n_budgeting_qty;
                    $isi = [
                        $no,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_budgeting_qty,
                        $row->n_budgeting_rp,
                        $row->n_realisasi_qty,
                        $row->n_realisasi_rp,
                        $persen
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 6] . $j);
            if ($query_budgeting_realisasi->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 4] . $j, "=SUM(" . $abjad[count($header) - 4] . $x . ":" . $abjad[count($header) - 4] . $y . ")")
                    ->setCellValue($abjad[count($header) - 3] . $j, "=SUM(" . $abjad[count($header) - 3] . $x . ":" . $abjad[count($header) - 3] . $y . ")")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 5] . $j, "=SUM(" . $abjad[count($header) - 5] . $x . ":" . $abjad[count($header) - 5] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=" . $abjad[count($header) - 3] . $j . "/" . $abjad[count($header) - 5] . $j . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 4] . $x . ":" . $abjad[count($header) - 4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet Budgeting VS Realisasi Per Supplier */

            /** Start Sheet Budgeting VS Realisasi Per Item */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BUDGETING VS REALISASI PER ITEM")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Per Item');
            $h = 5;
            $header = ['#', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE MATERIAL', 'NAMA MATERIAL', 'NAMA SATUAN', 'BUDGETING QTY', 'BUDGETING RP', 'REALISASI QTY', 'REALISASI RP', 'REALISASI %'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_budgeting_realisasi = $this->mmaster->get_budgeting_realisasi_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_item', $i_status);
            if ($query_budgeting_realisasi->num_rows() > 0) {
                foreach ($query_budgeting_realisasi->result() as $row) {
                    $no++;
                    $persen = $row->n_realisasi_qty / $row->n_budgeting_qty;
                    $isi = [
                        $no,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_budgeting_qty,
                        $row->n_budgeting_rp,
                        $row->n_realisasi_qty,
                        $row->n_realisasi_rp,
                        $persen
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 6] . $j);
            if ($query_budgeting_realisasi->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 4] . $j, "=SUM(" . $abjad[count($header) - 4] . $x . ":" . $abjad[count($header) - 4] . $y . ")")
                    ->setCellValue($abjad[count($header) - 3] . $j, "=SUM(" . $abjad[count($header) - 3] . $x . ":" . $abjad[count($header) - 3] . $y . ")")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 5] . $j, "=SUM(" . $abjad[count($header) - 5] . $x . ":" . $abjad[count($header) - 5] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=" . $abjad[count($header) - 3] . $j . "/" . $abjad[count($header) - 5] . $j . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 4] . $x . ":" . $abjad[count($header) - 4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet Budgeting VS Realisasi Per Item */
            $nama_file = "Laporan_Budgeting_VS_Realisasi_Persupplier_dan_Peritem" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_budgeting_rupiah') {
            /** Start Sheet Budgeting Rupiah Per Supplier */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BUDGETING RUPIAH PER SUPPLIER")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Per Supplier');
            $h = 5;
            $header = ['#', 'TANGGAL DOKUMEN', 'NOMOR DOKUMEN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'BUDGETING QTY', 'BUDGETING RP'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_budgeting_rupiah = $this->mmaster->get_budgeting_rupiah_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_supplier', $i_status);
            if ($query_budgeting_rupiah->num_rows() > 0) {
                foreach ($query_budgeting_rupiah->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->d_document,
                        $row->i_document,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_budgeting_qty,
                        $row->n_budgeting_rp
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_budgeting_rupiah->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet Budgeting Rupiah Per Supplier */

            /** Start Sheet Budgeting Rupiah Per Item */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BUDGETING RUPIAH PER ITEM")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Per Item');
            $h = 5;
            $header = ['#', 'TANGGAL DOKUMEN', 'NOMOR DOKUMEN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE MATERIAL', 'NAMA MATERIAL', 'NAMA SATUAN', 'BUDGETING QTY', 'BUDGETING RP'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_budgeting_rupiah = $this->mmaster->get_budgeting_rupiah_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_item', $i_status);
            if ($query_budgeting_rupiah->num_rows() > 0) {
                foreach ($query_budgeting_rupiah->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->d_document,
                        $row->i_document,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_budgeting_qty,
                        $row->n_budgeting_rp
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_budgeting_rupiah->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet Budgeting Rupiah Per Item */
            $nama_file = "Laporan_Budgeting_Rupiah_Persupplier_dan_Peritem" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_btb_dibatalkan') {
            /** Start Sheet BTB */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BTB DIBATALKAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan BTB Dibatalkan');
            $h = 5;
            $header = ['#', 'TGL. BTB', 'NO. BTB', 'NO SJ SUPPLIER', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE MATERIAL', 'NAMA MATERIAL', 'SATUAN', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_btb = $this->mmaster->get_btb_dibatalkan($date_from, $date_to, $i_supplier);
            if ($query_btb->num_rows() > 0) {
                foreach ($query_btb->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_btb),
                        $row->i_btb,
                        trim($row->i_sj_supplier),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_quantity,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_btb->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet BTB */
            $nama_file = "Laporan_BTB_Dibatalkan_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_budgeting_rupiah_dibatalkan') {
            /** Start Sheet Budgeting Rupiah Per Item */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN BUDGETING RUPIAH DIBATALKAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Budgeting Dibatalkan');
            $h = 5;
            $header = ['#', 'TANGGAL DOKUMEN', 'NOMOR DOKUMEN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE MATERIAL', 'NAMA MATERIAL', 'NAMA SATUAN', 'BUDGETING QTY', 'BUDGETING RP'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_budgeting_rupiah = $this->mmaster->get_budgeting_dibatalkan($date_from, $date_to, $i_supplier, 'per_item');
            if ($query_budgeting_rupiah->num_rows() > 0) {
                foreach ($query_budgeting_rupiah->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->d_document,
                        $row->i_document,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_budgeting_qty,
                        $row->n_budgeting_rp
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_budgeting_rupiah->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet Budgeting Rupiah Per Item */
            $nama_file = "Laporan_Budgeting_Rupiah_Dibatalkan_" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_op_dibatalkan') {
            /** Start Sheet OP Dibatalkan */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN OP DIBATALKAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan OP Dibatalkan');
            $h = 5;
            $header = ['#', 'KODE BAGIAN', 'NAMA BAGIAN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_op = $this->mmaster->get_op_dibatalkan_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_supplier');
            if ($query_op->num_rows() > 0) {
                foreach ($query_op->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        upper(trim($row->i_bagian)),
                        upper(trim($row->e_bagian_name)),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        @$row->n_quantity ?? 0,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_op->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet OP Dibatalkan */

            /** Start Sheet OP Per Item Dibatalkan */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN PEMBELIAN OP PER ITEM")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan OP Per Item');
            $h = 5;
            $header = ['#', 'TGL. OP', 'NO. OP', 'KODE BAGIAN', 'NAMA BAGIAN', 'KODE SUPPLIER', 'NAMA SUPPLIER', 'KODE MATERIAL', 'NAMA MATERIAL', 'SATUAN', 'QTY', 'HARGA'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;
            $query_op = $this->mmaster->get_op_dibatalkan_persupplier_peritem($date_from, $date_to, $i_supplier, 'per_item');
            if ($query_op->num_rows() > 0) {
                foreach ($query_op->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        Date::PHPToExcel(@$row->d_op),
                        $row->i_op,
                        upper(trim($row->i_bagian)),
                        upper(trim($row->e_bagian_name)),
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->i_material,
                        upper(trim($row->e_material_name)),
                        upper(trim($row->e_satuan_name)),
                        $row->n_quantity_op,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $x . ":" . $abjad[1] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 3] . $j);
            if ($query_op->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[count($header) - 2] . $j, "=SUM(" . $abjad[count($header) - 2] . $x . ":" . $abjad[count($header) - 2] . $y . ")")
                    ->setCellValue($abjad[count($header) - 1] . $j, "=SUM(" . $abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $y . ")");
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[count($header) - 1] . $x . ":" . $abjad[count($header) - 1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet OP Per Item */
            $nama_file = "Laporan_OP_Dibatalkan_Persupplier_dan_Peritem" . $date_from . "_" . $date_to . ".xls";
        } elseif ($laporan == 'exp_obpp_dibatalkan') {
            /* start over budget */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OB / PP (OVER BUDGET) DIBATALKAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('OVER BUDGET');
            $header = [
                '#',
                'TGL. PP',
                'NO. PP',
                'GROUP BARANG',
                'KODE MATERIAL',
                'NAMA MATERIAL',
                'SATUAN',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'QTY PP',
                'QTY OP',
                'SISA PP'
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

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $total_sj = 0;
            $total_sisa = 0;
            $total_toleransi = 0;
            $total_n_quantity = 0;
            $total_n_quantity_sj = 0;
            $total_n_quantity_sisa = 0;
            $query_pp_ob = $this->mmaster->get_pp_ob_dibatalkan($date_from, $date_to, $i_supplier, 'ob');
            if ($query_pp_ob->num_rows() > 0) {
                foreach ($query_pp_ob->result() as $row) {
                    $no++;
                    $total_n_quantity += $row->n_quantity;
                    $total_n_quantity_sj += $row->n_quantity_sj;
                    $total_n_quantity_sisa += $row->n_quantity_sisa;
                    // if ($supplier != '') {
                    //     if ($supplier != $row->e_supplier_name) {
                    //         $no = 1;

                    //         $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
                    //         $spreadsheet->setActiveSheetIndex(0)
                    //             ->setCellValue($abjad[0] . $j, $supplier)
                    //             ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                    //             ->setCellValue($abjad[count($header) - 3] . $j, $total)
                    //             ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_toleransi);
                    //         $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                    //         $total = 0;
                    //         $total_sj = 0;
                    //         $total_sisa = 0;
                    //         $total_toleransi = 0;
                    //         $j = $j + 1;
                    //     }
                    // }
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_pp),
                        $row->i_pp,
                        $row->e_nama_group_barang,
                        $row->i_material,
                        $row->e_material_name,
                        $row->e_satuan_name,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_quantity,
                        $row->n_quantity_sj,
                        $row->n_quantity_sisa
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total += $row->n_quantity;
                    $total_sj += $row->n_quantity_sj;
                    $total_sisa += $row->n_quantity_sisa;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $total)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 3] . $j, $total_n_quantity)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_n_quantity_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_n_quantity_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            /* end over budget */

            /* start bukan over budget */
            $spreadsheet->createSheet();
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(1)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN OB / PP (BUKAN OVER BUDGET) DIBATALKAN")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('BUKAN OVER BUDGET');
            $header = [
                '#',
                'TGL. PP',
                'NO. PP',
                'GROUP BARANG',
                'KODE MATERIAL',
                'NAMA MATERIAL',
                'SATUAN',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'QTY PP',
                'QTY OP',
                'SISA PP'
            ];
            $h = 5;
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);

            $supplier = '';
            $j = 6;
            $x = 6;
            $no = 0;
            $total = 0;
            $total_sj = 0;
            $total_sisa = 0;
            $total_toleransi = 0;
            $total_n_quantity = 0;
            $total_n_quantity_sj = 0;
            $total_n_quantity_sisa = 0;
            $query_pp_ob = $this->mmaster->get_pp_ob($date_from, $date_to, $i_supplier, 'notob');
            if ($query_pp_ob->num_rows() > 0) {
                foreach ($query_pp_ob->result() as $row) {
                    $no++;
                    $total_n_quantity += $row->n_quantity;
                    $total_n_quantity_sj += $row->n_quantity_sj;
                    $total_n_quantity_sisa += $row->n_quantity_sisa;
                    // if ($supplier != '') {
                    //     if ($supplier != $row->e_supplier_name) {
                    //         $no = 1;

                    //         $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
                    //         $spreadsheet->setActiveSheetIndex(1)
                    //             ->setCellValue($abjad[0] . $j, $supplier)
                    //             ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                    //             ->setCellValue($abjad[count($header) - 3] . $j, $total)
                    //             ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa)
                    //             ->setCellValue($abjad[count($header) - 1] . $j, $total_toleransi);
                    //         $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                    //         $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
                    //         $total = 0;
                    //         $total_sj = 0;
                    //         $total_sisa = 0;
                    //         $total_toleransi = 0;
                    //         $j = $j + 1;
                    //     }
                    // }
                    $isi = [
                        $no,
                        Date::PHPToExcel($row->d_pp),
                        $row->i_pp,
                        $row->e_nama_group_barang,
                        $row->i_material,
                        $row->e_material_name,
                        $row->e_satuan_name,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        $row->n_quantity,
                        $row->n_quantity_sj,
                        $row->n_quantity_sisa
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                        $spreadsheet->getActiveSheet()->getStyle($abjad[1] . $j . ":" . $abjad[1] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
                    }
                    $supplier = $row->e_supplier_name;
                    $total += $row->n_quantity;
                    $total_sj += $row->n_quantity_sj;
                    $total_sisa += $row->n_quantity_sisa;

                    $j++;
                }
            } else {
                $ada_data = false;
            }
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 5] . $j);
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue($abjad[0] . $j, $supplier)
                ->setCellValue($abjad[count($header) - 4] . $j, "TOTAL")
                ->setCellValue($abjad[count($header) - 3] . $j, $total)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $j = $j + 1;
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[count($header) - 4] . $j);
            $spreadsheet->setActiveSheetIndex(1)
                ->setCellValue($abjad[0] . $j, "TOTAL KESELURUHAN")
                ->setCellValue($abjad[count($header) - 3] . $j, $total_n_quantity)
                ->setCellValue($abjad[count($header) - 2] . $j, $total_n_quantity_sj)
                ->setCellValue($abjad[count($header) - 1] . $j, $total_n_quantity_sisa);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getAlignment()->setWrapText(true);
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            /* end bukan over budget */

            /** End Sheet */
            $nama_file = "Laporan_OB_PP_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_makloon') {
            /** Start Sheet Credit */
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "LAPORAN MAKLOON")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Makloon');
            $h = 7;
            $header = ['#', 'KODE SUPPLIER', 'SUPPLIER', /* 'NO DOKUMEN', 'TGL DOKUMEN', */ 'NO FAKTUR', 'TGL FAKTUR', 'NO SJ SUPPLIER', 'TGL SJ SUPPLIER', 'KODE BARANG', 'LIST BARANG', 'KATEGORI', 'SUB KATEGORI',  'JENIS MAKLOON', 'COA', 'HARGA EXCLUDE (RP)', 'QTY', 'SATUAN', 'TOTAL', 'DISKON', 'DPP', 'PPN', 'PPH', 'HUTANG DAGANG', 'HUTANG DAGANG NETO', /* 'BAHAN BAKU', 'BAHAN PEMBANTU', 'BARANG WIP', 'BIAYA LAINNYA', */ 'STATUS PKP'];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $empat . ":" . $abjad[count($header) - 1] . $empat);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $lima . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 8;
            $x = 8;
            $xx = 0;
            $no = 0;
            $sj = "";

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);
            $query_hutang_dagang = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, 'is_total', true, $i_status);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    /* $bahanbaku = 0;
                    if (
                        strpos(
                            strtolower($row->text_jenis),
                            'bahan baku',
                            0
                        ) != false
                    ) {
                        $bahanbaku = $row->v_total + $row->v_ppn;
                    }
                    $bahanpembantu = 0;
                    if (
                        strpos(
                            strtolower($row->text_jenis),
                            'bahan pembantu',
                            0
                        ) != false
                    ) {
                        $bahanpembantu = $row->v_total + $row->v_ppn;
                    }
                    $wip = 0;
                    if (
                        strpos(
                            strtolower($row->text_jenis),
                            'barang jadi',
                            0
                        ) != false
                    ) {
                        $wip = $row->v_total + $row->v_ppn;
                    }
                    $baranglainnya = 0;
                    if ($row->text_jenis == 'lainnya') {
                        $baranglainnya = $row->v_total + $row->v_ppn;
                    } */
                    $no++;
                    $isi = [
                        $no,
                        $row->i_supplier,
                        $row->e_supplier_name,
                        /*
                        $row->i_document,
                        Date::PHPToExcel($row->d_document),
                        */
                        $row->i_faktur_supplier,
                        Date::PHPToExcel($row->d_faktur_supplier),
                        $row->i_sj_supplier,
                        Date::PHPToExcel($row->d_sj_supplier),
                        $row->kode_barang,
                        $row->list_barang,
                        $row->e_nama_kelompok,
                        $row->e_type_name,
                        $row->e_type_makloon_name,
                        $row->i_coa,
                        $row->v_price_manual,
                        $row->n_quantity,
                        $row->e_satuan_name,
                        (floatval($row->n_quantity) * floatval($row->v_price_manual)) + floatval($row->v_cones_price),
                        0,
                        $row->v_dpp,
                        $row->v_ppn,
                        $row->v_pph,
                        '',
                        '',
                        /* $row->hutang_dagang, */
                        /* $bahanbaku,
                        $bahanpembantu,
                        $wip,
                        $baranglainnya, */
                        $row->status_pkp
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    if ($sj == $row->i_supplier . $row->i_faktur_supplier) {
                        $xx++;
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[20] . ($j - $xx), "=ROUND(SUM(" . $abjad[18] . ($j - $xx) . ":" . $abjad[18] . ($j) . ") * " . ($row->v_tarif_pph / 100) . ", 0)");
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[20] . ($j - $xx) . ":" . $abjad[20] . $j);
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . ($j - $xx), "=ROUND(SUM(" . $abjad[18] . ($j - $xx) . ":" . $abjad[19] . ($j) . "),0)");
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[21] . ($j - $xx) . ":" . $abjad[21] . $j);
                        $spreadsheet->getActiveSheet()->mergeCells($abjad[22] . ($j - $xx) . ":" . $abjad[22] . $j);
                    } else {
                        $xx = 0;
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . $j, "=ROUND(SUM(" . $abjad[18] . $j . ":" . $abjad[19] . $j . "),0)");
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[20] . ($j - $xx), "=ROUND(SUM(" . $abjad[18] . ($j - $xx) . ":" . $abjad[18] . ($j) . ") * " . ($row->v_tarif_pph / 100) . ", 0)");
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[22] . ($j - $xx), "=" . $abjad[21] . ($j - $xx) . "-" . $abjad[20] . ($j));
                    }
                    $sj = $row->i_supplier . $row->i_faktur_supplier;
                    $j++;
                }
            }
            $y = $j - 1;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
            $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY);
            /* $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[8] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DD_MMMM_YYYY); */
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getBorders()->getTop()->setBorderStyle(Border::BORDER_THIN);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $j . ":" . $abjad[13] . $j);
            if ($query->num_rows() > 0) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "GRAND TOTAL")
                    ->setCellValue($abjad[14] . $j, "=SUM(" . $abjad[14] . $x . ":" . $abjad[14] . $y . ")")
                    /* ->setCellValue($abjad[26] . $j, "=SUM(" . $abjad[26] . $x . ":" . $abjad[26] . $y . ")") */
                    ->setCellValue($abjad[16] . $j, "=SUM(" . $abjad[16] . $x . ":" . $abjad[16] . $y . ")")
                    ->setCellValue($abjad[17] . $j, "=SUM(" . $abjad[17] . $x . ":" . $abjad[17] . $y . ")")
                    ->setCellValue($abjad[18] . $j, "=SUM(" . $abjad[18] . $x . ":" . $abjad[18] . $y . ")")
                    ->setCellValue($abjad[19] . $j, "=SUM(" . $abjad[19] . $x . ":" . $abjad[19] . $y . ")")
                    ->setCellValue($abjad[20] . $j, "=SUM(" . $abjad[20] . $x . ":" . $abjad[20] . $y . ")")
                    ->setCellValue($abjad[21] . $j, "=SUM(" . $abjad[21] . $x . ":" . $abjad[21] . $y . ")")
                    ->setCellValue($abjad[22] . $j, "=SUM(" . $abjad[22] . $x . ":" . $abjad[22] . $y . ")")
                    /* ->setCellValue($abjad[23] . $j, "=SUM(" . $abjad[23] . $x . ":" . $abjad[23] . $y . ")")
                    ->setCellValue($abjad[24] . $j, "=SUM(" . $abjad[24] . $x . ":" . $abjad[24] . $y . ")") */
                    /* ->setCellValue($abjad[25] . $j, "=SUM(" . $abjad[25] . $x . ":" . $abjad[25] . $y . ")") */;

                // total hutang dagang
                // $total_hutang_dagang = 0;
                // if ($query_hutang_dagang->num_rows() > 0) {
                //     foreach ($query_hutang_dagang->result() as $row) {
                //         $total_hutang_dagang += (float) $row->hutang_dagang;
                //     }
                // }
                // $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . $j, $total_hutang_dagang);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
            $spreadsheet->getActiveSheet()->getStyle($abjad[13] . $x . ":" . $abjad[13] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[16] . $x . ":" . $abjad[22] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            /** End Sheet Credit */
            $nama_file = "Laporan_Makloon_" . $date_from . "_" . $date_to . ".xlsx";
        } else if ($laporan == 'exp_brgsup') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan Barang Supplier")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Barang Supplier');
            $header = ['#', 'TGL. TERDAFTAR', 'TGL. UPDATE', 'KODE BARANG', 'NAMA BARANG', 'GROUP BARANG', 'KATEGORI BARANG', 'STATUS BARANG', 'STATUS', 'PEMASOK', 'HARGA BARANG'];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->d_entry,
                        $row->d_update,
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->e_nama_group_barang,
                        $row->e_nama_kelompok,
                        $row->e_status_produksi,
                        $row->act,
                        $row->e_supplier_name,
                        $row->v_price
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan Barang Supplier_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_daftar_harga_beli') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan Daftar Harga Beli")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Harga Beli');
            $header = [
                'No',
                'KODE BARANG',
                'NAMA BARANG',
                'WARNA',
                'HARGA BELI',
                'BRAND',
                'KATEGORI BARANG',
                'SUBKATEGORI BARANG',
                'TGL. DAFTAR',
                'STATUS',
                'STATUS BARANG',
                'KODE SUPPLIER',
                'NAMA SUPPLIER',
                'STOK',
                'GROUP SUPPLIER'
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,                               // No
                        $row->i_product_base,              // KODE BARANG
                        $row->e_product_basename,          // NAMA BARANG
                        $row->e_color_name,                // WARNA BARANG
                        number_format($row->v_price),      // HARGA BELI
                        $row->e_brand_name,                // BRAND
                        $row->e_nama_kelompok,             // KATEGORI BARANG
                        $row->e_type_name,                 // SUBKATEGORI BARANG
                        $row->d_product_entry,             // TGL. DAFTAR
                        $row->f_status,                    // STATUS
                        $row->e_status_produksi,           // STATUS BARANG
                        $row->i_supplier,                  // KODE SUPPLIER
                        $row->e_supplier_name,             // NAMA SUPPLIER
                        $row->n_stock,                     // STOK
                        $row->e_supplier_group_name        // GROUP SUPPLIER
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan Daftar Harga Beli_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_realisasi_pembelian') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan Realisasi Pembelian")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Realisasi Pembelian');
            $header = [
                'No',
                'NAMA SUPPLIER',
                'AREA',
                'NO. PERMINTAAN',
                'TGL. PERMINTAAN',
                'NO. PEMBELIAN',
                'TGL. PEMBELIAN',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY PEMBELIAN',
                'NO. PENERIMAAN',
                'TGL. PENERIMAAN',
                'QTY PENERIMAAN'
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $d_document_do = ($row->d_document_do) ? Date::PHPToExcel($row->d_document_do) : '';
                    $no++;
                    $isi = [
                        $no,
                        $row->e_supplier_name,
                        $row->e_area,
                        $row->i_document_sp,
                        Date::PHPToExcel($row->d_document_sp),
                        $row->i_document,
                        Date::PHPToExcel($row->d_document),
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->n_order,
                        $row->i_document_do,
                        $d_document_do,
                        $row->n_deliver,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }

                $y = $j - 1;
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
                $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[11] . $x . ":" . $abjad[11] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                if ($query->num_rows() > 0) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL")
                        ->setCellValue($abjad[9] . $j, "=SUM(" . $abjad[9] . $x . ":" . $abjad[9] . $y . ")")
                        ->setCellValue($abjad[12] . $j, "=SUM(" . $abjad[12] . $x . ":" . $abjad[12] . $y . ")");
                    // $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . $j, $total_hutang_dagang);
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan Realisasi Pembelian_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_op_vs_btb_distributor') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan OP VS BTB DISTRIBUTOR")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('OP VS BTB DIST');
            $header = [
                'No',
                'NO DOKUMEN OP',
                'TGL OP',
                'NO DOKUMEN BTB',
                'TGL BTB (TERIMA PESANAN)',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY OP',
                'QTY BTB',
                'PERSEN PEMENUHAN QTY',
                'SUPPLIER',
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->i_document_op,
                        $row->d_document_op,
                        $row->i_document_btb,
                        $row->d_document_btb,
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->qty_op,
                        $row->qty_btb,
                        $row->persen_pemenuhan_qty,
                        $row->e_supplier_name
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            /** SHEET 2 */
            // $query2 = $this->mmaster->data_export_op_vs_btb_dist($date_from, $date_to, $i_supplier, $i_status);
            // $sheet2 = $spreadsheet->createSheet();
            // $spreadsheet->setActiveSheetIndex(1);
            // $sheet2->setTitle('DETAIL');
            // $sheet2->getDefaultColumnDimension()->setWidth(12);

            // $h = 5;
            // $j = 6;
            // $x = 6;
            // $no = 0;

            // $sheet2->setCellValue("A1", strtoupper($this->session->e_company_name))
            //     ->setCellValue("A2", "LAPORAN OP VS BTB DISTRIBUTOR")
            //     ->setCellValue("A3", "Periode : $date_from s/d $date_to");

            // // Merge judul seperti sheet 1
            // $sheet2->mergeCells($abjad[0] . $satu . ":" . $abjad[9] . $satu);
            // $sheet2->mergeCells($abjad[0] . $dua . ":" . $abjad[9] . $dua);
            // $sheet2->mergeCells($abjad[0] . $tiga . ":" . $abjad[9] . $tiga);

            // // Style header (sama seperti sheet 1)
            // $header2 = [
            //     'No',
            //     'NO DOKUMEN OP',
            //     'TGL OP',
            //     'NO DOKUMEN BTB',
            //     'TGL BTB (TERIMA PESANAN)',
            //     'KODE BARANG',
            //     'NAMA BARANG',
            //     'QTY OP',
            //     'QTY BTB',
            //     'PEMENUHAN %',
            //     'SUPPLIER',
            // ];

            // $sheet2->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header2) - 1] . $lima);
            // $sheet2->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header2) - 1] . $satu);
            // $sheet2->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header2) - 1] . $dua);
            // $sheet2->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header2) - 1] . $tiga);
            // $sheet2->freezePane($abjad[0] . ($h + 1));
            // for ($i = 0; $i < count($header2); $i++) {
            //     $spreadsheet->setActiveSheetIndex(1)->setCellValue($abjad[$i] . $h, $header2[$i]);
            // }
            // $sheet2->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h);
            // $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            // $sheet2->getStyle($abjad[0] . $h . ":" . $abjad[count($header2) - 1] . $h)->getAlignment()->setWrapText(true);

            // // === ISI DATA ===
            // if ($query2->num_rows() > 0) {
            //     $data = $query2->result();

            //     // Grup berdasarkan i_document_op + d_document_op + i_product_base
            //     $grouped = [];
            //     foreach ($data as $row) {
            //         $key = $row->i_document_op . '|' . $row->d_document_op . '|' . $row->i_product_base;
            //         $grouped[$key][] = $row;
            //     }

            //     foreach ($grouped as $rows) {
            //         $rowspan = count($rows);
            //         $startRow = $j;
            //         $no++;

            //         $total_btb = array_sum(array_map(fn($r) => $r->qty_btb, $rows));
            //         $qty_op = $rows[0]->qty_op;
            //         $persen = ($qty_op > 0) ? $total_btb / $qty_op : 0;

            //         foreach ($rows as $index => $r) {
            //             $isi = [
            //                 $no,
            //                 $r->i_document_op,
            //                 $r->d_document_op,
            //                 $r->i_document_btb,
            //                 $r->d_document_btb,
            //                 $r->i_product_base,
            //                 $r->e_product_basename,
            //                 $r->qty_op,
            //                 $r->qty_btb,
            //                 ($index == 0 ? $persen : null),
            //                 $r->e_supplier_name,
            //             ];

            //             for ($i = 0; $i < count($isi); $i++) {
            //                 $sheet2->setCellValue($abjad[$i] . $j, $isi[$i]);
            //             }

            //             if ($index == 0) {
            //                 $sheet2->getStyle($abjad[9] . $j)
            //                     ->getNumberFormat()
            //                     ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_PERCENTAGE_00);
            //             }

            //             $j++;
            //         }

            //         $endRow = $j - 1;
            //         if ($rowspan > 1) {
            //             // Merge kolom sama
            //             $sheet2->mergeCells("B{$startRow}:B{$endRow}"); // i_document_op
            //             $sheet2->mergeCells("C{$startRow}:C{$endRow}"); // d_document_op
            //             $sheet2->mergeCells("F{$startRow}:F{$endRow}"); // kode barang
            //             $sheet2->mergeCells("G{$startRow}:G{$endRow}"); // nama barang
            //             $sheet2->mergeCells("H{$startRow}:H{$endRow}"); // qty_op
            //             $sheet2->mergeCells("J{$startRow}:J{$endRow}"); // % pemenuhan
            //             $sheet2->mergeCells("K{$startRow}:K{$endRow}"); // supplier
            //             $sheet2->mergeCells("A{$startRow}:A{$endRow}"); // No
            //             $sheet2->getStyle("A{$startRow}:K{$endRow}")
            //                 ->getAlignment()
            //                 ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            //         }
            //     }
            // }

            /** End Sheet */
            $nama_file = "Laporan OP VS BTB DISTRIBUTOR_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_realisasi_pembelian') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan Realisasi Pembelian")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Realisasi Pembelian');
            $header = [
                'No',
                'NAMA SUPPLIER',
                'AREA',
                'NO. PERMINTAAN',
                'TGL. PERMINTAAN',
                'NO. PEMBELIAN',
                'TGL. PEMBELIAN',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY PEMBELIAN',
                'NO. PENERIMAAN',
                'TGL. PENERIMAAN',
                'QTY PENERIMAAN'
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $d_document_do = ($row->d_document_do) ? Date::PHPToExcel($row->d_document_do) : '';
                    $no++;
                    $isi = [
                        $no,
                        $row->e_supplier_name,
                        $row->e_area,
                        $row->i_document_sp,
                        Date::PHPToExcel($row->d_document_sp),
                        $row->i_document,
                        Date::PHPToExcel($row->d_document),
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->n_order,
                        $row->i_document_do,
                        $d_document_do,
                        $row->n_deliver,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }

                $y = $j - 1;
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
                $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[11] . $x . ":" . $abjad[11] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                if ($query->num_rows() > 0) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL")
                        ->setCellValue($abjad[9] . $j, "=SUM(" . $abjad[9] . $x . ":" . $abjad[9] . $y . ")")
                        ->setCellValue($abjad[12] . $j, "=SUM(" . $abjad[12] . $x . ":" . $abjad[12] . $y . ")");
                    // $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . $j, $total_hutang_dagang);
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan Realisasi Pembelian_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_daftar_barang') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan Daftar Barang")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Daftar Barang');
            $header = [
                'NO',
                'TGL DAFTAR',
                'KODE BARANG',
                'NAMA BARANG',
                'KELOMPOK BARANG',
                'KATEGORI BARANG',
                'SERI BARANG',
                'MOTIF/WARNA BARANG',
                'STATUS BARANG',
                'STATUS SELLABLE',
                'STATUS BUYABLE',
                'PARETO',
                'STATUS'
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->d_daftar,
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->e_nama_group_barang,
                        $row->e_nama_kelompok,
                        $row->e_style_name,
                        $row->e_color_name,
                        $row->e_status_produksi,
                        $row->f_sellable,
                        $row->f_buyable,
                        $row->f_pareto,
                        $row->f_status
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A$j:M$j");
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan Daftar Barang_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_pembelian_detail') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan Pembelian Detail")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Pembelian Detail');
            $header = [
                'NO',
                'NAMA SUPPLIER',
                'NO. ORDER',
                'NO. SJ BTB',
                'TGL. SJ BTB',
                'NO. SJ SUPPLIER',
                'TGL. SJ SUPPLIER',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY',
                'HARGA',
                'TOTAL',
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $d_do = ($row->d_do) ? Date::PHPToExcel($row->d_do) : '';
                    $d_btb = ($row->d_btb) ? Date::PHPToExcel($row->d_btb) : '';
                    $no++;
                    $isi = [
                        $no,
                        $row->e_supplier_name,
                        $row->i_op,
                        $row->i_btb,
                        $d_btb,
                        $row->i_do,
                        $d_do,
                        $row->i_product,
                        $row->e_product_name,
                        $row->n_do,
                        $row->v_price,
                        $row->v_do
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }

                $y = $j - 1;
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
                $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[10] . $x . ":" . $abjad[11] . $y)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                if ($query->num_rows() > 0) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL")
                        ->setCellValue($abjad[9] . $j, "=SUM(" . $abjad[9] . $x . ":" . $abjad[9] . $y . ")")
                        ->setCellValue($abjad[11] . $j, "=SUM(" . $abjad[11] . $x . ":" . $abjad[11] . $y . ")");
                    // $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . $j, $total_hutang_dagang);
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
                $spreadsheet->getActiveSheet()->getStyle($abjad[10] . $j . ":" . $abjad[11] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan Pembelian Detail_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_op_vs_do') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan OP vs DO")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('OP vs DO');
            $header = [
                'NO',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY OP',
                'TOTAL',
                'QTY DO',
                'TOTAL',
                'PERSEN QTY',
                'PERSEN RP',
                'SUPPLIER',
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->i_product,
                        $row->e_product_name,
                        $row->n_op,
                        $row->v_op,
                        $row->n_do,
                        $row->v_do,
                        $row->persen / 100,
                        $row->persen / 100,
                        $row->e_supplier_name,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }

                $y = $j - 1;
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
                if ($query->num_rows() > 0) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[0] . $j, "TOTAL")
                        ->setCellValue($abjad[3] . $j, "=SUM(" . $abjad[3] . $x . ":" . $abjad[3] . $y . ")")
                        ->setCellValue($abjad[4] . $j, "=SUM(" . $abjad[4] . $x . ":" . $abjad[4] . $y . ")")
                        ->setCellValue($abjad[5] . $j, "=SUM(" . $abjad[5] . $x . ":" . $abjad[5] . $y . ")")
                        ->setCellValue($abjad[6] . $j, "=SUM(" . $abjad[6] . $x . ":" . $abjad[6] . $y . ")");
                    // $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . $j, $total_hutang_dagang);
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()->getStyle($abjad[7] . $x . ":" . $abjad[8] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan OP_vs_DO_" . $date_from . "_" . $date_to . ".xls";
        } else if ($laporan == 'exp_rincian_pembelian') {
            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "Laporan Rincian Pembelian")
                ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Rincian Pembelian');
            $header = [
                'NO',
                'NO. FAKTUR SUPPLIER',
                'TGL. FAKTUR SUPPLIER',
                'NO. BTB',
                'TGL. BTB',
                'NO. SJ SUPPLIER',
                'TGL. SJ SUPPLIER',
                'NAMA SUPPLIER',
                'KODE BARANG',
                'NAMA BARANG',
                'QTY',
                'HARGA',
                'JUMLAH',
                'DISKON',
                'NILAI SETELAH DISKON',
                'DPP LAIN',
                'PPN',
                'TOTAL',
            ];

            $h = 5;
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 6;
            $x = 6;
            $no = 0;

            $query  = $this->mmaster->data('', null, null, $date_from, $date_to, $i_supplier, $laporan, null, true, $i_status);

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $d_sj_supplier = ($row->d_sj_supplier) ? Date::PHPToExcel($row->d_sj_supplier) : '';
                    $d_nota_supplier = ($row->d_nota_supplier) ? Date::PHPToExcel($row->d_nota_supplier) : '';
                    $d_btb = ($row->d_btb) ? Date::PHPToExcel($row->d_btb) : '';
                    $no++;
                    $isi = [
                        $no,
                        $row->i_nota_supplier,
                        $d_nota_supplier,
                        $row->i_btb,
                        $d_btb,
                        $row->i_sj_supplier,
                        $d_sj_supplier,
                        $row->e_supplier_name,
                        $row->i_product,
                        $row->e_product_name,
                        $row->n_qty,
                        $row->v_price,
                        $row->v_subtotal,
                        $row->v_discount,
                        $row->v_dpp,
                        $row->v_dpp_lain,
                        $row->v_ppn,
                        $row->v_netto,
                    ];

                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                    }
                    $j++;
                }

                $y = $j - 1;
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $x . ":" . $abjad[count($header) - 1] . $y);
                if ($query->num_rows() > 0) {
                    $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[9] . $j, "TOTAL")
                        ->setCellValue($abjad[10] . $j, "=SUM(" . $abjad[10] . $x . ":" . $abjad[10] . $y . ")")
                        ->setCellValue($abjad[16] . $j, "=SUM(" . $abjad[16] . $x . ":" . $abjad[16] . $y . ")")
                        ->setCellValue($abjad[17] . $j, "=SUM(" . $abjad[17] . $x . ":" . $abjad[17] . $y . ")")
                        ->setCellValue($abjad[12] . $j, "=SUM(" . $abjad[12] . $x . ":" . $abjad[12] . $y . ")")
                        ->setCellValue($abjad[13] . $j, "=SUM(" . $abjad[13] . $x . ":" . $abjad[13] . $y . ")")
                        ->setCellValue($abjad[14] . $j, "=SUM(" . $abjad[14] . $x . ":" . $abjad[14] . $y . ")")
                        ->setCellValue($abjad[15] . $j, "=SUM(" . $abjad[15] . $x . ":" . $abjad[15] . $y . ")");
                    // $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[21] . $j, $total_hutang_dagang);
                }
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                $spreadsheet->getActiveSheet()->getStyle($abjad[11] . $x . ":" . $abjad[17] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_CURRENCY_IDR);
                $spreadsheet->getActiveSheet()->getStyle($abjad[2] . $x . ":" . $abjad[2] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[4] . $x . ":" . $abjad[4] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $spreadsheet->getActiveSheet()->getStyle($abjad[6] . $x . ":" . $abjad[6] . $j)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
            } else {
                $ada_data = false;
            }

            /** End Sheet */
            $nama_file = "Laporan Rincian_Pembelian_" . $date_from . "_" . $date_to . ".xls";
        }

        $writer = new Xlsx($spreadsheet);

        /* var_dump($nama_file);
        die; */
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

    public function view_laporan()
    {
        /** Parameter */
        $date_from = formatYmd($this->input->get('date_from'));
        $date_to = formatYmd($this->input->get('date_to'));
        $i_supplier = $this->input->get('i_supplier');
        $laporan = $this->input->get('laporan');
        $title = replace_space($this->input->get('title'));
        $i_status = $this->input->get('check');
        /** End Parameter */
        /** Query Data */
        /* if ($laporan == 'exp_pembelian') {
            $query = $this->mmaster->get_laporan_pembelian_credit($date_from, $date_to, $check, $i_supplier)->result();
        } elseif ($laporan == 'exp_kartu') {
            $query = $this->mmaster->get_kartu_hutang($date_from, $date_to, $i_supplier, $check)->result();
        } elseif ($laporan == 'exp_opname') {
            $query = $this->mmaster->get_laporan_opname_hutang($date_from, $date_to, $check)->result();
        } elseif ($laporan == 'exp_rekapitulasi') {
            $query = $this->mmaster->get_rekapitulasi($date_from, $date_to, $check)->result();
        } elseif ($laporan == 'exp_buku') {
            $query = $this->mmaster->get_rekapitulasi_buku($date_from, $date_to, $check)->result();
        } elseif ($laporan == 'exp_opvsbtb') {
            $query = $this->mmaster->get_op_vs_btb($date_from, $date_to, $i_supplier)->result();
        } elseif ($laporan == 'exp_budgeting_realisasi') {
            $query = $this->mmaster->get_budgeting_realisasi($date_from, $date_to)->result();
        } elseif ($laporan == 'exp_btb_faktur') {
            $query = $this->mmaster->get_btb_vs_faktur($date_from, $date_to, $i_supplier)->result();
        } elseif ($laporan == 'exp_rekap_supplier') {
            $query = $this->mmaster->get_rekap_persupplier($date_from, $date_to)->result();
        } elseif ($laporan == 'exp_btb_dan_faktur') {
            $query = $this->mmaster->get_btb($date_from, $date_to, $i_supplier)->result();
            // $query_faktur = $this->mmaster->get_faktur($date_from, $date_to, $i_supplier)->result();
        } elseif ($laporan == 'exp_per_kategori') {
            $query = $this->mmaster->get_kategori($date_from, $date_to)->result();
        } elseif ($laporan == 'exp_pp') {
            $query = $this->mmaster->get_pp($date_from, $date_to)->result();
        } */
        $response =  array(
            'folder'    => $this->global['folder'],
            /* 'data'      => $query, */
            'laporan'   => $laporan,
            'title'     => $title,
            'd_from'    => $date_from,
            'd_to'      => $date_to,
            'i_supplier' => $i_supplier,
            'i_status' => $i_status,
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
        $i_supplier = $this->input->get('i_supplier');
        $laporan = $this->input->get('laporan');
        $type = $this->input->get('type');
        $i_status = decrypt_url($this->input->get('i_status'));
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $i_supplier, $laporan, $type, false, $i_status)->num_rows();
        $query  = $this->mmaster->data($search, $offset, $limit, $date_from, $date_to, $i_supplier, $laporan, $type, true, $i_status);
        $detail = [];
        if ($query->num_rows() > 0) {
            $no = 0;
            if ($laporan == 'exp_pembelian') {
                foreach ($query->result() as $key) {
                    $no++;
                    $bahanbaku = 0;
                    if ($key->i_coa == '510-10100') {
                        // $bahanbaku = $key->dpp + $key->ppn;
                        $bahanbaku = $key->v_total;
                    }
                    $bahanpembantu = 0;
                    if ($key->i_coa == '510-10200') {
                        // $bahanpembantu = $key->dpp + $key->ppn;
                        $bahanpembantu = $key->v_total;
                    }
                    $wip = 0;
                    if ($key->i_coa == '510-10400') {
                        // $wip = $key->dpp + $key->ppn;
                        $wip = $key->v_total;
                    }
                    $bj = 0;
                    if ($key->i_coa == '510-10300') {
                        // $bj = $key->dpp + $key->ppn;
                        $bj = $key->v_total;
                    }
                    $detail[] = array(
                        'id'                => $no,
                        'i_supplier'        => $key->i_supplier,
                        'e_supplier_name'   => $key->e_supplier_name,
                        'i_sj_supplier'     => $key->i_sj_supplier,
                        'd_sj_supplier'     => $key->d_sj_supplier,
                        'i_faktur_supplier' => $key->i_faktur_supplier,
                        'd_faktur_supplier' => $key->d_faktur_supplier,
                        'i_material'        => $key->i_material,
                        'e_material_name'   => $key->e_material_name,
                        'e_nama_kelompok'   => $key->e_nama_kelompok,
                        'e_type_name'       => $key->e_type_name,
                        'i_coa'             => $key->i_coa,
                        'v_price'           => formatRoundOrInt($key->v_price),
                        'n_quantity'        => formatRoundOrInt($key->n_quantity),
                        'e_satuan_name'     => $key->e_satuan_name,
                        'v_price_konversi'  => formatRoundOrInt($key->v_price_konversi),
                        'n_quantity_konversi' => formatRoundOrInt($key->n_quantity_konversi),
                        'e_satuan_name_konversi' => $key->e_satuan_name_konversi,
                        'total'             => formatRoundOrInt($key->total),
                        'discount'          => formatRoundOrInt($key->discount),
                        'dpp'               => formatRoundOrInt($key->dpp),
                        'ppn'               => formatRoundOrInt($key->ppn),
                        'hutang_dagang'     => formatRoundOrInt($key->hutang_dagang),
                        'bahan_baku'        => formatRoundOrInt($bahanbaku),
                        'bahan_pembantu'    => formatRoundOrInt($bahanpembantu),
                        'wip'               => formatRoundOrInt($wip),
                        'bj'               => formatRoundOrInt($bj),
                        'lainnaya'          => 0,
                        'status_pkp'          => $key->status_pkp,
                    );
                }
            } elseif ($laporan == 'exp_kartu') {
                $t_saldo_awal = 0;
                $t_alokasi = 0;
                $t_alokasi_pph = 0;
                $t_dn = 0;
                $t_pembulatan_1 = 0;
                $t_pembelian = 0;
                $t_cn = 0;
                $t_pembulatan_2 = 0;
                $t_saldo_akhir = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id'                => $no,
                        'e_supplier_name'   => $key->e_supplier_name,
                        'i_faktur_supplier' => $key->i_faktur_supplier,
                        'd_faktur_supplier' => ($key->d_faktur_supplier == null) ? '-' : date('d-m-Y', strtotime($key->d_faktur_supplier)),
                        'v_saldo_awal'      => number_format($key->v_saldo_awal),
                        'v_pelunasan'       => number_format($key->v_alokasi),
                        'v_dn'              => number_format($key->v_retur),
                        'v_pembulatan_1'    => number_format(0),
                        'v_pembelian'       => number_format($key->v_pembelian_all),
                        'v_cn'              => number_format(0),
                        'v_pembulatan_2'    => number_format(0),
                        'v_alokasi_pph'       => number_format($key->v_alokasi_pph),
                        'v_saldo_akhir'     => number_format($key->belance),
                    );

                    $t_saldo_awal += $key->v_saldo_awal;
                    $t_alokasi += $key->v_alokasi;
                    $t_alokasi_pph += $key->v_alokasi_pph;
                    $t_dn += $key->v_retur;
                    $t_pembulatan_1 += 0;
                    $t_pembelian += $key->v_pembelian_all;
                    $t_cn += 0;
                    $t_pembulatan_2 += 0;
                    $t_saldo_akhir += $key->v_saldo_awal - $key->v_alokasi + $key->v_alokasi_pph + $key->v_pembelian_all - $key->v_retur;
                }

                $total = array(
                    'id'                => "#",
                    'e_supplier_name'   => '',
                    'i_faktur_supplier' => '',
                    'd_faktur_supplier' => '',
                    'v_saldo_awal'      => number_format($t_saldo_awal),
                    'v_pelunasan'       => number_format($t_alokasi),
                    'v_dn'              => number_format($t_dn),
                    'v_pembulatan_1'    => number_format($t_pembulatan_1),
                    'v_pembelian'       => number_format($t_pembelian),
                    'v_cn'              => number_format($t_cn),
                    'v_pembulatan_2'    => number_format($t_pembulatan_2),
                    'v_alokasi_pph'       => number_format($t_alokasi_pph),
                    'v_saldo_akhir'     => number_format($t_saldo_akhir),
                );

                array_unshift($detail, $total);
            } elseif ($laporan == 'exp_opname') {
                $supplier = '';
                $total = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($supplier != $key->e_supplier_name && $supplier != '') {
                        $no = 1;
                        $detail[] = array(
                            'id'                => '',
                            'i_faktur_supplier' => '',
                            'd_faktur_supplier' => '',
                            'n_top' => '',
                            'd_jatuh_tempo' => '',
                            'i_sj_supplier' => '',
                            'i_supplier' => '',
                            'e_supplier_name' => '',
                            'e_supplier_group_name' => '',
                            'v_sisa' => '<b>TOTAL</b>',
                            'v_total' => '<b>' . number_format($total) . '</b>',
                        );
                        $total = 0;
                    }
                    $supplier = $key->e_supplier_name;
                    $total += $key->v_sisa;
                    $detail[] = array(
                        'id' => $no,
                        'i_faktur_supplier' => $key->i_faktur_supplier,
                        'd_faktur_supplier' => $key->d_faktur_supplier,
                        'n_top' => $key->n_top,
                        'd_jatuh_tempo' => $key->d_jatuh_tempo,
                        'i_sj_supplier' => $key->i_sj_supplier,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'e_supplier_group_name' => $key->e_supplier_group_name,
                        'v_sisa' => number_format($key->v_sisa),
                        'v_total' => ''
                    );
                }
                $detail[] = array(
                    'id'                => '',
                    'i_faktur_supplier' => '',
                    'd_faktur_supplier' => '',
                    'n_top' => '',
                    'd_jatuh_tempo' => '',
                    'i_sj_supplier' => '',
                    'i_supplier' => '',
                    'e_supplier_name' => '',
                    'e_supplier_group_name' => '',
                    'v_sisa' => '<b>TOTAL</b>',
                    'v_total' => '<b>' . number_format($total) . '</b>',
                );
            } elseif ($laporan == 'exp_rekapitulasi') {
                $v_saldo_awal = 0;
                $v_pembelian = 0;
                $v_pembelian_lain = 0;
                $v_pembelian_makloon = 0;
                $v_retur = 0;
                $v_pelunasan = 0;
                $v_cn = 0;
                $v_pembulatan = 0;
                $v_alokasi_pph = 0;
                $v_saldo_akhir = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $v_saldo_awal += $key->saldo_awal;
                    $v_pembelian += $key->pembelian;
                    $v_pembelian_lain += $key->pembelian_lain;
                    $v_pembelian_makloon += $key->pembelian_makloon;
                    $v_retur += $key->retur;
                    $v_pelunasan += $key->pelunasan;
                    $v_cn += $key->cn;
                    $v_pembulatan += $key->pembulatan;
                    $v_alokasi_pph += $key->alokasi_pph;
                    $v_saldo_akhir += $key->saldo_akhir;
                    $detail[] = array(
                        'id' => $no,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'v_saldo_awal' => number_format($key->saldo_awal),
                        'v_pembelian' => number_format($key->pembelian),
                        'v_pembelian_lain' => number_format($key->pembelian_lain),
                        'v_pembelian_makloon' => number_format($key->pembelian_makloon),
                        'v_retur' => number_format($key->retur),
                        'v_pelunasan' => number_format($key->pelunasan),
                        'v_cn' => number_format($key->cn),
                        'v_pembulatan' => number_format($key->pembulatan),
                        'v_alokasi_pph' => number_format($key->alokasi_pph),
                        'v_saldo_akhir' => number_format($key->saldo_akhir),
                    );
                }
                $total = [
                    'id' => '',
                    'i_supplier' => '',
                    'e_supplier_name' => '<b>TOTAL</b>',
                    'v_saldo_awal' => '<b>' . number_format($v_saldo_awal) . '</b>',
                    'v_pembelian' => '<b>' . number_format($v_pembelian) . '</b>',
                    'v_pembelian_lain' => '<b>' . number_format($v_pembelian_lain) . '</b>',
                    'v_pembelian_makloon' => '<b>' . number_format($v_pembelian_makloon) . '</b>',
                    'v_retur' => '<b>' . number_format($v_retur) . '</b>',
                    'v_pelunasan' => '<b>' . number_format($v_pelunasan) . '</b>',
                    'v_cn' => '<b>' . number_format($v_cn) . '</b>',
                    'v_pembulatan' => '<b>' . number_format($v_pembulatan) . '</b>',
                    'v_alokasi_pph' => '<b>' . number_format($v_alokasi_pph) . '</b>',
                    'v_saldo_akhir' => '<b>' . number_format($v_saldo_akhir) . '</b>',
                ];
                array_unshift($detail, $total);
            } elseif ($laporan == 'exp_buku') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'e_supplier_name' => $key->e_supplier_name,
                        'coa' => $key->coa,
                        'v_ap' => number_format($key->ap),
                        'v_dpp' => number_format($key->dpp),
                        'v_ppn' => number_format($key->ppn),
                        'v_retur' => number_format($key->retur),
                        'v_pph21' => number_format($key->pph21),
                        'v_pph23' => number_format($key->pph23),
                        'v_skb' => number_format($key->skb),
                        'v_total' => number_format($key->total_hutang),
                    );
                }
            } elseif ($laporan == 'exp_opvsbtb') {
                $supplier = '';
                $total = 0;
                $total_sj = 0;
                $total_sisa = 0;
                $total_toleransi = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($supplier != $key->e_supplier_name && $supplier != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'd_pp' => '',
                            'i_pp' => '',
                            'd_op' => '',
                            'i_op' => '',
                            'd_sj_supplier' => '',
                            'i_sj_supplier' => '',
                            'd_btb' => '',
                            'i_btb' => '',
                            'i_supplier' => '',
                            'e_supplier_name' => '',
                            'e_remark' => '',
                            'i_material' => '',
                            'e_material_name' => "<b>$supplier</b>",
                            'e_nama_group_barang' => "",
                            'e_satuan_name' => '<b>TOTAL</b>',
                            'n_quantity' => '<b>' . number_format($total) . '</b>',
                            'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                            'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                            'n_toleransi' => '<b>' . number_format($total_toleransi) . '</b>',
                        );
                        $total = 0;
                        $total_sj = 0;
                        $total_sisa = 0;
                        $total_toleransi = 0;
                    }
                    $supplier = $key->e_supplier_name;
                    $total += $key->n_quantity;
                    $total_sj += $key->n_quantity_sj;
                    $total_sisa += $key->n_quantity_sisa;
                    $total_toleransi += $key->n_toleransi;
                    $detail[] = array(
                        'id' => $no,
                        'd_pp' => $key->d_pp,
                        'i_pp' => $key->i_pp,
                        'd_op' => $key->d_op,
                        'i_op' => $key->i_op,
                        'd_sj_supplier' => $key->d_sj_supplier,
                        'i_sj_supplier' => $key->i_sj_supplier,
                        'd_btb' => $key->d_btb,
                        'i_btb' => $key->i_btb,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'e_remark' => $key->e_remark,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_nama_group_barang' => $key->e_nama_group_barang,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_quantity' => $key->n_quantity,
                        'n_quantity_sj' => $key->n_quantity_sj,
                        'n_quantity_sisa' => $key->n_quantity_sisa,
                        'n_toleransi' => $key->n_toleransi,
                    );
                }
                $detail[] = array(
                    'id' => '',
                    'd_pp' => '',
                    'i_pp' => '',
                    'd_op' => '',
                    'i_op' => '',
                    'd_sj_supplier' => '',
                    'i_sj_supplier' => '',
                    'e_remark' => "",
                    'i_material' => '',
                    'e_material_name' => "<b>$supplier</b>",
                    'e_nama_group_barang' => "",
                    'e_satuan_name' => '<b>TOTAL</b>',
                    'n_quantity' => '<b>' . number_format($total) . '</b>',
                    'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                    'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                    'n_toleransi' => '<b>' . number_format($total_toleransi) . '</b>',
                );
            } elseif ($laporan == 'exp_omvsbtm') {
                $supplier = '';
                $total_price = 0;
                $total = 0;
                $total_sj = 0;
                $total_sisa = 0;
                // $total_toleransi = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($supplier != $key->e_supplier_name && $supplier != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'd_om' => '',
                            'i_om' => '',
                            'd_btm' => '',
                            'i_btm' => '',
                            'd_sj' => '',
                            'i_sj' => '',
                            'i_supplier' => '',
                            'e_supplier_name' => '',
                            'e_remark' => "",
                            'i_material' => '',
                            'e_material_name' => "",
                            'e_color_name' => "",
                            'e_size_name' => "<b>$supplier</b>",
                            'e_nama_group_barang' => "",
                            'e_satuan_name' => '<b>TOTAL</b>',
                            'v_price_manual' => '<b> Rp. ' . number_format($total_price) . '</b>',
                            'n_quantity' => '<b>' . number_format($total) . '</b>',
                            'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                            'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                            // 'n_toleransi' => '<b>' . number_format($total_toleransi) . '</b>',
                        );
                        $total_price = 0;
                        $total = 0;
                        $total_sj = 0;
                        $total_sisa = 0;
                        $total_toleransi = 0;
                    }
                    $supplier = $key->e_supplier_name;
                    $total_price += $key->v_price_manual;
                    $total += $key->qty_om;
                    $total_sj += $key->qty_btm;
                    $total_sisa += $key->sisa_om;
                    // $total_toleransi += $key->n_toleransi;
                    $detail[] = array(
                        'id' => $no,
                        'd_om' => $key->d_document_om,
                        'i_om' => $key->i_document_om,
                        'd_btm' => $key->d_document_btm,
                        'i_btm' => $key->i_document_btm,
                        'd_sj' => $key->d_document_sj,
                        'i_sj' => $key->i_document_sj,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'e_remark' => $key->e_remark,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'e_color_name' => $key->e_color_name,
                        'e_size_name' => $key->e_size_name,
                        'e_nama_group_barang' => $key->e_nama_group_barang,
                        'e_satuan_name' => $key->e_satuan_name,
                        'v_price_manual' => 'Rp.' . number_format($key->v_price_manual),
                        'n_quantity' => formatRoundOrInt($key->qty_om, 2),
                        'n_quantity_sj' => formatRoundOrInt($key->qty_btm, 2),
                        'n_quantity_sisa' => formatRoundOrInt($key->sisa_om, 2),
                        // 'n_toleransi' => $key->n_toleransi,
                    );
                }
                $detail[] = array(
                    'id' => '',
                    'd_om' => '',
                    'i_om' => '',
                    'd_sj' => '',
                    'i_sj' => '',
                    'i_supplier' => '',
                    'e_supplier_name' => '',
                    'e_remark' => '',
                    'i_material' => '',
                    'e_material_name' => "",
                    'e_color_name' => "",
                    'e_size_name' => "<b>$supplier</b>",
                    'e_nama_group_barang' => "",
                    'e_satuan_name' => '<b>TOTAL</b>',
                    'v_price_manual' => '<b> Rp. ' . number_format($total_price) . '</b>',
                    'n_quantity' => '<b>' . number_format($total) . '</b>',
                    'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                    'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                    // 'n_toleransi' => '<b>' . number_format($total_toleransi) . '</b>',
                );
            } elseif ($laporan == 'exp_btb_faktur') {
                $supplier = '';
                $total_btb = 0;
                $total_nota = 0;
                $total_v_price = 0;
                $total_v_dpp = 0;
                $total_v_ppn = 0;
                $total_v_total = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($supplier != $key->e_supplier_name && $supplier != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'd_btb' => '',
                            'i_btb' => '',
                            'i_sj_supplier' => '',
                            'i_supplier' => '',
                            'e_supplier_name' => '',
                            'd_nota' => '',
                            'i_nota' => "",
                            'i_material' => '',
                            'e_material_name' => "<b>$supplier</b>",
                            'e_nama_group_barang' => "",
                            'e_satuan_name' => '<b>TOTAL</b>',
                            'n_quantity_btb' => '<b>' . number_format($total_btb) . '</b>',
                            'n_quantity_nota' => '<b>' . number_format($total_nota) . '</b>',
                            'v_price' => '<b>' . number_format($total_v_price) . '</b>',
                            'v_dpp' => '<b>' . number_format($total_v_dpp) . '</b>',
                            'v_ppn' => '<b>' . number_format($total_v_ppn) . '</b>',
                            'v_total' => '<b>' . number_format($total_v_total) . '</b>',
                        );
                        $total_btb = 0;
                        $total_nota = 0;
                        $total_v_price = 0;
                        $total_v_dpp = 0;
                        $total_v_ppn = 0;
                        $total_v_total = 0;
                    }
                    $supplier = $key->e_supplier_name;
                    $total_btb += $key->n_quantity_btb;
                    $total_nota += $key->n_quantity_nota;
                    $total_v_price += $key->v_price;
                    $total_v_dpp += $key->v_dpp;
                    $total_v_ppn += $key->v_ppn;
                    $total_v_total += $key->v_total;
                    $detail[] = array(
                        'id' => $no,
                        'd_btb' => $key->d_btb,
                        'i_btb' => $key->i_btb,
                        'i_sj_supplier' => $key->i_sj_supplier,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'd_nota' => $key->d_nota,
                        'i_nota' => $key->i_nota,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_nama_group_barang' => $key->e_nama_group_barang,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_quantity_btb' => number_format($key->n_quantity_btb),
                        'n_quantity_nota' => number_format($key->n_quantity_nota),
                        'v_price' => '<b>' . number_format($key->v_price) . '</b>',
                        'v_dpp' => '<b>' . number_format($key->v_dpp) . '</b>',
                        'v_ppn' => '<b>' . number_format($key->v_ppn) . '</b>',
                        'v_total' => '<b>' . number_format($key->v_total) . '</b>',
                    );
                }
                $detail[] = array(
                    'id' => '',
                    'd_btb' => '',
                    'i_btb' => '',
                    'i_sj_supplier' => '',
                    'i_supplier' => '',
                    'e_supplier_name' => '',
                    'd_nota' => '',
                    'i_nota' => "",
                    'i_material' => '',
                    'e_material_name' => "<b>$supplier</b>",
                    'e_nama_group_barang' => "",
                    'e_satuan_name' => '<b>TOTAL</b>',
                    'n_quantity_btb' => '<b>' . number_format($total_btb) . '</b>',
                    'n_quantity_nota' => '<b>' . number_format($total_nota) . '</b>',
                    'v_price' => '<b>' . number_format($total_v_price) . '</b>',
                    'v_dpp' => '<b>' . number_format($total_v_dpp) . '</b>',
                    'v_ppn' => '<b>' . number_format($total_v_ppn) . '</b>',
                    'v_total' => '<b>' . number_format($total_v_total) . '</b>',
                );
            } elseif ($laporan == 'exp_rekap_supplier') {
                $group = '';
                $total = 0;
                $v_dpp = 0;
                $v_ppn = 0;

                foreach ($query->result() as $key) {
                    $no++;
                    if ($group != $key->e_supplier_group_name && $group != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'i_supplier' => "<b>$group</b>",
                            'e_supplier_name' => '',
                            'e_supplier_group_name' => "<b>TOTAL</b>",
                            'v_dpp' => '<b>' . number_format($v_dpp) . '</b>',
                            'v_ppn' => '<b>' . number_format($v_ppn) . '</b>',
                            'v_total' => '<b>' . number_format($total) . '</b>',
                        );
                        $total = 0;
                    }
                    $group = $key->e_supplier_group_name;
                    $total += $key->v_total;
                    $v_dpp += $key->v_dpp;
                    $v_ppn += $key->v_ppn;
                    $detail[] = array(
                        'id' => $no,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'e_supplier_group_name' => $key->e_supplier_group_name,
                        'v_dpp' => number_format($key->v_dpp),
                        'v_ppn' => number_format($key->v_ppn),
                        'v_total' => number_format($key->v_total),
                    );
                }
                $detail[] = array(
                    'id' => '',
                    'i_supplier' => "<b>$group</b>",
                    'e_supplier_name' => "",
                    'e_supplier_group_name' => '<b>TOTAL</b>',
                    'v_dpp' => '<b>' . number_format($v_dpp) . '</b>',
                    'v_ppn' => '<b>' . number_format($v_ppn) . '</b>',
                    'v_total' => '<b>' . number_format($total) . '</b>',
                );
            } elseif ($laporan == 'exp_btb_dan_faktur') {
                if ($type == 'btb') {
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'd_btb' => $key->d_btb,
                            'i_btb' => $key->i_btb,
                            'i_sj_supplier' => $key->i_sj_supplier,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'i_material' => $key->i_material,
                            'e_material_name' => $key->e_material_name,
                            'e_nama_group_barang' => $key->e_nama_group_barang,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_qty' => $key->n_quantity,
                            'v_price' => $key->v_price,
                        );
                    }
                } else {
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'd_nota' => $key->d_nota,
                            'i_nota' => $key->i_nota,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'i_material' => $key->i_material,
                            'e_material_name' => $key->e_material_name,
                            'e_nama_group_barang' => $key->e_nama_group_barang,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_qty' => $key->n_quantity,
                            'v_price' => $key->v_price,
                        );
                    }
                }
            } elseif ($laporan == 'exp_per_kategori') {
                $group = '';
                $total = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($group != $key->e_nama_group_barang && $group != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'i_material' => '',
                            'e_material_name' => '',
                            'e_satuan_name' => '',
                            'e_kelompok_barang_name' => "<b>$group</b>",
                            'e_type_name' => '<b>TOTAL</b>',
                            'n_qty' => '<b>' . number_format($total) . '</b>',
                            'v_price' => ''
                        );
                        $total = 0;
                    }
                    $group = $key->e_nama_group_barang;
                    $total += $key->n_quantity;
                    $detail[] = array(
                        'id' => $no,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'e_kelompok_barang_name' => $key->e_nama_group_barang,
                        'e_type_name' => $key->e_nama_kelompok,
                        'n_qty' => number_format($key->n_quantity),
                        'v_price' => number_format($key->v_price),
                    );
                }
                $detail[] = array(
                    'id' => '',
                    'i_material' => '',
                    'e_material_name' => '',
                    'e_satuan_name' => '',
                    'e_kelompok_barang_name' => "<b>$group</b>",
                    'e_type_name' => '<b>TOTAL</b>',
                    'n_qty' => '<b>' . number_format($total) . '</b>',
                    'v_price' => ''
                );
            } elseif ($laporan == 'exp_pp') {
                foreach ($query->result() as $key) {
                    $n_op = ($key->n_quantity - $key->n_sisa);
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'd_pp' => $key->d_pp,
                        'i_pp' => $key->i_pp,
                        'e_bagian_name' => $key->e_bagian_name,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_quantity' => $key->n_quantity,
                        'n_op' => $n_op,
                        'n_sisa' => $key->n_sisa,
                    );
                }
            } elseif ($laporan == 'exp_obpp') {
                $supplier = '';
                $total = 0;
                $total_sj = 0;
                $total_sisa = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    // if ($supplier != $key->e_supplier_name && $supplier != '') {
                    //     $no = 1;
                    //     $detail[] = array(
                    //         'id' => '',
                    //         'd_pp' => '',
                    //         'i_pp' => '',
                    //         'i_material' => '',
                    //         'e_material_name' => "<b>$supplier</b>",
                    //         'e_satuan_name' => '<b>TOTAL</b>',
                    //         'n_quantity' => '<b>' . number_format($total) . '</b>',
                    //         'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                    //         'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                    //         'i_supplier' => '',
                    //         'e_supplier_name' => '',
                    //     );
                    //     $total = 0;
                    //     $total_sj = 0;
                    //     $total_sisa = 0;
                    // }
                    $supplier = $key->e_supplier_name;
                    $total += $key->n_quantity;
                    $total_sj += $key->n_quantity_sj;
                    $total_sisa += $key->n_quantity_sisa;
                    $detail[] = array(
                        'id' => $no,
                        'd_pp' => $key->d_pp,
                        'i_pp' => $key->i_pp,
                        'e_nama_group_barang' => $key->e_nama_group_barang,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_quantity' => $key->n_quantity,
                        'n_quantity_sj' => $key->n_quantity_sj,
                        'n_quantity_sisa' => $key->n_quantity_sisa,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'f_budgeting' => $key->f_budgeting,
                    );
                }
                // $detail[] = array(
                //     'id' => '',
                //     'd_pp' => '',
                //     'i_pp' => '',
                //     'i_material' => '',
                //     'e_material_name' => "<b>$supplier</b>",
                //     'e_satuan_name' => '<b>TOTAL</b>',
                //     'n_quantity' => '<b>' . number_format($total) . '</b>',
                //     'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                //     'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                //     'i_supplier' => '',
                //     'e_supplier_name' => '',
                // );
            } elseif ($laporan == 'exp_op_faktur') {
                $supplier = '';
                $total_op = 0;
                $total_nota = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($supplier != $key->e_supplier_name && $supplier != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'd_op' => '',
                            'i_op' => '',
                            'i_supplier' => '',
                            'e_supplier_name' => '',
                            'd_nota' => '',
                            'i_nota' => "",
                            'i_material' => '',
                            'e_material_name' => "<b>$supplier</b>",
                            'e_satuan_name' => '<b>TOTAL</b>',
                            'n_quantity_op' => '<b>' . number_format($total_op) . '</b>',
                            'n_quantity_nota' => '<b>' . number_format($total_nota) . '</b>',
                        );
                        $total_op = 0;
                        $total_nota = 0;
                    }
                    $supplier = $key->e_supplier_name;
                    $total_op += $key->n_quantity_op;
                    $total_nota += $key->n_quantity_nota;
                    $detail[] = array(
                        'id' => $no,
                        'd_op' => $key->d_op,
                        'i_op' => $key->i_op,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'd_nota' => $key->d_nota,
                        'i_nota' => $key->i_nota,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_quantity_op' => number_format($key->n_quantity_op),
                        'n_quantity_nota' => number_format($key->n_quantity_nota),
                    );
                }
                $detail[] = array(
                    'id' => '',
                    'd_op' => '',
                    'i_op' => '',
                    'i_supplier' => '',
                    'e_supplier_name' => '',
                    'd_nota' => '',
                    'i_nota' => "",
                    'i_material' => '',
                    'e_material_name' => "<b>$supplier</b>",
                    'e_satuan_name' => '<b>TOTAL</b>',
                    'n_quantity_op' => '<b>' . number_format($total_op) . '</b>',
                    'n_quantity_nota' => '<b>' . number_format($total_nota) . '</b>',
                );
            } else if ($laporan == 'exp_btb') {
                if ($type == 'per_supplier') {
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'i_bagian' => $key->i_bagian,
                            'e_bagian_name' => $key->e_bagian_name,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'n_qty' => $key->n_quantity_btb,
                            'v_price' => $key->v_price,
                        );
                    }
                } else {
                    $supplier = '';
                    $total_btb = 0;
                    $total_price_btb = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        if ($supplier != $key->e_supplier_name && $supplier != '') {
                            $no = 1;
                            $detail[] = array(
                                'id' => '',
                                'd_btb' => '',
                                'i_btb' => '',
                                'i_bagian' => '',
                                'e_bagian_name' => '',
                                'i_sj_supplier' => '',
                                'i_supplier' => '',
                                'e_supplier_name' => '',
                                'i_material' => '',
                                'e_material_name' => "<b>$supplier</b>",
                                'e_satuan_name' => '<b>TOTAL</b>',
                                'n_quantity_btb' => '<b>' . number_format($total_btb) . '</b>',
                                'v_price' => '<b>' . number_format($total_price_btb) . '</b>',
                            );
                            $total_btb = 0;
                        }
                        $supplier = $key->e_supplier_name;
                        $total_btb += $key->n_quantity_btb;
                        $total_price_btb += $key->v_price;
                        $detail[] = array(
                            'id' => $no,
                            'd_btb' => $key->d_btb,
                            'i_btb' => $key->i_btb,
                            'i_bagian' => $key->i_bagian,
                            'e_bagian_name' => $key->e_bagian_name,
                            'i_sj_supplier' => $key->i_sj_supplier,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'i_material' => $key->i_material,
                            'e_material_name' => $key->e_material_name,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_quantity_btb' => number_format($key->n_quantity_btb),
                            'v_price' => number_format($key->v_price),
                        );
                    }
                    $detail[] = array(
                        'id' => '',
                        'd_btb' => '',
                        'i_btb' => '',
                        'i_bagian' => '',
                        'e_bagian_name' => '',
                        'i_sj_supplier' => '',
                        'i_supplier' => '',
                        'e_supplier_name' => '',
                        'i_material' => '',
                        'e_material_name' => "<b>$supplier</b>",
                        'e_satuan_name' => '<b>TOTAL</b>',
                        'n_quantity_btb' => '<b>' . number_format($total_btb) . '</b>',
                        'v_price' => '<b>' . number_format($total_price_btb) . '</b>',
                    );
                }
            } else if ($laporan == 'exp_op') {
                if ($type == 'per_supplier') {
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'i_bagian' => $key->i_bagian,
                            'e_bagian_name' => $key->e_bagian_name,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'n_qty' => $key->n_quantity,
                            'v_price' => $key->v_price,
                        );
                    }
                } else {
                    $supplier = '';
                    $total_op = 0;
                    $total_price_op = 0;
                    $total_qtyprice_op = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        if ($supplier != $key->e_supplier_name && $supplier != '') {
                            $no = 1;
                            $detail[] = array(
                                'id' => '',
                                'd_op' => '',
                                'i_op' => '',
                                'i_supplier' => '',
                                'e_supplier_name' => '',
                                'i_bagian' => '',
                                'e_bagian_name' => "",
                                'i_material' => '',
                                'e_material_name' => "<b>$supplier</b>",
                                'e_satuan_name' => '<b>TOTAL</b>',
                                'n_quantity_op' => '<b>' . number_format($total_op) . '</b>',
                                'v_price' => '<b>' . number_format($total_price_op) . '</b>',
                                'total' => '<b>' . number_format($total_qtyprice_op) . '</b>',
                                'e_remark' => '',
                            );
                            $total_op = 0;
                            $total_nota = 0;
                        }
                        $supplier = $key->e_supplier_name;
                        $total_op += $key->n_quantity_op;
                        $total_price_op += $key->v_price;
                        $total_qtyprice_op += $key->total;
                        $detail[] = array(
                            'id' => $no,
                            'd_op' => $key->d_op,
                            'i_op' => $key->i_op,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'i_bagian' => $key->i_bagian,
                            'e_bagian_name' => $key->e_bagian_name,
                            'i_material' => $key->i_material,
                            'e_material_name' => $key->e_material_name,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_quantity_op' => number_format($key->n_quantity_op),
                            'v_price' => number_format($key->v_price),
                            'total' => number_format($key->total),
                            'e_remark' => $key->e_remark,
                        );
                    }
                    $detail[] = array(
                        'id' => '',
                        'd_op' => '',
                        'i_op' => '',
                        // 'i_supplier' => '',
                        // 'e_supplier_name' => '',
                        'i_bagian' => '',
                        'e_bagian_name' => "",
                        'i_material' => '',
                        'e_material_name' => "<b>$supplier</b>",
                        'e_satuan_name' => '<b>TOTAL</b>',
                        'n_quantity_op' => '<b>' . number_format($total_op) . '</b>',
                        'v_price' => '<b>' . number_format($total_price_op) . '</b>',
                        'total' => '<b>' . number_format($total_qtyprice_op) . '</b>',
                        'remark' => ''
                    );
                }
            } else if ($laporan == 'exp_budgeting_realisasi') {
                if ($type == 'per_supplier') {
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'n_budgeting_qty' => number_format($key->n_budgeting_qty),
                            'n_budgeting_rp' => number_format($key->n_budgeting_rp),
                            'n_realisasi_qty' => number_format($key->n_realisasi_qty),
                            'n_realisasi_rp' => number_format($key->n_realisasi_rp),
                            'n_realisasi_persen' => number_format(($key->n_realisasi_qty / $key->n_budgeting_qty) * 100, 2) . '%',
                        );
                    }
                } else {
                    $supplier = '';
                    $total_budgeting_qty = 0;
                    $total_budgeting_rp = 0;
                    $total_realisasi_qty = 0;
                    $total_realisasi_rp = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        if ($supplier != $key->e_supplier_name && $supplier != '') {
                            $no = 1;
                            $detail[] = array(
                                'id' => $no,
                                'i_supplier' => '',
                                'e_supplier_name' => '',
                                'i_material' => '',
                                'e_material_name' => "<b>$supplier</b>",
                                'e_satuan_name' => "<b>TOTAL</b>",
                                'n_budgeting_qty' => number_format($total_budgeting_qty),
                                'n_budgeting_rp' => number_format($total_budgeting_rp),
                                'n_realisasi_qty' => number_format($total_realisasi_qty),
                                'n_realisasi_rp' => number_format($total_realisasi_rp),
                                'n_realisasi_persen' => number_format(($total_realisasi_qty / $total_budgeting_qty) * 100, 2) . '%',
                            );
                            $total_budgeting_qty = 0;
                            $total_budgeting_rp = 0;
                            $total_realisasi_qty = 0;
                            $total_realisasi_rp = 0;
                        }
                        $supplier = $key->e_supplier_name;
                        $total_budgeting_qty += $key->n_budgeting_qty;
                        $total_budgeting_rp += $key->n_budgeting_rp;
                        $total_realisasi_qty += $key->n_realisasi_qty;
                        $total_realisasi_rp += $key->n_realisasi_rp;
                        $detail[] = array(
                            'id' => $no,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'i_material' => $key->i_material,
                            'e_material_name' => $key->e_material_name,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_budgeting_qty' => number_format($key->n_budgeting_qty),
                            'n_budgeting_rp' => number_format($key->n_budgeting_rp),
                            'n_realisasi_qty' => number_format($key->n_realisasi_qty),
                            'n_realisasi_rp' => number_format($key->n_realisasi_rp),
                            'n_realisasi_persen' => number_format(($key->n_realisasi_qty / $key->n_budgeting_qty) * 100, 2) . '%',
                        );
                    }
                    $detail[] = array(
                        'id' => $no,
                        'i_supplier' => '',
                        'e_supplier_name' => '',
                        'i_material' => '',
                        'e_material_name' => "<b>$supplier</b>",
                        'e_satuan_name' => "<b>TOTAL</b>",
                        'n_budgeting_qty' => number_format($total_budgeting_qty),
                        'n_budgeting_rp' => number_format($total_budgeting_rp),
                        'n_realisasi_qty' => number_format($total_realisasi_qty),
                        'n_realisasi_rp' => number_format($total_realisasi_rp),
                        'n_realisasi_persen' => number_format(($total_realisasi_qty / $total_budgeting_qty) * 100, 2) . '%',
                    );
                }
            } else if ($laporan == 'exp_budgeting_rupiah') {
                if ($type == 'per_supplier') {
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'd_document' => $key->d_document,
                            'i_document' => $key->i_document,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'n_budgeting_qty' => number_format($key->n_budgeting_qty),
                            'n_budgeting_rp' => number_format($key->n_budgeting_rp),
                        );
                    }
                } else {
                    $supplier = '';
                    $total_budgeting_qty = 0;
                    $total_budgeting_rp = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        if ($supplier != $key->e_supplier_name && $supplier != '') {
                            $no = 1;
                            $detail[] = array(
                                'id' => $no,
                                'd_document' => '',
                                'i_document' => '',
                                'i_supplier' => '',
                                'e_supplier_name' => '',
                                'i_material' => '',
                                'e_material_name' => "<b>$supplier</b>",
                                'e_satuan_name' => "<b>TOTAL</b>",
                                'n_budgeting_qty' => number_format($total_budgeting_qty),
                                'n_budgeting_rp' => number_format($total_budgeting_rp),
                            );
                            $total_budgeting_qty = 0;
                            $total_budgeting_rp = 0;
                        }
                        $supplier = $key->e_supplier_name;
                        $total_budgeting_qty += $key->n_budgeting_qty;
                        $total_budgeting_rp += $key->n_budgeting_rp;
                        $detail[] = array(
                            'id' => $no,
                            'd_document' => $key->d_document,
                            'i_document' => $key->i_document,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'i_material' => $key->i_material,
                            'e_material_name' => $key->e_material_name,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_budgeting_qty' => number_format($key->n_budgeting_qty),
                            'n_budgeting_rp' => number_format($key->n_budgeting_rp),
                        );
                    }
                    $detail[] = array(
                        'id' => $no,
                        'd_document' => '',
                        'i_document' => '',
                        'i_supplier' => '',
                        'e_supplier_name' => '',
                        'i_material' => '',
                        'e_material_name' => "<b>$supplier</b>",
                        'e_satuan_name' => "<b>TOTAL</b>",
                        'n_budgeting_qty' => number_format($total_budgeting_qty),
                        'n_budgeting_rp' => number_format($total_budgeting_rp),
                    );
                }
            } else if ($laporan == 'exp_budgeting_rupiah_dibatalkan') {
                $supplier = '';
                $total_budgeting_qty = 0;
                $total_budgeting_rp = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($supplier != $key->e_supplier_name && $supplier != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => $no,
                            'd_document' => '',
                            'i_document' => '',
                            'i_supplier' => '',
                            'e_supplier_name' => '',
                            'i_material' => '',
                            'e_material_name' => "<b>$supplier</b>",
                            'e_satuan_name' => "<b>TOTAL</b>",
                            'n_budgeting_qty' => number_format($total_budgeting_qty),
                            'n_budgeting_rp' => number_format($total_budgeting_rp),
                        );
                        $total_budgeting_qty = 0;
                        $total_budgeting_rp = 0;
                    }
                    $supplier = $key->e_supplier_name;
                    $total_budgeting_qty += $key->n_budgeting_qty;
                    $total_budgeting_rp += $key->n_budgeting_rp;
                    $detail[] = array(
                        'id' => $no,
                        'd_document' => $key->d_document,
                        'i_document' => $key->i_document,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_budgeting_qty' => number_format($key->n_budgeting_qty),
                        'n_budgeting_rp' => number_format($key->n_budgeting_rp),
                    );
                }
                $detail[] = array(
                    'id' => $no,
                    'd_document' => '',
                    'i_document' => '',
                    'i_supplier' => '',
                    'e_supplier_name' => '',
                    'i_material' => '',
                    'e_material_name' => "<b>$supplier</b>",
                    'e_satuan_name' => "<b>TOTAL</b>",
                    'n_budgeting_qty' => number_format($total_budgeting_qty),
                    'n_budgeting_rp' => number_format($total_budgeting_rp),
                );
            } else if ($laporan == 'exp_btb_dibatalkan') {
                $supplier = '';
                $total_btb = 0;
                $total_price_btb = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    if ($supplier != $key->e_supplier_name && $supplier != '') {
                        $no = 1;
                        $detail[] = array(
                            'id' => '',
                            'd_btb' => '',
                            'i_btb' => '',
                            'i_sj_supplier' => '',
                            'i_supplier' => '',
                            'e_supplier_name' => '',
                            'i_material' => '',
                            'e_material_name' => "<b>$supplier</b>",
                            'e_satuan_name' => '<b>TOTAL</b>',
                            'n_quantity_btb' => '<b>' . number_format($total_btb) . '</b>',
                            'v_price' => '<b>' . number_format($total_price_btb) . '</b>',
                        );
                        $total_btb = 0;
                    }
                    $supplier = $key->e_supplier_name;
                    $total_btb += $key->n_quantity_btb;
                    $total_price_btb += $key->v_price;
                    $detail[] = array(
                        'id' => $no,
                        'd_btb' => $key->d_btb,
                        'i_btb' => $key->i_btb,
                        'i_sj_supplier' => $key->i_sj_supplier,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_quantity_btb' => number_format($key->n_quantity_btb),
                        'v_price' => number_format($key->v_price),
                    );
                }
                $detail[] = array(
                    'id' => '',
                    'd_btb' => '',
                    'i_btb' => '',
                    'i_sj_supplier' => '',
                    'i_supplier' => '',
                    'e_supplier_name' => '',
                    'i_material' => '',
                    'e_material_name' => "<b>$supplier</b>",
                    'e_satuan_name' => '<b>TOTAL</b>',
                    'n_quantity_btb' => '<b>' . number_format($total_btb) . '</b>',
                    'v_price' => '<b>' . number_format($total_price_btb) . '</b>',
                );
            } else if ($laporan == 'exp_op_dibatalkan') {
                if ($type == 'per_supplier') {
                    foreach ($query->result() as $key) {
                        $no++;
                        $detail[] = array(
                            'id' => $no,
                            'i_bagian' => $key->i_bagian,
                            'e_bagian_name' => $key->e_bagian_name,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'n_qty' => $key->n_quantity,
                            'v_price' => $key->v_price,
                        );
                    }
                } else {
                    $supplier = '';
                    $total_op = 0;
                    $total_price_op = 0;
                    foreach ($query->result() as $key) {
                        $no++;
                        if ($supplier != $key->e_supplier_name && $supplier != '') {
                            $no = 1;
                            $detail[] = array(
                                'id' => '',
                                'd_op' => '',
                                'i_op' => '',
                                'i_supplier' => '',
                                'e_supplier_name' => '',
                                'i_bagian' => '',
                                'e_bagian_name' => "",
                                'i_material' => '',
                                'e_material_name' => "<b>$supplier</b>",
                                'e_satuan_name' => '<b>TOTAL</b>',
                                'n_quantity_op' => '<b>' . number_format($total_op) . '</b>',
                                'v_price' => '<b>' . number_format($total_price_op) . '</b>',
                            );
                            $total_op = 0;
                            $total_nota = 0;
                        }
                        $supplier = $key->e_supplier_name;
                        $total_op += $key->n_quantity_op;
                        $total_price_op += $key->v_price;
                        $detail[] = array(
                            'id' => $no,
                            'd_op' => $key->d_op,
                            'i_op' => $key->i_op,
                            'i_supplier' => $key->i_supplier,
                            'e_supplier_name' => $key->e_supplier_name,
                            'i_bagian' => $key->i_bagian,
                            'e_bagian_name' => $key->e_bagian_name,
                            'i_material' => $key->i_material,
                            'e_material_name' => $key->e_material_name,
                            'e_satuan_name' => $key->e_satuan_name,
                            'n_quantity_op' => number_format($key->n_quantity_op),
                            'v_price' => number_format($key->v_price),
                        );
                    }
                    $detail[] = array(
                        'id' => '',
                        'd_op' => '',
                        'i_op' => '',
                        // 'i_supplier' => '',
                        // 'e_supplier_name' => '',
                        'i_bagian' => '',
                        'e_bagian_name' => "",
                        'i_material' => '',
                        'e_material_name' => "<b>$supplier</b>",
                        'e_satuan_name' => '<b>TOTAL</b>',
                        'n_quantity_op' => '<b>' . number_format($total_op) . '</b>',
                        'v_price' => '<b>' . number_format($total_price_op) . '</b>',
                    );
                }
            } elseif ($laporan == 'exp_obpp_dibatalkan') {
                $supplier = '';
                $total = 0;
                $total_sj = 0;
                $total_sisa = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    // if ($supplier != $key->e_supplier_name && $supplier != '') {
                    //     $no = 1;
                    //     $detail[] = array(
                    //         'id' => '',
                    //         'd_pp' => '',
                    //         'i_pp' => '',
                    //         'i_material' => '',
                    //         'e_material_name' => "<b>$supplier</b>",
                    //         'e_satuan_name' => '<b>TOTAL</b>',
                    //         'n_quantity' => '<b>' . number_format($total) . '</b>',
                    //         'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                    //         'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                    //         'i_supplier' => '',
                    //         'e_supplier_name' => '',
                    //     );
                    //     $total = 0;
                    //     $total_sj = 0;
                    //     $total_sisa = 0;
                    // }
                    $supplier = $key->e_supplier_name;
                    $total += $key->n_quantity;
                    $total_sj += $key->n_quantity_sj;
                    $total_sisa += $key->n_quantity_sisa;
                    $detail[] = array(
                        'id' => $no,
                        'd_pp' => $key->d_pp,
                        'i_pp' => $key->i_pp,
                        'e_nama_group_barang' => $key->e_nama_group_barang,
                        'i_material' => $key->i_material,
                        'e_material_name' => $key->e_material_name,
                        'e_satuan_name' => $key->e_satuan_name,
                        'n_quantity' => $key->n_quantity,
                        'n_quantity_sj' => $key->n_quantity_sj,
                        'n_quantity_sisa' => $key->n_quantity_sisa,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'f_budgeting' => $key->f_budgeting,
                    );
                }
                // $detail[] = array(
                //     'id' => '',
                //     'd_pp' => '',
                //     'i_pp' => '',
                //     'i_material' => '',
                //     'e_material_name' => "<b>$supplier</b>",
                //     'e_satuan_name' => '<b>TOTAL</b>',
                //     'n_quantity' => '<b>' . number_format($total) . '</b>',
                //     'n_quantity_sj' => '<b>' . number_format($total_sj) . '</b>',
                //     'n_quantity_sisa' => '<b>' . number_format($total_sisa) . '</b>',
                //     'i_supplier' => '',
                //     'e_supplier_name' => '',
                // );
            } else if ($laporan == 'exp_makloon') {
                $detail = [];

                foreach ($query->result() as $key) {
                    $no++;
                    /* $bahanbaku = 0;
                    if (
                        strpos(
                            strtolower($key->text_jenis),
                            'bahan baku',
                            0
                        ) != false
                    ) {
                        $bahanbaku = $key->v_total + $key->v_ppn;
                    }
                    $bahanpembantu = 0;
                    if (
                        strpos(
                            strtolower($key->text_jenis),
                            'bahan pembantu',
                            0
                        ) != false
                    ) {
                        $bahanpembantu = $key->v_total + $key->v_ppn;
                    }
                    $wip = 0;
                    if (
                        strpos(
                            strtolower($key->text_jenis),
                            'barang jadi',
                            0
                        ) != false
                    ) {
                        $wip = $key->v_total + $key->v_ppn;
                    }
                    $baranglainnya = 0;
                    if ($key->text_jenis == 'lainnya') {
                        $baranglainnya = $key->v_total + $key->v_ppn;
                    } */
                    $detail[] = array(
                        'id' => $no,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_faktur_supplier' => $key->i_faktur_supplier,
                        'd_faktur_supplier' => $key->d_faktur_supplier,
                        'i_sj_supplier' => $key->i_sj_supplier,
                        'd_sj_supplier' => $key->d_sj_supplier,
                        'kode_barang' => $key->kode_barang,
                        'list_barang' => $key->list_barang,
                        'e_nama_kelompok' => $key->e_nama_kelompok,
                        'e_type_name' => $key->e_type_name,
                        'i_coa' => $key->i_coa,
                        'e_type_makloon_name' => $key->e_type_makloon_name,
                        'v_price' => number_format($key->v_price_manual, 2),
                        'n_quantity' => number_format($key->n_quantity, 2),
                        'e_satuan_name' => $key->e_satuan_name,
                        'v_subtotal' => number_format((floatval($key->n_quantity) * floatval($key->v_price_manual)) + $key->v_cones_price),
                        'v_diskon' => 0,
                        'v_dpp' => number_format($key->v_dpp /* + $key->v_cones_price */),
                        'v_ppn' => number_format($key->v_ppn),
                        'v_pph' => number_format($key->v_pph),
                        'hutang_dagang' => number_format($key->hutang_dagang),
                        /* 'bahan_baku' => number_format($bahanbaku),
                        'bahan_pembantu' => number_format($bahanpembantu),
                        'wip' => number_format($wip),
                        'lainnya' => number_format($baranglainnya), */
                        'status_pkp' => $key->status_pkp,
                    );
                }
            } else if ($laporan == 'exp_brgsup') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'tgl_terdaftar' => $key->d_entry,
                        'tgl_update' => $key->d_update,
                        'i_product_base' => $key->i_product_base,
                        'e_product_base@name' => $key->e_product_basename,
                        'e_nama_group_barang' => $key->e_nama_group_barang,
                        'kategoribarang' => $key->e_nama_kelompok,
                        'status_produksi' => $key->e_status_produksi,
                        'status' => $key->act,
                        'e_supplier_name' => $key->e_supplier_name,
                        'v_price' => number_format($key->v_price),
                    );
                }
            } else if ($laporan == 'exp_daftar_harga_beli') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'e_color_name' => $key->e_color_name,
                        'v_price' => number_format($key->v_price),
                        'e_brand_name' => $key->e_brand_name,
                        'kategoribarang' => $key->e_nama_kelompok,
                        'subkategoribarang' => $key->e_type_name,
                        'd_product_entry' => $key->d_product_entry,
                        'f_status' => $key->f_status,
                        'e_status_produksi' => $key->e_status_produksi,
                        'i_supplier' => $key->i_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'n_stock' => $key->n_stock,
                        'e_supplier_group_name' => $key->e_supplier_group_name,
                    );
                }
            } elseif ($laporan == 'exp_realisasi_pembelian') {
                $total_op = 0;
                $total_do = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_op += $key->n_order;
                    $total_do += $key->n_deliver;
                    $detail[] = array(
                        'id' => $no,
                        'e_supplier_name' => $key->e_supplier_name,
                        'e_area' => $key->e_area,
                        'i_document_sp' => $key->i_document_sp,
                        'd_document_sp' => $key->d_document_sp,
                        'i_document' => $key->i_document,
                        'd_document' => $key->d_document,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'n_order' => $key->n_order,
                        'i_document_do' => $key->i_document_do,
                        'd_document_do' => $key->d_document_do,
                        'n_deliver' => $key->n_deliver,
                    );
                }
                $detail[] = array(
                    'id' => '#',
                    'e_supplier_name' => '<b>TOTAL PER PAGE</b>',
                    'n_order' => "<b>$total_op</b>",
                    'n_deliver' => "<b>$total_do</b>",
                );
            } else if ($laporan == 'exp_op_vs_btb_distributor') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'i_document_op' => $key->i_document_op,
                        'd_document_op' => $key->d_document_op,
                        'i_document_btb' => $key->i_document_btb,
                        'd_document_btb' => $key->d_document_btb,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'qty_op' => $key->qty_op,
                        'qty_btb' => $key->qty_btb,
                        'persen_pemenuhan_qty' => $key->persen_pemenuhan_qty,
                        'e_supplier_name' => $key->e_supplier_name
                    );
                }
            } elseif ($laporan == 'exp_pembelian_detail') {
                $total_op = 0;
                $total_do = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_op += $key->n_do;
                    $total_do += $key->v_do;
                    $detail[] = array(
                        'id' => $no,
                        'e_supplier_name' => $key->e_supplier_name,
                        'i_op' => $key->i_op,
                        'i_btb' => $key->i_btb,
                        'd_btb' => $key->d_btb,
                        'i_do' => $key->i_do,
                        'd_do' => $key->d_do,
                        'i_product' => $key->i_product,
                        'e_product_name' => $key->e_product_name,
                        'n_do' => $key->n_do,
                        'v_price' => number_format($key->v_price),
                        'v_do' => number_format($key->v_do),
                    );
                }
                $detail[] = array(
                    'id' => '#',
                    'e_supplier_name' => '<b>TOTAL PER PAGE</b>',
                    'n_do' => "<b>$total_op</b>",
                    'v_do' => "<b>" . number_format($total_do) . "</b>",
                );
            } else if ($laporan == 'exp_daftar_barang') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'd_daftar' => $key->d_daftar,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'e_nama_group_barang' => $key->e_nama_group_barang,
                        'e_nama_kelompok' => $key->e_nama_kelompok,
                        'e_style_name' => $key->e_style_name,
                        'e_color_name' => $key->e_color_name,
                        'e_status_produksi' => $key->e_status_produksi,
                        'f_sellable' => $key->f_sellable,
                        'f_buyable' => $key->f_buyable,
                        'f_pareto' => $key->f_pareto,
                        'f_status' => $key->f_status,
                    );
                }
            } elseif ($laporan == 'exp_op_vs_do') {
                $total_op = 0;
                $total_vop = 0;
                $total_do = 0;
                $total_vdo = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_op += $key->n_op;
                    $total_vop += $key->v_op;
                    $total_do += $key->n_do;
                    $total_vdo += $key->v_do;
                    $detail[] = array(
                        'id' => $no,
                        'i_product' => $key->i_product,
                        'e_product_name' => $key->e_product_name,
                        'n_op' => $key->n_op,
                        'v_op' => "Rp." . number_format($key->v_op),
                        'n_do' => $key->n_do,
                        'v_do' => "Rp." . number_format($key->v_do),
                        'persen' => number_format($key->persen, 2) . '%',
                        'persen' => number_format($key->persen, 2) . '%',
                        'e_supplier_name' => $key->e_supplier_name,
                    );
                }
                $detail[] = array(
                    'id' => '#',
                    'e_product_name' => '<b>TOTAL PER PAGE</b>',
                    'n_op' => "<b>$total_op</b>",
                    'v_op' => "<b>" . "Rp." . number_format($total_vop) . "</b>",
                    'n_do' => "<b>$total_do</b>",
                    'v_do' => "<b>" . "Rp." . number_format($total_vop) . "</b>",
                );
            } elseif ($laporan == 'exp_rincian_pembelian') {
                $total_qty = 0;
                $total_jumlah = 0;
                $total_discount = 0;
                $total_dpp = 0;
                $total_dpp_lain = 0;
                $total_ppn = 0;
                $total_netto = 0;
                foreach ($query->result() as $key) {
                    $no++;
                    $total_qty += $key->n_qty;
                    $total_jumlah = $key->v_subtotal;
                    $total_discount = $key->v_discount;
                    $total_dpp = $key->v_dpp;
                    $total_dpp_lain = $key->v_dpp_lain;
                    $total_ppn = $key->v_ppn;
                    $total_netto = $key->v_netto;
                    $detail[] = array(
                        'id' => $no,
                        'i_nota_supplier' => $key->i_nota_supplier,
                        'd_nota_supplier' => $key->d_nota_supplier,
                        'i_btb' => $key->i_btb,
                        'd_btb' => $key->d_btb,
                        'i_sj_supplier' => $key->i_sj_supplier,
                        'd_sj_supplier' => $key->d_sj_supplier,
                        'e_supplier_name' => $key->e_supplier_name,
                        'i_product' => $key->i_product,
                        'e_product_name' => $key->e_product_name,
                        'n_qty' => number_format($key->n_qty, 2),
                        'v_price' => "Rp." . number_format($key->v_price, 2),
                        'v_subtotal' => "Rp." . number_format($key->v_subtotal, 2),
                        'v_discount' => "Rp." . number_format($key->v_discount, 2),
                        'v_dpp' => "Rp." . number_format($key->v_dpp, 2),
                        'v_dpp_lain' => "Rp." . number_format($key->v_dpp_lain, 2),
                        'v_ppn' => "Rp." . number_format($key->v_ppn, 2),
                        'v_netto' => "Rp." . number_format($key->v_netto, 2),
                    );
                }
                $detail[] = array(
                    'id' => '#',
                    'e_product_name' => '<b>TOTAL PER PAGE</b>',
                    'n_qty' => "<b>$total_qty</b>",
                    'v_subtotal' => "<b>" . "Rp." . number_format($total_jumlah) . "</b>",
                    'v_discount' => "<b>" . "Rp." . number_format($total_discount) . "</b>",
                    'v_dpp' => "<b>" . "Rp." . number_format($total_dpp) . "</b>",
                    'v_dpp_lain' => "<b>" . "Rp." . number_format($total_dpp_lain) . "</b>",
                    'v_ppn' => "<b>" . "Rp." . number_format($total_ppn) . "</b>",
                    'v_netto' => "<b>" . "Rp." . number_format($total_netto) . "</b>",
                );
            }
        }
        $data = array(
            'total' => $rows,
            'totalNotFiltered' => $rows,
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function get_list_supplier()
    {
        $response = [
            'message' => 'error',
            'data' => []
        ];

        $q = $this->input->get('q');
        /** custom all bagian */
        $all_supplier[] = [
            'id' => '0',
            'text' => 'ALL - SEMUA SUPPLIER',
        ];
        $query = $this->mmaster->get_supplier($q);
        foreach ($query->result() as $row) {
            $all_supplier[] = [
                'id' => $row->i_supplier,
                'text' => $row->i_supplier . ' - ' . $row->e_supplier_name,
            ];
        }


        if (count($all_supplier) > 0) {
            $response['message'] = 'success';
            $response['data'] = $all_supplier;
        }

        echo json_encode($response);
    }
}
/* End of file Cform.php */
